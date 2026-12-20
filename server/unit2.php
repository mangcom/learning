<?php
$base_dir = "../";
$active_nav = "server";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 2: คำสั่งพื้นฐานและระบบไฟล์</title>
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
            <h2>หน่วยที่ 2: คำสั่งพื้นฐานและระบบไฟล์</h2>
            <p>สัปดาห์ที่ 2 | เวลาเรียน 5 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>รู้หน้าที่ของโฟลเดอร์ก็รู้ว่าต้องดูที่ใด</strong> ค่าตั้งอยู่ใน /etc เหตุการณ์อยู่ใน /var/log</p>
                    <p><strong>ต่อคำสั่งเล็ก ๆ เข้าด้วยกัน</strong> Pipe ช่วยตอบคำถามจาก Log หลายพันบรรทัดได้ในบรรทัดเดียว</p>
                    <p><strong>ตรวจก่อนทำสิ่งที่ย้อนไม่ได้</strong> ดูก่อนลบ สำรองก่อนแก้ และตรวจ fstab ก่อนรีบูต</p>
                </div>
            </section>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายรูปแบบของคำสั่งและค้นวิธีใช้ด้วยตนเองได้<br>2. บอกหน้าที่ของโฟลเดอร์หลักตาม FHS ได้<br>3. แยกเส้นทางเต็มกับเส้นทางสัมพัทธ์ได้<br>4. อธิบาย stdin, stdout, stderr และ Pipe ได้<br>5. อธิบายขั้นตอนจากดิสก์เปล่าถึงจุด Mount และความต่างของพื้นที่กับ inode ได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. จัดการไฟล์ แก้ไฟล์ด้วย nano และบีบอัดพร้อมทดลองกู้คืนได้<br>2. วิเคราะห์ Log ด้วย grep, awk, sort และ uniq ได้<br>3. เพิ่มดิสก์ให้ mount อัตโนมัติ และกู้เครื่องที่ fstab ผิดได้<br>4. หาสาเหตุที่บันทึกไฟล์ไม่ได้ครบทั้งสามแบบได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. ตรวจเป้าหมายก่อนสั่งลบหรือสร้างระบบไฟล์ทุกครั้ง<br>2. รายงานสิ่งที่พบจากหลักฐาน ไม่สรุปเกินข้อมูล</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 2</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-2-1">เรื่องที่ 2.1: Shell และรูปแบบของคำสั่ง</a></li>
                    <li><a href="#topic-2-2">เรื่องที่ 2.2: โครงสร้างระบบไฟล์ (FHS)</a></li>
                    <li><a href="#topic-2-3">เรื่องที่ 2.3: เส้นทางไฟล์ (Path)</a></li>
                    <li><a href="#topic-2-4">เรื่องที่ 2.4: stdin, stdout, stderr และการเปลี่ยนทิศทาง</a></li>
                    <li><a href="#topic-2-5">เรื่องที่ 2.5: ต่อคำสั่งด้วย Pipe</a></li>
                    <li><a href="#topic-2-6">เรื่องที่ 2.6: ดิสก์ ระบบไฟล์ และการ Mount</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: จัดการไฟล์ อ่าน Log และเพิ่มดิสก์ (8 ขั้นตอน)</a></li>
                    <li><a href="#review">คำถามทบทวน</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>หน่วยนี้มี<strong>แบบฝึก 3 ชุด</strong>ในหน้าเว็บ: ทายเส้นทางไฟล์, ทายทิศทางของผลลัพธ์ และต่อ Pipe กับ Log ตัวอย่าง ไม่กระทบเครื่องจริง ลองผิดได้เต็มที่</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <h4 class="topic-title" id="topic-2-1">เรื่องที่ 2.1: Shell และรูปแบบของคำสั่ง</h4>
                <p><strong>Shell</strong> คือโปรแกรมที่รับข้อความที่เราพิมพ์ แปลความ แล้วสั่งให้ระบบทำงาน Ubuntu ใช้ <strong>Bash</strong> เป็นค่าเริ่มต้น เครื่องแม่ข่ายใช้ Shell เป็นหลัก เพราะทำผ่าน SSH ได้ ทำซ้ำได้ตรงเดิม และนำคำสั่งมาเขียนเป็นสคริปต์ได้ในหน่วยที่ 13 ก่อนพิมพ์ ให้อ่านบรรทัดที่รอรับคำสั่ง เช่น <code class="inline-code">sysadmin@server01:~/unit2-lab$</code>:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="25%">ส่วน</th><th>ความหมาย</th></tr>
                    <tr><td><code class="inline-code">sysadmin</code></td><td>ผู้ใช้ที่กำลังทำงาน</td></tr>
                    <tr><td><code class="inline-code">server01</code></td><td>ชื่อเครื่อง ดูทุกครั้งเมื่อเปิดหลายหน้าต่าง</td></tr>
                    <tr><td><code class="inline-code">~/unit2-lab</code></td><td>อยู่โฟลเดอร์ใด เครื่องหมาย <code class="inline-code">~</code> คือบ้านของผู้ใช้</td></tr>
                    <tr><td><code class="inline-code">$</code></td><td>ผู้ใช้ทั่วไป ถ้าเป็น <code class="inline-code">#</code> คือ root ซึ่งสั่งได้ทุกอย่าง</td></tr>
                </table>
                <p>คำสั่งส่วนใหญ่มีรูปแบบ <strong>คำสั่ง ตัวเลือก เป้าหมาย</strong> คั่นด้วยช่องว่าง เช่น <code class="inline-code">ls -l /etc</code> หมายถึงแสดงรายการ แบบละเอียด ของโฟลเดอร์ <code class="inline-code">/etc</code> ตัวเลือกสั้นรวมกันได้ <code class="inline-code">ls -l -a</code> เท่ากับ <code class="inline-code">ls -la</code> Linux ถือว่าตัวพิมพ์ใหญ่กับเล็กต่างกัน ไม่ต้องจำทุกตัวเลือก แต่ต้องค้นเองเป็น:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="22%">ใช้</th><th>เพื่อ</th></tr>
                    <tr><td><code class="inline-code">man ls</code></td><td>คู่มือเต็ม ค้นด้วย <code class="inline-code">/คำ</code> แล้วกด <code class="inline-code">n</code> ไปตำแหน่งถัดไป ออกด้วย <code class="inline-code">q</code></td></tr>
                    <tr><td><code class="inline-code">ls --help</code></td><td>สรุปตัวเลือกแบบสั้น</td></tr>
                    <tr><td><code class="inline-code">Tab</code></td><td>เติมชื่อให้ครบ กดสองครั้งเพื่อดูตัวเลือกทั้งหมด ช่วยลดการพิมพ์ผิด</td></tr>
                    <tr><td><code class="inline-code">Ctrl+R</code></td><td>ค้นคำสั่งที่เคยพิมพ์</td></tr>
                    <tr><td><code class="inline-code">Ctrl+C</code></td><td>หยุดคำสั่งที่กำลังทำงาน</td></tr>
                </table>
                <p class="read-more">🧰 คำสั่งแยกหมวดพร้อมวิธีใช้ขั้นสูง รวมทั้ง vim, sed และเครือข่าย อยู่ในหน่วยเสริม <a href="commands.php">ชุดคำสั่งที่ต้องใช้</a></p>
                <h4 class="topic-title" id="topic-2-2">เรื่องที่ 2.2: โครงสร้างระบบไฟล์ (FHS)</h4>
                <p>Windows แยกแต่ละไดรฟ์เป็น <code class="inline-code">C:</code> และ <code class="inline-code">D:</code> ส่วน Linux มีต้นไม้เดียวเริ่มที่ <code class="inline-code">/</code> ดิสก์ทุกลูกจะถูกนำมาต่อเข้ากับโฟลเดอร์ในต้นไม้นี้ มาตรฐาน <strong>Filesystem Hierarchy Standard (FHS)</strong> กำหนดว่าอะไรควรอยู่ที่ใด:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit2-fhs.svg" alt="ใต้ / มี /home บ้านของผู้ใช้, /etc ไฟล์ตั้งค่า, /var ข้อมูลที่โตขึ้นเรื่อย ๆ เช่น log, /srv ข้อมูลที่แชร์, /usr โปรแกรม และ /tmp ไฟล์ชั่วคราว" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 2.1:</strong> รู้ว่าไฟล์อยู่ที่ใดจากหน้าที่ของมัน
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>เมื่อมีปัญหาจึงรู้ว่าควรเริ่มดูที่ใด บริการตั้งค่าผิดให้ดู <code class="inline-code">/etc</code> อยากรู้ว่าเกิดอะไรขึ้นให้ดู <code class="inline-code">/var/log</code> ส่วน <code class="inline-code">/proc</code> กับ <code class="inline-code">/dev</code> ไม่ใช่ไฟล์บนดิสก์ แต่เป็นช่องทางอ่านข้อมูลของ Kernel และอุปกรณ์</p>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://refspecs.linuxfoundation.org/FHS_3.0/fhs/index.html" target="_blank" rel="noopener">Filesystem Hierarchy Standard 3.0</a> (ภาษาอังกฤษ)</p>
                <h4 class="topic-title" id="topic-2-3">เรื่องที่ 2.3: เส้นทางไฟล์ (Path)</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="24%">แบบ</th><th width="30%">ตัวอย่าง</th><th>ลักษณะ</th></tr>
                    <tr><td>เส้นทางเต็ม (Absolute)</td><td><code class="inline-code">/home/sysadmin/unit2-lab</code></td><td>เริ่มด้วย <code class="inline-code">/</code> ได้ผลเดียวกันไม่ว่าอยู่ที่ใด เหมาะกับสคริปต์และไฟล์ตั้งค่า</td></tr>
                    <tr><td>เส้นทางสัมพัทธ์ (Relative)</td><td><code class="inline-code">docs/motd.txt</code></td><td>นับจากโฟลเดอร์ปัจจุบัน พิมพ์สั้นกว่า แต่ต้องรู้ว่าอยู่ที่ใด</td></tr>
                </table>
                <p><code class="inline-code">.</code> คือโฟลเดอร์ปัจจุบัน <code class="inline-code">..</code> คือชั้นบน <code class="inline-code">~</code> คือบ้านของผู้ใช้ ก่อนสั่งลบหรือย้าย ให้ดู <code class="inline-code">pwd</code> ก่อนเสมอ แบบฝึกนี้ถามว่าหลังสั่งแล้วจะอยู่ที่ใด:</p>
                <div id="path-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-2-4">เรื่องที่ 2.4: stdin, stdout, stderr และการเปลี่ยนทิศทาง</h4>
                <p>ทุกคำสั่งมีช่องทางข้อมูลมาตรฐาน 3 ช่อง แยกผลลัพธ์ออกจากข้อผิดพลาด เพื่อให้เก็บคนละที่ได้:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit2-streams.svg" alt="ข้อมูลเข้าทาง stdin หมายเลข 0 ผลลัพธ์ออกทาง stdout หมายเลข 1 และข้อผิดพลาดออกทาง stderr หมายเลข 2" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 2.2:</strong> ผลลัพธ์และข้อผิดพลาดเป็นคนละช่องทาง
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="24%">พิมพ์ต่อท้ายคำสั่ง</th><th>ผล</th></tr>
                    <tr><td><code class="inline-code">&gt; file</code></td><td>เขียนผลลงไฟล์ <strong>ลบของเดิมทั้งหมด</strong></td></tr>
                    <tr><td><code class="inline-code">&gt;&gt; file</code></td><td>ต่อท้ายไฟล์เดิม</td></tr>
                    <tr><td><code class="inline-code">2&gt; file</code></td><td>เก็บเฉพาะข้อผิดพลาด</td></tr>
                    <tr><td><code class="inline-code">&gt; file 2&gt;&amp;1</code></td><td>เก็บทั้งสองอย่างลงไฟล์เดียว</td></tr>
                    <tr><td><code class="inline-code">2&gt;/dev/null</code></td><td>ทิ้งข้อผิดพลาด ใช้เมื่อรู้แล้วว่าเป็นข้อความอะไร</td></tr>
                    <tr><td><code class="inline-code">| tee file</code></td><td>แสดงบนหน้าจอและเขียนลงไฟล์พร้อมกัน</td></tr>
                </table>
                <div id="stream-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-2-5">เรื่องที่ 2.5: ต่อคำสั่งด้วย Pipe</h4>
                <p>เครื่องมือของ Linux แต่ละตัวทำงานเรื่องเดียว แล้วนำมาต่อกันด้วย <code class="inline-code">|</code> (Pipe) ผลของตัวหน้าเป็นข้อมูลเข้าของตัวถัดไป จึงไม่ต้องสร้างไฟล์พัก:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit2-pipeline.svg" alt="Log ผ่าน grep เหลือเฉพาะ 404, awk เลือกคอลัมน์หน้าเว็บ, sort เรียง, uniq -c นับ และ sort -rn เรียงจากมากไปน้อย" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 2.3:</strong> หาหน้าเว็บที่คนกดแล้วไม่พบมากที่สุด
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>ทดลองต่อท่อกับ Log ตัวอย่าง 10 บรรทัด ในแต่ละบรรทัด ช่องที่ 1 คือ IP ช่องที่ 7 คือหน้าเว็บ และช่องที่ 9 คือรหัสผลลัพธ์:</p>
                <div id="pipe-lab"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> ทำโจทย์ข้อ 2 โดยข้าม <code class="inline-code">sort</code> ตัวแรก ผลต่างจากเดิมอย่างไร เพราะเหตุใด</div>
                <h4 class="topic-title" id="topic-2-6">เรื่องที่ 2.6: ดิสก์ ระบบไฟล์ และการ Mount</h4>
                <p>ดิสก์ใหม่ยังเก็บไฟล์ไม่ได้ ต้องแบ่ง<strong>พาร์ทิชัน</strong> สร้าง<strong>ระบบไฟล์</strong> แล้วนำไปเชื่อม (<strong>Mount</strong>) กับโฟลเดอร์ว่าง:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit2-mount.svg" alt="ดิสก์ /dev/sdb แบ่งเป็นพาร์ทิชัน /dev/sdb1 สร้างระบบไฟล์ ext4 ซึ่งมี UUID แล้ว mount ที่ /srv/data และจดใน /etc/fstab" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 2.4:</strong> สี่ขั้นจากดิสก์เปล่าถึงโฟลเดอร์ที่ใช้งานได้
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>เราแยกข้อมูลออกจากดิสก์ระบบเพราะถ้าผู้ใช้ส่งไฟล์จนเต็ม ระบบยังทำงานต่อได้ และย้ายดิสก์ข้อมูลไปเครื่องใหม่ได้ ชื่อ <code class="inline-code">/dev/sdb</code> <strong>เปลี่ยนได้</strong>เมื่อเพิ่มหรือถอดดิสก์ ในไฟล์ตั้งค่าจึงอ้างด้วย <strong>UUID</strong> ที่ติดอยู่กับระบบไฟล์แทน</p>
                <p>ระบบไฟล์ ext4 เต็มได้สองแบบ: <strong>พื้นที่หมด</strong> หรือ <strong>inode หมด</strong> inode คือระเบียนประจำไฟล์ แต่ละไฟล์ใช้หนึ่งระเบียน ไฟล์เล็กหลายแสนไฟล์จึงทำให้บันทึกต่อไม่ได้ทั้งที่พื้นที่ยังเหลือ</p>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://manpages.ubuntu.com/manpages/resolute/en/man5/fstab.5.html" target="_blank" rel="noopener">คู่มือ fstab ของ Ubuntu 26.04</a> (ภาษาอังกฤษ)</p>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน: จัดการไฟล์ อ่าน Log และเพิ่มดิสก์</h3>
                <p>ใช้ <strong>server01</strong> จากหน่วยที่ 1 และทำผ่าน SSH ผลลัพธ์ในบทเรียนมาจาก Ubuntu Server 26.04.1 บน VMware ตัวเลขจาก Log ต้องตรงกันทุกคน ส่วน IP, UUID และวันที่จะต่างกัน <strong>พิมพ์คำสั่งเอง</strong>และใช้ Tab ช่วย ไม่คัดลอกทั้งชุด</p>
                <p>📦 ชุดไฟล์แล็บ: <a href="assets/lab/unit2-lab.tar.gz" download>unit2-lab.tar.gz</a> (20 KB) มี Log ของเว็บบริษัทจำลอง เอกสารตัวอย่าง และสคริปต์สร้างปัญหา ข้อมูลทั้งหมดเป็นข้อมูลสมมุติ</p>
                <p class="read-more">📖 อ้างอิงแล็บ: <a href="https://ubuntu.com/tutorials/command-line-for-beginners" target="_blank" rel="noopener">The Linux command line for beginners</a> จาก Ubuntu และการจัดการดิสก์แบบ <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&p=lvm" target="_blank" rel="noopener">LVM</a> จาก server-world.info (ภาษาอังกฤษ)</p>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>เพิ่มดิสก์ ส่งไฟล์เข้าเครื่อง และสำรวจ (25 นาที)</strong>
                        <p>ปิดเครื่องด้วย <code class="inline-code">sudo poweroff</code> แล้วทำ Snapshot ชื่อ <code class="inline-code">02-before-unit2</code> จากนั้นเพิ่มดิสก์ใน VMware: <strong>VM &gt; Settings &gt; Add &gt; Hard Disk</strong> เลือก SCSI, Create a new virtual disk ขนาด <strong>5 GB</strong> แล้วเปิดเครื่อง (จะใช้ดิสก์นี้ในขั้นตอนที่ 7)</p>
                        <p>ดาวน์โหลดชุดไฟล์แล็บลง Windows แล้วส่งเข้า server01 ด้วย <code class="inline-code">scp</code> ซึ่งคัดลอกไฟล์ผ่าน SSH อย่าลืมเครื่องหมาย <code class="inline-code">:</code> ท้ายคำสั่ง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell (ในโฟลเดอร์ที่เก็บไฟล์)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>scp .\unit2-lab.tar.gz sysadmin@172.16.3.143:</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ls
