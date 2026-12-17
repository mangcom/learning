<?php
$base_dir = "../";
$active_nav = "backend";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 9: Integration Testing &amp; Error Logging</title>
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
            <h2>หน่วยที่ 9: Integration Testing &amp; Error Logging</h2>
            <p>สัปดาห์ที่ 13–14 | เวลาเรียน 10 ชั่วโมง (ทฤษฎี 2 ชม. ปฏิบัติ 8 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p>หน่วยนี้ตอบคำถาม 2 ข้อ: <strong>แก้โค้ดแล้วของเดิมยังถูกต้องหรือไม่</strong> ด้วยชุดทดสอบอัตโนมัติ และ <strong>เกิดปัญหาแล้วจะหาสาเหตุได้อย่างไร</strong> ด้วย Log ที่ค้นได้</p>
                    <p>ในปฏิบัติการ <strong>Score API</strong> จะมีเทสต์ 65 กรณีที่รันด้วยคำสั่งเดียว ทดสอบกับ PostgreSQL จริงในฐานข้อมูลแยก มี Log พร้อมเลขประจำคำขอ และผ่านการตรวจช่องโหว่ด้วย Trivy</p>
                </div>
            </section>

            <div class="link-course-box">
                🔗 <strong>เรียนร่วมกับวิชาอื่นอย่างไร</strong>
                <ul style="margin: 8px 0 0 20px; line-height: 1.8;">
                    <li><strong>ถ้าเรียนพร้อม Front-End:</strong> ใช้ Vitest ตัวเดียวกับ <a href="../frontend/unit8.php">Front-End หน่วยที่ 8</a> ฝั่งหน้าเว็บทดสอบการแสดงผล ฝั่งนี้ทดสอบข้อมูลและสิทธิ์</li>
                    <li><strong>ถ้าเรียน Back-End ก่อน:</strong> ไม่ต้องมีหน้าเว็บ เทสต์ส่งคำขอเข้า API โดยตรง</li>
                    <li><strong>กับวิชา DevOps:</strong> คำสั่ง <code class="inline-code">npm test</code> และ <code class="inline-code">/api/health</code> จะถูกใช้ในระบบ CI และ Docker หน่วยหน้า</li>
                </ul>
            </div>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายความต่างของ Unit, Integration และ E2E Test ได้<br>2. อธิบายความหมายและข้อจำกัดของ Coverage ได้<br>3. เลือกระดับของ Log และข้อมูลที่ไม่ควรบันทึกได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. เขียน Unit Test ที่ขอบของเงื่อนไขด้วย Vitest ได้<br>2. ทดสอบ API กับฐานข้อมูลแยกด้วย Supertest ได้<br>3. บันทึก Log พร้อม Request ID และค้นหาสาเหตุของข้อผิดพลาดได้<br>4. ตรวจช่องโหว่ด้วย npm audit และ Trivy แล้วตัดสินใจได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. รับผิดชอบต่อคุณภาพของงานโดยทดสอบก่อนส่ง<br>2. รายงานผลทดสอบตามจริง ไม่แก้เทสต์เพื่อให้ผ่าน</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 9</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-9-1">เรื่องที่ 9.1: ทำไมต้องทดสอบอัตโนมัติ</a></li>
                    <li><a href="#topic-9-2">เรื่องที่ 9.2: Unit Test ด้วย Vitest</a></li>
                    <li><a href="#topic-9-3">เรื่องที่ 9.3: Integration Test ด้วย Supertest</a></li>
                    <li><a href="#topic-9-4">เรื่องที่ 9.4: จำลองเหตุการณ์ที่เกิดยาก และ Coverage</a></li>
                    <li><a href="#topic-9-5">เรื่องที่ 9.5: Log ที่ใช้หาสาเหตุได้</a></li>
                    <li><a href="#topic-9-6">เรื่องที่ 9.6: ตรวจช่องโหว่ในสิ่งที่เราไม่ได้เขียน</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: ทดสอบและบันทึก Log ใน Score API (8 ขั้นตอน)</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>กล่องโค้ดที่มีปุ่ม <strong style="color:#15803d;">▶ Try it Yourself</strong> แก้ไขแล้วกดรันได้ในหน้านี้ทันที ถ้าแก้จนสับสนให้กด <strong>↺ คืนค่าเดิม</strong></p>
                <p>กล่องที่มีไฟล์ <code class="inline-code">.test.js</code> จะรันเทสต์แล้วแสดงผลแบบเดียวกับ Vitest (จำลองเฉพาะคำสั่งที่ใช้ในบทเรียน)</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <!-- ===================== 9.1 ===================== -->
                <h4 class="topic-title" id="topic-9-1">เรื่องที่ 9.1: ทำไมต้องทดสอบอัตโนมัติ</h4>
                <p>
                    Score API มีมากกว่า 10 เส้นทาง แต่ละเส้นทางมีหลายกรณี ถ้าแก้โค้ด 1 บรรทัดแล้วต้องกด Postman ใหม่ทั้งหมด สุดท้ายจะไม่มีใครกด <strong>ชุดทดสอบอัตโนมัติ</strong> ตรวจทุกกรณีซ้ำได้ในคำสั่งเดียว แบ่งเป็น 3 ระดับ:
                </p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit9-pyramid.svg" alt="พีระมิดการทดสอบ ฐานคือ Unit Test จำนวนมากและเร็ว ตรงกลางคือ Integration Test ที่ส่งคำขอถึงฐานข้อมูลจริง ยอดคือ E2E Test จำนวนน้อยและช้า" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 9.1:</strong> พีระมิดการทดสอบ และสิ่งที่ทดสอบใน Score API
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="22%">ระดับ</th><th>ทดสอบอะไร</th><th>จับความผิดพลาดแบบใด</th></tr>
                    <tr><td>Unit</td><td>ฟังก์ชันเดียว เช่น <code class="inline-code">getGrade(80)</code></td><td>คำนวณผิด เงื่อนไขผิดที่ขอบ</td></tr>
                    <tr><td>Integration</td><td>คำขอ HTTP ผ่าน Middleware ถึงฐานข้อมูล</td><td>ลืมป้องกันเส้นทาง เขียน SQL ผิด Status ผิด</td></tr>
                    <tr><td>E2E</td><td>คลิกหน้าเว็บเหมือนผู้ใช้</td><td>หน้าเว็บกับ API ไม่เข้ากัน</td></tr>
                </table>
                <p>หน่วยนี้ทำสองระดับแรก โดยเน้น <strong>Integration</strong> เพราะความผิดพลาดของ API ส่วนใหญ่อยู่ตรงรอยต่อ</p>

                <!-- ===================== 9.2 ===================== -->
                <h4 class="topic-title" id="topic-9-2">เรื่องที่ 9.2: Unit Test ด้วย Vitest</h4>
                <p><strong>Vitest</strong> เป็นเครื่องมือเดียวกับที่ใช้ในวิชา Front-End หน่วยที่ 8 มีคำสั่งหลัก 3 ตัว:</p>
                <ul style="margin-left: 20px; line-height: 1.8;">
                    <li><code class="inline-code">describe</code> จัดกลุ่มเทสต์</li>
                    <li><code class="inline-code">it</code> เทสต์ 1 กรณี ชื่อควรบอก <strong>สิ่งที่ต้องเกิดขึ้น</strong> และ <code class="inline-code">it.each</code> ทดสอบหลายค่าด้วยโค้ดเดียว</li>
                    <li><code class="inline-code">expect(ค่าจริง).toBe(ค่าที่คาดไว้)</code> ใช้ <code class="inline-code">toEqual</code> กับออบเจกต์และอาร์เรย์</li>
                </ul>
                <p>โค้ดนี้ <strong>มีข้อผิดพลาด 1 จุด</strong> กดรันแล้วอ่านผล จากนั้นแก้ <code class="inline-code">getGrade</code> ให้ผ่านทั้งหมด:</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Vitest) — เทสต์บอกว่าผิดที่ใด</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ===== ไฟล์: src/lib/grade.js =====
function getGrade(score) {
  if (!Number.isInteger(score) || score &lt; 0 || score &gt; 100) {
    throw new RangeError("คะแนนต้องเป็นจำนวนเต็ม 0–100");
  }
  if (score &gt; 80) return "A";
  if (score &gt;= 70) return "B";
  if (score &gt;= 60) return "C";
  if (score &gt;= 50) return "D";
  return "F";
}

module.exports = { getGrade };

// ===== ไฟล์: tests/unit/grade.test.js =====
const { getGrade } = require("../../src/lib/grade");

