<?php
include("../../config/config.php"); // Kết nối cơ sở dữ liệu

if (!$mysqli) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}

if (isset($_GET['action']) && $_GET['action'] == 'approve') {
    $id_traphong = $_GET['id_traphong'];
    
    // Cập nhật trạng thái thành đã duyệt
    $query_update = "UPDATE tbl_traphong SET trangthai = 'Đã duyệt' WHERE id_traphong = ?";
    $stmt_update = $mysqli->prepare($query_update);
    $stmt_update->bind_param("i", $id_traphong);
    
    if ($stmt_update->execute()) {
        // Lấy id_phong tương ứng
        $query_phong = "SELECT id_phong FROM tbl_traphong WHERE id_traphong = ?";
        $stmt_phong = $mysqli->prepare($query_phong);
        $stmt_phong->bind_param("i", $id_traphong);
        $stmt_phong->execute();
        $result_phong = $stmt_phong->get_result();
        $row_phong = $result_phong->fetch_assoc();
        $id_phong = $row_phong['id_phong'];

        // Thực hiện xóa đăng ký
        $query_delete = "DELETE FROM tbl_dangky WHERE id_phong = ?";
        $stmt_delete = $mysqli->prepare($query_delete);
        $stmt_delete->bind_param("i", $id_phong);
        $stmt_delete->execute();

        // Giảm slsv của phòng đó
        $query_update_slsv = "UPDATE tbl_phong SET slsv = slsv - 1 WHERE id_phong = ?";
        $stmt_update_slsv = $mysqli->prepare($query_update_slsv);
        $stmt_update_slsv->bind_param("i", $id_phong);
        $stmt_update_slsv->execute();

        echo "Yêu cầu đã được duyệt và phòng đã được xóa.";
        header("Location: ../../index.php?action=quanlyxetduyet&query=traphong");
        exit();
    } else {
        echo "Có lỗi xảy ra khi duyệt yêu cầu: " . $stmt_update->error;
    }
}

$mysqli->close();
?>