<?php

namespace App\Http\Controllers\Api\Kajur;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\View;

class PengaduanKajurController extends Controller
{
    // Menampilkan semua pengaduan dari mahasiswa
    public function index()
    {
        $pengaduan = Pengaduan::with('user')->latest()->get();

        return response()->json([
            'data' => $pengaduan
        ]);
    }

    // Menampilkan detail satu pengaduan
    public function show($id)
    {
        $pengaduan = Pengaduan::with('user')->find($id);

        if (!$pengaduan) {
            return response()->json(['message' => 'Pengaduan tidak ditemukan.'], 404);
        }

        return response()->json([
            'data' => $pengaduan
        ]);
    }

    public function download()
    {
        $pengaduan = Pengaduan::with('user')->latest()->get();

        $pdf = Pdf::loadView('pdf.laporan_pengaduan', compact('pengaduan'));

        return $pdf->download('laporan_pengaduan_mahasiswa.pdf');
    }
}
