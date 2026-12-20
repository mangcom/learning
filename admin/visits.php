<?php
// นับการเข้าดูหน้าเว็บ ใช้ร่วมกันโดย counter.php (บันทึก) และ admin/stats.php (สรุป)
// เก็บเฉพาะยอดรวมต่อวันต่อหน้า ไม่เก็บ IP ชื่อ หรือข้อมูลที่ระบุตัวผู้ชม

const VISIT_COURSES = [
    'server'   => 'ระบบปฏิบัติการเครื่องแม่ข่าย',
    'frontend' => 'การพัฒนาซอฟต์แวร์ด้วยเทคโนโลยี Front-End',
    'backend'  => 'การพัฒนาซอฟต์แวร์ด้วยเทคโนโลยี Back-End',
    'database' => 'เทคโนโลยีการจัดการฐานข้อมูล',
    'devops'   => 'การพัฒนาซอฟต์แวร์รูปแบบเดฟออฟส์',
    'git'      => 'การพัฒนาระบบร่วมกันด้วยแพลตฟอร์ม',
];

function visit_db(): PDO
{
    $dir = __DIR__ . '/data'; // อยู่ใน .gitignore การ Pull จึงไม่ล้างยอด
    if (!is_dir($dir) && !@mkdir($dir, 0770, true) && !is_dir($dir)) {
        throw new RuntimeException('สร้างโฟลเดอร์ admin/data ไม่ได้ ตรวจสิทธิ์เขียนของเว็บเซิร์ฟเวอร์');
    }
    $db = new PDO('sqlite:' . $dir . '/visits.sqlite', null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT => 3,
    ]);
    $db->exec('CREATE TABLE IF NOT EXISTS views (day TEXT NOT NULL, page TEXT NOT NULL, n INTEGER NOT NULL, PRIMARY KEY (day, page))');
    $db->exec('CREATE TABLE IF NOT EXISTS visitors (day TEXT PRIMARY KEY, n INTEGER NOT NULL)');
    return $db;
}

function visit_today(): DateTimeImmutable
{
    return new DateTimeImmutable('today', new DateTimeZone('Asia/Bangkok'));
}

/** รับเฉพาะหน้าแรกและหน้าที่มีไฟล์จริงในโฟลเดอร์วิชา จึงส่งชื่ออื่นเข้ามาปนไม่ได้ */
function visit_page_ok(string $page): bool
{
    if ($page === 'home') {
        return true;
    }
    return preg_match('~^([a-z]+)/[a-z0-9_-]+$~D', $page, $m) === 1
        && isset(VISIT_COURSES[$m[1]])
        && is_file(dirname(__DIR__) . "/$page.php");
}

/** ชื่อที่อ่านได้ของหน้า เอามาจาก <title> ของไฟล์ */
function visit_title(string $page): string
{
    if ($page === 'home') {
        return 'หน้าแรกของเว็บ';
    }
    if (str_ends_with($page, '/index')) {
        return 'หน้าหลักวิชา';
    }
    $file = dirname(__DIR__) . "/$page.php";
    if (is_file($file) && preg_match('~<title>([^<]+)</title>~', (string) file_get_contents($file, false, null, 0, 8192), $m)) {
        return html_entity_decode(trim($m[1]), ENT_QUOTES, 'UTF-8');
    }
    return $page;
}
