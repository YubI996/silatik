<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Helpers\DxAdapter;
use App\Http\Requests\Survei\CreateSurveiRequest;
use App\Http\Requests\Survei\UpdateSurveiRequest;
use App\Models\Survei;
use App\Models\SurveiDetail;
use App\Models\PertanyaanSurvei;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class SurveiController extends Controller
{
    public function managePage(Request $request)
    {
        $survei = PertanyaanSurvei::where('is_active', 1)->get();
        $listdata = [];
        foreach ($survei as $data) {
            $listdata[] = array(
                "ms_pertanyaan_survei_id" => $data->ms_pertanyaan_survei_id,
                "pertanyaan" => $data->pertanyaan,
                "jawaban" => '5',
            );
        }

        return Inertia::render('Survei/SurveiManage', [
            'pertanyaan_survei' => $listdata,
        ]);
    }

    public function dataProcessing(Request $request)
    {
        $loadData = Survei::query()->select('*')->orderBy('tr_survei_id', 'desc');
        $loadDatais = DxAdapter::load($loadData);
        $data = $loadDatais->paginate($request->take ?? $loadDatais->count());
        return response()->json([
            'status' => true,
            'data' => $data->items(),
            'totalCount' => $data->total(),
        ], 200);
    }
    public function view($id)
    {
        try {
            $survei = SurveiDetail::where('tr_survei_id', $id)->get();
            $listdata = [];
            foreach ($survei as $data) {
                $listdata[] = array(
                    "pertanyaan" => $data->pertanyaan,
                    "jawaban" => $data->jawaban,
                );
            }

            return response()->json([
                'status' => true,
                'message' => 'Success to get data',
                'data' => $listdata,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to get data',
                'data' => [],
            ], 500);
        }
    }
    public function create(CreateSurveiRequest $request)
    {
        DB::beginTransaction();
        try {
            $validated = $request->validated();
            $validated['created_by'] = Auth::user()->user_id;
            $survei = Survei::query()->create($validated);

            $rating = 0;
            foreach ($request->pertanyaan_survei as $value) {
                $survei_detail = new SurveiDetail;
                $survei_detail->tr_survei_id = $survei->tr_survei_id;
                $survei_detail->pertanyaan = $value['pertanyaan'];
                $survei_detail->jawaban = $value['jawaban'];
                $survei_detail->save();

                $rating += $value['jawaban'];
            }

            // update rating
            $arrayLength = count($request->pertanyaan_survei);
            $round = round($rating / $arrayLength, 2); 
            DB::table('tr_surveis')
                ->where('tr_survei_id', $survei->tr_survei_id)
                ->update([
                    'rating' => $round, 
                ]);

            DB::commit();
            return redirect()->back()->with('message', 'Terima kasih atas pastisipasi anda');
        } catch (\Throwable $e) {
            // dd($e->getMessage());
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message'=>'Failed to create Survei'
            ]);
        }
    }
    public function update(Survei $survei, UpdateSurveiRequest $request)
    {
        DB::beginTransaction();
        try {
            $validated = $request->validated();
            $survei->update($validated);

            DB::commit();
            return redirect()->back()->with('message','Success to update Survei');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message'=>'Failed to update Survei'
            ]);
        }
    }
    public function delete(Survei $survei, Request $request)
    {
        $survei->delete();
        return redirect()->back()->with('message','Success to delete Survei');
    }
}
