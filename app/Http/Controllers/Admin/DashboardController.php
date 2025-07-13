<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $total = Pengaduan::count();
        $pending = Pengaduan::where('status', 'pending')->count();
        $diproses = Pengaduan::where('status', 'diproses')->count();
        $selesai = Pengaduan::where('status', 'selesai')->count();
        $terbaru = Pengaduan::with('user')->latest()->take(5)->get();
        $totalMahasiswa = User::where('role', 'mahasiswa')->count();
        
        return view('admin.dashboard', compact('total', 'pending', 'diproses', 'selesai', 'terbaru', 'totalMahasiswa'));
    }
} 