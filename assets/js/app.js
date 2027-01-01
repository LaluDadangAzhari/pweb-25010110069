var flash = document.getElementById('flash').dataset;

// DataTables: hanya di halaman yang punya tabel #tabel-data
if (document.querySelector('#tabel-data')) {
    new DataTable('#tabel-data', {
        language: { url: flash.assets + 'js/dataTables.id.json' },
        columnDefs: [{ targets: 'tanpa-urut', orderable: false }]
    });
}

// Notifikasi sukses setelah tambah/ubah/hapus
if (flash.success) {
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: flash.success,
        timer: 2000,
        showConfirmButton: false
    });
}

// Notifikasi error, misalnya kategori yang masih dipakai produk
if (flash.error) {
    Swal.fire({
        icon: 'error',
        title: 'Gagal',
        text: flash.error
    });
}

// Konfirmasi hapus. Dipasang di document supaya tetap jalan di halaman 2, 3, dst. DataTables
document.addEventListener('submit', function (e) {
    var form = e.target.closest('.form-hapus');
    if (!form) return;

    e.preventDefault();
    Swal.fire({
        icon: 'warning',
        title: 'Hapus data ini?',
        text: 'Data yang sudah dihapus tidak bisa dikembalikan.',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#dc3545'
    }).then(function (hasil) {
        if (hasil.isConfirmed) {
            form.submit();
        }
    });
});

// Validasi di browser (klien) untuk form kategori, tampilan error ala Bootstrap
$('#form-kategori').validate({
    errorElement: 'div',
    errorClass: 'invalid-feedback',
    highlight: function (el) { $(el).addClass('is-invalid'); },
    unhighlight: function (el) { $(el).removeClass('is-invalid'); },
    errorPlacement: function (error, el) { error.insertAfter(el); }
});