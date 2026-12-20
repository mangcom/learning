<?php
$base_dir = "../";
$active_nav = "server";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 5: การควบคุมระยะไกลและ Firewall</title>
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
            <h2>หน่วยที่ 5: การควบคุมระยะไกลและ Firewall</h2>
            <p>สัปดาห์ที่ 5 | เวลาเรียน 5 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>กุญแจแทนรหัสผ่าน</strong> กุญแจส่วนตัวไม่ออกจากเครื่องเรา ส่วน .pub แจกได้</p>
                    <p><strong>ปฏิเสธไว้ก่อน เปิดเฉพาะที่ใช้</strong> ทุกพอร์ตที่เปิดต้องตอบได้ว่าเปิดให้ใคร</p>
                    <p><strong>เตรียมทางกลับก่อนแก้</strong> เปิดหน้าจอ VMware ค้างไว้ และทดสอบด้วยหน้าต่างใหม่ก่อนปิดหน้าต่างเดิม</p>
                </div>
            </section>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายการยืนยันตัวตนด้วยกุญแจและหน้าที่ของ Fingerprint ได้<br>2. อธิบายค่าตั้งของ SSH ที่ลดความเสี่ยงและลำดับการอ่านไฟล์ได้<br>3. อธิบายพอร์ตและหลักปฏิเสธไว้ก่อนของ Firewall ได้<br>4. อธิบายการทำงานของ Fail2ban ได้<br>5. อธิบายหน้าที่ของ Jump Server และเหตุผลที่กุญแจส่วนตัวไม่อยู่บนเครื่องประตูได้<br>6. แยกสาเหตุจากข้อความ timed out, refused และ Permission denied ได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. สร้างกุญแจ SSH บน Windows และเข้าเครื่องแม่ข่ายได้<br>2. ปิดการเข้าด้วยรหัสผ่านโดยไม่ทำให้เข้าเครื่องไม่ได้<br>3. ตั้งกฎ UFW ตามตารางพอร์ต และตั้ง Fail2ban ได้<br>4. ส่งไฟล์ด้วย scp, sftp และเปิด SSH Tunnel ได้<br>5. ตั้งค่าและใช้ Jump Server ด้วย ssh -J และ ProxyJump ได้<br>6. หาสาเหตุและแก้เมื่อเข้า SSH ไม่ได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. เก็บกุญแจส่วนตัวเป็นความลับและไม่ใช้ร่วมกัน<br>2. ทดสอบการโจมตีเฉพาะเครื่องของตนเอง</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 5</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-5-1">เรื่องที่ 5.1: SSH และกุญแจของเครื่อง</a></li>
                    <li><a href="#topic-5-2">เรื่องที่ 5.2: กุญแจส่วนตัวและกุญแจสาธารณะ</a></li>
                    <li><a href="#topic-5-3">เรื่องที่ 5.3: ลดช่องทางโจมตี SSH</a></li>
                    <li><a href="#topic-5-4">เรื่องที่ 5.4: พอร์ตและ Firewall</a></li>
                    <li><a href="#topic-5-5">เรื่องที่ 5.5: Fail2ban และการอ่านอาการ</a></li>
                    <li><a href="#topic-5-6">เรื่องที่ 5.6: SSH Tunnel</a></li>
                    <li><a href="#topic-5-7">เรื่องที่ 5.7: Jump Server: ประตูเดียวสู่เครื่องข้างใน</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: เข้าถึง server01 อย่างปลอดภัย (8 ขั้นตอน)</a></li>
                    <li><a href="#review">คำถามทบทวน</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>หน่วยนี้มี<strong>แบบฝึก 3 ชุด</strong>ในหน้าเว็บ: กุญแจใดให้ใครได้, ลำดับกฎ UFW และอาการเมื่อเข้าไม่ได้ <strong>ทายก่อน</strong>แล้วค่อยกดดูคำตอบ เรื่องที่ 5.7 มี<strong>ภาพเคลื่อนไหว</strong>และอธิบาย <strong>Jump Server ทีละคำสั่งและพารามิเตอร์</strong> และกลับมาลงมือทำได้เมื่อมี client01 ในหน่วยที่ 6</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <h4 class="topic-title" id="topic-5-1">เรื่องที่ 5.1: SSH และกุญแจของเครื่อง</h4>
                <p><strong>SSH (Secure Shell)</strong> ใช้สั่งงานเครื่องแม่ข่ายจากระยะไกลโดยเข้ารหัสทุกอย่างที่ส่งผ่านเครือข่าย ใช้พอร์ต 22 และใช้ส่งไฟล์ได้ด้วย ต่างจาก Telnet รุ่นเก่าที่ส่งรหัสผ่านเป็นข้อความธรรมดา</p>
                <p>ครั้งแรกที่เข้า SSH จะแสดง <strong>Fingerprint</strong> ของเครื่องแม่ข่ายให้ยืนยัน เพื่อให้แน่ใจว่าเป็นเครื่องจริง ไม่ใช่ผู้ดักกลาง เมื่อตอบ yes เครื่องเราจะจำไว้ใน <code class="inline-code">known_hosts</code> ครั้งต่อไปถ้ากุญแจไม่ตรงจะเตือนและไม่ยอมให้เข้า</p>
                <h4 class="topic-title" id="topic-5-2">เรื่องที่ 5.2: กุญแจส่วนตัวและกุญแจสาธารณะ</h4>
                <p>รหัสผ่านเดาได้และถูกลองได้ตลอดเวลา ส่วน<strong>กุญแจ SSH</strong> เป็นคู่: กุญแจสาธารณะเปรียบเหมือนแม่กุญแจที่แจกไปติดได้ทุกประตู กุญแจส่วนตัวคือลูกกุญแจที่มีดอกเดียวและอยู่กับเรา:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit5-key.svg" alt="Windows มีกุญแจส่วนตัวและสาธารณะ server01 มี authorized_keys เครื่องเราส่งลายเซ็นที่ทำด้วยกุญแจส่วนตัว server01 ตรวจด้วยกุญแจสาธารณะแล้วให้เข้า" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 5.1:</strong> เครื่องแม่ข่ายเก็บเฉพาะกุญแจสาธารณะ
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>ใช้ชนิด <strong>Ed25519</strong> ซึ่งสั้นและปลอดภัย ตั้ง<strong>รหัสปลดล็อก (Passphrase)</strong> ให้กุญแจส่วนตัวด้วย ถ้าไฟล์หลุดไปผู้อื่นจะยังใช้ไม่ได้ทันที</p>
                <div id="key-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-5-3">เรื่องที่ 5.3: ลดช่องทางโจมตี SSH</h4>
                <p>เครื่องที่เปิด SSH สู่อินเทอร์เน็ตจะถูกโปรแกรมอัตโนมัติลองรหัสผ่านตลอดวัน ตั้งค่าให้เดาไม่ได้ตั้งแต่ต้น:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="36%">ตั้งค่า</th><th>ผล</th></tr>
                    <tr><td><code class="inline-code">PasswordAuthentication no</code></td><td>เดารหัสผ่านไม่ได้อีก ต้องมีกุญแจเท่านั้น</td></tr>
                    <tr><td><code class="inline-code">PermitRootLogin no</code></td><td>ไม่มีใครเข้าเป็น root ตรง ๆ ต้องเข้าด้วยบัญชีตนเองแล้วใช้ sudo</td></tr>
                    <tr><td><code class="inline-code">AllowGroups sudo it</code></td><td>เฉพาะผู้ดูแลและฝ่าย IT เข้าได้ บัญชีฝ่ายอื่นเข้า SSH ไม่ได้</td></tr>
                    <tr><td><code class="inline-code">MaxAuthTries 3</code></td><td>ตัดการเชื่อมต่อเมื่อยืนยันตัวตนผิดเกินกำหนด</td></tr>
                </table>
                <p><strong>ค่าแรกที่อ่านพบมีผล</strong> Ubuntu อ่านไฟล์ใน <code class="inline-code">/etc/ssh/sshd_config.d/</code> ตามลำดับชื่อก่อนไฟล์หลัก ตัวติดตั้งสร้าง <code class="inline-code">50-cloud-init.conf</code> ซึ่งเปิดรหัสผ่านไว้ ไฟล์ของเราจึงต้องมีเลขน้อยกว่า 50</p>
                <p>การย้าย SSH ไปพอร์ตอื่นลดเพียงจำนวน Log จากโปรแกรมสุ่ม ไม่ได้ทำให้ปลอดภัยขึ้น เพราะสแกนหาพอร์ตใหม่ได้ในไม่กี่วินาที บทเรียนนี้จึงใช้พอร์ต 22 ต่อไป</p>
                <h4 class="topic-title" id="topic-5-4">เรื่องที่ 5.4: พอร์ตและ Firewall</h4>
                <p>หนึ่งเครื่องมีหนึ่ง IP แต่มีหลายบริการ <strong>พอร์ต</strong>บอกว่าข้อมูลเป็นของบริการใด:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="36%">พอร์ต</th><th>บริการ</th></tr>
                    <tr><td>22/tcp</td><td>SSH, SFTP</td></tr>
                    <tr><td>53/udp และ tcp</td><td>DNS</td></tr>
                    <tr><td>67/udp</td><td>DHCP</td></tr>
                    <tr><td>80/tcp, 443/tcp</td><td>HTTP, HTTPS</td></tr>
                    <tr><td>445/tcp</td><td>แชร์ไฟล์ Samba</td></tr>
                    <tr><td>3306/tcp, 5432/tcp</td><td>MariaDB, PostgreSQL</td></tr>
                </table>
                <p><strong>Firewall</strong> ตัดสินว่าข้อมูลใดเข้าเครื่องได้ หลักคือ<strong>ปฏิเสธไว้ก่อน แล้วเปิดเฉพาะที่ใช้</strong> Ubuntu มี <strong>UFW</strong> ซึ่งเขียนกฎให้ระบบกรองใน Kernel อีกต่อหนึ่ง กฎอ่านจากบนลงล่าง และใช้ข้อแรกที่ตรง:</p>
                <div id="ufw-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <div style="border:1px solid #a5b4fc; border-left:5px solid #4338ca; border-radius:6px; background:#eef2ff; padding:12px 16px; margin:16px 0;">
                <p style="margin:0 0 6px;"><strong>🌐 Private กับ Public IP: ใครเข้าถึงพอร์ตของเราได้</strong></p>
                <p>server01 ในแล็บใช้ 172.16.3.10 ซึ่งเป็น Private คนจากอินเทอร์เน็ตจึงเข้ามาตรง ๆ ไม่ได้ แต่ถ้าเช่าเครื่องบน Cloud ที่มี <strong>Public IP ทุกพอร์ตที่เปิดจะถูกทั้งโลกลองทันที</strong> ต้องตั้งกุญแจและ UFW ให้เสร็จก่อนเปิดบริการอื่น</p>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>กฎ <code class="inline-code">from 172.16.3.0/24</code> ใช้ได้เฉพาะคนในวงเดียวกัน</strong> ถ้าเครื่องอยู่บนอินเทอร์เน็ต ต้นทางที่เห็นคือ Public IP ของผู้ใช้ ต้องเขียนกฎด้วย IP นั้น</li>
                            <li><strong>คนทั้งองค์กรออกด้วย Public IP เดียวกัน</strong> Fail2ban แบนหนึ่งคนที่กรอกผิด เท่ากับแบนทั้งองค์กร ใส่ IP ขององค์กรไว้ใน <code class="inline-code">ignoreip</code> ได้</li>
                        </ul>
                <p style="margin:6px 0 0; font-size:0.9rem;">ทบทวน: <a href="unit4.php#topic-4-7">เรื่องที่ 4.7 Private IP กับ Public IP</a></p>
                </div>
                <h4 class="topic-title" id="topic-5-5">เรื่องที่ 5.5: Fail2ban และการอ่านอาการ</h4>
                <p><strong>Fail2ban</strong> อ่าน Log แล้วแบน IP ที่ยืนยันตัวตนผิดซ้ำภายในเวลาที่กำหนด ค่าตั้งต้นของ Ubuntu คือผิด 5 ครั้งใน 10 นาที แบน 10 นาที เป็นชั้นเสริม ไม่ใช่สิ่งทดแทนการปิดรหัสผ่าน:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit5-gates.svg" alt="สี่ด่าน Fail2ban ได้ Connection refused, UFW ได้ Connection timed out, ไม่มีโปรแกรมรอรับได้ Connection refused, sshd ปฏิเสธได้ Permission denied" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 5.2:</strong> ข้อความผิดพลาดบอกว่าติดที่ด่านใด
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <div id="symptom-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-5-6">เรื่องที่ 5.6: SSH Tunnel</h4>
                <p>หน้าเว็บดูแลระบบอย่าง Cockpit ไม่ควรเปิดให้ทุกคนเห็น <strong>Tunnel</strong> ส่งการเชื่อมต่อผ่านท่อ SSH ที่มีอยู่แล้ว:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit5-tunnel.svg" alt="เบราว์เซอร์เปิด localhost:9090 บน Windows ผ่านท่อ SSH พอร์ต 22 ไปถึง Cockpit ที่ localhost:9090 ของ server01" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 5.3:</strong> พอร์ต 9090 ปิดจากภายนอก
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=ssh&amp;f=9" target="_blank" rel="noopener">SSH Port Forwarding จาก server-world.info</a> (ภาษาอังกฤษ)</p>
                <h4 class="topic-title" id="topic-5-7">เรื่องที่ 5.7: Jump Server: ประตูเดียวสู่เครื่องข้างใน</h4>
                <p><strong>Jump Server</strong> (หรือ Bastion Host) คือเครื่องเดียวที่เปิด SSH ให้ภายนอก เครื่องอื่นอยู่วงในและรับ SSH จากเครื่องนี้เท่านั้น จึงมีประตูเดียวที่ต้องเฝ้า ปิดสิทธิ์ และดู Log ในบทเรียนนี้ server01 มีการ์ดทั้งสองวง จึงใช้เป็นประตูสู่วง LAB:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit5-jump.svg" alt="Windows เข้า server01 ด้วย SSH ชั้นที่ 1 แล้ว server01 ส่งต่อ TCP ไปพอร์ต 22 ของ client01 โดย SSH ชั้นที่ 2 เข้ารหัสจาก Windows ถึง client01 ส่วนการเข้า client01 ตรงหมดเวลา" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 5.4:</strong> Jump Server ส่งต่อข้อมูลที่ตนเองอ่านไม่ได้
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>กดดูทีละขั้นว่าคำสั่งเดียวทำอะไรกับเครื่องใดบ้าง ปุ่มสามปุ่มสุดท้ายคือกรณีที่เข้าไม่ได้:</p>
                <div id="jump-animation"><p>ภาพเคลื่อนไหวนี้ต้องเปิด JavaScript</p></div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="34%">วิธี</th><th>กุญแจส่วนตัวอยู่ที่ใด</th><th>สรุป</th></tr>
                    <tr><td>เข้า server01 แล้วพิมพ์ <code class="inline-code">ssh client01</code> ต่อ</td><td>ต้องวางกุญแจส่วนตัวไว้บน server01 ใครยึดเครื่องนี้ได้จะได้กุญแจไปด้วย</td><td>ไม่ควรใช้</td></tr>
                    <tr><td><code class="inline-code">ssh -J server01 ...</code></td><td>กุญแจอยู่บน Windows ที่เดียว server01 ส่งต่อข้อมูลที่เข้ารหัสแล้ว</td><td><strong>ใช้วิธีนี้</strong></td></tr>
                </table>
                <p><strong>ลองทำจริงหลังหน่วยที่ 6</strong> เพราะต้องมี client01 ที่ <code class="inline-code">192.168.10.50</code> ก่อน สัปดาห์นี้อ่านให้เข้าใจคำสั่งได้เลย ทุกส่วนด้านล่างกดเปิดดูคำอธิบายทีละพารามิเตอร์ได้</p>
                <h5 style="margin:22px 0 8px; font-size:1.05rem;">ส่วนที่ 1: คำสั่งบนเครื่องของเรา</h5>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh -J sysadmin@172.16.3.10 sysadmin@192.168.10.50</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="36%">ส่วนของคำสั่ง</th><th>ทำหน้าที่</th></tr>
                    <tr><td><code class="inline-code">ssh</code></td><td>เปิดการเชื่อมต่อ SSH</td></tr>
                    <tr><td><code class="inline-code">-J sysadmin@172.16.3.10</code></td><td>กระโดดผ่านเครื่องนี้ก่อน ชื่อผู้ใช้ตรงนี้คือบัญชี<strong>บน server01</strong></td></tr>
                    <tr><td><code class="inline-code">sysadmin@192.168.10.50</code></td><td>ปลายทางจริง ชื่อผู้ใช้ตรงนี้คือบัญชี<strong>บน client01</strong> ใช้ IP ที่ <strong>server01 มองเห็น</strong> ไม่ใช่ที่ Windows มองเห็น</td></tr>
                </table>
                <p>ครั้งแรกจะถามยืนยัน Fingerprint สองครั้ง ครั้งละเครื่อง และถาม Passphrase ของกุญแจสองครั้งเพราะยืนยันตัวตนสองเครื่อง คำสั่งและตัวเลือกที่ใช้คู่กัน:</p>
                <p><button type="button" class="cfg-all" style="padding:6px 14px; border:1px solid #94a3b8; border-radius:6px; background:#f8fafc; cursor:pointer; font:inherit;" onclick="var d=[].slice.call(this.closest('section').querySelectorAll('details.cfg-param')),o=d.some(function(x){return !x.open});d.forEach(function(x){x.open=o});[].forEach.call(this.closest('section').querySelectorAll('.cfg-all'),function(b){b.textContent=o?'ปิดคำอธิบายทั้งหมด':'เปิดคำอธิบายทั้งหมด'})">เปิดคำอธิบายทั้งหมด</button></p>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">ssh -J</code></strong> &nbsp;ระบุเครื่องที่กระโดดผ่าน</span></summary>
                <div style="padding:10px 14px;">
                <p>J ตัวใหญ่ มาจาก Jump ไม่ต้องติดตั้งอะไรเพิ่มบน server01</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">-J server01</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">-J server01</code></td><td>ใช้ชื่อย่อจากไฟล์ <code class="inline-code">config</code></td></tr>
                    <tr><td><code class="inline-code">-J user@host</code></td><td>ระบุผู้ใช้ของเครื่องประตู ถ้าไม่ใส่จะใช้ชื่อผู้ใช้ของ Windows</td></tr>
                    <tr><td><code class="inline-code">-J user@host:2222</code></td><td>เครื่องประตูใช้พอร์ตอื่นที่ไม่ใช่ 22</td></tr>
                    <tr><td><code class="inline-code">-J gate1,gate2</code></td><td>ผ่านหลายประตูตามลำดับจากซ้ายไปขวา คั่นด้วยจุลภาค ห้ามเว้นวรรค</td></tr>
                </table>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">-i, -p, -o</code></strong> &nbsp;ตัวเลือกเหล่านี้ใช้กับปลายทางเท่านั้น</span></summary>
                <div style="padding:10px 14px;">
                <p>เป็นจุดที่ผิดบ่อยที่สุด ตัวเลือกที่พิมพ์บนบรรทัดคำสั่งจะไม่ถูกส่งต่อให้เครื่องประตู ถ้าเครื่องประตูต้องใช้กุญแจหรือพอร์ตเฉพาะ ให้เขียนใน <code class="inline-code">config</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">-i ไฟล์กุญแจ</code></td><td>เลือกกุญแจส่วนตัวสำหรับ<strong>ปลายทาง</strong></td></tr>
                    <tr><td><code class="inline-code">-p 2222</code></td><td>พอร์ตของ<strong>ปลายทาง</strong> พอร์ตของประตูให้ใส่หลัง <code class="inline-code">:</code> ใน <code class="inline-code">-J</code></td></tr>
                    <tr><td><code class="inline-code">-o ชื่อ=ค่า</code></td><td>ใส่ค่าใดก็ได้ที่เขียนใน <code class="inline-code">config</code> ได้ เช่น <code class="inline-code">-o ConnectTimeout=5</code></td></tr>
                    <tr><td><code class="inline-code">-F ไฟล์</code></td><td>ใช้ไฟล์ <code class="inline-code">config</code> อื่น ตัวนี้ถูกส่งต่อให้เครื่องประตูด้วย</td></tr>
                </table>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">scp -J, sftp -J</code></strong> &nbsp;ส่งไฟล์ผ่านประตู</span></summary>
                <div style="padding:10px 14px;">
                <p>ไฟล์ไหลผ่าน server01 แต่ไม่ได้ถูกเก็บไว้ที่นั่น</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">scp -J server01 report.txt sysadmin@192.168.10.50:</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">-J</code></td><td>เหมือนของ <code class="inline-code">ssh</code> ทุกอย่าง</td></tr>
                    <tr><td><code class="inline-code">-r</code></td><td>ส่งทั้งโฟลเดอร์</td></tr>
                    <tr><td><code class="inline-code">เครื่อง:</code></td><td>เครื่องหมาย <code class="inline-code">:</code> ท้ายชื่อคือบ้านของผู้ใช้ ถ้าลืมใส่ scp จะคัดลอกเป็นไฟล์ชื่อนั้นบนเครื่องเราแทน</td></tr>
                    <tr><td><code class="inline-code">-P 2222</code></td><td>พอร์ตของ scp และ sftp ใช้ <strong>P ตัวใหญ่</strong> ต่างจาก ssh</td></tr>
                </table>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">-N -L</code></strong> &nbsp;เปิดเว็บของเครื่องข้างในผ่านประตู</span></summary>
                <div style="padding:10px 14px;">
                <p>ใช้ร่วมกับ <code class="inline-code">-J</code> ได้ เปิด <code class="inline-code">http://localhost:8000</code> บน Windows จะไปถึงพอร์ต 8000 ของ client01</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">ssh -J server01 -N -L 8000:localhost:8000 sysadmin@192.168.10.50</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">-N</code></td><td>เปิดท่ออย่างเดียว ไม่เปิด Shell</td></tr>
                    <tr><td><code class="inline-code">8000</code> ตัวแรก</td><td>พอร์ตบน Windows</td></tr>
                    <tr><td><code class="inline-code">localhost:8000</code></td><td>ปลายทาง<strong>เมื่อมองจาก client01</strong> localhost จึงหมายถึง client01 เอง</td></tr>
                </table>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">-W</code></strong> &nbsp;สิ่งที่ -J ทำให้เบื้องหลัง</span></summary>
                <div style="padding:10px 14px;">
                <p><code class="inline-code">-J</code> เป็นรูปสั้น ssh จะเปิดตัวเองอีกตัวไปที่เครื่องประตูด้วย <code class="inline-code">-W</code> เห็นได้เมื่อใส่ <code class="inline-code">-v</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">-W 192.168.10.50:22</code></td><td>ให้เครื่องประตูต่อ TCP ไปที่นี่ แล้วส่งข้อมูลผ่านมา</td></tr>
                    <tr><td><code class="inline-code">-W %h:%p</code></td><td><code class="inline-code">%h</code> คือชื่อปลายทาง <code class="inline-code">%p</code> คือพอร์ต ssh เติมให้เอง</td></tr>
                </table>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">-A</code></strong> &nbsp;ส่งต่อ ssh-agent: ไม่ใช้กับ Jump Server</span></summary>
                <div style="padding:10px 14px;">
                <p>Agent Forwarding ทำให้เครื่องประตูขอให้เครื่องเราเซ็นชื่อแทนได้ ถ้าเครื่องประตูถูกยึด ผู้บุกรุกจะใช้กุญแจของเราเข้าเครื่องอื่นได้ระหว่างที่เราเชื่อมต่ออยู่ <code class="inline-code">-J</code> ไม่ต้องใช้ตัวนี้</p>
                <p><strong>ในแล็บใช้:</strong> ไม่ใช้</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">-A</code></td><td>เปิดการส่งต่อ ssh-agent</td></tr>
                    <tr><td><code class="inline-code">-a</code></td><td>ปิด ซึ่งเป็นค่าตั้งต้นอยู่แล้ว</td></tr>
                </table>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">-v, -G</code></strong> &nbsp;ดูว่าติดที่ชั้นใด</span></summary>
                <div style="padding:10px 14px;">
                <p>ใช้ก่อนเดาว่าค่าใดผิด</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">ssh -v client01</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">-v</code></td><td>แสดงทีละขั้น มองหา <code class="inline-code">Authenticated to</code> ต้องมีสองบรรทัด ถ้ามีบรรทัดเดียวคือติดที่ปลายทาง</td></tr>
                    <tr><td><code class="inline-code">-vv</code>, <code class="inline-code">-vvv</code></td><td>ละเอียดขึ้น</td></tr>
                    <tr><td><code class="inline-code">-G</code></td><td>แสดงค่าที่จะใช้จริงหลังรวม <code class="inline-code">config</code> แล้ว โดยไม่เชื่อมต่อ</td></tr>
                </table>
                </div>
                </details>
                <h5 style="margin:22px 0 8px; font-size:1.05rem;">ส่วนที่ 2: เขียนใน config ให้เหลือคำสั่งสั้น</h5>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">C:\Users\ชื่อ\.ssh\config</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Host server01
    HostName 172.16.3.10
    User sysadmin
    IdentityFile ~/.ssh/id_ed25519

