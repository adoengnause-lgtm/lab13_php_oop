document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('daftar-artikel');
    const form = document.getElementById('form-artikel');
    const pesan = document.getElementById('pesan-api');
    const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const endpoint = '/lab10_php_oop/api/artikel.php';

    async function loadArtikel() {
        container.textContent = 'Memuat data...';
        try {
            const response = await fetch(endpoint, { headers: { 'Accept': 'application/json' } });
            const result = await response.json();
            if (!response.ok || !result.success) throw new Error(result.message || `HTTP ${response.status}`);
            container.replaceChildren();
            if (!result.data.length) { container.textContent = 'Belum ada artikel.'; return; }
            result.data.forEach(article => {
                const item = document.createElement('article');
                const title = document.createElement('h3');
                const body = document.createElement('p');
                title.textContent = article.judul;
                body.textContent = article.isi;
                item.append(title, body);
                container.appendChild(item);
            });
        } catch (error) {
            container.textContent = 'Gagal memuat data: ' + error.message;
        }
    }

    if (form) form.addEventListener('submit', async event => {
        event.preventDefault();
        const payload = {
            judul: document.getElementById('judul').value.trim(),
            isi: document.getElementById('isi').value.trim()
        };
        pesan.textContent = 'Mengirim data...';
        try {
            const response = await fetch(endpoint, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': token },
                body: JSON.stringify(payload)
            });
            const result = await response.json();
            if (!response.ok || !result.success) throw new Error(result.message || `HTTP ${response.status}`);
            pesan.textContent = result.message;
            form.reset();
            await loadArtikel();
        } catch (error) { pesan.textContent = 'Gagal: ' + error.message; }
    });
    loadArtikel();
});