describe("getGrade", () =&gt; {
  it.each([
    [80, "A"], [79, "B"], [60, "C"], [59, "D"], [50, "D"], [49, "F"],
  ])("คะแนน %i ได้เกรด %s", (score, grade) =&gt; {
    expect(getGrade(score)).toBe(grade);
  });

  it("ไม่รับคะแนนเกิน 100", () =&gt; {
    expect(() =&gt; getGrade(101)).toThrow(RangeError);
  });
});</pre>
</div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> เปลี่ยนค่าทดสอบ 80 เป็น 95 โดยไม่แก้ <code class="inline-code">getGrade</code> เทสต์จะผ่านทั้งที่โค้ดยังผิด จึงต้องเลือกค่า <strong>ที่ขอบ</strong> ของเงื่อนไขเสมอ</div>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://vitest.dev/guide/" target="_blank" rel="noopener">Vitest: Getting Started</a> · <a href="https://vitest.dev/api/expect.html" target="_blank" rel="noopener">expect</a></div>

                <!-- ===================== 9.3 ===================== -->
                <h4 class="topic-title" id="topic-9-3">เรื่องที่ 9.3: Integration Test ด้วย Supertest</h4>
                <p>
                    <strong>Supertest</strong> ส่งคำขอเข้า <code class="inline-code">app</code> โดยตรง ไม่ต้องเปิดเซิร์ฟเวอร์เอง นี่คือเหตุผลที่แยก <code class="inline-code">app.js</code> ออกจาก <code class="inline-code">server.js</code> ตั้งแต่หน่วยที่ 4 เทสต์ที่ดีมี 3 ส่วน: <strong>เตรียม</strong> (Arrange) <strong>ทำ</strong> (Act) <strong>ตรวจ</strong> (Assert)
                </p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Vitest + Supertest) — ทดสอบสิทธิ์</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ===== ไฟล์: src/app.js =====
const express = require("express");
const jwt = require("jsonwebtoken");

const SECRET = "test-only-secret-0123456789-abcdefghij";
const students = new Map([[1, { id: 1, name: "สมชาย ใจดี", score: 85 }]]);
const app = express();
app.use(express.json());

function requireTeacher(req, res, next) {
  const token = (req.headers.authorization ?? "").replace("Bearer ", "");
  try {
    req.user = jwt.verify(token, SECRET);
  } catch {
    return res.status(401).json({ message: "กรุณาเข้าสู่ระบบ" });
  }
  if (req.user.role !== "teacher") return res.status(403).json({ message: "คุณไม่มีสิทธิ์ทำรายการนี้" });
  next();
}

app.get("/api/students/:id", (req, res) =&gt; {
  const student = students.get(Number(req.params.id));
  if (!student) return res.status(404).json({ message: "ไม่พบนักศึกษา" });
  res.json(student);
});

app.patch("/api/students/:id", requireTeacher, (req, res) =&gt; {
  const student = students.get(Number(req.params.id));
  student.score = req.body.score;
  res.json(student);
});

module.exports = { app, SECRET };

// ===== ไฟล์: tests/api/students.test.js =====
const request = require("supertest");
const jwt = require("jsonwebtoken");
const { app, SECRET } = require("../../src/app");

const tokenOf = (role) =&gt; `Bearer ${jwt.sign({ sub: 1, role }, SECRET)}`;

describe("PATCH /api/students/:id", () =&gt; {
  it("ไม่มี Token ตอบ 401", async () =&gt; {
    const res = await request(app).patch("/api/students/1").send({ score: 0 });
    expect(res.status).toBe(401);
  });

  it("นักศึกษาได้ 403 และคะแนนไม่เปลี่ยน", async () =&gt; {
    const res = await request(app)
      .patch("/api/students/1")
      .set("Authorization", tokenOf("student"))
      .send({ score: 100 });
    expect(res.status).toBe(403);

    const after = await request(app).get("/api/students/1");
    expect(after.body.score).toBe(85);   // ตรวจผลจริงด้วย ไม่ใช่แค่ Status
  });

  it("ครูแก้ได้", async () =&gt; {
    const res = await request(app)
      .patch("/api/students/1")
      .set("Authorization", tokenOf("teacher"))
      .send({ score: 90 });
    expect(res.body).toEqual({ id: 1, name: "สมชาย ใจดี", score: 90 });
  });
});</pre>
</div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> ลบ <code class="inline-code">requireTeacher</code> ออกจาก <code class="inline-code">app.patch</code> แล้วรัน เทสต์ต้อง <strong>ไม่ผ่าน</strong> เทสต์ที่ไม่เคยไม่ผ่านเลยอาจไม่ได้ตรวจอะไร จึงควรลองทำโค้ดให้ผิดอย่างน้อยหนึ่งครั้ง</div>
                <p>เมื่อมีฐานข้อมูล ต้องระวัง 3 ข้อ:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ปัญหา</th><th>วิธีใน Score API</th></tr>
                    <tr><td>เทสต์ลบข้อมูลที่ใช้งานอยู่</td><td>ใช้ฐานข้อมูลแยกชื่อ <code class="inline-code">score_test</code> และปฏิเสธการล้าง ถ้าชื่อไม่ลงท้ายด้วย <code class="inline-code">_test</code></td></tr>
                    <tr><td>ผลขึ้นกับลำดับของเทสต์</td><td>คืนข้อมูลเริ่มต้นก่อนทุกเทสต์ด้วย <code class="inline-code">beforeEach</code></td></tr>
                    <tr><td>หลายไฟล์แก้ข้อมูลพร้อมกัน</td><td>ตั้ง <code class="inline-code">fileParallelism: false</code> ให้รันทีละไฟล์</td></tr>
                </table>

                <!-- ===================== 9.4 ===================== -->
                <h4 class="topic-title" id="topic-9-4">เรื่องที่ 9.4: จำลองเหตุการณ์ที่เกิดยาก และ Coverage</h4>
                <p>
                    ปัจจุบัน <code class="inline-code">/api/health</code> ตอบ <code class="inline-code">ok</code> แม้ฐานข้อมูลหยุดทำงาน จะทดสอบกรณีนี้โดยไม่ปิดฐานข้อมูลจริงได้ด้วย <strong>Mock</strong> คือแทนฟังก์ชันจริงชั่วคราว:
                </p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Vitest) — จำลองฐานข้อมูลล่ม</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ===== ไฟล์: src/db.js =====
// แทน Pool ของ pg เพื่อให้ตัวอย่างสั้น
module.exports = { pool: { query: async () =&gt; ({ rows: [{ ok: 1 }] }) } };

// ===== ไฟล์: src/app.js =====
const express = require("express");
const { pool } = require("./db");
const app = express();

app.get("/api/health", async (req, res) =&gt; {
  try {
    await pool.query("SELECT 1");
    res.json({ status: "ok" });
  } catch {
    res.status(503).json({ status: "error" });
  }
});

module.exports = app;

// ===== ไฟล์: tests/api/health.test.js =====
const request = require("supertest");
const app = require("../../src/app");
const { pool } = require("../../src/db");

afterEach(() =&gt; { vi.restoreAllMocks(); });   // คืนของจริง ไม่ให้กระทบเทสต์อื่น

it("ฐานข้อมูลพร้อม ตอบ 200", async () =&gt; {
  const res = await request(app).get("/api/health");
  expect(res.status).toBe(200);
});

it("ฐานข้อมูลใช้ไม่ได้ ตอบ 503", async () =&gt; {
  const query = vi.spyOn(pool, "query").mockRejectedValue(new Error("connect ECONNREFUSED"));
  const res = await request(app).get("/api/health");
  expect(res.status).toBe(503);
  expect(query).toHaveBeenCalledTimes(1);
});</pre>
</div>
                <p>ใช้ Mock เฉพาะสิ่งที่สร้างสถานการณ์จริงได้ยาก ถ้า Mock ฐานข้อมูลทุกเทสต์ จะไม่มีวันรู้ว่าเขียน SQL ผิด</p>
                <p>
                    <strong>Coverage</strong> บอกว่าโค้ดส่วนใด <strong>ไม่เคยถูกรัน</strong> ในเทสต์ <strong>Branch</strong> นับทุกทางของ <code class="inline-code">if</code> จึงละเอียดกว่า <strong>Line</strong> แต่ Coverage 100% ไม่ได้แปลว่าถูกต้อง เพราะเทสต์ที่ไม่มี <code class="inline-code">expect</code> ก็เพิ่มตัวเลขได้
                </p>

                <!-- ===================== 9.5 ===================== -->
                <h4 class="topic-title" id="topic-9-5">เรื่องที่ 9.5: Log ที่ใช้หาสาเหตุได้</h4>
                <p>เทสต์ป้องกันปัญหาที่เรานึกถึง ส่วน Log ช่วยหาสาเหตุของปัญหาที่ <strong>นึกไม่ถึง</strong> แบ่งตามความสำคัญ:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="18%">ระดับ</th><th>ใช้เมื่อ</th><th>ใน Score API</th></tr>
                    <tr><td><code class="inline-code">error</code></td><td>เซิร์ฟเวอร์ผิดพลาด ต้องแก้</td><td>Status 500 ขึ้นไป ฐานข้อมูลหลุด</td></tr>
                    <tr><td><code class="inline-code">warn</code></td><td>ผิดปกติ แต่ยังทำงานต่อได้</td><td>Status 400–499</td></tr>
                    <tr><td><code class="inline-code">info</code></td><td>เหตุการณ์ปกติ</td><td>คำขอที่สำเร็จ เริ่มระบบ</td></tr>
                    <tr><td><code class="inline-code">debug</code></td><td>รายละเอียดตอนหาสาเหตุ</td><td>ปิดไว้ในระบบจริง</td></tr>
                </table>
                <p>ให้ <strong>เลขประจำคำขอ (Request ID)</strong> กับทุกคำขอ แล้วเขียน Log เป็น JSON บรรทัดละ 1 รายการ เมื่อผู้ใช้แจ้งปัญหาพร้อมเลขนี้ จะค้นทุกบรรทัดที่เกี่ยวข้องได้ทันที:</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — ระดับของ Log และ Request ID</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const crypto = require("node:crypto");
