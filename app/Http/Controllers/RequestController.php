<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Helpers\DxAdapter;
use App\Http\Requests\MyRequest\AssignMyRequestRequest;
use App\Models\Request as MyRequest; // biar ngak tabrakan sama Illuminate\Http\Request. OKE
use App\Models\AssignRequest;
use App\Models\ReportCatalog;
use App\Models\User;
use App\Models\LogRequest;
use App\Models\RequestTask;
use App\Models\LogNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use App\Http\Helpers\FirebaseService;
use App\Models\ObjectPelaporan;

class RequestController extends Controller
{
    protected $firebase;

    public function __construct(FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }

    public function managePage(Request $request)
    {
        return Inertia::render('Request/RequestManage', [
            'report_catalogs' => ReportCatalog::all(),
            'object_pelaporans' => ObjectPelaporan::all(),
            'vl_status_desc' => DB::table('vl_status')->get(),
        ]);

    }

    public function dataProcessing(Request $request)
    {
        $user = Auth::user();
        if ($user->hasPermissionTo('request.transfer') && $user->hasPermissionTo('request.assign')) { // level superadmin
            $getdata = MyRequest::join('ms_report_catalogs', 'ms_report_catalogs.ms_report_catalog_id', '=', 'tr_requests.ms_report_catalog_id')
                                ->select('tr_requests.*', 'ms_report_catalogs.report_name', 'ms_report_catalogs.report_desc')
                                ->orderBy('tr_request_id', 'desc');
        }else if ($user->hasPermissionTo('request.transfer')) { // role admin
            $getdata = MyRequest::join('ms_report_catalogs', 'ms_report_catalogs.ms_report_catalog_id', '=', 'tr_requests.ms_report_catalog_id')
                                ->select('tr_requests.*', 'ms_report_catalogs.report_name', 'ms_report_catalogs.report_desc')
                                ->where('tr_requests.status', 1)
                                ->orderBy('tr_request_id', 'desc');
        }else if($user->hasPermissionTo('request.assign')){ // role pengawas / job owner
            $getdata = MyRequest::join('ms_report_catalogs', 'ms_report_catalogs.ms_report_catalog_id', '=', 'tr_requests.ms_report_catalog_id')
                                ->select('tr_requests.*', 'ms_report_catalogs.report_name', 'ms_report_catalogs.report_desc')
                                ->where('tr_requests.job_owner', Auth::user()->user_id)
                                ->whereIn('tr_requests.status', [2,3,4])
                                ->orderBy('tr_request_id', 'desc');
        }else{ // get 0 data 
            $getdata = MyRequest::where('status', 404);
        }

        $loadDatais = DxAdapter::load($getdata);
        $data = $loadDatais->paginate($request->take ?? $loadDatais->count());
        return response()->json([
            'status' => true,
            'data' => $data->items(),
            'totalCount' => $data->total(),
        ], 200);
    }

    public function show($id)
    {
        $details = MyRequest::join('ms_report_catalogs', 'ms_report_catalogs.ms_report_catalog_id', 'tr_requests.ms_report_catalog_id')
                            ->leftjoin('ms_object_pelaporans', 'ms_object_pelaporans.ms_object_pelaporan_id', 'tr_requests.ms_object_pelaporan_id')
                            ->leftjoin('users', 'users.user_id', 'tr_requests.job_owner')
                            ->select('tr_requests.*', 'users.name as job_owner_name','ms_report_catalogs.report_name as catalog', 'ms_object_pelaporans.object_pelaporan')
                            ->where('tr_requests.tr_request_id', $id)
                            ->first();

        $details->fields = DB::table('tr_request_fields')->where('tr_request_id', $id)->get();

        $log_detail = DB::table('log_request')
                        ->join('vl_status', 'vl_status.id', 'log_request.vl_status_id')
                        ->where('tr_request_id', $id)
                        ->select('log_request.*', 'vl_status.status_desc')
                        ->get();

        $details->file_attachment = DB::table('tr_request_attachments')->where('tr_request_id', $id)->get();

        $user_task = RequestTask::where('tr_request_tasks.tr_request_id', $id)
                        ->leftjoin('users', 'users.user_id', 'tr_request_tasks.user_id')
                        ->select('tr_request_tasks.*', 'users.name')
                        ->orderby('tr_request_tasks.created_at', 'asc')
                        ->get();
                        
        // $user_task = RequestTask::where('tr_request_tasks.tr_request_id', $id)->pluck('user_id');
        // $task_list =  User::with(['tasks' => function ($query) use ($id) {
        //     $query->where('tr_request_tasks.tr_request_id', $id);
        // }])->whereIn('user_id', $user_task)->get();

        // dd($user_task, $task_list);

        ///////////////////job owner
        $job_owner = User::permission('request.assign')->get();
        $list_pelaksana = User::permission('assignment.browse')->get();

        return Inertia::render('Request/RequestDetail', [
            'details' => $details,
            'log_detail' => $log_detail,
            'job_owner' => $job_owner,
            'list_pelaksana' => $list_pelaksana,
            'user_task' => $user_task,
            // 'task_list' => $task_list,
        ]);
    }

