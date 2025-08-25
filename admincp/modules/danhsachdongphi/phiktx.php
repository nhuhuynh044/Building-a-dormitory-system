<?php
// Giả sử bạn đã có kết nối cơ sở dữ liệu trong biến $mysqli

// Khởi tạo biến cho tháng, năm và trạng thái
$month = isset($_POST['thang']) ? str_pad($_POST['thang'], 2, '0', STR_PAD_LEFT) : '';
$year = isset($_POST['nam']) ? $_POST['nam'] : '';
$status = isset($_POST['status']) ? $_POST['status'] : '';

// Xây dựng truy vấn SQL
$sql_ds = "SELECT * FROM tbl_dstienktx WHERE 1=1"; // Bắt đầu với một điều kiện luôn đúng

if (!empty($month) && !empty($year)) {
    // Kiểm tra trạng thái thanh toán
    if ($status == 'paid') {
        $sql_ds .= " AND MONTH(ngay_thanhtoan) = '$month' AND YEAR(ngay_thanhtoan) = '$year' AND ngay_thanhtoan <> '0000-00-00'";
    } elseif ($status == 'unpaid') {
        $sql_ds .= " AND ngay_thanhtoan = '0000-00-00'";
    }
    
    // Lọc theo tháng và năm của ngày đăng ký
    $sql_ds .= " AND MONTH(ngaydk) = '$month' AND YEAR(ngaydk) = '$year'";
}

$query_ds = mysqli_query($mysqli, $sql_ds);
?>
<div class="container-fluid">
    <div class="title-phiktx">
        <h3>Thông tin thanh toán phí KTX</h3>
    </div>
    <form method="POST" action="" class="form-phidiennuoc">
        <label for="thang" class="label-thang">Chọn tháng:</label>
        <select id="thang" name="thang" required class="select-thang">
            <?php
            for ($i = 1; $i <= 12; $i++) {
                echo "<option value='" . str_pad($i, 2, '0', STR_PAD_LEFT) . "'" . ($i == (int)$month ? ' selected' : '') . ">" . $i . "</option>";
            }
            ?>
        </select>

        <label for="nam" class="label-nam">Chọn năm:</label>
        <select id="nam" name="nam" required class="select-nam">
            <?php
            $current_year = date("Y");
            for ($i = $current_year; $i <= $current_year + 5; $i++) {
                echo "<option value='" . $i . "'" . ($i == $year ? ' selected' : '') . ">" . $i . "</option>";
            }
            ?>
        </select>

        <label for="status" class="label-status">Trạng thái:</label>
        <select id="status" name="status" required class="select-status">
            <option value="all">Tất cả</option>
            <option value="paid" <?php echo ($status == 'paid' ? 'selected' : ''); ?>>Đã thanh toán</option>
            <option value="unpaid" <?php echo ($status == 'unpaid' ? 'selected' : ''); ?>>Chưa thanh toán</option>
        </select>

        <input type="submit" value="Lọc" class="btn-loc">
    </form>
    <table class="table-phiktx">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Họ Tên</th>
                <th scope="col">Phòng</th>
                <th scope="col">Dãy</th>
                <th scope="col">Ngày đăng kí</th>
                <th scope="col">Ngày thanh toán</th>
                <th scope="col">Trạng Thái</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($row_ds = mysqli_fetch_assoc($query_ds)) {
            ?>
                <tr>
                    <td class="phiktx-td"><?php echo htmlspecialchars($row_ds['id_ds']); ?></td>
                    <td class="phiktx-td"><?php echo htmlspecialchars($row_ds['tensv']); ?></td>
                    <td class="phiktx-td"><?php echo htmlspecialchars($row_ds['tenphong']); ?></td>
                    <td class="phiktx-td"><?php echo htmlspecialchars($row_ds['tenday']); ?></td>
                    <td class="phiktx-td"><?php echo htmlspecialchars($row_ds['ngaydk']); ?></td>
                    <td class="phiktx-td">
                        <?php 
                        if ($row_ds['ngay_thanhtoan'] === '0000-00-00') {
                            echo "Chưa thanh toán"; 
                        } else {
                            echo htmlspecialchars($row_ds['ngay_thanhtoan']);
                        }
                        ?>
                    </td>
                    <td class="phiktx-td"><?php echo htmlspecialchars($row_ds['trangthai']); ?></td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</div>