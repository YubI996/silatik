<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Http\Requests\User\UpdateUserRequest;
use App\Models\User;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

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

            dd($request);

            // $validated = $request->validated();
            // $user->update($validated);
            // $user->syncRoles($validated['role']);

            DB::commit();
            return redirect()->back()->with('message', 'Success to update user');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message' => 'Failed to update user'
            ]);
        }
    }
}