    public function transfer(MyRequest $myRequest, Request $request)
    {
        DB::beginTransaction();
        try {
            DB::table('tr_requests')
                ->where('tr_request_id', $request->tr_request_id)
                ->update([
                    'status' => 2, // Tunggu Penugasan
                    'job_owner' => $request->job_owner
                ]);

            $log_messaging = new LogRequest;
            $log_messaging->tr_request_id = $request->tr_request_id;
            $log_messaging->vl_status_id = 2;
            $log_messaging->save();

            // $notif_fcm 
            $details = MyRequest::where('tr_requests.tr_request_id', $request->tr_request_id)->first();

            //to user
            $this->to_user($details);
            
            //to job owner
            $this->to_jobwoner($request, $details);

            DB::commit();
            return redirect()->back()->with('message', 'berhasil transfer Request');
        } catch (\Throwable $e) {
            // dd($e->getMessage());
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message' => 'gagal transfer Request'
            ]);
        }
    }

    public function assign(MyRequest $myRequest, Request $request)
    {
        DB::beginTransaction();
        try {
            $getdetail = MyRequest::where('tr_requests.tr_request_id', $request->tr_request_id)->first();

            DB::table('tr_requests')
                ->where('tr_request_id', $request->tr_request_id)
                ->update([
                    'status' => 3, // Dalam Pengerjaan
                ]);

            $log_messaging = new LogRequest;
            $log_messaging->tr_request_id = $request->tr_request_id;
            $log_messaging->vl_status_id = 3;
            $log_messaging->save();

            /////////////// insert ketua dan anggota
            $deleted = DB::table('tr_request_executors')->where('tr_request_id', $request->tr_request_id)->delete();
            DB::table('tr_request_executors')->insert([
                'tr_request_id' => $request->tr_request_id,
                'user_id' => $request->ketua,
                'flag' => 1
            ]);
            //notif to ketua
            $getuser = User::where('user_id', $request->ketua)->first();
            $token = $getuser->token_fcm;
            $title = 'Anda mendapat tugas baru!';
            $body = 'Anda mendapat tugas baru dengan nomor tiket ' . $getdetail->no_ticket . ' yang perlu ditindaklanjuti.';
            $response = $this->firebase->send_fcm($token, $title, $body);

            foreach ($request->anggota as $value) {
                # code...
                DB::table('tr_request_executors')->insert([
                    'tr_request_id' => $request->tr_request_id,
                    'user_id' => $value,
                    'flag' => 2
                ]);

                //notif to anggota
                $getuser = User::where('user_id', $value)->first();
                $token = $getuser->token_fcm;
                $title = 'Anda mendapat tugas baru!';
                $body = 'Anda mendapat tugas baru dengan nomor tiket ' . $getdetail->no_ticket . ' yang perlu ditindaklanjuti.';
                $response = $this->firebase->send_fcm($token, $title, $body);
                
            }

            //notif to user
            $getuser = User::where('user_id', $getdetail->created_by)->first();
            $token = $getuser->token_fcm;
            $title = 'Laporan anda telah ditugaskan!';
            $body = 'Aduan Anda dengan nomor tiket ' . $getdetail->no_ticket . ' telah ditugaskan kepada anggota Tim.';
            $response = $this->firebase->send_fcm($token, $title, $body);

            DB::commit();
            return redirect()->back()->with('message', 'Berhasil Assign Request');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message' => 'Gagal Assign Request'
            ]);
        }
    }

    public function bypassclose(Request $request)
    {
        DB::beginTransaction();
        try {
            //execute close
            DB::table('tr_requests')
            ->where('tr_request_id', $request->tr_request_id)
                ->update([
                    'status' => 4, // Selesai
                    'status_close' => $request->status_close, // 
                    'catatan_close' => $request->catatan_close, // 
                ]);

            $log_messaging = new LogRequest;
            $log_messaging->tr_request_id = $request->tr_request_id;
            $log_messaging->vl_status_id = 4;
            $log_messaging->save();

            DB::commit();
            return redirect()->back()->with('message', 'berhasil Close Request');
        } catch (\Throwable $e) {
            // dd($e->getMessage());
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message' => 'gagal Close Request'
            ]);
        }
    }

    public function to_user($details)
    {

        $getuser = User::where('user_id', $details->created_by)->first();
        $token = $getuser->token_fcm;
        $title = 'Laporan anda telah diterima!';
        $body = 'Aduan Anda dengan nomor tiket ' . $details->no_ticket . ' telah berhasil dikirim. Tim kami akan segera meninjau laporan Anda dan memberikan pembaruan melalui aplikasi.';
        $response = $this->firebase->send_fcm($token, $title, $body);

        //log notif
        $log_notif = new LogNotification;
        $log_notif->tr_request_id = $details->tr_request_id;
        $log_notif->to = $getuser->user_id;
        $log_notif->title = $title;
        $log_notif->body = $body;
        $log_notif->save();

        return true;
    }

    public function to_jobwoner($request, $details)
    {

        $getuser = User::where('user_id', $request->job_owner)->first();
        $token = $getuser->token_fcm;
        $title = 'Anda mendapat laporan baru!';
        $body = 'Anda mendapat laporan baru dengan nomor tiket ' . $details->no_ticket . ' yang perlu ditindaklanjuti.';
        $response = $this->firebase->send_fcm($token, $title, $body);

        //log notif
        $log_notif = new LogNotification;
        $log_notif->tr_request_id = $details->tr_request_id;
        $log_notif->to = $getuser->user_id;
        $log_notif->title = $title;
        $log_notif->body = $body;
        $log_notif->save();

        return true;
    }

}
