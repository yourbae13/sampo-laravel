<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wisata Pending - Admin Sampo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
        .status-badge {
            @apply px-2 py-1 text-xs font-semibold rounded-full;
        }
        .status-pending {
            @apply bg-yellow-100 text-yellow-800;
        }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Flash Messages -->
    <div class="fixed top-4 right-4 z-50">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-lg shadow-lg mb-3 flex items-center">
                <i class="fas fa-check-circle mr-3 text-green-500"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif
    </div>

    <!-- Main Container -->
    <div class="flex h-screen">
        <!-- Sidebar -->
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
            <li>
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center p-3 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-blue-900 text-white' : 'hover:bg-gray-700' }} transition">
                    <i class="fas fa-home mr-3"></i>Dashboard
                </a>
            </li>
        </ul>

        <h2 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mt-8 mb-4">MANAJEMEN WISATA</h2>
        <ul class="space-y-2">
            <li>
                <a href="{{ route('admin.wisata.pending') }}" 
                   class="flex items-center p-3 rounded-lg {{ request()->routeIs('admin.wisata.pending') ? 'bg-blue-900 text-white' : 'hover:bg-gray-700' }} transition">
                    <i class="fas fa-clock mr-3"></i>Wisata Pending
                    @if(request()->routeIs('admin.wisata.pending'))
                        <span class="ml-auto bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                            {{ $pendingCount ?? 0 }}
                        </span>
                    @endif
                </a>
            </li>
            <li>
                <a href="{{ route('admin.wisata.approved') }}" 
                   class="flex items-center p-3 rounded-lg {{ request()->routeIs('admin.wisata.approved') ? 'bg-blue-900 text-white' : 'hover:bg-gray-700' }} transition">
                    <i class="fas fa-check-circle mr-3"></i>Wisata Disetujui
                    @if(request()->routeIs('admin.wisata.approved'))
                        <span class="ml-auto bg-green-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                            {{ $approvedCount ?? 0 }}
                        </span>
                    @endif
                </a>
            </li>
            <li>
                <a href="{{ route('admin.wisata.rejected') }}" 
                   class="flex items-center p-3 rounded-lg {{ request()->routeIs('admin.wisata.rejected') ? 'bg-blue-900 text-white' : 'hover:bg-gray-700' }} transition">
                    <i class="fas fa-times-circle mr-3"></i>Wisata Ditolak
                    @if(request()->routeIs('admin.wisata.rejected'))
                        <span class="ml-auto bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                            {{ $rejectedCount ?? 0 }}
                        </span>
                    @endif
                </a>
            </li>
        </ul>

        <h2 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mt-8 mb-4">PENGELOLA</h2>
        <ul class="space-y-2">
            <li>
                <a href="{{ route('admin.pengelola.index') }}" class="flex items-center p-3 rounded-lg hover:bg-gray-700 transition">
                    <i class="fas fa-users mr-3"></i>Daftar Pengelola
                    <span class="ml-auto bg-blue-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                        {{ $pengelolaCount ?? 0 }}
                    </span>
                </a>
            </li>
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
                <div class="px-6 py-4">
                    <h2 class="text-2xl font-bold text-gray-800">Wisata Pending</h2>
                    <p class="text-gray-600">{{ $wisataList->count() }} wisata menunggu validasi</p>
                </div>
            </header>

            <div class="p-6">
                <!-- Wisata Table -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-6 py-4 border-b">
                        <h3 class="text-lg font-bold text-gray-800">Daftar Wisata Menunggu Validasi</h3>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Wisata</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pengelola</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Diajukan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($wisataList as $wisata)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            @if($wisata->Gambar_Wisata)
                                                <img src="{{ $wisata->gambar_url }}" class="h-10 w-10 rounded-lg object-cover mr-3" alt="{{ $wisata->Nama_Wisata }}" onerror="this.src='https://via.placeholder.com/40?text=W';">
                                            @else
                                                <div class="h-10 w-10 bg-gray-100 rounded-lg flex items-center justify-center mr-3">
                                                    <i class="fas fa-mountain text-gray-400"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="font-medium text-gray-900">{{ $wisata->Nama_Wisata }}</div>
                                                <div class="text-sm text-gray-500">{{ $wisata->Kategori }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $wisata->pengelola->Nama_Pengelola ?? 'N/A' }}</div>
                                        <div class="text-sm text-gray-500">{{ $wisata->pengelola->email ?? '' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800">{{ $wisata->Kategori }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ date('d M Y', strtotime($wisata->created_at ?? now())) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <button onclick="showDetailModal({{ $wisata->ID_Wisata }})" class="px-3 py-1 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">
                                                <i class="fas fa-eye mr-1"></i> Detail
                                            </button>
                                            <form action="{{ route('admin.wisata.approve', $wisata->ID_Wisata) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" onclick="return confirm('Approve wisata ini?')" class="px-3 py-1 bg-green-600 text-white text-sm rounded hover:bg-green-700">
                                                    <i class="fas fa-check mr-1"></i> Approve
                                                </button>
                                            </form>
                                            <button onclick="showRejectModal({{ $wisata->ID_Wisata }}, '{{ addslashes($wisata->Nama_Wisata) }}')" class="px-3 py-1 bg-red-600 text-white text-sm rounded hover:bg-red-700">
                                                <i class="fas fa-times mr-1"></i> Reject
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                        Tidak ada wisata yang menunggu validasi
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <div id="rejectModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-lg p-6 w-full max-w-md">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold">Tolak Wisata</h3>
                <button onclick="closeRejectModal()" class="text-gray-500 hover:text-gray-700"><i class="fas fa-times"></i></button>
            </div>
            <p class="mb-4">Anda akan menolak wisata: <strong id="wisataName"></strong></p>
            <form id="rejectForm" method="POST">
                @csrf
                <input type="hidden" name="wisata_id" id="wisataId">
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Alasan Penolakan</label>
                    <textarea name="alasan_penolakan" id="alasanPenolakan" class="w-full p-3 border border-gray-300 rounded-lg" rows="4" placeholder="Berikan alasan..." required></textarea>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeRejectModal()" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">Tolak Wisata</button>
                </div>
            </form>
        </div>
    </div>

    <div id="detailModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-lg p-6 w-full max-w-4xl max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold" id="detailTitle">Detail Wisata</h3>
                <button onclick="closeDetailModal()" class="text-gray-500 hover:text-gray-700"><i class="fas fa-times text-2xl"></i></button>
            </div>
            <div id="detailContent">Loading...</div>
        </div>
    </div>

    <script>
        function showRejectModal(wisataId, wisataName) {
            document.getElementById('wisataId').value = wisataId;
            document.getElementById('wisataName').textContent = wisataName;
            document.getElementById('rejectForm').action = `/admin/wisata/${wisataId}/reject`;
            document.getElementById('alasanPenolakan').value = '';
            document.getElementById('rejectModal').classList.remove('hidden');
            document.getElementById('rejectModal').classList.add('flex');
        }
        
        function closeRejectModal() {
            document.getElementById('rejectModal').classList.add('hidden');
            document.getElementById('rejectModal').classList.remove('flex');
        }

        function showDetailModal(wisataId) {
            document.getElementById('detailContent').innerHTML = '<div class="text-center py-10">Loading...</div>';
            document.getElementById('detailModal').classList.remove('hidden');
            document.getElementById('detailModal').classList.add('flex');
            
            fetch(`/admin/wisata/${wisataId}/detail`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.wisata) {
                        const w = data.wisata;
                        const p = w.pengelola || {};
                        document.getElementById('detailContent').innerHTML = `
                            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                                <div class="lg:col-span-2">
                                    <div class="bg-gray-50 rounded-lg p-4 mb-4">
                                        <h4 class="font-bold text-lg mb-3">Informasi Wisata</h4>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div><p class="text-sm text-gray-500">Nama Wisata</p><p class="font-medium">${w.Nama_Wisata || '-'}</p></div>
                                            <div><p class="text-sm text-gray-500">Kategori</p><p class="font-medium">${w.Kategori || '-'}</p></div>
                                            <div><p class="text-sm text-gray-500">Lokasi</p><p class="font-medium">${w.Lokasi_Tempat ? `<a href="${w.Lokasi_Tempat}" target="_blank" class="px-2 py-1 bg-blue-500 text-white text-sm rounded">Lokasi</a>` : '-'}</p></div>
                                            <div><p class="text-sm text-gray-500">Harga Dewasa</p><p class="font-medium">Rp ${w.Harga_Tiket_Dewasa ? new Intl.NumberFormat('id-ID').format(w.Harga_Tiket_Dewasa) : '0'}</p></div>
                                            <div><p class="text-sm text-gray-500">Harga Anak</p><p class="font-medium">Rp ${w.Harga_Tiket_Anak ? new Intl.NumberFormat('id-ID').format(w.Harga_Tiket_Anak) : '0'}</p></div>
                                        </div>
                                    </div>
                                    <div class="bg-gray-50 rounded-lg p-4">
                                        <h4 class="font-bold text-lg mb-3">Deskripsi</h4>
                                        <p class="text-gray-700">${w.Deskripsi || 'Tidak ada deskripsi'}</p>
                                    </div>
                                </div>
                                <div>
                                    <div class="bg-gray-50 rounded-lg p-4 mb-4">
                                        <h4 class="font-bold text-lg mb-3">Informasi Pengelola</h4>
                                        <div class="space-y-3">
                                            <div><p class="text-sm text-gray-500">Nama</p><p class="font-medium">${p.Nama_Pengelola || '-'}</p></div>
                                            <div><p class="text-sm text-gray-500">Email</p><p class="font-medium">${p.Email || '-'}</p></div>
                                            <div><p class="text-sm text-gray-500">Jam Operasional</p><p class="font-medium">${w.Jam_Operasional || '-'}</p></div>
                                        </div>
                                    </div>
                                    <div class="bg-gray-50 rounded-lg p-4 mb-4">
                                        <h4 class="font-bold text-lg mb-3">Status</h4>
                                        <span class="px-3 py-1 ${w.status === 'pending' ? 'bg-yellow-100 text-yellow-800' : w.status === 'approved' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'} text-sm font-semibold rounded-full">
                                            ${w.status === 'pending' ? 'Pending' : w.status === 'approved' ? 'Disetujui' : 'Ditolak'}
                                        </span>
                                        ${w.alasan_penolakan ? `<div class="mt-3"><p class="text-sm text-gray-500">Alasan Penolakan</p><p class="font-medium">${w.alasan_penolakan}</p></div>` : ''}
                                    </div>
                                    ${w.status === 'pending' ? `
                                    <div class="flex space-x-3">
                                        <form action="/admin/wisata/${w.ID_Wisata}/approve" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" onclick="return confirm('Approve wisata ini?')" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">Approve</button>
                                        </form>
                                        <button onclick="showRejectModal(${w.ID_Wisata}, '${w.Nama_Wisata.replace(/'/g, "\\'")}')" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">Reject</button>
                                    </div>` : ''}
                                </div>
                            </div>
                
                        `;
                        document.getElementById('detailTitle').textContent = w.Nama_Wisata;
                    }
                });
        }

        function closeDetailModal() {
            document.getElementById('detailModal').classList.add('hidden');
            document.getElementById('detailModal').classList.remove('flex');
        }
    </script>
</body>
</html>