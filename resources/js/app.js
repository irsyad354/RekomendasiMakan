import '@fortawesome/fontawesome-free/css/all.min.css';

const PLACEHOLDER = '/images/placeholder.svg';

// Foto gagal dimuat diganti placeholder tanpa menggeser tata letak (FR-04.4).
document.addEventListener(
    'error',
    (e) => {
        const img = e.target;
        if (img instanceof HTMLImageElement && !img.dataset.gagal) {
            img.dataset.gagal = '1';
            img.src = PLACEHOLDER;
        }
    },
    true,
);

// Toggle elemen sederhana: <button data-toggle="#id">.
document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-toggle]');
    if (!btn) return;
    const target = document.querySelector(btn.dataset.toggle);
    if (!target) return;
    const hidden = target.classList.toggle('hidden');
    btn.setAttribute('aria-expanded', String(!hidden));
});

// Tutup pesan flash.
document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-dismiss]');
    if (btn) btn.closest('[data-flash]')?.remove();
});

// Auto-submit (contoh: urutan hasil).
document.addEventListener('change', (e) => {
    if (e.target.matches('[data-autosubmit]')) e.target.form?.requestSubmit();
});

// Dialog konfirmasi untuk aksi yang tidak bisa dibatalkan (FR-12.4).
const dialog = document.getElementById('dialog-konfirmasi');
let formTertunda = null;
document.addEventListener('submit', (e) => {
    const form = e.target;
    if (!form.dataset.confirm || form.dataset.terkonfirmasi) return;
    if (!dialog) {
        if (!window.confirm(form.dataset.confirm)) e.preventDefault();
        return;
    }
    e.preventDefault();
    formTertunda = form;
    dialog.querySelector('[data-pesan]').textContent = form.dataset.confirm;
    const ok = dialog.querySelector('[data-ok]');
    ok.textContent = form.dataset.confirmLabel || 'Ya, lanjutkan';
    dialog.showModal();
});
dialog?.addEventListener('close', () => {
    if (dialog.returnValue === 'ok' && formTertunda) {
        formTertunda.dataset.terkonfirmasi = '1';
        formTertunda.requestSubmit();
    }
    formTertunda = null;
});

// Jam buka: centang "Tutup" menonaktifkan input jam; salin jam Senin ke semua hari.
function sinkronJam(row) {
    const tutup = row.querySelector('[data-jam-tutup]');
    row.querySelectorAll('input[type="time"]').forEach((i) => {
        i.disabled = tutup.checked;
    });
}
document.querySelectorAll('[data-jam-row]').forEach((row) => {
    sinkronJam(row);
    row.querySelector('[data-jam-tutup]')?.addEventListener('change', () => sinkronJam(row));
});
document.querySelector('[data-salin-jam]')?.addEventListener('click', () => {
    const rows = [...document.querySelectorAll('[data-jam-row]')];
    const [first, ...rest] = rows;
    const [b, t] = first.querySelectorAll('input[type="time"]');
    const tutup = first.querySelector('[data-jam-tutup]').checked;
    rest.forEach((row) => {
        const [rb, rt] = row.querySelectorAll('input[type="time"]');
        rb.value = b.value;
        rt.value = t.value;
        row.querySelector('[data-jam-tutup]').checked = tutup;
        sinkronJam(row);
    });
    first.closest('form')?.dispatchEvent(new Event('input', { bubbles: true }));
});

// Simpan isian form panjang di perangkat agar tidak hilang saat sesi habis.
document.querySelectorAll('form[data-autosave]').forEach((form) => {
    const key = 'jajanyuk:' + form.dataset.autosave;
    const lewati = (el) => !el.name || ['_token', '_method'].includes(el.name) || ['password', 'file', 'submit', 'hidden'].includes(el.type);
    const banner = form.querySelector('[data-autosave-banner]');

    const simpan = () => {
        const data = {};
        [...form.elements].forEach((el) => {
            if (lewati(el)) return;
            data[el.name] = el.type === 'checkbox' ? el.checked : el.value;
        });
        localStorage.setItem(key, JSON.stringify({ t: Date.now(), data }));
    };

    const tersimpan = JSON.parse(localStorage.getItem(key) || 'null');
    if (tersimpan && form.dataset.hasOld !== '1' && Date.now() - tersimpan.t < 7 * 864e5) {
        let berubah = false;
        [...form.elements].forEach((el) => {
            if (lewati(el) || !(el.name in tersimpan.data)) return;
            const v = tersimpan.data[el.name];
            if (el.type === 'checkbox') {
                if (el.checked !== v) berubah = true;
                el.checked = v;
            } else if (el.value !== v) {
                berubah = true;
                el.value = v;
            }
        });
        document.querySelectorAll('[data-jam-row]').forEach(sinkronJam);
        if (berubah && banner) banner.classList.remove('hidden');
    }

    banner?.querySelector('[data-buang]')?.addEventListener('click', () => {
        localStorage.removeItem(key);
        window.location.reload();
    });

    form.addEventListener('input', simpan);
    form.addEventListener('change', simpan);
    form.addEventListener('submit', () => localStorage.removeItem(key));
});

