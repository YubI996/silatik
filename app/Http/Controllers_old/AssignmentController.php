<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Helpers\DxAdapter;
use App\Http\Requests\MyRequest\CreateTaskRequestRequest;
use App\Models\Request as MyRequest;
use App\Models\AssignRequest;
use App\Models\User;
use App\Models\ReportCatalog;
use App\Models\LogRequest;
use App\Models\RequestTask;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Carbon;
use App\Http\Helpers\FirebaseService;

class AssignmentController extends Controller
{
    protected $firebase;

    public function __construct(FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }

    public function managePage(Request $request)
    {
        return Inertia::render('Assignment/AssignmentManage', [
            'report_catalogs' => ReportCatalog::all(),
            'vl_status_desc' => DB::table('vl_status')->get(),
        ]);
    }

    public function dataProcessing(Request $request)
    {
        // $loadData = MyRequest::query()->select('*');
        $getdata = MyRequest::join('ms_report_catalogs', 'ms_report_catalogs.ms_report_catalog_id', '=', 'tr_requests.ms_report_catalog_id')
                                ->join('tr_request_executors', 'tr_request_executors.tr_request_id', 'tr_requests.tr_request_id')
                                ->select('tr_requests.*', 'ms_report_catalogs.report_name', 'ms_report_catalogs.report_desc')
                                ->where('tr_request_executors.user_id', Auth::user()->user_id)
                                ->whereIn('tr_requests.status', [3])
                                ->orderBy('tr_request_id', 'desc');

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
                                ->leftjoin('users', 'users.user_id', 'tr_requests.job_owner')
                                ->select('tr_requests.*', 'users.name as job_owner_name', 'ms_report_catalogs.report_name as catalog')
                                ->where('tr_requests.tr_request_id', $id)
                                ->first();

        $details->isLeader = DB::table('tr_request_executors')
                                ->where('tr_request_id', $id)
                                ->where('tr_request_executors.user_id', Auth::user()->user_id)
                                ->where('tr_request_executors.flag', 1)
                                ->first();

        $details->fields = DB::table('tr_request_fields')->where('tr_request_id', $id)->get();

        // if (strripos($details->attachment, '.jpg') || strripos($details->attachment, '.png') || strripos($details->attachment, '.jpeg')) {
        //     $details->imageUrl = '/storage/uploads/' . $details->attachment;
        // } else if (strripos($details->attachment, '.pdf')) {
        //     $details->pdfUrl = '/storage/uploads/' . $details->attachment;
        // } else {
        //     $details->linkUrl = '/storage/uploads/' . $details->attachment;
        // }
        // $details->linkUrl = '/storage/uploads/' . $details->attachment;
        $details->file_attachment = DB::table('tr_request_attachments')->where('tr_request_id', $id)->get();

        //////////
        // $task_list = RequestTask::select('tr_request_tasks.*', 'users.name')
        //                     ->join('users', 'users.user_id', 'tr_request_tasks.user_id')
        //                     ->where('tr_request_tasks.tr_request_id', $id)
        //                     ->get();

        $user_task = RequestTask::where('tr_request_tasks.tr_request_id', $id)->pluck('user_id');
        $task_list =  User::with(['tasks' => function ($query) use ($id) {
            $query->where('tr_request_tasks.tr_request_id', $id);
        }])->whereIn('user_id', $user_task)->get();

        /////////
        $log_detail = DB::table('log_request')
                        ->join('vl_status', 'vl_status.id', 'log_request.vl_status_id')
                        ->where('tr_request_id', $id)
                        ->select('log_request.*', 'vl_status.status_desc')
                        ->get();
        /////////

        return Inertia::render('Assignment/AssignmentDetail', [
            'details' => $details,
            'log_detail' => $log_detail,
            'task_list' => $task_list,
        ]);
    }
    public function close(Request $request)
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
                return redirect()->back()->withErrors([
                    'message' => 'Failed to Close Request, Setiap pelaksana kerja wajib memberikan 1 task untuk dapat menutup request ini!'
                ]);
            }

            //execute close
            DB::table('tr_requests')
                ->where('tr_request_id', $request->tr_request_id)
                ->update([
                    'status' => 4, // selesai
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
            return redirect()->back()->with('message', 'Success to Close Request');
        } catch (\Throwable $e) {
            // dd($e->getMessage());
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message' => 'Failed to Close Request'
            ]);
        }
    }
    public function task(CreateTaskRequestRequest $request)
    {
        DB::beginTransaction();
        try {
            $validated = $request->validated();
            if (!empty($request->attachment)) {
                # code...    
                // Get the file from the request
                $file = $request->file('attachment')[0]['raw'];
                // Define the upload path in the public directory
                $destinationPath = public_path('storage/uploads');
                // Move the file to the public/uploads directory
                $fileName = time() . '-' . $file->getClientOriginalName();
                $file->move($destinationPath, $fileName);

                $validated['attachment'] = $fileName;
            } else {
                $validated['attachment'] = null;
            }

            $validated['user_id'] = Auth::user()->user_id;
            $task = RequestTask::query()->create($validated);

            DB::commit();
            return redirect()->back()->with('message', 'Success to add Task');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message' => 'Failed to add Task'
            ]);
        }
    }

}
