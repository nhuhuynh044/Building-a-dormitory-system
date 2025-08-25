<?php
include('../../config/config.php');

// Thêm thông tin điện nước
if (isset($_POST['themdienuoc'])) {
    // Lấy dữ liệu từ POST
    $phong = isset($_POST['tenphong']) ? mysqli_real_escape_string($mysqli, $_POST['tenphong']) : '';
    $thang = isset($_POST['thang']) ? mysqli_real_escape_string($mysqli, $_POST['thang']) : '';
    $chiso_dien = isset($_POST['chiso_dien']) ? mysqli_real_escape_string($mysqli, $_POST['chiso_dien']) : '';
    $chiso_dien_cu = isset($_POST['chiso_dien_cu']) ? mysqli_real_escape_string($mysqli, $_POST['chiso_dien_cu']) : '';
    $chiso_nuoc = isset($_POST['chiso_nuoc']) ? mysqli_real_escape_string($mysqli, $_POST['chiso_nuoc']) : '';
    $chiso_nuoc_cu = isset($_POST['chiso_nuoc_cu']) ? mysqli_real_escape_string($mysqli, $_POST['chiso_nuoc_cu']) : '';
    $giadien = isset($_POST['giadien']) ? mysqli_real_escape_string($mysqli, $_POST['giadien']) : '';
    $gianuoc = isset($_POST['gianuoc']) ? mysqli_real_escape_string($mysqli, $_POST['gianuoc']) : '';

    // Thêm thông tin điện nước vào cơ sở dữ liệu
    $sql_them = "INSERT INTO tbl_diennuoc (id_phong,thang, chiso_dien, chiso_dien_cu, chiso_nuoc, chiso_nuoc_cu, giadien, gianuoc,trangthai) 
                VALUES ('$phong','$thang','$chiso_dien', '$chiso_dien_cu', '$chiso_nuoc', '$chiso_nuoc_cu', '$giadien', '$gianuoc','Chưa thanh toán')";

    if (mysqli_query($mysqli, $sql_them)) {
        header('Location: ../../index.php?action=quanlydiennuoc&query=themdiennuoc');
    } else {
        echo "Lỗi: " . mysqli_error($mysqli);
    }
}

// Sửa thông tin điện nước
elseif (isset($_POST['suadienuoc'])) {
    // Lấy dữ liệu từ POST
    $phong = $_POST['tenphong'];
    $thang = $_POST['thang'];
    $chiso_dien = $_POST['chiso_dien'];
    $chiso_dien_cu = $_POST['chiso_dien_cu'];
    $chiso_nuoc = $_POST['chiso_nuoc'];
    $chiso_nuoc_cu = $_POST['chiso_nuoc_cu'];
    $giadien = $_POST['giadien'];
    $gianuoc = $_POST['gianuoc'];

    // Kiểm tra ID điện nước
    if (isset($_GET['id_diennuoc'])) {
        $id_diennuoc = $_GET['id_diennuoc'];

        // Cập nhật thông tin điện nước
        $sql_sua = "UPDATE tbl_diennuoc SET 
            id_phong = '$phong',
            thang='$thang',
            chiso_dien = '$chiso_dien',
            chiso_dien_cu = '$chiso_dien_cu',
            chiso_nuoc = '$chiso_nuoc',
            chiso_nuoc_cu = '$chiso_nuoc_cu',
            giadien = '$giadien',
            gianuoc = '$gianuoc'
            WHERE id_diennuoc = '$id_diennuoc'";

        // Thực hiện truy vấn
        if (mysqli_query($mysqli, $sql_sua)) {
            header('Location: ../../index.php?action=quanlydiennuoc&query=themdiennuoc');
        } else {
            echo "Lỗi: " . mysqli_error($mysqli);
        }
    } else {
        echo "ID điện nước không hợp lệ.";
        exit;
    }
}

// Xóa thông tin điện nước
else {
    // Kiểm tra xem có ID điện nước trong GET hay không
    if (isset($_GET['id_diennuoc'])) {
        $id = $_GET['id_diennuoc'];
        // Xóa thông tin điện nước
        $sql_xoa = "DELETE FROM tbl_diennuoc WHERE id_diennuoc = '$id'";
        if (mysqli_query($mysqli, $sql_xoa)) {
            header('Location: ../../index.php?action=quanlydiennuoc&query=themdiennuoc');
        } else {
            echo "Lỗi: " . mysqli_error($mysqli);
        }
    } else {
        echo "ID điện nước không được xác định.";
    }
}
?>