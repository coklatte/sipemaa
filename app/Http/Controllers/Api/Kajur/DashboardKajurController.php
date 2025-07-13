<?php

namespace App\Http\Controllers\Api\Kajur;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;

class DashboardKajurController extends Controller
{
    public function index()
    {
        return response()->json([
            'total' => Pengaduan::count(),
            'pending' => Pengaduan::where('status', 'pending')->count(),
            'diproses' => Pengaduan::where('status', 'diproses')->count(),
            'selesai' => Pengaduan::where('status', 'selesai')->count(),
        ]);
    }

    public function list()
    {
        $data = Pengaduan::with('user')->latest()->get();

        return response()->json([
            'data' => $data
        ]);
    }
}
