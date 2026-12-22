{{-- Field data tempat + jam buka. Dipakai saat membuat dan mengubah. --}}
@php
    $jamLama = $tempat->jamBuka->keyBy('hari');
    $isAdmin = auth()->user()->isAdmin();
@endphp

<div data-autosave-banner class="hidden mb-5 flex flex-wrap items-center justify-between gap-2 rounded-xl border border-primary/25 bg-primary-soft px-4 py-3 text-sm text-primary-dark">
    <span><i class="fa-solid fa-clock-rotate-left mr-1"></i> Isian yang belum tersimpan dipulihkan dari perangkat ini.</span>
    <button type="button" data-buang class="font-medium underline">Buang & muat data tersimpan</button>
</div>

<div class="grid gap-5">
    <div>
        <label for="nama" class="label">Nama tempat <span class="text-danger">*</span></label>
        <input id="nama" name="nama" value="{{ old('nama', $tempat->nama) }}" required maxlength="150" placeholder="Contoh: Warung Makan Bu Sri" @class(['input', 'input-error' => $errors->has('nama')])>
        <x-field-error name="nama" />
    </div>

    <div>
        <label for="deskripsi" class="label">Deskripsi <span class="font-normal text-muted">(opsional)</span></label>
        <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="2000" placeholder="Masakan rumahan, porsi besar, cocok untuk makan siang…" @class(['input', 'input-error' => $errors->has('deskripsi')])>{{ old('deskripsi', $tempat->deskripsi) }}</textarea>
        <x-field-error name="deskripsi" />
    </div>

    <div>
        <label for="alamat" class="label">Alamat <span class="text-danger">*</span></label>
        <textarea id="alamat" name="alamat" rows="2" maxlength="500" placeholder="Jl. …, Pabelan, Kartasura" @class(['input', 'input-error' => $errors->has('alamat')])>{{ old('alamat', $tempat->alamat) }}</textarea>
        <x-field-error name="alamat" />
    </div>

    <div class="grid gap-5 sm:grid-cols-[1.6fr_1fr]">
        <div>
            <label for="google_maps_url" class="label">Tautan Google Maps <span class="text-danger">*</span></label>
            <input id="google_maps_url" name="google_maps_url" type="url" value="{{ old('google_maps_url', $tempat->google_maps_url) }}" placeholder="https://maps.app.goo.gl/…" @class(['input', 'input-error' => $errors->has('google_maps_url')])>
            <x-field-error name="google_maps_url" />
            <p class="hint">Buka Google Maps → cari tempat Anda → Bagikan → Salin link.</p>
        </div>
        <div>
            <label for="no_telp" class="label">WhatsApp <span class="font-normal text-muted">(opsional)</span></label>
            <input id="no_telp" name="no_telp" type="tel" value="{{ old('no_telp', $tempat->no_telp) }}" placeholder="08xxxxxxxxxx" @class(['input', 'input-error' => $errors->has('no_telp')])>
            <x-field-error name="no_telp" />
        </div>
    </div>

    <fieldset class="rounded-2xl border border-line p-4">
        <legend class="text-sm font-medium">Titik lokasi di peta <span class="font-normal text-muted">(opsional)</span></legend>
        <p class="hint mt-0">Klik peta atau geser pin ke lokasi tempat. Bisa juga tempel koordinat dari Google Maps (klik kanan pada lokasi, lalu salin angkanya) ke kolom Latitude. Tempat tanpa titik tetap tayang, hanya tidak muncul di peta.</p>
        <div data-peta="{{ json_encode(['mode' => 'picker', 'kampus' => \App\Support\Kampus::data(), 'picker' => ['lat' => '#latitude', 'lng' => '#longitude', 'info' => '#info-titik']]) }}"
            class="mt-3 h-64 overflow-hidden rounded-xl ring-1 ring-line" role="application" aria-label="Pilih titik lokasi di peta"></div>
        <p id="info-titik" class="hint"></p>
        <div class="mt-3 grid gap-4 sm:grid-cols-2">
            <div>
                <label for="latitude" class="label">Latitude</label>
                <input id="latitude" name="latitude" inputmode="decimal" value="{{ old('latitude', $tempat->latitude) }}" placeholder="-7.5513143" @class(['input', 'input-error' => $errors->has('latitude')])>
                <x-field-error name="latitude" />
            </div>
            <div>
                <label for="longitude" class="label">Longitude</label>
                <input id="longitude" name="longitude" inputmode="decimal" value="{{ old('longitude', $tempat->longitude) }}" placeholder="110.7472515" @class(['input', 'input-error' => $errors->has('longitude')])>
                <x-field-error name="longitude" />
            </div>
        </div>
    </fieldset>

    @if ($isAdmin)
        <div>
            <label for="pemilik_id" class="label">Pemilik</label>
            <select id="pemilik_id" name="pemilik_id" @class(['input', 'input-error' => $errors->has('pemilik_id')])>
                <option value="">Tanpa pemilik (data awal admin)</option>
                @foreach ($pemilikList as $p)
                    <option value="{{ $p->id }}" @selected((string) old('pemilik_id', $tempat->user_id) === (string) $p->id)>{{ $p->name }} · {{ $p->email }}</option>
                @endforeach
            </select>
            <x-field-error name="pemilik_id" />
            <p class="hint">Tetapkan pemilik saat pemilik asli mendaftar dan meminta kepemilikan tempat ini.</p>
        </div>
    @endif

    {{-- Jam buka --}}
    <fieldset class="rounded-2xl border border-line p-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <legend class="text-sm font-medium">Jam buka <span class="text-danger">*</span></legend>
            <button type="button" data-salin-jam class="btn btn-ghost btn-sm"><i class="fa-regular fa-copy"></i> Salin Senin ke semua hari</button>
        </div>
        <p class="hint mt-0">Jika jam tutup lebih awal dari jam buka, dianggap buka sampai lewat tengah malam.</p>
        <div class="mt-3 divide-y divide-line/70">
            @foreach (\App\Support\JamOperasional::HARI as $i => $hari)
                @php
                    $j = $jamLama->get($i);
                    $tutup = (bool) old("jam.$i.tutup_seharian", $j?->tutup_seharian);
                @endphp
                <div data-jam-row class="grid grid-cols-[5rem_1fr] items-center gap-x-3 gap-y-2 py-2.5 sm:grid-cols-[6rem_1fr_1fr_auto]">
                    <span class="text-sm font-medium">{{ $hari }}</span>
                    <div class="col-start-2 flex items-center gap-2 sm:col-start-auto sm:col-span-2">
                        <label class="sr-only" for="jam-{{ $i }}-buka">Jam buka {{ $hari }}</label>
                        <input id="jam-{{ $i }}-buka" type="time" name="jam[{{ $i }}][buka]" value="{{ old("jam.$i.buka", $j?->jam_buka ? substr($j->jam_buka, 0, 5) : '') }}" @class(['input py-2', 'input-error' => $errors->has("jam.$i.buka")])>
                        <span class="text-muted">–</span>
                        <label class="sr-only" for="jam-{{ $i }}-tutup">Jam tutup {{ $hari }}</label>
                        <input id="jam-{{ $i }}-tutup" type="time" name="jam[{{ $i }}][tutup]" value="{{ old("jam.$i.tutup", $j?->jam_tutup ? substr($j->jam_tutup, 0, 5) : '') }}" @class(['input py-2', 'input-error' => $errors->has("jam.$i.tutup")])>
                    </div>
                    <label class="col-start-2 flex items-center gap-2 text-sm text-muted sm:col-start-auto">
                        <input type="hidden" name="jam[{{ $i }}][tutup_seharian]" value="0">
                        <input type="checkbox" data-jam-tutup name="jam[{{ $i }}][tutup_seharian]" value="1" @checked($tutup) class="size-4 accent-primary"> Tutup
                    </label>
                    @if ($errors->has("jam.$i.buka") || $errors->has("jam.$i.tutup"))
                        <p class="field-error col-span-full mt-0">{{ $errors->first("jam.$i.buka") ?: $errors->first("jam.$i.tutup") }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    </fieldset>
</div>
