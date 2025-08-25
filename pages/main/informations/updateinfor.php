<?php
$id_sinhvien = $_SESSION['id_sinhvien'];
$sql_sua_thongtin = "SELECT * FROM tbl_sinhvien WHERE id_sinhvien = ?";
$stmt = $mysqli->prepare($sql_sua_thongtin);
$stmt->bind_param("i", $id_sinhvien);
$stmt->execute();
$query_sua_thongtin = $stmt->get_result();

if ($query_sua_thongtin->num_rows > 0) {
    $row = $query_sua_thongtin->fetch_assoc();
} else {
    echo "Không tìm thấy thông tin.";
    exit;
}
$stmt->close();
?>

<p class="title_suasp">Cập nhật thông tin cá nhân</p>
<table class="tb-update">
    <tr>
        <td class="tb-update1">Mã Số Sinh Viên :</td>
        <td class="text-update1"><input type="text" value="<?php echo ($row['mssv']); ?>" name="mssv" readonly></td>
    </tr>
    <tr>
        <td class="tb-update1">Họ Tên :</td>
        <td class="text-update1"><input type="text" value="<?php echo ($row['hoten']); ?>" name="hoten" readonly></td>
    </tr>
    <tr>
        <td class="tb-update1">Giới Tính :</td>
        <td class="text-update1"><input type="text" value="<?php echo ($row['gioitinh']); ?>" name="gioitinh" readonly></td>
    </tr>
    <tr>
        <td class="tb-update1">Tên Lớp :</td>
        <td class="text-update1"><input type="text" value="<?php echo ($row['tenlop']); ?>" name="tenlop" readonly></td>
    </tr>
    <tr>
        <td class="tb-update1">Tên Ngành :</td>
        <td class="text-update1"><input type="text" value="<?php echo ($row['nganh']); ?>" name="tennganh" readonly></td>
    </tr>
    <tr>
        <td class="tb-update1">Khóa :</td>
        <td class="text-update1"><input type="text" value="<?php echo ($row['khoa']); ?>" name="khoa" readonly></td>
    </tr>
    <tr>
        <td class="tb-update1">Tên Khoa :</td>
        <td class="text-update1"><input type="text" value="<?php echo ($row['tenkhoa']); ?>" name="tenkhoa" readonly></td>
    </tr>
    <tr>
        <td class="titlte-canhbao">
        </td>
        <td class="titlte-canhbao">
        <p>Chỉ được phép sửa nội dung dưới đây:</p>
        </td>
    </tr>
    <form method="POST" action="../../../pages/main/informations/xulyinfor.php" enctype="multipart/form-data">
        <tr>
            <td class="tb-update1">Địa Chỉ :</td>
            <td class="text-update1"><input type="text" value="<?php echo ($row['diachi']); ?>" name="diachi"></td>
        </tr>
        <tr>
            <td class="tb-update1">Số Điện Thoại :</td>
            <td class="text-update1"><input type="text" value="<?php echo ($row['sdt']); ?>" name="sdt"></td>
        </tr>
        <tr>
            <td colspan="2"><input type="hidden" name="id_sinhvien" value="<?php echo $row['id_sinhvien']; ?>">
                <input type="submit" name="capnhat" value="Cập Nhật" class="submit-update1">
            </td>
            <td colspan="2"><input type="hidden" name="id_sinhvien" value="<?php echo $row['id_sinhvien']; ?>">
                <input type="submit" name="thoat" value="Thoát" class="submit-update2">
            </td>
        </tr>
    </form>
</table>