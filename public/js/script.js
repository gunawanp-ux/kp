document.addEventListener('DOMContentLoaded', function () {
    const searchBox = document.getElementById('searchBox');

    if (searchBox) {
        searchBox.addEventListener('keyup', function () {
            const keyword = this.value.toLowerCase();
            const rows = document.querySelectorAll('#pegawaiTable tbody tr');

            rows.forEach(row => {
                const td = row.querySelector('td');
                const nama = td ? td.textContent.toLowerCase() : '';

                if (nama.includes(keyword)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
});
