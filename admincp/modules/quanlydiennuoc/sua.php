<?php
$sql_edit_dienuoc = "SELECT * FROM tbl_diennuoc WHERE id_diennuoc = '$_GET[id_diennuoc]' LIMIT 1";
$query_edit_dienuoc = mysqli_query($mysqli, $sql_edit_dienuoc);
?>
<div class="edit-dienuoc">
    <p>Sửa Thông Tin Điện Nước</p>
    <table border="1" width="50%" style="border-collapse:collapse;">
        <?php
        while ($row = mysqli_fetch_array($query_edit_dienuoc)) {
        ?>
            <form method="POST" action="modules/quanlydiennuoc/xulydiennuoc.php?id_diennuoc=<?php echo $row['id_diennuoc'] ?>" enctype="multipart/form-data">
                <tr class="suadiennuoc-row-tenphong">
                    <td class="suadiennuoc-cell-tenphong">Tên Phòng</td>
                    <td class="suadiennuoc-cell-input-tenphong">
                        <select name="tenphong" required>
                            <?php
                            $sql_room = "SELECT * FROM tbl_phong ORDER BY id_phong DESC";
                            $query_room = mysqli_query($mysqli, $sql_room);
                            while ($row_room = mysqli_fetch_array($query_room)) {
                            ?>
                                <option value="<?php echo $row_room['id_phong']; ?>" <?php echo ($row_room['id_phong'] == $row['id_phong']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($row_room['tenphong']); ?>
                                </option>
                            <?php
                            }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr class="suadiennuoc-row-thang">
                    <td class="suadiennuoc-cell-thang">Tháng</td>
                    <td class="suadiennuoc-cell-input-thang"><input type="text" value="<?php echo $row['thang']; ?>" name="thang" required></td>
                </tr>
                <tr class="suadiennuoc-row-chiso-dien">
                    <td class="suadiennuoc-cell-chiso-dien">Chỉ Số Điện</td>
                    <td class="suadiennuoc-cell-input-chiso-dien"><input type="text" value="<?php echo $row['chiso_dien']; ?>" name="chiso_dien" required></td>
                </tr>
                <tr class="suadiennuoc-row-chiso-dien-cu">
                    <td class="suadiennuoc-cell-chiso-dien-cu">Chỉ Số Điện Cũ</td>
                    <td class="suadiennuoc-cell-input-chiso-dien-cu"><input type="text" value="<?php echo $row['chiso_dien_cu']; ?>" name="chiso_dien_cu" required></td>
                </tr>
                <tr class="suadiennuoc-row-chiso-nuoc">
                    <td class="suadiennuoc-cell-chiso-nuoc">Chỉ Số Nước</td>
                    <td class="suadiennuoc-cell-input-chiso-nuoc"><input type="text" value="<?php echo $row['chiso_nuoc']; ?>" name="chiso_nuoc" required></td>
                </tr>
                <tr class="suadiennuoc-row-chiso-nuoc-cu">
                    <td class="suadiennuoc-cell-chiso-nuoc-cu">Chỉ Số Nước Cũ</td>
                    <td class="suadiennuoc-cell-input-chiso-nuoc-cu"><input type="text" value="<?php echo $row['chiso_nuoc_cu']; ?>" name="chiso_nuoc_cu" required></td>
                </tr>
                <tr class="suadiennuoc-row-gia-dien">
                    <td class="suadiennuoc-cell-gia-dien">Giá Điện</td>
                    <td class="suadiennuoc-cell-input-gia-dien">
                        <input type="text" value="<?php echo $row['giadien']; ?>" name="giadien" required>
                    </td>
                </tr>
                <tr class="suadiennuoc-row-gia-nuoc">
                    <td class="suadiennuoc-cell-gia-nuoc">Giá Nước</td>
                    <td class="suadiennuoc-cell-input-gia-nuoc"><input type="text" value="<?php echo $row['gianuoc']; ?>" name="gianuoc" required></td>
                </tr>
                <tr class="suadiennuoc-row-submit">
                    <td colspan="2" class="suadiennuoc-cell-submit">
                        <input type="submit" name="suadienuoc" value="Sửa Thông Tin Điện Nước">
                    </td>
                </tr>
            </form>
        <?php
        }
        ?>
    </table>
</div>