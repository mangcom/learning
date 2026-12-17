<?php
$base_dir = "../";
$active_nav = "backend";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 5: Middleware &amp; Request Data Parsing</title>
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
            <h2>หน่วยที่ 5: Middleware &amp; Request Data Parsing</h2>
            <p>สัปดาห์ที่ 6-7 | เวลาเรียนรวม 10 ชั่วโมง (ทฤษฎี 2 ชม. ปฏิบัติ 8 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>Middleware</strong> คือฟังก์ชันที่คำขอต้องผ่านก่อนถึงเส้นทาง ใช้ทำงานที่ทุกเส้นทางต้องทำเหมือนกัน เช่น บันทึกคำขอ แปลง Body ตรวจข้อมูล จัดการ Error และอนุญาตหน้าเว็บด้วย <strong>CORS</strong></p>
                    <p>ในปฏิบัติการ <strong>Score API</strong> จะไม่มี <code class="inline-code">try/catch</code> ซ้ำในทุกเส้นทางอีก ตอบ Error เป็นรูปแบบเดียวกันทั้งหมดพร้อมรายละเอียดรายช่อง และมีหน้าเว็บจริงเรียกใช้งานจากเบราว์เซอร์</p>
                </div>
            </section>

            <div class="link-course-box">
                🔗 <strong>เรียนร่วมกับวิชาอื่นอย่างไร</strong>
                <ul style="margin: 8px 0 0 20px; line-height: 1.8;">
                    <li><strong>ถ้าเรียนพร้อม Front-End:</strong> เมื่อจบหน่วยนี้ หน้าเว็บ Next.js ที่พอร์ต 3000 เรียก Score API ได้ และ Error <code class="inline-code">{ message, errors }</code> ใช้แสดงใต้ช่องกรอกได้ตรงกับ <a href="../frontend/unit6.php">Front-End หน่วยที่ 6</a></li>
                    <li><strong>ถ้าเรียน Back-End ก่อน:</strong> ปฏิบัติการมีหน้าเว็บ HTML สำเร็จรูปให้ 1 ไฟล์ ใช้ทดลอง CORS ได้โดยไม่ต้องรู้ React</li>
                </ul>
            </div>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายลำดับการทำงานของ Middleware และหน้าที่ของ <code class="inline-code">next()</code> ได้<br>2. อธิบายการแปลง Body ตาม Content-Type และเหตุผลที่ต้องจำกัดขนาดได้<br>3. อธิบายการทำงานของ CORS และขอบเขตที่ CORS ไม่ได้ป้องกันได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. เขียน Middleware บันทึกคำขอและตรวจชนิดข้อมูลได้<br>2. ตรวจข้อมูลทุกช่องและตอบ Error รายช่องได้<br>3. รวมการจัดการ Error ไว้ที่เดียว โดยไม่เปิดเผยรายละเอียดภายในได้<br>4. ตั้งค่า CORS ให้เฉพาะหน้าเว็บที่กำหนดเรียก API ได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. ไม่ไว้ใจข้อมูลจากภายนอก ตรวจที่เซิร์ฟเวอร์ทุกครั้ง<br>2. คำนึงถึงผู้ใช้ เขียนข้อความ Error ที่นำไปแก้ไขได้</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 5</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-5-1">เรื่องที่ 5.1: Middleware และ next()</a></li>
                    <li><a href="#topic-5-2">เรื่องที่ 5.2: เขียน Middleware ใช้เอง</a></li>
                    <li><a href="#topic-5-3">เรื่องที่ 5.3: แปลง Body ของคำขอ (Parsing)</a></li>
                    <li><a href="#topic-5-4">เรื่องที่ 5.4: ตรวจข้อมูล (Validation)</a></li>
                    <li><a href="#topic-5-5">เรื่องที่ 5.5: จัดการ Error ที่เดียว</a></li>
                    <li><a href="#topic-5-6">เรื่องที่ 5.6: CORS — ให้หน้าเว็บเรียก API ได้</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: Middleware, Validation และ CORS ใน Score API (9 ขั้นตอน)</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>กล่องโค้ดที่มีปุ่ม <strong style="color:#15803d;">▶ Try it Yourself</strong> แก้ไขแล้วกดรันได้ในหน้านี้ทันที ถ้าแก้จนสับสนให้กด <strong>↺ คืนค่าเดิม</strong></p>
                <p>ช่อง <strong>📮 ส่งคำขอ</strong> ใส่ Header เองได้ เช่น <code class="inline-code">Origin: http://localhost:3000</code> เพื่อจำลองว่าเรียกจากหน้าเว็บ</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <!-- ===================== 5.1 ===================== -->
                <h4 class="topic-title" id="topic-5-1">เรื่องที่ 5.1: Middleware และ next()</h4>
                <p>
                    <strong>Middleware</strong> คือฟังก์ชันที่คำขอต้องผ่านก่อนถึงเส้นทาง เปรียบเหมือนด่านตรวจที่เรียงต่อกัน แต่ละด่านรับ <code class="inline-code">req</code>, <code class="inline-code">res</code> และ <code class="inline-code">next</code> แล้วเลือกทำอย่างใดอย่างหนึ่ง:
                </p>
                <ul style="margin-left: 20px; line-height: 1.8;">
                    <li>เรียก <code class="inline-code">next()</code> เพื่อ <strong>ส่งต่อ</strong> ให้ด่านถัดไป</li>
                    <li>เรียก <code class="inline-code">res.json()</code> เพื่อ <strong>ตอบและจบ</strong> ไม่ไปต่อ</li>
                    <li>โยน Error (หรือเรียก <code class="inline-code">next(err)</code>) เพื่อ <strong>กระโดดไปหาตัวจัดการ Error</strong> ข้ามทุกด่านที่เหลือ</li>
                </ul>
                <p>ถ้าไม่ทำเลยสักอย่าง คำขอจะ <strong>ค้าง</strong> จนผู้เรียกหมดเวลารอ และไม่มี Error ให้เห็น</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit5-pipeline.svg" alt="คำขอผ่าน requestLogger, cors, requireJson, express.json แล้วถึงเส้นทาง ถ้ามี Error จากด่านใดจะข้ามไปที่ errorHandler" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 5.1:</strong> ลำดับ Middleware ใน Score API
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>Express ทำงานตาม <strong>ลำดับที่เขียน</strong> ในตัวอย่าง โค้ดหลัง <code class="inline-code">next()</code> จะทำงานตอนขากลับ:</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — ลำดับการทำงาน</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const express = require("express");
const app = express();

app.use((req, res, next) =&gt; {
  console.log("1. ด่าน A ขาเข้า");
  next();
  console.log("5. ด่าน A ขากลับ");
});

app.use((req, res, next) =&gt; {
  console.log("2. ด่าน B ขาเข้า");
  req.startedBy = "ด่าน B";   // ฝากค่าไว้ให้ด่านถัดไปใช้
  next();
  console.log("4. ด่าน B ขากลับ");
});

app.get("/api/hello", (req, res) =&gt; {
  console.log("3. ถึงเส้นทาง");
  res.json({ startedBy: req.startedBy });
});

app.listen(4000, () =&gt; console.log("พร้อมที่พอร์ต 4000"));

// 📮 GET /api/hello</pre>
</div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> (1) ย้าย <code class="inline-code">app.get</code> ขึ้นไปบนสุด แล้วส่งคำขอ ด่าน A และ B จะไม่ทำงาน (2) ลบ <code class="inline-code">next()</code> ในด่าน B แล้วดูว่าเกิดอะไรขึ้น</div>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://expressjs.com/en/guide/using-middleware.html" target="_blank" rel="noopener">Express: Using middleware</a></div>

                <!-- ===================== 5.2 ===================== -->
                <h4 class="topic-title" id="topic-5-2">เรื่องที่ 5.2: เขียน Middleware ใช้เอง</h4>
                <p>เลือกได้ว่าจะให้ทำงานกับคำขอใดบ้าง:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="46%">เขียนแบบ</th><th>ทำงานเมื่อ</th></tr>
                    <tr><td><code class="inline-code">app.use(fn)</code></td><td>ทุกคำขอ</td></tr>
                    <tr><td><code class="inline-code">app.use("/api/admin", fn)</code></td><td>ทุกเส้นทางที่ขึ้นต้นด้วย /api/admin</td></tr>
                    <tr><td><code class="inline-code">router.use(fn)</code></td><td>ทุกเส้นทางใน Router นั้น ที่เขียน <strong>หลัง</strong> บรรทัดนี้</td></tr>
                    <tr><td><code class="inline-code">router.get("/x", fn, handler)</code></td><td>เส้นทางเดียว</td></tr>
                </table>
                <p>ถ้าต้องการตั้งค่าได้ ให้เขียน <strong>ฟังก์ชันที่คืน Middleware</strong> เช่น <code class="inline-code">requireQuery("q")</code> แพ็กเกจ <code class="inline-code">cors(...)</code> และ <code class="inline-code">express.json(...)</code> ก็ใช้รูปแบบนี้ ส่วนการบันทึกเวลาที่ใช้ ต้องรอเหตุการณ์ <code class="inline-code">finish</code> ซึ่งเกิดเมื่อตอบเสร็จ:</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — Middleware 3 แบบ</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const express = require("express");
const app = express();

// ทุกคำขอ: บันทึกหลังตอบเสร็จ จึงรู้ Status Code
app.use((req, res, next) =&gt; {
  res.on("finish", () =&gt; console.log(req.method, req.originalUrl, res.statusCode));
  next();
});

// คืน Middleware ที่ตรวจ Query ตามชื่อที่กำหนด
function requireQuery(name) {
  return (req, res, next) =&gt; {
    if (!req.query[name]) return res.status(400).json({ message: `ต้องระบุ ${name}` });
    next();
  };
}

app.get("/api/search", requireQuery("q"), (req, res) =&gt; {
  res.json({ q: req.query.q });
});

app.get("/api/health", (req, res) =&gt; res.json({ status: "ok" }));

app.listen(4000, () =&gt; console.log("พร้อมที่พอร์ต 4000"));

// 📮 GET /api/search
// 📮 GET /api/search?q=มานี
// 📮 GET /api/health</pre>
</div>

                <!-- ===================== 5.3 ===================== -->
                <h4 class="topic-title" id="topic-5-3">เรื่องที่ 5.3: แปลง Body ของคำขอ (Parsing)</h4>
                <p>Body เดินทางมาเป็นข้อความ Header <code class="inline-code">Content-Type</code> บอกว่าเป็นรูปแบบใด Express มี Middleware แปลงให้ <strong>เฉพาะชนิดที่ตรงกัน</strong> ถ้าไม่ตรงจะข้ามไป และ <code class="inline-code">req.body</code> เป็น <code class="inline-code">undefined</code>:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="30%">Middleware</th><th>Content-Type</th><th>มาจาก</th></tr>
                    <tr><td><code class="inline-code">express.json()</code></td><td><code class="inline-code">application/json</code></td><td><code class="inline-code">fetch</code>, แอปมือถือ, Postman</td></tr>
                    <tr><td><code class="inline-code">express.urlencoded()</code></td><td><code class="inline-code">application/x-www-form-urlencoded</code></td><td>ฟอร์ม HTML แบบธรรมดา ค่าที่ได้เป็นข้อความทั้งหมด</td></tr>
                    <tr><td>แพ็กเกจ <code class="inline-code">multer</code></td><td><code class="inline-code">multipart/form-data</code></td><td>ฟอร์มที่แนบไฟล์</td></tr>
                </table>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — ชนิดและขนาดของ Body</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const express = require("express");
const app = express();

app.use(express.json({ limit: "50b" }));   // จำกัด 50 ไบต์เพื่อทดลอง ค่าเริ่มต้นคือ 100kb
app.use(express.urlencoded());

app.post("/api/echo", (req, res) =&gt; {
  res.json({ type: typeof req.body, score: typeof req.body?.score, body: req.body ?? null });
});

app.listen(4000, () =&gt; console.log("พร้อมที่พอร์ต 4000"));

// 📮 POST /api/echo {"score":85}
// 📮 POST /api/echo score=85 [Content-Type: application/x-www-form-urlencoded]
// 📮 POST /api/echo {"score":85} [Content-Type: text/plain]
// 📮 POST /api/echo {"score":
// 📮 POST /api/echo {"name":"ข้อความยาวเกินห้าสิบไบต์แน่นอน"}</pre>
</div>
                <p>สังเกตคำขอที่ 2 ค่า <code class="inline-code">score</code> เป็น <code class="inline-code">string</code> ส่วนคำขอที่ 3 ได้ <code class="inline-code">undefined</code> ทั้งที่เนื้อหาเหมือนคำขอแรก สองคำขอสุดท้าย Express ปฏิเสธให้เอง (400 และ 413) การ <strong>จำกัดขนาด</strong> ป้องกันผู้ไม่หวังดีส่งข้อมูลขนาดใหญ่มาจนหน่วยความจำเต็ม</p>

                <!-- ===================== 5.4 ===================== -->
                <h4 class="topic-title" id="topic-5-4">เรื่องที่ 5.4: ตรวจข้อมูล (Validation)</h4>
                <p>
                    JSON ที่ถูกรูปแบบยังอาจมี <strong>ข้อมูลที่ผิด</strong> เช่น คะแนน 999 และแม้หน้าเว็บตรวจแล้ว เซิร์ฟเวอร์ก็ <strong>ต้องตรวจซ้ำเสมอ</strong> เพราะใครก็ส่งคำขอตรงมาด้วย Postman ได้ การตรวจในหน้าเว็บช่วยให้ใช้สะดวก การตรวจที่เซิร์ฟเวอร์ช่วยให้ปลอดภัย
                </p>
                <ul style="margin-left: 20px; line-height: 1.8;">
                    <li>ตรวจ <strong>ทุกช่องแล้วบอกทีเดียว</strong> ผู้ใช้จะได้ไม่ต้องแก้ทีละข้อ</li>
                    <li>ตรวจ <strong>ชนิดข้อมูลก่อน</strong> แล้วจึงตรวจค่า</li>
                    <li>เก็บ <strong>เฉพาะช่องที่อนุญาต</strong> ช่องแปลกปลอมอย่าง <code class="inline-code">role</code> ถูกทิ้ง</li>
                </ul>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — แยกกฎออกจากตัวตรวจ</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// กฎ: คืนข้อความเมื่อผิด คืน undefined เมื่อถูก
const studentRules = {
  name: (value) =&gt; {
    if (typeof value !== "string" || value.trim() === "") return "กรุณากรอกชื่อ";
  },
  score: (value) =&gt; {
    if (!Number.isInteger(value) || value &lt; 0 || value &gt; 100) return "คะแนนต้องเป็นจำนวนเต็ม 0–100";
  },
};

function validate(rules, data) {
  const errors = {};
  const values = {};
  for (const [field, check] of Object.entries(rules)) {
    const message = check(data?.[field]);
    if (message) errors[field] = message;
    else values[field] = data[field];
  }
  return { ok: Object.keys(errors).length === 0, errors, values };
}

console.log(validate(studentRules, { name: "มานี", score: 75, role: "teacher" }));
console.log(validate(studentRules, { name: "  ", score: "75" }));
console.log(validate(studentRules, undefined));</pre>
</div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> เพิ่มกฎ <code class="inline-code">email</code> ที่ต้องมีเครื่องหมาย <code class="inline-code">@</code> โดยไม่แก้ฟังก์ชัน <code class="inline-code">validate</code></div>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://cheatsheetseries.owasp.org/cheatsheets/Input_Validation_Cheat_Sheet.html" target="_blank" rel="noopener">OWASP: Input Validation Cheat Sheet</a></div>

                <!-- ===================== 5.5 ===================== -->
                <h4 class="topic-title" id="topic-5-5">เรื่องที่ 5.5: จัดการ Error ที่เดียว</h4>
                <p>
                    Middleware ที่มีพารามิเตอร์ <strong>ครบ 4 ตัว</strong> <code class="inline-code">(err, req, res, next)</code> คือตัวจัดการ Error ต้องอยู่ <strong>ท้ายสุด</strong> Express 5 ส่ง Error จาก Handler แบบ async มาให้ด้วย เส้นทางจึงไม่ต้องมี <code class="inline-code">try/catch</code> อีก แบ่ง Error เป็น 2 กลุ่ม:
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="22%">กลุ่ม</th><th>ตัวอย่าง</th><th>ตอบผู้ใช้</th><th>Log</th></tr>
                    <tr><td><strong>คาดไว้</strong> (4xx)</td><td>ข้อมูลผิด ไม่พบรายการ</td><td>บอกสาเหตุชัดเจน</td><td>ไม่ต้องเก็บรายละเอียด</td></tr>
                    <tr><td><strong>ไม่คาดไว้</strong> (500)</td><td>ไฟล์หาย ฐานข้อมูลล่ม โค้ดผิด</td><td>ข้อความกลาง ๆ เท่านั้น</td><td>เก็บครบทั้ง Stack</td></tr>
                </table>
                <p>รายละเอียดของ Error 500 เช่น ชื่อไฟล์และคำสั่ง SQL ช่วยผู้โจมตีได้มาก จึงห้ามส่งให้ผู้ใช้</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — ตัวจัดการ Error ส่วนกลาง</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const express = require("express");
const app = express();
app.use(express.json());

class HttpError extends Error {
  constructor(status, message) {
    super(message);
    this.status = status;
  }
}

app.get("/api/students/:id", async (req, res) =&gt; {
  if (req.params.id === "99") throw new HttpError(404, "ไม่พบนักศึกษารหัส 99");
  if (req.params.id === "0") throw new Error("connect failed: db-password=1234");   // ความลับหลุดมาใน Error
  res.json({ id: Number(req.params.id) });
});

app.post("/api/students", (req, res) =&gt; res.status(201).json(req.body));

app.use((req, res, next) =&gt; next(new HttpError(404, `ไม่พบเส้นทาง ${req.method} ${req.path}`)));

app.use((err, req, res, next) =&gt; {
  if (err instanceof HttpError) return res.status(err.status).json({ message: err.message });
  if (err.type === "entity.parse.failed") return res.status(400).json({ message: "รูปแบบ JSON ไม่ถูกต้อง" });
  console.error("บันทึกไว้ดูเอง:", err.message);
  res.status(500).json({ message: "เกิดข้อผิดพลาดที่เซิร์ฟเวอร์" });
});

app.listen(4000, () =&gt; console.log("พร้อมที่พอร์ต 4000"));

// 📮 GET /api/students/4
// 📮 GET /api/students/99
// 📮 GET /api/students/0
// 📮 POST /api/students {"name":
// 📮 GET /api/nothing</pre>
</div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> ลบ <code class="inline-code">, next</code> ออกจากตัวจัดการ Error ให้เหลือ 3 ตัว แล้วส่งคำขอ <code class="inline-code">GET /api/students/0</code> อ่านว่าผู้ใช้เห็นอะไร</div>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://expressjs.com/en/guide/error-handling.html" target="_blank" rel="noopener">Express: Error handling</a></div>

                <!-- ===================== 5.6 ===================== -->
                <h4 class="topic-title" id="topic-5-6">เรื่องที่ 5.6: CORS — ให้หน้าเว็บเรียก API ได้</h4>
                <p>
                    <strong>Origin</strong> คือ โปรโตคอล + ชื่อเครื่อง + พอร์ต เบราว์เซอร์ไม่ยอมให้หน้าเว็บจาก Origin หนึ่งอ่านคำตอบจากอีก Origin จนกว่าเซิร์ฟเวอร์จะอนุญาตด้วย Header <code class="inline-code">Access-Control-Allow-Origin</code> กลไกนี้เรียกว่า <strong>CORS</strong> <code class="inline-code">http://localhost:3000</code> กับ <code class="inline-code">http://localhost:4000</code> ต่างพอร์ต จึงถือว่าคนละ Origin
                </p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit5-cors.svg" alt="เบราว์เซอร์ส่ง OPTIONS ถามก่อน เซิร์ฟเวอร์ตอบว่าอนุญาต จึงส่ง POST จริง และเบราว์เซอร์ยอมให้หน้าเว็บอ่านคำตอบ" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 5.2:</strong> การถามก่อนส่ง (Preflight)
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>คำขอที่เปลี่ยนข้อมูลด้วย JSON เบราว์เซอร์จะส่ง <code class="inline-code">OPTIONS</code> มา <strong>ถามก่อน</strong> เรียกว่า <strong>Preflight</strong> แพ็กเกจ <code class="inline-code">cors</code> ตอบให้ทั้งหมด:</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — อนุญาตเฉพาะเว็บของเรา</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const express = require("express");
const cors = require("cors");
const app = express();

app.use(cors({ origin: ["http://localhost:3000"] }));
app.use(express.json());

app.get("/api/students", (req, res) =&gt; {
  console.log("เซิร์ฟเวอร์ทำงาน ผู้เรียก:", req.headers.origin ?? "ไม่ใช่เบราว์เซอร์");
  res.json([{ id: 4, name: "มานี มีนา" }]);
});

app.listen(4000, () =&gt; console.log("พร้อมที่พอร์ต 4000"));

// 📮 GET /api/students [Origin: http://localhost:3000]
// 📮 GET /api/students [Origin: http://other.example]
// 📮 GET /api/students
// 📮 OPTIONS /api/students [Origin: http://localhost:3000]</pre>
</div>
                <p>ดูส่วน Header ของแต่ละคำตอบ คำขอที่ 2 ไม่มี <code class="inline-code">Access-Control-Allow-Origin</code> เบราว์เซอร์จริงจะปิดกั้น แต่สังเกตว่า <strong>เซิร์ฟเวอร์ยังทำงานและตอบไปแล้ว</strong></p>
                <ul style="margin-left: 20px; line-height: 1.8;">
                    <li>CORS <strong>ไม่ใช่ระบบป้องกันการเข้าถึง API</strong> Postman และโปรแกรมอื่นเรียกได้ตามปกติ การป้องกันจริงคือการเข้าสู่ระบบใน <a href="unit8.php">หน่วยที่ 8</a></li>
                    <li>อย่าใช้ <code class="inline-code">cors()</code> แบบไม่ระบุ <code class="inline-code">origin</code> บนเซิร์ฟเวอร์จริง เพราะอนุญาตทุกเว็บไซต์</li>
                    <li>วาง <code class="inline-code">cors</code> ไว้ <strong>ก่อน</strong> <code class="inline-code">express.json()</code> ไม่เช่นนั้นเมื่อ JSON ผิด หน้าเว็บจะเห็นเป็น Error ของ CORS แทนสาเหตุจริง</li>
                </ul>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://developer.mozilla.org/en-US/docs/Web/HTTP/Guides/CORS" target="_blank" rel="noopener">MDN: Cross-Origin Resource Sharing (CORS)</a></div>

                <div class="link-course-box">
                    🔷 <strong>เทียบกับ TypeScript (อ่านเสริม ไม่มีคะแนน)</strong>
                    <p>Type ของ TypeScript หายไปเมื่อรัน จึงตรวจข้อมูลจากผู้ใช้ไม่ได้ โปรเจกต์ TypeScript มักใช้แพ็กเกจ <strong>Zod</strong> ซึ่งเขียนกฎครั้งเดียว ได้ทั้งตัวตรวจตอนรันและ Type:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">TypeScript — ตรวจด้วย Zod (เทียบเท่านั้น)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import { z } from "zod";

const StudentInput = z.object({
  name: z.string().trim().min(1, "กรุณากรอกชื่อ").max(100, "ชื่อต้องไม่เกิน 100 ตัวอักษร"),
  score: z.number("คะแนนต้องเป็นตัวเลข").int("คะแนนต้องเป็นจำนวนเต็ม").min(0).max(100),
});

type StudentInput = z.infer&lt;typeof StudentInput&gt;;   // { name: string; score: number }

const result = StudentInput.safeParse({ name: " ", score: "88", role: "teacher" });
if (!result.success) console.log(z.flattenError(result.error).fieldErrors);
// { name: [ 'กรุณากรอกชื่อ' ], score: [ 'คะแนนต้องเป็นตัวเลข' ] }</pre>
</div>
                    <p>Zod ใช้กับ JavaScript ได้เช่นกัน วิชานี้เขียนตัวตรวจเองก่อน เพื่อให้เข้าใจว่าแพ็กเกจเหล่านี้ทำอะไรให้</p>
                </div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ตัวอย่างการปฏิบัติการทีละขั้นตอน (Step-by-Step Walkthrough)</h3>
                <p>ทำต่อจากโปรเจกต์ <strong>score-api</strong> ของหน่วยที่ 4 แบ่งเป็น 2 สัปดาห์: <strong>สัปดาห์ที่ 6</strong> ทำขั้นตอนที่ 1–6 (เขียน Middleware ตรวจข้อมูล และต่อเข้ากับ app.js) <strong>สัปดาห์ที่ 7</strong> ทำขั้นตอนที่ 7–9 (หน้าเว็บ ทดสอบ CORS และ Error) และใบงาน</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">โครงสร้างไฟล์</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>score-api/
├── .env, .env.example         ← แก้: เพิ่ม CORS_ORIGIN
├── docker-compose.yml         ← แก้: เพิ่ม Service web
├── web/index.html             ← ใหม่: หน้าเว็บทดสอบ CORS
└── src/
    ├── app.js                 ← แก้: ต่อ Middleware ทั้งหมด
    ├── config.js              ← แก้: อ่าน CORS_ORIGIN
    ├── middleware/
    │   ├── requestLogger.js   ← ใหม่: บันทึกทุกคำขอ
    │   ├── requireJson.js     ← ใหม่: รับเฉพาะ JSON
    │   └── errorHandler.js    ← ใหม่: notFound และ errorHandler
    ├── lib/errors.js          ← แก้: HttpError มีรายละเอียดรายช่อง
    ├── lib/logger.js          ← แก้: เขียนทีละบรรทัด
    ├── lib/validate.js        ← ใหม่: กฎและตัวตรวจข้อมูล
    ├── routes/*.js            ← แก้: ไม่มี try/catch
    ├── scripts/add-student.js ← แก้: แสดงรายละเอียด Error
    └── services/studentStore.js ← แก้: ใช้ validate</pre>
</div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>แตก Branch และติดตั้ง cors</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch main
git switch -c feature/middleware
mkdir src/middleware, web
docker compose up -d
docker compose exec api npm install cors</pre>
</div>
                        <p>ติดตั้งผ่าน <code class="inline-code">docker compose exec</code> เพราะ <code class="inline-code">node_modules</code> อยู่ในคอนเทนเนอร์ ไฟล์ <code class="inline-code">package.json</code> ในเครื่องเราจะมี <code class="inline-code">cors</code> เพิ่มใน <code class="inline-code">dependencies</code></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>บันทึกทุกคำขอ</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/middleware/requestLogger.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const logger = require("../lib/logger");

// บันทึกทุกคำขอหลังตอบเสร็จ เพราะตอนเริ่มยังไม่รู้ Status Code
function requestLogger(req, res, next) {
  const start = Date.now();
  res.on("finish", () =&gt; {
    const path = req.originalUrl.split("?")[0];   // ไม่เก็บ Query เพราะอาจมีข้อมูลส่วนบุคคล
    logger.info(`${req.method} ${path} ${res.statusCode} ${Date.now() - start} ms`);
  });
  next();
}

module.exports = requestLogger;</pre>
</div>
                        <p>ตอนนี้ทุกคำขอเขียน Log หลายคำขอพร้อมกันจึงเขียนไฟล์เดียวกันพร้อมกัน ระหว่างทดสอบปฏิบัติการนี้พบว่าบรรทัดของ Error <strong>ถูกเขียนทับจนขาดหาย</strong> จึงต้องเข้าคิวแบบเดียวกับหน่วยที่ 3:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/lib/logger.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const fs = require("node:fs/promises");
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
};</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>จัดการ Error ที่เดียว</strong>
                        <p>แก้ <code class="inline-code">HttpError</code> ให้เก็บรายละเอียดรายช่องได้ และลบ <code class="inline-code">sendError</code> ออก:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/lib/errors.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// Error ที่บอก Status Code มาด้วย ส่วน errors คือรายละเอียดรายช่อง (ถ้ามี)
class HttpError extends Error {
  constructor(status, message, errors) {
    super(message);
    this.name = "HttpError";
    this.status = status;
    this.errors = errors;
  }
}

module.exports = { HttpError };</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/middleware/errorHandler.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const { HttpError } = require("../lib/errors");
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

module.exports = { notFound, errorHandler };</pre>
</div>
                        <p>เมื่อ <code class="inline-code">errors</code> เป็น <code class="inline-code">undefined</code> <code class="inline-code">res.json()</code> จะไม่ส่งคีย์นั้นออกไป</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>ลบ try/catch ออกจากเส้นทาง</strong>
                        <p>เทียบกับหน่วยที่ 4 ไฟล์นี้สั้นลงราวหนึ่งในสาม และอ่านออกทันทีว่าแต่ละเส้นทางทำอะไร:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/routes/students.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const express = require("express");
const store = require("../services/studentStore");
const { topStudents } = require("../lib/summary");
const { parseId, parseNumber } = require("../lib/params");

const router = express.Router();

// GET /api/students?q=มานี&amp;minScore=60
router.get("/", async (req, res) =&gt; {
  const minScore = parseNumber("minScore", req.query.minScore, 0);
  const q = String(req.query.q ?? "").trim();
  res.json(await store.findAll({ minScore, q }));
});

// GET /api/students/top?limit=3 ต้องอยู่ก่อน /:id
router.get("/top", async (req, res) =&gt; {
  const limit = parseNumber("limit", req.query.limit, 3);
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

module.exports = router;</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>ตรวจข้อมูลทุกช่อง</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/lib/validate.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const { HttpError } = require("./errors");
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

module.exports = { studentRules, validate };</pre>
</div>
                        <p>ใน <code class="inline-code">studentStore.js</code> ลบฟังก์ชัน <code class="inline-code">check</code> เปลี่ยนบรรทัด <code class="inline-code">require</code> ของ <code class="inline-code">isValidScore</code> และแก้ 2 ฟังก์ชัน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/services/studentStore.js (เฉพาะส่วนที่แก้)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const { studentRules, validate } = require("../lib/validate");   // แทนบรรทัด isValidScore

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
}</pre>
</div>
                        <p>ตรวจใน Service ไม่ใช่ใน Router เพราะสคริปต์ <code class="inline-code">npm run add</code> ก็บันทึกข้อมูลผ่าน Service เดียวกัน กฎจึงใช้กับทุกทางเข้า แก้สคริปต์ให้แสดงรายละเอียดด้วย:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/scripts/add-student.js (ใน catch)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>  console.error(err.message, err.errors ?? "");</pre>
</div>
                        <p>ระหว่างขั้นตอนที่ 3–5 nodemon อาจแจ้ง Error เพราะแก้ยังไม่ครบ จะกลับมาทำงานเมื่อจบขั้นตอนที่ 6</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>ตั้งค่า CORS และต่อ Middleware ใน app.js</strong>
                        <p>เพิ่มใน <code class="inline-code">.env</code> และ <code class="inline-code">.env.example</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.env</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># เว็บที่เรียก API จากเบราว์เซอร์ได้ ถ้ามีหลายเว็บให้คั่นด้วยจุลภาค
CORS_ORIGIN=http://localhost:3000</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/config.js (ใน const config)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const config = {
  port,
  dataFile: path.resolve(ROOT, required("DATA_FILE")),
  logFile: path.resolve(ROOT, required("LOG_FILE")),
  corsOrigins: required("CORS_ORIGIN").split(",").map((origin) =&gt; origin.trim()),
};</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/app.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const express = require("express");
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
app.use(cors({ origin: config.corsOrigins }));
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

module.exports = app;</pre>
</div>
                        <p><strong>ลำดับมีความหมาย:</strong> <code class="inline-code">requestLogger</code> อยู่บนสุดจึงเห็นทุกคำขอรวมทั้งที่ถูกปฏิเสธ <code class="inline-code">cors</code> อยู่ก่อนตัวที่อาจโยน Error หน้าเว็บจึงอ่านข้อความ Error ได้</p>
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
const { parseId, parseNumber } = require("../lib/params");

const router = express.Router();

// GET /api/students?q=มานี&amp;minScore=60
router.get("/", async (req, res) =&gt; {
  const minScore = parseNumber("minScore", req.query.minScore, 0);
  const q = String(req.query.q ?? "").trim();
  res.json(await store.findAll({ minScore, q }));
});

// GET /api/students/top?limit=3 ต้องอยู่ก่อน /:id
router.get("/top", async (req, res) =&gt; {
  const limit = parseNumber("limit", req.query.limit, 3);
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
app.use(cors({ origin: config.corsOrigins }));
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

// 📮 GET /api/students [Origin: http://localhost:3000]
// 📮 OPTIONS /api/students [Origin: http://localhost:3000]
// 📮 POST /api/students {"name":"แก้ว ขยันเรียน","score":88,"role":"teacher"}
// 📮 POST /api/students {"name":" ","score":101}
// 📮 POST /api/students {"name":
// 📮 POST /api/students สวัสดี [Content-Type: text/plain]
// 📮 PATCH /api/students/7 {"score":-1}
// 📮 GET /api/students/99
// 📮 GET /api/students?minScore=abc
// 📮 GET /api/nothing</pre>
</div>
                        <p>จบสัปดาห์ที่ 6: สั่ง <code class="inline-code">docker compose up -d</code> ให้อ่าน <code class="inline-code">.env</code> ใหม่ ตรวจว่า <code class="inline-code">GET /api/students</code> ทำงาน แล้วสั่ง <code class="inline-code">git add .</code> และ <code class="inline-code">git commit -m 'feat: add middleware and validation'</code></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>เพิ่มหน้าเว็บทดสอบ</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">web/index.html</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>&lt;!DOCTYPE html&gt;
&lt;html lang="th"&gt;
&lt;head&gt;
  &lt;meta charset="utf-8"&gt;
  &lt;meta name="viewport" content="width=device-width, initial-scale=1"&gt;
  &lt;title&gt;ทดสอบ Score API&lt;/title&gt;
  &lt;style&gt;
    body { font-family: sans-serif; max-width: 640px; margin: 32px auto; padding: 0 16px; line-height: 1.7; }
    input, button { font: inherit; padding: 6px 10px; }
    #message { font-weight: bold; }
  &lt;/style&gt;
&lt;/head&gt;
&lt;body&gt;
  &lt;h1&gt;รายชื่อนักศึกษา&lt;/h1&gt;
  &lt;form id="form"&gt;
    &lt;input name="name" placeholder="ชื่อ นามสกุล" aria-label="ชื่อ"&gt;
    &lt;input name="score" type="number" placeholder="คะแนน" aria-label="คะแนน"&gt;
    &lt;button&gt;เพิ่ม&lt;/button&gt;
  &lt;/form&gt;
  &lt;p id="message" role="status"&gt;&lt;/p&gt;
  &lt;ul id="list"&gt;&lt;/ul&gt;

  &lt;script&gt;
    const API = "http://localhost:4000";
    const message = document.querySelector("#message");

    async function load() {
      const res = await fetch(API + "/api/students");
      const students = await res.json();
      const items = students.map(({ id, name, score }) =&gt; {
        const li = document.createElement("li");
        li.textContent = `${id}. ${name} — ${score} คะแนน`;   // textContent ปลอดภัยกว่า innerHTML
        return li;
      });
      document.querySelector("#list").replaceChildren(...items);
    }

    document.querySelector("#form").addEventListener("submit", async (event) =&gt; {
      event.preventDefault();
      const form = event.target;
      const res = await fetch(API + "/api/students", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ name: form.elements.name.value, score: form.elements.score.valueAsNumber }),
      });
      const data = await res.json();
      message.textContent = res.ok ? `เพิ่ม ${data.name} แล้ว` : Object.values(data.errors ?? {}).join(" / ") || data.message;
      if (res.ok) { form.reset(); load(); }
    });

    load().catch(() =&gt; { message.textContent = "เรียก API ไม่ได้ กด F12 ดูสาเหตุใน Console"; });
  &lt;/script&gt;
&lt;/body&gt;
&lt;/html&gt;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">docker-compose.yml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>services:
  api:
    image: node:22-alpine
    container_name: score-api
    working_dir: /app
    command: sh -c "npm install &amp;&amp; npm run dev"
    env_file: .env
    ports:
      - "4000:4000"
    volumes:
      - .:/app
      - node_modules:/app/node_modules

  # หน้าเว็บสำหรับทดสอบ CORS (ปิดส่วนนี้ได้เมื่อใช้หน้าเว็บ Next.js ที่พอร์ต 3000)
  web:
    image: nginx:alpine
    ports:
      - "3000:80"
    volumes:
      - ./web:/usr/share/nginx/html:ro

volumes:
  node_modules:</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose up -d</pre>
</div>
                        <p>เปิด <code class="inline-code">http://localhost:3000</code> ต้องเห็นรายชื่อ 6 คน ลองกดเพิ่มโดยไม่กรอกอะไร ต้องเห็นข้อความของทั้งสองช่อง แล้วเพิ่มคนที่ถูกต้อง รายชื่อต้องเป็น 7 คน</p>
                        <p>ถ้าเรียนวิชา Front-End พร้อมกันและเปิด Next.js ที่พอร์ต 3000 อยู่ ให้หยุดตัวนั้นก่อน เพราะพอร์ตซ้ำกัน</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>พิสูจน์ CORS และทดสอบ Error</strong>
                        <p><strong>8.1 ถูกปิดกั้น:</strong> เปิด <code class="inline-code">http://127.0.0.1:3000</code> ซึ่งเป็นไฟล์เดียวกันแต่ <strong>คนละ Origin</strong> รายชื่อจะไม่ขึ้น กด F12 เปิดแท็บ Console จะเห็นข้อความลักษณะนี้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Console</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Access to fetch at 'http://localhost:4000/api/students' from origin 'http://127.0.0.1:3000'
has been blocked by CORS policy: ...</pre>
</div>
                        <p>ส่วนท้ายข้อความอาจต่างกัน เช่น ไม่มี Header หรือมีค่าที่ไม่ตรง (เมื่อเบราว์เซอร์ใช้คำตอบเก่าที่จำไว้) แต่สาเหตุเดียวกัน</p>
                        <p><strong>8.2 ดู Log:</strong> <code class="inline-code">Get-Content logs/app.log -Encoding utf8 -Tail 8</code></p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>[INFO] GET /api/students 200 7 ms
[INFO] OPTIONS /api/students 204 1 ms
[INFO] POST /api/students 400 17 ms
[INFO] POST /api/students 201 12 ms
[INFO] GET /api/students 200 4 ms
[INFO] GET /api/students 304 6 ms</pre>
</div>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><code class="inline-code">OPTIONS</code> คือ Preflight ที่เบราว์เซอร์ส่งเองก่อน <code class="inline-code">POST</code></li>
                            <li>บรรทัดสุดท้ายมาจาก <code class="inline-code">127.0.0.1</code> แสดงว่าคำขอที่ถูกปิดกั้น <strong>ยังถึงเซิร์ฟเวอร์</strong> เบราว์เซอร์เพียงไม่ให้หน้าเว็บอ่านผล (<code class="inline-code">304</code> คือข้อมูลไม่เปลี่ยนจากที่เบราว์เซอร์จำไว้)</li>
                        </ul>
                        <p><strong>8.3 ทดสอบด้วย Postman:</strong></p>
<table class="grading-table" style="margin: 12px 0;"><tr style="background:#f1f5f9;"><th>คำขอ</th><th>Body</th><th>ต้องได้</th></tr><tr><td><code class="inline-code">POST /api/students</code></td><td><code class="inline-code">{"name":" ","score":101}</code></td><td>400 มี <code class="inline-code">errors</code> ทั้ง <code class="inline-code">name</code> และ <code class="inline-code">score</code></td></tr><tr><td><code class="inline-code">POST /api/students</code></td><td><code class="inline-code">{"name":"แก้ว","score":"88"}</code></td><td>400 เพราะคะแนนเป็นข้อความ</td></tr><tr><td><code class="inline-code">POST /api/students</code></td><td><code class="inline-code">{"name":</code></td><td>400 <code class="inline-code">รูปแบบ JSON ไม่ถูกต้อง</code></td></tr><tr><td><code class="inline-code">POST /api/students</code></td><td>เลือกชนิดเป็น Text</td><td>415 <code class="inline-code">ต้องส่ง Body เป็น application/json</code></td></tr><tr><td><code class="inline-code">PATCH /api/students/4</code></td><td><code class="inline-code">{"score":-1}</code></td><td>400 มี <code class="inline-code">errors.score</code> และข้อมูลเดิมไม่เปลี่ยน</td></tr><tr><td><code class="inline-code">GET /api/students/99</code></td><td>ไม่ส่ง</td><td>404 เป็น JSON</td></tr><tr><td><code class="inline-code">GET /nope</code></td><td>ไม่ส่ง</td><td>404 <code class="inline-code">ไม่พบเส้นทาง GET /nope</code></td></tr></table>
                        <p><strong>8.4 Error ที่ไม่คาดไว้:</strong> เปลี่ยนชื่อ <code class="inline-code">data/students.json</code> ชั่วคราว แล้วเรียก <code class="inline-code">GET /api/students</code> ผู้ใช้ต้องได้ 500 <code class="inline-code">เกิดข้อผิดพลาดที่เซิร์ฟเวอร์</code> เท่านั้น ส่วน <code class="inline-code">ENOENT</code> และชื่อไฟล์อยู่ใน Log จากนั้นเปลี่ยนชื่อกลับ</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">Cannot find module 'cors'</code></strong> — ติดตั้งในเครื่องแทนในคอนเทนเนอร์ ให้ใช้คำสั่งในขั้นตอนที่ 1</li>
                                <li><strong><code class="inline-code">ไม่ได้กำหนด CORS_ORIGIN</code></strong> — ยังไม่เพิ่มใน <code class="inline-code">.env</code> หรือเพิ่มแล้วแต่ยังไม่สั่ง <code class="inline-code">docker compose up -d</code></li>
                                <li><strong>หน้าเว็บที่ <code class="inline-code">localhost:3000</code> ก็ถูกปิดกั้น</strong> — <code class="inline-code">CORS_ORIGIN</code> มีเครื่องหมาย <code class="inline-code">/</code> ปิดท้าย หรือใช้ <code class="inline-code">https</code> Origin ต้องตรงทุกตัวอักษร</li>
                                <li><strong>Error ยังเป็นหน้า HTML</strong> — <code class="inline-code">errorHandler</code> มีพารามิเตอร์ไม่ครบ 4 ตัว หรืออยู่ก่อนเส้นทาง</li>
                                <li><strong><code class="inline-code">port is already allocated</code></strong> — มีโปรแกรมอื่นใช้พอร์ต 3000 เช่น หน้าเว็บของวิชา Front-End</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 9</div>
                    <div class="step-detail">
                        <strong>ปรับ README และบันทึกงาน</strong>
                        <p>แก้ <code class="inline-code">version</code> เป็น <code class="inline-code">0.5.0</code> เพิ่ม <code class="inline-code">CORS_ORIGIN</code> ในตารางค่าตั้งค่า และเพิ่มรูปแบบ Error:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">README.md (ส่วนรูปแบบ Error)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>### รูปแบบ Error

```json
{ "message": "ข้อมูลไม่ถูกต้อง", "errors": { "score": "คะแนนต้องเป็นจำนวนเต็ม 0–100" } }
```

| Status | เมื่อไร |
|---|---|
| 400 | ข้อมูลไม่ถูกต้อง (มี `errors` รายช่อง) หรือ JSON ผิดรูปแบบ |
| 404 | ไม่พบนักศึกษา หรือไม่พบเส้นทาง |
| 413 | Body ใหญ่เกิน 10 KB |
| 415 | Body ไม่ใช่ application/json |
| 500 | ข้อผิดพลาดที่เซิร์ฟเวอร์ ดูรายละเอียดใน Log |</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git restore data/students.json
git add .
git status
git commit -m "feat: add CORS test page and error docs"
git switch main
git merge feature/middleware
git push</pre>
</div>
                        <p><code class="inline-code">git restore</code> คืนข้อมูลตัวอย่างและ <strong>กู้คืนไม่ได้</strong> ถ้าต้องการเก็บคนที่เพิ่มไว้ ให้ข้ามบรรทัดนี้</p>
                    </div>
                </div>

            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล (Assignment)</h3>
                <p><strong>ใบงานที่ 5: ตรวจข้อมูลรายวิชา และจำกัดจำนวนคำขอ</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> ทำงานบน Branch ใหม่ชื่อ <code class="inline-code">feature/assignment-5</code> แล้ว:</p>
                <ul style="margin-left: 20px;">
                    <li>ปรับ <code class="inline-code">/api/courses</code> จากใบงานที่ 4 ให้ไม่มี <code class="inline-code">try/catch</code> และใช้ <code class="inline-code">validate(courseRules, ...)</code> กฎคือ <code class="inline-code">code</code> ต้องเป็นตัวเลข 5 หลัก ขีด แล้วตัวเลข 4 หลัก, <code class="inline-code">name</code> ไม่ว่างและไม่เกิน 150 ตัวอักษร, <code class="inline-code">credit</code> เป็นจำนวนเต็ม 1–6</li>
                    <li>เขียน <code class="inline-code">src/middleware/rateLimit.js</code> เป็นฟังก์ชันที่คืน Middleware เรียกแบบ <code class="inline-code">rateLimit({ max: 10, windowMs: 60000 })</code> นับคำขอตาม <code class="inline-code">req.ip</code> ด้วย <code class="inline-code">Map</code> เกินแล้วตอบ <strong>429</strong> พร้อม Header <code class="inline-code">Retry-After</code></li>
                    <li>ใช้ <code class="inline-code">rateLimit</code> กับ <code class="inline-code">POST /api/students</code> เท่านั้น คำขอ GET ต้องไม่ถูกจำกัด และ Error ต้องมีรูปแบบเดียวกับที่อื่น</li>
                    <li>อัปเดต README, commit, merge, push และส่งลิงก์ GitHub พร้อมภาพหน้าจอ 4 ภาพ: 400 ที่มี errors มากกว่า 1 ช่อง, 429, Console ที่ถูก CORS ปิดกั้น และ Log ที่มี OPTIONS</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• กฎตรวจรายวิชาถูกต้อง และบอกทุกช่องที่ผิดในครั้งเดียว (1 คะแนน)</li>
                    <li>• rateLimit นับและคืนสิทธิ์เมื่อครบเวลาได้ถูกต้อง (1 คะแนน)</li>
                    <li>• วาง Middleware ถูกลำดับและถูกขอบเขต Error รูปแบบเดียวกันทั้งระบบ (1 คะแนน)</li>
                    <li>• README ประวัติ Commit และภาพหน้าจอครบ ส่งตรงเวลา (1 คะแนน)</li>
                    <li>• อธิบายได้ว่า CORS ป้องกันอะไร และไม่ป้องกันอะไร (1 คะแนน)</li>
                </ul>
            </section>

            <div class="link-course-box">
                ➡️ <strong>หน่วยถัดไป:</strong> <a href="unit6.php">หน่วยที่ 6: RESTful API Design Best Practices &amp; Documentation</a> ออกแบบ API ก่อนเขียนโค้ด และจัดทำเอกสารที่ผู้อื่นนำไปใช้ได้
            </div>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/node-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/node-runner.js"); ?>"></script>
</body>

</html>
