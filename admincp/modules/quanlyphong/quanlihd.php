<?php
// Câu truy vấn để lấy dữ liệu từ bảng tbl_phong
$sql_lietke_hd = "
SELECT 
            h.id_hd AS id_hdphong, 
            sv.hoten, 
            sv.mssv,
            p.tenphong, 
            d.tenday, 
            dk.ngay_dangky,
            h.ngay_dong,
            h.ngay_hethan,
            h.tong_tien,
            td.trangthai
        FROM 
            tbl_hdphong AS h
        JOIN 
            tbl_dangky AS dk ON h.id_dangky = dk.id_dangky
        JOIN 
            tbl_sinhvien AS sv ON dk.id_sinhvien = sv.id_sinhvien
        JOIN 
            tbl_phong AS p ON dk.id_phong = p.id_phong
        JOIN 
            tbl_theodoihd AS td ON h.id_hd = td.id_hd
        JOIN 
            tbl_day AS d ON dk.id_day = d.id_day;";

$query_lietke_hd = mysqli_query($mysqli, $sql_lietke_hd);
?>
<div class="lietkephong">
    <p class="title-lietkephong">Hợp Đồng Kí Túc Xá</p>
    <table class="product-table-phong">
        <tr class="table-header-phong">
            <th class="table-cell-lietkephong">ID</th>
            <th class="table-cell-lietkephong">Họ Tên</th>
            <th class="table-cell-lietkephong">MSSV</th>
            <th class="table-cell-lietkephong">Tên Phòng</th>
            <th class="table-cell-lietkephong">Tên Dãy</th>
            <th class="table-cell-lietkephong">Ngày Đăng Ký</th>
            <th class="table-cell-lietkephong">Ngày Đóng Tiền</th>
            <th class="table-cell-lietkephong">Tổng Tiền</th>
            <th class="table-cell-lietkephong">Ngày Hết Hạn</th>
            <th class="table-cell-lietkephong">Trạng Thái</th>
        </tr>
        <?php
        $i = 0;
        while ($row = mysqli_fetch_array($query_lietke_hd)) {
            $i++;
        ?>
            <tr class="table-row-phong">
                <td class="table-cell-lietkephong"><?php echo $i ?></td>
                <td class="table-cell-lietkephong"><?php echo htmlspecialchars($row['hoten']) ?></td>
                <td class="table-cell-lietkephong"><?php echo htmlspecialchars($row['mssv']) ?></td>
                <td class="table-cell-lietkephong"><?php echo htmlspecialchars($row['tenphong']) ?></td>
                <td class="table-cell-lietkephong"><?php echo htmlspecialchars($row['tenday']) ?></td>
                <td class="table-cell-lietkephong"><?php echo htmlspecialchars($row['ngay_dangky']) ?></td>
                <td class="table-cell-lietkephong"><?php echo htmlspecialchars($row['ngay_dong']) ?></td>
                <td class="table-cell-lietkephong"><?php echo htmlspecialchars($row['tong_tien']) ?></td>
                <td class="table-cell-lietkephong"><?php echo htmlspecialchars($row['ngay_hethan']) ?></td>
                <td class="table-cell-lietkephong"><?php echo htmlspecialchars($row['trangthai']) ?></td>
            </tr>
        <?php
        }
        ?>
    </table>
</div>