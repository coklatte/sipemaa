@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto w-full">
        {{-- Statistik --}}
        <h2 class="text-lg font-semibold text-gray-700 dark:text-white mb-4">Statistik Laporan</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
            <div class="bg-white dark:bg-gray-800 p-5 rounded-xl shadow flex flex-col items-center text-center">
                <div class="bg-purple-100 text-purple-700 dark:bg-purple-700 dark:text-white w-10 h-10 flex items-center justify-center rounded-full mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 10h4l3 9 4-16 3 7h4" />
                    </svg>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-300">TOTAL LAPORAN</p>
                <p class="text-2xl font-bold text-purple-700 dark:text-purple-300">{{ $total }}</p>
            </div>

            <div class="bg-white dark:bg-gray-800 p-5 rounded-xl shadow flex flex-col items-center text-center">
                <div class="bg-yellow-100 text-yellow-600 dark:bg-yellow-600 dark:text-white w-10 h-10 flex items-center justify-center rounded-full mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M12 20c4.418 0 8-3.582 8-8s-3.582-8-8-8-8 3.582-8 8 3.582 8 8 8z" />
                    </svg>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-300">DIPROSES</p>
                <p class="text-2xl font-bold text-yellow-500">{{ $diproses }}</p>
            </div>

            <div class="bg-white dark:bg-gray-800 p-5 rounded-xl shadow flex flex-col items-center text-center">
                <div class="bg-green-100 text-green-600 dark:bg-green-600 dark:text-white w-10 h-10 flex items-center justify-center rounded-full mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-300">SELESAI</p>
                <p class="text-2xl font-bold text-green-600">{{ $selesai }}</p>
            </div>
        </div>

        {{-- Laporan Terakhir --}}
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow">
            <h3 class="text-md font-semibold text-purple-800 dark:text-purple-300 mb-2">Laporan Terakhir:</h3>
            @if($riwayat->count() > 0)
                <p class="mb-1">"{{ $riwayat->first()->judul }}"</p>
                <p>Status:
                    @if($riwayat->first()->status == 'pending')
                        <span class="text-yellow-600 font-semibold">Pending</span>
                    @elseif($riwayat->first()->status == 'diproses')
                        <span class="text-yellow-600 font-semibold">Diproses</span>
                    @elseif($riwayat->first()->status == 'selesai')
                        <span class="text-green-600 font-semibold">Selesai</span>
                    @else
                        <span class="text-gray-600 font-semibold">{{ $riwayat->first()->status }}</span>
                    @endif
                </p>
            @else
                <p class="mb-1 text-gray-500">Belum ada laporan.</p>
            @endif

            <div class="flex flex-col sm:flex-row gap-4 mt-6">
                <a href="{{ route('mahasiswa.pengaduan') }}"
                   class="bg-purple-700 hover:bg-purple-800 text-white px-6 py-2 rounded shadow text-sm text-center">
                    Buat Laporan
                </a>

                <a href="{{ route('mahasiswa.pengaduan') }}#riwayat"
                   class="bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-800 dark:text-white px-6 py-2 rounded shadow text-sm text-center">
                    Lihat Laporan
                </a>
            </div>
        </div>
    </div>
@endsection
