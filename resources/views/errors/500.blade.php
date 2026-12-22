@extends('errors.layout')
@section('kode', '500')
@section('icon', 'fa-plug-circle-exclamation')
@section('judul', 'Ada yang tidak beres')
@section('pesan', 'Terjadi kesalahan di server. Coba muat ulang halaman ini beberapa saat lagi.')
@section('aksi')
    <a href="javascript:location.reload()" class="btn btn-outline">Coba lagi</a>
@endsection
