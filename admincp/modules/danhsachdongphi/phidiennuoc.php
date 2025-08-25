<head>
    <title>Danh Sách Phí Điện Nước</title>
</head>

<body>
    <h1 class="title-phidiennuoc">Danh Sách Phí Điện Nước</h1>

    <form method="POST" action="" class="form-phidiennuoc">
        <label for="thang" class="label-thang">Chọn tháng:</label>
        <select id="thang" name="thang" required class="select-thang">
            <?php
            for ($i = 1; $i <= 12; $i++) {
                echo "<option value='" . str_pad($i, 2, '0', STR_PAD_LEFT) . "'>" . $i . "</option>";
            }
            ?>
        </select>

        <label for="nam" class="label-nam">Chọn năm:</label>
        <select id="nam" name="nam" required class="select-nam">
            <?php
            // Giả sử bạn muốn cho phép lựa chọn từ năm hiện tại đến 5 năm sau
            $current_year = date("Y");
            for ($i = $current_year; $i <= $current_year + 5; $i++) {
                echo "<option value='" . $i . "'>" . $i . "</option>";
            }
            ?>
        </select>

        <input type="submit" value="Lọc" class="btn-loc">
    </form>
    <?php
    $thang = isset($_POST['thang']) ? $_POST['thang'] : '';
    $nam = isset($_POST['nam']) ? $_POST['nam'] : '';

    if ($thang && $nam) {
        $sql = "
    SELECT 
        tbl_phong.tenphong, 
        tbl_diennuoc.id_phong, 
        tbl_diennuoc.thang, 
        tbl_diennuoc.chiso_dien, 
        tbl_diennuoc.chiso_nuoc, 
        tbl_diennuoc.chiso_dien_cu, 
        tbl_diennuoc.chiso_nuoc_cu, 
        tbl_diennuoc.giadien, 
        tbl_diennuoc.gianuoc,
        tbl_diennuoc.trangthai,
        tbl_hoadon.ngaythanhtoan
    FROM tbl_diennuoc 
    JOIN tbl_phong ON tbl_diennuoc.id_phong = tbl_phong.id_phong
    LEFT JOIN tbl_hoadon ON tbl_diennuoc.id_phong = tbl_hoadon.id_phong AND tbl_diennuoc.thang = tbl_hoadon.thang
    WHERE MONTH(tbl_diennuoc.thang) = $thang AND YEAR(tbl_diennuoc.thang) = $nam
    ";

        $query = $mysqli->query($sql);

        if ($query) {
            if ($query->num_rows > 0) {
                echo "<table class='tbl-phidiennuoc'>
                    <tr>
                        <th class='phidiennuoc-th'>Tên phòng</th>
                        <th class='phidiennuoc-th'>Tháng</th>
                        <th class='phidiennuoc-th'>Chỉ số cũ (Điện/Nước)</th>
                        <th class='phidiennuoc-th'>Chỉ số hiện tại (Điện/Nước)</th>
                        <th class='phidiennuoc-th'>Đơn giá (Điện/Nước)</th>
                        <th class='phidiennuoc-th'>Thành Tiền (Điện/Nước)</th>
                        <th class='phidiennuoc-th'>Ngày Thanh Toán</th>
                        <th class='phidiennuoc-th'>Tổng Tiền</th>
                        <th class='phidiennuoc-th'>Trạng Thái</th>
                    </tr>";

                while ($row = $query->fetch_assoc()) {
                    $dientieuthu = $row["chiso_dien"] - $row["chiso_dien_cu"];
                    $nuoctieuthu = $row["chiso_nuoc"] - $row["chiso_nuoc_cu"];
                    $tien_dien = $dientieuthu * $row["giadien"];
                    $tien_nuoc = $nuoctieuthu * $row["gianuoc"];
                    $tong_tien = $tien_dien + $tien_nuoc;
                    $check_sql = "SELECT * FROM tbl_hoadon WHERE id_phong = '" . $mysqli->real_escape_string($row["id_phong"]) . "' AND thang = '" . $row["thang"] . "'";
                    $check_query = $mysqli->query($check_sql);
                    if ($check_query && $check_query->num_rows == 0) {
                        $insert_sql = "INSERT INTO tbl_hoadon (id_phong, tenphong, thang, ngaythanhtoan, tonghoadon, trangthai)
                                   VALUES (
                                       '" . $mysqli->real_escape_string($row["id_phong"]) . "',
                                       '" . $mysqli->real_escape_string($row["tenphong"]) . "',
                                       '" . $row["thang"] . "',
                                       '0000-00-00',
                                       " . $tong_tien . ",
                                       'Chưa thanh toán'
                                   )";
                        if (!$mysqli->query($insert_sql)) {
                            echo "Lỗi khi chèn hóa đơn: " . $mysqli->error;
                        }
                    }

                    echo "<tr>
                        <td class='phidiennuoc-td'>" . $row["tenphong"] . "</td>
                        <td class='phidiennuoc-td'>" . $row["thang"] . "</td>
                        <td class='phidiennuoc-td'>" . $row["chiso_dien_cu"] . " / " . $row["chiso_nuoc_cu"] . "</td>
                        <td class='phidiennuoc-td'>" . $row["chiso_dien"] . " / " . $row["chiso_nuoc"] . "</td>
                        <td class='phidiennuoc-td'>" . $row["giadien"] . " / " . $row["gianuoc"] . "</td>
                        <td class='phidiennuoc-td'>" . number_format($tien_dien, 0, ',', '.') . " / " . number_format($tien_nuoc, 0, ',', '.') . "</td>
                        <td class='phidiennuoc-td'>" . $row["ngaythanhtoan"] . "</td>
                        <td class='phidiennuoc-td'>" . number_format($tong_tien, 0, ',', '.') . " VND" . "</td>
                        <td class='phidiennuoc-td'>" . $row["trangthai"] . "</td>
                      </tr>";
                }
                echo "</table>";
            } else {
                echo "<p>Không có dữ liệu thanh toán</p>";
            }
        } else {
            echo "Lỗi truy vấn: " . $mysqli->error;
        }

        $mysqli->close();
    }
    ?>
</body>