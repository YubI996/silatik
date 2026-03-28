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
        return response()->json([
            'status' => true,
            'data' => $data->items(),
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
            return redirect()->back()->with('message','Success to create Report Catalog');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message'=>'Failed to create Report Catalog'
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
            return redirect()->back()->with('message','Success to update Report Catalog');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message'=>'Failed to update Report Catalog'
            ]);
        }
    }
    public function delete(ReportCatalog $reportCatalog, Request $request)
    {
        $reportCatalog->delete();
        return redirect()->back()->with('message','Success to delete Report Catalog');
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
                'message' => 'Success to get catalog template',
                'data' => $data,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to get catalog template',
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
                'message' => 'Success to get catalog template',
                'data' => $data,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to get catalog template',
                'data' => [],
            ], 500);
        }
    }
}
