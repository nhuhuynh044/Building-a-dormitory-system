<?php
$status_filter = isset($_POST['status']) ? $_POST['status'] : '';
$sql_traphong = "SELECT tp.id_traphong, s.hoten, p.tenphong, d.tenday, tp.ngaytraphong, tp.trangthai
FROM tbl_traphong tp
JOIN tbl_sinhvien s ON tp.id_sinhvien = s.id_sinhvien
JOIN tbl_phong p ON tp.id_phong = p.id_phong
JOIN tbl_day d ON tp.id_day = d.id_day";

// Thêm điều kiện lọc nếu có
if ($status_filter) {
    $sql_traphong .= " WHERE tp.trangthai = '$status_filter'";
}

$sql_traphong .= " ORDER BY tp.ngaytraphong DESC"; // Sắp xếp theo ngày trả phòng

$query_traphong = mysqli_query($mysqli, $sql_traphong);
?>
<div class="xetduyet">
    <p class="title">Quản Lý Xét Duyệt Trả Phòng</p>
    <form class="filter-container" action="" method="post">
        <select name="status" class="status-filter">
            <option value="">Tất cả</option>
            <option value="Đã duyệt" <?php echo ($status_filter == 'Đã duyệt') ? 'selected' : ''; ?>>Đã Duyệt</option>
            <option value="Đang chờ duyệt" <?php echo ($status_filter == 'Đang chờ duyệt') ? 'selected' : ''; ?>>Đang Chờ Duyệt</option>
        </select>
        <button class="filter-button" type="submit">Lọc</button>
    </form>
    <table class="registration-table">
        <tr class="table-header">
            <th>ID Trả Phòng</th>
            <th>Họ Tên</th>
            <th>Tên Phòng</th>
            <th>Tên Dãy</th>
            <th>Ngày Trả Phòng</th>
            <th>Trạng Thái</th>
            <th>Quản Lý</th>
        </tr>
        <?php while ($row = mysqli_fetch_array($query_traphong)) { ?>
            <tr>
                <td><?php echo $row['id_traphong']; ?></td>
                <td><?php echo htmlspecialchars($row['hoten']); ?></td>
                <td><?php echo htmlspecialchars($row['tenphong']); ?></td>
                <td><?php echo htmlspecialchars($row['tenday']); ?></td>
                <td><?php echo date("d/m/Y", strtotime($row['ngaytraphong'])); ?></td>
                <td><?php echo htmlspecialchars($row['trangthai']); ?></td>
                <td>
                    <div class="btn-quanly">
                        <a href="modules/quanlyxetduyet/xuly_traphong.php?id_traphong=<?php echo $row['id_traphong']; ?>&action=approve" class="btn-approve">Duyệt</a>
                    </div>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>