Host client01
    HostName 192.168.10.50
    User sysadmin
    IdentityFile ~/.ssh/id_ed25519
    ProxyJump server01</pre>
</div>
                <p>หลังจากนี้ใช้ <code class="inline-code">ssh client01</code>, <code class="inline-code">scp ไฟล์ client01:</code> และ <code class="inline-code">sftp client01</code> ได้เหมือนต่อตรง:</p>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">Host</code></strong> &nbsp;ชื่อย่อที่พิมพ์หลัง ssh</span></summary>
                <div style="padding:10px 14px;">
                <p>ค่าที่ย่อหน้าอยู่ใต้ <code class="inline-code">Host</code> ใช้เฉพาะเมื่อพิมพ์ชื่อตรงกัน ssh อ่านจากบนลงล่างและใช้<strong>ค่าแรกที่พบ</strong> จึงวางส่วนเฉพาะไว้บน ส่วนทั่วไปไว้ล่าง</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">Host client01</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">Host client01</code></td><td>ตรงกับชื่อนี้ชื่อเดียว</td></tr>
                    <tr><td><code class="inline-code">Host 192.168.10.*</code></td><td>ตรงกับทุก IP ในวง LAB ใส่ <code class="inline-code">ProxyJump server01</code> ครั้งเดียวได้ทั้งวง</td></tr>
                    <tr><td><code class="inline-code">Host *</code></td><td>ใช้กับทุกเครื่อง ให้อยู่ท้ายไฟล์</td></tr>
                </table>
                <p>⚠️ <code class="inline-code">ssh 192.168.10.50</code> ไม่ตรงกับ <code class="inline-code">Host client01</code> เพราะเทียบกับสิ่งที่พิมพ์ ไม่ได้เทียบกับ HostName</p>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">HostName</code></strong> &nbsp;ที่อยู่จริงของเครื่อง</span></summary>
                <div style="padding:10px 14px;">
                <p>เมื่อมี ProxyJump <strong>เครื่องประตูเป็นผู้หาที่อยู่นี้</strong> ไม่ใช่ Windows</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">192.168.10.50</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">192.168.10.50</code></td><td>IP ในวงที่เครื่องประตูเข้าถึงได้</td></tr>
                    <tr><td><code class="inline-code">client01.vecskill.ovec</code></td><td>ชื่อจาก DNS ในหน่วยที่ 7 ใช้ได้แม้ Windows จะไม่รู้จักชื่อนี้</td></tr>
                </table>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">User</code></strong> &nbsp;บัญชีบนเครื่องนั้น</span></summary>
                <div style="padding:10px 14px;">
                <p>แต่ละ <code class="inline-code">Host</code> มีของตนเอง เครื่องประตูและปลายทางใช้คนละบัญชีได้</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">sysadmin</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">User vendor</code></td><td>เข้าด้วยบัญชี vendor</td></tr>
                    <tr><td>ไม่ใส่</td><td>ใช้ชื่อผู้ใช้ของ Windows ซึ่งมักไม่มีบน Linux จึงได้ <code class="inline-code">Permission denied</code></td></tr>
                </table>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">IdentityFile</code></strong> &nbsp;กุญแจส่วนตัวที่ใช้</span></summary>
                <div style="padding:10px 14px;">
                <p><code class="inline-code">~</code> คือ <code class="inline-code">C:\Users\ชื่อ</code> ไฟล์ต้องอยู่บนเครื่องเรา ไม่ใช่บนเครื่องประตู</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">~/.ssh/id_ed25519</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">~/.ssh/id_ed25519</code></td><td>กุญแจหลักของเรา เป็นชื่อที่ ssh ลองเองอยู่แล้ว</td></tr>
                    <tr><td><code class="inline-code">~/.ssh/vendor</code></td><td>กุญแจชื่ออื่น ต้องระบุจึงจะถูกใช้</td></tr>
                </table>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">IdentitiesOnly</code></strong> &nbsp;ใช้เฉพาะกุญแจที่ระบุ</span></summary>
                <div style="padding:10px 14px;">
                <p>ถ้ามีกุญแจหลายดอกใน ssh-agent ssh จะลองทีละดอก server01 ตั้ง <code class="inline-code">MaxAuthTries 3</code> จึงอาจถูกตัดก่อนถึงดอกที่ถูก</p>
                <p><strong>ในแล็บใช้:</strong> ไม่ใช้ใน sysadmin แต่ใช้ในส่วนที่ 5</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">yes</code></td><td>ลองเฉพาะดอกใน <code class="inline-code">IdentityFile</code></td></tr>
                    <tr><td><code class="inline-code">no</code></td><td>ค่าตั้งต้น ลองกุญแจใน ssh-agent ด้วย</td></tr>
                </table>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">ProxyJump</code></strong> &nbsp;เหมือน -J แต่เขียนถาวร</span></summary>
                <div style="padding:10px 14px;">
                <p>ชื่อนี้ต้องเป็น <code class="inline-code">Host</code> อีกส่วนในไฟล์เดียวกัน ค่า User และกุญแจของเครื่องประตูจึงมาจากส่วนนั้น</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">server01</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">server01</code></td><td>ผ่านเครื่องเดียว</td></tr>
                    <tr><td><code class="inline-code">gate1,gate2</code></td><td>ผ่านหลายเครื่องตามลำดับ</td></tr>
                    <tr><td><code class="inline-code">none</code></td><td>ต่อตรง ใช้ยกเลิกค่าที่ได้จาก <code class="inline-code">Host *</code> หรือทดสอบว่าเข้าตรงได้หรือไม่ เช่น <code class="inline-code">ssh -o ProxyJump=none client01</code></td></tr>
                </table>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">ProxyCommand</code></strong> &nbsp;วิธีเก่าที่ยังพบในคู่มือ</span></summary>
                <div style="padding:10px 14px;">
                <p>ให้ผลเหมือน ProxyJump แต่ต้องเขียนคำสั่งเอง ถ้ามีทั้งสองตัว ตัวที่อ่านพบก่อนมีผล</p>
                <p><strong>ในแล็บใช้:</strong> ไม่ใช้</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">ssh -W %h:%p server01</code></td><td>เท่ากับ <code class="inline-code">ProxyJump server01</code></td></tr>
                </table>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">ServerAliveInterval</code></strong> &nbsp;กันหลุดเมื่อไม่ได้พิมพ์นาน</span></summary>
                <div style="padding:10px 14px;">
                <p>ส่งสัญญาณถามเครื่องปลายทางเป็นระยะ เพื่อไม่ให้อุปกรณ์กลางทางตัดการเชื่อมต่อที่เงียบ</p>
                <p><strong>ในแล็บใช้:</strong> ไม่ใส่ก็ได้</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">0</code></td><td>ค่าตั้งต้น ไม่ส่ง</td></tr>
                    <tr><td><code class="inline-code">60</code></td><td>เงียบครบ 60 วินาทีแล้วส่งหนึ่งครั้ง ถ้าไม่ตอบครบ <code class="inline-code">ServerAliveCountMax</code> ครั้ง (ค่าตั้งต้น 3) จะตัด</td></tr>
                </table>
                </div>
                </details>
                <h5 style="margin:22px 0 8px; font-size:1.05rem;">ส่วนที่ 3: เปิดบัญชีที่ผ่านประตูได้อย่างเดียว</h5>
                <p>sysadmin ใช้งาน server01 ได้เต็มที่อยู่แล้ว ส่วนคนอื่น เช่น <strong>ผู้รับจ้างที่ต้องดูแล client01</strong> ควรผ่านประตูได้แต่สั่งงาน server01 ไม่ได้ ผู้รับจ้างสร้างกุญแจเองแล้วส่งมาเฉพาะไฟล์ <code class="inline-code">.pub</code> ในที่นี้สมมติเป็นเครื่องเดียวกัน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh-keygen -t ed25519 -C "vendor-pc" -f $env:USERPROFILE\.ssh\vendor
