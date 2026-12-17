<?php
$base_dir = "../";
$active_nav = "backend";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 3: Node.js Fundamentals &amp; Core Modules</title>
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
            <h2>หน่วยที่ 3: Node.js Fundamentals &amp; Core Modules</h2>
            <p>สัปดาห์ที่ 3 | เวลาเรียน 5 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p>หน่วยนี้เรียนสิ่งที่ Node.js มีให้ก่อนใช้เฟรมเวิร์ก: <strong>Event Loop</strong> ที่ทำให้เธรดเดียวรับคำขอได้มากมาย, การอ่านเขียนไฟล์ด้วย <strong>fs/promises</strong>, การจัดการแพ็กเกจด้วย <strong>npm</strong> และการแยกค่าตั้งค่าออกจากโค้ดด้วย <strong>Environment Variables</strong></p>
                    <p>ในปฏิบัติการ <strong>Score API</strong> จะเก็บข้อมูลลงไฟล์ จึงไม่หายเมื่อปิดเซิร์ฟเวอร์ มีไฟล์ Log ส่งออกคะแนนเป็น CSV เปิดใน Excel ได้ และอ่านค่าตั้งค่าจาก <code class="inline-code">.env</code></p>
                </div>
            </section>

            <div class="link-course-box">
                🔗 <strong>เรียนร่วมกับวิชาอื่นอย่างไร</strong>
                <ul style="margin: 8px 0 0 20px; line-height: 1.8;">
                    <li><strong>ถ้าเรียนพร้อม Front-End:</strong> npm, <code class="inline-code">package.json</code> และ <code class="inline-code">.env</code> ใช้แบบเดียวกันใน Next.js ต่างที่ฝั่งเว็บมีค่าที่ขึ้นต้นด้วย <code class="inline-code">NEXT_PUBLIC_</code> ซึ่งผู้ใช้เปิดดูได้ ส่วนค่าใน Back-End ผู้ใช้ไม่เห็น</li>
                    <li><strong>ถ้าเรียน Back-End ก่อน:</strong> ใช้เพียงโปรเจกต์ score-api จากหน่วยที่ 2 ไม่ต้องมีความรู้จากวิชาอื่น</li>
                    <li><strong>กับวิชาฐานข้อมูล:</strong> ปัญหาการเขียนไฟล์พร้อมกันในเรื่องที่ 3.3 คือเหตุผลที่ต้องมีฐานข้อมูลและ Transaction</li>
                </ul>
            </div>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายการทำงานของ Event Loop และผลของโค้ดแบบ Blocking ได้<br>2. อธิบายหน้าที่ของ package.json, package-lock.json และเลขเวอร์ชันแบบ SemVer ได้<br>3. อธิบายเหตุผลที่แยกค่าตั้งค่าไว้ใน Environment Variables และไม่ commit ไฟล์ .env ได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. อ่าน เขียน และต่อท้ายไฟล์ด้วย <code class="inline-code">fs/promises</code> พร้อมจัดการ Error ได้<br>2. เขียนสคริปต์ที่รับค่าจากบรรทัดคำสั่ง และเรียกผ่าน <code class="inline-code">npm run</code> ได้<br>3. สร้างไฟล์ตั้งค่าที่ตรวจความถูกต้องตอนเริ่มโปรแกรมได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. รักษาความลับของระบบ ไม่นำรหัสผ่านหรือไฟล์ .env ขึ้น GitHub<br>2. รอบคอบกับข้อมูลที่บันทึก คำนึงถึงกรณีไฟล์หายหรือเขียนพร้อมกัน</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 3</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-3-1">เรื่องที่ 3.1: Event Loop — เธรดเดียวรับคำขอได้มากมายอย่างไร</a></li>
                    <li><a href="#topic-3-2">เรื่องที่ 3.2: Core Modules และเส้นทางไฟล์</a></li>
                    <li><a href="#topic-3-3">เรื่องที่ 3.3: อ่านและเขียนไฟล์ด้วย fs/promises</a></li>
                    <li><a href="#topic-3-4">เรื่องที่ 3.4: npm และการจัดการแพ็กเกจ</a></li>
                    <li><a href="#topic-3-5">เรื่องที่ 3.5: Environment Variables และไฟล์ .env</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: Score API เก็บข้อมูลลงไฟล์ และอ่านค่าจาก .env (8 ขั้นตอน)</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>กล่องโค้ดที่มีปุ่ม <strong style="color:#15803d;">▶ Try it Yourself</strong> แก้ไขแล้วกดรันได้ในหน้านี้ทันที ถ้าแก้จนสับสนให้กด <strong>↺ คืนค่าเดิม</strong></p>
                <p>กล่องที่เขียนไฟล์จะแสดงส่วน <strong>📁 ไฟล์ที่โปรแกรมเขียน</strong> คลิกชื่อไฟล์เพื่อดูเนื้อหา ไฟล์เหล่านี้อยู่ในหน้าเว็บเท่านั้น ไม่ได้เขียนลงเครื่องของผู้เรียน และเริ่มใหม่ทุกครั้งที่กดรัน</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <!-- ===================== 3.1 ===================== -->
                <h4 class="topic-title" id="topic-3-1">เรื่องที่ 3.1: Event Loop — เธรดเดียวรับคำขอได้มากมายอย่างไร</h4>
                <p>
                    โค้ด JavaScript ของเราทำงานบน <strong>เธรดเดียว</strong> คือทำได้ทีละอย่าง แต่เซิร์ฟเวอร์ใช้เวลาส่วนใหญ่ไปกับการ <strong>รอ</strong> เช่น รออ่านไฟล์หรือรอฐานข้อมูล Node.js จึงฝากงานรอไว้กับระบบ แล้วไปรับคำขออื่นต่อ เมื่องานเสร็จ ฟังก์ชันที่รออยู่จะเข้าคิว <strong>Event Loop</strong> คือตัวที่คอยหยิบงานจากคิวมาทำเมื่อเธรดว่าง
                </p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit3-event-loop.svg" alt="แผนภาพ Event Loop โค้ดของเราฝากงานรอไว้กับระบบ เมื่อเสร็จแล้วฟังก์ชันเข้าคิว Event Loop หยิบมาทำเมื่อเธรดว่าง" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 3.1:</strong> การทำงานของ Event Loop แบบย่อ
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>ลำดับที่ต้องจำ: <strong>โค้ดปกติทำจนจบก่อน → ผลของ Promise → งานอื่นในคิว</strong> เช่น <code class="inline-code">setTimeout</code></p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — ทายลำดับก่อนกดรัน</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>console.log("A เริ่ม");

