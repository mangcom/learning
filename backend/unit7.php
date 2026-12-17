<?php
$base_dir = "../";
$active_nav = "backend";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 7: Database Integration (SQL &amp; NoSQL)</title>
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
            <h2>หน่วยที่ 7: Database Integration (SQL &amp; NoSQL)</h2>
            <p>สัปดาห์ที่ 9–10 | เวลาเรียน 10 ชั่วโมง (ทฤษฎี 2 ชม. ปฏิบัติ 8 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p>หน่วยนี้ย้ายข้อมูลของ <strong>Score API</strong> จากไฟล์ JSON ไปเก็บใน <strong>PostgreSQL 18</strong> ด้วยแพ็กเกจ <code class="inline-code">pg</code> เรียนการใช้ Pool การป้องกัน <strong>SQL Injection</strong> และ <strong>Transaction</strong></p>
                    <p>สัญญาใน <code class="inline-code">openapi.yaml</code> ไม่เปลี่ยน ชุดทดสอบ Postman จากหน่วยที่ 6 จึงใช้พิสูจน์ได้ว่าผู้ใช้เดิมไม่ได้รับผลกระทบ ท้ายหน่วยทดลอง <strong>MongoDB</strong> เพื่อเปรียบเทียบและเลือกใช้ให้เหมาะกับงาน</p>
                </div>
            </section>

            <div class="link-course-box">
                🔗 <strong>เรียนร่วมกับวิชาอื่นอย่างไร</strong>
                <ul style="margin: 8px 0 0 20px; line-height: 1.8;">
                    <li><strong>กับวิชาฐานข้อมูล:</strong> ใช้ PostgreSQL 18 รุ่นเดียวกัน Transaction และ <code class="inline-code">FOR UPDATE</code> อยู่ใน <a href="../database/unit6.php">หน่วยที่ 6</a> ส่วนประวัติการแก้คะแนนทำด้วย Trigger ได้ใน <a href="../database/unit5.php#topic-5-2">เรื่องที่ 5.2</a> หน่วยนี้ทำด้วยโค้ด</li>
                    <li><strong>ถ้าเรียนพร้อม Front-End:</strong> หน้าเว็บไม่ต้องแก้ เพราะเส้นทางและรูปแบบ JSON เหมือนเดิม</li>
                    <li><strong>ถ้าเรียน Back-End ก่อน:</strong> ฐานข้อมูลชื่อ <code class="inline-code">score_db</code> พอร์ต 5433 ตรงกับที่ใช้ใน <a href="../frontend/unit6.php">Front-End หน่วยที่ 6</a></li>
                </ul>
            </div>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายข้อดีของฐานข้อมูลเมื่อเทียบกับไฟล์ได้<br>2. อธิบายสาเหตุและวิธีป้องกัน SQL Injection ได้<br>3. เลือกใช้ SQL หรือ NoSQL ให้เหมาะกับงาน พร้อมเหตุผลได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. เชื่อมต่อ PostgreSQL ด้วย Pool และตั้งค่าผ่าน .env ได้<br>2. เขียน CRUD ค้นหา และแบ่งหน้าด้วยพารามิเตอร์ได้<br>3. ใช้ Transaction กับงานหลายคำสั่ง และแปลง Error ของฐานข้อมูลเป็น Status Code ได้<br>4. เพิ่ม ค้นหา แก้ไข และสรุปข้อมูลใน MongoDB ได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. ไม่ต่อข้อความจากผู้ใช้เป็นคำสั่ง SQL ในทุกกรณี<br>2. ตรวจสอบก่อนใช้คำสั่งที่ลบข้อมูล และไม่นำรหัสผ่านขึ้น Git</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 7</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-7-1">เรื่องที่ 7.1: จากไฟล์ JSON สู่ฐานข้อมูล</a></li>
                    <li><a href="#topic-7-2">เรื่องที่ 7.2: เชื่อมต่อ PostgreSQL ด้วย node-postgres</a></li>
                    <li><a href="#topic-7-3">เรื่องที่ 7.3: ป้องกัน SQL Injection ด้วยพารามิเตอร์</a></li>
                    <li><a href="#topic-7-4">เรื่องที่ 7.4: Transaction และ Error จากฐานข้อมูล</a></li>
                    <li><a href="#topic-7-5">เรื่องที่ 7.5: NoSQL กับ MongoDB และการเลือกใช้</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: ย้าย Score API ไป PostgreSQL (9 ขั้นตอน)</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>กล่องโค้ดที่มีปุ่ม <strong style="color:#15803d;">▶ Try it Yourself</strong> แก้ไขแล้วกดรันได้ในหน้านี้ทันที ถ้าแก้จนสับสนให้กด <strong>↺ คืนค่าเดิม</strong></p>
                <p>กล่องที่ใช้ <code class="inline-code">pg</code> รันด้วย <strong>PostgreSQL 18 ตัวจริง</strong> ที่ทำงานในเบราว์เซอร์ กด Run ครั้งแรกต้องรอดาวน์โหลดสักครู่ ไฟล์ <code class="inline-code">db/*.sql</code> ในกล่องถูกรันให้ก่อน และข้อมูลเริ่มใหม่ทุกครั้งที่กด Run</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <!-- ===================== 7.1 ===================== -->
                <h4 class="topic-title" id="topic-7-1">เรื่องที่ 7.1: จากไฟล์ JSON สู่ฐานข้อมูล</h4>
                <p>Score API เก็บข้อมูลในไฟล์ <code class="inline-code">students.json</code> มาตั้งแต่หน่วยที่ 3 วิธีนี้ใช้ฝึกได้ดี แต่มีข้อจำกัดเมื่อใช้งานจริง:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="22%">เรื่อง</th><th>ไฟล์ JSON</th><th>PostgreSQL</th></tr>
                    <tr><td>ค้นหา 1 คน</td><td>อ่านทั้งไฟล์ แล้วไล่หาทีละคน</td><td>ใช้ Index ไปที่แถวนั้นได้เลย</td></tr>
                    <tr><td>แก้พร้อมกันหลายคน</td><td>ต้องเขียนคิวเอง และใช้ได้กับเซิร์ฟเวอร์ตัวเดียว</td><td>ล็อกเฉพาะแถวที่แก้ ใช้ได้กับเซิร์ฟเวอร์หลายตัว</td></tr>
                    <tr><td>ความถูกต้อง</td><td>โค้ดต้องตรวจเองทั้งหมด</td><td>มีกฎในตาราง เช่น <code class="inline-code">NOT NULL</code>, <code class="inline-code">CHECK</code>, Foreign Key</td></tr>
                    <tr><td>งานหลายขั้นตอน</td><td>พลาดกลางทาง ข้อมูลค้างครึ่งเดียว</td><td>Transaction: สำเร็จทั้งหมดหรือไม่เกิดเลย</td></tr>
                </table>
                <p>เราแยกส่วนเก็บข้อมูลไว้ใน <code class="inline-code">studentStore.js</code> ตั้งแต่หน่วยที่ 3 การย้ายครั้งนี้จึงแก้ชั้นเดียวเป็นหลัก ผู้ใช้ API ไม่รู้สึกถึงความเปลี่ยนแปลง:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit7-layers.svg" alt="คำขอผ่าน routes และ studentStore แล้วใช้การเชื่อมต่อจาก Pool ไปยัง PostgreSQL โดย studentStore เป็นชั้นที่เปลี่ยน" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 7.1:</strong> ชั้นของโปรแกรม และส่วนที่เปลี่ยนในหน่วยนี้
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>ตาราง 1 ตารางเทียบได้กับ 1 คลาสใน Class Diagram ของหน่วยที่ 6 กฎที่เขียนใน <code class="inline-code">validate.js</code> ยังอยู่ เพราะให้ข้อความรายช่องที่ผู้ใช้อ่านเข้าใจ ส่วนกฎในตารางเป็น <strong>ด่านสุดท้าย</strong> ที่ไม่มีโปรแกรมใดข้ามได้</p>

                <!-- ===================== 7.2 ===================== -->
                <h4 class="topic-title" id="topic-7-2">เรื่องที่ 7.2: เชื่อมต่อ PostgreSQL ด้วย node-postgres</h4>
                <p>
                    แพ็กเกจ <code class="inline-code">pg</code> (node-postgres) ส่งคำสั่ง SQL จาก Node.js ไปยัง PostgreSQL การเปิดการเชื่อมต่อใหม่ใช้เวลานาน จึงใช้ <strong>Pool</strong> ที่เปิดไว้หลายเส้นแล้วหมุนเวียนใช้ ทั้งโปรแกรมสร้าง Pool <strong>เพียงครั้งเดียว</strong>
                </p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js + PostgreSQL) — ส่งคำสั่งและอ่านผลลัพธ์</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ===== ไฟล์: db/init.sql =====
CREATE TABLE students (
  id    INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  name  VARCHAR(100) NOT NULL,
  score SMALLINT NOT NULL CHECK (score BETWEEN 0 AND 100)
);
INSERT INTO students (name, score) VALUES ('สมชาย ใจดี', 85), ('สมหญิง รักเรียน', 92), ('มานี มีนา', 68);
// ===== ไฟล์: server.js =====
const { Pool } = require("pg");
const pool = new Pool();   // ไม่ระบุค่า จะอ่านจาก PGHOST, PGUSER, PGPASSWORD, PGDATABASE

async function main() {
  const found = await pool.query("SELECT id, name, score FROM students WHERE score &gt;= $1 ORDER BY id", [80]);
  console.log("rows:", found.rows);

  const added = await pool.query(
    "INSERT INTO students (name, score) VALUES ($1, $2) RETURNING *",
    ["ปิติ ชูใจ", 76],
  );
  console.log("แถวที่เพิ่ม:", added.rows[0]);

  const removed = await pool.query("DELETE FROM students WHERE id = $1", [99]);
  console.log("ลบไป", removed.rowCount, "แถว");

  const stats = await pool.query("SELECT count(*) AS total, count(*)::int AS total_int, avg(score) AS average FROM students");
  console.log("สรุป:", stats.rows[0]);
}

main().catch((err) =&gt; console.error(err.message)).finally(() =&gt; pool.end());</pre>
</div>
                <ul style="margin-left: 20px; line-height: 1.8;">
                    <li><code class="inline-code">rows</code> เป็นอาร์เรย์ของออบเจกต์เสมอ แม้มีแถวเดียว ถ้าไม่พบจะได้ <code class="inline-code">[]</code> ไม่ใช่ Error</li>
                    <li><code class="inline-code">RETURNING</code> คืนแถวที่เพิ่มหรือแก้ทันที ไม่ต้อง <code class="inline-code">SELECT</code> ซ้ำ</li>
                    <li><code class="inline-code">rowCount</code> บอกจำนวนแถวที่ถูกกระทบ ถ้าเป็น 0 แปลว่าไม่พบรายการ</li>
                </ul>
                <p>สังเกตว่า <code class="inline-code">total</code> เป็น <strong>ข้อความ</strong> ชนิดข้อมูลบางชนิดไม่ได้มาเป็นแบบที่คาด:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="34%">PostgreSQL</th><th>JavaScript</th><th>วิธีใช้</th></tr>
                    <tr><td><code class="inline-code">INTEGER</code>, <code class="inline-code">SMALLINT</code></td><td>number</td><td>ใช้ได้เลย</td></tr>
                    <tr><td><code class="inline-code">BIGINT</code>, <code class="inline-code">count(*)</code></td><td>string เพราะอาจใหญ่เกิน number</td><td><code class="inline-code">count(*)::int</code></td></tr>
                    <tr><td><code class="inline-code">NUMERIC</code>, <code class="inline-code">avg()</code></td><td>string เพื่อไม่ให้ทศนิยมเพี้ยน</td><td><code class="inline-code">Number(...)</code> หรือ <code class="inline-code">::float</code></td></tr>
                    <tr><td><code class="inline-code">DATE</code></td><td>Date เวลาเที่ยงคืนของเครื่อง เมื่อเป็น JSON วันอาจเลื่อน</td><td><code class="inline-code">date::text</code> ได้ <code class="inline-code">"2026-12-14"</code></td></tr>
                    <tr><td><code class="inline-code">NULL</code></td><td>null</td><td>ใช้ได้เลย</td></tr>
                </table>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://node-postgres.com/features/pooling" target="_blank" rel="noopener">node-postgres: Pooling</a></div>

                <!-- ===================== 7.3 ===================== -->
                <h4 class="topic-title" id="topic-7-3">เรื่องที่ 7.3: ป้องกัน SQL Injection ด้วยพารามิเตอร์</h4>
                <p>
                    ถ้านำข้อความจากผู้ใช้มา <strong>ต่อ</strong> เป็นคำสั่ง SQL ผู้ไม่หวังดีจะเปลี่ยนความหมายของคำสั่งได้ เรียกว่า <strong>SQL Injection</strong> กล่องนี้มีเส้นทางที่ผิดและถูกให้เทียบกัน กดปุ่มตามลำดับ:
                </p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js + PostgreSQL) — ต่อข้อความ กับ ใช้พารามิเตอร์</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ===== ไฟล์: db/init.sql =====
CREATE TABLE students (id INTEGER PRIMARY KEY, name VARCHAR(100) NOT NULL, pin VARCHAR(4) NOT NULL);
INSERT INTO students VALUES (1, 'สมชาย', '1234'), (2, 'สมหญิง', '5678'), (4, 'มานี', '2468');
// ===== ไฟล์: server.js =====
const express = require("express");
const { Pool } = require("pg");
const app = express();
const pool = new Pool();

// ❌ ผิด: ข้อความจากผู้ใช้กลายเป็นส่วนหนึ่งของคำสั่ง
app.get("/unsafe", async (req, res) =&gt; {
  const sql = `SELECT id, name FROM students WHERE name = '${req.query.name}' AND pin = '${req.query.pin}'`;
  console.log(sql);
  const { rows } = await pool.query(sql);
  res.json(rows);
});

// ✅ ถูก: คำสั่งกับข้อมูลส่งแยกกัน ข้อมูลไม่มีทางกลายเป็นคำสั่ง
app.get("/safe", async (req, res) =&gt; {
  const sql = "SELECT id, name FROM students WHERE name = $1 AND pin = $2";
  const { rows } = await pool.query(sql, [req.query.name, req.query.pin]);
  res.json(rows);
});

app.listen(4000, () =&gt; console.log("พร้อมที่พอร์ต 4000"));

// 📮 GET /unsafe?name=มานี&amp;pin=2468
// 📮 GET /unsafe?name=มานี&amp;pin=0000
// 📮 GET /unsafe?name=มานี'--&amp;pin=0000
// 📮 GET /unsafe?name=x&amp;pin='OR'1'='1
// 📮 GET /safe?name=มานี&amp;pin=2468
// 📮 GET /safe?name=มานี'--&amp;pin=0000
// 📮 GET /safe?name=x&amp;pin='OR'1'='1</pre>
</div>
                <div class="try-hint">🧪 <strong>สังเกต:</strong> ดูคำสั่ง SQL ใน Terminal ของเส้นทาง <code class="inline-code">/unsafe</code> เครื่องหมาย <code class="inline-code">--</code> ทำให้ส่วนที่ตรวจ <code class="inline-code">pin</code> กลายเป็นคอมเมนต์</div>
                <ul style="margin-left: 20px; line-height: 1.8;">
                    <li>ใช้ <code class="inline-code">$1</code>, <code class="inline-code">$2</code> กับ <strong>ค่า</strong> ทุกค่าที่มาจากภายนอก แม้จะตรวจรูปแบบแล้ว</li>
                    <li>พารามิเตอร์ใช้แทน <strong>ชื่อคอลัมน์หรือชื่อตาราง</strong> ไม่ได้ ถ้าให้ผู้ใช้เลือกคอลัมน์ที่เรียง ให้เลือกจากรายการที่กำหนดไว้ในโค้ด</li>
                    <li>ไม่ส่งข้อความ Error ของฐานข้อมูลให้ผู้ใช้ เพราะบอกโครงสร้างตาราง ตัวจัดการ Error จากหน่วยที่ 5 ทำส่วนนี้ให้แล้ว</li>
                </ul>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://cheatsheetseries.owasp.org/cheatsheets/SQL_Injection_Prevention_Cheat_Sheet.html" target="_blank" rel="noopener">OWASP: SQL Injection Prevention</a></div>

                <!-- ===================== 7.4 ===================== -->
                <h4 class="topic-title" id="topic-7-4">เรื่องที่ 7.4: Transaction และ Error จากฐานข้อมูล</h4>
                <p>
                    <strong>Transaction</strong> รวมหลายคำสั่งเป็นชุดเดียว วิชาฐานข้อมูลเรียนใน <a href="../database/unit6.php">หน่วยที่ 6</a> ส่วนนี้คือการเรียกจาก Node.js ข้อสำคัญคือทุกคำสั่งต้องใช้ <strong>การเชื่อมต่อเส้นเดียวกัน</strong> จึงยืมมาด้วย <code class="inline-code">pool.connect()</code> จะใช้ <code class="inline-code">pool.query()</code> ไม่ได้ เพราะแต่ละครั้งอาจได้คนละเส้น:
                </p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit7-transaction.svg" alt="ยืมการเชื่อมต่อ BEGIN ทำงานหลายคำสั่ง ถ้าสำเร็จ COMMIT ถ้าผิดพลาด ROLLBACK แล้วคืนการเชื่อมต่อเสมอ" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 7.2:</strong> ขั้นตอนของ Transaction ใน Node.js
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>ตัวอย่างการลงทะเบียน ต้องลดที่นั่งและบันทึกชื่อให้ครบทั้งสองอย่าง:</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js + PostgreSQL) — ลงทะเบียนด้วย Transaction</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ===== ไฟล์: db/init.sql =====
CREATE TABLE courses (
  id    INTEGER PRIMARY KEY,
  name  VARCHAR(100) NOT NULL,
  seats INTEGER NOT NULL CHECK (seats &gt;= 0)
);
CREATE TABLE enrollments (
  course_id  INTEGER NOT NULL REFERENCES courses (id),
  student_id INTEGER NOT NULL,
  PRIMARY KEY (course_id, student_id)
);
INSERT INTO courses VALUES (1, 'Back-End', 2);
// ===== ไฟล์: server.js =====
const express = require("express");
const { Pool } = require("pg");
const app = express();
const pool = new Pool();
app.use(express.json());

app.get("/courses/1", async (req, res) =&gt; {
  const { rows } = await pool.query("SELECT * FROM courses WHERE id = 1");
  res.json(rows[0]);
});

app.post("/courses/1/enrollments", async (req, res) =&gt; {
  const client = await pool.connect();
  try {
    await client.query("BEGIN");
    await client.query("UPDATE courses SET seats = seats - 1 WHERE id = 1");
    await client.query("INSERT INTO enrollments VALUES (1, $1)", [req.body.studentId]);
    await client.query("COMMIT");
    res.status(201).json({ message: "ลงทะเบียนแล้ว" });
  } catch (err) {
    await client.query("ROLLBACK");   // ที่นั่งที่ลดไปแล้วกลับคืนมา
    throw err;
  } finally {
    client.release();
  }
});

const DB_ERRORS = { 23505: "ลงทะเบียนไปแล้ว", 23514: "ที่นั่งเต็ม" };
app.use((err, req, res, next) =&gt; {
  console.log(err.code, err.message);
  if (!DB_ERRORS[err.code]) return res.status(500).json({ message: "เกิดข้อผิดพลาดที่เซิร์ฟเวอร์" });
  res.status(409).json({ message: DB_ERRORS[err.code] });
});

app.listen(4000, () =&gt; console.log("พร้อมที่พอร์ต 4000"));

// 📮 GET /courses/1
// 📮 POST /courses/1/enrollments {"studentId":4}
// 📮 POST /courses/1/enrollments {"studentId":4}
// 📮 GET /courses/1
// 📮 POST /courses/1/enrollments {"studentId":5}
// 📮 POST /courses/1/enrollments {"studentId":6}
// 📮 GET /courses/1</pre>
</div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> เปลี่ยน <code class="inline-code">ROLLBACK</code> เป็น <code class="inline-code">COMMIT</code> แล้วลงทะเบียนซ้ำ ที่นั่งยังไม่หาย เพราะ PostgreSQL ยกเลิกทั้งชุดเมื่อมีคำสั่งใดผิดพลาด จากนั้นลบ <code class="inline-code">BEGIN</code> ออก คราวนี้ที่นั่งจะหายทั้งที่ลงทะเบียนไม่สำเร็จ</div>
                <p>PostgreSQL บอกสาเหตุด้วยรหัสใน <code class="inline-code">err.code</code> รหัสที่พบบ่อย:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="20%"><code class="inline-code">err.code</code></th><th>ความหมาย</th><th width="26%">ตอบผู้เรียก</th></tr>
                    <tr><td>23505</td><td>ซ้ำกับ <code class="inline-code">UNIQUE</code> หรือ <code class="inline-code">PRIMARY KEY</code></td><td>409</td></tr>
                    <tr><td>23503</td><td>อ้างถึงแถวที่ไม่มี หรือลบแถวที่ยังถูกอ้างถึง</td><td>409 (หรือ 404)</td></tr>
                    <tr><td>23514</td><td>ไม่ผ่าน <code class="inline-code">CHECK</code></td><td>400 หรือ 409</td></tr>
                    <tr><td>22P02</td><td>ข้อความแปลงเป็นชนิดนั้นไม่ได้ แปลว่าเราตรวจข้อมูลไม่ครบ</td><td>แก้ที่ <code class="inline-code">validate</code></td></tr>
                    <tr><td>42P01, 42703</td><td>ไม่มีตารางหรือคอลัมน์ แปลว่าโค้ดเราผิด</td><td>500</td></tr>
                </table>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://www.postgresql.org/docs/18/errcodes-appendix.html" target="_blank" rel="noopener">PostgreSQL 18: Error Codes</a></div>

                <!-- ===================== 7.5 ===================== -->
                <h4 class="topic-title" id="topic-7-5">เรื่องที่ 7.5: NoSQL กับ MongoDB และการเลือกใช้</h4>
                <p>
                    <strong>MongoDB</strong> เก็บข้อมูลเป็น <strong>เอกสาร (Document)</strong> คล้าย JSON เอกสารในกลุ่มเดียวกัน (Collection) มีช่องต่างกันได้ และซ้อนข้อมูลที่เกี่ยวข้องไว้ข้างในได้เลย
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="20%">เรื่อง</th><th>PostgreSQL</th><th>MongoDB</th></tr>
                    <tr><td>หน่วยเก็บข้อมูล</td><td>ตาราง → แถว → คอลัมน์</td><td>Collection → Document → Field</td></tr>
                    <tr><td>เพิ่ม</td><td><code class="inline-code">INSERT INTO students …</code></td><td><code class="inline-code">students.insertOne({ … })</code></td></tr>
                    <tr><td>ค้นหา</td><td><code class="inline-code">WHERE score &gt;= 60</code></td><td><code class="inline-code">find({ score: { $gte: 60 } })</code></td></tr>
                    <tr><td>แก้</td><td><code class="inline-code">UPDATE … SET score = 72</code></td><td><code class="inline-code">updateOne({ _id: 4 }, { $set: { score: 72 } })</code></td></tr>
                    <tr><td>สรุป</td><td><code class="inline-code">GROUP BY</code></td><td><code class="inline-code">aggregate([{ $group: … }])</code></td></tr>
                    <tr><td>ข้อมูลที่เกี่ยวข้อง</td><td>แยกตาราง แล้ว <code class="inline-code">JOIN</code></td><td>ซ้อนในเอกสาร หรือใช้ <code class="inline-code">$lookup</code></td></tr>
                    <tr><td>กฎของข้อมูล</td><td>กำหนดในตารางตั้งแต่ต้น</td><td>ไม่บังคับ ต้องตั้ง Schema Validation เอง</td></tr>
                    <tr><td>เหมาะกับ</td><td>ข้อมูลที่สัมพันธ์กันและต้องถูกต้อง เช่น คะแนน การเงิน</td><td>ข้อมูลที่รูปแบบต่างกันมาก เช่น Log รายละเอียดสินค้า</td></tr>
                </table>
                <p>คะแนนนักศึกษาเป็นข้อมูลที่สัมพันธ์กันและต้องถูกต้อง Score API จึงใช้ <strong>PostgreSQL</strong> ต่อไป ถ้าบางช่องมีรูปแบบไม่แน่นอน PostgreSQL มีชนิด <code class="inline-code">JSONB</code> ให้ใช้ในตารางเดิม ดูเพิ่มใน <a href="../database/unit8.php#topic-8-3">วิชาฐานข้อมูล เรื่องที่ 8.3</a></p>
                <div class="link-course-box">
                    🐬 <strong>ถ้าที่ทำงานใช้ MySQL</strong>
                    <p>แพ็กเกจ <code class="inline-code">mysql2</code> ใช้หลักเดียวกัน ต่างที่รายละเอียด:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">JavaScript — mysql2 (เทียบเท่านั้น)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const mysql = require("mysql2/promise");
const pool = mysql.createPool({ host, user, password, database });

const [rows] = await pool.execute("SELECT id, name FROM students WHERE score &gt;= ?", [60]);   // ? แทน $1
const [result] = await pool.execute("INSERT INTO students (name, score) VALUES (?, ?)", ["ปิติ ชูใจ", 76]);
console.log(result.insertId);   // ไม่มี RETURNING ได้เฉพาะรหัสที่เพิ่ม</pre>
</div>
                    <p>ถ้าต่อ MySQL 8.4 ในเครื่องแล้วได้ <code class="inline-code">PUBLIC_KEY_RETRIEVAL_NOT_ALLOWED</code> ให้เพิ่ม <code class="inline-code">allowPublicKeyRetrieval: true</code> <strong>เฉพาะตอนพัฒนาในเครื่องตนเอง</strong> ระบบจริงให้เชื่อมต่อแบบเข้ารหัสด้วย <code class="inline-code">ssl</code></p>
                </div>

                <div class="link-course-box">
                    🔷 <strong>เทียบกับ TypeScript (อ่านเสริม ไม่มีคะแนน)</strong>
                    <p>TypeScript ให้บอกรูปแบบของแถวได้ แต่ <strong>เชื่อตามที่เราบอก</strong> ไม่ได้ตรวจกับฐานข้อมูลจริง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">TypeScript — กำหนดชนิดของแถว (เทียบเท่านั้น)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>interface Student { id: number; name: string; score: number }

const { rows } = await pool.query&lt;Student&gt;("SELECT id, name, score FROM students");
console.log(rows[0].scor);
//                  ~~~~ Property 'scor' does not exist on type 'Student'. Did you mean 'score'?

const stats = await pool.query&lt;{ total: number }&gt;("SELECT count(*) AS total FROM students");
console.log(stats.rows[0].total + 1);   // ไม่มี Error แต่ได้ "61" เพราะของจริงเป็นข้อความ</pre>
</div>
                </div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ตัวอย่างการปฏิบัติการทีละขั้นตอน (Step-by-Step Walkthrough)</h3>
                <p>ทำต่อจากโปรเจกต์ <strong>score-api</strong> ของหน่วยที่ 6 (ขั้นตอนที่ 1–4 ในสัปดาห์แรก ที่เหลือในสัปดาห์ที่สอง):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">โครงสร้างไฟล์</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>score-api/
├── db/
│   ├── 01-schema.sql          ← ใหม่: โครงสร้างตาราง
│   └── 02-seed.sql            ← ใหม่: ข้อมูลตัวอย่าง
├── docker-compose.yml         ← แก้: เพิ่ม db และ mongo
├── .env, .env.example         ← แก้: ค่าของฐานข้อมูล
├── data/students.json         ← ลบ
└── src/
    ├── config.js              ← แก้: อ่านค่า DB_*
    ├── db.js                  ← ใหม่: Pool และ withTransaction
    ├── server.js              ← แก้: ตรวจฐานข้อมูลก่อนเปิด
    ├── lib/params.js          ← แก้: จำกัดค่ารหัส
    ├── middleware/errorHandler.js   ← แก้: แปลง Error ของฐานข้อมูล
    ├── routes/students.js, reports.js   ← แก้เล็กน้อย
    ├── services/studentStore.js     ← เขียนใหม่ด้วย SQL
    └── scripts/               ← แก้ 3 ไฟล์ และเพิ่ม mongo-demo.js</pre>
</div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>แตก Branch และติดตั้งแพ็กเกจ</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch main
git switch -c feature/postgres
docker compose up -d
docker compose exec api npm install pg
docker compose down</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>ออกแบบตารางด้วย SQL</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">db/01-schema.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- โครงสร้างตาราง (PostgreSQL รันไฟล์ในโฟลเดอร์ db ให้เฉพาะครั้งแรกที่สร้างฐานข้อมูล)

CREATE TABLE students (
  id         INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  name       VARCHAR(100) NOT NULL CHECK (trim(name) &lt;&gt; ''),
  score      SMALLINT     NOT NULL CHECK (score BETWEEN 0 AND 100),
  updated_at TIMESTAMPTZ  NOT NULL DEFAULT now()
);

-- ประวัติการแก้คะแนน ลบนักศึกษาแล้วประวัติของคนนั้นถูกลบตาม
CREATE TABLE score_logs (
  id         INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  student_id INTEGER     NOT NULL REFERENCES students (id) ON DELETE CASCADE,
  old_score  SMALLINT    NOT NULL,
  new_score  SMALLINT    NOT NULL,
  changed_at TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE INDEX score_logs_student_id_idx ON score_logs (student_id);</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">db/02-seed.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- ข้อมูลตัวอย่าง ไม่ระบุ id เพราะฐานข้อมูลออกเลขให้
INSERT INTO students (name, score) VALUES
  ('สมชาย ใจดี', 85),
  ('สมหญิง รักเรียน', 92),
  ('สมศักดิ์ ตั้งใจ', 47),
  ('มานี มีนา', 68),
  ('ปิติ ชูใจ', 76),
  ('วีระ กล้าหาญ', 58);</pre>
</div>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><code class="inline-code">IDENTITY</code> ให้ฐานข้อมูลออกเลขเอง และ <strong>ไม่ใช้เลขเดิมซ้ำ</strong> แก้ปัญหาที่ชวนคิดไว้ในหน่วยที่ 4 (ลบรหัส 7 แล้วคนใหม่ได้รหัส 7 อีก) เลขอาจข้ามได้บ้าง ซึ่งเป็นเรื่องปกติ</li>
                            <li><code class="inline-code">TIMESTAMPTZ</code> เก็บเวลาพร้อมเขตเวลา ใช้แทน <code class="inline-code">TIMESTAMP</code> เสมอ</li>
                            <li><code class="inline-code">ON DELETE CASCADE</code> ลบประวัติเมื่อลบนักศึกษา ถ้าต้องเก็บประวัติไว้ ให้ใช้ <code class="inline-code">RESTRICT</code> แทน</li>
                        </ul>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>เพิ่ม PostgreSQL ใน Docker Compose</strong>
                        <p>แก้ <code class="inline-code">.env.example</code> แล้วแก้ <code class="inline-code">.env</code> ให้มีชื่อค่าเหมือนกัน (ลบ <code class="inline-code">DATA_FILE</code> ออก และตั้ง <code class="inline-code">DB_PASSWORD</code> เอง):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.env.example</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ค่าตั้งค่าของ Score API (คัดลอกไฟล์นี้เป็น .env แล้วแก้ค่า)
PORT=4000
LOG_FILE=logs/app.log
# เว็บที่เรียก API จากเบราว์เซอร์ได้ ถ้ามีหลายเว็บให้คั่นด้วยจุลภาค
CORS_ORIGIN=http://localhost:3000
# ฐานข้อมูล: DB_HOST คือชื่อ Service ใน docker-compose.yml
DB_HOST=db
DB_PORT=5432
DB_USER=score_app
DB_PASSWORD=change_me
DB_NAME=score_db
# ใช้เฉพาะแบบฝึก MongoDB
MONGO_URL=mongodb://mongo:27017</pre>
</div>
                        <p>ใน <code class="inline-code">docker-compose.yml</code> เพิ่ม <code class="inline-code">depends_on</code> ให้ <code class="inline-code">api</code> และเพิ่ม Service <code class="inline-code">db</code> กับ <code class="inline-code">mongo</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">docker-compose.yml (ตั้งแต่ depends_on ของ api ถึง mongo)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>    depends_on:
      db:
        condition: service_healthy   # รอจนฐานข้อมูลพร้อมรับคำสั่ง

  db:
    image: postgres:18
    container_name: score-db
    environment:                     # Docker Compose อ่านค่าจากไฟล์ .env
      POSTGRES_USER: ${DB_USER}
      POSTGRES_PASSWORD: ${DB_PASSWORD}
      POSTGRES_DB: ${DB_NAME}
    ports:
      - "127.0.0.1:5433:5432"        # ให้โปรแกรมในเครื่องเราต่อได้เท่านั้น
    volumes:
      - ./db:/docker-entrypoint-initdb.d:ro
      - db_data:/var/lib/postgresql
    healthcheck:
      test: ["CMD-SHELL", "pg_isready -h 127.0.0.1 -U ${DB_USER} -d ${DB_NAME}"]
      interval: 3s
      retries: 20

  # แบบฝึก MongoDB เปิดเมื่อต้องการ: docker compose --profile mongo up -d
  mongo:
    image: mongo:8.0
    profiles: ["mongo"]
    volumes:
      - mongo_data:/data/db</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">docker-compose.yml (ท้ายไฟล์)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>volumes:
  node_modules:
  db_data:
  mongo_data:</pre>
</div>
                        <p>เปิดเฉพาะฐานข้อมูล แล้วดูตารางด้วยโปรแกรม <code class="inline-code">psql</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose up -d db
docker compose exec db psql -U score_app -d score_db</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ใน psql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>\dt
SELECT id, name, score FROM students WHERE score &gt;= 80;
\q</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>score_db=# \dt
             List of tables
 Schema |    Name    | Type  |   Owner   
--------+------------+-------+-----------
 public | score_logs | table | score_app
 public | students   | table | score_app
(2 rows)

score_db=# SELECT id, name, score FROM students WHERE score &gt;= 80;
 id |     name     | score 
----+--------------+-------
  1 | สมชาย ใจดี    |    85
  2 | สมหญิง รักเรียน |    92
(2 rows)</pre>
</div>
                        <p>ไฟล์ในโฟลเดอร์ <code class="inline-code">db</code> ถูกรัน <strong>เฉพาะครั้งแรก</strong> ถ้าแก้ <code class="inline-code">01-schema.sql</code> ภายหลัง ต้องสร้างฐานข้อมูลใหม่ด้วย <code class="inline-code">docker compose down -v</code> ซึ่ง <strong>ลบข้อมูลทั้งหมด</strong> ใช้ได้เฉพาะตอนพัฒนา</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>เชื่อมต่อจาก Node.js</strong>
                        <p>อ่านค่าฐานข้อมูลใน <code class="inline-code">src/config.js</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/config.js (แทนตั้งแต่ // ค่าจาก process.env ถึงจบ config)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ค่าจาก process.env เป็นข้อความเสมอ ต้องแปลงเป็นตัวเลขเอง
function portNumber(name, defaultValue) {
  const port = Number(process.env[name] ?? defaultValue);
  if (!Number.isInteger(port) || port &lt; 1 || port &gt; 65535) {
    errors.push(`${name} ต้องเป็นตัวเลข 1–65535 (ได้รับ "${process.env[name]}")`);
  }
  return port;
}

const config = {
  port: portNumber("PORT", 4000),
  db: {
    host: required("DB_HOST"),
    port: portNumber("DB_PORT", 5432),
    user: required("DB_USER"),
    password: required("DB_PASSWORD"),
    database: required("DB_NAME"),
  },
  logFile: path.resolve(ROOT, required("LOG_FILE")),
  corsOrigins: required("CORS_ORIGIN").split(",").map((origin) =&gt; origin.trim()),
};</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/db.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const { Pool } = require("pg");
const config = require("./config");
const logger = require("./lib/logger");

// สร้างครั้งเดียว ใช้ร่วมกันทั้งโปรแกรม
const pool = new Pool({ ...config.db, max: 10, connectionTimeoutMillis: 5000 });

// การเชื่อมต่อที่ว่างอยู่หลุด เช่น ฐานข้อมูลรีสตาร์ต ถ้าไม่ดักไว้ โปรแกรมจะหยุดทั้งตัว
pool.on("error", (err) =&gt; logger.error(`การเชื่อมต่อฐานข้อมูลหลุด: ${err.message}`));

// ทำงานหลายคำสั่งเป็นชุดเดียว สำเร็จทั้งหมดหรือไม่เกิดอะไรเลย
async function withTransaction(work) {
  const client = await pool.connect();   // ทุกคำสั่งใน Transaction ต้องใช้เส้นเดียวกัน
  try {
    await client.query("BEGIN");
    const result = await work(client);
    await client.query("COMMIT");
    return result;
  } catch (err) {
    await client.query("ROLLBACK");
    throw err;
  } finally {
    client.release();   // คืนเส้นให้ Pool เสมอ ไม่ว่าสำเร็จหรือผิดพลาด
  }
}

module.exports = { pool, withTransaction };</pre>
</div>
                        <p>ตรวจการเชื่อมต่อก่อนเปิดรับคำขอ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/server.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const app = require("./app");
const config = require("./config");
const logger = require("./lib/logger");
const { pool } = require("./db");

async function main() {
  await pool.query("SELECT 1");   // ต่อฐานข้อมูลไม่ได้ ให้รู้ตั้งแต่เริ่ม
  logger.info(`เชื่อมต่อฐานข้อมูล ${config.db.database} แล้ว`);
  app.listen(config.port, () =&gt; {
    logger.info(`Score API ทำงานที่ http://localhost:${config.port}`);
  });
}

main().catch(async (err) =&gt; {
  await logger.error(`เริ่มระบบไม่สำเร็จ: ${err.message}`);
  process.exit(1);
});</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>เขียน studentStore ใหม่ด้วย SQL</strong>
                        <p>ส่วนค้นหา สังเกตว่าทุกค่าจากภายนอกอยู่ในอาร์เรย์ของพารามิเตอร์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/services/studentStore.js (ส่วนที่ 1)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const { pool, withTransaction } = require("../db");
const { HttpError } = require("../lib/errors");
const { studentRules, validate } = require("../lib/validate");

const notFound = (id) =&gt; new HttpError(404, `ไม่พบนักศึกษารหัส ${id}`);

async function findAll({ minScore = 0 } = {}) {
  const { rows } = await pool.query(
    "SELECT id, name, score FROM students WHERE score &gt;= $1::numeric ORDER BY id",
    [minScore],
  );
  return rows;
}

// ค้นหาและแบ่งหน้าในฐานข้อมูล คืนเฉพาะหน้าที่ขอ พร้อมจำนวนทั้งหมด
async function findPage({ minScore, q, page, limit }) {
  const where = "WHERE score &gt;= $1::numeric AND strpos(name, $2) &gt; 0";
  const count = await pool.query(`SELECT count(*)::int AS total FROM students ${where}`, [minScore, q]);
  const { rows } = await pool.query(
    `SELECT id, name, score FROM students ${where} ORDER BY id LIMIT $3 OFFSET $4`,
    [minScore, q, limit, (page - 1) * limit],
  );
  return { students: rows, total: count.rows[0].total };
}

async function findTop(limit) {
  const { rows } = await pool.query(
    "SELECT id, name, score FROM students ORDER BY score DESC, id LIMIT $1",
    [limit],
  );
  return rows;
}

async function findById(id) {
  const { rows } = await pool.query("SELECT id, name, score FROM students WHERE id = $1", [id]);
  if (rows.length === 0) throw notFound(id);
  return rows[0];
}</pre>
</div>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><code class="inline-code">$1::numeric</code> บอกชนิดให้ชัด ถ้าไม่ใส่ <code class="inline-code">?minScore=59.5</code> จะเกิด Error เพราะฐานข้อมูลเดาว่าเป็นจำนวนเต็มตาม <code class="inline-code">score</code></li>
                            <li><code class="inline-code">strpos(name, $2) &gt; 0</code> หาข้อความย่อยเหมือน <code class="inline-code">includes()</code> ถ้าใช้ <code class="inline-code">LIKE</code> เครื่องหมาย <code class="inline-code">%</code> ที่ผู้ใช้พิมพ์จะมีความหมายพิเศษ</li>
                            <li><code class="inline-code">ORDER BY</code> จำเป็นเมื่อแบ่งหน้า ถ้าไม่ใส่ ลำดับอาจเปลี่ยนจนบางคนซ้ำหรือหายไประหว่างหน้า</li>
                        </ul>
                        <p>ส่วนเพิ่ม แก้ไข และลบ การแก้ไขใช้ Transaction เพราะต้องอ่านค่าเดิม แก้คะแนน และบันทึกประวัติให้ครบ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/services/studentStore.js (ส่วนที่ 2)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>async function add(data) {
  const { name, score } = validate(studentRules, data);
  const { rows } = await pool.query(
    "INSERT INTO students (name, score) VALUES ($1, $2) RETURNING id, name, score",
    [name, score],
  );
  return rows[0];
}

// แก้ไข 1 คน โดย build รับข้อมูลเดิม และคืนข้อมูลใหม่
function change(id, build) {
  return withTransaction(async (client) =&gt; {
    // FOR UPDATE ล็อกแถวนี้ไว้ คำขออื่นที่จะแก้คนเดียวกันต้องรอ
    const found = await client.query("SELECT id, name, score FROM students WHERE id = $1 FOR UPDATE", [id]);
    if (found.rows.length === 0) throw notFound(id);
    const old = found.rows[0];

    const { name, score } = validate(studentRules, build(old));
    const { rows } = await client.query(
      "UPDATE students SET name = $1, score = $2, updated_at = now() WHERE id = $3 RETURNING id, name, score",
      [name, score, id],
    );
    if (score !== old.score) {
      await client.query(
        "INSERT INTO score_logs (student_id, old_score, new_score) VALUES ($1, $2, $3)",
        [id, old.score, score],
      );
    }
    return rows[0];
  });
}

const replace = (id, data) =&gt; change(id, () =&gt; data);                     // PUT: แทนทั้งหมด
const patch = (id, data) =&gt; change(id, (old) =&gt; ({ ...old, ...data }));   // PATCH: แก้บางค่า

async function remove(id) {
  const { rowCount } = await pool.query("DELETE FROM students WHERE id = $1", [id]);
  if (rowCount === 0) throw notFound(id);
}

module.exports = { findAll, findPage, findTop, findById, add, replace, patch, remove };</pre>
</div>
                        <p>โค้ดคิวและการเขียนไฟล์ชั่วคราวหายไปทั้งหมด เพราะฐานข้อมูลทำให้แล้ว</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>ปรับเส้นทางและตัวจัดการ Error</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/routes/students.js (2 เส้นทางแรก และแก้บรรทัด require)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const { withGrade } = require("../lib/summary");   // แทน topStudents

// GET /api/students?q=มานี&amp;minScore=60&amp;page=1&amp;limit=50
router.get("/", async (req, res) =&gt; {
  const minScore = parseNumber("minScore", req.query.minScore, 0);
  const q = String(req.query.q ?? "").trim();
  const page = parseInteger("page", req.query.page, { defaultValue: 1 });
  const limit = parseInteger("limit", req.query.limit, { max: 100, defaultValue: 50 });

  const { students, total } = await store.findPage({ minScore, q, page, limit });
  res.set("X-Total-Count", String(total));   // จำนวนทั้งหมดก่อนแบ่งหน้า
  res.json(students);
});

// GET /api/students/top?limit=3 ต้องอยู่ก่อน /:id
router.get("/top", async (req, res) =&gt; {
  const limit = parseInteger("limit", req.query.limit, { max: 100, defaultValue: 3 });
  const students = await store.findTop(limit);
  res.json(students.map(withGrade));
});</pre>
</div>
                        <p>รหัสที่ใหญ่เกินชนิด <code class="inline-code">INTEGER</code> จะทำให้ฐานข้อมูลแจ้ง Error จึงตอบ 404 ตั้งแต่ตรวจรหัส:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/lib/params.js (แก้ parseId และ module.exports)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const MAX_ID = 2147483647;   // ค่ามากที่สุดของชนิด INTEGER ใน PostgreSQL

// ค่าจาก URL เป็นข้อความเสมอ จึงแปลงและตรวจที่นี่ที่เดียว
function parseId(text) {
  if (!/^\d+$/.test(text) || Number(text) &gt; MAX_ID) throw new HttpError(404, `ไม่พบนักศึกษารหัส ${text}`);
  return Number(text);
}

module.exports = { MAX_ID, parseId, parseNumber, parseInteger };</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/routes/reports.js (แก้ require และการตรวจใน /compare)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const { MAX_ID, parseNumber } = require("../lib/params");

  if (!ids.every((id) =&gt; Number.isInteger(id) &amp;&amp; id &gt; 0 &amp;&amp; id &lt;= MAX_ID)) {
    throw new HttpError(400, "ต้องระบุ a และ b เป็นรหัสนักศึกษา");
  }</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/middleware/errorHandler.js (เพิ่มก่อน errorHandler)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// Error จาก PostgreSQL มีรหัส 5 ตัวใน err.code แปลเฉพาะที่เกิดจากข้อมูลของผู้เรียก
const DB_ERRORS = {
  23505: [409, "มีข้อมูลนี้อยู่แล้ว"],              // unique_violation
  23503: [409, "ข้อมูลที่อ้างถึงไม่มีอยู่ หรือยังถูกใช้งาน"],   // foreign_key_violation
  23514: [400, "ข้อมูลไม่ผ่านเงื่อนไขของฐานข้อมูล"],    // check_violation
  22021: [400, "ข้อความมีอักขระที่ไม่รองรับ"],         // character_not_in_repertoire
};</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/middleware/errorHandler.js (เพิ่มใน errorHandler ก่อนส่วน Error ที่ไม่รู้จัก)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>  if (DB_ERRORS[err.code]) {
    const [status, message] = DB_ERRORS[err.code];
    return res.status(status).json({ message });
  }</pre>
</div>
                        <p>สคริปต์ <code class="inline-code">report.js</code>, <code class="inline-code">add-student.js</code> และ <code class="inline-code">export-csv.js</code> ใช้ <code class="inline-code">studentStore</code> เหมือนเดิม เพิ่มเพียงการปิด Pool ไม่เช่นนั้นคำสั่งจะค้างอยู่หลายวินาทีก่อนจบ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/scripts/report.js, add-student.js, export-csv.js (แก้เหมือนกัน)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const { pool } = require("../db");   // เพิ่มด้านบน

main().catch((err) =&gt; {
  // ... เหมือนเดิม ...
}).finally(() =&gt; pool.end());   // ปิดการเชื่อมต่อ โปรแกรมจึงจบได้</pre>
</div>
                        <p>ทดลองทั้งโปรเจกต์ในหน้าเว็บ (ไม่รวมหน้าเอกสาร):</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">ทดลอง Score API บน PostgreSQL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ===== ไฟล์: .env =====
PORT=4000
LOG_FILE=logs/app.log
CORS_ORIGIN=http://localhost:3000
DB_HOST=db
DB_USER=score_app
DB_PASSWORD=score_pass
DB_NAME=score_db
// ===== ไฟล์: db/01-schema.sql =====
-- โครงสร้างตาราง (PostgreSQL รันไฟล์ในโฟลเดอร์ db ให้เฉพาะครั้งแรกที่สร้างฐานข้อมูล)

CREATE TABLE students (
  id         INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  name       VARCHAR(100) NOT NULL CHECK (trim(name) &lt;&gt; ''),
  score      SMALLINT     NOT NULL CHECK (score BETWEEN 0 AND 100),
  updated_at TIMESTAMPTZ  NOT NULL DEFAULT now()
);

-- ประวัติการแก้คะแนน ลบนักศึกษาแล้วประวัติของคนนั้นถูกลบตาม
CREATE TABLE score_logs (
  id         INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  student_id INTEGER     NOT NULL REFERENCES students (id) ON DELETE CASCADE,
  old_score  SMALLINT    NOT NULL,
  new_score  SMALLINT    NOT NULL,
  changed_at TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE INDEX score_logs_student_id_idx ON score_logs (student_id);

// ===== ไฟล์: db/02-seed.sql =====
-- ข้อมูลตัวอย่าง ไม่ระบุ id เพราะฐานข้อมูลออกเลขให้
INSERT INTO students (name, score) VALUES
  ('สมชาย ใจดี', 85),
  ('สมหญิง รักเรียน', 92),
  ('สมศักดิ์ ตั้งใจ', 47),
  ('มานี มีนา', 68),
  ('ปิติ ชูใจ', 76),
  ('วีระ กล้าหาญ', 58);

// ===== ไฟล์: src/config.js =====
const path = require("node:path");

const ROOT = path.join(__dirname, "..");   // โฟลเดอร์หลักของโปรเจกต์
const errors = [];

function required(name) {
  const value = process.env[name];
  if (!value) errors.push(`ไม่ได้กำหนด ${name}`);
  return value ?? "";
}

// ค่าจาก process.env เป็นข้อความเสมอ ต้องแปลงเป็นตัวเลขเอง
function portNumber(name, defaultValue) {
  const port = Number(process.env[name] ?? defaultValue);
  if (!Number.isInteger(port) || port &lt; 1 || port &gt; 65535) {
    errors.push(`${name} ต้องเป็นตัวเลข 1–65535 (ได้รับ "${process.env[name]}")`);
  }
  return port;
}

const config = {
  port: portNumber("PORT", 4000),
  db: {
    host: required("DB_HOST"),
    port: portNumber("DB_PORT", 5432),
    user: required("DB_USER"),
    password: required("DB_PASSWORD"),
    database: required("DB_NAME"),
  },
  logFile: path.resolve(ROOT, required("LOG_FILE")),
  corsOrigins: required("CORS_ORIGIN").split(",").map((origin) =&gt; origin.trim()),
};

// ตั้งค่าผิด ให้หยุดตั้งแต่เริ่ม ดีกว่าไปพังตอนมีผู้ใช้
if (errors.length &gt; 0) {
  console.error("ตั้งค่าไม่ถูกต้อง (ดูตัวอย่างใน .env.example):");
  for (const message of errors) console.error(" -", message);
  process.exit(1);
}

module.exports = config;

// ===== ไฟล์: src/lib/errors.js =====
// Error ที่บอก Status Code มาด้วย ส่วน errors คือรายละเอียดรายช่อง (ถ้ามี)
class HttpError extends Error {
  constructor(status, message, errors) {
    super(message);
    this.name = "HttpError";
    this.status = status;
    this.errors = errors;
  }
}

module.exports = { HttpError };

// ===== ไฟล์: src/lib/grade.js =====
const isValidScore = (score) =&gt; Number.isInteger(score) &amp;&amp; score &gt;= 0 &amp;&amp; score &lt;= 100;

function getGrade(score) {
  if (!isValidScore(score)) {
    throw new RangeError(`คะแนนต้องเป็นจำนวนเต็ม 0–100 (ได้รับ ${JSON.stringify(score)})`);
  }
  if (score &gt;= 80) return "A";
  if (score &gt;= 70) return "B";
  if (score &gt;= 60) return "C";
  if (score &gt;= 50) return "D";
  return "F";
}

module.exports = { isValidScore, getGrade };

// ===== ไฟล์: src/lib/validate.js =====
const { HttpError } = require("./errors");
const { isValidScore } = require("./grade");

// กฎของแต่ละช่อง: คืนข้อความเมื่อผิด คืน undefined เมื่อถูก
const studentRules = {
  name: (value) =&gt; {
    if (typeof value !== "string" || value.trim() === "") return "กรุณากรอกชื่อ";
    if (value.trim().length &gt; 100) return "ชื่อต้องไม่เกิน 100 ตัวอักษร";
  },
  score: (value) =&gt; {
    if (!isValidScore(value)) return "คะแนนต้องเป็นจำนวนเต็ม 0–100";
  },
};

// ตรวจทุกช่องแล้วบอกทีเดียว คืนเฉพาะช่องที่มีกฎ ช่องอื่นถูกทิ้ง
function validate(rules, data) {
  const errors = {};
  const values = {};
  for (const [field, check] of Object.entries(rules)) {
    const value = data?.[field];
    const message = check(value);
    if (message) errors[field] = message;
    else values[field] = typeof value === "string" ? value.trim() : value;
  }
  if (Object.keys(errors).length &gt; 0) throw new HttpError(400, "ข้อมูลไม่ถูกต้อง", errors);
  return values;
}

module.exports = { studentRules, validate };

// ===== ไฟล์: src/lib/params.js =====
const { HttpError } = require("./errors");

const MAX_ID = 2147483647;   // ค่ามากที่สุดของชนิด INTEGER ใน PostgreSQL

// ค่าจาก URL เป็นข้อความเสมอ จึงแปลงและตรวจที่นี่ที่เดียว
function parseId(text) {
  if (!/^\d+$/.test(text) || Number(text) &gt; MAX_ID) throw new HttpError(404, `ไม่พบนักศึกษารหัส ${text}`);
  return Number(text);
}

function parseNumber(name, text, defaultValue) {
  if (text === undefined) return defaultValue;
  const value = Number(text);
  if (text === "" || Number.isNaN(value)) throw new HttpError(400, `${name} ต้องเป็นตัวเลข`);
  return value;
}

// จำนวนเต็มในช่วงที่กำหนด ใช้กับ page และ limit
function parseInteger(name, text, { min = 1, max = Number.MAX_SAFE_INTEGER, defaultValue }) {
  const value = parseNumber(name, text, defaultValue);
  if (!Number.isInteger(value) || value &lt; min || value &gt; max) {
    const range = max === Number.MAX_SAFE_INTEGER ? `ตั้งแต่ ${min} ขึ้นไป` : `${min}–${max}`;
    throw new HttpError(400, `${name} ต้องเป็นจำนวนเต็ม ${range}`);
  }
  return value;
}

module.exports = { MAX_ID, parseId, parseNumber, parseInteger };

// ===== ไฟล์: src/lib/summary.js =====
const { getGrade } = require("./grade");

// เพิ่มเกรดโดยสร้างออบเจกต์ใหม่ ไม่แก้ข้อมูลเดิม
const withGrade = (student) =&gt; ({ ...student, grade: getGrade(student.score) });

function summarize(students) {
  if (students.length === 0) {
    return { count: 0, average: null, max: null, min: null, passed: 0, grades: {} };
  }
  const scores = students.map(({ score }) =&gt; score);
  const total = scores.reduce((sum, score) =&gt; sum + score, 0);
  const grades = students.map(withGrade).reduce((counts, { grade }) =&gt; {
    return { ...counts, [grade]: (counts[grade] ?? 0) + 1 };
  }, {});

  return {
    count: students.length,
    average: Number((total / students.length).toFixed(2)),
    max: Math.max(...scores),
    min: Math.min(...scores),
    passed: scores.filter((score) =&gt; score &gt;= 50).length,
    grades,
  };
}

// เรียงคะแนนมากไปน้อย แล้วเอาเฉพาะอันดับต้น ๆ
const topStudents = (students, limit = 3) =&gt;
  students.toSorted((a, b) =&gt; b.score - a.score).slice(0, limit).map(withGrade);

module.exports = { withGrade, summarize, topStudents };

// ===== ไฟล์: src/lib/logger.js =====
const fs = require("node:fs/promises");
const path = require("node:path");
const config = require("../config");

// ทุกคำขอเขียน Log จึงต้องเข้าคิวทีละบรรทัด ไม่เช่นนั้นบรรทัดอาจทับกัน
let queue = Promise.resolve();

async function save(line) {
  try {
    await fs.mkdir(path.dirname(config.logFile), { recursive: true });
    await fs.appendFile(config.logFile, line + "\n");
  } catch (err) {
    console.error("เขียน Log ไม่ได้:", err.message);   // Log เสีย ต้องไม่ทำให้ระบบหยุด
  }
}

function write(level, message) {
  const line = `${new Date().toISOString()} [${level}] ${message}`;
  console.log(line);
  queue = queue.then(() =&gt; save(line));
  return queue;
}

module.exports = {
  info: (message) =&gt; write("INFO", message),
  error: (message) =&gt; write("ERROR", message),
};

// ===== ไฟล์: src/db.js =====
const { Pool } = require("pg");
const config = require("./config");
const logger = require("./lib/logger");

// สร้างครั้งเดียว ใช้ร่วมกันทั้งโปรแกรม
const pool = new Pool({ ...config.db, max: 10, connectionTimeoutMillis: 5000 });

// การเชื่อมต่อที่ว่างอยู่หลุด เช่น ฐานข้อมูลรีสตาร์ต ถ้าไม่ดักไว้ โปรแกรมจะหยุดทั้งตัว
pool.on("error", (err) =&gt; logger.error(`การเชื่อมต่อฐานข้อมูลหลุด: ${err.message}`));

// ทำงานหลายคำสั่งเป็นชุดเดียว สำเร็จทั้งหมดหรือไม่เกิดอะไรเลย
async function withTransaction(work) {
  const client = await pool.connect();   // ทุกคำสั่งใน Transaction ต้องใช้เส้นเดียวกัน
  try {
    await client.query("BEGIN");
    const result = await work(client);
    await client.query("COMMIT");
    return result;
  } catch (err) {
    await client.query("ROLLBACK");
    throw err;
  } finally {
    client.release();   // คืนเส้นให้ Pool เสมอ ไม่ว่าสำเร็จหรือผิดพลาด
  }
}

module.exports = { pool, withTransaction };

// ===== ไฟล์: src/services/studentStore.js =====
const { pool, withTransaction } = require("../db");
const { HttpError } = require("../lib/errors");
const { studentRules, validate } = require("../lib/validate");

const notFound = (id) =&gt; new HttpError(404, `ไม่พบนักศึกษารหัส ${id}`);

async function findAll({ minScore = 0 } = {}) {
  const { rows } = await pool.query(
    "SELECT id, name, score FROM students WHERE score &gt;= $1::numeric ORDER BY id",
    [minScore],
  );
  return rows;
}

// ค้นหาและแบ่งหน้าในฐานข้อมูล คืนเฉพาะหน้าที่ขอ พร้อมจำนวนทั้งหมด
async function findPage({ minScore, q, page, limit }) {
  const where = "WHERE score &gt;= $1::numeric AND strpos(name, $2) &gt; 0";
  const count = await pool.query(`SELECT count(*)::int AS total FROM students ${where}`, [minScore, q]);
  const { rows } = await pool.query(
    `SELECT id, name, score FROM students ${where} ORDER BY id LIMIT $3 OFFSET $4`,
    [minScore, q, limit, (page - 1) * limit],
  );
  return { students: rows, total: count.rows[0].total };
}

async function findTop(limit) {
  const { rows } = await pool.query(
    "SELECT id, name, score FROM students ORDER BY score DESC, id LIMIT $1",
    [limit],
  );
  return rows;
}

async function findById(id) {
  const { rows } = await pool.query("SELECT id, name, score FROM students WHERE id = $1", [id]);
  if (rows.length === 0) throw notFound(id);
  return rows[0];
}

async function add(data) {
  const { name, score } = validate(studentRules, data);
  const { rows } = await pool.query(
    "INSERT INTO students (name, score) VALUES ($1, $2) RETURNING id, name, score",
    [name, score],
  );
  return rows[0];
}

// แก้ไข 1 คน โดย build รับข้อมูลเดิม และคืนข้อมูลใหม่
function change(id, build) {
  return withTransaction(async (client) =&gt; {
    // FOR UPDATE ล็อกแถวนี้ไว้ คำขออื่นที่จะแก้คนเดียวกันต้องรอ
    const found = await client.query("SELECT id, name, score FROM students WHERE id = $1 FOR UPDATE", [id]);
    if (found.rows.length === 0) throw notFound(id);
    const old = found.rows[0];

    const { name, score } = validate(studentRules, build(old));
    const { rows } = await client.query(
      "UPDATE students SET name = $1, score = $2, updated_at = now() WHERE id = $3 RETURNING id, name, score",
      [name, score, id],
    );
    if (score !== old.score) {
      await client.query(
        "INSERT INTO score_logs (student_id, old_score, new_score) VALUES ($1, $2, $3)",
        [id, old.score, score],
      );
    }
    return rows[0];
  });
}

const replace = (id, data) =&gt; change(id, () =&gt; data);                     // PUT: แทนทั้งหมด
const patch = (id, data) =&gt; change(id, (old) =&gt; ({ ...old, ...data }));   // PATCH: แก้บางค่า

async function remove(id) {
  const { rowCount } = await pool.query("DELETE FROM students WHERE id = $1", [id]);
  if (rowCount === 0) throw notFound(id);
}

module.exports = { findAll, findPage, findTop, findById, add, replace, patch, remove };

// ===== ไฟล์: src/middleware/requestLogger.js =====
const logger = require("../lib/logger");

// บันทึกทุกคำขอหลังตอบเสร็จ เพราะตอนเริ่มยังไม่รู้ Status Code
function requestLogger(req, res, next) {
  const start = Date.now();
  res.on("finish", () =&gt; {
    const path = req.originalUrl.split("?")[0];   // ไม่เก็บ Query เพราะอาจมีข้อมูลส่วนบุคคล
    logger.info(`${req.method} ${path} ${res.statusCode} ${Date.now() - start} ms`);
  });
  next();
}

module.exports = requestLogger;

// ===== ไฟล์: src/middleware/requireJson.js =====
const { HttpError } = require("../lib/errors");

// GET และ DELETE ที่ไม่มี Body จะได้ null จึงผ่านไปได้ ส่วน Content-Type ไม่ตรงจะได้ false
function requireJson(req, res, next) {
  if (req.is("json") === false) throw new HttpError(415, "ต้องส่ง Body เป็น application/json");
  next();
}

module.exports = requireJson;

// ===== ไฟล์: src/middleware/errorHandler.js =====
const { HttpError } = require("../lib/errors");
const logger = require("../lib/logger");

// ไม่ตรงกับเส้นทางใดเลย
function notFound(req, res, next) {
  next(new HttpError(404, `ไม่พบเส้นทาง ${req.method} ${req.path}`));
}

// Error จาก express.json() แปลเป็นข้อความที่ผู้ใช้เข้าใจ
const BODY_ERRORS = {
  "entity.parse.failed": "รูปแบบ JSON ไม่ถูกต้อง",
  "entity.too.large": "ข้อมูลที่ส่งมีขนาดใหญ่เกินไป",
};

// Error จาก PostgreSQL มีรหัส 5 ตัวใน err.code แปลเฉพาะที่เกิดจากข้อมูลของผู้เรียก
const DB_ERRORS = {
  23505: [409, "มีข้อมูลนี้อยู่แล้ว"],              // unique_violation
  23503: [409, "ข้อมูลที่อ้างถึงไม่มีอยู่ หรือยังถูกใช้งาน"],   // foreign_key_violation
  23514: [400, "ข้อมูลไม่ผ่านเงื่อนไขของฐานข้อมูล"],    // check_violation
  22021: [400, "ข้อความมีอักขระที่ไม่รองรับ"],         // character_not_in_repertoire
};

// ต้องมีพารามิเตอร์ครบ 4 ตัว Express จึงรู้ว่าเป็นตัวจัดการ Error
function errorHandler(err, req, res, next) {
  if (res.headersSent) return next(err);   // ตอบไปแล้วบางส่วน แก้อะไรไม่ได้

  if (err instanceof HttpError) {
    return res.status(err.status).json({ message: err.message, errors: err.errors });
  }
  if (err.status &gt;= 400 &amp;&amp; err.status &lt; 500) {
    return res.status(err.status).json({ message: BODY_ERRORS[err.type] ?? "คำขอไม่ถูกต้อง" });
  }

  if (DB_ERRORS[err.code]) {
    const [status, message] = DB_ERRORS[err.code];
    return res.status(status).json({ message });
  }

  // Error ที่ไม่รู้จัก: รายละเอียดอยู่ใน Log ผู้ใช้เห็นเพียงข้อความกลาง ๆ
  logger.error(`${req.method} ${req.path}\n${err.stack}`);
  res.status(500).json({ message: "เกิดข้อผิดพลาดที่เซิร์ฟเวอร์" });
}

module.exports = { notFound, errorHandler };

// ===== ไฟล์: src/routes/system.js =====
const express = require("express");

const router = express.Router();

// ใช้ตรวจว่าเซิร์ฟเวอร์ยังทำงานอยู่ (Health Check)
router.get("/health", (req, res) =&gt; {
  res.json({ status: "ok", uptime: Math.floor(process.uptime()) });
});

// อ่านค่าจาก Query String เช่น /api/hello?name=มานี
router.get("/hello", (req, res) =&gt; {
  const name = req.query.name || "ผู้มาเยือน";
  res.json({ message: `สวัสดี ${name}` });
});

// ส่งสิ่งที่ได้รับกลับไป ใช้ทดลองส่ง Body แบบ JSON
router.post("/echo", (req, res) =&gt; {
  res.json({ contentType: req.headers["content-type"], received: req.body });
});

router.get("/profile", (req, res) =&gt; {
  res.json({ studentId: "6721001", name: "สมชาย ใจดี", level: "ปวส.1" });
});

module.exports = router;

// ===== ไฟล์: src/routes/reports.js =====
const express = require("express");
const { findAll, findById } = require("../services/studentStore");
const { withGrade, summarize, topStudents } = require("../lib/summary");
const { MAX_ID, parseNumber } = require("../lib/params");
const { HttpError } = require("../lib/errors");

const router = express.Router();

// สรุปคะแนนทั้งห้อง เช่น /api/report?minScore=50
router.get("/report", async (req, res) =&gt; {
  const minScore = parseNumber("minScore", req.query.minScore, 0);
  const students = await findAll({ minScore });
  res.json({ summary: summarize(students), top: topStudents(students) });
});

// เปรียบเทียบนักศึกษา 2 คน เช่น /api/compare?a=1&amp;b=4
router.get("/compare", async (req, res) =&gt; {
  const ids = [req.query.a, req.query.b].map(Number);
  if (!ids.every((id) =&gt; Number.isInteger(id) &amp;&amp; id &gt; 0 &amp;&amp; id &lt;= MAX_ID)) {
    throw new HttpError(400, "ต้องระบุ a และ b เป็นรหัสนักศึกษา");
  }
  const [a, b] = await Promise.all(ids.map((id) =&gt; findById(id)));
  res.json({ a: withGrade(a), b: withGrade(b), difference: Math.abs(a.score - b.score) });
});

module.exports = router;

// ===== ไฟล์: src/routes/students.js =====
const express = require("express");
const store = require("../services/studentStore");
const { withGrade } = require("../lib/summary");
const { parseId, parseNumber, parseInteger } = require("../lib/params");

const router = express.Router();

// GET /api/students?q=มานี&amp;minScore=60&amp;page=1&amp;limit=50
router.get("/", async (req, res) =&gt; {
  const minScore = parseNumber("minScore", req.query.minScore, 0);
  const q = String(req.query.q ?? "").trim();
  const page = parseInteger("page", req.query.page, { defaultValue: 1 });
  const limit = parseInteger("limit", req.query.limit, { max: 100, defaultValue: 50 });

  const { students, total } = await store.findPage({ minScore, q, page, limit });
  res.set("X-Total-Count", String(total));   // จำนวนทั้งหมดก่อนแบ่งหน้า
  res.json(students);
});

// GET /api/students/top?limit=3 ต้องอยู่ก่อน /:id
router.get("/top", async (req, res) =&gt; {
  const limit = parseInteger("limit", req.query.limit, { max: 100, defaultValue: 3 });
  const students = await store.findTop(limit);
  res.json(students.map(withGrade));
});

// GET /api/students/4
router.get("/:id", async (req, res) =&gt; {
  res.json(await store.findById(parseId(req.params.id)));
});

// POST /api/students
router.post("/", async (req, res) =&gt; {
  const student = await store.add(req.body);
  res.status(201).location(`/api/students/${student.id}`).json(student);
});

// PUT /api/students/4 ต้องส่งครบทุกค่า
router.put("/:id", async (req, res) =&gt; {
  res.json(await store.replace(parseId(req.params.id), req.body));
});

// PATCH /api/students/4 ส่งเฉพาะค่าที่แก้
router.patch("/:id", async (req, res) =&gt; {
  res.json(await store.patch(parseId(req.params.id), req.body));
});

// DELETE /api/students/4
router.delete("/:id", async (req, res) =&gt; {
  await store.remove(parseId(req.params.id));
  res.status(204).end();   // สำเร็จ และไม่มี Body
});

module.exports = router;

// ===== ไฟล์: src/app.js =====
const express = require("express");
const cors = require("cors");
const config = require("./config");
const requestLogger = require("./middleware/requestLogger");
const requireJson = require("./middleware/requireJson");
const { notFound, errorHandler } = require("./middleware/errorHandler");
const systemRoutes = require("./routes/system");
const reportRoutes = require("./routes/reports");
const studentRoutes = require("./routes/students");

const app = express();
app.disable("x-powered-by");   // ไม่ต้องบอกใครว่าใช้ Express

// 1. ก่อนถึงเส้นทาง: ทำตามลำดับจากบนลงล่าง
app.use(requestLogger);
app.use(cors({ origin: config.corsOrigins, exposedHeaders: ["X-Total-Count", "Location"] }));
app.use(requireJson);
app.use(express.json({ limit: "10kb" }));

// 2. เส้นทาง
app.get("/", (req, res) =&gt; {
  res.send("Score API ทำงานแล้ว");
});
app.use("/api", systemRoutes);
app.use("/api", reportRoutes);
app.use("/api/students", studentRoutes);

// 3. หลังเส้นทาง: ต้องอยู่ล่างสุด และ errorHandler อยู่ท้ายสุด
app.use(notFound);
app.use(errorHandler);

module.exports = app;

// ===== ไฟล์: src/server.js =====
process.loadEnvFile();   // ในโปรเจกต์จริง Docker Compose อ่านให้แล้ว
const app = require("./app");
const config = require("./config");
const logger = require("./lib/logger");
const { pool } = require("./db");

async function main() {
  await pool.query("SELECT 1");   // ต่อฐานข้อมูลไม่ได้ ให้รู้ตั้งแต่เริ่ม
  logger.info(`เชื่อมต่อฐานข้อมูล ${config.db.database} แล้ว`);
  app.listen(config.port, () =&gt; {
    logger.info(`Score API ทำงานที่ http://localhost:${config.port}`);
  });
}

main().catch(async (err) =&gt; {
  await logger.error(`เริ่มระบบไม่สำเร็จ: ${err.message}`);
  process.exit(1);
});

// 📮 GET /api/students?minScore=60&amp;page=2&amp;limit=2
// 📮 GET /api/students?q=มานี
// 📮 GET /api/students?q=%25
// 📮 GET /api/students/top?limit=2
// 📮 POST /api/students {"name":"แก้ว ขยันเรียน","score":88}
// 📮 PATCH /api/students/7 {"score":95}
// 📮 PATCH /api/students/7 {"score":101}
// 📮 DELETE /api/students/7
// 📮 POST /api/students {"name":"คนใหม่ ได้รหัสใหม่","score":50}
// 📮 GET /api/students/99999999999
// 📮 GET /api/report</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>พิสูจน์ว่าผู้ใช้เดิมไม่ได้รับผลกระทบ</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose up -d
docker compose logs -f api</pre>
</div>
                        <p>เมื่อเห็น <code class="inline-code">เชื่อมต่อฐานข้อมูล score_db แล้ว</code> กด <strong>Ctrl+C</strong> เพื่อออกจาก Log แล้วตรวจ 4 เรื่อง:</p>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li>เปิด Postman กด <strong>Run</strong> Collection ชุดเดิมจากหน่วยที่ 6 <strong>โดยไม่แก้อะไร</strong> ต้องผ่านทั้งหมด</li>
                            <li>PATCH คะแนนของรหัส 4 แล้วดูประวัติ: <code class="inline-code">docker compose exec db psql -U score_app -d score_db -c "SELECT * FROM score_logs"</code></li>
                            <li><code class="inline-code">docker compose restart</code> แล้วเรียกรายชื่ออีกครั้ง ข้อมูลที่เพิ่มต้องยังอยู่</li>
                            <li><code class="inline-code">docker compose stop db</code> แล้วเรียกรายชื่อ ต้องได้ 500 ข้อความกลาง ๆ ส่วน <code class="inline-code">/api/health</code> ยังตอบได้ จากนั้น <code class="inline-code">docker compose start db</code> แล้วเรียกใหม่ ต้องกลับมาใช้ได้ <strong>โดยไม่ต้องรีสตาร์ต API</strong></li>
                        </ul>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">password authentication failed</code></strong> — แก้ <code class="inline-code">DB_PASSWORD</code> หลังสร้างฐานข้อมูลแล้ว รหัสเดิมยังอยู่ใน Volume ให้ใช้รหัสเดิม หรือสร้างใหม่ด้วย <code class="inline-code">docker compose down -v</code> (ข้อมูลหาย)</li>
                                <li><strong><code class="inline-code">relation "students" does not exist</code></strong> — ไฟล์ SQL ไม่ได้ถูกรัน ดูสาเหตุด้วย <code class="inline-code">docker compose logs db</code> แก้แล้วสร้างฐานข้อมูลใหม่</li>
                                <li><strong><code class="inline-code">getaddrinfo ENOTFOUND db</code> หรือ <code class="inline-code">EAI_AGAIN db</code></strong> — ฐานข้อมูลไม่ได้เปิด หรือรันคำสั่งนอกคอนเทนเนอร์ ซึ่งไม่รู้จักชื่อ <code class="inline-code">db</code></li>
                                <li><strong><code class="inline-code">bind message supplies 1 parameters, but prepared statement "" requires 2</code></strong> — จำนวน <code class="inline-code">$1</code>, <code class="inline-code">$2</code> ไม่เท่ากับจำนวนค่าในอาร์เรย์</li>
                                <li><strong>คำขอค้างนาน แล้วได้ <code class="inline-code">timeout exceeded when trying to connect</code></strong> — ลืม <code class="inline-code">client.release()</code> จนการเชื่อมต่อหมด Pool</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>ทดลอง MongoDB เพื่อเปรียบเทียบ</strong>
                        <p>งานนี้แยกจาก API ไม่กระทบข้อมูลเดิม ติดตั้งและเปิด MongoDB:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec api npm install mongodb
docker compose --profile mongo up -d</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/scripts/mongo-demo.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const { MongoClient } = require("mongodb");

const client = new MongoClient(process.env.MONGO_URL);

async function main() {
  const students = client.db("score_db").collection("students");
  await students.deleteMany({});   // ล้างของเดิม ให้รันซ้ำได้

  // 1. เพิ่ม: การเข้าเรียนซ้อนอยู่ในเอกสารของนักศึกษาได้เลย ไม่ต้องมีอีกตาราง
  await students.insertMany([
    { _id: 1, name: "สมชาย ใจดี", score: 85, attendances: [{ date: "2026-12-14", status: "present" }] },
    { _id: 3, name: "สมศักดิ์ ตั้งใจ", score: 47, attendances: [{ date: "2026-12-14", status: "late" }] },
    { _id: 4, name: "มานี มีนา", score: 68, attendances: [] },
  ]);

  // 2. ค้นหา: $gte คือมากกว่าหรือเท่ากับ
  const passed = await students.find({ score: { $gte: 60 } }).project({ name: 1, score: 1 }).sort({ score: -1 }).toArray();
  console.log("60 คะแนนขึ้นไป:", passed);

  // 3. แก้ไข: $set เปลี่ยนค่า และ $push เพิ่มในอาร์เรย์
  await students.updateOne({ _id: 4 }, { $set: { score: 72 }, $push: { attendances: { date: "2026-12-15", status: "late" } } });
  console.log("หลังแก้ไข:", await students.findOne({ _id: 4 }));

  // 4. สรุป: Aggregation ทำงานทีละขั้น เทียบได้กับ GROUP BY
  const summary = await students.aggregate([
    { $unwind: "$attendances" },
    { $group: { _id: "$attendances.status", count: { $sum: 1 } } },
    { $sort: { _id: 1 } },
  ]).toArray();
  console.log("สรุปการเข้าเรียน:", summary);

  // 5. ถ้าไม่ตั้งกฎไว้ MongoDB รับข้อมูลผิดชนิด และไม่มีชื่อ
  await students.insertOne({ _id: 99, score: "สูงมาก" });
  console.log("ข้อมูลที่ไม่มีใครตรวจ:", await students.findOne({ _id: 99 }));
}

main().catch((err) =&gt; {
  console.error("ทำงานไม่สำเร็จ:", err.message);
  process.exitCode = 1;
}).finally(() =&gt; client.close());</pre>
</div>
                        <p>เพิ่ม <code class="inline-code">"mongo": "node src/scripts/mongo-demo.js"</code> ใน <code class="inline-code">scripts</code> แล้วรัน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec api npm run mongo</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>60 คะแนนขึ้นไป: [
  { _id: 1, name: 'สมชาย ใจดี', score: 85 },
  { _id: 4, name: 'มานี มีนา', score: 68 }
]
หลังแก้ไข: {
  _id: 4,
  name: 'มานี มีนา',
  score: 72,
  attendances: [ { date: '2026-12-15', status: 'late' } ]
}
สรุปการเข้าเรียน: [ { _id: 'late', count: 2 }, { _id: 'present', count: 1 } ]
ข้อมูลที่ไม่มีใครตรวจ: { _id: 99, score: 'สูงมาก' }</pre>
</div>
                        <p>เทียบกับ PostgreSQL: การเข้าเรียนไม่ต้องมีอีกตาราง แต่เอกสารรหัส 99 ไม่มีชื่อและคะแนนเป็นข้อความ <strong>โดยไม่มี Error</strong> เมื่อทดลองเสร็จ ปิดด้วย <code class="inline-code">docker compose --profile mongo stop mongo</code></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 9</div>
                    <div class="step-detail">
                        <strong>ปรับ README และบันทึกงาน</strong>
                        <p>แก้ <code class="inline-code">version</code> เป็น <code class="inline-code">0.7.0</code> ใน <code class="inline-code">package.json</code> และ <code class="inline-code">openapi.yaml</code> เพิ่มส่วนฐานข้อมูลใน README และแทน <code class="inline-code">DATA_FILE</code> ในตารางค่าตั้งค่าด้วย <code class="inline-code">DB_*</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">README.md (เพิ่มก่อนส่วนเอกสาร API)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>## ฐานข้อมูล

- โครงสร้างตารางอยู่ที่ [db/01-schema.sql](db/01-schema.sql) ข้อมูลตัวอย่างอยู่ที่ [db/02-seed.sql](db/02-seed.sql)
- เปิดดูด้วย DBeaver หรือ pgAdmin: host `localhost`, port `5433` ชื่อผู้ใช้และรหัสผ่านตามไฟล์ `.env`
- PostgreSQL รันไฟล์ใน `db` เฉพาะครั้งแรก ถ้าต้องการเริ่มใหม่ให้ใช้ `docker compose down -v` (**ลบข้อมูลทั้งหมด**)</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git rm data/students.json
git add .
git status
git commit -m "feat: store students in PostgreSQL"
git switch main
git merge feature/postgres
git push</pre>
</div>
                        <p>ตรวจใน <code class="inline-code">git status</code> ว่า <strong>ไม่มี <code class="inline-code">.env</code></strong> เพราะมีรหัสผ่านของฐานข้อมูล ถ้าทำใบงานที่ 6 ไว้ ให้เก็บ <code class="inline-code">data/attendances.json</code> ไว้ก่อน จะย้ายในใบงานนี้</p>
                    </div>
                </div>

            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล (Assignment)</h3>
                <p><strong>ใบงานที่ 7: ย้ายการเข้าเรียนไป PostgreSQL</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> นำ API การเข้าเรียนที่ออกแบบในใบงานที่ 6 มาเก็บใน PostgreSQL ทำงานบน Branch <code class="inline-code">feature/assignment-7</code>:</p>
                <ul style="margin-left: 20px;">
                    <li>เขียน <code class="inline-code">db/03-attendances.sql</code> สร้างตาราง <code class="inline-code">attendances</code> มี Foreign Key ไปที่ <code class="inline-code">students</code>, <code class="inline-code">CHECK</code> สถานะ และ <code class="inline-code">UNIQUE (student_id, date)</code> แล้วรันกับฐานข้อมูลที่มีอยู่ด้วย <code class="inline-code">docker compose exec db psql -U score_app -d score_db -f /docker-entrypoint-initdb.d/03-attendances.sql</code> โดยไม่ต้องลบข้อมูลเดิม</li>
                    <li>เขียน <code class="inline-code">src/services/attendanceStore.js</code> และเส้นทาง: ดูประวัติของ 1 คน กรองด้วย <code class="inline-code">from</code> และ <code class="inline-code">to</code>, บันทึก 1 รายการ, แก้สถานะ ใช้พารามิเตอร์ทุกคำสั่ง และคืนวันที่แบบ <code class="inline-code">YYYY-MM-DD</code></li>
                    <li>เพิ่ม <code class="inline-code">POST /api/attendances</code> บันทึกทั้งห้องในครั้งเดียว รับ <code class="inline-code">{ "date": "2026-12-15", "records": [{ "studentId": 1, "status": "present" }] }</code> ต้องใช้ Transaction ถ้ามี 1 คนผิด ต้องไม่มีใครถูกบันทึก</li>
                    <li>แปลง Error: บันทึกซ้ำเป็น 409 และไม่มีนักศึกษาเป็น 404</li>
                    <li>เพิ่มเส้นทางใหม่ใน <code class="inline-code">openapi.yaml</code> และคำขอใน Postman รวมกรณีที่ Transaction ย้อนกลับ</li>
                    <li>เขียนใน README 5–8 บรรทัด ว่าถ้าใช้ MongoDB เก็บการเข้าเรียน จะออกแบบเอกสารอย่างไร ดีหรือด้อยกว่าอย่างไร</li>
                    <li>commit, merge, push และส่งลิงก์ GitHub พร้อมภาพผลการ Run Collection และผล <code class="inline-code">SELECT</code> จากตาราง <code class="inline-code">attendances</code></li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 10 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• ออกแบบตารางพร้อม Foreign Key, CHECK และ UNIQUE ถูกต้อง (2 คะแนน)</li>
                    <li>• เส้นทางดู บันทึก และแก้ไข ทำงานตรงตามสัญญา และกรองตามวันที่ได้ (3 คะแนน)</li>
                    <li>• บันทึกทั้งห้องด้วย Transaction ย้อนกลับได้จริง และคืนการเชื่อมต่อเสมอ (2 คะแนน)</li>
                    <li>• ใช้พารามิเตอร์ทุกคำสั่ง แปลง Error ถูก Status และไม่มีรหัสผ่านใน Git (1 คะแนน)</li>
                    <li>• ชุดทดสอบ Postman ผ่าน และเอกสารตรงกับของจริง (1 คะแนน)</li>
                    <li>• เปรียบเทียบกับ MongoDB มีเหตุผล อธิบายโค้ดได้ และส่งตรงเวลา (1 คะแนน)</li>
                </ul>
            </section>

            <div class="link-course-box">
                ➡️ <strong>หน่วยถัดไป:</strong> <a href="unit8.php">หน่วยที่ 8</a> ตอนนี้ใครก็แก้คะแนนได้ หน่วยหน้าจะเพิ่มตารางผู้ใช้ เก็บรหัสผ่านแบบแฮช เข้าสู่ระบบด้วย JWT และให้เฉพาะครูแก้คะแนนได้
            </div>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/node-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/node-runner.js"); ?>"></script>
</body>

</html>
