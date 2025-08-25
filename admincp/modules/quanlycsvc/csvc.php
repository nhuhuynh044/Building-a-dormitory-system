<?php
$status_filter = isset($_POST['status']) ? $_POST['status'] : 'all';
$sql_ds = "
SELECT csvc.*, sv.hoten, p.tenphong, d.tenday 
FROM tbl_csvc csvc
LEFT JOIN tbl_sinhvien sv ON csvc.id_sinhvien = sv.id_sinhvien
LEFT JOIN tbl_phong p ON csvc.id_phong = p.id_phong
LEFT JOIN tbl_day d ON p.id_day = d.id_day"; // Thêm LEFT JOIN với bảng dãy
if ($status_filter !== 'all') {
    $sql_ds .= " WHERE csvc.trang_thai = '$status_filter'";
}
$query_ds = mysqli_query($mysqli, $sql_ds);
?>

<div class="container-fluid">
    <div class="title-csvc">
        <h3>Thông tin sửa chữa cơ sở vật chất</h3>
    </div>

    <form method="POST" action="" class="filter-form">
        <label for="status" class="filter-label">Chọn trạng thái:</label>
        <select name="status" id="status" class="filter-select" onchange="this.form.submit()">
            <option value="all" <?php echo ($status_filter == 'all' ? 'selected' : ''); ?>>Tất cả</option>
            <option value="Chưa xử lý" <?php echo ($status_filter == 'Chưa xử lý' ? 'selected' : ''); ?>>Chưa xử lý</option>
            <option value="Đã xử lý" <?php echo ($status_filter == 'Đã xử lý' ? 'selected' : ''); ?>>Đã xử lý</option>
        </select>
    </form>

    <table class="table-csvc">
        <thead>
            <tr>
                <th class="csvc-th" scope="col">Chi tiết yêu cầu</th>
                <th class="csvc-th" scope="col">Họ và Tên</th>
                <th class="csvc-th" scope="col">Tên Phòng</th>
                <th class="csvc-th" scope="col">Tên Dãy</th>
                <th class="csvc-th" scope="col">Ngày đăng ký</th>
                <th class="csvc-th" scope="col">Trạng thái</th>
                <th class="csvc-th" scope="col">Quản Lý</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($row_ds = mysqli_fetch_assoc($query_ds)) {
            ?>
                <tr>
                    <td class="csvc-td"><?php echo htmlspecialchars($row_ds['chitiet']); ?></td>
                    <td class="csvc-td"><?php echo htmlspecialchars($row_ds['hoten']); ?></td>
                    <td class="csvc-td"><?php echo htmlspecialchars($row_ds['tenphong']); ?></td>
                    <td class="csvc-td"><?php echo htmlspecialchars($row_ds['tenday']); ?></td>
                    <td class="csvc-td"><?php echo date('d/m/Y', strtotime($row_ds['ngaydangki'])); ?></td>
                    <td class="csvc-td"><?php echo htmlspecialchars($row_ds['trang_thai']); ?></td>
                    <td class="csvc-td">
                        <a href="modules/quanlycsvc/xuly_csvc.php?id=<?php echo $row_ds['id_csvc']; ?>" class="btn-duyet">Duyệt</a>
                    </td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</div>