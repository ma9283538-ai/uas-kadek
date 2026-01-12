<?php
// Financial Management Page
include "proses/connect.php";

$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// Total Sales
$q_sales = mysqli_query($conn, "
    SELECT SUM(total_harga) as total_sales 
    FROM tb_order 
    WHERE MONTH(tanggal_order) = $bulan AND YEAR(tanggal_order) = $tahun AND status_order != 'cancelled'
");
$sales_data = mysqli_fetch_array($q_sales);

// Total Expense
$q_expense = mysqli_query($conn, "
    SELECT SUM(jumlah_expense) as total_expense 
    FROM tb_expense 
    WHERE MONTH(tanggal_expense) = $bulan AND YEAR(tanggal_expense) = $tahun
");
$expense_data = mysqli_fetch_array($q_expense);

$total_income = $sales_data['total_sales'] ?? 0;
$total_expense = $expense_data['total_expense'] ?? 0;
$net_profit = $total_income - $total_expense;

// Sales by Payment Method
$q_payment = mysqli_query($conn, "
    SELECT metode_pembayaran, COUNT(*) as jumlah, SUM(total_harga) as total 
    FROM tb_order 
    WHERE MONTH(tanggal_order) = $bulan AND YEAR(tanggal_order) = $tahun AND status_order != 'cancelled'
    GROUP BY metode_pembayaran
");

// Expense by Category
$q_expense_cat = mysqli_query($conn, "
    SELECT kategori_expense, COUNT(*) as jumlah, SUM(jumlah_expense) as total 
    FROM tb_expense 
    WHERE MONTH(tanggal_expense) = $bulan AND YEAR(tanggal_expense) = $tahun
    GROUP BY kategori_expense
");
?>

<div class="col-lg-9 mt-2">
    <!-- Summary Cards -->
    <div class="row mb-3">
        <div class="col-md-4 mb-2">
            <div class="card border-left-success shadow h-100 py-2" style="border-left: 4px solid #28a745;">
                <div class="card-body">
                    <div class="text-success font-weight-bold text-uppercase mb-1">Total Penjualan</div>
                    <div class="h3 mb-0">Rp <?php echo number_format($total_income, 0, ',', '.'); ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-2">
            <div class="card border-left-danger shadow h-100 py-2" style="border-left: 4px solid #dc3545;">
                <div class="card-body">
                    <div class="text-danger font-weight-bold text-uppercase mb-1">Total Pengeluaran</div>
                    <div class="h3 mb-0">Rp <?php echo number_format($total_expense, 0, ',', '.'); ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-2">
            <div class="card border-left-info shadow h-100 py-2" style="border-left: 4px solid #17a2b8;">
                <div class="card-body">
                    <div class="text-info font-weight-bold text-uppercase mb-1">Laba Bersih</div>
                    <div class="h3 mb-0" style="color: <?php echo $net_profit > 0 ? '#28a745' : '#dc3545'; ?>">
                        Rp <?php echo number_format($net_profit, 0, ',', '.'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <input type="hidden" name="x" value="financial">
                <div class="col-md-3">
                    <label class="form-label">Bulan</label>
                    <select name="bulan" class="form-select">
                        <?php for($i=1; $i<=12; $i++) { 
                            $selected = ($i == $bulan) ? 'selected' : '';
                        ?>
                            <option value="<?php echo $i; ?>" <?php echo $selected; ?>>
                                <?php echo strftime("%B", mktime(0, 0, 0, $i, 1)); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tahun</label>
                    <select name="tahun" class="form-select">
                        <?php for($y = date('Y')-5; $y <= date('Y'); $y++) { 
                            $selected = ($y == $tahun) ? 'selected' : '';
                        ?>
                            <option value="<?php echo $y; ?>" <?php echo $selected; ?>><?php echo $y; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-6 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-danger">📊 Filter</button>
                    <a href="?x=financial" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Payment Methods -->
    <div class="card mb-3">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0">💳 Penjualan Berdasarkan Metode Pembayaran</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <?php 
                $total_pembayaran = 0;
                while ($pm = mysqli_fetch_array($q_payment)) {
                    $total_pembayaran += $pm['total'];
                ?>
                <div class="col-md-6 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title"><?php echo $pm['metode_pembayaran']; ?></h6>
                            <h4 class="text-success">Rp <?php echo number_format($pm['total'], 0, ',', '.'); ?></h4>
                            <p class="text-muted mb-0"><?php echo $pm['jumlah']; ?> transaksi</p>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>

    <!-- Expense Management -->
    <div class="card mb-3">
        <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">📉 Manajemen Pengeluaran</h5>
            <button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#add_expense_modal">+ Tambah Pengeluaran</button>
        </div>
        <div class="card-body">
            <!-- Expense by Category -->
            <h6 class="mb-3">Pengeluaran per Kategori:</h6>
            <div class="row mb-3">
                <?php 
                while ($ec = mysqli_fetch_array($q_expense_cat)) {
                ?>
                <div class="col-md-6 mb-2">
                    <div class="card border-danger">
                        <div class="card-body">
                            <h6 class="card-title"><?php echo $ec['kategori_expense']; ?></h6>
                            <h4 class="text-danger">Rp <?php echo number_format($ec['total'], 0, ',', '.'); ?></h4>
                            <p class="text-muted mb-0"><?php echo $ec['jumlah']; ?> transaksi</p>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>

            <!-- Expense List -->
            <h6 class="mt-4 mb-3">Daftar Pengeluaran Detail:</h6>
            <div class="table-responsive">
                <table class="table table-sm table-striped">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Jumlah</th>
                            <th>User</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q_expense_list = mysqli_query($conn, "
                            SELECT e.* 
                            FROM tb_expense e 
                            WHERE MONTH(e.tanggal_expense) = $bulan AND YEAR(e.tanggal_expense) = $tahun
                            ORDER BY e.tanggal_expense DESC
                        ");
                        
                        while ($el = mysqli_fetch_array($q_expense_list)) {
                        ?>
                        <tr>
                            <td><?php echo date('d/m/Y', strtotime($el['tanggal_expense'])); ?></td>
                            <td><span class="badge bg-warning text-dark"><?php echo $el['kategori_expense']; ?></span></td>
                            <td><?php echo $el['deskripsi']; ?></td>
                            <td>Rp <?php echo number_format($el['jumlah_expense'], 0, ',', '.'); ?></td>
                            <td><?php echo $el['id_user'] ?? 'System'; ?></td>
                            <td>
                                <a href="proses/proses_delete_expense.php?id=<?php echo $el['id_expense']; ?>" class="btn btn-xs btn-danger" onclick="return confirm('Hapus pengeluaran?')">Hapus</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Add Expense -->
<div class="modal fade" id="add_expense_modal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Tambah Pengeluaran</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="proses/proses_add_expense.php" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kategori Pengeluaran</label>
                        <select name="kategori_expense" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Bahan Baku">Bahan Baku</option>
                            <option value="Gaji Karyawan">Gaji Karyawan</option>
                            <option value="Listrik & Air">Listrik & Air</option>
                            <option value="Sewa Tempat">Sewa Tempat</option>
                            <option value="Maintenance">Maintenance</option>
                            <option value="Marketing">Marketing</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah Pengeluaran</label>
                        <input type="number" name="jumlah_expense" class="form-control" required placeholder="Jumlah dalam Rp">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal_expense" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">✓ Tambah Pengeluaran</button>
                </div>
            </form>
        </div>
    </div>
</div>
