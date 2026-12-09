<?php
$base_dir = "../"; // ถอยกลับ 1 ชั้นเพื่อไปหาโฟลเดอร์หลัก
$active_nav = "database"; // เปิดสถานะเมนูที่วิชา เทคโนโลยีการจัดการฐานข้อมูล
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 6: การจัดการทรานแซกชันและการควบคุมความถูกต้องของข้อมูล</title>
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
        /* ตัวจำลองของหน่วยที่ 6: การโอนเงิน (6.1) และ Transaction 2 ตัวทำงานพร้อมกัน (6.6) */
        .sim-box { border: 2px solid #0f172a; border-radius: 10px; padding: 14px 18px; background: #f8fafc; margin: 15px 0; }
        .sim-note { font-size: 0.88rem; color: #475569; }
        .sim-controls { display: flex; flex-wrap: wrap; gap: 8px; margin: 10px 0; align-items: center; }
        .sim-controls button { border: 0; border-radius: 6px; padding: 7px 12px; font-family: inherit; font-size: 0.86rem; font-weight: 700; color: #fff; background: #0f172a; cursor: pointer; }
        .sim-controls button.ok { background: #16a34a; } .sim-controls button.bad { background: #dc2626; }
        .sim-controls button.pick { background: #fff; color: #0f172a; border: 2px solid #94a3b8; }
        .sim-controls button.pick.on { background: #0f172a; color: #fff; border-color: #0f172a; }
        .sim-controls button:disabled { opacity: 0.5; cursor: not-allowed; }
        .tg-steps { display: grid; grid-template-columns: repeat(4, 1fr); gap: 6px; margin: 12px 0; }
        .tg-step { background: #fff; border: 2px solid #cbd5e1; border-radius: 8px; padding: 8px 6px; text-align: center; font-size: 0.8rem; font-weight: 700; color: #64748b; min-height: 64px; }
        .tg-step small { display: block; font-weight: 400; font-size: 0.72rem; margin-top: 3px; }
        .tg-step.run { border-color: #ea580c; background: #fff7ed; color: #9a3412; }
        .tg-step.pass { border-color: #16a34a; background: #f0fdf4; color: #14532d; }
        .tg-step.fail { border-color: #dc2626; background: #fef2f2; color: #991b1b; }
        .tg-step.undo { border-color: #94a3b8; background: #f1f5f9; color: #64748b; text-decoration: line-through; }
        .tg-state { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; font-size: 0.88rem; }
        .tg-state div { background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 8px 12px; }
        .tg-msg { margin-top: 10px; font-size: 0.9rem; font-weight: 700; min-height: 1.4em; }
        .cc-table { width: 100%; border-collapse: collapse; font-size: 0.84rem; margin: 10px 0; background: #fff; table-layout: fixed; }
        .cc-table th, .cc-table td { border: 1px solid #cbd5e1; padding: 6px 10px; text-align: left; vertical-align: top; }
        .cc-table th.a { background: #1e3a8a; color: #fff; } .cc-table th.b { background: #9a3412; color: #fff; }
        .cc-table th.n { background: #e2e8f0; width: 44px; text-align: center; } .cc-table td.n { text-align: center; color: #64748b; }
        .cc-table code { font-family: Consolas, "Courier New", monospace; font-size: 0.8rem; display: block; overflow-wrap: anywhere; }
        .cc-table .res { display: block; margin-top: 3px; color: #14532d; font-weight: 700; }
        .cc-table td.bad { background: #fef2f2; } .cc-table td.bad .res { color: #b91c1c; }
        .cc-table td.wait { background: #fffbeb; } .cc-table td.wait .res { color: #b45309; }
        .cc-table td.good { background: #f0fdf4; }
        .cc-verdict { font-size: 0.92rem; font-weight: 700; min-height: 1.5em; }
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
            <h2>หน่วยที่ 6: การจัดการทรานแซกชันและการควบคุมความถูกต้องของข้อมูล</h2>
            <p>สัปดาห์ที่ 9-10 | เวลาเรียน 10 ชั่วโมง (ทฤษฎี 2 ชม. ปฏิบัติ 8 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p>
                        <strong>ทรานแซกชัน (Transaction)</strong> คือกลุ่มของคำสั่ง SQL ที่ฐานข้อมูลถือเป็น <strong>งานชิ้นเดียว</strong> ต้องสำเร็จทั้งหมด (<code class="inline-code">COMMIT</code>) หรือยกเลิกทั้งหมด (<code class="inline-code">ROLLBACK</code>) ไม่มีสภาพครึ่ง ๆ กลาง ๆ เช่น การโอนเงินที่หักเงินผู้โอนแล้วต้องเพิ่มเงินผู้รับเสมอ ฐานข้อมูลรับประกันด้วยคุณสมบัติ <strong>ACID</strong> (Atomicity, Consistency, Isolation, Durability) และเมื่อมีผู้ใช้จำนวนมากทำงาน <strong>พร้อมกัน</strong> ฐานข้อมูลใช้ <strong>Isolation Level</strong> และ <strong>Lock</strong> ป้องกันไม่ให้ Transaction รบกวนกันจนข้อมูลผิด เช่น ที่นั่งสุดท้ายถูกจอง 2 คน หรือการแก้ไขของคนหนึ่งหายไป
                    </p>
                    <p>
                        หน่วยนี้ฝึกคำสั่ง <code class="inline-code">BEGIN</code>, <code class="inline-code">COMMIT</code>, <code class="inline-code">ROLLBACK</code>, <code class="inline-code">SAVEPOINT</code> ได้ทันทีในหน้าเว็บด้วย <strong>PostgreSQL ตัวจริงที่ทำงานในเบราว์เซอร์</strong> (กด ▶ Run SQL) มีภาพและตัวจำลองแสดงปัญหาเมื่อ 2 Transaction ทำงานพร้อมกันทีละขั้น จากนั้นทดลองจริงด้วย Docker โดยใช้ <strong>ผู้ใช้ 2 คนพร้อมกัน</strong> ให้เห็นการรอ Lock, ระดับ Isolation ทั้ง 4 ระดับ, Lost Update และ Deadlock ใน MySQL และ PostgreSQL พร้อมโปรแกรม PHP ที่โอนเงินด้วย Transaction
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
                        <td>1. อธิบายความหมายของ Transaction คุณสมบัติ ACID และคำสั่งควบคุมทรานแซกชันได้<br>2. อธิบายปัญหาที่เกิดจากการทำงานพร้อมกัน (Dirty Read, Non-repeatable Read, Phantom Read, Lost Update) ได้<br>3. อธิบายระดับ Isolation Level การทำงานของ Lock และสาเหตุของ Deadlock ได้</td>
                    </tr>
                    <tr>
                        <td><strong>ด้านทักษะ (Practice - P)</strong></td>
                        <td>1. เขียนคำสั่งควบคุมทรานแซกชันด้วย COMMIT, ROLLBACK และ SAVEPOINT ได้<br>2. กำหนดระดับ Isolation Level และใช้ SELECT ... FOR UPDATE เพื่อป้องกันปัญหาการทำงานพร้อมกันได้<br>3. ทดสอบการทำงานของ 2 Transaction พร้อมกัน และวิเคราะห์สาเหตุของ Deadlock ได้<br>4. เขียนโปรแกรมที่ใช้ Transaction และรับมือกับข้อผิดพลาดได้</td>
                    </tr>
                    <tr>
                        <td><strong>ด้านเจตคติ (Attitude - A)</strong></td>
                        <td>1. ตระหนักถึงความสำคัญของการควบคุมทรานแซกชันในระบบที่มีผู้ใช้งานพร้อมกันจำนวนมาก<br>2. ทำงานด้วยความรอบคอบ ทดสอบทั้งกรณีสำเร็จ กรณีผิดพลาด และกรณีที่มีผู้ใช้พร้อมกัน ก่อนนำไปใช้กับข้อมูลจริง</td>
                    </tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 6</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#sample-db">ฐานข้อมูลตัวอย่างและวิธีใช้ Run SQL</a></li>
                    <li><a href="#topic-6-1">เรื่องที่ 6.1: Transaction คืออะไร และทำไมต้องมี</a></li>
                    <li><a href="#topic-6-2">เรื่องที่ 6.2: คำสั่ง BEGIN, COMMIT และ ROLLBACK</a></li>
                    <li><a href="#topic-6-3">เรื่องที่ 6.3: คุณสมบัติ ACID</a></li>
                    <li><a href="#topic-6-4">เรื่องที่ 6.4: SAVEPOINT: การย้อนกลับบางส่วน</a></li>
                    <li><a href="#topic-6-5">เรื่องที่ 6.5: Transaction กับคำสั่ง DDL, Stored Procedure และโปรแกรม</a></li>
                    <li><a href="#topic-6-6">เรื่องที่ 6.6: ปัญหาเมื่อ Transaction ทำงานพร้อมกัน (Concurrency)</a></li>
                    <li><a href="#topic-6-7">เรื่องที่ 6.7: ระดับ Isolation Level และ MVCC</a></li>
                    <li><a href="#topic-6-8">เรื่องที่ 6.8: Lock, SELECT ... FOR UPDATE และ Deadlock</a></li>
                    <li><a href="#topic-6-9">เรื่องที่ 6.9: เปรียบเทียบ Transaction ในระบบฐานข้อมูลต่าง ๆ</a></li>
                    <li><a href="#playground">SQL Playground: ทดลองเขียนเอง</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: Transaction Lab — ผู้ใช้ 2 คนพร้อมกันใน MySQL, PostgreSQL, SQL Server และโปรแกรม PHP ด้วย Docker (9 ขั้นตอน)</a></li>
                </ul>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="sample-db">
                <h3>🧪 ฐานข้อมูลตัวอย่างและวิธีใช้ Run SQL</h3>
                <p>หน่วยนี้ใช้ฐานข้อมูล <strong>"วิทยาลัยเทคโนโลยีฐานข้อมูลพรชัยอุปถัมภ์"</strong> ชุดเดียวกับหน่วยที่ 3-5 (5 ตาราง) และเพิ่มอีก 3 ตารางสำหรับระบบ <strong>กระเป๋าเงินอิเล็กทรอนิกส์ของสหกรณ์วิทยาลัย</strong> และการจองที่นั่ง คลิกชื่อตารางเพื่อดูข้อมูล:</p>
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
                    <summary><strong>▦ wallets</strong> — กระเป๋าเงินของนักศึกษา (4 แถว ยอดรวม 1,750 บาท) <strong>ยอดเงินห้ามติดลบ</strong></summary>
                    <div class="table-scroll"><table class="grading-table">
                        <tr><th>student_id</th><th>balance</th><th>version</th></tr>
                        <tr><td>6701</td><td>1000.00</td><td>1</td></tr>
                        <tr><td>6702</td><td>500.00</td><td>1</td></tr>
                        <tr><td>6703</td><td>200.00</td><td>1</td></tr>
                        <tr><td>6704</td><td>50.00</td><td>1</td></tr>
                    </table></div>
                    <p style="font-size:0.88rem; color:#475569;">มีเงื่อนไข <code class="inline-code">CHECK (balance &gt;= 0)</code> ส่วนคอลัมน์ version ใช้ในเรื่องที่ 6.8 (Optimistic Locking)</p>
                </details>
                <details class="sample-table">
                    <summary><strong>▦ wallet_tx</strong> — รายการโอนเงิน (เริ่มต้นไม่มีข้อมูล) ผู้โอนและผู้รับต้องมีกระเป๋าเงินจริง</summary>
                    <div class="table-scroll"><table class="grading-table">
                        <tr><th>tx_id</th><th>from_id</th><th>to_id</th><th>amount</th><th>created_at</th></tr>
                        <tr><td colspan="5" style="text-align:center; color:#64748b;">(ยังไม่มีข้อมูล) from_id และ to_id เป็น FOREIGN KEY ไปยัง wallets และ amount ต้องมากกว่า 0</td></tr>
                    </table></div>
                </details>
                <details class="sample-table">
                    <summary><strong>▦ subject_seats</strong> — จำนวนที่นั่งของแต่ละรายวิชา (4 แถว)</summary>
                    <div class="table-scroll"><table class="grading-table">
                        <tr><th>subject_id</th><th>max_seats (รับได้)</th><th>enrolled (ลงทะเบียนแล้ว)</th></tr>
                        <tr><td>DB301</td><td>6</td><td>5</td></tr>
                        <tr><td>WEB302</td><td>40</td><td>3</td></tr>
                        <tr><td>ACC201</td><td>40</td><td>2</td></tr>
                        <tr><td>ELE210</td><td>40</td><td>2</td></tr>
                    </table></div>
                </details>
                <div id="sql-db-panel">
                    <strong>▶ วิธีใช้: กด Run SQL ได้ทันทีในหน้าเว็บ (เหมือน W3Schools "Try it Yourself")</strong>
                    <ul style="margin: 8px 0 8px 20px; line-height: 1.8;">
                        <li>กล่องโค้ดที่มีปุ่ม <strong style="color:#16a34a;">▶ Run SQL</strong> รันด้วย <strong>PostgreSQL 18 ตัวจริง</strong> ที่ทำงานในเบราว์เซอร์ (PGlite) ไม่ต้องติดตั้งอะไร การกดครั้งแรกจะดาวน์โหลดประมาณ 5 MB</li>
                        <li><strong>คลิกแก้ไขโค้ดในกล่องได้</strong> รันหลายคำสั่งได้โดยคั่นด้วย <code class="inline-code">;</code> ถ้าคำสั่งใดผิดจะหยุดที่คำสั่งนั้นและแจ้ง Error พร้อมรหัส SQLSTATE</li>
                        <li>ทุกกล่องใช้ <strong>ฐานข้อมูลและการเชื่อมต่อเดียวกัน</strong> ถ้ากล่องใดสั่ง <code class="inline-code">BEGIN</code> แล้วยังไม่ <code class="inline-code">COMMIT</code> / <code class="inline-code">ROLLBACK</code> <strong>Transaction จะเปิดค้างต่อไปยังกล่องถัดไป</strong> ท้ายผลลัพธ์จะแสดงสถานะ <strong style="color:#92400e;">🔓 Transaction ยังเปิดอยู่</strong> หรือ <strong style="color:#991b1b;">⛔ Transaction อยู่ในสถานะผิดพลาด</strong> และแสดงในกรอบ "ฐานข้อมูลของคุณ" ด้วย</li>
                        <li>จึงต้องรันตัวอย่าง <strong>ตามลำดับ</strong> ถ้าติดสถานะ ⛔ ให้รันคำสั่ง <code class="inline-code">ROLLBACK;</code> ในกล่องใดก็ได้ หรือกด "↺ คืนค่าฐานข้อมูลตัวอย่าง"</li>
                        <li>หน้าเว็บมี <strong>การเชื่อมต่อเดียว (ผู้ใช้คนเดียว)</strong> จึงทดลองเรื่องผู้ใช้หลายคนพร้อมกัน (6.6-6.8) ไม่ได้ ส่วนนั้นใช้ตัวจำลองในหน้าเว็บ และทดลองของจริงใน Docker ท้ายหน่วย</li>
                    </ul>
                    <button type="button" data-sql-open>เปิดฐานข้อมูล</button>
                    <button type="button" data-sql-reset>↺ คืนค่าฐานข้อมูลตัวอย่าง</button>
                    <span class="sql-db-status" style="font-size:0.9rem;"></span>
                    <div style="font-size:0.85rem; margin-top:8px;"><strong>ฐานข้อมูลของคุณ:</strong> ▦ = ตาราง, <span style="color:#15803d;">👁 = View</span>, <span style="color:#1d4ed8;">ƒ = Function</span>, <span style="color:#c2410c;">⚙ = Procedure</span>, <span style="color:#92400e;">🔓 / ⛔ = สถานะ Transaction</span> (ชี้ที่ชื่อเพื่อดูรายละเอียด)</div>
                    <div class="sql-db-list"></div>
                </div>
                <p>ทดลองกด Run เพื่อดูยอดเงินในกระเป๋าและยอดรวมของทั้งระบบ (ยอดรวมต้องเป็น 1,750 บาทเสมอ เพราะการโอนเงินไม่ได้ทำให้เงินเพิ่มหรือหาย):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT w.student_id, s.first_name, w.balance
FROM wallets AS w
JOIN students AS s ON s.student_id = w.student_id
ORDER BY w.student_id;

SELECT SUM(balance) AS total FROM wallets;</pre>
</div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <!-- ===================== 6.1 ===================== -->
                <h4 class="topic-title" id="topic-6-1">เรื่องที่ 6.1: Transaction คืออะไร และทำไมต้องมี</h4>
                <p>
                    งานจริงเกือบทุกอย่างประกอบด้วย <strong>หลายคำสั่งที่ต้องไปด้วยกัน</strong> การโอนเงิน 300 บาทต้อง (1) หักเงินผู้โอน (2) เพิ่มเงินผู้รับ และ (3) บันทึกรายการโอน ถ้าทำได้เพียงบางขั้นแล้วเกิดขัดข้อง ข้อมูลจะผิดทันที ดังรูปที่ 6.1 <strong>Transaction</strong> (ทรานแซกชัน) คือการบอกฐานข้อมูลว่า "คำสั่งกลุ่มนี้คืองานเดียวกัน" ฐานข้อมูลจะรับประกันว่างานนั้น <strong>เกิดขึ้นทั้งหมด หรือไม่เกิดขึ้นเลย</strong>
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit6-concept.svg" alt="แผนภาพเปรียบเทียบการโอนเงิน 300 บาท แบบไม่ใช้ Transaction ซึ่งเมื่อขัดข้องหลังหักเงิน เงินจะหายไป 300 บาท กับแบบใช้ Transaction ที่มัดคำสั่งหักเงิน เพิ่มเงิน และบันทึกรายการเป็นงานเดียว จบด้วย COMMIT หรือ ROLLBACK" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 6.1:</strong> การโอนเงินแบบไม่ใช้ Transaction และแบบใช้ Transaction
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p><strong>ตัวอย่างที่ 1</strong> ปัญหาเมื่อไม่ใช้ Transaction: โอนเงิน 300 บาทจาก 6701 ไปยังรหัส 6799 ซึ่ง <strong>ไม่มีกระเป๋าเงิน</strong> คำสั่งแรก (หักเงิน) สำเร็จและถูกบันทึกทันที แต่คำสั่งที่สองผิดพลาด:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>UPDATE wallets SET balance = balance - 300 WHERE student_id = '6701';
INSERT INTO wallet_tx (from_id, to_id, amount) VALUES ('6701', '6799', 300);
UPDATE wallets SET balance = balance + 300 WHERE student_id = '6799';</pre>
</div>
                <p><strong>ตัวอย่างที่ 2</strong> ตรวจความเสียหาย: 6701 ถูกหักเงินไปแล้ว ยอดรวมของระบบเหลือ 1,450 บาท <strong>เงิน 300 บาทหายไป</strong> โดยไม่มีผู้รับและไม่มีรายการโอน ต้องแก้ไขด้วยมือ (คำสั่งสุดท้ายคืนเงินให้ เพื่อใช้ในตัวอย่างถัดไป):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT student_id, balance FROM wallets ORDER BY student_id;
SELECT SUM(balance) AS total FROM wallets;

UPDATE wallets SET balance = balance + 300 WHERE student_id = '6701';   -- แก้ไขด้วยมือ</pre>
</div>

                <div class="sim-box" id="tx-sim">
                    <strong>🎬 ตัวจำลอง: โอนเงิน 300 บาท แล้วเกิดเหตุขัดข้องกลางทาง</strong>
                    <div class="sim-note">เลือกสถานการณ์ แล้วสังเกตยอดเงินของทั้งสองฝ่ายและยอดรวมของระบบ</div>
                    <div class="sim-controls">
                        <button type="button" class="bad" data-case="auto">▶ ไม่ใช้ Transaction + ขัดข้องหลังหักเงิน</button>
                        <button type="button" class="ok" data-case="tx-fail">▶ ใช้ Transaction + ขัดข้องหลังหักเงิน</button>
                        <button type="button" class="ok" data-case="tx-ok">▶ ใช้ Transaction + สำเร็จ</button>
                    </div>
                    <div class="tg-steps">
                        <div class="tg-step" data-step="0">① หักเงิน 6701<small>balance - 300</small></div>
                        <div class="tg-step" data-step="1">② เพิ่มเงิน 6702<small>balance + 300</small></div>
                        <div class="tg-step" data-step="2">③ บันทึกรายการ<small>INSERT wallet_tx</small></div>
                        <div class="tg-step" data-step="3">④ COMMIT<small>ผลถาวร</small></div>
                    </div>
                    <div class="tg-state">
                        <div>กระเป๋า 6701 = <strong data-tx="a">1000</strong></div>
                        <div>กระเป๋า 6702 = <strong data-tx="b">500</strong></div>
                        <div>ยอดรวม 2 กระเป๋า = <strong data-tx="sum">1500</strong></div>
                    </div>
                    <div class="tg-msg" data-tx="msg">เลือกสถานการณ์ด้านบนเพื่อเริ่ม</div>
                </div>

                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="30%">งานที่ต้องใช้ Transaction</th><th>คำสั่งที่ต้องไปด้วยกัน</th></tr>
                    <tr><td>โอนเงิน / ชำระเงิน</td><td>หักเงินผู้จ่าย + เพิ่มเงินผู้รับ + บันทึกรายการ</td></tr>
                    <tr><td>สั่งซื้อสินค้า</td><td>สร้างใบสั่งซื้อ + เพิ่มรายการสินค้าหลายแถว + ตัดสต็อก</td></tr>
                    <tr><td>ลงทะเบียนเรียน</td><td>เพิ่มแถวการลงทะเบียน + เพิ่มตัวนับที่นั่ง + สร้างรายการค่าลงทะเบียน</td></tr>
                    <tr><td>ย้ายข้อมูลไปตารางประวัติ</td><td>คัดลอกไปตารางใหม่ + ลบออกจากตารางเดิม</td></tr>
                    <tr><td>นำเข้าข้อมูลจากไฟล์</td><td>INSERT หลายพันแถว (ผิด 1 แถวควรยกเลิกทั้งไฟล์ เพื่อแก้แล้วนำเข้าใหม่ได้)</td></tr>
                </table>
                <p class="w3-ref">📚 อ่านเพิ่มเติม: <a href="https://www.postgresql.org/docs/18/tutorial-transactions.html" target="_blank" rel="noopener">PostgreSQL 18 — Transactions (Tutorial)</a> · <a href="https://dev.mysql.com/doc/refman/8.4/en/commit.html" target="_blank" rel="noopener">MySQL 8.4 — START TRANSACTION, COMMIT, ROLLBACK</a></p>

                <!-- ===================== 6.2 ===================== -->
                <h4 class="topic-title" id="topic-6-2">เรื่องที่ 6.2: คำสั่ง BEGIN, COMMIT และ ROLLBACK</h4>
                <div class="syntax-box">BEGIN;                    -- เริ่ม Transaction (มาตรฐาน SQL และ MySQL ใช้ START TRANSACTION;)
  คำสั่ง SQL ที่ 1;
  คำสั่ง SQL ที่ 2;
  ...
COMMIT;                   -- ยืนยัน: บันทึกทุกคำสั่งเป็นการถาวร
-- หรือ
ROLLBACK;                 -- ยกเลิก: ย้อนทุกคำสั่งกลับไปเหมือนก่อน BEGIN</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="26%">คำสั่ง</th><th>ความหมาย</th></tr>
                    <tr><td><code class="inline-code">BEGIN</code> / <code class="inline-code">START TRANSACTION</code></td><td>เริ่ม Transaction การเปลี่ยนแปลงต่อจากนี้ยังไม่ถาวร และผู้ใช้คนอื่นยังมองไม่เห็น</td></tr>
                    <tr><td><code class="inline-code">COMMIT</code></td><td>จบ Transaction และบันทึกทุกอย่างเป็นการถาวร หลังจากนี้ย้อนกลับไม่ได้</td></tr>
                    <tr><td><code class="inline-code">ROLLBACK</code></td><td>จบ Transaction และยกเลิกทุกอย่างที่ทำมาตั้งแต่ BEGIN</td></tr>
                    <tr><td><strong>Autocommit</strong></td><td>เมื่อไม่ได้สั่ง BEGIN ฐานข้อมูลจะถือว่า <strong>แต่ละคำสั่งคือ 1 Transaction</strong> และ COMMIT ให้ทันทีที่คำสั่งสำเร็จ (เป็นค่าเริ่มต้นของ MySQL, PostgreSQL และ SQL Server) ตัวอย่างที่ 1 จึงย้อนกลับไม่ได้</td></tr>
                </table>
                <p><strong>ตัวอย่างที่ 3</strong> โอนเงินรายการเดิม แต่ครอบด้วย <code class="inline-code">BEGIN</code>: คำสั่งหักเงินสำเร็จ (ภายใน Transaction เห็นยอด 700) แล้วคำสั่ง INSERT ผิดพลาดเหมือนเดิม:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>BEGIN;
UPDATE wallets SET balance = balance - 300 WHERE student_id = '6701';
SELECT student_id, balance FROM wallets WHERE student_id = '6701';
INSERT INTO wallet_tx (from_id, to_id, amount) VALUES ('6701', '6799', 300);</pre>
</div>
                <div class="observe">🔍 <strong>สังเกตท้ายผลลัพธ์:</strong> ขึ้นสถานะ <strong style="color:#991b1b;">⛔ Transaction อยู่ในสถานะผิดพลาด</strong> ใน PostgreSQL เมื่อคำสั่งใดใน Transaction ผิดพลาด ทั้ง Transaction จะ "เสีย" ทันที และรอให้เราสั่ง ROLLBACK</div>
                <p><strong>ตัวอย่างที่ 4</strong> ลองสั่งคำสั่งอื่นต่อใน Transaction ที่เสียแล้ว: PostgreSQL ปฏิเสธทุกคำสั่ง (แม้แต่ SELECT) ด้วยรหัส <code class="inline-code">25P02</code> เพื่อไม่ให้เราทำงานต่อบนข้อมูลที่ไม่สมบูรณ์โดยไม่รู้ตัว:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT student_id, balance FROM wallets;</pre>
</div>
                <p><strong>ตัวอย่างที่ 5</strong> ปิด Transaction: แม้จะสั่ง <code class="inline-code">COMMIT</code> ฐานข้อมูลก็ทำ <strong>ROLLBACK</strong> ให้แทน เพราะไม่มีทางบันทึก Transaction ที่ผิดพลาดได้ ยอดเงินของ 6701 จึงกลับเป็นค่าเดิม เงินไม่หาย:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>COMMIT;

SELECT student_id, balance FROM wallets ORDER BY student_id;
SELECT SUM(balance) AS total FROM wallets;</pre>
</div>
                <p><strong>ตัวอย่างที่ 6</strong> Transaction ที่สำเร็จ: โอนเงิน 100 บาทจาก 6701 ไป 6702 ทั้ง 3 คำสั่งถูกบันทึกพร้อมกันเมื่อ COMMIT:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>BEGIN;
UPDATE wallets SET balance = balance - 100 WHERE student_id = '6701';
UPDATE wallets SET balance = balance + 100 WHERE student_id = '6702';
INSERT INTO wallet_tx (from_id, to_id, amount) VALUES ('6701', '6702', 100);
COMMIT;

SELECT student_id, balance FROM wallets ORDER BY student_id;
SELECT tx_id, from_id, to_id, amount FROM wallet_tx ORDER BY tx_id;</pre>
</div>
                <div class="try-hint">✏️ <strong>ลองแก้:</strong> ลบบรรทัด <code class="inline-code">COMMIT;</code> ออกแล้วกด Run จะเห็นสถานะ <strong style="color:#92400e;">🔓 Transaction ยังเปิดอยู่</strong> ยอดเงินที่เห็นคือค่าที่ "ยังไม่ถาวร" จากนั้นพิมพ์ <code class="inline-code">ROLLBACK;</code> เพียงคำสั่งเดียวในกล่องแล้วกด Run ยอดเงินจะกลับเป็นค่าก่อนหน้า</div>
                <p><strong>ตัวอย่างที่ 7</strong> ROLLBACK คือปุ่ม "Undo" ของฐานข้อมูล: ลบข้อมูลการลงทะเบียนทั้งหมดโดยไม่มี WHERE ภายใน Transaction แล้วตรวจผลก่อนตัดสินใจ:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>BEGIN;
DELETE FROM enrollments;                                   -- ลืมใส่ WHERE !
SELECT COUNT(*) AS rows_inside_transaction FROM enrollments;
ROLLBACK;

SELECT COUNT(*) AS rows_after_rollback FROM enrollments;</pre>
</div>
                <div class="observe">💡 <strong>นิสัยที่ดีของผู้ดูแลฐานข้อมูล:</strong> ก่อนสั่ง UPDATE หรือ DELETE กับข้อมูลจริงด้วยมือ ให้สั่ง <code class="inline-code">BEGIN;</code> ก่อนเสมอ ตรวจจำนวนแถวที่ได้รับผลและดูข้อมูลให้แน่ใจ แล้วจึง COMMIT ถ้าผิดก็ ROLLBACK (แต่ต้องไม่เปิด Transaction ทิ้งไว้นาน เพราะจะล็อกข้อมูลไม่ให้ผู้อื่นแก้ ดูเรื่องที่ 6.8)</div>
                <p>วงจรทั้งหมดของ Transaction สรุปได้ดังรูปที่ 6.2 (ส่วนล่างของรูปคือ SAVEPOINT ในเรื่องที่ 6.4)</p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit6-lifecycle.svg" alt="แผนภาพวงจรชีวิตของ Transaction เริ่มจาก BEGIN เข้าสู่สถานะกำลังทำงาน จบด้วย COMMIT หรือ ROLLBACK และสถานะ Failed ของ PostgreSQL เมื่อคำสั่งผิดพลาด ส่วนล่างแสดงเส้นเวลาของ SAVEPOINT และ ROLLBACK TO SAVEPOINT" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 6.2:</strong> วงจรชีวิตของ Transaction และการย้อนกลับบางส่วนด้วย SAVEPOINT
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>

                <!-- ===================== 6.3 ===================== -->
                <h4 class="topic-title" id="topic-6-3">เรื่องที่ 6.3: คุณสมบัติ ACID</h4>
                <p>ฐานข้อมูลที่รองรับ Transaction ให้คำสัญญา 4 ข้อ เรียกย่อว่า <strong>ACID</strong> ดังรูปที่ 6.3</p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit6-acid.svg" alt="แผนภาพคุณสมบัติ ACID 4 ข้อ ได้แก่ Atomicity ทำทั้งหมดหรือไม่ทำเลย Consistency ข้อมูลถูกต้องตามกฎเสมอ Isolation ไม่รบกวนกันระหว่างทำงาน และ Durability COMMIT แล้วไม่หาย พร้อมตัวอย่างและกลไกของแต่ละข้อ" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 6.3:</strong> คุณสมบัติ ACID ของ Transaction
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="20%">คุณสมบัติ</th><th>ความหมาย</th><th width="30%">พบในตัวอย่าง</th></tr>
                    <tr><td><strong>A</strong>tomicity<br>(ความเป็นหนึ่งเดียว)</td><td>ทุกคำสั่งใน Transaction สำเร็จทั้งหมด หรือถูกยกเลิกทั้งหมด แม้แต่ <strong>คำสั่งเดียว</strong> ที่แก้หลายแถวก็เช่นกัน</td><td>ตัวอย่างที่ 3-5, 8-9</td></tr>
                    <tr><td><strong>C</strong>onsistency<br>(ความถูกต้องตามกฎ)</td><td>Transaction พาฐานข้อมูลจากสภาพที่ถูกต้องไปสู่สภาพที่ถูกต้องเสมอ ถ้าผลลัพธ์ผิดกฎ (PRIMARY KEY, FOREIGN KEY, CHECK, Trigger) จะถูกปฏิเสธ</td><td>ตัวอย่างที่ 8 (ยอดเงินห้ามติดลบ)</td></tr>
                    <tr><td><strong>I</strong>solation<br>(การแยกจากกัน)</td><td>Transaction ที่ทำงานพร้อมกันไม่เห็นงานที่ยังไม่เสร็จของกันและกัน ผลลัพธ์เหมือนทำทีละ Transaction</td><td>เรื่องที่ 6.6-6.8 และปฏิบัติการ</td></tr>
                    <tr><td><strong>D</strong>urability<br>(ความคงทน)</td><td>เมื่อ COMMIT สำเร็จ ข้อมูลจะไม่หายแม้ไฟดับในวินาทีถัดไป เพราะฐานข้อมูลเขียน <strong>บันทึกการเปลี่ยนแปลง (Log)</strong> ลงดิสก์ก่อนตอบว่าสำเร็จ</td><td>WAL ของ PostgreSQL, Redo Log ของ InnoDB (หน่วยที่ 2)</td></tr>
                </table>
                <p><strong>ตัวอย่างที่ 8</strong> Atomicity ระดับคำสั่ง และ Consistency: หักค่าธรรมเนียม 100 บาทจาก <strong>ทุกกระเป๋า</strong> ด้วยคำสั่งเดียว กระเป๋า 3 ใบแรกมีเงินพอ แต่ 6704 มีเพียง 50 บาท จึงผิดเงื่อนไข CHECK:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>UPDATE wallets SET balance = balance - 100;</pre>
</div>
                <p><strong>ตัวอย่างที่ 9</strong> ตรวจสอบ: ไม่มีกระเป๋าใดถูกหักเงินเลย แม้ 3 ใบแรกจะมีเงินพอ เพราะคำสั่งเดียวคือ 1 Transaction ที่ต้องสำเร็จทั้งหมดหรือไม่ทำเลย:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT student_id, balance FROM wallets ORDER BY student_id;</pre>
</div>
                <div class="observe">🔍 <strong>Durability ทำงานอย่างไร:</strong> ก่อนที่ COMMIT จะตอบว่าสำเร็จ ฐานข้อมูลจะเขียนรายการเปลี่ยนแปลงต่อท้ายไฟล์ Log (PostgreSQL เรียก <strong>Write-Ahead Log: WAL</strong>, InnoDB เรียก <strong>Redo Log</strong>) และสั่งให้ระบบปฏิบัติการบันทึกลงดิสก์จริง ส่วนไฟล์ข้อมูลหลักจะถูกปรับตามทีหลัง ถ้าเซิร์ฟเวอร์ดับ เมื่อเปิดใหม่ฐานข้อมูลจะอ่าน Log เพื่อ "ทำซ้ำ" สิ่งที่ COMMIT แล้ว และ "ยกเลิก" สิ่งที่ยังไม่ COMMIT (Crash Recovery)</div>

                <!-- ===================== 6.4 ===================== -->
                <h4 class="topic-title" id="topic-6-4">เรื่องที่ 6.4: SAVEPOINT: การย้อนกลับบางส่วน</h4>
                <p>
                    บางครั้งไม่ต้องการยกเลิกทั้ง Transaction เมื่อผิดพลาดเพียงขั้นเดียว <strong>SAVEPOINT</strong> คือจุดบันทึกกลางทางที่ย้อนกลับไปหาได้ ดังส่วนล่างของรูปที่ 6.2
                </p>
                <div class="syntax-box">SAVEPOINT ชื่อจุด;                  -- บันทึกจุดย้อนกลับ (มีได้หลายจุด)
ROLLBACK TO SAVEPOINT ชื่อจุด;      -- ยกเลิกทุกอย่างหลังจุดนั้น แต่ Transaction ยังเปิดอยู่
RELEASE SAVEPOINT ชื่อจุด;          -- ลบจุดบันทึก (งานยังอยู่ ไม่ได้ COMMIT)</div>
                <p><strong>ตัวอย่างที่ 10</strong> ลงทะเบียนให้นักศึกษา 6707 จำนวน 2 วิชา: วิชาแรกสำเร็จ จึงบันทึกจุดไว้ แล้ววิชาที่สองพิมพ์รหัสวิชาผิด (XXX999):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>BEGIN;
DELETE FROM enrollments WHERE student_id = '6707' AND subject_id &lt;&gt; 'ELE210';   -- ล้างข้อมูลทดลองเดิม
INSERT INTO enrollments VALUES ('6707', 'DB301', '1/2569', NULL);
SAVEPOINT after_db301;
INSERT INTO enrollments VALUES ('6707', 'XXX999', '1/2569', NULL);</pre>
</div>
                <p><strong>ตัวอย่างที่ 11</strong> Transaction อยู่ในสถานะ ⛔ แต่แทนที่จะ ROLLBACK ทั้งหมด เราย้อนกลับไปที่จุดบันทึก แล้วลงทะเบียนวิชาที่ถูกต้องต่อ:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ROLLBACK TO SAVEPOINT after_db301;
INSERT INTO enrollments VALUES ('6707', 'WEB302', '1/2569', NULL);
COMMIT;

SELECT student_id, subject_id, score FROM enrollments WHERE student_id = '6707' ORDER BY subject_id;</pre>
</div>
                <div class="observe">🔍 <strong>สังเกต:</strong> การลงทะเบียน DB301 ที่ทำก่อนจุดบันทึกยังอยู่ และ Transaction กลับมาใช้งานได้ <code class="inline-code">ROLLBACK TO SAVEPOINT</code> จึงเป็นวิธีเดียวที่ทำงานต่อได้หลังเกิดข้อผิดพลาดใน PostgreSQL โดยไม่เสียงานทั้งหมด</div>
                <p><strong>ตัวอย่างที่ 12</strong> จุดบันทึกหลายจุด: การย้อนกลับไปที่จุด a จะ <strong>ลบจุด b</strong> ที่สร้างหลังจากนั้นไปด้วย การย้อนไปหา b อีกครั้งจึงผิดพลาด:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>BEGIN;
SAVEPOINT a;
UPDATE wallets SET balance = 0 WHERE student_id = '6701';
SAVEPOINT b;
UPDATE wallets SET balance = 0 WHERE student_id = '6702';
ROLLBACK TO SAVEPOINT a;                                   -- ยกเลิกการแก้ทั้ง 6701 และ 6702
SELECT student_id, balance FROM wallets ORDER BY student_id;
ROLLBACK TO SAVEPOINT b;                                   -- จุด b ไม่มีแล้ว</pre>
</div>
                <p><strong>ตัวอย่างที่ 13</strong> ปิด Transaction ที่ค้างอยู่ด้วย ROLLBACK และสังเกตว่าการสั่ง COMMIT หรือ SAVEPOINT เมื่อ <strong>ไม่มี Transaction</strong> จะได้คำเตือนและข้อผิดพลาด:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ROLLBACK;
COMMIT;
SAVEPOINT x;</pre>
</div>

                <!-- ===================== 6.5 ===================== -->
                <h4 class="topic-title" id="topic-6-5">เรื่องที่ 6.5: Transaction กับคำสั่ง DDL, Stored Procedure และโปรแกรม</h4>
                <p>
                    <strong>คำสั่ง DDL ใน Transaction:</strong> PostgreSQL (และ SQL Server) ให้คำสั่งสร้าง แก้ ลบโครงสร้าง (CREATE / ALTER / DROP) อยู่ใน Transaction และ ROLLBACK ได้ <strong>ตัวอย่างที่ 14</strong> ลบตารางและลบคอลัมน์ภายใน Transaction แล้วยกเลิก:
                </p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>BEGIN;
DROP TABLE wallet_tx;
ALTER TABLE wallets DROP COLUMN version;
SELECT * FROM wallets ORDER BY student_id;                 -- ไม่มีคอลัมน์ version แล้ว
ROLLBACK;

SELECT COUNT(*) AS wallet_tx_rows FROM wallet_tx;          -- ตารางกลับมา
SELECT student_id, balance, version FROM wallets ORDER BY student_id;</pre>
</div>
                <div class="observe">⚠️ <strong>MySQL และ Oracle ทำแบบนี้ไม่ได้:</strong> คำสั่ง DDL ทุกคำสั่งจะ <strong>COMMIT Transaction ที่เปิดอยู่ให้เองโดยไม่แจ้ง</strong> (Implicit Commit) และตัวคำสั่ง DDL เองก็ย้อนกลับไม่ได้ จึงห้ามแทรก CREATE / ALTER / DROP / TRUNCATE ไว้กลาง Transaction ใน MySQL (ทดลองในปฏิบัติการขั้นตอนที่ 2)</div>
                <p>
                    <strong>Transaction กับ Stored Procedure:</strong> ควรรวมงานหลายขั้นตอนไว้ใน Procedure เพื่อให้ทุกโปรแกรมทำเหมือนกัน (หน่วยที่ 4) ใน PostgreSQL คำสั่ง <code class="inline-code">CALL</code> 1 ครั้งคือ 1 Transaction ถ้าเกิด EXCEPTION ทุกอย่างที่ Procedure ทำไปจะถูกยกเลิก <strong>ตัวอย่างที่ 15</strong> Procedure โอนเงิน ทดสอบกรณีสำเร็จ แล้วกรณีผู้รับไม่มีกระเป๋าเงิน:
                </p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE OR REPLACE PROCEDURE sp_transfer(p_from VARCHAR, p_to VARCHAR, p_amount NUMERIC)
LANGUAGE plpgsql
AS $$
BEGIN
  IF p_from = p_to THEN
    RAISE EXCEPTION 'โอนเงินให้ตนเองไม่ได้';
  END IF;
  UPDATE wallets SET balance = balance - p_amount WHERE student_id = p_from;
  IF NOT FOUND THEN RAISE EXCEPTION 'ไม่พบกระเป๋าเงินของผู้โอน %', p_from; END IF;
  UPDATE wallets SET balance = balance + p_amount WHERE student_id = p_to;
  IF NOT FOUND THEN RAISE EXCEPTION 'ไม่พบกระเป๋าเงินของผู้รับ %', p_to; END IF;
  INSERT INTO wallet_tx (from_id, to_id, amount) VALUES (p_from, p_to, p_amount);
END;
$$;

CALL sp_transfer('6701', '6703', 150);                     -- สำเร็จ
SELECT student_id, balance FROM wallets ORDER BY student_id;

CALL sp_transfer('6701', '6799', 150);                     -- ผู้รับไม่มีกระเป๋าเงิน</pre>
</div>
                <p><strong>ตัวอย่างที่ 16</strong> ตรวจสอบ: การเรียกครั้งที่สองหักเงิน 6701 ไปแล้วก่อนจะพบว่าไม่มีผู้รับ แต่ยอดเงินไม่เปลี่ยนและยอดรวมยังครบ แล้วทดสอบกรณีเงินไม่พอ ซึ่ง CHECK เป็นผู้ปฏิเสธ:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT student_id, balance FROM wallets ORDER BY student_id;
SELECT SUM(balance) AS total FROM wallets;

CALL sp_transfer('6704', '6701', 5000);</pre>
</div>
                <p><strong>Transaction ในโปรแกรม:</strong> ทุกภาษามีรูปแบบเดียวกัน คือ เริ่ม Transaction → ทำงานในบล็อก try → สำเร็จให้ commit → ผิดพลาดให้ rollback ในบล็อก catch ตัวอย่างภาษา PHP (ฉบับเต็มทดลองในปฏิบัติการขั้นตอนที่ 7):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PHP (PDO)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>$pdo-&gt;beginTransaction();
try {
    $pdo-&gt;prepare('UPDATE wallets SET balance = balance - ? WHERE student_id = ?')-&gt;execute([$amount, $from]);
    $pdo-&gt;prepare('UPDATE wallets SET balance = balance + ? WHERE student_id = ?')-&gt;execute([$amount, $to]);
    $pdo-&gt;prepare('INSERT INTO wallet_tx (from_id, to_id, amount) VALUES (?, ?, ?)')-&gt;execute([$from, $to, $amount]);
    $pdo-&gt;commit();
} catch (Throwable $e) {
    $pdo-&gt;rollBack();      // ผิดพลาดที่ขั้นใดก็ตาม ยกเลิกทั้งหมด
    throw $e;
}</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="34%">หลักการใช้ Transaction ที่ดี</th><th>เหตุผล</th></tr>
                    <tr><td><strong>ทำให้สั้นที่สุด</strong></td><td>ระหว่างเปิด Transaction แถวที่แก้ไขจะถูกล็อก ผู้อื่นต้องรอ ยิ่งนานยิ่งกระทบทั้งระบบ</td></tr>
                    <tr><td><strong>ห้ามรอผู้ใช้ระหว่างเปิด Transaction</strong></td><td>อย่าเปิด Transaction แล้วแสดงหน้าจอให้ผู้ใช้กดยืนยัน ผู้ใช้อาจไปพักเที่ยงทั้งที่ล็อกค้างอยู่</td></tr>
                    <tr><td><strong>ไม่เรียกบริการภายนอกใน Transaction</strong></td><td>การส่งอีเมลหรือเรียก API ช้าและ ROLLBACK ไม่ได้ ให้ทำหลัง COMMIT สำเร็จ</td></tr>
                    <tr><td><strong>จับข้อผิดพลาดและ ROLLBACK เสมอ</strong></td><td>Transaction ที่ค้างโดยไม่มีใครปิดจะล็อกข้อมูลไปจนกว่าการเชื่อมต่อจะหลุด</td></tr>
                    <tr><td><strong>เตรียม "ลองใหม่" สำหรับ Deadlock</strong></td><td>ข้อผิดพลาดจากการชนกันของ Transaction เป็นเรื่องชั่วคราว ทำใหม่แล้วมักสำเร็จ (เรื่องที่ 6.8)</td></tr>
                </table>

                <!-- ===================== 6.6 ===================== -->
                <h4 class="topic-title" id="topic-6-6">เรื่องที่ 6.6: ปัญหาเมื่อ Transaction ทำงานพร้อมกัน (Concurrency)</h4>
                <p>
                    ระบบจริงมีผู้ใช้หลายร้อยคนทำงานพร้อมกัน ถ้าฐานข้อมูลปล่อยให้ทุก Transaction อ่านและเขียนได้อย่างอิสระ จะเกิดปัญหา 4 แบบดังรูปที่ 6.4 สามแบบแรกเป็นปัญหาของ <strong>การอ่าน</strong> ที่มาตรฐาน SQL ใช้นิยามระดับ Isolation ส่วนแบบที่สี่เป็นปัญหาของ <strong>การเขียน</strong> ที่พบบ่อยที่สุดในโปรแกรมจริง
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit6-anomalies.svg" alt="แผนภาพปัญหา 4 แบบเมื่อ Transaction ทำงานพร้อมกัน ได้แก่ Dirty Read อ่านข้อมูลที่ยังไม่ COMMIT, Non-repeatable Read อ่านซ้ำแล้วค่าเปลี่ยน, Phantom Read มีแถวโผล่มาใหม่ และ Lost Update การแก้ไขหาย แต่ละแบบแสดงลำดับคำสั่งของ Transaction A และ B" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 6.4:</strong> ปัญหา 4 แบบของการทำงานพร้อมกัน (Concurrency Anomalies)
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>

                <div class="sim-box" id="cc-sim">
                    <strong>🎬 ตัวจำลอง: Transaction A และ B ทำงานพร้อมกันทีละขั้น</strong>
                    <div class="sim-note">เลือกปัญหา แล้วเลือกดูแบบ "เกิดปัญหา" หรือ "ป้องกันแล้ว" จากนั้นกด "ขั้นถัดไป" เพื่อดูว่าแต่ละฝ่ายเห็นอะไร (ลำดับและผลลัพธ์ตรงกับการทดลองจริงด้วย MySQL ในปฏิบัติการท้ายหน่วย)</div>
                    <div class="sim-controls" data-cc="scenes">
                        <button type="button" class="pick on" data-scene="dirty">① Dirty Read</button>
                        <button type="button" class="pick" data-scene="nonrep">② Non-repeatable Read</button>
                        <button type="button" class="pick" data-scene="phantom">③ Phantom Read</button>
                        <button type="button" class="pick" data-scene="lost">④ Lost Update</button>
                        <button type="button" class="pick" data-scene="deadlock">⑤ Deadlock</button>
                    </div>
                    <div class="sim-controls">
                        <button type="button" class="pick on" data-mode="bad">✖ เกิดปัญหา</button>
                        <button type="button" class="pick" data-mode="good">✔ ป้องกันแล้ว</button>
                        <button type="button" class="ok" data-cc="next">ขั้นถัดไป ▶</button>
                        <button type="button" data-cc="all">แสดงทั้งหมด</button>
                        <button type="button" data-cc="reset">↺ เริ่มใหม่</button>
                    </div>
                    <div class="sim-note" data-cc="setup"></div>
                    <table class="cc-table">
                        <thead><tr><th class="n">ขั้น</th><th class="a">Transaction A</th><th class="b">Transaction B</th></tr></thead>
                        <tbody data-cc="rows"></tbody>
                    </table>
                    <div class="cc-verdict" data-cc="verdict"></div>
                </div>

                <!-- ===================== 6.7 ===================== -->
                <h4 class="topic-title" id="topic-6-7">เรื่องที่ 6.7: ระดับ Isolation Level และ MVCC</h4>
                <p>
                    การแยก Transaction ออกจากกันอย่างสมบูรณ์ (ทำทีละ Transaction) ปลอดภัยที่สุดแต่ช้าที่สุด มาตรฐาน SQL จึงกำหนด <strong>Isolation Level 4 ระดับ</strong> ให้เลือกสมดุลระหว่างความถูกต้องกับความเร็ว ดังรูปที่ 6.5 ระดับที่สูงขึ้นป้องกันปัญหาได้มากขึ้น แต่ Transaction ต้องรอกันมากขึ้นหรือถูกยกเลิกให้ทำใหม่บ่อยขึ้น
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit6-isolation.svg" alt="ตารางระดับ Isolation Level 4 ระดับตามมาตรฐาน SQL ได้แก่ READ UNCOMMITTED, READ COMMITTED, REPEATABLE READ และ SERIALIZABLE เทียบกับปัญหา Dirty Read, Non-repeatable Read และ Phantom Read ว่าป้องกันได้หรือเกิดได้ พร้อมค่าเริ่มต้นของแต่ละระบบฐานข้อมูล" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 6.5:</strong> ระดับ Isolation Level ตามมาตรฐาน SQL และค่าเริ่มต้นของแต่ละระบบ
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <div class="syntax-box">-- PostgreSQL: กำหนดให้ Transaction นี้
BEGIN ISOLATION LEVEL { READ COMMITTED | REPEATABLE READ | SERIALIZABLE };
-- หรือเป็นคำสั่งแรกหลัง BEGIN
SET TRANSACTION ISOLATION LEVEL ระดับ [, READ ONLY];

-- MySQL: กำหนดให้ Transaction ถัดไป หรือทั้ง Session
SET [SESSION] TRANSACTION ISOLATION LEVEL ระดับ;
SELECT @@transaction_isolation;</div>
                <p><strong>ตัวอย่างที่ 17</strong> ดูระดับปัจจุบันและเปลี่ยนระดับของ Transaction เดียว เมื่อจบ Transaction ระดับจะกลับเป็นค่าเริ่มต้นของ PostgreSQL คือ <code class="inline-code">read committed</code>:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SHOW transaction_isolation;

BEGIN ISOLATION LEVEL REPEATABLE READ;
SHOW transaction_isolation;
COMMIT;

SHOW transaction_isolation;</pre>
</div>
                <p><strong>ตัวอย่างที่ 18</strong> Transaction แบบ <strong>อ่านอย่างเดียว</strong> (READ ONLY) เหมาะกับการออกรายงาน: ฐานข้อมูลรับประกันว่า Transaction นี้จะไม่แก้ไขข้อมูลโดยไม่ตั้งใจ:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>BEGIN;
SET TRANSACTION ISOLATION LEVEL SERIALIZABLE, READ ONLY;
SELECT SUM(balance) AS total FROM wallets;
UPDATE wallets SET balance = 0;</pre>
</div>
                <p><strong>ตัวอย่างที่ 19</strong> ปิด Transaction ที่ผิดพลาดจากตัวอย่างที่ 18:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ROLLBACK;</pre>
</div>
                <p>
                    <strong>MVCC (Multi-Version Concurrency Control):</strong> PostgreSQL, InnoDB ของ MySQL และ Oracle ไม่ได้ให้ผู้อ่านรอผู้เขียน แต่เก็บ <strong>ข้อมูลหลายรุ่น</strong> ของแถวเดียวกันไว้ เมื่อมีการ UPDATE ฐานข้อมูลจะสร้างแถวรุ่นใหม่ และ Transaction ที่กำลังอ่านอยู่ยังเห็นรุ่นเก่าที่ COMMIT แล้วต่อไป หลักสำคัญคือ <strong>"ผู้อ่านไม่ขวางผู้เขียน และผู้เขียนไม่ขวางผู้อ่าน"</strong> <strong>ตัวอย่างที่ 20</strong> คอลัมน์ซ่อน <code class="inline-code">xmin</code> ของ PostgreSQL บอกหมายเลข Transaction ที่สร้างแถวรุ่นนั้น:
                </p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT xmin, student_id, balance FROM wallets ORDER BY student_id;

UPDATE wallets SET balance = balance + 1 WHERE student_id = '6704';

SELECT xmin, student_id, balance FROM wallets ORDER BY student_id;
SELECT pg_current_xact_id() AS next_transaction_id;</pre>
</div>
                <div class="observe">🔍 <strong>สังเกต:</strong> หลัง UPDATE ค่า xmin ของ 6704 เปลี่ยนเป็นหมายเลข Transaction ใหม่ เพราะเป็น "แถวรุ่นใหม่" ส่วนรุ่นเก่ายังอยู่ในไฟล์จนกว่ากระบวนการ VACUUM จะเก็บกวาด (InnoDB เก็บรุ่นเก่าไว้ใน Undo Log) แถวที่ xmin เท่ากันคือแถวที่ถูกแก้ใน Transaction เดียวกัน เช่น ผู้โอนและผู้รับของการโอนครั้งเดียว</div>
                <p><strong>ตัวอย่างที่ 21</strong> เวลาภายใน Transaction: <code class="inline-code">now()</code> คืนเวลาที่ <strong>Transaction เริ่ม</strong> และคงที่ตลอด Transaction ทุกแถวที่บันทึกในงานเดียวกันจึงมีเวลาเดียวกัน ส่วน <code class="inline-code">clock_timestamp()</code> คือเวลาจริงขณะนั้น:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>BEGIN;
SELECT now() AS transaction_time, clock_timestamp() AS real_time;
SELECT pg_sleep(1);
SELECT now() AS transaction_time, clock_timestamp() AS real_time;
COMMIT;</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="24%">ระดับ</th><th>ควรใช้เมื่อ</th></tr>
                    <tr><td>READ UNCOMMITTED</td><td>แทบไม่ควรใช้ อาจใช้กับการประมาณค่าคร่าว ๆ ที่ยอมรับค่าผิดได้ (PostgreSQL ไม่มีระดับนี้จริง)</td></tr>
                    <tr><td>READ COMMITTED</td><td>งานทั่วไปส่วนใหญ่ แต่ละคำสั่งเห็นข้อมูลล่าสุดที่ COMMIT แล้ว ต้องระวังเมื่ออ่านค่าแล้วนำไปคำนวณเพื่อเขียนกลับ</td></tr>
                    <tr><td>REPEATABLE READ</td><td>รายงานหรือการคำนวณที่ต้องอ่านหลายครั้งและต้องได้ภาพเดียวกันตลอด เช่น ออกงบสิ้นวัน สำรองข้อมูล</td></tr>
                    <tr><td>SERIALIZABLE</td><td>งานที่ความถูกต้องสำคัญที่สุดและยอมให้ถูกยกเลิกเพื่อทำใหม่ได้ เช่น ธุรกรรมการเงินที่มีกฎซับซ้อน โปรแกรมต้องมีการลองใหม่เสมอ</td></tr>
                </table>
                <p class="w3-ref">📚 อ่านเพิ่มเติม: <a href="https://www.postgresql.org/docs/18/transaction-iso.html" target="_blank" rel="noopener">PostgreSQL 18 — Transaction Isolation</a> · <a href="https://dev.mysql.com/doc/refman/8.4/en/innodb-transaction-isolation-levels.html" target="_blank" rel="noopener">MySQL 8.4 — InnoDB Transaction Isolation Levels</a> · <a href="https://www.postgresql.org/docs/18/mvcc-intro.html" target="_blank" rel="noopener">PostgreSQL — MVCC Introduction</a></p>

                <!-- ===================== 6.8 ===================== -->
                <h4 class="topic-title" id="topic-6-8">เรื่องที่ 6.8: Lock, SELECT ... FOR UPDATE และ Deadlock</h4>
                <p>
                    MVCC ช่วยเรื่องการอ่าน แต่ <strong>การเขียนแถวเดียวกันพร้อมกันต้องเข้าคิว</strong> เสมอ เมื่อ Transaction แก้ไขแถวใด ฐานข้อมูลจะ <strong>ล็อกแถวนั้น (Row Lock)</strong> ให้โดยอัตโนมัติจนกว่าจะ COMMIT หรือ ROLLBACK ผู้อื่นที่ต้องการแก้แถวเดียวกันต้องรอ
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="34%">คำสั่ง</th><th>การล็อก</th></tr>
                    <tr><td><code class="inline-code">SELECT ...</code> (ปกติ)</td><td>ไม่ล็อกแถว และไม่ต้องรอใคร (อ่านจากรุ่นที่ COMMIT แล้ว)</td></tr>
                    <tr><td><code class="inline-code">UPDATE</code> / <code class="inline-code">DELETE</code></td><td>ล็อกแถวที่แก้แบบ Exclusive ผู้อื่นอ่านได้ แต่แก้ไม่ได้จนกว่าจะจบ Transaction</td></tr>
                    <tr><td><code class="inline-code">SELECT ... FOR UPDATE</code></td><td>อ่านพร้อม <strong>ล็อกแถวไว้ล่วงหน้า</strong> เพื่อบอกว่า "กำลังจะแก้แถวนี้" ใช้แก้ปัญหา Lost Update</td></tr>
                    <tr><td><code class="inline-code">SELECT ... FOR SHARE</code></td><td>ล็อกแบบใช้ร่วม: ผู้อื่นอ่านและล็อกแบบเดียวกันได้ แต่แก้ไขหรือลบไม่ได้</td></tr>
                    <tr><td><code class="inline-code">... FOR UPDATE NOWAIT</code></td><td>ถ้าแถวถูกล็อกอยู่ ไม่รอ แจ้ง Error ทันที</td></tr>
                    <tr><td><code class="inline-code">... FOR UPDATE SKIP LOCKED</code></td><td>ข้ามแถวที่ถูกล็อก ไปหยิบแถวถัดไป ใช้ทำคิวงานที่มีผู้ประมวลผลหลายตัว</td></tr>
                    <tr><td><code class="inline-code">LOCK TABLE ชื่อตาราง</code></td><td>ล็อกทั้งตาราง ใช้เมื่อจำเป็นจริง ๆ เท่านั้น เพราะทุกคนต้องรอ</td></tr>
                </table>
                <p><strong>ตัวอย่างที่ 22</strong> รูปแบบ "อ่านเพื่อแก้" ที่ถูกต้อง: ล็อกแถวตั้งแต่ตอนอ่าน ตรวจเงื่อนไข แล้วจึงแก้ไข มุมมองระบบ <code class="inline-code">pg_locks</code> แสดง Lock ที่ Transaction ถืออยู่ ซึ่งหายไปทั้งหมดเมื่อจบ Transaction:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>BEGIN;
SELECT student_id, balance FROM wallets WHERE student_id = '6703' FOR UPDATE;   -- ล็อกแถวไว้ก่อน
UPDATE wallets SET balance = balance - 50 WHERE student_id = '6703';

SELECT c.relname AS table_name, l.mode, l.granted
FROM pg_locks AS l JOIN pg_class AS c ON c.oid = l.relation
WHERE c.relname = 'wallets' ORDER BY l.mode;
ROLLBACK;

SELECT COUNT(*) AS locks_after_rollback
FROM pg_locks AS l JOIN pg_class AS c ON c.oid = l.relation WHERE c.relname = 'wallets';</pre>
</div>
                <p>
                    <strong>Optimistic Locking (การล็อกแบบมองโลกในแง่ดี):</strong> อีกวิธีที่ไม่ต้องถือ Lock ค้างไว้ เหมาะกับหน้าจอแก้ไขข้อมูลบนเว็บที่ผู้ใช้เปิดค้างไว้นาน คือเก็บ <strong>หมายเลขรุ่น (version)</strong> ไว้ในแถว เมื่อบันทึกให้ตรวจว่ารุ่นยังเป็นค่าที่อ่านมา ถ้ามีคนอื่นแก้ไปก่อน คำสั่งจะแก้ได้ 0 แถว โปรแกรมจึงรู้และแจ้งผู้ใช้ให้โหลดข้อมูลใหม่ <strong>ตัวอย่างที่ 23</strong> ผู้ใช้สองคนอ่านกระเป๋า 6702 ที่ version 1 แล้วต่างคนต่างบันทึก:
                </p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>UPDATE wallets SET version = 1 WHERE student_id = '6702';   -- เตรียมข้อมูลทดลอง
SELECT student_id, balance, version FROM wallets WHERE student_id = '6702';

-- คนที่ 1 บันทึก: version ยังเป็น 1 จึงสำเร็จ 1 แถว และ version กลายเป็น 2
UPDATE wallets SET balance = balance - 20, version = version + 1
WHERE student_id = '6702' AND version = 1;

-- คนที่ 2 บันทึกด้วย version 1 ที่อ่านมาก่อนหน้า: สำเร็จ 0 แถว = มีคนแก้ไปก่อนแล้ว
UPDATE wallets SET balance = balance - 20, version = version + 1
WHERE student_id = '6702' AND version = 1;

SELECT student_id, balance, version FROM wallets WHERE student_id = '6702';</pre>
</div>
                <p>
                    <strong>Deadlock:</strong> เมื่อ Transaction สองตัวต่างถือ Lock ที่อีกฝ่ายต้องการ จะรอกันเป็นวงไม่รู้จบ ดังรูปที่ 6.6 ฐานข้อมูลตรวจพบได้เองและ <strong>ยกเลิก Transaction หนึ่งตัว</strong> (เรียกว่าเหยื่อ: Victim) เพื่อให้อีกตัวทำงานต่อ โปรแกรมของเหยื่อจะได้รับ Error และต้องทำ Transaction นั้นใหม่
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit6-deadlock.svg" alt="แผนภาพ Deadlock: Transaction A ล็อกแถว 6701 แล้วรอแถว 6702 ขณะที่ Transaction B ล็อกแถว 6702 แล้วรอแถว 6701 เกิดวงรอ ฐานข้อมูลเลือกยกเลิกหนึ่ง Transaction เทียบกับการล็อกเรียงลำดับเดียวกันซึ่งไม่เกิด Deadlock พร้อมวิธีลดและรับมือ" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 6.6:</strong> การเกิด Deadlock และวิธีป้องกันด้วยการล็อกตามลำดับเดียวกัน
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <div class="observe">💡 Deadlock ทดลองในหน้าเว็บไม่ได้เพราะต้องมีผู้ใช้ 2 คน ให้ดูในตัวจำลองของเรื่องที่ 6.6 (ข้อ ⑤) และทดลองจริงในปฏิบัติการขั้นตอนที่ 6 และ 8 ซึ่งจะเห็นข้อความ <code class="inline-code">ERROR 1213 (40001): Deadlock found when trying to get lock</code> ของ MySQL และ <code class="inline-code">ERROR: deadlock detected</code> ของ PostgreSQL</div>
                <p class="w3-ref">📚 อ่านเพิ่มเติม: <a href="https://www.postgresql.org/docs/18/explicit-locking.html" target="_blank" rel="noopener">PostgreSQL 18 — Explicit Locking</a> · <a href="https://dev.mysql.com/doc/refman/8.4/en/innodb-locking-reads.html" target="_blank" rel="noopener">MySQL 8.4 — Locking Reads</a> · <a href="https://dev.mysql.com/doc/refman/8.4/en/innodb-deadlocks.html" target="_blank" rel="noopener">MySQL 8.4 — Deadlocks in InnoDB</a></p>

                <!-- ===================== 6.9 ===================== -->
                <h4 class="topic-title" id="topic-6-9">เรื่องที่ 6.9: เปรียบเทียบ Transaction ในระบบฐานข้อมูลต่าง ๆ</h4>
                <p>ตารางนี้สรุปจากการทดลองจริงในปฏิบัติการ (MySQL 8.4, PostgreSQL 18, SQL Server 2025) และเอกสารทางการ (MariaDB, Oracle):</p>
                <div class="table-scroll">
                <table class="grading-table wide" style="margin: 15px 0;">
                    <tr><th width="18%">หัวข้อ</th><th>MySQL / MariaDB (InnoDB)</th><th>PostgreSQL</th><th>SQL Server</th><th>Oracle</th></tr>
                    <tr><td>เริ่ม Transaction</td><td><code class="inline-code">START TRANSACTION</code> / <code class="inline-code">BEGIN</code></td><td><code class="inline-code">BEGIN</code> / <code class="inline-code">START TRANSACTION</code></td><td><code class="inline-code">BEGIN TRANSACTION</code></td><td>เริ่มเองเมื่อมีคำสั่งแรก</td></tr>
                    <tr><td>Autocommit</td><td>เปิด (ค่าเริ่มต้น)</td><td>เปิด (ค่าเริ่มต้น)</td><td>เปิด (ค่าเริ่มต้น)</td><td>ปิด: ต้อง COMMIT เอง</td></tr>
                    <tr><td>ระดับ Isolation เริ่มต้น</td><td>REPEATABLE READ</td><td>READ COMMITTED</td><td>READ COMMITTED</td><td>READ COMMITTED</td></tr>
                    <tr><td>ระดับที่มีให้ใช้</td><td>ครบ 4 ระดับ</td><td>3 ระดับ (READ UNCOMMITTED ทำงานเป็น READ COMMITTED)</td><td>4 ระดับ + SNAPSHOT</td><td>READ COMMITTED, SERIALIZABLE</td></tr>
                    <tr><td>คำสั่งผิดพลาดกลาง Transaction</td><td>Transaction ทำต่อได้ และ <strong>COMMIT ได้</strong> (ต้องตรวจและ ROLLBACK เอง)</td><td>Transaction เสีย ต้อง ROLLBACK (หรือ ROLLBACK TO SAVEPOINT)</td><td>ทำต่อได้ เว้นแต่ <code class="inline-code">SET XACT_ABORT ON</code></td><td>ทำต่อได้ (ยกเลิกเฉพาะคำสั่งนั้น)</td></tr>
                    <tr><td>DDL ใน Transaction</td><td>✖ COMMIT ให้เองโดยไม่แจ้ง</td><td>✔ ROLLBACK ได้</td><td>✔ ROLLBACK ได้</td><td>✖ COMMIT ให้เอง</td></tr>
                    <tr><td>จุดย้อนกลับ</td><td><code class="inline-code">SAVEPOINT</code></td><td><code class="inline-code">SAVEPOINT</code></td><td><code class="inline-code">SAVE TRANSACTION</code></td><td><code class="inline-code">SAVEPOINT</code></td></tr>
                    <tr><td>ผู้อ่านรอผู้เขียนหรือไม่</td><td>ไม่รอ (MVCC)</td><td>ไม่รอ (MVCC)</td><td>รอ (ค่าเริ่มต้น) เว้นแต่เปิด READ_COMMITTED_SNAPSHOT</td><td>ไม่รอ (MVCC)</td></tr>
                    <tr><td>Lost Update ที่ REPEATABLE READ</td><td>เกิดได้ ต้องใช้ FOR UPDATE</td><td>ป้องกัน: ผู้เขียนทีหลังได้ Error 40001</td><td>ป้องกันด้วย Lock (อาจเกิด Deadlock)</td><td>(ใช้ SERIALIZABLE)</td></tr>
                    <tr><td>ล็อกแถวล่วงหน้า</td><td><code class="inline-code">FOR UPDATE [NOWAIT | SKIP LOCKED]</code></td><td><code class="inline-code">FOR UPDATE [NOWAIT | SKIP LOCKED]</code></td><td><code class="inline-code">WITH (UPDLOCK, ROWLOCK)</code></td><td><code class="inline-code">FOR UPDATE [NOWAIT | SKIP LOCKED]</code></td></tr>
                    <tr><td>รหัสข้อผิดพลาด Deadlock</td><td>1213 (SQLSTATE 40001)</td><td>40P01</td><td>1205</td><td>ORA-00060</td></tr>
                    <tr><td>เวลารอ Lock สูงสุด</td><td><code class="inline-code">innodb_lock_wait_timeout</code> (50 วินาที)</td><td><code class="inline-code">lock_timeout</code> (ไม่จำกัด)</td><td><code class="inline-code">SET LOCK_TIMEOUT</code> (ไม่จำกัด)</td><td>ไม่จำกัด (ใช้ WAIT n)</td></tr>
                    <tr><td>ตารางที่ไม่รองรับ Transaction</td><td>MyISAM, MEMORY (ROLLBACK ไม่มีผล)</td><td>ไม่มี (ทุกตารางรองรับ)</td><td>ไม่มี</td><td>ไม่มี</td></tr>
                </table>
                </div>
                <p><strong>ฐานข้อมูลแบบ NoSQL และระบบอื่น:</strong></p>
                <div class="table-scroll">
                <table class="grading-table wide" style="margin: 15px 0;">
                    <tr><th width="15%">ระบบ</th><th>การรองรับ Transaction</th></tr>
                    <tr><td>SQLite</td><td>รองรับ ACID เต็มรูปแบบ (<code class="inline-code">BEGIN</code> / <code class="inline-code">COMMIT</code> / <code class="inline-code">SAVEPOINT</code>) แต่เขียนได้ครั้งละ 1 Transaction ทั้งฐานข้อมูล จึงมีระดับเดียวคือ SERIALIZABLE</td></tr>
                    <tr><td>MongoDB</td><td>การแก้ไข <strong>เอกสารเดียว</strong> เป็น Atomic เสมอ จึงออกแบบให้ข้อมูลที่ต้องเปลี่ยนพร้อมกันอยู่ในเอกสารเดียว ส่วน Transaction ข้ามหลายเอกสารมีตั้งแต่รุ่น 4.0 (<code class="inline-code">session.startTransaction()</code>) และต้องเป็น Replica Set</td></tr>
                    <tr><td>Redis</td><td><code class="inline-code">MULTI</code> ... <code class="inline-code">EXEC</code> รวมหลายคำสั่งให้ทำต่อเนื่องโดยไม่มีใครแทรก แต่ <strong>ไม่มี ROLLBACK</strong> (คำสั่งที่ผิดพลาดไม่ทำให้คำสั่งอื่นถูกยกเลิก) ใช้ <code class="inline-code">WATCH</code> ทำ Optimistic Locking</td></tr>
                    <tr><td>Firebase Firestore</td><td><code class="inline-code">runTransaction()</code> ใช้ Optimistic Locking: ถ้าเอกสารที่อ่านถูกแก้ระหว่างทาง ระบบจะรันฟังก์ชันใหม่อัตโนมัติ และ Batched Write สำหรับเขียนหลายเอกสารพร้อมกัน</td></tr>
                    <tr><td>ClickHouse</td><td>ออกแบบเพื่อการวิเคราะห์ ไม่เน้น Transaction: การ INSERT 1 ชุดเป็น Atomic แต่ไม่มี Transaction หลายคำสั่งแบบทั่วไป จึงไม่เหมาะกับงานธุรกรรม</td></tr>
                </table>
                </div>
                <div class="observe">💡 <strong>ข้อสังเกตสำคัญสำหรับผู้ที่ใช้หลายระบบ:</strong> โค้ดชุดเดียวกันให้ผลต่างกันได้ ตัวอย่างที่ 3-5 ใน PostgreSQL เงินไม่หาย แม้เผลอสั่ง COMMIT แต่ใน MySQL และ SQL Server (ค่าเริ่มต้น) การสั่ง COMMIT หลังเกิดข้อผิดพลาดจะ <strong>บันทึกส่วนที่สำเร็จไปแล้ว</strong> ทำให้เงินหายจริง จึงต้องตรวจข้อผิดพลาดทุกคำสั่งและสั่ง ROLLBACK เองเสมอ (ทดลองในปฏิบัติการขั้นตอนที่ 2 และ 9)</div>
                <p class="w3-ref">📚 แหล่งอ้างอิง: <a href="https://dev.mysql.com/doc/refman/8.4/en/innodb-transaction-model.html" target="_blank" rel="noopener">MySQL 8.4 InnoDB Transaction Model</a> · <a href="https://dev.mysql.com/doc/refman/8.4/en/implicit-commit.html" target="_blank" rel="noopener">MySQL Implicit Commit</a> · <a href="https://mariadb.com/kb/en/transactions/" target="_blank" rel="noopener">MariaDB Transactions</a> · <a href="https://www.postgresql.org/docs/18/mvcc.html" target="_blank" rel="noopener">PostgreSQL Concurrency Control</a> · <a href="https://learn.microsoft.com/sql/t-sql/language-elements/transactions-transact-sql" target="_blank" rel="noopener">SQL Server Transactions</a> · <a href="https://www.sqlite.org/lang_transaction.html" target="_blank" rel="noopener">SQLite Transactions</a> · <a href="https://www.mongodb.com/docs/manual/core/transactions/" target="_blank" rel="noopener">MongoDB Transactions</a> · <a href="https://redis.io/docs/latest/develop/using-commands/transactions/" target="_blank" rel="noopener">Redis Transactions</a> · <a href="https://firebase.google.com/docs/firestore/manage-data/transactions" target="_blank" rel="noopener">Firestore Transactions</a></p>
            </section>

            <section class="lesson-section" id="playground">
                <h3>✍️ SQL Playground: ทดลองเขียนเอง</h3>
                <p>ลบโค้ดในกล่องแล้วเขียน Transaction ของตนเอง เช่น ลงทะเบียนพร้อมเพิ่มตัวนับที่นั่ง หรือโอนเงินหลายทอด ถ้าติดสถานะ ⛔ ให้รัน <code class="inline-code">ROLLBACK;</code> และถ้าฐานข้อมูลยุ่งเหยิงให้กด "↺ คืนค่าฐานข้อมูลตัวอย่าง" ด้านบน</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL Playground</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- เขียนคำสั่ง SQL ของคุณที่นี่ แล้วกด ▶ Run SQL
-- ตัวอย่าง: ลงทะเบียนวิชา ACC201 ให้ 6701 พร้อมเพิ่มตัวนับที่นั่ง และหักค่าลงทะเบียน 200 บาท
BEGIN;
DELETE FROM enrollments WHERE student_id = '6701' AND subject_id = 'ACC201';
INSERT INTO enrollments VALUES ('6701', 'ACC201', '1/2569', NULL);
UPDATE subject_seats SET enrolled = enrolled + 1 WHERE subject_id = 'ACC201';
UPDATE wallets SET balance = balance - 200 WHERE student_id = '6701';

SELECT * FROM subject_seats WHERE subject_id = 'ACC201';
SELECT student_id, balance FROM wallets WHERE student_id = '6701';
ROLLBACK;     -- เปลี่ยนเป็น COMMIT เมื่อต้องการบันทึกจริง</pre>
</div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ตัวอย่างการปฏิบัติการทีละขั้นตอน (Step-by-Step Walkthrough)</h3>
                <p>
                    ปฏิบัติการนี้ทดลองสิ่งที่หน้าเว็บทำไม่ได้ คือ <strong>ผู้ใช้ 2 คนทำงานพร้อมกัน</strong> บนฐานข้อมูลจริง โดยใช้สคริปต์ <code class="inline-code">lab.sh</code> เปิดการเชื่อมต่อ 2 เส้น (ผู้ใช้ A และผู้ใช้ B ซึ่งเริ่มตามหลัง 1 วินาที) แล้วแสดงผลเรียงตามเวลาจริง ผลลัพธ์ทั้งหมดในหน้านี้มาจากการรันจริง
                </p>
                <div class="download-box">
                    📦 <strong>ดาวน์โหลดไฟล์ห้องปฏิบัติการ:</strong> <a href="downloads/unit6-transaction-lab.zip" download>unit6-transaction-lab.zip</a> (docker-compose.yml, สคริปต์ในโฟลเดอร์ labs และโปรแกรม PHP ในโฟลเดอร์ app) ใช้ Image ชุดเดียวกับหน่วยที่ 2-5
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>เตรียม Transaction Lab ด้วย Docker Compose</strong>
                        <p>สร้างโฟลเดอร์ <code class="inline-code">transaction-lab</code> ที่มีไฟล์ <code class="inline-code">docker-compose.yml</code> โฟลเดอร์ <code class="inline-code">labs</code> และโฟลเดอร์ <code class="inline-code">app</code> (หรือแตกไฟล์ ZIP):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">docker-compose.yml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># Transaction Lab: Transaction, Isolation Level, Lock และ Deadlock ใน MySQL, PostgreSQL และ SQL Server (เสริม)
# รหัสผ่านในไฟล์นี้ใช้สำหรับห้องปฏิบัติการในเครื่องตนเองเท่านั้น
services:
  mysql:
    image: mysql:8.4
    container_name: transaction-mysql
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

  postgres:
    image: postgres:18
    container_name: transaction-postgres
    environment:
      POSTGRES_PASSWORD: lab1234
      POSTGRES_DB: college
      TZ: Asia/Bangkok
    volumes:
      - postgres-data:/var/lib/postgresql
      - ./labs:/labs:ro

  # ----- โปรแกรม PHP โอนเงินด้วย Transaction: docker compose run --rm app php /app/transfer.php -----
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
    container_name: transaction-mssql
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
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd transaction-lab
docker compose up -d
docker compose ps</pre>
</div>
                        <p>สคริปต์ <code class="inline-code">labs/lab.sh</code> ที่ใช้ตลอดปฏิบัติการ: ถ้าระบุไฟล์เดียวจะรันแบบผู้ใช้คนเดียว ถ้าระบุ 2 ไฟล์จะรันพร้อมกัน 2 การเชื่อมต่อ และใส่ป้าย <code class="inline-code">[A]</code> / <code class="inline-code">[B]</code> พร้อมเวลาที่ผ่านไปหน้าทุกบรรทัด:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/lab.sh</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>#!/bin/bash
# รันสคริปต์ SQL แบบ "1 ผู้ใช้" หรือ "2 ผู้ใช้พร้อมกัน" แล้วแสดงผลเรียงตามเวลาจริง
#   1 ผู้ใช้ : bash /labs/lab.sh mysql 02-mysql-basics.sql
#   2 ผู้ใช้ : bash /labs/lab.sh mysql 03a-block-writer.sql 03b-block-other.sql
# ผู้ใช้ A เริ่มก่อน ผู้ใช้ B เริ่มตามหลัง 1 วินาที  ตัวเลข +03s คือเวลาที่ผ่านไปนับจากเริ่มต้น
DB=$1; A=$2; B=$3; T0=$(date +%s)
run() {
  if [ "$DB" = "mysql" ]; then
    mysql -uroot -plab1234 --force --unbuffered -t -v college &lt; "/labs/$1" 2&gt;&amp;1 | grep --line-buffered -v -e '^-*$' -e 'Using a password'
  else
    psql -U postgres -d college -e -f "/labs/$1" 2&gt;&amp;1 | sed -u 's/^psql:[^ ]*: //'
  fi
}
tag() {
  while IFS= read -r line; do
    [ -n "$line" ] &amp;&amp; printf '%s +%02ds | %s\n' "$1" $(( $(date +%s) - T0 )) "$line"
  done
}
if [ -z "$B" ]; then run "$A"; exit; fi
run "$A" | tag "[A]" &amp;
sleep 1
run "$B" | tag "            [B]"
wait</pre>
</div>
                        <p style="font-size:0.9rem; color:#64748b;">💡 <strong>ทดลองด้วยมือได้เช่นกัน (แนะนำให้ลองอย่างน้อย 1 การทดลอง):</strong> เปิดหน้าต่าง Terminal 2 หน้าต่าง แต่ละหน้าต่างสั่ง <code class="inline-code">docker compose exec mysql mysql -uroot -p college</code> (รหัสผ่าน <code class="inline-code">lab1234</code>) แล้วพิมพ์คำสั่งจากไฟล์ a ในหน้าต่างแรก และไฟล์ b ในหน้าต่างที่สองสลับกันตามลำดับ (ข้ามคำสั่ง SLEEP) จะเห็นหน้าต่างหนึ่ง "ค้าง" ขณะรอ Lock ด้วยตาตนเอง</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mysql">MySQL</span> พื้นฐาน Transaction และข้อควรระวัง 3 ข้อของ MySQL</strong>
                        <p>ไฟล์ <code class="inline-code">labs/01-mysql-schema.sql</code> สร้างตารางกระเป๋าเงินชุดเดียวกับในหน้าเว็บ ส่วน <code class="inline-code">labs/02-mysql-basics.sql</code> ทดลองคำสั่งพื้นฐาน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/02-mysql-basics.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- พื้นฐาน Transaction ของ MySQL (ผู้ใช้คนเดียว)
SELECT @@autocommit, @@transaction_isolation;

-- 1) ROLLBACK: ยกเลิกทุกอย่างตั้งแต่ START TRANSACTION
START TRANSACTION;
UPDATE wallets SET balance = 0;
SELECT student_id, balance FROM wallets;
ROLLBACK;
SELECT student_id, balance FROM wallets;

-- 2) COMMIT: โอนเงิน 100 บาท จาก 6701 ไป 6702
START TRANSACTION;
UPDATE wallets SET balance = balance - 100 WHERE student_id = '6701';
UPDATE wallets SET balance = balance + 100 WHERE student_id = '6702';
INSERT INTO wallet_tx (from_id, to_id, amount) VALUES ('6701', '6702', 100);
COMMIT;
SELECT student_id, balance FROM wallets;

-- 3) ข้อควรระวังของ MySQL: คำสั่งที่ผิดพลาด "ไม่ได้" ยกเลิก Transaction ให้
START TRANSACTION;
UPDATE wallets SET balance = balance - 300 WHERE student_id = '6701';
INSERT INTO wallet_tx (from_id, to_id, amount) VALUES ('6701', '6799', 300);
SELECT student_id, balance FROM wallets WHERE student_id = '6701';
COMMIT;
SELECT SUM(balance) AS total FROM wallets;
UPDATE wallets SET balance = balance + 300 WHERE student_id = '6701';

-- 4) SAVEPOINT: ย้อนกลับเพียงบางส่วน
START TRANSACTION;
UPDATE wallets SET balance = balance + 10 WHERE student_id = '6703';
SAVEPOINT sp1;
UPDATE wallets SET balance = 0 WHERE student_id = '6704';
ROLLBACK TO SAVEPOINT sp1;
COMMIT;
SELECT student_id, balance FROM wallets WHERE student_id IN ('6703', '6704');

-- 5) คำสั่ง DDL ทำ COMMIT ให้เองโดยไม่บอก (Implicit Commit)
START TRANSACTION;
UPDATE wallets SET balance = 1 WHERE student_id = '6704';
CREATE TABLE tmp_demo (id INT);
ROLLBACK;
SELECT student_id, balance FROM wallets WHERE student_id = '6704';
UPDATE wallets SET balance = 50 WHERE student_id = '6704';
DROP TABLE tmp_demo;

-- 6) ตาราง MyISAM ไม่รองรับ Transaction: ROLLBACK ไม่มีผล
CREATE TABLE memo_myisam (id INT PRIMARY KEY, note VARCHAR(50)) ENGINE=MyISAM;
START TRANSACTION;
INSERT INTO memo_myisam VALUES (1, 'แถวนี้ควรถูกยกเลิก');
ROLLBACK;
SHOW WARNINGS;
SELECT * FROM memo_myisam;
DROP TABLE memo_myisam;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec mysql bash /labs/lab.sh mysql 01-mysql-schema.sql
docker compose exec mysql bash /labs/lab.sh mysql 02-mysql-basics.sql</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ตัดมาเฉพาะข้อ 3, 5 และ 6 และตัดเส้นตารางออก)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- พื้นฐาน Transaction ของ MySQL (ผู้ใช้คนเดียว)
SELECT @@autocommit, @@transaction_isolation
| @@autocommit | @@transaction_isolation |
|            1 | REPEATABLE-READ         |
-- 3) ข้อควรระวังของ MySQL: คำสั่งที่ผิดพลาด "ไม่ได้" ยกเลิก Transaction ให้
START TRANSACTION
UPDATE wallets SET balance = balance - 300 WHERE student_id = '6701'
INSERT INTO wallet_tx (from_id, to_id, amount) VALUES ('6701', '6799', 300)
ERROR 1452 (23000) at line 22: Cannot add or update a child row: a foreign key constraint fails (`college`.`wallet_tx`, CONSTRAINT `fk_tx_to` FOREIGN KEY (`to_id`) REFERENCES `wallets` (`student_id`))
SELECT student_id, balance FROM wallets WHERE student_id = '6701'
| student_id | balance |
| 6701       |  600.00 |
COMMIT
SELECT SUM(balance) AS total FROM wallets
| total   |
| 1450.00 |
UPDATE wallets SET balance = balance + 300 WHERE student_id = '6701'
-- 5) คำสั่ง DDL ทำ COMMIT ให้เองโดยไม่บอก (Implicit Commit)
START TRANSACTION
UPDATE wallets SET balance = 1 WHERE student_id = '6704'
CREATE TABLE tmp_demo (id INT)
ROLLBACK
SELECT student_id, balance FROM wallets WHERE student_id = '6704'
| student_id | balance |
| 6704       |    1.00 |
UPDATE wallets SET balance = 50 WHERE student_id = '6704'
DROP TABLE tmp_demo
-- 6) ตาราง MyISAM ไม่รองรับ Transaction: ROLLBACK ไม่มีผล
CREATE TABLE memo_myisam (id INT PRIMARY KEY, note VARCHAR(50)) ENGINE=MyISAM
START TRANSACTION
INSERT INTO memo_myisam VALUES (1, 'แถวนี้ควรถูกยกเลิก')
ROLLBACK
SHOW WARNINGS
| Level   | Code | Message                                                       |
| Warning | 1196 | Some non-transactional changed tables couldn't be rolled back |
SELECT * FROM memo_myisam
| id | note                                                   |
|  1 | แถวนี้ควรถูกยกเลิก                                     |
DROP TABLE memo_myisam</pre>
</div>
                        <table class="grading-table" style="margin: 15px 0;">
                            <tr><th width="34%">ข้อควรระวังของ MySQL</th><th>ผลที่เห็น และวิธีรับมือ</th></tr>
                            <tr><td>ข้อ 3: คำสั่งผิดพลาดไม่ได้ยกเลิก Transaction</td><td>INSERT ผิดพลาด (ERROR 1452) แต่ Transaction ยังเปิดอยู่ เมื่อสั่ง COMMIT การหักเงินจึงถูกบันทึก <strong>ยอดรวมเหลือ 1,450 เงินหาย 300 บาท</strong> ต่างจาก PostgreSQL ในตัวอย่างที่ 5 โปรแกรมจึงต้องตรวจข้อผิดพลาดและสั่ง ROLLBACK เอง (ดูขั้นตอนที่ 7) หรือใช้ Procedure ที่มี <code class="inline-code">DECLARE EXIT HANDLER FOR SQLEXCEPTION</code> (หน่วยที่ 4)</td></tr>
                            <tr><td>ข้อ 5: DDL ทำ COMMIT ให้เอง</td><td>หลัง CREATE TABLE คำสั่ง ROLLBACK ไม่มีผล ยอดเงิน 6704 ยังเป็น 1.00 เพราะถูก COMMIT ไปแล้วโดยไม่มีข้อความแจ้ง</td></tr>
                            <tr><td>ข้อ 6: MyISAM ไม่รองรับ Transaction</td><td>ROLLBACK ได้เพียงคำเตือน 1196 และแถวยังอยู่ ตารางที่ต้องการความถูกต้องต้องเป็น InnoDB เสมอ (หน่วยที่ 2)</td></tr>
                        </table>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mysql">MySQL</span> ผู้ใช้ 2 คน: งานที่ยังไม่ COMMIT มองไม่เห็น และการรอ Lock</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/03a-block-writer.sql (ผู้ใช้ A)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- ผู้ใช้ A: แก้ยอดเงินของ 6701 แล้วยังไม่ COMMIT เป็นเวลา 4 วินาที
UPDATE wallets SET balance = CASE student_id WHEN '6701' THEN 1000 WHEN '6702' THEN 500 WHEN '6703' THEN 200 ELSE 50 END;
START TRANSACTION;
UPDATE wallets SET balance = balance - 300 WHERE student_id = '6701';
SELECT balance AS a_sees FROM wallets WHERE student_id = '6701';
DO SLEEP(4);
COMMIT;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/03b-block-other.sql (ผู้ใช้ B)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- ผู้ใช้ B: อ่านและแก้แถวเดียวกันระหว่างที่ A ยังไม่ COMMIT
SELECT balance AS b_sees FROM wallets WHERE student_id = '6701';
UPDATE wallets SET balance = balance + 50 WHERE student_id = '6701';
SELECT balance AS b_sees_after_update FROM wallets WHERE student_id = '6701';</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec mysql bash /labs/lab.sh mysql 03a-block-writer.sql 03b-block-other.sql</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>[A] +00s | START TRANSACTION
[A] +00s | UPDATE wallets SET balance = balance - 300 WHERE student_id = '6701'
[A] +00s | SELECT balance AS a_sees FROM wallets WHERE student_id = '6701'
[A] +00s | | a_sees |
[A] +00s | | 700.00 |
            [B] +01s | SELECT balance AS b_sees FROM wallets WHERE student_id = '6701'
            [B] +01s | | b_sees  |
            [B] +01s | | 1000.00 |
[A] +04s | DO SLEEP(4)
[A] +04s | COMMIT
            [B] +04s | UPDATE wallets SET balance = balance + 50 WHERE student_id = '6701'
            [B] +04s | SELECT balance AS b_sees_after_update FROM wallets WHERE student_id = '6701'
            [B] +04s | | b_sees_after_update |
            [B] +04s | |              750.00 |</pre>
</div>
                        <p class="observe">🔍 <strong>วิธีอ่านผลลัพธ์:</strong> สำหรับ MySQL เวลาหน้าบรรทัดคือเวลาที่คำสั่งนั้น <strong>ทำเสร็จ</strong> (1) วินาทีที่ 0 ผู้ใช้ A หักเงินแล้วเห็นยอด 700 (2) วินาทีที่ 1 ผู้ใช้ B อ่านได้ <strong>1,000</strong> เพราะงานของ A ยังไม่ COMMIT และการอ่านไม่ต้องรอ (3) คำสั่ง UPDATE ของ B เริ่มในวินาทีที่ 1 แต่ <strong>เสร็จในวินาทีที่ 4</strong> เพราะต้องรอ Lock ของแถว 6701 จนกว่า A จะ COMMIT (4) ผลสุดท้าย 1,000 - 300 + 50 = 750 ถูกต้อง ไม่มีการแก้ไขของใครหาย</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mysql">MySQL</span> เปรียบเทียบ Isolation Level: READ COMMITTED, REPEATABLE READ และ READ UNCOMMITTED</strong>
                        <p>ผู้ใช้ A อ่านยอดเงินและนับรายการโอน 2 ครั้งใน Transaction เดียว โดยมีผู้ใช้ B แก้ไขและเพิ่มข้อมูลแทรกกลาง รัน 2 รอบด้วยระดับต่างกัน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/04a-reader-read-committed.sql (ผู้ใช้ A)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- ผู้ใช้ A: อ่านข้อมูลชุดเดิม 2 ครั้งใน Transaction เดียว ที่ระดับ READ COMMITTED
UPDATE wallets SET balance = 500 WHERE student_id = '6702';
DELETE FROM wallet_tx;
SET SESSION TRANSACTION ISOLATION LEVEL READ COMMITTED;
START TRANSACTION;
SELECT balance, (SELECT COUNT(*) FROM wallet_tx) AS tx_rows FROM wallets WHERE student_id = '6702';
DO SLEEP(3);
SELECT balance, (SELECT COUNT(*) FROM wallet_tx) AS tx_rows FROM wallets WHERE student_id = '6702';
COMMIT;
SELECT balance, (SELECT COUNT(*) FROM wallet_tx) AS tx_rows FROM wallets WHERE student_id = '6702';</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/04b-writer.sql (ผู้ใช้ B)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- ผู้ใช้ B: แก้ไขและเพิ่มข้อมูลระหว่างที่ A อ่านค้างอยู่ (COMMIT ทันที)
UPDATE wallets SET balance = balance + 500 WHERE student_id = '6702';
INSERT INTO wallet_tx (from_id, to_id, amount) VALUES ('6701', '6702', 500);</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec mysql bash /labs/lab.sh mysql 04a-reader-read-committed.sql 04b-writer.sql
docker compose exec mysql bash /labs/lab.sh mysql 04a-reader-repeatable-read.sql 04b-writer.sql</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output รอบที่ 1: READ COMMITTED</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>[A] +00s | UPDATE wallets SET balance = 500 WHERE student_id = '6702'
[A] +00s | DELETE FROM wallet_tx
[A] +00s | SET SESSION TRANSACTION ISOLATION LEVEL READ COMMITTED
[A] +00s | START TRANSACTION
[A] +00s | SELECT balance, (SELECT COUNT(*) FROM wallet_tx) AS tx_rows FROM wallets WHERE student_id = '6702'
[A] +00s | | balance | tx_rows |
[A] +00s | |  500.00 |       0 |
            [B] +01s | UPDATE wallets SET balance = balance + 500 WHERE student_id = '6702'
            [B] +01s | INSERT INTO wallet_tx (from_id, to_id, amount) VALUES ('6701', '6702', 500)
[A] +03s | DO SLEEP(3)
[A] +03s | SELECT balance, (SELECT COUNT(*) FROM wallet_tx) AS tx_rows FROM wallets WHERE student_id = '6702'
[A] +03s | | balance | tx_rows |
[A] +03s | | 1000.00 |       1 |
[A] +03s | COMMIT
[A] +03s | SELECT balance, (SELECT COUNT(*) FROM wallet_tx) AS tx_rows FROM wallets WHERE student_id = '6702'
[A] +03s | | balance | tx_rows |
[A] +03s | | 1000.00 |       1 |</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output รอบที่ 2: REPEATABLE READ</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>[A] +00s | UPDATE wallets SET balance = 500 WHERE student_id = '6702'
[A] +00s | DELETE FROM wallet_tx
[A] +00s | SET SESSION TRANSACTION ISOLATION LEVEL REPEATABLE READ
[A] +00s | START TRANSACTION
[A] +00s | SELECT balance, (SELECT COUNT(*) FROM wallet_tx) AS tx_rows FROM wallets WHERE student_id = '6702'
[A] +00s | | balance | tx_rows |
[A] +00s | |  500.00 |       0 |
            [B] +01s | UPDATE wallets SET balance = balance + 500 WHERE student_id = '6702'
            [B] +01s | INSERT INTO wallet_tx (from_id, to_id, amount) VALUES ('6701', '6702', 500)
[A] +03s | DO SLEEP(3)
[A] +03s | SELECT balance, (SELECT COUNT(*) FROM wallet_tx) AS tx_rows FROM wallets WHERE student_id = '6702'
[A] +03s | | balance | tx_rows |
[A] +03s | |  500.00 |       0 |
[A] +03s | COMMIT
[A] +03s | SELECT balance, (SELECT COUNT(*) FROM wallet_tx) AS tx_rows FROM wallets WHERE student_id = '6702'
[A] +03s | | balance | tx_rows |
[A] +03s | | 1000.00 |       1 |</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> ที่ <strong>READ COMMITTED</strong> การอ่านครั้งที่ 2 ของ A ได้ยอด 1,000 และ 1 รายการ ต่างจากครั้งแรก (Non-repeatable Read และ Phantom Read) ส่วนที่ <strong>REPEATABLE READ</strong> การอ่านครั้งที่ 2 ยังได้ 500 และ 0 รายการเหมือนเดิม แม้ B จะ COMMIT ไปแล้ว A เห็นข้อมูลใหม่หลังจบ Transaction เท่านั้น</p>
                        <p>ต่อไปทดลอง Dirty Read: ผู้ใช้ A แก้ยอดเป็น 0 แล้ว ROLLBACK ส่วนผู้ใช้ B อ่านระหว่างนั้นด้วยระดับปกติ แล้วเปลี่ยนเป็น READ UNCOMMITTED:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/05a-dirty-writer.sql (ผู้ใช้ A)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- ผู้ใช้ A: แก้ยอดเงินเป็น 0 แล้วเปลี่ยนใจ ROLLBACK
UPDATE wallets SET balance = CASE student_id WHEN '6701' THEN 1000 WHEN '6702' THEN 500 WHEN '6703' THEN 200 ELSE 50 END;
START TRANSACTION;
UPDATE wallets SET balance = 0 WHERE student_id = '6701';
DO SLEEP(3);
ROLLBACK;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/05b-dirty-reader.sql (ผู้ใช้ B)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- ผู้ใช้ B: อ่านยอดเงินระหว่างที่ A ยังไม่ COMMIT ด้วยระดับปกติ แล้วลองระดับ READ UNCOMMITTED
SELECT @@transaction_isolation AS level, balance FROM wallets WHERE student_id = '6701';
SET SESSION TRANSACTION ISOLATION LEVEL READ UNCOMMITTED;
SELECT @@transaction_isolation AS level, balance FROM wallets WHERE student_id = '6701';
DO SLEEP(3);
SELECT @@transaction_isolation AS level, balance FROM wallets WHERE student_id = '6701';</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec mysql bash /labs/lab.sh mysql 05a-dirty-writer.sql 05b-dirty-reader.sql</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>[A] +00s | START TRANSACTION
[A] +00s | UPDATE wallets SET balance = 0 WHERE student_id = '6701'
            [B] +01s | SELECT @@transaction_isolation AS level, balance FROM wallets WHERE student_id = '6701'
            [B] +01s | | level           | balance |
            [B] +01s | | REPEATABLE-READ | 1000.00 |
            [B] +01s | SET SESSION TRANSACTION ISOLATION LEVEL READ UNCOMMITTED
            [B] +01s | SELECT @@transaction_isolation AS level, balance FROM wallets WHERE student_id = '6701'
            [B] +01s | | level            | balance |
            [B] +01s | | READ-UNCOMMITTED |    0.00 |
[A] +03s | DO SLEEP(3)
[A] +03s | ROLLBACK
            [B] +04s | DO SLEEP(3)
            [B] +04s | SELECT @@transaction_isolation AS level, balance FROM wallets WHERE student_id = '6701'
            [B] +04s | | level            | balance |
            [B] +04s | | READ-UNCOMMITTED | 1000.00 |</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> ที่ระดับ READ UNCOMMITTED ผู้ใช้ B เห็นยอด <strong>0.00</strong> ซึ่งเป็นค่าที่ไม่เคยถูก COMMIT และ 3 วินาทีต่อมาค่านั้นก็หายไป ถ้า B นำค่า 0 ไปตัดสินใจ (เช่น ปฏิเสธการซื้อของ) ก็จะผิด ระดับนี้จึงแทบไม่มีที่ใช้ในงานจริง</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mysql">MySQL</span> Lost Update และการแก้ด้วย SELECT ... FOR UPDATE</strong>
                        <p>ผู้ใช้ 2 คนลงทะเบียนวิชา WEB302 (มีผู้ลงทะเบียนแล้ว 3 คน) พร้อมกัน ด้วยวิธีที่โปรแกรมจำนวนมากใช้ คือ <strong>อ่านค่ามาเก็บในตัวแปร แล้วเขียนค่าใหม่กลับไป</strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/06a-lost-update.sql (ผู้ใช้ A — ผู้ใช้ B เหมือนกันแต่ไม่มีบรรทัดตั้งค่าเริ่มต้น)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- ผู้ใช้ A: ลงทะเบียน WEB302 แบบ "อ่านค่ามาก่อน แล้วค่อยเขียนค่าใหม่"
UPDATE subject_seats SET enrolled = 3 WHERE subject_id = 'WEB302';
START TRANSACTION;
SELECT enrolled INTO @n FROM subject_seats WHERE subject_id = 'WEB302';
SELECT @n AS i_read;
DO SLEEP(2);
UPDATE subject_seats SET enrolled = @n + 1 WHERE subject_id = 'WEB302';
COMMIT;
SELECT enrolled FROM subject_seats WHERE subject_id = 'WEB302';</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec mysql bash /labs/lab.sh mysql 06a-lost-update.sql 06b-lost-update.sql</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>[A] +00s | UPDATE subject_seats SET enrolled = 3 WHERE subject_id = 'WEB302'
[A] +00s | START TRANSACTION
[A] +00s | SELECT enrolled INTO @n FROM subject_seats WHERE subject_id = 'WEB302'
[A] +00s | SELECT @n AS i_read
[A] +00s | | i_read |
[A] +00s | |      3 |
            [B] +01s | START TRANSACTION
            [B] +01s | SELECT enrolled INTO @n FROM subject_seats WHERE subject_id = 'WEB302'
            [B] +01s | SELECT @n AS i_read
            [B] +01s | | i_read |
            [B] +01s | |      3 |
[A] +02s | DO SLEEP(2)
[A] +02s | UPDATE subject_seats SET enrolled = @n + 1 WHERE subject_id = 'WEB302'
[A] +02s | COMMIT
[A] +02s | SELECT enrolled FROM subject_seats WHERE subject_id = 'WEB302'
[A] +02s | | enrolled |
[A] +02s | |        4 |
            [B] +03s | DO SLEEP(2)
            [B] +03s | UPDATE subject_seats SET enrolled = @n + 1 WHERE subject_id = 'WEB302'
            [B] +03s | COMMIT
            [B] +03s | SELECT enrolled FROM subject_seats WHERE subject_id = 'WEB302'
            [B] +03s | | enrolled |
            [B] +03s | |        4 |</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> ทั้งสองคนอ่านได้ 3 และต่างคนต่างเขียน 4 ผลสุดท้ายคือ <strong>4 ทั้งที่ลงทะเบียน 2 คน</strong> การลงทะเบียนของ A ถูกเขียนทับ ไม่มี Error ใด ๆ เลย และเกิดขึ้นที่ระดับ REPEATABLE READ ซึ่งเป็นค่าเริ่มต้นของ MySQL</p>
                        <p>แก้ไขโดยเพิ่ม <code class="inline-code">FOR UPDATE</code> ท้ายคำสั่ง SELECT เพียงจุดเดียว (ไฟล์ <code class="inline-code">07a-for-update.sql</code> และ <code class="inline-code">07b-for-update.sql</code>):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec mysql bash /labs/lab.sh mysql 07a-for-update.sql 07b-for-update.sql</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>[A] +00s | UPDATE subject_seats SET enrolled = 3 WHERE subject_id = 'WEB302'
[A] +00s | START TRANSACTION
[A] +00s | SELECT enrolled INTO @n FROM subject_seats WHERE subject_id = 'WEB302' FOR UPDATE
[A] +00s | SELECT @n AS i_read
[A] +00s | | i_read |
[A] +00s | |      3 |
            [B] +01s | START TRANSACTION
[A] +02s | DO SLEEP(2)
[A] +02s | UPDATE subject_seats SET enrolled = @n + 1 WHERE subject_id = 'WEB302'
            [B] +02s | SELECT enrolled INTO @n FROM subject_seats WHERE subject_id = 'WEB302' FOR UPDATE
[A] +02s | COMMIT
[A] +02s | SELECT enrolled FROM subject_seats WHERE subject_id = 'WEB302'
            [B] +02s | SELECT @n AS i_read
[A] +02s | | enrolled |
            [B] +02s | | i_read |
[A] +02s | |        4 |
            [B] +02s | |      4 |
            [B] +04s | DO SLEEP(2)
            [B] +04s | UPDATE subject_seats SET enrolled = @n + 1 WHERE subject_id = 'WEB302'
            [B] +04s | COMMIT
            [B] +04s | SELECT enrolled FROM subject_seats WHERE subject_id = 'WEB302'
            [B] +04s | | enrolled |
            [B] +04s | |        5 |</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> คำสั่ง SELECT ... FOR UPDATE ของ B ต้องรอจนวินาทีที่ 2 เมื่อ A COMMIT แล้วจึงอ่านได้ <strong>4</strong> (ค่าล่าสุด) และเขียน 5 ผลสุดท้ายถูกต้อง อีกวิธีที่ดีกว่าเมื่อทำได้คือให้ฐานข้อมูลคำนวณเองในคำสั่งเดียว <code class="inline-code">UPDATE subject_seats SET enrolled = enrolled + 1</code> ซึ่งไม่ต้องอ่านค่ามาก่อน</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mysql">MySQL</span> สร้าง Deadlock</strong>
                        <p>ผู้ใช้ A โอนเงินจาก 6701 ไป 6702 ขณะที่ผู้ใช้ B โอนจาก 6702 ไป 6701 ในเวลาเดียวกัน ทั้งสองจึงล็อกแถวในลำดับกลับกัน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/08a-deadlock.sql (ผู้ใช้ A)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- ผู้ใช้ A: โอนเงิน 6701 -&gt; 6702 (ล็อก 6701 ก่อน แล้วจึงล็อก 6702)
UPDATE wallets SET balance = CASE student_id WHEN '6701' THEN 1000 WHEN '6702' THEN 500 WHEN '6703' THEN 200 ELSE 50 END;
START TRANSACTION;
UPDATE wallets SET balance = balance - 100 WHERE student_id = '6701';
DO SLEEP(2);
UPDATE wallets SET balance = balance + 100 WHERE student_id = '6702';
COMMIT;
SELECT student_id, balance FROM wallets WHERE student_id IN ('6701', '6702');</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/08b-deadlock.sql (ผู้ใช้ B)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- ผู้ใช้ B: โอนเงิน 6702 -&gt; 6701 (ล็อก 6702 ก่อน แล้วจึงล็อก 6701) ลำดับกลับกันกับ A
START TRANSACTION;
UPDATE wallets SET balance = balance - 50 WHERE student_id = '6702';
DO SLEEP(2);
UPDATE wallets SET balance = balance + 50 WHERE student_id = '6701';
COMMIT;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec mysql bash /labs/lab.sh mysql 08a-deadlock.sql 08b-deadlock.sql</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>[A] +00s | START TRANSACTION
[A] +00s | UPDATE wallets SET balance = balance - 100 WHERE student_id = '6701'
            [B] +01s | START TRANSACTION
            [B] +01s | UPDATE wallets SET balance = balance - 50 WHERE student_id = '6702'
[A] +02s | DO SLEEP(2)
            [B] +03s | DO SLEEP(2)
[A] +03s | UPDATE wallets SET balance = balance + 100 WHERE student_id = '6702'
            [B] +03s | UPDATE wallets SET balance = balance + 50 WHERE student_id = '6701'
[A] +03s | COMMIT
            [B] +03s | ERROR 1213 (40001) at line 5: Deadlock found when trying to get lock; try restarting transaction
[A] +03s | SELECT student_id, balance FROM wallets WHERE student_id IN ('6701', '6702')
            [B] +03s | COMMIT
[A] +03s | | student_id | balance |
[A] +03s | | 6701       |  900.00 |
[A] +03s | | 6702       |  600.00 |</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> ในวินาทีที่ 3 เมื่อทั้งสองฝ่ายขอ Lock ของอีกฝ่าย InnoDB ตรวจพบวงรอทันที และเลือกยกเลิก Transaction ของ B ด้วย <strong>ERROR 1213 (40001)</strong> งานของ B ทั้งหมดถูก ROLLBACK (คำสั่ง COMMIT ที่ตามมาจึงไม่มีอะไรให้บันทึก) ส่วน A ทำงานต่อจนสำเร็จ ผลสุดท้ายมีเพียงการโอนของ A (900 / 600) โปรแกรมของ B ต้องทำรายการใหม่ ดูรายละเอียดของ Deadlock ล่าสุดได้ด้วย <code class="inline-code">SHOW ENGINE INNODB STATUS\G</code> (หัวข้อ LATEST DETECTED DEADLOCK)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-php">PHP</span> โปรแกรมโอนเงินที่ใช้ Transaction อย่างถูกต้อง</strong>
                        <p>โปรแกรมนี้รวมทุกหลักการของหน่วย: ครอบงานด้วย Transaction, ล็อกแถวล่วงหน้าด้วย FOR UPDATE <strong>เรียงตามรหัส</strong> เพื่อไม่ให้เกิด Deadlock, ROLLBACK เมื่อผิดพลาด และลองใหม่เมื่อชนกับ Transaction อื่น:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/transfer.php</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>&lt;?php
// โอนเงินระหว่างกระเป๋าด้วย Transaction (PDO + MySQL)
// ใช้: php transfer.php &lt;ผู้โอน&gt; &lt;ผู้รับ&gt; &lt;จำนวนเงิน&gt;
[$from, $to, $amount] = [$argv[1] ?? '6701', $argv[2] ?? '6702', (float)($argv[3] ?? 100)];

$pdo = new PDO('mysql:host=mysql;dbname=college;charset=utf8mb4', 'root', 'lab1234', [
    PDO::ATTR_ERRMODE =&gt; PDO::ERRMODE_EXCEPTION,   // ให้ทุกข้อผิดพลาดกลายเป็น Exception
]);

function transfer(PDO $pdo, string $from, string $to, float $amount): void
{
    $pdo-&gt;beginTransaction();
    try {
        // ล็อกแถวของทั้งสองกระเป๋า "เรียงตามรหัสเสมอ" เพื่อไม่ให้เกิด Deadlock
        $lock = $pdo-&gt;prepare('SELECT student_id, balance FROM wallets WHERE student_id IN (?, ?) ORDER BY student_id FOR UPDATE');
        $lock-&gt;execute([$from, $to]);
        $rows = $lock-&gt;fetchAll(PDO::FETCH_KEY_PAIR);
        if (!isset($rows[$from])) throw new RuntimeException("ไม่พบกระเป๋าเงินของผู้โอน $from");
        if (!isset($rows[$to]))   throw new RuntimeException("ไม่พบกระเป๋าเงินของผู้รับ $to");
        if ($rows[$from] &lt; $amount) throw new RuntimeException("ยอดเงินไม่พอ (มี {$rows[$from]} บาท)");

        $pdo-&gt;prepare('UPDATE wallets SET balance = balance - ? WHERE student_id = ?')-&gt;execute([$amount, $from]);
        $pdo-&gt;prepare('UPDATE wallets SET balance = balance + ? WHERE student_id = ?')-&gt;execute([$amount, $to]);
        $pdo-&gt;prepare('INSERT INTO wallet_tx (from_id, to_id, amount) VALUES (?, ?, ?)')-&gt;execute([$from, $to, $amount]);
        $pdo-&gt;commit();
    } catch (Throwable $e) {
        $pdo-&gt;rollBack();          // ผิดพลาดที่ขั้นใดก็ตาม ยกเลิกทั้งหมด
        throw $e;
    }
}

for ($try = 1; $try &lt;= 3; $try++) {
    try {
        transfer($pdo, $from, $to, $amount);
        echo "โอนเงิน $amount บาท จาก $from ไป $to สำเร็จ\n";
        break;
    } catch (PDOException $e) {
        // Deadlock (1213) และรอ Lock นานเกิน (1205) เป็นข้อผิดพลาดชั่วคราว: ลองใหม่ได้
        if (in_array($e-&gt;errorInfo[1] ?? 0, [1213, 1205]) &amp;&amp; $try &lt; 3) {
            echo "ครั้งที่ $try: ชนกับ Transaction อื่น กำลังลองใหม่...\n";
            usleep(200000);
            continue;
        }
        echo "ไม่สำเร็จ: {$e-&gt;getMessage()}\n";
        break;
    } catch (RuntimeException $e) {
        echo "ไม่สำเร็จ: {$e-&gt;getMessage()} (ยกเลิกรายการแล้ว)\n";
        break;
    }
}

foreach ($pdo-&gt;query('SELECT student_id, balance FROM wallets ORDER BY student_id') as $r) {
    echo "  {$r['student_id']}: {$r['balance']}\n";
}
echo '  รวม: ' . $pdo-&gt;query('SELECT SUM(balance) FROM wallets')-&gt;fetchColumn() . "\n";</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec mysql bash /labs/lab.sh mysql 01-mysql-schema.sql
docker compose run --rm app php /app/transfer.php 6701 6702 250
docker compose run --rm app php /app/transfer.php 6704 6701 500
docker compose run --rm app php /app/transfer.php 6701 6799 100</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>โอนเงิน 250 บาท จาก 6701 ไป 6702 สำเร็จ
  6701: 750.00
  6702: 750.00
  6703: 200.00
  6704: 50.00
  รวม: 1750.00

ไม่สำเร็จ: ยอดเงินไม่พอ (มี 50.00 บาท) (ยกเลิกรายการแล้ว)
  6701: 750.00
  6702: 750.00
  6703: 200.00
  6704: 50.00
  รวม: 1750.00

ไม่สำเร็จ: ไม่พบกระเป๋าเงินของผู้รับ 6799 (ยกเลิกรายการแล้ว)
  6701: 750.00
  6702: 750.00
  6703: 200.00
  6704: 50.00
  รวม: 1750.00</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> ทั้งกรณีเงินไม่พอและกรณีไม่พบผู้รับ ยอดเงินไม่เปลี่ยนและยอดรวมยังเป็น 1,750 เสมอ ผู้เขียนทดลองรันโปรแกรม 2 ตัวพร้อมกันในทิศทางตรงข้าม (6701 → 6702 และ 6702 → 6701) ทั้งสองรายการสำเร็จโดยไม่เกิด Deadlock เพราะทั้งคู่ล็อกแถว 6701 ก่อน 6702 เสมอ (ถ้าพบ warning เรื่อง <code class="inline-code">configs.mysql_client.mode</code> ไม่ต้องสนใจ)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-pg">PostgreSQL</span> การทดลองชุดเดียวกัน และจุดที่ต่างจาก MySQL</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/10-pg-basics.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- พื้นฐาน Transaction ของ PostgreSQL (ผู้ใช้คนเดียว) เทียบกับ MySQL ในไฟล์ 02
SHOW transaction_isolation;

-- 1) คำสั่งที่ผิดพลาดทำให้ทั้ง Transaction ใช้ต่อไม่ได้ และ COMMIT กลายเป็น ROLLBACK
BEGIN;
UPDATE wallets SET balance = balance - 300 WHERE student_id = '6701';
INSERT INTO wallet_tx (from_id, to_id, amount) VALUES ('6701', '6799', 300);
SELECT student_id, balance FROM wallets WHERE student_id = '6701';
COMMIT;
SELECT SUM(balance) AS total FROM wallets;

-- 2) SAVEPOINT ช่วยให้ทำงานต่อได้หลังเกิดข้อผิดพลาด
BEGIN;
UPDATE wallets SET balance = balance + 10 WHERE student_id = '6703';
SAVEPOINT sp1;
INSERT INTO wallet_tx (from_id, to_id, amount) VALUES ('6703', '6799', 10);
ROLLBACK TO SAVEPOINT sp1;
COMMIT;
SELECT student_id, balance FROM wallets WHERE student_id = '6703';

-- 3) คำสั่ง DDL อยู่ใน Transaction ได้ และ ROLLBACK ได้ (ต่างจาก MySQL)
BEGIN;
UPDATE wallets SET balance = 1 WHERE student_id = '6704';
CREATE TABLE tmp_demo (id INT);
DROP TABLE wallet_tx;
ROLLBACK;
SELECT student_id, balance FROM wallets WHERE student_id = '6704';
SELECT to_regclass('tmp_demo') AS tmp_demo, to_regclass('wallet_tx') AS wallet_tx;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec postgres bash /labs/lab.sh pg 09-pg-schema.sql
docker compose exec postgres bash /labs/lab.sh pg 10-pg-basics.sql</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SHOW transaction_isolation;
 transaction_isolation
-----------------------
 read committed
(1 row)
BEGIN;
BEGIN
UPDATE wallets SET balance = balance - 300 WHERE student_id = '6701';
UPDATE 1
INSERT INTO wallet_tx (from_id, to_id, amount) VALUES ('6701', '6799', 300);
ERROR:  insert or update on table "wallet_tx" violates foreign key constraint "wallet_tx_to_id_fkey"
DETAIL:  Key (to_id)=(6799) is not present in table "wallets".
SELECT student_id, balance FROM wallets WHERE student_id = '6701';
ERROR:  current transaction is aborted, commands ignored until end of transaction block
COMMIT;
ROLLBACK
SELECT SUM(balance) AS total FROM wallets;
  total
---------
 1750.00
(1 row)
BEGIN;
BEGIN
UPDATE wallets SET balance = balance + 10 WHERE student_id = '6703';
UPDATE 1
SAVEPOINT sp1;
SAVEPOINT
INSERT INTO wallet_tx (from_id, to_id, amount) VALUES ('6703', '6799', 10);
ERROR:  insert or update on table "wallet_tx" violates foreign key constraint "wallet_tx_to_id_fkey"
DETAIL:  Key (to_id)=(6799) is not present in table "wallets".
ROLLBACK TO SAVEPOINT sp1;
ROLLBACK
COMMIT;
COMMIT
SELECT student_id, balance FROM wallets WHERE student_id = '6703';
 student_id | balance
------------+---------
 6703       |  210.00
(1 row)
BEGIN;
BEGIN
UPDATE wallets SET balance = 1 WHERE student_id = '6704';
UPDATE 1
CREATE TABLE tmp_demo (id INT);
CREATE TABLE
DROP TABLE wallet_tx;
DROP TABLE
ROLLBACK;
ROLLBACK
SELECT student_id, balance FROM wallets WHERE student_id = '6704';
 student_id | balance
------------+---------
 6704       |   50.00
(1 row)
SELECT to_regclass('tmp_demo') AS tmp_demo, to_regclass('wallet_tx') AS wallet_tx;
 tmp_demo | wallet_tx
----------+-----------
          | wallet_tx
(1 row)</pre>
</div>
                        <p class="observe">🔍 <strong>เทียบกับ MySQL ในขั้นตอนที่ 2:</strong> (1) หลังคำสั่งผิดพลาด PostgreSQL ปฏิเสธคำสั่งถัดไป และคำสั่ง COMMIT ตอบกลับว่า <strong>ROLLBACK</strong> ยอดรวมจึงยังเป็น 1,750 (2) ใช้ SAVEPOINT เพื่อทำงานต่อหลังข้อผิดพลาดได้ (3) CREATE TABLE และ DROP TABLE ถูกยกเลิกไปพร้อมกับ ROLLBACK: ตาราง tmp_demo ไม่ถูกสร้าง และ wallet_tx ยังอยู่</p>
                        <p>ทดลอง 2 ผู้ใช้: อ่านซ้ำที่ระดับ READ COMMITTED (ค่าเริ่มต้นของ PostgreSQL) เทียบกับ REPEATABLE READ (สำหรับ psql เวลาหน้าบรรทัดคำสั่งคือเวลาที่ <strong>เริ่ม</strong> คำสั่ง):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec postgres bash /labs/lab.sh pg 11a-reader-read-committed.sql 11b-writer.sql
docker compose exec postgres bash /labs/lab.sh pg 11a-reader-repeatable-read.sql 11b-writer.sql</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output รอบที่ 2: REPEATABLE READ (รอบที่ 1 การอ่านครั้งที่สองได้ 1000.00 และ 1 รายการ)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>[A] +00s | UPDATE wallets SET balance = 500 WHERE student_id = '6702';
[A] +00s | UPDATE 1
[A] +00s | DELETE FROM wallet_tx;
[A] +00s | DELETE 1
[A] +00s | BEGIN ISOLATION LEVEL REPEATABLE READ;
[A] +00s | BEGIN
[A] +00s | SELECT balance, (SELECT COUNT(*) FROM wallet_tx) AS tx_rows FROM wallets WHERE student_id = '6702';
[A] +00s |  balance | tx_rows
[A] +00s |   500.00 |       0
[A] +00s | DO $$ BEGIN PERFORM pg_sleep(3); END $$;
            [B] +01s | UPDATE wallets SET balance = balance + 500 WHERE student_id = '6702';
            [B] +01s | UPDATE 1
            [B] +01s | INSERT INTO wallet_tx (from_id, to_id, amount) VALUES ('6701', '6702', 500);
            [B] +01s | INSERT 0 1
[A] +03s | DO
[A] +03s | SELECT balance, (SELECT COUNT(*) FROM wallet_tx) AS tx_rows FROM wallets WHERE student_id = '6702';
[A] +03s |  balance | tx_rows
[A] +03s |   500.00 |       0
[A] +03s | COMMIT;
[A] +03s | COMMIT</pre>
</div>
                        <p>Lost Update ที่ระดับ REPEATABLE READ: ใช้วิธี "อ่านแล้วเขียนกลับ" แบบเดียวกับขั้นตอนที่ 5 (<code class="inline-code">\gset</code> ของ psql เก็บผลลัพธ์ไว้ในตัวแปร <code class="inline-code">:n</code>):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/12a-pg-lost-update.sql (ผู้ใช้ A)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- ผู้ใช้ A: ลงทะเบียน WEB302 แบบ "อ่านค่ามาก่อน แล้วค่อยเขียนค่าใหม่" ที่ระดับ REPEATABLE READ
UPDATE subject_seats SET enrolled = 3 WHERE subject_id = 'WEB302';
BEGIN ISOLATION LEVEL REPEATABLE READ;
SELECT enrolled AS n FROM subject_seats WHERE subject_id = 'WEB302' \gset
\echo i_read = :n
DO $$ BEGIN PERFORM pg_sleep(2); END $$;
UPDATE subject_seats SET enrolled = :n + 1 WHERE subject_id = 'WEB302';
COMMIT;
SELECT enrolled FROM subject_seats WHERE subject_id = 'WEB302';</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec postgres bash /labs/lab.sh pg 12a-pg-lost-update.sql 12b-pg-lost-update.sql</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>[A] +00s | UPDATE subject_seats SET enrolled = 3 WHERE subject_id = 'WEB302';
[A] +00s | UPDATE 1
[A] +00s | BEGIN ISOLATION LEVEL REPEATABLE READ;
[A] +00s | BEGIN
[A] +00s | SELECT enrolled AS n FROM subject_seats WHERE subject_id = 'WEB302'
[A] +00s | i_read = 3
[A] +00s | DO $$ BEGIN PERFORM pg_sleep(2); END $$;
            [B] +01s | BEGIN ISOLATION LEVEL REPEATABLE READ;
            [B] +01s | BEGIN
            [B] +01s | SELECT enrolled AS n FROM subject_seats WHERE subject_id = 'WEB302'
            [B] +01s | i_read = 3
            [B] +01s | DO $$ BEGIN PERFORM pg_sleep(2); END $$;
[A] +02s | DO
[A] +02s | UPDATE subject_seats SET enrolled = 3 + 1 WHERE subject_id = 'WEB302';
[A] +02s | UPDATE 1
[A] +02s | COMMIT;
[A] +02s | COMMIT
[A] +02s | SELECT enrolled FROM subject_seats WHERE subject_id = 'WEB302';
[A] +02s |  enrolled
[A] +02s |         4
            [B] +03s | DO
            [B] +03s | UPDATE subject_seats SET enrolled = 3 + 1 WHERE subject_id = 'WEB302';
            [B] +03s | ERROR:  could not serialize access due to concurrent update
            [B] +03s | COMMIT;
            [B] +03s | ROLLBACK
            [B] +03s | SELECT enrolled FROM subject_seats WHERE subject_id = 'WEB302';
            [B] +03s |  enrolled
            [B] +03s |         4</pre>
</div>
                        <p class="observe">🔍 <strong>ต่างจาก MySQL อย่างชัดเจน:</strong> PostgreSQL ไม่ยอมให้ B เขียนทับ แต่แจ้ง <code class="inline-code">ERROR: could not serialize access due to concurrent update</code> (SQLSTATE 40001) แล้วยกเลิก Transaction ของ B ตัวนับจึงเป็น 4 ซึ่งตรงกับความจริงว่ามีเพียง A ที่ลงทะเบียนสำเร็จ โปรแกรมของ B ต้องทำรายการใหม่ (จะอ่านได้ 4 แล้วเขียน 5) ส่วนที่ระดับ READ COMMITTED ซึ่งเป็นค่าเริ่มต้น PostgreSQL ก็เกิด Lost Update ได้เช่นเดียวกับ MySQL จึงยังต้องใช้ FOR UPDATE</p>
                        <p>Deadlock และ 3 วิธีที่ไม่ต้องรอ Lock แบบไม่มีกำหนด:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec postgres bash /labs/lab.sh pg 13a-pg-deadlock.sql 13b-pg-deadlock.sql
docker compose exec postgres bash /labs/lab.sh pg 14a-pg-lock-holder.sql 14b-pg-nowait.sql</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output ของ 13 (Deadlock)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>[A] +00s | UPDATE wallets SET balance = 1000 WHERE student_id = '6701';
[A] +00s | UPDATE 1
[A] +00s | UPDATE wallets SET balance = 500 WHERE student_id = '6702';
[A] +00s | UPDATE 1
[A] +00s | BEGIN;
[A] +00s | BEGIN
[A] +00s | UPDATE wallets SET balance = balance - 100 WHERE student_id = '6701';
[A] +00s | UPDATE 1
[A] +00s | DO $$ BEGIN PERFORM pg_sleep(2); END $$;
            [B] +01s | BEGIN;
            [B] +01s | BEGIN
            [B] +01s | UPDATE wallets SET balance = balance - 50 WHERE student_id = '6702';
            [B] +01s | UPDATE 1
            [B] +01s | DO $$ BEGIN PERFORM pg_sleep(2); END $$;
[A] +02s | DO
[A] +02s | UPDATE wallets SET balance = balance + 100 WHERE student_id = '6702';
            [B] +03s | DO
            [B] +03s | UPDATE wallets SET balance = balance + 50 WHERE student_id = '6701';
            [B] +04s | ERROR:  deadlock detected
[A] +04s | UPDATE 1
            [B] +04s | DETAIL:  Process 261 waits for ShareLock on transaction 786; blocked by process 247.
[A] +04s | COMMIT;
            [B] +04s | Process 247 waits for ShareLock on transaction 787; blocked by process 261.
[A] +04s | COMMIT
            [B] +04s | HINT:  See server log for query details.
[A] +04s | SELECT student_id, balance FROM wallets WHERE student_id IN ('6701', '6702') ORDER BY student_id;
            [B] +04s | CONTEXT:  while updating tuple (0,12) in relation "wallets"
[A] +04s |  student_id | balance
            [B] +04s | COMMIT;
            [B] +04s | ROLLBACK
[A] +04s |  6701       |  900.00
[A] +04s |  6702       |  600.00</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/14b-pg-nowait.sql (ผู้ใช้ B)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- ผู้ใช้ B: 3 วิธีรับมือเมื่อแถวที่ต้องการถูกล็อกอยู่ โดยไม่ต้องรอไม่มีกำหนด
-- 1) NOWAIT: ไม่รอ แจ้ง Error ทันที
SELECT student_id, balance FROM wallets WHERE student_id = '6701' FOR UPDATE NOWAIT;
-- 2) SKIP LOCKED: ข้ามแถวที่ถูกล็อก ไปหยิบแถวถัดไป (ใช้ทำคิวงาน)
SELECT student_id, balance FROM wallets ORDER BY student_id LIMIT 1 FOR UPDATE SKIP LOCKED;
-- 3) lock_timeout: รอได้ไม่เกินเวลาที่กำหนด
SET lock_timeout = '1s';
UPDATE wallets SET balance = balance + 1 WHERE student_id = '6701';</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output ของ 14 (NOWAIT / SKIP LOCKED / lock_timeout)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>[A] +00s | BEGIN;
[A] +00s | BEGIN
[A] +00s | SELECT student_id, balance FROM wallets WHERE student_id = '6701' FOR UPDATE;
[A] +00s |  student_id | balance
[A] +00s |  6701       |  900.00
[A] +00s | DO $$ BEGIN PERFORM pg_sleep(4); END $$;
            [B] +01s | SELECT student_id, balance FROM wallets WHERE student_id = '6701' FOR UPDATE NOWAIT;
            [B] +01s | ERROR:  could not obtain lock on row in relation "wallets"
            [B] +01s | SELECT student_id, balance FROM wallets ORDER BY student_id LIMIT 1 FOR UPDATE SKIP LOCKED;
            [B] +01s |  student_id | balance
            [B] +01s |  6702       |  600.00
            [B] +01s | SET lock_timeout = '1s';
            [B] +01s | SET
            [B] +01s | UPDATE wallets SET balance = balance + 1 WHERE student_id = '6701';
            [B] +02s | ERROR:  canceling statement due to lock timeout
            [B] +02s | CONTEXT:  while updating tuple (0,14) in relation "wallets"
[A] +04s | DO
[A] +04s | COMMIT;
[A] +04s | COMMIT</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> PostgreSQL รอ 1 วินาที (ค่า <code class="inline-code">deadlock_timeout</code>) ก่อนตรวจหา Deadlock จึงเห็น Error ในวินาทีที่ 4 พร้อมรายละเอียดว่า Process ใดรอ Process ใด ส่วนการทดลองที่ 14: <code class="inline-code">NOWAIT</code> แจ้ง Error ทันที, <code class="inline-code">SKIP LOCKED</code> ข้ามแถว 6701 ที่ถูกล็อกไปได้แถว 6702 และ <code class="inline-code">lock_timeout</code> ยกเลิกคำสั่งหลังรอครบ 1 วินาที (เลขในบรรทัด DETAIL และ CONTEXT จะต่างไปในแต่ละเครื่อง)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 9</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mssql">SQL Server</span> (เสริม) XACT_ABORT และ TRY...CATCH, สรุปผล และปิดห้องปฏิบัติการ</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/15-mssql-transactions.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- Transaction ใน SQL Server (T-SQL): @@TRANCOUNT, XACT_ABORT, SAVE TRANSACTION และ TRY...CATCH
SET NOCOUNT ON;
IF DB_ID('college') IS NULL CREATE DATABASE college;
GO
USE college;
DROP TABLE IF EXISTS wallet_tx, wallets;
CREATE TABLE wallets (
  student_id VARCHAR(10) PRIMARY KEY,
  balance    DECIMAL(10,2) NOT NULL CHECK (balance &gt;= 0)
);
CREATE TABLE wallet_tx (
  tx_id   INT IDENTITY PRIMARY KEY,
  from_id VARCHAR(10) NOT NULL REFERENCES wallets(student_id),
  to_id   VARCHAR(10) NOT NULL REFERENCES wallets(student_id),
  amount  DECIMAL(10,2) NOT NULL
);
INSERT INTO wallets VALUES ('6701', 1000), ('6702', 500), ('6703', 200), ('6704', 50);
GO

-- 1) BEGIN TRANSACTION / ROLLBACK และตัวนับ @@TRANCOUNT
SET NOCOUNT ON;
BEGIN TRANSACTION;
UPDATE wallets SET balance = 0;
SELECT @@TRANCOUNT AS open_transactions, SUM(balance) AS total_inside FROM wallets;
ROLLBACK;
SELECT @@TRANCOUNT AS open_transactions, SUM(balance) AS total_after FROM wallets;
GO

-- 2) ค่าเริ่มต้น XACT_ABORT OFF: คำสั่งที่ผิดพลาดไม่ได้ยกเลิก Transaction (เงินหาย 300 บาท)
SET NOCOUNT ON;
SET XACT_ABORT OFF;
BEGIN TRANSACTION;
UPDATE wallets SET balance = balance - 300 WHERE student_id = '6701';
INSERT INTO wallet_tx (from_id, to_id, amount) VALUES ('6701', '6799', 300);
GO
SET NOCOUNT ON;
SELECT @@TRANCOUNT AS open_transactions_after_error;
COMMIT;
SELECT 'XACT_ABORT OFF' AS mode, SUM(balance) AS total FROM wallets;
UPDATE wallets SET balance = balance + 300 WHERE student_id = '6701';
GO

-- 3) XACT_ABORT ON: ผิดพลาดแล้ว ROLLBACK ทั้ง Transaction และหยุดชุดคำสั่งทันที
SET NOCOUNT ON;
SET XACT_ABORT ON;
BEGIN TRANSACTION;
UPDATE wallets SET balance = balance - 300 WHERE student_id = '6701';
INSERT INTO wallet_tx (from_id, to_id, amount) VALUES ('6701', '6799', 300);
COMMIT;
GO
SET NOCOUNT ON;
SELECT 'XACT_ABORT ON' AS mode, @@TRANCOUNT AS open_transactions, SUM(balance) AS total FROM wallets;
GO

-- 4) รูปแบบที่แนะนำ: TRY...CATCH + SAVE TRANSACTION (เทียบได้กับ SAVEPOINT)
SET NOCOUNT ON;
SET XACT_ABORT OFF;
BEGIN TRY
  BEGIN TRANSACTION;
  UPDATE wallets SET balance = balance + 10 WHERE student_id = '6703';
  SAVE TRANSACTION sp1;
  UPDATE wallets SET balance = 0 WHERE student_id = '6704';
  ROLLBACK TRANSACTION sp1;
  UPDATE wallets SET balance = balance - 5000 WHERE student_id = '6702';
  COMMIT;
