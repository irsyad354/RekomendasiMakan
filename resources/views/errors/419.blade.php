@extends('errors.layout')
@section('kode', '419')
@section('icon', 'fa-clock-rotate-left')
@section('judul', 'Sesi berakhir')
@section('pesan', 'Halaman terlalu lama dibuka. Muat ulang lalu coba lagi.')
@section('aksi')
    <a href="javascript:history.back()" class="btn btn-outline">Kembali</a>
@endsection
