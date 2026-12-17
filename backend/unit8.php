<?php
$base_dir = "../";
$active_nav = "backend";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 8: User Authentication &amp; Security (JWT)</title>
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
            <h2>หน่วยที่ 8: User Authentication &amp; Security (JWT)</h2>
            <p>สัปดาห์ที่ 11–12 | เวลาเรียน 10 ชั่วโมง (ทฤษฎี 2 ชม. ปฏิบัติ 8 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p>หน่วยนี้แยก <strong>การยืนยันตัวตน</strong> (คุณคือใคร) ออกจาก <strong>การตรวจสิทธิ์</strong> (คุณทำได้หรือไม่) เก็บรหัสผ่านด้วย <strong>bcrypt</strong> และใช้ <strong>JWT</strong> แทนการส่งรหัสผ่านซ้ำทุกคำขอ</p>
                    <p>ในปฏิบัติการ <strong>Score API</strong> จะมีระบบสมัครสมาชิกและเข้าสู่ระบบ ทุกคนดูคะแนนได้ แต่เฉพาะ <strong>ครู</strong> เท่านั้นที่เพิ่ม แก้ หรือลบได้ และบันทึกว่าใครเป็นผู้แก้</p>
                </div>
            </section>

            <div class="link-course-box">
                🔗 <strong>เรียนร่วมกับวิชาอื่นอย่างไร</strong>
                <ul style="margin: 8px 0 0 20px; line-height: 1.8;">
                    <li><strong>ถ้าเรียนพร้อม Front-End:</strong> เส้นทาง <code class="inline-code">/api/login</code>, <code class="inline-code">/api/register</code>, <code class="inline-code">/api/profile</code> และบัญชีทดสอบ <code class="inline-code">teacher</code> ตรงกับที่ใช้ใน <a href="../frontend/unit6.php">Front-End หน่วยที่ 6</a></li>
                    <li><strong>ถ้าเรียน Back-End ก่อน:</strong> ทดสอบด้วย Swagger UI และ Postman ได้ครบ เทอมหน้านำ API นี้ไปต่อกับหน้าเว็บได้ทันที</li>
                    <li><strong>กับวิชาฐานข้อมูล:</strong> ตาราง <code class="inline-code">users</code> และการเพิ่มคอลัมน์ด้วย <code class="inline-code">ALTER TABLE</code> โดยไม่ลบข้อมูลเดิม</li>
                </ul>
            </div>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายความต่างของ Authentication กับ Authorization และเลือกตอบ 401 หรือ 403 ได้<br>2. อธิบายเหตุผลที่ต้องแฮชรหัสผ่านและบทบาทของ Salt ได้<br>3. อธิบายส่วนประกอบของ JWT และเปรียบเทียบกับ Session ได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. สร้างระบบสมัครสมาชิกและเข้าสู่ระบบด้วย bcrypt และ JWT ได้<br>2. ป้องกันเส้นทางด้วย Middleware ตามสิทธิ์ของผู้ใช้ได้<br>3. จำกัดจำนวนครั้งในการเข้าสู่ระบบได้<br>4. ทดสอบกรณีไม่มีสิทธิ์ด้วย Postman ได้ครบถ้วน</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. รักษาความลับของรหัสผ่าน กุญแจ และข้อมูลส่วนบุคคลของผู้ใช้<br>2. ทดสอบความปลอดภัยเฉพาะกับระบบที่ตนได้รับอนุญาต</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 8</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-8-1">เรื่องที่ 8.1: ยืนยันตัวตนกับตรวจสิทธิ์</a></li>
                    <li><a href="#topic-8-2">เรื่องที่ 8.2: เก็บรหัสผ่านด้วยการแฮช</a></li>
                    <li><a href="#topic-8-3">เรื่องที่ 8.3: JSON Web Token (JWT)</a></li>
                    <li><a href="#topic-8-4">เรื่องที่ 8.4: Session กับ Token และที่เก็บฝั่งผู้ใช้</a></li>
                    <li><a href="#topic-8-5">เรื่องที่ 8.5: ป้องกันเส้นทางด้วย Middleware</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: เพิ่มระบบเข้าสู่ระบบและสิทธิ์ใน Score API (8 ขั้นตอน)</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>กล่องโค้ดที่มีปุ่ม <strong style="color:#15803d;">▶ Try it Yourself</strong> แก้ไขแล้วกดรันได้ในหน้านี้ทันที ถ้าแก้จนสับสนให้กด <strong>↺ คืนค่าเดิม</strong></p>
                <p>ปุ่มคำขอที่มี <code class="inline-code">&#123;&#123;token&#125;&#125;</code> จะแนบ Token ล่าสุดที่ได้จากการเข้าสู่ระบบในกล่องเดียวกันให้อัตโนมัติ</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <!-- ===================== 8.1 ===================== -->
                <h4 class="topic-title" id="topic-8-1">เรื่องที่ 8.1: ยืนยันตัวตนกับตรวจสิทธิ์</h4>
                <p>ตอนนี้ใครก็ลบนักศึกษาใน Score API ได้ การป้องกันมี 2 ขั้น และ <strong>ต้องทำทั้งสองขั้น</strong>:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="24%"></th><th>Authentication (ยืนยันตัวตน)</th><th>Authorization (ตรวจสิทธิ์)</th></tr>
                    <tr><td>คำถาม</td><td>คุณคือใคร</td><td>คุณทำสิ่งนี้ได้หรือไม่</td></tr>
                    <tr><td>ตรวจจาก</td><td>รหัสผ่าน หรือ Token</td><td>สิทธิ์ (Role) หรือความเป็นเจ้าของข้อมูล</td></tr>
                    <tr><td>ไม่ผ่านตอบ</td><td><strong>401</strong> ให้เข้าสู่ระบบก่อน</td><td><strong>403</strong> รู้ว่าเป็นใคร แต่ไม่อนุญาต</td></tr>
                    <tr><td>ตัวอย่าง</td><td>ครูเข้าสู่ระบบด้วยชื่อและรหัสผ่าน</td><td>นักศึกษาแก้คะแนนไม่ได้</td></tr>
                </table>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit8-flow.svg" alt="ผู้ใช้ส่งรหัสผ่านครั้งเดียว ได้ Token แล้วแนบ Token ในคำขอถัดไป เซิร์ฟเวอร์ตรวจ requireAuth และ requireRole ก่อนถึงข้อมูล" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 8.1:</strong> ส่งรหัสผ่านครั้งเดียว แล้วใช้ Token แทน
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>การซ่อนปุ่มบนหน้าเว็บ <strong>ไม่ใช่การป้องกัน</strong> เพราะใครก็ส่งคำขอจาก Postman ได้ การตรวจจริงต้องอยู่ที่เซิร์ฟเวอร์เสมอ</p>

                <!-- ===================== 8.2 ===================== -->
                <h4 class="topic-title" id="topic-8-2">เรื่องที่ 8.2: เก็บรหัสผ่านด้วยการแฮช</h4>
                <p>
                    ถ้าฐานข้อมูลรั่ว รหัสผ่านที่เก็บตรง ๆ จะถูกนำไปใช้กับเว็บอื่นทันที จึงเก็บเฉพาะ <strong>ค่าแฮช (Hash)</strong> ซึ่งแปลงกลับไม่ได้ ต่างจากการเข้ารหัส (Encryption) ที่ถอดกลับได้เมื่อมีกุญแจ แพ็กเกจ <code class="inline-code">bcryptjs</code> ใส่ <strong>Salt</strong> (ค่าสุ่ม) ให้ทุกครั้ง รหัสเดียวกันจึงได้ค่าต่างกัน:
                </p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — แฮชและเทียบรหัสผ่าน</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const crypto = require("node:crypto");
const bcrypt = require("bcryptjs");

async function main() {
  // SHA-256 เร็วและได้ค่าเดิมเสมอ จึงไม่เหมาะกับรหัสผ่าน
  const sha = (text) =&gt; crypto.createHash("sha256").update(text).digest("hex").slice(0, 16);
  console.log("SHA-256:", sha("123456"), sha("123456"));

  // bcrypt ช้าโดยตั้งใจ และใส่ Salt ให้ต่างกันทุกครั้ง
  const somchai = await bcrypt.hash("123456", 10);
  const manee = await bcrypt.hash("123456", 10);
  console.log("bcrypt เหมือนกันหรือไม่:", somchai === manee);
  console.log("ความยาว:", somchai.length, "ขึ้นต้น:", somchai.slice(0, 7));

  console.log("รหัสถูก:", await bcrypt.compare("123456", somchai));
  console.log("รหัสผิด:", await bcrypt.compare("1234567", somchai));
}

main();</pre>
</div>
                <ul style="margin-left: 20px; line-height: 1.8;">
                    <li>ในค่าแฮช <code class="inline-code">$2b$10$…</code> เลข <strong>10</strong> คือ Cost เพิ่มทีละ 1 จะช้าลง 2 เท่า ทำให้ผู้โจมตีเดาได้ช้าลง</li>
                    <li>Salt อยู่ในค่าแฮชแล้ว ไม่ต้องสร้างคอลัมน์แยก</li>
                    <li>bcrypt ใช้เพียง <strong>72 ไบต์แรก</strong> อักษรไทย 1 ตัวใช้ 3 ไบต์ จึงต้องจำกัดความยาว</li>
                    <li>กำหนดความยาวอย่างน้อย 8 ตัว ให้ผลดีกว่าการบังคับใส่อักขระพิเศษแล้วผู้ใช้จดไว้หน้าจอ</li>
                </ul>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://cheatsheetseries.owasp.org/cheatsheets/Password_Storage_Cheat_Sheet.html" target="_blank" rel="noopener">OWASP: Password Storage</a> (แนะนำ Argon2id สำหรับระบบใหม่ และ bcrypt เป็นทางเลือกที่ใช้กันแพร่หลาย)</div>

                <!-- ===================== 8.3 ===================== -->
                <h4 class="topic-title" id="topic-8-3">เรื่องที่ 8.3: JSON Web Token (JWT)</h4>
                <p>
                    HTTP ไม่จำว่าคำขอก่อนหน้ามาจากใคร เมื่อเข้าสู่ระบบสำเร็จ เซิร์ฟเวอร์จึงออก <strong>JWT</strong> ให้แนบมากับคำขอถัดไป JWT เป็นข้อความ 3 ส่วนคั่นด้วยจุด:
                </p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit8-jwt.svg" alt="JWT มี Header บอกอัลกอริทึม Payload เก็บข้อมูลผู้ใช้ที่ใครก็อ่านได้ และ Signature ที่สร้างได้เฉพาะผู้มี JWT_SECRET" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 8.2:</strong> ส่วนประกอบของ JWT
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>ลองอ่านและปลอมแปลง Token:</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — เซ็น อ่าน และปลอม Token</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const jwt = require("jsonwebtoken");
const SECRET = "ตัวอย่างกุญแจ-ห้ามใช้จริง-0123456789";

const token = jwt.sign({ sub: 2, name: "สมชาย", role: "student" }, SECRET, { expiresIn: "1h" });
const [header, payload, signature] = token.split(".");

// ใครก็อ่าน Payload ได้ โดยไม่ต้องมีกุญแจ
const data = JSON.parse(Buffer.from(payload, "base64url").toString());
console.log("อ่านได้เลย:", data.name, data.role, "อายุ", data.exp - data.iat, "วินาที");
console.log("ตรวจแล้วเป็น:", jwt.verify(token, SECRET).role);

// แก้สิทธิ์เป็นครู แล้วใช้ลายเซ็นเดิม
const fake = Buffer.from(JSON.stringify({ ...data, role: "teacher" })).toString("base64url");
const tests = {
  "แก้ Payload": [header, fake, signature].join("."),
  "เซ็นด้วยกุญแจอื่น": jwt.sign({ sub: 2, role: "teacher" }, "เดากุญแจ"),
  "หมดอายุ": jwt.sign({ sub: 2, role: "student" }, SECRET, { expiresIn: -1 }),
  "ไม่ใช่ Token": "abc",
};
for (const [name, value] of Object.entries(tests)) {
  try {
    jwt.verify(value, SECRET);
    console.log(name, "→ ผ่าน");
  } catch (err) {
    console.log(name, "→", err.message);
  }
}</pre>
</div>
                <ul style="margin-left: 20px; line-height: 1.8;">
                    <li>ห้ามใส่รหัสผ่าน เลขบัตรประชาชน หรือข้อมูลลับใน Payload</li>
                    <li><code class="inline-code">JWT_SECRET</code> ต้องเป็นค่าสุ่มที่ยาว เก็บใน <code class="inline-code">.env</code> ถ้ารั่ว ใครก็ออก Token เป็นครูได้</li>
                    <li>กำหนดอายุเสมอ เพราะ JWT ที่ออกไปแล้ว <strong>เรียกคืนไม่ได้</strong> จนกว่าจะหมดอายุ แม้เปลี่ยนสิทธิ์ของผู้ใช้แล้ว</li>
                </ul>

                <!-- ===================== 8.4 ===================== -->
                <h4 class="topic-title" id="topic-8-4">เรื่องที่ 8.4: Session กับ Token และที่เก็บฝั่งผู้ใช้</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="22%">เรื่อง</th><th>Session</th><th>JWT</th></tr>
                    <tr><td>เซิร์ฟเวอร์เก็บอะไร</td><td>เก็บว่าใครเข้าสู่ระบบอยู่ (ในฐานข้อมูลหรือ Redis)</td><td>ไม่ต้องเก็บ ตรวจลายเซ็นได้เลย</td></tr>
                    <tr><td>ผู้ใช้ถืออะไร</td><td>รหัสสุ่มที่ไม่มีความหมาย</td><td>ข้อมูลผู้ใช้พร้อมลายเซ็น</td></tr>
                    <tr><td>ออกจากระบบทันที</td><td>ทำได้ ลบ Session</td><td>ทำไม่ได้ในตัว ต้องรอหมดอายุ</td></tr>
                    <tr><td>เหมาะกับ</td><td>เว็บที่หน้าและหลังบ้านอยู่ด้วยกัน</td><td>API ที่มีผู้เรียกหลายแบบ เช่น เว็บ มือถือ</td></tr>
                </table>
                <p>ไม่ว่าแบบใด หน้าเว็บต้องเลือกที่เก็บ:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="22%">ที่เก็บ</th><th>ข้อควรรู้</th></tr>
                    <tr><td><code class="inline-code">localStorage</code></td><td>ใช้ง่าย แต่ JavaScript ทุกตัวบนหน้าอ่านได้ ถ้ามีช่องโหว่ XSS จะถูกขโมย</td></tr>
                    <tr><td>Cookie แบบ <code class="inline-code">HttpOnly</code></td><td>JavaScript อ่านไม่ได้ แต่เบราว์เซอร์ส่งให้อัตโนมัติ จึงต้องตั้ง <code class="inline-code">SameSite</code> กันเว็บอื่นส่งคำขอแทน (CSRF) และ <code class="inline-code">Secure</code> ให้ส่งผ่าน HTTPS เท่านั้น</td></tr>
                </table>
                <p>วิชา Front-End ใช้ทั้งสองแบบ: <a href="../frontend/unit6.php">หน่วยที่ 6</a> เก็บใน <code class="inline-code">localStorage</code> แล้ว <a href="../frontend/unit7.php">หน่วยที่ 7</a> ปรับเป็น Cookie แบบ <code class="inline-code">HttpOnly</code> โดย Score API <strong>ไม่ต้องแก้</strong></p>

                <!-- ===================== 8.5 ===================== -->
                <h4 class="topic-title" id="topic-8-5">เรื่องที่ 8.5: ป้องกันเส้นทางด้วย Middleware</h4>
                <p>
                    ใช้ Middleware จากหน่วยที่ 5 ต่อกัน 2 ตัว กดปุ่มตามลำดับ คำว่า <code class="inline-code">&#123;&#123;token&#125;&#125;</code> จะถูกแทนด้วย Token ล่าสุดที่ได้จากการเข้าสู่ระบบ:
                </p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — requireAuth และ requireRole</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const express = require("express");
const bcrypt = require("bcryptjs");
const jwt = require("jsonwebtoken");
const app = express();
app.use(express.json());

const SECRET = "ตัวอย่างกุญแจ-ห้ามใช้จริง-0123456789";
const users = [];
async function seed() {
  users.push({ id: 1, username: "teacher", role: "teacher", hash: await bcrypt.hash("password123", 10) });
  users.push({ id: 2, username: "student", role: "student", hash: await bcrypt.hash("password123", 10) });
}

app.post("/api/login", async (req, res) =&gt; {
  const { username, password } = req.body;
  const user = users.find((u) =&gt; u.username === username);
  if (!user || !(await bcrypt.compare(String(password), user.hash))) {
    return res.status(401).json({ message: "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง" });
  }
  res.json({ token: jwt.sign({ sub: user.id, role: user.role }, SECRET, { expiresIn: "1h" }) });
});

function requireAuth(req, res, next) {
  const [type, token] = (req.headers.authorization ?? "").split(" ");
  if (type !== "Bearer") return res.status(401).json({ message: "กรุณาเข้าสู่ระบบ" });
  try {
    req.user = jwt.verify(token, SECRET, { algorithms: ["HS256"] });
  } catch {
    return res.status(401).json({ message: "Token ไม่ถูกต้องหรือหมดอายุ" });
  }
  next();
}

const requireRole = (role) =&gt; (req, res, next) =&gt; {
  if (req.user.role !== role) return res.status(403).json({ message: "คุณไม่มีสิทธิ์ทำรายการนี้" });
  next();
};

app.get("/api/students/4", (req, res) =&gt; res.json({ id: 4, name: "มานี มีนา", score: 68 }));
app.delete("/api/students/4", requireAuth, requireRole("teacher"), (req, res) =&gt; res.status(204).end());

seed().then(() =&gt; app.listen(4000, () =&gt; console.log("พร้อมที่พอร์ต 4000")));

// 📮 GET /api/students/4
// 📮 DELETE /api/students/4
// 📮 POST /api/login {"username":"student","password":"1234"}
// 📮 POST /api/login {"username":"student","password":"password123"}
// 📮 DELETE /api/students/4 [Authorization: Bearer {{token}}]
// 📮 POST /api/login {"username":"teacher","password":"password123"}
// 📮 DELETE /api/students/4 [Authorization: Bearer {{token}}]
// 📮 DELETE /api/students/4 [Authorization: Bearer abc.def.ghi]</pre>
</div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> ลบ <code class="inline-code">requireRole("teacher")</code> ออก แล้วลบข้อมูลด้วยบัญชีนักศึกษา จะเห็นว่าการเข้าสู่ระบบอย่างเดียวไม่พอ</div>
                <p>จุดที่มักพลาดในระบบเข้าสู่ระบบ:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="46%">ช่องโหว่</th><th>วิธีป้องกันใน Score API</th></tr>
                    <tr><td>ตอบ “ไม่พบชื่อผู้ใช้” ทำให้รู้ว่าชื่อใดมีจริง</td><td>ใช้ข้อความเดียวกัน และเทียบแฮชทุกครั้งให้ใช้เวลาใกล้เคียงกัน</td></tr>
                    <tr><td>ลองรหัสผ่านไปเรื่อย ๆ</td><td>จำกัดจำนวนครั้ง เกินแล้วตอบ <strong>429</strong></td></tr>
                    <tr><td>ส่ง <code class="inline-code">"role": "teacher"</code> มาตอนสมัคร</td><td>กำหนดสิทธิ์ที่เซิร์ฟเวอร์ ไม่อ่านจาก Body</td></tr>
                    <tr><td>ค่าแฮชหลุดไปกับคำตอบ</td><td>ระบุคอลัมน์ใน <code class="inline-code">SELECT</code> และ <code class="inline-code">RETURNING</code> ไม่ส่งทั้งแถว</td></tr>
                    <tr><td>แก้รหัสใน URL เพื่อดูข้อมูลของคนอื่น</td><td>ตรวจความเป็นเจ้าของด้วย ไม่ใช่แค่ Role (ใบงานที่ 8)</td></tr>
                </table>
                <p>ระบบจริงต้องใช้ <strong>HTTPS</strong> เสมอ เพราะ HTTP ส่งรหัสผ่านและ Token เป็นข้อความที่อ่านได้ระหว่างทาง</p>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://owasp.org/API-Security/editions/2023/en/0x11-t10/" target="_blank" rel="noopener">OWASP API Security Top 10</a></div>

                <div class="link-course-box">
                    🔷 <strong>เทียบกับ TypeScript (อ่านเสริม ไม่มีคะแนน)</strong>
                    <p>Express ไม่รู้จัก <code class="inline-code">req.user</code> ใน TypeScript จึงต้องประกาศเพิ่ม แล้วโค้ดที่ลืมตรวจการเข้าสู่ระบบจะขึ้นเตือน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">TypeScript — ประกาศ req.user (เทียบเท่านั้น)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>interface AuthUser { sub: number; role: "teacher" | "student" }

declare global {
  namespace Express {
    interface Request { user?: AuthUser }
  }
}

app.get("/api/profile", (req, res) =&gt; {
  res.json({ id: req.user.sub });
  //             ~~~~~~~~ 'req.user' is possibly 'undefined'.
});</pre>
</div>
                </div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ตัวอย่างการปฏิบัติการทีละขั้นตอน (Step-by-Step Walkthrough)</h3>
                <p>ทำต่อจากโปรเจกต์ <strong>score-api</strong> ของหน่วยที่ 7 โดยไม่ลบข้อมูลเดิม (ขั้นตอนที่ 1–4 ในสัปดาห์แรก ที่เหลือในสัปดาห์ที่สอง):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">โครงสร้างไฟล์</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>score-api/
├── db/04-users.sql            ← ใหม่: ตารางผู้ใช้ และผู้แก้คะแนน
├── openapi.yaml, redocly.yaml ← แก้: เส้นทางใหม่ และการเข้าสู่ระบบ
├── postman/score-api.json     ← แก้: 14 คำขอ
├── .env, .env.example         ← แก้: JWT_SECRET
└── src/
    ├── app.js, config.js      ← แก้เล็กน้อย
    ├── lib/token.js           ← ใหม่: ออกและตรวจ Token
    ├── lib/validate.js        ← แก้: กฎของผู้ใช้
    ├── middleware/auth.js     ← ใหม่: requireAuth, requireRole
    ├── middleware/loginLimiter.js  ← ใหม่: จำกัดจำนวนครั้ง
    ├── routes/auth.js         ← ใหม่: register, login, profile
    ├── routes/students.js     ← แก้: เฉพาะครูแก้ได้
    ├── routes/system.js       ← แก้: ลบ /profile ตัวอย่าง
    └── services/userStore.js, studentStore.js   ← ใหม่ / แก้</pre>
</div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>แตก Branch ติดตั้งแพ็กเกจ และสร้างกุญแจ</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch main
git switch -c feature/auth
docker compose up -d
docker compose exec api npm install bcryptjs jsonwebtoken express-rate-limit</pre>
</div>
                        <p>สร้างกุญแจแบบสุ่ม แล้วนำผลลัพธ์ไปใส่ใน <code class="inline-code">.env</code> ที่บรรทัด <code class="inline-code">JWT_SECRET=</code> แต่ละคนต้องใช้ค่าของตนเอง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec api node -e "console.log(require('crypto').randomBytes(48).toString('base64url'))"</pre>
</div>
                        <p>เพิ่มใน <code class="inline-code">.env.example</code> โดย <strong>ไม่ใส่ค่า</strong> เพราะไฟล์นี้ขึ้น Git:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.env.example (เพิ่ม)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ใช้เซ็น Token ต้องเป็นค่าสุ่มอย่างน้อย 32 ตัวอักษร และห้ามเปิดเผย
JWT_SECRET=</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>เพิ่มตารางผู้ใช้โดยไม่ลบข้อมูลเดิม</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">db/04-users.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- บัญชีผู้ใช้ และบันทึกว่าใครแก้คะแนน
CREATE TABLE users (
  id            INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  username      VARCHAR(20)  NOT NULL UNIQUE,
  password_hash VARCHAR(60)  NOT NULL,   -- ค่าแฮชจาก bcrypt ห้ามเก็บรหัสผ่านจริง
  name          VARCHAR(100) NOT NULL,
  role          VARCHAR(10)  NOT NULL DEFAULT 'student' CHECK (role IN ('teacher', 'student')),
  created_at    TIMESTAMPTZ  NOT NULL DEFAULT now()
);

ALTER TABLE score_logs
  ADD COLUMN changed_by INTEGER REFERENCES users (id) ON DELETE SET NULL;

-- บัญชีสำหรับทดสอบในเครื่องเท่านั้น รหัสผ่านทั้งสองบัญชีคือ password123
INSERT INTO users (username, password_hash, name, role) VALUES
  ('teacher', '$2b$10$17bkm5ZyrZX2eRvcRZyhy.JBc68J9gTbGF1d2WBWmuYLui0jGxEJy', 'ครูสมศรี สอนดี', 'teacher'),
  ('student', '$2b$10$KkFJKooIaGBonjzngvEt2OgYfwUguAYr8JwdNdImkyIHj8MfbAwNK', 'สมชาย ใจดี', 'student');</pre>
</div>
                        <p>PostgreSQL รันไฟล์ในโฟลเดอร์ <code class="inline-code">db</code> เองเฉพาะครั้งแรก ฐานข้อมูลที่มีอยู่แล้วจึงต้องสั่งรันเอง <strong>ครั้งเดียว</strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec db psql -U score_app -d score_db -f /docker-entrypoint-initdb.d/04-users.sql
docker compose exec db psql -U score_app -d score_db -c "SELECT id, username, role FROM users"</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (คำสั่งที่สอง)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre> id | username |  role   
----+----------+---------
  1 | teacher  | teacher
  2 | student  | student
(2 rows)</pre>
</div>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li>เลข <code class="inline-code">04</code> เว้น <code class="inline-code">03</code> ไว้ให้ตารางการเข้าเรียนในใบงานที่ 7</li>
                            <li>บัญชีครูมาจากไฟล์นี้เท่านั้น การสมัครผ่าน API ได้สิทธิ์ <code class="inline-code">student</code> เสมอ ถ้าต้องการเปลี่ยนสิทธิ์ ให้ผู้ดูแลใช้ <code class="inline-code">UPDATE users SET role = 'teacher' WHERE username = '…'</code></li>
                        </ul>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>เพิ่มการเข้าสู่ระบบในสัญญา</strong>
                        <p>กำหนดให้ <strong>ทุกเส้นทางต้องเข้าสู่ระบบเป็นค่าเริ่มต้น</strong> แล้วเปิดเฉพาะเส้นทางที่ตั้งใจ ถ้าลืม ผลคือล็อกไว้ ซึ่งปลอดภัยกว่าเปิดไว้ เพิ่มก่อน <code class="inline-code">tags</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">openapi.yaml (ก่อน tags)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ค่าเริ่มต้นคือต้องเข้าสู่ระบบ เส้นทางที่เปิดให้ทุกคนระบุ security: [] เอง
security:
  - bearerAuth: []</pre>
</div>
                        <p>เพิ่มใน <code class="inline-code">tags</code> และเพิ่ม 3 เส้นทางใหม่เป็นรายการแรกใน <code class="inline-code">paths</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">openapi.yaml (ใน tags)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>  - name: auth
    description: บัญชีผู้ใช้และการเข้าสู่ระบบ</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">openapi.yaml (ใน paths)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>  /api/register:
    post:
      operationId: register
      summary: สมัครสมาชิก
      description: ได้สิทธิ์ student เสมอ
      tags: [auth]
      security: []
      requestBody:
        required: true
        content:
          application/json:
            schema: { $ref: "#/components/schemas/UserInput" }
      responses:
        "201":
          description: สมัครแล้ว
          content:
            application/json:
              schema:
                type: object
                required: [user]
                properties:
                  user: { $ref: "#/components/schemas/User" }
        "400": { $ref: "#/components/responses/BadRequest" }
        "409":
          description: ชื่อผู้ใช้ซ้ำ
          content:
            application/json:
              schema: { $ref: "#/components/schemas/Error" }
              example: { message: ชื่อผู้ใช้นี้ถูกใช้แล้ว }
        "415": { $ref: "#/components/responses/NotJson" }

  /api/login:
    post:
      operationId: login
      summary: เข้าสู่ระบบ
      tags: [auth]
      security: []
      requestBody:
        required: true
        content:
          application/json:
            schema:
              type: object
              required: [username, password]
              properties:
                username: { type: string, example: teacher }
                password: { type: string, format: password, example: password123 }
      responses:
        "200":
          description: สำเร็จ Token ใช้ได้ 1 ชั่วโมง
          content:
            application/json:
              schema:
                type: object
                required: [token, user]
                properties:
                  token: { type: string }
                  user: { $ref: "#/components/schemas/User" }
        "401":
          description: ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง
          content:
            application/json:
              schema: { $ref: "#/components/schemas/Error" }
              example: { message: ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง }
        "415": { $ref: "#/components/responses/NotJson" }
        "429":
          description: ลองผิดบ่อยเกินไป
          content:
            application/json:
              schema: { $ref: "#/components/schemas/Error" }
              example: { message: ลองเข้าสู่ระบบบ่อยเกินไป กรุณารอ 1 นาที }

  /api/profile:
    get:
      operationId: getProfile
      summary: ข้อมูลของผู้ที่เข้าสู่ระบบ
      tags: [auth]
      responses:
        "200":
          description: ข้อมูลผู้ใช้
          content:
            application/json:
              schema:
                type: object
                required: [user]
                properties:
                  user: { $ref: "#/components/schemas/User" }
        "401": { $ref: "#/components/responses/Unauthorized" }</pre>
</div>
                        <p>เพิ่มใน <code class="inline-code">components</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">openapi.yaml (ใน components)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>  securitySchemes:
    bearerAuth:
      type: http
      scheme: bearer
      bearerFormat: JWT

  schemas:   # เพิ่ม 2 รายการนี้
    User:
      type: object
      required: [id, username, name, role]
      properties:
        id: { type: integer, example: 1 }
        username: { type: string, example: teacher }
        name: { type: string, example: ครูสมศรี สอนดี }
        role: { type: string, enum: [teacher, student] }
    UserInput:
      type: object
      required: [username, password, name]
      properties:
        username: { type: string, pattern: "^[a-z0-9_]{4,20}$", example: kaew01 }
        password: { type: string, format: password, minLength: 8, example: my-password-1 }
        name: { type: string, minLength: 1, maxLength: 100, example: แก้ว ขยันเรียน }</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">openapi.yaml (ใน components.responses)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>    Unauthorized:
      description: ยังไม่เข้าสู่ระบบ หรือ Token หมดอายุ
      content:
        application/json:
          schema: { $ref: "#/components/schemas/Error" }
          example: { message: กรุณาเข้าสู่ระบบ }
    Forbidden:
      description: เข้าสู่ระบบแล้ว แต่ไม่ใช่ครู
      content:
        application/json:
          schema: { $ref: "#/components/schemas/Error" }
          example: { message: คุณไม่มีสิทธิ์ทำรายการนี้ }</pre>
</div>
                        <p>แก้เส้นทางเดิม 2 แบบ:</p>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li>เส้นทางที่ทุกคนดูได้ (<code class="inline-code">listStudents</code>, <code class="inline-code">topStudents</code>, <code class="inline-code">getStudent</code>, <code class="inline-code">getReport</code>, <code class="inline-code">getHealth</code>) เพิ่ม <code class="inline-code">security: []</code> ใต้ <code class="inline-code">tags</code></li>
                            <li>เส้นทางที่แก้ข้อมูล (POST, PUT, PATCH, DELETE) เพิ่ม 2 บรรทัดนี้ใน <code class="inline-code">responses</code></li>
                        </ul>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">openapi.yaml (ใน responses ของ 4 เส้นทาง)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>        "401": { $ref: "#/components/responses/Unauthorized" }
        "403": { $ref: "#/components/responses/Forbidden" }</pre>
</div>
                        <p>ลบบรรทัด <code class="inline-code">security-defined: off</code> ใน <code class="inline-code">redocly.yaml</code> เพื่อให้เครื่องมือเตือนเมื่อลืมกำหนด แล้วตรวจด้วย <code class="inline-code">docker compose exec api npm run lint:api</code></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>ออกและตรวจ Token</strong>
                        <p>ใน <code class="inline-code">src/config.js</code> เพิ่ม <code class="inline-code">jwtSecret</code> ต่อจาก <code class="inline-code">db</code> และตรวจความยาวก่อนส่วนที่ตรวจ <code class="inline-code">errors</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/config.js (เพิ่ม 2 จุด)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>  jwtSecret: required("JWT_SECRET"),   // ใน config ต่อจาก db

if (config.jwtSecret &amp;&amp; config.jwtSecret.length &lt; 32) {
  errors.push("JWT_SECRET ต้องยาวอย่างน้อย 32 ตัวอักษร");
}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/lib/token.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const jwt = require("jsonwebtoken");
const config = require("../config");

// ใส่เฉพาะข้อมูลที่เปิดเผยได้ เพราะใครถือ Token ก็อ่านได้
function signToken({ id, username, name, role }) {
  return jwt.sign({ sub: id, username, name, role }, config.jwtSecret, { expiresIn: "1h" });
}

// Token ปลอม ถูกแก้ หรือหมดอายุ จะโยน Error
function verifyToken(token) {
  return jwt.verify(token, config.jwtSecret, { algorithms: ["HS256"] });
}

module.exports = { signToken, verifyToken };</pre>
</div>
                        <p><code class="inline-code">algorithms: ["HS256"]</code> รับเฉพาะวิธีเซ็นที่เราใช้ ไม่เชื่อค่า <code class="inline-code">alg</code> ที่อยู่ใน Token เอง</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/middleware/auth.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const { HttpError } = require("../lib/errors");
const { verifyToken } = require("../lib/token");

// คุณคือใคร: ตรวจ Header "Authorization: Bearer &lt;token&gt;" แล้วเก็บผู้ใช้ไว้ใน req.user
function requireAuth(req, res, next) {
  const [type, token] = (req.headers.authorization ?? "").split(" ");
  if (type !== "Bearer" || !token) throw new HttpError(401, "กรุณาเข้าสู่ระบบ");
  try {
    req.user = verifyToken(token);
  } catch {
    throw new HttpError(401, "Token ไม่ถูกต้องหรือหมดอายุ กรุณาเข้าสู่ระบบใหม่");
  }
  next();
}

// คุณทำได้หรือไม่: ใช้ต่อจาก requireAuth เช่น requireRole("teacher")
function requireRole(...roles) {
  return (req, res, next) =&gt; {
    if (!roles.includes(req.user.role)) throw new HttpError(403, "คุณไม่มีสิทธิ์ทำรายการนี้");
    next();
  };
}

module.exports = { requireAuth, requireRole };</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>สมัครสมาชิกและเข้าสู่ระบบ</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/lib/validate.js (เพิ่มต่อจาก studentRules และเพิ่มใน module.exports)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const userRules = {
  username: (value) =&gt; {
    if (typeof value !== "string" || !/^[a-z0-9_]{4,20}$/.test(value)) return "ใช้ a-z, 0-9 หรือ _ ยาว 4–20 ตัว";
  },
  password: (value) =&gt; {
    if (typeof value !== "string" || value.length &lt; 8) return "รหัสผ่านต้องยาวอย่างน้อย 8 ตัวอักษร";
    if (Buffer.byteLength(value) &gt; 72) return "รหัสผ่านยาวเกินไป";   // bcrypt ใช้เพียง 72 ไบต์แรก
  },
  name: studentRules.name,
};</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/services/userStore.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const crypto = require("node:crypto");
const bcrypt = require("bcryptjs");
const { pool } = require("../db");
const { HttpError } = require("../lib/errors");
const { userRules, validate } = require("../lib/validate");

const COST = 10;   // เพิ่ม 1 ใช้เวลาแฮชนานขึ้น 2 เท่า

// แฮชของรหัสสุ่ม ใช้เทียบเมื่อไม่พบผู้ใช้ เพื่อให้ใช้เวลาเท่ากัน
const dummyHash = bcrypt.hash(crypto.randomUUID(), COST);

// สมัครเองได้สิทธิ์ student เสมอ ไม่สนใจ role ที่ส่งมา
async function register(data) {
  const { username, name } = validate(userRules, data);
  const hash = await bcrypt.hash(data.password, COST);
  try {
    const { rows } = await pool.query(
      "INSERT INTO users (username, password_hash, name) VALUES ($1, $2, $3) RETURNING id, username, name, role",
      [username, hash, name],
    );
    return rows[0];
  } catch (err) {
    if (err.code === "23505") throw new HttpError(409, "ชื่อผู้ใช้นี้ถูกใช้แล้ว");
    throw err;
  }
}

async function login(data) {
  const username = String(data?.username ?? "");
  const password = String(data?.password ?? "");
  const { rows } = await pool.query(
    "SELECT id, username, name, role, password_hash FROM users WHERE username = $1",
    [username],
  );
  const { password_hash: hash, ...user } = rows[0] ?? {};
  const matched = await bcrypt.compare(password, hash ?? (await dummyHash));
  // ข้อความเดียวกันทั้งสองกรณี ไม่บอกว่าชื่อผู้ใช้ใดมีอยู่จริง
  if (!hash || !matched) throw new HttpError(401, "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง");
  return user;
}

async function findById(id) {
  const { rows } = await pool.query("SELECT id, username, name, role FROM users WHERE id = $1", [id]);
  if (rows.length === 0) throw new HttpError(401, "ไม่พบบัญชีนี้แล้ว กรุณาเข้าสู่ระบบใหม่");
  return rows[0];
}

module.exports = { register, login, findById };</pre>
</div>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><code class="inline-code">register</code> ใช้ <code class="inline-code">data.password</code> ตรง ๆ เพราะ <code class="inline-code">validate()</code> ตัดช่องว่างหัวท้าย รหัสผ่านต้องไม่ถูกแก้</li>
                            <li>ไม่ <code class="inline-code">SELECT</code> ตรวจชื่อซ้ำก่อน เพราะสองคนสมัครพร้อมกันได้ ให้ <code class="inline-code">UNIQUE</code> เป็นผู้ตัดสิน</li>
                            <li><code class="inline-code">dummyHash</code> ทำให้กรณีไม่พบผู้ใช้ใช้เวลาใกล้เคียงกัน ผู้โจมตีจึงเดาจากเวลาไม่ได้ว่าชื่อใดมีจริง</li>
                        </ul>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/middleware/loginLimiter.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const { rateLimit, ipKeyGenerator } = require("express-rate-limit");
const { HttpError } = require("../lib/errors");

// เข้าสู่ระบบผิดเกิน 5 ครั้งใน 1 นาที ต้องรอ นับแยกตามเครื่องและชื่อผู้ใช้
const loginLimiter = rateLimit({
  windowMs: 60 * 1000,
  limit: 5,
  skipSuccessfulRequests: true,   // เข้าสำเร็จไม่นับ
  standardHeaders: true,
  legacyHeaders: false,
  keyGenerator: (req) =&gt; `${ipKeyGenerator(req.ip)} ${req.body?.username}`,
  handler: (req, res, next) =&gt; next(new HttpError(429, "ลองเข้าสู่ระบบบ่อยเกินไป กรุณารอ 1 นาที")),
});

module.exports = loginLimiter;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/routes/auth.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const express = require("express");
const userStore = require("../services/userStore");
const { signToken } = require("../lib/token");
const { requireAuth } = require("../middleware/auth");
const loginLimiter = require("../middleware/loginLimiter");

const router = express.Router();

// POST /api/register
router.post("/register", async (req, res) =&gt; {
  res.status(201).json({ user: await userStore.register(req.body) });
});

// POST /api/login
router.post("/login", loginLimiter, async (req, res) =&gt; {
  const user = await userStore.login(req.body);
  res.set("Cache-Control", "no-store");   // ห้ามเก็บ Token ไว้ในแคช
  res.json({ token: signToken(user), user });
});

// GET /api/profile ต้องแนบ Token
router.get("/profile", requireAuth, async (req, res) =&gt; {
  res.json({ user: await userStore.findById(req.user.sub) });
});

module.exports = router;</pre>
</div>
                        <p>ใน <code class="inline-code">src/routes/system.js</code> ลบเส้นทาง <code class="inline-code">/profile</code> ตัวอย่างจากหน่วยที่ 1 ถ้าไม่ลบ จะทำงานแทนของใหม่เพราะอยู่ก่อน แล้วต่อ Router ใน <code class="inline-code">src/app.js</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/app.js (เพิ่ม 2 บรรทัด)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const authRoutes = require("./routes/auth");

app.use("/api", authRoutes);   // ต่อจาก systemRoutes</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>ให้เฉพาะครูแก้คะแนนได้</strong>
                        <p>ใน <code class="inline-code">src/routes/students.js</code> วางด่านไว้ <strong>หลัง</strong> เส้นทาง GET และ <strong>ก่อน</strong> เส้นทางที่แก้ข้อมูล เส้นทางใหม่ที่เพิ่มด้านล่างจะถูกป้องกันด้วย:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/routes/students.js (ตั้งแต่หลัง GET /:id)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const { requireAuth, requireRole } = require("../middleware/auth");   // ด้านบนของไฟล์

// เส้นทางด้านล่างทั้งหมดแก้ไขข้อมูล ต้องเป็นครู
router.use(requireAuth, requireRole("teacher"));

// POST /api/students
router.post("/", async (req, res) =&gt; {
  const student = await store.add(req.body);
  res.status(201).location(`/api/students/${student.id}`).json(student);
});

// PUT /api/students/4 ต้องส่งครบทุกค่า
router.put("/:id", async (req, res) =&gt; {
  res.json(await store.replace(parseId(req.params.id), req.body, req.user.sub));
});

// PATCH /api/students/4 ส่งเฉพาะค่าที่แก้
router.patch("/:id", async (req, res) =&gt; {
  res.json(await store.patch(parseId(req.params.id), req.body, req.user.sub));
});</pre>
</div>
                        <p>บันทึกผู้แก้ใน <code class="inline-code">score_logs</code> โดยใช้รหัสจาก Token ไม่ใช่จาก Body ซึ่งปลอมได้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/services/studentStore.js (แก้ change, replace, patch)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// แก้ไข 1 คน โดย build รับข้อมูลเดิม และคืนข้อมูลใหม่ ส่วน userId คือผู้แก้
function change(id, build, userId) {
  return withTransaction(async (client) =&gt; {
    // ... เหมือนเดิม ...
    if (score !== old.score) {
      await client.query(
        "INSERT INTO score_logs (student_id, old_score, new_score, changed_by) VALUES ($1, $2, $3, $4)",
        [id, old.score, score, userId],
      );
    }
    return rows[0];
  });
}

const replace = (id, data, userId) =&gt; change(id, () =&gt; data, userId);                     // PUT: แทนทั้งหมด
const patch = (id, data, userId) =&gt; change(id, (old) =&gt; ({ ...old, ...data }), userId);   // PATCH: แก้บางค่า</pre>
</div>
                        <p>ทดลองทั้งโปรเจกต์ในหน้าเว็บ (ไม่รวมหน้าเอกสาร) กดปุ่มตามลำดับ:</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">ทดลอง Score API ที่มีระบบเข้าสู่ระบบ</span>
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
JWT_SECRET=example-only-do-not-use-this-secret-0123456789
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

// ===== ไฟล์: db/04-users.sql =====
-- บัญชีผู้ใช้ และบันทึกว่าใครแก้คะแนน
CREATE TABLE users (
  id            INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  username      VARCHAR(20)  NOT NULL UNIQUE,
  password_hash VARCHAR(60)  NOT NULL,   -- ค่าแฮชจาก bcrypt ห้ามเก็บรหัสผ่านจริง
  name          VARCHAR(100) NOT NULL,
  role          VARCHAR(10)  NOT NULL DEFAULT 'student' CHECK (role IN ('teacher', 'student')),
  created_at    TIMESTAMPTZ  NOT NULL DEFAULT now()
);

ALTER TABLE score_logs
  ADD COLUMN changed_by INTEGER REFERENCES users (id) ON DELETE SET NULL;

-- บัญชีสำหรับทดสอบในเครื่องเท่านั้น รหัสผ่านทั้งสองบัญชีคือ password123
INSERT INTO users (username, password_hash, name, role) VALUES
  ('teacher', '$2b$10$17bkm5ZyrZX2eRvcRZyhy.JBc68J9gTbGF1d2WBWmuYLui0jGxEJy', 'ครูสมศรี สอนดี', 'teacher'),
  ('student', '$2b$10$KkFJKooIaGBonjzngvEt2OgYfwUguAYr8JwdNdImkyIHj8MfbAwNK', 'สมชาย ใจดี', 'student');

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
  jwtSecret: required("JWT_SECRET"),
  logFile: path.resolve(ROOT, required("LOG_FILE")),
  corsOrigins: required("CORS_ORIGIN").split(",").map((origin) =&gt; origin.trim()),
};