setTimeout(() =&gt; console.log("B setTimeout 0"), 0);

Promise.resolve().then(() =&gt; console.log("C Promise"));

console.log("D จบโค้ดปกติ");</pre>
</div>
                <p>
                    ข้อควรระวังคือ ถ้าโค้ดของเรา <strong>คำนวณนาน</strong> เธรดจะไม่ว่าง ทุกคำขอต้องรอ เรียกว่า <strong>Blocking</strong> ตัวอย่างนี้ตั้งเวลาไว้ 0.1 วินาที แต่ถูกลูปขวางไว้:
                </p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — เมื่อเธรดถูกขวาง</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const start = Date.now();
const elapsed = () =&gt; ((Date.now() - start) / 1000).toFixed(1) + " วินาที";

setTimeout(() =&gt; console.log("ควรตอบที่ 0.1 แต่ได้ตอบที่", elapsed()), 100);

// จำลองการคำนวณหนัก 0.5 วินาที ระหว่างนี้ทำอย่างอื่นไม่ได้เลย
while (Date.now() - start &lt; 500) {}
console.log("คำนวณเสร็จที่", elapsed());</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="22%">หัวข้อ</th><th>แบบ Sync เช่น <code class="inline-code">readFileSync</code></th><th>แบบ Async เช่น <code class="inline-code">await readFile</code></th></tr>
                    <tr><td>ระหว่างรอ</td><td>ทั้งเซิร์ฟเวอร์หยุด</td><td>รับคำขออื่นได้</td></tr>
                    <tr><td>ใช้เมื่อไร</td><td>ตอนเปิดโปรแกรม หรือสคริปต์ที่รันครั้งเดียว</td><td>ทุกครั้งที่อยู่ในการตอบคำขอ</td></tr>
                </table>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://nodejs.org/en/learn/asynchronous-work/dont-block-the-event-loop" target="_blank" rel="noopener">Node.js: Don't Block the Event Loop</a></div>

                <!-- ===================== 3.2 ===================== -->
                <h4 class="topic-title" id="topic-3-2">เรื่องที่ 3.2: Core Modules และเส้นทางไฟล์</h4>
                <p><strong>Core Modules</strong> คือโมดูลที่มากับ Node.js ไม่ต้องติดตั้ง ใส่ <code class="inline-code">node:</code> นำหน้าเพื่อให้รู้ทันทีว่าไม่ใช่แพ็กเกจจาก npm:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="28%">โมดูล</th><th>ใช้ทำอะไร</th></tr>
                    <tr><td><code class="inline-code">node:fs/promises</code></td><td>อ่าน เขียน ลบไฟล์แบบ async</td></tr>
                    <tr><td><code class="inline-code">node:path</code></td><td>ต่อและแยกเส้นทางไฟล์</td></tr>
                    <tr><td><code class="inline-code">node:http</code></td><td>สร้างเซิร์ฟเวอร์ (Express ใช้อยู่ข้างใน)</td></tr>
                    <tr><td><code class="inline-code">node:os</code></td><td>ข้อมูลเครื่อง เช่น หน่วยความจำ</td></tr>
                    <tr><td><code class="inline-code">node:crypto</code></td><td>สุ่มค่าและเข้ารหัส (ใช้ในหน่วยที่ 8)</td></tr>
                </table>
                <p>เส้นทางแบบ <code class="inline-code">"data/students.json"</code> เริ่มนับจาก <strong>โฟลเดอร์ที่สั่งรัน</strong> ไม่ใช่โฟลเดอร์ของไฟล์โค้ด ถ้าสั่งรันจากที่อื่นจะหาไม่พบ จึงควรอ้างจาก <code class="inline-code">__dirname</code> (โฟลเดอร์ของไฟล์โค้ดนี้):</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — path และ __dirname</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ===== ไฟล์: src/app.js =====
const path = require("node:path");

console.log("โฟลเดอร์ที่สั่งรัน:", process.cwd());
console.log("โฟลเดอร์ของไฟล์นี้:", __dirname);

const file = path.join(__dirname, "..", "data", "students.json");
console.log("เส้นทางเต็ม:", file);

console.log(path.basename(file), "|", path.extname(file), "|", path.dirname(file));</pre>
</div>

                <!-- ===================== 3.3 ===================== -->
                <h4 class="topic-title" id="topic-3-3">เรื่องที่ 3.3: อ่านและเขียนไฟล์ด้วย fs/promises</h4>
                <p>ข้อมูลในตัวแปรหายเมื่อปิดโปรแกรม การเขียนลงไฟล์ทำให้ข้อมูลอยู่ต่อ ขั้นตอนของไฟล์ JSON คือ <strong>อ่านเป็นข้อความ → <code class="inline-code">JSON.parse</code> → แก้ไข → <code class="inline-code">JSON.stringify</code> → เขียนกลับ</strong> เมื่อรันกล่องนี้จะมีส่วน 📁 ให้เปิดดูไฟล์ที่ถูกเขียน:</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — อ่าน แก้ไข เขียนกลับ</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ===== ไฟล์: data/students.json =====
