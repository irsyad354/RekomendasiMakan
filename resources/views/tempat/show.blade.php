@extends('layouts.app')

@section('title', $tempat->nama)
@section('description', \Illuminate\Support\Str::limit($tempat->deskripsi ?: $tempat->alamat, 150))

@section('content')
    <div class="mx-auto max-w-6xl px-4 pt-6 sm:px-6">
        <a href="{{ url()->previous() !== url()->current() && str_starts_with(url()->previous(), url('/')) ? url()->previous() : route('home') }}" class="inline-flex items-center gap-2 text-sm text-muted hover:text-primary">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke daftar
        </a>
    </div>
    @include('tempat._detail', ['preview' => false])
@endsection
