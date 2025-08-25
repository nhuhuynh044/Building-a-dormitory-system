<?php
if (isset($_GET['id_day'])) {
    $id_day = $_GET['id_day'];
    // Lấy giới tính của sinh viên
    session_start();
    $id_sinhvien = $_SESSION['id_sinhvien'];
    $query_gioitinh = mysqli_query($mysqli, "SELECT gioitinh FROM tbl_sinhvien WHERE id_sinhvien = '$id_sinhvien'");
    $row_gioitinh = mysqli_fetch_assoc($query_gioitinh);
    $gioitinh_sinhvien = $row_gioitinh['gioitinh'];

    // Xác định loại phòng dựa trên giới tính
    $loai_phong = ($gioitinh_sinhvien === 'Nam') ? 'Nam' : 'Nữ';

    // Truy vấn danh sách phòng trong dãy đã chọn
    $query_phong = mysqli_query($mysqli, "
    SELECT * 
    FROM tbl_phong p
    JOIN tbl_loaiphong l ON p.id_loaiphong = l.id_loaiphong
    WHERE succhua > slsv AND l.tenloaiphong = '$loai_phong' AND p.id_day = '$id_day'
");

    if (mysqli_num_rows($query_phong) == 0) {
        echo '<option value="">Không có phòng nào phù hợp</option>';
    } else {
        while ($phong_row = mysqli_fetch_assoc($query_phong)) {
            echo '<option value="' . $phong_row['id_phong'] . '">' . $phong_row['tenphong'] . '</option>';
        }
    }
}
