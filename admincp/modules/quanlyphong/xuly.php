<?php
include('../../config/config.php');

// Thêm phòng
if (isset($_POST['themphong'])) {
    // Lấy dữ liệu từ POST
    $tenphong = isset($_POST['tenphong']) ? mysqli_real_escape_string($mysqli, $_POST['tenphong']) : '';
    $loaiphong = isset($_POST['loaiphong']) ? mysqli_real_escape_string($mysqli, $_POST['loaiphong']) : '';
    $day = isset($_POST['day']) ? mysqli_real_escape_string($mysqli, $_POST['day']) : '';
    $khu = isset($_POST['khu']) ? mysqli_real_escape_string($mysqli, $_POST['khu']) : '';
    $quydinh = isset($_POST['quydinh']) ? mysqli_real_escape_string($mysqli, $_POST['quydinh']) : '';
    $dongia = isset($_POST['dongia']) ? mysqli_real_escape_string($mysqli, $_POST['dongia']) : '';
    $succhua = isset($_POST['succhua']) ? mysqli_real_escape_string($mysqli, $_POST['succhua']) : '';
    $soluong = isset($_POST['soluong']) ? mysqli_real_escape_string($mysqli, $_POST['soluong']) : '';

    // Xử lý hình ảnh
    if (isset($_FILES['hinhanh']) && $_FILES['hinhanh']['error'] === UPLOAD_ERR_OK) {
        $hinhanh = $_FILES['hinhanh']['name'];
        $hinhanh_tmp = $_FILES['hinhanh']['tmp_name'];
        $hinhanh = time() . "_" . $hinhanh; // Đổi tên hình ảnh

        // Thêm phòng vào cơ sở dữ liệu
        $sql_them = "INSERT INTO tbl_phong (tenphong, id_loaiphong, hinhanh, id_day, id_khu,id_qd ,dongia, succhua, slsv) 
                    VALUES ('$tenphong', '$loaiphong', '$hinhanh', '$day', '$khu', '$quydinh','$dongia', '$succhua', '$soluong')";

        if (mysqli_query($mysqli, $sql_them)) {
            move_uploaded_file($hinhanh_tmp, 'uploads/' . $hinhanh);
            header('Location: ../../index.php?action=quanlyphong&query=them');
        } else {
            echo "Lỗi: " . mysqli_error($mysqli);
        }
    } else {
        echo "Lỗi khi tải lên tệp: " . $_FILES['hinhanh']['error'];
    }
}

// Sửa phong
elseif (isset($_POST['suaphong'])) {
    // Lấy dữ liệu từ POST
    $tenphong = $_POST['tenphong'];
    $loaiphong = $_POST['loaiphong'];
    $day = $_POST['day'];
    $khu = $_POST['khu'];
    $quydinh = $_POST['quydinh'];
    $dongia = $_POST['dongia'];
    $succhua = $_POST['succhua'];
    $soluong = $_POST['soluong'];

    // Kiểm tra ID phòng
    if (isset($_GET['id_phong'])) {
        $id_phong = $_GET['id_phong'];

        // Lấy tên ảnh cũ từ cơ sở dữ liệu
        $result = mysqli_query($mysqli, "SELECT hinhanh FROM tbl_phong WHERE id_phong = '$id_phong'");
        $row = mysqli_fetch_assoc($result);
        $hinhanh_cu = $row['hinhanh'];
    } else {
        echo "ID phòng không hợp lệ.";
        exit;
    }

    // Xử lý tải lên tệp
    if (isset($_FILES['hinhanh']) && $_FILES['hinhanh']['error'] === UPLOAD_ERR_OK) {
        $hinhanh_tmp = $_FILES['hinhanh']['tmp_name'];
        $hinhanh = time() . "_" . $_FILES['hinhanh']['name']; // Đổi tên hình ảnh mới

        // Xóa ảnh cũ nếu có
        if (!empty($hinhanh_cu)) {
            $file_path = 'uploads/' . $hinhanh_cu;
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }
        move_uploaded_file($hinhanh_tmp, 'uploads/' . $hinhanh);

        $sql_sua = "UPDATE tbl_phong SET 
            tenphong = '$tenphong',
            id_loaiphong = '$loaiphong',
            id_day = '$day',
            id_khu = '$khu',
            dongia = '$dongia',
            succhua = '$succhua',
            slsv = '$soluong',
            id_qd = '$quydinh',
            hinhanh = '$hinhanh'
            WHERE id_phong = '$id_phong'";
    } else {
        // Nếu không có tệp mới, chỉ cập nhật các trường khác
        $sql_sua = "UPDATE tbl_phong SET 
            tenphong = '$tenphong',
            id_loaiphong = '$loaiphong',
            id_day = '$day',
            id_khu = '$khu',
            dongia = '$dongia',
            succhua = '$succhua',
            slsv = '$soluong',
            id_qd = '$quydinh'
            WHERE id_phong = '$id_phong'";

        // Xóa ảnh cũ nếu có
        if (!empty($hinhanh_cu)) {
            $file_path = 'uploads/' . $hinhanh_cu;
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }
    }

    // Thực hiện truy vấn
    if (mysqli_query($mysqli, $sql_sua)) {
        header('Location: ../../index.php?action=quanlyphong&query=them');
    } else {
        echo "Lỗi: " . mysqli_error($mysqli);
    }
}
    // Xóa sản phẩm
else {
    // Kiểm tra xem có ID sản phẩm trong GET hay không
    if (isset($_GET['id_phong'])) {
        $id = $_GET['id_phong'];
        // Kiểm tra ID
        $sql = "SELECT * FROM tbl_phong WHERE id_phong = '$id' LIMIT 1";
        $query = mysqli_query($mysqli, $sql);
        if (mysqli_num_rows($query) > 0) {
            while ($row = mysqli_fetch_array($query)) {
                unlink('uploads/' . $row['hinhanh']);
            }
            // Xóa sản phẩm
            $sql_xoa = "DELETE FROM tbl_phong WHERE id_phong = '$id'";
            if (mysqli_query($mysqli, $sql_xoa)) {
                header('Location: ../../index.php?action=quanlyphong&query=them');
            } else {
                echo "Lỗi: " . mysqli_error($mysqli);
            }
        } else {
            echo "Không tìm thấy phòng với ID: $id.";
        }
    } else {
        echo "ID phòng không được xác định.";
    }
}
