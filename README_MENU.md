# 🍜 MENU SYSTEM - RAMEN1

Sistem manajemen menu ramen & sushi lengkap dengan admin panel dan customer interface.

---

## ⚡ Quick Start (3 Menit)

### 1. Database Setup
```
1. Buka: http://localhost/ramen1/install_menu.php
2. Klik: "Jalankan Instalasi"
3. Selesai! ✓
```

### 2. Akses Admin Menu
```
http://localhost/ramen1/index.php? x=menu
```

### 3. Akses Customer Menu
```
http://localhost/ramen1/index.php?x=menu_customer
```

---

## 📋 Apa Saja yang Disediakan?

### ✅ Admin Features
- 📝 Tambah menu baru (nama, kategori, harga, stok, gambar, catatan)
- ✏️ Edit menu yang sudah ada
- 🗑️ Hapus menu dengan konfirmasi
- 📸 Upload gambar menu (JPG/PNG/GIF, max 2MB)
- 🏷️ 6 kategori siap pakai (PROMO, DRY RAMEN, TSUKEMEN, SUSHI, APPETIZER, MINUMAN)
- 💰 Kelola harga & stok

### ✅ Customer Features
- 🔍 Filter menu berdasarkan kategori
- 🛒 Lihat daftar menu dengan gambar & harga
- 📦 Pesan menu dengan modal yang user-friendly
- ✍️ Tambahkan catatan khusus untuk pesanan
- ✓ Validasi stok otomatis

### ✅ Keamanan
- 🛡️ Validasi file upload (tipe & ukuran)
- 🔐 Sanitasi input SQL injection
- ✓ Konfirmasi delete untuk keamanan data

---

## 📁 File-file Penting

| File | Fungsi |
|------|--------|
| `menu.php` | Admin panel |
| `menu_customer.php` | Customer interface |
| `install_menu.php` | Database installer |
| `assets/css/menu.css` | Styling |
| `proses/proses_*.php` | Backend logic |

---

## 🎯 Kategori Menu

| Kategori | Deskripsi | Contoh |
|----------|-----------|---------|
| **PROMO** | Menu promosi terbaru | Ramen Special, Bento Set |
| **DRY RAMEN** | Ramen dengan kuah kering | Ramen Miso, Shoyu |
| **TSUKEMEN** | Ramen dengan dipping sauce | Tsukemen Premium |
| **SUSHI** | Sushi & makanan Jepang | Salmon Roll, California |
| **APPETIZER** | Makanan ringan pembuka | Edamame, Gyoza, Karaage |
| **MINUMAN** | Minuman hangat & dingin | Tea, Juice |

---

## 📸 Upload Gambar

- **Format:** JPG, PNG, GIF
- **Ukuran Max:** 2MB
- **Resolusi:** Bebas (akan di-resize otomatis)
- **Folder:** `assets/images/menu/`

---

## 💾 Database Schema

### Tabel: `tb_kategori`
```
id_kategori INT (Primary Key)
nama_kategori VARCHAR(100)
deskripsi TEXT
```

### Tabel: `tb_menu`
```
id_menu INT (Primary Key)
nama_menu VARCHAR(100)
id_kategori INT (Foreign Key)
harga INT
stok INT
gambar VARCHAR(255)
catatan TEXT
created_at TIMESTAMP
```

---

## 🚀 Cara Menggunakan

### ADMIN - Tambah Menu
1. Login → Klik "Menu Management" di sidebar
2. Klik tombol "Tambah Menu"
3. Isi form:
   - Nama Menu (wajib)
   - Kategori (wajib)
   - Harga (wajib)
   - Stok (wajib)
   - Gambar (opsional)
   - Catatan (opsional)
4. Klik "Simpan Menu"

### ADMIN - Edit Menu
1. Cari menu yang ingin diedit
2. Klik button "Edit" (kuning)
3. Ubah data sesuai kebutuhan
4. Klik "Update Menu"

### ADMIN - Hapus Menu
1. Klik button "Hapus" (merah)
2. Konfirmasi di modal
3. Menu & gambar terhapus

### CUSTOMER - Pesan Menu
1. Klik "Pesan Menu" di sidebar
2. Pilih kategori (opsional)
3. Klik "Pesan Sekarang" pada menu
4. Masukkan jumlah
5. Tambahkan catatan (opsional)
6. Klik "Tambah ke Pesanan"

---

## 📱 Responsive Design

- ✓ Desktop (1024px+) - 3 kolom
- ✓ Tablet (768-1023px) - 2 kolom  
- ✓ Mobile (<768px) - 1 kolom

---

## 🎨 Design Features

- Modern card layout dengan shadow effects
- Smooth hover animations
- Color-coded badges (harga, stok, kategori)
- Gradient backgrounds
- Bootstrap icons
- Modal forms dengan validasi
- Alert notifications

---

## 📚 Dokumentasi

| File | Konten |
|------|--------|
| `MENU_QUICKSTART.md` | Setup 3 langkah cepat |
| `DOKUMENTASI_MENU.md` | Dokumentasi lengkap |
| `SETUP_MENU.md` | SQL queries & setup |
| `FILE_SUMMARY.md` | Daftar semua file |
| `sample_data_menu.sql` | Sample data untuk testing |

---

## 🔧 Troubleshooting

### "Folder tidak ditemukan"
→ Folder otomatis dibuat saat upload pertama

### "Tipe file tidak didukung"
→ Gunakan format JPG, PNG, atau GIF

### "Upload gagal"
→ Pastikan folder `assets/images/` ada & writable

### "Menu tidak muncul"
→ Refresh halaman atau cek di phpMyAdmin

---

## 💡 Tips

1. **Upload gambar berkualitas tinggi** untuk tampilan menu yang menarik
2. **Update stok secara berkala** agar akurat
3. **Gunakan catatan untuk info penting** (pedas, alergen, dll)
4. **Nama menu ringkas tapi deskriptif** agar mudah dibaca customer

---

## 📊 Fitur Lengkap Checklist

- ✅ CRUD Menu (Create, Read, Update, Delete)
- ✅ Upload gambar dengan validasi
- ✅ 6 kategori menu
- ✅ Kelola harga & stok
- ✅ Customer interface dengan filter
- ✅ Modal untuk order
- ✅ Responsive design
- ✅ Keamanan data
- ✅ Dokumentasi lengkap
- ✅ Installer tool

---

## 🌐 Akses

| Halaman | URL |
|---------|-----|
| Admin Menu | `?x=menu` |
| Customer Menu | `?x=menu_customer` |
| Installer | `/install_menu.php` |

---

## 📞 Info Lebih Lanjut

Baca dokumentasi lengkap di `DOKUMENTASI_MENU.md`

---

**Siap pakai! Happy serving! 🍜🍣**
