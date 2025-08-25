<?php
// Câu truy vấn để lấy dữ liệu từ bảng tbl_phong
$sql_lietke_phong = "
    SELECT 
        p.id_phong, 
        p.tenphong, 
        lp.tenloaiphong AS 'Loai Phong',
        d.tenday AS 'Ten Day', 
        k.tenkhu AS 'Ten Khu',
        q.quydinh AS 'Quy Dinh',
        p.dongia, 
        p.succhua, 
        p.slsv, 
        p.hinhanh
    FROM tbl_phong p
    JOIN tbl_loaiphong lp ON p.id_loaiphong = lp.id_loaiphong
    JOIN tbl_day d ON p.id_day = d.id_day
    JOIN tbl_khu k ON p.id_khu = k.id_khu
    JOIN tbl_quydinh q ON p.id_qd = q.id_qd
    ORDER BY p.id_phong DESC
";
$query_lietke_phong = mysqli_query($mysqli, $sql_lietke_phong);
?>
<div class="lietkephong">
    <p class="title-lietkephong">Liệt kê phòng</p>
    <table class="product-table-phong">
        <tr class="table-header-phong">
            <th class="table-cell-lietkephong">ID</th>
            <th class="table-cell-lietkephong">Tên Phòng</th>
            <th class="table-cell-lietkephong">Loại Phòng</th>
            <th class="table-cell-lietkephong">Hình Ảnh</th>
            <th class="table-cell-lietkephong">Tên Dãy</th>
            <th class="table-cell-lietkephong">Tên Khu</th>
            <th class="table-cell-lietkephong">Quy Định</th>
            <th class="table-cell-lietkephong">Đơn Giá</th>
            <th class="table-cell-lietkephong">Sức Chứa</th>
            <th class="table-cell-lietkephong">Số Lượng Đang Ở</th>
            <th class="table-cell-lietkephong">Quản Lý</th>
        </tr>
        <?php
        $i = 0;
        while ($row = mysqli_fetch_array($query_lietke_phong)) {
            $i++;
        ?>
        <tr class="table-row-phong">
            <td class="table-cell-lietkephong"><?php echo $i ?></td>
            <td class="table-cell-lietkephong"><?php echo htmlspecialchars($row['tenphong']) ?></td>
            <td class="table-cell-lietkephong"><?php echo htmlspecialchars($row['Loai Phong']) ?></td>
            <td class="table-cell-lietkephong"><img src="modules/quanlyphong/uploads/<?php echo htmlspecialchars($row['hinhanh']) ?>" alt="<?php echo htmlspecialchars($row['tenphong']) ?>" class="product-image"></td>
            <td class="table-cell-lietkephong"><?php echo htmlspecialchars($row['Ten Day']) ?></td>
            <td class="table-cell-lietkephong"><?php echo htmlspecialchars($row['Ten Khu']) ?></td>
            <td class="table-cell-lietkephong"><?php echo htmlspecialchars($row['Quy Dinh']) ?></td>
            <td class="table-cell-lietkephong"><?php echo number_format($row['dongia'], 0, ',', '.') ?> VNĐ</td>
            <td class="table-cell-lietkephong"><?php echo htmlspecialchars($row['succhua']) ?></td>
            <td class="table-cell-lietkephong"><?php echo htmlspecialchars($row['slsv']) ?></td>
            <td class="table-cell-lietkephong">
                <a href="modules/quanlyphong/xuly.php?id_phong=<?php echo $row['id_phong'] ?>" class="delete-link-phong">Xóa</a> | 
                <a href="?action=quanlyphong&query=sua&id_phong=<?php echo $row['id_phong']?>" class="edit-link-phong">Sửa</a>
            </td>
        </tr>
        <?php
        }
        ?>
    </table>
</div>