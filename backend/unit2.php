<?php
$base_dir = "../";
$active_nav = "backend";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 2: Advanced JavaScript ES6+ for Back-End</title>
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
            <h2>หน่วยที่ 2: Advanced JavaScript ES6+ for Back-End</h2>
            <p>สัปดาห์ที่ 2 | เวลาเรียน 5 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p>งานหลักของ Back-End คือ <strong>รับข้อมูล ตรวจสอบ ประมวลผล แล้วส่งกลับ</strong> หน่วยนี้ฝึก JavaScript สมัยใหม่ (ES6+) ผ่านงานจริงเหล่านั้น: เลือกรับเฉพาะค่าที่อนุญาต สรุปคะแนนทั้งห้อง จัดการ Error แบ่งโค้ดเป็นหลายไฟล์ และรอผลจากฐานข้อมูลด้วย async/await</p>
                    <p>ในปฏิบัติการ เราจะเพิ่มรายงานคะแนนให้ <strong>Score API</strong> จากหน่วยที่ 1 โดยใช้ข้อมูลในไฟล์ไปก่อน และออกแบบให้หน่วยที่ 7 เปลี่ยนไปใช้ PostgreSQL ได้โดยแก้เพียงไฟล์เดียว</p>
                </div>
            </section>

            <div class="link-course-box">
                🔗 <strong>เรียนร่วมกับวิชา Front-End อย่างไร</strong>
                <ul style="margin: 8px 0 0 20px; line-height: 1.8;">
                    <li><strong>ถ้าเรียนพร้อม Front-End:</strong> ไวยากรณ์พื้นฐานตรงกับ <a href="<?php echo $base_dir; ?>frontend/unit3.php">Front-End หน่วยที่ 3</a> ซึ่งใช้กับหน้าเว็บ หน่วยนี้ใช้ไวยากรณ์เดียวกันกับงานฝั่งเซิร์ฟเวอร์</li>
                    <li><strong>ถ้าเรียน Back-End ก่อน:</strong> ต้องรู้จักตัวแปร <code class="inline-code">if</code> ลูป และฟังก์ชันมาบ้าง ถ้ายังไม่คล่องให้อ่านเรื่องที่ 3.2–3.4 ของหน่วยเดียวกันนั้นก่อน ไม่จำเป็นต้องอ่านเรื่อง DOM</li>
                </ul>
            </div>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายความแตกต่างของ <code class="inline-code">??</code> กับ <code class="inline-code">||</code> และของ <code class="inline-code">sort()</code> กับ <code class="inline-code">toSorted()</code> ได้<br>2. เปรียบเทียบ CommonJS กับ ES Modules ได้<br>3. อธิบายการทำงานแบบ Asynchronous, สถานะของ Promise และผลของการลืม <code class="inline-code">await</code> ได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. ใช้ Destructuring, Spread และ Array Methods ประมวลผลข้อมูลนักศึกษาได้<br>2. แบ่งโค้ดเป็น Module และสร้าง Error ของตนเองที่มี Status Code ได้<br>3. เขียน async/await คู่กับ try/catch และ <code class="inline-code">Promise.all</code> ใน Route ของ Express ได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. เขียนโค้ดเป็นระเบียบ แต่ละไฟล์มีหน้าที่เดียว ตั้งชื่อสื่อความหมาย<br>2. คำนึงถึงความปลอดภัยของข้อมูล ไม่รับค่าเกินจำเป็นและไม่ส่งข้อมูลลับออกไป</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 2</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-2-1">เรื่องที่ 2.1: ตัวแปร ค่าว่าง และ Template Literal</a></li>
                    <li><a href="#topic-2-2">เรื่องที่ 2.2: ฟังก์ชันและ Arrow Function</a></li>
                    <li><a href="#topic-2-3">เรื่องที่ 2.3: Destructuring, Spread และ Rest</a></li>
                    <li><a href="#topic-2-4">เรื่องที่ 2.4: Array Methods กับข้อมูลนักศึกษา</a></li>
                    <li><a href="#topic-2-5">เรื่องที่ 2.5: การจัดการ Error</a></li>
                    <li><a href="#topic-2-6">เรื่องที่ 2.6: แบ่งโค้ดเป็น Module</a></li>
                    <li><a href="#topic-2-7">เรื่องที่ 2.7: งานที่ต้องรอ — Promise และ async/await</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: รายงานคะแนนใน Score API (7 ขั้นตอน)</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>กล่องโค้ดที่มีปุ่ม <strong style="color:#15803d;">▶ Try it Yourself</strong> แก้ไขแล้วกดรันได้ในหน้านี้ทันที ถ้าแก้จนสับสนให้กด <strong>↺ คืนค่าเดิม</strong></p>
                <p>บางกล่องมีหลายไฟล์ แบ่งด้วยบรรทัด <code class="inline-code">// ===== ไฟล์: ชื่อไฟล์ =====</code> ไฟล์สุดท้ายคือไฟล์ที่รัน ผลลัพธ์มาจาก Node.js และ Express จำลองในเบราว์เซอร์ ซึ่งตรวจเทียบกับ Node.js 22 จริงแล้ว</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <!-- ===================== 2.1 ===================== -->
                <h4 class="topic-title" id="topic-2-1">เรื่องที่ 2.1: ตัวแปร ค่าว่าง และ Template Literal</h4>
                <p>
                    <strong>ES6</strong> คือ JavaScript มาตรฐานปี 2015 ที่เพิ่มความสามารถจำนวนมาก หลังจากนั้นมีรุ่นใหม่ทุกปี จึงเรียกรวมว่า <strong>ES6+</strong> โค้ดสมัยใหม่ใช้ <code class="inline-code">const</code> เป็นหลัก ใช้ <code class="inline-code">let</code> เมื่อต้องเปลี่ยนค่า และเลิกใช้ <code class="inline-code">var</code>
                </p>
                <p>
                    งาน Back-End ต้องเจอข้อมูลที่ <strong>ไม่ครบ</strong> บ่อยมาก เพราะ Client อาจไม่ส่งบางค่ามา เครื่องมือ 2 ตัวนี้จึงสำคัญ:
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="22%">ตัวดำเนินการ</th><th>ความหมาย</th></tr>
                    <tr><td><code class="inline-code">a ?? b</code></td><td>ใช้ <code class="inline-code">b</code> เมื่อ <code class="inline-code">a</code> เป็น <code class="inline-code">null</code> หรือ <code class="inline-code">undefined</code> เท่านั้น</td></tr>
                    <tr><td><code class="inline-code">a || b</code></td><td>ใช้ <code class="inline-code">b</code> เมื่อ <code class="inline-code">a</code> เป็นค่าใดก็ตามที่ถือว่าเท็จ รวมถึง <code class="inline-code">0</code> และ <code class="inline-code">""</code> ด้วย</td></tr>
                    <tr><td><code class="inline-code">obj?.key</code></td><td>ถ้า <code class="inline-code">obj</code> ไม่มีค่า ให้ได้ <code class="inline-code">undefined</code> แทนการเกิด Error</td></tr>
                </table>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — คะแนน 0 ที่หายไป</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ข้อมูลที่ Client ส่งมา: นักศึกษาได้ 0 คะแนน และไม่ได้ส่งที่อยู่มา
