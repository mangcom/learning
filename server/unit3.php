<?php
$base_dir = "../";
$active_nav = "server";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 3: ผู้ใช้ กลุ่ม และสิทธิ์</title>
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
            <h2>หน่วยที่ 3: ผู้ใช้ กลุ่ม และสิทธิ์</h2>
            <p>สัปดาห์ที่ 3 | เวลาเรียน 5 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>ให้สิทธิ์กับกลุ่ม ไม่ใช่ทีละคน</strong> คนย้ายฝ่ายหรือลาออก แก้เพียงรายชื่อในกลุ่ม</p>
                    <p><strong>ต้องผ่านทุกโฟลเดอร์ก่อนถึงไฟล์</strong> เปิดไฟล์ไม่ได้ให้ดูตั้งแต่ชั้นบนสุดลงมา</p>
                    <p><strong>ให้เท่าที่จำเป็น</strong> 777 และ sudo แบบไม่จำกัดทำให้ปัญหาหายชั่วคราว แต่เปิดช่องทั้งเครื่อง</p>
                </div>
            </section>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบาย UID, กลุ่มหลัก และกลุ่มเสริมได้<br>2. อ่านและแปลงสิทธิ์ rwx เป็นตัวเลขได้ ทั้งของไฟล์และโฟลเดอร์<br>3. อธิบายลำดับที่ระบบใช้ตรวจสิทธิ์ได้<br>4. อธิบายหน้าที่ของ umask, SGID, Sticky bit และ Default ACL ได้<br>5. อธิบายหลักสิทธิ์เท่าที่จำเป็นและความเสี่ยงของ sudo ได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. สร้างบัญชีและกลุ่มจากไฟล์รายชื่อ และบังคับเปลี่ยนรหัสผ่านได้<br>2. ทำโฟลเดอร์ร่วมของฝ่ายด้วย SGID และ ACL ได้ตรงตามที่กำหนด<br>3. กำหนดสิทธิ์ sudo เฉพาะคำสั่งและตรวจบันทึกการใช้ได้<br>4. ปิดบัญชีและโอนไฟล์เมื่อพนักงานลาออก และหาสาเหตุที่เปิดไฟล์ไม่ได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. ไม่แก้ปัญหาด้วยการเปิดสิทธิ์ให้ทุกคน<br>2. รักษาความลับของรหัสผ่าน และไม่ใช้บัญชีร่วมกัน</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 3</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-3-1">เรื่องที่ 3.1: บัญชีผู้ใช้และ UID</a></li>
                    <li><a href="#topic-3-2">เรื่องที่ 3.2: กลุ่มหลักและกลุ่มเสริม</a></li>
                    <li><a href="#topic-3-3">เรื่องที่ 3.3: สิทธิ์ r w x</a></li>
                    <li><a href="#topic-3-4">เรื่องที่ 3.4: umask และบิตพิเศษ</a></li>
                    <li><a href="#topic-3-5">เรื่องที่ 3.5: Access Control List (ACL)</a></li>
                    <li><a href="#topic-3-6">เรื่องที่ 3.6: root, sudo และสิทธิ์เท่าที่จำเป็น</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: บัญชีและโฟลเดอร์ร่วมของบริษัท (8 ขั้นตอน)</a></li>
                    <li><a href="#review">คำถามทบทวน</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>หน่วยนี้มี<strong>แบบฝึก 3 ชุด</strong>ในหน้าเว็บ: ใครเข้าถึงไฟล์ได้, คำนวณสิทธิ์สำหรับ chmod และควรให้ sudo หรือไม่ <strong>ทายก่อน</strong>แล้วค่อยกดดูคำตอบ</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <h4 class="topic-title" id="topic-3-1">เรื่องที่ 3.1: บัญชีผู้ใช้และ UID</h4>
                <p>เครื่องแม่ข่ายมีผู้ใช้หลายคน แต่ละคนต้องมีบัญชีของตนเอง เพื่อให้รู้ว่าใครทำอะไร และปิดสิทธิ์ทีละคนได้ Linux จำผู้ใช้ด้วย<strong>หมายเลข UID</strong> ชื่อเป็นเพียงป้ายให้คนอ่าน:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="16%">UID</th><th width="26%">ตัวอย่าง</th><th>ใช้กับ</th></tr>
                    <tr><td>0</td><td>root</td><td>ผู้ดูแลสูงสุด</td></tr>
                    <tr><td>1–999</td><td>www-data, sshd</td><td>บัญชีของบริการ แยกไว้เพื่อให้บริการที่ถูกเจาะเข้าถึงได้เฉพาะของตนเอง</td></tr>
                    <tr><td>1000 ขึ้นไป</td><td>sysadmin, somchai</td><td>คนจริง</td></tr>
                </table>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="20%">ไฟล์</th><th width="38%">เก็บ</th><th>ใครอ่านได้</th></tr>
                    <tr><td><code class="inline-code">/etc/passwd</code></td><td>ชื่อ, UID, บ้าน และ Shell</td><td>ทุกคนอ่านได้ ไม่มีรหัสผ่านอยู่ในนี้แล้ว</td></tr>
                    <tr><td><code class="inline-code">/etc/shadow</code></td><td>รหัสผ่านที่เข้ารหัสแบบ Hash และวันหมดอายุ</td><td>เฉพาะ root และกลุ่ม shadow</td></tr>
                    <tr><td><code class="inline-code">/etc/group</code></td><td>ชื่อกลุ่มและสมาชิก</td><td>ทุกคนอ่านได้</td></tr>
                </table>
                <p>Hash คำนวณกลับเป็นรหัสผ่านเดิมไม่ได้โดยตรง แต่ผู้ที่ได้ไฟล์ shadow ไปจะทดลองเดาได้ไม่จำกัดครั้ง รหัสผ่านที่ยาวจึงยังสำคัญ</p>
                <h4 class="topic-title" id="topic-3-2">เรื่องที่ 3.2: กลุ่มหลักและกลุ่มเสริม</h4>
                <p>ให้สิทธิ์กับ<strong>กลุ่ม</strong>ตามหน้าที่ ไม่ใช่ทีละคน เมื่อมีพนักงานเข้าใหม่หรือย้ายฝ่าย แก้เพียงรายชื่อในกลุ่ม ไม่ต้องไล่แก้ทุกไฟล์ ผู้ใช้หนึ่งคนมี<strong>กลุ่มหลัก</strong>หนึ่งกลุ่ม ซึ่งเป็นกลุ่มของไฟล์ที่สร้างใหม่ และมี<strong>กลุ่มเสริม</strong>ได้หลายกลุ่ม Ubuntu สร้างกลุ่มหลักชื่อเดียวกับผู้ใช้ให้แต่ละคน ไฟล์ใหม่ของ somchai จึงเป็นของกลุ่ม somchai ไม่ใช่กลุ่มฝ่ายขาย</p>
                <h4 class="topic-title" id="topic-3-3">เรื่องที่ 3.3: สิทธิ์ r w x</h4>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit3-mode.svg" alt="ตัวอย่าง -rw-r----- ของ plan.txt แบ่งเป็นชนิดไฟล์ สิทธิ์เจ้าของ rw- เท่ากับ 6 สิทธิ์กลุ่ม r-- เท่ากับ 4 และคนอื่น --- เท่ากับ 0" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 3.1:</strong> สิทธิ์สามชุด ชุดละสามตัว
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>ตัวอักษรเดียวกันมีความหมายต่างกันระหว่างไฟล์กับโฟลเดอร์ ซึ่งเป็นจุดที่เข้าใจผิดบ่อย:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="16%">สิทธิ์</th><th width="28%">กับไฟล์</th><th>กับโฟลเดอร์</th></tr>
                    <tr><td><code class="inline-code">r</code> = 4</td><td>อ่านเนื้อหา</td><td>ดูรายชื่อไฟล์</td></tr>
                    <tr><td><code class="inline-code">w</code> = 2</td><td>แก้เนื้อหา</td><td>สร้าง เปลี่ยนชื่อ และ<strong>ลบ</strong>ไฟล์ข้างใน (ต้องมี <code class="inline-code">x</code> ด้วย)</td></tr>
                    <tr><td><code class="inline-code">x</code> = 1</td><td>รันเป็นโปรแกรม</td><td>เข้าไปข้างในและเข้าถึงไฟล์</td></tr>
                </table>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit3-check.svg" alt="ต้องผ่านสิทธิ์ x ทุกโฟลเดอร์ก่อน จากนั้นถ้าเป็นเจ้าของใช้สิทธิ์เจ้าของ ถ้าอยู่ในกลุ่มใช้สิทธิ์กลุ่ม ไม่ตรงทั้งสองใช้สิทธิ์คนอื่น" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 3.2:</strong> ใช้ชุดสิทธิ์เพียงชุดเดียว ไม่นำมารวมกัน
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <div id="access-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-3-4">เรื่องที่ 3.4: umask และบิตพิเศษ</h4>
                <p><strong>umask</strong> คือสิทธิ์ที่ถูกหักออกตอนสร้างไฟล์ ไฟล์ใหม่เริ่มจาก 666 และโฟลเดอร์เริ่มจาก 777 เมื่อ umask เป็น <code class="inline-code">0002</code> จะได้ 664 และ 775 ถ้าเป็น <code class="inline-code">0022</code> จะได้ 644 และ 755</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="16%">บิต</th><th width="24%">เห็นใน ls -l</th><th>ผล</th></tr>
                    <tr><td>SGID (2)</td><td><code class="inline-code">drwxrws---</code></td><td>ไฟล์ใหม่ในโฟลเดอร์ได้กลุ่มเดียวกับโฟลเดอร์ ใช้กับโฟลเดอร์ทำงานร่วมกัน</td></tr>
                    <tr><td>Sticky (1)</td><td><code class="inline-code">drwxrwxrwt</code></td><td>ลบได้เฉพาะไฟล์ของตนเอง เช่น <code class="inline-code">/tmp</code></td></tr>
                    <tr><td>SUID (4)</td><td><code class="inline-code">-rwsr-xr-x</code></td><td>โปรแกรมทำงานในสิทธิ์ของเจ้าของไฟล์ เช่น <code class="inline-code">/usr/bin/passwd</code> ไม่ควรตั้งเอง</td></tr>
                </table>
                <div id="chmod-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> ตั้งสิทธิ์โฟลเดอร์ในโจทย์ข้อ 2 เป็น 2660 ระบบแสดงอักษรใดแทน <code class="inline-code">s</code> และโฟลเดอร์นั้นใช้งานได้หรือไม่</div>
                <h4 class="topic-title" id="topic-3-5">เรื่องที่ 3.5: Access Control List (ACL)</h4>
                <p>สิทธิ์แบบเดิมมีเจ้าของเดียวและกลุ่มเดียว ถ้าฝ่ายบัญชีต้องอ่านไฟล์ฝ่ายขายได้โดยแก้ไม่ได้ จะตั้งไม่ได้นอกจากเปิดให้คนอื่นทั้งหมด <strong>ACL</strong> เพิ่มรายชื่อผู้ใช้หรือกลุ่มได้หลายรายการ และ <strong>Default ACL</strong> ของโฟลเดอร์จะถูกส่งต่อให้ไฟล์ที่สร้างใหม่:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit3-sgid.svg" alt="แบบ 770 ไฟล์ใหม่เป็นของกลุ่ม somchai จึงแก้ไม่ได้ แบบ SGID ได้กลุ่ม sales แต่สิทธิ์ขึ้นกับ umask แบบ SGID ร่วมกับ Default ACL แก้ได้ทุกครั้ง" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 3.3:</strong> SGID กำหนดกลุ่ม ส่วน Default ACL กำหนดสิทธิ์
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>เครื่องหมาย <code class="inline-code">+</code> ท้าย <code class="inline-code">ls -l</code> บอกว่ามี ACL ต้องดูด้วย <code class="inline-code">getfacl</code> บรรทัด <strong>mask</strong> คือเพดานของทุกกลุ่มและผู้ใช้ที่เพิ่มเข้ามา ถ้า mask เป็น <code class="inline-code">r-x</code> รายการที่ให้ <code class="inline-code">rwx</code> จะใช้ได้จริงเพียง <code class="inline-code">r-x</code></p>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=acl&amp;f=1" target="_blank" rel="noopener">ACL Configuration จาก server-world.info</a> (ภาษาอังกฤษ)</p>
                <h4 class="topic-title" id="topic-3-6">เรื่องที่ 3.6: root, sudo และสิทธิ์เท่าที่จำเป็น</h4>
                <p>Ubuntu ปิดรหัสผ่านของ root ไว้ ผู้ดูแลเข้าด้วยบัญชีตนเองแล้วใช้ <code class="inline-code">sudo</code> เฉพาะคำสั่งที่ต้องใช้สิทธิ์สูง จึงรู้ว่าใครเป็นคนสั่ง และไม่ต้องบอกรหัสผ่าน root ให้ใคร:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit3-sudo.svg" alt="krit ในกลุ่ม it สั่ง sudo ระบบตรวจ sudoers.d ถ้าอนุญาตจึงทำงานในสิทธิ์ root และบันทึกใน journal ถ้าไม่อยู่ในรายการจะปฏิเสธ" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 3.4:</strong> sudo ตรวจรายการอนุญาตก่อนทุกครั้ง
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p><strong>หลักสิทธิ์เท่าที่จำเป็น (Least Privilege)</strong> คือให้เฉพาะสิ่งที่งานต้องใช้ และเอาคืนเมื่อหมดหน้าที่ ระวังคำสั่งที่เปิดโปรแกรมอื่นต่อได้ เพราะให้คำสั่งเดียวอาจเท่ากับให้ root ทั้งเครื่อง:</p>
                <div id="sudo-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <p>Ubuntu 26.04 ใช้ <strong>sudo-rs</strong> ซึ่งเขียนใหม่ด้วยภาษา Rust คำสั่งหลักเหมือนเดิม แต่บางอย่างจากบทความเก่าใช้ไม่ได้ เช่น ใส่ <code class="inline-code">*</code> ในอาร์กิวเมนต์ของคำสั่งที่อนุญาต</p>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน: บัญชีและโฟลเดอร์ร่วมของบริษัท</h3>
                <p>ใช้ <strong>server01</strong> ที่มีดิสก์ข้อมูล <code>/srv/data</code> และไฟล์ <code>~/unit2-lab</code> จากหน่วยที่ 2 โฟลเดอร์ที่สร้างวันนี้จะนำไปแชร์ให้ Windows ในหน่วยที่ 10 ผลลัพธ์ในบทเรียนมาจาก Ubuntu Server 26.04.1 หมายเลข UID และวันที่อาจต่างจากนี้</p>
                <p>📦 ชุดไฟล์แล็บ: <a href="assets/lab/unit3-lab.tar.gz" download>unit3-lab.tar.gz</a> (2 KB) มีสคริปต์สร้างบัญชีจาก CSV และสคริปต์สร้างปัญหา ชื่อพนักงานเป็นชื่อสมมุติ</p>
                <p><strong>สิ่งที่บริษัทต้องการ:</strong></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="14%">โฟลเดอร์</th><th>ฝ่ายขาย: somchai, malee</th><th>ฝ่ายบัญชี: anan, pim</th><th>ฝ่าย IT: krit, nok</th></tr>
                    <tr><td><code class="inline-code">sales</code></td><td>อ่านและเขียน</td><td>อ่านอย่างเดียว</td><td>เข้าไม่ได้</td></tr>
                    <tr><td><code class="inline-code">account</code></td><td>เข้าไม่ได้</td><td>อ่านและเขียน</td><td>เข้าไม่ได้</td></tr>
                    <tr><td><code class="inline-code">it</code></td><td>เข้าไม่ได้</td><td>เข้าไม่ได้</td><td>อ่านและเขียน</td></tr>
                    <tr><td><code class="inline-code">public</code></td><td>วางไฟล์ได้ ลบของคนอื่นไม่ได้</td><td>วางไฟล์ได้ ลบของคนอื่นไม่ได้</td><td>วางไฟล์ได้ ลบของคนอื่นไม่ได้</td></tr>
                </table>
                <p class="read-more">📖 อ้างอิงแล็บ: <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=initial_conf&amp;f=1" target="_blank" rel="noopener">Add User Accounts</a> และ <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=acl&amp;f=1" target="_blank" rel="noopener">ACL Configuration</a> จาก server-world.info (ภาษาอังกฤษ)</p>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>สำรวจบัญชีที่มีอยู่ (25 นาที)</strong>
                        <p>เปิดเครื่อง ทำ Snapshot ชื่อ <code class="inline-code">03-before-unit3</code> แล้วดูบัญชีของตนเอง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>id