scp $env:USERPROFILE\.ssh\vendor.pub server01:
scp $env:USERPROFILE\.ssh\vendor.pub client01:</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="36%">ส่วนของคำสั่ง</th><th>ทำหน้าที่</th></tr>
                    <tr><td><code class="inline-code">-t ed25519</code></td><td>ชนิดของกุญแจ</td></tr>
                    <tr><td><code class="inline-code">-C "vendor-pc"</code></td><td>หมายเหตุท้ายไฟล์ <code class="inline-code">.pub</code> บอกว่ากุญแจของใคร ไม่มีผลต่อการเข้า</td></tr>
                    <tr><td><code class="inline-code">-f ...\vendor</code></td><td>ชื่อไฟล์ ได้ <code class="inline-code">vendor</code> (ส่วนตัว) และ <code class="inline-code">vendor.pub</code> (สาธารณะ) ไม่ทับกุญแจเดิมของเรา</td></tr>
                </table>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo groupadd jumpusers
sudo adduser --disabled-password --gecos "Vendor" vendor
sudo usermod -aG jumpusers vendor
sudo install -d -m 700 -o vendor -g vendor /home/vendor/.ssh
sudo install -m 600 -o vendor -g vendor ~/vendor.pub /home/vendor/.ssh/authorized_keys</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="36%">ส่วนของคำสั่ง</th><th>ทำหน้าที่</th></tr>
                    <tr><td><code class="inline-code">groupadd jumpusers</code></td><td>สร้างกลุ่มของผู้ที่ผ่านประตูได้อย่างเดียว เพิ่มคนทีหลังไม่ต้องแก้ SSH อีก</td></tr>
                    <tr><td><code class="inline-code">adduser --disabled-password</code></td><td>สร้างบัญชีที่ไม่มีรหัสผ่าน เข้าได้ด้วยกุญแจเท่านั้น</td></tr>
                    <tr><td><code class="inline-code">--gecos "Vendor"</code></td><td>ใส่ชื่อเต็มไว้เลย จะได้ไม่ถามทีละข้อ</td></tr>
                    <tr><td><code class="inline-code">usermod -aG jumpusers</code></td><td><code class="inline-code">-G</code> กำหนดกลุ่มเสริม <code class="inline-code">-a</code> เพิ่มโดยไม่ลบกลุ่มเดิม ต้องใช้คู่กันเสมอ</td></tr>
                    <tr><td><code class="inline-code">install -d -m 700</code></td><td><code class="inline-code">-d</code> สร้างโฟลเดอร์ <code class="inline-code">-m</code> กำหนดสิทธิ์ในคำสั่งเดียว</td></tr>
                    <tr><td><code class="inline-code">-o vendor -g vendor</code></td><td>เจ้าของและกลุ่มของไฟล์ ถ้าเป็นของ root ผู้ใช้จะเข้าด้วยกุญแจไม่ได้</td></tr>
                    <tr><td><code class="inline-code">install -m 600 ต้นทาง ปลายทาง</code></td><td>ไม่มี <code class="inline-code">-d</code> คือคัดลอกไฟล์ ถ้ามีปลายทางอยู่แล้วจะ<strong>เขียนทับ</strong></td></tr>
                </table>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/ssh/sshd_config.d/20-jump.conf</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>AllowGroups jumpusers