[
  { "id": 1, "name": "สมชาย ใจดี", "score": 85 },
  { "id": 4, "name": "มานี มีนา", "score": 68 }
]
// ===== ไฟล์: app.js =====
const fs = require("node:fs/promises");

async function main() {
  const raw = await fs.readFile("data/students.json");
  console.log("ลืม utf8 ได้ Buffer:", raw.length &gt; 0, typeof raw);

  const text = await fs.readFile("data/students.json", "utf8");
  const students = JSON.parse(text);
  students.push({ id: 5, name: "ปิติ ชูใจ", score: 76 });

  // null, 2 คือจัดย่อหน้า 2 ช่องให้คนอ่านง่าย
  await fs.writeFile("data/students.json", JSON.stringify(students, null, 2));
  await fs.appendFile("app.log", "เพิ่มนักศึกษา 1 คน\n");   // ต่อท้าย ไม่ทับของเดิม
  console.log("บันทึกแล้ว", students.length, "คน");

  try {
    await fs.readFile("data/teachers.json", "utf8");
  } catch (err) {
    if (err.code !== "ENOENT") throw err;   // Error อื่นที่ไม่รู้จัก ให้โยนต่อ
    console.log("ไม่มีไฟล์นี้:", err.message);
  }
}

main();</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="36%"><code class="inline-code">err.code</code></th><th>ความหมาย</th></tr>
                    <tr><td><code class="inline-code">ENOENT</code></td><td>ไม่พบไฟล์หรือโฟลเดอร์</td></tr>
                    <tr><td><code class="inline-code">EACCES</code></td><td>ไม่มีสิทธิ์เข้าถึง</td></tr>
                    <tr><td><code class="inline-code">EEXIST</code></td><td>มีอยู่แล้ว เช่น สร้างโฟลเดอร์ซ้ำ</td></tr>
                    <tr><td><code class="inline-code">EISDIR</code></td><td>เป็นโฟลเดอร์ ไม่ใช่ไฟล์</td></tr>
                </table>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> (1) ลบเครื่องหมายจุลภาคออกจากไฟล์ <code class="inline-code">students.json</code> ในกล่อง แล้วอ่าน Error ของ <code class="inline-code">JSON.parse</code> (2) เปลี่ยน <code class="inline-code">appendFile</code> เป็น <code class="inline-code">writeFile</code> และเรียก 2 ครั้ง ดูว่าใน <code class="inline-code">app.log</code> เหลือกี่บรรทัด</div>
                <p><strong>ปัญหาเมื่อเขียนพร้อมกัน:</strong> ถ้าสองคำขออ่านไฟล์ในเวลาเดียวกัน ต่างคนต่างเพิ่มข้อมูลของตน แล้วเขียนกลับ คนที่เขียนทีหลังจะทับงานของคนแรก เรียกว่า <strong>Race Condition</strong></p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit3-race.svg" alt="ลำดับเหตุการณ์ คำขอ A และ B อ่านไฟล์ที่มี 2 คนพร้อมกัน A เขียนกลับ 3 คน แล้ว B เขียนทับด้วย 3 คนของตน ข้อมูลที่ A เพิ่มจึงหายไป" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 3.2:</strong> ข้อมูลหายเพราะเขียนทับกัน
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — ข้อมูลหาย และวิธีแก้ด้วยคิว</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const fs = require("node:fs/promises");
const read = async () =&gt; JSON.parse(await fs.readFile("names.json", "utf8"));
const write = (names) =&gt; fs.writeFile("names.json", JSON.stringify(names));

// ให้แต่ละงานรองานก่อนหน้าเสร็จก่อน
let queue = Promise.resolve();
const addInQueue = (name) =&gt; (queue = queue.then(async () =&gt; write([...(await read()), name])));

async function main() {
  await write(["สมชาย", "มานี"]);
  const a = await read();          // คำขอ A อ่าน
  const b = await read();          // คำขอ B อ่าน ก่อนที่ A จะเขียน
  await write([...a, "ปิติ"]);
  await write([...b, "วีระ"]);      // ทับงานของ A
  console.log("ไม่มีคิว:", await read());

  await write(["สมชาย", "มานี"]);
  await Promise.all([addInQueue("ปิติ"), addInQueue("วีระ")]);
  console.log("มีคิว:", await read());
}

