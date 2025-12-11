<?php
session_start();
include '../koneksi.php';

$query = "SELECT d.*, c.nama as kategori 
          FROM destinasi d 
          LEFT JOIN category c ON d.id_category = c.id_category 
          ORDER BY d.created_at DESC";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Destinasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f5f8fa;
            font-family: 'Segoe UI', sans-serif;
        }
        
        .admin-header {
            background: linear-gradient(135deg, #2c80ff, #1a5fd8);
            color: white;
            padding: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .admin-header h3 {
            margin: 0;
            font-weight: 600;
        }
        
        .admin-sidebar {
            background: white;
            min-height: 100vh;
            border-right: 1px solid #e0e6ed;
            padding: 20px 0;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.05);
        }
        
        .sidebar-menu {
            padding: 0 15px;
        }
        
        .sidebar-menu a {
            display: block;
            padding: 12px 15px;
            color: #333;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 5px;
            transition: all 0.3s;
        }
        
        .sidebar-menu a:hover {
            background-color: #e8f2ff;
            color: #2c80ff;
        }
        
        .sidebar-menu a.active {
            background-color: #2c80ff;
            color: white;
        }
        
        .sidebar-menu a i {
            width: 25px;
            font-size: 16px;
        }
        
        .admin-content {
            padding: 20px;
        }
        
        .btn-primary {
            background: #2c80ff;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary:hover {
            background: #1a5fd8;
            color: white;
            text-decoration: none;
        }
        
        .admin-table {
            background: white;
            border-radius: 8px;
            border: 1px solid #e0e6ed;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            margin-top: 20px;
        }
        
        .table-header {
            background: #f8fafc;
            padding: 15px 20px;
            border-bottom: 1px solid #e0e6ed;
        }
        
        .table-content {
            padding: 20px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            background: #f8fafc;
            padding: 12px 15px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #e0e6ed;
        }
        
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #e0e6ed;
            color: #444;
        }
        
        .btn-action {
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 14px;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-edit {
            background: #28a745;
            color: white;
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            padding: 8px 15px;
            border-radius: 5px;
            border: 1px solid #e0e6ed;
        }
        
        .user-avatar {
            width: 35px;
            height: 35px;
            background: #2c80ff;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
    </style>
</head>
<body>
      
    <div class="container-fluid">
        <div class="row">
     
            <div class="col-md-9 col-lg-10 admin-content">
                <h4>Kelola Destinasi</h4>
                
                <a href="tambah_destinasi.php" class="btn-primary">
                    <i class="bi bi-plus-circle"></i> Tambah Destinasi Baru
                </a>
                
                <div class="admin-table">
                    <div class="table-header">
                        <h5>Daftar Destinasi</h5>
                    </div>
                    <div class="table-content">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Gambar</th>
                                    <th>Nama</th>
                                    <th>Lokasi</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(mysqli_num_rows($result) > 0):
                                    while($row = mysqli_fetch_assoc($result)):
                                        $gambar_path = '../images/' . $row['gambar'];
                                        $gambar_available = file_exists($gambar_path) && $row['gambar'];
                                ?>
                                <tr>
                                    <td><?php echo $row['id_destinasi']; ?></td>
                                    <td>
                                        <img src="<?php echo $gambar_available ? $gambar_path : '../images/default.jpg'; ?>" 
                                             width="60" height="60" style="object-fit: cover; border-radius: 4px;">
                                    </td>
                                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                    <td><?php echo htmlspecialchars($row['lokasi']); ?></td>
                                    <td>
                                        <span style="background: #2c80ff; color: white; padding: 3px 8px; border-radius: 3px; font-size: 12px;">
                                            <?php echo $row['kategori']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if($row['is_top']): ?>
                                            <span style="background: #ffc107; color: #333; padding: 3px 8px; border-radius: 3px; font-size: 12px;">
                                                Populer
                                            </span>
                                        <?php else: ?>
                                            <span style="background: #6c757d; color: white; padding: 3px 8px; border-radius: 3px; font-size: 12px;">
                                                Biasa
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="edit_destinasi.php?id=<?php echo $row['id_destinasi']; ?>" class="btn-action btn-edit">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <a href="hapus_destinasi.php?id=<?php echo $row['id_destinasi']; ?>" 
                                           class="btn-action btn-delete"
                                           onclick="return confirm('Yakin hapus?')">
                                            <i class="bi bi-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                                <?php 
                                    endwhile;
                                else:
                                ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 30px; color: #666;">
                                        <i class="bi bi-map" style="font-size: 40px; color: #ddd; margin-bottom: 10px;"></i><br>
                                        Belum ada destinasi
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>g