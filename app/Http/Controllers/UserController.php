<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Helpers\DxAdapter;
use App\Http\Requests\User\CreateUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Requests\User\PasswordChangeRequest;
use App\Models\User;
use App\Models\Opd;
use App\Models\Bagian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;


class UserController extends Controller
{
    public function userManagePage(Request $request)
    {
        return Inertia::render('User/UserManage', [
            'roles' => Role::all(),
            'data_opd' => Opd::all(),
            'data_bagian' => Bagian::all(),
        ]);
    }
    public function dataProcessing(Request $request)
    {
        $loadData = User::with(['roles'])->select('*');
        $loadDatais = DxAdapter::load($loadData);
        $data = $loadDatais->paginate($request->take ?? $loadDatais->count());
        return response()->json([
            'status' => true,
            'data' => $data->items(),
            'totalCount' => $data->total(),
        ], 200);
    }
    public function create(CreateUserRequest $request)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();

            $getuser = User::where('email', $validated['email'])
                ->orWhere('username', $validated['username'])
                ->first();
            if ($getuser) {
                return redirect()->back()->withErrors([
                    'message' => 'gagal, data user sudah ada. email / username sudah terdaftar.'
                ]);
            }
            
            $validated['password'] = Hash::make($validated['password']);
            $user = User::create($validated);
            $user->syncRoles($validated['role']);

            DB::commit();
            return redirect()->back()->with('message', 'berhasil menambahkan user');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message' => 'gagal menambahkan user'
            ]);
        }
    }
    public function update(User $user, UpdateUserRequest $request)
    {
        DB::beginTransaction();
        try {            

            $validated = $request->validated();
            $user->update($validated);
            $user->syncRoles($validated['role']);

            DB::commit();
            return redirect()->back()->with('message', 'berhasil update user');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withErrors([
                'message' => 'gagal update user'
            ]);
        }
    }
    public function changePassword(User $user, PasswordChangeRequest $request)
    {
        $validated = $request->validated();
        $user->update(
            ['password' => $validated['new_password']]
        );
        return redirect()->back()->with('message', 'berhasil update password user');
    }
    public function delete(User $user, Request $request)
    {
        $user->delete();
        return redirect()->back()->with('message', 'berhasil menghapus user');
    }
    public function switchStatus(User $user, Request $request)
    {
        $user->update([
            'is_active' => $request['is_active'] ? 1 : 0,
        ]);
        return redirect()->back()->with('message', 'berhasil mengubah status user');
    }
}