tar -xzf unit2-lab.tar.gz
cd unit2-lab
ls -la docs</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>total 24
drwxr-xr-x 2 sysadmin sysadmin 4096 May 25  2026 .
drwxr-xr-x 4 sysadmin sysadmin 4096 May 25  2026 ..
-rw-r--r-- 1 sysadmin sysadmin   71 May 25  2026 .draft
-rw-r--r-- 1 sysadmin sysadmin  180 May 25  2026 employees.csv
-rw-r--r-- 1 sysadmin sysadmin   58 May 25  2026 motd.txt
-rw-r--r-- 1 sysadmin sysadmin   45 May 25  2026 price list 2026.txt</pre>
</div>
                        <p>ตัวอักษรแรกของแต่ละบรรทัดบอกชนิด: <code class="inline-code">d</code> โฟลเดอร์ <code class="inline-code">-</code> ไฟล์ <code class="inline-code">l</code> ทางลัด ไฟล์ที่ชื่อขึ้นต้นด้วยจุดถูกซ่อนไว้ เห็นได้เมื่อใส่ <code class="inline-code">-a</code> ต่อไปสำรวจเครื่อง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ls /
ls -ld /bin /etc /root
sudo du -sh /usr /var /etc /home
cat /etc/os-release
free -h</pre>
</div>
                        <p><code class="inline-code">/bin</code> เป็นทางลัดไปที่ <code class="inline-code">/usr/bin</code> ส่วน <code class="inline-code">/root</code> มีสิทธิ์ <code class="inline-code">drwx------</code> ผู้ใช้ทั่วไปจึงเข้าไม่ได้ ลอง <code class="inline-code">cd /root</code> จะได้ <code class="inline-code">Permission denied</code> สิทธิ์เหล่านี้จะเรียนในหน่วยที่ 3</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>scp สำเร็จแต่ไม่มีไฟล์บน server01</strong>: ลืม <code class="inline-code">:</code> ท้ายคำสั่ง จึงได้สำเนาชื่อ <code class="inline-code">sysadmin@172.16.3.143</code> อยู่ในเครื่อง Windows แทน</li>
                                <li><strong><code class="inline-code">Cannot open: No such file or directory</code></strong>: ไม่ได้อยู่โฟลเดอร์ที่มีไฟล์ ใช้ <code class="inline-code">pwd</code> และ <code class="inline-code">ls</code> ตรวจ</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>สร้าง คัดลอก ย้าย และลบไฟล์ (35 นาที)</strong>
                        <p>สร้างโฟลเดอร์ของบริษัทในคำสั่งเดียว Shell จะขยายปีกกาเป็นทุกคู่ ตัวเลือก <code class="inline-code">-p</code> สร้างชั้นที่ยังไม่มีให้ด้วย <code class="inline-code">tree</code> ไม่ได้มากับระบบ จึงติดตั้งก่อน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo apt install tree
