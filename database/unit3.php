<?php
$base_dir = "../"; // ถอยกลับ 1 ชั้นเพื่อไปหาโฟลเดอร์หลัก
$active_nav = "database"; // เปิดสถานะเมนูที่วิชา เทคโนโลยีการจัดการฐานข้อมูล
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 3: การจัดการมุมมองข้อมูลด้วย View</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo filemtime(__DIR__ . "/../assets/css/style.css"); ?>">
    <style>
        .lab-tag { display: inline-block; border-radius: 999px; padding: 1px 10px; font-size: 0.8rem; font-weight: 700; color: #fff; margin-right: 4px; }
        .t-mysql { background: #2563eb; } .t-pg { background: #0891b2; } .t-mongo { background: #15803d; } .t-mssql { background: #b45309; }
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
            <h2>หน่วยที่ 3: การจัดการมุมมองข้อมูลด้วย View</h2>
            <p>สัปดาห์ที่ 4 | เวลาเรียน 5 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p>
                        <strong>View (มุมมองข้อมูล)</strong> คือ "ตารางเสมือน" ที่สร้างจากคำสั่ง SELECT ฐานข้อมูลเก็บเพียงคำสั่ง ไม่ได้เก็บข้อมูลซ้ำ ทุกครั้งที่เรียกใช้จะดึงข้อมูลล่าสุดจากตารางจริง View ช่วยให้คำสั่งที่ซับซ้อน (เช่น JOIN หลายตาราง) ใช้ซ้ำได้ง่ายเหมือนตารางเดียว และเป็นเครื่องมือสำคัญด้าน <strong>ความมั่นคงปลอดภัยของข้อมูล</strong> เพราะสามารถซ่อนคอลัมน์ กรองแถว ปิดบังข้อมูลส่วนบุคคล แล้วให้สิทธิ์ผู้ใช้เข้าถึงเฉพาะ View โดยไม่ต้องให้สิทธิ์ตารางจริง
                    </p>
                    <p>
                        หน่วยนี้ฝึกเขียนคำสั่ง View ได้ทันทีในหน้าเว็บด้วย <strong>PostgreSQL ตัวจริงที่ทำงานในเบราว์เซอร์</strong> (กด ▶ Run SQL แล้วเห็นผลทันทีแบบ W3Schools) เปรียบเทียบไวยากรณ์และพฤติกรรมของ View ใน MySQL, MariaDB, PostgreSQL, SQL Server, Oracle, SQLite, MongoDB, ClickHouse, Redis และ Firebase แล้วทดลองจริงด้วย Docker โดยสร้างผู้ใช้ที่มีสิทธิ์จำกัดเพื่อพิสูจน์ว่า View ป้องกันข้อมูลได้จริง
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
                        <td>1. อธิบายความหมาย ประโยชน์ และข้อจำกัดของ View และ Materialized View ได้<br>2. อธิบายไวยากรณ์การสร้าง แก้ไข และลบ View รวมถึงความแตกต่างของคำสั่งในระบบฐานข้อมูลต่าง ๆ ได้</td>
                    </tr>
                    <tr>
                        <td><strong>ด้านทักษะ (Practice - P)</strong></td>
                        <td>1. สร้าง แก้ไข และลบ View ที่ซ่อนคอลัมน์ กรองแถว รวมหลายตาราง และสรุปผลข้อมูลได้<br>2. ใช้ View ร่วมกับ GRANT/REVOKE และ WITH CHECK OPTION เพื่อควบคุมสิทธิ์และความถูกต้องของข้อมูลได้<br>3. ทดสอบ View ใน MySQL, PostgreSQL, MongoDB และ SQL Server ด้วย Docker ได้</td>
                    </tr>
                    <tr>
                        <td><strong>ด้านเจตคติ (Attitude - A)</strong></td>
                        <td>1. ตระหนักถึงการคุ้มครองข้อมูลส่วนบุคคล (PDPA) และให้สิทธิ์ตามหลัก Least Privilege<br>2. ทดสอบสิทธิ์ของผู้ใช้ทุกครั้งก่อนนำระบบไปใช้งานจริง</td>
                    </tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 3</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#sample-db">ฐานข้อมูลตัวอย่างและวิธีใช้ Run SQL</a></li>
                    <li><a href="#topic-3-1">เรื่องที่ 3.1: View คืออะไร ประโยชน์และข้อจำกัด</a></li>
                    <li><a href="#topic-3-2">เรื่องที่ 3.2: ไวยากรณ์และการสร้าง View</a></li>
                    <li><a href="#topic-3-3">เรื่องที่ 3.3: การแก้ไข เปลี่ยนชื่อ ลบ และดูรายละเอียด View</a></li>
                    <li><a href="#topic-3-4">เรื่องที่ 3.4: View ที่แก้ไขข้อมูลได้ (Updatable View) และ WITH CHECK OPTION</a></li>
                    <li><a href="#topic-3-5">เรื่องที่ 3.5: การประยุกต์ใช้ View เพื่อความมั่นคงปลอดภัย</a></li>
                    <li><a href="#topic-3-6">เรื่องที่ 3.6: Materialized View — View ที่เก็บผลลัพธ์จริง</a></li>
                    <li><a href="#topic-3-7">เรื่องที่ 3.7: เปรียบเทียบ View ในระบบฐานข้อมูลต่าง ๆ</a></li>
                    <li><a href="#playground">SQL Playground: ทดลองเขียนเอง</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: View Lab — ทดสอบ View และสิทธิ์ผู้ใช้จริงใน 4 ฐานข้อมูลด้วย Docker (9 ขั้นตอน)</a></li>
                </ul>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="sample-db">
                <h3>🧪 ฐานข้อมูลตัวอย่างและวิธีใช้ Run SQL</h3>
                <p>ทุกตัวอย่างในหน่วยนี้ใช้ฐานข้อมูล <strong>"วิทยาลัยเทคโนโลยีฐานข้อมูลพรชัยอุปถัมภ์"</strong> 5 ตาราง ซึ่งมีทั้งข้อมูลทั่วไปและข้อมูลที่ต้องปกป้อง (เบอร์โทร เลขบัตรประชาชน เงินเดือน) คลิกชื่อตารางเพื่อดูข้อมูล:</p>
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
                <div id="sql-db-panel">
                    <strong>▶ วิธีใช้: กด Run SQL ได้ทันทีในหน้าเว็บ (เหมือน W3Schools "Try it Yourself")</strong>
                    <ul style="margin: 8px 0 8px 20px; line-height: 1.8;">
                        <li>กล่องโค้ดที่มีปุ่ม <strong style="color:#16a34a;">▶ Run SQL</strong> รันด้วย <strong>PostgreSQL 18 ตัวจริง</strong> ที่ทำงานในเบราว์เซอร์ (PGlite) ไม่ต้องติดตั้งอะไร การกดครั้งแรกจะดาวน์โหลดประมาณ 5 MB</li>
                        <li><strong>คลิกแก้ไขโค้ดในกล่องได้</strong> รันหลายคำสั่งได้โดยคั่นด้วย <code class="inline-code">;</code> ถ้าคำสั่งใดผิดจะหยุดที่คำสั่งนั้นและแจ้ง Error พร้อมรหัส SQLSTATE</li>
                        <li>ทุกกล่องใช้ <strong>ฐานข้อมูลเดียวกัน</strong> View ที่สร้างในกล่องหนึ่งใช้ในกล่องอื่นได้ และหายไปเมื่อรีเฟรชหน้าเว็บ</li>
                        <li>มีบทบาท (Role) สำหรับทดลองเรื่องสิทธิ์ไว้แล้ว 3 บทบาท: <code class="inline-code">registrar</code> (เจ้าหน้าที่ทะเบียน), <code class="inline-code">teacher</code> (ครู), <code class="inline-code">web_portal</code> (เว็บประกาศผล) ทุกครั้งที่กด Run จะเริ่มด้วยผู้ใช้ <code class="inline-code">postgres</code> (ผู้ดูแลระบบ)</li>
                    </ul>
                    <button type="button" data-sql-open>เปิดฐานข้อมูล</button>
                    <button type="button" data-sql-reset>↺ คืนค่าฐานข้อมูลตัวอย่าง</button>
                    <span class="sql-db-status" style="font-size:0.9rem;"></span>
                    <div style="font-size:0.85rem; margin-top:8px;"><strong>ฐานข้อมูลของคุณ:</strong> ▦ = ตาราง, <span style="color:#15803d;">👁 = View</span>, <span style="color:#6d28d9;">📦 = Materialized View</span></div>
                    <div class="sql-db-list"></div>
                </div>
                <p>ทดลองกด Run เพื่อดูข้อมูลนักศึกษาทั้งหมดจากตารางจริง:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT * FROM students;</pre>
</div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <!-- ===================== 3.1 ===================== -->
                <h4 class="topic-title" id="topic-3-1">เรื่องที่ 3.1: View คืออะไร ประโยชน์และข้อจำกัด</h4>
                <p>
                    <strong>View</strong> คือวัตถุในฐานข้อมูลที่ตั้งชื่อให้กับคำสั่ง SELECT หนึ่งคำสั่ง ผู้ใช้เรียกใช้ View ได้เหมือนตาราง (<code class="inline-code">SELECT * FROM ชื่อView</code>) แต่ View <strong>ไม่ได้เก็บข้อมูลไว้เอง</strong> เมื่อมีคนเรียกใช้ ฐานข้อมูลจะนำคำสั่ง SELECT ที่เก็บไว้ไปดึงข้อมูลจากตารางจริง (Base Table) ทันที ข้อมูลใน View จึงเป็นปัจจุบันเสมอ ดังรูปที่ 3.1
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit3-view-concept.svg" alt="แผนภาพตาราง students, enrollments, subjects ถูกรวมด้วยคำสั่ง SELECT ใน View v_transcript แล้วผู้ใช้เห็นเป็นตารางเดียว" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 3.1:</strong> View เก็บเพียงคำสั่ง SELECT และดึงข้อมูลสดจากตารางจริงทุกครั้งที่เรียกใช้
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="22%">ประโยชน์</th><th>คำอธิบาย</th><th width="28%">ตัวอย่างในหน่วยนี้</th></tr>
                    <tr><td><strong>1. ทำให้คำสั่งง่ายขึ้น</strong></td><td>เก็บคำสั่ง JOIN หลายตารางหรือการคำนวณที่ซับซ้อนไว้ครั้งเดียว ผู้ใช้เรียกใช้สั้น ๆ</td><td><code class="inline-code">v_transcript</code> รวม 3 ตาราง + คำนวณเกรด</td></tr>
                    <tr><td><strong>2. ความมั่นคงปลอดภัย</strong></td><td>ซ่อนคอลัมน์ กรองแถว ปิดบังข้อมูล แล้วให้สิทธิ์เฉพาะ View</td><td><code class="inline-code">v_student_contact</code> สำหรับเจ้าหน้าที่ทะเบียน</td></tr>
                    <tr><td><strong>3. ความสม่ำเสมอของข้อมูล</strong></td><td>ทุกคนใช้สูตรคำนวณเดียวกัน (เช่น เกณฑ์เกรด) ไม่ต้องเขียนเองแล้วได้ผลต่างกัน</td><td>เกรดจาก <code class="inline-code">CASE</code> ใน View</td></tr>
                    <tr><td><strong>4. ความเป็นอิสระของข้อมูล</strong></td><td>แก้โครงสร้างตารางจริงได้โดยไม่กระทบโปรแกรมที่ใช้ View (แก้เฉพาะคำสั่งใน View)</td><td>ใช้ <code class="inline-code">CREATE OR REPLACE VIEW</code></td></tr>
                    <tr><td><strong>5. ตั้งชื่อที่สื่อความหมาย</strong></td><td>เปลี่ยนชื่อคอลัมน์ให้อ่านง่ายหรือเป็นมาตรฐานสำหรับรายงาน</td><td><code class="inline-code">... AS full_name</code></td></tr>
                </table>
                <p><strong>ข้อจำกัดที่ต้องรู้:</strong> View ที่ซับซ้อนมากต้องคำนวณใหม่ทุกครั้งที่เรียกใช้ (ใช้ Materialized View ช่วยได้), View ที่มี GROUP BY / DISTINCT / ฟังก์ชันรวม แก้ไขข้อมูลผ่าน View ไม่ได้ และถ้าลบหรือเปลี่ยนตารางจริงที่ View อ้างถึง View อาจใช้งานไม่ได้</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="22%"></th><th>ตาราง (Table)</th><th>View</th><th>Materialized View</th></tr>
                    <tr><td>เก็บข้อมูลจริง</td><td>✔</td><td>✖ เก็บแค่คำสั่ง</td><td>✔ เก็บผลลัพธ์</td></tr>
                    <tr><td>ข้อมูลเป็นปัจจุบัน</td><td>✔</td><td>✔ เสมอ</td><td>✖ ต้อง REFRESH</td></tr>
                    <tr><td>ความเร็วเมื่อคำสั่งซับซ้อน</td><td>-</td><td>ช้า (คำนวณทุกครั้ง)</td><td>เร็ว</td></tr>
                    <tr><td>ใช้พื้นที่ดิสก์</td><td>✔</td><td>แทบไม่ใช้</td><td>✔</td></tr>
                </table>
                <p class="w3-ref">📚 อ่านเพิ่มเติมที่ W3Schools: <a href="https://www.w3schools.com/sql/sql_view.asp" target="_blank" rel="noopener">SQL Views</a> · <a href="https://www.w3schools.com/postgresql/index.php" target="_blank" rel="noopener">PostgreSQL Tutorial</a> · <a href="https://www.w3schools.com/mysql/mysql_view.asp" target="_blank" rel="noopener">MySQL Views</a></p>

                <!-- ===================== 3.2 ===================== -->
                <h4 class="topic-title" id="topic-3-2">เรื่องที่ 3.2: ไวยากรณ์และการสร้าง View</h4>
                <div class="syntax-box">CREATE VIEW ชื่อview [(ชื่อคอลัมน์1, ชื่อคอลัมน์2, ...)] AS
SELECT คอลัมน์ ...
FROM ตาราง ...
[WHERE เงื่อนไข]
[WITH CHECK OPTION];</div>
                <p>ตั้งชื่อ View ให้แยกออกจากตารางได้ง่าย นิยมขึ้นต้นด้วย <code class="inline-code">v_</code> หรือ <code class="inline-code">vw_</code> <strong>ตัวอย่างที่ 1</strong> สร้าง View แสดงข้อมูลนักศึกษาที่เปิดเผยได้ (ไม่มีเบอร์โทร เลขบัตรประชาชน และ GPA):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE VIEW v_student_public AS
SELECT student_id, first_name, last_name, dept_id, status
FROM students;

SELECT * FROM v_student_public;</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองกด Run ซ้ำอีกครั้ง</strong> จะพบ <code class="inline-code">ERROR: relation "v_student_public" already exists (SQLSTATE 42P07)</code> เพราะสร้าง View ชื่อซ้ำไม่ได้ ตัวอย่างถัดไปจึงใช้ <code class="inline-code">CREATE OR REPLACE VIEW</code> (สร้างใหม่หรือแทนที่ของเดิม) ซึ่งจะอธิบายในเรื่องที่ 3.3</div>
                <p><strong>ตัวอย่างที่ 2</strong> ใช้ View เหมือนตาราง: เพิ่ม WHERE, ORDER BY และ JOIN กับตารางอื่นได้ตามปกติ:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT v.student_id, v.first_name, d.dept_name
FROM v_student_public AS v
JOIN departments AS d ON d.dept_id = v.dept_id
WHERE v.status = 'กำลังศึกษา'
ORDER BY d.dept_name, v.first_name;</pre>
</div>
                <p><strong>ตัวอย่างที่ 3</strong> View ที่รวม 3 ตารางและคำนวณเกรด (ใบแสดงผลการเรียน) ผู้ใช้ไม่ต้องจำวิธี JOIN และเกณฑ์เกรดอีกต่อไป:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR REPLACE VIEW v_transcript AS
SELECT s.student_id,
       s.first_name || ' ' || s.last_name AS full_name,
       sub.subject_name,
       e.semester,
       e.score,
       CASE WHEN e.score &gt;= 80 THEN '4'
            WHEN e.score &gt;= 70 THEN '3'
            WHEN e.score &gt;= 60 THEN '2'
            WHEN e.score &gt;= 50 THEN '1'
            ELSE '0' END AS grade
FROM enrollments AS e
JOIN students AS s   ON s.student_id = e.student_id
JOIN subjects AS sub ON sub.subject_id = e.subject_id;

SELECT * FROM v_transcript WHERE student_id = '6701';</pre>
</div>
                <p><strong>ตัวอย่างที่ 4</strong> View ซ้อน View: สรุปผลรายวิชาจาก <code class="inline-code">v_transcript</code> (ต้องรันตัวอย่างที่ 3 ก่อน):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR REPLACE VIEW v_subject_summary AS
SELECT subject_name,
       COUNT(*)                              AS students,
       ROUND(AVG(score), 1)                  AS avg_score,
       MAX(score)                            AS max_score,
       COUNT(*) FILTER (WHERE grade &lt;&gt; '0')  AS passed
FROM v_transcript
GROUP BY subject_name;

SELECT * FROM v_subject_summary ORDER BY avg_score DESC;</pre>
</div>
                <p><strong>ตัวอย่างที่ 5</strong> พิสูจน์ว่า View ไม่ได้เก็บข้อมูล: คำสั่ง <code class="inline-code">EXPLAIN</code> แสดงแผนการทำงานจริง จะเห็นว่าฐานข้อมูลอ่านจาก <strong>ตาราง students</strong> โดยตรง (นำคำสั่งใน View มาแทนที่ก่อนรัน) และหลังแก้ข้อมูลในตารางจริง View เห็นข้อมูลใหม่ทันที:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>EXPLAIN SELECT * FROM v_student_public WHERE dept_id = 2;

UPDATE students SET first_name = 'มานี (แก้ไขแล้ว)' WHERE student_id = '6704';
SELECT * FROM v_student_public WHERE dept_id = 2;
UPDATE students SET first_name = 'มานี' WHERE student_id = '6704';</pre>
</div>

                <!-- ===================== 3.3 ===================== -->
                <h4 class="topic-title" id="topic-3-3">เรื่องที่ 3.3: การแก้ไข เปลี่ยนชื่อ ลบ และดูรายละเอียด View</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="34%">คำสั่ง (PostgreSQL)</th><th>ความหมาย</th></tr>
                    <tr><td><code class="inline-code">CREATE OR REPLACE VIEW</code></td><td>สร้างใหม่ หรือแทนที่คำสั่ง SELECT ของ View เดิม (สิทธิ์ที่ให้ไว้ยังอยู่) เพิ่มคอลัมน์ต่อท้ายได้ แต่ลบ/สลับ/เปลี่ยนชนิดคอลัมน์เดิมไม่ได้</td></tr>
                    <tr><td><code class="inline-code">ALTER VIEW ... RENAME TO</code></td><td>เปลี่ยนชื่อ View (<code class="inline-code">RENAME COLUMN</code> เปลี่ยนชื่อคอลัมน์)</td></tr>
                    <tr><td><code class="inline-code">DROP VIEW [IF EXISTS] ... [CASCADE]</code></td><td>ลบ View ถ้ามี View อื่นอ้างถึงต้องใช้ CASCADE (ลบตามกันหมด)</td></tr>
                    <tr><td><code class="inline-code">information_schema.views</code>, <code class="inline-code">pg_views</code></td><td>ดูรายการ View และคำสั่งที่ใช้สร้าง</td></tr>
                </table>
                <p><strong>ตัวอย่างที่ 6</strong> เพิ่มคอลัมน์ gpa ต่อท้ายด้วย <code class="inline-code">CREATE OR REPLACE</code> ได้:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR REPLACE VIEW v_student_public AS
SELECT student_id, first_name, last_name, dept_id, status, gpa
FROM students;

SELECT * FROM v_student_public LIMIT 3;</pre>
</div>
                <p><strong>ตัวอย่างที่ 7</strong> แต่ลดคอลัมน์ด้วย <code class="inline-code">CREATE OR REPLACE</code> ไม่ได้ (ป้องกันโปรแกรมที่ใช้คอลัมน์เดิมพัง) ต้อง DROP แล้วสร้างใหม่:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR REPLACE VIEW v_student_public AS
SELECT student_id, first_name
FROM students;</pre>
</div>
                <p><strong>ตัวอย่างที่ 8</strong> เปลี่ยนชื่อคอลัมน์และชื่อ View ด้วย <code class="inline-code">ALTER VIEW</code>:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>DROP VIEW IF EXISTS v_student_names, v_student_list;
CREATE VIEW v_student_names AS
SELECT student_id, first_name FROM students;

ALTER VIEW v_student_names RENAME COLUMN first_name TO name;
ALTER VIEW v_student_names RENAME TO v_student_list;

SELECT * FROM v_student_list LIMIT 3;</pre>
</div>
                <p><strong>ตัวอย่างที่ 9</strong> ลบ View ที่มี View อื่นอ้างถึง จะถูกป้องกันไว้:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR REPLACE VIEW v_gpa AS
SELECT student_id, first_name, gpa FROM students;
CREATE OR REPLACE VIEW v_honor AS
SELECT * FROM v_gpa WHERE gpa &gt;= 3.50;

DROP VIEW v_gpa;</pre>
</div>
                <p><strong>ตัวอย่างที่ 10</strong> ใช้ <code class="inline-code">CASCADE</code> ลบทั้ง View และ View ที่อ้างถึง แล้วดูรายการ View ที่เหลือพร้อมคำสั่งที่ใช้สร้าง:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>DROP VIEW IF EXISTS v_gpa CASCADE;

SELECT viewname, definition
FROM pg_views
WHERE schemaname = 'public'
ORDER BY viewname;</pre>
</div>
                <p class="w3-ref">📚 อ่านเพิ่มเติม: <a href="https://www.w3schools.com/sql/sql_view.asp" target="_blank" rel="noopener">W3Schools — SQL CREATE VIEW / Updating / Dropping a View</a> · <a href="https://www.postgresql.org/docs/18/sql-createview.html" target="_blank" rel="noopener">PostgreSQL 18 — CREATE VIEW</a> · <a href="https://www.postgresql.org/docs/18/sql-alterview.html" target="_blank" rel="noopener">ALTER VIEW</a></p>

                <!-- ===================== 3.4 ===================== -->
                <h4 class="topic-title" id="topic-3-4">เรื่องที่ 3.4: View ที่แก้ไขข้อมูลได้ (Updatable View) และ WITH CHECK OPTION</h4>
                <p>
                    View แบบง่าย (อ้างถึง <strong>ตารางเดียว</strong> ไม่มี GROUP BY, DISTINCT, ฟังก์ชันรวม, UNION หรือ LIMIT) สามารถใช้ INSERT, UPDATE, DELETE ผ่าน View ได้ ซึ่งฐานข้อมูลจะไปแก้ไขข้อมูลในตารางจริงแทน แต่มีจุดอันตรายคือ <strong>เพิ่มข้อมูลที่ไม่ตรงเงื่อนไข WHERE ของ View ได้</strong> ข้อมูลนั้นจะ "หายไป" จาก View ทันที <code class="inline-code">WITH CHECK OPTION</code> ใช้ป้องกันปัญหานี้
                </p>
                <p><strong>ตัวอย่างที่ 11</strong> View ของแผนกเทคโนโลยีสารสนเทศ (dept_id = 1) แบบ <strong>ไม่มี</strong> CHECK OPTION:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>DELETE FROM students WHERE student_id = '6710';  -- ล้างข้อมูลทดลองเดิม เพื่อให้รันซ้ำได้

CREATE OR REPLACE VIEW v_it_students AS
SELECT student_id, first_name, last_name, dept_id, gpa
FROM students
WHERE dept_id = 1;

-- แก้ไขผ่าน View ได้ ข้อมูลในตาราง students เปลี่ยนจริง
UPDATE v_it_students SET gpa = 3.50 WHERE student_id = '6701';
SELECT student_id, first_name, gpa FROM students WHERE student_id = '6701';

-- เพิ่มนักศึกษาแผนกการบัญชี (dept_id = 2) ผ่าน View ของแผนก IT ได้!
INSERT INTO v_it_students VALUES ('6710', 'ธนา', 'บัญชีดี', 2, 2.80);
SELECT * FROM v_it_students WHERE student_id = '6710';
SELECT student_id, first_name, dept_id FROM students WHERE student_id = '6710';</pre>
</div>
                <div class="observe">🔍 <strong>สังเกต:</strong> INSERT สำเร็จ แต่ค้นใน View ไม่พบ (0 แถว) ทั้งที่ข้อมูลอยู่ในตาราง students จริง เจ้าหน้าที่แผนก IT จึงเพิ่มข้อมูลให้แผนกอื่นได้โดยไม่รู้ตัว และไม่สามารถตรวจสอบหรือแก้คืนผ่าน View ของตนเองได้</div>
                <p><strong>ตัวอย่างที่ 12</strong> เพิ่ม <code class="inline-code">WITH CHECK OPTION</code> ฐานข้อมูลจะตรวจว่าแถวที่เพิ่ม/แก้ไขต้องตรงเงื่อนไขของ View:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>DELETE FROM students WHERE student_id IN ('6711', '6712');

CREATE OR REPLACE VIEW v_it_students AS
SELECT student_id, first_name, last_name, dept_id, gpa
FROM students
WHERE dept_id = 1
WITH CHECK OPTION;

INSERT INTO v_it_students VALUES ('6711', 'กานดา', 'ขยัน', 1, 3.10);    -- ผ่าน (แผนก IT)
INSERT INTO v_it_students VALUES ('6712', 'ธนา', 'บัญชีดี', 2, 2.80);   -- ถูกปฏิเสธ</pre>
</div>
                <p><strong>ตัวอย่างที่ 13</strong> View ที่มี GROUP BY และฟังก์ชันรวม แก้ไขผ่าน View ไม่ได้ (ฐานข้อมูลไม่รู้ว่าจะแก้แถวใดในตารางจริง):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR REPLACE VIEW v_dept_summary AS
SELECT d.dept_name, COUNT(*) AS students, ROUND(AVG(s.gpa), 2) AS avg_gpa
FROM students AS s
JOIN departments AS d ON d.dept_id = s.dept_id
GROUP BY d.dept_name;

SELECT * FROM v_dept_summary;
UPDATE v_dept_summary SET avg_gpa = 4.00 WHERE dept_name = 'การบัญชี';</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="30%">ตัวเลือก</th><th>ความหมาย</th></tr>
                    <tr><td><code class="inline-code">WITH CASCADED CHECK OPTION</code> (ค่าเริ่มต้น)</td><td>ตรวจเงื่อนไขของ View นี้และ View ที่อยู่ข้างใต้ทุกชั้น</td></tr>
                    <tr><td><code class="inline-code">WITH LOCAL CHECK OPTION</code></td><td>ตรวจเฉพาะเงื่อนไขของ View นี้ (และชั้นล่างที่มี CHECK OPTION ของตนเอง)</td></tr>
                </table>

                <!-- ===================== 3.5 ===================== -->
                <h4 class="topic-title" id="topic-3-5">เรื่องที่ 3.5: การประยุกต์ใช้ View เพื่อความมั่นคงปลอดภัย</h4>
                <p>
                    ตาม พ.ร.บ.คุ้มครองข้อมูลส่วนบุคคล (PDPA) หน่วยงานต้องให้ผู้ปฏิบัติงานเข้าถึงข้อมูลส่วนบุคคลเท่าที่จำเป็นต่อหน้าที่ แนวทางที่ใช้กันทั่วไปคือ <strong>ไม่ให้สิทธิ์ตารางจริง แต่ให้สิทธิ์เฉพาะ View</strong> ที่ออกแบบมาสำหรับแต่ละกลุ่มผู้ใช้ ดังรูปที่ 3.2 เทคนิคที่ใช้ได้มี 4 แบบ:
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="26%">เทคนิค</th><th>วิธีทำใน View</th></tr>
                    <tr><td><strong>ซ่อนคอลัมน์</strong> (Column-level)</td><td>ไม่ SELECT คอลัมน์ลับ เช่น salary, id_card</td></tr>
                    <tr><td><strong>กรองแถว</strong> (Row-level)</td><td>ใช้ WHERE เช่น เฉพาะนักศึกษาที่กำลังศึกษา หรือเฉพาะแผนกของตน</td></tr>
                    <tr><td><strong>ปิดบังข้อมูล</strong> (Data Masking)</td><td>แสดงบางส่วน เช่น <code class="inline-code">'XXXXXXXXX' || right(id_card, 4)</code></td></tr>
                    <tr><td><strong>สรุปผลแทนข้อมูลรายคน</strong></td><td>แสดงเฉพาะค่าเฉลี่ย/จำนวน ไม่เห็นข้อมูลรายบุคคล</td></tr>
                </table>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit3-view-security.svg" alt="แผนภาพผู้ใช้ registrar, web_portal และ teacher เข้าถึงข้อมูลผ่าน View ที่ได้รับสิทธิ์ แต่เข้าถึงตารางจริงไม่ได้" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 3.2:</strong> ใช้ View เป็นหน้าต่างควบคุมสิทธิ์ของผู้ใช้แต่ละกลุ่ม
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <div class="syntax-box">GRANT SELECT [, INSERT, UPDATE, DELETE] ON ชื่อview TO ผู้ใช้หรือบทบาท;   -- ให้สิทธิ์
REVOKE SELECT ON ชื่อview FROM ผู้ใช้หรือบทบาท;                          -- ถอนสิทธิ์
SET ROLE ชื่อบทบาท;   -- (PostgreSQL) สวมบทบาทเป็นผู้ใช้อื่นเพื่อทดสอบ   RESET ROLE;  -- กลับเป็นผู้ใช้เดิม</div>
                <p><strong>ตัวอย่างที่ 14</strong> View สำหรับเจ้าหน้าที่ทะเบียน: กรองแถว ซ่อนคอลัมน์ และปิดบังเลขบัตรประชาชน แล้วทดสอบด้วยบทบาท <code class="inline-code">registrar</code>:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR REPLACE VIEW v_student_contact AS
SELECT student_id,
       first_name || ' ' || last_name AS full_name,
       phone,
       'XXXXXXXXX' || right(id_card, 4) AS id_card_masked
FROM students
WHERE status = 'กำลังศึกษา';

GRANT SELECT ON v_student_contact TO registrar;

SET ROLE registrar;               -- จำลองการเข้าสู่ระบบเป็นเจ้าหน้าที่ทะเบียน
SELECT current_user;
SELECT * FROM v_student_contact ORDER BY student_id;  -- อ่านผ่าน View ได้
SELECT * FROM students;           -- อ่านตารางจริงไม่ได้</pre>
</div>
                <div class="observe">🔍 <strong>สังเกต:</strong> registrar เห็นเฉพาะนักศึกษาที่กำลังศึกษา เลขบัตรถูกปิดบัง และไม่เห็น GPA แต่เมื่อพยายามอ่านตาราง students โดยตรงจะได้ <code class="inline-code">permission denied for table students (SQLSTATE 42501)</code> View อ่านข้อมูลได้เพราะทำงานด้วยสิทธิ์ของ <strong>เจ้าของ View</strong> (postgres) เรียกว่าแบบ <strong>DEFINER</strong> (ถ้ารันตัวอย่างที่ 11–12 มาก่อน จะเห็นนักศึกษา 6710 และ 6711 ที่ไม่มีเลขบัตร ทำให้ id_card_masked เป็น NULL เพราะการต่อข้อความกับ NULL ได้ NULL ใน View จริงควรใช้ <code class="inline-code">COALESCE()</code>)</div>
                <p><strong>ตัวอย่างที่ 15</strong> View สำหรับเว็บประกาศผลการเรียน: ให้สิทธิ์อ่านอย่างเดียว ลองแก้เกรดผ่าน View:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR REPLACE VIEW v_grade_report AS
SELECT e.student_id, s.first_name, sub.subject_name, e.semester,
       CASE WHEN e.score &gt;= 80 THEN '4'
            WHEN e.score &gt;= 70 THEN '3'
            WHEN e.score &gt;= 60 THEN '2'
            WHEN e.score &gt;= 50 THEN '1'
            ELSE '0' END AS grade
FROM enrollments AS e
JOIN students AS s   ON s.student_id = e.student_id
JOIN subjects AS sub ON sub.subject_id = e.subject_id;

GRANT SELECT ON v_grade_report TO web_portal;

SET ROLE web_portal;
SELECT * FROM v_grade_report WHERE student_id = '6702';
UPDATE v_grade_report SET grade = '4' WHERE student_id = '6703';</pre>
</div>
                <div class="observe">🔍 <strong>สังเกต:</strong> web_portal อ่านผลการเรียนได้ แต่แก้เกรดไม่ได้ ได้รับข้อความ <code class="inline-code">cannot update view "v_grade_report"</code> เพราะ View ที่รวมหลายตารางไม่สามารถแก้ไขอัตโนมัติได้ และแม้จะแก้ได้ web_portal ก็มีเพียงสิทธิ์ SELECT ซึ่งจะถูกปฏิเสธด้วย <code class="inline-code">permission denied</code> อยู่ดี — การป้องกัน 2 ชั้นแบบนี้เรียกว่า <strong>Defense in Depth</strong></div>
                <p><strong>ตัวอย่างที่ 16</strong> <code class="inline-code">security_invoker</code> (PostgreSQL 15 ขึ้นไป): ให้ View ตรวจสิทธิ์ของ <strong>ผู้เรียกใช้</strong> แทนเจ้าของ เหมาะกับข้อมูลลับมาก เช่น เงินเดือน ที่ต้องการให้ผู้ใช้มีสิทธิ์ตารางจริงด้วยจึงจะอ่านได้:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR REPLACE VIEW v_teacher_directory AS
SELECT full_name, dept_id FROM teachers;

CREATE OR REPLACE VIEW v_teacher_salary WITH (security_invoker = true) AS
SELECT full_name, salary FROM teachers;

GRANT SELECT ON v_teacher_directory, v_teacher_salary TO teacher;

SET ROLE teacher;
SELECT * FROM v_teacher_directory;   -- ได้ (DEFINER)
SELECT * FROM v_teacher_salary;      -- ไม่ได้ (INVOKER: teacher ไม่มีสิทธิ์ตาราง teachers)</pre>
</div>
                <p><strong>ตัวอย่างที่ 17</strong> ตรวจสอบสิทธิ์ที่ให้ไป และถอนสิทธิ์ด้วย <code class="inline-code">REVOKE</code> (ต้องรันตัวอย่างที่ 14 ก่อน):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT grantee, table_name, privilege_type
FROM information_schema.role_table_grants
WHERE grantee IN ('registrar', 'teacher', 'web_portal')
ORDER BY grantee, table_name;

REVOKE SELECT ON v_student_contact FROM registrar;

SET ROLE registrar;
SELECT * FROM v_student_contact;</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="24%">แนวคิด</th><th>MySQL / MariaDB</th><th>PostgreSQL</th><th>SQL Server</th></tr>
                    <tr><td>View ใช้สิทธิ์ของผู้สร้าง</td><td><code class="inline-code">SQL SECURITY DEFINER</code> (ค่าเริ่มต้น)</td><td>ค่าเริ่มต้น (สิทธิ์ของเจ้าของ View)</td><td>Ownership Chaining (เจ้าของเดียวกัน)</td></tr>
                    <tr><td>View ใช้สิทธิ์ของผู้เรียก</td><td><code class="inline-code">SQL SECURITY INVOKER</code></td><td><code class="inline-code">WITH (security_invoker = true)</code></td><td>เจ้าของต่างกันทำให้ตรวจสิทธิ์ตารางจริง</td></tr>
                    <tr><td>กันการแอบดูข้อมูลผ่านฟังก์ชัน</td><td>-</td><td><code class="inline-code">WITH (security_barrier)</code></td><td>-</td></tr>
                    <tr><td>ซ่อนคำสั่งที่ใช้สร้าง View</td><td>-</td><td>-</td><td><code class="inline-code">WITH ENCRYPTION</code></td></tr>
                </table>
                <p style="font-size:0.9rem; color:#64748b;">💡 View กรองแถวได้เมื่อ "รู้เงื่อนไขล่วงหน้า" ถ้าต้องการให้ผู้ใช้แต่ละคนเห็นแถวของตนเองแบบอัตโนมัติ (เช่น ครูเห็นเฉพาะนักศึกษาที่ตนสอน) ฐานข้อมูลสมัยใหม่มี <strong>Row-Level Security</strong> (PostgreSQL: <code class="inline-code">CREATE POLICY</code>, SQL Server: Security Policy) ซึ่งทำงานร่วมกับ View ได้</p>

                <!-- ===================== 3.6 ===================== -->
                <h4 class="topic-title" id="topic-3-6">เรื่องที่ 3.6: Materialized View — View ที่เก็บผลลัพธ์จริง</h4>
                <p>
                    รายงานที่ต้องสรุปข้อมูลจำนวนมาก (เช่น คะแนนเฉลี่ยทุกวิชาทั้งวิทยาลัย) ถ้าใช้ View ปกติจะคำนวณใหม่ทุกครั้งที่เปิดรายงาน <strong>Materialized View</strong> จะเก็บผลลัพธ์ไว้จริงเหมือนตาราง จึงอ่านเร็วมาก แต่ข้อมูลไม่เปลี่ยนตามตารางจริงจนกว่าจะสั่ง <code class="inline-code">REFRESH MATERIALIZED VIEW</code> (นิยมตั้งเวลาให้ทำทุกคืน)
                </p>
                <p><strong>ตัวอย่างที่ 18</strong> เพิ่มคะแนน 100 ของวิชา WEB302 แล้วเปรียบเทียบก่อนและหลัง REFRESH:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>DROP MATERIALIZED VIEW IF EXISTS mv_subject_stats;
DELETE FROM enrollments WHERE student_id = '6708' AND subject_id = 'WEB302';

CREATE MATERIALIZED VIEW mv_subject_stats AS
SELECT subject_id, COUNT(*) AS students, ROUND(AVG(score), 1) AS avg_score
FROM enrollments
GROUP BY subject_id;

INSERT INTO enrollments VALUES ('6708', 'WEB302', '1/2569', 100);

SELECT * FROM mv_subject_stats ORDER BY subject_id;   -- ยังเป็นข้อมูลเก่า (WEB302 = 3 คน)
REFRESH MATERIALIZED VIEW mv_subject_stats;
SELECT * FROM mv_subject_stats ORDER BY subject_id;   -- ข้อมูลใหม่ (WEB302 = 4 คน)</pre>
</div>

                <!-- ===================== 3.7 ===================== -->
                <h4 class="topic-title" id="topic-3-7">เรื่องที่ 3.7: เปรียบเทียบ View ในระบบฐานข้อมูลต่าง ๆ</h4>
                <p>แนวคิดของ View เป็นมาตรฐาน SQL ที่ทุกระบบรองรับ แต่รายละเอียดของคำสั่งต่างกันพอสมควร ตารางนี้สรุปจาก <strong>การทดลองจริง</strong> (MySQL 8.4, PostgreSQL 18, SQL Server 2025, SQLite 3.51, MongoDB 8.0, ClickHouse 25.8) และเอกสารทางการ (Oracle):</p>
                <div class="table-scroll">
                <table class="grading-table wide" style="margin: 15px 0;">
                    <tr><th width="15%">การทำงาน</th><th>MySQL / MariaDB</th><th>PostgreSQL</th><th>SQL Server</th><th>Oracle</th><th>SQLite</th></tr>
                    <tr><td>สร้าง</td><td colspan="5" style="text-align:center;"><code class="inline-code">CREATE VIEW ชื่อ AS SELECT ...</code> (เหมือนกันทุกระบบ)</td></tr>
                    <tr><td>สร้างหรือแทนที่</td><td><code class="inline-code">CREATE OR REPLACE VIEW</code></td><td><code class="inline-code">CREATE OR REPLACE VIEW</code> (เพิ่มคอลัมน์ต่อท้ายได้เท่านั้น)</td><td><code class="inline-code">CREATE OR ALTER VIEW</code></td><td><code class="inline-code">CREATE OR REPLACE [FORCE] VIEW</code></td><td>✖ ใช้ <code class="inline-code">IF NOT EXISTS</code> หรือ DROP แล้วสร้างใหม่</td></tr>
                    <tr><td>แก้คำสั่ง SELECT</td><td><code class="inline-code">ALTER VIEW ชื่อ AS SELECT ...</code></td><td>✖ (ALTER VIEW ใช้เปลี่ยนชื่อ/คุณสมบัติ)</td><td><code class="inline-code">ALTER VIEW ชื่อ AS SELECT ...</code></td><td>✖ ใช้ CREATE OR REPLACE</td><td>✖ ไม่มี ALTER VIEW</td></tr>
                    <tr><td>ลบ</td><td><code class="inline-code">DROP VIEW IF EXISTS</code></td><td><code class="inline-code">DROP VIEW IF EXISTS ... CASCADE</code></td><td><code class="inline-code">DROP VIEW IF EXISTS</code></td><td><code class="inline-code">DROP VIEW</code></td><td><code class="inline-code">DROP VIEW IF EXISTS</code></td></tr>
                    <tr><td>ดูรายการ / คำสั่งที่สร้าง</td><td><code class="inline-code">SHOW FULL TABLES WHERE Table_type='VIEW'</code>, <code class="inline-code">SHOW CREATE VIEW</code></td><td><code class="inline-code">\dv</code>, <code class="inline-code">pg_views</code>, <code class="inline-code">pg_get_viewdef()</code></td><td><code class="inline-code">sys.views</code>, <code class="inline-code">sp_helptext</code></td><td><code class="inline-code">USER_VIEWS</code></td><td><code class="inline-code">sqlite_schema WHERE type='view'</code></td></tr>
                    <tr><td>WITH CHECK OPTION</td><td>✔ (LOCAL / CASCADED)</td><td>✔ (LOCAL / CASCADED)</td><td>✔</td><td>✔ และ <code class="inline-code">WITH READ ONLY</code></td><td>✖</td></tr>
                    <tr><td>แก้ไขข้อมูลผ่าน View</td><td>✔ View แบบง่าย (บางกรณี JOIN ได้)</td><td>✔ View แบบง่าย (หรือใช้ INSTEAD OF Trigger)</td><td>✔ View แบบง่าย</td><td>✔ View แบบง่าย</td><td>✖ อ่านอย่างเดียว (ยกเว้นใช้ INSTEAD OF Trigger)</td></tr>
                    <tr><td>Materialized View</td><td>✖ (จำลองด้วยตาราง + Event)</td><td>✔ <code class="inline-code">CREATE MATERIALIZED VIEW</code> + <code class="inline-code">REFRESH</code></td><td>✔ Indexed View (อัปเดตอัตโนมัติ)</td><td>✔ REFRESH ON COMMIT / ON DEMAND</td><td>✖</td></tr>
                    <tr><td>ความปลอดภัยเฉพาะ</td><td><code class="inline-code">SQL SECURITY DEFINER / INVOKER</code></td><td><code class="inline-code">security_invoker</code>, <code class="inline-code">security_barrier</code></td><td><code class="inline-code">WITH ENCRYPTION</code>, <code class="inline-code">SCHEMABINDING</code></td><td><code class="inline-code">WITH READ ONLY</code></td><td>ไม่มีระบบผู้ใช้ (ไฟล์เดียว)</td></tr>
                </table>
                </div>
                <p><strong>ฐานข้อมูลแบบ NoSQL และระบบอื่น:</strong></p>
                <div class="table-scroll">
                <table class="grading-table wide" style="margin: 15px 0;">
                    <tr><th width="15%">ระบบ</th><th width="38%">View ทำงานอย่างไร</th><th>คำสั่ง</th></tr>
                    <tr><td><span class="lab-tag t-mongo">MongoDB</span></td><td>View = ผลลัพธ์ของ <strong>Aggregation Pipeline</strong> บนคอลเลกชันต้นทาง อ่านอย่างเดียว คำนวณใหม่ทุกครั้ง ให้สิทธิ์เฉพาะ View ได้ด้วย Role</td><td><code class="inline-code">db.createView("v_name", "students", [ { $match: ... }, { $project: ... } ])</code><br>Materialized: <code class="inline-code">$merge</code> / <code class="inline-code">$out</code> ลงคอลเลกชันใหม่</td></tr>
                    <tr><td>ClickHouse</td><td>View ปกติอ่านอย่างเดียว ส่วน <strong>Materialized View ทำงานเหมือน Trigger</strong> เมื่อ INSERT ข้อมูลใหม่จะคำนวณและเขียนลงตารางปลายทางทันที (เหมาะกับสรุปผลแบบ Real-time)</td><td><code class="inline-code">CREATE MATERIALIZED VIEW mv TO สรุปผล AS SELECT ... GROUP BY ...</code></td></tr>
                    <tr><td>Redis</td><td><strong>ไม่มี View</strong> (เป็น Key-Value) ต้องสร้างคีย์สรุปผลเองในโปรแกรม เช่น เก็บคะแนนรวมใน Sorted Set</td><td><code class="inline-code">ZADD leaderboard 95 "6702"</code></td></tr>
                    <tr><td>Firebase Firestore</td><td><strong>ไม่มี View</strong> ใช้ <strong>Security Rules</strong> ควบคุมสิทธิ์รายเอกสาร/ฟิลด์ และใช้ Cloud Functions สร้างคอลเลกชันสรุปผล (Denormalization) แทน</td><td><code class="inline-code">allow read: if request.auth.uid == userId;</code></td></tr>
                </table>
                </div>
                <p>ตัวอย่างคำสั่งเดียวกัน ("View นักศึกษาแผนก IT ที่ห้ามเพิ่มข้อมูลผิดแผนก") ในแต่ละระบบ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">MySQL / MariaDB</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR REPLACE SQL SECURITY DEFINER VIEW v_it_students AS
SELECT student_id, first_name, last_name, dept_id, gpa FROM students
WHERE dept_id = 1
WITH CHECK OPTION;
-- ผิดเงื่อนไข: ERROR 1369 (HY000): CHECK OPTION failed 'college.v_it_students'</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">SQL Server (T-SQL)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR ALTER VIEW v_it_students AS
SELECT student_id, first_name, last_name, dept_id FROM students
WHERE dept_id = 1
WITH CHECK OPTION;
GO
-- ผิดเงื่อนไข: Msg 550 ... The attempted insert or update failed because the target view
--              either specifies WITH CHECK OPTION ...</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">MongoDB (mongosh)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>db.createView("v_it_students", "students", [
  { $match: { dept: "เทคโนโลยีสารสนเทศ" } },
  { $project: { _id: 0, student_id: 1, first_name: 1, gpa: 1 } }
]);
// View ใน MongoDB อ่านอย่างเดียว: insertOne → Namespace college.v_it_students is a view, not a collection</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">SQLite</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE VIEW IF NOT EXISTS v_it_students AS
SELECT student_id, first_name, last_name, dept_id, gpa FROM students
WHERE dept_id = 1;
-- ไม่รองรับ WITH CHECK OPTION และ INSERT ผ่าน View ไม่ได้: cannot modify v_it_students because it is a view</pre>
</div>
                <p class="w3-ref">📚 แหล่งอ้างอิง: <a href="https://dev.mysql.com/doc/refman/8.4/en/views.html" target="_blank" rel="noopener">MySQL 8.4 Views</a> · <a href="https://www.postgresql.org/docs/18/rules-views.html" target="_blank" rel="noopener">PostgreSQL Views and the Rule System</a> · <a href="https://learn.microsoft.com/sql/t-sql/statements/create-view-transact-sql" target="_blank" rel="noopener">SQL Server CREATE VIEW</a> · <a href="https://docs.oracle.com/en/database/oracle/oracle-database/23/sqlrf/CREATE-VIEW.html" target="_blank" rel="noopener">Oracle CREATE VIEW</a> · <a href="https://www.sqlite.org/lang_createview.html" target="_blank" rel="noopener">SQLite CREATE VIEW</a> · <a href="https://www.mongodb.com/docs/manual/core/views/" target="_blank" rel="noopener">MongoDB Views</a> · <a href="https://clickhouse.com/docs/sql-reference/statements/create/view" target="_blank" rel="noopener">ClickHouse CREATE VIEW</a> · <a href="https://firebase.google.com/docs/firestore/security/get-started" target="_blank" rel="noopener">Firestore Security Rules</a></p>
            </section>

            <section class="lesson-section" id="playground">
                <h3>✍️ SQL Playground: ทดลองเขียนเอง</h3>
                <p>ลบโค้ดในกล่องแล้วเขียนคำสั่งของตนเอง เช่น สร้าง View นักศึกษาที่ GPA ตั้งแต่ 3.00 ขึ้นไป หรือ View รายชื่อครูพร้อมชื่อแผนก ถ้าฐานข้อมูลยุ่งเหยิงให้กด "↺ คืนค่าฐานข้อมูลตัวอย่าง" ด้านบน</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL Playground</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- เขียนคำสั่ง SQL ของคุณที่นี่ แล้วกด ▶ Run SQL
