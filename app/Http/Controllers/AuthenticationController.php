<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Providers\RouteServiceProvider; // DEPRECATED IN LARAVEL 11
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use App\Models\ReportCatalog;
use App\Models\ObjectPelaporan;
use App\Models\Request as MyRequest;
use App\Models\User;
use App\Models\Faq;
use App\Models\Banner;
use Illuminate\Support\Facades\Session;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;
use Google\Client as GoogleClient;
use Illuminate\Support\Facades\Http;
use App\Http\Requests\User\CreateAccountRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendMail;
use Carbon;

class AuthenticationController extends Controller
{
    public function home()
    {
        return Inertia::render('Home', [
            'report_catalogs' => ReportCatalog::all(),
            'object_pelaporan' => ObjectPelaporan::all(),
        ]);
    }

    public function notifications()
    {
        // Fetch notifications from the database   
        $notifications = MyRequest::join('ms_report_catalogs', 'ms_report_catalogs.ms_report_catalog_id', 'tr_requests.ms_report_catalog_id')
                            ->leftjoin('users', 'users.user_id', 'tr_requests.created_by')
                            ->leftjoin('vl_status', 'vl_status.id', 'tr_requests.status')
                            ->select('tr_requests.*', 'users.name as pelapor', 'ms_report_catalogs.report_name as catalog', 'vl_status.status_desc')
                            ->where('tr_requests.job_owner', Auth::user()->user_id) // Filter by the authenticated user
                            ->whereIn('tr_requests.status', [1, 2, 3]) // Assuming these statuses are the ones you want to show
                            ->orderBy('tr_requests.tr_request_id', 'desc')
                            ->limit(10) // Limit to the latest 10 notifications
                            ->get();

        return response()->json($notifications);
    }

    public function chartDashboard(Request $request)
    {
        $kategori = $request->query('kategori');
        if ($request->query('kategori') == 0) {
            $kategori = ReportCatalog::all()->pluck('ms_report_catalog_id');
        }else{
            $kategori = [$request->query('kategori')];
        }
        $tahun = $request->query('tahun');
        // Sample data for demonstration; replace with actual database queries.
        $aduan_submit = MyRequest::join('ms_report_catalogs', 'ms_report_catalogs.ms_report_catalog_id', 'tr_requests.ms_report_catalog_id')
                            ->select('ms_report_catalogs.report_name as name', DB::raw('COUNT(ms_report_catalogs.report_name) as y'))
                            ->where('tr_requests.status', 1)
                            ->whereYear('tr_requests.created_at', $tahun)
                            ->orderBy('ms_report_catalogs.ms_report_catalog_id', 'asc')
                            ->groupBy('ms_report_catalogs.ms_report_catalog_id')
                            ->get();
        $aduan_waiting = MyRequest::join('ms_report_catalogs', 'ms_report_catalogs.ms_report_catalog_id', 'tr_requests.ms_report_catalog_id')
                            ->select('ms_report_catalogs.report_name as name', DB::raw('COUNT(ms_report_catalogs.report_name) as y'))
                            ->where('tr_requests.status', 2)
                            ->whereYear('tr_requests.created_at', $tahun)
                            ->orderBy('ms_report_catalogs.ms_report_catalog_id', 'asc')
                            ->groupBy('ms_report_catalogs.ms_report_catalog_id')
                            ->get();
        $aduan_inprogress = MyRequest::join('ms_report_catalogs', 'ms_report_catalogs.ms_report_catalog_id', 'tr_requests.ms_report_catalog_id')
                            ->select('ms_report_catalogs.report_name as name', DB::raw('COUNT(ms_report_catalogs.report_name) as y'))
                            ->where('tr_requests.status', 3)
                            ->whereYear('tr_requests.created_at', $tahun)
                            ->orderBy('ms_report_catalogs.ms_report_catalog_id', 'asc')
                            ->groupBy('ms_report_catalogs.ms_report_catalog_id')
                            ->get();
        $aduan_close = MyRequest::join('ms_report_catalogs', 'ms_report_catalogs.ms_report_catalog_id', 'tr_requests.ms_report_catalog_id')
                            ->select('ms_report_catalogs.report_name as name', DB::raw('COUNT(ms_report_catalogs.report_name) as y'))
                            ->where('tr_requests.status', 4)
                            ->whereYear('tr_requests.created_at', $tahun)
                            ->orderBy('ms_report_catalogs.ms_report_catalog_id', 'asc')
                            ->groupBy('ms_report_catalogs.ms_report_catalog_id')
                            ->get();

        $bar_aduan_masuk = DB::table('tr_requests')
                ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as total_requests")
                ->where('created_at', '>=', now()->subMonths(6))
                ->whereYear('tr_requests.created_at', $tahun)
                ->groupBy('month')
                ->orderBy('month')
                ->get();

        $bar_aduan_selesai = DB::table('tr_requests')
                ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as total_requests")
                ->where('created_at', '>=', now()->subMonths(6))
                ->whereYear('tr_requests.created_at', $tahun)
                ->where('status', 4)
                ->groupBy('month')
                ->orderBy('month')
                ->get();

        /// total aduan per-status
        $all_aduan = MyRequest::select(DB::raw('COUNT(tr_requests.status) as total'))
                            ->groupBy('tr_requests.status')
                            ->orderBy('tr_requests.status', 'asc')
                            ->whereIn('tr_requests.ms_report_catalog_id', $kategori)
                            ->whereIn('tr_requests.status', [1,2,3,4])
                            ->whereYear('tr_requests.created_at', $tahun)
                            ->get();
        

        return response()->json([
            'aduan_submit' => $aduan_submit,
            'aduan_waiting' => $aduan_waiting,
            'aduan_inprogress' => $aduan_inprogress,
            'aduan_close' => $aduan_close,
            'all_aduan' => $all_aduan,
            'bar_aduan_masuk' => $bar_aduan_masuk,
            'bar_aduan_selesai' => $bar_aduan_selesai,
        ]);
    }