const express = require("express");

// ตัวบันทึกแบบย่อ ในปฏิบัติการจะใช้แพ็กเกจ winston
const LEVELS = { error: 0, warn: 1, info: 2, debug: 3 };
const LOG_LEVEL = "info";
function log(level, message, data) {
  if (LEVELS[level] &gt; LEVELS[LOG_LEVEL]) return;
  console.log(JSON.stringify({ level, message, ...data }));
}

const app = express();
app.use((req, res, next) =&gt; {
  req.id = crypto.randomUUID().slice(0, 8);   // ย่อให้อ่านง่าย
  res.set("X-Request-Id", req.id);
  res.on("finish", () =&gt; {
    const level = res.statusCode &gt;= 500 ? "error" : res.statusCode &gt;= 400 ? "warn" : "info";
    log(level, `${req.method} ${req.path} ${res.statusCode}`, { requestId: req.id });
  });
  next();
});

app.get("/api/students/1", (req, res) =&gt; {
  log("debug", "อ่านนักศึกษา", { requestId: req.id });
  res.json({ id: 1, name: "สมชาย ใจดี" });
});
app.get("/api/report", () =&gt; {
  const students = undefined;   // จำลองข้อผิดพลาดของโปรแกรม
  return students.length;
});

app.use((req, res) =&gt; res.status(404).json({ message: "ไม่พบเส้นทาง" }));
app.use((err, req, res, next) =&gt; {
  log("error", err.message, { requestId: req.id });
  res.status(500).json({ message: "เกิดข้อผิดพลาดที่เซิร์ฟเวอร์" });
});

app.listen(4000);

// 📮 GET /api/students/1
// 📮 GET /api/nothing
// 📮 GET /api/report</pre>
</div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> ส่ง <code class="inline-code">GET /api/report</code> แล้วจับคู่ <code class="inline-code">X-Request-Id</code> ในคำตอบกับ Log ผู้ใช้เห็นเพียงข้อความกลาง ๆ แต่เราเห็นสาเหตุ จากนั้นเปลี่ยน <code class="inline-code">LOG_LEVEL</code> เป็น <code class="inline-code">"debug"</code></div>
                <p><strong>ห้ามบันทึก</strong> รหัสผ่าน Token Body ทั้งก้อน หรือ Query ที่มีชื่อบุคคล เพราะไฟล์ Log มักมีคนเข้าถึงได้มากกว่าฐานข้อมูล</p>

                <!-- ===================== 9.6 ===================== -->
                <h4 class="topic-title" id="topic-9-6">เรื่องที่ 9.6: ตรวจช่องโหว่ในสิ่งที่เราไม่ได้เขียน</h4>
                <p>โค้ดส่วนใหญ่ในระบบมาจากแพ็กเกจและ Docker Image ซึ่งมีการค้นพบช่องโหว่ใหม่ตลอดเวลา:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="26%">เครื่องมือ</th><th>ตรวจอะไร</th></tr>
                    <tr><td><code class="inline-code">npm audit</code></td><td>แพ็กเกจใน <code class="inline-code">package-lock.json</code> เพิ่ม <code class="inline-code">--omit=dev</code> เพื่อดูเฉพาะที่ใช้ในระบบจริง</td></tr>
                    <tr><td>Trivy</td><td>แพ็กเกจ รหัสลับที่หลุดในไฟล์ และโปรแกรมใน Docker Image</td></tr>
                    <tr><td>OWASP ZAP, SonarQube</td><td>โจมตีระบบที่รันอยู่ และตรวจคุณภาพโค้ด อยู่ใน <a href="../frontend/unit8.php">Front-End หน่วยที่ 8</a></td></tr>
                </table>
                <p>พบช่องโหว่แล้วถาม 3 ข้อ: <strong>ใช้ในระบบจริงหรือไม่</strong> <strong>มีรุ่นที่แก้แล้วหรือไม่</strong> และ <strong>ส่วนที่มีปัญหาถูกเรียกใช้หรือไม่</strong> อย่าสั่ง <code class="inline-code">npm audit fix --force</code> ทันที เพราะอาจเปลี่ยนรุ่นจนระบบใช้งานไม่ได้</p>

                <div class="link-course-box">
                    🔷 <strong>เทียบกับ TypeScript (อ่านเสริม ไม่มีคะแนน)</strong>
                    <p>Vitest รันไฟล์ <code class="inline-code">.test.ts</code> ได้ทันที แต่ <strong>ไม่ตรวจชนิดข้อมูล</strong> เพียงตัดส่วนชนิดออกแล้วรัน จึงต้องใช้ <code class="inline-code">tsc</code> ตรวจแยก ทั้งสองจับความผิดพลาดคนละแบบ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">TypeScript — tsc กับเทสต์ช่วยกันคนละด้าน (เทียบเท่านั้น)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>function getGrade(score: number): string {
  return score &gt; 80 ? "A" : "B";   // tsc ไม่รู้ว่า 80 ต้องได้ A มีเพียงเทสต์ที่จับได้
}

getGrade("80");
//       ~~~~ Argument of type 'string' is not assignable to parameter of type 'number'.</pre>
</div>
                </div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ตัวอย่างการปฏิบัติการทีละขั้นตอน (Step-by-Step Walkthrough)</h3>
                <p>ทำต่อจากโปรเจกต์ <strong>score-api</strong> ของหน่วยที่ 8 (ขั้นตอนที่ 1–4 ในสัปดาห์แรก ที่เหลือในสัปดาห์ที่สอง):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">โครงสร้างไฟล์</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>score-api/
├── vitest.config.mjs          ← ใหม่: ตั้งค่าการทดสอบ
├── openapi.yaml               ← แก้: /api/health ตอบ 503 ได้
├── tests/
│   ├── setup/database.js      ← ใหม่: สร้างฐานข้อมูล score_test
│   ├── setup/helpers.js       ← ใหม่: ล้างข้อมูล และ Token สำเร็จรูป
│   ├── unit/                  ← ใหม่: grade, summary, validate
│   └── api/                   ← ใหม่: students, auth, system, reports
└── src/
    ├── lib/logger.js          ← แก้: ใช้ winston
    ├── middleware/requestLogger.js, errorHandler.js   ← แก้: Request ID
    ├── routes/system.js       ← แก้: ตรวจฐานข้อมูลใน /health
    └── app.js, server.js, config.js, scripts/         ← แก้เล็กน้อย</pre>
</div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>ติดตั้งและตั้งค่า Vitest</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch main
git switch -c feature/tests
docker compose up -d
docker compose exec api npm install --save-dev vitest supertest @vitest/coverage-v8</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">vitest.config.mjs</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import { defineConfig } from "vitest/config";

export default defineConfig({
  test: {
    globals: true,            // ใช้ describe, it, expect, vi ได้เลย ไม่ต้อง import
    include: ["tests/**/*.test.js"],
    globalSetup: "tests/setup/database.js",   // ทำครั้งเดียวก่อนเริ่มทั้งหมด
    fileParallelism: false,   // ทุกไฟล์ใช้ฐานข้อมูลเดียวกัน จึงต้องรันทีละไฟล์
    env: {                    // ทับค่าจาก .env เฉพาะตอนทดสอบ
      DB_NAME: "score_test",
      JWT_SECRET: "test-only-secret-0123456789-abcdefghij",
      CORS_ORIGIN: "http://localhost:3000",
    },
    coverage: {
      include: ["src/**/*.js"],
      exclude: ["src/server.js", "src/scripts/**"],
      reporter: ["text", "html"],
      thresholds: { lines: 80, branches: 80 },   // ต่ำกว่านี้ถือว่าไม่ผ่าน
    },
  },
});</pre>
</div>
                        <p>นามสกุล <code class="inline-code">.mjs</code> เพราะไฟล์นี้ใช้ <code class="inline-code">import</code> ส่วนไฟล์เทสต์ยังใช้ <code class="inline-code">require</code> เหมือนโค้ดที่เหลือ เพิ่มคำสั่งใน <code class="inline-code">package.json</code> และเพิ่มบรรทัด <code class="inline-code">coverage/</code> ใน <code class="inline-code">.gitignore</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">package.json (เพิ่มใน scripts)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>"test": "vitest run",
"test:watch": "vitest",
"coverage": "vitest run --coverage",</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>เขียน Unit Test ชุดแรก</strong>
                        <p>เริ่มจากฟังก์ชันใน <code class="inline-code">src/lib</code> ซึ่งไม่ใช้ฐานข้อมูล:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">tests/unit/grade.test.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const { getGrade, isValidScore } = require("../../src/lib/grade");

