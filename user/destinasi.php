<?php
session_start();
include '../koneksi.php';

$hero_bg_query = mysqli_query($koneksi, 
        "SELECT gambar FROM destinasi WHERE is_top = 1 ORDER BY RAND() LIMIT 1");
$hero_bg = mysqli_fetch_assoc($hero_bg_query);
$hero_bg_image = $hero_bg ? '../images/' . $hero_bg['gambar'] : '../images/image1.jpg';

if(!file_exists($hero_bg_image)) {
    $hero_bg_image = '../images/image1.jpg';
}

$category_filter = '';
$active_category = 'All';
if(isset($_GET['category']) && $_GET['category'] != '' && $_GET['category'] != 'all') {
    $category_id = intval($_GET['category']);
    $category_filter = "AND d.id_category = $category_id";

    $cat_query = mysqli_query($koneksi, "SELECT nama FROM category WHERE id_category = $category_id");
    if($cat_row = mysqli_fetch_assoc($cat_query)) {
        $active_category = $cat_row['nama'];
    }
}

$search_filter = '';
if(isset($_GET['search']) && $_GET['search'] != '') {
    $search = mysqli_real_escape_string($koneksi, $_POST['search'] ?? '');
    $search_filter = "AND (d.nama LIKE '%$search%' OR d.lokasi LIKE '%$search%')";
}

$categories_query = mysqli_query($koneksi, "SELECT * FROM category ORDER BY nama");

$limit = 6;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

$count_query = "SELECT COUNT(*) as total FROM destinasi d WHERE 1=1 $category_filter $search_filter";
$count_result = mysqli_query($koneksi, $count_query);
$total_data = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_data / $limit);

