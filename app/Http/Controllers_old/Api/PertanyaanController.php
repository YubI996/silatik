<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Request as MyRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\MyRequest\CreateMyRequestRequest;
use Genie;


class PertanyaanController extends Controller
{
    public function getdatabycatalog(Request $request)
    {
        // dd($request->ms_report_catalog_id);
        $getdata = DB::table('ms_report_catalog_pertanyaan')
                        ->select('ms_report_catalog_pertanyaan.*', 'ms_pertanyaans.param', 'ms_pertanyaans.value')
                        ->join('ms_pertanyaans', 'ms_report_catalog_pertanyaan.ms_pertanyaan_id', '=', 'ms_pertanyaans.ms_pertanyaan_id')
                        ->where('ms_report_catalog_pertanyaan.ms_report_catalog_id', $request->ms_report_catalog_id)
                        ->get();
        $listdata = [];
        foreach ($getdata as $data) {
            $listdata[] = array(
                "ms_report_catalog_pertanyaan_id" => $data->ms_report_catalog_pertanyaan_id,
                "param" => $data->param,
                "value" => $data->value
            );
        }

        $response = array(
            'success'   => true,
            'message'   => "success",
            'pertanyaan' => $listdata,
        );

        return response()->json($listdata);
    }
}