main();</pre>
</div>
                <p>ถ้าเขียนไฟล์เดียวกัน <strong>ในจังหวะเดียวกันพอดี</strong> อาจแย่กว่านั้น คือเนื้อหาสองชุดปนกันจนไฟล์ JSON เสียและอ่านไม่ได้อีก</p>
                <p>คิวแบบนี้ใช้ได้เมื่อมีโปรแกรมเดียวที่เขียนไฟล์ ถ้าเปิดเซิร์ฟเวอร์หลายตัว หรือรันสคริปต์ไปพร้อมกัน ก็ยังทับกันได้ ระบบจริงจึงใช้ <strong>ฐานข้อมูล</strong> ซึ่งจัดการเรื่องนี้ให้ เราจะเปลี่ยนไปใช้ PostgreSQL ใน <a href="unit7.php">หน่วยที่ 7</a></p>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://nodejs.org/api/fs.html#promises-api" target="_blank" rel="noopener">Node.js: File system — Promises API</a></div>

                <!-- ===================== 3.4 ===================== -->
                <h4 class="topic-title" id="topic-3-4">เรื่องที่ 3.4: npm และการจัดการแพ็กเกจ</h4>
                <p><strong>npm</strong> ติดตั้งและจัดการโค้ดของผู้อื่น (แพ็กเกจ) โดยจดรายการไว้ใน 2 ไฟล์ ซึ่งต้อง commit ทั้งคู่:</p>
                <ul style="margin-left: 20px; line-height: 1.8;">
                    <li><code class="inline-code">package.json</code> บอก <strong>ช่วง</strong> เวอร์ชันที่ยอมรับ และคำสั่งของโปรเจกต์ (<code class="inline-code">scripts</code>)</li>
                    <li><code class="inline-code">package-lock.json</code> บอกเวอร์ชัน <strong>ที่แน่นอน</strong> ของทุกแพ็กเกจ ทำให้ทุกเครื่องได้เหมือนกัน ไม่ต้องแก้ด้วยมือ</li>
                </ul>
                <p>เลขเวอร์ชันมี 3 ส่วนคือ <strong>MAJOR.MINOR.PATCH</strong> เช่น 5.3.0: MAJOR เปลี่ยนเมื่อโค้ดเดิมอาจใช้ไม่ได้, MINOR เพิ่มความสามารถ, PATCH แก้ข้อผิดพลาด</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="22%">ที่เขียน</th><th width="30%">ยอมรับ</th><th>5.3.1</th><th>5.9.0</th><th>6.0.0</th></tr>
                    <tr><td><code class="inline-code">^5.3.0</code> (ค่าเริ่มต้น)</td><td>MINOR และ PATCH ใหม่กว่า</td><td>✅</td><td>✅</td><td>❌</td></tr>
                    <tr><td><code class="inline-code">~5.3.0</code></td><td>PATCH ใหม่กว่า</td><td>✅</td><td>❌</td><td>❌</td></tr>
                    <tr><td><code class="inline-code">5.3.0</code></td><td>เวอร์ชันนี้เท่านั้น</td><td>❌</td><td>❌</td><td>❌</td></tr>
                </table>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">คำสั่ง</th><th>ใช้เมื่อ</th></tr>
                    <tr><td><code class="inline-code">npm install ชื่อแพ็กเกจ</code></td><td>เพิ่มแพ็กเกจที่เซิร์ฟเวอร์ใช้ตอนทำงานจริง</td></tr>
                    <tr><td><code class="inline-code">npm install --save-dev ชื่อแพ็กเกจ</code></td><td>เพิ่มเครื่องมือที่ใช้ตอนพัฒนาเท่านั้น</td></tr>
                    <tr><td><code class="inline-code">npm uninstall ชื่อแพ็กเกจ</code></td><td>เลิกใช้แพ็กเกจ</td></tr>
                    <tr><td><code class="inline-code">npm ci</code></td><td>ติดตั้งตาม package-lock.json ทุกประการ ใช้ตอนทดสอบอัตโนมัติและติดตั้งจริง (ถ้าสองไฟล์ไม่ตรงกันจะหยุดพร้อม Error)</td></tr>
                    <tr><td><code class="inline-code">npm outdated</code> / <code class="inline-code">npm audit</code></td><td>ดูแพ็กเกจที่มีรุ่นใหม่ / ช่องโหว่ที่ทราบแล้ว</td></tr>
                </table>
                <p><strong>ก่อนติดตั้งแพ็กเกจใด</strong> ให้ตรวจชื่อให้ตรง (มีผู้ตั้งชื่อคล้ายของจริงเพื่อหลอก) ดูว่ายังมีการดูแลอยู่หรือไม่ และถามก่อนว่า Node.js ทำได้เองอยู่แล้วหรือเปล่า</p>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://docs.npmjs.com/about-semantic-versioning" target="_blank" rel="noopener">npm Docs: About semantic versioning</a></div>

                <!-- ===================== 3.5 ===================== -->
                <h4 class="topic-title" id="topic-3-5">เรื่องที่ 3.5: Environment Variables และไฟล์ .env</h4>
                <p>
                    โค้ดชุดเดียวกันต้องทำงานได้ทั้งเครื่องเราและเครื่องจริง สิ่งที่ต่างกันคือ <strong>ค่าตั้งค่า</strong> เช่น พอร์ตและรหัสผ่านฐานข้อมูล จึงแยกไว้นอกโค้ดเป็น <strong>Environment Variables</strong> อ่านด้วย <code class="inline-code">process.env</code> ระหว่างพัฒนาเก็บไว้ในไฟล์ <code class="inline-code">.env</code>
                </p>
                <ul style="margin-left: 20px; line-height: 1.8;">
                    <li>ไฟล์ <code class="inline-code">.env</code> มีความลับ <strong>ห้าม commit</strong> ให้ commit ไฟล์ <code class="inline-code">.env.example</code> ที่มีชื่อตัวแปรครบแต่ใส่ค่าตัวอย่างแทน</li>
                    <li>ค่าที่อ่านได้เป็น <strong>ข้อความเสมอ</strong> ต้องแปลงเป็นตัวเลขเอง และ <code class="inline-code">"false"</code> ถือว่าเป็นจริงใน <code class="inline-code">if</code></li>
                    <li>ตรวจค่าทั้งหมดตอนเริ่มโปรแกรม ถ้าผิดให้หยุดทันที (<strong>Fail Fast</strong>) ดีกว่าไปพังตอนมีผู้ใช้</li>
                </ul>
                <p>การโหลดไฟล์ <code class="inline-code">.env</code> ทำได้ 3 วิธี: ให้ Docker Compose อ่านด้วย <code class="inline-code">env_file</code> (วิชานี้ใช้), สั่ง <code class="inline-code">node --env-file=.env app.js</code> หรือเรียก <code class="inline-code">process.loadEnvFile()</code> ในโค้ดดังตัวอย่าง:</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — อ่านและตรวจค่าตั้งค่า</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ===== ไฟล์: .env =====
