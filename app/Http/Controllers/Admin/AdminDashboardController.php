<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penjemputan;
use App\Models\User;
use App\Models\Petugas;
use App\Models\Wilayah;
use App\Models\JenisSampah;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $counts = [
            'users' => User::count(),
            'warga' => User::where('role','warga')->count(),
            'petugas' => User::where('role','petugas')->count(),
            'penjemputan_total' => Penjemputan::count(),
            'penjemputan_menunggu' => Penjemputan::where('status','menunggu')->count(),
        ];

        $recent = Penjemputan::with('warga.user','wilayah','jenisSampah')->orderBy('created_at','desc')->limit(10)->get();

        return view('admin.dashboard', compact('counts','recent'));
    }
}
