-- Tabel untuk kategori menu
CREATE TABLE IF NOT EXISTS tb_kategori (
    id_kategori INT PRIMARY KEY AUTO_INCREMENT,
    nama_kategori VARCHAR(100) NOT NULL,
    deskripsi TEXT
);

-- Tabel untuk menu items
CREATE TABLE IF NOT EXISTS tb_menu (
    id_menu INT PRIMARY KEY AUTO_INCREMENT,
    nama_menu VARCHAR(100) NOT NULL,
    id_kategori INT NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    gambar VARCHAR(255),
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kategori) REFERENCES tb_kategori(id_kategori)
);

-- Insert kategori default
INSERT INTO tb_kategori (nama_kategori, deskripsi) VALUES
('PROMO', 'Menu promo terbaru'),
('DRY RAMEN', 'Ramen dengan kuah kering'),
('TSUKEMEN', 'Ramen dengan dipping sauce'),
('SUSHI', 'Sushi dan makanan Jepang'),
('APPETIZER', 'Pembuka/makanan ringan'),
('MINUMAN', 'Minuman hangat dan dingin');
