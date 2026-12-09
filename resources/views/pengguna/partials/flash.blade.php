{{--
    Pesan flash untuk halaman pengguna.
    Pakai: @include('pengguna.partials.flash')
    Opsi : @include('pengguna.partials.flash', ['ringkasanError' => true])
           -> juga menampilkan daftar semua error validasi (untuk form yang
              tidak menampilkan error per field).
--}}
@if (session('success'))
    <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-800 rounded-xl text-sm" role="status">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-800 rounded-xl text-sm" role="alert">
        <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
    </div>
@endif

@if (!empty($ringkasanError) && $errors->any())
    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-800 rounded-xl text-sm" role="alert">
        <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $pesanError)
                <li>{{ $pesanError }}</li>
            @endforeach
        </ul>
    </div>
@endif
