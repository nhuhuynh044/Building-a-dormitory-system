<div class="themdienuoc">
    <p>Thêm Điện Nước</p>
    <table class="table-dn" border="1" width="50%">
        <form method="POST" action="modules/quanlydiennuoc/xulydiennuoc.php" enctype="multipart/form-data">
            <tr class="themdiennuoc-row-tenphong">
                <td class="themdiennuoc-cell-tenphong">Tên Phòng</td>
                <td class="themdiennuoc-cell-input">
                    <select name="tenphong" required>
                        <?php
                        $sql_phong = "SELECT * FROM tbl_phong ORDER BY id_phong DESC";
                        $query_phong = mysqli_query($mysqli, $sql_phong);
                        while ($row_phong = mysqli_fetch_array($query_phong)) {
                        ?>
                            <option value="<?php echo $row_phong['id_phong']; ?>">
                                <?php echo htmlspecialchars($row_phong['tenphong']); ?>
                            </option>
                        <?php
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr class="themdiennuoc-row-thang">
                <td class="themdiennuoc-cell-thang">Tháng</td>
                <td class="themdiennuoc-cell-input"><input type="text" name="thang" required></td>
            </tr>
            <tr class="themdiennuoc-row-chiso-dien">
                <td class="themdiennuoc-cell-chiso-dien">Chỉ Số Điện</td>
                <td class="themdiennuoc-cell-input"><input type="text" name="chiso_dien" required></td>
            </tr>
            <tr class="themdiennuoc-row-chiso-dien-cu">
                <td class="themdiennuoc-cell-chiso-dien-cu">Chỉ Số Điện Cũ</td>
                <td class="themdiennuoc-cell-input"><input type="text" name="chiso_dien_cu" required></td>
            </tr>
            <tr class="themdiennuoc-row-chiso-nuoc">
                <td class="themdiennuoc-cell-chiso-nuoc">Chỉ Số Nước</td>
                <td class="themdiennuoc-cell-input"><input type="text" name="chiso_nuoc" required></td>
            </tr>
            <tr class="themdiennuoc-row-chiso-nuoc-cu">
                <td class="themdiennuoc-cell-chiso-nuoc-cu">Chỉ Số Nước Cũ</td>
                <td class="themdiennuoc-cell-input"><input type="text" name="chiso_nuoc_cu" required></td>
            </tr>
            <tr class="themdiennuoc-row-gia-dien">
                <td class="themdiennuoc-cell-gia-dien">Giá Điện</td>
                <td class="themdiennuoc-cell-input"><input type="text" name="giadien" required></td>
            </tr>
            <tr class="themdiennuoc-row-gia-nuoc">
                <td class="themdiennuoc-cell-gia-nuoc">Giá Nước</td>
                <td class="themdiennuoc-cell-input"><input type="text" name="gianuoc" required></td>
            </tr>
            <tr class="themdiennuoc-row-submit">
                <td colspan="2" class="themdiennuoc-cell-submit">
                    <input class="btn-themdienuoc" type="submit" name="themdienuoc" value="Thêm Điện Nước">
                </td>
            </tr>
        </form>
    </table>
</div>