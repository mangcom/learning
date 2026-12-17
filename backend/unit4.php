<?php
$base_dir = "../";
$active_nav = "backend";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 4: Express.js Architecture &amp; Routing</title>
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
            <h2>หน่วยที่ 4: Express.js Architecture &amp; Routing</h2>
            <p>สัปดาห์ที่ 4-5 | เวลาเรียนรวม 10 ชั่วโมง (ทฤษฎี 2 ชม. ปฏิบัติ 8 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>Express 5</strong> จับคู่คำขอกับเส้นทาง (Method + Path) แล้วเรียกฟังก์ชันที่เตรียมไว้ หน่วยนี้เรียนการออกแบบเส้นทาง ลำดับการตรวจ การรับค่าจาก <strong>params, query และ body</strong> การตอบ Status Code ให้ถูกต้อง และการแยกไฟล์ด้วย <strong>express.Router()</strong></p>
                    <p>ในปฏิบัติการ <strong>Score API</strong> จะมีเส้นทาง <code class="inline-code">/api/students</code> ครบทั้งค้นหา อ่าน เพิ่ม แก้ไข และลบ โดยข้อมูลบันทึกลงไฟล์จริง</p>
                </div>
            </section>

            <div class="link-course-box">
                🔗 <strong>เรียนร่วมกับวิชาอื่นอย่างไร</strong>
                <ul style="margin: 8px 0 0 20px; line-height: 1.8;">
                    <li><strong>ถ้าเรียนพร้อม Front-End:</strong> <code class="inline-code">/api/students</code> ใช้ชื่อค่า <code class="inline-code">id</code>, <code class="inline-code">name</code>, <code class="inline-code">score</code> และรูปแบบ Error <code class="inline-code">{ message }</code> แบบเดียวกับ <a href="../frontend/unit6.php">Front-End หน่วยที่ 6</a> จึงนำ API ของหน่วยนี้ไปต่อหน้าเว็บได้ (ต้องเปิด CORS ในหน่วยที่ 5 ก่อน ถ้าเรียกจากเบราว์เซอร์โดยตรง)</li>
                    <li><strong>ถ้าเรียน Back-End ก่อน:</strong> ใช้ Postman แทนหน้าเว็บได้ทั้งหน่วย ส่วนกล่อง "เทียบกับ TypeScript" ข้ามได้ ไม่มีคะแนน</li>
                </ul>
            </div>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายหน้าที่ของ Express, Router และ Service ในการตอบคำขอได้<br>2. เลือก Method, Path และ Status Code ให้เหมาะกับงานได้<br>3. อธิบายความต่างของ params, query, body และของ PUT กับ PATCH ได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. สร้างเส้นทาง CRUD ครบทุก Method และตรวจค่าที่รับจาก URL ได้<br>2. แยกเส้นทางเป็นไฟล์ด้วย <code class="inline-code">express.Router()</code> และจัดลำดับเส้นทางได้ถูกต้อง<br>3. ทดสอบ API ทั้งกรณีสำเร็จและผิดพลาดด้วย Postman และบันทึกเป็น Collection ได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. ออกแบบ API โดยคำนึงถึงผู้ที่จะนำไปใช้ ตั้งชื่อสม่ำเสมอและตอบข้อความที่เข้าใจได้<br>2. ทดสอบกรณีผิดพลาดทุกครั้ง ไม่ทดสอบเฉพาะกรณีที่สำเร็จ</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 4</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-4-1">เรื่องที่ 4.1: Express 5 ทำงานอย่างไร</a></li>
                    <li><a href="#topic-4-2">เรื่องที่ 4.2: เส้นทาง (Route) และลำดับการตรวจ</a></li>
                    <li><a href="#topic-4-3">เรื่องที่ 4.3: รับค่าจากคำขอ — params, query และ body</a></li>
                    <li><a href="#topic-4-4">เรื่องที่ 4.4: ตอบกลับให้ถูกต้องด้วย res</a></li>
                    <li><a href="#topic-4-5">เรื่องที่ 4.5: แยกไฟล์ด้วย express.Router()</a></li>
                    <li><a href="#topic-4-6">เรื่องที่ 4.6: CRUD ครบทุก Method</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: สร้าง /api/students ครบทุก Method (9 ขั้นตอน)</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>กล่องโค้ดที่มีปุ่ม <strong style="color:#15803d;">▶ Try it Yourself</strong> แก้ไขแล้วกดรันได้ในหน้านี้ทันที ถ้าแก้จนสับสนให้กด <strong>↺ คืนค่าเดิม</strong></p>
                <p>กล่องที่เปิดเซิร์ฟเวอร์จะมีช่อง <strong>📮 ส่งคำขอ</strong> กดปุ่มตัวอย่างทีละปุ่มจากซ้ายไปขวา ข้อมูลที่เพิ่มหรือลบจะคงอยู่จนกว่าจะกดรันใหม่</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <!-- ===================== 4.1 ===================== -->
                <h4 class="topic-title" id="topic-4-1">เรื่องที่ 4.1: Express 5 ทำงานอย่างไร</h4>
                <p>
                    <strong>Express</strong> เป็นเฟรมเวิร์กที่ทำงานบน <code class="inline-code">node:http</code> หน้าที่หลักคือดูว่าคำขอที่เข้ามา <strong>ตรงกับเส้นทาง (Route) ใด</strong> แล้วเรียกฟังก์ชันของเส้นทางนั้น ฟังก์ชันนี้เรียกว่า <strong>Handler</strong> รับ 2 ค่า คือ <code class="inline-code">req</code> (คำขอ) และ <code class="inline-code">res</code> (คำตอบ)
                </p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit4-request-flow.svg" alt="คำขอเข้าที่ app.js ส่งต่อให้ Router ใน routes/students.js เรียก services/studentStore.js อ่านไฟล์ข้อมูล แล้วตอบกลับเป็น JSON" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 4.1:</strong> เส้นทางของคำขอใน Score API
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>แต่ละชั้นมีหน้าที่เดียว: <strong>Router</strong> รู้เรื่อง HTTP (อ่าน <code class="inline-code">req</code> ตอบ Status Code) ส่วน <strong>Service</strong> รู้เรื่องข้อมูล ไม่รู้จัก <code class="inline-code">req</code> และ <code class="inline-code">res</code> เลย สคริปต์ในหน่วยที่ 3 จึงเรียก Service ตัวเดียวกันได้</p>
                <p>วิชานี้ใช้ <strong>Express 5</strong> ตัวอย่างเก่าในอินเทอร์เน็ตมักเป็น Express 4 จุดที่ต่างและพบบ่อย:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="30%">เรื่อง</th><th>Express 4</th><th>Express 5</th></tr>
                    <tr><td>Handler แบบ async เกิด Error</td><td>ต้องดักเองและเรียก <code class="inline-code">next(err)</code> ไม่เช่นนั้นคำขอค้าง</td><td>Express ดักให้ และตอบ 500</td></tr>
                    <tr><td>ไม่ได้ส่ง Body</td><td><code class="inline-code">req.body</code> เป็น <code class="inline-code">{}</code> เมื่อใช้ <code class="inline-code">express.json()</code></td><td><code class="inline-code">req.body</code> เป็น <code class="inline-code">undefined</code></td></tr>
                    <tr><td>เส้นทางแบบ "อะไรก็ได้"</td><td><code class="inline-code">/files/*</code></td><td><code class="inline-code">/files/*path</code> ต้องตั้งชื่อ</td></tr>
                    <tr><td>ค่าที่มีหรือไม่มีก็ได้</td><td><code class="inline-code">/users/:id?</code></td><td><code class="inline-code">/users{/:id}</code></td></tr>
                </table>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — Error ใน Handler แบบ async</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const express = require("express");
const app = express();

app.get("/api/ok", async (req, res) =&gt; {
  res.json({ message: "ปกติ" });
});

app.get("/api/broken", async (req, res) =&gt; {
  throw new Error("อ่านข้อมูลไม่สำเร็จ");   // Express 5 ดักให้ เซิร์ฟเวอร์ไม่ล่ม
});

app.post("/api/body", express.json(), (req, res) =&gt; {
  res.json({ hasBody: req.body !== undefined });
});

app.listen(4000, () =&gt; console.log("พร้อมที่พอร์ต 4000"));

// 📮 GET /api/ok
// 📮 GET /api/broken
// 📮 POST /api/body
// 📮 POST /api/body {"score":85}</pre>
</div>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://expressjs.com/en/guide/migrating-5.html" target="_blank" rel="noopener">Express: Migrating to Express 5</a></div>

                <!-- ===================== 4.2 ===================== -->
                <h4 class="topic-title" id="topic-4-2">เรื่องที่ 4.2: เส้นทาง (Route) และลำดับการตรวจ</h4>
                <p>เส้นทางหนึ่งประกอบด้วย <strong>Method + Path</strong> ที่อยู่เดียวกันแต่คนละ Method ถือเป็นคนละเส้นทาง Path ใน REST ใช้ <strong>คำนามพหูพจน์</strong> และให้ Method เป็นตัวบอกการกระทำ:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="36%">ควรใช้</th><th>ไม่ควรใช้</th><th>ความหมาย</th></tr>
                    <tr><td><code class="inline-code">GET /api/students</code></td><td><code class="inline-code">GET /api/getStudents</code></td><td>อ่านรายการ</td></tr>
                    <tr><td><code class="inline-code">POST /api/students</code></td><td><code class="inline-code">POST /api/addStudent</code></td><td>เพิ่ม 1 รายการ</td></tr>
                    <tr><td><code class="inline-code">DELETE /api/students/4</code></td><td><code class="inline-code">GET /api/deleteStudent?id=4</code></td><td>ลบรหัส 4</td></tr>
                </table>
                <p>Express ตรวจ <strong>จากบนลงล่าง</strong> พบอันแรกที่ตรงก็ใช้อันนั้น เส้นทางที่มีตัวแปรอย่าง <code class="inline-code">/:id</code> ตรงกับข้อความใดก็ได้ จึงต้องอยู่ <strong>หลัง</strong> เส้นทางที่เจาะจงกว่า ตัวอย่างนี้วางผิดลำดับ:</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — ลำดับผิด หา /top ไม่พบ</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const express = require("express");
const app = express();

app.get("/api/students/:id", (req, res) =&gt; {
  res.json({ route: "/:id", id: req.params.id });
});

// ไปไม่ถึงบรรทัดนี้ เพราะ "top" ตรงกับ :id ไปแล้ว
app.get("/api/students/top", (req, res) =&gt; {
  res.json({ route: "/top" });
});

// ไม่ตรงกับเส้นทางใดเลย (ต้องอยู่ล่างสุด)
app.use((req, res) =&gt; {
  res.status(404).json({ message: `ไม่พบเส้นทาง ${req.method} ${req.path}` });
});

app.listen(4000, () =&gt; console.log("พร้อมที่พอร์ต 4000"));

// 📮 GET /api/students/4
// 📮 GET /api/students/top
// 📮 POST /api/students/4
// 📮 GET /api/teachers</pre>
</div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> (1) ย้าย <code class="inline-code">/top</code> ขึ้นมาไว้ก่อน <code class="inline-code">/:id</code> แล้วส่งคำขอใหม่ (2) ย้าย <code class="inline-code">app.use</code> ไปไว้บนสุด ดูว่าเส้นทางอื่นเป็นอย่างไร</div>

                <!-- ===================== 4.3 ===================== -->
                <h4 class="topic-title" id="topic-4-3">เรื่องที่ 4.3: รับค่าจากคำขอ — params, query และ body</h4>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit4-url-parts.svg" alt="ส่วนประกอบของคำขอ path parameter อยู่ในเส้นทาง query string อยู่หลังเครื่องหมายคำถาม และ body ส่งแยกจาก URL" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 4.2:</strong> ค่า 3 แบบที่มากับคำขอ
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="22%">อ่านจาก</th><th>ใช้เมื่อ</th><th>ชนิดข้อมูล</th></tr>
                    <tr><td><code class="inline-code">req.params</code></td><td>ระบุว่า <strong>รายการไหน</strong> เช่น รหัส 4</td><td>ข้อความเสมอ</td></tr>
                    <tr><td><code class="inline-code">req.query</code></td><td><strong>กรอง เรียง แบ่งหน้า</strong> ไม่ใส่ก็ได้</td><td>ข้อความ หรืออาร์เรย์ถ้าส่งซ้ำ</td></tr>
                    <tr><td><code class="inline-code">req.body</code></td><td><strong>ข้อมูลที่จะบันทึก</strong> ใช้กับ POST, PUT, PATCH</td><td>ตาม JSON ที่ส่งมา</td></tr>
                </table>
                <p>ค่าใน URL เป็นข้อความ จึงเทียบกับรหัสที่เป็นตัวเลขด้วย <code class="inline-code">===</code> ตรง ๆ ไม่ได้ ต้องแปลงและตรวจก่อน:</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — แปลงและตรวจค่าจาก URL</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const express = require("express");
const app = express();
const students = [
  { id: 1, name: "สมชาย ใจดี", score: 85 },
  { id: 4, name: "มานี มีนา", score: 68 },
];

app.get("/api/wrong/:id", (req, res) =&gt; {
  const found = students.find((s) =&gt; s.id === req.params.id);   // 4 === "4" เป็น false
  res.json({ type: typeof req.params.id, found: found ?? null });
});

app.get("/api/students/:id", (req, res) =&gt; {
  const student = students.find((s) =&gt; s.id === Number(req.params.id));
  if (!student) return res.status(404).json({ message: `ไม่พบนักศึกษารหัส ${req.params.id}` });
  res.json(student);
});

app.get("/api/students", (req, res) =&gt; {
  const { q = "", minScore = "0" } = req.query;   // ไม่ส่งมา ใช้ค่าเริ่มต้น
  const min = Number(minScore);
  if (Number.isNaN(min)) return res.status(400).json({ message: "minScore ต้องเป็นตัวเลข" });
  res.json(students.filter((s) =&gt; s.name.includes(q) &amp;&amp; s.score &gt;= min));
});

app.listen(4000, () =&gt; console.log("พร้อมที่พอร์ต 4000"));

// 📮 GET /api/wrong/4
// 📮 GET /api/students/4
// 📮 GET /api/students/99
// 📮 GET /api/students?minScore=80
// 📮 GET /api/students?q=มานี&amp;minScore=60
// 📮 GET /api/students?minScore=abc</pre>
</div>
                <p><strong>ห้ามส่งรหัสผ่านหรือ Token ใน URL</strong> เพราะ URL ถูกเก็บในประวัติเบราว์เซอร์และ Log ของเซิร์ฟเวอร์ ให้ส่งใน Body หรือ Header</p>

                <!-- ===================== 4.4 ===================== -->
                <h4 class="topic-title" id="topic-4-4">เรื่องที่ 4.4: ตอบกลับให้ถูกต้องด้วย res</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="44%">คำสั่ง</th><th>ผลลัพธ์</th></tr>
                    <tr><td><code class="inline-code">res.json(data)</code></td><td>200 พร้อม JSON</td></tr>
                    <tr><td><code class="inline-code">res.status(201).location(url).json(data)</code></td><td>สร้างแล้ว พร้อมบอกที่อยู่ของรายการใหม่</td></tr>
                    <tr><td><code class="inline-code">res.status(204).end()</code></td><td>สำเร็จ ไม่มี Body (ใช้ตอนลบ)</td></tr>
                    <tr><td><code class="inline-code">res.status(400).json({ message })</code></td><td>ผู้เรียกส่งข้อมูลผิด</td></tr>
                    <tr><td><code class="inline-code">res.status(404).json({ message })</code></td><td>ไม่พบรายการ</td></tr>
                </table>
                <p>หนึ่งคำขอตอบได้ <strong>ครั้งเดียว</strong> <code class="inline-code">res.json()</code> ไม่ได้หยุดฟังก์ชัน จึงต้องใส่ <code class="inline-code">return</code> เมื่อตอบก่อนจบฟังก์ชัน ถ้าลืมจะเกิด Error ใน Terminal และถ้าไม่ตอบเลย ผู้เรียกจะรอจนหมดเวลา:</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — ลืม return</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const express = require("express");
const app = express();

app.get("/api/wrong/:id", (req, res) =&gt; {
  if (req.params.id !== "4") {
    res.status(404).json({ message: "ไม่พบ" });   // ลืม return
  }
  console.log("ยังทำงานต่อ ทั้งที่ตอบ 404 ไปแล้ว");
  if (!res.headersSent) res.json({ id: 4 });      // ถ้าไม่ตรวจ จะเกิด Error
});

app.get("/api/right/:id", (req, res) =&gt; {
  if (req.params.id !== "4") return res.status(404).json({ message: "ไม่พบ" });
  console.log("มาถึงเฉพาะเมื่อพบ");
  res.json({ id: 4 });
});

app.listen(4000, () =&gt; console.log("พร้อมที่พอร์ต 4000"));

// 📮 GET /api/wrong/99
// 📮 GET /api/right/99
// 📮 GET /api/right/4</pre>
</div>
                <p>ในโปรเจกต์จริง ข้อความที่พบคือ <code class="inline-code">Cannot set headers after they are sent to the client</code> เมื่อเห็นข้อความนี้ให้หาจุดที่ลืม <code class="inline-code">return</code></p>

                <!-- ===================== 4.5 ===================== -->
                <h4 class="topic-title" id="topic-4-5">เรื่องที่ 4.5: แยกไฟล์ด้วย express.Router()</h4>
                <p>เมื่อมีเส้นทางมากขึ้น ไฟล์เดียวจะยาวและแก้ชนกันเมื่อทำงานเป็นทีม <strong>Router</strong> คือกลุ่มเส้นทางที่แยกไว้ในไฟล์ของตัวเอง แล้วนำมาต่อกับ <code class="inline-code">app</code> ด้วย <code class="inline-code">app.use(คำนำหน้า, router)</code> เส้นทางในไฟล์จึงเขียนสั้นลง:</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — 3 ไฟล์</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ===== ไฟล์: src/routes/students.js =====
const express = require("express");
const router = express.Router();

router.get("/", (req, res) =&gt; res.json({ route: "รายการ", baseUrl: req.baseUrl }));
router.get("/:id", (req, res) =&gt; res.json({ route: "รายคน", id: req.params.id }));

module.exports = router;   // ลืมบรรทัดนี้ จะเปิดเซิร์ฟเวอร์ไม่ได้
// ===== ไฟล์: src/app.js =====
const express = require("express");
const studentRoutes = require("./routes/students");

const app = express();
app.use("/api/students", studentRoutes);   // "/" ในไฟล์ Router จึงหมายถึง /api/students

module.exports = app;
// ===== ไฟล์: src/server.js =====
const app = require("./app");

app.listen(4000, () =&gt; console.log("พร้อมที่พอร์ต 4000"));

// 📮 GET /api/students
// 📮 GET /api/students/4
// 📮 GET /students/4</pre>
</div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> (1) ลบ <code class="inline-code">module.exports = router</code> แล้วอ่าน Error (2) เปลี่ยนใน Router เป็น <code class="inline-code">router.get("/api/students", ...)</code> แล้วหาว่าต้องเรียก URL ใดจึงจะพบ</div>
                <p><strong>ทำไมแยก app.js กับ server.js:</strong> <code class="inline-code">app.js</code> ประกอบเส้นทางแต่ไม่เปิดพอร์ต ชุดทดสอบใน <a href="unit9.php">หน่วยที่ 9</a> จึงเรียก <code class="inline-code">app</code> มาทดสอบได้โดยไม่ต้องเปิดเซิร์ฟเวอร์</p>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://expressjs.com/en/guide/routing.html" target="_blank" rel="noopener">Express: Routing</a></div>

                <!-- ===================== 4.6 ===================== -->
                <h4 class="topic-title" id="topic-4-6">เรื่องที่ 4.6: CRUD ครบทุก Method</h4>
                <p><strong>CRUD</strong> คือ 4 งานพื้นฐานกับข้อมูล: สร้าง (Create) อ่าน (Read) แก้ไข (Update) ลบ (Delete)</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="34%">Method และ Path</th><th>งาน</th><th>สำเร็จ</th><th>ส่งซ้ำ 2 ครั้ง</th></tr>
                    <tr><td><code class="inline-code">GET /api/students</code></td><td>อ่าน</td><td>200</td><td>ข้อมูลไม่เปลี่ยน</td></tr>
                    <tr><td><code class="inline-code">POST /api/students</code></td><td>เพิ่ม</td><td>201</td><td><strong>ได้ 2 คน</strong></td></tr>
                    <tr><td><code class="inline-code">PUT /api/students/4</code></td><td>แทนทั้งหมด</td><td>200</td><td>ผลเหมือนส่งครั้งเดียว</td></tr>
                    <tr><td><code class="inline-code">PATCH /api/students/4</code></td><td>แก้บางค่า</td><td>200</td><td>เหมือนเดิม ถ้าส่งค่าตรง ๆ</td></tr>
                    <tr><td><code class="inline-code">DELETE /api/students/4</code></td><td>ลบ</td><td>204</td><td>ยังคงถูกลบ (ครั้งที่สองตอบ 404)</td></tr>
                </table>
                <p>คุณสมบัติ "ส่งซ้ำแล้วผลบนเซิร์ฟเวอร์เท่าเดิม" เรียกว่า <strong>Idempotent</strong> สำคัญเมื่ออินเทอร์เน็ตหลุดแล้วโปรแกรมส่งคำขอใหม่เอง POST ไม่มีคุณสมบัตินี้ หน้าเว็บจึงต้องปิดปุ่มบันทึกระหว่างรอ</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — PUT เทียบกับ PATCH</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const express = require("express");
const app = express();
app.use(express.json());

let student = { id: 4, name: "มานี มีนา", score: 68 };

// PUT แทนทั้งหมด: ค่าที่ไม่ส่งมาจะหายไป จึงต้องบังคับให้ส่งครบ
app.put("/api/students/4", (req, res) =&gt; {
  const { name, score } = req.body;
  student = { id: 4, name, score };
  res.json(student);
});

// PATCH แก้บางค่า: ค่าที่ไม่ส่งมาคงเดิม
app.patch("/api/students/4", (req, res) =&gt; {
  const { name = student.name, score = student.score } = req.body;
  student = { id: 4, name, score };
  res.json(student);
});

app.listen(4000, () =&gt; console.log("พร้อมที่พอร์ต 4000"));

// 📮 PATCH /api/students/4 {"score":75}
// 📮 PUT /api/students/4 {"name":"มานี มีนา","score":80}
// 📮 PUT /api/students/4 {"score":90}</pre>
</div>
                <p>คำขอสุดท้ายทำให้ <strong>ชื่อหายไป</strong> ในปฏิบัติการ PUT จะตรวจว่าส่งครบก่อนบันทึก</p>

                <div class="link-course-box">
                    🔷 <strong>เทียบกับ TypeScript (อ่านเสริม ไม่มีคะแนน)</strong>
                    <p>เส้นทางเดียวกันเมื่อเขียนด้วย TypeScript จะบอกชนิดของ <code class="inline-code">params</code> และคำตอบไว้ล่วงหน้า ตัวตรวจจึงพบข้อผิดพลาดก่อนรัน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">TypeScript — src/routes/students.ts (เทียบเท่านั้น)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import express, { type Request, type Response } from "express";

interface Student {
  id: number;
  name: string;
  score: number;
}

const students: Student[] = [{ id: 4, name: "มานี มีนา", score: 68 }];
const router = express.Router();

router.get("/:id", (req: Request&lt;{ id: string }&gt;, res: Response&lt;Student | { message: string }&gt;) =&gt; {
  const student = students.find((s) =&gt; s.id === Number(req.params.id));
  if (!student) {
    res.status(404).json({ message: "ไม่พบนักศึกษา" });
    return;
  }
  res.json(student);
});

export default router;</pre>
</div>
                    <p>ถ้าลืม <code class="inline-code">Number()</code> ตัวตรวจจะแจ้งทันทีว่าเทียบ <code class="inline-code">number</code> กับ <code class="inline-code">string</code> ไม่มีทางตรงกัน ซึ่งคือข้อผิดพลาดในเรื่องที่ 4.3 ส่วน JavaScript จะพบเมื่อรันและทดสอบเท่านั้น แต่ทั้งสองภาษา <strong>ต้องตรวจข้อมูลจากผู้ใช้เองตอนรัน</strong> เหมือนกัน</p>
                </div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ตัวอย่างการปฏิบัติการทีละขั้นตอน (Step-by-Step Walkthrough)</h3>
                <p>ทำต่อจากโปรเจกต์ <strong>score-api</strong> ของหน่วยที่ 3 แบ่งเป็น 2 สัปดาห์: <strong>สัปดาห์ที่ 4</strong> ทำขั้นตอนที่ 1–5 (แยกไฟล์และอ่านข้อมูล) <strong>สัปดาห์ที่ 5</strong> ทำขั้นตอนที่ 6–9 (เพิ่ม แก้ไข ลบ และทดสอบ)</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">โครงสร้างไฟล์</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>score-api/
├── README.md                  ← แก้: ตาราง Endpoint
├── package.json               ← แก้: version 0.4.0
└── src/
    ├── server.js              ← แก้: เหลือเฉพาะเปิดพอร์ต
    ├── app.js                 ← ใหม่: ประกอบเส้นทางทั้งหมด
    ├── routes/
    │   ├── system.js          ← ใหม่: health, hello, echo, profile
    │   ├── reports.js         ← ใหม่: report, compare
    │   └── students.js        ← ใหม่: CRUD นักศึกษา
    ├── lib/errors.js          ← แก้: เพิ่ม sendError
    ├── lib/params.js          ← ใหม่: แปลงค่าจาก URL
    └── services/studentStore.js ← แก้: เพิ่มค้นหา แก้ไข ลบ</pre>
</div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>แตก Branch และเตรียมตัวช่วย</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch main
git switch -c feature/students-api
mkdir src/routes
docker compose up -d</pre>
</div>
                        <p>เพิ่มฟังก์ชัน <code class="inline-code">sendError</code> เพื่อให้ทุกเส้นทางตอบ Error รูปแบบเดียวกัน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/lib/errors.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// Error ที่บอก Status Code มาด้วย เพื่อให้ส่วนที่ตอบ HTTP รู้ว่าต้องตอบอะไร
class HttpError extends Error {
  constructor(status, message) {
    super(message);
    this.name = "HttpError";
    this.status = status;
  }
}

// ตอบ Error เป็น JSON ใช้ใน catch ของทุกเส้นทาง
function sendError(res, err) {
  if (!err.status) throw err;   // Error ที่ไม่รู้จัก ส่งต่อให้ Express ตอบ 500
  res.status(err.status).json({ message: err.message });
}

module.exports = { HttpError, sendError };</pre>
</div>
                        <p>และสร้างตัวแปลงค่าจาก URL:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/lib/params.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const { HttpError } = require("./errors");

// ค่าจาก URL เป็นข้อความเสมอ จึงแปลงและตรวจที่นี่ที่เดียว
function parseId(text) {
  if (!/^\d+$/.test(text)) throw new HttpError(404, `ไม่พบนักศึกษารหัส ${text}`);
  return Number(text);
}

function parseNumber(name, text, defaultValue) {
  if (text === undefined) return defaultValue;
  const value = Number(text);
  if (text === "" || Number.isNaN(value)) throw new HttpError(400, `${name} ต้องเป็นตัวเลข`);
  return value;
}

module.exports = { parseId, parseNumber };</pre>
</div>
                        <p><code class="inline-code">/api/students/abc</code> ตอบ 404 เพราะไม่มีนักศึกษาที่อยู่นั้น ส่วน <code class="inline-code">?minScore=abc</code> ตอบ 400 เพราะที่อยู่ถูกแล้วแต่ตัวกรองผิด</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>ย้ายเส้นทางเดิมออกจาก server.js</strong>
                        <p>ย้ายเส้นทางทั่วไปของหน่วยที่ 1–2 ไปไว้ใน <code class="inline-code">system.js</code> เปลี่ยน <code class="inline-code">app</code> เป็น <code class="inline-code">router</code> และตัด <code class="inline-code">/api</code> ออกจากหน้าเส้นทาง (ถ้ามีเส้นทางจากใบงาน ให้ย้ายมาด้วย):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/routes/system.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const express = require("express");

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

module.exports = router;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/routes/reports.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const express = require("express");
const { findAll, findById } = require("../services/studentStore");
const { withGrade, summarize, topStudents } = require("../lib/summary");
const { parseNumber } = require("../lib/params");
const { HttpError, sendError } = require("../lib/errors");

const router = express.Router();

// สรุปคะแนนทั้งห้อง เช่น /api/report?minScore=50
router.get("/report", async (req, res) =&gt; {
  try {
    const minScore = parseNumber("minScore", req.query.minScore, 0);
    const students = await findAll({ minScore });
    res.json({ summary: summarize(students), top: topStudents(students) });
  } catch (err) {
    sendError(res, err);
  }
});

// เปรียบเทียบนักศึกษา 2 คน เช่น /api/compare?a=1&amp;b=4
router.get("/compare", async (req, res) =&gt; {
  try {
    const ids = [req.query.a, req.query.b].map(Number);
    if (!ids.every(Number.isInteger)) throw new HttpError(400, "ต้องระบุ a และ b เป็นรหัสนักศึกษา");
    const [a, b] = await Promise.all(ids.map((id) =&gt; findById(id)));
    res.json({ a: withGrade(a), b: withGrade(b), difference: Math.abs(a.score - b.score) });
  } catch (err) {
    sendError(res, err);
  }
});

module.exports = router;</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>แยก app.js กับ server.js</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/app.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const express = require("express");
const systemRoutes = require("./routes/system");
const reportRoutes = require("./routes/reports");
const studentRoutes = require("./routes/students");

const app = express();

// แปลง Body ที่เป็น JSON ให้เป็นออบเจกต์ใน req.body
app.use(express.json());

app.get("/", (req, res) =&gt; {
  res.send("Score API ทำงานแล้ว");
});

// แต่ละกลุ่มเส้นทางอยู่ในไฟล์ของตัวเอง
app.use("/api", systemRoutes);
app.use("/api", reportRoutes);
app.use("/api/students", studentRoutes);

// ไม่ตรงกับเส้นทางใดข้างบน → ตอบ 404 เป็น JSON (ต้องอยู่ล่างสุด)
app.use((req, res) =&gt; {
  res.status(404).json({ message: `ไม่พบเส้นทาง ${req.method} ${req.path}` });
});

module.exports = app;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/server.js (แทนของเดิมทั้งไฟล์)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const app = require("./app");
const config = require("./config");
const logger = require("./lib/logger");

app.listen(config.port, () =&gt; {
  logger.info(`Score API ทำงานที่ http://localhost:${config.port}`);
});</pre>
</div>
                        <p>ตอนนี้ยังไม่มี <code class="inline-code">routes/students.js</code> nodemon จึงแจ้ง <code class="inline-code">Cannot find module './routes/students'</code> เป็นเรื่องปกติ จะสร้างในขั้นตอนที่ 5</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>เพิ่มการค้นหาใน studentStore</strong>
                        <p>แก้ฟังก์ชัน <code class="inline-code">findAll</code> ให้รับคำค้น <code class="inline-code">q</code> เพิ่ม:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/services/studentStore.js (เฉพาะ findAll)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>async function findAll({ minScore = 0, q = "" } = {}) {
  const students = await readAll();
  return students.filter(({ name, score }) =&gt; score &gt;= minScore &amp;&amp; name.includes(q));
}</pre>
</div>
                        <p>ค่าเริ่มต้น <code class="inline-code">q = ""</code> ทำให้โค้ดเดิมที่เรียก <code class="inline-code">findAll()</code> ยังใช้ได้ เพราะทุกชื่อถือว่ามีข้อความว่างอยู่ในตัว</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>สร้างเส้นทางอ่านข้อมูล (GET)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/routes/students.js (ส่วนแรก)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const express = require("express");
const store = require("../services/studentStore");
const { topStudents } = require("../lib/summary");
const { parseId, parseNumber } = require("../lib/params");
const { sendError } = require("../lib/errors");

const router = express.Router();

// GET /api/students?q=มานี&amp;minScore=60
router.get("/", async (req, res) =&gt; {
  try {
    const minScore = parseNumber("minScore", req.query.minScore, 0);
    const q = String(req.query.q ?? "").trim();
    res.json(await store.findAll({ minScore, q }));
  } catch (err) {
    sendError(res, err);
  }
});

// GET /api/students/top?limit=3 ต้องอยู่ก่อน /:id
router.get("/top", async (req, res) =&gt; {
  try {
    const limit = parseNumber("limit", req.query.limit, 3);
    res.json(topStudents(await store.findAll(), limit));
  } catch (err) {
    sendError(res, err);
  }
});

// GET /api/students/4
router.get("/:id", async (req, res) =&gt; {
  try {
    res.json(await store.findById(parseId(req.params.id)));
  } catch (err) {
    sendError(res, err);
  }
});

// ขั้นตอนที่ 7 จะเพิ่มเส้นทางอื่นตรงนี้

module.exports = router;</pre>
</div>
                        <p>ทดสอบด้วย Postman:</p>
<table class="grading-table" style="margin: 12px 0;"><tr style="background:#f1f5f9;"><th>คำขอ</th><th>ต้องได้</th></tr><tr><td><code class="inline-code">GET /api/students</code></td><td>200 ได้ 6 คน</td></tr><tr><td><code class="inline-code">GET /api/students?q=มานี</code></td><td>200 ได้ 1 คน</td></tr><tr><td><code class="inline-code">GET /api/students?minScore=80</code></td><td>200 ได้ 2 คน</td></tr><tr><td><code class="inline-code">GET /api/students?minScore=abc</code></td><td>400 <code class="inline-code">minScore ต้องเป็นตัวเลข</code></td></tr><tr><td><code class="inline-code">GET /api/students/top?limit=1</code></td><td>200 ได้สมหญิง 92 คะแนน</td></tr><tr><td><code class="inline-code">GET /api/students/4</code></td><td>200 ได้มานี</td></tr><tr><td><code class="inline-code">GET /api/students/99</code></td><td>404 <code class="inline-code">ไม่พบนักศึกษารหัส 99</code></td></tr><tr><td><code class="inline-code">GET /api/report</code> และ <code class="inline-code">/api/health</code></td><td>200 เหมือนก่อนแยกไฟล์</td></tr></table>
                        <p>จบสัปดาห์ที่ 4 ให้บันทึกงาน: <code class="inline-code">git add .</code> แล้ว <code class="inline-code">git commit -m "feat: split routes and add student queries"</code></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>เพิ่มการแก้ไขและลบใน studentStore</strong>
                        <p>แทนที่ตั้งแต่ฟังก์ชัน <code class="inline-code">add</code> จนจบไฟล์ด้วยโค้ดนี้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/services/studentStore.js (ตั้งแต่ add ลงไป)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ตรวจข้อมูล และคืนเฉพาะค่าที่อนุญาต ค่าอื่นที่แนบมาถูกทิ้ง
function check({ name, score }) {
  if (typeof name !== "string" || name.trim() === "") throw new HttpError(400, "กรุณาระบุชื่อ");
  if (!isValidScore(score)) throw new HttpError(400, "คะแนนต้องเป็นจำนวนเต็ม 0–100");
  return { name: name.trim(), score };
}

async function add(data) {
  const values = check(data);
  return inQueue(async () =&gt; {
    const students = await readAll();
    const id = Math.max(0, ...students.map((s) =&gt; s.id)) + 1;
    const student = { id, ...values };
    await writeAll([...students, student]);
    return student;
  });
}

// แก้ไข 1 คน โดย build รับข้อมูลเดิม และคืนข้อมูลใหม่
function change(id, build) {
  return inQueue(async () =&gt; {
    const old = await findById(id);   // ไม่พบจะโยน 404
    const student = { id, ...check(build(old)) };
    const students = await readAll();
    await writeAll(students.map((s) =&gt; (s.id === id ? student : s)));
    return student;
  });
}

const replace = (id, data) =&gt; change(id, () =&gt; data);                     // PUT: แทนทั้งหมด
const patch = (id, data) =&gt; change(id, (old) =&gt; ({ ...old, ...data }));   // PATCH: แก้บางค่า

function remove(id) {
  return inQueue(async () =&gt; {
    await findById(id);
    const students = await readAll();
    await writeAll(students.filter((s) =&gt; s.id !== id));
  });
}

module.exports = { findAll, findById, add, replace, patch, remove };</pre>
</div>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><code class="inline-code">check</code> ใช้ร่วมกันทั้งเพิ่มและแก้ไข กฎจึงอยู่ที่เดียว และทิ้งค่าที่ไม่รู้จัก เช่น <code class="inline-code">role</code> หรือ <code class="inline-code">id</code> ที่แอบส่งมา</li>
                            <li>PUT และ PATCH ต่างกันเพียงข้อมูลตั้งต้น จึงใช้ <code class="inline-code">change</code> ตัวเดียวกัน</li>
                            <li>ทุกงานที่เขียนไฟล์ผ่าน <code class="inline-code">inQueue</code> จากหน่วยที่ 3 การอ่าน แก้ และเขียนจึงไม่แทรกกัน</li>
                        </ul>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>สร้างเส้นทาง POST, PUT, PATCH และ DELETE</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/routes/students.js (เพิ่มก่อน module.exports)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// POST /api/students
router.post("/", async (req, res) =&gt; {
  try {
    const student = await store.add(req.body ?? {});
    res.status(201).location(`/api/students/${student.id}`).json(student);
  } catch (err) {
    sendError(res, err);
  }
});

// PUT /api/students/4 ต้องส่งครบทุกค่า
router.put("/:id", async (req, res) =&gt; {
  try {
    res.json(await store.replace(parseId(req.params.id), req.body ?? {}));
  } catch (err) {
    sendError(res, err);
  }
});

// PATCH /api/students/4 ส่งเฉพาะค่าที่แก้
router.patch("/:id", async (req, res) =&gt; {
  try {
    res.json(await store.patch(parseId(req.params.id), req.body ?? {}));
  } catch (err) {
    sendError(res, err);
  }
});

// DELETE /api/students/4
router.delete("/:id", async (req, res) =&gt; {
  try {
    await store.remove(parseId(req.params.id));
    res.status(204).end();   // สำเร็จ และไม่มี Body
  } catch (err) {
    sendError(res, err);
  }
});</pre>
</div>
                        <p><code class="inline-code">req.body ?? {}</code> จำเป็นใน Express 5 เพราะเมื่อไม่ส่ง Body ค่าจะเป็น <code class="inline-code">undefined</code></p>
                        <p>สังเกตว่า <code class="inline-code">try/catch</code> ซ้ำกันทุกเส้นทาง <a href="unit5.php">หน่วยที่ 5</a> จะย้ายไปไว้ที่เดียวด้วย Middleware</p>
                        <p>ทดลองทั้งโปรเจกต์ในหน้าเว็บ (ใช้ไฟล์จริงของปฏิบัติการ):</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">ทดลอง Score API ทั้งโปรเจกต์</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ===== ไฟล์: .env =====
PORT=4000
DATA_FILE=data/students.json
LOG_FILE=logs/app.log
// ===== ไฟล์: data/students.json =====
[
  { "id": 1, "name": "สมชาย ใจดี", "score": 85 },
  { "id": 2, "name": "สมหญิง รักเรียน", "score": 92 },
  { "id": 3, "name": "สมศักดิ์ ตั้งใจ", "score": 47 },
  { "id": 4, "name": "มานี มีนา", "score": 68 },
  { "id": 5, "name": "ปิติ ชูใจ", "score": 76 },
  { "id": 6, "name": "วีระ กล้าหาญ", "score": 58 }
]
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
const port = Number(process.env.PORT ?? 4000);
if (!Number.isInteger(port) || port &lt; 1 || port &gt; 65535) {
  errors.push(`PORT ต้องเป็นตัวเลข 1–65535 (ได้รับ "${process.env.PORT}")`);
}

const config = {
  port,
  dataFile: path.resolve(ROOT, required("DATA_FILE")),
  logFile: path.resolve(ROOT, required("LOG_FILE")),
};

// ตั้งค่าผิด ให้หยุดตั้งแต่เริ่ม ดีกว่าไปพังตอนมีผู้ใช้
if (errors.length &gt; 0) {
  console.error("ตั้งค่าไม่ถูกต้อง (ดูตัวอย่างใน .env.example):");
  for (const message of errors) console.error(" -", message);
  process.exit(1);
}

module.exports = config;

// ===== ไฟล์: src/lib/errors.js =====
// Error ที่บอก Status Code มาด้วย เพื่อให้ส่วนที่ตอบ HTTP รู้ว่าต้องตอบอะไร
class HttpError extends Error {
  constructor(status, message) {
    super(message);
    this.name = "HttpError";
    this.status = status;
  }
}

// ตอบ Error เป็น JSON ใช้ใน catch ของทุกเส้นทาง
function sendError(res, err) {
  if (!err.status) throw err;   // Error ที่ไม่รู้จัก ส่งต่อให้ Express ตอบ 500
  res.status(err.status).json({ message: err.message });
}

module.exports = { HttpError, sendError };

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

// ===== ไฟล์: src/lib/params.js =====
const { HttpError } = require("./errors");

// ค่าจาก URL เป็นข้อความเสมอ จึงแปลงและตรวจที่นี่ที่เดียว
function parseId(text) {
  if (!/^\d+$/.test(text)) throw new HttpError(404, `ไม่พบนักศึกษารหัส ${text}`);
  return Number(text);
}

function parseNumber(name, text, defaultValue) {
  if (text === undefined) return defaultValue;
  const value = Number(text);
  if (text === "" || Number.isNaN(value)) throw new HttpError(400, `${name} ต้องเป็นตัวเลข`);
  return value;
}

module.exports = { parseId, parseNumber };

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

async function write(level, message) {
  const line = `${new Date().toISOString()} [${level}] ${message}`;
  console.log(line);
  try {
    await fs.mkdir(path.dirname(config.logFile), { recursive: true });
    await fs.appendFile(config.logFile, line + "\n");
  } catch (err) {
    console.error("เขียน Log ไม่ได้:", err.message);   // Log เสีย ต้องไม่ทำให้ระบบหยุด
  }
}

module.exports = {
  info: (message) =&gt; write("INFO", message),
  error: (message) =&gt; write("ERROR", message),
};

// ===== ไฟล์: src/services/studentStore.js =====
const fs = require("node:fs/promises");
const config = require("../config");
const { HttpError } = require("../lib/errors");
const { isValidScore } = require("../lib/grade");

async function readAll() {
  const text = await fs.readFile(config.dataFile, "utf8");
  return JSON.parse(text);
}

// เขียนไฟล์ชั่วคราวให้เสร็จก่อน แล้วเปลี่ยนชื่อทับ ถ้าไฟดับกลางทาง ไฟล์เดิมยังอยู่ครบ
async function writeAll(students) {
  const tempFile = config.dataFile + ".tmp";
  await fs.writeFile(tempFile, JSON.stringify(students, null, 2) + "\n");
  await fs.rename(tempFile, config.dataFile);
}

// ให้งานเขียนเข้าคิวทีละงาน ป้องกันสองคำขอเขียนทับกัน
let queue = Promise.resolve();
function inQueue(task) {
  const result = queue.then(task);
  queue = result.catch(() =&gt; {});   // งานหนึ่งล้มเหลว งานถัดไปยังทำต่อได้
  return result;
}

async function findAll({ minScore = 0, q = "" } = {}) {
  const students = await readAll();
  return students.filter(({ name, score }) =&gt; score &gt;= minScore &amp;&amp; name.includes(q));
}

async function findById(id) {
  const students = await readAll();
  const student = students.find((s) =&gt; s.id === id);
  if (!student) throw new HttpError(404, `ไม่พบนักศึกษารหัส ${id}`);
  return student;
}

// ตรวจข้อมูล และคืนเฉพาะค่าที่อนุญาต ค่าอื่นที่แนบมาถูกทิ้ง
function check({ name, score }) {
  if (typeof name !== "string" || name.trim() === "") throw new HttpError(400, "กรุณาระบุชื่อ");
  if (!isValidScore(score)) throw new HttpError(400, "คะแนนต้องเป็นจำนวนเต็ม 0–100");
  return { name: name.trim(), score };
}

async function add(data) {
  const values = check(data);
  return inQueue(async () =&gt; {
    const students = await readAll();
    const id = Math.max(0, ...students.map((s) =&gt; s.id)) + 1;
    const student = { id, ...values };
    await writeAll([...students, student]);
    return student;
  });
}

// แก้ไข 1 คน โดย build รับข้อมูลเดิม และคืนข้อมูลใหม่
function change(id, build) {
  return inQueue(async () =&gt; {
    const old = await findById(id);   // ไม่พบจะโยน 404
    const student = { id, ...check(build(old)) };
    const students = await readAll();
    await writeAll(students.map((s) =&gt; (s.id === id ? student : s)));
    return student;
  });
}

const replace = (id, data) =&gt; change(id, () =&gt; data);                     // PUT: แทนทั้งหมด
const patch = (id, data) =&gt; change(id, (old) =&gt; ({ ...old, ...data }));   // PATCH: แก้บางค่า

function remove(id) {
  return inQueue(async () =&gt; {
    await findById(id);
    const students = await readAll();
    await writeAll(students.filter((s) =&gt; s.id !== id));
  });
}

module.exports = { findAll, findById, add, replace, patch, remove };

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
const { parseNumber } = require("../lib/params");
const { HttpError, sendError } = require("../lib/errors");

const router = express.Router();

// สรุปคะแนนทั้งห้อง เช่น /api/report?minScore=50
router.get("/report", async (req, res) =&gt; {
  try {
    const minScore = parseNumber("minScore", req.query.minScore, 0);
    const students = await findAll({ minScore });
    res.json({ summary: summarize(students), top: topStudents(students) });
  } catch (err) {
    sendError(res, err);
  }
});

// เปรียบเทียบนักศึกษา 2 คน เช่น /api/compare?a=1&amp;b=4
router.get("/compare", async (req, res) =&gt; {
  try {
    const ids = [req.query.a, req.query.b].map(Number);
    if (!ids.every(Number.isInteger)) throw new HttpError(400, "ต้องระบุ a และ b เป็นรหัสนักศึกษา");
    const [a, b] = await Promise.all(ids.map((id) =&gt; findById(id)));
    res.json({ a: withGrade(a), b: withGrade(b), difference: Math.abs(a.score - b.score) });
  } catch (err) {
    sendError(res, err);
  }
});

module.exports = router;

// ===== ไฟล์: src/routes/students.js =====
const express = require("express");
const store = require("../services/studentStore");
const { topStudents } = require("../lib/summary");
const { parseId, parseNumber } = require("../lib/params");
const { sendError } = require("../lib/errors");

const router = express.Router();

// GET /api/students?q=มานี&amp;minScore=60
router.get("/", async (req, res) =&gt; {
  try {
    const minScore = parseNumber("minScore", req.query.minScore, 0);
    const q = String(req.query.q ?? "").trim();
    res.json(await store.findAll({ minScore, q }));
  } catch (err) {
    sendError(res, err);
  }
});

// GET /api/students/top?limit=3 ต้องอยู่ก่อน /:id
router.get("/top", async (req, res) =&gt; {
  try {
    const limit = parseNumber("limit", req.query.limit, 3);
    res.json(topStudents(await store.findAll(), limit));
  } catch (err) {
    sendError(res, err);
  }
});

// GET /api/students/4
router.get("/:id", async (req, res) =&gt; {
  try {
    res.json(await store.findById(parseId(req.params.id)));
  } catch (err) {
    sendError(res, err);
  }
});

// POST /api/students
router.post("/", async (req, res) =&gt; {
  try {
    const student = await store.add(req.body ?? {});
    res.status(201).location(`/api/students/${student.id}`).json(student);
  } catch (err) {
    sendError(res, err);
  }
});

// PUT /api/students/4 ต้องส่งครบทุกค่า
router.put("/:id", async (req, res) =&gt; {
  try {
    res.json(await store.replace(parseId(req.params.id), req.body ?? {}));
  } catch (err) {
    sendError(res, err);
  }
});

// PATCH /api/students/4 ส่งเฉพาะค่าที่แก้
router.patch("/:id", async (req, res) =&gt; {
  try {
    res.json(await store.patch(parseId(req.params.id), req.body ?? {}));
  } catch (err) {
    sendError(res, err);
  }
});

// DELETE /api/students/4
router.delete("/:id", async (req, res) =&gt; {
  try {
    await store.remove(parseId(req.params.id));
    res.status(204).end();   // สำเร็จ และไม่มี Body
  } catch (err) {
    sendError(res, err);
  }
});

module.exports = router;

// ===== ไฟล์: src/app.js =====
const express = require("express");
const systemRoutes = require("./routes/system");
const reportRoutes = require("./routes/reports");
const studentRoutes = require("./routes/students");

const app = express();

// แปลง Body ที่เป็น JSON ให้เป็นออบเจกต์ใน req.body
app.use(express.json());

app.get("/", (req, res) =&gt; {
  res.send("Score API ทำงานแล้ว");
});

// แต่ละกลุ่มเส้นทางอยู่ในไฟล์ของตัวเอง
app.use("/api", systemRoutes);
app.use("/api", reportRoutes);
app.use("/api/students", studentRoutes);

// ไม่ตรงกับเส้นทางใดข้างบน → ตอบ 404 เป็น JSON (ต้องอยู่ล่างสุด)
app.use((req, res) =&gt; {
  res.status(404).json({ message: `ไม่พบเส้นทาง ${req.method} ${req.path}` });
});

module.exports = app;

// ===== ไฟล์: src/server.js =====
process.loadEnvFile();   // ในโปรเจกต์จริง Docker Compose อ่านให้แล้ว
const app = require("./app");
const config = require("./config");
const logger = require("./lib/logger");

app.listen(config.port, () =&gt; {
  logger.info(`Score API ทำงานที่ http://localhost:${config.port}`);
});

// 📮 GET /api/students
// 📮 GET /api/students?q=มานี&amp;minScore=60
// 📮 GET /api/students/top?limit=1
// 📮 POST /api/students {"name":"แก้ว ขยันเรียน","score":88,"role":"teacher"}
// 📮 POST /api/students {"name":"แก้ว","score":101}
// 📮 PATCH /api/students/7 {"score":95}
// 📮 PUT /api/students/7 {"score":90}
// 📮 GET /api/students/7
// 📮 DELETE /api/students/7
// 📮 GET /api/students/7
// 📮 GET /api/students/abc
// 📮 GET /api/report?minScore=60</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>ทดสอบครบทุกกรณีด้วย Postman Collection</strong>
                        <p>ใน Postman สร้าง <strong>Collection</strong> ชื่อ <code class="inline-code">Score API</code> และตัวแปรของ Collection ชื่อ <code class="inline-code">baseUrl</code> ค่า <code class="inline-code">http://localhost:4000</code> แล้วสร้างคำขอโดยเขียน URL เป็น <code class="inline-code">&#123;&#123;baseUrl&#125;&#125;/api/students</code> สำหรับ POST, PUT และ PATCH เลือก <strong>Body → raw → JSON</strong> ส่งตามลำดับนี้:</p>
<table class="grading-table" style="margin: 12px 0;"><tr style="background:#f1f5f9;"><th>คำขอ</th><th>Body</th><th>ต้องได้</th></tr><tr><td><code class="inline-code">POST /api/students</code></td><td><code class="inline-code">{"name":"แก้ว ขยันเรียน","score":88}</code></td><td>201 รหัส 7 และ Header <code class="inline-code">Location: /api/students/7</code></td></tr><tr><td><code class="inline-code">POST /api/students</code></td><td><code class="inline-code">{"name":"แก้ว","score":101}</code></td><td>400 <code class="inline-code">คะแนนต้องเป็นจำนวนเต็ม 0–100</code></td></tr><tr><td><code class="inline-code">POST /api/students</code></td><td>ไม่ส่ง</td><td>400 <code class="inline-code">กรุณาระบุชื่อ</code></td></tr><tr><td><code class="inline-code">PUT /api/students/7</code></td><td><code class="inline-code">{"name":"แก้ว ขยันเรียน","score":90}</code></td><td>200 คะแนน 90</td></tr><tr><td><code class="inline-code">PUT /api/students/7</code></td><td><code class="inline-code">{"score":90}</code></td><td>400 เพราะ PUT ต้องส่งครบ</td></tr><tr><td><code class="inline-code">PATCH /api/students/7</code></td><td><code class="inline-code">{"id":1,"score":95}</code></td><td>200 คะแนน 95 รหัสยังเป็น 7</td></tr><tr><td><code class="inline-code">DELETE /api/students/7</code></td><td>ไม่ส่ง</td><td>204 ไม่มี Body</td></tr><tr><td><code class="inline-code">DELETE /api/students/7</code></td><td>ไม่ส่ง</td><td>404 เพราะลบไปแล้ว</td></tr><tr><td><code class="inline-code">POST /api/students/4</code></td><td>ไม่ส่ง</td><td>404 <code class="inline-code">ไม่พบเส้นทาง POST /api/students/4</code></td></tr></table>
                        <p>เปิด <code class="inline-code">data/students.json</code> ดูว่าข้อมูลเปลี่ยนจริงทุกครั้งที่สำเร็จ และ <strong>ไม่เปลี่ยน</strong> เมื่อได้ 400 หรือ 404</p>
                        <p><strong>ชวนคิด:</strong> ลบรหัส 7 แล้วเพิ่มคนใหม่ จะได้รหัส 7 อีกครั้ง เพราะเราใช้รหัสมากที่สุดบวกหนึ่ง ถ้ามีเอกสารเก่าอ้างถึงรหัส 7 จะกลายเป็นคนละคน ฐานข้อมูลแก้เรื่องนี้ด้วยการไม่ใช้เลขซ้ำ (หน่วยที่ 7)</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">Cannot find module './routes/students'</code></strong> — ชื่อไฟล์หรือเส้นทางผิด ตัวพิมพ์เล็กใหญ่ต้องตรงกัน เพราะใน Docker เป็น Linux</li>
                                <li><strong><code class="inline-code">argument handler must be a function</code></strong> — ลืม <code class="inline-code">module.exports = router</code> ในไฟล์ Router</li>
                                <li><strong><code class="inline-code">ไม่พบนักศึกษารหัส top</code></strong> — วาง <code class="inline-code">/:id</code> ไว้ก่อน <code class="inline-code">/top</code></li>
                                <li><strong>ได้ 400 <code class="inline-code">กรุณาระบุชื่อ</code> ทั้งที่ส่งชื่อแล้ว</strong> — ใน Postman เลือก Body เป็น Text ไม่ใช่ JSON Express จึงไม่แปลงให้</li>
                                <li><strong>ได้หน้า HTML มี <code class="inline-code">SyntaxError</code></strong> — JSON ที่ส่งเขียนผิดรูปแบบ Express ตอบ 400 ให้เองแต่เป็น HTML จะเปลี่ยนเป็น JSON ในหน่วยที่ 5</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 9</div>
                    <div class="step-detail">
                        <strong>ปรับ README และบันทึกงาน</strong>
                        <p>แก้ <code class="inline-code">version</code> ใน <code class="inline-code">package.json</code> เป็น <code class="inline-code">0.4.0</code> และเปลี่ยนตาราง Endpoint ใน README:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">README.md (ส่วน Endpoint)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>## Endpoint

| Method | Path | ผลลัพธ์ | สำเร็จ | ผิดพลาด |
|---|---|---|---|---|
| GET | /api/health | สถานะของเซิร์ฟเวอร์ | 200 | |
| GET | /api/report?minScore=50 | สรุปคะแนนและ 3 อันดับแรก | 200 | 400 |
| GET | /api/compare?a=1&amp;b=4 | เปรียบเทียบ 2 คน | 200 | 400, 404 |
| GET | /api/students?q=มานี&amp;minScore=60 | รายชื่อ ค้นหาได้ | 200 | 400 |
| GET | /api/students/top?limit=3 | เรียงตามคะแนน | 200 | 400 |
| GET | /api/students/:id | นักศึกษา 1 คน | 200 | 404 |
| POST | /api/students | เพิ่ม ส่ง name และ score | 201 | 400 |
| PUT | /api/students/:id | แทนทั้งหมด | 200 | 400, 404 |
| PATCH | /api/students/:id | แก้บางค่า | 200 | 400, 404 |
| DELETE | /api/students/:id | ลบ | 204 | 404 |

เมื่อผิดพลาด ตอบเป็น `{ "message": "..." }`</pre>
</div>
                        <p>คืนข้อมูลตัวอย่างก่อน commit เพราะการทดสอบแก้ไฟล์จริง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git restore data/students.json
git add .
git status
git commit -m "feat: add student CRUD endpoints"
git switch main
git merge feature/students-api
git push</pre>
</div>
                        <p><code class="inline-code">git restore</code> ทิ้งการเปลี่ยนแปลงในไฟล์นั้นและ <strong>กู้คืนไม่ได้</strong> ถ้าเพิ่มนักศึกษาไว้และต้องการเก็บ ให้ข้ามบรรทัดนี้</p>
                    </div>
                </div>

            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล (Assignment)</h3>
                <p><strong>ใบงานที่ 4: เส้นทางรายวิชา และการเรียงลำดับ</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> ทำงานบน Branch ใหม่ชื่อ <code class="inline-code">feature/assignment-4</code> แล้ว:</p>
                <ul style="margin-left: 20px;">
                    <li>สร้าง <code class="inline-code">data/courses.json</code> มีรายวิชาสมมติอย่างน้อย 3 วิชา แต่ละวิชามี <code class="inline-code">id</code>, <code class="inline-code">code</code> (เช่น <code class="inline-code">31901-2005</code>), <code class="inline-code">name</code> และ <code class="inline-code">credit</code> (จำนวนเต็ม 1–6)</li>
                    <li>สร้าง <code class="inline-code">src/services/courseStore.js</code> และ <code class="inline-code">src/routes/courses.js</code> ให้มี <code class="inline-code">GET /api/courses</code>, <code class="inline-code">GET /api/courses/:id</code>, <code class="inline-code">POST</code>, <code class="inline-code">PUT</code> และ <code class="inline-code">DELETE</code> ใช้ Status Code ตามเรื่องที่ 4.6</li>
                    <li><code class="inline-code">POST</code> รหัสวิชา (<code class="inline-code">code</code>) ซ้ำกับที่มี ต้องตอบ <strong>409 Conflict</strong> พร้อมข้อความภาษาไทย</li>
                    <li>เพิ่ม <code class="inline-code">?sort=score</code> และ <code class="inline-code">?sort=name</code> ให้ <code class="inline-code">GET /api/students</code> (คะแนนเรียงมากไปน้อย ชื่อเรียงด้วย <code class="inline-code">localeCompare(ชื่อ, "th")</code>) ค่าอื่นให้ตอบ 400</li>
                    <li>เพิ่ม Endpoint ใน README, commit, merge, push และส่งลิงก์ GitHub พร้อมภาพหน้าจอ Postman 5 ภาพ: 201, 204, 400, 404 และ 409</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• เส้นทางรายวิชาครบทุก Method บันทึกลงไฟล์จริง และแยก Router กับ Service ชัดเจน (1 คะแนน)</li>
                    <li>• Status Code และข้อความ Error ถูกต้อง รวมถึง 409 (1 คะแนน)</li>
                    <li>• การเรียงลำดับทำงานถูกต้อง และไม่ทำให้เส้นทางเดิมเสีย (1 คะแนน)</li>
                    <li>• README ประวัติ Commit และภาพหน้าจอครบ ส่งตรงเวลา (1 คะแนน)</li>
                    <li>• อธิบายความต่างของ PUT กับ PATCH และ params กับ query จากโค้ดของตนได้ (1 คะแนน)</li>
                </ul>
            </section>

            <div class="link-course-box">
                ➡️ <strong>หน่วยถัดไป:</strong> <a href="unit5.php">หน่วยที่ 5: Middleware &amp; Request Data Parsing</a> ย้ายการดัก Error ไว้ที่เดียว ตรวจข้อมูลให้ละเอียดขึ้น และเปิด CORS ให้หน้าเว็บเรียก API ได้
            </div>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/node-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/node-runner.js"); ?>"></script>
</body>

</html>