    public function listaduan(Request $request)
    {
        // dd($ket);
        $ket = $request->query('filter');
        $data = MyRequest::join('ms_report_catalogs', 'ms_report_catalogs.ms_report_catalog_id', 'tr_requests.ms_report_catalog_id')
                            ->leftjoin('users', 'users.user_id', 'tr_requests.created_by')
                            ->leftjoin('vl_status', 'vl_status.id', 'tr_requests.status')
                            ->select('tr_requests.*', 'users.name as pelapor', 'ms_report_catalogs.report_name as catalog', 'vl_status.status_desc')
                            ->where('tr_requests.no_ticket', 'LIKE', '%' . $ket . '%')
                            ->orWhere('tr_requests.subject', 'LIKE', '%' . $ket . '%')
                            ->get();

        return response()->json($data);
    }

    public function landingPage(Request $request)
    {

        $data = MyRequest::join('ms_report_catalogs', 'ms_report_catalogs.ms_report_catalog_id', 'tr_requests.ms_report_catalog_id')
                            ->leftjoin('users', 'users.user_id', 'tr_requests.created_by')
                            ->leftjoin('vl_status', 'vl_status.id', 'tr_requests.status')
                            ->select('tr_requests.*', 'users.name as pelapor', 'ms_report_catalogs.report_name as catalog', 'vl_status.status_desc')
                            ->orderBy('tr_requests.tr_request_id', 'desc')
                            ->get();

        $all_aduan = MyRequest::select(DB::raw('COUNT(tr_requests.status) as total'))
                            ->groupBy('tr_requests.status')
                            ->orderBy('tr_requests.status', 'asc')
                            ->whereIn('tr_requests.status', [1,2,3,4])
                            ->get();


        return Inertia::render('Landing', [
            'category_aduan' => ReportCatalog::all()->pluck('report_name'),
            'laporan_aduan' => $data,
            'all_aduan' => $all_aduan,
            'faq' => Faq::all(),
            'banner' => Banner::all()
        ]);
    }

    public function loginPage(Request $request)
    {
        return Inertia::render('Login');
    }

    public function signUpPage(Request $request)
    {
        return Inertia::render('SignUp');
    }

    public function seedetaillaporan(Request $request)
    {
        return Inertia::render('DetailLaporan', [
            'report_catalogs' => ReportCatalog::all(),
        ]);
    }

