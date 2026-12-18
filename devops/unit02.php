<?php
$base_dir = "../";
$active_nav = "devops";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 2: สภาพแวดล้อม Production</title>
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
            <h2>หน่วยที่ 2: สภาพแวดล้อม Production</h2>
            <p>สัปดาห์ที่ 2 | เวลาเรียน 5 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>แยกสภาพแวดล้อม</strong>เพื่อให้ทดลองได้โดยผู้ใช้ไม่เดือดร้อน แต่ Staging ต้อง<strong>เหมือน Production มากที่สุด</strong> ไม่อย่างนั้นผลทดสอบเชื่อไม่ได้</p>
                    <p><strong>ปิดไว้ก่อน เปิดเท่าที่จำเป็น</strong> ทั้งเครือข่าย บัญชี และสิทธิ์ การอยู่ใน Private IP ไม่ได้แปลว่าปลอดภัยแล้ว</p>
                    <p>ระบบใช้งานผ่าน<strong>ชื่อ</strong>และ<strong>ใบรับรอง</strong> ไม่ใช่เลข IP ทั้งสองอย่างต้องออกแบบตั้งแต่วันแรก</p>
                </div>
            </section>

            <div class="link-course-box">
                🖥️ <strong>เครื่องของแต่ละทีม</strong>
                <p style="margin: 8px 0 0;">Staging และ Production อยู่บน <strong>Proxmox</strong> ส่วนเครื่องที่สามชื่อ <strong>tools</strong> ใช้ติดตั้ง GitLab และ Registry ของทีมเองในหน่วยที่ 3–4 จะวางบน Proxmox หรือ VMware Workstation ก็ได้ตามทรัพยากรที่มี</p>
            </div>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายเหตุผลที่แยก Development, Staging และ Production ได้<br>2. อธิบายหน้าที่ของ Private IP, Firewall, DNS และใบรับรอง TLS ได้<br>3. บอกความต่างของ Snapshot กับ Backup ได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. ออกแบบผังเครือข่ายและกฎ Firewall แบบเปิดเท่าที่จำเป็นได้<br>2. ตั้งค่า VM, SSH Key, DNS และ HTTPS ภายในได้<br>3. ไล่หาสาเหตุของปัญหาการเชื่อมต่อทีละชั้นได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. รอบคอบ ทดสอบทางเข้าสำรองก่อนปิดทางเดิม<br>2. ไม่ใช้บัญชีร่วมกัน และไม่เปิดเผยกุญแจส่วนตัว</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 2</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-2-1">เรื่องที่ 2.1: ทำไมต้องแยกสภาพแวดล้อม</a></li>
                    <li><a href="#topic-2-2">เรื่องที่ 2.2: Public, Private และแผนเลขที่อยู่</a></li>
                    <li><a href="#topic-2-3">เรื่องที่ 2.3: ปิดไว้ก่อน เปิดเท่าที่จำเป็น</a></li>
                    <li><a href="#topic-2-4">เรื่องที่ 2.4: ชื่อและความเชื่อถือ</a></li>
                    <li><a href="#topic-2-5">เรื่องที่ 2.5: ไล่หาปัญหาทีละชั้น</a></li>
                    <li><a href="#topic-2-6">เรื่องที่ 2.6: เครื่องเสมือนที่สร้างใหม่ได้</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: สร้างระบบ 3 เครื่องของทีม (10 ขั้นตอน)</a></li>
                    <li><a href="#review">คำถามทบทวน</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>หน่วยนี้มี<strong>แบบฝึก 3 ชุด</strong>ในหน้าเว็บ ชุดแรกสร้าง<strong>ไฟล์ตั้งค่าตามเลขทีม</strong>ให้คัดลอกไปใช้ในปฏิบัติการได้จริง ชุดที่สองและสามใช้ซ้อมก่อนลงเครื่อง</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <h4 class="topic-title" id="topic-2-1">เรื่องที่ 2.1: ทำไมต้องแยกสภาพแวดล้อม</h4>
                <p>ใน<a href="unit01.php#workshop">หน่วยที่ 1</a> รุ่นที่ 2 พังเพราะเครื่องของ Dev ไม่เหมือนเครื่อง Production คำตอบไม่ใช่ “ระวังให้มากขึ้น” แต่คือมีที่ซ้อมซึ่ง<strong>เหมือนของจริง</strong>:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit02-environments.svg" alt="Development ไป Staging ไป Production ใช้ Image และวิธีติดตั้งเดียวกัน ต่างกันเฉพาะค่าตั้ง" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 2.1:</strong> สร้างครั้งเดียว ใช้ทุกที่
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="26%">หลักการ</th><th width="40%">หมายความว่า</th><th>ถ้าไม่ทำ</th></tr>
                    <tr><td>Environment parity</td><td>Staging ใช้รุ่นของ OS, Docker และวิธีติดตั้งเดียวกับ Production</td><td>ทดสอบผ่านแต่ขึ้นจริงแล้วพัง</td></tr>
                    <tr><td>แยก Config ออกจากของที่สร้าง</td><td>ชื่อเว็บและรหัสผ่านอยู่นอก Image</td><td>ต้อง build ใหม่ทุกเครื่อง จนไม่แน่ใจว่าเป็นชุดเดียวกัน</td></tr>
                    <tr><td>จำกัดความเสียหาย (Blast radius)</td><td>แต่ละสภาพแวดล้อมใช้เครื่อง บัญชี และฐานข้อมูลแยกกัน</td><td>คำสั่งผิดใน Staging ลบข้อมูลจริง</td></tr>
                </table>
                <p><strong>ข้อควรจำ:</strong> อย่าคัดลอกข้อมูลส่วนบุคคลจาก Production มาทดสอบ ให้ใช้ข้อมูลสมมติ เพราะ Staging มักมีคนเข้าถึงมากกว่าและป้องกันน้อยกว่า</p>
                <h4 class="topic-title" id="topic-2-2">เรื่องที่ 2.2: Public, Private และแผนเลขที่อยู่</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="22%"></th><th width="32%">Public IP</th><th>Private IP</th></tr>
                    <tr><td>เข้าจากอินเทอร์เน็ต</td><td>ได้โดยตรง</td><td>ไม่ได้ ต้องผ่าน NAT, VPN หรือ Reverse Proxy</td></tr>
                    <tr><td>ช่วงเลข</td><td>ผู้ให้บริการจัดสรร</td><td><code class="inline-code">10.0.0.0/8</code>, <code class="inline-code">172.16.0.0/12</code>, <code class="inline-code">192.168.0.0/16</code></td></tr>
                    <tr><td>ควรวาง</td><td>ประตูหน้าเพียงจุดเดียว</td><td>GitLab, Registry, ฐานข้อมูล, Staging และงานภายใน</td></tr>
                </table>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit02-network.svg" alt="PC ห้องเรียนเข้า tools ได้ทั้ง HTTPS และ SSH เข้า production ได้เฉพาะ HTTPS การ SSH เข้า production ต้องผ่าน tools อินเทอร์เน็ตเข้ามาเองไม่ได้" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 2.2:</strong> ผังเครือข่ายของทีม
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>วงที่ใช้คือ <code class="inline-code">10.20.30.0/25</code> มีเลขใช้ได้ 126 เลข คือ <code class="inline-code">.1</code> ถึง <code class="inline-code">.126</code> ทุกทีมอยู่ในวงเดียวกัน จึงต้องมี<strong>แผนเลขที่อยู่</strong>ก่อนตั้งค่าเครื่องแรก เลือกเลขทีม แล้วใช้ไฟล์จากกล่องนี้ในปฏิบัติการ:</p>
                <div id="plan-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <p>เลข <code class="inline-code">10.20.30.101</code> สงวนไว้สำหรับ VM ตัวอย่างของ VECSkill ห้ามนำไปใช้ซ้ำ และชื่อการ์ดเครือข่ายในเครื่องจริงอาจต่างไป ต้องตรวจด้วย <code class="inline-code">ip -br a</code></p>
                <h4 class="topic-title" id="topic-2-3">เรื่องที่ 2.3: ปิดไว้ก่อน เปิดเท่าที่จำเป็น</h4>
                <p>หลัก <strong>Least privilege</strong> คือให้สิทธิ์เท่าที่งานต้องใช้ กฎ Firewall ที่ดีจึงเริ่มจากปิดทั้งหมด แล้วตอบให้ได้ว่า<strong>ใคร</strong>ต้องเข้า<strong>เครื่องใด</strong>ที่<strong>พอร์ตใด</strong> ด้านล่างเป็นกฎที่มีคนตั้งไว้แบบรีบ ๆ แก้ให้ผ่านทุกข้อ:</p>
                <div id="firewall-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <p>การเข้า Production ผ่านเครื่องกลางเรียกว่า <strong>Bastion</strong> หรือ Jump host มีทางเข้าจุดเดียวจึงดูแลและตรวจย้อนหลังได้ง่าย ส่วนแนวคิด <strong>Zero Trust</strong> บอกว่าการอยู่วงเดียวกันไม่ใช่เหตุผลให้เชื่อใจ ทุกการเข้าถึงต้องยืนยันตัวตนเสมอ</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="24%">ทำ</th><th width="40%">เพราะ</th><th>อย่าทำ</th></tr>
                    <tr><td>บัญชีรายคน</td><td>รู้ว่าใครทำอะไร และถอนสิทธิ์ทีละคนได้</td><td>ใช้บัญชี <code class="inline-code">admin</code> ร่วมกันทั้งทีม</td></tr>
                    <tr><td>SSH Key แทนรหัสผ่าน</td><td>เดาไม่ได้ ไม่ต้องส่งรหัสให้กัน</td><td>ส่งไฟล์กุญแจส่วนตัวให้เพื่อน</td></tr>
                    <tr><td>sudo แทน root</td><td>ใช้สิทธิ์สูงเฉพาะคำสั่งที่จำเป็น และมีบันทึก</td><td>Login เป็น root ตลอดเวลา</td></tr>
                </table>
                <div class="error-alert-box">
                    <span class="error-title">⚠️ กับดักสำคัญ: Docker ข้าม UFW</span>
                    <p style="margin:8px 0 0;">พอร์ตที่เปิดด้วย <code class="inline-code">ports:</code> หรือ <code class="inline-code">-p</code> ของ Docker <strong>เข้าถึงได้แม้ UFW ไม่ได้อนุญาต</strong> เพราะ Docker จัดเส้นทางก่อนถึงกฎของ UFW ทีมจึงต้องคุมที่ Docker ด้วย: ไม่เปิดพอร์ตของแอปโดยตรง ให้ Reverse Proxy เปิดแทน และระบุ IP ที่รับเสมอ เช่น <code class="inline-code">10.20.30.12:443:443</code> หรือ <code class="inline-code">127.0.0.1:5380:5380</code> ทีมจะได้พิสูจน์ในขั้นที่ 9 (<a href="https://docs.docker.com/engine/network/packet-filtering-firewalls/" target="_blank" rel="noopener">เอกสารของ Docker</a>)</p>
                </div>
                <h4 class="topic-title" id="topic-2-4">เรื่องที่ 2.4: ชื่อและความเชื่อถือ</h4>
                <p><strong>DNS</strong> แปลงชื่อเป็น IP เมื่อย้ายเครื่องก็แก้ที่เดียว ผู้ใช้ไม่ต้องรู้ ส่วน <strong>TLS</strong> ทำให้ข้อมูลเข้ารหัสและยืนยันว่าคุยกับเครื่องตัวจริง โดยอาศัยผู้รับรองที่เชื่อถือร่วมกัน เรียกว่า <strong>CA</strong>:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="20%"></th><th width="38%">CA สาธารณะ</th><th>CA ภายใน</th></tr>
                    <tr><td>ใช้กับ</td><td>เว็บที่คนทั่วไปเปิด</td><td>ระบบภายใน</td></tr>
                    <tr><td>ใครเชื่อถือ</td><td>เบราว์เซอร์ทั่วไปทันที</td><td>เฉพาะเครื่องที่ติดตั้ง Root CA ของเรา</td></tr>
                    <tr><td>ตัวอย่าง</td><td>Let’s Encrypt</td><td>Caddy บนเครื่อง tools</td></tr>
                </table>
                <p>อายุใบรับรองสาธารณะ<a href="https://cabforum.org/2025/04/11/ballot-sc081v3-introduce-schedule-of-reducing-validity-and-data-reuse-periods/" target="_blank" rel="noopener">สั้นลงเรื่อย ๆ</a>: ไม่เกิน 200 วันตั้งแต่มีนาคม 2569, 100 วันตั้งแต่มีนาคม 2570 และ 47 วันตั้งแต่มีนาคม 2572 การต่ออายุด้วยมือจึงไม่ไหวอีกต่อไป ระบบจริงใช้โปรโตคอล <strong>ACME</strong> ขอและต่ออายุเอง เราจะทำแบบเดียวกันในวงภายใน: เครื่อง tools เป็น CA ส่วน Staging และ Production ขอใบรับรองอัตโนมัติ</p>
                <p><strong>กุญแจของ CA สำคัญที่สุด</strong> ใครถือไว้ก็ปลอมเป็นเว็บใดก็ได้ต่อหน้าเครื่องที่เชื่อถือ CA นั้น จึงแจกได้เฉพาะไฟล์ <code class="inline-code">root.crt</code> และไม่ติดตั้ง CA ของทีมค้างไว้ในเครื่องที่ใช้ร่วมกัน ส่วนชื่อ <code class="inline-code">.ovec</code> ใช้ตามสนามแข่งขัน ในองค์กรจริงควรใช้ชื่อใต้โดเมนของตนเองหรือ <code class="inline-code">.internal</code> ซึ่งสงวนไว้สำหรับเครือข่ายภายใน</p>
                <h4 class="topic-title" id="topic-2-5">เรื่องที่ 2.5: ไล่หาปัญหาทีละชั้น</h4>
                <p>“เข้าเว็บไม่ได้” มีสาเหตุได้หลายชั้น ช่างที่ดีไม่เดา แต่<strong>ตรวจตามลำดับ</strong> และอ่านข้อความผิดพลาดให้ออก:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit02-layers.svg" alt="ลำดับการตรวจ ชื่อ เส้นทาง พอร์ต ใบรับรอง และแอป" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 2.3:</strong> ถ้าชั้นแรกไม่ผ่าน ชั้นถัดไปยังไม่ต้องดู
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <div id="debug-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-2-6">เรื่องที่ 2.6: เครื่องเสมือนที่สร้างใหม่ได้</h4>
                <p>เครื่องแม่ข่ายยุคใหม่ไม่ควรเป็น “เครื่องพิเศษ” ที่ไม่มีใครกล้าแตะ แต่ควร<strong>ลบแล้วสร้างใหม่ให้เหมือนเดิมได้</strong> วันนี้เราใช้ Template ช่วย ส่วนหน่วยที่ 8 จะเขียนทั้งเครื่องเป็นไฟล์:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="20%"></th><th width="40%">Proxmox VE</th><th>VMware Workstation</th></tr>
                    <tr><td>อยู่บน</td><td>เครื่องแม่ข่ายโดยตรง ทำงานตลอดเวลา</td><td>บน Windows ของเครื่องเรา</td></tr>
                    <tr><td>เหมาะกับ</td><td>Staging, Production และ tools ที่ทั้งทีมใช้</td><td>ทดลองและซ้อมก่อนลงเครื่องจริง</td></tr>
                    <tr><td>วงเครือข่าย</td><td>Bridge เช่น <code class="inline-code">vmbr0</code>, <code class="inline-code">vmbr1</code></td><td><code class="inline-code">VMnet8</code> (NAT), <code class="inline-code">VMnet1</code> (Host-only)</td></tr>
                </table>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="22%"></th><th width="40%">Snapshot</th><th>Backup</th></tr>
                    <tr><td>คือ</td><td>ภาพของ VM ณ เวลาหนึ่ง มักเก็บในที่เดียวกับ VM</td><td>สำเนาที่เก็บแยกอีกที่</td></tr>
                    <tr><td>ใช้เมื่อ</td><td>ย้อนกลับเร็วก่อนเปลี่ยนค่า</td><td>ดิสก์พัง ลบผิด หรือถูกเรียกค่าไถ่</td></tr>
                    <tr><td>ดิสก์ของเครื่องแม่พัง</td><td><strong>หายไปด้วย</strong></td><td>ยังอยู่</td></tr>
                </table>
                <p>ตกลงกันก่อนว่ายอมให้ข้อมูลหายย้อนหลังได้นานเท่าใด (<strong>RPO</strong>) และต้องกู้ให้เสร็จในเวลาเท่าใด (<strong>RTO</strong>) แล้วจึงเลือกวิธีสำรอง</p>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน</h3>
                <p>ทั้งทีมสร้างระบบ 3 เครื่อง รวม 4 ชั่วโมง ตัวอย่างใช้ค่าของ<strong>ทีมที่ 1</strong> และบัญชีสมมติชื่อ <code class="inline-code">mind</code> ให้เปลี่ยนเป็นของตน แบ่งคนละเครื่อง แต่<strong>สลับกันตรวจ</strong>ทุกขั้น</p>
                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>ออกแบบก่อนลงมือ (20 นาที)</strong>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>เลือกเลขทีมในกล่องของ<a href="#topic-2-2">เรื่องที่ 2.2</a> แล้วจดเลข IP และชื่อทั้ง 3 เครื่อง</li>
                            <li>วาดผังเครือข่ายของทีม และเขียนตาราง “ใคร → เครื่องใด → พอร์ตใด → เพราะอะไร”</li>
                            <li>ทำแบบฝึก Firewall ให้ผ่านทุกข้อ แล้วเทียบกับตารางของทีม</li>
                        </ol>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>สร้าง VM 3 เครื่อง (40 นาที)</strong>
                        <p>ติดตั้ง <strong>Ubuntu Server 24.04 LTS</strong> 1 เครื่องเป็นต้นแบบ เลือกติดตั้ง OpenSSH server และตั้งผู้ใช้แรกเป็น <code class="inline-code">devops</code> ปิดเครื่อง แล้ว Clone แบบ <strong>Full clone</strong> ให้ครบ 3 เครื่อง:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="28%">เครื่อง</th><th>vCPU</th><th>RAM อย่างน้อย</th><th>ดิสก์</th></tr>
                    <tr><td>tools</td><td>4</td><td>8 GB (12 GB ถ้าเปิด SonarQube ในหน่วยที่ 6)</td><td>60 GB</td></tr>
                    <tr><td>staging</td><td>2</td><td>2 GB</td><td>25 GB</td></tr>
                    <tr><td>production</td><td>2</td><td>2 GB</td><td>25 GB</td></tr>
                </table>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="26%"></th><th width="34%">Proxmox</th><th>VMware Workstation</th></tr>
                    <tr><td>การ์ดที่ 1 (Internet)</td><td><code class="inline-code">vmbr0</code></td><td><code class="inline-code">VMnet8</code> NAT วง <code class="inline-code">172.16.3.0/24</code></td></tr>
                    <tr><td>การ์ดที่ 2 (Private)</td><td><code class="inline-code">vmbr1</code> หรือ VLAN ที่ครูกำหนด</td><td><code class="inline-code">VMnet1</code> Host-only วง <code class="inline-code">10.20.30.0/25</code> ปิด DHCP</td></tr>
                </table>
                        <p>ขั้นตอนพร้อมภาพหน้าจออยู่ในคู่มือ<a href="https://github.com/mangcom/vecskill/blob/main/pages/vmware-quickstart.php" target="_blank" rel="noopener">VM บน VMware</a> ชื่อ Bridge ของ Proxmox ให้ใช้ตามที่ครูแจ้ง</p>
                        <p><strong>ถ้าเครื่องอยู่คนละที่</strong> เช่น tools อยู่บน VMware แต่ Staging อยู่บน Proxmox ให้ตั้งการ์ดที่ 2 ของ VMware เป็น <strong>Bridged</strong> เข้าวงเดียวกับ Proxmox เพราะ Host-only ใช้ได้เฉพาะภายใน PC เครื่องนั้น และ PC ที่ใช้ทดสอบต้องมี IP ในวง <code class="inline-code">10.20.30.0/25</code> ด้วย</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ใช้ VM สำเร็จรูปที่ดาวน์โหลดมา</strong> — มีรหัสผ่านที่เผยแพร่ต่อสาธารณะ ต้องเปลี่ยนทุกรหัสก่อนต่อเครือข่าย</li>
                                <li><strong>RAM ไม่พอ</strong> — หน่วยนี้ tools ใช้ 2 GB ได้ แต่ต้องเพิ่มเป็น 8 GB ก่อนติดตั้ง GitLab ในหน่วยที่ 3</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>ให้แต่ละเครื่องมีตัวตนของตนเอง (25 นาที)</strong>
                        <p>เครื่องที่ Clone มามีรหัสประจำเครื่องและกุญแจ SSH <strong>ซ้ำกันหมด</strong> เข้าเครื่องผ่านหน้าจอ Console แล้วทำทุกเครื่อง เปลี่ยนชื่อให้ตรง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง staging (ทำแบบเดียวกันอีก 2 เครื่อง)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo hostnamectl set-hostname staging
