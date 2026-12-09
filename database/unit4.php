<?php
$base_dir = "../"; // ถอยกลับ 1 ชั้นเพื่อไปหาโฟลเดอร์หลัก
$active_nav = "database"; // เปิดสถานะเมนูที่วิชา เทคโนโลยีการจัดการฐานข้อมูล
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 4: การโปรแกรมฐานข้อมูลด้วย Stored Procedure และ Function</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo filemtime(__DIR__ . "/../assets/css/style.css"); ?>">
    <style>
        .lab-tag { display: inline-block; border-radius: 999px; padding: 1px 10px; font-size: 0.8rem; font-weight: 700; color: #fff; margin-right: 4px; }
        .t-mysql { background: #2563eb; } .t-pg { background: #0891b2; } .t-php { background: #7c3aed; } .t-mssql { background: #b45309; }
        .observe { font-size: 0.92rem; color: #1e3a8a; background: #eff6ff; border-left: 4px solid #2563eb; padding: 10px 14px; border-radius: 6px; margin: 12px 0; }
        .try-hint { font-size: 0.9rem; color: #14532d; background: #f0fdf4; border-left: 4px solid #16a34a; padding: 8px 12px; border-radius: 6px; margin: 12px 0; }
        .w3-ref { font-size: 0.9rem; color: #475569; background: #f0fdf4; border-left: 4px solid #04aa6d; padding: 8px 12px; border-radius: 6px; margin: 12px 0; }
        .w3-ref a { color: #047857; font-weight: 600; }
        .download-box { background: #f0fdf4; border: 1px solid #86efac; border-radius: 10px; padding: 14px 18px; margin: 15px 0; }
        .download-box a { color: #047857; font-weight: 700; }
        .table-scroll { overflow-x: auto; }
        .table-scroll .grading-table.wide { min-width: 760px; }
        .sample-table { border: 1px solid #e2e8f0; border-radius: 8px; padding: 8px 12px; margin: 8px 0; background: #fff; }
        .sample-table summary { cursor: pointer; }
        .sample-table .grading-table { margin: 10px 0 4px; font-size: 0.88rem; }
        .syntax-box { background: #fffbeb; border: 1px solid #fcd34d; border-radius: 8px; padding: 12px 16px; font-family: Consolas, "Courier New", monospace; font-size: 0.9rem; white-space: pre-wrap; margin: 12px 0; overflow-x: auto; }
        #sql-db-panel { border: 2px solid #16a34a; border-radius: 10px; padding: 14px 18px; background: #f0fdf4; margin: 15px 0; }
        /* ตัวจำลองการรับส่งระหว่างโปรแกรมกับฐานข้อมูล (เรื่องที่ 4.1) */
        .rt-sim { border: 2px solid #0f172a; border-radius: 10px; padding: 14px 18px; background: #f8fafc; margin: 15px 0; }
        .rt-controls { display: flex; flex-wrap: wrap; gap: 8px; margin: 10px 0; }
        .rt-controls button { border: 0; border-radius: 6px; padding: 7px 14px; font-family: inherit; font-size: 0.88rem; font-weight: 700; color: #fff; cursor: pointer; }
        .rt-controls button[data-mode="app"] { background: #dc2626; }
        .rt-controls button[data-mode="proc"] { background: #16a34a; }
        .rt-controls button:disabled { opacity: 0.5; cursor: wait; }
        .rt-stage { display: flex; align-items: stretch; gap: 0; margin: 12px 0; }
        .rt-node { flex: 0 0 30%; background: #fff; border: 2px solid #94a3b8; border-radius: 10px; padding: 10px; font-weight: 700; font-size: 0.9rem; min-height: 96px; }
        .rt-node.busy { border-color: #ea580c; background: #fff7ed; }
        .rt-say { font-weight: 400; font-size: 0.8rem; color: #475569; margin-top: 6px; font-family: Consolas, "Courier New", monospace; overflow-wrap: anywhere; }
        .rt-wire { flex: 1 1 auto; position: relative; margin: 0 6px; }
        .rt-wire::before { content: ""; position: absolute; left: 0; right: 0; top: 50%; border-top: 2px dashed #94a3b8; }
        .rt-packet { position: absolute; top: 50%; left: 0; transform: translate(0, -50%); background: #2563eb; color: #fff; border-radius: 999px; padding: 3px 10px; font-size: 0.72rem; font-weight: 700; white-space: nowrap; opacity: 0; transition: left 0.6s linear; }
        .rt-packet.back { background: #64748b; }
        .rt-stats { font-size: 0.9rem; }
        .rt-stats strong { font-size: 1.15rem; color: #b91c1c; }
        .rt-result { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 10px; font-size: 0.88rem; }
        .rt-result div { background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 8px 12px; }
        @media (max-width: 640px) { .rt-result { grid-template-columns: 1fr; } .rt-node { flex-basis: 34%; font-size: 0.8rem; } }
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
            <h2>หน่วยที่ 4: การโปรแกรมฐานข้อมูลด้วย Stored Procedure และ Function</h2>
            <p>สัปดาห์ที่ 5-6 | เวลาเรียน 10 ชั่วโมง (ทฤษฎี 2 ชม. ปฏิบัติ 8 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p>
                        <strong>Stored Procedure</strong> และ <strong>Function</strong> (เรียกรวมกันว่า <strong>Stored Routine</strong>) คือ "โปรแกรมย่อย" ที่เขียนด้วยคำสั่ง SQL ร่วมกับตัวแปร เงื่อนไข และการวนซ้ำ แล้ว <strong>เก็บไว้ในฐานข้อมูล</strong> โปรแกรมภายนอกเรียกใช้ด้วยชื่อเพียงบรรทัดเดียว ฐานข้อมูลจะทำงานทุกขั้นตอนให้ ประโยชน์หลักคือ ลดการรับส่งข้อมูลผ่านเครือข่าย รวมกฎของระบบงานไว้ที่เดียว (ทุกโปรแกรมใช้กฎเดียวกัน) ทำงานหลายขั้นตอนแบบ "สำเร็จทั้งหมดหรือไม่ทำเลย" และเพิ่มความปลอดภัยด้วยการให้สิทธิ์ผู้ใช้เรียกใช้ Routine ได้โดยไม่ต้องให้สิทธิ์ตารางจริง
                    </p>
                    <p>
                        หน่วยนี้ฝึกเขียน Function และ Procedure ได้ทันทีในหน้าเว็บด้วย <strong>PostgreSQL ตัวจริงที่ทำงานในเบราว์เซอร์</strong> (กด ▶ Run SQL แล้วเห็นผลทันทีแบบ W3Schools) มีภาพประกอบและตัวจำลองการทำงานให้เห็นว่าเกิดอะไรขึ้นเมื่อเรียกใช้ จากนั้นเปรียบเทียบไวยากรณ์กับ MySQL, MariaDB, SQL Server, Oracle และฐานข้อมูล NoSQL แล้วทดลองจริงด้วย Docker ใน MySQL, PostgreSQL และ SQL Server พร้อมเขียนโปรแกรม PHP เรียกใช้ Procedure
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
                        <td>1. อธิบายความหมาย ประโยชน์ และข้อจำกัดของ Stored Procedure และ Function ได้<br>2. อธิบายไวยากรณ์และความแตกต่างระหว่าง Stored Procedure และ Function ได้<br>3. อธิบายรูปแบบการส่งผ่านพารามิเตอร์ (IN, OUT, INOUT) ได้</td>
                    </tr>
                    <tr>
                        <td><strong>ด้านทักษะ (Practice - P)</strong></td>
                        <td>1. สร้างและประยุกต์ใช้ User-Defined Function ในคำสั่ง SELECT และ View ได้<br>2. สร้างและเรียกใช้ Stored Procedure ที่มีตัวแปร เงื่อนไข การวนซ้ำ และการจัดการข้อผิดพลาดได้ถูกต้อง<br>3. ใช้ GRANT EXECUTE ควบคุมสิทธิ์การเรียกใช้ Routine และเรียกใช้ Procedure จากโปรแกรมได้<br>4. ทดสอบ Routine ใน MySQL และ PostgreSQL ด้วย Docker ได้</td>
                    </tr>
                    <tr>
                        <td><strong>ด้านเจตคติ (Attitude - A)</strong></td>
                        <td>1. ปฏิบัติงานด้วยความละเอียดรอบคอบ ทดสอบ Routine ทั้งกรณีปกติและกรณีผิดพลาดก่อนนำไปใช้งานจริง<br>2. ตระหนักถึงการให้สิทธิ์ตามหลัก Least Privilege และการบันทึกประวัติการแก้ไขข้อมูล</td>
                    </tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 4</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#sample-db">ฐานข้อมูลตัวอย่างและวิธีใช้ Run SQL</a></li>
                    <li><a href="#topic-4-1">เรื่องที่ 4.1: Stored Routine คืออะไร ประโยชน์และข้อจำกัด</a></li>
                    <li><a href="#topic-4-2">เรื่องที่ 4.2: การสร้างและใช้งาน Function</a></li>
                    <li><a href="#topic-4-3">เรื่องที่ 4.3: ตัวแปร เงื่อนไข และการวนซ้ำ</a></li>
                    <li><a href="#topic-4-4">เรื่องที่ 4.4: การสร้างและเรียกใช้ Stored Procedure</a></li>
                    <li><a href="#topic-4-5">เรื่องที่ 4.5: การส่งผ่านพารามิเตอร์ IN, OUT และ INOUT</a></li>
                    <li><a href="#topic-4-6">เรื่องที่ 4.6: Function ต่างกับ Procedure อย่างไร และ Function ที่คืนค่าเป็นตาราง</a></li>
                    <li><a href="#topic-4-7">เรื่องที่ 4.7: การจัดการข้อผิดพลาด และการทำงานแบบ "ทั้งหมดหรือไม่ทำเลย"</a></li>
                    <li><a href="#topic-4-8">เรื่องที่ 4.8: Routine กับความมั่นคงปลอดภัย (GRANT EXECUTE)</a></li>
                    <li><a href="#topic-4-9">เรื่องที่ 4.9: การดูรายการ แก้ไข และลบ Routine</a></li>
                    <li><a href="#topic-4-10">เรื่องที่ 4.10: เปรียบเทียบ Routine ในระบบฐานข้อมูลต่าง ๆ</a></li>
                    <li><a href="#playground">SQL Playground: ทดลองเขียนเอง</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: Routine Lab — MySQL, PostgreSQL, SQL Server และโปรแกรม PHP ด้วย Docker (9 ขั้นตอน)</a></li>
                </ul>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="sample-db">
                <h3>🧪 ฐานข้อมูลตัวอย่างและวิธีใช้ Run SQL</h3>
                <p>หน่วยนี้ใช้ฐานข้อมูล <strong>"วิทยาลัยเทคโนโลยีฐานข้อมูลพรชัยอุปถัมภ์"</strong> ชุดเดียวกับหน่วยที่ 3 (5 ตาราง) และเพิ่มตาราง <code class="inline-code">score_log</code> สำหรับบันทึกประวัติการแก้ไขคะแนน คลิกชื่อตารางเพื่อดูข้อมูล:</p>
                <details class="sample-table" open>
                    <summary><strong>▦ students</strong> — ข้อมูลนักศึกษา (มีข้อมูลส่วนบุคคล: phone, id_card) (8 แถว)</summary>
                    <div class="table-scroll"><table class="grading-table">
                        <tr><th>student_id</th><th>first_name</th><th>last_name</th><th>dept_id</th><th>gpa</th><th>phone</th><th>id_card</th><th>status</th></tr>
                        <tr><td>6701</td><td>สมชาย</td><td>ใจดี</td><td>1</td><td>3.45</td><td>081-111-1111</td><td>1100100000011</td><td>กำลังศึกษา</td></tr>
                        <tr><td>6702</td><td>สมหญิง</td><td>รักเรียน</td><td>1</td><td>3.90</td><td>081-111-1112</td><td>1100100000012</td><td>กำลังศึกษา</td></tr>
                        <tr><td>6703</td><td>สมศักดิ์</td><td>ตั้งใจ</td><td>1</td><td>2.15</td><td>081-111-1113</td><td>1100100000013</td><td>กำลังศึกษา</td></tr>
                        <tr><td>6704</td><td>มานี</td><td>มีนา</td><td>2</td><td>3.20</td><td>081-111-1114</td><td>1100100000014</td><td>กำลังศึกษา</td></tr>
                        <tr><td>6705</td><td>ปิติ</td><td>ชูใจ</td><td>2</td><td>1.85</td><td>081-111-1115</td><td>1100100000015</td><td>พักการเรียน</td></tr>
                        <tr><td>6706</td><td>วีระ</td><td>กล้าหาญ</td><td>3</td><td>2.75</td><td>081-111-1116</td><td>1100100000016</td><td>กำลังศึกษา</td></tr>
                        <tr><td>6707</td><td>ชูใจ</td><td>ใฝ่รู้</td><td>3</td><td>3.05</td><td>081-111-1117</td><td>1100100000017</td><td>กำลังศึกษา</td></tr>
                        <tr><td>6708</td><td>ดวงใจ</td><td>แสนดี</td><td>1</td><td>3.60</td><td>081-111-1118</td><td>1100100000018</td><td>สำเร็จการศึกษา</td></tr>
                    </table></div>
                </details>
                <details class="sample-table">
                    <summary><strong>▦ departments</strong> — แผนกวิชา (3 แถว)</summary>
                    <div class="table-scroll"><table class="grading-table">
                        <tr><th>dept_id</th><th>dept_name</th></tr>
                        <tr><td>1</td><td>เทคโนโลยีสารสนเทศ</td></tr>
                        <tr><td>2</td><td>การบัญชี</td></tr>
                        <tr><td>3</td><td>ช่างไฟฟ้า</td></tr>
                    </table></div>
                </details>
                <details class="sample-table">
                    <summary><strong>▦ subjects</strong> — รายวิชา (4 แถว)</summary>
                    <div class="table-scroll"><table class="grading-table">
                        <tr><th>subject_id</th><th>subject_name</th><th>credit</th></tr>
                        <tr><td>DB301</td><td>เทคโนโลยีการจัดการฐานข้อมูล</td><td>3</td></tr>
                        <tr><td>WEB302</td><td>การพัฒนาเว็บ Front-End</td><td>3</td></tr>
                        <tr><td>ACC201</td><td>การบัญชีเบื้องต้น</td><td>2</td></tr>
                        <tr><td>ELE210</td><td>วงจรไฟฟ้า</td><td>3</td></tr>
                    </table></div>
                </details>
                <details class="sample-table">
                    <summary><strong>▦ enrollments</strong> — การลงทะเบียนและคะแนน (12 แถว)</summary>
                    <div class="table-scroll"><table class="grading-table">
                        <tr><th>student_id</th><th>subject_id</th><th>semester</th><th>score</th></tr>
                        <tr><td>6701</td><td>DB301</td><td>1/2569</td><td>82</td></tr>
                        <tr><td>6701</td><td>WEB302</td><td>1/2569</td><td>75</td></tr>
                        <tr><td>6702</td><td>DB301</td><td>1/2569</td><td>95</td></tr>
                        <tr><td>6702</td><td>WEB302</td><td>1/2569</td><td>91</td></tr>
                        <tr><td>6703</td><td>DB301</td><td>1/2569</td><td>48</td></tr>
                        <tr><td>6703</td><td>WEB302</td><td>1/2569</td><td>55</td></tr>
                        <tr><td>6704</td><td>ACC201</td><td>1/2569</td><td>78</td></tr>
                        <tr><td>6704</td><td>DB301</td><td>1/2569</td><td>66</td></tr>
                        <tr><td>6705</td><td>ACC201</td><td>1/2569</td><td>40</td></tr>
                        <tr><td>6706</td><td>ELE210</td><td>1/2569</td><td>70</td></tr>
                        <tr><td>6707</td><td>ELE210</td><td>1/2569</td><td>88</td></tr>
                        <tr><td>6708</td><td>DB301</td><td>1/2569</td><td>90</td></tr>
                    </table></div>
                </details>
                <details class="sample-table">
                    <summary><strong>▦ teachers</strong> — ข้อมูลครู (มีข้อมูลลับ: salary) (3 แถว)</summary>
                    <div class="table-scroll"><table class="grading-table">
                        <tr><th>teacher_id</th><th>full_name</th><th>dept_id</th><th>salary</th></tr>
                        <tr><td>101</td><td>อ.สมพร วิชาการ</td><td>1</td><td>32500.00</td></tr>
                        <tr><td>102</td><td>อ.ประเสริฐ บัญชีดี</td><td>2</td><td>28750.00</td></tr>
                        <tr><td>103</td><td>อ.วิทยา ไฟแรง</td><td>3</td><td>30100.00</td></tr>
                    </table></div>
                </details>
                <details class="sample-table">
                    <summary><strong>▦ score_log</strong> — ประวัติการแก้ไขคะแนน (เริ่มต้นไม่มีข้อมูล Procedure จะเป็นผู้บันทึก)</summary>
                    <div class="table-scroll"><table class="grading-table">
                        <tr><th>log_id</th><th>student_id</th><th>subject_id</th><th>old_score</th><th>new_score</th><th>changed_by</th><th>changed_at</th></tr>
                        <tr><td colspan="7" style="text-align:center; color:#64748b;">(ยังไม่มีข้อมูล) log_id เพิ่มค่าอัตโนมัติ และ changed_at บันทึกเวลาปัจจุบันให้เอง</td></tr>
                    </table></div>
                </details>
                <div id="sql-db-panel">
                    <strong>▶ วิธีใช้: กด Run SQL ได้ทันทีในหน้าเว็บ (เหมือน W3Schools "Try it Yourself")</strong>
                    <ul style="margin: 8px 0 8px 20px; line-height: 1.8;">
                        <li>กล่องโค้ดที่มีปุ่ม <strong style="color:#16a34a;">▶ Run SQL</strong> รันด้วย <strong>PostgreSQL 18 ตัวจริง</strong> ที่ทำงานในเบราว์เซอร์ (PGlite) ไม่ต้องติดตั้งอะไร การกดครั้งแรกจะดาวน์โหลดประมาณ 5 MB</li>
                        <li><strong>คลิกแก้ไขโค้ดในกล่องได้</strong> รันหลายคำสั่งได้โดยคั่นด้วย <code class="inline-code">;</code> ถ้าคำสั่งใดผิดจะหยุดที่คำสั่งนั้นและแจ้ง Error พร้อมรหัส SQLSTATE และตำแหน่งบรรทัดใน Routine</li>
                        <li>ทุกกล่องใช้ <strong>ฐานข้อมูลเดียวกัน</strong> Function และ Procedure ที่สร้างในกล่องหนึ่งใช้ในกล่องอื่นได้ (จึงควรรันตัวอย่าง <strong>ตามลำดับ</strong>) และหายไปเมื่อรีเฟรชหน้าเว็บ</li>
                        <li>ข้อความที่ Routine พิมพ์ออกมาด้วยคำสั่ง <code class="inline-code">RAISE NOTICE</code> จะแสดงเป็นแถบสีฟ้า <strong style="color:#1e40af;">📢 NOTICE</strong> ใช้ดูการทำงานทีละขั้นได้</li>
                        <li>มีบทบาท (Role) สำหรับทดลองเรื่องสิทธิ์ไว้แล้ว 3 บทบาท: <code class="inline-code">registrar</code>, <code class="inline-code">teacher</code>, <code class="inline-code">web_portal</code> ทุกครั้งที่กด Run จะเริ่มด้วยผู้ใช้ <code class="inline-code">postgres</code> (ผู้ดูแลระบบ)</li>
                    </ul>
                    <button type="button" data-sql-open>เปิดฐานข้อมูล</button>
                    <button type="button" data-sql-reset>↺ คืนค่าฐานข้อมูลตัวอย่าง</button>
                    <span class="sql-db-status" style="font-size:0.9rem;"></span>
                    <div style="font-size:0.85rem; margin-top:8px;"><strong>ฐานข้อมูลของคุณ:</strong> ▦ = ตาราง, <span style="color:#15803d;">👁 = View</span>, <span style="color:#1d4ed8;">ƒ = Function</span>, <span style="color:#c2410c;">⚙ = Stored Procedure</span> (ชี้ที่ชื่อเพื่อดูพารามิเตอร์)</div>
                    <div class="sql-db-list"></div>
                </div>
                <p>ทดลองกด Run เพื่อดูคะแนนของนักศึกษาจากตารางจริง:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT student_id, subject_id, semester, score
FROM enrollments
ORDER BY student_id, subject_id;</pre>
</div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <!-- ===================== 4.1 ===================== -->
                <h4 class="topic-title" id="topic-4-1">เรื่องที่ 4.1: Stored Routine คืออะไร ประโยชน์และข้อจำกัด</h4>
                <p>
                    โดยปกติโปรแกรม (เว็บ แอปมือถือ) จะส่งคำสั่ง SQL ไปยังฐานข้อมูล <strong>ทีละคำสั่ง</strong> แล้วนำผลลัพธ์กลับมาตัดสินใจในโปรแกรมว่าจะทำอะไรต่อ งานหนึ่งงาน เช่น "ลงทะเบียนเรียน" จึงต้องรับส่งผ่านเครือข่ายหลายรอบ และกฎของงาน (เช่น นักศึกษาที่พักการเรียนลงทะเบียนไม่ได้) จะกระจายอยู่ในโค้ดของทุกโปรแกรม
                </p>
                <p>
                    <strong>Stored Routine</strong> คือการนำขั้นตอนเหล่านั้นไป <strong>เขียนเก็บไว้ในฐานข้อมูล</strong> และตั้งชื่อให้ โปรแกรมเพียงเรียกชื่อพร้อมส่งค่าที่จำเป็น ฐานข้อมูลจะทำทุกขั้นตอนให้เสร็จในครั้งเดียว ดังรูปที่ 4.1 Stored Routine มี 2 ชนิด คือ <strong>Function</strong> (คำนวณแล้วคืนค่า ใช้ในคำสั่ง SELECT ได้) และ <strong>Stored Procedure</strong> (ทำงานตามขั้นตอน เรียกด้วยคำสั่ง CALL)
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit4-concept.svg" alt="แผนภาพเปรียบเทียบโปรแกรมที่ส่งคำสั่ง SQL 4 คำสั่งไปยังฐานข้อมูลทีละคำสั่ง กับโปรแกรมที่เรียก CALL sp_enroll เพียงครั้งเดียวแล้วฐานข้อมูลทำ 4 ขั้นตอนให้" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 4.1:</strong> งานลงทะเบียนเรียนแบบไม่ใช้และแบบใช้ Stored Procedure
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>

                <div class="rt-sim" id="rt-sim">
                    <strong>🎬 ตัวจำลอง: เกิดอะไรขึ้นเมื่อโปรแกรม "ลงทะเบียนเรียน" 1 ครั้ง</strong>
                    <div style="font-size:0.88rem; color:#475569;">กดปุ่มทั้งสองแบบแล้วเปรียบเทียบจำนวนรอบรับส่งผ่านเครือข่าย (ตัวเลขเวลาเป็นค่าสมมติเพื่อการเปรียบเทียบ: รับส่ง 1 รอบ = 20 ms, ฐานข้อมูลทำงาน 1 ขั้น = 1 ms)</div>
                    <div class="rt-controls">
                        <button type="button" data-mode="app">▶ แบบที่ 1: ส่ง SQL ทีละคำสั่ง</button>
                        <button type="button" data-mode="proc">▶ แบบที่ 2: CALL sp_enroll</button>
                    </div>
                    <div class="rt-stage">
                        <div class="rt-node" data-node="app">💻 โปรแกรม<div class="rt-say" data-say="app">พร้อมทำงาน</div></div>
                        <div class="rt-wire"><div class="rt-packet"></div></div>
                        <div class="rt-node" data-node="db">🗄 ฐานข้อมูล<div class="rt-say" data-say="db">รอรับคำสั่ง</div></div>
                    </div>
                    <div class="rt-stats">รอบรับส่งผ่านเครือข่าย: <strong data-trips>0</strong> รอบ &nbsp;·&nbsp; เวลารวม (สมมติ): <strong data-ms>0</strong> ms</div>
                    <div class="rt-result">
                        <div>แบบที่ 1 (SQL ทีละคำสั่ง): <strong data-result="app">ยังไม่ได้ทดลอง</strong></div>
                        <div>แบบที่ 2 (Stored Procedure): <strong data-result="proc">ยังไม่ได้ทดลอง</strong></div>
                    </div>
                </div>

                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="24%">ประโยชน์</th><th>คำอธิบาย</th><th width="27%">ตัวอย่างในหน่วยนี้</th></tr>
                    <tr><td><strong>1. ลดการรับส่งผ่านเครือข่าย</strong></td><td>งานหลายขั้นตอนใช้การเรียกครั้งเดียว ไม่ต้องส่งคำสั่ง SQL ยาว ๆ และผลลัพธ์ระหว่างทางไปกลับหลายรอบ</td><td><code class="inline-code">CALL sp_enroll(...)</code> แทน 4 คำสั่ง</td></tr>
                    <tr><td><strong>2. กฎของงานอยู่ที่เดียว</strong></td><td>เว็บ แอปมือถือ และโปรแกรมรายงาน ใช้กฎชุดเดียวกัน เมื่อกฎเปลี่ยนแก้ที่ Routine ที่เดียว ไม่ต้องแก้และติดตั้งทุกโปรแกรมใหม่</td><td><code class="inline-code">fn_grade()</code> เก็บเกณฑ์ตัดเกรด</td></tr>
                    <tr><td><strong>3. ใช้ซ้ำ และคำสั่งสั้นลง</strong></td><td>สูตรคำนวณที่ซับซ้อนเขียนครั้งเดียว เรียกใช้ได้ทุกคำสั่ง SELECT และ View</td><td><code class="inline-code">fn_calc_gpa(student_id)</code></td></tr>
                    <tr><td><strong>4. ความถูกต้องของข้อมูล</strong></td><td>งานหลายขั้นตอน "สำเร็จทั้งหมด หรือไม่ทำเลย" ไม่มีข้อมูลค้างครึ่งทาง และตรวจเงื่อนไขก่อนบันทึกทุกครั้ง</td><td><code class="inline-code">sp_update_score</code> แก้คะแนน + บันทึกประวัติ</td></tr>
                    <tr><td><strong>5. ความมั่นคงปลอดภัย</strong></td><td>ให้สิทธิ์ผู้ใช้เรียก Routine ได้ (EXECUTE) โดยไม่ให้สิทธิ์ตารางจริง ผู้ใช้จึงทำได้เฉพาะสิ่งที่ Routine อนุญาต และค่าที่ส่งเข้าเป็นพารามิเตอร์ช่วยลดความเสี่ยง SQL Injection</td><td><code class="inline-code">GRANT EXECUTE ... TO teacher</code></td></tr>
                    <tr><td><strong>6. ทำงานใกล้ข้อมูล</strong></td><td>การวนอ่านและประมวลผลข้อมูลจำนวนมากเกิดขึ้นภายในเครื่องฐานข้อมูล ไม่ต้องดึงข้อมูลทั้งหมดออกมาคำนวณในโปรแกรม</td><td>การวนซ้ำด้วย <code class="inline-code">FOR ... IN SELECT</code></td></tr>
                </table>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="30%">ข้อจำกัดที่ต้องรู้</th><th>คำอธิบาย</th></tr>
                    <tr><td><strong>ภาษาต่างกันในแต่ละระบบ</strong></td><td>MySQL, PostgreSQL (PL/pgSQL), SQL Server (T-SQL), Oracle (PL/SQL) เขียนต่างกัน ย้ายระบบฐานข้อมูลต้องเขียน Routine ใหม่ (ดูเรื่องที่ 4.10)</td></tr>
                    <tr><td><strong>ทดสอบและดูแลยากกว่าโค้ดปกติ</strong></td><td>เครื่องมือ Debug, Unit Test และ Git ทำงานกับ Routine ได้ไม่สะดวกเท่าโค้ดโปรแกรม จึงต้องเก็บไฟล์ <code class="inline-code">.sql</code> ที่ใช้สร้าง Routine ไว้ใน Git เสมอ</td></tr>
                    <tr><td><strong>เพิ่มภาระให้เครื่องฐานข้อมูล</strong></td><td>งานคำนวณหนักที่ไม่เกี่ยวกับข้อมูล (เช่น สร้างไฟล์ PDF ย่อรูปภาพ) ไม่ควรทำในฐานข้อมูล เพราะขยายเครื่องฐานข้อมูลยากกว่าเครื่องโปรแกรม</td></tr>
                    <tr><td><strong>ตรรกะซ่อนอยู่ในฐานข้อมูล</strong></td><td>นักพัฒนาที่อ่านเฉพาะโค้ดโปรแกรมจะไม่เห็นกฎที่อยู่ใน Routine ต้องมีเอกสารและการตั้งชื่อที่ดี</td></tr>
                </table>
                <p>
                    <strong>ตัวอย่างปัญหาที่ Function ช่วยแก้:</strong> ในหน่วยที่ 3 เกณฑ์ตัดเกรดถูกเขียนเป็น <code class="inline-code">CASE</code> ซ้ำกันใน View 2 ตัว <strong>ตัวอย่างที่ 1</strong> ถ้าต้องการกรองเฉพาะผู้ที่ได้เกรด 3 ขึ้นไป ต้องเขียนเกณฑ์ซ้ำอีกครั้งใน WHERE หากวันหนึ่งเกณฑ์เกรด 4 เปลี่ยนจาก 80 เป็น 85 จะต้องตามแก้ทุกที่ และถ้าแก้ไม่ครบ รายงานแต่ละหน้าจะแสดงเกรดไม่ตรงกัน:
                </p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT student_id, subject_id, score,
       CASE WHEN score &gt;= 80 THEN 4
            WHEN score &gt;= 70 THEN 3
            WHEN score &gt;= 60 THEN 2
            WHEN score &gt;= 50 THEN 1
            ELSE 0 END AS grade
FROM enrollments
WHERE CASE WHEN score &gt;= 80 THEN 4      -- ต้องเขียนเกณฑ์เดิมซ้ำอีกครั้ง
           WHEN score &gt;= 70 THEN 3
           WHEN score &gt;= 60 THEN 2
           WHEN score &gt;= 50 THEN 1
           ELSE 0 END &gt;= 3
ORDER BY score DESC;</pre>
</div>
                <p class="w3-ref">📚 อ่านเพิ่มเติม: <a href="https://www.w3schools.com/sql/sql_stored_procedures.asp" target="_blank" rel="noopener">W3Schools — SQL Stored Procedures</a> · <a href="https://www.postgresql.org/docs/18/plpgsql-overview.html" target="_blank" rel="noopener">PostgreSQL 18 — PL/pgSQL Overview</a> · <a href="https://dev.mysql.com/doc/refman/8.4/en/stored-routines.html" target="_blank" rel="noopener">MySQL 8.4 — Using Stored Routines</a></p>

                <!-- ===================== 4.2 ===================== -->
                <h4 class="topic-title" id="topic-4-2">เรื่องที่ 4.2: การสร้างและใช้งาน Function</h4>
                <p>
                    <strong>User-Defined Function (UDF)</strong> คือฟังก์ชันที่ผู้ใช้สร้างขึ้นเอง ใช้งานได้เหมือนฟังก์ชันมาตรฐานของระบบ (เช่น <code class="inline-code">ROUND()</code>, <code class="inline-code">UPPER()</code>) คือ รับค่าเข้า คำนวณ แล้ว <strong>คืนค่ากลับ 1 ค่า</strong> ส่วนประกอบของ Function แสดงดังรูปที่ 4.2
                </p>
                <div class="syntax-box">CREATE [OR REPLACE] FUNCTION ชื่อฟังก์ชัน(ชื่อพารามิเตอร์ ชนิดข้อมูล, ...)
RETURNS ชนิดข้อมูลที่ส่งกลับ
LANGUAGE plpgsql
AS $$
DECLARE
  ชื่อตัวแปร ชนิดข้อมูล;        -- ส่วนประกาศตัวแปร (ไม่มีก็ได้)
BEGIN
  คำสั่งต่าง ๆ ...
  RETURN ค่าที่ส่งกลับ;
END;
$$;</div>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit4-anatomy.svg" alt="แผนภาพส่วนประกอบของ Function ได้แก่ ชื่อและพารามิเตอร์ RETURNS LANGUAGE DECLARE BEGIN END และ RETURN" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 4.2:</strong> ส่วนประกอบของ Function ในภาษา PL/pgSQL
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p>
                    เครื่องหมาย <code class="inline-code">$$ ... $$</code> ใช้ครอบเนื้อหาของ Function เพื่อให้ฐานข้อมูลรู้ว่าเครื่องหมาย <code class="inline-code">;</code> ที่อยู่ข้างในยังไม่ใช่จุดสิ้นสุดคำสั่ง CREATE (MySQL แก้ปัญหาเดียวกันด้วยคำสั่ง <code class="inline-code">DELIMITER $$</code>) นิยมตั้งชื่อ Function ขึ้นต้นด้วย <code class="inline-code">fn_</code> ชื่อพารามิเตอร์ขึ้นต้นด้วย <code class="inline-code">p_</code> และชื่อตัวแปรขึ้นต้นด้วย <code class="inline-code">v_</code> เพื่อไม่ให้ซ้ำกับชื่อคอลัมน์
                </p>
                <p><strong>ตัวอย่างที่ 2</strong> สร้าง Function แรก: แปลงคะแนนเป็นเกรด แล้วทดสอบเรียกใช้:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE FUNCTION fn_grade(p_score INT)
RETURNS INT
LANGUAGE plpgsql
AS $$
BEGIN
  IF p_score &gt;= 80 THEN
    RETURN 4;
  ELSIF p_score &gt;= 70 THEN
    RETURN 3;
  ELSIF p_score &gt;= 60 THEN
    RETURN 2;
  ELSIF p_score &gt;= 50 THEN
    RETURN 1;
  ELSE
    RETURN 0;
  END IF;
END;
$$;

SELECT fn_grade(82) AS grade_82, fn_grade(65) AS grade_65, fn_grade(48) AS grade_48;</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองกด Run ซ้ำอีกครั้ง</strong> จะพบ <code class="inline-code">ERROR: function "fn_grade" already exists with same argument types (SQLSTATE 42723)</code> เพราะสร้าง Function ชื่อซ้ำไม่ได้ ตัวอย่างถัดไปจึงใช้ <code class="inline-code">CREATE OR REPLACE FUNCTION</code> (สร้างใหม่หรือแทนที่ของเดิม) และสังเกตว่า <span style="color:#1d4ed8; font-weight:700;">ƒ fn_grade()</span> ปรากฏในกรอบ "ฐานข้อมูลของคุณ" ด้านบนแล้ว</div>
                <p><strong>ตัวอย่างที่ 3</strong> ใช้ Function กับข้อมูลในตาราง: Function ถูกเรียก <strong>1 ครั้งต่อ 1 แถว</strong> ใช้ได้ทั้งใน SELECT, WHERE และ ORDER BY คำสั่งสั้นลงมากเมื่อเทียบกับตัวอย่างที่ 1:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT student_id, subject_id, score, fn_grade(score) AS grade
FROM enrollments
WHERE fn_grade(score) &gt;= 3
ORDER BY score DESC;</pre>
</div>
                <p><strong>ตัวอย่างที่ 4</strong> ใช้ Function ภายใน View: ใบแสดงผลการเรียนของหน่วยที่ 3 ไม่ต้องมี CASE อีกต่อไป:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR REPLACE VIEW v_transcript AS
SELECT s.student_id,
       s.first_name || ' ' || s.last_name AS full_name,
       sub.subject_name,
       e.score,
       fn_grade(e.score) AS grade
FROM enrollments AS e
JOIN students AS s   ON s.student_id = e.student_id
JOIN subjects AS sub ON sub.subject_id = e.subject_id;

SELECT * FROM v_transcript WHERE student_id IN ('6701', '6704');</pre>
</div>
                <p><strong>ตัวอย่างที่ 5</strong> พิสูจน์ประโยชน์ "แก้ที่เดียว มีผลทุกที่": เปลี่ยนเกณฑ์เกรด 4 เป็น 85 คะแนนด้วย <code class="inline-code">CREATE OR REPLACE</code> แล้วดู View เดิมโดยไม่ต้องแก้ View จากนั้นเปลี่ยนกลับเป็น 80 (ตัวอย่างนี้เขียนเนื้อหา Function อีกรูปแบบหนึ่งคือ <code class="inline-code">RETURN CASE ... END</code> ซึ่งให้ผลเหมือน IF):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- 1) เปลี่ยนเกณฑ์: เกรด 4 ต้องได้ 85 คะแนนขึ้นไป
CREATE OR REPLACE FUNCTION fn_grade(p_score INT)
RETURNS INT
LANGUAGE plpgsql
AS $$
BEGIN
  RETURN CASE WHEN p_score &gt;= 85 THEN 4
              WHEN p_score &gt;= 70 THEN 3
              WHEN p_score &gt;= 60 THEN 2
              WHEN p_score &gt;= 50 THEN 1
              ELSE 0 END;
END;
$$;

SELECT * FROM v_transcript WHERE student_id = '6701';   -- 82 คะแนน เหลือเกรด 3

-- 2) เปลี่ยนกลับเป็นเกณฑ์เดิม (80 คะแนน)
CREATE OR REPLACE FUNCTION fn_grade(p_score INT)
RETURNS INT
LANGUAGE plpgsql
AS $$
BEGIN
  RETURN CASE WHEN p_score &gt;= 80 THEN 4
              WHEN p_score &gt;= 70 THEN 3
              WHEN p_score &gt;= 60 THEN 2
              WHEN p_score &gt;= 50 THEN 1
              ELSE 0 END;
END;
$$;

SELECT * FROM v_transcript WHERE student_id = '6701';   -- กลับเป็นเกรด 4</pre>
</div>
                <div class="observe">🔍 <strong>สังเกต:</strong> View <code class="inline-code">v_transcript</code> ไม่ได้ถูกแก้ไขเลย แต่เกรดของวิชาที่ได้ 82 คะแนนเปลี่ยนจาก 4 เป็น 3 ทันทีที่แก้ Function และทุกคำสั่งที่เรียก <code class="inline-code">fn_grade()</code> จะได้เกณฑ์ใหม่พร้อมกัน นี่คือเหตุผลที่กฎของระบบงานควรอยู่ที่เดียว</div>
                <p><strong>ตัวอย่างที่ 6</strong> Function ง่าย ๆ ที่เป็นคำสั่ง SELECT เดียว เขียนด้วย <code class="inline-code">LANGUAGE sql</code> ได้ ไม่ต้องมี BEGIN ... END (ผลของ SELECT คือค่าที่ส่งกลับ):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR REPLACE FUNCTION fn_full_name(p_first VARCHAR, p_last VARCHAR)
RETURNS VARCHAR
LANGUAGE sql
AS $$
  SELECT p_first || ' ' || p_last;
$$;

SELECT student_id, fn_full_name(first_name, last_name) AS full_name
FROM students
WHERE dept_id = 1;</pre>
</div>

                <!-- ===================== 4.3 ===================== -->
                <h4 class="topic-title" id="topic-4-3">เรื่องที่ 4.3: ตัวแปร เงื่อนไข และการวนซ้ำ</h4>
                <p>สิ่งที่ทำให้ Routine ต่างจากคำสั่ง SQL ธรรมดาคือ มี <strong>ตัวแปร</strong> สำหรับพักข้อมูล มี <strong>เงื่อนไข</strong> สำหรับตัดสินใจ และมี <strong>การวนซ้ำ</strong> เหมือนภาษาโปรแกรมทั่วไป:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="32%">คำสั่ง (PL/pgSQL)</th><th>ความหมาย</th></tr>
                    <tr><td><code class="inline-code">DECLARE v_total INT := 0;</code></td><td>ประกาศตัวแปรพร้อมค่าเริ่มต้น (ถ้าไม่กำหนดจะเป็น NULL)</td></tr>
                    <tr><td><code class="inline-code">v_total := v_total + 1;</code></td><td>กำหนดค่าให้ตัวแปร (MySQL ใช้ <code class="inline-code">SET v_total = v_total + 1;</code>)</td></tr>
                    <tr><td><code class="inline-code">SELECT ... INTO v_a, v_b FROM ...</code></td><td>นำผลลัพธ์ของ SELECT (1 แถว) มาเก็บในตัวแปร</td></tr>
                    <tr><td><code class="inline-code">IF ... THEN ... ELSIF ... ELSE ... END IF;</code></td><td>ตัดสินใจตามเงื่อนไข (MySQL สะกดว่า <code class="inline-code">ELSEIF</code>)</td></tr>
                    <tr><td><code class="inline-code">FOR i IN 1..5 LOOP ... END LOOP;</code></td><td>วนซ้ำตามจำนวนรอบ</td></tr>
                    <tr><td><code class="inline-code">FOR r IN SELECT ... LOOP ... END LOOP;</code></td><td>วนซ้ำทีละแถวของผลลัพธ์ (r คือ 1 แถว)</td></tr>
                    <tr><td><code class="inline-code">WHILE เงื่อนไข LOOP ... END LOOP;</code></td><td>วนซ้ำตราบที่เงื่อนไขยังเป็นจริง</td></tr>
                    <tr><td><code class="inline-code">RAISE NOTICE 'ข้อความ %', ตัวแปร;</code></td><td>พิมพ์ข้อความออกมาดู (% แทนด้วยค่าของตัวแปรตามลำดับ) ใช้ตรวจการทำงาน</td></tr>
                    <tr><td><code class="inline-code">DO $$ ... $$;</code></td><td>รันบล็อกคำสั่งทันที 1 ครั้งโดยไม่ต้องสร้างเป็น Routine (ใช้ทดลองและทดสอบ)</td></tr>
                </table>
                <p><strong>ตัวอย่างที่ 7</strong> ตัวแปรและ <code class="inline-code">SELECT ... INTO</code>: Function คำนวณเกรดเฉลี่ยของนักศึกษา 1 คน จากสูตร ผลรวมของ (เกรด × หน่วยกิต) ÷ ผลรวมหน่วยกิต สังเกตว่า Function หนึ่งเรียกใช้อีก Function หนึ่งได้:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR REPLACE FUNCTION fn_calc_gpa(p_student_id VARCHAR)
RETURNS NUMERIC
LANGUAGE plpgsql
AS $$
DECLARE
  v_points  NUMERIC;   -- ผลรวมของ (เกรด x หน่วยกิต)
  v_credits INT;       -- ผลรวมหน่วยกิต
BEGIN
  SELECT SUM(fn_grade(e.score) * sub.credit), SUM(sub.credit)
    INTO v_points, v_credits
  FROM enrollments AS e
  JOIN subjects AS sub ON sub.subject_id = e.subject_id
  WHERE e.student_id = p_student_id
    AND e.score IS NOT NULL;      -- นับเฉพาะวิชาที่มีคะแนนแล้ว

  IF v_credits IS NULL THEN
    RETURN NULL;                  -- ยังไม่มีผลการเรียน
  END IF;

  RETURN ROUND(v_points / v_credits, 2);
END;
$$;

SELECT student_id, first_name, fn_calc_gpa(student_id) AS gpa_this_term
FROM students
ORDER BY student_id;</pre>
</div>
                <div class="observe">🔍 <strong>สังเกต:</strong> นักศึกษา 6701 ได้เกรด 4 (3 หน่วยกิต) และเกรด 3 (3 หน่วยกิต) จึงได้ (4×3 + 3×3) ÷ 6 = <strong>3.50</strong> ผู้ใช้เรียก <code class="inline-code">fn_calc_gpa('6701')</code> ได้โดยไม่ต้องรู้วิธี JOIN และสูตรคำนวณ</div>
                <p><strong>ตัวอย่างที่ 8</strong> การวนซ้ำด้วย <code class="inline-code">FOR</code> ภายในบล็อก <code class="inline-code">DO</code> และดูการทำงานแต่ละรอบด้วย <code class="inline-code">RAISE NOTICE</code>:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>DO $$
DECLARE
  v_total INT := 0;
BEGIN
  FOR i IN 1..5 LOOP
    v_total := v_total + i;
    RAISE NOTICE 'รอบที่ %: ผลรวม = %', i, v_total;
  END LOOP;
END;
$$;</pre>
</div>
                <p><strong>ตัวอย่างที่ 9</strong> วนซ้ำทีละแถวของผลลัพธ์ และใช้ IF ตัดสินใจ: จัดกลุ่มนักศึกษาแผนกเทคโนโลยีสารสนเทศตามเกรดเฉลี่ย (ต้องรันตัวอย่างที่ 7 ก่อน):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>DO $$
DECLARE
  r     RECORD;     -- ตัวแปรเก็บข้อมูล 1 แถว
  v_gpa NUMERIC;
BEGIN
  FOR r IN SELECT student_id, first_name FROM students WHERE dept_id = 1 ORDER BY student_id LOOP
    v_gpa := fn_calc_gpa(r.student_id);

    IF v_gpa &gt;= 3.50 THEN
      RAISE NOTICE '% %: GPA % → เกียรตินิยม', r.student_id, r.first_name, v_gpa;
    ELSIF v_gpa &lt; 2.00 THEN
      RAISE NOTICE '% %: GPA % → ต้องติดตามผลการเรียน', r.student_id, r.first_name, v_gpa;
    ELSE
      RAISE NOTICE '% %: GPA % → ปกติ', r.student_id, r.first_name, v_gpa;
    END IF;
  END LOOP;
END;
$$;</pre>
</div>
                <p><strong>ตัวอย่างที่ 10</strong> วนซ้ำด้วย <code class="inline-code">WHILE</code>: ฝากเงิน 1,000 บาท ดอกเบี้ยทบต้นร้อยละ 10 ต่อปี ต้องฝากกี่ปีจึงได้ 1,500 บาท:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>DO $$
DECLARE
  v_money NUMERIC := 1000;
  v_year  INT := 0;
BEGIN
  WHILE v_money &lt; 1500 LOOP
    v_year  := v_year + 1;
    v_money := ROUND(v_money * 1.10, 2);
    RAISE NOTICE 'ปีที่ %: % บาท', v_year, v_money;
  END LOOP;
END;
$$;</pre>
</div>
                <p style="font-size:0.9rem; color:#64748b;">💡 <strong>ข้อควรระวัง:</strong> ฐานข้อมูลทำงานกับข้อมูล "ทั้งชุด" ได้เร็วกว่าการวนทีละแถวมาก ถ้างานนั้นเขียนเป็น UPDATE หรือ SELECT คำสั่งเดียวได้ (เช่น <code class="inline-code">UPDATE students SET gpa = fn_calc_gpa(student_id)</code>) ให้ใช้คำสั่งเดียว ใช้การวนซ้ำเฉพาะเมื่อแต่ละแถวต้องตัดสินใจหรือทำงานต่างกันจริง ๆ</p>

                <!-- ===================== 4.4 ===================== -->
                <h4 class="topic-title" id="topic-4-4">เรื่องที่ 4.4: การสร้างและเรียกใช้ Stored Procedure</h4>
                <p>
                    <strong>Stored Procedure</strong> ใช้กับงานที่ "ลงมือทำ" เช่น เพิ่ม แก้ไข ลบข้อมูลหลายขั้นตอน โครงสร้างเหมือน Function แต่ <strong>ไม่มี RETURNS</strong> และเรียกใช้ด้วยคำสั่ง <code class="inline-code">CALL</code> นิยมตั้งชื่อขึ้นต้นด้วย <code class="inline-code">sp_</code>
                </p>
                <div class="syntax-box">CREATE [OR REPLACE] PROCEDURE ชื่อโพรซีเยอร์([IN | OUT | INOUT] ชื่อพารามิเตอร์ ชนิดข้อมูล, ...)
LANGUAGE plpgsql
AS $$
DECLARE
  ...
BEGIN
  คำสั่งต่าง ๆ ...
END;
$$;

CALL ชื่อโพรซีเยอร์(ค่า1, ค่า2, ...);        -- เรียกใช้</div>
                <p><strong>ตัวอย่างที่ 11</strong> Procedure แรก: ลงทะเบียนเรียน (แบบยังไม่ตรวจเงื่อนไข) แล้วเรียกใช้ด้วย CALL:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>DELETE FROM enrollments WHERE student_id = '6706' AND subject_id = 'DB301';  -- ล้างข้อมูลทดลองเดิม เพื่อให้รันซ้ำได้

CREATE OR REPLACE PROCEDURE sp_enroll(p_student_id VARCHAR, p_subject_id VARCHAR, p_semester VARCHAR)
LANGUAGE plpgsql
AS $$
BEGIN
  INSERT INTO enrollments (student_id, subject_id, semester)
  VALUES (p_student_id, p_subject_id, p_semester);

  RAISE NOTICE 'ลงทะเบียน % วิชา % ภาคเรียน % เรียบร้อย', p_student_id, p_subject_id, p_semester;
END;
$$;

CALL sp_enroll('6706', 'DB301', '1/2569');

SELECT * FROM enrollments WHERE student_id = '6706';</pre>
</div>
                <div class="observe">🔍 <strong>สังเกต:</strong> คำสั่ง CALL ไม่มีตารางผลลัพธ์ เพราะ Procedure ไม่ได้คืนค่า แต่ข้อมูลในตาราง enrollments เพิ่มขึ้นจริง 1 แถว (score เป็น NULL เพราะยังไม่มีคะแนน) และ <span style="color:#c2410c; font-weight:700;">⚙ sp_enroll()</span> ปรากฏในกรอบ "ฐานข้อมูลของคุณ"</div>
                <p><strong>ตัวอย่างที่ 12</strong> Procedure ใช้ในคำสั่ง SELECT ไม่ได้ และ Function ใช้กับ CALL ไม่ได้ (ลองแก้เป็น <code class="inline-code">CALL fn_grade(80);</code> แล้วกด Run จะได้ข้อความ <code class="inline-code">fn_grade(integer) is not a procedure</code>):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT sp_enroll('6707', 'DB301', '1/2569');</pre>
</div>

                <!-- ===================== 4.5 ===================== -->
                <h4 class="topic-title" id="topic-4-5">เรื่องที่ 4.5: การส่งผ่านพารามิเตอร์ IN, OUT และ INOUT</h4>
                <p>พารามิเตอร์ของ Procedure มี 3 รูปแบบตามทิศทางของข้อมูล ดังรูปที่ 4.3 ถ้าไม่ระบุจะเป็น <strong>IN</strong></p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit4-parameters.svg" alt="แผนภาพทิศทางของพารามิเตอร์ IN ส่งค่าจากผู้เรียกเข้า Procedure, OUT ส่งผลลัพธ์จาก Procedure กลับไปยังผู้เรียก และ INOUT ทั้งรับเข้าและส่งกลับ" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 4.3:</strong> ทิศทางของพารามิเตอร์ IN, OUT และ INOUT
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="14%">รูปแบบ</th><th>ความหมาย</th><th width="34%">ตัวอย่างการใช้</th></tr>
                    <tr><td><strong>IN</strong> (ค่าเริ่มต้น)</td><td>รับค่าเข้ามาเพื่อใช้ทำงาน ผู้เรียกส่งเป็นค่าคงที่หรือนิพจน์ได้</td><td>รหัสนักศึกษา รหัสแผนก จำนวนเงิน</td></tr>
                    <tr><td><strong>OUT</strong></td><td>ส่งผลลัพธ์กลับไปให้ผู้เรียก ใช้เมื่อต้องการส่งกลับ <strong>หลายค่า</strong> หรือส่งสถานะการทำงาน</td><td>จำนวนนักศึกษา ค่าเฉลี่ย ข้อความแจ้งผล</td></tr>
                    <tr><td><strong>INOUT</strong></td><td>รับค่าเข้ามา แก้ไข แล้วส่งค่าใหม่กลับในพารามิเตอร์เดิม</td><td>คะแนนที่บวกโบนัส ยอดเงินหลังหักภาษี</td></tr>
                </table>
                <p><strong>ตัวอย่างที่ 13</strong> พารามิเตอร์ OUT: ส่งกลับ 2 ค่าพร้อมกัน (จำนวนนักศึกษาและ GPA เฉลี่ยของแผนก) ใน PostgreSQL เมื่อ CALL ให้ใส่ <code class="inline-code">NULL</code> ในตำแหน่งของ OUT แล้วผลลัพธ์จะแสดงเป็นตาราง 1 แถว:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR REPLACE PROCEDURE sp_dept_stats(
  IN  p_dept_id INT,
  OUT p_count   INT,
  OUT p_avg_gpa NUMERIC
)
LANGUAGE plpgsql
AS $$
BEGIN
  SELECT COUNT(*), ROUND(AVG(gpa), 2)
    INTO p_count, p_avg_gpa
  FROM students
  WHERE dept_id = p_dept_id;
END;
$$;

CALL sp_dept_stats(1, NULL, NULL);
CALL sp_dept_stats(3, NULL, NULL);</pre>
</div>
                <p><strong>ตัวอย่างที่ 14</strong> รับค่า OUT ด้วยตัวแปร: เมื่อ Routine หนึ่งเรียกอีก Routine หนึ่ง ให้ส่ง <strong>ตัวแปร</strong> ไปรับค่าในตำแหน่งของ OUT (MySQL ใช้ตัวแปร <code class="inline-code">@ชื่อ</code> ในลักษณะเดียวกัน ดูในปฏิบัติการ):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>DO $$
DECLARE
  v_count INT;
  v_avg   NUMERIC;
BEGIN
  CALL sp_dept_stats(2, v_count, v_avg);
  RAISE NOTICE 'แผนกการบัญชีมีนักศึกษา % คน GPA เฉลี่ย %', v_count, v_avg;
END;
$$;</pre>
</div>
                <p><strong>ตัวอย่างที่ 15</strong> พารามิเตอร์ INOUT และค่าเริ่มต้น (DEFAULT): บวกคะแนนโบนัสแต่ไม่ให้เกิน 100 ถ้าไม่ส่งโบนัสมาจะใช้ 5 คะแนน และเรียกแบบระบุชื่อพารามิเตอร์ด้วย <code class="inline-code">=&gt;</code> ได้:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR REPLACE PROCEDURE sp_add_bonus(INOUT p_score INT, IN p_bonus INT DEFAULT 5)
LANGUAGE plpgsql
AS $$
BEGIN
  p_score := LEAST(p_score + p_bonus, 100);   -- LEAST = เลือกค่าที่น้อยที่สุด
END;
$$;

CALL sp_add_bonus(72);                             -- ใช้โบนัสเริ่มต้น 5  → 77
CALL sp_add_bonus(72, 10);                         -- → 82
CALL sp_add_bonus(98, 10);                         -- เกิน 100 จึงได้ 100
CALL sp_add_bonus(p_bonus =&gt; 3, p_score =&gt; 60);    -- ระบุชื่อพารามิเตอร์ → 63</pre>
</div>

                <!-- ===================== 4.6 ===================== -->
                <h4 class="topic-title" id="topic-4-6">เรื่องที่ 4.6: Function ต่างกับ Procedure อย่างไร และ Function ที่คืนค่าเป็นตาราง</h4>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit4-func-vs-proc.svg" alt="แผนภาพเปรียบเทียบ Function ที่รับค่า 82 แล้วคืนค่า 4 ภายในคำสั่ง SELECT กับ Stored Procedure ที่ถูกเรียกด้วย CALL แล้วทำ 3 ขั้นตอนกับตาราง" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 4.4:</strong> Function คำนวณแล้วคืนค่า ส่วน Stored Procedure ทำงานตามขั้นตอน
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="24%">คุณลักษณะ</th><th>Function</th><th>Stored Procedure</th></tr>
                    <tr><td><strong>ค่าที่ส่งกลับ</strong></td><td>บังคับต้อง RETURN (1 ค่า หรือ 1 ตาราง)</td><td>ไม่บังคับ ส่งกลับได้หลายค่าผ่าน OUT / INOUT</td></tr>
                    <tr><td><strong>การเรียกใช้</strong></td><td>ใช้ในนิพจน์: <code class="inline-code">SELECT fn(...)</code>, WHERE, ORDER BY, View</td><td>คำสั่งของตัวเอง: <code class="inline-code">CALL sp(...)</code></td></tr>
                    <tr><td><strong>พารามิเตอร์</strong></td><td>โดยทั่วไปใช้เฉพาะ IN (MySQL บังคับ IN เท่านั้น)</td><td>IN, OUT, INOUT</td></tr>
                    <tr><td><strong>การแก้ไขข้อมูล</strong></td><td>ไม่ควรทำ (ผู้ใช้ SELECT ไม่คาดว่าข้อมูลจะเปลี่ยน)</td><td>ทำได้ และเป็นงานหลัก</td></tr>
                    <tr><td><strong>COMMIT / ROLLBACK</strong></td><td>สั่งไม่ได้</td><td>สั่งได้</td></tr>
                    <tr><td><strong>เหมาะกับงาน</strong></td><td>สูตรคำนวณและการแปลงค่าที่ใช้ซ้ำ</td><td>กระบวนการทำงานหลายขั้นตอน</td></tr>
                </table>
                <p>
                    <strong>Function ที่คืนค่าเป็นตาราง</strong> (Table Function) ใช้ <code class="inline-code">RETURNS TABLE (...)</code> และเรียกใช้ในส่วน <code class="inline-code">FROM</code> เปรียบได้กับ <strong>"View ที่รับพารามิเตอร์ได้"</strong> ซึ่ง View ปกติทำไม่ได้ (PostgreSQL, SQL Server และ Oracle รองรับ ส่วน MySQL ไม่รองรับ) <strong>ตัวอย่างที่ 16</strong> (ต้องรันตัวอย่างที่ 6 ก่อน):
                </p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR REPLACE FUNCTION fn_students_in_dept(p_dept_id INT)
RETURNS TABLE (student_id VARCHAR, full_name VARCHAR, grade_point NUMERIC)
LANGUAGE sql
AS $$
  SELECT s.student_id, fn_full_name(s.first_name, s.last_name), s.gpa
  FROM students AS s
  WHERE s.dept_id = p_dept_id
  ORDER BY s.student_id;
$$;

SELECT * FROM fn_students_in_dept(1);
SELECT * FROM fn_students_in_dept(3) WHERE grade_point &gt;= 3.00;</pre>
</div>

                <!-- ===================== 4.7 ===================== -->
                <h4 class="topic-title" id="topic-4-7">เรื่องที่ 4.7: การจัดการข้อผิดพลาด และการทำงานแบบ "ทั้งหมดหรือไม่ทำเลย"</h4>
                <p>
                    Procedure ในตัวอย่างที่ 11 ยังรับข้อมูลผิด ๆ ได้ เช่น ลงทะเบียนให้นักศึกษาที่พักการเรียน Procedure ที่ดีต้อง <strong>ตรวจเงื่อนไขให้ครบก่อนบันทึก</strong> และเมื่อพบข้อผิดพลาดให้แจ้งด้วย <code class="inline-code">RAISE EXCEPTION</code> ซึ่งจะหยุดการทำงานทันทีและส่งข้อความกลับไปยังผู้เรียก ดังรูปที่ 4.5
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit4-flow.svg" alt="ผังงานของ sp_enroll ตรวจว่าพบนักศึกษา ตรวจสถานะกำลังศึกษา ตรวจรายวิชาและการลงทะเบียนซ้ำ ถ้าไม่ผ่านจะ RAISE EXCEPTION ถ้าผ่านทุกข้อจึง INSERT" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 4.5:</strong> ผังการทำงานของ sp_enroll ที่ตรวจเงื่อนไขก่อนบันทึก
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p><strong>ตัวอย่างที่ 17</strong> ปรับปรุง <code class="inline-code">sp_enroll</code> ให้ตรวจเงื่อนไขตามรูปที่ 4.5 (<code class="inline-code">FOUND</code> เป็นตัวแปรพิเศษ บอกว่าคำสั่ง SELECT INTO ล่าสุดพบข้อมูลหรือไม่) แล้วทดสอบลงทะเบียนซ้ำ:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR REPLACE PROCEDURE sp_enroll(p_student_id VARCHAR, p_subject_id VARCHAR, p_semester VARCHAR)
LANGUAGE plpgsql
AS $$
DECLARE
  v_status VARCHAR;
BEGIN
  -- 1) ตรวจว่ามีนักศึกษาคนนี้ และยังกำลังศึกษาอยู่
  SELECT status INTO v_status FROM students WHERE student_id = p_student_id;
  IF NOT FOUND THEN
    RAISE EXCEPTION 'ไม่พบนักศึกษารหัส %', p_student_id;
  END IF;
  IF v_status &lt;&gt; 'กำลังศึกษา' THEN
    RAISE EXCEPTION 'นักศึกษา % ลงทะเบียนไม่ได้ (สถานะ: %)', p_student_id, v_status;
  END IF;

  -- 2) ตรวจว่ามีรายวิชานี้
  IF NOT EXISTS (SELECT 1 FROM subjects WHERE subject_id = p_subject_id) THEN
    RAISE EXCEPTION 'ไม่พบรายวิชา %', p_subject_id;
  END IF;

  -- 3) ตรวจว่ายังไม่เคยลงทะเบียนวิชานี้ในภาคเรียนนี้
  IF EXISTS (SELECT 1 FROM enrollments
             WHERE student_id = p_student_id AND subject_id = p_subject_id AND semester = p_semester) THEN
    RAISE EXCEPTION 'นักศึกษา % ลงทะเบียนวิชา % ภาคเรียน % ไปแล้ว', p_student_id, p_subject_id, p_semester;
  END IF;

  -- 4) ผ่านทุกเงื่อนไข จึงบันทึก
  INSERT INTO enrollments (student_id, subject_id, semester)
  VALUES (p_student_id, p_subject_id, p_semester);
  RAISE NOTICE 'ลงทะเบียน % วิชา % เรียบร้อย', p_student_id, p_subject_id;
END;
$$;

DELETE FROM enrollments WHERE student_id = '6707' AND subject_id = 'WEB302';  -- ล้างข้อมูลทดลองเดิม
CALL sp_enroll('6707', 'WEB302', '1/2569');   -- ครั้งแรก: สำเร็จ
CALL sp_enroll('6707', 'WEB302', '1/2569');   -- ครั้งที่สอง: ถูกปฏิเสธ</pre>
</div>
                <p><strong>ตัวอย่างที่ 18</strong> ทดสอบกรณีผิดพลาดอื่น: นักศึกษา 6705 มีสถานะพักการเรียน (ลองแก้รหัสเป็น <code class="inline-code">'9999'</code> หรือแก้รหัสวิชาเป็น <code class="inline-code">'XX999'</code> แล้วกด Run เพื่อดูข้อความแต่ละกรณี):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CALL sp_enroll('6705', 'DB301', '1/2569');</pre>
</div>
                <div class="observe">🔍 <strong>สังเกต:</strong> ข้อความผิดพลาดเป็นภาษาที่ผู้ใช้เข้าใจ พร้อมรหัส <code class="inline-code">SQLSTATE P0001</code> (ข้อผิดพลาดที่ Routine แจ้งเอง) และบรรทัด "ตำแหน่ง" บอกชื่อ Procedure กับเลขบรรทัดที่ RAISE โปรแกรมฝั่งเว็บสามารถนำข้อความนี้ไปแสดงให้ผู้ใช้ได้ทันที</div>
                <p>
                    <strong>การทำงานแบบ "ทั้งหมดหรือไม่ทำเลย" (Atomicity):</strong> งานที่ต้องแก้ไขข้อมูลหลายตาราง ถ้าทำสำเร็จเพียงบางขั้นจะเกิดข้อมูลที่ขัดแย้งกัน <strong>ตัวอย่างที่ 19</strong> Procedure แก้คะแนนที่ต้อง (1) บันทึกประวัติลง <code class="inline-code">score_log</code> และ (2) แก้คะแนนใน <code class="inline-code">enrollments</code> ทุกครั้ง:
                </p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR REPLACE PROCEDURE sp_update_score(
  p_student_id VARCHAR, p_subject_id VARCHAR, p_new_score INT, p_changed_by VARCHAR
)
LANGUAGE plpgsql
AS $$
DECLARE
  v_old_score INT;
BEGIN
  SELECT score INTO v_old_score
  FROM enrollments
  WHERE student_id = p_student_id AND subject_id = p_subject_id;
  IF NOT FOUND THEN
    RAISE EXCEPTION 'ไม่พบการลงทะเบียนของ % วิชา %', p_student_id, p_subject_id;
  END IF;

  -- ขั้นที่ 1: บันทึกประวัติ
  INSERT INTO score_log (student_id, subject_id, old_score, new_score, changed_by)
  VALUES (p_student_id, p_subject_id, v_old_score, p_new_score, p_changed_by);

  -- ขั้นที่ 2: แก้คะแนน (ตาราง enrollments มี CHECK ให้คะแนนอยู่ระหว่าง 0-100)
  UPDATE enrollments SET score = p_new_score
  WHERE student_id = p_student_id AND subject_id = p_subject_id;
END;
$$;

CALL sp_update_score('6703', 'DB301', 52, 'อ.สมพร');

SELECT student_id, subject_id, score, fn_grade(score) AS grade FROM enrollments WHERE student_id = '6703';
SELECT log_id, student_id, subject_id, old_score, new_score, changed_by FROM score_log;</pre>
</div>
                <p><strong>ตัวอย่างที่ 20</strong> ส่งคะแนน 150 ซึ่งผิดเงื่อนไข CHECK: ขั้นที่ 1 (บันทึกประวัติ) ทำสำเร็จไปแล้ว แต่ขั้นที่ 2 ผิดพลาด:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CALL sp_update_score('6703', 'DB301', 150, 'อ.สมพร');</pre>
</div>
                <p><strong>ตัวอย่างที่ 21</strong> ตรวจสอบหลังเกิดข้อผิดพลาด: คะแนนยังเป็นค่าเดิม และ <strong>ไม่มีประวัติ "52 → 150" ค้างอยู่</strong> ใน score_log:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT student_id, subject_id, score FROM enrollments WHERE student_id = '6703' AND subject_id = 'DB301';
SELECT log_id, student_id, subject_id, old_score, new_score, changed_by FROM score_log;</pre>
</div>
                <div class="observe">🔍 <strong>สังเกต:</strong> เมื่อขั้นที่ 2 ผิดพลาด ฐานข้อมูลยกเลิก (ROLLBACK) ขั้นที่ 1 ให้ด้วย เพราะ PostgreSQL ถือว่าการ CALL หนึ่งครั้งเป็นงานเดียวกัน <strong>ข้อควรระวัง:</strong> MySQL ไม่ได้ทำเช่นนี้ให้อัตโนมัติ ถ้าไม่เขียน <code class="inline-code">START TRANSACTION</code> และตัวดักข้อผิดพลาดเอง ประวัติที่ผิดจะค้างอยู่ในตาราง ซึ่งจะได้ทดลองในปฏิบัติการขั้นตอนที่ 4 (เรื่อง Transaction จะเรียนละเอียดในหน่วยที่ 6)</div>
                <p>
                    <strong>การดักข้อผิดพลาดด้วย EXCEPTION:</strong> เพิ่มส่วน <code class="inline-code">EXCEPTION WHEN ... THEN</code> ก่อน END เพื่อจัดการข้อผิดพลาดเองแทนที่จะปล่อยให้ผู้เรียกได้รับ Error <strong>ตัวอย่างที่ 22</strong> Procedure ที่ไม่เกิด Error เลย แต่รายงานผลผ่านพารามิเตอร์ OUT (<code class="inline-code">SQLERRM</code> คือข้อความของข้อผิดพลาดที่ดักได้):
                </p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR REPLACE PROCEDURE sp_try_update_score(
  IN  p_student_id VARCHAR, IN p_subject_id VARCHAR, IN p_new_score INT, IN p_changed_by VARCHAR,
  OUT p_ok BOOLEAN, OUT p_message VARCHAR
)
LANGUAGE plpgsql
AS $$
BEGIN
  CALL sp_update_score(p_student_id, p_subject_id, p_new_score, p_changed_by);
  p_ok := true;
  p_message := 'แก้คะแนนเรียบร้อย';
EXCEPTION
  WHEN check_violation THEN            -- ผิดเงื่อนไข CHECK ของตาราง
    p_ok := false;
    p_message := 'คะแนนต้องอยู่ระหว่าง 0 ถึง 100';
  WHEN OTHERS THEN                     -- ข้อผิดพลาดอื่นทั้งหมด
    p_ok := false;
    p_message := 'ผิดพลาด: ' || SQLERRM;
END;
$$;

CALL sp_try_update_score('6703', 'DB301', 150, 'อ.สมพร', NULL, NULL);
CALL sp_try_update_score('6703', 'XX999', 60, 'อ.สมพร', NULL, NULL);
CALL sp_try_update_score('6703', 'DB301', 60, 'อ.สมพร', NULL, NULL);</pre>
</div>

                <!-- ===================== 4.8 ===================== -->
                <h4 class="topic-title" id="topic-4-8">เรื่องที่ 4.8: Routine กับความมั่นคงปลอดภัย (GRANT EXECUTE)</h4>
                <p>
                    ในหน่วยที่ 3 เราให้สิทธิ์ผู้ใช้ <strong>อ่าน</strong> ข้อมูลผ่าน View โดยไม่ให้สิทธิ์ตารางจริง Stored Procedure ใช้หลักการเดียวกันกับการ <strong>แก้ไข</strong> ข้อมูล คือ ไม่ให้สิทธิ์ UPDATE ตาราง แต่ให้สิทธิ์ <code class="inline-code">EXECUTE</code> (เรียกใช้) Procedure ผู้ใช้จึงแก้ข้อมูลได้เฉพาะตามวิธีที่ Procedure กำหนด เช่น ครูแก้คะแนนได้แต่ <strong>ต้องถูกบันทึกประวัติทุกครั้ง</strong> ดังรูปที่ 4.6
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit4-security.svg" alt="แผนภาพผู้ใช้ teacher เรียก sp_update_score ได้เพราะมีสิทธิ์ EXECUTE และ Procedure แก้ตารางด้วยสิทธิ์ของเจ้าของ แต่ teacher สั่ง UPDATE ตาราง enrollments โดยตรงไม่ได้" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 4.6:</strong> ให้สิทธิ์เรียกใช้ Procedure แทนการให้สิทธิ์ตารางจริง
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <div class="syntax-box">GRANT EXECUTE ON PROCEDURE ชื่อโพรซีเยอร์ TO ผู้ใช้หรือบทบาท;     -- ให้สิทธิ์เรียกใช้ (FUNCTION ก็ใช้รูปแบบเดียวกัน)
REVOKE EXECUTE ON PROCEDURE ชื่อโพรซีเยอร์ FROM ผู้ใช้หรือบทบาท;  -- ถอนสิทธิ์
ALTER PROCEDURE ชื่อโพรซีเยอร์ SECURITY DEFINER;                -- ให้ทำงานด้วยสิทธิ์ของ "เจ้าของ" Routine</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="24%">รูปแบบ</th><th>Routine ทำงานด้วยสิทธิ์ของใคร</th><th width="30%">ค่าเริ่มต้นของ</th></tr>
                    <tr><td><strong>SECURITY INVOKER</strong></td><td>ผู้เรียกใช้ (ผู้เรียกต้องมีสิทธิ์ตารางที่ Routine ใช้ด้วย)</td><td>PostgreSQL</td></tr>
                    <tr><td><strong>SECURITY DEFINER</strong></td><td>เจ้าของ Routine (ผู้เรียกไม่ต้องมีสิทธิ์ตาราง)</td><td>MySQL, MariaDB (<code class="inline-code">SQL SECURITY DEFINER</code>)</td></tr>
                </table>
                <p><strong>ตัวอย่างที่ 23</strong> ให้สิทธิ์ EXECUTE แก่บทบาท <code class="inline-code">teacher</code> แล้วทดสอบ (PostgreSQL ให้สิทธิ์ EXECUTE แก่ทุกคนเป็นค่าเริ่มต้น จึงต้อง <code class="inline-code">REVOKE ... FROM PUBLIC</code> ก่อน) ต้องรันตัวอย่างที่ 19 ก่อน:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>REVOKE ALL ON PROCEDURE sp_update_score FROM PUBLIC;
GRANT EXECUTE ON PROCEDURE sp_update_score TO teacher;

SET ROLE teacher;                 -- จำลองการเข้าสู่ระบบเป็นครู
SELECT current_user;
CALL sp_update_score('6703', 'DB301', 55, 'teacher');</pre>
</div>
                <div class="observe">🔍 <strong>สังเกต:</strong> teacher มีสิทธิ์เรียก Procedure แล้ว แต่ยังได้ <code class="inline-code">permission denied for table enrollments</code> เพราะ Procedure ของ PostgreSQL เป็นแบบ <strong>INVOKER</strong> โดยค่าเริ่มต้น จึงใช้สิทธิ์ของ teacher ซึ่งไม่มีสิทธิ์ตารางใดเลย</div>
                <p><strong>ตัวอย่างที่ 24</strong> เปลี่ยนเป็น <code class="inline-code">SECURITY DEFINER</code> แล้วทดสอบอีกครั้ง จากนั้นให้ teacher ลองแก้คะแนนในตารางโดยตรง (<code class="inline-code">SET search_path</code> เป็นข้อปฏิบัติด้านความปลอดภัยของ PostgreSQL ป้องกันไม่ให้ Routine ถูกหลอกให้ใช้ตารางชื่อเดียวกันใน Schema อื่น):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ALTER PROCEDURE sp_update_score SECURITY DEFINER SET search_path = public;

SET ROLE teacher;
CALL sp_update_score('6703', 'DB301', 55, 'teacher');                -- ผ่าน Procedure: ได้
UPDATE enrollments SET score = 100 WHERE student_id = '6703';        -- แก้ตารางโดยตรง: ไม่ได้</pre>
</div>
                <p><strong>ตัวอย่างที่ 25</strong> บทบาทที่ไม่ได้รับสิทธิ์ EXECUTE เรียก Procedure ไม่ได้ และตรวจสอบประวัติว่าการแก้คะแนนของ teacher ถูกบันทึกไว้:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT log_id, student_id, subject_id, old_score, new_score, changed_by FROM score_log ORDER BY log_id;

SET ROLE web_portal;
CALL sp_update_score('6703', 'DB301', 100, 'web_portal');</pre>
</div>
                <div class="observe">🔍 <strong>สังเกต:</strong> teacher แก้คะแนนได้เฉพาะผ่าน Procedure ซึ่งบันทึกประวัติเสมอ แก้ตารางตรง ๆ ไม่ได้ (<code class="inline-code">permission denied for table enrollments</code>) ส่วน web_portal เรียก Procedure ไม่ได้เลย (<code class="inline-code">permission denied for procedure sp_update_score</code>) ในระบบจริงไม่ควรรับชื่อผู้แก้ไขเป็นพารามิเตอร์ (ผู้เรียกอาจใส่ชื่อคนอื่น) แต่ควรใช้ชื่อผู้ใช้ที่ล็อกอินจริงจากระบบ</div>
                <p>
                    <strong>Routine กับ SQL Injection:</strong> ช่องโหว่ SQL Injection เกิดจากการนำข้อความที่ผู้ใช้พิมพ์มา <strong>ต่อเป็นส่วนหนึ่งของคำสั่ง SQL</strong> เมื่อโปรแกรมเรียก <code class="inline-code">CALL sp_enroll(?, ?, ?)</code> แล้วส่งค่าเป็นพารามิเตอร์ ค่าที่ผู้ใช้พิมพ์จะถูกมองเป็น "ข้อมูล" เสมอ ไม่มีทางกลายเป็นคำสั่ง แต่การป้องกันนี้จะหมดไปทันทีถ้า (1) โปรแกรมต่อข้อความเป็นคำสั่ง CALL เอง เช่น <code class="inline-code">"CALL sp_enroll('" + รหัส + "')"</code> หรือ (2) ภายใน Routine สร้างคำสั่ง SQL จากการต่อข้อความ (Dynamic SQL ด้วย <code class="inline-code">EXECUTE</code> หรือ <code class="inline-code">PREPARE</code>)
                </p>

                <!-- ===================== 4.9 ===================== -->
                <h4 class="topic-title" id="topic-4-9">เรื่องที่ 4.9: การดูรายการ แก้ไข และลบ Routine</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="38%">คำสั่ง (PostgreSQL)</th><th>ความหมาย</th></tr>
                    <tr><td><code class="inline-code">CREATE OR REPLACE FUNCTION / PROCEDURE</code></td><td>แก้ไขเนื้อหาของ Routine (ชื่อและชนิดพารามิเตอร์ต้องเหมือนเดิม สิทธิ์ที่ GRANT ไว้ยังอยู่)</td></tr>
                    <tr><td><code class="inline-code">ALTER FUNCTION ... RENAME TO ...</code></td><td>เปลี่ยนชื่อ (ALTER ใช้เปลี่ยนชื่อ เจ้าของ และคุณสมบัติ เช่น SECURITY DEFINER ไม่ได้ใช้แก้เนื้อหา)</td></tr>
                    <tr><td><code class="inline-code">DROP FUNCTION / PROCEDURE [IF EXISTS] ชื่อ</code></td><td>ลบ Routine (ถ้ามีหลายตัวชื่อเดียวกันต้องระบุชนิดพารามิเตอร์ เช่น <code class="inline-code">DROP FUNCTION fn_grade(INT)</code>)</td></tr>
                    <tr><td><code class="inline-code">information_schema.routines</code></td><td>ดูรายการ Routine ทั้งหมด (มาตรฐาน SQL ใช้ได้ทั้ง MySQL และ PostgreSQL)</td></tr>
                    <tr><td><code class="inline-code">pg_get_functiondef('ชื่อ'::regproc)</code></td><td>ดูคำสั่งที่ใช้สร้าง Routine (MySQL ใช้ <code class="inline-code">SHOW CREATE PROCEDURE ชื่อ</code>)</td></tr>
                </table>
                <p><strong>ตัวอย่างที่ 26</strong> ดูรายการ Routine ทั้งหมดที่สร้างไว้ พร้อมชนิดของค่าที่ส่งกลับและรูปแบบความปลอดภัย:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT routine_name, routine_type, data_type AS returns, security_type
FROM information_schema.routines
WHERE routine_schema = 'public'
ORDER BY routine_type, routine_name;</pre>
</div>
                <p><strong>ตัวอย่างที่ 27</strong> ดูคำสั่งที่ใช้สร้าง Function (ใช้ตรวจว่าเกณฑ์ที่ใช้งานอยู่จริงคืออะไร):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT pg_get_functiondef('fn_grade'::regproc) AS definition;</pre>
</div>
                <p><strong>ตัวอย่างที่ 28</strong> ลบ Function ที่มี View ใช้งานอยู่ จะถูกป้องกันไว้:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR REPLACE VIEW v_grade_list AS
SELECT student_id, subject_id, fn_grade(score) AS grade FROM enrollments;

DROP FUNCTION fn_grade;</pre>
</div>
                <div class="observe">🔍 <strong>สังเกต:</strong> PostgreSQL ไม่ยอมให้ลบเพราะ View <code class="inline-code">v_grade_list</code> (และ <code class="inline-code">v_transcript</code>) อ้างถึง Function นี้ แต่ <strong>ไม่ได้ตรวจ</strong> Routine อื่นที่เรียกใช้ภายในเนื้อหา (เช่น <code class="inline-code">fn_calc_gpa</code> ที่เรียก <code class="inline-code">fn_grade</code>) ถ้าลบสำเร็จ Routine เหล่านั้นจะเกิด Error ตอนถูกเรียกใช้ จึงต้องตรวจสอบก่อนลบเสมอ</div>
                <p><strong>ตัวอย่างที่ 29</strong> สร้างและลบ Routine ที่ไม่ได้ใช้: <code class="inline-code">IF EXISTS</code> ทำให้ไม่เกิด Error เมื่อไม่มี Routine ชื่อนั้น (จะแจ้งเป็น NOTICE แทน):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR REPLACE FUNCTION fn_temp() RETURNS INT LANGUAGE sql AS $$ SELECT 1 $$;
SELECT fn_temp();

DROP FUNCTION fn_temp;
DROP FUNCTION IF EXISTS fn_temp;
DROP PROCEDURE IF EXISTS sp_not_exists;</pre>
</div>
                <p class="w3-ref">📚 อ่านเพิ่มเติม: <a href="https://www.postgresql.org/docs/18/sql-createfunction.html" target="_blank" rel="noopener">PostgreSQL 18 — CREATE FUNCTION</a> · <a href="https://www.postgresql.org/docs/18/sql-createprocedure.html" target="_blank" rel="noopener">CREATE PROCEDURE</a> · <a href="https://www.postgresql.org/docs/18/plpgsql-control-structures.html" target="_blank" rel="noopener">PL/pgSQL Control Structures</a> · <a href="https://www.postgresql.org/docs/18/plpgsql-errors-and-messages.html" target="_blank" rel="noopener">Errors and Messages</a></p>

                <!-- ===================== 4.10 ===================== -->
                <h4 class="topic-title" id="topic-4-10">เรื่องที่ 4.10: เปรียบเทียบ Routine ในระบบฐานข้อมูลต่าง ๆ</h4>
                <p>แนวคิดของ Function และ Procedure เหมือนกันทุกระบบ แต่ <strong>ภาษาที่ใช้เขียนต่างกันมากกว่า View</strong> ตารางนี้สรุปจากการทดลองจริงในปฏิบัติการ (MySQL 8.4, PostgreSQL 18, SQL Server 2025) และเอกสารทางการ (MariaDB, Oracle):</p>
                <div class="table-scroll">
                <table class="grading-table wide" style="margin: 15px 0;">
                    <tr><th width="16%">หัวข้อ</th><th>MySQL / MariaDB</th><th>PostgreSQL</th><th>SQL Server</th><th>Oracle</th></tr>
                    <tr><td>ชื่อภาษา</td><td>SQL/PSM (Stored Program)</td><td>PL/pgSQL (และ SQL, Python ฯลฯ)</td><td>T-SQL</td><td>PL/SQL</td></tr>
                    <tr><td>ตัวครอบเนื้อหา</td><td><code class="inline-code">DELIMITER $$</code> ... <code class="inline-code">END $$</code></td><td><code class="inline-code">AS $$ ... $$</code></td><td><code class="inline-code">AS BEGIN ... END</code> แล้วตามด้วย <code class="inline-code">GO</code></td><td><code class="inline-code">IS BEGIN ... END;</code> แล้วตามด้วย <code class="inline-code">/</code></td></tr>
                    <tr><td>สร้างหรือแทนที่</td><td>MySQL: ต้อง <code class="inline-code">DROP ... IF EXISTS</code> ก่อน<br>MariaDB: <code class="inline-code">CREATE OR REPLACE</code></td><td><code class="inline-code">CREATE OR REPLACE</code></td><td><code class="inline-code">CREATE OR ALTER</code></td><td><code class="inline-code">CREATE OR REPLACE</code></td></tr>
                    <tr><td>พารามิเตอร์</td><td><code class="inline-code">IN p INT</code>, <code class="inline-code">OUT</code>, <code class="inline-code">INOUT</code> (Function ใช้ได้เฉพาะ IN)</td><td><code class="inline-code">IN</code>, <code class="inline-code">OUT</code>, <code class="inline-code">INOUT</code> มีค่า DEFAULT ได้</td><td><code class="inline-code">@p INT</code>, <code class="inline-code">@p INT OUTPUT</code></td><td><code class="inline-code">p IN NUMBER</code>, <code class="inline-code">OUT</code>, <code class="inline-code">IN OUT</code></td></tr>
                    <tr><td>ตัวแปร</td><td><code class="inline-code">DECLARE v INT;</code> (หลัง BEGIN)<br><code class="inline-code">SET v = 1;</code></td><td><code class="inline-code">DECLARE v INT;</code> (ก่อน BEGIN)<br><code class="inline-code">v := 1;</code></td><td><code class="inline-code">DECLARE @v INT;</code><br><code class="inline-code">SET @v = 1;</code></td><td><code class="inline-code">v NUMBER;</code> (ก่อน BEGIN)<br><code class="inline-code">v := 1;</code></td></tr>
                    <tr><td>เงื่อนไข</td><td><code class="inline-code">IF ... ELSEIF ... END IF;</code></td><td><code class="inline-code">IF ... ELSIF ... END IF;</code></td><td><code class="inline-code">IF ... ELSE IF ...</code> (ใช้ BEGIN END ครอบ)</td><td><code class="inline-code">IF ... ELSIF ... END IF;</code></td></tr>
                    <tr><td>เรียก Procedure</td><td><code class="inline-code">CALL sp(1, @out);</code></td><td><code class="inline-code">CALL sp(1, NULL);</code></td><td><code class="inline-code">EXEC sp 1, @out OUTPUT;</code></td><td><code class="inline-code">EXEC sp(1, :out);</code> หรือ <code class="inline-code">BEGIN sp(...); END;</code></td></tr>
                    <tr><td>แจ้งข้อผิดพลาด</td><td><code class="inline-code">SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = '...';</code></td><td><code class="inline-code">RAISE EXCEPTION '...';</code></td><td><code class="inline-code">THROW 50001, N'...', 1;</code></td><td><code class="inline-code">RAISE_APPLICATION_ERROR(-20001, '...');</code></td></tr>
                    <tr><td>ดักข้อผิดพลาด</td><td><code class="inline-code">DECLARE EXIT HANDLER FOR SQLEXCEPTION ...</code></td><td><code class="inline-code">EXCEPTION WHEN ... THEN</code></td><td><code class="inline-code">BEGIN TRY ... END TRY BEGIN CATCH ... END CATCH</code></td><td><code class="inline-code">EXCEPTION WHEN ... THEN</code></td></tr>
                    <tr><td>Function คืนค่าเป็นตาราง</td><td>✖</td><td>✔ <code class="inline-code">RETURNS TABLE</code></td><td>✔ Table-Valued Function</td><td>✔ Pipelined Function</td></tr>
                    <tr><td>สิทธิ์เริ่มต้นของ Routine</td><td>DEFINER (<code class="inline-code">SQL SECURITY</code>)</td><td>INVOKER (<code class="inline-code">SECURITY DEFINER</code> ถ้าต้องการ)</td><td>ผู้เรียก + Ownership Chaining (<code class="inline-code">EXECUTE AS</code>)</td><td>DEFINER (<code class="inline-code">AUTHID CURRENT_USER</code> ถ้าต้องการ)</td></tr>
                    <tr><td>หลาย Routine ชื่อเดียวกัน (Overloading)</td><td>✖</td><td>✔ (ต่างกันที่พารามิเตอร์)</td><td>✖</td><td>✔ (ภายใน Package)</td></tr>
                    <tr><td>ข้อกำหนดพิเศษของ Function</td><td>ต้องระบุ <code class="inline-code">DETERMINISTIC</code>, <code class="inline-code">NO SQL</code> หรือ <code class="inline-code">READS SQL DATA</code> (ERROR 1418)</td><td>ระบุ <code class="inline-code">IMMUTABLE</code> / <code class="inline-code">STABLE</code> / <code class="inline-code">VOLATILE</code> ได้ (ไม่บังคับ)</td><td>ต้องเรียกพร้อมชื่อ Schema เช่น <code class="inline-code">dbo.fn_grade()</code></td><td>-</td></tr>
                </table>
                </div>
                <p>Function เดียวกัน (<code class="inline-code">fn_grade</code>) ใน 3 ระบบ (ทุกชุดผ่านการรันจริงในปฏิบัติการท้ายหน่วย):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">MySQL / MariaDB</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>DELIMITER $$
CREATE FUNCTION fn_grade(p_score INT)
RETURNS INT
DETERMINISTIC
BEGIN
  IF p_score &gt;= 80 THEN
    RETURN 4;
  ELSEIF p_score &gt;= 70 THEN
    RETURN 3;
  ELSEIF p_score &gt;= 60 THEN
    RETURN 2;
  ELSEIF p_score &gt;= 50 THEN
    RETURN 1;
  ELSE
    RETURN 0;
  END IF;
END $$
DELIMITER ;

SELECT fn_grade(82);</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PostgreSQL (PL/pgSQL)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR REPLACE FUNCTION fn_grade(p_score INT)
RETURNS INT
LANGUAGE plpgsql
IMMUTABLE
AS $$
BEGIN
  IF p_score &gt;= 80 THEN
    RETURN 4;
  ELSIF p_score &gt;= 70 THEN
    RETURN 3;
  ELSIF p_score &gt;= 60 THEN
    RETURN 2;
  ELSIF p_score &gt;= 50 THEN
    RETURN 1;
  ELSE
    RETURN 0;
  END IF;
END;
$$;

SELECT fn_grade(82);</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">SQL Server (T-SQL)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR ALTER FUNCTION dbo.fn_grade(@score INT)
RETURNS INT
AS
BEGIN
  RETURN CASE WHEN @score &gt;= 80 THEN 4
              WHEN @score &gt;= 70 THEN 3
              WHEN @score &gt;= 60 THEN 2
              WHEN @score &gt;= 50 THEN 1
              ELSE 0 END;
END;
GO

SELECT dbo.fn_grade(82);</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="26%">คุณสมบัติของ Function</th><th>ความหมาย</th><th width="26%">ตัวอย่าง</th></tr>
                    <tr><td><code class="inline-code">IMMUTABLE</code> (PostgreSQL)<br><code class="inline-code">DETERMINISTIC</code> (MySQL)</td><td>ค่าเข้าเหมือนเดิม ได้ผลเหมือนเดิมเสมอ และไม่อ่านข้อมูลจากตาราง ฐานข้อมูลนำไปใช้เพิ่มความเร็วได้ (เช่น สร้าง Index จากผลของ Function)</td><td><code class="inline-code">fn_grade(score)</code></td></tr>
                    <tr><td><code class="inline-code">STABLE</code> (PostgreSQL)<br><code class="inline-code">READS SQL DATA</code> (MySQL)</td><td>อ่านข้อมูลจากตาราง ผลลัพธ์จึงเปลี่ยนได้เมื่อข้อมูลเปลี่ยน แต่ไม่แก้ไขข้อมูล</td><td><code class="inline-code">fn_calc_gpa(student_id)</code></td></tr>
                    <tr><td><code class="inline-code">VOLATILE</code> (PostgreSQL ค่าเริ่มต้น)<br><code class="inline-code">MODIFIES SQL DATA</code> (MySQL)</td><td>ผลลัพธ์เปลี่ยนได้ทุกครั้งที่เรียก หรือมีการแก้ไขข้อมูล</td><td><code class="inline-code">random()</code>, <code class="inline-code">now()</code></td></tr>
                </table>
                <p><strong>ฐานข้อมูลแบบ NoSQL และระบบอื่น:</strong></p>
                <div class="table-scroll">
                <table class="grading-table wide" style="margin: 15px 0;">
                    <tr><th width="15%">ระบบ</th><th width="45%">สิ่งที่ใช้แทน Stored Routine</th><th>ตัวอย่าง</th></tr>
                    <tr><td>SQLite</td><td><strong>ไม่มี Stored Procedure</strong> (ฐานข้อมูลฝังอยู่ในโปรแกรม) แต่ให้โปรแกรมลงทะเบียนฟังก์ชันของตนเองเข้าไปใช้ในคำสั่ง SQL ได้</td><td>PHP: <code class="inline-code">$pdo-&gt;sqliteCreateFunction('fn_grade', ...)</code></td></tr>
                    <tr><td>MongoDB</td><td><strong>ไม่มี Stored Procedure</strong> ตรรกะอยู่ในโปรแกรม ใช้ Multi-Document Transaction เมื่อต้องแก้หลายเอกสารพร้อมกัน และใช้ JavaScript ใน Aggregation ได้ด้วย <code class="inline-code">$function</code></td><td><code class="inline-code">session.withTransaction(async () =&gt; { ... })</code></td></tr>
                    <tr><td>Redis</td><td><strong>Lua Script</strong> และ <strong>Redis Functions</strong> (ตั้งแต่ 7.0) ทำงานหลายคำสั่งแบบ Atomic ภายในเซิร์ฟเวอร์</td><td><code class="inline-code">EVAL "return redis.call('INCR', KEYS[1])" 1 counter</code></td></tr>
                    <tr><td>Firebase Firestore</td><td><strong>Cloud Functions</strong> (โค้ด JavaScript / TypeScript ที่ทำงานบนเซิร์ฟเวอร์ของ Google) ทำหน้าที่แทน Procedure และ Trigger</td><td><code class="inline-code">onCall((request) =&gt; { ... })</code></td></tr>
                    <tr><td>ClickHouse</td><td>มีเฉพาะ <strong>Function จากนิพจน์</strong> (SQL UDF) ไม่มี Stored Procedure</td><td><code class="inline-code">CREATE FUNCTION fn_double AS (x) -&gt; x * 2</code></td></tr>
                </table>
                </div>
                <p class="w3-ref">📚 แหล่งอ้างอิง: <a href="https://dev.mysql.com/doc/refman/8.4/en/create-procedure.html" target="_blank" rel="noopener">MySQL 8.4 CREATE PROCEDURE and CREATE FUNCTION</a> · <a href="https://mariadb.com/kb/en/stored-procedures/" target="_blank" rel="noopener">MariaDB Stored Procedures</a> · <a href="https://www.postgresql.org/docs/18/plpgsql.html" target="_blank" rel="noopener">PostgreSQL PL/pgSQL</a> · <a href="https://learn.microsoft.com/sql/t-sql/statements/create-procedure-transact-sql" target="_blank" rel="noopener">SQL Server CREATE PROCEDURE</a> · <a href="https://docs.oracle.com/en/database/oracle/oracle-database/23/lnpls/" target="_blank" rel="noopener">Oracle PL/SQL Language Reference</a> · <a href="https://www.mongodb.com/docs/manual/core/transactions/" target="_blank" rel="noopener">MongoDB Transactions</a> · <a href="https://redis.io/docs/latest/develop/programmability/" target="_blank" rel="noopener">Redis Programmability</a> · <a href="https://firebase.google.com/docs/functions" target="_blank" rel="noopener">Cloud Functions for Firebase</a></p>
            </section>

            <section class="lesson-section" id="playground">
                <h3>✍️ SQL Playground: ทดลองเขียนเอง</h3>
                <p>ลบโค้ดในกล่องแล้วเขียน Function หรือ Procedure ของตนเอง เช่น Function คำนวณราคาหลังหักส่วนลด หรือ Procedure เปลี่ยนสถานะนักศึกษา ถ้าฐานข้อมูลยุ่งเหยิงให้กด "↺ คืนค่าฐานข้อมูลตัวอย่าง" ด้านบน (Routine ที่สร้างไว้จะถูกลบทั้งหมด)</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL Playground</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- เขียนคำสั่ง SQL ของคุณที่นี่ แล้วกด ▶ Run SQL
CREATE OR REPLACE FUNCTION fn_net_price(p_price NUMERIC, p_discount_percent INT)
RETURNS NUMERIC
LANGUAGE plpgsql
AS $$
BEGIN
  IF p_discount_percent &lt; 0 OR p_discount_percent &gt; 100 THEN
    RAISE EXCEPTION 'ส่วนลดต้องอยู่ระหว่าง 0 ถึง 100 (ได้รับ %)', p_discount_percent;
  END IF;
  RETURN ROUND(p_price - (p_price * p_discount_percent / 100), 2);
END;
$$;

SELECT fn_net_price(1250, 10) AS net_price;</pre>
</div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ตัวอย่างการปฏิบัติการทีละขั้นตอน (Step-by-Step Walkthrough)</h3>
                <p>
                    ตัวอย่างในหน้าเว็บใช้ภาษา PL/pgSQL ของ PostgreSQL ปฏิบัติการนี้จะสร้าง Routine ชุดเดียวกันใน <strong>MySQL</strong> (ซึ่งไวยากรณ์ต่างออกไป) สร้างผู้ใช้จริงที่ล็อกอินด้วยรหัสผ่านเพื่อพิสูจน์เรื่องสิทธิ์ เขียน <strong>โปรแกรม PHP</strong> เรียกใช้ Procedure แล้วเปรียบเทียบกับ PostgreSQL และ SQL Server ผลลัพธ์ทั้งหมดมาจากการรันจริง
                </p>
                <div class="download-box">
                    📦 <strong>ดาวน์โหลดไฟล์ห้องปฏิบัติการ:</strong> <a href="downloads/unit4-routine-lab.zip" download>unit4-routine-lab.zip</a> (docker-compose.yml, สคริปต์ 11 ไฟล์ในโฟลเดอร์ labs และโปรแกรม PHP ในโฟลเดอร์ app) ใช้ Image เดียวกับหน่วยที่ 2-3 ถ้าเคยดาวน์โหลดแล้วจะเริ่มได้ทันที
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>เตรียม Routine Lab ด้วย Docker Compose</strong>
                        <p>สร้างโฟลเดอร์ <code class="inline-code">routine-lab</code> ที่มีไฟล์ <code class="inline-code">docker-compose.yml</code> โฟลเดอร์ <code class="inline-code">labs</code> และโฟลเดอร์ <code class="inline-code">app</code> (หรือแตกไฟล์ ZIP):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">docker-compose.yml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># Routine Lab: Stored Procedure และ Function ใน MySQL, PostgreSQL และ SQL Server (เสริม)
# รหัสผ่านในไฟล์นี้ใช้สำหรับห้องปฏิบัติการในเครื่องตนเองเท่านั้น
services:
  mysql:
    image: mysql:8.4
    container_name: routine-mysql
    environment:
      MYSQL_ROOT_PASSWORD: lab1234
      MYSQL_DATABASE: college
    configs:
      - source: mysql_client
        target: /etc/mysql/conf.d/lab-client.cnf
        mode: 0444
    volumes:
      - mysql-data:/var/lib/mysql
      - ./labs:/labs:ro

  postgres:
    image: postgres:18
    container_name: routine-postgres
    environment:
      POSTGRES_PASSWORD: lab1234
      POSTGRES_DB: college
    volumes:
      - postgres-data:/var/lib/postgresql
      - ./labs:/labs:ro

  # ----- โปรแกรม PHP ที่เรียกใช้ Stored Procedure: docker compose run --rm app php /app/enroll.php -----
  app:
    build:
      dockerfile_inline: |
        FROM php:8.3-cli
        RUN docker-php-ext-install pdo_mysql
    profiles: ["app"]
    depends_on:
      - mysql
    volumes:
      - ./app:/app:ro

  # ----- ตัวเลือกเสริม: docker compose --profile mssql up -d mssql -----
  mssql:
    image: mcr.microsoft.com/mssql/server:2025-latest
    container_name: routine-mssql
    profiles: ["mssql"]
    environment:
      ACCEPT_EULA: "Y"
      MSSQL_SA_PASSWORD: "Lab#12345"
      MSSQL_PID: Developer
    volumes:
      - mssql-data:/var/opt/mssql
      - ./labs:/labs:ro

# ให้โปรแกรม mysql รับส่งภาษาไทย (utf8mb4) ได้ถูกต้อง (ห้ามใส่ password ในส่วนนี้)
configs:
  mysql_client:
    content: |
      [client]
      default-character-set=utf8mb4

volumes:
  mysql-data:
  postgres-data:
  mssql-data:</pre>
</div>
                        <p style="font-size:0.9rem; color:#64748b;">💡 ใช้ชื่อ Container ขึ้นต้นด้วย <code class="inline-code">routine-</code> จึงไม่ชนกับ Lab ของหน่วยอื่น (แต่ควรปิด Lab เดิมด้วย <code class="inline-code">docker compose down</code> เพื่อประหยัด RAM) บริการ <code class="inline-code">app</code> และ <code class="inline-code">mssql</code> กำหนด <code class="inline-code">profiles</code> ไว้ จึงยังไม่เริ่มทำงานจนกว่าจะเรียกใช้ในขั้นตอนที่ 6 และ 8</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd routine-lab
docker compose up -d
docker compose ps</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mysql">MySQL</span> สร้างฐานข้อมูลตัวอย่างและ Function</strong>
                        <p>ไฟล์ <code class="inline-code">labs/01-mysql-schema.sql</code> สร้างตารางชุดเดียวกับในหน้าเว็บ (5 ตารางของหน่วยที่ 3 และตาราง <code class="inline-code">score_log</code>) ส่วน <code class="inline-code">labs/02-mysql-functions.sql</code> สร้าง Function 2 ตัว:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/02-mysql-functions.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- MySQL: สร้างและใช้งาน Function (User-Defined Function)
USE college;
DROP FUNCTION IF EXISTS fn_grade;
DROP FUNCTION IF EXISTS fn_calc_gpa;

-- เปลี่ยนตัวปิดคำสั่งชั่วคราวจาก ; เป็น $$ เพราะภายใน Function มี ; อยู่หลายตัว
DELIMITER $$

-- 1) Function แปลงคะแนนเป็นเกรด: ผลลัพธ์ขึ้นกับค่าที่รับเข้าเท่านั้น จึงเป็น DETERMINISTIC
CREATE FUNCTION fn_grade(p_score INT)
RETURNS INT
DETERMINISTIC
BEGIN
  IF p_score &gt;= 80 THEN
    RETURN 4;
  ELSEIF p_score &gt;= 70 THEN
    RETURN 3;
  ELSEIF p_score &gt;= 60 THEN
    RETURN 2;
  ELSEIF p_score &gt;= 50 THEN
    RETURN 1;
  ELSE
    RETURN 0;
  END IF;
END $$

-- 2) Function คำนวณเกรดเฉลี่ยของนักศึกษา 1 คน: อ่านข้อมูลจากตาราง จึงเป็น READS SQL DATA
CREATE FUNCTION fn_calc_gpa(p_student_id VARCHAR(10))
RETURNS DECIMAL(3,2)
READS SQL DATA
BEGIN
  DECLARE v_points  DECIMAL(6,2);   -- ผลรวมของ (เกรด x หน่วยกิต)
  DECLARE v_credits INT;            -- ผลรวมหน่วยกิต

  SELECT SUM(fn_grade(e.score) * sub.credit), SUM(sub.credit)
    INTO v_points, v_credits
  FROM enrollments e
  JOIN subjects sub ON sub.subject_id = e.subject_id
  WHERE e.student_id = p_student_id
    AND e.score IS NOT NULL;

  IF v_credits IS NULL THEN
    RETURN NULL;                    -- ยังไม่มีผลการเรียน
  END IF;

  RETURN ROUND(v_points / v_credits, 2);
END $$

DELIMITER ;

-- 3) เรียกใช้ Function ได้ทุกที่ที่ใช้ค่าได้: SELECT, WHERE, ORDER BY
SELECT fn_grade(82) AS grade_82, fn_grade(65) AS grade_65, fn_grade(48) AS grade_48;

SELECT student_id, subject_id, score, fn_grade(score) AS grade
FROM enrollments
WHERE fn_grade(score) &gt;= 3
ORDER BY score DESC;

SELECT student_id, first_name, fn_calc_gpa(student_id) AS gpa_this_term
FROM students
ORDER BY student_id;

-- 4) ดูรายการ Function และคำสั่งที่ใช้สร้าง
SHOW FUNCTION STATUS WHERE Db = 'college';
SELECT ROUTINE_NAME, ROUTINE_TYPE, DATA_TYPE, IS_DETERMINISTIC, SQL_DATA_ACCESS, SECURITY_TYPE
FROM information_schema.ROUTINES
WHERE ROUTINE_SCHEMA = 'college';

-- 5) Function ที่ไม่ระบุ DETERMINISTIC / NO SQL / READS SQL DATA สร้างไม่ได้ (ERROR 1418)
DELIMITER $$
CREATE FUNCTION fn_double(p_number INT)
RETURNS INT
BEGIN
  RETURN p_number * 2;
END $$
DELIMITER ;</pre>
</div>
                        <p>เข้าสู่ MySQL ด้วยผู้ใช้ root (รหัสผ่าน <code class="inline-code">lab1234</code>) แล้วรันทั้ง 2 ไฟล์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec mysql mysql -uroot -p college</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">mysql&gt;</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>source /labs/01-mysql-schema.sql
source /labs/02-mysql-functions.sql</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ตัดมาเฉพาะส่วนสำคัญ)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>+----------+----------+----------+
| grade_82 | grade_65 | grade_48 |
+----------+----------+----------+
|        4 |        2 |        0 |
+----------+----------+----------+

+------------+------------+---------------+
| student_id | first_name | gpa_this_term |
+------------+------------+---------------+
| 6701       | สมชาย      |          3.50 |
| 6702       | สมหญิง     |          4.00 |
| 6703       | สมศักดิ์   |          0.50 |
| 6704       | มานี       |          2.40 |
| 6705       | ปิติ       |          0.00 |
| 6706       | วีระ       |          3.00 |
| 6707       | ชูใจ       |          4.00 |
| 6708       | ดวงใจ      |          4.00 |
+------------+------------+---------------+

-- information_schema.ROUTINES
+--------------+--------------+-----------+------------------+-----------------+---------------+
| ROUTINE_NAME | ROUTINE_TYPE | DATA_TYPE | IS_DETERMINISTIC | SQL_DATA_ACCESS | SECURITY_TYPE |
+--------------+--------------+-----------+------------------+-----------------+---------------+
| fn_calc_gpa  | FUNCTION     | decimal   | NO               | READS SQL DATA  | DEFINER       |
| fn_grade     | FUNCTION     | int       | YES              | CONTAINS SQL    | DEFINER       |
+--------------+--------------+-----------+------------------+-----------------+---------------+

ERROR 1418 (HY000): This function has none of DETERMINISTIC, NO SQL, or READS SQL DATA in its
declaration and binary logging is enabled (you *might* want to use the less safe
log_bin_trust_function_creators variable)</pre>
</div>
                        <table class="grading-table" style="margin: 15px 0;">
                            <tr><th width="30%">จุดที่ต่างจาก PostgreSQL</th><th>คำอธิบาย</th></tr>
                            <tr><td><code class="inline-code">DELIMITER $$</code> ... <code class="inline-code">DELIMITER ;</code></td><td>เป็นคำสั่งของ <strong>โปรแกรม mysql</strong> (ไม่ใช่คำสั่ง SQL) บอกว่าให้ส่งคำสั่งเมื่อพบ <code class="inline-code">$$</code> แทน <code class="inline-code">;</code> เพราะภายใน Function มี <code class="inline-code">;</code> หลายตัว</td></tr>
                            <tr><td><code class="inline-code">DECLARE</code> อยู่หลัง <code class="inline-code">BEGIN</code></td><td>และต้องประกาศตัวแปรทั้งหมดก่อนคำสั่งอื่น กำหนดค่าด้วย <code class="inline-code">SET</code></td></tr>
                            <tr><td><code class="inline-code">ELSEIF</code></td><td>MySQL สะกด ELSEIF ส่วน PostgreSQL และ Oracle สะกด ELSIF</td></tr>
                            <tr><td><code class="inline-code">VARCHAR(10)</code>, <code class="inline-code">DECIMAL(3,2)</code></td><td>พารามิเตอร์และค่าที่ส่งกลับต้องระบุขนาด</td></tr>
                            <tr><td>ERROR 1418</td><td>MySQL บังคับให้ Function บอกลักษณะของตนเอง (<code class="inline-code">DETERMINISTIC</code>, <code class="inline-code">NO SQL</code> หรือ <code class="inline-code">READS SQL DATA</code>) เพื่อความปลอดภัยของการทำสำเนาข้อมูล (Replication ในหน่วยที่ 7) ตัวอย่าง <code class="inline-code">fn_double</code> ท้ายไฟล์จึงสร้างไม่ได้ วิธีแก้คือเพิ่มคำว่า <code class="inline-code">DETERMINISTIC</code></td></tr>
                        </table>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mysql">MySQL</span> Stored Procedure และพารามิเตอร์ IN / OUT / INOUT</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/03-mysql-procedures.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- MySQL: Stored Procedure และพารามิเตอร์ IN / OUT / INOUT
USE college;
DROP PROCEDURE IF EXISTS sp_enroll;
DROP PROCEDURE IF EXISTS sp_dept_stats;
DROP PROCEDURE IF EXISTS sp_add_bonus;
DROP PROCEDURE IF EXISTS sp_years_to_target;

DELIMITER $$

-- 1) พารามิเตอร์ IN: ลงทะเบียนเรียนพร้อมตรวจเงื่อนไข (SIGNAL = แจ้งข้อผิดพลาดที่กำหนดเอง)
CREATE PROCEDURE sp_enroll(
  IN p_student_id VARCHAR(10),
  IN p_subject_id VARCHAR(10),
  IN p_semester   VARCHAR(6)
)
BEGIN
  DECLARE v_status  VARCHAR(20);
  DECLARE v_message VARCHAR(200);

  SELECT status INTO v_status FROM students WHERE student_id = p_student_id;

  IF v_status IS NULL THEN
    SET v_message = CONCAT('ไม่พบนักศึกษารหัส ', p_student_id);
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = v_message;
  END IF;

  IF v_status &lt;&gt; 'กำลังศึกษา' THEN
    SET v_message = CONCAT('นักศึกษา ', p_student_id, ' ลงทะเบียนไม่ได้ (สถานะ: ', v_status, ')');
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = v_message;
  END IF;

  IF NOT EXISTS (SELECT 1 FROM subjects WHERE subject_id = p_subject_id) THEN
    SET v_message = CONCAT('ไม่พบรายวิชา ', p_subject_id);
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = v_message;
  END IF;

  IF EXISTS (SELECT 1 FROM enrollments
             WHERE student_id = p_student_id AND subject_id = p_subject_id AND semester = p_semester) THEN
    SET v_message = CONCAT('นักศึกษา ', p_student_id, ' ลงทะเบียนวิชา ', p_subject_id, ' ไปแล้ว');
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = v_message;
  END IF;

  INSERT INTO enrollments (student_id, subject_id, semester)
  VALUES (p_student_id, p_subject_id, p_semester);

  -- SELECT ที่ไม่มี INTO ภายใน Procedure จะส่งตารางผลลัพธ์กลับไปยังผู้เรียก
  SELECT CONCAT('ลงทะเบียน ', p_student_id, ' วิชา ', p_subject_id, ' เรียบร้อย') AS message;
END $$

-- 2) พารามิเตอร์ OUT: ส่งผลลัพธ์กลับได้หลายค่า
CREATE PROCEDURE sp_dept_stats(
  IN  p_dept_id INT,
  OUT p_count   INT,
  OUT p_avg_gpa DECIMAL(3,2)
)
BEGIN
  SELECT COUNT(*), ROUND(AVG(gpa), 2)
    INTO p_count, p_avg_gpa
  FROM students
  WHERE dept_id = p_dept_id;
END $$

-- 3) พารามิเตอร์ INOUT: รับค่าเข้ามา แล้วส่งค่าใหม่กลับในตัวแปรเดิม
CREATE PROCEDURE sp_add_bonus(INOUT p_score INT, IN p_bonus INT)
BEGIN
  SET p_score = LEAST(p_score + p_bonus, 100);
END $$

-- 4) การวนซ้ำด้วย WHILE: ฝากเงินกี่ปีจึงถึงเป้าหมาย (ดอกเบี้ยทบต้น)
CREATE PROCEDURE sp_years_to_target(
  IN  p_money  DECIMAL(12,2),
  IN  p_rate   DECIMAL(5,2),
  IN  p_target DECIMAL(12,2),
  OUT p_years  INT
)
BEGIN
  SET p_years = 0;
  WHILE p_money &lt; p_target DO
    SET p_years = p_years + 1;
    SET p_money = ROUND(p_money * (1 + p_rate / 100), 2);
  END WHILE;
END $$

DELIMITER ;

-- ===== ทดสอบ =====
DELETE FROM enrollments WHERE student_id = '6706' AND subject_id = 'DB301';   -- ล้างข้อมูลทดลองเดิม เพื่อให้รันซ้ำได้
CALL sp_enroll('6706', 'DB301', '1/2569');

-- OUT ต้องส่ง "ตัวแปรของผู้ใช้" (ขึ้นต้นด้วย @) ไปรับค่า
CALL sp_dept_stats(1, @count, @avg);
SELECT @count AS students, @avg AS avg_gpa;

-- INOUT ต้องกำหนดค่าเริ่มต้นให้ตัวแปรก่อน
SET @score = 98;
CALL sp_add_bonus(@score, 10);
SELECT @score AS score_after_bonus;

CALL sp_years_to_target(1000, 10, 1500, @years);
SELECT @years AS years;

SHOW PROCEDURE STATUS WHERE Db = 'college';</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">mysql&gt;</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>source /labs/03-mysql-procedures.sql</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ตัดมาเฉพาะส่วนสำคัญ)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>+-----------------------------------------+
| message                                 |
+-----------------------------------------+
| ลงทะเบียน 6706 วิชา DB301 เรียบร้อย       |
+-----------------------------------------+

+----------+---------+
| students | avg_gpa |
+----------+---------+
|        4 |    3.28 |
+----------+---------+

+-------------------+
| score_after_bonus |
+-------------------+
|               100 |
+-------------------+

+-------+
| years |
+-------+
|     5 |
+-------+</pre>
</div>
                        <p>ทดสอบกรณีผิดพลาดโดยพิมพ์ทีละคำสั่งที่ <code class="inline-code">mysql&gt;</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">mysql&gt;</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CALL sp_enroll('6706', 'DB301', '1/2569');
CALL sp_enroll('9999', 'DB301', '1/2569');
CALL sp_enroll('6705', 'DB301', '1/2569');
CALL sp_enroll('6707', 'XX999', '1/2569');
SELECT sp_enroll('6707', 'DB301', '1/2569');</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ERROR 1644 (45000): นักศึกษา 6706 ลงทะเบียนวิชา DB301 ไปแล้ว
ERROR 1644 (45000): ไม่พบนักศึกษารหัส 9999
ERROR 1644 (45000): นักศึกษา 6705 ลงทะเบียนไม่ได้ (สถานะ: พักการเรียน)
ERROR 1644 (45000): ไม่พบรายวิชา XX999
ERROR 1305 (42000): FUNCTION college.sp_enroll does not exist</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> MySQL รับค่า OUT และ INOUT ด้วย <strong>ตัวแปรของผู้ใช้</strong> ที่ขึ้นต้นด้วย <code class="inline-code">@</code> (อยู่ได้ตลอดการเชื่อมต่อ ไม่ต้องประกาศ) แล้วจึง <code class="inline-code">SELECT @ตัวแปร</code> มาดู ต่างจาก PostgreSQL ที่แสดงค่า OUT เป็นตารางทันที การแจ้งข้อผิดพลาดใช้ <code class="inline-code">SIGNAL SQLSTATE '45000'</code> (45000 หมายถึงข้อผิดพลาดที่ผู้ใช้กำหนดเอง) และ MySQL แยก Procedure กับ Function ออกจากกัน จึงแจ้งว่าไม่มี <em>Function</em> ชื่อ sp_enroll</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mysql">MySQL</span> Procedure หลายขั้นตอนต้องใช้ Transaction</strong>
                        <p>ไฟล์นี้สร้าง Procedure แก้คะแนน 2 แบบ เพื่อเปรียบเทียบผลเมื่อเกิดข้อผิดพลาดกลางทาง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/04-mysql-transaction.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- MySQL: Procedure ที่ทำงานหลายขั้นตอน ต้องใช้ Transaction + Handler
USE college;
DROP PROCEDURE IF EXISTS sp_update_score_v1;
DROP PROCEDURE IF EXISTS sp_update_score;

DELIMITER $$

-- แบบที่ 1 (มีจุดบกพร่อง): ไม่มี Transaction
CREATE PROCEDURE sp_update_score_v1(
  IN p_student_id VARCHAR(10), IN p_subject_id VARCHAR(10),
  IN p_new_score INT, IN p_changed_by VARCHAR(30)
)
BEGIN
  DECLARE v_old_score INT;

  SELECT score INTO v_old_score FROM enrollments
  WHERE student_id = p_student_id AND subject_id = p_subject_id;

  -- ขั้นที่ 1: บันทึกประวัติ
  INSERT INTO score_log (student_id, subject_id, old_score, new_score, changed_by)
  VALUES (p_student_id, p_subject_id, v_old_score, p_new_score, p_changed_by);

  -- ขั้นที่ 2: แก้คะแนน (ตารางมี CHECK ให้คะแนนอยู่ระหว่าง 0-100)
  UPDATE enrollments SET score = p_new_score
  WHERE student_id = p_student_id AND subject_id = p_subject_id;
END $$

-- แบบที่ 2 (ถูกต้อง): ครอบด้วย Transaction ถ้าขั้นใดผิดพลาดให้ ROLLBACK ทั้งหมด
CREATE PROCEDURE sp_update_score(
  IN p_student_id VARCHAR(10), IN p_subject_id VARCHAR(10),
  IN p_new_score INT, IN p_changed_by VARCHAR(30)
)
BEGIN
  DECLARE v_old_score INT;
  DECLARE v_found     INT DEFAULT 0;

  -- เมื่อเกิดข้อผิดพลาดใด ๆ: ยกเลิกทุกขั้นตอน แล้วส่งข้อผิดพลาดเดิมต่อให้ผู้เรียก
  DECLARE EXIT HANDLER FOR SQLEXCEPTION
  BEGIN
    ROLLBACK;
    RESIGNAL;
  END;

  START TRANSACTION;

  SELECT COUNT(*), MAX(score) INTO v_found, v_old_score FROM enrollments
  WHERE student_id = p_student_id AND subject_id = p_subject_id;

  IF v_found = 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'ไม่พบการลงทะเบียนของนักศึกษาในวิชานี้';
  END IF;

  INSERT INTO score_log (student_id, subject_id, old_score, new_score, changed_by)
  VALUES (p_student_id, p_subject_id, v_old_score, p_new_score, p_changed_by);

  UPDATE enrollments SET score = p_new_score
  WHERE student_id = p_student_id AND subject_id = p_subject_id;

  COMMIT;
END $$

DELIMITER ;

SELECT 'สร้าง sp_update_score_v1 และ sp_update_score เรียบร้อย' AS message;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">mysql&gt;</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>source /labs/04-mysql-transaction.sql</pre>
</div>
                        <p><strong>ทดสอบแบบที่ 1</strong> (ไม่มี Transaction) ด้วยคะแนน 150 ซึ่งผิดเงื่อนไข CHECK:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">mysql&gt;</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CALL sp_update_score_v1('6703', 'DB301', 150, 'อ.สมพร');
SELECT score FROM enrollments WHERE student_id = '6703' AND subject_id = 'DB301';
SELECT log_id, student_id, old_score, new_score, changed_by FROM score_log;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ERROR 3819 (HY000): Check constraint 'enrollments_chk_1' is violated.
+-------+
| score |
+-------+
|    48 |
+-------+
+--------+------------+-----------+-----------+------------+
| log_id | student_id | old_score | new_score | changed_by |
+--------+------------+-----------+-----------+------------+
|      1 | 6703       |        48 |       150 | อ.สมพร     |
+--------+------------+-----------+-----------+------------+</pre>
</div>
                        <p class="observe">🔍 <strong>ข้อมูลขัดแย้งกัน:</strong> คะแนนยังเป็น 48 แต่ประวัติบันทึกว่าถูกแก้เป็น 150 แล้ว เพราะ MySQL ยืนยัน (Commit) แต่ละคำสั่งทันที (Autocommit) เมื่อคำสั่งที่ 2 ผิดพลาด คำสั่งที่ 1 จึงไม่ถูกยกเลิก</p>
                        <p><strong>ทดสอบแบบที่ 2</strong> (มี Transaction และ Handler):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">mysql&gt;</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>DELETE FROM score_log;
CALL sp_update_score('6703', 'DB301', 150, 'อ.สมพร');
SELECT log_id, student_id, old_score, new_score, changed_by FROM score_log;
CALL sp_update_score('6703', 'XX999', 60, 'อ.สมพร');
CALL sp_update_score('6703', 'DB301', 52, 'อ.สมพร');
SELECT student_id, subject_id, score, fn_grade(score) AS grade FROM enrollments WHERE student_id = '6703';
SELECT log_id, student_id, old_score, new_score, changed_by FROM score_log;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ERROR 3819 (HY000): Check constraint 'enrollments_chk_1' is violated.
Empty set (0.00 sec)

ERROR 1644 (45000): ไม่พบการลงทะเบียนของนักศึกษาในวิชานี้

+------------+------------+-------+-------+
| student_id | subject_id | score | grade |
+------------+------------+-------+-------+
| 6703       | DB301      |    52 |     1 |
| 6703       | WEB302     |    55 |     1 |
+------------+------------+-------+-------+
+--------+------------+-----------+-----------+------------+
| log_id | student_id | old_score | new_score | changed_by |
+--------+------------+-----------+-----------+------------+
|      3 | 6703       |        48 |        52 | อ.สมพร     |
+--------+------------+-----------+-----------+------------+</pre>
</div>
                        <table class="grading-table" style="margin: 15px 0;">
                            <tr><th width="34%">คำสั่ง</th><th>หน้าที่</th></tr>
                            <tr><td><code class="inline-code">START TRANSACTION;</code> ... <code class="inline-code">COMMIT;</code></td><td>รวมคำสั่งทั้งหมดเป็นงานเดียว ข้อมูลถูกบันทึกจริงเมื่อ COMMIT</td></tr>
                            <tr><td><code class="inline-code">DECLARE EXIT HANDLER FOR SQLEXCEPTION</code></td><td>ตัวดักข้อผิดพลาด: เมื่อคำสั่งใดผิดพลาดให้ทำคำสั่งใน Handler แล้วออกจาก Procedure</td></tr>
                            <tr><td><code class="inline-code">ROLLBACK;</code></td><td>ยกเลิกทุกคำสั่งตั้งแต่ START TRANSACTION (ประวัติที่ INSERT ไปแล้วถูกยกเลิก)</td></tr>
                            <tr><td><code class="inline-code">RESIGNAL;</code></td><td>ส่งข้อผิดพลาดเดิมต่อไปให้ผู้เรียก (ถ้าไม่มี ผู้เรียกจะเข้าใจว่าสำเร็จ)</td></tr>
                        </table>
                        <p style="font-size:0.9rem; color:#64748b;">💡 log_id ข้ามจาก 1 ไป 3 เพราะเลข AUTO_INCREMENT ที่ถูกใช้ไปใน Transaction ที่ ROLLBACK จะไม่ถูกนำกลับมาใช้ใหม่ (เป็นพฤติกรรมปกติ)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mysql">MySQL</span> สร้างผู้ใช้ teacher ที่ได้สิทธิ์เฉพาะ EXECUTE แล้วล็อกอินทดสอบ</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/05-mysql-security.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- MySQL: ให้สิทธิ์ "เรียกใช้ Procedure" โดยไม่ให้สิทธิ์ตารางจริง (ทำในฐานะ root)
USE college;

-- ผู้ใช้ teacher: ไม่มีสิทธิ์ตารางใดเลย มีเพียงสิทธิ์ EXECUTE กับ Procedure 1 ตัว และ Function 1 ตัว
CREATE USER IF NOT EXISTS 'teacher'@'%' IDENTIFIED BY 'Teach#2569';
GRANT EXECUTE ON PROCEDURE college.sp_update_score TO 'teacher'@'%';
GRANT EXECUTE ON FUNCTION  college.fn_grade        TO 'teacher'@'%';
SHOW GRANTS FOR 'teacher'@'%';

-- Routine ของ MySQL เป็น SQL SECURITY DEFINER โดยค่าเริ่มต้น (ทำงานด้วยสิทธิ์ของผู้สร้าง)
SELECT ROUTINE_NAME, ROUTINE_TYPE, SECURITY_TYPE, DEFINER
FROM information_schema.ROUTINES
WHERE ROUTINE_SCHEMA = 'college'
ORDER BY ROUTINE_TYPE, ROUTINE_NAME;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">mysql&gt; (root)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>source /labs/05-mysql-security.sql
exit</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>+-------------------------------------------------------------------------+
| Grants for teacher@%                                                    |
+-------------------------------------------------------------------------+
| GRANT USAGE ON *.* TO `teacher`@`%`                                     |
| GRANT EXECUTE ON PROCEDURE `college`.`sp_update_score` TO `teacher`@`%` |
| GRANT EXECUTE ON FUNCTION `college`.`fn_grade` TO `teacher`@`%`         |
+-------------------------------------------------------------------------+
+--------------------+--------------+---------------+----------------+
| ROUTINE_NAME       | ROUTINE_TYPE | SECURITY_TYPE | DEFINER        |
+--------------------+--------------+---------------+----------------+
| fn_calc_gpa        | FUNCTION     | DEFINER       | root@localhost |
| fn_grade           | FUNCTION     | DEFINER       | root@localhost |
| sp_add_bonus       | PROCEDURE    | DEFINER       | root@localhost |
| sp_dept_stats      | PROCEDURE    | DEFINER       | root@localhost |
| sp_enroll          | PROCEDURE    | DEFINER       | root@localhost |
| sp_update_score    | PROCEDURE    | DEFINER       | root@localhost |
| sp_update_score_v1 | PROCEDURE    | DEFINER       | root@localhost |
| sp_years_to_target | PROCEDURE    | DEFINER       | root@localhost |
+--------------------+--------------+---------------+----------------+</pre>
</div>
                        <p>ล็อกอินใหม่เป็น <strong>teacher</strong> (รหัสผ่าน <code class="inline-code">Teach#2569</code>) แล้วพิมพ์ทีละคำสั่ง (ไฟล์ <code class="inline-code">labs/06-mysql-as-teacher.sql</code>):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec mysql mysql -uteacher -p college</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">mysql&gt; (teacher)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- MySQL: ทดสอบในฐานะผู้ใช้ teacher (พิมพ์ทีละคำสั่ง)
SELECT CURRENT_USER();
SELECT fn_grade(75) AS grade;
CALL sp_update_score('6703', 'WEB302', 61, 'teacher');
CALL sp_enroll('6707', 'DB301', '1/2569');
UPDATE enrollments SET score = 100 WHERE student_id = '6703';
SELECT * FROM score_log;
SHOW CREATE PROCEDURE sp_update_score;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ตัดมาเฉพาะส่วนสำคัญ)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>+----------------+
| CURRENT_USER() |
+----------------+
| teacher@%      |
+----------------+
+-------+
| grade |
+-------+
|     3 |
+-------+
Query OK, 0 rows affected (0.01 sec)       ← CALL sp_update_score สำเร็จ
ERROR 1370 (42000): execute command denied to user 'teacher'@'%' for routine 'college.sp_enroll'
ERROR 1142 (42000): UPDATE command denied to user 'teacher'@'localhost' for table 'enrollments'
ERROR 1142 (42000): SELECT command denied to user 'teacher'@'localhost' for table 'score_log'
+-----------------+----------+------------------+
| Procedure       | sql_mode | Create Procedure |
+-----------------+----------+------------------+
| sp_update_score | ...      | NULL             |
+-----------------+----------+------------------+</pre>
</div>
                        <table class="grading-table" style="margin: 15px 0;">
                            <tr><th width="34%">ผลที่เห็น</th><th>คำอธิบาย</th></tr>
                            <tr><td>CALL <code class="inline-code">sp_update_score</code> สำเร็จ</td><td>Procedure ของ MySQL เป็น <code class="inline-code">SQL SECURITY DEFINER</code> โดยค่าเริ่มต้น จึงแก้ตารางด้วยสิทธิ์ของ root ผู้สร้าง (ไม่ต้องตั้งค่าเพิ่มเหมือน PostgreSQL)</td></tr>
                            <tr><td>ERROR 1370 ที่ <code class="inline-code">sp_enroll</code></td><td>ไม่ได้ให้สิทธิ์ EXECUTE กับ Procedure นี้ (MySQL ไม่ให้สิทธิ์แก่ทุกคนเป็นค่าเริ่มต้น)</td></tr>
                            <tr><td>ERROR 1142 ที่ UPDATE และ SELECT</td><td>ไม่มีสิทธิ์ตารางจริง จึงแก้คะแนนโดยไม่ผ่าน Procedure ไม่ได้ และอ่านประวัติไม่ได้</td></tr>
                            <tr><td><code class="inline-code">Create Procedure</code> เป็น NULL</td><td>ผู้ที่มีเพียงสิทธิ์ EXECUTE มองไม่เห็นซอร์สโค้ดของ Procedure</td></tr>
                        </table>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-php">PHP</span> เรียกใช้ Procedure และ Function จากโปรแกรม</strong>
                        <p>ประโยชน์ของ Stored Procedure จะเห็นชัดเมื่อมองจากฝั่งโปรแกรม ไฟล์ <code class="inline-code">app/enroll.php</code> ลงทะเบียนเรียนด้วยคำสั่ง CALL เพียงบรรทัดเดียว โดยไม่ต้องรู้ว่าต้องตรวจเงื่อนไขอะไรบ้าง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/enroll.php</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>&lt;?php
// โปรแกรมฝั่ง Application: เรียกใช้ Stored Procedure และ Function ของ MySQL ผ่าน PDO
// วิธีรัน: docker compose run --rm app php /app/enroll.php &lt;รหัสนักศึกษา&gt; &lt;รหัสวิชา&gt;

$studentId = $argv[1] ?? '6707';
$subjectId = $argv[2] ?? 'DB301';

$pdo = new PDO('mysql:host=mysql;dbname=college;charset=utf8mb4', 'root', 'lab1234', [
    PDO::ATTR_ERRMODE =&gt; PDO::ERRMODE_EXCEPTION,
]);

// 1) เรียก Procedure ด้วย CALL: โปรแกรมไม่ต้องรู้ว่าข้างในตรวจเงื่อนไขอะไรบ้าง
//    เครื่องหมาย ? คือพารามิเตอร์ ค่าที่ส่งเข้าไปเป็น "ข้อมูล" เสมอ จึงปลอดภัยจาก SQL Injection
try {
    $stmt = $pdo-&gt;prepare('CALL sp_enroll(?, ?, ?)');
    $stmt-&gt;execute([$studentId, $subjectId, '1/2569']);
    echo 'สำเร็จ: ' . $stmt-&gt;fetchColumn() . PHP_EOL;
    $stmt-&gt;closeCursor();
} catch (PDOException $e) {
    // ข้อความจาก SIGNAL ใน Procedure ถูกส่งกลับมาเป็น Exception
    echo 'ไม่สำเร็จ: ' . $e-&gt;errorInfo[2] . ' (SQLSTATE ' . $e-&gt;errorInfo[0] . ')' . PHP_EOL;
}

// 2) Procedure ที่มีพารามิเตอร์ OUT: รับค่าด้วยตัวแปร @ แล้ว SELECT ออกมา
$pdo-&gt;exec('CALL sp_dept_stats(1, @count, @avg)');
$row = $pdo-&gt;query('SELECT @count AS students, @avg AS avg_gpa')-&gt;fetch(PDO::FETCH_ASSOC);
echo "แผนก 1 มีนักศึกษา {$row['students']} คน GPA เฉลี่ย {$row['avg_gpa']}" . PHP_EOL;

// 3) Function ใช้ในคำสั่ง SELECT ได้ตามปกติ
$stmt = $pdo-&gt;prepare('SELECT subject_id, score, fn_grade(score) AS grade FROM enrollments WHERE student_id = ?');
$stmt-&gt;execute([$studentId]);
foreach ($stmt as $r) {
    echo "  {$r['subject_id']}: คะแนน " . ($r['score'] ?? '-') . " เกรด {$r['grade']}" . PHP_EOL;
}</pre>
</div>
                        <p>รันโปรแกรมด้วยบริการ <code class="inline-code">app</code> (ครั้งแรกจะสร้าง Image ที่มี PHP 8.3 และส่วนขยาย pdo_mysql ประมาณ 1 นาที) ทดลอง 3 ครั้ง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose run --rm app php /app/enroll.php 6707 DB301
docker compose run --rm app php /app/enroll.php 6707 DB301
docker compose run --rm app php /app/enroll.php 6705 DB301</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>สำเร็จ: ลงทะเบียน 6707 วิชา DB301 เรียบร้อย
แผนก 1 มีนักศึกษา 4 คน GPA เฉลี่ย 3.28
  DB301: คะแนน - เกรด 0
  ELE210: คะแนน 88 เกรด 4

ไม่สำเร็จ: นักศึกษา 6707 ลงทะเบียนวิชา DB301 ไปแล้ว (SQLSTATE 45000)
แผนก 1 มีนักศึกษา 4 คน GPA เฉลี่ย 3.28
  DB301: คะแนน - เกรด 0
  ELE210: คะแนน 88 เกรด 4

ไม่สำเร็จ: นักศึกษา 6705 ลงทะเบียนไม่ได้ (สถานะ: พักการเรียน) (SQLSTATE 45000)
แผนก 1 มีนักศึกษา 4 คน GPA เฉลี่ย 3.28
  ACC201: คะแนน 40 เกรด 0</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> ข้อความจาก <code class="inline-code">SIGNAL</code> ใน Procedure ถูกส่งมาเป็น Exception ของโปรแกรม จึงนำไปแสดงให้ผู้ใช้ได้ทันที ถ้าวันหนึ่งกฎการลงทะเบียนเปลี่ยน (เช่น ห้ามลงเกิน 22 หน่วยกิต) ให้แก้ที่ Procedure โดย <strong>ไม่ต้องแก้ไฟล์ PHP เลย</strong> และวิชาที่ยังไม่มีคะแนน (NULL) ถูกแสดงเป็นเกรด 0 ซึ่งไม่เหมาะสม เป็นจุดที่ต้องปรับปรุงในใบงาน (ถ้าพบ warning เรื่อง <code class="inline-code">configs.mysql_client.mode</code> ไม่ต้องสนใจ)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-pg">PostgreSQL</span> Routine ชุดเดียวกัน และผู้ใช้ teacher ที่ล็อกอินได้จริง</strong>
                        <p>ไฟล์ <code class="inline-code">labs/07-pg-schema.sql</code> สร้างตาราง ส่วน <code class="inline-code">labs/08-pg-routines.sql</code> รวม Function และ Procedure จากตัวอย่างในหน้าเว็บ พร้อมชุดทดสอบ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/08-pg-routines.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- PostgreSQL: Function และ Stored Procedure ด้วยภาษา PL/pgSQL (ชุดเดียวกับตัวอย่างในหน้าเว็บ)

-- 1) Function แปลงคะแนนเป็นเกรด
CREATE OR REPLACE FUNCTION fn_grade(p_score INT)
RETURNS INT
LANGUAGE plpgsql
IMMUTABLE
AS $$
BEGIN
  IF p_score &gt;= 80 THEN
    RETURN 4;
  ELSIF p_score &gt;= 70 THEN
    RETURN 3;
  ELSIF p_score &gt;= 60 THEN
    RETURN 2;
  ELSIF p_score &gt;= 50 THEN
    RETURN 1;
  ELSE
    RETURN 0;
  END IF;
END;
$$;

-- 2) Function คำนวณเกรดเฉลี่ยของนักศึกษา 1 คน
CREATE OR REPLACE FUNCTION fn_calc_gpa(p_student_id VARCHAR)
RETURNS NUMERIC
LANGUAGE plpgsql
STABLE
AS $$
DECLARE
  v_points  NUMERIC;
  v_credits INT;
BEGIN
  SELECT SUM(fn_grade(e.score) * sub.credit), SUM(sub.credit)
    INTO v_points, v_credits
  FROM enrollments AS e
  JOIN subjects AS sub ON sub.subject_id = e.subject_id
  WHERE e.student_id = p_student_id
    AND e.score IS NOT NULL;

  IF v_credits IS NULL THEN
    RETURN NULL;
  END IF;

  RETURN ROUND(v_points / v_credits, 2);
END;
$$;

-- 3) Procedure ลงทะเบียนเรียนพร้อมตรวจเงื่อนไข
CREATE OR REPLACE PROCEDURE sp_enroll(p_student_id VARCHAR, p_subject_id VARCHAR, p_semester VARCHAR)
LANGUAGE plpgsql
AS $$
DECLARE
  v_status VARCHAR;
BEGIN
  SELECT status INTO v_status FROM students WHERE student_id = p_student_id;
  IF NOT FOUND THEN
    RAISE EXCEPTION 'ไม่พบนักศึกษารหัส %', p_student_id;
  END IF;
  IF v_status &lt;&gt; 'กำลังศึกษา' THEN
    RAISE EXCEPTION 'นักศึกษา % ลงทะเบียนไม่ได้ (สถานะ: %)', p_student_id, v_status;
  END IF;
  IF NOT EXISTS (SELECT 1 FROM subjects WHERE subject_id = p_subject_id) THEN
    RAISE EXCEPTION 'ไม่พบรายวิชา %', p_subject_id;
  END IF;
  IF EXISTS (SELECT 1 FROM enrollments
             WHERE student_id = p_student_id AND subject_id = p_subject_id AND semester = p_semester) THEN
    RAISE EXCEPTION 'นักศึกษา % ลงทะเบียนวิชา % ไปแล้ว', p_student_id, p_subject_id;
  END IF;

  INSERT INTO enrollments (student_id, subject_id, semester)
  VALUES (p_student_id, p_subject_id, p_semester);
  RAISE NOTICE 'ลงทะเบียน % วิชา % เรียบร้อย', p_student_id, p_subject_id;
END;
$$;

-- 4) Procedure แก้คะแนนพร้อมบันทึกประวัติ (ไม่ต้องเขียน START TRANSACTION เอง)
CREATE OR REPLACE PROCEDURE sp_update_score(
  p_student_id VARCHAR, p_subject_id VARCHAR, p_new_score INT, p_changed_by VARCHAR
)
LANGUAGE plpgsql
AS $$
DECLARE
  v_old_score INT;
BEGIN
  SELECT score INTO v_old_score
  FROM enrollments
  WHERE student_id = p_student_id AND subject_id = p_subject_id;
  IF NOT FOUND THEN
    RAISE EXCEPTION 'ไม่พบการลงทะเบียนของ % วิชา %', p_student_id, p_subject_id;
  END IF;

  INSERT INTO score_log (student_id, subject_id, old_score, new_score, changed_by)
  VALUES (p_student_id, p_subject_id, v_old_score, p_new_score, p_changed_by);

  UPDATE enrollments SET score = p_new_score
  WHERE student_id = p_student_id AND subject_id = p_subject_id;
END;
$$;

-- ===== ทดสอบ =====
SELECT student_id, first_name, fn_calc_gpa(student_id) AS gpa_this_term
FROM students ORDER BY student_id;

CALL sp_enroll('6706', 'DB301', '1/2569');
CALL sp_enroll('6706', 'DB301', '1/2569');
CALL sp_enroll('6705', 'DB301', '1/2569');

-- คะแนน 150 ผิดเงื่อนไข CHECK: ประวัติที่ INSERT ไปก่อนต้องถูกยกเลิกด้วย
CALL sp_update_score('6703', 'DB301', 150, 'อ.สมพร');
SELECT count(*) AS log_rows FROM score_log;

CALL sp_update_score('6703', 'DB301', 52, 'อ.สมพร');
SELECT log_id, student_id, old_score, new_score, changed_by FROM score_log;

-- ดูรายการ Routine
SELECT routine_name, routine_type, data_type AS returns, security_type
FROM information_schema.routines
WHERE routine_schema = 'public'
ORDER BY routine_type, routine_name;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec postgres psql -U postgres -d college -q -f /labs/07-pg-schema.sql
docker compose exec postgres psql -U postgres -d college -q -f /labs/08-pg-routines.sql</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ตัดมาเฉพาะส่วนสำคัญ)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>psql:/labs/08-pg-routines.sql:105: NOTICE:  ลงทะเบียน 6706 วิชา DB301 เรียบร้อย
psql:/labs/08-pg-routines.sql:106: ERROR:  นักศึกษา 6706 ลงทะเบียนวิชา DB301 ไปแล้ว
CONTEXT:  PL/pgSQL function sp_enroll(character varying,character varying,character varying) line 17 at RAISE
psql:/labs/08-pg-routines.sql:107: ERROR:  นักศึกษา 6705 ลงทะเบียนไม่ได้ (สถานะ: พักการเรียน)
psql:/labs/08-pg-routines.sql:110: ERROR:  new row for relation "enrollments" violates check constraint "enrollments_score_check"
DETAIL:  Failing row contains (6703, DB301, 1/2569, 150).
 log_rows
----------
        0                      ← ประวัติถูกยกเลิกอัตโนมัติ โดยไม่ต้องเขียน Transaction เอง

 log_id | student_id | old_score | new_score | changed_by
--------+------------+-----------+-----------+------------
      2 | 6703       |        48 |        52 | อ.สมพร

  routine_name   | routine_type | returns | security_type
-----------------+--------------+---------+---------------
 fn_calc_gpa     | FUNCTION     | numeric | INVOKER
 fn_grade        | FUNCTION     | integer | INVOKER
 sp_enroll       | PROCEDURE    |         | INVOKER
 sp_update_score | PROCEDURE    |         | INVOKER</pre>
</div>
                        <p>กำหนดสิทธิ์ด้วย <code class="inline-code">labs/09-pg-security.sql</code> แล้วทดสอบในฐานะ teacher ด้วย <code class="inline-code">labs/10-pg-as-teacher.sql</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/09-pg-security.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- PostgreSQL: ให้สิทธิ์ "เรียกใช้ Procedure" โดยไม่ให้สิทธิ์ตารางจริง (ทำในฐานะ postgres)

-- สร้างผู้ใช้ teacher (ถ้ายังไม่มี) ที่ล็อกอินได้ และไม่มีสิทธิ์ตารางใดเลย
DO $$
BEGIN
  IF NOT EXISTS (SELECT FROM pg_roles WHERE rolname = 'teacher') THEN
    CREATE ROLE teacher LOGIN PASSWORD 'Teach#2569';
  END IF;
END $$;

-- PostgreSQL ให้สิทธิ์ EXECUTE แก่ทุกคน (PUBLIC) เป็นค่าเริ่มต้น จึงต้องถอนออกก่อน
REVOKE ALL ON PROCEDURE sp_update_score FROM PUBLIC;
REVOKE ALL ON PROCEDURE sp_enroll       FROM PUBLIC;
GRANT EXECUTE ON PROCEDURE sp_update_score TO teacher;

-- Routine ของ PostgreSQL เป็น SECURITY INVOKER โดยค่าเริ่มต้น (ตรงข้ามกับ MySQL)
-- จึงต้องเปลี่ยนเป็น SECURITY DEFINER และกำหนด search_path ให้ชัดเจนเพื่อความปลอดภัย
ALTER PROCEDURE sp_update_score SECURITY DEFINER SET search_path = public;

SELECT routine_name, routine_type, security_type
FROM information_schema.routines
WHERE routine_schema = 'public'
ORDER BY routine_type, routine_name;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/10-pg-as-teacher.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- PostgreSQL: ทดสอบในฐานะผู้ใช้ teacher
\set ON_ERROR_STOP off
SELECT current_user;
SELECT fn_grade(75) AS grade;
CALL sp_update_score('6703', 'WEB302', 61, 'teacher');
CALL sp_enroll('6707', 'DB301', '1/2569');
UPDATE enrollments SET score = 100 WHERE student_id = '6703';
SELECT * FROM score_log;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec postgres psql -U postgres -d college -q -f /labs/09-pg-security.sql
docker compose exec postgres psql -U teacher -d college -f /labs/10-pg-as-teacher.sql</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ไฟล์ 10 ในฐานะ teacher)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre> current_user
--------------
 teacher

 grade
