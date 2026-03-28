<?php

use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\RoleAndPermissionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\UserLogController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\FileController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Barryvdh\DomPDF\Facade\Pdf;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::middleware(['SetCrossOriginHeaders'])->group(function () {
//     Route::post('/google-login', function (Request $request) {
//         // Your google-login handling logic
//     });
// });

Route::get('/download', [FileController::class, 'download'])->name("download");

Route::post('/google-login', [AuthenticationController::class, 'loginWithGoogle']);

Route::get('/landing', [AuthenticationController::class, 'landingPage'])->name('landing')->middleware('guest');

Route::get('/login', [AuthenticationController::class, 'loginPage'])->name('login')->middleware('guest');
Route::post('/login', [AuthenticationController::class, 'login'])->name('login.attempt')->middleware('guest');

Route::get('/signUp', [AuthenticationController::class, 'signUpPage'])->name('signUp')->middleware('guest');
Route::post('/signUp', [AuthenticationController::class, 'signUp'])->name('signUp.store')->middleware('guest');
Route::get('/lupaPasswordPage', [AuthenticationController::class, 'lupaPasswordPage'])->name('lupaPasswordPage')->middleware('guest');
Route::post('/lupaPassword', [AuthenticationController::class, 'lupaPassword'])->name('lupaPassword')->middleware('guest');
// Route::get('/listaduan/{ket}', [AuthenticationController::class, 'listaduan'])->name('listaduan')->middleware('guest');
Route::get('/seedetaillaporan', [AuthenticationController::class, 'seedetaillaporan'])->name('seedetaillaporan')->middleware('guest');
Route::get('/listaduan', [AuthenticationController::class, 'listaduan'])->name('listaduan')->middleware('guest');
Route::get('/chartDashboard', [AuthenticationController::class, 'chartDashboard'])->name('chartDashboard')->middleware('guest');

Route::middleware('auth')->group(function () {

    Route::controller(AccountController::class)->group(function () {
        Route::get('/account', 'accountPage')->name('account');
        Route::post('/account/update', 'update')->name('account.update');
    });

    Route::controller(UserLogController::class)->group(function () {
        Route::get('/user-log', 'userLogPage')->name('user_log.browse')->can('user_log.browse');
        Route::get('/user-log/{filename}', 'getLogFileDetail')->name('user_log.detail')->can('user_log.browse');
    });

    Route::post('/logout', [AuthenticationController::class, 'logout'])->name('logout');
    
    Route::get('/', fn() => redirect()->route('home'));
    // Route::get('/dashboard', fn() => Inertia::render('Home', []))->name('home');
    Route::get('/dashboard', [AuthenticationController::class, 'home'])->name('home');
    Route::get('/notifications', [AuthenticationController::class, 'notifications'])->name('notifications');
    Route::get('/chartDashboardHome', [AuthenticationController::class, 'chartDashboard'])->name('chartDashboardHome');

    Route::controller(UserController::class)->group(function () {
        Route::get('/user', 'userManagePage')->name('user.browse')->can('user.browse');
        Route::get('/user/data-processing', 'dataprocessing')->name('user.data_processing')->can('user.browse');
        Route::post('/user', 'create')->name('user.create')->can('user.create');
        Route::post('/user/{user:user_id}', 'update')->name('user.update')->can('user.update');
        Route::delete('/user/{user:user_id}', 'delete')->name('user.delete')->can('user.delete');
        Route::put('/user/{user:user_id}/switch-status', 'switchStatus')->name('user.switch_status')->can('user.update');
        Route::post('/user/{user:user_id}/change-password', 'changePassword')->name('user.change_password')->can('user.update');
    });
    Route::controller(RoleAndPermissionController::class)->group(function () {
        Route::get('/role-and-permission', 'roleAndPemissionManagePage')->name('role.browse')->can('role.browse');
        Route::post('/role', 'create')->name('role.create')->can('role.create');
        Route::put('/role/{role}', 'update')->name('role.update')->can('role.update');
        Route::delete('/role/{role}', 'delete')->name('role.delete')->can('role.delete');
        Route::get('/role/{role}/permissions', 'getRolePermission')->name('role.permission_list')->can('role.browse');
        Route::get('/role/{role}/users', 'getRoleUser')->name('role.user_list')->can('role.browse');
        Route::put('/role/{role}/switch-permission', 'switchPermission')->name('role.switch_permission')->can('role.assign_permission');
    });
    Route::controller(ReportController::class)->group(function () {
        Route::get('/report', 'reportPage')->can('report.browse');
        Route::get('/report-generate', 'reportGenerate')->can('report.browse');
        Route::post('/generate-pdf', 'reportGeneratePdf')->can('report.browse');
        Route::post('/generate-xlsx', 'reportGenerateXlsx')->can('report.browse');
    });

    // Route::get('/generate-pdf', function () {
    //     $data = ['title' => 'Example PDF', 'content' => 'This is an example.'];
    //     $pdf = Pdf::loadView('pdf.template', $data);
    //     return $pdf->download('example.pdf');
    // });
});

Route::middleware('auth')
    ->prefix('report-catalogs')
    ->name('report_catalog.')
    ->controller(App\Http\Controllers\ReportCatalogController::class)->group(function () {
        Route::get('/', 'managePage')->name('browse')->can('report_catalog.browse');
        Route::get('/data-processing', 'dataProcessing')->name('data_processing')->can('report_catalog.browse');
        Route::post('/create', 'create')->name('create')->can('report_catalog.create');
        Route::put('/update/{reportCatalog:ms_report_catalog_id}', 'update')->name('update')->can('report_catalog.update');
        Route::delete('/delete/{reportCatalog:ms_report_catalog_id}', 'delete')->name('delete')->can('report_catalog.delete');

        Route::get('/getCatalogPertanyaan/{reportCatalog:ms_report_catalog_id}', 'getCatalogPertanyaan')->name('getCatalogPertanyaan');
        Route::get('/getObjectPelaporan/{reportCatalog:ms_report_catalog_id}', 'getObjectPelaporan')->name('getObjectPelaporan');
    
    });
Route::middleware('auth')
    ->prefix('my-requests')
    ->name('my_request.')
    ->controller(App\Http\Controllers\MyRequestController::class)->group(function () {
        Route::get('/', 'managePage')->name('browse')->can('my_request.browse');
        Route::get('/data-processing', 'dataProcessing')->name('data_processing')->can('my_request.browse');
        Route::post('/create', 'create')->name('create')->can('my_request.create');
        Route::get('/show/{myRequest:tr_request_id}', 'show')->name('show')->can('my_request.create');
        Route::put('/update/{myRequest:tr_request_id}', 'update')->name('update')->can('my_request.update');
        Route::delete('/delete/{myRequest:tr_request_id}', 'delete')->name('delete')->can('my_request.delete');
        Route::get('/cancel/{myRequest:tr_request_id}', 'cancel')->name('cancel')->can('my_request.create');
    });
Route::middleware('auth')
    ->prefix('requests')
    ->name('request.')
    ->controller(App\Http\Controllers\RequestController::class)->group(function () {
        Route::get('/', 'managePage')->name('browse')->can('request.browse');
        Route::get('/data-processing', 'dataProcessing')->name('data_processing')->can('request.browse');
        Route::get('/show/{myRequest:tr_request_id}', 'show')->name('show')->can('request.browse');
        Route::post('/transfer/{myRequest:tr_request_id}', 'transfer')->name('transfer')->can('request.transfer');
        Route::post('/assign/{myRequest:tr_request_id}', 'assign')->name('assign')->can('request.assign');
        Route::post('/reject/{myRequest:tr_request_id}', 'reject')->name('reject')->can('request.reject');
        Route::post('/bypassclose', 'bypassclose')->name('bypassclose')->can('request.transfer');
    });
Route::middleware('auth')
    ->prefix('assignment')
    ->name('assignment.')
    ->controller(App\Http\Controllers\AssignmentController::class)->group(function () {
        Route::get('/', 'managePage')->name('browse')->can('assignment.browse');
        Route::get('/data-processing', 'dataProcessing')->name('data_processing')->can('assignment.browse');
        Route::get('/show/{myRequest:tr_request_id}', 'show')->name('show')->can('assignment.browse');
        Route::post('/close', 'close')->name('close')->can('assignment.browse');
        Route::post('/task', 'task')->name('task')->can('assignment.browse');
    });

Route::middleware('auth')
    ->prefix('pertanyaans')
    ->name('pertanyaan.')
    ->controller(App\Http\Controllers\PertanyaanController::class)->group(function () {
        Route::get('/', 'managePage')->name('browse')->can('pertanyaan.browse');
        Route::get('/data-processing', 'dataProcessing')->name('data_processing')->can('pertanyaan.browse');
        Route::post('/create', 'create')->name('create')->can('pertanyaan.create');
        Route::put('/update/{pertanyaan:ms_pertanyaan_id}', 'update')->name('update')->can('pertanyaan.update');
        Route::delete('/delete/{pertanyaan:ms_pertanyaan_id}', 'delete')->name('delete')->can('pertanyaan.delete');
    });

Route::middleware('auth')
    ->prefix('opds')
    ->name('opd.')
    ->controller(App\Http\Controllers\OpdController::class)->group(function () {
        Route::get('/', 'managePage')->name('browse')->can('opd.browse');
        Route::get('/data-processing', 'dataProcessing')->name('data_processing')->can('opd.browse');
        Route::post('/create', 'create')->name('create')->can('opd.create');
        Route::put('/update/{opd:ms_opd_id}', 'update')->name('update')->can('opd.update');
        Route::delete('/delete/{opd:ms_opd_id}', 'delete')->name('delete')->can('opd.delete');
    });
    
Route::middleware('auth')
    ->prefix('object-pelaporans')
    ->name('object_pelaporan.')
    ->controller(App\Http\Controllers\ObjectPelaporanController::class)->group(function () {
        Route::get('/', 'managePage')->name('browse')->can('object_pelaporan.browse');
        Route::get('/data-processing', 'dataProcessing')->name('data_processing')->can('object_pelaporan.browse');
        Route::post('/create', 'create')->name('create')->can('object_pelaporan.create');
        Route::post('/create_catalog', 'create_catalog')->name('create_catalog')->can('object_pelaporan.create');
        Route::put('/update/{objectPelaporan:ms_object_pelaporan_id}', 'update')->name('update')->can('object_pelaporan.update');
        Route::delete('/delete/{objectPelaporan:ms_object_pelaporan_id}', 'delete')->name('delete')->can('object_pelaporan.delete');
    });

Route::middleware('auth')
    ->prefix('bagians')
    ->name('bagian.')
    ->controller(App\Http\Controllers\BagianController::class)->group(function () {
        Route::get('/', 'managePage')->name('browse')->can('bagian.browse');
        Route::get('/data-processing', 'dataProcessing')->name('data_processing')->can('bagian.browse');
        Route::post('/create', 'create')->name('create')->can('bagian.create');
        Route::put('/update/{bagian:ms_bagian_id}', 'update')->name('update')->can('bagian.update');
        Route::delete('/delete/{bagian:ms_bagian_id}', 'delete')->name('delete')->can('bagian.delete');
    });
Route::middleware('auth')
    ->prefix('banners')
    ->name('banner.')
    ->controller(App\Http\Controllers\BannerController::class)->group(function () {
        Route::get('/', 'managePage')->name('browse')->can('banner.browse');
        Route::get('/data-processing', 'dataProcessing')->name('data_processing')->can('banner.browse');
        Route::post('/create', 'create')->name('create')->can('banner.create');
        Route::post('/update/{banner:ms_banner_id}', 'update')->name('update')->can('banner.update');
        Route::delete('/delete/{banner:ms_banner_id}', 'delete')->name('delete')->can('banner.delete');
    });

Route::middleware('auth')
    ->prefix('faqs')
    ->name('faq.')
    ->controller(App\Http\Controllers\FaqController::class)->group(function () {
        Route::get('/', 'managePage')->name('browse')->can('faq.browse');
        Route::get('/data-processing', 'dataProcessing')->name('data_processing')->can('faq.browse');
        Route::post('/create', 'create')->name('create')->can('faq.create');
        Route::put('/update/{faq:ms_faq_id}', 'update')->name('update')->can('faq.update');
        Route::delete('/delete/{faq:ms_faq_id}', 'delete')->name('delete')->can('faq.delete');
    });
Route::middleware('auth')
    ->prefix('pertanyaan-surveis')
    ->name('pertanyaan_survei.')
    ->controller(App\Http\Controllers\PertanyaanSurveiController::class)->group(function () {
        Route::get('/', 'managePage')->name('browse')->can('pertanyaan_survei.browse');
        Route::get('/data-processing', 'dataProcessing')->name('data_processing')->can('pertanyaan_survei.browse');
        Route::post('/create', 'create')->name('create')->can('pertanyaan_survei.create');
        Route::put('/update/{pertanyaanSurvei:ms_pertanyaan_survei_id}', 'update')->name('update')->can('pertanyaan_survei.update');
        Route::delete('/delete/{pertanyaanSurvei:ms_pertanyaan_survei_id}', 'delete')->name('delete')->can('pertanyaan_survei.delete');
    });
Route::middleware('auth')
    ->prefix('surveis')
    ->name('survei.')
    ->controller(App\Http\Controllers\SurveiController::class)->group(function () {
        Route::get('/', 'managePage')->name('browse')->can('survei.browse');
        Route::get('/view/{survei:tr_survei_id}', 'view')->name('view');
        Route::get('/data-processing', 'dataProcessing')->name('data_processing')->can('survei.browse');
        Route::post('/create', 'create')->name('create')->can('survei.create');
        Route::put('/update/{survei:tr_survei_id}', 'update')->name('update')->can('survei.update');
        Route::delete('/delete/{survei:tr_survei_id}', 'delete')->name('delete')->can('survei.delete');
    });