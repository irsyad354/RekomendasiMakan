@extends('layouts.panel')

@section('title', 'Pengguna')
@section('heading', 'Pengguna')
@section('subheading', 'Daftar pemilik toko beserta tempat yang mereka kelola, dan akun customer.')

@section('content')
    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex gap-1 rounded-xl bg-cream-deep p-1 text-sm">
            <a href="{{ route('admin.pengguna.index') }}" @class(['flex-1 rounded-lg px-4 py-2 text-center', 'bg-white font-medium shadow-sm' => $peran === 'pemilik_toko', 'text-muted' => $peran !== 'pemilik_toko'])>Pemilik toko</a>
            <a href="{{ route('admin.pengguna.index', ['peran' => 'customer']) }}" @class(['flex-1 rounded-lg px-4 py-2 text-center', 'bg-white font-medium shadow-sm' => $peran === 'customer', 'text-muted' => $peran !== 'customer'])>Customer</a>
        </div>
        <form method="GET" class="relative sm:w-64">
            @if ($peran === 'customer')<input type="hidden" name="peran" value="customer">@endif
            <i class="fa-solid fa-magnifying-glass absolute top-1/2 left-3 -translate-y-1/2 text-xs text-muted"></i>
            <input name="q" value="{{ $q }}" placeholder="Cari nama atau email" class="input py-2 pl-8">
        </form>
    </div>

    @if ($penggunaList->isEmpty())
        <x-empty-state icon="fa-users" judul="Belum ada pengguna">Belum ada akun dengan peran ini.</x-empty-state>
    @else
        <div class="card table-wrap">
            <table class="tabel">
                <thead>
                    <tr>
                        <th>Nama</th><th>Terdaftar</th>
                        <th>{{ $peran === 'pemilik_toko' ? 'Tempat dikelola' : 'Rating' }}</th>
                        <th><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($penggunaList as $u)
                        <tr>
                            <td>
                                <p class="font-medium">{{ $u->name }}</p>
                                <p class="text-xs text-muted">{{ $u->email }}{{ $u->no_telp ? ' · '.$u->no_telp : '' }}</p>
                            </td>
                            <td class="whitespace-nowrap text-muted">{{ $u->created_at->translatedFormat('j M Y') }}</td>
                            <td>
                                @if ($peran === 'pemilik_toko')
                                    @forelse ($u->tempatMakan as $t)
                                        <a href="{{ route('kelola.tempat.edit', $t) }}" class="mb-1 flex items-center gap-2 text-sm hover:text-primary">{{ $t->nama }} <x-badge-status :status="$t->status" /></a>
                                    @empty
                                        <span class="text-muted">Belum ada</span>
                                    @endforelse
                                @else
                                    <span class="tabular-nums">{{ $u->ratings_count }}</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <button type="button" class="btn btn-ghost btn-sm whitespace-nowrap" data-toggle="#reset-{{ $u->id }}"><i class="fa-solid fa-key"></i> Reset sandi</button>
                                <form id="reset-{{ $u->id }}" method="POST" action="{{ route('admin.pengguna.password', $u) }}" class="mt-2 hidden">
                                    @csrf @method('PUT')
                                    <div class="flex gap-2">
                                        <input name="password_baru" type="text" minlength="8" required placeholder="Sandi baru (min 8)" class="input py-1.5 text-xs" aria-label="Kata sandi baru untuk {{ $u->name }}">
                                        <button class="btn btn-primary btn-sm">Simpan</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @error('password_baru')<p class="field-error mt-3">{{ $message }}</p>@enderror
        <div class="mt-6">{{ $penggunaList->links() }}</div>
    @endif
@endsection
