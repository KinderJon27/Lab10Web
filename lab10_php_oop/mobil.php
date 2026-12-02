<?php
/**
 * mobil.php — Praktik class Mobil (bagian 2.2 modul)
 * Menunjukkan class, object, constructor, property private, dan method.
 */
class Mobil
{
    private $warna;
    private $merk;
    private $harga;

    public function __construct($warna = "Biru", $merk = "BMW", $harga = 10000000)
    {
        $this->warna = $warna;
        $this->merk  = $merk;
        $this->harga = $harga;
    }

    public function gantiWarna($warnaBaru)
    {
        $this->warna = $warnaBaru;
    }

    public function tampilkanInfo()
    {
        echo "Merk: " . htmlspecialchars($this->merk) . "<br>";
        echo "Warna: " . htmlspecialchars($this->warna) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ",", ".");
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Class Mobil</title>
    <style>body{font-family:Arial,sans-serif;max-width:760px;margin:24px auto;padding:0 16px;line-height:1.5}</style>
</head>
<body>
<h2>Praktik Class Mobil</h2>
<?php
$mobilA = new Mobil();                                   // memakai nilai default
$mobilB = new Mobil("Hijau", "Toyota", 250000000);       // memakai nilai sendiri

echo "<h3>Mobil pertama</h3>";
$mobilA->tampilkanInfo();

$mobilA->gantiWarna("Merah");
echo "<h3>Mobil pertama setelah ganti warna</h3>";
$mobilA->tampilkanInfo();

echo "<h3>Mobil kedua</h3>";
$mobilB->tampilkanInfo();
?>
<p><em>$mobilA dan $mobilB adalah dua object berbeda. Perubahan property pada satu object
tidak otomatis mengubah object lainnya.</em></p>
<p><a href="index.php">&laquo; Kembali ke aplikasi</a></p>
</body>
</html>
