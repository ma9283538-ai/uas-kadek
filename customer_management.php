<?php
// Customer Management Page
include "proses/connect.php";

$query = mysqli_query($conn, "
    SELECT c.*, COUNT(o.id_order) as total_pesanan, SUM(o.total_harga) as total_belanja 
    FROM tb_customer c 
    LEFT JOIN tb_order o ON c.id_customer = o.id_customer 
    GROUP BY c.id_customer 
    ORDER BY c.tanggal_daftar DESC
");
?>

<div class="col-lg-9 mt-2">
    <div class="card">
        <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">👥 Manajemen Pelanggan</h5>
            <button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#add_customer_modal">+ Tambah Pelanggan</button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-danger">
                        <tr>
                            <th>No</th>
                            <th>Nama Pelanggan</th>
                            <th>No Telepon</th>
                            <th>Email</th>
                            <th>Total Pesanan</th>
                            <th>Total Belanja</th>
                            <th>Poin Loyalitas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($row = mysqli_fetch_array($query)) {
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><strong><?php echo $row['nama_customer']; ?></strong></td>
                            <td><?php echo $row['no_telepon'] ?? '-'; ?></td>
                            <td><?php echo $row['email'] ?? '-'; ?></td>
                            <td><span class="badge bg-info"><?php echo $row['total_pesanan'] ?? 0; ?></span></td>
                            <td>Rp <?php echo number_format($row['total_belanja'] ?? 0, 0, ',', '.'); ?></td>
                            <td><span class="badge bg-success"><?php echo $row['poin_loyalitas'] ?? 0; ?> poin</span></td>
                            <td>
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#edit_customer_<?php echo $row['id_customer']; ?>">Edit</button>
                                <a href="proses/proses_delete_customer.php?id=<?php echo $row['id_customer']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data pelanggan?')">Hapus</a>
                            </td>
                        </tr>

                        <!-- Modal Edit Customer -->
                        <div class="modal fade" id="edit_customer_<?php echo $row['id_customer']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title">Edit Pelanggan</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="proses/proses_edit_customer.php" method="POST">
                                        <div class="modal-body">
                                            <input type="hidden" name="id_customer" value="<?php echo $row['id_customer']; ?>">
                                            <div class="mb-3">
                                                <label class="form-label">Nama Pelanggan</label>
                                                <input type="text" name="nama_customer" class="form-control" value="<?php echo $row['nama_customer']; ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">No Telepon</label>
                                                <input type="text" name="no_telepon" class="form-control" value="<?php echo $row['no_telepon']; ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Email</label>
                                                <input type="email" name="email" class="form-control" value="<?php echo $row['email']; ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Alamat</label>
                                                <textarea name="alamat" class="form-control" rows="3"><?php echo $row['alamat']; ?></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Poin Loyalitas</label>
                                                <input type="number" name="poin_loyalitas" class="form-control" value="<?php echo $row['poin_loyalitas']; ?>">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">✓ Simpan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Add Customer -->
<div class="modal fade" id="add_customer_modal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Tambah Pelanggan Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="proses/proses_add_customer.php" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Pelanggan</label>
                        <input type="text" name="nama_customer" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No Telepon</label>
                        <input type="text" name="no_telepon" class="form-control" placeholder="08xx-xxxx-xxxx">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">✓ Tambah Pelanggan</button>
                </div>
            </form>
        </div>
    </div>
</div>
