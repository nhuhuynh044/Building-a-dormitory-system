<?php
$id_sinhvien = $_SESSION['id_sinhvien'];
$id_sinhvien = $_SESSION['id_sinhvien'];
$sql = "SELECT 
            h.id_hd AS id_hdphong, 
            sv.hoten, 
            sv.mssv,
            p.tenphong, 
            d.tenday, 
            dk.ngay_dangky,
            h.ngay_hethan,
            h.tong_tien,
            h.trangthai
        FROM 
            tbl_hdphong AS h
        JOIN 
            tbl_dangky AS dk ON h.id_dangky = dk.id_dangky
        JOIN 
            tbl_sinhvien AS sv ON dk.id_sinhvien = sv.id_sinhvien
        JOIN 
            tbl_phong AS p ON dk.id_phong = p.id_phong
        JOIN 
            tbl_day AS d ON dk.id_day = d.id_day
        WHERE 
            sv.id_sinhvien = '$id_sinhvien';";  // Thêm điều kiện WHERE

$query = mysqli_query($mysqli, $sql);
$row = mysqli_fetch_assoc($query);
?>

<body>
    <div class="infor-sinhvien">
        <div id="info-container">
            <div class="user-profile">
                <img src="../../../img/profile.png" alt="User Image" class="user-image">
                <h2 class="title-sinhvien">Thông tin hợp đồng</h2>
            </div>
            <div class="info-container">
                <div class="info-row">
                    <span class="label-ttsv">Họ và tên:</span>
                    <span class="value-ttsv"><?php echo htmlspecialchars($row['hoten']); ?></span>
                </div>
                <div class="divider"></div>
                <div class="info-row">
                    <span class="label-ttsv">Mã số sinh viên:</span>
                    <span class="value-ttsv"><?php echo htmlspecialchars($row['mssv']); ?></span>
                </div>
                <div class="divider"></div>
                <div class="info-row">
                    <span class="label-ttsv">Tên Phòng:</span>
                    <span class="value-ttsv"><?php echo htmlspecialchars($row['tenphong']); ?></span>
                </div>
                <div class="divider"></div>
                <div class="info-row">
                    <span class="label-ttsv">Tên dãy:</span>
                    <span class="value-ttsv"><?php echo htmlspecialchars($row['tenday']); ?></span>
                </div>
                <div class="divider"></div>
                <div class="info-row">
                    <span class="label-ttsv">Ngày đăng ký:</span>
                    <span class="value-ttsv"><?php echo date("d/m/Y", strtotime($row['ngay_dangky'])); ?></span>
                </div>
                <div class="divider"></div>
                <div class="info-row">
                    <span class="label-ttsv">Ngày hết hạn:</span>
                    <span class="value-ttsv"><?php echo date("d/m/Y", strtotime($row['ngay_hethan'])); ?></span>
                </div>
                <div class="divider"></div>
                <div class="info-row">
                    <span class="label-ttsv">Tổng tiền:</span>
                    <span class="value-ttsv"><?php echo htmlspecialchars($row['tong_tien']); ?></span>
                </div>
                <div class="divider"></div>
                <div class="info-row">
                    <span class="label-ttsv">Trạng thái:</span>
                    <span class="value-ttsv"><?php echo htmlspecialchars($row['trangthai']); ?></span>
                </div>
            </div>
        </div>
        <div class="btn-container-updateinfor">
            <button onclick="printContent()" class="btn btn-primary">In Hợp Đồng</button>
        </div>
    </div>
    <script>
        function printContent() {
            var originalContent = document.body.innerHTML;
            var printContent = document.getElementById('info-container').innerHTML;
            document.body.innerHTML = printContent;
            window.print();
            document.body.innerHTML = originalContent;
        }
    </script>
</body>

</html>