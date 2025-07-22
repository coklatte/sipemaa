@extends('layouts.app')

@section('content')
{{-- FORMULIR PENGADUAN --}}
<div id="formPengaduan" class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow mb-12 max-w-4xl mx-auto">
    <h3 class="text-xl font-semibold text-purple-800 dark:text-purple-300 mb-4">Mahasiswa | FORMULIR PENGADUAN</h3>

    <form id="pengaduanForm" action="{{ route('mahasiswa.pengaduan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Kategori & Tujuan --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="kategori" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-200">Kategori</label>
                <select name="kategori" required class="w-full p-2 rounded border border-gray-300 dark:bg-gray-700 dark:text-white">
                    <option value="" disabled selected hidden>Pilih Kategori</option>
                    <option value="sarana">Sarana</option>
                    <option value="prasarana">Prasarana</option>
                </select>
            </div>
            <div>
                <label for="tujuan" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-200">Tujuan</label>
                <select name="tujuan" required class="w-full p-2 rounded border border-gray-300 dark:bg-gray-700 dark:text-white">
                    <option value="" disabled selected hidden>Pilih Tujuan</option>
                    <option value="jurusan">Jurusan</option>
                    <option value="prodi">Program Studi</option>
                </select>
            </div>
        </div>

        {{-- Prodi & Judul --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="prodi" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-200">Program Studi</label>
                <select name="prodi" required class="w-full p-2 rounded border border-gray-300 dark:bg-gray-700 dark:text-white">
                    <option value="" disabled selected hidden>Pilih Program Studi</option>
                    <option value="MI">Teknik Informatika</option>
                    <option value="Teknik Komputer">Teknik Komputer</option>
                    <option value="TRPL">TRPL</option>
                    <option value="TRMG">TRMG</option>
                </select>
            </div>
            <div>
                <label for="judul" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-200">Judul</label>
                <input type="text" name="judul" required class="w-full p-2 rounded border border-gray-300 dark:bg-gray-700 dark:text-white">
            </div>
        </div>

        {{-- Isi --}}
        <div class="mb-4">
            <label for="isi" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-200">Isi Laporan</label>
            <textarea name="isi" rows="4" required class="w-full p-2 rounded border border-gray-300 dark:bg-gray-700 dark:text-white"></textarea>
        </div>

        {{-- Bukti --}}
        <div class="mb-4">
            <label for="bukti" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-200">Upload Bukti (opsional)</label>
            <input type="file" name="bukti" accept="image/png,image/jpeg,image/jpg,image/svg+xml" class="w-full p-2 rounded border border-gray-300 dark:bg-gray-700 dark:text-white">
            <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, SVG</p>
        </div>

        {{-- Tombol Kirim --}}
        <button type="button" onclick="showPreview()" class="bg-purple-700 hover:bg-purple-800 text-white px-4 py-2 rounded">Kirim Laporan</button>

        {{-- MODAL PREVIEW --}}
        <div id="previewModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
            <div class="bg-white dark:bg-gray-900 rounded-lg shadow-lg p-6 w-full max-w-lg">
                <h2 class="text-lg font-semibold mb-4 text-purple-700 dark:text-purple-300">Konfirmasi Laporan</h2>
                <div class="mb-2"><strong>Kategori:</strong> <span id="previewKategori"></span></div>
                <div class="mb-2"><strong>Judul:</strong> <span id="previewJudul"></span></div>
                <div class="mb-2"><strong>Isi:</strong> <span id="previewIsi"></span></div>
                <div class="mb-2"><strong>Tujuan:</strong> <span id="previewTujuan"></span></div>
                <div class="mb-2"><strong>Prodi:</strong> <span id="previewProdi"></span></div>
                <div class="mb-2"><strong>Bukti:</strong> <span id="previewBukti"></span></div>

                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="document.getElementById('previewModal').classList.add('hidden')" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Kembali</button>
                    <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">Ya, Kirim!</button>
                </div>
            </div>
        </div>
    </form>
</div>

{{-- SCRIPT PREVIEW --}}
<script>
function showPreview() {
    const judul = document.querySelector('[name="judul"]').value.trim();
    const isi = document.querySelector('[name="isi"]').value.trim();
    const tujuan = document.querySelector('[name="tujuan"]').value;
    const prodi = document.querySelector('[name="prodi"]').value;
    const kategori = document.querySelector('[name="kategori"]').value;
    const buktiInput = document.querySelector('[name="bukti"]');
    const buktiName = buktiInput.files.length > 0 ? buktiInput.files[0].name : 'Tidak ada';

    if (!kategori || !judul || !isi || !tujuan || !prodi) {
        alert("Harap lengkapi semua isian sebelum mengirim laporan.");
        return;
    }

    document.getElementById('previewJudul').innerText = judul;
    document.getElementById('previewIsi').innerText = isi;
    document.getElementById('previewTujuan').innerText = tujuan;
    document.getElementById('previewProdi').innerText = prodi;
    document.getElementById('previewKategori').innerText = kategori;
    document.getElementById('previewBukti').innerText = buktiName;

    document.getElementById('previewModal').classList.remove('hidden');
}
</script>

{{-- RIWAYAT PENGADUAN --}}
<div id="riwayat" class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow max-w-6xl mx-auto mt-12">
    <h3 class="text-xl font-semibold text-purple-800 dark:text-purple-300 mb-4">RIWAYAT PENGADUAN</h3>
    <table class="w-full table-auto border-collapse">
        <thead>
            <tr class="bg-purple-100 dark:bg-gray-700 text-left">
                <th class="p-3">Judul</th>
                <th class="p-3">Tanggal</th>
                <th class="p-3">Status</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 dark:divide-gray-600">
            @forelse($riwayat as $item)
                <tr>
                    <td class="p-3">{{ $item->judul }}</td>
                    <td class="p-3">{{ $item->created_at->format('Y-m-d') }}</td>
                    <td class="p-3">
                        @if($item->status == 'pending')
                            <span class="px-2 py-1 rounded bg-yellow-200 text-yellow-800 text-sm">Pending</span>
                        @elseif($item->status == 'diproses')
                            <span class="px-2 py-1 rounded bg-blue-200 text-blue-800 text-sm">Diproses</span>
                        @elseif($item->status == 'selesai')
                            <span class="px-2 py-1 rounded bg-green-200 text-green-800 text-sm">Selesai</span>
                        @else
                            <span class="px-2 py-1 rounded bg-gray-200 text-gray-800 text-sm">{{ $item->status }}</span>
                        @endif
                    </td>
                    <td class="p-3">
                        <a href="{{ route('mahasiswa.pengaduan.detail', $item->id) }}" class="text-blue-600 hover:underline text-sm">Detail</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="p-3 text-center text-gray-500">Belum ada pengaduan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