const body = { name: "สมศักดิ์ ตั้งใจ", score: 0 };

console.log("ใช้ ||  ได้", body.score || 50);   // ผิด! 0 ถูกมองว่าไม่มีค่า
console.log("ใช้ ??  ได้", body.score ?? 50);   // ถูก 0 เป็นคะแนนจริง

console.log("จังหวัด:", body.address?.province);
console.log(`${body.name} ได้ ${body.score} คะแนน`);   // Template Literal ใช้ ` ไม่ใช่ '

try {
  console.log(body.address.province);   // ไม่มี ?. จึงเกิด Error
} catch (err) {
  console.log(err.name + ":", err.message);
}</pre>
</div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> ลบ <code class="inline-code">score: 0</code> ออกจาก <code class="inline-code">body</code> แล้วรันใหม่ <code class="inline-code">||</code> กับ <code class="inline-code">??</code> ให้ผลเหมือนกันหรือต่างกัน เพราะอะไร</div>

                <!-- ===================== 2.2 ===================== -->
                <h4 class="topic-title" id="topic-2-2">เรื่องที่ 2.2: ฟังก์ชันและ Arrow Function</h4>
                <p>
                    <strong>Arrow Function</strong> เขียนสั้นกว่าฟังก์ชันปกติ เหมาะกับฟังก์ชันเล็ก ๆ ที่ส่งให้ฟังก์ชันอื่นเรียก เช่น <code class="inline-code">(req, res) =&gt; { ... }</code> ใน Express ฟังก์ชันที่ถูกส่งไปให้ผู้อื่นเรียกแบบนี้เรียกว่า <strong>Callback</strong>
                </p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — เขียนฟังก์ชัน 3 แบบ</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// 1. ฟังก์ชันปกติ
function add(a, b) {
  return a + b;
}

// 2. Arrow Function แบบย่อ: มีคำสั่งเดียว ไม่ต้องเขียน return
const isPassed = (score) =&gt; score &gt;= 50;

// 3. คืนออบเจกต์ ต้องมีวงเล็บครอบ และกำหนดค่าเริ่มต้นให้พารามิเตอร์ได้
const createError = (message, status = 500) =&gt; ({ status, message });

console.log(add(40, 38));
console.log(isPassed(78), isPassed(47));
console.log(createError("ไม่พบนักศึกษา", 404));
console.log(createError("ระบบขัดข้อง"));

// ลืมวงเล็บ: JavaScript คิดว่า { } คือตัวฟังก์ชัน จึงไม่ได้คืนค่าอะไร
const broken = (name) =&gt; { name };
console.log("ลืมวงเล็บ:", broken("มานี"));</pre>
</div>

                <!-- ===================== 2.3 ===================== -->
                <h4 class="topic-title" id="topic-2-3">เรื่องที่ 2.3: Destructuring, Spread และ Rest</h4>
                <ul style="margin-left: 20px; line-height: 1.8;">
                    <li><strong>Destructuring</strong> ดึงค่าจากออบเจกต์หรืออาร์เรย์มาเป็นตัวแปร เช่น <code class="inline-code">const { name, score } = req.body</code></li>
                    <li><strong>Spread</strong> (<code class="inline-code">...</code> ตอนสร้าง) กระจายค่าเดิมลงในออบเจกต์ใหม่</li>
                    <li><strong>Rest</strong> (<code class="inline-code">...</code> ตอนรับ) เก็บค่าที่เหลือไว้ในตัวแปรเดียว</li>
                </ul>
                <p>สำหรับ Back-End เครื่องมือนี้ช่วยเรื่อง <strong>ความปลอดภัย</strong> โดยตรง คือรับเฉพาะค่าที่อนุญาต และตัดข้อมูลลับออกก่อนส่งกลับ:</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — เลือกรับและเลือกส่งข้อมูล</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// มีคนแอบส่ง role มาด้วย หวังจะเป็นครู
const body = { name: "มานี มีนา", score: 68, role: "teacher" };

// รับเฉพาะค่าที่อนุญาต ค่าอื่นถูกทิ้งไป
const { name, score } = body;
const student = { id: 4, name, score };
console.log("บันทึก:", student);

// แก้คะแนนโดยสร้างออบเจกต์ใหม่ ของเดิมไม่เปลี่ยน
const updated = { ...student, score: 75 };
console.log("เดิม:", student.score, "| ใหม่:", updated.score);

