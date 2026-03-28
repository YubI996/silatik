<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Helpers\DxAdapter;
use App\Http\Requests\Bagian\CreateBagianRequest;
use App\Http\Requests\Bagian\UpdateBagianRequest;
use App\Models\Bagian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;


class BagianController extends Controller
{
    public function managePage(Request $request)
    {
        return Inertia::render('Bagian/BagianManage');
    }

    public function dataProcessing(Request $request)
    {
        $loadData = Bagian::query()->select('*');
        $loadDatais = DxAdapter::load($loadData);
        $data = $loadDatais->paginate($request->take ?? $loadDatais->count());
        return response()->json([
            'status' => true,
            'data' => $data->items(),
            'totalCount' => $data->total(),
        ], 200);
    }
    public function create(CreateBagianRequest $request)
    {
        DB::beginTransaction();
        try {
            $validated = $request->validated();
            $bagian = Bagian::query()->create($validated);

            DB::commit();
            return redirect()->back()->with('message','Berhasil menambahkan data Bagian');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message'=>'Gagal menambahkan data Bagian'
            ]);
        }
    }
    public function update(Bagian $bagian, UpdateBagianRequest $request)
    {
        DB::beginTransaction();
        try {
            $validated = $request->validated();
            $bagian->update($validated);

            DB::commit();
            return redirect()->back()->with('message','Berhasil update Bagian');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message'=>'Gagal update Bagian'
            ]);
        }
    }
    public function delete(Bagian $bagian, Request $request)
    {
        $bagian->delete();
        return redirect()->back()->with('message','Berhasil menghapus data Bagian');
    }
}