mkdir -p ~/company/{sales,account,it}/{2025,2026}
tree ~/company</pre>
</div>
                        <p>ชื่อไฟล์ที่มีช่องว่างต้องครอบด้วยเครื่องหมายคำพูด ลองแบบผิดก่อน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cat docs/price list 2026.txt
cat "docs/price list 2026.txt"</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลของบรรทัดแรก</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cat: docs/price: No such file or directory
cat: list: No such file or directory
cat: 2026.txt: No such file or directory</pre>
</div>
                        <p>Shell ใช้ช่องว่างแบ่งคำ <code class="inline-code">cat</code> จึงได้รับ 3 ชื่อ ชื่อไฟล์บนเครื่องแม่ข่ายควรใช้ <code class="inline-code">-</code> แทนช่องว่าง ต่อไปคัดลอกและย้าย:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cp -v "docs/price list 2026.txt" ~/company/sales/2026/price-list.txt
cp -r docs ~/company/it/
mv -v ~/company/it/docs/employees.csv ~/company/it/2026/
ln -s ~/company/sales/2026 ~/sales-now
ls -l ~/sales-now</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="22%">คำสั่งหรือตัวเลือก</th><th>ผล</th></tr>
                    <tr><td><code class="inline-code">cp -r</code></td><td>คัดลอกโฟลเดอร์ ถ้าไม่ใส่ <code class="inline-code">-r</code> จะข้ามโฟลเดอร์ไป</td></tr>
                    <tr><td><code class="inline-code">mv</code></td><td>ใช้ทั้งย้ายและเปลี่ยนชื่อ</td></tr>
                    <tr><td><code class="inline-code">ln -s</code></td><td>สร้างทางลัด (Symbolic link) ลบทางลัดแล้วต้นฉบับยังอยู่</td></tr>
                    <tr><td><code class="inline-code">-v</code></td><td>บอกว่าทำอะไรไปบ้าง</td></tr>
                    <tr><td><code class="inline-code">-i</code></td><td>ถามก่อนเขียนทับหรือลบ</td></tr>
                </table>
                        <p><strong><code class="inline-code">rm</code> ไม่มีถังขยะ</strong> จึงดูรายการด้วย <code class="inline-code">ls</code> ก่อนลบทุกครั้ง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>rmdir ~/company/it/docs      # ลบได้เฉพาะโฟลเดอร์ว่าง
