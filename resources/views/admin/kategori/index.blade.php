@extends('layouts.panel')

@section('title', 'Kategori')
@section('heading', 'Kategori makanan')
@section('subheading', 'Dipakai untuk mengelompokkan menu dan filter di beranda. Kategori yang masih dipakai menu tidak bisa dihapus.')

@section('content')
    <div class="grid gap-6 lg:grid-cols-[1fr_18rem]">
        <div class="card table-wrap">
            <table class="tabel">
                <thead><tr><th>Nama</th><th class="text-right">Menu</th><th><span class="sr-only">Aksi</span></th></tr></thead>
                <tbody>
                    @forelse ($kategoriList as $k)
                        <tr>
                            <td>
                                <form method="POST" action="{{ route('admin.kategori.update', $k) }}" id="ubah-{{ $k->id }}" class="hidden space-y-2">
                                    @csrf @method('PUT')
                                    <input name="nama" value="{{ $k->nama }}" class="input py-2" required aria-label="Nama kategori">
                                    <input name="deskripsi" value="{{ $k->deskripsi }}" class="input py-2" placeholder="Deskripsi (opsional)" aria-label="Deskripsi">
                                    <div class="flex gap-2">
                                        <button class="btn btn-primary btn-sm">Simpan</button>
                                        <button type="button" class="btn btn-ghost btn-sm" data-toggle="#ubah-{{ $k->id }}">Batal</button>
                                    </div>
                                </form>
                                <p class="font-medium">{{ $k->nama }}</p>
                                @if ($k->deskripsi)<p class="text-xs text-muted">{{ $k->deskripsi }}</p>@endif
                            </td>
                            <td class="text-right tabular-nums">{{ $k->menu_count }}</td>
                            <td class="text-right whitespace-nowrap">
                                <button type="button" class="btn btn-ghost btn-sm" data-toggle="#ubah-{{ $k->id }}" title="Ubah"><i class="fa-regular fa-pen-to-square"></i><span class="sr-only">Ubah</span></button>
                                <form method="POST" action="{{ route('admin.kategori.destroy', $k) }}" class="inline" data-confirm="Hapus kategori {{ $k->nama }}?" data-confirm-label="Hapus">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-ghost btn-sm text-danger" title="{{ $k->menu_count ? 'Masih dipakai menu' : 'Hapus' }}"><i class="fa-regular fa-trash-can"></i><span class="sr-only">Hapus</span></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-8 text-center text-muted">Belum ada kategori.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <form method="POST" action="{{ route('admin.kategori.store') }}" class="card space-y-4 self-start p-5">
            @csrf
            <h2 class="font-semibold">Tambah kategori</h2>
            <div>
                <label for="nama" class="label">Nama</label>
                <input id="nama" name="nama" value="{{ old('nama') }}" required maxlength="100" placeholder="Contoh: Seafood" @class(['input', 'input-error' => $errors->has('nama')])>
                <x-field-error name="nama" />
            </div>
            <div>
                <label for="deskripsi" class="label">Deskripsi <span class="font-normal text-muted">(opsional)</span></label>
                <input id="deskripsi" name="deskripsi" value="{{ old('deskripsi') }}" maxlength="255" class="input">
            </div>
            <button class="btn btn-primary w-full"><i class="fa-solid fa-plus"></i> Tambah</button>
        </form>
    </div>
@endsection
