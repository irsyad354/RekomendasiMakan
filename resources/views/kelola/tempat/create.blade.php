@extends('layouts.panel')

@section('title', 'Tambah tempat')
@section('breadcrumb')
    <a href="{{ auth()->user()->isAdmin() ? route('admin.tempat.index') : route('pemilik.dashboard') }}" class="hover:text-primary">{{ auth()->user()->isAdmin() ? 'Tempat makan' : 'Tempat saya' }}</a> / Baru
@endsection
@section('heading', 'Tambah tempat makan')
@section('subheading', 'Simpan sebagai draf dulu. Foto dan menu bisa ditambahkan setelah draf tersimpan.')

@section('content')
    <form method="POST" action="{{ route('kelola.tempat.store') }}" class="card p-5 sm:p-6" data-autosave="tempat-baru" data-has-old="{{ $errors->any() || old('nama') ? '1' : '0' }}">
        @csrf
        @include('kelola.tempat._form')
        <div class="mt-6 flex justify-end gap-2 border-t border-line pt-5">
            <a href="{{ url()->previous() }}" class="btn btn-outline">Batal</a>
            <button class="btn btn-primary"><i class="fa-regular fa-floppy-disk"></i> Simpan draf</button>
        </div>
    </form>
@endsection
