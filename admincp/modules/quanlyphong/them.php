<div class="themphong">
    <p>Thêm Phòng</p>
    <table class="tbl_themphong" border="1" width="50%">
        <form method="POST" action="modules/quanlyphong/xuly.php" enctype="multipart/form-data">
            <tr class="row-tenphong">
                <td class="cell-tenphong">Tên Phòng</td>
                <td class="cell-input-tenphong"><input type="text" name="tenphong" required></td>
            </tr>
            <tr class="row-loaiphong">
                <td class="cell-loaiphong">Loại Phòng</td>
                <td class="cell-input-loaiphong">
                    <select name="loaiphong" required>
                        <?php
                        $sql_loaiphong = "SELECT * FROM tbl_loaiphong ORDER BY id_loaiphong DESC";
                        $query_loaiphong = mysqli_query($mysqli, $sql_loaiphong);
                        while ($row_loaiphong = mysqli_fetch_array($query_loaiphong)) {
                        ?>
                            <option value="<?php echo $row_loaiphong['id_loaiphong']; ?>">
                                <?php echo htmlspecialchars($row_loaiphong['tenloaiphong']); ?>
                            </option>
                        <?php
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr class="row-hinhanh">
                <td class="cell-hinhanh">Hình Ảnh</td>
                <td class="cell-input-hinhanh"><input type="file" name="hinhanh" required></td>
            </tr>
            <tr class="row-day">
                <td class="cell-day">Tên Dãy</td>
                <td class="cell-input-day">
                    <select name="day" required>
                        <?php
                        $sql_day = "SELECT * FROM tbl_day ORDER BY id_day DESC";
                        $query_day = mysqli_query($mysqli, $sql_day);
                        while ($row_day = mysqli_fetch_array($query_day)) {
                        ?>
                            <option value="<?php echo $row_day['id_day']; ?>">
                                <?php echo htmlspecialchars($row_day['tenday']); ?>
                            </option>
                        <?php
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr class="row-khu">
                <td class="cell-khu">Tên Khu</td>
                <td class="cell-input-khu">
                    <select name="khu" required>
                        <?php
                        $sql_khu = "SELECT * FROM tbl_khu ORDER BY id_khu DESC";
                        $query_khu = mysqli_query($mysqli, $sql_khu);
                        while ($row_khu = mysqli_fetch_array($query_khu)) {
                        ?>
                            <option value="<?php echo $row_khu['id_khu']; ?>">
                                <?php echo htmlspecialchars($row_khu['tenkhu']); ?>
                            </option>
                        <?php
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr class="row-quydinh">
                <td class="cell-quydinh">Quy Định</td>
                <td class="cell-input-quydinh">
                    <select name="quydinh" required>
                        <?php
                        $sql_quydinh = "SELECT * FROM tbl_quydinh ORDER BY id_qd DESC";
                        $query_quydinh = mysqli_query($mysqli, $sql_quydinh);
                        while ($row_quydinh = mysqli_fetch_array($query_quydinh)) {
                        ?>
                            <option value="<?php echo $row_quydinh['id_qd']; ?>">
                                <?php echo htmlspecialchars($row_quydinh['quydinh']); ?>
                            </option>
                        <?php
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr class="row-dongia">
                <td class="cell-dongia">Đơn Giá</td>
                <td class="cell-input-dongia"><input type="text" name="dongia" required></td>
            </tr>
            <tr class="row-succhua">
                <td class="cell-succhua">Sức Chứa</td>
                <td class="cell-input-succhua"><input type="text" name="succhua" required></td>
            </tr>
            <tr class="row-soluong">
                <td class="cell-soluong">Số lượng đang ở</td>
                <td class="cell-input-soluong"><input type="text" name="soluong" required></td>
            </tr>
            <tr class="row-submit">
                <td colspan="2" class="nutthemphong">
                    <input class="btn-themphong" type="submit" name="themphong" value="Thêm phòng mới">
                </td>
            </tr>
        </form>
    </table>
</div>