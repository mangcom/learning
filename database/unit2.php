<?php
$base_dir = "../"; // ถอยกลับ 1 ชั้นเพื่อไปหาโฟลเดอร์หลัก
$active_nav = "database"; // เปิดสถานะเมนูที่วิชา เทคโนโลยีการจัดการฐานข้อมูล
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 2: กลไกการจัดเก็บข้อมูลและสถาปัตยกรรม Storage Engine</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo filemtime(__DIR__ . "/../assets/css/style.css"); ?>">
    <style>
        .lab-tag { display: inline-block; border-radius: 999px; padding: 1px 10px; font-size: 0.8rem; font-weight: 700; color: #fff; margin-right: 4px; }
        .t-mysql { background: #2563eb; } .t-maria { background: #7c3aed; } .t-pg { background: #0891b2; } .t-mongo { background: #15803d; }
        .t-redis { background: #dc2626; } .t-mssql { background: #b45309; } .t-ch { background: #ca8a04; }
        .observe { font-size: 0.92rem; color: #1e3a8a; background: #eff6ff; border-left: 4px solid #2563eb; padding: 10px 14px; border-radius: 6px; margin: 12px 0; }
        .download-box { background: #f0fdf4; border: 1px solid #86efac; border-radius: 10px; padding: 14px 18px; margin: 15px 0; }
        .download-box a { color: #047857; font-weight: 700; }
        .table-scroll { overflow-x: auto; }
        .table-scroll .grading-table { min-width: 720px; }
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
            <h2>หน่วยที่ 2: กลไกการจัดเก็บข้อมูลและสถาปัตยกรรม Storage Engine</h2>
            <p>สัปดาห์ที่ 3 | เวลาเรียน 5 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p>
                        <strong>Storage Engine</strong> คือองค์ประกอบภายในของระบบจัดการฐานข้อมูลที่ทำหน้าที่จัดเก็บ อ่าน และเขียนข้อมูลลงดิสก์หรือหน่วยความจำจริง คำสั่ง SQL หรือคำสั่ง <code class="inline-code">find()</code> แบบเดียวกัน อาจทำงานเร็ว-ช้า ใช้พื้นที่มาก-น้อย หรือปลอดภัยเมื่อไฟดับต่างกันมาก ขึ้นอยู่กับว่า Storage Engine เก็บข้อมูลด้วยโครงสร้างแบบใด (B+Tree, LSM-Tree, Columnar หรือ In-Memory) และมีกลไกป้องกันข้อมูลสูญหายอย่างไร (WAL, Snapshot, MVCC)
                    </p>
                    <p>
                        หน่วยนี้เรียนตั้งแต่สถาปัตยกรรม โครงสร้างข้อมูล และกลไกความทนทานของข้อมูล เปรียบเทียบ Storage Engine ของฐานข้อมูลที่ใช้งานจริงในปัจจุบัน ได้แก่ <strong>MySQL, MariaDB, PostgreSQL, SQL Server, MongoDB, Redis, Firebase, ClickHouse</strong> และอื่น ๆ ทบทวนประวัติจากอดีตถึงแนวโน้มในอนาคต แล้ว <strong>ลงมือทดลองจริง 9 ห้องปฏิบัติการด้วย Docker</strong> โดยใช้ข้อมูลชุดเดียวกันกับทุกฐานข้อมูล เพื่อวัดและเห็นความแตกต่างด้วยตนเอง
                    </p>
                </div>
            </section>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr>
                        <th width="25%">โดเมนการเรียนรู้</th>
                        <th>รายละเอียดจุดประสงค์การเรียนรู้</th>
                    </tr>
                    <tr>
                        <td><strong>ด้านความรู้ (Knowledge - K)</strong></td>
                        <td>1. อธิบายสถาปัตยกรรมของระบบฐานข้อมูลและหน้าที่ของ Storage Engine ได้<br>2. เปรียบเทียบโครงสร้างการจัดเก็บแบบ B+Tree, LSM-Tree, Columnar และ In-Memory ได้<br>3. อธิบาย Storage Engine ของ MySQL, MariaDB, PostgreSQL, SQL Server, MongoDB, Redis และ Firebase รวมถึงพัฒนาการจากอดีตถึงอนาคตได้</td>
                    </tr>
                    <tr>
                        <td><strong>ด้านทักษะ (Practice - P)</strong></td>
                        <td>1. ติดตั้งฐานข้อมูลหลายระบบพร้อมกันด้วย Docker Compose ได้<br>2. ทดลองวัดขนาดข้อมูล พฤติกรรมของ Transaction การล็อก และการกู้คืนเมื่อระบบล่มของแต่ละ Storage Engine ได้<br>3. เลือกและเปลี่ยน Storage Engine ให้เหมาะกับลักษณะงานพร้อมให้เหตุผลจากผลการทดลองได้</td>
                    </tr>
                    <tr>
                        <td><strong>ด้านเจตคติ (Attitude - A)</strong></td>
                        <td>1. ตัดสินใจเลือกเทคโนโลยีจากหลักฐานการทดลอง ไม่ใช่จากความนิยม<br>2. ตระหนักถึงความสำคัญของความปลอดภัยของข้อมูลเมื่อเลือกแลกกับความเร็ว</td>
                    </tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 2</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-2-1">เรื่องที่ 2.1: Storage Engine คืออะไร และอยู่ตรงไหนในระบบฐานข้อมูล</a></li>
                    <li><a href="#topic-2-2">เรื่องที่ 2.2: โครงสร้างการจัดเก็บข้อมูล 4 แบบ — B+Tree, LSM-Tree, Columnar และ In-Memory</a></li>
                    <li><a href="#topic-2-3">เรื่องที่ 2.3: กลไกความทนทานของข้อมูล — WAL, MVCC และการล็อก</a></li>
                    <li><a href="#topic-2-4">เรื่องที่ 2.4: Storage Engine ของฐานข้อมูลที่ใช้งานในปัจจุบัน</a></li>
                    <li><a href="#topic-2-5">เรื่องที่ 2.5: วิวัฒนาการจากอดีต ปัจจุบัน และแนวโน้มในอนาคต</a></li>
                    <li><a href="#topic-2-6">เรื่องที่ 2.6: การเลือกใช้และการจัดการ Storage Engine</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: Storage Engine Lab — ทดลองและเปรียบเทียบ 7 ฐานข้อมูลด้วย Docker (10 ขั้นตอน)</a></li>
                </ul>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <!-- ===================== 2.1 ===================== -->
                <h4 class="topic-title" id="topic-2-1">เรื่องที่ 2.1: Storage Engine คืออะไร และอยู่ตรงไหนในระบบฐานข้อมูล</h4>
                <p>
                    เปรียบระบบฐานข้อมูลเป็นห้องสมุด <strong>ชั้นประมวลผลคำสั่ง (Query Layer)</strong> คือบรรณารักษ์ที่รับคำขอ "ขอหนังสือวิชาฐานข้อมูลทุกเล่ม" แล้ววางแผนว่าจะหาอย่างไร ส่วน <strong>Storage Engine</strong> คือระบบชั้นวางและวิธีจัดเรียงหนังสือ ว่าจะเรียงตามรหัส แยกตามหมวด ย่อส่วนเก็บในกล่อง หรือวางไว้บนโต๊ะหน้าเคาน์เตอร์เพื่อหยิบได้ทันที คำขอเดียวกันจึงใช้เวลาและพื้นที่ต่างกันตามวิธีจัดเก็บ
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit2-architecture.svg" alt="แผนภาพ 3 ชั้นของระบบฐานข้อมูล: ชั้นประมวลผลคำสั่ง ชั้น Storage Engine ที่มี Buffer Pool โครงสร้างข้อมูล Transaction และ Log และชั้นไฟล์บนดิสก์" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 2.1:</strong> ตำแหน่งของ Storage Engine ในสถาปัตยกรรมของระบบฐานข้อมูล
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p>ทุก Storage Engine มีองค์ประกอบพื้นฐานคล้ายกัน แต่ออกแบบรายละเอียดต่างกัน:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="24%">องค์ประกอบ</th><th>หน้าที่</th><th width="30%">ตัวอย่างในระบบจริง</th></tr>
                    <tr><td><strong>หน้า (Page / Block)</strong></td><td>หน่วยย่อยที่สุดที่อ่าน-เขียนกับดิสก์ ไม่ได้อ่านทีละแถวแต่อ่านทีละหน้า</td><td>InnoDB 16 KB, PostgreSQL และ SQL Server 8 KB</td></tr>
                    <tr><td><strong>Buffer Pool / Cache</strong></td><td>พักหน้าที่ใช้บ่อยไว้ใน RAM เพราะ RAM เร็วกว่าดิสก์หลายพันเท่า</td><td><code class="inline-code">innodb_buffer_pool_size</code>, <code class="inline-code">shared_buffers</code>, WiredTiger Cache</td></tr>
                    <tr><td><strong>Log ก่อนเขียน (WAL / Redo Log / Journal)</strong></td><td>บันทึก "สิ่งที่กำลังจะเปลี่ยน" ลงไฟล์ต่อท้ายก่อน ไฟดับแล้วนำมาเล่นซ้ำเพื่อกู้คืน</td><td>InnoDB Redo Log, PostgreSQL WAL, MongoDB Journal, Redis AOF</td></tr>
                    <tr><td><strong>Transaction และการล็อก</strong></td><td>ทำให้หลายคนแก้ไขพร้อมกันได้โดยข้อมูลไม่เสีย (ACID จากหน่วยที่ 1)</td><td>Row Lock, Table Lock, MVCC</td></tr>
                    <tr><td><strong>การบีบอัด (Compression)</strong></td><td>ลดพื้นที่ดิสก์และปริมาณ I/O แลกกับ CPU เล็กน้อย</td><td>Snappy, zstd, LZ4, zlib</td></tr>
                </table>
                <p>
                    ฐานข้อมูลแต่ละค่ายให้ผู้ใช้ "เลือก" Storage Engine ได้ไม่เท่ากัน <strong>MySQL และ MariaDB</strong> มีสถาปัตยกรรมแบบ <em>Pluggable</em> เลือก Engine ได้ <strong>รายตาราง</strong> ด้วย <code class="inline-code">ENGINE = ...</code> ส่วน <strong>PostgreSQL, SQL Server, MongoDB และ Redis</strong> มี Engine หลักเพียงตัวเดียวแต่เลือก "รูปแบบการเก็บ" ได้ เช่น UNLOGGED, Columnstore, ระดับการบีบอัด หรือ Persistence ขณะที่บริการคลาวด์อย่าง <strong>Firebase</strong> ผู้ใช้ไม่ต้อง (และเลือกไม่ได้) จัดการ Storage Engine เลย
                </p>

                <!-- ===================== 2.2 ===================== -->
                <h4 class="topic-title" id="topic-2-2">เรื่องที่ 2.2: โครงสร้างการจัดเก็บข้อมูล 4 แบบ — B+Tree, LSM-Tree, Columnar และ In-Memory</h4>
                <p>
                    แม้ฐานข้อมูลจะมีหลายร้อยยี่ห้อ แต่ Storage Engine ในปัจจุบันเกือบทั้งหมดใช้โครงสร้างหลักเพียง 4 แบบ (หรือผสมกัน) แต่ละแบบเกิดจากการเลือก "แลก" ระหว่างความเร็วในการอ่าน ความเร็วในการเขียน และพื้นที่จัดเก็บ ดังรูปที่ 2.2
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit2-structures.svg" alt="แผนภาพเปรียบเทียบโครงสร้าง B+Tree, LSM-Tree, Columnar และ In-Memory พร้อมจุดเด่นและตัวอย่างฐานข้อมูลที่ใช้" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 2.2:</strong> โครงสร้างการจัดเก็บข้อมูล 4 แบบหลักและฐานข้อมูลที่ใช้
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <div class="table-scroll">
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="16%">โครงสร้าง</th><th>อ่านทีละแถว</th><th>เขียน/แก้ไข</th><th>สรุปข้อมูลจำนวนมาก</th><th>พื้นที่</th><th width="22%">งานที่เหมาะ</th></tr>
                    <tr><td><strong>B+Tree</strong></td><td>⭐⭐⭐ เร็ว</td><td>⭐⭐ ดี (แก้ที่เดิม)</td><td>⭐⭐</td><td>ปานกลาง</td><td>ระบบธุรกรรมทั่วไป (OLTP) เช่น ทะเบียน ร้านค้า</td></tr>
                    <tr><td><strong>LSM-Tree</strong></td><td>⭐⭐ (อาจค้นหลายไฟล์)</td><td>⭐⭐⭐ เร็วมาก</td><td>⭐⭐</td><td>เล็ก (บีบอัดดี)</td><td>ข้อมูลไหลเข้าตลอดเวลา เช่น Log, IoT, Social Feed</td></tr>
                    <tr><td><strong>Columnar</strong></td><td>⭐ ช้า</td><td>⭐ (เหมาะเพิ่มทีละมาก)</td><td>⭐⭐⭐ เร็วมาก</td><td>เล็กมาก</td><td>รายงาน แดชบอร์ด วิเคราะห์ข้อมูล (OLAP)</td></tr>
                    <tr><td><strong>In-Memory</strong></td><td>⭐⭐⭐ เร็วที่สุด</td><td>⭐⭐⭐ เร็วที่สุด</td><td>⭐⭐</td><td>จำกัดด้วย RAM</td><td>Cache, Session, ตัวนับ, กระดานคะแนน</td></tr>
                </table>
                </div>
                <p>
                    คำศัพท์ที่จะพบบ่อย: <strong>OLTP</strong> (Online Transaction Processing) คืองานที่อ่าน-เขียนทีละน้อยแต่บ่อยมาก เช่น บันทึกการลงทะเบียน 1 รายการ ส่วน <strong>OLAP</strong> (Online Analytical Processing) คืองานที่อ่านข้อมูลจำนวนมหาศาลเพื่อสรุปผล เช่น "คะแนนเฉลี่ยของทุกวิชาย้อนหลัง 5 ปี" Storage Engine ที่เก่งงานหนึ่งมักไม่เก่งอีกงานหนึ่ง ระบบขนาดใหญ่จึงมักใช้ฐานข้อมูลหลายแบบร่วมกัน
                </p>

                <!-- ===================== 2.3 ===================== -->
                <h4 class="topic-title" id="topic-2-3">เรื่องที่ 2.3: กลไกความทนทานของข้อมูล — WAL, MVCC และการล็อก</h4>
                <p><strong>1) Write-Ahead Logging (WAL): ทำไมไฟดับแล้วข้อมูลไม่หาย</strong></p>
                <p>
                    การเขียนข้อมูลลงตำแหน่งจริงในไฟล์ตาราง (สุ่มตำแหน่ง) ทุกครั้งช้ามาก Storage Engine ส่วนใหญ่จึงเขียน "บันทึกการเปลี่ยนแปลง" ต่อท้ายไฟล์ Log ก่อน (เร็วเพราะเขียนเรียงต่อกัน) แล้วค่อยทยอยเขียนลงไฟล์ตารางภายหลัง (Checkpoint) เมื่อเครื่องดับกะทันหัน ฐานข้อมูลจะอ่าน Log มาทำซ้ำ (Redo) จนข้อมูลกลับมาครบ นี่คือที่มาของคุณสมบัติ <strong>D (Durability)</strong> ใน ACID ห้องปฏิบัติการขั้นตอนที่ 6 จะดับเครื่อง PostgreSQL กะทันหันเพื่อดูการ Redo จริง และเปรียบเทียบกับตาราง UNLOGGED ที่ไม่มี WAL
                </p>
                <p><strong>2) การล็อก (Locking): Row-level กับ Table-level</strong></p>
                <p>
                    เมื่อผู้ใช้ 2 คนแก้ไขข้อมูลพร้อมกัน <strong>Table-level Lock</strong> (MyISAM, MEMORY) จะล็อกทั้งตาราง คนที่สองต้องรอแม้จะแก้ไขคนละแถว ส่วน <strong>Row-level Lock</strong> (InnoDB, MyRocks, PostgreSQL, SQL Server) ล็อกเฉพาะแถวที่แก้ไข และ <strong>Document-level</strong> (MongoDB WiredTiger) ล็อกเฉพาะเอกสาร ระบบที่มีผู้ใช้พร้อมกันจำนวนมากจึงต้องใช้ Engine ที่ล็อกละเอียด (ทดลองจริงในขั้นตอนที่ 3)
                </p>
                <p><strong>3) MVCC (Multi-Version Concurrency Control): อ่านไม่ต้องรอเขียน</strong></p>
                <p>
                    แทนที่จะแก้ไขข้อมูลทับของเดิม Engine สมัยใหม่จะเก็บ "หลายเวอร์ชัน" ของแถวไว้ชั่วคราว ผู้ที่กำลังอ่านจะเห็นข้อมูลเวอร์ชันเดิมที่สอดคล้องกัน (Snapshot) ขณะที่อีกคนกำลังแก้ไข ทำให้ <strong>การอ่านไม่ต้องรอการเขียน</strong> แต่ละค่ายเก็บเวอร์ชันเก่าต่างกัน: PostgreSQL เก็บแถวเวอร์ชันใหม่ไว้ในตารางเลยแล้วให้ <code class="inline-code">VACUUM</code> เก็บกวาดแถวเก่า (ขั้นตอนที่ 7 จะเห็นตารางโตขึ้นเท่าตัวหลัง UPDATE) ส่วน InnoDB เก็บเวอร์ชันเก่าไว้แยกใน Undo Log
                </p>
                <div class="table-scroll">
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="20%">ระบบ</th><th>กลไกกันข้อมูลหาย</th><th>ตัวเลือกที่แลกความปลอดภัยกับความเร็ว</th></tr>
                    <tr><td>MySQL / MariaDB (InnoDB)</td><td>Redo Log + Doublewrite Buffer</td><td><code class="inline-code">innodb_flush_log_at_trx_commit</code> = 1 (ปลอดภัยที่สุด, ค่าเริ่มต้น) / 2 / 0</td></tr>
                    <tr><td>PostgreSQL</td><td>WAL</td><td>ตาราง <code class="inline-code">UNLOGGED</code>, <code class="inline-code">synchronous_commit = off</code></td></tr>
                    <tr><td>SQL Server</td><td>Transaction Log (.ldf)</td><td>Recovery Model (FULL / SIMPLE), Delayed Durability</td></tr>
                    <tr><td>MongoDB (WiredTiger)</td><td>Journal + Checkpoint ทุก 60 วินาที</td><td>Write Concern เช่น <code class="inline-code">{ w: 1, j: true }</code></td></tr>
                    <tr><td>Redis</td><td>RDB (Snapshot) และ/หรือ AOF (Log)</td><td>ปิด Persistence, <code class="inline-code">appendfsync</code> always / everysec / no</td></tr>
                </table>
                </div>

                <!-- ===================== 2.4 ===================== -->
                <h4 class="topic-title" id="topic-2-4">เรื่องที่ 2.4: Storage Engine ของฐานข้อมูลที่ใช้งานในปัจจุบัน</h4>
                <p>ตารางต่อไปนี้สรุปเวอร์ชันที่ใช้ในห้องปฏิบัติการ (ตรวจสอบจริงเมื่อพฤศจิกายน 2569) และ Storage Engine ที่ใช้งานจริงในปัจจุบัน:</p>
                <div class="table-scroll">
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="17%">ฐานข้อมูล</th><th width="24%">Storage Engine หลัก</th><th>Engine / รูปแบบอื่นที่เลือกได้</th><th width="22%">จุดเด่นที่ควรรู้</th></tr>
                    <tr><td><span class="lab-tag t-mysql">MySQL 8.4 LTS</span></td><td><strong>InnoDB</strong> (B+Tree แบบ Clustered Index) ค่าเริ่มต้นตั้งแต่ 5.5</td><td>MyISAM, MEMORY, ARCHIVE, CSV, BLACKHOLE, MRG_MYISAM (NDB สำหรับ MySQL Cluster)</td><td>ตั้งแต่ 8.0 ตารางระบบทั้งหมดเป็น InnoDB, MyISAM เหลือไว้เพื่อความเข้ากันได้</td></tr>
                    <tr><td><span class="lab-tag t-maria">MariaDB 11.8 LTS</span></td><td><strong>InnoDB</strong></td><td><strong>Aria</strong> (MyISAM ที่ทนไฟดับ), <strong>MyRocks</strong> (LSM-Tree), ColumnStore, S3, Spider (กระจายข้อมูล), SEQUENCE</td><td>มี Engine ให้เลือกมากที่สุด ติดตั้งเพิ่มเป็น Plugin ได้</td></tr>
                    <tr><td><span class="lab-tag t-pg">PostgreSQL 18</span></td><td><strong>heap</strong> + MVCC + WAL (ดัชนี B-Tree แยกจากตาราง)</td><td>ตาราง UNLOGGED, ดัชนีหลายแบบ (btree, hash, gin, gist, spgist, brin), Table Access Method ผ่านส่วนขยาย เช่น Citus Columnar, OrioleDB</td><td>ข้อมูลยาวเกิน ~2 KB ย้ายไปเก็บแบบบีบอัดใน TOAST อัตโนมัติ</td></tr>
                    <tr><td><span class="lab-tag t-mssql">SQL Server 2025</span></td><td><strong>Rowstore</strong> (B+Tree หรือ Heap) + Transaction Log</td><td><strong>Columnstore Index</strong>, In-Memory OLTP (Memory-Optimized Tables)</td><td>ผสม Rowstore กับ Columnstore ในฐานข้อมูลเดียวได้</td></tr>
                    <tr><td><span class="lab-tag t-mongo">MongoDB 8.0</span></td><td><strong>WiredTiger</strong> (B+Tree + Journal + บีบอัด) ค่าเริ่มต้นตั้งแต่ 3.2</td><td>เลือกการบีบอัด none / snappy / zlib / zstd รายคอลเลกชัน, In-Memory Engine (รุ่น Enterprise)</td><td>ล็อกระดับเอกสาร, MMAPv1 รุ่นเก่าถูกยกเลิกแล้ว</td></tr>
                    <tr><td><span class="lab-tag t-redis">Redis 8 / Valkey</span></td><td><strong>In-Memory</strong> (Hash Table ใน RAM)</td><td>Persistence: RDB, AOF หรือทั้งสองแบบ</td><td>เร็วที่สุด เหมาะเป็น Cache คู่กับฐานข้อมูลหลัก</td></tr>
                    <tr><td><span class="lab-tag" style="background:#f59e0b;">Firebase</span></td><td><strong>Cloud Firestore</strong>: เอกสาร/คอลเลกชัน ทำงานบนโครงสร้าง Spanner ของ Google<br><strong>Realtime Database</strong>: ข้อมูลเป็นต้นไม้ JSON ก้อนเดียว</td><td>ไม่มีให้เลือก (Fully Managed) ฝั่งแอปมีแคชออฟไลน์ (IndexedDB ในเบราว์เซอร์, SQLite บนมือถือ)</td><td>Firestore สร้างดัชนีทุกฟิลด์ให้อัตโนมัติ คิดค่าบริการตามจำนวนครั้งที่อ่าน-เขียน</td></tr>
                    <tr><td><span class="lab-tag t-ch">ClickHouse 25.8</span></td><td><strong>MergeTree</strong> (Columnar + รวมไฟล์เบื้องหลังคล้าย LSM)</td><td>ReplacingMergeTree, SummingMergeTree, Log, Memory ฯลฯ</td><td>ฐานข้อมูลวิเคราะห์ (OLAP) ที่เร็วมาก บีบอัดด้วย LZ4 เป็นค่าเริ่มต้น</td></tr>
                    <tr><td>SQLite</td><td>B-Tree ในไฟล์เดียว</td><td>Rollback Journal หรือ WAL Mode</td><td>ฝังอยู่ในแอปมือถือ เบราว์เซอร์ และโปรแกรมทั่วไป ไม่ต้องมีเซิร์ฟเวอร์</td></tr>
                    <tr><td>Cassandra / ScyllaDB</td><td>LSM-Tree</td><td>กลยุทธ์ Compaction หลายแบบ</td><td>เขียนได้มหาศาล กระจายหลายเครื่อง</td></tr>
                </table>
                </div>
                <blockquote>
                    <strong>📌 กรณีศึกษา Firebase:</strong> Firebase เป็นบริการ Backend-as-a-Service ของ Google ผู้พัฒนาไม่ต้องติดตั้งหรือดูแลเซิร์ฟเวอร์ฐานข้อมูลเลย ข้อดีคือเริ่มใช้งานเร็วและซิงค์ข้อมูลแบบ Real-time ไปยังแอปได้ทันที ข้อแลกเปลี่ยนคือ <strong>ไม่สามารถเลือกหรือปรับแต่ง Storage Engine ได้</strong> ไม่มี JOIN แบบ SQL และค่าใช้จ่ายขึ้นกับจำนวนครั้งที่อ่าน-เขียน การออกแบบโครงสร้างข้อมูลแบบ Document (หน่วยที่ 1) ให้ดีตั้งแต่ต้นจึงสำคัญมาก Firebase ไม่สามารถติดตั้งใน Docker ได้แบบฐานข้อมูลอื่นในห้องปฏิบัติการ จึงศึกษาในรูปแบบกรณีศึกษา และเปรียบเทียบแนวคิดกับ MongoDB ซึ่งเป็นฐานข้อมูลแบบ Document เหมือนกัน
                </blockquote>
                <p class="observe">📚 แหล่งอ้างอิง: <a href="https://dev.mysql.com/doc/refman/8.4/en/storage-engines.html" target="_blank" rel="noopener">MySQL 8.4 — Alternative Storage Engines</a> · <a href="https://mariadb.com/docs/server/server-usage/storage-engines" target="_blank" rel="noopener">MariaDB Storage Engines</a> · <a href="https://www.postgresql.org/docs/18/storage.html" target="_blank" rel="noopener">PostgreSQL 18 — Database Physical Storage</a> · <a href="https://learn.microsoft.com/sql/relational-databases/indexes/columnstore-indexes-overview" target="_blank" rel="noopener">SQL Server Columnstore</a> · <a href="https://www.mongodb.com/docs/manual/core/wiredtiger/" target="_blank" rel="noopener">MongoDB WiredTiger</a> · <a href="https://redis.io/docs/latest/operate/oss_and_stack/management/persistence/" target="_blank" rel="noopener">Redis Persistence</a> · <a href="https://firebase.google.com/docs/database/rtdb-vs-firestore" target="_blank" rel="noopener">Firebase — Choose a Database</a> · <a href="https://clickhouse.com/docs/engines/table-engines/mergetree-family/mergetree" target="_blank" rel="noopener">ClickHouse MergeTree</a></p>

                <!-- ===================== 2.5 ===================== -->
                <h4 class="topic-title" id="topic-2-5">เรื่องที่ 2.5: วิวัฒนาการจากอดีต ปัจจุบัน และแนวโน้มในอนาคต</h4>
                <p>
                    Storage Engine พัฒนาตามข้อจำกัดของฮาร์ดแวร์และความต้องการในแต่ละยุค จากยุคที่ดิสก์หมุนช้าและมีผู้ใช้ไม่กี่คน สู่ยุคเว็บที่มีผู้ใช้พร้อมกันหลายล้านคน ยุค Big Data และยุคคลาวด์กับ AI ในปัจจุบัน ดังรูปที่ 2.3
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit2-timeline.svg" alt="เส้นเวลาวิวัฒนาการของ Storage Engine 5 ยุค ตั้งแต่ ISAM และ B-Tree ยุคบุกเบิก ยุค Open Source ยุค NoSQL ยุคคลาวด์ จนถึงแนวโน้มในอนาคต" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 2.3:</strong> วิวัฒนาการของ Storage Engine จากอดีตถึงอนาคต
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p><strong>เทคโนโลยีเก่าที่ควรรู้จัก (แต่ไม่ควรเลือกใช้ในระบบใหม่):</strong></p>
                <ul style="margin: 10px 0 15px 20px; line-height: 1.8;">
                    <li><strong>ISAM / MyISAM</strong> — เคยเป็นค่าเริ่มต้นของ MySQL ยุคเว็บ 1.0 เร็วในการอ่าน แต่ไม่มี Transaction ล็อกทั้งตาราง และไฟล์เสียหายได้เมื่อไฟดับ (ต้องสั่ง <code class="inline-code">REPAIR TABLE</code>) ถูกแทนที่ด้วย InnoDB</li>
                    <li><strong>MongoDB MMAPv1</strong> — Engine แรกของ MongoDB ใช้การแมปไฟล์เข้าหน่วยความจำ ล็อกทั้งคอลเลกชันและไม่บีบอัดข้อมูล ถูกแทนที่ด้วย WiredTiger และยกเลิกไปตั้งแต่เวอร์ชัน 4.2</li>
                    <li><strong>MEMORY / HEAP Engine</strong> — ยังใช้ได้กับตารางชั่วคราว แต่สำหรับงาน Cache ปัจจุบันนิยมใช้ Redis หรือ Valkey ที่มีความสามารถมากกว่า</li>
                </ul>
                <p><strong>แนวโน้มในอนาคต:</strong></p>
                <ul style="margin: 10px 0 15px 20px; line-height: 1.8;">
                    <li><strong>แยก Compute ออกจาก Storage (Disaggregated Storage)</strong> — ฐานข้อมูลคลาวด์ เช่น Amazon Aurora และ Neon ให้เครื่องประมวลผลหลายเครื่องใช้ชั้นจัดเก็บร่วมกัน ขยายและย่อได้อัตโนมัติแบบ Serverless</li>
                    <li><strong>เก็บข้อมูลบน Object Storage ด้วยรูปแบบเปิด</strong> — ไฟล์ Parquet และตาราง Apache Iceberg บน S3 ที่หลายเครื่องมืออ่านร่วมกันได้ (Lakehouse) ลดการผูกขาดกับฐานข้อมูลยี่ห้อเดียว</li>
                    <li><strong>HTAP</strong> — ระบบเดียวทำได้ทั้งงานธุรกรรม (Row) และงานวิเคราะห์ (Column) เช่น SQL Server ที่ใช้ Rowstore คู่กับ Columnstore</li>
                    <li><strong>Vector Storage สำหรับ AI</strong> — ทุกค่ายเพิ่มชนิดข้อมูลและดัชนี Vector เพื่อค้นหาตามความหมาย เช่น pgvector, MongoDB Vector Search, SQL Server 2025</li>
                    <li><strong>ฮาร์ดแวร์ใหม่</strong> — NVMe ที่เร็วขึ้น, Asynchronous I/O (PostgreSQL 18 เริ่มใช้แล้ว) และหน่วยความจำแบบ CXL ทำให้ Engine ต้องออกแบบใหม่ให้ใช้ประโยชน์ได้เต็มที่</li>
                </ul>

                <!-- ===================== 2.6 ===================== -->
                <h4 class="topic-title" id="topic-2-6">เรื่องที่ 2.6: การเลือกใช้และการจัดการ Storage Engine</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="34%">ลักษณะงาน</th><th>ตัวเลือกที่แนะนำ</th></tr>
                    <tr><td>ระบบธุรกรรมทั่วไป (ทะเบียน, ร้านค้า, การเงิน)</td><td>InnoDB (MySQL/MariaDB), PostgreSQL heap, SQL Server Rowstore</td></tr>
                    <tr><td>ข้อมูลเข้าตลอดเวลาปริมาณมาก ต้องการประหยัดพื้นที่</td><td>MyRocks, Cassandra/ScyllaDB (LSM-Tree)</td></tr>
                    <tr><td>รายงาน แดชบอร์ด วิเคราะห์ข้อมูลย้อนหลังจำนวนมาก</td><td>ClickHouse, SQL Server Columnstore, MariaDB ColumnStore</td></tr>
                    <tr><td>Cache, Session, ตัวนับ, ข้อมูลที่ต้องการความเร็วสูงสุด</td><td>Redis / Valkey (เปิด AOF ถ้าข้อมูลห้ามหาย)</td></tr>
                    <tr><td>ข้อมูลโครงสร้างยืดหยุ่น (JSON)</td><td>MongoDB WiredTiger (เลือก zstd ถ้าต้องการประหยัดพื้นที่)</td></tr>
                    <tr><td>แอปมือถือที่ต้องการซิงค์ Real-time โดยไม่ดูแลเซิร์ฟเวอร์</td><td>Firebase Cloud Firestore</td></tr>
                    <tr><td>เก็บ Log เก่าไว้ตรวจสอบ ไม่ต้องแก้ไข</td><td>ARCHIVE (MySQL), ตาราง Columnar หรือไฟล์ Parquet</td></tr>
                    <tr><td>ข้อมูลชั่วคราวที่สร้างใหม่ได้ เช่น ตารางพักข้อมูลระหว่างนำเข้า</td><td>PostgreSQL UNLOGGED, MEMORY</td></tr>
                </table>
                <p>คำสั่งจัดการ Storage Engine ที่ใช้บ่อยใน MySQL/MariaDB:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">SQL (MySQL / MariaDB)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SHOW ENGINES;                                   -- ดู Engine ทั้งหมดที่ใช้ได้
SHOW TABLE STATUS WHERE Name = 'score_innodb';  -- ดู Engine, จำนวนแถว, ขนาดของตาราง
CREATE TABLE report_archive (...) ENGINE = ARCHIVE;   -- กำหนด Engine ตอนสร้างตาราง
ALTER TABLE report_archive ENGINE = InnoDB;     -- เปลี่ยน Engine (สร้างตารางใหม่ทั้งตาราง ใช้เวลาตามขนาดข้อมูล)</pre>
</div>
                <p style="font-size:0.9rem; color:#64748b;">💡 การ <code class="inline-code">ALTER TABLE ... ENGINE</code> กับตารางขนาดใหญ่จะคัดลอกข้อมูลทั้งหมดใหม่และอาจล็อกตารางระหว่างทำงาน ในระบบจริงควรทำช่วงที่มีผู้ใช้น้อยและสำรองข้อมูลก่อนเสมอ</p>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ตัวอย่างการปฏิบัติการทีละขั้นตอน (Step-by-Step Walkthrough)</h3>
                <p>
                    ห้องปฏิบัติการนี้รันฐานข้อมูล 7 ระบบพร้อมกันในเครื่องเดียวด้วย Docker Compose แล้วใส่ <strong>ข้อมูลชุดเดียวกัน</strong> (บันทึกคะแนนนักศึกษา 200,000 แถว ประกอบด้วย id, student_id, subject, score และ note ภาษาไทย) ลงในทุก Storage Engine เพื่อเปรียบเทียบอย่างยุติธรรม ผลลัพธ์ที่แสดงในบทเรียนมาจากการรันจริงบน Windows 11 + Docker Desktop ตัวเลขของผู้เรียนอาจต่างเล็กน้อย (โดยเฉพาะเวลา) แต่แนวโน้มต้องเหมือนกัน
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="12%">ขั้นตอน</th><th>ห้องปฏิบัติการ</th><th width="36%">สิ่งที่จะได้เห็น</th></tr>
                    <tr><td>1</td><td>เตรียม Storage Engine Lab ด้วย Docker Compose</td><td>ฐานข้อมูล 7 ระบบและการใช้ RAM</td></tr>
                    <tr><td>2</td><td><span class="lab-tag t-mysql">MySQL</span> ข้อมูลเดียวกัน 5 Engine</td><td>ขนาดและไฟล์ที่ต่างกัน</td></tr>
                    <tr><td>3</td><td><span class="lab-tag t-mysql">MySQL</span> Transaction, การล็อก และการรีสตาร์ต</td><td>ROLLBACK, Row Lock vs Table Lock, MEMORY หาย</td></tr>
                    <tr><td>4</td><td><span class="lab-tag t-maria">MariaDB</span> InnoDB vs MyRocks vs Aria</td><td>B+Tree เทียบ LSM-Tree</td></tr>
                    <tr><td>5–6</td><td><span class="lab-tag t-pg">PostgreSQL</span> WAL, UNLOGGED และการล่มของเซิร์ฟเวอร์</td><td>การกู้คืนด้วย Redo</td></tr>
                    <tr><td>7</td><td><span class="lab-tag t-pg">PostgreSQL</span> MVCC และ VACUUM</td><td>แถวเวอร์ชันเก่า (Dead Tuple)</td></tr>
                    <tr><td>8</td><td><span class="lab-tag t-mongo">MongoDB</span> WiredTiger กับการบีบอัด 3 แบบ</td><td>none / snappy / zstd</td></tr>
                    <tr><td>9</td><td><span class="lab-tag t-redis">Redis</span> RDB vs AOF</td><td>ข้อมูลรอดหรือไม่เมื่อล่ม</td></tr>
                    <tr><td>10</td><td><span class="lab-tag t-mssql">SQL Server</span> <span class="lab-tag t-ch">ClickHouse</span> Rowstore vs Columnstore (เสริม) และสรุปผล</td><td>พลังของ Columnar</td></tr>
                </table>
                <div class="download-box">
                    📦 <strong>ดาวน์โหลดไฟล์ห้องปฏิบัติการทั้งหมด:</strong> <a href="downloads/unit2-storage-lab.zip" download>unit2-storage-lab.zip</a> (docker-compose.yml, Dockerfile ของ MariaDB และสคริปต์ทดลอง 9 ไฟล์ในโฟลเดอร์ labs) หรือคัดลอกจากกล่องโค้ดในแต่ละขั้นตอนก็ได้
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>เตรียม Storage Engine Lab ด้วย Docker Compose</strong>
                        <p>สร้างโฟลเดอร์ <code class="inline-code">storage-lab</code> (เช่น ใน Documents) ให้มีโครงสร้างดังนี้ แล้วเปิดโฟลเดอร์ใน VS Code:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">โครงสร้างโฟลเดอร์</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>storage-lab/
├── docker-compose.yml
├── mariadb/
│   └── Dockerfile
└── labs/
    ├── 01-mysql-engines.sql
    ├── 02-mysql-transaction.sql
    ├── 03-mariadb-engines.sql
    ├── 04-postgres-wal.sql
    ├── 05-postgres-mvcc.sql
    ├── 06-mongo-compression.js
    ├── 07-redis-load.lua
    ├── 08-mssql-columnstore.sql
    └── 09-clickhouse-columnar.sql</pre>
</div>
                        <p><strong>1.1</strong> ไฟล์ <code class="inline-code">docker-compose.yml</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">docker-compose.yml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># Storage Engine Lab: ฐานข้อมูลหลายค่ายในเครื่องเดียว
# ไม่เปิดพอร์ตออกนอกเครื่อง (ไม่ชนกับฐานข้อมูลอื่นที่มีอยู่) ทดลองผ่าน docker compose exec
# รหัสผ่านในไฟล์นี้ใช้สำหรับห้องปฏิบัติการในเครื่องตนเองเท่านั้น
services:
  mysql:
    image: mysql:8.4
    container_name: lab-mysql
    environment:
      MYSQL_ROOT_PASSWORD: lab1234
      MYSQL_DATABASE: lab
    configs:
      - source: mysql_client
        target: /etc/mysql/conf.d/lab-client.cnf
        mode: 0444
    volumes:
      - mysql-data:/var/lib/mysql
      - ./labs:/labs:ro

  mariadb:
    build: ./mariadb
    image: storage-lab-mariadb:11.8-myrocks
    container_name: lab-mariadb
    environment:
      MARIADB_ROOT_PASSWORD: lab1234
      MARIADB_DATABASE: lab
    configs:
      - source: mysql_client
        target: /etc/mysql/conf.d/lab-client.cnf
        mode: 0444
    volumes:
      - mariadb-data:/var/lib/mysql
      - ./labs:/labs:ro

  postgres:
    image: postgres:18
    container_name: lab-postgres
    environment:
      POSTGRES_PASSWORD: lab1234
      POSTGRES_DB: lab
    volumes:
      - postgres-data:/var/lib/postgresql
      - ./labs:/labs:ro

  mongo:
    image: mongo:8.0
    container_name: lab-mongo
    volumes:
      - mongo-data:/data/db
      - ./labs:/labs:ro

  redis:
    image: redis:8
    container_name: lab-redis
    volumes:
      - redis-data:/data
      - ./labs:/labs:ro

  # Redis ตัวที่ 2: ปิด RDB snapshot และเปิด AOF (บันทึกทุกคำสั่งเขียนต่อท้ายไฟล์)
  redis-aof:
    image: redis:8
    container_name: lab-redis-aof
    command: ["redis-server", "--appendonly", "yes", "--save", ""]
    volumes:
      - redis-aof-data:/data
      - ./labs:/labs:ro

  # ----- ตัวเลือกเสริม (ใช้ RAM มากกว่า) เปิดด้วย docker compose --profile ชื่อ up -d -----
  mssql:
    image: mcr.microsoft.com/mssql/server:2025-latest
    container_name: lab-mssql
    profiles: ["mssql"]
    environment:
      ACCEPT_EULA: "Y"
      MSSQL_SA_PASSWORD: "Lab#12345"
      MSSQL_PID: Developer
    volumes:
      - mssql-data:/var/opt/mssql
      - ./labs:/labs:ro

  clickhouse:
    image: clickhouse/clickhouse-server:25.8
    container_name: lab-clickhouse
    profiles: ["clickhouse"]
    environment:
      CLICKHOUSE_PASSWORD: lab1234
    volumes:
      - clickhouse-data:/var/lib/clickhouse
      - ./labs:/labs:ro

# ไฟล์ตั้งค่าโปรแกรม mysql/mariadb ฝั่ง Client: ให้รับส่งภาษาไทย (utf8mb4) ได้ถูกต้อง
# (ห้ามใส่ password ที่นี่ เพราะจะทำให้การติดตั้งฐานข้อมูลครั้งแรกล้มเหลว)
configs:
  mysql_client:
    content: |
      [client]
      default-character-set=utf8mb4

volumes:
  mysql-data:
  mariadb-data:
  postgres-data:
  mongo-data:
  redis-data:
  redis-aof-data:
  mssql-data:
  clickhouse-data:</pre>
</div>
                        <table class="grading-table" style="margin: 15px 0;">
                            <tr><th width="34%">ส่วนของไฟล์</th><th>ความหมาย</th></tr>
                            <tr><td>ไม่มี <code class="inline-code">ports:</code></td><td>ไม่เปิดพอร์ตออกนอกเครื่อง จึงไม่ชนกับ MySQL หรือ MongoDB ที่ผู้เรียนอาจติดตั้งไว้แล้ว ทุกการทดลองเข้าผ่าน <code class="inline-code">docker compose exec</code></td></tr>
                            <tr><td><code class="inline-code">./labs:/labs:ro</code></td><td>นำโฟลเดอร์ labs เข้าไปในทุก Container ที่ <code class="inline-code">/labs</code> แบบอ่านอย่างเดียว เพื่อสั่งรันสคริปต์จากภายใน Container (PowerShell ไม่รองรับเครื่องหมาย <code class="inline-code">&lt;</code> สำหรับส่งไฟล์เข้าโปรแกรม)</td></tr>
                            <tr><td><code class="inline-code">redis</code> และ <code class="inline-code">redis-aof</code></td><td>Redis 2 ตัว ตั้งค่า Persistence ต่างกัน เพื่อเปรียบเทียบในขั้นตอนที่ 9</td></tr>
                            <tr><td><code class="inline-code">profiles: ["mssql"]</code></td><td>บริการเสริมที่ใช้ RAM มาก จะไม่เริ่มทำงานจนกว่าจะสั่งด้วย <code class="inline-code">--profile</code></td></tr>
                            <tr><td><code class="inline-code">configs: mysql_client</code></td><td>สร้างไฟล์ตั้งค่าให้โปรแกรม mysql ใช้ <code class="inline-code">utf8mb4</code> ถ้าไม่ตั้ง ภาษาไทยจะถูกบันทึกเป็นอักขระเพี้ยน (เช่น <code class="inline-code">à¸šà¸±à¸™...</code>) เพราะโปรแกรมใน Container ใช้ latin1 เป็นค่าเริ่มต้น</td></tr>
                        </table>
                        <p><strong>1.2</strong> ไฟล์ <code class="inline-code">mariadb/Dockerfile</code> ต่อยอด Image ของ MariaDB ให้มี MyRocks:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">mariadb/Dockerfile</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># MariaDB 11.8 + MyRocks (Storage Engine แบบ LSM-Tree ที่พัฒนาโดย Meta/Facebook)
FROM mariadb:11.8
RUN apt-get update \
 &amp;&amp; apt-get install -y --no-install-recommends mariadb-plugin-rocksdb \
 &amp;&amp; rm -rf /var/lib/apt/lists/*</pre>
</div>
                        <p><strong>1.3</strong> สร้างไฟล์ในโฟลเดอร์ <code class="inline-code">labs</code> ทั้ง 9 ไฟล์ตามโค้ดในขั้นตอนที่ 2–10 (หรือแตกไฟล์ ZIP) แล้วเริ่มทำงาน (ครั้งแรกจะดาวน์โหลด Image ประมาณ 3 GB และสร้าง Image ของ MariaDB):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd storage-lab
docker compose up -d --build
docker compose ps</pre>
</div>
                        <p>รอประมาณ 1–2 นาทีให้ฐานข้อมูลเตรียมไฟล์ครั้งแรกเสร็จ ทุกบริการต้องมีสถานะ <strong>Up</strong> จากนั้นดูการใช้หน่วยความจำของแต่ละฐานข้อมูล:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker stats --no-stream</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ตัดมาเฉพาะคอลัมน์ NAME และ MEM USAGE หลังทำครบทุกขั้นตอน)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>lab-clickhouse   423.7MiB
lab-mssql        819.9MiB
lab-mysql        586.9MiB
lab-mongo        345.6MiB
lab-mariadb      292.4MiB
lab-postgres      60.8MiB
lab-redis-aof     17.0MiB
lab-redis         11.0MiB</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> PostgreSQL และ Redis ใช้หน่วยความจำน้อยมาก ส่วน SQL Server ใช้มากที่สุดและต้องการ RAM อย่างน้อย 2 GB ถ้าเครื่องมี RAM 8 GB ให้ทำขั้นตอนที่ 10 แยกต่างหาก</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mysql">MySQL</span> Lab A: ข้อมูลชุดเดียวกันใน 5 Storage Engine</strong>
                        <p>สร้างไฟล์ <code class="inline-code">labs/01-mysql-engines.sql</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/01-mysql-engines.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- 1) สร้างตารางต้นแบบด้วย InnoDB แล้วเติมข้อมูล 200,000 แถว ด้วย Recursive CTE
DROP TABLE IF EXISTS score_innodb, score_myisam, score_memory, score_archive, score_csv;
CREATE TABLE score_innodb (
  id         INT NOT NULL,
  student_id INT NOT NULL,
  subject    VARCHAR(10) NOT NULL,
  score      INT NOT NULL,
  note       VARCHAR(100) NOT NULL,
  PRIMARY KEY (id)
) ENGINE = InnoDB;

SET SESSION cte_max_recursion_depth = 200000;
INSERT INTO score_innodb
WITH RECURSIVE seq (n) AS (SELECT 1 UNION ALL SELECT n + 1 FROM seq WHERE n &lt; 200000)
SELECT n, n % 500 + 1, ELT(n % 4 + 1, 'DB', 'WEB', 'NET', 'AI'), n % 101,
       CONCAT('บันทึกคะแนนสอบกลางภาค ครั้งที่ ', n % 3 + 1)
FROM seq;

-- 2) สร้างตารางโครงสร้างเดียวกันใน Engine อื่น แล้วคัดลอกข้อมูลชุดเดียวกัน
CREATE TABLE score_myisam  LIKE score_innodb;
ALTER TABLE  score_myisam  ENGINE = MyISAM;
-- MEMORY จำกัดขนาดด้วยค่า max_heap_table_size (ค่าเริ่มต้น 16 MB) ต้องตั้งก่อนสร้างตาราง
SET SESSION max_heap_table_size = 256 * 1024 * 1024;
CREATE TABLE score_memory  LIKE score_innodb;
ALTER TABLE  score_memory  ENGINE = MEMORY;
-- ARCHIVE และ CSV ไม่รองรับ PRIMARY KEY แบบนี้ จึงสร้างแบบไม่มีดัชนี
CREATE TABLE score_archive (id INT NOT NULL, student_id INT NOT NULL, subject VARCHAR(10) NOT NULL,
  score INT NOT NULL, note VARCHAR(100) NOT NULL) ENGINE = ARCHIVE;
CREATE TABLE score_csv     (id INT NOT NULL, student_id INT NOT NULL, subject VARCHAR(10) NOT NULL,
  score INT NOT NULL, note VARCHAR(100) NOT NULL) ENGINE = CSV;

INSERT INTO score_myisam  SELECT * FROM score_innodb;
INSERT INTO score_memory  SELECT * FROM score_innodb;
INSERT INTO score_archive SELECT * FROM score_innodb;
INSERT INTO score_csv     SELECT * FROM score_innodb;

-- 3) เปรียบเทียบขนาด: ANALYZE ให้สถิติเป็นปัจจุบันก่อน
ANALYZE TABLE score_innodb, score_myisam, score_memory, score_archive, score_csv;
SELECT TABLE_NAME, ENGINE, TABLE_ROWS,
       ROUND(DATA_LENGTH / 1024 / 1024, 2)  AS data_mb,
       ROUND(INDEX_LENGTH / 1024 / 1024, 2) AS index_mb
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = 'lab' AND TABLE_NAME LIKE 'score\_%'
ORDER BY data_mb DESC;</pre>
</div>
                        <p>เข้าสู่ MySQL (รหัสผ่าน <code class="inline-code">lab1234</code>) ดู Engine ที่มี แล้วรันสคริปต์ด้วยคำสั่ง <code class="inline-code">source</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec mysql mysql -uroot -p lab</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">mysql&gt;</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT VERSION();
SHOW ENGINES;
source /labs/01-mysql-engines.sql</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (SHOW ENGINES ตัดคอลัมน์ XA และ Savepoints ออก)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>| ENGINE             | SUPPORT | TRANSACTIONS | COMMENT                                                        |
| ARCHIVE            | YES     | NO           | Archive storage engine                                         |
| BLACKHOLE          | YES     | NO           | /dev/null storage engine (anything you write to it disappears) |
| CSV                | YES     | NO           | CSV storage engine                                             |
| FEDERATED          | NO      | NULL         | Federated MySQL storage engine                                 |
| InnoDB             | DEFAULT | YES          | Supports transactions, row-level locking, and foreign keys     |
| MEMORY             | YES     | NO           | Hash based, stored in memory, useful for temporary tables      |
| MRG_MYISAM         | YES     | NO           | Collection of identical MyISAM tables                          |
| MyISAM             | YES     | NO           | MyISAM storage engine                                          |
| ndbcluster         | NO      | NULL         | Clustered, fault-tolerant tables                               |
| PERFORMANCE_SCHEMA | YES     | NO           | Performance Schema                                             |</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ผลจาก source ตัดมาเฉพาะส่วนสำคัญ)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Query OK, 200000 rows affected (1.18 sec)     ← เติม InnoDB
Query OK, 200000 rows affected (1.01 sec)     ← คัดลอกไป MyISAM
Query OK, 200000 rows affected (0.65 sec)     ← คัดลอกไป MEMORY
Query OK, 200000 rows affected (1.00 sec)     ← คัดลอกไป ARCHIVE
Query OK, 200000 rows affected (0.72 sec)     ← คัดลอกไป CSV

+---------------+---------+------------+---------+----------+
| TABLE_NAME    | ENGINE  | TABLE_ROWS | data_mb | index_mb |
+---------------+---------+------------+---------+----------+
| score_memory  | MEMORY  |     200000 |   87.70 |     4.64 |
| score_innodb  | InnoDB  |     198480 |   26.55 |     0.00 |
| score_myisam  | MyISAM  |     200000 |   21.35 |     1.96 |
| score_archive | ARCHIVE |     200000 |    1.82 |     0.00 |
| score_csv     | CSV     |     200000 |    0.00 |     0.00 |
+---------------+---------+------------+---------+----------+</pre>
</div>
                        <p>พิมพ์ <code class="inline-code">exit</code> แล้วดูไฟล์จริงที่แต่ละ Engine สร้างบนดิสก์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec mysql ls -lh /var/lib/mysql/lab
docker compose exec mysql head -2 /var/lib/mysql/lab/score_csv.CSV</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-rw-r----- 1 mysql mysql 1.9M Nov 23 04:04 score_archive.ARZ
-rw-r----- 1 mysql mysql 5.3K Nov 23 04:04 score_archive_372.sdi
-rw-r----- 1 mysql mysql   35 Nov 23 04:04 score_csv.CSM
-rw-r----- 1 mysql mysql  22M Nov 23 04:04 score_csv.CSV
-rw-r----- 1 mysql mysql 5.3K Nov 23 04:04 score_csv_373.sdi
-rw-r----- 1 mysql mysql  36M Nov 23 04:04 score_innodb.ibd
-rw-r----- 1 mysql mysql 5.6K Nov 23 04:04 score_memory_371.sdi
-rw-r----- 1 mysql mysql  22M Nov 23 04:04 score_myisam.MYD
-rw-r----- 1 mysql mysql 2.0M Nov 23 04:04 score_myisam.MYI
-rw-r----- 1 mysql mysql 5.6K Nov 23 04:04 score_myisam_369.sdi

1,2,"WEB",1,"บันทึกคะแนนสอบกลางภาค ครั้งที่ 2"
2,3,"NET",2,"บันทึกคะแนนสอบกลางภาค ครั้งที่ 3"</pre>
</div>
                        <table class="grading-table" style="margin: 15px 0;">
                            <tr><th width="16%">Engine</th><th width="26%">ไฟล์บนดิสก์</th><th>สิ่งที่เรียนรู้จากผลการทดลอง</th></tr>
                            <tr><td><strong>InnoDB</strong></td><td><code class="inline-code">.ibd</code> ไฟล์เดียวทั้งข้อมูลและดัชนี</td><td>index_mb = 0 เพราะ PRIMARY KEY คือตัวข้อมูลเอง (<strong>Clustered Index</strong>: แถวถูกเก็บเรียงในใบของ B+Tree) TABLE_ROWS เป็นค่าประมาณ (198480) ต้องใช้ <code class="inline-code">COUNT(*)</code> ถ้าต้องการค่าจริง ไฟล์ 36 MB ใหญ่กว่าข้อมูลเพราะเผื่อพื้นที่ว่างในหน้าไว้รองรับการแก้ไข</td></tr>
                            <tr><td><strong>MyISAM</strong></td><td><code class="inline-code">.MYD</code> (ข้อมูล) + <code class="inline-code">.MYI</code> (ดัชนี)</td><td>แยกข้อมูลกับดัชนีคนละไฟล์ ข้อมูลเรียงตามลำดับที่เพิ่ม (Heap) จำนวนแถวแม่นยำเพราะนับเก็บไว้</td></tr>
                            <tr><td><strong>MEMORY</strong></td><td>ไม่มีไฟล์ข้อมูล (มีแค่ .sdi โครงสร้าง)</td><td>ใหญ่ที่สุด (87.7 MB) เพราะเก็บ VARCHAR(100) เต็มความยาวทุกแถว และอยู่ใน RAM ทั้งหมด จำกัดด้วย <code class="inline-code">max_heap_table_size</code></td></tr>
                            <tr><td><strong>ARCHIVE</strong></td><td><code class="inline-code">.ARZ</code> ไฟล์บีบอัด zlib</td><td>เล็กที่สุด (1.82 MB เล็กกว่า InnoDB ~15 เท่า) แต่ทำได้แค่ INSERT และ SELECT</td></tr>
                            <tr><td><strong>CSV</strong></td><td><code class="inline-code">.CSV</code> ไฟล์ข้อความธรรมดา</td><td>เปิดด้วย Excel ได้ทันที ไม่มีดัชนี ทุกคอลัมน์ต้อง NOT NULL ฐานข้อมูลไม่ได้นับขนาดให้ (0.00)</td></tr>
                        </table>
                        <p>ลองแก้ไขข้อมูลในตาราง ARCHIVE (ต่อจาก <code class="inline-code">docker compose exec mysql mysql -uroot -p lab</code>):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">mysql&gt;</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>DELETE FROM score_archive WHERE id = 1;
UPDATE score_archive SET score = 0 WHERE id = 1;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ERROR 1031 (HY000): Table storage engine for 'score_archive' doesn't have this option
ERROR 1031 (HY000): Table storage engine for 'score_archive' doesn't have this option</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mysql">MySQL</span> Lab B: Transaction, การล็อก และการรีสตาร์ตเซิร์ฟเวอร์</strong>
                        <p><strong>3.1 ทดสอบ ROLLBACK</strong> สร้างไฟล์ <code class="inline-code">labs/02-mysql-transaction.sql</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/02-mysql-transaction.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- ลบข้อมูล 1,000 แถวจากทั้ง 2 ตารางในธุรกรรมเดียวกัน แล้วสั่งยกเลิก (ROLLBACK)
START TRANSACTION;
DELETE FROM score_innodb WHERE id &lt;= 1000;
DELETE FROM score_myisam WHERE id &lt;= 1000;
ROLLBACK;
SHOW WARNINGS;

-- InnoDB ต้องกลับมาครบ 200,000 แถว ส่วน MyISAM ?
SELECT (SELECT COUNT(*) FROM score_innodb) AS innodb_rows,
       (SELECT COUNT(*) FROM score_myisam) AS myisam_rows;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">mysql&gt;</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>source /labs/02-mysql-transaction.sql</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>+---------+------+---------------------------------------------------------------+
| Level   | Code | Message                                                       |
+---------+------+---------------------------------------------------------------+
| Warning | 1196 | Some non-transactional changed tables couldn't be rolled back |
+---------+------+---------------------------------------------------------------+

+-------------+-------------+
| innodb_rows | myisam_rows |
+-------------+-------------+
|      200000 |      199000 |
+-------------+-------------+</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> InnoDB ยกเลิกการลบได้ครบ แต่ MyISAM ลบไปแล้วจริง 1,000 แถว MySQL เตือนด้วยรหัส 1196 ลองนึกถึงระบบโอนเงินที่หักเงินบัญชีหนึ่งแล้วเกิดข้อผิดพลาดก่อนเพิ่มเงินอีกบัญชี ถ้าใช้ MyISAM เงินจะหายไปจากระบบ (ขาดคุณสมบัติ A — Atomicity)</p>
                        <p><strong>3.2 ทดสอบการล็อก (ต้องเปิด Terminal 2 หน้าต่าง)</strong> เปิด Terminal ใน VS Code 2 แท็บ (คลิก <strong>+</strong> ที่แผง Terminal) แล้วเข้า MySQL ทั้งสองแท็บด้วย <code class="inline-code">docker compose exec mysql mysql -uroot -p lab</code></p>
                        <table class="grading-table" style="margin: 15px 0;">
                            <tr><th width="12%">ลำดับ</th><th>Terminal A (ผู้ใช้คนที่ 1)</th><th>Terminal B (ผู้ใช้คนที่ 2) — สั่งทันทีภายใน 10 วินาที</th></tr>
                            <tr><td>InnoDB</td><td><code class="inline-code">UPDATE score_innodb SET score = score WHERE id = 5000 AND SLEEP(10) = 0;</code></td><td><code class="inline-code">UPDATE score_innodb SET score = 99 WHERE id = 9000;</code></td></tr>
                            <tr><td>MyISAM</td><td><code class="inline-code">UPDATE score_myisam SET score = score WHERE id = 5000 AND SLEEP(10) = 0;</code></td><td><code class="inline-code">UPDATE score_myisam SET score = 99 WHERE id = 9000;</code></td></tr>
                        </table>
                        <p>คำสั่งใน Terminal A ใช้ <code class="inline-code">SLEEP(10)</code> จำลองการแก้ไขแถว id 5000 ที่ใช้เวลานาน 10 วินาที ส่วน Terminal B แก้ไข <strong>คนละแถว</strong> (id 9000) ผลที่ได้ใน Terminal B:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output ของ Terminal B</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- InnoDB
Query OK, 1 row affected (0.01 sec)

-- MyISAM
Query OK, 1 row affected (6.14 sec)</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> InnoDB ล็อกเฉพาะแถว id 5000 ผู้ใช้คนที่ 2 จึงทำงานได้ทันที (0.01 วินาที) แต่ MyISAM ล็อกทั้งตาราง ผู้ใช้คนที่ 2 ต้องรอจนผู้ใช้คนแรกเสร็จ (เวลาที่รอขึ้นกับว่าสั่งช้ากว่า Terminal A กี่วินาที) ถ้ามีผู้ใช้ 1,000 คนพร้อมกัน ระบบที่ใช้ MyISAM จะต่อคิวยาวมาก</p>
                        <p><strong>3.3 รีสตาร์ตเซิร์ฟเวอร์</strong> ออกจาก MySQL ทั้งสองแท็บ แล้วรีสตาร์ต Container และนับจำนวนแถวใหม่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose restart mysql
docker compose exec mysql mysql -uroot -p lab -e "SELECT 'InnoDB' AS engine, COUNT(*) AS rows_after_restart FROM score_innodb UNION ALL SELECT 'MyISAM', COUNT(*) FROM score_myisam UNION ALL SELECT 'MEMORY', COUNT(*) FROM score_memory UNION ALL SELECT 'ARCHIVE', COUNT(*) FROM score_archive UNION ALL SELECT 'CSV', COUNT(*) FROM score_csv;"</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>+---------+--------------------+
| engine  | rows_after_restart |
+---------+--------------------+
| InnoDB  |             200000 |
| MyISAM  |             199000 |
| MEMORY  |                  0 |
| ARCHIVE |             200000 |
| CSV     |             200000 |
+---------+--------------------+</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> ตาราง MEMORY ยังอยู่ (โครงสร้างเก็บในไฟล์ .sdi) แต่ข้อมูลหายหมดเมื่อเซิร์ฟเวอร์ปิด จึงเหมาะกับข้อมูลชั่วคราวที่สร้างใหม่ได้เท่านั้น (ถ้าลืมรอให้ MySQL พร้อมหลังรีสตาร์ตจะพบ <code class="inline-code">ERROR 2002</code> ให้รอสักครู่แล้วสั่งใหม่)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-maria">MariaDB</span> Lab C: InnoDB (B+Tree) vs MyRocks (LSM-Tree) vs Aria</strong>
                        <p>สร้างไฟล์ <code class="inline-code">labs/03-mariadb-engines.sql</code> (ใช้ SEQUENCE Engine ของ MariaDB สร้างข้อมูล ไม่ต้องใช้ Recursive CTE):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/03-mariadb-engines.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- ตารางโครงสร้างเดียวกัน 3 Engine
DROP TABLE IF EXISTS log_innodb, log_rocksdb, log_aria;
CREATE TABLE log_innodb (
  id         INT NOT NULL PRIMARY KEY,
  student_id INT NOT NULL,
  subject    VARCHAR(10) NOT NULL,
  score      INT NOT NULL,
  note       VARCHAR(100) NOT NULL
) ENGINE = InnoDB;
CREATE TABLE log_rocksdb LIKE log_innodb;
ALTER TABLE  log_rocksdb ENGINE = ROCKSDB;
CREATE TABLE log_aria    LIKE log_innodb;
ALTER TABLE  log_aria    ENGINE = Aria;

-- SEQUENCE Engine ของ MariaDB สร้างตัวเลข 1..200000 ให้ทันที (ไม่ต้องใช้ Recursive CTE)
INSERT INTO log_innodb
SELECT seq, seq % 500 + 1, ELT(seq % 4 + 1, 'DB', 'WEB', 'NET', 'AI'), seq % 101,
       CONCAT('บันทึกคะแนนสอบกลางภาค ครั้งที่ ', seq % 3 + 1)
FROM seq_1_to_200000;
INSERT INTO log_rocksdb SELECT * FROM log_innodb;
INSERT INTO log_aria    SELECT * FROM log_innodb;

-- สั่งให้ MyRocks เขียนข้อมูลจากหน่วยความจำ (MemTable) ลงไฟล์ SST ก่อนวัดขนาด
SET GLOBAL rocksdb_force_flush_memtable_now = 1;
ANALYZE TABLE log_innodb, log_rocksdb, log_aria;
SELECT TABLE_NAME, ENGINE, TABLE_ROWS,
       ROUND(DATA_LENGTH / 1024 / 1024, 2)  AS data_mb,
       ROUND(INDEX_LENGTH / 1024 / 1024, 2) AS index_mb
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = 'lab' AND TABLE_NAME LIKE 'log\_%'
ORDER BY data_mb DESC;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec mariadb mariadb -uroot -p lab</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">MariaDB [lab]&gt;</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT ENGINE, SUPPORT, TRANSACTIONS FROM information_schema.ENGINES ORDER BY ENGINE;
source /labs/03-mariadb-engines.sql</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ตัดมาเฉพาะส่วนสำคัญ)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>| Aria               | YES     | NO           |
| CSV                | YES     | NO           |
| InnoDB             | DEFAULT | YES          |
| MEMORY             | YES     | NO           |
| MRG_MyISAM         | YES     | NO           |
| MyISAM             | YES     | NO           |
| PERFORMANCE_SCHEMA | YES     | NO           |
| ROCKSDB            | YES     | YES          |   ← MyRocks จาก Dockerfile
| SEQUENCE           | YES     | YES          |

Query OK, 200000 rows affected (1.094 sec)   ← InnoDB
Query OK, 200000 rows affected (2.102 sec)   ← MyRocks
Query OK, 200000 rows affected (1.254 sec)   ← Aria

+-------------+---------+------------+---------+----------+
| TABLE_NAME  | ENGINE  | TABLE_ROWS | data_mb | index_mb |
+-------------+---------+------------+---------+----------+
| log_innodb  | InnoDB  |     198480 |   26.55 |     0.00 |
| log_aria    | Aria    |     200000 |   24.05 |     1.74 |
| log_rocksdb | ROCKSDB |     200000 |    5.01 |     0.00 |
+-------------+---------+------------+---------+----------+</pre>
</div>
                        <p>ออกจาก MariaDB แล้วดูไฟล์ของ MyRocks ซึ่งเก็บรวมในโฟลเดอร์ <code class="inline-code">#rocksdb</code> ไม่ได้อยู่ในโฟลเดอร์ของฐานข้อมูล:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec mariadb ls -lh /var/lib/mysql/lab
docker compose exec mariadb ls -lh /var/lib/mysql/#rocksdb</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (โฟลเดอร์ #rocksdb ตัดมาเฉพาะไฟล์ .sst และ .log)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-rw-rw---- 1 mysql mysql  25M Nov 23 04:04 log_aria.MAD
-rw-rw---- 1 mysql mysql 1.8M Nov 23 04:04 log_aria.MAI
-rw-rw---- 1 mysql mysql 1.5K Nov 23 04:04 log_aria.frm
-rw-rw---- 1 mysql mysql 1.5K Nov 23 04:04 log_innodb.frm
-rw-rw---- 1 mysql mysql  36M Nov 23 04:04 log_innodb.ibd
-rw-rw---- 1 mysql mysql 1.5K Nov 23 04:04 log_rocksdb.frm

-rw-r----- 1 mysql mysql 1.2K Nov 23 04:04 000013.sst
-rw-r----- 1 mysql mysql   19 Nov 23 04:04 000025.log
-rw-r----- 1 mysql mysql 1.2K Nov 23 04:04 000026.sst
-rw-r----- 1 mysql mysql  234 Nov 23 04:04 000038.log
-rw-r----- 1 mysql mysql 5.2M Nov 23 04:04 000039.sst
-rw-r----- 1 mysql mysql 1.6K Nov 23 04:04 000040.sst</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> MyRocks ใช้พื้นที่เพียง 5 MB (เล็กกว่า InnoDB ราว 5 เท่า) เพราะไฟล์ <code class="inline-code">.sst</code> (Sorted String Table) เขียนครั้งเดียวแล้วไม่แก้ไข จึงอัดแน่นและบีบอัดด้วย Snappy ได้เต็มที่ ส่วนไฟล์ <code class="inline-code">.log</code> คือ WAL ของ RocksDB แต่การเพิ่มข้อมูลช้ากว่าเล็กน้อยในการทดลองนี้ เพราะต้องเรียงลำดับและบีบอัด จุดแข็งด้านการเขียนของ LSM-Tree จะเห็นชัดเมื่อเขียนต่อเนื่องปริมาณมหาศาล ส่วน Aria มีโครงสร้างไฟล์แบบเดียวกับ MyISAM (.MAD/.MAI) แต่ทนต่อการล่มได้ดีกว่า</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-pg">PostgreSQL</span> Lab D: ตารางปกติ (มี WAL) เทียบกับ UNLOGGED</strong>
                        <p>สร้างไฟล์ <code class="inline-code">labs/04-postgres-wal.sql</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/04-postgres-wal.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- PostgreSQL: ตารางปกติ (เขียน WAL) เทียบกับ UNLOGGED (ไม่เขียน WAL)
\timing on
DROP TABLE IF EXISTS score_logged, score_unlogged;

CREATE TABLE score_logged (
  id         int PRIMARY KEY,
  student_id int NOT NULL,
  subject    text NOT NULL,
  score      int NOT NULL,
  note       text NOT NULL
);
CREATE UNLOGGED TABLE score_unlogged (LIKE score_logged INCLUDING ALL);

-- จำตำแหน่ง WAL ก่อนเขียน แล้วคำนวณว่าเขียน WAL ไปกี่ไบต์
SELECT pg_current_wal_lsn() AS lsn0 \gset
INSERT INTO score_logged
SELECT g, g % 500 + 1, (ARRAY['DB','WEB','NET','AI'])[g % 4 + 1], g % 101,
       'บันทึกคะแนนสอบกลางภาค ครั้งที่ ' || (g % 3 + 1)
FROM generate_series(1, 200000) AS g;
SELECT pg_size_pretty(pg_wal_lsn_diff(pg_current_wal_lsn(), :'lsn0')) AS wal_logged;

SELECT pg_current_wal_lsn() AS lsn1 \gset
INSERT INTO score_unlogged SELECT * FROM score_logged;
SELECT pg_size_pretty(pg_wal_lsn_diff(pg_current_wal_lsn(), :'lsn1')) AS wal_unlogged;

-- relpersistence: p = ถาวร (permanent), u = unlogged
SELECT relname, relpersistence,
       pg_size_pretty(pg_relation_size(oid))       AS table_size,
       pg_size_pretty(pg_indexes_size(oid))        AS index_size,
       pg_relation_filepath(oid)                   AS file_path
FROM pg_class WHERE relname IN ('score_logged', 'score_unlogged');</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec postgres psql -U postgres -d lab -f /labs/04-postgres-wal.sql</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ตัดมาเฉพาะส่วนสำคัญ)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>INSERT 0 200000
Time: 520.966 ms
 wal_logged
------------
 45 MB

INSERT 0 200000
Time: 273.245 ms
 wal_unlogged
--------------
 0 bytes

    relname     | relpersistence | table_size | index_size |    file_path
----------------+----------------+------------+------------+------------------
 score_logged   | p              | 27 MB      | 4408 kB    | base/16384/24593
 score_unlogged | u              | 27 MB      | 4416 kB    | base/16384/24605</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> ข้อมูล 27 MB แต่ตารางปกติเขียน WAL เพิ่มอีก 45 MB (บันทึกทั้งข้อมูลและดัชนี) ส่วน UNLOGGED ไม่เขียน WAL เลยจึงเร็วกว่า PostgreSQL เก็บแต่ละตารางเป็นไฟล์ตัวเลขใน <code class="inline-code">base/</code> ไม่ใช่ชื่อตาราง (เวลาในเครื่องของผู้เรียนอาจต่างมาก เช่น ครั้งแรกอาจใช้หลายวินาที แต่ขนาด WAL จะใกล้เคียงเสมอ จึงเป็นตัวชี้วัดที่น่าเชื่อถือกว่า)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-pg">PostgreSQL</span> จำลองไฟดับกะทันหัน แล้วดูการกู้คืนด้วย WAL</strong>
                        <p><code class="inline-code">docker compose kill</code> หยุด Container ทันทีโดยไม่ให้ฐานข้อมูลปิดตัวอย่างถูกต้อง (เหมือนถอดปลั๊ก) ต่างจาก <code class="inline-code">stop</code> ที่ปิดอย่างนุ่มนวล:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose kill postgres
docker compose start postgres
docker compose logs postgres --tail 6</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ตัดมาเฉพาะส่วนสำคัญ)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>LOG:  database system was not properly shut down; automatic recovery in progress
LOG:  redo starts at 0/36BDCA8
LOG:  redo done at 0/AA8BB70 system usage: CPU: user: 0.65 s, system: 0.10 s, elapsed: 0.76 s
LOG:  database system is ready to accept connections</pre>
</div>
                        <p>เมื่อขึ้นข้อความ <code class="inline-code">ready to accept connections</code> แล้ว นับจำนวนแถว (ถ้าขึ้น <code class="inline-code">the database system is starting up</code> ให้รอสักครู่แล้วสั่งใหม่):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec postgres psql -U postgres -d lab -c "SELECT (SELECT count(*) FROM score_logged) AS logged_rows, (SELECT count(*) FROM score_unlogged) AS unlogged_rows;"</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre> logged_rows | unlogged_rows
-------------+---------------
      200000 |             0</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> PostgreSQL รู้ว่าปิดไม่ถูกต้อง จึงอ่าน WAL มาทำซ้ำ (redo) จากตำแหน่ง 0/36BDCA8 ถึง 0/AA8BB70 ใช้เวลาไม่ถึง 1 วินาที ตารางปกติจึงกลับมาครบ ส่วนตาราง UNLOGGED ถูกล้างเป็นตารางว่าง เพราะไม่มี WAL ให้ใช้กู้คืน นี่คือราคาของความเร็ว</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-pg">PostgreSQL</span> Lab E: MVCC — UPDATE สร้างแถวใหม่ และ VACUUM เก็บกวาด</strong>
                        <p>สร้างไฟล์ <code class="inline-code">labs/05-postgres-mvcc.sql</code> (ส่วนขยาย <code class="inline-code">pgstattuple</code> มากับ PostgreSQL ใช้นับแถวจากไฟล์จริง):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/05-postgres-mvcc.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE EXTENSION IF NOT EXISTS pgstattuple;

-- ดูตำแหน่งจริงของแถว (ctid = (หน้าที่, ลำดับในหน้า)) และหมายเลขธุรกรรมที่สร้างแถว (xmin)
SELECT ctid, xmin, id, score FROM score_logged WHERE id = 1;
UPDATE score_logged SET score = score + 1 WHERE id = 1;
SELECT ctid, xmin, id, score FROM score_logged WHERE id = 1;

-- แก้ไขทุกแถว 1 ครั้ง แล้วนับแถวที่ยังใช้ (live) และแถวเก่าที่ตายแล้ว (dead)
UPDATE score_logged SET score = score + 1;
SELECT tuple_count AS live, dead_tuple_count AS dead,
       pg_size_pretty(table_len) AS table_size, free_percent
FROM pgstattuple('score_logged');

VACUUM score_logged;
SELECT tuple_count AS live, dead_tuple_count AS dead,
       pg_size_pretty(table_len) AS table_size, free_percent
FROM pgstattuple('score_logged');

VACUUM FULL score_logged;
SELECT tuple_count AS live, dead_tuple_count AS dead,
       pg_size_pretty(table_len) AS table_size, free_percent
FROM pgstattuple('score_logged');</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec postgres psql -U postgres -d lab -f /labs/05-postgres-mvcc.sql</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre> ctid  | xmin | id | score
-------+------+----+-------
 (0,1) |  777 |  1 |     1

UPDATE 1
   ctid    | xmin | id | score
-----------+------+----+-------
 (3448,17) |  779 |  1 |     2

UPDATE 200000
  live  |  dead  | table_size | free_percent
--------+--------+------------+--------------
 200000 | 200000 | 54 MB      |         0.59

VACUUM
  live  | dead | table_size | free_percent
--------+------+------------+--------------
 200000 |    0 | 54 MB      |        50.12

VACUUM
  live  | dead | table_size | free_percent
--------+------+------------+--------------
 200000 |    0 | 27 MB      |         0.61</pre>
</div>
                        <table class="grading-table" style="margin: 15px 0;">
                            <tr><th width="28%">ผลที่เห็น</th><th>คำอธิบาย</th></tr>
                            <tr><td>ctid เปลี่ยนจาก (0,1) เป็น (3448,17)</td><td>UPDATE ไม่ได้แก้ข้อมูลที่เดิม แต่สร้าง <strong>แถวเวอร์ชันใหม่</strong> ในหน้าที่ 3448 และ xmin เปลี่ยนเป็นหมายเลขธุรกรรมใหม่ แถวเดิมยังอยู่ให้ผู้ที่กำลังอ่านอยู่เห็นข้อมูลเดิม (MVCC)</td></tr>
                            <tr><td>dead 200,000 และขนาด 54 MB</td><td>UPDATE ทุกแถวทำให้มีแถวเก่าที่ตายแล้ว (Dead Tuple) 200,000 แถว ตารางโตขึ้นเท่าตัว</td></tr>
                            <tr><td>VACUUM: dead = 0 แต่ยัง 54 MB</td><td>VACUUM ทำเครื่องหมายว่าพื้นที่ของแถวตายนำกลับมาใช้ได้ (free 50%) แต่ไม่คืนพื้นที่ให้ระบบปฏิบัติการ ปกติ <strong>autovacuum</strong> ทำงานนี้ให้อัตโนมัติ</td></tr>
                            <tr><td>VACUUM FULL: 27 MB</td><td>เขียนตารางใหม่ทั้งหมดจนเล็กลง แต่ล็อกตารางระหว่างทำ ใช้เมื่อจำเป็นเท่านั้น</td></tr>
                        </table>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mongo">MongoDB</span> Lab F: WiredTiger กับการบีบอัดข้อมูล 3 แบบ</strong>
                        <p>สร้างไฟล์ <code class="inline-code">labs/06-mongo-compression.js</code> (เอกสาร 200,000 ชิ้น ข้อมูลเหมือนตารางใน MySQL):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/06-mongo-compression.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// MongoDB Storage Engine Lab: WiredTiger กับการบีบอัดข้อมูล 3 แบบ
db = db.getSiblingDB("lab");
print("MongoDB", db.version(), "| Storage Engine:", db.serverStatus().storageEngine.name);

const settings = {
  scores_none:   "block_compressor=none",   // ไม่บีบอัด
  scores_snappy: "block_compressor=snappy", // ค่าเริ่มต้นของ MongoDB
  scores_zstd:   "block_compressor=zstd",   // บีบอัดได้มากกว่า ใช้ CPU มากกว่าเล็กน้อย
};

// สร้างเอกสาร 200,000 ชิ้น รูปแบบเดียวกับตารางใน MySQL
const docs = [];
for (let i = 1; i &lt;= 200000; i++) {
  docs.push({
    _id: i,
    student_id: (i % 500) + 1,
    subject: ["DB", "WEB", "NET", "AI"][i % 4],
    score: i % 101,
    note: "บันทึกคะแนนสอบกลางภาค ครั้งที่ " + ((i % 3) + 1),
  });
}

for (const [name, config] of Object.entries(settings)) {
  db.getCollection(name).drop();
  db.createCollection(name, { storageEngine: { wiredTiger: { configString: config } } });
  const start = Date.now();
  db.getCollection(name).insertMany(docs, { ordered: false });
  print(name, "insert", Date.now() - start, "ms");
}

db.adminCommand({ fsync: 1 }); // สั่งเขียนข้อมูลจากหน่วยความจำลงดิสก์ให้ครบก่อนวัดขนาด

const mb = (bytes) =&gt; (bytes / 1024 / 1024).toFixed(2) + " MB";
for (const name of Object.keys(settings)) {
  const s = db.getCollection(name).aggregate([{ $collStats: { storageStats: {} } }]).next().storageStats;
  print(name.padEnd(14), "count:", s.count, "| ข้อมูลจริง (size):", mb(s.size),
        "| บนดิสก์ (storageSize):", mb(s.storageSize), "| index:", mb(s.totalIndexSize));
}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec mongo mongosh --quiet --file /labs/06-mongo-compression.js</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>MongoDB 8.0.38 | Storage Engine: wiredTiger
scores_none insert 2340 ms
scores_snappy insert 1485 ms
scores_zstd insert 1520 ms
scores_none    count: 200000 | ข้อมูลจริง (size): 30.23 MB | บนดิสก์ (storageSize): 31.89 MB | index: 2.10 MB
scores_snappy  count: 200000 | ข้อมูลจริง (size): 30.23 MB | บนดิสก์ (storageSize): 5.50 MB | index: 2.10 MB
scores_zstd    count: 200000 | ข้อมูลจริง (size): 30.23 MB | บนดิสก์ (storageSize): 2.22 MB | index: 2.10 MB</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> ข้อมูลจริง (size) เท่ากันทุกคอลเลกชัน แต่ขนาดบนดิสก์ต่างกันมาก Snappy ซึ่งเป็นค่าเริ่มต้นลดเหลือ 5.5 MB และ zstd ลดเหลือ 2.22 MB (เล็กกว่าไม่บีบอัด 14 เท่า) โดยเวลาเพิ่มข้อมูลแทบไม่ต่างกัน การบีบอัดยังช่วยให้อ่านดิสก์น้อยลงด้วย จึงเป็นเหตุผลที่ WiredTiger มาแทน MMAPv1 ที่ไม่บีบอัด</p>
                        <p style="font-size:0.9rem; color:#64748b;">💡 ใช้ <code class="inline-code">--file</code> แทนการส่งไฟล์ผ่าน <code class="inline-code">&lt;</code> เพราะ mongosh โหมดโต้ตอบจะแสดงผลไม่ครบ และ PowerShell ไม่รองรับ <code class="inline-code">&lt;</code></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 9</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-redis">Redis</span> Lab G: In-Memory กับ Persistence แบบ RDB vs AOF</strong>
                        <p>สร้างไฟล์ <code class="inline-code">labs/07-redis-load.lua</code> สคริปต์ที่รันภายใน Redis เพื่อสร้างคีย์ 100,000 คีย์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/07-redis-load.lua</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- สร้างคีย์ score:1 ถึง score:100000 ภายใน Redis (รันฝั่งเซิร์ฟเวอร์ จึงเร็วมาก)
for i = 1, 100000 do
  redis.call('SET', 'score:' .. i, i % 101)
end
return 'OK: 100000 keys'</pre>
</div>
                        <p><strong>9.1</strong> ใส่ข้อมูลเหมือนกันใน Redis ทั้ง 2 ตัว แล้วดูการตั้งค่า:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec redis redis-cli --eval /labs/07-redis-load.lua
docker compose exec redis-aof redis-cli --eval /labs/07-redis-load.lua
docker compose exec redis redis-cli INFO memory | Select-String used_memory_human
docker compose exec redis redis-cli CONFIG GET save
docker compose exec redis-aof redis-cli CONFIG GET appendonly</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>OK: 100000 keys
OK: 100000 keys
used_memory_human:5.98M
save
3600 1 300 100 60 10000
appendonly
yes</pre>
</div>
                        <p><code class="inline-code">save 3600 1 300 100 60 10000</code> คือกฎ Snapshot (RDB) เริ่มต้น เช่น "ถ้ามีการเปลี่ยนแปลงอย่างน้อย 10,000 ครั้งภายใน 60 วินาที ให้บันทึก Snapshot" ข้อมูลที่เขียนหลัง Snapshot ครั้งล่าสุดจึงยังไม่ถูกบันทึก</p>
                        <p><strong>9.2</strong> สั่งบันทึก Snapshot (แทนการรอตามกฎ) เพิ่มข้อมูลใหม่ 1 คีย์ แล้วจำลองไฟดับทั้ง 2 ตัว:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec redis redis-cli SAVE
docker compose exec redis redis-cli SET exam:status "ส่งคะแนนแล้ว"
docker compose exec redis-aof redis-cli SET exam:status "ส่งคะแนนแล้ว"
docker compose kill redis redis-aof
docker compose start redis redis-aof</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec redis redis-cli DBSIZE
docker compose exec redis redis-cli --raw GET exam:status
docker compose exec redis-aof redis-cli DBSIZE
docker compose exec redis-aof redis-cli --raw GET exam:status</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>100000

100001
ส่งคะแนนแล้ว</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec redis ls -l /data
docker compose exec redis-aof ls -l /data/appendonlydir</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-rw------- 1 redis redis 1488993 Nov 23 04:05 dump.rdb

-rw------- 1 redis redis      89 Nov 23 04:04 appendonly.aof.1.base.rdb
-rw------- 1 redis redis 3879029 Nov 23 04:05 appendonly.aof.1.incr.aof
-rw------- 1 redis redis     102 Nov 23 04:04 appendonly.aof.manifest</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> Redis แบบ RDB กู้ข้อมูลได้เท่าที่อยู่ใน Snapshot ล่าสุด (100,000 คีย์) คีย์ <code class="inline-code">exam:status</code> ที่เขียนหลัง Snapshot <strong>หายไป</strong> ส่วน Redis แบบ AOF บันทึกทุกคำสั่งเขียนต่อท้ายไฟล์ จึงกลับมาครบ 100,001 คีย์ แลกกับไฟล์ที่ใหญ่กว่า (3.9 MB เทียบกับ 1.5 MB) ระบบจริงนิยมเปิดทั้ง RDB (สำรองข้อมูล) และ AOF (กันข้อมูลหาย) พร้อมกัน</p>
                        <p style="font-size:0.9rem; color:#64748b;">💡 ใช้ <code class="inline-code">--raw</code> เพื่อให้ redis-cli แสดงภาษาไทย มิฉะนั้นจะแสดงเป็นรหัสไบต์ เช่น <code class="inline-code">\xe0\xb8\xaa...</code> ถ้าไม่ได้สั่ง SAVE แล้วจำลองไฟดับเร็วเกินไป Redis แบบ RDB อาจเหลือ 0 คีย์ เพราะยังไม่ถึงเวลาบันทึก Snapshot ครั้งแรก</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 10</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mssql">SQL Server</span> <span class="lab-tag t-ch">ClickHouse</span> Lab H (เสริม): Rowstore vs Columnstore แล้วสรุปผลการทดลอง</strong>
                        <p><strong>10.1 SQL Server 2025</strong> สร้างไฟล์ <code class="inline-code">labs/08-mssql-columnstore.sql</code> (ใช้ข้อมูล 1,000,000 แถว เพราะ Columnstore แบ่งข้อมูลเป็นกลุ่มละประมาณ 1 ล้านแถว):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/08-mssql-columnstore.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- SQL Server: Rowstore (เก็บทีละแถว) เทียบกับ Columnstore (เก็บทีละคอลัมน์)
IF DB_ID('lab') IS NULL CREATE DATABASE lab;
GO
USE lab;
SET NOCOUNT ON;
DROP TABLE IF EXISTS score_rowstore, score_columnstore;

-- 1) Rowstore: ตารางปกติที่มี Clustered Index (B+Tree) บน id
CREATE TABLE score_rowstore (
  id         INT NOT NULL PRIMARY KEY CLUSTERED,
  student_id INT NOT NULL,
  subject    VARCHAR(10) NOT NULL,
  score      INT NOT NULL,
  note       NVARCHAR(100) NOT NULL   -- NVARCHAR + N'...' สำหรับภาษาไทย
);
INSERT INTO score_rowstore (id, student_id, subject, score, note)
SELECT value, value % 500 + 1,
       CHOOSE(value % 4 + 1, 'DB', 'WEB', 'NET', 'AI'), value % 101,
       CONCAT(N'บันทึกคะแนนสอบกลางภาค ครั้งที่ ', value % 3 + 1)
FROM GENERATE_SERIES(1, 1000000);

-- 2) Columnstore: ข้อมูลชุดเดียวกัน แต่เก็บด้วย Clustered Columnstore Index
SELECT * INTO score_columnstore FROM score_rowstore WHERE 1 = 0;
CREATE CLUSTERED COLUMNSTORE INDEX cci_score ON score_columnstore;
INSERT INTO score_columnstore WITH (TABLOCK) SELECT * FROM score_rowstore;
GO

-- 3) เปรียบเทียบพื้นที่จัดเก็บ
EXEC sp_spaceused 'score_rowstore';
EXEC sp_spaceused 'score_columnstore';
GO

-- 4) เปรียบเทียบการอ่านข้อมูลเมื่อสรุปผลแบบงานรายงาน (Analytics)
SET STATISTICS IO ON;
SELECT subject, COUNT(*) AS students, AVG(score * 1.0) AS avg_score FROM score_rowstore    GROUP BY subject ORDER BY subject;
SELECT subject, COUNT(*) AS students, AVG(score * 1.0) AS avg_score FROM score_columnstore GROUP BY subject ORDER BY subject;
SET STATISTICS IO OFF;
GO</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose --profile mssql up -d mssql
docker compose exec mssql /opt/mssql-tools18/bin/sqlcmd -C -S localhost -U sa -P "Lab#12345" -i /labs/08-mssql-columnstore.sql -W</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ตัดมาเฉพาะส่วนสำคัญ)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>name               rows      reserved   data       index_size  unused
score_rowstore     1000000   93576 KB   93024 KB   352 KB      200 KB
score_columnstore  1000000   4872 KB    4104 KB    0 KB        768 KB

subject students avg_score
AI      250000   50.000100
DB      250000   50.000200
NET     250000   50.000000
WEB     250000   49.999900
Table 'score_rowstore'. Scan count 9, logical reads 11838, ...
Table 'score_columnstore'. Scan count 1, logical reads 0, ... lob logical reads 352, ...
Table 'score_columnstore'. Segment reads 8, segment skipped 0.</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> ข้อมูลเดียวกัน Columnstore ใช้พื้นที่ 4.9 MB เทียบกับ Rowstore 93.6 MB (เล็กกว่า 19 เท่า) และคำสั่งสรุปคะแนนเฉลี่ยรายวิชาอ่านข้อมูลเพียง 352 หน้า เทียบกับ 11,838 หน้า (น้อยกว่า 33 เท่า) เพราะอ่านเฉพาะคอลัมน์ subject และ score ที่บีบอัดไว้ ไม่ต้องอ่าน note ซึ่งเป็นคอลัมน์ที่ใหญ่ที่สุด (ถ้าเพิ่งเริ่ม Container แล้วขึ้น <code class="inline-code">Login timeout expired</code> ให้รอ 30 วินาทีแล้วสั่งใหม่)</p>
                        <p><strong>10.2 ClickHouse</strong> ฐานข้อมูล Columnar โดยกำเนิด สร้างไฟล์ <code class="inline-code">labs/09-clickhouse-columnar.sql</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/09-clickhouse-columnar.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- ClickHouse: ฐานข้อมูลแบบ Columnar โดยกำเนิด (MergeTree Engine)
DROP TABLE IF EXISTS score_log;
CREATE TABLE score_log
(
    id         UInt32,
    student_id UInt32,
    subject    LowCardinality(String),
    score      UInt8,
    note       String
)
ENGINE = MergeTree
ORDER BY (subject, student_id);

INSERT INTO score_log
SELECT number + 1, (number + 1) % 500 + 1,
       ['DB', 'WEB', 'NET', 'AI'][(number + 1) % 4 + 1], (number + 1) % 101,
       concat('บันทึกคะแนนสอบกลางภาค ครั้งที่ ', toString((number + 1) % 3 + 1))
FROM numbers(1000000);

OPTIMIZE TABLE score_log FINAL;

-- ขนาดของแต่ละคอลัมน์ ก่อนและหลังบีบอัด (ข้อมูลแต่ละคอลัมน์เก็บแยกไฟล์กัน)
SELECT name, type,
       formatReadableSize(data_uncompressed_bytes) AS uncompressed,
       formatReadableSize(data_compressed_bytes)   AS compressed,
       round(data_uncompressed_bytes / data_compressed_bytes, 1) AS ratio
FROM system.columns
WHERE database = currentDatabase() AND table = 'score_log';

SELECT subject, count() AS students, round(avg(score), 4) AS avg_score
FROM score_log GROUP BY subject ORDER BY subject;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose --profile clickhouse up -d clickhouse
docker compose exec clickhouse clickhouse-client --password lab1234 --queries-file /labs/09-clickhouse-columnar.sql --format PrettyCompactMonoBlock</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>   ┌─name───────┬─type───────────────────┬─uncompressed─┬─compressed─┬─ratio─┐
1. │ id         │ UInt32                 │ 3.81 MiB     │ 3.83 MiB   │     1 │
2. │ student_id │ UInt32                 │ 3.81 MiB     │ 19.89 KiB  │ 196.4 │
3. │ subject    │ LowCardinality(String) │ 978.51 KiB   │ 4.72 KiB   │ 207.3 │
4. │ score      │ UInt8                  │ 976.56 KiB   │ 38.35 KiB  │  25.5 │
5. │ note       │ String                 │ 86.78 MiB    │ 452.91 KiB │ 196.2 │
   └────────────┴────────────────────────┴──────────────┴────────────┴───────┘
   ┌─subject─┬─students─┬─avg_score─┐
1. │ AI      │   250000 │   50.0001 │
2. │ DB      │   250000 │   50.0002 │
3. │ NET     │   250000 │        50 │
4. │ WEB     │   250000 │   49.9999 │
   └─────────┴──────────┴───────────┘</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> ClickHouse เก็บแต่ละคอลัมน์แยกไฟล์และบีบอัดแยกกัน คอลัมน์ที่มีค่าซ้ำมาก (subject, note) บีบอัดได้กว่า 200 เท่า ข้อมูล 1 ล้านแถว ~96 MB เหลือราว 4.3 MB แต่คอลัมน์ id ที่ไม่ซ้ำกันเลยบีบอัดไม่ได้ (ratio = 1) <code class="inline-code">ORDER BY (subject, student_id)</code> ทำให้ค่าที่เหมือนกันอยู่ติดกัน จึงบีบอัดได้ดี</p>
                        <p><strong>10.3 สรุปผลการทดลองทั้งหมด</strong> นำขนาดข้อมูลจากขั้นตอนที่ 2, 4, 5 และ 8 มาเปรียบเทียบดังรูปที่ 2.4</p>
                        <div class="image-container">
                            <div>
                                <figure class="custom-image-box" style="max-width: 860px;">
                                    <img src="img/unit2-results.svg" alt="กราฟแท่งเปรียบเทียบขนาดข้อมูล 200,000 แถวใน Storage Engine ต่าง ๆ ตั้งแต่ MySQL MEMORY 87.70 MB ถึง MySQL ARCHIVE 1.82 MB" class="responsive-img">
                                    <figcaption class="image-caption">
                                        <strong>รูปที่ 2.4:</strong> ขนาดของข้อมูลชุดเดียวกันใน Storage Engine ต่าง ๆ จากห้องปฏิบัติการ
                                        <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้ จากผลการทดลองจริง</span>
                                    </figcaption>
                                </figure>
                            </div>
                        </div>
                        <div class="table-scroll">
                        <table class="grading-table" style="margin: 15px 0;">
                            <tr><th width="18%">Storage Engine</th><th>Transaction</th><th>ล็อก</th><th>รอดเมื่อเซิร์ฟเวอร์ล่ม</th><th>ขนาด (200,000 แถว)</th><th width="22%">ข้อสรุปจากการทดลอง</th></tr>
                            <tr><td>MySQL InnoDB</td><td>✔ ROLLBACK ได้</td><td>Row</td><td>✔</td><td>26.55 MB</td><td>ค่าเริ่มต้นที่สมดุลที่สุด</td></tr>
                            <tr><td>MySQL MyISAM</td><td>✖ (Warning 1196)</td><td>Table (รอ 6 วินาที)</td><td>✔ (เสี่ยงไฟล์เสีย)</td><td>21.35 MB</td><td>เทคโนโลยีเก่า ไม่ควรใช้ระบบใหม่</td></tr>
                            <tr><td>MySQL MEMORY</td><td>✖</td><td>Table</td><td>✖ เหลือ 0 แถว</td><td>87.70 MB (RAM)</td><td>ข้อมูลชั่วคราวเท่านั้น</td></tr>
                            <tr><td>MySQL ARCHIVE</td><td>✖</td><td>-</td><td>✔</td><td>1.82 MB</td><td>เก็บ Log ที่ไม่แก้ไข</td></tr>
                            <tr><td>MariaDB MyRocks</td><td>✔</td><td>Row</td><td>✔ (WAL)</td><td>5.01 MB</td><td>ประหยัดพื้นที่ เขียนมาก</td></tr>
                            <tr><td>PostgreSQL heap</td><td>✔</td><td>Row + MVCC</td><td>✔ Redo จาก WAL</td><td>27 MB</td><td>ต้องมี VACUUM</td></tr>
                            <tr><td>PostgreSQL UNLOGGED</td><td>✔</td><td>Row + MVCC</td><td>✖ ถูกล้างเป็นว่าง</td><td>27 MB (WAL 0)</td><td>เร็ว แต่ข้อมูลชั่วคราว</td></tr>
                            <tr><td>MongoDB WiredTiger</td><td>✔</td><td>Document</td><td>✔ Journal</td><td>5.50 MB (zstd 2.22)</td><td>บีบอัดดีมาก</td></tr>
                            <tr><td>Redis (RDB / AOF)</td><td>MULTI/EXEC</td><td>คำสั่งทีละคำสั่ง</td><td>RDB เสียข้อมูลหลัง Snapshot / AOF ครบ</td><td>~6 MB ใน RAM</td><td>เร็วที่สุด เหมาะเป็น Cache</td></tr>
                        </table>
                        </div>
                        <p><strong>10.4 ปิดห้องปฏิบัติการ</strong> เมื่อทำเสร็จ (ใส่ <code class="inline-code">--profile "*"</code> เพื่อรวมบริการเสริมด้วย):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose --profile "*" down        # หยุดและลบ Container แต่ข้อมูลใน Volume ยังอยู่
docker compose --profile "*" down -v     # ลบข้อมูลทั้งหมด เพื่อเริ่มทดลองใหม่ตั้งแต่ต้น</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ข้อผิดพลาดที่พบบ่อยในหน่วยนี้และวิธีแก้</span>
                            <ul style="margin: 10px 0 0 20px; overflow-wrap: anywhere;">
                                <li><strong><code>ERROR 2002 (HY000): Can't connect to local MySQL server through socket</code></strong> — MySQL ยังเตรียมไฟล์ครั้งแรกไม่เสร็จ (อาจนาน 1–2 นาที) ดูความคืบหน้าด้วย <code>docker compose logs -f mysql</code> รอจนขึ้น <code>ready for connections</code></li>
                                <li><strong>Container mysql หรือ mariadb หยุดทำงานพร้อม <code>Access denied for user 'root'@'localhost'</code> ใน Log</strong> — ใส่ <code>password=</code> ในไฟล์ตั้งค่า <code>[client]</code> ทำให้สคริปต์ติดตั้งครั้งแรกล้มเหลว ให้ลบบรรทัดนั้นแล้วสั่ง <code>docker compose down -v</code> และ <code>up -d</code> ใหม่</li>
                                <li><strong>ภาษาไทยเป็นอักขระเพี้ยน เช่น <code>à¸šà¸±à¸™</code></strong> — โปรแกรม mysql ไม่ได้ใช้ utf8mb4 ตรวจส่วน <code>configs:</code> ใน docker-compose.yml แล้วลบตารางและรันสคริปต์ใหม่ (ข้อมูลที่บันทึกเพี้ยนแล้วแก้กลับไม่ได้)</li>
                                <li><strong><code>ERROR 1114 (HY000): The table 'score_memory' is full</code></strong> — ตาราง MEMORY เกินค่า <code>max_heap_table_size</code> ต้องตั้งค่าให้ใหญ่พอ <em>ก่อน</em> สร้างตาราง</li>
                                <li><strong><code>The input device is not a TTY</code> หรือสคริปต์ไม่ทำงานเมื่อใช้ <code>&lt;</code></strong> — PowerShell ไม่รองรับการส่งไฟล์ด้วย <code>&lt;</code> ให้รันไฟล์จาก <code>/labs</code> ภายใน Container ตามบทเรียน</li>
                                <li><strong>ภาษาไทยแสดงผลเพี้ยนเฉพาะในหน้าต่าง PowerShell (แต่ข้อมูลถูกต้อง)</strong> — สั่ง <code>[Console]::OutputEncoding = [Text.Encoding]::UTF8</code> ก่อน แล้วรันคำสั่งเดิมอีกครั้ง</li>
                                <li><strong><code>no such service: mssql</code></strong> — บริการเสริมต้องสั่งพร้อม <code>--profile mssql</code> (หรือ <code>--profile clickhouse</code>)</li>
                                <li><strong>SQL Server หยุดทำงานเองไม่นานหลังเริ่ม</strong> — RAM ไม่พอ (ต้องการอย่างน้อย 2 GB) ให้ปิดบริการอื่นก่อนด้วย <code>docker compose stop mysql mariadb mongo</code></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล (Assignment)</h3>
                <p><strong>ใบงานที่ 2: ทดลองและเปรียบเทียบ Storage Engine เพื่อเลือกใช้ให้เหมาะกับงาน</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong></p>
                <ul style="margin-left: 20px;">
                    <li>ทำห้องปฏิบัติการขั้นตอนที่ 1–9 ด้วยเครื่องของตนเอง บันทึกภาพหน้าจอผลลัพธ์ของทุกขั้นตอน และสร้างตารางเปรียบเทียบแบบขั้นตอนที่ 10.3 ด้วย <strong>ตัวเลขที่วัดได้จากเครื่องของตนเอง</strong></li>
                    <li>ทดลองเปลี่ยนตัวแปร 1 อย่างแล้วเปรียบเทียบผล เช่น เพิ่มข้อมูลเป็น 1,000,000 แถว, เปลี่ยนการบีบอัด MongoDB เป็น zlib หรือเปลี่ยนข้อความใน note ให้ไม่ซ้ำกัน (ใช้ <code class="inline-code">UUID()</code> หรือ <code class="inline-code">md5(random()::text)</code>) แล้วอธิบายว่าทำไมผลเปลี่ยน</li>
                    <li>เลือก Storage Engine/ฐานข้อมูลให้ระบบต่อไปนี้พร้อมเหตุผลอ้างอิงผลการทดลอง: (1) ระบบลงทะเบียนเรียน (2) ระบบเก็บ Log การเข้าใช้งานเว็บที่ต้องเก็บ 5 ปี (3) ระบบนับจำนวนผู้ชมแบบ Real-time (4) แดชบอร์ดสรุปผลการเรียนทั้งวิทยาลัย (5) แอปมือถือแชตของชมรม</li>
                    <li>(เสริม) ทำขั้นตอนที่ 10 กับ SQL Server หรือ ClickHouse และอธิบายว่าทำไม Columnar จึงเหมาะกับงานวิเคราะห์</li>
                    <li>ส่งรายงานเป็นไฟล์ PDF พร้อมโฟลเดอร์ <code class="inline-code">storage-lab</code> ที่ใช้ทดลอง</li>
                </ul>

                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• ติดตั้งห้องปฏิบัติการด้วย Docker Compose และทำการทดลองขั้นตอนที่ 1–9 ได้ครบพร้อมหลักฐาน (1 คะแนน)</li>
                    <li>• ตารางเปรียบเทียบใช้ตัวเลขจริงจากเครื่องตนเองและอธิบายผลได้ถูกต้อง (1 คะแนน)</li>
                    <li>• การทดลองเปลี่ยนตัวแปรและการอธิบายเหตุผลของผลที่เปลี่ยนไป (1 คะแนน)</li>
                    <li>• เลือก Storage Engine ให้ 5 ระบบได้เหมาะสม โดยอ้างอิงผลการทดลองและหลักการ (1 คะแนน)</li>
                    <li>• ความครบถ้วนของรายงาน ความเป็นระเบียบ และความตรงต่อเวลา (1 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
</body>

</html>