ls -A ~/company/it/docs      # ดูก่อนว่าจะลบอะไร
rm -r ~/company/it/docs
tree ~/company</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">omitting directory</code></strong>: คัดลอกโฟลเดอร์โดยไม่ใส่ <code class="inline-code">-r</code></li>
                                <li><strong><code class="inline-code">Directory not empty</code></strong>: <code class="inline-code">rmdir</code> ป้องกันให้ ตรวจไฟล์ข้างในก่อนเปลี่ยนไปใช้ <code class="inline-code">rm -r</code></li>
                                <li><strong>ระวังช่องว่างใน <code class="inline-code">rm -r</code></strong>: <code class="inline-code">rm -r ~/company /it</code> หมายถึงลบสองที่ คือ <code class="inline-code">~/company</code> ทั้งหมด และ <code class="inline-code">/it</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>แก้ไฟล์ด้วย nano (25 นาที)</strong>
                        <p>งานนี้จะทำข้อความต้อนรับที่ผู้ใช้ทุกคนเห็นเมื่อเข้าเครื่อง แก้สำเนาก่อน แล้วค่อยนำไปใช้จริง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cp docs/motd.txt ~/motd.new
nano ~/motd.new</pre>
</div>
                        <p>เปลี่ยนชื่อบริษัทและผู้ดูแลเป็นของตนเอง แล้วเพิ่มบรรทัด <code class="inline-code">Authorized users only</code> แถบล่างของ nano บอกปุ่มไว้ เครื่องหมาย <code class="inline-code">^</code> คือ Ctrl และ <code class="inline-code">M-</code> คือ Alt:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="30%">ปุ่ม</th><th>ผล</th></tr>
                    <tr><td><code class="inline-code">Ctrl+O</code> แล้ว <code class="inline-code">Enter</code></td><td>บันทึก</td></tr>
                    <tr><td><code class="inline-code">Ctrl+X</code></td><td>ออก ถ้ายังไม่บันทึกจะถาม <code class="inline-code">Y</code> หรือ <code class="inline-code">N</code></td></tr>
                    <tr><td><code class="inline-code">Ctrl+F</code></td><td>ค้นหาคำ</td></tr>
                    <tr><td><code class="inline-code">Ctrl+K</code> และ <code class="inline-code">Ctrl+U</code></td><td>ตัดทั้งบรรทัด และวาง</td></tr>
                    <tr><td><code class="inline-code">Ctrl+/</code></td><td>ไปบรรทัดที่ระบุ</td></tr>
                    <tr><td><code class="inline-code">Alt+U</code></td><td>ย้อนการแก้ไข</td></tr>
                </table>
                        <p>นำไปใช้จริงแล้วเปิด SSH <strong>หน้าต่างใหม่</strong> ต้องเห็นข้อความนี้ต่อจากข้อมูลของระบบ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo cp ~/motd.new /etc/motd
