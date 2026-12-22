@extends('layouts.panel')

@php $baru = ! $menu->exists; @endphp

@section('title', $baru ? 'Tambah menu' : 'Ubah menu')
@section('breadcrumb')
    <a href="{{ route('kelola.tempat.edit', $tempat) }}#menu" class="hover:text-primary">{{ $tempat->nama }}</a> / Menu
@endsection
@section('heading', $baru ? 'Tambah menu' : 'Ubah menu')
@section('subheading', $tempat->status === 'terbit' ? 'Tempat ini sudah terbit, jadi perubahan langsung tayang.' : 'Menu akan tampil setelah tempat disetujui admin.')

@section('content')
    <form method="POST" enctype="multipart/form-data"
        action="{{ $baru ? route('kelola.menu.store', $tempat) : route('kelola.menu.update', [$tempat, $menu]) }}"
        class="card max-w-2xl p-5 sm:p-6" novalidate>
        @csrf
        @unless ($baru) @method('PUT') @endunless

        <div class="grid gap-5">
            <div>
                <label for="nama_menu" class="label">Nama menu <span class="text-danger">*</span></label>
                <input id="nama_menu" name="nama_menu" value="{{ old('nama_menu', $menu->nama_menu) }}" required maxlength="150" placeholder="Contoh: Ayam Geprek Sambal Bawang" @class(['input', 'input-error' => $errors->has('nama_menu')])>
                <x-field-error name="nama_menu" />
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="harga" class="label">Harga <span class="text-danger">*</span></label>
                    <div class="relative">
                        <span class="pointer-events-none absolute top-1/2 left-3.5 -translate-y-1/2 text-sm text-muted">Rp</span>
                        <input id="harga" name="harga" inputmode="numeric" value="{{ old('harga', $menu->harga) }}" required placeholder="12000" @class(['input pl-10', 'input-error' => $errors->has('harga')])>
                    </div>
                    <x-field-error name="harga" />
                    <p class="hint">Angka bulat tanpa titik, contoh 12000.</p>
                </div>
                <div>
                    <label for="kategori_id" class="label">Kategori <span class="text-danger">*</span></label>
                    <select id="kategori_id" name="kategori_id" required @class(['input', 'input-error' => $errors->has('kategori_id')])>
                        <option value="">Pilih kategori</option>
                        @foreach ($kategoriList as $k)
                            <option value="{{ $k->id }}" @selected((string) old('kategori_id', $menu->kategori_id) === (string) $k->id)>{{ $k->nama }}</option>
                        @endforeach
                    </select>
                    <x-field-error name="kategori_id" />
                </div>
            </div>

            <div>
                <label for="deskripsi" class="label">Deskripsi <span class="font-normal text-muted">(opsional)</span></label>
                <textarea id="deskripsi" name="deskripsi" rows="2" maxlength="500" class="input">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                <x-field-error name="deskripsi" />
            </div>

            <div>
                <span class="label">Foto <span class="font-normal text-muted">(opsional, JPG/PNG maks 2 MB)</span></span>
                <div class="flex items-center gap-4">
                    <div class="size-20 shrink-0 overflow-hidden rounded-xl bg-cream-deep ring-1 ring-line">
                        <img id="pratinjau-menu" src="{{ $menu->foto_url ?? asset('images/placeholder.svg') }}" alt="" class="img-cover">
                    </div>
                    <div class="space-y-2">
                        <input type="file" name="foto" accept="image/jpeg,image/png" class="block text-sm text-muted file:mr-3 file:rounded-lg file:border-0 file:bg-primary-soft file:px-3 file:py-2 file:text-sm file:font-medium file:text-primary-dark hover:file:bg-accent"
                            onchange="const f=this.files[0]; if(f){document.getElementById('pratinjau-menu').src=URL.createObjectURL(f)}">
                        @if ($menu->foto)
                            <label class="flex items-center gap-2 text-sm text-muted"><input type="checkbox" name="hapus_foto" value="1" class="size-4 accent-primary"> Hapus foto saat ini</label>
                        @endif
                    </div>
                </div>
                <x-field-error name="foto" />
            </div>

            <label class="flex items-center gap-3 rounded-xl border border-line p-3.5 text-sm">
                <input type="checkbox" name="is_tersedia" value="1" class="size-4 accent-primary" @checked(old('is_tersedia', $menu->is_tersedia ?? true))>
                <span><span class="font-medium">Tersedia</span><span class="block text-xs text-muted">Hapus centang jika menu sedang habis. Menu tetap tampil dengan label "Habis".</span></span>
            </label>
        </div>

        <div class="mt-6 flex justify-end gap-2 border-t border-line pt-5">
            <a href="{{ route('kelola.tempat.edit', $tempat) }}#menu" class="btn btn-outline">Batal</a>
            <button class="btn btn-primary"><i class="fa-regular fa-floppy-disk"></i> {{ $baru ? 'Tambah menu' : 'Simpan' }}</button>
        </div>
    </form>
@endsection
