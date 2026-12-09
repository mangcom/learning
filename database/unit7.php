<?php
$base_dir = "../"; // ถอยกลับ 1 ชั้นเพื่อไปหาโฟลเดอร์หลัก
$active_nav = "database"; // เปิดสถานะเมนูที่วิชา เทคโนโลยีการจัดการฐานข้อมูล
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 7: การทำสำเนาข้อมูลและการบำรุงรักษาซ่อมแซมฐานข้อมูล</title>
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
        /* ตัวจำลองของหน่วยที่ 7: แผนการสำรองข้อมูล (7.2) และ Replication (7.5) */
        .sim-box { border: 2px solid #0f172a; border-radius: 10px; padding: 14px 18px; background: #f8fafc; margin: 15px 0; }
        .sim-note { font-size: 0.88rem; color: #475569; }
        .sim-controls { display: flex; flex-wrap: wrap; gap: 8px; margin: 10px 0; align-items: center; }
        .sim-controls > span { font-size: 0.86rem; font-weight: 700; color: #334155; margin-right: 2px; }
        .sim-controls button { border: 0; border-radius: 6px; padding: 7px 12px; font-family: inherit; font-size: 0.86rem; font-weight: 700; color: #fff; background: #0f172a; cursor: pointer; }
        .sim-controls button.ok { background: #16a34a; } .sim-controls button.bad { background: #dc2626; } .sim-controls button.warn { background: #d97706; }
        .sim-controls button.pick { background: #fff; color: #0f172a; border: 2px solid #94a3b8; padding: 5px 10px; }
        .sim-controls button.pick.on { background: #0f172a; color: #fff; border-color: #0f172a; }
        .sim-controls button:disabled { opacity: 0.5; cursor: not-allowed; }
        .bk-week { display: grid; grid-template-columns: repeat(7, 1fr); gap: 6px; margin: 12px 0; align-items: end; }
        .bk-day { text-align: center; font-size: 0.8rem; color: #475569; }
        .bk-bar { margin: 0 auto 4px; width: 70%; background: #cbd5e1; border: 2px solid #94a3b8; border-radius: 4px; display: flex; align-items: flex-start; justify-content: center; color: #0f172a; font-weight: 700; font-size: 0.75rem; }
        .bk-bar.need { background: #fdba74; border-color: #ea580c; }
        .bk-day.fail { color: #b91c1c; font-weight: 700; }
        .bk-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; font-size: 0.88rem; }
        .bk-stats div { background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 8px 12px; }
        .bk-stats strong { display: block; font-size: 1.05rem; }
        .bk-steps { margin: 10px 0 0 20px; font-size: 0.9rem; line-height: 1.7; }
        .rp-grid { display: grid; grid-template-columns: 1fr 150px 1fr; gap: 10px; align-items: stretch; margin: 12px 0; }
        .rp-node { background: #fff; border: 2px solid #2563eb; border-radius: 10px; padding: 10px; min-height: 150px; }
        .rp-node.replica { border-color: #16a34a; }
        .rp-node.down { border-color: #94a3b8; background: #f1f5f9; opacity: 0.7; }
        .rp-node h5 { margin: 0 0 8px; font-size: 0.92rem; }
        .rp-rows { display: flex; flex-wrap: wrap; gap: 5px; }
        .rp-row { background: #dbeafe; border-radius: 5px; padding: 2px 7px; font-size: 0.78rem; }
        .rp-node.replica .rp-row { background: #dcfce7; }
        .rp-link { display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; font-size: 0.82rem; color: #475569; border: 2px dashed #f59e0b; border-radius: 10px; padding: 6px; }
        .rp-link.cut { border-color: #dc2626; color: #b91c1c; }
        .rp-link strong { font-size: 1.3rem; color: #b45309; }
        .rp-msg { font-size: 0.9rem; font-weight: 700; min-height: 1.4em; }
        @media (max-width: 640px) { .bk-stats { grid-template-columns: 1fr; } .rp-grid { grid-template-columns: 1fr; } }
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
            <h2>หน่วยที่ 7: การทำสำเนาข้อมูลและการบำรุงรักษาซ่อมแซมฐานข้อมูล</h2>
            <p>สัปดาห์ที่ 11-12 | เวลาเรียน 10 ชั่วโมง (ทฤษฎี 2 ชม. ปฏิบัติ 8 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p>
                        ข้อมูลเสียหายได้จากหลายสาเหตุ ทั้งฮาร์ดแวร์เสีย ความผิดพลาดของคน (เช่น <code class="inline-code">DELETE</code> ลืมใส่ WHERE) โปรแกรมผิดพลาด การโจมตี และภัยพิบัติ ผู้ดูแลฐานข้อมูลจึงต้องมี <strong>การสำรองข้อมูล (Backup)</strong> ที่กู้คืนได้จริง ร่วมกับ <strong>Binary Log / WAL</strong> เพื่อกู้คืนถึงจุดเวลาก่อนเกิดเหตุ (Point-in-Time Recovery) และ <strong>การทำสำเนาข้อมูล (Replication)</strong> ไปยังเครื่องอื่นเพื่อให้ระบบทำงานต่อได้เมื่อเครื่องหลักเสีย ซึ่ง <strong>Replication ไม่ใช่การสำรองข้อมูล</strong> เพราะคำสั่งที่ผิดพลาดถูกคัดลอกไปด้วย
                    </p>
                    <p>
                        นอกจากนี้ฐานข้อมูลต้องได้รับ <strong>การบำรุงรักษา</strong> สม่ำเสมอ ได้แก่ เก็บกวาดพื้นที่ (VACUUM / OPTIMIZE) ปรับสถิติ (ANALYZE) สร้าง Index ใหม่ ตรวจความเสียหาย (CHECK TABLE / amcheck) และ <strong>ซ่อมแซม</strong> ทั้งไฟล์ที่เสียหายและข้อมูลที่ผิดกฎ หน่วยนี้ทดลองได้ทันทีในหน้าเว็บด้วย <strong>PostgreSQL ตัวจริงในเบราว์เซอร์</strong> และทดลองของจริงด้วย Docker ทั้ง MySQL และ PostgreSQL อย่างละ 2 เครื่อง: สำรอง กู้คืนถึงจุดเวลา ตั้งค่า Replication, Failover, ทำให้ไฟล์เสียหายแล้วซ่อม และเขียนสคริปต์สำรองข้อมูลอัตโนมัติ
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
                        <td>1. อธิบายรูปแบบการสำรองข้อมูล (Logical / Physical, Full / Incremental / Differential) และตัวชี้วัด RPO / RTO ได้<br>2. อธิบายหลักการ Point-in-Time Recovery และการทำงานของ Replication แบบ Primary-Replica ได้<br>3. อธิบายงานบำรุงรักษาฐานข้อมูล (VACUUM, ANALYZE, OPTIMIZE, REINDEX, CHECK) และวิธีซ่อมแซมความเสียหายได้</td>
                    </tr>
                    <tr>
                        <td><strong>ด้านทักษะ (Practice - P)</strong></td>
                        <td>1. สำรองและกู้คืนข้อมูลด้วย mysqldump, pg_dump และ pg_restore ได้ และตรวจสอบว่าไฟล์สำรองใช้ได้จริง<br>2. กู้คืนข้อมูลถึงจุดเวลาก่อนเกิดเหตุด้วย Binary Log ได้<br>3. ตั้งค่าและตรวจสถานะ Replication ของ MySQL และ PostgreSQL รวมถึงทำ Failover ได้<br>4. บำรุงรักษา ตรวจ และซ่อมแซมตารางและข้อมูลที่เสียหายได้ และเขียนสคริปต์สำรองข้อมูลอัตโนมัติได้</td>
                    </tr>
                    <tr>
                        <td><strong>ด้านเจตคติ (Attitude - A)</strong></td>
                        <td>1. ตระหนักถึงความสำคัญของการสำรองข้อมูลอย่างสม่ำเสมอและการทดสอบกู้คืนจริง เพื่อป้องกันความเสียหายที่ย้อนกลับไม่ได้<br>2. ทำงานกับข้อมูลจริงอย่างรอบคอบ สำรองก่อนแก้ไขทุกครั้ง และวางแผนงานบำรุงรักษานอกเวลาใช้งาน</td>
                    </tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 7</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#sample-db">ฐานข้อมูลตัวอย่างและวิธีใช้ Run SQL</a></li>
                    <li><a href="#topic-7-1">เรื่องที่ 7.1: ทำไมต้องสำรองข้อมูล: ภัยต่อข้อมูล, RPO และ RTO</a></li>
                    <li><a href="#topic-7-2">เรื่องที่ 7.2: รูปแบบการสำรองข้อมูล</a></li>
                    <li><a href="#topic-7-3">เรื่องที่ 7.3: การสำรองและกู้คืนแบบ Logical</a></li>
                    <li><a href="#topic-7-4">เรื่องที่ 7.4: Binary Log / WAL และ Point-in-Time Recovery</a></li>
                    <li><a href="#topic-7-5">เรื่องที่ 7.5: Database Replication แบบ Primary-Replica</a></li>
                    <li><a href="#topic-7-6">เรื่องที่ 7.6: การบำรุงรักษา: VACUUM, ANALYZE, OPTIMIZE และ REINDEX</a></li>
                    <li><a href="#topic-7-7">เรื่องที่ 7.7: การตรวจและซ่อมแซม: ไฟล์ที่เสียหายและข้อมูลที่ผิดกฎ</a></li>
                    <li><a href="#topic-7-8">เรื่องที่ 7.8: แผนการสำรองข้อมูลและบำรุงรักษา (หลัก 3-2-1)</a></li>
                    <li><a href="#topic-7-9">เรื่องที่ 7.9: เปรียบเทียบเครื่องมือในระบบฐานข้อมูลต่าง ๆ</a></li>
                    <li><a href="#playground">SQL Playground: ทดลองเขียนเอง</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: Backup Lab — สำรอง กู้คืน Replication และซ่อมแซม ใน MySQL และ PostgreSQL ด้วย Docker (9 ขั้นตอน)</a></li>
                </ul>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="sample-db">
                <h3>🧪 ฐานข้อมูลตัวอย่างและวิธีใช้ Run SQL</h3>
                <p>หน่วยนี้ใช้ฐานข้อมูล <strong>"วิทยาลัยเทคโนโลยีฐานข้อมูลพรชัยอุปถัมภ์"</strong> ชุดเดียวกับหน่วยที่ 3-6 (5 ตาราง) และเพิ่มตาราง <code class="inline-code">score_import</code> ซึ่งเป็นคะแนนที่ครูนำเข้าจากไฟล์ Excel โดยไม่มีการตรวจสอบ ใช้ฝึกตรวจและซ่อมข้อมูลในเรื่องที่ 7.7 คลิกชื่อตารางเพื่อดูข้อมูล:</p>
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
                    <summary><strong>▦ score_import</strong> — คะแนนที่นำเข้าจากไฟล์ Excel (8 แถว ไม่มี Constraint จึงมีข้อมูลผิดปน)</summary>
                    <div class="table-scroll"><table class="grading-table">
                        <tr><th>row_no</th><th>student_id</th><th>subject_id</th><th>semester</th><th>score</th></tr>
                        <tr><td>1</td><td>6701</td><td>ACC201</td><td>1/2569</td><td>71</td></tr>
                        <tr><td>2</td><td>6702</td><td>ACC201</td><td>1/2569</td><td>88</td></tr>
                        <tr><td>3</td><td>6703</td><td>ACC201</td><td>1/2569</td><td>105</td></tr>
                        <tr><td>4</td><td>6799</td><td>ACC201</td><td>1/2569</td><td>64</td></tr>
                        <tr><td>5</td><td>6704</td><td>WEB302</td><td>1/2569</td><td>59</td></tr>
                        <tr><td>6</td><td>6704</td><td>WEB302</td><td>1/2569</td><td>59</td></tr>
                        <tr><td>7</td><td>6706</td><td>DB999</td><td>1/2569</td><td>73</td></tr>
                        <tr><td>8</td><td>6707</td><td>DB301</td><td>1/2569</td><td>-5</td></tr>
                    </table></div>
                </details>
                <div id="sql-db-panel">
                    <strong>▶ วิธีใช้: กด Run SQL ได้ทันทีในหน้าเว็บ (เหมือน W3Schools "Try it Yourself")</strong>
                    <ul style="margin: 8px 0 8px 20px; line-height: 1.8;">
                        <li>กล่องโค้ดที่มีปุ่ม <strong style="color:#16a34a;">▶ Run SQL</strong> รันด้วย <strong>PostgreSQL 18 ตัวจริง</strong> ที่ทำงานในเบราว์เซอร์ (PGlite) ไม่ต้องติดตั้งอะไร การกดครั้งแรกจะดาวน์โหลดประมาณ 5 MB</li>
                        <li><strong>คลิกแก้ไขโค้ดในกล่องได้</strong> รันหลายคำสั่งได้โดยคั่นด้วย <code class="inline-code">;</code> ถ้าคำสั่งใดผิดจะหยุดที่คำสั่งนั้นและแจ้ง Error พร้อมรหัส SQLSTATE</li>
                        <li>ทุกกล่องใช้ฐานข้อมูลเดียวกัน จึงควรรันตามลำดับ ตารางที่สร้างใน Schema อื่นจะแสดงพร้อมชื่อ Schema เช่น <code class="inline-code">backup.students</code></li>
                        <li>หน้าเว็บมีฐานข้อมูลเพียงเครื่องเดียว จึงทดลองคำสั่งของเครื่องมือภายนอก (mysqldump, pg_dump) และ Replication ระหว่างเครื่องไม่ได้ ส่วนนั้นใช้ตัวจำลองและทดลองของจริงใน Docker ท้ายหน่วย</li>
                    </ul>
                    <button type="button" data-sql-open>เปิดฐานข้อมูล</button>
                    <button type="button" data-sql-reset>↺ คืนค่าฐานข้อมูลตัวอย่าง</button>
                    <span class="sql-db-status" style="font-size:0.9rem;"></span>
                    <div style="font-size:0.85rem; margin-top:8px;"><strong>ฐานข้อมูลของคุณ:</strong> ▦ = ตาราง, <span style="color:#15803d;">👁 = View</span>, <span style="color:#1d4ed8;">ƒ = Function</span>, <span style="color:#c2410c;">⚙ = Procedure</span> (ชี้ที่ชื่อเพื่อดูรายละเอียด)</div>
                    <div class="sql-db-list"></div>
                </div>
                <p>ทดลองกด Run เพื่อสำรวจ "ทรัพย์สิน" ที่ต้องปกป้อง: จำนวนแถวของแต่ละตารางและขนาดของฐานข้อมูล:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT 'students' AS table_name, COUNT(*) AS row_count FROM students
UNION ALL SELECT 'subjects', COUNT(*) FROM subjects
UNION ALL SELECT 'enrollments', COUNT(*) FROM enrollments
UNION ALL SELECT 'teachers', COUNT(*) FROM teachers
UNION ALL SELECT 'score_import', COUNT(*) FROM score_import;

SELECT pg_size_pretty(pg_database_size(current_database())) AS database_size;</pre>
</div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <!-- ===================== 7.1 ===================== -->
                <h4 class="topic-title" id="topic-7-1">เรื่องที่ 7.1: ทำไมต้องสำรองข้อมูล: ภัยต่อข้อมูล, RPO และ RTO</h4>
                <p>
                    ข้อมูลคือทรัพย์สินที่สำคัญที่สุดขององค์กร โปรแกรมและเครื่องเซิร์ฟเวอร์ซื้อใหม่หรือติดตั้งใหม่ได้ แต่ <strong>ผลการเรียนของนักศึกษาทุกคนตลอด 10 ปีที่หายไปสร้างใหม่ไม่ได้</strong> ภัยแต่ละแบบต้องป้องกันด้วยวิธีที่ต่างกัน ดังรูปที่ 7.1 ข้อผิดพลาดที่พบบ่อยที่สุดคือการเชื่อว่า "มี Replica แล้ว ไม่ต้องสำรองข้อมูล" ซึ่งไม่จริง เพราะคำสั่ง <code class="inline-code">DELETE</code> ที่ผิดพลาดจะถูกคัดลอกไปยัง Replica ภายในเสี้ยววินาที
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit7-threats.svg" alt="แผนภาพภัย 5 แบบที่ทำให้ข้อมูลเสียหาย ได้แก่ ฮาร์ดแวร์เสีย ความผิดพลาดของคน โปรแกรมผิดพลาด ถูกโจมตี และภัยพิบัติ พร้อมวิธีป้องกันที่ตรงกับภัย และเส้นเวลาแสดง RPO ตั้งแต่การสำรองข้อมูลครั้งล่าสุดถึงเวลาเกิดเหตุ และ RTO ตั้งแต่เกิดเหตุถึงระบบกลับมาใช้งานได้" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 7.1:</strong> ภัยต่อข้อมูล วิธีป้องกัน และตัวชี้วัด RPO / RTO
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="22%">ตัวชี้วัด</th><th>ความหมาย</th><th width="34%">สิ่งที่กำหนด</th></tr>
                    <tr><td><strong>RPO</strong><br>(Recovery Point Objective)</td><td>ยอมให้ข้อมูล <strong>หายได้มากที่สุดเท่าใด</strong> นับย้อนจากเวลาเกิดเหตุ เช่น RPO 1 ชั่วโมง = ข้อมูลที่บันทึกในชั่วโมงสุดท้ายหายได้</td><td>ความถี่ในการสำรองข้อมูล และต้องเก็บ Binary Log / WAL หรือไม่</td></tr>
                    <tr><td><strong>RTO</strong><br>(Recovery Time Objective)</td><td>ยอมให้ระบบ <strong>หยุดให้บริการได้นานเท่าใด</strong> จนกว่าจะกู้คืนเสร็จ</td><td>วิธีกู้คืน (โหลดจากไฟล์ หรือ Failover ไปยัง Replica) และความเร็วของสื่อที่เก็บไฟล์สำรอง</td></tr>
                </table>
                <p class="w3-ref">📚 อ่านเพิ่มเติม: <a href="https://dev.mysql.com/doc/refman/8.4/en/backup-and-recovery.html" target="_blank" rel="noopener">MySQL 8.4 — Backup and Recovery</a> · <a href="https://www.postgresql.org/docs/18/backup.html" target="_blank" rel="noopener">PostgreSQL 18 — Backup and Restore</a></p>

                <!-- ===================== 7.2 ===================== -->
                <h4 class="topic-title" id="topic-7-2">เรื่องที่ 7.2: รูปแบบการสำรองข้อมูล</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="20%">แบ่งตาม</th><th>รูปแบบ</th><th width="34%">เครื่องมือตัวอย่าง</th></tr>
                    <tr><td rowspan="2"><strong>สิ่งที่เก็บ</strong></td><td><strong>Logical Backup:</strong> เก็บเป็นคำสั่ง SQL (CREATE TABLE, INSERT) อ่านได้ ย้ายข้ามรุ่นและข้ามระบบปฏิบัติการได้ เลือกกู้คืนบางตารางได้ แต่ช้าเมื่อข้อมูลมาก</td><td>mysqldump, MySQL Shell dump, pg_dump, pg_dumpall</td></tr>
                    <tr><td><strong>Physical Backup:</strong> คัดลอกไฟล์ข้อมูลของฐานข้อมูลโดยตรง เร็วมากสำหรับฐานข้อมูลขนาดใหญ่ แต่ต้องกู้คืนกับรุ่นเดียวกัน และเลือกกู้คืนทีละตารางได้ยาก</td><td>pg_basebackup, Percona XtraBackup, MySQL Enterprise Backup, Snapshot ของดิสก์</td></tr>
                    <tr><td rowspan="3"><strong>ปริมาณที่เก็บ</strong></td><td><strong>Full:</strong> เก็บทั้งหมดทุกครั้ง กู้คืนง่ายที่สุด ใช้พื้นที่และเวลามาก</td><td>ทุกเครื่องมือ</td></tr>
                    <tr><td><strong>Incremental:</strong> เก็บเฉพาะที่เปลี่ยน <strong>นับจากการสำรองครั้งล่าสุด</strong> (ไม่ว่าแบบใด) ไฟล์เล็กที่สุด แต่กู้คืนต้องใช้ Full + Incremental ทุกไฟล์ตามลำดับ</td><td>XtraBackup, pg_basebackup --incremental (PostgreSQL 17+), Binary Log</td></tr>
                    <tr><td><strong>Differential:</strong> เก็บที่เปลี่ยน <strong>นับจาก Full ครั้งล่าสุด</strong> ไฟล์โตขึ้นทุกวัน แต่กู้คืนใช้เพียง 2 ไฟล์</td><td>SQL Server (BACKUP ... WITH DIFFERENTIAL)</td></tr>
                    <tr><td rowspan="2"><strong>สถานะขณะสำรอง</strong></td><td><strong>Hot (Online):</strong> สำรองขณะระบบยังให้บริการ ได้ข้อมูลที่สอดคล้องกันด้วย Transaction (<code class="inline-code">--single-transaction</code>) หรือ WAL</td><td>mysqldump --single-transaction, pg_dump, pg_basebackup</td></tr>
                    <tr><td><strong>Cold (Offline):</strong> หยุดฐานข้อมูลก่อนแล้วคัดลอกไฟล์ ง่ายและแน่นอน แต่ระบบต้องหยุด</td><td>คัดลอกโฟลเดอร์ข้อมูล</td></tr>
                </table>
                <p>เปรียบเทียบ Full, Incremental และ Differential ตลอด 1 สัปดาห์ได้ดังรูปที่ 7.2</p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit7-backup-types.svg" alt="แผนภูมิแท่งเปรียบเทียบขนาดไฟล์สำรองข้อมูลรายวันตลอด 1 สัปดาห์ แบบ Full ทุกวันใช้ 70 GB แบบ Full วันอาทิตย์กับ Incremental ใช้ 16 GB และแบบ Full กับ Differential ใช้ 31 GB พร้อมไฟล์ที่ต้องใช้เมื่อกู้คืนวันพฤหัสบดี" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 7.2:</strong> การสำรองข้อมูลแบบ Full, Incremental และ Differential
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>

                <div class="sim-box" id="bk-sim">
                    <strong>🎬 ตัวจำลอง: วางแผนการสำรองข้อมูล แล้วเกิดเหตุเวลา 14:35 น.</strong>
                    <div class="sim-note">ฐานข้อมูลขนาด 10 GB เปลี่ยนแปลงวันละ 1 GB สำรองข้อมูลทุกวันเวลา 02:00 น. เลือกแผนและวันที่เกิดเหตุ แล้วดูว่าต้องใช้ไฟล์ใดกู้คืน ใช้พื้นที่เท่าใด และข้อมูลหายเท่าใด</div>
                    <div class="sim-controls" data-bk="plans">
                        <span>แผน:</span>
                        <button type="button" class="pick on" data-plan="full">Full ทุกวัน</button>
                        <button type="button" class="pick" data-plan="incr">Full (อา.) + Incremental</button>
                        <button type="button" class="pick" data-plan="diff">Full (อา.) + Differential</button>
                    </div>
                    <div class="sim-controls" data-bk="days">
                        <span>เกิดเหตุวัน:</span>
                    </div>
                    <div class="sim-controls">
                        <span>Log:</span>
                        <button type="button" class="pick" data-bk="log">เก็บ Binary Log / WAL ต่อเนื่อง: ปิด</button>
                    </div>
                    <div class="bk-week" data-bk="week"></div>
                    <div class="bk-stats">
                        <div>พื้นที่ที่ใช้ต่อสัปดาห์<strong data-bk="space"></strong></div>
                        <div>ข้อมูลที่หาย (RPO จริง)<strong data-bk="loss"></strong></div>
                        <div>เวลากู้คืนโดยประมาณ (RTO)<strong data-bk="time"></strong></div>
                    </div>
                    <ol class="bk-steps" data-bk="steps"></ol>
                </div>

                <!-- ===================== 7.3 ===================== -->
                <h4 class="topic-title" id="topic-7-3">เรื่องที่ 7.3: การสำรองและกู้คืนแบบ Logical</h4>
                <p>เครื่องมือ Logical Backup อ่านข้อมูลทั้งหมดภายใน Transaction เดียว (ได้ภาพของข้อมูล ณ เวลาเดียว แม้มีผู้ใช้แก้ไขระหว่างนั้น) แล้วเขียนออกมาเป็นคำสั่ง SQL:</p>
                <div class="syntax-box"># MySQL: สำรอง 1 ฐานข้อมูล (รวม Procedure, Trigger, Event) และกู้คืน
mysqldump -u root -p --single-transaction --routines --triggers --events college > college.sql
mysql -u root -p college_test < college.sql

# PostgreSQL: แบบ Plain (SQL) หรือแบบ Custom (-Fc บีบอัด เลือกกู้คืนบางส่วนได้)
pg_dump -U postgres -d college -f college.sql          → กู้คืนด้วย  psql -d college_test -f college.sql
pg_dump -U postgres -d college -Fc -f college.dump     → กู้คืนด้วย  pg_restore -d college_test college.dump
pg_dumpall -U postgres --globals-only -f globals.sql   → ผู้ใช้ (Role) และสิทธิ์ ซึ่ง pg_dump ไม่ได้เก็บ</div>
                <p>
                    คำสั่งเหล่านี้เป็นโปรแกรมภายนอกที่รันในหน้าเว็บไม่ได้ (ทดลองจริงในปฏิบัติการขั้นตอนที่ 2 และ 6) แต่หลักการ "เก็บสำเนา → ตรวจว่าครบ → กู้คืนเมื่อเกิดเหตุ" ทดลองได้ด้วย SQL ล้วน ซึ่งเป็นสิ่งที่ผู้ดูแลระบบทำจริงก่อนแก้ไขข้อมูลจำนวนมากด้วยมือ <strong>ตัวอย่างที่ 1</strong> สำรองตารางไว้ใน Schema ชื่อ backup:
                </p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>DROP SCHEMA IF EXISTS backup CASCADE;          -- ลบสำเนาชุดเดิม (ถ้ามี)
CREATE SCHEMA backup;
CREATE TABLE backup.students    AS TABLE students;
CREATE TABLE backup.enrollments AS TABLE enrollments;

SELECT 'students' AS table_name, (SELECT COUNT(*) FROM students) AS live_rows, (SELECT COUNT(*) FROM backup.students) AS backup_rows
UNION ALL
SELECT 'enrollments', (SELECT COUNT(*) FROM enrollments), (SELECT COUNT(*) FROM backup.enrollments);</pre>
</div>
                <p><strong>ตัวอย่างที่ 2</strong> ตรวจว่าสำเนาถูกต้องทุกแถว: นำทุกแถวมาต่อกันตามลำดับแล้วคำนวณค่า <strong>Checksum</strong> (md5) ถ้าข้อมูลต่างกันแม้ตัวอักษรเดียว ค่าจะต่างกันทั้งหมด (หลักเดียวกับ <code class="inline-code">CHECKSUM TABLE</code> ของ MySQL ในปฏิบัติการ):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT 'enrollments (ข้อมูลจริง)' AS source,
       md5(string_agg(e::text, '|' ORDER BY student_id, subject_id, semester)) AS checksum
FROM enrollments AS e
UNION ALL
SELECT 'backup.enrollments (สำเนา)',
       md5(string_agg(b::text, '|' ORDER BY student_id, subject_id, semester))
FROM backup.enrollments AS b;</pre>
</div>
                <p><strong>ตัวอย่างที่ 3</strong> เกิดเหตุ: ครูต้องการแก้คะแนนของนักศึกษาคนเดียว แต่ <strong>ลืมใส่ WHERE</strong> คะแนนของทุกคนกลายเป็น 0:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>UPDATE enrollments SET score = 0;          -- ตั้งใจแก้เฉพาะ 6703 วิชา DB301 แต่ลืม WHERE !

SELECT student_id, subject_id, score FROM enrollments ORDER BY student_id, subject_id LIMIT 6;</pre>
</div>
                <p><strong>ตัวอย่างที่ 4</strong> กู้คืนคะแนนจากสำเนา: จับคู่แถวด้วย Primary Key แล้วแก้เฉพาะแถวที่ค่าไม่ตรงกับสำเนา จากนั้นตรวจ Checksum อีกครั้ง:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>UPDATE enrollments AS e
SET score = b.score
FROM backup.enrollments AS b
WHERE b.student_id = e.student_id AND b.subject_id = e.subject_id AND b.semester = e.semester
  AND e.score IS DISTINCT FROM b.score;

SELECT (SELECT md5(string_agg(e::text, '|' ORDER BY student_id, subject_id, semester)) FROM enrollments AS e)
     = (SELECT md5(string_agg(b::text, '|' ORDER BY student_id, subject_id, semester)) FROM backup.enrollments AS b) AS same_as_backup;</pre>
</div>
                <p><strong>ตัวอย่างที่ 5</strong> กู้คืนแถวที่ถูกลบ: ลบการลงทะเบียนวิชา DB301 ทั้งหมดโดยไม่ตั้งใจ แล้วเพิ่มกลับเฉพาะแถวที่มีในสำเนาแต่ไม่มีในข้อมูลจริง (ไม่เกิดข้อมูลซ้ำแม้รันหลายครั้ง):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>DELETE FROM enrollments WHERE subject_id = 'DB301';
SELECT COUNT(*) AS after_delete FROM enrollments;

INSERT INTO enrollments
SELECT * FROM backup.enrollments AS b
WHERE NOT EXISTS (
  SELECT 1 FROM enrollments AS e
  WHERE e.student_id = b.student_id AND e.subject_id = b.subject_id AND e.semester = b.semester
);
SELECT COUNT(*) AS after_restore FROM enrollments;</pre>
</div>
                <p><strong>ตัวอย่างที่ 6</strong> ภายในไฟล์สำรองแบบ Logical คือคำสั่ง INSERT แบบนี้ (สร้างด้วยฟังก์ชัน <code class="inline-code">format()</code> โดย <code class="inline-code">%L</code> ใส่เครื่องหมายคำพูดและ Escape ให้ถูกต้องเหมือนที่ pg_dump / mysqldump ทำ):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT format('INSERT INTO subjects VALUES (%L, %L, %s);', subject_id, subject_name, credit) AS dump_line
FROM subjects
ORDER BY subject_id;</pre>
</div>
                <div class="observe">⚠️ <strong>สำเนาในฐานข้อมูลเดียวกันไม่ใช่การสำรองข้อมูลที่แท้จริง:</strong> Schema backup อยู่บนดิสก์และเซิร์ฟเวอร์เดียวกัน ถ้าเครื่องเสียหรือถูกโจมตีก็หายไปพร้อมกัน วิธีนี้เหมาะเป็น "จุดย้อนกลับชั่วคราว" ก่อนแก้ไขข้อมูลจำนวนมากเท่านั้น การสำรองจริงต้องเป็นไฟล์ที่เก็บไว้นอกเครื่อง (เรื่องที่ 7.8)</div>
                <p class="w3-ref">📚 อ่านเพิ่มเติม: <a href="https://dev.mysql.com/doc/refman/8.4/en/mysqldump.html" target="_blank" rel="noopener">MySQL 8.4 — mysqldump</a> · <a href="https://www.postgresql.org/docs/18/app-pgdump.html" target="_blank" rel="noopener">PostgreSQL 18 — pg_dump</a> · <a href="https://www.postgresql.org/docs/18/app-pgrestore.html" target="_blank" rel="noopener">pg_restore</a></p>

                <!-- ===================== 7.4 ===================== -->
                <h4 class="topic-title" id="topic-7-4">เรื่องที่ 7.4: Binary Log / WAL และ Point-in-Time Recovery</h4>
                <p>
                    การสำรองทุกคืนเวลา 02:00 น. หมายความว่าถ้าเกิดเหตุเวลา 14:35 น. ข้อมูลที่บันทึกระหว่างวันจะหายทั้งหมด ฐานข้อมูลจึงบันทึก <strong>ทุกการเปลี่ยนแปลงต่อเนื่อง</strong> ไว้ใน Log (MySQL เรียก <strong>Binary Log</strong>, PostgreSQL เรียก <strong>WAL: Write-Ahead Log</strong>) เมื่อนำไฟล์สำรองเต็มมาโหลด แล้ว "เล่น" Log ต่อจนถึงเวลาก่อนเกิดเหตุ ก็จะได้ข้อมูลถึงวินาทีนั้น เรียกว่า <strong>Point-in-Time Recovery (PITR)</strong> ดังรูปที่ 7.3 Log ชุดเดียวกันนี้ยังเป็นสิ่งที่ส่งไปยัง Replica ในเรื่องที่ 7.5
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit7-pitr.svg" alt="แผนภาพ Point-in-Time Recovery เส้นเวลาเริ่มจากการสำรองข้อมูลเต็มเวลา 02:00 ตามด้วยการเปลี่ยนแปลงที่บันทึกใน Binary Log หรือ WAL ได้แก่ INSERT, UPDATE, DELETE ที่ผิดพลาดเวลา 14:35 และ INSERT หลังเหตุ ขั้นตอนกู้คืน 4 ขั้น คือโหลดไฟล์สำรอง เล่น Log ต่อ ข้ามคำสั่งที่ผิด และตรวจแล้วนำกลับ" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 7.3:</strong> Point-in-Time Recovery ด้วยไฟล์สำรองเต็มและ Log การเปลี่ยนแปลง
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p><strong>ตัวอย่างที่ 7</strong> ทุกการเปลี่ยนแปลงถูกเขียนลง WAL: ตำแหน่งใน WAL เรียกว่า <strong>LSN (Log Sequence Number)</strong> ซึ่งเพิ่มขึ้นเสมอ ลองดูว่าการ UPDATE เพียงแถวเดียวทำให้ WAL ยาวขึ้นกี่ไบต์ และบันทึก "จุดกู้คืน" ที่มีชื่อไว้ก่อนงานสำคัญ:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>DROP TABLE IF EXISTS wal_mark;
CREATE TEMP TABLE wal_mark AS SELECT pg_current_wal_lsn() AS lsn_before;

UPDATE students SET phone = phone WHERE student_id = '6703';

SELECT lsn_before, pg_current_wal_lsn() AS lsn_after,
       pg_wal_lsn_diff(pg_current_wal_lsn(), lsn_before) AS wal_bytes,
       pg_walfile_name(pg_current_wal_lsn()) AS wal_file
FROM wal_mark;

SELECT pg_create_restore_point('before_grade_import') AS restore_point_lsn;</pre>
</div>
                <div class="observe">🔍 <strong>สังเกต:</strong> แม้ค่าไม่เปลี่ยน (phone = phone) PostgreSQL ก็สร้างแถวรุ่นใหม่และเขียน WAL หลายพันไบต์ เพราะหลัง CHECKPOINT การแก้หน้าข้อมูลครั้งแรกต้องเขียนทั้งหน้า (Full Page Write) ลง WAL เพื่อให้กู้คืนได้แม้ไฟดับขณะเขียนหน้าข้อมูล ถ้าใช้ PITR ก็สั่งกู้คืนถึงจุดที่ตั้งชื่อได้ด้วย <code class="inline-code">recovery_target_name = 'before_grade_import'</code></div>
                <p><strong>ตัวอย่างที่ 8</strong> ค่าตั้งที่เกี่ยวข้อง: PITR ต้องเปิด <code class="inline-code">archive_mode</code> และกำหนด <code class="inline-code">archive_command</code> ให้คัดลอกไฟล์ WAL ที่เต็มแล้วไปเก็บนอกเครื่อง (ฐานข้อมูลในเบราว์เซอร์ไม่ได้เปิดไว้):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT name, setting, short_desc
FROM pg_settings
WHERE name IN ('wal_level', 'archive_mode', 'archive_command', 'full_page_writes', 'data_checksums', 'max_wal_senders')
ORDER BY name;</pre>
</div>
                <div class="syntax-box"># MySQL: Binary Log เปิดเป็นค่าเริ่มต้นตั้งแต่ 8.0 (ไฟล์ binlog.000001, binlog.000002, ...)
SHOW BINARY LOG STATUS;                                -- ไฟล์และตำแหน่งปัจจุบัน
mysqlbinlog --start-position=ตำแหน่งตอนสำรอง --stop-datetime="2026-12-09 14:34:59" binlog.000003 | mysql -u root -p

# PostgreSQL: postgresql.conf
archive_mode = on
archive_command = 'cp %p /archive/%f'                  # เก็บไฟล์ WAL ทุกไฟล์
# กู้คืน: นำ pg_basebackup มาวาง แล้วกำหนดใน postgresql.conf + สร้างไฟล์ recovery.signal
restore_command = 'cp /archive/%f %p'
recovery_target_time = '2026-12-09 14:34:59'</div>
                <p class="w3-ref">📚 อ่านเพิ่มเติม: <a href="https://dev.mysql.com/doc/refman/8.4/en/point-in-time-recovery.html" target="_blank" rel="noopener">MySQL 8.4 — Point-in-Time Recovery</a> · <a href="https://www.postgresql.org/docs/18/continuous-archiving.html" target="_blank" rel="noopener">PostgreSQL 18 — Continuous Archiving and PITR</a></p>

                <!-- ===================== 7.5 ===================== -->
                <h4 class="topic-title" id="topic-7-5">เรื่องที่ 7.5: Database Replication แบบ Primary-Replica</h4>
                <p>
                    <strong>Replication</strong> คือการทำสำเนาข้อมูลไปยังเครื่องอื่นแบบต่อเนื่อง เครื่องหลัก (<strong>Primary</strong> หรือ Source) รับคำสั่งเขียนทั้งหมด แล้วส่ง Binary Log / WAL ไปให้เครื่องสำเนา (<strong>Replica</strong> หรือ Standby) ทำซ้ำตาม ดังรูปที่ 7.4 ประโยชน์หลักมี 3 ข้อ คือ (1) <strong>High Availability:</strong> ถ้า Primary เสีย เลื่อน Replica ขึ้นมาแทนได้ในไม่กี่วินาที (Failover) (2) <strong>Read Scaling:</strong> แบ่งงานอ่าน เช่น รายงาน ไปที่ Replica (3) สำรองข้อมูลจาก Replica ได้โดยไม่รบกวน Primary
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit7-replication.svg" alt="แผนภาพ Replication แบบ Primary-Replica โปรแกรมเขียนข้อมูลที่ Primary ซึ่งบันทึก Binary Log หรือ WAL แล้วส่งต่อเนื่องไปยัง Replica 2 เครื่องที่รับ Log และทำซ้ำ โปรแกรมแบ่งงานอ่านไปที่ Replica และเมื่อ Primary เสียให้เลื่อน Replica ขึ้นเป็น Primary ใหม่" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 7.4:</strong> การทำงานของ Replication แบบ Primary-Replica
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="24%">หัวข้อ</th><th>MySQL</th><th>PostgreSQL</th></tr>
                    <tr><td>สิ่งที่ส่ง</td><td>Binary Log (ค่าเริ่มต้น ROW format: ค่าของแถวที่เปลี่ยน)</td><td>WAL (Physical / Streaming: ทั้งเครื่อง) หรือ Logical Replication (เลือกตาราง)</td></tr>
                    <tr><td>สร้าง Replica</td><td>สำรองจาก Primary → โหลดที่ Replica → <code class="inline-code">CHANGE REPLICATION SOURCE TO</code> → <code class="inline-code">START REPLICA</code></td><td><code class="inline-code">pg_basebackup -R</code> คัดลอกทั้งเครื่องและตั้งค่าเป็น Standby ให้</td></tr>
                    <tr><td>ตรวจสถานะ</td><td><code class="inline-code">SHOW REPLICA STATUS\G</code> (IO / SQL Running = Yes, Seconds_Behind_Source)</td><td><code class="inline-code">pg_stat_replication</code> ที่ Primary, <code class="inline-code">pg_is_in_recovery()</code></td></tr>
                    <tr><td>Replica เขียนได้หรือไม่</td><td>ได้ ถ้าไม่ตั้ง <code class="inline-code">super_read_only = ON</code> (อันตราย: ข้อมูลจะไม่ตรงกัน)</td><td>ไม่ได้ (Hot Standby อ่านอย่างเดียวเสมอ)</td></tr>
                    <tr><td>Failover</td><td><code class="inline-code">STOP REPLICA; RESET REPLICA ALL;</code> แล้วปิด read_only</td><td><code class="inline-code">SELECT pg_promote();</code></td></tr>
                </table>

                <div class="sim-box" id="rep-sim">
                    <strong>🎬 ตัวจำลอง: Replication แบบ Asynchronous</strong>
                    <div class="sim-note">ลองเขียนข้อมูลที่ Primary แล้วดูการส่งไปยัง Replica จากนั้นทดลองตัดเครือข่าย ลบข้อมูลผิดพลาด และทำให้ Primary เสีย</div>
                    <div class="sim-controls">
                        <button type="button" class="ok" data-rp="write">➕ ลงทะเบียนใหม่ (เขียน)</button>
                        <button type="button" class="bad" data-rp="delete">🗑 DELETE ลืม WHERE</button>
                        <button type="button" class="warn" data-rp="net">🔌 ตัดเครือข่าย</button>
                        <button type="button" class="bad" data-rp="fail">💥 Primary เสีย → Failover</button>
                        <button type="button" data-rp="reset">↺ เริ่มใหม่</button>
                    </div>
                    <div class="rp-grid">
                        <div class="rp-node" data-rp="pnode"><h5 data-rp="ptitle">🖥 Primary (อ่าน/เขียน)</h5><div class="rp-rows" data-rp="prows"></div></div>
                        <div class="rp-link" data-rp="link">Log รอส่ง<strong data-rp="queue">0</strong><span data-rp="lag">Replica ตามทัน</span></div>
                        <div class="rp-node replica" data-rp="rnode"><h5 data-rp="rtitle">🖥 Replica (อ่านอย่างเดียว)</h5><div class="rp-rows" data-rp="rrows"></div></div>
                    </div>
                    <div class="rp-msg" data-rp="msg">กด "ลงทะเบียนใหม่" เพื่อเริ่ม</div>
                </div>

                <p><strong>Logical Replication</strong> ของ PostgreSQL เลือกส่งเฉพาะบางตารางได้ โดยฝั่งต้นทางสร้าง <strong>Publication</strong> และฝั่งปลายทางสร้าง <strong>Subscription</strong> <strong>ตัวอย่างที่ 9</strong> สร้าง Publication (ฐานข้อมูลในเบราว์เซอร์มีเครื่องเดียว จึงสร้างได้เฉพาะฝั่งต้นทาง และจะเห็นคำเตือนว่าต้องตั้ง <code class="inline-code">wal_level = logical</code> ก่อนใช้งานจริง):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>DROP PUBLICATION IF EXISTS pub_college;
CREATE PUBLICATION pub_college FOR TABLE students, enrollments, subjects;

SELECT pubname, schemaname, tablename FROM pg_publication_tables ORDER BY tablename;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">SQL (ฝั่งปลายทาง: อีกเครื่องหนึ่ง)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- ต้องสร้างตารางโครงสร้างเดียวกันไว้ก่อน (pg_dump --schema-only) แล้วสมัครรับข้อมูล
CREATE SUBSCRIPTION sub_college
  CONNECTION 'host=192.168.1.10 dbname=college user=replicator password=...'
  PUBLICATION pub_college;</pre>
</div>
                <p><strong>ตัวอย่างที่ 10</strong> Logical Replication ต้องรู้ว่าแถวที่ถูกแก้คือแถวใด (Replica Identity ซึ่งปกติคือ Primary Key) ตาราง score_import ไม่มี Primary Key จึงแก้ไขไม่ได้เมื่ออยู่ใน Publication:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ALTER TABLE score_import REPLICA IDENTITY DEFAULT;
ALTER PUBLICATION pub_college SET TABLE students, enrollments, subjects, score_import;

UPDATE score_import SET score = score WHERE row_no = 3;</pre>
</div>
                <p><strong>ตัวอย่างที่ 11</strong> แก้ไขโดยใช้ทุกคอลัมน์เป็นตัวระบุแถว (REPLICA IDENTITY FULL ทำงานได้แต่ช้า วิธีที่ดีที่สุดคือเพิ่ม Primary Key) แล้วลบ Publication ทิ้ง:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ALTER TABLE score_import REPLICA IDENTITY FULL;
UPDATE score_import SET score = score WHERE row_no = 3;

DROP PUBLICATION pub_college;</pre>
</div>
                <p class="w3-ref">📚 อ่านเพิ่มเติม: <a href="https://dev.mysql.com/doc/refman/8.4/en/replication-gtids-howto.html" target="_blank" rel="noopener">MySQL 8.4 — Setting Up Replication Using GTIDs</a> · <a href="https://www.postgresql.org/docs/18/warm-standby.html" target="_blank" rel="noopener">PostgreSQL 18 — Log-Shipping Standby Servers</a> · <a href="https://www.postgresql.org/docs/18/logical-replication.html" target="_blank" rel="noopener">PostgreSQL 18 — Logical Replication</a></p>

                <!-- ===================== 7.6 ===================== -->
                <h4 class="topic-title" id="topic-7-6">เรื่องที่ 7.6: การบำรุงรักษา: VACUUM, ANALYZE, OPTIMIZE และ REINDEX</h4>
                <p>
                    ในหน่วยที่ 6 เราเห็นว่า MVCC ไม่ได้เขียนทับแถวเดิม แต่สร้าง <strong>แถวรุ่นใหม่</strong> ทุกครั้งที่ UPDATE และ DELETE ก็เพียงทำเครื่องหมายว่าแถวถูกลบ แถวรุ่นเก่าเหล่านี้เรียกว่า <strong>Dead Tuple</strong> ซึ่งยังใช้พื้นที่อยู่จนกว่าจะถูกเก็บกวาด ถ้าไม่ดูแล ตารางจะ "บวม" (Bloat) และค้นหาช้าลง ดังรูปที่ 7.5
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit7-vacuum.svg" alt="แผนภาพหน้าข้อมูล 4 หน้าใน 3 สถานะ หลัง DELETE มี Dead Tuple เต็มหน้า หลัง VACUUM ช่องของ Dead Tuple กลายเป็นที่ว่างที่ใช้ซ้ำได้แต่ไฟล์ยังขนาดเท่าเดิม และหลัง VACUUM FULL แถวที่ใช้งานถูกเขียนรวมกันในหน้าเดียว ขนาดไฟล์ลดลง" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 7.5:</strong> Dead Tuple, VACUUM และ VACUUM FULL
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="20%">งาน</th><th width="25%">PostgreSQL</th><th width="25%">MySQL (InnoDB)</th><th>ทำอะไร</th></tr>
                    <tr><td>เก็บกวาดแถวเก่า</td><td><code class="inline-code">VACUUM</code> (autovacuum ทำให้อัตโนมัติ)</td><td>Purge Thread (อัตโนมัติ)</td><td>ทำให้พื้นที่ของ Dead Tuple ใช้ซ้ำได้ ไม่ล็อกตาราง</td></tr>
                    <tr><td>คืนพื้นที่ให้ระบบ</td><td><code class="inline-code">VACUUM FULL</code></td><td><code class="inline-code">OPTIMIZE TABLE</code></td><td>เขียนตารางใหม่ให้กระชับ ไฟล์เล็กลง (ล็อกตาราง / ใช้พื้นที่ชั่วคราวเท่าขนาดตาราง)</td></tr>
                    <tr><td>ปรับสถิติ</td><td><code class="inline-code">ANALYZE</code></td><td><code class="inline-code">ANALYZE TABLE</code></td><td>นับและสุ่มตัวอย่างข้อมูล ให้ตัววางแผนคำสั่งเลือกใช้ Index ได้ถูกต้อง</td></tr>
                    <tr><td>สร้าง Index ใหม่</td><td><code class="inline-code">REINDEX [CONCURRENTLY]</code></td><td><code class="inline-code">ALTER TABLE ... FORCE</code> / OPTIMIZE</td><td>แก้ Index ที่บวมหรือเสียหาย</td></tr>
                    <tr><td>ตรวจความเสียหาย</td><td>amcheck / pg_amcheck, data checksums</td><td><code class="inline-code">CHECK TABLE</code>, mysqlcheck</td><td>หาความเสียหายก่อนผู้ใช้พบ</td></tr>
                </table>
                <p><strong>ตัวอย่างที่ 12</strong> สร้างตารางประวัติการเข้าใช้ระบบ 50,000 แถว (ปิด autovacuum ของตารางนี้ชั่วคราวเพื่อให้เห็นผลทีละขั้น):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>DROP TABLE IF EXISTS access_log;
CREATE TABLE access_log (
  id         INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  student_id VARCHAR(10),
  page       VARCHAR(100),
  visited_at TIMESTAMP
) WITH (autovacuum_enabled = off);

INSERT INTO access_log (student_id, page, visited_at)
SELECT '67' || LPAD((i % 8 + 1)::text, 2, '0'), '/course/page-' || i % 300,
       now() - (i * 7919 % 50000) * INTERVAL '1 minute'          -- กระจายวันเวลาไม่เรียงลำดับ
FROM generate_series(1, 50000) AS i;
CREATE INDEX ON access_log (student_id);

SELECT pg_size_pretty(pg_table_size('access_log')) AS table_size,
       pg_size_pretty(pg_indexes_size('access_log')) AS index_size;</pre>
</div>
                <p><strong>ตัวอย่างที่ 13</strong> ลบประวัติที่เก่ากว่า 7 วัน (ประมาณ 80%) แล้วดูจำนวน Dead Tuple และขนาดตาราง (<code class="inline-code">pg_stat_force_next_flush()</code> สั่งให้ส่งสถิติทันที ปกติฐานข้อมูลส่งเป็นรอบ):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>DELETE FROM access_log WHERE visited_at &lt; now() - INTERVAL '7 days';
SELECT pg_stat_force_next_flush();

SELECT n_live_tup, n_dead_tup, pg_size_pretty(pg_table_size('access_log')) AS table_size
FROM pg_stat_user_tables WHERE relname = 'access_log';</pre>
</div>
                <p><strong>ตัวอย่างที่ 14</strong> VACUUM: Dead Tuple หายไป แต่ขนาดตารางเท่าเดิม เพราะพื้นที่ว่างถูกเก็บไว้ให้ INSERT ครั้งต่อไปใช้:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>VACUUM access_log;
SELECT pg_stat_force_next_flush();

SELECT n_live_tup, n_dead_tup, pg_size_pretty(pg_table_size('access_log')) AS table_size, last_vacuum
FROM pg_stat_user_tables WHERE relname = 'access_log';</pre>
</div>
                <p><strong>ตัวอย่างที่ 15</strong> VACUUM FULL เขียนตารางใหม่ ขนาดลดลงประมาณ 80% ตามข้อมูลที่ลบ แล้ว ANALYZE ปรับสถิติจำนวนแถว:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>VACUUM FULL access_log;
ANALYZE access_log;

SELECT pg_size_pretty(pg_table_size('access_log')) AS table_size,
       pg_size_pretty(pg_indexes_size('access_log')) AS index_size,
       (SELECT reltuples::int FROM pg_class WHERE relname = 'access_log') AS estimated_rows;</pre>
</div>
                <p><strong>ตัวอย่างที่ 16</strong> UPDATE ทุกแถวก็สร้าง Dead Tuple เท่าจำนวนแถว (ตารางที่ถูกแก้บ่อยจึงต้องการ VACUUM บ่อย) จากนั้นเปิด autovacuum กลับคืน:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>UPDATE access_log SET page = upper(page);
SELECT pg_stat_force_next_flush();

SELECT n_live_tup, n_dead_tup FROM pg_stat_user_tables WHERE relname = 'access_log';
ALTER TABLE access_log RESET (autovacuum_enabled);</pre>
</div>
                <p><strong>ตัวอย่างที่ 17</strong> สร้าง Index ใหม่ แล้วดูภาพรวมสุขภาพของทุกตาราง (คำสั่งที่ผู้ดูแลระบบใช้ตรวจเป็นประจำ):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>REINDEX TABLE access_log;
SELECT pg_stat_force_next_flush();

SELECT schemaname, relname, n_live_tup, n_dead_tup,
       pg_size_pretty(pg_total_relation_size(relid)) AS total_size,
       last_vacuum, last_autovacuum, last_analyze
FROM pg_stat_user_tables
ORDER BY pg_total_relation_size(relid) DESC;</pre>
</div>
                <div class="observe">💡 <strong>autovacuum</strong> จะ VACUUM ตารางให้เองเมื่อ Dead Tuple เกิน 50 แถว + 20% ของตาราง จึงไม่ควรปิด autovacuum ทั้งระบบ ส่วน VACUUM FULL / OPTIMIZE TABLE ล็อกตารางตลอดเวลาที่ทำ ให้ใช้เฉพาะเมื่อลบข้อมูลจำนวนมากแล้วต้องการคืนพื้นที่ และทำนอกเวลาใช้งาน (ทดลองเปรียบเทียบกับ MySQL ในปฏิบัติการขั้นตอนที่ 5 และ 8)</div>
                <p class="w3-ref">📚 อ่านเพิ่มเติม: <a href="https://www.postgresql.org/docs/18/routine-vacuuming.html" target="_blank" rel="noopener">PostgreSQL 18 — Routine Vacuuming</a> · <a href="https://dev.mysql.com/doc/refman/8.4/en/optimize-table.html" target="_blank" rel="noopener">MySQL 8.4 — OPTIMIZE TABLE</a> · <a href="https://dev.mysql.com/doc/refman/8.4/en/analyze-table.html" target="_blank" rel="noopener">ANALYZE TABLE</a></p>

                <!-- ===================== 7.7 ===================== -->
                <h4 class="topic-title" id="topic-7-7">เรื่องที่ 7.7: การตรวจและซ่อมแซม: ไฟล์ที่เสียหายและข้อมูลที่ผิดกฎ</h4>
                <p>ความเสียหายแบ่งได้ 2 ระดับ ซึ่งตรวจและซ่อมด้วยวิธีต่างกัน:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="22%">ระดับ</th><th>สาเหตุ / อาการ</th><th width="38%">ตรวจและซ่อม</th></tr>
                    <tr><td><strong>ระดับไฟล์ (Physical Corruption)</strong></td><td>ดิสก์เสีย ไฟดับขณะเขียน หน่วยความจำเสีย: อ่านตารางไม่ได้ <code class="inline-code">invalid page in block</code>, <code class="inline-code">Incorrect key file for table</code></td><td>ตรวจ: CHECK TABLE, mysqlcheck, pg_amcheck, Checksum ของหน้าข้อมูล<br>ซ่อม: REPAIR TABLE (MyISAM), InnoDB ซ่อมเองด้วย Redo Log ตอนเริ่มระบบ, ที่เหลือ <strong>กู้คืนจากไฟล์สำรอง</strong></td></tr>
                    <tr><td><strong>ระดับข้อมูล (Logical Corruption)</strong></td><td>ข้อมูลผิดกฎแต่ไฟล์ปกติ: รหัสที่อ้างถึงไม่มีอยู่, ค่าอยู่นอกช่วง, ข้อมูลซ้ำ มักมาจากการนำเข้าข้อมูล หรือตารางที่ไม่มี Constraint</td><td>ตรวจ: คำสั่ง SQL หาความผิดปกติ<br>ซ่อม: แก้ / ลบข้อมูล แล้ว <strong>เพิ่ม Constraint</strong> กันไม่ให้เกิดซ้ำ</td></tr>
                </table>
                <p>ความเสียหายระดับไฟล์ต้องทดลองกับฐานข้อมูลจริง (ปฏิบัติการขั้นตอนที่ 5 และ 8 จะทำให้ไฟล์เสียหายจริงแล้วซ่อม) ส่วนระดับข้อมูลทดลองได้ในหน้าเว็บ <strong>ตัวอย่างที่ 18</strong> ตรวจคะแนนที่นำเข้าจาก Excel ทีละแถวด้วยคำสั่งเดียว:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT i.row_no, i.student_id, i.subject_id, i.score,
       CASE
         WHEN s.student_id IS NULL THEN 'ไม่พบรหัสนักศึกษา'
         WHEN j.subject_id IS NULL THEN 'ไม่พบรหัสวิชา'
         WHEN i.score NOT BETWEEN 0 AND 100 THEN 'คะแนนอยู่นอกช่วง 0-100'
         WHEN COUNT(*) OVER (PARTITION BY i.student_id, i.subject_id, i.semester) &gt; 1 THEN 'ข้อมูลซ้ำ'
         ELSE 'ถูกต้อง'
       END AS problem
FROM score_import AS i
LEFT JOIN students AS s ON s.student_id = i.student_id
LEFT JOIN subjects AS j ON j.subject_id = i.subject_id
ORDER BY i.row_no;</pre>
</div>
                <p><strong>ตัวอย่างที่ 19</strong> ลองเพิ่ม Constraint ป้องกันคะแนนผิดช่วง: ฐานข้อมูลตรวจข้อมูลเดิมทุกแถวก่อน จึงไม่ยอมเพราะมีแถวที่ผิดอยู่แล้ว:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ALTER TABLE score_import DROP CONSTRAINT IF EXISTS chk_score;
ALTER TABLE score_import ADD CONSTRAINT chk_score CHECK (score BETWEEN 0 AND 100);</pre>
</div>
                <p><strong>ตัวอย่างที่ 20</strong> ใช้ <code class="inline-code">NOT VALID</code>: เริ่มป้องกันข้อมูลใหม่ทันที โดยยังไม่ตรวจข้อมูลเดิม (เหมาะกับตารางใหญ่ที่ต้องค่อย ๆ แก้) แล้วลองเพิ่มคะแนน 120:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ALTER TABLE score_import DROP CONSTRAINT IF EXISTS chk_score;
ALTER TABLE score_import ADD CONSTRAINT chk_score CHECK (score BETWEEN 0 AND 100) NOT VALID;

INSERT INTO score_import VALUES (9, '6708', 'DB301', '1/2569', 120);</pre>
</div>
                <p><strong>ตัวอย่างที่ 21</strong> ซ่อมข้อมูลเดิม: ลบแถวซ้ำโดยเก็บแถวแรก, ลบแถวที่อ้างถึงรหัสที่ไม่มีอยู่, เปลี่ยนคะแนนที่ผิดเป็น NULL ให้ครูตรวจใหม่ แล้ว <code class="inline-code">VALIDATE CONSTRAINT</code> ตรวจข้อมูลเดิมทั้งหมดให้ผ่าน:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>DELETE FROM score_import AS a
USING score_import AS b
WHERE a.student_id = b.student_id AND a.subject_id = b.subject_id AND a.semester = b.semester
  AND a.row_no &gt; b.row_no;                                              -- แถวซ้ำ: เก็บแถวแรกไว้

DELETE FROM score_import AS i
WHERE NOT EXISTS (SELECT 1 FROM students AS s WHERE s.student_id = i.student_id)
   OR NOT EXISTS (SELECT 1 FROM subjects AS j WHERE j.subject_id = i.subject_id);   -- อ้างถึงรหัสที่ไม่มี

UPDATE score_import SET score = NULL WHERE score NOT BETWEEN 0 AND 100;            -- ให้ครูตรวจใหม่

ALTER TABLE score_import VALIDATE CONSTRAINT chk_score;
SELECT * FROM score_import ORDER BY row_no;</pre>
</div>
                <p><strong>ตัวอย่างที่ 22</strong> นำข้อมูลที่ซ่อมแล้วเข้าตารางจริง: ถ้ามีการลงทะเบียนอยู่แล้วให้แก้คะแนน ถ้ายังไม่มีให้เพิ่มใหม่ (<code class="inline-code">ON CONFLICT ... DO UPDATE</code>) ยกเว้นแถวที่คะแนนเป็น NULL ซึ่งรอครูตรวจ ไม่เช่นนั้นจะเขียนทับคะแนนเดิมด้วยค่าว่าง ตาราง enrollments มี Constraint ครบ จึงเป็นด่านสุดท้ายที่ป้องกันข้อมูลผิด:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>INSERT INTO enrollments (student_id, subject_id, semester, score)
SELECT student_id, subject_id, semester, score FROM score_import
WHERE score IS NOT NULL                                   -- แถวที่รอครูตรวจยังไม่นำเข้า
ON CONFLICT (student_id, subject_id, semester) DO UPDATE SET score = EXCLUDED.score;

SELECT student_id, subject_id, score FROM enrollments
WHERE (student_id, subject_id) IN (SELECT student_id, subject_id FROM score_import)
ORDER BY student_id, subject_id;</pre>
</div>
                <div class="observe">🔍 <strong>หลักการซ่อมข้อมูล:</strong> (1) สำรองก่อนแก้เสมอ (ตัวอย่างที่ 1) (2) เขียนคำสั่ง SELECT หาความผิดปกติให้ครบก่อนลงมือ (3) ทำใน Transaction ตรวจผลแล้วจึง COMMIT (หน่วยที่ 6) (4) ไม่ลบข้อมูลที่น่าสงสัยทิ้งทันทีในงานจริง แต่ย้ายไปตารางแยกให้ผู้รับผิดชอบตรวจ (5) เพิ่ม Constraint เพื่อแก้ที่ต้นเหตุ</div>
                <p class="w3-ref">📚 อ่านเพิ่มเติม: <a href="https://www.postgresql.org/docs/18/amcheck.html" target="_blank" rel="noopener">PostgreSQL 18 — amcheck</a> · <a href="https://www.postgresql.org/docs/18/sql-altertable.html" target="_blank" rel="noopener">ALTER TABLE ... NOT VALID / VALIDATE CONSTRAINT</a> · <a href="https://dev.mysql.com/doc/refman/8.4/en/check-table.html" target="_blank" rel="noopener">MySQL 8.4 — CHECK TABLE</a> · <a href="https://dev.mysql.com/doc/refman/8.4/en/repair-table.html" target="_blank" rel="noopener">REPAIR TABLE</a></p>

                <!-- ===================== 7.8 ===================== -->
                <h4 class="topic-title" id="topic-7-8">เรื่องที่ 7.8: แผนการสำรองข้อมูลและบำรุงรักษา (หลัก 3-2-1)</h4>
                <p>
                    การสำรองข้อมูลที่ดีไม่ได้วัดที่ "มีไฟล์สำรอง" แต่วัดที่ <strong>"กู้คืนได้จริงภายในเวลาที่กำหนด"</strong> หลักที่นิยมใช้คือ <strong>3-2-1</strong> และกำหนดตารางงานบำรุงรักษาให้ชัดเจน ดังรูปที่ 7.6
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit7-plan.svg" alt="แผนภาพหลัก 3-2-1 คือสำเนาข้อมูล 3 ชุด เก็บในสื่อ 2 ประเภท และอย่างน้อย 1 ชุดอยู่นอกสถานที่ พร้อมตัวอย่างตารางงานสำรองข้อมูลและบำรุงรักษาแบ่งเป็นตลอดเวลา ทุกวัน ทุกสัปดาห์ และทุกเดือน" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 7.6:</strong> หลัก 3-2-1 และตัวอย่างตารางงานสำรองข้อมูลและบำรุงรักษา
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="34%">ข้อปฏิบัติ</th><th>เหตุผล</th></tr>
                    <tr><td><strong>ทดสอบกู้คืนอัตโนมัติทุกครั้ง</strong></td><td>ไฟล์สำรองที่ไม่เคยทดสอบอาจว่างเปล่า ขาดบางตาราง หรือเสียหาย และจะรู้ก็ต่อเมื่อต้องใช้ (ปฏิบัติการขั้นตอนที่ 9)</td></tr>
                    <tr><td><strong>สำรองผู้ใช้ สิทธิ์ และค่าตั้งด้วย</strong></td><td>pg_dump ไม่เก็บ Role, mysqldump ฐานข้อมูลเดียวไม่เก็บผู้ใช้ เมื่อกู้คืนบนเครื่องใหม่โปรแกรมจะเข้าใช้งานไม่ได้</td></tr>
                    <tr><td><strong>เข้ารหัสและจำกัดสิทธิ์ไฟล์สำรอง</strong></td><td>ไฟล์สำรองมีข้อมูลส่วนบุคคลทั้งหมด (เลขบัตรประชาชน เบอร์โทร) ถ้ารั่วไหลมีความผิดตาม พ.ร.บ.คุ้มครองข้อมูลส่วนบุคคล</td></tr>
                    <tr><td><strong>มีสำเนาแบบ Offline / แก้ไขไม่ได้</strong></td><td>Ransomware จะเข้ารหัสทุกไฟล์ที่เข้าถึงได้ รวมถึงไฟล์สำรองบน NAS ที่เชื่อมต่ออยู่</td></tr>
                    <tr><td><strong>เฝ้าระวังและแจ้งเตือน</strong></td><td>งานสำรองที่ล้มเหลวเงียบ ๆ, Replica ที่ตามไม่ทัน และดิสก์ที่ใกล้เต็ม ต้องมีการแจ้งเตือน</td></tr>
                    <tr><td><strong>เขียนคู่มือกู้คืน (Runbook)</strong></td><td>ตอนเกิดเหตุจริงผู้ดูแลมักตื่นตกใจ คำสั่งทีละขั้นที่ซ้อมมาแล้วช่วยลดความผิดพลาดซ้ำซ้อน</td></tr>
                </table>

                <!-- ===================== 7.9 ===================== -->
                <h4 class="topic-title" id="topic-7-9">เรื่องที่ 7.9: เปรียบเทียบเครื่องมือในระบบฐานข้อมูลต่าง ๆ</h4>
                <p>ตารางนี้สรุปจากการทดลองจริงในปฏิบัติการ (MySQL 8.4, PostgreSQL 18) และเอกสารทางการ (SQL Server, Oracle):</p>
                <div class="table-scroll">
                <table class="grading-table wide" style="margin: 15px 0;">
                    <tr><th width="15%">งาน</th><th>MySQL / MariaDB</th><th>PostgreSQL</th><th>SQL Server</th><th>Oracle</th></tr>
                    <tr><td>Logical Backup</td><td>mysqldump, MySQL Shell (<code class="inline-code">util.dumpInstance</code>), mariadb-dump</td><td>pg_dump, pg_dumpall</td><td>bcp, Generate Scripts</td><td>Data Pump (expdp / impdp)</td></tr>
                    <tr><td>Physical Backup</td><td>Percona XtraBackup, MySQL Enterprise Backup, Clone Plugin, mariadb-backup</td><td>pg_basebackup (Incremental ตั้งแต่ 17), pgBackRest</td><td><code class="inline-code">BACKUP DATABASE</code> (Full / Differential / Log)</td><td>RMAN</td></tr>
                    <tr><td>Point-in-Time Recovery</td><td>Binary Log + mysqlbinlog</td><td>WAL Archive + <code class="inline-code">recovery_target_time</code></td><td>Log Backup + <code class="inline-code">RESTORE ... WITH STOPAT</code></td><td>Archived Redo Log, Flashback</td></tr>
                    <tr><td>Replication</td><td>Source-Replica (Async / Semi-sync), Group Replication, InnoDB Cluster, Galera (MariaDB)</td><td>Streaming (Physical), Logical (Publication / Subscription)</td><td>Always On Availability Groups, Log Shipping</td><td>Data Guard, GoldenGate</td></tr>
                    <tr><td>Failover</td><td>MySQL Router + InnoDB Cluster, Orchestrator</td><td><code class="inline-code">pg_promote()</code>, Patroni</td><td>อัตโนมัติใน Availability Group</td><td>Data Guard Broker</td></tr>
                    <tr><td>ปรับสถิติ</td><td><code class="inline-code">ANALYZE TABLE</code></td><td><code class="inline-code">ANALYZE</code>, autovacuum</td><td><code class="inline-code">UPDATE STATISTICS</code></td><td><code class="inline-code">DBMS_STATS</code></td></tr>
                    <tr><td>คืนพื้นที่ / จัดระเบียบ</td><td><code class="inline-code">OPTIMIZE TABLE</code></td><td><code class="inline-code">VACUUM [FULL]</code>, pg_repack</td><td><code class="inline-code">ALTER INDEX ... REBUILD / REORGANIZE</code></td><td><code class="inline-code">ALTER TABLE ... SHRINK SPACE</code></td></tr>
                    <tr><td>ตรวจความเสียหาย</td><td><code class="inline-code">CHECK TABLE</code>, mysqlcheck</td><td>amcheck, pg_amcheck, data checksums (เปิดเป็นค่าเริ่มต้นตั้งแต่ 18)</td><td><code class="inline-code">DBCC CHECKDB</code></td><td>DBVERIFY, <code class="inline-code">RMAN VALIDATE</code></td></tr>
                    <tr><td>ซ่อมแซม</td><td><code class="inline-code">REPAIR TABLE</code> (MyISAM), <code class="inline-code">innodb_force_recovery</code> (ฉุกเฉิน)</td><td>กู้คืนจากไฟล์สำรอง (<code class="inline-code">zero_damaged_pages</code> ฉุกเฉิน)</td><td>Page Restore, <code class="inline-code">REPAIR_ALLOW_DATA_LOSS</code> (ทางเลือกสุดท้าย)</td><td>Block Media Recovery (RMAN)</td></tr>
                </table>
                </div>
                <p><strong>ฐานข้อมูลแบบ NoSQL และบริการบน Cloud:</strong></p>
                <div class="table-scroll">
                <table class="grading-table wide" style="margin: 15px 0;">
                    <tr><th width="16%">ระบบ</th><th>การสำรองข้อมูล / Replication / บำรุงรักษา</th></tr>
                    <tr><td>SQLite</td><td>ฐานข้อมูลเป็นไฟล์เดียว สำรองด้วยคำสั่ง <code class="inline-code">.backup</code> หรือ <code class="inline-code">VACUUM INTO 'file.db'</code> (ห้ามคัดลอกไฟล์ขณะกำลังเขียน), ตรวจด้วย <code class="inline-code">PRAGMA integrity_check</code>, คืนพื้นที่ด้วย <code class="inline-code">VACUUM</code></td></tr>
                    <tr><td>MongoDB</td><td>mongodump / mongorestore (Logical), Replica Set อย่างน้อย 3 เครื่องที่เลือก Primary ใหม่อัตโนมัติเมื่อ Primary เสีย, oplog ใช้ทำ Point-in-Time Recovery</td></tr>
                    <tr><td>Redis</td><td>เก็บข้อมูลลงดิสก์แบบ RDB (Snapshot เป็นรอบ) และ AOF (บันทึกทุกคำสั่ง), Replica + Sentinel สำหรับ Failover อัตโนมัติ</td></tr>
                    <tr><td>บริการบน Cloud (Amazon RDS, Google Cloud SQL, Azure Database)</td><td>สำรองอัตโนมัติทุกวันพร้อม PITR ภายในช่วงเวลาที่กำหนด, Read Replica และ Standby ต่างโซน (Multi-AZ) ที่ Failover อัตโนมัติ ผู้ดูแลยังต้องกำหนดระยะเวลาเก็บ ทดสอบกู้คืน และเก็บสำเนาไว้นอกบัญชีเองตามหลัก 3-2-1</td></tr>
                </table>
                </div>
                <p class="w3-ref">📚 แหล่งอ้างอิง: <a href="https://dev.mysql.com/doc/refman/8.4/en/replication.html" target="_blank" rel="noopener">MySQL 8.4 Replication</a> · <a href="https://www.postgresql.org/docs/18/high-availability.html" target="_blank" rel="noopener">PostgreSQL High Availability</a> · <a href="https://learn.microsoft.com/sql/relational-databases/backup-restore/back-up-and-restore-of-sql-server-databases" target="_blank" rel="noopener">SQL Server Backup and Restore</a> · <a href="https://learn.microsoft.com/sql/t-sql/database-console-commands/dbcc-checkdb-transact-sql" target="_blank" rel="noopener">DBCC CHECKDB</a> · <a href="https://docs.oracle.com/en/database/oracle/oracle-database/23/bradv/" target="_blank" rel="noopener">Oracle Backup and Recovery</a> · <a href="https://www.sqlite.org/lang_vacuum.html" target="_blank" rel="noopener">SQLite VACUUM</a> · <a href="https://www.mongodb.com/docs/manual/core/backups/" target="_blank" rel="noopener">MongoDB Backup Methods</a> · <a href="https://redis.io/docs/latest/operate/oss_and_stack/management/persistence/" target="_blank" rel="noopener">Redis Persistence</a></p>
            </section>

            <section class="lesson-section" id="playground">
                <h3>✍️ SQL Playground: ทดลองเขียนเอง</h3>
                <p>ลบโค้ดในกล่องแล้วเขียนคำสั่งของตนเอง เช่น สำรองตาราง teachers ก่อนขึ้นเงินเดือน 5% แล้วตรวจและย้อนกลับจากสำเนา ถ้าฐานข้อมูลยุ่งเหยิงให้กด "↺ คืนค่าฐานข้อมูลตัวอย่าง" ด้านบน</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL Playground</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- เขียนคำสั่ง SQL ของคุณที่นี่ แล้วกด ▶ Run SQL
-- ตัวอย่าง: สำรองก่อนแก้ไข → แก้ไข → เปรียบเทียบกับสำเนา
CREATE SCHEMA IF NOT EXISTS backup;
DROP TABLE IF EXISTS backup.teachers;
CREATE TABLE backup.teachers AS TABLE teachers;

UPDATE teachers SET salary = salary * 1.05;

SELECT t.teacher_id, t.full_name, b.salary AS old_salary, t.salary AS new_salary
FROM teachers AS t JOIN backup.teachers AS b USING (teacher_id)
ORDER BY t.teacher_id;</pre>
</div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ตัวอย่างการปฏิบัติการทีละขั้นตอน (Step-by-Step Walkthrough)</h3>
                <p>
                    ปฏิบัติการนี้ใช้ฐานข้อมูล <strong>4 เครื่อง</strong> ใน Docker ได้แก่ MySQL Primary / Replica และ PostgreSQL Primary / Replica ทุกขั้นตอนเป็นสคริปต์ในโฟลเดอร์ <code class="inline-code">labs</code> ที่แสดงคำสั่งก่อนผลลัพธ์ทุกบรรทัด (<code class="inline-code">$</code> = คำสั่ง shell, <code class="inline-code">mysql&gt;</code> / <code class="inline-code">college=#</code> = คำสั่ง SQL และ <code class="inline-code">[ชื่อเครื่อง]</code> = รันที่เครื่องนั้น) ผลลัพธ์ทั้งหมดในหน้านี้มาจากการรันจริง <strong>ต้องทำตามลำดับขั้นตอน</strong> เพราะแต่ละขั้นใช้ผลของขั้นก่อนหน้า
                </p>
                <div class="download-box">
                    📦 <strong>ดาวน์โหลดไฟล์ห้องปฏิบัติการ:</strong> <a href="downloads/unit7-backup-lab.zip" download>unit7-backup-lab.zip</a> (docker-compose.yml, สคริปต์ในโฟลเดอร์ labs และโฟลเดอร์ backups ที่เก็บไฟล์สำรอง) ใช้ Image mysql:8.4 และ postgres:18 ชุดเดียวกับหน่วยที่ 2-6
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>เตรียม Backup Lab ด้วย Docker Compose (4 เครื่อง)</strong>
                        <p>ไฟล์ <code class="inline-code">docker-compose.yml</code> สร้างเครื่อง MySQL ที่เปิด GTID (หมายเลขประจำ Transaction ที่ใช้ทั้ง PITR และ Replication) และเครื่อง PostgreSQL Replica ที่คัดลอกข้อมูลจาก Primary เองตอนเริ่มครั้งแรก โฟลเดอร์ <code class="inline-code">backups</code> ใช้ร่วมกันทุกเครื่อง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">docker-compose.yml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># Backup Lab: สำรองข้อมูล กู้คืน Replication และบำรุงรักษาฐานข้อมูล (MySQL และ PostgreSQL อย่างละ 2 เครื่อง)
# รหัสผ่านในไฟล์นี้ใช้สำหรับห้องปฏิบัติการในเครื่องตนเองเท่านั้น
services:
  # ----- MySQL เครื่องหลัก (Primary / Source): เปิด Binary Log และ GTID -----
  # Image mysql:8.4 ไม่มีโปรแกรม mysqlbinlog จึงติดตั้งชุด client เพิ่ม (ครั้งแรกใช้เวลาสร้าง Image ประมาณ 1 นาที)
  mysql-primary:
    build:
      dockerfile_inline: |
        FROM mysql:8.4
        RUN curl -fsSLo /tmp/c.rpm https://repo.mysql.com/yum/mysql-8.4-community/el/9/x86_64/mysql-community-client-8.4.13.1-1.el9.x86_64.rpm \
         &amp;&amp; rpm -i --nodeps --replacefiles /tmp/c.rpm &amp;&amp; rm /tmp/c.rpm
    image: backup-lab-mysql:8.4
    container_name: backup-mysql-primary
    hostname: mysql-primary
    command: --server-id=1 --gtid-mode=ON --enforce-gtid-consistency=ON
    environment:
      MYSQL_ROOT_PASSWORD: lab1234
      MYSQL_DATABASE: college
      TZ: Asia/Bangkok
    configs:
      - source: mysql_client
        target: /etc/mysql/conf.d/lab-client.cnf
        mode: 0444
    volumes:
      - mysql-primary-data:/var/lib/mysql
      - ./labs:/labs:ro
      - ./backups:/backups

  # ----- MySQL เครื่องสำเนา (Replica): รับการเปลี่ยนแปลงจาก Primary -----
  mysql-replica:
    image: backup-lab-mysql:8.4
    depends_on:
      - mysql-primary
    container_name: backup-mysql-replica
    hostname: mysql-replica
    command: --server-id=2 --gtid-mode=ON --enforce-gtid-consistency=ON
    environment:
      MYSQL_ROOT_PASSWORD: lab1234
      TZ: Asia/Bangkok
    configs:
      - source: mysql_client
        target: /etc/mysql/conf.d/lab-client.cnf
        mode: 0444
    volumes:
      - mysql-replica-data:/var/lib/mysql
      - ./labs:/labs:ro
      - ./backups:/backups

  # ----- PostgreSQL เครื่องหลัก: สคริปต์ใน initdb สร้างผู้ใช้ replicator และอนุญาตการเชื่อมต่อแบบ replication -----
  postgres-primary:
    image: postgres:18
    container_name: backup-postgres-primary
    hostname: postgres-primary
    environment:
      POSTGRES_PASSWORD: lab1234
      POSTGRES_DB: college
      TZ: Asia/Bangkok
    volumes:
      - postgres-primary-data:/var/lib/postgresql
      - ./labs:/labs:ro
      - ./labs/pg-primary-init.sh:/docker-entrypoint-initdb.d/pg-primary-init.sh:ro
      - ./backups:/backups

  # ----- PostgreSQL เครื่องสำเนา: ครั้งแรกคัดลอกทั้งเครื่องจาก Primary ด้วย pg_basebackup แล้วเป็น Standby -----
  postgres-replica:
    image: postgres:18
    container_name: backup-postgres-replica
    hostname: postgres-replica
    user: postgres
    command: bash /labs/pg-replica-start.sh
    depends_on:
      - postgres-primary
    environment:
      PGPASSWORD: repl1234
      TZ: Asia/Bangkok
    volumes:
      - postgres-replica-data:/var/lib/postgresql
      - ./labs:/labs:ro
      - ./backups:/backups

# ให้โปรแกรม mysql รับส่งภาษาไทย (utf8mb4) ได้ถูกต้อง (ห้ามใส่ password ในส่วนนี้)
configs:
  mysql_client:
    content: |
      [mysql]
      default-character-set=utf8mb4

volumes:
  mysql-primary-data:
  mysql-replica-data:
  postgres-primary-data:
  postgres-replica-data:</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/pg-replica-start.sh</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>#!/bin/bash
# เริ่มเครื่อง Replica: ถ้ายังไม่มีข้อมูล ให้คัดลอกทั้งเครื่องจาก Primary ก่อน (-R = ตั้งค่าเป็น Standby ให้อัตโนมัติ)
set -e
export PGDATA=/var/lib/postgresql/18/docker
until pg_isready -q -h postgres-primary -U replicator; do echo "รอ postgres-primary ..."; sleep 2; done
if [ ! -s "$PGDATA/PG_VERSION" ]; then
  mkdir -p "$PGDATA" &amp;&amp; chmod 700 "$PGDATA"
  pg_basebackup -h postgres-primary -U replicator -D "$PGDATA" -R -X stream -C -S replica1 -P
fi
exec postgres</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/common.sh (ฟังก์ชันแสดงคำสั่งที่ทุกสคริปต์ใช้)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ฟังก์ชันช่วยแสดงคำสั่งก่อนรัน (ใช้ร่วมกันทุกสคริปต์ในโฟลเดอร์ labs)
#   my / pg  &lt;เครื่อง&gt; "&lt;คำสั่ง SQL&gt;"   (localhost = เครื่องที่รันสคริปต์)
step() { echo; echo "===== $* ====="; }
show() { echo "\$ $*"; eval "$*" 2&gt;&amp;1 | grep -v -e 'Using a password' -e 'Warning: A partial dump'; }
tagh() { [ "$1" = localhost ] || printf '[%s] ' "$1"; }
my()   { echo "$(tagh "$1")mysql&gt; $2"; mysql -uroot -plab1234 -t -h "$1" college -e "$2" 2&gt;&amp;1 | grep -v 'Using a password'; }
pg()   { echo "$(tagh "$1")college=# $2"; PGPASSWORD=lab1234 psql -X -U postgres -h "$1" -d college -c "$2" 2&gt;&amp;1; }</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd backup-lab
docker compose up -d --build
docker compose ps
docker compose logs postgres-replica</pre>
</div>
                        <p style="font-size:0.9rem; color:#64748b;">💡 การเริ่มครั้งแรกใช้เวลาประมาณ 1-2 นาที (สร้าง Image ที่มีโปรแกรม mysqlbinlog และรอเครื่อง Primary พร้อม) Log ของ postgres-replica บรรทัดสุดท้ายต้องเป็น <code class="inline-code">started streaming WAL from primary</code></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mysql">MySQL</span> สำรองข้อมูลด้วย mysqldump และทดสอบกู้คืน</strong>
                        <p>โหลดข้อมูลตัวอย่าง (ไฟล์ <code class="inline-code">labs/01-mysql-seed.sql</code>) แล้วสำรอง กู้คืนลงฐานข้อมูลใหม่ และเปรียบเทียบด้วย <code class="inline-code">CHECKSUM TABLE</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/02-mysql-backup.sh</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>#!/bin/bash
# สำรองข้อมูลแบบ Logical ด้วย mysqldump แล้วกู้คืนลงฐานข้อมูลใหม่ เพื่อตรวจว่าไฟล์สำรองใช้ได้จริง
source /labs/common.sh
export MYSQL_PWD=lab1234
H=localhost

step "1) สำรองฐานข้อมูล college ทั้งหมด (โครงสร้าง + ข้อมูล + Routine + Trigger + Event)"
show "mysqldump -uroot --single-transaction --routines --triggers --events --set-gtid-purged=OFF college &gt; /backups/college.sql"
show "ls -lh /backups/college.sql"

step "2) ไฟล์สำรองคือคำสั่ง SQL ธรรมดา (ตัดมาบางบรรทัด)"
show "grep -n -m 3 -e '^CREATE TABLE' /backups/college.sql"
show "grep -m 1 -o '^INSERT INTO .students. VALUES (.\{60\}' /backups/college.sql"

step "3) กู้คืนลงฐานข้อมูลใหม่ชื่อ college_test"
show "mysql -uroot -e 'DROP DATABASE IF EXISTS college_test; CREATE DATABASE college_test'"
show "mysql -uroot college_test &lt; /backups/college.sql"

step "4) ตรวจสอบว่าข้อมูลตรงกันทุกแถว: CHECKSUM TABLE ของต้นฉบับและฉบับกู้คืนต้องเท่ากัน"
my $H "SELECT (SELECT COUNT(*) FROM college.students) AS students_src, (SELECT COUNT(*) FROM college_test.students) AS students_restored, (SELECT COUNT(*) FROM college_test.enrollments) AS enrollments_restored"
my $H "CHECKSUM TABLE college.enrollments, college_test.enrollments"

step "5) บีบอัดไฟล์สำรองและตั้งชื่อตามวันเวลา (แบบที่ใช้ในงานจริง)"
show "mysqldump -uroot --single-transaction --routines --triggers --events --set-gtid-purged=OFF college | gzip &gt; /backups/college-\$(date +%Y%m%d-%H%M).sql.gz"
show "ls -lh /backups/ | grep college"</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec mysql-primary bash -c "mysql -uroot -plab1234 college &lt; /labs/01-mysql-seed.sql"
docker compose exec mysql-primary bash /labs/02-mysql-backup.sh</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>===== 1) สำรองฐานข้อมูล college ทั้งหมด (โครงสร้าง + ข้อมูล + Routine + Trigger + Event) =====
$ mysqldump -uroot --single-transaction --routines --triggers --events --set-gtid-purged=OFF college &gt; /backups/college.sql
$ ls -lh /backups/college.sql
-rw-r--r-- 1 root root 7.4K Dec  9 16:47 /backups/college.sql

===== 2) ไฟล์สำรองคือคำสั่ง SQL ธรรมดา (ตัดมาบางบรรทัด) =====
$ grep -n -m 3 -e '^CREATE TABLE' /backups/college.sql
25:CREATE TABLE `departments` (
49:CREATE TABLE `enrollments` (
79:CREATE TABLE `students` (
$ grep -m 1 -o '^INSERT INTO .students. VALUES (.\{60\}' /backups/college.sql
INSERT INTO `students` VALUES ('6701','สมชาย','ใจดี',1,3.45,'081-111-1111

===== 3) กู้คืนลงฐานข้อมูลใหม่ชื่อ college_test =====
$ mysql -uroot -e 'DROP DATABASE IF EXISTS college_test; CREATE DATABASE college_test'
$ mysql -uroot college_test &lt; /backups/college.sql

===== 4) ตรวจสอบว่าข้อมูลตรงกันทุกแถว: CHECKSUM TABLE ของต้นฉบับและฉบับกู้คืนต้องเท่ากัน =====
mysql&gt; SELECT (SELECT COUNT(*) FROM college.students) AS students_src, (SELECT COUNT(*) FROM college_test.students) AS students_restored, (SELECT COUNT(*) FROM college_test.enrollments) AS enrollments_restored
+--------------+-------------------+----------------------+
| students_src | students_restored | enrollments_restored |
+--------------+-------------------+----------------------+
|            8 |                 8 |                   12 |
+--------------+-------------------+----------------------+
mysql&gt; CHECKSUM TABLE college.enrollments, college_test.enrollments
+--------------------------+------------+
| Table                    | Checksum   |
+--------------------------+------------+
| college.enrollments      | 1347507329 |
| college_test.enrollments | 1347507329 |
+--------------------------+------------+

===== 5) บีบอัดไฟล์สำรองและตั้งชื่อตามวันเวลา (แบบที่ใช้ในงานจริง) =====
$ mysqldump -uroot --single-transaction --routines --triggers --events --set-gtid-purged=OFF college | gzip &gt; /backups/college-$(date +%Y%m%d-%H%M).sql.gz
$ ls -lh /backups/ | grep college
-rw-r--r-- 1 root root 1.9K Dec  9 16:47 college-20261209-1647.sql.gz
-rw-r--r-- 1 root root 7.4K Dec  9 16:47 college.sql</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> ไฟล์สำรองขนาด 7.4 KB คือคำสั่ง SQL ธรรมดาที่อ่านได้ เมื่อบีบอัดเหลือ 1.9 KB ค่า Checksum ของต้นฉบับและฉบับกู้คืนเท่ากัน แสดงว่าข้อมูลครบทุกแถว <code class="inline-code">--single-transaction</code> ทำให้ได้ข้อมูล ณ เวลาเดียวโดยไม่ต้องล็อกตาราง (ใช้ได้กับ InnoDB)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mysql">MySQL</span> Point-in-Time Recovery: กู้คืนข้อมูลหลัง DELETE ลืมใส่ WHERE</strong>
                        <p>จำลองเหตุการณ์หนึ่งวัน: สำรองตอนกลางคืน → มีงานถูกต้องระหว่างวัน → ลบข้อมูลผิดพลาด → มีงานถูกต้องต่อ แล้วกู้คืนโดย <strong>ข้ามเฉพาะ Transaction ที่ผิด</strong> งานอื่นทั้งก่อนและหลังเหตุยังอยู่ครบ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/03-mysql-pitr.sh</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>#!/bin/bash
# Point-in-Time Recovery: กู้คืนจากไฟล์สำรองเต็ม + Binary Log โดยข้ามเฉพาะคำสั่งที่ผิดพลาด
source /labs/common.sh
export MYSQL_PWD=lab1234
H=localhost

step "1) 02:00 น. สำรองข้อมูลเต็ม (--source-data=2 จดตำแหน่ง Binary Log ณ เวลาที่สำรองไว้ในไฟล์)"
show "mysqldump -uroot --single-transaction --source-data=2 --set-gtid-purged=OFF college &gt; /backups/full-0200.sql"
show "grep -m 1 'CHANGE REPLICATION SOURCE' /backups/full-0200.sql"
POS_LINE=$(grep -m 1 'CHANGE REPLICATION SOURCE' /backups/full-0200.sql)
FILE=$(echo "$POS_LINE" | sed "s/.*SOURCE_LOG_FILE='\([^']*\)'.*/\1/")
POS=$(echo "$POS_LINE" | sed 's/.*SOURCE_LOG_POS=\([0-9]*\).*/\1/')

step "2) ระหว่างวัน: มีงานที่ถูกต้องเกิดขึ้นหลังการสำรอง"
my $H "INSERT INTO students VALUES ('6709','กานดา','ขยันยิ่ง',1,3.10,'081-111-1119','1100100000019','กำลังศึกษา')"
my $H "INSERT INTO enrollments VALUES ('6709','DB301','1/2569',77)"
my $H "UPDATE enrollments SET score = 60 WHERE student_id = '6703' AND subject_id = 'DB301'"

step "3) 14:35 น. เกิดเหตุ: ลบข้อมูลการลงทะเบียนทั้งตารางโดยลืมใส่ WHERE"
my $H "DELETE FROM enrollments"

step "4) หลังเกิดเหตุยังมีงานที่ถูกต้องต่ออีก (ต้องไม่หายไปด้วย)"
my $H "INSERT INTO teachers VALUES (104, 'อ.กมล ข้อมูลดี', 1, 29000.00)"
my $H "SELECT COUNT(*) AS enrollments_now FROM enrollments"

step "5) หยุดรับงานแล้วจดตำแหน่งสุดท้ายของ Binary Log ก่อนเริ่มกู้คืน (การกู้คืนเองก็ถูกบันทึกลง Binary Log ด้วย จึงต้องหยุดเล่นที่ตำแหน่งนี้)"
my $H "SHOW BINARY LOG STATUS"
END=$(mysql -uroot -N -e "SHOW BINARY LOG STATUS" | awk '{print $2}')

step "6) ค้นหาคำสั่งที่ผิดพลาดใน Binary Log (ROW format: เห็นข้อมูลทุกแถวที่ถูกลบ)"
show "mysqlbinlog --start-position=$POS --base64-output=DECODE-ROWS -v /var/lib/mysql/$FILE | grep -e 'GTID_NEXT=' -e '^### [A-Z]* ' | grep -v AUTOMATIC | head -12"
BAD=$(mysqlbinlog --start-position=$POS --base64-output=DECODE-ROWS -v /var/lib/mysql/$FILE \
      | awk -F"'" '/GTID_NEXT=.*:/{g=$2} /^### DELETE FROM `college`.`enrollments`/{print g; exit}')
echo "→ Transaction ที่ลบข้อมูลคือ GTID $BAD"

step "7) กู้คืนลงฐานข้อมูล college_pitr โดยไม่บันทึกการกู้คืนลง Binary Log (sql_log_bin=0): (ก) โหลดไฟล์สำรองเต็ม (ข) เล่น Binary Log จากตำแหน่ง $POS ถึง $END โดยข้าม $BAD"
show "mysql -uroot --init-command='SET sql_log_bin=0' -e 'DROP DATABASE IF EXISTS college_pitr; CREATE DATABASE college_pitr'"
show "mysql -uroot --init-command='SET sql_log_bin=0' college_pitr &lt; /backups/full-0200.sql"
show "mysqlbinlog --start-position=$POS --stop-position=$END --exclude-gtids='$BAD' --skip-gtids --rewrite-db='college-&gt;college_pitr' /var/lib/mysql/$FILE | mysql -uroot --init-command='SET sql_log_bin=0'"

step "8) ตรวจผล: ข้อมูลกลับมาครบ รวมทั้งงานที่ทำหลังการสำรองและหลังเกิดเหตุ"
my $H "SELECT 'college (เสียหาย)' AS db, (SELECT COUNT(*) FROM college.enrollments) AS enrollments, (SELECT COUNT(*) FROM college.teachers) AS teachers UNION ALL SELECT 'college_pitr (กู้คืน)', (SELECT COUNT(*) FROM college_pitr.enrollments), (SELECT COUNT(*) FROM college_pitr.teachers)"
my $H "SELECT student_id, subject_id, score FROM college_pitr.enrollments WHERE student_id IN ('6703','6709') ORDER BY student_id, subject_id"

step "9) ซ่อมฐานข้อมูลจริง: คัดลอกตารางที่กู้ได้กลับไป"
my $H "INSERT INTO college.enrollments SELECT * FROM college_pitr.enrollments"
my $H "SELECT COUNT(*) AS enrollments_repaired FROM college.enrollments"</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec mysql-primary bash /labs/03-mysql-pitr.sh</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ตัดค่าของแถวที่ Binary Log แสดงออกบางส่วน)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>===== 1) 02:00 น. สำรองข้อมูลเต็ม (--source-data=2 จดตำแหน่ง Binary Log ณ เวลาที่สำรองไว้ในไฟล์) =====
$ mysqldump -uroot --single-transaction --source-data=2 --set-gtid-purged=OFF college &gt; /backups/full-0200.sql
$ grep -m 1 'CHANGE REPLICATION SOURCE' /backups/full-0200.sql
-- CHANGE REPLICATION SOURCE TO SOURCE_LOG_FILE='binlog.000002', SOURCE_LOG_POS=15505;

===== 2) ระหว่างวัน: มีงานที่ถูกต้องเกิดขึ้นหลังการสำรอง =====
mysql&gt; INSERT INTO students VALUES ('6709','กานดา','ขยันยิ่ง',1,3.10,'081-111-1119','1100100000019','กำลังศึกษา')
mysql&gt; INSERT INTO enrollments VALUES ('6709','DB301','1/2569',77)
mysql&gt; UPDATE enrollments SET score = 60 WHERE student_id = '6703' AND subject_id = 'DB301'

===== 3) 14:35 น. เกิดเหตุ: ลบข้อมูลการลงทะเบียนทั้งตารางโดยลืมใส่ WHERE =====
mysql&gt; DELETE FROM enrollments

===== 4) หลังเกิดเหตุยังมีงานที่ถูกต้องต่ออีก (ต้องไม่หายไปด้วย) =====
mysql&gt; INSERT INTO teachers VALUES (104, 'อ.กมล ข้อมูลดี', 1, 29000.00)
mysql&gt; SELECT COUNT(*) AS enrollments_now FROM enrollments
+-----------------+
| enrollments_now |
+-----------------+
|               0 |
+-----------------+

===== 5) หยุดรับงานแล้วจดตำแหน่งสุดท้ายของ Binary Log ก่อนเริ่มกู้คืน (การกู้คืนเองก็ถูกบันทึกลง Binary Log ด้วย จึงต้องหยุดเล่นที่ตำแหน่งนี้) =====
mysql&gt; SHOW BINARY LOG STATUS
+---------------+----------+--------------+------------------+-------------------------------------------+
| File          | Position | Binlog_Do_DB | Binlog_Ignore_DB | Executed_Gtid_Set                         |
+---------------+----------+--------------+------------------+-------------------------------------------+
| binlog.000002 |    17546 |              |                  | 636e6315-f3b5-11f1-86aa-1a521bbd1a69:1-49 |
+---------------+----------+--------------+------------------+-------------------------------------------+

===== 6) ค้นหาคำสั่งที่ผิดพลาดใน Binary Log (ROW format: เห็นข้อมูลทุกแถวที่ถูกลบ) =====
$ mysqlbinlog --start-position=15505 --base64-output=DECODE-ROWS -v /var/lib/mysql/binlog.000002 | grep -e 'GTID_NEXT=' -e '^### [A-Z]* ' | grep -v AUTOMATIC | head -12
SET @@SESSION.GTID_NEXT= '636e6315-f3b5-11f1-86aa-1a521bbd1a69:45'/*!*/;
### INSERT INTO `college`.`students`
###   @1='6709'
###   @2='กานดา'
###   @3='ขยันยิ่ง'
###   @4=1
###   @5=3.10
###   @6='081-111-1119'
###   @7='1100100000019'
###   @8='กำลังศึกษา'
SET @@SESSION.GTID_NEXT= '636e6315-f3b5-11f1-86aa-1a521bbd1a69:46'/*!*/;
### INSERT INTO `college`.`enrollments`
→ Transaction ที่ลบข้อมูลคือ GTID 636e6315-f3b5-11f1-86aa-1a521bbd1a69:48

===== 7) กู้คืนลงฐานข้อมูล college_pitr โดยไม่บันทึกการกู้คืนลง Binary Log (sql_log_bin=0): (ก) โหลดไฟล์สำรองเต็ม (ข) เล่น Binary Log จากตำแหน่ง 15505 ถึง 17546 โดยข้าม 636e6315-f3b5-11f1-86aa-1a521bbd1a69:48 =====
$ mysql -uroot --init-command='SET sql_log_bin=0' -e 'DROP DATABASE IF EXISTS college_pitr; CREATE DATABASE college_pitr'
$ mysql -uroot --init-command='SET sql_log_bin=0' college_pitr &lt; /backups/full-0200.sql
$ mysqlbinlog --start-position=15505 --stop-position=17546 --exclude-gtids='636e6315-f3b5-11f1-86aa-1a521bbd1a69:48' --skip-gtids --rewrite-db='college-&gt;college_pitr' /var/lib/mysql/binlog.000002 | mysql -uroot --init-command='SET sql_log_bin=0'

===== 8) ตรวจผล: ข้อมูลกลับมาครบ รวมทั้งงานที่ทำหลังการสำรองและหลังเกิดเหตุ =====
mysql&gt; SELECT 'college (เสียหาย)' AS db, (SELECT COUNT(*) FROM college.enrollments) AS enrollments, (SELECT COUNT(*) FROM college.teachers) AS teachers UNION ALL SELECT 'college_pitr (กู้คืน)', (SELECT COUNT(*) FROM college_pitr.enrollments), (SELECT COUNT(*) FROM college_pitr.teachers)
+-----------------------------------+-------------+----------+
| db                                | enrollments | teachers |
+-----------------------------------+-------------+----------+
| college (เสียหาย)                 |           0 |        4 |
| college_pitr (กู้คืน)             |          13 |        4 |
+-----------------------------------+-------------+----------+
mysql&gt; SELECT student_id, subject_id, score FROM college_pitr.enrollments WHERE student_id IN ('6703','6709') ORDER BY student_id, subject_id
+------------+------------+-------+
| student_id | subject_id | score |
+------------+------------+-------+
| 6703       | DB301      |    60 |
| 6703       | WEB302     |    55 |
| 6709       | DB301      |    77 |
+------------+------------+-------+

===== 9) ซ่อมฐานข้อมูลจริง: คัดลอกตารางที่กู้ได้กลับไป =====
mysql&gt; INSERT INTO college.enrollments SELECT * FROM college_pitr.enrollments
mysql&gt; SELECT COUNT(*) AS enrollments_repaired FROM college.enrollments
+----------------------+
| enrollments_repaired |
+----------------------+
|                   13 |
+----------------------+</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> (1) ไฟล์สำรองจดตำแหน่ง Binary Log ณ เวลาที่สำรองไว้ในบรรทัด <code class="inline-code">CHANGE REPLICATION SOURCE TO</code> (2) Binary Log แบบ ROW เก็บค่าของทุกแถวที่เปลี่ยน จึงหา Transaction ที่ลบข้อมูลได้จากหมายเลข GTID (3) ฐานข้อมูลที่กู้คืนมี 13 แถว รวมนักศึกษา 6709 ที่เพิ่มหลังการสำรอง คะแนน 60 ที่แก้หลังการสำรอง และอาจารย์ 104 ที่เพิ่มหลังเหตุ <strong>ข้อควรระวังที่ผู้เขียนพบจริง:</strong> การกู้คืนเองก็ถูกบันทึกลง Binary Log ถ้าไม่ใช้ <code class="inline-code">--stop-position</code> และ <code class="inline-code">sql_log_bin=0</code> การเล่น Log จะเล่นคำสั่ง DROP DATABASE college_pitr ของการกู้คืนซ้ำ ผลจึงกลับไปเท่ากับไฟล์สำรองโดยไม่มี Error ใด ๆ</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mysql">MySQL</span> ตั้งค่า Replication แบบ GTID และทดสอบ</strong>
                        <p>สคริปต์ทั้งสองรันที่เครื่อง <code class="inline-code">mysql-replica</code> และเชื่อมไปที่ <code class="inline-code">mysql-primary</code> เมื่อต้องสั่งที่ Primary:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/04-mysql-replica-setup.sh</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>#!/bin/bash
# ตั้งค่า Replication: mysql-primary (Source) → mysql-replica (Replica) แบบ GTID   รันในเครื่อง mysql-replica
source /labs/common.sh
export MYSQL_PWD=lab1234

step "1) ที่ Primary: สร้างผู้ใช้สำหรับ Replication"
my mysql-primary "CREATE USER IF NOT EXISTS 'repl'@'%' IDENTIFIED BY 'repl1234'"
my mysql-primary "GRANT REPLICATION SLAVE ON *.* TO 'repl'@'%'"

step "2) คัดลอกข้อมูลตั้งต้นจาก Primary (ไฟล์สำรองจดชุด GTID ที่มีอยู่แล้ว เพื่อให้ Replica รู้ว่าต้องรับต่อจากจุดใด)"
show "mysqldump -h mysql-primary -uroot --single-transaction --set-gtid-purged=ON --databases college &gt; /backups/replica-seed.sql"
show "grep -A1 -m 1 'GTID_PURGED' /backups/replica-seed.sql | cut -c1-90"

step "3) ที่ Replica: ล้างประวัติ GTID ของตนเอง แล้วโหลดข้อมูลตั้งต้น"
show "mysql -uroot -e 'RESET BINARY LOGS AND GTIDS'"
show "mysql -uroot &lt; /backups/replica-seed.sql"

step "4) ที่ Replica: ชี้ไปยัง Primary แล้วเริ่มรับข้อมูล"
my localhost "CHANGE REPLICATION SOURCE TO SOURCE_HOST='mysql-primary', SOURCE_USER='repl', SOURCE_PASSWORD='repl1234', SOURCE_AUTO_POSITION=1, GET_SOURCE_PUBLIC_KEY=1"
my localhost "START REPLICA"
my localhost "SET GLOBAL super_read_only = ON"
sleep 2

step "5) ตรวจสถานะ: Replica_IO_Running และ Replica_SQL_Running ต้องเป็น Yes ทั้งคู่"
show "mysql -uroot -e 'SHOW REPLICA STATUS\G' | grep -E ' (Source_Host|Replica_IO_Running|Replica_SQL_Running|Seconds_Behind_Source|Last_IO_Error|Last_SQL_Error|Retrieved_Gtid_Set|Executed_Gtid_Set|Auto_Position):'"</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec mysql-replica bash /labs/04-mysql-replica-setup.sh
docker compose exec mysql-replica bash /labs/05-mysql-replica-test.sh</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output ของ 04 (ตั้งค่า)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>===== 1) ที่ Primary: สร้างผู้ใช้สำหรับ Replication =====
[mysql-primary] mysql&gt; CREATE USER IF NOT EXISTS 'repl'@'%' IDENTIFIED BY 'repl1234'
[mysql-primary] mysql&gt; GRANT REPLICATION SLAVE ON *.* TO 'repl'@'%'

===== 2) คัดลอกข้อมูลตั้งต้นจาก Primary (ไฟล์สำรองจดชุด GTID ที่มีอยู่แล้ว เพื่อให้ Replica รู้ว่าต้องรับต่อจากจุดใด) =====
$ mysqldump -h mysql-primary -uroot --single-transaction --set-gtid-purged=ON --databases college &gt; /backups/replica-seed.sql
$ grep -A1 -m 1 'GTID_PURGED' /backups/replica-seed.sql | cut -c1-90
SET @@GLOBAL.GTID_PURGED=/*!80000 '+'*/ '636e6315-f3b5-11f1-86aa-1a521bbd1a69:1-52';

===== 3) ที่ Replica: ล้างประวัติ GTID ของตนเอง แล้วโหลดข้อมูลตั้งต้น =====
$ mysql -uroot -e 'RESET BINARY LOGS AND GTIDS'
$ mysql -uroot &lt; /backups/replica-seed.sql

===== 4) ที่ Replica: ชี้ไปยัง Primary แล้วเริ่มรับข้อมูล =====
mysql&gt; CHANGE REPLICATION SOURCE TO SOURCE_HOST='mysql-primary', SOURCE_USER='repl', SOURCE_PASSWORD='repl1234', SOURCE_AUTO_POSITION=1, GET_SOURCE_PUBLIC_KEY=1
mysql&gt; START REPLICA
mysql&gt; SET GLOBAL super_read_only = ON

===== 5) ตรวจสถานะ: Replica_IO_Running และ Replica_SQL_Running ต้องเป็น Yes ทั้งคู่ =====
$ mysql -uroot -e 'SHOW REPLICA STATUS\G' | grep -E ' (Source_Host|Replica_IO_Running|Replica_SQL_Running|Seconds_Behind_Source|Last_IO_Error|Last_SQL_Error|Retrieved_Gtid_Set|Executed_Gtid_Set|Auto_Position):'
                  Source_Host: mysql-primary
           Replica_IO_Running: Yes
          Replica_SQL_Running: Yes
        Seconds_Behind_Source: 0
                Last_IO_Error: 
               Last_SQL_Error: 
           Retrieved_Gtid_Set: 
            Executed_Gtid_Set: 636e6315-f3b5-11f1-86aa-1a521bbd1a69:1-52
                Auto_Position: 1</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output ของ 05 (ทดสอบ)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>===== 1) เขียนที่ Primary แล้วอ่านที่ Replica =====
[mysql-primary] mysql&gt; INSERT INTO students VALUES ('6710','ภูมิ','ใฝ่ดี',1,2.90,'081-111-1120','1100100000020','กำลังศึกษา')
--- อ่านที่ Replica ---
mysql&gt; SELECT @@hostname AS server, @@server_id AS server_id, student_id, first_name FROM students WHERE student_id = '6710'
+---------------+-----------+------------+--------------+
| server        | server_id | student_id | first_name   |
+---------------+-----------+------------+--------------+
| mysql-replica |         2 | 6710       | ภูมิ         |
+---------------+-----------+------------+--------------+

===== 2) Replica อ่านได้อย่างเดียว: เขียนตรงที่ Replica ไม่ได้ =====
mysql&gt; UPDATE students SET gpa = 4.00 WHERE student_id = '6710'
ERROR 1290 (HY000) at line 1: The MySQL server is running with the --super-read-only option so it cannot execute this statement

===== 3) Replica หยุดรับข้อมูลชั่วคราว (เช่น เครือข่ายขัดข้อง) ระหว่างนั้น Primary ยังทำงานต่อ =====
mysql&gt; STOP REPLICA
[mysql-primary] mysql&gt; UPDATE students SET gpa = 3.15 WHERE student_id = '6710'
mysql&gt; SELECT 'replica (ข้อมูลเก่า)' AS server, gpa FROM students WHERE student_id = '6710'
+------------------------------------------+------+
| server                                   | gpa  |
+------------------------------------------+------+
| replica (ข้อมูลเก่า)                     | 2.90 |
+------------------------------------------+------+
$ mysql -uroot -e 'SHOW REPLICA STATUS\G' | grep -E ' (Replica_IO_Running|Replica_SQL_Running|Seconds_Behind_Source):'
           Replica_IO_Running: No
          Replica_SQL_Running: No
        Seconds_Behind_Source: NULL
mysql&gt; START REPLICA
mysql&gt; SELECT 'replica (ตามทันแล้ว)' AS server, gpa FROM students WHERE student_id = '6710'
+------------------------------------------+------+
| server                                   | gpa  |
+------------------------------------------+------+
| replica (ตามทันแล้ว)                     | 3.15 |
+------------------------------------------+------+

===== 4) Replication ไม่ใช่การสำรองข้อมูล: คำสั่งที่ผิดพลาดถูกคัดลอกไปด้วยทันที =====
[mysql-primary] mysql&gt; DELETE FROM teachers
mysql&gt; SELECT COUNT(*) AS teachers_on_replica FROM teachers
+---------------------+
| teachers_on_replica |
+---------------------+
|                   0 |
+---------------------+
--- กู้คืนจากไฟล์สำรอง (ฐานข้อมูล college_test ที่กู้คืนไว้ในขั้นตอนที่ 2) ---
[mysql-primary] mysql&gt; INSERT INTO teachers SELECT * FROM college_test.teachers
mysql&gt; SELECT COUNT(*) AS teachers_on_replica FROM teachers
+---------------------+
| teachers_on_replica |
+---------------------+
|                   3 |
+---------------------+</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> (1) ไฟล์สำรองเก็บชุด GTID ที่ Primary ทำไปแล้ว (<code class="inline-code">GTID_PURGED</code>) Replica จึงรู้ว่าต้องรับต่อจาก Transaction ใด โดยไม่ต้องระบุไฟล์และตำแหน่ง (<code class="inline-code">SOURCE_AUTO_POSITION=1</code>) (2) <code class="inline-code">server_id</code> = 2 ยืนยันว่าอ่านจาก Replica (3) <code class="inline-code">super_read_only</code> ป้องกันการเขียนตรงที่ Replica ซึ่งจะทำให้ข้อมูลไม่ตรงกัน (4) ระหว่างหยุดรับข้อมูล Replica เห็นค่าเก่า 2.90 และตามทันเองเมื่อเริ่มใหม่ (5) <strong>DELETE ที่ Primary ทำให้ Replica ไม่มีอาจารย์เหลือเลยภายใน 1 วินาที</strong> ต้องกู้จากไฟล์สำรองเท่านั้น</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mysql">MySQL</span> บำรุงรักษา (OPTIMIZE, ANALYZE, CHECK) และซ่อมตาราง MyISAM ที่ไฟล์เสียหาย</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/06-mysql-maintenance.sh</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>#!/bin/bash
# บำรุงรักษาตาราง InnoDB: ANALYZE, OPTIMIZE (คืนพื้นที่หลังลบข้อมูลจำนวนมาก), CHECK และ mysqlcheck
source /labs/common.sh
export MYSQL_PWD=lab1234
H=localhost

