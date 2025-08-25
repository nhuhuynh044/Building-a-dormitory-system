<?php
session_start();
$id_sinhvien = $_SESSION['id_sinhvien'];
$sql_phong = "SELECT p.id_phong 
              FROM tbl_dangky dk 
              JOIN tbl_phong p ON dk.id_phong = p.id_phong 
              WHERE dk.id_sinhvien = '$id_sinhvien' AND dk.trang_thai = 'Được duyệt'";
$query_phong = mysqli_query($mysqli, $sql_phong);
$row_phong = mysqli_fetch_assoc($query_phong);

if (!$row_phong) {
    echo "<script>alert('Bạn không có phòng để thanh toán.');window.location.href = 'index.php?quanly=dangki';</script>";
    exit();
}
$id_phong = $row_phong['id_phong'];
$trangthai = $_GET['trangthai'];

// Kiểm tra trạng thái hiện tại
if ($trangthai === 'Đã thanh toán') {
    echo "<script>alert('Không có hóa đơn nào.');window.location.href = 'index.php?quanly=dangki';</script>";
} else {
    // Bắt đầu giao dịch
    mysqli_begin_transaction($mysqli);

    try {
        // Cập nhật trạng thái hóa đơn cho phòng của sinh viên
        $sql_hoadon = "UPDATE tbl_hoadon 
                       SET trangthai = 'Đã thanh toán', ngaythanhtoan = NOW() 
                       WHERE id_phong = '$id_phong' AND trangthai = '$trangthai'";
        $query_hoadon = mysqli_query($mysqli, $sql_hoadon);

        // Cập nhật trạng thái trong tbl_diennuoc cho phòng của sinh viên
        $sql_diennuoc = "UPDATE tbl_diennuoc 
                         SET trangthai = 'Đã thanh toán' 
                         WHERE id_phong = '$id_phong' AND trangthai = '$trangthai'";
        $query_diennuoc = mysqli_query($mysqli, $sql_diennuoc);

        if ($query_hoadon && $query_diennuoc) {
            mysqli_commit($mysqli);
            echo "<script>alert('Thanh toán thành công');window.location.href = 'index.php?quanly=dangki';</script>";
        } else {
            throw new Exception("Có lỗi xảy ra: " . mysqli_error($mysqli));
        }
    } catch (Exception $e) {
        mysqli_rollback($mysqli);
        echo $e->getMessage();
    }
}

mysqli_close($mysqli);
?>