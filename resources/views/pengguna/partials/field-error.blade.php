{{-- Error validasi satu field. Pakai: @include('pengguna.partials.field-error', ['field' => 'jumlah']) --}}
@error($field)
    <p class="text-red-600 text-sm mt-1" role="alert">{{ $message }}</p>
@enderror