// ตัดข้อมูลลับออกก่อนส่งให้ผู้ใช้
const user = { id: 1, username: "teacher", role: "teacher", password_hash: "$2b$10$..." };
const { password_hash, ...safeUser } = user;
console.log("ส่งกลับ:", safeUser);</pre>
</div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> เปลี่ยนบรรทัดสร้าง <code class="inline-code">student</code> เป็น <code class="inline-code">{ id: 4, ...body }</code> แล้วดูว่าค่าใดหลุดเข้าไปบันทึก นี่คือช่องโหว่ชื่อ <strong>Mass Assignment</strong></div>

                <!-- ===================== 2.4 ===================== -->
                <h4 class="topic-title" id="topic-2-4">เรื่องที่ 2.4: Array Methods กับข้อมูลนักศึกษา</h4>
                <p>ข้อมูลจากฐานข้อมูลมาเป็นอาร์เรย์ของออบเจกต์ คำสั่งเหล่านี้ใช้แทนการเขียน <code class="inline-code">for</code> ได้เกือบทั้งหมด:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="24%">คำสั่ง</th><th width="38%">ใช้ทำอะไร</th><th>ได้อะไรกลับมา</th></tr>
                    <tr><td><code class="inline-code">find()</code></td><td>หาตัวแรกที่ตรงเงื่อนไข</td><td>ข้อมูล 1 ตัว หรือ <code class="inline-code">undefined</code></td></tr>
                    <tr><td><code class="inline-code">filter()</code></td><td>คัดเฉพาะตัวที่ตรงเงื่อนไข</td><td>อาร์เรย์ใหม่ (อาจว่าง <code class="inline-code">[]</code>)</td></tr>
                    <tr><td><code class="inline-code">map()</code></td><td>แปลงทุกตัว</td><td>อาร์เรย์ใหม่ จำนวนเท่าเดิม</td></tr>
                    <tr><td><code class="inline-code">reduce()</code></td><td>รวมทุกตัวเป็นค่าเดียว เช่น ผลรวม</td><td>ค่าเดียว</td></tr>
                    <tr><td><code class="inline-code">some()</code> / <code class="inline-code">every()</code></td><td>มีบางตัว / ทุกตัวตรงเงื่อนไขหรือไม่</td><td><code class="inline-code">true</code> หรือ <code class="inline-code">false</code></td></tr>
                    <tr><td><code class="inline-code">toSorted()</code></td><td>เรียงลำดับ</td><td>อาร์เรย์ใหม่ (Node.js 20 ขึ้นไป)</td></tr>
                </table>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — ประมวลผลคะแนน</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const students = [
  { id: 1, name: "สมชาย ใจดี", score: 85 },
  { id: 2, name: "สมหญิง รักเรียน", score: 92 },
  { id: 3, name: "สมศักดิ์ ตั้งใจ", score: 47 },
  { id: 4, name: "มานี มีนา", score: 68 },
];

console.log("find:", students.find((s) =&gt; s.id === 4));
console.log("filter:", students.filter((s) =&gt; s.score &gt;= 80));
console.log("map:", students.map((s) =&gt; s.name));

const total = students.reduce((sum, s) =&gt; sum + s.score, 0);   // 0 คือค่าเริ่มต้น
console.log("เฉลี่ย:", total / students.length);

console.log("ผ่านทุกคนไหม:", students.every((s) =&gt; s.score &gt;= 50));
console.log("หาไม่พบ:", students.find((s) =&gt; s.id === 99));</pre>
</div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> ใช้ <code class="inline-code">filter</code> ต่อด้วย <code class="inline-code">map</code> ในคำสั่งเดียว ให้ได้รายชื่อเฉพาะคนที่ <strong>ไม่ผ่าน</strong> เป็น <code class="inline-code">[ 'สมศักดิ์ ตั้งใจ' ]</code></div>
                <p><strong>กับดักของการเรียงลำดับ 2 ข้อ:</strong></p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — กับดักของ sort()</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ข้อ 1: ไม่ใส่วิธีเปรียบเทียบ จะเรียงแบบข้อความ ไม่ใช่ตัวเลข
console.log([85, 9, 100].toSorted());
console.log([85, 9, 100].toSorted((a, b) =&gt; a - b));   // น้อยไปมาก
console.log([85, 9, 100].toSorted((a, b) =&gt; b - a));   // มากไปน้อย

// ข้อ 2: sort() แก้อาร์เรย์เดิมด้วย ส่วน toSorted() สร้างใหม่
const scores = [85, 47, 92];
scores.sort((a, b) =&gt; b - a);
console.log("อาร์เรย์เดิมเปลี่ยนไปแล้ว:", scores);

// ชื่อภาษาไทยใช้ localeCompare เพื่อเรียงตามพจนานุกรม
console.log(["เอก", "กานดา", "แก้ว"].toSorted((a, b) =&gt; a.localeCompare(b, "th")));</pre>
</div>
                <p>ข้อมูลในเซิร์ฟเวอร์ถูกใช้ร่วมกันทุกคำขอ ถ้าคำขอหนึ่งใช้ <code class="inline-code">sort()</code> แก้อาร์เรย์กลาง คำขออื่นจะเห็นลำดับเปลี่ยนไปด้วย จึงควรสร้างอาร์เรย์ใหม่เสมอ</p>

                <!-- ===================== 2.5 ===================== -->
                <h4 class="topic-title" id="topic-2-5">เรื่องที่ 2.5: การจัดการ Error</h4>
                <p>
                    เมื่อทำงานต่อไม่ได้ ให้ <code class="inline-code">throw</code> Error ออกไป แล้วให้ผู้เรียกใช้ <code class="inline-code">try...catch</code> รับ เราสร้าง Error ของตัวเองด้วย <code class="inline-code">class</code> เพื่อแนบข้อมูลเพิ่ม เช่น Status Code ที่ควรตอบ:
                </p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — Error ที่บอก Status Code</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>class HttpError extends Error {
  constructor(status, message) {
    super(message);
    this.name = "HttpError";
    this.status = status;
  }
}

const students = [{ id: 1, name: "สมชาย ใจดี", score: 85 }];

function findStudent(id) {
  const student = students.find((s) =&gt; s.id === id);
  if (!student) throw new HttpError(404, `ไม่พบนักศึกษารหัส ${id}`);
  return student;
}