Match Group jumpusers
    AllowTcpForwarding local
    PermitOpen 192.168.10.50:22
    ForceCommand /usr/sbin/nologin
    PermitTTY no
    AllowAgentForwarding no
    AllowStreamLocalForwarding no
    X11Forwarding no</pre>
</div>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">AllowGroups</code></strong> &nbsp;กลุ่มที่เข้า SSH ได้</span></summary>
                <div style="padding:10px 14px;">
                <p>เขียนหลายบรรทัดหรือหลายไฟล์ได้ ระบบรวมกันทั้งหมด จึงไม่ต้องแก้ <code class="inline-code">sudo it</code> ใน <code class="inline-code">10-hardening.conf</code></p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">jumpusers</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">AllowGroups jumpusers</code></td><td>เพิ่มกลุ่มนี้เข้าไปในรายชื่อ</td></tr>
                    <tr><td>ไม่เขียนเลยทุกไฟล์</td><td>ทุกบัญชีเข้าได้</td></tr>
                </table>
                <p>⚠️ ต้องอยู่<strong>ก่อน</strong> <code class="inline-code">Match</code> เพื่อให้มีผลกับทุกคน</p>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">Match</code></strong> &nbsp;ค่าต่อจากนี้ใช้เฉพาะผู้ที่ตรงเงื่อนไข</span></summary>
                <div style="padding:10px 14px;">
                <p>มีผลไปจนถึง <code class="inline-code">Match</code> ถัดไปหรือจบไฟล์ sysadmin จึงไม่ถูกจำกัด การย่อหน้าช่วยให้อ่านง่ายเท่านั้น</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">Match Group jumpusers</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">Match Group jumpusers</code></td><td>ตามกลุ่ม</td></tr>
                    <tr><td><code class="inline-code">Match User vendor</code></td><td>ตามบัญชี</td></tr>
                    <tr><td><code class="inline-code">Match Address 172.16.3.0/24</code></td><td>ตาม IP ต้นทาง</td></tr>
                    <tr><td><code class="inline-code">Match Group a Address b</code></td><td>ต้องตรงทุกเงื่อนไข</td></tr>
                </table>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">AllowTcpForwarding</code></strong> &nbsp;ให้ส่งต่อ TCP หรือไม่</span></summary>
                <div style="padding:10px 14px;">
                <p><code class="inline-code">-J</code> ใช้ความสามารถนี้ ถ้าปิดเครื่องนี้จะเป็น Jump Server ไม่ได้</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">local</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">yes</code></td><td>ค่าตั้งต้น ได้ทุกแบบ</td></tr>
                    <tr><td><code class="inline-code">local</code></td><td>ได้เฉพาะ <code class="inline-code">-J</code>, <code class="inline-code">-W</code>, <code class="inline-code">-L</code>, <code class="inline-code">-D</code> คือจากเราเข้าไปข้างใน</td></tr>
                    <tr><td><code class="inline-code">remote</code></td><td>ได้เฉพาะ <code class="inline-code">-R</code> คือเปิดพอร์ตบนเครื่องประตูย้อนกลับมา</td></tr>
                    <tr><td><code class="inline-code">no</code></td><td>ไม่ได้เลย <code class="inline-code">-J</code> ใช้ไม่ได้</td></tr>
                </table>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">PermitOpen</code></strong> &nbsp;ส่งต่อไปที่ใดได้บ้าง</span></summary>
                <div style="padding:10px 14px;">
                <p>เป็นค่าที่สำคัญที่สุดในไฟล์นี้ ถ้าไม่ใส่ ผู้รับจ้างจะไปได้ทุกเครื่องและทุกพอร์ตที่ server01 เข้าถึงได้ รวมฐานข้อมูลด้วย</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">192.168.10.50:22</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">192.168.10.50:22</code></td><td>ไปได้ที่เดียว</td></tr>
                    <tr><td><code class="inline-code">192.168.10.50:22 192.168.10.51:22</code></td><td>หลายที่ คั่นด้วยเว้นวรรค</td></tr>
                    <tr><td><code class="inline-code">192.168.10.50:*</code></td><td>ทุกพอร์ตของเครื่องนี้</td></tr>
                    <tr><td><code class="inline-code">any</code></td><td>ค่าตั้งต้น ไปได้ทุกที่</td></tr>
                    <tr><td><code class="inline-code">none</code></td><td>ไปไหนไม่ได้</td></tr>
                </table>
                <p>⚠️ เทียบเป็น<strong>ข้อความตรงตัว</strong> ถ้าผู้ใช้เขียน HostName เป็นชื่อ <code class="inline-code">client01.vecskill.ovec</code> จะถูกปฏิเสธ แม้เป็นเครื่องเดียวกัน และเขียนเป็นวง <code class="inline-code">192.168.10.0/24</code> ไม่ได้</p>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">ForceCommand</code></strong> &nbsp;รันคำสั่งนี้แทนสิ่งที่ผู้ใช้ขอ</span></summary>
                <div style="padding:10px 14px;">
                <p>ผู้ใช้จะได้เพียงข้อความว่าใช้บัญชีนี้ไม่ได้ ส่วน <code class="inline-code">-J</code> ยังทำงานเพราะไม่ได้ขอรันคำสั่ง</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">/usr/sbin/nologin</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">/usr/sbin/nologin</code></td><td>ปิดทั้ง Shell, คำสั่ง และการส่งไฟล์มาที่ประตู</td></tr>
                    <tr><td><code class="inline-code">internal-sftp</code></td><td>ให้ส่งไฟล์ได้อย่างเดียว</td></tr>
                    <tr><td><code class="inline-code">none</code></td><td>ค่าตั้งต้น ใช้ได้ตามปกติ</td></tr>
                </table>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">PermitTTY</code></strong> &nbsp;ให้หน้าจอโต้ตอบหรือไม่</span></summary>
                <div style="padding:10px 14px;">
                <p>ปิดเพิ่มอีกชั้น เพราะบัญชีนี้ไม่มีอะไรให้พิมพ์โต้ตอบบนประตู</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">no</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">yes</code></td><td>ค่าตั้งต้น</td></tr>
                    <tr><td><code class="inline-code">no</code></td><td>ได้ข้อความ <code class="inline-code">PTY allocation request failed</code></td></tr>
                </table>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">AllowAgentForwarding</code></strong> &nbsp;รับ -A หรือไม่</span></summary>
                <div style="padding:10px 14px;">
                <p>ไม่ให้ทิ้งช่องทางใช้กุญแจไว้บนเครื่องประตู</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">no</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">yes</code></td><td>ค่าตั้งต้น</td></tr>
                    <tr><td><code class="inline-code">no</code></td><td>ไม่รับ แม้ผู้ใช้จะใส่ <code class="inline-code">-A</code></td></tr>
                </table>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">AllowStreamLocalForwarding</code></strong> &nbsp;ให้ส่งต่อ Unix socket หรือไม่</span></summary>
                <div style="padding:10px 14px;">
                <p>โปรแกรมหลายตัวรอรับผ่านไฟล์ socket แทนพอร์ต เช่น Docker ส่วน PermitOpen คุมเฉพาะ TCP จึงต้องปิดช่องนี้แยกต่างหาก</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">no</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">yes</code></td><td>ค่าตั้งต้น</td></tr>
                    <tr><td><code class="inline-code">no</code></td><td>ปิด</td></tr>
                </table>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">X11Forwarding</code></strong> &nbsp;ให้ส่งต่อหน้าจอกราฟิกหรือไม่</span></summary>
                <div style="padding:10px 14px;">
                <p>เครื่องแม่ข่ายไม่มีโปรแกรมแบบหน้าต่าง ปิดไว้</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">no</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">yes</code></td><td>ให้ใช้ <code class="inline-code">ssh -X</code> ได้</td></tr>
                    <tr><td><code class="inline-code">no</code></td><td>ปิด</td></tr>
                </table>
                </div>
                </details>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo sshd -t &amp;&amp; sudo systemctl restart ssh
