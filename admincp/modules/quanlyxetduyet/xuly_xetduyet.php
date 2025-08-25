<?php
// Kết nối đến cơ sở dữ liệu
include('../../config/config.php');

// Lấy ID đăng ký và hành động từ URL
$id_dangky = isset($_GET['id_dangky']) ? intval($_GET['id_dangky']) : 0;
$action = isset($_GET['action']) ? $_GET['action'] : '';

// Kiểm tra hành động là "approve"
if ($action === 'approve' && $id_dangky > 0) {
    // Cập nhật trạng thái đăng ký
    $update_sql = "UPDATE tbl_dangky SET trang_thai = 'Được duyệt' WHERE id_dangky = $id_dangky";
    
    if (mysqli_query($mysqli, $update_sql)) {
        // Lấy ID phòng từ đăng ký
        $room_query = "SELECT id_phong FROM tbl_dangky WHERE id_dangky = $id_dangky";
        $room_result = mysqli_query($mysqli, $room_query);
        
        if ($room_result && mysqli_num_rows($room_result) > 0) {
            $room_row = mysqli_fetch_assoc($room_result);
            $id_phong = $room_row['id_phong'];

            // Cập nhật số lượng sinh viên trong phòng
            $increment_sql = "UPDATE tbl_phong SET slsv = slsv + 1 WHERE id_phong = $id_phong";
            if (!mysqli_query($mysqli, $increment_sql)) {
                echo "Lỗi khi cập nhật số lượng sinh viên: " . mysqli_error($mysqli);
            }
        }

        // Chuyển hướng trở lại trang quản lý
        header("Location: ../../index.php?action=quanlyxetduyet&query=xetduyet");
        exit();
    } else {
        echo "Lỗi khi cập nhật trạng thái: " . mysqli_error($mysqli);
    }
} else {
    // Nếu không có hành động hoặc ID không hợp lệ
    echo "Yêu cầu không hợp lệ.";
}
?>