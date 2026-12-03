import { driver } from 'driver.js';
import 'driver.js/dist/driver.css';

/*
 * Tombol "Tunjukkan tombolnya" di Asisten membuka halaman dengan ?tunjuk=<data-tour>.
 * Di halaman itu elemen yang dimaksud disorot satu kali, lalu ?tunjuk dihapus dari
 * alamat supaya muat ulang tidak menyorot lagi. Hanya nama data-tour yang dikenal,
 * dan teks sorotan dibuat dari tabel ini, bukan dari alamat.
 */
const MESSAGES = {
    'add-button': 'Klik tombol ini, isi formulirnya, lalu klik Simpan.',
    'evidence-upload-button': 'Klik Unggah, pilih modul dan level yang diklaim, lalu pilih PDF-nya.',
    'integration-map': 'Klik Alur Data untuk melihat data modul ini dikirim ke mana dan datang dari mana.',
    'tab-tanya': 'Klik tab ini, lalu tulis pertanyaan tentang isi dokumen.',
    'tiles-grid': 'Klik salah satu kotak untuk membuka modulnya.',
};

function escapeHtml(text) {
    return text.replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]);
}

function visibleTarget(key) {
    return [...document.querySelectorAll(`[data-tour="${key}"]`)].find((el) => el.offsetParent !== null) ?? null;
}

/*
 * Asisten bisa menyiapkan isian formulir: ?create=…&isi[title]=…&isi[asset_id]=7.
 * Setelah formulirnya terbuka, kolom wire:model yang namanya cocok diisi seperti
 * diketik pengguna (event input/change), lalu formulir disorot dengan pesan
 * "periksa lalu simpan". Tidak ada yang tersimpan sebelum pengguna klik Simpan.
 */
export function prefillFromUrl() {
    const params = new URLSearchParams(window.location.search);
    const fields = [...params.keys()]
        .map((k) => k.match(/^isi\[([a-zA-Z_]{2,40})\]$/))
        .filter(Boolean)
        .map((m) => [m[1], params.get(m[0])]);
    if (fields.length === 0) {
        return;
    }
    [...params.keys()].filter((k) => k.startsWith('isi[')).forEach((k) => params.delete(k));
    params.delete('create');
    const rest = params.toString();
    window.history.replaceState(window.history.state, '', window.location.pathname + (rest ? `?${rest}` : '') + window.location.hash);

    const field = (name) => [...document.querySelectorAll(`[wire\\:model="${name}"], [wire\\:model\\.live="${name}"], [wire\\:model\\.blur="${name}"]`)]
        .find((el) => el.offsetParent !== null);
    let tries = 0;
    const attempt = () => {
        if (!field(fields[0][0])) {
            if (++tries < 40) setTimeout(attempt, 150);
            return;
        }
        for (const [name, value] of fields) {
            const el = field(name);
            if (!el || value === null) continue;
            if (el.tagName === 'SELECT' && ![...el.options].some((o) => o.value === value)) continue;
            el.value = value;
            el.dispatchEvent(new Event('input', { bubbles: true }));
            el.dispatchEvent(new Event('change', { bubbles: true }));
        }
        const form = visibleTarget('form-body') || field(fields[0][0]).closest('form');
        if (!form) return;
        const spot = driver({ allowClose: true, overlayOpacity: 0.35, stagePadding: 4, showButtons: ['close'] });
        spot.highlight({
            element: form,
            popover: {
                title: 'Sudah diisi Asisten',
                description: 'Periksa dan lengkapi isiannya, lalu klik Simpan.',
                side: 'left',
                align: 'start',
            },
        });
        form.addEventListener('input', () => spot.destroy(), { once: true });
        form.addEventListener('click', () => spot.destroy(), { once: true });
    };
    setTimeout(attempt, 300);
}

export function pointFromUrl() {
    const params = new URLSearchParams(window.location.search);
    const key = params.get('tunjuk');
    if (!key || !Object.prototype.hasOwnProperty.call(MESSAGES, key)) {
        return;
    }
    params.delete('tunjuk');
    const rest = params.toString();
    window.history.replaceState(window.history.state, '', window.location.pathname + (rest ? `?${rest}` : '') + window.location.hash);

    let tries = 0;
    const attempt = () => {
        // Tab dan label tombol diatur Alpine setelah halaman dimuat; tunggu sebentar.
        const el = visibleTarget(key);
        if (!el) {
            if (++tries < 30) setTimeout(attempt, 150);
            return;
        }
        el.scrollIntoView({ block: 'center' });
        const label = (el.innerText || '').trim().replace(/\s+/g, ' ').slice(0, 40);
        const spot = driver({
            allowClose: true,
            overlayOpacity: 0.45,
            stagePadding: 6,
            stageRadius: 999,
            showButtons: ['close'],
        });
        spot.highlight({
            element: el,
            popover: {
                title: label ? `Klik "${escapeHtml(label)}"` : 'Di sini',
                description: escapeHtml(MESSAGES[key]),
                side: 'bottom',
                align: 'end',
            },
        });
        // Tombol yang disorot tetap bisa diklik; sorotan ditutup saat itu.
        el.addEventListener('click', () => spot.destroy(), { once: true });
    };
    setTimeout(attempt, 250);
}
