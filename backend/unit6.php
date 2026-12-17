<?php
$base_dir = "../";
$active_nav = "backend";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 6: RESTful API Design Best Practices &amp; Documentation</title>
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
            <h2>หน่วยที่ 6: RESTful API Design Best Practices &amp; Documentation</h2>
            <p>สัปดาห์ที่ 8 | เวลาเรียน 5 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p>API ที่ดีต้องให้ผู้อื่นใช้ได้โดยไม่ต้องถามผู้เขียน หน่วยนี้เรียนการออกแบบเส้นทางจาก <strong>ความต้องการและ Class Diagram</strong> แนวปฏิบัติของ <strong>REST</strong> การแบ่งหน้าข้อมูล และการเขียนสัญญาด้วย <strong>OpenAPI</strong></p>
                    <p>ในปฏิบัติการ <strong>Score API</strong> จะมีไฟล์ <code class="inline-code">openapi.yaml</code> เพียงไฟล์เดียวที่สร้างได้ทั้งหน้าเอกสาร Swagger UI และคำขอใน Postman พร้อมชุดทดสอบที่กดรันซ้ำได้</p>
                </div>
            </section>

            <div class="link-course-box">
                🔗 <strong>เรียนร่วมกับวิชาอื่นอย่างไร</strong>
                <ul style="margin: 8px 0 0 20px; line-height: 1.8;">
                    <li><strong>ถ้าเรียนพร้อม Front-End:</strong> ตรงกับช่วงที่หน้าเว็บเริ่มเรียก API ใน <a href="../frontend/unit6.php">Front-End หน่วยที่ 6</a> ใช้หน้า <code class="inline-code">/docs</code> เป็นข้อตกลงระหว่างสองวิชา และสร้าง Type จาก <code class="inline-code">openapi.yaml</code> ได้</li>
                    <li><strong>ถ้าเรียน Back-End ก่อน:</strong> เก็บ <code class="inline-code">openapi.yaml</code> ไว้ เทอมหน้านำมาเริ่มทำหน้าเว็บได้ทันที</li>
                    <li><strong>กับวิชาฐานข้อมูล:</strong> Class Diagram ในเรื่องที่ 6.1 ใช้ออกแบบตารางได้ด้วย คลาสเป็นตาราง ความสัมพันธ์เป็น Foreign Key</li>
                </ul>
            </div>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายแนวทาง Contract-first และประโยชน์ต่อการทำงานเป็นทีมได้<br>2. แปลงความต้องการและ Class Diagram เป็นเส้นทาง REST ได้<br>3. แยก Breaking Change ออกจากการแก้ไขที่ปลอดภัยได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. เพิ่มการแบ่งหน้าให้ API และกำหนดเพดานได้<br>2. เขียนและตรวจไฟล์ OpenAPI 3.1 ได้<br>3. เปิดหน้าเอกสาร Swagger UI จากไฟล์สัญญาได้<br>4. เขียนชุดทดสอบใน Postman Collection และส่งออกเป็นไฟล์ได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. คำนึงถึงผู้ใช้ API เขียนเอกสารให้ตรงกับของจริงเสมอ<br>2. ตกลงกับทีมก่อนเปลี่ยนสิ่งที่ผู้อื่นใช้งานอยู่</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 6</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-6-1">เรื่องที่ 6.1: ออกแบบ API จากความต้องการของระบบ</a></li>
                    <li><a href="#topic-6-2">เรื่องที่ 6.2: แนวปฏิบัติของ REST API ที่ดี</a></li>
                    <li><a href="#topic-6-3">เรื่องที่ 6.3: แบ่งหน้าข้อมูล (Pagination)</a></li>
                    <li><a href="#topic-6-4">เรื่องที่ 6.4: เขียนสัญญาด้วย OpenAPI</a></li>
                    <li><a href="#topic-6-5">เรื่องที่ 6.5: แก้ API โดยไม่ทำให้ผู้ใช้เดิมพัง</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: สัญญา OpenAPI หน้าเอกสาร และชุดทดสอบ Postman (7 ขั้นตอน)</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>กล่องโค้ดที่มีปุ่ม <strong style="color:#15803d;">▶ Try it Yourself</strong> แก้ไขแล้วกดรันได้ในหน้านี้ทันที ถ้าแก้จนสับสนให้กด <strong>↺ คืนค่าเดิม</strong></p>
                <p>ผลของ Header เช่น <code class="inline-code">X-Total-Count</code> แสดงเหนือ Body ในช่องคำตอบ</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <!-- ===================== 6.1 ===================== -->
                <h4 class="topic-title" id="topic-6-1">เรื่องที่ 6.1: ออกแบบ API จากความต้องการของระบบ</h4>
                <p>
                    ถ้าเขียนโค้ดก่อนแล้วค่อยทำเอกสาร ทีมหน้าเว็บต้องรอ และเอกสารมักไม่ตรงกับของจริง วิธีที่ดีกว่าคือตกลง <strong>สัญญา (Contract)</strong> ก่อน เรียกว่า <strong>Contract-first</strong> แล้วทั้งสองฝ่ายทำงานพร้อมกันได้
                </p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit6-contract-first.svg" alt="ไฟล์ openapi.yaml อยู่ตรงกลาง ใช้สร้างหน้าเอกสาร คำขอใน Postman และ Type ของหน้าเว็บ และเป็นแบบให้เขียนโค้ดเซิร์ฟเวอร์" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 6.1:</strong> สัญญาไฟล์เดียว ใช้ได้ทุกฝ่าย
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>เริ่มจากความต้องการที่เขียนเป็นภาษาคน แล้วหา <strong>คำนาม</strong> (จะเป็น Resource) และ <strong>คำกริยา</strong> (จะเป็น Method):</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="44%">ความต้องการ</th><th>คำขอ</th><th>สำเร็จ</th></tr>
                    <tr><td>ครูค้นหา <strong>นักศึกษา</strong> จากชื่อได้</td><td><code class="inline-code">GET /api/students?q=มานี</code></td><td>200</td></tr>
                    <tr><td>ครูเพิ่ม <strong>นักศึกษา</strong> พร้อมคะแนนได้</td><td><code class="inline-code">POST /api/students</code></td><td>201</td></tr>
                    <tr><td>ครูแก้คะแนนของ <strong>นักศึกษา</strong> 1 คนได้</td><td><code class="inline-code">PATCH /api/students/4</code></td><td>200</td></tr>
                    <tr><td>ครูดู <strong>การเข้าเรียน</strong> ของนักศึกษา 1 คนได้</td><td><code class="inline-code">GET /api/students/4/attendances</code></td><td>200</td></tr>
                </table>
                <p>ถ้ามี <strong>Class Diagram</strong> จากขั้นวิเคราะห์ระบบ ให้แปลงดังนี้:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit6-uml.svg" alt="คลาส Student มี Attendance ได้หลายรายการ แปลงเป็นเส้นทาง students และ students/id/attendances" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 6.2:</strong> จาก Class Diagram เป็นเส้นทาง API
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <ul style="margin-left: 20px; line-height: 1.8;">
                    <li><strong>คลาส</strong> กลายเป็น Resource และ Schema ของ JSON</li>
                    <li><strong>แอตทริบิวต์</strong> กลายเป็นช่องข้อมูล ยกเว้นข้อมูลลับ เช่น รหัสผ่าน ซึ่งไม่ปรากฏในคำตอบเลย</li>
                    <li><strong>ความสัมพันธ์ 1 ต่อหลาย</strong> กลายเป็นเส้นทางซ้อน 1 ชั้น</li>
                </ul>

                <!-- ===================== 6.2 ===================== -->
                <h4 class="topic-title" id="topic-6-2">เรื่องที่ 6.2: แนวปฏิบัติของ REST API ที่ดี</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="28%">หลัก</th><th>ควรใช้</th><th>ไม่ควรใช้</th></tr>
                    <tr><td>คำนามพหูพจน์</td><td><code class="inline-code">DELETE /api/students/4</code></td><td><code class="inline-code">POST /api/deleteStudent</code></td></tr>
                    <tr><td>ตัวพิมพ์เล็ก คั่นด้วยขีด</td><td><code class="inline-code">/api/exam-results</code></td><td><code class="inline-code">/api/ExamResults</code></td></tr>
                    <tr><td>ซ้อนไม่เกิน 1 ชั้น</td><td><code class="inline-code">/api/students/4/attendances</code></td><td><code class="inline-code">/api/rooms/2/students/4/attendances/9</code></td></tr>
                    <tr><td>ตัวกรองอยู่ใน Query</td><td><code class="inline-code">/api/students?minScore=60</code></td><td><code class="inline-code">/api/students/minScore/60</code></td></tr>
                    <tr><td>ชื่อช่องแบบเดียวทั้งระบบ</td><td><code class="inline-code">minScore</code>, <code class="inline-code">studentId</code></td><td><code class="inline-code">minScore</code> ปนกับ <code class="inline-code">student_id</code></td></tr>
                    <tr><td>Status Code ตรงความจริง</td><td>404 <code class="inline-code">{ "message": "ไม่พบ" }</code></td><td>200 <code class="inline-code">{ "error": "ไม่พบ" }</code></td></tr>
                </table>
                <p>Status Code ฝั่งผู้เรียกผิดที่มักสับสน:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="26%">Code</th><th>ใช้เมื่อ</th></tr>
                    <tr><td><strong>400</strong> Bad Request</td><td>ข้อมูลหรือตัวกรองผิด ส่งซ้ำโดยไม่แก้ก็ผิดอีก</td></tr>
                    <tr><td><strong>401</strong> Unauthorized</td><td>ยังไม่เข้าสู่ระบบ (ไม่รู้ว่าเป็นใคร)</td></tr>
                    <tr><td><strong>403</strong> Forbidden</td><td>เข้าสู่ระบบแล้ว แต่ไม่มีสิทธิ์</td></tr>
                    <tr><td><strong>404</strong> Not Found</td><td>ไม่มีรายการหรือเส้นทางนั้น ส่วนค้นหาแล้วไม่พบใครเลยให้ตอบ 200 กับ <code class="inline-code">[]</code></td></tr>
                    <tr><td><strong>409</strong> Conflict</td><td>ข้อมูลถูกต้อง แต่ขัดกับที่มีอยู่ เช่น รหัสวิชาซ้ำ</td></tr>
                </table>
                <p>ตัวอย่างเส้นทางซ้อน ต้องตรวจก่อนว่ามี <strong>เจ้าของ</strong> อยู่จริง ไม่พบนักศึกษา (404) ต่างจากพบแต่ยังไม่มีประวัติ (200 กับอาร์เรย์ว่าง):</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — เส้นทางซ้อน 1 ชั้น</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const express = require("express");