// Unggah foto: pratinjau, progres per file, galat per file (FR-07.3).
document.querySelectorAll('[data-upload]').forEach((box) => {
    box.dataset.js = '1';
    const input = box.querySelector('input[type="file"]');
    const list = box.querySelector('[data-upload-list]');
    const url = box.dataset.upload;
    const token = document.querySelector('meta[name="csrf-token"]').content;
    const maks = 2 * 1024 * 1024;

    input.addEventListener('change', async () => {
        const files = [...input.files];
        if (!files.length) return;
        list.classList.remove('hidden');
        let sukses = 0;

        for (const file of files) {
            const row = document.createElement('li');
            row.className = 'flex items-center gap-3 rounded-xl border border-line bg-white p-2.5';
            const isImg = /^image\/(jpeg|png)$/.test(file.type);
            row.innerHTML = `
                <div class="size-12 shrink-0 overflow-hidden rounded-lg bg-cream-deep">${isImg ? `<img class="img-cover" src="${URL.createObjectURL(file)}" alt="">` : ''}</div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium"></p>
                    <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-cream-deep"><div data-bar class="h-full w-0 rounded-full bg-primary transition-all"></div></div>
                    <p data-status class="mt-1 text-xs text-muted">Menyiapkan…</p>
                </div>`;
            row.querySelector('p').textContent = file.name;
            list.appendChild(row);
            const status = row.querySelector('[data-status]');
            const bar = row.querySelector('[data-bar]');
            const gagal = (pesan) => {
                status.textContent = pesan;
                status.className = 'mt-1 text-xs text-danger';
                bar.classList.replace('bg-primary', 'bg-danger');
                bar.style.width = '100%';
            };

            if (!isImg) {
                gagal('Format harus JPG atau PNG.');
                continue;
            }
            if (file.size > maks) {
                gagal('Ukuran melebihi 2 MB.');
                continue;
            }

            const ok = await new Promise((resolve) => {
                const fd = new FormData();
                fd.append('foto', file);
                fd.append('jenis', box.dataset.jenis);
                const xhr = new XMLHttpRequest();
                xhr.open('POST', url);
                xhr.setRequestHeader('X-CSRF-TOKEN', token);
                xhr.setRequestHeader('Accept', 'application/json');
                xhr.upload.onprogress = (ev) => {
                    if (ev.lengthComputable) {
                        const p = Math.round((ev.loaded / ev.total) * 100);
                        bar.style.width = p + '%';
                        status.textContent = `Mengunggah… ${p}%`;
                    }
                };
                xhr.onload = () => {
                    let res = {};
                    try {
                        res = JSON.parse(xhr.responseText);
                    } catch {}
                    if (xhr.status === 200 && res.disimpan) {
                        status.textContent = 'Berhasil diunggah';
                        status.className = 'mt-1 text-xs text-success';
                        bar.classList.replace('bg-primary', 'bg-success');
                        resolve(true);
                    } else {
                        const pesan = (res.galat && res.galat[0]) || res.message || 'Gagal diunggah. Coba lagi.';
                        gagal(xhr.status === 419 ? 'Sesi habis. Muat ulang halaman lalu coba lagi.' : pesan.replace(file.name + ': ', ''));
                        resolve(false);
                    }
                };
                xhr.onerror = () => {
                    gagal('Koneksi terputus. Periksa internet lalu coba lagi.');
                    resolve(false);
                };
                xhr.send(fd);
            });
            if (ok) sukses++;
        }

        input.value = '';
        if (sukses) {
            const note = document.createElement('li');
            note.className = 'text-xs text-muted';
            note.textContent = 'Memuat ulang galeri…';
            list.appendChild(note);
            setTimeout(() => {
                window.location.hash = 'foto';
                window.location.reload();
            }, 900);
        }
    });
});

// Peta (Leaflet) dimuat hanya di halaman yang memakainya.
if (document.querySelector('[data-peta]')) {
    import('./peta.js');
}
