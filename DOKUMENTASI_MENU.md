# 📋 Dokumentasi Menu System - Ramen1

## 📖 Daftar Isi
1. [Persiapan Database](#persiapan-database)
2. [Struktur File](#struktur-file)
3. [Fitur Admin](#fitur-admin)
4. [Fitur Customer](#fitur-customer)
5. [Panduan Penggunaan](#panduan-penggunaan)
6. [Troubleshooting](#troubleshooting)

---

## 🗄️ Persiapan Database

### Step 1: Buka phpMyAdmin
1. Buka browser dan akses `http://localhost/phpmyadmin`
2. Login dengan username & password Anda

### Step 2: Pilih Database
1. Klik pada database `db_ramen1` di sidebar
2. Klik tab "SQL"

### Step 3: Jalankan Query
Salin dan tempel query berikut, kemudian klik "Go":

```sql
-- Tabel untuk kategori menu
CREATE TABLE IF NOT EXISTS tb_kategori (
    id_kategori INT PRIMARY KEY AUTO_INCREMENT,
    nama_kategori VARCHAR(100) NOT NULL,
    deskripsi TEXT
) ENGINE=InnoDB;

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
) ENGINE=InnoDB;

-- Insert kategori default
INSERT INTO tb_kategori (nama_kategori, deskripsi) VALUES
('PROMO', 'Menu promo terbaru'),
('DRY RAMEN', 'Ramen dengan kuah kering'),
('TSUKEMEN', 'Ramen dengan dipping sauce'),
('SUSHI', 'Sushi dan makanan Jepang'),
('APPETIZER', 'Pembuka/makanan ringan'),
('MINUMAN', 'Minuman hangat dan dingin');
```

✅ Selesai! Database siap digunakan.

---

## 📁 Struktur File

### File-file Baru:
```
ramen1/
├── menu.php                          # Halaman admin untuk CRUD menu
├── menu_customer.php                 # Halaman customer untuk melihat menu
├── assets/
│   ├── css/
│   │   └── menu.css                 # CSS styling menu
│   └── images/
│       └── menu/                     # Folder gambar menu (auto-created)
├── proses/
│   ├── proses_tambah_menu.php        # Tambah menu
│   ├── proses_edit_menu.php          # Edit menu
│   ├── proses_delete_menu.php        # Hapus menu
│   └── proses_order.php              # Proses order menu
└── DOKUMENTASI_MENU.md               # File ini
```

---

## 🎯 Fitur Admin

### Halaman Menu Admin (`?x=menu`)

#### 1. **Tampilan Daftar Menu**
- Menu ditampilkan per kategori
- Setiap menu dalam bentuk card dengan gambar
- Menampilkan harga, stok, dan catatan

#### 2. **Tambah Menu**
Klik button "Tambah Menu" untuk membuka modal:

**Form Input:**
- **Nama Menu** * (required)
  - Contoh: "Ramen Tonkotsu", "Sushi Salmon Roll"
- **Kategori** * (required)
  - PROMO, DRY RAMEN, TSUKEMEN, SUSHI, APPETIZER, MINUMAN
- **Harga** * (required)
  - Masukkan dalam Rupiah tanpa titik/koma
  - Contoh: 45000
- **Stok** * (required)
  - Jumlah item yang tersedia
- **Gambar**
  - Format: JPG, PNG, GIF
  - Ukuran maksimal: 2MB
  - Otomatis resize untuk tampilan optimal
- **Catatan Tambahan** (optional)
  - Contoh: "Extra pedas", "Tanpa kacang", dll

#### 3. **Edit Menu**
1. Klik button "Edit" pada card menu
2. Modal edit akan terbuka dengan data yang sudah terisi
3. Ubah field yang diperlukan
4. Upload gambar baru jika ingin mengubah (optional)
5. Klik "Update Menu"

#### 4. **Hapus Menu**
1. Klik button "Hapus" pada card menu
2. Konfirmasi penghapusan
3. Menu dan gambar akan otomatis dihapus

---

## 👥 Fitur Customer

### Halaman Menu Customer (`?x=menu_customer`)

#### 1. **Filter Kategori**
- Tombol kategori di bagian atas
- Klik kategori untuk melihat menu spesifik
- Tombol aktif akan highlight dengan warna biru

#### 2. **Tampilan Menu**
Setiap menu ditampilkan dalam card yang berisi:
- **Gambar Menu** - Ukuran 200x200px dengan hover effect
- **Nama Menu** - Judul menu (max 2 baris)
- **Kategori Badge** - Menunjukkan kategori menu
- **Harga** - Warna hijau untuk emphasis
- **Stok** - Menampilkan jumlah tersedia
- **Status Badge** - "In Stock" atau "Out of Stock"
- **Tombol Aksi** - "Pesan Sekarang" atau "Tidak Tersedia"

#### 3. **Modal Pemesanan**
Saat klik "Pesan Sekarang":
- Menu name dan harga ditampilkan
- Inputan jumlah dengan max = stok tersedia
- Textarea untuk catatan khusus (optional)
- Button submit untuk tambah ke pesanan

---

## 📚 Panduan Penggunaan

### Untuk Admin:

#### Menambah Menu Pertama Kali:
1. Login sebagai Admin
2. Klik "Menu" di sidebar
3. Klik tombol "Tambah Menu"
4. Isi semua field yang required (*)
5. Upload gambar menu (opsional tapi recommended)
6. Klik "Simpan Menu"

#### Edit Data Menu:
1. Cari menu yang ingin diedit
2. Klik tombol "Edit" (warna kuning)
3. Ubah data sesuai kebutuhan
4. Jika ingin ganti gambar, upload gambar baru
5. Klik "Update Menu"

#### Menghapus Menu:
1. Klik tombol "Hapus" (warna merah)
2. Konfirmasi di modal
3. Menu akan langsung dihapus bersama gambarnya

### Untuk Customer:

#### Melihat Menu:
1. Login atau buka halaman menu customer
2. Klik kategori yang ingin dilihat
3. Lihat semua menu di kategori tersebut

#### Memesan Menu:
1. Cari menu yang diinginkan
2. Klik "Pesan Sekarang" (jika stok tersedia)
3. Masukkan jumlah yang diinginkan
4. (Opsional) Tambahkan catatan khusus (misal: extra pedas)
5. Klik "Tambah ke Pesanan"

---

## 📝 Contoh Data Menu

### PROMO (5 item)
| No | Nama Menu | Harga | Stok |
|---|---|---|---|
| 1 | Ramen Tonkotsu Special | 45.000 | 10 |
| 2 | Bento Set Chicken Katsu | 65.000 | 8 |
| 3 | Bento Set Chicken Teriyaki | 65.000 | 8 |
| 4 | Seafood Dynamite | 55.000 | 5 |
| 5 | Gydon Special | 50.000 | 6 |

### DRY RAMEN (4 item)
| No | Nama Menu | Harga | Stok |
|---|---|---|---|
| 1 | Ramen Miso Tonkotsu | 40.000 | 15 |
| 2 | Ramen Shoyu Classic | 38.000 | 15 |
| 3 | Spicy Miso Ramen | 42.000 | 10 |
| 4 | Ramen Tonkotsu Garlic | 40.000 | 12 |

### TSUKEMEN (3 item)
| No | Nama Menu | Harga | Stok |
|---|---|---|---|
| 1 | Tsukemen Tonkotsu | 45.000 | 12 |
| 2 | Tsukemen Miso | 45.000 | 12 |
| 3 | Tsukemen Shio | 43.000 | 10 |

### SUSHI (4 item)
| No | Nama Menu | Harga | Stok |
|---|---|---|---|
| 1 | Sushi Salmon Roll | 55.000 | 8 |
| 2 | Sushi Tempura Ebi | 65.000 | 6 |
| 3 | California Roll | 45.000 | 10 |
| 4 | Philadelphia Roll | 50.000 | 8 |

### APPETIZER (4 item)
| No | Nama Menu | Harga | Stok |
|---|---|---|---|
| 1 | Edamame | 15.000 | 20 |
| 2 | Chicken Karaage | 25.000 | 15 |
| 3 | Gyoza (6pcs) | 20.000 | 15 |
| 4 | Tempura Shrimp | 30.000 | 10 |

### MINUMAN (4 item)
| No | Nama Menu | Harga | Stok |
|---|---|---|---|
| 1 | Iced Tea | 8.000 | 50 |
| 2 | Green Tea Hot | 10.000 | 40 |
| 3 | Mango Juice | 12.000 | 30 |
| 4 | Lychee Juice | 12.000 | 25 |

---

## 🔧 Troubleshooting

### ❌ Error: "Folder tidak ditemukan"
**Solusi:** Folder `assets/images/menu/` akan dibuat otomatis saat upload gambar pertama kali.

### ❌ Error: "Tipe file tidak didukung"
**Solusi:** Pastikan gambar dalam format JPG, PNG, atau GIF. Ukuran maksimal 2MB.

### ❌ Error: "Gagal upload gambar"
**Solusi:** 
1. Pastikan folder `assets/images/` sudah ada dan writable (permission 755)
2. Coba jalankan: `chmod -R 755 assets/images/`

### ❌ Menu tidak muncul di customer
**Solusi:**
1. Pastikan menu sudah ditambahkan di admin panel
2. Refresh halaman browser
3. Cek database dengan query: `SELECT * FROM tb_menu;`

### ❌ Gambar tidak tampil
**Solusi:**
1. Pastikan file gambar ada di folder `assets/images/menu/`
2. Nama file harus eksak (case-sensitive di Linux)
3. Coba upload ulang dengan nama yang berbeda

### ❌ "Stok tidak mencukupi" saat order
**Solusi:** Stok di sistem kurang dari jumlah yang dipesan. Hubungi admin untuk menambah stok.

---

## 📞 Support

Untuk pertanyaan atau masalah, hubungi admin melalui:
- WhatsApp: [nomor admin]
- Email: [email admin]

---

**Last Updated:** Desember 2025
**Version:** 1.0
**Status:** Active ✅