-------
     3

CALL
psql:/labs/10-pg-as-teacher.sql:6: ERROR:  permission denied for procedure sp_enroll
psql:/labs/10-pg-as-teacher.sql:7: ERROR:  permission denied for table enrollments
psql:/labs/10-pg-as-teacher.sql:8: ERROR:  permission denied for table score_log</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> teacher เรียก <code class="inline-code">fn_grade(75)</code> ได้ทั้งที่ไม่ได้ GRANT เพราะ PostgreSQL ให้สิทธิ์ EXECUTE แก่ <code class="inline-code">PUBLIC</code> เป็นค่าเริ่มต้น (ไฟล์ 09 ถอนสิทธิ์นี้เฉพาะ Procedure 2 ตัว) ตรงข้ามกับ MySQL ที่ต้อง GRANT ก่อนจึงเรียกได้ ระบบจริงจึงควร <code class="inline-code">REVOKE ... FROM PUBLIC</code> ทุกครั้งที่สร้าง Routine ที่แก้ไขข้อมูล</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mssql">SQL Server</span> (เสริม) T-SQL: พารามิเตอร์ @, OUTPUT, EXEC และ TRY...CATCH</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/11-mssql-routines.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- SQL Server (T-SQL): Stored Procedure และ Function
IF DB_ID('college') IS NULL CREATE DATABASE college;
GO
USE college;
SET NOCOUNT ON;
DROP PROCEDURE IF EXISTS sp_update_score, sp_dept_stats;
DROP FUNCTION IF EXISTS dbo.fn_grade, dbo.fn_students_in_dept;
DROP USER IF EXISTS teacher;
DROP TABLE IF EXISTS score_log, enrollments, students;

