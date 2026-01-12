<?php
// Stock Management Page
include "proses/connect.php";

// Get all menu with stock info
$query = mysqli_query($conn, "
    SELECT m.*, k.nama_kategori 
    FROM tb_menu m 
    JOIN tb_kategori k ON m.id_kategori = k.id_kategori 
    ORDER BY m.stok ASC
");
?>

<div class="col-lg-9 mt-2">
    <div class="card">
        <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">📦 Manajemen Stok Menu</h5>
            <a href="#" class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#restock_modal">+ Restock Batch</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-danger">
                        <tr>
                            <th>No</th>
                            <th>Nama Menu</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok Saat Ini</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($row = mysqli_fetch_array($query)) {
                            $stok = $row['stok'];
                            if ($stok == 0) {
                                $status = '<span class="badge bg-danger">Habis</span>';
                            } elseif ($stok <= 5) {
                                $status = '<span class="badge bg-warning text-dark">⚠️ Rendah</span>';
                            } else {
                                $status = '<span class="badge bg-success">✓ Normal</span>';
                            }
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><strong><?php echo $row['nama_menu']; ?></strong></td>
                            <td><span class="badge bg-info"><?php echo $row['nama_kategori']; ?></span></td>
                            <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                            <td>
                                <span class="badge" style="background-color: <?php echo $stok == 0 ? '#dc3545' : ($stok <= 5 ? '#ffc107' : '#28a745'); ?>; color: <?php echo $stok <= 5 ? '#000' : '#fff'; ?>;">
                                    <?php echo $stok; ?> pcs
                                </span>
                            </td>
                            <td><?php echo $status; ?></td>
                            <td>
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#edit_stok_<?php echo $row['id_menu']; ?>">Edit</button>
                                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#history_<?php echo $row['id_menu']; ?>">History</button>
                            </td>
                        </tr>

                        <!-- Modal Edit Stok -->
                        <div class="modal fade" id="edit_stok_<?php echo $row['id_menu']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header bg-danger text-white">
                                        <h5 class="modal-title">Edit Stok - <?php echo $row['nama_menu']; ?></h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="proses/proses_restock.php" method="POST">
                                        <div class="modal-body">
                                            <input type="hidden" name="id_menu" value="<?php echo $row['id_menu']; ?>">
                                            <div class="mb-3">
                                                <label class="form-label">Stok Saat Ini</label>
                                                <input type="number" class="form-control" value="<?php echo $row['stok']; ?>" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Jumlah Restock (+ atau -)</label>
                                                <input type="number" name="jumlah_restock" class="form-control" required placeholder="Contoh: 10 (tambah) atau -5 (kurangi)">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Keterangan</label>
                                                <textarea name="keterangan" class="form-control" rows="3" placeholder="Alasan restock..."></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-danger">✓ Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Modal History -->
                        <div class="modal fade" id="history_<?php echo $row['id_menu']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header bg-info text-white">
                                        <h5 class="modal-title">History Restock - <?php echo $row['nama_menu']; ?></h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <?php
                                        $query_history = mysqli_query($conn, "
                                            SELECT r.* 
                                            FROM tb_restock r 
                                            WHERE r.id_menu = " . $row['id_menu'] . " 
                                            ORDER BY r.tanggal_restock DESC 
                                            LIMIT 10
                                        ");
                                        
                                        if (mysqli_num_rows($query_history) > 0) {
                                        ?>
                                        <div class="table-responsive">
                                            <table class="table table-sm table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Tanggal</th>
                                                        <th>Stok Sebelum</th>
                                                        <th>Restock</th>
                                                        <th>Stok Sesudah</th>
                                                        <th>User</th>
                                                        <th>Keterangan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                    while ($hist = mysqli_fetch_array($query_history)) {
                                                    ?>
                                                    <tr>
                                                        <td><?php echo date('d/m/Y H:i', strtotime($hist['tanggal_restock'])); ?></td>
                                                        <td><?php echo $hist['stok_sebelum']; ?></td>
                                                        <td><strong><?php echo ($hist['stok_sesudah'] - $hist['stok_sebelum'] > 0 ? '+' : '') . ($hist['stok_sesudah'] - $hist['stok_sebelum']); ?></strong></td>
                                                        <td><?php echo $hist['stok_sesudah']; ?></td>
                                                        <td><?php echo $hist['id_user'] ?? 'System'; ?></td>
                                                        <td><?php echo $hist['keterangan']; ?></td>
                                                    </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                        <?php } else { ?>
                                            <p class="text-muted">Belum ada history restock untuk menu ini</p>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Low Stock Alert -->
    <div class="card mt-3">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">⚠️ Alert Stok Rendah</h5>
        </div>
        <div class="card-body">
            <?php
            $query_low = mysqli_query($conn, "
                SELECT m.*, k.nama_kategori 
                FROM tb_menu m 
                JOIN tb_kategori k ON m.id_kategori = k.id_kategori 
                WHERE m.stok <= 5 
                ORDER BY m.stok ASC
            ");
            
            if (mysqli_num_rows($query_low) > 0) {
            ?>
            <div class="alert alert-warning">
                <strong>⚠️ Perhatian!</strong> Ada <?php echo mysqli_num_rows($query_low); ?> menu dengan stok rendah atau habis:
            </div>
            <div class="row">
                <?php 
                while ($alert = mysqli_fetch_array($query_low)) {
                ?>
                <div class="col-md-6 mb-2">
                    <div class="card border-warning">
                        <div class="card-body">
                            <h6 class="card-title"><?php echo $alert['nama_menu']; ?></h6>
                            <p class="mb-2">
                                Stok: <strong><?php echo $alert['stok']; ?> pcs</strong> | 
                                Kategori: <span class="badge bg-info"><?php echo $alert['nama_kategori']; ?></span>
                            </p>
                            <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#edit_stok_<?php echo $alert['id_menu']; ?>">
                                🔄 Restock Sekarang
                            </button>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
            <?php } else { ?>
            <div class="alert alert-success">✓ Semua menu memiliki stok yang cukup</div>
            <?php } ?>
        </div>
    </div>
</div>

<!-- Modal Restock Batch -->
<div class="modal fade" id="restock_modal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Restock Batch Multiple Items</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="proses/proses_restock_batch.php" method="POST">
                <div class="modal-body">
                    <div id="restock_items">
                        <div class="row mb-3 restock_item">
                            <div class="col-md-6">
                                <label class="form-label">Menu</label>
                                <select name="id_menu[]" class="form-select" required>
                                    <option value="">-- Pilih Menu --</option>
                                    <?php 
                                    $q_menu = mysqli_query($conn, "SELECT id_menu, nama_menu FROM tb_menu ORDER BY nama_menu");
                                    while ($m = mysqli_fetch_array($q_menu)) {
                                    ?>
                                    <option value="<?php echo $m['id_menu']; ?>"><?php echo $m['nama_menu']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jumlah</label>
                                <input type="number" name="jumlah[]" class="form-control" required placeholder="Jumlah restock">
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-secondary" onclick="addRestockItem()">+ Tambah Item</button>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">✓ Simpan Batch</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function addRestockItem() {
    const template = document.querySelector('.restock_item');
    const clone = template.cloneNode(true);
    clone.querySelector('select').value = '';
    clone.querySelector('input').value = '';
    document.getElementById('restock_items').appendChild(clone);
}
</script>