const app = express();
app.use(express.json());

const students = [{ id: 1, name: "สมชาย ใจดี" }, { id: 4, name: "มานี มีนา" }];
const attendances = [{ id: 1, studentId: 4, date: "2026-12-14", status: "present" }];

function findStudent(req, res, next) {
  req.student = students.find((s) =&gt; s.id === Number(req.params.id));
  if (!req.student) return res.status(404).json({ message: `ไม่พบนักศึกษารหัส ${req.params.id}` });
  next();
}

app.get("/api/students/:id/attendances", findStudent, (req, res) =&gt; {
  res.json(attendances.filter((a) =&gt; a.studentId === req.student.id));
});

app.post("/api/students/:id/attendances", findStudent, (req, res) =&gt; {
  const { date, status } = req.body;
  if (attendances.some((a) =&gt; a.studentId === req.student.id &amp;&amp; a.date === date)) {
    return res.status(409).json({ message: `บันทึกวันที่ ${date} ไปแล้ว` });
  }
  const attendance = { id: attendances.length + 1, studentId: req.student.id, date, status };
  attendances.push(attendance);
  res.status(201).json(attendance);
});

app.listen(4000, () =&gt; console.log("พร้อมที่พอร์ต 4000"));

// 📮 GET /api/students/4/attendances
// 📮 GET /api/students/1/attendances
// 📮 GET /api/students/99/attendances
// 📮 POST /api/students/4/attendances {"date":"2026-12-15","status":"late"}
// 📮 POST /api/students/4/attendances {"date":"2026-12-15","status":"late"}</pre>
</div>

                <!-- ===================== 6.3 ===================== -->
                <h4 class="topic-title" id="topic-6-3">เรื่องที่ 6.3: แบ่งหน้าข้อมูล (Pagination)</h4>
                <p>
                    ถ้ามีนักศึกษา 5,000 คน การส่งทั้งหมดทุกครั้งทั้งช้าและเปลือง จึงให้ผู้เรียกระบุ <code class="inline-code">page</code> และ <code class="inline-code">limit</code> โดยเซิร์ฟเวอร์ <strong>กำหนดเพดาน</strong> ไว้เสมอ จำนวนทั้งหมดส่งใน Header <code class="inline-code">X-Total-Count</code> ตัว Body ยังเป็นอาร์เรย์เหมือนเดิม โค้ดหน้าเว็บที่เขียนไว้แล้วจึงไม่พัง:
                </p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — page และ limit</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const express = require("express");
