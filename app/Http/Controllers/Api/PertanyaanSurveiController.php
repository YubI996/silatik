<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PertanyaanSurvei;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PertanyaanSurveiController extends Controller
{
    public function getdatapertanyaansurvei()
    {
        try {
            //code...
            $getdata =  PertanyaanSurvei::all();

            $options = [
                ['label' => 'Sangat Setuju (5)', 'value' => 5],
                ['label' => 'Setuju (4)', 'value' => 4],
                ['label' => 'Netral (3)', 'value' => 3],
                ['label' => 'Tidak Setuju (2)', 'value' => 2],
                ['label' => 'Sangat Tidak Setuju (1)', 'value' => 1],
            ];
            $listdata = [];
            foreach ($getdata as $data) {
                $listdata[] = array(
                    "id" => $data->ms_pertanyaan_survei_id,
                    "pertanyaan" => $data->pertanyaan,
                    "options" => $options
                );
            }
            
            return response()->json($listdata);
        } catch (\Throwable $e) {
            // dd($e->getMessage());
            return response()->json(['success'   => false, 'message' => 'Error']);
        }
    }


}
