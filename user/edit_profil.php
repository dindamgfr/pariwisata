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

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
   
    $check = mysqli_query($koneksi, 
        "SELECT * FROM user WHERE username = '$username' AND id_user != '$user_id'");
    
    if(mysqli_num_rows($check) > 0) {
        $error = "Username sudah digunakan";
    } else {

        $avatar = $user['avatar'];
        if(isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
            $ext = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
            $avatar = 'avatar_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['avatar']['tmp_name'], 'images/' . $avatar);
        }
        
        $update = mysqli_query($koneksi, 
            "UPDATE user SET username = '$username', email = '$email', avatar = '$avatar' 
             WHERE id_user = '$user_id'");
        
        if($update) {
            $_SESSION['username'] = $username;
            $_SESSION['email'] = $email;
            header('Location: profil.php');
            exit();
        } else {
            $error = "Gagal update profil";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-warning">
                        <h4 class="mb-0">Edit Profil</h4>
                    </div>
                    <div class="card-body">
                        <?php if(isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label>Username</label>
                                <input type="text" name="username" class="form-control" 
                                       value="<?php echo $user['username']; ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" 
                                       value="<?php echo $user['email']; ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label>Foto Profil</label>
                                <?php if($user['avatar']): ?>
                                    <div class="mb-2">
                                        <img src="images/<?php echo $user['avatar']; ?>" 
                                             width="100" class="rounded">
                                    </div>
                                <?php endif; ?>
                                <input type="file" name="avatar" class="form-control">
                                <small class="text-muted">Kosongkan jika tidak ingin mengubah</small>
                            </div>
                            
                            <button type="submit" class="btn btn-warning">Update</button>
                            <a href="profil.php" class="btn btn-secondary">Batal</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
</body>
</html>