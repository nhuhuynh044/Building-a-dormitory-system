<?php
$id_sinhvien = $_SESSION['id_sinhvien'];

$sql = "SELECT * FROM tbl_sinhvien WHERE id_sinhvien = '$id_sinhvien'";
$query = mysqli_query($mysqli, $sql);
$row = mysqli_fetch_assoc($query);

$sql_tt = "SELECT * FROM tbl_dangky WHERE id_sinhvien = '$id_sinhvien'";
$query_tt = mysqli_query($mysqli, $sql_tt);
$row_tt = mysqli_fetch_assoc($query_tt);

$sql_khu = "SELECT * FROM tbl_khu";
$query_khu = mysqli_query($mysqli, $sql_khu);

$sql_day = "SELECT * FROM tbl_day";
$query_day = mysqli_query($mysqli, $sql_day);

$sql_phong = "SELECT * FROM tbl_phong WHERE succhua > slsv";
$query_phong = mysqli_query($mysqli, $sql_phong);

if (isset($_GET['id_phong'])) {
    $id_phong = $_GET['id_phong'];
    $sql_phong_tt = "SELECT * FROM tbl_phong WHERE id_phong = '$id_phong'";
    $query_phong_tt = mysqli_query($mysqli, $sql_phong_tt);
    $phong_tt = mysqli_fetch_assoc($query_phong_tt);
}

$sql_phong_info = "SELECT *
                   FROM tbl_dangky s
                   JOIN tbl_day d ON s.id_day = d.id_day
                   JOIN tbl_phong p ON s.id_phong = p.id_phong
                   JOIN tbl_loaiphong l ON p.id_loaiphong = l.id_loaiphong
                   WHERE s.id_sinhvien = '$id_sinhvien' AND trang_thai = 'Được duyệt'";
$query_phong_info = mysqli_query($mysqli, $sql_phong_info);
$phong_info = mysqli_fetch_assoc($query_phong_info);

if (isset($phong_info['id_phong'])) {
    // Lấy tháng hiện tại
    $current_month = date('Y-m');

    // Truy vấn thông tin điện nước của tháng hiện tại
    $sql_diennuoc = "
        SELECT * FROM tbl_diennuoc 
        WHERE id_phong = '{$phong_info['id_phong']}' 
        AND DATE_FORMAT(thang, '%Y-%m') = '{$current_month}'
    ";
    $query_diennuoc = mysqli_query($mysqli, $sql_diennuoc);

    // Kiểm tra lỗi truy vấn
    if (!$query_diennuoc) {
        echo "Lỗi truy vấn: " . mysqli_error($mysqli);
    }

    $diennuoc_info = mysqli_fetch_assoc($query_diennuoc);

    if (isset($diennuoc_info['id_phong'])) {
        $sql_hoadon = "
            SELECT * FROM tbl_hoadon 
            WHERE id_phong = '{$diennuoc_info['id_phong']}' 
            AND DATE_FORMAT(thang, '%Y-%m') = '{$current_month}'
        ";
        $query_hoadon = mysqli_query($mysqli, $sql_hoadon);
        
        // Kiểm tra lỗi truy vấn
        if (!$query_hoadon) {
            echo "Lỗi truy vấn hóa đơn: " . mysqli_error($mysqli);
        }
        
        $hoadon_info = mysqli_fetch_assoc($query_hoadon);
    } else {
        $diennuoc_info = null;
        $hoadon_info = null;
    }
} else {
    $diennuoc_info = null;
    $hoadon_info = null;
}

if (isset($phong_info['id_phong'])) {
    $don_gia = $phong_info['dongia'];
    $thanh_tien = $don_gia * 4; // Tính thành tiền cho 4 tháng
} else {
    $thanh_tien = 0; // Nếu không tìm thấy thông tin, gán thành tiền là 0
}
?>

