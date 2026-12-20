<?php
$base_dir = "../";
$active_nav = "server";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 8: Web Server และ SSL Certificate</title>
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
            <h2>หน่วยที่ 8: Web Server และ SSL Certificate</h2>
            <p>สัปดาห์ที่ 9 | เวลาเรียน 5 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>แยกเว็บด้วยชื่อ</strong> IP เดียวให้บริการได้หลายเว็บด้วย Virtual Host</p>
                    <p><strong>ตรวจก่อนโหลด</strong> ไฟล์ผิดไฟล์เดียวทำให้ทุกเว็บหยุดได้</p>
                    <p><strong>HTTPS ต้องเชื่อถือได้</strong> ชื่อตรง, CA ที่รู้จัก และไม่หมดอายุ</p>
                </div>
            </section>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายรหัสสถานะ HTTP และแนวทางตรวจสอบได้<br>2. อธิบายการทำงานของ Virtual Host และ Reverse Proxy ได้<br>3. อธิบายบทบาทของ CA และเงื่อนไขของใบรับรองที่เชื่อถือได้<br>4. เปรียบเทียบ Nginx, Apache, Caddy และ Nginx Proxy Manager ได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. สร้าง Virtual Host ด้วย Nginx และ Apache ได้<br>2. ตั้ง Reverse Proxy และ HTTPS ด้วย CA ภายในได้<br>3. ใช้ Caddy และ Nginx Proxy Manager ให้บริการ HTTPS ได้<br>4. หาสาเหตุที่เว็บเสียจากรหัสสถานะและ Log ได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. เก็บกุญแจส่วนตัวของ CA เป็นความลับ<br>2. ตรวจไวยากรณ์ก่อนโหลดค่าใหม่ทุกครั้ง</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 8</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-8-1">เรื่องที่ 8.1: HTTP และรหัสสถานะ</a></li>
                    <li><a href="#topic-8-2">เรื่องที่ 8.2: Virtual Host: หลายเว็บบน IP เดียว</a></li>
                    <li><a href="#topic-8-3">เรื่องที่ 8.3: Reverse Proxy</a></li>
                    <li><a href="#topic-8-4">เรื่องที่ 8.4: HTTPS, ใบรับรอง และ CA</a></li>
                    <li><a href="#topic-8-5">เรื่องที่ 8.5: เลือกใช้ Nginx, Apache, Caddy หรือ NPM</a></li>
                    <li><a href="#topic-8-6">เรื่องที่ 8.6: Log บอกอะไร</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: เว็บของบริษัทสี่เว็บบนเครื่องเดียว (8 ขั้นตอน)</a></li>
                    <li><a href="#review">คำถามทบทวน</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>หน่วยนี้มี<strong>แบบฝึก 3 ชุด</strong>ในหน้าเว็บ: เลือก Virtual Host, ตรวจใบรับรอง และอ่านหลักฐานเว็บเสีย และมี<strong>ภาพเคลื่อนไหว TLS</strong> ในเรื่องที่ 8.4 ให้กดดูทีละขั้น <strong>ทายก่อน</strong>แล้วค่อยกดดูคำตอบ</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <h4 class="topic-title" id="topic-8-1">เรื่องที่ 8.1: HTTP และรหัสสถานะ</h4>
                <p>เบราว์เซอร์ส่ง<strong>คำขอ (Request)</strong> แม่ข่ายส่ง<strong>คำตอบ (Response)</strong> พร้อมรหัสสามหลักซึ่งบอกว่าต้องแก้ที่ใคร HTTP ใช้พอร์ต <strong>80</strong> HTTPS ใช้ <strong>443</strong>:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="20%">รหัส</th><th width="45%">ความหมาย</th><th>ตรวจที่ใด</th></tr>
                    <tr><td><code class="inline-code">200</code></td><td>สำเร็จ</td><td>-</td></tr>
                    <tr><td><code class="inline-code">301</code> / <code class="inline-code">308</code></td><td>ย้ายไปที่อยู่ใหม่ เช่น จาก http ไป https</td><td>-</td></tr>
                    <tr><td><code class="inline-code">403</code></td><td>มีแต่ไม่ให้เข้า</td><td>สิทธิ์ไฟล์ของ www-data</td></tr>
                    <tr><td><code class="inline-code">404</code></td><td>ไม่พบ</td><td>ชื่อไฟล์, <code class="inline-code">root</code>, ชื่อเว็บ</td></tr>
                    <tr><td><code class="inline-code">502</code></td><td>Proxy ติดต่อแอปข้างหลังไม่ได้</td><td>แอปหยุดหรือพอร์ตผิด</td></tr>
                </table>
                <h4 class="topic-title" id="topic-8-2">เรื่องที่ 8.2: Virtual Host: หลายเว็บบน IP เดียว</h4>
                <p>ทุกชื่อใน DNS ชี้มาที่ IP เดียวกัน แม่ข่ายแยกเว็บด้วยบรรทัด <strong><code class="inline-code">Host</code></strong> ที่เบราว์เซอร์ส่งมา Nginx เรียกว่า <strong>Server Block</strong> Apache เรียกว่า <strong>VirtualHost</strong> ชื่อที่ไม่ตรงกับใครจะไปที่ <strong>default_server</strong>:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit8-vhost.svg" alt="เบราว์เซอร์ส่ง Host มาที่ Nginx พอร์ต 80 และ 443 www และ sales ส่งไฟล์จาก /var/www ส่วน app ส่งต่อ Apache พอร์ต 8081 และ status ส่งต่อแอปพอร์ต 8080" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 8.1:</strong> สองเว็บแรกเป็นไฟล์ สองเว็บหลังเป็น Reverse Proxy
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <div id="vhost-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-8-3">เรื่องที่ 8.3: Reverse Proxy</h4>
                <p><strong>Reverse Proxy</strong> รับคำขอแทนแอปแล้วส่งต่อให้ ผู้ใช้จำชื่อเดียวโดยไม่ต้องรู้พอร์ต ตั้ง HTTPS ที่จุดเดียว และแอปไม่ต้องเปิดสู่เครือข่าย แอปจะเห็นผู้ขอเป็น Proxy เสมอ จึงต้องส่ง IP จริงไปใน <code class="inline-code">X-Forwarded-For</code></p>
                <h4 class="topic-title" id="topic-8-4">เรื่องที่ 8.4: HTTPS, ใบรับรอง และ CA</h4>
                <p>HTTPS ให้สองอย่าง: <strong>เข้ารหัส</strong>ข้อมูล และ<strong>ยืนยัน</strong>ว่าคุยกับแม่ข่ายตัวจริง ส่วนหลังต้องมี <strong>CA (Certificate Authority)</strong> ที่ลูกข่ายเชื่อถือเป็นผู้ลงนาม:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit8-tls.svg" alt="CA ของห้องเรียนใช้ ca.key ลงนามใบรับรองของ server01 แล้ว client01 ที่ติดตั้ง ca.crt ไว้ตรวจชื่อ CA และวันหมดอายุ" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 8.2:</strong> CA คนเดียวลงนามให้ได้หลายเว็บ ลูกข่ายติดตั้ง ca.crt ครั้งเดียว
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="20%">ชนิด</th><th width="40%">ลักษณะ</th><th>เหมาะกับ</th></tr>
                    <tr><td>Let's Encrypt</td><td>ฟรี ต่ออายุอัตโนมัติ เบราว์เซอร์เชื่อทันที</td><td>เว็บที่มีโดเมนจริงและเข้าถึงได้จากอินเทอร์เน็ต หรือยืนยันผ่าน DNS</td></tr>
                    <tr><td>CA ขององค์กร</td><td>ต้องติดตั้ง ca.crt ในทุกเครื่อง</td><td>ระบบภายใน และแล็บนี้</td></tr>
                    <tr><td>Self-signed</td><td>ไม่มีใครรับรอง เบราว์เซอร์เตือนเสมอ</td><td>ทดสอบชั่วคราว</td></tr>
                </table>
                <p>ก่อนเบราว์เซอร์ส่งคำขอแรก ทั้งสองฝ่ายทำ <strong>TLS Handshake</strong> เพื่อตกลงกุญแจและตรวจใบรับรอง ตัวอย่างนี้คือ <code class="inline-code">https://www.vecskill.ovec</code> ที่จะสร้างในปฏิบัติการ ดูว่าแต่ละขั้น<strong>ผู้ดักฟังเห็นอะไร</strong>:</p>
                <div id="tls-animation"><p>ภาพเคลื่อนไหวนี้ต้องเปิด JavaScript</p></div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> หลังจบขั้นตอนที่ 5 ของปฏิบัติการ ใช้ <code class="inline-code">curl -v https://www.vecskill.ovec</code> บน client01 แล้วจับคู่บรรทัด <code class="inline-code">TLS handshake</code> กับขั้นในภาพ ถ้าเพิ่ม <code class="inline-code">--tls-max 1.2</code> จะเห็นข้อความต่างไปและมี Handshake เพิ่มอีกหนึ่งรอบ</div>
                <div id="cert-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <div style="border:1px solid #a5b4fc; border-left:5px solid #4338ca; border-radius:6px; background:#eef2ff; padding:12px 16px; margin:16px 0;">
                <p style="margin:0 0 6px;"><strong>🌐 Private กับ Public IP: เปิดเว็บให้คนนอกเข้าได้อย่างไร</strong></p>
                <p>เว็บในแล็บเข้าได้เฉพาะในวง เพราะ server01 มีแต่ Private IP ถ้าต้องการให้ทุกคนเข้าได้ มีสามทาง:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="26%">วิธี</th><th width="36%">ใครมี Public IP</th><th>ข้อควรรู้</th></tr>
                    <tr><td>เช่าเครื่องบน Cloud</td><td>ได้ Public IP ของเครื่องเอง</td><td>เปิดเฉพาะ 80 และ 443 ชี้ DNS มาที่ IP นี้</td></tr>
                    <tr><td>Port Forwarding ที่ Router</td><td>Router มี Public IP แล้วส่งพอร์ต 80, 443 มาที่ Private IP ของเว็บ</td><td>ใช้ไม่ได้ถ้าผู้ให้บริการใช้ CGNAT</td></tr>
                    <tr><td>Reverse Proxy หรือ Tunnel</td><td>เครื่องที่มี Public IP รับแทน แล้วส่งต่อเข้ามา</td><td>เครื่องเว็บและฐานข้อมูลอยู่หลัง Private IP ได้ทั้งหมด</td></tr>
                </table>
                <p><strong>Let's Encrypt ตรวจจากอินเทอร์เน็ต</strong> วิธีทั่วไปจะเรียกพอร์ต 80 ของชื่อเว็บ จึงต้องเข้าถึงได้ผ่าน Public IP เว็บที่มีแต่ Private IP ใช้วิธียืนยันผ่าน DNS หรือ CA ภายในแทน และถ้าใน Log ทุกคำขอมาจาก IP เดียวกัน อาจเป็น IP ของ Proxy หรือคนทั้งองค์กรที่ออกด้วย Public IP เดียวกัน</p>
                <p style="margin:6px 0 0; font-size:0.9rem;">ทบทวน: <a href="unit4.php#topic-4-7">เรื่องที่ 4.7 Private IP กับ Public IP</a></p>
                </div>
                <h4 class="topic-title" id="topic-8-5">เรื่องที่ 8.5: เลือกใช้ Nginx, Apache, Caddy หรือ NPM</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="14%"></th><th width="20%">Nginx</th><th width="22%">Apache</th><th width="22%">Caddy</th><th>NPM</th></tr>
                    <tr><td>ตั้งค่าด้วย</td><td>ไฟล์</td><td>ไฟล์, <code class="inline-code">.htaccess</code></td><td><code class="inline-code">Caddyfile</code> สั้นมาก</td><td>หน้าเว็บ</td></tr>
                    <tr><td>HTTPS</td><td>ตั้งเอง</td><td>ตั้งเอง</td><td><strong>อัตโนมัติ</strong></td><td>ขอผ่านหน้าเว็บ</td></tr>
                    <tr><td>จุดเด่น</td><td>เร็ว, ใช้แพร่หลาย</td><td>โมดูลมาก, PHP</td><td>ตั้งง่าย, ต่ออายุเอง</td><td>ไม่ต้องเขียนไฟล์</td></tr>
                    <tr><td>ติดตั้ง</td><td>apt</td><td>apt</td><td>apt</td><td>Docker</td></tr>
                    <tr><td>ข้อจำกัด</td><td>ไวยากรณ์ต้องแม่น</td><td>ใช้หน่วยความจำมากกว่า</td><td>ตัวอย่างน้อยกว่า</td><td>เป็น Proxy เป็นหลัก เก็บค่าในฐานข้อมูล</td></tr>
                </table>
                <p><strong>NPM</strong> ในหน่วยนี้คือ <strong>Nginx Proxy Manager</strong> ไม่ใช่ npm ของ Node.js ทุกตัวต้องการพอร์ต 80 และ 443 จึงเปิดพร้อมกันบน IP เดียวกันไม่ได้</p>
                <h4 class="topic-title" id="topic-8-6">เรื่องที่ 8.6: Log บอกอะไร</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="20%">ชนิด</th><th width="42%">ใช้ตอบคำถาม</th><th>ที่อยู่</th></tr>
                    <tr><td>Access log</td><td>ใครขออะไร ได้รหัสใด</td><td><code class="inline-code">/var/log/nginx/access.log</code></td></tr>
                    <tr><td>Error log</td><td>สาเหตุที่ได้ 403, 404 หรือ 502</td><td><code class="inline-code">/var/log/nginx/error.log</code></td></tr>
                    <tr><td>journal</td><td>สาเหตุที่บริการเริ่มไม่ได้</td><td><code class="inline-code">journalctl -u nginx</code></td></tr>
                </table>
                <div id="weblog-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน: เว็บของบริษัทสี่เว็บบนเครื่องเดียว</h3>
                <p>ใช้ <strong>server01</strong> และ <strong>client01</strong> จากหน่วยที่ 7 ผลลัพธ์มาจาก Ubuntu Server 26.04.1, Nginx 1.28.3, Apache 2.4.66, Caddy 2.6.2 และ NPM 2.16.0 ขั้นตอนที่ 1–6 เป็นงานหลัก ขั้นตอนที่ 7–8 ทำบน client01 เพื่อไม่ให้แย่งพอร์ต 80 กับ Nginx</p>
                <p>📦 ชุดไฟล์แล็บ: <a href="assets/lab/unit8-lab.tar.gz" download>unit8-lab.tar.gz</a> (3 KB) มีไฟล์ตั้งค่าทุกเว็บ, สคริปต์สร้าง CA และสคริปต์สร้างปัญหา</p>
                <p class="read-more">📖 อ้างอิงแล็บ: <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=nginx&amp;f=1" target="_blank" rel="noopener">Nginx: Install</a>, <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=nginx&amp;f=2" target="_blank" rel="noopener">Virtual Hostings</a> และ <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=nginx&amp;f=10" target="_blank" rel="noopener">Reverse Proxy</a> จาก server-world.info (ภาษาอังกฤษ)</p>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>ติดตั้ง Nginx และเพิ่มชื่อใน DNS (20 นาที)</strong>
                        <p>ทำ Snapshot ของ server01 ชื่อ <code class="inline-code">08-before-unit8</code> แล้วติดตั้ง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo apt update
