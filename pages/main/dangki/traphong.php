<?php
if (isset($_POST['id_dangky'])) {
    $id_dangky = $_POST['id_dangky'];

    // Kiểm tra xem sinh viên đã có yêu cầu trả phòng nào chưa
    $stmt_check_request = $mysqli->prepare("SELECT COUNT(*) FROM tbl_traphong WHERE id_sinhvien = (SELECT id_sinhvien FROM tbl_dangky WHERE id_dangky = ?) AND trangthai = 'Đang chờ duyệt'");
    $stmt_check_request->bind_param("i", $id_dangky);
    $stmt_check_request->execute();
    $stmt_check_request->bind_result($count);
    $stmt_check_request->fetch();
    $stmt_check_request->close();

    if ($count > 0) {
        echo "<script>alert('Bạn đã có yêu cầu trả phòng đang chờ duyệt. Vui lòng chờ trước khi gửi yêu cầu mới.'); window.location.href = 'index.php?quanly=dangki';</script>";
        exit();
    }

    // Thực hiện truy vấn để lấy id_phong, id_sinhvien và id_day từ tbl_dangky
    $query_id_phong = "SELECT id_phong, id_sinhvien, id_day FROM tbl_dangky WHERE id_dangky = ?";
    $stmt_id = $mysqli->prepare($query_id_phong);
    $stmt_id->bind_param("i", $id_dangky);
    $stmt_id->execute();
    $result_id_phong = $stmt_id->get_result();

    if ($row = $result_id_phong->fetch_assoc()) {
        $id_phong = $row['id_phong'];
        $id_sinhvien = $row['id_sinhvien'];
        $id_day = $row['id_day'];
        
        // Thêm yêu cầu trả phòng vào tbl_traphong
        $query_insert_traphong = "INSERT INTO tbl_traphong (id_sinhvien, id_phong, id_day, ngaytraphong, trangthai) VALUES (?, ?, ?, NOW(), 'Đang chờ duyệt')";
        $stmt_insert_traphong = $mysqli->prepare($query_insert_traphong);
        $stmt_insert_traphong->bind_param("iii", $id_sinhvien, $id_phong, $id_day);

        if ($stmt_insert_traphong->execute()) {
            echo "<script>alert('Yêu cầu trả phòng đã được gửi, chờ admin duyệt.'); window.location.href = 'index.php?quanly=dangki';</script>";
            exit();
        } else {
            echo "<script>alert('Có lỗi xảy ra khi ghi thông tin trả phòng: " . $stmt_insert_traphong->error . "'); window.location.href = 'index.php?quanly=dangki';</script>";
        }
    } else {
        echo "<script>alert('Không tìm thấy phòng tương ứng với ID đăng ký.'); window.location.href = 'index.php?quanly=dangki';</script>";
    }

    $stmt_id->close();
} else {
    echo "<script>alert('Không có ID đăng ký được gửi.'); window.location.href = 'index.php?quanly=dangki';</script>";
}

$mysqli->close();
?>