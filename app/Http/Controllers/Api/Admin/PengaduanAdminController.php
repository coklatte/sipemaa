<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\Request;

class PengaduanAdminController extends Controller
{
    public function index()
    {
        $pengaduan = Pengaduan::with('user')->latest()->get();

        return response()->json(['data' => $pengaduan]);
    }

    public function update(Request $request, $id)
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

        return response()->json([
            'message' => 'Berhasil diperbarui.',
            'data' => $pengaduan
        ]);
    }
}
