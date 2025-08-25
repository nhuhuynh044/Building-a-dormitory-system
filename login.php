<?php
require_once 'config/sd.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $mssv = $_POST['mssv'];
    $password = md5($_POST['password']); // Mã hóa mật khẩu

    // Truy vấn để lấy thông tin sinh viên
    $sql = "SELECT * FROM tbl_sinhvien WHERE mssv = '$mssv' AND password = '$password'";
    $query = mysqli_query($mysqli, $sql);

    if ($query && $query->num_rows > 0) {
        $row = mysqli_fetch_assoc($query);
        $_SESSION['id_sinhvien'] = $row['id_sinhvien'];
        $_SESSION['hoten'] = $row['hoten'];
        header('location: index.php?quanly=xemphong');
        exit;
    } else {
        $error = "Mã sinh viên hoặc mật khẩu không đúng.";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập</title>
    <link rel="stylesheet" href="css/style_css.css">
    <link rel="icon" href="img/cottage.png" type="image/x-icon">
</head>

<body class="body-login">
    <div class="login-sv">
        <div class="content-sv">
            <div class="col-md-6-sv">
                <div class="card-sv">
                    <div class="text-loginsv">
                        <h4>Đăng Nhập</h4>
                    </div>
                    <div class="card-body-login-sv">
                        <?php if (isset($error)): ?>
                            <div class="danger-login-sv" role="alert">
                                <?php echo $error; ?>
                            </div>
                        <?php endif; ?>
                        <form action="" method="POST">
                            <div class="text-mssv">
                                <label for="mssv" class="form-label">Mã sinh viên</label>
                                <input type="text" class="form-control" id="mssv" name="mssv" required>
                            </div>
                            <div class="text-mksv">
                                <label for="password" class="form-label">Mật khẩu      </label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <div class="button-container">
                                <button type="submit" class="btn-login">Đăng Nhập</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>