sudo rm -f /etc/machine-id /var/lib/dbus/machine-id
sudo systemd-machine-id-setup
sudo rm /etc/ssh/ssh_host_*
sudo ssh-keygen -A
ip -br a</pre>
</div>
                        <p>คำสั่งสุดท้ายแสดงชื่อการ์ดเครือข่าย ถ้าไม่ตรงกับในกล่องให้แก้ตามเครื่องจริง แล้วสร้างไฟล์ Netplan จากแท็บของเครื่องนั้น:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ทุกเครื่อง</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ls /etc/netplan/
sudo nano /etc/netplan/60-lan.yaml
sudo chmod 600 /etc/netplan/60-lan.yaml
sudo netplan try
sudo reboot</pre>
</div>
                        <p><code class="inline-code">netplan try</code> จะคืนค่าเดิมเองใน 2 นาทีถ้าไม่กด Enter ยืนยัน จึงปลอดภัยกว่า <code class="inline-code">apply</code> เมื่อกำลังแก้เครือข่าย เปิดเครื่องใหม่แล้วทดสอบ ping ระหว่าง 3 เครื่องด้วยเลข IP</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ไม่ได้ IP ตามที่ตั้ง</strong> — ดูไฟล์อื่นใน <code class="inline-code">/etc/netplan/</code> ว่าตั้งการ์ดเดียวกันซ้ำหรือไม่</li>
                                <li><strong>แปลงชื่อของทีมไม่ได้</strong> — ยังไม่ต้องกังวล DNS ของทีมจะเปิดในขั้นที่ 7</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>บัญชีรายคนและ SSH Key (30 นาที)</strong>
                        <p><strong>แต่ละคน</strong>สร้างกุญแจบนเครื่องของตนเอง ถ้าใช้เครื่องร่วมกันให้ตั้ง Passphrase เสมอ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell (แต่ละคน)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh-keygen -t ed25519 -C "mind"
