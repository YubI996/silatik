<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LogNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogNotificationController extends Controller
{
    public function getdatalognotification()
    {
        $getdata = LogNotification::all();
        $listdata = [];
        foreach ($getdata as $data) {
            $listdata[] = array(
                "tr_request_id" => $data->tr_request_id,
                "title" => $data->title,
                "body" => $data->body,
                "created_at" => $data->created_at,
                "created_at" => $data->created_at,
            );
        }

        return response()->json($getdata);
    }


}