sudo apt install nginx
systemctl is-active nginx
sudo ss -lntp | grep ':80 '
ls -l /etc/nginx/sites-enabled
sudo ufw allow 'Nginx Full'</pre>
</div>
                        <p><code class="inline-code">Nginx Full</code> คือพอร์ต 80 และ 443 เพิ่มชื่อเว็บใน <code class="inline-code">/etc/bind/db.vecskill.ovec</code> <strong>และเพิ่ม Serial</strong> (<code class="inline-code">www</code> มีแล้วจากหน่วยที่ 7):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เพิ่มใน /etc/bind/db.vecskill.ovec</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sales     IN  CNAME  server01.vecskill.ovec.
app       IN  CNAME  server01.vecskill.ovec.
status    IN  CNAME  server01.vecskill.ovec.
caddy     IN  CNAME  client01.vecskill.ovec.
proxy     IN  CNAME  client01.vecskill.ovec.</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo named-checkzone vecskill.ovec /etc/bind/db.vecskill.ovec
sudo rndc reload vecskill.ovec</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>dig +short sales.vecskill.ovec
curl -I http://www.vecskill.ovec</pre>
</div>
                        <p>ต้องได้ <code class="inline-code">HTTP/1.1 200 OK</code> ถ้าต้องการเปิดด้วยเบราว์เซอร์บน Windows ให้เปิด Notepad แบบผู้ดูแลระบบ เพิ่มบรรทัดนี้ใน <code class="inline-code">C:\Windows\System32\drivers\etc\hosts</code> และ<strong>ลบออกเมื่อจบหน่วย</strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">hosts (Windows)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>172.16.3.10  www.vecskill.ovec sales.vecskill.ovec app.vecskill.ovec status.vecskill.ovec</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>Virtual Host ด้วย Nginx สองเว็บ (40 นาที)</strong>
                        <p>สร้างโฟลเดอร์และหน้าแรกของแต่ละเว็บ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo mkdir -p /var/www/www /var/www/sales
