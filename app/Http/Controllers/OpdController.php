<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Helpers\DxAdapter;
use App\Http\Requests\Opd\CreateOpdRequest;
use App\Http\Requests\Opd\UpdateOpdRequest;
use App\Models\Opd;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;


class OpdController extends Controller
{
    public function managePage(Request $request)
    {
        return Inertia::render('Opd/OpdManage');
    }

    public function dataProcessing(Request $request)
    {
        $loadData = Opd::query()->select('*');
        $loadDatais = DxAdapter::load($loadData);
        $data = $loadDatais->paginate($request->take ?? $loadDatais->count());
        return response()->json([
            'status' => true,
            'data' => $data->items(),
            'totalCount' => $data->total(),
        ], 200);
    }
    public function create(CreateOpdRequest $request)
    {
        DB::beginTransaction();
        try {
            $validated = $request->validated();
            $opd = Opd::query()->create($validated);

            DB::commit();
            return redirect()->back()->with('message','berhasil menambahkan Opd');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message'=>'gagal menambahkan Opd'
            ]);
        }
    }
    public function update(Opd $opd, UpdateOpdRequest $request)
    {
        // dd('tes');
        DB::beginTransaction();
        try {
            $validated = $request->validated();
            $opd->update($validated);

            DB::commit();
            return redirect()->back()->with('message','berhasil update Opd');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message'=>'gagal update Opd'
            ]);
        }
    }
    public function delete(Opd $opd, Request $request)
    {
        $opd->delete();
        return redirect()->back()->with('message','berhasil menghapus data Opd');
    }
}
