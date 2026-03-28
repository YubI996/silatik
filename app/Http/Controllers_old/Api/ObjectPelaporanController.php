<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ObjectPelaporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ObjectPelaporanController extends Controller
{
    public function getdatapelaporan(Request $request)
    {
        $getdata = ObjectPelaporan::where('ms_report_catalog_id', $request->ms_report_catalog_id)->get();
        $listdata = [];
        foreach ($getdata as $data) {
            $listdata[] = array(
                "ms_object_pelaporan_id" => $data->ms_object_pelaporan_id,
                "ms_report_catalog_id" => $data->ms_report_catalog_id,
                "object_pelaporan" => $data->object_pelaporan,
            );
        }
        return response()->json($listdata);
    }


}
