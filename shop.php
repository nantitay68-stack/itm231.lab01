<?php
// ตั้งค่าภาษาไทยและเวลาประเทศไทย
header('Content-Type: text/html; charset=utf-8');
date_default_timezone_set('Asia/Bangkok');

// ตัวแปรสินค้าแนะนำ
$featured = "อเมริกาโน่เย็น";
$price = 55;
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ร้านกาแฟ</title>
</head>
<body>
    <h1>ยินดีต้อนรับสู่ร้านกาแฟ</h1>
    <p>เวลาปัจจุบัน: <?php echo date("d/m/Y H:i:s"); ?></p>
    <?php
        echo "<p>สินค้าแนะนำวันนี้: $featured ราคา $price บาท</p>";
    ?>
</body>
</html>