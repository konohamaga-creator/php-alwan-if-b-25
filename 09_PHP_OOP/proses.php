<?php
// Mendefinisikan class yang sama agar bisa mengolah objek yang dipilih
class MenuMakanan
{
    public $nama;
    public $kategori;
    public $harga;

    public function __construct($nama, $kategori, $harga)
    {
        $this->nama = $nama;
        $this->kategori = $kategori;
        $this->harga = $harga;
    }

    public function getInfo()
    {
        $hargaFormatted = number_format($this->harga, 0, ',', '.');
        return "{$this->nama} ({$this->kategori}) - Rp {$hargaFormatted}";
    }
}

class Pesanan
{
    public $daftarMakanan = [];

    public function tambahMakanan(MenuMakanan $makanan)
    {
        $this->daftarMakanan[] = $makanan;
    }

    public function hitungTotal()
    {
        $total = 0;
        foreach ($this->daftarMakanan as $item) {
            $total += $item->harga;
        }
        return $total;
    }

    public function tampilkanPesanan()
    {
        if (empty($this->daftarMakanan)) {
            echo "<p>Anda belum memilih makanan apapun.</p>";
            return;
        }

        echo "<ul>";
        foreach ($this->daftarMakanan as $item) {
            echo "<li>" . htmlspecialchars($item->getInfo()) . "</li>";
        }
        echo "</ul>";

        $totalFormatted = number_format($this->hitungTotal(), 0, ',', '.');
        echo "<h3>Total: Rp {$totalFormatted}</h3>";
    }
}

// Daftar menu makanan yang sama persis dengan index.php
$daftarMenu = [
    new MenuMakanan("Nasi Goreng", "Makanan", 15000),
    new MenuMakanan("Mie Ayam", "Makanan", 12000),
    new MenuMakanan("Es Teh", "Minuman", 5000),
    new MenuMakanan("Kopi Hitam", "Minuman", 7000)
];

// Membuat objek pesanan baru
$pesanan = new Pesanan();

// Memasukkan item-item yang dicheck/dipilih oleh user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['menu'])) {
    foreach ($_POST['menu'] as $index) {
        if (isset($daftarMenu[$index])) {
            $pesanan->tambahMakanan($daftarMenu[$index]);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan</title>
</head>
<body>

    <h2>Detail Pesanan</h2>

    <?php 
    // Menampilkan daftar pesanan & totalnya
    $pesanan->tampilkanPesanan(); 
    ?>

    <br>
    <a href="index.php">← Kembali ke Form Pemesanan</a>

</body>
</html>