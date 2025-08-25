<?php
// Câu truy vấn để lấy dữ liệu từ bảng tbl_dienuoc
$sql_lietke_dienuoc = "
    SELECT 
        d.id_diennuoc,
        p.tenphong AS 'Ten Phong',
        d.thang,
        d.chiso_dien,
        d.chiso_dien_cu,
        d.chiso_nuoc,
        d.chiso_nuoc_cu,
        d.giadien,
        d.gianuoc,
        d.trangthai
    FROM tbl_diennuoc d
    JOIN tbl_phong p ON d.id_phong = p.id_phong
    ORDER BY d.id_diennuoc DESC
";
$query_lietke_dienuoc = mysqli_query($mysqli, $sql_lietke_dienuoc);
?>
<div class="lietke-diennuoc">
    <p class="title-lietke-diennuoc">Liệt kê điện nước</p>
    <table class="product-table-diennuoc">
        <tr class="table-header-diennuoc">
            <th class="table-cell-header">ID</th>
            <th class="table-cell-header">Tên Phòng</th>
            <th class="table-cell-header">Tháng</th>
            <th class="table-cell-header">Chỉ Số Điện</th>
            <th class="table-cell-header">Chỉ Số Điện Cũ</th>
            <th class="table-cell-header">Chỉ Số Nước</th>
            <th class="table-cell-header">Chỉ Số Nước Cũ</th>
            <th class="table-cell-header">Giá Điện</th>
            <th class="table-cell-header">Giá Nước</th>
            <th class="table-cell-header">Trạng Thái</th>
            <th class="table-cell-header">Quản Lý</th>
        </tr>
        <?php
        $i = 0;
        while ($row = mysqli_fetch_array($query_lietke_dienuoc)) {
            $i++;
        ?>
        <tr class="table-row-diennuoc">
            <td class="table-cell-diennuoc"><?php echo $i ?></td>
            <td class="table-cell-diennuoc"><?php echo htmlspecialchars($row['Ten Phong']) ?></td>
            <td class="table-cell-diennuoc"><?php echo htmlspecialchars($row['thang']) ?></td>
            <td class="table-cell-diennuoc"><?php echo htmlspecialchars($row['chiso_dien']) ?></td>
            <td class="table-cell-diennuoc"><?php echo htmlspecialchars($row['chiso_dien_cu']) ?></td>
            <td class="table-cell-diennuoc"><?php echo htmlspecialchars($row['chiso_nuoc']) ?></td>
            <td class="table-cell-diennuoc"><?php echo htmlspecialchars($row['chiso_nuoc_cu']) ?></td>
            <td class="table-cell-diennuoc"><?php echo number_format($row['giadien'], 0, ',', '.') ?> VNĐ</td>
            <td class="table-cell-diennuoc"><?php echo number_format($row['gianuoc'], 0, ',', '.') ?> VNĐ</td>
            <td class="table-cell-diennuoc"><?php echo htmlspecialchars($row['trangthai']) ?></td>
            <td class="table-cell-diennuoc">
                <a href="modules/quanlydiennuoc/xulydiennuoc.php?id_diennuoc=<?php echo $row['id_diennuoc'] ?>" class="delete-link-diennuoc">Xóa</a> | 
                <a href="?action=quanlydiennuoc&query=sua&id_diennuoc=<?php echo $row['id_diennuoc']?>" class="edit-link-diennuoc">Sửa</a>
            </td>
        </tr>
        <?php
        }
        ?>
    </table>
</div>