cat /etc/motd</pre>
</div>
                        <p>ลองอีกกรณี: <code class="inline-code">nano /etc/hostname</code> โดยไม่ใส่ <code class="inline-code">sudo</code> จะขึ้นว่า <code class="inline-code">File '/etc/hostname' is unwritable</code> กด Ctrl+X ออก สังเกตข้อความนี้ก่อนลงมือแก้ มิฉะนั้นจะบันทึกไม่ได้</p>
                        <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:10px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ความรู้เสริม: ถ้าหลุดเข้าไปใน vim</summary>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li>ออกโดยไม่บันทึก: กด <code class="inline-code">Esc</code> แล้วพิมพ์ <code class="inline-code">:q!</code> ตามด้วย Enter</li>
                            <li>แก้แล้วบันทึก: กด <code class="inline-code">i</code> พิมพ์ข้อความ กด <code class="inline-code">Esc</code> แล้วพิมพ์ <code class="inline-code">:wq</code> ตามด้วย Enter</li>
                            <li>ฝึกเองได้ด้วยคำสั่ง <code class="inline-code">vimtutor</code></li>
                        </ul>
                        </details>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>หน้าจอไม่ตอบสนองหลังกด Ctrl+S นอก nano</strong>: ปุ่มนี้หยุดการแสดงผลของ Terminal กด <code class="inline-code">Ctrl+Q</code> เพื่อให้กลับมา</li>
                                <li><strong>ไม่เห็นข้อความต้อนรับ</strong>: ตรวจ <code class="inline-code">cat /etc/motd</code> และต้องเข้าระบบใหม่ ไม่ใช่หน้าต่างเดิม</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>ค้นหาไฟล์และเก็บผลลัพธ์ (30 นาที)</strong>
                        <p><code class="inline-code">find</code> หา<strong>ไฟล์</strong>จากชื่อ ขนาด หรือเวลา ส่วน <code class="inline-code">grep</code> หา<strong>ข้อความ</strong>ในไฟล์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>find ~ -name "*.txt"
sudo find /var -size +50M -exec ls -lh {} +
sudo find /etc -mmin -60 -type f
grep -rn "IT department" ~/unit2-lab</pre>
</div>
                        <p>บรรทัดที่สามตอบคำถามว่า<strong>ในชั่วโมงที่ผ่านมามีการแก้ไฟล์ตั้งค่าใดบ้าง</strong> ต้องเห็น <code class="inline-code">/etc/motd</code> ที่เพิ่งแก้ ต่อไปแยกผลลัพธ์กับข้อผิดพลาด:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ls docs /nofile &gt; out.txt 2&gt; err.txt
cat out.txt
cat err.txt
find /etc -name "*.conf" 2&gt;/dev/null | wc -l</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลของ cat err.txt</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ls: cannot access '/nofile': No such file or directory</pre>
</div>
                        <p><code class="inline-code">&gt;</code> ล้างไฟล์ปลายทางก่อนเสมอ แม้คำสั่งด้านหน้าจะผิด และ <code class="inline-code">sudo</code> ไม่มีผลกับเครื่องหมาย <code class="inline-code">&gt;</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo echo "test" &gt; /etc/unit2-test
echo "test" | sudo tee /etc/unit2-test
sudo rm /etc/unit2-test</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลของบรรทัดแรก</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-bash: /etc/unit2-test: Permission denied</pre>
</div>
                        <p>Shell ของเราเป็นผู้เปิดไฟล์ปลายทางก่อนที่ <code class="inline-code">sudo</code> จะเริ่มทำงาน จึงไม่มีสิทธิ์ ส่วนแบบที่สอง <code class="inline-code">tee</code> ทำงานด้วยสิทธิ์ของ <code class="inline-code">sudo</code> จึงเขียนได้ รูปแบบนี้จะใช้อีกหลายหน่วย</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>find แสดง <code class="inline-code">Permission denied</code> ปนกับผล</strong>: ใส่ <code class="inline-code">sudo</code> ถ้าต้องการผลครบ หรือ <code class="inline-code">2&gt;/dev/null</code> ถ้าไม่สนใจโฟลเดอร์เหล่านั้น</li>
                                <li><strong><code class="inline-code">find -name *.txt</code> ได้ผลไม่ครบ</strong>: Shell ขยาย <code class="inline-code">*</code> ก่อน ต้องครอบด้วยเครื่องหมายคำพูด</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>วิเคราะห์ Log ของเว็บด้วย Pipe (40 นาที)</strong>
                        <p>หัวหน้าถามว่าเมื่อวันที่ 25 พฤษภาคม เว็บบริษัทมีอะไรผิดปกติ เริ่มจากดูหน้าตาข้อมูล:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>wc -l logs/access.log
head -2 logs/access.log
less logs/access.log</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>2040 logs/access.log
192.168.10.110 - - [25/May/2026:08:00:03 +0700] "GET / HTTP/1.1" 200 10104 "-" "Mozilla/5.0"
192.168.10.119 - - [25/May/2026:08:00:12 +0700] "GET /old-catalog.pdf HTTP/1.1" 404 162 "-" "Mozilla/5.0"</pre>
</div>
                        <p>ใน <code class="inline-code">less</code> ค้นด้วย <code class="inline-code">/คำ</code> ไปท้ายไฟล์ด้วย <code class="inline-code">G</code> ออกด้วย <code class="inline-code">q</code> จากนั้นนับรหัสผลลัพธ์ (ช่องที่ 9):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>awk '{print $9}' logs/access.log | sort | uniq -c | sort -rn</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>   1647 200
    240 401
    128 404
     25 500</pre>
</div>
                        <p>200 คือสำเร็จ 401 คือเข้าระบบไม่ผ่าน 404 คือไม่พบหน้า และ 500 คือเว็บทำงานผิดพลาด <strong>401 จำนวน 240 ครั้งน่าสงสัย</strong> ดูว่า IP ใดเรียกมากที่สุด:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>awk '{print $1}' logs/access.log | sort | uniq -c | sort -rn | head -3</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>    240 198.51.100.77
     88 192.168.10.111
     87 192.168.10.102</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>grep 198.51.100.77 logs/access.log | awk '{print $6, $7, $9}' | sort | uniq -c
grep 198.51.100.77 logs/access.log | cut -d: -f2-3 | sort | uniq -c</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>    240 "POST /login 401

     30 13:20
     30 13:21
     33 13:22
     34 13:23
     31 13:24
     32 13:25
     31 13:26
     19 13:27</pre>
</div>
                        <p>IP เดียวเข้าระบบไม่ผ่านนาทีละประมาณ 30 ครั้ง ต่อเนื่อง 8 นาที เร็วเกินกว่าคนพิมพ์ เป็นลักษณะของการ<strong>เดารหัสผ่านด้วยโปรแกรม</strong> ทุกครั้งได้ 401 ใน Log ชุดนี้จึงไม่พบว่าเดาถูก วิธีป้องกันด้วย Firewall และ Fail2ban อยู่ในหน่วยที่ 5</p>
                        <p><strong>ทำเอง 3 ข้อ</strong> เขียนคำสั่งก่อนดูเฉลย:</p>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>หน้าใดได้ 404 มากที่สุด 3 อันดับ</li>
                            <li>หน้าใดได้ 500 และกี่ครั้ง</li>
                            <li>ส่งข้อมูลออกทั้งหมดกี่ MB (ช่องที่ 10 เป็นจำนวนไบต์)</li>
                        </ol>
                        <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:10px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ดูเฉลย</summary>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>grep ' 404 ' logs/access.log | awk '{print $7}' | sort | uniq -c | sort -rn | head -3