sudo sshd -T -C user=vendor | grep -E '^(allowtcp|permitopen|forcecommand|permittty)'
sudo sshd -T -C user=sysadmin | grep -E '^(allowtcp|permitopen|forcecommand|permittty)'</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้ (vendor แล้วตามด้วย sysadmin)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>permittty no
allowtcpforwarding local
forcecommand /usr/sbin/nologin
permitopen 192.168.10.50:22

permittty yes
allowtcpforwarding yes
forcecommand none
permitopen any</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="36%">ส่วนของคำสั่ง</th><th>ทำหน้าที่</th></tr>
                    <tr><td><code class="inline-code">sshd -t</code></td><td>t ตัวเล็ก: ตรวจไวยากรณ์อย่างเดียว ไม่มีข้อความคือผ่าน</td></tr>
                    <tr><td><code class="inline-code">sshd -T</code></td><td>T ตัวใหญ่: แสดงค่าที่มีผลจริงหลังรวมทุกไฟล์</td></tr>
                    <tr><td><code class="inline-code">-C user=vendor</code></td><td>คำนวณ <code class="inline-code">Match</code> เหมือนกำลังเข้าด้วยบัญชีนี้ ถ้าไม่ใส่จะไม่เห็นผลของ Match</td></tr>
                </table>
                <h5 style="margin:22px 0 8px; font-size:1.05rem;">ส่วนที่ 4: เครื่องข้างในรับเฉพาะจากประตู</h5>
                <p>ถ้า client01 ยังรับ SSH จากทุกเครื่องในวง ประตูก็ถูกเดินอ้อมได้ สร้างบัญชี vendor บน client01 ด้วยชุดคำสั่งเดียวกับส่วนที่ 3 แต่<strong>ไม่ต้องมี</strong>กลุ่ม jumpusers แล้วตั้ง UFW จากหน้าจอ VMware ของ client01:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01 (หน้าจอ VMware)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo adduser --disabled-password --gecos "Vendor" vendor
sudo install -d -m 700 -o vendor -g vendor /home/vendor/.ssh
sudo install -m 600 -o vendor -g vendor ~/vendor.pub /home/vendor/.ssh/authorized_keys
sudo ufw allow from 192.168.10.10 to any port 22 proto tcp comment 'ssh from jump'
sudo ufw enable
sudo ufw status numbered</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="36%">ส่วนของคำสั่ง</th><th>ทำหน้าที่</th></tr>
                    <tr><td><code class="inline-code">allow</code></td><td>ให้ผ่าน (มี <code class="inline-code">deny</code> ทิ้งเงียบ และ <code class="inline-code">reject</code> ตอบปฏิเสธ)</td></tr>
                    <tr><td><code class="inline-code">from 192.168.10.10</code></td><td>เฉพาะต้นทางนี้ คือ IP <strong>ฝั่ง LAB</strong> ของ server01 ไม่ใช่ 172.16.3.10</td></tr>
                    <tr><td><code class="inline-code">to any</code></td><td>ทุก IP ของ client01</td></tr>
                    <tr><td><code class="inline-code">port 22 proto tcp</code></td><td>เฉพาะ SSH</td></tr>
                    <tr><td><code class="inline-code">comment '...'</code></td><td>หมายเหตุให้ผู้ดูแลคนถัดไป</td></tr>
                </table>
                <p><strong>ห้ามใช้ <code class="inline-code">ufw allow OpenSSH</code> บน client01</strong> เพราะเปิดให้ทุกเครื่อง ถ้าเคยเปิดไว้ให้ลบด้วย <code class="inline-code">sudo ufw delete allow OpenSSH</code> หลังทดสอบว่าเข้าผ่านประตูได้แล้ว</p>
                <h5 style="margin:22px 0 8px; font-size:1.05rem;">ส่วนที่ 5: ทดสอบว่าเข้าได้ และกันได้จริง</h5>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เพิ่มท้าย C:\Users\ชื่อ\.ssh\config</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Host gate
    HostName 172.16.3.10
    User vendor
    IdentityFile ~/.ssh/vendor
    IdentitiesOnly yes

Host client01-vendor
    HostName 192.168.10.50
    User vendor
    IdentityFile ~/.ssh/vendor
    IdentitiesOnly yes
    ProxyJump gate</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="40%">คำสั่งใน PowerShell</th><th width="32%">ต้องได้</th><th>พิสูจน์ว่า</th></tr>
                    <tr><td><code class="inline-code">ssh client01-vendor hostname</code></td><td><code class="inline-code">client01</code></td><td>ผ่านประตูได้</td></tr>
                    <tr><td><code class="inline-code">ssh gate</code></td><td><code class="inline-code">This account is currently not available.</code></td><td>สั่งงาน server01 ไม่ได้ (ForceCommand)</td></tr>
                    <tr><td><code class="inline-code">ssh -W 192.168.10.10:53 gate</code></td><td><code class="inline-code">administratively prohibited</code></td><td>ไปที่อื่นไม่ได้ (PermitOpen)</td></tr>
                    <tr><td><code class="inline-code">ssh -N -R 18005:localhost:22 gate</code></td><td><code class="inline-code">remote port forwarding failed</code></td><td>เปิดพอร์ตย้อนกลับไม่ได้ (local) กด <code class="inline-code">Ctrl+C</code></td></tr>
                    <tr><td><code class="inline-code">ssh -o ProxyJump=none -o ConnectTimeout=5 client01</code></td><td><code class="inline-code">Connection timed out</code></td><td>เข้าตรงไม่ได้</td></tr>
                </table>
                <p>ดูหลักฐานทั้งสองเครื่อง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01 และ client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo journalctl -t sshd-session --since -10min -o cat --no-pager | grep -E 'Accepted|denied'</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้ (server01 แล้วตามด้วย client01)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Accepted publickey for vendor from 172.16.3.2 port 3517 ssh2: ED25519 SHA256:lasK12QF...
Received request from 172.16.3.2 port 3517 to connect to host 192.168.10.10 port 53, but the request was denied.

