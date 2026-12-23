
document.addEventListener('DOMContentLoaded', function () {
    const artikelList = document.getElementById('artikel-list');
    const artikelStatus = document.getElementById('artikel-status');
    const formArtikel = document.getElementById('form-artikel');

    if (!artikelList || !artikelStatus || !formArtikel) {
        return;
    }

    const apiUrl = '/lab10_php_oop/api/artikel.php';

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    ).content;

    // Mengambil daftar artikel (GET)
    async function loadArtikel() {
        artikelStatus.textContent = 'Memuat artikel...';

        try {
            const response = await fetch(apiUrl);
            const result = await response.json();

            if (!response.ok || !result.status) {
                throw new Error(result.message || 'Gagal mengambil artikel.');
            }

            artikelList.replaceChildren();

            if (result.data.length === 0) {
                artikelStatus.textContent = 'Belum ada artikel.';
                return;
            }

            artikelStatus.textContent = '';

            result.data.forEach(function (artikel) {
                const card = document.createElement('div');
                const judul = document.createElement('h3');
                const isi = document.createElement('p');

                judul.textContent = artikel.judul;
                isi.textContent = artikel.isi;

                card.appendChild(judul);
                card.appendChild(isi);
                artikelList.appendChild(card);
            });

        } catch (error) {
            artikelStatus.textContent = error.message;
        }
    }

    // Menambahkan artikel (POST)
    formArtikel.addEventListener('submit', async function (event) {
        event.preventDefault();

        const judul = document.getElementById('judul').value.trim();
        const isi = document.getElementById('isi').value.trim();

        if (!judul || !isi) {
            artikelStatus.textContent = 'Judul dan isi wajib diisi.';
            return;
        }

        artikelStatus.textContent = 'Menyimpan artikel...';

        try {
            const response = await fetch(apiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': csrfToken
                },
                body: JSON.stringify({
                    judul: judul,
                    isi: isi
                })
            });

            const result = await response.json();

            if (!response.ok || !result.status) {
                throw new Error(result.message || 'Gagal menyimpan artikel.');
            }

            artikelStatus.textContent = 'Artikel berhasil ditambahkan!';
            formArtikel.reset();

            await loadArtikel();

        } catch (error) {
            artikelStatus.textContent = error.message;
        }
    });

    loadArtikel();
});