grep ' 500 ' logs/access.log | awk '{print $7}' | sort | uniq -c
awk '{s+=$10} END {printf "%.1f MB\n", s/1000000}' logs/access.log</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>     73 /old-catalog.pdf
     37 /favicon.ico
     18 /promo-2025

     25 /products

20.7 MB</pre>
</div>
                        <p>ควรแจ้งผู้ดูแลเว็บว่ามีผู้ใช้เปิดไฟล์ที่ไม่มีอยู่ และหน้า <code class="inline-code">/products</code> ผิดพลาดเป็นระยะ</p>
                        </details>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ค่าเดียวกันขึ้นหลายบรรทัด</strong>: ลืม <code class="inline-code">sort</code> ก่อน <code class="inline-code">uniq -c</code></li>
                                <li><strong>awk แสดงทั้งบรรทัดหรือไม่แสดงอะไร</strong>: ต้องใช้เครื่องหมาย <code class="inline-code">'</code> เดี่ยว ถ้าใช้ <code class="inline-code">"</code> Shell จะแทน <code class="inline-code">$9</code> ด้วยค่าว่างก่อน</li>
                                <li><strong>กรอง 404 แล้วได้บรรทัดอื่นปน</strong>: ใส่ช่องว่างหน้าและหลังเลข ไม่อย่างนั้นจะตรงกับขนาดไฟล์ที่มีเลข 404 ด้วย</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>บีบอัดและกู้คืนด้วย tar (20 นาที)</strong>
                        <p><code class="inline-code">tar</code> รวมหลายไฟล์เป็นไฟล์เดียวโดยเก็บสิทธิ์และวันที่ไว้ <code class="inline-code">-z</code> บีบอัดด้วย gzip ส่วน <code class="inline-code">$(date +%F)</code> ใส่วันที่ให้ชื่อไฟล์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>tar -czf ~/company-$(date +%F).tar.gz -C ~ company
ls -lh ~/company-*.tar.gz
tar -tzf ~/company-*.tar.gz</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="18%">ตัวเลือก</th><th>ผล</th></tr>
                    <tr><td><code class="inline-code">-c</code></td><td>สร้าง</td></tr>
                    <tr><td><code class="inline-code">-t</code></td><td>ดูรายการโดยไม่แตกไฟล์</td></tr>
                    <tr><td><code class="inline-code">-x</code></td><td>แตกไฟล์</td></tr>
                    <tr><td><code class="inline-code">-f</code></td><td>ตามด้วยชื่อไฟล์เสมอ</td></tr>
                    <tr><td><code class="inline-code">-C</code></td><td>ทำงานจากโฟลเดอร์ที่ระบุ</td></tr>
                </table>
                        <p>ไฟล์สำรองที่ไม่เคยลองกู้ยังเชื่อถือไม่ได้ กู้ลงโฟลเดอร์อื่นแล้วเทียบกับต้นฉบับ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>mkdir ~/restore
tar -xzf ~/company-*.tar.gz -C ~/restore
diff -r ~/company ~/restore/company &amp;&amp; echo same</pre>
</div>
                        <p>ต้องได้ <code class="inline-code">same</code> ถ้าต้องการไฟล์เดียว ให้ระบุชื่อตามที่เห็นใน <code class="inline-code">-t</code> เช่น <code class="inline-code">tar -xzf ไฟล์สำรอง -C ~/restore company/sales/2026/price-list.txt</code></p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>แตกไฟล์แล้วทับงานใหม่</strong>: <code class="inline-code">tar -x</code> เขียนทับโดยไม่ถาม ใช้ <code class="inline-code">-t</code> ดูก่อน และแตกลงโฟลเดอร์ว่างเสมอ</li>
                                <li><strong>มีไฟล์สำรองหลายวัน แล้วขึ้น <code class="inline-code">Not found in archive</code></strong>: <code class="inline-code">*</code> ขยายได้หลายชื่อ ให้ระบุชื่อไฟล์เต็ม</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>เชื่อมดิสก์ลูกที่สอง และกู้เครื่องที่บูตไม่ขึ้น (40 นาที)</strong>
                        <p><strong>หาดิสก์ให้ถูกลูกก่อน</strong> การสร้างระบบไฟล์จะลบข้อมูลทั้งหมด ดิสก์ใหม่ต้องมีขนาด 5G และไม่มีพาร์ทิชัน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>lsblk -e7 -o NAME,SIZE,FSTYPE,MOUNTPOINTS</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>NAME                       SIZE FSTYPE      MOUNTPOINTS
sda                         25G
├─sda1                       1M
├─sda2                       2G ext4        /boot
└─sda3                      23G LVM2_member
  └─ubuntu--vg-ubuntu--lv   23G ext4        /
sdb                          5G
sr0                        2.7G iso9660</pre>
</div>
                        <p>ถ้าดิสก์ของตนชื่ออื่น เช่น <code class="inline-code">nvme0n2</code> ให้เปลี่ยนชื่อในคำสั่งต่อไปนี้ (พาร์ทิชันของ NVMe ลงท้ายด้วย <code class="inline-code">p1</code>):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo parted -s /dev/sdb mklabel gpt mkpart data ext4 1MiB 100%
sudo mkfs.ext4 -L data /dev/sdb1
sudo mkdir -p /srv/data
sudo mount /dev/sdb1 /srv/data
df -h /srv/data</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Filesystem      Size  Used Avail Use% Mounted on
/dev/sdb1       4.9G  1.3M  4.6G   1% /srv/data</pre>
</div>
                        <p>การ mount แบบนี้หายเมื่อเปิดเครื่องใหม่ ให้จดลง <code class="inline-code">/etc/fstab</code> <strong>สำรองไฟล์ก่อนแก้</strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo cp /etc/fstab /etc/fstab.bak
sudo blkid /dev/sdb1
sudo nano /etc/fstab</pre>
</div>
                        <p>เพิ่มบรรทัดนี้ท้ายไฟล์ โดยใช้ UUID ของตนเอง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/fstab (เพิ่มบรรทัดสุดท้าย)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>UUID=38a4dda6-03fd-4dc1-8115-7c15f46bb892 /srv/data ext4 defaults,nofail 0 2</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="28%">ช่อง</th><th>ความหมาย</th></tr>
                    <tr><td><code class="inline-code">UUID=...</code></td><td>ระบบไฟล์ใด</td></tr>
                    <tr><td><code class="inline-code">/srv/data</code></td><td>เชื่อมที่ใด</td></tr>
                    <tr><td><code class="inline-code">ext4</code></td><td>ชนิดระบบไฟล์</td></tr>
                    <tr><td><code class="inline-code">defaults,nofail</code></td><td>ค่าปกติ และ<strong>ถ้าไม่พบดิสก์ให้เปิดเครื่องต่อ</strong></td></tr>
                    <tr><td><code class="inline-code">0 2</code></td><td>ไม่ใช้ dump และตรวจดิสก์หลังจาก <code class="inline-code">/</code></td></tr>
                </table>
                        <p><strong>ห้ามรีบูตจนกว่าจะตรวจผ่าน</strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo systemctl daemon-reload