Get-Content $env:USERPROFILE\.ssh\id_ed25519.pub</pre>
</div>
                        <p>บรรทัดที่แสดงคือกุญแจ<strong>สาธารณะ</strong> ส่งให้เพื่อนได้ สร้างบัญชีของทุกคนบนทุกเครื่อง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ทุกเครื่อง (ผู้ใช้ devops)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo adduser mind
sudo usermod -aG sudo mind
sudo install -d -m 700 -o mind -g mind /home/mind/.ssh
sudo nano /home/mind/.ssh/authorized_keys
sudo chown mind:mind /home/mind/.ssh/authorized_keys
sudo chmod 600 /home/mind/.ssh/authorized_keys</pre>
</div>
                        <p>ทดสอบว่า<strong>ทุกคนเข้าได้ด้วยกุญแจ</strong>ครบทุกเครื่องก่อน แล้วจึงปิดการเข้าด้วยรหัสผ่าน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/ssh/sshd_config.d/00-team.conf</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>PermitRootLogin no
PasswordAuthentication no
KbdInteractiveAuthentication no</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ทุกเครื่อง</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo sshd -t
sudo systemctl restart ssh
sudo sshd -T | grep -E '^(permitrootlogin|passwordauthentication)'</pre>
</div>
                        <p>ผลต้องเป็น <code class="inline-code">no</code> ทั้งสองบรรทัด <strong>อย่าปิดหน้าต่างเดิม</strong>จนกว่าจะเปิดหน้าต่างใหม่แล้วเข้าได้จริง</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ยังเป็น passwordauthentication yes</strong> — SSH ใช้ค่าแรกที่อ่านพบ ชื่อไฟล์จึงต้องขึ้นต้นด้วย <code class="inline-code">00-</code> เพื่อมาก่อน <code class="inline-code">50-cloud-init.conf</code></li>
                                <li><strong>Unit sshd.service not found</strong> — บน Ubuntu ชื่อบริการคือ <code class="inline-code">ssh</code></li>
                                <li><strong>โจทย์แข่งขันให้เปลี่ยนพอร์ต</strong> — Ubuntu 24.04 ต้องสั่ง <code class="inline-code">sudo systemctl daemon-reload</code> และ <code class="inline-code">sudo systemctl restart ssh.socket</code> ด้วย และเปิดพอร์ตใหม่ใน Firewall ก่อน</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>ตั้ง Firewall ตามหน้าที่ของเครื่อง (20 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ทุกเครื่อง</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo ufw default deny incoming
sudo ufw default allow outgoing</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo ufw allow from 10.20.30.0/25 to any port 22 proto tcp
sudo ufw allow from 10.20.30.0/25 to any port 80,443 proto tcp
sudo ufw allow from 10.20.30.0/25 to any port 53</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง staging</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo ufw allow from 10.20.30.0/25 to any port 22 proto tcp
sudo ufw allow from 10.20.30.0/25 to any port 80,443 proto tcp</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง production</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo ufw allow from 10.20.30.11 to any port 22 proto tcp
sudo ufw allow from 10.20.30.0/25 to any port 80,443 proto tcp</pre>
</div>
                        <p>อ่านกฎให้เพื่อนฟังทีละบรรทัดก่อนเปิดใช้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ทุกเครื่อง</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo ufw enable
sudo ufw status</pre>
</div>
                        <p>จากนั้นลองเข้า Production 2 แบบ แบบแรกต้อง<strong>หมดเวลา</strong> แบบที่สองผ่านเครื่อง tools ด้วย <code class="inline-code">-J</code> ต้องเข้าได้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh mind@10.20.30.13
ssh -J mind@10.20.30.11 mind@10.20.30.13</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>หลุดและเข้าไม่ได้อีก</strong> — ใช้หน้าจอ Console ของ Proxmox หรือ VMware เข้าไปแก้ นี่คือทางสำรองที่ต้องมีเสมอ</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>ติดตั้ง Docker ทุกเครื่อง (15 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ทุกเครื่อง</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo install -m 0755 -d /etc/apt/keyrings
sudo curl -fsSL https://download.docker.com/linux/ubuntu/gpg -o /etc/apt/keyrings/docker.asc
sudo chmod a+r /etc/apt/keyrings/docker.asc
echo "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.asc] https://download.docker.com/linux/ubuntu $(. /etc/os-release &amp;&amp; echo $VERSION_CODENAME) stable" | sudo tee /etc/apt/sources.list.d/docker.list &gt; /dev/null
sudo apt update
sudo apt install -y docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
sudo usermod -aG docker $USER</pre>
</div>
                        <p>ออกจากระบบแล้วเข้าใหม่ ตรวจด้วย <code class="inline-code">docker version</code> ผู้ที่อยู่ในกลุ่ม <code class="inline-code">docker</code> มีอำนาจ<strong>เทียบเท่า root</strong> จึงเพิ่มเฉพาะคนที่ดูแลเครื่อง รายละเอียดเพิ่มเติมในคู่มือ<a href="https://github.com/mangcom/vecskill/blob/main/pages/docker.php" target="_blank" rel="noopener">การติดตั้ง Docker</a></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>เปิด DNS และ CA บนเครื่อง tools (35 นาที)</strong>
                        <p>บน PC สร้างโฟลเดอร์ <code class="inline-code">infra</code> มี 3 ไฟล์ ไฟล์ <code class="inline-code">tools.env</code> คัดลอกจากกล่องของเรื่องที่ 2.2:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">infra/compose.yaml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>services:
  dns:
    image: technitium/dns-server:15.6.2
    restart: unless-stopped
    networks:
      default:
        ipv4_address: 172.30.53.53
    ports:
      - "${LAN_IP}:53:53/udp"
      - "${LAN_IP}:53:53/tcp"
      - "127.0.0.1:5380:5380"
    volumes:
      - dns_config:/etc/dns

  caddy:
    image: caddy:2.11-alpine
    restart: unless-stopped
    dns: ["172.30.53.53"]
    environment:
      TEAM: ${TEAM}
    ports:
      - "${LAN_IP}:80:80"
      - "${LAN_IP}:443:443"
    volumes:
      - ./Caddyfile:/etc/caddy/Caddyfile:ro
      - caddy_data:/data

networks:
  default:
    ipam:
      config:
        - subnet: 172.30.53.0/24

volumes:
  dns_config:
  caddy_data:</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">infra/Caddyfile</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># CA ภายในของทีม ออกใบรับรองให้เครื่องอื่นผ่าน ACME
ca.{$TEAM}.vecskill.ovec {
	tls internal
	acme_server
}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo install -d -o $USER -g docker -m 2775 /opt/infra</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>scp -r infra mind@10.20.30.11:/opt/</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd /opt/infra
cp tools.env .env
docker compose up -d
docker compose ps</pre>
</div>
                        <p>หน้าจัดการ DNS เปิดเฉพาะ <code class="inline-code">127.0.0.1</code> ของเครื่อง tools จึงต้องเข้าผ่าน<strong>อุโมงค์ SSH</strong> รันค้างไว้ แล้วเปิด <code class="inline-code">http://localhost:5380</code> บน PC:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh -L 5380:127.0.0.1:5380 mind@10.20.30.11</pre>
</div>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>เข้าสู่ระบบครั้งแรกแล้ว<strong>ตั้งรหัสผ่านใหม่ทันที</strong> (ค่าเริ่มต้นคือ <code class="inline-code">admin</code> / <code class="inline-code">admin</code>)</li>
                            <li>แท็บ Zones → Add Zone ชื่อ <code class="inline-code">team1.vecskill.ovec</code> ชนิด Primary Zone</li>
                            <li>Add Record ชนิด A: <code class="inline-code">tools</code>, <code class="inline-code">ca</code>, <code class="inline-code">gitlab</code>, <code class="inline-code">registry</code> → <code class="inline-code">10.20.30.11</code> · <code class="inline-code">staging</code> → <code class="inline-code">10.20.30.12</code> · <code class="inline-code">app</code> → <code class="inline-code">10.20.30.13</code></li>
                        </ol>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>dig +short @10.20.30.11 app.team1.vecskill.ovec
docker compose cp caddy:/data/caddy/pki/authorities/local/root.crt ./team-root.crt</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>address already in use ที่พอร์ต 53</strong> — ตรวจว่า <code class="inline-code">LAN_IP</code> ใน <code class="inline-code">.env</code> เป็น IP ของเครื่อง tools ถ้าเว้นว่าง Docker จะจองทุก IP และชนกับ DNS ของ Ubuntu</li>
                                <li><strong>หาเมนู DNS ไม่พบ</strong> — ดูภาพประกอบในคู่มือ<a href="https://github.com/mangcom/vecskill/blob/main/pages/technitium-dns.php" target="_blank" rel="noopener">Technitium DNS</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>ขึ้นระบบบน Staging และ Production (25 นาที)</strong>
                        <p>บน PC สร้างโฟลเดอร์ <code class="inline-code">app</code> แล้วใส่ <code class="inline-code">staging.env</code> กับ <code class="inline-code">production.env</code> จากกล่องด้วย <strong>ทั้งสองเครื่องใช้ไฟล์ชุดเดียวกัน</strong> ต่างกันแค่ไฟล์ <code class="inline-code">.env</code> บรรทัด <code class="inline-code">dns:</code> จำเป็นเพราะ VM มีสองการ์ด ถ้าไม่ระบุ Container อาจไปถาม DNS ฝั่ง Internet ซึ่งไม่รู้จักชื่อของทีม ส่วน <code class="inline-code">whoami</code> เป็นแอปตัวอย่างที่บอกว่าเราคุยกับเครื่องใด:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/compose.yaml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>services:
  web:
    image: caddy:2.11-alpine
    restart: unless-stopped
    dns: ["${DNS_IP}"]
    environment:
      SITE: ${SITE}
      CA_HOST: ${CA_HOST}
    ports:
      - "${LAN_IP}:80:80"
      - "${LAN_IP}:443:443"
    volumes:
      - ./Caddyfile:/etc/caddy/Caddyfile:ro
      - ./team-root.crt:/etc/caddy/team-root.crt:ro
      - caddy_data:/data

  app:
    image: traefik/whoami:v1.12.0
    restart: unless-stopped
    environment:
      WHOAMI_NAME: ${ENV_NAME}

volumes:
  caddy_data:</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/Caddyfile</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>{
	acme_ca https://{$CA_HOST}/acme/local/directory
	acme_ca_root /etc/caddy/team-root.crt
}

{$SITE} {
	reverse_proxy app:80
}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง staging และ production</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo install -d -o $USER -g docker -m 2775 /opt/app</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>scp mind@10.20.30.11:/opt/infra/team-root.crt app/
scp -r app mind@10.20.30.12:/opt/
scp -r -J mind@10.20.30.11 app mind@10.20.30.13:/opt/</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง staging</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd /opt/app
cp staging.env .env
docker compose up -d
docker compose logs web | grep obtained</pre>
</div>
                        <p>เห็น <code class="inline-code">certificate obtained successfully</code> แปลว่าเครื่องนี้ขอใบรับรองจาก CA ของทีมได้เองแล้ว <strong>ตรวจ Staging ให้ผ่านก่อน</strong> จึงทำแบบเดียวกันบน Production โดยใช้ <code class="inline-code">production.env</code></p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ไม่มีบรรทัด obtained</strong> — ดู <code class="inline-code">docker compose logs web</code> ถ้าพบ <code class="inline-code">no such host</code> ให้ตรวจ <code class="inline-code">DNS_IP</code> และ Record ใน DNS ถ้าหมดเวลาให้ตรวจว่าเครื่อง tools เปิดอยู่</li>
                                <li><strong>เปิดเครื่องใหม่ครั้งหน้า</strong> — เปิด tools ก่อนเสมอ เพราะใบรับรองภายในมีอายุเพียง 12 ชั่วโมงและต้องต่ออายุผ่าน tools</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 9</div>
                    <div class="step-detail">
                        <strong>ตรวจรับเหมือนผู้ใช้ และพิสูจน์กับดัก (20 นาที)</strong>
                        <p>บน PC ให้เครื่องรู้จักชื่อของทีม โดยเปิด Notepad แบบ Run as administrator แล้วเพิ่มบรรทัดจากแท็บ <strong>hosts (Windows)</strong> จากนั้น:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd app
curl.exe --ssl-no-revoke --cacert team-root.crt https://staging.team1.vecskill.ovec
curl.exe --ssl-no-revoke --cacert team-root.crt https://app.team1.vecskill.ovec
curl.exe https://app.team1.vecskill.ovec</pre>
</div>
                        <p>สองคำสั่งแรกต้องได้ <code class="inline-code">Name: staging</code> และ <code class="inline-code">Name: production</code> คำสั่งที่สามต้อง<strong>ไม่ผ่าน</strong> เพราะเครื่องไม่รู้จัก CA ของเรา (<code class="inline-code">--ssl-no-revoke</code> ใช้เพราะ CA ภายในไม่มีบริการตรวจการเพิกถอน แต่ยังตรวจว่าใครเป็นผู้ออกใบรับรองตามเดิม)</p>
                        <p><strong>พิสูจน์ว่า Docker ข้าม UFW</strong> บน staging ซึ่งไม่ได้อนุญาตพอร์ต 8081:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง staging</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker run -d --name demo -p 8081:80 traefik/whoami:v1.12.0
sudo ufw status</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>curl.exe -m 5 http://10.20.30.12:8081</pre>
</div>
                        <p>เข้าได้ทั้งที่ UFW ไม่ได้เปิด ลบแล้วลองใหม่โดยระบุ <code class="inline-code">127.0.0.1</code> แล้วสั่งจาก PC อีกครั้ง คราวนี้ต้องเข้าไม่ได้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง staging</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker rm -f demo
docker run -d --name demo -p 127.0.0.1:8081:80 traefik/whoami:v1.12.0
curl http://127.0.0.1:8081</pre>
</div>
                        <p>ทดสอบเสร็จแล้วลบทิ้งด้วย <code class="inline-code">docker rm -f demo</code></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 10</div>
                    <div class="step-detail">
                        <strong>บันทึก เก็บ Snapshot และเก็บกวาด (10 นาที)</strong>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li>เก็บโฟลเดอร์ <code class="inline-code">infra</code> และ <code class="inline-code">app</code> ใน Project ของทีม ไฟล์ <code class="inline-code">.env</code> ของวันนี้ไม่มีรหัสผ่านจึงเก็บได้ แต่<strong>ห้ามใส่รหัสผ่านหรือกุญแจส่วนตัว</strong></li>
                            <li>ปิดเครื่องแล้วทำ Snapshot ชื่อ <code class="inline-code">unit02-baseline</code> ทั้ง 3 เครื่อง</li>
                            <li>บน PC ที่ใช้ร่วมกัน ลบบรรทัดของทีมออกจากไฟล์ <code class="inline-code">hosts</code> และเก็บกุญแจส่วนตัวไว้กับตนเอง ไม่ทิ้งไว้ในเครื่อง</li>
                        </ul>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="46%">ที่ทำวันนี้</th><th>ชื่อที่พบบน Cloud</th></tr>
                    <tr><td><code class="inline-code">vmbr</code> / <code class="inline-code">VMnet</code></td><td>VPC และ Subnet</td></tr>
                    <tr><td>UFW</td><td>Security Group</td></tr>
                    <tr><td>Technitium DNS</td><td>Private DNS Zone</td></tr>
                    <tr><td>Caddy CA</td><td>Private CA</td></tr>
                    <tr><td>เครื่อง tools เป็นทางผ่าน</td><td>Bastion host</td></tr>
                </table>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทดสอบใน Staging ผ่านแล้ว แต่ Production พัง ควรสงสัยอะไรก่อน</summary><p style="margin:8px 0 0;">ความต่างของสองเครื่อง เช่น รุ่นของ OS หรือ Docker, ค่าตั้ง, ขนาดข้อมูล และสิทธิ์ ยิ่งเหมือนกันมาก ผลทดสอบยิ่งเชื่อได้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ฐานข้อมูลอยู่ใน Private IP แล้ว ยังต้องตั้งรหัสผ่านและ Firewall ไหม</summary><p style="margin:8px 0 0;">ต้อง เพราะเครื่องอื่นในวงอาจถูกเจาะหรือมีคนในทำผิดพลาด การอยู่วงเดียวกันไม่ใช่การยืนยันตัวตน</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">UFW ไม่ได้เปิดพอร์ต 8081 แต่เพื่อนยังเข้าได้ เพราะอะไร</summary><p style="margin:8px 0 0;">พอร์ตนั้นเปิดโดย Docker ซึ่งจัดเส้นทางก่อนถึงกฎของ UFW แก้โดยไม่เปิดพอร์ตนั้น หรือผูกกับ 127.0.0.1 แล้วให้ Reverse Proxy เป็นทางเข้า</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">เพื่อนแนะนำให้ใช้ <code class="inline-code">curl -k</code> เมื่อใบรับรองไม่ผ่าน ควรทำไหม</summary><p style="margin:8px 0 0;">ไม่ควร เพราะเป็นการเลิกตรวจว่าคุยกับเครื่องตัวจริง ควรระบุ Root CA ของทีมแทน</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">เครื่อง tools ดับ ผู้ใช้จะเปิด Production ได้ไหม</summary><p style="margin:8px 0 0;">แอปยังทำงาน แต่ผู้ใช้ที่พึ่ง DNS ของทีมจะหาชื่อไม่พบ และใบรับรองจะต่ออายุไม่ได้ เครื่อง tools จึงเป็นจุดล้มเหลวจุดเดียว ระบบจริงจึงมี DNS อย่างน้อย 2 เครื่อง</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">มี Snapshot ทุกวันแล้ว ยังต้องมี Backup ไหม</summary><p style="margin:8px 0 0;">ต้องมี เพราะ Snapshot มักอยู่ในที่เดียวกับ VM ถ้าดิสก์ของเครื่องแม่พังจะหายไปพร้อมกัน</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 2: ระบบ 3 เครื่องของทีม</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานทีม ส่งใน Project ของทีมก่อนเรียนสัปดาห์ที่ 3:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>ผังเครือข่าย</strong>พร้อมตารางกฎ Firewall และเหตุผลของทุกกฎ</li>
                    <li><strong>ไฟล์ใน <code class="inline-code">infra</code> และ <code class="inline-code">app</code></strong> ที่ใช้งานจริง ไม่มีรหัสผ่านหรือกุญแจส่วนตัว</li>
                    <li><strong>หลักฐานการตรวจรับ 5 ข้อ:</strong> HTTPS ของ Staging, HTTPS ของ Production, SSH ตรงเข้า Production ไม่ได้, เข้าผ่าน tools ได้ และ <code class="inline-code">sshd -T</code> แสดงว่าปิดรหัสผ่านแล้ว</li>
                    <li><strong>รายบุคคล:</strong> บันทึกปัญหา 1 เรื่องที่พบ บอกว่าอยู่ชั้นใด รู้ได้อย่างไร และแก้อย่างไร (5–8 บรรทัด)</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 10 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• ผังและกฎ Firewall ถูกต้อง เปิดเท่าที่จำเป็นและมีเหตุผล (3 คะแนน)</li>
                    <li>• ระบบใช้งานได้ตามหลักฐานตรวจรับครบ 5 ข้อ (4 คะแนน)</li>
                    <li>• ไฟล์ตั้งค่าเป็นระเบียบ Staging กับ Production ต่างกันเฉพาะ .env (1 คะแนน)</li>
                    <li>• บันทึกรายบุคคลไล่หาสาเหตุอย่างเป็นลำดับ (2 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="assets/js/env-practice.js?v=<?php echo filemtime(__DIR__ . "/assets/js/env-practice.js"); ?>"></script>
</body>

</html>
