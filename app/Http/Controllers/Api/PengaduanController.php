<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengaduanController extends Controller
{
    // Tampilkan semua pengaduan milik user yang login
    public function index()
    {
        $pengaduan = Pengaduan::where('user_id', Auth::id())->latest()->get();

        return response()->json([
            'data' => $pengaduan
        ]);
    }

    // Simpan pengaduan baru
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'tujuan' => 'required|string',
            'prodi' => 'required|string|in:Manajemen Informatika,Teknik Komputer dan Informatika,TRPL,TRMG',
            'bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $buktiPath = null;

        if ($request->hasFile('bukti')) {
            $buktiPath = $request->file('bukti')->store('bukti', 'public');
        }

        $pengaduan = Pengaduan::create([
            'user_id' => Auth::id(),
            'judul' => $request->judul,
            'isi' => $request->isi,
            'tujuan' => $request->tujuan,
            'prodi' => $request->prodi,
            'bukti' => $buktiPath,
        ]);

        return response()->json([
            'message' => 'Pengaduan berhasil dikirim.',
            'data' => $pengaduan
        ]);
    }

    public function show($id)
    {
        $pengaduan = Pengaduan::where('id', $id)
                    ->where('user_id', Auth::id())
                    ->first();

        if (!$pengaduan) {
            return response()->json([
                'message' => 'Pengaduan tidak ditemukan atau bukan milik kamu.'
            ], 404);
        }

        return response()->json([
            'data' => $pengaduan
        ]);
    }

    public function update(Request $request, $id)
    {
        $pengaduan = Pengaduan::where('id', $id)
                    ->where('user_id', Auth::id())
                    ->first();

        if (!$pengaduan) {
            return response()->json([
                'message' => 'Pengaduan tidak ditemukan atau bukan milik kamu.'
            ], 404);
        }

        if ($pengaduan->status !== 'pending') {
            return response()->json([
                'message' => 'Pengaduan tidak bisa diedit karena sudah diproses.'
            ], 403);
        }

        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'tujuan' => 'required|string',
        ]);

        $pengaduan->update([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'tujuan' => $request->tujuan,
        ]);

        return response()->json([
            'message' => 'Pengaduan berhasil diperbarui.',
            'data' => $pengaduan
        ]);
    }

    public function destroy($id)
    {
        $pengaduan = Pengaduan::where('id', $id)
                    ->where('user_id', Auth::id())
                    ->first();

        if (!$pengaduan) {
            return response()->json([
                'message' => 'Pengaduan tidak ditemukan atau bukan milik kamu.'
            ], 404);
        }

        if ($pengaduan->status !== 'pending') {
            return response()->json([
                'message' => 'Pengaduan tidak bisa dihapus karena sudah diproses.'
            ], 403);
        }

        $pengaduan->delete();

        return response()->json([
            'message' => 'Pengaduan berhasil dihapus.'
        ]);
    }
}