getent passwd sysadmin
sudo passwd -S sysadmin
ls -l /etc/passwd /etc/shadow</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>uid=1000(sysadmin) gid=1000(sysadmin) groups=1000(sysadmin),4(adm),24(cdrom),27(sudo),30(dip),46(plugdev),100(users),101(lxd)
sysadmin:x:1000:1000:Student One:/home/sysadmin:/bin/bash
sysadmin P 2026-12-19 0 99999 7 -1
-rw-r--r-- 1 root root   1749 Dec 19 15:16 /etc/passwd
-rw-r----- 1 root shadow  946 Dec 19 15:34 /etc/shadow</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="28%">ช่องใน passwd</th><th>ความหมาย</th></tr>
                    <tr><td><code class="inline-code">sysadmin</code></td><td>ชื่อ</td></tr>
                    <tr><td><code class="inline-code">x</code></td><td>รหัสผ่านย้ายไปอยู่ใน /etc/shadow</td></tr>
                    <tr><td><code class="inline-code">1000:1000</code></td><td>UID และ GID ของกลุ่มหลัก</td></tr>
                    <tr><td><code class="inline-code">Student One</code></td><td>ชื่อจริง</td></tr>
                    <tr><td><code class="inline-code">/home/sysadmin</code></td><td>บ้าน</td></tr>
                    <tr><td><code class="inline-code">/bin/bash</code></td><td>Shell ที่เปิดเมื่อเข้าระบบ ถ้าเป็น <code class="inline-code">nologin</code> จะเข้าไม่ได้</td></tr>
                </table>
                        <p>กลุ่ม <code class="inline-code">sudo</code> คือเหตุผลที่ sysadmin ใช้ <code class="inline-code">sudo</code> ได้ และ <code class="inline-code">adm</code> อ่าน Log ได้ ต่อไปแยกบัญชีคนจริงออกจากบัญชีบริการ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>wc -l /etc/passwd
