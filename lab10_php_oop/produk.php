<?php
/**
 * produk.php — Latihan Pengayaan A: Pengembangan class
 * Class Produk dengan property kode, nama, harga, stok (private),
 * constructor, ubahHarga(), tambahStok(), dan tampilkanInfo().
 * Perubahan data hanya lewat method, sehingga bisa divalidasi.
 */
class Produk
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct($kode, $nama, $harga, $stok = 0)
    {
        if ($harga < 0 || $stok < 0) {
            throw new InvalidArgumentException("Harga dan stok tidak boleh negatif.");
        }
        $this->kode  = $kode;
        $this->nama  = $nama;
        $this->harga = $harga;
        $this->stok  = $stok;
    }

    public function ubahHarga($hargaBaru)
    {
        if ($hargaBaru < 0) {
            throw new InvalidArgumentException("Harga tidak boleh negatif.");
        }
        $this->harga = $hargaBaru;
    }

    public function tambahStok($jumlah)
    {
        if ($jumlah <= 0) {
            throw new InvalidArgumentException("Jumlah tambahan stok harus lebih dari 0.");
        }
        $this->stok += $jumlah;
    }

    public function tampilkanInfo()
    {
        echo "Kode: " . htmlspecialchars($this->kode, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ",", ".") . "<br>";
        echo "Stok: " . (int) $this->stok . "<br>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengayaan A - Class Produk</title>
    <style>body{font-family:Arial,sans-serif;max-width:760px;margin:24px auto;padding:0 16px;line-height:1.5}</style>
</head>
<body>
<h2>Pengayaan A &mdash; Class Produk</h2>
<?php
$produk = new Produk("P001", "Keyboard Mekanik", 450000, 10);

echo "<h3>Data awal</h3><p>";
$produk->tampilkanInfo();
echo "</p>";

$produk->ubahHarga(425000);
$produk->tambahStok(5);

echo "<h3>Setelah ubahHarga(425000) dan tambahStok(5)</h3><p>";
$produk->tampilkanInfo();
echo "</p>";

echo "<h3>Uji validasi (visibility private + method)</h3>";
try {
    $produk->tambahStok(-3);
} catch (InvalidArgumentException $ex) {
    echo "<p>Ditolak: " . htmlspecialchars($ex->getMessage(), ENT_QUOTES, "UTF-8") . "</p>";
}
// Baris berikut akan menyebabkan error karena property bersifat private:
// echo $produk->harga;
?>
<p><a href="index.php">&laquo; Kembali ke aplikasi</a></p>
</body>
</html>