step "1) สร้างตารางประวัติการเข้าใช้ระบบ 200,000 แถว"
my $H "CREATE TABLE IF NOT EXISTS access_log (id INT AUTO_INCREMENT PRIMARY KEY, student_id VARCHAR(10), page VARCHAR(100), visited_at DATETIME, INDEX (student_id)) ENGINE=InnoDB"
my $H "TRUNCATE access_log"
my $H "SET SESSION cte_max_recursion_depth = 200000; INSERT INTO access_log (student_id, page, visited_at) WITH RECURSIVE n(i) AS (SELECT 1 UNION ALL SELECT i + 1 FROM n WHERE i &lt; 200000) SELECT CONCAT('67', LPAD(i % 10 + 1, 2, '0')), CONCAT('/course/page-', i % 500), NOW() - INTERVAL (i * 7919 % 200000) MINUTE FROM n"
show "ls -lh /var/lib/mysql/college/access_log.ibd | awk '{print \$5, \$9}'"

step "2) ลบประวัติที่เก่ากว่า 30 วัน (ประมาณ 78%) แล้วดูขนาดไฟล์: ไฟล์ไม่เล็กลง พื้นที่ว่างค้างอยู่ในไฟล์"
my $H "DELETE FROM access_log WHERE visited_at &lt; NOW() - INTERVAL 30 DAY"
my $H "ANALYZE TABLE access_log"
my $H "SET SESSION information_schema_stats_expiry = 0; SELECT table_rows, ROUND(data_length/1048576, 1) AS data_mb, ROUND(index_length/1048576, 1) AS index_mb, ROUND(data_free/1048576, 1) AS free_mb FROM information_schema.tables WHERE table_schema = 'college' AND table_name = 'access_log'"
show "ls -lh /var/lib/mysql/college/access_log.ibd | awk '{print \$5, \$9}'"

