<?php
// Data stok buah (Array Multidimensi)
$stok_buah = [
    ["nama" => "Apel Fuji", "harga" => 35000, "warna" => "red", "stok" => 15],
    ["nama" => "Jeruk Sunkist", "harga" => 28000, "warna" => "orange", "stok" => 0],
    ["nama" => "Anggur Hitam", "harga" => 55000, "warna" => "purple", "stok" => 8],
    ["nama" => "Mangga Arum Manis", "harga" => 25000, "warna" => "green", "stok" => 20],
];

// Fungsi sederhana untuk format Rupiah
function formatRupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Fresh Fruit Store</title>
    <style>
        body { font-family: 'Arial', sans-serif; background: #fdfdfd; padding: 40px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; }
        .fruit-card { 
            border: 2px solid #eee; border-radius: 15px; padding: 20px; text-align: center;
            transition: all 0.3s ease; background: white;
        }
        .fruit-card:hover { border-color: #4CAF50; transform: scale(1.03); }
        .icon { font-size: 50px; margin-bottom: 10px; }
        .price { font-weight: bold; color: #2ecc71; font-size: 1.2em; }
        .out-of-stock { filter: grayscale(1); opacity: 0.6; }
        .badge-sold-out { background: #e74c3c; color: white; padding: 2px 10px; border-radius: 10px; font-size: 0.8em; }
    </style>
</head>
<body>

<h1>🍎 Toko Buah Segar PHP</h1>
<p>Daftar harga hari ini (<?php echo date('d F Y'); ?>):</p>

<div class="grid">
    <?php foreach ($stok_buah as $buah): ?>
        <div class="fruit-card <?php echo $buah['stok'] == 0 ? 'out-of-stock' : ''; ?>">
            <div class="icon">
                <?php 
                // Logika sederhana menentukan icon berdasarkan warna
                if ($buah['warna'] == 'red') echo "🍎";
                elseif ($buah['warna'] == 'orange') echo "🍊";
                elseif ($buah['warna'] == 'purple') echo "🍇";
                else echo "🍏";
                ?>
            </div>
            <h3><?php echo $buah['nama']; ?></h3>
            <p class="price"><?php echo formatRupiah($buah['harga']); ?> /kg</p>
            
            <?php if ($buah['stok'] > 0): ?>
                <small>Tersedia: <?php echo $buah['stok']; ?> unit</small>
            <?php else: ?>
                <span class="badge-sold-out">Habis Terjual</span>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

</body>
</html>