const app = express();

const students = Array.from({ length: 25 }, (_, i) =&gt; ({ id: i + 1, name: `นักศึกษา ${i + 1}` }));

app.get("/api/students", (req, res) =&gt; {
  const page = Number(req.query.page ?? 1);
  const limit = Number(req.query.limit ?? 10);
  if (!Number.isInteger(page) || page &lt; 1 || !Number.isInteger(limit) || limit &lt; 1 || limit &gt; 100) {
    return res.status(400).json({ message: "page ต้องเริ่มที่ 1 และ limit ต้องเป็น 1–100" });
  }
  const start = (page - 1) * limit;
  res.set("X-Total-Count", String(students.length));
  res.json(students.slice(start, start + limit));
});

app.listen(4000, () =&gt; console.log("พร้อมที่พอร์ต 4000"));

// 📮 GET /api/students?page=1&amp;limit=3
// 📮 GET /api/students?page=9&amp;limit=3
// 📮 GET /api/students?page=10&amp;limit=3
// 📮 GET /api/students?limit=1000000</pre>
</div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> ลบเงื่อนไขตรวจค่าออก แล้วเรียก <code class="inline-code">?limit=-1</code> จะได้ข้อมูลที่ผิดโดยไม่มี Error เลย</div>
                <p>หน้าเว็บจากต่าง Origin อ่าน Header ที่ตั้งเองไม่ได้ จนกว่าจะอนุญาตด้วย <code class="inline-code">cors({ exposedHeaders: ["X-Total-Count"] })</code></p>

                <!-- ===================== 6.4 ===================== -->
                <h4 class="topic-title" id="topic-6-4">เรื่องที่ 6.4: เขียนสัญญาด้วย OpenAPI</h4>
                <p>
                    <strong>OpenAPI</strong> คือมาตรฐานสำหรับบรรยาย REST API เป็นไฟล์ YAML หรือ JSON (ชื่อเดิมคือ Swagger Specification ปัจจุบันคำว่า <strong>Swagger</strong> หมายถึงชุดเครื่องมือ เช่น Swagger UI) โครงสร้างหลักมี 3 ส่วน:
                </p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">openapi.yaml (ตัวอย่างย่อ)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>openapi: 3.1.0
info:                              # 1. ชื่อและเวอร์ชันของ API
  title: Score API
  version: 0.6.0
paths:                             # 2. เส้นทาง → Method → คำตอบแต่ละ Status
  /api/students/{id}:
    get:
      summary: ดูนักศึกษา 1 คน
      parameters:
        - name: id
          in: path
          required: true
          schema: { type: integer }
      responses:
        "200":
          description: พบนักศึกษา
          content:
            application/json:
              schema: { $ref: "#/components/schemas/Student" }
        "404":
          description: ไม่พบนักศึกษา
components:                        # 3. ของที่ใช้ซ้ำ อ้างด้วย $ref
  schemas:
    Student:
      type: object
      required: [id, name, score]
      properties:
        id: { type: integer }
        name: { type: string }
        score: { type: integer, minimum: 0, maximum: 100 }</pre>
</div>
                <ul style="margin-left: 20px; line-height: 1.8;">
                    <li>YAML ใช้ <strong>การย่อหน้าด้วยช่องว่าง</strong> บอกว่าอะไรอยู่ใต้อะไร ห้ามใช้ Tab</li>
                    <li>พารามิเตอร์ใน OpenAPI เขียน <code class="inline-code">{id}</code> ส่วนใน Express เขียน <code class="inline-code">:id</code></li>
                    <li>เขียน <strong>กรณีผิดพลาด</strong> ให้ครบเท่ากับกรณีสำเร็จ เพราะเป็นส่วนที่ทีมหน้าเว็บต้องถามบ่อยที่สุด</li>
                </ul>
                <p>เอกสารมีค่าเมื่อ <strong>ตรงกับของจริง</strong> เครื่องมือตรวจทำงานโดยเทียบคำตอบกับ Schema หลักการเป็นดังนี้:</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — ตรวจคำตอบกับสัญญา</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const schema = {
  required: ["id", "name", "score"],
  properties: { id: "integer", name: "string", score: "integer" },
};

function checkContract({ required, properties }, data) {
  const problems = required.filter((key) =&gt; !(key in data)).map((key) =&gt; `ไม่มี ${key}`);
  for (const [key, value] of Object.entries(data)) {
    const type = Number.isInteger(value) ? "integer" : typeof value;
    if (!(key in properties)) problems.push(`${key} ไม่มีในเอกสาร`);
    else if (type !== properties[key]) problems.push(`${key} ต้องเป็น ${properties[key]} แต่ได้ ${type}`);
  }
  return problems.length === 0 ? "ตรงกับสัญญา" : problems;
}

console.log(checkContract(schema, { id: 4, name: "มานี มีนา", score: 68 }));
console.log(checkContract(schema, { id: 4, name: "มานี มีนา", score: "68" }));
console.log(checkContract(schema, { id: 4, fullName: "มานี มีนา", score: 68 }));</pre>
</div>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://learn.openapis.org/" target="_blank" rel="noopener">OpenAPI Initiative: Getting Started</a></div>

                <!-- ===================== 6.5 ===================== -->
                <h4 class="topic-title" id="topic-6-5">เรื่องที่ 6.5: แก้ API โดยไม่ทำให้ผู้ใช้เดิมพัง</h4>
                <p>เมื่อมีหน้าเว็บหรือแอปใช้งานอยู่ การแก้ API มี 2 แบบ:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th>แก้ได้เลย</th><th>ทำให้ของเดิมพัง (Breaking Change)</th></tr>
                    <tr><td>เพิ่มเส้นทางใหม่</td><td>ลบหรือเปลี่ยนชื่อเส้นทาง</td></tr>
                    <tr><td>เพิ่มช่องในคำตอบ</td><td>ลบ เปลี่ยนชื่อ หรือเปลี่ยนชนิดของช่องในคำตอบ</td></tr>
                    <tr><td>เพิ่มพารามิเตอร์ที่ไม่บังคับ</td><td>เพิ่มช่องบังคับในคำขอ</td></tr>
                    <tr><td>เพิ่ม Header ในคำตอบ</td><td>เปลี่ยน Body จากอาร์เรย์เป็นออบเจกต์</td></tr>
                </table>
                <p>ถ้าจำเป็นต้องทำให้ของเดิมพัง ให้เปิดเวอร์ชันใหม่ เช่น <code class="inline-code">/api/v2/students</code> คู่กับของเดิมช่วงหนึ่ง แล้วแจ้งกำหนดปิดของเดิมล่วงหน้า</p>

                <div class="link-course-box">
                    🔷 <strong>เทียบกับ TypeScript (อ่านเสริม ไม่มีคะแนน)</strong>
                    <p>โปรเจกต์หน้าเว็บที่ใช้ TypeScript สร้าง Type จากไฟล์สัญญาได้ ไม่ต้องพิมพ์ <code class="inline-code">interface Student</code> เองอีก:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell (ในโปรเจกต์หน้าเว็บ)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>npx openapi-typescript http://localhost:4000/openapi.yaml -o types/score-api.ts</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">TypeScript — ใช้ Type จากสัญญา (เทียบเท่านั้น)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import type { components } from "@/types/score-api";