step "3) OPTIMIZE TABLE: สร้างตารางใหม่ให้กระชับ แล้วคืนพื้นที่ให้ระบบ (InnoDB ทำเป็น ALTER TABLE ... FORCE + ANALYZE)"
my $H "OPTIMIZE TABLE access_log"
my $H "SET SESSION information_schema_stats_expiry = 0; SELECT table_rows, ROUND(data_length/1048576, 1) AS data_mb, ROUND(index_length/1048576, 1) AS index_mb, ROUND(data_free/1048576, 1) AS free_mb FROM information_schema.tables WHERE table_schema = 'college' AND table_name = 'access_log'"
show "ls -lh /var/lib/mysql/college/access_log.ibd | awk '{print \$5, \$9}'"

step "4) CHECK TABLE: ตรวจความถูกต้องของตารางและ Index"
my $H "CHECK TABLE students, enrollments, access_log EXTENDED"

step "5) mysqlcheck: ตรวจ / ปรับสถิติทุกตารางในคำสั่งเดียว (เหมาะกับใส่ในงานตามเวลา)"
show "mysqlcheck -uroot --check college"
show "mysqlcheck -uroot --analyze college | head -3"</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec mysql-primary bash /labs/06-mysql-maintenance.sh
docker compose exec mysql-primary bash /labs/07-mysql-myisam-repair.sh</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output ของ 06</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>===== 1) สร้างตารางประวัติการเข้าใช้ระบบ 200,000 แถว =====
mysql&gt; CREATE TABLE IF NOT EXISTS access_log (id INT AUTO_INCREMENT PRIMARY KEY, student_id VARCHAR(10), page VARCHAR(100), visited_at DATETIME, INDEX (student_id)) ENGINE=InnoDB
mysql&gt; TRUNCATE access_log
mysql&gt; SET SESSION cte_max_recursion_depth = 200000; INSERT INTO access_log (student_id, page, visited_at) WITH RECURSIVE n(i) AS (SELECT 1 UNION ALL SELECT i + 1 FROM n WHERE i &lt; 200000) SELECT CONCAT('67', LPAD(i % 10 + 1, 2, '0')), CONCAT('/course/page-', i % 500), NOW() - INTERVAL (i * 7919 % 200000) MINUTE FROM n
$ ls -lh /var/lib/mysql/college/access_log.ibd | awk '{print $5, $9}'
23M /var/lib/mysql/college/access_log.ibd

