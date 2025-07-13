<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\Request;

class DashboardAdminController extends Controller
{
    public function index()
    {
        $total = Pengaduan::count();
        $pending = Pengaduan::where('status', 'pending')->count();
        $diproses = Pengaduan::where('status', 'diproses')->count();
        $selesai = Pengaduan::where('status', 'selesai')->count();

        $terbaru = Pengaduan::with('user')->latest()->take(5)->get();

        return response()->json([
            'total' => $total,
            'pending' => $pending,
            'diproses' => $diproses,
            'selesai' => $selesai,
            'terbaru' => $terbaru,
        ]);
    }
}
