<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Helpers\DxAdapter;
use App\Http\Requests\ObjectPelaporan\CreateObjectPelaporanRequest;
use App\Http\Requests\ObjectPelaporan\UpdateObjectPelaporanRequest;
use App\Models\ReportCatalog;
use App\Models\ObjectPelaporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;


class ObjectPelaporanController extends Controller
{
    public function managePage(Request $request)
    {
        return Inertia::render('ObjectPelaporan/ObjectPelaporanManage', [
            'report_catalogs' => ReportCatalog::all(),
        ]);
    }

    public function dataProcessing(Request $request)
    {
        // $loadData = ObjectPelaporan::query()->select('*');
        
        $loadData = ObjectPelaporan::leftjoin('ms_report_catalogs', 'ms_report_catalogs.ms_report_catalog_id', '=', 'ms_object_pelaporans.ms_report_catalog_id')->select('ms_object_pelaporans.*', 'ms_report_catalogs.report_name');

        $loadDatais = DxAdapter::load($loadData);
        $data = $loadDatais->paginate($request->take ?? $loadDatais->count());
        return response()->json([
            'status' => true,
            'data' => $data->items(),
            'totalCount' => $data->total(),
        ], 200);
    }
    public function create(CreateObjectPelaporanRequest $request)
    {
        DB::beginTransaction();
        try {
            $validated = $request->validated();
            $objectPelaporan = ObjectPelaporan::query()->create($validated);

            DB::commit();
            return redirect()->back()->with('message','Success to create Object Pelaporan');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message'=>'Failed to create Object Pelaporan'
            ]);
        }
    }
    public function create_catalog(Request $request)
    {
        DB::beginTransaction();
        try {

            foreach ($request->object_pelaporan as $value) {
                DB::table('ms_object_pelaporans')
                    ->where('ms_object_pelaporan_id', $value['ms_object_pelaporan_id'])
                    ->update(['ms_report_catalog_id' => $request->ms_report_catalog_id]);
            }

            DB::commit();
            return redirect()->back()->with('message','Success to add Catalog Object Pelaporan');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message'=>'Failed to add Catalog Object Pelaporan'
            ]);
        }
    }
    public function update(ObjectPelaporan $objectPelaporan, UpdateObjectPelaporanRequest $request)
    {
        DB::beginTransaction();
        try {
            $validated = $request->validated();
            $objectPelaporan->update($validated);

            DB::commit();
            return redirect()->back()->with('message','Success to update Object Pelaporan');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message'=>'Failed to update Object Pelaporan'
            ]);
        }
    }
    public function delete(ObjectPelaporan $objectPelaporan, Request $request)
    {
        $objectPelaporan->delete();
        return redirect()->back()->with('message','Success to delete Object Pelaporan');
    }
}