if (config.jwtSecret &amp;&amp; config.jwtSecret.length &lt; 32) {
  errors.push("JWT_SECRET ต้องยาวอย่างน้อย 32 ตัวอักษร");
}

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

const userRules = {
  username: (value) =&gt; {
    if (typeof value !== "string" || !/^[a-z0-9_]{4,20}$/.test(value)) return "ใช้ a-z, 0-9 หรือ _ ยาว 4–20 ตัว";
  },
  password: (value) =&gt; {
    if (typeof value !== "string" || value.length &lt; 8) return "รหัสผ่านต้องยาวอย่างน้อย 8 ตัวอักษร";
    if (Buffer.byteLength(value) &gt; 72) return "รหัสผ่านยาวเกินไป";   // bcrypt ใช้เพียง 72 ไบต์แรก
  },
  name: studentRules.name,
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

module.exports = { studentRules, userRules, validate };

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

// ===== ไฟล์: src/lib/token.js =====
const jwt = require("jsonwebtoken");
const config = require("../config");

// ใส่เฉพาะข้อมูลที่เปิดเผยได้ เพราะใครถือ Token ก็อ่านได้
function signToken({ id, username, name, role }) {
  return jwt.sign({ sub: id, username, name, role }, config.jwtSecret, { expiresIn: "1h" });
}

// Token ปลอม ถูกแก้ หรือหมดอายุ จะโยน Error
function verifyToken(token) {
  return jwt.verify(token, config.jwtSecret, { algorithms: ["HS256"] });
}

module.exports = { signToken, verifyToken };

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

// แก้ไข 1 คน โดย build รับข้อมูลเดิม และคืนข้อมูลใหม่ ส่วน userId คือผู้แก้
function change(id, build, userId) {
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
        "INSERT INTO score_logs (student_id, old_score, new_score, changed_by) VALUES ($1, $2, $3, $4)",
        [id, old.score, score, userId],
      );
    }
    return rows[0];
  });
}

