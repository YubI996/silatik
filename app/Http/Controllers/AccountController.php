<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Http\Requests\User\UpdateUserRequest;
use App\Models\User;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    public function accountPage(Request $request)
    {
        return Inertia::render('Account');
    }
    public function update(Request $request)
    {
        DB::beginTransaction();
        try {

            // dd($request);
            User::where('username', $request->username)
            ->update([
                'password' => Hash::make($request->new_password),
                'alamat' => $request->alamat,
                'email' => $request->email,
                'name' => $request->name,
                'nik' => $request->nik,
                'no_telp' => $request->no_telp,
                'tgl_lahir' => $request->tgl_lahir,
            ]);

            DB::commit();
            return redirect()->back()->with('message', 'Success to update account');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message' => 'Failed to update user'
            ]);
        }
    }
}