CREATE OR REPLACE VIEW v_my_view AS
SELECT student_id, first_name, gpa
FROM students
WHERE gpa &gt;= 3.00;

SELECT * FROM v_my_view ORDER BY gpa DESC;</pre>
</div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ตัวอย่างการปฏิบัติการทีละขั้นตอน (Step-by-Step Walkthrough)</h3>
                <p>
                    ตัวอย่างในหน้าเว็บใช้ <code class="inline-code">SET ROLE</code> จำลองผู้ใช้ ส่วนปฏิบัติการนี้จะสร้าง <strong>ผู้ใช้จริงที่ล็อกอินด้วยรหัสผ่าน</strong> ในฐานข้อมูล 4 ระบบด้วย Docker เพื่อพิสูจน์ว่าผู้ใช้ที่ได้สิทธิ์เฉพาะ View ไม่สามารถอ่านตารางจริงได้ และเปรียบเทียบคำสั่ง View ของแต่ละระบบ ผลลัพธ์ทั้งหมดมาจากการรันจริง
                </p>
                <div class="download-box">
                    📦 <strong>ดาวน์โหลดไฟล์ห้องปฏิบัติการ:</strong> <a href="downloads/unit3-view-lab.zip" download>unit3-view-lab.zip</a> (docker-compose.yml และสคริปต์ 13 ไฟล์ในโฟลเดอร์ labs) ใช้ Image เดียวกับหน่วยที่ 2 ถ้าเคยดาวน์โหลดแล้วจะเริ่มได้ทันที
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>เตรียม View Lab ด้วย Docker Compose</strong>
                        <p>สร้างโฟลเดอร์ <code class="inline-code">view-lab</code> ที่มีไฟล์ <code class="inline-code">docker-compose.yml</code> และโฟลเดอร์ <code class="inline-code">labs</code> (หรือแตกไฟล์ ZIP):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">docker-compose.yml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># View Lab: เปรียบเทียบ View ใน MySQL, PostgreSQL, MongoDB และ SQL Server (เสริม)
