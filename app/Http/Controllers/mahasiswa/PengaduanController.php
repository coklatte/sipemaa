<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\User;
use App\Notifications\LaporanBaruMasuk;
use Illuminate\Support\Facades\Auth;

class PengaduanController extends Controller
{
    /**
     * Tampilkan halaman pengaduan dan riwayat
     */
    public function index()
    {
        $user = Auth::user();
        $riwayat = Pengaduan::where('user_id', $user->id)->latest()->get();
        return view('mahasiswa.pengaduan', compact('riwayat'));
    }

    /**
     * Tampilkan detail pengaduan mahasiswa
     */
    public function show($id)
    {
        $user = Auth::user();
        $pengaduan = Pengaduan::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        return view('mahasiswa.detail-laporan', compact('pengaduan'));
    }

    /**
     * Simpan pengaduan baru & kirim notifikasi email ke admin
     */
public function store(Request $request)
{
    // ✅ Tambahkan kategori ke dalam validasi
    $request->validate([
        'judul'    => 'required|string|max:255',
        'isi'      => 'required|string',
        'kategori' => 'required|string',
        'tujuan'   => 'required|string',
        'prodi'    => 'required|string',
        'bukti'    => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
    ]);

    // Simpan file bukti jika ada
    $buktiPath = null;
    if ($request->hasFile('bukti')) {
        $buktiPath = $request->file('bukti')->store('bukti', 'public');
    }

    // Simpan data pengaduan ke database
    $pengaduan = Pengaduan::create([
        'user_id'   => Auth::id(),
        'judul'     => $request->judul,
        'isi'       => $request->isi,
        'tujuan'    => $request->tujuan,
        'prodi'     => $request->prodi,
        'kategori'  => $request->kategori, // ✅ Disimpan
        'bukti'     => $buktiPath,
        'status'    => 'pending',
    ]);

    // Kirim notifikasi email ke semua admin
    $admins = User::where('role', 'admin')->get();
    foreach ($admins as $admin) {
        $admin->notify(new LaporanBaruMasuk(
            $pengaduan->judul,
            Auth::user()->nim ?? Auth::user()->name
        ));
    }

    return redirect()->route('mahasiswa.pengaduan')
        ->with('success', 'Pengaduan berhasil dikirim!');
}

}