PORT=4000
DEBUG=false
// ===== ไฟล์: app.js =====
process.loadEnvFile();

console.log("PORT:", process.env.PORT, typeof process.env.PORT);
console.log("PORT + 1 =", process.env.PORT + 1);          // ต่อข้อความ!
console.log("แปลงแล้ว =", Number(process.env.PORT) + 1);

if (process.env.DEBUG) console.log('DEBUG เป็น "false" แต่ if ถือว่าจริง');
console.log("วิธีที่ถูก:", process.env.DEBUG === "true");

const port = Number(process.env.PORT);
if (!Number.isInteger(port)) {
  console.error("PORT ต้องเป็นตัวเลข");
  process.exit(1);   // หยุดโปรแกรม เลขที่ไม่ใช่ 0 แปลว่าล้มเหลว
}
console.log("เริ่มที่พอร์ต", port);</pre>
</div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> แก้ <code class="inline-code">PORT=4000</code> ในกล่องเป็น <code class="inline-code">PORT=abc</code> แล้วลบทั้งบรรทัด ดูผลทั้งสองแบบ</div>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://nodejs.org/en/learn/command-line/how-to-read-environment-variables-from-nodejs" target="_blank" rel="noopener">Node.js: How to read environment variables</a></div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ตัวอย่างการปฏิบัติการทีละขั้นตอน (Step-by-Step Walkthrough)</h3>
                <p>ทำต่อจากโปรเจกต์ <strong>score-api</strong> ของหน่วยที่ 2 ไฟล์ที่เพิ่มและแก้ไข:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">โครงสร้างไฟล์</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>score-api/
├── .env                       ← ใหม่: ค่าตั้งค่าของเครื่องนี้ (ห้าม commit)
├── .env.example               ← ใหม่: ตัวอย่างค่าตั้งค่า (commit)
├── docker-compose.yml         ← แก้: อ่าน .env
├── package.json               ← แก้: เพิ่มคำสั่ง add และ export
├── data/students.json         ← ใหม่: แทน src/data/students.js
├── logs/, exports/            ← สร้างเองตอนรัน (ไม่ commit)
└── src/
    ├── config.js              ← ใหม่: อ่านและตรวจค่าตั้งค่า
    ├── server.js              ← แก้: ใช้ config และ logger
    ├── lib/logger.js          ← ใหม่: เขียน Log ลงไฟล์
    ├── services/studentStore.js ← แก้: อ่านเขียนไฟล์ JSON
    └── scripts/add-student.js, export-csv.js ← ใหม่</pre>
</div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>แตก Branch และย้ายข้อมูลเป็นไฟล์ JSON</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch main
git switch -c feature/config-and-files
mkdir data</pre>
</div>
                        <p>สร้าง <code class="inline-code">data/students.json</code> ซึ่งเป็น JSON แท้ คีย์ต้องมีเครื่องหมายคำพูด และไม่มี <code class="inline-code">module.exports</code> (ถ้าใบงานที่ 2 เพิ่มข้อมูลไว้ ให้ย้ายมาให้ครบ):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">data/students.json</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>[
  { "id": 1, "name": "สมชาย ใจดี", "score": 85 },
  { "id": 2, "name": "สมหญิง รักเรียน", "score": 92 },
  { "id": 3, "name": "สมศักดิ์ ตั้งใจ", "score": 47 },
  { "id": 4, "name": "มานี มีนา", "score": 68 },
  { "id": 5, "name": "ปิติ ชูใจ", "score": 76 },
  { "id": 6, "name": "วีระ กล้าหาญ", "score": 58 }
]</pre>
</div>
                        <p>ลบไฟล์เดิม: <code class="inline-code">git rm src/data/students.js</code> แยกข้อมูลออกจาก <code class="inline-code">src</code> เพราะข้อมูลเปลี่ยนระหว่างใช้งาน แต่โค้ดไม่เปลี่ยน</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>แยกค่าตั้งค่าไว้ใน .env</strong>
                        <p>สร้าง <code class="inline-code">.env.example</code> แล้วคัดลอกเป็น <code class="inline-code">.env</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.env.example</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ค่าตั้งค่าของ Score API (คัดลอกไฟล์นี้เป็น .env แล้วแก้ค่า)
PORT=4000
DATA_FILE=data/students.json
LOG_FILE=logs/app.log</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Copy-Item .env.example .env</pre>
</div>
                        <p>เพิ่มบรรทัด <code class="inline-code">env_file</code> ใน <code class="inline-code">docker-compose.yml</code> ระดับเดียวกับ <code class="inline-code">ports</code>:</p>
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

volumes:
  node_modules:</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.gitignore</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>node_modules/
.env
*.log
logs/
exports/</pre>
</div>
                        <p>ตรวจก่อนทำต่อ: <code class="inline-code">git status</code> ต้องเห็น <code class="inline-code">.env.example</code> แต่ <strong>ไม่เห็น</strong> <code class="inline-code">.env</code></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>อ่านและตรวจค่าตั้งค่าในไฟล์เดียว</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/config.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const path = require("node:path");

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

