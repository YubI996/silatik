<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Helpers\DxAdapter;
use App\Http\Requests\Pertanyaan\CreatePertanyaanRequest;
use App\Http\Requests\Pertanyaan\UpdatePertanyaanRequest;
use App\Models\Pertanyaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;


class PertanyaanController extends Controller
{
    public function managePage(Request $request)
    {
        return Inertia::render('Pertanyaan/PertanyaanManage');
    }

    public function dataProcessing(Request $request)
    {
        $loadData = Pertanyaan::query()->select('*');
        $loadDatais = DxAdapter::load($loadData);
        $data = $loadDatais->paginate($request->take ?? $loadDatais->count());
        return response()->json([
            'status' => true,
            'data' => $data->items(),
            'totalCount' => $data->total(),
        ], 200);
    }
    public function create(CreatePertanyaanRequest $request)
    {
        DB::beginTransaction();
        try {
            $validated = $request->validated();
            $pertanyaan = Pertanyaan::query()->create($validated);

            DB::commit();
            return redirect()->back()->with('message','berhasil menambahkan Pertanyaan');
        } catch (\Throwable $e) {
            // dd($e->getMessage());die();
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message'=>'gagal menambahkan Pertanyaan'
            ]);
        }
    }
    public function update(Pertanyaan $pertanyaan, UpdatePertanyaanRequest $request)
    {
        DB::beginTransaction();
        try {
            $validated = $request->validated();
            $pertanyaan->update($validated);

            DB::commit();
            return redirect()->back()->with('message','berhasil update Pertanyaan');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message'=>'gagal update Pertanyaan'
            ]);
        }
    }
    public function delete(Pertanyaan $pertanyaan, Request $request)
    {
        $pertanyaan->delete();
        return redirect()->back()->with('message','berhasil menghapus data Pertanyaan');
    }
}
