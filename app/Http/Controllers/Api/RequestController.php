<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Request as MyRequest;
use App\Models\LogRequest;
use App\Models\RequestTask;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\MyRequest\CreateMyRequestRequest;
use Genie;
use Carbon;
use App\Http\Helpers\FirebaseService;

class RequestController extends Controller
{
    protected $firebase;

    public function __construct(FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }

    public function index(Request $request)
    {
        $filters = [];
        $filters[] = $request->filter1;
        $filters[] = $request->filter2;
        $filters[] = $request->filter3;

        $param = [];
        $param['search'] = $request->search;
        $param['filter'] = $filters;
        $param['order'] = isset($request->order[0]) && isset($request->order[1]) && !empty($request->order[0]) && !empty($request->order[1]) ? $request->order : null; //['created_at', 'desc'];
        $param['skip'] = isset($request->skip) ? (int) $request->skip : 0;
        $param['take'] = isset($request->take) ? (int) $request->take : 10;
        $param['kolom'] = ['subject', 'no_ticket']; //masukkan kolom yang boleh searchable

        $skip = (int) isset($request->skip) ? $request->skip : 0;
        $take = (int) isset($request->take) ? $request->take : 5;


        try {
            if($request->pengawas == 'pengawas') { // role pengawas / job owner
                $qry = MyRequest::join('ms_report_catalogs', 'ms_report_catalogs.ms_report_catalog_id', '=', 'tr_requests.ms_report_catalog_id')
                                    ->leftjoin('vl_status', 'vl_status.id', 'tr_requests.status')
                                    ->select('tr_requests.*', 'ms_report_catalogs.report_name as catalog', 'vl_status.status_desc')
                                    // ->where('tr_requests.job_owner', $request->user_id)
                                    ->whereIn('tr_requests.status', [2, 3, 4]);
            } else if($request->pelaksana == 'pelaksana'){ // role pelaksana
                $qry = MyRequest::join('ms_report_catalogs', 'ms_report_catalogs.ms_report_catalog_id', '=', 'tr_requests.ms_report_catalog_id')
                                    ->leftjoin('vl_status', 'vl_status.id', 'tr_requests.status')
                                    ->join('tr_request_executors', 'tr_request_executors.tr_request_id', 'tr_requests.tr_request_id')
                                    ->select('tr_requests.*', 'ms_report_catalogs.report_name as catalog', 'vl_status.status_desc')
                                    ->where('tr_request_executors.user_id', $request->user_id)
                                    ->whereIn('tr_requests.status', [3]);
            } else { // get 0 data 
                $qry = MyRequest::where('status', 404);
            }

            Genie::dtGenAPI($qry, $param);

            $data = $qry->orderBy('created_at', 'desc')->skip($skip)->take($take)->get();

            return $this->successResponse('Success', $data);
        } catch (\Throwable $e) {
            return $this->errorResponse($e->getMessage(), $e->getMessage(), 500);
        }
    }
    
    public function getdetailmyrequest(Request $request) // not used
    {
    }

    public function saveAssignAduan(Request $request)
    {
        DB::beginTransaction();
        try {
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
                'user_id' => $request->selectedKetua,
                'flag' => 1
            ]);
            //notif to ketua
            $getuser = User::where('user_id', $request->selectedKetua)->first();
            $token = $getuser->token_fcm;
            $title = 'Anda mendapat tugas baru!';
            $body = 'Anda mendapat tugas baru dengan nomor tiket ' . $request->no_ticket . ' yang perlu ditindaklanjuti.';
            $response = $this->firebase->send_fcm($token, $title, $body);

            foreach ($request->selectedAnggota as $value) {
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
                $body = 'Anda mendapat tugas baru dengan nomor tiket ' . $request->no_ticket . ' yang perlu ditindaklanjuti.';
                $response = $this->firebase->send_fcm($token, $title, $body);
            }

            //notif to user
            $details = MyRequest::where('tr_requests.tr_request_id', $request->tr_request_id)->first();
            $getuser = User::where('user_id', $details->created_by)->first();
            $token = $getuser->token_fcm;
            $title = 'Laporan anda telah ditugaskan!';
            $body = 'Aduan Anda dengan nomor tiket ' . $details->no_ticket . ' telah ditugaskan kepada anggota Tim.';
            $response = $this->firebase->send_fcm($token, $title, $body);

            DB::commit();
            return response()->json(['message' => 'Success', 'success' => true]);
        } catch (\Throwable $e) {
            // dd($e->getMessage());
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'success' => true]);
        }
    }

    public function saveCloseAduan(Request $request)
    {
        DB::beginTransaction();
        try {

            // check task
            $executors = DB::table('tr_request_executors')->where('tr_request_id', $request->tr_request_id)->get();
            $check = true;
            foreach ($executors as $value) {
                $task = RequestTask::where('tr_request_tasks.tr_request_id', $request->tr_request_id)->where('user_id', $value->user_id)->first();
                if ($task == null) {
                    $check = false;
                }
            }

            if ($check == false) {
                return response()->json(['message' => 'Gagal menutup Request, Setiap pelaksana kerja wajib memberikan 1 tugas untuk dapat menutup Request ini!', 'success' => false]);
            }

            ////////// close
            DB::table('tr_requests')
                ->where('tr_request_id', $request->tr_request_id)
                ->update([
                    'status' => 4, // Dalam Pengerjaan
                    'status_close' => $request->status_close, // 
                    'catatan_close' => $request->catatan_close, // 
                ]);

            $log_messaging = new LogRequest;
            $log_messaging->tr_request_id = $request->tr_request_id;
            $log_messaging->vl_status_id = 4;
            $log_messaging->save();

            //send notification to requester for close request
            $getdetail = MyRequest::where('tr_request_id', $request->tr_request_id)->first();
            $user = User::where('user_id', $getdetail->created_by)->first();
            $title = 'Request Selesai';
            $body = 'Request dengan nomor tiket ' . $getdetail->no_ticket . ' telah selesai, silahkan cek hasilnya';
            $response = $this->firebase->send_fcm($user->fcm_token, $title, $body);

            DB::commit();
            return response()->json(['message' => 'Success', 'success' => true]);
        } catch (\Throwable $e) {
            // dd($e->getMessage());
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'success' => true]);
        }
    }

    public function saveStoreTask(Request $request)
    {
        DB::beginTransaction();
        try {

            $fileName = '';
            if (!empty($request->attachment)) {
                $destinationPath = public_path('storage/uploads');
                // Move the file to the public/uploads directory
                $fileName = 'task-' . time() . '-' . $request->file('attachment')->getClientOriginalName();
                $request->file('attachment')->move($destinationPath, $fileName);
            }

            $task = new RequestTask;
            $task->tr_request_id = $request->tr_request_id;
            $task->user_id = $request->user_id;
            $task->task = $request->inputTask;
            $task->attachment = $fileName;
            $task->save();

            DB::commit();
            return response()->json(['message' => 'Success', 'success' => true]);
        } catch (\Throwable $e) {
            // dd($e->getMessage());
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'success' => false]);
        }
    }

}