describe("getGrade", () =&gt; {
  // ทดสอบที่ขอบของแต่ละช่วง เพราะเป็นจุดที่เขียน &gt; กับ &gt;= สลับกันบ่อย
  it.each([
    [100, "A"], [80, "A"], [79, "B"], [70, "B"], [69, "C"],
    [60, "C"], [59, "D"], [50, "D"], [49, "F"], [0, "F"],
  ])("คะแนน %i ได้เกรด %s", (score, grade) =&gt; {
    expect(getGrade(score)).toBe(grade);
  });

  it.each([-1, 101, 59.5, "80", null])("ไม่รับ %j", (score) =&gt; {
    expect(isValidScore(score)).toBe(false);
    expect(() =&gt; getGrade(score)).toThrow(RangeError);
  });
});</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">tests/unit/summary.test.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const { summarize, topStudents } = require("../../src/lib/summary");

const students = [
  { id: 1, name: "สมชาย", score: 85 },
  { id: 2, name: "มานี", score: 49 },
  { id: 3, name: "ปิติ", score: 50 },
];

describe("summarize", () =&gt; {
  it("คำนวณสรุปของทั้งห้อง", () =&gt; {
    expect(summarize(students)).toEqual({
      count: 3, average: 61.33, max: 85, min: 49, passed: 2, grades: { A: 1, F: 1, D: 1 },
    });
  });

  it("ไม่มีนักศึกษา ค่าเฉลี่ยเป็น null ไม่ใช่ NaN", () =&gt; {
    expect(summarize([]).average).toBeNull();
  });
});

describe("topStudents", () =&gt; {
  it("เรียงจากมากไปน้อย โดยไม่แก้อาร์เรย์เดิม", () =&gt; {
    expect(topStudents(students, 2).map((s) =&gt; s.name)).toEqual(["สมชาย", "ปิติ"]);
    expect(students.map((s) =&gt; s.id)).toEqual([1, 2, 3]);
  });
});</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">tests/unit/validate.test.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const { studentRules, userRules, validate } = require("../../src/lib/validate");

// รันฟังก์ชันที่ต้องเกิด Error แล้วคืน Error นั้นมาตรวจ
function catchError(fn) {
  try {
    fn();
  } catch (err) {
    return err;
  }
  throw new Error("ควรเกิด Error แต่ไม่เกิด");
}

describe("validate", () =&gt; {
  it("ตัดช่องว่าง และทิ้งช่องที่ไม่รู้จัก", () =&gt; {
    const values = validate(studentRules, { name: "  มานี  ", score: 68, role: "teacher" });
    expect(values).toEqual({ name: "มานี", score: 68 });
  });

  it("บอกทุกช่องที่ผิดในครั้งเดียว", () =&gt; {
    const err = catchError(() =&gt; validate(studentRules, { name: " ", score: "68" }));
    expect(err.status).toBe(400);
    expect(Object.keys(err.errors)).toEqual(["name", "score"]);
  });

  it("รหัสผ่านภาษาไทยเกิน 72 ไบต์ไม่ได้", () =&gt; {
    const user = { username: "manee", name: "มานี" };
    expect(validate(userRules, { ...user, password: "ก".repeat(24) }).username).toBe("manee");
    const err = catchError(() =&gt; validate(userRules, { ...user, password: "ก".repeat(25) }));
    expect(err.errors.password).toBe("รหัสผ่านยาวเกินไป");
  });
});</pre>
</div>
                        <p><code class="inline-code">globalSetup</code> ต้องมีไฟล์ก่อนจึงรันได้ สร้างในขั้นตอนถัดไป</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>เตรียมฐานข้อมูลสำหรับทดสอบ</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">tests/setup/database.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const { Client } = require("pg");

const TEST_DB = "score_test";   // ต้องตรงกับ DB_NAME ใน vitest.config.mjs

// สร้างฐานข้อมูลสำหรับทดสอบถ้ายังไม่มี แยกจากฐานข้อมูลที่ใช้งาน
module.exports = async function setup() {
  const client = new Client({
    host: process.env.DB_HOST,
    port: process.env.DB_PORT,
    user: process.env.DB_USER,
    password: process.env.DB_PASSWORD,
    database: process.env.DB_NAME,
  });
  await client.connect();
  const { rowCount } = await client.query("SELECT 1 FROM pg_database WHERE datname = $1", [TEST_DB]);
  if (rowCount === 0) await client.query(`CREATE DATABASE ${TEST_DB}`);
  await client.end();
};</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">tests/setup/helpers.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const fs = require("node:fs");
const path = require("node:path");
const { pool } = require("../../src/db");
const { signToken } = require("../../src/lib/token");

const DB_DIR = path.join(__dirname, "../../db");
const sql = fs.readdirSync(DB_DIR).filter((file) =&gt; file.endsWith(".sql")).sort()
  .map((file) =&gt; fs.readFileSync(path.join(DB_DIR, file), "utf8"))
  .join("\n");

// ลบทุกตาราง แล้วรัน db/*.sql ใหม่ ทุกเทสต์จึงเริ่มจากข้อมูลชุดเดียวกัน
async function resetDb() {
  const { rows } = await pool.query("SELECT current_database() AS name");
  if (!rows[0].name.endsWith("_test")) {
    throw new Error(`ไม่ล้างฐานข้อมูล ${rows[0].name} เพราะไม่ใช่ฐานข้อมูลทดสอบ`);
  }
  await pool.query(`DROP SCHEMA public CASCADE; CREATE SCHEMA public; ${sql}`);
}

// Token ของบัญชีใน db/04-users.sql ออกเองได้เลย ไม่ต้องเข้าสู่ระบบทุกเทสต์
const bearer = (user) =&gt; `Bearer ${signToken(user)}`;
const TEACHER = bearer({ id: 1, username: "teacher", name: "ครูสมศรี สอนดี", role: "teacher" });
const STUDENT = bearer({ id: 2, username: "student", name: "สมชาย ใจดี", role: "student" });

module.exports = { resetDb, TEACHER, STUDENT };</pre>
</div>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><code class="inline-code">resetDb</code> อ่านทุกไฟล์ใน <code class="inline-code">db</code> จึงรองรับตารางที่เพิ่มในใบงานที่ 7 และ 8 โดยไม่ต้องแก้</li>
                            <li>การตรวจชื่อที่ลงท้ายด้วย <code class="inline-code">_test</code> กันการล้างฐานข้อมูลจริงถ้าตั้งค่าผิด</li>
                            <li>Token สร้างเองได้เพราะเทสต์รู้ <code class="inline-code">JWT_SECRET</code> ของตนเอง ส่วนการเข้าสู่ระบบจริงมีเทสต์แยกในขั้นตอนที่ 4</li>
                        </ul>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec api npm test</pre>
</div>
                        <p>ตอนนี้ต้องผ่าน 21 กรณี (3 ไฟล์) ตรวจว่ามีฐานข้อมูลใหม่ด้วย <code class="inline-code">docker compose exec db psql -U score_app -d score_db -l</code></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>ทดสอบ API กับ PostgreSQL จริง</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">tests/api/students.test.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const request = require("supertest");
const app = require("../../src/app");
const { pool } = require("../../src/db");
const { resetDb, TEACHER, STUDENT } = require("../setup/helpers");

beforeEach(resetDb);
afterAll(() =&gt; pool.end());

describe("GET /api/students", () =&gt; {
  it("แบ่งหน้า และบอกจำนวนทั้งหมดใน Header", async () =&gt; {
    const res = await request(app).get("/api/students?limit=2&amp;page=2");
    expect(res.status).toBe(200);
    expect(res.headers["x-total-count"]).toBe("6");
    expect(res.body.map((s) =&gt; s.id)).toEqual([3, 4]);
  });

  it("ข้อความที่ใช้โจมตี SQL เป็นเพียงคำค้นธรรมดา", async () =&gt; {
    const res = await request(app).get("/api/students").query({ q: "' OR 1=1 --" });
    expect(res.status).toBe(200);
    expect(res.body).toEqual([]);
  });

  it("limit ผิดตอบ 400", async () =&gt; {
    const res = await request(app).get("/api/students?limit=0");
    expect(res.status).toBe(400);
  });
});

describe("สิทธิ์ในการแก้ข้อมูล", () =&gt; {
  // ทุกเส้นทางที่แก้ข้อมูลต้องถูกป้องกัน ถ้าเพิ่มเส้นทางใหม่ให้เพิ่มที่นี่
  const routes = [
    ["post", "/api/students"],
    ["put", "/api/students/1"],
    ["patch", "/api/students/1"],
    ["delete", "/api/students/1"],
  ];

  it.each(routes)("%s %s ไม่มี Token ตอบ 401", async (method, url) =&gt; {
    const res = await request(app)[method](url).send({});
    expect(res.status).toBe(401);
  });

  it.each(routes)("%s %s นักศึกษาได้ 403", async (method, url) =&gt; {
    const res = await request(app)[method](url).set("Authorization", STUDENT).send({});
    expect(res.status).toBe(403);
  });
});

