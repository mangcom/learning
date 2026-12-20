<?php
$base_dir = "../";
$active_nav = "server";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 9: Database Server</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo filemtime(__DIR__ . "/../assets/css/style.css"); ?>">
    <style>
        .read-more { font-size: 0.9rem; color: #475569; background: #f0fdf4; border-left: 4px solid #04aa6d; padding: 8px 12px; border-radius: 6px; margin: 12px 0; }
        .read-more a { color: #047857; font-weight: 600; }
        .try-hint { font-size: 0.9rem; color: #1e3a8a; background: #eff6ff; border-left: 4px solid #2563eb; padding: 8px 12px; border-radius: 6px; margin: 12px 0; }
        .ts-box { font-size: 0.95rem; color: #1e3a8a; background: #f8fafc; border: 1px solid #93c5fd; border-left: 4px solid #3178c6; padding: 12px 16px; border-radius: 6px; margin: 14px 0; }
    </style>
</head>

<body>

    <?php include '../components/navbar.php'; ?>

    <div class="page-header" style="background-color: var(--secondary); color: var(--white); padding: 40px 0;">
        <div class="container">
            <a href="index.php" class="back-link">
                <span class="arrow-icon">⬅</span>
                <span>กลับสู่หน้าหลักวิชา</span>
            </a>
            <h2>หน่วยที่ 9: Database Server</h2>
            <p>สัปดาห์ที่ 10 | เวลาเรียน 5 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>สิทธิ์เท่าที่งานต้องใช้</strong> แอปและรายงานใช้คนละบัญชี และไม่ใช้ root</p>
                    <p><strong>สี่ด่าน</strong> UFW, bind, ยืนยันตัวตน, GRANT ข้อความผิดพลาดบอกว่าติดด่านใด</p>
                    <p><strong>ต้องเคยกู้คืน</strong> จึงจะนับว่ามีข้อมูลสำรอง</p>
                </div>
            </section>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายฐานข้อมูลเชิงสัมพันธ์และ ACID ได้<br>2. เปรียบเทียบ MariaDB กับ PostgreSQL ได้<br>3. อธิบายด่านของการเชื่อมต่อและหลัก Least Privilege ได้<br>4. อธิบายความเสี่ยงของหน้าเว็บจัดการฐานข้อมูลได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. ติดตั้ง สร้างฐานข้อมูล และกำหนดสิทธิ์บัญชีได้ทั้งสองระบบ<br>2. เปิดการเชื่อมต่อจากเครือข่ายเฉพาะวงที่กำหนดได้<br>3. สำรองและกู้คืนฐานข้อมูลพร้อมตรวจผลได้<br>4. ติดตั้ง phpMyAdmin และ pgAdmin โดยเข้าผ่าน SSH Tunnel ได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. รักษาความลับของรหัสผ่านและข้อมูลในฐานข้อมูล<br>2. ซ้อมกู้คืนลงฐานทดสอบก่อนแตะฐานจริง</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 9</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-9-1">เรื่องที่ 9.1: ฐานข้อมูลเชิงสัมพันธ์และ ACID</a></li>
                    <li><a href="#topic-9-2">เรื่องที่ 9.2: MariaDB และ PostgreSQL</a></li>
                    <li><a href="#topic-9-3">เรื่องที่ 9.3: หนึ่งงาน หนึ่งบัญชี</a></li>
                    <li><a href="#topic-9-4">เรื่องที่ 9.4: สี่ด่านของการเชื่อมต่อ</a></li>
                    <li><a href="#topic-9-5">เรื่องที่ 9.5: สำรองที่กู้คืนได้จริง</a></li>
                    <li><a href="#topic-9-6">เรื่องที่ 9.6: หน้าเว็บจัดการฐานข้อมูล</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: ฐานข้อมูลร้านค้าและคลังสินค้า (7 ขั้นตอน)</a></li>
                    <li><a href="#review">คำถามทบทวน</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>หน่วยนี้มี<strong>แบบฝึก 3 ชุด</strong>ในหน้าเว็บ: สิทธิ์ของบัญชี, ด่านการเชื่อมต่อ และการสำรองข้อมูล <strong>ทายก่อน</strong>แล้วค่อยกดดูคำตอบ</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <h4 class="topic-title" id="topic-9-1">เรื่องที่ 9.1: ฐานข้อมูลเชิงสัมพันธ์และ ACID</h4>
                <p><strong>RDBMS</strong> เก็บข้อมูลเป็นตารางที่อ้างถึงกันด้วย Key และตรวจความถูกต้องให้ เช่น ไม่ยอมให้สร้างใบสั่งซื้อของลูกค้าที่ไม่มีอยู่ ต่างจากไฟล์ตรงที่หลายคนแก้พร้อมกันได้โดยข้อมูลไม่เสีย ด้วยคุณสมบัติ <strong>ACID</strong>:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="20%">คุณสมบัติ</th><th width="38%">ความหมาย</th><th>ตัวอย่าง</th></tr>
                    <tr><td>Atomicity</td><td>ทำครบทุกขั้นหรือไม่ทำเลย</td><td>โอนเงิน: หักแล้วต้องเพิ่มด้วย</td></tr>
                    <tr><td>Consistency</td><td>ข้อมูลต้องตรงตามกฎเสมอ</td><td>จำนวนสินค้าติดลบไม่ได้</td></tr>
                    <tr><td>Isolation</td><td>งานที่ทำพร้อมกันไม่ปนกัน</td><td>สองคนซื้อชิ้นสุดท้ายพร้อมกัน</td></tr>
                    <tr><td>Durability</td><td>ยืนยันแล้วไม่หาย</td><td>ไฟดับหลังกดบันทึก</td></tr>
                </table>
                <h4 class="topic-title" id="topic-9-2">เรื่องที่ 9.2: MariaDB และ PostgreSQL</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="20%"></th><th width="40%">MariaDB</th><th>PostgreSQL</th></tr>
                    <tr><td>พอร์ต</td><td>3306</td><td>5432</td></tr>
                    <tr><td>เข้าเป็นผู้ดูแล</td><td><code class="inline-code">sudo mariadb</code></td><td><code class="inline-code">sudo -u postgres psql</code></td></tr>
                    <tr><td>บัญชี</td><td><code class="inline-code">'ชื่อ'@'เครื่องที่มา'</code></td><td>Role และกฎใน <code class="inline-code">pg_hba.conf</code></td></tr>
                    <tr><td>สำรองข้อมูล</td><td><code class="inline-code">mariadb-dump</code></td><td><code class="inline-code">pg_dump</code>, <code class="inline-code">pg_restore</code></td></tr>
                    <tr><td>หน้าเว็บ</td><td>phpMyAdmin</td><td>pgAdmin</td></tr>
                    <tr><td>พบบ่อยใน</td><td>WordPress, เว็บ PHP</td><td>แอปสมัยใหม่, ข้อมูลซับซ้อน, แผนที่</td></tr>
                </table>
                <p>ทั้งสองตัวใช้มาตรฐาน SQL เดียวกันเป็นส่วนใหญ่ MariaDB แยกมาจาก MySQL จึงใช้โปรแกรมเชื่อมต่อของ MySQL ได้</p>
                <h4 class="topic-title" id="topic-9-3">เรื่องที่ 9.3: หนึ่งงาน หนึ่งบัญชี</h4>
                <p>แอปต้องไม่ใช้บัญชีผู้ดูแล ให้สิทธิ์เท่าที่งานต้องใช้ (<strong>Least Privilege</strong>) ถ้าแอปถูกเจาะ ความเสียหายจะจำกัดอยู่เท่าสิทธิ์ของบัญชีนั้น:</p>
                <div id="priv-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-9-4">เรื่องที่ 9.4: สี่ด่านของการเชื่อมต่อ</h4>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit9-gates.svg" alt="client01 ต้องผ่าน UFW, bind หรือ listen, การยืนยันตัวตน และ GRANT แต่ละด่านให้ข้อความผิดพลาดต่างกัน" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 9.1:</strong> เปิดฐานข้อมูลสู่เครือข่ายเฉพาะเมื่อจำเป็น ค่าเริ่มต้นรับเฉพาะในเครื่อง
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <div id="gate-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <div style="border:1px solid #a5b4fc; border-left:5px solid #4338ca; border-radius:6px; background:#eef2ff; padding:12px 16px; margin:16px 0;">
                <p style="margin:0 0 6px;"><strong>🌐 Private กับ Public IP: ฐานข้อมูลอยู่ฝั่ง Private เสมอ</strong></p>
                <p>ผู้ใช้เว็บไม่ได้คุยกับฐานข้อมูลโดยตรง มีเพียงโปรแกรมเว็บที่คุย ฐานข้อมูลจึงไม่จำเป็นต้องมี Public IP เลย ให้รอรับที่ <code class="inline-code">127.0.0.1</code> เมื่ออยู่เครื่องเดียวกับเว็บ หรือ Private IP เช่น 192.168.10.10 เมื่ออยู่คนละเครื่อง <strong><code class="inline-code">0.0.0.0</code> บนเครื่องที่มี Public IP คือเปิดให้ทั้งโลกลองรหัสผ่าน</strong> ผู้ดูแลที่อยู่นอกองค์กรให้เข้าผ่าน <a href="unit5.php#topic-5-6">SSH Tunnel</a> หรือ VPN</p>
                <p style="margin:6px 0 0; font-size:0.9rem;">ทบทวน: <a href="unit4.php#topic-4-7">เรื่องที่ 4.7 Private IP กับ Public IP</a></p>
                </div>
                <h4 class="topic-title" id="topic-9-5">เรื่องที่ 9.5: สำรองที่กู้คืนได้จริง</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="16%">แบบ</th><th width="50%">วิธี</th><th>เหมาะกับ</th></tr>
                    <tr><td>Logical</td><td>ส่งออกเป็นคำสั่งหรือข้อมูล (<code class="inline-code">mariadb-dump</code>, <code class="inline-code">pg_dump</code>)</td><td>ย้ายรุ่นได้ เหมาะกับฐานขนาดเล็กถึงกลาง</td></tr>
                    <tr><td>Physical</td><td>คัดลอกไฟล์ข้อมูลด้วยเครื่องมือเฉพาะ (<code class="inline-code">mariadb-backup</code>, <code class="inline-code">pg_basebackup</code>)</td><td>เร็วสำหรับฐานใหญ่</td></tr>
                </table>
                <p>ยึดหลัก <strong>3-2-1</strong>: ข้อมูล 3 ชุด บนสื่อ 2 ชนิด และ 1 ชุดอยู่นอกสถานที่ <strong>ไฟล์สำรองที่ไม่เคยทดลองกู้คืนยังไม่นับว่าเป็นข้อมูลสำรอง</strong></p>
                <div id="backup-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-9-6">เรื่องที่ 9.6: หน้าเว็บจัดการฐานข้อมูล</h4>
                <p>phpMyAdmin และ pgAdmin สะดวก แต่เป็นเป้าหมายแรกของผู้โจมตี เพราะผ่านหน้านี้ได้ก็ถึงข้อมูลทั้งหมด จึงต้องไม่อยู่บนเว็บเดียวกับที่ผู้ใช้เข้า:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit9-tools.svg" alt="ผู้ใช้เข้า app ผ่าน Nginx และ Apache 8081 ส่วนผู้ดูแลเข้า phpMyAdmin และ pgAdmin ผ่าน SSH Tunnel ไปที่ Apache 127.0.0.1:8082" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 9.2:</strong> สองเส้นทางแยกจากกันตั้งแต่พอร์ต
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน: ฐานข้อมูลร้านค้าและคลังสินค้า</h3>
                <p>ใช้ <strong>server01</strong> และ <strong>client01</strong> จากหน่วยที่ 8 ฝ่ายขายใช้ MariaDB ฐาน <strong>shop</strong> ฝ่ายคลังใช้ PostgreSQL ฐาน <strong>stock</strong> ผลลัพธ์มาจาก Ubuntu Server 26.04.1, MariaDB 11.8.6, PostgreSQL 18.7, phpMyAdmin 5.2.3 และ pgAdmin 9.20</p>
                <p>📦 ชุดไฟล์แล็บ: <a href="assets/lab/unit9-lab.tar.gz" download>unit9-lab.tar.gz</a> (3 KB) มีข้อมูลตัวอย่าง, ไฟล์ตั้งค่า และสคริปต์สร้างปัญหา ข้อมูลทั้งหมดเป็นข้อมูลสมมติ</p>
                <p class="read-more">📖 อ้างอิงแล็บ: <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=mariadb&amp;f=1" target="_blank" rel="noopener">Install MariaDB</a> และ <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=postgresql&amp;f=1" target="_blank" rel="noopener">Install PostgreSQL</a> จาก server-world.info (ภาษาอังกฤษ)</p>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>MariaDB: ฐาน shop และบัญชีตามหน้าที่ (40 นาที)</strong>
                        <p>ทำ Snapshot ของ server01 ชื่อ <code class="inline-code">09-before-unit9</code> แล้วติดตั้ง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo apt update
sudo apt install mariadb-server
systemctl is-active mariadb
sudo ss -lntp | grep 3306
mariadb
sudo mariadb -e "SELECT user, host FROM mysql.user"</pre>
</div>
                        <p><code class="inline-code">mariadb</code> ที่ไม่มี sudo ต้องถูกปฏิเสธ บัญชี root ของฐานข้อมูลเข้าได้เฉพาะ root ของระบบ จึงไม่ต้องตั้งรหัสผ่านให้ และ Ubuntu ไม่มีบัญชีนิรนามหรือฐาน test มาให้ ไม่จำเป็นต้องรัน <code class="inline-code">mariadb-secure-installation</code> ตามบทเรียนเก่า</p>
                        <p>เข้า <code class="inline-code">sudo mariadb</code> สร้างฐานและบัญชี <strong>ตั้งรหัสผ่านของตนเองที่ยาวและไม่ซ้ำกัน</strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">MariaDB</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE DATABASE shop;
CREATE USER 'shop_app'@'localhost' IDENTIFIED BY 'รหัสที่1';
GRANT SELECT, INSERT, UPDATE, DELETE ON shop.* TO 'shop_app'@'localhost';
CREATE USER 'shop_report'@'192.168.10.%' IDENTIFIED BY 'รหัสที่2';
GRANT SELECT ON shop.* TO 'shop_report'@'192.168.10.%';
SHOW GRANTS FOR 'shop_app'@'localhost';
exit</pre>
</div>
                        <p>ส่วนหลัง <code class="inline-code">@</code> คือเครื่องที่อนุญาตให้เข้า <code class="inline-code">shop_app</code> ใช้ได้เฉพาะบน server01 นำเข้าข้อมูลและทดสอบสิทธิ์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ~
tar -xzf unit9-lab.tar.gz
sudo mariadb shop &lt; unit9-lab/shop.sql
mariadb -u shop_app -p shop</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">MariaDB (shop_app)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT c.name, COUNT(*) AS orders, SUM(o.total) AS total
FROM customers c JOIN orders o ON o.customer_id = c.id GROUP BY c.id;
INSERT INTO orders (customer_id, total) VALUES (99, 10);
DROP TABLE orders;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้ของสองคำสั่งหลัง</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ERROR 1452 (23000): Cannot add or update a child row: a foreign key constraint fails (...)
ERROR 1142 (42000): DROP command denied to user 'shop_app'@'localhost' for table `shop`.`orders`</pre>
</div>
                        <p>ข้อแรกฐานข้อมูลป้องกันข้อมูลผิด ข้อสองสิทธิ์ป้องกันความเสียหาย</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">ERROR 1698</code> หรือ <code class="inline-code">1045 Access denied</code></strong>: รหัสผิด หรือเข้าจากเครื่องที่ไม่ตรงกับส่วนหลัง <code class="inline-code">@</code></li>
                                <li><strong>รหัสผ่านค้างในประวัติ</strong>: ลบบรรทัดใน <code class="inline-code">/root/.mariadb_history</code> หลังสร้างบัญชี</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>PostgreSQL: ฐาน stock และ Role (45 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo apt install postgresql
pg_lsclusters
sudo ss -lntp | grep 5432
sudo -u postgres psql -c '\du'</pre>
</div>
                        <p>PostgreSQL ใช้บัญชีระบบ <code class="inline-code">postgres</code> เป็นผู้ดูแล (<strong>peer</strong>: ชื่อผู้ใช้ Linux ต้องตรงกับ Role) สร้าง Role โดยให้ถามรหัสผ่าน จึงไม่ค้างในประวัติ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd /tmp
sudo -u postgres createuser --pwprompt stock_app
sudo -u postgres createuser --pwprompt stock_report
sudo -u postgres createdb -O stock_app stock
psql -h localhost -U stock_app -d stock -f ~/unit9-lab/stock.sql
psql -h localhost -U stock_app -d stock</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">psql (stock_app)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>\dt
SELECT * FROM products;
UPDATE products SET qty = -1 WHERE id = 2;
BEGIN;
DELETE FROM moves;
SELECT COUNT(*) FROM moves;
ROLLBACK;
SELECT COUNT(*) FROM moves;
\q</pre>
</div>
                        <p><code class="inline-code">qty = -1</code> ต้องถูกปฏิเสธด้วย CHECK และหลัง <code class="inline-code">ROLLBACK</code> ข้อมูลกลับมาครบ 4 แถว นี่คือ Atomicity ทดลอง <code class="inline-code">stock_report</code> ก่อนและหลังให้สิทธิ์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>psql -h localhost -U stock_report -d stock -c 'SELECT * FROM products'
psql -h localhost -U stock_app -d stock</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">psql (stock_app)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>GRANT SELECT ON ALL TABLES IN SCHEMA public TO stock_report;
ALTER DEFAULT PRIVILEGES IN SCHEMA public GRANT SELECT ON TABLES TO stock_report;
\dp
\q</pre>
</div>
                        <p>ก่อนให้สิทธิ์ได้ <code class="inline-code">permission denied for table products</code> คำสั่งที่สองทำให้ตารางที่ <code class="inline-code">stock_app</code> สร้างในอนาคตอ่านได้ด้วย</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="22%">psql</th><th width="32%">แสดง</th><th>MariaDB</th></tr>
                    <tr><td><code class="inline-code">\l</code></td><td>รายชื่อฐานข้อมูล</td><td><code class="inline-code">SHOW DATABASES;</code></td></tr>
                    <tr><td><code class="inline-code">\dt</code></td><td>รายชื่อตาราง</td><td><code class="inline-code">SHOW TABLES;</code></td></tr>
                    <tr><td><code class="inline-code">\d products</code></td><td>โครงสร้างตาราง</td><td><code class="inline-code">DESCRIBE orders;</code></td></tr>
                    <tr><td><code class="inline-code">\du</code></td><td>รายชื่อบัญชี</td><td><code class="inline-code">SELECT user, host FROM mysql.user;</code></td></tr>
                </table>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">Peer authentication failed for user "stock_app"</code></strong>: ลืม <code class="inline-code">-h localhost</code> จึงเข้าทาง Socket ซึ่งใช้ชื่อผู้ใช้ Linux</li>
                                <li><strong><code class="inline-code">could not change directory to "/home/sysadmin"</code></strong>: เป็นคำเตือน ไม่มีผล ใช้ <code class="inline-code">cd /tmp</code> ก่อนจะไม่ขึ้น</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>เปิดให้ client01 อ่านรายงาน (30 นาที)</strong>
                        <p>ลองจาก client01 <strong>หลังแก้แต่ละด่าน</strong> แล้วจดข้อความผิดพลาดที่เปลี่ยนไป:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo apt update
sudo apt install mariadb-client postgresql-client
mariadb -h server01.vecskill.ovec -u shop_report -p shop -e 'SELECT COUNT(*) FROM orders'
psql -h server01.vecskill.ovec -U stock_report -d stock -c 'SELECT name, qty FROM products'</pre>
</div>
                        <p><strong>ด่านที่ 1 UFW</strong> เปิดเฉพาะวง LAB (ก่อนเปิดจะเงียบจนหมดเวลา หลังเปิดจะถูกปฏิเสธทันที):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo ufw allow in on ens33 to any port 3306,5432 proto tcp comment 'DB LAB'</pre>
</div>
                        <p><strong>ด่านที่ 2 bind / listen</strong> สร้างไฟล์ใหม่แทนการแก้ไฟล์ของแพ็กเกจ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/mysql/mariadb.conf.d/99-lab.cnf</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>[mariadbd]
bind-address = 127.0.0.1,192.168.10.10</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/postgresql/18/main/conf.d/lab.conf</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>listen_addresses = 'localhost,192.168.10.10'</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo systemctl restart mariadb postgresql
sudo ss -lntp | grep -E ':3306|:5432'</pre>
</div>
                        <p><strong>ด่านที่ 3 ยืนยันตัวตน</strong> MariaDB กำหนดไว้แล้วหลัง <code class="inline-code">@</code> ส่วน PostgreSQL เพิ่มบรรทัดท้ายไฟล์ ให้เฉพาะ <code class="inline-code">stock_report</code> กับฐาน <code class="inline-code">stock</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เพิ่มท้าย /etc/postgresql/18/main/pg_hba.conf</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>host    stock           stock_report    192.168.10.0/24         scram-sha-256</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo systemctl reload postgresql</pre>
</div>
                        <p>ทั้งสองคำสั่งจาก client01 ต้องสำเร็จ และ <code class="inline-code">psql -h server01.vecskill.ovec -U stock_app -d stock</code> ต้องได้ <code class="inline-code">no pg_hba.conf entry</code> การเชื่อมต่อนี้เข้ารหัสด้วย TLS ให้แล้ว ดูได้จาก <code class="inline-code">\conninfo</code> ใน psql</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>MariaDB ไม่เริ่มหลังแก้ bind-address</strong>: IP ไม่มีในเครื่อง ดู <code class="inline-code">journalctl -u mariadb -n 20</code></li>
                                <li><strong>อย่าใช้ <code class="inline-code">0.0.0.0</code> หรือ <code class="inline-code">listen_addresses = '*'</code></strong>: ฐานข้อมูลจะรับจากวง NAT ด้วย เหลือ UFW ป้องกันเพียงชั้นเดียว</li>
                            </ul>
                        </div>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=postgresql&amp;f=2" target="_blank" rel="noopener">PostgreSQL: Settings for Remote Connection จาก server-world.info</a> (ภาษาอังกฤษ)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>สำรอง ลบ และกู้คืน (35 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>mkdir -p ~/backup
chmod 700 ~/backup
sudo mariadb-dump --single-transaction shop &gt; ~/backup/shop.sql
cd /tmp
sudo -u postgres pg_dump -Fc stock &gt; ~/backup/stock.dump
ls -l ~/backup
tail -1 ~/backup/shop.sql
pg_restore -l ~/backup/stock.dump | grep 'TABLE DATA'</pre>
</div>
                        <p><code class="inline-code">--single-transaction</code> ทำให้ได้ข้อมูล ณ เวลาเดียวกันโดยไม่หยุดการใช้งาน บรรทัดท้ายต้องเป็น <code class="inline-code">Dump completed</code> ถ้าไม่มีแปลว่าไฟล์ไม่ครบ จำลองเหตุการณ์ลบผิด:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo mariadb shop -e 'DELETE FROM orders'
sudo -u postgres psql stock -c 'DROP TABLE moves'</pre>
</div>
                        <p>กู้ลง<strong>ฐานทดสอบก่อน</strong> ตรวจจำนวนและยอดรวม แล้วจึงกู้ฐานจริง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo mariadb -e 'CREATE DATABASE shop_test'
sudo mariadb shop_test &lt; ~/backup/shop.sql
sudo mariadb shop_test -e 'SELECT COUNT(*), SUM(total) FROM orders'
sudo mariadb shop &lt; ~/backup/shop.sql
sudo mariadb -e 'DROP DATABASE shop_test'

sudo -u postgres createdb -O stock_app stock_test
sudo -u postgres pg_restore -d stock_test &lt; ~/backup/stock.dump
sudo -u postgres psql stock_test -c 'SELECT COUNT(*) FROM moves'
sudo -u postgres pg_restore --clean --if-exists -d stock &lt; ~/backup/stock.dump
sudo -u postgres dropdb stock_test</pre>
</div>
                        <p>ต้องได้ <code class="inline-code">4</code> แถว ยอดรวม <code class="inline-code">6940.50</code> และ <code class="inline-code">moves</code> 4 แถว การกู้คืนทำให้<strong>ข้อมูลที่เพิ่มหลังเวลาสำรองหายไป</strong> ช่วงเวลานี้เรียกว่า RPO (Recovery Point Objective) หน่วยที่ 13 จะตั้งให้สำรองอัตโนมัติ คัดลอกออกนอกเครื่อง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>scp -r server01:backup .</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ใส่ <code class="inline-code">&gt;</code> แล้วได้ไฟล์ 0 ไบต์</strong>: คำสั่งผิดพลาดก่อนส่งออก อ่านข้อความบนจอ และอย่าเขียนทับไฟล์สำรองเดิม</li>
                            </ul>
                        </div>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=mariadb&amp;f=3" target="_blank" rel="noopener">MariaDB Backup จาก server-world.info</a> (ภาษาอังกฤษ)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>แก้ปัญหา: client01 ดึงรายงานไม่ได้ (35 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ~/unit9-lab
sudo bash break-db.sh random</pre>
</div>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>client01: รันคำสั่งทั้งสองของขั้นตอนที่ 3 เสียฐานเดียวหรือทั้งคู่ ข้อความคืออะไร</li>
                            <li>เทียบข้อความกับสี่ด่าน แล้วตรวจเฉพาะด่านนั้น</li>
                            <li>server01: <code class="inline-code">sudo ss -lntp | grep -E ':3306|:5432'</code>, <code class="inline-code">sudo ufw status numbered</code>, <code class="inline-code">SHOW GRANTS</code> หรือ <code class="inline-code">sudo tail /var/log/postgresql/postgresql-18-main.log</code></li>
                        </ol>
                        <p>ทำให้ครบโดยใช้เลข <code class="inline-code">1</code> ถึง <code class="inline-code">4</code> แทน <code class="inline-code">random</code></p>
                        <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:10px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ดูเฉลยหลังแก้ได้แล้ว</summary>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>แบบที่ 1 bind-address</strong>: MariaDB ได้ <code class="inline-code">ERROR 2002 ... (115)</code> ทันที <code class="inline-code">ss</code> แสดงเพียง <code class="inline-code">127.0.0.1:3306</code></li>
                            <li><strong>แบบที่ 2 pg_hba.conf</strong>: <code class="inline-code">no pg_hba.conf entry for host "192.168.10.50"</code> เพิ่มบรรทัดกลับแล้ว reload</li>
                            <li><strong>แบบที่ 3 สิทธิ์หาย</strong>: <code class="inline-code">ERROR 1044 Access denied for user ... to database 'shop'</code> ตรวจ <code class="inline-code">SHOW GRANTS FOR 'shop_report'@'192.168.10.%'</code> แล้ว <code class="inline-code">GRANT SELECT</code> เท่านั้น <strong>ห้ามแก้ด้วย <code class="inline-code">GRANT ALL</code></strong></li>
                            <li><strong>แบบที่ 4 UFW</strong>: PostgreSQL เงียบจน <code class="inline-code">timeout expired</code> มีกฎ DENY 5432 อยู่บนสุด</li>
                        </ul>
                        </details>
                        <p>จบแล้วคืนค่าด้วย <code class="inline-code">sudo bash break-db.sh restore</code> ปิดเครื่อง ทำ Snapshot ชื่อ <code class="inline-code">09-database</code> แล้วเปิดใหม่ เพิ่มชื่อฐาน บัญชี สิทธิ์ และวิธีกู้คืนใน <code class="inline-code">server01.md</code> <strong>ไม่ใส่รหัสผ่าน</strong></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>phpMyAdmin สำหรับ MariaDB (25 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo apt install phpmyadmin libapache2-mod-php</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="58%">หน้าจอถาม</th><th>ตอบ</th></tr>
                    <tr><td>Web server to reconfigure automatically</td><td><strong>ไม่เลือกข้อใด</strong> กด Tab แล้ว OK</td></tr>
                    <tr><td>Configure database for phpmyadmin with dbconfig-common?</td><td>Yes</td></tr>
                    <tr><td>MySQL application password for phpmyadmin</td><td>เว้นว่าง ให้ระบบสุ่มให้</td></tr>
                </table>
                        <p>ถ้าเลือก apache2 ระบบจะเปิด <code class="inline-code">/phpmyadmin</code> ให้<strong>ทุกเว็บของ Apache</strong> รวมทั้ง <code class="inline-code">app.vecskill.ovec</code> ที่ผู้ใช้เข้า จึงสร้าง VirtualHost แยกแทน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/apache2/sites-available/db-tools.conf</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># หน้าเว็บจัดการฐานข้อมูล: แยกพอร์ต รับเฉพาะในเครื่อง เข้าผ่าน SSH Tunnel
Listen 127.0.0.1:8082
&lt;VirtualHost 127.0.0.1:8082&gt;
    ServerName localhost
    DocumentRoot /var/www/html
    Include /etc/phpmyadmin/apache.conf
    ErrorLog ${APACHE_LOG_DIR}/db-tools.error.log
    CustomLog ${APACHE_LOG_DIR}/db-tools.access.log combined
&lt;/VirtualHost&gt;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo a2ensite db-tools
sudo apache2ctl configtest
sudo systemctl restart apache2
curl -s -o /dev/null -w '%{http_code}\n' http://127.0.0.1:8082/phpmyadmin/
curl -sL -o /dev/null -w '%{http_code}\n' http://127.0.0.1:8081/phpmyadmin/</pre>
</div>
                        <p>ต้องได้ <code class="inline-code">200</code> และ <code class="inline-code">404</code> เปิด Tunnel แล้วเข้าด้วยบัญชี <code class="inline-code">shop_app</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh -L 8082:localhost:8082 server01</pre>
</div>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>เปิด <code class="inline-code">http://localhost:8082/phpmyadmin/</code></li>
                            <li>ดูตาราง <code class="inline-code">shop.orders</code> เพิ่มลูกค้าหนึ่งราย แล้วดูคำสั่ง SQL ที่โปรแกรมสร้างให้</li>
                            <li>ลองลบตาราง ต้องถูกปฏิเสธ เพราะหน้าเว็บมีสิทธิ์เท่าบัญชีที่เข้า</li>
                            <li>เข้าด้วย <code class="inline-code">root</code> ต้องไม่ได้ ซึ่งถูกต้องแล้ว</li>
                        </ol>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>หน้าเว็บแสดงโค้ด PHP หรือดาวน์โหลดไฟล์</strong>: ไม่ได้ติดตั้ง <code class="inline-code">libapache2-mod-php</code> หรือไม่ได้ restart Apache</li>
                                <li><strong>เผลอเลือก apache2 ไปแล้ว</strong>: <code class="inline-code">sudo a2disconf phpmyadmin</code> แล้ว restart</li>
                            </ul>
                        </div>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=mariadb&amp;f=6" target="_blank" rel="noopener">Install phpMyAdmin จาก server-world.info</a> (ภาษาอังกฤษ)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>pgAdmin สำหรับ PostgreSQL (30 นาที)</strong>
                        <p>pgAdmin ไม่มีใน Repository ของ Ubuntu ใช้ Repository ของผู้พัฒนา ดาวน์โหลดประมาณ 123 MB ใช้พื้นที่ราว 350 MB:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>curl -fsS https://www.pgadmin.org/static/packages_pgadmin_org.pub | sudo gpg --dearmor --yes -o /etc/apt/keyrings/packages-pgadmin-org.gpg
sudo nano /etc/apt/sources.list.d/pgadmin4.sources</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/apt/sources.list.d/pgadmin4.sources</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Types: deb
URIs: https://ftp.postgresql.org/pub/pgadmin/pgadmin4/apt/resolute
Suites: pgadmin4
Components: main
Signed-By: /etc/apt/keyrings/packages-pgadmin-org.gpg</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo apt update
sudo apt install pgadmin4-web
sudo /usr/pgadmin4/bin/setup-web.sh</pre>
</div>
                        <p>สคริปต์ให้ตั้งอีเมลและรหัสผ่านสำหรับ<strong>เข้า pgAdmin</strong> (คนละชุดกับบัญชีในฐานข้อมูล) ตอบ <code class="inline-code">y</code> สองครั้ง จากนั้นตรวจว่าเกิดอะไรขึ้นกับเว็บ app ซึ่ง Nginx ส่งต่อมาที่พอร์ต 8081:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>curl -sL -o /dev/null -w '%{http_code}\n' http://127.0.0.1:8081/pgadmin4/</pre>
</div>
                        <p>ได้ <strong><code class="inline-code">200</code></strong> แปลว่า<strong>หน้าเข้าสู่ระบบของ pgAdmin ออกไปอยู่บนเว็บของผู้ใช้แล้ว</strong> เพราะสคริปต์เปิดให้ทุกเว็บของ Apache ปิดทันทีแล้วย้ายไปพอร์ต 8082:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo a2disconf pgadmin4
sudo nano /etc/apache2/sites-available/db-tools.conf</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เพิ่มใต้บรรทัด Include เดิม</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>    Include /etc/apache2/conf-available/pgadmin4.conf</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo apache2ctl configtest
sudo systemctl restart apache2
curl -sL -o /dev/null -w '%{http_code}\n' http://127.0.0.1:8081/pgadmin4/
curl -sL -o /dev/null -w '%{http_code}\n' http://127.0.0.1:8082/pgadmin4/</pre>
</div>
                        <p>ต้องได้ <code class="inline-code">404</code> และ <code class="inline-code">200</code> ใช้ Tunnel เดิม เปิด <code class="inline-code">http://localhost:8082/pgadmin4/</code>:</p>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>เพิ่มเซิร์ฟเวอร์ใหม่ (Register &gt; Server): แท็บ <strong>General</strong> Name <code class="inline-code">server01</code></li>
                            <li>แท็บ <strong>Connection</strong>: Host name/address <code class="inline-code">localhost</code>, Port <code class="inline-code">5432</code>, Maintenance database <code class="inline-code">stock</code>, Username <code class="inline-code">stock_app</code> <strong>ไม่เปิด Save password</strong></li>
                            <li>เปิดตาราง <code class="inline-code">products</code> ดูข้อมูล แล้วใช้ Query Tool รัน <code class="inline-code">SELECT name, qty FROM products WHERE qty &lt; 50;</code></li>
                            <li>ดูแท็บ SQL ของตาราง เทียบกับ <code class="inline-code">stock.sql</code></li>
                        </ol>
                        <p>ทางเลือก: <strong>pgAdmin แบบติดตั้งบน Windows</strong> ไม่ต้องติดตั้งอะไรบนแม่ข่าย ใช้แท็บ <strong>SSH Tunnel</strong> ของโปรแกรมเชื่อมผ่าน server01 เหมาะกว่าเมื่อมีผู้ดูแลคนเดียว</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>Apache ไม่เริ่มหลังเพิ่ม Include</strong>: ลืม <code class="inline-code">a2disconf pgadmin4</code> ค่า WSGIDaemonProcess จึงซ้ำกันสองที่</li>
                                <li><strong><code class="inline-code">500 Internal Server Error</code></strong>: <code class="inline-code">setup-web.sh</code> ไม่จบ ดูข้อความตอนรัน และ <code class="inline-code">sudo tail /var/log/apache2/db-tools.error.log</code></li>
                            </ul>
                        </div>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://www.pgadmin.org/download/pgadmin-4-apt/" target="_blank" rel="noopener">pgAdmin 4 (APT) จากผู้พัฒนา (ภาษาอังกฤษ)</a> (ภาษาอังกฤษ)</p>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">timeout กับ connection refused ต่างกันอย่างไร</summary><p style="margin:8px 0 0;">timeout มักเกิดจาก Firewall ทิ้งแพ็กเก็ต ส่วน refused คือถึงเครื่องแล้วแต่ไม่มีบริการรอรับที่ IP และพอร์ตนั้น</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไม shop_app เข้าจาก client01 ไม่ได้แม้รหัสถูก</summary><p style="margin:8px 0 0;">บัญชีคือ shop_app@localhost จึงใช้ได้เฉพาะจาก server01 เอง</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">แอปควรใช้บัญชี root ของ MariaDB หรือไม่ เพราะเหตุใด</summary><p style="margin:8px 0 0;">ไม่ควร ถ้าแอปถูกเจาะ ผู้โจมตีจะได้ทุกฐานข้อมูล ให้บัญชีเฉพาะที่มีสิทธิ์เท่าที่งานต้องใช้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมต้องกู้คืนลงฐานทดสอบก่อน</summary><p style="margin:8px 0 0;">ยืนยันว่าไฟล์ใช้ได้และข้อมูลครบก่อนทับฐานจริง ซึ่งอาจมีข้อมูลใหม่ที่เกิดหลังเวลาสำรอง</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">pg_hba.conf กับ GRANT ทำหน้าที่ต่างกันอย่างไร</summary><p style="margin:8px 0 0;">pg_hba.conf กำหนดว่าใครเข้าฐานใดจากที่ใดและยืนยันตัวตนอย่างไร ส่วน GRANT กำหนดว่าเข้ามาแล้วทำอะไรกับตารางได้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ติดตั้ง pgAdmin ตามค่าปกติแล้วเกิดความเสี่ยงอะไรในแล็บนี้</summary><p style="margin:8px 0 0;">สคริปต์เปิดให้ทุก VirtualHost ของ Apache หน้าเข้าสู่ระบบจึงปรากฏบน app.vecskill.ovec ต้องย้ายไปพอร์ตที่รับเฉพาะในเครื่อง</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 9: ฐานข้อมูลที่จำกัดสิทธิ์และกู้คืนได้</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานรายบุคคล ส่งก่อนเรียนสัปดาห์ที่ 11:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>ตารางสิทธิ์</strong> ของบัญชีทั้งสี่: เข้าจากที่ใด ทำอะไรได้ เพราะเหตุใด พร้อมผลของ <code class="inline-code">SHOW GRANTS</code> และ <code class="inline-code">\dp</code></li>
                    <li><strong>หลักฐานจาก client01</strong>: อ่านรายงานได้ทั้งสองฐาน และเขียนข้อมูลไม่ได้ (ปิดบังรหัสผ่านในภาพ)</li>
                    <li><strong>บันทึกการซ้อมกู้คืน</strong>: เวลาที่ใช้ จำนวนแถวก่อนลบและหลังกู้ และข้อมูลส่วนใดจะหายถ้าสำรองวันละครั้ง</li>
                    <li><strong>รายงานเหตุเสีย</strong> 2 แบบจากขั้นตอนที่ 5: ข้อความผิดพลาด ด่านที่ติด และวิธีแก้</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 10 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• สิทธิ์เท่าที่จำเป็นและอธิบายเหตุผลได้ (3 คะแนน)</li>
                    <li>• หลักฐานจาก client01 ครบทั้งกรณีทำได้และทำไม่ได้ (2 คะแนน)</li>
                    <li>• ซ้อมกู้คืนสำเร็จและอธิบายข้อมูลที่จะหาย (3 คะแนน)</li>
                    <li>• รายงานเหตุเสียระบุด่านถูกต้อง (2 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="assets/js/practice-kit.js?v=<?php echo filemtime(__DIR__ . "/assets/js/practice-kit.js"); ?>"></script>
    <script src="assets/js/database-practice.js?v=<?php echo filemtime(__DIR__ . "/assets/js/database-practice.js"); ?>"></script>
</body>

</html>
