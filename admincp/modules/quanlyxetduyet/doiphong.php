<?php
$status_filter = isset($_POST['status']) ? $_POST['status'] : '';
$sql_doiphong = "SELECT dp.id_doiphong, s.hoten, p.tenphong, d.tenday, dp.ngaydoiphong, dp.trangthai
FROM tbl_doiphong dp
JOIN tbl_sinhvien s ON dp.id_sinhvien = s.id_sinhvien
JOIN tbl_phong p ON dp.id_phong = p.id_phong
JOIN tbl_day d ON dp.id_day = d.id_day";

// Thêm điều kiện lọc nếu có
if ($status_filter) {
    $sql_doiphong .= " WHERE dp.trangthai = '$status_filter'";
}

$sql_doiphong .= " ORDER BY dp.ngaydoiphong DESC"; // Sắp xếp theo ngày đổi phòng

$query_doiphong = mysqli_query($mysqli, $sql_doiphong);
?>
<div class="xetduyet">
    <p class="title">Quản Lý Xét Duyệt Đổi Phòng</p>
    <form class="filter-container" action="" method="post">
        <select name="status" class="status-filter">
            <option value="">Tất cả</option>
            <option value="Được duyệt" <?php echo ($status_filter == 'Được duyệt') ? 'selected' : ''; ?>>Đã Duyệt</option>
            <option value="Đang chờ" <?php echo ($status_filter == 'Đang chờ') ? 'selected' : ''; ?>>Đang Chờ</option>
        </select>
        <button class="filter-button" type="submit">Lọc</button>
    </form>
    <table class="registration-table">
        <tr class="table-header">
            <th>ID Đổi Phòng</th>
            <th>Họ Tên</th>
            <th>Tên Phòng</th>
            <th>Tên Dãy</th>
            <th>Ngày Đổi Phòng</th>
            <th>Trạng Thái</th>
            <th>Quản Lý</th>
        </tr>
        <?php while ($row = mysqli_fetch_array($query_doiphong)) { ?>
            <tr>
                <td><?php echo $row['id_doiphong']; ?></td>
                <td><?php echo htmlspecialchars($row['hoten']); ?></td>
                <td><?php echo htmlspecialchars($row['tenphong']); ?></td>
                <td><?php echo htmlspecialchars($row['tenday']); ?></td>
                <td><?php echo date("d/m/Y", strtotime($row['ngaydoiphong'])); ?></td>
                <td><?php echo htmlspecialchars($row['trangthai']); ?></td>
                <td>
                    <div class="btn-quanly">
                        <a href="modules/quanlyxetduyet/xuly_doiphong.php?id_doiphong=<?php echo $row['id_doiphong']; ?>&action=approve" class="btn-approve">Duyệt</a>
                    </div>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>