describe("ครูแก้ข้อมูล", () =&gt; {
  it("เพิ่มแล้วเปิดดูตาม Location ได้", async () =&gt; {
    const created = await request(app)
      .post("/api/students")
      .set("Authorization", TEACHER)
      .send({ name: "แก้ว ขยันเรียน", score: 90 });
    expect(created.status).toBe(201);

    const res = await request(app).get(created.headers.location);
    expect(res.body).toEqual({ id: 7, name: "แก้ว ขยันเรียน", score: 90 });
  });

  it("แก้คะแนนแล้วบันทึกว่าใครแก้", async () =&gt; {
    const res = await request(app)
      .patch("/api/students/4")
      .set("Authorization", TEACHER)
      .send({ score: 80 });
    expect(res.body).toEqual({ id: 4, name: "มานี มีนา", score: 80 });

    const { rows } = await pool.query("SELECT old_score, new_score, changed_by FROM score_logs");
    expect(rows).toEqual([{ old_score: 68, new_score: 80, changed_by: 1 }]);
  });

  it("ข้อมูลผิดตอบ 400 และฐานข้อมูลไม่เปลี่ยน", async () =&gt; {
    const res = await request(app)
      .patch("/api/students/4")
      .set("Authorization", TEACHER)
      .send({ score: 101 });
    expect(res.status).toBe(400);
    expect(res.body.errors).toHaveProperty("score");

    const { rows } = await pool.query("SELECT score FROM students WHERE id = 4");
    expect(rows[0].score).toBe(68);
  });

  it("ลบแล้วเปิดดูได้ 404", async () =&gt; {
    const res = await request(app).delete("/api/students/4").set("Authorization", TEACHER);
    expect(res.status).toBe(204);
    expect((await request(app).get("/api/students/4")).status).toBe(404);
  });
});</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">tests/api/auth.test.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const request = require("supertest");
const jwt = require("jsonwebtoken");
const app = require("../../src/app");
const { pool } = require("../../src/db");
const { resetDb, TEACHER } = require("../setup/helpers");

beforeEach(resetDb);
afterAll(() =&gt; pool.end());

const login = (username, password) =&gt; request(app).post("/api/login").send({ username, password });
const profile = (token) =&gt; request(app).get("/api/profile").set("Authorization", token);

describe("POST /api/register", () =&gt; {
  const user = { username: "kaew01", password: "my-password-1", name: "แก้ว ขยันเรียน" };

  it("สมัครแล้วเข้าสู่ระบบได้ และไม่ส่งค่าแฮชกลับมา", async () =&gt; {
    const res = await request(app).post("/api/register").send(user);
    expect(res.status).toBe(201);
    expect(res.body.user).toEqual({ id: 3, username: "kaew01", name: "แก้ว ขยันเรียน", role: "student" });
    expect((await login("kaew01", "my-password-1")).status).toBe(200);
  });

  it("ส่ง role มาเองก็ยังเป็น student", async () =&gt; {
    const res = await request(app).post("/api/register").send({ ...user, role: "teacher" });
    expect(res.body.user.role).toBe("student");
  });

  it("ชื่อซ้ำตอบ 409", async () =&gt; {
    const res = await request(app).post("/api/register").send({ ...user, username: "teacher" });
    expect(res.status).toBe(409);
  });
});

describe("POST /api/login", () =&gt; {
  it("Token ที่ได้ใช้ดูข้อมูลตนเองได้", async () =&gt; {
    const { body } = await login("teacher", "password123");
    const res = await profile(`Bearer ${body.token}`);
    expect(res.body.user.username).toBe("teacher");
  });

  it("ไม่บอกว่าผิดที่ชื่อหรือรหัสผ่าน", async () =&gt; {
    const wrongPassword = await login("teacher", "wrong");
    const wrongName = await login("nobody", "wrong");
    expect(wrongPassword.status).toBe(401);
    expect(wrongName.body).toEqual(wrongPassword.body);
  });

  it("ผิดเกิน 5 ครั้งตอบ 429", async () =&gt; {
    for (let i = 0; i &lt; 5; i++) {
      expect((await login("student", "wrong")).status).toBe(401);
    }
    expect((await login("student", "wrong")).status).toBe(429);
  });
});

describe("Token ที่ใช้ไม่ได้ ตอบ 401", () =&gt; {
  const payload = { sub: 1, role: "teacher" };
  const secret = process.env.JWT_SECRET;
  it.each([
    ["ไม่มี Token", ""],
    ["หมดอายุ", `Bearer ${jwt.sign(payload, secret, { expiresIn: -1 })}`],
    ["เซ็นด้วยกุญแจอื่น", `Bearer ${jwt.sign(payload, "another-secret")}`],
    ["ไม่มีลายเซ็น", `Bearer ${jwt.sign(payload, null, { algorithm: "none" })}`],
  ])("%s", async (name, token) =&gt; {
    expect((await profile(token)).status).toBe(401);
  });

  it("บัญชีถูกลบไปแล้ว", async () =&gt; {
    await pool.query("DELETE FROM users WHERE id = 1");
    expect((await profile(TEACHER)).status).toBe(401);
  });
});</pre>
</div>
                        <p><code class="inline-code">.send({})</code> ในกลุ่มสิทธิ์จำเป็น เพราะ <code class="inline-code">requireJson</code> ตรวจก่อน ถ้าไม่ส่ง Body จะได้ 415 แทน 401 รันด้วย <code class="inline-code">docker compose exec api npm run test:watch</code> เทสต์จะรันใหม่ทุกครั้งที่บันทึกไฟล์ กด <code class="inline-code">q</code> เพื่อออก</p>
                        <p>ทดลองแนวคิดเดียวกันในหน้าเว็บ กล่องนี้ใช้ PostgreSQL จริง:</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">ทดลองทดสอบกับฐานข้อมูล</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ===== ไฟล์: db/01-schema.sql =====
CREATE TABLE students (
  id    INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  name  VARCHAR(100) NOT NULL,
  score SMALLINT NOT NULL CHECK (score BETWEEN 0 AND 100)
);
CREATE TABLE score_logs (student_id INTEGER, old_score SMALLINT, new_score SMALLINT);

// ===== ไฟล์: src/db.js =====
const { Pool } = require("pg");
module.exports = { pool: new Pool() };

// ===== ไฟล์: src/app.js =====
const express = require("express");
const { pool } = require("./db");
const app = express();
app.use(express.json());

app.get("/api/students", async (req, res) =&gt; {
  const { rows } = await pool.query("SELECT id, name, score FROM students ORDER BY id");
  res.json(rows);
});

app.patch("/api/students/:id", async (req, res) =&gt; {
  const client = await pool.connect();
  try {
    await client.query("BEGIN");
    const old = await client.query("SELECT score FROM students WHERE id = $1 FOR UPDATE", [req.params.id]);
    await client.query("INSERT INTO score_logs VALUES ($1, $2, $3)", [req.params.id, old.rows[0].score, req.body.score]);
    const { rows } = await client.query(
      "UPDATE students SET score = $1 WHERE id = $2 RETURNING id, name, score",
      [req.body.score, req.params.id],
    );
    await client.query("COMMIT");
    res.json(rows[0]);
  } catch {
    await client.query("ROLLBACK");
    res.status(400).json({ message: "ข้อมูลไม่ถูกต้อง" });
  } finally {
    client.release();
  }
});

module.exports = app;

// ===== ไฟล์: tests/api/students.test.js =====
const request = require("supertest");
const app = require("../../src/app");
const { pool } = require("../../src/db");

// เริ่มจากข้อมูลชุดเดียวกันทุกเทสต์
beforeEach(async () =&gt; {
  await pool.query("TRUNCATE students, score_logs RESTART IDENTITY");
  await pool.query("INSERT INTO students (name, score) VALUES ('สมชาย ใจดี', 85), ('มานี มีนา', 68)");
});
afterAll(() =&gt; pool.end());

const countLogs = async () =&gt; (await pool.query("SELECT count(*)::int AS n FROM score_logs")).rows[0].n;

