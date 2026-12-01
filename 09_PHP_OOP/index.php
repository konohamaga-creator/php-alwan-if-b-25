<?php           // Class MenuMakanan yang akan digunakan untuk mendaftar menu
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

// Daftar menu makanan yang sudah didefinisikan (digunakan juga di proses.php)
$daftarMenu = [
    new MenuMakanan("Nasi Goreng", "Makanan", 15000),
    new MenuMakanan("Mie Ayam", "Makanan", 12000),
    new MenuMakanan("Es Teh", "Minuman", 5000),
    new MenuMakanan("Kopi Hitam", "Minuman", 7000)
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Makanan Kantin</title>
</head>
<body>

    <h2>Pemesanan Makanan Kantin</h2>

    <!-- Form akan mengirimkan data via POST ke proses.php -->
    <form action="proses.php" method="POST">
        <p>Pilih Menu:</p>
        <?php foreach ($daftarMenu as $index => $menu): ?>
            <div>
                <input type="checkbox" id="menu_<?= $index; ?>" name="menu[]" value="<?= $index; ?>">
                <label for="menu_<?= $index; ?>">
                    <?= htmlspecialchars($menu->nama) . " - Rp " . number_format($menu->harga, 0, ',', '.'); ?>
                </label>
            </div>
        <?php endforeach; ?>
        <br>
        <button type="submit">Pesan Sekarang</button>
    </form>

</body>
</html>