type Student = components["schemas"]["Student"];
type StudentInput = components["schemas"]["StudentInput"];

const input: StudentInput = { name: "แก้ว ขยันเรียน", score: "88" };
//                                                    ~~~~~ Type 'string' is not assignable to type 'number'.</pre>
</div>
                    <p>เมื่อ Back-End เปลี่ยนสัญญา ให้สร้าง Type ใหม่ จุดในหน้าเว็บที่ต้องแก้จะขึ้น Error ทันที</p>
                </div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ตัวอย่างการปฏิบัติการทีละขั้นตอน (Step-by-Step Walkthrough)</h3>
                <p>ทำต่อจากโปรเจกต์ <strong>score-api</strong> ของหน่วยที่ 5 เขียนสัญญาก่อน แล้วปรับโค้ดให้ตรงตามสัญญา:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">โครงสร้างไฟล์</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>score-api/
├── openapi.yaml               ← ใหม่: สัญญาของ API
├── redocly.yaml               ← ใหม่: กฎตรวจสัญญา
├── postman/score-api.json     ← ใหม่: Collection ที่ส่งออกจาก Postman
├── package.json               ← แก้: คำสั่ง lint:api
├── README.md                  ← แก้: อ้างถึงเอกสาร แทนตาราง Endpoint
└── src/
    ├── app.js                 ← แก้: เพิ่มหน้าเอกสาร และ exposedHeaders
    ├── lib/params.js          ← แก้: เพิ่ม parseInteger
    └── routes/
        ├── students.js        ← แก้: แบ่งหน้า
        └── docs.js            ← ใหม่: /docs และ /openapi.yaml</pre>
</div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>แตก Branch และติดตั้งเครื่องมือ</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch main
git switch -c feature/api-contract
docker compose up -d
docker compose exec api npm install swagger-ui-express
docker compose exec api npm install --save-dev @redocly/cli</pre>
</div>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><code class="inline-code">swagger-ui-express</code> แสดงหน้าเอกสาร เซิร์ฟเวอร์ใช้ตอนทำงานจริง จึงอยู่ใน <code class="inline-code">dependencies</code></li>
                            <li><code class="inline-code">@redocly/cli</code> ตรวจไฟล์สัญญา ใช้เฉพาะตอนพัฒนา จึงอยู่ใน <code class="inline-code">devDependencies</code></li>
                        </ul>
                        <p>npm จะแจ้งช่องโหว่ระดับ moderate 2 รายการ ซึ่งมาจาก nodemon ที่ใช้เฉพาะตอนพัฒนา ตรวจเฉพาะส่วนที่ใช้จริงด้วย <code class="inline-code">npm audit --omit=dev</code> ต้องได้ 0</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>เขียนสัญญา openapi.yaml</strong>
                        <p>เริ่มจากส่วนหัวและเส้นทางแรก เขียนทั้งกรณีสำเร็จและผิดพลาด:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">openapi.yaml (ส่วนที่ 1)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>openapi: 3.1.0
info:
  title: Score API
  version: 0.6.0
  description: API ระบบคะแนนนักศึกษา วิชา Back-End

servers:
  - url: http://localhost:4000
    description: เครื่องสำหรับพัฒนา

tags:
  - name: students
    description: ข้อมูลนักศึกษาและคะแนน
  - name: reports
    description: สรุปผล
  - name: system
    description: สถานะของระบบ

paths:
  /api/students:
    get:
      operationId: listStudents
      summary: ค้นหารายชื่อนักศึกษา
      tags: [students]
      parameters:
        - name: q
          in: query
          description: ค้นหาจากบางส่วนของชื่อ
          schema: { type: string }
          example: มานี
        - name: minScore
          in: query
          description: เฉพาะคะแนนตั้งแต่ค่านี้ขึ้นไป
          schema: { type: number, default: 0 }
        - name: page
          in: query
          description: หน้าที่ต้องการ เริ่มที่ 1
          schema: { type: integer, minimum: 1, default: 1 }
        - name: limit
          in: query
          description: จำนวนต่อหน้า
          schema: { type: integer, minimum: 1, maximum: 100, default: 50 }
      responses:
        "200":
          description: รายชื่อในหน้าที่ขอ ถ้าไม่พบได้อาร์เรย์ว่าง
          headers:
            X-Total-Count:
              description: จำนวนทั้งหมดก่อนแบ่งหน้า
              schema: { type: integer }
          content:
            application/json:
              schema:
                type: array
                items: { $ref: "#/components/schemas/Student" }
        "400": { $ref: "#/components/responses/BadRequest" }</pre>
