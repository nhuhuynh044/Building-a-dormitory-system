<?php
$id_sinhvien = $_SESSION['id_sinhvien'];

if (isset($_POST['dk'])) {
    $chitiet = $_POST['chitiet'];

    $sql = "SELECT id_phong FROM tbl_dangky WHERE id_sinhvien = '$id_sinhvien'";
    $query = mysqli_query($mysqli, $sql);
    $row = mysqli_fetch_assoc($query);
    
    // Kiểm tra xem có kết quả không
    if ($row) {
        $id_phong = $row['id_phong'];

        $sql_insert = "INSERT INTO tbl_csvc (id_sinhvien, id_phong, chitiet, ngaydangki, trang_thai) 
                       VALUES ('$id_sinhvien', '$id_phong', '$chitiet', NOW(), 'Chưa xử lý')";

        if (mysqli_query($mysqli, $sql_insert)) {
            header("Location: index.php?quanly=csvc");
            exit();
        } else {
            echo "<div class='alert alert-danger'>Có lỗi xảy ra: " . mysqli_error($mysqli) . "</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Sinh viên chưa đăng ký phòng.</div>";
    }
}

// Lấy thông tin sinh viên
$sql = "SELECT * FROM tbl_sinhvien WHERE id_sinhvien = '$id_sinhvien'";
$query = mysqli_query($mysqli, $sql);
$row = mysqli_fetch_assoc($query);

// Truy vấn để lấy yêu cầu của sinh viên đang đăng nhập
$sql_ds = "SELECT * FROM tbl_csvc WHERE id_sinhvien = '$id_sinhvien' AND (trang_thai = 'Chưa xử lý' OR trang_thai = 'Đã xử lý')";
$query_ds = mysqli_query($mysqli, $sql_ds);

// Kiểm tra xem sinh viên đã đăng ký phòng hay chưa
$sql_phong = "SELECT id_phong FROM tbl_dangky WHERE id_sinhvien = '$id_sinhvien'";
$query_phong = mysqli_query($mysqli, $sql_phong);
$row_phong = mysqli_fetch_assoc($query_phong);
?>

<div class="csvc-container">
    <div class="csvc-header">
        <h2>Sửa chữa cơ sở vật chất</h2>
    </div>
    <?php if ($row_phong): // Nếu sinh viên đã đăng ký phòng ?>
        <div>
            <form method="POST">
                <div>
                    <p class="csvc-card-text">Tên sinh viên: <?php echo htmlspecialchars($row['hoten']); ?></p>
                </div>
                <div>
                    <label>Chọn thông tin cần sửa chữa</label>
                    <select name="chitiet" id="chitiet" required>
                        <option value="">-- Chọn cơ sở vật chất --</option>
                        <?php
                        $query_csvc = mysqli_query($mysqli, "SELECT * FROM tbl_loaicsvc");
                        while ($loaicsvc_row = mysqli_fetch_assoc($query_csvc)) { ?>
                            <option value="<?php echo $loaicsvc_row['id_loaicvc']; ?>">
                                <?php echo htmlspecialchars($loaicsvc_row['tencsvc']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <button name="dk" type="submit" class="btn btn-primary csvc-btn">Gửi yêu cầu</button>
            </form>
        </div>
    <?php else: // Nếu sinh viên chưa đăng ký phòng ?>
        <div class="alert alert-warning">Bạn cần đăng ký phòng trước khi gửi yêu cầu sửa chữa.</div>
    <?php endif; ?>
    
    <div class="csvc-header">
        <h2>Thông tin đăng ký</h2>
    </div>
    <table class="csvc-table">
        <thead>
            <tr>
                <th scope="col">Chi tiết yêu cầu</th>
                <th scope="col">Ngày đăng kí</th>
                <th scope="col">Trạng thái</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($row_ds = mysqli_fetch_assoc($query_ds)) {
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($row_ds['chitiet']); ?></td>
                    <td><?php echo date('d/m/Y', strtotime($row_ds['ngaydangki'])); ?></td>
                    <td><?php echo htmlspecialchars($row_ds['trang_thai']); ?></td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</div>

<script>
    function Del(name) {
        return confirm("Bạn có chắc muốn xóa yêu cầu: " + name + " ?");
    }
</script>