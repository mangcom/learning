<?php
// รับการนับจาก assets/js/view-counter.js แล้วตอบยอดของหน้านั้น (หน้าแรกตอบยอดรวมทั้งเว็บ)
// POST = นับเพิ่ม 1, GET = ขอดูยอดอย่างเดียว
require_once __DIR__ . '/admin/visits.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$post = $_SERVER['REQUEST_METHOD'] === 'POST';
$page = $_REQUEST['page'] ?? '';
if (!is_string($page) || !visit_page_ok($page) || ($_SERVER['HTTP_SEC_FETCH_SITE'] ?? 'same-origin') !== 'same-origin') {
    http_response_code(400);
    exit('{}');
}

// ไม่นับบอต และไม่นับผู้ดูแลที่เข้าสู่ระบบ Admin อยู่
if ($post && preg_match('~bot|crawl|spider|slurp|headless|preview~i', $_SERVER['HTTP_USER_AGENT'] ?? '')) {
    $post = false;
}
if ($post && isset($_COOKIE[session_name()])) {
    session_start(['read_and_close' => true]);
    $post = empty($_SESSION['sync_authenticated']);
}

try {
    $db = visit_db();
    if ($post) {
        $day = visit_today()->format('Y-m-d');
        $db->prepare('INSERT INTO views VALUES (?, ?, 1) ON CONFLICT (day, page) DO UPDATE SET n = n + 1')->execute([$day, $page]);
        if (($_POST['first'] ?? '') === '1') {
            $db->prepare('INSERT INTO visitors VALUES (?, 1) ON CONFLICT (day) DO UPDATE SET n = n + 1')->execute([$day]);
        }
    }
    if ($page === 'home') {
        $n = $db->query('SELECT COALESCE(SUM(n), 0) FROM views')->fetchColumn();
    } else {
        $q = $db->prepare('SELECT COALESCE(SUM(n), 0) FROM views WHERE page = ?');
        $q->execute([$page]);
        $n = $q->fetchColumn();
    }
    echo json_encode(['views' => (int) $n]);
} catch (Throwable $e) {
    error_log('visit counter: ' . $e->getMessage());
    http_response_code(503);
    echo '{}';
}
