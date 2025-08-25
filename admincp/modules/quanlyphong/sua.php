<?php
$sql_edit_room = "SELECT * FROM tbl_phong WHERE id_phong = '$_GET[id_phong]' LIMIT 1";
$query_edit_room = mysqli_query($mysqli, $sql_edit_room);
?>
<div class="edit-room">
    <p class="title-suaphong">Sửa Thông Tin Phòng</p>
    <table class="tbl-suaphong" border="1" width="50%" style="border-collapse:collapse;">
        <?php
        while ($row = mysqli_fetch_array($query_edit_room)) {
        ?>
            <form method="POST" action="modules/quanlyphong/xuly.php?id_phong=<?php echo $row['id_phong'] ?>" enctype="multipart/form-data">
                <tr class="suaphong-tr">
                    <td class="suaphong-td">Tên Phòng</td>
                    <td class="suaphong-td"><input type="text" value="<?php echo htmlspecialchars($row['tenphong']); ?>" name="tenphong" required></td>
                </tr>
                <tr class="suaphong-tr">
                    <td class="suaphong-td">Loại Phòng</td>
                    <td class="suaphong-td">
                        <select name="loaiphong" required>
                            <?php
                            $sql_room_type = "SELECT * FROM tbl_loaiphong ORDER BY id_loaiphong DESC";
                            $query_room_type = mysqli_query($mysqli, $sql_room_type);
                            while ($row_room_type = mysqli_fetch_array($query_room_type)) {
                            ?>
                                <option value="<?php echo $row_room_type['id_loaiphong']; ?>" <?php echo ($row_room_type['id_loaiphong'] == $row['id_loaiphong']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($row_room_type['tenloaiphong']); ?>
                                </option>
                            <?php
                            }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr class="suaphong-tr">
                    <td class="suaphong-td">Hình Ảnh</td>
                    <td class="suaphong-td">
                        <input type="file" name="hinhanh">
                        <img src="modules/quanlyphong/uploads/<?php echo $row['hinhanh']; ?>" width="150px">
                    </td>
                </tr>
                <tr class="suaphong-tr">
                    <td class="suaphong-td">Tên Dãy</td>
                    <td class="suaphong-td">
                        <select name="day" required>
                            <?php
                            $sql_row = "SELECT * FROM tbl_day ORDER BY id_day DESC";
                            $query_row = mysqli_query($mysqli, $sql_row);
                            while ($row_row = mysqli_fetch_array($query_row)) {
                            ?>
                                <option value="<?php echo $row_row['id_day']; ?>" <?php echo ($row_row['id_day'] == $row['id_day']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($row_row['tenday']); ?>
                                </option>
                            <?php
                            }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr class="suaphong-tr">
                    <td class="suaphong-td">Tên Khu</td>
                    <td class="suaphong-td">
                        <select name="khu" required>
                            <?php
                            $sql_area = "SELECT * FROM tbl_khu ORDER BY id_khu DESC";
                            $query_area = mysqli_query($mysqli, $sql_area);
                            while ($row_area = mysqli_fetch_array($query_area)) {
                            ?>
                                <option value="<?php echo $row_area['id_khu']; ?>" <?php echo ($row_area['id_khu'] == $row['id_khu']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($row_area['tenkhu']); ?>
                                </option>
                            <?php
                            }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr class="suaphong-tr">
                    <td class="suaphong-td">Quy Định</td>
                    <td class="suaphong-td">
                        <select name="quydinh" required>
                            <?php
                            $sql_rules = "SELECT * FROM tbl_quydinh ORDER BY id_qd DESC";
                            $query_rules = mysqli_query($mysqli, $sql_rules);
                            while ($row_rules = mysqli_fetch_array($query_rules)) {
                            ?>
                                <option value="<?php echo $row_rules['id_qd']; ?>" <?php echo ($row_rules['id_qd'] == $row['id_qd']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($row_rules['quydinh']); ?>
                                </option>
                            <?php
                            }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr class="suaphong-tr">
                    <td class="suaphong-td">Đơn Giá</td>
                    <td class="suaphong-td"><input type="text" value="<?php echo $row['dongia']; ?>" name="dongia" required></td>
                </tr>
                <tr class="suaphong-tr">
                    <td class="suaphong-td">Sức Chứa</td>
                    <td class="suaphong-td"><input type="text" value="<?php echo $row['succhua']; ?>" name="succhua" required></td>
                </tr>
                <tr class="suaphong-tr">
                    <td class="suaphong-td">Số Lượng Đang Ở</td>
                    <td class="suaphong-td"><input type="text" value="<?php echo $row['slsv']; ?>" name="soluong" required></td>
                </tr>
                <tr class="suaphong-tr">
                    <td colspan="2" class="suaphong-td"><input type="submit" name="suaphong" value="Sửa Thông Tin Phòng"></td>
                </tr>
            </form>
        <?php
        }
        ?>
    </table>
</div>