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
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Response;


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

    public function reportGenerateXlsx(Request $request)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Ambil data pengguna berdasarkan user_id yang dipilih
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
        // Convert the collection to an array
        $jobs = $job->toArray();

        // Judul
        $judul = "Laporan Pelaporan Kegiatan";
        $sheet->setCellValue('A1', $judul);
        $sheet->mergeCells('A1:E1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1')->getFont()->setName('Arial');
        $sheet->getStyle('A1')->getFont()->setUnderline(true);

        // Informasi pengguna dan tanggal
        $nama = $user->name ?? '-';
        $opd = $user->desc_opd ?? '-';
        $bagian = $user->bagian ?? '-';
        $tanggalAwal = date('d/m/Y', Carbon::parse($request->selectedStartdate)->timestamp);
        $tanggalAkhir = date('d/m/Y', Carbon::parse($request->selectedEnddate)->timestamp);

        $sheet->setCellValue('A3', 'Nama');
        $sheet->setCellValue('B3', ": $nama");
        $sheet->setCellValue('A4', 'OPD');
        $sheet->setCellValue('B4', ": $opd");
        $sheet->setCellValue('A5', 'Bagian');
        $sheet->setCellValue('B5', ": $bagian");
        $sheet->setCellValue('A6', 'Tanggal');
        $sheet->setCellValue('B6', ": $tanggalAwal s.d $tanggalAkhir");

        // Header tabel
        $sheet->setCellValue('A8', 'List laporan kegiatan :');
        $sheet->mergeCells('A8:E8');

        $sheet->setCellValue('A9', 'No');
        $sheet->setCellValue('B9', 'Laporan Aduan');
        $sheet->setCellValue('C9', 'Object Pelaporan');
        $sheet->setCellValue('D9', 'Subject');
        $sheet->setCellValue('E9', 'Task');
        $sheet->getStyle('A9:E9')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A9:E9')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        $sheet->getStyle('A9:E9')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('A9:E9')->getFill()->getStartColor()->setARGB('FFCCCCCC'); // Warna abu-abu muda
        $sheet->getStyle('A9:E9')->getAlignment()->setWrapText(true);
        $sheet->getStyle('A9:E9')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        // Tabel isi
        $firstRow = 10; // Mulai dari baris 10
        foreach ($jobs as $index => $job) {

            $taskCount = count($job['task']);
            $row = $firstRow;

            foreach ($job['task'] as $i => $task) {
                $sheet->setCellValue('E' . $firstRow, '- ' . $task->task);
                $sheet->getStyle('E' . $firstRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
                $sheet->getStyle('E' . $firstRow)->getAlignment()->setWrapText(true);
                $sheet->getStyle('E' . $firstRow)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                $sheet->getStyle('E' . $firstRow)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                $firstRow++;
            }

            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('A' . $row)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $sheet->getStyle('A' . $row)->getAlignment()->setWrapText(true);
            $sheet->getStyle('A' . $row)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->setCellValue('B' . $row, $job['report_name']);
            $sheet->getStyle('B' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle('B' . $row)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $sheet->getStyle('B' . $row)->getAlignment()->setWrapText(true);
            $sheet->getStyle('B' . $row)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->setCellValue('C' . $row, $job['object_pelaporan']);
            $sheet->getStyle('C' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle('C' . $row)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $sheet->getStyle('C' . $row)->getAlignment()->setWrapText(true);
            $sheet->getStyle('C' . $row)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->setCellValue('D' . $row, $job['subject']);
            $sheet->getStyle('D' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle('D' . $row)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $sheet->getStyle('D' . $row)->getAlignment()->setWrapText(true);
            $sheet->getStyle('D' . $row)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

            // $sheet->setCellValue('E' . $row, $job['subject']);
            // $sheet->getStyle('E' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
            // $sheet->getStyle('E' . $row)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            // $sheet->getStyle('E' . $row)->getAlignment()->setWrapText(true);
            // $sheet->getStyle('E' . $row)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            
            if ($taskCount > 1) {
                // Jika ada lebih dari satu task, merge sel untuk kolom A sampai D
                $sheet->mergeCells("A{$row}:A" . ($firstRow - 1));
                $sheet->getStyle("A{$row}:A" . ($firstRow - 1))->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        ],
                    ],
                ]);
                $sheet->mergeCells("B{$row}:B" . ($firstRow - 1));
                $sheet->getStyle("B{$row}:B" . ($firstRow - 1))->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        ],
                    ],
                ]);
                $sheet->mergeCells("C{$row}:C" . ($firstRow - 1));
                $sheet->getStyle("C{$row}:C" . ($firstRow - 1))->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        ],
                    ],
                ]);
                $sheet->mergeCells("D{$row}:D" . ($firstRow - 1));
                $sheet->getStyle("D{$row}:D" . ($firstRow - 1))->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        ],
                    ],
                ]);
            }
        }

        // Autosize columns
        foreach (range('A', 'E') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Prepare download
        $writer = new Xlsx($spreadsheet);
        $fileName = 'Laporan_Kegiatan_' . date('Ymd_His') . '.xlsx';

        // Output ke browser
        $temp_file = tempnam(sys_get_temp_dir(), $fileName);
        $writer->save($temp_file);

        return response()->download($temp_file, $fileName)->deleteFileAfterSend(true);
    }

}