<div class="container-infor">
    <div class="title-infor">
        <h2>Thông tin Sinh Viên</h2>
        <div class="card text-center-infor">
            <div class="body-infor">
                <div class="thongtinsv-dk">
                    <p class="card-text-infor">Mã sinh viên: <?php echo $row['mssv']; ?></p>
                    <p class="card-text-infor">Tên sinh viên: <?php echo $row['hoten']; ?></p>
                    <p class="card-text-infor">Ngành học: <?php echo $row['nganh']; ?></p>
                    <p class="card-text-infor">Địa chỉ: <?php echo $row['diachi']; ?></p>
                    <?php
                    // Kiểm tra trạng thái đăng ký
                    if ($row_tt) {
                        if ($row_tt['trang_thai'] == 'Đang chờ') {
                            echo '<button class="btn btn-secondary" disabled>Đang chờ duyệt</button>';
                        } elseif ($row_tt['trang_thai'] == 'Được duyệt') {
                    ?>
                            <div class="btn-primary-1">
                                <?php
                                echo '<a class="btn btn-primary" href="index.php?quanly=xuly_thanhtoan&id_dangky=' . $phong_info['id_dangky'] . '">Thanh Toán</a>';
                                ?>
                            </div>
                </div>
                <div class="quanlycanhan">
                    <h4>Đơn Đổi Phòng</h4>
                    <form action="index.php?quanly=doiphong" method="POST">
                        <label for="id_day">Chọn dãy:</label>
                        <select name="id_day" id="id_day" required onchange="fetchRooms()">
                            <option value="">-- Chọn dãy --</option>
                            <?php
                            $query_day = mysqli_query($mysqli, "SELECT * FROM tbl_day");
                            while ($day_row = mysqli_fetch_assoc($query_day)) { ?>
                                <option value="<?php echo $day_row['id_day']; ?>">
                                    <?php echo $day_row['tenday']; ?>
                                </option>
                            <?php } ?>
                        </select>
                        <label for="id_phong_moi">Chọn phòng mới:</label>
                        <select name="id_phong_moi" id="id_phong_moi" required>
                            <option value="">-- Chọn phòng mới --</option>
                        </select>
                        <button type="submit" class="btn btn-info">Đổi phòng</button>
                    </form>
                </div>
                <script>
                    function fetchRooms() {
                        var id_day = document.getElementById('id_day').value;

                        if (id_day) {
                            var xhr = new XMLHttpRequest();
                            xhr.open("GET", "index.php?quanly=fetch_rooms&id_day=" + id_day, true);
                            xhr.onload = function() {
                                if (xhr.status === 200) {
                                    document.getElementById('id_phong_moi').innerHTML = xhr.responseText;
                                }
                            };
                            xhr.send();
                        } else {
                            document.getElementById('id_phong_moi').innerHTML = '<option value="">-- Chọn phòng mới --</option>';
                        }
                    }
                </script>
                <div class="traphong">
                    <?php
                            $id_dangky = null;
                            $query = "SELECT id_dangky, trang_thai FROM tbl_dangky WHERE id_sinhvien = ?";
                            $stmt = $mysqli->prepare($query);
                            $stmt->bind_param("i", $id_sinhvien);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            if ($result && $row = $result->fetch_assoc()) {
                                $id_dangky = $row['id_dangky'];
                                $trang_thai = $row['trang_thai'];
                            } else {
                                echo "Không tìm thấy ID đăng ký.";
                            }
                    ?>
                    <h4>Đơn rút ở KTX</h4>
                    <?php
                            if (isset($trang_thai)) {
                                if ($trang_thai == 'Đang chờ') {
                                    echo '<button class="btn btn-secondary" disabled>Đang chờ duyệt</button>';
                                } elseif ($trang_thai == 'Được duyệt') {
                    ?>
                            <form action="index.php?quanly=traphong" method="POST">
                                <input type="hidden" name="id_dangky" value="<?php echo $id_dangky; ?>">
                                <button type="submit" class="btn-info-1">Trả phòng</button>
                            </form>
                    <?php
                                }
                            }
                    ?>
                </div>
        <?php
                        }
                    } else { // Nếu $row_tt là null hoặc không tồn tại 
                        echo '<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#registerModal">Đăng kí ở</button>';
                    }
        ?>
            </div>
        </div>
    </div>
    <div class="title-infor">
        <h2>Thông tin Phòng</h2>
        <div class="card text-center-infor">
            <div class="body-infor">
                <?php if ($phong_info) { ?>
                    <div class="row">
                        <div class="col-md-6">
                            <p class="card-text-infor">Khu: Khu A</p>
                            <p class="card-text-infor">Dãy: <?php echo $phong_info['tenday']; ?></p>
                            <p class="card-text-infor">Phòng: <?php echo $phong_info['tenphong']; ?></p>
                            <p class="card-text-infor">Thành Tiền: <?php echo $thanh_tien." VNĐ"; ?></p>
                            <?php
                            $id_sinhvien = $_SESSION['id_sinhvien'];
                            $sql_tt = "SELECT trangthai FROM tbl_dstienktx WHERE id_sinhvien = '$id_sinhvien'";
                            $query_tt = mysqli_query($mysqli, $sql_tt);
                            if ($query_tt) {
                                $row_tt = mysqli_fetch_assoc($query_tt);
                                if ($row_tt && isset($row_tt['trangthai'])) {
                                    if ($row_tt['trangthai'] == 'Đã thanh toán') {
                                        echo '<a href="index.php?quanly=hopdong" class="card-text-infor">Thông tin chi tiết hợp đồng</a>';
                                    } else {
                                        echo '<p class="card-text-infor text-danger">Sinh viên cần thanh toán tiền phòng để xem chi tiết hợp đồng.</p>';
                                    }
                                } else {
                                    echo '<p class="card-text-infor text-danger">Không tìm thấy thông tin thanh toán.</p>';
                                }
                            } else {
                                echo '<p class="card-text-infor text-danger">Có lỗi trong quá trình truy vấn thông tin thanh toán.</p>';
                            }
                            ?>
                        </div>
                        <div class="col-md-6">
                            <p class="card-text-infor">Đơn giá: <?php echo $phong_info['dongia']; ?></p>
                            <p class="card-text-infor">Loại phòng: <?php echo $phong_info['tenloaiphong']; ?></p>
                            <p class="card-text-infor">Sức chứa: <?php echo $phong_info['succhua']; ?></p>
                            <p class="card-text-infor">Số lượng sinh viên hiện tại: <?php echo $phong_info['slsv']; ?></p>
                        </div>
                    </div>
                <?php } else { ?>
                    <p class="card-text-infor">Chưa có thông tin phòng.</p>
                <?php } ?>
            </div>
        </div>
    </div>
    <div class="title-infor">
    <h2>Thông tin Điện Nước</h2>
    <div class="card text-center-infor">
        <div class="body-infor">
            <?php if ($diennuoc_info) { ?>
                <div class="row">
                    <div class="col-md-12">
                        <h3>Tháng: <?php echo date('m-Y', strtotime($diennuoc_info['thang'])); ?></h3>
                    </div>
                    <div class="col-md-6">
                        <p class="card-text-infor">Chỉ số điện: <?php echo $diennuoc_info['chiso_dien']; ?> kWh</p>
                        <p class="card-text-infor">Chỉ số điện cũ: <?php echo $diennuoc_info['chiso_dien_cu']; ?> VNĐ/kWh</p>
                        <p class="card-text-infor">Giá: <?php echo $diennuoc_info['giadien']; ?></p>
                    </div>
                    <div class="col-md-6">
                        <p class="card-text-infor">Chỉ số nước: <?php echo $diennuoc_info['chiso_nuoc']; ?> m³</p>
                        <p class="card-text-infor">Chỉ số nước cũ: <?php echo $diennuoc_info['chiso_nuoc_cu']; ?> VNĐ/m³</p>
                        <p class="card-text-infor">Giá: <?php echo $diennuoc_info['gianuoc']; ?></p>
                    </div>
                </div>
            <?php } else { ?>
                <p class="card-text-infor">Chưa có thông tin điện nước cho tháng này.</p>
            <?php } ?>
        </div>
    </div>