const replace = (id, data, userId) =&gt; change(id, () =&gt; data, userId);                     // PUT: แทนทั้งหมด
const patch = (id, data, userId) =&gt; change(id, (old) =&gt; ({ ...old, ...data }), userId);   // PATCH: แก้บางค่า

async function remove(id) {
  const { rowCount } = await pool.query("DELETE FROM students WHERE id = $1", [id]);
  if (rowCount === 0) throw notFound(id);
}

module.exports = { findAll, findPage, findTop, findById, add, replace, patch, remove };

// ===== ไฟล์: src/services/userStore.js =====
const crypto = require("node:crypto");
const bcrypt = require("bcryptjs");
const { pool } = require("../db");
const { HttpError } = require("../lib/errors");
const { userRules, validate } = require("../lib/validate");

const COST = 10;   // เพิ่ม 1 ใช้เวลาแฮชนานขึ้น 2 เท่า

// แฮชของรหัสสุ่ม ใช้เทียบเมื่อไม่พบผู้ใช้ เพื่อให้ใช้เวลาเท่ากัน
const dummyHash = bcrypt.hash(crypto.randomUUID(), COST);

// สมัครเองได้สิทธิ์ student เสมอ ไม่สนใจ role ที่ส่งมา
async function register(data) {
  const { username, name } = validate(userRules, data);
  const hash = await bcrypt.hash(data.password, COST);
  try {
    const { rows } = await pool.query(
      "INSERT INTO users (username, password_hash, name) VALUES ($1, $2, $3) RETURNING id, username, name, role",
      [username, hash, name],
    );
    return rows[0];
  } catch (err) {
    if (err.code === "23505") throw new HttpError(409, "ชื่อผู้ใช้นี้ถูกใช้แล้ว");
    throw err;
  }
}

