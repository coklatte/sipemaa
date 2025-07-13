@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    {{-- Quick Actions --}}
    <div class="mb-6">
        <div class="flex flex-wrap gap-4">
            <a href="{{ route('admin.users.create') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Tambah Pengguna
            </a>
            <a href="{{ route('admin.users.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                </svg>
                Kelola Pengguna
            </a>
        </div>
    </div>

    {{-- Statistik Laporan --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow text-center">
            <p class="text-sm text-gray-500 dark:text-gray-300">TOTAL LAPORAN</p>
            <p class="text-2xl font-bold text-purple-700 dark:text-purple-300">{{ $total }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow text-center">
            <p class="text-sm text-gray-500 dark:text-gray-300">DIPROSES</p>
            <p class="text-2xl font-bold text-yellow-500">{{ $diproses }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow text-center">
            <p class="text-sm text-gray-500 dark:text-gray-300">SELESAI</p>
            <p class="text-2xl font-bold text-green-600">{{ $selesai }}</p>
        </div>
    </div>

    {{-- Tabel Laporan Terbaru --}}
    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow">
        <h2 class="text-lg font-semibold text-purple-800 dark:text-purple-300 mb-4">Laporan Terbaru</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead>
                    <tr class="text-left bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-200">
                        <th class="px-4 py-2">No</th>
                        <th class="px-4 py-2">Judul</th>
                        <th class="px-4 py-2">Pelapor</th>
                        <th class="px-4 py-2">Status</th>
                        <th class="px-4 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($terbaru as $index => $item)
                    <tr class="border-b dark:border-gray-700">
                        <td class="px-4 py-2">{{ $index + 1 }}</td>
                        <td class="px-4 py-2">{{ $item->judul }}</td>
                        <td class="px-4 py-2">{{ $item->user->name ?? 'Unknown' }}</td>
                        <td class="px-4 py-2">
                            @if($item->status == 'pending')
                                <span class="text-yellow-600 font-semibold">Pending</span>
                            @elseif($item->status == 'diproses')
                                <span class="text-blue-600 font-semibold">Diproses</span>
                            @elseif($item->status == 'selesai')
                                <span class="text-green-600 font-semibold">Selesai</span>
                            @else
                                <span class="text-gray-600 font-semibold">{{ $item->status }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-2">
                            <a href="{{ route('admin.laporan.masuk') }}" class="text-blue-600 hover:underline">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr class="border-b dark:border-gray-700">
                        <td colspan="5" class="px-4 py-2 text-center text-gray-500">Belum ada laporan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