===== 2) ลบประวัติที่เก่ากว่า 30 วัน (ประมาณ 78%) แล้วดูขนาดไฟล์: ไฟล์ไม่เล็กลง พื้นที่ว่างค้างอยู่ในไฟล์ =====
mysql&gt; DELETE FROM access_log WHERE visited_at &lt; NOW() - INTERVAL 30 DAY
mysql&gt; ANALYZE TABLE access_log
+--------------------+---------+----------+----------+
| Table              | Op      | Msg_type | Msg_text |
+--------------------+---------+----------+----------+
| college.access_log | analyze | status   | OK       |
+--------------------+---------+----------+----------+
mysql&gt; SET SESSION information_schema_stats_expiry = 0; SELECT table_rows, ROUND(data_length/1048576, 1) AS data_mb, ROUND(index_length/1048576, 1) AS index_mb, ROUND(data_free/1048576, 1) AS free_mb FROM information_schema.tables WHERE table_schema = 'college' AND table_name = 'access_log'
+------------+---------+----------+---------+
| TABLE_ROWS | data_mb | index_mb | free_mb |
+------------+---------+----------+---------+
|      42630 |    10.5 |      4.5 |     4.0 |
+------------+---------+----------+---------+
$ ls -lh /var/lib/mysql/college/access_log.ibd | awk '{print $5, $9}'
23M /var/lib/mysql/college/access_log.ibd

