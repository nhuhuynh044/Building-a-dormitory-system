<?php
$students = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_phong'])) {
    $id_phong = intval($_POST['id_phong']);

    // Truy vấn thông tin sinh viên
    $result_students = $mysqli->query("
    SELECT 
        dk.id_dangky,
        sv.hoten, 
        sv.mssv, 
        p.tenphong, 
        d.tenday, 
        dk.ngay_dangky, 
        hd.ngay_hethan,
        dk.trang_thai 
    FROM 
        tbl_dangky dk
    JOIN 
        tbl_sinhvien sv ON dk.id_sinhvien = sv.id_sinhvien
    JOIN 
        tbl_phong p ON dk.id_phong = p.id_phong
    JOIN 
        tbl_day d ON p.id_day = d.id_day
    JOIN 
        tbl_hdphong hd ON dk.id_dangky = hd.id_dangky
    WHERE 
        dk.trang_thai = 'Được duyệt' 
        AND dk.id_phong = $id_phong
    ");

    // Kiểm tra lỗi truy vấn
    if (!$result_students) {
        echo "Lỗi truy vấn: " . $mysqli->error;
    } else {
        while ($row_student = $result_students->fetch_assoc()) {
            $students[] = $row_student;
        }
    }
}
?>

<body>
    <div class="tracuu">
        <p class="title-tracuu">Tra Cứu Sinh Viên Đang ở</p>
        <form method="POST" action="">
            <div class="content-tracuu">
                <label for="id_day" class="label-day">Chọn Dãy:</label>
                <select name="id_day" id="rowSelect" class="select-day" onchange="filterRooms()">
                    <option value="">-- Chọn Dãy --</option>
                    <?php
                    $result_day = $mysqli->query("SELECT * FROM tbl_day");
                    while ($row_day = $result_day->fetch_assoc()) {
                        echo "<option value='" . $row_day['id_day'] . "'>" . htmlspecialchars($row_day['tenday']) . "</option>";
                    }
                    ?>
                </select>

                <label for="id_phong" class="label-room">Chọn Phòng:</label>
                <select name="id_phong" id="id_phong" class="select-room">
                    <option value="">-- Chọn Phòng --</option>
                    <?php
                    $result_phong = $mysqli->query("SELECT * FROM tbl_phong");
                    while ($row_phong = $result_phong->fetch_assoc()) {
                        echo "<option value='" . $row_phong['id_phong'] . "' data-idday='" . $row_phong['id_day'] . "'>" . htmlspecialchars($row_phong['tenphong']) . "</option>";
                    }
                    ?>
                </select>

                <input type="submit" value="Xem Danh Sách" class="btn-tracuu">
            </div>
        </form>

        <div id="student-list">
            <?php if (!empty($students)): ?>
                <h2>Danh Sách Sinh Viên Đang ở Phòng:
                    <?php
                    if (isset($_POST['id_phong'])) {
                        $selected_room = $mysqli->query("SELECT tenphong FROM tbl_phong WHERE id_phong = $id_phong")->fetch_assoc();
                        $selected_building = $mysqli->query("SELECT tenday FROM tbl_day WHERE id_day = (SELECT id_day FROM tbl_phong WHERE id_phong = $id_phong)")->fetch_assoc();
                        echo htmlspecialchars($selected_room['tenphong']) . " - " . htmlspecialchars($selected_building['tenday']);
                    }
                    ?>
                </h2>
                <table class="student-table">
                    <tr class="table-header">
                        <th class="header-common">ID Đăng Ký</th>
                        <th class="header-common">Họ Tên Sinh Viên</th>
                        <th class="header-common">Tên Phòng</th>
                        <th class="header-common">Tên Dãy</th>
                        <th class="header-common">Ngày Đăng Ký</th>
                        <th class="header-common">Ngày Hết Hạn</th>
                        <th class="header-common">Trạng Thái</th>
                    </tr>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td class="cell-common"><?php echo htmlspecialchars($student['id_dangky']); ?></td>
                            <td class="cell-common"><?php echo htmlspecialchars($student['hoten']); ?></td>
                            <td class="cell-common"><?php echo htmlspecialchars($student['tenphong']); ?></td>
                            <td class="cell-common"><?php echo htmlspecialchars($student['tenday']); ?></td>
                            <td class="cell-common"><?php echo date("d/m/Y", strtotime($student['ngay_dangky'])); ?></td>
                            <td class="cell-common"><?php echo date("d/m/Y", strtotime($student['ngay_hethan'])); ?></td>
                            <td class="cell-common"><?php echo htmlspecialchars($student['trang_thai']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <p class="thongbao-phong">Không có sinh viên nào đăng ký trong phòng này.
                    <?php
                    if (isset($_POST['id_phong'])) {
                        $selected_room = $mysqli->query("SELECT tenphong FROM tbl_phong WHERE id_phong = $id_phong")->fetch_assoc();
                        $selected_building = $mysqli->query("SELECT tenday FROM tbl_day WHERE id_day = (SELECT id_day FROM tbl_phong WHERE id_phong = $id_phong)")->fetch_assoc();
                        echo htmlspecialchars($selected_room['tenphong']) . " - " . htmlspecialchars($selected_building['tenday']);
                    }
                    ?>.
                </p>
            <?php endif; ?>
        </div>
    </div>
    <script>
        function filterRooms() {
            const selectedDay = document.getElementById('rowSelect').value;
            const roomSelect = document.getElementById('id_phong');
            const options = roomSelect.options;

            for (let i = 0; i < options.length; i++) {
                const option = options[i];
                if (option.value === "") {
                    continue; // Bỏ qua tùy chọn mặc định
                }

                const roomDayId = option.getAttribute('data-idday');
                option.style.display = (roomDayId === selectedDay) ? 'block' : 'none';
            }

            // Đặt lại lựa chọn phòng nếu dãy được chọn thay đổi
            roomSelect.value = "";
        }
    </script>
</body>