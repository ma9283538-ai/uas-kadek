<?php
// Promo Management Page
include "proses/connect.php";

$query = mysqli_query($conn, "
    SELECT * FROM tb_promo 
    ORDER BY tanggal_mulai DESC
");
?>

<div class="col-lg-9 mt-2">
    <div class="card">
        <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">🎁 Manajemen Promo</h5>
            <button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#add_promo_modal">+ Buat Promo</button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-danger">
                        <tr>
                            <th>No</th>
                            <th>Nama Promo</th>
                            <th>Tipe</th>
                            <th>Nilai Diskon</th>
                            <th>Tanggal Berlaku</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($row = mysqli_fetch_array($query)) {
                            $status_badge = '';
                            $today = date('Y-m-d');
                            
                            if ($today < $row['tanggal_mulai']) {
                                $status_badge = '<span class="badge bg-secondary">⏰ Segera Dimulai</span>';
                            } elseif ($today > $row['tanggal_selesai']) {
                                $status_badge = '<span class="badge bg-danger">✕ Berakhir</span>';
                            } else {
                                $status_badge = '<span class="badge bg-success">✓ Aktif</span>';
                            }
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><strong><?php echo $row['nama_promo']; ?></strong></td>
                            <td><?php echo $row['tipe_promo'] == 'persen' ? '% Diskon' : 'Rp Diskon'; ?></td>
                            <td>
                                <?php 
                                if ($row['tipe_promo'] == 'persen') {
                                    echo $row['nilai_diskon'] . '%';
                                } else {
                                    echo 'Rp ' . number_format($row['nilai_diskon'], 0, ',', '.');
                                }
                                ?>
                            </td>
                            <td>
                                <?php echo date('d/m/Y', strtotime($row['tanggal_mulai'])); ?> s/d 
                                <?php echo date('d/m/Y', strtotime($row['tanggal_selesai'])); ?>
                            </td>
                            <td><?php echo $status_badge; ?></td>
                            <td>
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#edit_promo_<?php echo $row['id_promo']; ?>">Edit</button>
                                <a href="proses/proses_delete_promo.php?id=<?php echo $row['id_promo']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus promo?')">Hapus</a>
                            </td>
                        </tr>

                        <!-- Modal Edit Promo -->
                        <div class="modal fade" id="edit_promo_<?php echo $row['id_promo']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title">Edit Promo</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="proses/proses_edit_promo.php" method="POST">
                                        <div class="modal-body">
                                            <input type="hidden" name="id_promo" value="<?php echo $row['id_promo']; ?>">
                                            <div class="mb-3">
                                                <label class="form-label">Nama Promo</label>
                                                <input type="text" name="nama_promo" class="form-control" value="<?php echo $row['nama_promo']; ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Deskripsi</label>
                                                <textarea name="deskripsi" class="form-control" rows="3"><?php echo $row['deskripsi']; ?></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Tipe Promo</label>
                                                <select name="tipe_promo" class="form-select" required>
                                                    <option value="persen" <?php echo $row['tipe_promo'] == 'persen' ? 'selected' : ''; ?>>% Diskon</option>
                                                    <option value="nominal" <?php echo $row['tipe_promo'] == 'nominal' ? 'selected' : ''; ?>>Rp Diskon</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Nilai Diskon</label>
                                                <input type="number" name="nilai_diskon" class="form-control" value="<?php echo $row['nilai_diskon']; ?>" required>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label class="form-label">Tanggal Mulai</label>
                                                    <input type="date" name="tanggal_mulai" class="form-control" value="<?php echo $row['tanggal_mulai']; ?>" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Tanggal Selesai</label>
                                                    <input type="date" name="tanggal_selesai" class="form-control" value="<?php echo $row['tanggal_selesai']; ?>" required>
                                                </div>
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

    <!-- Active Promos -->
    <div class="card mt-3">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">✓ Promo Aktif Saat Ini</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <?php
                $q_active = mysqli_query($conn, "
                    SELECT * FROM tb_promo 
                    WHERE tanggal_mulai <= CURDATE() AND tanggal_selesai >= CURDATE()
                    ORDER BY tanggal_selesai ASC
                ");
                
                if (mysqli_num_rows($q_active) > 0) {
                    while ($active = mysqli_fetch_array($q_active)) {
                        $sisa_hari = ceil((strtotime($active['tanggal_selesai']) - strtotime('today')) / (60*60*24));
                    ?>
                    <div class="col-md-6 mb-3">
                        <div class="card border-success">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $active['nama_promo']; ?></h5>
                                <p class="card-text"><?php echo $active['deskripsi']; ?></p>
                                <div class="mb-2">
                                    <h4 class="text-danger">
                                        <?php 
                                        if ($active['tipe_promo'] == 'persen') {
                                            echo $active['nilai_diskon'] . '% OFF';
                                        } else {
                                            echo 'Rp ' . number_format($active['nilai_diskon'], 0, ',', '.');
                                        }
                                        ?>
                                    </h4>
                                </div>
                                <p class="text-muted mb-0">
                                    ⏳ Berakhir dalam <strong><?php echo $sisa_hari; ?> hari</strong>
                                </p>
                            </div>
                        </div>
                    </div>
                    <?php }
                } else {
                    echo '<div class="alert alert-info w-100">Tidak ada promo aktif saat ini</div>';
                }
                ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Add Promo -->
<div class="modal fade" id="add_promo_modal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Buat Promo Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="proses/proses_add_promo.php" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Promo</label>
                        <input type="text" name="nama_promo" class="form-control" required placeholder="Contoh: Promo Akhir Tahun">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi promo..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tipe Promo</label>
                        <select name="tipe_promo" class="form-select" required>
                            <option value="">-- Pilih Tipe --</option>
                            <option value="persen">% Diskon</option>
                            <option value="nominal">Rp Diskon</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nilai Diskon</label>
                        <input type="number" name="nilai_diskon" class="form-control" required placeholder="Contoh: 20 atau 50000">
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">✓ Buat Promo</button>
                </div>
            </form>
        </div>
    </div>
</div>