</div>
                        <p>ส่วนที่เหลือของเส้นทาง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">openapi.yaml (ส่วนที่ 2 ต่อจากส่วนที่ 1)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>    post:
      operationId: createStudent
      summary: เพิ่มนักศึกษา
      tags: [students]
      requestBody:
        required: true
        content:
          application/json:
            schema: { $ref: "#/components/schemas/StudentInput" }
      responses:
        "201":
          description: เพิ่มแล้ว
          headers:
            Location:
              description: ที่อยู่ของนักศึกษาคนใหม่
              schema: { type: string }
              example: /api/students/7
          content:
            application/json:
              schema: { $ref: "#/components/schemas/Student" }
        "400": { $ref: "#/components/responses/BadRequest" }
        "415": { $ref: "#/components/responses/NotJson" }

  /api/students/top:
    get:
      operationId: topStudents
      summary: นักศึกษาคะแนนสูงสุด
      tags: [students]
      parameters:
        - name: limit
          in: query
          description: จำนวนอันดับที่ต้องการ
          schema: { type: integer, minimum: 1, maximum: 100, default: 3 }
      responses:
        "200":
          description: เรียงคะแนนจากมากไปน้อย พร้อมเกรด
          content:
            application/json:
              schema:
                type: array
                items: { $ref: "#/components/schemas/StudentWithGrade" }
        "400": { $ref: "#/components/responses/BadRequest" }

  /api/students/{id}:
    parameters:
      - name: id
        in: path
        required: true
        description: รหัสนักศึกษา
        schema: { type: integer, minimum: 1 }
        example: 4
    get:
      operationId: getStudent
      summary: ดูนักศึกษา 1 คน
      tags: [students]
      responses:
        "200":
          description: พบนักศึกษา
          content:
            application/json:
              schema: { $ref: "#/components/schemas/Student" }
        "404": { $ref: "#/components/responses/NotFound" }
    put:
      operationId: replaceStudent
      summary: แทนข้อมูลทั้งหมด
      description: ต้องส่งครบทุกช่อง
      tags: [students]
      requestBody:
        required: true
        content:
          application/json:
            schema: { $ref: "#/components/schemas/StudentInput" }
      responses:
        "200":
          description: แก้ไขแล้ว
          content:
            application/json:
              schema: { $ref: "#/components/schemas/Student" }
        "400": { $ref: "#/components/responses/BadRequest" }
        "404": { $ref: "#/components/responses/NotFound" }
        "415": { $ref: "#/components/responses/NotJson" }
    patch:
      operationId: updateStudent
      summary: แก้บางช่อง
      tags: [students]
      requestBody:
        required: true
        content:
          application/json:
            schema: { $ref: "#/components/schemas/StudentPatch" }
      responses:
        "200":
          description: แก้ไขแล้ว
          content:
            application/json:
              schema: { $ref: "#/components/schemas/Student" }
        "400": { $ref: "#/components/responses/BadRequest" }
        "404": { $ref: "#/components/responses/NotFound" }
        "415": { $ref: "#/components/responses/NotJson" }
    delete:
      operationId: deleteStudent
      summary: ลบนักศึกษา
      tags: [students]
      responses:
        "204":
          description: ลบแล้ว ไม่มี Body
        "404": { $ref: "#/components/responses/NotFound" }

  /api/report:
    get:
      operationId: getReport
      summary: สรุปคะแนนทั้งห้อง
      tags: [reports]
      parameters:
        - name: minScore
          in: query
          description: เฉพาะคะแนนตั้งแต่ค่านี้ขึ้นไป
          schema: { type: number, default: 0 }
      responses:
        "200":
          description: ค่าสรุปและ 3 อันดับแรก
          content:
            application/json:
              schema: { $ref: "#/components/schemas/Report" }
        "400": { $ref: "#/components/responses/BadRequest" }

  /api/health:
    get:
      operationId: getHealth
      summary: ตรวจว่าเซิร์ฟเวอร์ทำงานอยู่
      tags: [system]
      responses:
        "200":
          description: ทำงานปกติ
          content:
            application/json:
              schema:
                type: object
                required: [status, uptime]
                properties:
                  status: { type: string, const: ok }
                  uptime: { type: integer, description: จำนวนวินาทีที่เปิดมา }</pre>
</div>
                        <p>ส่วนที่ใช้ซ้ำ <code class="inline-code">Student</code> (คำตอบ) แยกจาก <code class="inline-code">StudentInput</code> (คำขอ) เพราะผู้เรียกต้องไม่ส่ง <code class="inline-code">id</code> เอง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">openapi.yaml (ส่วนที่ 3)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>components:
  schemas:
    Student:
      type: object
      required: [id, name, score]
      properties:
        id: { type: integer, example: 4 }
        name: { type: string, example: มานี มีนา }
        score: { type: integer, minimum: 0, maximum: 100, example: 68 }
    StudentWithGrade:
      allOf:
        - $ref: "#/components/schemas/Student"
        - type: object
          required: [grade]
          properties:
            grade: { type: string, enum: [A, B, C, D, F] }
    StudentInput:
      type: object
      required: [name, score]
      properties:
        name: { type: string, minLength: 1, maxLength: 100, example: แก้ว ขยันเรียน }
        score: { type: integer, minimum: 0, maximum: 100, example: 88 }
    StudentPatch:
      type: object
      description: ส่งเฉพาะช่องที่ต้องการแก้
      properties:
        name: { type: string, minLength: 1, maxLength: 100 }
        score: { type: integer, minimum: 0, maximum: 100, example: 95 }
    Report:
      type: object
      required: [summary, top]
      properties:
        summary:
          type: object
          required: [count, average, max, min, passed, grades]
          properties:
            count: { type: integer, example: 6 }
            average: { type: [number, "null"], example: 71 }
            max: { type: [integer, "null"], example: 92 }
            min: { type: [integer, "null"], example: 47 }
            passed: { type: integer, example: 5 }
            grades:
              type: object
              description: จำนวนคนในแต่ละเกรด
              additionalProperties: { type: integer }
              example: { A: 2, B: 1, C: 1, D: 1, F: 1 }
        top:
          type: array
          items: { $ref: "#/components/schemas/StudentWithGrade" }
    Error:
      type: object
      required: [message]
      properties:
        message: { type: string, example: ข้อมูลไม่ถูกต้อง }
        errors:
          type: object
          description: ข้อความของแต่ละช่องที่ผิด มีเฉพาะเมื่อตรวจ Body ไม่ผ่าน
          additionalProperties: { type: string }
          example: { score: คะแนนต้องเป็นจำนวนเต็ม 0–100 }

  responses:
    BadRequest:
      description: ค่าที่ส่งมาไม่ถูกต้อง
      content:
        application/json:
          schema: { $ref: "#/components/schemas/Error" }
    NotFound:
      description: ไม่พบนักศึกษา
      content:
        application/json:
          schema: { $ref: "#/components/schemas/Error" }
          example: { message: ไม่พบนักศึกษารหัส 99 }
    NotJson:
      description: Body ไม่ใช่ application/json
      content:
        application/json:
          schema: { $ref: "#/components/schemas/Error" }
          example: { message: ต้องส่ง Body เป็น application/json }</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>ตรวจสัญญาด้วย Redocly</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">redocly.yaml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># กฎตรวจ openapi.yaml: ใช้ชุดแนะนำ ยกเว้นข้อที่ยังไม่เกี่ยวกับโปรเจกต์นี้
extends:
  - recommended
rules:
  info-license: off            # ยังไม่กำหนดสัญญาอนุญาต
  no-server-example.com: off   # ใช้ localhost ระหว่างพัฒนา
  security-defined: off        # เพิ่มการเข้าสู่ระบบในหน่วยที่ 8
  operation-4xx-response: off  # health ไม่มีกรณีผิดพลาด</pre>