describe("PATCH /api/students/:id", () =&gt; {
  it("แก้คะแนนและบันทึกประวัติ", async () =&gt; {
    const res = await request(app).patch("/api/students/2").send({ score: 80 });
    expect(res.body).toEqual({ id: 2, name: "มานี มีนา", score: 80 });
    expect(await countLogs()).toBe(1);
  });

  it("คะแนนผิด ต้องไม่มีอะไรเปลี่ยนแม้แต่ประวัติ", async () =&gt; {
    const res = await request(app).patch("/api/students/2").send({ score: 101 });
    expect(res.status).toBe(400);
    expect(await countLogs()).toBe(0);
  });

  it("ไม่กระทบคนอื่น", async () =&gt; {
    await request(app).patch("/api/students/2").send({ score: 80 });
    const res = await request(app).get("/api/students");
    expect(res.body.map((s) =&gt; s.score)).toEqual([85, 80]);
  });
});</pre>
</div>
<div class="try-hint">🧪 <strong>ลองทำ:</strong> เปลี่ยน <code class="inline-code">"ROLLBACK"</code> เป็น <code class="inline-code">"COMMIT"</code> เทสต์ยังผ่าน เพราะ PostgreSQL ยกเลิก Transaction ที่มีข้อผิดพลาดให้เอง แต่ถ้าลบบรรทัด <code class="inline-code">"BEGIN"</code> เทสต์ที่ 2 จะไม่ผ่าน</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">describe is not defined</code></strong> — ไม่ได้ตั้ง <code class="inline-code">globals: true</code> หรือตั้งชื่อไฟล์ไม่ลงท้าย <code class="inline-code">.test.js</code></li>
                                <li><strong>รันเดี่ยวผ่าน รันรวมไม่ผ่าน</strong> — ลืม <code class="inline-code">beforeEach(resetDb)</code> หรือไม่ได้ตั้ง <code class="inline-code">fileParallelism: false</code></li>
                                <li><strong><code class="inline-code">Cannot use a pool after calling end on the pool</code></strong> — ใช้ <code class="inline-code">afterEach</code> ปิด Pool แทนที่จะเป็น <code class="inline-code">afterAll</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>พบปัญหา: เขียนเทสต์ให้ไม่ผ่านก่อน แล้วจึงแก้</strong>
                        <p><code class="inline-code">/api/health</code> ตอบ <code class="inline-code">ok</code> แม้ฐานข้อมูลหยุด เริ่มจากสัญญา แก้ <code class="inline-code">/api/health</code> ใน <code class="inline-code">openapi.yaml</code> และเพิ่ม Schema:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">openapi.yaml (ใน paths)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>  /api/health:
    get:
      operationId: getHealth
      summary: ตรวจว่าเซิร์ฟเวอร์และฐานข้อมูลพร้อมใช้งาน
      tags: [system]
      security: []
      responses:
        "200":
          description: ทำงานปกติ
          content:
            application/json:
              schema:
                $ref: "#/components/schemas/Health"
        "503":
          description: ต่อฐานข้อมูลไม่ได้
          content:
            application/json:
              schema:
                $ref: "#/components/schemas/Health"</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">openapi.yaml (ใน components.schemas)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>    Health:
      type: object
      required: [status, uptime]
      properties:
        status: { type: string, enum: [ok, error] }
        uptime: { type: integer, description: จำนวนวินาทีที่เปิดมา }</pre>
</div>
                        <p>เขียนเทสต์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">tests/api/system.test.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const request = require("supertest");
const app = require("../../src/app");
const { pool } = require("../../src/db");

afterEach(() =&gt; { vi.restoreAllMocks(); });   // คืนของจริงหลังจบแต่ละเทสต์
afterAll(() =&gt; pool.end());

describe("GET /api/health", () =&gt; {
  it("ฐานข้อมูลพร้อม ตอบ 200", async () =&gt; {
    const res = await request(app).get("/api/health");
    expect(res.status).toBe(200);
    expect(res.body.status).toBe("ok");
  });

  it("ฐานข้อมูลใช้ไม่ได้ ตอบ 503", async () =&gt; {
    vi.spyOn(pool, "query").mockRejectedValue(new Error("connect ECONNREFUSED"));
    const res = await request(app).get("/api/health");
    expect(res.status).toBe(503);
    expect(res.body.status).toBe("error");
  });
});

describe("เมื่อเกิดข้อผิดพลาด", () =&gt; {
  it("Error ที่ไม่คาดคิดตอบ 500 โดยไม่เปิดเผยรายละเอียด", async () =&gt; {
    vi.spyOn(pool, "query").mockRejectedValue(new Error("password=secret at 10.0.0.5"));
    const res = await request(app).get("/api/students");
    expect(res.status).toBe(500);
    expect(res.text).not.toContain("secret");
  });

  it("JSON ผิดรูปแบบตอบ 400", async () =&gt; {
    const res = await request(app).post("/api/login").type("json").send("{bad");
    expect(res.status).toBe(400);
  });

  it("ไม่ใช่ JSON ตอบ 415", async () =&gt; {
    const res = await request(app).post("/api/login").type("text").send("hello");
    expect(res.status).toBe(415);
  });

  it("ไม่พบเส้นทางตอบ 404", async () =&gt; {
    const res = await request(app).get("/api/nothing");
    expect(res.status).toBe(404);
  });
});</pre>
</div>
                        <p>รันแล้วต้อง <strong>ไม่ผ่าน</strong> 1 กรณี ยืนยันว่าเทสต์จับปัญหานี้ได้จริง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre> FAIL  tests/api/system.test.js &gt; GET /api/health &gt; ฐานข้อมูลใช้ไม่ได้ ตอบ 503
AssertionError: expected 200 to be 503 // Object.is equality
- Expected
+ Received
- 503
+ 200
 ❯ tests/api/system.test.js:18:24
     16|     vi.spyOn(pool, "query").mockRejectedValue(new Error("connect ECONN…
     17|     const res = await request(app).get("/api/health");
     18|     expect(res.status).toBe(503);
       |                        ^
     19|     expect(res.body.status).toBe("error");
     20|   });</pre>
</div>
                        <p>แก้โค้ดให้ผ่าน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/routes/system.js (ตั้งแต่ต้นไฟล์)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const express = require("express");
const { pool } = require("../db");
const logger = require("../lib/logger");

const router = express.Router();

// ใช้ตรวจว่าระบบพร้อมใช้งาน (Health Check) ต้องต่อฐานข้อมูลได้ด้วย
router.get("/health", async (req, res) =&gt; {
  const uptime = Math.floor(process.uptime());
  try {
    await pool.query("SELECT 1");
    res.json({ status: "ok", uptime });
  } catch (err) {
    logger.error(`ฐานข้อมูลใช้งานไม่ได้: ${err.message}`, { requestId: req.id });
    res.status(503).json({ status: "error", uptime });
  }
});</pre>
</div>
                        <p>ทุกครั้งที่พบบั๊ก ให้เขียนเทสต์ที่แสดงบั๊กนั้นก่อนแก้ บั๊กเดิมจะไม่กลับมาโดยไม่มีใครรู้</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>เปลี่ยน Log ให้ค้นหาได้</strong>
                        <p>เพิ่มเทสต์นี้ในกลุ่มสุดท้ายของ <code class="inline-code">system.test.js</code> (ยังไม่ผ่าน):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">tests/api/system.test.js (เพิ่ม)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>  it("ทุกคำตอบมี X-Request-Id ไม่ซ้ำกัน", async () =&gt; {
    const a = await request(app).get("/api/nothing");
    const b = await request(app).get("/api/nothing");
    expect(a.headers["x-request-id"]).toMatch(/^[0-9a-f-]{36}$/);
    expect(a.headers["x-request-id"]).not.toBe(b.headers["x-request-id"]);
  });</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec api npm install winston</pre>
</div>
                        <p>เพิ่มใน <code class="inline-code">src/config.js</code> ต่อจาก <code class="inline-code">logFile</code> และเพิ่ม <code class="inline-code">LOG_LEVEL=info</code> ใน <code class="inline-code">.env</code> กับ <code class="inline-code">.env.example</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/config.js (เพิ่ม)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>  logLevel: process.env.LOG_LEVEL || "info",</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/lib/logger.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const winston = require("winston");
const config = require("../config");

const { combine, timestamp, json, printf } = winston.format;

// หน้าจอ: บรรทัดสั้น ๆ ให้คนอ่าน
const readable = printf(({ timestamp, level, message, requestId, stack }) =&gt; {
  const id = requestId ? ` (${requestId})` : "";
  return `${timestamp} [${level.toUpperCase()}] ${message}${id}${stack ? `\n${stack}` : ""}`;
});

// เรียกใช้: logger.info("ข้อความ", { ข้อมูลเพิ่มเติม }) มี error, warn, info, debug
const logger = winston.createLogger({
  level: config.logLevel,                        // ต่ำกว่าระดับนี้ไม่บันทึก
  silent: process.env.NODE_ENV === "test",       // ระหว่างทดสอบไม่ต้องบันทึก
  format: timestamp(),
  transports: [
    new winston.transports.Console({ format: readable }),
    // ไฟล์: บรรทัดละ 1 JSON ให้โปรแกรมค้นได้ ครบ 5 MB ขึ้นไฟล์ใหม่ เก็บ 5 ไฟล์ล่าสุด
    new winston.transports.File({
      filename: config.logFile,
      format: json(),
      maxsize: 5 * 1024 * 1024,
      maxFiles: 5,
    }),
  ],
});

module.exports = logger;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/middleware/requestLogger.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const crypto = require("node:crypto");
const logger = require("../lib/logger");

function levelOf(status) {
  if (status &gt;= 500) return "error";   // เซิร์ฟเวอร์ผิด ต้องแก้
  if (status &gt;= 400) return "warn";    // ผู้เรียกผิด ดูเมื่อมีจำนวนมากผิดปกติ
  return "info";
}

// ให้เลขประจำคำขอ แล้วบันทึกหลังตอบเสร็จ เพราะตอนเริ่มยังไม่รู้ Status Code
function requestLogger(req, res, next) {
  const start = Date.now();
  req.id = crypto.randomUUID();
  res.set("X-Request-Id", req.id);
  res.on("finish", () =&gt; {
    const path = req.originalUrl.split("?")[0];   // ไม่เก็บ Query เพราะอาจมีข้อมูลส่วนบุคคล
    logger.log(levelOf(res.statusCode), `${req.method} ${path} ${res.statusCode}`, {
      requestId: req.id,
      status: res.statusCode,
      ms: Date.now() - start,
      userId: req.user?.sub,   // ใครเป็นผู้เรียก (ถ้าเข้าสู่ระบบ)
    });
  });
  next();
}

