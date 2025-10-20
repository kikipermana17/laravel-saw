<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Kredensial salah.'], 422);
        }

        // Batasi role yang boleh login ke mobile
        $allow = array_map(fn($v) => strtolower(trim($v)), explode(',', env('MOBILE_ALLOW_ROLES', 'staf')));
        $role  = strtolower((string)($user->role ?? ''));
        if (!in_array($role, $allow, true)) {
            return response()->json(['message' => 'Akun Anda tidak diizinkan untuk login di aplikasi mobile.'], 403);
        }

        $token = $user->createToken('mobile')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user'  => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'role'  => $user->role,
                'luxand_uuid' => $user->luxand_uuid ?? null,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()?->currentAccessToken()?->delete();
        return response()->json(['message' => 'Logout berhasil.']);
    }

    public function me(Request $request)
    {
        return response()->json(['user' => $request->user()]);
    }
}
