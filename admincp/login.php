<?php
session_start();
include('config/config.php');

if (isset($_POST['login'])) {
    $taikhoan = $_POST['username'];
    $matkhau = md5($_POST['password']);
    $sql = "SELECT * FROM tbl_admin WHERE username='" . $taikhoan . "' AND password='" . $matkhau . "' LIMIT 1";
    $row = mysqli_query($mysqli, $sql);
    $count = mysqli_num_rows($row);
    
    if ($count > 0) {
        $_SESSION['login'] = $taikhoan;
        header("Location:index.php?action=quanlyxetduyet&query=xetduyet");
        exit();
    } else {
        echo '<script>alert("Tài Khoản không tồn tại")</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="style_login.css">
</head>
<body>
<form action="" method="post">
    <h3>Đăng Nhập ADMIN</h3>

    <label for="username">Username</label>
    <input type="text" placeholder="Email or Phone" name="username" id="username" required>

    <label for="password">Password</label>
    <input type="password" placeholder="Password" name="password" id="password" required>

    <button type="submit" name="login">Log In</button>
</form>
</body>
</html>