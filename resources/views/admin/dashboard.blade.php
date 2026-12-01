<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sampo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar {
            transition: all 0.3s;
        }
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.active {
                transform: translateX(0);
            }
        }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Main Container -->
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="sidebar w-64 bg-gray-800 text-gray-300 fixed h-full">
            <!-- Logo -->
            <div class="p-6 border-b border-gray-700">
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('img/Logo.png') }}" class="h-10" alt="Logo">
                    <h1 class="text-xl font-bold">Sampo Admin</h1>
                </div>
            </div>

            <!-- Menu -->
            <div class="p-4">
                <h2 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-4">DASHBOARD</h2>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" 
                           class="flex items-center p-3 rounded-lg hover:bg-gray-700 transition">
                            <i class="fas fa-home mr-3"></i>
                            Dashboard
                        </a>
                    </li>
                </ul>

                <h2 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mt-8 mb-4">Manajemen Wisata</h2>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('admin.wisata.pending') }}" 
                           class="flex items-center p-3 rounded-lg hover:bg-gray-700 transition">
                            <i class="fas fa-clock mr-3"></i>
                            Wisata Pending
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.wisata.approved') }}" 
                           class="flex items-center p-3 rounded-lg hover:bg-gray-700 transition">
                            <i class="fas fa-check-circle mr-3"></i>
                            Wisata Disetujui
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.wisata.rejected') }}" 
                           class="flex items-center p-3 rounded-lg hover:bg-gray-700 transition">
                            <i class="fas fa-times-circle mr-3"></i>
                            Wisata Ditolak
                        </a>
                    </li>
                </ul>

                <h2 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mt-8 mb-4">PENGELOLA</h2>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('admin.pengelola.index') }}" class="flex items-center p-3 rounded-lg hover:bg-gray-700 transition">
                            <i class="fas fa-users mr-3"></i>
                            Daftar Pengelola
                        </a>
                    </li>
                </ul>

                <!-- Logout -->
                <div class="mt-8 pt-6 border-t border-gray-700">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="flex items-center w-full p-3 rounded-lg hover:bg-red-900 hover:text-white transition text-red-400">
                            <i class="fas fa-sign-out-alt mr-3"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="ml-64 flex-1 overflow-auto">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b">
                <div class="px-6 py-4 flex justify-between items-center">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">Dashboard</h2>
                        <p class="text-gray-600">Welcome back, Admin!</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="relative">
                            <i class="fas fa-bell text-gray-600 text-xl cursor-pointer"></i>
                            <span class="absolute -top-1 -right-1 h-4 w-4 bg-red-500 rounded-full text-xs text-white flex items-center justify-center">3</span>
                        </div>
                        <div class="h-10 w-10 bg-gray-800 rounded-full flex items-center justify-center text-white">
                            <i class="fas fa-user"></i>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Stats Cards -->
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Pending -->
                    <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-yellow-500">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-500 text-sm">Wisata Pending</p>
                                <h3 class="text-3xl font-bold mt-2">{{ $pendingCount ?? 0 }}</h3>
                            </div>
                            <div class="bg-yellow-100 p-3 rounded-lg">
                                <i class="fas fa-clock text-yellow-500 text-2xl"></i>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('admin.wisata.pending') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                Lihat semua →
                            </a>
                        </div>
                    </div>

                    <!-- Approved -->
                    <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-500 text-sm">Wisata Disetujui</p>
                                <h3 class="text-3xl font-bold mt-2">{{ $approvedCount ?? 0 }}</h3>
                            </div>
                            <div class="bg-green-100 p-3 rounded-lg">
                                <i class="fas fa-check-circle text-green-500 text-2xl"></i>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('admin.wisata.approved') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                Lihat semua →
                            </a>
                        </div>
                    </div>

                    <!-- Rejected -->
                    <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-red-500">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-500 text-sm">Wisata Ditolak</p>
                                <h3 class="text-3xl font-bold mt-2">{{ $rejectedCount ?? 0 }}</h3>
                            </div>
                            <div class="bg-red-100 p-3 rounded-lg">
                                <i class="fas fa-times-circle text-red-500 text-2xl"></i>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('admin.wisata.rejected') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                Lihat semua →
                            </a>
                        </div>
                    </div>

                    <!-- Total Pengelola -->
                    <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-500 text-sm">Total Pengelola</p>
                                <h3 class="text-3xl font-bold mt-2">{{ $pengelolaCount ?? 0 }}</h3>
                            </div>
                            <div class="bg-blue-100 p-3 rounded-lg">
                                <i class="fas fa-users text-blue-500 text-2xl"></i>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('admin.pengelola.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                Lihat semua →
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Active Projects Table -->
                <div class="mt-8">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <div class="px-6 py-4 border-b flex justify-between items-center">
                            <h3 class="text-xl font-bold text-gray-800">Wisata Menunggu Validasi</h3>
                            <a href="{{ route('admin.wisata.pending') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                Lihat Semua
                            </a>
                        </div>
                        
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Wisata</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pengelola</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Diajukan</th>
                                        <th class="px-7 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @forelse($wisataList as $wisata)
                                    <tr>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center">
                                                <img src="{{ $wisata->gambar_url }}" 
                                                    class="h-10 w-10 rounded-lg object-cover mr-3" 
                                                    alt="{{ $wisata->Nama_Wisata }}"
                                                    onerror="this.onerror=null; this.src='https://via.placeholder.com/40?text=W';">
                                                <div>
                                                    <div class="font-medium text-gray-900">{{ $wisata->Nama_Wisata }}</div>
                                                    <div class="text-sm text-gray-500">{{ $wisata->Kategori }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm text-gray-900">{{ $wisata->pengelola->Nama_Pengelola ?? 'N/A' }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            {{ date('d M Y', strtotime($wisata->created_at ?? now())) }}
                                        </td>
                                        
                                        <td class="px-6 py-4">
                                            <button onclick="showDetailModal({{ $wisata->ID_Wisata }})"
                                                    class="text-blue-600 hover:text-blue-900 font-medium">
                                                Review
                                            </button>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                            Tidak ada wisata yang menunggu validasi
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-8">
                    <!-- Recent Approvals -->
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-4">Disetujui Terbaru</h3>
                        <div class="space-y-4">
                            @forelse($recentApproved as $wisata)
                            <div class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fas fa-check text-green-600"></i>
                                    </div>
                                    <div>
                                        <div class="font-medium">{{ $wisata->Nama_Wisata }}</div>
                                        <div class="text-sm text-gray-500">
                                            Disetujui {{ $wisata->approved_at ? $wisata->approved_at->diffForHumans() : 'Baru saja' }}
                                        </div>
                                    </div>
                                </div>
                                <button onclick="showDetailModal({{ $wisata->ID_Wisata }})"
                                     class="text-blue-600 hover:text-blue-800 text-sm">
                                    Lihat
                                </button>
                            </div>
                            @empty
                            <p class="text-gray-500 text-center py-4">Belum ada wisata yang disetujui</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- System Status -->
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-4">Status Sistem</h3>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fas fa-database text-blue-600"></i>
                                    </div>
                                    <div>
                                        <div class="font-medium">Database</div>
                                        <div class="text-sm text-gray-500">Normal</div>
                                    </div>
                                </div>
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                    Online
                                </span>
                            </div>
                            
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fas fa-server text-purple-600"></i>
                                    </div>
                                    <div>
                                        <div class="font-medium">Server</div>
                                        <div class="text-sm text-gray-500">Response: 120ms</div>
                                    </div>
                                </div>
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                    Optimal
                                </span>
                            </div>
                            
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fas fa-shield-alt text-yellow-600"></i>
                                    </div>
                                    <div>
                                        <div class="font-medium">Keamanan</div>
                                        <div class="text-sm text-gray-500">Aktif</div>
                                    </div>
                                </div>
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                    Aman
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Menu Button -->
    <button id="mobileMenuBtn" class="lg:hidden fixed top-4 left-4 z-50 bg-gray-800 text-white p-2 rounded-lg">
        <i class="fas fa-bars"></i>
    </button>

    <script>
        // Mobile Menu Toggle
        document.getElementById('mobileMenuBtn').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('active');
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.querySelector('.sidebar');
            const menuBtn = document.getElementById('mobileMenuBtn');
            
            if (window.innerWidth < 768 && 
                !sidebar.contains(event.target) && 
                !menuBtn.contains(event.target) && 
                sidebar.classList.contains('active')) {
                sidebar.classList.remove('active');
            }
        });
    </script>
    <!-- Detail Modal -->