for (const id of [1, 99]) {
  try {
    console.log("พบ:", findStudent(id).name);
  } catch (err) {
    console.log(`ตอบ ${err.status ?? 500}:`, err.message);
  } finally {
    console.log("ค้นหารหัส", id, "เสร็จ");   // ทำเสมอ ไม่ว่าสำเร็จหรือไม่
  }
}</pre>
</div>
                <ul style="margin-left: 20px; line-height: 1.8;">
                    <li>โยนเป็นออบเจกต์ <code class="inline-code">Error</code> เสมอ ไม่โยนข้อความเปล่า เพราะ Error มีตำแหน่งที่เกิด (Stack Trace) ติดมาด้วย</li>
                    <li>อย่าเขียน <code class="inline-code">catch</code> ว่าง ๆ เพราะปัญหาจะหายไปเงียบ ๆ และหาสาเหตุไม่ได้</li>
                </ul>

                <!-- ===================== 2.6 ===================== -->
                <h4 class="topic-title" id="topic-2-6">เรื่องที่ 2.6: แบ่งโค้ดเป็น Module</h4>
                <p>
                    <strong>Module</strong> คือไฟล์ที่ทำหน้าที่เดียว ส่งออกเฉพาะสิ่งที่ให้ไฟล์อื่นใช้ Node.js มี 2 ระบบ:
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="24%">หัวข้อ</th><th>CommonJS (วิชานี้ใช้)</th><th>ES Modules</th></tr>
                    <tr><td>ส่งออก</td><td><code class="inline-code">module.exports = { getGrade }</code></td><td><code class="inline-code">export { getGrade }</code></td></tr>
                    <tr><td>นำเข้า</td><td><code class="inline-code">const { getGrade } = require("./grade")</code></td><td><code class="inline-code">import { getGrade } from "./grade.js"</code></td></tr>
                    <tr><td>นามสกุลไฟล์ตอนนำเข้า</td><td>ละ <code class="inline-code">.js</code> ได้</td><td>ต้องใส่ ไม่เช่นนั้นได้ <code class="inline-code">ERR_MODULE_NOT_FOUND</code></td></tr>
                    <tr><td>เปิดใช้งาน</td><td>ค่าเริ่มต้นของ Node.js</td><td>ตั้ง <code class="inline-code">"type": "module"</code> ใน package.json หรือใช้นามสกุล <code class="inline-code">.mjs</code></td></tr>
                    <tr><td>พบบ่อยใน</td><td>โปรเจกต์ Express จำนวนมาก</td><td>React, Next.js และโปรเจกต์ใหม่</td></tr>
                </table>
                <p>วิชานี้ใช้ CommonJS ให้ตรงกับ Score API ทั้งชุด ส่วน ES Modules ใช้ในวิชา Front-End หลักการเหมือนกัน ต่างที่ไวยากรณ์ <strong>อย่าใช้ปนกันในไฟล์เดียว</strong></p>
                <p>กล่องนี้มี 2 ไฟล์ แบ่งด้วยบรรทัด <code class="inline-code">// ===== ไฟล์: ... =====</code> และรันไฟล์สุดท้าย:</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — 2 ไฟล์ในกล่องเดียว</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ===== ไฟล์: src/lib/grade.js =====
const PASS_SCORE = 50;   // ไม่ได้ส่งออก ไฟล์อื่นมองไม่เห็น

const isPassed = (score) =&gt; score &gt;= PASS_SCORE;
const getResult = (score) =&gt; (isPassed(score) ? "ผ่าน" : "ไม่ผ่าน");

module.exports = { isPassed, getResult };

// ===== ไฟล์: src/app.js =====
const { getResult } = require("./lib/grade");   // ./ คือโฟลเดอร์เดียวกับไฟล์นี้

console.log("78 คะแนน:", getResult(78));
console.log("47 คะแนน:", getResult(47));
console.log("PASS_SCORE:", typeof PASS_SCORE);</pre>
</div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> (1) แก้เป็น <code class="inline-code">require("./grade")</code> แล้วอ่าน Error (2) แก้กลับ แล้วเปลี่ยนเป็น <code class="inline-code">const getResult = require("./lib/grade")</code> (ลืมปีกกา) จะพบ Error ที่เจอบ่อยที่สุดเรื่อง Module</div>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://nodejs.org/api/modules.html" target="_blank" rel="noopener">Node.js: CommonJS modules</a> · <a href="https://nodejs.org/api/esm.html" target="_blank" rel="noopener">Node.js: ECMAScript modules</a></div>

                <!-- ===================== 2.7 ===================== -->
                <h4 class="topic-title" id="topic-2-7">เรื่องที่ 2.7: งานที่ต้องรอ — Promise และ async/await</h4>
                <p>
                    การอ่านฐานข้อมูลใช้เวลา ถ้าเซิร์ฟเวอร์หยุดรอเฉย ๆ คำขอของคนอื่นต้องรอไปด้วย Node.js จึงทำงานแบบ <strong>Asynchronous</strong> คือสั่งงานไว้ ไปทำอย่างอื่นก่อน แล้วกลับมาเมื่อได้ผล สิ่งที่ได้ทันทีคือ <strong>Promise</strong> (ใบรับรองว่าจะมีผลตามมา) ซึ่งมี 3 สถานะ: <strong>pending</strong> กำลังรอ, <strong>fulfilled</strong> สำเร็จ และ <strong>rejected</strong> ล้มเหลว
                </p>
                <p><code class="inline-code">await</code> รอผลของ Promise ก่อนทำบรรทัดถัดไป ใช้ได้ในฟังก์ชันที่มี <code class="inline-code">async</code> และใช้ <code class="inline-code">try...catch</code> จับความล้มเหลวได้ตามปกติ:</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — รอผลจากฐานข้อมูลจำลอง</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const delay = (ms) =&gt; new Promise((resolve) =&gt; setTimeout(resolve, ms));