END TRY
BEGIN CATCH
  IF @@TRANCOUNT &gt; 0 ROLLBACK;
  SELECT ERROR_NUMBER() AS error_number, LEFT(ERROR_MESSAGE(), 60) AS error_message;
END CATCH;
SELECT student_id, balance FROM wallets;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose --profile mssql up -d mssql
docker compose exec mssql /opt/mssql-tools18/bin/sqlcmd -C -S localhost -U sa -P "Lab#12345" -i /labs/15-mssql-transactions.sql -W</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Changed database context to 'college'.
open_transactions total_inside
----------------- ------------
1 .00
open_transactions total_after
----------------- -----------
0 1750.00
Msg 547, Level 16, State 1, Server mssql, Line 7
The INSERT statement conflicted with the FOREIGN KEY constraint "FK__wallet_tx__to_id__...". The conflict occurred in database "college", table "dbo.wallets", column 'student_id'.
The statement has been terminated.
open_transactions_after_error
-----------------------------
1
mode total
---- -----
XACT_ABORT OFF 1450.00
Msg 547, Level 16, State 1, Server mssql, Line 7
The INSERT statement conflicted with the FOREIGN KEY constraint "FK__wallet_tx__to_id__...". The conflict occurred in database "college", table "dbo.wallets", column 'student_id'.
mode open_transactions total
---- ----------------- -----
XACT_ABORT ON 0 1750.00
error_number error_message
------------ -------------
547 The UPDATE statement conflicted with the CHECK constraint "C
student_id balance
---------- -------
6701 1000.00
6702 500.00
6703 200.00
6704 50.00</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> ค่าเริ่มต้นของ SQL Server (XACT_ABORT OFF) ทำงานเหมือน MySQL: หลัง INSERT ผิดพลาด Transaction ยังเปิดอยู่ (<code class="inline-code">@@TRANCOUNT</code> = 1) และ COMMIT ทำให้เงินหาย 300 บาท เมื่อ <code class="inline-code">SET XACT_ABORT ON</code> ข้อผิดพลาดจะยกเลิกทั้ง Transaction ทันที ยอดรวมจึงครบ 1,750 รูปแบบที่แนะนำคือ TRY...CATCH ที่ตรวจ <code class="inline-code">@@TRANCOUNT</code> แล้ว ROLLBACK ในข้อ 4 การหักเงิน 5,000 บาทผิด CHECK (Error 547) จึงยกเลิกทั้งหมด รวมถึงการเพิ่มเงิน 10 บาทของ 6703 ที่ทำไปก่อนหน้า (หลังรอ SQL Server เริ่มทำงานประมาณ 30 วินาทีจึงรันคำสั่ง sqlcmd)</p>
                        <div class="table-scroll">
                        <table class="grading-table wide" style="margin: 15px 0;">
                            <tr><th width="30%">ผลการทดลอง</th><th>MySQL 8.4 (InnoDB)</th><th>PostgreSQL 18</th><th>SQL Server 2025</th></tr>
                            <tr><td>ระดับ Isolation เริ่มต้น</td><td>REPEATABLE-READ</td><td>read committed</td><td>READ COMMITTED</td></tr>
                            <tr><td>คำสั่งผิดพลาดแล้วสั่ง COMMIT</td><td>✖ บันทึกส่วนที่สำเร็จ (เงินหาย)</td><td>✔ กลายเป็น ROLLBACK</td><td>✖ บันทึกส่วนที่สำเร็จ (เว้นแต่ XACT_ABORT ON)</td></tr>
                            <tr><td>DDL กลาง Transaction</td><td>✖ COMMIT ให้เอง</td><td>✔ ROLLBACK ได้</td><td>✔ ROLLBACK ได้</td></tr>
                            <tr><td>อ่านแถวที่ผู้อื่นแก้ค้างอยู่</td><td>ไม่รอ เห็นค่าเดิม</td><td>ไม่รอ เห็นค่าเดิม</td><td>ต้องรอ (ค่าเริ่มต้น ตามเอกสาร)</td></tr>
                            <tr><td>แก้แถวที่ผู้อื่นแก้ค้างอยู่</td><td>รอจนอีกฝ่าย COMMIT</td><td>รอจนอีกฝ่าย COMMIT</td><td>รอ (ตามเอกสาร)</td></tr>
                            <tr><td>อ่านซ้ำที่ READ COMMITTED</td><td>ค่าเปลี่ยน (500 → 1000)</td><td>ค่าเปลี่ยน (500 → 1000)</td><td>—</td></tr>
                            <tr><td>อ่านซ้ำที่ REPEATABLE READ</td><td>ค่าเดิม ไม่เห็นแถวใหม่</td><td>ค่าเดิม ไม่เห็นแถวใหม่</td><td>—</td></tr>
                            <tr><td>Dirty Read ที่ READ UNCOMMITTED</td><td>เกิดจริง (เห็น 0.00)</td><td>ไม่มีระดับนี้</td><td>—</td></tr>
                            <tr><td>อ่านแล้วเขียนกลับพร้อมกัน (REPEATABLE READ)</td><td>✖ Lost Update (ได้ 4)</td><td>✔ ผู้เขียนทีหลังได้ Error 40001</td><td>—</td></tr>
                            <tr><td>ใช้ SELECT ... FOR UPDATE</td><td>✔ ถูกต้อง (ได้ 5)</td><td>✔ (รองรับ NOWAIT / SKIP LOCKED)</td><td>ใช้ WITH (UPDLOCK)</td></tr>
                            <tr><td>Deadlock</td><td>ERROR 1213 ตรวจพบทันที</td><td>ERROR 40P01 หลังรอ 1 วินาที</td><td>Msg 1205 (ตามเอกสาร)</td></tr>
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
                                <li><strong><code>ERROR: current transaction is aborted, commands ignored until end of transaction block</code> (PostgreSQL 25P02)</strong> — มีคำสั่งก่อนหน้าใน Transaction ผิดพลาด ให้สั่ง <code>ROLLBACK</code> แล้วเริ่มใหม่ หรือ <code>ROLLBACK TO SAVEPOINT</code> ถ้าบันทึกจุดไว้</li>
                                <li><strong><code>WARNING: there is no transaction in progress</code> / <code>SAVEPOINT can only be used in transaction blocks</code></strong> — สั่ง COMMIT, ROLLBACK หรือ SAVEPOINT โดยไม่ได้ BEGIN ก่อน (หรือ Transaction จบไปแล้ว)</li>
                                <li><strong>ข้อมูลหายหลังปิดโปรแกรม หรือผู้อื่นไม่เห็นข้อมูลที่เพิ่งแก้</strong> — ลืม COMMIT (โดยเฉพาะเครื่องมือที่ปิด Autocommit) การเชื่อมต่อที่หลุดก่อน COMMIT จะถูก ROLLBACK</li>
                                <li><strong>คำสั่ง UPDATE / DELETE ค้างนานไม่ตอบกลับ</strong> — กำลังรอ Lock จาก Transaction อื่นที่ยังไม่ปิด ตรวจว่ามีหน้าต่างใดเปิด Transaction ค้างไว้ (MySQL: <code>SELECT * FROM information_schema.innodb_trx;</code> PostgreSQL: <code>SELECT pid, state, query FROM pg_stat_activity WHERE state LIKE 'idle in transaction%';</code>)</li>
                                <li><strong><code>ERROR 1205 (HY000): Lock wait timeout exceeded; try restarting transaction</code> (MySQL)</strong> — รอ Lock เกิน 50 วินาที สาเหตุเดียวกับข้อก่อนหน้า ให้หา Transaction ที่ค้างแล้วปิด และทำ Transaction ให้สั้นลง</li>
                                <li><strong><code>ERROR 1213 (40001): Deadlock found when trying to get lock</code> / <code>ERROR: deadlock detected</code></strong> — ทำ Transaction ใหม่ได้ทันที และแก้ที่ต้นเหตุด้วยการล็อกตามลำดับเดียวกัน (รูปที่ 6.6)</li>
                                <li><strong><code>ERROR: could not serialize access due to concurrent update</code> (PostgreSQL 40001)</strong> — เกิดที่ระดับ REPEATABLE READ / SERIALIZABLE เมื่อมีผู้อื่นแก้แถวเดียวกันไปก่อน ให้ทำ Transaction ใหม่</li>
                                <li><strong><code>ERROR: cannot execute UPDATE in a read-only transaction</code></strong> — Transaction ถูกกำหนดเป็น READ ONLY</li>
                                <li><strong>ROLLBACK แล้วข้อมูลไม่กลับ (MySQL)</strong> — ตารางเป็น MyISAM (ตรวจด้วย <code>SHOW TABLE STATUS</code>) หรือมีคำสั่ง DDL แทรกกลางทำให้ COMMIT ไปแล้ว หรือไม่ได้สั่ง START TRANSACTION จึงเป็น Autocommit</li>
                                <li><strong><code>SET TRANSACTION ISOLATION LEVEL must be called before any query</code> (PostgreSQL)</strong> — ต้องกำหนดระดับเป็นคำสั่งแรกหลัง BEGIN หรือใช้ <code>BEGIN ISOLATION LEVEL ...</code></li>
                                <li><strong>ผลของ lab.sh ไม่ตรงกับตัวอย่าง</strong> — ผลขึ้นกับจังหวะเวลา ถ้าเครื่องช้ามากผู้ใช้ B อาจเริ่มไม่ทัน ให้รันซ้ำ หรือเพิ่มค่า SLEEP ในไฟล์ของผู้ใช้ A</li>
                                <li><strong>Run SQL ในหน้าเว็บให้ผลไม่ตรงกับคำอธิบาย</strong> — มี Transaction ค้างจากกล่องก่อนหน้า (ดูสถานะ 🔓 / ⛔) หรือรันข้ามลำดับ ให้รัน <code>ROLLBACK;</code> หรือกด "↺ คืนค่าฐานข้อมูลตัวอย่าง" แล้วรันใหม่ตามลำดับ</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล (Assignment)</h3>
                <p><strong>ใบงานที่ 6: ออกแบบและทดสอบ Transaction สำหรับระบบสหกรณ์วิทยาลัย</strong></p>
                <br>
                <p><strong>สถานการณ์:</strong> สหกรณ์วิทยาลัยจะเปิดให้นักศึกษาซื้อสินค้าด้วยกระเป๋าเงินอิเล็กทรอนิกส์ ในช่วงพักเที่ยงจะมีผู้ซื้อพร้อมกันจำนวนมาก ระบบต้องไม่ทำให้เงินหาย และต้องไม่ขายสินค้าเกินจำนวนที่มี</p>
                <p><strong>คำสั่ง:</strong> เขียนคำสั่ง SQL ลงไฟล์ <code class="inline-code">assignment6.sql</code> ทดสอบด้วย Run SQL ในหน้าเว็บ (PostgreSQL)</p>
                <ul style="margin-left: 20px;">
                    <li><strong>เตรียมข้อมูล:</strong> สร้างตาราง <code class="inline-code">products</code> (รหัส ชื่อ ราคา จำนวนคงเหลือที่ห้ามติดลบ) และ <code class="inline-code">orders</code> (เลขที่ รหัสนักศึกษา รหัสสินค้า จำนวน ยอดเงิน เวลา) พร้อมสินค้าอย่างน้อย 3 รายการ</li>
                    <li><strong>Transaction 1: ซื้อสินค้า</strong> เขียน Transaction ที่ (1) ตัดสต็อก (2) หักเงินจากกระเป๋า (3) เพิ่มแถวใน orders แล้ว COMMIT พร้อมแสดงข้อมูลก่อนและหลัง</li>
                    <li><strong>Transaction 2: กรณีผิดพลาด</strong> ทดสอบ 2 กรณี คือ เงินไม่พอ และสินค้าไม่พอ แสดงให้เห็นว่าหลัง ROLLBACK ทั้งสต็อก ยอดเงิน และ orders ไม่เปลี่ยน และอธิบายว่า Constraint ใดเป็นผู้ปฏิเสธ</li>
                    <li><strong>Transaction 3: SAVEPOINT</strong> ซื้อสินค้า 3 รายการใน Transaction เดียว โดยรายการที่ 2 สินค้าหมด ให้ย้อนกลับเฉพาะรายการนั้นแล้วซื้อรายการที่ 3 ต่อจนสำเร็จ</li>
                    <li><strong>Procedure:</strong> เขียน <code class="inline-code">sp_buy(p_student, p_product, p_qty)</code> ที่ล็อกแถวสินค้าและกระเป๋าเงินด้วย <code class="inline-code">FOR UPDATE</code> ตรวจเงื่อนไขพร้อมข้อความผิดพลาดที่ชัดเจน และทดสอบทั้งกรณีสำเร็จและไม่สำเร็จ</li>
                    <li><strong>ทดลอง 2 ผู้ใช้ใน Transaction Lab (MySQL):</strong> เขียนสคริปต์คู่ <code class="inline-code">a</code> / <code class="inline-code">b</code> ที่ผู้ใช้ 2 คนซื้อสินค้าชิ้นสุดท้ายพร้อมกัน (1) แบบอ่านสต็อกมาก่อนแล้วเขียนกลับ ให้เห็นว่าขายเกิน และ (2) แบบแก้ไขแล้ว แสดงผลจาก <code class="inline-code">lab.sh</code> ทั้งสองแบบ</li>
                    <li><strong>ทดลอง Deadlock:</strong> สร้างสคริปต์คู่ที่ทำให้เกิด Deadlock ระหว่างตาราง products กับ wallets บันทึกข้อความ Error แล้วแก้ไขสคริปต์ให้ไม่เกิด Deadlock พร้อมอธิบายหลักการที่ใช้</li>
                    <li>ตอบคำถามท้ายใบงาน: (1) อธิบาย ACID แต่ละข้อโดยยกตัวอย่างจากระบบสหกรณ์ (2) ระบบนี้ควรใช้ Isolation Level ใด เพราะเหตุใด (3) เหตุใดโค้ดชุดเดียวกันที่เผลอสั่ง COMMIT หลังเกิดข้อผิดพลาด จึงปลอดภัยใน PostgreSQL แต่ทำให้ข้อมูลเสียหายใน MySQL และควรเขียนโปรแกรมอย่างไรให้ปลอดภัยทั้งสองระบบ (4) เหตุใดจึงไม่ควรเปิด Transaction ค้างไว้ระหว่างรอผู้ใช้กดปุ่มยืนยัน</li>
                </ul>
                <p>ส่งไฟล์ <code class="inline-code">assignment6.sql</code> สคริปต์คู่ของ Lab พร้อมภาพหน้าจอผลการทดสอบ <strong>ทั้งกรณีสำเร็จ กรณีผิดพลาด และกรณี 2 ผู้ใช้พร้อมกัน</strong> และคำตอบเป็นไฟล์ PDF</p>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• Transaction ซื้อสินค้าถูกต้อง ใช้ COMMIT / ROLLBACK ได้เหมาะสม และแสดงหลักฐานว่าข้อมูลไม่เสียหายเมื่อผิดพลาด (1.5 คะแนน)</li>
                    <li>• ใช้ SAVEPOINT และเขียน Procedure ที่ล็อกแถวและตรวจเงื่อนไขได้ถูกต้อง (1 คะแนน)</li>
                    <li>• ทดลอง 2 ผู้ใช้พร้อมกัน แสดงปัญหาการขายเกินและวิธีแก้ได้ (1 คะแนน)</li>
                    <li>• สร้าง วิเคราะห์ และแก้ไข Deadlock ได้ พร้อมคำอธิบาย (1 คะแนน)</li>
                    <li>• ตอบคำถามท้ายใบงาน ความเป็นระเบียบของไฟล์ คอมเมนต์อธิบายคำสั่ง และความตรงต่อเวลา (0.5 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script type="text/plain" id="sql-seed">
-- ฐานข้อมูลตัวอย่าง: วิทยาลัยเทคโนโลยีฐานข้อมูลพรชัยอุปถัมภ์ (ใช้ทั้งหน่วยที่ 6)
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
    
-- กระเป๋าเงินอิเล็กทรอนิกส์ของนักศึกษา (ใช้ซื้อของในสหกรณ์วิทยาลัย) ยอดเงินห้ามติดลบ
CREATE TABLE wallets (
  student_id VARCHAR(10) PRIMARY KEY REFERENCES students(student_id),
  balance    NUMERIC(10,2) NOT NULL CHECK (balance >= 0),
  version    INT NOT NULL DEFAULT 1
);
INSERT INTO wallets (student_id, balance) VALUES
  ('6701', 1000.00), ('6702', 500.00), ('6703', 200.00), ('6704', 50.00);

-- รายการโอนเงินระหว่างกระเป๋า (ผู้โอนและผู้รับต้องมีกระเป๋าเงินจริง)
CREATE TABLE wallet_tx (
  tx_id      INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  from_id    VARCHAR(10) NOT NULL REFERENCES wallets(student_id),
  to_id      VARCHAR(10) NOT NULL REFERENCES wallets(student_id),
  amount     NUMERIC(10,2) NOT NULL CHECK (amount > 0),
  created_at TIMESTAMP NOT NULL DEFAULT now()
);

-- จำนวนที่นั่งของแต่ละรายวิชา
CREATE TABLE subject_seats (
  subject_id VARCHAR(10) PRIMARY KEY REFERENCES subjects(subject_id),
  max_seats  INT NOT NULL,
  enrolled   INT NOT NULL DEFAULT 0,
  CHECK (enrolled <= max_seats)
);
INSERT INTO subject_seats VALUES
  ('DB301', 6, 5), ('WEB302', 40, 3), ('ACC201', 40, 2), ('ELE210', 40, 2);
    </script>
    <script>
    // ตัวจำลองการโอนเงิน (เรื่องที่ 6.1)
    (function () {
      const sim = document.getElementById("tx-sim");
      if (!sim) return;
      const steps = [...sim.querySelectorAll(".tg-step")];
      const buttons = sim.querySelectorAll("button[data-case]");
      const get = (k) => sim.querySelector('[data-tx="' + k + '"]');
      const sleep = (ms) => new Promise((r) => setTimeout(r, ms));
      const show = (a, b) => { get("a").textContent = a; get("b").textContent = b; get("sum").textContent = a + b; };
      async function run(name) {
        const useTx = name !== "auto", fail = name !== "tx-ok";
        buttons.forEach((b) => (b.disabled = true));
        steps.forEach((s) => (s.className = "tg-step"));
        let a = 1000, b = 500;
        show(a, b);
        get("msg").style.color = "#475569";
        get("msg").textContent = useTx ? "BEGIN; (การเปลี่ยนแปลงต่อจากนี้ยังไม่ถาวร)" : "ไม่ได้สั่ง BEGIN: แต่ละคำสั่งถูก COMMIT ทันที (Autocommit)";
        await sleep(700);
        steps[0].classList.add("run"); await sleep(650);
        a -= 300; show(a, b);
        steps[0].className = "tg-step pass";
        await sleep(500);
        if (fail) {
          steps[1].className = "tg-step fail";
          get("msg").style.color = "#b91c1c";
          get("msg").textContent = "⚡ ระบบขัดข้องก่อนเพิ่มเงินให้ 6702 ...";
          await sleep(900);
          if (useTx) {
            steps[0].className = "tg-step undo";
            a += 300; show(a, b);
            get("msg").style.color = "#15803d";
            get("msg").textContent = "✔ ฐานข้อมูล ROLLBACK ให้: การหักเงินถูกยกเลิก ยอดรวมยังเป็น 1500 เงินไม่หาย";
          } else {
            get("msg").textContent = "✖ การหักเงินถูกบันทึกถาวรไปแล้ว ย้อนกลับไม่ได้: ยอดรวมเหลือ 1200 เงินหายไป 300 บาท";
          }
          buttons.forEach((x) => (x.disabled = false));
          return;
        }
        for (let i = 1; i < 4; i++) {
          steps[i].classList.add("run"); await sleep(650);
          if (i === 1) { b += 300; show(a, b); }
          steps[i].className = "tg-step pass";
        }
        get("msg").style.color = "#15803d";
        get("msg").textContent = "✔ COMMIT: ทั้ง 3 คำสั่งถูกบันทึกพร้อมกัน ยอดรวมยังเป็น 1500";
        buttons.forEach((x) => (x.disabled = false));
      }
      buttons.forEach((b) => b.addEventListener("click", () => run(b.dataset.case)));
    })();

    // ตัวจำลอง Transaction A / B ทำงานพร้อมกัน (เรื่องที่ 6.6): [ผู้ทำ, คำสั่ง, ผลลัพธ์, ชนิด (bad / wait / good)]
    (function () {
      const sim = document.getElementById("cc-sim");
      if (!sim) return;
      const S = {
        dirty: {
          bad: { setup: "ระดับของ A: READ UNCOMMITTED — ยอดเงินของ 6701 = 1000", steps: [
            ["B", "START TRANSACTION;\nUPDATE wallets SET balance = 0 WHERE student_id = '6701';", "แก้แล้ว แต่ยังไม่ COMMIT"],
            ["A", "SELECT balance FROM wallets WHERE student_id = '6701';", "→ 0.00 (ค่าที่ยังไม่ COMMIT)", "bad"],
            ["B", "ROLLBACK;", "ยกเลิก: ยอดกลับเป็น 1000"],
            ["A", "SELECT balance FROM wallets WHERE student_id = '6701';", "→ 1000.00", ""],
          ], verdict: "✖ Dirty Read: A เห็นค่า 0 ซึ่งไม่เคยมีอยู่จริงในฐานข้อมูล", ok: false },
          good: { setup: "ระดับของ A: READ COMMITTED ขึ้นไป — ยอดเงินของ 6701 = 1000", steps: [
            ["B", "START TRANSACTION;\nUPDATE wallets SET balance = 0 WHERE student_id = '6701';", "แก้แล้ว แต่ยังไม่ COMMIT"],
            ["A", "SELECT balance FROM wallets WHERE student_id = '6701';", "→ 1000.00 (เห็นเฉพาะค่าที่ COMMIT แล้ว ไม่ต้องรอ)", "good"],
            ["B", "ROLLBACK;", "ยกเลิก"],
            ["A", "SELECT balance FROM wallets WHERE student_id = '6701';", "→ 1000.00", "good"],
          ], verdict: "✔ A ไม่เคยเห็นงานที่ยังไม่เสร็จของ B", ok: true },
        },
        nonrep: {
          bad: { setup: "ระดับของ A: READ COMMITTED — ยอดเงินของ 6702 = 500", steps: [
            ["A", "START TRANSACTION;\nSELECT balance FROM wallets WHERE student_id = '6702';", "→ 500.00"],
            ["B", "UPDATE wallets SET balance = balance + 500 WHERE student_id = '6702';", "COMMIT ทันที (Autocommit)"],
            ["A", "SELECT balance FROM wallets WHERE student_id = '6702';", "→ 1000.00 (ไม่เท่าครั้งแรก)", "bad"],
            ["A", "COMMIT;", ""],
          ], verdict: "✖ Non-repeatable Read: A อ่านแถวเดิม 2 ครั้งใน Transaction เดียว ได้ค่าไม่เท่ากัน", ok: false },
          good: { setup: "ระดับของ A: REPEATABLE READ — ยอดเงินของ 6702 = 500", steps: [
            ["A", "START TRANSACTION;\nSELECT balance FROM wallets WHERE student_id = '6702';", "→ 500.00"],
            ["B", "UPDATE wallets SET balance = balance + 500 WHERE student_id = '6702';", "COMMIT ทันที (B ไม่ต้องรอ A)"],
            ["A", "SELECT balance FROM wallets WHERE student_id = '6702';", "→ 500.00 (ภาพเดิมตลอด Transaction)", "good"],
            ["A", "COMMIT;\nSELECT balance FROM wallets WHERE student_id = '6702';", "→ 1000.00 (เห็นค่าใหม่หลังจบ Transaction)"],
          ], verdict: "✔ A เห็นข้อมูลชุดเดียวกันตลอด Transaction โดยที่ B ก็ไม่ต้องรอ (MVCC)", ok: true },
        },
        phantom: {
          bad: { setup: "ระดับของ A: READ COMMITTED — ตาราง wallet_tx มี 0 แถว", steps: [
            ["A", "START TRANSACTION;\nSELECT COUNT(*) FROM wallet_tx;", "→ 0"],
            ["B", "INSERT INTO wallet_tx (from_id, to_id, amount) VALUES ('6701', '6702', 500);", "COMMIT ทันที"],
            ["A", "SELECT COUNT(*) FROM wallet_tx;", "→ 1 (มีแถวโผล่มาใหม่)", "bad"],
            ["A", "COMMIT;", ""],
          ], verdict: "✖ Phantom Read: เงื่อนไขเดิม แต่จำนวนแถวไม่เท่าเดิม", ok: false },
          good: { setup: "ระดับของ A: REPEATABLE READ (MySQL / PostgreSQL) หรือ SERIALIZABLE — ตาราง wallet_tx มี 0 แถว", steps: [
            ["A", "START TRANSACTION;\nSELECT COUNT(*) FROM wallet_tx;", "→ 0"],
            ["B", "INSERT INTO wallet_tx (from_id, to_id, amount) VALUES ('6701', '6702', 500);", "COMMIT ทันที"],
            ["A", "SELECT COUNT(*) FROM wallet_tx;", "→ 0 (ยังไม่เห็นแถวใหม่)", "good"],
            ["A", "COMMIT;\nSELECT COUNT(*) FROM wallet_tx;", "→ 1"],
          ], verdict: "✔ A ไม่เห็นแถวที่เพิ่มหลังจาก Transaction ของตนเริ่มอ่าน", ok: true },
        },
        lost: {
          bad: { setup: "อ่านด้วย SELECT ปกติ (MySQL REPEATABLE READ) — WEB302 มีผู้ลงทะเบียน 3 คน", steps: [
            ["A", "START TRANSACTION;\nSELECT enrolled INTO @n FROM subject_seats WHERE subject_id = 'WEB302';", "@n = 3"],
            ["B", "START TRANSACTION;\nSELECT enrolled INTO @n FROM subject_seats WHERE subject_id = 'WEB302';", "@n = 3 (อ่านได้ค่าเดียวกัน)"],
            ["A", "UPDATE subject_seats SET enrolled = @n + 1 WHERE subject_id = 'WEB302';\nCOMMIT;", "enrolled = 4"],
            ["B", "UPDATE subject_seats SET enrolled = @n + 1 WHERE subject_id = 'WEB302';\nCOMMIT;", "enrolled = 4 (เขียนทับของ A)", "bad"],
          ], verdict: "✖ Lost Update: ลงทะเบียน 2 คน แต่ตัวนับเป็น 4 และไม่มี Error ใดเตือน", ok: false },
          good: { setup: "อ่านด้วย SELECT ... FOR UPDATE — WEB302 มีผู้ลงทะเบียน 3 คน", steps: [
            ["A", "START TRANSACTION;\nSELECT enrolled INTO @n FROM subject_seats WHERE subject_id = 'WEB302' FOR UPDATE;", "@n = 3 และล็อกแถวไว้"],
            ["B", "START TRANSACTION;\nSELECT enrolled INTO @n FROM subject_seats WHERE subject_id = 'WEB302' FOR UPDATE;", "⏳ รอ Lock ของ A ...", "wait"],
            ["A", "UPDATE subject_seats SET enrolled = @n + 1 WHERE subject_id = 'WEB302';\nCOMMIT;", "enrolled = 4 และปล่อย Lock"],
            ["B", "(คำสั่ง SELECT ... FOR UPDATE ที่รออยู่ทำงานต่อ)", "@n = 4 (ได้ค่าล่าสุด)", "good"],
            ["B", "UPDATE subject_seats SET enrolled = @n + 1 WHERE subject_id = 'WEB302';\nCOMMIT;", "enrolled = 5", "good"],
          ], verdict: "✔ ตัวนับเป็น 5 ถูกต้อง: B ต้องรอ แต่ได้อ่านค่าล่าสุด", ok: true },
        },
        deadlock: {
          bad: { setup: "A โอน 6701 → 6702 ขณะที่ B โอน 6702 → 6701 (ล็อกสลับลำดับกัน)", steps: [
            ["A", "START TRANSACTION;\nUPDATE wallets SET balance = balance - 100 WHERE student_id = '6701';", "🔒 A ล็อกแถว 6701"],
            ["B", "START TRANSACTION;\nUPDATE wallets SET balance = balance - 50 WHERE student_id = '6702';", "🔒 B ล็อกแถว 6702"],
            ["A", "UPDATE wallets SET balance = balance + 100 WHERE student_id = '6702';", "⏳ รอ Lock ของ B ...", "wait"],
            ["B", "UPDATE wallets SET balance = balance + 50 WHERE student_id = '6701';", "ERROR 1213 (40001): Deadlock found when trying to get lock; try restarting transaction", "bad"],
            ["A", "(คำสั่ง UPDATE ที่รออยู่ทำงานต่อ)\nCOMMIT;", "สำเร็จ: 6701 = 900, 6702 = 600"],
          ], verdict: "✖ Deadlock: ฐานข้อมูลยกเลิก Transaction ของ B ทั้งหมด โปรแกรมของ B ต้องทำรายการใหม่", ok: false },
          good: { setup: "ทั้ง A และ B ล็อกแถว 6701 ก่อน 6702 เสมอ (เรียงตามรหัส)", steps: [
            ["A", "START TRANSACTION;\nSELECT * FROM wallets WHERE student_id IN ('6701', '6702') ORDER BY student_id FOR UPDATE;", "🔒 A ล็อก 6701 และ 6702"],
            ["B", "START TRANSACTION;\nSELECT * FROM wallets WHERE student_id IN ('6701', '6702') ORDER BY student_id FOR UPDATE;", "⏳ รอ Lock ของ A (B ยังไม่ได้ถืออะไรไว้)", "wait"],
            ["A", "UPDATE ... 6701 - 100;  UPDATE ... 6702 + 100;\nCOMMIT;", "สำเร็จ และปล่อย Lock"],
            ["B", "(ได้ Lock แล้วทำงานต่อ)\nUPDATE ... 6702 - 50;  UPDATE ... 6701 + 50;\nCOMMIT;", "สำเร็จ: 6701 = 950, 6702 = 550", "good"],
          ], verdict: "✔ มีการรอ แต่ไม่มีวงรอ: ทั้งสองรายการสำเร็จโดยไม่มีใครถูกยกเลิก", ok: true },
        },
      };
      const q = (s) => sim.querySelector(s);
      const rows = q('[data-cc="rows"]'), verdict = q('[data-cc="verdict"]'), setup = q('[data-cc="setup"]');
      const btnNext = q('[data-cc="next"]'), btnAll = q('[data-cc="all"]'), btnReset = q('[data-cc="reset"]');
      let scene = "dirty", mode = "bad", pos = 0;
      const cur = () => S[scene][mode];
      function addRow(i) {
        const [who, sql, res, kind] = cur().steps[i];
        const tr = document.createElement("tr");
        const n = document.createElement("td"); n.className = "n"; n.textContent = i + 1;
        const a = document.createElement("td"), b = document.createElement("td");
        const cell = who === "A" ? a : b;
        if (kind) cell.className = kind;
        const code = document.createElement("code"); code.textContent = sql; code.style.whiteSpace = "pre-wrap";
        cell.appendChild(code);
        if (res) { const r = document.createElement("span"); r.className = "res"; r.textContent = res; cell.appendChild(r); }
        tr.append(n, a, b);
        rows.appendChild(tr);
      }
      function render() {
        sim.querySelectorAll("[data-scene]").forEach((x) => x.classList.toggle("on", x.dataset.scene === scene));
        sim.querySelectorAll("[data-mode]").forEach((x) => x.classList.toggle("on", x.dataset.mode === mode));
        setup.textContent = "สถานการณ์: " + cur().setup;
        const done = pos >= cur().steps.length;
        btnNext.disabled = done; btnAll.disabled = done;
        verdict.textContent = done ? cur().verdict : "";
        verdict.style.color = cur().ok ? "#15803d" : "#b91c1c";
      }
      function reset() { pos = 0; rows.textContent = ""; render(); }
      function next() { if (pos < cur().steps.length) addRow(pos++); render(); }
      sim.querySelectorAll("[data-scene]").forEach((x) => x.addEventListener("click", () => { scene = x.dataset.scene; reset(); }));
      sim.querySelectorAll("[data-mode]").forEach((x) => x.addEventListener("click", () => { mode = x.dataset.mode; reset(); }));
      btnNext.addEventListener("click", next);
      btnAll.addEventListener("click", () => { while (pos < cur().steps.length) addRow(pos++); render(); });
      btnReset.addEventListener("click", reset);
      reset();
    })();
    </script>
    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/sql-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/sql-runner.js"); ?>"></script>
</body>

</html>
