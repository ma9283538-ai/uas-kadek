## 🚀 MENU SYSTEM - QUICK START

Sistem manajemen menu ramen & sushi telah berhasil diinstal!

### ⚡ 3 Langkah Setup:

#### 1️⃣ **Setup Database** (5 menit)
- Buka phpMyAdmin: `http://localhost/phpmyadmin`
- Pilih database `db_ramen1`
- Tab "SQL" → Copy query dari `SETUP_MENU.md` → Run

#### 2️⃣ **Verifikasi Folder Gambar**
Folder `assets/images/menu/` akan dibuat otomatis saat upload pertama.

#### 3️⃣ **Mulai Gunakan!**
- **Admin Menu:** `http://localhost/ramen1/index.php?x=menu`
- **Customer Menu:** `http://localhost/ramen1/index.php?x=menu_customer`

---

### 📋 File-file Penting:

| File | Tujuan |
|------|--------|
| `menu.php` | Admin panel untuk CRUD menu |
| `menu_customer.php` | Customer view menu |
| `proses/proses_tambah_menu.php` | Add menu |
| `proses/proses_edit_menu.php` | Edit menu |
| `proses/proses_delete_menu.php` | Delete menu |
| `assets/css/menu.css` | Styling menu |
| `DOKUMENTASI_MENU.md` | Dokumentasi lengkap |

---

### ✨ Fitur Utama:

**Admin Panel:**
- ✅ Tambah menu dengan upload gambar
- ✅ Edit menu (nama, harga, stok, gambar, catatan)
- ✅ Hapus menu dengan konfirmasi
- ✅ Organisir per kategori (6 kategori: PROMO, DRY RAMEN, TSUKEMEN, SUSHI, APPETIZER, MINUMAN)
- ✅ Validasi file gambar (JPG/PNG/GIF, max 2MB)

**Customer Panel:**
- ✅ Filter menu berdasarkan kategori
- ✅ Lihat harga & stok setiap menu
- ✅ Modal pemesanan dengan catatan khusus
- ✅ Validasi stok saat order
- ✅ Design modern dengan hover effects

---

### 🎨 Kategori Menu yang Tersedia:

1. **PROMO** - Menu promo terbaru
2. **DRY RAMEN** - Ramen dengan kuah kering
3. **TSUKEMEN** - Ramen dengan dipping sauce
4. **SUSHI** - Sushi dan makanan Jepang
5. **APPETIZER** - Pembuka/makanan ringan
6. **MINUMAN** - Minuman hangat dan dingin

---

### 🔐 Keamanan:

- ✅ Validasi tipe file gambar (hanya gambar)
- ✅ Validasi ukuran file (max 2MB)
- ✅ Sanitasi input dengan mysqli_real_escape_string
- ✅ Konfirmasi delete untuk mencegah aksi tak sengaja
- ✅ Validasi stok sebelum order

---

### 📸 Preview Gambar:

Saat edit menu, preview gambar lama ditampilkan sebelum upload yang baru.

---

### 💡 Tips:

- Gunakan gambar berkualitas tinggi untuk tampilan menu yang menarik
- Nama menu ringkas tapi deskriptif
- Gunakan catatan untuk info penting (pedas, alergen, dll)
- Update stok secara berkala

---

### ❓ Ada Pertanyaan?

Baca **DOKUMENTASI_MENU.md** untuk panduan lengkap dan troubleshooting.

---

**Selamat menggunakan Menu System! 🍜🍣**