CREATE TABLE students (
  student_id VARCHAR(10) PRIMARY KEY,
  first_name NVARCHAR(40) NOT NULL,
  dept_id    INT,
  gpa        DECIMAL(3,2)
);
CREATE TABLE enrollments (
  student_id VARCHAR(10) NOT NULL,
  subject_id VARCHAR(10) NOT NULL,
  score      INT CHECK (score BETWEEN 0 AND 100),
  PRIMARY KEY (student_id, subject_id)
);
CREATE TABLE score_log (
  log_id     INT IDENTITY PRIMARY KEY,
  student_id VARCHAR(10) NOT NULL,
  subject_id VARCHAR(10) NOT NULL,
  old_score  INT,
  new_score  INT,
  changed_by NVARCHAR(30) NOT NULL
);
INSERT INTO students VALUES
  ('6701', N'สมชาย', 1, 3.45), ('6702', N'สมหญิง', 1, 3.90),
  ('6703', N'สมศักดิ์', 1, 2.15), ('6704', N'มานี', 2, 3.20);
INSERT INTO enrollments VALUES
  ('6701','DB301',82), ('6702','DB301',95), ('6703','DB301',48), ('6704','ACC201',78);
GO

-- 1) Scalar Function: พารามิเตอร์ขึ้นต้นด้วย @ และต้องเรียกใช้พร้อมชื่อ Schema (dbo.)
CREATE OR ALTER FUNCTION dbo.fn_grade(@score INT)
RETURNS INT
AS
BEGIN
  RETURN CASE WHEN @score &gt;= 80 THEN 4
              WHEN @score &gt;= 70 THEN 3
              WHEN @score &gt;= 60 THEN 2
              WHEN @score &gt;= 50 THEN 1
              ELSE 0 END;
