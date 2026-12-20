// ===== assets/js/script.js =====

// === KONFIRMASI HAPUS (Bab 3.5) ===
// Catatan: dipanggil dari users/dataUser.php, sehingga 'hapus.php' relatif ke folder users/
function konfirmasiHapus(id) {
    if (confirm('Yakin ingin menghapus data pengguna ini?\n' +
                'Tindakan ini tidak dapat dibatalkan!')) {
        window.location.href = 'hapus.php?id=' + id;
    }
}

// === VALIDASI FORM EDIT (Bab 6.2) ===
function validasiEdit() {
    const nama   = document.getElementById('name').value.trim();
    const email  = document.getElementById('email').value.trim();
    const alamat = document.getElementById('address').value.trim();

    if (nama === '') {
        alert('Nama tidak boleh kosong!');
        document.getElementById('name').focus();
        return false;
    }
    if (!validEmail(email)) {
        alert('Format email tidak valid!');
        document.getElementById('email').focus();
        return false;
    }
    if (alamat.length < 5) {
        alert('Alamat terlalu pendek!');
        document.getElementById('address').focus();
        return false;
    }
    return true;
}

// === VALIDASI FORMAT EMAIL ===
function validEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// === HIGHLIGHT BARIS TABEL SAAT HOVER ===
document.addEventListener('DOMContentLoaded', function () {
    const rows = document.querySelectorAll('table tbody tr');
    rows.forEach(function (row) {
        row.addEventListener('mouseenter', function () { this.style.backgroundColor = '#e8f4fd'; });
        row.addEventListener('mouseleave', function () { this.style.backgroundColor = ''; });
    });
});
