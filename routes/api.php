<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::post('authlogin', [\App\Http\Controllers\Api\UserController::class, 'loginverify']);
Route::post('authloginGmail', [\App\Http\Controllers\Api\UserController::class, 'loginverifyGmail']);
Route::get('getdata', [\App\Http\Controllers\Api\ReportCatalogController::class, 'getdata']);
Route::get('getdatabanner', [\App\Http\Controllers\Api\BannerController::class, 'getdatabanner']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('homedata', [\App\Http\Controllers\Api\HomeController::class, 'homeIndex']);
    Route::post('getdatalognotification', [\App\Http\Controllers\Api\LogNotificationController::class, 'getdatalognotification']);
    Route::get('getdatafaq', [\App\Http\Controllers\Api\FaqController::class, 'getdatafaq']);
    Route::get('getdatapertanyaansurvei', [\App\Http\Controllers\Api\PertanyaanSurveiController::class, 'getdatapertanyaansurvei']);
    
    Route::post('getdatapelaporan', [\App\Http\Controllers\Api\ObjectPelaporanController::class, 'getdatapelaporan']);
    Route::post('getdatabycatalog', [\App\Http\Controllers\Api\PertanyaanController::class, 'getdatabycatalog']);
    Route::get('getdatapelaksana', [\App\Http\Controllers\Api\UserController::class, 'getdatapelaksana']);
    
    Route::resource('myrequest', \App\Http\Controllers\Api\MyRequestController::class);
    Route::post('getdetailmyrequest', [\App\Http\Controllers\Api\MyRequestController::class, 'getdetailmyrequest']);
    Route::post('saveAduan', [\App\Http\Controllers\Api\MyRequestController::class, 'saveAduan']);    
    
    Route::resource('request', \App\Http\Controllers\Api\RequestController::class)->only(['index', 'store', 'edit', 'update', 'destroy']);
    Route::post('saveAssignAduan', [\App\Http\Controllers\Api\RequestController::class, 'saveAssignAduan']);
    Route::post('saveCloseAduan', [\App\Http\Controllers\Api\RequestController::class, 'saveCloseAduan']);
    Route::post('saveStoreTask', [\App\Http\Controllers\Api\RequestController::class, 'saveStoreTask']);
    
    Route::post('getdetailuser', [\App\Http\Controllers\Api\UserController::class, 'getdetailuser']);
    Route::post('saveTokenFcm', [\App\Http\Controllers\Api\UserController::class, 'saveTokenFcm']);
    Route::post('resetPassword', [\App\Http\Controllers\Api\UserController::class, 'resetPassword']);
    Route::post('lupaPassword', [\App\Http\Controllers\Api\UserController::class, 'lupaPassword']);
    Route::post('updateDataDiri', [\App\Http\Controllers\Api\UserController::class, 'updateDataDiri']);
    Route::post('saveSurvei', [\App\Http\Controllers\Api\UserController::class, 'saveSurvei']);
});





// Route::get('getdatamyrequest', [\App\Http\Controllers\Api\MyRequestController::class, 'getdatamyrequest']);
// Route::post('storedata', [\App\Http\Controllers\Api\MyRequestController::class, 'storedata']);
