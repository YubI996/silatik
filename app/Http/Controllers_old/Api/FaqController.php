<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FaqController extends Controller
{
    public function getdatafaq()
    {
        try {
            //code...
            $faq =  Faq::all();

            $response = array(
                    'success'   => true,
                    'message'   => "get details",
                    'faq' => $faq,
                );
            
            return response()->json($response);
        } catch (\Throwable $e) {
            // dd($e->getMessage());
            return response()->json(['success'   => false, 'message' => 'Error']);
        }
    }


}