END;
GO
SELECT student_id, subject_id, score, dbo.fn_grade(score) AS grade FROM enrollments;
GO

-- 2) Table-Valued Function: Function ที่คืนค่าเป็นตาราง (ใช้ใน FROM ได้)
CREATE OR ALTER FUNCTION dbo.fn_students_in_dept(@dept_id INT)
RETURNS TABLE
AS
RETURN (SELECT student_id, first_name, gpa FROM students WHERE dept_id = @dept_id);
GO
SELECT * FROM dbo.fn_students_in_dept(1);
GO

-- 3) Procedure ที่มีพารามิเตอร์ OUTPUT (เทียบได้กับ OUT / INOUT)
CREATE OR ALTER PROCEDURE sp_dept_stats
  @dept_id INT,
  @count   INT OUTPUT,
  @avg_gpa DECIMAL(3,2) OUTPUT
AS
BEGIN
  SELECT @count = COUNT(*), @avg_gpa = AVG(gpa) FROM students WHERE dept_id = @dept_id;
END;
GO
DECLARE @c INT, @a DECIMAL(3,2);
EXEC sp_dept_stats @dept_id = 1, @count = @c OUTPUT, @avg_gpa = @a OUTPUT;
SELECT @c AS students, @a AS avg_gpa;
GO

