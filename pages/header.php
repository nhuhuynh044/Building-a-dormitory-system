<header>
    <div class="logo-container">
        <div class="logo">
            <img src="img/logo1.png" alt="Logo2.jpg" class="logo-img">
        </div>
        <div class="tieude-sv">
            <img src="img/title-sv.png" alt="">
        </div>
        <div class="user-info">
            Xin chào, <?php echo ($_SESSION['hoten']); ?>
            <i class="fas fa-user icon" onclick="toggleDropdown()"></i>
            <div id="dropdown" class="dropdown">
                <a href="index.php?quanly=thongtinsv">Thông tin cá nhân</a>
                <a href="pages/main/logout.php">Đăng xuất</a>
            </div>
        </div>
    </div>
</header>
<div class="menu">
    <a class="navbar-brand" href="index.php?quanly=xemphong">Xem tình trạng phòng</a>
    <a class="navbar-brand" href="index.php?quanly=dangki">Đăng ký ở</a>
    <a class="navbar-brand" href="index.php?quanly=csvc">Đăng kí sửa cơ sở vật chất</a>
</div>