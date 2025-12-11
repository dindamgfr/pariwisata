<?php
session_start();
include '../koneksi.php';

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    

    $errors = [];

    if(strlen($username) < 3) {
        $errors[] = "Username minimal 3 karakter";
    }

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid";
    }

    if(strlen($password) < 6) {
        $errors[] = "Password minimal 6 karakter";
    }
   
    if($password !== $confirm_password) {
        $errors[] = "Password dan Konfirmasi Password tidak cocok";
    }
 
    $check_username = mysqli_query($koneksi, "SELECT * FROM user WHERE username = '$username'");
    if(mysqli_num_rows($check_username) > 0) {
        $errors[] = "Username sudah terdaftar";
    }
    
    $check_email = mysqli_query($koneksi, "SELECT * FROM user WHERE email = '$email'");
    if(mysqli_num_rows($check_email) > 0) {
        $errors[] = "Email sudah terdaftar";
    }

    if(!empty($errors)) {
        $_SESSION['error'] = implode("<br>", $errors);
        header('Location: register.php');
        exit();
    }
    
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $query = "INSERT INTO user (username, email, password, role) 
              VALUES ('$username', '$email', '$hashed_password', 'user')";
    
    if(mysqli_query($koneksi, $query)) {
        $_SESSION['success'] = "Registrasi berhasil! Silakan login.";
        header('Location: login.php');
    } else {
        $_SESSION['error'] = "Registrasi gagal! " . mysqli_error($koneksi);
        header('Location: register.php');
    }
} else {
    header('Location: register.php');
}
?>