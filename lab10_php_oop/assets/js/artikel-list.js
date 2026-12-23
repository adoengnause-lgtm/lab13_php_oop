(() => {
    const keywordInput = document.getElementById('keyword-artikel');
    const listContainer = document.getElementById('daftar-artikel');
    const paginationContainer = document.getElementById('pagination-artikel');
    const statusElement = document.getElementById('status-artikel');
    const endpoint = window.ARTIKEL_LIST_CONFIG?.endpoint;

    if (!keywordInput || !listContainer || !paginationContainer || !statusElement || !endpoint) {
        console.error('Elemen atau konfigurasi daftar artikel tidak lengkap.');
        return;
    }

    let currentPage = 1;
    let debounceTimer = null;
    let activeController = null;

    async function loadArticles(page = 1) {
        currentPage = page;
        const params = new URLSearchParams({
            q: keywordInput.value.trim(),
            page: String(currentPage)
        });

        if (activeController) activeController.abort();
        activeController = new AbortController();
        statusElement.textContent = 'Memuat data...';

        try {
            const response = await fetch(`${endpoint}?${params.toString()}`, {
                method: 'GET',
                headers: { 'Accept': 'application/json' },
                signal: activeController.signal
            });
            if (!response.ok) throw new Error(`HTTP ${response.status}`);

            const result = await response.json();
            if (!result.success) throw new Error(result.message || 'Permintaan gagal.');

            renderArticles(result.data);
            renderPagination(result.pagination);
            statusElement.textContent = `${result.pagination.total} artikel ditemukan.`;
            currentPage = result.pagination.current_page;
        } catch (error) {
            if (error.name === 'AbortError') return;
            listContainer.textContent = 'Data gagal dimuat.';
            paginationContainer.replaceChildren();
            statusElement.textContent = 'Terjadi kesalahan saat mengambil data artikel.';
            console.error(error);
        }
    }

    function renderArticles(items) {
        listContainer.replaceChildren();
        if (!Array.isArray(items) || items.length === 0) {
            listContainer.textContent = 'Data artikel tidak ditemukan.';
            return;
        }

        items.forEach((item) => {
            const article = document.createElement('article');
            const title = document.createElement('h3');
            const content = document.createElement('p');
            const date = document.createElement('small');

            // textContent memastikan teks dari database tidak dieksekusi sebagai HTML.
            title.textContent = item.judul ?? '(Tanpa judul)';
            content.textContent = item.isi ?? '';
            date.textContent = item.created_at ? `Dibuat: ${item.created_at}` : '';

            article.append(title, content, date);
            listContainer.append(article);
        });
    }

    function renderPagination(info) {
        paginationContainer.replaceChildren();
        if (!info || info.total_pages <= 1) return;

        const previous = document.createElement('button');
        previous.type = 'button';
        previous.textContent = 'Sebelumnya';
        previous.disabled = info.current_page <= 1;
        previous.addEventListener('click', () => loadArticles(info.current_page - 1));

        const label = document.createElement('span');
        label.textContent = ` Halaman ${info.current_page} dari ${info.total_pages} `;

        const next = document.createElement('button');
        next.type = 'button';
        next.textContent = 'Berikutnya';
        next.disabled = info.current_page >= info.total_pages;
        next.addEventListener('click', () => loadArticles(info.current_page + 1));

        paginationContainer.append(previous, label, next);
    }

    keywordInput.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => loadArticles(1), 350);
    });

    loadArticles(1);
})();