$query = "SELECT d.*, c.nama as kategori 
          FROM destinasi d 
          LEFT JOIN category c ON d.id_category = c.id_category 
          WHERE 1=1 $category_filter $search_filter 
          ORDER BY d.is_top DESC, d.created_at DESC 
          LIMIT $limit OFFSET $offset";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destinasi Wisata - Southeast Sulawesi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="destinasi.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="hero">
        <div>
            <h1>Jelajahi Destinasi</h1>
            <p>Temukan keindahan alam dan budaya Southeast Sulawesi yang menakjubkan</p>

            <div class="search-box">
                <form method="GET" action="" class="input-group">
                    <input type="text" class="form-control" name="search" placeholder="Cari destinasi atau lokasi..." 
                           value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <?php if(isset($_GET['category'])): ?>
                        <input type="hidden" name="category" value="<?php echo $_GET['category']; ?>">
                    <?php endif; ?>
                    <button class="btn" type="submit">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="container">
        <div class="filter-container">
            <h5 class="mb-3">Filter berdasarkan kategori:</h5>
            <div>
                <a href="destinasi.php" 
                   class="filter-btn <?php echo (!isset($_GET['category']) || $_GET['category'] == 'all') ? 'active' : ''; ?>">
                    Semua
                </a>
                <?php 
                mysqli_data_seek($categories_query, 0);
                while($category = mysqli_fetch_assoc($categories_query)): 
                    $is_active = (isset($_GET['category']) && $_GET['category'] == $category['id_category']) ? 'active' : '';
                ?>
                    <a href="destinasi.php?category=<?php echo $category['id_category']; ?>" 
                       class="filter-btn <?php echo $is_active; ?>">
                        <?php echo $category['nama']; ?>
                    </a>
                <?php endwhile; ?>
            </div>
        </div>

        <h3 class="section-title">
            <?php 
            if(isset($_GET['search']) && $_GET['search'] != '') {
                echo 'Hasil Pencarian: "' . htmlspecialchars($_GET['search']) . '"';
            } else {
                echo $active_category == 'All' ? 'Semua Destinasi' : 'Destinasi ' . $active_category;
            }
            ?>
        </h3>

        <div class="row g-4">
            <?php
            if(mysqli_num_rows($result) > 0):
                while($row = mysqli_fetch_assoc($result)):
                    $is_favorite = false;
                    if(isset($_SESSION['user_id'])) {
                        $user_id = $_SESSION['user_id'];
                        $destinasi_id = $row['id_destinasi'];
                        $fav_query = mysqli_query($koneksi, "SELECT * FROM favorite WHERE id_user = $user_id AND id_destinasi = $destinasi_id");
                        $is_favorite = mysqli_num_rows($fav_query) > 0;
                    }
                    
                    $gambar_path = '../images/' . $row['gambar'];
                    $gambar_available = file_exists($gambar_path) && $row['gambar'];
            ?>
            <div class="col-lg-4 col-md-6">
                <div class="dest-card">
                    <div class="card-img-container">
                        <img src="<?php echo $gambar_available ? $gambar_path : 'images/default.jpg'; ?>" 
                             alt="<?php echo htmlspecialchars($row['nama']); ?>">
                        <span class="category-badge"><?php echo $row['kategori']; ?></span>
                        <?php if($row['is_top']): ?>
                            <span class="popular-badge"><i class="bi bi-star-fill"></i> Populer</span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="dest-info">
                        <h5><?php echo htmlspecialchars($row['nama']); ?></h5>
                        <div class="location">
                            <i class="bi bi-geo-alt"></i>
                            <?php echo htmlspecialchars($row['lokasi']); ?>
                        </div>
                        <div class="description">
                            <?php echo substr(htmlspecialchars($row['deskripsi']), 0, 150); ?>...
                        </div>
                    </div>
                    
                    <div class="card-footer">
                        <a href="detail.php?id=<?php echo $row['id_destinasi']; ?>" class="btn-detail">
                            <i class="bi bi-info-circle"></i> Lihat Detail
                        </a>
                        
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <form action="proses/favorite.php" method="POST" class="d-inline">
                                <input type="hidden" name="id_destinasi" value="<?php echo $row['id_destinasi']; ?>">
                                <?php if($is_favorite): ?>
                                    <button type="submit" name="remove_favorite" class="love-icon favorited" title="Hapus dari favorit">
                                        <i class="bi bi-heart-fill"></i>
                                    </button>
                                <?php else: ?>
                                    <button type="submit" name="add_favorite" class="love-icon" title="Tambahkan ke favorit">
                                        <i class="bi bi-heart"></i>
                                    </button>
                                <?php endif; ?>
                            </form>
                        <?php else: ?>
                            <a href="login.php" class="love-icon" title="Login untuk menambahkan ke favorit">
                                <i class="bi bi-heart"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php 
                endwhile;
            else:
            ?>
            <div class="col-12">
                <div class="no-results">
                    <i class="bi bi-binoculars"></i>
                    <h4>Destinasi tidak ditemukan</h4>
                    <p>Tidak ada destinasi yang sesuai dengan kriteria pencarian Anda.</p>
                    <a href="destinasi.php" class="btn btn-primary">
                        <i class="bi bi-arrow-left"></i> Lihat Semua Destinasi
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <?php if($total_pages > 1): ?>
        <div class="pagination-container text-center">
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center">
                    <?php
                    if($page > 1):
                        $prev_link = "destinasi.php?page=".($page-1);
                        if(isset($_GET['category'])) $prev_link .= "&category=".$_GET['category'];
                        if(isset($_GET['search'])) $prev_link .= "&search=".urlencode($_GET['search']);
                    ?>
                    <li class="page-item">
                        <a class="page-link" href="<?php echo $prev_link; ?>" aria-label="Previous">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                    </li>
                    <?php endif; ?>
                    
                    <?php
                    for($i = 1; $i <= $total_pages; $i++):
                        $page_link = "destinasi.php?page=".$i;
                        if(isset($_GET['category'])) $page_link .= "&category=".$_GET['category'];
                        if(isset($_GET['search'])) $page_link .= "&search=".urlencode($_GET['search']);
                    ?>
                    <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                        <a class="page-link" href="<?php echo $page_link; ?>"><?php echo $i; ?></a>
                    </li>
                    <?php endfor; ?>
                    
                    <?php
                    if($page < $total_pages):
                        $next_link = "destinasi.php?page=".($page+1);
                        if(isset($_GET['category'])) $next_link .= "&category=".$_GET['category'];
                        if(isset($_GET['search'])) $next_link .= "&search=".urlencode($_GET['search']);
                    ?>
                    <li class="page-item">
                        <a class="page-link" href="<?php echo $next_link; ?>" aria-label="Next">
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
        <?php endif; ?>
    </div>
    
    <?php include 'footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.querySelectorAll('.filter-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                document.querySelectorAll('.filter-btn').forEach(btn => {
                    btn.classList.remove('active');
                });
                this.classList.add('active');
            });
        });

        document.querySelectorAll('.page-link').forEach(link => {
            link.addEventListener('click', function(e) {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        });
        
        document.querySelectorAll('.love-icon').forEach(icon => {
            if(icon.tagName === 'A' && icon.getAttribute('href') === 'login.php') {
                icon.addEventListener('click', function(e) {
                    e.preventDefault();
                    window.location.href = 'login.php';
                });
            }
        });
    </script>
</body>
</html>