echo '&lt;h1&gt;เว็บ www&lt;/h1&gt;' | sudo tee /var/www/www/index.html
echo '&lt;h1&gt;เว็บ sales&lt;/h1&gt;' | sudo tee /var/www/sales/index.html
sudo nano /etc/nginx/sites-available/www.conf</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/nginx/sites-available/www.conf</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>server {
    listen 80;
    server_name www.vecskill.ovec;

    root /var/www/www;
    index index.html;
    access_log /var/log/nginx/www.access.log;

    location / {
        try_files $uri $uri/ =404;
    }
}</pre>
</div>
                        <p>สร้าง <code class="inline-code">sales.conf</code> แบบเดียวกัน โดยเปลี่ยน <code class="inline-code">server_name</code>, <code class="inline-code">root</code> และ <code class="inline-code">access_log</code> แล้วสร้างเว็บสำหรับชื่อที่ไม่รู้จัก:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/nginx/sites-available/default-deny.conf</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>server {
    listen 80 default_server;
    server_name _;
    return 404;
}</pre>
</div>
                        <p>ไฟล์ใน <code class="inline-code">sites-available</code> ยังไม่มีผล ต้องทำลิงก์ไปที่ <code class="inline-code">sites-enabled</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd /etc/nginx/sites-enabled
sudo ln -s ../sites-available/www.conf .
sudo ln -s ../sites-available/sales.conf .
sudo ln -s ../sites-available/default-deny.conf .
sudo rm default
sudo nginx -t
sudo systemctl reload nginx</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>curl http://www.vecskill.ovec
curl http://sales.vecskill.ovec
curl -s -o /dev/null -w '%{http_code}\n' http://192.168.10.10
curl -H 'Host: sales.vecskill.ovec' http://192.168.10.10</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>&lt;h1&gt;เว็บ www&lt;/h1&gt;
&lt;h1&gt;เว็บ sales&lt;/h1&gt;
404
&lt;h1&gt;เว็บ sales&lt;/h1&gt;</pre>
</div>
                        <p>คำสั่งสุดท้ายพิสูจน์ว่า Nginx เลือกเว็บจาก <code class="inline-code">Host</code> ไม่ใช่จาก IP</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">a duplicate default server for 0.0.0.0:80</code></strong>: ลืมลบ <code class="inline-code">sites-enabled/default</code> ไฟล์ต้นฉบับยังอยู่ใน sites-available</li>
                                <li><strong>แก้แล้วไม่เปลี่ยน</strong>: ลืม reload หรือ <code class="inline-code">nginx -t</code> ไม่ผ่าน เมื่อ reload ไม่สำเร็จ Nginx จะใช้ค่าเดิมต่อ</li>
                                <li><strong><code class="inline-code">too many levels of symbolic links</code></strong>: สร้างลิงก์ผิดโฟลเดอร์ ตรวจด้วย <code class="inline-code">ls -l /etc/nginx/sites-enabled</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>VirtualHost ด้วย Apache (30 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo apt install apache2
systemctl status apache2</pre>
</div>
                        <p>Apache ต้อง<strong>เริ่มไม่ได้</strong> พร้อมข้อความ <code class="inline-code">(98)Address already in use</code> เพราะ Nginx ใช้พอร์ต 80 อยู่ ย้าย Apache ไปพอร์ต 8081 และรับเฉพาะจากเครื่องตนเอง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/apache2/ports.conf (แก้บรรทัด Listen 80)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Listen 127.0.0.1:8081</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/apache2/sites-available/app.conf</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>&lt;VirtualHost *:8081&gt;
    ServerName app.vecskill.ovec
    DocumentRoot /var/www/app

    &lt;Directory /var/www/app&gt;
        Options -Indexes
        Require all granted
    &lt;/Directory&gt;

    ErrorLog ${APACHE_LOG_DIR}/app.error.log
    CustomLog ${APACHE_LOG_DIR}/app.access.log combined
&lt;/VirtualHost&gt;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo mkdir -p /var/www/app
echo '&lt;h1&gt;เว็บ app จาก Apache&lt;/h1&gt;' | sudo tee /var/www/app/index.html
sudo a2dissite 000-default
sudo a2ensite app
sudo apache2ctl configtest
sudo systemctl restart apache2
sudo apache2ctl -S
curl -I http://127.0.0.1:8081</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="24%"></th><th width="36%">Nginx</th><th>Apache</th></tr>
                    <tr><td>ไฟล์ของเว็บ</td><td><code class="inline-code">server { }</code></td><td><code class="inline-code">&lt;VirtualHost&gt;</code></td></tr>
                    <tr><td>ชื่อเว็บ</td><td><code class="inline-code">server_name</code></td><td><code class="inline-code">ServerName</code>, <code class="inline-code">ServerAlias</code></td></tr>
                    <tr><td>โฟลเดอร์</td><td><code class="inline-code">root</code></td><td><code class="inline-code">DocumentRoot</code></td></tr>
                    <tr><td>เปิด / ปิดเว็บ</td><td><code class="inline-code">ln -s</code> / <code class="inline-code">rm</code></td><td><code class="inline-code">a2ensite</code> / <code class="inline-code">a2dissite</code></td></tr>
                    <tr><td>ตรวจไวยากรณ์</td><td><code class="inline-code">nginx -t</code></td><td><code class="inline-code">apache2ctl configtest</code></td></tr>
                </table>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=httpd&amp;f=1" target="_blank" rel="noopener">Apache2 จาก server-world.info</a> (ภาษาอังกฤษ)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>Reverse Proxy ไป Apache และแอปของบริษัท (20 นาที)</strong>
                        <p>แอป <code class="inline-code">company-status</code> จากหน่วยที่ 4 ทำงานที่พอร์ต 8080 ให้ผู้ใช้เข้าด้วยชื่อแทน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/nginx/sites-available/status.conf</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>server {
    listen 80;
    server_name status.vecskill.ovec;

    location / {
        proxy_pass http://127.0.0.1:8080;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
    }
}</pre>
</div>
                        <p>สร้าง <code class="inline-code">app.conf</code> แบบเดียวกัน เปลี่ยนชื่อเป็น <code class="inline-code">app.vecskill.ovec</code> และพอร์ตเป็น <code class="inline-code">8081</code> แล้วเปิดใช้ทั้งสอง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd /etc/nginx/sites-enabled
sudo ln -s ../sites-available/status.conf .
sudo ln -s ../sites-available/app.conf .
sudo nginx -t
sudo systemctl reload nginx</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>curl http://status.vecskill.ovec
curl http://app.vecskill.ovec
curl -I http://app.vecskill.ovec | grep Server</pre>
</div>
                        <p><code class="inline-code">Server</code> เป็น nginx แม้หน้าเว็บมาจาก Apache ดู <code class="inline-code">sudo tail -2 /var/log/apache2/app.access.log</code> จะเห็นผู้ขอเป็น <code class="inline-code">127.0.0.1</code> IP จริงอยู่ใน <code class="inline-code">X-Forwarded-For</code></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>HTTPS ด้วย CA ของห้องเรียน (45 นาที)</strong>
                        <p>สร้าง CA และใบรับรอง <code class="inline-code">*.vecskill.ovec</code> อ่านสคริปต์ก่อนรัน แล้วตอบว่าบรรทัดใดสร้าง CA บรรทัดใดลงนาม:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ~
tar -xzf unit8-lab.tar.gz
cat unit8-lab/make-ca.sh
bash unit8-lab/make-ca.sh
ls -l ~/ca
openssl x509 -in ~/ca/vecskill.crt -noout -subject -issuer -dates -ext subjectAltName</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้ (บรรทัดท้าย)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>vecskill.crt: OK

subject=CN=vecskill.ovec
issuer=O=Vecskill Lab, CN=Vecskill Classroom CA
notBefore=Dec 19 12:03:06 2026 GMT
notAfter=Dec 19 12:03:06 2027 GMT
X509v3 Subject Alternative Name: 
    DNS:vecskill.ovec, DNS:*.vecskill.ovec</pre>
</div>
                        <p><strong><code class="inline-code">ca.key</code> ห้ามออกจากเครื่องนี้และห้ามส่งขึ้น Git</strong> ผู้ที่ได้ไปสร้างเว็บปลอมที่เครื่องในห้องเชื่อถือได้ ในองค์กรเก็บไว้ในเครื่องที่ไม่ต่อเครือข่าย ติดตั้งใบรับรองให้ Nginx:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo install -m 644 ~/ca/vecskill.crt /etc/ssl/certs/
sudo install -m 600 ~/ca/vecskill.key /etc/ssl/private/
sudo nano /etc/nginx/sites-available/www.conf</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/nginx/sites-available/www.conf (แทนของเดิม)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>server {
    listen 80;
    server_name www.vecskill.ovec;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl;
    http2 on;
    server_name www.vecskill.ovec;

    ssl_certificate     /etc/ssl/certs/vecskill.crt;
    ssl_certificate_key /etc/ssl/private/vecskill.key;

    root /var/www/www;
    index index.html;
    access_log /var/log/nginx/www.access.log;

    location / {
        try_files $uri $uri/ =404;
    }
}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo nginx -t
sudo systemctl reload nginx</pre>
</div>
                        <p>คัดลอก <code class="inline-code">ca.crt</code> ไป client01 ผ่าน Windows ดูผล<strong>ก่อนและหลัง</strong>เชื่อถือ CA:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>scp server01:ca/ca.crt .
scp ca.crt client01:</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>curl https://www.vecskill.ovec
sudo cp ca.crt /usr/local/share/ca-certificates/vecskill-ca.crt
sudo update-ca-certificates
curl https://www.vecskill.ovec
curl -I http://www.vecskill.ovec</pre>
</div>
                        <p>ครั้งแรกต้องผิดพลาด <code class="inline-code">curl: (60) ... unable to get local issuer certificate</code> ครั้งที่สองสำเร็จ และ <code class="inline-code">http</code> ต้องได้ <code class="inline-code">301</code> ไป <code class="inline-code">https</code> <strong>อย่าแก้ด้วย <code class="inline-code">curl -k</code></strong> เพราะเป็นการปิดการตรวจ</p>
                        <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:10px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ให้ Windows เชื่อถือ CA ชั่วคราว (ถ้าต้องการดูในเบราว์เซอร์)</summary>
                        <p>ทำเฉพาะในเครื่องฝึก ใช้กับบัญชีของตนเท่านั้น และลบเมื่อจบหน่วย เพราะเครื่องจะเชื่อทุกเว็บที่ CA นี้ลงนาม:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>certutil -user -addstore Root ca.crt
# เมื่อจบหน่วย
certutil -user -delstore Root "Vecskill Classroom CA"</pre>
</div>
                        </details>
                        <p>ทำให้ <code class="inline-code">sales</code>, <code class="inline-code">app</code> และ <code class="inline-code">status</code> เป็น HTTPS ด้วยใบรับรองเดียวกัน แล้วรัน <code class="inline-code">sudo nginx -t</code> ทุกครั้ง</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">key values mismatch</code></strong>: ใบรับรองกับกุญแจไม่ใช่คู่กัน มักเกิดจากรัน make-ca.sh ซ้ำแล้วคัดลอกไฟล์เดียว</li>
                                <li><strong><code class="inline-code">ERR_CERT_COMMON_NAME_INVALID</code></strong>: ชื่อที่เปิดไม่อยู่ใน SAN</li>
                                <li><strong><code class="inline-code">certificate is not yet valid</code></strong>: เวลาของเครื่องผิด ตรวจ <code class="inline-code">timedatectl</code></li>
                            </ul>
                        </div>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=ssl&amp;f=1" target="_blank" rel="noopener">Create SSL Certificate (Self Signed) จาก server-world.info</a> (ภาษาอังกฤษ)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>แก้ปัญหา: บางเว็บเปิดไม่ได้ (35 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ~/unit8-lab
sudo bash break-web.sh random</pre>
</div>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>client01: เปิดทั้งสี่เว็บด้วย <code class="inline-code">curl -I</code> จดรหัสหรือข้อความผิดพลาดของแต่ละเว็บ เสียเว็บเดียวหรือทุกเว็บ</li>
                            <li>server01: <code class="inline-code">systemctl status nginx</code> และ <code class="inline-code">sudo nginx -t</code></li>
                            <li>server01: <code class="inline-code">sudo tail -5 /var/log/nginx/error.log</code></li>
                            <li>ถ้าเป็นเรื่องใบรับรอง: <code class="inline-code">openssl s_client -connect 192.168.10.10:443 -servername www.vecskill.ovec &lt;/dev/null | head</code></li>
                        </ol>
                        <p>ทำให้ครบโดยใช้เลข <code class="inline-code">1</code> ถึง <code class="inline-code">4</code> แทน <code class="inline-code">random</code></p>
                        <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:10px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ดูเฉลยหลังแก้ได้แล้ว</summary>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>แบบที่ 1 ไวยากรณ์ผิด</strong>: <strong>ทุกเว็บ</strong>เปิดไม่ได้ แม้ผิดเพียงไฟล์เดียว <code class="inline-code">nginx -t</code> แสดง <code class="inline-code">invalid number of arguments in "root" directive</code> เพราะขาด <code class="inline-code">;</code></li>
                            <li><strong>แบบที่ 2 สิทธิ์โฟลเดอร์</strong>: www ได้ <code class="inline-code">403</code> Log ขึ้น <code class="inline-code">(13: Permission denied)</code> ดู <code class="inline-code">namei -l /var/www/www/index.html</code> แก้ด้วย <code class="inline-code">sudo chmod 755 /var/www/www</code> ห้ามใช้ 777</li>
                            <li><strong>แบบที่ 3 ใบรับรองผิดใบ</strong>: <code class="inline-code">curl: (60)</code> ขึ้น <code class="inline-code">certificate subject name 'old-server' does not match</code> คัดลอกคู่ที่ถูกจาก <code class="inline-code">~/ca</code> แล้ว reload</li>
                            <li><strong>แบบที่ 4 แอปหยุด</strong>: status ได้ <code class="inline-code">502</code> Log ขึ้น <code class="inline-code">Connection refused while connecting to upstream</code> แก้ที่แอป <code class="inline-code">sudo systemctl start company-status</code> ไม่ใช่ที่ Nginx</li>
                        </ul>
                        </details>
                        <p>จบแล้วคืนค่าด้วย <code class="inline-code">sudo bash break-web.sh restore</code> ปิดเครื่อง ทำ Snapshot ชื่อ <code class="inline-code">08-web</code> แล้วเปิดใหม่ เพิ่มรายชื่อเว็บ, พอร์ต และวันหมดอายุของใบรับรองใน <code class="inline-code">server01.md</code></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>Caddy: HTTPS ในไม่กี่บรรทัด (20 นาที)</strong>
                        <p>ทำ Snapshot ของ client01 ชื่อ <code class="inline-code">08-before-caddy</code> แล้วติดตั้งจาก Repository ของ Ubuntu (รุ่น 2.6.2 ถ้าต้องการรุ่นล่าสุดให้ใช้ Repository ของผู้พัฒนา):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo apt install caddy
sudo mkdir -p /var/www/caddy
echo '&lt;h1&gt;เว็บจาก Caddy&lt;/h1&gt;' | sudo tee /var/www/caddy/index.html
sudo nano /etc/caddy/Caddyfile</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/caddy/Caddyfile (แทนทั้งไฟล์)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>caddy.vecskill.ovec {
    tls internal
    root * /var/www/caddy
    file_server
}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo -u caddy caddy validate --config /etc/caddy/Caddyfile
sudo systemctl reload caddy
curl -I http://caddy.vecskill.ovec
curl https://caddy.vecskill.ovec
curl -k https://caddy.vecskill.ovec</pre>
</div>
                        <p>Caddy เปลี่ยน http เป็น https ให้เอง (<code class="inline-code">308</code>) แต่ curl ยังไม่เชื่อ เพราะ <code class="inline-code">tls internal</code> สร้าง <strong>CA ของ Caddy เอง</strong> ใบรับรองอายุ 12 ชั่วโมงและต่อเองตลอด ถ้าเป็นโดเมนจริงที่เข้าถึงได้จากอินเทอร์เน็ต ให้<strong>ลบบรรทัด <code class="inline-code">tls</code></strong> แล้ว Caddy จะขอใบรับรองสาธารณะให้</p>
                        <p>เปลี่ยนมาใช้ CA ของห้องเรียนซึ่ง client01 เชื่อถือแล้ว:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>scp server01:ca/vecskill.crt .
scp server01:ca/vecskill.key .
scp vecskill.crt vecskill.key client01:</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo install -m 644 vecskill.crt /etc/caddy/
sudo install -m 640 -g caddy vecskill.key /etc/caddy/
rm vecskill.key
sudo nano /etc/caddy/Caddyfile</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เปลี่ยนบรรทัด tls internal เป็น</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>    tls /etc/caddy/vecskill.crt /etc/caddy/vecskill.key</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo systemctl reload caddy
curl https://caddy.vecskill.ovec</pre>
</div>
                        <p>เพิ่มเว็บที่สองแบบ Reverse Proxy ได้ด้วยบล็อกเดียว เช่น <code class="inline-code">reverse_proxy 192.168.10.10:8080</code> เทียบจำนวนบรรทัดกับ <code class="inline-code">status.conf</code> ของ Nginx</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">unrecognized directive</code></strong>: สะกดคำสั่งผิด ดูเลขบรรทัดหลังชื่อไฟล์</li>
                                <li><strong>ขอใบรับรองไม่สำเร็จใน journal</strong>: ลืมบรรทัด <code class="inline-code">tls</code> Caddy จึงพยายามขอใบรับรองสาธารณะให้ชื่อ <code class="inline-code">.ovec</code> ซึ่งไม่มีจริง</li>
                            </ul>
                        </div>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://caddyserver.com/docs/automatic-https" target="_blank" rel="noopener">Caddy: Automatic HTTPS (ภาษาอังกฤษ)</a> (ภาษาอังกฤษ)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>Nginx Proxy Manager: จัดการ Proxy ผ่านหน้าเว็บ (30 นาที)</strong>
                        <p>NPM แจกเป็น Docker Image หน่วยที่ 12 จะอธิบาย Docker ละเอียด ตอนนี้ใช้ตามคำสั่ง ปิด client01 เพิ่ม RAM เป็น 2 GB แล้วเปิดใหม่ ต้องมีพื้นที่ว่างอย่างน้อย 5 GB และดาวน์โหลดรวมประมาณ 600 MB <strong>ผู้สอนควรให้ทำเป็นกลุ่ม</strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo systemctl disable --now caddy
df -h /
sudo apt install docker.io docker-compose-v2
mkdir ~/npm
cd ~/npm
nano compose.yaml</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">~/npm/compose.yaml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>services:
  npm:
    image: jc21/nginx-proxy-manager:2.17.1
    restart: unless-stopped
    ports:
      - "80:80"
      - "443:443"
      - "127.0.0.1:81:81"
    environment:
      TZ: Asia/Bangkok
    volumes:
      - ./data:/data
      - ./letsencrypt:/etc/letsencrypt</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo docker compose up -d
sudo docker compose ps
sudo docker compose logs --tail 5</pre>
</div>
                        <p>พอร์ต 81 คือหน้าจัดการ <strong>ผู้ที่เปิดเป็นคนแรกได้ตั้งบัญชีผู้ดูแล</strong> และพอร์ตที่ Docker เปิดจะ<strong>ข้ามกฎของ UFW</strong> จึงผูกไว้กับ <code class="inline-code">127.0.0.1</code> และเข้าผ่าน Tunnel บน server01 เปิดให้วง LAB เรียกแอปได้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo ufw allow in on ens33 to any port 8080 proto tcp comment 'status from LAB'</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh -L 8181:localhost:81 client01</pre>
</div>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>เปิด <code class="inline-code">http://localhost:8181</code> หน้า <strong>Welcome!</strong> ให้ตั้งชื่อ อีเมล และรหัสผ่านของผู้ดูแล (บทเรียนเก่าบนอินเทอร์เน็ตที่ให้ใช้ admin@example.com เป็นของรุ่นก่อน)</li>
                            <li>เมนู <strong>Certificates</strong> เพิ่ม <strong>Custom Certificate</strong> เลือก <code class="inline-code">vecskill.crt</code> ในช่อง Certificate และ <code class="inline-code">vecskill.key</code> ในช่อง Certificate Key</li>
                            <li>เมนู <strong>Hosts &gt; Proxy Hosts</strong> เพิ่ม Proxy Host: Domain Names <code class="inline-code">proxy.vecskill.ovec</code>, Scheme <code class="inline-code">http</code>, Forward Hostname / IP <code class="inline-code">192.168.10.10</code>, Forward Port <code class="inline-code">8080</code></li>
                            <li>ส่วน <strong>SSL</strong> เลือกใบรับรองที่เพิ่ม เปิด <strong>Force SSL</strong> และ <strong>HTTP/2 Support</strong> แล้วกด <strong>Save</strong></li>
                        </ol>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>curl -I http://proxy.vecskill.ovec
curl https://proxy.vecskill.ovec
sudo ls ~/npm/data/nginx/proxy_host
sudo cat ~/npm/data/nginx/proxy_host/1.conf</pre>
</div>
                        <p>ไฟล์สุดท้ายคือ<strong>ไฟล์ Nginx ที่ NPM เขียนให้</strong> หาบรรทัด <code class="inline-code">server_name</code>, <code class="inline-code">ssl_certificate</code> และส่วน Proxy แล้วเทียบกับที่เขียนเองในขั้นตอนที่ 4–5</p>
                        <p>จบแล้ว<strong>ย้อน client01 กลับไปที่ <code class="inline-code">08-before-caddy</code></strong> ลบ <code class="inline-code">vecskill.key</code> จาก Windows และลบบรรทัดใน hosts</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">address already in use</code></strong> ตอน compose up: Caddy ยังทำงานอยู่</li>
                                <li><strong><code class="inline-code">ERROR: /etc/letsencrypt is not mounted!</code></strong>: ขาด volume บรรทัดที่สองใน compose.yaml</li>
                                <li><strong>502 หรือ 504 จาก NPM</strong>: UFW ของ server01 ยังไม่เปิด 8080 ให้วง LAB หรือใส่ <code class="inline-code">localhost</code> ในช่อง Forward ซึ่งหมายถึงตัว Container เอง</li>
                            </ul>
                        </div>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://nginxproxymanager.com/setup/" target="_blank" rel="noopener">Nginx Proxy Manager: Full Setup Instructions (ภาษาอังกฤษ)</a> (ภาษาอังกฤษ)</p>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">www และ sales ใช้ IP เดียวกัน Nginx แยกได้อย่างไร</summary><p style="margin:8px 0 0;">อ่านบรรทัด Host ในคำขอ แล้วเทียบกับ server_name ถ้าไม่ตรงกับเว็บใดเลยจะใช้ default_server</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ได้ 502 ควรตรวจอะไรก่อน</summary><p style="margin:8px 0 0;">แอปที่ proxy_pass ชี้ไป เพราะ Nginx ทำงานอยู่แต่ติดต่อปลายทางไม่ได้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ใบรับรองผ่านการตรวจต้องมีเงื่อนไขอะไรบ้าง</summary><p style="margin:8px 0 0;">ชื่อที่เปิดอยู่ใน SAN, CA ผู้ลงนามอยู่ในรายการที่ลูกข่ายเชื่อถือ และยังไม่หมดอายุ</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมใช้ Let's Encrypt กับ www.vecskill.ovec ไม่ได้</summary><p style="margin:8px 0 0;">ชื่อ .ovec ไม่มีในอินเทอร์เน็ต Let's Encrypt จึงยืนยันความเป็นเจ้าของไม่ได้ ต้องใช้ CA ภายใน</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมต้องรัน nginx -t ก่อน reload หรือ restart</summary><p style="margin:8px 0 0;">ไฟล์ผิดเพียงไฟล์เดียว ถ้า restart จะทำให้ทุกเว็บในเครื่องหยุดพร้อมกัน</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมผูกพอร์ต 81 ของ NPM กับ 127.0.0.1</summary><p style="margin:8px 0 0;">ผู้เปิดคนแรกตั้งบัญชีผู้ดูแลได้ และพอร์ตที่ Docker เปิดข้ามกฎของ UFW จึงต้องจำกัดที่ตัวพอร์ตเอง</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 8: เว็บของบริษัทพร้อม HTTPS</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานรายบุคคล ส่งก่อนเรียนสัปดาห์ที่ 10:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>สี่เว็บ</strong> (www, sales, app, status) บน server01 ใช้ HTTPS ทุกเว็บ และ http เปลี่ยนไป https ส่งไฟล์ตั้งค่าและผล <code class="inline-code">nginx -t</code></li>
                    <li><strong>หลักฐานจาก client01</strong> ด้วย <code class="inline-code">curl -I</code> ทุกเว็บ<strong>โดยไม่ใช้ <code class="inline-code">-k</code></strong> และชื่อที่ไม่รู้จักต้องได้ 404</li>
                    <li><strong>รายงานเหตุเสีย</strong> 2 แบบจากขั้นตอนที่ 6: อาการ, บรรทัดใน Log ที่ชี้สาเหตุ และวิธีแก้</li>
                    <li><strong>เลือกเครื่องมือ</strong> ไม่เกิน 8 บรรทัด: ร้านค้าเล็กที่มีโดเมนจริงหนึ่งชื่อและไม่มีผู้ดูแลประจำ ควรใช้ Nginx, Apache, Caddy หรือ NPM เพราะเหตุใด</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 10 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• เว็บทั้งสี่ทำงานด้วย HTTPS และแยกตามชื่อถูกต้อง (4 คะแนน)</li>
                    <li>• หลักฐานจาก client01 ครบและผ่านการตรวจใบรับรอง (2 คะแนน)</li>
                    <li>• รายงานเหตุเสียอ้าง Log ถูกต้อง (2 คะแนน)</li>
                    <li>• เลือกเครื่องมือมีเหตุผลรองรับ (2 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="assets/js/practice-kit.js?v=<?php echo filemtime(__DIR__ . "/assets/js/practice-kit.js"); ?>"></script>
    <script src="assets/js/flow-player.js?v=<?php echo filemtime(__DIR__ . "/assets/js/flow-player.js"); ?>"></script>
    <script src="assets/js/tls-animation.js?v=<?php echo filemtime(__DIR__ . "/assets/js/tls-animation.js"); ?>"></script>
    <script src="assets/js/webserver-practice.js?v=<?php echo filemtime(__DIR__ . "/assets/js/webserver-practice.js"); ?>"></script>
</body>

</html>
