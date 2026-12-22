import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

const UBIN = 'https://tile.openstreetmap.org/{z}/{x}/{y}.png';
const ATRIBUSI =
    '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>';

const esc = (s) =>
    String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]);
const rupiah = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');
const fmtJarak = (km) => (km < 1 ? Math.round((km * 1000) / 10) * 10 + ' m' : km.toFixed(1).replace('.', ',') + ' km');

function jarakKm(lat1, lng1, lat2, lng2) {
    const r = 6371;
    const rad = (d) => (d * Math.PI) / 180;
    const a =
        Math.sin(rad(lat2 - lat1) / 2) ** 2 +
        Math.cos(rad(lat1)) * Math.cos(rad(lat2)) * Math.sin(rad(lng2 - lng1) / 2) ** 2;
    return r * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
}

function pin(kelas, ikon, besar = false) {
    const [w, h, ax, ay] = besar ? [44, 54, 22, 52] : [38, 46, 19, 44];
    return L.divIcon({
        className: 'peta-pin-wrap',
        html: `<span class="peta-pin ${kelas}"><i class="fa-solid ${ikon}"></i></span>`,
        iconSize: [w, h],
        iconAnchor: [ax, ay],
        popupAnchor: [0, -(ay - 4)],
    });
}

const pinTempat = (t) => pin(t.buka === false ? 'peta-pin-tutup' : '', 'fa-utensils');

function popupHtml(t) {
    const harga =
        t.hargaMin == null ? '' : t.hargaMin === t.hargaMax ? rupiah(t.hargaMin) : `${rupiah(t.hargaMin)} – ${rupiah(t.hargaMax)}`;
    const status =
        t.buka === true
            ? '<span class="peta-status peta-buka">Buka sekarang</span>'
            : t.buka === false
              ? '<span class="peta-status peta-tutup">Tutup</span>'
              : '';
    return `<div class="peta-kartu">
        ${t.foto ? `<img class="peta-foto" src="${esc(t.foto)}" alt="" loading="lazy">` : ''}
        <div class="peta-isi">
            <p class="peta-nama">${esc(t.nama)}</p>
            <p class="peta-meta">${status}<span>${fmtJarak(t.jarak)} dari UMS</span></p>
            ${harga ? `<p class="peta-harga">${esc(harga)}</p>` : ''}
            <div class="peta-aksi">
                <a class="peta-tombol peta-utama" href="${esc(t.url)}">Lihat detail</a>
                ${t.rute ? `<a class="peta-tombol" href="${esc(t.rute)}" target="_blank" rel="noopener">Rute</a>` : ''}
            </div>
        </div>
    </div>`;
}

function dasar(el, cfg, opsi = {}) {
    const k = cfg.kampus;
    const map = L.map(el, { zoomControl: true, attributionControl: true, ...opsi }).setView([k.lat, k.lng], 15);
    L.tileLayer(UBIN, { attribution: ATRIBUSI, subdomains: 'abcd', maxZoom: 19 }).addTo(map);

    const lingkaran = L.circle([k.lat, k.lng], {
        radius: k.radius * 1000,
        color: '#d97736',
        weight: 1.5,
        dashArray: '6 6',
        fillColor: '#d97736',
        fillOpacity: 0.05,
        interactive: false,
    }).addTo(map);

    L.marker([k.lat, k.lng], { icon: pin('peta-pin-kampus', 'fa-graduation-cap', true), title: k.nama, zIndexOffset: 500 })
        .bindTooltip(`<strong>${esc(k.nama)}</strong><br>Pusat radius ${k.radius} km`, { direction: 'top', offset: [0, -50] })
        .addTo(map);

    return { map, lingkaran, k };
}

