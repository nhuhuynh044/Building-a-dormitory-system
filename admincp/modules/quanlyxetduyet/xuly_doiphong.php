<?php
include("../../config/config.php"); // Kết nối cơ sở dữ liệu

if (!$mysqli) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}

if (isset($_GET['id_doiphong']) && isset($_GET['action'])) {
    $id_doiphong = filter_var($_GET['id_doiphong'], FILTER_VALIDATE_INT);
    $action = $_GET['action'];

    if ($action == 'approve' || $action == 'reject') {
        $new_status = ($action == 'approve') ? 'Được duyệt' : 'Từ chối';

        // Cập nhật trạng thái trong tbl_doiphong
        $stmt = $mysqli->prepare("UPDATE tbl_doiphong SET trangthai = ? WHERE id_doiphong = ?");
        $stmt->bind_param("si", $new_status, $id_doiphong);

        if ($stmt->execute()) {
            // Nếu duyệt, cập nhật lại tbl_dangky với id_phong mới
            if ($action == 'approve') {
                // Lấy thông tin phòng mới từ tbl_doiphong
                $stmt_select = $mysqli->prepare("SELECT id_phong, id_sinhvien FROM tbl_doiphong WHERE id_doiphong = ?");
                $stmt_select->bind_param("i", $id_doiphong);
                $stmt_select->execute();
                $result = $stmt_select->get_result();

                if ($result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $id_phong_moi = $row['id_phong'];
                    $id_sinhvien = $row['id_sinhvien'];

                    // Cập nhật tbl_dangky với id_phong mới
                    $stmt_update_dangky = $mysqli->prepare("UPDATE tbl_dangky SET id_phong = ? WHERE id_sinhvien = ? AND trang_thai = 'Được Duyệt'");
                    $stmt_update_dangky->bind_param("ii", $id_phong_moi, $id_sinhvien);
                    $stmt_update_dangky->execute();
                    $stmt_update_dangky->close();
                }
                $stmt_select->close();
            }

            header("Location: ../../index.php?action=quanlyxetduyet&query=doiphong");
            exit();
        } else {
            echo "Lỗi: " . $stmt->error;
        }

        $stmt->close();
    } else {
        header("Location: ../../index.php?action=quanlyxetduyet&query=doiphong");
        exit();
    }
} else {
    header("Location: ../../index.php?action=quanlyxetduyet&query=doiphong&status=missing_params");
    exit();
}

$mysqli->close();
?>