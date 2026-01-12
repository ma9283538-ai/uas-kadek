<?php
include "proses/connect.php";

// Get user's pending orders
$username = $_SESSION['username_ramen1'];
$query_orders = mysqli_query($conn, "
    SELECT o.*, COUNT(od.id_detail) as total_items
    FROM tb_order o
    LEFT JOIN tb_order_detail od ON o.id_order = od.id_order
    WHERE o.id_user = '$username'
    GROUP BY o.id_order
    ORDER BY o.tanggal_order DESC
");

// Ambil pesanan pending untuk cart
$query_pending = mysqli_query($conn, "
    SELECT o.*, COUNT(od.id_detail) as total_items
    FROM tb_order o
    LEFT JOIN tb_order_detail od ON o.id_order = od.id_order
    WHERE o.id_user = '$username' AND o.status_order = 'pending'
    GROUP BY o.id_order
    LIMIT 1
");

$pending_order = mysqli_fetch_array($query_pending);
?>

<div class="col-lg-9 mt-2">
    <!-- Alert Messages -->
    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Active Shopping Cart -->
    <?php if($pending_order): ?>
    <div class="card mb-3">
        <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">🛒 Pesanan Saya (Pending)</h5>
            <button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#checkout_modal">Checkout</button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-danger">
                        <tr>
                            <th>No</th>
                            <th>Menu</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query_items = mysqli_query($conn, "
                            SELECT od.*, m.nama_menu
                            FROM tb_order_detail od
                            JOIN tb_menu m ON od.id_menu = m.id_menu
                            WHERE od.id_order = " . $pending_order['id_order']
                        );
                        
                        $no = 1;
                        while($item = mysqli_fetch_array($query_items)) {
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><strong><?php echo $item['nama_menu']; ?></strong></td>
                            <td>Rp <?php echo number_format($item['harga_satuan'], 0, ',', '.'); ?></td>
                            <td><?php echo $item['jumlah']; ?> pcs</td>
                            <td>Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?></td>
                            <td>
                                <a href="proses/proses_remove_order_item.php?id=<?php echo $item['id_detail']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus item?')">Hapus</a>
                            </td>
                        </tr>
                        <?php } ?>
                        <tr class="table-active">
                            <td colspan="4" class="text-end"><strong>Total:</strong></td>
                            <td><strong>Rp <?php echo number_format($pending_order['total_harga'], 0, ',', '.'); ?></strong></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> Belum ada pesanan. Silakan pilih menu terlebih dahulu.
    </div>
    <?php endif; ?>

    <!-- Order History -->
    <div class="card">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0">📋 Riwayat Pesanan</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-danger">
                        <tr>
                            <th>No Order</th>
                            <th>Tanggal</th>
                            <th>Total Items</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        while($order = mysqli_fetch_array($query_orders)) {
                            $status_badge = '';
                            switch($order['status_order']) {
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
                            <td><strong>#<?php echo str_pad($order['id_order'], 5, '0', STR_PAD_LEFT); ?></strong></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($order['tanggal_order'])); ?></td>
                            <td><span class="badge bg-primary"><?php echo $order['total_items']; ?> item</span></td>
                            <td>Rp <?php echo number_format($order['total_harga'], 0, ',', '.'); ?></td>
                            <td><?php echo $status_badge; ?></td>
                            <td>
                                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detail_order_<?php echo $order['id_order']; ?>">Detail</button>
                            </td>
                        </tr>

                        <!-- Modal Detail -->
                        <div class="modal fade" id="detail_order_<?php echo $order['id_order']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header bg-danger text-white">
                                        <h5 class="modal-title">Detail Pesanan #<?php echo str_pad($order['id_order'], 5, '0', STR_PAD_LEFT); ?></h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <strong>Tanggal:</strong> <?php echo date('d/m/Y H:i', strtotime($order['tanggal_order'])); ?><br>
                                                <strong>Metode:</strong> <?php echo $order['metode_pembayaran']; ?>
                                            </div>
                                            <div class="col-md-6">
                                                <strong>Status:</strong> <?php echo $status_badge; ?><br>
                                                <strong>Total:</strong> Rp <?php echo number_format($order['total_harga'], 0, ',', '.'); ?>
                                            </div>
                                        </div>

                                        <h6 class="mb-3">Daftar Item:</h6>
                                        <?php
                                        $q_detail = mysqli_query($conn, "
                                            SELECT od.*, m.nama_menu
                                            FROM tb_order_detail od
                                            JOIN tb_menu m ON od.id_menu = m.id_menu
                                            WHERE od.id_order = " . $order['id_order']
                                        );
                                        ?>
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
                                                    while ($detail = mysqli_fetch_array($q_detail)) {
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

<!-- Checkout Modal -->
<?php if($pending_order): ?>
<div class="modal fade" id="checkout_modal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Checkout Pesanan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="proses/proses_checkout.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id_order" value="<?php echo $pending_order['id_order']; ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Metode Pembayaran</label>
                        <select name="metode_pembayaran" class="form-select" required>
                            <option value="">-- Pilih Metode --</option>
                            <option value="cash">Tunai (Cash)</option>
                            <option value="debit">Kartu Debit</option>
                            <option value="transfer">Transfer Bank</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Catatan (Opsional)</label>
                        <textarea name="catatan" class="form-control" rows="3" placeholder="Catatan khusus untuk pesanan..."></textarea>
                    </div>

                    <div class="alert alert-info">
                        <strong>Total Pembayaran:</strong><br>
                        Rp <?php echo number_format($pending_order['total_harga'], 0, ',', '.'); ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">✓ Konfirmasi Pesanan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>