<?php
/*
 * MENU SYSTEM INSTALLER
 * File ini membantu setup database untuk menu system
 * Akses: http://localhost/ramen1/install_menu.php
 */

include "proses/connect.php";

$status = array(
    'kategori_table' => false,
    'menu_table' => false,
    'kategori_data' => false,
    'images_folder' => false
);

// Check if tables exist
$check_kategori = mysqli_query($conn, "SHOW TABLES LIKE 'tb_kategori'");
$check_menu = mysqli_query($conn, "SHOW TABLES LIKE 'tb_menu'");

// Check kategori data
$check_kategori_data = mysqli_query($conn, "SELECT COUNT(*) as count FROM tb_kategori");
$kategori_count = mysqli_fetch_array($check_kategori_data);

// Check folder
$folder_path = "assets/images/menu";
$status['images_folder'] = is_dir($folder_path);

if (mysqli_num_rows($check_kategori) > 0) {
    $status['kategori_table'] = true;
}

if (mysqli_num_rows($check_menu) > 0) {
    $status['menu_table'] = true;
}

if ($kategori_count['count'] > 0) {
    $status['kategori_data'] = true;
}

// Process installation if requested
$install_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['install'])) {
    
    // Create kategori table
    $sql_kategori = "CREATE TABLE IF NOT EXISTS tb_kategori (
        id_kategori INT PRIMARY KEY AUTO_INCREMENT,
        nama_kategori VARCHAR(100) NOT NULL,
        deskripsi TEXT
    ) ENGINE=InnoDB";
    
    if (mysqli_query($conn, $sql_kategori)) {
        $status['kategori_table'] = true;
    }
    
    // Create menu table
    $sql_menu = "CREATE TABLE IF NOT EXISTS tb_menu (
        id_menu INT PRIMARY KEY AUTO_INCREMENT,
        nama_menu VARCHAR(100) NOT NULL,
        id_kategori INT NOT NULL,
        harga INT NOT NULL,
        stok INT NOT NULL DEFAULT 0,
        gambar VARCHAR(255),
        catatan TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (id_kategori) REFERENCES tb_kategori(id_kategori)
    ) ENGINE=InnoDB";
    
    if (mysqli_query($conn, $sql_menu)) {
        $status['menu_table'] = true;
    }
    
    // Insert kategori data
    if (!$status['kategori_data']) {
        $sql_insert = "INSERT INTO tb_kategori (nama_kategori, deskripsi) VALUES
            ('PROMO', 'Menu promo terbaru'),
            ('DRY RAMEN', 'Ramen dengan kuah kering'),
            ('TSUKEMEN', 'Ramen dengan dipping sauce'),
            ('SUSHI', 'Sushi dan makanan Jepang'),
            ('APPETIZER', 'Pembuka/makanan ringan'),
            ('MINUMAN', 'Minuman hangat dan dingin')";
        
        if (mysqli_multi_query($conn, $sql_insert)) {
            // Process results
            while (mysqli_next_result($conn)) {
                if (!mysqli_more_results($conn)) break;
            }
            $status['kategori_data'] = true;
        }
    }
    
    // Create folder
    if (!is_dir($folder_path)) {
        mkdir($folder_path, 0777, true);
    }
    $status['images_folder'] = is_dir($folder_path);
    
    $install_message = '<div class="alert alert-success">✓ Instalasi berhasil! Menu system siap digunakan.</div>';
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu System Installer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .installer-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            max-width: 600px;
            width: 100%;
        }
        .installer-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 10px 10px 0 0;
            text-align: center;
        }
        .status-item {
            display: flex;
            align-items: center;
            padding: 12px;
            border-bottom: 1px solid #eee;
        }
        .status-item:last-child {
            border-bottom: none;
        }
        .status-icon {
            font-size: 24px;
            margin-right: 15px;
            min-width: 30px;
        }
        .status-info h6 {
            margin: 0;
            font-weight: 600;
        }
        .status-info small {
            color: #666;
        }
        .btn-install {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px 30px;
            font-weight: 600;
        }
        .btn-install:hover {
            background: linear-gradient(135deg, #5568d3 0%, #6a3f95 100%);
            color: white;
        }
    </style>
</head>
<body>
    <div class="installer-card">
        <div class="installer-header">
            <h2><i class="bi bi-cup-hot"></i> Menu System Installer</h2>
            <p class="mb-0">Setup Database & Folder untuk Menu System</p>
        </div>
        
        <div class="p-4">
            <?php echo $install_message; ?>
            
            <h5 class="mb-3">Status Instalasi:</h5>
            
            <div class="status-item">
                <div class="status-icon">
                    <?php echo $status['kategori_table'] ? '<i class="bi bi-check-circle text-success"></i>' : '<i class="bi bi-x-circle text-danger"></i>'; ?>
                </div>
                <div class="status-info">
                    <h6>Tabel Kategori</h6>
                    <small><?php echo $status['kategori_table'] ? 'Sudah dibuat' : 'Belum dibuat'; ?></small>
                </div>
            </div>
            
            <div class="status-item">
                <div class="status-icon">
                    <?php echo $status['menu_table'] ? '<i class="bi bi-check-circle text-success"></i>' : '<i class="bi bi-x-circle text-danger"></i>'; ?>
                </div>
                <div class="status-info">
                    <h6>Tabel Menu</h6>
                    <small><?php echo $status['menu_table'] ? 'Sudah dibuat' : 'Belum dibuat'; ?></small>
                </div>
            </div>
            
            <div class="status-item">
                <div class="status-icon">
                    <?php echo $status['kategori_data'] ? '<i class="bi bi-check-circle text-success"></i>' : '<i class="bi bi-x-circle text-danger"></i>'; ?>
                </div>
                <div class="status-info">
                    <h6>Data Kategori</h6>
                    <small><?php echo $status['kategori_data'] ? 'Sudah di-insert' : 'Belum di-insert'; ?></small>
                </div>
            </div>
            
            <div class="status-item">
                <div class="status-icon">
                    <?php echo $status['images_folder'] ? '<i class="bi bi-check-circle text-success"></i>' : '<i class="bi bi-x-circle text-danger"></i>'; ?>
                </div>
                <div class="status-info">
                    <h6>Folder Gambar</h6>
                    <small><?php echo $status['images_folder'] ? 'Sudah ada' : 'Belum ada'; ?></small>
                </div>
            </div>
            
            <?php if (!($status['kategori_table'] && $status['menu_table'] && $status['kategori_data'])) { ?>
                <div class="alert alert-info mt-3">
                    <i class="bi bi-info-circle"></i> Klik tombol di bawah untuk menyelesaikan instalasi.
                </div>
                
                <form method="POST" class="mt-3">
                    <button type="submit" name="install" class="btn btn-install btn-lg w-100 text-white">
                        <i class="bi bi-lightning-charge"></i> Jalankan Instalasi
                    </button>
                </form>
            <?php } else { ?>
                <div class="alert alert-success mt-3">
                    <i class="bi bi-check-circle"></i> Instalasi sudah lengkap! Menu system siap digunakan.
                </div>
                
                <div class="mt-3">
                    <a href="index.php?x=menu" class="btn btn-primary btn-lg w-100">
                        <i class="bi bi-cup-hot"></i> Buka Admin Menu
                    </a>
                </div>
            <?php } ?>
            
            <hr class="my-4">
            
            <h5 class="mb-3">Langkah Selanjutnya:</h5>
            <ol class="small">
                <li>Pastikan instalasi sudah lengkap (semua item hijau ✓)</li>
                <li>Login sebagai Admin</li>
                <li>Buka halaman Menu di sidebar</li>
                <li>Mulai menambah menu ramen & sushi</li>
                <li>Upload gambar untuk setiap menu</li>
                <li>Customer bisa melihat menu di halaman "Pesan Menu"</li>
            </ol>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
