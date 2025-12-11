<?php
session_start();
include '../koneksi.php';

// // Cek login dan role
// if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
//     header('Location: ../login.php');
//     exit();
// }

// // Ambil statistik
// $total_destinasi = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM destinasi");
// $total_destinasi = mysqli_fetch_assoc($total_destinasi)['total'];

// $total_kategori = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM category");
// $total_kategori = mysqli_fetch_assoc($total_kategori)['total'];

// $total_users = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM user WHERE role = 'user'");
// $total_users = mysqli_fetch_assoc($total_users)['total'];

// $total_favorites = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM favorite");
// $total_favorites = mysqli_fetch_assoc($total_favorites)['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f5f8fa;
            font-family: 'Segoe UI', sans-serif;
        }
        
        /* Header */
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
        
        /* Sidebar */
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
        
        /* Main Content */
        .admin-content {
            padding: 20px;
        }
        
        /* Stat Cards */
        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #e0e6ed;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
        }
        
        .stat-card:hover {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transform: translateY(-3px);
        }
        
        .stat-icon {
            font-size: 30px;
            color: #2c80ff;
            margin-bottom: 10px;
        }
        
        .stat-number {
            font-size: 28px;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 14px;
            color: #666;
        }
        
        /* Tables */
        .admin-table {
            background: white;
            border-radius: 8px;
            border: 1px solid #e0e6ed;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }
        
        .table-header {
            background: #f8fafc;
            padding: 15px 20px;
            border-bottom: 1px solid #e0e6ed;
        }
        
        .table-header h5 {
            margin: 0;
            color: #333;
            font-weight: 600;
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
        
        tr:hover {
            background-color: #f8fafc;
        }
        
        /* Buttons */
        .btn-admin {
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
        
        .btn-edit:hover {
            background: #218838;
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
        }
        
        .btn-delete:hover {
            background: #c82333;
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
        
        /* User Info */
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
        
        /* Responsive */
        @media (max-width: 768px) {
            .admin-sidebar {
                min-height: auto;
                border-right: none;
                border-bottom: 1px solid #e0e6ed;
            }
        }
    </style>
</head>
<body>

    <div class="admin-header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <h3> Admin Panel</h3>
                <div class="user-info">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                    </div>
                    <div>
                        <div style="font-weight: 500;"><?php echo $_SESSION['username']; ?></div>
                        <div style="font-size: 12px; color: #666;">Admin</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 col-lg-2 admin-sidebar">
                <div class="sidebar-menu">
                    <a href="index.php" class="active">
                        Dashboard
                    </a>
                    <a href="kelola_destinasi.php">
                        Kelola Destinasi
                    </a>
                    <a href="kelola_kategori.php">
                        Kelola Kategori
                    </a>
                    <a href="kelola_users.php">
                       Kelola User
                    </a>
                    <a href="tambah.php">
                        Tambah Destinasi
                    </a>
                    <a href="../index.php">
                        Lihat Website
                    </a>
                    <a href="../logout.php">
                         Logout
                    </a>
                </div>
            </div>
          
            <div class="col-md-9 col-lg-10 admin-content">
                <h4>Dashboard</h4>
                <p class="text-muted">Selamat datang, <?php echo $_SESSION['username']; ?>!</p>
            
                <div class="admin-table mt-4">
                    <div class="table-header">
                        <h5>Destinasi Terbaru</h5>
                    </div>
                    <div class="table-content">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Destinasi</th>
                                    <th>Lokasi</th>
                                    <th>Kategori</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT d.*, c.nama as kategori 
                                          FROM destinasi d 
                                          LEFT JOIN category c ON d.id_category = c.id_category 
                                          ORDER BY d.created_at DESC LIMIT 5";
                                $result = mysqli_query($koneksi, $query);
                                
                                if(mysqli_num_rows($result) > 0):
                                    while($row = mysqli_fetch_assoc($result)):
                                ?>
                                <tr>
                                    <td><?php echo $row['id_destinasi']; ?></td>
                                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                    <td><?php echo htmlspecialchars($row['lokasi']); ?></td>
                                    <td>
                                        <span style="background: #2c80ff; color: white; padding: 3px 8px; border-radius: 3px; font-size: 12px;">
                                            <?php echo $row['kategori']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d/m/Y', strtotime($row['created_at'])); ?></td>
                                    <td>
                                        <a href="edit.php?id=<?php echo $row['id_destinasi']; ?>" class="btn-admin btn-edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="hapus.php?id=<?php echo $row['id_destinasi']; ?>" 
                                           class="btn-admin btn-delete"
                                           onclick="return confirm('Yakin hapus?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php 
                                    endwhile;
                                else:
                                ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 20px; color: #666;">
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
</html>