</div>
                        <p>เพิ่มใน <code class="inline-code">scripts</code> ของ <code class="inline-code">package.json</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">package.json (เฉพาะบรรทัดที่เพิ่ม)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>"lint:api": "redocly lint openapi.yaml"</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec api npm run lint:api</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>validating openapi.yaml...
openapi.yaml: validated in 109ms

Woohoo! Your API description is valid. 🎉</pre>
</div>
                        <p>ลองแก้ <code class="inline-code">StudentInput</code> ในบรรทัด <code class="inline-code">$ref</code> ให้สะกดผิดแล้วรันใหม่ เครื่องมือต้องบอกบรรทัดที่ผิด จากนั้นแก้กลับ</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>ปรับโค้ดให้ตรงตามสัญญา</strong>
                        <p>สัญญากำหนดช่วงของ <code class="inline-code">page</code> และ <code class="inline-code">limit</code> ทำให้พบว่าโค้ดเดิมมีช่องโหว่ คือ <code class="inline-code">/api/students/top?limit=-1</code> <strong>ได้ 200 พร้อมข้อมูลที่ผิด</strong> เพิ่มตัวตรวจช่วงตัวเลข:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/lib/params.js (เพิ่มก่อน module.exports และแก้ module.exports)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// จำนวนเต็มในช่วงที่กำหนด ใช้กับ page และ limit
function parseInteger(name, text, { min = 1, max = Number.MAX_SAFE_INTEGER, defaultValue }) {
  const value = parseNumber(name, text, defaultValue);
  if (!Number.isInteger(value) || value &lt; min || value &gt; max) {
    const range = max === Number.MAX_SAFE_INTEGER ? `ตั้งแต่ ${min} ขึ้นไป` : `${min}–${max}`;
    throw new HttpError(400, `${name} ต้องเป็นจำนวนเต็ม ${range}`);
  }
  return value;
}

module.exports = { parseId, parseNumber, parseInteger };</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/routes/students.js (2 เส้นทางแรก)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const { parseId, parseNumber, parseInteger } = require("../lib/params");

// GET /api/students?q=มานี&amp;minScore=60&amp;page=1&amp;limit=50
router.get("/", async (req, res) =&gt; {
  const minScore = parseNumber("minScore", req.query.minScore, 0);
  const q = String(req.query.q ?? "").trim();
  const page = parseInteger("page", req.query.page, { defaultValue: 1 });
  const limit = parseInteger("limit", req.query.limit, { max: 100, defaultValue: 50 });

  const students = await store.findAll({ minScore, q });
  res.set("X-Total-Count", String(students.length));   // จำนวนทั้งหมดก่อนแบ่งหน้า
  res.json(students.slice((page - 1) * limit, page * limit));
});

// GET /api/students/top?limit=3 ต้องอยู่ก่อน /:id
router.get("/top", async (req, res) =&gt; {
  const limit = parseInteger("limit", req.query.limit, { max: 100, defaultValue: 3 });
  res.json(topStudents(await store.findAll(), limit));
});</pre>
</div>
                        <p>ทดลองในหน้าเว็บ (ใช้ไฟล์จริงของปฏิบัติการ ไม่รวมหน้าเอกสาร):</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">ทดลองการแบ่งหน้าทั้งโปรเจกต์</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ===== ไฟล์: .env =====
PORT=4000
DATA_FILE=data/students.json
LOG_FILE=logs/app.log
CORS_ORIGIN=http://localhost:3000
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

// จำนวนเต็มในช่วงที่กำหนด ใช้กับ page และ limit
function parseInteger(name, text, { min = 1, max = Number.MAX_SAFE_INTEGER, defaultValue }) {
  const value = parseNumber(name, text, defaultValue);
  if (!Number.isInteger(value) || value &lt; min || value &gt; max) {
    const range = max === Number.MAX_SAFE_INTEGER ? `ตั้งแต่ ${min} ขึ้นไป` : `${min}–${max}`;
    throw new HttpError(400, `${name} ต้องเป็นจำนวนเต็ม ${range}`);
  }
  return value;
}

module.exports = { parseId, parseNumber, parseInteger };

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

// ===== ไฟล์: src/services/studentStore.js =====
const fs = require("node:fs/promises");
const config = require("../config");
const { HttpError } = require("../lib/errors");
const { studentRules, validate } = require("../lib/validate");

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