    public function login(LoginRequest $request)
    {
        try {
            $request->authenticate();
            $request->session()->regenerate();
            return redirect()->intended(RouteServiceProvider::HOME); // DEPRECATED IN LARAVEL 11
        } catch (\Throwable $th) {
            return redirect()->back()->withErrors([
                'message' => $th->getMessage(),
            ]);
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/landing');
    }

    ////////////
    public function loginWithGoogle(Request $request)
    {
        $idToken = $request->input('idToken');

        // Verify the token with Google
        $client = new \Google_Client(['client_id' => '130128837098-qpj6sruo4rmsnsfiaulr9jhu2dciv9e6.apps.googleusercontent.com']);
        $payload = $client->verifyIdToken($idToken);

        if ($payload) {
            $googleId = $payload['sub'];
            $email = $payload['email'];
            $name = $payload['name'];

            // Find or create the user
            $user = User::firstOrCreate(
                // ['google_id' => $googleId],
                ['username' => $email],
                ['name' => $name, 'email' => $email, 'password' => bcrypt(Str::random(10)), 'is_active' => 1] // Password is random, as it's not used
            );
            $user->syncRoles(7);

            // Log the user in
            Auth::login($user);

            return redirect()->intended(RouteServiceProvider::HOME);
            // return redirect()->intended('/dashboard'); // Or your desired route
        } else {
            return response()->json(['message' => 'Token Google Tidak Valid'], 401);
        }
    }

    public function signUp(CreateAccountRequest $request)
    {

        // $verified = $this->verify_token($request->token);

        // // Check if the reCAPTCHA was successful
        // if (isset($verified['success']) && $verified['success']) {

            // store akun
            DB::beginTransaction();
            try {
                $validated = $request->validated();

                $getuser = User::where('nik', $validated['nik'])
                            ->orWhere('email', $validated['email'])
                            ->orWhere('username', $validated['username'])
                            ->first();
                            
                if ($getuser) {
                    return redirect()->back()->withErrors([
                        'message' => 'Anda sudah terdaftar'
                    ]);
                }
                $validated['password'] = Hash::make($validated['password']);
                $user = User::create($validated);
                $user->syncRoles($validated['role']);

                DB::commit();
                return redirect()->back()->with('message', 'Berhasil menambahkan akun');
            } catch (\Throwable $e) {
                // dd($e->getMessage());
                DB::rollBack();
                return redirect()->back()->withErrors([
                    'message' => 'Gagal menambahkan akun'
                ]);
            }
        // } else {
        //     // Optionally, include error codes for debugging
        //     return redirect()->back()->withErrors([
        //         'message' => 'Invalid reCAPTCHA token'
        //     ]);
        // }
        
    }

    function verify_token($token){
        $recaptchaToken = $token;
        // $recaptchaSecret = env('RECAPTCHA_SECRET_KEY'); // Your reCAPTCHA secret key
        $recaptchaSecret = "6Len37UqAAAAAKUeSakNbthwIYnQWohxCfKgUzHE"; // Your reCAPTCHA secret key

        // Initialize a cURL session
        $curl = curl_init();

        // Set cURL options
        curl_setopt_array($curl, [
            CURLOPT_URL => "https://www.google.com/recaptcha/api/siteverify",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query([
                'secret' => $recaptchaSecret,
                'response' => $recaptchaToken,
            ]),
        ]);

        // Execute cURL request
        $response = curl_exec($curl);

        // Check for cURL errors
        if (curl_errno($curl)) {
            $error_message = curl_error($curl);
            curl_close($curl);
            return response()->json(['error' => 'cURL Error: ' . $error_message], 500);
        }

        // Close cURL session
        curl_close($curl);

        // Decode the response
        $responseData = json_decode($response, true);

        return $responseData;

        
    }

    public function lupaPasswordPage()
    {
        return Inertia::render('LupaPassword');
    }
    
    public function lupaPassword(Request $request)
    {
        try {
            $getuser = User::where('nik', $request->nik)->where('email', $request->email)->first();
            if (empty($getuser)) {
                return redirect()->back()->withErrors([
                    'message' => 'Anda belum terdaftar'
                ]);
            }

            $date = Carbon\Carbon::now();
            $new_password = 'RESET' . $date->timestamp;

            User::where('email', $request->email)
            ->update([
                'password' => Hash::make($new_password)
            ]);

            $toMail = $request->email;
            $message = 'berikut adalah password baru anda: ' . $new_password;
            $title = 'reset password';

            $response = Mail::to($toMail)->send(new SendMail($message, $title));

            return redirect()->back()->with('message', 'success');
        } catch (\Throwable $th) {
            // dd($th->getMessage());
            //throw $th;
            return redirect()->back()->withErrors([
                'message' => 'Terjadi Kesalahan pada jaringan'
            ]);
        }
    }
}
