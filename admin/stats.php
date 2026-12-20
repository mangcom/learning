<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/visits.php';
require_login();

$h = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
$num = fn($n) => number_format((int) $n);

// ช่วงเวลา: จำนวนวัน (0 = ทั้งหมด) และความกว้างของแต่ละแท่งในกราฟ
$ranges = ['7' => ['7 วัน', 'day'], '30' => ['30 วัน', 'day'], '120' => ['ภาคเรียน 120 วัน', 'week'], '0' => ['ทั้งหมด', 'month']];
$range = (string) ($_GET['days'] ?? '30');
if (!isset($ranges[$range])) {
    $range = '30';
}
[$rangeName, $step] = $ranges[$range];
$today = visit_today();

$error = null;
$pages = $bars = $byCourse = [];
$total = $todayViews = $visitors = 0;
try {
    $db = visit_db();
    $first = $db->query('SELECT MIN(day) FROM views')->fetchColumn() ?: $today->format('Y-m-d');
    $from = $range === '0' ? new DateTimeImmutable($first, $today->getTimezone()) : $today->modify('-' . ((int) $range - 1) . ' days');
    $since = $from->format('Y-m-d');

    $q = $db->prepare('SELECT page, SUM(n) AS n FROM views WHERE day >= ? GROUP BY page ORDER BY n DESC, page');
    $q->execute([$since]);
    $pages = $q->fetchAll();
    $q = $db->prepare('SELECT COALESCE(SUM(n), 0) FROM visitors WHERE day >= ?');
    $q->execute([$since]);
    $visitors = (int) $q->fetchColumn();
    $q = $db->prepare('SELECT COALESCE(SUM(n), 0) FROM views WHERE day = ?');
    $q->execute([$today->format('Y-m-d')]);
    $todayViews = (int) $q->fetchColumn();

    // รวมยอดต่อวันเข้าเป็นแท่ง วันที่ไม่มีคนเข้าต้องเป็น 0 ไม่ใช่หายไป
    $q = $db->prepare('SELECT day, SUM(n) AS n FROM views WHERE day >= ? GROUP BY day');
    $q->execute([$since]);
    $perDay = $q->fetchAll(PDO::FETCH_KEY_PAIR);
    $months = ['', 'ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
    for ($d = $from; $d <= $today; $d = $d->modify('+1 day')) {
        $start = $step === 'week' ? $d->modify('monday this week') : ($step === 'month' ? $d->modify('first day of this month') : $d);
        $key = $start->format('Y-m-d');
        $short = $step === 'month' ? $months[(int) $start->format('n')] . ' ' . ((int) $start->format('Y') + 543) : $start->format('j') . ' ' . $months[(int) $start->format('n')];
        $bars[$key] ??= ['label' => $short, 'n' => 0];
        $bars[$key]['n'] += (int) ($perDay[$d->format('Y-m-d')] ?? 0);
    }
} catch (Throwable $e) {
    $error = $e->getMessage();
}

foreach ($pages as $p) {
    $total += $p['n'];
    $course = strtok($p['page'], '/');
    if (isset(VISIT_COURSES[$course])) {
        $byCourse[$course][] = $p;
    }
}
$sum = fn($c) => array_sum(array_column($byCourse[$c] ?? [], 'n'));
$courses = array_keys(VISIT_COURSES);
usort($courses, fn($a, $b) => $sum($b) <=> $sum($a)); // วิชาที่มีคนดูมากอยู่บน
$bars = array_values($bars);
$max = max(1, ...array_column($bars, 'n'), ...[0]);
$stepName = ['day' => 'รายวัน', 'week' => 'รายสัปดาห์ (วันที่คือวันจันทร์)', 'month' => 'รายเดือน'][$step];
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สถิติการเข้าดูบทเรียน</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .st { max-width: 1000px; margin: 30px auto 60px; color: #0f172a; }
        .st-top, .st-range { display: flex; flex-wrap: wrap; gap: 8px 16px; align-items: center; }
        .st-top { justify-content: space-between; margin-bottom: 20px; font-size: 0.95rem; }
        .st-top a { color: #1d4ed8; }
        .st-range { gap: 8px; margin-bottom: 20px; }
        .st-range a { border: 1px solid #94a3b8; border-radius: 6px; padding: 6px 14px; text-decoration: none; color: #0f172a; background: #fff; font-size: 0.92rem; }
        .st-range a[aria-current] { background: #1e3a8a; border-color: #1e3a8a; color: #fff; }
        .st-box { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 22px; margin-bottom: 22px; }
        .st-box h3 { margin: 0 0 4px; font-size: 1.1rem; }
        .st-note { color: #475569; font-size: 0.88rem; margin: 0 0 14px; }
        .st-tiles { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 14px; margin-bottom: 22px; }
        .st-tiles div { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px 20px; color: #475569; font-size: 0.9rem; }
        .st-tiles strong { display: block; font-size: 1.9rem; line-height: 1.3; color: #0f172a; }
        .st-plot { display: flex; align-items: flex-end; gap: 2px; height: 170px; border-bottom: 1px solid #94a3b8; border-top: 1px dashed #e2e8f0; }
        .st-col { flex: 1; min-width: 0; height: 100%; display: flex; align-items: flex-end; justify-content: center; position: relative; }
        .st-col i { display: block; width: 100%; max-width: 24px; background: #2563eb; border-radius: 4px 4px 0 0; }
        .st-col:hover, .st-col:focus-visible { background: #f1f5f9; outline: none; }
        .st-col:hover::after, .st-col:focus-visible::after { content: attr(data-tip); position: absolute; top: 4px; left: 50%; transform: translateX(-50%); background: #0f172a; color: #fff; font-size: 0.82rem; padding: 4px 10px; border-radius: 6px; white-space: nowrap; z-index: 2; pointer-events: none; }
        .st-col:nth-child(-n+3):hover::after, .st-col:nth-child(-n+3):focus-visible::after { left: 0; transform: none; }
        .st-col:nth-last-child(-n+3):hover::after, .st-col:nth-last-child(-n+3):focus-visible::after { left: auto; right: 0; transform: none; }
        .st-axis { display: flex; justify-content: space-between; color: #475569; font-size: 0.82rem; margin-top: 6px; }
        .st table { width: 100%; border-collapse: collapse; font-size: 0.93rem; }
        .st th { text-align: left; color: #475569; font-weight: 600; font-size: 0.85rem; }
        .st th, .st td { padding: 8px; border-bottom: 1px solid #e2e8f0; vertical-align: top; overflow-wrap: anywhere; }
        .st .n { text-align: right; white-space: nowrap; font-variant-numeric: tabular-nums; width: 5.5em; }
        .st td a { color: #1d4ed8; }
        .st-bar { height: 6px; background: #2563eb; border-radius: 0 4px 4px 0; margin-top: 5px; min-width: 2px; }
        .st summary { cursor: pointer; color: #1d4ed8; font-size: 0.9rem; padding: 8px 0; }
        @media (max-width: 640px) {
            .st-top1 thead { display: none; }
            .st-top1 tr { display: block; padding: 10px 0; border-bottom: 1px solid #e2e8f0; }
            .st-top1 td { display: block; border: 0; padding: 2px 0; }
            .st-top1 td.n { display: inline-block; width: auto; margin-right: 18px; text-align: left; color: #475569; }
            .st-top1 td.n::before { content: attr(data-h) " "; }
            .st-top1 td.n::after { content: " ครั้ง"; }
        }
    </style>
</head>

<body style="background-color: #f8fafc;">

    <div class="page-header" style="background-color: var(--secondary); color: var(--white); padding: 40px 0;">
        <div class="container">
            <h2 style="margin:0;">📊 สถิติการเข้าดูบทเรียน</h2>
            <p style="margin: 8px 0 0 0;">เปิดหน้าเดิมซ้ำใน 30 นาทีนับเป็นครั้งเดียว ไม่นับบอตและผู้ดูแลที่เข้าสู่ระบบอยู่</p>
        </div>
    </div>

    <div class="container st">
        <div class="st-top">
            <span><a href="sync.php">🔄 Sync จาก GitHub</a> · <strong>📊 สถิติการเข้าดู</strong> · <a href="../index.php">🏠 หน้าเว็บ</a></span>
            <a href="logout.php">ออกจากระบบ ➔</a>
        </div>

        <?php if ($error !== null): ?>
            <div class="error-alert-box"><span class="error-title">⚠️ อ่านสถิติไม่ได้: <?php echo $h($error); ?></span></div>
        <?php endif; ?>

        <nav class="st-range" aria-label="ช่วงเวลา">
            <?php foreach ($ranges as $key => [$name]): ?>
                <a href="?days=<?php echo $key; ?>"<?php echo (string) $key === $range ? ' aria-current="true"' : ''; ?>><?php echo $name; ?></a>
            <?php endforeach; ?>
        </nav>

        <div class="st-tiles">
            <div><strong><?php echo $num($total); ?></strong>ครั้งที่เข้าดู (<?php echo $rangeName; ?>)</div>
            <div><strong><?php echo $num($todayViews); ?></strong>ครั้งที่เข้าดูวันนี้</div>
            <div><strong><?php echo $num($visitors); ?></strong>ผู้ชม (<?php echo $rangeName; ?>) นับคนละครั้งต่อวันต่อเบราว์เซอร์</div>
        </div>

        <div class="st-box">
            <h3>🏆 หน้าที่เข้าดูมากที่สุดของแต่ละรายวิชา</h3>
            <p class="st-note">อันดับหนึ่งคิดจากหน้าบทเรียน ไม่รวมหน้าหลักวิชา ซึ่งทุกคนต้องผ่าน ส่วนยอดรวมนับทุกหน้า</p>
            <table class="st-top1">
                <thead><tr><th>รายวิชา</th><th>หน้าที่ดูมากที่สุด</th><th class="n">ครั้ง</th><th class="n">รวมทั้งวิชา</th></tr></thead>
                <tbody>
                    <?php foreach ($courses as $c): $lessons = array_values(array_filter($byCourse[$c] ?? [], fn($p) => $p['page'] !== "$c/index")); ?>
                        <tr>
                            <td><a href="#<?php echo $c; ?>"><?php echo $h(VISIT_COURSES[$c]); ?></a></td>
                            <td><?php echo $lessons ? $h(visit_title($lessons[0]['page'])) : 'ยังไม่มีคนเปิดหน้าบทเรียน'; ?></td>
                            <td class="n" data-h="หน้านี้"><?php echo $num($lessons[0]['n'] ?? 0); ?></td>
                            <td class="n" data-h="รวมทั้งวิชา"><?php echo $num($sum($c)); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($bars): ?>
            <div class="st-box">
                <h3>📈 จำนวนครั้งที่เข้าดู<?php echo $stepName; ?></h3>
                <p class="st-note">แท่งสูงสุด <?php echo $num(max(array_column($bars, 'n'))); ?> ครั้ง ชี้ที่แท่งเพื่อดูตัวเลข</p>
                <div class="st-plot">
                    <?php foreach ($bars as $b): $tip = $b['label'] . ': ' . $num($b['n']) . ' ครั้ง'; ?>
                        <div class="st-col" tabindex="0" role="img" aria-label="<?php echo $h($tip); ?>" data-tip="<?php echo $h($tip); ?>"><?php if ($b['n']): ?><i style="height:<?php echo round($b['n'] / $max * 100, 2); ?>%"></i><?php endif; ?></div>
                    <?php endforeach; ?>
                </div>
                <div class="st-axis"><span><?php echo $h($bars[0]['label']); ?></span><?php if (count($bars) > 1): ?><span><?php echo $h(end($bars)['label']); ?></span><?php endif; ?></div>
                <details>
                    <summary>ดูเป็นตาราง</summary>
                    <table>
                        <thead><tr><th>ช่วง</th><th class="n">ครั้ง</th></tr></thead>
                        <tbody><?php foreach (array_reverse($bars) as $b): ?><tr><td><?php echo $h($b['label']); ?></td><td class="n"><?php echo $num($b['n']); ?></td></tr><?php endforeach; ?></tbody>
                    </table>
                </details>
            </div>
        <?php endif; ?>

        <?php foreach ($courses as $c): $list = $byCourse[$c] ?? []; ?>
            <div class="st-box" id="<?php echo $c; ?>">
                <h3><?php echo $h(VISIT_COURSES[$c]); ?></h3>
                <p class="st-note">รวม <?php echo $num($sum($c)); ?> ครั้ง ใน <?php echo count($list); ?> หน้าที่มีคนเปิด</p>
                <?php if ($list): ?>
                    <table>
                        <thead><tr><th style="width:2.5em">#</th><th>หน้า</th><th class="n">ครั้ง</th></tr></thead>
                        <tbody>
                            <?php foreach ($list as $i => $p): ?>
                                <tr>
                                    <td><?php echo $i + 1; ?></td>
                                    <td><a href="../<?php echo $h($p['page']); ?>.php"><?php echo $h(visit_title($p['page'])); ?></a><div class="st-bar" style="width:<?php echo round($p['n'] / $list[0]['n'] * 100, 2); ?>%"></div></td>
                                    <td class="n"><?php echo $num($p['n']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</body>

</html>