awk -F: '$3&gt;=1000 &amp;&amp; $3&lt;60000 {print $1, $3, $7}' /etc/passwd</pre>
</div>
                        <p>มีกว่า 30 บัญชีแต่เป็นคนจริงเพียงหนึ่งบัญชี ที่เหลือเป็นของบริการ ส่วนใหญ่ใช้ Shell <code class="inline-code">nologin</code> จึงเข้าระบบไม่ได้</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ห้ามแก้ /etc/passwd หรือ /etc/shadow ด้วย nano</strong>: พิมพ์ผิดหนึ่งช่องอาจทำให้เข้าเครื่องไม่ได้ ใช้ <code class="inline-code">usermod</code>, <code class="inline-code">passwd</code> และ <code class="inline-code">chage</code> แทน</li>
                                <li><strong>กลุ่ม <code class="inline-code">lxd</code> และ <code class="inline-code">docker</code></strong>: สมาชิกยกระดับเป็น root ได้ อย่าเพิ่มผู้ใช้ทั่วไปเข้ากลุ่มเหล่านี้</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>สร้างกลุ่มและบัญชีพนักงาน (35 นาที)</strong>
                        <p>สร้างคนแรกด้วยมือเพื่อให้เห็นทุกส่วน <code class="inline-code">-m</code> สร้างบ้าน <code class="inline-code">-s</code> กำหนด Shell และ <code class="inline-code">-c</code> ใส่ชื่อจริง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo groupadd sales
