<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Request as MyRequest;

use Carbon\Carbon;
use Validator; 
use Genie;
use Session;
use DB;

class HomeController extends Controller
{
    public function homeIndex(Request $request){
        
        $skip = (int) isset($request->skip) ? $request->skip : 0;
        $take = (int) isset($request->take) ? $request->take : 5;
        
        try {
            // $banner = BannerMobile::take(5)->get();
            $banner = [];
            $ongoing_report =
            MyRequest::join('ms_report_catalogs', 'ms_report_catalogs.ms_report_catalog_id', 'tr_requests.ms_report_catalog_id')
                        ->leftjoin('users', 'users.user_id', 'tr_requests.job_owner')
                        ->select('tr_requests.*', 'users.name as job_owner_name', 'ms_report_catalogs.report_name as catalog')
                        ->whereNull('tr_requests.deleted_at')
                        ->where('tr_requests.created_by', $request->user_id)
                        ->orderBy('tr_requests.created_at', 'desc')
                        ->take(5)
                        ->get();
            
            
            $data = [
                'data_banner' => $banner,
                'data_ongoing_report' => $ongoing_report,
            ];
            // dd($data);

            return $this->successResponse('Success', $data);
        } catch (\Throwable $e) {
            return $this->errorResponse($e->getMessage(), $e->getMessage(), 500);
        }

    }
}