async function findStudent(id) {
  await delay(300);   // สมมติว่าฐานข้อมูลใช้เวลา 0.3 วินาที
  if (id !== 1) throw new Error(`ไม่พบนักศึกษารหัส ${id}`);
  return { id: 1, name: "สมชาย ใจดี", score: 85 };
}

async function main() {
  console.log("1. เริ่ม");

  const wrong = findStudent(1);   // ลืม await ได้ Promise ไม่ใช่ข้อมูล
  console.log("2. ลืม await:", wrong, "| name:", wrong.name);

  const student = await findStudent(1);
  console.log("4. ใส่ await:", student);

  try {
    await findStudent(99);
  } catch (err) {
    console.log("5. จับ Error ได้:", err.message);
  }
}

main();
console.log("3. บรรทัดนี้ทำก่อน เพราะ main() กำลังรออยู่");</pre>
</div>
                <div class="error-alert-box">
                    <span class="error-title">⚠️ ลืม await เป็นความผิดพลาดอันดับหนึ่งของงาน Back-End</span>
                    <ul style="margin: 10px 0 0 20px;">
                        <li>เห็น <code class="inline-code">Promise { &lt;pending&gt; }</code> ใน Log หรือ API ตอบ <code class="inline-code">{}</code> เปล่า ๆ → ลืม <code class="inline-code">await</code></li>
                        <li><code class="inline-code">TypeError: findAll(...).map is not a function</code> → เรียก <code class="inline-code">.map</code> กับ Promise ต้องเขียน <code class="inline-code">(await findAll()).map(...)</code> หรือแยกเป็นสองบรรทัด</li>
                        <li>ไม่มีใครจับ Error ของ Promise เลย → Node.js หยุดโปรแกรมทันทีด้วย exit code 1</li>
                    </ul>
                </div>
                <p><strong>รอทีละงาน หรือรอพร้อมกัน:</strong> ถ้างานไม่ต้องใช้ผลของกันและกัน ให้เริ่มพร้อมกันด้วย <code class="inline-code">Promise.all()</code></p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit2-promise-all.svg" alt="เปรียบเทียบเวลา รอทีละงาน 3 งาน งานละ 0.3 วินาที รวม 0.9 วินาที กับ Promise.all ที่เริ่มพร้อมกันใช้ 0.3 วินาที" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 2.1:</strong> รอทีละงานเทียบกับ Promise.all
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — จับเวลาเทียบกัน</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const loadStudent = (id) =&gt;
  new Promise((resolve) =&gt; setTimeout(() =&gt; resolve({ id, score: 60 + id }), 300));
const seconds = (start) =&gt; ((Date.now() - start) / 1000).toFixed(1) + " วินาที";

async function main() {
  let start = Date.now();
  for (const id of [1, 2, 3]) {
    await loadStudent(id);   // เสร็จคนหนึ่งจึงเริ่มคนถัดไป
  }
  console.log("รอทีละคน:", seconds(start));

  start = Date.now();
  const students = await Promise.all([1, 2, 3].map(loadStudent));   // เริ่มพร้อมกัน
  console.log("Promise.all:", seconds(start), students);

  // กับดัก: forEach ไม่รอ await ข้างใน
  let count = 0;
  [1, 2, 3].forEach(async (id) =&gt; {
    await loadStudent(id);
    count++;
  });
  console.log("forEach จบแล้ว แต่นับได้", count);
}

main();</pre>
</div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> แก้ส่วน <code class="inline-code">forEach</code> ให้นับได้ 3 โดยเปลี่ยนเป็น <code class="inline-code">for...of</code> หรือ <code class="inline-code">Promise.all</code></div>
                <p>ถ้างานใดใน <code class="inline-code">Promise.all</code> ล้มเหลว จะได้ Error ทันทีทั้งชุด ถ้าต้องการผลของทุกงานแม้บางงานล้มเหลว ใช้ <code class="inline-code">Promise.allSettled()</code> แทน ส่วนกลไกเบื้องหลังที่ชื่อ Event Loop จะเรียนใน <a href="unit3.php">หน่วยที่ 3</a></p>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://developer.mozilla.org/en-US/docs/Learn_web_development/Extensions/Async_JS/Promises" target="_blank" rel="noopener">MDN: How to use promises</a></div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ตัวอย่างการปฏิบัติการทีละขั้นตอน (Step-by-Step Walkthrough)</h3>
                <p>เพิ่มรายงานคะแนนให้โปรเจกต์ <strong>score-api</strong> จากหน่วยที่ 1 โดยแยกหน้าที่ของแต่ละไฟล์ดังภาพ:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit2-modules.svg" alt="แผนผังไฟล์ server.js เรียก studentStore.js ซึ่งอ่านข้อมูลจาก students.js และเรียก summary.js ซึ่งใช้ grade.js โดยหน่วยที่ 7 จะใช้ PostgreSQL แทนไฟล์ข้อมูล" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 2.2:</strong> ไฟล์ในปฏิบัติการและหน้าที่ของแต่ละไฟล์
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>เปิดโปรเจกต์และแตก Branch</strong>
                        <p>เปิด Docker Desktop แล้วเปิด Terminal ในโฟลเดอร์ score-api:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd score-api
git switch main
git switch -c feature/score-report
docker compose up -d
mkdir src/data, src/lib, src/services, src/scripts</pre>
</div>
                        <p>ตรวจว่า <code class="inline-code">http://localhost:4000/api/health</code> ตอบ <code class="inline-code">"status":"ok"</code> ก่อนทำต่อ</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>สร้างข้อมูลตัวอย่างและกฎการตัดเกรด</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/data/students.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ข้อมูลตัวอย่าง (หน่วยที่ 7 จะย้ายไปเก็บใน PostgreSQL)