# รหัสผ่านในไฟล์นี้ใช้สำหรับห้องปฏิบัติการในเครื่องตนเองเท่านั้น
services:
  mysql:
    image: mysql:8.4
    container_name: view-mysql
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
    container_name: view-postgres
    environment:
      POSTGRES_PASSWORD: lab1234
      POSTGRES_DB: college
    volumes:
      - postgres-data:/var/lib/postgresql
      - ./labs:/labs:ro

  mongo:
    image: mongo:8.0
    container_name: view-mongo
    environment:
      MONGO_INITDB_ROOT_USERNAME: admin
      MONGO_INITDB_ROOT_PASSWORD: lab1234
    volumes:
      - mongo-data:/data/db
      - ./labs:/labs:ro

  # ----- ตัวเลือกเสริม: docker compose --profile mssql up -d mssql -----
  mssql:
    image: mcr.microsoft.com/mssql/server:2025-latest
    container_name: view-mssql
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
  mongo-data:
  mssql-data:</pre>
</div>
                        <p style="font-size:0.9rem; color:#64748b;">💡 ใช้ชื่อ Container ขึ้นต้นด้วย <code class="inline-code">view-</code> จึงรันพร้อม Storage Engine Lab ของหน่วยที่ 2 ได้ (แต่ควรปิดหน่วยที่ 2 ด้วย <code class="inline-code">docker compose down</code> เพื่อประหยัด RAM) MongoDB เปิดการยืนยันตัวตนด้วยผู้ใช้ <code class="inline-code">admin</code> เพื่อทดสอบเรื่องสิทธิ์</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd view-lab