===== 3) OPTIMIZE TABLE: สร้างตารางใหม่ให้กระชับ แล้วคืนพื้นที่ให้ระบบ (InnoDB ทำเป็น ALTER TABLE ... FORCE + ANALYZE) =====
mysql&gt; OPTIMIZE TABLE access_log
+--------------------+----------+----------+-------------------------------------------------------------------+
| Table              | Op       | Msg_type | Msg_text                                                          |
+--------------------+----------+----------+-------------------------------------------------------------------+
| college.access_log | optimize | note     | Table does not support optimize, doing recreate + analyze instead |
| college.access_log | optimize | status   | OK                                                                |
+--------------------+----------+----------+-------------------------------------------------------------------+
mysql&gt; SET SESSION information_schema_stats_expiry = 0; SELECT table_rows, ROUND(data_length/1048576, 1) AS data_mb, ROUND(index_length/1048576, 1) AS index_mb, ROUND(data_free/1048576, 1) AS free_mb FROM information_schema.tables WHERE table_schema = 'college' AND table_name = 'access_log'
+------------+---------+----------+---------+
| TABLE_ROWS | data_mb | index_mb | free_mb |
+------------+---------+----------+---------+
|      42935 |     3.5 |      1.5 |     2.0 |
+------------+---------+----------+---------+
$ ls -lh /var/lib/mysql/college/access_log.ibd | awk '{print $5, $9}'
11M /var/lib/mysql/college/access_log.ibd