const students = [
  { id: 1, name: "สมชาย ใจดี", score: 85 },
  { id: 2, name: "สมหญิง รักเรียน", score: 92 },
  { id: 3, name: "สมศักดิ์ ตั้งใจ", score: 47 },
  { id: 4, name: "มานี มีนา", score: 68 },
  { id: 5, name: "ปิติ ชูใจ", score: 76 },
  { id: 6, name: "วีระ กล้าหาญ", score: 58 },
];

module.exports = students;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/lib/grade.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const isValidScore = (score) =&gt; Number.isInteger(score) &amp;&amp; score &gt;= 0 &amp;&amp; score &lt;= 100;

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

module.exports = { isValidScore, getGrade };</pre>
</div>
                        <p><code class="inline-code">Number.isInteger()</code> ตรวจครั้งเดียวได้ทั้งข้อความ <code class="inline-code">"78"</code>, <code class="inline-code">NaN</code>, <code class="inline-code">undefined</code> และทศนิยม ข้อความ Error ใช้ <code class="inline-code">JSON.stringify()</code> เพื่อให้เห็นว่าค่าที่ได้เป็น <code class="inline-code">"78"</code> (ข้อความ) ไม่ใช่ <code class="inline-code">78</code> (ตัวเลข)</p>
                        <p>ถ้าใบงานที่ 1 มี <code class="inline-code">getGrade</code> อยู่ใน <code class="inline-code">server.js</code> ให้ลบฟังก์ชันนั้นแล้วเปลี่ยนมาใช้ <code class="inline-code">require("./lib/grade")</code> กฎการตัดเกรดจะได้มีที่เดียวทั้งโปรเจกต์ (เกรดของไฟล์นี้โยน <code class="inline-code">RangeError</code> แทนการคืนข้อความ ให้ตรวจด้วย <code class="inline-code">isValidScore()</code> ก่อนเรียก)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>เขียนฟังก์ชันสรุปคะแนน</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/lib/summary.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const { getGrade } = require("./grade");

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

module.exports = { withGrade, summarize, topStudents };</pre>
</div>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li>ไฟล์นี้ไม่รู้จัก HTTP และฐานข้อมูล รับข้อมูลเข้าแล้วคืนผลลัพธ์เท่านั้น จึงทดสอบง่าย (จะเขียนทดสอบในหน่วยที่ 9)</li>
                            <li>ต้องจัดการกรณีไม่มีนักศึกษาเลย เพราะ <code class="inline-code">0 / 0</code> ได้ <code class="inline-code">NaN</code> และ <code class="inline-code">Math.max()</code> ที่ไม่มีค่าได้ <code class="inline-code">-Infinity</code></li>
                            <li><code class="inline-code">[grade]: ...</code> คือการใช้ค่าในตัวแปรเป็นชื่อคีย์ ใช้นับจำนวนของแต่ละเกรด</li>
                        </ul>
                        <p>ทดลองรันก่อนใช้จริง:</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">ทดลอง grade.js และ summary.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ===== ไฟล์: src/lib/grade.js =====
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

// ===== ไฟล์: src/try.js =====
const { summarize, topStudents } = require("./lib/summary");

const students = [
  { id: 1, name: "สมชาย ใจดี", score: 85 },
  { id: 3, name: "สมศักดิ์ ตั้งใจ", score: 47 },
  { id: 5, name: "ปิติ ชูใจ", score: 76 },
];

console.log(summarize(students));
console.log(topStudents(students, 2));
console.log("ไม่มีนักศึกษา:", summarize([]));

try {
  summarize([{ id: 9, name: "ทดสอบ", score: "78" }]);   // คะแนนเป็นข้อความ
} catch (err) {
  console.log(err.name + ":", err.message);
}</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>สร้างชั้นอ่านข้อมูลแบบ async</strong>
                        <p><code class="inline-code">studentStore.js</code> จำลองฐานข้อมูลด้วยการหน่วงเวลา 0.2 วินาที ผู้เรียกไม่ต้องรู้ว่าข้อมูลมาจากไหน:</p>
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

module.exports = { HttpError };</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/services/studentStore.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const students = require("../data/students");
const { HttpError } = require("../lib/errors");

// จำลองเวลาที่ฐานข้อมูลใช้ตอบ
const delay = (ms) =&gt; new Promise((resolve) =&gt; setTimeout(resolve, ms));

async function findAll({ minScore = 0 } = {}) {
  await delay(200);
  return students.filter(({ score }) =&gt; score &gt;= minScore);
}

async function findById(id) {
  await delay(200);
  const student = students.find((s) =&gt; s.id === id);
  if (!student) throw new HttpError(404, `ไม่พบนักศึกษารหัส ${id}`);
  return { ...student }; // ส่งสำเนา ป้องกันคนเรียกแก้ข้อมูลต้นฉบับ
}

module.exports = { findAll, findById };</pre>
</div>
                        <p><code class="inline-code">{ minScore = 0 } = {}</code> แปลว่า รับออบเจกต์ที่มี <code class="inline-code">minScore</code> ถ้าไม่ส่งค่านี้ใช้ 0 และถ้าไม่ส่งอะไรเลยก็ไม่เกิด Error</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>สร้างคำสั่งพิมพ์รายงานใน Terminal</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/scripts/report.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const { findAll } = require("../services/studentStore");
const { withGrade, summarize } = require("../lib/summary");

async function main() {
  const students = await findAll();
  console.table(students.map(withGrade));
  console.log("สรุป:", summarize(students));
}

main().catch((err) =&gt; {
  console.error("สร้างรายงานไม่สำเร็จ:", err.message);
  process.exitCode = 1;
});</pre>
</div>
                        <p>เพิ่มคำสั่งใน <code class="inline-code">package.json</code> (อย่าลืมเครื่องหมายจุลภาคหลังบรรทัด <code class="inline-code">start</code>):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">package.json (เฉพาะ scripts)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>  "scripts": {
    "dev": "nodemon --legacy-watch src/server.js",
    "start": "node src/server.js",
    "report": "node src/scripts/report.js"
  }</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec api npm run report</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>┌─────────┬────┬────────────────┬───────┬───────┐
