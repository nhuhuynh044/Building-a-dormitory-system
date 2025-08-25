<?php
include 'config/sd.php';

// Cập nhật trạng thái trong tbl_theodoihd
$today = date('Y-m-d');

// Lấy id đăng ký từ GET
$id_dangky = $_GET['id_dangky'];
$id_sinhvien = $_SESSION['id_sinhvien']; // Lấy id sinh viên từ session

// Kiểm tra hóa đơn đã tồn tại hay chưa
$sql = "SELECT * FROM tbl_hdphong WHERE id_dangky = '$id_dangky' ORDER BY id_hd DESC LIMIT 1";
$query = mysqli_query($mysqli, $sql);
$row = mysqli_fetch_assoc($query);

if ($row && strtotime($row['ngay_dong']) >= strtotime('-4 months')) {
    echo "<script>alert('Không có hóa đơn nào cần thanh toán hoặc hóa đơn đã thanh toán trước đó.');window.location.href = 'index.php?quanly=dangki';</script>";
} else {
    $ngay_dong = date('Y-m-d');

    // Lấy ngày đăng ký từ bảng tbl_dangky
    $sql_dangky = "SELECT ngay_dangky, id_phong FROM tbl_dangky WHERE id_dangky = '$id_dangky'";
    $query_dangky = mysqli_query($mysqli, $sql_dangky);
    $row_dangky = mysqli_fetch_assoc($query_dangky);
    
    if ($row_dangky) {
        $ngay_dangky = $row_dangky['ngay_dangky'];
        $id_phong = $row_dangky['id_phong'];

        // Lấy đơn giá phòng
        $sql_phong = "SELECT dongia FROM tbl_phong WHERE id_phong = '$id_phong'";
        $query_phong = mysqli_query($mysqli, $sql_phong);
        $row_phong = mysqli_fetch_assoc($query_phong);
        
        if ($row_phong) {
            $don_gia = $row_phong['dongia'];

            // Tính toán tổng tiền cho 4 tháng
            $tong_tien = $don_gia * 4;

            // Tính ngày hết hạn (4 tháng sau ngày đăng ký)
            $ngay_hethan = date('Y-m-d', strtotime($ngay_dangky . ' +4 months'));

            // Cập nhật trạng thái thanh toán
            $sql_update = "UPDATE tbl_dstienktx SET trangthai = 'Đã thanh toán', ngay_thanhtoan = '$ngay_dong' WHERE id_sinhvien = '$id_sinhvien'";
            $query_update = mysqli_query($mysqli, $sql_update);
            
            if ($query_update) {
                $trangthai = 'Đã thanh toán'; // Trạng thái sau khi cập nhật
                $sql_insert = "INSERT INTO tbl_hdphong (id_dangky, ngay_dong, ngay_hethan, tong_tien, trangthai) VALUES ('$id_dangky', '$ngay_dong', '$ngay_hethan', '$tong_tien', '$trangthai')";
                $query_insert = mysqli_query($mysqli, $sql_insert);

                if ($query_insert) {
                    // Lấy id_hd vừa được chèn vào tbl_hdphong
                    $id_hd = mysqli_insert_id($mysqli);

                    // Xác định trạng thái cho tbl_theodoihd
                    $trangthai_theodoi = (strtotime($ngay_hethan) > time()) ? 'Còn Hạn' : 'Hết Hạn';

                    // Chèn vào bảng tbl_theodoihd
                    $sql_theodoihd = "INSERT INTO tbl_theodoihd (id_hd, trangthai) VALUES ('$id_hd', '$trangthai_theodoi')";
                    $query_theodoihd = mysqli_query($mysqli, $sql_theodoihd);
                    
                    if (!$query_theodoihd) {
                        echo "Có lỗi xảy ra khi chèn vào tbl_theodoihd: " . mysqli_error($mysqli);
                    }

                    echo "<script>alert('Thanh toán thành công');window.location.href = 'index.php?quanly=dangki';</script>";
                } else {
                    echo "Có lỗi xảy ra khi chèn vào tbl_hdphong: " . mysqli_error($mysqli);
                }
            } else {
                echo "Có lỗi xảy ra khi cập nhật trạng thái: " . mysqli_error($mysqli);
                exit();
            }
        } else {
            echo "Không tìm thấy thông tin đơn giá phòng.";
        }
    } else {
        echo "Không tìm thấy ngày đăng ký.";
    }
}
exit();
?>