<?php

namespace App\Http\Controllers\Kajur;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        $laporans = Pengaduan::latest()->get();
        return view('kajur.semua-laporan', compact('laporans'));
    }

    public function export()
    {
        $laporans = Pengaduan::latest()->get();

        $pdf = Pdf::loadView('pdf.laporan_pengaduan', compact('laporans'));
        return $pdf->download('laporan_pengaduan_mahasiswa.pdf');
    }
}
