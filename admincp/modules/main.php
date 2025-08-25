<main>
   <?php
   if(isset($_GET['action']) && isset($_GET['query'])){
      $tam = $_GET['action'];
      $query = $_GET['query'];
   } else{
      $tam= '';
      $query='';
   }
   if($tam=='quanlyphong' && $query=='them'){
      include('modules/quanlyphong/them.php');
      include('modules/quanlyphong/lietke.php');
   }elseif($tam=='quanlyphong' && $query=='sua'){
      include('modules/quanlyphong/sua.php');
   }elseif($tam=='quanlyphong' && $query=='hopdong'){
      include('modules/quanlyphong/quanlihd.php');
   }elseif($tam=='quanlyphong' && $query=='dango'){
      include('modules/quanlyphong/dasvdango.php');
   }elseif($tam=='quanlyxetduyet'&& $query=='xetduyet'){
      include 'modules/quanlyxetduyet/xetduyet.php';
   }elseif($tam=='quanlyxetduyet'&& $query=='doiphong'){
      include 'modules/quanlyxetduyet/doiphong.php';
   }elseif($tam=='quanlyxetduyet'&& $query=='traphong'){
      include 'modules/quanlyxetduyet/traphong.php';
   }elseif($tam=='quanlydiennuoc' && $query=='themdiennuoc'){
      include('modules/quanlydiennuoc/themdiennuoc.php');
      include('modules/quanlydiennuoc/lietke.php');
   }elseif($tam=='quanlydiennuoc' && $query=='sua'){
      include('modules/quanlydiennuoc/sua.php');
   }elseif($tam=='quanlycsvc' && $query=='csvc'){
      include('modules/quanlycsvc/csvc.php');
   }elseif($tam=='danhsachdongphi' && $query=='dongphi'){
      include('modules/danhsachdongphi/phiktx.php');
   }elseif($tam=='danhsachdongphi' && $query=='phidiennuoc'){
      include('modules/danhsachdongphi/phidiennuoc.php');
   }elseif($tam=='quanlyxetduyet' && $query=='timkiem'){
      include('modules/quanlyxetduyet/timkiem.php');
   }else{
      include('modules/dashboard.php');
   }
   ?>
</main>