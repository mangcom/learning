<?php
// ตรวจสอบระยะโฟลเดอร์เริ่มต้น (หากหน้าหลักไม่ได้ประกาศไว้ ให้เป็นโฟลเดอร์รูท)
if (!isset($base_dir)) {
    $base_dir = "./";
}
if (!isset($active_nav)) {
    $active_nav = "";
}

// รายวิชาทั้งหมด แก้ที่นี่ที่เดียว: ใช้ทั้งเมนูเลือกวิชาและชื่อวิชาบนแถบเมนู
$nav_courses = [
    "server"   => ["31901-2002", "🖥️", "ระบบปฏิบัติการเครื่องแม่ข่าย"],
    "frontend" => ["31901-2004", "🎨", "การพัฒนาซอฟต์แวร์ด้วยเทคโนโลยี Front-End"],
    "backend"  => ["31901-2005", "💻", "การพัฒนาซอฟต์แวร์ด้วยเทคโนโลยี Back-End"],
    "database" => ["31901-2007", "🗄️", "เทคโนโลยีการจัดการฐานข้อมูล"],
    "devops"   => ["31901-2008", "♾️", "การพัฒนาซอฟต์แวร์รูปแบบเดฟออฟส์"],
    "git"      => ["21901-2012", "🔀", "การพัฒนาระบบร่วมกันด้วยแพลตฟอร์ม"],
];
$nav_current = $nav_courses[$active_nav] ?? null;
?>
<link rel="stylesheet" href="<?php echo $base_dir; ?>assets/css/layout.css?v=<?php echo filemtime(__DIR__ . '/../assets/css/layout.css'); ?>">
<?php if ($nav_current): // สีของโค้ดในหน้าบทเรียน ?>
<script defer src="<?php echo $base_dir; ?>assets/vendor/highlight/highlight.min.js?v=11.13.0"></script>
<script defer src="<?php echo $base_dir; ?>assets/js/code-color.js?v=<?php echo filemtime(__DIR__ . '/../assets/js/code-color.js'); ?>"></script>
<script defer src="<?php echo $base_dir; ?>assets/vendor/sweetalert2/sweetalert2.all.min.js?v=11.26.28"></script>
<script defer src="<?php echo $base_dir; ?>assets/js/notify.js?v=<?php echo filemtime(__DIR__ . '/../assets/js/notify.js'); ?>"></script>
<?php endif; ?>
<script defer src="<?php echo $base_dir; ?>assets/js/view-counter.js?v=<?php echo filemtime(__DIR__ . '/../assets/js/view-counter.js'); ?>" data-url="<?php echo $base_dir; ?>counter.php" data-page="<?php echo $nav_current ? $active_nav . '/' . basename($_SERVER['SCRIPT_NAME'], '.php') : 'home'; ?>"></script>

<nav class="main-navbar" aria-label="เมนูหลัก">
    <div class="nav-brand">
        <a href="<?php echo $base_dir; ?>index.php" class="nav-home">🎓ระบบจัดการแผนการเรียนรู้ ปวช./ปวส. IT</a>
        <?php if ($nav_current): ?>
            <span class="nav-sep" aria-hidden="true">&gt;&gt;</span>
            <a href="<?php echo $base_dir . $active_nav; ?>/index.php" class="nav-course" title="กลับไปหน้าหลักวิชา <?php echo $nav_current[2]; ?>"><?php echo $nav_current[0] . " " . $nav_current[2]; ?></a>
        <?php endif; ?>
    </div>

    <button type="button" class="nav-toggle" aria-label="เปิดหรือปิดเมนู" aria-expanded="false" aria-controls="main-nav-links">☰</button>

    <ul class="nav-links" id="main-nav-links">
        <li><a href="<?php echo $base_dir; ?>index.php" class="<?php echo $active_nav == 'home' ? 'active' : ''; ?>">🏠 รายวิชาทั้งหมด</a></li>
        <li class="nav-dropdown">
            <button type="button" class="nav-drop-btn<?php echo $nav_current ? ' active' : ''; ?>" aria-expanded="false">📚 รายชื่อวิชาในระบบ <span class="nav-arrow">▼</span></button>
            <ul>
                <?php foreach ($nav_courses as $key => [$code, $icon, $name]): ?>
                    <li><a href="<?php echo $base_dir . $key; ?>/index.php" class="<?php echo $active_nav == $key ? 'active' : ''; ?>"><?php echo "$icon $code $name"; ?></a></li>
                <?php endforeach; ?>
            </ul>
        </li>
        <li><a href="<?php echo $base_dir; ?>admin/" title="แผงควบคุม Sync: ดึงเวอร์ชันใหม่จาก GitHub (ต้องใช้ DEPLOY_TOKEN)" class="<?php echo $active_nav == 'admin' ? 'active' : ''; ?>">🔄 Admin</a></li>
    </ul>
</nav>
<script>
    (function () {
        const nav = document.querySelector(".main-navbar");
        const toggle = nav.querySelector(".nav-toggle"), drop = nav.querySelector(".nav-dropdown"), dropBtn = nav.querySelector(".nav-drop-btn");
        const set = (el, btn, on) => { el.classList.toggle("open", on); btn.setAttribute("aria-expanded", on); };
        toggle.addEventListener("click", () => set(nav, toggle, !nav.classList.contains("open")));
        dropBtn.addEventListener("click", () => set(drop, dropBtn, !drop.classList.contains("open")));
        document.addEventListener("click", (e) => {
            if (!drop.contains(e.target)) set(drop, dropBtn, false);
            if (!nav.contains(e.target)) set(nav, toggle, false);
        });
        document.addEventListener("keydown", (e) => { if (e.key === "Escape") { set(drop, dropBtn, false); set(nav, toggle, false); } });
    })();
</script>
