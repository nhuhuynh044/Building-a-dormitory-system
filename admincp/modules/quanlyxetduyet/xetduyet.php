<?php
// Kiểm tra xem có bộ lọc trạng thái nào được áp dụng không
$status_filter = isset($_POST['status']) ? $_POST['status'] : '';

// Sửa đổi truy vấn SQL dựa trên trạng thái đã chọn
$sql = "SELECT dk.id_dangky, s.hoten, p.tenphong, dk.ngay_dangky, dk.trang_thai, d.tenday
        FROM tbl_dangky dk
        JOIN tbl_sinhvien s ON dk.id_sinhvien = s.id_sinhvien
        JOIN tbl_phong p ON dk.id_phong = p.id_phong
        JOIN tbl_day d ON dk.id_day = d.id_day";

if ($status_filter) {
    $sql .= " WHERE dk.trang_thai = '$status_filter'";
}

$sql .= " ORDER BY dk.ngay_dangky DESC";

$query = mysqli_query($mysqli, $sql);
?>
<div class="xetduyet">
    <p class="title">Quản Lý Xét Duyệt Đăng Ký</p>
    <form class="filter-container" action="" method="post">
        <select name="status" class="status-filter">
            <option value="">Tất cả</option>
            <option value="Được duyệt" <?php echo ($status_filter == 'Được duyệt') ? 'selected' : ''; ?>>Được Duyệt</option>
            <option value="Đang chờ" <?php echo ($status_filter == 'Đang chờ') ? 'selected' : ''; ?>>Chờ Duyệt</option>
        </select>
        <button class="filter-button" type="submit">Lọc</button>
        <?php if ($status_filter == 'Đang chờ'): ?>
            <button class="approve-all-button" type="submit" name="approve_all">Duyệt Tất Cả</button>
        <?php endif; ?>
    </form>
    <table class="registration-table">
        <tr class="table-header">
            <th>ID Đăng Ký</th>
            <th>Họ Tên Sinh Viên</th>
            <th>Tên Phòng</th>
            <th>Tên Dãy</th>
            <th>Ngày Đăng Ký</th>
            <th>Trạng Thái</th>
            <th>Quản Lý</th>
        </tr>
        <?php while ($row = mysqli_fetch_array($query)) { ?>
            <tr>
                <td><?php echo $row['id_dangky']; ?></td>
                <td><?php echo htmlspecialchars($row['hoten']); ?></td>
                <td><?php echo htmlspecialchars($row['tenphong']); ?></td>
                <td><?php echo htmlspecialchars($row['tenday']); ?></td>
                <td><?php echo date("d/m/Y H:i:s", strtotime($row['ngay_dangky'])); ?></td>
                <td><?php echo htmlspecialchars($row['trang_thai']); ?></td>
                <td>
                    <div class="btn-quanly">
                        <a href="modules/quanlyxetduyet/xuly_xetduyet.php?id_dangky=<?php echo $row['id_dangky']; ?>&action=approve" class="btn-approve">Duyệt</a>
                    </div>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>

<?php
// Xử lý yêu cầu duyệt tất cả
if (isset($_POST['approve_all'])) {
    // Lấy tất cả ID phòng từ các yêu cầu đang chờ
    $room_query = "SELECT id_phong, COUNT(*) AS count FROM tbl_dangky WHERE trang_thai = 'Đang chờ' GROUP BY id_phong";
    $room_result = mysqli_query($mysqli, $room_query);

    if ($room_result) {
        // Duyệt qua từng phòng và cập nhật số lượng sinh viên
        while ($room_row = mysqli_fetch_assoc($room_result)) {
            $id_phong = $room_row['id_phong'];
            $count = $room_row['count'];
            
            // Cập nhật số lượng sinh viên trong phòng
            $increment_sql = "UPDATE tbl_phong SET slsv = slsv + $count WHERE id_phong = $id_phong";
            mysqli_query($mysqli, $increment_sql);
        }
        
        // Cập nhật trạng thái tất cả các yêu cầu
        $approve_sql = "UPDATE tbl_dangky SET trang_thai = 'Được duyệt' WHERE trang_thai = 'Đang chờ'";
        if (mysqli_query($mysqli, $approve_sql)) {
            echo "Đã duyệt tất cả yêu cầu chờ và cập nhật số lượng sinh viên trong phòng.";
        } else {
            echo "Lỗi khi duyệt tất cả yêu cầu: " . mysqli_error($mysqli);
        }
    } else {
        echo "Lỗi khi lấy thông tin phòng: " . mysqli_error($mysqli);
    }
}
?>