<div id="detailModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-lg p-6 w-full max-w-4xl max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold" id="detailTitle">Detail Wisata</h3>
            <button onclick="closeDetailModal()" class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>
        
        <div id="detailContent">
            <div class="text-center py-10">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto"></div>
                <p class="mt-4 text-gray-500">Memuat detail wisata...</p>
            </div>
        </div>
    </div>
</div>

<script>
    // ========== DETAIL MODAL FUNCTIONS ==========
    function showDetailModal(wisataId) {
        // Show loading
        document.getElementById('detailContent').innerHTML = `
            <div class="text-center py-10">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto"></div>
                <p class="mt-4 text-gray-500">Memuat detail wisata...</p>
            </div>
        `;
        
        // Show modal
        document.getElementById('detailModal').classList.remove('hidden');
        document.getElementById('detailModal').classList.add('flex');
        
        // Fetch data via AJAX
        fetch(`/admin/wisata/${wisataId}/detail`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success && data.wisata) {
                    const wisata = data.wisata;
                    const pengelola = wisata.pengelola || {};
                    
                    document.getElementById('detailContent').innerHTML = `
                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                            <!-- Left Column: Wisata Info -->
                            <div class="lg:col-span-2">
                                <div class="bg-gray-50 rounded-lg p-4 mb-4">
                                    <h4 class="font-bold text-lg mb-3 text-gray-800">Informasi Wisata</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <p class="text-sm text-gray-500">Nama Wisata</p>
                                            <p class="font-medium">${wisata.Nama_Wisata || '-'}</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-500">Kategori</p>
                                            <p class="font-medium">${wisata.Kategori || '-'}</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-500">Lokasi</p>
                                            <div class="mt-1">
                                            ${wisata.Lokasi_Tempat ? 
                                                `<a href="${wisata.Lokasi_Tempat}" 
                                                    target="_blank"
                                                    class="inline-flex items-center px-3 py-1 bg-blue-500 text-white text-sm rounded hover:bg-blue-600">
                                                    <i class="fas fa-map-marker-alt mr-1 text-xs"></i>
                                                    Lokasi
                                                </a>` : 
                                                '<span class="text-gray-500">-</span>'
                                            }
                                        </div>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-500">Harga Tiket Dewasa</p>
                                            <p class="font-medium">Rp ${wisata.Harga_Tiket_Dewasa ? new Intl.NumberFormat('id-ID').format(wisata.Harga_Tiket_Dewasa) : '0'}</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-500">Harga Tiket Anak</p>
                                            <p class="font-medium">Rp ${wisata.Harga_Tiket_Anak ? new Intl.NumberFormat('id-ID').format(wisata.Harga_Tiket_Anak) : '0'}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <h4 class="font-bold text-lg mb-3 text-gray-800">Deskripsi</h4>
                                    <p class="text-gray-700">${wisata.Deskripsi || 'Tidak ada deskripsi'}</p>
                                </div>
                            </div>
                            
                            <!-- Right Column: Pengelola Info -->
                            <div>
                                <div class="bg-gray-50 rounded-lg p-4 mb-4">
                                    <h4 class="font-bold text-lg mb-3 text-gray-800">Informasi Pengelola</h4>
                                    <div class="space-y-3">
                                        <div>
                                            <p class="text-sm text-gray-500">Nama Pengelola</p>
                                            <p class="font-medium">${pengelola.Nama_Pengelola || '-'}</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-500">Email</p>
                                            <p class="font-medium">${pengelola.Email || '-'}</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-500">Jam Buka</p>
                                            <p class="font-medium">${wisata.Jam_Operasional || '-'}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Status Card -->
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <h4 class="font-bold text-lg mb-3 text-gray-800">Status</h4>
                                    <div class="flex items-center">
                                        ${wisata.status === 'pending' ? 
                                            `<span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-sm font-semibold rounded-full">
                                                <i class="fas fa-clock mr-1"></i>Pending
                                            </span>` :
                                        wisata.status === 'approved' ?
                                            `<span class="px-3 py-1 bg-green-100 text-green-800 text-sm font-semibold rounded-full">
                                                <i class="fas fa-check mr-1"></i>Disetujui
                                            </span>` :
                                            `<span class="px-3 py-1 bg-red-100 text-red-800 text-sm font-semibold rounded-full">
                                                <i class="fas fa-times mr-1"></i>Ditolak
                                            </span>`
                                        }
                                    </div>
                                    
                                    ${wisata.approved_at ? `
                                    <div class="mt-3">
                                        <p class="text-sm text-gray-500">Tanggal Disetujui</p>
                                        <p class="font-medium">${new Date(wisata.approved_at).toLocaleDateString('id-ID')}</p>
                                    </div>` : ''}
                                </div>
                                
                                <!-- Action Buttons if Pending -->
                                ${wisata.status === 'pending' ? `
                                <div class="mt-6 flex space-x-3">
                                    <form action="/admin/wisata/${wisata.ID_Wisata}/approve" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" 
                                                onclick="return confirm('Approve wisata ini?')"
                                                class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                                            <i class="fas fa-check mr-1"></i> Approve
                                        </button>
                                    </form>
                                    
                                    <button onclick="window.location.href='/admin/wisata/pending'"
                                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                        <i class="fas fa-list mr-1"></i> Ke Halaman Pending
                                    </button>
                                </div>
                                ` : ''}
                            </div>
                        </div>
                    `;
                    
                    document.getElementById('detailTitle').textContent = wisata.Nama_Wisata;
                } else {
                    document.getElementById('detailContent').innerHTML = `
                        <div class="text-center py-10">
                            <p class="text-red-500">Gagal memuat data wisata</p>
                        </div>
                    `;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('detailContent').innerHTML = `
                    <div class="text-center py-10">
                        <p class="text-red-500">Terjadi kesalahan saat memuat data</p>
                    </div>
                `;
            });
    }
    
    function closeDetailModal() {
        document.getElementById('detailModal').classList.add('hidden');
        document.getElementById('detailModal').classList.remove('flex');
    }
    
    // Close modal when clicking outside
    document.getElementById('detailModal').addEventListener('click', function(e) {
        if (e.target.id === 'detailModal') {
            closeDetailModal();
        }
    });
</script>
</body>
</html>