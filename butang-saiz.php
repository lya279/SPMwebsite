<!-- Label dan Tombol Ubah Saiz Tulisan -->
<div style="display: flex; align-items: center; flex-wrap: wrap; margin-top: 20px; gap: 10px;">
    <span style="background-color: #ff69b4; color: white; padding: 8px 14px; border-radius: 8px; font-weight: bold; font-size: 16px;">
        Ubah Saiz Tulisan:
    </span>
    <button onclick="ubahSaizTulisan(2)" class="btn-saiz">-</button>
    <button onclick="ubahSaizTulisan(-2)" class="btn-saiz">+</button>
</div>

<!-- CSS untuk butang -->
<style>
    .btn-saiz {
        padding: 8px 14px;
        background: linear-gradient(135deg, #ff69b4, #ff1493);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: bold;
        cursor: pointer;
        transition: background 0.3s ease, transform 0.2s;
    }

    .btn-saiz:hover {
        background: linear-gradient(135deg, #ff85c1, #ff3399);
        transform: scale(1.05);
    }
</style>

<!-- JavaScript untuk ubah saiz tulisan -->
<script>
    function ubahSaizTulisan(change) {
        // Target table dengan class pink-table (sesuai dengan coding Lya)
        const tables = document.querySelectorAll('.pink-table');
        tables.forEach(table => {
            const elements = table.querySelectorAll('td, th');
            elements.forEach(el => {
                const currentSize = parseFloat(window.getComputedStyle(el).fontSize);
                const newSize = currentSize + change;

                // Hadkan saiz minimum dan maksimum
                if (newSize >= 10 && newSize <= 24) {
                    el.style.fontSize = newSize + 'px';
                }
            });
        });
    }
</script>