sudo useradd -m -s /bin/bash -c "Somchai Jaidee" somchai
sudo usermod -aG sales somchai
id somchai
ls -ld /home/somchai</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>uid=1001(somchai) gid=1002(somchai) groups=1002(somchai),1001(sales)
drwxr-x--- 2 somchai somchai 4096 Dec 19 17:14 /home/somchai</pre>
</div>
                        <p><strong><code class="inline-code">-aG</code> ต้องมี <code class="inline-code">a</code> เสมอ</strong> ถ้าใช้ <code class="inline-code">-G</code> อย่างเดียว กลุ่มเสริมเดิมจะถูกแทนที่ทั้งหมด ถ้าทำกับ sysadmin จะหลุดจากกลุ่ม sudo ทันที</p>
                        <p>อีก 5 คนสร้างจากไฟล์ CSV ส่งชุดไฟล์แล็บเข้าเครื่อง แล้ว<strong>อ่านสคริปต์ก่อนรัน</strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell (ในโฟลเดอร์ที่เก็บไฟล์)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>scp .\unit3-lab.tar.gz sysadmin@172.16.3.143:</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ~
tar -xzf unit3-lab.tar.gz
cd unit3-lab
cat add-users.sh
sudo bash add-users.sh ~/unit2-lab/docs/employees.csv
getent group sales account it</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>มีอยู่แล้ว  somchai
สร้างแล้ว  malee
สร้างแล้ว  anan
สร้างแล้ว  pim
สร้างแล้ว  krit
สร้างแล้ว  nok
sales:x:1001:somchai,malee
account:x:1004:anan,pim
it:x:1007:krit,nok</pre>
</div>
                        <p>บัญชีใหม่ยังไม่มีรหัสผ่าน จึงเข้าไม่ได้ ตั้งรหัสชั่วคราวแล้วบังคับให้เปลี่ยนเมื่อเข้าครั้งแรก ผู้ดูแลจะได้ไม่รู้รหัสผ่านจริงของพนักงาน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo passwd somchai
sudo chage -d 0 somchai
sudo passwd malee</pre>
</div>
                        <p>จาก Windows เปิด PowerShell <strong>หน้าต่างใหม่</strong> แล้วเข้าด้วย <code class="inline-code">ssh somchai@172.16.3.143</code> ระบบจะให้เปลี่ยนรหัสผ่านแล้วตัดการเชื่อมต่อ ให้เข้าใหม่ด้วยรหัสที่ตั้งเอง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>WARNING: Your password has expired.
You must change your password now and log in again!
Changing password for somchai.
Current password:
New password:
Retype new password:
passwd: password updated successfully</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>เข้าแล้วไม่มีบ้าน และไม่มีสีหรือ Tab</strong>: ลืม <code class="inline-code">-m</code> และ <code class="inline-code">-s</code> ตอน <code class="inline-code">useradd</code> จึงได้ <code class="inline-code">/bin/sh</code> ลบแล้วสร้างใหม่ หรือใช้ <code class="inline-code">adduser ชื่อ</code> ซึ่งถามทีละข้อและสร้างให้ครบ</li>
                                <li><strong><code class="inline-code">You must choose a longer password</code></strong>: ผู้ใช้ทั่วไปตั้งรหัสสั้นเกินไปไม่ได้</li>
                                <li><strong>เพิ่มเข้ากลุ่มแล้วยังไม่ได้สิทธิ์</strong>: กลุ่มใหม่มีผลเมื่อเข้าระบบครั้งถัดไป ออกแล้วเข้าใหม่ และตรวจด้วย <code class="inline-code">id</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>ทดลอง rwx กับไฟล์และโฟลเดอร์ (35 นาที)</strong>
                        <p>ทำในบัญชี sysadmin <strong>ทายผลก่อนกด Enter ทุกบรรทัด</strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>mkdir -p ~/perm/d
echo secret &gt; ~/perm/d/f.txt
stat -c '%a %A %U:%G %n' ~/perm/d ~/perm/d/f.txt</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="32%">ตั้งสิทธิ์</th><th width="34%">ลอง</th><th>ผล</th></tr>
                    <tr><td><code class="inline-code">chmod 644 ~/perm/d</code></td><td><code class="inline-code">ls ~/perm/d</code> และ <code class="inline-code">cat ~/perm/d/f.txt</code></td><td>เห็นชื่อไฟล์ แต่อ่านไม่ได้ เพราะไม่มี <code class="inline-code">x</code></td></tr>
                    <tr><td><code class="inline-code">chmod 311 ~/perm/d</code></td><td><code class="inline-code">ls ~/perm/d</code> และ <code class="inline-code">cat ~/perm/d/f.txt</code></td><td>ดูรายชื่อไม่ได้ แต่อ่านได้ถ้ารู้ชื่อ</td></tr>
                    <tr><td><code class="inline-code">chmod 755 ~/perm/d</code> และ <code class="inline-code">chmod 400 ~/perm/d/f.txt</code></td><td><code class="inline-code">echo x &gt;&gt; ~/perm/d/f.txt</code> และ <code class="inline-code">rm -f ~/perm/d/f.txt</code></td><td>แก้ไม่ได้ แต่<strong>ลบได้</strong> เพราะการลบใช้สิทธิ์ของโฟลเดอร์</td></tr>
                </table>
                        <p>สิทธิ์ <code class="inline-code">x</code> ของไฟล์จำเป็นเมื่อจะรันสคริปต์โดยตรง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>echo 'echo hello' &gt; ~/perm/h.sh
