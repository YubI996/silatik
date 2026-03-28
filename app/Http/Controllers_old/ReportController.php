<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ReportCatalog;
use App\Models\ObjectPelaporan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Collection ;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;
use App\Models\Request as MyRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;


class ReportController extends Controller
{
    public function reportPage(Request $request)
    {

        $report = MyRequest::leftjoin('users', 'users.user_id', '=', 'tr_requests.created_by')
                            ->leftjoin('users as b', 'b.user_id', '=', 'tr_requests.job_owner')                    
                            ->select('tr_requests.*', 'users.name as pelapor','b.name as pengawas', 'b.name as anggota')
                            ->whereIn('tr_requests.status', [4])
                            ->orderBy('tr_requests.tr_request_id', 'desc')
                            ->get();
        
        if (!empty($report)) {
            foreach ($report as $key => $value) {
                $anggota = DB::table('tr_request_executors as a')
                            ->join('users', 'users.user_id', '=', 'a.user_id')
                            ->where('a.tr_request_id', $value->tr_request_id)
                            ->pluck('users.name')->toArray();
                $report[$key]->anggota = implode(", ", $anggota);
            }
        }
        $all_aduan = MyRequest::select(DB::raw('COUNT(tr_requests.status) as total'))
                            ->groupBy('tr_requests.status')
                            ->orderBy('tr_requests.status', 'asc')
                            ->whereIn('tr_requests.status', [1,2,3,4])
                            ->get();
        return Inertia::render('Report/reportPage', [
            'all_aduan' => $all_aduan,
            'report' => $report,
            'report_catalogs' => ReportCatalog::all(),
            'object_pelaporan' => ObjectPelaporan::all(),
            'vl_status_desc' => DB::table('vl_status')->get(),
        ]);
    }

    public function reportGenerate(Request $request)
    {
        return Inertia::render('Report/reportGenerate', [
            'user' => User::permission('assignment.browse')->get(),
        ]);
    }

    public function reportGeneratePdf(Request $request)
    {
        // dd($request->selectedUser);
        $user = User::leftjoin('ms_opds', 'ms_opds.nomor_opd', '=', 'users.nomor_opd')
                    ->leftjoin('ms_bagians', 'ms_bagians.nomor_bagian', '=', 'users.nomor_bagian')
                    ->select('users.*', 'ms_opds.desc_opd', 'ms_bagians.bagian')
                    ->where('users.user_id', $request->selectedUser)
                    ->first();

        $From = date('Y-m-d 00:00:00', Carbon::parse($request->selectedStartdate)->timestamp);
        $To = date('Y-m-d 23:59:59', Carbon::parse($request->selectedEnddate)->timestamp);

        $job = MyRequest::join('tr_request_executors', 'tr_requests.tr_request_id', '=', 'tr_request_executors.tr_request_id')
                    ->join('ms_report_catalogs', 'ms_report_catalogs.ms_report_catalog_id', 'tr_requests.ms_report_catalog_id')
                    ->join('ms_object_pelaporans', 'ms_object_pelaporans.ms_object_pelaporan_id', 'tr_requests.ms_object_pelaporan_id')
                    ->select('tr_requests.*', 'tr_request_executors.user_id', 'ms_report_catalogs.report_name', 'ms_object_pelaporans.object_pelaporan')
                    ->where('tr_requests.status', 4) //selesai
                    ->where('tr_request_executors.user_id', $request->selectedUser)
                    ->whereBetween('tr_requests.created_at', [$From, $To])
                    ->get();

        foreach ($job as $key => $value) {
            # code...
            $task = DB::table('tr_request_tasks')
                    ->where('tr_request_id', $value->tr_request_id)
                    ->where('user_id', $request->selectedUser)
                    ->get();

            $job[$key]->task = $task;
        }

        $data = [
            'user' => $user, 
            'jobs' => $job, 
            'from' => date('d/m/Y', Carbon::parse($request->selectedStartdate)->timestamp), 
            'to' => date('d/m/Y', Carbon::parse($request->selectedEnddate)->timestamp)
        ];
        $pdf = Pdf::loadView('pdf.template', $data);
        return $pdf->download('Generate PDF.pdf');
    }
}