function initPeta(el, cfg) {
    const { map, lingkaran, k } = dasar(el, cfg, { scrollWheelZoom: true });
    const layer = L.layerGroup().addTo(map);
    const marker = new Map();
    let aktif = null;

    const tandai = (slug) => {
        aktif?.querySelector('.peta-pin')?.classList.remove('peta-pin-aktif');
        aktif = marker.get(slug)?._icon ?? null;
        aktif?.querySelector('.peta-pin')?.classList.add('peta-pin-aktif');
        document.querySelectorAll('[data-peta-item]').forEach((b) => {
            const on = b.dataset.petaItem === slug;
            b.classList.toggle('peta-item-aktif', on);
            if (on) {
                b.setAttribute('aria-current', 'true');
                b.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
            } else b.removeAttribute('aria-current');
        });
    };

    cfg.tempat.forEach((t) => {
        const m = L.marker([t.lat, t.lng], { icon: pinTempat(t), title: t.nama, riseOnHover: true })
            .bindPopup(popupHtml(t), { className: 'peta-popup', minWidth: 240, maxWidth: 240 })
            .on('click', () => tandai(t.slug))
            .on('popupclose', () => {
                if (aktif === m._icon) tandai(null);
            })
            .addTo(layer);
        marker.set(t.slug, m);
    });

    const fokus = (slug) => {
        const m = marker.get(slug);
        if (!m) return;
        const zoom = Math.max(map.getZoom(), 17);
        tandai(slug);
        // Animasi tidak berjalan di tab latar belakang, jadi pindah langsung dan buka popup.
        if (document.hidden || matchMedia('(prefers-reduced-motion: reduce)').matches) {
            map.setView(m.getLatLng(), zoom, { animate: false });
            m.openPopup();
            return;
        }
        map.flyTo(m.getLatLng(), zoom, { duration: 0.6 });
        map.once('moveend', () => m.openPopup());
    };

    // Tampilan awal: seluruh radius + semua pin.
    const batas = lingkaran.getBounds();
    cfg.tempat.forEach((t) => batas.extend([t.lat, t.lng]));
    map.fitBounds(batas.pad(0.05));
    if (cfg.fokus) setTimeout(() => fokus(cfg.fokus), 300);

    document.querySelectorAll('[data-peta-item]').forEach((b) => b.addEventListener('click', () => fokus(b.dataset.petaItem)));

    // Cari di daftar sekaligus menyaring pin.
    const cari = document.querySelector('[data-peta-cari]');
    const kosong = document.querySelector('[data-peta-kosong]');
    cari?.addEventListener('input', () => {
        const q = cari.value.trim().toLowerCase();
        let tampil = 0;
        document.querySelectorAll('[data-peta-item]').forEach((b) => {
            const cocok = !q || b.dataset.nama.toLowerCase().includes(q);
            b.closest('li').classList.toggle('hidden', !cocok);
            const m = marker.get(b.dataset.petaItem);
            if (cocok) {
                layer.addLayer(m);
                tampil++;
            } else layer.removeLayer(m);
        });
        kosong?.classList.toggle('hidden', tampil > 0);
    });

    // Lokasi saya.
    const tombol = document.querySelector('[data-peta-lokasi]');
    let saya = null;
    tombol?.addEventListener('click', () => {
        if (!navigator.geolocation) return (tombol.querySelector('span').textContent = 'Tidak didukung');
        tombol.querySelector('span').textContent = 'Mencari…';
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                const ll = [pos.coords.latitude, pos.coords.longitude];
                saya?.remove();
                saya = L.circleMarker(ll, { radius: 8, color: '#fff', weight: 3, fillColor: '#2563eb', fillOpacity: 1 })
                    .bindTooltip('Kamu di sini')
                    .addTo(map);
                map.flyTo(ll, 16);
                tombol.querySelector('span').textContent = 'Lokasi saya';
            },
            () => (tombol.querySelector('span').textContent = 'Izin lokasi ditolak'),
            { enableHighAccuracy: true, timeout: 10000 },
        );
    });

    el._map = map;
    return k;
}