module.exports = config;</pre>
</div>
                        <p>ไฟล์อื่นเรียก <code class="inline-code">require("./config")</code> แทนการอ่าน <code class="inline-code">process.env</code> เอง จึงมีที่เดียวที่รู้ว่าต้องตั้งค่าอะไรบ้าง และรายงานทุกข้อที่ผิดในครั้งเดียว</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>เขียน Log ลงไฟล์</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/lib/logger.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const fs = require("node:fs/promises");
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
};</pre>
</div>
                        <p>ใน <code class="inline-code">src/server.js</code> ลบบรรทัด <code class="inline-code">const PORT = ...</code> แล้วเพิ่มใต้ <code class="inline-code">require("express")</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/server.js (ด้านบน)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const config = require("./config");
const logger = require("./lib/logger");</pre>
</div>
                        <p>และแก้ส่วนท้ายไฟล์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/server.js (ท้ายไฟล์)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>app.listen(config.port, () =&gt; {
  logger.info(`Score API ทำงานที่ http://localhost:${config.port}`);
});</pre>
</div>
                        <p><strong>ห้ามเขียนรหัสผ่าน Token หรือข้อมูลส่วนบุคคลลง Log</strong> ตัวอย่างในขั้นตอนที่ 6 จึงบันทึกเพียงรหัสนักศึกษา ไม่บันทึกชื่อและคะแนน</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>เปลี่ยน studentStore ให้อ่านเขียนไฟล์</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/services/studentStore.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const fs = require("node:fs/promises");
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

async function findAll({ minScore = 0 } = {}) {
  const students = await readAll();
  return students.filter(({ score }) =&gt; score &gt;= minScore);
}

async function findById(id) {
  const students = await readAll();
  const student = students.find((s) =&gt; s.id === id);
  if (!student) throw new HttpError(404, `ไม่พบนักศึกษารหัส ${id}`);
  return student;
}

async function add({ name, score }) {
  if (typeof name !== "string" || name.trim() === "") throw new HttpError(400, "กรุณาระบุชื่อ");
  if (!isValidScore(score)) throw new HttpError(400, "คะแนนต้องเป็นจำนวนเต็ม 0–100");

  return inQueue(async () =&gt; {
    const students = await readAll();
    const id = Math.max(0, ...students.map((s) =&gt; s.id)) + 1;
    const student = { id, name: name.trim(), score };
    await writeAll([...students, student]);
    return student;
  });
}

module.exports = { findAll, findById, add };</pre>
</div>
                        <p>ชื่อฟังก์ชัน <code class="inline-code">findAll</code> และ <code class="inline-code">findById</code> เหมือนเดิม จึง <strong>ไม่ต้องแก้</strong> เส้นทาง <code class="inline-code">/api/report</code> และ <code class="inline-code">/api/compare</code> เลย นี่คือประโยชน์ของการแยกชั้นอ่านข้อมูลไว้ตั้งแต่หน่วยที่ 2</p>
                        <p>ทดลองในหน้าเว็บ เปิดส่วน 📁 ดูไฟล์ที่ถูกเขียน:</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">ทดลอง config, logger และ studentStore</span>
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

async function findAll({ minScore = 0 } = {}) {
  const students = await readAll();
  return students.filter(({ score }) =&gt; score &gt;= minScore);
}

async function findById(id) {
  const students = await readAll();
  const student = students.find((s) =&gt; s.id === id);
  if (!student) throw new HttpError(404, `ไม่พบนักศึกษารหัส ${id}`);
  return student;
}

async function add({ name, score }) {
  if (typeof name !== "string" || name.trim() === "") throw new HttpError(400, "กรุณาระบุชื่อ");
  if (!isValidScore(score)) throw new HttpError(400, "คะแนนต้องเป็นจำนวนเต็ม 0–100");

  return inQueue(async () =&gt; {
    const students = await readAll();
    const id = Math.max(0, ...students.map((s) =&gt; s.id)) + 1;
    const student = { id, name: name.trim(), score };
    await writeAll([...students, student]);
    return student;
  });
}

module.exports = { findAll, findById, add };

// ===== ไฟล์: src/try.js =====
process.loadEnvFile();   // ในโปรเจกต์จริง Docker Compose อ่านให้แล้ว
const { add, findAll } = require("./services/studentStore");
const logger = require("./lib/logger");

async function main() {
  // เพิ่ม 3 คนพร้อมกัน ข้อมูลต้องไม่หาย
  const added = await Promise.all([
    add({ name: "แก้ว ขยันเรียน", score: 88 }),
    add({ name: "กล้า หาญชัย", score: 71 }),
    add({ name: "ชูใจ รักดี", score: 64 }),
  ]);
  console.log(added.map((s) =&gt; s.id));
  console.log("รวม", (await findAll()).length, "คน");

  await add({ name: "ทดสอบ", score: 101 });   // คะแนนเกิน
}

main().catch((err) =&gt; logger.error(err.message));</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>เขียนสคริปต์เพิ่มนักศึกษาและส่งออก CSV</strong>
                        <p><code class="inline-code">process.argv</code> คืออาร์เรย์ของค่าที่พิมพ์ในบรรทัดคำสั่ง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/scripts/add-student.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const { add } = require("../services/studentStore");
const logger = require("../lib/logger");

async function main() {
  // argv[0] คือ node, argv[1] คือไฟล์นี้ ค่าที่พิมพ์ต่อท้ายเริ่มที่ตำแหน่ง 2
  const [name, score] = process.argv.slice(2);
  if (name === undefined || score === undefined) {
    throw new Error('วิธีใช้: npm run add -- "ชื่อ นามสกุล" คะแนน');
  }
  const student = await add({ name, score: Number(score) });
  await logger.info(`เพิ่มนักศึกษารหัส ${student.id}`);
}