docker compose up -d
docker compose ps</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mysql">MySQL</span> สร้างฐานข้อมูลตัวอย่างและสร้าง View</strong>
                        <p>ไฟล์ <code class="inline-code">labs/01-mysql-schema.sql</code> สร้าง 5 ตารางเหมือนในหน้าเว็บ (ใช้ <code class="inline-code">FOREIGN KEY</code> แบบระดับตารางตามรูปแบบของ MySQL):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/01-mysql-schema.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- ฐานข้อมูลตัวอย่าง: วิทยาลัยเทคโนโลยีฐานข้อมูลพรชัยอุปถัมภ์ (MySQL / MariaDB)
USE college;
DROP VIEW IF EXISTS v_student_public, v_it_students, v_dept_summary, v_student_contact, v_transcript;
DROP TABLE IF EXISTS enrollments, teachers, subjects, students, departments;

CREATE TABLE departments (
  dept_id   INT PRIMARY KEY,
  dept_name VARCHAR(60) NOT NULL
);
CREATE TABLE students (
  student_id VARCHAR(10) PRIMARY KEY,
  first_name VARCHAR(40) NOT NULL,
  last_name  VARCHAR(40) NOT NULL,
  dept_id    INT,
  gpa        DECIMAL(3,2),
  phone      VARCHAR(12),
  id_card    VARCHAR(13),
  status     VARCHAR(20) NOT NULL DEFAULT 'กำลังศึกษา',
  FOREIGN KEY (dept_id) REFERENCES departments(dept_id)
);
CREATE TABLE subjects (
  subject_id   VARCHAR(10) PRIMARY KEY,
  subject_name VARCHAR(80) NOT NULL,
  credit       INT NOT NULL
);
CREATE TABLE enrollments (
  student_id VARCHAR(10),
  subject_id VARCHAR(10),
  semester   VARCHAR(6) NOT NULL,
  score      INT CHECK (score BETWEEN 0 AND 100),
  PRIMARY KEY (student_id, subject_id, semester),
  FOREIGN KEY (student_id) REFERENCES students(student_id),
  FOREIGN KEY (subject_id) REFERENCES subjects(subject_id)
);
CREATE TABLE teachers (
  teacher_id INT PRIMARY KEY,
  full_name  VARCHAR(80) NOT NULL,
  dept_id    INT,
  salary     DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (dept_id) REFERENCES departments(dept_id)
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
  (103, 'อ.วิทยา ไฟแรง', 3, 30100.00);</pre>
</div>
                        <p>ไฟล์ <code class="inline-code">labs/02-mysql-views.sql</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/02-mysql-views.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- MySQL: สร้าง แก้ไข และใช้งาน View
USE college;

-- 1) View พื้นฐาน: แสดงเฉพาะคอลัมน์ที่เปิดเผยได้ (ซ่อนเบอร์โทร เลขบัตรประชาชน และ GPA)
CREATE VIEW v_student_public AS
SELECT student_id, first_name, last_name, dept_id, status
FROM students;

