<?php
// Order Management Page
include "proses/connect.php";

$filter_status = isset($_GET['status']) ? $_GET['status'] : '';

$query = "
    SELECT o.*, c.nama_customer, u.username, 
    COUNT(od.id_detail) as total_item
    FROM tb_order o 
    LEFT JOIN tb_customer c ON o.id_customer = c.id_customer 
    LEFT JOIN tb_user u ON o.id_user = u.username
    LEFT JOIN tb_order_detail od ON o.id_order = od.id_order 
    " . ($filter_status ? "WHERE o.status_order = '$filter_status'" : "") . "
    GROUP BY o.id_order 
    ORDER BY o.tanggal_order DESC
";

$query_result = mysqli_query($conn, $query);
?>

<div class="col-lg-9 mt-2">
    <div class="card">
        <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">🛒 Manajemen Pesanan</h5>
            <a href="#" class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#create_order_modal">+ Pesanan Baru</a>
        </div>
        <div class="card-body">
            <!-- Filter -->
            <div class="mb-3">
                <div class="btn-group" role="group">
                    <a href="?x=order_management" class="btn btn-sm <?php echo !$filter_status ? 'btn-danger' : 'btn-outline-danger'; ?>">Semua</a>
                    <a href="?x=order_management&status=pending" class="btn btn-sm <?php echo $filter_status == 'pending' ? 'btn-danger' : 'btn-outline-danger'; ?>">⏳ Pending</a>
                    <a href="?x=order_management&status=processing" class="btn btn-sm <?php echo $filter_status == 'processing' ? 'btn-danger' : 'btn-outline-danger'; ?>">⚙️ Proses</a>
                    <a href="?x=order_management&status=completed" class="btn btn-sm <?php echo $filter_status == 'completed' ? 'btn-danger' : 'btn-outline-danger'; ?>">✓ Selesai</a>
                    <a href="?x=order_management&status=cancelled" class="btn btn-sm <?php echo $filter_status == 'cancelled' ? 'btn-danger' : 'btn-outline-danger'; ?>">✕ Batal</a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-danger">
                        <tr>
                            <th>No Order</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($row = mysqli_fetch_array($query_result)) {
                            $status_badge = '';
                            switch ($row['status_order']) {
                                case 'pending':
                                    $status_badge = '<span class="badge bg-warning text-dark">⏳ Pending</span>';
                                    break;
                                case 'processing':
                                    $status_badge = '<span class="badge bg-info">⚙️ Proses</span>';
                                    break;
                                case 'completed':
                                    $status_badge = '<span class="badge bg-success">✓ Selesai</span>';
                                    break;
                                case 'cancelled':
                                    $status_badge = '<span class="badge bg-danger">✕ Batal</span>';
                                    break;
                            }
                        ?>
                        <tr>
                            <td><strong>#<?php echo str_pad($row['id_order'], 5, '0', STR_PAD_LEFT); ?></strong></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($row['tanggal_order'])); ?></td>
                            <td><?php echo $row['nama_customer'] ?? 'Guest'; ?></td>
                            <td><span class="badge bg-primary"><?php echo $row['total_item']; ?> item</span></td>
                            <td><strong>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></strong></td>
                            <td><?php echo $status_badge; ?></td>
                            <td>
                                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detail_order_<?php echo $row['id_order']; ?>">Detail</button>
                                <?php if ($row['status_order'] != 'cancelled' && $row['status_order'] != 'completed') { ?>
                                <a href="proses/proses_update_order_status.php?id=<?php echo $row['id_order']; ?>&status=completed" class="btn btn-sm btn-success" onclick="return confirm('Tandai pesanan ini sebagai selesai?')">✓</a>
                                <?php } ?>
                            </td>
                        </tr>

                        <!-- Modal Detail Order -->
                        <div class="modal fade" id="detail_order_<?php echo $row['id_order']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header bg-danger text-white">
                                        <h5 class="modal-title">Detail Pesanan #<?php echo str_pad($row['id_order'], 5, '0', STR_PAD_LEFT); ?></h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <strong>Pelanggan:</strong> <?php echo $row['nama_customer'] ?? 'Guest'; ?><br>
                                                <strong>Tanggal:</strong> <?php echo date('d/m/Y H:i', strtotime($row['tanggal_order'])); ?><br>
                                                <strong>User:</strong> <?php echo $row['username']; ?>
                                            </div>
                                            <div class="col-md-6">
                                                <strong>Status:</strong> <?php echo $status_badge; ?><br>
                                                <strong>Metode Pembayaran:</strong> <?php echo $row['metode_pembayaran']; ?><br>
                                                <strong>Total:</strong> Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?>
                                            </div>
                                        </div>

                                        <?php
                                        $query_detail = mysqli_query($conn, "
                                            SELECT od.*, m.nama_menu 
                                            FROM tb_order_detail od 
                                            JOIN tb_menu m ON od.id_menu = m.id_menu 
                                            WHERE od.id_order = " . $row['id_order']
                                        );
                                        ?>
                                        <h6 class="mb-3">Daftar Item:</h6>
                                        <div class="table-responsive">
                                            <table class="table table-sm table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Menu</th>
                                                        <th>Qty</th>
                                                        <th>Harga</th>
                                                        <th>Subtotal</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                    while ($detail = mysqli_fetch_array($query_detail)) {
                                                    ?>
                                                    <tr>
                                                        <td><?php echo $detail['nama_menu']; ?></td>
                                                        <td><?php echo $detail['jumlah']; ?></td>
                                                        <td>Rp <?php echo number_format($detail['harga_satuan'], 0, ',', '.'); ?></td>
                                                        <td>Rp <?php echo number_format($detail['subtotal'], 0, ',', '.'); ?></td>
                                                    </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                        </div>

                                        <?php if ($row['catatan']) { ?>
                                        <div class="mt-3">
                                            <strong>Catatan Pesanan:</strong><br>
                                            <p><?php echo $row['catatan']; ?></p>
                                        </div>
                                        <?php } ?>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                        <a href="?x=order_management&print=<?php echo $row['id_order']; ?>" class="btn btn-info" target="_blank">🖨️ Cetak</a>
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
</div>

<!-- Modal Create Order -->
<div class="modal fade" id="create_order_modal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Buat Pesanan Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="proses/proses_create_order.php" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Pelanggan (Opsional)</label>
                        <select name="id_customer" class="form-select">
                            <option value="">-- Pelanggan Baru --</option>
                            <?php 
                            $q_cust = mysqli_query($conn, "SELECT id_customer, nama_customer FROM tb_customer ORDER BY nama_customer");
                            while ($c = mysqli_fetch_array($q_cust)) {
                            ?>
                            <option value="<?php echo $c['id_customer']; ?>"><?php echo $c['nama_customer']; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <p class="text-muted">Fitur untuk menambah items akan tersedia setelah pesanan dibuat</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">✓ Buat Pesanan</button>
                </div>
            </form>
        </div>
    </div>
</div>
