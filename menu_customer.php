<?php
include "proses/connect.php";

// Ambil semua kategori
$query_kategori = mysqli_query($conn, "SELECT * FROM tb_kategori ORDER BY id_kategori ASC");

// Ambil kategori yang sedang dipilih
$kategori_aktif = isset($_GET['kategori']) ? $_GET['kategori'] : '';
?>

<div class="col-lg-9 mt-2">
    <!-- Header Menu -->
    <div class="card mb-3">
        <div class="card-header bg-danger text-white">
            <h3 class="mb-0"></i>MENU</h2>
        </div>
    </div>

    <!-- Kategori Navigation -->
    <div class="row mb-3 g-2">
        <div class="col-12">
            <div class="btn-group-vertical w-100" role="group">
                <div class="row g-2">
                    <?php while($kat = mysqli_fetch_array($query_kategori)): ?>
                        <div class="col-md-6 col-lg-4">
                            <a href="?x=menu_customer&kategori=<?php echo $kat['id_kategori']; ?>" 
                               class="btn btn-sm w-100 <?php echo ($kategori_aktif == $kat['id_kategori']) ? 'btn-danger active' : 'btn-outline-danger'; ?>">
                                <i class="bi bi-tag"></i> <?php echo $kat['nama_kategori']; ?>
                            </a>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Items -->
    <div class="row">
        <?php
        // Query menu items
        if ($kategori_aktif) {
            $query_menu = mysqli_query($conn, "SELECT m.*, k.nama_kategori FROM tb_menu m 
                                              LEFT JOIN tb_kategori k ON m.id_kategori = k.id_kategori 
                                              WHERE m.id_kategori = '$kategori_aktif' 
                                              ORDER BY m.nama_menu ASC");
        } else {
            // Ambil semua menu jika tidak ada kategori yang dipilih
            $query_menu = mysqli_query($conn, "SELECT m.*, k.nama_kategori FROM tb_menu m 
                                              LEFT JOIN tb_kategori k ON m.id_kategori = k.id_kategori 
                                              ORDER BY m.id_kategori ASC, m.nama_menu ASC");
        }
        
        $count = 0;
        while($menu = mysqli_fetch_array($query_menu)):
            $count++;
        ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm border-0 menu-card">
                    <!-- Gambar Menu -->
                    <div class="position-relative menu-image-container" style="height: 200px; overflow: hidden;">
                        <?php if($menu['gambar']): ?>
                            <img src="assets/images/menu/<?php echo $menu['gambar']; ?>" 
                                 class="card-img-top h-100" style="object-fit: cover;" 
                                 alt="<?php echo $menu['nama_menu']; ?>">
                        <?php else: ?>
                            <div class="w-100 h-100 bg-light d-flex align-items-center justify-content-center">
                                <i class="bi bi-image" style="font-size: 3rem; color: #ccc;"></i>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Stock Badge -->
                        <div class="position-absolute top-0 end-0 p-2">
                            <?php if($menu['stok'] > 0): ?>
                                <span class="badge bg-success">In Stock</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Out of Stock</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="card-body">
                        <h6 class="card-title fw-bold text-dark"><?php echo $menu['nama_menu']; ?></h6>
                        
                        <!-- Kategori Badge -->
                        <p class="mb-2">
                            <small class="badge bg-info text-dark"><?php echo $menu['nama_kategori']; ?></small>
                        </p>

                        <!-- Catatan -->
                        <?php if($menu['catatan']): ?>
                            <p class="card-text small text-muted mb-2">
                                <?php echo substr($menu['catatan'], 0, 60) . (strlen($menu['catatan']) > 60 ? '...' : ''); ?>
                            </p>
                        <?php endif; ?>

                        <!-- Harga -->
                        <div class="mb-3">
                            <h5 class="text-success fw-bold mb-0">
                                Rp <?php echo number_format($menu['harga'], 0, ',', '.'); ?>
                            </h5>
                            <small class="text-muted">Stok: <?php echo $menu['stok']; ?> pcs</small>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-grid gap-2">
                            <?php if($menu['stok'] > 0): ?>
                                <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#ModalOrder" 
                                        onclick="setOrder('<?php echo $menu['id_menu']; ?>', '<?php echo addslashes($menu['nama_menu']); ?>', '<?php echo $menu['harga']; ?>', '<?php echo $menu['stok']; ?>')">
                                    <i class="bi bi-cart-plus"></i> Pesan Sekarang
                                </button>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-sm" disabled>
                                    <i class="bi bi-x-circle"></i> Tidak Tersedia
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <?php if($count == 0): ?>
        <div class="col-12">
            <div class="alert alert-info" role="alert">
                <i class="bi bi-info-circle"></i> Menu tidak tersedia untuk kategori ini.
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Modal Order -->
<div class="modal fade" id="ModalOrder" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Pesan Menu</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="proses/proses_order.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" id="orderId" name="id_menu">
                    <div class="mb-3">
                        <label class="form-label">Menu</label>
                        <p class="form-control-plaintext fw-bold" id="orderMenuName"></p>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="orderHarga" class="form-label">Harga</label>
                            <p class="form-control-plaintext" id="orderHarga"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="orderQty" class="form-label">Jumlah <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="orderQty" name="jumlah" min="1" value="1" required>
                            <small class="text-muted" id="orderStokInfo"></small>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="orderCatatan" class="form-label">Catatan Khusus</label>
                        <textarea class="form-control" id="orderCatatan" name="catatan_order" rows="3" placeholder="Contoh: Tambah cabai, kurangi garam, dll"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tambah ke Pesanan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function setOrder(id, nama, harga, stok) {
    document.getElementById('orderId').value = id;
    document.getElementById('orderMenuName').textContent = nama;
    document.getElementById('orderHarga').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(harga);
    document.getElementById('orderQty').value = 1;
    document.getElementById('orderQty').max = stok;
    document.getElementById('orderStokInfo').textContent = 'Stok tersedia: ' + stok + ' pcs';
}
</script>

<style>
.menu-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.menu-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

.menu-image-container {
    background: linear-gradient(135deg, #f5f5f5 0%, #e0e0e0 100%);
}
</style>
