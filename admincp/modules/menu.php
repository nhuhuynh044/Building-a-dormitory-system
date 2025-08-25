<?php
if (isset($_GET['logout']) && $_GET['logout'] == 1) {
    unset($_SESSION['login']);
    header('Location:login.php');
}
?>
<?php
session_start();

if (isset($_SESSION['login'])) {
    $tenad = $_SESSION['login'];
} else {
    $tenad = "";
}
?>
<div class="menu">
    <div class="dropdown">
        <i class="fas fa-user"></i><span class="text_icon"><?php echo $tenad; ?></span>
        <div class="dropdown-content">
            <a href="index.php?logout=1">Đăng Xuất</a>
        </div>
    </div>
    <div class="dropdown">
        <a href="index.php?action=quanlyxetduyet&query=xetduyet">Quản Lí Xét Duyệt</a>
        <div class="dropdown-content">
            <a href="index.php?action=quanlyxetduyet&query=xetduyet">Xét Duyệt Đăng Ký</a>
            <a href="index.php?action=quanlyxetduyet&query=doiphong">Xét Duyệt Đổi Phòng</a>
            <a href="index.php?action=quanlyxetduyet&query=traphong">Xét Duyệt Trả Phòng</a>
        </div>
    </div>
    <div class="dropdown">
        <a href="">Quản Lí Phòng</a>
        <div class="dropdown-content">
            <a href="index.php?action=quanlyphong&query=them">Thêm Phòng</a>
            <a href="index.php?action=quanlyphong&query=hopdong">Hợp Đồng</a>
            <a href="index.php?action=quanlyphong&query=dango">Danh sách sv của phòng</a>
        </div>
    </div>
    <div class="dropdown">
        <a href="index.php?action=quanlydiennuoc&query=themdiennuoc">Quản Lí Điện Nước</a>
        <div class="dropdown-content">
            <a href="index.php?action=quanlydiennuoc&query=themdiennuoc">Thêm Điện Nước</a>
        </div>
    </div>
    <a href="index.php?action=quanlycsvc&query=csvc">Quản Lí Sửa CSVC</a>
    <div class="dropdown">
        <a href="">Quản Lí Danh Sách Đóng Phí</a>
        <div class="dropdown-content">
            <a href="index.php?action=danhsachdongphi&query=dongphi">Danh Sách Phí KTX</a>
            <a href="index.php?action=danhsachdongphi&query=phidiennuoc">Danh Sách Phí Điện Nước</a>
        </div>
    </div>
</div>