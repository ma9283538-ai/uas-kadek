-- ============================================
-- RAMEN1 MENU SYSTEM - DATA SAMPLE INSERT
-- ============================================
-- Copy & paste ke phpMyAdmin SQL tab untuk menambah sample data

-- ============================================
-- PROMO ITEMS
-- ============================================
INSERT INTO tb_menu (nama_menu, id_kategori, harga, stok, catatan) VALUES
('Ramen Tonkotsu Special', 1, 45000, 10, 'Kuah premium dengan daging babi pilihan'),
('Bento Set Chicken Katsu Grege', 1, 65000, 8, 'Paket hemat dengan nasi dan tempura'),
('Bento Set Chicken Teriyaki Grege', 1, 65000, 8, 'Ayam teriyaki dengan saus spesial'),
('Seafood Dynamite Grege', 1, 55000, 5, 'Seafood pilihan dengan saus dinamite'),
('Gydon Special', 1, 50000, 6, 'Nasi dengan daging sapi empuk');

-- ============================================
-- DRY RAMEN ITEMS
-- ============================================
INSERT INTO tb_menu (nama_menu, id_kategori, harga, stok, catatan) VALUES
('Ramen Miso Tonkotsu', 2, 40000, 15, 'Ramen dengan kuah miso dan daging babi'),
('Ramen Shoyu Classic', 2, 38000, 15, 'Ramen original dengan saus kedelai'),
('Spicy Miso Ramen', 2, 42000, 10, 'Ramen pedas dengan miso flavor'),
('Ramen Tonkotsu Garlic', 2, 40000, 12, 'Ramen dengan aroma bawang putih kuat');

-- ============================================
-- TSUKEMEN ITEMS
-- ============================================
INSERT INTO tb_menu (nama_menu, id_kategori, harga, stok, catatan) VALUES
('Tsukemen Tonkotsu', 3, 45000, 12, 'Ramen dicelup ke kuah tonkotsu panas'),
('Tsukemen Miso', 3, 45000, 12, 'Ramen dicelup ke kuah miso pilihan'),
('Tsukemen Shio', 3, 43000, 10, 'Ramen dicelup dengan kuah garam');

-- ============================================
-- SUSHI ITEMS
-- ============================================
INSERT INTO tb_menu (nama_menu, id_kategori, harga, stok, catatan) VALUES
('Sushi Salmon Roll', 4, 55000, 8, 'Salmon segar dengan nori berkualitas'),
('Sushi Tempura Ebi', 4, 65000, 6, 'Udang tempura dengan mayo spesial'),
('California Roll', 4, 45000, 10, 'Kombinasi udang tempura, alpukat, dan mentimun'),
('Philadelphia Roll', 4, 50000, 8, 'Salmon lembut dengan cream cheese');

-- ============================================
-- APPETIZER ITEMS
-- ============================================
INSERT INTO tb_menu (nama_menu, id_kategori, harga, stok, catatan) VALUES
('Edamame', 5, 15000, 20, 'Kacang kedelai rebus dengan garam'),
('Chicken Karaage', 5, 25000, 15, 'Ayam goreng tepung Jepang yang garing'),
('Gyoza (6pcs)', 5, 20000, 15, 'Pangsit goreng dengan daging'),
('Tempura Shrimp', 5, 30000, 10, 'Udang tempura dengan saus khusus');

-- ============================================
-- MINUMAN ITEMS
-- ============================================
INSERT INTO tb_menu (nama_menu, id_kategori, harga, stok, catatan) VALUES
('Iced Tea', 6, 8000, 50, 'Teh dingin yang menyegarkan'),
('Green Tea Hot', 6, 10000, 40, 'Teh hijau panas premium'),
('Mango Juice', 6, 12000, 30, 'Jus mangga segar tanpa gula'),
('Lychee Juice', 6, 12000, 25, 'Jus buah leci yang eksotis');

-- ============================================
-- OPTIONAL: Update jika sudah ada data sebelumnya
-- Uncomment jika perlu reset dan insert ulang
-- ============================================
-- DELETE FROM tb_menu;
-- ALTER TABLE tb_menu AUTO_INCREMENT = 1;