function initMini(el, cfg) {
    const { map, lingkaran } = dasar(el, cfg, {
        scrollWheelZoom: true,
        dragging: !L.Browser.mobile,
        tap: false,
    });
    const t = cfg.tempat[0];
    const m = L.marker([t.lat, t.lng], { icon: pinTempat(t), title: t.nama })
        .bindPopup(popupHtml(t), { className: 'peta-popup', minWidth: 240, maxWidth: 240 })
        .addTo(map);
    m._icon?.querySelector('.peta-pin')?.classList.add('peta-pin-aktif');
    map.fitBounds(L.latLngBounds([[t.lat, t.lng], [cfg.kampus.lat, cfg.kampus.lng]]), {
        paddingTopLeft: [50, 70],
        paddingBottomRight: [50, 40],
        maxZoom: 17,
    });
    el._map = map;
    void lingkaran;
}

function initPemilih(el, cfg) {
    const lat = document.querySelector(cfg.picker.lat);
    const lng = document.querySelector(cfg.picker.lng);
    const info = document.querySelector(cfg.picker.info);
    const { map, k } = dasar(el, cfg, { scrollWheelZoom: false });
    const bisaUbah = !lat.disabled;
    let marker = null;

    const valid = () => {
        const a = parseFloat(lat.value);
        const b = parseFloat(lng.value);
        return Number.isFinite(a) && Number.isFinite(b) && Math.abs(a) <= 90 && Math.abs(b) <= 180 ? [a, b] : null;
    };

    const ringkas = () => {
        const p = valid();
        if (!p) {
            info.textContent = 'Belum ada titik. Klik peta untuk menaruh pin.';
            info.className = 'hint';
            return;
        }
        const km = jarakKm(k.lat, k.lng, p[0], p[1]);
        const luar = km > k.radius;
        info.textContent = `${fmtJarak(km)} dari ${k.nama}${luar ? `. Di luar radius ${k.radius} km, admin akan menilai.` : '.'}`;
        info.className = 'mt-1.5 text-xs ' + (luar ? 'text-danger' : 'text-success');
    };

    const taruh = (ll, geser = true) => {
        if (!marker) {
            marker = L.marker(ll, { icon: pin('', 'fa-utensils'), draggable: bisaUbah }).addTo(map);
            marker.on('dragend', () => isi(marker.getLatLng()));
        } else marker.setLatLng(ll);
        if (geser) map.panTo(ll);
    };

    const isi = (ll) => {
        lat.value = ll.lat.toFixed(7);
        lng.value = ll.lng.toFixed(7);
        [lat, lng].forEach((i) => i.dispatchEvent(new Event('input', { bubbles: true })));
        ringkas();
    };

    const awal = valid();
    if (awal) {
        taruh(awal, false);
        map.setView(awal, 17);
    }
    ringkas();

    if (bisaUbah) {
        map.on('click', (e) => {
            taruh(e.latlng, false);
            isi(e.latlng);
        });
        // Tempel "lat, lng" dari Google Maps ke kolom latitude.
        lat.addEventListener('input', () => {
            const bagian = lat.value.split(/[,\s]+/).filter(Boolean);
            if (bagian.length === 2 && !Number.isNaN(parseFloat(bagian[1]))) {
                lat.value = parseFloat(bagian[0]).toFixed(7);
                lng.value = parseFloat(bagian[1]).toFixed(7);
            }
        });
        [lat, lng].forEach((i) =>
            i.addEventListener('change', () => {
                const p = valid();
                if (p) {
                    taruh(p);
                    map.setView(p, Math.max(map.getZoom(), 16));
                }
                ringkas();
            }),
        );
    }
    el._map = map;
}

document.querySelectorAll('[data-peta]').forEach((el) => {
    const cfg = JSON.parse(el.dataset.peta);
    if (cfg.mode === 'peta') initPeta(el, cfg);
    else if (cfg.mode === 'mini') initMini(el, cfg);
    else if (cfg.mode === 'picker') initPemilih(el, cfg);
});
