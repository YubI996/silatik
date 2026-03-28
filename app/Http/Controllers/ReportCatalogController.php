<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Helpers\DxAdapter;
use App\Http\Requests\ReportCatalog\CreateReportCatalogRequest;
use App\Http\Requests\ReportCatalog\UpdateReportCatalogRequest;
use App\Models\ReportCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;


class ReportCatalogController extends Controller
{
    public function managePage(Request $request)
    {
        return Inertia::render('ReportCatalog/ReportCatalogManage', [
            'pertanyaan' => DB::table('ms_pertanyaans')->get()
        ]);
    }

    public function dataProcessing(Request $request)
    {
        $loadData = ReportCatalog::query()->select('*');
        $loadDatais = DxAdapter::load($loadData);
        $data = $loadDatais->paginate($request->take ?? $loadDatais->count());

        $datax = [];
        foreach ($data->items() as $key => $value) {
            $pertanyaanCustom = DB::table('ms_report_catalog_pertanyaan')
                                ->select('ms_pertanyaans.*')
                                ->join('ms_pertanyaans', 'ms_report_catalog_pertanyaan.ms_pertanyaan_id', '=', 'ms_pertanyaans.ms_pertanyaan_id')
                                ->where('ms_report_catalog_pertanyaan.ms_report_catalog_id', $value->ms_report_catalog_id)
                                ->pluck('ms_pertanyaans.ms_pertanyaan_id');
            
            $datax[] = [
                'ms_report_catalog_id' => $value->ms_report_catalog_id,
                'report_name' => $value->report_name,
                'report_desc' => $value->report_desc,
                'catalog_status' => strval($value->catalog_status),
                'created_at' => $value->created_at,
                'updated_at' => $value->updated_at,
                'pertanyaanCustom' => $pertanyaanCustom
            ];
        }
        return response()->json([
            'status' => true,
            'data' => $datax,
            'totalCount' => $data->total(),
        ], 200);
    }
    public function create(CreateReportCatalogRequest $request)
    {
        DB::beginTransaction();
        try {
            $validated = $request->validated();
            $reportCatalog = ReportCatalog::query()->create($validated);

            $deleted = DB::table('ms_report_catalog_pertanyaan')->where('ms_report_catalog_id', $reportCatalog->ms_report_catalog_id)->delete();
            foreach ($request->checkList as $value) {
                # code...
                DB::table('ms_report_catalog_pertanyaan')->insert([
                    'ms_report_catalog_id' => $reportCatalog->ms_report_catalog_id,
                    'ms_pertanyaan_id' => $value
                ]);
            }

            DB::commit();
            return redirect()->back()->with('message','berhasil menambahkan Katalog Aduan');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message'=>'gagal menambahkan Katalog Aduan'
            ]);
        }
    }
    public function update(ReportCatalog $reportCatalog, UpdateReportCatalogRequest $request)
    {
        DB::beginTransaction();
        try {
            $validated = $request->validated();
            $reportCatalog->update($validated);

            $deleted = DB::table('ms_report_catalog_pertanyaan')->where('ms_report_catalog_id', $reportCatalog->ms_report_catalog_id)->delete();
            foreach ($request->checkList as $value) {
                # code...
                DB::table('ms_report_catalog_pertanyaan')->insert([
                    'ms_report_catalog_id' => $reportCatalog->ms_report_catalog_id,
                    'ms_pertanyaan_id' => $value
                ]);
            }

            DB::commit();
            return redirect()->back()->with('message','berhasil update Katalog Aduan');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message'=>'gagal update Katalog Aduan'
            ]);
        }
    }
    public function delete(ReportCatalog $reportCatalog, Request $request)
    {
        $reportCatalog->delete();
        return redirect()->back()->with('message','berhasil menghapus data Katalog Aduan');
    }

    public function getCatalogPertanyaan($id)
    {
        try {
            $data = DB::table('ms_report_catalog_pertanyaan')
                        ->select('ms_report_catalog_pertanyaan.*', 'ms_pertanyaans.param', 'ms_pertanyaans.value')
                        ->join('ms_pertanyaans', 'ms_report_catalog_pertanyaan.ms_pertanyaan_id', '=', 'ms_pertanyaans.ms_pertanyaan_id')
                        ->where('ms_report_catalog_pertanyaan.ms_report_catalog_id', $id)
                        ->get();

            return response()->json([
                'status' => true,
                'message' => 'berhasil mendapatkan data catalog pertanyaan',
                'data' => $data,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => 'gagal mendapatkan data catalog pertanyaan',
                'data' => [],
            ], 500);
        }
    }
    public function getObjectPelaporan($id)
    {
        try {
            $data = DB::table('ms_object_pelaporans')
                        ->where('ms_object_pelaporans.ms_report_catalog_id', $id)
                        ->get();

            return response()->json([
                'status' => true,
                'message' => 'berhasil mendapatkan data object pelaporan',
                'data' => $data,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => 'gagal mendapatkan data object pelaporan',
                'data' => [],
            ], 500);
        }
    }
}
