@extends('layouts.pengelola')

@section('title', 'Edit Wisata')
@section('page_title', 'Edit Wisata')
@section('page_subtitle', 'Perbarui informasi destinasi kamu')

@section('content')
    @include('pengelola.wisata._form', ['wisata' => $wisata])
@endsection