│ (index) │ id │ name           │ score │ grade │
├─────────┼────┼────────────────┼───────┼───────┤
│ 0       │ 1  │ 'สมชาย ใจดี'    │ 85    │ 'A'   │
│ 1       │ 2  │ 'สมหญิง รักเรียน' │ 92    │ 'A'   │
│ 2       │ 3  │ 'สมศักดิ์ ตั้งใจ'   │ 47    │ 'F'   │
│ 3       │ 4  │ 'มานี มีนา'      │ 68    │ 'C'   │
│ 4       │ 5  │ 'ปิติ ชูใจ'       │ 76    │ 'B'   │
│ 5       │ 6  │ 'วีระ กล้าหาญ'   │ 58    │ 'D'   │
└─────────┴────┴────────────────┴───────┴───────┘
สรุป: {
  count: 6,
  average: 71,
  max: 92,
  min: 47,
  passed: 5,
  grades: { A: 2, F: 1, C: 1, B: 1, D: 1 }
}</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">Cannot find module './lib/grade'</code></strong> — เส้นทางเริ่มนับจาก <strong>ไฟล์ที่เขียน require</strong> ไฟล์ใน <code class="inline-code">src/scripts</code> ต้องใช้ <code class="inline-code">../</code> ขึ้นไปหนึ่งชั้นก่อน</li>
                                <li><strong><code class="inline-code">getGrade is not a function</code></strong> — ลืมปีกกาตอน <code class="inline-code">require</code> หรือลืมใส่ชื่อใน <code class="inline-code">module.exports</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>เปิดรายงานเป็น API</strong>
                        <p>เพิ่ม 2 บรรทัดนี้ใต้ <code class="inline-code">require("express")</code> ใน <code class="inline-code">src/server.js</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/server.js (ด้านบน)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const { findAll, findById } = require("./services/studentStore");
const { withGrade, summarize, topStudents } = require("./lib/summary");</pre>
</div>
                        <p>แล้วเพิ่ม 2 เส้นทางนี้ <strong>ก่อน</strong> ส่วนที่ตอบ 404:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/server.js (เพิ่ม)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// สรุปคะแนนทั้งห้อง เช่น /api/report?minScore=50
app.get("/api/report", async (req, res) =&gt; {
  const minScore = Number(req.query.minScore ?? 0);
  if (Number.isNaN(minScore)) {
    return res.status(400).json({ message: "minScore ต้องเป็นตัวเลข" });
  }
  const students = await findAll({ minScore });
  res.json({ summary: summarize(students), top: topStudents(students) });
});

// เปรียบเทียบนักศึกษา 2 คน เช่น /api/compare?a=1&amp;b=4
app.get("/api/compare", async (req, res) =&gt; {
  const ids = [req.query.a, req.query.b].map(Number);
  if (!ids.every(Number.isInteger)) {
    return res.status(400).json({ message: "ต้องระบุ a และ b เป็นรหัสนักศึกษา" });
  }
  try {
    const [a, b] = await Promise.all(ids.map((id) =&gt; findById(id)));
    res.json({ a: withGrade(a), b: withGrade(b), difference: Math.abs(a.score - b.score) });
  } catch (err) {
    if (!err.status) throw err; // Error ที่ไม่รู้จัก ส่งต่อให้ Express ตอบ 500
    res.status(err.status).json({ message: err.message });
  }
});</pre>
</div>
                        <p>ตัวอย่างย่อของทั้งโปรเจกต์ รันในหน้าเว็บได้:</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">Score API ฉบับย่อ (หลายไฟล์)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ===== ไฟล์: src/data/students.js =====
// ข้อมูลตัวอย่าง (หน่วยที่ 7 จะย้ายไปเก็บใน PostgreSQL)
const students = [
  { id: 1, name: "สมชาย ใจดี", score: 85 },
  { id: 2, name: "สมหญิง รักเรียน", score: 92 },
  { id: 3, name: "สมศักดิ์ ตั้งใจ", score: 47 },
  { id: 4, name: "มานี มีนา", score: 68 },
  { id: 5, name: "ปิติ ชูใจ", score: 76 },
  { id: 6, name: "วีระ กล้าหาญ", score: 58 },
];

module.exports = students;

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

// ===== ไฟล์: src/services/studentStore.js =====
const students = require("../data/students");
const { HttpError } = require("../lib/errors");

// จำลองเวลาที่ฐานข้อมูลใช้ตอบ
const delay = (ms) =&gt; new Promise((resolve) =&gt; setTimeout(resolve, ms));

async function findAll({ minScore = 0 } = {}) {
  await delay(200);
  return students.filter(({ score }) =&gt; score &gt;= minScore);
}

async function findById(id) {
  await delay(200);
  const student = students.find((s) =&gt; s.id === id);
  if (!student) throw new HttpError(404, `ไม่พบนักศึกษารหัส ${id}`);
  return { ...student }; // ส่งสำเนา ป้องกันคนเรียกแก้ข้อมูลต้นฉบับ
}

module.exports = { findAll, findById };

// ===== ไฟล์: src/server.js =====
const express = require("express");
const { findAll, findById } = require("./services/studentStore");
const { withGrade, summarize, topStudents } = require("./lib/summary");

const app = express();

// สรุปคะแนนทั้งห้อง เช่น /api/report?minScore=50
app.get("/api/report", async (req, res) =&gt; {
  const minScore = Number(req.query.minScore ?? 0);
  if (Number.isNaN(minScore)) {
    return res.status(400).json({ message: "minScore ต้องเป็นตัวเลข" });
  }
  const students = await findAll({ minScore });
  res.json({ summary: summarize(students), top: topStudents(students) });
});