SELECT * FROM v_student_public;

-- 2) View ที่รวมหลายตาราง (JOIN) และคำนวณเกรด: ใช้เหมือนตารางเดียว
CREATE VIEW v_transcript AS
SELECT s.student_id,
       CONCAT(s.first_name, ' ', s.last_name) AS full_name,
       sub.subject_name, e.semester, e.score,
       CASE WHEN e.score &gt;= 80 THEN '4'
            WHEN e.score &gt;= 70 THEN '3'
            WHEN e.score &gt;= 60 THEN '2'
            WHEN e.score &gt;= 50 THEN '1'
            ELSE '0' END AS grade
FROM enrollments e
JOIN students s   ON s.student_id = e.student_id
JOIN subjects sub ON sub.subject_id = e.subject_id;

SELECT * FROM v_transcript WHERE student_id = '6701';

-- 3) แก้ไข View: CREATE OR REPLACE หรือ ALTER VIEW (ใน MySQL ใช้ได้ทั้งสองแบบ)
CREATE OR REPLACE VIEW v_student_public AS
SELECT student_id, first_name, last_name, dept_id, status, gpa
FROM students;

ALTER VIEW v_student_public AS
SELECT student_id, first_name, last_name, dept_id, status
FROM students;

-- 4) ดูรายการ View และคุณสมบัติของแต่ละ View
SHOW FULL TABLES WHERE Table_type = 'VIEW';
SELECT TABLE_NAME, IS_UPDATABLE, CHECK_OPTION, SECURITY_TYPE
FROM information_schema.VIEWS
WHERE TABLE_SCHEMA = 'college';</pre>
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
source /labs/02-mysql-views.sql</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ตัดมาเฉพาะส่วนสำคัญ)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- SELECT * FROM v_transcript WHERE student_id = '6701';
+------------+-------------+-----------------------------------+----------+-------+-------+
| student_id | full_name   | subject_name                      | semester | score | grade |
+------------+-------------+-----------------------------------+----------+-------+-------+
| 6701       | สมชาย ใจดี   | เทคโนโลยีการจัดการฐานข้อมูล            | 1/2569   |    82 | 4     |
| 6701       | สมชาย ใจดี   | การพัฒนาเว็บ Front-End              | 1/2569   |    75 | 3     |
+------------+-------------+-----------------------------------+----------+-------+-------+

-- SHOW FULL TABLES WHERE Table_type = 'VIEW';
+-------------------+------------+
| Tables_in_college | Table_type |
+-------------------+------------+
| v_student_public  | VIEW       |
| v_transcript      | VIEW       |
+-------------------+------------+

-- information_schema.VIEWS
+------------------+--------------+--------------+---------------+
| TABLE_NAME       | IS_UPDATABLE | CHECK_OPTION | SECURITY_TYPE |
+------------------+--------------+--------------+---------------+
| v_student_public | YES          | NONE         | DEFINER       |
| v_transcript     | YES          | NONE         | DEFINER       |
+------------------+--------------+--------------+---------------+</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> MySQL ใช้ <code class="inline-code">ALTER VIEW ... AS SELECT</code> แก้คำสั่งของ View ได้ (PostgreSQL ไม่ได้) และ MySQL ถือว่า View ที่ JOIN (<code class="inline-code">v_transcript</code>) แก้ไขได้บางกรณี (IS_UPDATABLE = YES) ต่างจาก PostgreSQL ที่ View แบบ JOIN แก้ไขอัตโนมัติไม่ได้ ลองสั่ง <code class="inline-code">SHOW CREATE VIEW v_transcript\G</code> เพื่อดูคำสั่งที่ MySQL เก็บไว้</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mysql">MySQL</span> WITH CHECK OPTION และ View ที่แก้ไขไม่ได้</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/03-mysql-check-option.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- MySQL: View ที่เพิ่ม/แก้ไขข้อมูลได้ และ WITH CHECK OPTION
USE college;

