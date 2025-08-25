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
<body>
    <div class="card-xemphong">
        <p class="xemphong-title">Danh sách phòng</p>
        <form class="search-container" action="index.php?quanly=timkiem" method="post">
            <input class="input" type="text" name="keyword" placeholder="Tìm kiếm...." required>
            <button class="search-button" name="search" type="submit">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </form>
        <table class="xemphong-table table">
            <thead>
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
            </thead>
            <tbody>
                <?php
                $i = 0;
                while ($row = mysqli_fetch_array($query_lietke_phong)) {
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
                            <button class="xemchitiet" data-bs-toggle="modal" data-bs-target="#CTModal_<?php echo $row['id_phong'] ?>">Xem chi tiết</button>
                        </td>
                    </tr>
                    <div class="modal fade" id="CTModal_<?php echo $row['id_phong'] ?>" tabindex="-1" aria-labelledby="CTModalLabel_<?php echo $row['id_phong'] ?>" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="CTModalLabel_<?php echo $row['id_phong'] ?>">Thông tin phòng <?php echo ($row['tenphong']) ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <img src="admincp/modules/quanlyphong/uploads/<?php echo ($row['hinhanh']) ?>" alt="<?php echo ($row['tenphong']) ?>" class="img-fluid">
                                    <div class="chitiet-phong">
                                        <div>Tên: <?php echo ($row['tenphong']) ?></div>
                                        <div>Loại phòng: <?php echo ($row['Loai Phong']) ?></div>
                                        <div>Tên Dãy: <?php echo ($row['Ten Day']) ?></div>
                                        <div>Khu: <?php echo ($row['Ten Khu']); ?></div>
                                        <div>Qui định: <?php echo ($row['Quy Dinh']) ?></div>
                                        <div>Đơn Giá: <?php echo (number_format($row['dongia'], 0, ',', '.')); ?> VNĐ</div>
                                        <div>Sức Chứa: <?php echo ($row['succhua']); ?></div>
                                        <div>Số Lượng Đang Ở: <?php echo ($row['slsv']); ?></div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn-dong" data-bs-dismiss="modal">Đóng</button>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php
                }
                ?>
            </tbody>
        </table>
    </div>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style_css.css">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>