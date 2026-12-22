@extends('layouts.panel')

@php
    $isAdmin = auth()->user()->isAdmin();
    $isPemilik = ! $isAdmin;
    $fotoTempat = $tempat->fotoTempat->where('jenis', 'tempat');
    $fotoMakanan = $tempat->fotoTempat->where('jenis', 'makanan');
    $terakhir = $tempat->pengajuan->first();
    $bisaAjukan = $isPemilik && in_array($tempat->status, ['draft', 'ditolak'], true);
@endphp

@section('title', $tempat->nama)
@section('breadcrumb')
    <a href="{{ $isAdmin ? route('admin.tempat.index') : route('pemilik.dashboard') }}" class="hover:text-primary">{{ $isAdmin ? 'Tempat makan' : 'Tempat saya' }}</a> / Kelola
@endsection
@section('heading')
    <span class="inline-flex flex-wrap items-center gap-3">{{ $tempat->nama }} <x-badge-status :status="$tempat->status" class="text-sm" /></span>
@endsection
@section('subheading')
    @if ($isAdmin)
        Pemilik: {{ $tempat->pemilik?->name ?? 'Tanpa pemilik' }}
    @else
        Terakhir diubah {{ $tempat->updated_at->diffForHumans() }}
    @endif
@endsection
@section('actions')
    @if ($tempat->status === 'terbit')
        <a href="{{ route('tempat.show', $tempat->slug) }}" target="_blank" class="btn btn-outline"><i class="fa-solid fa-arrow-up-right-from-square text-xs"></i> Halaman publik</a>
    @endif
@endsection

