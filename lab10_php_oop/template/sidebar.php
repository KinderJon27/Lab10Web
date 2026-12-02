<nav class="sidebar">
    <h3>Artikel</h3>
    <a href="<?= $baseUrl ?>artikel/index" class="<?= $module === 'artikel' && $page === 'index' ? 'aktif' : '' ?>">Daftar Artikel</a>
    <a href="<?= $baseUrl ?>artikel/tambah" class="<?= $module === 'artikel' && $page === 'tambah' ? 'aktif' : '' ?>">Tambah Artikel</a>

    <h3>Kategori</h3>
    <a href="<?= $baseUrl ?>kategori/index" class="<?= $module === 'kategori' && $page === 'index' ? 'aktif' : '' ?>">Daftar Kategori</a>
    <a href="<?= $baseUrl ?>kategori/tambah" class="<?= $module === 'kategori' && $page === 'tambah' ? 'aktif' : '' ?>">Tambah Kategori</a>

    <h3>Latihan Praktikum</h3>
    <a href="<?= $baseUrl ?>mobil.php">Class Mobil</a>
    <a href="<?= $baseUrl ?>mahasiswa.php">Latihan 1: Mahasiswa</a>
    <a href="<?= $baseUrl ?>form_input.php">Class Form &amp; Latihan 2</a>
    <a href="<?= $baseUrl ?>test_database.php">Latihan 3: Database</a>
    <a href="<?= $baseUrl ?>form_user.php">Form + Database</a>
    <a href="<?= $baseUrl ?>produk.php">Pengayaan A: Produk</a>
</nav>
