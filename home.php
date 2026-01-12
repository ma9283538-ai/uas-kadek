<div class="col-lg-9 mt-2">
    <!-- Info Cards -->
    <div class="row mb-3">
        <?php
        $total_menu = mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_menu");
        $total_count = mysqli_fetch_array($total_menu)['total'];
        
        $menu_stock = mysqli_query($conn, "SELECT SUM(stok) as total_stok FROM tb_menu");
        $total_stok = mysqli_fetch_array($menu_stock)['total_stok'] ?? 0;
        ?>
        <div class="col-md-6 col-lg-4 mb-2">
            <div class="card border-left-primary shadow h-100 py-2" style="border-left: 4px solid #dc3545;">
                <div class="card-body">
                    <div class="text-primary font-weight-bold text-uppercase mb-1">Total Menu</div>
                    <div class="h3 mb-0"><?php echo $total_count; ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4 mb-2">
            <div class="card border-left-success shadow h-100 py-2" style="border-left: 4px solid #28a745;">
                <div class="card-body">
                    <div class="text-success font-weight-bold text-uppercase mb-1">Total Stok</div>
                    <div class="h3 mb-0"><?php echo $total_stok; ?> pcs</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4 mb-2">
            <div class="card border-left-warning shadow h-100 py-2" style="border-left: 4px solid #ffc107;">
                <div class="card-body">
                    <div class="text-warning font-weight-bold text-uppercase mb-1">Kategori Menu</div>
                    <div class="h3 mb-0">6</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Stock Status -->
    <div class="card mt-3">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0">📊 Status Stok Menu</h5>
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
                            <th>Stok</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = mysqli_query($conn, "SELECT m.*, k.nama_kategori FROM tb_menu m JOIN tb_kategori k ON m.id_kategori = k.id_kategori ORDER BY m.stok ASC");
                        $no = 1;
                        while ($row = mysqli_fetch_array($query)) {
                            $stok = $row['stok'];
                            if ($stok == 0) {
                                $badge = '<span class="badge bg-danger">Habis</span>';
                            } elseif ($stok <= 5) {
                                $badge = '<span class="badge bg-warning text-dark">⚠️ Stok Rendah</span>';
                            } else {
                                $badge = '<span class="badge bg-success">✓ Tersedia</span>';
                            }
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><strong><?php echo $row['nama_menu']; ?></strong></td>
                            <td><span class="badge bg-info"><?php echo $row['nama_kategori']; ?></span></td>
                            <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                            <td>
                                <span class="badge" style="background-color: <?php echo $stok == 0 ? '#dc3545' : ($stok <= 5 ? '#ffc107' : '#28a745'); ?> !important; color: <?php echo $stok <= 5 ? '#000' : '#fff'; ?>;">
                                    <?php echo $stok; ?> pcs
                                </span>
                            </td>
                            <td><?php echo $badge; ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Info Card -->
    <div class="card mt-3">
        <div class="card-header">
            Selamat Datang di Dashboard Ramen1
        </div>
        <div class="card-body">
            <h5 class="card-title">Restaurant Management System</h5>
            <p class="card-text">Sistem manajemen menu dan pesanan untuk restoran Ramen & Sushi. Gunakan menu di samping untuk mengelola data menu, melihat pesanan, dan laporan penjualan.</p>
            <div class="row">
                <div class="col-md-6">
                    <h6 class="mt-3">📌 Fitur Utama:</h6>
                    <ul>
                        <li>Kelola menu makanan dan minuman</li>
                        <li>Upload gambar menu</li>
                        <li>Manajemen stok real-time</li>
                        <li>Laporan penjualan</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6 class="mt-3">⚡ Tips Penggunaan:</h6>
                    <ul>
                        <li>Pastikan stok selalu ter-update</li>
                        <li>Monitor menu dengan stok rendah</li>
                        <li>Lihat laporan penjualan rutin</li>
                        <li>Kelola user dan permission</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>