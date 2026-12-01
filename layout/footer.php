            </div><!-- /.container-fluid -->
        </div><!-- /.app-content -->
    </main>
    <!--end::App Main-->
    <!--begin::Footer-->
    <footer class="app-footer">
        <strong>Proyek Basis Data Fase 4 — Kelompok 6 (Paralel P1)</strong>
        <div class="float-end d-none d-sm-inline-block">IEEE Student Branch IPB University</div>
    </footer>
    <!--end::Footer-->
</div><!-- /.app-wrapper -->

<script src="<?= $base ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= $base ?>/assets/adminlte/js/adminlte.min.js"></script>
<script src="<?= $base ?>/assets/sweetalert2/sweetalert2.min.js"></script>
<script>
// Konfirmasi hapus terpusat dengan SweetAlert2 (menggantikan confirm() bawaan browser).
// Dipakai oleh form hapus di semua halaman daftar: onsubmit="return konfirmasiHapus('Nama', this)".
function konfirmasiHapus(namaItem, form) {
    Swal.fire({
        title: 'Hapus data ini?',
        text: 'Data "' + namaItem + '" akan dihapus dan tidak dapat dikembalikan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#0d6efd',
        cancelButtonColor: '#dc3545',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then(function (result) {
        if (result.isConfirmed) {
            form.submit();
        }
    });
    return false;
}
// Toggle tema terang/gelap. AdminLTE 4 memakai data-bs-theme pada <html> dan
// menyimpan pilihan di localStorage key 'lte-theme' — tombol ini memakai
// mekanisme yang sama, jadi pilihan tersimpan dan berlaku di semua halaman.
document.addEventListener('DOMContentLoaded', function () {
    var btn = document.getElementById('theme-toggle');
    if (!btn) return;
    btn.addEventListener('click', function (e) {
        e.preventDefault();
        var html = document.documentElement;
        var current = html.getAttribute('data-bs-theme') || 'light';
        var next = current === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-bs-theme', next);
        html.style.colorScheme = next;
        try { localStorage.setItem('lte-theme', next); } catch (err) {}
    });
});
// Umpan balik sukses/gagal (flash message) via SweetAlert2.
document.addEventListener('DOMContentLoaded', function () {
    if (window.__flash) {
        Swal.fire({
            icon: window.__flash.icon,
            title: window.__flash.icon === 'success' ? 'Berhasil' : 'Gagal',
            text: window.__flash.text,
            confirmButtonColor: '#0d6efd'
        });
    }
});
<?= $extraScript ?? '' ?>
</script>
</body>
</html>
