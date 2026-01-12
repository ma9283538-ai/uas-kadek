<?php
// Analytics & Revenue Report Page
include "proses/connect.php";

// Get Filter Parameters
$filter_bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$filter_tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// Query untuk mendapatkan summary
$query_today = mysqli_query($conn, "
    SELECT COUNT(*) as total_order, SUM(total_harga) as total_penjualan 
    FROM tb_order 
    WHERE DATE(tanggal_order) = CURDATE() AND status_order != 'cancelled'
");
$today_data = mysqli_fetch_array($query_today);

$query_month = mysqli_query($conn, "
    SELECT COUNT(*) as total_order, SUM(total_harga) as total_penjualan 
    FROM tb_order 
    WHERE MONTH(tanggal_order) = $filter_bulan AND YEAR(tanggal_order) = $filter_tahun AND status_order != 'cancelled'
");
$month_data = mysqli_fetch_array($query_month);

// Top Selling Items
$query_top = mysqli_query($conn, "
    SELECT m.id_menu, m.nama_menu, k.nama_kategori, SUM(od.jumlah) as total_terjual, SUM(od.subtotal) as total_revenue
    FROM tb_order_detail od
    JOIN tb_menu m ON od.id_menu = m.id_menu
    JOIN tb_kategori k ON m.id_kategori = k.id_kategori
    JOIN tb_order o ON od.id_order = o.id_order
    WHERE MONTH(o.tanggal_order) = $filter_bulan AND YEAR(o.tanggal_order) = $filter_tahun AND o.status_order != 'cancelled'
    GROUP BY od.id_menu
    ORDER BY total_terjual DESC
    LIMIT 10
");
?>

<div class="col-lg-9 mt-2">
    <!-- Summary Cards -->
    <div class="row mb-3">
        <div class="col-md-6 col-lg-3 mb-2">
            <div class="card border-left-primary shadow h-100 py-2" style="border-left: 4px solid #dc3545;">
                <div class="card-body">
                    <div class="text-primary font-weight-bold text-uppercase mb-1">Pesanan Hari Ini</div>
                    <div class="h3 mb-0"><?php echo $today_data['total_order'] ?? 0; ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-2">
            <div class="card border-left-success shadow h-100 py-2" style="border-left: 4px solid #28a745;">
                <div class="card-body">
                    <div class="text-success font-weight-bold text-uppercase mb-1">Penjualan Hari Ini</div>
                    <div class="h3 mb-0">Rp <?php echo number_format($today_data['total_penjualan'] ?? 0, 0, ',', '.'); ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-2">
            <div class="card border-left-warning shadow h-100 py-2" style="border-left: 4px solid #ffc107;">
                <div class="card-body">
                    <div class="text-warning font-weight-bold text-uppercase mb-1">Pesanan Bulan Ini</div>
                    <div class="h3 mb-0"><?php echo $month_data['total_order'] ?? 0; ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-2">
            <div class="card border-left-info shadow h-100 py-2" style="border-left: 4px solid #17a2b8;">
                <div class="card-body">
                    <div class="text-info font-weight-bold text-uppercase mb-1">Penjualan Bulan Ini</div>
                    <div class="h3 mb-0">Rp <?php echo number_format($month_data['total_penjualan'] ?? 0, 0, ',', '.'); ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <input type="hidden" name="x" value="analytics">
                <div class="col-md-3">
                    <label for="bulan" class="form-label">Bulan</label>
                    <select name="bulan" id="bulan" class="form-select">
                        <?php for($i=1; $i<=12; $i++) { 
                            $selected = ($i == $filter_bulan) ? 'selected' : '';
                        ?>
                            <option value="<?php echo $i; ?>" <?php echo $selected; ?>>
                                <?php echo strftime("%B", mktime(0, 0, 0, $i, 1)); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="tahun" class="form-label">Tahun</label>
                    <select name="tahun" id="tahun" class="form-select">
                        <?php for($y = date('Y')-5; $y <= date('Y'); $y++) { 
                            $selected = ($y == $filter_tahun) ? 'selected' : '';
                        ?>
                            <option value="<?php echo $y; ?>" <?php echo $selected; ?>><?php echo $y; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-6 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-danger">📊 Filter</button>
                    <a href="?x=analytics" class="btn btn-secondary">Reset</a>
                    <a href="?x=analytics&export=excel" class="btn btn-success">📥 Export Excel</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Top Selling Items -->
    <div class="card mb-3">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0">🔥 Menu Terlaris</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-danger">
                        <tr>
                            <th>No</th>
                            <th>Nama Menu</th>
                            <th>Kategori</th>
                            <th>Total Terjual</th>
                            <th>Total Revenue</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($row = mysqli_fetch_array($query_top)) {
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><strong><?php echo $row['nama_menu']; ?></strong></td>
                            <td><span class="badge bg-info"><?php echo $row['nama_kategori']; ?></span></td>
                            <td><span class="badge bg-success"><?php echo $row['total_terjual']; ?> pcs</span></td>
                            <td>Rp <?php echo number_format($row['total_revenue'], 0, ',', '.'); ?></td>
                            <td>
                                <a href="?x=menu&id=<?php echo $row['id_menu']; ?>" class="btn btn-sm btn-primary">Edit</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Daily Sales Chart Info -->
    <div class="card mb-3">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0">📈 Ringkasan Penjualan</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6>Info Bulan <?php echo date('F Y', strtotime("$filter_tahun-$filter_bulan-01")); ?></h6>
                    <ul>
                        <li>Total Pesanan: <strong><?php echo $month_data['total_order'] ?? 0; ?></strong></li>
                        <li>Total Penjualan: <strong>Rp <?php echo number_format($month_data['total_penjualan'] ?? 0, 0, ',', '.'); ?></strong></li>
                        <li>Rata-rata per Order: <strong>Rp <?php echo $month_data['total_order'] > 0 ? number_format($month_data['total_penjualan'] / $month_data['total_order'], 0, ',', '.') : 0; ?></strong></li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6>Tips Analisis</h6>
                    <ul>
                        <li>✓ Monitor menu terlaris setiap bulan</li>
                        <li>✓ Tingkatkan stok menu bestseller</li>
                        <li>✓ Analisis trend penjualan harian</li>
                        <li>✓ Sesuaikan promo untuk menu lambat terjual</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
