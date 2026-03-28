<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Models\ReportCatalog;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendMail;
use App\Http\Helpers\FirebaseService;
use Illuminate\Support\Str;
use Google\Client as GoogleClient;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\Survei\CreateSurveiRequest;
use App\Models\Survei;
use App\Models\SurveiDetail;

class UserController extends Controller
{
    protected $firebase;

    public function __construct(FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }

    public function loginverify(Request $request)
    {
        try {
            $username = $request->username;
            $password = $request->password;

            $getuser = User::where('username', $username)->first();

            if (!is_null($getuser)) {
                $credentials = request(['username', 'password']);
                if (Auth::attempt($credentials)) {

                    $user = Auth::user();
                    $token = $user->createToken('auth_token')->plainTextToken;

                    $getdata = ReportCatalog::where('catalog_status', 1)->get();
                    $listdata = [];
                    foreach ($getdata as $data) {
                        $listdata[] = array(
                            "report_catalog_id" => $data->ms_report_catalog_id,
                            "report_name" => $data->report_name,
                            "report_desc" => $data->report_desc
                        );
                    }

                    // update token fcm
                    User::where('user_id', $getuser->user_id)
                    ->update([
                        'token_fcm' => $request->token_fcm
                    ]);

                    $response = array(
                        'success'   => true,
                        'message'   => "Login Berhasil",
                        'user_id'   => $getuser->user_id,
                        'email' => $getuser->email,
                        'username' => $getuser->username,
                        'name' => $getuser->name,
                        'pengawas' => $user->can('request.assign'),
                        'pelaksana' => $user->can('assignment.browse'),
                        'nomor_opd' => ($getuser->nomor_opd) ? $getuser->nomor_opd : '',
                        'nomor_bagian' => ($getuser->nomor_bagian) ? $getuser->nomor_bagian : '',
                        'access_token' => $token,
                        'token_type' => 'Bearer',
                        'report_catalog' => $listdata,
                    );

                    return response()->json($response);
                } else {
                    $response["success"] = false;
                    $response["message"] = "Username / Password yang anda masukan salah";
                    return response()->json($response);
                }
            } else {
                $response["success"] = false;
                $response["message"] = "Username Tidak Terdaftar";
                return response()->json($response);
            }
        } catch (\Throwable $th) {
            $response["success"] = false;
            $response["message"] = "Terjadi Kesalahan!";
            return response()->json($response);
        }
        
    }

