<?php
$base_dir = "../"; // ถอยกลับ 1 ชั้นเพื่อไปหาโฟลเดอร์หลัก
$active_nav = "database"; // เปิดสถานะเมนูที่วิชา เทคโนโลยีการจัดการฐานข้อมูล
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 5: การควบคุมการทำงานอัตโนมัติด้วย Trigger และ Event</title>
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
        /* ตัวจำลองของหน่วยที่ 5: เส้นทางของแถวผ่าน Trigger (5.3) และ Event Scheduler (5.9) */
        .sim-box { border: 2px solid #0f172a; border-radius: 10px; padding: 14px 18px; background: #f8fafc; margin: 15px 0; }
        .sim-note { font-size: 0.88rem; color: #475569; }
        .sim-controls { display: flex; flex-wrap: wrap; gap: 8px; margin: 10px 0; align-items: center; }
        .sim-controls button { border: 0; border-radius: 6px; padding: 7px 12px; font-family: inherit; font-size: 0.86rem; font-weight: 700; color: #fff; background: #0f172a; cursor: pointer; }
        .sim-controls button.ok { background: #16a34a; } .sim-controls button.bad { background: #dc2626; }
        .sim-controls button:disabled { opacity: 0.5; cursor: wait; }
        .tg-steps { display: grid; grid-template-columns: repeat(5, 1fr); gap: 6px; margin: 12px 0; }
        .tg-step { background: #fff; border: 2px solid #cbd5e1; border-radius: 8px; padding: 8px 6px; text-align: center; font-size: 0.8rem; font-weight: 700; color: #64748b; min-height: 64px; }
        .tg-step small { display: block; font-weight: 400; font-size: 0.72rem; margin-top: 3px; }
        .tg-step.run { border-color: #ea580c; background: #fff7ed; color: #9a3412; }
        .tg-step.pass { border-color: #16a34a; background: #f0fdf4; color: #14532d; }
        .tg-step.fail { border-color: #dc2626; background: #fef2f2; color: #991b1b; }
        .tg-step.undo { border-color: #94a3b8; background: #f1f5f9; color: #64748b; text-decoration: line-through; }
        .tg-state { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; font-size: 0.88rem; }
        .tg-state div { background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 8px 12px; }
        .tg-msg { margin-top: 10px; font-size: 0.9rem; font-weight: 700; min-height: 1.4em; }
        .ev-clock { font-family: Consolas, "Courier New", monospace; font-size: 1.15rem; font-weight: 700; background: #0f172a; color: #fbbf24; border-radius: 6px; padding: 4px 12px; }
        .ev-table { width: 100%; border-collapse: collapse; font-size: 0.86rem; margin: 10px 0; background: #fff; }
        .ev-table th, .ev-table td { border: 1px solid #cbd5e1; padding: 6px 10px; text-align: left; }
        .ev-table th { background: #e2e8f0; }
        .ev-table tr.fire td { background: #fef9c3; }
        .ev-table tr.gone td { color: #94a3b8; text-decoration: line-through; }
        .ev-log { background: #0f172a; color: #e2e8f0; border-radius: 8px; padding: 8px 12px; font-family: Consolas, "Courier New", monospace; font-size: 0.8rem; height: 132px; overflow-y: auto; white-space: pre-wrap; }
        @media (max-width: 640px) { .tg-steps { grid-template-columns: 1fr 1fr; } .tg-state { grid-template-columns: 1fr; } }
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
            <h2>หน่วยที่ 5: การควบคุมการทำงานอัตโนมัติด้วย Trigger และ Event</h2>
            <p>สัปดาห์ที่ 7-8 | เวลาเรียน 10 ชั่วโมง (ทฤษฎี 2 ชม. ปฏิบัติ 8 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p>
                        <strong>Trigger</strong> คือชุดคำสั่งที่ผูกไว้กับตาราง และ <strong>ทำงานเองโดยอัตโนมัติ</strong> ทุกครั้งที่มีคำสั่ง INSERT, UPDATE หรือ DELETE กับตารางนั้น ไม่ว่าคำสั่งจะมาจากโปรแกรมใดหรือผู้ใช้คนใด จึงใช้บังคับกฎของข้อมูลที่ <strong>ไม่มีทางอ้อม</strong> เช่น บันทึกประวัติการแก้ไข (Audit Log) ตรวจกฎที่ต้องดูข้อมูลหลายตาราง และปรับยอดสรุปให้ตรงกับข้อมูลจริงเสมอ ส่วน <strong>Event</strong> คือชุดคำสั่งที่ฐานข้อมูล <strong>ทำงานเองเมื่อถึงเวลา</strong> ที่กำหนด (ครั้งเดียวหรือทำซ้ำตามรอบ) ผ่าน Event Scheduler ใช้กับงานดูแลระบบ เช่น ลบข้อมูลเก่าทุกคืน หรือสรุปสถิติทุกชั่วโมง
                    </p>
                    <p>
                        หน่วยนี้ฝึกสร้าง Trigger ได้ทันทีในหน้าเว็บด้วย <strong>PostgreSQL ตัวจริงที่ทำงานในเบราว์เซอร์</strong> (กด ▶ Run SQL) มีภาพและตัวจำลองให้เห็นลำดับการทำงานของ Trigger และ Event Scheduler ทีละขั้น จากนั้นเปรียบเทียบกับ MySQL, MariaDB, SQL Server, Oracle และฐานข้อมูล NoSQL แล้วทดลองจริงด้วย Docker: Trigger ใน 3 ระบบ, <code class="inline-code">CREATE EVENT</code> ของ MySQL ที่เห็นการทำงานตามเวลาจริง, <code class="inline-code">pg_cron</code> ของ PostgreSQL และโปรแกรม PHP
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
                        <td>1. อธิบายหลักการทำงาน ประโยชน์ และข้อควรระวังของ Trigger ได้<br>2. อธิบายประเภทของ Trigger (BEFORE / AFTER, ระดับแถว / ระดับคำสั่ง) และตัวแปร OLD / NEW ได้<br>3. อธิบายหลักการทำงานของ Event Scheduler และรูปแบบการตั้งเวลาได้</td>
                    </tr>
                    <tr>
                        <td><strong>ด้านทักษะ (Practice - P)</strong></td>
                        <td>1. สร้าง Trigger เพื่อบันทึกประวัติการเปลี่ยนแปลงข้อมูล (Audit Log) ได้<br>2. สร้าง Trigger เพื่อตรวจสอบความถูกต้องและปรับปรุงข้อมูลสรุปโดยอัตโนมัติได้<br>3. ตั้งเวลาประมวลผลงานอัตโนมัติด้วย Event และตรวจสอบผลการทำงานได้<br>4. ทดสอบ Trigger และ Event ใน MySQL และ PostgreSQL ด้วย Docker ได้</td>
                    </tr>
                    <tr>
                        <td><strong>ด้านเจตคติ (Attitude - A)</strong></td>
                        <td>1. ปฏิบัติงานด้วยความรอบคอบ เนื่องจาก Trigger ทำงานโดยไม่ปรากฏให้เห็นในขั้นตอนปกติ หากผิดพลาดจะกระทบข้อมูลวงกว้าง<br>2. จัดทำเอกสารและทดสอบ Trigger / Event ทั้งกรณีปกติและกรณีผิดพลาดก่อนนำไปใช้งานจริง</td>
                    </tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 5</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#sample-db">ฐานข้อมูลตัวอย่างและวิธีใช้ Run SQL</a></li>
                    <li><a href="#topic-5-1">เรื่องที่ 5.1: Trigger คืออะไร ประโยชน์และข้อควรระวัง</a></li>
                    <li><a href="#topic-5-2">เรื่องที่ 5.2: การสร้าง Trigger ตัวแรก: บันทึกประวัติการแก้ไข (Audit Log)</a></li>
                    <li><a href="#topic-5-3">เรื่องที่ 5.3: จังหวะ BEFORE / AFTER และตัวแปร OLD / NEW</a></li>
                    <li><a href="#topic-5-4">เรื่องที่ 5.4: Trigger ตรวจกฎของงาน และปรับยอดสรุปอัตโนมัติ</a></li>
                    <li><a href="#topic-5-5">เรื่องที่ 5.5: ระดับแถวกับระดับคำสั่ง และการกำหนดเงื่อนไขให้ Trigger</a></li>
                    <li><a href="#topic-5-6">เรื่องที่ 5.6: Trigger กับความถูกต้องของข้อมูล และ Trigger ที่ทำงานต่อกันเป็นทอด</a></li>
                    <li><a href="#topic-5-7">เรื่องที่ 5.7: Trigger กับสิทธิ์ของผู้ใช้ และ INSTEAD OF Trigger บน View</a></li>
                    <li><a href="#topic-5-8">เรื่องที่ 5.8: การดูรายการ ปิดชั่วคราว และลบ Trigger</a></li>
                    <li><a href="#topic-5-9">เรื่องที่ 5.9: Event Scheduler: งานที่ทำเองตามเวลา</a></li>
                    <li><a href="#topic-5-10">เรื่องที่ 5.10: เปรียบเทียบ Trigger และงานตามเวลาในระบบฐานข้อมูลต่าง ๆ</a></li>
                    <li><a href="#playground">SQL Playground: ทดลองเขียนเอง</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: Trigger Lab — MySQL, PostgreSQL, SQL Server และโปรแกรม PHP ด้วย Docker (9 ขั้นตอน)</a></li>
                </ul>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="sample-db">
                <h3>🧪 ฐานข้อมูลตัวอย่างและวิธีใช้ Run SQL</h3>
                <p>หน่วยนี้ใช้ฐานข้อมูล <strong>"วิทยาลัยเทคโนโลยีฐานข้อมูลพรชัยอุปถัมภ์"</strong> ชุดเดียวกับหน่วยที่ 3-4 (5 ตาราง) และเพิ่มอีก 3 ตารางสำหรับเรื่อง Trigger และ Event คลิกชื่อตารางเพื่อดูข้อมูล:</p>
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
                    <summary><strong>▦ score_log</strong> — ประวัติการแก้ไขคะแนน (เริ่มต้นไม่มีข้อมูล <strong>Trigger จะเป็นผู้บันทึก</strong>)</summary>
                    <div class="table-scroll"><table class="grading-table">
                        <tr><th>log_id</th><th>student_id</th><th>subject_id</th><th>old_score</th><th>new_score</th><th>changed_by</th><th>changed_at</th></tr>
                        <tr><td colspan="7" style="text-align:center; color:#64748b;">(ยังไม่มีข้อมูล) log_id เพิ่มค่าอัตโนมัติ และ changed_at บันทึกเวลาปัจจุบันให้เอง</td></tr>
                    </table></div>
                </details>
                <details class="sample-table">
                    <summary><strong>▦ subject_seats</strong> — จำนวนที่นั่งของแต่ละรายวิชา (4 แถว) <strong>Trigger จะปรับค่า enrolled ให้เอง</strong></summary>
                    <div class="table-scroll"><table class="grading-table">
                        <tr><th>subject_id</th><th>max_seats (รับได้)</th><th>enrolled (ลงทะเบียนแล้ว)</th></tr>
                        <tr><td>DB301</td><td>6</td><td>5</td></tr>
                        <tr><td>WEB302</td><td>40</td><td>3</td></tr>
                        <tr><td>ACC201</td><td>40</td><td>2</td></tr>
                        <tr><td>ELE210</td><td>40</td><td>2</td></tr>
                    </table></div>
                </details>
                <details class="sample-table">
                    <summary><strong>▦ login_log</strong> — ประวัติการเข้าสู่ระบบ (8 แถว อายุตั้งแต่ 2 ชั่วโมงถึง 400 วัน) ใช้กับเรื่อง Event</summary>
                    <div class="table-scroll"><table class="grading-table">
                        <tr><th>log_id</th><th>username</th><th>login_at (เทียบกับเวลาที่เปิดหน้านี้)</th></tr>
                        <tr><td>1</td><td>6701</td><td>400 วันก่อน</td></tr>
                        <tr><td>2</td><td>6702</td><td>250 วันก่อน</td></tr>
                        <tr><td>3</td><td>6704</td><td>120 วันก่อน</td></tr>
                        <tr><td>4</td><td>6701</td><td>95 วันก่อน</td></tr>
                        <tr><td>5</td><td>6706</td><td>60 วันก่อน</td></tr>
                        <tr><td>6</td><td>6702</td><td>20 วันก่อน</td></tr>
                        <tr><td>7</td><td>6707</td><td>3 วันก่อน</td></tr>
                        <tr><td>8</td><td>6701</td><td>2 ชั่วโมงก่อน</td></tr>
                    </table></div>
                </details>
                <div id="sql-db-panel">
                    <strong>▶ วิธีใช้: กด Run SQL ได้ทันทีในหน้าเว็บ (เหมือน W3Schools "Try it Yourself")</strong>
                    <ul style="margin: 8px 0 8px 20px; line-height: 1.8;">
                        <li>กล่องโค้ดที่มีปุ่ม <strong style="color:#16a34a;">▶ Run SQL</strong> รันด้วย <strong>PostgreSQL 18 ตัวจริง</strong> ที่ทำงานในเบราว์เซอร์ (PGlite) ไม่ต้องติดตั้งอะไร การกดครั้งแรกจะดาวน์โหลดประมาณ 5 MB</li>
                        <li><strong>คลิกแก้ไขโค้ดในกล่องได้</strong> รันหลายคำสั่งได้โดยคั่นด้วย <code class="inline-code">;</code> ถ้าคำสั่งใดผิดจะหยุดที่คำสั่งนั้นและแจ้ง Error พร้อมรหัส SQLSTATE และตำแหน่งบรรทัดใน Trigger Function</li>
                        <li>ทุกกล่องใช้ <strong>ฐานข้อมูลเดียวกัน</strong> Trigger ที่สร้างในกล่องหนึ่งจะ <strong>ทำงานกับคำสั่งในทุกกล่องถัดไป</strong> จึงต้องรันตัวอย่าง <strong>ตามลำดับ</strong> และทุกอย่างหายไปเมื่อรีเฟรชหน้าเว็บ</li>
                        <li>ข้อความที่ Trigger พิมพ์ออกมาด้วย <code class="inline-code">RAISE NOTICE</code> จะแสดงเป็นแถบสีฟ้า <strong style="color:#1e40af;">📢 NOTICE</strong></li>
                        <li>มีบทบาท (Role) สำหรับทดลองเรื่องสิทธิ์ 3 บทบาท: <code class="inline-code">registrar</code>, <code class="inline-code">teacher</code>, <code class="inline-code">web_portal</code> ทุกครั้งที่กด Run จะเริ่มด้วยผู้ใช้ <code class="inline-code">postgres</code> (ผู้ดูแลระบบ)</li>
                        <li>PostgreSQL ในเบราว์เซอร์ <strong>ไม่มีตัวตั้งเวลา</strong> เรื่อง Event (5.9) จึงใช้ตัวจำลองในหน้าเว็บ และทดลองของจริงใน Docker ท้ายหน่วย</li>
                    </ul>
                    <button type="button" data-sql-open>เปิดฐานข้อมูล</button>
                    <button type="button" data-sql-reset>↺ คืนค่าฐานข้อมูลตัวอย่าง</button>
                    <span class="sql-db-status" style="font-size:0.9rem;"></span>
                    <div style="font-size:0.85rem; margin-top:8px;"><strong>ฐานข้อมูลของคุณ:</strong> ▦ = ตาราง, <span style="color:#15803d;">👁 = View</span>, <span style="color:#1d4ed8;">ƒ = Function</span>, <span style="color:#c2410c;">⚙ = Procedure</span>, <span style="color:#be123c;">⚡ = Trigger → ตารางที่ผูกไว้</span> (ชี้ที่ชื่อเพื่อดูรายละเอียด)</div>
                    <div class="sql-db-list"></div>
                </div>
                <p>ทดลองกด Run เพื่อดูจำนวนที่นั่งของแต่ละรายวิชา เทียบกับจำนวนที่ลงทะเบียนจริง:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT s.subject_id, s.max_seats, s.enrolled,
       (SELECT COUNT(*) FROM enrollments AS e WHERE e.subject_id = s.subject_id) AS real_count
FROM subject_seats AS s
ORDER BY s.subject_id;</pre>
</div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <!-- ===================== 5.1 ===================== -->
                <h4 class="topic-title" id="topic-5-1">เรื่องที่ 5.1: Trigger คืออะไร ประโยชน์และข้อควรระวัง</h4>
                <p>
                    ในหน่วยที่ 4 เราเขียน Procedure <code class="inline-code">sp_update_score</code> ให้บันทึกประวัติทุกครั้งที่แก้คะแนน แต่วิธีนี้ได้ผลเฉพาะเมื่อ <strong>ทุกคนเรียกใช้ Procedure</strong> ถ้ามีโปรแกรมรุ่นเก่า หรือผู้ดูแลระบบพิมพ์คำสั่ง <code class="inline-code">UPDATE</code> กับตารางโดยตรง คะแนนจะเปลี่ยนโดยไม่มีร่องรอย
                </p>
                <p>
                    <strong>Trigger</strong> (ทริกเกอร์ แปลว่า "ไกปืน") แก้ปัญหานี้ด้วยการผูกชุดคำสั่งไว้กับ <strong>ตาราง</strong> โดยตรง เมื่อเกิดเหตุการณ์ INSERT, UPDATE หรือ DELETE กับตาราง ฐานข้อมูลจะ "ลั่นไก" ให้ชุดคำสั่งนั้นทำงานเอง ไม่มีใครต้องเรียก และ <strong>ไม่มีใครข้ามได้</strong> ดังรูปที่ 5.1
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit5-concept.svg" alt="แผนภาพเปรียบเทียบการบันทึกประวัติด้วย Stored Procedure ซึ่งโปรแกรมที่ UPDATE ตารางโดยตรงจะไม่มีประวัติ กับการผูก Trigger ไว้กับตาราง enrollments ซึ่งทุกโปรแกรมที่ UPDATE จะถูกบันทึกลง score_log" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 5.1:</strong> บันทึกประวัติด้วย Procedure มีทางอ้อมได้ แต่ Trigger ผูกอยู่กับตารางจึงไม่มีทางอ้อม
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p><strong>ตัวอย่างที่ 1</strong> ปัญหาเมื่อยังไม่มี Trigger: แก้คะแนนด้วย UPDATE โดยตรง คะแนนเปลี่ยน แต่ตาราง <code class="inline-code">score_log</code> ว่างเปล่า ไม่มีทางรู้ว่าคะแนนเดิมคือเท่าใด ใครแก้ และแก้เมื่อใด:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>UPDATE enrollments SET score = 50 WHERE student_id = '6703' AND subject_id = 'DB301';

SELECT student_id, subject_id, score FROM enrollments WHERE student_id = '6703';
SELECT * FROM score_log;</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="26%">ประโยชน์ของ Trigger</th><th>คำอธิบาย</th><th width="27%">ตัวอย่างในหน่วยนี้</th></tr>
                    <tr><td><strong>1. บันทึกประวัติ (Audit Log)</strong></td><td>เก็บว่าใคร แก้อะไร จากค่าใดเป็นค่าใด เมื่อใด โดยโปรแกรมไม่ต้องเขียนโค้ดเพิ่ม และผู้ใช้เลี่ยงไม่ได้</td><td><code class="inline-code">trg_score_audit</code></td></tr>
                    <tr><td><strong>2. บังคับกฎของงานที่ซับซ้อน</strong></td><td>กฎที่ CHECK และ FOREIGN KEY ทำไม่ได้ เพราะต้องดูข้อมูล <strong>ตารางอื่น</strong> หรือเทียบ <strong>ค่าเดิมกับค่าใหม่</strong></td><td>ห้ามแก้คะแนนผู้ที่จบแล้ว, วิชาเต็ม</td></tr>
                    <tr><td><strong>3. ปรับข้อมูลให้เรียบร้อยก่อนบันทึก</strong></td><td>ตัดช่องว่าง จัดรูปแบบ เติมค่าเริ่มต้นที่ต้องคำนวณ ทำให้ข้อมูลสะอาดไม่ว่ามาจากโปรแกรมใด</td><td><code class="inline-code">trg_student_clean</code></td></tr>
                    <tr><td><strong>4. รักษาข้อมูลสรุปให้ตรงเสมอ</strong></td><td>ตัวนับ ยอดรวม หรือตารางสรุป ถูกปรับทันทีที่ข้อมูลต้นทางเปลี่ยน ไม่ต้องนับใหม่ทุกครั้งที่ต้องการดู</td><td><code class="inline-code">subject_seats.enrolled</code></td></tr>
                    <tr><td><strong>5. ป้องกันการกระทำที่ไม่ควรเกิด</strong></td><td>ห้ามลบหรือแก้ข้อมูลสำคัญ แม้ผู้ใช้จะมีสิทธิ์ตารางนั้น</td><td>ห้ามลบประวัติใน <code class="inline-code">score_log</code></td></tr>
                    <tr><td><strong>6. ทำให้ View แก้ไขได้</strong></td><td>กำหนดเองว่าเมื่อมีการ UPDATE ผ่าน View ที่ซับซ้อน จะให้แก้ตารางจริงอย่างไร</td><td><code class="inline-code">INSTEAD OF</code> Trigger</td></tr>
                </table>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="30%">ข้อควรระวัง</th><th>คำอธิบาย</th></tr>
                    <tr><td><strong>ทำงานโดยมองไม่เห็น</strong></td><td>ผู้ที่อ่านโค้ดโปรแกรมจะไม่เห็นว่ามีอะไรเกิดขึ้นเพิ่ม เมื่อผลลัพธ์ผิดจากที่คาดจึงหาสาเหตุยาก ต้องมีเอกสารว่าตารางใดมี Trigger อะไร</td></tr>
                    <tr><td><strong>ทำให้คำสั่งช้าลง</strong></td><td>Trigger ระดับแถวทำงาน 1 ครั้งต่อ 1 แถว คำสั่งที่แก้ 100,000 แถวจะเรียก Trigger 100,000 ครั้ง จึงต้องให้ Trigger ทำงานสั้นและเร็ว</td></tr>
                    <tr><td><strong>ผิดพลาดแล้วกระทบวงกว้าง</strong></td><td>ถ้า Trigger มีข้อผิดพลาด <strong>ทุกโปรแกรม</strong> ที่ใช้ตารางนั้นจะบันทึกข้อมูลไม่ได้พร้อมกัน</td></tr>
                    <tr><td><strong>ทำงานต่อกันเป็นทอด</strong></td><td>Trigger ที่แก้ตารางอื่นจะทำให้ Trigger ของตารางนั้นทำงานต่อ อาจวนไม่รู้จบ (ดูเรื่องที่ 5.6)</td></tr>
                    <tr><td><strong>ไวยากรณ์ต่างกันในแต่ละระบบ</strong></td><td>ต่างกันมากกว่า Procedure เช่น SQL Server ไม่มี OLD / NEW และไม่มี BEFORE (ดูเรื่องที่ 5.10)</td></tr>
                </table>
                <p class="w3-ref">📚 อ่านเพิ่มเติม: <a href="https://www.postgresql.org/docs/18/trigger-definition.html" target="_blank" rel="noopener">PostgreSQL 18 — Overview of Trigger Behavior</a> · <a href="https://dev.mysql.com/doc/refman/8.4/en/triggers.html" target="_blank" rel="noopener">MySQL 8.4 — Using Triggers</a></p>

                <!-- ===================== 5.2 ===================== -->
                <h4 class="topic-title" id="topic-5-2">เรื่องที่ 5.2: การสร้าง Trigger ตัวแรก: บันทึกประวัติการแก้ไข (Audit Log)</h4>
                <p>
                    ใน PostgreSQL การสร้าง Trigger มี <strong>2 ขั้น</strong> ดังรูปที่ 5.2 คือ (1) สร้าง <strong>Trigger Function</strong> บอกว่า "จะทำอะไร" เป็น Function ภาษา PL/pgSQL แบบเดียวกับหน่วยที่ 4 แต่ระบุ <code class="inline-code">RETURNS trigger</code> และ (2) สั่ง <strong>CREATE TRIGGER</strong> บอกว่า "ทำเมื่อใด กับตารางใด" (MySQL และ SQL Server รวมสองขั้นนี้ไว้ในคำสั่งเดียว ดูในปฏิบัติการ)
                </p>
                <div class="syntax-box">-- ขั้นที่ 1: Trigger Function
CREATE [OR REPLACE] FUNCTION ชื่อฟังก์ชัน()
RETURNS trigger
LANGUAGE plpgsql
AS $$
BEGIN
  ...                        -- ใช้ OLD.ชื่อคอลัมน์ และ NEW.ชื่อคอลัมน์ ได้
  RETURN NEW;                -- (หรือ OLD / NULL ตามชนิดของ Trigger)
END;
$$;

-- ขั้นที่ 2: ผูก Function เข้ากับตาราง
CREATE [OR REPLACE] TRIGGER ชื่อทริกเกอร์
{ BEFORE | AFTER } { INSERT | UPDATE | DELETE } ON ชื่อตาราง
FOR EACH { ROW | STATEMENT }
EXECUTE FUNCTION ชื่อฟังก์ชัน();</div>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit5-anatomy.svg" alt="แผนภาพส่วนประกอบของ Trigger ใน PostgreSQL ส่วนที่ 1 Trigger Function ที่ใช้ OLD และ NEW และ RETURN NEW ส่วนที่ 2 CREATE TRIGGER ที่ระบุจังหวะ เหตุการณ์ ตาราง และระดับ" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 5.2:</strong> ส่วนประกอบของ Trigger ใน PostgreSQL: Trigger Function และ CREATE TRIGGER
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p>
                    ภายใน Trigger Function มีตัวแปรพิเศษ 2 ตัวที่ฐานข้อมูลเตรียมให้ คือ <code class="inline-code">OLD</code> (แถวก่อนการเปลี่ยนแปลง) และ <code class="inline-code">NEW</code> (แถวหลังการเปลี่ยนแปลง) นิยมตั้งชื่อ Trigger ขึ้นต้นด้วย <code class="inline-code">trg_</code> และ Trigger Function ขึ้นต้นด้วย <code class="inline-code">tf_</code>
                </p>
                <p><strong>ตัวอย่างที่ 2</strong> สร้าง Trigger ตัวแรก: ทุกครั้งที่มีการ UPDATE ตาราง enrollments ให้บันทึกคะแนนเดิมและคะแนนใหม่ลง score_log (<code class="inline-code">current_user</code> คือชื่อผู้ใช้ที่สั่งคำสั่ง):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- ขั้นที่ 1: จะทำอะไร
CREATE OR REPLACE FUNCTION tf_log_score()
RETURNS trigger
LANGUAGE plpgsql
AS $$
BEGIN
  INSERT INTO score_log (student_id, subject_id, old_score, new_score, changed_by)
  VALUES (OLD.student_id, OLD.subject_id, OLD.score, NEW.score, current_user);
  RETURN NEW;
END;
$$;

-- ขั้นที่ 2: ทำเมื่อใด กับตารางใด
CREATE OR REPLACE TRIGGER trg_score_audit
AFTER UPDATE ON enrollments
FOR EACH ROW
EXECUTE FUNCTION tf_log_score();</pre>
</div>
                <div class="try-hint">🔍 <strong>สังเกตกรอบ "ฐานข้อมูลของคุณ" ด้านบน:</strong> มี <span style="color:#1d4ed8; font-weight:700;">ƒ tf_log_score()</span> และ <span style="color:#be123c; font-weight:700;">⚡ trg_score_audit → enrollments</span> เพิ่มขึ้น แต่ยังไม่มีอะไรเกิดขึ้นกับข้อมูล เพราะ Trigger จะทำงานเมื่อมีเหตุการณ์เท่านั้น</div>
                <p><strong>ตัวอย่างที่ 3</strong> ทดสอบ: สั่ง UPDATE ธรรมดาเหมือนตัวอย่างที่ 1 โดย <strong>ไม่ได้สั่ง INSERT ลง score_log เลย</strong>:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>UPDATE enrollments SET score = 52 WHERE student_id = '6703' AND subject_id = 'DB301';

SELECT log_id, student_id, subject_id, old_score, new_score, changed_by, changed_at
FROM score_log ORDER BY log_id;</pre>
</div>
                <div class="observe">🔍 <strong>สังเกต:</strong> ประวัติ "50 → 52 โดย postgres" ถูกบันทึกเองพร้อมเวลา คำสั่ง UPDATE รายงานว่าสำเร็จ 1 แถวตามปกติ ผู้ใช้และโปรแกรมไม่รู้เลยว่ามี Trigger ทำงานอยู่เบื้องหลัง</div>
                <p><strong>ตัวอย่างที่ 4</strong> คำสั่งเดียวที่แก้หลายแถว: <code class="inline-code">FOR EACH ROW</code> ทำให้ Trigger ทำงาน <strong>1 ครั้งต่อ 1 แถวที่ถูกแก้</strong> วิชา ELE210 มีผู้ลงทะเบียน 2 คน จึงได้ประวัติเพิ่ม 2 แถว:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>UPDATE enrollments SET score = score + 1 WHERE subject_id = 'ELE210';

SELECT log_id, student_id, subject_id, old_score, new_score, changed_by
FROM score_log ORDER BY log_id;</pre>
</div>

                <!-- ===================== 5.3 ===================== -->
                <h4 class="topic-title" id="topic-5-3">เรื่องที่ 5.3: จังหวะ BEFORE / AFTER และตัวแปร OLD / NEW</h4>
                <p>
                    Trigger เลือกจังหวะการทำงานได้ 2 แบบ คือ <strong>BEFORE</strong> (ก่อนที่แถวจะถูกเขียนลงตาราง) และ <strong>AFTER</strong> (หลังจากเขียนแล้ว) ลำดับการทำงานทั้งหมดของ 1 แถวแสดงดังรูปที่ 5.3 จุดสำคัญคือ <strong>ถ้าขั้นใดผิดพลาด ทั้งคำสั่งจะถูกยกเลิก</strong> รวมถึงสิ่งที่ Trigger ทำไปแล้ว
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit5-timing.svg" alt="แผนภาพลำดับการทำงานเมื่อสั่ง UPDATE ได้แก่ BEFORE Trigger ตรวจ Constraint เขียนแถวลงตาราง AFTER Trigger และ COMMIT ถ้าผิดพลาดที่ขั้นใดจะยกเลิกทั้งคำสั่ง พร้อมตารางว่า OLD และ NEW มีในเหตุการณ์ INSERT UPDATE DELETE อย่างไร" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 5.3:</strong> ลำดับการทำงานของ BEFORE และ AFTER Trigger และตัวแปร OLD / NEW ในแต่ละเหตุการณ์
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>

                <div class="sim-box" id="tg-sim">
                    <strong>🎬 ตัวจำลอง: เส้นทางของคำสั่ง UPDATE ผ่าน Trigger ทีละขั้น</strong>
                    <div class="sim-note">ตาราง enrollments มี BEFORE Trigger (ตรวจว่านักศึกษายังไม่จบ) และ AFTER Trigger (บันทึกประวัติ) เลือกสถานการณ์แล้วดูว่าคำสั่งไปได้ถึงขั้นใด</div>
                    <div class="sim-controls">
                        <button type="button" class="ok" data-case="ok">▶ แก้ 48 → 52 (ปกติ)</button>
                        <button type="button" class="bad" data-case="before">▶ แก้คะแนนของผู้ที่จบแล้ว</button>
                        <button type="button" class="bad" data-case="check">▶ แก้เป็น 150 คะแนน</button>
                        <button type="button" class="bad" data-case="after">▶ ตารางประวัติเขียนไม่ได้</button>
                    </div>
                    <div class="tg-steps">
                        <div class="tg-step" data-step="0">① BEFORE Trigger<small>ตรวจกฎของงาน</small></div>
                        <div class="tg-step" data-step="1">② Constraint<small>CHECK 0-100</small></div>
                        <div class="tg-step" data-step="2">③ เขียนแถว<small>enrollments</small></div>
                        <div class="tg-step" data-step="3">④ AFTER Trigger<small>INSERT score_log</small></div>
                        <div class="tg-step" data-step="4">⑤ COMMIT<small>ผลถาวร</small></div>
                    </div>
                    <div class="tg-state">
                        <div>▦ enrollments.score = <strong data-tg="score">48</strong></div>
                        <div>▦ score_log มี <strong data-tg="log">0</strong> แถว</div>
                    </div>
                    <div class="tg-msg" data-tg="msg">เลือกสถานการณ์ด้านบนเพื่อเริ่ม</div>
                </div>

                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="18%">จังหวะ</th><th>ทำอะไรได้</th><th width="32%">เหมาะกับงาน</th></tr>
                    <tr><td><strong>BEFORE</strong></td><td><strong>แก้ค่าใน NEW ได้</strong> ก่อนบันทึก, ปฏิเสธด้วย RAISE EXCEPTION, ข้ามแถวนั้นเงียบ ๆ ด้วย <code class="inline-code">RETURN NULL</code></td><td>ปรับข้อมูลให้เรียบร้อย ตรวจกฎของงาน</td></tr>
                    <tr><td><strong>AFTER</strong></td><td>เห็นค่าที่บันทึกจริงแล้ว (ผ่าน Constraint ทุกข้อ) แก้ NEW ไม่ได้ แต่ยังปฏิเสธด้วย RAISE EXCEPTION ได้ ค่าที่ RETURN ไม่มีผล</td><td>บันทึกประวัติ ปรับยอดสรุปในตารางอื่น</td></tr>
                    <tr><td><strong>INSTEAD OF</strong></td><td>ทำงาน <strong>แทน</strong> คำสั่งเดิม ใช้ได้กับ View เท่านั้น (ดูเรื่องที่ 5.7)</td><td>ทำให้ View ที่ซับซ้อนแก้ไขได้</td></tr>
                </table>
                <p><strong>ตัวอย่างที่ 5</strong> BEFORE Trigger ที่ <strong>แก้ค่าใน NEW</strong>: ตัดช่องว่างหน้าหลังชื่อ ลบช่องว่างในเบอร์โทร และกำหนด gpa เป็น 0.00 ถ้าไม่ได้ส่งมา Trigger ตัวเดียวรับได้หลายเหตุการณ์ด้วย <code class="inline-code">INSERT OR UPDATE</code> (วงเล็บ [ ] ในผลลัพธ์ใส่ไว้ให้เห็นว่าไม่มีช่องว่างเหลือ):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR REPLACE FUNCTION tf_clean_student()
RETURNS trigger
LANGUAGE plpgsql
AS $$
BEGIN
  NEW.first_name := TRIM(NEW.first_name);
  NEW.last_name  := TRIM(NEW.last_name);
  NEW.phone      := REPLACE(NEW.phone, ' ', '');
  IF NEW.gpa IS NULL THEN
    NEW.gpa := 0.00;
  END IF;
  RETURN NEW;          -- ส่งแถวที่แก้แล้วกลับไปให้ฐานข้อมูลบันทึก
END;
$$;

CREATE OR REPLACE TRIGGER trg_student_clean
BEFORE INSERT OR UPDATE ON students
FOR EACH ROW
EXECUTE FUNCTION tf_clean_student();

DELETE FROM students WHERE student_id = '6709';   -- ล้างข้อมูลทดลองเดิม เพื่อให้รันซ้ำได้
INSERT INTO students (student_id, first_name, last_name, dept_id, phone)
VALUES ('6709', '   กานดา ', ' สุขใจ   ', 1, '081 111 1119');

SELECT student_id, '[' || first_name || ']' AS first_name, '[' || last_name || ']' AS last_name,
       gpa, phone, status
FROM students WHERE student_id = '6709';</pre>
</div>
                <div class="try-hint">✏️ <strong>ลองแก้:</strong> เปลี่ยน <code class="inline-code">RETURN NEW;</code> เป็น <code class="inline-code">RETURN NULL;</code> แล้วกด Run คำสั่ง INSERT จะรายงานว่า "สำเร็จ 0 แถว" และไม่พบนักศึกษา 6709 เพราะ BEFORE Trigger ที่คืนค่า NULL หมายถึง "ข้ามแถวนี้" (อย่าลืมแก้กลับเป็น RETURN NEW แล้วกด Run อีกครั้ง มิฉะนั้นจะเพิ่มหรือแก้ไขนักศึกษาไม่ได้เลย)</div>

                <!-- ===================== 5.4 ===================== -->
                <h4 class="topic-title" id="topic-5-4">เรื่องที่ 5.4: Trigger ตรวจกฎของงาน และปรับยอดสรุปอัตโนมัติ</h4>
                <p>
                    <code class="inline-code">CHECK</code> ตรวจได้เฉพาะค่าในแถวของตัวเอง (เช่น คะแนนต้องอยู่ระหว่าง 0-100) กฎที่ต้องดู <strong>ข้อมูลในตารางอื่น</strong> ต้องใช้ Trigger <strong>ตัวอย่างที่ 6</strong> กฎ "ห้ามแก้คะแนนของนักศึกษาที่สำเร็จการศึกษาแล้ว" ต้องอ่านสถานะจากตาราง students แล้วปฏิเสธด้วย <code class="inline-code">RAISE EXCEPTION</code> (นักศึกษา 6708 สำเร็จการศึกษาแล้ว):
                </p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR REPLACE FUNCTION tf_check_score_change()
RETURNS trigger
LANGUAGE plpgsql
AS $$
DECLARE
  v_status VARCHAR;
BEGIN
  SELECT status INTO v_status FROM students WHERE student_id = NEW.student_id;
  IF v_status = 'สำเร็จการศึกษา' THEN
    RAISE EXCEPTION 'แก้คะแนนไม่ได้: นักศึกษา % สำเร็จการศึกษาแล้ว', NEW.student_id;
  END IF;
  RETURN NEW;
END;
$$;

CREATE OR REPLACE TRIGGER trg_score_check
BEFORE UPDATE ON enrollments
FOR EACH ROW
EXECUTE FUNCTION tf_check_score_change();

UPDATE enrollments SET score = 100 WHERE student_id = '6708';</pre>
</div>
                <p><strong>ตัวอย่างที่ 7</strong> ตรวจสอบหลังถูกปฏิเสธ: คะแนนยังเป็นค่าเดิม และไม่มีประวัติของ 6708 เพราะคำสั่งถูกหยุดตั้งแต่ขั้น BEFORE จึงไปไม่ถึง AFTER Trigger ที่บันทึกประวัติ:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT student_id, subject_id, score FROM enrollments WHERE student_id = '6708';
SELECT COUNT(*) AS log_of_6708 FROM score_log WHERE student_id = '6708';</pre>
</div>
                <p>
                    <strong>การปรับยอดสรุปอัตโนมัติ:</strong> ตาราง <code class="inline-code">subject_seats</code> เก็บจำนวนผู้ลงทะเบียน (enrolled) ไว้เพื่อให้ตรวจที่นั่งว่างได้เร็วโดยไม่ต้องนับใหม่ทุกครั้ง แต่ถ้าโปรแกรมลืมปรับตัวเลขนี้ ข้อมูลจะไม่ตรงกับความจริง <strong>ตัวอย่างที่ 8</strong> สร้าง Trigger 2 ตัว: ตัวแรก (BEFORE INSERT) ปฏิเสธเมื่อวิชาเต็ม ตัวที่สอง (AFTER INSERT OR DELETE) ปรับตัวนับ โดยใช้ตัวแปร <code class="inline-code">TG_OP</code> ซึ่งบอกว่า Trigger ถูกเรียกจากเหตุการณ์ใด:
                </p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- ตัวที่ 1: ตรวจที่นั่งก่อนลงทะเบียน
CREATE OR REPLACE FUNCTION tf_seat_check()
RETURNS trigger
LANGUAGE plpgsql
AS $$
DECLARE
  v_max INT;
  v_now INT;
BEGIN
  SELECT max_seats, enrolled INTO v_max, v_now
  FROM subject_seats WHERE subject_id = NEW.subject_id
  FOR UPDATE;          -- ล็อกแถวนี้ไว้ กันสองคนลงทะเบียนที่นั่งสุดท้ายพร้อมกัน
  IF v_now &gt;= v_max THEN
    RAISE EXCEPTION 'รายวิชา % เต็มแล้ว (% จาก % ที่นั่ง)', NEW.subject_id, v_now, v_max;
  END IF;
  RETURN NEW;
END;
$$;

-- ตัวที่ 2: ปรับตัวนับหลังลงทะเบียนหรือถอนรายวิชา
CREATE OR REPLACE FUNCTION tf_seat_count()
RETURNS trigger
LANGUAGE plpgsql
AS $$
BEGIN
  IF TG_OP = 'INSERT' THEN
    UPDATE subject_seats SET enrolled = enrolled + 1 WHERE subject_id = NEW.subject_id;
  ELSIF TG_OP = 'DELETE' THEN
    UPDATE subject_seats SET enrolled = enrolled - 1 WHERE subject_id = OLD.subject_id;
  END IF;
  RETURN NULL;         -- AFTER Trigger: ค่าที่ส่งกลับไม่มีผล
END;
$$;

CREATE OR REPLACE TRIGGER trg_seat_check
BEFORE INSERT ON enrollments
FOR EACH ROW EXECUTE FUNCTION tf_seat_check();

CREATE OR REPLACE TRIGGER trg_seat_count
AFTER INSERT OR DELETE ON enrollments
FOR EACH ROW EXECUTE FUNCTION tf_seat_count();</pre>
</div>
                <p><strong>ตัวอย่างที่ 9</strong> ทดสอบ: วิชา DB301 รับได้ 6 คน มีแล้ว 5 คน นักศึกษา 6706 ลงทะเบียนได้ (ตัวนับเป็น 6) แต่ 6707 ถูกปฏิเสธ:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>DELETE FROM enrollments WHERE subject_id = 'DB301' AND student_id IN ('6706', '6707');  -- ล้างข้อมูลทดลองเดิม
SELECT * FROM subject_seats WHERE subject_id = 'DB301';

INSERT INTO enrollments (student_id, subject_id, semester) VALUES ('6706', 'DB301', '1/2569');
SELECT * FROM subject_seats WHERE subject_id = 'DB301';

INSERT INTO enrollments (student_id, subject_id, semester) VALUES ('6707', 'DB301', '1/2569');</pre>
</div>
                <p><strong>ตัวอย่างที่ 10</strong> ถอนรายวิชา: ตัวนับลดลงเอง และตรวจว่าตัวนับตรงกับจำนวนจริงทุกวิชา:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>DELETE FROM enrollments WHERE student_id = '6706' AND subject_id = 'DB301';

SELECT s.subject_id, s.max_seats, s.enrolled,
       (SELECT COUNT(*) FROM enrollments AS e WHERE e.subject_id = s.subject_id) AS real_count
FROM subject_seats AS s
ORDER BY s.subject_id;</pre>
</div>
                <div class="observe">🔍 <strong>สังเกต:</strong> ไม่มีคำสั่งใดในตัวอย่างที่ 9-10 แตะตาราง subject_seats โดยตรง แต่ค่า enrolled ตรงกับ real_count เสมอ และหน่วยที่ 4 ต้องเขียนการตรวจเงื่อนไขไว้ใน <code class="inline-code">sp_enroll</code> ซึ่งป้องกันได้เฉพาะผู้ที่เรียก Procedure ส่วน Trigger ป้องกันทุกคำสั่ง INSERT</div>

                <!-- ===================== 5.5 ===================== -->
                <h4 class="topic-title" id="topic-5-5">เรื่องที่ 5.5: ระดับแถวกับระดับคำสั่ง และการกำหนดเงื่อนไขให้ Trigger</h4>
                <p>
                    <code class="inline-code">FOR EACH ROW</code> ทำงาน 1 ครั้งต่อ 1 แถวที่ได้รับผล ส่วน <code class="inline-code">FOR EACH STATEMENT</code> ทำงาน <strong>1 ครั้งต่อ 1 คำสั่ง</strong> ไม่ว่าคำสั่งนั้นจะกระทบกี่แถว (แม้ 0 แถว) ดังรูปที่ 5.4
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit5-row-statement.svg" alt="แผนภาพคำสั่ง UPDATE ที่แก้ 3 แถว FOR EACH ROW ทำให้ Trigger ทำงาน 3 ครั้ง ส่วน FOR EACH STATEMENT ทำให้ Trigger ทำงาน 1 ครั้ง" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 5.4:</strong> Trigger ระดับแถว (ROW) และระดับคำสั่ง (STATEMENT)
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p><strong>ตัวอย่างที่ 11</strong> สร้าง Trigger ทั้งสองระดับไว้กับตาราง teachers แล้วให้พิมพ์ข้อความด้วย RAISE NOTICE คำสั่งแรกแก้ 3 แถว คำสั่งที่สองไม่มีแถวใดตรงเงื่อนไข (<code class="inline-code">TG_TABLE_NAME</code> คือชื่อตารางที่ทำให้ Trigger ทำงาน):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR REPLACE FUNCTION tf_notice_row()
RETURNS trigger LANGUAGE plpgsql AS $$
BEGIN
  RAISE NOTICE 'ROW: % แถวของ % (เงินเดือน % → %)', TG_OP, NEW.full_name, OLD.salary, NEW.salary;
  RETURN NEW;
END;
$$;

CREATE OR REPLACE FUNCTION tf_notice_statement()
RETURNS trigger LANGUAGE plpgsql AS $$
BEGIN
  RAISE NOTICE 'STATEMENT: มีคำสั่ง % กับตาราง % โดย %', TG_OP, TG_TABLE_NAME, current_user;
  RETURN NULL;
END;
$$;

CREATE OR REPLACE TRIGGER trg_teacher_row
AFTER UPDATE ON teachers
FOR EACH ROW EXECUTE FUNCTION tf_notice_row();

CREATE OR REPLACE TRIGGER trg_teacher_statement
AFTER UPDATE ON teachers
FOR EACH STATEMENT EXECUTE FUNCTION tf_notice_statement();

UPDATE teachers SET salary = salary + 500;                         -- แก้ 3 แถว
UPDATE teachers SET salary = salary + 500 WHERE teacher_id = 999;  -- แก้ 0 แถว</pre>
</div>
                <div class="observe">🔍 <strong>สังเกต:</strong> คำสั่งแรกได้ข้อความ ROW 3 บรรทัด และ STATEMENT 1 บรรทัด ส่วนคำสั่งที่สองซึ่งแก้ 0 แถว ยังได้ข้อความ STATEMENT 1 บรรทัด Trigger ระดับคำสั่งจึงเหมาะกับการบันทึกว่า "มีใครพยายามสั่งคำสั่งนี้"</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="36%">ส่วนเสริมของ CREATE TRIGGER</th><th>ความหมาย</th></tr>
                    <tr><td><code class="inline-code">INSERT OR UPDATE OR DELETE</code></td><td>Trigger ตัวเดียวรับหลายเหตุการณ์ แยกภายใน Function ด้วย <code class="inline-code">TG_OP</code></td></tr>
                    <tr><td><code class="inline-code">UPDATE OF score</code></td><td>ทำงานเฉพาะเมื่อคำสั่ง UPDATE ระบุคอลัมน์ score ในส่วน SET</td></tr>
                    <tr><td><code class="inline-code">WHEN (เงื่อนไข)</code></td><td>ทำงานเฉพาะแถวที่เงื่อนไขเป็นจริง (ตรวจก่อนเรียก Function จึงเร็วกว่าการเขียน IF ข้างใน)</td></tr>
                    <tr><td>ลำดับของ Trigger หลายตัว</td><td>ถ้าเหตุการณ์เดียวกันมี Trigger หลายตัว PostgreSQL เรียก <strong>ตามลำดับตัวอักษรของชื่อ</strong> (MySQL เรียกตามลำดับที่สร้าง หรือกำหนดด้วย FOLLOWS / PRECEDES)</td></tr>
                </table>
                <p><strong>ตัวอย่างที่ 12</strong> Trigger ในตัวอย่างที่ 2 บันทึกประวัติทุกครั้งที่ UPDATE แม้คะแนนไม่ได้เปลี่ยน (เช่น แก้เฉพาะภาคเรียน) ทำให้ได้ประวัติที่ไม่มีประโยชน์ จึงปรับปรุงด้วย <code class="inline-code">UPDATE OF</code> และ <code class="inline-code">WHEN</code> (<code class="inline-code">IS DISTINCT FROM</code> คือ "ไม่เท่ากัน" ที่ใช้กับค่า NULL ได้ถูกต้อง):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- 1) Trigger เดิม: แก้ภาคเรียน (คะแนนเท่าเดิม) ก็ถูกบันทึก
SELECT COUNT(*) AS log_before FROM score_log;
UPDATE enrollments SET semester = '1/2569' WHERE student_id = '6701';
SELECT COUNT(*) AS log_after_old_trigger FROM score_log;

-- 2) ปรับปรุง Trigger: เฉพาะเมื่อคะแนนเปลี่ยนจริง
CREATE OR REPLACE TRIGGER trg_score_audit
AFTER UPDATE OF score ON enrollments
FOR EACH ROW
WHEN (OLD.score IS DISTINCT FROM NEW.score)
EXECUTE FUNCTION tf_log_score();

UPDATE enrollments SET semester = '1/2569' WHERE student_id = '6701';   -- ไม่ได้แก้ score
UPDATE enrollments SET score = score WHERE student_id = '6701';          -- แก้ score แต่ค่าเท่าเดิม
SELECT COUNT(*) AS log_after_new_trigger FROM score_log;</pre>
</div>

                <!-- ===================== 5.6 ===================== -->
                <h4 class="topic-title" id="topic-5-6">เรื่องที่ 5.6: Trigger กับความถูกต้องของข้อมูล และ Trigger ที่ทำงานต่อกันเป็นทอด</h4>
                <p>
                    Trigger เป็น <strong>ส่วนหนึ่งของคำสั่งที่ทำให้มันทำงาน</strong> ทั้งคู่จึงสำเร็จหรือล้มเหลวไปด้วยกัน <strong>ตัวอย่างที่ 13</strong> บวกคะแนนวิชา DB301 คนละ 10 คะแนนในคำสั่งเดียว (ยกเว้น 6708 ที่จบแล้ว) แถวแรก ๆ ผ่าน และ AFTER Trigger บันทึกประวัติไปแล้ว แต่นักศึกษา 6702 ได้ 95 + 10 = 105 ผิดเงื่อนไข CHECK:
                </p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT COUNT(*) AS log_before FROM score_log;

UPDATE enrollments SET score = score + 10
WHERE subject_id = 'DB301' AND student_id &lt;&gt; '6708';</pre>
</div>
                <p><strong>ตัวอย่างที่ 14</strong> ตรวจสอบหลังเกิดข้อผิดพลาด: จำนวนประวัติเท่าเดิม และไม่มีคะแนนของใครเปลี่ยน:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT COUNT(*) AS log_after FROM score_log;
SELECT student_id, score FROM enrollments WHERE subject_id = 'DB301' ORDER BY student_id;</pre>
</div>
                <div class="observe">🔍 <strong>สังเกต:</strong> เมื่อแถวหนึ่งผิดพลาด ฐานข้อมูลยกเลิกทั้งคำสั่ง รวมถึงประวัติที่ Trigger บันทึกให้แถวอื่นไปแล้ว จึงไม่มีประวัติ "ผี" ของการแก้ไขที่ไม่ได้เกิดขึ้นจริง พฤติกรรมนี้เหมือนกันทั้ง PostgreSQL, MySQL (InnoDB) และ SQL Server ต่างจาก Procedure ในหน่วยที่ 4 ที่ MySQL ต้องเขียน Transaction เอง</div>
                <p><strong>ตัวอย่างที่ 15</strong> ใช้ Trigger ป้องกันข้อมูลสำคัญ: ประวัติการแก้ไขต้องไม่ถูกแก้หรือลบ Trigger Function นี้ไม่ต้องมี RETURN เพราะ RAISE EXCEPTION หยุดการทำงานทุกครั้ง:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR REPLACE FUNCTION tf_protect_log()
RETURNS trigger LANGUAGE plpgsql AS $$
BEGIN
  RAISE EXCEPTION 'ห้าม % ข้อมูลในตาราง % (ประวัติการแก้ไขต้องคงอยู่ตลอดไป)', TG_OP, TG_TABLE_NAME;
END;
$$;

CREATE OR REPLACE TRIGGER trg_log_protect
BEFORE UPDATE OR DELETE ON score_log
FOR EACH ROW EXECUTE FUNCTION tf_protect_log();

DELETE FROM score_log WHERE student_id = '6703';</pre>
</div>
                <p>
                    <strong>Trigger ที่ทำงานต่อกันเป็นทอด:</strong> ในตัวอย่างที่ 9 คำสั่ง INSERT ลง enrollments ทำให้ <code class="inline-code">trg_seat_count</code> สั่ง UPDATE ตาราง subject_seats ถ้าตาราง subject_seats มี Trigger ของตัวเอง Trigger นั้นจะทำงานต่อ ดังรูปที่ 5.5 ยิ่งทอดยาวยิ่งหาสาเหตุของปัญหายาก และถ้าวนกลับมาที่ตารางเดิมจะกลายเป็นการวนไม่รู้จบ
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit5-chain.svg" alt="แผนภาพ Trigger ที่ทำงานต่อกันเป็นทอดจากตาราง enrollments ไปยัง subject_seats และตารางอื่น อันตรายของ Trigger ที่วนกลับไปมาระหว่างตาราง A และ B และหลักการเขียน Trigger ให้ปลอดภัย" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 5.5:</strong> Trigger ที่ทำงานต่อกันเป็นทอด (Cascading) และหลักการเขียน Trigger ให้ปลอดภัย
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>

                <!-- ===================== 5.7 ===================== -->
                <h4 class="topic-title" id="topic-5-7">เรื่องที่ 5.7: Trigger กับสิทธิ์ของผู้ใช้ และ INSTEAD OF Trigger บน View</h4>
                <p>
                    ใน PostgreSQL Trigger Function ทำงานด้วย <strong>สิทธิ์ของผู้ที่สั่งคำสั่ง</strong> (เหมือน Function ทั่วไปที่เป็น SECURITY INVOKER) ผู้ใช้จึงต้องมีสิทธิ์ทำทุกอย่างที่ Trigger ทำด้วย <strong>ตัวอย่างที่ 16</strong> ให้สิทธิ์ครูดูและแก้คะแนน แล้วทดลองแก้ในฐานะ teacher:
                </p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>GRANT SELECT, UPDATE ON enrollments TO teacher;

SET ROLE teacher;                 -- จำลองการเข้าสู่ระบบเป็นครู
UPDATE enrollments SET score = 58 WHERE student_id = '6703' AND subject_id = 'WEB302';</pre>
</div>
                <div class="observe">🔍 <strong>สังเกต:</strong> teacher มีสิทธิ์ UPDATE ตาราง enrollments แล้ว แต่ได้ <code class="inline-code">permission denied for table students</code> บรรทัด "ตำแหน่ง" บอกว่าเกิดใน <code class="inline-code">tf_check_score_change()</code> เพราะ BEFORE Trigger อ่านสถานะจากตาราง students ซึ่ง teacher ไม่มีสิทธิ์ นี่คือตัวอย่างของ "Error จากตารางที่ผู้ใช้ไม่ได้แตะ"</div>
                <p><strong>ตัวอย่างที่ 17</strong> แก้ได้ 2 วิธี เลือกตามความเหมาะสมของแต่ละ Trigger: (1) กำหนดให้ Function เป็น <code class="inline-code">SECURITY DEFINER</code> (ทำงานด้วยสิทธิ์เจ้าของ เหมือนหน่วยที่ 4) ใช้กับ Trigger ตรวจกฎ และ (2) ให้สิทธิ์เท่าที่ Trigger ต้องใช้ คือ INSERT ลง score_log เท่านั้น ใช้กับ Trigger บันทึกประวัติ เพื่อให้ <code class="inline-code">current_user</code> ยังเป็นชื่อครู:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ALTER FUNCTION tf_check_score_change() SECURITY DEFINER SET search_path = public;   -- วิธีที่ 1
GRANT INSERT ON score_log TO teacher;                                               -- วิธีที่ 2

SET ROLE teacher;
UPDATE enrollments SET score = 58 WHERE student_id = '6703' AND subject_id = 'WEB302';   -- สำเร็จ
SELECT * FROM score_log;                                                                 -- ครูอ่านประวัติไม่ได้</pre>
</div>
                <p><strong>ตัวอย่างที่ 18</strong> ผู้ดูแลระบบตรวจประวัติ: รายการล่าสุดระบุว่าผู้แก้คือ teacher:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT log_id, student_id, subject_id, old_score, new_score, changed_by
FROM score_log ORDER BY log_id DESC LIMIT 3;</pre>
</div>
                <div class="observe">🔍 <strong>สังเกต:</strong> ครูเพิ่มประวัติได้ (ผ่าน Trigger) แต่อ่าน แก้ หรือลบประวัติไม่ได้ <strong>ข้อควรระวัง:</strong> ภายใน Function แบบ SECURITY DEFINER ค่า <code class="inline-code">current_user</code> จะกลายเป็นชื่อเจ้าของ Function ถ้าต้องการชื่อผู้ที่ล็อกอินจริงให้ใช้ <code class="inline-code">session_user</code> (ทดลองในปฏิบัติการขั้นตอนที่ 7) ส่วน MySQL นั้น Trigger ทำงานด้วยสิทธิ์ของผู้สร้าง (DEFINER) เสมอ จึงไม่พบปัญหานี้ แต่ต้องใช้ <code class="inline-code">USER()</code> แทน <code class="inline-code">CURRENT_USER()</code> เพื่อให้ได้ชื่อผู้ใช้จริง</div>
                <p>
                    <strong>INSTEAD OF Trigger บน View:</strong> ในหน่วยที่ 3 View ที่ JOIN หลายตารางแก้ไขข้อมูลผ่าน View ไม่ได้ <strong>ตัวอย่างที่ 19</strong> สร้าง View "ใบกรอกคะแนน" ที่แสดงชื่อนักศึกษาคู่กับคะแนน แล้วลองแก้คะแนนผ่าน View:
                </p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR REPLACE VIEW v_score_sheet AS
SELECT e.student_id, s.first_name || ' ' || s.last_name AS full_name, e.subject_id, e.score
FROM enrollments AS e
JOIN students AS s ON s.student_id = e.student_id;

UPDATE v_score_sheet SET score = 80 WHERE student_id = '6704' AND subject_id = 'ACC201';</pre>
</div>
                <p><strong>ตัวอย่างที่ 20</strong> ทำตามคำแนะนำในข้อความ Error: สร้าง <code class="inline-code">INSTEAD OF UPDATE</code> Trigger บอกฐานข้อมูลว่า เมื่อมีการ UPDATE ผ่าน View นี้ ให้ไปแก้คะแนนในตาราง enrollments <strong>แทน</strong>:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR REPLACE FUNCTION tf_score_sheet_update()
RETURNS trigger LANGUAGE plpgsql AS $$
BEGIN
  UPDATE enrollments SET score = NEW.score
  WHERE student_id = OLD.student_id AND subject_id = OLD.subject_id;
  RETURN NEW;
END;
$$;

CREATE OR REPLACE TRIGGER trg_score_sheet_update
INSTEAD OF UPDATE ON v_score_sheet
FOR EACH ROW EXECUTE FUNCTION tf_score_sheet_update();

UPDATE v_score_sheet SET score = 80 WHERE student_id = '6704' AND subject_id = 'ACC201';

SELECT * FROM v_score_sheet WHERE student_id = '6704';
SELECT log_id, student_id, subject_id, old_score, new_score FROM score_log ORDER BY log_id DESC LIMIT 1;</pre>
</div>
                <div class="observe">🔍 <strong>สังเกต:</strong> การแก้ผ่าน View สำเร็จ และเพราะ INSTEAD OF Trigger สั่ง UPDATE ตาราง enrollments จริง Trigger ของตาราง enrollments (ตรวจกฎและบันทึกประวัติ) จึงทำงานต่อด้วย เป็นตัวอย่างของ Trigger ที่ทำงานเป็นทอดในทางที่เป็นประโยชน์</div>

                <!-- ===================== 5.8 ===================== -->
                <h4 class="topic-title" id="topic-5-8">เรื่องที่ 5.8: การดูรายการ ปิดชั่วคราว และลบ Trigger</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="42%">คำสั่ง (PostgreSQL)</th><th>ความหมาย</th></tr>
                    <tr><td><code class="inline-code">information_schema.triggers</code></td><td>ดูรายการ Trigger ทั้งหมด (มาตรฐาน SQL ใช้ได้ทั้ง MySQL และ PostgreSQL)</td></tr>
                    <tr><td><code class="inline-code">pg_get_triggerdef(oid)</code></td><td>ดูคำสั่งที่ใช้สร้าง Trigger (MySQL ใช้ <code class="inline-code">SHOW CREATE TRIGGER ชื่อ</code>)</td></tr>
                    <tr><td><code class="inline-code">CREATE OR REPLACE TRIGGER / FUNCTION</code></td><td>แก้ไข Trigger หรือเนื้อหาของ Trigger Function</td></tr>
                    <tr><td><code class="inline-code">ALTER TABLE ตาราง DISABLE TRIGGER ชื่อ</code></td><td>ปิด Trigger ชั่วคราว (เปิดคืนด้วย <code class="inline-code">ENABLE TRIGGER</code>) ใช้เมื่อนำเข้าข้อมูลจำนวนมาก</td></tr>
                    <tr><td><code class="inline-code">DROP TRIGGER [IF EXISTS] ชื่อ ON ตาราง</code></td><td>ลบ Trigger (ต้องระบุตาราง เพราะชื่อ Trigger ซ้ำกันได้ในต่างตาราง) Trigger Function ยังอยู่ ต้องลบแยก</td></tr>
                </table>
                <p><strong>ตัวอย่างที่ 21</strong> ดูรายการ Trigger ทั้งหมดในฐานข้อมูล (Trigger ที่รับหลายเหตุการณ์จะแสดงเหตุการณ์ละ 1 แถว):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT trigger_name, action_timing AS timing, event_manipulation AS event,
       event_object_table AS on_table, action_orientation AS level
FROM information_schema.triggers
WHERE trigger_schema = 'public'
ORDER BY event_object_table, action_timing DESC, trigger_name;</pre>
</div>
                <p><strong>ตัวอย่างที่ 22</strong> ดูคำสั่งที่ใช้สร้าง Trigger ของตาราง enrollments: เมื่อพบพฤติกรรมแปลก ๆ ของตารางใด ให้ตรวจด้วยคำสั่งนี้เป็นอันดับแรก:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT tgname AS trigger_name, pg_get_triggerdef(oid) AS definition
FROM pg_trigger
WHERE tgrelid = 'enrollments'::regclass AND NOT tgisinternal
ORDER BY tgname;</pre>
</div>
                <p><strong>ตัวอย่างที่ 23</strong> ปิด Trigger ชั่วคราว: ระหว่างที่ปิด การแก้คะแนน <strong>ไม่ถูกบันทึกประวัติ</strong> จึงต้องใช้อย่างระมัดระวังและเปิดคืนทันที:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ALTER TABLE enrollments DISABLE TRIGGER trg_score_audit;
UPDATE enrollments SET score = 60 WHERE student_id = '6706' AND subject_id = 'ELE210';   -- ไม่มีประวัติ

ALTER TABLE enrollments ENABLE TRIGGER trg_score_audit;
UPDATE enrollments SET score = 61 WHERE student_id = '6706' AND subject_id = 'ELE210';   -- มีประวัติ

SELECT log_id, student_id, old_score, new_score FROM score_log WHERE student_id = '6706' ORDER BY log_id;</pre>
</div>
                <div class="observe">🔍 <strong>สังเกต:</strong> มีประวัติ "60 → 61" แต่ไม่มีประวัติของการแก้เป็น 60 ประวัติจึงไม่ต่อเนื่อง (ค่าใหม่ของแถวก่อนหน้าไม่ใช่ 60) ผู้ตรวจสอบจะรู้ได้ว่ามีช่วงที่ Trigger ถูกปิด ขณะปิดกรอบ "ฐานข้อมูลของคุณ" จะแสดงคำว่า (ปิดอยู่) ต่อท้ายชื่อ Trigger</div>
                <p><strong>ตัวอย่างที่ 24</strong> ลบ Trigger Function ที่ยังมี Trigger ใช้งานอยู่ จะถูกป้องกันไว้:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>DROP FUNCTION tf_notice_row();</pre>
</div>
                <p><strong>ตัวอย่างที่ 25</strong> ลำดับที่ถูกต้อง: ลบ Trigger ก่อน แล้วจึงลบ Function (<code class="inline-code">IF EXISTS</code> ทำให้ไม่เกิด Error เมื่อไม่มีชื่อนั้น):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>DROP TRIGGER IF EXISTS trg_teacher_row ON teachers;
DROP TRIGGER IF EXISTS trg_teacher_statement ON teachers;
DROP FUNCTION IF EXISTS tf_notice_row();
DROP FUNCTION IF EXISTS tf_notice_statement();

DROP TRIGGER IF EXISTS trg_not_exists ON teachers;</pre>
</div>
                <p class="w3-ref">📚 อ่านเพิ่มเติม: <a href="https://www.postgresql.org/docs/18/sql-createtrigger.html" target="_blank" rel="noopener">PostgreSQL 18 — CREATE TRIGGER</a> · <a href="https://www.postgresql.org/docs/18/plpgsql-trigger.html" target="_blank" rel="noopener">PL/pgSQL Trigger Functions</a> · <a href="https://dev.mysql.com/doc/refman/8.4/en/create-trigger.html" target="_blank" rel="noopener">MySQL 8.4 — CREATE TRIGGER</a></p>

                <!-- ===================== 5.9 ===================== -->
                <h4 class="topic-title" id="topic-5-9">เรื่องที่ 5.9: Event Scheduler: งานที่ทำเองตามเวลา</h4>
                <p>
                    Trigger ทำงานเมื่อ <strong>ข้อมูลเปลี่ยน</strong> แต่งานบางอย่างต้องทำเมื่อ <strong>ถึงเวลา</strong> เช่น ลบประวัติที่เก่ากว่า 90 วันทุกคืน สรุปสถิติทุกชั่วโมง หรือเปิดระบบลงทะเบียนในวันที่กำหนด <strong>Event</strong> คือชุดคำสั่ง SQL ที่เก็บไว้ในฐานข้อมูลพร้อมตารางเวลา โดยมี <strong>Event Scheduler</strong> (เธรดเบื้องหลังของ MySQL / MariaDB) คอยดูนาฬิกาและสั่งให้ทำงานเมื่อถึงเวลา ทำหน้าที่เหมือน Cron ของ Linux หรือ Task Scheduler ของ Windows แต่อยู่ภายในฐานข้อมูล ดังรูปที่ 5.6
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit5-event.svg" alt="แผนภาพ Event Scheduler ที่ดูนาฬิกาและเรียก Event 3 ตัว ได้แก่ Event ทำซ้ำทุกชั่วโมง Event ทำซ้ำทุกคืนเวลา 02:00 น. และ Event ที่ทำครั้งเดียว พร้อมเส้นเวลา 1 วัน และตารางเปรียบเทียบ Trigger กับ Event" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 5.6:</strong> Event Scheduler และความแตกต่างระหว่าง Trigger กับ Event
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <div class="syntax-box">-- ไวยากรณ์ของ MySQL / MariaDB
CREATE EVENT [IF NOT EXISTS] ชื่ออีเวนต์
ON SCHEDULE
    AT เวลา                                   -- ทำครั้งเดียว
  | EVERY ช่วงเวลา [STARTS เวลาเริ่ม] [ENDS เวลาสิ้นสุด]   -- ทำซ้ำ
[ON COMPLETION [NOT] PRESERVE]               -- ทำเสร็จแล้วเก็บ Event ไว้หรือลบทิ้ง (ค่าเริ่มต้น: ลบ)
[ENABLE | DISABLE]
[COMMENT 'คำอธิบาย']
DO
  คำสั่ง SQL 1 คำสั่ง หรือ BEGIN ... END;</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="52%">ตัวอย่างการตั้งเวลา (MySQL)</th><th>ความหมาย</th></tr>
                    <tr><td><code class="inline-code">AT '2026-11-02 08:30:00'</code></td><td>ครั้งเดียว ตามวันเวลาที่ระบุ</td></tr>
                    <tr><td><code class="inline-code">AT CURRENT_TIMESTAMP + INTERVAL 1 HOUR</code></td><td>ครั้งเดียว อีก 1 ชั่วโมงข้างหน้า</td></tr>
                    <tr><td><code class="inline-code">EVERY 1 HOUR</code></td><td>ทุกชั่วโมง เริ่มทันที</td></tr>
                    <tr><td><code class="inline-code">EVERY 1 DAY STARTS '2026-11-02 02:00:00'</code></td><td>ทุกวันเวลา 02:00 น. เริ่มวันที่ระบุ</td></tr>
                    <tr><td><code class="inline-code">EVERY 1 WEEK STARTS ... ENDS '2027-03-31 00:00:00'</code></td><td>ทุกสัปดาห์ จนถึงวันสิ้นสุด</td></tr>
                    <tr><td><code class="inline-code">EVERY 1 MONTH STARTS '2026-12-01 00:05:00'</code></td><td>ทุกวันที่ 1 ของเดือน</td></tr>
                </table>
                <p><strong>ตัวอย่างการสร้าง Event ใน MySQL</strong> (ทดลองจริงในปฏิบัติการขั้นตอนที่ 5 ซึ่งจะเห็น Event ทำงานเองตามเวลา):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">MySQL / MariaDB</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- ตรวจว่า Event Scheduler เปิดอยู่ (MySQL 8.0 ขึ้นไปเปิดเป็นค่าเริ่มต้น ส่วน MariaDB ปิดเป็นค่าเริ่มต้น)
SHOW VARIABLES LIKE 'event_scheduler';
SET GLOBAL event_scheduler = ON;

-- ลบประวัติการเข้าสู่ระบบที่เก่ากว่า 90 วัน ทุกวันเวลา 02:00 น. เริ่มคืนพรุ่งนี้
CREATE EVENT ev_purge_login_log
ON SCHEDULE EVERY 1 DAY
STARTS CURRENT_DATE + INTERVAL 1 DAY + INTERVAL 2 HOUR
COMMENT 'ลบ login_log ที่เก่ากว่า 90 วัน'
DO
  CALL sp_purge_login_log(90);

SHOW EVENTS;                              -- ดูรายการ Event
ALTER EVENT ev_purge_login_log DISABLE;   -- หยุดชั่วคราว (ENABLE เพื่อเปิดคืน)
DROP EVENT ev_purge_login_log;            -- ลบ</pre>
</div>
                <p>
                    <strong>หลักการเขียนที่ดี:</strong> เขียนงานเป็น <strong>Stored Procedure</strong> แล้วให้ Event เรียกด้วย CALL เพราะทดสอบ Procedure ได้ทันทีโดยไม่ต้องรอเวลา และใช้ซ้ำได้ <strong>ตัวอย่างที่ 26</strong> Procedure ลบประวัติเก่า (รันได้ในหน้าเว็บ) ทดลองเรียกด้วยมือ ซึ่งเป็นสิ่งที่ Event Scheduler จะทำแทนเราทุกคืน (<code class="inline-code">GET DIAGNOSTICS ... ROW_COUNT</code> คือจำนวนแถวที่คำสั่งล่าสุดกระทบ):
                </p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT COUNT(*) AS total,
       COUNT(*) FILTER (WHERE login_at &lt; now() - INTERVAL '90 days') AS older_than_90_days
FROM login_log;

CREATE OR REPLACE PROCEDURE sp_purge_login_log(p_keep_days INT)
LANGUAGE plpgsql
AS $$
DECLARE
  v_deleted INT;
BEGIN
  DELETE FROM login_log WHERE login_at &lt; now() - make_interval(days =&gt; p_keep_days);
  GET DIAGNOSTICS v_deleted = ROW_COUNT;
  RAISE NOTICE 'ลบประวัติที่เก่ากว่า % วัน จำนวน % แถว', p_keep_days, v_deleted;
END;
$$;

CALL sp_purge_login_log(90);
SELECT COUNT(*) AS total FROM login_log;</pre>
</div>
                <p><strong>ตัวอย่างที่ 27</strong> งานสรุปสถิติตามรอบเวลา: Procedure บันทึกภาพรวม ณ ขณะนั้นลงตาราง <code class="inline-code">daily_stats</code> กด Run หลายครั้งเพื่อจำลองว่า Event เรียกทุกชั่วโมง จะได้ 1 แถวต่อ 1 รอบ:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE TABLE IF NOT EXISTS daily_stats (
  stat_time   TIMESTAMP NOT NULL DEFAULT now(),
  students    INT NOT NULL,
  enrollments INT NOT NULL,
  avg_score   NUMERIC(5,2)
);

CREATE OR REPLACE PROCEDURE sp_snapshot_stats()
LANGUAGE sql
AS $$
  INSERT INTO daily_stats (students, enrollments, avg_score)
  SELECT (SELECT COUNT(*) FROM students WHERE status = 'กำลังศึกษา'),
         COUNT(*), ROUND(AVG(score), 2)
  FROM enrollments;
$$;

CALL sp_snapshot_stats();
SELECT stat_time, students, enrollments, avg_score FROM daily_stats ORDER BY stat_time;</pre>
</div>

                <div class="sim-box" id="ev-sim">
                    <strong>🎬 ตัวจำลอง: Event Scheduler ทำงานตลอด 2 วัน</strong>
                    <div class="sim-note">เวลาในตัวจำลองเดินเร็ว (1 ชั่วโมง = 0.35 วินาที) สังเกตว่า Event แต่ละตัวทำงานเมื่อใด แล้วลองปิด Event Scheduler ระหว่างทาง</div>
                    <div class="sim-controls">
                        <button type="button" class="ok" data-ev="start">▶ เริ่มเดินเวลา</button>
                        <button type="button" data-ev="toggle">event_scheduler = ON</button>
                        <button type="button" data-ev="reset">↺ เริ่มใหม่</button>
                        <span class="ev-clock" data-ev="clock">วันที่ 1 00:00</span>
                    </div>
                    <table class="ev-table">
                        <tr><th>Event</th><th>ตารางเวลา (ON SCHEDULE)</th><th>ทำงานไปแล้ว</th><th>สถานะ</th></tr>
                        <tr data-row="snap"><td>ev_snapshot_stats</td><td>EVERY 1 HOUR</td><td data-count="snap">0 ครั้ง</td><td data-status="snap">ENABLED</td></tr>
                        <tr data-row="purge"><td>ev_purge_login_log</td><td>EVERY 1 DAY STARTS 02:00</td><td data-count="purge">0 ครั้ง</td><td data-status="purge">ENABLED</td></tr>
                        <tr data-row="once"><td>ev_open_enroll</td><td>AT วันที่ 1 08:00 (ครั้งเดียว)</td><td data-count="once">0 ครั้ง</td><td data-status="once">ENABLED</td></tr>
                    </table>
                    <div class="ev-log" data-ev="log">(บันทึกการทำงานจะแสดงที่นี่)</div>
                </div>

                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="30%">ข้อควรรู้เกี่ยวกับ Event</th><th>คำอธิบาย</th></tr>
                    <tr><td><strong>Scheduler ต้องเปิดอยู่</strong></td><td>ถ้า <code class="inline-code">event_scheduler = OFF</code> Event ทุกตัวจะไม่ทำงาน และ <strong>รอบที่พลาดไปจะไม่ถูกทำย้อนหลัง</strong> (รวมถึงช่วงที่เซิร์ฟเวอร์ปิดอยู่)</td></tr>
                    <tr><td><strong>ผิดพลาดแบบเงียบ</strong></td><td>ไม่มีผู้ใช้รอรับ Error ข้อความผิดพลาดจะอยู่ใน Error Log ของเซิร์ฟเวอร์เท่านั้น จึงควรให้ Event บันทึกผลการทำงานลงตาราง Log ของตัวเอง</td></tr>
                    <tr><td><strong>Event แบบครั้งเดียวหายเอง</strong></td><td>เมื่อทำงานเสร็จจะถูกลบทิ้ง ถ้าต้องการเก็บไว้ให้ระบุ <code class="inline-code">ON COMPLETION PRESERVE</code></td></tr>
                    <tr><td><strong>เขตเวลา (Time Zone)</strong></td><td>เวลา 02:00 น. หมายถึงเวลาของเซิร์ฟเวอร์ฐานข้อมูล ซึ่งมักเป็น UTC ใน Docker และ Cloud ต้องตรวจด้วย <code class="inline-code">SELECT NOW();</code> ก่อนตั้งเวลา</td></tr>
                    <tr><td><strong>งานซ้อนกัน</strong></td><td>ถ้างานใช้เวลานานกว่ารอบ (เช่น งาน 90 วินาทีที่ตั้งให้ทำทุก 1 นาที) รอบใหม่จะเริ่มทั้งที่รอบเก่ายังไม่เสร็จ ต้องตั้งรอบให้เหมาะสม</td></tr>
                    <tr><td><strong>เลือกเวลาที่ผู้ใช้น้อย</strong></td><td>งานลบหรือสรุปข้อมูลจำนวนมากควรทำช่วงกลางคืน เพื่อไม่ให้แย่งทรัพยากรกับผู้ใช้</td></tr>
                </table>
                <p>
                    <strong>PostgreSQL ไม่มีคำสั่ง CREATE EVENT</strong> ทางเลือกที่นิยมคือส่วนขยาย <strong>pg_cron</strong> ซึ่งตั้งเวลาด้วยรูปแบบ cron 5 ช่อง <code class="inline-code">นาที ชั่วโมง วัน เดือน วันในสัปดาห์</code> (ทดลองจริงในปฏิบัติการขั้นตอนที่ 8) ส่วน SQL Server ใช้ <strong>SQL Server Agent Job</strong> และ Oracle ใช้ <strong>DBMS_SCHEDULER</strong>
                </p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PostgreSQL + pg_cron</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE EXTENSION pg_cron;

-- ทุกวันเวลา 02:00 น.
SELECT cron.schedule('purge-login-log', '0 2 * * *', 'CALL sp_purge_login_log(90)');

-- ทุกชั่วโมง (นาทีที่ 0) และทุกวันจันทร์เวลา 08:30 น.
SELECT cron.schedule('snapshot-stats', '0 * * * *', 'CALL sp_snapshot_stats()');
SELECT cron.schedule('weekly-report', '30 8 * * 1', 'CALL sp_weekly_report()');

SELECT jobid, jobname, schedule, command FROM cron.job;   -- ดูรายการงาน
SELECT cron.unschedule('purge-login-log');                -- ยกเลิก</pre>
</div>
                <p class="w3-ref">📚 อ่านเพิ่มเติม: <a href="https://dev.mysql.com/doc/refman/8.4/en/event-scheduler.html" target="_blank" rel="noopener">MySQL 8.4 — Using the Event Scheduler</a> · <a href="https://dev.mysql.com/doc/refman/8.4/en/create-event.html" target="_blank" rel="noopener">CREATE EVENT</a> · <a href="https://mariadb.com/kb/en/events/" target="_blank" rel="noopener">MariaDB Events</a> · <a href="https://github.com/citusdata/pg_cron" target="_blank" rel="noopener">pg_cron</a></p>

                <!-- ===================== 5.10 ===================== -->
                <h4 class="topic-title" id="topic-5-10">เรื่องที่ 5.10: เปรียบเทียบ Trigger และงานตามเวลาในระบบฐานข้อมูลต่าง ๆ</h4>
                <p>ตารางนี้สรุปจากการทดลองจริงในปฏิบัติการ (MySQL 8.4, PostgreSQL 18, SQL Server 2025) และเอกสารทางการ (MariaDB, Oracle):</p>
                <div class="table-scroll">
                <table class="grading-table wide" style="margin: 15px 0;">
                    <tr><th width="17%">หัวข้อ</th><th>MySQL / MariaDB</th><th>PostgreSQL</th><th>SQL Server</th><th>Oracle</th></tr>
                    <tr><td>โครงสร้าง</td><td>เนื้อหาอยู่ใน CREATE TRIGGER</td><td>Trigger Function + CREATE TRIGGER</td><td>เนื้อหาอยู่ใน CREATE TRIGGER</td><td>เนื้อหาอยู่ใน CREATE TRIGGER</td></tr>
                    <tr><td>จังหวะ</td><td>BEFORE, AFTER</td><td>BEFORE, AFTER, INSTEAD OF</td><td>AFTER, INSTEAD OF (ไม่มี BEFORE)</td><td>BEFORE, AFTER, INSTEAD OF</td></tr>
                    <tr><td>ระดับ</td><td>แถว (ROW) เท่านั้น</td><td>แถว และ คำสั่ง</td><td>คำสั่ง เท่านั้น</td><td>แถว และ คำสั่ง</td></tr>
                    <tr><td>ค่าเดิม / ค่าใหม่</td><td><code class="inline-code">OLD.col</code> / <code class="inline-code">NEW.col</code></td><td><code class="inline-code">OLD.col</code> / <code class="inline-code">NEW.col</code></td><td>ตาราง <code class="inline-code">deleted</code> / <code class="inline-code">inserted</code> (ทุกแถวของคำสั่ง)</td><td><code class="inline-code">:OLD.col</code> / <code class="inline-code">:NEW.col</code></td></tr>
                    <tr><td>หลายเหตุการณ์ใน Trigger เดียว</td><td>✖ ต้องสร้างแยก</td><td>✔ <code class="inline-code">INSERT OR UPDATE</code></td><td>✔ <code class="inline-code">AFTER INSERT, UPDATE</code></td><td>✔ <code class="inline-code">INSERT OR UPDATE</code></td></tr>
                    <tr><td>ปฏิเสธคำสั่ง</td><td><code class="inline-code">SIGNAL SQLSTATE '45000'</code></td><td><code class="inline-code">RAISE EXCEPTION</code></td><td><code class="inline-code">ROLLBACK</code> + <code class="inline-code">THROW</code></td><td><code class="inline-code">RAISE_APPLICATION_ERROR</code></td></tr>
                    <tr><td>เงื่อนไขของ Trigger</td><td>เขียน IF ภายใน</td><td><code class="inline-code">WHEN (...)</code>, <code class="inline-code">UPDATE OF col</code></td><td>เขียน IF ภายใน, <code class="inline-code">UPDATE(col)</code></td><td><code class="inline-code">WHEN (...)</code>, <code class="inline-code">UPDATE OF col</code></td></tr>
                    <tr><td>Trigger บน View</td><td>✖</td><td>✔ INSTEAD OF</td><td>✔ INSTEAD OF</td><td>✔ INSTEAD OF</td></tr>
                    <tr><td>แก้ตารางของตัวเองใน Trigger</td><td>✖ ERROR 1442</td><td>✔ (ระวังวนไม่รู้จบ)</td><td>✔ (ค่าเริ่มต้นไม่เรียกซ้ำตัวเอง)</td><td>✖ ORA-04091 Mutating Table</td></tr>
                    <tr><td>ปิดชั่วคราว</td><td>✖ ต้อง DROP แล้วสร้างใหม่</td><td><code class="inline-code">ALTER TABLE ... DISABLE TRIGGER</code></td><td><code class="inline-code">DISABLE TRIGGER ... ON ...</code></td><td><code class="inline-code">ALTER TRIGGER ... DISABLE</code></td></tr>
                    <tr><td>สิทธิ์ที่ Trigger ใช้ทำงาน</td><td>ผู้สร้าง (DEFINER)</td><td>ผู้สั่งคำสั่ง (เว้นแต่ SECURITY DEFINER)</td><td>ผู้สั่งคำสั่ง (เว้นแต่ EXECUTE AS)</td><td>เจ้าของ Trigger</td></tr>
                    <tr><td>Trigger ของคำสั่ง DDL / การล็อกอิน</td><td>✖</td><td>Event Trigger (DDL)</td><td>DDL Trigger, LOGON Trigger</td><td>System Trigger</td></tr>
                    <tr><td>งานตามเวลา</td><td><code class="inline-code">CREATE EVENT</code> (MariaDB ต้องเปิด event_scheduler เอง)</td><td>ส่วนขยาย pg_cron หรือ cron ของระบบปฏิบัติการ</td><td>SQL Server Agent Job</td><td>DBMS_SCHEDULER</td></tr>
                </table>
                </div>
                <p>Trigger บันทึกประวัติตัวเดียวกันใน 3 ระบบ (ทุกชุดผ่านการรันจริงในปฏิบัติการท้ายหน่วย):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">MySQL / MariaDB</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>DELIMITER $$
CREATE TRIGGER trg_score_audit
AFTER UPDATE ON enrollments
FOR EACH ROW
BEGIN
  IF NOT (OLD.score &lt;=&gt; NEW.score) THEN
    INSERT INTO score_log (student_id, subject_id, old_score, new_score, changed_by)
    VALUES (OLD.student_id, OLD.subject_id, OLD.score, NEW.score, USER());
  END IF;
END $$
DELIMITER ;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PostgreSQL (PL/pgSQL)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR REPLACE FUNCTION tf_log_score()
RETURNS trigger LANGUAGE plpgsql AS $$
BEGIN
  INSERT INTO score_log (student_id, subject_id, old_score, new_score, changed_by)
  VALUES (OLD.student_id, OLD.subject_id, OLD.score, NEW.score, current_user);
  RETURN NEW;
END;
$$;

CREATE OR REPLACE TRIGGER trg_score_audit
AFTER UPDATE OF score ON enrollments
FOR EACH ROW
WHEN (OLD.score IS DISTINCT FROM NEW.score)
EXECUTE FUNCTION tf_log_score();</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">SQL Server (T-SQL)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR ALTER TRIGGER trg_score_audit
ON enrollments
AFTER UPDATE
AS
BEGIN
  SET NOCOUNT ON;
  -- ทำงานคำสั่งละ 1 ครั้ง: deleted = ค่าเดิมทุกแถว, inserted = ค่าใหม่ทุกแถว
  INSERT INTO score_log (student_id, subject_id, old_score, new_score, changed_by)
  SELECT d.student_id, d.subject_id, d.score, i.score, SUSER_SNAME()
  FROM deleted AS d
  JOIN inserted AS i ON i.student_id = d.student_id AND i.subject_id = d.subject_id
  WHERE ISNULL(d.score, -1) &lt;&gt; ISNULL(i.score, -1);
END;</pre>
</div>
                <p><strong>ฐานข้อมูลแบบ NoSQL และระบบอื่น:</strong></p>
                <div class="table-scroll">
                <table class="grading-table wide" style="margin: 15px 0;">
                    <tr><th width="15%">ระบบ</th><th width="42%">สิ่งที่ใช้แทน Trigger</th><th>สิ่งที่ใช้แทน Event (งานตามเวลา)</th></tr>
                    <tr><td>SQLite</td><td><strong>มี Trigger</strong> (BEFORE / AFTER / INSTEAD OF ระดับแถว) ปฏิเสธด้วย <code class="inline-code">SELECT RAISE(ABORT, '...')</code></td><td>ไม่มี ต้องให้โปรแกรมหรือ cron ของระบบปฏิบัติการสั่ง</td></tr>
                    <tr><td>MongoDB</td><td><strong>Change Streams</strong> (โปรแกรมเฝ้าฟังการเปลี่ยนแปลงของ Collection) และ <strong>Atlas Database Triggers</strong> บน Cloud</td><td><strong>TTL Index</strong> ลบเอกสารที่หมดอายุเอง และ Atlas Scheduled Triggers</td></tr>
                    <tr><td>Redis</td><td><strong>Keyspace Notifications</strong> ส่งข้อความแจ้งเมื่อคีย์ถูกแก้ไขหรือหมดอายุ</td><td><code class="inline-code">EXPIRE key วินาที</code> ให้คีย์หมดอายุและถูกลบเอง</td></tr>
                    <tr><td>Firebase Firestore</td><td><strong>Cloud Functions</strong> เช่น <code class="inline-code">onDocumentWritten('scores/{id}', ...)</code> ทำงานเมื่อเอกสารเปลี่ยน</td><td>Scheduled Functions เช่น <code class="inline-code">onSchedule('every day 02:00', ...)</code></td></tr>
                    <tr><td>ClickHouse</td><td><strong>Materialized View</strong> ทำหน้าที่เป็น Trigger ของการ INSERT (แปลงและส่งข้อมูลต่อไปยังอีกตาราง)</td><td><code class="inline-code">TTL</code> ของตาราง ลบหรือย้ายข้อมูลเก่าเอง และ Refreshable Materialized View</td></tr>
                </table>
                </div>
                <div class="observe">💡 <strong>เลือกใช้อะไรเมื่อใด:</strong> กฎที่ <strong>ต้องเป็นจริงเสมอ</strong> ไม่ว่าข้อมูลมาจากทางใด (ประวัติการแก้ไข ความถูกต้องข้ามตาราง) ใช้ <strong>Trigger</strong> · กระบวนการทำงานที่ผู้ใช้สั่งและต้องการผลลัพธ์กลับ ใช้ <strong>Stored Procedure</strong> (หน่วยที่ 4) · งานดูแลระบบที่ทำตามเวลา ใช้ <strong>Event</strong> · งานที่ต้องติดต่อภายนอกฐานข้อมูล (ส่งอีเมล เรียก API) ให้ <strong>โปรแกรม</strong> ทำ ไม่ควรทำใน Trigger</div>
                <p class="w3-ref">📚 แหล่งอ้างอิง: <a href="https://dev.mysql.com/doc/refman/8.4/en/trigger-syntax.html" target="_blank" rel="noopener">MySQL 8.4 Trigger Syntax</a> · <a href="https://mariadb.com/kb/en/triggers/" target="_blank" rel="noopener">MariaDB Triggers</a> · <a href="https://www.postgresql.org/docs/18/triggers.html" target="_blank" rel="noopener">PostgreSQL Triggers</a> · <a href="https://learn.microsoft.com/sql/t-sql/statements/create-trigger-transact-sql" target="_blank" rel="noopener">SQL Server CREATE TRIGGER</a> · <a href="https://docs.oracle.com/en/database/oracle/oracle-database/23/lnpls/plsql-triggers.html" target="_blank" rel="noopener">Oracle PL/SQL Triggers</a> · <a href="https://www.sqlite.org/lang_createtrigger.html" target="_blank" rel="noopener">SQLite CREATE TRIGGER</a> · <a href="https://www.mongodb.com/docs/manual/changeStreams/" target="_blank" rel="noopener">MongoDB Change Streams</a> · <a href="https://firebase.google.com/docs/functions/firestore-events" target="_blank" rel="noopener">Cloud Firestore Triggers</a></p>
            </section>

            <section class="lesson-section" id="playground">
                <h3>✍️ SQL Playground: ทดลองเขียนเอง</h3>
                <p>ลบโค้ดในกล่องแล้วเขียน Trigger ของตนเอง เช่น ห้ามลดเงินเดือนครู หรือบันทึกประวัติการเปลี่ยนสถานะนักศึกษา ถ้าฐานข้อมูลยุ่งเหยิงให้กด "↺ คืนค่าฐานข้อมูลตัวอย่าง" ด้านบน (Trigger ที่สร้างไว้จะถูกลบทั้งหมด)</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL Playground</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- เขียนคำสั่ง SQL ของคุณที่นี่ แล้วกด ▶ Run SQL
CREATE OR REPLACE FUNCTION tf_salary_guard()
RETURNS trigger LANGUAGE plpgsql AS $$
BEGIN
  IF NEW.salary &lt; OLD.salary THEN
    RAISE EXCEPTION 'ห้ามลดเงินเดือนของ % (% → %)', OLD.full_name, OLD.salary, NEW.salary;
  END IF;
  RETURN NEW;
END;
$$;

CREATE OR REPLACE TRIGGER trg_salary_guard
BEFORE UPDATE OF salary ON teachers
FOR EACH ROW EXECUTE FUNCTION tf_salary_guard();

UPDATE teachers SET salary = salary + 1000 WHERE teacher_id = 101;   -- ขึ้นเงินเดือน: ได้
UPDATE teachers SET salary = 10000 WHERE teacher_id = 102;           -- ลดเงินเดือน: ไม่ได้</pre>
</div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ตัวอย่างการปฏิบัติการทีละขั้นตอน (Step-by-Step Walkthrough)</h3>
                <p>
                    ปฏิบัติการนี้สร้าง Trigger ชุดเดียวกับในหน้าเว็บใน <strong>MySQL</strong> (ซึ่งไวยากรณ์ต่างออกไป) สร้าง <strong>Event ที่ทำงานเองตามเวลาจริง</strong> ให้เห็นกับตา ทดสอบด้วยผู้ใช้ที่ล็อกอินจริงและโปรแกรม PHP แล้วเปรียบเทียบกับ PostgreSQL (พร้อม pg_cron) และ SQL Server ผลลัพธ์ทั้งหมดมาจากการรันจริง
                </p>
                <div class="download-box">
                    📦 <strong>ดาวน์โหลดไฟล์ห้องปฏิบัติการ:</strong> <a href="downloads/unit5-trigger-lab.zip" download>unit5-trigger-lab.zip</a> (docker-compose.yml, สคริปต์ 12 ไฟล์ในโฟลเดอร์ labs และโปรแกรม PHP ในโฟลเดอร์ app) ใช้ Image ของ MySQL และ SQL Server ชุดเดียวกับหน่วยที่ 2-4
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>เตรียม Trigger Lab ด้วย Docker Compose</strong>
                        <p>สร้างโฟลเดอร์ <code class="inline-code">trigger-lab</code> ที่มีไฟล์ <code class="inline-code">docker-compose.yml</code> โฟลเดอร์ <code class="inline-code">labs</code> และโฟลเดอร์ <code class="inline-code">app</code> (หรือแตกไฟล์ ZIP):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">docker-compose.yml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># Trigger Lab: Trigger และ Event (งานตามเวลา) ใน MySQL, PostgreSQL และ SQL Server (เสริม)
# รหัสผ่านในไฟล์นี้ใช้สำหรับห้องปฏิบัติการในเครื่องตนเองเท่านั้น
services:
  mysql:
    image: mysql:8.4
    container_name: trigger-mysql
    environment:
      MYSQL_ROOT_PASSWORD: lab1234
      MYSQL_DATABASE: college
      TZ: Asia/Bangkok
    configs:
      - source: mysql_client
        target: /etc/mysql/conf.d/lab-client.cnf
        mode: 0444
    volumes:
      - mysql-data:/var/lib/mysql
      - ./labs:/labs:ro

  # PostgreSQL ไม่มีตัวตั้งเวลาในตัว จึงติดตั้งส่วนขยาย pg_cron เพิ่ม (ครั้งแรกใช้เวลาสร้าง Image ประมาณ 1 นาที)
  postgres:
    build:
      dockerfile_inline: |
        FROM postgres:18
        RUN apt-get update \
         &amp;&amp; apt-get install -y --no-install-recommends postgresql-18-cron \
         &amp;&amp; rm -rf /var/lib/apt/lists/*
    container_name: trigger-postgres
    command: postgres -c shared_preload_libraries=pg_cron -c cron.database_name=college -c cron.timezone=Asia/Bangkok
    environment:
      POSTGRES_PASSWORD: lab1234
      POSTGRES_DB: college
      TZ: Asia/Bangkok
    volumes:
      - postgres-data:/var/lib/postgresql
      - ./labs:/labs:ro

  # ----- โปรแกรม PHP ที่แก้ข้อมูลด้วย SQL ธรรมดา: docker compose run --rm app php /app/update_score.php -----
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
    container_name: trigger-mssql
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
                        <p style="font-size:0.9rem; color:#64748b;">💡 ควรปิด Lab ของหน่วยก่อนด้วย <code class="inline-code">docker compose down</code> เพื่อประหยัด RAM บริการ <code class="inline-code">postgres</code> สร้าง Image ใหม่ที่ติดตั้ง pg_cron เพิ่ม (ครั้งแรกประมาณ 1 นาที) ตัวแปร <code class="inline-code">TZ: Asia/Bangkok</code> ทำให้เวลาของฐานข้อมูลตรงกับเวลาประเทศไทย ซึ่งสำคัญมากสำหรับงานที่ตั้งเวลา</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd trigger-lab
docker compose up -d --build
docker compose ps</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mysql">MySQL</span> สร้าง Trigger 6 ตัว</strong>
                        <p>ไฟล์ <code class="inline-code">labs/01-mysql-schema.sql</code> สร้างตารางชุดเดียวกับในหน้าเว็บ (เพิ่มตาราง <code class="inline-code">event_log</code> และ <code class="inline-code">daily_stats</code> สำหรับเรื่อง Event) ส่วน <code class="inline-code">labs/02-mysql-triggers.sql</code> สร้าง Trigger และทดสอบกรณีปกติ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/02-mysql-triggers.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- MySQL: Trigger (ไม่ต้องสร้าง Function แยกเหมือน PostgreSQL เนื้อหาอยู่ใน CREATE TRIGGER เลย)
USE college;
DROP TRIGGER IF EXISTS trg_score_audit;
DROP TRIGGER IF EXISTS trg_score_check;
DROP TRIGGER IF EXISTS trg_student_clean;
DROP TRIGGER IF EXISTS trg_seat_check;
DROP TRIGGER IF EXISTS trg_seat_add;
DROP TRIGGER IF EXISTS trg_seat_remove;

DELIMITER $$

-- 1) AFTER UPDATE: บันทึกประวัติเมื่อคะแนนเปลี่ยน (&lt;=&gt; คือการเทียบที่นับ NULL ด้วย)
CREATE TRIGGER trg_score_audit
AFTER UPDATE ON enrollments
FOR EACH ROW
BEGIN
  IF NOT (OLD.score &lt;=&gt; NEW.score) THEN
    INSERT INTO score_log (student_id, subject_id, old_score, new_score, changed_by)
    VALUES (OLD.student_id, OLD.subject_id, OLD.score, NEW.score, USER());
  END IF;
END $$

-- 2) BEFORE UPDATE: กฎที่ต้องดูข้อมูลตารางอื่น (CHECK ทำไม่ได้)
CREATE TRIGGER trg_score_check
BEFORE UPDATE ON enrollments
FOR EACH ROW
BEGIN
  DECLARE v_status VARCHAR(20);
  DECLARE v_msg VARCHAR(200);
  SELECT status INTO v_status FROM students WHERE student_id = NEW.student_id;
  IF v_status = 'สำเร็จการศึกษา' THEN
    SET v_msg = CONCAT('แก้คะแนนไม่ได้: นักศึกษา ', NEW.student_id, ' สำเร็จการศึกษาแล้ว');
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = v_msg;
  END IF;
END $$

-- 3) BEFORE INSERT: ปรับข้อมูลให้เรียบร้อยก่อนบันทึก (แก้ค่า NEW ได้เฉพาะใน BEFORE)
CREATE TRIGGER trg_student_clean
BEFORE INSERT ON students
FOR EACH ROW
BEGIN
  SET NEW.first_name = TRIM(NEW.first_name);
  SET NEW.last_name  = TRIM(NEW.last_name);
  SET NEW.phone      = REPLACE(NEW.phone, ' ', '');
  IF NEW.gpa IS NULL THEN
    SET NEW.gpa = 0.00;
  END IF;
END $$

-- 4) ที่นั่งของรายวิชา: MySQL 1 Trigger รับได้ 1 เหตุการณ์ จึงต้องแยกเป็น 3 ตัว
CREATE TRIGGER trg_seat_check
BEFORE INSERT ON enrollments
FOR EACH ROW
BEGIN
  DECLARE v_max INT;
  DECLARE v_now INT;
  DECLARE v_msg VARCHAR(200);
  SELECT max_seats, enrolled INTO v_max, v_now
  FROM subject_seats WHERE subject_id = NEW.subject_id
  FOR UPDATE;
  IF v_now &gt;= v_max THEN
    SET v_msg = CONCAT('รายวิชา ', NEW.subject_id, ' เต็มแล้ว (', v_now, ' จาก ', v_max, ' ที่นั่ง)');
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = v_msg;
  END IF;
END $$

CREATE TRIGGER trg_seat_add
AFTER INSERT ON enrollments
FOR EACH ROW
BEGIN
  UPDATE subject_seats SET enrolled = enrolled + 1 WHERE subject_id = NEW.subject_id;
END $$

CREATE TRIGGER trg_seat_remove
AFTER DELETE ON enrollments
FOR EACH ROW
BEGIN
  UPDATE subject_seats SET enrolled = enrolled - 1 WHERE subject_id = OLD.subject_id;
END $$

DELIMITER ;

-- ---------- ทดสอบกรณีปกติ ----------
-- แก้คะแนนด้วย UPDATE ธรรมดา: ประวัติถูกบันทึกเอง (แก้ 2 แถว ได้ประวัติ 2 แถว)
UPDATE enrollments SET score = 52 WHERE student_id = '6703' AND subject_id = 'DB301';
UPDATE enrollments SET score = score + 1 WHERE subject_id = 'ELE210';
SELECT log_id, student_id, subject_id, old_score, new_score, changed_by FROM score_log;

-- เพิ่มนักศึกษาที่พิมพ์ช่องว่างเกินมา
INSERT INTO students (student_id, first_name, last_name, dept_id, phone)
VALUES ('6709', '   กานดา ', ' สุขใจ   ', 1, '081 111 1119');
SELECT student_id, CONCAT('[', first_name, ']') AS first_name, CONCAT('[', last_name, ']') AS last_name, gpa, phone
FROM students WHERE student_id = '6709';

-- ลงทะเบียนวิชา DB301 (รับ 6 คน มีแล้ว 5 คน): ตัวนับเพิ่มเอง
INSERT INTO enrollments (student_id, subject_id, semester) VALUES ('6706', 'DB301', '1/2569');
SELECT * FROM subject_seats WHERE subject_id = 'DB301';

-- รายการ Trigger ทั้งหมด
SELECT TRIGGER_NAME, ACTION_TIMING, EVENT_MANIPULATION, EVENT_OBJECT_TABLE, DEFINER
FROM information_schema.TRIGGERS
WHERE TRIGGER_SCHEMA = 'college'
ORDER BY EVENT_OBJECT_TABLE, ACTION_TIMING DESC, TRIGGER_NAME;</pre>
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
source /labs/02-mysql-triggers.sql</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ตัดมาเฉพาะส่วนสำคัญ)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>+--------+------------+------------+-----------+-----------+----------------+
| log_id | student_id | subject_id | old_score | new_score | changed_by     |
+--------+------------+------------+-----------+-----------+----------------+
|      1 | 6703       | DB301      |        48 |        52 | root@localhost |
|      2 | 6706       | ELE210     |        70 |        71 | root@localhost |
|      3 | 6707       | ELE210     |        88 |        89 | root@localhost |
+--------+------------+------------+-----------+-----------+----------------+
+------------+------------+-----------+------+------------+
| student_id | first_name | last_name | gpa  | phone      |
+------------+------------+-----------+------+------------+
| 6709       | [กานดา]    | [สุขใจ]   | 0.00 | 0811111119 |
+------------+------------+-----------+------+------------+
+------------+-----------+----------+
| subject_id | max_seats | enrolled |
+------------+-----------+----------+
| DB301      |         6 |        6 |
+------------+-----------+----------+
+-------------------+---------------+--------------------+--------------------+----------------+
| TRIGGER_NAME      | ACTION_TIMING | EVENT_MANIPULATION | EVENT_OBJECT_TABLE | DEFINER        |
+-------------------+---------------+--------------------+--------------------+----------------+
| trg_score_audit   | AFTER         | UPDATE             | enrollments        | root@localhost |
| trg_seat_add      | AFTER         | INSERT             | enrollments        | root@localhost |
| trg_seat_remove   | AFTER         | DELETE             | enrollments        | root@localhost |
| trg_score_check   | BEFORE        | UPDATE             | enrollments        | root@localhost |
| trg_seat_check    | BEFORE        | INSERT             | enrollments        | root@localhost |
| trg_student_clean | BEFORE        | INSERT             | students           | root@localhost |
+-------------------+---------------+--------------------+--------------------+----------------+</pre>
</div>
                        <table class="grading-table" style="margin: 15px 0;">
                            <tr><th width="32%">จุดที่ต่างจาก PostgreSQL</th><th>คำอธิบาย</th></tr>
                            <tr><td>ไม่มี Trigger Function</td><td>เนื้อหาอยู่ใน <code class="inline-code">CREATE TRIGGER ... BEGIN ... END</code> เลย จึงต้องใช้ <code class="inline-code">DELIMITER $$</code> เหมือน Procedure</td></tr>
                            <tr><td>1 Trigger = 1 เหตุการณ์</td><td>ไม่มี <code class="inline-code">INSERT OR DELETE</code> ตัวนับที่นั่งจึงต้องแยกเป็น <code class="inline-code">trg_seat_add</code> และ <code class="inline-code">trg_seat_remove</code></td></tr>
                            <tr><td><code class="inline-code">SET NEW.col = ...</code></td><td>แก้ค่าของแถวใหม่ด้วย SET (เฉพาะใน BEFORE) และไม่ต้องมี RETURN</td></tr>
                            <tr><td>ไม่มี <code class="inline-code">WHEN</code> และ <code class="inline-code">UPDATE OF</code></td><td>ต้องเขียน IF ภายใน Trigger เอง <code class="inline-code">&lt;=&gt;</code> คือการเทียบที่นับ NULL ด้วย (เทียบได้กับ IS NOT DISTINCT FROM)</td></tr>
                            <tr><td><code class="inline-code">SIGNAL</code> ต้องใช้ตัวแปร</td><td><code class="inline-code">MESSAGE_TEXT</code> รับได้เฉพาะค่าคงที่หรือตัวแปร จึงต้องต่อข้อความใส่ตัวแปร <code class="inline-code">v_msg</code> ก่อน</td></tr>
                            <tr><td>ไม่มี <code class="inline-code">CREATE OR REPLACE TRIGGER</code></td><td>MySQL ต้อง <code class="inline-code">DROP TRIGGER IF EXISTS</code> ก่อนสร้างใหม่ (MariaDB มี CREATE OR REPLACE)</td></tr>
                        </table>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mysql">MySQL</span> ทดสอบกรณีที่ Trigger ปฏิเสธ</strong>
                        <p>พิมพ์ทีละคำสั่งที่ <code class="inline-code">mysql&gt;</code> (ไฟล์ <code class="inline-code">labs/03-mysql-trigger-tests.sql</code>):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">mysql&gt;</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- MySQL: ทดสอบกรณีที่ Trigger ปฏิเสธ (พิมพ์ทีละคำสั่งที่ mysql&gt; เพราะ source จะหยุดเมื่อพบ Error แรก)
UPDATE enrollments SET score = 100 WHERE student_id = '6708';
INSERT INTO enrollments (student_id, subject_id, semester) VALUES ('6707', 'DB301', '1/2569');
SELECT * FROM subject_seats WHERE subject_id = 'DB301';

-- แก้หลายแถวในคำสั่งเดียว แล้วมีแถวหนึ่งผิด CHECK (95 + 10 = 105)
SELECT COUNT(*) AS log_before FROM score_log;
UPDATE enrollments SET score = score + 10 WHERE subject_id = 'DB301' AND student_id &lt;&gt; '6708';
SELECT COUNT(*) AS log_after FROM score_log;

-- ถอนรายวิชา: ตัวนับลดเอง
DELETE FROM enrollments WHERE student_id = '6706' AND subject_id = 'DB301';
SELECT * FROM subject_seats WHERE subject_id = 'DB301';</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ERROR 1644 (45000): แก้คะแนนไม่ได้: นักศึกษา 6708 สำเร็จการศึกษาแล้ว
ERROR 1644 (45000): รายวิชา DB301 เต็มแล้ว (6 จาก 6 ที่นั่ง)
+------------+-----------+----------+
| subject_id | max_seats | enrolled |
+------------+-----------+----------+
| DB301      |         6 |        6 |
+------------+-----------+----------+
+------------+
| log_before |
+------------+
|          3 |
+------------+
ERROR 3819 (HY000): Check constraint 'enrollments_chk_1' is violated.
+-----------+
| log_after |
+-----------+
|         3 |
+-----------+
Query OK, 1 row affected (0.00 sec)
+------------+-----------+----------+
| subject_id | max_seats | enrolled |
+------------+-----------+----------+
| DB301      |         6 |        5 |
+------------+-----------+----------+</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> ข้อความจาก SIGNAL ใน Trigger แสดงเป็น ERROR 1644 เหมือน Procedure ในหน่วยที่ 4 และเมื่อคำสั่งที่แก้หลายแถวผิดพลาดกลางทาง จำนวนประวัติยังเป็น 3 เท่าเดิม เพราะ Trigger เป็นส่วนหนึ่งของคำสั่ง InnoDB จึงยกเลิกทั้งหมดให้เอง <strong>โดยไม่ต้องเขียน START TRANSACTION</strong> (ต่างจาก Procedure <code class="inline-code">sp_update_score_v1</code> ในหน่วยที่ 4 ที่มีประวัติค้าง)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mysql">MySQL</span> สร้าง Event 4 แบบ</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/04-mysql-events.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- MySQL: Event (งานที่ฐานข้อมูลทำเองตามเวลา)
USE college;

-- Event Scheduler ต้องเปิดอยู่ Event จึงจะทำงาน (MySQL 8.0 ขึ้นไปเปิดเป็นค่าเริ่มต้น)
SHOW VARIABLES LIKE 'event_scheduler';

DROP EVENT IF EXISTS ev_heartbeat;
DROP EVENT IF EXISTS ev_once;
DROP EVENT IF EXISTS ev_purge_login_log;
DROP EVENT IF EXISTS ev_snapshot_stats;
DROP PROCEDURE IF EXISTS sp_purge_login_log;

-- งานที่ซับซ้อนควรเขียนเป็น Procedure แล้วให้ Event เรียก (ทดสอบด้วย CALL ได้โดยไม่ต้องรอเวลา)
DELIMITER $$
CREATE PROCEDURE sp_purge_login_log(IN p_keep_days INT)
BEGIN
  DECLARE v_deleted INT;
  DELETE FROM login_log WHERE login_at &lt; NOW() - INTERVAL p_keep_days DAY;
  SET v_deleted = ROW_COUNT();
  INSERT INTO event_log (event_name, message)
  VALUES ('purge_login_log', CONCAT('ลบประวัติที่เก่ากว่า ', p_keep_days, ' วัน จำนวน ', v_deleted, ' แถว'));
END $$
DELIMITER ;

-- 1) Event แบบทำซ้ำ: ทุก 5 วินาที (ตั้งรอบสั้นเพื่อให้เห็นผลในห้องปฏิบัติการ)
CREATE EVENT ev_heartbeat
ON SCHEDULE EVERY 5 SECOND
DO
  INSERT INTO event_log (event_name, message) VALUES ('ev_heartbeat', 'ทำงานตามรอบ 5 วินาที');

-- 2) Event แบบครั้งเดียว: อีก 10 วินาทีข้างหน้า (ทำเสร็จแล้วถูกลบทิ้งเอง)
CREATE EVENT ev_once
ON SCHEDULE AT CURRENT_TIMESTAMP + INTERVAL 10 SECOND
DO
  INSERT INTO event_log (event_name, message) VALUES ('ev_once', 'ทำงานครั้งเดียวแล้วหายไป');

-- 3) งานจริง: ลบประวัติการเข้าสู่ระบบที่เก่ากว่า 90 วัน ทุกวันเวลา 02:00 น. (เริ่มคืนพรุ่งนี้)
CREATE EVENT ev_purge_login_log
ON SCHEDULE EVERY 1 DAY
STARTS CURRENT_DATE + INTERVAL 1 DAY + INTERVAL 2 HOUR
COMMENT 'ลบ login_log ที่เก่ากว่า 90 วัน'
DO
  CALL sp_purge_login_log(90);

-- 4) Event ที่มีหลายคำสั่งต้องใช้ BEGIN ... END และ DELIMITER เหมือน Procedure
DELIMITER $$
CREATE EVENT ev_snapshot_stats
ON SCHEDULE EVERY 1 HOUR
DO
BEGIN
  INSERT INTO daily_stats (students, enrollments, avg_score)
  SELECT (SELECT COUNT(*) FROM students WHERE status = 'กำลังศึกษา'), COUNT(*), ROUND(AVG(score), 2)
  FROM enrollments;
  INSERT INTO event_log (event_name, message) VALUES ('ev_snapshot_stats', 'บันทึกสถิติแล้ว');
END $$
DELIMITER ;

-- รายการ Event ทั้งหมด
SELECT EVENT_NAME, EVENT_TYPE, INTERVAL_VALUE, INTERVAL_FIELD, STATUS, ON_COMPLETION
FROM information_schema.EVENTS
WHERE EVENT_SCHEMA = 'college'
ORDER BY EVENT_NAME;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">mysql&gt;</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>source /labs/04-mysql-events.sql</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>+-----------------+-------+
| Variable_name   | Value |
+-----------------+-------+
| event_scheduler | ON    |
+-----------------+-------+
+--------------------+------------+----------------+----------------+---------+---------------+
| EVENT_NAME         | EVENT_TYPE | INTERVAL_VALUE | INTERVAL_FIELD | STATUS  | ON_COMPLETION |
+--------------------+------------+----------------+----------------+---------+---------------+
| ev_heartbeat       | RECURRING  | 5              | SECOND         | ENABLED | NOT PRESERVE  |
| ev_once            | ONE TIME   | NULL           | NULL           | ENABLED | NOT PRESERVE  |
| ev_purge_login_log | RECURRING  | 1              | DAY            | ENABLED | NOT PRESERVE  |
| ev_snapshot_stats  | RECURRING  | 1              | HOUR           | ENABLED | NOT PRESERVE  |
+--------------------+------------+----------------+----------------+---------+---------------+</pre>
</div>
                        <p style="font-size:0.9rem; color:#64748b;">💡 หลังรันไฟล์นี้ <strong>ไม่ต้องทำอะไร รอประมาณ 15 วินาที</strong> แล้วไปขั้นตอนที่ 5 ระหว่างนั้น Event Scheduler กำลังทำงานอยู่เบื้องหลัง</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mysql">MySQL</span> เฝ้าดูและควบคุม Event</strong>
                        <p>พิมพ์ทีละคำสั่ง (ไฟล์ <code class="inline-code">labs/05-mysql-event-watch.sql</code>) คำสั่ง <code class="inline-code">DO SLEEP(11)</code> คือการรอ 11 วินาที:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">mysql&gt;</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- MySQL: เฝ้าดูและควบคุม Event (พิมพ์ทีละคำสั่ง หลังรันไฟล์ 04 แล้วรอประมาณ 15 วินาที)
SELECT log_id, event_name, message, run_at FROM event_log ORDER BY log_id;
SELECT EVENT_NAME, EVENT_TYPE, STATUS, LAST_EXECUTED FROM information_schema.EVENTS WHERE EVENT_SCHEMA = 'college';

-- หยุด Event ชั่วคราว แล้วเปิดใหม่
ALTER EVENT ev_heartbeat DISABLE;
SELECT COUNT(*) AS beats FROM event_log WHERE event_name = 'ev_heartbeat';
DO SLEEP(11);
SELECT COUNT(*) AS beats_after_11s FROM event_log WHERE event_name = 'ev_heartbeat';
ALTER EVENT ev_heartbeat ENABLE;

-- เปลี่ยนเวลาของงานลบประวัติให้ทำงานในอีก 3 วินาที และเก็บ Event ไว้หลังทำเสร็จ
SELECT COUNT(*) AS login_rows FROM login_log;
ALTER EVENT ev_purge_login_log
  ON SCHEDULE AT CURRENT_TIMESTAMP + INTERVAL 3 SECOND
  ON COMPLETION PRESERVE;
DO SLEEP(5);
SELECT COUNT(*) AS login_rows FROM login_log;
SELECT event_name, message FROM event_log WHERE event_name = 'purge_login_log';
SELECT EVENT_NAME, EVENT_TYPE, STATUS, ON_COMPLETION FROM information_schema.EVENTS WHERE EVENT_SCHEMA = 'college';

-- ปิดตัวตั้งเวลาทั้งเซิร์ฟเวอร์: Event ทุกตัวหยุดทำงาน
SET GLOBAL event_scheduler = OFF;
SELECT COUNT(*) AS beats FROM event_log WHERE event_name = 'ev_heartbeat';
DO SLEEP(11);
SELECT COUNT(*) AS beats_after_11s FROM event_log WHERE event_name = 'ev_heartbeat';
SET GLOBAL event_scheduler = ON;

-- เลิกใช้: ลบ Event ที่ทำงานถี่ออก (ถ้าลืม ตาราง event_log จะโตไปเรื่อย ๆ)
DROP EVENT ev_heartbeat;
SHOW EVENTS FROM college;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ตัดมาเฉพาะส่วนสำคัญ เวลาจะต่างไปตามเวลาที่ทดลอง)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>+--------+-------------------+----------------------------+---------------------+
| log_id | event_name        | message                    | run_at              |
+--------+-------------------+----------------------------+---------------------+
|      1 | ev_heartbeat      | ทำงานตามรอบ 5 วินาที       | 2026-12-09 10:19:10 |
|      2 | ev_snapshot_stats | บันทึกสถิติแล้ว            | 2026-12-09 10:19:10 |
|      3 | ev_heartbeat      | ทำงานตามรอบ 5 วินาที       | 2026-12-09 10:19:15 |
|      4 | ev_heartbeat      | ทำงานตามรอบ 5 วินาที       | 2026-12-09 10:19:20 |
|      5 | ev_once           | ทำงานครั้งเดียวแล้วหายไป   | 2026-12-09 10:19:20 |
|      6 | ev_heartbeat      | ทำงานตามรอบ 5 วินาที       | 2026-12-09 10:19:25 |
+--------+-------------------+----------------------------+---------------------+
+--------------------+------------+---------+---------------------+
| EVENT_NAME         | EVENT_TYPE | STATUS  | LAST_EXECUTED       |
+--------------------+------------+---------+---------------------+
| ev_heartbeat       | RECURRING  | ENABLED | 2026-12-09 10:19:25 |
| ev_purge_login_log | RECURRING  | ENABLED | NULL                |
| ev_snapshot_stats  | RECURRING  | ENABLED | 2026-12-09 10:19:10 |
+--------------------+------------+---------+---------------------+

-- ALTER EVENT ev_heartbeat DISABLE แล้วรอ 11 วินาที
| beats |  4          | beats_after_11s |  4

-- เปลี่ยนเวลาของ ev_purge_login_log ให้ทำงานในอีก 3 วินาที
| login_rows |  8      (ก่อน)
| login_rows |  4      (หลังรอ 5 วินาที)
+-----------------+------------------------------------------+
| event_name      | message                                  |
+-----------------+------------------------------------------+
| purge_login_log | ลบประวัติที่เก่ากว่า 90 วัน จำนวน 4 แถว  |
+-----------------+------------------------------------------+
+--------------------+------------+----------+---------------+
| EVENT_NAME         | EVENT_TYPE | STATUS   | ON_COMPLETION |
+--------------------+------------+----------+---------------+
| ev_heartbeat       | RECURRING  | ENABLED  | NOT PRESERVE  |
| ev_purge_login_log | ONE TIME   | DISABLED | PRESERVE      |
| ev_snapshot_stats  | RECURRING  | ENABLED  | NOT PRESERVE  |
+--------------------+------------+----------+---------------+

-- SET GLOBAL event_scheduler = OFF แล้วรอ 11 วินาที
| beats |  5          | beats_after_11s |  5</pre>
</div>
                        <table class="grading-table" style="margin: 15px 0;">
                            <tr><th width="34%">ผลที่เห็น</th><th>คำอธิบาย</th></tr>
                            <tr><td>ev_heartbeat ทำงานห่างกัน 5 วินาทีพอดี</td><td>Event Scheduler ทำงานตามรอบเองโดยไม่มีใครสั่ง (ev_snapshot_stats ทำงานรอบแรกทันทีที่สร้าง เพราะไม่ได้ระบุ STARTS)</td></tr>
                            <tr><td>ev_once หายไปจากรายการ</td><td>Event แบบครั้งเดียวถูกลบทิ้งเมื่อทำเสร็จ (ON COMPLETION NOT PRESERVE คือค่าเริ่มต้น)</td></tr>
                            <tr><td>DISABLE แล้วจำนวนไม่เพิ่ม</td><td>หยุด Event ตัวเดียวได้โดยไม่ต้องลบ</td></tr>
                            <tr><td>ev_purge_login_log เป็น DISABLED แต่ยังอยู่</td><td>เพราะระบุ ON COMPLETION PRESERVE Event ที่ทำเสร็จจึงถูกเก็บไว้ในสถานะปิด และประวัติเหลือ 4 แถว</td></tr>
                            <tr><td>ปิด event_scheduler แล้วทุก Event หยุด</td><td>เป็นสวิตช์รวมของทั้งเซิร์ฟเวอร์ ถ้า Event ไม่ทำงานให้ตรวจค่านี้เป็นอันดับแรก</td></tr>
                        </table>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mysql">MySQL</span> <span class="lab-tag t-php">PHP</span> Trigger กับผู้ใช้จริง และโปรแกรมที่ไม่รู้ว่ามี Trigger</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/06-mysql-security.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- MySQL: Trigger กับสิทธิ์ของผู้ใช้ (ทำในฐานะ root)
USE college;

-- ผู้ใช้ teacher: ดูและแก้คะแนนได้ แต่ไม่มีสิทธิ์ตาราง score_log และ students เลย
CREATE USER IF NOT EXISTS 'teacher'@'%' IDENTIFIED BY 'Teach#2569';
GRANT SELECT, UPDATE ON college.enrollments TO 'teacher'@'%';
SHOW GRANTS FOR 'teacher'@'%';

-- Trigger ของ MySQL ทำงานด้วยสิทธิ์ของ DEFINER (ผู้สร้าง) เสมอ
SELECT TRIGGER_NAME, EVENT_OBJECT_TABLE, DEFINER
FROM information_schema.TRIGGERS
WHERE TRIGGER_SCHEMA = 'college' AND EVENT_OBJECT_TABLE = 'enrollments';</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">mysql&gt; (root)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>source /labs/06-mysql-security.sql
exit</pre>
</div>
                        <p>ล็อกอินใหม่เป็น <strong>teacher</strong> (รหัสผ่าน <code class="inline-code">Teach#2569</code>) แล้วพิมพ์ทีละคำสั่ง (ไฟล์ <code class="inline-code">labs/07-mysql-as-teacher.sql</code>):</p>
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
    <pre>-- MySQL: ทดสอบในฐานะ teacher (พิมพ์ทีละคำสั่ง)
SELECT USER(), CURRENT_USER();
UPDATE enrollments SET score = 58 WHERE student_id = '6703' AND subject_id = 'WEB302';
UPDATE enrollments SET score = 100 WHERE student_id = '6708';
SELECT * FROM score_log;
DELETE FROM enrollments WHERE student_id = '6703';</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>+-------------------+----------------+
| USER()            | CURRENT_USER() |
+-------------------+----------------+
| teacher@localhost | teacher@%      |
+-------------------+----------------+
Query OK, 1 row affected (0.00 sec)
ERROR 1644 (45000): แก้คะแนนไม่ได้: นักศึกษา 6708 สำเร็จการศึกษาแล้ว
ERROR 1142 (42000): SELECT command denied to user 'teacher'@'localhost' for table 'score_log'
ERROR 1142 (42000): DELETE command denied to user 'teacher'@'localhost' for table 'enrollments'</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> teacher ไม่มีสิทธิ์ตาราง students และ score_log เลย แต่แก้คะแนนได้ และ Trigger ทำงานครบ เพราะ Trigger ของ MySQL ทำงานด้วยสิทธิ์ของ <strong>DEFINER</strong> (root ผู้สร้าง) ต่างจาก PostgreSQL ในตัวอย่างที่ 16 และประวัติจะระบุผู้แก้เป็น <code class="inline-code">teacher@localhost</code> เพราะ Trigger ใช้ <code class="inline-code">USER()</code> (ถ้าใช้ <code class="inline-code">CURRENT_USER()</code> จะได้ชื่อ DEFINER แทน)</p>
                        <p>ต่อไปดูจากฝั่งโปรแกรม ไฟล์ <code class="inline-code">app/update_score.php</code> แก้คะแนนด้วย UPDATE ธรรมดา ไม่มีโค้ดบันทึกประวัติเลย:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/update_score.php</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>&lt;?php
// โปรแกรมฝั่ง Application: แก้คะแนนด้วยคำสั่ง UPDATE ธรรมดา (ไม่รู้ด้วยซ้ำว่ามี Trigger)
// วิธีรัน: docker compose run --rm app php /app/update_score.php &lt;รหัสนักศึกษา&gt; &lt;รหัสวิชา&gt; &lt;คะแนนใหม่&gt;

$studentId = $argv[1] ?? '6701';
$subjectId = $argv[2] ?? 'DB301';
$newScore  = (int) ($argv[3] ?? 85);

$pdo = new PDO('mysql:host=mysql;dbname=college;charset=utf8mb4', 'root', 'lab1234', [
    PDO::ATTR_ERRMODE =&gt; PDO::ERRMODE_EXCEPTION,
]);

try {
    $stmt = $pdo-&gt;prepare('UPDATE enrollments SET score = ? WHERE student_id = ? AND subject_id = ?');
    $stmt-&gt;execute([$newScore, $studentId, $subjectId]);
    echo "แก้คะแนนสำเร็จ {$stmt-&gt;rowCount()} แถว" . PHP_EOL;
} catch (PDOException $e) {
    // ข้อความจาก SIGNAL ใน Trigger ถูกส่งกลับมาเป็น Exception เหมือนข้อผิดพลาดทั่วไป
    echo 'ไม่สำเร็จ: ' . $e-&gt;errorInfo[2] . ' (SQLSTATE ' . $e-&gt;errorInfo[0] . ')' . PHP_EOL;
}

// โปรแกรมไม่ได้สั่ง INSERT ลง score_log เลย แต่ Trigger บันทึกให้
echo 'ประวัติการแก้คะแนนล่าสุด:' . PHP_EOL;
$rows = $pdo-&gt;query('SELECT student_id, subject_id, old_score, new_score, changed_by
                     FROM score_log ORDER BY log_id DESC LIMIT 3');
foreach ($rows as $r) {
    echo "  {$r['student_id']} {$r['subject_id']}: {$r['old_score']} -&gt; {$r['new_score']} โดย {$r['changed_by']}" . PHP_EOL;
}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose run --rm app php /app/update_score.php 6701 DB301 85
docker compose run --rm app php /app/update_score.php 6708 DB301 100
docker compose run --rm app php /app/update_score.php 6702 DB301 150</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>แก้คะแนนสำเร็จ 1 แถว
ประวัติการแก้คะแนนล่าสุด:
  6701 DB301: 82 -&gt; 85 โดย root@192.168.144.4
  6703 WEB302: 55 -&gt; 58 โดย teacher@localhost
  6707 ELE210: 88 -&gt; 89 โดย root@localhost

ไม่สำเร็จ: แก้คะแนนไม่ได้: นักศึกษา 6708 สำเร็จการศึกษาแล้ว (SQLSTATE 45000)
ประวัติการแก้คะแนนล่าสุด:
  6701 DB301: 82 -&gt; 85 โดย root@192.168.144.4
  ...

ไม่สำเร็จ: Check constraint 'enrollments_chk_1' is violated. (SQLSTATE HY000)
ประวัติการแก้คะแนนล่าสุด:
  6701 DB301: 82 -&gt; 85 โดย root@192.168.144.4
  ...</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> โปรแกรมไม่ได้แก้ไขอะไรเลย แต่ได้ทั้งการบันทึกประวัติและการตรวจกฎ ประวัติยังบอกด้วยว่าการแก้มาจากเครื่องใด (<code class="inline-code">root@192.168.144.4</code> คือ Container ของโปรแกรม เลข IP จะต่างไปในแต่ละเครื่อง) และในระบบจริงโปรแกรมไม่ควรเชื่อมต่อด้วย root (ถ้าพบ warning เรื่อง <code class="inline-code">configs.mysql_client.mode</code> ไม่ต้องสนใจ)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-pg">PostgreSQL</span> Trigger ชุดเดียวกัน และผู้ใช้ teacher ที่ล็อกอินได้จริง</strong>
                        <p>ไฟล์ <code class="inline-code">labs/08-pg-schema.sql</code> สร้างตาราง ส่วน <code class="inline-code">labs/09-pg-triggers.sql</code> รวม Trigger จากตัวอย่างในหน้าเว็บ โดยใช้ <code class="inline-code">SECURITY DEFINER</code> คู่กับ <code class="inline-code">session_user</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/09-pg-triggers.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- PostgreSQL: Trigger = "Trigger Function" + "CREATE TRIGGER" (ชุดเดียวกับตัวอย่างในหน้าเว็บ)

-- 1) บันทึกประวัติการแก้คะแนน
--    SECURITY DEFINER: ทำงานด้วยสิทธิ์ของเจ้าของ ผู้แก้คะแนนจึงไม่ต้องมีสิทธิ์ตาราง score_log
--    session_user: ผู้ที่ล็อกอินจริง (current_user ภายใน SECURITY DEFINER จะเป็นเจ้าของ Function)
CREATE OR REPLACE FUNCTION tf_log_score()
RETURNS trigger
LANGUAGE plpgsql
SECURITY DEFINER SET search_path = public
AS $$
BEGIN
  INSERT INTO score_log (student_id, subject_id, old_score, new_score, changed_by)
  VALUES (OLD.student_id, OLD.subject_id, OLD.score, NEW.score, session_user);
  RETURN NEW;
END;
$$;

CREATE OR REPLACE TRIGGER trg_score_audit
AFTER UPDATE OF score ON enrollments
FOR EACH ROW
WHEN (OLD.score IS DISTINCT FROM NEW.score)
EXECUTE FUNCTION tf_log_score();

-- 2) กฎที่ต้องดูข้อมูลตารางอื่น
CREATE OR REPLACE FUNCTION tf_check_score_change()
RETURNS trigger
LANGUAGE plpgsql
SECURITY DEFINER SET search_path = public
AS $$
DECLARE
  v_status VARCHAR;
BEGIN
  SELECT status INTO v_status FROM students WHERE student_id = NEW.student_id;
  IF v_status = 'สำเร็จการศึกษา' THEN
    RAISE EXCEPTION 'แก้คะแนนไม่ได้: นักศึกษา % สำเร็จการศึกษาแล้ว', NEW.student_id;
  END IF;
  RETURN NEW;
END;
$$;

CREATE OR REPLACE TRIGGER trg_score_check
BEFORE UPDATE ON enrollments
FOR EACH ROW
EXECUTE FUNCTION tf_check_score_change();

-- 3) ที่นั่งของรายวิชา: 1 Trigger รับได้หลายเหตุการณ์ (INSERT OR DELETE) แยกด้วย TG_OP
CREATE OR REPLACE FUNCTION tf_seat_check()
RETURNS trigger
LANGUAGE plpgsql
AS $$
DECLARE
  v_max INT;
  v_now INT;
BEGIN
  SELECT max_seats, enrolled INTO v_max, v_now
  FROM subject_seats WHERE subject_id = NEW.subject_id
  FOR UPDATE;
  IF v_now &gt;= v_max THEN
    RAISE EXCEPTION 'รายวิชา % เต็มแล้ว (% จาก % ที่นั่ง)', NEW.subject_id, v_now, v_max;
  END IF;
  RETURN NEW;
END;
$$;

CREATE OR REPLACE FUNCTION tf_seat_count()
RETURNS trigger
LANGUAGE plpgsql
AS $$
BEGIN
  IF TG_OP = 'INSERT' THEN
    UPDATE subject_seats SET enrolled = enrolled + 1 WHERE subject_id = NEW.subject_id;
  ELSIF TG_OP = 'DELETE' THEN
    UPDATE subject_seats SET enrolled = enrolled - 1 WHERE subject_id = OLD.subject_id;
  END IF;
  RETURN NULL;
END;
$$;

CREATE OR REPLACE TRIGGER trg_seat_check
BEFORE INSERT ON enrollments
FOR EACH ROW EXECUTE FUNCTION tf_seat_check();

CREATE OR REPLACE TRIGGER trg_seat_count
AFTER INSERT OR DELETE ON enrollments
FOR EACH ROW EXECUTE FUNCTION tf_seat_count();

-- ---------- ทดสอบ ----------
UPDATE enrollments SET score = 52 WHERE student_id = '6703' AND subject_id = 'DB301';
UPDATE enrollments SET score = score + 1 WHERE subject_id = 'ELE210';
SELECT log_id, student_id, subject_id, old_score, new_score, changed_by FROM score_log ORDER BY log_id;

UPDATE enrollments SET score = 100 WHERE student_id = '6708';

INSERT INTO enrollments (student_id, subject_id, semester) VALUES ('6706', 'DB301', '1/2569');
INSERT INTO enrollments (student_id, subject_id, semester) VALUES ('6707', 'DB301', '1/2569');
SELECT * FROM subject_seats WHERE subject_id = 'DB301';

-- แก้หลายแถวแล้วมีแถวหนึ่งผิด CHECK: ประวัติของแถวอื่นต้องไม่ค้าง
SELECT COUNT(*) AS log_before FROM score_log;
UPDATE enrollments SET score = score + 10 WHERE subject_id = 'DB301' AND student_id &lt;&gt; '6708';
SELECT COUNT(*) AS log_after FROM score_log;

-- รายการ Trigger
SELECT trigger_name, action_timing AS timing, event_manipulation AS event, event_object_table AS on_table
FROM information_schema.triggers
WHERE trigger_schema = 'public'
ORDER BY event_object_table, action_timing DESC, trigger_name;

-- ผู้ใช้ teacher ที่ล็อกอินได้จริง: ดูและแก้คะแนนได้ แต่ไม่มีสิทธิ์ตารางอื่น
DROP ROLE IF EXISTS teacher;
CREATE ROLE teacher LOGIN PASSWORD 'Teach#2569';
GRANT SELECT, UPDATE ON enrollments TO teacher;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec postgres psql -U postgres -d college -q -f /labs/08-pg-schema.sql
docker compose exec postgres psql -U postgres -d college -q -f /labs/09-pg-triggers.sql</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ตัดมาเฉพาะส่วนสำคัญ)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre> log_id | student_id | subject_id | old_score | new_score | changed_by
--------+------------+------------+-----------+-----------+------------
      1 | 6703       | DB301      |        48 |        52 | postgres
      2 | 6706       | ELE210     |        70 |        71 | postgres
      3 | 6707       | ELE210     |        88 |        89 | postgres

psql:/labs/09-pg-triggers.sql:92: ERROR:  แก้คะแนนไม่ได้: นักศึกษา 6708 สำเร็จการศึกษาแล้ว
CONTEXT:  PL/pgSQL function tf_check_score_change() line 7 at RAISE
psql:/labs/09-pg-triggers.sql:95: ERROR:  รายวิชา DB301 เต็มแล้ว (6 จาก 6 ที่นั่ง)
CONTEXT:  PL/pgSQL function tf_seat_check() line 10 at RAISE
 subject_id | max_seats | enrolled
------------+-----------+----------
 DB301      |         6 |        6

 log_before
------------
          3
psql:/labs/09-pg-triggers.sql:100: ERROR:  new row for relation "enrollments" violates check constraint "enrollments_score_check"
DETAIL:  Failing row contains (6702, DB301, 1/2569, 105).
 log_after
-----------
         3

  trigger_name   | timing | event  |  on_table
-----------------+--------+--------+-------------
 trg_score_check | BEFORE | UPDATE | enrollments
 trg_seat_check  | BEFORE | INSERT | enrollments
 trg_score_audit | AFTER  | UPDATE | enrollments
 trg_seat_count  | AFTER  | INSERT | enrollments
 trg_seat_count  | AFTER  | DELETE | enrollments</pre>
</div>
                        <p>ทดสอบในฐานะ teacher ที่ล็อกอินจริง (รหัสผ่าน <code class="inline-code">Teach#2569</code>) แล้วให้ผู้ดูแลระบบตรวจประวัติ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/10-pg-as-teacher.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- PostgreSQL: ทดสอบในฐานะ teacher (psql -U teacher)
SELECT session_user, current_user;
UPDATE enrollments SET score = 58 WHERE student_id = '6703' AND subject_id = 'WEB302';
UPDATE enrollments SET score = 100 WHERE student_id = '6708';
SELECT * FROM score_log;
DELETE FROM enrollments WHERE student_id = '6703';</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec postgres psql -U teacher -d college -f /labs/10-pg-as-teacher.sql
docker compose exec postgres psql -U postgres -d college -c "SELECT log_id, student_id, subject_id, old_score, new_score, changed_by FROM score_log ORDER BY log_id"</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre> session_user | current_user
--------------+--------------
 teacher      | teacher

UPDATE 1
psql:/labs/10-pg-as-teacher.sql:4: ERROR:  แก้คะแนนไม่ได้: นักศึกษา 6708 สำเร็จการศึกษาแล้ว
CONTEXT:  PL/pgSQL function tf_check_score_change() line 7 at RAISE
psql:/labs/10-pg-as-teacher.sql:5: ERROR:  permission denied for table score_log
psql:/labs/10-pg-as-teacher.sql:6: ERROR:  permission denied for table enrollments

 log_id | student_id | subject_id | old_score | new_score | changed_by
--------+------------+------------+-----------+-----------+------------
      1 | 6703       | DB301      |        48 |        52 | postgres
      2 | 6706       | ELE210     |        70 |        71 | postgres
      3 | 6707       | ELE210     |        88 |        89 | postgres
      4 | 6703       | WEB302     |        55 |        58 | teacher</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> teacher ไม่มีสิทธิ์ตาราง students และ score_log เลย (ไม่ได้ GRANT INSERT เหมือนในหน้าเว็บ) แต่ Trigger ทำงานได้เพราะเป็น SECURITY DEFINER และประวัติยังระบุชื่อ <strong>teacher</strong> ถูกต้องเพราะใช้ <code class="inline-code">session_user</code> วิธีนี้ปลอดภัยกว่าการให้สิทธิ์ INSERT เพราะครูเพิ่มประวัติปลอมเองไม่ได้</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-pg">PostgreSQL</span> งานตามเวลาด้วย pg_cron</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/11-pg-cron.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- PostgreSQL: งานตามเวลาด้วยส่วนขยาย pg_cron (PostgreSQL ไม่มีคำสั่ง CREATE EVENT)
CREATE EXTENSION IF NOT EXISTS pg_cron;

CREATE OR REPLACE PROCEDURE sp_purge_login_log(p_keep_days INT)
LANGUAGE plpgsql
AS $$
DECLARE
  v_deleted INT;
BEGIN
  DELETE FROM login_log WHERE login_at &lt; now() - make_interval(days =&gt; p_keep_days);
  GET DIAGNOSTICS v_deleted = ROW_COUNT;
  INSERT INTO event_log (event_name, message)
  VALUES ('purge_login_log', 'ลบประวัติที่เก่ากว่า ' || p_keep_days || ' วัน จำนวน ' || v_deleted || ' แถว');
END;
$$;

-- 1) งานทำซ้ำทุก 5 วินาที (ตั้งรอบสั้นเพื่อให้เห็นผลในห้องปฏิบัติการ)
SELECT cron.schedule('heartbeat', '5 seconds',
  $$INSERT INTO event_log (event_name, message) VALUES ('heartbeat', 'ทำงานตามรอบ 5 วินาที')$$);

-- 2) งานจริง: ทุกวันเวลา 02:00 น. เขียนเวลาแบบ cron = นาที ชั่วโมง วัน เดือน วันในสัปดาห์
SELECT cron.schedule('purge-login-log', '0 2 * * *', 'CALL sp_purge_login_log(90)');

SELECT jobid, jobname, schedule, command, active FROM cron.job ORDER BY jobid;

-- รอให้งานทำงาน 2-3 รอบ
SELECT pg_sleep(12);
SELECT event_name, message, run_at::time(0) AS run_at FROM event_log ORDER BY log_id;

-- ทดสอบงานลบประวัติทันทีด้วย CALL (ไม่ต้องรอถึง 02:00 น.)
CALL sp_purge_login_log(90);
SELECT COUNT(*) AS login_rows FROM login_log;

-- ประวัติการทำงานของแต่ละรอบ (pg_cron เก็บให้ รวมถึงข้อความ Error ถ้างานล้มเหลว)
SELECT j.jobname, d.status, d.return_message
FROM cron.job_run_details AS d JOIN cron.job AS j ON j.jobid = d.jobid
ORDER BY d.runid DESC LIMIT 3;

-- เลิกใช้: ยกเลิกงานที่ทำงานถี่
SELECT cron.unschedule('heartbeat');
SELECT jobname, schedule FROM cron.job;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec postgres psql -U postgres -d college -f /labs/11-pg-cron.sql</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ตัดมาเฉพาะส่วนสำคัญ เวลาจะต่างไปตามเวลาที่ทดลอง)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre> jobid |     jobname     | schedule  |            command            | active
-------+-----------------+-----------+-------------------------------+--------
     1 | heartbeat       | 5 seconds | INSERT INTO event_log ...     | t
     2 | purge-login-log | 0 2 * * * | CALL sp_purge_login_log(90)   | t

 event_name |      message       |  run_at
------------+--------------------+----------
 heartbeat  | ทำงานตามรอบ 5 วินาที | 10:20:30
 heartbeat  | ทำงานตามรอบ 5 วินาที | 10:20:35

CALL
 login_rows
------------
          4

  jobname  |  status   | return_message
-----------+-----------+----------------
 heartbeat | succeeded | INSERT 0 1
 heartbeat | succeeded | INSERT 0 1

     jobname     | schedule
-----------------+-----------
 purge-login-log | 0 2 * * *</pre>
</div>
                        <table class="grading-table" style="margin: 15px 0;">
                            <tr><th width="30%">รูปแบบ cron</th><th>ความหมาย</th></tr>
                            <tr><td><code class="inline-code">0 2 * * *</code></td><td>นาทีที่ 0 ชั่วโมงที่ 2 ทุกวัน ทุกเดือน ทุกวันในสัปดาห์ = ทุกวันเวลา 02:00 น.</td></tr>
                            <tr><td><code class="inline-code">*/10 * * * *</code></td><td>ทุก 10 นาที</td></tr>
                            <tr><td><code class="inline-code">0 * * * *</code></td><td>ทุกชั่วโมง (นาทีที่ 0)</td></tr>
                            <tr><td><code class="inline-code">30 8 * * 1</code></td><td>ทุกวันจันทร์เวลา 08:30 น. (0 = อาทิตย์, 1 = จันทร์)</td></tr>
                            <tr><td><code class="inline-code">5 0 1 * *</code></td><td>ทุกวันที่ 1 ของเดือน เวลา 00:05 น.</td></tr>
                            <tr><td><code class="inline-code">5 seconds</code></td><td>ทุก 5 วินาที (รูปแบบพิเศษของ pg_cron 1.5 ขึ้นไป)</td></tr>
                        </table>
                        <p class="observe">🔍 <strong>สังเกต:</strong> pg_cron เก็บผลการทำงานของทุกรอบไว้ใน <code class="inline-code">cron.job_run_details</code> (สถานะ succeeded / failed และข้อความ Error) จึงตรวจย้อนหลังได้ง่ายกว่า Event ของ MySQL ค่าเริ่มต้นของ pg_cron ใช้เวลา GMT ไฟล์ docker-compose จึงกำหนด <code class="inline-code">cron.timezone=Asia/Bangkok</code> เพื่อให้ "02:00" หมายถึงเวลาประเทศไทย</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 9</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mssql">SQL Server</span> (เสริม) Trigger ระดับคำสั่ง, สรุปผล และปิดห้องปฏิบัติการ</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/12-mssql-triggers.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- SQL Server (T-SQL): Trigger ทำงาน "1 ครั้งต่อ 1 คำสั่ง" และใช้ตารางพิเศษ inserted / deleted
IF DB_ID('college') IS NULL CREATE DATABASE college;
GO
USE college;
SET NOCOUNT ON;
DROP TABLE IF EXISTS score_log, enrollments, students;

CREATE TABLE students (
  student_id VARCHAR(10) PRIMARY KEY,
  first_name NVARCHAR(40) NOT NULL,
  status     NVARCHAR(20) NOT NULL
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
  changed_by NVARCHAR(60) NOT NULL,
  changed_at DATETIME2 NOT NULL DEFAULT SYSDATETIME()
);
INSERT INTO students VALUES
  ('6701', N'สมชาย', N'กำลังศึกษา'), ('6702', N'สมหญิง', N'กำลังศึกษา'),
  ('6703', N'สมศักดิ์', N'กำลังศึกษา'), ('6708', N'ดวงใจ', N'สำเร็จการศึกษา');
INSERT INTO enrollments VALUES
  ('6701', 'DB301', 82), ('6702', 'DB301', 95), ('6703', 'DB301', 48), ('6708', 'DB301', 90);
GO

-- AFTER UPDATE: ตาราง deleted = ค่าเดิมทุกแถว (เทียบได้กับ OLD), inserted = ค่าใหม่ทุกแถว (เทียบได้กับ NEW)
-- ต้องเขียนให้รองรับหลายแถวเสมอ ด้วยการ JOIN สองตารางนี้
CREATE OR ALTER TRIGGER trg_score_audit
ON enrollments
AFTER UPDATE
AS
BEGIN
  SET NOCOUNT ON;

  IF EXISTS (SELECT 1 FROM inserted AS i JOIN students AS s ON s.student_id = i.student_id
             WHERE s.status = N'สำเร็จการศึกษา')
  BEGIN
    ROLLBACK TRANSACTION;
    THROW 50001, N'แก้คะแนนไม่ได้: มีนักศึกษาที่สำเร็จการศึกษาแล้ว', 1;
  END;

  INSERT INTO score_log (student_id, subject_id, old_score, new_score, changed_by)
  SELECT d.student_id, d.subject_id, d.score, i.score, SUSER_SNAME()
  FROM deleted AS d
  JOIN inserted AS i ON i.student_id = d.student_id AND i.subject_id = d.subject_id
  WHERE ISNULL(d.score, -1) &lt;&gt; ISNULL(i.score, -1);
END;
GO

-- แก้ 1 แถว และแก้ 2 แถวในคำสั่งเดียว (Trigger ทำงานคำสั่งละ 1 ครั้ง)
UPDATE enrollments SET score = 52 WHERE student_id = '6703';
UPDATE enrollments SET score = score + 1 WHERE student_id IN ('6701', '6702');
SELECT log_id, student_id, old_score, new_score, changed_by FROM score_log;
GO

-- กรณีถูกปฏิเสธ
UPDATE enrollments SET score = 100 WHERE student_id = '6708';
GO
SELECT student_id, score FROM enrollments WHERE student_id = '6708';
SELECT COUNT(*) AS log_rows FROM score_log;

-- รายการ Trigger
SELECT t.name AS trigger_name, OBJECT_NAME(t.parent_id) AS on_table, t.is_disabled, t.is_instead_of_trigger
FROM sys.triggers AS t;
GO</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose --profile mssql up -d mssql
docker compose exec mssql /opt/mssql-tools18/bin/sqlcmd -C -S localhost -U sa -P "Lab#12345" -i /labs/12-mssql-triggers.sql -W</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>log_id student_id old_score new_score changed_by
------ ---------- --------- --------- ----------
1 6703 48 52 sa
2 6702 95 96 sa
3 6701 82 83 sa
Msg 50001, Level 16, State 1, Procedure trg_score_audit, Line 15
แก้คะแนนไม่ได้: มีนักศึกษาที่สำเร็จการศึกษาแล้ว
student_id score
---------- -----
6708 90
log_rows
--------
3
trigger_name on_table is_disabled is_instead_of_trigger
------------ -------- ----------- ---------------------
trg_score_audit enrollments 0 0</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> SQL Server ไม่มี BEFORE Trigger และไม่มี OLD / NEW การตรวจกฎจึงทำใน AFTER Trigger แล้วสั่ง <code class="inline-code">ROLLBACK</code> เพื่อยกเลิกสิ่งที่เขียนไปแล้ว และต้องเขียนด้วยคำสั่งแบบ "ทั้งชุด" (JOIN ตาราง inserted กับ deleted) เพราะ Trigger ทำงานคำสั่งละครั้ง ข้อผิดพลาดที่พบบ่อยที่สุดของผู้เริ่มต้นคือเขียน Trigger ที่รองรับเพียงแถวเดียว (หลังรอ SQL Server เริ่มทำงานประมาณ 30 วินาทีจึงรันคำสั่ง sqlcmd)</p>
                        <div class="table-scroll">
                        <table class="grading-table wide" style="margin: 15px 0;">
                            <tr><th width="26%">ผลการทดลอง</th><th>MySQL 8.4</th><th>PostgreSQL 18</th><th>SQL Server 2025</th></tr>
                            <tr><td>แก้ 2 แถวในคำสั่งเดียว</td><td>Trigger ทำงาน 2 ครั้ง</td><td>Trigger ทำงาน 2 ครั้ง (ROW)</td><td>Trigger ทำงาน 1 ครั้ง เห็น 2 แถวใน inserted</td></tr>
                            <tr><td>Trigger ปฏิเสธคำสั่ง</td><td>SIGNAL → ERROR 1644</td><td>RAISE EXCEPTION → P0001</td><td>ROLLBACK + THROW → Msg 50001</td></tr>
                            <tr><td>คำสั่งผิดพลาดกลางทาง</td><td>✔ ประวัติถูกยกเลิกทั้งหมด</td><td>✔ ประวัติถูกยกเลิกทั้งหมด</td><td>✔ ประวัติถูกยกเลิกทั้งหมด</td></tr>
                            <tr><td>ผู้ใช้ไม่มีสิทธิ์ตาราง Log</td><td>✔ Trigger ทำงานได้ (DEFINER)</td><td>ต้องตั้ง SECURITY DEFINER หรือให้สิทธิ์</td><td>✔ ทำงานได้ (Ownership Chaining)</td></tr>
                            <tr><td>ชื่อผู้แก้ไขจริง</td><td><code class="inline-code">USER()</code></td><td><code class="inline-code">session_user</code></td><td><code class="inline-code">SUSER_SNAME()</code></td></tr>
                            <tr><td>งานตามเวลา</td><td>CREATE EVENT (ในตัว)</td><td>pg_cron (ส่วนขยาย)</td><td>SQL Server Agent Job</td></tr>
                            <tr><td>ประวัติการทำงานของงานตามเวลา</td><td>ต้องบันทึกลงตารางเอง</td><td><code class="inline-code">cron.job_run_details</code></td><td>Job History ของ Agent</td></tr>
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
                                <li><strong><code>ERROR 1442 Can't update table '...' in stored function/trigger because it is already used by statement which invoked this stored function/trigger</code> (MySQL)</strong> — Trigger พยายามแก้ตารางเดียวกับที่ทำให้มันทำงาน ถ้าต้องการแก้ค่าของแถวที่กำลังบันทึก ให้ใช้ BEFORE Trigger แล้ว <code>SET NEW.col = ...</code></li>
                                <li><strong><code>ERROR 1359 Trigger already exists</code> (MySQL)</strong> — ใช้ <code>DROP TRIGGER IF EXISTS</code> ก่อนสร้างใหม่ (PostgreSQL และ MariaDB ใช้ <code>CREATE OR REPLACE TRIGGER</code>)</li>
                                <li><strong><code>ERROR 1362 Updating of NEW row is not allowed in after trigger</code></strong> — แก้ค่า NEW ได้เฉพาะใน BEFORE Trigger</li>
                                <li><strong><code>ERROR 1363 There is no OLD row in on INSERT trigger</code> (MySQL) หรือได้ค่า NULL โดยไม่มี Error (PostgreSQL)</strong> — INSERT ไม่มี OLD และ DELETE ไม่มี NEW (ดูรูปที่ 5.3) ใน PostgreSQL ตัวแปรที่ไม่มีจะเป็น NULL ทั้งแถว จึงต้องตรวจ <code>TG_OP</code> ก่อนใช้</li>
                                <li><strong><code>control reached end of trigger procedure without RETURN</code> (PostgreSQL)</strong> — Trigger Function ต้องจบด้วย <code>RETURN NEW;</code> (หรือ OLD / NULL)</li>
                                <li><strong>INSERT หรือ UPDATE "สำเร็จ 0 แถว" โดยไม่มี Error (PostgreSQL)</strong> — BEFORE Trigger คืนค่า NULL จึงข้ามแถวนั้น ตรวจว่าไม่ได้ลืม RETURN NEW</li>
                                <li><strong><code>stack depth limit exceeded</code> (PostgreSQL)</strong> — Trigger วนเรียกกันเองไม่รู้จบ ตรวจว่า Trigger ไม่ได้แก้ตารางที่ย้อนกลับมาทำให้ตัวเองทำงาน</li>
                                <li><strong><code>permission denied for table ...</code> ทั้งที่มีสิทธิ์ตารางที่สั่ง (PostgreSQL)</strong> — Trigger ใช้ตารางอื่นที่ผู้ใช้ไม่มีสิทธิ์ ดูบรรทัด CONTEXT ว่าเกิดใน Function ใด แล้วใช้ SECURITY DEFINER</li>
                                <li><strong>Event ไม่ทำงานเลย</strong> — ตรวจ <code>SHOW VARIABLES LIKE 'event_scheduler'</code> ต้องเป็น ON, ตรวจสถานะ Event ว่า ENABLED และตรวจเวลา STARTS เทียบกับ <code>SELECT NOW()</code> (เขตเวลา)</li>
                                <li><strong>สร้าง Event แบบ AT แล้วไม่พบใน <code>SHOW EVENTS</code></strong> — ตั้งเวลาเป็นเวลาที่ผ่านไปแล้ว MySQL จึงลบ Event ทิ้งทันที (มีคำเตือน <code>Event execution time is in the past</code>) ให้ตรวจเวลาเทียบกับ <code>SELECT NOW()</code></li>
                                <li><strong><code>extension "pg_cron" is not available</code> / <code>can only be loaded via shared_preload_libraries</code></strong> — ใช้ Image ที่ติดตั้ง pg_cron และมี <code>shared_preload_libraries=pg_cron</code> ตามไฟล์ docker-compose ของ Lab</li>
                                <li><strong>Run SQL ในหน้าเว็บให้ผลไม่ตรงกับคำอธิบาย</strong> — Trigger จากตัวอย่างก่อนหน้ายังทำงานอยู่ หรือรันข้ามลำดับ ให้กด "↺ คืนค่าฐานข้อมูลตัวอย่าง" แล้วรันใหม่ตามลำดับ</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล (Assignment)</h3>
                <p><strong>ใบงานที่ 5: พัฒนา Trigger และ Event สำหรับระบบทะเบียนวิทยาลัย</strong></p>
                <br>
                <p><strong>สถานการณ์:</strong> ผู้ตรวจสอบภายในต้องการให้ระบบทะเบียนเก็บร่องรอยการเปลี่ยนแปลงข้อมูลสำคัญ และดูแลข้อมูลเก่าได้เองโดยไม่ต้องมีเจ้าหน้าที่มาสั่งงานทุกวัน</p>
                <p><strong>คำสั่ง:</strong> เขียนคำสั่ง SQL ลงไฟล์ <code class="inline-code">assignment5.sql</code> ทดสอบด้วย Run SQL ในหน้าเว็บ (PostgreSQL)</p>
                <ul style="margin-left: 20px;">
                    <li><strong>Trigger 1: บันทึกประวัติการเปลี่ยนสถานะ</strong> สร้างตาราง <code class="inline-code">status_log</code> (รหัสนักศึกษา สถานะเดิม สถานะใหม่ ผู้แก้ไข เวลา) และ AFTER UPDATE Trigger บนตาราง students ที่บันทึก <strong>เฉพาะเมื่อสถานะเปลี่ยนจริง</strong> (ใช้ UPDATE OF และ WHEN)</li>
                    <li><strong>Trigger 2: ตรวจกฎก่อนบันทึก</strong> BEFORE INSERT Trigger บนตาราง enrollments ที่ปฏิเสธการลงทะเบียนของนักศึกษาที่สถานะไม่ใช่ "กำลังศึกษา" พร้อมข้อความที่ระบุรหัสและสถานะ</li>
                    <li><strong>Trigger 3: เก็บสำเนาก่อนลบ</strong> สร้างตาราง <code class="inline-code">enrollments_deleted</code> และ BEFORE หรือ AFTER DELETE Trigger ที่คัดลอกแถวที่ถูกลบ (ใช้ OLD) พร้อมผู้ลบและเวลา</li>
                    <li><strong>Trigger 4: ปรับข้อมูลให้เรียบร้อย</strong> BEFORE INSERT OR UPDATE Trigger บนตาราง subjects ที่แปลง subject_id เป็นตัวพิมพ์ใหญ่และตัดช่องว่างของชื่อวิชา</li>
                    <li><strong>งานตามเวลา:</strong> เขียน Procedure <code class="inline-code">sp_purge_score_log(p_keep_days)</code> ลบประวัติที่เก่ากว่าจำนวนวันที่กำหนด (ระวัง Trigger ป้องกันการลบในตัวอย่างที่ 15 และอธิบายว่าจะจัดการอย่างไร) แล้วเขียนคำสั่ง <code class="inline-code">CREATE EVENT</code> ของ MySQL ที่เรียก Procedure นี้ทุกวันอาทิตย์เวลา 03:00 น.</li>
                    <li>เขียน Trigger 1 และ Trigger 2 เป็นไวยากรณ์ <strong>MySQL</strong> ลงไฟล์ <code class="inline-code">assignment5-mysql.sql</code> แล้วทดสอบใน Trigger Lab พร้อมสร้าง Event ที่ทำงานทุก 10 วินาทีเพื่อบันทึกจำนวนนักศึกษาแต่ละสถานะลงตารางสรุป แล้วแสดงหลักฐานว่า Event ทำงานอย่างน้อย 3 รอบ</li>
                    <li>(ท้าทาย) สร้าง Trigger ที่คำนวณ <code class="inline-code">students.gpa</code> ใหม่ทุกครั้งที่คะแนนใน enrollments เปลี่ยน (ใช้ <code class="inline-code">fn_grade</code> จากหน่วยที่ 4) หรือสร้าง INSTEAD OF INSERT Trigger ให้เพิ่มข้อมูลผ่าน View <code class="inline-code">v_score_sheet</code> ได้</li>
                    <li>ตอบคำถามท้ายใบงาน: (1) งานแบบใดควรใช้ Trigger แบบใดควรใช้ Stored Procedure และแบบใดควรใช้ Event ยกตัวอย่างอย่างละ 1 งาน (2) เหตุใดจึงกล่าวว่า Trigger "อันตราย" และมีวิธีลดความเสี่ยงอย่างไร (3) ถ้าเซิร์ฟเวอร์ฐานข้อมูลปิดไปตอน 01:00-04:00 น. Event ที่ตั้งไว้ 02:00 น. จะเกิดอะไรขึ้น และควรออกแบบงานอย่างไรให้ไม่เสียหาย</li>
                </ul>
                <p>ส่งไฟล์ <code class="inline-code">assignment5.sql</code>, <code class="inline-code">assignment5-mysql.sql</code> พร้อมภาพหน้าจอผลการทดสอบ <strong>ทั้งกรณีที่ Trigger ทำงานปกติและกรณีที่ปฏิเสธ</strong> และคำตอบเป็นไฟล์ PDF</p>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• Trigger บันทึกประวัติและเก็บสำเนาก่อนลบทำงานถูกต้อง ใช้ OLD / NEW และเงื่อนไขได้เหมาะสม (1.5 คะแนน)</li>
                    <li>• Trigger ตรวจกฎและปรับข้อมูลทำงานถูกต้อง มีข้อความผิดพลาดที่ชัดเจน และทดสอบด้วยคำสั่งหลายแถว (1 คะแนน)</li>
                    <li>• Procedure และ Event ตั้งเวลาได้ถูกต้อง พร้อมหลักฐานการทำงานตามรอบ (1 คะแนน)</li>
                    <li>• เขียนและทดสอบ Trigger ใน MySQL ได้ และอธิบายความแตกต่างของไวยากรณ์ (1 คะแนน)</li>
                    <li>• ตอบคำถามท้ายใบงาน ความเป็นระเบียบของไฟล์ คอมเมนต์อธิบายคำสั่ง และความตรงต่อเวลา (0.5 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script type="text/plain" id="sql-seed">
-- ฐานข้อมูลตัวอย่าง: วิทยาลัยเทคโนโลยีฐานข้อมูลพรชัยอุปถัมภ์ (ใช้ทั้งหน่วยที่ 5)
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

-- ตารางบันทึกประวัติการแก้ไขคะแนน (Trigger เป็นผู้บันทึกให้อัตโนมัติ)
CREATE TABLE score_log (
  log_id     INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  student_id VARCHAR(10) NOT NULL,
  subject_id VARCHAR(10) NOT NULL,
  old_score  INT,
  new_score  INT,
  changed_by VARCHAR(30) NOT NULL,
  changed_at TIMESTAMP NOT NULL DEFAULT now()
);

-- จำนวนที่นั่งของแต่ละรายวิชา (Trigger เป็นผู้ปรับค่า enrolled ให้ตรงกับการลงทะเบียน)
CREATE TABLE subject_seats (
  subject_id VARCHAR(10) PRIMARY KEY REFERENCES subjects(subject_id),
  max_seats  INT NOT NULL,
  enrolled   INT NOT NULL DEFAULT 0
);
INSERT INTO subject_seats VALUES
  ('DB301', 6, 5), ('WEB302', 40, 3), ('ACC201', 40, 2), ('ELE210', 40, 2);

-- ประวัติการเข้าสู่ระบบ (ใช้กับเรื่อง Event: งานลบข้อมูลเก่าตามเวลา)
CREATE TABLE login_log (
  log_id   INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  username VARCHAR(30) NOT NULL,
  login_at TIMESTAMP NOT NULL
);
INSERT INTO login_log (username, login_at) VALUES
  ('6701', now() - INTERVAL '400 days'), ('6702', now() - INTERVAL '250 days'),
  ('6704', now() - INTERVAL '120 days'), ('6701', now() - INTERVAL '95 days'),
  ('6706', now() - INTERVAL '60 days'),  ('6702', now() - INTERVAL '20 days'),
  ('6707', now() - INTERVAL '3 days'),   ('6701', now() - INTERVAL '2 hours');
    </script>
    <script>
    // ตัวจำลองเส้นทางของคำสั่ง UPDATE ผ่าน Trigger (เรื่องที่ 5.3)
    (function () {
      const sim = document.getElementById("tg-sim");
      if (!sim) return;
      const steps = [...sim.querySelectorAll(".tg-step")];
      const buttons = sim.querySelectorAll("button[data-case]");
      const get = (k) => sim.querySelector('[data-tg="' + k + '"]');
      const sleep = (ms) => new Promise((r) => setTimeout(r, ms));
      // failAt = ขั้นที่ผิดพลาด (-1 = ไม่ผิดพลาด)
      const cases = {
        ok:     { failAt: -1, start: 48, value: 52,  msg: "✔ สำเร็จ: คะแนนเป็น 52 และมีประวัติ 48 → 52" },
        before: { failAt: 0,  start: 90, value: 100, msg: "✖ BEFORE Trigger ปฏิเสธ: นักศึกษาสำเร็จการศึกษาแล้ว — ไม่มีอะไรถูกเขียน" },
        check:  { failAt: 1,  start: 48, value: 150, msg: "✖ ผิด CHECK (0-100): BEFORE ผ่านแล้ว แต่แถวยังไม่ถูกเขียน และ AFTER ไม่ได้ทำงาน" },
        after:  { failAt: 3,  start: 48, value: 52,  msg: "✖ AFTER Trigger ผิดพลาด: แถวที่เขียนไปแล้วในขั้น ③ ถูกยกเลิก คะแนนกลับเป็น 48" },
      };
      async function run(name) {
        const c = cases[name];
        buttons.forEach((b) => (b.disabled = true));
        steps.forEach((s) => (s.className = "tg-step"));
        let log = 0;
        get("score").textContent = c.start;
        get("log").textContent = log;
        get("msg").style.color = "#475569";
        get("msg").textContent = "UPDATE enrollments SET score = " + c.value + " ...";
        await sleep(600);
        for (let i = 0; i < steps.length; i++) {
          steps[i].classList.add("run");
          await sleep(650);
          steps[i].classList.remove("run");
          if (i === c.failAt) {
            steps[i].classList.add("fail");
            await sleep(500);
            // ยกเลิกทุกขั้นที่ทำไปแล้ว
            for (let j = i - 1; j >= 0; j--) { steps[j].className = "tg-step undo"; await sleep(250); }
            get("score").textContent = c.start;
            get("log").textContent = 0;
            get("msg").style.color = "#b91c1c";
            get("msg").textContent = c.msg + " (ROLLBACK)";
            buttons.forEach((b) => (b.disabled = false));
            return;
          }
          steps[i].classList.add("pass");
          if (i === 2) get("score").textContent = c.value;
          if (i === 3) get("log").textContent = ++log;
        }
        get("msg").style.color = "#15803d";
        get("msg").textContent = c.msg;
        buttons.forEach((b) => (b.disabled = false));
      }
      buttons.forEach((b) => b.addEventListener("click", () => run(b.dataset.case)));
    })();

    // ตัวจำลอง Event Scheduler (เรื่องที่ 5.9): เวลา 1 ชั่วโมงในตัวจำลอง = 0.35 วินาที
    (function () {
      const sim = document.getElementById("ev-sim");
      if (!sim) return;
      const q = (s) => sim.querySelector(s);
      const btnStart = q('[data-ev="start"]'), btnToggle = q('[data-ev="toggle"]'), btnReset = q('[data-ev="reset"]');
      const clock = q('[data-ev="clock"]'), logBox = q('[data-ev="log"]');
      const TOTAL_HOURS = 48, TICK = 350;
      let hour, on, timer, counts, onceDone, lines, rows;
      const pad = (n) => String(n).padStart(2, "0");
      const label = (h) => "วันที่ " + (Math.floor(h / 24) + 1) + " " + pad(h % 24) + ":00";
      function log(text) {
        lines.push(label(hour) + "  " + text);
        logBox.textContent = lines.join("\n");
        logBox.scrollTop = logBox.scrollHeight;
      }
      function fire(key, text) {
        counts[key]++;
        q('[data-count="' + key + '"]').textContent = counts[key] + " ครั้ง";
        const row = q('[data-row="' + key + '"]');
        row.classList.add("fire");
        setTimeout(() => row.classList.remove("fire"), TICK - 60);
        log(text);
      }
      function render() {
        clock.textContent = label(hour);
        btnToggle.textContent = "event_scheduler = " + (on ? "ON" : "OFF");
        btnToggle.style.background = on ? "#16a34a" : "#dc2626";
      }
      function tick() {
        if (on) {
          fire("snap", "ev_snapshot_stats → บันทึกสถิติ (รอบที่ " + (counts.snap + 1) + ")");
          if (hour % 24 === 2) {
            fire("purge", "ev_purge_login_log → CALL sp_purge_login_log(90) ลบ " + rows + " แถว");
            rows = 0;
          }
          if (hour === 8 && !onceDone) {
            onceDone = true;
            fire("once", "ev_open_enroll → เปิดระบบลงทะเบียน (Event ถูกลบหลังทำเสร็จ)");
            q('[data-status="once"]').textContent = "ถูกลบแล้ว";
            q('[data-row="once"]').classList.add("gone");
          }
        } else if (hour % 24 === 2 || (hour === 8 && !onceDone)) {
          log("✖ ถึงเวลาแล้ว แต่ event_scheduler = OFF จึงไม่มีอะไรทำงาน (ไม่ทำย้อนหลัง)");
        }
        hour++;
        if (hour % 24 === 0) rows += 2; // วันใหม่มีประวัติที่อายุเกิน 90 วันเพิ่ม
        render();
        if (hour >= TOTAL_HOURS) {
          clearInterval(timer); timer = null;
          btnStart.disabled = true;
          lines.push("— ครบ 2 วัน: snapshot " + counts.snap + " ครั้ง, purge " + counts.purge + " ครั้ง, open_enroll " + counts.once + " ครั้ง —");
          logBox.textContent = lines.join("\n");
          logBox.scrollTop = logBox.scrollHeight;
        }
      }
      function reset() {
        if (timer) clearInterval(timer);
        timer = null; hour = 0; on = true; onceDone = false; rows = 4;
        counts = { snap: 0, purge: 0, once: 0 }; lines = [];
        ["snap", "purge", "once"].forEach((k) => {
          q('[data-count="' + k + '"]').textContent = "0 ครั้ง";
          q('[data-status="' + k + '"]').textContent = "ENABLED";
          q('[data-row="' + k + '"]').className = "";
        });
        logBox.textContent = "(บันทึกการทำงานจะแสดงที่นี่)";
        btnStart.disabled = false;
        btnStart.textContent = "▶ เริ่มเดินเวลา";
        render();
      }
      btnStart.addEventListener("click", () => {
        if (timer) { clearInterval(timer); timer = null; btnStart.textContent = "▶ เดินเวลาต่อ"; return; }
        timer = setInterval(tick, TICK);
        btnStart.textContent = "⏸ หยุดเวลา";
      });
      btnToggle.addEventListener("click", () => {
        on = !on;
        lines.push(label(hour) + "  SET GLOBAL event_scheduler = " + (on ? "ON" : "OFF"));
        logBox.textContent = lines.join("\n");
        logBox.scrollTop = logBox.scrollHeight;
        render();
      });
      btnReset.addEventListener("click", reset);
      reset();
    })();
    </script>
    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/sql-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/sql-runner.js"); ?>"></script>
</body>

</html>
