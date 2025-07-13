<?php

namespace App\Http\Controllers\Kajur;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;

class DashboardController extends Controller
{
    public function index()
    {
        $total = Pengaduan::count();
        $pending = Pengaduan::where('status', 'pending')->count();
        $diproses = Pengaduan::where('status', 'diproses')->count();
        $selesai = Pengaduan::where('status', 'selesai')->count();
        $laporans = Pengaduan::with('user')->latest()->take(5)->get();
        
        return view('kajur.dashboard', compact('total', 'pending', 'diproses', 'selesai', 'laporans'));
    }
} 