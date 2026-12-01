<?php
$shopName = 'ร้านกาแฟ ITM Coffee';   //เพิ่ม;ลงไป//
$now = date_default_timezone_set('Asia/Bangkok');  //เติมdate_default_timezone_set('Asia/Bangkok');///

?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">     //! เพิ่มโค้ดลงไป !//  
  <title>ร้านค้า</title>
</head>
<body>
  <h1><?= $shopName ?></h1>
  <p>เวลา: <?= $now ?></p>
</body>
</html>