async function add(data) {
  const values = validate(studentRules, data);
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
    const student = { id, ...validate(studentRules, build(old)) };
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

// ต้องมีพารามิเตอร์ครบ 4 ตัว Express จึงรู้ว่าเป็นตัวจัดการ Error
function errorHandler(err, req, res, next) {
  if (res.headersSent) return next(err);   // ตอบไปแล้วบางส่วน แก้อะไรไม่ได้

  if (err instanceof HttpError) {
    return res.status(err.status).json({ message: err.message, errors: err.errors });
  }
  if (err.status &gt;= 400 &amp;&amp; err.status &lt; 500) {
    return res.status(err.status).json({ message: BODY_ERRORS[err.type] ?? "คำขอไม่ถูกต้อง" });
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
const { parseNumber } = require("../lib/params");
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
  if (!ids.every(Number.isInteger)) throw new HttpError(400, "ต้องระบุ a และ b เป็นรหัสนักศึกษา");
  const [a, b] = await Promise.all(ids.map((id) =&gt; findById(id)));
  res.json({ a: withGrade(a), b: withGrade(b), difference: Math.abs(a.score - b.score) });
});

module.exports = router;

// ===== ไฟล์: src/routes/students.js =====
const express = require("express");
const store = require("../services/studentStore");
const { topStudents } = require("../lib/summary");
const { parseId, parseNumber, parseInteger } = require("../lib/params");

const router = express.Router();

// GET /api/students?q=มานี&amp;minScore=60&amp;page=1&amp;limit=50
router.get("/", async (req, res) =&gt; {
  const minScore = parseNumber("minScore", req.query.minScore, 0);
  const q = String(req.query.q ?? "").trim();
  const page = parseInteger("page", req.query.page, { defaultValue: 1 });
  const limit = parseInteger("limit", req.query.limit, { max: 100, defaultValue: 50 });

  const students = await store.findAll({ minScore, q });
  res.set("X-Total-Count", String(students.length));   // จำนวนทั้งหมดก่อนแบ่งหน้า
  res.json(students.slice((page - 1) * limit, page * limit));
});

// GET /api/students/top?limit=3 ต้องอยู่ก่อน /:id
router.get("/top", async (req, res) =&gt; {
  const limit = parseInteger("limit", req.query.limit, { max: 100, defaultValue: 3 });
  res.json(topStudents(await store.findAll(), limit));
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

app.listen(config.port, () =&gt; {
  logger.info(`Score API ทำงานที่ http://localhost:${config.port}`);
});

// 📮 GET /api/students?page=2&amp;limit=2
// 📮 GET /api/students?page=9
// 📮 GET /api/students?minScore=60&amp;limit=3
// 📮 GET /api/students?limit=0
// 📮 GET /api/students?page=1.5
// 📮 GET /api/students/top?limit=-1</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>เปิดหน้าเอกสาร Swagger UI</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/routes/docs.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const path = require("node:path");
const express = require("express");
const swaggerUi = require("swagger-ui-express");

const router = express.Router();
const SPEC_FILE = path.join(__dirname, "..", "..", "openapi.yaml");

// ไฟล์สัญญาตัวจริง ให้ Postman และทีมหน้าเว็บดึงไปใช้
router.get("/openapi.yaml", (req, res) =&gt; {
  res.type("application/yaml").sendFile(SPEC_FILE);
});

// หน้าเอกสารที่ทดลองส่งคำขอได้ เบราว์เซอร์จะโหลดไฟล์ข้างบนมาแสดง
router.use("/docs", swaggerUi.serve, swaggerUi.setup(null, {
  customSiteTitle: "Score API Docs",
  swaggerOptions: { url: "/openapi.yaml" },
}));

module.exports = router;</pre>
</div>
                        <p>แก้ <code class="inline-code">src/app.js</code> 3 จุด: นำเข้า Router, ให้หน้าเว็บอ่าน Header ได้ และต่อเส้นทาง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/app.js (เฉพาะส่วนที่แก้)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const docsRoutes = require("./routes/docs");

app.use(cors({ origin: config.corsOrigins, exposedHeaders: ["X-Total-Count", "Location"] }));

// 2. เส้นทาง ใส่ไว้ก่อน app.use("/api", systemRoutes)
app.use(docsRoutes);</pre>
</div>
                        <p>เปิด <code class="inline-code">http://localhost:4000/docs</code> จะเห็นเส้นทางทั้งหมดแยกตามกลุ่ม:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit6-swagger-list.png" alt="หน้าจอ Swagger UI แสดง Score API 0.6.0 และเส้นทาง students 7 รายการ" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 6.3:</strong> หน้าเอกสารที่สร้างจาก openapi.yaml
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ถ่ายจากหน้าจอการทำงานจริง</span>
            </figcaption>
        </figure>
    </div>
</div>
                        <p>กด <code class="inline-code">GET /api/students/{id}</code> → <strong>Try it out</strong> → <strong>Execute</strong> จะส่งคำขอจริงและแสดงผล:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit6-swagger-try.png" alt="หน้าจอ Swagger UI ส่ง GET /api/students/4 ได้ 200 พร้อมข้อมูลมานี มีนา" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 6.4:</strong> ทดลองส่งคำขอจากหน้าเอกสาร
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ถ่ายจากหน้าจอการทำงานจริง</span>
            </figcaption>
        </figure>
    </div>
</div>
                        <p>ปุ่มนี้ <strong>แก้ข้อมูลจริง</strong> เมื่อใช้กับ POST, PUT, PATCH และ DELETE ระบบที่เปิดใช้งานจริงจึงมักปิดหน้านี้ หรือให้เข้าได้เฉพาะทีม</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>สร้างชุดทดสอบใน Postman</strong>
                        <p>ใน Postman กด <strong>Import</strong> เลือกไฟล์ <code class="inline-code">openapi.yaml</code> จะได้ Collection ที่มีทุกเส้นทาง แก้ชื่อเป็น <code class="inline-code">Score API</code> แล้วจัดให้มี 7 คำขอตามลำดับนี้ (ลบที่ไม่ใช้ได้) แต่ละคำขอใส่โค้ดในแท็บ <strong>Scripts → Post-response</strong>:</p>
<table class="grading-table" style="margin: 12px 0;"><tr style="background:#f1f5f9;"><th>ลำดับ</th><th>คำขอ</th><th>ตรวจว่า</th></tr><tr><td>1</td><td><code class="inline-code">GET /api/students?page=2&amp;limit=2</code></td><td>200 และได้ 2 คน</td></tr><tr><td>2</td><td><code class="inline-code">GET /api/students?limit=0</code></td><td>400</td></tr><tr><td>3</td><td><code class="inline-code">POST /api/students</code> ข้อมูลถูกต้อง</td><td>201 และจำรหัสไว้</td></tr><tr><td>4</td><td><code class="inline-code">POST /api/students</code> ชื่อว่าง คะแนน 101</td><td>400 ครบ 2 ช่อง</td></tr><tr><td>5</td><td><code class="inline-code">PATCH /api/students/&#123;&#123;studentId&#125;&#125;</code></td><td>200 ชื่อเดิมยังอยู่</td></tr><tr><td>6</td><td><code class="inline-code">DELETE /api/students/&#123;&#123;studentId&#125;&#125;</code></td><td>204</td></tr><tr><td>7</td><td><code class="inline-code">GET /api/students/&#123;&#123;studentId&#125;&#125;</code></td><td>404</td></tr></table>
                        <p>ตัวอย่างโค้ดของคำขอที่ 3 ซึ่งเก็บรหัสไว้ให้คำขอถัดไปใช้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Post-response ของคำขอที่ 3</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>pm.test("ตอบ 201", () =&gt; pm.response.to.have.status(201));
const student = pm.response.json();
pm.test("คืนข้อมูลที่บันทึก", () =&gt; {
  pm.expect(student).to.include({ name: "แก้ว ขยันเรียน", score: 88 });
  pm.expect(pm.response.headers.get("Location")).to.eql(`/api/students/${student.id}`);
});
pm.collectionVariables.set("studentId", student.id);   // ใช้ต่อในคำขอถัดไป</pre>
</div>
                        <p>และคำขอที่ 4:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Post-response ของคำขอที่ 4</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>pm.test("ตอบ 400", () =&gt; pm.response.to.have.status(400));
pm.test("บอกทุกช่องที่ผิด", () =&gt; {
  pm.expect(pm.response.json().errors).to.have.all.keys("name", "score");
});</pre>
</div>
                        <p>คำขอที่เหลือเขียนแบบเดียวกัน แล้วกด <strong>Run</strong> ที่ Collection ต้องผ่านทั้งหมด ชุดนี้ <strong>ลบข้อมูลที่ตัวเองเพิ่ม</strong> จึงรันซ้ำได้เรื่อย ๆ สุดท้ายส่งออก Collection เป็นไฟล์ <code class="inline-code">postman/score-api.json</code> เพื่อเก็บใน Git</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">Failed to load API definition</code></strong> — เปิด <code class="inline-code">http://localhost:4000/openapi.yaml</code> ตรง ๆ ว่าได้ไฟล์หรือไม่ และตรวจด้วย <code class="inline-code">npm run lint:api</code></li>
                                <li><strong><code class="inline-code">Cannot find module 'swagger-ui-express'</code></strong> — ติดตั้งในเครื่องแทนในคอนเทนเนอร์ ให้ใช้คำสั่งในขั้นตอนที่ 1</li>
                                <li><strong>หน้าเว็บอ่าน <code class="inline-code">X-Total-Count</code> ได้ <code class="inline-code">null</code></strong> — ลืม <code class="inline-code">exposedHeaders</code> ใน <code class="inline-code">cors</code> ส่วน Postman อ่านได้ตามปกติ เพราะไม่ใช้กฎ CORS</li>
                                <li><strong>คำขอที่ 5–7 ไม่ผ่านเมื่อกด Send ทีละคำขอ</strong> — ตัวแปร <code class="inline-code">studentId</code> ยังไม่มีค่า ต้องส่งคำขอที่ 3 ก่อน หรือกด Run ทั้ง Collection</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>ปรับ README และบันทึกงาน</strong>
                        <p>ลบตาราง Endpoint ใน README เพราะซ้ำกับ <code class="inline-code">openapi.yaml</code> เอกสารสองที่จะไม่ตรงกันในที่สุด ให้อ้างถึงแทน แก้ <code class="inline-code">version</code> เป็น <code class="inline-code">0.6.0</code> ทั้งใน <code class="inline-code">package.json</code> และ <code class="inline-code">openapi.yaml</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">README.md (แทนส่วน Endpoint)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>## เอกสาร API

- หน้าเอกสารและทดลองส่งคำขอ: http://localhost:4000/docs
- ไฟล์สัญญา (OpenAPI 3.1): [openapi.yaml](openapi.yaml) แก้ไฟล์นี้ก่อนแก้โค้ดทุกครั้ง แล้วตรวจด้วย `npm run lint:api`
- Postman: นำเข้าไฟล์ [postman/score-api.json](postman/score-api.json)</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git restore data/students.json
git add .
git status
git commit -m "feat: add OpenAPI contract, docs page and pagination"
git switch main
git merge feature/api-contract
git push</pre>
</div>
                        <p><code class="inline-code">git restore</code> คืนข้อมูลตัวอย่างและ <strong>กู้คืนไม่ได้</strong> ถ้าต้องการเก็บข้อมูลที่เพิ่มไว้ ให้ข้ามบรรทัดนี้</p>
                    </div>
                </div>

            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล (Assignment)</h3>
                <p><strong>ใบงานที่ 6: ออกแบบ API การเข้าเรียน</strong></p>
                <br>
                <p><strong>ความต้องการ:</strong> ครูบันทึกการเข้าเรียนของนักศึกษาเป็นรายวัน มีสถานะ มา สาย ลา ขาด วันหนึ่งบันทึกได้ครั้งเดียวต่อคน แก้สถานะย้อนหลังได้ และดูประวัติของนักศึกษา 1 คนตามช่วงวันที่ได้</p>
                <p><strong>คำสั่ง:</strong> ทำงานบน Branch ใหม่ชื่อ <code class="inline-code">feature/assignment-6</code> แล้ว:</p>
                <ul style="margin-left: 20px;">
                    <li>เขียน <code class="inline-code">docs/attendance-design.md</code> มี Class Diagram และตารางแปลงความต้องการเป็นเส้นทาง บอก Method, Path, Status ที่สำเร็จ และ Status ที่ผิดพลาดทุกกรณี</li>
                    <li>เพิ่มเส้นทางทั้งหมดใน <code class="inline-code">openapi.yaml</code> สถานะใช้ <code class="inline-code">enum</code> และวันที่ใช้ <code class="inline-code">format: date</code> ต้องผ่าน <code class="inline-code">npm run lint:api</code></li>
                    <li>เขียนโค้ดให้ใช้งานได้จริงอย่างน้อย 2 เส้นทาง คือดูประวัติและบันทึกใหม่ (บันทึกซ้ำวันเดิมตอบ 409) เก็บใน <code class="inline-code">data/attendances.json</code></li>
                    <li>เพิ่มคำขอพร้อมโค้ดตรวจใน Postman อย่างน้อย 4 ข้อ: 201, 400, 404, 409 แล้วส่งออก Collection</li>
                    <li>แลกไฟล์ <code class="inline-code">openapi.yaml</code> กับเพื่อน 1 คน ให้เพื่อนเขียนข้อสงสัยหรือข้อเสนอแนะ 2 ข้อ แล้วปรับแก้ บันทึกไว้ท้าย <code class="inline-code">attendance-design.md</code></li>
                    <li>commit, merge, push และส่งลิงก์ GitHub พร้อมภาพหน้าจอ <code class="inline-code">/docs</code> และผลการ Run Collection</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• การออกแบบครบตามความต้องการ และเส้นทางเป็นไปตามแนวปฏิบัติ REST (1 คะแนน)</li>
                    <li>• <code class="inline-code">openapi.yaml</code> ครบทั้งกรณีสำเร็จและผิดพลาด และผ่านการตรวจ (1 คะแนน)</li>
                    <li>• โค้ดทำงานตรงกับสัญญา รวมถึง 404 และ 409 (1 คะแนน)</li>
                    <li>• ชุดทดสอบ Postman ผ่านทั้งหมดและรันซ้ำได้ (1 คะแนน)</li>
                    <li>• นำข้อเสนอแนะของเพื่อนมาปรับ อธิบายเหตุผลได้ และส่งตรงเวลา (1 คะแนน)</li>
                </ul>
            </section>

            <div class="link-course-box">
                ➡️ <strong>หน่วยถัดไป:</strong> <a href="unit7.php">หน่วยที่ 7</a> เปลี่ยนที่เก็บข้อมูลจากไฟล์ JSON เป็น PostgreSQL โดยสัญญาที่เขียนไว้ในหน่วยนี้ <strong>ไม่ต้องเปลี่ยน</strong> และใช้ชุดทดสอบ Postman ตรวจว่าทุกอย่างยังเหมือนเดิม
            </div>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/node-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/node-runner.js"); ?>"></script>
</body>

</html>