Accepted publickey for vendor from 192.168.10.10 port 37066 ssh2: ED25519 SHA256:lasK12QF...</pre>
</div>
                <p>client01 เห็นต้นทางเป็น server01 เสมอ และ server01 <strong>บันทึกเฉพาะคำขอที่ถูกปฏิเสธ</strong> ไม่บันทึกว่าผู้ที่ผ่านไปเข้าเครื่องใด การสืบย้อนจึงเทียบ<strong>เวลา</strong>และค่า <strong><code class="inline-code">SHA256:</code></strong> ของกุญแจจาก Log ทั้งสองเครื่อง นี่คือเหตุผลที่ทุกคนต้องมีกุญแจของตนเอง</p>
                <h5 style="margin:22px 0 8px; font-size:1.05rem;">อ่านอาการเมื่อเข้าไม่ได้</h5>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ข้อความ</th><th width="26%">ติดที่ใด</th><th>ตรวจ</th></tr>
                    <tr><td><code class="inline-code">Permission denied</code> ขึ้นชื่อ <code class="inline-code">@172.16.3.10</code></td><td>ติดที่<strong>ประตู</strong></td><td>ลอง <code class="inline-code">ssh server01</code> ให้ได้ก่อน</td></tr>
                    <tr><td><code class="inline-code">Permission denied</code> ขึ้นชื่อ <code class="inline-code">@192.168.10.50</code></td><td>ผ่านประตูแล้ว ติดที่<strong>ปลายทาง</strong></td><td>กุญแจ <code class="inline-code">.pub</code> ยังไม่อยู่ใน client01 หรือ User ผิด</td></tr>
                    <tr><td><code class="inline-code">open failed: administratively prohibited</code></td><td>ประตูไม่ยอมส่งต่อ</td><td><code class="inline-code">PermitOpen</code> หรือ <code class="inline-code">AllowTcpForwarding</code> และดูว่า HostName เขียนตรงกันทุกตัวอักษร</td></tr>
                    <tr><td><code class="inline-code">open failed: connect failed: No route to host</code></td><td>ประตูหาปลายทางไม่พบ</td><td>client01 ปิดอยู่ หรือ IP ผิด</td></tr>
                    <tr><td><code class="inline-code">open failed: connect failed: Connection refused</code></td><td>ถึงเครื่องแล้ว ไม่มีโปรแกรมรอรับ</td><td>SSH ของ client01 ไม่ทำงาน หรือพอร์ตผิด</td></tr>
                    <tr><td><code class="inline-code">open failed: connect failed: Connection timed out</code></td><td>ถูกทิ้งเงียบ รอนานราว 2 นาทีจึงขึ้น</td><td>UFW ของ client01 ไม่มี <code class="inline-code">192.168.10.10</code></td></tr>
                    <tr><td><code class="inline-code">REMOTE HOST IDENTIFICATION HAS CHANGED</code></td><td>กุญแจของเครื่องไม่ตรงกับที่จำไว้</td><td>ดูท้ายข้อความว่าเครื่องใด ถ้าเพิ่งติดตั้งใหม่จริงให้ลบด้วย <code class="inline-code">ssh-keygen -R 192.168.10.50</code></td></tr>
                </table>
                <p>ข้อความ <code class="inline-code">Connection closed by UNKNOWN port 65535</code> ที่ตามมาเป็นเพียงผลต่อเนื่อง ให้อ่าน<strong>บรรทัดแรก</strong></p>
                <p><strong>Jump Server ล่มคือเข้าไม่ได้ทั้งวง</strong> ต้องมีทางสำรองเสมอ เช่น หน้าจอ VMware หรือ Proxmox และต้องอัปเดตเครื่องนี้ก่อนเครื่องอื่น เพราะเป็นเครื่องเดียวที่ภายนอกมองเห็น</p>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://man.openbsd.org/ssh_config#ProxyJump" target="_blank" rel="noopener">ProxyJump ใน ssh_config(5)</a> และ <a href="https://man.openbsd.org/sshd_config#PermitOpen" target="_blank" rel="noopener">PermitOpen ใน sshd_config(5)</a> (ภาษาอังกฤษ)</p>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน: เข้าถึง server01 อย่างปลอดภัย</h3>
                <p>ใช้ <strong>server01</strong> จากหน่วยที่ 4 (IP 172.16.3.10 ในตัวอย่าง ให้เปลี่ยนเป็นของตนเอง) จบหน่วยนี้จะเข้าเครื่องได้ด้วยกุญแจเท่านั้น และเปิดเฉพาะพอร์ตที่ใช้ ผลลัพธ์มาจาก Ubuntu Server 26.04.1 และ Windows 11</p>
                <p><strong>กติกาของหน่วยนี้: เปิดหน้าจอ VMware ของ server01 และเข้าระบบค้างไว้ตลอด</strong> ถ้าตั้งค่าผิดจนเข้า SSH ไม่ได้ ให้แก้จากหน้าจอนั้น</p>
                <p>📦 ชุดไฟล์แล็บ: <a href="assets/lab/unit5-lab.tar.gz" download>unit5-lab.tar.gz</a> (1 KB) มีสคริปต์สร้างปัญหา</p>
                <p class="read-more">📖 อ้างอิงแล็บ: <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=ssh&amp;f=4" target="_blank" rel="noopener">SSH Key-Pair Authentication</a>, <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=ufw&amp;f=1" target="_blank" rel="noopener">UFW Basic Usage</a> และ <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=fail2ban&amp;f=1" target="_blank" rel="noopener">Fail2Ban</a> จาก server-world.info (ภาษาอังกฤษ)</p>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>สำรวจพอร์ตที่เปิดอยู่ (25 นาที)</strong>
                        <p>ทำ Snapshot ชื่อ <code class="inline-code">05-before-unit5</code> แล้วดูว่าเครื่องรอรับอะไรอยู่บ้าง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo ss -lntup</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้ (ตัดบางคอลัมน์)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>udp  127.0.0.1:323      chronyd
tcp  127.0.0.53%lo:53   systemd-resolve
tcp  0.0.0.0:8080       python3
tcp  0.0.0.0:22         sshd, systemd
tcp  *:9090             systemd</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="34%">ที่อยู่</th><th>ความหมาย</th></tr>
                    <tr><td><code class="inline-code">127.0.0.x</code> หรือ <code class="inline-code">[::1]</code></td><td>รับเฉพาะจากเครื่องตนเอง ภายนอกเข้าไม่ถึง</td></tr>
                    <tr><td><code class="inline-code">0.0.0.0</code>, <code class="inline-code">*</code> หรือ <code class="inline-code">[::]</code></td><td>รับจากทุกการ์ดเครือข่าย ต้องถามว่าควรให้ใครเข้าได้</td></tr>
                </table>
                        <p>ยืนยันจากมุมมองของผู้ใช้บน Windows:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>22, 8080, 9090, 3306 | ForEach-Object { Test-NetConnection 172.16.3.10 -Port $_ -WarningAction SilentlyContinue | Select-Object RemotePort, TcpTestSucceeded }</pre>
</div>
                        <p>ตอนนี้ 22, 8080 และ 9090 ต้องได้ <code class="inline-code">True</code> ส่วน 3306 ได้ <code class="inline-code">False</code> ทำตารางใน <code class="inline-code">server01.md</code>: พอร์ต, โปรแกรม, ใครควรเข้าได้ ตารางนี้คือที่มาของกฎ Firewall ในขั้นตอนที่ 5</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>สร้างกุญแจ SSH และเข้าด้วยกุญแจ (45 นาที)</strong>
                        <p>ตรวจก่อนว่ากำลังคุยกับเครื่องจริง ดู Fingerprint ที่<strong>หน้าจอ VMware</strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01 (หน้าจอ VMware)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh-keygen -l -f /etc/ssh/ssh_host_ed25519_key.pub</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh-keygen -l -F 172.16.3.10</pre>
</div>
                        <p>ค่า <code class="inline-code">SHA256:...</code> ของ ED25519 ต้องตรงกันทั้งสองฝั่ง ต่อไปสร้างกุญแจของเราบน Windows กด Enter รับตำแหน่งเดิม แล้วตั้ง Passphrase:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh-keygen -t ed25519 -C "student-pc"
Get-ChildItem $env:USERPROFILE\.ssh</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">already exists. Overwrite (y/n)?</code></strong>: มีกุญแจอยู่แล้ว ตอบ <strong>n</strong> แล้วใช้อันเดิม ถ้าตอบ y จะเข้าทุกที่ที่ใช้กุญแจเดิม เช่น GitHub ไม่ได้</li>
                                <li><strong>ใช้คอมพิวเตอร์รวมของห้องเรียน</strong>: ต้องตั้ง Passphrase และลบกุญแจส่วนตัวเมื่อเลิกใช้ หรือเก็บไว้ใน USB ของตนเอง</li>
                            </ul>
                        </div>
                        <p>ส่งเฉพาะไฟล์ <code class="inline-code">.pub</code> ไปต่อท้าย <code class="inline-code">authorized_keys</code> บน server01 ครั้งนี้ยังถามรหัสผ่าน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Get-Content $env:USERPROFILE\.ssh\id_ed25519.pub | ssh sysadmin@172.16.3.10 "mkdir -p ~/.ssh &amp;&amp; chmod 700 ~/.ssh &amp;&amp; cat &gt;&gt; ~/.ssh/authorized_keys &amp;&amp; chmod 600 ~/.ssh/authorized_keys"
ssh sysadmin@172.16.3.10</pre>
</div>
                        <p>ต้องถาม <strong>Passphrase ของกุญแจ</strong> ไม่ใช่รหัสผ่านของ sysadmin ยืนยันจาก Log ว่าใช้กุญแจจริง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cat ~/.ssh/authorized_keys
ls -ld ~/.ssh ~/.ssh/authorized_keys
sudo journalctl -u ssh --since -5min --no-pager | grep Accepted</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้ (บางส่วน)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh-ed25519 AAAAC3Nza... student-pc
drwx------ 2 sysadmin sysadmin 4096 ... .ssh
-rw------- 1 sysadmin sysadmin  107 ... .ssh/authorized_keys
sshd-session[1753]: Accepted publickey for sysadmin from 172.16.3.2 port 52854 ssh2: ED25519 SHA256:...</pre>
</div>
                        <p>จากเครื่อง Linux ใช้ <code class="inline-code">ssh-copy-id sysadmin@172.16.3.10</code> แทนได้ คำสั่งนี้ไม่มีใน Windows</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ยังถามรหัสผ่านของ sysadmin</strong>: ดู <code class="inline-code">sudo journalctl -u ssh -n 20</code> ถ้าขึ้น <code class="inline-code">bad ownership or modes</code> แก้ด้วย <code class="inline-code">chmod 700 ~/.ssh</code> และ <code class="inline-code">chmod 600 ~/.ssh/authorized_keys</code></li>
                                <li><strong><code class="inline-code">UNPROTECTED PRIVATE KEY FILE</code></strong> บน Windows: ผู้ใช้อื่นอ่านไฟล์กุญแจได้ ให้เก็บไว้ใน <code class="inline-code">C:\Users\ชื่อ\.ssh</code> ไม่ใช่โฟลเดอร์ที่แชร์</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>ปิดการเข้าด้วยรหัสผ่าน (35 นาที)</strong>
                        <p><strong>ทำเมื่อเข้าด้วยกุญแจได้แล้วเท่านั้น</strong> ดูค่าที่ใช้จริงก่อน แล้วสร้างไฟล์ใหม่ ไม่แก้ไฟล์หลัก:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo sshd -T | grep -iE '^(passwordauth|permitroot|allowgroups|maxauth)'
sudo ls /etc/ssh/sshd_config.d
sudo nano /etc/ssh/sshd_config.d/10-hardening.conf</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/ssh/sshd_config.d/10-hardening.conf</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>PermitRootLogin no
PasswordAuthentication no
KbdInteractiveAuthentication no
AllowGroups sudo it
MaxAuthTries 3
X11Forwarding no</pre>
</div>
                        <p><strong>ตรวจไวยากรณ์ก่อน restart ทุกครั้ง</strong> <code class="inline-code">&amp;&amp;</code> ทำให้ restart เฉพาะเมื่อตรวจผ่าน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo sshd -t &amp;&amp; sudo systemctl restart ssh
