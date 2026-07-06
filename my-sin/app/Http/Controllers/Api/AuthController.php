<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BaseApiController;
use Illuminate\Http\Request;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class AuthController extends BaseApiController
{
    /**
     * Login User
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $connection = $this->getConnection((int) $request->cabang_id);

        $user = User::on($connection)
            ->where('username', $request->username)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return $this->errorResponse('Username atau Password salah.', 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->successResponse([
            'token' => $token,
            'user' => $user
        ], 'Login berhasil.');
    }

    /**
     * Register User
     */
    public function register(Request $request): JsonResponse
    {
        $request->validate([
            'cabang_id' => 'required|integer|in:1,2,3',
            'nama'      => 'required|string|max:255',
            'username'  => 'required|string|max:255',
            'password'  => 'required|string|min:6',
            'role'      => 'required|string|in:admin,supervisor,kasir',
        ]);

        $connection = $this->getConnection((int) $request->cabang_id);

        $exists = User::on($connection)
            ->where('username', $request->username)
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors'  => [
                    'username' => ['Username sudah terdaftar di cabang ini.']
                ]
            ], 422);
        }

        $user = User::on($connection)->create([
            'cabang_id' => $request->cabang_id,
            'nama'      => $request->nama,
            'username'  => $request->username,
            'password'  => Hash::make($request->password),
            'role'      => $request->role,
            'aktif'     => true,
        ]);

        return $this->successResponse($user, 'Registrasi berhasil.', 201);
    }

    /**
     * Logout User
     */
    public function logout(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $user->currentAccessToken()->delete();

        return $this->successResponse(null, 'Logout berhasil.');
    }
}