-- 4) Procedure หลายขั้นตอน: TRY...CATCH + Transaction
CREATE OR ALTER PROCEDURE sp_update_score
  @student_id VARCHAR(10), @subject_id VARCHAR(10), @new_score INT, @changed_by NVARCHAR(30)
AS
BEGIN
  SET NOCOUNT ON;
  BEGIN TRY
    BEGIN TRANSACTION;
    DECLARE @old_score INT;
    SELECT @old_score = score FROM enrollments
    WHERE student_id = @student_id AND subject_id = @subject_id;
    IF @@ROWCOUNT = 0
      THROW 50001, N'ไม่พบการลงทะเบียนของนักศึกษาในวิชานี้', 1;

    INSERT INTO score_log (student_id, subject_id, old_score, new_score, changed_by)
    VALUES (@student_id, @subject_id, @old_score, @new_score, @changed_by);

    UPDATE enrollments SET score = @new_score
    WHERE student_id = @student_id AND subject_id = @subject_id;
    COMMIT;
  END TRY
  BEGIN CATCH
    IF @@TRANCOUNT &gt; 0 ROLLBACK;
    THROW;
  END CATCH
END;
GO
EXEC sp_update_score '6703', 'DB301', 150, N'อ.สมพร';
GO
SELECT COUNT(*) AS log_rows FROM score_log;
GO
EXEC sp_update_score '6703', 'DB301', 52, N'อ.สมพร';
SELECT log_id, student_id, old_score, new_score FROM score_log;
GO

