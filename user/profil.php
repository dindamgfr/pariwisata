<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

$query = mysqli_query($koneksi, "SELECT * FROM user WHERE id_user = '$user_id'");
$user = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - <?php echo $user['username']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Profil Saya</h4>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <?php if($user['avatar']): ?>
                                <img src="images/<?php echo $user['avatar']; ?>" 
                                     class="rounded-circle" width="150" height="150" alt="Avatar">
                            <?php else: ?>
                                <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center" 
                                     style="width: 150px; height: 150px;">
                                    <span class="text-white" style="font-size: 48px;">
                                        <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                                    </span>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">Username</th>
                                <td><?php echo $user['username']; ?></td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td><?php echo $user['email']; ?></td>
                            </tr>
                            <tr>
                                <th>Role</th>
                                <td>
                                    <span class="badge <?php echo $user['role'] == 'admin' ? 'bg-danger' : 'bg-primary'; ?>">
                                        <?php echo ucfirst($user['role']); ?>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Bergabung Sejak</th>
                                <td><?php echo date('d F Y', strtotime($user['created_at'])); ?></td>
                            </tr>
                        </table>
                        
                        <div class="text-center mt-4">
                            <a href="edit_profil.php" class="btn btn-primary">
                               Edit Profil
                            </a>
                            <a href="favorite.php" class="btn btn-success">
                                 Lihat Favorit
                            </a>
                            <a href="logout.php" class="btn btn-danger">
                                 Logout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>