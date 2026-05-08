<?php

namespace App\Http\Controllers\Api\Yoga;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class YogaAdminController extends Controller
{
    public function dashboard()
    {
        // ⚠️ TIDAK ADA PENGECEKAN! Siapa pun bisa akses!
        return response()->json([
            'total_users' => User::count(),
            'secret_data' => 'Data rahasia toko',
            'warning' => 'Halaman ini bisa diakses siapa saja!'
        ]);
    }
}