-- 5) สิทธิ์: ผู้ใช้ teacher เรียก Procedure ได้ แต่แก้ตารางโดยตรงไม่ได้
CREATE USER teacher WITHOUT LOGIN;
GRANT EXECUTE ON sp_update_score TO teacher;
GO
EXECUTE AS USER = 'teacher';
EXEC sp_update_score '6703', 'DB301', 55, N'teacher';
UPDATE enrollments SET score = 100 WHERE student_id = '6703';
GO
REVERT;
SELECT student_id, subject_id, score FROM enrollments WHERE student_id = '6703';
GO</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose --profile mssql up -d mssql
docker compose exec mssql /opt/mssql-tools18/bin/sqlcmd -C -S localhost -U sa -P "Lab#12345" -i /labs/11-mssql-routines.sql -W</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ตัดมาเฉพาะส่วนสำคัญ)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>student_id subject_id score grade
---------- ---------- ----- -----
6701 DB301 82 4
6702 DB301 95 4
6703 DB301 48 0
6704 ACC201 78 3
students avg_gpa
-------- -------
3 3.17
Msg 547, Level 16, State 1, Procedure sp_update_score, Line 19
The UPDATE statement conflicted with the CHECK constraint "CK__enrollmen__score__...".
log_rows
--------
0
log_id student_id old_score new_score
------ ---------- --------- ---------
2 6703 48 52
Msg 229, Level 14, State 5
The UPDATE permission was denied on the object 'enrollments', database 'college', schema 'dbo'.
student_id subject_id score
---------- ---------- -----
6703 DB301 55</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> T-SQL ใช้ <code class="inline-code">@</code> นำหน้าทั้งพารามิเตอร์และตัวแปร ใช้ <code class="inline-code">OUTPUT</code> แทน OUT เรียกด้วย <code class="inline-code">EXEC</code> แทน CALL และ Function ต้องเรียกพร้อมชื่อ Schema (<code class="inline-code">dbo.fn_grade</code>) เช่นเดียวกับ MySQL ต้องเขียน Transaction พร้อม <code class="inline-code">TRY...CATCH</code> เองจึงจะยกเลิกทุกขั้นตอน (log_rows = 0) ส่วน teacher แก้คะแนนผ่าน Procedure ได้ (55) แต่ UPDATE ตารางโดยตรงถูกปฏิเสธ (หลังรอ SQL Server เริ่มทำงานประมาณ 30 วินาทีจึงรันคำสั่ง sqlcmd)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 9</div>
                    <div class="step-detail">
                        <strong>สรุปผลการทดลองและปิดห้องปฏิบัติการ</strong>
                        <div class="table-scroll">
                        <table class="grading-table wide" style="margin: 15px 0;">
                            <tr><th width="24%">ผลการทดลอง</th><th>MySQL 8.4</th><th>PostgreSQL 18</th><th>SQL Server 2025</th></tr>
                            <tr><td>เรียก Procedure / รับค่า OUT</td><td><code class="inline-code">CALL sp(1, @x);</code> แล้ว <code class="inline-code">SELECT @x;</code></td><td><code class="inline-code">CALL sp(1, NULL);</code> แสดงเป็นตาราง</td><td><code class="inline-code">EXEC sp 1, @x OUTPUT;</code></td></tr>
                            <tr><td>ข้อผิดพลาดที่กำหนดเอง</td><td>SIGNAL → ERROR 1644 (45000)</td><td>RAISE EXCEPTION → SQLSTATE P0001</td><td>THROW → Msg 50001</td></tr>
                            <tr><td>ผิดพลาดกลางทางโดยไม่เขียน Transaction</td><td>✖ ขั้นที่ทำไปแล้วค้างอยู่ (ต้องใช้ HANDLER + ROLLBACK)</td><td>✔ ยกเลิกทั้งหมดอัตโนมัติ</td><td>✖ ต้องใช้ TRY...CATCH + ROLLBACK</td></tr>
                            <tr><td>ผู้ใช้ที่มีแต่สิทธิ์ EXECUTE แก้ตารางโดยตรง</td><td>✖ ERROR 1142</td><td>✖ permission denied</td><td>✖ Msg 229</td></tr>
                            <tr><td>สิทธิ์ที่ Routine ใช้ทำงาน (ค่าเริ่มต้น)</td><td>DEFINER</td><td>INVOKER (ต้องตั้ง SECURITY DEFINER)</td><td>Ownership Chaining</td></tr>
                            <tr><td>สิทธิ์ EXECUTE ของผู้ใช้ทั่วไป (ค่าเริ่มต้น)</td><td>ไม่มี ต้อง GRANT</td><td>มี (PUBLIC) ต้อง REVOKE</td><td>ไม่มี ต้อง GRANT</td></tr>
                        </table>
                        </div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose --profile "*" down        # หยุดและลบ Container (ข้อมูลใน Volume ยังอยู่)