@section('content')
    {{-- Status banners --}}
    @if ($tempat->status === 'menunggu')
        <div class="mb-6 flex flex-col gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800 sm:flex-row sm:items-center sm:justify-between">
            <p><i class="fa-solid fa-lock mr-1.5"></i> Sedang diperiksa admin. Data dikunci agar yang disetujui sama dengan yang diperiksa.</p>
            @if ($isPemilik)
                <form method="POST" action="{{ route('pemilik.pengajuan.tarik', $tempat) }}" data-confirm="Tarik pengajuan? Status kembali menjadi Draf dan Anda perlu mengirim ulang setelah mengedit." data-confirm-label="Tarik pengajuan">
                    @csrf
                    <button class="btn btn-outline btn-sm shrink-0">Tarik pengajuan untuk mengedit</button>
                </form>
            @else
                <a href="{{ route('admin.pengajuan.show', $terakhir) }}" class="btn btn-primary btn-sm shrink-0">Periksa pengajuan</a>
            @endif
        </div>
    @elseif ($tempat->status === 'ditolak' && $terakhir?->alasan_penolakan)
        <div class="mb-6 rounded-2xl border border-danger/20 bg-danger-soft p-4 text-sm text-danger">
            <p class="font-semibold"><i class="fa-solid fa-circle-xmark mr-1.5"></i> Pengajuan ditolak {{ $terakhir->diperiksa_pada?->translatedFormat('j F Y, H:i') }}</p>
            <p class="mt-1">{{ $terakhir->alasan_penolakan }}</p>
            @if ($isPemilik)<p class="mt-2 text-danger/80">Perbaiki data di bawah, lalu kirim ulang.</p>@endif
        </div>
    @elseif ($tempat->status === 'terbit' && $isPemilik)
        <div class="mb-6 rounded-2xl border border-success/20 bg-success-soft p-4 text-sm text-success">
            <i class="fa-solid fa-circle-check mr-1.5"></i> Tempat Anda tayang. Perubahan menu, harga, dan data lain langsung terlihat pelanggan.
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-[1fr_17rem]">
        {{-- Panel status (di atas pada ponsel) --}}
        <aside id="pengajuan" class="space-y-4 lg:order-2 lg:sticky lg:top-24 lg:self-start">
            <div class="card p-5">
                <h2 class="text-sm font-semibold">Kelengkapan data</h2>
                @php
                    $syarat = ['Nama tempat', 'Alamat', 'Tautan Google Maps yang valid', 'Jam buka untuk 7 hari', 'Minimal 1 foto tempat', 'Minimal 1 menu'];
                    $selesai = count($syarat) - count($kekurangan);
                @endphp
                <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-cream-deep">
                    <div class="h-full rounded-full bg-primary" style="width: {{ round($selesai / count($syarat) * 100) }}%"></div>
                </div>
                <ul class="mt-4 space-y-2 text-sm">
                    @foreach ($syarat as $s)
                        @php $ok = ! in_array($s, $kekurangan, true); @endphp
                        <li class="flex items-center gap-2 {{ $ok ? 'text-ink' : 'text-muted' }}">
                            <i class="fa-solid {{ $ok ? 'fa-circle-check text-success' : 'fa-circle text-line' }}"></i> {{ $s }}
                        </li>
                    @endforeach
                </ul>

                @if ($bisaAjukan)
                    <form method="POST" action="{{ route('pemilik.pengajuan.ajukan', $tempat) }}" class="mt-5">
                        @csrf
                        <button class="btn btn-primary w-full" @disabled($kekurangan)>
                            <i class="fa-solid fa-paper-plane"></i> {{ $tempat->status === 'ditolak' ? 'Kirim ulang' : 'Kirim untuk diperiksa' }}
                        </button>
                        @if ($kekurangan)
                            <p class="hint text-center">Lengkapi {{ count($kekurangan) }} data lagi untuk mengirim.</p>
                        @endif
                    </form>
                @endif

                @if ($isAdmin)
                    <div class="mt-5 space-y-2 border-t border-line pt-4">
                        @if (in_array($tempat->status, ['draft', 'ditolak', 'disembunyikan'], true))
                            <form method="POST" action="{{ route('admin.tempat.terbitkan', $tempat) }}">
                                @csrf
                                <button class="btn btn-primary w-full" @disabled($kekurangan)>
                                    <i class="fa-solid fa-eye"></i> {{ $tempat->status === 'disembunyikan' ? 'Terbitkan kembali' : 'Terbitkan langsung' }}
                                </button>
                            </form>
                        @endif
                        @if ($tempat->status === 'terbit')
                            <form method="POST" action="{{ route('admin.tempat.sembunyikan', $tempat) }}" data-confirm="Sembunyikan {{ $tempat->nama }} dari publik? Data tidak dihapus." data-confirm-label="Sembunyikan">
                                @csrf
                                <button class="btn btn-outline w-full"><i class="fa-solid fa-eye-slash"></i> Sembunyikan</button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('admin.tempat.destroy', $tempat) }}" data-confirm="Hapus {{ $tempat->nama }} beserta semua menu, foto, dan riwayatnya? Tindakan ini tidak bisa dibatalkan." data-confirm-label="Hapus permanen">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger w-full"><i class="fa-regular fa-trash-can"></i> Hapus tempat</button>
                        </form>
                    </div>
                @endif
            </div>

            @if ($tempat->pengajuan->isNotEmpty())
                <div class="card p-5">
                    <h2 class="text-sm font-semibold">Riwayat pengajuan</h2>
                    <ol class="mt-3 space-y-3">
                        @foreach ($tempat->pengajuan as $p)
                            <li class="text-sm">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-muted">{{ $p->created_at->translatedFormat('j M Y, H:i') }}</span>
                                    <x-badge-status :status="$p->status" />
                                </div>
                                @if ($p->alasan_penolakan)
                                    <p class="mt-1 text-xs text-muted">“{{ $p->alasan_penolakan }}”</p>
                                @endif
                                @if ($p->pemeriksa)
                                    <p class="mt-0.5 text-xs text-muted">oleh {{ $p->pemeriksa->name }}, {{ $p->diperiksa_pada?->translatedFormat('j M H:i') }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endif
        </aside>

        <div class="min-w-0 space-y-6 lg:order-1">
            {{-- Data tempat --}}
            <section id="data" class="card p-5 sm:p-6">
                <h2 class="mb-5 text-lg font-semibold">Data tempat & jam buka</h2>
                <form method="POST" action="{{ route('kelola.tempat.update', $tempat) }}" data-autosave="tempat-{{ $tempat->id }}" data-has-old="{{ $errors->any() ? '1' : '0' }}">
                    @csrf @method('PUT')
                    <fieldset @disabled(! $bolehUbah)>
                        @include('kelola.tempat._form')
                        @if ($bolehUbah)
                            <div class="mt-6 flex justify-end border-t border-line pt-5">
                                <button class="btn btn-primary"><i class="fa-regular fa-floppy-disk"></i> Simpan perubahan</button>
                            </div>
                        @endif
                    </fieldset>
                </form>
            </section>

            {{-- Foto --}}
            <section id="foto" class="card p-5 sm:p-6">
                <h2 class="text-lg font-semibold">Foto</h2>
                <p class="mt-1 text-sm text-muted">JPG atau PNG, maksimal 2 MB per file. Foto tempat pertama menjadi foto utama di daftar.</p>

                @foreach ([['tempat', 'Foto tempat', $fotoTempat, \App\Models\TempatMakan::MAKS_FOTO_TEMPAT], ['makanan', 'Foto makanan', $fotoMakanan, \App\Models\TempatMakan::MAKS_FOTO_MAKANAN]] as [$jenis, $judul, $daftar, $maks])
                    <div class="mt-6">
                        <div class="flex items-center justify-between">
                            <h3 class="text-sm font-medium">{{ $judul }} <span class="font-normal text-muted">({{ $daftar->count() }}/{{ $maks }})</span></h3>
                        </div>
                        <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4">
                            @foreach ($daftar as $foto)
                                <figure class="group relative aspect-square overflow-hidden rounded-xl bg-cream-deep ring-1 ring-line">
                                    <img src="{{ $foto->url }}" alt="" class="img-cover">
                                    @if ($jenis === 'tempat' && $loop->first)
                                        <span class="absolute top-2 left-2 rounded-full bg-white/95 px-2 py-0.5 text-[10px] font-semibold text-primary-dark shadow-sm">Utama</span>
                                    @endif
                                    @if ($bolehUbah)
                                        <div class="absolute inset-x-0 bottom-0 flex justify-end gap-1 bg-gradient-to-t from-ink/60 to-transparent p-2">
                                            @if ($jenis === 'tempat' && ! $loop->first)
                                                <form method="POST" action="{{ route('kelola.foto.utama', [$tempat, $foto]) }}">
                                                    @csrf
                                                    <button class="grid size-8 place-items-center rounded-lg bg-white/95 text-xs text-ink hover:bg-white" title="Jadikan utama"><i class="fa-regular fa-star"></i><span class="sr-only">Jadikan utama</span></button>
                                                </form>
                                            @endif
                                            <form method="POST" action="{{ route('kelola.foto.destroy', [$tempat, $foto]) }}" data-confirm="Hapus foto ini? Tindakan ini tidak bisa dibatalkan." data-confirm-label="Hapus foto">
                                                @csrf @method('DELETE')
                                                <button class="grid size-8 place-items-center rounded-lg bg-white/95 text-xs text-danger hover:bg-white" title="Hapus"><i class="fa-regular fa-trash-can"></i><span class="sr-only">Hapus</span></button>
                                            </form>
                                        </div>
                                    @endif
                                </figure>
                            @endforeach

                            @if ($bolehUbah && $daftar->count() < $maks)
                                <div data-upload="{{ route('kelola.foto.store', $tempat) }}" data-jenis="{{ $jenis }}" class="contents">
                                    <form method="POST" action="{{ route('kelola.foto.store', $tempat) }}" enctype="multipart/form-data" class="aspect-square">
                                        @csrf
                                        <input type="hidden" name="jenis" value="{{ $jenis }}">
                                        <label class="flex size-full cursor-pointer flex-col items-center justify-center gap-1.5 rounded-xl border-2 border-dashed border-line bg-cream/60 text-center text-xs text-muted transition hover:border-primary/50 hover:text-primary">
                                            <i class="fa-solid fa-cloud-arrow-up text-xl"></i>
                                            Tambah foto
                                            <input type="file" name="foto[]" accept="image/jpeg,image/png" multiple class="sr-only" onchange="if(!this.closest('[data-upload]').dataset.js){this.form.submit()}">
                                        </label>
                                    </form>
                                    <ul data-upload-list class="col-span-full hidden space-y-2"></ul>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </section>

            {{-- Menu --}}
            <section id="menu" class="card p-5 sm:p-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-semibold">Menu & harga</h2>
                        <p class="mt-1 text-sm text-muted">
                            {{ $tempat->menu->count() }} menu
                            @if ($tempat->menu_diperbarui_pada) · diperbarui {{ $tempat->menu_diperbarui_pada->diffForHumans() }} @endif
                        </p>
                    </div>
                    @if ($bolehUbah)
                        @if ($kategoriAda)
                            <a href="{{ route('kelola.menu.create', $tempat) }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah menu</a>
                        @else
                            <span class="text-sm text-muted">Belum ada kategori. Admin perlu membuat kategori.</span>
                        @endif
                    @endif
                </div>

                @if ($tempat->menu->isEmpty())
                    <div class="mt-5 rounded-xl border border-dashed border-line px-4 py-8 text-center text-sm text-muted">Belum ada menu. Tambahkan minimal satu menu beserta harganya.</div>
                @else
                    <div class="table-wrap mt-4 -mx-5 sm:mx-0">
                        <table class="tabel">
                            <thead><tr><th>Menu</th><th>Kategori</th><th class="text-right">Harga</th><th class="w-24"><span class="sr-only">Aksi</span></th></tr></thead>
                            <tbody>
                                @foreach ($tempat->menu as $m)
                                    <tr>
                                        <td>
                                            <div class="flex items-center gap-3">
                                                <div class="size-10 shrink-0 overflow-hidden rounded-lg bg-cream-deep"><img src="{{ $m->foto_url ?? asset('images/placeholder.svg') }}" alt="" class="img-cover"></div>
                                                <div>
                                                    <p class="font-medium">{{ $m->nama_menu }}</p>
                                                    @unless ($m->is_tersedia)<span class="text-xs text-muted">Sedang habis</span>@endunless
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-muted">{{ $m->kategori?->nama }}</td>
                                        <td class="text-right font-medium whitespace-nowrap text-secondary">{{ rupiah($m->harga) }}</td>
                                        <td>
                                            @if ($bolehUbah)
                                                <div class="flex justify-end gap-1">
                                                    <a href="{{ route('kelola.menu.edit', [$tempat, $m]) }}" class="btn btn-ghost btn-sm" title="Ubah"><i class="fa-regular fa-pen-to-square"></i><span class="sr-only">Ubah</span></a>
                                                    <form method="POST" action="{{ route('kelola.menu.destroy', [$tempat, $m]) }}" data-confirm="Hapus menu {{ $m->nama_menu }}? Tindakan ini tidak bisa dibatalkan." data-confirm-label="Hapus menu">
                                                        @csrf @method('DELETE')
                                                        <button class="btn btn-ghost btn-sm text-danger" title="Hapus"><i class="fa-regular fa-trash-can"></i><span class="sr-only">Hapus</span></button>
                                                    </form>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection
