<?php
/*
 * AUTO SETUP DATABASE
 * Run this once to create all tables and categories
 */

include "proses/connect.php";

echo "<pre>";
echo "🔧 SETUP DATABASE MENU SYSTEM\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

// 1. Create kategori table
$sql_kategori = "CREATE TABLE IF NOT EXISTS tb_kategori (
    id_kategori INT PRIMARY KEY AUTO_INCREMENT,
    nama_kategori VARCHAR(100) NOT NULL,
    deskripsi TEXT
)";

if (mysqli_query($conn, $sql_kategori)) {
    echo "✅ Tabel tb_kategori berhasil dibuat\n";
} else {
    echo "❌ Error tb_kategori: " . mysqli_error($conn) . "\n";
}

// 2. Create menu table
$sql_menu = "CREATE TABLE IF NOT EXISTS tb_menu (
    id_menu INT PRIMARY KEY AUTO_INCREMENT,
    nama_menu VARCHAR(100) NOT NULL,
    id_kategori INT NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    gambar VARCHAR(255),
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kategori) REFERENCES tb_kategori(id_kategori)
)";

if (mysqli_query($conn, $sql_menu)) {
    echo "✅ Tabel tb_menu berhasil dibuat\n";
} else {
    echo "❌ Error tb_menu: " . mysqli_error($conn) . "\n";
}

// 3. Check if categories already exist
$check = mysqli_query($conn, "SELECT COUNT(*) as count FROM tb_kategori");
$result = mysqli_fetch_array($check);

if ($result['count'] == 0) {
    // Insert categories
    $sql_insert = "INSERT INTO tb_kategori (nama_kategori, deskripsi) VALUES
        ('PROMO', 'Menu promo terbaru'),
        ('DRY RAMEN', 'Ramen dengan kuah kering'),
        ('TSUKEMEN', 'Ramen dengan dipping sauce'),
        ('SUSHI', 'Sushi dan makanan Jepang'),
        ('APPETIZER', 'Pembuka/makanan ringan'),
        ('MINUMAN', 'Minuman hangat dan dingin')";
    
    if (mysqli_multi_query($conn, $sql_insert)) {
        while (mysqli_next_result($conn)) {
            if (!mysqli_more_results($conn)) break;
        }
        echo "✅ 6 kategori berhasil diinsert\n";
    } else {
        echo "❌ Error insert kategori: " . mysqli_error($conn) . "\n";
    }
} else {
    echo "ℹ️  Kategori sudah ada (" . $result['count'] . " kategori)\n";
}

echo "\n✨ SETUP SELESAI!\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "Akses menu system:\n";
echo "- Admin: http://localhost/ramen1/index.php?x=menu\n";
echo "- Customer: http://localhost/ramen1/index.php?x=menu_customer\n";
echo "</pre>";

// Redirect setelah 3 detik
echo "<script>
setTimeout(function() {
    window.location.href = 'index.php?x=menu';
}, 3000);
</script>";

// Fallback link
echo "<p><a href='index.php?x=menu'>Klik di sini jika tidak auto-redirect</a></p>";
?>
