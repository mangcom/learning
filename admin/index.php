<?php
// โฟลเดอร์ admin ไม่มีหน้าแรกของตัวเอง: ส่งต่อไปหน้า login
// (login.php จะส่งต่อไป sync.php เองถ้าเข้าสู่ระบบไว้แล้ว)
header('Location: login.php');
exit;