~/perm/h.sh
chmod u+x ~/perm/h.sh
~/perm/h.sh
stat -c '%a %A' ~/perm/h.sh</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-bash: /home/sysadmin/perm/h.sh: Permission denied
hello
764 -rwxrw-r--</pre>
</div>
                        <p>เขียนได้สองแบบ: ตัวเลขตั้งใหม่ทั้งหมด เช่น <code class="inline-code">chmod 640</code> ส่วนสัญลักษณ์แก้เฉพาะบางส่วน เช่น <code class="inline-code">u+x</code>, <code class="inline-code">g-w</code>, <code class="inline-code">o=</code> (เอาสิทธิ์ของคนอื่นออกทั้งหมด)</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">chmod 777</code> แล้วใช้ได้</strong>: ไม่ใช่การแก้ปัญหา เพราะทุกบัญชีรวมทั้งบริการที่ถูกเจาะจะแก้ไฟล์ได้ ให้หาว่าใครควรได้สิทธิ์ แล้วให้ผ่านกลุ่ม</li>
                                <li><strong><code class="inline-code">chmod -R 644</code> แล้วเข้าโฟลเดอร์ไม่ได้</strong>: โฟลเดอร์เสีย <code class="inline-code">x</code> ใช้ <code class="inline-code">chmod -R u=rwX,g=rX,o=</code> ตัว <code class="inline-code">X</code> ใหญ่ให้ <code class="inline-code">x</code> กับโฟลเดอร์ และไฟล์ที่มี <code class="inline-code">x</code> อยู่แล้วเท่านั้น</li>
                                <li><strong>ทดสอบด้วย sudo แล้วผ่านหมด</strong>: root ข้ามการตรวจ ต้องทดสอบในบัญชีของผู้ใช้</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>โฟลเดอร์ของแต่ละฝ่าย และ SGID (35 นาที)</strong>
                        <p>สร้างโฟลเดอร์แล้วมอบให้กลุ่ม เริ่มจากแบบ 770 เพื่อดูปัญหาก่อน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo mkdir -p /srv/data/share/{sales,account,it,public}
cd /srv/data/share
sudo chgrp sales sales
sudo chgrp account account
sudo chgrp it it
sudo chmod 770 sales account it
ls -l</pre>
</div>
                        <p><code class="inline-code">sudo -iu ชื่อ</code> สั่งงานในบัญชีอื่นโดยไม่ต้องรู้รหัสผ่าน ใช้ทดสอบสิทธิ์ได้สะดวก:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo -iu somchai sh -c 'echo q1 &gt; /srv/data/share/sales/q1.txt'
sudo -iu malee sh -c 'echo more &gt;&gt; /srv/data/share/sales/q1.txt'
sudo -iu anan ls /srv/data/share/sales
sudo ls -l sales</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sh: 1: cannot create /srv/data/share/sales/q1.txt: Permission denied
ls: cannot open directory '/srv/data/share/sales': Permission denied
total 4
-rw-r--r-- 1 somchai somchai 3 Dec 19 17:11 q1.txt</pre>
</div>
                        <p>anan เข้าไม่ได้ถูกต้องแล้ว แต่ malee ซึ่งอยู่ฝ่ายเดียวกันก็แก้ไม่ได้ เพราะไฟล์เป็นของกลุ่ม somchai ใส่ SGID แล้วลองไฟล์ใหม่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo chmod 2770 sales account it
sudo chmod 1777 public
ls -l
sudo -iu somchai sh -c 'echo q2 &gt; /srv/data/share/sales/q2.txt'
sudo -iu malee sh -c 'echo more &gt;&gt; /srv/data/share/sales/q2.txt'
sudo ls -l sales</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้ (บางส่วน)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>drwxrws--- 2 root sales   4096 Dec 19 17:11 sales
drwxrwxrwt 2 root root    4096 Dec 19 17:11 public
sh: 1: cannot create /srv/data/share/sales/q2.txt: Permission denied
-rw-r--r-- 1 somchai somchai 3 Dec 19 17:11 q1.txt
-rw-r--r-- 1 somchai sales   3 Dec 19 17:11 q2.txt</pre>
</div>
                        <p><strong>กลุ่มถูกแล้ว แต่สิทธิ์กลุ่มยังเป็น <code class="inline-code">r--</code></strong> ลองสั่ง <code class="inline-code">sudo -iu somchai sh -c umask</code> ได้ <code class="inline-code">0022</code> แต่ถ้า somchai เข้าผ่าน SSH จะได้ <code class="inline-code">0002</code> แปลว่าสิทธิ์ของไฟล์ใหม่ขึ้นกับวิธีที่เข้ามา ซึ่งพึ่งไม่ได้ ขั้นตอนถัดไปจะแก้ให้แน่นอน</p>
                        <p>ทดสอบ public: ให้ somchai วางไฟล์ แล้วให้ malee ลบ ต้องได้ <code class="inline-code">Operation not permitted</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo -iu somchai sh -c 'echo hi &gt; /srv/data/share/public/memo.txt'
sudo -iu malee rm -f /srv/data/share/public/memo.txt</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>เห็น <code class="inline-code">S</code> ตัวใหญ่แทน <code class="inline-code">s</code></strong>: มี SGID แต่กลุ่มไม่มี <code class="inline-code">x</code> จึงเข้าไม่ได้ ใช้ <code class="inline-code">2770</code> ไม่ใช่ <code class="inline-code">2660</code></li>
                                <li><strong>SGID ไม่แก้ไฟล์เก่า</strong>: มีผลกับไฟล์ที่สร้างหลังตั้งค่าเท่านั้น <code class="inline-code">q1.txt</code> จึงยังเป็นกลุ่ม somchai</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>ให้ฝ่ายบัญชีอ่านได้ด้วย ACL (30 นาที)</strong>
                        <p>เครื่องมือ ACL ไม่ได้มากับ Ubuntu Server 26.04 ติดตั้งก่อน แล้วตั้งสองชุด: ชุดแรกกับโฟลเดอร์ ชุดที่สอง (<code class="inline-code">-d</code>) เป็นค่าตั้งต้นของไฟล์ใหม่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo apt install acl
sudo setfacl -m g:account:rx sales
sudo setfacl -d -m g:sales:rwx,g:account:rx sales
sudo getfacl sales</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># file: sales
# owner: root
# group: sales
# flags: -s-
user::rwx
group::rwx
group:account:r-x
mask::rwx
other::---
default:user::rwx
default:group::rwx
default:group:sales:rwx
default:group:account:r-x
default:mask::rwx
default:other::---</pre>
</div>
                        <p>ทดสอบครบทั้งสามฝ่ายกับไฟล์ใหม่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo -iu somchai sh -c 'echo q3 &gt; /srv/data/share/sales/q3.txt'