// เปรียบเทียบนักศึกษา 2 คน เช่น /api/compare?a=1&amp;b=4
app.get("/api/compare", async (req, res) =&gt; {
  const ids = [req.query.a, req.query.b].map(Number);
  if (!ids.every(Number.isInteger)) {
    return res.status(400).json({ message: "ต้องระบุ a และ b เป็นรหัสนักศึกษา" });
  }
  try {
    const [a, b] = await Promise.all(ids.map((id) =&gt; findById(id)));
    res.json({ a: withGrade(a), b: withGrade(b), difference: Math.abs(a.score - b.score) });
  } catch (err) {
    if (!err.status) throw err; // Error ที่ไม่รู้จัก ส่งต่อให้ Express ตอบ 500
    res.status(err.status).json({ message: err.message });
  }
});

app.listen(4000, () =&gt; console.log("Score API ทำงานที่ http://localhost:4000"));

// 📮 GET /api/report
// 📮 GET /api/report?minScore=60
// 📮 GET /api/report?minScore=abc
// 📮 GET /api/compare?a=1&amp;b=4
// 📮 GET /api/compare?a=1&amp;b=99
// 📮 GET /api/compare?a=1</pre>
</div>
                        <p>ทดสอบโปรเจกต์จริงด้วย Postman ให้ได้ผลตามนี้:</p>
                        <table class="grading-table" style="margin: 15px 0;">
                            <tr style="background:#f1f5f9;"><th width="46%">คำขอ</th><th>ต้องได้</th></tr>
                            <tr><td><code class="inline-code">GET /api/report</code></td><td>200 มี <code class="inline-code">count: 6</code>, <code class="inline-code">average: 71</code> และ 3 อันดับแรก</td></tr>
                            <tr><td><code class="inline-code">GET /api/report?minScore=60</code></td><td>200 มี <code class="inline-code">count: 4</code>, <code class="inline-code">average: 80.25</code></td></tr>
                            <tr><td><code class="inline-code">GET /api/report?minScore=abc</code></td><td>400 <code class="inline-code">minScore ต้องเป็นตัวเลข</code></td></tr>
                            <tr><td><code class="inline-code">GET /api/compare?a=1&amp;b=4</code></td><td>200 มี <code class="inline-code">difference: 17</code></td></tr>
                            <tr><td><code class="inline-code">GET /api/compare?a=1&amp;b=99</code></td><td>404 <code class="inline-code">ไม่พบนักศึกษารหัส 99</code></td></tr>
                            <tr><td><code class="inline-code">GET /api/compare?a=1</code></td><td>400 ต้องระบุ a และ b</td></tr>
                        </table>
                        <p><code class="inline-code">/api/compare</code> อ่านข้อมูล 2 คน คนละ 0.2 วินาที แต่ตอบใน 0.21 วินาที ไม่ใช่ 0.4 เพราะใช้ <code class="inline-code">Promise.all</code> ดูเวลาได้ที่มุมขวาของผลลัพธ์ใน Postman</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>บันทึกงานและส่งขึ้น GitHub</strong>
                        <p>เพิ่ม <code class="inline-code">/api/report</code> และ <code class="inline-code">/api/compare</code> ในตาราง Endpoint ของ <code class="inline-code">README.md</code> แล้ว:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git status
git add .
git commit -m "feat: add score report and compare endpoints"
git switch main
git merge feature/score-report
git push</pre>
</div>
                    </div>
                </div>

            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล (Assignment)</h3>
                <p><strong>ใบงานที่ 2: ค้นหาและจัดอันดับนักศึกษา</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> ทำงานบน Branch ใหม่ชื่อ <code class="inline-code">feature/assignment-2</code> แล้ว:</p>
                <ul style="margin-left: 20px;">
                    <li>เพิ่มข้อมูลสมมติใน <code class="inline-code">students.js</code> ให้ครบ 10 คน (ห้ามใช้ชื่อและคะแนนจริงของเพื่อน)</li>
                    <li>เพิ่มฟังก์ชัน async ชื่อ <code class="inline-code">search({ q, sort })</code> ใน <code class="inline-code">studentStore.js</code>: <code class="inline-code">q</code> ค้นจากบางส่วนของชื่อ, <code class="inline-code">sort</code> เป็น <code class="inline-code">name</code> หรือ <code class="inline-code">score</code> (คะแนนมากไปน้อย) โดยไม่ทำให้ข้อมูลต้นฉบับเปลี่ยนลำดับ</li>
                    <li>เพิ่ม <code class="inline-code">GET /api/search?q=สม&amp;sort=score</code> ตอบ <code class="inline-code">{ count, students }</code> แต่ละคนมีเกรด ถ้า <code class="inline-code">sort</code> เป็นค่าอื่นให้ตอบ 400 ถ้าค้นไม่พบให้ตอบ 200 พร้อมอาร์เรย์ว่าง</li>
                    <li>commit, merge เข้า main, push และส่งลิงก์ GitHub พร้อมภาพหน้าจอ Postman 4 ภาพ: ค้นพบ, เรียงตามคะแนน, ค้นไม่พบ และ 400</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• ใช้ Array Methods ค้นหาและเรียงลำดับถูกต้อง ไม่แก้ข้อมูลต้นฉบับ (1 คะแนน)</li>
                    <li>• ใช้ async/await ถูกต้อง ไม่มี Promise ค้างหรือลืม <code class="inline-code">await</code> (1 คะแนน)</li>
                    <li>• ตอบ Status Code ถูกต้องครบทั้ง 4 กรณี (1 คะแนน)</li>
                    <li>• วางโค้ดถูกไฟล์ตามหน้าที่ ไม่เขียนกฎการตัดเกรดซ้ำ (1 คะแนน)</li>
                    <li>• อธิบายโค้ดของตนเองได้ ใช้ Git ถูกขั้นตอน และส่งตรงเวลา (1 คะแนน)</li>
                </ul>
            </section>

            <div class="link-course-box">
                ➡️ <strong>หน่วยถัดไป:</strong> <a href="unit3.php">หน่วยที่ 3: Node.js Fundamentals &amp; Core Modules</a> เรียนกลไก Event Loop อ่านเขียนไฟล์ และเก็บค่าตั้งค่าใน Environment Variables
            </div>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/node-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/node-runner.js"); ?>"></script>
</body>

</html>
