<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Helpers\DxAdapter;
use App\Http\Requests\PertanyaanSurvei\CreatePertanyaanSurveiRequest;
use App\Http\Requests\PertanyaanSurvei\UpdatePertanyaanSurveiRequest;
use App\Models\PertanyaanSurvei;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;


class PertanyaanSurveiController extends Controller
{
    public function managePage(Request $request)
    {
        return Inertia::render('PertanyaanSurvei/PertanyaanSurveiManage');
    }

    public function dataProcessing(Request $request)
    {
        $loadData = PertanyaanSurvei::query()->select('*');
        $loadDatais = DxAdapter::load($loadData);
        $data = $loadDatais->paginate($request->take ?? $loadDatais->count());
        return response()->json([
            'status' => true,
            'data' => $data->items(),
            'totalCount' => $data->total(),
        ], 200);
    }
    public function create(CreatePertanyaanSurveiRequest $request)
    {
        DB::beginTransaction();
        try {
            $validated = $request->validated();
            $pertanyaanSurvei = PertanyaanSurvei::query()->create($validated);

            DB::commit();
            return redirect()->back()->with('message','Success to create Pertanyaan Survei');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message'=>'Failed to create Pertanyaan Survei'
            ]);
        }
    }
    public function update(PertanyaanSurvei $pertanyaanSurvei, UpdatePertanyaanSurveiRequest $request)
    {
        DB::beginTransaction();
        try {
            $validated = $request->validated();
            $pertanyaanSurvei->update($validated);

            DB::commit();
            return redirect()->back()->with('message','Success to update Pertanyaan Survei');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message'=>'Failed to update Pertanyaan Survei'
            ]);
        }
    }
    public function delete(PertanyaanSurvei $pertanyaanSurvei, Request $request)
    {
        $pertanyaanSurvei->delete();
        return redirect()->back()->with('message','Success to delete Pertanyaan Survei');
    }
}