</div>
    <div class="title-infor">
        <h2>Thông tin Hóa Đơn</h2>
        <div class="card text-center-infor">
            <div class="body-infor">
                <?php if ($hoadon_info) { ?>
                    <div class="row">
                        <div class="col-md-6">
                            <p class="card-text-infor">Tên Phòng: <?php echo $hoadon_info['tenphong']; ?></p>
                            <p class="card-text-infor">Thời Gian: <?php echo $hoadon_info['thang']; ?></p>
                        </div>
                        <div class="col-md-6">
                            <p class="card-text-infor">Tổng Hóa Đơn: <?php echo $hoadon_info['tonghoadon']; ?> VNĐ</p>
                            <p class="card-text-infor">Trạng Thái: <?php echo $hoadon_info['trangthai']; ?></p>
                            <a class="btn btn-warning" href="index.php?quanly=thanhtoandiennuoc&trangthai=<?php echo $hoadon_info['trangthai']; ?>">Đóng tiền</a>
                        </div>
                    <?php } else { ?>
                        <p class="card-text-infor">Chưa có thông tin hóa đơn.</p>
                    <?php } ?>
                    </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header-dangki">
                <h5 class="modal-title" id="registerModalLabel">Xác nhận Đăng kí KTX</h5>
            </div>
            <div class="modal-body">
                <form action="index.php?quanly=yeucau" method="POST">
                    <input type="hidden" name="mssv" value="<?php echo $row['mssv']; ?>">

                    <select name="id_khu" class="form-select mb-3">
                        <option value="">-- Chọn khu --</option>
                        <?php
                        $query_khu = mysqli_query($mysqli, "SELECT * FROM tbl_khu");
                        while ($khu_row = mysqli_fetch_assoc($query_khu)) { ?>
                            <option value="<?php echo $khu_row['id_khu']; ?>"><?php echo $khu_row['tenkhu']; ?></option>
                        <?php } ?>
                    </select>

                    <select name="id_day" class="form-select mb-3" id="rowSelect" onchange="filterRooms()">
                        <option value="">-- Chọn dãy --</option>
                        <?php
                        $query_day = mysqli_query($mysqli, "SELECT * FROM tbl_day");
                        while ($day_row = mysqli_fetch_assoc($query_day)) { ?>
                            <option value="<?php echo $day_row['id_day']; ?>" data-tenday="<?php echo $day_row['tenday']; ?>">
                                <?php echo $day_row['tenday']; ?>
                            </option>
                        <?php } ?>
                    </select>

                    <select name="id_phong" id="id_phong" class="form-select" onchange="updateRoomInfo()">
                        <option value="">-- Chọn phòng --</option>
                        <?php
                        $query_phong = mysqli_query($mysqli, "
                        SELECT p.*, l.tenloaiphong, k.tenday 
                        FROM tbl_phong p 
                        JOIN tbl_loaiphong l ON p.id_loaiphong = l.id_loaiphong
                        JOIN tbl_day k ON p.id_day = k.id_day
                        ");
                        while ($phong_row = mysqli_fetch_assoc($query_phong)) { ?>
                            <option value="<?php echo $phong_row['id_phong']; ?>"
                                data-dongia="<?php echo $phong_row['dongia']; ?>"
                                data-loaiphong="<?php echo $phong_row['tenloaiphong']; ?>"
                                data-tenday="<?php echo $phong_row['tenday']; ?>"
                                data-succhua="<?php echo $phong_row['succhua']; ?>"
                                data-slsinhvien="<?php echo $phong_row['slsv']; ?>"
                                data-idday="<?php echo $phong_row['id_day']; ?>">
                                <?php echo $phong_row['tenphong']; ?>
                            </option>
                        <?php } ?>
                    </select>
                    <div class="mt-3">
                        <p>Thông tin phòng:</p>
                        <p>Đơn giá: <span id="price">N/A</span></p>
                        <p>Loại phòng: <span id="roomType">N/A</span></p>
                        <p>Tên dãy: <span id="roomRow">N/A</span></p>
                        <p>Sức chứa: <span id="roomCapacity">N/A</span></p>
                        <p>Số lượng sinh viên hiện tại: <span id="currentStudents">N/A</span></p>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Xác nhận</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    </div>
                </form>
            </div>
        </div>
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
        updateRoomInfo(); // Cập nhật thông tin phòng
    }

    function updateRoomInfo() {
        const roomSelect = document.getElementById('id_phong');
        const selectedOption = roomSelect.options[roomSelect.selectedIndex];

        if (selectedOption.value) {
            document.getElementById('price').innerText = selectedOption.getAttribute('data-dongia');
            document.getElementById('roomType').innerText = selectedOption.getAttribute('data-loaiphong');
            document.getElementById('roomRow').innerText = selectedOption.getAttribute('data-tenday');
            document.getElementById('roomCapacity').innerText = selectedOption.getAttribute('data-succhua');
            document.getElementById('currentStudents').innerText = selectedOption.getAttribute('data-slsinhvien');
        } else {
            // Nếu không có phòng nào được chọn, reset thông tin
            document.getElementById('price').innerText = 'N/A';
            document.getElementById('roomType').innerText = 'N/A';
            document.getElementById('roomRow').innerText = 'N/A';
            document.getElementById('roomCapacity').innerText = 'N/A';
            document.getElementById('currentStudents').innerText = 'N/A';
        }
    }
</script>
</script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"> </script>
<link rel="stylesheet" href="css/style_css.css">