@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    {{-- Header --}}
    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow mb-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-2xl font-bold text-purple-800 dark:text-purple-300">Detail Laporan</h2>
            <a href="{{ route('mahasiswa.pengaduan') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm">
                ← Kembali
            </a>
        </div>
        
        {{-- Status Badge --}}
        <div class="mb-4">
            @if($pengaduan->status == 'pending')
                <span class="px-3 py-1 rounded-full bg-yellow-200 text-yellow-800 text-sm font-medium">Pending</span>
            @elseif($pengaduan->status == 'diproses')
                <span class="px-3 py-1 rounded-full bg-blue-200 text-blue-800 text-sm font-medium">Diproses</span>
            @elseif($pengaduan->status == 'selesai')
                <span class="px-3 py-1 rounded-full bg-green-200 text-green-800 text-sm font-medium">Selesai</span>
            @else
                <span class="px-3 py-1 rounded-full bg-gray-200 text-gray-800 text-sm font-medium">{{ $pengaduan->status }}</span>
            @endif
        </div>
    </div>

    {{-- Detail Content --}}
    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow mb-6">
        <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-4">Informasi Laporan</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Left Column --}}
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Judul Laporan</label>
                    <p class="text-gray-800 dark:text-gray-200 font-medium">{{ $pengaduan->judul }}</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Tujuan</label>
                    <p class="text-gray-800 dark:text-gray-200">{{ ucfirst($pengaduan->tujuan) }}</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Program Studi</label>
                    <p class="text-gray-800 dark:text-gray-200">{{ $pengaduan->prodi }}</p>
                </div>
            </div>
            
            {{-- Right Column --}}
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Tanggal Pengajuan</label>
                    <p class="text-gray-800 dark:text-gray-200">{{ $pengaduan->created_at->format('d F Y H:i') }}</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Terakhir Diupdate</label>
                    <p class="text-gray-800 dark:text-gray-200">{{ $pengaduan->updated_at->format('d F Y H:i') }}</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Nomor Laporan</label>
                    <p class="text-gray-800 dark:text-gray-200 font-mono">#{{ str_pad($pengaduan->id, 6, '0', STR_PAD_LEFT) }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Isi Laporan --}}
    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow mb-6">
        <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-4">Isi Laporan</h3>
        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
            <p class="text-gray-800 dark:text-gray-200 whitespace-pre-wrap">{{ $pengaduan->isi }}</p>
        </div>
    </div>

    {{-- Bukti --}}
    @if($pengaduan->bukti)
    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow mb-6">
        <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-4">Bukti Pendukung</h3>
        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
            @php
                $extension = pathinfo($pengaduan->bukti, PATHINFO_EXTENSION);
                $isImage = in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif']);
            @endphp
            
            @if($isImage)
                <img src="{{ asset('storage/' . $pengaduan->bukti) }}" alt="Bukti" class="max-w-full h-auto rounded-lg shadow">
            @else
                <div class="flex items-center space-x-3">
                    <svg class="w-8 h-8 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <p class="text-gray-800 dark:text-gray-200 font-medium">File Bukti</p>
                        <a href="{{ asset('storage/' . $pengaduan->bukti) }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm">
                            Lihat File ({{ strtoupper($extension) }})
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
    @endif

    {{-- Timeline/Progress --}}
    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow">
        <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-4">Timeline Status</h3>
        <div class="space-y-4">
            <div class="flex items-center space-x-3">
                <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                <div>
                    <p class="text-gray-800 dark:text-gray-200 font-medium">Laporan Dikirim</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $pengaduan->created_at->format('d F Y H:i') }}</p>
                </div>
            </div>
            
            @if($pengaduan->status == 'diproses' || $pengaduan->status == 'selesai')
            <div class="flex items-center space-x-3">
                <div class="w-3 h-3 bg-blue-500 rounded-full"></div>
                <div>
                    <p class="text-gray-800 dark:text-gray-200 font-medium">Sedang Diproses</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $pengaduan->updated_at->format('d F Y H:i') }}</p>
                </div>
            </div>
            @endif
            
            @if($pengaduan->status == 'selesai')
            <div class="flex items-center space-x-3">
                <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                <div>
                    <p class="text-gray-800 dark:text-gray-200 font-medium">Selesai</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $pengaduan->updated_at->format('d F Y H:i') }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection 