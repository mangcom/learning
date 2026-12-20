<?php
$base_dir = "../";
$active_nav = "server";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 4: การตั้งค่าพื้นฐาน แพ็กเกจ และบริการ</title>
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
            <h2>หน่วยที่ 4: การตั้งค่าพื้นฐาน แพ็กเกจ และบริการ</h2>
            <p>สัปดาห์ที่ 4 | เวลาเรียน 5 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>เครือข่ายไล่จากใกล้ไปไกล</strong> มี IP ไหม ถึง Gateway ไหม ออกนอกวงได้ไหม แปลงชื่อได้ไหม</p>
                    <p><strong>start คือตอนนี้ enable คือครั้งหน้า</strong> บริการที่ใช้จริงต้องมีทั้งสองอย่าง</p>
                    <p><strong>อ่าน Log ก่อนแก้</strong> สาเหตุมักเขียนไว้แล้วในบรรทัดแรกที่ผิด</p>
                </div>
            </section>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายหน้าที่ของ IP, Subnet, Gateway และ DNS ได้<br>2. แยก Private IP กับ Public IP และอธิบายหน้าที่ของ NAT ได้<br>3. อธิบายโครงสร้างไฟล์ Netplan และเหตุผลที่ใช้ netplan try ได้<br>4. อธิบาย Repository, Dependency และความต่างของ remove กับ purge ได้<br>5. แยกความหมายของ active กับ enabled ได้<br>6. แปลความหมายรหัสข้อผิดพลาดของ systemd ที่พบบ่อยได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. ตั้ง IP คงที่ ชื่อเต็ม และเวลาของเครื่องแม่ข่ายได้<br>2. ติดตั้ง ตรวจ และลบแพ็กเกจด้วย apt ได้<br>3. เขียนไฟล์ Unit ให้บริการเริ่มเองและเริ่มใหม่เมื่อล้มได้<br>4. หาสาเหตุที่บริการไม่ทำงานด้วย systemctl, journalctl และ ss ได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. สำรองไฟล์และเตรียมทางย้อนกลับก่อนแก้<br>2. ติดตั้งเฉพาะที่จำเป็นจากแหล่งที่เชื่อถือได้</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 4</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-4-1">เรื่องที่ 4.1: IP, Subnet, Gateway และ DNS</a></li>
                    <li><a href="#topic-4-2">เรื่องที่ 4.2: Netplan และไฟล์ YAML</a></li>
                    <li><a href="#topic-4-3">เรื่องที่ 4.3: ชื่อเครื่องและเวลา</a></li>
                    <li><a href="#topic-4-4">เรื่องที่ 4.4: แพ็กเกจ Repository และ Dependency</a></li>
                    <li><a href="#topic-4-5">เรื่องที่ 4.5: บริการและ systemd</a></li>
                    <li><a href="#topic-4-6">เรื่องที่ 4.6: อ่าน Log ด้วย journalctl</a></li>
                    <li><a href="#topic-4-7">เรื่องที่ 4.7: Private IP กับ Public IP</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: เตรียม server01 ให้พร้อมเปิดบริการ (8 ขั้นตอน)</a></li>
                    <li><a href="#review">คำถามทบทวน</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>หน่วยนี้มี<strong>แบบฝึก 4 ชุด</strong>ในหน้าเว็บ: อยู่วงเดียวกันหรือไม่, เครือข่ายขาดค่าใด, จำลองคำสั่ง systemctl และแยก Private กับ Public IP <strong>ทายก่อน</strong>แล้วค่อยกดดูคำตอบ</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <h4 class="topic-title" id="topic-4-1">เรื่องที่ 4.1: IP, Subnet, Gateway และ DNS</h4>
                <p>เครื่องแม่ข่ายต้องมี <strong>IP คงที่</strong> เพราะเครื่องลูกข่ายต้องรู้ว่าจะติดต่อที่ใด ค่าที่ต้องตั้งมีสี่อย่าง ขาดอย่างใดอาการจะต่างกัน:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="18%">ค่า</th><th width="24%">ตัวอย่าง</th><th>ถ้าขาดหรือผิด</th></tr>
                    <tr><td>หมายเลข IP</td><td><code class="inline-code">172.16.3.10</code></td><td>ติดต่อใครไม่ได้เลย</td></tr>
                    <tr><td>Subnet</td><td><code class="inline-code">/24</code></td><td>เข้าใจผิดว่าใครอยู่ในวงเดียวกัน</td></tr>
                    <tr><td>Gateway</td><td><code class="inline-code">172.16.3.1</code></td><td>คุยในวงได้ แต่ออกนอกวงไม่ได้</td></tr>
                    <tr><td>DNS</td><td><code class="inline-code">172.16.3.1</code></td><td>ใช้ตัวเลขได้ แต่ใช้ชื่อไม่ได้</td></tr>
                </table>
                <p>ตัวเลขหลัง <code class="inline-code">/</code> บอกว่ากี่บิตแรกเป็น<strong>เลขวง</strong> <code class="inline-code">/24</code> คือสามชุดแรก ใช้กับเครื่องได้ 254 หมายเลข เครื่องในวงเดียวกันคุยกันตรง ๆ ต่างวงต้องผ่าน Gateway:</p>
                <div id="subnet-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit4-network.svg" alt="server01 มีการ์ด ens32 หมายเลข 172.16.3.10 ต่อวง NAT ซึ่งมี Gateway ออกอินเทอร์เน็ตและมี Windows อยู่ด้วย และ ens33 หมายเลข 192.168.10.10 ต่อวง LAB" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 4.1:</strong> Gateway มีที่การ์ด NAT ใบเดียว
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>ใส่ Gateway ที่การ์ดเดียว ถ้าใส่ทั้งสองใบ เครื่องอาจส่งข้อมูลออกผิดทางไปยังวง LAB ซึ่งไม่มีอินเทอร์เน็ต เมื่อต่อไม่ได้ให้ไล่จากใกล้ไปไกล: มี IP ไหม ถึง Gateway ไหม ออกนอกวงได้ไหม แปลงชื่อได้ไหม</p>
                <div id="netcheck-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <p>IP ทั้งหมดในหน่วยนี้เป็นแบบ <strong>Private</strong> ซึ่งคนนอกเข้ามาตรง ๆ ไม่ได้ เรื่องนี้สำคัญกับทุกบริการที่จะเปิดในหน่วยต่อไป อ่านใน <a href="#topic-4-7">เรื่องที่ 4.7</a></p>
                <h4 class="topic-title" id="topic-4-2">เรื่องที่ 4.2: Netplan และไฟล์ YAML</h4>
                <p>Ubuntu Server ตั้งเครือข่ายด้วยไฟล์ใน <code class="inline-code">/etc/netplan/</code> โปรแกรม Netplan แปลงไฟล์นี้ให้ <strong>systemd-networkd</strong> ไปตั้งค่าจริง ไฟล์เขียนด้วย YAML ซึ่งใช้<strong>การย่อหน้าด้วยเว้นวรรค</strong>บอกว่าอะไรอยู่ใต้อะไร ใช้ Tab ไม่ได้ และย่อหน้าไม่เท่ากันถือว่าผิด</p>
                <p>ตั้งเครือข่ายจากระยะไกลผิดหนึ่งบรรทัดอาจหลุดจากเครื่องทันที <code class="inline-code">netplan try</code> จึงใช้ค่าใหม่ชั่วคราว ถ้าไม่กดยืนยันในเวลาที่กำหนดจะย้อนกลับเอง</p>
                <h4 class="topic-title" id="topic-4-3">เรื่องที่ 4.3: ชื่อเครื่องและเวลา</h4>
                <p><strong>FQDN</strong> คือชื่อเต็มรวมโดเมน เช่น <code class="inline-code">server01.vecskill.ovec</code> หลายบริการใช้ชื่อนี้ในใบรับรองและอีเมล ไฟล์ <code class="inline-code">/etc/hosts</code> จับคู่ชื่อกับ IP ภายในเครื่อง และใช้ก่อน DNS</p>
                <p>เวลาต้องตรง เพราะใบรับรอง HTTPS, การเข้าระบบแบบใช้เวลา และการเทียบ Log ระหว่างเครื่องอาศัยเวลา Ubuntu 26.04 ใช้ <strong>Chrony</strong> ปรับเวลาให้จากเครื่องแม่ข่ายเวลาด้วยโปรโตคอล NTP โดยอัตโนมัติ</p>
                <h4 class="topic-title" id="topic-4-4">เรื่องที่ 4.4: แพ็กเกจ Repository และ Dependency</h4>
                <p><strong>แพ็กเกจ</strong>คือโปรแกรมพร้อมไฟล์ตั้งค่าและข้อมูลว่าต้องใช้แพ็กเกจใดอีก (<strong>Dependency</strong>) <strong>Repository</strong> คือคลังที่เก็บแพ็กเกจ ซึ่งมีลายเซ็นดิจิทัลให้ตรวจ:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit4-apt.svg" alt="ขั้นตอน apt update โหลดรายชื่อ ตรวจลายเซ็น หา Dependency แล้วติดตั้งด้วย dpkg" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 4.2:</strong> จากคำสั่งเดียวถึงบริการที่พร้อมใช้
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="32%">ส่วน</th><th>คืออะไร</th></tr>
                    <tr><td><code class="inline-code">main</code></td><td>Ubuntu ดูแลและออกแพตช์ความปลอดภัย</td></tr>
                    <tr><td><code class="inline-code">universe</code></td><td>ชุมชนดูแล มีโปรแกรมมากที่สุด</td></tr>
                    <tr><td><code class="inline-code">restricted</code>, <code class="inline-code">multiverse</code></td><td>ไดรเวอร์และโปรแกรมที่มีข้อจำกัดด้านสิทธิ์การใช้</td></tr>
                    <tr><td><code class="inline-code">resolute-security</code></td><td>แพตช์ความปลอดภัยของ 26.04 (ชื่อรุ่นคือ Resolute)</td></tr>
                </table>
                <p>บนเครื่องแม่ข่ายให้ใช้ Repository มาตรฐานก่อน เพราะได้แพตช์พร้อมทั้งระบบ การเพิ่มคลังจากภายนอกหรือรันสคริปต์ <code class="inline-code">curl ... | sudo bash</code> เท่ากับให้สิทธิ์ root กับเจ้าของสคริปต์นั้น</p>
                <h4 class="topic-title" id="topic-4-5">เรื่องที่ 4.5: บริการและ systemd</h4>
                <p><strong>บริการ (Service)</strong> คือโปรแกรมที่ทำงานเบื้องหลังโดยไม่ต้องมีคนเข้าระบบ <strong>systemd</strong> เป็นโปรเซสแรกของระบบ (PID 1) มีหน้าที่เริ่ม หยุด เฝ้า และเก็บ Log ของบริการ แต่ละบริการอธิบายด้วยไฟล์ <strong>Unit</strong>:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit4-states.svg" alt="start และ stop เปลี่ยนสถานะปัจจุบัน ส่วน enable และ disable กำหนดว่าจะเริ่มเองตอนเปิดเครื่องหรือไม่" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 4.3:</strong> สองเรื่องนี้แยกจากกัน
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <div id="unit-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="36%">ที่เก็บไฟล์ Unit</th><th>ใช้อย่างไร</th></tr>
                    <tr><td><code class="inline-code">/usr/lib/systemd/system/</code></td><td>มากับแพ็กเกจ <strong>ห้ามแก้</strong> เพราะการอัปเดตจะเขียนทับ</td></tr>
                    <tr><td><code class="inline-code">/etc/systemd/system/</code></td><td>ของผู้ดูแล ใช้ก่อนไฟล์ของแพ็กเกจเสมอ</td></tr>
                </table>
                <h4 class="topic-title" id="topic-4-6">เรื่องที่ 4.6: อ่าน Log ด้วย journalctl</h4>
                <p>เมื่อบริการเสีย ข้อความที่บอกสาเหตุมักอยู่ใน Log แล้ว <code class="inline-code">systemctl status</code> แสดงเพียงสิบบรรทัดท้าย ดูทั้งหมดด้วย <code class="inline-code">journalctl -u ชื่อบริการ</code> อ่าน<strong>บรรทัดแรกที่ผิด</strong> ไม่ใช่บรรทัดสุดท้าย เพราะบรรทัดท้ายมักเป็นเพียงผลที่ตามมา:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="30%">รหัส</th><th>ความหมาย</th></tr>
                    <tr><td><code class="inline-code">status=203/EXEC</code></td><td>หาโปรแกรมใน ExecStart ไม่พบหรือรันไม่ได้</td></tr>
                    <tr><td><code class="inline-code">status=200/CHDIR</code></td><td>เข้าโฟลเดอร์ WorkingDirectory ไม่ได้</td></tr>
                    <tr><td><code class="inline-code">status=217/USER</code></td><td>ไม่มีผู้ใช้ที่ระบุใน User</td></tr>
                    <tr><td><code class="inline-code">status=1/FAILURE</code></td><td>โปรแกรมเริ่มแล้วแต่จบเพราะข้อผิดพลาดของตนเอง ต้องอ่านข้อความก่อนหน้า</td></tr>
                </table>
                <h4 class="topic-title" id="topic-4-7">เรื่องที่ 4.7: Private IP กับ Public IP</h4>
                <p><strong>Public IP</strong> เหมือนเบอร์โทรของบริษัท ไม่ซ้ำกันทั้งโลกและใครก็โทรหาได้ <strong>Private IP</strong> เหมือนเบอร์ต่อภายใน ทุกบริษัทมีเบอร์ 101 ได้ แต่คนนอกกดเบอร์ต่อตรง ๆ ไม่ได้ เครื่องทุกเครื่องในวิชานี้ใช้ Private IP:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="20%">เรื่อง</th><th width="40%">Private IP</th><th>Public IP</th></tr>
                    <tr><td>ใช้ได้ที่ใด</td><td>เฉพาะในวงของตนเอง</td><td>ทั้งอินเทอร์เน็ต</td></tr>
                    <tr><td>ซ้ำกันได้ไหม</td><td>ได้ ทุกองค์กรใช้ช่วงเดียวกัน</td><td>ไม่ได้ หมายเลขเดียวมีผู้ใช้ที่เดียว</td></tr>
                    <tr><td>ได้มาอย่างไร</td><td>เลือกเอง ไม่เสียค่าใช้จ่าย</td><td>ผู้ให้บริการอินเทอร์เน็ตหรือ Cloud จัดสรรให้</td></tr>
                    <tr><td>คนนอกเข้ามาตรง ๆ</td><td>ไม่ได้</td><td>ได้ทุกพอร์ตที่เปิด และถูกสแกนตลอดเวลา</td></tr>
                    <tr><td>ตัวอย่าง</td><td>172.16.3.10 ของ server01</td><td>8.8.8.8 ของ Google</td></tr>
                </table>
                <p><strong>ช่วงที่ต้องจำ</strong> มีเพียงสามช่วงแรกที่เป็น Private:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="22%">ช่วง</th><th width="34%">ตั้งแต่ถึง</th><th>ใช้ทำอะไร</th></tr>
                    <tr><td><code class="inline-code">10.0.0.0/8</code></td><td>10.0.0.0 ถึง 10.255.255.255</td><td><strong>Private</strong> องค์กรใหญ่และ Cloud</td></tr>
                    <tr><td><code class="inline-code">172.16.0.0/12</code></td><td>172.16.0.0 ถึง <strong>172.31</strong>.255.255</td><td><strong>Private</strong> วง NAT ของแล็บนี้ และ Docker</td></tr>
                    <tr><td><code class="inline-code">192.168.0.0/16</code></td><td>192.168.0.0 ถึง 192.168.255.255</td><td><strong>Private</strong> บ้าน และวง LAB</td></tr>
                    <tr><td><code class="inline-code">127.0.0.0/8</code></td><td>127.0.0.1</td><td>เครื่องตนเองเท่านั้น (localhost)</td></tr>
                    <tr><td><code class="inline-code">169.254.0.0/16</code></td><td>169.254.x.x</td><td>ตั้งเองเมื่อหา DHCP ไม่พบ เห็นบน Windows แปลว่ามีปัญหา</td></tr>
                    <tr><td><code class="inline-code">100.64.0.0/10</code></td><td>100.64.0.0 ถึง 100.127.255.255</td><td>ผู้ให้บริการใช้ภายใน (CGNAT) ไม่ใช่ Public</td></tr>
                    <tr><td><code class="inline-code">203.0.113.0/24</code></td><td>203.0.113.x</td><td>สงวนไว้เขียนตัวอย่าง บทเรียนนี้ใช้แทน Public IP</td></tr>
                </table>
                <p><strong>จุดที่ผิดบ่อย</strong>: 172.16 ถึง 172.31 เท่านั้นที่เป็น Private ส่วน 172.32.0.1 และ 192.169.1.1 เป็น Public ที่มีเจ้าของ</p>
                <p><strong>NAT</strong> คือการเปลี่ยน IP ต้นทางเมื่อข้อมูลออกนอกวง หลายร้อยเครื่องจึงใช้ Public IP เดียวกันได้ server01 ของเราผ่าน NAT อย่างน้อยสองครั้งก่อนถึงอินเทอร์เน็ต (IP ของ Windows และ Router ในรูปเป็นตัวอย่าง):</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit4-nat.svg" alt="server01 หมายเลข 172.16.3.10 ส่งออกผ่าน Windows ที่ VMware แปลงเป็น 10.0.5.20 แล้ว Router แปลงเป็น Public IP 203.0.113.25 เว็บปลายทางเห็นเพียง 203.0.113.25 ส่วนการขอเข้ามาเองจากภายนอก Router ไม่รู้ว่าจะส่งให้เครื่องใด" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 4.4:</strong> ออกได้ แต่คนนอกเริ่มเข้ามาเองไม่ได้
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p><strong>ให้คนนอกเข้ามาได้อย่างไร</strong> เมื่อเครื่องมีแต่ Private IP:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="24%">วิธี</th><th width="44%">ทำงานอย่างไร</th><th>เหมาะกับ</th></tr>
                    <tr><td>Port Forwarding</td><td>ตั้งที่ Router: พอร์ต 443 ของ Public IP ส่งให้ 192.168.10.10</td><td>เปิดเว็บจากในองค์กร ต้องคุม Router ได้</td></tr>
                    <tr><td>Reverse Proxy หรือ Jump Server</td><td>เครื่องเดียวมีทั้งสองวง รับจากข้างนอกแล้วส่งต่อ</td><td>องค์กรทั่วไป (หน่วยที่ 5 และ 8)</td></tr>
                    <tr><td>VPN</td><td>ผู้ใช้ได้ Private IP ในวงของเรา เหมือนมานั่งในองค์กร</td><td>พนักงานทำงานจากบ้าน</td></tr>
                    <tr><td>เช่าเครื่องบน Cloud</td><td>ได้ Public IP มาพร้อมเครื่อง</td><td>เปิดเว็บให้ลูกค้า</td></tr>
                </table>
                <p>ถ้า IP ที่ Router ได้รับเป็น 100.64.x.x ถึง 100.127.x.x หรือไม่ตรงกับที่เว็บภายนอกเห็น มักแปลว่าผู้ให้บริการใช้ <strong>CGNAT</strong> Port Forwarding ที่ Router ของเราอย่างเดียวจะใช้ไม่ได้ ต้องขอ Public IP หรือใช้วิธีอื่น</p>
                <p><strong>บริการใดควรอยู่ฝั่งใด</strong> ใช้ตารางนี้ทบทวนได้ทุกหน่วยต่อจากนี้:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="24%">บริการ</th><th width="32%">บน Public IP</th><th>แทนที่ด้วยหรือข้อควรทำ</th></tr>
                    <tr><td>เว็บ 80, 443</td><td>เปิดได้</td><td>ผ่าน Reverse Proxy และ HTTPS (หน่วยที่ 8)</td></tr>
                    <tr><td>DNS 53</td><td>เฉพาะ DNS ที่ประกาศโดเมนของตนเอง</td><td>ตัวที่หาชื่อให้คนในองค์กรต้องอยู่ฝั่ง Private (หน่วยที่ 7)</td></tr>
                    <tr><td>SSH 22</td><td>เฉพาะ Jump Server และใช้กุญแจเท่านั้น</td><td>เครื่องอื่นรับจาก Jump Server (หน่วยที่ 5)</td></tr>
                    <tr><td>DHCP 67</td><td>ไม่เปิด</td><td>ใช้ได้เฉพาะในวงอยู่แล้ว (หน่วยที่ 6)</td></tr>
                    <tr><td>ฐานข้อมูล 3306, 5432</td><td><strong>ห้าม</strong></td><td>127.0.0.1 หรือ Private IP (หน่วยที่ 9)</td></tr>
                    <tr><td>SMB 445, NFS 2049</td><td><strong>ห้าม</strong></td><td>คนนอกใช้ VPN (หน่วยที่ 10)</td></tr>
                    <tr><td>Squid 3128, RADIUS 1812</td><td><strong>ห้าม</strong></td><td>เฉพาะวงในองค์กร (หน่วยที่ 11)</td></tr>
                    <tr><td>MQTT 1883</td><td><strong>ห้าม</strong></td><td>ผ่านอินเทอร์เน็ตใช้ 8883 ที่มี TLS (หน่วยที่ 12)</td></tr>
                    <tr><td>หน้าดูแลระบบและเฝ้าดู</td><td><strong>ห้าม</strong></td><td>เข้าผ่าน SSH Tunnel หรือ VPN (หน่วยที่ 5 และ 13)</td></tr>
                </table>
                <p><strong>Private ไม่ได้แปลว่าปลอดภัย</strong> NAT กันเพียงการเริ่มติดต่อจากภายนอก เครื่องในวงเดียวกันที่ติดมัลแวร์ยังโจมตีเราได้ ทุกเครื่องจึงต้องมี Firewall ของตนเอง และถ้าใช้ <strong>IPv6</strong> เครื่องมักได้ Public IP ตรง ๆ โดยไม่มี NAT กั้น (ขึ้นต้นด้วย 2 หรือ 3) ส่วน <code class="inline-code">fe80::</code> ใช้ได้เฉพาะในสายเดียวกัน และ <code class="inline-code">fd..</code> เทียบเท่า Private</p>
                <p><strong>ดูด้วยตนเอง</strong> เทียบ IP ที่เครื่องมีกับ IP ที่อินเทอร์เน็ตเห็น:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ip -br -4 address
ip route get 1.1.1.1
curl -4 https://ifconfig.me; echo</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="36%">คำสั่ง</th><th>บอกอะไร</th></tr>
                    <tr><td><code class="inline-code">ip -br -4 address</code></td><td>Private IP ของทุกการ์ด <code class="inline-code">-br</code> แสดงแบบย่อ <code class="inline-code">-4</code> เฉพาะ IPv4</td></tr>
                    <tr><td><code class="inline-code">ip route get 1.1.1.1</code></td><td>ถ้าจะไปที่นี่จะออกการ์ดใด: <code class="inline-code">via</code> คือ Gateway และ <code class="inline-code">src</code> คือ IP ต้นทางที่ใช้</td></tr>
                    <tr><td><code class="inline-code">curl -4 https://ifconfig.me</code></td><td>เว็บภายนอกตอบว่าเห็นเราเป็น IP ใด คือ <strong>Public IP</strong> ของวิทยาลัยหรือบ้าน ไม่ตรงกับสองคำสั่งแรก</td></tr>
                </table>
                <p>เปิด <code class="inline-code">https://ifconfig.me</code> บน Windows และเครื่องของเพื่อนในห้องด้วย มักได้หมายเลขเดียวกันทุกเครื่อง เพราะออกทาง Router ตัวเดียวกัน <strong>อย่าเผยแพร่ Public IP ในรายงานหรือภาพหน้าจอ</strong> ให้ปิดสองชุดท้าย</p>
                <div id="ipclass-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน: เตรียม server01 ให้พร้อมเปิดบริการ</h3>
                <p>ใช้ <strong>server01</strong> จากหน่วยที่ 3 จบหน่วยนี้เครื่องจะมี IP คงที่ ชื่อเต็ม เวลาตรง และมีบริการของตนเองหนึ่งตัว ทุกหน่วยต่อจากนี้ใช้ค่าชุดนี้ ผลลัพธ์ในบทเรียนมาจาก Ubuntu Server 26.04.1</p>
                <p>📦 ชุดไฟล์แล็บ: <a href="assets/lab/unit4-lab.tar.gz" download>unit4-lab.tar.gz</a> (2 KB) มีหน้าเว็บตัวอย่าง ไฟล์ Unit และสคริปต์สร้างปัญหา</p>
                <p class="read-more">📖 อ้างอิงแล็บ: <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=initial_conf&amp;f=3" target="_blank" rel="noopener">Network Settings</a>, <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=initial_conf&amp;f=4" target="_blank" rel="noopener">Service Settings</a>, <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=initial_conf&amp;f=5" target="_blank" rel="noopener">Update System</a> และ <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=cockpit&amp;f=1" target="_blank" rel="noopener">Cockpit</a> จาก server-world.info (ภาษาอังกฤษ)</p>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>จดค่าเครือข่ายปัจจุบัน (20 นาที)</strong>
                        <p>เปิดเครื่อง ทำ Snapshot ชื่อ <code class="inline-code">04-before-unit4</code> แล้วดูค่าที่ได้จาก DHCP:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ip -br address
ip route
resolvectl status
sudo cat /etc/netplan/*.yaml</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้ (บางส่วน)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ens32            UP             172.16.3.145/24 metric 100 fe80::20c:29ff:fe9c:a3c5/64
ens33            UP             fe80::20c:29ff:fe9c:a3cf/64

default via 172.16.3.1 dev ens32 proto dhcp src 172.16.3.145 metric 100

Link 2 (ens32)
       DNS Servers: 172.16.3.1</pre>
</div>
                        <p>เติมตารางนี้ด้วย<strong>ค่าของเครื่องตนเอง</strong> ซึ่งอาจไม่ตรงกับตัวอย่าง:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="28%">รายการ</th><th width="26%">ตัวอย่าง</th><th>ดูจาก</th></tr>
                    <tr><td>ชื่อการ์ด NAT / การ์ด LAB</td><td><code class="inline-code">ens32</code> / <code class="inline-code">ens33</code></td><td><code class="inline-code">ip -br address</code> ใบที่มี IP คือ NAT</td></tr>
                    <tr><td>เลขวง</td><td><code class="inline-code">172.16.3.0/24</code></td><td>บรรทัด <code class="inline-code">scope link</code> ใน <code class="inline-code">ip route</code></td></tr>
                    <tr><td>Gateway</td><td><code class="inline-code">172.16.3.1</code></td><td>หลังคำว่า <code class="inline-code">default via</code></td></tr>
                    <tr><td>DNS</td><td><code class="inline-code">172.16.3.1</code></td><td><code class="inline-code">resolvectl status</code></td></tr>
                    <tr><td>IP คงที่ที่จะใช้</td><td><code class="inline-code">172.16.3.10</code></td><td>เลขวงเดิม ลงท้ายด้วย 10</td></tr>
                </table>
                        <p>DHCP ของ VMware NAT แจกตั้งแต่ <code class="inline-code">.128</code> ถึง <code class="inline-code">.254</code> เป็นค่าตั้งต้น เลือก <code class="inline-code">.10</code> จึงไม่ชนกับเครื่องอื่น ตรวจช่วงจริงได้ที่ <strong>Edit &gt; Virtual Network Editor &gt; VMnet8 &gt; DHCP Settings</strong></p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ใช้ Bridged หรือเครื่องจริงในห้องเรียน</strong>: ห้ามเลือก IP เอง ให้ขอหมายเลขจากผู้สอน เพราะถ้าซ้ำกับเครื่องอื่นจะหลุดสลับกันทั้งสองเครื่อง</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>ตั้ง IP คงที่ด้วย Netplan (45 นาที)</strong>
                        <p><strong>ทำขั้นตอนนี้ในหน้าจอของ VMware ไม่ใช่ SSH</strong> เพราะเมื่อ IP เปลี่ยน หน้าต่าง SSH เดิมจะค้างและกดยืนยันไม่ได้ สำรองไฟล์เดิมก่อนแก้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01 (หน้าจอ VMware)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ls /etc/netplan
sudo cp /etc/netplan/00-installer-config.yaml /root/netplan-dhcp.bak
sudo nano /etc/netplan/00-installer-config.yaml</pre>
</div>
                        <p>ลบของเดิมทั้งหมด แล้วพิมพ์ใหม่ ย่อหน้าระดับละ 2 เว้นวรรค เปลี่ยนชื่อการ์ดและหมายเลขเป็นของตนเอง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/netplan/00-installer-config.yaml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>network:
  version: 2
  ethernets:
    ens32:
      dhcp4: false
      addresses:
        - 172.16.3.10/24
      routes:
        - to: default
          via: 172.16.3.1
      nameservers:
        addresses: [172.16.3.1]
    ens33:
      optional: true
      addresses:
        - 192.168.10.10/24</pre>
</div>
                        <p><code class="inline-code">optional: true</code> บอกว่าไม่ต้องรอการ์ดนี้ตอนเปิดเครื่อง และการ์ด LAB ไม่มี <code class="inline-code">routes</code> เพราะ Gateway มีได้ทางเดียว ทดลองใช้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01 (หน้าจอ VMware)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo netplan try</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Do you want to keep these settings?

Press ENTER before the timeout to accept the new configuration

Changes will revert in 118 seconds</pre>
</div>
                        <p><strong>อย่าเพิ่งกด Enter</strong> เปิด PowerShell แล้วลองเข้าด้วย IP ใหม่ ถ้าเข้าได้จึงกลับมากด Enter ครั้งแรก SSH จะถามยืนยันกุญแจอีกครั้งเพราะเป็น IP ใหม่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh sysadmin@172.16.3.10</pre>
</div>
                        <p>ตรวจทั้งสี่ค่า ไล่จากใกล้ไปไกล:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ip -br address
ip route
ping -c 2 172.16.3.1
ping -c 2 8.8.8.8
resolvectl query archive.ubuntu.com</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้ (บางส่วน)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ens32            UP             172.16.3.10/24 fe80::20c:29ff:fe9c:a3c5/64
ens33            UP             192.168.10.10/24 fe80::20c:29ff:fe9c:a3cf/64
default via 172.16.3.1 dev ens32 proto static
archive.ubuntu.com: 91.189.92.23                            -- link: ens32</pre>
</div>
                        <p><strong>ฝึกอ่านข้อความผิด:</strong> ทำให้ไฟล์ผิดทีละแบบ สั่ง <code class="inline-code">sudo netplan try</code> แล้วแก้กลับ Netplan ตรวจไฟล์ก่อน จึงยังไม่เปลี่ยนเครือข่าย:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="34%">ทำให้ผิด</th><th>ข้อความ</th></tr>
                    <tr><td>ใช้ Tab แทนเว้นวรรค</td><td><code class="inline-code">Invalid YAML: tabs are not allowed for indent</code></td></tr>
                    <tr><td>ย่อหน้าไม่เท่ากัน</td><td><code class="inline-code">Invalid YAML: inconsistent indentation</code></td></tr>
                    <tr><td>ลืม <code class="inline-code">/24</code></td><td><code class="inline-code">address '192.168.10.10' is missing /prefixlength</code></td></tr>
                    <tr><td>พิมพ์ <code class="inline-code">nameserver</code> ขาด s</td><td><code class="inline-code">unknown key 'nameserver'</code></td></tr>
                </table>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ปล่อยให้หมดเวลาแล้ว IP กลับเป็นเดิม แต่เปิดเครื่องใหม่กลายเป็นค่าใหม่</strong>: <code class="inline-code">netplan try</code> ย้อนเฉพาะค่าที่กำลังใช้ ไฟล์ที่เราแก้ยังอยู่ ถ้าไม่ต้องการให้คืนด้วย <code class="inline-code">sudo cp /root/netplan-dhcp.bak /etc/netplan/00-installer-config.yaml</code></li>
                                <li><strong><code class="inline-code">Permissions ... are too open</code></strong>: <code class="inline-code">sudo chmod 600 /etc/netplan/*.yaml</code> เพราะไฟล์นี้อาจมีรหัส Wi-Fi</li>
                                <li><strong>หมดเวลาแล้วไม่ย้อนกลับ</strong>: เกิดได้ถ้าสั่ง <code class="inline-code">netplan generate</code> หรือ <code class="inline-code">apply</code> กับไฟล์ใหม่ไปก่อน ให้สั่ง <code class="inline-code">try</code> เป็นคำสั่งแรก</li>
                                <li><strong>เข้า SSH ไม่ได้เลย</strong>: เข้าทางหน้าจอ VMware คืนไฟล์สำรอง แล้ว <code class="inline-code">sudo netplan apply</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>ชื่อเต็มและเวลา (20 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo hostnamectl set-hostname server01
sudo nano /etc/hosts</pre>
</div>
                        <p>เปลี่ยนบรรทัด <code class="inline-code">127.0.1.1 server01</code> เป็นบรรทัดล่าง <strong>ไม่แตะบรรทัด <code class="inline-code">127.0.0.1 localhost</code></strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/hosts</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>127.0.0.1 localhost
192.168.10.10 server01.vecskill.ovec server01</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>hostname
hostname -f
getent hosts server01
timedatectl
chronyc sources</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้ (บางส่วน)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>server01
server01.vecskill.ovec
192.168.10.10   server01.vecskill.ovec server01
                Time zone: Asia/Bangkok (+07, +0700)
System clock synchronized: yes
              NTP service: active
^* ntp-nts-3.ps5.canonical.&gt;     2   6   177     7  +8862us[  +11ms] +/-  109ms</pre>
</div>
                        <p>เครื่องหมาย <code class="inline-code">^*</code> คือแหล่งเวลาที่กำลังใช้ ส่วน <code class="inline-code">^?</code> คือยังติดต่อไม่สำเร็จ</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">synchronized: no</code></strong>: เพิ่งเปิดเครื่อง รอหนึ่งถึงสองนาที ถ้ายังไม่ได้ เครือข่ายอาจปิดการเชื่อมต่อ NTP ออกไปภายนอก</li>
                                <li><strong><code class="inline-code">hostname -f</code> ได้เพียง server01</strong>: ใน <code class="inline-code">/etc/hosts</code> ต้องเขียนชื่อเต็มก่อนชื่อสั้น</li>
                            </ul>
                        </div>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=ntp&amp;f=2" target="_blank" rel="noopener">ตั้ง server01 เป็นแม่ข่ายเวลาให้ทั้งวงด้วย Chrony</a> (ภาษาอังกฤษ)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>จัดการแพ็กเกจด้วย apt (40 นาที)</strong>
                        <p>ดูก่อนว่าเครื่องโหลดโปรแกรมจากที่ใด และอัปเดตให้เรียบร้อย:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cat /etc/apt/sources.list.d/ubuntu.sources
sudo apt update
apt list --upgradable
sudo apt upgrade</pre>
</div>
                        <p>ใช้ nginx เป็นตัวทดลอง <strong>ดูก่อนติดตั้ง</strong>ว่าได้รุ่นใด จากคลังใด และต้องใช้อะไรเพิ่ม:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>apt policy nginx
apt show nginx
apt install -s nginx</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้ (บางส่วน)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>nginx:
  Installed: (none)
  Candidate: 1.28.3-2ubuntu1.16
  Version table:
     1.28.3-2ubuntu1.16 500
        500 http://security.ubuntu.com/ubuntu resolute-security/main amd64 Packages</pre>
</div>
                        <p><code class="inline-code">-s</code> คือจำลอง ยังไม่ติดตั้งจริงและไม่ต้องใช้ <code class="inline-code">sudo</code> ต่อไปติดตั้งจริงแล้วสำรวจสิ่งที่เพิ่มเข้ามา:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo apt install nginx
systemctl is-active nginx
curl -I localhost
dpkg -L nginx-common | grep etc
dpkg -S /usr/sbin/nginx</pre>
</div>
                        <p>บน Ubuntu บริการส่วนใหญ่<strong>เริ่มทำงานและเปิดพอร์ตทันทีหลังติดตั้ง</strong> จึงควรติดตั้งเฉพาะที่ใช้ ทดลองความต่างของ remove กับ purge:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo apt remove nginx
ls -d /etc/nginx
sudo apt purge nginx nginx-common
ls -d /etc/nginx
apt autoremove -s</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="36%">คำสั่ง</th><th>ใช้เมื่อ</th></tr>
                    <tr><td><code class="inline-code">apt remove</code></td><td>ลบโปรแกรม เก็บไฟล์ตั้งค่าไว้ใช้ภายหลัง</td></tr>
                    <tr><td><code class="inline-code">apt purge</code></td><td>ลบไฟล์ตั้งค่าด้วย ต้องระบุแพ็กเกจที่เป็นเจ้าของไฟล์ ที่นี่คือ <code class="inline-code">nginx-common</code></td></tr>
                    <tr><td><code class="inline-code">apt autoremove</code></td><td>ลบ Dependency และ Kernel เก่าที่ไม่ใช้แล้ว ดูรายการด้วย <code class="inline-code">-s</code> ก่อนเสมอ</td></tr>
                    <tr><td><code class="inline-code">apt-mark hold ชื่อ</code></td><td>ตรึงรุ่น ไม่ให้อัปเดต ยกเลิกด้วย <code class="inline-code">unhold</code></td></tr>
                    <tr><td><code class="inline-code">apt history-list</code></td><td>ประวัติการติดตั้งและลบ</td></tr>
                    <tr><td><code class="inline-code">sudo apt history-undo เลข</code></td><td>ย้อนรายการนั้น อ่านสรุปก่อนตอบ y</td></tr>
                </table>
                        <p>Ubuntu ติดตั้งแพตช์ความปลอดภัยเองทุกวันด้วย <code class="inline-code">unattended-upgrades</code> ตรวจด้วย <code class="inline-code">systemctl is-enabled unattended-upgrades</code> และดูว่าจะทำอะไรด้วย <code class="inline-code">sudo unattended-upgrade --dry-run -v</code></p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">Unable to locate package</code></strong>: พิมพ์ชื่อผิด หรือยังไม่ได้ <code class="inline-code">apt update</code> ค้นด้วย <code class="inline-code">apt search คำ</code></li>
                                <li><strong><code class="inline-code">Could not get lock</code> หรือ <code class="inline-code">Waiting for cache lock</code></strong>: มี apt อื่นทำงานอยู่ มักเป็นการอัปเดตอัตโนมัติ รอให้จบ <strong>อย่าลบไฟล์ lock</strong></li>
                                <li><strong><code class="inline-code">Temporary failure resolving</code></strong>: DNS ผิด กลับไปตรวจขั้นตอนที่ 2</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>ควบคุมบริการด้วย systemctl (25 นาที)</strong>
                        <p>ใช้ <code class="inline-code">cron</code> เป็นตัวทดลอง ไม่ใช้ <code class="inline-code">ssh</code> เพราะถ้าหยุดผิดจังหวะจะเข้าเครื่องไม่ได้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>systemctl status cron</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="36%">บรรทัด</th><th>บอกอะไร</th></tr>
                    <tr><td><code class="inline-code">Loaded: ... enabled</code></td><td>ไฟล์ Unit อยู่ที่ใด และเริ่มเองตอนเปิดเครื่องหรือไม่</td></tr>
                    <tr><td><code class="inline-code">Active: active (running) since</code></td><td>ทำงานอยู่ตั้งแต่เมื่อใด ถ้าเวลาสั้นผิดปกติแปลว่าเพิ่งเริ่มใหม่</td></tr>
                    <tr><td><code class="inline-code">Main PID</code></td><td>หมายเลขโปรเซสหลัก</td></tr>
                    <tr><td>บรรทัดล่างสุด</td><td>Log ล่าสุด</td></tr>
                </table>
                        <p>ทำตามแล้วจดผลของสองคำสั่งตรวจทุกครั้ง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo systemctl stop cron
systemctl is-active cron; systemctl is-enabled cron
sudo systemctl disable cron
sudo systemctl start cron
systemctl is-active cron; systemctl is-enabled cron
sudo systemctl mask cron
sudo systemctl restart cron
sudo systemctl unmask cron
sudo systemctl enable --now cron
systemctl is-active cron; systemctl is-enabled cron</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้ (ตัดข้อความสร้างลิงก์ออก)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>inactive
enabled
active
disabled
Failed to restart cron.service: Unit cron.service is masked.
active
enabled</pre>
</div>
                        <p>ดูภาพรวมทั้งเครื่อง แล้วเลือกสองบริการมาอธิบายว่าทำหน้าที่อะไร:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>systemctl list-units --type=service --state=running
systemctl --failed
systemd-analyze blame | head</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ตั้งค่าแล้วเปิดเครื่องใหม่ บริการหาย</strong>: ใช้ <code class="inline-code">start</code> แต่ลืม <code class="inline-code">enable</code> ใช้ <code class="inline-code">enable --now</code> ให้ติดเป็นนิสัย</li>
                                <li><strong><code class="inline-code">restart</code> หรือ <code class="inline-code">reload</code></strong>: reload อ่านค่าใหม่โดยไม่ตัดผู้ใช้ที่เชื่อมต่ออยู่ แต่บางบริการไม่รองรับ</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>เขียนบริการของตนเอง (35 นาที)</strong>
                        <p>บริษัทต้องการหน้าสถานะที่พอร์ต 8080 ซึ่งทำงานเองเมื่อเปิดเครื่อง และเริ่มใหม่เองเมื่อล้ม ส่งชุดไฟล์เข้าเครื่องแล้วเตรียมบัญชีบริการและโฟลเดอร์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>scp .\unit4-lab.tar.gz sysadmin@172.16.3.10:</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>tar -xzf unit4-lab.tar.gz
sudo useradd --system --no-create-home --shell /usr/sbin/nologin webstatus
sudo mkdir -p /srv/status
sudo cp unit4-lab/index.html /srv/status/
sudo nano /etc/systemd/system/company-status.service</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/systemd/system/company-status.service</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>[Unit]
Description=Company status page
Wants=network-online.target
After=network-online.target

[Service]
User=webstatus
WorkingDirectory=/srv/status
ExecStart=/usr/bin/python3 -m http.server 8080
Restart=on-failure
RestartSec=3
NoNewPrivileges=true
ProtectSystem=strict
ProtectHome=true
PrivateTmp=true

[Install]
WantedBy=multi-user.target</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="34%">บรรทัด</th><th>ความหมาย</th></tr>
                    <tr><td><code class="inline-code">User</code></td><td>ทำงานในบัญชีที่ไม่มีสิทธิ์อื่น ถ้าถูกเจาะจะไม่ได้ root</td></tr>
                    <tr><td><code class="inline-code">ExecStart</code></td><td>คำสั่งที่รัน ใช้เส้นทางเต็ม</td></tr>
                    <tr><td><code class="inline-code">Restart=on-failure</code></td><td>ล้มแล้วเริ่มใหม่หลังรอ <code class="inline-code">RestartSec</code> วินาที</td></tr>
                    <tr><td><code class="inline-code">ProtectSystem</code>, <code class="inline-code">ProtectHome</code></td><td>แก้ไฟล์ระบบไม่ได้ และมองไม่เห็นบ้านของผู้ใช้</td></tr>
                    <tr><td><code class="inline-code">WantedBy</code></td><td>ใช้ตอน enable: เริ่มเมื่อเครื่องเข้าสู่การทำงานปกติ</td></tr>
                </table>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo systemctl daemon-reload
sudo systemctl enable --now company-status
systemctl status company-status
sudo ss -lntp | grep 8080</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้ (บางส่วน)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>● company-status.service - Company status page
     Loaded: loaded (/etc/systemd/system/company-status.service; enabled; preset: enabled)
     Active: active (running) since Sat 2026-12-19 17:39:08 +07; 2s ago
LISTEN 0      5            0.0.0.0:8080      0.0.0.0:*    users:(("python3",pid=6139,fd=3))</pre>
</div>
                        <p>เปิด <code class="inline-code">http://172.16.3.10:8080</code> จาก Windows ต้องเห็นหน้าสถานะ จากนั้นทดสอบว่าระบบเริ่มใหม่เองจริง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo systemctl kill -s KILL company-status
systemctl is-active company-status
sleep 4
systemctl is-active company-status
journalctl -u company-status -n 6 --no-pager</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้ (บางส่วน)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>activating
active
company-status.service: Main process exited, code=killed, status=9/KILL
company-status.service: Failed with result 'signal'.
company-status.service: Scheduled restart job, restart counter is at 1.
Started company-status.service - Company status page.</pre>
</div>
                        <p>เปิดเครื่องใหม่หนึ่งครั้ง แล้วเปิดหน้าเว็บโดย<strong>ไม่ต้องเข้าระบบ</strong> โปรแกรม <code class="inline-code">http.server</code> ของ Python เหมาะกับการฝึกเท่านั้น หน่วยที่ 8 จะใช้ Nginx แทน</p>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> จำกัดหน่วยความจำด้วย <code class="inline-code">sudo systemctl edit company-status</code> เพิ่ม <code class="inline-code">[Service]</code> และ <code class="inline-code">MemoryMax=100M</code> แล้วดูบรรทัด Memory ใน status วิธีนี้ใช้ปรับบริการที่มากับแพ็กเกจได้โดยไม่แก้ไฟล์เดิม ยกเลิกด้วย <code class="inline-code">systemctl revert</code></div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>แก้ไฟล์ Unit แล้วไม่มีผล</strong>: ต้อง <code class="inline-code">sudo systemctl daemon-reload</code> แล้ว <code class="inline-code">restart</code> ทุกครั้งที่แก้</li>
                                <li><strong>ตรวจไฟล์ก่อนใช้</strong>: <code class="inline-code">systemd-analyze verify /etc/systemd/system/company-status.service</code> คำเตือนที่ขึ้นต้นด้วยไฟล์อื่น เช่น xfs_scrub ไม่เกี่ยวกับของเรา</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>แก้ปัญหา: บริการไม่ทำงาน (30 นาที)</strong>
                        <p>ผู้ใช้แจ้งว่าเปิดหน้าสถานะไม่ได้ สคริปต์สุ่มสาเหตุหนึ่งจากสี่แบบ <strong>ห้ามใช้ restore แทนการแก้</strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ~/unit4-lab
sudo bash break-service.sh random
systemctl status company-status
journalctl -u company-status -n 30 --no-pager
sudo ss -lntp | grep 8080</pre>
</div>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>สถานะเป็น <code class="inline-code">inactive</code>, <code class="inline-code">activating (auto-restart)</code> หรือ <code class="inline-code">failed</code></li>
                            <li>รหัส <code class="inline-code">status=</code> ในบรรทัด Process คืออะไร เทียบกับตารางในเรื่องที่ 4.6</li>
                            <li>บรรทัด Log แรกที่บอกสาเหตุ</li>
                            <li>มีโปรแกรมอื่นใช้พอร์ตอยู่หรือไม่ ถ้ามี <code class="inline-code">systemctl status เลขPID</code> บอกได้ว่าเป็นของบริการใด</li>
                        </ol>
                        <p>ทำให้ครบทั้งสี่แบบโดยใช้เลข <code class="inline-code">1</code> ถึง <code class="inline-code">4</code> แทน <code class="inline-code">random</code></p>
                        <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:10px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ดูเฉลยหลังแก้ได้แล้ว</summary>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>แบบที่ 1 เส้นทางโปรแกรมผิด</strong>: <code class="inline-code">203/EXEC</code> และ <code class="inline-code">Unable to locate executable '/usr/local/bin/python3'</code> แก้ <code class="inline-code">ExecStart</code> แล้ว daemon-reload และ restart</li>
                            <li><strong>แบบที่ 2 พอร์ตชน</strong>: <code class="inline-code">OSError: [Errno 98] Address already in use</code> ใช้ <code class="inline-code">ss -lntp</code> หา PID แล้ว <code class="inline-code">systemctl status PID</code> ได้ port-holder หยุดด้วย <code class="inline-code">sudo systemctl stop port-holder</code> ไม่กี่วินาทีบริการของเราจะกลับมาเอง เปิดเว็บได้ <code class="inline-code">404</code> ก็เป็นเบาะแสว่ามีโปรแกรมอื่นตอบแทน</li>
                            <li><strong>แบบที่ 3 สิทธิ์โฟลเดอร์</strong>: <code class="inline-code">200/CHDIR</code> และ <code class="inline-code">Permission denied</code> บัญชี webstatus เข้า <code class="inline-code">/srv/status</code> ไม่ได้ แก้ด้วย <code class="inline-code">sudo chmod 755 /srv/status</code></li>
                            <li><strong>แบบที่ 4 ถูกหยุดและปิดการเริ่มเอง</strong>: <code class="inline-code">inactive (dead)</code> กับ <code class="inline-code">disabled</code> Log จบด้วย <code class="inline-code">Stopped</code> ไม่มีข้อผิดพลาด แก้ด้วย <code class="inline-code">sudo systemctl enable --now company-status</code></li>
                        </ul>
                        </details>
                        <p>จบแล้วคืนค่าด้วย <code class="inline-code">sudo bash break-service.sh restore</code></p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>สั่ง restart ซ้ำแล้วขึ้น <code class="inline-code">start request repeated too quickly</code></strong>: systemd หยุดพยายาม แก้สาเหตุก่อน แล้ว <code class="inline-code">sudo systemctl reset-failed company-status</code></li>
                                <li><strong>แก้ด้วยการ <code class="inline-code">kill</code> โปรแกรมที่ชนพอร์ต แล้วกลับมาอีก</strong>: โปรแกรมนั้นเป็นบริการ ต้องหยุดผ่าน <code class="inline-code">systemctl</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>ความรู้เสริม: ดูแลผ่านหน้าเว็บด้วย Cockpit (25 นาที)</strong>
                        <p><strong>Cockpit</strong> เป็นหน้าเว็บดูแลเครื่อง มีใน Repository ของ Ubuntu เรียกใช้ systemd และ apt ตัวเดียวกับที่ฝึกมา จึงใช้สลับกับ CLI ได้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo apt install --no-install-recommends cockpit cockpit-storaged cockpit-packagekit
systemctl is-enabled cockpit.socket
sudo ss -lntp | grep 9090</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>enabled
LISTEN 0      4096               *:9090            *:*    users:(("systemd",pid=1,fd=89))</pre>
</div>
                        <p>ใส่ <code class="inline-code">--no-install-recommends</code> เพราะถ้าติดตั้งแบบปกติจะได้ NetworkManager มาด้วย ซึ่งเป็นตัวจัดการเครือข่ายอีกตัวที่เราไม่ได้ใช้ หน้า Networking จึงไม่มีในเมนู สังเกตว่าผู้ที่รอรับพอร์ต 9090 คือ systemd เอง ตัว Cockpit จะเริ่มเมื่อมีคนเปิดหน้าเว็บ</p>
                        <p>เปิด <code class="inline-code">https://172.16.3.10:9090</code> เบราว์เซอร์จะเตือนเรื่องใบรับรองเพราะเครื่องสร้างเอง เข้าด้วยบัญชี sysadmin แล้วกด <strong>Turn on administrative access</strong> ลองทำสามอย่าง แล้วยืนยันผลด้วย CLI:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="46%">ทำใน Cockpit</th><th>ยืนยันด้วย CLI</th></tr>
                    <tr><td>Services: หยุดและเริ่ม company-status</td><td><code class="inline-code">systemctl is-active company-status</code></td></tr>
                    <tr><td>Logs: กรองเฉพาะข้อผิดพลาด</td><td><code class="inline-code">journalctl -p err -b</code></td></tr>
                    <tr><td>Software updates: ดูรายการอัปเดต</td><td><code class="inline-code">apt list --upgradable</code></td></tr>
                </table>
                        <p>root เข้า Cockpit ไม่ได้เป็นค่าตั้งต้น เมื่อไม่ใช้ให้ปิดด้วย <code class="inline-code">sudo systemctl disable --now cockpit.socket</code> เพราะทุกพอร์ตที่เปิดคือทางเข้าหนึ่งทาง หน่วยที่ 5 จะจำกัดว่าใครเข้าพอร์ตนี้ได้</p>
                        <p>ปิดเครื่องทำ Snapshot ชื่อ <code class="inline-code">04-base-ready</code> และเพิ่มใน <code class="inline-code">server01.md</code>: ตารางเครือข่าย, ไฟล์ Netplan, บริการที่เปิดพร้อมหมายเลขพอร์ต และสาเหตุที่พบในขั้นตอนที่ 7</p>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ping 8.8.8.8 ได้ แต่ apt update ขึ้น Temporary failure resolving ควรตรวจค่าใด</summary><p style="margin:8px 0 0;">DNS เพราะออกอินเทอร์เน็ตด้วยตัวเลขได้แล้ว ตรวจ nameservers ใน Netplan และ resolvectl status</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมใส่ Gateway ที่การ์ด LAB ด้วยไม่ได้</summary><p style="margin:8px 0 0;">Default route ใช้ทางเดียว ถ้ามีสองทาง เครื่องอาจส่งข้อมูลออกทาง LAB ซึ่งไม่มีอินเทอร์เน็ต ทำให้ต่อได้บ้างไม่ได้บ้าง</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">เปิดเว็บที่ 172.16.3.10 แล้ว เพื่อนที่บ้านเข้าไม่ได้ เพราะอะไร</summary><p style="margin:8px 0 0;">เป็น Private IP ใช้ได้เฉพาะในวง NAT ของเรา ต้องมี Public IP แล้วส่งต่อเข้ามาด้วย Port Forwarding, Reverse Proxy หรือ VPN</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">172.20.5.1 กับ 172.40.5.1 ต่างกันอย่างไร</summary><p style="margin:8px 0 0;">172.20 อยู่ในช่วง 172.16 ถึง 172.31 จึงเป็น Private ส่วน 172.40 อยู่นอกช่วง เป็น Public ที่มีเจ้าของ</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">netplan try ดีกว่า netplan apply อย่างไร และต้องระวังอะไร</summary><p style="margin:8px 0 0;">ย้อนกลับเองถ้าไม่ยืนยัน จึงไม่ติดอยู่นอกเครื่อง แต่ไฟล์ที่แก้ยังอยู่และจะมีผลเมื่อเปิดเครื่องใหม่</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">apt update กับ apt upgrade ต่างกันอย่างไร</summary><p style="margin:8px 0 0;">update โหลดเฉพาะรายชื่อรุ่นล่าสุด upgrade ติดตั้งรุ่นใหม่จริง จึงต้อง update ก่อนเสมอ</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">บริการเป็น active แต่ disabled หมายความว่าอะไร</summary><p style="margin:8px 0 0;">กำลังทำงานอยู่ แต่จะไม่เริ่มเองเมื่อเปิดเครื่องใหม่ แก้ด้วย systemctl enable</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมไม่ควรแก้ไฟล์ใน /usr/lib/systemd/system</summary><p style="margin:8px 0 0;">เป็นไฟล์ของแพ็กเกจ อัปเดตแล้วถูกเขียนทับ ใช้ systemctl edit ซึ่งเก็บส่วนที่แก้ไว้ใน /etc แทน</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 4: บริการที่เปิดเองและตรวจสอบได้</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานรายบุคคล ส่งก่อนเรียนสัปดาห์ที่ 5:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>เครือข่ายของ server01</strong>: ไฟล์ Netplan พร้อมผลของ <code class="inline-code">ip -br address</code>, <code class="inline-code">ip route</code> และ <code class="inline-code">hostname -f</code></li>
                    <li><strong>บริการตัวที่สอง</strong> ชื่อ <code class="inline-code">notice-board</code> แสดงหน้าประกาศที่เขียนเองที่พอร์ต 8081 ใช้บัญชีบริการแยก เริ่มเองหลังเปิดเครื่อง และเริ่มใหม่เองเมื่อล้ม ส่งไฟล์ Unit</li>
                    <li><strong>หลักฐาน</strong>: สถานะหลังเปิดเครื่องใหม่ และ Log ที่แสดงว่าระบบเริ่มบริการใหม่เอง</li>
                    <li><strong>รายงานเหตุเสีย</strong> 2 แบบจากขั้นตอนที่ 7 ไม่เกินแบบละ 5 บรรทัด: รหัสหรือข้อความที่ชี้สาเหตุ และวิธีแก้</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 10 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• เครือข่ายถูกต้อง มี IP คงที่ทั้งสองการ์ดและ Gateway ทางเดียว (3 คะแนน)</li>
                    <li>• บริการ notice-board ทำงานในบัญชีที่ไม่ใช่ root และไฟล์ Unit ถูกต้อง (3 คะแนน)</li>
                    <li>• หลักฐานแสดงว่าเริ่มเองหลังเปิดเครื่องและหลังล้ม (2 คะแนน)</li>
                    <li>• รายงานเหตุเสียอ้างรหัสหรือ Log ที่ถูกต้อง (2 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="assets/js/practice-kit.js?v=<?php echo filemtime(__DIR__ . "/assets/js/practice-kit.js"); ?>"></script>
    <script src="assets/js/service-practice.js?v=<?php echo filemtime(__DIR__ . "/assets/js/service-practice.js"); ?>"></script>
</body>

</html>