sudo sshd -T | grep -iE '^(passwordauth|permitroot|allowgroups|maxauth)'</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>maxauthtries 3
permitrootlogin no
passwordauthentication no
allowgroups sudo
allowgroups it</pre>
</div>
                        <p><strong>อย่าปิดหน้าต่างเดิม</strong> เปิด PowerShell หน้าต่างใหม่แล้วทดสอบทั้งสองทาง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh sysadmin@172.16.3.10 hostname
ssh -o PubkeyAuthentication=no sysadmin@172.16.3.10
ssh somchai@172.16.3.10</pre>
</div>
                        <p>บรรทัดแรกต้องได้ <code class="inline-code">server01</code> สองบรรทัดหลังต้องได้ <code class="inline-code">Permission denied (publickey).</code> โดยไม่ถามรหัสผ่าน</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ตั้งแล้ว passwordauthentication ยังเป็น yes</strong>: ตั้งชื่อไฟล์เป็นเลขมากกว่า 50 เช่น <code class="inline-code">99-hardening.conf</code> ค่าใน <code class="inline-code">50-cloud-init.conf</code> ถูกอ่านก่อนจึงมีผลแทน</li>
                                <li><strong>พิมพ์ชื่อคำสั่งผิดแล้ว restart</strong>: SSH จะดับทั้งเครื่อง เข้าใหม่ไม่ได้ และแก้ไฟล์แล้วอาจยังขึ้น <code class="inline-code">Connection refused</code> เพราะ systemd หยุดพยายาม แก้จากหน้าจอ VMware: แก้ไฟล์, <code class="inline-code">sudo sshd -t</code>, <code class="inline-code">sudo systemctl reset-failed ssh.service ssh.socket</code> แล้ว <code class="inline-code">sudo systemctl restart ssh.socket ssh.service</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>ส่งไฟล์ ตั้งชื่อย่อ และทำ Tunnel (25 นาที)</strong>
                        <p>ตั้งชื่อย่อเพื่อไม่ต้องพิมพ์ IP และชื่อผู้ใช้ทุกครั้ง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>notepad $env:USERPROFILE\.ssh\config</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">C:\Users\ชื่อ\.ssh\config</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Host server01
    HostName 172.16.3.10
    User sysadmin
    IdentityFile ~/.ssh/id_ed25519</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh server01 uptime
scp .\unit5-lab.tar.gz server01:
scp server01:/etc/hostname .
sftp server01</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="32%">คำสั่ง</th><th>ใช้เมื่อ</th></tr>
                    <tr><td><code class="inline-code">scp ต้นทาง ปลายทาง</code></td><td>ส่งไฟล์เดียวหรือทั้งโฟลเดอร์ด้วย <code class="inline-code">-r</code></td></tr>
                    <tr><td><code class="inline-code">sftp</code></td><td>โหมดโต้ตอบ: <code class="inline-code">ls</code>, <code class="inline-code">cd</code>, <code class="inline-code">put</code>, <code class="inline-code">get</code> ฝั่งเราใช้ <code class="inline-code">lls</code>, <code class="inline-code">lcd</code> ออกด้วย <code class="inline-code">bye</code></td></tr>
                </table>
                        <p>เปิด Tunnel ไปยัง Cockpit แล้วเปิด <code class="inline-code">https://localhost:9090</code> บน Windows กด <code class="inline-code">Ctrl+C</code> เมื่อเลิกใช้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh -N -L 9090:localhost:9090 server01</pre>
</div>
                        <p>ไม่มีข้อความใดแสดงถือว่าปกติ <code class="inline-code">-N</code> คือเปิดท่ออย่างเดียว ไม่เปิด Shell</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>Notepad บันทึกเป็น <code class="inline-code">config.txt</code></strong>: เลือก All files ตอนบันทึก หรือเปลี่ยนชื่อด้วย <code class="inline-code">Rename-Item</code></li>
                                <li><strong><code class="inline-code">bind: ... 9090</code></strong> ขึ้นว่าใช้อยู่: มีโปรแกรมบน Windows ใช้พอร์ตนี้ เปลี่ยนตัวแรกเป็น <code class="inline-code">-L 9091:localhost:9090</code> แล้วเปิดพอร์ต 9091</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>เปิด Firewall ด้วย UFW (40 นาที)</strong>
                        <p><strong>ลำดับสำคัญมาก: อนุญาต SSH ก่อน แล้วจึงเปิด UFW</strong> ถ้าสลับกันจะเข้าเครื่องไม่ได้อีก:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo ufw status
sudo ufw allow OpenSSH
sudo ufw show added
sudo ufw enable
sudo ufw status verbose</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Status: active
Logging: on (low)
Default: deny (incoming), allow (outgoing), disabled (routed)
New profiles: skip

To                         Action      From
--                         ------      ----
22/tcp (OpenSSH)           ALLOW IN    Anywhere
22/tcp (OpenSSH (v6))      ALLOW IN    Anywhere (v6)</pre>
</div>
                        <p>เปิด PowerShell หน้าต่างใหม่ ยืนยันว่ายังเข้า SSH ได้ แล้วรันคำสั่งสำรวจพอร์ตของขั้นตอนที่ 1 อีกครั้ง ต้องเหลือเพียง 22 ที่เป็น <code class="inline-code">True</code> ต่อไปเปิดหน้าสถานะให้เฉพาะวง NAT:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo ufw allow from 172.16.3.0/24 to any port 8080 proto tcp comment 'company status'
sudo ufw status numbered</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>     To                         Action      From
     --                         ------      ----
