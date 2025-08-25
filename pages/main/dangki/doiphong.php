<?php

$id_sinhvien = $_SESSION['id_sinhvien'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_phong_moi = $_POST['id_phong_moi'];
    $id_day = $_POST['id_day'];

    // Kiểm tra tính hợp lệ của id_phong_moi và id_day
    if (!empty($id_phong_moi) && is_numeric($id_phong_moi) && 
        !empty($id_day) && is_numeric($id_day)) {
        $stmt_check_request = $mysqli->prepare("SELECT COUNT(*) FROM tbl_doiphong WHERE id_sinhvien = ? AND trangthai = 'Đang chờ'");
        $stmt_check_request->bind_param("i", $id_sinhvien);
        $stmt_check_request->execute();
        $stmt_check_request->bind_result($count);
        $stmt_check_request->fetch();
        $stmt_check_request->close();

        if ($count > 0) {
            echo "<script>alert('Bạn đã có yêu cầu đổi phòng đang chờ duyệt. Vui lòng chờ trước khi gửi yêu cầu mới.'); window.location.href = 'index.php?quanly=dangki';</script>";
            exit();
        }
        $stmt_current_room = $mysqli->prepare("SELECT id_phong FROM tbl_dangky WHERE id_sinhvien = ?");
        $stmt_current_room->bind_param("i", $id_sinhvien);
        $stmt_current_room->execute();
        $stmt_current_room->bind_result($id_phong_hien_tai);
        $stmt_current_room->fetch();
        $stmt_current_room->close();

        $mysqli->begin_transaction();
        try {
            $stmt_decrement = $mysqli->prepare("UPDATE tbl_phong SET slsv = slsv - 1 WHERE id_phong = ?");
            $stmt_decrement->bind_param("i", $id_phong_hien_tai);
            $stmt_decrement->execute();
            $stmt_decrement->close();

            // Tăng số lượng sinh viên trong phòng mới
            $stmt_increment = $mysqli->prepare("UPDATE tbl_phong SET slsv = slsv + 1 WHERE id_phong = ?");
            $stmt_increment->bind_param("i", $id_phong_moi);
            $stmt_increment->execute();
            $stmt_increment->close();

            // Cập nhật dãy phòng cho sinh viên
            $stmt_update_room = $mysqli->prepare("UPDATE tbl_dangky SET id_phong = ?, id_day = ? WHERE id_sinhvien = ?");
            $stmt_update_room->bind_param("iii", $id_phong_moi, $id_day, $id_sinhvien);
            $stmt_update_room->execute();
            $stmt_update_room->close();

            // Thêm yêu cầu đổi phòng
            $stmt_request = $mysqli->prepare("INSERT INTO tbl_doiphong (id_phong, id_sinhvien, id_day, ngaydoiphong, trangthai) VALUES (?, ?, ?, NOW(), 'Đang chờ')");
            $stmt_request->bind_param("iii", $id_phong_moi, $id_sinhvien, $id_day);

            if ($stmt_request->execute()) {
                $mysqli->commit(); 
                echo "<script>alert('Yêu cầu đổi phòng đã được gửi. Vui lòng chờ admin xét duyệt.'); window.location.href = 'index.php?quanly=dangki';</script>";
                exit();
            } else {
                throw new Exception("Lỗi thêm thông tin vào bảng đổi phòng: " . $stmt_request->error);
            }

            $stmt_request->close();
        } catch (Exception $e) {
            $mysqli->rollback(); // Hoàn tác giao dịch nếu có lỗi
            echo "<script>alert('Lỗi: " . $e->getMessage() . "'); window.location.href = 'index.php?quanly=dangki';</script>";
            exit();
        }
    } else {
        echo "<script>alert('ID phòng hoặc dãy không hợp lệ.'); window.location.href = 'index.php?quanly=dangki';</script>";
        exit();
    }
} else {
    echo "<script>alert('Yêu cầu không hợp lệ.'); window.location.href = 'index.php?quanly=dangki';</script>";
    exit();
}

$mysqli->close(); // Đóng kết nối
?>