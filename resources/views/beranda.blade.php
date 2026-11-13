@extends('layouts.app')

@section('judul', 'Beranda')

@section('isi')
    <h1 class="text-xl font-semibold">Selamat datang, {{ auth()->user()->name }}</h1>
    <p class="mt-2 text-gray-600">Fitur pesanan untuk Kasir akan ditambahkan di tahap berikutnya.</p>
@endsection
