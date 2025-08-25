<main>
   <?php
   if (isset($_GET['quanly'])) {
      $tam = $_GET['quanly'];
   } else {
      $tam = '';
   }
   if ($tam == 'thongtinsv') {
      include('main/informations/inforsv.php');
   } elseif ($tam == 'suathongtin') {
      include('main/informations/updateinfor.php');
   }elseif ($tam == 'capnhat') {
      include('main/informations/xulyinfor.php');
   }elseif ($tam == 'xemphong') {
      include('main/xemphong/xemphong.php');
   }elseif ($tam == 'timkiem') {
      include('main/xemphong/timkiem.php');
   }elseif ($tam == 'dangki') {
      include('main/dangki/dangki.php');
   }elseif ($tam == 'thanhtoandiennuoc') {
      include('main/dangki/thanhtoandiennuoc.php');
   }elseif ($tam == 'xuly_thanhtoan') {
      include('main/dangki/xuly_thanhtoan.php');
   }elseif ($tam == 'yeucau') {
      include('main/dangki/yeucaudk.php');
   }elseif ($tam == 'doiphong') {
      include('main/dangki/doiphong.php');
   }elseif ($tam == 'traphong') {
      include('main/dangki/traphong.php');
   }elseif ($tam == 'fetch_rooms') {
      include('main/dangki/fetch_rooms.php');
   }elseif ($tam == 'csvc') {
      include('main/csvc/csvc.php');
   }elseif ($tam == 'hopdong') {
      include('main/dangki/hopdong.php');
   }
   ?>
</main>