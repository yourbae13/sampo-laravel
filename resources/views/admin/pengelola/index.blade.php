<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pengelola - Admin Sampo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar { transition: all 0.3s; }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); }
        }
    </style>
</head>
@php
    $input = 'w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-500';
    $label = 'block text-sm font-medium text-gray-700 mb-1';
@endphp
<body class="bg-gray-100">
<div class="flex h-screen">
    <!-- Sidebar (sama dengan halaman admin lain) -->
    <div class="sidebar w-64 bg-gray-800 text-gray-300 fixed h-full">
        <div class="p-6 border-b border-gray-700">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('img/Logo.png') }}" class="h-10" alt="Logo">
                <h1 class="text-xl font-bold">Sampo Admin</h1>
            </div>
        </div>
        <div class="p-4">
            <h2 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-4">DASHBOARD</h2>
            <ul class="space-y-2">
                <li><a href="{{ route('admin.dashboard') }}" class="flex items-center p-3 rounded-lg hover:bg-gray-700 transition"><i class="fas fa-home mr-3"></i>Dashboard</a></li>
            </ul>

            <h2 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mt-8 mb-4">Manajemen Wisata</h2>
            <ul class="space-y-2">
                <li><a href="{{ route('admin.wisata.pending') }}" class="flex items-center p-3 rounded-lg hover:bg-gray-700 transition"><i class="fas fa-clock mr-3"></i>Wisata Pending</a></li>
                <li><a href="{{ route('admin.wisata.approved') }}" class="flex items-center p-3 rounded-lg hover:bg-gray-700 transition"><i class="fas fa-check-circle mr-3"></i>Wisata Disetujui</a></li>
                <li><a href="{{ route('admin.wisata.rejected') }}" class="flex items-center p-3 rounded-lg hover:bg-gray-700 transition"><i class="fas fa-times-circle mr-3"></i>Wisata Ditolak</a></li>
            </ul>

            <h2 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mt-8 mb-4">PENGELOLA</h2>
            <ul class="space-y-2">
                <li><a href="{{ route('admin.pengelola.index') }}" class="flex items-center p-3 rounded-lg bg-gray-700 text-white transition"><i class="fas fa-users mr-3"></i>Daftar Pengelola</a></li>
            </ul>

            <div class="mt-8 pt-6 border-t border-gray-700">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center w-full p-3 rounded-lg hover:bg-red-900 hover:text-white transition text-red-400">
                        <i class="fas fa-sign-out-alt mr-3"></i>Logout
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="ml-64 flex-1 overflow-auto">
        <header class="bg-white shadow-sm border-b">
            <div class="px-6 py-4 flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Daftar Pengelola</h2>
                    <p class="text-gray-600">Daftarkan dan pantau akun pengelola wisata</p>
                </div>
                <div class="h-10 w-10 bg-gray-800 rounded-full flex items-center justify-center text-white"><i class="fas fa-user"></i></div>
            </div>
        </header>

        <div class="p-6">
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-800 rounded"><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</div>
            @endif

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">
                {{-- ===== FORM REGISTRASI PENGELOLA ===== --}}
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-6 py-4 border-b">
                        <h3 class="text-lg font-bold text-gray-800"><i class="fas fa-user-plus text-blue-500 mr-2"></i>Tambah Pengelola</h3>
                        <p class="text-sm text-gray-500">Akun dipakai pengelola untuk login dan mendaftarkan wisata.</p>
                    </div>

                    <form method="POST" action="{{ route('admin.pengelola.store') }}" class="p-6 space-y-4">
                        @csrf
                        @if ($errors->any())
                            <div class="p-3 bg-red-50 border-l-4 border-red-500 rounded">
                                <ul class="text-red-700 text-sm list-disc list-inside">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div>
                            <label for="name" class="{{ $label }}">Nama Pengelola <span class="text-red-500">*</span></label>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required maxlength="50" class="{{ $input }}">
                        </div>
                        <div>
                            <label for="nip" class="{{ $label }}">NIP <span class="text-red-500">*</span></label>
                            <input id="nip" type="text" name="nip" value="{{ old('nip') }}" required maxlength="100" class="{{ $input }}">
                        </div>
                        <div>
                            <label for="email" class="{{ $label }}">Email <span class="text-red-500">*</span></label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="50" class="{{ $input }}">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="password" class="{{ $label }}">Password <span class="text-red-500">*</span></label>
                                <input id="password" type="password" name="password" required minlength="6" class="{{ $input }}">
                            </div>
                            <div>
                                <label for="password_confirmation" class="{{ $label }}">Konfirmasi</label>
                                <input id="password_confirmation" type="password" name="password_confirmation" required minlength="6" class="{{ $input }}">
                            </div>
                        </div>
                        <button type="submit" class="w-full bg-gray-800 hover:bg-gray-900 text-white font-semibold py-2.5 rounded-lg transition">
                            <i class="fas fa-save mr-1"></i> Daftarkan Pengelola
                        </button>
                    </form>
                </div>

                {{-- ===== DAFTAR PENGELOLA ===== --}}
                <div class="xl:col-span-2 bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-6 py-4 border-b flex justify-between items-center">
                        <h3 class="text-lg font-bold text-gray-800">Pengelola Terdaftar</h3>
                        <span class="text-sm text-gray-500">{{ $pengelola->count() }} akun</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIP</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Wisata</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($pengelola as $p)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="h-9 w-9 rounded-full bg-gray-800 text-white flex items-center justify-center text-sm font-bold">
                                                    {{ strtoupper(mb_substr($p->Nama_Pengelola ?: 'P', 0, 1)) }}
                                                </div>
                                                <span class="font-medium text-gray-900">{{ $p->Nama_Pengelola }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-700 font-mono">{{ $p->NIP }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $p->Email }}</td>
                                        <td class="px-6 py-4 text-center text-sm">
                                            <span class="font-semibold text-gray-900">{{ $p->jumlah_wisata }}</span>
                                            <span class="text-gray-500">({{ (int) $p->wisata_disetujui }} disetujui)</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="px-6 py-8 text-center text-gray-500">Belum ada pengelola terdaftar.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