async function login(data) {
  const username = String(data?.username ?? "");
  const password = String(data?.password ?? "");
  const { rows } = await pool.query(
    "SELECT id, username, name, role, password_hash FROM users WHERE username = $1",
    [username],
  );
  const { password_hash: hash, ...user } = rows[0] ?? {};
  const matched = await bcrypt.compare(password, hash ?? (await dummyHash));
  // ข้อความเดียวกันทั้งสองกรณี ไม่บอกว่าชื่อผู้ใช้ใดมีอยู่จริง
  if (!hash || !matched) throw new HttpError(401, "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง");
  return user;
}

async function findById(id) {
  const { rows } = await pool.query("SELECT id, username, name, role FROM users WHERE id = $1", [id]);
  if (rows.length === 0) throw new HttpError(401, "ไม่พบบัญชีนี้แล้ว กรุณาเข้าสู่ระบบใหม่");
  return rows[0];
}

module.exports = { register, login, findById };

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

// ===== ไฟล์: src/middleware/auth.js =====
const { HttpError } = require("../lib/errors");
const { verifyToken } = require("../lib/token");

// คุณคือใคร: ตรวจ Header "Authorization: Bearer &lt;token&gt;" แล้วเก็บผู้ใช้ไว้ใน req.user
function requireAuth(req, res, next) {
  const [type, token] = (req.headers.authorization ?? "").split(" ");
  if (type !== "Bearer" || !token) throw new HttpError(401, "กรุณาเข้าสู่ระบบ");
  try {
    req.user = verifyToken(token);
  } catch {
    throw new HttpError(401, "Token ไม่ถูกต้องหรือหมดอายุ กรุณาเข้าสู่ระบบใหม่");
  }
  next();
}

