<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Request as MyRequest;
use App\Models\LogRequest;
use App\Models\LogNotification;
use App\Models\RequestTask;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\MyRequest\CreateMyRequestRequest;
use Genie;
use Carbon;
use App\Http\Helpers\FirebaseService;

class MyRequestController extends Controller
{
    protected $firebase;

    public function __construct(FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }

    /** @mixin App\Helpers\Helpers::class */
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

        // return $this->successResponse('Success', $request->user_id);

        try {
            $qry = MyRequest::join('ms_report_catalogs', 'ms_report_catalogs.ms_report_catalog_id', 'tr_requests.ms_report_catalog_id')
                                ->leftjoin('users', 'users.user_id', 'tr_requests.job_owner')
                                ->leftjoin('vl_status', 'vl_status.id', 'tr_requests.status')
                                ->select('tr_requests.*', 'users.name as job_owner_name','ms_report_catalogs.report_name as catalog', 'vl_status.status_desc')
                                ->whereNull('tr_requests.deleted_at')
                                ->where('tr_requests.created_by', $request->user_id);
                                // ->where('created_by', Auth::user()->user_id);

            Genie::dtGenAPI($qry, $param);

            $data = $qry->orderBy('created_at', 'desc')->skip($skip)->take($take)->get();

            return $this->successResponse('Success', $data);
        } catch (\Throwable $e) {
            return $this->errorResponse($e->getMessage(), $e->getMessage(), 500);
        }
    }
    
    public function getdetailmyrequest(Request $request)
    {
        try {
            $id = $request->tr_request_id;

            $detail_request = MyRequest::join('ms_report_catalogs', 'ms_report_catalogs.ms_report_catalog_id', 'tr_requests.ms_report_catalog_id')
            ->leftjoin('ms_object_pelaporans', 'ms_object_pelaporans.ms_object_pelaporan_id', 'tr_requests.ms_object_pelaporan_id')
            ->leftjoin('users', 'users.user_id', 'tr_requests.job_owner')
            ->leftjoin('users as pemohon', 'pemohon.user_id', 'tr_requests.created_by')
            ->leftjoin('vl_status', 'vl_status.id', 'tr_requests.status')
            ->select('tr_requests.*', 'ms_object_pelaporans.object_pelaporan','pemohon.name as pemohon', 'pemohon.email as email_pemohon', 'users.name as job_owner_name','ms_report_catalogs.report_name as catalog', 'vl_status.status_desc')
            ->where('tr_requests.tr_request_id', $id)
            ->first();

            $get_ketua = DB::table('tr_request_executors')
                            ->where('tr_request_id', $id)
                            ->where('flag', 1)
                            ->first();
            $detail_request->user_id_ketua = ($get_ketua) ? (string)$get_ketua->user_id : '';

            $fields = DB::table('tr_request_fields')->where('tr_request_id', $id)->get();

            $file_attachment = DB::table('tr_request_attachments')->where('tr_request_id', $id)->get();

            $log_detail = DB::table('log_request')
                            ->join('vl_status', 'vl_status.id', 'log_request.vl_status_id')
                            ->where('tr_request_id', $id)
                            ->select('log_request.*', 'vl_status.status_desc')
                            ->get();

            $user_task = RequestTask::where('tr_request_tasks.tr_request_id', $id)->pluck('user_id');
            $task_list =  User::with(['tasks' => function ($query) use ($id) {
                $query->where('tr_request_tasks.tr_request_id', $id);
            }])
                ->leftJoin('ms_opds', 'users.nomor_opd', '=', 'ms_opds.nomor_opd')
                ->select('users.*', 'ms_opds.desc_opd')
                ->whereIn('user_id', $user_task)
                ->get();

            $response = array(
                'success'   => true,
                'message'   => "get request details",
                'detail_request' => $detail_request,
                'fields' => $fields,
                'file_attachment' => $file_attachment,
                'log_detail' => $log_detail,
                'task_list' => $task_list,
            );
            
            return response()->json($response);
        } catch (\Throwable $e) {
            // dd($e->getMessage());
            return response()->json(['message' => $e->getMessage()]);
        }
    }

    public function saveAduan(Request $request)
    {
        // DB::beginTransaction();
        try {
            $fileName = '';
            // if (!empty($request->attachmentx)) {
            //     $destinationPath = public_path('storage/uploads');
            //     // Move the file to the public/uploads directory
            //     $fileName = 'task-' . time() . '-' . $request->file('attachmentx')->getClientOriginalName();
            //     $request->file('attachmentx')->move($destinationPath, $fileName);
            // }

            $data_user = User::where('user_id', $request->user_id)->first();
            $check_opd = ($data_user->nomor_opd) ? 'OPD' : 'UMX';
            $date = Carbon\Carbon::now();

            $no_ticket = $check_opd . '-' . $date->timestamp;

            $myRequest = new MyRequest;
            $myRequest->ms_report_catalog_id = $request->ms_report_catalog_id;
            $myRequest->ms_object_pelaporan_id = $request->object_pelaporan;
            $myRequest->no_ticket = $no_ticket;
            $myRequest->subject = $request->subject;
            $myRequest->description = $request->description;
            $myRequest->no_telephone = $request->no_telephone;
            $myRequest->longitude = $request->longitude;
            $myRequest->latitude = $request->latitude;
            $myRequest->attachment = $fileName;
            $myRequest->status = 1;
            $myRequest->created_by = $request->user_id;
            $myRequest->save();

            if (!empty($request->attachmentx)) {
                foreach ($request->file('attachmentx') as $file) {

                    $filename = 'Aduan-' . time() . '_' . $file->getClientOriginalName();
                    $destinationPath = public_path('storage/uploads');
                    $file->move($destinationPath, $filename);

                    // You can store file info in another table or alongside the original data
                    DB::table('tr_request_attachments')->insert([
                        'tr_request_id' => $myRequest->tr_request_id,
                        'file_attachment' => $filename,
                        'flag' => 'Aduan'
                    ]);
                }
            }

            $deleted = DB::table('tr_request_fields')->where('tr_request_id', $myRequest->tr_request_id)->delete();
            if (!empty($request->dynamicFormData)) {
                # code...
                foreach ($request->dynamicFormData as $key => $value) {
                    # code...
                    DB::table('tr_request_fields')->insert([
                        'tr_request_id' => $myRequest->tr_request_id,
                        'field_model' => $key,
                        'field_value' => $value
                    ]);
                }
            }

            // log request
            $log_messaging = new LogRequest;
            $log_messaging->tr_request_id = $myRequest->tr_request_id;
            $log_messaging->vl_status_id = 1;
            $log_messaging->save();

            // $notif_fcm 
            $getuser = User::where('user_id', $request->user_id)->first();
            $token = $getuser->token_fcm;
            $title = 'Terima Kasih atas Laporan Anda!';
            $body = 'Aduan Anda dengan nomor tiket ' . $no_ticket .' telah berhasil dikirim. Tim kami akan segera meninjau laporan Anda dan memberikan pembaruan melalui aplikasi.';
            $response = $this->firebase->send_fcm($token, $title, $body);

            //log notif
            $log_notif = new LogNotification;
            $log_notif->tr_request_id = $myRequest->tr_request_id;
            $log_notif->to = $request->user_id;
            $log_notif->title = $title;
            $log_notif->body = $body;
            $log_notif->save();

            // DB::commit();
            return response()->json(['message' => 'success', 'reqeust_id' => $myRequest->tr_request_id, 'success' => true]);
        } catch (\Throwable $e) {
            // dd($e->getMessage());
            // DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'success' => false]);
        }
    }

}
