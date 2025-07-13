@extends('layouts.app')

@section('title', 'PROFIL')

@section('content')
    <div class="p-6">
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6 space-y-4 max-w-xl">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Lengkap</label>
                <input type="text" class="w-full px-4 py-2 mt-1 border rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white" value="{{ $user->name }}" disabled>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Jabatan</label>
                <input type="text" class="w-full px-4 py-2 mt-1 border rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white" value="{{ $user->jabatan ?? '-' }}" disabled>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                <input type="email" class="w-full px-4 py-2 mt-1 border rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white" value="{{ $user->email }}" disabled>
            </div>

            <hr class="border-t border-gray-300 dark:border-gray-600">

            <form method="POST" action="{{ route('kajur.updatePassword') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Ganti Password</h3>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Password Lama</label>
                    <input type="password" name="password_lama" class="w-full px-4 py-2 mt-1 border rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Password Baru</label>
                    <input type="password" name="password" class="w-full px-4 py-2 mt-1 border rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="w-full px-4 py-2 mt-1 border rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                </div>

                <button type="submit" class="bg-purple-700 hover:bg-purple-800 text-white px-4 py-2 rounded-lg transition">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
@endsection