module.exports = requestLogger;</pre>
</div>
                        <p>แก้ไฟล์ที่เรียกใช้:</p>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><code class="inline-code">src/middleware/errorHandler.js</code> เปลี่ยนบรรทัด <code class="inline-code">logger.error</code> เป็น <code class="inline-code">logger.error(err.message, { requestId: req.id, stack: err.stack });</code></li>
                            <li><code class="inline-code">src/app.js</code> เพิ่ม <code class="inline-code">"X-Request-Id"</code> ใน <code class="inline-code">exposedHeaders</code> เพื่อให้หน้าเว็บอ่านได้</li>
                            <li><code class="inline-code">src/scripts/add-student.js</code> และ <code class="inline-code">export-csv.js</code> ลบ <code class="inline-code">await</code> หน้า <code class="inline-code">logger.info</code></li>
                        </ul>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/server.js (ส่วนท้าย)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>main().catch((err) =&gt; {
  logger.error(`เริ่มระบบไม่สำเร็จ: ${err.message}`);
  process.exitCode = 1;   // ไม่ใช้ process.exit() เพราะอาจหยุดก่อนเขียน Log เสร็จ
  return pool.end();
});</pre>
</div>
                        <p>สั่ง <code class="inline-code">docker compose up -d</code> แล้วจำลองปัญหาจริง ปิดฐานข้อมูล ส่งคำขอ แล้วเปิดใหม่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose stop db
curl.exe -i http://localhost:4000/api/students
docker compose start db</pre>
</div>
                        <p>นำค่า <code class="inline-code">X-Request-Id</code> ที่ได้ไปค้นใน Log:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>$log = Get-Content logs/app.log -Encoding UTF8 | ConvertFrom-Json
$log | Where-Object status -ge 400 | Format-Table timestamp, level, message, ms
$log | Where-Object requestId -eq "วางเลขที่ได้" | Format-List level, message, stack</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (คำสั่งที่สาม)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>level   : error
message : getaddrinfo ENOTFOUND db
stack   : Error: getaddrinfo ENOTFOUND db
              at /app/node_modules/pg-pool/index.js:45:11
              at process.processTicksAndRejections (node:internal/process/task_queues:103:5)
              at async Object.findPage (/app/src/services/studentStore.js:18:17)
              at async /app/src/routes/students.js:16:31

level   : error
message : GET /api/students 500</pre>
</div>
                        <p>ผู้ใช้เห็นเพียง “เกิดข้อผิดพลาดที่เซิร์ฟเวอร์” แต่เรารู้ทั้งสาเหตุและบรรทัดของโค้ด</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>วัด Coverage แล้วเติมส่วนที่ขาด</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec api npm run coverage</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (เฉพาะบางไฟล์)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-------------------|---------|----------|---------|---------|-------------------
File               | % Stmts | % Branch | % Funcs | % Lines | Uncovered Line #s
-------------------|---------|----------|---------|---------|-------------------
All files          |   87.73 |    77.18 |   79.45 |   90.69 |
 src/routes        |   80.43 |    22.22 |      50 |   82.22 |
  reports.js       |   47.36 |        0 |       0 |   52.94 | 11-13,18-23
  students.js      |    87.5 |      100 |   71.42 |    87.5 | 23-25,44
 src/services      |   86.76 |    69.23 |      75 |   91.22 |
  studentStore.js  |      80 |       50 |   69.23 |    87.5 | 8-12,27-31
-------------------|---------|----------|---------|---------|-------------------
ERROR: Coverage for branches (77.18%) does not meet global threshold (80%)</pre>
</div>
                        <p>ไม่ผ่านเกณฑ์ 80% และตารางบอกว่า <code class="inline-code">reports.js</code> แทบไม่เคยถูกทดสอบ เปิด <code class="inline-code">coverage/index.html</code> เพื่อดูบรรทัดสีแดง แล้วเพิ่มเทสต์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">tests/api/reports.test.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const request = require("supertest");
const app = require("../../src/app");
const { pool } = require("../../src/db");
const { resetDb, TEACHER } = require("../setup/helpers");

beforeEach(resetDb);
afterAll(() =&gt; pool.end());

describe("รายงาน", () =&gt; {
  it("สรุปคะแนนจากฐานข้อมูล", async () =&gt; {
    const res = await request(app).get("/api/report");
    expect(res.body.summary).toMatchObject({ count: 6, average: 71, max: 92, min: 47, passed: 5 });
    expect(res.body.top).toHaveLength(3);
  });

  it("เรียงคะแนนสูงสุดพร้อมเกรด", async () =&gt; {
    const res = await request(app).get("/api/students/top?limit=1");
    expect(res.body).toEqual([{ id: 2, name: "สมหญิง รักเรียน", score: 92, grade: "A" }]);
  });

  it("เปรียบเทียบ 2 คน", async () =&gt; {
    const res = await request(app).get("/api/compare?a=1&amp;b=4");
    expect(res.body.difference).toBe(17);
  });

  it.each(["", "?a=1", "?a=1&amp;b=x", "?a=1&amp;b=0"])("/api/compare%s ตอบ 400", async (query) =&gt; {
    expect((await request(app).get(`/api/compare${query}`)).status).toBe(400);
  });
});

describe("กรณีที่ยังไม่มีเทสต์ใน students", () =&gt; {
  it.each(["999", "abc", "99999999999"])("ไม่พบรหัส %s ตอบ 404", async (id) =&gt; {
    expect((await request(app).get(`/api/students/${id}`)).status).toBe(404);
  });

  it("PUT ต้องส่งครบทุกช่อง", async () =&gt; {
    const put = (body) =&gt; request(app).put("/api/students/4").set("Authorization", TEACHER).send(body);
    expect((await put({ score: 80 })).status).toBe(400);
    expect((await put({ name: "มานี มานะ", score: 80 })).status).toBe(200);
  });
});</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (เฉพาะบางไฟล์)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-------------------|---------|----------|---------|---------|-------------------
File               | % Stmts | % Branch | % Funcs | % Lines | Uncovered Line #s
-------------------|---------|----------|---------|---------|-------------------
All files          |   93.33 |    82.55 |   93.15 |   95.49 |
 src/routes        |   95.65 |    77.77 |   83.33 |   95.55 |
  reports.js       |     100 |      100 |     100 |     100 |
  students.js      |     100 |      100 |     100 |     100 |
 src/services      |   95.58 |    76.92 |     100 |   98.24 |
  studentStore.js  |      95 |       70 |     100 |     100 | 54-77
-------------------|---------|----------|---------|---------|-------------------</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output ของ npm test</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre> ✓ tests/api/auth.test.js (11 tests) 1446ms
 ✓ tests/api/students.test.js (15 tests) 381ms
 ✓ tests/api/reports.test.js (11 tests) 342ms
 ✓ tests/api/system.test.js (7 tests) 151ms
 ✓ tests/unit/grade.test.js (15 tests) 15ms
 ✓ tests/unit/validate.test.js (3 tests) 12ms
 ✓ tests/unit/summary.test.js (3 tests) 12ms
 Test Files  7 passed (7)
      Tests  65 passed (65)
   Duration  8.15s (import 57%, tests 39%, transform 2%, worker 2%)</pre>
</div>
                        <p>ตรวจว่าเทสต์มีความหมายจริง โดยทำโค้ดให้ผิดทีละข้อ รันเทสต์ แล้วแก้กลับ ทุกข้อต้องมีเทสต์ที่ไม่ผ่าน:</p>
<table class="grading-table" style="margin: 12px 0;"><tr style="background:#f1f5f9;"><th>ไฟล์</th><th>ทำให้ผิด</th><th>เทสต์ที่ไม่ผ่าน</th></tr><tr><td><code class="inline-code">grade.js</code></td><td>เปลี่ยน <code class="inline-code">&gt;= 80</code> เป็น <code class="inline-code">&gt; 80</code></td><td>1</td></tr><tr><td><code class="inline-code">routes/students.js</code></td><td>ลบบรรทัด <code class="inline-code">router.use(requireAuth, …)</code></td><td>11</td></tr><tr><td><code class="inline-code">studentStore.js</code></td><td>ส่ง <code class="inline-code">null</code> แทน <code class="inline-code">userId</code> ใน <code class="inline-code">score_logs</code></td><td>1</td></tr><tr><td><code class="inline-code">errorHandler.js</code></td><td>ส่ง <code class="inline-code">err.message</code> ให้ผู้ใช้เมื่อเป็น 500</td><td>1</td></tr></table>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>ตรวจช่องโหว่ ปรับ README และบันทึกงาน</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec api npm audit --omit=dev
docker run --rm -v trivy-cache:/root/.cache/ -v "${PWD}:/src:ro" aquasec/trivy fs --scanners vuln,secret --skip-dirs /src/node_modules /src</pre>
</div>
                        <p>ผลขึ้นกับวันที่สแกน เพราะมีช่องโหว่ใหม่ทุกวัน ตัวอย่างเมื่อจัดทำบทเรียน: แพ็กเกจที่ใช้จริงไม่พบช่องโหว่ ส่วน <code class="inline-code">npm audit</code> แบบรวมทุกตัวพบระดับ Moderate ใน <code class="inline-code">minimatch</code> ที่มากับ <code class="inline-code">nodemon</code> ซึ่งใช้เฉพาะตอนพัฒนา จึงรอรุ่นแก้ได้ ไม่ต้องใช้ <code class="inline-code">--force</code></p>
                        <p>Trivy หารหัสลับจาก <strong>รูปแบบที่รู้จัก</strong> เช่น กุญแจของ AWS จึงไม่เตือนค่า <code class="inline-code">JWT_SECRET</code> ที่สุ่มเอง ยังต้องตรวจ <code class="inline-code">git status</code> ด้วยตนเอง ต่อไปสแกน Image:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker run --rm -v trivy-cache:/root/.cache/ -v //var/run/docker.sock:/var/run/docker.sock aquasec/trivy image --severity HIGH,CRITICAL --ignore-unfixed postgres:18</pre>