sudo umount /srv/data
sudo findmnt --verify
sudo mount -a
findmnt /srv/data
sudo chown sysadmin: /srv/data
mkdir /srv/data/backup
cp ~/company-*.tar.gz /srv/data/backup/</pre>
</div>
                        <p><code class="inline-code">findmnt --verify</code> ต้องได้ <code class="inline-code">0 errors</code> คำเตือนเรื่อง <code class="inline-code">/swap.img</code> เป็นเรื่องปกติ แล้วรีบูตเพื่อยืนยันว่า <code class="inline-code">/srv/data</code> กลับมาเอง</p>
                        <p><strong>ฝึกกู้เครื่อง:</strong> ปิดเครื่อง ทำ Snapshot ชื่อ <code class="inline-code">02-data-disk</code> เปิดเครื่อง แล้วแก้ fstab ให้ผิดโดยตั้งใจ เปลี่ยนตัวเลขหนึ่งตัวใน UUID และลบ <code class="inline-code">,nofail</code> ออก ตรวจด้วย <code class="inline-code">sudo findmnt --verify</code> จะเห็น <code class="inline-code">[E] unreachable on boot required source</code> ครั้งนี้ให้รีบูตต่อ รอประมาณ 2 นาที SSH จะเข้าไม่ได้ และหน้าจอ VM จะเป็นแบบนี้:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit2-emergency.png" alt="หน้าจอ You are in emergency mode ให้กด Enter เพื่อเข้าซ่อมแซม หรือ Control-D เพื่อทำต่อ" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 2.5:</strong> fstab ผิดบรรทัดเดียวทำให้เครื่องเปิดไม่ขึ้น
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ถ่ายจากหน้าจอการทำงานจริง</span>
            </figcaption>
        </figure>
    </div>
</div>
                        <p>กด Enter ที่หน้าจอ VM จะได้เครื่องหมาย <code class="inline-code">#</code> คือสิทธิ์ root แก้บรรทัดสุดท้ายให้ถูกต้อง แล้วให้เปิดเครื่องต่อ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">หน้าจอ VM (โหมดฉุกเฉิน)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>nano /etc/fstab
systemctl daemon-reload
exit</pre>
</div>
                        <p>เครื่องจะเปิดต่อจนถึงหน้า login และ SSH เข้าได้ ถ้าจำค่าที่ถูกไม่ได้ ให้นำไฟล์สำรองกลับมาด้วย <code class="inline-code">cp /etc/fstab.bak /etc/fstab</code> แล้วค่อยเพิ่มบรรทัดใหม่หลังเปิดเครื่องได้</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">mount: can't find UUID=...</code></strong>: UUID ไม่ตรง คัดลอกจาก <code class="inline-code">sudo blkid</code> ใหม่</li>
                                <li><strong><code class="inline-code">target is busy</code> ตอน umount</strong>: มีหน้าต่างใดอยู่ในโฟลเดอร์นั้น ใช้ <code class="inline-code">cd ~</code> ก่อน</li>
                                <li><strong>ไฟล์ใน /srv/data หายหลังรีบูต</strong>: ดิสก์ไม่ได้ mount ไฟล์ยังอยู่บนดิสก์ลูกที่สอง ตรวจด้วย <code class="inline-code">findmnt /srv/data</code></li>
                                <li><strong>สั่ง <code class="inline-code">reboot</code> ในโหมดฉุกเฉินแล้วค้าง</strong>: พบอาการนี้ขณะจัดทำบทเรียน ให้ใช้ <code class="inline-code">daemon-reload</code> ตามด้วย <code class="inline-code">exit</code> แทน ถ้าค้างไปแล้วให้สั่ง Reset ที่ VMware</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>แก้ปัญหา: บันทึกไฟล์ไม่ได้ (25 นาที)</strong>
                        <p>ผู้ใช้แจ้งว่าบันทึกไฟล์ใน <code class="inline-code">/srv/data</code> ไม่ได้ สคริปต์จะสุ่มสาเหตุหนึ่งจากสามแบบ ปกติต้อง<strong>อ่านสคริปต์ทั้งไฟล์ก่อนรันด้วย sudo</strong> ครั้งนี้ดูเฉพาะส่วนตรวจความปลอดภัยเพื่อไม่ให้เห็นเฉลย สคริปต์จะหยุดเองถ้า <code class="inline-code">/srv/data</code> ไม่ใช่ดิสก์แยก:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ~/unit2-lab
head -7 fill-disk.sh
sudo bash fill-disk.sh random
echo test &gt; /srv/data/test.txt</pre>
</div>
                        <p>อาการเหมือนกันทุกแบบคือ <code class="inline-code">No space left on device</code> ไล่ตรวจตามลำดับนี้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>df -h /srv/data              # พื้นที่หมดไหม
