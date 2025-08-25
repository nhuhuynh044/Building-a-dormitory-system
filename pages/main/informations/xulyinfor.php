<?php
include('../../../config/sd.php');
if (isset($_POST['capnhat'])) { 
    $diachi = $_POST['diachi'];
    $sdt = $_POST['sdt'];
    $id_sinhvien = $_POST['id_sinhvien'];

    if ($mysqli) {
        $sql_update = "UPDATE tbl_sinhvien SET 
            diachi = '$diachi',
            sdt = '$sdt'
            WHERE id_sinhvien = '$id_sinhvien'";

        if (mysqli_query($mysqli, $sql_update)) {
            header('Location: ../../../index.php?quanly=thongtinsv&id_sinhvien=' . $id_sinhvien);
            exit; 
        } else {
            echo "Lỗi: " . mysqli_error($mysqli);
        }
    } else {
        echo "Không thể kết nối tới cơ sở dữ liệu.";
    }
}elseif (isset($_POST['thoat'])) {
    header('Location: ../../../index.php?quanly=thongtinsv');
    exit;
}
?>