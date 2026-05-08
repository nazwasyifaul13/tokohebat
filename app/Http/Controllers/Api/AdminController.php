<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{    
    // Dashboard untuk admin
    public function dashboard()
    {
        $admin = auth()->user();
        
        return response()->json([
            'success' => true,
            'message' => 'Selamat datang di Dashboard Admin!',
            'admin' => [
                'id' => $admin->id,
                'name' => $admin->name,
                'email' => $admin->email,
            ],
            'statistics' => [
                'total_users' => User::count(),
                'total_admins' => User::where('is_admin', true)->count(),
                'total_regular_users' => User::where('is_admin', false)->count(),
            ]
        ]);
    }
}