-- View เฉพาะนักศึกษาแผนกเทคโนโลยีสารสนเทศ (dept_id = 1)
CREATE OR REPLACE VIEW v_it_students AS
SELECT student_id, first_name, last_name, dept_id, gpa
FROM students
WHERE dept_id = 1
WITH CHECK OPTION;

-- แก้ไขผ่าน View ได้ (ข้อมูลจริงในตาราง students เปลี่ยนด้วย)
UPDATE v_it_students SET gpa = 3.50 WHERE student_id = '6701';
SELECT student_id, first_name, gpa FROM students WHERE student_id = '6701';

-- เพิ่มนักศึกษาแผนก IT ผ่าน View ได้
INSERT INTO v_it_students VALUES ('6709', 'กานดา', 'ขยัน', 1, 3.10);

-- เพิ่มนักศึกษาแผนกอื่น (dept_id = 2) ผ่าน View นี้ไม่ได้ เพราะ WITH CHECK OPTION
INSERT INTO v_it_students VALUES ('6710', 'ธนา', 'บัญชีดี', 2, 2.80);</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/04-mysql-non-updatable.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- MySQL: View ที่มี GROUP BY / ฟังก์ชันรวม แก้ไขข้อมูลไม่ได้
USE college;
CREATE OR REPLACE VIEW v_dept_summary AS
SELECT d.dept_name, COUNT(*) AS students, ROUND(AVG(s.gpa), 2) AS avg_gpa
FROM students s
JOIN departments d ON d.dept_id = s.dept_id
GROUP BY d.dept_name;

SELECT * FROM v_dept_summary;
UPDATE v_dept_summary SET avg_gpa = 4.00 WHERE dept_name = 'การบัญชี';</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">mysql&gt;</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>source /labs/03-mysql-check-option.sql
source /labs/04-mysql-non-updatable.sql</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ตัดมาเฉพาะส่วนสำคัญ)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>+------------+------------+------+
| student_id | first_name | gpa  |
+------------+------------+------+
| 6701       | สมชาย      | 3.50 |
+------------+------------+------+
ERROR 1369 (HY000): CHECK OPTION failed 'college.v_it_students'

+-------------------+----------+---------+
| dept_name         | students | avg_gpa |
+-------------------+----------+---------+
| เทคโนโลยีสารสนเทศ  |        5 |    3.25 |
| การบัญชี            |        2 |    2.53 |
| ช่างไฟฟ้า           |        2 |    2.90 |
+-------------------+----------+---------+
ERROR 1288 (HY000): The target table v_dept_summary of the UPDATE is not updatable</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mysql">MySQL</span> สร้างผู้ใช้ registrar ที่ได้สิทธิ์เฉพาะ View แล้วล็อกอินทดสอบ</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/05-mysql-security.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- MySQL: ใช้ View ควบคุมสิทธิ์ (ทำในฐานะ root)
USE college;

-- View สำหรับเจ้าหน้าที่ทะเบียน: เห็นเฉพาะนักศึกษาที่กำลังศึกษา และปิดเลขบัตรประชาชนบางส่วน
CREATE OR REPLACE SQL SECURITY DEFINER VIEW v_student_contact AS
SELECT student_id,
       CONCAT(first_name, ' ', last_name) AS full_name,
       phone,
       CONCAT('XXXXXXXXX', RIGHT(id_card, 4)) AS id_card_masked
FROM students
WHERE status = 'กำลังศึกษา';

-- View เงินเดือนครูแบบ INVOKER: ตรวจสิทธิ์ของ "ผู้เรียกใช้" แทนผู้สร้าง
CREATE OR REPLACE SQL SECURITY INVOKER VIEW v_teacher_salary AS
SELECT full_name, salary FROM teachers;

-- สร้างผู้ใช้ registrar แล้วให้สิทธิ์อ่าน "เฉพาะ View" ไม่ให้สิทธิ์ตารางจริงเลย
CREATE USER IF NOT EXISTS 'registrar'@'%' IDENTIFIED BY 'Reg#2569';
GRANT SELECT ON college.v_student_contact TO 'registrar'@'%';
GRANT SELECT ON college.v_teacher_salary  TO 'registrar'@'%';
SHOW GRANTS FOR 'registrar'@'%';</pre>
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
    <pre>+------------------------------------------------------------------+
| Grants for registrar@%                                           |
+------------------------------------------------------------------+
| GRANT USAGE ON *.* TO `registrar`@`%`                            |
| GRANT SELECT ON `college`.`v_student_contact` TO `registrar`@`%` |
| GRANT SELECT ON `college`.`v_teacher_salary` TO `registrar`@`%`  |
+------------------------------------------------------------------+</pre>
</div>
                        <p>ล็อกอินใหม่เป็น <strong>registrar</strong> (รหัสผ่าน <code class="inline-code">Reg#2569</code>) แล้วพิมพ์ทีละคำสั่ง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec mysql mysql -uregistrar -p college</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">mysql&gt; (registrar)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT CURRENT_USER();
SELECT * FROM v_student_contact;
SELECT * FROM v_teacher_salary;
SELECT * FROM students;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>+----------------+
| CURRENT_USER() |
+----------------+
| registrar@%    |
+----------------+
+------------+-----------------+--------------+----------------+
| student_id | full_name       | phone        | id_card_masked |
+------------+-----------------+--------------+----------------+
| 6701       | สมชาย ใจดี       | 081-111-1111 | XXXXXXXXX0011  |
| 6702       | สมหญิง รักเรียน   | 081-111-1112 | XXXXXXXXX0012  |
| 6703       | สมศักดิ์ ตั้งใจ     | 081-111-1113 | XXXXXXXXX0013  |
| 6704       | มานี มีนา         | 081-111-1114 | XXXXXXXXX0014  |
| 6706       | วีระ กล้าหาญ      | 081-111-1116 | XXXXXXXXX0016  |
| 6707       | ชูใจ ใฝ่รู้         | 081-111-1117 | XXXXXXXXX0017  |
| 6709       | กานดา ขยัน       | NULL         | NULL           |
+------------+-----------------+--------------+----------------+
ERROR 1356 (HY000): View 'college.v_teacher_salary' references invalid table(s) or column(s) or function(s) or definer/invoker of view lack rights to use them
ERROR 1142 (42000): SELECT command denied to user 'registrar'@'localhost' for table 'students'</pre>
</div>
                        <table class="grading-table" style="margin: 15px 0;">
                            <tr><th width="30%">ผลที่เห็น</th><th>คำอธิบาย</th></tr>
                            <tr><td>อ่าน <code class="inline-code">v_student_contact</code> ได้</td><td>View แบบ <code class="inline-code">SQL SECURITY DEFINER</code> อ่านตาราง students ด้วยสิทธิ์ของ root ผู้สร้าง</td></tr>
                            <tr><td>แถว 6709 มี id_card_masked เป็น NULL</td><td>นักศึกษาที่เพิ่มผ่าน View ในขั้นตอนที่ 3 ไม่มีเลขบัตร และ <code class="inline-code">CONCAT()</code> กับค่า NULL ได้ผลเป็น NULL (ใน View จริงควรใช้ <code class="inline-code">IFNULL()</code> จัดการ)</td></tr>
                            <tr><td>ERROR 1356 ที่ <code class="inline-code">v_teacher_salary</code></td><td>View แบบ <code class="inline-code">SQL SECURITY INVOKER</code> ใช้สิทธิ์ของ registrar ซึ่งไม่มีสิทธิ์ตาราง teachers</td></tr>
                            <tr><td>ERROR 1142 ที่ <code class="inline-code">students</code></td><td>ไม่ได้ให้สิทธิ์ตารางจริง ข้อมูล gpa และเลขบัตรเต็มจึงปลอดภัย</td></tr>
                        </table>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-pg">PostgreSQL</span> สร้าง แก้ไข View และ Materialized View</strong>
                        <p>ไฟล์ <code class="inline-code">labs/07-pg-schema.sql</code> คือฐานข้อมูลตัวอย่างเดียวกับในหน้าเว็บ ส่วน <code class="inline-code">labs/08-pg-views.sql</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/08-pg-views.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- PostgreSQL: สร้าง แก้ไข และดูรายละเอียด View
DROP VIEW IF EXISTS v_student_public, v_students_basic;

CREATE OR REPLACE VIEW v_student_public AS
SELECT student_id, first_name, last_name, dept_id, status
FROM students;

-- เพิ่มคอลัมน์ "ต่อท้าย" ด้วย OR REPLACE ได้
CREATE OR REPLACE VIEW v_student_public AS
SELECT student_id, first_name, last_name, dept_id, status, gpa
FROM students;

-- แต่ลบหรือสลับคอลัมน์เดิมด้วย OR REPLACE ไม่ได้ (ต้อง DROP VIEW แล้วสร้างใหม่)
CREATE OR REPLACE VIEW v_student_public AS
SELECT student_id, first_name
FROM students;

-- ALTER VIEW ใน PostgreSQL ใช้เปลี่ยนชื่อ/คุณสมบัติ ไม่ใช่เปลี่ยนคำสั่ง SELECT
ALTER VIEW v_student_public RENAME TO v_students_basic;

-- ดูรายการ View และคำสั่งที่ใช้สร้าง
SELECT table_name, is_updatable, check_option
FROM information_schema.views
WHERE table_schema = 'public';
SELECT pg_get_viewdef('v_students_basic', true) AS definition;

-- Materialized View: เก็บผลลัพธ์จริงไว้ ต้องสั่ง REFRESH เมื่อข้อมูลต้นทางเปลี่ยน
DROP MATERIALIZED VIEW IF EXISTS mv_subject_stats;
CREATE MATERIALIZED VIEW mv_subject_stats AS
SELECT subject_id, COUNT(*) AS students, ROUND(AVG(score), 1) AS avg_score
FROM enrollments
GROUP BY subject_id;

INSERT INTO enrollments VALUES ('6708', 'WEB302', '1/2569', 100)
ON CONFLICT DO NOTHING;
SELECT * FROM mv_subject_stats ORDER BY subject_id;   -- ยังเป็นข้อมูลเก่า
REFRESH MATERIALIZED VIEW mv_subject_stats;
SELECT * FROM mv_subject_stats ORDER BY subject_id;   -- ข้อมูลใหม่</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec postgres psql -U postgres -d college -q -f /labs/07-pg-schema.sql
docker compose exec postgres psql -U postgres -d college -q -f /labs/08-pg-views.sql</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ตัดมาเฉพาะส่วนสำคัญ)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>psql:/labs/08-pg-views.sql:16: ERROR:  cannot drop columns from view
    table_name    | is_updatable | check_option
------------------+--------------+--------------
 v_students_basic | YES          | NONE

 subject_id | students | avg_score        ← ก่อน REFRESH
------------+----------+-----------
 ACC201     |        2 |      59.0
 DB301      |        5 |      76.2
 ELE210     |        2 |      79.0
 WEB302     |        3 |      73.7

 subject_id | students | avg_score        ← หลัง REFRESH
------------+----------+-----------
 ACC201     |        2 |      59.0
 DB301      |        5 |      76.2
 ELE210     |        2 |      79.0
 WEB302     |        4 |      80.3</pre>
</div>
                        <p style="font-size:0.9rem; color:#64748b;">💡 psql เมื่อรันไฟล์ด้วย <code class="inline-code">-f</code> จะแจ้ง Error แล้วทำคำสั่งถัดไปต่อ ต่างจาก Run SQL ในหน้าเว็บที่หยุดที่คำสั่งที่ผิด ภายใน psql แบบโต้ตอบใช้ <code class="inline-code">\dv</code> ดูรายการ View และ <code class="inline-code">\d+ ชื่อview</code> ดูคำสั่งที่สร้าง</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-pg">PostgreSQL</span> สร้างผู้ใช้ registrar ที่ล็อกอินได้ และทดสอบสิทธิ์</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/09-pg-security.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- PostgreSQL: ใช้ View ควบคุมสิทธิ์ (ทำในฐานะ postgres)
