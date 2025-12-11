<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

if(isset($_POST['hapus_favorit'])) {
    $destinasi_id = intval($_POST['id_destinasi']);
    
    $hapus = mysqli_query($koneksi, 
        "DELETE FROM favorite WHERE id_user = $user_id AND id_destinasi = $destinasi_id");
    
    if($hapus) {
        $pesan_sukses = "Berhasil menghapus dari favorit!";
    } else {
        $pesan_error = "Gagal menghapus favorit!";
    }
}

$query = "SELECT d.*, c.nama as kategori 
          FROM favorite f 
          JOIN destinasi d ON f.id_destinasi = d.id_destinasi 
          LEFT JOIN category c ON d.id_category = c.id_category 
          WHERE f.id_user = $user_id 
          ORDER BY f.created_at DESC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destinasi Favorit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="container mt-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Destinasi Favorit Saya</h4>
            </div>
            <div class="card-body">
                <?php if(isset($pesan_sukses)): ?>
                    <div class="alert alert-success"><?php echo $pesan_sukses; ?></div>
                <?php endif; ?>
                
                <?php if(isset($pesan_error)): ?>
                    <div class="alert alert-danger"><?php echo $pesan_error; ?></div>
                <?php endif; ?>
                
                <?php if(mysqli_num_rows($result) > 0): ?>
                    <div class="row">
                        <?php while($row = mysqli_fetch_assoc($result)): 
                            $gambar_path = 'images/' . $row['gambar'];
                            $gambar_available = file_exists($gambar_path) && $row['gambar'];
                        ?>
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <img src="<?php echo $gambar_available ? $gambar_path : 'images/default.jpg'; ?>" 
                                     class="card-img-top" alt="<?php echo htmlspecialchars($row['nama']); ?>"
                                     style="height: 200px; object-fit: cover;">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($row['nama']); ?></h5>
                                    <p class="card-text">
                                        <i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($row['lokasi']); ?>
                                    </p>
                                    <span class="badge bg-primary"><?php echo $row['kategori']; ?></span>
                                    <?php if($row['is_top']): ?>
                                        <span class="badge bg-warning">Populer</span>
                                    <?php endif; ?>
                                    <div class="mt-3">
                                        <a href="detail.php?id=<?php echo $row['id_destinasi']; ?>" class="btn btn-primary btn-sm">
                                            <i class="bi bi-eye"></i> Lihat Detail
                                        </a>
                                        <button type="button" class="btn btn-danger btn-sm" 
                                                data-bs-toggle="modal" data-bs-target="#hapusModal<?php echo $row['id_destinasi']; ?>">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="modal fade" id="hapusModal<?php echo $row['id_destinasi']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Hapus Favorit</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            Yakin hapus <strong><?php echo htmlspecialchars($row['nama']); ?></strong> dari favorit?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="id_destinasi" value="<?php echo $row['id_destinasi']; ?>">
                                                <button type="submit" name="hapus_favorit" class="btn btn-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="bi bi-heart" style="font-size: 50px; color: #ddd;"></i>
                        <h4 class="mt-3">Belum ada destinasi favorit</h4>
                        <p class="text-muted">Tambahkan destinasi ke favorit untuk melihatnya di sini.</p>
                        <a href="destinasi.php" class="btn btn-primary">Jelajahi Destinasi</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>