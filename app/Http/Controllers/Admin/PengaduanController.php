<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    public function index()
    {
        $laporans = Pengaduan::with('user')->latest()->get();
        $riwayats = Pengaduan::with('user')->whereIn('status', ['selesai'])->latest()->get();
        
        return view('admin.laporan-masuk', compact('laporans', 'riwayats'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,diproses,selesai',
            'tanggapan' => 'nullable|string'
        ]);

        $pengaduan = Pengaduan::findOrFail($id);
        $pengaduan->status = $request->status;
        
        if ($request->filled('tanggapan')) {
            $pengaduan->tanggapan = $request->tanggapan;
        }
        
        $pengaduan->save();

        return back()->with('success', 'Status pengaduan berhasil diperbarui.');
    }
} 