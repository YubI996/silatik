<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected function successResponse($message = null, $data = null)
    {
        return response()->json(['success' => true, 'message' => $message, 'data' => $data], 200);
    }

    protected function errorResponse($errorMessage = null, $message = null)
    {
        return response()->json(['success' => false, 'message' => $errorMessage, 'errors' => $message], 500);
    }
}
