<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BannerController extends Controller
{
    public function getdatabanner()
    {
        $getdata = Banner::all();
        $listdata = [];
        foreach ($getdata as $data) {
            $listdata[] = array(
                "banner" => $data->banner,
                "images" => $data->images,
            );
        }

        return response()->json($listdata);
    }


}