[ 1] OpenSSH                    ALLOW IN    Anywhere
[ 2] 8080/tcp                   ALLOW IN    172.16.3.0/24              # company status
[ 3] OpenSSH (v6)               ALLOW IN    Anywhere (v6)</pre>
</div>
                        <p>พอร์ต 9090 ไม่ต้องเปิด เพราะใช้ผ่าน Tunnel ได้แล้ว ลองเปิด <code class="inline-code">https://172.16.3.10:9090</code> ต้องไม่ได้ แล้วดูสิ่งที่ UFW กันไว้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo journalctl -k --grep 'UFW BLOCK' -n 3 --no-pager</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้ (ย่อ)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>[UFW BLOCK] IN=ens32 SRC=172.16.3.2 DST=172.16.3.10 ... PROTO=TCP SPT=55886 DPT=9090 ... SYN</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="20%">ช่อง</th><th>บอกอะไร</th></tr>
                    <tr><td><code class="inline-code">SRC</code></td><td>มาจาก IP ใด</td></tr>
                    <tr><td><code class="inline-code">DPT</code></td><td>จะเข้าพอร์ตใด</td></tr>
                    <tr><td><code class="inline-code">IN</code></td><td>เข้าทางการ์ดใด</td></tr>
                </table>
                        <p>ลบกฎด้วยหมายเลข <code class="inline-code">sudo ufw delete 2</code> <strong>หมายเลขเลื่อนหลังลบทุกครั้ง</strong> ให้สั่ง <code class="inline-code">status numbered</code> ใหม่ก่อนลบข้อถัดไป ฝึกลบแล้วเพิ่มกลับหนึ่งรอบ</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>เปิด UFW แล้ว SSH หน้าต่างใหม่ขึ้น timed out</strong>: ลืม <code class="inline-code">allow OpenSSH</code> แก้จากหน้าจอ VMware</li>
                                <li><strong>เพิ่มกฎ deny แล้วไม่มีผล</strong>: กฎ allow อยู่ด้านบนและตรงก่อน ใช้ <code class="inline-code">sudo ufw insert 1 deny from ...</code></li>
                                <li><strong>ตั้งกฎแล้วบริการในเครื่องอื่นใช้ไม่ได้ในหน่วยถัดไป</strong>: ทุกหน่วยต่อจากนี้ต้องเปิดพอร์ตของบริการใหม่เอง</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>แบนผู้ที่ลองซ้ำด้วย Fail2ban (30 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo apt install fail2ban
sudo fail2ban-client status sshd
sudo nano /etc/fail2ban/jail.local</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/fail2ban/jail.local</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>[DEFAULT]
bantime = 10m
findtime = 10m
maxretry = 5
bantime.increment = true
ignoreip = 127.0.0.1/8 ::1</pre>
</div>
                        <p><code class="inline-code">bantime.increment</code> ทำให้แบนนานขึ้นเมื่อทำผิดซ้ำ และไม่แก้ <code class="inline-code">jail.conf</code> เพราะการอัปเดตอาจเขียนทับ ตรวจแล้วเริ่มใหม่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo fail2ban-client -t &amp;&amp; sudo systemctl restart fail2ban
sudo fail2ban-client get sshd maxretry</pre>
</div>
                        <p>จำลองผู้บุกรุกที่เดาชื่อผู้ใช้ <strong>เราจะถูกแบนจริง</strong> เตรียมหน้าจอ VMware ไว้ปลดแบน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>1..8 | ForEach-Object { ssh -o BatchMode=yes -o ConnectTimeout=5 hacker@172.16.3.10; Start-Sleep 1 }</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>hacker@172.16.3.10: Permission denied (publickey).
hacker@172.16.3.10: Permission denied (publickey).
...
ssh: connect to host 172.16.3.10 port 22: Connection refused</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01 (หน้าจอ VMware)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo fail2ban-client status sshd
sudo tail /var/log/fail2ban.log
sudo fail2ban-client set sshd unbanip 172.16.3.2</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้ (บางส่วน)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>   |- Currently banned: 1
   `- Banned IP list:   172.16.3.2
[sshd] Found 172.16.3.2
[sshd] Ban 172.16.3.2</pre>
</div>
                        <p>ใช้ IP ที่เห็นใน Banned IP list ของตนเอง สังเกตสองเรื่อง: หน้าต่าง SSH ที่เปิดอยู่ก็ค้างด้วยเพราะแบนทั้ง IP และอาการคือ <code class="inline-code">refused</code> ไม่ใช่ <code class="inline-code">timed out</code></p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ทั้งห้องเข้าไม่ได้พร้อมกัน</strong>: ถ้าเครื่องแม่ข่ายอยู่หลัง Router เดียวกัน ทุกคนอาจมาจาก IP เดียว เพิ่ม IP ของผู้ดูแลใน <code class="inline-code">ignoreip</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>แก้ปัญหา: เข้า SSH ไม่ได้ (25 นาที)</strong>
                        <p><strong>รันในหน้าจอ VMware เท่านั้น</strong> สคริปต์สุ่มสาเหตุหนึ่งจากสี่แบบ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01 (หน้าจอ VMware)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>tar -xzf unit5-lab.tar.gz
cd unit5-lab
sudo bash break-remote.sh random</pre>
</div>
                        <p>ลองเข้าจาก PowerShell <strong>หน้าต่างใหม่</strong> จดข้อความที่ได้ แล้วใช้รูปที่ 5.2 เลือกว่าจะตรวจด่านใดก่อน:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="26%">อาการ</th><th>ตรวจ</th></tr>
                    <tr><td><code class="inline-code">timed out</code></td><td><code class="inline-code">sudo ufw status numbered</code></td></tr>
                    <tr><td><code class="inline-code">refused</code></td><td><code class="inline-code">systemctl status ssh.socket ssh.service</code>, <code class="inline-code">sudo ss -lnt</code>, <code class="inline-code">sudo fail2ban-client status sshd</code></td></tr>
                    <tr><td><code class="inline-code">Permission denied</code></td><td><code class="inline-code">sudo journalctl -t sshd-session -n 20</code>, <code class="inline-code">ls -ld ~/.ssh</code>, <code class="inline-code">sudo sshd -T | grep -i groups</code></td></tr>
                </table>
                        <p>ทำให้ครบทั้งสี่แบบโดยใช้เลข <code class="inline-code">1</code> ถึง <code class="inline-code">4</code> แทน <code class="inline-code">random</code></p>
                        <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:10px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ดูเฉลยหลังแก้ได้แล้ว</summary>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>แบบที่ 1</strong> <code class="inline-code">timed out</code>: กฎข้อ 1 เป็น <code class="inline-code">22/tcp DENY IN</code> อยู่เหนือ allow แก้ด้วย <code class="inline-code">sudo ufw delete deny 22/tcp</code></li>
                            <li><strong>แบบที่ 2</strong> <code class="inline-code">refused</code>: ssh.socket และ ssh.service เป็น inactive และ ss ไม่มีพอร์ต 22 แก้ด้วย <code class="inline-code">sudo systemctl enable --now ssh.socket</code></li>
                            <li><strong>แบบที่ 3</strong> <code class="inline-code">Permission denied</code>: Log ขึ้น <code class="inline-code">Authentication refused: bad ownership or modes for directory</code> แก้ด้วย <code class="inline-code">chmod 700 ~/.ssh</code></li>
                            <li><strong>แบบที่ 4</strong> <code class="inline-code">Permission denied</code> เหมือนแบบที่ 3 แต่ Log ขึ้น <code class="inline-code">not allowed because a group is listed in DenyGroups</code> หาไฟล์ด้วย <code class="inline-code">sudo grep -r DenyGroups /etc/ssh</code> ลบ <code class="inline-code">05-temp.conf</code> แล้ว <code class="inline-code">sudo sshd -t &amp;&amp; sudo systemctl restart ssh</code></li>
                        </ul>
                        </details>
                        <p>จบแล้วคืนค่าด้วย <code class="inline-code">sudo bash break-remote.sh restore</code></p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>แบบที่ 3 และ 4 ข้อความฝั่งผู้ใช้เหมือนกัน</strong>: SSH ตั้งใจไม่บอกเหตุผลแก่ผู้ที่อยู่ภายนอก ต้องดู Log บนเครื่องแม่ข่ายเสมอ</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>ความรู้เสริม: ส่งไฟล์ด้วย WinSCP (15 นาที)</strong>
                        <p><strong>WinSCP</strong> เป็นโปรแกรมโอเพนซอร์สบน Windows แสดงไฟล์สองฝั่งคู่กัน ใช้โปรโตคอล SFTP เดียวกับขั้นตอนที่ 4 ดาวน์โหลดจาก <a href="https://winscp.net/eng/download.php" target="_blank" rel="noopener">winscp.net</a> เท่านั้น:</p>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>File protocol: <strong>SFTP</strong>, Host name: IP ของ server01, Port: 22, User name: sysadmin</li>
                            <li>กด <strong>Advanced &gt; SSH &gt; Authentication</strong> เลือกไฟล์กุญแจส่วนตัว ถ้าโปรแกรมขอแปลงเป็น <code class="inline-code">.ppk</code> ให้ตอบตกลง ไฟล์เดิมยังอยู่</li>
                            <li>เข้าได้แล้วลองลากไฟล์ไปที่ <code class="inline-code">/home/sysadmin</code> แล้วตรวจด้วย <code class="inline-code">ls -l</code> ใน SSH</li>
                        </ol>
                        <p>WinSCP ใช้สิทธิ์ของ sysadmin จึงวางไฟล์ใน <code class="inline-code">/etc</code> ไม่ได้ ซึ่งถูกต้องแล้ว ให้วางที่บ้านแล้วย้ายด้วย <code class="inline-code">sudo</code></p>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=ssh&amp;f=5" target="_blank" rel="noopener">ให้ผู้ใช้บางกลุ่มส่งไฟล์ได้อย่างเดียวด้วย SFTP only + Chroot</a> (ภาษาอังกฤษ)</p>
                        <p>ปิดเครื่องทำ Snapshot ชื่อ <code class="inline-code">05-secure-remote</code> และเพิ่มใน <code class="inline-code">server01.md</code>: ตารางพอร์ตกับกฎ UFW, ไฟล์ <code class="inline-code">10-hardening.conf</code> และวิธีกู้เมื่อเข้า SSH ไม่ได้</p>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ขึ้น Connection timed out กับ Connection refused ควรตรวจต่างกันอย่างไร</summary><p style="margin:8px 0 0;">timed out คือไม่มีคำตอบ ตรวจ IP, เครื่องเปิดอยู่ไหม และ UFW ส่วน refused คือเครื่องตอบปฏิเสธ ตรวจว่าบริการทำงานหรือถูก Fail2ban แบน</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมต้องสร้างไฟล์ชื่อ 10-hardening.conf ไม่ใช่ 99-hardening.conf</summary><p style="margin:8px 0 0;">SSH ใช้ค่าแรกที่อ่านพบ ไฟล์ 50-cloud-init.conf เปิดรหัสผ่านไว้ ไฟล์ของเราจึงต้องถูกอ่านก่อน</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมต้อง allow OpenSSH ก่อน ufw enable</summary><p style="margin:8px 0 0;">ค่าตั้งต้นคือปฏิเสธขาเข้าทั้งหมด ถ้าเปิดก่อนจะเข้าเครื่องทาง SSH ไม่ได้อีก</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">กุญแจส่วนตัวหลุดไปหนึ่งเครื่อง ต้องทำอะไร</summary><p style="margin:8px 0 0;">ลบบรรทัดของกุญแจนั้นออกจาก authorized_keys ทุกเครื่องแม่ข่าย แล้วสร้างคู่ใหม่ Passphrase ช่วยถ่วงเวลาเท่านั้น</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ปิดรหัสผ่านแล้ว ยังต้องมี Fail2ban หรือไม่</summary><p style="margin:8px 0 0;">ไม่จำเป็นเท่าเดิมเพราะเดารหัสไม่ได้ แต่ยังช่วยลดภาระและ Log จากการลองซ้ำ และใช้กับบริการอื่นได้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมใช้ ssh -J แทนการเข้า server01 แล้วพิมพ์ ssh ต่อ</summary><p style="margin:8px 0 0;">กุญแจส่วนตัวอยู่บนเครื่องเราที่เดียว และการเข้ารหัสยาวถึงปลายทาง ถ้า server01 ถูกยึด ผู้บุกรุกจะไม่ได้กุญแจและอ่านข้อมูลไม่ได้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมใช้ Tunnel กับ Cockpit แทนการเปิดพอร์ต 9090</summary><p style="margin:8px 0 0;">ผู้ที่ไม่มีกุญแจ SSH มองไม่เห็นหน้าเข้าระบบเลย จึงลองรหัสผ่านหรือใช้ช่องโหว่ของหน้าเว็บไม่ได้</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 5: นโยบายการเข้าถึงเครื่องแม่ข่าย</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานรายบุคคล ส่งก่อนเรียนสัปดาห์ที่ 6:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>ให้ krit (ฝ่าย IT) เข้าด้วยกุญแจ</strong> ของ krit เอง สร้างคู่ใหม่ ส่งผลการเข้าและ Log ที่แสดง Accepted publickey <strong>ห้ามส่งกุญแจส่วนตัว</strong></li>
                    <li><strong>ตารางพอร์ต</strong>: พอร์ต, บริการ, ใครควรเข้าได้, กฎ UFW ที่ใช้ และผลทดสอบจาก Windows</li>
                    <li><strong>กฎเพิ่ม 1 ข้อ</strong>: เปิด 8081 ของ notice-board จากหน่วยที่ 4 ให้เฉพาะเครื่อง Windows ของตนเองเครื่องเดียว พร้อมผลทดสอบ</li>
                    <li><strong>คู่มือกู้</strong> ไม่เกิน 10 บรรทัด: เมื่อเข้า SSH ไม่ได้ ต้องตรวจอะไรตามลำดับ</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 10 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• krit เข้าได้ด้วยกุญแจของตนเอง และรหัสผ่านใช้เข้าไม่ได้ (3 คะแนน)</li>
                    <li>• ตารางพอร์ตตรงกับกฎจริงและเปิดเฉพาะที่จำเป็น (3 คะแนน)</li>
                    <li>• กฎ 8081 จำกัดเครื่องเดียวและทดสอบได้ผล (2 คะแนน)</li>
                    <li>• คู่มือกู้แยกอาการและเรียงลำดับถูกต้อง (2 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="assets/js/practice-kit.js?v=<?php echo filemtime(__DIR__ . "/assets/js/practice-kit.js"); ?>"></script>
    <script src="assets/js/flow-player.js?v=<?php echo filemtime(__DIR__ . "/assets/js/flow-player.js"); ?>"></script>
    <script src="assets/js/jump-animation.js?v=<?php echo filemtime(__DIR__ . "/assets/js/jump-animation.js"); ?>"></script>
    <script src="assets/js/remote-practice.js?v=<?php echo filemtime(__DIR__ . "/assets/js/remote-practice.js"); ?>"></script>
</body>

</html>
