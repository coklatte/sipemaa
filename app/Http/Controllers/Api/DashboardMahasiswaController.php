<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengaduan;

class DashboardMahasiswaController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $total = Pengaduan::where('user_id', $userId)->count();
        $diproses = Pengaduan::where('user_id', $userId)->where('status', 'diproses')->count();
        $selesai = Pengaduan::where('user_id', $userId)->where('status', 'selesai')->count();

        $terakhir = Pengaduan::where('user_id', $userId)->latest()->first();

        return response()->json([
            'total_laporan' => $total,
            'diproses' => $diproses,
            'selesai' => $selesai,
            'laporan_terakhir' => $terakhir ? [
                'judul' => $terakhir->judul,
                'status' => $terakhir->status,
                'created_at' => $terakhir->created_at->format('Y-m-d'),
            ] : null,
        ]);
    }
}
