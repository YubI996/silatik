<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileController extends Controller
{
    public function download()
    {
        $filePath = "DeltaApkMobile/silatik.apk"; // Adjust path based on where your file is stored

        if (!Storage::disk('public')->exists($filePath)) {
            abort(404, 'File not found');
        }

        // Return the file for download
        return Storage::disk('public')->download($filePath);
    }
}
