<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ReportCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportCatalogController extends Controller
{
    public function getdata()
    {
        $getdata = ReportCatalog::where('catalog_status', 1)->get();
        $listdata = [];
        foreach ($getdata as $data) {
            $listdata[] = array(
                "report_catalog_id" => $data->ms_report_catalog_id,
                "report_name" => $data->report_name,
                "report_desc" => $data->report_desc
            );
        }

        return response()->json($listdata);
    }


}