===== 4) CHECK TABLE: ตรวจความถูกต้องของตารางและ Index =====
mysql&gt; CHECK TABLE students, enrollments, access_log EXTENDED
+---------------------+-------+----------+----------+
| Table               | Op    | Msg_type | Msg_text |
+---------------------+-------+----------+----------+
| college.students    | check | status   | OK       |
| college.enrollments | check | status   | OK       |
| college.access_log  | check | status   | OK       |
+---------------------+-------+----------+----------+

===== 5) mysqlcheck: ตรวจ / ปรับสถิติทุกตารางในคำสั่งเดียว (เหมาะกับใส่ในงานตามเวลา) =====
$ mysqlcheck -uroot --check college
college.access_log                                 OK
college.departments                                OK
college.enrollments                                OK
college.students                                   OK
college.subjects                                   OK
college.teachers                                   OK
$ mysqlcheck -uroot --analyze college | head -3
college.access_log                                 OK
college.departments                                OK
college.enrollments                                OK</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> หลังลบข้อมูลประมาณ 78% ไฟล์ <code class="inline-code">.ibd</code> ยังเป็น 23 MB เท่าเดิม พื้นที่ว่างค้างอยู่ในไฟล์ หลัง OPTIMIZE TABLE ซึ่ง InnoDB ทำเป็นการสร้างตารางใหม่ (recreate + analyze) ไฟล์เหลือ 11 MB (ค่า table_rows เป็นค่าประมาณจากการสุ่ม จึงไม่ตรงกับจำนวนจริงทุกครั้ง)</p>
                        <p>ต่อไปทำให้ไฟล์ Index ของตาราง MyISAM เสียหายโดยตั้งใจ ด้วยการเขียนข้อมูลสุ่มทับกลางไฟล์ <code class="inline-code">.MYI</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/07-mysql-myisam-repair.sh</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>#!/bin/bash
# ทำให้ไฟล์ Index ของตาราง MyISAM เสียหาย แล้วตรวจและซ่อมด้วย CHECK TABLE / REPAIR TABLE
source /labs/common.sh
export MYSQL_PWD=lab1234
H=localhost

step "1) สร้างตาราง MyISAM (ตารางแบบเก่าที่ไม่มี Transaction และไม่มี Crash Recovery)"
my $H "DROP TABLE IF EXISTS students_archive"
my $H "CREATE TABLE students_archive (student_id VARCHAR(10) PRIMARY KEY, first_name VARCHAR(40), gpa DECIMAL(3,2), INDEX (gpa)) ENGINE=MyISAM"
my $H "INSERT INTO students_archive SELECT student_id, first_name, gpa FROM students"
my $H "FLUSH TABLES students_archive"
show "ls -l /var/lib/mysql/college/ | grep students_archive | awk '{print \$5, \$9}'"

step "2) จำลองเหตุการณ์ไฟล์เสียหาย (เช่น ไฟดับขณะเขียน ดิสก์เสีย): เขียนข้อมูลขยะทับไฟล์ Index (.MYI)"
show "dd if=/dev/urandom of=\$(ls /var/lib/mysql/college/students_archive*.MYI) bs=1 seek=1024 count=1024 conv=notrunc status=none"
my $H "FLUSH TABLES students_archive"

step "3) ตรวจพบความเสียหาย"
my $H "SELECT student_id, first_name FROM students_archive WHERE gpa &gt; 3.5"
my $H "CHECK TABLE students_archive"

step "4) ซ่อมแซม: REPAIR TABLE สร้าง Index ใหม่จากไฟล์ข้อมูล (.MYD)"
my $H "REPAIR TABLE students_archive"
my $H "CHECK TABLE students_archive"
my $H "SELECT COUNT(*) AS rows_after_repair FROM students_archive"

step "5) ตาราง InnoDB ใช้ REPAIR TABLE ไม่ได้ (ซ่อมตัวเองด้วย Redo Log ตอนเริ่มระบบ หรือกู้คืนจากไฟล์สำรอง)"
my $H "REPAIR TABLE students"</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output ของ 07</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>===== 1) สร้างตาราง MyISAM (ตารางแบบเก่าที่ไม่มี Transaction และไม่มี Crash Recovery) =====
mysql&gt; DROP TABLE IF EXISTS students_archive
mysql&gt; CREATE TABLE students_archive (student_id VARCHAR(10) PRIMARY KEY, first_name VARCHAR(40), gpa DECIMAL(3,2), INDEX (gpa)) ENGINE=MyISAM
mysql&gt; INSERT INTO students_archive SELECT student_id, first_name, gpa FROM students
mysql&gt; FLUSH TABLES students_archive
$ ls -l /var/lib/mysql/college/ | grep students_archive | awk '{print $5, $9}'
272 students_archive.MYD
3072 students_archive.MYI
3993 students_archive_384.sdi

===== 2) จำลองเหตุการณ์ไฟล์เสียหาย (เช่น ไฟดับขณะเขียน ดิสก์เสีย): เขียนข้อมูลขยะทับไฟล์ Index (.MYI) =====
$ dd if=/dev/urandom of=$(ls /var/lib/mysql/college/students_archive*.MYI) bs=1 seek=1024 count=1024 conv=notrunc status=none
mysql&gt; FLUSH TABLES students_archive

===== 3) ตรวจพบความเสียหาย =====
mysql&gt; SELECT student_id, first_name FROM students_archive WHERE gpa &gt; 3.5
+------------+--------------------+
| student_id | first_name         |
+------------+--------------------+
| 6708       | ดวงใจ              |
| 6702       | สมหญิง             |
+------------+--------------------+
mysql&gt; CHECK TABLE students_archive
+--------------------------+-------+----------+---------------------------------------------------------------------------------+
| Table                    | Op    | Msg_type | Msg_text                                                                        |
+--------------------------+-------+----------+---------------------------------------------------------------------------------+
| college.students_archive | check | error    | Can't read indexpage from filepos: 1024                                         |
| college.students_archive | check | Error    | Incorrect key file for table './college/students_archive.MYI'; try to repair it |
| college.students_archive | check | error    | Corrupt                                                                         |
+--------------------------+-------+----------+---------------------------------------------------------------------------------+

===== 4) ซ่อมแซม: REPAIR TABLE สร้าง Index ใหม่จากไฟล์ข้อมูล (.MYD) =====
mysql&gt; REPAIR TABLE students_archive
+--------------------------+--------+----------+----------+
| Table                    | Op     | Msg_type | Msg_text |
+--------------------------+--------+----------+----------+
| college.students_archive | repair | status   | OK       |
+--------------------------+--------+----------+----------+
mysql&gt; CHECK TABLE students_archive
+--------------------------+-------+----------+----------+
| Table                    | Op    | Msg_type | Msg_text |
+--------------------------+-------+----------+----------+
| college.students_archive | check | status   | OK       |
+--------------------------+-------+----------+----------+
mysql&gt; SELECT COUNT(*) AS rows_after_repair FROM students_archive
+-------------------+
| rows_after_repair |
+-------------------+
|                10 |
+-------------------+

===== 5) ตาราง InnoDB ใช้ REPAIR TABLE ไม่ได้ (ซ่อมตัวเองด้วย Redo Log ตอนเริ่มระบบ หรือกู้คืนจากไฟล์สำรอง) =====
mysql&gt; REPAIR TABLE students
+------------------+--------+----------+---------------------------------------------------------+
| Table            | Op     | Msg_type | Msg_text                                                |
+------------------+--------+----------+---------------------------------------------------------+
| college.students | repair | note     | The storage engine for the table doesn't support repair |
+------------------+--------+----------+---------------------------------------------------------+</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> คำสั่ง SELECT ยังได้ผลลัพธ์ (อ่านจากไฟล์ข้อมูล .MYD) ทำให้ไม่รู้ตัวว่าเสียหาย จนกว่าจะสั่ง CHECK TABLE ซึ่งพบว่า Index เสีย REPAIR TABLE สร้าง Index ใหม่จากไฟล์ข้อมูลได้ครบ 10 แถว ส่วนตาราง InnoDB ไม่รองรับ REPAIR TABLE เพราะซ่อมตัวเองด้วย Redo Log ทุกครั้งที่เริ่มระบบ ถ้าไฟล์ InnoDB เสียหายจริงต้องกู้คืนจากไฟล์สำรอง (<code class="inline-code">innodb_force_recovery</code> ใช้เพียงเพื่อดึงข้อมูลออกมาให้ได้มากที่สุดในกรณีฉุกเฉิน)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-pg">PostgreSQL</span> pg_dump แบบ Plain / Custom และกู้คืนเฉพาะตาราง</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/09-pg-backup.sh</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>#!/bin/bash
# สำรองข้อมูล PostgreSQL ด้วย pg_dump 2 รูปแบบ และกู้คืนเฉพาะตารางที่ต้องการด้วย pg_restore
source /labs/common.sh
export PGPASSWORD=lab1234 PGUSER=postgres PGHOST=localhost
H=localhost

step "1) สำรองแบบ Plain (ไฟล์ SQL) และแบบ Custom (-Fc: บีบอัด เลือกกู้คืนบางส่วนได้)"
show "pg_dump -d college -f /backups/college-pg.sql"
show "pg_dump -d college -Fc -f /backups/college.dump"
show "ls -lh /backups/college-pg.sql /backups/college.dump | awk '{print \$5, \$9}'"

step "2) ดูสารบัญของไฟล์ Custom: แต่ละรายการคือส่วนที่เลือกกู้คืนได้"
show "pg_restore --list /backups/college.dump | grep enrollments"

step "3) เกิดเหตุ: ลบตาราง enrollments ทิ้งทั้งตาราง"
pg $H "DROP TABLE enrollments"

step "4) กู้คืนเฉพาะตาราง enrollments พร้อม Constraint ทั้งหมดจากสารบัญ (ตารางอื่นไม่ถูกแตะต้อง)"
show "pg_restore --list /backups/college.dump | grep enrollments &gt; /tmp/enrollments.list"
show "pg_restore -L /tmp/enrollments.list -d college /backups/college.dump"
pg $H "SELECT COUNT(*) AS enrollments_restored FROM enrollments"
pg $H "SELECT conname, contype FROM pg_constraint WHERE conrelid = 'enrollments'::regclass ORDER BY conname"

step "5) กู้คืนทั้งฐานข้อมูลลงฐานข้อมูลใหม่ (-j 2 = ใช้ 2 งานพร้อมกัน) เพื่อทดสอบไฟล์สำรอง"
show "dropdb --if-exists college_test &amp;&amp; createdb college_test"
show "pg_restore -j 2 -d college_test /backups/college.dump"
show "psql -X -d college_test -c 'SELECT (SELECT COUNT(*) FROM students) AS students, (SELECT COUNT(*) FROM enrollments) AS enrollments'"

step "6) pg_dump สำรองทีละฐานข้อมูล ไม่รวมผู้ใช้ (Role): ต้องสำรองส่วนกลางแยกด้วย pg_dumpall --globals-only"
show "pg_dumpall --globals-only -f /backups/globals.sql &amp;&amp; grep '^CREATE ROLE' /backups/globals.sql"</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec -u postgres postgres-primary psql -q -d college -f /labs/08-pg-seed.sql
docker compose exec -u postgres postgres-primary bash /labs/09-pg-backup.sh</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>===== 1) สำรองแบบ Plain (ไฟล์ SQL) และแบบ Custom (-Fc: บีบอัด เลือกกู้คืนบางส่วนได้) =====
$ pg_dump -d college -f /backups/college-pg.sql
$ pg_dump -d college -Fc -f /backups/college.dump
$ ls -lh /backups/college-pg.sql /backups/college.dump | awk '{print $5, $9}'
8.0K /backups/college.dump
6.8K /backups/college-pg.sql

===== 2) ดูสารบัญของไฟล์ Custom: แต่ละรายการคือส่วนที่เลือกกู้คืนได้ =====
$ pg_restore --list /backups/college.dump | grep enrollments
222; 1259 16421 TABLE public enrollments postgres
3470; 0 16421 TABLE DATA public enrollments postgres
3313; 2606 16429 CONSTRAINT public enrollments enrollments_pkey postgres
3317; 2606 16430 FK CONSTRAINT public enrollments enrollments_student_id_fkey postgres
3318; 2606 16435 FK CONSTRAINT public enrollments enrollments_subject_id_fkey postgres

===== 3) เกิดเหตุ: ลบตาราง enrollments ทิ้งทั้งตาราง =====
college=# DROP TABLE enrollments
DROP TABLE

===== 4) กู้คืนเฉพาะตาราง enrollments พร้อม Constraint ทั้งหมดจากสารบัญ (ตารางอื่นไม่ถูกแตะต้อง) =====
$ pg_restore --list /backups/college.dump | grep enrollments &gt; /tmp/enrollments.list
$ pg_restore -L /tmp/enrollments.list -d college /backups/college.dump
college=# SELECT COUNT(*) AS enrollments_restored FROM enrollments
 enrollments_restored 
----------------------
                   12
college=# SELECT conname, contype FROM pg_constraint WHERE conrelid = 'enrollments'::regclass ORDER BY conname
             conname             | contype 
---------------------------------+---------
 enrollments_pkey                | p
 enrollments_score_check         | c
 enrollments_semester_not_null   | n
 enrollments_student_id_fkey     | f
 enrollments_student_id_not_null | n
 enrollments_subject_id_fkey     | f
 enrollments_subject_id_not_null | n

===== 5) กู้คืนทั้งฐานข้อมูลลงฐานข้อมูลใหม่ (-j 2 = ใช้ 2 งานพร้อมกัน) เพื่อทดสอบไฟล์สำรอง =====
$ dropdb --if-exists college_test &amp;&amp; createdb college_test
NOTICE:  database "college_test" does not exist, skipping
$ pg_restore -j 2 -d college_test /backups/college.dump
$ psql -X -d college_test -c 'SELECT (SELECT COUNT(*) FROM students) AS students, (SELECT COUNT(*) FROM enrollments) AS enrollments'
 students | enrollments 
----------+-------------
        8 |          12

===== 6) pg_dump สำรองทีละฐานข้อมูล ไม่รวมผู้ใช้ (Role): ต้องสำรองส่วนกลางแยกด้วย pg_dumpall --globals-only =====
$ pg_dumpall --globals-only -f /backups/globals.sql &amp;&amp; grep '^CREATE ROLE' /backups/globals.sql
CREATE ROLE postgres;
CREATE ROLE replicator;</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> ไฟล์แบบ Custom มีสารบัญ (TOC) ให้เลือกกู้คืนบางรายการ การกู้คืนตาราง enrollments จึงได้ทั้งโครงสร้าง ข้อมูล Primary Key และ Foreign Key ครบ โดยไม่แตะตารางอื่น และกู้คืนแบบหลายงานพร้อมกัน (<code class="inline-code">-j</code>) ได้ ส่วนผู้ใช้ (Role) ต้องสำรองแยกด้วย <code class="inline-code">pg_dumpall --globals-only</code></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-pg">PostgreSQL</span> Streaming Replication และ Failover</strong>
                        <p>เครื่อง postgres-replica ถูกสร้างด้วย <code class="inline-code">pg_basebackup -R</code> ตั้งแต่ขั้นตอนที่ 1 (ไฟล์ <code class="inline-code">labs/pg-replica-start.sh</code>) โดย Primary อนุญาตการเชื่อมต่อแบบ replication จากสคริปต์ <code class="inline-code">labs/pg-primary-init.sh</code> ขั้นตอนนี้ตรวจสถานะ ทดสอบ และทำ Failover:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/10-pg-replica-test.sh</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>#!/bin/bash
# Streaming Replication ของ PostgreSQL: ตรวจสถานะ, อ่านจาก Standby, ความล่าช้า และการ Failover (Promote)
source /labs/common.sh
P=postgres-primary; R=postgres-replica

step "1) ที่ Primary: Standby ที่เชื่อมต่ออยู่ และ Replication Slot"
pg $P "SELECT application_name, client_addr, state, sync_state, replay_lag FROM pg_stat_replication"
pg $P "SELECT slot_name, slot_type, active FROM pg_replication_slots"

step "2) เครื่องไหนเป็น Primary / Standby: pg_is_in_recovery()"
pg $P "SELECT inet_server_addr() AS ip, pg_is_in_recovery() AS is_standby"
pg $R "SELECT inet_server_addr() AS ip, pg_is_in_recovery() AS is_standby"

step "3) เขียนที่ Primary แล้วอ่านที่ Standby"
pg $P "INSERT INTO students VALUES ('6710','ภูมิ','ใฝ่ดี',1,2.90,'081-111-1120','1100100000020','กำลังศึกษา')"
sleep 1
pg $R "SELECT student_id, first_name FROM students WHERE student_id = '6710'"
pg $P "SELECT pg_current_wal_lsn() AS primary_lsn"
pg $R "SELECT pg_last_wal_receive_lsn() AS received_lsn, pg_last_wal_replay_lsn() AS replayed_lsn"

step "4) Standby อ่านได้อย่างเดียว"
pg $R "UPDATE students SET gpa = 4.00 WHERE student_id = '6710'"

step "5) Failover: Primary เสีย จึงเลื่อน Standby ขึ้นเป็น Primary ใหม่ (Promote)"
pg $R "SELECT pg_promote()"
pg $R "SELECT pg_is_in_recovery() AS is_standby"
pg $R "UPDATE students SET gpa = 3.15 WHERE student_id = '6710'"
pg $R "SELECT student_id, gpa FROM students WHERE student_id = '6710'"

step "6) หลัง Failover: เครื่องเดิมไม่ได้รับข้อมูลใหม่อีกแล้ว ต้องสร้างเป็น Standby ใหม่ (pg_rewind / pg_basebackup) และลบ Slot ที่ค้าง"
pg $P "SELECT student_id, gpa FROM students WHERE student_id = '6710'"
pg $P "SELECT pg_drop_replication_slot('replica1')"</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec -u postgres postgres-primary bash /labs/10-pg-replica-test.sh</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>===== 1) ที่ Primary: Standby ที่เชื่อมต่ออยู่ และ Replication Slot =====
[postgres-primary] college=# SELECT application_name, client_addr, state, sync_state, replay_lag FROM pg_stat_replication
 application_name |  client_addr  |   state   | sync_state |   replay_lag    
------------------+---------------+-----------+------------+-----------------
 walreceiver      | 192.168.144.4 | streaming | async      | 00:00:00.610455
[postgres-primary] college=# SELECT slot_name, slot_type, active FROM pg_replication_slots
 slot_name | slot_type | active 
-----------+-----------+--------
 replica1  | physical  | t

===== 2) เครื่องไหนเป็น Primary / Standby: pg_is_in_recovery() =====
[postgres-primary] college=# SELECT inet_server_addr() AS ip, pg_is_in_recovery() AS is_standby
      ip       | is_standby 
---------------+------------
 192.168.144.2 | f
[postgres-replica] college=# SELECT inet_server_addr() AS ip, pg_is_in_recovery() AS is_standby
      ip       | is_standby 
---------------+------------
 192.168.144.4 | t

===== 3) เขียนที่ Primary แล้วอ่านที่ Standby =====
[postgres-primary] college=# INSERT INTO students VALUES ('6710','ภูมิ','ใฝ่ดี',1,2.90,'081-111-1120','1100100000020','กำลังศึกษา')
INSERT 0 1
[postgres-replica] college=# SELECT student_id, first_name FROM students WHERE student_id = '6710'
 student_id | first_name 
------------+------------
 6710       | ภูมิ
[postgres-primary] college=# SELECT pg_current_wal_lsn() AS primary_lsn
 primary_lsn 
-------------
 0/3527490
[postgres-replica] college=# SELECT pg_last_wal_receive_lsn() AS received_lsn, pg_last_wal_replay_lsn() AS replayed_lsn
 received_lsn | replayed_lsn 
--------------+--------------
 0/3527490    | 0/3527490

===== 4) Standby อ่านได้อย่างเดียว =====
[postgres-replica] college=# UPDATE students SET gpa = 4.00 WHERE student_id = '6710'
ERROR:  cannot execute UPDATE in a read-only transaction

===== 5) Failover: Primary เสีย จึงเลื่อน Standby ขึ้นเป็น Primary ใหม่ (Promote) =====
[postgres-replica] college=# SELECT pg_promote()
 pg_promote 
------------
 t
[postgres-replica] college=# SELECT pg_is_in_recovery() AS is_standby
 is_standby 
------------
 f
[postgres-replica] college=# UPDATE students SET gpa = 3.15 WHERE student_id = '6710'
UPDATE 1
[postgres-replica] college=# SELECT student_id, gpa FROM students WHERE student_id = '6710'
 student_id | gpa  
------------+------
 6710       | 3.15

===== 6) หลัง Failover: เครื่องเดิมไม่ได้รับข้อมูลใหม่อีกแล้ว ต้องสร้างเป็น Standby ใหม่ (pg_rewind / pg_basebackup) และลบ Slot ที่ค้าง =====
[postgres-primary] college=# SELECT student_id, gpa FROM students WHERE student_id = '6710'
 student_id | gpa  
------------+------
 6710       | 2.90
[postgres-primary] college=# SELECT pg_drop_replication_slot('replica1')
 pg_drop_replication_slot 
