@extends('errors.layout')
@section('kode', '403')
@section('icon', 'fa-lock')
@section('judul', 'Akses ditolak')
@section('pesan', 'Kamu tidak memiliki izin untuk membuka halaman ini.')
@section('aksi')
    <a href="/login" class="btn btn-outline">Masuk dengan akun lain</a>
@endsection
