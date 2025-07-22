@extends('layouts.app')

@section('title', 'Laporan Masuk Admin')

@section('content')
<div x-data="{ openFormId: null }" class="mb-8">
    <h2 class="text-xl font-bold text-purple-800 dark:text-purple-300 mb-4">LAPORAN MASUK</h2>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-300 mt-6">
        <thead class="text-xs text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-200">
            <tr>
                <th class="py-2 px-4">No</th>
                <th class="py-2 px-4">Judul Laporan</th>
                <th class="py-2 px-4">Pelapor</th>
                <th class="py-2 px-4">Status</th>
                <th class="py-2 px-4">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($laporans as $index => $laporan)
            <tr class="border-b border-gray-200 dark:border-gray-700">
                <td class="py-2 px-4">{{ $index + 1 }}</td>
                <td class="py-2 px-4">{{ $laporan->judul }}</td>
                <td class="py-2 px-4">{{ $laporan->user->name ?? 'Unknown' }}</td>
                <td class="py-2 px-4">
                    @if($laporan->status == 'pending')
                        <span class="text-yellow-600 font-semibold">Pending</span>
                    @elseif($laporan->status == 'diproses')
                        <span class="text-blue-600 font-semibold">Diproses</span>
                    @elseif($laporan->status == 'selesai')
                        <span class="text-green-600 font-semibold">Selesai</span>
                    @else
                        <span class="text-gray-600 font-semibold">{{ $laporan->status }}</span>
                    @endif
                </td>
                <td class="py-2 px-4">
                    <button
                        @click="openFormId === {{ $laporan->id }} ? openFormId = null : openFormId = {{ $laporan->id }}"
                        class="bg-purple-600 hover:bg-purple-700 text-white px-3 py-1 rounded"
                    >
                        Tindak Lanjuti
                    </button>
                </td>
            </tr>

    {{-- Form Tindak Lanjut --}}
    <template x-if="openFormId === {{ $laporan->id }}">
        <tr>
        <td colspan="5" class="bg-gray-50 dark:bg-gray-800 p-6">
            {{-- Detail Laporan --}}
            <div class="mb-6 grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-2 text-sm text-gray-700 dark:text-gray-200">
                <div><strong>Tujuan:</strong> {{ $laporan->tujuan }}</div>
                <div><strong>Program Studi:</strong> {{ $laporan->prodi }}</div>
                <div><strong>Judul:</strong> {{ $laporan->judul }}</div>
                <div class="md:col-span-2"><strong>Isi Laporan:</strong><br>{{ $laporan->isi }}</div>
                <div class="md:col-span-2">
                    <strong>Bukti:</strong>
                    @if ($laporan->bukti)
                        <a href="{{ asset('storage/' . $laporan->bukti) }}" target="_blank" class="text-blue-600 underline ml-1">Lihat File</a>
                    @else
                        <span class="text-gray-500 ml-1">Tidak ada bukti</span>
                    @endif
                </div>
                <div><strong>Dikirim pada:</strong> {{ $laporan->created_at->format('d M Y, H:i') }}</div>
            </div>


            {{-- Form Tindak Lanjut --}}
            <form action="{{ route('admin.pengaduan.updateStatus', $laporan->id) }}" method="POST" class="space-y-3">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-white">Status</label>
                <select name="status" class="mt-1 block w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white">
                    <option value="pending" {{ $laporan->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="diproses" {{ $laporan->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ $laporan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-white">Catatan</label>
                <textarea name="tanggapan" rows="2" class="mt-1 block w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white" placeholder="Berikan tanggapan atau catatan...">{{ $laporan->tanggapan }}</textarea>
            </div>

            <div>
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                    Simpan
                </button>
            </div>
        </form>

        </td>
        </tr>
    </template>

            @empty
            <tr class="border-b border-gray-200 dark:border-gray-700">
                <td colspan="5" class="py-2 px-4 text-center text-gray-500">Belum ada laporan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Riwayat --}}
<div class="mt-12">
    <h2 class="text-xl font-bold text-purple-800 dark:text-purple-300 mb-4">RIWAYAT PENGADUAN</h2>

    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-300">
        <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">
            <tr>
                <th class="py-2 px-4">No</th>
                <th class="py-2 px-4">Judul</th>
                <th class="py-2 px-4">Pelapor</th>
                <th class="py-2 px-4">Status</th>
                <th class="py-2 px-4">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($riwayats as $i => $riwayat)
            <tr class="border-b border-gray-200 dark:border-gray-700">
                <td class="py-2 px-4">{{ $i + 1 }}</td>
                <td class="py-2 px-4">{{ $riwayat->judul }}</td>
                <td class="py-2 px-4">{{ $riwayat->user->name ?? 'Unknown' }}</td>
                <td class="py-2 px-4">
                    @if($riwayat->status == 'pending')
                        <span class="text-yellow-600 font-semibold">Pending</span>
                    @elseif($riwayat->status == 'diproses')
                        <span class="text-blue-600 font-semibold">Diproses</span>
                    @elseif($riwayat->status == 'selesai')
                        <span class="text-green-600 font-semibold">Selesai</span>
                    @else
                        <span class="text-gray-600 font-semibold">{{ $riwayat->status }}</span>
                    @endif
                </td>
                <td class="py-2 px-4">{{ $riwayat->created_at->format('Y-m-d') }}</td>
            </tr>
            @empty
            <tr class="border-b border-gray-200 dark:border-gray-700">
                <td colspan="5" class="py-2 px-4 text-center text-gray-500">Belum ada riwayat.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
