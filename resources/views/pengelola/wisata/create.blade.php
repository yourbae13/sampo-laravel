@extends('layouts.pengelola')

@section('title', 'Tambah Wisata')
@section('page_title', 'Tambah Wisata')
@section('page_subtitle', 'Daftarkan destinasi baru untuk divalidasi admin')

@section('content')
    @include('pengelola.wisata._form', ['wisata' => null])
@endsection
