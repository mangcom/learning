<?php
$base_dir = "../"; // ถอยกลับ 1 ชั้นเพื่อไปหาโฟลเดอร์หลัก
$active_nav = "database"; // เปิดสถานะเมนูที่วิชา เทคโนโลยีการจัดการฐานข้อมูล
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 8: เทคโนโลยีฐานข้อมูลสมัยใหม่และการจัดเก็บข้อมูลแบบผสมผสาน</title>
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
        /* ตัวจำลองของหน่วยที่ 8: Cache (8.2), Kafka (8.6) และเกณฑ์การเลือก (8.9) */
        .sim-box { border: 2px solid #0f172a; border-radius: 10px; padding: 14px 18px; background: #f8fafc; margin: 15px 0; }
        .sim-note { font-size: 0.88rem; color: #475569; }
        .sim-controls { display: flex; flex-wrap: wrap; gap: 8px; margin: 10px 0; align-items: center; }
        .sim-controls > span { font-size: 0.86rem; font-weight: 700; color: #334155; margin-right: 2px; min-width: 92px; }
        .sim-controls button { border: 0; border-radius: 6px; padding: 7px 12px; font-family: inherit; font-size: 0.86rem; font-weight: 700; color: #fff; background: #0f172a; cursor: pointer; }
        .sim-controls button.ok { background: #16a34a; } .sim-controls button.bad { background: #dc2626; } .sim-controls button.warn { background: #d97706; }
        .sim-controls button.pick { background: #fff; color: #0f172a; border: 2px solid #94a3b8; padding: 5px 10px; }
        .sim-controls button.pick.on { background: #0f172a; color: #fff; border-color: #0f172a; }
        .sim-controls button:disabled { opacity: 0.5; cursor: not-allowed; }
        .sim-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; font-size: 0.86rem; margin-top: 10px; }
        .sim-stats div { background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 8px 12px; }
        .sim-stats strong { display: block; font-size: 1.05rem; }
        .ca-strip { display: flex; gap: 1px; height: 22px; margin-top: 10px; border-radius: 4px; overflow: hidden; }
        .ca-strip span { flex: 1; } .ca-strip .h { background: #16a34a; } .ca-strip .m { background: #2563eb; } .ca-strip .s { background: #dc2626; }
        .kf-grid { display: grid; grid-template-columns: 1fr 230px; gap: 12px; margin-top: 10px; }
        .kf-part { display: flex; align-items: center; gap: 4px; margin-bottom: 6px; flex-wrap: wrap; }
        .kf-part b { width: 30px; font-family: Consolas, monospace; }
        .kf-msg { background: #dbeafe; border: 1px solid #93c5fd; border-radius: 4px; padding: 2px 6px; font-size: 0.75rem; font-family: Consolas, monospace; position: relative; }
        .kf-msg.readA { background: #dcfce7; border-color: #86efac; }
        .kf-msg small { display: block; font-size: 0.65rem; color: #64748b; }
        .kf-group { background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 8px 10px; font-size: 0.84rem; margin-bottom: 8px; }
        .kf-log { font-size: 0.85rem; font-weight: 700; min-height: 1.4em; margin-top: 8px; }
        .dc-checks { display: grid; grid-template-columns: 1fr 1fr; gap: 6px 16px; font-size: 0.9rem; margin: 10px 0; }
        .dc-checks label { cursor: pointer; }
        .dc-out { width: 100%; border-collapse: collapse; font-size: 0.86rem; margin-top: 10px; background: #fff; }
        .dc-out th, .dc-out td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        .dc-out th { background: #e2e8f0; }
        .dc-meter { height: 14px; background: #e2e8f0; border-radius: 7px; overflow: hidden; margin: 6px 0; }
        .dc-meter span { display: block; height: 100%; }
        .dc-warn { font-size: 0.86rem; color: #92400e; margin: 6px 0 0 18px; }
        @media (max-width: 640px) { .sim-stats, .dc-checks { grid-template-columns: 1fr 1fr; } .kf-grid { grid-template-columns: 1fr; } }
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
            <h2>หน่วยที่ 8: เทคโนโลยีฐานข้อมูลสมัยใหม่และการจัดเก็บข้อมูลแบบผสมผสาน</h2>
            <p>สัปดาห์ที่ 13-15 | เวลาเรียน 15 ชั่วโมง (ทฤษฎี 3 ชม. ปฏิบัติ 12 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p>
                        ระบบสารสนเทศสมัยใหม่ไม่ได้ใช้ฐานข้อมูลเพียงตัวเดียว แต่ใช้ <strong>ฐานข้อมูลหลายประเภทร่วมกัน (Polyglot Persistence)</strong> โดยมีฐานข้อมูลเชิงสัมพันธ์หรือ NewSQL เป็น <strong>แหล่งข้อมูลจริง (Source of Truth)</strong> แล้วเสริมด้วย <strong>In-memory Cache</strong> (Redis) เพื่อความเร็ว <strong>Document Database</strong> สำหรับข้อมูลโครงสร้างยืดหยุ่น <strong>Vector Database</strong> สำหรับงาน AI และการค้นหาตามความหมาย และ <strong>Object Storage / Lakehouse</strong> สำหรับเก็บและวิเคราะห์ข้อมูลจำนวนมาก ส่วนที่เชื่อมทุกระบบเข้าด้วยกันคือ <strong>Event Streaming (Kafka) และ Change Data Capture (CDC)</strong> ที่ส่งการเปลี่ยนแปลงต่อไปแบบเรียลไทม์โดยไม่ต้องให้โปรแกรมเขียนหลายที่เอง
                    </p>
                    <p>
                        ทุกเทคโนโลยีที่เพิ่มเข้ามามี <strong>ต้นทุน</strong> ทั้ง RAM, Storage, Compute, Network และเวลาของคนดูแล ผู้ออกแบบจึงต้อง <strong>เลือกจากลักษณะงาน (Workload) ความหน่วง (Latency) และขนาดข้อมูล</strong> ไม่ใช่เลือกจากความนิยมของเครื่องมือ หน่วยนี้ทดลองได้ทันทีในหน้าเว็บด้วย <strong>PostgreSQL + pgvector ตัวจริงในเบราว์เซอร์</strong> พร้อม Embedding จากโมเดล AI จริง และทดลองระบบจริงด้วย Docker 7 เครื่อง ได้แก่ PostgreSQL, Redis, MongoDB, Kafka, Debezium, Object Storage แบบ S3 และ DuckDB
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
                        <td>1. อธิบายประเภทของฐานข้อมูลสมัยใหม่ ลักษณะงาน (OLTP / OLAP / Real-time / AI) และหลักการ Polyglot Persistence ได้<br>2. อธิบายหลักการของ In-memory Cache, Document Database, Vector Database, Hybrid Search และ RAG ได้<br>3. อธิบายความแตกต่างและจุดเชื่อมของ OLTP, OLAP, Data Warehouse, Data Lake, Lakehouse และ HTAP รวมถึง Event Streaming และ CDC ได้</td>
                    </tr>
                    <tr>
                        <td><strong>ด้านทักษะ (Practice - P)</strong></td>
                        <td>1. ใช้ Redis เป็น Cache แบบ Cache-Aside และจัดการข้อมูลเก่า (Invalidation) ได้<br>2. จัดเก็บและค้นหาข้อมูลแบบเอกสารด้วย MongoDB และ JSONB ได้<br>3. ค้นหาแบบ Vector, Keyword และ Hybrid ด้วย pgvector ได้<br>4. ซิงก์ข้อมูลข้ามระบบด้วย Kafka และ CDC (Debezium) และวิเคราะห์ข้อมูลบน Object Storage ด้วย Parquet / DuckLake ได้</td>
                    </tr>
                    <tr>
                        <td><strong>ด้านเจตคติ (Attitude - A)</strong></td>
                        <td>1. เลือกเทคโนโลยีอย่างมีเหตุผลจากความต้องการจริง โดยคำนึงถึงต้นทุนและความซับซ้อนในการดูแลระบบ<br>2. ติดตามและประเมินเทคโนโลยีใหม่อย่างมีวิจารณญาณ ไม่ยึดติดกับกระแสหรือเครื่องมือใดเครื่องมือหนึ่ง</td>
                    </tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 8</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#sample-db">ฐานข้อมูลตัวอย่างและวิธีใช้ Run SQL</a></li>
                    <li><a href="#topic-8-1">เรื่องที่ 8.1: ภูมิทัศน์ฐานข้อมูลสมัยใหม่และลักษณะงาน (Workload)</a></li>
                    <li><a href="#topic-8-2">เรื่องที่ 8.2: In-memory Database และ Cache (Redis)</a></li>
                    <li><a href="#topic-8-3">เรื่องที่ 8.3: Document Database (MongoDB) และ JSONB</a></li>
                    <li><a href="#topic-8-4">เรื่องที่ 8.4: Vector Database, Hybrid Search และ RAG สำหรับงาน AI</a></li>
                    <li><a href="#topic-8-5">เรื่องที่ 8.5: Polyglot Persistence และสถาปัตยกรรมแบบผสมผสาน</a></li>
                    <li><a href="#topic-8-6">เรื่องที่ 8.6: Event Streaming (Kafka) และ Change Data Capture</a></li>
                    <li><a href="#topic-8-7">เรื่องที่ 8.7: OLTP, OLAP, Data Warehouse, Data Lake, Lakehouse และ HTAP</a></li>
                    <li><a href="#topic-8-8">เรื่องที่ 8.8: NewSQL, Distributed SQL และฐานข้อมูลบนคลาวด์</a></li>
                    <li><a href="#topic-8-9">เรื่องที่ 8.9: เกณฑ์การตัดสินใจ ต้นทุน และข้อควรระวัง (Trade-offs)</a></li>
                    <li><a href="#playground">SQL Playground: ทดลองเขียนเอง</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: Modern Database Lab — Redis, MongoDB, pgvector, Kafka, CDC และ Lakehouse ด้วย Docker (9 ขั้นตอน)</a></li>
                </ul>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="sample-db">
                <h3>🧪 ฐานข้อมูลตัวอย่างและวิธีใช้ Run SQL</h3>
                <p>หน่วยนี้ใช้ฐานข้อมูล <strong>"วิทยาลัยเทคโนโลยีฐานข้อมูลพรชัยอุปถัมภ์"</strong> ชุดเดียวกับหน่วยที่ 3-7 (5 ตาราง) และเพิ่ม 3 ตาราง ได้แก่ <code class="inline-code">course_docs</code> แคตตาล็อกรายวิชาแบบเอกสาร JSONB, <code class="inline-code">kb_chunks</code> คลังความรู้ของวิทยาลัย 16 รายการพร้อม <strong>Embedding 384 มิติที่สร้างจากโมเดล AI จริง</strong> และ <code class="inline-code">questions</code> คำถามตัวอย่าง 8 ข้อที่แปลงเป็น Embedding ไว้แล้ว (เบราว์เซอร์ไม่มีโมเดล AI จึงเตรียมไว้ล่วงหน้าจากปฏิบัติการขั้นตอนที่ 5) คลิกชื่อตารางเพื่อดูข้อมูล:</p>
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
                    <summary><strong>▦ course_docs</strong> — แคตตาล็อกรายวิชา (คอลัมน์ doc เป็น JSONB แต่ละวิชามีฟิลด์ไม่เหมือนกัน)</summary>
                    <div class="table-scroll"><table class="grading-table">
                        <tr><th>course_id</th><th>ฟิลด์ใน doc</th><th>ฟิลด์เฉพาะของวิชา</th></tr>
                        <tr><td>DB301</td><td>name, credit, dept, teachers, tags, sections</td><td>software</td></tr>
                        <tr><td>WEB302</td><td>name, credit, dept, teachers, tags, sections</td><td>prerequisite</td></tr>
                        <tr><td>ACC201</td><td>name, credit, dept, teachers, tags, sections</td><td>textbook</td></tr>
                        <tr><td>ELE210</td><td>name, credit, dept, teachers, tags, sections</td><td>safety</td></tr>
                    </table></div>
                </details>
                <details class="sample-table">
                    <summary><strong>▦ kb_chunks</strong> — คลังความรู้ของวิทยาลัย 16 รายการ (chunk_id, title, body, tokens, embedding)</summary>
                    <div class="table-scroll"><table class="grading-table">
                        <tr><th>chunk_id</th><th>title</th><th>chunk_id</th><th>title</th></tr>
                        <tr><td>1</td><td>การลงทะเบียนเรียน</td><td>9</td><td>เครือข่ายไร้สาย Wi-Fi</td></tr>
                        <tr><td>2</td><td>การเพิ่มและถอนรายวิชา</td><td>10</td><td>ห้องสมุดและการยืมหนังสือ</td></tr>
                        <tr><td>3</td><td>ค่าธรรมเนียมการศึกษา</td><td>11</td><td>การแต่งกาย</td></tr>
                        <tr><td>4</td><td>ทุนการศึกษา</td><td>12</td><td>การเทียบโอนผลการเรียน</td></tr>
                        <tr><td>5</td><td>การสอบและการขาดสอบ</td><td>13</td><td>รายวิชา DB301</td></tr>
                        <tr><td>6</td><td>เกณฑ์การสำเร็จการศึกษา</td><td>14</td><td>การรักษาความปลอดภัยของบัญชีผู้ใช้</td></tr>
                        <tr><td>7</td><td>การฝึกงานในสถานประกอบการ</td><td>15</td><td>การพักการเรียน</td></tr>
                        <tr><td>8</td><td>การลาป่วยและลากิจ</td><td>16</td><td>ประกันอุบัติเหตุ</td></tr>
                    </table></div>
                </details>
                <details class="sample-table">
                    <summary><strong>▦ questions</strong> — คำถามตัวอย่าง 8 ข้อ (q_id, question, tokens, embedding)</summary>
                    <div class="table-scroll"><table class="grading-table">
                        <tr><th>q_id</th><th>question</th><th>tokens (คำที่ตัดแล้ว)</th></tr>
                        <tr><td>1</td><td>ถ้าจ่ายค่าเทอมไม่ทัน แบ่งจ่ายได้ไหม</td><td>จ่าย ค่า เทอม แบ่ง ไหม</td></tr>
                        <tr><td>2</td><td>ไม่สบายในวันสอบต้องทำอย่างไร</td><td>สอบ ทำ</td></tr>
                        <tr><td>3</td><td>DB301</td><td>db 301</td></tr>
                        <tr><td>4</td><td>ลืมรหัสผ่านเข้าระบบ</td><td>ลืม รหัสผ่าน ระบบ</td></tr>
                        <tr><td>5</td><td>อยากได้ทุนเรียน เกรดต้องเท่าไร</td><td>อยากได้ ทุน เรียน เกรด</td></tr>
                        <tr><td>6</td><td>ยืมหนังสือได้กี่เล่ม</td><td>ยืม หนังสือ กี่ เล่ม</td></tr>
                        <tr><td>7</td><td>ป่วยวันสอบปลายภาค ต้องส่งเอกสารอะไร ภายในกี่วัน</td><td>ป่วย สอบ ปลาย เอกสาร กี่</td></tr>
                        <tr><td>8</td><td>ต้องฝึกงานกี่ชั่วโมง</td><td>ฝึกงาน กี่ ชั่วโมง</td></tr>
                    </table></div>
                </details>
                <div id="sql-db-panel">
                    <strong>▶ วิธีใช้: กด Run SQL ได้ทันทีในหน้าเว็บ (เหมือน W3Schools "Try it Yourself")</strong>
                    <ul style="margin: 8px 0 8px 20px; line-height: 1.8;">
                        <li>กล่องโค้ดที่มีปุ่ม <strong style="color:#16a34a;">▶ Run SQL</strong> รันด้วย <strong>PostgreSQL 18 ตัวจริง + pgvector</strong> ที่ทำงานในเบราว์เซอร์ (PGlite) ไม่ต้องติดตั้งอะไร การกดครั้งแรกจะดาวน์โหลดประมาณ 6 MB</li>
                        <li><strong>คลิกแก้ไขโค้ดในกล่องได้</strong> รันหลายคำสั่งได้โดยคั่นด้วย <code class="inline-code">;</code> ถ้าคำสั่งใดผิดจะหยุดที่คำสั่งนั้นและแจ้ง Error พร้อมรหัส SQLSTATE</li>
                        <li>ทุกกล่องใช้ฐานข้อมูลเดียวกัน จึงควรรันตามลำดับ ถ้าฐานข้อมูลยุ่งเหยิงให้กด "↺ คืนค่าฐานข้อมูลตัวอย่าง"</li>
                        <li>Redis, MongoDB และ Kafka ทำงานในเบราว์เซอร์ไม่ได้ ส่วนนั้นจำลองหลักการด้วย PostgreSQL และตัวจำลอง แล้วทดลองของจริงใน Docker ท้ายหน่วย</li>
                    </ul>
                    <button type="button" data-sql-open>เปิดฐานข้อมูล</button>
                    <button type="button" data-sql-reset>↺ คืนค่าฐานข้อมูลตัวอย่าง</button>
                    <span class="sql-db-status" style="font-size:0.9rem;"></span>
                    <div style="font-size:0.85rem; margin-top:8px;"><strong>ฐานข้อมูลของคุณ:</strong> ▦ = ตาราง, <span style="color:#15803d;">👁 = View</span>, <span style="color:#6d28d9;">📦 = Materialized View</span>, <span style="color:#1d4ed8;">ƒ = Function</span>, <span style="color:#c2410c;">⚙ = Procedure</span>, <span style="color:#be123c;">⚡ = Trigger</span></div>
                    <div class="sql-db-list"></div>
                </div>
                <p>ทดลองกด Run เพื่อดูว่าฐานข้อมูลในเบราว์เซอร์มี Extension <code class="inline-code">vector</code> (pgvector) และข้อมูลแต่ละตารางกี่แถว:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT extname, extversion FROM pg_extension ORDER BY extname;

SELECT 'students' AS table_name, COUNT(*) AS row_count FROM students
UNION ALL SELECT 'course_docs', COUNT(*) FROM course_docs
UNION ALL SELECT 'kb_chunks', COUNT(*) FROM kb_chunks
UNION ALL SELECT 'questions', COUNT(*) FROM questions;</pre>
</div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <!-- ===================== 8.1 ===================== -->
                <h4 class="topic-title" id="topic-8-1">เรื่องที่ 8.1: ภูมิทัศน์ฐานข้อมูลสมัยใหม่และลักษณะงาน (Workload)</h4>
                <p>
                    ในหน่วยที่ 1 เราแบ่งฐานข้อมูลเป็น SQL และ NoSQL แต่ในงานจริงปัจจุบันมีฐานข้อมูลเฉพาะทางมากกว่า 10 ประเภท แต่ละประเภทออกแบบมาเพื่อ <strong>รูปแบบข้อมูล</strong> และ <strong>ลักษณะงาน</strong> ที่ต่างกัน ดังรูปที่ 8.1 คำถามที่ถูกต้องจึงไม่ใช่ "ฐานข้อมูลใดดีที่สุด" แต่คือ "ข้อมูลส่วนนี้ถูกใช้งานอย่างไร"
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit8-landscape.svg" alt="แผนภาพฐานข้อมูลสมัยใหม่ 10 ประเภท ได้แก่ Relational/NewSQL, Key-Value/In-memory, Document, Wide-column, Graph, Time-series, Search Engine, Vector, Event Streaming และ Object Storage พร้อมรูปแบบข้อมูลและผลิตภัณฑ์ตัวอย่าง และตารางลักษณะงาน OLTP, OLAP, Real-time, AI/Search" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 8.1:</strong> ภูมิทัศน์ฐานข้อมูลสมัยใหม่ แบ่งตามรูปแบบข้อมูลและลักษณะงาน
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p>แนวโน้มสำคัญคือฐานข้อมูลเชิงสัมพันธ์ขยายความสามารถจนครอบคลุมงานหลายแบบ เช่น PostgreSQL มี JSONB (Document), Full-Text Search, pgvector (Vector), TimescaleDB (Time-series) และ PostGIS (ภูมิศาสตร์) จึงควร <strong>เริ่มจากฐานข้อมูลหลักที่มีอยู่ก่อน</strong> แล้วแยกเทคโนโลยีเฉพาะทางออกไปเมื่อขนาดข้อมูลหรือภาระงานเกินกว่าที่ฐานข้อมูลหลักรับได้จริง (เรื่องที่ 8.9)</p>

                <!-- ===================== 8.2 ===================== -->
                <h4 class="topic-title" id="topic-8-2">เรื่องที่ 8.2: In-memory Database และ Cache (Redis)</h4>
                <p>
                    การอ่าน RAM เร็วกว่าการอ่านดิสก์หลายพันเท่า <strong>In-memory Database</strong> เช่น Redis และ Valkey เก็บข้อมูลทั้งหมดใน RAM จึงตอบได้ในระดับไมโครวินาที แต่ RAM มีราคาแพงและหายเมื่อปิดเครื่อง จึงนิยมใช้เป็น <strong>Cache</strong> ที่วางหน้าฐานข้อมูลหลัก รูปแบบที่ใช้มากที่สุดคือ <strong>Cache-Aside</strong> ดังรูปที่ 8.2 (ในปฏิบัติการขั้นตอนที่ 3 รายงานที่ใช้เวลา 30 ms จากฐานข้อมูล ตอบจาก Redis ได้ใน 0.3 ms)
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit8-cache.svg" alt="แผนภาพ Cache-Aside โปรแกรมอ่าน Redis ก่อน ถ้า HIT ส่งกลับทันที ถ้า MISS อ่าน PostgreSQL แล้ว SET ลง Redis พร้อม TTL ขั้นตอนเมื่อแก้ข้อมูล และแผนภูมิเวลาตอบสนองของ RAM, SSD, Redis, PostgreSQL, HDD และเครือข่ายต่างภูมิภาค" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 8.2:</strong> รูปแบบ Cache-Aside และเวลาตอบสนองของสื่อเก็บข้อมูลแต่ละแบบ
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้ (เวลาของ Redis และรายงานวัดจากปฏิบัติการ)</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="22%">โครงสร้างข้อมูลของ Redis</th><th width="40%">คำสั่งตัวอย่าง</th><th>ใช้ทำอะไร</th></tr>
                    <tr><td>String + TTL</td><td><code class="inline-code">SET session:a81f '...' EX 1800</code></td><td>Session, Cache, OTP ที่หมดอายุเอง</td></tr>
                    <tr><td>Counter</td><td><code class="inline-code">INCR views:/grades</code></td><td>นับยอดเข้าชม จำกัดจำนวนครั้ง (Rate Limit)</td></tr>
                    <tr><td>Hash</td><td><code class="inline-code">HSET student:6701 gpa 3.45</code></td><td>เก็บออบเจกต์หลายฟิลด์</td></tr>
                    <tr><td>List</td><td><code class="inline-code">LPUSH recent:6701 'login'</code></td><td>กิจกรรมล่าสุด คิวงาน</td></tr>
                    <tr><td>Set</td><td><code class="inline-code">SINTER course:DB301 course:WEB302</code></td><td>สมาชิกไม่ซ้ำ หาส่วนร่วม</td></tr>
                    <tr><td>Sorted Set</td><td><code class="inline-code">ZREVRANGE rank:DB301 0 2 WITHSCORES</code></td><td>ตารางอันดับ (Leaderboard)</td></tr>
                </table>
                <p><strong>การเก็บลงดิสก์ (Persistence):</strong> Redis บันทึก RDB Snapshot เป็นรอบ และ/หรือ AOF (Append Only File) ที่บันทึกทุกคำสั่ง จึงกู้ข้อมูลคืนได้เมื่อเริ่มใหม่ แต่ <strong>อาจหายได้ถึง 1 วินาที</strong> (appendfsync everysec) ส่วนเมื่อ RAM เต็มตามที่ตั้ง <code class="inline-code">maxmemory</code> Redis จะลบคีย์ทิ้งตามนโยบาย เช่น <code class="inline-code">allkeys-lru</code> ลบคีย์ที่ไม่ได้ใช้นานที่สุด ในปฏิบัติการ Redis ลบคีย์ไปกว่า 51,000 คีย์ รวมทั้ง Session ของผู้ใช้ ข้อมูลสำคัญจึงต้องอยู่ในฐานข้อมูลหลักเสมอ</p>
                <p>PostgreSQL ไม่ใช่ Redis แต่จำลองหลักการ Cache-Aside ได้ <strong>ตัวอย่างที่ 1</strong> ใช้ตาราง <code class="inline-code">UNLOGGED</code> (ไม่เขียน WAL จึงเร็วกว่า แต่ข้อมูลหายเมื่อฐานข้อมูลล่ม เหมือน Cache) และฟังก์ชันที่อ่าน Cache ก่อน ถ้าไม่มีจึงคำนวณจากตารางจริง:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE UNLOGGED TABLE IF NOT EXISTS report_cache (
  cache_key  TEXT PRIMARY KEY,
  value      JSONB NOT NULL,
  expires_at TIMESTAMPTZ NOT NULL             -- เหมือน TTL ของ Redis
);

CREATE OR REPLACE FUNCTION get_report(p_id VARCHAR) RETURNS JSONB
LANGUAGE plpgsql AS $$
DECLARE v JSONB;
BEGIN
  SELECT value INTO v FROM report_cache
  WHERE cache_key = 'report:' || p_id AND expires_at &gt; clock_timestamp();
  IF FOUND THEN
    RAISE NOTICE 'HIT  report:%', p_id;
    RETURN v;
  END IF;
  RAISE NOTICE 'MISS report:% → อ่านจากตารางจริงแล้วเก็บลง Cache 5 นาที', p_id;
  SELECT jsonb_build_object('student_id', s.student_id, 'name', s.first_name, 'gpa', s.gpa,
                            'subjects', COUNT(e.subject_id), 'avg_score', ROUND(AVG(e.score), 1))
  INTO v
  FROM students AS s LEFT JOIN enrollments AS e USING (student_id)
  WHERE s.student_id = p_id GROUP BY s.student_id;
  INSERT INTO report_cache VALUES ('report:' || p_id, v, clock_timestamp() + INTERVAL '5 minutes')
  ON CONFLICT (cache_key) DO UPDATE SET value = EXCLUDED.value, expires_at = EXCLUDED.expires_at;
  RETURN v;
END $$;

DELETE FROM report_cache;
SELECT get_report('6701') AS first_call;
SELECT get_report('6701') AS second_call;</pre>
</div>
                <p><strong>ตัวอย่างที่ 2</strong> ปัญหา <strong>ข้อมูลเก่า (Stale Data)</strong>: แก้ GPA ในตารางจริง แต่ Cache ยังส่งค่าเดิม จนกว่าจะลบคีย์ (Invalidation) หรือหมดอายุ:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>UPDATE students SET gpa = 3.55 WHERE student_id = '6701';
SELECT get_report('6701') -&gt;&gt; 'gpa' AS gpa_from_cache;      -- ยังเป็น 3.45 (ข้อมูลเก่า)

DELETE FROM report_cache WHERE cache_key = 'report:6701';   -- เหมือน DEL ใน Redis
SELECT get_report('6701') -&gt;&gt; 'gpa' AS gpa_after_invalidate;

UPDATE students SET gpa = 3.45 WHERE student_id = '6701';   -- คืนค่าเดิม
DELETE FROM report_cache WHERE cache_key = 'report:6701';</pre>
</div>

                <div class="sim-box" id="ca-sim">
                    <strong>🎬 ตัวจำลอง: Cache-Aside กับคำขอ 1,000 ครั้งใน 10 นาที</strong>
                    <div class="sim-note">รายงานของนักศึกษา 50 คน อ่านจากฐานข้อมูลใช้ 30 ms อ่านจาก Cache ใช้ 0.3 ms และมีการแก้ข้อมูลทุก 1 นาที ลองปรับค่าแล้วดูผล (แถบสี: <span style="color:#16a34a;font-weight:700;">HIT</span> / <span style="color:#2563eb;font-weight:700;">MISS</span> / <span style="color:#dc2626;font-weight:700;">ได้ข้อมูลเก่า</span>)</div>
                    <div class="sim-controls" data-ca="cache"><span>Cache:</span>
                        <button type="button" class="pick" data-v="off">ไม่ใช้</button><button type="button" class="pick on" data-v="on">ใช้ Redis</button></div>
                    <div class="sim-controls" data-ca="ttl"><span>TTL:</span>
                        <button type="button" class="pick" data-v="10">10 วินาที</button><button type="button" class="pick on" data-v="60">1 นาที</button><button type="button" class="pick" data-v="600">10 นาที</button></div>
                    <div class="sim-controls" data-ca="inv"><span>เมื่อแก้ข้อมูล:</span>
                        <button type="button" class="pick on" data-v="no">ไม่ลบ Cache</button><button type="button" class="pick" data-v="yes">ลบ Cache (Invalidation)</button></div>
                    <div class="sim-controls" data-ca="skew"><span>การเรียกใช้:</span>
                        <button type="button" class="pick" data-v="flat">ทุกคนเท่ากัน</button><button type="button" class="pick on" data-v="hot">บางคนถูกเรียกบ่อย</button></div>
                    <div class="sim-stats">
                        <div>Hit Ratio<strong data-ca="hit"></strong></div>
                        <div>เวลาเฉลี่ยต่อคำขอ<strong data-ca="avg"></strong></div>
                        <div>คำสั่งที่ถึงฐานข้อมูล<strong data-ca="db"></strong></div>
                        <div>ได้ข้อมูลเก่า<strong data-ca="stale"></strong></div>
                    </div>
                    <div class="ca-strip" data-ca="strip"></div>
                    <div class="sim-note" data-ca="msg" style="margin-top:8px;"></div>
                </div>
                <p class="w3-ref">📚 อ่านเพิ่มเติม: <a href="https://redis.io/docs/latest/develop/data-types/" target="_blank" rel="noopener">Redis Data Types</a> · <a href="https://redis.io/docs/latest/operate/oss_and_stack/management/persistence/" target="_blank" rel="noopener">Redis Persistence</a> · <a href="https://redis.io/docs/latest/develop/reference/eviction/" target="_blank" rel="noopener">Key Eviction</a> · <a href="https://www.postgresql.org/docs/18/sql-createtable.html#SQL-CREATETABLE-UNLOGGED" target="_blank" rel="noopener">PostgreSQL UNLOGGED Table</a></p>

                <!-- ===================== 8.3 ===================== -->
                <h4 class="topic-title" id="topic-8-3">เรื่องที่ 8.3: Document Database (MongoDB) และ JSONB</h4>
                <p>
                    <strong>Document Database</strong> เก็บข้อมูลเป็นเอกสาร (JSON / BSON) ที่ซ้อนกันได้ แต่ละเอกสารมีฟิลด์ไม่เหมือนกันได้ เหมาะกับข้อมูลที่โครงสร้างเปลี่ยนบ่อย หรือข้อมูลที่อ่านพร้อมกันเป็นก้อน เช่น รายวิชาพร้อมกลุ่มเรียนและอาจารย์ ทั้งหมดอ่านได้ในครั้งเดียวโดยไม่ต้อง JOIN ส่วน PostgreSQL มีชนิดข้อมูล <strong>JSONB</strong> ที่ทำได้คล้ายกันภายในฐานข้อมูลเชิงสัมพันธ์:
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="24%">งาน</th><th>MongoDB (ปฏิบัติการขั้นตอนที่ 4)</th><th>PostgreSQL JSONB (ตัวอย่างในหน้านี้)</th></tr>
                    <tr><td>อ่านฟิลด์</td><td><code class="inline-code">find({}, { name: 1 })</code></td><td><code class="inline-code">doc -&gt;&gt; 'name'</code></td></tr>
                    <tr><td>ค้นด้วยค่าภายใน</td><td><code class="inline-code">find({ tags: "nosql" })</code></td><td><code class="inline-code">doc @&gt; '{"tags": ["nosql"]}'</code></td></tr>
                    <tr><td>แตก Array</td><td><code class="inline-code">$unwind: "$sections"</code></td><td><code class="inline-code">jsonb_array_elements(doc -&gt; 'sections')</code></td></tr>
                    <tr><td>เพิ่มลงใน Array</td><td><code class="inline-code">$push</code></td><td><code class="inline-code">jsonb_set(doc, '{sections}', ... || ...)</code></td></tr>
                    <tr><td>Index</td><td><code class="inline-code">createIndex({ course: 1, rating: 1 })</code></td><td><code class="inline-code">CREATE INDEX ... USING gin (doc jsonb_path_ops)</code></td></tr>
                    <tr><td>บังคับกฎ</td><td><code class="inline-code">$jsonSchema</code> validator</td><td><code class="inline-code">CHECK (doc ? 'name' AND ...)</code></td></tr>
                    <tr><td>ขยายระบบ</td><td>Sharding ข้ามหลายเครื่องในตัว</td><td>เครื่องเดียวเป็นหลัก (ขยายด้วย Citus / Replica)</td></tr>
                </table>
                <p><strong>ตัวอย่างที่ 3</strong> อ่านฟิลด์ในเอกสาร: <code class="inline-code">-&gt;</code> ได้ค่าเป็น JSON, <code class="inline-code">-&gt;&gt;</code> ได้ค่าเป็นข้อความ และ <code class="inline-code">?</code> ตรวจว่ามีฟิลด์นั้นหรือไม่:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT course_id,
       doc -&gt;&gt; 'name'                    AS name,
       (doc -&gt;&gt; 'credit')::int           AS credit,
       doc -&gt; 'teachers'                 AS teachers,
       jsonb_array_length(doc -&gt; 'sections') AS sections,
       doc ? 'safety'                    AS has_safety_rule
FROM course_docs
ORDER BY course_id;</pre>
</div>
                <p><strong>ตัวอย่างที่ 4</strong> ค้นหาด้วยค่าที่อยู่ลึกในเอกสาร ด้วยตัวดำเนินการ "ประกอบด้วย" <code class="inline-code">@&gt;</code> (เทียบเท่า <code class="inline-code">find({ tags: "nosql" })</code> และ <code class="inline-code">find({ "sections.room": "LAB-4" })</code> ของ MongoDB):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT course_id, doc -&gt;&gt; 'name' AS name
FROM course_docs WHERE doc @&gt; '{"tags": ["nosql"]}';

SELECT course_id, doc -&gt;&gt; 'name' AS name
FROM course_docs WHERE doc @&gt; '{"sections": [{"room": "LAB-4"}]}';

SELECT course_id, doc #&gt;&gt; '{software,ide}' AS ide, doc #&gt; '{software,dbms}' AS dbms
FROM course_docs WHERE doc ? 'software';</pre>
</div>
                <p><strong>ตัวอย่างที่ 5</strong> แตก Array ของกลุ่มเรียนออกเป็นแถว แล้วรวมจำนวนที่นั่งของแต่ละแผนก (เทียบเท่า Aggregation Pipeline <code class="inline-code">$unwind</code> → <code class="inline-code">$group</code> ในปฏิบัติการ):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT doc -&gt;&gt; 'dept' AS dept,
       array_agg(DISTINCT course_id) AS courses,
       SUM((s -&gt;&gt; 'seats')::int)     AS total_seats
FROM course_docs, jsonb_array_elements(doc -&gt; 'sections') AS s
GROUP BY doc -&gt;&gt; 'dept'
ORDER BY total_seats DESC;</pre>
</div>
                <p><strong>ตัวอย่างที่ 6</strong> แก้ไขเอกสาร: เพิ่มกลุ่มเรียนใหม่ลงใน Array ของ WEB302 (เทียบเท่า <code class="inline-code">$push</code>):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>UPDATE course_docs
SET doc = jsonb_set(doc, '{sections}', (doc -&gt; 'sections') || '{"sec": 2, "room": "LAB-3", "seats": 40, "day": "ศ."}')
WHERE course_id = 'WEB302'
  AND NOT doc @&gt; '{"sections": [{"sec": 2}]}';          -- กันเพิ่มซ้ำเมื่อรันหลายครั้ง

SELECT course_id, jsonb_pretty(doc -&gt; 'sections') AS sections FROM course_docs WHERE course_id = 'WEB302';</pre>
</div>
                <p><strong>ตัวอย่างที่ 7</strong> Index แบบ GIN ทำให้ค้น <code class="inline-code">@&gt;</code> ได้เร็ว และ <code class="inline-code">CHECK</code> ทำหน้าที่เหมือน Schema Validation ของ MongoDB (ความยืดหยุ่นไม่ได้แปลว่าไม่มีกฎ):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE INDEX IF NOT EXISTS course_docs_gin ON course_docs USING gin (doc jsonb_path_ops);
SET enable_seqscan = off;                -- ตารางเล็กมาก บังคับให้เห็นแผนที่ใช้ Index
EXPLAIN SELECT course_id FROM course_docs WHERE doc @&gt; '{"tags": ["nosql"]}';
RESET enable_seqscan;

ALTER TABLE course_docs DROP CONSTRAINT IF EXISTS chk_doc;
ALTER TABLE course_docs ADD CONSTRAINT chk_doc
  CHECK (doc ? 'name' AND jsonb_typeof(doc -&gt; 'sections') = 'array' AND (doc -&gt;&gt; 'credit')::int BETWEEN 1 AND 6);

INSERT INTO course_docs VALUES ('IT999', '{"name": "วิชาทดลอง", "credit": 9, "sections": []}');</pre>
</div>
                <div class="observe">💡 <strong>เลือก JSONB หรือ MongoDB:</strong> ถ้าระบบมีข้อมูลเชิงสัมพันธ์เป็นหลักและมีบางส่วนที่โครงสร้างยืดหยุ่น ใช้ JSONB ในฐานข้อมูลเดิมได้เลย (ได้ Transaction และ JOIN กับตารางอื่น) ถ้าข้อมูลเกือบทั้งหมดเป็นเอกสาร ต้องกระจายหลายเครื่อง (Sharding) หรือทีมพัฒนาใช้ JavaScript / JSON เป็นหลัก MongoDB จะเหมาะกว่า</div>
                <p class="w3-ref">📚 อ่านเพิ่มเติม: <a href="https://www.postgresql.org/docs/18/datatype-json.html" target="_blank" rel="noopener">PostgreSQL 18 — JSON Types</a> · <a href="https://www.postgresql.org/docs/18/functions-json.html" target="_blank" rel="noopener">JSON Functions and Operators</a> · <a href="https://www.mongodb.com/docs/manual/core/data-modeling-introduction/" target="_blank" rel="noopener">MongoDB Data Modeling</a> · <a href="https://www.mongodb.com/docs/manual/core/schema-validation/" target="_blank" rel="noopener">MongoDB Schema Validation</a></p>

                <!-- ===================== 8.4 ===================== -->
                <h4 class="topic-title" id="topic-8-4">เรื่องที่ 8.4: Vector Database, Hybrid Search และ RAG สำหรับงาน AI</h4>
                <p>
                    โมเดล AI แปลงข้อความ รูปภาพ หรือเสียง เป็น <strong>Embedding</strong> คือเวกเตอร์ตัวเลขหลายร้อยมิติ ที่ <strong>ข้อความความหมายใกล้กันจะได้เวกเตอร์ที่อยู่ใกล้กัน</strong> แม้ใช้คำต่างกัน เช่น "ไม่สบาย" กับ "ป่วย" <strong>Vector Database</strong> เก็บเวกเตอร์เหล่านี้และค้นหาเวกเตอร์ที่ใกล้ที่สุด (Nearest Neighbor) ได้เร็วด้วย Index พิเศษ ซึ่งเป็นหัวใจของ <strong>RAG (Retrieval-Augmented Generation)</strong>: ค้นเอกสารของเราที่เกี่ยวข้องก่อน แล้วส่งให้โมเดลภาษา (LLM) ตอบจากเอกสารนั้น ดังรูปที่ 8.3
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit8-vector.svg" alt="แผนภาพ Embedding ที่ข้อความความหมายใกล้กันอยู่ใกล้กันในพื้นที่เวกเตอร์ ตัวดำเนินการวัดระยะของ pgvector และขั้นตอน Hybrid Search กับ RAG คือคำถามแยกค้นแบบ Keyword และ Vector รวมอันดับด้วย RRF สร้าง Prompt แล้วส่งให้ LLM ตอบ" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 8.3:</strong> Vector Search, Hybrid Search และ RAG
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p><strong>ตัวอย่างที่ 8</strong> เข้าใจระยะทางของเวกเตอร์ด้วยตัวอย่าง 3 มิติ (สมมติให้มิติ = [การเงิน, การสอบ, ไอที]) ตัวดำเนินการ <code class="inline-code">&lt;=&gt;</code> ของ pgvector คือ Cosine Distance (0 = ทิศทางเดียวกัน, 1 = ไม่เกี่ยวกัน):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>DROP TABLE IF EXISTS toy_vec;
CREATE TEMP TABLE toy_vec (word TEXT, v vector(3));
INSERT INTO toy_vec VALUES
  ('ค่าเทอม',  '[0.9, 0.1, 0.0]'),
  ('ทุนเรียน', '[0.8, 0.3, 0.0]'),
  ('สอบชดเชย', '[0.1, 0.9, 0.1]'),
  ('ลาป่วย',   '[0.0, 0.7, 0.1]'),
  ('Wi-Fi',    '[0.0, 0.0, 1.0]');

SELECT word, v,
       round((v &lt;=&gt; '[0.1, 0.8, 0.0]')::numeric, 3) AS cosine_distance,   -- คำถาม "ไม่สบายวันสอบ"
       round((v &lt;-&gt; '[0.1, 0.8, 0.0]')::numeric, 3) AS l2_distance
FROM toy_vec
ORDER BY v &lt;=&gt; '[0.1, 0.8, 0.0]';</pre>
</div>
                <p><strong>ตัวอย่างที่ 9</strong> ค้นหาตามความหมายด้วย Embedding จริง 384 มิติ: นำเวกเตอร์ของคำถามข้อ 2 "ไม่สบายในวันสอบต้องทำอย่างไร" ไปหาข้อความในคลังความรู้ที่ใกล้ที่สุด (เปลี่ยน <code class="inline-code">q_id</code> เป็น 1-8 ได้):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT q.question, k.chunk_id, k.title,
       round((1 - (k.embedding &lt;=&gt; q.embedding))::numeric, 3) AS similarity
FROM questions AS q
CROSS JOIN kb_chunks AS k
WHERE q.q_id = 2
ORDER BY k.embedding &lt;=&gt; q.embedding
LIMIT 3;</pre>
</div>
                <p><strong>ตัวอย่างที่ 10</strong> แต่ Vector Search ไม่ได้ถูกเสมอ ลองคำถามข้อ 5 "อยากได้ทุนเรียน เกรดต้องเท่าไร" อันดับ 1 กลับเป็น "เกณฑ์การสำเร็จการศึกษา" (มีคำเรื่องเกรด) เทียบกับ <strong>Keyword Search</strong> แบบ Full-Text ที่หาคำตรงกัน ภาษาไทยไม่เว้นวรรคระหว่างคำ จึงต้อง <strong>ตัดคำ</strong> ก่อน (คอลัมน์ tokens ตัดคำด้วย PyThaiNLP ไว้แล้ว):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT 'vector' AS method, k.chunk_id, k.title, round((1 - (k.embedding &lt;=&gt; q.embedding))::numeric, 3) AS score
FROM questions AS q CROSS JOIN kb_chunks AS k
WHERE q.q_id = 5
ORDER BY k.embedding &lt;=&gt; q.embedding LIMIT 3;

SELECT 'keyword' AS method, k.chunk_id, k.title,
       round(ts_rank(to_tsvector('simple', k.tokens), to_tsquery('simple', replace(q.tokens, ' ', ' | ')))::numeric, 3) AS score
FROM questions AS q CROSS JOIN kb_chunks AS k
WHERE q.q_id = 5
  AND to_tsvector('simple', k.tokens) @@ to_tsquery('simple', replace(q.tokens, ' ', ' | '))
ORDER BY score DESC LIMIT 3;</pre>
</div>
                <p><strong>ตัวอย่างที่ 11</strong> <strong>Hybrid Search</strong> รวมอันดับจากทั้งสองวิธีด้วย <strong>Reciprocal Rank Fusion (RRF)</strong>: คะแนน = 1/(60 + อันดับจาก Vector) + 1/(60 + อันดับจาก Keyword) เอกสารที่ติดอันดับดีทั้งสองวิธีจะขึ้นมาก่อน คำถามข้อ 1 "ถ้าจ่ายค่าเทอมไม่ทัน แบ่งจ่ายได้ไหม" Vector ให้อันดับ 1 ผิดเป็น "การพักการเรียน" แต่ Hybrid ดัน "ค่าธรรมเนียมการศึกษา" ขึ้นอันดับ 1 ลองเปลี่ยน <code class="inline-code">q_id</code> เป็น 5 จะเห็นว่า "ทุนการศึกษา" กับ "เกณฑ์การสำเร็จการศึกษา" ได้คะแนนเท่ากัน (อันดับ 2+1 กับ 1+2) ระบบจริงจึงมักให้น้ำหนักแต่ละวิธีต่างกันหรือเพิ่ม Reranker:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>WITH q AS (SELECT * FROM questions WHERE q_id = 1),
v AS (
  SELECT k.chunk_id, ROW_NUMBER() OVER (ORDER BY k.embedding &lt;=&gt; q.embedding) AS r
  FROM kb_chunks AS k, q ORDER BY k.embedding &lt;=&gt; q.embedding LIMIT 10
),
kw AS (
  SELECT k.chunk_id,
         ROW_NUMBER() OVER (ORDER BY ts_rank(to_tsvector('simple', k.tokens), to_tsquery('simple', replace(q.tokens, ' ', ' | '))) DESC) AS r
  FROM kb_chunks AS k, q
  WHERE to_tsvector('simple', k.tokens) @@ to_tsquery('simple', replace(q.tokens, ' ', ' | '))
)
SELECT c.chunk_id, c.title, v.r AS vector_rank, kw.r AS keyword_rank,
       round((COALESCE(1.0 / (60 + v.r), 0) + COALESCE(1.0 / (60 + kw.r), 0))::numeric, 4) AS rrf_score
FROM v FULL JOIN kw USING (chunk_id) JOIN kb_chunks AS c USING (chunk_id)
ORDER BY rrf_score DESC
LIMIT 5;</pre>
</div>
                <p><strong>ตัวอย่างที่ 12</strong> Index แบบ <strong>HNSW</strong> (Hierarchical Navigable Small World) ค้นหาเวกเตอร์ใกล้เคียงโดยประมาณ (ANN) ได้เร็วมากกับข้อมูลหลายล้านแถว และดูขนาดของเวกเตอร์ 1 แถว:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE INDEX IF NOT EXISTS kb_chunks_hnsw ON kb_chunks USING hnsw (embedding vector_cosine_ops);

SET enable_seqscan = off;
EXPLAIN SELECT chunk_id FROM kb_chunks
ORDER BY embedding &lt;=&gt; (SELECT embedding FROM questions WHERE q_id = 2) LIMIT 3;
RESET enable_seqscan;

SELECT vector_dims(embedding) AS dims, pg_column_size(embedding) AS bytes_per_row,
       pg_size_pretty(pg_relation_size('kb_chunks_hnsw')) AS hnsw_index_size
FROM kb_chunks LIMIT 1;</pre>
</div>
                <p><strong>ตัวอย่างที่ 13</strong> ขั้นตอน <strong>R</strong> ของ RAG: นำเอกสาร 2 อันดับแรกมาประกอบเป็น Prompt ที่จะส่งให้ LLM (เช่น Claude, Gemini หรือโมเดลที่รันเองด้วย Ollama) ตอบโดยอ้างอิงเฉพาะข้อมูลของวิทยาลัย:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT 'ตอบคำถามโดยใช้ข้อมูลอ้างอิงต่อไปนี้เท่านั้น ถ้าไม่มีข้อมูลให้ตอบว่าไม่ทราบ' || chr(10) ||
       string_agg(format('[%s] %s: %s', rn, title, body), chr(10) ORDER BY rn) || chr(10) ||
       'คำถาม: ' || MAX(question) AS prompt
FROM (
  SELECT q.question, k.title, k.body,
         ROW_NUMBER() OVER (ORDER BY k.embedding &lt;=&gt; q.embedding) AS rn
  FROM questions AS q CROSS JOIN kb_chunks AS k
  WHERE q.q_id = 7
  ORDER BY k.embedding &lt;=&gt; q.embedding
  LIMIT 2
) AS top2;</pre>
</div>
                <div class="observe">🔍 <strong>สิ่งที่ได้เรียนรู้จากตัวอย่างนี้:</strong> (1) Vector Search เข้าใจความหมาย แต่พลาดได้ และไม่แม่นกับรหัสหรือชื่อเฉพาะ (2) Keyword Search แม่นกับคำที่ตรงกัน แต่ภาษาไทยต้องตัดคำก่อน และหาไม่เจอเมื่อใช้คำต่างกัน (3) ระบบค้นหาจริงจึงใช้ Hybrid และมักเพิ่ม Reranker อีกชั้น (4) เมื่อเปลี่ยนโมเดล Embedding ต้องสร้างเวกเตอร์ของทุกแถวใหม่ทั้งหมด เพราะเวกเตอร์จากต่างโมเดลเทียบกันไม่ได้</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="24%">ทางเลือก</th><th>จุดเด่น</th><th width="34%">เหมาะกับ</th></tr>
                    <tr><td>pgvector (PostgreSQL)</td><td>อยู่ในฐานข้อมูลเดิม JOIN กับข้อมูลอื่น มี Transaction และสิทธิ์การเข้าถึงเดียวกัน</td><td>หลักแสนถึงหลายล้านเวกเตอร์ ทีมที่ใช้ PostgreSQL อยู่แล้ว</td></tr>
                    <tr><td>Vector Database เฉพาะทาง (Milvus, Qdrant, Weaviate, Pinecone)</td><td>ออกแบบมาเพื่อเวกเตอร์โดยตรง กระจายหลายเครื่อง กรองผลขั้นสูง</td><td>หลายสิบล้านถึงพันล้านเวกเตอร์</td></tr>
                    <tr><td>Search Engine (Elasticsearch, OpenSearch)</td><td>Full-Text ที่สมบูรณ์ (ตัดคำหลายภาษา, ไฮไลต์) + Vector ในระบบเดียว</td><td>ระบบค้นหาที่ต้องการ Hybrid เต็มรูปแบบ</td></tr>
                    <tr><td>Redis Query Engine</td><td>ค้นหาเวกเตอร์ใน RAM เร็วมาก</td><td>Semantic Cache ของคำตอบ LLM, ข้อมูลไม่มาก</td></tr>
                </table>
                <p class="w3-ref">📚 อ่านเพิ่มเติม: <a href="https://github.com/pgvector/pgvector" target="_blank" rel="noopener">pgvector</a> · <a href="https://www.postgresql.org/docs/18/textsearch.html" target="_blank" rel="noopener">PostgreSQL 18 — Full Text Search</a> · <a href="https://pythainlp.org/" target="_blank" rel="noopener">PyThaiNLP</a> · <a href="https://plg.uwaterloo.ca/~gvcormac/cormacksigir09-rrf.pdf" target="_blank" rel="noopener">Reciprocal Rank Fusion (Cormack et al., 2009)</a> · <a href="https://huggingface.co/sentence-transformers/paraphrase-multilingual-MiniLM-L12-v2" target="_blank" rel="noopener">โมเดล paraphrase-multilingual-MiniLM-L12-v2</a></p>

                <!-- ===================== 8.5 ===================== -->
                <h4 class="topic-title" id="topic-8-5">เรื่องที่ 8.5: Polyglot Persistence และสถาปัตยกรรมแบบผสมผสาน</h4>
                <p>
                    <strong>Polyglot Persistence</strong> คือการเลือกที่เก็บข้อมูลที่เหมาะกับแต่ละส่วนของระบบ แทนการบังคับทุกอย่างลงฐานข้อมูลเดียว รูปที่ 8.4 แสดงตัวอย่างระบบของวิทยาลัยที่ใช้ทุกเทคโนโลยีในหน่วยนี้ร่วมกัน โดยมีหลักการสำคัญ 3 ข้อ:
                </p>
                <ol style="margin: 0 0 15px 25px; line-height: 1.8;">
                    <li><strong>มีแหล่งข้อมูลจริง (Source of Truth) ที่เดียว</strong> ต่อข้อมูลแต่ละชิ้น (ที่นี่คือ PostgreSQL) ระบบอื่นเป็น <strong>สำเนาที่สร้างใหม่ได้ (Derived Data)</strong> ถ้า Redis หรือ MongoDB หายไปทั้งหมด ต้องสร้างกลับจาก PostgreSQL ได้</li>
                    <li><strong>ไม่ให้โปรแกรมเขียนหลายที่เอง (Dual Write)</strong> แต่ใช้ Outbox หรือ CDC ส่งการเปลี่ยนแปลงต่อ (เรื่องที่ 8.6)</li>
                    <li><strong>ยอมรับ Eventual Consistency</strong> สำเนาจะตามทันภายในไม่กี่ร้อยมิลลิวินาที (ปฏิบัติการวัดได้ประมาณ 0.4 วินาที) ส่วนที่ต้องถูกต้องทันที เช่น ยอดเงิน ให้อ่านจากแหล่งข้อมูลจริงเสมอ</li>
                </ol>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit8-polyglot.svg" alt="แผนภาพสถาปัตยกรรมระบบวิทยาลัย เว็บและแอปเชื่อมกับ Redis สำหรับ Cache, PostgreSQL เป็นฐานข้อมูลหลักพร้อม pgvector, MongoDB สำหรับแคตตาล็อกและ Read Model และ Object Storage สำหรับไฟล์ ด้านล่างเป็นการซิงก์ด้วย WAL ไป Debezium ไป Kafka ไปยัง Consumer หลายกลุ่มที่ลบ Cache ปรับ Read Model สร้าง Embedding และส่งข้อมูลเข้า Lakehouse" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 8.4:</strong> สถาปัตยกรรมแบบผสมผสาน (Polyglot Persistence) ของระบบวิทยาลัย
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้ (สอดคล้องกับระบบในปฏิบัติการ)</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p><strong>ปัญหา Dual Write:</strong> ถ้าโปรแกรมบันทึกลงฐานข้อมูลแล้วส่งข้อความไป Kafka เอง เมื่อส่งไม่สำเร็จ (เครือข่ายขาด โปรแกรมล่ม) ระบบจะไม่ตรงกันถาวร วิธีแก้แบบ <strong>Transactional Outbox</strong> คือเขียนเหตุการณ์ลงตาราง outbox <strong>ใน Transaction เดียวกับข้อมูลจริง</strong> แล้วให้ตัวส่ง (หรือ CDC) อ่านตาราง outbox ไปส่งต่อ <strong>ตัวอย่างที่ 14</strong>:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE TABLE IF NOT EXISTS outbox (
  event_id   BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  aggregate  TEXT NOT NULL,              -- เหตุการณ์ของข้อมูลชิ้นใด
  event_type TEXT NOT NULL,
  payload    JSONB NOT NULL,
  created_at TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE OR REPLACE PROCEDURE enroll(p_student VARCHAR, p_subject VARCHAR, p_sem VARCHAR)
LANGUAGE plpgsql AS $$
BEGIN
  INSERT INTO enrollments (student_id, subject_id, semester) VALUES (p_student, p_subject, p_sem);
  INSERT INTO outbox (aggregate, event_type, payload)
  VALUES ('student:' || p_student, 'enrolled',
          jsonb_build_object('student_id', p_student, 'subject_id', p_subject, 'semester', p_sem));
END $$;

DELETE FROM enrollments WHERE student_id = '6705' AND subject_id = 'WEB302';   -- ให้รันซ้ำได้
CALL enroll('6705', 'WEB302', '1/2569');
SELECT event_id, aggregate, event_type, payload FROM outbox ORDER BY event_id;</pre>
</div>
                <p><strong>ตัวอย่างที่ 15</strong> เมื่อการลงทะเบียนล้มเหลว (รหัสนักศึกษา 6799 ไม่มีอยู่ Foreign Key ไม่ยอม) Transaction ทั้งก้อนถูกยกเลิก จึง <strong>ไม่มีเหตุการณ์หลงเหลือใน outbox</strong> ระบบอื่นจึงไม่ได้รับข่าวของสิ่งที่ไม่ได้เกิดขึ้นจริง:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT COUNT(*) AS outbox_before FROM outbox;
CALL enroll('6799', 'WEB302', '1/2569');</pre>
</div>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT COUNT(*) AS outbox_after FROM outbox;           -- จำนวนเท่าเดิม
SELECT COUNT(*) AS enrollments_6799 FROM enrollments WHERE student_id = '6799';</pre>
</div>
                <p class="w3-ref">📚 อ่านเพิ่มเติม: <a href="https://martinfowler.com/bliki/PolyglotPersistence.html" target="_blank" rel="noopener">Martin Fowler — Polyglot Persistence</a> · <a href="https://microservices.io/patterns/data/transactional-outbox.html" target="_blank" rel="noopener">Transactional Outbox Pattern</a> · <a href="https://debezium.io/documentation/reference/stable/transformations/outbox-event-router.html" target="_blank" rel="noopener">Debezium Outbox Event Router</a></p>

                <!-- ===================== 8.6 ===================== -->
                <h4 class="topic-title" id="topic-8-6">เรื่องที่ 8.6: Event Streaming (Kafka) และ Change Data Capture</h4>
                <p>
                    <strong>Apache Kafka</strong> คือ <strong>Log ของเหตุการณ์แบบกระจาย</strong>: Producer เขียนเหตุการณ์ต่อท้าย <strong>Topic</strong> ซึ่งแบ่งเป็นหลาย <strong>Partition</strong> เพื่อให้รับงานพร้อมกันได้ เหตุการณ์แต่ละรายการมีหมายเลข <strong>Offset</strong> และเก็บไว้ตามเวลาที่กำหนด (Retention) แม้อ่านไปแล้ว Consumer แต่ละ <strong>Consumer Group</strong> จำตำแหน่งที่อ่านถึงของตัวเอง จึงอ่านต่อได้เมื่อกลับมาทำงาน และย้อนเล่นซ้ำได้ ส่วน <strong>Change Data Capture (CDC)</strong> เช่น <strong>Debezium</strong> อ่านการเปลี่ยนแปลงจาก WAL ของ PostgreSQL (หรือ Binlog ของ MySQL) แล้วส่งเข้า Kafka โดยไม่ต้องแก้โปรแกรมเลย ดังรูปที่ 8.5
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit8-cdc.svg" alt="แผนภาพเปรียบเทียบปัญหา Dual Write กับวิธีแก้ด้วย Outbox Pattern และ CDC และโครงสร้าง Kafka Topic 3 Partition ที่ Producer ส่งเหตุการณ์ตาม key ไปยัง Partition เดิมเสมอ พร้อม Offset ของแต่ละเหตุการณ์และตำแหน่งที่ Consumer Group อ่านถึง" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 8.5:</strong> Dual Write, Outbox, CDC และโครงสร้างของ Kafka Topic
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้ (ข้อมูลใน Partition ตรงกับผลปฏิบัติการขั้นตอนที่ 6)</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p>หลักการของ CDC และ Offset จำลองได้ด้วย SQL <strong>ตัวอย่างที่ 16</strong> สร้าง Trigger ที่บันทึกทุกการเปลี่ยนแปลงของ enrollments เป็นเหตุการณ์รูปแบบเดียวกับ Debezium (op, before, after) ลงตาราง change_log ที่มีหมายเลขลำดับเหมือน Offset:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE TABLE IF NOT EXISTS change_log (
  log_offset BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  tbl        TEXT NOT NULL,
  op         CHAR(1) NOT NULL,           -- c = INSERT, u = UPDATE, d = DELETE (แบบ Debezium)
  before     JSONB,
  after      JSONB,
  ts         TIMESTAMPTZ NOT NULL DEFAULT clock_timestamp()
);

CREATE OR REPLACE FUNCTION capture_change() RETURNS trigger LANGUAGE plpgsql AS $$
BEGIN
  INSERT INTO change_log (tbl, op, before, after)
  VALUES (TG_TABLE_NAME, lower(left(TG_OP, 1)) ,
          CASE WHEN TG_OP &lt;&gt; 'INSERT' THEN to_jsonb(OLD) END,
          CASE WHEN TG_OP &lt;&gt; 'DELETE' THEN to_jsonb(NEW) END);
  RETURN NULL;
END $$;

CREATE OR REPLACE TRIGGER trg_cdc_enrollments
AFTER INSERT OR UPDATE OR DELETE ON enrollments
FOR EACH ROW EXECUTE FUNCTION capture_change();</pre>
</div>
                <p><strong>ตัวอย่างที่ 17</strong> โปรแกรมทะเบียนแก้ข้อมูลตามปกติ แล้วดูเหตุการณ์ที่ถูกบันทึก (<code class="inline-code">i</code> = INSERT ใน TG_OP ถูกแปลงเป็น <code class="inline-code">c</code> แบบ Debezium):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>UPDATE enrollments SET score = 58 WHERE student_id = '6703' AND subject_id = 'DB301';
INSERT INTO enrollments VALUES ('6701', 'ACC201', '1/2569', 74) ON CONFLICT DO NOTHING;
DELETE FROM enrollments WHERE student_id = '6705' AND subject_id = 'ACC201';

UPDATE change_log SET op = 'c' WHERE op = 'i';
SELECT log_offset, op, before -&gt;&gt; 'student_id' || COALESCE('/' || (before -&gt;&gt; 'subject_id'), '') AS before_key,
       before -&gt;&gt; 'score' AS before_score, after -&gt;&gt; 'student_id' || COALESCE('/' || (after -&gt;&gt; 'subject_id'), '') AS after_key,
       after -&gt;&gt; 'score' AS after_score
FROM change_log ORDER BY log_offset;</pre>
</div>
                <p><strong>ตัวอย่างที่ 18</strong> Consumer Group เก็บ Offset ที่อ่านถึงของตัวเอง: grade-service อ่านไปแล้ว 1 รายการ ส่วน notification-service ยังไม่ได้อ่าน คำนวณ <strong>LAG</strong> (จำนวนที่ค้าง) แล้วให้ grade-service อ่านต่อและบันทึก Offset ใหม่ (Commit):</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE TABLE IF NOT EXISTS consumer_offsets (group_name TEXT PRIMARY KEY, committed BIGINT NOT NULL);
INSERT INTO consumer_offsets VALUES ('grade-service', 1), ('notification-service', 0)
ON CONFLICT (group_name) DO UPDATE SET committed = EXCLUDED.committed;

SELECT group_name, committed, (SELECT MAX(log_offset) FROM change_log) AS log_end,
       (SELECT MAX(log_offset) FROM change_log) - committed AS lag
FROM consumer_offsets ORDER BY group_name;

-- grade-service อ่านเหตุการณ์ที่ค้างทั้งหมด แล้ว Commit Offset
SELECT log_offset, op, COALESCE(after, before) -&gt;&gt; 'student_id' AS student_id
FROM change_log WHERE log_offset &gt; (SELECT committed FROM consumer_offsets WHERE group_name = 'grade-service')
ORDER BY log_offset;
UPDATE consumer_offsets SET committed = (SELECT MAX(log_offset) FROM change_log) WHERE group_name = 'grade-service';

SELECT group_name, committed, (SELECT MAX(log_offset) FROM change_log) - committed AS lag
FROM consumer_offsets ORDER BY group_name;</pre>
</div>

                <div class="sim-box" id="kf-sim">
                    <strong>🎬 ตัวจำลอง: Kafka Topic 3 Partition กับ Consumer 2 กลุ่ม</strong>
                    <div class="sim-note">เลือกรหัสนักศึกษาแล้วส่งเหตุการณ์ (key เดียวกันไป Partition เดียวกันเสมอ) จากนั้นให้แต่ละกลุ่มอ่าน ลองหยุด grade-service แล้วส่งเพิ่ม ดู LAG และลองย้อน Offset (Replay)</div>
                    <div class="sim-controls" data-kf="keys"><span>ส่งเหตุการณ์ของ:</span></div>
                    <div class="sim-controls">
                        <span>Consumer:</span>
                        <button type="button" class="ok" data-kf="readA">grade-service อ่าน</button>
                        <button type="button" class="warn" data-kf="stopA">หยุด grade-service</button>
                        <button type="button" class="ok" data-kf="readB">notification-service อ่าน</button>
                        <button type="button" data-kf="replay">↺ ย้อน Offset ของ grade-service</button>
                        <button type="button" data-kf="reset">เริ่มใหม่</button>
                    </div>
                    <div class="kf-grid">
                        <div data-kf="parts"></div>
                        <div><div class="kf-group" data-kf="ga"></div><div class="kf-group" data-kf="gb"></div></div>
                    </div>
                    <div class="kf-log" data-kf="log"></div>
                </div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="24%">ทางเลือก</th><th>ลักษณะ</th></tr>
                    <tr><td>Apache Kafka</td><td>มาตรฐานของ Event Streaming ตั้งแต่ 4.0 ไม่ต้องใช้ ZooKeeper (KRaft) มี Kafka Connect สำหรับเชื่อมระบบ</td></tr>
                    <tr><td>Redpanda, Apache Pulsar</td><td>ใช้ API เดียวกับ Kafka (Redpanda) หรือแยกส่วนเก็บข้อมูลกับส่วนประมวลผล (Pulsar)</td></tr>
                    <tr><td>RabbitMQ, Amazon SQS</td><td>Message Queue: ข้อความถูกลบเมื่อประมวลผลแล้ว เหมาะกับคิวงาน ไม่เหมาะกับการเล่นซ้ำ</td></tr>
                    <tr><td>Redis Streams, PostgreSQL LISTEN / NOTIFY</td><td>ระบบเล็ก ไม่อยากเพิ่มเครื่องใหม่</td></tr>
                    <tr><td>Debezium, Logical Replication</td><td>CDC จาก PostgreSQL, MySQL, SQL Server, Oracle, MongoDB ไปยัง Kafka หรือระบบอื่น</td></tr>
                </table>
                <p class="w3-ref">📚 อ่านเพิ่มเติม: <a href="https://kafka.apache.org/documentation/#introduction" target="_blank" rel="noopener">Apache Kafka — Introduction</a> · <a href="https://debezium.io/documentation/reference/stable/connectors/postgresql.html" target="_blank" rel="noopener">Debezium PostgreSQL Connector</a> · <a href="https://www.postgresql.org/docs/18/logicaldecoding.html" target="_blank" rel="noopener">PostgreSQL Logical Decoding</a></p>

                <!-- ===================== 8.7 ===================== -->
                <h4 class="topic-title" id="topic-8-7">เรื่องที่ 8.7: OLTP, OLAP, Data Warehouse, Data Lake, Lakehouse และ HTAP</h4>
                <p>
                    งานของระบบทะเบียน (บันทึกคะแนนทีละรายการ) เรียกว่า <strong>OLTP</strong> ส่วนงานของผู้บริหาร (สรุปการเข้าใช้ระบบทั้งปี) เรียกว่า <strong>OLAP</strong> ทั้งสองต้องการการจัดเก็บต่างกัน: OLTP เก็บข้อมูล <strong>ทีละแถว (Row Store)</strong> จึงอ่าน/เขียนแถวเดียวเร็ว OLAP เก็บ <strong>ทีละคอลัมน์ (Column Store)</strong> พร้อมบีบอัด จึงอ่านเฉพาะคอลัมน์ที่ต้องการจากหลายล้านแถวได้เร็ว ในปฏิบัติการ ข้อมูลชุดเดียวกันเป็นไฟล์ CSV 23.1 MiB แต่เป็น Parquet (คอลัมน์) เพียง 5.3 MiB และนับข้อมูลเร็วกว่า 17 เท่า ดังรูปที่ 8.6
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit8-lakehouse.svg" alt="แผนภาพเปรียบเทียบการเก็บข้อมูลแบบแถวและแบบคอลัมน์ ผลวัดขนาดไฟล์ CSV 23.1 MiB เทียบ Parquet 5.3 MiB และสถาปัตยกรรม 4 แบบ ได้แก่ Data Warehouse, Data Lake, Lakehouse ที่ใช้ Open Table Format และ HTAP" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 8.6:</strong> OLTP / OLAP และสถาปัตยกรรมสำหรับวิเคราะห์ข้อมูล
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้ (ตัวเลขจากปฏิบัติการขั้นตอนที่ 8)</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="16%">สถาปัตยกรรม</th><th>ลักษณะ</th><th width="22%">จุดเชื่อมกับระบบอื่น</th><th width="22%">ตัวอย่าง</th></tr>
                    <tr><td><strong>Data Warehouse</strong></td><td>คลังข้อมูลที่ผ่านการทำความสะอาด (ETL) จัดเป็น Star Schema (Fact + Dimension) สำหรับรายงาน</td><td>รับข้อมูลจาก OLTP เป็นรอบ (ETL / ELT)</td><td>Snowflake, BigQuery, Redshift</td></tr>
                    <tr><td><strong>Data Lake</strong></td><td>เก็บไฟล์ดิบทุกรูปแบบบน Object Storage ราคาถูก กำหนดโครงสร้างตอนอ่าน (Schema-on-Read) แต่ไม่มี Transaction และมักกลายเป็น "Data Swamp"</td><td>รับทุกอย่าง รวมถึง Log และไฟล์</td><td>S3 / GCS + CSV, JSON, Parquet</td></tr>
                    <tr><td><strong>Lakehouse</strong></td><td>Data Lake + <strong>Open Table Format</strong> ที่เพิ่ม Metadata ให้ไฟล์ Parquet กลายเป็นตารางที่มี ACID, Schema, Snapshot และ Time Travel</td><td>CDC / Streaming เขียนต่อเนื่อง หลายเครื่องมืออ่านตารางเดียวกัน</td><td>Apache Iceberg, Delta Lake, Apache Hudi, DuckLake</td></tr>
                    <tr><td><strong>HTAP</strong></td><td>ระบบเดียวทำทั้ง OLTP และ OLAP โดยเก็บข้อมูลทั้งแบบแถวและแบบคอลัมน์ ได้ข้อมูลสดโดยไม่ต้องรอ ETL</td><td>ไม่ต้องย้ายข้อมูล</td><td>TiDB (TiFlash), SingleStore, AlloyDB, Oracle In-Memory</td></tr>
                </table>
                <p><strong>ตัวอย่างที่ 19</strong> สร้างตาราง Fact ของการเข้าใช้ระบบ 200,000 แถว (แบบ Star Schema: Fact = เหตุการณ์ที่วัดได้, Dimension = students) แล้วสรุปรายเดือนพร้อมยอดรวมย่อยด้วย <code class="inline-code">ROLLUP</code>:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>DROP TABLE IF EXISTS fact_visits CASCADE;
CREATE TABLE fact_visits AS
SELECT i AS visit_id,
       '67' || LPAD((i % 8 + 1)::text, 2, '0') AS student_id,
       (ARRAY['/home','/grades','/schedule','/library','/payment'])[(i / 8) % 5 + 1] AS page,
       (ARRAY['mobile','mobile','desktop','tablet'])[(i / 3) % 4 + 1] AS device,
       TIMESTAMP '2026-06-01' + (i::bigint * 7919 % 13219200) * INTERVAL '1 second' AS visited_at
FROM generate_series(1, 200000) AS i;

SELECT to_char(date_trunc('month', visited_at), 'YYYY-MM') AS month, device, COUNT(*) AS visits
FROM fact_visits
WHERE visited_at &lt; '2026-08-01'
GROUP BY ROLLUP (1, device)
ORDER BY 1 NULLS LAST, device NULLS LAST;</pre>
</div>
                <p><strong>ตัวอย่างที่ 20</strong> คำสั่งวิเคราะห์แบบ OLAP: JOIN กับ Dimension แล้วใช้ Window Function หาสัดส่วนของแต่ละแผนกและยอดสะสมรายเดือน:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>SELECT d.dept_name, COUNT(*) AS visits,
       round(100.0 * COUNT(*) / SUM(COUNT(*)) OVER (), 1) AS percent
FROM fact_visits AS f
JOIN students AS s USING (student_id)
JOIN departments AS d USING (dept_id)
GROUP BY d.dept_name
ORDER BY visits DESC;

SELECT to_char(date_trunc('month', visited_at), 'YYYY-MM') AS month, COUNT(*) AS visits,
       SUM(COUNT(*)) OVER (ORDER BY date_trunc('month', visited_at)) AS running_total
FROM fact_visits
GROUP BY date_trunc('month', visited_at)
ORDER BY 1;</pre>
</div>
                <p><strong>ตัวอย่างที่ 21</strong> เทคนิคที่ฐานข้อมูล OLTP ใช้ช่วยงานวิเคราะห์: <strong>Materialized View</strong> เก็บผลสรุปไว้ล่วงหน้า (หน่วยที่ 3) และ <strong>BRIN Index</strong> ที่เก็บเพียงค่าต่ำสุด/สูงสุดของแต่ละช่วงหน้า เล็กกว่า B-Tree มากเมื่อข้อมูลเรียงตามเวลา:</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>DROP MATERIALIZED VIEW IF EXISTS mv_monthly_visits;
CREATE MATERIALIZED VIEW mv_monthly_visits AS
SELECT to_char(date_trunc('month', visited_at), 'YYYY-MM') AS month, page, COUNT(*) AS visits
FROM fact_visits GROUP BY 1, 2;

SELECT month, page, visits FROM mv_monthly_visits WHERE page = '/payment' ORDER BY month;

DROP TABLE IF EXISTS fact_sorted;
CREATE TABLE fact_sorted AS SELECT * FROM fact_visits ORDER BY visited_at;
CREATE INDEX fact_sorted_btree ON fact_sorted (visited_at);
CREATE INDEX fact_sorted_brin  ON fact_sorted USING brin (visited_at);
SELECT pg_size_pretty(pg_relation_size('fact_sorted'))       AS table_size,
       pg_size_pretty(pg_relation_size('fact_sorted_btree')) AS btree_index,
       pg_size_pretty(pg_relation_size('fact_sorted_brin'))  AS brin_index;</pre>
</div>
                <div class="observe">💡 <strong>เมื่อใดต้องแยกระบบวิเคราะห์:</strong> ถ้าข้อมูลหลักล้านแถวและรายงานไม่กี่ตัว PostgreSQL + Materialized View ก็เพียงพอ เมื่อข้อมูลหลายร้อยล้านแถว รายงานหนักรบกวนระบบทะเบียน หรือต้องรวมข้อมูลจากหลายระบบ จึงส่งข้อมูลออกไป Lakehouse / Warehouse ผ่าน CDC (ปฏิบัติการขั้นตอนที่ 8 ใช้ DuckDB อ่าน Parquet บน Object Storage และ DuckLake ที่มี Snapshot และ Time Travel)</div>
                <p class="w3-ref">📚 อ่านเพิ่มเติม: <a href="https://parquet.apache.org/docs/overview/" target="_blank" rel="noopener">Apache Parquet</a> · <a href="https://iceberg.apache.org/docs/latest/" target="_blank" rel="noopener">Apache Iceberg</a> · <a href="https://ducklake.select/" target="_blank" rel="noopener">DuckLake</a> · <a href="https://duckdb.org/docs/stable/" target="_blank" rel="noopener">DuckDB</a> · <a href="https://www.postgresql.org/docs/18/brin.html" target="_blank" rel="noopener">PostgreSQL BRIN Indexes</a></p>

                <!-- ===================== 8.8 ===================== -->
                <h4 class="topic-title" id="topic-8-8">เรื่องที่ 8.8: NewSQL, Distributed SQL และฐานข้อมูลบนคลาวด์</h4>
                <p>
                    NoSQL รุ่นแรกขยายได้หลายเครื่องโดยยอมสละ Transaction และ JOIN แต่ระบบจำนวนมากยังต้องการทั้งสองอย่าง <strong>NewSQL / Distributed SQL</strong> จึงรวม <strong>SQL + ACID</strong> เข้ากับ <strong>การกระจายข้อมูลอัตโนมัติหลายเครื่อง</strong> โดยแบ่งข้อมูลเป็นช่วง (Range / Shard) แต่ละช่วงมีสำเนา 3 ชุดที่ตกลงกันด้วยอัลกอริทึม Raft หรือ Paxos เครื่องหนึ่งเสียระบบยังทำงานต่อได้โดยไม่ต้องทำ Failover เอง (ต่างจาก Primary-Replica ในหน่วยที่ 7)
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="22%">กลุ่ม</th><th>ตัวอย่าง</th><th width="38%">จุดเด่น / ข้อควรระวัง</th></tr>
                    <tr><td>Distributed SQL</td><td>CockroachDB, YugabyteDB (ใช้ภาษาแบบ PostgreSQL), TiDB (ใช้ภาษาแบบ MySQL), Google Spanner</td><td>ขยายการเขียนได้หลายเครื่อง/หลายภูมิภาค แต่แต่ละ Transaction ช้ากว่าเครื่องเดียว (ต้องรอสำเนาตกลงกันผ่านเครือข่าย)</td></tr>
                    <tr><td>Cloud-native (แยก Compute กับ Storage)</td><td>Amazon Aurora, Google AlloyDB, Azure SQL Hyperscale, Neon</td><td>ใช้ภาษา MySQL / PostgreSQL เดิม เพิ่ม Replica เร็ว Storage ขยายเอง</td></tr>
                    <tr><td>Serverless</td><td>Neon, Aurora Serverless v2, PlanetScale, Turso (SQLite)</td><td>คิดเงินตามการใช้งาน หยุดเองเมื่อไม่มีผู้ใช้ แต่ครั้งแรกหลังหยุดอาจช้า (Cold Start)</td></tr>
                    <tr><td>Managed Service</td><td>Amazon RDS, Cloud SQL, Azure Database, MongoDB Atlas, ElastiCache, Confluent Cloud</td><td>ผู้ให้บริการดูแลติดตั้ง สำรอง อัปเดต แต่ราคาสูงกว่าและผูกกับผู้ให้บริการ (Vendor Lock-in)</td></tr>
                </table>
                <p><strong>ทฤษฎี CAP และ PACELC:</strong> เมื่อเครือข่ายแยกส่วน (Partition) ระบบกระจายต้องเลือกระหว่าง <strong>ความถูกต้องตรงกัน (Consistency)</strong> กับ <strong>การให้บริการต่อ (Availability)</strong> และแม้เครือข่ายปกติ (Else) ก็ต้องเลือกระหว่าง <strong>ความหน่วงต่ำ (Latency)</strong> กับ Consistency เช่น Spanner / CockroachDB เลือก Consistency (ยอมช้าลง) ส่วน Cassandra / DynamoDB ค่าเริ่มต้นเลือก Availability และ Latency (ยอมให้ข้อมูลตามทันทีหลัง)</p>
                <p class="w3-ref">📚 อ่านเพิ่มเติม: <a href="https://www.cockroachlabs.com/docs/stable/architecture/overview" target="_blank" rel="noopener">CockroachDB Architecture</a> · <a href="https://docs.pingcap.com/tidb/stable/tidb-architecture/" target="_blank" rel="noopener">TiDB Architecture</a> · <a href="https://cloud.google.com/spanner/docs/true-time-external-consistency" target="_blank" rel="noopener">Spanner: TrueTime and External Consistency</a> · <a href="https://www.cs.umd.edu/~abadi/papers/abadi-pacelc.pdf" target="_blank" rel="noopener">PACELC (Abadi, 2012)</a></p>

                <!-- ===================== 8.9 ===================== -->
                <h4 class="topic-title" id="topic-8-9">เรื่องที่ 8.9: เกณฑ์การตัดสินใจ ต้นทุน และข้อควรระวัง (Trade-offs)</h4>
                <p>รูปที่ 8.7 สรุปคำถามที่ช่วยเลือกเทคโนโลยี โดยเริ่มจากความต้องการของงาน และระลึกเสมอว่าทุกเทคโนโลยีที่เพิ่มคือต้นทุนระยะยาว</p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit8-tradeoffs.svg" alt="แผนภาพคำถาม 7 ข้อสำหรับเลือกเทคโนโลยีฐานข้อมูล เช่น ต้องการ ACID ใช้ Relational ต้องตอบต่ำกว่า 1 มิลลิวินาทีเพิ่ม Redis ต้องค้นหาตามความหมายใช้ pgvector และกล่องต้นทุน RAM Storage Compute Network และคนดูแลที่ต้องจ่ายเมื่อเพิ่มเทคโนโลยีใหม่" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 8.7:</strong> เกณฑ์การตัดสินใจเลือกเทคโนโลยีฐานข้อมูล
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้ (ตัวเลข RAM จากปฏิบัติการขั้นตอนที่ 9)</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="18%">เกณฑ์</th><th>คำถามที่ต้องตอบ</th><th width="36%">ตัวอย่างผลต่อการเลือก</th></tr>
                    <tr><td><strong>Workload</strong></td><td>อ่านหรือเขียนมากกว่า? ทีละแถวหรือทีละหลายล้านแถว? ต้องการ Transaction หรือไม่?</td><td>เขียนทีละแถว + ACID → Relational; สรุปหลายล้านแถว → Columnar</td></tr>
                    <tr><td><strong>Latency</strong></td><td>ผู้ใช้ต้องได้คำตอบภายในกี่มิลลิวินาที? ข้อมูลเก่าได้กี่วินาที?</td><td>&lt; 1 ms → Cache ใน RAM; ข้อมูลต้องสดทุกครั้ง → อ่านจากแหล่งจริง</td></tr>
                    <tr><td><strong>ขนาดข้อมูล</strong></td><td>ตอนนี้กี่ GB และโตปีละเท่าใด? ข้อมูลร้อน (ใช้บ่อย) กับข้อมูลเย็นแยกกันได้ไหม?</td><td>เกิน RAM ของเครื่อง → Redis ไม่เหมาะเก็บทั้งหมด; หลาย TB → Object Storage</td></tr>
                    <tr><td><strong>Consistency</strong></td><td>ยอมให้สำเนาข้อมูลตามทันทีหลังได้ไหม?</td><td>ยอดเงิน / ที่นั่งเหลือ → Strong; ยอดเข้าชม / ผลค้นหา → Eventual</td></tr>
                    <tr><td><strong>ทีมและการดูแล</strong></td><td>ทีมมีความรู้หรือไม่? ใครดูแลตอนตี 3? มี Managed Service หรือไม่?</td><td>ทีมเล็ก → เทคโนโลยีน้อยตัวหรือใช้ Managed Service</td></tr>
                </table>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="18%">ต้นทุน</th><th>สิ่งที่เกิดขึ้นจริง (จากปฏิบัติการขั้นตอนที่ 9)</th></tr>
                    <tr><td><strong>RAM</strong></td><td>แพงที่สุดต่อ GB Redis เก็บทุกอย่างใน RAM; Kafka Connect (Java) ใช้ RAM ≈ 580 MB แม้แทบไม่มีงาน; Kafka ≈ 330 MB; PostgreSQL ≈ 120 MB</td></tr>
                    <tr><td><strong>Storage</strong></td><td>Vector 384 มิติใช้ 1.5 KB ต่อแถว (1 ล้านแถว ≈ 1.5 GB ยังไม่รวม Index); Parquet เล็กกว่า CSV 4 เท่า; Kafka จองไฟล์ Index ล่วงหน้า 1.8 GB แต่ใช้จริง 1.3 MB; Image ของ Debezium 2.2 GB</td></tr>
                    <tr><td><strong>Compute</strong></td><td>สร้าง Embedding ต้องใช้ CPU / GPU ทุกครั้งที่ข้อมูลเปลี่ยน; สร้าง HNSW Index ใช้ CPU และ RAM สูง; รายงานที่ไม่มี Cache ใช้ CPU ฐานข้อมูลซ้ำทุกคำขอ</td></tr>
                    <tr><td><strong>Network</strong></td><td>ทุกระบบที่เพิ่มคือการรับส่งข้อมูลเพิ่ม (CDC ส่งทุกการเปลี่ยนแปลง); บนคลาวด์ การโอนข้อมูลข้ามโซน/ภูมิภาคหรือออกนอกคลาวด์มีค่าใช้จ่าย</td></tr>
                    <tr><td><strong>ความซับซ้อน</strong></td><td>7 เครื่องในปฏิบัติการ = 7 ระบบที่ต้องอัปเดต สำรองข้อมูล ตั้งสิทธิ์ เฝ้าระวัง และเป็นจุดที่ล้มเหลวได้ 7 จุด; ข้อมูลไม่ตรงกันระหว่างระบบหาสาเหตุได้ยาก</td></tr>
                </table>

                <div class="sim-box" id="dc-sim">
                    <strong>🎬 ตัวช่วยตัดสินใจ: ระบบของคุณต้องใช้อะไรบ้าง และมีต้นทุนเท่าใด</strong>
                    <div class="sim-note">เลือกความต้องการของระบบ ตัวช่วยจะแนะนำส่วนประกอบ ประมาณ RAM ขั้นต่ำ และความซับซ้อนในการดูแล (ตัวเลขเป็นค่าประมาณเพื่อการเรียนรู้ อ้างอิงจากปฏิบัติการ)</div>
                    <div class="dc-checks">
                        <label><input type="checkbox" data-dc="acid" checked> ข้อมูลการเงิน/ทะเบียนต้องถูกต้อง (ACID)</label>
                        <label><input type="checkbox" data-dc="global"> ผู้ใช้หลายประเทศ เขียนข้อมูลได้ทุกภูมิภาค</label>
                        <label><input type="checkbox" data-dc="fast"> หน้าเว็บต้องตอบเร็วมาก มีข้อมูลที่อ่านซ้ำบ่อย</label>
                        <label><input type="checkbox" data-dc="doc"> ข้อมูลบางส่วนโครงสร้างต่างกันมาก</label>
                        <label><input type="checkbox" data-dc="ai"> ค้นหาด้วยภาษาธรรมชาติ / แชตบอต AI</label>
                        <label><input type="checkbox" data-dc="sync"> ระบบอื่นต้องรู้การเปลี่ยนแปลงทันที</label>
                        <label><input type="checkbox" data-dc="olap"> วิเคราะห์ข้อมูลย้อนหลังจำนวนมาก</label>
                        <label><input type="checkbox" data-dc="files"> เก็บไฟล์ เอกสาร รูปภาพ</label>
                    </div>
                    <div class="sim-controls" data-dc="size"><span>ขนาดข้อมูล:</span>
                        <button type="button" class="pick on" data-v="small">ไม่เกิน 10 GB</button><button type="button" class="pick" data-v="mid">10 GB - 1 TB</button><button type="button" class="pick" data-v="big">มากกว่า 1 TB</button></div>
                    <div class="sim-controls" data-dc="team"><span>ทีมดูแล:</span>
                        <button type="button" class="pick on" data-v="1">1-2 คน</button><button type="button" class="pick" data-v="5">3-10 คน</button><button type="button" class="pick" data-v="20">ทีมแพลตฟอร์ม</button></div>
                    <table class="dc-out"><thead><tr><th>ส่วนประกอบ</th><th>หน้าที่</th><th>RAM ขั้นต่ำ</th></tr></thead><tbody data-dc="rows"></tbody></table>
                    <div style="margin-top:10px; font-size:0.9rem;"><strong>ความซับซ้อนในการดูแล:</strong> <span data-dc="score"></span></div>
                    <div class="dc-meter"><span data-dc="meter"></span></div>
                    <ul class="dc-warn" data-dc="warn"></ul>
                </div>
            </section>

            <section class="lesson-section" id="playground">
                <h3>✍️ SQL Playground: ทดลองเขียนเอง</h3>
                <p>ลองเขียนคำถามของตนเองเทียบกับคลังความรู้ เช่น เปลี่ยน <code class="inline-code">q_id</code> แล้วเปรียบเทียบผล Vector กับ Keyword หรือรวมข้อมูล JSONB กับตารางเชิงสัมพันธ์ ถ้าฐานข้อมูลยุ่งเหยิงให้กด "↺ คืนค่าฐานข้อมูลตัวอย่าง" ด้านบน</p>
<div class="code-window" data-run-sql>
    <div class="code-header">
        <span class="code-lang">SQL Playground</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- เขียนคำสั่ง SQL ของคุณที่นี่ แล้วกด ▶ Run SQL
-- ตัวอย่าง: นำคำถามทุกข้อไปหาเอกสารที่ใกล้ที่สุด (Vector) เทียบกับผล Keyword
SELECT q.q_id, q.question,
       (SELECT k.title FROM kb_chunks AS k ORDER BY k.embedding &lt;=&gt; q.embedding LIMIT 1) AS vector_top1,
       (SELECT k.title FROM kb_chunks AS k
        WHERE to_tsvector('simple', k.tokens) @@ to_tsquery('simple', replace(q.tokens, ' ', ' | '))
        ORDER BY ts_rank(to_tsvector('simple', k.tokens), to_tsquery('simple', replace(q.tokens, ' ', ' | '))) DESC
        LIMIT 1) AS keyword_top1
FROM questions AS q
ORDER BY q.q_id;</pre>
</div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ตัวอย่างการปฏิบัติการทีละขั้นตอน (Step-by-Step Walkthrough)</h3>
                <p>
                    ปฏิบัติการนี้สร้างระบบแบบผสมผสานตามรูปที่ 8.4 ด้วย Docker <strong>7 เครื่อง</strong> สคริปต์ทุกไฟล์อยู่ในโฟลเดอร์ <code class="inline-code">labs</code> และแสดงคำสั่งก่อนผลลัพธ์เสมอ (<code class="inline-code">redis&gt;</code>, <code class="inline-code">college&gt;</code> ของ MongoDB, <code class="inline-code">college=#</code> ของ PostgreSQL, <code class="inline-code">D</code> ของ DuckDB และ <code class="inline-code">$</code> = คำสั่ง shell) ผลลัพธ์ทั้งหมดในหน้านี้มาจากการรันจริง <strong>ต้องทำตามลำดับขั้นตอน</strong>
                </p>
                <div class="download-box">
                    📦 <strong>ดาวน์โหลดไฟล์ห้องปฏิบัติการ:</strong> <a href="downloads/unit8-modern-lab.zip" download>unit8-modern-lab.zip</a> (docker-compose.yml และสคริปต์ในโฟลเดอร์ labs) ต้องดาวน์โหลด Image ครั้งแรกประมาณ 6 GB และโมเดล Embedding 220 MB ควรมี RAM ว่างอย่างน้อย 4 GB
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>เตรียม Modern Database Lab ด้วย Docker Compose (7 เครื่อง)</strong>
                        <p>PostgreSQL ใช้ Image ที่มี pgvector และเปิด <code class="inline-code">wal_level=logical</code> ให้ Debezium อ่าน WAL ได้, Redis จำกัด RAM 64 MB, Kafka 4.1 ทำงานแบบ KRaft (ไม่ต้องใช้ ZooKeeper), Object Storage ใช้ SeaweedFS ที่รองรับ API แบบ Amazon S3 และเครื่อง tools เป็น Python ที่ติดตั้งไลบรารีทั้งหมดไว้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">docker-compose.yml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># Modern Database Lab (หน่วยที่ 8): ฐานข้อมูลหลายประเภททำงานร่วมกัน (Polyglot Persistence)
#   postgres  = ฐานข้อมูลหลัก (OLTP) + pgvector + ต้นทางของ CDC (wal_level=logical)
#   redis     = In-memory Cache          mongo = Document Database
#   kafka     = Event Streaming          connect = Debezium (CDC จาก PostgreSQL ไป Kafka)
#   s3        = Object Storage แบบ Amazon S3 (SeaweedFS)      tools = Python + DuckDB สำหรับรันโปรแกรมในห้องปฏิบัติการ
name: modern-lab

services:
  postgres:
    image: pgvector/pgvector:pg18
    container_name: modern-postgres
    hostname: postgres
    command: ["postgres", "-c", "wal_level=logical", "-c", "max_replication_slots=4", "-c", "max_wal_senders=4"]
    environment:
      POSTGRES_PASSWORD: lab1234
      POSTGRES_DB: college
      TZ: Asia/Bangkok
    volumes:
      - postgres-data:/var/lib/postgresql
      - ./labs:/labs:ro

  redis:
    image: redis:8
    container_name: modern-redis
    hostname: redis
    command: ["redis-server", "--appendonly", "yes", "--maxmemory", "64mb", "--maxmemory-policy", "allkeys-lru"]
    volumes:
      - redis-data:/data
      - ./labs:/labs:ro

  mongo:
    image: mongo:8
    container_name: modern-mongo
    hostname: mongo
    environment:
      TZ: Asia/Bangkok
    volumes:
      - mongo-data:/data/db
      - ./labs:/labs:ro

  kafka:
    image: apache/kafka:4.1.0
    container_name: modern-kafka
    hostname: kafka
    environment:
      KAFKA_NODE_ID: 1
      KAFKA_PROCESS_ROLES: broker,controller
      KAFKA_LISTENERS: PLAINTEXT://:9092,CONTROLLER://:9093
      KAFKA_ADVERTISED_LISTENERS: PLAINTEXT://kafka:9092
      KAFKA_CONTROLLER_LISTENER_NAMES: CONTROLLER
      KAFKA_LISTENER_SECURITY_PROTOCOL_MAP: CONTROLLER:PLAINTEXT,PLAINTEXT:PLAINTEXT
      KAFKA_CONTROLLER_QUORUM_VOTERS: 1@kafka:9093
      KAFKA_OFFSETS_TOPIC_REPLICATION_FACTOR: 1
      KAFKA_TRANSACTION_STATE_LOG_REPLICATION_FACTOR: 1
      KAFKA_TRANSACTION_STATE_LOG_MIN_ISR: 1
      KAFKA_GROUP_INITIAL_REBALANCE_DELAY_MS: 0
      KAFKA_NUM_PARTITIONS: 3
      KAFKA_LOG_DIRS: /var/lib/kafka/data
    volumes:
      - kafka-data:/var/lib/kafka/data
      - ./labs:/labs:ro

  connect:
    image: quay.io/debezium/connect:3.3
    container_name: modern-connect
    hostname: connect
    depends_on: [kafka, postgres]
    environment:
      BOOTSTRAP_SERVERS: kafka:9092
      GROUP_ID: "1"
      CONFIG_STORAGE_TOPIC: connect_configs
      OFFSET_STORAGE_TOPIC: connect_offsets
      STATUS_STORAGE_TOPIC: connect_statuses
    volumes:
      - ./labs:/labs:ro

  s3:
    image: chrislusf/seaweedfs:4.57
    container_name: modern-s3
    hostname: s3
    command: ["server", "-dir=/data", "-s3", "-s3.port=9000", "-s3.config=/labs/s3-identity.json"]
    ports:
      - "8888:8888"            # ดูไฟล์ใน Object Storage ผ่านเว็บ: http://localhost:8888/buckets/
    volumes:
      - s3-data:/data
      - ./labs:/labs:ro

  tools:
    build:
      dockerfile_inline: |
        FROM python:3.12-slim
        RUN pip install --no-cache-dir "psycopg[binary]==3.2.*" "redis==6.*" "pymongo==4.*" \
            "confluent-kafka==2.*" "duckdb==1.4.*" "fastembed==0.7.*" "pythainlp==5.*" "numpy&lt;3"
    image: modern-lab-tools:1
    container_name: modern-tools
    hostname: tools
    command: ["sleep", "infinity"]
    depends_on: [postgres, redis, mongo, kafka, s3]
    environment:
      TZ: Asia/Bangkok
      PYTHONUNBUFFERED: "1"
      HF_HUB_DISABLE_PROGRESS_BARS: "1"
      FASTEMBED_CACHE_PATH: /root/.cache/fastembed
    volumes:
      - ./labs:/labs:ro
      - ./out:/out
      - model-cache:/root/.cache       # เก็บโมเดล Embedding ที่ดาวน์โหลดครั้งแรก

volumes:
  postgres-data:
  redis-data:
  mongo-data:
  kafka-data:
  s3-data:
  model-cache:</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd modern-lab
docker compose up -d --build
docker compose ps --format "table {{.Name}}\t{{.Image}}\t{{.Status}}"
docker compose exec -u postgres postgres psql -q -d college -f /labs/01-pg-seed.sql
docker compose exec s3 sh -c "echo 's3.bucket.create -name lake' | weed shell"</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>NAME              IMAGE                          STATUS
modern-connect    quay.io/debezium/connect:3.3   Up 26 seconds
modern-kafka      apache/kafka:4.1.0             Up 28 seconds
modern-mongo      mongo:8                        Up 27 seconds
modern-postgres   pgvector/pgvector:pg18         Up 27 seconds
modern-redis      redis:8                        Up 26 seconds
modern-s3         chrislusf/seaweedfs:4.57       Up 27 seconds
modern-tools      modern-lab-tools:1             Up 26 seconds</pre>
</div>
                        <p style="font-size:0.9rem; color:#64748b;">💡 ไฟล์ <code class="inline-code">labs/01-pg-seed.sql</code> สร้างตาราง 5 ตารางเดิม ตาราง <code class="inline-code">access_log</code> 500,000 แถว และคลังความรู้ <code class="inline-code">kb_chunks</code> 16 รายการ ส่วนคำสั่งสุดท้ายสร้าง Bucket ชื่อ <code class="inline-code">lake</code> ใน Object Storage (ดูไฟล์ผ่านเว็บได้ที่ http://localhost:8888/buckets/)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mysql">Redis</span> โครงสร้างข้อมูล อายุข้อมูล (TTL) ขีดจำกัดหน่วยความจำ และการเก็บลงดิสก์</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/02-redis-basics.sh</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>#!/bin/bash
# ขั้นตอนที่ 2: โครงสร้างข้อมูลของ Redis, อายุข้อมูล (TTL), หน่วยความจำ และการเก็บลงดิสก์
source /labs/common.sh
redis-cli FLUSHALL &gt; /dev/null

step "1) String + อายุข้อมูล: Session ของผู้ใช้หมดอายุใน 30 นาที"
rc SET session:a81f '{"student_id":"6701","role":"student"}' EX 1800
rc GET session:a81f
rc TTL session:a81f

step "2) Counter: นับจำนวนผู้เข้าชมหน้าเว็บ (INCR ทำงานแบบ Atomic)"
rc INCR views:/grades
rc INCR views:/grades
rc INCRBY views:/grades 10

step "3) Hash: เก็บข้อมูลนักศึกษาแบบ field-value"
rc HSET student:6701 first_name สมชาย gpa 3.45 dept IT
rc HGET student:6701 gpa
rc HGETALL student:6701

step "4) List: กิจกรรมล่าสุด 3 รายการ (ใส่หน้า แล้วตัดให้เหลือ 3)"
rc LPUSH recent:6701 'login' 'view /grades' 'download transcript' 'logout'
rc LTRIM recent:6701 0 2
rc LRANGE recent:6701 0 -1

step "5) Set: นักศึกษาที่ลงทะเบียน 2 วิชา หาคนที่เรียนทั้งสองวิชา"
rc SADD course:DB301 6701 6702 6703 6704 6708
rc SADD course:WEB302 6701 6702 6703
rc SINTER course:DB301 course:WEB302

step "6) Sorted Set: ตารางอันดับคะแนน (Leaderboard)"
rc ZADD rank:DB301 82 6701 95 6702 48 6703 66 6704 90 6708
rc ZREVRANGE rank:DB301 0 2 WITHSCORES
rc ZRANK rank:DB301 6704

step "7) ข้อมูลหมดอายุแล้วหายไปเอง"
rc SET otp:6701 482913 EX 2
rc GET otp:6701
echo "(รอ 3 วินาที)"; sleep 3
rc GET otp:6701

step "8) ขีดจำกัดหน่วยความจำ: maxmemory 64 MB + allkeys-lru"
rc CONFIG GET maxmemory-policy
echo "\$ เขียนข้อมูล 100,000 คีย์ คีย์ละ 1 KB (รวมประมาณ 100 MB เกินขีดจำกัด)"
for i in $(seq 1 100000); do printf 'SET cache:%s %01024d\r\n' "$i" 0; done | redis-cli --pipe 2&gt;&amp;1 | tail -1
rc DBSIZE
redis-cli INFO memory | grep -E '^(used_memory_human|maxmemory_human):'
redis-cli INFO stats | grep -E '^evicted_keys:'
rc GET session:a81f

step "9) การเก็บลงดิสก์ (Persistence): AOF + RDB Snapshot"
rc CONFIG GET appendonly
rc CONFIG GET appendfsync
rc BGSAVE
sleep 2
show "ls -lh /data /data/appendonlydir | grep -v '^total'"</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec redis bash /labs/02-redis-basics.sh</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>===== 1) String + อายุข้อมูล: Session ของผู้ใช้หมดอายุใน 30 นาที =====
redis&gt; SET session:a81f {"student_id":"6701","role":"student"} EX 1800
OK
redis&gt; GET session:a81f
{"student_id":"6701","role":"student"}
redis&gt; TTL session:a81f
1800

===== 2) Counter: นับจำนวนผู้เข้าชมหน้าเว็บ (INCR ทำงานแบบ Atomic) =====
redis&gt; INCR views:/grades
1
redis&gt; INCR views:/grades
2
redis&gt; INCRBY views:/grades 10
12

===== 3) Hash: เก็บข้อมูลนักศึกษาแบบ field-value =====
redis&gt; HSET student:6701 first_name สมชาย gpa 3.45 dept IT
3
redis&gt; HGET student:6701 gpa
3.45
redis&gt; HGETALL student:6701
first_name
สมชาย
gpa
3.45
dept
IT

===== 4) List: กิจกรรมล่าสุด 3 รายการ (ใส่หน้า แล้วตัดให้เหลือ 3) =====
redis&gt; LPUSH recent:6701 login view /grades download transcript logout
4
redis&gt; LTRIM recent:6701 0 2
OK
redis&gt; LRANGE recent:6701 0 -1
logout
download transcript
view /grades

===== 5) Set: นักศึกษาที่ลงทะเบียน 2 วิชา หาคนที่เรียนทั้งสองวิชา =====
redis&gt; SADD course:DB301 6701 6702 6703 6704 6708
5
redis&gt; SADD course:WEB302 6701 6702 6703
3
redis&gt; SINTER course:DB301 course:WEB302
6701
6702
6703

===== 6) Sorted Set: ตารางอันดับคะแนน (Leaderboard) =====
redis&gt; ZADD rank:DB301 82 6701 95 6702 48 6703 66 6704 90 6708
5
redis&gt; ZREVRANGE rank:DB301 0 2 WITHSCORES
6702
95
6708
90
6701
82
redis&gt; ZRANK rank:DB301 6704
1

===== 7) ข้อมูลหมดอายุแล้วหายไปเอง =====
redis&gt; SET otp:6701 482913 EX 2
OK
redis&gt; GET otp:6701
482913
(รอ 3 วินาที)
redis&gt; GET otp:6701
(nil)

===== 8) ขีดจำกัดหน่วยความจำ: maxmemory 64 MB + allkeys-lru =====
redis&gt; CONFIG GET maxmemory-policy
maxmemory-policy
allkeys-lru
$ เขียนข้อมูล 100,000 คีย์ คีย์ละ 1 KB (รวมประมาณ 100 MB เกินขีดจำกัด)
errors: 0, replies: 100000
redis&gt; DBSIZE
48943
used_memory_human:64.00M
maxmemory_human:64.00M
evicted_keys:51083
redis&gt; GET session:a81f
(nil)

===== 9) การเก็บลงดิสก์ (Persistence): AOF + RDB Snapshot =====
redis&gt; CONFIG GET appendonly
appendonly
yes
redis&gt; CONFIG GET appendfsync
appendfsync
everysec
redis&gt; BGSAVE
Background saving started
$ ls -lh /data /data/appendonlydir | grep -v '^total'
/data:
drwx------ 2 redis redis 4.0K Dec  9 10:34 appendonlydir
-rw------- 1 redis redis 1.8M Dec  9 10:34 dump.rdb

/data/appendonlydir:
-rw------- 1 redis redis 1.8M Dec  9 10:34 appendonly.aof.2.base.rdb
-rw------- 1 redis redis  34M Dec  9 10:34 appendonly.aof.2.incr.aof
-rw------- 1 redis redis  106 Dec  9 10:34 appendonly.aof.manifest</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> (1) <code class="inline-code">(nil)</code> = ไม่มีคีย์นั้น OTP หายไปเองหลังหมดอายุ (2) เขียนข้อมูล 100 MB เข้า Redis ที่จำกัด 64 MB ได้โดยไม่มี Error เพราะ Redis <strong>ลบคีย์เก่าทิ้ง 51,085 คีย์</strong> ตามนโยบาย allkeys-lru <strong>รวมถึง Session ของผู้ใช้</strong> ที่สร้างไว้ในข้อ 1 (3) ไฟล์ AOF ใหญ่กว่า RDB มากเพราะบันทึกทุกคำสั่ง Redis จะเขียนใหม่ให้กระชับเป็นระยะ ข้อสรุป: Redis เหมาะเป็น Cache หรือข้อมูลที่สร้างใหม่ได้ ข้อมูลสำคัญต้องมีที่เก็บหลักเสมอ</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-php">Python</span> Cache-Aside: Redis หน้าฐานข้อมูล PostgreSQL</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/03-cache-aside.py</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ขั้นตอนที่ 3: Cache-Aside ด้วย Redis หน้าฐานข้อมูล PostgreSQL
# รายงาน "สถิติการเข้าใช้ระบบของนักศึกษา" ต้องอ่านตาราง access_log 500,000 แถวทุกครั้ง
import json, random, time
import psycopg, redis

pg = psycopg.connect("host=postgres dbname=college user=postgres password=lab1234", autocommit=True)
r = redis.Redis(host="redis", decode_responses=True)
r.flushall()
TTL = 300  # อายุของข้อมูลใน Cache (วินาที)

REPORT_SQL = """
SELECT s.student_id, s.first_name, s.gpa, COUNT(*) AS visits,
       COUNT(*) FILTER (WHERE a.device = 'mobile') AS mobile_visits,
       MAX(a.visited_at)::text AS last_visit
FROM students AS s JOIN access_log AS a USING (student_id)
WHERE s.student_id = %s
GROUP BY s.student_id, s.first_name, s.gpa"""


def report_from_db(student_id):
    row = pg.execute(REPORT_SQL, (student_id,)).fetchone()
    return {"student_id": row[0], "first_name": row[1], "gpa": str(row[2]), "visits": row[3],
            "mobile_visits": row[4], "last_visit": row[5]}


def get_report(student_id):
    """Cache-Aside: อ่าน Cache ก่อน ถ้าไม่มี (Miss) จึงอ่านฐานข้อมูลแล้วเก็บลง Cache"""
    key = f"report:{student_id}"
    cached = r.get(key)
    if cached is not None:
        return json.loads(cached), "HIT"
    data = report_from_db(student_id)
    r.set(key, json.dumps(data, ensure_ascii=False), ex=TTL)
    return data, "MISS"


def timed(fn, *args):
    t = time.perf_counter()
    result = fn(*args)
    return result, (time.perf_counter() - t) * 1000


print("===== 1) เรียกรายงานของ 6701 สองครั้ง =====")
for _ in range(2):
    (data, status), ms = timed(get_report, "6701")
    print(f"{status:4}  {ms:7.2f} ms  {data}")
print("redis&gt; TTL report:6701 -&gt;", r.ttl("report:6701"))

print("\n===== 2) ผู้ใช้ 500 คำขอ (นักศึกษาบางคนถูกเรียกบ่อยกว่าคนอื่น) =====")
random.seed(8)
ids = [f"67{n:02d}" for n in range(1, 9)]
weights = [40, 20, 12, 8, 7, 6, 4, 3]
requests = random.choices(ids, weights, k=500)

r.flushall()
t = time.perf_counter()
for sid in requests:
    report_from_db(sid)
no_cache = time.perf_counter() - t

r.flushall()
hits = 0
t = time.perf_counter()
for sid in requests:
    _, status = get_report(sid)
    hits += status == "HIT"
with_cache = time.perf_counter() - t
print(f"ไม่มี Cache : {no_cache:6.2f} วินาที  (ส่งคำสั่งไปฐานข้อมูล 500 ครั้ง)")
print(f"มี Cache    : {with_cache:6.2f} วินาที  (ส่งคำสั่งไปฐานข้อมูล {500 - hits} ครั้ง)")
print(f"Hit Ratio   : {hits / 500:.1%}   เร็วขึ้น {no_cache / with_cache:.0f} เท่า")

print("\n===== 3) ปัญหาข้อมูลเก่า (Stale Data): แก้ GPA ในฐานข้อมูล แต่ Cache ยังเป็นค่าเดิม =====")
pg.execute("UPDATE students SET gpa = 3.55 WHERE student_id = '6701'")
print("college=# UPDATE students SET gpa = 3.55 WHERE student_id = '6701';")
data, status = get_report("6701")
print(f"{status}  gpa ใน Cache = {data['gpa']}   (ฐานข้อมูล = 3.55)")

print("\n===== 4) แก้ด้วยการลบ Cache ทุกครั้งที่แก้ข้อมูล (Cache Invalidation) =====")
def update_gpa(student_id, gpa):
    pg.execute("UPDATE students SET gpa = %s WHERE student_id = %s", (gpa, student_id))
    r.delete(f"report:{student_id}")          # เขียนฐานข้อมูลก่อน แล้วลบ Cache

update_gpa("6701", 3.60)
print("update_gpa('6701', 3.60)  -&gt; UPDATE ฐานข้อมูล + DEL report:6701")
data, status = get_report("6701")
print(f"{status}  gpa = {data['gpa']}")
data, status = get_report("6701")
print(f"{status}  gpa = {data['gpa']}")
pg.execute("UPDATE students SET gpa = 3.45 WHERE student_id = '6701'")
r.delete("report:6701")

print("\n===== 5) หน่วยความจำที่ Cache ใช้ =====")
print("redis&gt; DBSIZE -&gt;", r.dbsize())
print("redis&gt; MEMORY USAGE report:6702 -&gt;", r.memory_usage("report:6702"), "bytes")
print("redis&gt; INFO memory: used_memory_human -&gt;", r.info("memory")["used_memory_human"])</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec tools python /labs/03-cache-aside.py</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>===== 1) เรียกรายงานของ 6701 สองครั้ง =====
MISS    30.45 ms  {'student_id': '6701', 'first_name': 'สมชาย', 'gpa': '3.45', 'visits': 62500, 'mobile_visits': 41666, 'last_visit': '2026-11-27 23:55:04'}
HIT      0.30 ms  {'student_id': '6701', 'first_name': 'สมชาย', 'gpa': '3.45', 'visits': 62500, 'mobile_visits': 41666, 'last_visit': '2026-11-27 23:55:04'}
redis&gt; TTL report:6701 -&gt; 300

===== 2) ผู้ใช้ 500 คำขอ (นักศึกษาบางคนถูกเรียกบ่อยกว่าคนอื่น) =====
ไม่มี Cache :  16.99 วินาที  (ส่งคำสั่งไปฐานข้อมูล 500 ครั้ง)
มี Cache    :   0.33 วินาที  (ส่งคำสั่งไปฐานข้อมูล 8 ครั้ง)
Hit Ratio   : 98.4%   เร็วขึ้น 52 เท่า

===== 3) ปัญหาข้อมูลเก่า (Stale Data): แก้ GPA ในฐานข้อมูล แต่ Cache ยังเป็นค่าเดิม =====
college=# UPDATE students SET gpa = 3.55 WHERE student_id = '6701';
HIT  gpa ใน Cache = 3.45   (ฐานข้อมูล = 3.55)

===== 4) แก้ด้วยการลบ Cache ทุกครั้งที่แก้ข้อมูล (Cache Invalidation) =====
update_gpa('6701', 3.60)  -&gt; UPDATE ฐานข้อมูล + DEL report:6701
MISS  gpa = 3.60
HIT  gpa = 3.60

===== 5) หน่วยความจำที่ Cache ใช้ =====
redis&gt; DBSIZE -&gt; 7
redis&gt; MEMORY USAGE report:6702 -&gt; 198 bytes
redis&gt; INFO memory: used_memory_human -&gt; 1.99M</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> รายงานที่อ่าน 500,000 แถวใช้ประมาณ 30 ms ส่วนจาก Redis 0.3 ms (เร็วกว่า 100 เท่า) คำขอ 500 ครั้งถึงฐานข้อมูลเพียง 8 ครั้ง (ครั้งแรกของนักศึกษาแต่ละคน) จึงลดภาระฐานข้อมูลลงมาก แต่หลังแก้ GPA Cache ยังส่งค่า 3.45 จนกว่าจะลบคีย์ ระบบจริงต้องออกแบบว่า <strong>ใครเป็นผู้ลบ Cache</strong> ซึ่งขั้นตอนที่ 7 จะให้ CDC ทำแทนโปรแกรม</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mssql">MongoDB</span> เอกสาร, Aggregation, Index และ Schema Validation</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/04-mongo.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ขั้นตอนที่ 4: Document Database (MongoDB) — แคตตาล็อกรายวิชาที่แต่ละวิชามีรายละเอียดต่างกัน
// รัน: mongosh --quiet college /labs/04-mongo.js
function step(t) { print("\n===== " + t + " ====="); }
function show(code) {
  print("college&gt; " + code);
  let r = eval(code);
  if (r &amp;&amp; typeof r.toArray === "function") r = r.toArray();
  if (Array.isArray(r)) r.forEach((d) =&gt; print(JSON.stringify(d)));
  else print(typeof r === "string" ? r : JSON.stringify(r));
}

db.courses.drop();
db.course_reviews.drop();

step("1) เพิ่มเอกสาร: แต่ละวิชามีโครงสร้างไม่เหมือนกัน (ไม่ต้องสร้างตารางก่อน)");
show(`db.courses.insertMany([
  { _id: "DB301", name: "เทคโนโลยีการจัดการฐานข้อมูล", credit: 3, dept: "IT",
    teachers: ["อ.สมพร วิชาการ"], tags: ["sql", "nosql", "cloud"],
    sections: [ { sec: 1, room: "LAB-4", seats: 40, day: "จ." }, { sec: 2, room: "LAB-4", seats: 35, day: "พ." } ],
    software: { dbms: ["PostgreSQL 18", "MySQL 8.4", "MongoDB 8"], ide: "VS Code" } },
  { _id: "WEB302", name: "การพัฒนาเว็บ Front-End", credit: 3, dept: "IT",
    teachers: ["อ.สมพร วิชาการ", "อ.กานดา โค้ดดี"], tags: ["html", "css", "javascript"],
    sections: [ { sec: 1, room: "LAB-2", seats: 40, day: "อ." } ],
    prerequisite: "IT101" },
  { _id: "ACC201", name: "การบัญชีเบื้องต้น", credit: 2, dept: "ACC",
    teachers: ["อ.ประเสริฐ บัญชีดี"], tags: ["accounting"],
    sections: [ { sec: 1, room: "B-201", seats: 45, day: "พฤ." } ],
    textbook: { title: "บัญชีเบื้องต้น", isbn: "978-616-000-000-1" } },
  { _id: "ELE210", name: "วงจรไฟฟ้า", credit: 3, dept: "ELE",
    teachers: ["อ.วิทยา ไฟแรง"], tags: ["circuit", "lab"],
    sections: [ { sec: 1, room: "E-101", seats: 30, day: "ศ." } ],
    safety: { ppe: ["แว่นตานิรภัย", "ถุงมือ"], briefing_required: true } }
])`);

step("2) ค้นหาด้วยเงื่อนไขและเลือกบางฟิลด์ (Projection)");
show(`db.courses.find({ dept: "IT", credit: 3 }, { name: 1, teachers: 1 })`);
show(`db.courses.find({ tags: "nosql" }, { name: 1 })`);
show(`db.courses.find({ "sections.room": "LAB-4" }, { name: 1, "sections.sec": 1 })`);
show(`db.courses.find({ safety: { $exists: true } }, { name: 1, safety: 1 })`);

step("3) แก้ไขเอกสาร: เพิ่มกลุ่มเรียนใหม่ลงใน Array");
show(`db.courses.updateOne({ _id: "WEB302" }, { $push: { sections: { sec: 2, room: "LAB-3", seats: 40, day: "ศ." } } })`);
show(`db.courses.findOne({ _id: "WEB302" }, { sections: 1 })`);

step("4) Aggregation Pipeline: จำนวนที่นั่งรวมของแต่ละแผนก");
show(`db.courses.aggregate([
  { $unwind: "$sections" },
  { $group: { _id: "$dept", courses: { $addToSet: "$_id" }, total_seats: { $sum: "$sections.seats" } } },
  { $sort: { total_seats: -1 } }
])`);

step("5) Index: เพิ่มรีวิว 50,000 รายการ แล้วเทียบการค้นหาก่อน/หลังสร้าง Index");
const reviews = [];
for (let i = 1; i &lt;= 50000; i++) {
  reviews.push({ course: ["DB301", "WEB302", "ACC201", "ELE210"][i % 4], student: "67" + String(i % 8 + 1).padStart(2, "0"),
                 rating: (i * 7) % 5 + 1, comment: "รีวิวที่ " + i });
}
db.course_reviews.insertMany(reviews);
print("college&gt; db.course_reviews.countDocuments()  -&gt;  " + db.course_reviews.countDocuments());
function plan(label) {
  const e = db.course_reviews.find({ course: "DB301", rating: 5 }).explain("executionStats");
  const s = e.executionStats;
  let stage = e.queryPlanner.winningPlan;
  const stages = [];
  while (stage) { stages.push(stage.stage); stage = stage.inputStage; }
  print(label + "  plan=" + stages.join(" &lt;- ") + "  docsExamined=" + s.totalDocsExamined +
        "  keysExamined=" + s.totalKeysExamined + "  returned=" + s.nReturned);
}
print('college&gt; db.course_reviews.find({ course: "DB301", rating: 5 }).explain("executionStats")');
plan("ก่อนสร้าง Index:");
show(`db.course_reviews.createIndex({ course: 1, rating: 1 })`);
plan("หลังสร้าง Index:");

step("6) กำหนดกฎของเอกสาร (Schema Validation): MongoDB ยืดหยุ่น แต่บังคับกฎได้เมื่อต้องการ");
show(`db.runCommand({ collMod: "course_reviews", validator: { $jsonSchema: {
  required: ["course", "student", "rating"],
  properties: { rating: { bsonType: "number", minimum: 1, maximum: 5 } } } } })`);
try {
  print('college&gt; db.course_reviews.insertOne({ course: "DB301", student: "6701", rating: 9 })');
  db.course_reviews.insertOne({ course: "DB301", student: "6701", rating: 9 });
} catch (e) {
  print("MongoServerError: " + e.errmsg + " (code " + e.code + ")");
}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec mongo mongosh --quiet college /labs/04-mongo.js</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>===== 1) เพิ่มเอกสาร: แต่ละวิชามีโครงสร้างไม่เหมือนกัน (ไม่ต้องสร้างตารางก่อน) =====
college&gt; db.courses.insertMany([
  { _id: "DB301", name: "เทคโนโลยีการจัดการฐานข้อมูล", credit: 3, dept: "IT",
    teachers: ["อ.สมพร วิชาการ"], tags: ["sql", "nosql", "cloud"],
    sections: [ { sec: 1, room: "LAB-4", seats: 40, day: "จ." }, { sec: 2, room: "LAB-4", seats: 35, day: "พ." } ],
    software: { dbms: ["PostgreSQL 18", "MySQL 8.4", "MongoDB 8"], ide: "VS Code" } },
  { _id: "WEB302", name: "การพัฒนาเว็บ Front-End", credit: 3, dept: "IT",
    teachers: ["อ.สมพร วิชาการ", "อ.กานดา โค้ดดี"], tags: ["html", "css", "javascript"],
    sections: [ { sec: 1, room: "LAB-2", seats: 40, day: "อ." } ],
    prerequisite: "IT101" },
  { _id: "ACC201", name: "การบัญชีเบื้องต้น", credit: 2, dept: "ACC",
    teachers: ["อ.ประเสริฐ บัญชีดี"], tags: ["accounting"],
    sections: [ { sec: 1, room: "B-201", seats: 45, day: "พฤ." } ],
    textbook: { title: "บัญชีเบื้องต้น", isbn: "978-616-000-000-1" } },
  { _id: "ELE210", name: "วงจรไฟฟ้า", credit: 3, dept: "ELE",
    teachers: ["อ.วิทยา ไฟแรง"], tags: ["circuit", "lab"],
    sections: [ { sec: 1, room: "E-101", seats: 30, day: "ศ." } ],
    safety: { ppe: ["แว่นตานิรภัย", "ถุงมือ"], briefing_required: true } }
])
{"acknowledged":true,"insertedIds":{"0":"DB301","1":"WEB302","2":"ACC201","3":"ELE210"}}

===== 2) ค้นหาด้วยเงื่อนไขและเลือกบางฟิลด์ (Projection) =====
college&gt; db.courses.find({ dept: "IT", credit: 3 }, { name: 1, teachers: 1 })
{"_id":"DB301","name":"เทคโนโลยีการจัดการฐานข้อมูล","teachers":["อ.สมพร วิชาการ"]}
{"_id":"WEB302","name":"การพัฒนาเว็บ Front-End","teachers":["อ.สมพร วิชาการ","อ.กานดา โค้ดดี"]}
college&gt; db.courses.find({ tags: "nosql" }, { name: 1 })
{"_id":"DB301","name":"เทคโนโลยีการจัดการฐานข้อมูล"}
college&gt; db.courses.find({ "sections.room": "LAB-4" }, { name: 1, "sections.sec": 1 })
{"_id":"DB301","name":"เทคโนโลยีการจัดการฐานข้อมูล","sections":[{"sec":1},{"sec":2}]}
college&gt; db.courses.find({ safety: { $exists: true } }, { name: 1, safety: 1 })
{"_id":"ELE210","name":"วงจรไฟฟ้า","safety":{"ppe":["แว่นตานิรภัย","ถุงมือ"],"briefing_required":true}}

===== 3) แก้ไขเอกสาร: เพิ่มกลุ่มเรียนใหม่ลงใน Array =====
college&gt; db.courses.updateOne({ _id: "WEB302" }, { $push: { sections: { sec: 2, room: "LAB-3", seats: 40, day: "ศ." } } })
{"acknowledged":true,"insertedId":null,"matchedCount":1,"modifiedCount":1,"upsertedCount":0}
college&gt; db.courses.findOne({ _id: "WEB302" }, { sections: 1 })
{"_id":"WEB302","sections":[{"sec":1,"room":"LAB-2","seats":40,"day":"อ."},{"sec":2,"room":"LAB-3","seats":40,"day":"ศ."}]}

===== 4) Aggregation Pipeline: จำนวนที่นั่งรวมของแต่ละแผนก =====
college&gt; db.courses.aggregate([
  { $unwind: "$sections" },
  { $group: { _id: "$dept", courses: { $addToSet: "$_id" }, total_seats: { $sum: "$sections.seats" } } },
  { $sort: { total_seats: -1 } }
])
{"_id":"IT","courses":["WEB302","DB301"],"total_seats":155}
{"_id":"ACC","courses":["ACC201"],"total_seats":45}
{"_id":"ELE","courses":["ELE210"],"total_seats":30}

===== 5) Index: เพิ่มรีวิว 50,000 รายการ แล้วเทียบการค้นหาก่อน/หลังสร้าง Index =====
college&gt; db.course_reviews.countDocuments()  -&gt;  50000
college&gt; db.course_reviews.find({ course: "DB301", rating: 5 }).explain("executionStats")
ก่อนสร้าง Index:  plan=COLLSCAN  docsExamined=50000  keysExamined=0  returned=2500
college&gt; db.course_reviews.createIndex({ course: 1, rating: 1 })
course_1_rating_1
หลังสร้าง Index:  plan=FETCH &lt;- IXSCAN  docsExamined=2500  keysExamined=2500  returned=2500

===== 6) กำหนดกฎของเอกสาร (Schema Validation): MongoDB ยืดหยุ่น แต่บังคับกฎได้เมื่อต้องการ =====
college&gt; db.runCommand({ collMod: "course_reviews", validator: { $jsonSchema: {
  required: ["course", "student", "rating"],
  properties: { rating: { bsonType: "number", minimum: 1, maximum: 5 } } } } })
{"ok":1}
college&gt; db.course_reviews.insertOne({ course: "DB301", student: "6701", rating: 9 })
MongoServerError: Document failed validation (code 121)</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> (1) เอกสาร 4 รายการมีฟิลด์ต่างกัน (software, prerequisite, textbook, safety) โดยไม่ต้องสร้างตารางหรือแก้โครงสร้าง (2) ค้นด้วยค่าใน Array และเอกสารย่อยได้โดยตรง (3) ก่อนสร้าง Index MongoDB อ่านทุกเอกสาร 50,000 รายการ (COLLSCAN) หลังสร้างอ่านเฉพาะ 2,500 รายการที่ตรง (IXSCAN) เหมือนหลักการ Index ในหน่วยที่ 2 (4) Schema Validation ปฏิเสธคะแนน 9 ซึ่งเกินช่วง 1-5 (เทียบกับตัวอย่างที่ 3-7 ที่ทำแบบเดียวกันด้วย JSONB)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-pg">pgvector</span> Embedding จริง, Vector / Keyword / Hybrid Search และ RAG</strong>
                        <p>โปรแกรมโหลดโมเดล <code class="inline-code">paraphrase-multilingual-MiniLM-L12-v2</code> (รองรับภาษาไทย ทำงานบน CPU) ด้วยไลบรารี fastembed ตัดคำภาษาไทยด้วย PyThaiNLP แล้วเปรียบเทียบการค้นหา 3 วิธี:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/05-vector-search.py</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ขั้นตอนที่ 5: Vector Search และ Hybrid Search ด้วย pgvector สำหรับงาน AI (RAG)
# โมเดล Embedding: paraphrase-multilingual-MiniLM-L12-v2 (รองรับภาษาไทย, 384 มิติ, ทำงานบน CPU)
import json, time
import psycopg
from fastembed import TextEmbedding
from pythainlp.corpus import thai_stopwords
from pythainlp.tokenize import word_tokenize

pg = psycopg.connect("host=postgres dbname=college user=postgres password=lab1234", autocommit=True)
STOP = thai_stopwords()


def words(text):
    """ตัดคำภาษาไทย (ภาษาไทยไม่เว้นวรรคระหว่างคำ) แล้วตัดคำที่พบบ่อยแต่ไม่มีความหมายในการค้นหาออก"""
    return [w.lower() for w in word_tokenize(text, engine="newmm", keep_whitespace=False)
            if w.strip() and w not in STOP and any(ch.isalnum() for ch in w)]


print("===== 0) ตัดคำภาษาไทยก่อนทำ Full-Text Search =====")
print("word_tokenize('ไม่สบายในวันสอบต้องทำอย่างไร') -&gt;", word_tokenize("ไม่สบายในวันสอบต้องทำอย่างไร", engine="newmm"))
print("ตัดคำที่ไม่ใช้ค้นหา (Stopword) แล้ว -&gt;", words("ไม่สบายในวันสอบต้องทำอย่างไร"))
for cid, text in pg.execute("SELECT chunk_id, title || ' ' || body FROM kb_chunks").fetchall():
    pg.execute("UPDATE kb_chunks SET tokens = to_tsvector('simple', %s) WHERE chunk_id = %s", (" ".join(words(text)), cid))
pg.execute("CREATE INDEX IF NOT EXISTS kb_chunks_tokens ON kb_chunks USING gin (tokens)")
print("college=# SELECT tokens FROM kb_chunks WHERE chunk_id = 5;")
print("  ", pg.execute("SELECT tokens FROM kb_chunks WHERE chunk_id = 5").fetchone()[0])

print("\n===== 1) โหลดโมเดลและแปลงข้อความเป็น Embedding =====")
t = time.perf_counter()
model = TextEmbedding("sentence-transformers/paraphrase-multilingual-MiniLM-L12-v2")
print(f"โหลดโมเดล {time.perf_counter() - t:.1f} วินาที (ครั้งแรกต้องดาวน์โหลดประมาณ 220 MB)")
v = next(iter(model.embed(["ฐานข้อมูล"])))
print("embed('ฐานข้อมูล') -&gt;", len(v), "มิติ:", "[" + ", ".join(f"{x:.3f}" for x in v[:6]) + ", ...]")


def vec(text):
    return "[" + ",".join(f"{x:.6f}" for x in next(iter(model.embed([text])))) + "]"


rows = pg.execute("SELECT chunk_id, title || ': ' || body FROM kb_chunks ORDER BY chunk_id").fetchall()
t = time.perf_counter()
embs = list(model.embed([r[1] for r in rows]))
with pg.cursor() as cur:
    for (cid, _), e in zip(rows, embs):
        cur.execute("UPDATE kb_chunks SET embedding = %s WHERE chunk_id = %s",
                    ("[" + ",".join(f"{x:.6f}" for x in e) + "]", cid))
print(f"สร้าง Embedding ของคลังความรู้ {len(rows)} รายการ ใน {time.perf_counter() - t:.2f} วินาที")
print("college=# SELECT pg_column_size(embedding) FROM kb_chunks LIMIT 1; -&gt;",
      pg.execute("SELECT pg_column_size(embedding) FROM kb_chunks LIMIT 1").fetchone()[0], "bytes ต่อแถว")

print("\n===== 2) Index แบบ HNSW สำหรับค้นหาเวกเตอร์ที่ใกล้ที่สุด =====")
pg.execute("CREATE INDEX IF NOT EXISTS kb_chunks_hnsw ON kb_chunks USING hnsw (embedding vector_cosine_ops)")
print("college=# CREATE INDEX ON kb_chunks USING hnsw (embedding vector_cosine_ops);")
with pg.transaction():
    pg.execute("SET LOCAL enable_seqscan = off")   # ตารางเล็กมาก บังคับให้เห็นแผนที่ใช้ Index
    q = vec("ค่าเทอม")
    for (line,) in pg.execute("EXPLAIN SELECT chunk_id FROM kb_chunks ORDER BY embedding &lt;=&gt; %s::vector LIMIT 3", (q,)):
        print("   ", line.split("'[")[0] + ("'[0.177, 0.126, ...]'::vector)" if "'[" in line else ""))

VECTOR_SQL = """SELECT chunk_id, title, round((1 - (embedding &lt;=&gt; %s::vector))::numeric, 3) AS similarity
FROM kb_chunks ORDER BY embedding &lt;=&gt; %s::vector LIMIT 3"""
KEYWORD_SQL = """SELECT chunk_id, title, round(ts_rank(tokens, to_tsquery('simple', %s))::numeric, 3) AS score
FROM kb_chunks WHERE tokens @@ to_tsquery('simple', %s)
ORDER BY score DESC LIMIT 3"""
HYBRID_SQL = """WITH v AS (
  SELECT chunk_id, ROW_NUMBER() OVER (ORDER BY embedding &lt;=&gt; %(q)s::vector) AS r
  FROM kb_chunks ORDER BY embedding &lt;=&gt; %(q)s::vector LIMIT 10
), k AS (
  SELECT chunk_id, ROW_NUMBER() OVER (ORDER BY ts_rank(tokens, to_tsquery('simple', %(t)s)) DESC) AS r
  FROM kb_chunks WHERE tokens @@ to_tsquery('simple', %(t)s) LIMIT 10
)
SELECT c.chunk_id, c.title, v.r AS vector_rank, k.r AS keyword_rank,
       round((COALESCE(1.0 / (60 + v.r), 0) + COALESCE(1.0 / (60 + k.r), 0))::numeric, 4) AS rrf
FROM v FULL JOIN k USING (chunk_id) JOIN kb_chunks AS c USING (chunk_id)
ORDER BY rrf DESC LIMIT 3"""


def table(rows):
    for r in rows:
        print("    " + " | ".join("-" if x is None else str(x) for x in r))
    if not rows:
        print("    (ไม่พบ)")


questions = ["ถ้าจ่ายค่าเทอมไม่ทัน แบ่งจ่ายได้ไหม", "ไม่สบายในวันสอบต้องทำอย่างไร", "DB301"]
for i, text in enumerate(questions, 3):
    q, t = vec(text), " | ".join(dict.fromkeys(words(text)))
    print(f"\n===== {i}) คำถาม: \"{text}\"   (คำค้น: {t}) =====")
    print("  Vector Search (ความหมายใกล้เคียง):")
    table(pg.execute(VECTOR_SQL, (q, q)).fetchall())
    print("  Keyword Search (Full-Text: คำตรงกัน):")
    table(pg.execute(KEYWORD_SQL, (t, t)).fetchall())
    print("  Hybrid Search (รวมอันดับด้วย Reciprocal Rank Fusion):")
    table(pg.execute(HYBRID_SQL, {"q": q, "t": t}).fetchall())

print("\n===== 6) RAG: นำผลค้นหามาประกอบเป็น Prompt ให้โมเดลภาษา (LLM) ตอบ =====")
text = "ป่วยวันสอบปลายภาค ต้องส่งเอกสารอะไร ภายในกี่วัน"
q = vec(text)
ctx = pg.execute("SELECT title, body FROM kb_chunks ORDER BY embedding &lt;=&gt; %s::vector LIMIT 2", (q,)).fetchall()
prompt = "ตอบคำถามโดยใช้ข้อมูลอ้างอิงต่อไปนี้เท่านั้น ถ้าไม่มีข้อมูลให้ตอบว่าไม่ทราบ\n"
prompt += "".join(f"[{i}] {t}: {b}\n" for i, (t, b) in enumerate(ctx, 1))
prompt += f"คำถาม: {text}"
print(prompt)

# บันทึก Embedding ไว้ใช้ในหน้าบทเรียน (ตัวอย่าง Run SQL)
prepared = ["ถ้าจ่ายค่าเทอมไม่ทัน แบ่งจ่ายได้ไหม", "ไม่สบายในวันสอบต้องทำอย่างไร", "DB301",
            "ลืมรหัสผ่านเข้าระบบ", "อยากได้ทุนเรียน เกรดต้องเท่าไร", "ยืมหนังสือได้กี่เล่ม",
            "ป่วยวันสอบปลายภาค ต้องส่งเอกสารอะไร ภายในกี่วัน", "ต้องฝึกงานกี่ชั่วโมง"]
out = {"chunks": {cid: [vec(t), " ".join(words(t))] for cid, t in rows},
       "questions": [[t, vec(t), " ".join(words(t))] for t in prepared]}
json.dump(out, open("/out/embeddings.json", "w", encoding="utf-8"), ensure_ascii=False)</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec tools python -W ignore /labs/05-vector-search.py</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>===== 0) ตัดคำภาษาไทยก่อนทำ Full-Text Search =====
word_tokenize('ไม่สบายในวันสอบต้องทำอย่างไร') -&gt; ['ไม่', 'สบาย', 'ใน', 'วัน', 'สอบ', 'ต้อง', 'ทำ', 'อย่างไร']
ตัดคำที่ไม่ใช้ค้นหา (Stopword) แล้ว -&gt; ['สอบ', 'ทำ']
college=# SELECT tokens FROM kb_chunks WHERE chunk_id = 5;
   '3':14 '80':6 'ขาดสอบ':2 'ชดเชย':16 'นักศึกษา':3 'ปลาย':9 'ป่วย':10 'มีสิทธิ์':7 'ยื่น':12 'ร้อยละ':5 'สอบ':1,8,11,15 'เวลาเรียน':4 'ใบรับรองแพทย์':13

===== 1) โหลดโมเดลและแปลงข้อความเป็น Embedding =====
โหลดโมเดล 18.3 วินาที (ครั้งแรกต้องดาวน์โหลดประมาณ 220 MB)
embed('ฐานข้อมูล') -&gt; 384 มิติ: [-0.108, 0.003, -0.503, -0.098, 0.004, -0.044, ...]
สร้าง Embedding ของคลังความรู้ 16 รายการ ใน 0.27 วินาที
college=# SELECT pg_column_size(embedding) FROM kb_chunks LIMIT 1; -&gt; 1540 bytes ต่อแถว

===== 2) Index แบบ HNSW สำหรับค้นหาเวกเตอร์ที่ใกล้ที่สุด =====
college=# CREATE INDEX ON kb_chunks USING hnsw (embedding vector_cosine_ops);
    Limit  (cost=20.12..22.41 rows=3 width=12)
      -&gt;  Index Scan using kb_chunks_hnsw on kb_chunks  (cost=20.12..32.32 rows=16 width=12)
            Order By: (embedding &lt;=&gt; '[0.177, 0.126, ...]'::vector)

===== 3) คำถาม: "ถ้าจ่ายค่าเทอมไม่ทัน แบ่งจ่ายได้ไหม"   (คำค้น: จ่าย | ค่า | เทอม | แบ่ง | ไหม) =====
  Vector Search (ความหมายใกล้เคียง):
    15 | การพักการเรียน | 0.652
    3 | ค่าธรรมเนียมการศึกษา | 0.638
    5 | การสอบและการขาดสอบ | 0.534
  Keyword Search (Full-Text: คำตรงกัน):
    3 | ค่าธรรมเนียมการศึกษา | 0.052
  Hybrid Search (รวมอันดับด้วย Reciprocal Rank Fusion):
    3 | ค่าธรรมเนียมการศึกษา | 2 | 1 | 0.0325
    15 | การพักการเรียน | 1 | - | 0.0164
    5 | การสอบและการขาดสอบ | 3 | - | 0.0159

===== 4) คำถาม: "ไม่สบายในวันสอบต้องทำอย่างไร"   (คำค้น: สอบ | ทำ) =====
  Vector Search (ความหมายใกล้เคียง):
    5 | การสอบและการขาดสอบ | 0.491
    8 | การลาป่วยและลากิจ | 0.428
    11 | การแต่งกาย | 0.330
  Keyword Search (Full-Text: คำตรงกัน):
    5 | การสอบและการขาดสอบ | 0.043
  Hybrid Search (รวมอันดับด้วย Reciprocal Rank Fusion):
    5 | การสอบและการขาดสอบ | 1 | 1 | 0.0328
    8 | การลาป่วยและลากิจ | 2 | - | 0.0161
    11 | การแต่งกาย | 3 | - | 0.0159

===== 5) คำถาม: "DB301"   (คำค้น: db | 301) =====
  Vector Search (ความหมายใกล้เคียง):
    13 | รายวิชา DB301 | 0.735
    9 | เครือข่ายไร้สาย Wi-Fi | 0.225
    1 | การลงทะเบียนเรียน | 0.199
  Keyword Search (Full-Text: คำตรงกัน):
    13 | รายวิชา DB301 | 0.076
  Hybrid Search (รวมอันดับด้วย Reciprocal Rank Fusion):
    13 | รายวิชา DB301 | 1 | 1 | 0.0328
    9 | เครือข่ายไร้สาย Wi-Fi | 2 | - | 0.0161
    1 | การลงทะเบียนเรียน | 3 | - | 0.0159

===== 6) RAG: นำผลค้นหามาประกอบเป็น Prompt ให้โมเดลภาษา (LLM) ตอบ =====
ตอบคำถามโดยใช้ข้อมูลอ้างอิงต่อไปนี้เท่านั้น ถ้าไม่มีข้อมูลให้ตอบว่าไม่ทราบ
[1] การสอบและการขาดสอบ: นักศึกษาต้องมีเวลาเรียนไม่น้อยกว่าร้อยละ 80 จึงมีสิทธิ์สอบปลายภาค ผู้ที่ป่วยในวันสอบให้ยื่นใบรับรองแพทย์ภายใน 3 วันเพื่อขอสอบชดเชย
[2] การลาป่วยและลากิจ: นักศึกษาที่ป่วยหรือมีธุระจำเป็นให้ส่งใบลาผ่านครูที่ปรึกษาภายใน 3 วัน การลาไม่นับเป็นเวลาเรียนแต่ไม่ถือว่าขาดเรียน
คำถาม: ป่วยวันสอบปลายภาค ต้องส่งเอกสารอะไร ภายในกี่วัน</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> (1) ถ้าไม่ตัดคำ ประโยคภาษาไทยทั้งประโยคจะเป็น "คำ" เดียวและค้นหาไม่เจอเลย (2) คำถาม "ค่าเทอม" Vector Search ให้อันดับ 1 ผิด (การพักการเรียน) แต่ Keyword พบ "ค่าธรรมเนียมการศึกษา" Hybrid จึงแก้อันดับได้ถูกต้อง (3) "ไม่สบาย" ไม่มีในเอกสาร แต่ Vector เข้าใจว่าใกล้กับ "ป่วย" (4) Embedding 1 แถวใช้ 1,540 ไบต์ (384 × 4 ไบต์) ไฟล์ <code class="inline-code">out/embeddings.json</code> ที่ได้คือข้อมูลที่ใช้ในตัวอย่างที่ 9-13 ของหน้านี้ ขั้นต่อไปของ RAG คือส่ง Prompt ให้ LLM ตอบ (ต้องมี API Key หรือรันโมเดลเองด้วย Ollama)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-mysql">Kafka</span> Topic, Partition, Offset, Consumer Group และการเล่นซ้ำ</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/06-kafka.sh</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>#!/bin/bash
# ขั้นตอนที่ 6: Event Streaming ด้วย Apache Kafka — Topic, Partition, Offset และ Consumer Group
source /labs/common.sh
export PATH=$PATH:/opt/kafka/bin
B="--bootstrap-server kafka:9092"
# แสดงสถานะของ Consumer Group เฉพาะคอลัมน์สำคัญ
groups() {
  echo "\$ kafka-consumer-groups.sh $B --describe --group $1"
  kafka-consumer-groups.sh $B --describe --group "$1" 2&gt;/dev/null |
    awk 'NF { printf "%-18s %-10s %-15s %-15s %s\n", $2, $3, $4, $5, $6 }' |
    { read -r header; echo "$header"; sort -k2n; }
}
kafka-topics.sh $B --delete --topic enrollment-events &gt; /dev/null 2&gt;&amp;1; sleep 2

step "1) สร้าง Topic ที่แบ่งเป็น 3 Partition"
show "kafka-topics.sh $B --create --topic enrollment-events --partitions 3 --replication-factor 1"
show "kafka-topics.sh $B --describe --topic enrollment-events | cut -f2-4"

step "2) Producer ส่งเหตุการณ์ 6 รายการ (key = รหัสนักศึกษา, value = เหตุการณ์)"
cat &gt; /tmp/events.txt &lt;&lt;'EV'
6701|{"event":"enrolled","subject":"DB301"}
6702|{"event":"enrolled","subject":"DB301"}
6701|{"event":"score_updated","subject":"DB301","score":82}
6703|{"event":"enrolled","subject":"WEB302"}
6702|{"event":"score_updated","subject":"DB301","score":95}
6701|{"event":"dropped","subject":"DB301"}
EV
show "cat /tmp/events.txt"
show "kafka-console-producer.sh $B --topic enrollment-events --property parse.key=true --property key.separator='|' &lt; /tmp/events.txt"

step "3) Consumer กลุ่ม grade-service อ่านตั้งแต่ต้น (เรียงตาม Partition และ Offset)"
show "kafka-console-consumer.sh $B --topic enrollment-events --group grade-service --from-beginning --timeout-ms 8000 --property print.partition=true --property print.offset=true --property print.key=true 2&gt;/dev/null | sort"

step "4) Kafka จำตำแหน่งที่แต่ละกลุ่มอ่านถึง (Committed Offset) และจำนวนที่ค้าง (LAG)"
groups grade-service

step "5) ส่งเหตุการณ์เพิ่ม 2 รายการขณะที่ grade-service ไม่ได้ทำงาน -&gt; LAG เพิ่มขึ้น"
printf '6704|{"event":"enrolled","subject":"ACC201"}\n6704|{"event":"score_updated","subject":"ACC201","score":78}\n' &gt; /tmp/more.txt
show "kafka-console-producer.sh $B --topic enrollment-events --property parse.key=true --property key.separator='|' &lt; /tmp/more.txt"
groups grade-service
echo "(grade-service กลับมาทำงาน: อ่านต่อจากตำแหน่งเดิม ได้เฉพาะ 2 รายการที่ค้าง)"
show "kafka-console-consumer.sh $B --topic enrollment-events --group grade-service --timeout-ms 8000 --property print.key=true 2&gt;/dev/null"
groups grade-service

step "6) Consumer กลุ่มใหม่ (notification-service) ได้รับเหตุการณ์ทั้งหมดแยกจากกลุ่มอื่น"
show "kafka-console-consumer.sh $B --topic enrollment-events --group notification-service --from-beginning --timeout-ms 8000 2&gt;/dev/null | wc -l"

step "7) เล่นซ้ำ (Replay): ย้อน Offset ของ grade-service กลับไปต้น Topic"
show "kafka-consumer-groups.sh $B --group grade-service --topic enrollment-events --reset-offsets --to-earliest --execute &gt; /dev/null 2&gt;&amp;1"
groups grade-service</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec kafka bash /labs/06-kafka.sh</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>===== 1) สร้าง Topic ที่แบ่งเป็น 3 Partition =====
$ kafka-topics.sh --bootstrap-server kafka:9092 --create --topic enrollment-events --partitions 3 --replication-factor 1
Created topic enrollment-events.
$ kafka-topics.sh --bootstrap-server kafka:9092 --describe --topic enrollment-events | cut -f2-4
TopicId: HSouQYXvSiGKsgQAIqKC4Q	PartitionCount: 3	ReplicationFactor: 1
Topic: enrollment-events	Partition: 0	Leader: 1
Topic: enrollment-events	Partition: 1	Leader: 1
Topic: enrollment-events	Partition: 2	Leader: 1

===== 2) Producer ส่งเหตุการณ์ 6 รายการ (key = รหัสนักศึกษา, value = เหตุการณ์) =====
$ cat /tmp/events.txt
6701|{"event":"enrolled","subject":"DB301"}
6702|{"event":"enrolled","subject":"DB301"}
6701|{"event":"score_updated","subject":"DB301","score":82}
6703|{"event":"enrolled","subject":"WEB302"}
6702|{"event":"score_updated","subject":"DB301","score":95}
6701|{"event":"dropped","subject":"DB301"}
$ kafka-console-producer.sh --bootstrap-server kafka:9092 --topic enrollment-events --property parse.key=true --property key.separator='|' &lt; /tmp/events.txt

===== 3) Consumer กลุ่ม grade-service อ่านตั้งแต่ต้น (เรียงตาม Partition และ Offset) =====
$ kafka-console-consumer.sh --bootstrap-server kafka:9092 --topic enrollment-events --group grade-service --from-beginning --timeout-ms 8000 --property print.partition=true --property print.offset=true --property print.key=true 2&gt;/dev/null | sort
Partition:0	Offset:0	6703	{"event":"enrolled","subject":"WEB302"}
Partition:1	Offset:0	6701	{"event":"enrolled","subject":"DB301"}
Partition:1	Offset:1	6702	{"event":"enrolled","subject":"DB301"}
Partition:1	Offset:2	6701	{"event":"score_updated","subject":"DB301","score":82}
Partition:1	Offset:3	6702	{"event":"score_updated","subject":"DB301","score":95}
Partition:1	Offset:4	6701	{"event":"dropped","subject":"DB301"}

===== 4) Kafka จำตำแหน่งที่แต่ละกลุ่มอ่านถึง (Committed Offset) และจำนวนที่ค้าง (LAG) =====
$ kafka-consumer-groups.sh --bootstrap-server kafka:9092 --describe --group grade-service
TOPIC              PARTITION  CURRENT-OFFSET  LOG-END-OFFSET  LAG
enrollment-events  0          1               1               0
enrollment-events  1          5               5               0
enrollment-events  2          0               0               0

===== 5) ส่งเหตุการณ์เพิ่ม 2 รายการขณะที่ grade-service ไม่ได้ทำงาน -&gt; LAG เพิ่มขึ้น =====
$ kafka-console-producer.sh --bootstrap-server kafka:9092 --topic enrollment-events --property parse.key=true --property key.separator='|' &lt; /tmp/more.txt
$ kafka-consumer-groups.sh --bootstrap-server kafka:9092 --describe --group grade-service
TOPIC              PARTITION  CURRENT-OFFSET  LOG-END-OFFSET  LAG
enrollment-events  0          1               3               2
enrollment-events  1          5               5               0
enrollment-events  2          0               0               0
(grade-service กลับมาทำงาน: อ่านต่อจากตำแหน่งเดิม ได้เฉพาะ 2 รายการที่ค้าง)
$ kafka-console-consumer.sh --bootstrap-server kafka:9092 --topic enrollment-events --group grade-service --timeout-ms 8000 --property print.key=true 2&gt;/dev/null
6704	{"event":"enrolled","subject":"ACC201"}
6704	{"event":"score_updated","subject":"ACC201","score":78}
$ kafka-consumer-groups.sh --bootstrap-server kafka:9092 --describe --group grade-service
TOPIC              PARTITION  CURRENT-OFFSET  LOG-END-OFFSET  LAG
enrollment-events  0          3               3               0
enrollment-events  1          5               5               0
enrollment-events  2          0               0               0

===== 6) Consumer กลุ่มใหม่ (notification-service) ได้รับเหตุการณ์ทั้งหมดแยกจากกลุ่มอื่น =====
$ kafka-console-consumer.sh --bootstrap-server kafka:9092 --topic enrollment-events --group notification-service --from-beginning --timeout-ms 8000 2&gt;/dev/null | wc -l
8

===== 7) เล่นซ้ำ (Replay): ย้อน Offset ของ grade-service กลับไปต้น Topic =====
$ kafka-consumer-groups.sh --bootstrap-server kafka:9092 --group grade-service --topic enrollment-events --reset-offsets --to-earliest --execute &gt; /dev/null 2&gt;&amp;1
$ kafka-consumer-groups.sh --bootstrap-server kafka:9092 --describe --group grade-service
TOPIC              PARTITION  CURRENT-OFFSET  LOG-END-OFFSET  LAG
enrollment-events  0          0               3               3
enrollment-events  1          0               5               5
enrollment-events  2          0               0               0</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> (1) เหตุการณ์ของ 6701 และ 6702 อยู่ Partition 1 ทั้งหมด ส่วน 6703 อยู่ Partition 0 เพราะ Kafka เลือก Partition จาก hash ของ key ลำดับเหตุการณ์ของนักศึกษาแต่ละคนจึงถูกต้องเสมอ (2) ระหว่างที่ grade-service หยุด LAG ของ Partition 0 เป็น 2 เมื่อกลับมาได้เฉพาะ 2 รายการที่ค้าง ไม่ได้ซ้ำของเดิม (3) notification-service ได้ครบ 8 รายการโดยไม่กระทบกลุ่มอื่น (4) ย้อน Offset แล้ว LAG กลับเป็น 8 อ่านใหม่ได้ทั้งหมด ซึ่ง Message Queue ทั่วไปทำไม่ได้</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-pg">CDC</span> Debezium: PostgreSQL → Kafka → Redis + MongoDB อัตโนมัติ</strong>
                        <p>ลงทะเบียน Connector ที่ Kafka Connect (ไฟล์ <code class="inline-code">labs/college-cdc.json</code>) ให้อ่าน WAL ของตาราง students และ enrollments:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/college-cdc.json</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>{
  "name": "college-cdc",
  "config": {
    "connector.class": "io.debezium.connector.postgresql.PostgresConnector",
    "plugin.name": "pgoutput",
    "database.hostname": "postgres",
    "database.port": "5432",
    "database.user": "postgres",
    "database.password": "lab1234",
    "database.dbname": "college",
    "topic.prefix": "college",
    "table.include.list": "public.students,public.enrollments",
    "slot.name": "debezium_college",
    "decimal.handling.mode": "string",
    "publication.autocreate.mode": "filtered",
    "key.converter": "org.apache.kafka.connect.json.JsonConverter",
    "key.converter.schemas.enable": "false",
    "value.converter": "org.apache.kafka.connect.json.JsonConverter",
    "value.converter.schemas.enable": "false"
  }
}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec connect bash /labs/07-cdc-setup.sh</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output ของ 07-cdc-setup.sh</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>===== 1) Plugin ที่ Kafka Connect มี =====
$ curl -s localhost:8083/connector-plugins | grep -o '"class":"[^"]*Postgres[^"]*"'
"class":"io.debezium.connector.postgresql.PostgresConnector"

===== 2) ลงทะเบียน Connector (ไฟล์ labs/college-cdc.json) =====
$ curl -s -X POST -H 'Content-Type: application/json' --data @/labs/college-cdc.json localhost:8083/connectors | head -c 160; echo
{"name":"college-cdc","config":{"connector.class":"io.debezium.connector.postgresql.PostgresConnector","plugin.name":"pgoutput","database.hostname":"postgres","

===== 3) ตรวจสถานะ =====
$ curl -s localhost:8083/connectors/college-cdc/status
{"name":"college-cdc","connector":{"state":"RUNNING","worker_id":"192.168.144.8:8083","version":"3.3.2.Final"},"tasks":[{"id":0,"state":"RUNNING","worker_id":"192.168.144.8:8083","version":"3.3.2.Final"}],"type":"source"}</pre>
</div>
                        <p>โปรแกรมซิงก์รับเหตุการณ์จาก Kafka แล้ว <strong>ลบ Cache ใน Redis</strong> และ <strong>ปรับ Read Model ใน MongoDB</strong> โดยโปรแกรมทะเบียนที่แก้ข้อมูลใน PostgreSQL ไม่รู้จักทั้งสองระบบเลย:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/07-cdc-sync.py</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ขั้นตอนที่ 7 (ส่วนที่ 2): รับเหตุการณ์ CDC จาก Kafka แล้วซิงก์ไปยัง Redis (ลบ Cache) และ MongoDB (Read Model)
import json, time
import psycopg, redis
from pymongo import MongoClient
from confluent_kafka import Consumer

pg = psycopg.connect("host=postgres dbname=college user=postgres password=lab1234", autocommit=True)
r = redis.Redis(host="redis", decode_responses=True)
mdb = MongoClient("mongodb://mongo:27017").college
summary = mdb.student_summary
summary.drop()
# ให้ WAL เก็บค่าเดิมทุกคอลัมน์ (ปกติเก็บเฉพาะ Primary Key) เหตุการณ์ UPDATE / DELETE จึงมีค่า before ครบ
for t in ["students", "enrollments"]:
    pg.execute(f"ALTER TABLE {t} REPLICA IDENTITY FULL")

c = Consumer({"bootstrap.servers": "kafka:9092", "group.id": "cdc-sync", "auto.offset.reset": "earliest"})
c.subscribe(["college.public.students", "college.public.enrollments"])
OPS = {"r": "snapshot", "c": "INSERT", "u": "UPDATE", "d": "DELETE"}


def apply(topic, ev):
    """นำเหตุการณ์หนึ่งรายการไปปรับ Read Model ใน MongoDB และลบ Cache ใน Redis"""
    row = ev["after"] or ev["before"]
    sid = row["student_id"]
    if topic.endswith("students"):
        if ev["op"] == "d":
            summary.delete_one({"_id": sid})
        else:
            summary.update_one({"_id": sid}, {"$set": {"name": row["first_name"] + " " + row["last_name"],
                                                      "gpa": row["gpa"], "status": row["status"]}}, upsert=True)
    else:
        key = {"subject": row["subject_id"], "semester": row["semester"]}
        summary.update_one({"_id": sid}, {"$pull": {"enrollments": key}}, upsert=True)
        if ev["op"] != "d":
            summary.update_one({"_id": sid}, {"$push": {"enrollments": {**key, "score": row["score"]}}})
    r.delete(f"report:{sid}")


def drain(idle=6.0, verbose=False):
    counts, last = {}, time.time()
    while time.time() - last &lt; idle:
        m = c.poll(0.5)
        if m is None or m.error() or m.value() is None:
            continue
        last = time.time()
        ev = json.loads(m.value())
        k = (m.topic().split(".")[-1], OPS[ev["op"]])
        counts[k] = counts.get(k, 0) + 1
        if verbose:
            lag = time.time() * 1000 - ev["source"]["ts_ms"]
            b, a = ev["before"], ev["after"]
            diff = {f: f"{b[f]} -&gt; {a[f]}" for f in a if b and b.get(f) != a[f]} if (a and b) else (a or b)
            print(f"  [{m.topic()} p{m.partition()} off{m.offset()}] {OPS[ev['op']]:6} lsn={ev['source']['lsn']} "
                  f"(ถึงใน {lag:.0f} ms) {json.dumps(diff, ensure_ascii=False, default=str)}")
        apply(m.topic(), ev)
    return counts


print("===== 1) อ่าน Snapshot เริ่มต้น (Debezium อ่านข้อมูลเดิมทั้งตารางก่อน แล้วจึงตาม WAL) =====")
for k, n in sorted(drain().items()):
    print(f"  {k[0]:12} {k[1]:8} {n} เหตุการณ์")
print("mongo&gt; db.student_summary.findOne({_id: '6701'})")
print("  ", summary.find_one({"_id": "6701"}))

print("\n===== 2) โปรแกรมทะเบียนแก้ข้อมูลใน PostgreSQL ตามปกติ (ไม่รู้จัก Redis / MongoDB เลย) =====")
r.set("report:6701", '{"gpa":"3.45"}')
r.set("report:6703", '{"gpa":"2.15"}')
print("redis&gt; KEYS report:*  -&gt;", sorted(r.keys("report:*")))
sqls = ["UPDATE students SET gpa = 3.52 WHERE student_id = '6701'",
        "INSERT INTO enrollments VALUES ('6701', 'ACC201', '1/2569', 74)",
        "UPDATE enrollments SET score = 58 WHERE student_id = '6703' AND subject_id = 'DB301'",
        "DELETE FROM enrollments WHERE student_id = '6705' AND subject_id = 'ACC201'"]
for s in sqls:
    pg.execute(s)
    print("college=#", s + ";")

print("\n===== 3) เหตุการณ์ที่ได้รับจาก Kafka และนำไปซิงก์ =====")
drain(verbose=True)

print("\n===== 4) ผลลัพธ์ในระบบปลายทาง =====")
print("redis&gt; KEYS report:*  -&gt;", sorted(r.keys("report:*")), " (Cache ของ 6701 และ 6703 ถูกลบ)")
for sid in ["6701", "6703", "6705"]:
    print(f"mongo&gt; db.student_summary.findOne({{_id: '{sid}'}})")
    print("  ", summary.find_one({"_id": sid}))

print("\n===== 5) ฝั่ง PostgreSQL: Replication Slot ที่ Debezium ใช้ =====")
for row in pg.execute("SELECT slot_name, plugin, active, confirmed_flush_lsn FROM pg_replication_slots"):
    print("  ", row)
for row in pg.execute("SELECT pubname, tablename FROM pg_publication_tables ORDER BY tablename"):
    print("  ", row)
c.close()</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec tools python /labs/07-cdc-sync.py</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output ของ 07-cdc-sync.py</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>===== 1) อ่าน Snapshot เริ่มต้น (Debezium อ่านข้อมูลเดิมทั้งตารางก่อน แล้วจึงตาม WAL) =====
  enrollments  snapshot 12 เหตุการณ์
  students     snapshot 8 เหตุการณ์
mongo&gt; db.student_summary.findOne({_id: '6701'})
   {'_id': '6701', 'gpa': '3.45', 'name': 'สมชาย ใจดี', 'status': 'กำลังศึกษา', 'enrollments': [{'subject': 'DB301', 'semester': '1/2569', 'score': 82}, {'subject': 'WEB302', 'semester': '1/2569', 'score': 75}]}

===== 2) โปรแกรมทะเบียนแก้ข้อมูลใน PostgreSQL ตามปกติ (ไม่รู้จัก Redis / MongoDB เลย) =====
redis&gt; KEYS report:*  -&gt; ['report:6701', 'report:6703']
college=# UPDATE students SET gpa = 3.52 WHERE student_id = '6701';
college=# INSERT INTO enrollments VALUES ('6701', 'ACC201', '1/2569', 74);
college=# UPDATE enrollments SET score = 58 WHERE student_id = '6703' AND subject_id = 'DB301';
college=# DELETE FROM enrollments WHERE student_id = '6705' AND subject_id = 'ACC201';

===== 3) เหตุการณ์ที่ได้รับจาก Kafka และนำไปซิงก์ =====
  [college.public.enrollments p2 off4] INSERT lsn=115641704 (ถึงใน 565 ms) {"student_id": "6701", "subject_id": "ACC201", "semester": "1/2569", "score": 74}
  [college.public.enrollments p0 off5] UPDATE lsn=115642024 (ถึงใน 566 ms) {"score": "48 -&gt; 58"}
  [college.public.enrollments p0 off6] DELETE lsn=115642192 (ถึงใน 569 ms) {"student_id": "6705", "subject_id": "ACC201", "semester": "1/2569", "score": 40}
  [college.public.students p1 off3] UPDATE lsn=115641368 (ถึงใน 580 ms) {"gpa": "3.45 -&gt; 3.52"}

===== 4) ผลลัพธ์ในระบบปลายทาง =====
redis&gt; KEYS report:*  -&gt; []  (Cache ของ 6701 และ 6703 ถูกลบ)
mongo&gt; db.student_summary.findOne({_id: '6701'})
   {'_id': '6701', 'gpa': '3.52', 'name': 'สมชาย ใจดี', 'status': 'กำลังศึกษา', 'enrollments': [{'subject': 'DB301', 'semester': '1/2569', 'score': 82}, {'subject': 'WEB302', 'semester': '1/2569', 'score': 75}, {'subject': 'ACC201', 'semester': '1/2569', 'score': 74}]}
mongo&gt; db.student_summary.findOne({_id: '6703'})
   {'_id': '6703', 'gpa': '2.15', 'name': 'สมศักดิ์ ตั้งใจ', 'status': 'กำลังศึกษา', 'enrollments': [{'subject': 'WEB302', 'semester': '1/2569', 'score': 55}, {'subject': 'DB301', 'semester': '1/2569', 'score': 58}]}
mongo&gt; db.student_summary.findOne({_id: '6705'})
   {'_id': '6705', 'gpa': '1.85', 'name': 'ปิติ ชูใจ', 'status': 'พักการเรียน', 'enrollments': []}

===== 5) ฝั่ง PostgreSQL: Replication Slot ที่ Debezium ใช้ =====
   ('debezium_college', 'pgoutput', True, '0/6E48848')
   ('dbz_publication', 'enrollments')
   ('dbz_publication', 'students')</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> (1) Debezium อ่านข้อมูลเดิมทั้งตาราง (Snapshot) ก่อน แล้วจึงตาม WAL จึงสร้าง Read Model ใน MongoDB ได้ครบตั้งแต่แรก (2) ทุก INSERT, UPDATE, DELETE ถึง Kafka ภายในประมาณ 0.4 วินาที พร้อมค่าก่อน/หลัง (ต้องตั้ง REPLICA IDENTITY FULL) และตำแหน่ง WAL (lsn) (3) Cache ของ 6701 และ 6703 ถูกลบอัตโนมัติ (4) Debezium สร้าง Replication Slot และ Publication ใน PostgreSQL ถ้าหยุด Debezium นาน Slot จะกัก WAL ไว้จนดิสก์เต็ม (หน่วยที่ 7) ต้องเฝ้าระวังเสมอ</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong><span class="lab-tag t-php">DuckDB</span> Data Lake และ Lakehouse: Parquet บน Object Storage, OLAP และ DuckLake</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">labs/08-lakehouse.py</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ขั้นตอนที่ 8: Data Lake / Lakehouse ด้วย DuckDB + Parquet บน Object Storage แบบ S3 (SeaweedFS)
#   ส่วน A: คัดลอกข้อมูลจากฐานข้อมูล OLTP (PostgreSQL) ไปเป็นไฟล์ Parquet แบ่งตามเดือน แล้ววิเคราะห์ (OLAP)
#   ส่วน B: DuckLake = Open Table Format: ตารางบน Object Storage ที่มี Transaction, Snapshot และ Time Travel
import time
import duckdb

con = duckdb.connect()
for ext in ["httpfs", "postgres", "ducklake"]:
    con.install_extension(ext)
    con.load_extension(ext)
con.execute("""CREATE SECRET minio (TYPE s3, KEY_ID 'lab', SECRET 'lab12345', ENDPOINT 's3:9000',
               URL_STYLE 'path', USE_SSL false, REGION 'us-east-1')""")
con.execute("ATTACH 'host=postgres dbname=college user=postgres password=lab1234' AS pg (TYPE postgres, READ_ONLY)")


def sql(q, show=True):
    print("D " + q.strip())
    t = time.perf_counter()
    res = con.sql(q)
    if res is not None and show:
        res.show(max_width=150)
    elif res is not None:
        res.fetchall()
    print(f"  ({(time.perf_counter() - t) * 1000:.0f} ms)")


print("===== 1) คัดลอก access_log 500,000 แถวจาก PostgreSQL ไปไว้ใน Bucket lake (แบบ CSV และ Parquet) =====")
sql("COPY (SELECT * FROM pg.public.access_log) TO 's3://lake/raw/access_log.csv' (HEADER)", show=False)
sql("""COPY (SELECT *, strftime(visited_at, '%Y-%m') AS month FROM pg.public.access_log)
TO 's3://lake/bronze/access_log' (FORMAT parquet, PARTITION_BY (month), OVERWRITE_OR_IGNORE)""", show=False)

print("\n===== 2) ขนาดไฟล์: CSV (เก็บทีละแถว) เทียบกับ Parquet (เก็บทีละคอลัมน์ + บีบอัด) =====")
sql("""SELECT CASE WHEN filename LIKE '%.csv' THEN 'CSV' ELSE 'Parquet' END AS format,
       COUNT(*) AS files, format_bytes(SUM(size)::BIGINT) AS total_size
FROM read_blob('s3://lake/**') WHERE filename NOT LIKE '%/gold/%' GROUP BY 1 ORDER BY 1""")
sql("SELECT file FROM glob('s3://lake/bronze/access_log/*/*.parquet') ORDER BY file LIMIT 3")

print("\n===== 3) วิเคราะห์ข้อมูล (OLAP) จากไฟล์บน Object Storage โดยตรง =====")
sql("""SELECT month, device, COUNT(*) AS visits
FROM read_parquet('s3://lake/bronze/access_log/*/*.parquet', hive_partitioning = true)
WHERE month BETWEEN '2026-06' AND '2026-08'
GROUP BY ALL ORDER BY month, visits DESC""")
sql("""SELECT COUNT(*) AS visits FROM read_csv('s3://lake/raw/access_log.csv') WHERE page = '/payment'""")
sql("""SELECT COUNT(*) AS visits FROM read_parquet('s3://lake/bronze/access_log/*/*.parquet') WHERE page = '/payment'""")
q = """EXPLAIN ANALYZE SELECT COUNT(*) FROM read_parquet('s3://lake/bronze/access_log/*/*.parquet',
                hive_partitioning = true) WHERE month = '2026-07'"""
print("D " + q)
plan = con.sql(q).fetchall()[0][1]
for line in plan.splitlines():
    text = line.strip("│└┌┐┘─ ").strip()
    if any(k in text for k in ("Total Time", "Scanning Files", "Total Files Read")):
        print("  " + text)

print("\n===== 4) DuckLake: Catalog เก็บใน PostgreSQL, ข้อมูลเป็น Parquet บน Object Storage =====")
con.execute("DETACH pg")
import psycopg  # noqa: E402
with psycopg.connect("host=postgres dbname=postgres user=postgres password=lab1234", autocommit=True) as p:
    p.execute("DROP DATABASE IF EXISTS lake_catalog WITH (FORCE)")
    p.execute("CREATE DATABASE lake_catalog")
sql("""ATTACH 'ducklake:postgres:host=postgres dbname=lake_catalog user=postgres password=lab1234' AS lake
(DATA_PATH 's3://lake/gold/')""", show=False)
sql("""CREATE TABLE lake.monthly_visits AS
SELECT month, COUNT(*) AS visits FROM read_parquet('s3://lake/bronze/access_log/*/*.parquet', hive_partitioning = true)
GROUP BY month""", show=False)
sql("UPDATE lake.monthly_visits SET visits = 0 WHERE month = '2026-06'", show=False)
sql("SELECT * FROM lake.monthly_visits ORDER BY month LIMIT 3")

print("\n===== 5) Snapshot และ Time Travel: ย้อนดูข้อมูลก่อน UPDATE =====")
sql("SELECT snapshot_id, changes FROM lake.snapshots() ORDER BY snapshot_id")
sql("SELECT * FROM lake.monthly_visits AT (VERSION =&gt; 1) ORDER BY month LIMIT 3")
sql("SELECT filename AS path, format_bytes(size::BIGINT) AS size FROM read_blob('s3://lake/gold/**') ORDER BY filename")

print("\n===== 6) Catalog ของ DuckLake คือตารางธรรมดาใน PostgreSQL (เก็บรายชื่อไฟล์, Snapshot, Schema) =====")
with psycopg.connect("host=postgres dbname=lake_catalog user=postgres password=lab1234") as p:
    names = [r[0] for r in p.execute("""SELECT table_name FROM information_schema.tables
                                        WHERE table_name LIKE 'ducklake%' ORDER BY 1""")]
    print(f"lake_catalog=# \\dt  -&gt;  {len(names)} ตาราง เช่น", ", ".join(names[:6]))
    for row in p.execute("SELECT snapshot_id, snapshot_time::timestamp(0)::text FROM ducklake_snapshot ORDER BY 1"):
        print("  ", row)</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec tools python /labs/08-lakehouse.py</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>===== 1) คัดลอก access_log 500,000 แถวจาก PostgreSQL ไปไว้ใน Bucket lake (แบบ CSV และ Parquet) =====
D COPY (SELECT * FROM pg.public.access_log) TO 's3://lake/raw/access_log.csv' (HEADER)
  (623 ms)
D COPY (SELECT *, strftime(visited_at, '%Y-%m') AS month FROM pg.public.access_log)
TO 's3://lake/bronze/access_log' (FORMAT parquet, PARTITION_BY (month), OVERWRITE_OR_IGNORE)
  (310 ms)

===== 2) ขนาดไฟล์: CSV (เก็บทีละแถว) เทียบกับ Parquet (เก็บทีละคอลัมน์ + บีบอัด) =====
D SELECT CASE WHEN filename LIKE '%.csv' THEN 'CSV' ELSE 'Parquet' END AS format,
       COUNT(*) AS files, format_bytes(SUM(size)::BIGINT) AS total_size
FROM read_blob('s3://lake/**') WHERE filename NOT LIKE '%/gold/%' GROUP BY 1 ORDER BY 1
┌─────────┬───────┬────────────┐
│ format  │ files │ total_size │
│ varchar │ int64 │  varchar   │
├─────────┼───────┼────────────┤
│ CSV     │     1 │ 23.1 MiB   │
│ Parquet │     6 │ 5.3 MiB    │
└─────────┴───────┴────────────┘

  (13 ms)
D SELECT file FROM glob('s3://lake/bronze/access_log/*/*.parquet') ORDER BY file LIMIT 3
┌──────────────────────────────────────────────────────────┐
│                           file                           │
│                         varchar                          │
├──────────────────────────────────────────────────────────┤
│ s3://lake/bronze/access_log/month=2026-06/data_0.parquet │
│ s3://lake/bronze/access_log/month=2026-07/data_0.parquet │
│ s3://lake/bronze/access_log/month=2026-08/data_0.parquet │
└──────────────────────────────────────────────────────────┘

  (7 ms)

===== 3) วิเคราะห์ข้อมูล (OLAP) จากไฟล์บน Object Storage โดยตรง =====
D SELECT month, device, COUNT(*) AS visits
FROM read_parquet('s3://lake/bronze/access_log/*/*.parquet', hive_partitioning = true)
WHERE month BETWEEN '2026-06' AND '2026-08'
GROUP BY ALL ORDER BY month, visits DESC
┌─────────┬─────────┬────────┐
│  month  │ device  │ visits │
│ varchar │ varchar │ int64  │
├─────────┼─────────┼────────┤
│ 2026-06 │ mobile  │  41734 │
│ 2026-06 │ tablet  │  20867 │
│ 2026-06 │ desktop │  20865 │
│ 2026-07 │ mobile  │  43127 │
│ 2026-07 │ desktop │  21562 │
│ 2026-07 │ tablet  │  21558 │
│ 2026-08 │ mobile  │  43121 │
│ 2026-08 │ desktop │  21563 │
│ 2026-08 │ tablet  │  21563 │
└─────────┴─────────┴────────┘

  (19 ms)
D SELECT COUNT(*) AS visits FROM read_csv('s3://lake/raw/access_log.csv') WHERE page = '/payment'
┌────────┐
│ visits │
│ int64  │
├────────┤
│  62496 │
└────────┘

  (245 ms)
D SELECT COUNT(*) AS visits FROM read_parquet('s3://lake/bronze/access_log/*/*.parquet') WHERE page = '/payment'
┌────────┐
│ visits │
│ int64  │
├────────┤
│  62496 │
└────────┘

  (15 ms)
D EXPLAIN ANALYZE SELECT COUNT(*) FROM read_parquet('s3://lake/bronze/access_log/*/*.parquet',
                hive_partitioning = true) WHERE month = '2026-07'
  Total Time: 0.0045s
  Scanning Files: 1/6
  Total Files Read: 1

===== 4) DuckLake: Catalog เก็บใน PostgreSQL, ข้อมูลเป็น Parquet บน Object Storage =====
D ATTACH 'ducklake:postgres:host=postgres dbname=lake_catalog user=postgres password=lab1234' AS lake
(DATA_PATH 's3://lake/gold/')
  (102 ms)
D CREATE TABLE lake.monthly_visits AS
SELECT month, COUNT(*) AS visits FROM read_parquet('s3://lake/bronze/access_log/*/*.parquet', hive_partitioning = true)
GROUP BY month
  (32 ms)
D UPDATE lake.monthly_visits SET visits = 0 WHERE month = '2026-06'
  (61 ms)
D SELECT * FROM lake.monthly_visits ORDER BY month LIMIT 3
┌─────────┬────────┐
│  month  │ visits │
│ varchar │ int64  │
├─────────┼────────┤
│ 2026-06 │      0 │
│ 2026-07 │  86247 │
│ 2026-08 │  86247 │
└─────────┴────────┘

  (24 ms)

===== 5) Snapshot และ Time Travel: ย้อนดูข้อมูลก่อน UPDATE =====
D SELECT snapshot_id, changes FROM lake.snapshots() ORDER BY snapshot_id
┌─────────────┬──────────────────────────────────────────────────────────────────┐
│ snapshot_id │                             changes                              │
│    int64    │                     map(varchar, varchar[])                      │
├─────────────┼──────────────────────────────────────────────────────────────────┤
│           0 │ {schemas_created=[main]}                                         │
│           1 │ {tables_created=[main.monthly_visits], tables_inserted_into=[1]} │
│           2 │ {tables_inserted_into=[1], tables_deleted_from=[1]}              │
└─────────────┴──────────────────────────────────────────────────────────────────┘

  (11 ms)
D SELECT * FROM lake.monthly_visits AT (VERSION =&gt; 1) ORDER BY month LIMIT 3
┌─────────┬────────┐
│  month  │ visits │
│ varchar │ int64  │
├─────────┼────────┤
│ 2026-06 │  83466 │
│ 2026-07 │  86247 │
│ 2026-08 │  86247 │
└─────────┴────────┘

  (12 ms)
D SELECT filename AS path, format_bytes(size::BIGINT) AS size FROM read_blob('s3://lake/gold/**') ORDER BY filename
┌─────────────────────────────────────────────────────────────────────────────────────────────────┬───────────┐
│                                              path                                               │   size    │
│                                             varchar                                             │  varchar  │
├─────────────────────────────────────────────────────────────────────────────────────────────────┼───────────┤
│ s3://lake/gold/main/monthly_visits/ducklake-01a25a5f-fe4e-7279-bcb9-1ab0f6f8446b.parquet        │ 399 bytes │
│ s3://lake/gold/main/monthly_visits/ducklake-01a25a5f-fe8a-7c5d-8698-c8e3cba2facb.parquet        │ 511 bytes │
│ s3://lake/gold/main/monthly_visits/ducklake-01a25a5f-fe8f-7530-8bbb-a9ce29c7cc82-delete.parquet │ 764 bytes │
└─────────────────────────────────────────────────────────────────────────────────────────────────┴───────────┘

  (7 ms)

===== 6) Catalog ของ DuckLake คือตารางธรรมดาใน PostgreSQL (เก็บรายชื่อไฟล์, Snapshot, Schema) =====
lake_catalog=# \dt  -&gt;  22 ตาราง เช่น ducklake_column, ducklake_column_mapping, ducklake_column_tag, ducklake_data_file, ducklake_delete_file, ducklake_file_column_stats
   (0, '2026-12-09 17:36:10')
   (1, '2026-12-09 17:36:10')
   (2, '2026-12-09 17:36:10')</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> (1) ข้อมูล 500,000 แถวเป็น CSV 23.1 MiB แต่ Parquet แบ่งตามเดือน 6 ไฟล์รวม 5.3 MiB (2) DuckDB อ่านไฟล์บน Object Storage โดยตรงโดยไม่ต้องโหลดเข้าฐานข้อมูล นับ /payment จาก Parquet 16 ms จาก CSV 274 ms เพราะอ่านเฉพาะคอลัมน์ page (3) กรองเดือนเดียวอ่านเพียง 1 จาก 6 ไฟล์ (4) DuckLake เป็น Open Table Format: ข้อมูลเป็น Parquet บน S3, Catalog เป็นตารางธรรมดาใน PostgreSQL ทุกการแก้ไขสร้าง Snapshot ใหม่ (UPDATE สร้างไฟล์ใหม่ + ไฟล์บอกแถวที่ลบ ไม่แก้ไฟล์เดิม) จึงย้อนดูข้อมูลก่อนแก้ได้ (Time Travel) หลักการเดียวกับ Apache Iceberg และ Delta Lake</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 9</div>
                    <div class="step-detail">
                        <strong>วัดต้นทุนทรัพยากรของแต่ละระบบ สรุปผล และปิดห้องปฏิบัติการ</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker stats --no-stream --format "table {{.Name}}\t{{.CPUPerc}}\t{{.MemUsage}}\t{{.NetIO}}\t{{.BlockIO}}"
docker system df -v | Select-String "VOLUME NAME|modern-lab_"
docker compose exec kafka du -sh /var/lib/kafka/data
docker compose exec kafka du -sh --apparent-size /var/lib/kafka/data</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output: RAM และ CPU ของแต่ละเครื่อง</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>NAME              CPU %     MEM USAGE / LIMIT     NET I/O           BLOCK I/O
modern-connect    1.90%     576.8MiB / 15.48GiB   334kB / 182kB     0B / 385kB
modern-tools      0.00%     134.4MiB / 15.48GiB   439MB / 39MB      4.1kB / 253MB
modern-s3         0.51%     249.8MiB / 15.48GiB   30.1MB / 48.9MB   0B / 299kB
modern-mongo      0.77%     151.8MiB / 15.48GiB   19.3kB / 9.83kB   0B / 4.2MB
modern-kafka      7.62%     334MiB / 15.48GiB     143kB / 182kB     0B / 2.24MB
modern-redis      0.26%     9.977MiB / 15.48GiB   59kB / 117kB      53.2kB / 112MB
modern-postgres   0.04%     121.7MiB / 15.48GiB   674kB / 63.3MB    3.21MB / 294MB</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output: ขนาดข้อมูลของแต่ละระบบ (Volume)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>VOLUME NAME                                                        LINKS     SIZE
modern-lab_s3-data                                                 1         11.76MB
modern-lab_postgres-data                                           1         205.1MB
modern-lab_redis-data                                              1         36.91MB
modern-lab_mongo-data                                              1         212MB
modern-lab_model-cache                                             1         252.2MB
modern-lab_kafka-data                                              1         1.846GB</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output: พื้นที่ของ Kafka</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>$ du -sh /var/lib/kafka/data                    # พื้นที่ที่ใช้จริง
1.3M	/var/lib/kafka/data
$ du -sh --apparent-size /var/lib/kafka/data    # ขนาดตามที่ไฟล์ประกาศ (จองไว้ล่วงหน้า)
1.8G	/var/lib/kafka/data
$ ls /var/lib/kafka/data | grep -c -- "-[0-9]*$"   # จำนวน Partition ทั้งหมด
91</pre>
</div>
                        <p class="observe">🔍 <strong>สังเกต:</strong> (1) Kafka Connect ใช้ RAM มากที่สุด (Java) แม้มี Connector เดียว ส่วน Redis ใช้น้อยที่สุดเพราะข้อมูลน้อย (RAM ของ Redis เพิ่มตามข้อมูลโดยตรง) (2) Kafka รายงานขนาด 1.8 GB แต่ใช้จริง 1.3 MB เพราะจองไฟล์ Index ล่วงหน้า 20 MB ต่อ Partition × 91 Partition (ส่วนใหญ่เป็น Topic ภายในของ Kafka และ Kafka Connect) (3) volume model-cache คือโมเดล AI 250 MB ระบบที่ดูเหมือนเล็กจึงมีต้นทุนแฝงทั้ง RAM ดิสก์ และเวลาดูแลของ 7 ระบบ</p>
                        <div class="table-scroll">
                        <table class="grading-table wide" style="margin: 15px 0;">
                            <tr><th width="18%">เทคโนโลยี</th><th>ผลการทดลอง</th><th width="30%">บทบาทที่เหมาะสม</th></tr>
                            <tr><td>Redis</td><td>HIT 0.3 ms เทียบฐานข้อมูล 30 ms; RAM เต็มลบคีย์เองรวมทั้ง Session</td><td>Cache, Session, ตัวนับ, อันดับ</td></tr>
                            <tr><td>MongoDB</td><td>เอกสารต่างโครงสร้าง, IXSCAN อ่าน 2,500 จาก 50,000, Schema Validation</td><td>ข้อมูลเอกสาร, Read Model</td></tr>
                            <tr><td>pgvector</td><td>Hybrid แก้อันดับที่ Vector อย่างเดียวผิด; ภาษาไทยต้องตัดคำ</td><td>Semantic / Hybrid Search, RAG</td></tr>
                            <tr><td>Kafka</td><td>key เดียวกัน Partition เดียวกัน, LAG, Replay</td><td>ส่งเหตุการณ์ระหว่างระบบ</td></tr>
                            <tr><td>Debezium (CDC)</td><td>ทุกการเปลี่ยนแปลงถึงปลายทางใน 0.4 วินาที โดยไม่แก้โปรแกรมเดิม</td><td>ซิงก์ Cache / Read Model / Lakehouse</td></tr>
                            <tr><td>Parquet + DuckDB / DuckLake</td><td>เล็กกว่า CSV 4 เท่า เร็วกว่า 17 เท่า, Snapshot + Time Travel</td><td>วิเคราะห์ข้อมูล (OLAP), Lakehouse</td></tr>
                        </table>
                        </div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose down        # หยุดและลบ Container (ข้อมูลใน Volume ยังอยู่)
docker compose down -v     # ลบข้อมูลทั้งหมด รวมทั้งโมเดล Embedding ที่ดาวน์โหลดไว้</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ข้อผิดพลาดที่พบบ่อยในหน่วยนี้และวิธีแก้</span>
                            <ul style="margin: 10px 0 0 20px; overflow-wrap: anywhere;">
                                <li><strong><code>pull access denied for minio/minio</code></strong> — MinIO หยุดเผยแพร่ Image บน Docker Hub แล้ว ห้องปฏิบัติการนี้จึงใช้ SeaweedFS (หรือใช้ RustFS, Garage ที่รองรับ S3 เช่นกัน)</li>
                                <li><strong>คอนเทนเนอร์หยุดเองหรือเครื่องช้ามาก</strong> — RAM ไม่พอ (ทั้งชุดใช้ประมาณ 1.6 GB ขณะทำงาน และมากกว่านั้นตอนเริ่ม) ปิดโปรแกรมอื่นหรือเพิ่ม RAM ให้ Docker Desktop (Settings → Resources)</li>
                                <li><strong><code>OOM command not allowed when used memory > 'maxmemory'</code></strong> — Redis ที่ตั้ง <code>maxmemory-policy noeviction</code> ปฏิเสธการเขียนเมื่อ RAM เต็ม ให้เลือกนโยบายที่เหมาะกับงาน (Cache ใช้ allkeys-lru)</li>
                                <li><strong>Cache ส่งข้อมูลเก่า</strong> — ไม่ได้ลบคีย์หลังแก้ข้อมูล หรือลบก่อนเขียนฐานข้อมูลเสร็จ (คำขออื่นอาจอ่านค่าเก่าเข้า Cache อีก) ให้เขียนฐานข้อมูลก่อนแล้วลบ และตั้ง TTL ทุกคีย์</li>
                                <li><strong><code>MongoServerError: Document failed validation</code></strong> — เอกสารไม่ผ่าน <code>$jsonSchema</code> ตรวจชนิดข้อมูล (เช่น int กับ double) และฟิลด์ที่บังคับ</li>
                                <li><strong><code>ERROR: different vector dimensions 384 and 768</code></strong> — เวกเตอร์ของคำถามมาจากโมเดลต่างจากที่ใช้สร้างข้อมูล ต้องใช้โมเดลเดียวกันเสมอ ถ้าเปลี่ยนโมเดลต้องสร้าง Embedding ใหม่ทั้งหมด</li>
                                <li><strong>Keyword Search ภาษาไทยไม่พบอะไรเลย</strong> — <code>to_tsvector</code> แยกคำด้วยช่องว่าง ภาษาไทยต้องตัดคำก่อน (PyThaiNLP, ICU) หรือใช้ pg_trgm / Search Engine ที่มีตัวตัดคำภาษาไทย</li>
                                <li><strong>ดาวน์โหลดโมเดลซ้ำทุกครั้ง / <code>HF Hub</code> ช้า</strong> — ตั้ง <code>FASTEMBED_CACHE_PATH</code> ไปยัง Volume (ทำไว้แล้วใน docker-compose.yml) คำเตือนเรื่อง HF_TOKEN ไม่มีผลต่อการทำงาน</li>
                                <li><strong>Debezium: <code>logical decoding requires wal_level &gt;= logical</code></strong> — ต้องเริ่ม PostgreSQL ด้วย <code>wal_level=logical</code> (ต้อง Restart) และผู้ใช้ต้องมีสิทธิ์ REPLICATION</li>
                                <li><strong>เหตุการณ์ UPDATE / DELETE ไม่มีค่า before</strong> — ตั้ง <code>ALTER TABLE ... REPLICA IDENTITY FULL</code> (ค่าเริ่มต้นเก็บเฉพาะ Primary Key)</li>
                                <li><strong>ค่า NUMERIC จาก Debezium เป็นข้อความแปลก ๆ เช่น <code>"AVc="</code></strong> — เป็น Base64 ของค่าทศนิยม ให้ตั้ง <code>"decimal.handling.mode": "string"</code></li>
                                <li><strong>ดิสก์ PostgreSQL เต็มหลังหยุด Debezium</strong> — Replication Slot กัก WAL ไว้ ลบ Connector แล้วลบ Slot ด้วย <code>pg_drop_replication_slot('debezium_college')</code></li>
                                <li><strong>Kafka: <code>Connection to node -1 (kafka/...:9092) could not be established</code></strong> — Kafka ยังเริ่มไม่เสร็จ (รอ 20-30 วินาที) หรือ <code>KAFKA_ADVERTISED_LISTENERS</code> ไม่ตรงกับชื่อที่ Client ใช้เชื่อมต่อ</li>
                                <li><strong>DuckDB: <code>HTTP 403</code> / <code>NoSuchBucket</code></strong> — ยังไม่สร้าง Bucket (ขั้นตอนที่ 1) หรือ KEY_ID / SECRET / ENDPOINT / URL_STYLE 'path' ไม่ตรงกับ Object Storage</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล (Assignment)</h3>
                <p><strong>ใบงานที่ 8: ออกแบบและสาธิตระบบฐานข้อมูลแบบผสมผสาน (Polyglot Persistence) พร้อมวิเคราะห์ต้นทุน</strong></p>
                <br>
                <p><strong>สถานการณ์:</strong> วิทยาลัยต้องการระบบใหม่ 3 ส่วน ได้แก่ (1) แชตบอตตอบคำถามระเบียบการจากคู่มือนักศึกษา (2) หน้ารายงานผลการเรียนที่นักศึกษาเปิดดูพร้อมกันหลายพันคนในวันประกาศผล และ (3) แดชบอร์ดสถิติการเข้าใช้ระบบย้อนหลังสำหรับผู้บริหาร โดยมีงบประมาณเครื่องแม่ข่าย 1 เครื่อง RAM 8 GB และผู้ดูแลระบบ 1 คน</p>
                <p><strong>คำสั่ง:</strong> ใช้ Modern Database Lab ทำงานต่อไปนี้ บันทึกโค้ดในไฟล์ <code class="inline-code">assignment8/</code> พร้อมภาพหน้าจอผลลัพธ์</p>
                <ul style="margin-left: 20px;">
                    <li><strong>ออกแบบสถาปัตยกรรม:</strong> วาดแผนภาพระบบทั้ง 3 ส่วน ระบุแหล่งข้อมูลจริง (Source of Truth) ของข้อมูลแต่ละชนิด เทคโนโลยีที่เลือก และวิธีซิงก์ข้อมูล พร้อมเหตุผลตามเกณฑ์ Workload, Latency และขนาดข้อมูล และระบุสิ่งที่ <strong>ตัดสินใจไม่ใช้</strong> พร้อมเหตุผล</li>
                    <li><strong>แชตบอต (Hybrid Search):</strong> เพิ่มเนื้อหาคู่มือของตนเองอย่างน้อย 20 รายการลงใน kb_chunks สร้าง Embedding และ tokens ตั้งคำถามทดสอบ 10 ข้อ เปรียบเทียบความถูกต้องของอันดับ 1 จาก Vector, Keyword และ Hybrid เป็นตาราง</li>
                    <li><strong>หน้ารายงาน (Cache):</strong> วัดเวลาตอบสนองและ Hit Ratio ของรายงานผลการเรียนเมื่อมี/ไม่มี Redis และแสดงว่าข้อมูลใน Cache ถูกต้องหลังแก้คะแนน (ใช้ Invalidation จาก CDC หรือจากโปรแกรม)</li>
                    <li><strong>แดชบอร์ด (Lakehouse):</strong> ส่งข้อมูล access_log ไปเป็น Parquet บน Object Storage แล้วเขียนคำสั่งวิเคราะห์อย่างน้อย 3 คำสั่ง (เช่น จำนวนผู้ใช้ตามช่วงเวลาในวัน อุปกรณ์ที่ใช้ หน้าที่นิยม)</li>
                    <li><strong>วิเคราะห์ต้นทุน:</strong> วัด RAM และพื้นที่ดิสก์ของทุกส่วนด้วย docker stats / docker system df ประมาณว่าระบบพอกับ RAM 8 GB หรือไม่ และเสนอทางเลือกที่ลดจำนวนเทคโนโลยีลง (เช่น ใช้ PostgreSQL แทน MongoDB) พร้อมข้อดีข้อเสีย</li>
                    <li>ตอบคำถามท้ายใบงาน: (1) Polyglot Persistence ต่างจากการใช้ฐานข้อมูลเดียวอย่างไร มีความเสี่ยงอะไรบ้าง (2) เหตุใดจึงไม่ควรให้โปรแกรมเขียนลงฐานข้อมูลและส่ง Kafka เอง (3) Data Lake กับ Lakehouse ต่างกันอย่างไร (4) ถ้าเปลี่ยนโมเดล Embedding ต้องทำอะไรบ้าง</li>
                </ul>
                <p>ส่งไฟล์โค้ด แผนภาพสถาปัตยกรรม ภาพหน้าจอผลลัพธ์ ตารางเปรียบเทียบ และคำตอบเป็นไฟล์ PDF</p>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• สถาปัตยกรรมสมเหตุสมผล ระบุ Source of Truth วิธีซิงก์ และเหตุผลในการเลือก/ไม่เลือกเทคโนโลยี (1.5 คะแนน)</li>
                    <li>• Hybrid Search ทำงานได้ พร้อมตารางเปรียบเทียบ 3 วิธี (1 คะแนน)</li>
                    <li>• Cache และ Lakehouse ทำงานถูกต้อง พร้อมผลการวัด (1 คะแนน)</li>
                    <li>• วิเคราะห์ต้นทุนทรัพยากรและเสนอทางเลือกที่ลดความซับซ้อนได้ (1 คะแนน)</li>
                    <li>• ตอบคำถามท้ายใบงาน ความเป็นระเบียบของไฟล์ และความตรงต่อเวลา (0.5 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script type="text/plain" id="sql-seed" data-extensions="vector">
-- ฐานข้อมูลตัวอย่าง: วิทยาลัยเทคโนโลยีฐานข้อมูลพรชัยอุปถัมภ์ (ใช้ทั้งหน่วยที่ 8)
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

-- ===== ส่วนเพิ่มของหน่วยที่ 8 =====
CREATE EXTENSION IF NOT EXISTS vector;

-- แคตตาล็อกรายวิชาแบบเอกสาร (JSONB) แต่ละวิชามีรายละเอียดต่างกัน
CREATE TABLE course_docs (
  course_id VARCHAR(10) PRIMARY KEY,
  doc       JSONB NOT NULL
);
INSERT INTO course_docs VALUES
 ('DB301',  '{"name": "เทคโนโลยีการจัดการฐานข้อมูล", "credit": 3, "dept": "IT", "teachers": ["อ.สมพร วิชาการ"], "tags": ["sql", "nosql", "cloud"], "sections": [{"sec": 1, "room": "LAB-4", "seats": 40, "day": "จ."}, {"sec": 2, "room": "LAB-4", "seats": 35, "day": "พ."}], "software": {"dbms": ["PostgreSQL 18", "MySQL 8.4", "MongoDB 8"], "ide": "VS Code"}}'),
 ('WEB302', '{"name": "การพัฒนาเว็บ Front-End", "credit": 3, "dept": "IT", "teachers": ["อ.สมพร วิชาการ", "อ.กานดา โค้ดดี"], "tags": ["html", "css", "javascript"], "sections": [{"sec": 1, "room": "LAB-2", "seats": 40, "day": "อ."}], "prerequisite": "IT101"}'),
 ('ACC201', '{"name": "การบัญชีเบื้องต้น", "credit": 2, "dept": "ACC", "teachers": ["อ.ประเสริฐ บัญชีดี"], "tags": ["accounting"], "sections": [{"sec": 1, "room": "B-201", "seats": 45, "day": "พฤ."}], "textbook": {"title": "บัญชีเบื้องต้น", "isbn": "978-616-000-000-1"}}'),
 ('ELE210', '{"name": "วงจรไฟฟ้า", "credit": 3, "dept": "ELE", "teachers": ["อ.วิทยา ไฟแรง"], "tags": ["circuit", "lab"], "sections": [{"sec": 1, "room": "E-101", "seats": 30, "day": "ศ."}], "safety": {"ppe": ["แว่นตานิรภัย", "ถุงมือ"], "briefing_required": true}}');

-- คลังความรู้ของวิทยาลัย: embedding สร้างจากโมเดล paraphrase-multilingual-MiniLM-L12-v2 (384 มิติ)
-- และ tokens คือคำที่ตัดด้วย PyThaiNLP แล้ว (สร้างจริงในปฏิบัติการขั้นตอนที่ 5)
CREATE TABLE kb_chunks (
  chunk_id  INT PRIMARY KEY,
  title     VARCHAR(100) NOT NULL,
  body      TEXT NOT NULL,
  tokens    TEXT NOT NULL,
  embedding vector(384) NOT NULL
);
INSERT INTO kb_chunks VALUES
 (1, 'การลงทะเบียนเรียน', 'นักศึกษาต้องลงทะเบียนเรียนผ่านระบบออนไลน์ภายในสัปดาห์แรกของภาคเรียน หากลงทะเบียนหลังกำหนดต้องชำระค่าปรับวันละ 50 บาท',
  'ลงทะเบียนเรียน นักศึกษา ลงทะเบียนเรียน ระบบ ออนไลน์ สัปดาห์ ภาคเรียน ลงทะเบียน ชำระ ค่าปรับ 50 บาท',
  '[0.1662,-0.0954,-0.1096,-0.0322,-0.1445,0.0843,-0.1279,0.1859,0.1867,0.3571,0.1153,0.2086,0.2206,0.2205,0.0114,-0.053,0.1613,-0.313,0.4254,-0.0963,-0.0529,-0.196,0.042,0.0544,0.1811,-0.1244,0.0776,-0.0136,0.1425,0.1007,-0.0309,-0.1318,0.1548,-0.136,-0.1189,0.0619,-0.214,-0.0798,-0.1549,-0.0109,-0.0699,-0.103,-0.3272,0.075,0.2216,0.0459,-0.1711,0.0005,-0.1066,0.0445,0.173,-0.0954,0.1398,-0.0626,-0.4406,-0.0007,0.2029,-0.1597,-0.2959,0.2455,-0.3683,-0.1151,0.1428,0.1298,-0.1841,0.1039,-0.0425,-0.057,-0.0631,-0.0852,-0.4416,-0.1599,-0.1345,0.1851,0.2101,0.2138,0.0807,0.0349,0.3536,-0.0502,-0.0542,0.0348,0.2216,0.1013,0.0623,-0.1231,0.3339,0.0312,0.0238,-0.1746,0.042,-0.0724,0.0418,-0.0792,-0.076,-0.0208,-0.1671,0.0555,0.0362,0.1512,0.0582,0.134,-0.1871,-0.241,-0.1666,0.023,0.1583,-0.1757,0.0847,-0.248,-0.0707,-0.1637,0.2489,0.1004,-0.2466,0.407,0.0883,0.164,0.302,0.2435,-0.0673,-0.1355,0.0745,-0.3357,-0.0261,-0.2923,0.1501,0.0999,-0.1176,-0.0763,0.0878,0.0769,0.1464,-0.0197,0.1392,-0.1436,-0.1092,0.0407,-0.1027,-0.0977,0.1372,0.4277,-0.0589,0.1692,0.1556,0.084,0.0356,0.2579,0.1622,-0.2727,0.2551,0.0741,0.1277,0.0161,-0.1387,0.0877,0.2833,-0.0741,0.3286,-0.284,-0.2001,0.0227,-0.0035,-0.2374,0.4349,0.1163,0.3127,-0.1751,-0.1817,-0.0909,0.0422,-0.2577,-0.263,0.182,0.0988,0.1271,0.2001,0.0945,-0.3106,-0.212,-0.1044,-0.1515,-0.1361,-0.2083,0.1173,-0.0726,-0.0291,-0.217,0.0889,0.1276,-0.1235,0.0304,-0.1338,-0.2421,0.0487,-0.1825,0.1409,-0.2775,0.0663,0.0051,-0.0604,-0.0388,-0.0858,0.1706,-0.0992,0.0898,0.0181,0.1395,0.4727,-0.1007,-0.0519,0.1041,0.0727,-0.0157,0.0818,0.1928,-0.1262,0.0805,0.0291,0.1552,-0.041,0.0392,0.3042,-0.0965,-0.1225,-0.081,-0.0478,0.2391,0.3537,0.0024,0.2888,-0.0489,-0.1304,0.0966,-0.1132,0.0323,-0.0729,0.1773,0.0404,0.0384,-0.2501,0.3657,-0.0016,-0.0111,-0.0969,-0.1446,-0.2367,-0.01,0.1594,-0.2775,-0.0306,-0.0284,-0.2614,-0.099,0.0152,-0.097,0.1369,-0.0396,-0.2055,-0.1571,0.1454,-0.0977,0.1738,0.4491,0.1542,-0.3328,-0.3215,-0.2773,-0.2832,-0.2117,-0.0016,-0.1344,-0.1011,0.1737,0.1568,-0.0841,0.2076,0.0461,0.1104,0.4237,-0.2003,-0.086,0.1435,-0.0432,0.0289,-0.2016,0.0692,0.126,0.0045,-0.0508,0.0112,0.1354,-0.1702,0.0631,0.0249,0.0755,-0.0626,-0.3664,0.0269,0.1612,-0.0568,0.2023,-0.0818,-0.1353,-0.1192,-0.1723,-0.1,-0.0011,-0.0048,0.0797,0.0749,0.0047,-0.0127,-0.1979,-0.053,-0.0221,0.1812,-0.2642,-0.1856,-0.2231,0.0229,-0.209,0.3373,0.3425,0.0393,0.0875,-0.1609,-0.0027,-0.0649,0.1169,-0.0005,-0.2009,-0.1003,-0.0231,0.2704,0.1356,0.1811,0.2323,0.0961,0.0553,0.0001,0.1012,-0.0905,0.1472,-0.081,-0.0275,0.2952,0.7855,-0.0645,-0.2011,-0.1765,-0.0676,-0.1292,-0.3469,0.115,-0.2117,-0.118,-0.224,0.092,0.0007,-0.1623,-0.0793,0.1094,-0.2399,0.1594,0.0617,-0.5808,-0.1345,0.0873,0.0179,-0.1033,-0.0209,0.1867,-0.2418,0.1742,-0.0497,0.2289,-0.2215,-0.0541,0.3096,0.0919,0.0276,-0.2022,-0.2028]'),
 (2, 'การเพิ่มและถอนรายวิชา', 'นักศึกษาเพิ่มหรือถอนรายวิชาได้ภายใน 14 วันนับจากวันเปิดภาคเรียน ถอนหลังกำหนดจะได้ระดับคะแนน W',
  'ถอน รายวิชา นักศึกษา ถอน รายวิชา 14 เปิดภาคเรียน ถอน ระดับ คะแนน w',
  '[0.19,0.2862,0.046,-0.1898,0.0338,0.0495,-0.2117,0.0933,-0.0175,0.0128,0.0038,0.3572,0.1032,0.0954,-0.0695,-0.0786,-0.0405,0.0716,-0.1938,-0.2307,-0.0133,0.0468,0.0264,0.3145,0.3257,-0.0542,-0.1287,-0.3187,0.0909,-0.1744,-0.1964,-0.0761,0.1498,-0.0835,0.0926,0.2264,-0.1087,-0.0979,-0.1517,0.0115,-0.3181,-0.0875,0.0367,0.1706,0.0166,-0.0173,-0.2944,-0.2122,-0.2784,0.1002,0.1789,0.0206,-0.0248,0.2556,-0.0867,0.0915,0.0917,-0.042,-0.2455,0.1608,-0.2357,0.0583,-0.0787,0.0819,-0.1187,-0.1315,0.0122,-0.1285,0.2231,0.2207,-0.1407,-0.0487,-0.1636,0.0347,-0.0842,0.3873,-0.1851,0.0142,0.2014,-0.2689,0.0182,-0.3091,0.2303,-0.0292,0.0311,-0.1697,-0.0537,0.3691,-0.1799,-0.149,0.2268,-0.1112,0.1461,0.1776,-0.1504,-0.0797,-0.0357,-0.0527,0.1203,0.2826,-0.2159,0.0503,-0.2116,-0.0084,-0.0243,0.1226,0.0924,-0.1018,0.1444,-0.2709,-0.1073,-0.066,0.3711,-0.0181,-0.0725,0.4735,0.3566,0.225,0.0957,0.283,0.043,-0.1477,0.1267,-0.2814,-0.1232,-0.0283,0.0361,0.0548,-0.2216,-0.277,0.2196,0.1397,-0.0444,0.0515,0.06,-0.1061,-0.0177,-0.0298,0.0617,-0.0675,0.0627,0.1873,0.1369,-0.036,0.4389,0.2158,0.132,0.2229,0.2585,-0.2427,-0.3205,0.1394,0.1792,-0.2277,-0.2496,0.0469,-0.0307,-0.0003,0.071,-0.1639,-0.2537,0.2278,0.2875,-0.1521,0.2175,0.2318,0.3721,-0.2831,-0.0478,0.2121,0.3009,-0.1079,0.0428,-0.1431,0.2733,-0.0377,-0.0351,0.1469,0.1242,0.0711,0.0209,-0.1185,0.0154,-0.0863,0.1124,-0.0368,-0.0178,-0.3275,0.2288,0.2421,-0.0459,-0.1156,-0.0715,-0.153,-0.0913,0.0109,-0.0066,-0.1875,-0.0621,-0.0587,-0.2595,-0.1794,-0.1823,-0.2816,0.0179,-0.0345,0.0964,-0.3705,0.5354,0.0086,-0.2447,-0.1474,0.1535,0.011,0.0878,0.0012,-0.2085,-0.0849,-0.2376,0.072,-0.0313,-0.0836,0.402,-0.2598,0.1743,0.1257,-0.6898,0.1184,0.3543,-0.1115,0.037,0.5037,-0.1219,0.0728,-0.1568,-0.4267,-0.0532,0.2019,-0.2522,-0.1296,-0.0011,0.2113,-0.083,0.0532,0.2522,-0.0124,-0.2304,-0.0246,0.2543,-0.1314,-0.0119,0.0856,-0.0908,-0.1133,0.2822,-0.2517,0.0247,0.0516,-0.1491,-0.0641,0.143,-0.2312,-0.1434,0.4312,0.3268,-0.3044,-0.0079,-0.1163,0.0068,0.2346,-0.0179,-0.0127,0.0161,0.2481,-0.125,-0.1305,0.0004,0.166,0.1121,-0.0036,-0.1407,-0.1597,-0.3362,0.029,0.1912,-0.1684,0.2013,-0.0468,0.0277,-0.0979,-0.1216,-0.0012,-0.3425,-0.2379,0.1452,0.1841,-0.3422,-0.3112,-0.1732,-0.13,0.0021,0.1821,-0.14,-0.1778,-0.2626,-0.2104,0.1449,0.0198,-0.0161,-0.0349,0.1406,-0.1264,0.2602,-0.0884,0.1523,0.0819,0.1339,-0.122,-0.0358,-0.2142,-0.0441,-0.0141,0.1472,0.2689,0.2831,0.2185,0.1395,-0.1068,0.0447,-0.012,0.1542,0.0426,0.0067,-0.0829,0.0247,0.0671,-0.1039,0.2124,-0.0564,0.1003,-0.0288,0.0003,-0.023,0.1412,-0.2278,0.1482,0.0614,0.4124,-0.2485,-0.1257,0.1307,0.1311,0.0222,-0.1724,0.0919,-0.1347,-0.0841,0.1891,0.0131,0.0773,-0.2202,-0.2124,0.2619,0.3028,0.0346,-0.229,-0.1946,-0.0745,-0.102,0.1186,0.0778,-0.0959,0.0315,-0.3408,0.1803,-0.0459,0.237,0.0571,-0.4062,0.0649,0.0311,0,-0.0867,0.0624]'),
 (3, 'ค่าธรรมเนียมการศึกษา', 'ค่าธรรมเนียมการศึกษา (ค่าเทอม) ภาคเรียนละ 4,500 บาท ชำระผ่าน QR Code หรือเคาน์เตอร์ธนาคาร หากจ่ายไม่ทันกำหนดให้ยื่นคำร้องขอแบ่งจ่ายเป็น 2 งวด',
  'ค่าธรรมเนียม การศึกษา ค่าธรรมเนียม การศึกษา ค่า เทอม ภาคเรียน 4,500 บาท ชำระ qr code เคาน์เตอร์ ธนาคาร จ่าย กำหนดให้ ยื่น คำร้องขอ แบ่ง จ่าย 2 งวด',
  '[0.1593,-0.0234,-0.011,0.0561,-0.0929,0.0351,-0.0849,-0.0209,0.2,0.1193,0.1599,-0.0467,-0.0221,0.0346,-0.0878,0.1797,0.1035,-0.0267,0.1298,0.1409,0.0114,-0.1312,0.0641,0.089,0.1679,0.0567,-0.1479,-0.1007,0.1603,0.0187,0.3708,-0.0896,0.0773,-0.1781,-0.1226,0.1099,0.063,0.0035,-0.0806,0.064,0.0297,0.1847,-0.3618,0.0459,0.1726,-0.0372,-0.1671,-0.1307,-0.1067,-0.1234,0.0406,-0.04,-0.0826,-0.0191,-0.3317,-0.0817,0.4441,-0.0879,-0.3778,0.2151,-0.4928,0.0569,0.2263,0.1467,-0.1864,-0.0354,-0.0544,0.1523,0.0134,-0.0102,-0.2872,-0.4062,0.0343,-0.016,0.2924,0.2674,-0.0194,0.2653,0.2817,-0.2121,0.0625,-0.1619,0.1848,-0.1712,0.0304,-0.2318,0.2508,0.3261,0.1825,-0.229,0.3254,-0.1325,0.1849,-0.1276,0.0326,0.2191,-0.1067,-0.171,0.0729,0.1575,-0.1209,-0.0765,-0.147,-0.038,-0.1457,0.1176,0.2392,-0.311,0.1077,-0.352,-0.0874,-0.185,0.3544,0.1229,-0.1617,0.2141,0.275,-0.0693,0.3619,0.135,0.1193,0.0843,-0.0153,-0.3484,-0.0899,-0.1931,-0.1319,0.2091,-0.0562,-0.1257,0.0935,-0.0585,-0.0671,0.0084,0.1132,-0.0337,0.074,0.0545,-0.2235,-0.1656,0.0756,0.1615,-0.0465,0.2032,-0.1434,0.1872,0.0797,0.3816,0.3405,-0.0357,-0.0417,-0.0131,0.1175,0.1263,0.0493,0.1356,0.2078,-0.1291,0.1883,-0.1355,-0.1626,-0.0778,0.213,-0.0308,0.0717,0.2924,0.2716,-0.1599,-0.071,-0.2793,0.1259,0.0942,-0.059,0.0047,0.0437,-0.201,-0.1882,0.1798,-0.16,-0.2557,-0.2955,-0.0241,-0.1889,-0.31,-0.0379,-0.0511,-0.3007,-0.4644,0.0431,0.2432,0.0178,-0.1701,-0.2063,-0.4258,-0.1682,-0.0754,0.179,-0.2924,-0.06,0.0684,0.173,-0.0931,-0.0265,-0.0459,-0.2494,-0.1229,0.0366,-0.0049,0.07,0.0639,0.2156,-0.195,0.5069,0.1378,0.1512,0.0199,0.0532,0.1407,-0.0141,-0.0636,-0.25,-0.0461,0.3246,-0.0795,-0.122,0.2426,-0.1976,0.2852,-0.0313,0.0833,-0.0533,-0.0946,0.1929,-0.0207,-0.2788,0.0991,0.0907,0.4018,-0.0541,0.0454,-0.2387,0.1462,0.0888,-0.1053,-0.0649,0.0276,0.052,0.0625,-0.1098,-0.4271,0.0248,-0.1402,0.0505,-0.0747,0.2051,0.0151,0.2679,-0.0881,-0.0312,-0.3517,0.2467,-0.253,0.0483,0.3826,0.1848,-0.1988,-0.2493,-0.1687,-0.1679,-0.1099,0.1204,-0.3701,0.0826,-0.0461,0.0704,-0.1686,0.0901,0.1976,-0.0884,0.3002,0.1165,0.0709,0.0572,0.0259,0.0737,0.0992,0.0129,0.0774,-0.0676,0.204,0.2172,0.0842,-0.0736,-0.0129,-0.0421,0.1819,-0.2896,-0.281,-0.1382,0.412,-0.1886,0.2946,-0.0026,-0.0002,-0.0985,-0.1764,0.1171,-0.1519,-0.1709,-0.2819,0.0101,-0.0188,-0.1242,-0.0187,0.1212,-0.1376,0.3596,-0.1325,-0.0915,-0.1007,0.0243,-0.118,-0.0178,0.2163,0.0131,0.0342,-0.2262,0.0268,0.0294,0.1732,0.0776,-0.2727,-0.1705,0.1007,0.2516,0.0439,-0.0246,0.114,0.1072,0.1528,0.0791,0.26,-0.0413,0.1512,-0.2411,-0.0025,0.1229,0.6989,-0.4337,0.0309,0.1114,-0.1477,-0.0925,-0.0978,-0.1087,-0.1313,-0.0764,-0.2364,0.4449,0.3827,-0.0381,-0.2772,0.1896,-0.1193,0.1935,0.0659,-0.5694,-0.1146,0.0416,0.2809,0.0214,0.1909,-0.1256,-0.3997,0.1809,-0.2608,0.1397,-0.2525,-0.3455,0.2194,0.0027,-0.0675,-0.0708,-0.1508]'),
 (4, 'ทุนการศึกษา', 'วิทยาลัยมีทุนเรียนดีสำหรับนักศึกษาที่มีเกรดเฉลี่ยตั้งแต่ 3.50 และทุนช่วยเหลือสำหรับนักศึกษาที่ขาดแคลนทุนทรัพย์ ยื่นใบสมัครที่งานกิจการนักศึกษา',
  'ทุนการศึกษา วิทยาลัย ทุน เรียน ดี สำหรับ นักศึกษา เกรดเฉลี่ย 3.50 ทุน ช่วยเหลือ สำหรับ นักศึกษา ขาดแคลน ทุนทรัพย์ ยื่น ใบสมัคร งาน กิจการ นักศึกษา',
  '[0.181,0.0178,-0.03,0.0111,0.2076,0.052,-0.1626,0.0184,0.1759,0.1916,0.1226,0.0243,0.0217,0.122,0.0787,0.1832,-0.018,0.0263,0.1252,0.2635,-0.0907,-0.2743,0.1271,0.1065,0.2113,-0.12,0.1692,-0.1956,-0.003,0.0562,0.0479,-0.1485,0.1479,-0.0866,-0.0944,0.2469,-0.1165,-0.0137,-0.1774,0.1687,-0.0894,-0.0707,0.1633,0.1561,-0.0122,-0.3246,-0.1744,-0.0836,-0.1852,0.0796,-0.1471,-0.1525,-0.0795,0.0059,-0.264,0.1738,0.1574,-0.0179,-0.1737,0.0631,-0.1327,0.0514,0.1461,-0.0917,0.0122,0.0236,0.0356,0.1566,-0.1578,0.0214,-0.0924,-0.2229,0.0371,-0.1641,0.1743,0.1097,0.2146,0.1315,0.2564,0.091,0.031,-0.1599,0.1161,-0.167,0.0727,-0.0203,0.1201,0.1043,0.1354,0.0142,-0.1119,0.3599,0.029,0.0136,0.0287,0.124,0.077,-0.2745,-0.1391,0.2407,-0.174,0.2393,0.1836,-0.2832,-0.1736,0.1476,0.1753,-0.0765,0.1732,0.0933,0.0355,0.1146,0.1215,0.1352,-0.0918,0.2532,-0.0267,0.0187,0.2659,0.2196,-0.0253,0.1111,0.1605,-0.3996,-0.2258,-0.1198,-0.1332,0.1488,-0.0635,0.0378,0.0116,0.0003,-0.1669,-0.053,-0.008,-0.0004,-0.2798,-0.1748,-0.2764,0.1383,0.4245,0.2903,0.0154,0.2208,-0.2776,0.1678,0.0955,0.4022,0.4026,-0.1106,0.0994,0.0265,0.1604,-0.1214,-0.099,0.0915,0.0268,-0.0326,0.3492,0.1773,-0.3432,-0.1584,0.0841,-0.1044,0.0501,0.1354,0.1162,-0.1043,-0.2128,-0.0189,0.41,0.0017,0.0736,0.1185,0.3108,-0.3333,-0.2578,-0.0527,-0.0655,-0.2236,-0.2551,0.0378,-0.043,-0.3474,-0.1171,-0.0248,-0.0468,-0.4608,0.0875,-0.0507,-0.1931,-0.0907,-0.0551,-0.1688,-0.0537,0.015,0.2383,-0.496,-0.0062,0.1222,-0.1245,-0.0969,-0.1268,0.0166,-0.1671,0.0279,0.3175,0.0838,0.3203,-0.2873,-0.0181,-0.095,0.2042,0.1462,-0.0276,-0.0528,0.1469,-0.2416,0.1821,-0.2085,-0.088,0.1378,-0.0863,-0.0332,0.1394,0.1092,0.0718,0.3837,0.1943,-0.038,0.0958,-0.1887,0.0502,0.0562,-0.1598,-0.085,0.2089,0.1245,-0.1797,-0.0723,-0.1013,-0.117,-0.0225,-0.1856,0.0305,0.2181,-0.1692,-0.0741,0.0925,-0.3107,-0.0767,-0.48,-0.177,0.0293,0.2483,0.2427,-0.1823,-0.0386,-0.1576,-0.1048,-0.0239,-0.1507,-0.0328,0.2426,0.1461,-0.2705,0.0606,-0.1959,-0.0481,0.175,0.0694,-0.0926,0.1381,0.2457,0.06,-0.0294,0.0868,0.0622,0.2267,-0.0058,-0.2927,0.1364,-0.1077,0.1908,-0.1348,0.1289,0.161,0.0634,-0.0885,0.0043,-0.2851,0.0874,-0.3725,0.1034,0.2552,-0.0673,0.0203,-0.1774,-0.0202,0.2095,0.064,0.1543,-0.0477,0.0256,-0.0721,-0.2393,-0.0486,0.1069,-0.0542,-0.1707,0.0958,-0.1187,0.0691,0.1743,-0.1548,-0.0179,0.1893,-0.303,-0.0718,-0.0711,-0.0071,0.1148,-0.304,0.2043,-0.4129,0.0524,-0.2407,0.0683,0.0949,0.0394,0.0038,-0.2601,-0.3255,0.111,-0.0704,-0.0228,-0.0041,0.1258,0.1421,0.061,0.1616,0.0329,-0.1738,-0.0361,-0.1073,-0.0224,0.0966,0.3306,-0.3079,-0.1501,-0.3389,-0.0278,-0.1267,-0.2457,0.3621,0.2689,0.047,-0.122,0.2715,0.0019,-0.0921,-0.091,-0.0075,-0.1752,-0.098,0.2699,-0.2924,0.0533,0.1028,0.0551,0.1292,0.1174,-0.0623,-0.5294,0.1421,0.0859,0.1562,0.1658,-0.2384,-0.0913,0.3678,-0.2403,0.1205,0.0565]'),
 (5, 'การสอบและการขาดสอบ', 'นักศึกษาต้องมีเวลาเรียนไม่น้อยกว่าร้อยละ 80 จึงมีสิทธิ์สอบปลายภาค ผู้ที่ป่วยในวันสอบให้ยื่นใบรับรองแพทย์ภายใน 3 วันเพื่อขอสอบชดเชย',
  'สอบ ขาดสอบ นักศึกษา เวลาเรียน ร้อยละ 80 มีสิทธิ์ สอบ ปลาย ป่วย สอบ ยื่น ใบรับรองแพทย์ 3 สอบ ชดเชย',
  '[0.252,0.1684,-0.0691,-0.2175,-0.1227,0.0124,-0.0854,0.1783,0.1443,0.0702,0.0789,0.0328,0.0202,0.4284,-0.1735,-0.1226,0.1894,-0.1975,0.0901,0.1621,0.0474,-0.0684,0.0421,0.0153,0.1553,-0.054,0.0478,-0.234,-0.0218,-0.0783,-0.1014,-0.0913,0.0961,-0.3477,-0.0714,0.0851,-0.1431,0.0869,-0.0268,0.0153,-0.252,0.0003,-0.0641,0.26,0.0664,-0.0846,-0.1026,-0.1168,-0.0698,-0.0298,-0.0248,-0.0125,0.0621,0.063,-0.1291,-0.029,0.0449,-0.1808,-0.372,0.1423,-0.1249,0.1314,0.0184,0.0921,0.0504,-0.0923,0.045,-0.0095,0.1198,0.2789,-0.2663,-0.121,-0.1725,0.1353,0.0779,0.1923,0.0119,0.1199,0.2389,-0.1678,0.0039,-0.0654,0.0326,-0.101,0.1107,-0.0875,-0.176,0.4601,-0.0974,-0.2067,0.2414,-0.0128,0.0453,0.0223,0.1228,-0.0758,-0.072,0.1443,-0.0283,0.2085,-0.2511,0.1076,-0.2323,-0.0917,-0.1667,0.1739,0.2049,-0.4341,0.0885,-0.0283,-0.2065,0.092,0.4403,0.0602,-0.0909,0.4159,0.0596,0.2184,0.1144,0.1255,-0.089,0.0389,0.1039,-0.3993,0.1295,-0.1102,0.0974,0.0703,0.1617,-0.1122,0.2336,-0.0169,-0.126,-0.0469,0.214,-0.2173,0.1576,-0.0047,-0.0653,-0.067,0.2823,-0.0574,0.0575,0.2786,0.1994,0.2555,-0.2628,0.265,0.1142,-0.2835,0.0988,0.0952,-0.021,-0.0486,-0.3093,-0.1367,0.0631,-0.0474,-0.1099,-0.1677,-0.2084,0.1079,0.0159,0.1845,0.0066,0.1343,0.4485,-0.1639,-0.1883,0.1185,0.3554,-0.0781,-0.1401,-0.1394,0.0441,-0.2122,-0.0675,0.2627,-0.1521,-0.2043,0.169,-0.0867,-0.1173,0.0338,0.2862,-0.1696,-0.0822,-0.1942,0.1665,0.0819,-0.0934,-0.0279,-0.0806,0.0733,-0.2543,-0.0407,0.0728,-0.1362,-0.1064,-0.0084,-0.1462,-0.0597,0.0923,0.0221,0.0242,-0.0543,0.1353,-0.3722,0.5514,-0.0711,-0.2296,-0.1981,0.4099,-0.1001,0.0827,-0.042,-0.1572,-0.0283,-0.0538,0.0276,-0.1872,0.1118,0.2934,-0.1598,0.0604,0.0195,-0.2772,0.1449,0.0568,0.018,0.3043,0.0957,-0.0517,0.0218,-0.1976,-0.2696,-0.0352,0.0533,-0.3006,-0.042,-0.1146,-0.0278,0.0208,0.1128,0.0495,0.0789,0.0875,0.1292,-0.0181,-0.0175,-0.1015,-0.2999,-0.1554,-0.115,0.0291,-0.3193,0.0216,-0.0535,-0.0547,-0.0935,0.1422,0.0495,0.1335,0.3774,0.2897,0.0428,0.017,-0.3532,0.1076,0.2514,0.0365,-0.2078,0.01,0.0438,0.035,-0.2271,-0.0026,0.2186,0.148,0.1375,-0.2198,-0.2481,0.0618,0.1542,0.1901,-0.0011,0.2419,-0.1723,-0.0018,-0.0981,-0.0329,0.2085,-0.0173,-0.1438,-0.0497,-0.0732,-0.3312,-0.2168,0.1922,0.0586,-0.157,-0.0914,-0.1936,-0.208,-0.1072,-0.2157,0.0514,0.2547,-0.1378,-0.0421,0.1349,-0.1952,0.1125,-0.0059,0.1844,0.2123,0.2162,-0.2229,-0.0413,-0.2881,0.0704,-0.0035,0.1327,0.0713,-0.1869,-0.1689,-0.1476,-0.1485,0.0468,-0.081,-0.0615,0.0674,-0.2283,-0.1806,-0.0861,0.2097,-0.0631,0.2419,-0.1754,0.0772,-0.0491,-0.0186,-0.0394,-0.0028,0.0705,0.2352,0.1352,0.3267,-0.1997,-0.1831,0.0394,0.0523,-0.0209,-0.059,0.2003,-0.3175,-0.0428,0.0404,0.1665,0.0964,-0.2471,-0.0172,0.0358,0.1014,0.105,-0.15,-0.4218,0.0347,-0.0389,0.1508,0.0763,-0.0808,0.1262,-0.1371,0.1722,0.1459,0.4122,0.0681,-0.2236,-0.0353,0.1782,0.2249,0.05,-0.0027]'),
 (6, 'เกณฑ์การสำเร็จการศึกษา', 'ผู้สำเร็จการศึกษาต้องเรียนครบตามหลักสูตร ได้เกรดเฉลี่ยสะสมไม่ต่ำกว่า 2.00 ผ่านกิจกรรมเสริมหลักสูตรและการฝึกประสบการณ์สมรรถนะวิชาชีพ',
  'เกณฑ์ สำเร็จการศึกษา ผู้สำเร็จการศึกษา เรียน หลักสูตร เกรดเฉลี่ย สะสม ต่ำกว่า 2.00 กิจกรรม เสริม หลักสูตร ฝึก ประสบการณ์ สมรรถนะ วิชาชีพ',
  '[0.3828,0.1558,0.0265,-0.0077,0.0254,-0.0141,-0.1169,0.0293,0.0459,0.0725,0.0886,0.0205,-0.0383,0.0614,-0.0277,0.0889,0.0546,0.0029,0.0109,-0.0907,-0.07,-0.1001,0.1338,0.0382,0.1187,-0.0452,-0.161,-0.1637,0.1592,-0.0828,-0.11,-0.0537,0.16,0.0143,-0.3003,0.1787,0.0455,0.0632,0.0091,-0.0181,-0.106,-0.1842,-0.0172,0.0583,0.0415,-0.1121,-0.1418,-0.1477,-0.1066,-0.1091,-0.1162,-0.1283,-0.0347,0.1017,-0.041,0.0818,0.0459,-0.0685,-0.2589,0.2763,-0.3347,0.1316,-0.0615,-0.0134,0.0049,-0.0862,-0.0337,0.1932,-0.1316,0.0019,-0.1888,-0.0674,-0.035,0.1106,0.0464,0.0608,-0.012,0.088,0.3055,-0.0155,0.1214,-0.1363,0.0402,-0.0656,0.1123,-0.0046,-0.2295,0.2223,0.0182,0.0511,0.1561,-0.2269,-0.1144,-0.0908,0.08,0.0039,-0.1412,-0.1362,-0.0854,0.1735,-0.3195,-0.0356,0.0156,-0.1035,-0.1214,0.1406,0.028,-0.1189,-0.0479,-0.0647,0.1002,-0.132,0.0425,0.1185,0.1015,0.1999,0.0259,0.0349,0.3318,0.3167,0.0166,-0.0624,0.2333,-0.2517,0.0846,-0.0959,0.1165,-0.0179,-0.0884,-0.0679,0.1234,0.1042,-0.0775,0.0297,0.0526,-0.1308,0.1243,0.0167,-0.0329,0.0557,0.1402,0.3173,0.0688,0.237,-0.01,0.2377,0.0118,0.1702,0.4015,-0.1897,-0.0215,-0.0166,0.1129,-0.1327,-0.0563,0.0946,0.0368,-0.0599,0.2479,-0.0098,-0.2325,0.0846,0.0507,-0.0299,0.1981,0.0709,0.2756,-0.1294,-0.1639,0.0707,0.3103,-0.0706,0.0808,0.0312,0.2045,-0.1676,0.0424,0.2288,0.0793,-0.1417,0.2542,-0.1149,0.0039,-0.1536,0.1485,0.1778,-0.2522,-0.251,-0.086,0.3073,-0.2346,-0.0781,-0.2499,-0.1791,-0.1629,-0.0156,0.3745,-0.1368,-0.0842,0.0961,-0.0894,-0.1823,0.0144,0.0146,-0.0091,-0.043,0.206,-0.0739,0.3069,0.1111,-0.0811,-0.2407,0.4016,0.1705,0.0163,0.0481,0.0026,0.0908,0.1435,-0.0128,-0.1133,0.1621,0.1728,-0.064,0.1139,0.2905,-0.1411,0.2303,0.0809,0.0664,0.2188,-0.0108,0.0316,-0.0231,-0.2486,-0.0094,0.1061,0.2986,-0.3735,-0.2195,-0.0399,0.1502,0.0097,0.0286,0.1531,0.0598,0.0355,-0.0417,0.1089,-0.3127,-0.2603,-0.0606,-0.1611,-0.1626,0.2538,-0.0862,-0.0149,-0.1873,-0.1947,-0.1306,-0.0979,-0.1495,0.0769,0.3553,-0.1481,-0.2944,-0.0915,-0.2948,-0.0993,0.11,0.001,-0.2059,-0.019,0.0067,-0.1072,-0.0489,-0.2546,-0.017,0.1308,-0.1763,-0.0265,-0.1079,-0.1172,-0.0026,-0.0716,-0.0355,0.3653,-0.0194,0.2697,0.0177,0.0833,0.1164,-0.3855,0.123,0.0863,0.1925,-0.1396,-0.3062,-0.208,-0.0009,0.0059,0.2923,-0.1172,0.01,-0.2895,-0.0878,-0.1577,0.0037,-0.1559,0.1686,0.0288,-0.2278,0.1828,-0.142,0.037,0.0442,0.0769,-0.4881,0.0653,0.0286,-0.1279,0.0716,-0.1194,0.1168,-0.1452,0.2607,-0.1917,-0.0383,-0.0713,0.0054,-0.1594,0.0267,-0.0871,-0.0871,0.3181,0.1323,0.094,0.236,0.085,-0.0266,0.1406,-0.1048,-0.0591,0.0198,-0.2397,0.0003,0.0341,0.296,-0.4018,0.1199,-0.1627,-0.0006,0.0589,-0.2057,0.3687,-0.0946,0.0516,0.0837,0.1681,0.0909,-0.2166,-0.2879,0.273,-0.0015,-0.1071,0.0386,-0.2015,0.0708,-0.0223,0.0582,0.204,0.0242,-0.0976,-0.376,-0.0331,0.0394,0.0812,-0.054,-0.2158,0.1006,0.1361,0.097,0.0015,0.0548]'),
 (7, 'การฝึกงานในสถานประกอบการ', 'นักศึกษาชั้นปีที่ 2 ต้องฝึกประสบการณ์สมรรถนะวิชาชีพในสถานประกอบการไม่น้อยกว่า 320 ชั่วโมง ครูนิเทศจะออกนิเทศอย่างน้อย 2 ครั้ง',
  'การฝึกงาน สถานประกอบการ นักศึกษา ชั้นปี 2 ฝึก ประสบการณ์ สมรรถนะ วิชาชีพ สถานประกอบการ 320 ชั่วโมง ครู นิเทศ นิเทศ 2',
  '[0.1595,0.091,-0.0579,-0.0191,0.1074,0.1673,-0.1503,-0.0598,-0.0437,0.055,0.1429,0.1433,-0.0545,0.2204,0.1042,0.0049,0.0911,-0.052,0.0075,0.0026,-0.058,-0.0739,0.1046,0.1368,0.1195,0.1721,-0.1593,-0.1275,0.0378,-0.0743,-0.1305,-0.1637,-0.0159,-0.0708,-0.0034,0.2691,0.0777,0.2214,0.1133,-0.0344,-0.134,-0.2251,-0.0161,0.112,0.0222,-0.2077,-0.1477,-0.2214,-0.0185,-0.1197,-0.1718,-0.1115,0.2275,0.1046,-0.1409,-0.1476,0.1106,0.1519,-0.2807,0.4519,-0.1945,0.1088,-0.1694,0.1442,-0.1151,0.0002,-0.0292,0.033,0.0029,-0.1897,-0.2238,-0.1536,-0.1603,0.0664,-0.0163,0.1561,-0.0179,0.1722,0.4167,-0.1427,0.1423,-0.0848,0.033,-0.0163,-0.0501,-0.16,-0.2002,0.3598,0.1424,0.0074,0.1732,-0.0829,0.038,0.0103,0.1123,-0.1338,-0.1172,0.2332,-0.2525,0.0148,-0.2044,-0.0935,-0.036,0.1485,-0.0706,0.2445,0.0765,-0.3322,-0.0161,-0.024,0.1255,0.0983,-0.0086,0.0073,0.1369,0.3146,0.0569,0.1423,0.0227,0.4212,-0.0027,-0.1358,0.1219,-0.417,0.0966,-0.2937,0.0008,-0.0602,-0.0113,0.0288,0.0234,0.295,-0.0014,-0.0468,0.0396,0.1459,0.2322,-0.0067,0.064,0.1796,0.2415,0.1171,-0.0036,0.2414,0.1103,0.1412,-0.0212,0.1252,0.1316,-0.1106,-0.174,0.0195,0.2277,-0.0466,-0.1407,-0.1055,0.103,-0.0686,0.0651,-0.1737,-0.2192,0.21,0.1842,-0.1555,0.2418,0.1356,0.1933,-0.2082,-0.2231,0.1724,0.2244,-0.0809,0.1213,-0.2626,0.1857,-0.1339,0.013,0.1483,0.2003,-0.0362,0.2268,-0.2033,0.0803,-0.0679,0.2382,0.2674,0.1273,-0.1433,-0.0479,0.233,-0.0915,0.1372,-0.1023,-0.2067,-0.3454,0.097,0.2204,-0.3063,-0.1761,0.1766,-0.1369,-0.0469,-0.097,-0.0747,0.1717,-0.0832,-0.1031,-0.0725,0.3295,0.089,-0.1438,0.0139,0.3847,0.1331,0.1168,0.0873,-0.0646,0.316,0.0854,0.1201,-0.0654,0.0334,0.0979,-0.1803,-0.0282,0.1415,-0.195,-0.0113,0.2444,0.0245,0.1946,0.2568,-0.1949,0.11,-0.2247,-0.1568,-0.1099,0.1067,-0.3566,-0.1645,0.109,0.1917,-0.2236,0.2123,0.185,0.0649,0.1333,-0.1639,0.2597,-0.0752,-0.1472,-0.074,-0.3259,-0.1867,-0.0241,0.0451,-0.0239,-0.0181,-0.1759,-0.014,-0.357,0.0754,0.2661,0.2612,-0.0135,-0.1648,-0.1398,-0.1965,-0.1478,0.0809,-0.1742,-0.3401,-0.1568,-0.0044,0.0067,-0.2101,-0.3973,-0.1103,0.0386,-0.2123,-0.1051,-0.2046,-0.093,-0.0898,0.1155,-0.0807,0.1472,-0.0536,0.1228,-0.0788,0.0526,0.121,-0.3308,0.0035,0.2086,0.1092,-0.4143,0.0237,-0.281,0.0548,0.1279,-0,-0.24,-0.0947,-0.2223,-0.1656,0.0233,-0.0508,-0.2284,0.1618,0.1347,-0.1374,0.2551,-0.1036,0.136,-0.0544,0.1217,-0.2161,0.2991,-0.1175,-0.0477,0.0241,0.0929,-0.0778,-0.153,0.0648,-0.1638,-0.1302,-0.085,0.1406,0.0883,-0.0961,0.1307,-0.0446,0.1456,0.1107,0.0623,0.1094,0.0522,-0.0155,0.0647,-0.2199,-0.0431,0.1543,-0.2189,0.1492,0.0634,0.3194,-0.1978,-0.015,-0.1737,0.0948,-0.1019,-0.213,0.1378,-0.1452,0.0101,0.0244,0.1161,-0.0149,-0.3351,-0.2493,0.1262,0.0545,0.111,-0.0675,-0.4046,0.1748,-0.1242,0.1515,0.1311,0.027,0.0693,-0.1663,0.2025,0.1206,0.2417,-0.1337,-0.2069,0.1075,-0.1201,0.1988,0.0943,-0.1589]'),
 (8, 'การลาป่วยและลากิจ', 'นักศึกษาที่ป่วยหรือมีธุระจำเป็นให้ส่งใบลาผ่านครูที่ปรึกษาภายใน 3 วัน การลาไม่นับเป็นเวลาเรียนแต่ไม่ถือว่าขาดเรียน',
  'ลาป่วย ลากิจ นักศึกษา ป่วย มีธุระ ใบลา ครู ที่ปรึกษา 3 การลา เวลาเรียน ขาดเรียน',
  '[0.1798,-0.0017,0.0525,-0.0553,0.19,0.0655,-0.1106,-0.0291,0.1101,-0.0078,0.1619,0.2653,-0.1334,0.2885,0.0211,0.079,0.1318,-0.0745,0.0357,0.0496,-0.0871,0.0891,-0.0264,0.281,0.087,0.2246,0.0532,-0.118,-0.0693,-0.0298,-0.0378,-0.1497,-0.0936,-0.1141,0.028,0.3701,-0.14,0.1904,0.0054,0.0233,-0.1248,-0.0983,0.0485,0.0204,-0.0694,-0.179,-0.2535,-0.0188,-0.0874,-0.007,-0.1126,-0.0623,0.1509,0.1477,-0.0354,0.1004,0.0246,-0.0048,-0.2245,0.2838,-0.1514,0.1171,-0.0719,0.033,-0.1091,0.1776,-0.0384,-0.1699,-0.0096,-0.1006,-0.1878,-0.2084,-0.276,0.1748,-0.0027,0.1091,0.024,0.0261,0.2806,-0.1107,0.0349,0.0342,0.1837,-0.0226,-0.0422,-0.1438,-0.2466,0.2551,0.0008,0.0055,0.267,-0.0395,0.1307,0.0713,-0.0652,-0.0364,-0.121,0.0556,-0.1219,0.3864,-0.2084,0.0148,0.0271,0.038,-0.1577,0.228,0.0708,-0.474,-0.016,0.0543,-0.0379,0.145,0.1149,-0.1613,-0.0562,0.393,0.0448,0.29,-0.0944,0.4091,0.0082,0.1057,0.138,-0.2493,-0.0668,-0.2575,0.0095,-0.0031,0.0993,-0.0033,0.3043,0.2589,-0.1123,-0.0879,-0.0011,0.0816,0.1897,-0.1602,0.126,-0.1468,0.4163,-0.0847,-0.2071,0.0385,0.2353,-0.1271,0.1438,0.1029,0.0201,-0.2433,-0.0963,0.2096,-0.0364,0.0687,-0.2423,-0.1394,0.1377,-0.0827,-0.0074,-0.0405,-0.2111,0.1255,0.1704,0.0279,-0.0764,0.0955,0.2698,-0.2798,-0.197,0.0441,0.0677,0.0534,0.192,-0.0922,0.2529,-0.0407,-0.0627,0.267,-0.0777,-0.1571,0.3619,-0.0251,-0.1523,-0.2105,0.3075,-0.0241,0.084,-0.274,0.1432,0.0426,-0.1769,0.0384,0.1174,-0.3092,-0.2417,0.0356,0.1303,-0.3583,-0.0675,0.3515,-0.0824,0.1726,-0.0582,-0.2245,-0.1152,-0.2114,-0.1246,-0.0468,0.4043,-0.0958,-0.072,0.0015,0.3666,0.139,0.157,0.0386,-0.1528,0.1874,0.0186,0.2104,0.0146,0.0431,0.2361,-0.1915,0.148,0.1041,-0.2966,-0.0147,0.217,-0.135,0.1013,0.1445,-0.2738,0.0902,-0.361,-0.3631,-0.0132,0.0542,-0.174,0.1314,-0.1276,-0.1244,-0.1042,0.343,-0.0594,0.0981,-0.3478,-0.0288,0.1144,0.0055,-0.1605,-0.1423,-0.3204,-0.0816,0.0662,0.0003,0.1289,-0.01,-0.1494,-0.1657,-0.2611,-0.0723,0.1249,0.4454,0.2629,-0.1626,-0.0745,-0.1946,-0.0384,0.0608,-0.2333,-0.306,0.1205,0.0655,-0.0047,-0.2802,-0.0774,0.0363,0.1775,-0.1132,-0.023,-0.4869,-0.0765,-0.1306,0.1584,-0.1553,0.246,-0.0734,0.0124,-0.1744,0.0194,0.1283,-0.1679,-0.067,0.0356,-0.0603,-0.2,-0.3361,-0.0859,0.1935,-0.0489,-0.1377,-0.1774,-0.2789,-0.0748,-0.3166,0.1992,0.0296,-0.1626,-0.1915,0.0145,-0.1452,0.2433,0.0204,0.0782,-0.024,0.1504,-0.1127,0.072,-0.2453,0.0627,-0.0448,0.1014,-0.0413,-0.0496,-0.2819,0.0776,-0.0946,0.2248,0.2426,-0.1095,-0.0025,-0.0448,0.039,-0.0186,0.0455,-0.2003,0.1258,-0.029,0.0487,0.0239,0.0169,-0.2371,0.1625,-0.0035,0.115,0.0022,0.3588,-0.1062,-0.143,-0.0827,0.2269,0.124,-0.1705,-0.0278,-0.1919,0.1838,0.0215,0.17,-0.0368,-0.199,0.1458,0.0976,0.104,0.114,-0.2264,-0.2509,0.148,-0.1732,0.1347,-0.0054,0.0304,0.2932,0.028,0.2891,-0.0707,0.4837,-0.0115,-0.1213,-0.0755,0.1942,0.1436,0.087,-0.0688]'),
 (9, 'เครือข่ายไร้สาย Wi-Fi', 'นักศึกษาใช้อินเทอร์เน็ตไร้สายเครือข่าย BNCC-Student ได้ทั่ววิทยาลัย เข้าสู่ระบบด้วยรหัสนักศึกษาและรหัสผ่านเดียวกับระบบทะเบียน',
  'เครือข่าย ไร้สาย wi-fi นักศึกษา อินเทอร์เน็ต ไร้สาย เครือข่าย bncc-student วิทยาลัย เข้าสู่ระบบ รหัส นักศึกษา รหัสผ่าน ระบบ ทะเบียน',
  '[0.1343,0.2611,-0.0872,-0.2946,0.0675,-0.0565,-0.0747,0.2559,0.0143,0.3085,0.1334,0.2259,0.4307,0.0042,0.1892,-0.0147,-0.1746,-0.0335,0.0644,-0.145,-0.2272,-0.223,0.2255,-0.0145,0.1468,-0.1733,0.2097,-0.0844,-0.0557,-0.0927,0.0407,0.2797,0.0391,-0.0379,-0.3514,0.2647,0.0004,0.0015,-0.2706,-0.0572,-0.0758,-0.108,0.1846,0.3119,0.102,-0.0889,-0.2668,-0.1303,-0.0927,-0.211,0.354,0.2348,-0.1313,0.2586,0.0755,0.1552,-0.0391,0.0392,0.0917,0.0856,0.2803,-0.0232,0.025,0.257,-0.1469,0.1074,0.2768,0.0885,-0.0146,-0.2536,-0.3272,-0.0677,-0.0251,0.2744,0.0487,0.3056,-0.1474,-0.0471,0.2219,0.1642,0.2541,0.0194,0.2546,-0.076,0.129,-0.139,-0.1887,-0.2604,-0.2586,-0.1658,-0.4914,-0.066,0.0122,-0.1559,-0.0273,-0.0929,0.017,0.0024,0.0411,0.3457,-0.0188,0.0166,0.0717,0.0216,0.0022,0.0458,0.1874,-0.0147,0.1321,-0.0706,-0.0597,0.2219,-0.1752,-0.1599,0.1489,0.1745,0.1234,0.0094,0.2281,0.5651,-0.4314,-0.1433,-0.1081,-0.2156,-0.0838,-0.2506,0.2356,0.1346,-0.1686,0.2172,0.0407,0.0961,0.1032,0.0715,-0.0912,-0.1726,-0.1448,-0.1207,-0.2183,0.203,0.2408,0.1438,0.5507,0.1922,0.083,0.0464,0.0876,0.1388,0.1846,-0.2303,0.3634,-0.0965,0.2147,-0.4261,-0.0591,0.121,0.3449,0.0813,0.0677,-0.0782,-0.0013,0.1129,0.065,0.1073,0.1426,0.1287,-0.0557,-0.2337,-0.1618,0.0088,0.0116,-0.0487,0.015,-0.0381,0.1191,-0.0151,-0.0741,0.0753,-0.1731,-0.2609,-0.6112,-0.3085,0.1079,-0.0334,0.0389,-0.1473,0.0181,-0.0993,-0.0705,0.0199,-0.3942,-0.0194,0.1645,-0.3227,-0.1921,-0.2784,0.2356,-0.4868,-0.2421,-0.0296,-0.1558,0.0615,-0.1488,0.2881,-0.3769,-0.0757,0.0425,0.0381,0.0486,-0.0239,-0.029,0.1439,-0.2207,0.0158,0.0538,-0.34,-0.1838,0.1544,0.2352,0.0553,0.1439,-0.1393,0.0513,-0.1497,-0.2632,-0.1008,-0.1626,0.1997,0.2126,-0.0807,0.2246,-0.0769,-0.2295,0.0703,0.0688,-0.043,0.0294,0.0519,-0.1204,-0.2903,0.0508,0.286,-0.1655,-0.1221,-0.0398,0.0037,-0.0763,-0.1086,0.1407,0.0191,-0.037,-0.1131,-0.1052,0.1588,0.0075,0.0747,0.0597,0.3036,-0.0551,0.0093,0.0634,0.1427,-0.0279,-0.0551,0.2404,-0.1531,-0.2491,-0.0686,-0.0046,-0.0714,-0.3167,0.0923,-0.0492,-0.0775,0.2384,-0.016,0.1047,-0.2252,0.1176,0.3836,-0.2284,0.1466,0.2677,-0.0807,0.192,-0.1727,0.0119,0.1783,0.078,-0.0062,-0.0212,-0.2286,-0.1696,0.104,0.0263,0.082,0.1128,-0.0959,-0.0904,-0.1746,-0.2972,0.2223,-0.5028,0.219,-0.04,-0.11,-0.2143,0.0695,0.1864,-0.0376,0.2285,-0.1975,0.1113,-0.2418,-0.0843,0.1312,-0.3681,-0.381,0.0827,-0.212,-0.0539,-0.1485,-0.2037,0.1095,-0.0353,0.3049,0.1384,-0.2038,0.1153,0.1905,-0.0913,0.0476,-0.3407,0.2156,0.0766,0.0992,0.0008,0.0285,0.2724,0.3377,0.0081,-0.2048,-0.2597,0.4808,0.0271,0.1046,0.2427,0.384,0.2197,-0.0441,-0.2567,0.0055,-0.1298,-0.0234,-0.2806,0.0629,0.1706,-0.2954,0.0684,-0.0634,-0.1266,-0.3023,0.0906,0.1051,0.1882,0.0061,0.0738,0.0098,-0.0168,0.2715,-0.1019,-0.1346,0.1659,-0.2028,0.2242,-0.1366,0.2259,-0.2576,-0.0001,0.0513,-0.2052,0.121,-0.0038,-0.1809]'),
 (10, 'ห้องสมุดและการยืมหนังสือ', 'ห้องสมุดเปิดวันจันทร์ถึงศุกร์ 08:00-18:00 น. ยืมหนังสือได้ครั้งละ 5 เล่ม นาน 7 วัน คืนช้าปรับวันละ 5 บาทต่อเล่ม',
  'ห้องสมุด การยืม หนังสือ ห้องสมุด จันทร์ ศุกร์ 08:00-18:00 น. ยืม หนังสือ 5 เล่ม 7 คืน 5 บาท เล่ม',
  '[0.1853,-0.1432,-0.3169,0.1593,0.0594,0.0657,-0.2625,-0.0629,0.2906,0.1451,-0.2589,0.2778,-0.1438,0.5266,-0.2789,-0.1928,0.3193,-0.2158,-0.1415,0.1111,0.1404,-0.1513,0.1597,-0.1519,0.1866,-0.0173,-0.1464,-0.2311,0.0196,-0.0216,-0.1108,-0.2766,0.1682,-0.1979,0.1955,0.3091,0.0453,0.032,-0.225,0.0911,-0.0606,0.2023,-0.1125,0.384,-0.0198,-0.0932,-0.1074,-0.0472,-0.0378,0.1218,0.1596,0.0617,-0.177,-0.1099,-0.5675,0.1695,0.0686,0.054,-0.107,0.165,-0.028,-0.0138,-0.0253,0.1951,-0.103,0.3958,-0.1039,0.0459,-0.2884,-0.2297,-0.1214,-0.1199,-0.2534,-0.0148,0.1415,0.194,0.1007,-0.2286,0.0792,0.0114,-0.3714,-0.2104,0.04,-0.0082,0.0551,0.2163,0.1424,0.1101,-0.2387,-0.0901,0.1598,-0.1639,0.1748,0.0961,-0.372,0.0773,0.0233,-0.1188,0.137,0.3004,0.0171,0.2821,-0.068,-0.1424,0.0352,-0.0309,0.2124,-0.2075,0.0468,-0.1451,0.2175,-0.2157,0.3543,0.1579,-0.0971,0.3568,-0.0113,0.2447,0.0765,0.2582,0.1055,0.2307,0.0854,-0.2414,-0.2989,0.0932,-0.1198,0.1289,-0.1885,-0.2649,0.0039,0.0948,-0.1841,-0.2848,0.1226,0.2367,-0.3237,0.052,0.0823,-0.0489,0.0378,0.0697,-0.1592,0.2141,-0.0031,0.1476,-0.0514,0.1127,-0.0263,-0.0278,0.2318,0.0223,0.3819,-0.3086,-0.39,-0.1073,0.4797,-0.0255,0.0428,-0.0716,-0.1891,-0.1757,0.0659,-0.1561,-0.0094,0.3841,0.404,-0.2367,-0.4638,0.0872,0.1414,-0.3289,0.2483,0.0765,0.2468,-0.1589,0.0186,0.1925,-0.0696,-0.4099,-0.0926,0.5518,0.0624,-0.0632,-0.0541,-0.029,0.1017,-0.0376,0.4206,0.1711,0.1724,-0.1795,0.0238,-0.0641,-0.1186,-0.0747,0.0252,-0.2679,0.1071,-0.0274,-0.0436,0.1439,-0.0763,0.023,0.1453,0.0576,-0.1659,0.1612,0.3066,0.108,0.0836,0.1209,-0.1011,-0.0296,0.2258,0.1245,-0.2049,-0.0069,-0.1098,0.3778,-0.18,-0.2092,0.3471,-0.0764,0.3792,-0.2138,-0.4053,0.2774,0.123,0.3823,-0.3269,0.0582,-0.0932,-0.06,-0.2632,0.2543,0.1276,0.171,0.1775,-0.2228,0.1932,-0.0402,-0.059,0.2453,-0.0928,-0.0979,-0.3551,-0.1023,0.3733,-0.3737,0.0391,-0.0969,-0.2959,-0.0705,-0.0957,0.0198,0.1923,-0.2559,0.1149,-0.1842,0.0604,-0.3292,0.0668,0.2833,0.4046,-0.258,0.1409,-0.3533,-0.2071,-0.1229,-0.183,-0.0249,0.2387,-0.028,0.2677,-0.1108,0.1309,-0.1046,0.1125,0.1483,0.0507,-0.0715,-0.0142,0.1397,-0.1327,-0.1051,0.0175,0.0987,-0.1069,-0.2029,0.2009,0.1815,-0.2317,-0.0637,0.1447,0.0098,0.031,-0.244,-0.1319,0.4258,0.194,-0.0305,-0.1663,-0.302,-0.1945,0.1698,-0.0187,0.1227,-0.3034,-0.3781,0.0609,-0.1588,0.1211,-0.1733,0.0202,-0.1182,0.2751,0.0947,0.0153,-0.1931,-0.0268,-0.1566,-0.0023,0.1048,0.1133,-0.2767,0.13,0.0992,0.0128,0.0569,0.2723,-0.2417,-0.0887,-0.1,0.138,0.0363,0.0971,-0.1477,-0.2372,0.0995,0.2299,0.2583,0.2026,0.0266,-0.1405,-0.0223,0.1554,0.3286,0.067,-0.1304,0.2159,0.1543,-0.0851,0.0309,-0.0291,-0.0922,-0.2423,0.1806,-0.324,0.1232,0.1117,-0.3405,-0.115,-0.0232,-0.0096,-0.2279,-0.4272,0.1414,0.1357,0.1717,-0.2866,0.033,0.3951,-0.3615,-0.0028,0.0348,0.002,-0.0958,-0.1359,-0.0014,-0.0027,-0.1953,-0.1577,-0.1435]'),
 (11, 'การแต่งกาย', 'นักศึกษาต้องแต่งเครื่องแบบตามระเบียบของวิทยาลัยในวันจันทร์ถึงพฤหัสบดี วันศุกร์แต่งชุดกิจกรรมหรือชุดพื้นเมืองได้',
  'แต่งกาย นักศึกษา แต่ง เครื่องแบบ ตามระเบียบ วิทยาลัย จันทร์ พฤหัสบดี ศุกร์ แต่ง ชุด กิจกรรม ชุด พื้นเมือง',
  '[0.3629,0.2953,0.1922,0.1516,0.01,0.1951,-0.1657,-0.2596,-0.3072,0.1713,-0.0602,-0.0434,-0.1336,0.182,0.3903,-0.2242,0.1018,0.0049,0.1072,-0.0516,-0.0211,-0.1537,-0.0228,0.1707,0.0118,-0.2683,0.346,-0.1385,0.1775,-0.2987,-0.194,-0.0939,0.306,0.2961,-0.2451,0.2009,0.1017,-0.0296,0.0547,0.2789,-0.3578,-0.0383,0.1857,0.1468,0.2545,0.1352,-0.079,0.028,-0.2748,0.2635,0.1745,-0.0678,-0.0774,-0.1471,-0.1068,0.0392,0.0664,-0.1735,0.1522,-0.0199,-0.2668,0.0607,-0.1071,0.4055,-0.2683,0.0263,-0.1847,0.0121,0.1043,-0.0567,-0.1438,0.0296,0.2713,0.2571,0.0907,0.1913,0.1312,-0.127,0.0836,-0.1636,-0.1643,-0.1384,0.5137,0.1818,0.3641,0.0054,-0.153,0.2488,-0.256,-0.1048,0.0204,0.0694,-0.0145,-0.0618,0.0245,-0.0115,0.0424,-0.0554,0.1695,0.2792,0.0771,-0.0861,0.0885,0.2308,-0.0836,-0.2053,0.091,-0.2952,0.0252,-0.0283,0.1254,0.0884,-0.0368,-0.1829,-0.2585,0.1761,0.1214,0.0422,-0.1576,0.1165,-0.0021,-0.0162,-0.0574,-0.4053,0.2191,0.0392,0.4249,-0.1248,-0.2753,-0.257,-0.0483,0.0395,0.1955,-0.3013,0.1915,-0.3559,-0.026,0.0752,0.1182,-0.2701,-0.0608,0.3599,0.0472,0.2064,0.3413,-0.0137,-0.333,0.0868,0.1611,-0.13,0.0398,0.0317,-0.2811,-0.0174,-0.0969,0.2155,-0.0133,-0.1531,0.2942,-0.2177,0.1257,0.2223,-0.0297,-0.0234,0.0746,0.0393,0.1145,0.0411,-0.2208,-0.0013,0.245,-0.0125,0.1908,0.179,0.1498,0.3584,-0.0168,0.1877,-0.1669,0.1592,0.2303,-0.1886,0.0927,-0.1048,0.393,-0.4095,0.0043,-0.2363,0.2267,0.0226,0.0311,-0.2826,-0.0541,-0.1766,0.0127,-0.2352,0.1043,-0.4434,-0.0933,-0.0083,-0.1565,-0.1707,0.0037,-0.063,0.2117,0.1089,0.1803,-0.1061,0.3757,0.2042,-0.1591,0.0949,0.2691,-0.1195,0.1605,0.3713,0.4302,0.034,0.1233,-0.1918,0.2359,-0.2841,0.1273,-0.299,0.193,0.2009,-0.2154,0.2698,0.3171,0.1446,0.0338,0.0395,-0.0773,-0.1153,0.0236,-0.1799,0.1402,0.0575,0.0389,0.0508,-0.0155,0.4357,-0.1264,0.0215,0.1371,-0.1301,-0.2254,-0.103,-0.1339,0.0683,-0.0717,-0.1267,-0.1823,-0.0363,-0.2313,-0.3418,0.0149,0.0992,-0.2618,-0.145,-0.2034,0.1119,-0.1125,0.524,0.2324,-0.2033,-0.1123,0.3842,-0.1751,-0.288,-0.2103,-0.0078,-0.2858,0.0578,-0.165,0.045,-0.0802,-0.285,0.1724,0.1686,-0.2353,-0.3266,-0.2146,0.2442,0.0576,0.1321,0.1719,-0.0765,0.0625,-0.1415,-0.2299,0.0334,0.054,-0.1137,0.1888,0.2353,-0.2303,-0.0795,-0.1117,-0.165,0.25,0.5114,-0.0637,0.0243,-0.059,-0.3299,-0.1475,0.1673,-0.2398,0.2761,-0.2463,0.0858,0.2083,0.1144,0.0737,0.2425,0.3235,-0.1954,0.0331,-0.3266,-0.1828,0.0304,-0.1583,0.0426,-0.3441,-0.1566,0.0149,-0.4226,0.1207,0.1638,-0.0602,0.079,0.1406,0.03,0.0955,0.1659,0.0074,0.2052,-0.0039,0.0069,-0.0935,-0.0511,-0.0995,0.0931,-0.2685,0.1576,-0.3081,0.2182,-0.0874,0.4663,-0.3681,0.0934,-0.249,-0.3612,-0.0022,-0.4609,-0.1375,-0.3458,0.2581,-0.166,-0.1402,-0.4049,0.2187,0.0498,0.1453,-0.4188,-0.1617,0.0703,-0.2337,-0.1085,-0.0897,-0.1919,-0.0594,-0.1946,-0.0537,0.1782,0.0783,0.0136,-0.0509,0.1744,0.0527,-0.1052,-0.1581,0.0351]'),
 (12, 'การเทียบโอนผลการเรียน', 'ผู้ที่เคยเรียนจากสถานศึกษาอื่นขอเทียบโอนรายวิชาได้ภายในภาคเรียนแรก รายวิชาที่เทียบโอนต้องมีเนื้อหาตรงกันไม่น้อยกว่าร้อยละ 75',
  'การเทียบ โอน ผลการเรียน เรียน สถานศึกษา เทียบ โอน รายวิชา ภาคเรียน รายวิชา เทียบ โอน เนื้อหา ตรงกัน ร้อยละ 75',
  '[0.3129,0.0178,0.0739,-0.1826,-0.026,0.0068,-0.0903,0.2432,0.1287,0.063,0.0066,0.0056,0.104,0.1005,-0.0269,-0.0204,0.207,0.0716,-0.0096,-0.0386,-0.1648,-0.17,-0.0689,-0.0215,0.0332,-0.1133,0.029,-0.1665,-0.1648,-0.3386,-0.0955,0.0477,0.2349,-0.0678,-0.4292,0.0646,0.0321,0.1066,-0.0886,-0.0762,-0.0909,-0.0201,0.2381,0.4077,-0.0117,-0.0984,-0.1215,-0.123,-0.1222,-0.087,-0.0093,0.0057,-0.1547,-0.0131,-0.0538,0.1298,0.1051,-0.1016,-0.273,0.0575,-0.1905,0.0465,0.012,0.0388,0.2318,-0.2561,0.1001,0.1111,-0.0067,0.1521,-0.0531,-0.043,0.1195,-0.0066,0.016,0.1762,-0.0538,0.1798,0.1619,-0.255,0.0727,0.0984,0.1679,-0.1365,0.2052,-0.1499,-0.2105,0.1694,-0.1106,-0.1615,0.1275,-0.183,0.1533,0.0298,0.1499,-0.0027,-0.2332,-0.103,0.328,0.1452,-0.159,0.0024,-0.0339,-0.1269,-0.0904,-0.0605,0.1372,-0.0254,0.0335,-0.0926,-0.1035,0.0016,0.079,0.0329,0.0107,-0.0109,0.3248,0.0594,0.1897,0.2106,0.1041,-0.1466,0.1107,-0.3585,0.0535,-0.2277,0.0496,-0.0848,-0.0791,-0.3038,0.2334,-0.0605,-0.0894,0.0835,0.1142,-0.1791,0.0086,0.0738,-0.0672,0.3003,0.0871,0.2139,-0.0196,0.2855,-0.2393,0.252,-0.4036,0.2307,0.1358,0.0546,0.2334,-0.093,-0.0689,-0.2397,-0.05,0.0035,-0.0315,0.0154,0.3764,-0.0536,-0.2866,0.0608,-0.0339,0.1024,0.1834,0.0114,0.2908,-0.208,-0.2046,-0.049,0.3787,0.0222,-0.1223,0.0881,-0.0491,-0.1276,-0.2911,0.2208,-0.0568,-0.0823,0.1438,-0.0223,-0.0351,-0.0985,0.1503,0.0783,-0.0309,-0.1875,-0.0057,0.3108,-0.2502,-0.1846,-0.1872,0.0165,-0.2169,-0.058,0.3027,-0.1597,-0.0688,-0.0208,-0.3426,-0.1419,-0.0111,-0.0087,-0.158,-0.0589,0.1579,-0.259,0.3497,0.0572,-0.2324,-0.231,-0.1295,0.0366,0.2234,0.1249,-0.1009,0.1388,0.0041,0.0974,-0.1847,-0.1874,0.3076,-0.0912,-0.313,0.1825,-0.082,0.2297,0.0489,0.1157,0.3799,-0.1031,0.0267,-0.0435,0.0062,-0.3095,0.0508,0.0831,-0.1931,0.0212,-0.1022,0.0519,-0.006,0.0149,-0.0303,0.125,-0.0615,0.0684,-0.2072,-0.2627,0.0494,-0.2397,-0.0508,-0.2468,0.2469,-0.0753,0.0875,0.0252,-0.0869,0.0245,-0.03,-0.17,0.0378,0.3972,0.1472,-0.0858,-0.0728,-0.3918,-0.2395,0.0318,-0.0096,0.0186,0.0377,-0.1842,-0.1586,-0.1353,-0.1364,-0.0045,0.0776,0.0841,-0.0668,0.0292,-0.0754,0.0348,0.0261,0.0271,0.2204,-0.0464,0.0202,0.038,-0.0585,0.1228,-0.0984,0.0624,-0.0687,0.1716,-0.1527,-0.188,0.0373,0.2208,0.1369,0.2522,-0.2428,0.1412,-0.0211,-0.1162,-0.1327,0.074,0.0479,0.2506,0.1099,-0.297,0.0798,0.0071,0.1238,0.0385,0.2358,-0.4882,0.0481,-0.011,-0.0626,-0.0804,0.097,0.2704,-0.2331,0.2157,-0.1731,0.0476,-0.1513,0.1888,-0.3533,-0.0105,-0.2558,-0.2817,0.2184,0.2523,0.0032,0.1199,0.183,0.2449,0.2164,0.1065,-0.0296,0.1172,-0.1878,0.2042,0.184,0.2462,-0.2177,-0.1248,0.0187,0.1418,-0.1745,-0.2255,0.404,-0.072,0.0379,-0.0277,0.3341,0.122,-0.07,-0.4168,0.2709,0.01,0.0828,-0.0208,-0.2436,0.0985,-0.125,-0.0887,0.0469,-0.0397,-0.0659,-0.2064,0.0436,-0.0079,0.2777,-0.0429,-0.1719,0.0887,0.2616,0.1893,0.0895,0.1459]'),
 (13, 'รายวิชา DB301', 'รายวิชา DB301 เทคโนโลยีการจัดการฐานข้อมูล 3 หน่วยกิต เรียนการออกแบบฐานข้อมูล SQL การสำรองข้อมูล และฐานข้อมูลสมัยใหม่ ใช้ห้องปฏิบัติการคอมพิวเตอร์ 4',
  'รายวิชา db 301 รายวิชา db 301 เทคโนโลยี ฐานข้อมูล 3 หน่วยกิต เรียน ออกแบบ ฐานข้อมูล sql การสำรอง ข้อมูล ฐานข้อมูล สมัยใหม่ ห้องปฏิบัติการ คอมพิวเตอร์ 4',
  '[0.0534,0.1606,-0.445,-0.2936,-0.2272,-0.0585,-0.4875,-0.035,-0.2036,0.2969,-0.0412,-0.1809,0.288,-0.2106,-0.0667,-0.126,-0.1232,0.053,0.1773,-0.2518,-0.5052,-0.1051,-0.0368,-0.1944,-0.0269,0.0581,0.1089,-0.1499,-0.1269,-0.3692,0.0178,0.149,0.2196,-0.1504,-0.0365,-0.0368,-0.1498,0.0652,-0.1189,0.2024,0.054,0.1119,-0.0014,0.1373,0.0197,-0.1251,-0.2314,-0.0473,-0.1749,-0.1046,-0.1368,0.0085,-0.1916,0.03,-0.2159,0.1833,0.2287,0.1963,-0.5278,-0.1386,0.1722,-0.0106,-0.0119,0.0632,-0.0311,0.1284,0.2028,0.2454,0.1191,-0.0995,-0.5071,0.0007,-0.4227,-0.0149,-0.0721,0.1562,-0.0073,0.0833,0.2507,-0.0135,-0.0833,0.185,-0.0132,-0.0269,0.0683,-0.0285,-0.0915,0.0871,0.0666,-0.1056,0.1163,-0.0706,-0.1357,-0.0812,-0.3374,-0.0722,0.0172,0.1188,0.2741,0.4628,-0.1825,-0.0362,-0.1824,-0.0119,-0.1098,0.0576,0.3884,0.015,-0.0927,-0.1872,-0.0004,0.1026,-0.1097,-0.2268,0.0317,0.006,-0.2904,-0.1949,-0.0449,0.0984,0.0695,-0.1064,0.1479,0.0003,0.4337,-0.13,-0.1159,-0.0085,0.1259,-0.2605,0.4127,-0.0699,0.0661,0.2571,-0.111,-0.1915,0.1494,-0.1446,-0.1596,-0.0724,0.0403,-0.0294,0.2343,0.0779,-0.1981,0.4891,-0.0769,-0.2859,0.0002,0.1251,0.3486,-0.1371,0.2098,0.3285,-0.1292,0.1416,0.1607,0.0772,0.1872,-0.3669,-0.1879,0.1898,-0.1306,0.2065,-0.0277,-0.0657,0.2776,-0.0751,0.3281,0.0656,0.0833,0.0088,-0.181,-0.1049,0.2664,-0.0611,-0.1033,-0.1312,-0.0215,-0.2192,0.1512,0.0202,0.0797,-0.0474,0.0748,-0.1723,-0.1141,0.1205,0.0059,0.0627,-0.3927,-0.0135,0.2246,-0.2048,-0.1919,-0.055,0.3415,-0.3124,-0.038,-0.2136,0.0782,0.0239,-0.0395,0.1543,-0.044,-0.2352,0.0214,0.0725,-0.1386,-0.0933,-0.3991,0.0083,-0.1039,0.0386,0.0804,-0.3159,0.158,0.0586,0.1633,-0.0807,0.1472,0.0668,0.1073,-0.0954,-0.0359,0.2215,-0.3248,0.0389,0.2429,0.0094,0.1969,-0.2681,-0.1494,-0.1027,-0.1157,-0.0555,-0.061,0.0347,0.0088,-0.121,0.0309,-0.0936,-0.2352,0.1188,-0.0758,0.0492,-0.4136,0.0769,0.2884,-0.0833,-0.3406,-0.2381,0.2817,0.3283,0.0574,0.0321,0.0862,0.3679,0.0405,-0.1928,0.3991,-0.3036,0.0402,0.1572,0.0953,-0.1887,-0.1719,0.1315,0.2128,0.0756,-0.1699,0.2354,0.17,0.002,-0.0504,-0.2964,0.2296,-0.0696,0.2877,0.1742,0.2142,0.073,0.1619,-0.038,0.1009,-0.1877,-0.0655,0.0231,-0.2064,0.3404,-0.0047,0.1832,-0.3572,-0.2395,0.0902,-0.3176,-0.0678,-0.0953,-0.0716,-0.0471,-0.449,-0.0271,0.0047,0.1134,-0.1591,-0.1927,-0.042,0.1755,0.1019,0.1255,0.1096,-0.2232,0.0496,-0.0814,-0.232,-0.2157,-0.2872,0.1028,-0.0676,-0.2013,0.1227,-0.0474,-0.0292,0.2576,0.0528,-0.1341,-0.2104,0.3586,0.0231,-0.0059,0.1711,-0.0851,-0.0331,0.1328,0.3737,-0.0038,0.2102,0.0543,-0.0765,-0.1709,0.2298,0.0807,-0.0474,-0.0368,0.168,0.0159,0.1,0.7729,0.1916,0.0583,0.2364,0.2096,0.1006,-0.1337,0.1959,-0.1284,0.0861,0.1082,0.2051,-0.1636,0.1565,0.2603,0.0637,0.1105,0.0746,-0.1364,-0.1157,0.209,0.1812,0.0781,-0.2625,-0.0302,0.303,0.0188,0.1658,0.128,0.3538,-0.2923,0.2614,0.2171,0.115,0.0673,0.0968,-0.2329]'),
 (14, 'การรักษาความปลอดภัยของบัญชีผู้ใช้', 'ห้ามให้ผู้อื่นใช้บัญชีผู้ใช้ของตน ควรเปลี่ยนรหัสผ่านทุก 90 วัน หากลืมรหัสผ่านให้ติดต่องานศูนย์ข้อมูลพร้อมบัตรนักศึกษา',
  'การรักษา ความปลอดภัย บัญชี ผู้ใช้ ห้าม ผู้อื่น บัญชี ผู้ใช้ รหัสผ่าน 90 ลืม รหัสผ่าน ติดต่อ งาน ศูนย์ ข้อมูล บัตร นักศึกษา',
  '[-0.0238,0.1892,-0.2081,-0.3287,-0.1085,-0.0662,0.0036,0.172,0.2736,0.1827,-0.2133,0.4816,0.3949,0.2282,-0.0457,0.065,-0.2855,-0.007,0.0785,0.1012,0.0923,-0.1984,0.183,0.2254,-0.1994,0.0205,0.0808,-0.1262,-0.1595,-0.0145,-0.1368,0.0531,0.0934,-0.3256,-0.0158,0.113,-0.3018,-0.0711,0.1866,0.0892,-0.3433,-0.0754,0.0319,0.0998,0.072,0.2556,-0.1118,-0.1688,-0.1629,0.2185,0.5091,0.1626,0.1124,0.0082,-0.3194,0.2391,0.0528,0.0393,0.0574,-0.0688,0.366,-0.0597,0.1864,0.0751,-0.3485,0.1017,-0.0616,-0.2168,0.1299,-0.1113,-0.264,0.2296,-0.1495,0.242,0.3006,0.0894,-0.0334,-0.07,0.0326,-0.1163,-0.016,0.0686,0.1706,-0.3731,0.1472,-0.0147,0.1323,-0.0555,0.017,-0.2036,-0.059,-0.0228,0.4175,-0.0816,0.013,-0.2223,-0.1404,0.1516,-0.3908,0.1116,-0.1558,0.3712,-0.1617,-0.0249,0.2334,0.0264,0.261,-0.1442,-0.0123,0.151,0.1443,0.3065,0.1895,-0.1431,0.0561,0.1722,-0.0157,0.4086,-0.0319,0.5332,-0.0469,-0.1375,-0.0711,-0.2426,-0.262,-0.018,0.0728,0.1454,-0.3937,0.1735,0.0424,-0.1135,-0.1933,-0.1381,0.1232,-0.2124,-0.3241,-0.0262,0.2833,0.0457,0.2579,0.0551,0.0753,0.424,0.2911,0.4413,0.0668,0.1742,0.0351,-0.0925,0.0868,0.1013,0.305,-0.392,-0.1047,-0.0869,0.3271,-0.0741,-0.1222,-0.1197,0.1104,-0.1408,0.2172,0.014,0.3756,-0.0335,0.243,-0.1625,-0.0698,0.1665,0.1972,0.0158,0.0337,-0.1783,0.1796,-0.0924,0.1487,-0.1587,-0.175,-0.1769,-0.4911,-0.1183,-0.2423,-0.1285,0.1632,-0.2233,0.3285,-0.0705,-0.168,-0.0801,-0.1596,-0.2097,0.0445,-0.0486,-0.0031,-0.1784,-0.2551,-0.2727,-0.0303,-0.1826,-0.3059,0.0674,-0.2145,-0.1326,0.1861,0.0661,-0.3099,0.1014,0.3339,-0.2477,-0.0485,0.2917,-0.162,-0.0979,0.2189,-0.0729,-0.2278,0.1915,0.1889,0.1989,0.1709,0.024,0.103,-0.0655,-0.1376,-0.3856,-0.24,0.1312,0.0375,0.2483,0.0432,0.1127,-0.6934,-0.1687,0.1213,-0.1372,-0.1866,-0.1861,-0.127,-0.0554,0.1042,0.1532,-0.3821,-0.0964,0.0306,0.0727,-0.1792,0.0463,0.0643,0.1873,-0.197,-0.0422,-0.0611,-0.1056,-0.0862,-0.0713,-0.0765,0.48,-0.1222,-0.4188,-0.096,0.151,-0.1241,0.4528,0.5271,0.0485,-0.1868,-0.2413,-0.1055,-0.0616,0.11,-0.1953,0.233,0.2121,0.0609,-0.3536,0.1254,-0.0961,-0.0336,0.2147,-0.0814,-0.3038,0.2271,-0.3158,0.2761,-0.0222,0.0103,0.1409,-0.0405,-0.2623,-0.138,0.1534,-0.0867,-0.0716,0.0077,0.0292,-0.1574,-0.0566,0.0362,-0.1439,-0.0969,-0.0775,-0.1531,-0.1937,-0.1007,-0.0773,-0.1618,0.24,-0.0775,-0.1175,0.4103,-0.269,0.3911,-0.0218,-0.041,0.065,-0.0441,-0.2267,-0.0017,0.0487,0.022,-0.1679,0.2049,0.448,-0.0379,0.0516,0.0551,-0.2223,0.0651,0.0685,0.0124,0.0049,-0.0904,-0.2862,-0.1228,-0.0002,-0.0115,-0.1175,0.0647,0.1608,-0.1192,-0.0361,-0.0593,-0.0382,-0.1386,0.3523,0.3678,0.515,0.1333,-0.3349,-0.1523,0.1289,0.0251,-0.0022,-0.0035,-0.1329,-0.0208,-0.2821,0.0397,-0.029,0.0348,-0.0708,0.108,0.2045,-0.2172,-0.2137,0.2526,0.0065,-0.0017,0.2102,-0.3029,-0.1456,0.2565,0.0301,0.118,-0.0026,0.4249,-0.0997,0.0724,0.112,-0.115,-0.015,-0.2894,-0.1364]'),
 (15, 'การพักการเรียน', 'นักศึกษาที่จำเป็นต้องหยุดเรียนชั่วคราวยื่นคำร้องขอพักการเรียนได้ครั้งละไม่เกิน 1 ภาคเรียน และต้องชำระค่ารักษาสภาพนักศึกษา 500 บาท',
  'พัก การเรียน นักศึกษา จำเป็นต้อง หยุด เรียน ชั่วคราว ยื่น คำร้องขอ พัก การเรียน 1 ภาคเรียน ชำระ ค่ารักษา สภาพ นักศึกษา 500 บาท',
  '[0.0946,0.0644,0.0858,-0.0025,0.1832,-0.0492,-0.0613,0.1302,0.2266,0.0185,0.0905,0.1704,0.1054,0.115,-0.0195,-0.0987,0.2117,0.0007,0.1862,0.2255,-0.0378,-0.1457,0.0618,0.3731,0.1863,0.0122,0.1443,-0.0416,0.0438,0.0094,0.1756,-0.0248,-0.104,-0.1711,0.1805,0.2487,-0.1467,-0.0654,-0.1045,0.1,-0.1991,-0.0077,-0.1537,0.0013,0.1068,-0.0506,-0.2001,-0.2113,0.0364,0.0865,0.0785,0.0486,0.1506,0.048,-0.2816,-0.0413,0.353,-0.173,-0.2927,0.1564,-0.3228,-0.0971,-0.0236,0.0571,-0.2255,0.1969,-0.0215,-0.089,0.1472,0.0808,-0.3486,-0.0919,-0.0265,0.0443,0.1402,0.3093,0.1315,0.1443,0.3969,-0.2012,0.0397,-0.1701,0.0854,-0.1532,0.0096,-0.1733,0.2229,0.2882,0.142,-0.1526,0.1568,0.1966,0.3462,0.0695,-0.2117,0.0219,-0.0878,-0.033,-0.0016,0.2978,0.0343,0.2547,0.179,0.063,-0.1618,0.1125,0.2102,-0.4109,0.0804,-0.136,-0.0031,0.0412,0.1722,0.1047,-0.133,0.2935,0.2896,0.042,0.1151,0.349,-0.0022,-0.0037,-0.0273,-0.2016,-0.1401,-0.3496,-0.0672,0.0073,-0.0639,-0.0816,0.1265,0.1082,0.0082,-0.2258,-0.036,0.149,-0.0346,-0.2465,-0.0831,-0.1942,0.3743,0.1187,-0.0919,0.1083,0.027,0.1217,0.165,0.2339,0.2204,-0.1572,0.1254,0.1291,0.0462,0.0262,-0.088,-0.1341,0.056,-0.1375,0.1049,-0.0262,-0.2142,0.05,0.1539,-0.0952,0.1175,0.3581,0.0963,-0.2109,-0.2421,0.0762,0.3512,0.0158,0.1218,-0.2747,0.1624,0.025,-0.0985,0.2571,-0.26,-0.1425,-0.2137,-0.1723,-0.2826,-0.3065,0.0667,-0.1589,-0.112,-0.4596,0.1496,0.0955,-0.2068,-0.0746,0.0879,-0.2241,-0.1468,0.0329,-0.0183,-0.3904,-0.138,0.0399,-0.0728,0.0505,-0.1314,-0.0901,-0.1397,0.0211,0.0943,-0.203,0.5224,-0.3277,0.0266,-0.0895,0.3091,0.1259,0.1988,0.0052,-0.0161,0.1242,0.0683,-0.028,-0.0227,-0.0931,0.3653,-0.1497,0.0486,0.0913,-0.3165,0.0887,0.3237,-0.0596,0.0483,-0.085,-0.2622,0.2139,-0.3381,-0.1765,-0.0541,0.2095,-0.4562,-0.0177,-0.1149,0.0054,-0.0554,-0.1352,-0.0486,-0.0916,-0.1001,0.0984,0.1831,-0.0837,0.0426,-0.2289,-0.1593,-0.0867,0.1109,-0.0287,0.0887,-0.0404,0.0177,-0.38,-0.1107,0.0357,-0.1327,0.5936,0.2898,-0.3385,-0.1716,-0.2701,0.0788,-0.1102,0.0275,-0.3359,-0.0095,0.1073,0.1084,-0.2357,0.1841,0.2404,0.1847,0.0487,-0.1622,-0.1828,-0.099,-0.0208,0.0389,-0.0382,0.115,0.0415,0.0457,-0.0007,-0.0952,0.0031,-0.3594,-0.0585,-0.0584,-0.1061,-0.1228,-0.3938,-0.0268,0.1532,0.0769,0.1355,-0.0404,-0.0221,-0.0196,-0.3716,0.1577,0.0517,-0.1652,-0.1559,0.0431,0.0914,0.1559,0.0298,0.1898,0.0806,0.1035,-0.2242,0.0824,-0.2626,-0.1594,-0.2357,0.053,0.2355,-0.0133,0.0131,0.0625,-0.2193,0.1019,-0.1147,0.1726,-0.1801,0.0858,0.0876,-0.1086,0.2892,-0.1386,0.1505,-0.0123,0.2785,-0.118,0.033,-0.1533,0.083,-0.1918,0.1888,0.0726,0.5563,-0.2465,-0.4122,-0.0927,0.0504,-0.1095,-0.2819,0.0634,-0.1719,0.2897,0.0193,0.3395,0.135,-0.2159,-0.0522,0.1009,0.0697,0.2839,0.0017,-0.4734,0.0095,-0.0374,0.1191,-0.0044,-0.0153,0.1283,-0.1963,0.2317,-0.1113,0.2492,0.0502,-0.3793,0.0926,0.2623,-0.0349,-0.1288,0.1022]'),
 (16, 'ประกันอุบัติเหตุ', 'นักศึกษาทุกคนได้รับความคุ้มครองประกันอุบัติเหตุตลอดปีการศึกษา เบิกค่ารักษาพยาบาลได้ไม่เกิน 20,000 บาทต่อครั้ง ติดต่องานพยาบาล',
  'ประกัน อุบัติเหตุ นักศึกษา คุ้มครอง ประกัน อุบัติเหตุ ปีการศึกษา เบิก ค่ารักษาพยาบาล 20,000 บาท ติดต่อ งาน พยาบาล',
  '[0.0937,0.1656,0.0526,-0.1214,0.2256,-0.0002,0.1829,0.4308,0.2077,0.3291,0.3261,0.1586,0.359,0.2201,-0.2371,-0.0282,-0.0247,-0.1631,0.114,0.136,-0.2483,-0.0968,0.2799,0.0211,0.0425,-0.0554,0.0241,0.1196,-0.0873,-0.1359,0.1887,-0.2842,0.0263,-0.2239,-0.197,-0.1385,-0.1744,0.1711,0.1426,0.1529,-0.2981,0.1153,-0.209,-0.0715,0.0794,0.1004,-0.1387,-0.1635,0.0025,0.0041,0.1647,0.0964,0.0465,0.1124,-0.17,-0.2303,0.0062,-0.2476,-0.1584,0.1057,-0.1038,-0.0141,0.2166,0.1253,-0.2254,0.0117,0.1072,-0.0185,0.2636,-0.1561,-0.1,-0.0237,0.1228,0.0678,0.1514,-0.0068,0.0625,0.1557,0.1566,-0.0133,0.1028,-0.274,0.2049,-0.1078,0.1951,-0.1211,0.1764,0.2676,-0.1909,-0.0574,-0.024,0.0302,0.204,-0.1421,-0.01,0.3254,-0.3316,-0.121,-0.0357,0.2887,-0.0606,-0.1265,-0.0012,0.0284,-0.1248,0.1908,0.0815,-0.3813,-0.0179,0.076,0.0768,0.0225,0.2883,0.3001,-0.167,0.0852,0.2437,-0.0771,0.2068,0.1492,0.025,0.0959,-0.1298,-0.3362,0.0911,-0.1553,0.2237,-0.0404,-0.0663,-0.0558,0.0456,0.0233,-0.0268,-0.1284,-0.0781,-0.0917,0.0939,-0.0358,-0.2886,-0.1368,0.1793,-0.0759,0.088,0.2819,-0.067,0.3283,-0.2515,0.2685,0.1448,-0.0062,0.1293,-0.0036,0.042,0.0674,-0.092,0.1895,0.2552,0.0493,0.1976,0.0102,-0.1656,0.0097,0.1478,-0.1597,-0.2363,0.1285,-0.089,-0.1917,-0.1647,-0.0584,0.0599,0.1054,-0.0497,0.0572,0.0218,-0.0311,-0.2206,-0.001,-0.1486,-0.1386,-0.3596,-0.1199,-0.247,-0.0988,0.1113,-0.1445,-0.1435,-0.2223,-0.0115,0.1641,0.0224,-0.1405,-0.0891,-0.1311,0.0489,0.0159,0.2181,-0.0962,0.1536,0.032,0.0925,-0.0239,-0.2147,-0.0439,-0.1845,-0.0778,0.1221,-0.0113,-0.0997,-0.1852,-0.0803,0.135,0.5363,0.0587,0.0851,0.3262,-0.2504,-0.0872,0.1998,0.0029,-0.0569,0.0461,0.1013,-0.1422,0.0419,0.0699,0.0107,-0.0132,0.0848,-0.2035,-0.1034,-0.1584,-0.059,0.0817,-0.2057,0.1225,-0.194,0.3049,-0.1979,-0.0253,-0.0653,-0.1573,-0.1496,-0.2274,-0.0822,-0.1086,0.2228,0.4021,-0.1175,0.1326,-0.2358,-0.09,-0.0676,-0.3114,-0.0502,0.0033,0.0809,-0.0109,-0.1417,-0.3308,0.1379,-0.0394,-0.0243,0.113,0.0545,-0.22,-0.1199,-0.2275,-0.1515,0.0118,0.4194,-0.3609,-0.0081,0.0721,-0.0227,0.1426,-0.0213,0.3565,0.0038,0.3392,-0.0382,-0.0293,-0.1754,0.0676,0.1602,0.1675,-0.0354,0.0847,-0.1008,0.1256,0.0838,-0.0351,-0.1827,-0.004,0.1243,0.0422,-0.3761,-0.1953,0.0065,0.1564,-0.1051,0.2318,-0.0451,0.3549,-0.0294,-0.2728,0.1615,0.2307,-0.1712,-0.1461,0.2383,-0.2956,-0.037,0.0635,-0.1449,0.3486,0.0642,-0.3527,-0.1551,-0.1785,-0.0258,-0.039,0.0948,0.0277,-0.3199,-0.0277,-0.2786,0.003,-0.0694,-0.0131,0.113,-0.086,-0.0802,0.2448,-0.0339,0.104,-0.1582,0.4912,0.1102,0.2062,0.1101,0.0613,-0.0371,0.0234,-0.089,0.2388,0.0333,0.0852,-0.1546,0.1115,-0.1288,-0.3784,-0.0065,0.0887,-0.0441,-0.1811,0.3551,-0.2438,0.3754,-0.0745,-0.1086,-0.1258,0.0331,-0.0308,-0.013,-0.0069,-0.3213,-0.1078,-0.0953,0.1951,0.145,-0.0522,-0.159,-0.0927,0.0641,-0.0447,0.088,-0.074,-0.1847,0.1208,0.0697,0.0591,0.0698,0.1047]');

-- คำถามตัวอย่างที่แปลงเป็น Embedding ไว้แล้ว (เบราว์เซอร์ไม่มีโมเดล AI จึงเตรียมไว้ล่วงหน้า)
CREATE TABLE questions (
  q_id      INT PRIMARY KEY,
  question  TEXT NOT NULL,
  tokens    TEXT NOT NULL,
  embedding vector(384) NOT NULL
);
INSERT INTO questions VALUES
 (1, 'ถ้าจ่ายค่าเทอมไม่ทัน แบ่งจ่ายได้ไหม', 'จ่าย ค่า เทอม แบ่ง ไหม',
  '[0.0811,0.0148,0.0602,-0.1161,0.092,-0.1016,-0.0301,0.0694,0.0716,-0.1277,0.2522,0.1994,-0.041,0.1087,-0.1821,-0.1562,0.0918,0.0891,-0.0744,0.1319,-0.194,-0.0338,0.042,0.2628,0.4218,0.0891,-0.1761,0.0277,-0.2158,-0.063,0.0484,-0.2217,-0.2413,-0.0886,-0.0021,0.0755,0.0644,-0.037,0.0524,0.1191,-0.1715,-0.0367,-0.3581,0.1119,0.1436,0.0564,-0.0818,-0.1819,-0.232,0.0476,0.1707,-0.0396,-0.0566,-0.0088,-0.2075,-0.0121,0.3316,-0.039,-0.2973,0.1988,-0.3375,-0.085,-0.0053,0.078,-0.1406,-0.0935,-0.0189,0.0554,-0.1116,0.4103,-0.0675,-0.1034,-0.1428,-0.0223,0.164,0.2847,-0.0806,0.0395,0.3402,-0.0944,-0.2228,-0.1348,-0.1,-0.1452,0.0547,-0.0511,0.232,0.2959,0.0508,-0.3415,0.3536,-0.0326,0.2471,0.0708,-0.03,0.1591,-0.0184,0.0995,-0.0269,0.329,-0.0185,0.112,-0.1791,-0.1546,0.0544,-0.0504,0.1447,-0.1401,-0.0106,-0.2368,0.0232,-0.019,0.2753,0.2417,-0.2005,0.3088,-0.0596,0.0005,0.1514,0.0803,-0.1155,0.0958,-0.0836,-0.163,-0.1565,-0.3919,-0.0331,0.2124,-0.0276,-0.1807,0.0988,-0.1854,-0.1135,-0.1524,-0.0293,0.1955,0.066,0.1341,-0.1268,0.1272,0.1845,0.2718,-0.1461,0.36,-0.0972,0.1946,0.328,0.2851,0.2302,-0.1962,-0.0595,0.138,-0.0496,0.0939,-0.2256,-0.0418,-0.026,-0.0484,-0.1391,-0.0275,-0.1227,0.0225,0.0112,-0.1453,0.1844,0.2972,0.2659,-0.0987,-0.0354,-0.0844,0.169,0.09,-0.1472,-0.159,0.169,-0.2207,-0.3196,0.2069,-0.0394,-0.1189,-0.0681,-0.0575,-0.1429,-0.1108,-0.0271,0.0066,-0.2139,-0.3643,0.0652,0.1212,-0.0423,-0.0363,-0.0795,-0.093,-0.1852,-0.0238,0.0569,-0.2135,0.0869,0.0701,-0.1894,-0.0839,0.1847,-0.1842,-0.2105,-0.032,0.1317,-0.3127,0.1926,-0.0425,-0.054,-0.1318,0.375,0.1699,0.1093,-0.0204,-0.1467,0.1419,-0.06,-0.1472,-0.196,-0.2169,0.3947,-0.2387,-0.1253,0.0297,0.0592,0.1479,0.1841,-0.0768,0.107,-0.2295,0.0596,0.2032,-0.3122,-0.1971,-0.0318,0.2148,-0.095,-0.01,-0.3562,0.0439,0.0739,-0.0819,0.107,0.0288,-0.0616,0.2364,0.0514,-0.0026,0.0409,-0.2643,-0.0934,0.0093,0.236,-0.1518,-0.1439,0.0132,0.0338,-0.175,0.0851,-0.0051,-0.0787,0.1005,0.1026,-0.224,-0.0545,-0.1898,0.0998,-0.264,-0.0501,-0.4254,0.2177,0.1713,-0.041,-0.1474,0.3492,0.2459,-0.0478,0.2912,0.0163,-0.1152,-0.0789,0.24,0.024,-0.132,0.1618,0.1264,0.282,0.0427,0.1097,0.1495,0.0239,0.0209,-0.0359,-0.096,-0.1704,-0.2452,0.1719,0.2948,-0.1154,0.3568,-0.1023,-0.0331,0.1103,-0.1406,0.0622,0.0113,0.0789,-0.1021,0.0841,0.0414,-0.0753,0.1021,0.2605,0.103,0.0662,-0.0316,-0.073,-0.2372,0.0047,-0.0237,-0.0208,0.2958,-0.0793,-0.0399,-0.0295,-0.2071,-0.0308,0.1139,-0.0711,-0.1099,-0.0957,0.0262,0.0606,0.1046,-0.1117,0.16,-0.155,0.2102,-0.0611,0.2522,-0.0329,0.1093,-0.2491,0.0351,0.2313,0.4748,-0.0646,-0.0702,0.1,0.097,-0.1847,0.0222,0.1056,-0.2307,0.1948,-0.1367,0.1519,0.1801,-0.1774,-0.0201,-0.0249,0.2339,0.1833,-0.1094,-0.5174,-0.0513,0.0308,0.1382,0.0406,-0.0152,-0.2282,-0.2497,0.17,-0.3105,0.1684,-0.0432,-0.3879,0.1745,0.2662,-0.2649,0.0977,-0.0373]'),
 (2, 'ไม่สบายในวันสอบต้องทำอย่างไร', 'สอบ ทำ',
  '[0.2835,0.1544,0.0017,0.2684,0.0688,-0.179,0.1607,0.0937,-0.2248,-0.1549,-0.163,-0.0159,-0.0563,0.2713,-0.0054,-0.2027,0.1652,-0.2315,-0.0236,0.1693,-0.1541,0.0944,0.0672,0.0278,-0.0371,0.3372,0.333,-0.0373,-0.0367,-0.2006,-0.2608,-0.2294,0.1055,-0.1781,0.1174,0.0998,0.0604,0.1735,0.136,-0.1024,0.009,-0.1648,-0.1785,0.1973,0.2571,-0.0871,0.1685,-0.0994,0.1295,0.0727,0.0026,-0.0052,0.0675,-0.2756,-0.2399,0.0491,0.3384,0.0172,-0.0814,0.1853,-0.2312,0.1527,-0.0398,0.0999,0.1332,-0.0217,-0.0727,-0.1732,-0.0812,0.3046,-0.1001,-0.0046,0.0675,0.2444,0.2161,-0.192,-0.0245,-0.1699,0.1241,0.0974,-0.0954,-0.0124,0.1067,0.131,0.0757,0.0191,-0.0241,0.5775,-0.1609,-0.2042,0.4634,-0.0362,0.1,0.0965,0.2931,-0.0441,0.081,0.1561,-0.3402,0.356,-0.0131,0.0689,-0.1215,0.1119,-0.0673,0.0511,-0.0101,-0.45,-0.1459,-0.1206,-0.0618,-0.0485,0.0803,-0.0557,-0.0422,0.2495,-0.0716,0.2305,-0.258,0.3078,-0.1152,-0.2569,-0.0215,-0.105,0.1516,-0.0516,0.2389,-0.1242,0.0936,0.043,-0.0987,0.3109,-0.0317,-0.0891,-0.1228,-0.1067,0.2077,0.1902,0.4541,-0.1657,-0.2441,0.0718,-0.173,0.1039,0.0619,0.0236,-0.414,0.123,0.1781,-0.3919,0.0779,0.2382,-0.0137,0.3675,-0.3413,-0.0452,-0.0243,-0.0191,0.0156,-0.3456,-0.0152,0.1444,-0.3252,-0.0018,0.1708,0.2662,0.0545,-0.0603,-0.107,0.1333,0.2468,-0.1416,0.0502,0.0389,0.1113,0.0558,-0.1441,0.1166,-0.2713,-0.1248,0.4689,-0.0632,-0.3614,0.0201,0.3391,-0.2314,-0.1166,-0.0523,0.1578,-0.019,-0.2062,-0.2243,-0.0341,0.0762,-0.3108,-0.0798,-0.149,-0.2378,-0.1584,0.1962,0.1003,-0.2072,0.1979,-0.1392,0.2592,-0.3058,-0.2064,-0.3993,0.4574,-0.0096,-0.0563,-0.0894,0.3305,-0.1903,0.008,0.1461,0.0023,0.2092,-0.183,0.2105,-0.1012,-0.1624,0.1616,-0.3328,0.0208,-0.078,-0.2153,0.0925,0.2009,0.1273,0.2513,0.1912,0.0099,0.139,-0.1672,-0.274,-0.3702,-0.0431,-0.0315,0.1044,-0.3285,0.2179,0.0548,0.166,-0.0311,0.1593,-0.0467,-0.0053,0.0291,0.2999,-0.0687,-0.0921,-0.1616,0.0623,-0.2496,-0.0364,0.1542,-0.1506,-0.037,0.0502,0.0351,-0.1069,-0.2045,-0.0552,-0.0562,-0.0155,0.1273,-0.0641,0.0707,0.1807,-0.2682,-0.2756,-0.0898,0.197,0.0472,-0.0232,-0.0559,0.3322,0.1841,0.072,-0.0802,-0.3728,-0.248,0.0768,0.1965,-0.0831,-0.1238,-0.1552,0.2952,-0.0402,-0.2415,0.3514,0.275,-0.1237,-0.2912,-0.1158,-0.0388,-0.1532,0.2291,-0.1175,-0.0864,-0.1026,-0.1404,-0.2262,0.1021,-0.1415,-0.0281,-0.1089,-0.2646,0.0813,-0.0727,0.1702,-0.0121,0.0023,-0.0142,0.0537,-0.205,0.1726,0.1904,-0.4716,0.0632,-0.1348,-0.0928,-0.0145,0.0062,-0.3794,0.0984,-0.1759,-0.0032,0.0337,-0.0281,-0.0278,-0.1635,-0.0899,0.001,0.224,-0.1574,0.098,-0.0363,-0.0914,0.1743,0.0045,-0.1958,0.0212,0.3008,0.1277,0.0283,-0.0556,-0.0624,0.0728,0.1326,0.1126,-0.0707,-0.2253,0.1712,-0.0595,0.0895,0.1923,0.3477,0.0338,-0.0944,0.0245,-0.0657,0.162,0.0723,-0.2721,-0.2937,0.1882,-0.0266,-0.0844,0.0018,-0.0997,0.173,-0.1129,0.1453,0.1614,-0.0171,0.3504,-0.1036,0.0711,0.2906,0.1294,-0.0886,-0.0811]'),
 (3, 'DB301', 'db 301',
  '[-0.0604,0.1004,-0.569,-0.2474,-0.2194,-0.2513,-0.3466,0.2657,-0.1113,0.2927,0.0294,-0.4949,0.5551,-0.3637,-0.0236,-0.1691,0.0442,-0.0706,0.2899,-0.2189,-0.4368,0.0412,-0.0869,-0.186,0.1507,-0.1363,0.2166,-0.154,-0.4051,-0.2204,0.1564,0.138,0.1515,-0.0028,0.3668,-0.3042,-0.2376,-0.0779,-0.1224,0.0739,0.0744,0.2023,0.1389,0.1382,0.1012,0.0715,-0.4099,0.2137,0.1922,-0.0211,0.0657,0.1721,-0.3611,-0.0234,-0.299,0.1236,-0.1083,0.3745,-0.5089,0.0792,0.3196,-0.3302,-0.2485,-0.0403,-0.1451,0.3041,0.1907,-0.2278,0.2999,0.1219,-0.6976,-0.118,-0.2579,0.059,-0.002,0.1583,-0.072,0.2953,0.1874,-0.1148,-0.3023,0.1398,0.0075,-0.0463,0.2368,-0.05,0.2808,0.1891,0.2293,-0.0756,-0.0592,-0.1098,-0.3596,-0.1198,-0.3752,0.0261,0.0747,0.2956,0.2982,1.5894,-0.0998,-0.0746,-0.558,0.1729,-0.2997,0.0609,0.77,-0.1169,-0.142,-0.2676,0.0521,0.165,-0.2401,-0.1989,0.0672,-0.0442,-0.2824,-0.2238,0.0509,0.1747,0.0029,-0.3197,-0.1742,0.258,0.4725,-0.6165,0.0174,-0.1646,0.2996,-0.177,0.366,-0.1066,0.2142,0.3869,-0.4,-0.2141,0.0958,0.1001,-0.2719,-0.5752,0.3153,-0.0501,0.071,-0.3503,-0.1075,0.402,-0.2167,-0.2964,-0.1798,0.195,0.4643,-0.0378,0.2206,0.4557,-0.194,0.1716,0.3301,0.0948,0.2964,-0.2766,-0.1044,0.1411,-0.1872,0.049,0.1657,-0.2947,0.0201,-0.0197,0.0682,0.3579,-0.2918,-0.041,-0.2231,-0.1539,0.2454,-0.0703,0.0357,-0.1395,-0.1407,-0.21,-0.0136,0.2516,0.0971,-0.353,-0.0533,0.1335,-0.1497,0.1717,0.2333,-0.2511,-0.4758,-0.3103,0.1492,-0.1422,0.0058,-0.3757,0.2831,-0.6212,0.1399,-0.1313,0.0352,0.1774,0.0065,0.4584,0.2997,-0.1104,-0.1516,0.083,-0.3508,-0.3859,-0.2583,-0.0514,-0.1656,0.0613,-0.131,-0.501,0.0081,-0.1056,0.4609,-0.016,0.1562,0.0443,0.157,-0.2646,0.1676,0.2634,-0.2946,-0.2677,-0.098,-0.0811,0.5659,-0.374,-0.297,-0.0459,0.0582,0.0746,-0.2997,0.0292,0.0748,-0.2201,-0.3156,-0.3649,-0.2721,0.1342,-0.0563,0.0578,-0.1139,0.218,0.1172,0.1681,-0.6409,-0.1984,0.3341,0.2009,0.1314,0.1728,0.0687,0.5942,-0.0856,-0.308,0.4711,-0.0088,-0.0317,-0.0131,0.2912,-0.1338,0.0028,0.3018,0.2972,-0.1333,0.1472,0.3071,0.2555,-0.0191,-0.0243,-0.0916,0.5312,0.4401,0.4324,0.2253,0.2025,-0.0143,0.4109,-0.1378,0.1442,-0.216,-0.3028,0.1806,-0.2895,0.395,-0.1955,0.2928,-0.2614,-0.2736,0.0818,-0.4645,-0.0895,0.0189,-0.1025,-0.1561,-0.4404,-0.1087,0.1737,0.1301,-0.4223,-0.0637,-0.1391,0.2353,0.3304,-0.2046,0.219,-0.1626,-0.0662,0.0931,-0.3282,0.143,-0.4404,0.4081,-0.313,-0.4658,0.0482,-0.3644,-0.0716,0.3158,0.46,-0.0221,-0.2492,0.1353,-0.1336,-0.0864,0.4253,-0.1707,-0.0211,-0.1022,0.3967,-0.2384,0.1892,-0.118,-0.0799,-0.2517,0.0601,0.1361,0.1097,-0.1505,0.2006,0.0979,-0.062,0.8635,0.3486,-0.089,0.2147,0.3022,0.3959,-0.1724,-0.1567,0.1462,0.0017,0.4365,0.3158,-0.2379,0.2813,0.3679,-0.1573,0.1649,0.2203,-0.1997,-0.083,0.1844,0.4,0.1084,-0.423,0.1009,0.38,0.2342,-0.274,-0.1533,0.1485,-0.3759,0.098,0.3038,0.2203,0.1371,0.0812,-0.2972]'),
 (4, 'ลืมรหัสผ่านเข้าระบบ', 'ลืม รหัสผ่าน ระบบ',
  '[0.0169,0.0448,-0.065,-0.128,-0.0111,-0.0224,0.1211,0.0882,0.0731,0.1235,-0.0323,0.0665,0.2584,-0.1576,0.0638,-0.0185,0.0061,0.0642,0.0798,0.051,-0.0882,-0.1821,-0.1145,-0.0002,-0.1543,0.0177,-0.1486,0.0319,-0.087,-0.1094,-0.0235,-0.0827,0.0475,0.0368,0.0999,0.0025,-0.149,-0.0728,-0.0821,-0.1593,-0.1427,-0.088,-0.0911,0.0905,-0.1217,0.0716,0.0077,0.0003,0.2467,-0.0039,0.0413,0.0368,-0.0166,0.0484,0.0604,0.1786,0.1995,0.1414,-0.1167,0.1431,-0.0702,-0.1503,-0.4128,0.2175,-0.2181,0.22,-0.0467,-0.0554,0.0019,-0.1858,-0.1544,-0.0164,-0.0623,0.1854,0.0648,0.031,-0.0658,0.0347,0.1182,0.0373,-0.0173,0.2241,-0.0577,0.1786,-0.0962,0.2023,0.0286,0.1752,0.0427,-0.2284,-0.1952,-0.1919,0.5189,-0.0495,0.0949,-0.1764,0.0362,-0.1223,-0.0617,0.6055,-0.0766,0.1681,0.055,-0.0211,-0.0203,0.0953,0.1627,0.0269,0.001,-0.1997,-0.0651,-0.0452,0.0713,0.0077,0.008,0.0474,-0.226,0.1549,0.1585,0.0694,0.035,-0.0855,0.1669,-0.0899,0.0643,-0.4876,0.1104,0.17,-0.1652,0.0424,-0.0171,-0.0331,-0.1302,-0.0892,-0.0123,-0.097,-0.1939,0.1072,0.1793,0.0327,-0.0116,-0.0618,0.0635,0.1193,0.1124,0.0576,0.086,-0.0506,0.0456,-0.1067,0.1139,0.1169,0.2234,0.0376,-0.2817,0.013,0.2456,0.1244,0.0972,-0.0241,-0.1089,-0.1412,-0.0499,-0.201,0.1914,0.1,-0.0095,-0.0371,0.0248,0.0389,0.0249,-0.0005,-0.1038,-0.1434,0.0901,-0.1822,0.2706,0.0873,-0.1511,-0.0586,0.0401,-0.1061,-0.2335,-0.0878,-0.1028,0.0561,0.1287,-0.0123,-0.062,-0.1076,-0.1212,0.0224,0.0854,-0.0413,-0.1208,-0.136,-0.0952,0.1094,-0.0025,-0.0409,-0.1996,0.0908,-0.0241,-0.1895,0.221,0.0617,-0.1519,-0.1385,0.0781,-0.1246,-0.0077,0.1421,0.1865,0.0344,0.0056,-0.2052,-0.1816,0.2326,-0.2163,0.0081,-0.0049,0.2893,0.0425,-0.3281,0.0689,-0.2813,-0.0162,-0.151,-0.0508,0.0434,-0.0033,0.0536,-0.1177,0.1077,-0.0184,0.0314,0.1743,0.0706,-0.2118,-0.0853,0.0239,0.0411,-0.203,0.1364,0.0223,0.11,-0.217,0.1164,0.167,0.2143,-0.0735,0.0746,-0.0565,0.0091,-0.052,0.0239,-0.1922,0.0759,-0.0001,-0.1067,0.0811,0.1318,-0.0397,0.1443,0.204,-0.1127,-0.3639,0.2742,-0.0456,-0.0071,-0.0081,-0.1046,0.0887,0.0992,0.0904,-0.2272,0.1928,-0.1159,0.1601,0.3046,0.1543,-0.2728,0.0154,-0.2756,0.0581,-0.1882,0.0468,-0.0348,0.044,-0.1028,-0.0697,0.3426,0.0686,-0.1218,-0.1065,-0.2007,0.116,0.0848,0.0253,-0.0841,0.0065,-0.1672,-0.1257,-0.2008,0.2298,-0.1444,0.0455,-0.0784,0.2233,-0.0451,0.123,0.0334,0.0028,-0.1576,0.0319,0.0126,0.1158,0.0791,-0.0716,-0.4253,0.1297,-0.084,0.0356,0.175,0.2054,0.1909,-0.1261,-0.2048,-0.0383,-0.0635,-0.0858,0.0588,-0.1139,-0.0898,-0.0201,0.1496,-0.0804,0.0538,-0.0477,-0.0041,-0.0548,0.0173,-0.0396,0.025,-0.0169,0.023,0.1392,0.1482,0.2298,0.0642,-0.035,0.0022,-0.0944,-0.035,-0.16,0.1728,0.0043,0.0487,0.0613,-0.1745,0.2803,0.1313,0.0068,0.0335,-0.4219,0.0483,0.1068,-0.0696,0.1646,0.0942,0.0061,-0.1184,-0.0513,0.1111,0.253,0.0762,0.0932,-0.135,-0.1737,0.1892,-0.0635,0.0672,0.0763,0.0416]'),
 (5, 'อยากได้ทุนเรียน เกรดต้องเท่าไร', 'อยากได้ ทุน เรียน เกรด',
  '[0.3978,0.1179,-0.0195,-0.0483,-0.1657,0.0584,-0.1091,0.1237,0.0507,0.0075,0.0573,-0.1953,-0.0954,0.1215,-0.0064,-0.0521,-0.0008,-0.1122,0.0406,0.0846,-0.0765,-0.1062,0.1335,-0.1352,0.2567,-0.0957,0.0778,-0.0543,-0.0127,-0.0172,0.0032,-0.1735,0.2674,-0.0093,-0.1565,0.2506,0.0235,0.0678,0.0405,0.159,-0.1313,-0.1659,0.0497,0.2462,0.1157,-0.2123,-0.1952,-0.1672,0.0763,0.0488,-0.0351,-0.1707,-0.1425,0.2221,-0.1308,-0.0063,0.1737,-0.0076,-0.1635,0.1695,-0.4096,0.0819,0.1559,0.0719,-0.2996,-0.0825,-0.0351,0.2708,-0.1156,0.1877,-0.0353,-0.2686,-0.119,0.2516,0.1296,0.2579,0.117,0.1235,0.3489,-0.1276,-0.1198,-0.2237,0.0141,-0.1276,0.1842,0.082,-0.0768,0.2652,0.0271,-0.0182,0.1486,-0.1524,0.0579,-0.1185,-0.0133,0.0437,-0.057,-0.301,-0.0585,0.2795,-0.2164,-0.0125,0.094,-0.3039,-0.1427,0.1644,-0.0551,-0.0585,0.1031,-0.1266,0.0863,0.011,0.1698,0.0186,-0.0149,0.181,-0.0997,-0.0352,0.3121,0.2629,-0.0426,0.0218,-0.0373,-0.2974,-0.1117,-0.2594,0.0009,0.0445,-0.039,0.0065,0.0519,0.2266,-0.1241,0.1201,0.0197,-0.1127,-0.0845,0.0541,0.0212,0.1607,0.07,0.4274,0.0778,0.1804,-0.3131,0.2752,-0.1826,0.1273,0.1029,-0.0472,0.0519,0.0512,0.1749,-0.1952,-0.1479,0.0238,0.1259,0.0268,0.2383,-0.0787,-0.3707,-0.1574,0.1844,-0.106,0.2015,0.0513,0.0293,-0.0576,-0.0799,-0.0027,0.4371,-0.0239,-0.0068,0.1624,0.2098,-0.072,-0.1183,0.1687,-0.1195,-0.1308,-0.0667,0.0118,0.1518,-0.1395,-0.0526,-0.1065,-0.1058,-0.2954,-0.0278,0.1562,-0.0329,-0.0428,-0.2648,-0.0554,-0.2536,-0.0124,0.3414,-0.2004,-0.0553,-0.0942,-0.2098,-0.1442,0.0308,-0.0254,0.1494,-0.1226,0.3204,-0.0534,0.2217,0.1791,-0.0392,-0.0571,0.3969,0.1235,0.0784,-0.1177,0.0317,0.0769,-0.0631,-0.0574,-0.1377,0.0137,-0.1514,-0.1818,-0.1094,0.0539,-0.1179,0.2884,0.3655,0.0589,0.2407,-0.0746,0.1518,0.1036,-0.1044,-0.1572,0.1899,0.0597,-0.2207,-0.0705,-0.1646,-0.0734,0.0085,-0.0436,-0.0167,0.1422,-0.0767,0.1832,0.0975,-0.2354,-0.1019,-0.1779,-0.1271,0.0803,0.1039,0.0689,-0.1752,0.0424,-0.2058,-0.1602,0.1141,-0.3227,0.0172,0.2648,0.0524,-0.4581,0.0336,-0.0006,-0.1694,-0.0633,0.0759,0.0051,0.1715,0.0965,-0.1795,-0.1222,-0.0529,0.0102,0.0853,-0.1322,-0.1,-0.0294,0.036,0.1377,-0.1338,-0.0843,0.2151,0.0854,0.0672,0.0207,0.0232,0.2418,-0.5158,0.1836,0.0053,0.1516,0.0762,-0.089,-0.1218,0.1833,0.2824,0.2276,-0.1298,-0.0002,-0.2351,-0.22,-0.1768,0.1333,-0.0249,0.0913,0.1276,-0.0231,0.1634,0.0881,0.0593,0.087,-0.0586,-0.364,0.0067,-0.1362,0.0087,0.2245,-0.0771,0.2375,-0.0938,0.1661,-0.1703,-0.1006,0.0735,0.0269,0.0375,0.0661,-0.2057,0.0695,-0.1417,0.0792,-0.0537,0.2058,0.1545,0.0791,0.1352,-0.0571,-0.0476,0.0787,-0.2492,-0.0277,0.0422,0.3881,-0.2716,0.1327,-0.1071,-0.0051,-0.312,-0.2582,0.264,-0.1581,-0.0677,-0.1245,0.3536,0.0106,-0.1161,-0.115,0.1794,0.0716,-0.0901,0.0043,-0.353,0.1175,-0.0178,0.1656,0.1759,-0.0021,-0.0982,-0.4516,0.1888,0.1288,0.1041,-0.1445,-0.5659,0.0669,0.2526,-0.1002,-0.0697,-0.1231]'),
 (6, 'ยืมหนังสือได้กี่เล่ม', 'ยืม หนังสือ กี่ เล่ม',
  '[0.2874,-0.2038,-0.1923,0.0306,-0.2355,0.0747,-0.2243,0.3679,0.4883,0.0514,-0.2166,-0.0578,-0.2685,0.5284,-0.6861,0.0535,-0.1865,-0.293,-0.2522,0.308,0.0406,-0.0474,0.1636,-0.2093,0.2323,-0.0343,-0.1897,-0.3611,-0.1499,-0.1076,-0.1115,-0.0022,0.2496,-0.1361,0.0895,0.1875,-0.19,0.0986,-0.025,0.0621,-0.0845,0.0788,0.2014,0.3679,0.1639,0.0704,-0.0926,-0.3486,0.2897,0.1173,0.3056,0.1218,-0.086,0.1918,-0.063,-0.2555,-0.0896,0.0362,-0.1564,0.2357,0.1356,-0.0382,-0.1,0.088,-0.4317,0.3355,0.0266,0.1475,-0.345,0.2911,0.052,0.0547,-0.2775,0.2289,0.1404,0.1622,0.2646,-0.0223,-0.0542,-0.2091,-0.4289,-0.1464,-0.0842,-0.2941,0.0224,0.3713,-0.0071,-0.0036,-0.153,-0.1669,0.0412,-0.1314,0.5485,0.1194,-0.3664,0.2357,-0.0398,-0.2837,0.0236,0.314,-0.2122,0.4752,0.0204,-0.2511,0.1416,-0.1168,0.0434,-0.247,-0.0358,-0.2117,0.1562,-0.3103,0.2384,-0.3236,0.155,-0.0566,-0.0455,-0.0181,0.2522,0.5146,-0.0782,0.1728,0.2269,-0.1591,-0.3989,-0.2694,-0.263,-0.1334,-0.1,-0.3064,-0.0419,0.4595,-0.2193,-0.0036,0.1529,0.267,-0.2395,-0.1549,-0.0757,0.3203,0.107,0.2795,0.0961,0.2971,-0.4541,0.0638,0.0791,-0.0606,-0.1096,0.3254,0.4388,0.2942,0.1456,-0.7603,0.0075,-0.3012,0.3456,0.0667,-0.1273,-0.0431,-0.2853,-0.2598,0.0828,-0.0791,0.1379,0.0094,0.3008,0.0145,-0.3322,0.1609,0.2957,-0.3146,0.1694,0.1891,-0.1077,-0.2407,-0.0471,0.0528,-0.3543,-0.2998,-0.5165,0.5693,0.1013,0.2131,-0.3721,-0.0695,-0.0685,0.155,0.224,0.214,0.1955,0.0395,-0.2249,0.2405,-0.4184,0.1566,0.1083,-0.4278,-0.5272,-0.107,-0.322,-0.038,0.0322,-0.2629,0.162,-0.2487,0.1958,0.3741,-0.067,0.0742,0.0065,0.3463,0.0172,-0.062,0.1915,-0.3445,-0.1402,-0.1969,-0.1673,0.2568,-0.1518,-0.5441,0.1878,-0.1195,-0.0822,-0.3777,-0.2999,0.3097,0.1973,0.1865,-0.2199,0.0855,0.0875,-0.1985,0.0735,0.1286,0.1815,0.108,-0.0158,-0.1749,-0.2742,-0.4554,-0.0646,0.0225,-0.326,-0.0179,0.0932,-0.2551,0.1016,-0.3807,-0.1608,-0.238,0.0013,0.1882,0.3754,0.4516,0.0082,0.0412,0.0483,-0.2103,0.2456,-0.4972,-0.0003,0.1783,0.5424,-0.2862,0.2784,-0.3177,-0.1318,-0.0298,-0.0444,-0.2015,0.5831,-0.0504,0.255,-0.0019,-0.0889,-0.06,0.0797,-0.2009,0.313,-0.2046,0.5963,0.3362,-0.2427,-0.1148,-0.0092,-0.03,-0.0569,-0.0559,0.2027,0.2725,-0.629,0.0778,-0.3913,-0.256,0.1891,-0.1459,0.0786,0.4224,0.3405,0.0311,-0.1155,-0.1316,-0.3613,-0.0548,-0.1005,0.464,-0.0846,-0.4114,0.4759,-0.2892,0.3473,0.0799,0.3423,-0.1894,0.3407,-0.2005,0.1863,-0.087,-0.0588,0.25,0.147,0.2957,0.2551,0.2001,0.0367,0.3066,-0.0106,0.1203,0.3802,0.0644,-0.1602,-0.0015,-0.1001,-0.2756,0.1684,-0.0641,-0.0714,0.3791,0.1261,0.165,0.187,0.0056,-0.1664,-0.0635,0.2386,0.145,-0.1159,-0.0588,0.3349,0.3197,-0.4107,0.0966,-0.0746,-0.1144,-0.0319,-0.0439,0.0687,-0.0673,0.0787,-0.2096,-0.128,0.2199,-0.0531,-0.1509,-0.3903,0.0981,0.24,0.4349,-0.1128,0.0991,0.5197,-0.3927,0.0554,0.1598,0.297,-0.2682,-0.2692,-0.2465,0.2202,-0.0516,-0.1886,-0.3177]'),
 (7, 'ป่วยวันสอบปลายภาค ต้องส่งเอกสารอะไร ภายในกี่วัน', 'ป่วย สอบ ปลาย เอกสาร กี่',
  '[0.1959,0.2515,-0.1608,-0.2974,-0.0333,-0.1589,-0.0998,0.2054,0.1442,-0.1827,-0.0152,0.0627,-0.2161,0.3548,-0.3319,-0.2025,0.0534,-0.3519,-0.0931,-0.0278,0.2779,0.1506,0.0695,-0.0322,0.1485,0.0949,-0.1088,-0.1719,-0.073,-0.2362,0.013,-0.0876,-0.0688,-0.1724,0.1898,0.1877,0.0837,0.086,0.1151,-0.1142,-0.0679,0.0116,0.1549,0.2631,0.2549,-0.0268,-0.085,-0.1724,-0.0791,0.1671,-0.028,0.0561,-0.1184,0.3871,-0.0933,0.1549,-0.0002,-0.1681,-0.1695,0.2188,-0.2617,0.1859,-0.1342,0.1493,-0.0377,-0.0853,-0.1414,-0.1014,0.0771,0.2423,-0.315,-0.0397,-0.1792,0.0842,0.0003,0.2523,-0.0863,0.1017,0.1187,-0.092,-0.0835,-0.102,0.057,-0.0294,0.1428,-0.0305,-0.1199,0.4906,-0.3514,-0.0722,0.4844,-0.2951,0.2079,0.1074,-0.1174,0.0545,0.0658,0.0302,0.0964,0.247,-0.0162,-0.1144,-0.2432,-0.1919,-0.2155,0.1932,0.0168,-0.4488,-0.0605,-0.1543,-0.1848,0.1307,0.2379,-0.3386,0.021,0.5439,0.0644,0.2977,-0.062,0.1345,0.1701,0.0012,0.0882,-0.2739,-0.0143,0.0081,0.3704,0.0223,0.2833,-0.211,0.2444,0.2396,-0.1504,-0.1999,0.2433,-0.1101,0.309,0.0435,-0.0489,-0.0488,0.2602,-0.151,-0.1321,0.2244,0.1206,0.356,-0.0922,-0.058,0.0581,-0.2401,0.1401,0.1716,0.3483,0.0009,-0.3452,-0.0965,0.0763,-0.0883,-0.2644,-0.097,0.063,0.1746,0.0986,0.3429,0.0821,-0.0277,0.3373,-0.2823,0.0803,0.1345,0.2629,-0.0982,-0.099,-0.0232,0.1025,0.2037,0.2233,0.3254,-0.1943,-0.3342,0.1363,-0.0263,-0.0394,0.161,0.1973,-0.3896,0.0728,-0.0208,0.336,0.0741,0.0827,-0.1098,-0.0307,0.0913,-0.2422,-0.1662,0.2181,-0.1588,-0.2621,-0.0825,0.0659,-0.0666,-0.1149,-0.0983,0.0344,-0.1964,-0.0901,-0.3215,0.5197,-0.0711,-0.2676,-0.0664,0.509,0.1903,0.0856,0.0012,-0.4202,-0.2195,-0.217,-0.0754,-0.0479,-0.0969,0.2265,-0.4204,0.0746,0.1836,-0.5634,0.1314,0.2871,0.0581,0.2293,0.3949,0.1508,0.0811,-0.1259,-0.3074,-0.0175,0.0999,-0.2848,0.0025,-0.087,-0.2441,0.1557,0.1632,-0.2401,0.0077,-0.0305,0.0503,-0.0055,0.0429,-0.0246,-0.3766,-0.2575,-0.0092,-0.0068,-0.4016,-0.139,0.1513,-0.2182,-0.199,0.2724,-0.0534,0.3581,0.3464,0.3723,0.025,0.2726,0.0419,0.3284,-0.0727,-0.3378,-0.1394,0.1641,0.113,0.0596,-0.1173,-0.212,0.1928,0.2388,0.1672,-0.2192,-0.5017,-0.0756,-0.0798,0.113,0.0232,0.1975,-0.3137,-0.0331,-0.1916,-0.0483,0.0425,-0.2552,-0.0798,-0.0499,-0.1399,-0.208,-0.0313,0.2048,-0.0918,-0.1802,-0.1496,-0.1663,-0.1992,-0.3998,-0.1379,-0.0454,0.2541,-0.0462,-0.2329,0.1831,-0.1404,0.4065,-0.0053,0.1524,0.2081,0.1182,-0.0232,-0.1622,-0.5042,0.2313,0.0142,-0.0545,-0.0106,0.0126,-0.0143,0.0747,-0.0582,0.1545,0.0523,0.0843,0.3147,-0.0739,-0.2474,-0.2511,0.1223,-0.3063,0.1784,-0.3631,-0.2054,-0.133,0.0213,-0.016,-0.0481,0.11,0.2185,-0.0063,0.3954,-0.3084,0.0541,0.0297,0.0019,0.0555,0.0376,-0.0193,-0.3421,0.0481,0.2306,0.1397,0.0961,-0.0794,0.1023,0.0176,0.3104,0.2252,-0.3317,-0.4741,-0.0939,-0.0913,0.1595,-0.0908,-0.1891,0.167,0.0131,0.1182,0.3213,0.314,0.1531,-0.0432,-0.0354,-0.0554,0.171,0.1012,-0.0709]'),
 (8, 'ต้องฝึกงานกี่ชั่วโมง', 'ฝึกงาน กี่ ชั่วโมง',
  '[0.1349,0.0177,0.0665,0.159,-0.1723,0.2011,-0.1515,-0.1238,-0.0403,-0.0534,0.002,0.004,-0.3222,0.3854,-0.0304,-0.0885,0.3718,-0.4237,-0.0672,-0.203,0.3284,-0.2127,0.0701,-0.2251,0.1776,0.1062,-0.2724,-0.0622,0.1409,-0.0916,-0.2527,-0.2252,0.3384,-0.1303,0.0273,0.2513,0.0098,0.0891,0.173,0.0982,-0.0482,-0.0911,-0.0262,0.2516,0.243,-0.0315,-0.3167,-0.3976,-0.0639,0.0777,-0.0535,-0.1899,0.1702,0.0485,-0.1204,-0.2985,0.0828,0.1306,-0.1274,0.5747,-0.1327,0.1919,-0.2245,0.2096,-0.1348,-0.0251,-0.1619,0.0725,-0.0652,0.1057,-0.4013,-0.2631,-0.4008,0.0486,-0.04,0.2145,0.1325,0.207,0.3327,-0.4474,-0.1136,-0.2103,0.0403,0.2294,0.2308,-0.022,-0.0661,0.6931,0.2249,-0.0124,0.3625,-0.3804,-0.1413,-0.135,0.2835,-0.1012,0.0193,0.0397,-0.2792,0.3235,-0.1171,-0.1503,-0.3156,-0.1298,-0.2818,0.4982,-0.0689,-0.1167,-0.0386,0.1344,0.2762,0.1739,0.079,-0.3291,0.2235,0.2916,-0.0548,0.0798,-0.1076,0.6268,0.0992,-0.205,0.2332,-0.3544,0.0725,-0.2871,0.1091,-0.0871,-0.0675,0.0141,0.2015,0.4047,0.0593,0.0587,0.2406,0.1492,0.4526,0.1519,0.0728,0.3064,-0.1314,0.4632,0.069,0.1882,0.2401,0.2934,-0.2297,-0.1058,-0.128,-0.2334,-0.1499,0.15,0.3937,-0.2784,-0.3034,-0.0974,0.1425,-0.2478,-0.037,-0.4263,-0.2478,0.1646,0.2344,-0.0018,0.3542,0.1369,0.2283,-0.2495,-0.1593,0.1515,0.2731,-0.3948,0.071,-0.1323,0.1246,0.189,0.0815,0.3252,0.0154,0.0292,0.4013,-0.137,0.2393,0.1943,0.2133,0.1001,0.1152,0.2482,0.0499,0.0846,0.0816,0.1634,-0.2266,0.2327,-0.3598,-0.0388,0.3595,-0.1019,-0.3537,-0.0598,-0.0716,-0.0389,-0.0898,-0.0616,0.1529,0.0691,-0.3584,-0.1102,0.3891,0.3168,-0.2406,-0.0364,0.4465,-0.063,0.1347,0.0906,-0.2889,0.1096,-0.1808,0.2314,-0.1112,0.0703,0.1345,-0.3522,-0.141,0.1275,-0.4031,0.1433,0.4859,-0.0662,0.2783,0.2286,-0.054,0.2685,-0.2195,-0.3464,-0.3697,0.013,-0.1679,-0.1907,0.0794,-0.0489,-0.0344,0.3542,0.1258,-0.038,0.2868,-0.1256,0.4262,0.1149,-0.2167,-0.1256,-0.4788,-0.0134,-0.2179,-0.249,-0.0929,0.2646,-0.2597,-0.1108,-0.1139,0.1614,0.6109,0.1526,0.201,-0.5553,-0.0929,0.0467,-0.1507,-0.0166,-0.2378,-0.3629,-0.4608,0.0039,0.0541,-0.3285,-0.393,-0.1849,0.0087,-0.2691,-0.2352,-0.4224,-0.1019,0.0112,0.2395,-0.117,0.3529,0.0864,-0.0709,-0.1904,0.1538,0.2738,-0.4147,-0.1311,-0.0068,0.4217,-0.1437,0.119,-0.3367,-0.0225,0.2765,-0.2162,-0.2647,-0.197,-0.5235,-0.1377,0.0551,0.087,-0.3026,0.2486,0.0731,0.1852,0.5114,0.1054,0.1775,0.0088,-0.1766,0.0611,0.101,-0.3067,0.1226,0.2163,0.13,-0.2487,-0.0434,-0.1887,-0.031,-0.2866,-0.0417,0.2011,0.4605,0.0043,0.2924,0.0617,-0.0861,0.0316,-0.0096,0.2084,-0.1879,-0.1028,0.0926,-0.0977,-0.1324,0.1727,-0.1703,0.1169,-0.182,0.2169,-0.1981,0.2024,-0.0807,0.144,-0.4714,-0.1623,0.0799,-0.2549,-0.1521,-0.0146,0.0195,0.2499,-0.4018,0.1828,0.1563,0.121,0.199,-0.3107,-0.8445,-0.1504,-0.1638,0.1242,0.1076,0.246,0.1978,-0.1341,0.2405,0.3883,0.3014,-0.3472,-0.2219,0.1265,-0.3761,-0.0621,0.009,-0.161]');
    </script>
    <script>
    // ตัวจำลอง Cache-Aside (เรื่องที่ 8.2)
    (function () {
      const sim = document.getElementById("ca-sim");
      if (!sim) return;
      const q = (s) => sim.querySelector('[data-ca="' + s + '"]');
      const st = { cache: "on", ttl: "60", inv: "no", skew: "hot" };
      // สุ่มแบบกำหนดได้ (ผลเหมือนเดิมทุกครั้ง) เพื่อให้เปรียบเทียบแต่ละการตั้งค่าได้
      function rng(seed) { return () => ((seed = (seed * 1103515245 + 12345) % 2147483648) / 2147483648); }
      function run() {
        const rand = rand0();
        const N = 1000, DURATION = 600, KEYS = 50, HIT = 0.3, MISS = 30;
        const weights = Array.from({ length: KEYS }, (_, i) => (st.skew === "hot" ? 1 / Math.pow(i + 1, 1.2) : 1));
        const total = weights.reduce((a, b) => a + b, 0);
        const cache = new Map();          // key -> { expires, version }
        const version = new Array(KEYS).fill(0);
        let hits = 0, db = 0, stale = 0, ms = 0;
        const strip = [];
        for (let n = 0; n < N; n++) {
          const t = (n * DURATION) / N;
          if (n > 0 && Math.floor(t / 60) !== Math.floor(((n - 1) * DURATION) / N / 60)) {
            // ทุก 1 นาที มีการแก้ข้อมูลของนักศึกษา 5 คนที่ถูกเรียกบ่อย
            for (let k = 0; k < 5; k++) { version[k]++; if (st.inv === "yes") cache.delete(k); }
          }
          let r = rand() * total, key = 0;
          while (r > weights[key]) { r -= weights[key]; key++; }
          let kind;
          const c = cache.get(key);
          if (st.cache === "on" && c && c.expires > t) {
            hits++; ms += HIT;
            kind = c.version === version[key] ? "h" : "s";
            if (kind === "s") stale++;
          } else {
            db++; ms += MISS + (st.cache === "on" ? HIT : 0); kind = "m";
            if (st.cache === "on") cache.set(key, { expires: t + Number(st.ttl), version: version[key] });
          }
          strip.push(kind);
        }
        return { hits, db, stale, avg: ms / N, strip, N };
      }
      let rand0 = () => rng(2569);
      function render() {
        ["cache", "ttl", "inv", "skew"].forEach((k) => q(k).querySelectorAll("button").forEach((b) => b.classList.toggle("on", b.dataset.v === st[k])));
        ["ttl", "inv"].forEach((k) => q(k).querySelectorAll("button").forEach((b) => (b.disabled = st.cache === "off")));
        const r = run();
        q("hit").textContent = ((r.hits / r.N) * 100).toFixed(1) + "%";
        q("avg").textContent = r.avg.toFixed(2) + " ms";
        q("db").textContent = r.db + " / " + r.N + " ครั้ง";
        q("stale").textContent = r.stale + " ครั้ง";
        q("stale").style.color = r.stale ? "#b91c1c" : "#15803d";
        const strip = q("strip");
        strip.textContent = "";
        for (let i = 0; i < r.N; i += 5) {
          const part = r.strip.slice(i, i + 5);
          const s = document.createElement("span");
          s.className = part.includes("s") ? "s" : part.includes("m") ? "m" : "h";
          strip.appendChild(s);
        }
        let msg;
        if (st.cache === "off") msg = "ทุกคำขอถึงฐานข้อมูล ข้อมูลถูกต้องเสมอแต่ช้าและฐานข้อมูลรับภาระเต็มที่";
        else if (r.stale && st.inv === "no") msg = "TTL ยิ่งยาว Hit Ratio ยิ่งสูง แต่ได้ข้อมูลเก่ามากขึ้น ลองเปิด Invalidation";
        else if (st.inv === "yes") msg = "ลบ Cache เมื่อแก้ข้อมูล: ไม่มีข้อมูลเก่า และยังใช้ TTL ยาวได้ (ต้องมีระบบลบที่เชื่อถือได้ เช่น CDC)";
        else msg = "ไม่มีข้อมูลเก่าในรอบนี้ เพราะ TTL สั้นกว่าช่วงเวลาที่ข้อมูลเปลี่ยน แต่ Hit Ratio ต่ำลง";
        q("msg").textContent = msg;
      }
      ["cache", "ttl", "inv", "skew"].forEach((k) => q(k).querySelectorAll("button").forEach((b) => b.addEventListener("click", () => { st[k] = b.dataset.v; render(); })));
      render();
    })();

    // ตัวจำลอง Kafka (เรื่องที่ 8.6)
    (function () {
      const sim = document.getElementById("kf-sim");
      if (!sim) return;
      const q = (s) => sim.querySelector('[data-kf="' + s + '"]');
      const KEYS = ["6701", "6702", "6703", "6704", "6705"];
      const EVENTS = ["enrolled", "score_updated", "dropped"];
      let parts, offA, offB, aUp, n;
      // ผล murmur2(key) % 3 ของ Kafka จริงในปฏิบัติการขั้นตอนที่ 6 (6701, 6702 → P1; 6703, 6704 → P0)
      const partOf = (key) => ({ "6701": 1, "6702": 1, "6703": 0, "6704": 0, "6705": 2 })[key];
      function log(t, c) { q("log").textContent = t; q("log").style.color = c || "#0f172a"; }
      function lag(off) { return parts.reduce((a, p, i) => a + (p.length - off[i]), 0); }
      function render() {
        const box = q("parts");
        box.textContent = "";
        parts.forEach((p, i) => {
          const row = document.createElement("div");
          row.className = "kf-part";
          const b = document.createElement("b"); b.textContent = "P" + i; row.appendChild(b);
          p.forEach((m, j) => {
            const el = document.createElement("span");
            el.className = "kf-msg" + (j < offA[i] ? " readA" : "");
            el.textContent = m.key;
            const sm = document.createElement("small"); sm.textContent = "off " + j + " " + m.ev; el.prepend(sm);
            row.appendChild(el);
          });
          if (!p.length) { const e = document.createElement("span"); e.className = "sim-note"; e.textContent = "(ว่าง)"; row.appendChild(e); }
          box.appendChild(row);
        });
        q("ga").innerHTML = "";
        q("ga").append("grade-service " + (aUp ? "🟢 ทำงาน" : "🔴 หยุด"), document.createElement("br"),
          "Offset: [" + offA.join(", ") + "]  LAG: " + lag(offA));
        q("gb").innerHTML = "";
        q("gb").append("notification-service 🟢", document.createElement("br"), "Offset: [" + offB.join(", ") + "]  LAG: " + lag(offB));
        q("readA").disabled = !aUp;
        q("stopA").textContent = aUp ? "หยุด grade-service" : "เปิด grade-service";
      }
      function read(off, name) {
        const got = [];
        parts.forEach((p, i) => { while (off[i] < p.length) { got.push(p[off[i]].key + "(P" + i + ")"); off[i]++; } });
        log(got.length ? name + " อ่าน " + got.length + " รายการ: " + got.join(", ") + " แล้ว Commit Offset" : name + " ไม่มีเหตุการณ์ใหม่ (LAG = 0)", "#15803d");
        render();
      }
      KEYS.forEach((k) => {
        const b = document.createElement("button");
        b.type = "button"; b.textContent = k;
        b.addEventListener("click", () => {
          const p = partOf(k);
          parts[p].push({ key: k, ev: EVENTS[n++ % 3] });
          log("ส่ง key " + k + " → murmur2(key) % 3 = Partition " + p + " (Offset " + (parts[p].length - 1) + ")");
          render();
        });
        q("keys").appendChild(b);
      });
      q("readA").addEventListener("click", () => read(offA, "grade-service"));
      q("readB").addEventListener("click", () => read(offB, "notification-service"));
      q("stopA").addEventListener("click", () => { aUp = !aUp; log(aUp ? "grade-service กลับมา: อ่านต่อจาก Offset เดิม ไม่ซ้ำและไม่ตกหล่น" : "grade-service หยุด: ลองส่งเหตุการณ์เพิ่มแล้วดู LAG", aUp ? "#15803d" : "#b45309"); render(); });
      q("replay").addEventListener("click", () => { offA = [0, 0, 0]; log("ย้อน Offset ของ grade-service ไปต้น Topic: อ่านทุกเหตุการณ์ใหม่ได้ (เช่น หลังแก้บั๊กของโปรแกรม) กลุ่มอื่นไม่ได้รับผลกระทบ", "#1d4ed8"); render(); });
      q("reset").addEventListener("click", reset);
      function reset() { parts = [[], [], []]; offA = [0, 0, 0]; offB = [0, 0, 0]; aUp = true; n = 0; log("กดรหัสนักศึกษาเพื่อส่งเหตุการณ์"); render(); }
      reset();
    })();

    // ตัวช่วยตัดสินใจ (เรื่องที่ 8.9)
    (function () {
      const sim = document.getElementById("dc-sim");
      if (!sim) return;
      const q = (s) => sim.querySelector('[data-dc="' + s + '"]');
      const st = { size: "small", team: "1" };
      function rows() {
        const c = (k) => q(k).checked, out = [], warn = [];
        const big = st.size === "big", mid = st.size !== "small";
        if (c("global")) out.push(["Distributed SQL (CockroachDB / TiDB / Spanner)", "แหล่งข้อมูลจริง กระจายหลายภูมิภาค", 8192, 4]);
        else out.push(["PostgreSQL" + (c("acid") ? "" : " (หรือ MySQL)"), "แหล่งข้อมูลจริง (OLTP)" + (c("doc") && !big ? " + JSONB" : "") + (c("ai") && !big ? " + pgvector" : ""), big ? 16384 : mid ? 4096 : 1024, 1]);
        if (c("fast")) out.push(["Redis / Valkey", "Cache, Session", 256, 1]);
        if (c("doc") && big) out.push(["MongoDB", "ข้อมูลเอกสารจำนวนมาก (Sharding)", 4096, 2]);
        if (c("ai") && big) out.push(["Vector DB / Search Engine (Qdrant, OpenSearch)", "Hybrid Search หลายสิบล้านเวกเตอร์", 8192, 2]);
        if (c("ai")) out.push(["โมเดล Embedding (CPU)", "แปลงข้อความเป็นเวกเตอร์", 512, 1]);
        if (c("sync")) {
          if (mid || st.team !== "1") out.push(["Kafka + Debezium (Kafka Connect)", "CDC ส่งการเปลี่ยนแปลงไปทุกระบบ", 1536, 3]);
          else out.push(["Outbox + LISTEN / NOTIFY หรือ Redis Streams", "ส่งเหตุการณ์แบบเบา ไม่เพิ่ม Kafka", 0, 1]);
        }
        if (c("olap")) {
          if (big) out.push(["Lakehouse (Parquet + Iceberg / DuckLake) + Query Engine", "วิเคราะห์ข้อมูลหลาย TB", 4096, 3]);
          else out.push(["DuckDB / Materialized View", "วิเคราะห์จากสำเนาหรือไฟล์ Parquet", 512, 1]);
        }
        if (c("files") || (c("olap") && big)) out.push(["Object Storage (S3)", "ไฟล์ เอกสาร ไฟล์สำรอง ข้อมูล Lake", 256, 1]);
        if (!c("acid") && !c("global")) warn.push("แม้ไม่ใช่ข้อมูลการเงิน ระบบส่วนใหญ่ก็ยังต้องมีแหล่งข้อมูลจริงที่มี Transaction");
        if (c("doc") && !big) warn.push("ข้อมูลเอกสารไม่มาก: ใช้ JSONB ใน PostgreSQL ไปก่อน ไม่ต้องเพิ่ม MongoDB");
        if (c("ai") && !big) warn.push("pgvector เพียงพอสำหรับหลักแสนถึงหลายล้านเวกเตอร์ ภาษาไทยต้องตัดคำสำหรับ Keyword Search");
        if (c("global")) warn.push("Distributed SQL: แต่ละ Transaction ช้าลงตามระยะทางระหว่างภูมิภาค และค่าใช้จ่ายสูง ตรวจให้แน่ว่าจำเป็นจริง");
        if (c("sync") && !mid && st.team === "1") warn.push("ทีมเล็กและข้อมูลไม่มาก: Kafka + Debezium ใช้ RAM ≈ 1.5 GB และต้องดูแลเพิ่ม 2 ระบบ จึงแนะนำ Outbox แทน");
        return { out, warn };
      }
      function render() {
        ["size", "team"].forEach((k) => q(k).querySelectorAll("button").forEach((b) => b.classList.toggle("on", b.dataset.v === st[k])));
        const { out, warn } = rows();
        const body = q("rows");
        body.textContent = "";
        let ram = 0, ops = 0;
        out.forEach(([name, role, mb, o]) => {
          ram += mb; ops += o;
          const tr = document.createElement("tr");
          [name, role, mb ? (mb >= 1024 ? (mb / 1024).toFixed(1) + " GB" : mb + " MB") : "-"].forEach((v) => { const td = document.createElement("td"); td.textContent = v; tr.appendChild(td); });
          body.appendChild(tr);
        });
        const tr = document.createElement("tr");
        [["รวม " + out.length + " ระบบ", true], ["", false], [(ram / 1024).toFixed(1) + " GB ขึ้นไป", true]].forEach(([v, b]) => { const td = document.createElement("td"); td.textContent = v; if (b) td.style.fontWeight = "700"; tr.appendChild(td); });
        body.appendChild(tr);
        const cap = { "1": 4, "5": 9, "20": 16 }[st.team];
        const ratio = Math.min(ops / cap, 1.4);
        const label = ratio <= 0.6 ? "เหมาะกับทีม" : ratio <= 1 ? "เต็มกำลังทีม" : "เกินกำลังทีม: พิจารณาลดเทคโนโลยีหรือใช้ Managed Service";
        q("score").textContent = ops + " คะแนน (ทีมรับได้ประมาณ " + cap + ") — " + label;
        const m = q("meter");
        m.style.width = Math.min(ratio, 1) * 100 + "%";
        m.style.background = ratio <= 0.6 ? "#16a34a" : ratio <= 1 ? "#d97706" : "#dc2626";
        const w = q("warn");
        w.textContent = "";
        warn.forEach((t) => { const li = document.createElement("li"); li.textContent = t; w.appendChild(li); });
      }
      sim.querySelectorAll("input[type=checkbox]").forEach((c) => c.addEventListener("change", render));
      ["size", "team"].forEach((k) => q(k).querySelectorAll("button").forEach((b) => b.addEventListener("click", () => { st[k] = b.dataset.v; render(); })));
      render();
    })();
    </script>
    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/sql-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/sql-runner.js"); ?>"></script>
</body>

</html>
