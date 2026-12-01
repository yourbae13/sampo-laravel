{{-- Form wisata bersama untuk Tambah & Edit. Butuh: $wisata (null saat tambah) --}}
@php
    $isEdit = isset($wisata) && $wisata;
    $val = fn ($field) => old($field, $isEdit ? $wisata->$field : null);
    $input = 'w-full px-3 py-2 border rounded-lg text-sm focus:ring-gray-500 focus:border-gray-500';
    $label = 'block text-sm font-medium text-gray-700 mb-1';
    $kategori = ['alam' => 'Wisata Alam', 'budaya' => 'Wisata Budaya', 'sejarah' => 'Wisata Sejarah', 'kuliner' => 'Wisata Kuliner',
                 'religi' => 'Wisata Religi', 'edukasi' => 'Wisata Edukasi', 'belanja' => 'Wisata Belanja',
                 'hiburan' => 'Wisata Hiburan', 'petualangan' => 'Wisata Petualangan'];
@endphp

<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow-md p-6">
        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-50 border-l-4 border-red-500 rounded">
                <ul class="text-red-700 text-sm list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ $isEdit ? route('pengelola.wisata.update', $wisata->ID_Wisata) : route('pengelola.wisata.store') }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @if ($isEdit) @method('PUT') @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-5 gap-y-4">
                <div>
                    <label for="Nama_Wisata" class="{{ $label }}">Nama Wisata <span class="text-red-500">*</span></label>
                    <input type="text" id="Nama_Wisata" name="Nama_Wisata" required value="{{ $val('Nama_Wisata') }}"
                           placeholder="Contoh: Pantai Camplong" class="{{ $input }}">
                </div>
                <div>
                    <label for="Kategori" class="{{ $label }}">Kategori <span class="text-red-500">*</span></label>
                    <select id="Kategori" name="Kategori" required class="{{ $input }}">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategori as $k => $l)
                            <option value="{{ $k }}" @selected($val('Kategori') == $k)>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="Harga_Tiket_Dewasa" class="{{ $label }}">Harga Tiket Dewasa (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" id="Harga_Tiket_Dewasa" name="Harga_Tiket_Dewasa" min="0" required
                           value="{{ $val('Harga_Tiket_Dewasa') }}" placeholder="10000" class="{{ $input }}">
                </div>
                <div>
                    <label for="Harga_Tiket_Anak" class="{{ $label }}">Harga Tiket Anak (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" id="Harga_Tiket_Anak" name="Harga_Tiket_Anak" min="0" required
                           value="{{ $val('Harga_Tiket_Anak') }}" placeholder="5000" class="{{ $input }}">
                </div>

                <div>
                    <label for="Jam_Operasional" class="{{ $label }}">Jam Operasional <span class="text-red-500">*</span></label>
                    <input type="text" id="Jam_Operasional" name="Jam_Operasional" required
                           value="{{ $val('Jam_Operasional') }}" placeholder="08:00 - 17:00" class="{{ $input }}">
                </div>
                <div>
                    <label for="Lokasi_Tempat" class="{{ $label }}">Link Google Maps <span class="text-red-500">*</span></label>
                    <input type="url" id="Lokasi_Tempat" name="Lokasi_Tempat" required
                           value="{{ $val('Lokasi_Tempat') }}" placeholder="https://maps.app.goo.gl/..." class="{{ $input }}">
                </div>

                <div>
                    <label for="Deskripsi" class="{{ $label }}">Deskripsi Singkat</label>
                    <textarea id="Deskripsi" name="Deskripsi" rows="4" class="{{ $input }}"
                              placeholder="Wisata alam dengan pemandangan indah...">{{ $val('Deskripsi') }}</textarea>
                </div>
                <div>
                    <label for="Gambar_Wisata" class="{{ $label }}">Gambar Wisata @unless ($isEdit)<span class="text-red-500">*</span>@endunless</label>
                    <div class="flex items-center gap-3">
                        <img id="previewGambar" src="{{ $isEdit && $wisata->Gambar_Wisata ? $wisata->gambar_url : '' }}" alt=""
                             class="h-20 w-28 rounded-lg object-contain bg-gray-100 border {{ $isEdit && $wisata->Gambar_Wisata ? '' : 'hidden' }}">
                        <div class="flex-1 min-w-0">
                            <input type="file" id="Gambar_Wisata" name="Gambar_Wisata" accept="image/*" @unless ($isEdit) required @endunless
                                   class="w-full text-sm file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-gray-800 file:text-white hover:file:bg-gray-900">
                            <p class="text-xs text-gray-500 mt-1">JPG / PNG, maks. 5MB{{ $isEdit ? '. Kosongkan jika tidak diganti.' : '' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
                <a href="{{ route('pengelola.wisata.index') }}"
                   class="px-6 py-2 border border-gray-300 hover:bg-gray-50 text-gray-700 font-medium rounded-lg">Batal</a>
                <button type="submit" class="px-6 py-2 bg-gray-800 hover:bg-gray-900 text-white font-medium rounded-lg">
                    <i class="fas fa-save mr-1"></i>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Wisata' }}
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('Gambar_Wisata').addEventListener('change', e => {
    const f = e.target.files[0], img = document.getElementById('previewGambar');
    if (f) { img.src = URL.createObjectURL(f); img.classList.remove('hidden'); }
});
</script>