df -i /srv/data              # inode หมดไหม
sudo du -xh --max-depth=3 /srv/data | sort -h | tail -5
sudo lsof +L1 /srv/data      # ไฟล์ที่ลบแล้วแต่ยังเปิดค้าง</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="14%">df -h</th><th width="14%">df -i</th><th width="32%">du</th><th>สาเหตุ</th></tr>
                    <tr><td>100%</td><td>ปกติ</td><td>เห็นโฟลเดอร์ขนาดใหญ่</td><td>ไฟล์ใหญ่</td></tr>
                    <tr><td>ต่ำ</td><td>100%</td><td>ขนาดรวมเล็ก</td><td>ไฟล์เล็กจำนวนมาก</td></tr>
                    <tr><td>100%</td><td>ปกติ</td><td>ขนาดรวมเล็ก ไม่ตรงกับ df</td><td>ไฟล์ถูกลบแล้ว แต่โปรแกรมยังเปิดอยู่</td></tr>
                </table>
                        <p>หาสาเหตุและแก้<strong>โดยไม่ใช้คำสั่ง clean</strong> แล้วพิสูจน์ว่าบันทึกไฟล์ได้อีกครั้ง ทำให้ครบทั้งสามแบบโดยใช้เลข <code class="inline-code">1</code>, <code class="inline-code">2</code> และ <code class="inline-code">3</code> แทน <code class="inline-code">random</code></p>
                        <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:10px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ดูเฉลยหลังแก้ได้แล้ว</summary>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>แบบที่ 1 ไฟล์ใหญ่ในโฟลเดอร์ซ่อน</strong>: <code class="inline-code">ls</code> ธรรมดาไม่เห็น แต่ <code class="inline-code">du</code> เห็น <code class="inline-code">backup/.cache/2025</code> ขนาด 4.6G ลบด้วย <code class="inline-code">sudo rm -r /srv/data/backup/.cache</code></li>
                            <li><strong>แบบที่ 2 inode หมด</strong>: มีไฟล์เปล่ากว่า 327,000 ไฟล์ใน <code class="inline-code">spool</code> ถ้าสั่ง <code class="inline-code">sudo rm /srv/data/spool/*</code> จะได้ <code class="inline-code">Argument list too long</code> เพราะ Shell ขยายชื่อทั้งหมดใส่คำสั่งเดียว ใช้ <code class="inline-code">sudo find /srv/data/spool -type f -name 'msg-*' -delete</code> แทน</li>
                            <li><strong>แบบที่ 3 ไฟล์ถูกลบแต่ยังเปิดค้าง</strong>: <code class="inline-code">lsof</code> แสดง <code class="inline-code">/srv/data/report.tmp (deleted)</code> พร้อม PID หาบริการเจ้าของด้วย <code class="inline-code">ps -o pid,unit,args -p PID</code> แล้ว <code class="inline-code">sudo systemctl stop report-writer</code> พื้นที่จะคืนทันที</li>
                        </ul>
                        </details>
                        <p>จบแล้วล้างด้วย <code class="inline-code">sudo bash fill-disk.sh clean</code> และเพิ่มบันทึกใน <code class="inline-code">server01.md</code>: ดิสก์ลูกที่สอง, บรรทัดใน fstab, Snapshot และวิธีกู้โหมดฉุกเฉิน</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>รีบลบไฟล์ที่ใหญ่ที่สุดทันที</strong>: บนเครื่องจริงอาจเป็นไฟล์ฐานข้อมูล ต้องรู้ก่อนว่าเป็นของโปรแกรมใด</li>
                                <li><strong>แบบที่ 2 เงียบไปนาน</strong>: การสร้างไฟล์จำนวนมากใช้เวลาประมาณ 15 วินาทีหรือนานกว่า ไม่ได้ค้าง</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">อยู่ที่ /srv/data/backup แล้วสั่ง cd ../../log จะไปที่ใด</summary><p style="margin:8px 0 0;">/srv/log ซึ่งไม่มีอยู่ จึงขึ้น No such file or directory ถ้าต้องการไป Log ของระบบให้ใช้เส้นทางเต็ม /var/log</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">สั่ง sort names.txt &gt; names.txt แล้วไฟล์ว่างเปล่า เพราะอะไร</summary><p style="margin:8px 0 0;">Shell ล้างไฟล์ปลายทางก่อนเริ่มคำสั่ง sort จึงอ่านได้ไฟล์ว่าง ให้เขียนลงชื่ออื่น หรือใช้ sort -o names.txt names.txt</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไม uniq -c ต้องมี sort มาก่อน</summary><p style="margin:8px 0 0;">uniq เทียบเฉพาะบรรทัดที่อยู่ติดกัน ถ้าค่าเดียวกันกระจายอยู่จะถูกนับแยกเป็นหลายกลุ่ม</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">df แสดงว่าเต็ม แต่ du รวมได้นิดเดียว ควรตรวจอะไรต่อ</summary><p style="margin:8px 0 0;">ตรวจไฟล์ที่ถูกลบแต่ยังมีโปรแกรมเปิดอยู่ด้วย sudo lsof +L1 แล้วเริ่มบริการนั้นใหม่ พื้นที่จึงคืน</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไม fstab ใช้ UUID แทน /dev/sdb1</summary><p style="margin:8px 0 0;">ชื่ออุปกรณ์ขึ้นกับลำดับที่ระบบพบดิสก์ เพิ่มหรือถอดดิสก์แล้วอาจสลับกัน ส่วน UUID ติดอยู่กับระบบไฟล์</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">แก้ fstab เสร็จแล้ว ควรทำอะไรก่อนรีบูต</summary><p style="margin:8px 0 0;">สั่ง sudo findmnt --verify ให้ได้ 0 errors และ sudo mount -a ต้องไม่มีข้อผิดพลาด พร้อมเก็บไฟล์สำรองไว้</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 2: รายงานวิเคราะห์ Log และดิสก์ข้อมูล</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานรายบุคคล ส่งก่อนเรียนสัปดาห์ที่ 3:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>รายงานถึงหัวหน้า</strong> 1 หน้า จาก <code class="inline-code">access.log</code>: เหตุผิดปกติที่พบอย่างน้อย 3 เรื่อง แต่ละเรื่องมีตัวเลข คำสั่งที่ใช้ และข้อเสนอแนะ</li>
                    <li><strong>หา 3 หน้าที่มีคนเปิดสำเร็จมากที่สุด</strong> (รหัส 200) เฉพาะจาก IP ในบริษัท <code class="inline-code">192.168.10.</code> ด้วยคำสั่งเดียวที่ต่อ Pipe พร้อมผลลัพธ์</li>
                    <li><strong>หลักฐานดิสก์ข้อมูล</strong> หลังรีบูต: ผลของ <code class="inline-code">findmnt /srv/data</code>, <code class="inline-code">tail -1 /etc/fstab</code> และ <code class="inline-code">sudo findmnt --verify</code></li>
                    <li><strong><code class="inline-code">server01.md</code></strong> ที่เพิ่มประวัติสัปดาห์นี้ และบันทึกเหตุเสีย 1 เรื่องจากขั้นตอนที่ 7 หรือ 8</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 10 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• รายงาน Log ตัวเลขถูกต้อง สรุปจากหลักฐาน และมีข้อเสนอที่ทำได้จริง (4 คะแนน)</li>
                    <li>• คำสั่ง Pipe ได้ผลถูกต้องในคำสั่งเดียว (2 คะแนน)</li>
                    <li>• ดิสก์ข้อมูล mount เองหลังรีบูตด้วย UUID และตรวจแล้วไม่มี error (2 คะแนน)</li>
                    <li>• บันทึกประจำเครื่องครบ ผู้อื่นทำตามเพื่อกู้เครื่องได้ (2 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="assets/js/practice-kit.js?v=<?php echo filemtime(__DIR__ . "/assets/js/practice-kit.js"); ?>"></script>
    <script src="assets/js/cli-practice.js?v=<?php echo filemtime(__DIR__ . "/assets/js/cli-practice.js"); ?>"></script>
</body>

</html>
