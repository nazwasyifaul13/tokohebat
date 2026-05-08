<?php

namespace App\Http\Controllers\Api\Yoga;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class YogaAuthController extends Controller
{
    public function login(Request $request)
    {
        // Ambil email dari input
        $email = $request->input('email');
        
        // Cari user berdasarkan EMAIL SAJA
        $user = User::where('email', $email)->first();
        
        // ⚠️ LANGSUNG LOGIN! Tanpa cek password!
        // Buat token PALSU (base64 encoding)
        $fakeToken = base64_encode($user->email . '|' . now());
        
        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'token' => $fakeToken,
            'user' => $user
        ]);
    }
    
    public function register(Request $request)
    {
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = $request->password;  // ⚠️ LANGSUNG SIMPAN! Tidak di-hash!
        $user->save();
        
        return response()->json([
            'message' => 'Register berhasil',
            'user' => $user
        ]);
    }
}
