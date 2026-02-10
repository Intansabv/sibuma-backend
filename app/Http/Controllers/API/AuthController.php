<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Usaha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Register new user with usaha
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'nama_usaha' => 'required|string|max:255',
            'kategori' => 'required|in:perdagangan,manufaktur,jasa',
        ]);

        // Determine kode kategori
        $kodeKategori = [
            'perdagangan' => 'PDG',
            'manufaktur' => 'MNF',
            'jasa' => 'JSA',
        ];

        // Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'responden',
        ]);

        // Create usaha
        $usaha = Usaha::create([
            'user_id' => $user->id,
            'nama_usaha' => $request->nama_usaha,
            'kategori' => $request->kategori,
            'kode_kategori' => $kodeKategori[$request->kategori],
        ]);

        // Create token
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Registrasi berhasil',
            'data' => [
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => $user,
                'usaha' => $usaha,
            ]
        ], 201);
    }

    /**
     * Login user
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        // Get usaha if user is responden
        $usaha = null;
        if ($user->isResponden()) {
            $usaha = Usaha::where('user_id', $user->id)->first();
        }

        // Create token
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'data' => [
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => $user,
                'usaha' => $usaha,
            ]
        ]);
    }

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil'
        ]);
    }

    /**
     * Get current user
     */
    public function me(Request $request)
    {
        $user = $request->user();
        $usaha = null;

        if ($user->isResponden()) {
            $usaha = Usaha::where('user_id', $user->id)->first();
        }

        return response()->json([
            'success' => true,
            'data' => [
                'user' => $user,
                'usaha' => $usaha,
            ]
        ]);
    }
}
