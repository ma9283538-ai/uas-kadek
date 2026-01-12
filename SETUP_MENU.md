# Setup Menu System untuk Ramen1

## 1. Jalankan SQL Query untuk membuat tabel

Buka phpMyAdmin dan jalankan query di bawah pada database `db_ramen1`:

```sql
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
```

## 2. File-file yang telah dibuat:

### Admin Panel (untuk mengelola menu):
- **menu.php** - Halaman admin untuk CRUD menu (Tambah, Edit, Hapus)
  - Menampilkan menu per kategori dalam bentuk card
  - Form untuk menambah menu dengan upload gambar
  - Edit dan hapus menu dengan konfirmasi

### Customer Panel (untuk melihat dan memesan):
- **menu_customer.php** - Halaman customer untuk melihat menu
  - Tampilan kategori menu yang dapat dipilih
  - Tampilan menu dalam grid card yang menarik
  - Modal untuk pemesanan menu

### Process Files:
- **proses/proses_tambah_menu.php** - Menambah menu baru
- **proses/proses_edit_menu.php** - Edit menu yang sudah ada
- **proses/proses_delete_menu.php** - Hapus menu
- **proses/proses_order.php** - Proses pemesanan menu

## 3. Folder untuk menyimpan gambar:

Folder `assets/images/menu/` akan dibuat otomatis saat upload gambar pertama kali.

## 4. Fitur yang tersedia:

### Admin Features:
✅ Tambah menu dengan:
   - Nama menu
   - Kategori (PROMO, DRY RAMEN, TSUKEMEN, SUSHI, APPETIZER, MINUMAN)
   - Harga
   - Stok
   - Upload gambar (JPG, PNG, GIF max 2MB)
   - Catatan tambahan

✅ Edit menu yang sudah ada
✅ Hapus menu dengan konfirmasi
✅ Tampilan per kategori yang rapi
✅ Preview gambar saat edit

### Customer Features:
✅ Filter menu berdasarkan kategori
✅ Melihat harga dan stok
✅ Tombol pemesanan
✅ Modal order dengan opsi catatan khusus
✅ Validasi stok sebelum order

## 5. Navigasi Menu:

- Admin: http://localhost/ramen1/index.php?x=menu
- Customer: http://localhost/ramen1/index.php?x=menu_customer

## 6. Template Data Menu untuk Testing:

Berikut contoh data menu yang bisa Anda masukkan:

### PROMO
- Ramen Tonkotsu Special (Rp 45.000, Stok: 10)
- Bento Set Chicken Katsu Grege (Rp 65.000, Stok: 8)
- Bento Set Chicken Teriyaki Grege (Rp 65.000, Stok: 8)
- Seafood Dynamite Grege (Rp 55.000, Stok: 5)

### DRY RAMEN
- Ramen Miso Tonkotsu (Rp 40.000, Stok: 15)
- Ramen Shoyu Classic (Rp 38.000, Stok: 15)
- Spicy Miso Ramen (Rp 42.000, Stok: 10)

### TSUKEMEN
- Tsukemen Tonkotsu (Rp 45.000, Stok: 12)
- Tsukemen Miso (Rp 45.000, Stok: 12)

### SUSHI
- Sushi Salmon Roll (Rp 55.000, Stok: 8)
- Sushi Tempura Ebi (Rp 65.000, Stok: 6)
- California Roll (Rp 45.000, Stok: 10)

### APPETIZER
- Edamame (Rp 15.000, Stok: 20)
- Chicken Karaage (Rp 25.000, Stok: 15)
- Gyoza (Rp 20.000, Stok: 15)

### MINUMAN
- Iced Tea (Rp 8.000, Stok: 50)
- Green Tea Hot (Rp 10.000, Stok: 40)
- Mango Juice (Rp 12.000, Stok: 30)

---

## Support untuk sidebar navigation:

Pastikan sidebar.php memiliki link ke menu:
- Admin: `<a href="?x=menu">Menu</a>`
- Customer: `<a href="?x=menu_customer">Menu Pemesanan</a>`
