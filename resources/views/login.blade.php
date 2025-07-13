<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>LOGIN SIPEMA</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    body {
      background-image: url('{{ asset('images/polmed.jpg') }}');
      background-size: cover;
      background-position: center;
    }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center">

  <!-- Overlay -->
  <div class="absolute inset-0 bg-black bg-opacity-60 z-0"></div>

  <!-- Card -->
  <div class="relative z-10 w-full max-w-md bg-white bg-opacity-90 backdrop-blur-md p-8 rounded-xl shadow-xl">
    <h1 class="text-3xl font-bold text-center text-purple-800 mb-6">SIPEMA</h1>
    <p class="text-sm text-center text-gray-600 mb-6">Sistem Informasi Pengaduan Mahasiswa</p>

    @if($errors->any())
      <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        <ul class="list-disc list-inside">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
      @csrf
      <div>
        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
        <input type="email" name="email" id="email" class="w-full px-4 py-2 rounded border-gray-300 focus:ring-purple-500 focus:border-purple-500" placeholder="nama@polmed.ac.id" required>
      </div>
      <div>
        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
        <input type="password" name="password" id="password" class="w-full px-4 py-2 rounded border-gray-300 focus:ring-purple-500 focus:border-purple-500" placeholder="••••••••" required>
      </div>
      <div>
        <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Login Sebagai</label>
        <select name="role" id="role" class="w-full px-4 py-2 rounded border-gray-300 focus:ring-purple-500 focus:border-purple-500" required>
          <option value="">Pilih Role</option>
          <option value="mahasiswa">Mahasiswa</option>
          <option value="admin">Admin</option>
          <option value="kajur">Kajur</option>
        </select>
      </div>

      <div class="flex items-center">
        <input type="checkbox" name="remember" id="remember" class="mr-2">
        <label for="remember" class="text-sm text-gray-600">Ingat saya</label>
      </div>

      <button type="submit" class="w-full bg-purple-700 text-white py-2 rounded hover:bg-purple-800 transition">
        Login
      </button>
    </form>

    <div class="mt-4 text-center text-sm text-gray-600">
      <p>Contoh akun untuk testing:</p>
      <p><strong>Mahasiswa:</strong> mahasiswa1@polmed.ac.id</p>
      <p><strong>Admin:</strong> admin@polmed.ac.id</p>
      <p><strong>Kajur:</strong> kajur@polmed.ac.id</p>
      <p><strong>Password:</strong> password</p>
    </div>
  </div>

</body>
</html>