docker compose --profile "*" down -v     # ลบข้อมูลทั้งหมด เพื่อเริ่มใหม่ตั้งแต่ต้น</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ข้อผิดพลาดที่พบบ่อยในหน่วยนี้และวิธีแก้</span>
                            <ul style="margin: 10px 0 0 20px; overflow-wrap: anywhere;">
                                <li><strong><code>ERROR 1064 ... near '' at line 5</code> ขณะสร้าง Routine ใน MySQL</strong> — ลืม <code>DELIMITER $$</code> โปรแกรม mysql จึงส่งคำสั่งไปเมื่อพบ <code>;</code> ตัวแรกภายใน Routine</li>
                                <li><strong><code>ERROR 1418 ... none of DETERMINISTIC, NO SQL, or READS SQL DATA</code></strong> — เพิ่ม <code>DETERMINISTIC</code> (คำนวณจากค่าเข้าเท่านั้น) หรือ <code>READS SQL DATA</code> (อ่านตาราง) ในส่วนหัวของ Function</li>
                                <li><strong><code>ERROR 1304 PROCEDURE ... already exists</code> / <code>function ... already exists with same argument types</code></strong> — MySQL ใช้ <code>DROP PROCEDURE IF EXISTS</code> ก่อนสร้าง ส่วน PostgreSQL ใช้ <code>CREATE OR REPLACE</code></li>
                                <li><strong><code>cannot change return type of existing function</code> (PostgreSQL)</strong> — CREATE OR REPLACE เปลี่ยนชนิดค่าที่ส่งกลับไม่ได้ ต้อง <code>DROP FUNCTION</code> แล้วสร้างใหม่</li>
                                <li><strong><code>... is a procedure</code> คำแนะนำ: To call a procedure, use CALL</strong> — ใช้ SELECT กับ Procedure ให้เปลี่ยนเป็น CALL (กลับกัน Function ต้องใช้ SELECT)</li>
                                <li><strong><code>ERROR 1318 Incorrect number of arguments</code> / <code>procedure sp_x(...) does not exist</code></strong> — จำนวนหรือชนิดของค่าที่ส่งไม่ตรงกับพารามิเตอร์ ตรวจลำดับและอย่าลืมตำแหน่งของ OUT</li>
                                <li><strong><code>ERROR 1414 OUT or INOUT argument ... is not a variable</code> (MySQL)</strong> — ตำแหน่งของ OUT / INOUT ต้องส่งตัวแปร เช่น <code>@count</code> ส่งค่าคงที่ไม่ได้</li>
                                <li><strong><code>column reference "student_id" is ambiguous</code> (PostgreSQL)</strong> — ชื่อพารามิเตอร์หรือตัวแปรซ้ำกับชื่อคอลัมน์ ให้ตั้งชื่อขึ้นต้นด้วย <code>p_</code> / <code>v_</code> และใส่ชื่อย่อตารางหน้าคอลัมน์</li>
                                <li><strong>ตัวแปรเป็น NULL โดยไม่คาดคิด</strong> — SELECT ... INTO ไม่พบข้อมูล ตรวจด้วย <code>IF NOT FOUND</code> (PostgreSQL) หรือ <code>IF v_x IS NULL</code> และระวังการคำนวณกับ NULL ซึ่งได้ผลเป็น NULL เสมอ</li>
                                <li><strong><code>permission denied for table ...</code> ขณะ CALL (PostgreSQL)</strong> — Procedure เป็น INVOKER ให้ใช้ <code>ALTER PROCEDURE ... SECURITY DEFINER</code></li>
                                <li><strong><code>could not find driver</code> ในโปรแกรม PHP</strong> — ไม่มีส่วนขยาย pdo_mysql ให้รันผ่านบริการ <code>app</code> ของ Lab ซึ่งติดตั้งไว้แล้ว</li>
                                <li><strong>Run SQL ในหน้าเว็บขึ้น <code>function fn_grade(integer) does not exist</code></strong> — ตัวอย่างนั้นต้องใช้ Routine จากตัวอย่างก่อนหน้า (หรือเพิ่งกดคืนค่าฐานข้อมูล) ให้กด Run ตัวอย่างก่อนหน้าตามลำดับ</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล (Assignment)</h3>
                <p><strong>ใบงานที่ 4: พัฒนา Function และ Stored Procedure สำหรับระบบทะเบียนวิทยาลัย</strong></p>
                <br>
                <p><strong>สถานการณ์:</strong> งานทะเบียนต้องการให้เว็บไซต์และแอปมือถือใช้กฎชุดเดียวกัน จึงให้นักศึกษาเขียน Routine ไว้ในฐานข้อมูลตัวอย่างของหน่วยนี้</p>
                <p><strong>คำสั่ง:</strong> เขียนคำสั่ง SQL ลงไฟล์ <code class="inline-code">assignment4.sql</code> ทดสอบด้วย Run SQL ในหน้าเว็บ (PostgreSQL)</p>
                <ul style="margin-left: 20px;">
                    <li><strong>Function 1: <code class="inline-code">fn_grade_text(p_score)</code></strong> คืนข้อความผลการเรียน: 80 ขึ้นไป "ดีเยี่ยม", 70-79 "ดี", 60-69 "พอใช้", 50-59 "ผ่าน", ต่ำกว่า 50 "ไม่ผ่าน" และ <strong>ถ้ายังไม่มีคะแนน (NULL) ให้คืน "รอผล"</strong> แล้วใช้ในคำสั่ง SELECT แสดงผลการเรียนของนักศึกษาทุกคน</li>
                    <li><strong>Function 2: <code class="inline-code">fn_dept_avg_score(p_dept_id)</code></strong> คืนคะแนนเฉลี่ยทุกวิชาของนักศึกษาในแผนกที่ระบุ (ใช้ตัวแปรและ SELECT ... INTO) แล้วใช้ใน SELECT แสดงชื่อแผนกพร้อมคะแนนเฉลี่ย</li>
                    <li><strong>Procedure 1: <code class="inline-code">sp_withdraw(p_student_id, p_subject_id)</code></strong> ถอนรายวิชา โดยต้องตรวจว่า (1) มีการลงทะเบียนจริง (2) <strong>วิชาที่มีคะแนนแล้วถอนไม่ได้</strong> ถ้าไม่ผ่านให้แจ้งด้วย RAISE EXCEPTION ที่มีข้อความชัดเจน</li>
                    <li><strong>Procedure 2: <code class="inline-code">sp_change_status(IN p_student_id, IN p_new_status, OUT p_old_status)</code></strong> เปลี่ยนสถานะนักศึกษา รับได้เฉพาะ "กำลังศึกษา", "พักการเรียน", "สำเร็จการศึกษา" และส่งสถานะเดิมกลับทางพารามิเตอร์ OUT</li>
                    <li>ให้สิทธิ์ EXECUTE ของ <code class="inline-code">sp_withdraw</code> แก่ <code class="inline-code">registrar</code> แล้วทดสอบด้วย <code class="inline-code">SET ROLE</code> ให้ครบ: เรียก Procedure ได้, ลบข้อมูลในตาราง enrollments โดยตรงไม่ได้, บทบาทอื่นเรียกไม่ได้</li>
                    <li>เขียน Function 1 และ Procedure 1 เป็นไวยากรณ์ <strong>MySQL</strong> ลงไฟล์ <code class="inline-code">assignment4-mysql.sql</code> แล้วทดสอบใน Routine Lab</li>
                    <li>(ท้าทาย) สร้าง <code class="inline-code">sp_transfer_dept</code> ย้ายแผนกนักศึกษาพร้อมบันทึกประวัติลงตารางใหม่ โดยต้องสำเร็จทั้งสองขั้นหรือไม่ทำเลย หรือแก้ <code class="inline-code">app/enroll.php</code> ให้เรียก <code class="inline-code">sp_withdraw</code> ของ MySQL</li>
                    <li>ตอบคำถามท้ายใบงาน: (1) งานแบบใดควรเขียนเป็น Function และแบบใดควรเป็น Procedure ยกตัวอย่างจากระบบที่ตนเองรู้จักอย่างละ 1 งาน (2) เหตุใดการให้สิทธิ์ EXECUTE จึงปลอดภัยกว่าการให้สิทธิ์ UPDATE ตาราง (3) MySQL และ PostgreSQL ต่างกันอย่างไรเมื่อ Procedure ผิดพลาดกลางทาง</li>
                </ul>
                <p>ส่งไฟล์ <code class="inline-code">assignment4.sql</code>, <code class="inline-code">assignment4-mysql.sql</code> พร้อมภาพหน้าจอผลการทดสอบ <strong>ทั้งกรณีสำเร็จและกรณีผิดพลาด</strong> ของทุก Routine และคำตอบเป็นไฟล์ PDF</p>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• Function ทั้ง 2 ตัวถูกต้องตามเงื่อนไข จัดการค่า NULL ได้ และนำไปใช้ในคำสั่ง SELECT ได้ (1.5 คะแนน)</li>
                    <li>• Procedure ทั้ง 2 ตัวส่งผ่านพารามิเตอร์ IN / OUT ถูกต้อง ตรวจเงื่อนไขและแจ้งข้อผิดพลาดได้ครบทุกกรณี (1.5 คะแนน)</li>
                    <li>• ใช้ GRANT EXECUTE ได้ถูกต้อง พร้อมหลักฐานการทดสอบสิทธิ์ทั้งกรณีผ่านและถูกปฏิเสธ (0.5 คะแนน)</li>
                    <li>• เขียนและทดสอบ Routine ใน MySQL ได้ และอธิบายความแตกต่างของไวยากรณ์ (1 คะแนน)</li>
                    <li>• ตอบคำถามท้ายใบงาน ความเป็นระเบียบของไฟล์ คอมเมนต์อธิบายคำสั่ง และความตรงต่อเวลา (0.5 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script type="text/plain" id="sql-seed">
-- ฐานข้อมูลตัวอย่าง: วิทยาลัยเทคโนโลยีฐานข้อมูลพรชัยอุปถัมภ์ (ใช้ทั้งหน่วยที่ 4)
CREATE TABLE departments (
  dept_id   INT PRIMARY KEY,
  dept_name VARCHAR(60) NOT NULL
);
CREATE TABLE students (
  student_id VARCHAR(10) PRIMARY KEY,
  first_name VARCHAR(40) NOT NULL,
  last_name  VARCHAR(40) NOT NULL,
  dept_id    INT REFERENCES departments(dept_id),
  gpa        NUMERIC(3,2),
  phone      VARCHAR(12),
  id_card    VARCHAR(13),
  status     VARCHAR(20) NOT NULL DEFAULT 'กำลังศึกษา'
);
CREATE TABLE subjects (
  subject_id   VARCHAR(10) PRIMARY KEY,
  subject_name VARCHAR(80) NOT NULL,
  credit       INT NOT NULL
);
CREATE TABLE enrollments (
  student_id VARCHAR(10) REFERENCES students(student_id),
  subject_id VARCHAR(10) REFERENCES subjects(subject_id),
  semester   VARCHAR(6) NOT NULL,
  score      INT CHECK (score BETWEEN 0 AND 100),
  PRIMARY KEY (student_id, subject_id, semester)
);
CREATE TABLE teachers (
  teacher_id INT PRIMARY KEY,
  full_name  VARCHAR(80) NOT NULL,
  dept_id    INT REFERENCES departments(dept_id),
  salary     NUMERIC(10,2) NOT NULL
);

INSERT INTO departments VALUES
  (1, 'เทคโนโลยีสารสนเทศ'), (2, 'การบัญชี'), (3, 'ช่างไฟฟ้า');
INSERT INTO students VALUES
  ('6701', 'สมชาย',  'ใจดี',     1, 3.45, '081-111-1111', '1100100000011', 'กำลังศึกษา'),
  ('6702', 'สมหญิง', 'รักเรียน', 1, 3.90, '081-111-1112', '1100100000012', 'กำลังศึกษา'),
  ('6703', 'สมศักดิ์', 'ตั้งใจ',   1, 2.15, '081-111-1113', '1100100000013', 'กำลังศึกษา'),
  ('6704', 'มานี',   'มีนา',     2, 3.20, '081-111-1114', '1100100000014', 'กำลังศึกษา'),
  ('6705', 'ปิติ',   'ชูใจ',     2, 1.85, '081-111-1115', '1100100000015', 'พักการเรียน'),
  ('6706', 'วีระ',   'กล้าหาญ',  3, 2.75, '081-111-1116', '1100100000016', 'กำลังศึกษา'),
  ('6707', 'ชูใจ',   'ใฝ่รู้',    3, 3.05, '081-111-1117', '1100100000017', 'กำลังศึกษา'),
  ('6708', 'ดวงใจ',  'แสนดี',    1, 3.60, '081-111-1118', '1100100000018', 'สำเร็จการศึกษา');
INSERT INTO subjects VALUES
  ('DB301', 'เทคโนโลยีการจัดการฐานข้อมูล', 3),
  ('WEB302', 'การพัฒนาเว็บ Front-End', 3),
  ('ACC201', 'การบัญชีเบื้องต้น', 2),
  ('ELE210', 'วงจรไฟฟ้า', 3);
INSERT INTO enrollments VALUES
  ('6701','DB301','1/2569',82), ('6701','WEB302','1/2569',75),
  ('6702','DB301','1/2569',95), ('6702','WEB302','1/2569',91),
  ('6703','DB301','1/2569',48), ('6703','WEB302','1/2569',55),
  ('6704','ACC201','1/2569',78), ('6704','DB301','1/2569',66),
  ('6705','ACC201','1/2569',40),
  ('6706','ELE210','1/2569',70), ('6707','ELE210','1/2569',88),
  ('6708','DB301','1/2569',90);
INSERT INTO teachers VALUES
  (101, 'อ.สมพร วิชาการ', 1, 32500.00),
  (102, 'อ.ประเสริฐ บัญชีดี', 2, 28750.00),
  (103, 'อ.วิทยา ไฟแรง', 3, 30100.00);

-- บทบาท (Role) ของผู้ใช้กลุ่มต่าง ๆ สำหรับทดลองเรื่องความปลอดภัย
CREATE ROLE registrar;   -- เจ้าหน้าที่งานทะเบียน
CREATE ROLE teacher;     -- ครูผู้สอน
CREATE ROLE web_portal;  -- เว็บไซต์ประกาศผลสำหรับนักศึกษา

-- ตารางบันทึกประวัติการแก้ไขคะแนน (Stored Procedure เป็นผู้บันทึก)
CREATE TABLE score_log (
  log_id     SERIAL PRIMARY KEY,
  student_id VARCHAR(10) NOT NULL,
  subject_id VARCHAR(10) NOT NULL,
  old_score  INT,
  new_score  INT,
  changed_by VARCHAR(30) NOT NULL,
  changed_at TIMESTAMP NOT NULL DEFAULT now()
);
    </script>
    <script>
    // ตัวจำลองการรับส่งระหว่างโปรแกรมกับฐานข้อมูล (เรื่องที่ 4.1) — ตัวเลขเวลาเป็นค่าสมมติเพื่อการเปรียบเทียบ
    (function () {
      const sim = document.getElementById("rt-sim");
      if (!sim) return;
      const NET_MS = 20, WORK_MS = 1, STEP = 650;
      const steps = [
        { sql: "① SELECT status FROM students", work: "ตรวจสถานะนักศึกษา" },
        { sql: "② SELECT 1 FROM subjects", work: "ตรวจว่ามีรายวิชา" },
        { sql: "③ SELECT 1 FROM enrollments", work: "ตรวจว่ายังไม่เคยลงทะเบียน" },
        { sql: "④ INSERT INTO enrollments", work: "บันทึกการลงทะเบียน" },
      ];
      const $ = (s) => sim.querySelector(s);
      const buttons = sim.querySelectorAll("button[data-mode]");
      const packet = $(".rt-packet"), wire = $(".rt-wire");
      const sayApp = $('[data-say="app"]'), sayDb = $('[data-say="db"]');
      const nodeApp = $('[data-node="app"]'), nodeDb = $('[data-node="db"]');
      const tripsEl = $("[data-trips]"), msEl = $("[data-ms]");
      const sleep = (ms) => new Promise((r) => setTimeout(r, ms));
      let trips = 0, ms = 0;
      const show = () => { tripsEl.textContent = trips; msEl.textContent = ms; };

      // เคลื่อนกล่องข้อความไปตามเส้น: toDb = true คือจากโปรแกรมไปฐานข้อมูล
      async function send(label, toDb) {
        packet.textContent = label;
        packet.classList.toggle("back", !toDb);
        packet.style.transition = "none";
        packet.style.left = toDb ? "0px" : Math.max(wire.clientWidth - packet.offsetWidth, 0) + "px";
        packet.style.opacity = "1";
        packet.offsetWidth; // บังคับให้เบราว์เซอร์วาดตำแหน่งเริ่มต้นก่อนเริ่มเคลื่อน
        packet.style.transition = "";
        packet.style.left = toDb ? Math.max(wire.clientWidth - packet.offsetWidth, 0) + "px" : "0px";
        await sleep(STEP);
        packet.style.opacity = "0";
      }
      async function work(text) {
        nodeDb.classList.add("busy");
        sayDb.textContent = "กำลังทำ: " + text;
        ms += WORK_MS; show();
        await sleep(STEP * 0.7);
        nodeDb.classList.remove("busy");
      }
      async function run(mode) {
        buttons.forEach((b) => (b.disabled = true));
        trips = 0; ms = 0; show();
        sayDb.textContent = "รอรับคำสั่ง";
        if (mode === "app") {
          for (const s of steps) {
            sayApp.textContent = "ส่ง: " + s.sql;
            await send(s.sql, true);
            await work(s.work);
            await send("ผลลัพธ์", false);
            trips++; ms += NET_MS; show();
            sayApp.textContent = "ได้ผลแล้ว ตัดสินใจขั้นต่อไปในโปรแกรม";
            await sleep(STEP * 0.4);
          }
        } else {
          sayApp.textContent = "ส่ง: CALL sp_enroll('6706','DB301','1/2569')";
          await send("CALL sp_enroll(...)", true);
          for (const s of steps) await work("⚙ sp_enroll " + s.sql.slice(0, 1) + " " + s.work);
          await send("สำเร็จ", false);
          trips++; ms += NET_MS; show();
        }
        sayApp.textContent = "เสร็จสิ้น: ลงทะเบียนเรียบร้อย";
        sayDb.textContent = "รอรับคำสั่ง";
        sim.querySelector('[data-result="' + mode + '"]').textContent = trips + " รอบ, " + ms + " ms";
        buttons.forEach((b) => (b.disabled = false));
      }
      buttons.forEach((b) => b.addEventListener("click", () => run(b.dataset.mode)));
    })();
    </script>
    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/sql-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/sql-runner.js"); ?>"></script>
</body>

</html>
