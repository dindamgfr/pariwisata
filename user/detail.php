<?php
session_start(); 
include '../koneksi.php';

if(!isset($_GET['id'])) {
    header('Location: destinasi.php');
    exit();
}

$id = intval($_GET['id']);
$query = "SELECT d.*, c.nama as kategori 
          FROM destinasi d 
          LEFT JOIN category c ON d.id_category = c.id_category 
          WHERE d.id_destinasi = $id";
$result = mysqli_query($koneksi, $query);
$destinasi = mysqli_fetch_assoc($result);

if(!$destinasi) {
    header('Location: destinasi.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($destinasi['nama']); ?> - Detail Destinasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .card {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .card-img-top {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }
        .badge {
            font-size: 0.9em;
            padding: 5px 12px;
            border-radius: 20px;
        }
        .card-header {
            border-radius: 15px 15px 0 0 !important;
        }
        .container {
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <?php 
                    
                    $gambar = $destinasi['gambar'];
                   
                    if(!empty($gambar)) {
                        $image_path = '../images/' . $gambar;
                    } else {
                        $image_path = '../images/default.jpg';
                    }
                    ?>
                    <img src="<?php echo htmlspecialchars($image_path); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($destinasi['nama']); ?>" onerror="this.src='../images/default.jpg'">
                    <div class="card-body">
                        <h1 class="card-title"><?php echo htmlspecialchars($destinasi['nama']); ?></h1>
                        <p class="text-muted">
                            <i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($destinasi['lokasi']); ?>
                            <span class="badge bg-primary ms-2"><?php echo htmlspecialchars($destinasi['kategori']); ?></span>
                            <?php if($destinasi['is_top']): ?>
                                <span class="badge bg-warning text-dark">Populer</span>
                            <?php endif; ?>
                        </p>
                        <hr>
                        <h4>Deskripsi</h4>
                        <p class="card-text"><?php echo nl2br(htmlspecialchars($destinasi['deskripsi'])); ?></p>
                        
                        <?php if(isset($_SESSION['user_id'])): ?>
                        <div class="mt-4">
                            <?php
                        
                            $user_id = $_SESSION['user_id'];
                            $check_fav = mysqli_query($koneksi, "SELECT * FROM favorite WHERE id_user = $user_id AND id_destinasi = $id");
                            $is_favorite = mysqli_num_rows($check_fav) > 0;
                            ?>
                            <form action="favorite.php" method="POST">
                                <input type="hidden" name="id_destinasi" value="<?php echo $id; ?>">
                                <?php if($is_favorite): ?>
                                    <button type="submit" name="remove_favorite" class="btn btn-danger">
                                        <i class="bi bi-heart-fill"></i> Hapus dari Favorite
                                    </button>
                                <?php else: ?>
                                    <button type="submit" name="add_favorite" class="btn btn-outline-danger">
                                        <i class="bi bi-heart"></i> Tambah ke Favorite
                                    </button>
                                <?php endif; ?>
                            </form>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Informasi</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Lokasi:</strong> <?php echo htmlspecialchars($destinasi['lokasi']); ?></p>
                        <p><strong>Kategori:</strong> <?php echo htmlspecialchars($destinasi['kategori']); ?></p>
                        <p><strong>Status:</strong> 
                            <?php echo $destinasi['is_top'] ? 'Destinasi Populer' : 'Destinasi Biasa'; ?>
                        </p>
                        <p><strong>Ditambahkan:</strong> <?php echo date('d F Y', strtotime($destinasi['created_at'])); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>