// คุณทำได้หรือไม่: ใช้ต่อจาก requireAuth เช่น requireRole("teacher")
function requireRole(...roles) {
  return (req, res, next) =&gt; {
    if (!roles.includes(req.user.role)) throw new HttpError(403, "คุณไม่มีสิทธิ์ทำรายการนี้");
    next();
  };
}

module.exports = { requireAuth, requireRole };

// ===== ไฟล์: src/middleware/loginLimiter.js =====
const { rateLimit, ipKeyGenerator } = require("express-rate-limit");
const { HttpError } = require("../lib/errors");

// เข้าสู่ระบบผิดเกิน 5 ครั้งใน 1 นาที ต้องรอ นับแยกตามเครื่องและชื่อผู้ใช้
const loginLimiter = rateLimit({
  windowMs: 60 * 1000,
  limit: 5,
  skipSuccessfulRequests: true,   // เข้าสำเร็จไม่นับ
  standardHeaders: true,
  legacyHeaders: false,
  keyGenerator: (req) =&gt; `${ipKeyGenerator(req.ip)} ${req.body?.username}`,
  handler: (req, res, next) =&gt; next(new HttpError(429, "ลองเข้าสู่ระบบบ่อยเกินไป กรุณารอ 1 นาที")),
});

module.exports = loginLimiter;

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