main().catch((err) =&gt; {
  console.error(err.message);
  process.exitCode = 1;
});</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/scripts/export-csv.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const fs = require("node:fs/promises");
const path = require("node:path");
const { findAll } = require("../services/studentStore");
const { withGrade } = require("../lib/summary");
const logger = require("../lib/logger");

// ครอบด้วยเครื่องหมายคำพูด และเพิ่มเครื่องหมายคำพูดซ้อนถ้ามีอยู่ในข้อความ
const toCell = (value) =&gt; `"${String(value).replaceAll('"', '""')}"`;

async function main() {
  const students = (await findAll()).map(withGrade);
  const header = ["รหัส", "ชื่อ", "คะแนน", "เกรด"];
  const rows = students.map(({ id, name, score, grade }) =&gt; [id, name, score, grade]);
  const csv = [header, ...rows].map((row) =&gt; row.map(toCell).join(",")).join("\r\n");

  const file = path.join("exports", "scores.csv");
  await fs.mkdir("exports", { recursive: true });
  await fs.writeFile(file, "\uFEFF" + csv);   // \uFEFF ทำให้ Excel อ่านภาษาไทยถูกต้อง
  await logger.info(`ส่งออก ${students.length} รายการไปที่ ${file}`);
}

main().catch((err) =&gt; {
  console.error("ส่งออกไม่สำเร็จ:", err.message);
  process.exitCode = 1;
});</pre>
</div>
                        <p>แก้ <code class="inline-code">scripts</code> ใน <code class="inline-code">package.json</code> และสังเกต <code class="inline-code">--watch src</code> ในบรรทัด <code class="inline-code">dev</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">package.json (เฉพาะ scripts)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>  "scripts": {
    "dev": "nodemon --legacy-watch --watch src src/server.js",
    "start": "node src/server.js",
    "report": "node src/scripts/report.js",
    "add": "node src/scripts/add-student.js",
    "export": "node src/scripts/export-csv.js"
  }</pre>
</div>
                        <p>เดิม nodemon เฝ้าดูไฟล์ <code class="inline-code">.json</code> ทุกไฟล์ในโปรเจกต์ เมื่อเซิร์ฟเวอร์เขียน <code class="inline-code">data/students.json</code> มันจะเปิดเซิร์ฟเวอร์ใหม่ทุกครั้ง จึงกำหนดให้ดูเฉพาะ <code class="inline-code">src</code></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>เปิดระบบและทดสอบ</strong>
                        <p>แก้ไฟล์ compose และ <code class="inline-code">.env</code> แล้วต้องสั่ง <code class="inline-code">up -d</code> ใหม่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose up -d
docker compose exec api npm run report
docker compose exec api npm run add -- "แก้ว ขยันเรียน" 88
docker compose exec api npm run add -- "ทดสอบ" 101
docker compose exec api npm run export
Get-Content logs/app.log -Encoding utf8</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ตัดส่วนที่ npm พิมพ์ออก)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>2026-12-17T02:59:09.101Z [INFO] เพิ่มนักศึกษารหัส 7

คะแนนต้องเป็นจำนวนเต็ม 0–100

2026-12-17T02:59:11.948Z [INFO] ส่งออก 7 รายการไปที่ exports/scores.csv</pre>
</div>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><code class="inline-code">--</code> บอก npm ว่าค่าที่ตามมาเป็นของสคริปต์เรา ไม่ใช่ของ npm</li>
                            <li>เวลาใน Log ลงท้ายด้วย <code class="inline-code">Z</code> คือเวลาสากล (UTC) ช้ากว่าเวลาไทย 7 ชั่วโมง เป็นมาตรฐานของ Log เพราะเทียบข้ามเครื่องได้</li>
                            <li>เปิด <code class="inline-code">exports/scores.csv</code> ด้วย Excel ต้องอ่านภาษาไทยได้</li>
                            <li>ปิดและเปิดใหม่ด้วย <code class="inline-code">docker compose down</code> และ <code class="inline-code">up -d</code> แล้วเรียก <code class="inline-code">/api/report</code> ต้องได้ <code class="inline-code">count: 7</code> ข้อมูลไม่หาย</li>
                        </ul>
                        <p><strong>ทดลองตั้งค่าผิด:</strong> แก้ <code class="inline-code">.env</code> เป็น <code class="inline-code">PORT=abc</code> สั่ง <code class="inline-code">docker compose up -d</code> แล้วดู Log:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ตั้งค่าไม่ถูกต้อง (ดูตัวอย่างใน .env.example):
 - PORT ต้องเป็นตัวเลข 1–65535 (ได้รับ "abc")
[nodemon] app crashed - waiting for file changes before starting...</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>แก้ <code class="inline-code">.env</code> แล้วไม่มีผล</strong> — <code class="inline-code">docker compose restart</code> ไม่อ่าน <code class="inline-code">.env</code> ใหม่ (ทดลองแล้วยังใช้ค่าเดิม) ต้องใช้ <code class="inline-code">docker compose up -d</code></li>
                                <li><strong><code class="inline-code">env file ... .env not found</code></strong> — ยังไม่ได้คัดลอก <code class="inline-code">.env.example</code> เป็น <code class="inline-code">.env</code> พบบ่อยหลัง clone โปรเจกต์ใหม่</li>
                                <li><strong><code class="inline-code">ENOENT: no such file or directory, open '/app/data/students.json'</code></strong> — ไฟล์ข้อมูลหาย หรือ <code class="inline-code">DATA_FILE</code> ผิด และสังเกตว่า API ส่งเส้นทางไฟล์ในเครื่องเราออกไปให้ผู้ใช้เห็นด้วย ซึ่งไม่ปลอดภัย จะแก้ใน <a href="unit5.php">หน่วยที่ 5</a> ด้วยตัวจัดการ Error ส่วนกลาง</li>
                                <li><strong><code class="inline-code">Expected double-quoted property name in JSON</code></strong> — ไฟล์ JSON เขียนผิดรูปแบบ มักมีเครื่องหมายจุลภาคเกินหลังรายการสุดท้าย</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>ปรับ README และบันทึกงาน</strong>
                        <p>เพิ่มคำสั่งคัดลอก <code class="inline-code">.env</code> ในวิธีรัน และเพิ่มตารางค่าตั้งค่าและคำสั่ง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">README.md (ส่วนที่แก้)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>## วิธีรัน

