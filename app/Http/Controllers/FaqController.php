<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Helpers\DxAdapter;
use App\Http\Requests\Faq\CreateFaqRequest;
use App\Http\Requests\Faq\UpdateFaqRequest;
use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;


class FaqController extends Controller
{
    public function managePage(Request $request)
    {
        return Inertia::render('Faq/FaqManage');
    }

    public function dataProcessing(Request $request)
    {
        $loadData = Faq::query()->select('*');
        $loadDatais = DxAdapter::load($loadData);
        $data = $loadDatais->paginate($request->take ?? $loadDatais->count());
        return response()->json([
            'status' => true,
            'data' => $data->items(),
            'totalCount' => $data->total(),
        ], 200);
    }
    public function create(CreateFaqRequest $request)
    {
        DB::beginTransaction();
        try {
            $validated = $request->validated();
            $faq = Faq::query()->create($validated);

            DB::commit();
            return redirect()->back()->with('message','Berhasil menambahkan data Faq');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message'=>'Gaagal menambahkan data Faq'
            ]);
        }
    }
    public function update(Faq $faq, UpdateFaqRequest $request)
    {
        DB::beginTransaction();
        try {
            $validated = $request->validated();
            $faq->update($validated);

            DB::commit();
            return redirect()->back()->with('message','berhasil update Faq');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message'=>'gagal update Faq'
            ]);
        }
    }
    public function delete(Faq $faq, Request $request)
    {
        $faq->delete();
        return redirect()->back()->with('message','berhasil menghapus data Faq');
    }
}