CREATE OR REPLACE VIEW v_student_contact AS
SELECT student_id,
       first_name || ' ' || last_name AS full_name,
       phone,
       'XXXXXXXXX' || right(id_card, 4) AS id_card_masked
FROM students
WHERE status = 'กำลังศึกษา';

-- security_invoker (PostgreSQL 15+): ตรวจสิทธิ์ของผู้เรียกใช้ View
CREATE OR REPLACE VIEW v_teacher_salary WITH (security_invoker = true) AS
SELECT full_name, salary FROM teachers;

-- สร้างผู้ใช้ registrar (ถ้ายังไม่มี) ที่ล็อกอินได้
DO $$
BEGIN
  IF NOT EXISTS (SELECT FROM pg_roles WHERE rolname = 'registrar') THEN
    CREATE ROLE registrar LOGIN PASSWORD 'Reg#2569';
  END IF;
END $$;
GRANT SELECT ON v_student_contact, v_teacher_salary TO registrar;

-- ตรวจสิทธิ์ที่ให้ไป
SELECT grantee, table_name, privilege_type
FROM information_schema.role_table_grants
WHERE grantee = 'registrar';</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/10-pg-as-registrar.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- PostgreSQL: ทดสอบในฐานะผู้ใช้ registrar
\set ON_ERROR_STOP off
SELECT current_user;
SELECT * FROM v_student_contact;
SELECT * FROM v_teacher_salary;
SELECT * FROM students;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec postgres psql -U postgres -d college -q -f /labs/09-pg-security.sql
docker compose exec postgres psql -U registrar -d college -f /labs/10-pg-as-registrar.sql</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ไฟล์ 10 ในฐานะ registrar)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre> current_user
--------------
 registrar

 student_id |    full_name    |    phone     | id_card_masked
------------+-----------------+--------------+----------------
 6701       | สมชาย ใจดี       | 081-111-1111 | XXXXXXXXX0011
 6702       | สมหญิง รักเรียน   | 081-111-1112 | XXXXXXXXX0012
 6703       | สมศักดิ์ ตั้งใจ     | 081-111-1113 | XXXXXXXXX0013
 6704       | มานี มีนา         | 081-111-1114 | XXXXXXXXX0014
 6706       | วีระ กล้าหาญ      | 081-111-1116 | XXXXXXXXX0016
 6707       | ชูใจ ใฝ่รู้         | 081-111-1117 | XXXXXXXXX0017
(6 rows)

psql:/labs/10-pg-as-registrar.sql:5: ERROR:  permission denied for table teachers
psql:/labs/10-pg-as-registrar.sql:6: ERROR:  permission denied for table students</pre>
</div>
                        <p style="font-size:0.9rem; color:#64748b;">💡 ภายใน Container ไม่ถามรหัสผ่านเพราะ PostgreSQL ใน Docker อนุญาตการเชื่อมต่อผ่าน Unix Socket ภายในเครื่อง (trust) แต่การเชื่อมต่อจากภายนอกต้องใช้รหัสผ่าน <code class="inline-code">Reg#2569</code> ระบบจริงต้องตั้งค่า <code class="inline-code">pg_hba.conf</code> ให้รัดกุม</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mongo">MongoDB</span> View จาก Aggregation Pipeline และผู้ใช้ที่อ่านได้เฉพาะ View</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/11-mongo-views.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// MongoDB: View = ผลลัพธ์ของ Aggregation Pipeline (อ่านได้อย่างเดียว)
db = db.getSiblingDB("college");
db.v_student_public.drop();
db.v_transcript.drop();
db.students.drop();
db.enrollments.drop();

db.students.insertMany([
  { student_id: "6701", first_name: "สมชาย", last_name: "ใจดี", dept: "เทคโนโลยีสารสนเทศ", gpa: 3.45, phone: "081-111-1111", id_card: "1100100000011", status: "กำลังศึกษา" },
  { student_id: "6702", first_name: "สมหญิง", last_name: "รักเรียน", dept: "เทคโนโลยีสารสนเทศ", gpa: 3.90, phone: "081-111-1112", id_card: "1100100000012", status: "กำลังศึกษา" },
  { student_id: "6704", first_name: "มานี", last_name: "มีนา", dept: "การบัญชี", gpa: 3.20, phone: "081-111-1114", id_card: "1100100000014", status: "กำลังศึกษา" },
  { student_id: "6705", first_name: "ปิติ", last_name: "ชูใจ", dept: "การบัญชี", gpa: 1.85, phone: "081-111-1115", id_card: "1100100000015", status: "พักการเรียน" },
]);
db.enrollments.insertMany([
  { student_id: "6701", subject: "DB301", score: 82 },
  { student_id: "6701", subject: "WEB302", score: 75 },
  { student_id: "6702", subject: "DB301", score: 95 },
  { student_id: "6704", subject: "ACC201", score: 78 },
]);

// 1) สร้าง View ด้วย db.createView(ชื่อView, คอลเลกชันต้นทาง, pipeline)
db.createView("v_student_public", "students", [
  { $match: { status: "กำลังศึกษา" } },
  { $project: { _id: 0, student_id: 1, full_name: { $concat: ["$first_name", " ", "$last_name"] }, dept: 1 } },
]);
print("--- v_student_public");
printjson(db.v_student_public.find().toArray());

// 2) View ที่รวมสองคอลเลกชันด้วย $lookup (คล้าย JOIN)
db.createView("v_transcript", "enrollments", [
  { $lookup: { from: "students", localField: "student_id", foreignField: "student_id", as: "s" } },
  { $unwind: "$s" },
  { $project: { _id: 0, student_id: 1, name: "$s.first_name", subject: 1, score: 1 } },
]);
print("--- v_transcript (student 6701)");
printjson(db.v_transcript.find({ student_id: "6701" }).toArray());

// 3) View เป็นแบบอ่านอย่างเดียว เพิ่มข้อมูลไม่ได้
try {
  db.v_student_public.insertOne({ student_id: "9999" });
} catch (e) {
  print("insert into view -&gt;", e.message);
}

// 4) ดูรายการ View และ pipeline ที่ใช้สร้าง
printjson(db.getCollectionInfos({ type: "view" }).map((v) =&gt; ({ name: v.name, viewOn: v.options.viewOn })));

// 5) สร้างบทบาทที่อ่านได้เฉพาะ View แล้วสร้างผู้ใช้ registrar
if (!db.getRole("viewReader")) {
  db.createRole({
    role: "viewReader",
    privileges: [{ resource: { db: "college", collection: "v_student_public" }, actions: ["find"] }],
    roles: [],
  });
}
if (!db.getUser("registrar")) {
  db.createUser({ user: "registrar", pwd: "Reg#2569", roles: ["viewReader"] });
}
print("created user registrar with role viewReader");</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/12-mongo-as-registrar.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// MongoDB: ทดสอบในฐานะผู้ใช้ registrar
db = db.getSiblingDB("college");
print("--- find on view");
printjson(db.v_student_public.find().toArray());
print("--- find on students");
try {
  db.students.find().toArray();
} catch (e) {
  print(e.codeName, ":", e.message);
}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec mongo mongosh -u admin -p lab1234 --quiet --file /labs/11-mongo-views.js
docker compose exec mongo mongosh "mongodb://registrar:Reg%232569@localhost:27017/college" --quiet --file /labs/12-mongo-as-registrar.js</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ตัดมาเฉพาะส่วนสำคัญ)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>--- v_student_public
[
  { student_id: '6701', dept: 'เทคโนโลยีสารสนเทศ', full_name: 'สมชาย ใจดี' },
  { student_id: '6702', dept: 'เทคโนโลยีสารสนเทศ', full_name: 'สมหญิง รักเรียน' },
  { student_id: '6704', dept: 'การบัญชี', full_name: 'มานี มีนา' }
]
--- v_transcript (student 6701)
[
  { student_id: '6701', subject: 'DB301', score: 82, name: 'สมชาย' },
  { student_id: '6701', subject: 'WEB302', score: 75, name: 'สมชาย' }
]
insert into view -&gt; Namespace college.v_student_public is a view, not a collection
[ { name: 'v_student_public', viewOn: 'students' }, { name: 'v_transcript', viewOn: 'enrollments' } ]
created user registrar with role viewReader

--- (ในฐานะ registrar) find on view
[ ...3 เอกสารเหมือนด้านบน... ]
--- find on students
Unauthorized : not authorized on college to execute command { find: "students", ... }</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> View ของ MongoDB ใช้ Aggregation Pipeline (<code class="inline-code">$match</code> = WHERE, <code class="inline-code">$project</code> = เลือกคอลัมน์, <code class="inline-code">$lookup</code> = JOIN) และเป็นแบบอ่านอย่างเดียวเสมอ ส่วนการควบคุมสิทธิ์ทำด้วย Role ที่ระบุ <code class="inline-code">collection: "v_student_public"</code> พร้อม action <code class="inline-code">find</code> ได้ผลแบบเดียวกับ GRANT ใน SQL (รหัสผ่านใน URI ต้องเข้ารหัส <code class="inline-code">#</code> เป็น <code class="inline-code">%23</code>)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mssql">SQL Server</span> (เสริม) CREATE OR ALTER, WITH ENCRYPTION และ Indexed View</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/13-mssql-views.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- SQL Server: View และความสามารถเฉพาะของ SQL Server
IF DB_ID('college') IS NULL CREATE DATABASE college;
GO
USE college;
SET NOCOUNT ON;
-- Indexed View ต้องการ QUOTED_IDENTIFIER ON (โปรแกรม sqlcmd ปิดไว้เป็นค่าเริ่มต้น)
SET QUOTED_IDENTIFIER ON;
DROP VIEW IF EXISTS v_student_public, v_it_students, v_student_secret, v_subject_stats;
DROP TABLE IF EXISTS enrollments, students;
DROP USER IF EXISTS registrar;

CREATE TABLE students (
  student_id VARCHAR(10) PRIMARY KEY,
  first_name NVARCHAR(40) NOT NULL,
  last_name  NVARCHAR(40) NOT NULL,
  dept_id    INT,
  gpa        DECIMAL(3,2),
  phone      VARCHAR(12),
  id_card    VARCHAR(13)
);
CREATE TABLE enrollments (
  student_id VARCHAR(10) NOT NULL,
  subject_id VARCHAR(10) NOT NULL,
  score      INT NOT NULL
);
INSERT INTO students VALUES
  ('6701', N'สมชาย', N'ใจดี', 1, 3.45, '081-111-1111', '1100100000011'),
  ('6702', N'สมหญิง', N'รักเรียน', 1, 3.90, '081-111-1112', '1100100000012'),
  ('6704', N'มานี', N'มีนา', 2, 3.20, '081-111-1114', '1100100000014');
INSERT INTO enrollments VALUES ('6701','DB301',82), ('6702','DB301',95), ('6704','ACC201',78);
GO

-- 1) CREATE OR ALTER VIEW (SQL Server 2016 SP1 ขึ้นไป) สร้างใหม่หรือแก้ไขในคำสั่งเดียว
CREATE OR ALTER VIEW v_student_public AS
SELECT student_id, first_name, last_name, dept_id FROM students;
GO
SELECT * FROM v_student_public;
GO

-- 2) WITH CHECK OPTION ใช้ได้เหมือน MySQL และ PostgreSQL
CREATE OR ALTER VIEW v_it_students AS
SELECT student_id, first_name, last_name, dept_id FROM students WHERE dept_id = 1
WITH CHECK OPTION;
GO
INSERT INTO v_it_students VALUES ('6710', N'ธนา', N'บัญชีดี', 2);
GO

-- 3) WITH ENCRYPTION ซ่อนคำสั่งที่ใช้สร้าง View
CREATE OR ALTER VIEW v_student_secret WITH ENCRYPTION AS
SELECT student_id, gpa FROM students;
GO
EXEC sp_helptext 'v_student_secret';
GO