ต้องมี Docker Desktop

```powershell
Copy-Item .env.example .env
docker compose up -d
```

เปิด http://localhost:4000/api/health ต้องได้ `"status":"ok"`

## ค่าตั้งค่า (.env)

| ชื่อ | ความหมาย | ตัวอย่าง |
|---|---|---|
| PORT | พอร์ตของเซิร์ฟเวอร์ | 4000 |
| DATA_FILE | ไฟล์ข้อมูลนักศึกษา | data/students.json |
| LOG_FILE | ไฟล์ Log | logs/app.log |

## คำสั่ง

| คำสั่ง | ผลลัพธ์ |
|---|---|
| docker compose exec api npm run report | พิมพ์ตารางคะแนน |
| docker compose exec api npm run add -- "ชื่อ" 88 | เพิ่มนักศึกษา |
| docker compose exec api npm run export | ส่งออก exports/scores.csv |</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git add .
git status
git commit -m "feat: store students in JSON file and read settings from .env"
git switch main
git merge feature/config-and-files
git push</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ตรวจก่อน commit</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>เผลอ commit <code class="inline-code">.env</code> ไปแล้ว</strong> — สั่ง <code class="inline-code">git rm --cached .env</code> แล้ว commit ใหม่ แต่ไฟล์เดิม <strong>ยังอยู่ในประวัติของ Git</strong> ถ้า push ไปแล้วให้ถือว่าความลับรั่ว และเปลี่ยนรหัสผ่านทุกตัวในไฟล์นั้นทันที</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล (Assignment)</h3>
                <p><strong>ใบงานที่ 3: นำเข้านักศึกษาจากไฟล์ CSV</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> ทำงานบน Branch ใหม่ชื่อ <code class="inline-code">feature/assignment-3</code> แล้ว:</p>
                <ul style="margin-left: 20px;">
                    <li>สร้าง <code class="inline-code">data/new-students.csv</code> มีหัวตาราง <code class="inline-code">name,score</code> และข้อมูลสมมติอย่างน้อย 5 บรรทัด โดยมีบรรทัดที่ผิดอย่างน้อย 2 บรรทัด (คะแนนเกิน 100 และไม่มีชื่อ)</li>
                    <li>เขียน <code class="inline-code">src/scripts/import-csv.js</code> เรียกด้วย <code class="inline-code">npm run import -- data/new-students.csv</code> แยกบรรทัดด้วย <code class="inline-code">split</code> (ถือว่าในชื่อไม่มีเครื่องหมายจุลภาค) แล้วเพิ่มเฉพาะบรรทัดที่ถูกต้องด้วย <code class="inline-code">add()</code> ที่มีอยู่</li>
                    <li>บรรทัดที่ผิดต้องไม่ทำให้โปรแกรมหยุด ให้แสดงเลขบรรทัดและเหตุผล จบด้วยสรุป เช่น <code class="inline-code">สำเร็จ 3 ไม่สำเร็จ 2</code> และบันทึกสรุปลง Log</li>
                    <li>ไม่ระบุไฟล์ หรือไม่พบไฟล์ ให้แสดงข้อความภาษาไทยที่เข้าใจได้ และจบด้วย exit code 1</li>
                    <li>เพิ่มคำสั่งใน README, commit, merge, push และส่งลิงก์ GitHub พร้อมภาพหน้าจอ 3 ภาพ: นำเข้าสำเร็จบางส่วน, ไม่พบไฟล์ และ <code class="inline-code">npm run report</code> หลังนำเข้า</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• อ่านไฟล์แบบ async และแยกข้อมูล CSV ถูกต้อง (1 คะแนน)</li>
                    <li>• ตรวจข้อมูล รายงานเลขบรรทัดที่ผิด และทำบรรทัดที่เหลือต่อได้ (1 คะแนน)</li>
                    <li>• จัดการกรณีไม่พบไฟล์ มี exit code และ Log ถูกต้อง (1 คะแนน)</li>
                    <li>• ไม่มี <code class="inline-code">.env</code>, <code class="inline-code">logs/</code> และ <code class="inline-code">node_modules</code> ใน Repository และ README ครบ (1 คะแนน)</li>
                    <li>• อธิบายได้ว่าทำไมต้องเข้าคิวตอนเขียนไฟล์ และส่งตรงเวลา (1 คะแนน)</li>
                </ul>
            </section>

            <div class="link-course-box">
                ➡️ <strong>หน่วยถัดไป:</strong> <a href="unit4.php">หน่วยที่ 4: Web Server with Express.js &amp; Routing</a> แยกเส้นทางเป็น Router และสร้าง <code class="inline-code">/api/students</code> ให้ครบทุก Method
            </div>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/node-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/node-runner.js"); ?>"></script>
</body>

</html>