sudo -iu malee sh -c 'echo more &gt;&gt; /srv/data/share/sales/q3.txt &amp;&amp; echo malee ok'
sudo -iu anan cat /srv/data/share/sales/q3.txt
sudo -iu anan sh -c 'echo x &gt;&gt; /srv/data/share/sales/q3.txt'
sudo -iu krit cat /srv/data/share/sales/q3.txt</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>malee ok
q3
more
sh: 1: cannot create /srv/data/share/sales/q3.txt: Permission denied
cat: /srv/data/share/sales/q3.txt: Permission denied</pre>
</div>
                        <p>ตรงตามตารางของบริษัท แม้ umask เป็น 0022 เพราะโฟลเดอร์ที่มี Default ACL จะใช้ค่านี้แทน umask ต่อไปแก้ไฟล์เก่าที่ค้างอยู่ <code class="inline-code">X</code> ตัวใหญ่ให้ <code class="inline-code">x</code> เฉพาะโฟลเดอร์และไฟล์ที่รันได้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo setfacl -R -m g:sales:rwX,g:account:rX sales
sudo ls -l sales</pre>
</div>
                        <p><strong>ลองดูผลของ mask:</strong> สั่ง <code class="inline-code">sudo chmod 2750 sales</code> แล้วดู <code class="inline-code">getfacl</code> จะเห็น <code class="inline-code">#effective:r-x</code> ต่อท้ายกลุ่มที่เคยได้ <code class="inline-code">rwx</code> เพราะบนไฟล์ที่มี ACL เลขช่องกลาง<strong>เปลี่ยน mask</strong> ไม่ใช่สิทธิ์ของกลุ่ม แก้กลับด้วย <code class="inline-code">sudo chmod 2770 sales</code></p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">setfacl: command not found</code></strong>: ยังไม่ได้ติดตั้งแพ็กเกจ <code class="inline-code">acl</code></li>
                                <li><strong>ตั้ง Default ACL แล้วไฟล์เก่ายังอ่านไม่ได้</strong>: มีผลกับไฟล์ใหม่เท่านั้น ต้องใช้ <code class="inline-code">-R</code> กับไฟล์เดิม</li>
                                <li><strong>ตั้งผิดอยากเริ่มใหม่</strong>: <code class="inline-code">sudo setfacl -b sales</code> ลบ ACL ทั้งหมดของโฟลเดอร์</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>ให้ฝ่าย IT ใช้ sudo เท่าที่จำเป็น (30 นาที)</strong>
                        <p>ฝ่าย IT ต้องเริ่มบริการ SSH ใหม่ได้ แต่ไม่ต้องทำอย่างอื่น <strong>เปิด SSH อีกหน้าต่างค้างไว้ก่อน</strong> เผื่อแก้ผิด แล้วสร้างไฟล์ด้วย <code class="inline-code">visudo</code> ซึ่งตรวจไวยากรณ์ก่อนบันทึก:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo passwd krit
sudo visudo -f /etc/sudoers.d/it-helpdesk</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/sudoers.d/it-helpdesk</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>%it ALL=(root) /usr/bin/systemctl restart ssh.service</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="30%">ส่วน</th><th>ความหมาย</th></tr>
                    <tr><td><code class="inline-code">%it</code></td><td>สมาชิกกลุ่ม it (<code class="inline-code">%</code> หมายถึงกลุ่ม)</td></tr>
                    <tr><td><code class="inline-code">ALL=</code></td><td>ใช้ได้บนเครื่องใดก็ตามที่มีไฟล์นี้</td></tr>
                    <tr><td><code class="inline-code">(root)</code></td><td>ทำงานในสิทธิ์ของ root</td></tr>
                    <tr><td><code class="inline-code">/usr/bin/systemctl ...</code></td><td>เส้นทางเต็มพร้อมอาร์กิวเมนต์ ต้องตรงทุกคำ</td></tr>
                </table>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo visudo -c
su - krit
sudo -l
sudo systemctl restart ssh.service &amp;&amp; echo DONE
sudo systemctl stop ssh.service
exit</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>/etc/sudoers: parsed OK
User krit may run the following commands on server01:
    (root) /usr/bin/systemctl restart ssh.service
DONE
sudo: I'm sorry krit. I'm afraid I can't do that</pre>
</div>
                        <p>ดูประวัติการใช้ว่าใครสั่งอะไร:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo journalctl -t sudo --since today --no-pager | grep krit</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Dec 19 17:13:15 server01 sudo[3173]: krit : TTY=/dev/pts/0 ; PWD=/home/krit ; USER=root ; COMMAND=/usr/bin/systemctl restart ssh.service</pre>
</div>
                        <p>ขณะจัดทำบทเรียน คำสั่งที่ถูกปฏิเสธไม่มีบรรทัดของตนเองใน Log นี้ จึงใช้ยืนยันได้เฉพาะสิ่งที่ทำสำเร็จ</p>
                        <p><strong>ทดลองช่องโหว่:</strong> เพิ่มอีกบรรทัดใน it-helpdesk ด้วย <code class="inline-code">visudo</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/sudoers.d/it-helpdesk (เพิ่มชั่วคราว)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>%it ALL=(root) /usr/bin/less /var/log/syslog</pre>