--------------------------</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> (1) ตำแหน่ง WAL ที่ Primary เขียน (<code class="inline-code">pg_current_wal_lsn</code>) เท่ากับที่ Replica รับและเล่นแล้ว แปลว่าตามทัน (2) Standby ปฏิเสธการเขียนเสมอ (3) หลัง <code class="inline-code">pg_promote()</code> เครื่องเดิมที่เป็น Replica กลายเป็น Primary ที่เขียนได้ ขณะที่เครื่องเดิมยังเห็นค่า 2.90 <strong>ถ้าทั้งสองเครื่องรับการเขียนพร้อมกัน ข้อมูลจะแยกเป็นสองชุด (Split-brain)</strong> ระบบจริงจึงต้องหยุดเครื่องเดิมก่อนเสมอ และ Replication Slot ที่ไม่มีผู้ใช้ต้องลบ ไม่เช่นนั้น Primary จะเก็บ WAL ไว้ไม่สิ้นสุดจนดิสก์เต็ม (ถ้าต้องการทำขั้นตอนนี้ซ้ำ ให้สร้าง Replica ใหม่ด้วยคำสั่งด้านล่าง)</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell (สร้าง PostgreSQL Replica ใหม่)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose rm -sf postgres-replica
docker volume rm backup-lab_postgres-replica-data
docker compose up -d postgres-replica</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-pg">PostgreSQL</span> VACUUM / ANALYZE / REINDEX และซ่อมไฟล์ข้อมูลที่เสียหาย</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/11-pg-maintenance.sh</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>#!/bin/bash
# บำรุงรักษา PostgreSQL: Dead Tuple, VACUUM, VACUUM FULL, ANALYZE, REINDEX และตรวจ Index ด้วย amcheck
source /labs/common.sh
H=postgres-primary
STAT="SELECT n_live_tup, n_dead_tup, pg_size_pretty(pg_table_size('access_log')) AS table_size, last_vacuum, last_autovacuum FROM pg_stat_user_tables WHERE relname = 'access_log'"

step "1) สร้างตารางประวัติการเข้าใช้ระบบ 200,000 แถว (ปิด autovacuum ของตารางนี้ชั่วคราวเพื่อให้เห็นผลชัด)"
pg $H "DROP TABLE IF EXISTS access_log"
pg $H "CREATE TABLE access_log (id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY, student_id VARCHAR(10), page VARCHAR(100), visited_at TIMESTAMP) WITH (autovacuum_enabled = off)"
pg $H "INSERT INTO access_log (student_id, page, visited_at) SELECT '67' || LPAD((i % 10 + 1)::text, 2, '0'), '/course/page-' || i % 500, now() - (i * 7919 % 200000) * INTERVAL '1 minute' FROM generate_series(1, 200000) AS i"
pg $H "CREATE INDEX ON access_log (student_id)"

step "2) ลบข้อมูลเก่ากว่า 30 วัน: แถวที่ลบกลายเป็น Dead Tuple (MVCC) และยังใช้พื้นที่อยู่"
pg $H "DELETE FROM access_log WHERE visited_at &lt; now() - INTERVAL '30 days'"
sleep 1
pg $H "$STAT"

step "3) ANALYZE: ปรับสถิติของข้อมูล (จำนวนแถว การกระจายของค่า) ที่ตัววางแผนคำสั่งใช้เลือกวิธีค้นหา"
A="SELECT n_mod_since_analyze, last_analyze FROM pg_stat_user_tables WHERE relname = 'access_log'"
pg $H "$A"
pg $H "ANALYZE access_log"
sleep 1
pg $H "$A"

step "4) VACUUM: เก็บกวาด Dead Tuple ให้พื้นที่นำกลับมาใช้ใหม่ได้ (ไม่ล็อกตาราง แต่ไฟล์ไม่เล็กลง)"
pg $H "VACUUM (VERBOSE) access_log" | grep -e 'INFO:  vacuuming' -e 'tuples:' -e 'pages:'
sleep 1
pg $H "$STAT"

step "5) VACUUM FULL: เขียนตารางใหม่ทั้งหมด คืนพื้นที่ให้ระบบ (ล็อกตารางระหว่างทำ ห้ามทำในเวลาทำงาน)"
pg $H "VACUUM FULL access_log"
pg $H "SELECT pg_size_pretty(pg_table_size('access_log')) AS table_size, pg_size_pretty(pg_indexes_size('access_log')) AS index_size"

step "6) REINDEX CONCURRENTLY: สร้าง Index ใหม่โดยไม่ล็อกการเขียน และตรวจโครงสร้าง Index ด้วย amcheck"
pg $H "REINDEX TABLE CONCURRENTLY access_log"
pg $H "CREATE EXTENSION IF NOT EXISTS amcheck"
pg $H "SELECT c.relname AS index_name, 'ผ่าน' AS amcheck FROM pg_index i JOIN pg_class c ON c.oid = i.indexrelid, LATERAL bt_index_check(c.oid, true) WHERE i.indrelid IN ('students'::regclass, 'enrollments'::regclass, 'access_log'::regclass)"

step "7) autovacuum ทำ VACUUM / ANALYZE ให้อัตโนมัติเมื่อแถวเปลี่ยนเกินเกณฑ์ (ค่าเริ่มต้น 20% + 50 แถว)"
pg $H "ALTER TABLE access_log RESET (autovacuum_enabled)"
pg $H "SELECT name, setting FROM pg_settings WHERE name IN ('autovacuum', 'autovacuum_vacuum_scale_factor', 'autovacuum_vacuum_threshold', 'autovacuum_naptime')"</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec -u postgres postgres-primary bash /labs/11-pg-maintenance.sh</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>===== 1) สร้างตารางประวัติการเข้าใช้ระบบ 200,000 แถว (ปิด autovacuum ของตารางนี้ชั่วคราวเพื่อให้เห็นผลชัด) =====
[postgres-primary] college=# DROP TABLE IF EXISTS access_log
NOTICE:  table "access_log" does not exist, skipping
DROP TABLE
[postgres-primary] college=# CREATE TABLE access_log (id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY, student_id VARCHAR(10), page VARCHAR(100), visited_at TIMESTAMP) WITH (autovacuum_enabled = off)
CREATE TABLE
[postgres-primary] college=# INSERT INTO access_log (student_id, page, visited_at) SELECT '67' || LPAD((i % 10 + 1)::text, 2, '0'), '/course/page-' || i % 500, now() - (i * 7919 % 200000) * INTERVAL '1 minute' FROM generate_series(1, 200000) AS i
INSERT 0 200000
[postgres-primary] college=# CREATE INDEX ON access_log (student_id)
CREATE INDEX

===== 2) ลบข้อมูลเก่ากว่า 30 วัน: แถวที่ลบกลายเป็น Dead Tuple (MVCC) และยังใช้พื้นที่อยู่ =====
[postgres-primary] college=# DELETE FROM access_log WHERE visited_at &lt; now() - INTERVAL '30 days'
DELETE 156800
[postgres-primary] college=# SELECT n_live_tup, n_dead_tup, pg_size_pretty(pg_table_size('access_log')) AS table_size, last_vacuum, last_autovacuum FROM pg_stat_user_tables WHERE relname = 'access_log'
 n_live_tup | n_dead_tup | table_size | last_vacuum | last_autovacuum 
------------+------------+------------+-------------+-----------------
      43200 |     156800 | 13 MB      |             | 

===== 3) ANALYZE: ปรับสถิติของข้อมูล (จำนวนแถว การกระจายของค่า) ที่ตัววางแผนคำสั่งใช้เลือกวิธีค้นหา =====
[postgres-primary] college=# SELECT n_mod_since_analyze, last_analyze FROM pg_stat_user_tables WHERE relname = 'access_log'
 n_mod_since_analyze | last_analyze 
---------------------+--------------
              356800 | 
[postgres-primary] college=# ANALYZE access_log
ANALYZE
[postgres-primary] college=# SELECT n_mod_since_analyze, last_analyze FROM pg_stat_user_tables WHERE relname = 'access_log'
 n_mod_since_analyze |         last_analyze          
---------------------+-------------------------------
                   0 | 2026-12-09 16:48:09.885658+07

===== 4) VACUUM: เก็บกวาด Dead Tuple ให้พื้นที่นำกลับมาใช้ใหม่ได้ (ไม่ล็อกตาราง แต่ไฟล์ไม่เล็กลง) =====
INFO:  vacuuming "college.public.access_log"
pages: 0 removed, 1664 remain, 1664 scanned (100.00% of total), 0 eagerly scanned
tuples: 156800 removed, 43200 remain, 0 are dead but not yet removable
index "access_log_pkey": pages: 551 in total, 0 newly deleted, 0 currently deleted, 0 reusable
index "access_log_student_id_idx": pages: 171 in total, 0 newly deleted, 0 currently deleted, 0 reusable
[postgres-primary] college=# SELECT n_live_tup, n_dead_tup, pg_size_pretty(pg_table_size('access_log')) AS table_size, last_vacuum, last_autovacuum FROM pg_stat_user_tables WHERE relname = 'access_log'
 n_live_tup | n_dead_tup | table_size |          last_vacuum          | last_autovacuum 
------------+------------+------------+-------------------------------+-----------------
      43200 |          0 | 13 MB      | 2026-12-09 16:48:11.025884+07 | 

===== 5) VACUUM FULL: เขียนตารางใหม่ทั้งหมด คืนพื้นที่ให้ระบบ (ล็อกตารางระหว่างทำ ห้ามทำในเวลาทำงาน) =====
[postgres-primary] college=# VACUUM FULL access_log
VACUUM
[postgres-primary] college=# SELECT pg_size_pretty(pg_table_size('access_log')) AS table_size, pg_size_pretty(pg_indexes_size('access_log')) AS index_size
 table_size | index_size 
------------+------------
 2880 kB    | 1280 kB

===== 6) REINDEX CONCURRENTLY: สร้าง Index ใหม่โดยไม่ล็อกการเขียน และตรวจโครงสร้าง Index ด้วย amcheck =====
[postgres-primary] college=# REINDEX TABLE CONCURRENTLY access_log
REINDEX
[postgres-primary] college=# CREATE EXTENSION IF NOT EXISTS amcheck
CREATE EXTENSION
[postgres-primary] college=# SELECT c.relname AS index_name, 'ผ่าน' AS amcheck FROM pg_index i JOIN pg_class c ON c.oid = i.indexrelid, LATERAL bt_index_check(c.oid, true) WHERE i.indrelid IN ('students'::regclass, 'enrollments'::regclass, 'access_log'::regclass)
        index_name         | amcheck 
---------------------------+---------
 students_pkey             | ผ่าน
 enrollments_pkey          | ผ่าน
 access_log_pkey           | ผ่าน
 access_log_student_id_idx | ผ่าน

===== 7) autovacuum ทำ VACUUM / ANALYZE ให้อัตโนมัติเมื่อแถวเปลี่ยนเกินเกณฑ์ (ค่าเริ่มต้น 20% + 50 แถว) =====
[postgres-primary] college=# ALTER TABLE access_log RESET (autovacuum_enabled)
ALTER TABLE
[postgres-primary] college=# SELECT name, setting FROM pg_settings WHERE name IN ('autovacuum', 'autovacuum_vacuum_scale_factor', 'autovacuum_vacuum_threshold', 'autovacuum_naptime')
              name              | setting 
--------------------------------+---------
 autovacuum                     | on
 autovacuum_naptime             | 60
 autovacuum_vacuum_scale_factor | 0.2
 autovacuum_vacuum_threshold    | 50</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> หลัง DELETE ตารางยังเป็น 13 MB และมี Dead Tuple 156,800 แถว VACUUM เก็บกวาด Dead Tuple หมดแต่ไฟล์ยัง 13 MB (หน้าข้อมูลไม่ถูกลบเพราะแถวที่เหลือกระจายอยู่ทุกหน้า) VACUUM FULL เขียนตารางใหม่เหลือ 2.8 MB ส่วน amcheck ยืนยันว่าโครงสร้าง Index ถูกต้องทุกตัว</p>
                        <p>ต่อไปจำลอง <strong>ไฟล์ข้อมูลเสียหาย</strong>: หยุดฐานข้อมูล เขียนข้อมูลสุ่ม 64 ไบต์ทับไฟล์ของตาราง subjects แล้วเปิดใหม่ (PostgreSQL 18 เปิด data checksums เป็นค่าเริ่มต้น จึงตรวจพบได้):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/13-pg-repair.sh</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>#!/bin/bash
# ตรวจพบไฟล์ข้อมูลเสียหายด้วย Checksum แล้วซ่อมโดยล้างหน้าที่เสียและนำข้อมูลกลับจากไฟล์สำรอง
source /labs/common.sh
export PGPASSWORD=lab1234 PGUSER=postgres PGHOST=localhost
H=localhost

step "1) อ่านตารางที่ไฟล์เสียหาย: Checksum ไม่ตรง ฐานข้อมูลจึงไม่ยอมใช้ข้อมูลหน้านั้น"
pg $H "SELECT * FROM subjects"

step "2) ตรวจทั้งฐานข้อมูลด้วย pg_amcheck (ใช้ตรวจเป็นประจำเพื่อพบความเสียหายก่อนผู้ใช้พบ)"
show "pg_amcheck -d college --heapallindexed"

step "3) ซ่อม: ล้างหน้าที่เสียทิ้ง (ข้อมูลในหน้านั้นหายไป) เพื่อให้ตารางกลับมาใช้งานได้"
echo "college=# SET zero_damaged_pages = on; VACUUM FULL subjects;"
psql -X -d college -c "SET zero_damaged_pages = on" -c "VACUUM FULL subjects" 2&gt;&amp;1
pg $H "SELECT COUNT(*) AS rows_left FROM subjects"

step "4) นำข้อมูลของตาราง subjects กลับจากไฟล์สำรอง (ขั้นตอนที่ 6) เฉพาะส่วนข้อมูล"
show "pg_restore --data-only -t subjects -d college /backups/college.dump"
pg $H "SELECT * FROM subjects"

step "5) ตรวจซ้ำ: ไม่มีความเสียหาย และไม่มีการลงทะเบียนที่อ้างถึงรายวิชาที่ไม่มีอยู่"
show "pg_amcheck -d college --heapallindexed &amp;&amp; echo 'pg_amcheck: ไม่พบความเสียหาย'"
pg $H "SELECT COUNT(*) AS orphan_enrollments FROM enrollments e WHERE NOT EXISTS (SELECT 1 FROM subjects s WHERE s.subject_id = e.subject_id)"</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec -u postgres postgres-primary bash /labs/12-pg-damage-prepare.sh
docker compose stop postgres-primary
docker compose run --rm --no-deps --entrypoint bash postgres-primary /labs/12-pg-damage-file.sh
docker compose start postgres-primary
docker compose exec -u postgres postgres-primary bash /labs/13-pg-repair.sh</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output ของ 12 (เตรียมและทำให้ไฟล์เสียหาย)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>college=# SHOW data_checksums
 data_checksums 
----------------
 on
college=# SELECT * FROM subjects
 subject_id |      subject_name       | credit 
------------+-------------------------+--------
 DB301      | เทคโนโลยีการจัดการฐานข้อมูล |      3
 WEB302     | การพัฒนาเว็บ Front-End    |      3
 ACC201     | การบัญชีเบื้องต้น            |      2
 ELE210     | วงจรไฟฟ้า                |      3
college=# CHECKPOINT
CHECKPOINT
college=# SELECT pg_relation_filepath('subjects')
 pg_relation_filepath 
----------------------
 base/16384/16413
→ บันทึกตำแหน่งไฟล์ไว้ที่ /backups/damage-target.txt: /var/lib/postgresql/18/docker/base/16384/16413
$ dd if=/dev/urandom of=/var/lib/postgresql/18/docker/base/16384/16413 bs=1 seek=4000 count=64 conv=notrunc
เขียนทับเรียบร้อย</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output ของ 13 (ตรวจพบและซ่อม)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>===== 1) อ่านตารางที่ไฟล์เสียหาย: Checksum ไม่ตรง ฐานข้อมูลจึงไม่ยอมใช้ข้อมูลหน้านั้น =====
college=# SELECT * FROM subjects
ERROR:  invalid page in block 0 of relation "base/16384/16413"

===== 2) ตรวจทั้งฐานข้อมูลด้วย pg_amcheck (ใช้ตรวจเป็นประจำเพื่อพบความเสียหายก่อนผู้ใช้พบ) =====
$ pg_amcheck -d college --heapallindexed
btree index "college.public.subjects_pkey":
    ERROR:  invalid page in block 0 of relation "base/16384/16413"
heap table "college.public.subjects":
    ERROR:  invalid page in block 0 of relation "base/16384/16413"

===== 3) ซ่อม: ล้างหน้าที่เสียทิ้ง (ข้อมูลในหน้านั้นหายไป) เพื่อให้ตารางกลับมาใช้งานได้ =====
college=# SET zero_damaged_pages = on; VACUUM FULL subjects;
SET
WARNING:  invalid page in block 0 of relation "base/16384/16413"; zeroing out page
VACUUM
college=# SELECT COUNT(*) AS rows_left FROM subjects
 rows_left 
-----------
         0

===== 4) นำข้อมูลของตาราง subjects กลับจากไฟล์สำรอง (ขั้นตอนที่ 6) เฉพาะส่วนข้อมูล =====
$ pg_restore --data-only -t subjects -d college /backups/college.dump
college=# SELECT * FROM subjects
 subject_id |      subject_name       | credit 
------------+-------------------------+--------
 DB301      | เทคโนโลยีการจัดการฐานข้อมูล |      3
 WEB302     | การพัฒนาเว็บ Front-End    |      3
 ACC201     | การบัญชีเบื้องต้น            |      2
 ELE210     | วงจรไฟฟ้า                |      3

===== 5) ตรวจซ้ำ: ไม่มีความเสียหาย และไม่มีการลงทะเบียนที่อ้างถึงรายวิชาที่ไม่มีอยู่ =====
$ pg_amcheck -d college --heapallindexed &amp;&amp; echo 'pg_amcheck: ไม่พบความเสียหาย'
pg_amcheck: ไม่พบความเสียหาย
college=# SELECT COUNT(*) AS orphan_enrollments FROM enrollments e WHERE NOT EXISTS (SELECT 1 FROM subjects s WHERE s.subject_id = e.subject_id)
 orphan_enrollments 
--------------------
                  0</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> ฐานข้อมูลไม่ยอมส่งข้อมูลจากหน้าที่ Checksum ไม่ตรง (ดีกว่าส่งข้อมูลผิดให้ผู้ใช้โดยไม่รู้ตัว) และ pg_amcheck พบความเสียหายทั้งตารางและ Index การซ่อมคือ <strong>ล้างหน้าที่เสีย</strong> (ข้อมูลในหน้านั้นหายจริง ตาราง subjects เหลือ 0 แถว) แล้ว <strong>นำข้อมูลกลับจากไฟล์สำรอง</strong> ของขั้นตอนที่ 6 จึงเห็นได้ว่า "การซ่อม" ที่แท้จริงของฐานข้อมูลสมัยใหม่คือการกู้คืนจากไฟล์สำรอง ในงานจริงต้องตรวจและเปลี่ยนดิสก์ที่เป็นต้นเหตุด้วย</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 9</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-pg">PostgreSQL</span> สคริปต์สำรองข้อมูลอัตโนมัติ (สำรอง → ทดสอบกู้คืน → ลบไฟล์เก่า), สรุปผล และปิดห้องปฏิบัติการ</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/14-pg-backup-rotate.sh</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>#!/bin/bash
# สคริปต์สำรองข้อมูลประจำวัน: สำรอง → ตรวจว่ากู้คืนได้จริง → ลบไฟล์ที่เก่ากว่า 7 วัน
# ตั้งให้ทำงานทุกวันเวลา 02:00 น. ด้วย cron ของเครื่องที่รัน Docker:
#   0 2 * * * cd /path/to/backup-lab &amp;&amp; docker compose exec -T -u postgres postgres-primary bash /labs/14-pg-backup-rotate.sh &gt;&gt; backups/backup.log 2&gt;&amp;1
set -euo pipefail
export PGPASSWORD=lab1234 PGUSER=postgres PGHOST=localhost
DIR=/backups/daily; KEEP_DAYS=7
mkdir -p "$DIR"
FILE="$DIR/college-$(date +%Y%m%d-%H%M).dump"

echo "[$(date '+%F %T')] 1) สำรองข้อมูล → $FILE"
pg_dump -d college -Fc -f "$FILE"

echo "[$(date '+%F %T')] 2) ทดสอบกู้คืนลงฐานข้อมูลชั่วคราว college_verify แล้วเทียบจำนวนแถว"
dropdb --if-exists college_verify 2&gt;/dev/null; createdb college_verify
pg_restore -d college_verify "$FILE"
SRC=$(psql -X -At -d college -c "SELECT (SELECT COUNT(*) FROM students) || '/' || (SELECT COUNT(*) FROM enrollments)")
DST=$(psql -X -At -d college_verify -c "SELECT (SELECT COUNT(*) FROM students) || '/' || (SELECT COUNT(*) FROM enrollments)")
dropdb college_verify
if [ "$SRC" != "$DST" ]; then echo "✖ ไฟล์สำรองไม่ถูกต้อง (ต้นฉบับ $SRC, กู้คืน $DST)"; exit 1; fi
echo "    ✔ กู้คืนได้ถูกต้อง (students/enrollments = $DST) ขนาดไฟล์ $(du -h "$FILE" | cut -f1)"

echo "[$(date '+%F %T')] 3) ลบไฟล์สำรองที่เก่ากว่า $KEEP_DAYS วัน"
find "$DIR" -name 'college-*.dump' -mtime +$KEEP_DAYS -print -delete | sed 's/^/    ลบ /'
echo "[$(date '+%F %T')] เสร็จ ไฟล์สำรองที่เก็บไว้:"
ls -1 "$DIR" | sed 's/^/    /'</pre>
</div>
                        <p>สร้างไฟล์สำรองปลอมที่เก่า 9, 8 และ 3 วัน เพื่อทดสอบการลบไฟล์เก่า แล้วรันสคริปต์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec -u postgres postgres-primary bash -c 'mkdir -p /backups/daily; for d in 9 8 3; do touch -d "$d days ago" /backups/daily/college-$(date -d "$d days ago" +%Y%m%d)-0200.dump; done'
docker compose exec -u postgres postgres-primary bash /labs/14-pg-backup-rotate.sh</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>[2026-12-09 16:48:22] 1) สำรองข้อมูล → /backups/daily/college-20261209-1648.dump
[2026-12-09 16:48:22] 2) ทดสอบกู้คืนลงฐานข้อมูลชั่วคราว college_verify แล้วเทียบจำนวนแถว
    ✔ กู้คืนได้ถูกต้อง (students/enrollments = 9/12) ขนาดไฟล์ 328K
[2026-12-09 16:48:22] 3) ลบไฟล์สำรองที่เก่ากว่า 7 วัน
    ลบ /backups/daily/college-20261130-0200.dump
    ลบ /backups/daily/college-20261201-0200.dump
