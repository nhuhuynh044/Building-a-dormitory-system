<?php
$id_sinhvien = $_SESSION['id_sinhvien']; 

$sql = "SELECT * FROM tbl_sinhvien WHERE id_sinhvien = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $id_sinhvien); 
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
} else {
    echo "Không tìm thấy thông tin.";
    exit; 
}
$stmt->close();
?>

<body>
<div class="infor-sinhvien">
    <div class="user-profile">
        <img src="../../../img/profile.png" alt="User Image" class="user-image">
        <h2 class="title-sinhvien">Thông tin cá nhân</h2>
    </div>
    <div class="info-container">
        <div class="info-row">
            <span class="label-ttsv">Họ và tên:</span>
            <span class="value-ttsv"><?php echo ($row['hoten']); ?></span>
        </div>
        <div class="divider"></div>
        <div class="info-row">
            <span class="label-ttsv">Mã số sinh viên:</span>
            <span class="value-ttsv"><?php echo ($row['mssv']); ?></span>
        </div>
        <div class="divider"></div>
        <div class="info-row">
            <span class="label-ttsv">Giới Tính:</span>
            <span class="value-ttsv"><?php echo ($row['gioitinh']); ?></span>
        </div>
        <div class="divider"></div>
        <div class="info-row">
            <span class="label-ttsv">Lớp:</span>
            <span class="value-ttsv"><?php echo ($row['tenlop']); ?></span>
        </div>
        <div class="divider"></div>
        <div class="info-row">
            <span class="label-ttsv">Tên ngành:</span>
            <span class="value-ttsv"><?php echo ($row['nganh']); ?></span>
        </div>
        <div class="divider"></div>
        <div class="info-row">
            <span class="label-ttsv">Khóa:</span>
            <span class="value-ttsv"><?php echo ($row['khoa']); ?></span>
        </div>
        <div class="divider"></div>
        <div class="info-row">
            <span class="label-ttsv">Khoa:</span>
            <span class="value-ttsv"><?php echo ($row['tenkhoa']); ?></span>
        </div>
        <div class="divider"></div>
        <div class="info-row">
            <span class="label-ttsv">Địa chỉ:</span>
            <span class="value-ttsv"><?php echo ($row['diachi']); ?></span>
        </div>
        <div class="divider"></div>
        <div class="info-row">
            <span class="label-ttsv">Số điện thoại:</span>
            <span class="value-ttsv"><?php echo ($row['sdt']); ?></span>
        </div>
    </div>
    
    <div class="btn-container-updateinfor">
        <a href="index.php?quanly=suathongtin" class="btn-updateinfor">Cập nhật thông tin</a>
    </div>
</div>
</body>
</html>