<?php
include("../../config/config.php");
$id = $_GET['id'];
$sql = "UPDATE tbl_csvc SET trang_thai = 'Đã xử lý' WHERE id_csvc = '$id'";
$query = mysqli_query($mysqli, $sql);
header("Location: ../../index.php?action=quanlycsvc&query=csvc");
exit();
?>