[2026-12-09 16:48:23] เสร็จ ไฟล์สำรองที่เก็บไว้:
    college-20261206-0200.dump
    college-20261209-1648.dump</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> สคริปต์ <strong>ทดสอบกู้คืนทุกครั้ง</strong> และหยุดทำงานพร้อมแจ้งข้อผิดพลาดถ้าจำนวนแถวไม่ตรง (<code class="inline-code">set -euo pipefail</code> ทำให้หยุดทันทีเมื่อคำสั่งใดล้มเหลว) ไฟล์ที่เก่ากว่า 7 วันถูกลบ ส่วนไฟล์ 3 วันยังอยู่ บน Windows ใช้ Task Scheduler แทน cron ได้ ส่วน MySQL ใช้หลักการเดียวกันด้วย mysqldump</p>
                        <div class="table-scroll">
                        <table class="grading-table wide" style="margin: 15px 0;">
                            <tr><th width="28%">ผลการทดลอง</th><th>MySQL 8.4</th><th>PostgreSQL 18</th></tr>
                            <tr><td>Logical Backup / กู้คืน</td><td>mysqldump → mysql (ไฟล์ SQL 7.4 KB)</td><td>pg_dump -Fc → pg_restore (เลือกกู้คืนบางตาราง, -j หลายงาน)</td></tr>
                            <tr><td>ตรวจไฟล์สำรอง</td><td>CHECKSUM TABLE ตรงกัน</td><td>กู้คืนลงฐานข้อมูลชั่วคราวแล้วเทียบจำนวนแถว</td></tr>
                            <tr><td>Point-in-Time Recovery</td><td>Binary Log + mysqlbinlog ข้ามเฉพาะ GTID ที่ผิด ได้ข้อมูลครบ 13 แถว</td><td>WAL Archive (ใช้หลักการเดียวกัน)</td></tr>
                            <tr><td>สร้าง Replica</td><td>mysqldump (GTID_PURGED) → CHANGE REPLICATION SOURCE TO</td><td>pg_basebackup -R (คำสั่งเดียว)</td></tr>
                            <tr><td>เขียนที่ Replica</td><td>ERROR 1290 (เมื่อตั้ง super_read_only)</td><td>ERROR: cannot execute UPDATE in a read-only transaction</td></tr>
                            <tr><td>DELETE ผิดพลาดที่ Primary</td><td colspan="2">ถูกคัดลอกไปยัง Replica ทันที: Replication ไม่ใช่การสำรองข้อมูล</td></tr>
                            <tr><td>Failover</td><td>STOP REPLICA + RESET REPLICA ALL (ตามเอกสาร)</td><td>pg_promote() แล้วเขียนได้ทันที</td></tr>
                            <tr><td>คืนพื้นที่หลังลบ 78%</td><td>OPTIMIZE TABLE: 23 MB → 11 MB</td><td>VACUUM FULL: 13 MB → 2.8 MB (VACUUM อย่างเดียวไม่ลด)</td></tr>
                            <tr><td>ตรวจความเสียหาย</td><td>CHECK TABLE: Corrupt</td><td>Checksum: invalid page, pg_amcheck</td></tr>
                            <tr><td>ซ่อมไฟล์ที่เสียหาย</td><td>REPAIR TABLE (MyISAM เท่านั้น)</td><td>zero_damaged_pages + กู้ข้อมูลจากไฟล์สำรอง</td></tr>
                        </table>
                        </div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose down        # หยุดและลบ Container (ข้อมูลใน Volume และโฟลเดอร์ backups ยังอยู่)
docker compose down -v     # ลบข้อมูลทั้งหมด เพื่อเริ่มใหม่ตั้งแต่ขั้นตอนที่ 1</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ข้อผิดพลาดที่พบบ่อยในหน่วยนี้และวิธีแก้</span>
                            <ul style="margin: 10px 0 0 20px; overflow-wrap: anywhere;">
                                <li><strong><code>mysqldump: Error: 'Access denied; you need (at least one of) the PROCESS privilege(s)'</code></strong> — ผู้ใช้ที่สำรองข้อมูลไม่มีสิทธิ์ PROCESS ให้เพิ่มตัวเลือก <code>--no-tablespaces</code> หรือให้สิทธิ์ PROCESS</li>
                                <li><strong><code>ERROR 1049 (42000): Unknown database</code> ตอนกู้คืน</strong> — ไฟล์ที่สำรองโดยไม่ใช้ <code>--databases</code> ไม่มีคำสั่ง CREATE DATABASE ต้องสร้างฐานข้อมูลก่อน</li>
                                <li><strong><code>ERROR 3546 (HY000): @@GLOBAL.GTID_PURGED cannot be changed</code></strong> — โหลดไฟล์ที่มี GTID ลงเครื่องที่มีประวัติ GTID อยู่แล้ว ให้สั่ง <code>RESET BINARY LOGS AND GTIDS</code> ที่เครื่องปลายทาง (เฉพาะเครื่อง Replica ใหม่) หรือสำรองด้วย <code>--set-gtid-purged=OFF</code></li>
                                <li><strong><code>mysqlbinlog: [ERROR] unknown variable 'default-character-set=utf8mb4'</code></strong> — ค่าตั้งนี้อยู่ในกลุ่ม <code>[client]</code> ซึ่ง mysqlbinlog อ่านด้วย ให้ย้ายไปไว้ในกลุ่ม <code>[mysql]</code></li>
                                <li><strong>เล่น Binary Log แล้วข้อมูลไม่เปลี่ยน และไม่มี Error</strong> — (1) เล่น Log ลงเครื่องเดิมที่ GTID เหล่านั้นทำไปแล้ว ต้องใช้ <code>--skip-gtids</code> (2) เล่นคำสั่งของการกู้คืนซ้ำ ต้องหยุดด้วย <code>--stop-position</code> และกู้คืนด้วย <code>sql_log_bin=0</code></li>
                                <li><strong><code>Replica_IO_Running: Connecting</code> / Error 2061 <code>caching_sha2_password requires secure connection</code></strong> — เพิ่ม <code>GET_SOURCE_PUBLIC_KEY=1</code> ใน CHANGE REPLICATION SOURCE TO หรือใช้ SSL ตรวจชื่อเครื่อง รหัสผ่าน และสิทธิ์ REPLICATION SLAVE</li>
                                <li><strong><code>Replica_SQL_Running: No</code> พร้อม <code>Last_SQL_Error</code> เรื่อง Duplicate entry (1062)</strong> — มีผู้เขียนข้อมูลตรงที่ Replica ข้อมูลจึงไม่ตรงกัน ให้สร้าง Replica ใหม่จากไฟล์สำรอง และตั้ง <code>super_read_only = ON</code></li>
                                <li><strong><code>no pg_hba.conf entry for replication connection</code></strong> — Primary ไม่อนุญาตการเชื่อมต่อแบบ replication ให้เพิ่มบรรทัด <code>host replication ผู้ใช้ เครือข่าย scram-sha-256</code> แล้ว reload</li>
                                <li><strong>ดิสก์ของ PostgreSQL Primary เต็มเพราะโฟลเดอร์ pg_wal</strong> — มี Replication Slot ที่ไม่มีผู้ใช้ค้างอยู่ ตรวจด้วย <code>SELECT * FROM pg_replication_slots WHERE NOT active</code> แล้วลบด้วย <code>pg_drop_replication_slot()</code></li>
                                <li><strong><code>pg_restore: error: input file appears to be a text format dump. Please use psql.</code></strong> — ไฟล์แบบ Plain ต้องกู้คืนด้วย <code>psql -f</code> ส่วน pg_restore ใช้กับไฟล์ <code>-Fc</code> / <code>-Fd</code> / <code>-Ft</code></li>
                                <li><strong><code>pg_dump: error: aborting because of server version mismatch</code></strong> — pg_dump ต้องเป็นรุ่นเดียวกับหรือใหม่กว่าเซิร์ฟเวอร์ ให้ใช้ pg_dump ในเครื่องฐานข้อมูลหรือ Container รุ่นเดียวกัน</li>
                                <li><strong><code>ERROR: invalid page in block N of relation</code> / <code>Incorrect key file for table ... try to repair it</code></strong> — ไฟล์ข้อมูลเสียหาย หยุดเขียนข้อมูล ตรวจดิสก์ แล้วกู้คืนจากไฟล์สำรอง (MyISAM ใช้ REPAIR TABLE)</li>
                                <li><strong>ระบบช้าหรือค้างระหว่าง VACUUM FULL / OPTIMIZE TABLE</strong> — คำสั่งล็อกตารางตลอดเวลาที่ทำ ให้ทำนอกเวลาใช้งาน หรือใช้ VACUUM ธรรมดา / pg_repack แทน</li>
                                <li><strong><code>could not translate host name "postgres-primary"</code> / สคริปต์ไม่พบไฟล์</strong> — ยังไม่ได้ <code>docker compose up -d</code> ทั้ง 4 เครื่อง หรือรันคำสั่งนอกโฟลเดอร์ backup-lab</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล (Assignment)</h3>
                <p><strong>ใบงานที่ 7: แผนสำรองข้อมูล Replication และการบำรุงรักษาฐานข้อมูลของวิทยาลัย</strong></p>
                <br>
                <p><strong>สถานการณ์:</strong> ระบบทะเบียนของวิทยาลัยกำหนด RPO ไม่เกิน 5 นาที และ RTO ไม่เกิน 1 ชั่วโมง ผู้บริหารต้องการหลักฐานว่าระบบกู้คืนได้จริง และต้องการลดปัญหาฐานข้อมูลช้าลงทุกปลายภาคเรียน</p>
                <p><strong>คำสั่ง:</strong> ใช้ Backup Lab ทำงานต่อไปนี้ บันทึกคำสั่งในไฟล์ <code class="inline-code">assignment7.sh</code> / <code class="inline-code">assignment7.sql</code> พร้อมภาพหน้าจอผลลัพธ์</p>
                <ul style="margin-left: 20px;">
                    <li><strong>แผนสำรองข้อมูล:</strong> ออกแบบตารางงานสำรองข้อมูลและบำรุงรักษา (รายวัน รายสัปดาห์ รายเดือน) ที่ทำได้ตาม RPO / RTO ที่กำหนด ระบุรูปแบบการสำรอง ระยะเวลาเก็บ และที่เก็บตามหลัก 3-2-1 พร้อมเหตุผล</li>
                    <li><strong>สำรองและกู้คืน:</strong> สำรองฐานข้อมูล college ของทั้ง MySQL และ PostgreSQL กู้คืนลงฐานข้อมูลใหม่ และแสดงหลักฐานว่าข้อมูลตรงกันทุกตาราง</li>
                    <li><strong>Point-in-Time Recovery:</strong> สร้างเหตุการณ์ของตนเองอย่างน้อย 5 รายการ (มีคำสั่งที่ผิดพลาด 1 รายการที่ไม่ใช่ DELETE เช่น UPDATE เงินเดือนผิด) แล้วกู้คืนให้ได้ข้อมูลที่ถูกต้องทั้งก่อนและหลังเหตุ อธิบายวิธีหา GTID หรือตำแหน่งที่ใช้</li>
                    <li><strong>Replication:</strong> แสดงสถานะ Replication ที่ทำงานปกติของทั้งสองระบบ ทดลองหยุดและเริ่ม Replica แล้ววัดว่าตามทันภายในกี่วินาที และทำ Failover ของ PostgreSQL พร้อมอธิบายว่าต้องทำอะไรต่อกับเครื่องเดิม</li>
                    <li><strong>บำรุงรักษาและซ่อมแซม:</strong> สร้างตารางที่มีข้อมูลอย่างน้อย 100,000 แถว ลบข้อมูลบางส่วนแล้วแสดงผลก่อนและหลัง VACUUM / VACUUM FULL / OPTIMIZE TABLE และซ่อมข้อมูลที่ผิดกฎใน score_import ด้วย SQL พร้อมเพิ่ม Constraint ป้องกัน</li>
                    <li><strong>สคริปต์อัตโนมัติ:</strong> ดัดแปลงสคริปต์ขั้นตอนที่ 9 ให้สำรอง MySQL ด้วย mysqldump พร้อมทดสอบกู้คืนและลบไฟล์เก่า</li>
                    <li>ตอบคำถามท้ายใบงาน: (1) เหตุใด Replication จึงไม่ใช่การสำรองข้อมูล (2) Incremental กับ Differential ต่างกันอย่างไร เมื่อใดควรใช้แบบใด (3) VACUUM กับ VACUUM FULL ต่างกันอย่างไร และเหตุใดไม่ควรรัน VACUUM FULL ทุกวัน (4) ถ้าพบว่าไฟล์สำรองของสัปดาห์ที่แล้วทั้งหมดกู้คืนไม่ได้ จะปรับปรุงกระบวนการอย่างไร</li>
                </ul>
                <p>ส่งไฟล์สคริปต์ เอกสารแผนสำรองข้อมูล ภาพหน้าจอผลลัพธ์ทุกข้อ และคำตอบเป็นไฟล์ PDF</p>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• แผนสำรองข้อมูลสอดคล้องกับ RPO / RTO และหลัก 3-2-1 พร้อมเหตุผล (1 คะแนน)</li>
                    <li>• สำรอง กู้คืน และ Point-in-Time Recovery ได้ถูกต้องพร้อมหลักฐาน (1.5 คะแนน)</li>
                    <li>• ตั้งค่า ตรวจสถานะ และทำ Failover ของ Replication ได้ (1 คะแนน)</li>
                    <li>• บำรุงรักษา ซ่อมข้อมูล และสคริปต์อัตโนมัติทำงานถูกต้อง (1 คะแนน)</li>
                    <li>• ตอบคำถามท้ายใบงาน ความเป็นระเบียบของไฟล์ และความตรงต่อเวลา (0.5 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script type="text/plain" id="sql-seed">
-- ฐานข้อมูลตัวอย่าง: วิทยาลัยเทคโนโลยีฐานข้อมูลพรชัยอุปถัมภ์ (ใช้ทั้งหน่วยที่ 7)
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
    

-- คะแนนที่ครูนำเข้าจากไฟล์ Excel ลงตารางพักข้อมูล (ไม่มี Constraint จึงมีข้อมูลผิดปนมา)
CREATE TABLE score_import (
  row_no     INT,
  student_id VARCHAR(10),
  subject_id VARCHAR(10),
  semester   VARCHAR(6),
  score      INT
);
INSERT INTO score_import VALUES
  (1, '6701', 'ACC201', '1/2569', 71),
  (2, '6702', 'ACC201', '1/2569', 88),
  (3, '6703', 'ACC201', '1/2569', 105),
  (4, '6799', 'ACC201', '1/2569', 64),
  (5, '6704', 'WEB302', '1/2569', 59),
  (6, '6704', 'WEB302', '1/2569', 59),
  (7, '6706', 'DB999',  '1/2569', 73),
  (8, '6707', 'DB301',  '1/2569', -5);
    </script>
    <script>
    // ตัวจำลองแผนการสำรองข้อมูล (เรื่องที่ 7.2)
    (function () {
      const sim = document.getElementById("bk-sim");
      if (!sim) return;
      const q = (s) => sim.querySelector('[data-bk="' + s + '"]');
      const DAYS = ["อา.", "จ.", "อ.", "พ.", "พฤ.", "ศ.", "ส."];
      const PLAN = {
        full: { sizes: [10, 10, 10, 10, 10, 10, 10], kind: (i) => "Full", need: (d) => [d] },
        incr: { sizes: [10, 1, 1, 1, 1, 1, 1], kind: (i) => (i ? "Incremental" : "Full"), need: (d) => Array.from({ length: d + 1 }, (_, i) => i) },
        diff: { sizes: [10, 1, 2, 3, 4, 5, 6], kind: (i) => (i ? "Differential" : "Full"), need: (d) => (d ? [0, d] : [0]) },
      };
      let plan = "full", day = 4, log = false;
      const dayBox = q("days");
      DAYS.forEach((d, i) => {
        const b = document.createElement("button");
        b.type = "button"; b.className = "pick"; b.dataset.day = i; b.textContent = d;
        b.addEventListener("click", () => { day = i; render(); });
        dayBox.appendChild(b);
      });
      function render() {
        const P = PLAN[plan], need = P.need(day);
        sim.querySelectorAll("[data-plan]").forEach((b) => b.classList.toggle("on", b.dataset.plan === plan));
        sim.querySelectorAll("[data-day]").forEach((b) => b.classList.toggle("on", +b.dataset.day === day));
        q("log").classList.toggle("on", log);
        q("log").textContent = "เก็บ Binary Log / WAL ต่อเนื่อง: " + (log ? "เปิด" : "ปิด");
        const week = q("week");
        week.textContent = "";
        P.sizes.forEach((sz, i) => {
          const col = document.createElement("div");
          col.className = "bk-day" + (i === day ? " fail" : "");
          const bar = document.createElement("div");
          bar.className = "bk-bar" + (need.includes(i) ? " need" : "");
          bar.style.height = sz * 9 + 14 + "px";
          bar.textContent = sz + " GB";
          col.append(bar, document.createTextNode(DAYS[i] + (i === day ? " ⚡14:35" : "")));
          week.appendChild(col);
        });
        const space = P.sizes.reduce((a, b) => a + b, 0);
        q("space").textContent = space + " GB" + (log ? " + Log ประมาณ 7 GB" : "");
        q("loss").textContent = log ? "แทบไม่หาย (เล่น Log ถึง 14:34)" : "12 ชม. 35 นาที (02:00-14:35)";
        q("loss").style.color = log ? "#15803d" : "#b91c1c";
        const gb = need.reduce((a, i) => a + P.sizes[i], 0);
        const minutes = gb * 3 + need.length * 5 + (log ? 15 : 0);
        q("time").textContent = "ประมาณ " + minutes + " นาที (" + need.length + " ไฟล์ รวม " + gb + " GB)";
        const steps = q("steps");
        steps.textContent = "";
        need.forEach((i) => {
          const li = document.createElement("li");
          li.textContent = "กู้คืนไฟล์ " + P.kind(i) + " ของวัน" + DAYS[i] + " 02:00 (" + P.sizes[i] + " GB)";
          steps.appendChild(li);
        });
        const last = document.createElement("li");
        last.textContent = log ? "เล่น Binary Log / WAL ตั้งแต่ 02:00 ถึง 14:34 ของวัน" + DAYS[day] + " (ข้ามคำสั่งที่ผิดพลาด)" : "ข้อมูลที่บันทึกหลัง 02:00 ของวัน" + DAYS[day] + " หายทั้งหมด ต้องให้ผู้ใช้กรอกใหม่";
        last.style.color = log ? "#15803d" : "#b91c1c";
        steps.appendChild(last);
      }
      sim.querySelectorAll("[data-plan]").forEach((b) => b.addEventListener("click", () => { plan = b.dataset.plan; render(); }));
      q("log").addEventListener("click", () => { log = !log; render(); });
      render();
    })();

    // ตัวจำลอง Replication แบบ Asynchronous (เรื่องที่ 7.5)
    (function () {
      const sim = document.getElementById("rep-sim");
      if (!sim) return;
      const q = (s) => sim.querySelector('[data-rp="' + s + '"]');
      let P, R, queue, net, failed, n, timer;
      function msg(text, color) { q("msg").textContent = text; q("msg").style.color = color || "#0f172a"; }
      function chips(el, rows) {
        el.textContent = "";
        if (!rows.length) { const e = document.createElement("span"); e.className = "sim-note"; e.textContent = "(ไม่มีข้อมูล)"; el.appendChild(e); }
        rows.forEach((r) => { const c = document.createElement("span"); c.className = "rp-row"; c.textContent = r; el.appendChild(c); });
      }
      function render() {
        chips(q("prows"), P); chips(q("rrows"), R);
        q("queue").textContent = queue.length;
        q("lag").textContent = failed ? "ไม่มีการส่งแล้ว" : !net ? "เครือข่ายขาด: Log ค้างที่ Primary" : queue.length ? "กำลังส่ง ..." : "Replica ตามทัน";
        q("link").classList.toggle("cut", !net || failed);
        q("net").textContent = net ? "🔌 ตัดเครือข่าย" : "🔌 ต่อเครือข่าย";
        q("pnode").classList.toggle("down", failed);
        q("ptitle").textContent = failed ? "💥 Primary เดิม (เสีย)" : "🖥 Primary (อ่าน/เขียน)";
        q("rtitle").textContent = failed ? "🖥 Primary ใหม่ (Promote แล้ว)" : "🖥 Replica (อ่านอย่างเดียว)";
        q("fail").disabled = failed; q("net").disabled = failed;
      }
      function apply(ev) {
        if (ev.op === "insert") R.push(ev.row);
        else { R = []; msg("✖ Replica ลบข้อมูลตามไปด้วย: Replication คัดลอกทุกคำสั่ง รวมทั้งคำสั่งที่ผิดพลาด จึงไม่ใช่การสำรองข้อมูล", "#b91c1c"); }
      }
      function tick() {
        if (net && !failed && queue.length) { apply(queue.shift()); render(); }
      }
      function reset() {
        P = ["6701-DB301", "6702-DB301", "6703-WEB302"]; R = P.slice(); queue = []; net = true; failed = false; n = 4;
        msg("กด \"ลงทะเบียนใหม่\" เพื่อเริ่ม"); render();
      }
      q("write").addEventListener("click", () => {
        const row = "67" + String(n).padStart(2, "0") + "-ACC201"; n++;
        if (failed) { R.push(row); msg("✔ เขียนที่ Primary ใหม่ได้ทันที ระบบให้บริการต่อได้ (RTO สั้นมาก)", "#15803d"); }
        else {
          P.push(row); queue.push({ op: "insert", row });
          msg(net ? "Primary ตอบผู้ใช้ว่าสำเร็จทันที แล้วจึงส่ง Log ไปยัง Replica (Asynchronous)" : "Primary ยังทำงานได้ แต่ Log ค้างรอส่ง Replica จึงเห็นข้อมูลเก่า (Replication Lag)", net ? "#0f172a" : "#b45309");
        }
        render();
      });
      q("delete").addEventListener("click", () => {
        if (failed) { R = []; msg("✖ ลบที่ Primary ใหม่ ไม่มีสำเนาเหลือ ต้องกู้จากไฟล์สำรอง", "#b91c1c"); render(); return; }
        P = []; queue.push({ op: "delete" });
        msg("Primary ลบข้อมูลทั้งหมด ... ดูว่า Replica จะเป็นอย่างไร", "#b91c1c"); render();
      });
      q("net").addEventListener("click", () => {
        net = !net;
        msg(net ? "เครือข่ายกลับมา: Replica รับ Log ที่ค้างจนตามทันเอง" : "เครือข่ายขาด: ลองเขียนข้อมูลเพิ่มที่ Primary", net ? "#15803d" : "#b45309");
        render();
      });
      q("fail").addEventListener("click", () => {
        failed = true;
        const lost = queue.filter((e) => e.op === "insert").map((e) => e.row);
        queue = [];
        msg(lost.length ? "⚠ Failover สำเร็จ แต่ข้อมูล " + lost.length + " รายการ (" + lost.join(", ") + ") ที่ยังไม่ถึง Replica หายไป: นี่คือความเสี่ยงของ Asynchronous ที่แก้ได้ด้วย Synchronous Replication" : "✔ Failover สำเร็จ Replica ตามทันแล้วจึงไม่มีข้อมูลหาย Replica ถูกเลื่อนเป็น Primary ใหม่ที่เขียนได้", lost.length ? "#b45309" : "#15803d");
        render();
      });
      q("reset").addEventListener("click", reset);
      reset();
      timer = setInterval(tick, 900);
    })();
    </script>
    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/sql-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/sql-runner.js"); ?>"></script>
</body>

</html>