-- 4) Indexed View: WITH SCHEMABINDING + Unique Clustered Index = เก็บผลลัพธ์จริง (คล้าย Materialized View)
CREATE OR ALTER VIEW v_subject_stats WITH SCHEMABINDING AS
SELECT subject_id, COUNT_BIG(*) AS students, SUM(score) AS total_score
FROM dbo.enrollments
GROUP BY subject_id;
GO
CREATE UNIQUE CLUSTERED INDEX ix_subject_stats ON v_subject_stats (subject_id);
GO
INSERT INTO enrollments VALUES ('6704','DB301',66);   -- Indexed View อัปเดตตามอัตโนมัติ
SELECT * FROM v_subject_stats;
GO
-- ตารางที่ถูกผูกด้วย SCHEMABINDING ลบหรือแก้โครงสร้างไม่ได้
ALTER TABLE enrollments DROP COLUMN score;
GO

-- 5) สิทธิ์: ผู้ใช้ registrar อ่านได้เฉพาะ View
CREATE USER registrar WITHOUT LOGIN;
GRANT SELECT ON v_student_public TO registrar;
GO
EXECUTE AS USER = 'registrar';
SELECT USER_NAME() AS current_user_name;
SELECT * FROM v_student_public;
SELECT * FROM students;
GO
REVERT;
GO</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose --profile mssql up -d mssql
docker compose exec mssql /opt/mssql-tools18/bin/sqlcmd -C -S localhost -U sa -P "Lab#12345" -i /labs/13-mssql-views.sql -W</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ตัดมาเฉพาะส่วนสำคัญ)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Msg 550, Level 16, State 1 ... The attempted insert or update failed because the target view
either specifies WITH CHECK OPTION or spans a view that specifies WITH CHECK OPTION ...
The text for object 'v_student_secret' is encrypted.
subject_id students total_score
---------- -------- -----------
ACC201     1        78
DB301      3        243
Msg 5074, Level 16 ... The object 'v_subject_stats' is dependent on column 'score'.
Msg 4922, Level 16 ... ALTER TABLE DROP COLUMN score failed because one or more objects access this column.
current_user_name
-----------------
registrar
(ข้อมูล 3 แถวจาก v_student_public)
Msg 229, Level 14 ... The SELECT permission was denied on the object 'students', database 'college', schema 'dbo'.</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> <code class="inline-code">WITH ENCRYPTION</code> ซ่อนคำสั่งของ View, Indexed View (DB301 = 3 คน รวม 243) <strong>อัปเดตตามอัตโนมัติ</strong> ทันทีที่ INSERT ต่างจาก Materialized View ของ PostgreSQL ที่ต้อง REFRESH และ <code class="inline-code">SCHEMABINDING</code> ป้องกันการแก้ตารางที่ View ใช้อยู่ ส่วน <code class="inline-code">EXECUTE AS USER</code> ใช้ทดสอบสิทธิ์แบบเดียวกับ <code class="inline-code">SET ROLE</code> ของ PostgreSQL</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 9</div>
                    <div class="step-detail">
                        <strong>สรุปผลการทดลองและปิดห้องปฏิบัติการ</strong>
                        <div class="table-scroll">
                        <table class="grading-table wide" style="margin: 15px 0;">
                            <tr><th width="22%">ผลการทดลอง</th><th>MySQL 8.4</th><th>PostgreSQL 18</th><th>MongoDB 8.0</th><th>SQL Server 2025</th></tr>
                            <tr><td>แก้คำสั่งของ View</td><td>CREATE OR REPLACE / ALTER VIEW</td><td>CREATE OR REPLACE (เพิ่มคอลัมน์ได้อย่างเดียว)</td><td><code class="inline-code">collMod</code> หรือ drop แล้วสร้างใหม่</td><td>CREATE OR ALTER / ALTER VIEW</td></tr>
                            <tr><td>WITH CHECK OPTION</td><td>✔ ERROR 1369</td><td>✔ SQLSTATE 44000</td><td>- (อ่านอย่างเดียว)</td><td>✔ Msg 550</td></tr>
                            <tr><td>ผู้ใช้อ่านตารางจริง</td><td>✖ ERROR 1142</td><td>✖ permission denied</td><td>✖ Unauthorized</td><td>✖ Msg 229</td></tr>
                            <tr><td>View ตรวจสิทธิ์ผู้เรียก</td><td>SQL SECURITY INVOKER → ERROR 1356</td><td>security_invoker → permission denied</td><td>-</td><td>-</td></tr>
                            <tr><td>เก็บผลลัพธ์จริง</td><td>✖</td><td>Materialized View (ต้อง REFRESH)</td><td>$merge / $out</td><td>Indexed View (อัตโนมัติ)</td></tr>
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
                                <li><strong><code>ERROR 2002 (HY000): Can't connect to local MySQL server through socket</code></strong> — MySQL เปิดครั้งแรกจะสร้างไฟล์และรีสตาร์ตตัวเองอีกรอบ (1–2 นาที) รอให้ <code>docker compose logs mysql</code> แสดง <code>ready for connections</code> ครั้งสุดท้ายก่อน</li>
                                <li><strong><code>relation "v_..." already exists</code> / <code>ERROR 1050 Table 'v_...' already exists</code></strong> — สร้าง View ชื่อซ้ำ ใช้ <code>CREATE OR REPLACE VIEW</code> หรือ <code>DROP VIEW IF EXISTS</code> ก่อน</li>
                                <li><strong><code>cannot drop columns from view</code></strong> — PostgreSQL ไม่ให้ลดคอลัมน์ด้วย OR REPLACE ให้ <code>DROP VIEW</code> แล้วสร้างใหม่ (สิทธิ์ที่ GRANT ไว้จะหายด้วย ต้องให้ใหม่)</li>
                                <li><strong><code>cannot drop view ... because other objects depend on it</code></strong> — มี View อื่นอ้างถึง ตรวจสอบก่อนใช้ <code>CASCADE</code></li>
                                <li><strong><code>new row violates check option for view</code> / <code>CHECK OPTION failed</code></strong> — ข้อมูลไม่ตรงเงื่อนไข WHERE ของ View (เป็นการป้องกันที่ถูกต้อง)</li>
                                <li><strong><code>cannot update view</code> / <code>ERROR 1288 ... is not updatable</code></strong> — View มี GROUP BY, DISTINCT, ฟังก์ชันรวม หรือ JOIN ให้แก้ที่ตารางจริงแทน</li>
                                <li><strong><code>ERROR 1356 ... definer/invoker of view lack rights</code></strong> — View แบบ INVOKER หรือผู้สร้าง View (DEFINER) ถูกลบ/ไม่มีสิทธิ์ตารางต้นทางแล้ว</li>
                                <li><strong><code>Cannot create index ... SET options off: 'QUOTED_IDENTIFIER'</code></strong> — SQL Server Indexed View ต้อง <code>SET QUOTED_IDENTIFIER ON</code> ก่อนสร้าง View (sqlcmd ปิดไว้เป็นค่าเริ่มต้น)</li>
                                <li><strong>MongoDB <code>Authentication failed</code></strong> — ตรวจรหัสผ่าน และเข้ารหัส <code>#</code> เป็น <code>%23</code> ใน URI</li>
                                <li><strong>Run SQL ในหน้าเว็บขึ้น <code>relation "v_transcript" does not exist</code></strong> — ตัวอย่างนั้นต้องใช้ View จากตัวอย่างก่อนหน้า ให้กด Run ตัวอย่างก่อนหน้าก่อน</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล (Assignment)</h3>
                <p><strong>ใบงานที่ 3: ออกแบบ View เพื่อการใช้งานและความมั่นคงปลอดภัยของระบบทะเบียนวิทยาลัย</strong></p>
                <br>
                <p><strong>สถานการณ์:</strong> วิทยาลัยต้องการเปิดให้ผู้ใช้ 3 กลุ่มเข้าถึงฐานข้อมูลตัวอย่างในหน่วยนี้ โดยไม่ให้สิทธิ์ตารางจริงแก่ใครเลย</p>
                <p><strong>คำสั่ง:</strong> เขียนคำสั่ง SQL ลงไฟล์ <code class="inline-code">assignment3.sql</code> ทดสอบด้วย Run SQL ในหน้าเว็บ (PostgreSQL) และทดสอบซ้ำใน MySQL ของ View Lab</p>
                <ul style="margin-left: 20px;">
                    <li><strong>View 1: <code class="inline-code">v_scholarship</code></strong> รายชื่อนักศึกษาที่กำลังศึกษาและ GPA ตั้งแต่ 3.50 พร้อมชื่อแผนก (ไม่แสดงเบอร์โทรและเลขบัตร) ให้สิทธิ์ <code class="inline-code">registrar</code></li>
                    <li><strong>View 2: <code class="inline-code">v_my_dept_students</code></strong> นักศึกษาแผนกช่างไฟฟ้า (dept_id = 3) ที่ครูแผนกแก้ไข GPA ได้ แต่ <strong>ต้องย้ายนักศึกษาไปแผนกอื่นไม่ได้</strong> (ใช้ WITH CHECK OPTION) ให้สิทธิ์ SELECT, UPDATE แก่ <code class="inline-code">teacher</code></li>
                    <li><strong>View 3: <code class="inline-code">v_dept_report</code></strong> สรุปรายแผนก: จำนวนนักศึกษา, GPA เฉลี่ย, จำนวนที่พักการเรียน และคะแนนเฉลี่ยทุกวิชา ให้สิทธิ์ <code class="inline-code">web_portal</code></li>
                    <li>ทดสอบด้วย <code class="inline-code">SET ROLE</code> (หรือผู้ใช้จริงใน MySQL) ให้ครบ: อ่าน View ได้, อ่านตารางจริงไม่ได้, UPDATE ที่ถูกต้องผ่าน, UPDATE ที่ย้ายแผนกถูกปฏิเสธ</li>
                    <li>(ท้าทาย) สร้าง <code class="inline-code">mv_dept_report</code> เป็น Materialized View ใน PostgreSQL และอธิบายว่าควร REFRESH เมื่อใด หรือสร้าง View เดียวกันใน MongoDB ด้วย <code class="inline-code">db.createView</code></li>
                    <li>ตอบคำถามท้ายใบงาน: (1) ทำไมการให้สิทธิ์เฉพาะ View จึงปลอดภัยกว่าการบอกผู้ใช้ว่า "ห้ามดูคอลัมน์ salary" (2) DEFINER กับ INVOKER ต่างกันอย่างไร ควรใช้แบบใดเมื่อใด</li>
                </ul>
                <p>ส่งไฟล์ <code class="inline-code">assignment3.sql</code> พร้อมภาพหน้าจอผลการทดสอบสิทธิ์ทุกข้อ และคำตอบเป็นไฟล์ PDF</p>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• สร้าง View ทั้ง 3 ตัวได้ถูกต้องตามเงื่อนไข ซ่อนคอลัมน์และกรองแถวได้ครบ (1.5 คะแนน)</li>
                    <li>• ใช้ GRANT และ WITH CHECK OPTION ได้ถูกต้อง พร้อมหลักฐานการทดสอบสิทธิ์ทั้งกรณีผ่านและถูกปฏิเสธ (1.5 คะแนน)</li>
                    <li>• ทดสอบใน 2 ระบบฐานข้อมูล (PostgreSQL ในหน้าเว็บ และ MySQL ใน Docker) และอธิบายความแตกต่างของคำสั่ง (1 คะแนน)</li>
                    <li>• ตอบคำถามท้ายใบงานได้ถูกต้องตามหลักการ Least Privilege (0.5 คะแนน)</li>
                    <li>• ความเป็นระเบียบของไฟล์ คอมเมนต์อธิบายคำสั่ง และความตรงต่อเวลา (0.5 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script type="text/plain" id="sql-seed">
-- ฐานข้อมูลตัวอย่าง: วิทยาลัยเทคโนโลยีฐานข้อมูลพรชัยอุปถัมภ์ (ใช้ทั้งหน่วยที่ 3)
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
    </script>
    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/sql-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/sql-runner.js"); ?>"></script>
</body>

</html>