module.exports = router;

// ===== ไฟล์: src/routes/auth.js =====
const express = require("express");
const userStore = require("../services/userStore");
const { signToken } = require("../lib/token");
const { requireAuth } = require("../middleware/auth");
const loginLimiter = require("../middleware/loginLimiter");

const router = express.Router();

// POST /api/register
router.post("/register", async (req, res) =&gt; {
  res.status(201).json({ user: await userStore.register(req.body) });
});

// POST /api/login
router.post("/login", loginLimiter, async (req, res) =&gt; {
  const user = await userStore.login(req.body);
  res.set("Cache-Control", "no-store");   // ห้ามเก็บ Token ไว้ในแคช
  res.json({ token: signToken(user), user });
});

// GET /api/profile ต้องแนบ Token
router.get("/profile", requireAuth, async (req, res) =&gt; {
  res.json({ user: await userStore.findById(req.user.sub) });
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
const { requireAuth, requireRole } = require("../middleware/auth");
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

// เส้นทางด้านล่างทั้งหมดแก้ไขข้อมูล ต้องเป็นครู
router.use(requireAuth, requireRole("teacher"));

// POST /api/students
router.post("/", async (req, res) =&gt; {
  const student = await store.add(req.body);
  res.status(201).location(`/api/students/${student.id}`).json(student);
});

// PUT /api/students/4 ต้องส่งครบทุกค่า
router.put("/:id", async (req, res) =&gt; {
  res.json(await store.replace(parseId(req.params.id), req.body, req.user.sub));
});

// PATCH /api/students/4 ส่งเฉพาะค่าที่แก้
router.patch("/:id", async (req, res) =&gt; {
  res.json(await store.patch(parseId(req.params.id), req.body, req.user.sub));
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
const authRoutes = require("./routes/auth");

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
app.use("/api", authRoutes);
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

// 📮 GET /api/students?limit=2
// 📮 PATCH /api/students/4 {"score":80}
// 📮 POST /api/register {"username":"kaew01","password":"my-password-1","name":"แก้ว ขยันเรียน","role":"teacher"}
// 📮 POST /api/register {"username":"kaew01","password":"my-password-1","name":"แก้ว ขยันเรียน"}
// 📮 POST /api/register {"username":"K","password":"1234","name":""}
// 📮 POST /api/login {"username":"kaew01","password":"my-password-1"}
// 📮 GET /api/profile [Authorization: Bearer {{token}}]
// 📮 PATCH /api/students/4 {"score":80} [Authorization: Bearer {{token}}]
// 📮 POST /api/login {"username":"teacher","password":"password123"}
// 📮 PATCH /api/students/4 {"score":80} [Authorization: Bearer {{token}}]
// 📮 POST /api/login {"username":"teacher","password":"1234"}</pre>
</div>
<div class="try-hint">🧪 <strong>ลองทำ:</strong> กดปุ่มสุดท้ายให้ครบ 6 ครั้งภายใน 1 นาที ครั้งที่ 6 จะได้ <strong>429</strong></div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>ทดสอบด้วย Swagger UI และ Postman</strong>
                        <p>หลังแก้ <code class="inline-code">.env</code> ต้องสั่ง <code class="inline-code">docker compose up -d</code> เพื่อให้คอนเทนเนอร์อ่านค่าใหม่ แล้วเปิด <code class="inline-code">http://localhost:4000/docs</code> ส่ง <code class="inline-code">POST /api/login</code> คัดลอก <code class="inline-code">token</code> กดปุ่ม <strong>Authorize</strong> วาง Token (ไม่ต้องพิมพ์คำว่า Bearer) แล้วทดลองเส้นทางที่มีรูปกุญแจ:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit8-swagger-auth.png" alt="หน้าจอ Swagger UI มีปุ่ม Authorize ที่ล็อกแล้ว และส่ง GET /api/profile" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 8.3:</strong> ปุ่ม Authorize และเส้นทางที่ต้องเข้าสู่ระบบ
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ถ่ายจากหน้าจอการทำงานจริง</span>
            </figcaption>
        </figure>
    </div>
</div>
                        <p>ชุดทดสอบเดิมใน Postman จะ <strong>ไม่ผ่าน</strong> เพราะการแก้ข้อมูลต้องเข้าสู่ระบบแล้ว นี่คือ Breaking Change ที่ตั้งใจ ตั้งค่าที่ Collection แท็บ <strong>Authorization</strong> เป็น <strong>Bearer Token</strong> ค่า <code class="inline-code">&#123;&#123;token&#125;&#125;</code> แล้วเพิ่ม 7 คำขอนี้ไว้ก่อนชุดเดิม:</p>
<table class="grading-table" style="margin: 12px 0;"><tr style="background:#f1f5f9;"><th>ลำดับ</th><th>คำขอ</th><th>ตรวจว่า</th></tr><tr><td>1</td><td><code class="inline-code">POST /api/login</code> รหัสผิด</td><td>401</td></tr><tr><td>2</td><td><code class="inline-code">POST /api/register</code> ชื่อ <code class="inline-code">teacher</code></td><td>409</td></tr><tr><td>3</td><td><code class="inline-code">PATCH /api/students/1</code> (Authorization เลือก <strong>No Auth</strong>)</td><td>401</td></tr><tr><td>4</td><td><code class="inline-code">POST /api/login</code> เป็น <code class="inline-code">student</code></td><td>200 และจำ Token</td></tr><tr><td>5</td><td><code class="inline-code">PATCH /api/students/1</code></td><td>403</td></tr><tr><td>6</td><td><code class="inline-code">POST /api/login</code> เป็น <code class="inline-code">teacher</code></td><td>200 และจำ Token</td></tr><tr><td>7</td><td><code class="inline-code">GET /api/profile</code></td><td>200 และไม่มีค่าแฮช</td></tr></table>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Post-response ของคำขอที่ 6</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>pm.test("ตอบ 200", () =&gt; pm.response.to.have.status(200));
const { token, user } = pm.response.json();
pm.test("ได้สิทธิ์ teacher", () =&gt; pm.expect(user.role).to.eql("teacher"));
pm.collectionVariables.set("token", token);   // คำขอถัดไปแนบให้อัตโนมัติ</pre>
</div>
                        <p>กด <strong>Run</strong> ทั้ง Collection ต้องผ่านทั้ง 14 คำขอ ถ้ารันซ้ำเกิน 5 รอบใน 1 นาที คำขอแรกจะได้ 429 ให้รอสักครู่</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">ไม่ได้กำหนด JWT_SECRET</code></strong> — ยังไม่ใส่ค่าใน <code class="inline-code">.env</code> หรือยังไม่ได้สั่ง <code class="inline-code">docker compose up -d</code> หลังแก้</li>
                                <li><strong><code class="inline-code">relation "users" does not exist</code></strong> — ยังไม่ได้รัน <code class="inline-code">04-users.sql</code> ในขั้นตอนที่ 2</li>
                                <li><strong><code class="inline-code">column "changed_by" ... does not exist</code></strong> — สาเหตุเดียวกัน</li>
                                <li><strong><code class="inline-code">/api/profile</code> ได้ข้อมูลตัวอย่างเดิม</strong> — ยังไม่ได้ลบเส้นทางใน <code class="inline-code">system.js</code></li>
                                <li><strong>ได้ 401 ทั้งที่เพิ่งเข้าสู่ระบบ</strong> — ใส่คำว่า <code class="inline-code">Bearer</code> ซ้ำสองครั้ง หรือเปลี่ยน <code class="inline-code">JWT_SECRET</code> หลังออก Token</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>ปรับ README และบันทึกงาน</strong>
                        <p>แก้ <code class="inline-code">version</code> เป็น <code class="inline-code">0.8.0</code> ใน <code class="inline-code">package.json</code> และ <code class="inline-code">openapi.yaml</code> เพิ่มส่วนบัญชีและสิทธิ์ใน README พร้อม <code class="inline-code">JWT_SECRET</code> ในตารางค่าตั้งค่า และ 401, 403, 429 ในตาราง Error:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">README.md (เพิ่มก่อนส่วนเอกสาร API)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>## บัญชีและสิทธิ์

| สิทธิ์ | ทำได้ |
|---|---|
| ไม่เข้าสู่ระบบ | ดูรายชื่อ คะแนน และรายงาน |
| student | เหมือนด้านบน และดูข้อมูลบัญชีของตนเอง |
| teacher | ทั้งหมด รวมถึงเพิ่ม แก้ และลบนักศึกษา |

บัญชีทดสอบในเครื่อง: `teacher` และ `student` รหัสผ่าน `password123` **ต้องลบหรือเปลี่ยนก่อนใช้งานจริง**

ฐานข้อมูลที่สร้างไว้ก่อนเวอร์ชัน 0.8.0 ให้เพิ่มตารางผู้ใช้ด้วย

```powershell
docker compose exec db psql -U score_app -d score_db -f /docker-entrypoint-initdb.d/04-users.sql
```</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git add .
git status
git diff --staged | Select-String "JWT_SECRET"
git commit -m "feat: add login, roles and audit of score changes"
git switch main
git merge feature/auth
git push</pre>
</div>
                        <p>คำสั่ง <code class="inline-code">git diff</code> ใช้ตรวจว่าไม่มีค่าจริงของกุญแจติดไปด้วย ถ้าเคย push กุญแจขึ้น GitHub แล้ว การลบไฟล์ <strong>ไม่พอ</strong> เพราะยังอยู่ในประวัติ ต้องสร้างกุญแจใหม่ทันที</p>
                    </div>
                </div>

            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล (Assignment)</h3>
                <p><strong>ใบงานที่ 8: สิทธิ์ตามความเป็นเจ้าของข้อมูล</strong></p>
                <br>
                <p><strong>ความต้องการ:</strong> ครูดูและบันทึกการเข้าเรียนได้ทุกคน ส่วนนักศึกษาดูได้เฉพาะ <strong>ของตนเอง</strong></p>
                <p><strong>คำสั่ง:</strong> ทำงานบน Branch <code class="inline-code">feature/assignment-8</code>:</p>
                <ul style="margin-left: 20px;">
                    <li>เขียน <code class="inline-code">db/05-user-student.sql</code> เพิ่มคอลัมน์ <code class="inline-code">student_id</code> ใน <code class="inline-code">users</code> อ้างถึง <code class="inline-code">students</code> แล้วผูกบัญชี <code class="inline-code">student</code> กับนักศึกษารหัส 1</li>
                    <li>ป้องกันเส้นทางการเข้าเรียนจากใบงานที่ 7: ครูทำได้ทั้งหมด นักศึกษาดูได้เฉพาะของตนเอง ถ้าขอของคนอื่นตอบ 403</li>
                    <li>เพิ่ม <code class="inline-code">PUT /api/profile/password</code> เปลี่ยนรหัสผ่านของตนเอง ต้องส่งรหัสเดิมและรหัสใหม่ รหัสเดิมผิดตอบ 400</li>
                    <li>ปรับ <code class="inline-code">openapi.yaml</code> ให้ครบ และเพิ่มคำขอใน Postman อย่างน้อย 5 กรณี รวม 401, 403 และการดูข้อมูลของคนอื่น</li>
                    <li>เขียนใน README ตารางสิทธิ์ของทุกเส้นทาง (ไม่เข้าสู่ระบบ / student / teacher)</li>
                    <li>commit, merge, push และส่งลิงก์ GitHub พร้อมภาพผลการ Run Collection</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• นักศึกษาดูได้เฉพาะของตนเอง และครูทำได้ครบ (2 คะแนน)</li>
                    <li>• เปลี่ยนรหัสผ่านได้ถูกต้อง เก็บเป็นค่าแฮช และตรวจรหัสเดิม (1 คะแนน)</li>
                    <li>• ใช้ 401 และ 403 ถูกต้อง ชุดทดสอบผ่าน และเอกสารตรงกับของจริง (1 คะแนน)</li>
                    <li>• ไม่มีกุญแจหรือรหัสผ่านใน Git อธิบายโค้ดได้ และส่งตรงเวลา (1 คะแนน)</li>
                </ul>
            </section>

            <div class="link-course-box">
                📦 <strong>ตัวอย่างเพิ่มเติม (ไม่บังคับ):</strong> <a href="assets/lab/jwt-auth-lab.zip" download>jwt-auth-lab.zip</a> เป็นโปรเจกต์แยกอีกชุดที่มีหน้าเว็บสมัครสมาชิก เข้าสู่ระบบ และแผงผู้ดูแล ใช้ฐานข้อมูล <strong>MariaDB</strong> เหมาะสำหรับเปรียบเทียบกับ PostgreSQL ก่อนใช้ให้เปลี่ยน <code class="inline-code">JWT_SECRET</code> และรหัสผ่านใน <code class="inline-code">.env</code> เพราะค่าในไฟล์นี้เปิดเผยแล้ว
            </div>

            <div class="link-course-box">
                ➡️ <strong>หน่วยถัดไป:</strong> <a href="unit9.php">หน่วยที่ 9</a> ทุกครั้งที่แก้โค้ด ต้องมั่นใจว่าสิทธิ์และคะแนนยังถูกต้อง หน่วยหน้าจะเขียนชุดทดสอบอัตโนมัติด้วย Vitest และ Supertest ที่รันได้ในคำสั่งเดียว
            </div>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/node-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/node-runner.js"); ?>"></script>
</body>

</html>
