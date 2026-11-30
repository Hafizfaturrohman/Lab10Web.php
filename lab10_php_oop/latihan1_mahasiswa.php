<?php
// Latihan 1 - Class dan Object
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br><br>";
    }

    public function ubahProgramStudi($prodiBaru)
    {
        $this->programStudi = $prodiBaru;
    }
}

$m1 = new Mahasiswa("312210375", "Hafiz Faturrohman", "Teknik Informatika");
$m2 = new Mahasiswa("312121212", "Dinda", "Sistem Informasi");
$m3 = new Mahasiswa("321212121", "Yudha", "Teknik Informatika");

echo "<h3>Data awal</h3>";
$m1->tampilkanData();
$m2->tampilkanData();
$m3->tampilkanData();

// Bukti object independen: hanya $m2 yang diubah
$m2->ubahProgramStudi("Manajemen Informatika");

echo "<h3>Setelah \$m2 mengubah program studi (m1 dan m3 tidak berubah)</h3>";
$m1->tampilkanData();
$m2->tampilkanData();
$m3->tampilkanData();