</div>
<table class="grading-table" style="margin: 12px 0;"><tr style="background:#f1f5f9;"><th>ส่วนของ postgres:18</th><th>Image อายุ 3 สัปดาห์</th><th>Image ล่าสุด</th><th>การตัดสินใจ</th></tr><tr><td>ระบบปฏิบัติการ (Debian)</td><td>71</td><td>2</td><td><code class="inline-code">docker compose pull db</code> แล้ว <code class="inline-code">docker compose up -d</code></td></tr><tr><td><code class="inline-code">gosu</code> (โปรแกรมเล็กใน Image)</td><td>31</td><td>31</td><td>เราแก้เองไม่ได้ ใช้เพียงเปลี่ยนผู้ใช้ตอนเริ่มระบบ และไม่รับข้อมูลจากภายนอก บันทึกเหตุผลแล้วติดตามรุ่นใหม่</td></tr></table>
                        <p>ดึง Image ใหม่ข้อมูลไม่หาย เพราะอยู่ใน Volume <code class="inline-code">db_data</code> และยังเป็นรุ่นหลัก 18 เหมือนเดิม จากนั้นแก้ <code class="inline-code">version</code> เป็น <code class="inline-code">0.9.0</code> ใน <code class="inline-code">package.json</code> และ <code class="inline-code">openapi.yaml</code> แล้วเพิ่มใน README:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">README.md (เพิ่มก่อนส่วนบัญชีและสิทธิ์)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>## การทดสอบ

```powershell
docker compose exec api npm test           # รันทั้งหมด 1 ครั้ง
docker compose exec api npm run coverage   # พร้อมวัด Coverage (ต้องไม่ต่ำกว่า 80%)
```

- `tests/unit` ทดสอบฟังก์ชันย่อย ไม่ใช้ฐานข้อมูล
- `tests/api` ส่งคำขอผ่าน Express ถึง PostgreSQL จริง ในฐานข้อมูล `score_test` ซึ่งสร้างให้อัตโนมัติ และ **ถูกล้างทุกเทสต์** ไม่กระทบ `score_db`

## Log

ทุกคำตอบมี Header `X-Request-Id` ใช้ค้นบรรทัดที่เกี่ยวข้องใน `logs/app.log` (บรรทัดละ 1 JSON) ไม่บันทึก Body, Query และ Token เพราะมีข้อมูลส่วนบุคคล

## การทดสอบ

```powershell
docker compose exec api npm test           # รันทั้งหมด 1 ครั้ง
docker compose exec api npm run coverage   # พร้อมวัด Coverage (ต้องไม่ต่ำกว่า 80%)
```

- `tests/unit` ทดสอบฟังก์ชันย่อย ไม่ใช้ฐานข้อมูล
- `tests/api` ส่งคำขอผ่าน Express ถึง PostgreSQL จริง ในฐานข้อมูล `score_test` ซึ่งสร้างให้อัตโนมัติ และ **ถูกล้างทุกเทสต์** ไม่กระทบ `score_db`

## Log

ทุกคำตอบมี Header `X-Request-Id` ใช้ค้นบรรทัดที่เกี่ยวข้องใน `logs/app.log` (บรรทัดละ 1 JSON) ไม่บันทึก Body, Query และ Token เพราะมีข้อมูลส่วนบุคคล

## การทดสอบ

```powershell
docker compose exec api npm test           # รันทั้งหมด 1 ครั้ง
docker compose exec api npm run coverage   # พร้อมวัด Coverage (ต้องไม่ต่ำกว่า 80%)
```

- `tests/unit` ทดสอบฟังก์ชันย่อย ไม่ใช้ฐานข้อมูล
- `tests/api` ส่งคำขอผ่าน Express ถึง PostgreSQL จริง ในฐานข้อมูล `score_test` ซึ่งสร้างให้อัตโนมัติ และ **ถูกล้างทุกเทสต์** ไม่กระทบ `score_db`

## Log

ทุกคำตอบมี Header `X-Request-Id` ใช้ค้นบรรทัดที่เกี่ยวข้องใน `logs/app.log` (บรรทัดละ 1 JSON) ไม่บันทึก Body, Query และ Token เพราะมีข้อมูลส่วนบุคคล

## การทดสอบ

```powershell
docker compose exec api npm test           # รันทั้งหมด 1 ครั้ง
docker compose exec api npm run coverage   # พร้อมวัด Coverage (ต้องไม่ต่ำกว่า 80%)
```

- `tests/unit` ทดสอบฟังก์ชันย่อย ไม่ใช้ฐานข้อมูล
- `tests/api` ส่งคำขอผ่าน Express ถึง PostgreSQL จริง ในฐานข้อมูล `score_test` ซึ่งสร้างให้อัตโนมัติ และ **ถูกล้างทุกเทสต์** ไม่กระทบ `score_db`

## Log

ทุกคำตอบมี Header `X-Request-Id` ใช้ค้นบรรทัดที่เกี่ยวข้องใน `logs/app.log` (บรรทัดละ 1 JSON) ไม่บันทึก Body, Query และ Token เพราะมีข้อมูลส่วนบุคคล</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec api npm run lint:api
docker compose exec api npm test
git add .
git status
git commit -m "feat: add automated tests, searchable logs and database health check"
git switch main
git merge feature/tests
git push</pre>
</div>
                    </div>
                </div>

            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล (Assignment)</h3>
                <p><strong>ใบงานที่ 9: ชุดทดสอบของระบบการเข้าเรียน</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> เขียนเทสต์ให้งานจากใบงานที่ 7 และ 8 บน Branch <code class="inline-code">feature/assignment-9</code>:</p>
                <ul style="margin-left: 20px;">
                    <li>สร้าง <code class="inline-code">tests/api/attendances.test.js</code> อย่างน้อย 8 กรณี รวม 401, 403 เมื่อนักศึกษาดูข้อมูลของคนอื่น, ดูของตนเองได้ และข้อมูลซ้ำ</li>
                    <li>ทดสอบ <code class="inline-code">PUT /api/profile/password</code>: เปลี่ยนแล้วรหัสใหม่ใช้ได้ รหัสเดิมใช้ไม่ได้ และส่งรหัสเดิมผิดตอบ 400</li>
                    <li>ทำให้ <code class="inline-code">npm run coverage</code> ผ่านเกณฑ์ 80%</li>
                    <li>เลือกเทสต์ 2 กรณี ทำโค้ดให้ผิดแล้วแคปภาพที่เทสต์ไม่ผ่าน เขียนใน README ว่าเทสต์นั้นป้องกันอะไร</li>
                    <li>จำลองข้อผิดพลาด 1 ครั้ง แล้วแสดงการค้นสาเหตุจาก Log ด้วย Request ID</li>
                    <li>commit, merge, push และส่งลิงก์ GitHub พร้อมภาพผลของ <code class="inline-code">npm run coverage</code></li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• เทสต์ครบตามกรณีที่กำหนด ตรวจผลจริง ไม่ใช่แค่ Status และผ่านทั้งหมด (2 คะแนน)</li>
                    <li>• แสดงได้ว่าเทสต์ไม่ผ่านเมื่อโค้ดผิด และอธิบายได้ว่าป้องกันอะไร (1 คะแนน)</li>
                    <li>• Coverage ผ่านเกณฑ์ และรันซ้ำได้ผลเหมือนเดิม (1 คะแนน)</li>
                    <li>• ค้นสาเหตุจาก Log ได้ ไม่มีข้อมูลลับใน Log และส่งตรงเวลา (1 คะแนน)</li>
                </ul>
            </section>

            <div class="link-course-box">
                ➡️ <strong>หน่วยถัดไป:</strong> <a href="unit10.php">หน่วยที่ 10</a> หน่วยสุดท้ายจะรวมทุกอย่างเป็นเวอร์ชัน 1.0.0: สร้าง Docker Image ของ Score API ให้ GitHub รันเทสต์ชุดนี้อัตโนมัติทุกครั้งที่ push และเขียนเอกสารส่งมอบ
            </div>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/node-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/node-runner.js"); ?>"></script>
</body>

</html>
