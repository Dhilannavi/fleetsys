<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 – Akses Ditolak | Fleet Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center">
    <div class="text-center max-w-md px-6">
        <!-- Icon -->
        <div class="mx-auto w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mb-6">
            <svg class="w-10 h-10 text-red-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
            </svg>
        </div>

        <!-- Error Code -->
        <p class="text-6xl font-bold text-red-500 mb-2">403</p>

        <!-- Title -->
        <h1 class="text-2xl font-bold text-gray-900 mb-3">Akses Ditolak</h1>

        <!-- Message -->
        <p class="text-gray-500 mb-2">Halaman ini hanya dapat diakses oleh <span class="font-semibold text-gray-700">Administrator</span>.</p>
        <p class="text-gray-400 text-sm mb-8">Akun Anda tidak memiliki izin untuk melihat konten ini. Hubungi admin jika Anda memerlukan akses.</p>

        <!-- Role Info -->
        @auth
        <div class="bg-gray-100 rounded-lg px-4 py-3 mb-6 text-sm text-gray-600 inline-block">
            Masuk sebagai: <span class="font-semibold text-gray-800">{{ Auth::user()->full_name }}</span>
            &nbsp;·&nbsp;
            Peran: <span class="font-semibold text-blue-600">{{ Auth::user()->role->role_name ?? 'Tidak diketahui' }}</span>
        </div>
        @endauth

        <!-- Aksi -->
        <div class="flex justify-center gap-3">
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('dea.index') }}"
               class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 transition-colors">
                ← Kembali
            </a>
            <a href="{{ route('dea.index') }}"
               class="px-5 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                Dashboard
            </a>
        </div>
    </div>
</body>
</html>
