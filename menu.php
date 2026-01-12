<?php
include "proses/connect.php";

// Ambil semua kategori
$query_kategori = mysqli_query($conn, "SELECT * FROM tb_kategori ORDER BY id_kategori ASC");
$kategori = array();
while ($row = mysqli_fetch_array($query_kategori)) {
    $kategori[] = $row;
}

// Ambil semua menu
$query_menu = mysqli_query($conn, "SELECT m.*, k.nama_kategori FROM tb_menu m 
                                   LEFT JOIN tb_kategori k ON m.id_kategori = k.id_kategori 
                                   ORDER BY m.id_kategori ASC, m.nama_menu ASC");
$menu = array();
while ($row = mysqli_fetch_array($query_menu)) {
    $menu[] = $row;
}

// Fungsi untuk menampilkan pesan
$success = '';
$error = '';
if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}
?>

<div class="col-lg-9 mt-2">
    <div class="card">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0"><i class="bi bi-cup-hot"></i> Manajemen Menu Ramen & Sushi</h5>
        </div>
        <div class="card-body">
            <?php if($success): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Sukses!</strong> <?php echo $success; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="row mb-3">
                <div class="col d-flex justify-content-end">
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#ModalTambahMenu">
                        <i class="bi bi-plus-circle"></i> Tambah Menu
                    </button>
                </div>
            </div>

            <!-- Modal Tambah Menu -->
            <div class="modal fade" id="ModalTambahMenu" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title">Tambah Menu Baru</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="proses/proses_tambah_menu.php" method="POST" enctype="multipart/form-data">
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="nama_menu" class="form-label">Nama Menu <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nama_menu" name="nama_menu" placeholder="Contoh: Ramen Tonkotsu" required>
                                </div>
                                <div class="mb-3">
                                    <label for="id_kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                                    <select class="form-select" id="id_kategori" name="id_kategori" required>
                                        <option value="">Pilih Kategori</option>
                                        <?php foreach($kategori as $kat): ?>
                                            <option value="<?php echo $kat['id_kategori']; ?>"><?php echo $kat['nama_kategori']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="harga" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" id="harga" name="harga" placeholder="0" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="stok" class="form-label">Stok <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" id="stok" name="stok" placeholder="0" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="gambar" class="form-label">Gambar Menu (JPG, PNG, GIF)</label>
                                    <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                                    <small class="text-muted">Maksimal 2MB</small>
                                </div>
                                <div class="mb-3">
                                    <label for="catatan" class="form-label">Catatan Tambahan</label>
                                    <textarea class="form-control" id="catatan" name="catatan" rows="3" placeholder="Contoh: Extra pedas, tanpa kacang, dsb"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-success">Simpan Menu</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal Edit Menu -->
            <div class="modal fade" id="ModalEditMenu" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header bg-warning text-dark">
                            <h5 class="modal-title">Edit Menu</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="proses/proses_edit_menu.php" method="POST" enctype="multipart/form-data">
                            <div class="modal-body">
                                <input type="hidden" id="editId" name="id_menu">
                                <div class="mb-3">
                                    <label for="editNamaMenu" class="form-label">Nama Menu <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="editNamaMenu" name="nama_menu" required>
                                </div>
                                <div class="mb-3">
                                    <label for="editKategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                                    <select class="form-select" id="editKategori" name="id_kategori" required>
                                        <option value="">Pilih Kategori</option>
                                        <?php foreach($kategori as $kat): ?>
                                            <option value="<?php echo $kat['id_kategori']; ?>"><?php echo $kat['nama_kategori']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="editHarga" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" id="editHarga" name="harga" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="editStok" class="form-label">Stok <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" id="editStok" name="stok" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="editGambar" class="form-label">Gambar Menu (JPG, PNG, GIF)</label>
                                    <div id="editGambarPreview" class="mb-2">
                                        <img id="editGambarImg" src="" alt="Preview" style="max-width: 200px; max-height: 200px;">
                                    </div>
                                    <input type="file" class="form-control" id="editGambar" name="gambar" accept="image/*">
                                    <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar</small>
                                </div>
                                <div class="mb-3">
                                    <label for="editCatatan" class="form-label">Catatan Tambahan</label>
                                    <textarea class="form-control" id="editCatatan" name="catatan" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-warning">Update Menu</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal Delete Confirmation -->
            <div class="modal fade" id="ModalDeleteMenu" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title">Konfirmasi Hapus</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>Apakah Anda yakin ingin menghapus menu <strong id="deleteMenuName"></strong>?</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <a href="#" id="deleteMenuLink" class="btn btn-danger">Hapus</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tampilkan Menu per Kategori -->
            <?php foreach($kategori as $kat): ?>
                <?php 
                    $menu_kategori = array_filter($menu, function($m) use ($kat) {
                        return $m['id_kategori'] == $kat['id_kategori'];
                    });
                    
                    if (empty($menu_kategori)) {
                        continue;
                    }
                ?>
                
                <div class="mt-4">
                    <h5 class="bg-light p-2 border-start border-4 border-danger">
                        <i class="bi bi-tag"></i> <?php echo $kat['nama_kategori']; ?>
                    </h5>
                    
                    <div class="row">
                        <?php foreach($menu_kategori as $m): ?>
                            <div class="col-md-6 col-lg-4 mb-3">
                                <div class="card h-100 shadow-sm">
                                    <?php if($m['gambar']): ?>
                                        <img src="assets/images/menu/<?php echo $m['gambar']; ?>" class="card-img-top" alt="<?php echo $m['nama_menu']; ?>" style="height: 200px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                            <i class="bi bi-image" style="font-size: 3rem; color: #ccc;"></i>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="card-body">
                                        <h6 class="card-title"><?php echo $m['nama_menu']; ?></h6>
                                        
                                        <p class="card-text small text-muted">
                                            <?php if($m['catatan']): ?>
                                                <?php echo substr($m['catatan'], 0, 50) . (strlen($m['catatan']) > 50 ? '...' : ''); ?>
                                            <?php endif; ?>
                                        </p>
                                        
                                        <div class="mb-2">
                                            <span class="badge bg-success">Rp <?php echo number_format($m['harga'], 0, ',', '.'); ?></span>
                                            <span class="badge bg-info">Stok: <?php echo $m['stok']; ?></span>
                                        </div>
                                    </div>
                                    
                                    <div class="card-footer bg-white">
                                        <button class="btn btn-sm btn-warning me-1" data-bs-toggle="modal" data-bs-target="#ModalEditMenu" 
                                                onclick="editMenu('<?php echo $m['id_menu']; ?>', '<?php echo addslashes($m['nama_menu']); ?>', '<?php echo $m['id_kategori']; ?>', '<?php echo $m['harga']; ?>', '<?php echo $m['stok']; ?>', '<?php echo addslashes($m['catatan']); ?>', '<?php echo $m['gambar']; ?>')">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </button>
                                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#ModalDeleteMenu"
                                                onclick="deleteMenu('<?php echo $m['id_menu']; ?>', '<?php echo addslashes($m['nama_menu']); ?>')">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if(empty($menu)): ?>
                <div class="alert alert-info mt-3">
                    <i class="bi bi-info-circle"></i> Belum ada menu. <a href="#" data-bs-toggle="modal" data-bs-target="#ModalTambahMenu">Tambah menu sekarang</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function editMenu(id, nama, kategori, harga, stok, catatan, gambar) {
    document.getElementById('editId').value = id;
    document.getElementById('editNamaMenu').value = nama;
    document.getElementById('editKategori').value = kategori;
    document.getElementById('editHarga').value = harga;
    document.getElementById('editStok').value = stok;
    document.getElementById('editCatatan').value = catatan;
    
    if (gambar) {
        document.getElementById('editGambarImg').src = 'assets/images/menu/' + gambar;
        document.getElementById('editGambarPreview').style.display = 'block';
    } else {
        document.getElementById('editGambarPreview').style.display = 'none';
    }
}

function deleteMenu(id, nama) {
    document.getElementById('deleteMenuName').textContent = nama;
    document.getElementById('deleteMenuLink').href = 'proses/proses_delete_menu.php?id=' + id;
}
</script>