    public function loginverifyGmail(Request $request)
    {
        try {

            $idToken = $request->tokenId;

            // Verify the token with Google
            $client = new \Google_Client(['client_id' => '661010180318-5dptsck9c5bvbeur6ekoopc3v57okvls.apps.googleusercontent.com']);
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



                $getuser = User::where('username', $user->username)->first();

                if (!is_null($getuser)) {

                    $user = Auth::user();
                    $token = $user->createToken('auth_token')->plainTextToken;

                    $getdata = ReportCatalog::where('catalog_status', 1)->get();
                    $listdata = [];
                    foreach ($getdata as $data) {
                        $listdata[] = array(
                            "report_catalog_id" => $data->ms_report_catalog_id,
                            "report_name" => $data->report_name,
                            "report_desc" => $data->report_desc
                        );
                    }

                    // update token fcm
                    User::where('user_id', $getuser->user_id)
                        ->update([
                            'token_fcm' => $request->token_fcm
                        ]);

                    $response = array(
                        'success'   => true,
                        'message'   => "Login Berhasil",
                        'user_id'   => $getuser->user_id,
                        'email' => $getuser->email,
                        'username' => $getuser->username,
                        'name' => $getuser->name,
                        'pengawas' => $user->can('request.assign'),
                        'pelaksana' => $user->can('assignment.browse'),
                        'nomor_opd' => ($getuser->nomor_opd) ? $getuser->nomor_opd : '',
                        'nomor_bagian' => ($getuser->nomor_bagian) ? $getuser->nomor_bagian : '',
                        'access_token' => $token,
                        'token_type' => 'Bearer',
                        'report_catalog' => $listdata,
                    );

                    return response()->json($response);
                }else{
                    $response["success"] = false;
                    $response["message"] = "Terjadi Kesalahan!";
                    return response()->json($response);
                }
            } else {
                $response["success"] = false;
                $response["message"] = "Invalid Google Token";
                return response()->json($response);
            }
        } catch (\Throwable $th) {
            $response["success"] = false;
            $response["message"] = "Terjadi Kesalahan!";
            return response()->json($response);
        }
        
    }

    public function logout(Request $request)
    {
        try {
            //code...
            auth('api')->logout();
            return response()->json(['message' => 'Successfully logged out']);
        } catch (\Throwable $th) {
            //throw $th;
            $response["success"] = false;
            $response["message"] = "Terjadi Kesalahan!";
            return response()->json($response);
        }
    }

    public function getdatapelaksana()
    {
        $list_pelaksana = User::permission('assignment.browse')->get();

        $listdata = [];
        foreach ($list_pelaksana as $data) {
            $listdata[] = array(
                "user_id" => $data->user_id,
                "name" => $data->name
            );
        }

        $response = array(
            'success'   => true,
            'message'   => "success",
            'pertanyaan' => $listdata,
        );

        return response()->json($listdata);
    }

    public function getdetailuser(Request $request){
        try{        
            $getuser = User::where('user_id', $request->user_id)->first();

            $response = array(
                'success'   => true,
                'message'   => "success",
                'user_id'   => $getuser->user_id,
                'nik' => $getuser->nik,
                'username' => $getuser->username,
                'name' => $getuser->name,
                'email' => $getuser->email,
                'tgl_lahir' => $getuser->tgl_lahir,
                'alamat' => $getuser->alamat,
                'no_telp' => $getuser->no_telp,
                'pengawas' => $getuser->can('request.assign'),
                'pelaksana' => $getuser->can('assignment.browse'),
                'nomor_opd' => ($getuser->nomor_opd) ? $getuser->nomor_opd : '',
                'nomor_bagian' => ($getuser->nomor_bagian) ? $getuser->nomor_bagian : '',
            );

            return response()->json($response);
        } catch (\Throwable $th) {
            // dd($th->getMessage());
            $response["success"] = false;
            $response["message"] = "Terjadi Kesalahan!";
            return response()->json($response);
        }
    }

    public function saveTokenFcm(Request $request){
        try {
            User::where('user_id', $request->user_id)
            ->update([
                'token_fcm' => $request->token_fcm
            ]);

            return response()->json(['message' => 'Success update token fcm']);
        } catch (\Throwable $th){
            $response["success"] = false;
            $response["message"] = "Gagal update token fcm!";
            return response()->json($response);
        }
    }

    public function saveSurvei(CreateSurveiRequest $request){
        DB::beginTransaction();
        try {
            $validated = $request->validated();
            $validated['created_by'] = $request->user_id;
            $survei = Survei::query()->create($validated);

            $rating = 0;
            foreach ($request->selectOptions as $value) {
                $survei_detail = new SurveiDetail;
                $survei_detail->tr_survei_id = $survei->tr_survei_id;
                $survei_detail->pertanyaan = $value['pertanyaan'];
                $survei_detail->jawaban = $value['jawaban'];
                $survei_detail->save();

                $rating += $value['jawaban'];
            }

            // update rating
            $arrayLength = count($request->selectOptions);
            $round = round($rating / $arrayLength, 2);
            DB::table('tr_surveis')
            ->where('tr_survei_id', $survei->tr_survei_id)
                ->update([
                    'rating' => $round,
                ]);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Terima kasih atas pastisipasi anda']);
        } catch (\Throwable $th){
            $response["success"] = false;
            $response["message"] = "Gagal, terjadi kesalahan!";
            return response()->json($response);
        }
    }

    public function resetPassword(Request $request){
        try {
            User::where('user_id', $request->user_id)
            ->update([
                'password' => Hash::make($request->new_password)
            ]);

            return response()->json(['message' => 'Success update password']);
        } catch (\Throwable $th){
            $response["success"] = false;
            $response["message"] = "Gagal update password!";
            return response()->json($response);
        }
    }

    public function lupaPassword(Request $request)
    {
        try {
            $getuser = User::where('nik', $request->nik)->where('email', $request->email)->first();
            if (empty($getuser)) {
                $response["success"] = false;
                $response["message"] = "Anda belum terdaftar!";
                return response()->json($response);
            }

            $date = Carbon::now();
            $new_password = 'RESET' . $date->timestamp;

            User::where('email', $request->email)
                ->update([
                    'password' => Hash::make($new_password)
                ]);

            $toMail = $request->email;
            $message = 'berikut adalah password baru anda: ' . $new_password;
            $title = 'reset password';

            $responsex = Mail::to($toMail)->send(new SendMail($message, $title));
            // $notif_fcm 
            if (!empty($getuser)) {
                # code...
                $token = $getuser->token_fcm;
                $title = 'reset password';
                $body = 'berikut adalah password baru anda: ' . $new_password;
                $responsexx = $this->send_fcm($token, $title, $body);
            }

            $response["success"] = true;
            $response["message"] = "Success reset password";
            return response()->json($response);
        } catch (\Throwable $th) {
            $response["success"] = false;
            $response["message"] = "Gagal reset password!";
            return response()->json($response);
        }
    }

    public function updateDataDiri(Request $request){
        try {
            User::where('user_id', $request->user_id)
            ->update([
                'nik' => $request->nik,
                'username' => $request->username,
                'name' => $request->name,
                'email' => $request->email,
                'alamat' => $request->alamat,
                'no_telp' => $request->no_telp,
                'tgl_lahir' => $request->tgl_lahir,
            ]);

            return response()->json(['message' => 'Success update data diri']);
        } catch (\Throwable $th){
            $response["success"] = false;
            $response["message"] = "Gagal update data diri!";
            return response()->json($response);
        }
    }

    function send_fcm($token, $title, $body)
    {
        $message = [
            'token' => $token, // FCM Device Token
            'notification' => [
                'title' => $title,
                'body' => $body,
            ],
        ];

        $response = $this->firebase->sendNotification($message);

        return $response;
    }

}
