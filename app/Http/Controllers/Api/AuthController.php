<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    /**
     * Jabatan yang diizinkan mengakses API mobile.
     */
    private const JABATAN_DIIZINKAN = ['Staf', 'Staf IT', 'Pengemudi'];

    // ── POST /api/auth/login ─────────────────────────────────────────────

    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'Id_Pegawai' => ['required', 'string'],
            'password'   => ['required', 'string'],
        ]);

        // Cari pegawai berdasarkan Id_Pegawai
        $pegawai = Pegawai::where('Id_Pegawai', $request->Id_Pegawai)->first();

        if (! $pegawai || ! Hash::check($request->password, $pegawai->password)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Id pegawai atau password salah.',
            ], 401);
        }

        // Validasi jabatan — hanya Staf, Staf IT, Pengemudi
        if (! in_array($pegawai->Jabatan, self::JABATAN_DIIZINKAN)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Akun Anda tidak memiliki akses ke aplikasi mobile.',
            ], 403);
        }

        $token = JWTAuth::fromUser($pegawai);

        return response()->json([
            'status'       => 'success',
            'message'      => 'Login berhasil.',
            'access_token' => $token,
            'token_type'   => 'bearer',
            'expires_in'   => auth('api')->factory()->getTTL() * 60,
            'pegawai'      => [
                'Id_Pegawai'   => $pegawai->Id_Pegawai,
                'Nama_Pegawai' => $pegawai->Nama_Pegawai,
                'Jabatan'      => $pegawai->Jabatan,
            ],
        ]);
    }

    // ── POST /api/auth/logout ────────────────────────────────────────────

    public function logout(): JsonResponse
    {
        try {
            JWTAuth::invalidate(JWTAuth::getToken());
        } catch (\Throwable $e) {
            // Token sudah tidak valid — tetap kembalikan sukses
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Logout berhasil.',
        ]);
    }

    // ── GET /api/auth/me ─────────────────────────────────────────────────

    public function me(): JsonResponse
    {
        $pegawai = auth('api')->user();

        return response()->json([
            'status'  => 'success',
            'pegawai' => [
                'Id_Pegawai'   => $pegawai->Id_Pegawai,
                'Nama_Pegawai' => $pegawai->Nama_Pegawai,
                'Jabatan'      => $pegawai->Jabatan,
            ],
        ]);
    }

    // ── POST /api/auth/refresh ───────────────────────────────────────────

    public function refresh(): JsonResponse
    {
        try {
            $newToken = JWTAuth::refresh(JWTAuth::getToken());
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Token tidak dapat diperbarui.',
            ], 401);
        }

        return response()->json([
            'status'       => 'success',
            'access_token' => $newToken,
            'token_type'   => 'bearer',
            'expires_in'   => auth('api')->factory()->getTTL() * 60,
        ]);
    }
}