</div>
                        <p>เข้าเป็น krit สั่ง <code class="inline-code">sudo less /var/log/syslog</code> แล้วพิมพ์ <code class="inline-code">!whoami</code> ตามด้วย Enter จะได้ <code class="inline-code">root</code> แปลว่าให้อ่าน Log เพียงไฟล์เดียว แต่ krit สั่งงานเป็น root ได้ทุกอย่าง <strong>ลบบรรทัดนี้ทันที</strong> ถ้าต้องให้อ่าน Log ให้ใช้ <code class="inline-code">sudo usermod -aG adm krit</code> แทน</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">syntax error</code> ตอนออกจาก visudo</strong>: เลือกแก้ไขต่อ อย่าบันทึกไฟล์ที่ผิด และอย่าแก้ไฟล์ในโฟลเดอร์นี้ด้วย nano โดยตรง</li>
                                <li><strong><code class="inline-code">wildcards are not allowed in command arguments</code></strong>: sudo-rs ของ 26.04 ไม่รับ <code class="inline-code">*</code> ในอาร์กิวเมนต์ ให้ระบุทีละคำสั่ง</li>
                                <li><strong>สั่ง <code class="inline-code">systemctl restart ssh</code> แล้วถูกปฏิเสธ</strong>: ข้อความต้องตรงกับที่อนุญาต คือ <code class="inline-code">ssh.service</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>พนักงานลาออก: ปิดบัญชีและส่งต่อไฟล์ (25 นาที)</strong>
                        <p>malee ลาออกวันนี้ <strong>ปิดก่อน ลบทีหลัง</strong> เพราะถ้าลบทันที ไฟล์จะเหลือแต่ตัวเลข UID และตรวจย้อนหลังยาก ให้ malee สร้างไฟล์ไว้ก่อนหนึ่งไฟล์ แล้วปิดบัญชี:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo -iu malee sh -c 'echo deal &gt; /srv/data/share/sales/malee-deal.txt'
sudo usermod -L -e 1 malee
sudo passwd -S malee
sudo loginctl terminate-user malee</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="24%">ตัวเลือก</th><th>ผล</th></tr>
                    <tr><td><code class="inline-code">-L</code></td><td>ล็อกรหัสผ่าน แต่<strong>ยังเข้าด้วยกุญแจ SSH ได้</strong></td></tr>
                    <tr><td><code class="inline-code">-e 1</code></td><td>ให้บัญชีหมดอายุตั้งแต่ 2 ม.ค. 1970 จึงเข้าระบบไม่ได้ แม้มีกุญแจ SSH</td></tr>
                    <tr><td><code class="inline-code">terminate-user</code></td><td>ตัดหน้าต่างที่ยังเปิดค้าง ถ้าไม่ได้เข้าอยู่จะแจ้งว่า <code class="inline-code">not logged in</code> ซึ่งปกติ</td></tr>
                </table>
                        <p>ลองเข้าด้วย <code class="inline-code">ssh malee@...</code> ต้องได้ <code class="inline-code">Your account has expired; please contact your system administrator.</code> ต่อไปสำรองบ้าน โอนไฟล์งานให้ somchai แล้วลบบัญชี:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo find /srv/data -user malee
sudo tar -czf /srv/data/backup/home-malee.tar.gz -C /home malee
sudo tar -tzf /srv/data/backup/home-malee.tar.gz
sudo find /srv/data -user malee -exec chown somchai {} +
sudo userdel -r malee
sudo find /srv/data -nouser</pre>
</div>
                        <p>คำสั่งสุดท้ายหาไฟล์ที่ไม่มีเจ้าของ ต้องไม่มีผลลัพธ์ ข้อความ <code class="inline-code">mail spool not found</code> เป็นเรื่องปกติ สำหรับพนักงานที่ยังอยู่ ตรวจและกำหนดวันหมดอายุของบัญชีชั่วคราวได้ด้วย:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo chage -l pim
sudo chage -E 2027-03-31 pim</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">userdel: user malee is currently used by process</code></strong>: ยังมีโปรแกรมทำงานอยู่ ดูด้วย <code class="inline-code">pgrep -au malee</code> แล้วใช้ <code class="inline-code">loginctl terminate-user</code></li>
                                <li><strong>ไฟล์แสดงเจ้าของเป็นตัวเลข เช่น 1005</strong>: ลบบัญชีไปแล้วแต่ไม่ได้โอนไฟล์ ถ้าผู้ใช้ใหม่ได้ UID เดียวกันจะกลายเป็นเจ้าของไฟล์เก่าทันที</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>แก้ปัญหา: เปิดไฟล์ไม่ได้ (25 นาที)</strong>
                        <p>somchai แจ้งว่าเปิด <code class="inline-code">/srv/data/share/sales/budget.txt</code> ไม่ได้ สคริปต์จะสุ่มสาเหตุหนึ่งจากสี่แบบ <strong>ห้ามใช้ chmod 777 และห้ามใช้คำสั่ง restore แทนการแก้</strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ~/unit3-lab
