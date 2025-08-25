<?php
$keyword = '';
if (isset($_POST['search'])) {
    $keyword = mysqli_real_escape_string($mysqli, $_POST['keyword']);
    $sql_pro = "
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
    WHERE 
        p.tenphong LIKE '%$keyword%' OR 
        lp.tenloaiphong LIKE '%$keyword%' OR 
        d.tenday LIKE '%$keyword%'
    ORDER BY p.id_phong DESC
    ";

    $query_pro = mysqli_query($mysqli, $sql_pro);
} elseif (isset($_POST['thoat'])) {
    header('Location: index.php?quanly=xemphong');
    exit;
}
?>
<h2 class="title-timkiem">Từ khóa tìm kiếm: <span style="color: red; font-size:20px"><?php echo htmlspecialchars($keyword); ?></span></h2>
<div class="main-timkiem">
    <?php
    if (isset($query_pro) && mysqli_num_rows($query_pro) > 0) {
        $i = 0; // Khởi tạo biến đếm
    ?>
        <table class="xemphong-table table">
            <tr class="xemphong-header">
                <th>ID</th>
                <th>Tên Phòng</th>
                <th>Loại Phòng</th>
                <th>Tên Dãy</th>
                <th>Tên Khu</th>
                <th>Quy Định</th>
                <th>Đơn Giá</th>
                <th>Sức Chứa</th>
                <th>Số Lượng Đang Ở</th>
                <th>Chi tiết</th>
            </tr>
            <?php while ($row = mysqli_fetch_array($query_pro)) {
                $i++;
            ?>
                <tr class="xemphong-row">
                    <td class="xemphong-cell"><?php echo $i ?></td>
                    <td class="xemphong-cell"><?php echo ($row['tenphong']) ?></td>
                    <td class="xemphong-cell"><?php echo ($row['Loai Phong']) ?></td>
                    <td class="xemphong-cell"><?php echo ($row['Ten Day']) ?></td>
                    <td class="xemphong-cell"><?php echo ($row['Ten Khu']) ?></td>
                    <td class="xemphong-cell"><?php echo ($row['Quy Dinh']) ?></td>
                    <td class="xemphong-cell"><?php echo number_format($row['dongia'], 0, ',', '.') ?> VNĐ</td>
                    <td class="xemphong-cell"><?php echo ($row['succhua']) ?></td>
                    <td class="xemphong-cell"><?php echo ($row['slsv']) ?></td>
                    <td>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#CTModal_<?php echo $row['id_phong'] ?>">Xem chi tiết</button>
                    </td>
                </tr>
                <div class="modal fade" id="CTModal_<?php echo $row['id_phong'] ?>" tabindex="-1" aria-labelledby="CTModalLabel_<?php echo $row['id_phong'] ?>" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="CTModalLabel_<?php echo $row['id_phong'] ?>">Thông tin phòng <?php echo htmlspecialchars($row['tenphong']) ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <img src="admincp/modules/quanlyphong/uploads/<?php echo htmlspecialchars($row['hinhanh']) ?>" alt="<?php echo htmlspecialchars($row['tenphong']) ?>" class="img-fluid">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </table>
        <div class="thoat-tk">
        <form method="POST">
            <button class="thoat-timkiem" name="thoat">Thoát</button>
        </form>
        </div>
    <?php
    } else {
        echo "<p class='no-results'>Không tìm thấy phòng nào.</p>";
    }
    ?>
</div>
</body>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/stylecss.css">
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>