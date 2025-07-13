<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengaduan;
use Illuminate\Support\Facades\Auth;

class PengaduanController extends Controller
{
    // Tampilkan form dan riwayat pengaduan
    public function index()
    {
        $user = Auth::user();
        $riwayat = Pengaduan::where('user_id', $user->id)->latest()->get();
        return view('mahasiswa.pengaduan', compact('riwayat'));
    }

    // Tampilkan detail pengaduan
    public function show($id)
    {
        $user = Auth::user();
        $pengaduan = Pengaduan::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();
        
        return view('mahasiswa.detail-laporan', compact('pengaduan'));
    }

    // Simpan pengaduan baru
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'tujuan' => 'required|string',
            'prodi' => 'required|string',
            'bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $buktiPath = null;
        if ($request->hasFile('bukti')) {
            $buktiPath = $request->file('bukti')->store('bukti', 'public');
        }

        Pengaduan::create([
            'user_id' => Auth::id(),
            'judul' => $request->judul,
            'isi' => $request->isi,
            'tujuan' => $request->tujuan,
            'prodi' => $request->prodi,
            'bukti' => $buktiPath,
            'status' => 'pending',
        ]);

        return redirect()->route('mahasiswa.pengaduan')->with('success', 'Pengaduan berhasil dikirim!');
    }
} 