sudo bash break-access.sh random
sudo -iu somchai cat /srv/data/share/sales/budget.txt</pre>
</div>
                        <p>ตรวจตามลำดับนี้:</p>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>เข้าระบบได้ไหม</strong>: ให้ somchai เข้าด้วย SSH จริง และดู <code class="inline-code">sudo chage -l somchai</code></li>
                            <li><strong>ผ่านทุกโฟลเดอร์ไหม</strong>: <code class="inline-code">sudo namei -l /srv/data/share/sales/budget.txt</code> แสดงสิทธิ์ทุกชั้น</li>
                            <li><strong>อยู่กลุ่มที่ถูกต้องไหม</strong>: <code class="inline-code">id somchai</code></li>
                            <li><strong>ไฟล์เป็นของใคร และ ACL ให้จริงเท่าไร</strong>: <code class="inline-code">sudo getfacl /srv/data/share/sales/budget.txt</code> ดูคำว่า <code class="inline-code">#effective</code></li>
                        </ol>
                        <p>ทำให้ครบทั้งสี่แบบโดยใช้เลข <code class="inline-code">1</code> ถึง <code class="inline-code">4</code> แทน <code class="inline-code">random</code> ทุกครั้งต้องบอกได้ว่า<strong>หลักฐานบรรทัดใด</strong>ชี้สาเหตุ</p>
                        <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:10px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ดูเฉลยหลังแก้ได้แล้ว</summary>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>แบบที่ 1 โฟลเดอร์ชั้นบนปิด</strong>: <code class="inline-code">namei</code> แสดง <code class="inline-code">drwx------ root root share</code> แก้ด้วย <code class="inline-code">sudo chmod 755 /srv/data/share</code></li>
                            <li><strong>แบบที่ 2 หลุดจากกลุ่ม</strong>: <code class="inline-code">id</code> ไม่มี sales แก้ด้วย <code class="inline-code">sudo usermod -aG sales somchai</code> แล้วเข้าระบบใหม่</li>
                            <li><strong>แบบที่ 3 ไฟล์ถูกย้ายมาด้วย mv</strong>: ได้ <code class="inline-code">-rw------- root root</code> และ mask เป็น <code class="inline-code">---</code> เพราะ <code class="inline-code">mv</code> คงเจ้าของและสิทธิ์จากที่เดิม แก้ด้วย <code class="inline-code">sudo chgrp sales ไฟล์</code> และ <code class="inline-code">sudo chmod 660 ไฟล์</code></li>
                            <li><strong>แบบที่ 4 บัญชีหมดอายุ</strong>: <code class="inline-code">sudo -iu somchai cat</code> ยังอ่านได้ แต่ SSH แจ้งว่า <code class="inline-code">Your account has expired</code> สิทธิ์ไฟล์ไม่ได้ผิด แก้ด้วย <code class="inline-code">sudo usermod -e "" somchai</code></li>
                        </ul>
                        </details>
                        <p>จบแล้วคืนค่าด้วย <code class="inline-code">sudo bash break-access.sh restore</code> ปิดเครื่องทำ Snapshot ชื่อ <code class="inline-code">03-users-share</code> และเพิ่มใน <code class="inline-code">server01.md</code>: ตารางสิทธิ์ของบริษัท, คำสั่งที่ใช้ตั้ง, กฎ sudo และขั้นตอนเมื่อพนักงานลาออก</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ทดสอบด้วย <code class="inline-code">sudo -iu</code> ผ่าน แต่ผู้ใช้ยังแจ้งว่าใช้ไม่ได้</strong>: วิธีนี้ไม่ตรวจวันหมดอายุของบัญชี ต้องทดสอบด้วยการเข้าระบบจริง</li>
                                <li><strong>แก้ที่ไฟล์หลายรอบแล้วไม่หาย</strong>: สาเหตุมักอยู่ที่โฟลเดอร์ชั้นบน เริ่มจาก <code class="inline-code">namei -l</code> เสมอ</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไม /etc/passwd ให้ทุกคนอ่านได้ แต่ /etc/shadow ไม่ได้</summary><p style="margin:8px 0 0;">หลายคำสั่งต้องแปลง UID เป็นชื่อ จึงต้องอ่าน passwd ส่วน shadow มี Hash ของรหัสผ่าน ถ้าหลุดไปจะถูกนำไปเดาได้ไม่จำกัดครั้ง</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">สั่ง usermod -G sales sysadmin โดยไม่มี a จะเกิดอะไร</summary><p style="margin:8px 0 0;">กลุ่มเสริมเดิมทั้งหมดถูกแทนที่ sysadmin หลุดจากกลุ่ม sudo และใช้ sudo ไม่ได้เมื่อเข้าระบบใหม่ ต้องกู้ผ่าน Snapshot หรือ Recovery mode</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ไฟล์เป็น 400 ของ root แต่ผู้ใช้อื่นลบได้ เพราะอะไร</summary><p style="margin:8px 0 0;">การลบใช้สิทธิ์ w และ x ของโฟลเดอร์ที่ไฟล์อยู่ ไม่ใช่สิทธิ์ของไฟล์ ป้องกันได้ด้วย Sticky bit หรือไม่ให้ w กับโฟลเดอร์</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">SGID ทำให้ไฟล์ใหม่เป็นกลุ่มที่ถูกต้องแล้ว ทำไมยังต้องมี Default ACL</summary><p style="margin:8px 0 0;">SGID กำหนดเฉพาะกลุ่ม แต่สิทธิ์ของกลุ่มยังขึ้นกับ umask ซึ่งต่างกันตามวิธีเข้าระบบ Default ACL กำหนดสิทธิ์ให้แน่นอน</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ให้ฝ่าย IT ใช้ sudo vim กับไฟล์เดียว ปลอดภัยหรือไม่</summary><p style="margin:8px 0 0;">ไม่ปลอดภัย vim เปิด Shell จากข้างในได้ จึงเท่ากับให้ root ควรให้สิทธิ์เขียนไฟล์นั้นผ่านกลุ่มหรือ ACL</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">พนักงานลาออก ทำไมจึงใช้แค่ usermod -L ไม่พอ</summary><p style="margin:8px 0 0;">-L ล็อกเฉพาะรหัสผ่าน ถ้ามีกุญแจ SSH อยู่จะยังเข้าได้ ต้องให้บัญชีหมดอายุด้วย -e 1 และตัดหน้าต่างที่เปิดค้าง</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 3: ระบบสิทธิ์ของบริษัทที่ตรวจสอบได้</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานรายบุคคล ส่งก่อนเรียนสัปดาห์ที่ 4:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>เพิ่มฝ่ายใหม่</strong> <code class="inline-code">hr</code> มีพนักงานสมมุติ 2 คน และโฟลเดอร์ <code class="inline-code">/srv/data/share/hr</code> ที่ฝ่าย hr อ่านและเขียนได้ ฝ่ายบัญชีอ่านได้ ฝ่ายอื่นเข้าไม่ได้ ส่งไฟล์ CSV และคำสั่งที่ใช้</li>
                    <li><strong>ตารางทดสอบ</strong> อย่างน้อย 8 กรณี: ใคร ทำอะไร กับโฟลเดอร์ใด ผลที่คาด และผลจริง ต้องมีทั้งกรณีที่ต้องได้และต้องไม่ได้</li>
                    <li><strong>กฎ sudo 1 ข้อ</strong> สำหรับงานที่คิดเอง พร้อมอธิบายว่าทำไมจึงใช้ยกระดับเป็น root ไม่ได้ และผลของ <code class="inline-code">sudo -l</code></li>
                    <li><strong>รายงานเหตุเสีย</strong> 2 แบบจากขั้นตอนที่ 8 ไม่เกินแบบละ 5 บรรทัด: หลักฐานที่ชี้สาเหตุ และวิธีแก้</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 10 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• โฟลเดอร์ hr ได้สิทธิ์ตรงตามที่กำหนด ทั้งไฟล์เก่าและไฟล์ใหม่ โดยไม่ใช้ 777 (4 คะแนน)</li>
                    <li>• ตารางทดสอบครอบคลุมทั้งกรณีที่ได้และไม่ได้ และทดสอบในบัญชีผู้ใช้จริง (3 คะแนน)</li>
                    <li>• กฎ sudo ให้สิทธิ์เท่าที่จำเป็นและอธิบายความเสี่ยงได้ (2 คะแนน)</li>
                    <li>• รายงานเหตุเสียอ้างหลักฐานที่ถูกต้อง (1 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="assets/js/practice-kit.js?v=<?php echo filemtime(__DIR__ . "/assets/js/practice-kit.js"); ?>"></script>
    <script src="assets/js/permission-practice.js?v=<?php echo filemtime(__DIR__ . "/assets/js/permission-practice.js"); ?>"></script>
</body>

</html>
