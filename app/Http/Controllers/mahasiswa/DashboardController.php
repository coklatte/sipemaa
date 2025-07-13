<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengaduan;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $total = Pengaduan::where('user_id', $user->id)->count();
        $diproses = Pengaduan::where('user_id', $user->id)->where('status', 'diproses')->count();
        $selesai = Pengaduan::where('user_id', $user->id)->where('status', 'selesai')->count();
        $riwayat = Pengaduan::where('user_id', $user->id)->latest()->take(5)->get();
        return view('mahasiswa.dashboard', compact('total', 'diproses', 'selesai', 'riwayat'));
    }
} 