<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pemesanan - Sampo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-gray-100 to-gray-200 min-h-screen py-10">
    
    @include('layouts.navbar-pengguna')

    <div class="max-w-5xl mx-auto bg-white p-8 rounded-2xl shadow-2xl mt-20">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-2">
            Form Pemesanan Tiket
        </h2>
        
        @if($wisata)
        <p class="text-center text-gray-600 mb-8">
            untuk <span class="font-semibold text-yellow-600">{{ $wisata->Nama_Wisata }}</span>
        </p>
        @endif

        @if(session('error'))
        <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded">
            <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
        </div>
        @endif

        @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
        </div>
        @endif

        <form method="POST" action="{{ route('pengguna.pemesanan.store') }}" class="space-y-8">
            @csrf
            
            @for ($i = 0; $i < $jumlah; $i++)
            <div class="bg-white border border-gray-300 rounded-xl shadow-sm p-6">
                <div class="flex items-center mb-4">
                    <div class="h-8 w-8 bg-yellow-500 rounded-full flex items-center justify-center text-white font-bold mr-3">
                        {{ $i + 1 }}
                    </div>
                    <h3 class="text-lg font-semibold text-gray-700">Data Pemesan {{ $i + 1 }}</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user mr-2 text-yellow-500"></i>Nama Lengkap
                        </label>
                        <input type="text" name="nama[]" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition"
                               placeholder="Masukkan nama lengkap">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-birthday-cake mr-2 text-yellow-500"></i>Umur
                        </label>
                        <input type="number" name="umur[]" required min="1" max="120"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition"
                               placeholder="Umur">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-id-card mr-2 text-yellow-500"></i>NIK (16 digit)
                        </label>
                        <input type="text" name="nik[]" required maxlength="16"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition"
                               placeholder="1234567890123456">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-calendar-day mr-2 text-yellow-500"></i>Tanggal Lahir
                        </label>
                        <input type="date" name="tanggal_lahir[]" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-ticket-alt mr-2 text-yellow-500"></i>Kategori Tiket
                        </label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <label class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:bg-yellow-50 transition">
                                <input type="radio" name="kategori_id[{{ $i }}]" value="1" required class="mr-3">
                                <div>
                                    <div class="font-medium">Dewasa</div>
                                    <div class="text-sm text-gray-600">
                                        Rp {{ number_format($wisata->Harga_Tiket_Dewasa, 0, ',', '.') }}
                                    </div>
                                </div>
                            </label>
                            
                            <label class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:bg-yellow-50 transition">
                                <input type="radio" name="kategori_id[{{ $i }}]" value="2" required class="mr-3">
                                <div>
                                    <div class="font-medium">Anak-anak</div>
                                    <div class="text-sm text-gray-600">
                                        Rp {{ number_format($wisata->Harga_Tiket_Anak, 0, ',', '.') }}
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            @endfor

            <!-- Info Harga -->
            <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded">
                <div class="flex items-start">
                    <i class="fas fa-info-circle text-yellow-500 mt-1 mr-3"></i>
                    <div>
                        <p class="font-medium text-yellow-800">Informasi Harga:</p>
                        <ul class="text-sm text-yellow-700 mt-1 space-y-1">
                            <li>• Harga sudah termasuk biaya admin Rp 6.000 per tiket</li>
                            <li>• Tiket dewasa: Rp {{ number_format($wisata->Harga_Tiket_Dewasa, 0, ',', '.') }}</li>
                            <li>• Tiket anak: Rp {{ number_format($wisata->Harga_Tiket_Anak, 0, ',', '.') }}</li>
                            <li>• Total per tiket = Harga tiket + Rp 6.000</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Tombol -->
            <div class="flex justify-between items-center pt-6 border-t border-gray-200">
                <a href="{{ route('pengguna.wisata.index') }}" 
                   class="px-6 py-3 border-2 border-gray-800 text-gray-800 rounded-lg hover:bg-gray-800 hover:text-white transition duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
                
                <button type="submit" 
                        class="px-8 py-3 bg-yellow-500 text-white font-semibold rounded-lg hover:bg-yellow-600 transition duration-200 shadow-md">
                    <i class="fas fa-paper-plane mr-2"></i>Kirim Pemesanan
                </button>
            </div>
        </form>
    </div>

    @include('layouts.footer')
</body>
</html>