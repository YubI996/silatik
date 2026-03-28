<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Helpers\DxAdapter;
use App\Http\Requests\MyRequest\CreateMyRequestRequest;
use App\Http\Requests\MyRequest\UpdateMyRequestRequest;
use App\Http\Requests\MyRequest\AssignMyRequestRequest;
use App\Models\Request as MyRequest;
use App\Models\AssignRequest;
use App\Models\LogRequest;
use App\Models\ReportCatalog;
use App\Models\ObjectPelaporan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Carbon;

class MyRequestController extends Controller
{
    public function managePage(Request $request)
    {
        return Inertia::render('MyRequest/MyRequestManage',[
            'report_catalogs' => ReportCatalog::all(),
            'object_pelaporans' => ObjectPelaporan::all(),
            'vl_status_desc' => DB::table('vl_status')->get(),
        ]);
    }

    public function dataProcessing(Request $request)
    {
        $loadData = MyRequest::query()
                        ->select('*')
                        ->where('created_by', Auth::user()->user_id)
                        ->orderBy('tr_request_id', 'desc');
        $loadDatais = DxAdapter::load($loadData);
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

        $details->file_attachment = DB::table('tr_request_attachments')->where('tr_request_id', $id)->get();

        $log_detail = DB::table('log_request')
                        ->join('vl_status', 'vl_status.id', 'log_request.vl_status_id')
                        ->where('tr_request_id', $id)
                        ->select('log_request.*', 'vl_status.status_desc')
                        ->get();

        return Inertia::render('MyRequest/MyRequestDetail', [
            'details' => $details,
            'log_detail' => $log_detail,
        ]);
    }
    public function create(CreateMyRequestRequest $request)
    {
        // dd($request);die();
        DB::beginTransaction();
        try {

            $check_opd = (Auth::user()->nomor_opd) ? 'OPD' : 'UMX';
            $date = Carbon\Carbon::now();

            $no_ticket = $check_opd . '-' . $date->timestamp;
            $created_by = Auth::user()->user_id;

            $myRequest = new MyRequest;
            $myRequest->ms_report_catalog_id = $request->ms_report_catalog_id;
            $myRequest->ms_object_pelaporan_id = $request->ms_object_pelaporan_id;
            $myRequest->no_ticket = $no_ticket;
            $myRequest->subject = $request->subject;
            $myRequest->description = $request->description;
            $myRequest->no_telephone = $request->no_telephone;
            $myRequest->status = 1;
            $myRequest->created_by = $created_by;
            $myRequest->save();

            if (!empty($request->attachment)) {

                foreach ($request->file('attachment') as $attachment) {
                    $file = $attachment['raw'];
                    // dd($file);die();
                    // Define the upload path in the public directory
                    $destinationPath = public_path('storage/uploads');
                    // Move the file to the public/uploads directory
                    $fileName = time() . '-' . $file->getClientOriginalName();
                    $file->move($destinationPath, $fileName);
                    
                    DB::table('tr_request_attachments')->insert([
                        'tr_request_id' => $myRequest->tr_request_id,
                        'file_attachment' => $fileName,
                        'flag' => 'Request'
                    ]);
                }
            }

            $deleted = DB::table('tr_request_fields')->where('tr_request_id', $myRequest->tr_request_id)->delete();
            if (!empty($request->fields)) {
                foreach ($request->fields as $value) {
                    # code...
                    DB::table('tr_request_fields')->insert([
                        'tr_request_id' => $myRequest->tr_request_id,
                        'field_model' => $value['model'],
                        'field_value' => $value['value']
                    ]);
                }
            }

            $log_messaging = new LogRequest;
            $log_messaging->tr_request_id = $myRequest->tr_request_id;
            $log_messaging->vl_status_id = 1;
            $log_messaging->save();

            DB::commit();
            return redirect()->back()->with('message','berhasil membuat Request');
        } catch (\Throwable $e) {
            dd($e->getMessage());
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message'=>'gagal membuat Request'
            ]);
        }
    }
    public function update(MyRequest $myRequest, UpdateMyRequestRequest $request)
    {
        DB::beginTransaction();
        try {
            $validated = $request->validated();
            $myRequest->update($validated);

            DB::commit();
            return redirect()->back()->with('message','berhasil update Request');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message'=>'gagal update Request'
            ]);
        }
    }
    public function delete(MyRequest $myRequest, Request $request)
    {
        $myRequest->delete();
        return redirect()->back()->with('message','berhasil menghapus Request');
    }
    public function cancel(MyRequest $myRequest)
    {
        DB::beginTransaction();
        try {
            DB::table('tr_requests')
            ->where('tr_request_id', $myRequest->tr_request_id)
            ->update(['status' => 98]); // cancel

            $log_messaging = new LogRequest;
            $log_messaging->tr_request_id = $myRequest->tr_request_id;
            $log_messaging->vl_status_id = 98;
            $log_messaging->save();

            DB::commit();
            return redirect()->back()->with('message', 'berhasil membatalkan Request');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message' => 'gagal membatalkan Request'
            ]);
        }
    }

}
