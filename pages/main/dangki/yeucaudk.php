<?php
$id_sinhvien = $_SESSION['id_sinhvien'];
$id_khu = $_POST['id_khu'];
$id_day = $_POST['id_day'];
$id_phong = $_POST['id_phong'];

// Kiểm tra thông tin đầu vào
if (empty($id_khu) || empty($id_day) || empty($id_phong)) {
    echo "<script>alert('Vui lòng chọn đầy đủ thông tin');window.location.href = 'index.php?quanly=dangki';</script>";
    exit();
}

// Lấy thông tin sinh viên, bao gồm giới tính
$sql_sinhvien = "SELECT gioitinh, hoten FROM tbl_sinhvien WHERE id_sinhvien = '$id_sinhvien'";
$query_sinhvien = mysqli_query($mysqli, $sql_sinhvien);
$row_sinhvien = mysqli_fetch_assoc($query_sinhvien);
$gioitinh_sinhvien = $row_sinhvien['gioitinh'];
$tensv = $row_sinhvien['hoten'];

// Lấy thông tin phòng để kiểm tra loại phòng
$sql_phong = "SELECT p.succhua, p.slsv, l.tenloaiphong, p.tenphong
               FROM tbl_phong p
               JOIN tbl_loaiphong l ON p.id_loaiphong = l.id_loaiphong
               WHERE p.id_phong = '$id_phong'";
$query_phong = mysqli_query($mysqli, $sql_phong);
$row_phong = mysqli_fetch_assoc($query_phong);

if ($row_phong) {
    $succhua = $row_phong['succhua'];
    $slsv_hientai = $row_phong['slsv'];
    $loaiphong = $row_phong['tenloaiphong'];
    $tenphong = $row_phong['tenphong'];

    // Kiểm tra nếu sức chứa đã đầy
    if ($slsv_hientai >= $succhua) {
        echo "<script>alert('Phòng đã đầy, không thể đăng ký');window.location.href = 'index.php?quanly=dangki';</script>";
        exit();
    }

    // Kiểm tra giới tính và loại phòng
    if (($loaiphong == 'Nam' && $gioitinh_sinhvien != 'Nam') || ($loaiphong == 'Nữ' && $gioitinh_sinhvien != 'Nữ')) {
        echo "<script>alert('Bạn không thể đăng ký vào phòng này vì không phù hợp với giới tính');window.location.href = 'index.php?quanly=dangki';</script>";
        exit();
    }
}
// Cập nhật trạng thái đăng ký
$sql = "UPDATE tbl_dangky SET trang_thai ='Đang chờ' WHERE id_sinhvien = '$id_sinhvien'";
mysqli_query($mysqli, $sql);

// Thêm đăng ký mới
$sql_them = "INSERT INTO tbl_dangky(id_sinhvien, id_day, id_phong) VALUES ('$id_sinhvien', '$id_day', '$id_phong')";
mysqli_query($mysqli, $sql_them);
$sql_day = "SELECT tenday FROM tbl_day WHERE id_day = '$id_day'";
$query_day = mysqli_query($mysqli, $sql_day);
$row_day = mysqli_fetch_assoc($query_day);
$tenday = $row_day['tenday'];
// Thêm thông tin vào tbl_dstienktx
$ngaydk = date('Y-m-d');
$trang_thai = 'Chưa thanh toán';
$ngaythanhtoan='0000-00-00';
$sql_dstienktx = "INSERT INTO tbl_dstienktx(id_sinhvien, tensv, tenphong, tenday, ngaydk,ngay_thanhtoan, trangthai) 
                      VALUES ('$id_sinhvien','$tensv', '$tenphong', '$tenday', '$ngaydk', '$ngaythanhtoan','$trang_thai')";
mysqli_query($mysqli, $sql_dstienktx);
header('Location: index.php?quanly=dangki');
exit();
