<?php
/**
 * mahasiswa.php — Latihan 1: Class dan Object
 * 1. Class Mahasiswa dengan property nim, nama, programStudi
 * 2. Constructor mengisi ketiga property
 * 3. Method tampilkanData() dan ubahProgramStudi()
 * 4. Tiga object dengan data berbeda, dibuktikan saling independen
 */
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim          = $nim;
        $this->nama         = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi, ENT_QUOTES, "UTF-8") . "<br>";
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan 1 - Class Mahasiswa</title>
    <style>body{font-family:Arial,sans-serif;max-width:760px;margin:24px auto;padding:0 16px;line-height:1.5}</style>
</head>
<body>
<h2>Latihan 1 &mdash; Class dan Object (Mahasiswa)</h2>
<?php
$mhs1 = new Mahasiswa("2024001", "Andi Pratama", "Teknik Informatika");
$mhs2 = new Mahasiswa("2024002", "Siti Aminah", "Sistem Informasi");
$mhs3 = new Mahasiswa("2024003", "Budi Santoso", "Teknik Industri");

echo "<h3>Data awal</h3>";
echo "<p>"; $mhs1->tampilkanData(); echo "</p>";
echo "<p>"; $mhs2->tampilkanData(); echo "</p>";
echo "<p>"; $mhs3->tampilkanData(); echo "</p>";

// Hanya mahasiswa pertama yang diubah
$mhs1->ubahProgramStudi("Sistem Informasi");

echo "<h3>Setelah \$mhs1->ubahProgramStudi(\"Sistem Informasi\")</h3>";
echo "<p>"; $mhs1->tampilkanData(); echo "</p>";
echo "<p>"; $mhs2->tampilkanData(); echo "</p>";
echo "<p>"; $mhs3->tampilkanData(); echo "</p>";
?>
<p><em>Hanya object <code>$mhs1</code> yang berubah, sedangkan <code>$mhs2</code> dan <code>$mhs3</code>
tetap. Ini membuktikan setiap object bersifat independen.</em></p>
<p><a href="index.php">&laquo; Kembali ke aplikasi</a></p>
</body>
</html>
