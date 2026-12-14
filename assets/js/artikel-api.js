
async function loadArtikel() {
    const container = document.getElementById('daftar-artikel');

    if (!container) {
        console.error('Elemen daftar-artikel tidak ditemukan.');
        return;
    }

    container.textContent = 'Memuat data...';

    try {
        const response = await fetch('/lab10_php_oop/api/artikel.php');

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();

        if (!result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }

        container.replaceChildren();

        result.data.forEach((artikel) => {
            const item = document.createElement('article');

            const judul = document.createElement('h3');
            const isi = document.createElement('p');

            judul.textContent = artikel.judul;
            isi.textContent = artikel.isi;

            item.append(judul, isi);
            container.appendChild(item);
        });

        if (result.data.length === 0) {
            container.textContent = 'Belum ada artikel.';
        }

    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error('Error Fetch API:', error);
    }
}

document.addEventListener('DOMContentLoaded', loadArtikel);


// POST: Menambahkan artikel menggunakan Fetch AJAX
const formArtikel = document.getElementById('form-artikel');

if (formArtikel) {
    formArtikel.addEventListener('submit', async function(event) {
        event.preventDefault();

        const pesan = document.getElementById('pesan-artikel');
        const formData = new FormData(formArtikel);

        const dataArtikel = {
            judul: formData.get('judul'),
            kategori: formData.get('kategori'),
            status: formData.get('status'),
            tag: formData.get('tag'),
            isi: formData.get('isi')
        };

        pesan.textContent = 'Menyimpan artikel...';

        try {
            const response = await fetch('/lab10_php_oop/api/artikel.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(dataArtikel)
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Gagal menyimpan artikel');
            }

            pesan.textContent = result.message;

            formArtikel.reset();

            // Memuat ulang daftar artikel tanpa reload halaman
            await loadArtikel();

        } catch (error) {
            pesan.textContent = 'Gagal: ' + error.message;
            console.error('Error POST:', error);
        }
    });
}

