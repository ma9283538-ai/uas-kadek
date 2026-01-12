<?php
include "proses/connect.php";

$sql = "
-- Tabel untuk Order
CREATE TABLE IF NOT EXISTS tb_order (
    id_order INT PRIMARY KEY AUTO_INCREMENT,
    id_customer INT,
    id_user VARCHAR(100),
    tanggal_order DATETIME DEFAULT CURRENT_TIMESTAMP,
    total_harga INT NOT NULL DEFAULT 0,
    status_order VARCHAR(50) DEFAULT 'pending',
    metode_pembayaran VARCHAR(50) DEFAULT 'cash',
    catatan TEXT
);

-- Tabel Detail Order (menu yang dipesan)
CREATE TABLE IF NOT EXISTS tb_order_detail (
    id_detail INT PRIMARY KEY AUTO_INCREMENT,
    id_order INT NOT NULL,
    id_menu INT NOT NULL,
    jumlah INT NOT NULL,
    harga_satuan INT NOT NULL,
    subtotal INT NOT NULL,
    FOREIGN KEY (id_order) REFERENCES tb_order(id_order) ON DELETE CASCADE,
    FOREIGN KEY (id_menu) REFERENCES tb_menu(id_menu) ON DELETE CASCADE
);

-- Tabel Customer (Pelanggan)
CREATE TABLE IF NOT EXISTS tb_customer (
    id_customer INT PRIMARY KEY AUTO_INCREMENT,
    nama_customer VARCHAR(100) NOT NULL,
    no_telepon VARCHAR(15),
    email VARCHAR(100),
    alamat TEXT,
    tanggal_daftar DATETIME DEFAULT CURRENT_TIMESTAMP,
    total_pembelian INT DEFAULT 0,
    poin_loyalitas INT DEFAULT 0
);

-- Tabel Review & Rating
CREATE TABLE IF NOT EXISTS tb_review (
    id_review INT PRIMARY KEY AUTO_INCREMENT,
    id_menu INT NOT NULL,
    id_customer INT,
    rating INT (1-5),
    komentar TEXT,
    tanggal_review DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_menu) REFERENCES tb_menu(id_menu) ON DELETE CASCADE,
    FOREIGN KEY (id_customer) REFERENCES tb_customer(id_customer) ON DELETE SET NULL
);

-- Tabel Promo/Diskon
CREATE TABLE IF NOT EXISTS tb_promo (
    id_promo INT PRIMARY KEY AUTO_INCREMENT,
    nama_promo VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    tipe_promo VARCHAR(50),
    nilai_diskon INT,
    tanggal_mulai DATE,
    tanggal_selesai DATE,
    status_promo VARCHAR(20) DEFAULT 'aktif',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Restock History
CREATE TABLE IF NOT EXISTS tb_restock (
    id_restock INT PRIMARY KEY AUTO_INCREMENT,
    id_menu INT NOT NULL,
    id_user VARCHAR(100),
    jumlah_restock INT NOT NULL,
    stok_sebelum INT NOT NULL,
    stok_sesudah INT NOT NULL,
    tanggal_restock DATETIME DEFAULT CURRENT_TIMESTAMP,
    keterangan TEXT,
    FOREIGN KEY (id_menu) REFERENCES tb_menu(id_menu) ON DELETE CASCADE
);

-- Tabel Pengeluaran/Expense
CREATE TABLE IF NOT EXISTS tb_expense (
    id_expense INT PRIMARY KEY AUTO_INCREMENT,
    kategori_expense VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    jumlah_expense INT NOT NULL,
    tanggal_expense DATE,
    id_user VARCHAR(100),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Payment Methods
CREATE TABLE IF NOT EXISTS tb_payment_method (
    id_payment INT PRIMARY KEY AUTO_INCREMENT,
    nama_payment VARCHAR(50) NOT NULL,
    deskripsi TEXT,
    status_payment VARCHAR(20) DEFAULT 'aktif'
);

-- Tabel Log/Notifikasi
CREATE TABLE IF NOT EXISTS tb_notification (
    id_notif INT PRIMARY KEY AUTO_INCREMENT,
    judul_notif VARCHAR(100) NOT NULL,
    pesan_notif TEXT,
    tipe_notif VARCHAR(50),
    id_user INT,
    is_read TINYINT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES tb_user(id_user) ON DELETE CASCADE
);

-- Insert Payment Methods Default
INSERT INTO tb_payment_method (nama_payment, deskripsi) VALUES
('Cash', 'Pembayaran tunai'),
('Debit Card', 'Pembayaran dengan kartu debit'),
('Credit Card', 'Pembayaran dengan kartu kredit'),
('E-Wallet', 'Pembayaran dengan dompet digital'),
('Transfer Bank', 'Pembayaran via transfer bank');
";

// Execute multiple queries
if (mysqli_multi_query($conn, $sql)) {
    echo "<div class='alert alert-success'>✅ Database tables extended successfully created!</div>";
    echo "<div class='alert alert-info'>
        <h5>Tables Created:</h5>
        <ul>
            <li>tb_order - Menyimpan data pesanan</li>
            <li>tb_order_detail - Detail item dalam pesanan</li>
            <li>tb_customer - Data pelanggan</li>
            <li>tb_review - Rating dan review menu</li>
            <li>tb_promo - Data promosi/diskon</li>
            <li>tb_restock - History pengisian stok</li>
            <li>tb_expense - Data pengeluaran</li>
            <li>tb_payment_method - Metode pembayaran</li>
            <li>tb_notification - Notifikasi sistem</li>
        </ul>
        <a href='index.php?x=home' class='btn btn-primary mt-3'>← Kembali ke Dashboard</a>
    </div>";
} else {
    echo "<div class='alert alert-danger'>❌ Error: " . mysqli_error($conn) . "</div>";
}
?>
