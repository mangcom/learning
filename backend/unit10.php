<?php
$base_dir = "../";
$active_nav = "backend";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 10: Project Documentation &amp; Deployment</title>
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
            <h2>หน่วยที่ 10: Project Documentation &amp; Deployment</h2>
            <p>สัปดาห์ที่ 15 | เวลาเรียน 5 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p>โค้ดที่รันได้ในเครื่องเรายังไม่ใช่งานที่ส่งมอบได้ หน่วยนี้ทำให้ระบบ <strong>ติดตั้งในเครื่องอื่นได้ด้วยคำสั่งเดียว</strong> เริ่มใหม่เองเมื่อมีปัญหา สำรองข้อมูลได้ และมีเอกสารให้ผู้อื่นดูแลต่อ</p>
                    <p>ในปฏิบัติการ <strong>Score API</strong> จะเป็นรุ่น <strong>1.0.0</strong> รันจาก Docker Image และทุกครั้งที่ push โค้ด GitHub จะรันเทสต์ทั้ง 65 กรณีให้อัตโนมัติ</p>
                </div>
            </section>

            <div class="link-course-box">
                🔗 <strong>เรียนร่วมกับวิชาอื่นอย่างไร</strong>
                <ul style="margin: 8px 0 0 20px; line-height: 1.8;">
                    <li><strong>ถ้าเรียนพร้อม Front-End:</strong> <a href="../frontend/unit9.php">Front-End หน่วยที่ 9</a> รวมหน้าเว็บ API และฐานข้อมูลใน Compose เดียว หน่วยนี้เจาะเฉพาะฝั่ง API ใช้หลักการเดียวกัน</li>
                    <li><strong>ถ้าเรียน Back-End ก่อน:</strong> เก็บ Repository นี้ไว้ เทอมหน้าเปิดด้วยคำสั่งเดียวแล้วเริ่มทำหน้าเว็บได้เลย</li>
                    <li><strong>กับวิชา DevOps:</strong> Image และ CI ที่สร้างในหน่วยนี้เป็นจุดเริ่มต้นของการติดตั้งอัตโนมัติบนเซิร์ฟเวอร์</li>
                </ul>
            </div>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายความต่างของเครื่องพัฒนากับระบบจริงได้<br>2. อธิบายขั้นตอนของ CI/CD ได้<br>3. เลือกเลขรุ่นตาม Semantic Versioning ได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. สร้าง Docker Image ที่ไม่รันด้วย root และไม่มีความลับได้<br>2. ติดตั้งระบบด้วย Docker Compose พร้อม Health Check ได้<br>3. สำรองและกู้คืนฐานข้อมูลได้<br>4. ตั้งค่า GitHub Actions ให้รันเทสต์อัตโนมัติได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. จัดทำเอกสารให้ผู้อื่นใช้งานต่อได้จริง<br>2. รับผิดชอบต่อความลับและข้อมูลของผู้ใช้ในระบบจริง</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 10</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-10-1">เรื่องที่ 10.1: เครื่องพัฒนากับระบบจริงต่างกันอย่างไร</a></li>
                    <li><a href="#topic-10-2">เรื่องที่ 10.2: Docker Image สำหรับส่งมอบ</a></li>
                    <li><a href="#topic-10-3">เรื่องที่ 10.3: ปิดระบบโดยไม่ทิ้งคำขอที่ค้าง</a></li>
                    <li><a href="#topic-10-4">เรื่องที่ 10.4: ตรวจและส่งมอบอัตโนมัติด้วย CI/CD</a></li>
                    <li><a href="#topic-10-5">เรื่องที่ 10.5: เลขรุ่นและเอกสารส่งมอบ</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: ส่งมอบ Score API รุ่น 1.0.0 (7 ขั้นตอน)</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>กล่องโค้ดที่มีปุ่ม <strong style="color:#15803d;">▶ Try it Yourself</strong> แก้ไขแล้วกดรันได้ในหน้านี้ทันที ถ้าแก้จนสับสนให้กด <strong>↺ คืนค่าเดิม</strong></p>
                <p>Docker และ GitHub Actions รันในหน้าเว็บไม่ได้ กล่องทดลองของหน่วยนี้จึงเน้นส่วนที่เป็นโค้ด Node.js</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <!-- ===================== 10.1 ===================== -->
                <h4 class="topic-title" id="topic-10-1">เรื่องที่ 10.1: เครื่องพัฒนากับระบบจริงต่างกันอย่างไร</h4>
                <p>ที่ผ่านมาเราตั้งค่าให้ <strong>แก้โค้ดสะดวก</strong> ระบบจริงต้องการ <strong>ความปลอดภัยและความต่อเนื่อง</strong> จึงใช้ไฟล์ Compose แยกกัน:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="22%">เรื่อง</th><th>เครื่องพัฒนา</th><th>ระบบจริง</th></tr>
                    <tr><td>โค้ด</td><td>เชื่อมโฟลเดอร์ ใช้ nodemon</td><td>อยู่ใน Docker Image ไม่เปลี่ยนระหว่างรัน</td></tr>
                    <tr><td>บัญชีผู้ใช้</td><td><code class="inline-code">teacher</code> / <code class="inline-code">password123</code></td><td><strong>ต้องไม่มีบัญชีทดสอบ</strong></td></tr>
                    <tr><td>ฐานข้อมูล</td><td>เปิดพอร์ต 5433 ให้ DBeaver</td><td>เข้าถึงได้เฉพาะจาก API</td></tr>
                    <tr><td>ความลับ</td><td><code class="inline-code">.env</code></td><td><code class="inline-code">.env.prod</code> คนละค่ากับเครื่องพัฒนา</td></tr>
                    <tr><td>เมื่อโปรแกรมหยุด</td><td>เราเห็นและเปิดใหม่เอง</td><td>เริ่มใหม่อัตโนมัติ</td></tr>
                    <tr><td>Log</td><td>อ่านง่าย และมีไฟล์</td><td>JSON ออกหน้าจอ Docker เป็นผู้เก็บ</td></tr>
                </table>
                <p>ลองตรวจค่าตั้งค่าก่อนติดตั้ง ไฟล์นี้ <strong>มีปัญหา 3 ข้อ</strong> แก้ใน <code class="inline-code">.env.prod</code> จนผ่าน:</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — ตรวจ .env.prod ก่อนติดตั้ง</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ===== ไฟล์: .env.prod =====
VERSION=1.0.0
DB_PASSWORD=change_me
JWT_SECRET=my-secret
CORS_ORIGIN=*

// ===== ไฟล์: check-env.js =====
process.loadEnvFile(".env.prod");
const { DB_PASSWORD, JWT_SECRET, CORS_ORIGIN } = process.env;

const rules = [
  [DB_PASSWORD !== "change_me" &amp;&amp; DB_PASSWORD.length &gt;= 12, "DB_PASSWORD ยังเป็นค่าตัวอย่าง หรือสั้นกว่า 12 ตัว"],
  [JWT_SECRET.length &gt;= 32, "JWT_SECRET สั้นกว่า 32 ตัว"],
  [!CORS_ORIGIN.includes("*"), "CORS_ORIGIN อนุญาตทุกเว็บ"],
];
const problems = rules.filter(([ok]) =&gt; !ok).map(([, message]) =&gt; message);

for (const message of problems) console.log("ไม่ผ่าน:", message);
console.log(problems.length === 0 ? "พร้อมติดตั้ง" : `ต้องแก้ ${problems.length} ข้อ`);</pre>
</div>

                <!-- ===================== 10.2 ===================== -->
                <h4 class="topic-title" id="topic-10-2">เรื่องที่ 10.2: Docker Image สำหรับส่งมอบ</h4>
                <p><strong>Docker Image</strong> รวม Node.js แพ็กเกจ และโค้ดไว้ในชิ้นเดียว เครื่องปลายทางมีเพียง Docker ก็รันได้ผลเหมือนกัน หลักของ <code class="inline-code">Dockerfile</code> ที่ดี:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="40%">วิธีทำ</th><th>เหตุผล</th></tr>
                    <tr><td>คัดลอก <code class="inline-code">package-lock.json</code> และติดตั้งก่อนคัดลอกโค้ด</td><td>แก้โค้ดแล้วสร้างใหม่เร็ว เพราะ Docker ใช้ชั้นเดิมได้</td></tr>
                    <tr><td><code class="inline-code">npm ci --omit=dev</code></td><td>ได้รุ่นตรงตาม Lock File และไม่มีเครื่องมือพัฒนา</td></tr>
                    <tr><td><code class="inline-code">.dockerignore</code> ที่ปิดทุกไฟล์ แล้วเปิดเฉพาะที่ใช้</td><td><code class="inline-code">.env</code> ไม่มีทางหลุดเข้า Image</td></tr>
                    <tr><td><code class="inline-code">USER node</code></td><td>ถ้าถูกเจาะ ผู้โจมตีไม่ได้สิทธิ์ root</td></tr>
                    <tr><td><code class="inline-code">HEALTHCHECK</code></td><td>Docker รู้ว่าระบบใช้งานได้จริง ไม่ใช่แค่โปรแกรมยังไม่หยุด</td></tr>
                </table>
                <p><strong>PM2 ยังจำเป็นหรือไม่:</strong> PM2 ช่วยให้โปรแกรม Node.js เริ่มใหม่เองและเก็บ Log เหมาะกับเซิร์ฟเวอร์ที่ <strong>ไม่ใช้</strong> Docker ส่วน Docker ทำสองอย่างนี้ได้ด้วย <code class="inline-code">restart: unless-stopped</code> และ <code class="inline-code">docker compose logs</code> จึงไม่ต้องใช้ซ้อนกัน</p>

                <!-- ===================== 10.3 ===================== -->
                <h4 class="topic-title" id="topic-10-3">เรื่องที่ 10.3: ปิดระบบโดยไม่ทิ้งคำขอที่ค้าง</h4>
                <p>
                    ทุกครั้งที่ติดตั้งรุ่นใหม่ Docker ต้องปิดตัวเดิมโดยส่งสัญญาณ <strong>SIGTERM</strong> ถ้าโปรแกรมไม่รับ จะถูกบังคับปิดเมื่อหมดเวลา ผู้ใช้ที่กำลังบันทึกคะแนนจะได้ข้อผิดพลาด โปรแกรมที่ดีหยุดรับคำขอใหม่ ทำของเดิมให้เสร็จ แล้วจึงปิด:
                </p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — รับ SIGTERM แล้วรอคำขอที่ค้าง</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const express = require("express");
const app = express();
const wait = (ms) =&gt; new Promise((resolve) =&gt; setTimeout(resolve, ms));

app.get("/api/report", async (req, res) =&gt; {
  console.log("เริ่มทำรายงาน");
  await wait(500);
  res.json({ count: 6 });
});

const server = app.listen(4000, async () =&gt; {
  const first = fetch("http://localhost:4000/api/report");

  await wait(100);
  process.kill(process.pid, "SIGTERM");   // แทนคำสั่ง docker stop

  await wait(100);
  await fetch("http://localhost:4000/api/report").catch(() =&gt; console.log("คำขอใหม่: ถูกปฏิเสธ"));

  const res = await first;
  console.log("คำขอเดิม: ได้คำตอบ", res.status);
});

process.once("SIGTERM", () =&gt; {
  console.log("ได้รับ SIGTERM หยุดรับคำขอใหม่");
  server.close(() =&gt; console.log("ไม่มีคำขอค้าง ปิดฐานข้อมูลได้"));
});</pre>
</div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> เปลี่ยน <code class="inline-code">server.close(...)</code> เป็น <code class="inline-code">process.exit(0)</code> คำขอเดิมจะไม่ได้คำตอบ</div>

                <!-- ===================== 10.4 ===================== -->
                <h4 class="topic-title" id="topic-10-4">เรื่องที่ 10.4: ตรวจและส่งมอบอัตโนมัติด้วย CI/CD</h4>
                <p>เทสต์มีประโยชน์เมื่อถูกรันทุกครั้ง <strong>Continuous Integration (CI)</strong> ให้ GitHub รันเทสต์ในเครื่องที่ว่างเปล่าทุกครั้งที่ push จึงไม่มีคำว่า “เครื่องผมรันได้” ส่วน <strong>Continuous Delivery (CD)</strong> เตรียม Image ที่ผ่านการตรวจแล้วให้พร้อมติดตั้ง:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit10-pipeline.svg" alt="เมื่อ push โค้ด GitHub Actions ตรวจเอกสาร รันเทสต์ สร้าง Image และตรวจช่องโหว่ ถ้าติด Tag รุ่น จะส่ง Image ขึ้น Registry แล้วเซิร์ฟเวอร์ดึงไปใช้" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 10.1:</strong> เส้นทางของโค้ดจากเครื่องเราถึงระบบจริง
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://docs.github.com/en/actions" target="_blank" rel="noopener">GitHub Actions</a> · <a href="https://docs.docker.com/build/building/best-practices/" target="_blank" rel="noopener">Docker: Building best practices</a></div>

                <!-- ===================== 10.5 ===================== -->
                <h4 class="topic-title" id="topic-10-5">เรื่องที่ 10.5: เลขรุ่นและเอกสารส่งมอบ</h4>
                <p><strong>Semantic Versioning</strong> ใช้เลข 3 ตัว <code class="inline-code">MAJOR.MINOR.PATCH</code> บอกผู้ใช้ API ว่าอัปเดตแล้วจะกระทบหรือไม่ ถ้าเขียนข้อความ commit ตามรูปแบบที่ใช้มาตลอดวิชา จะคำนวณรุ่นถัดไปได้:</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — คำนวณเลขรุ่นถัดไป</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>function nextVersion(current, commits) {
  const [major, minor, patch] = current.split(".").map(Number);
  const breaking = commits.some((text) =&gt; /^\w+(\(.+\))?!:/.test(text));   // มี ! หน้าเครื่องหมาย :
  const feature = commits.some((text) =&gt; /^feat(\(.+\))?:/.test(text));

  if (breaking) return `${major + 1}.0.0`;          // ของเดิมใช้ไม่ได้ ผู้เรียกต้องแก้โค้ด
  if (feature) return `${major}.${minor + 1}.0`;    // เพิ่มความสามารถ ของเดิมยังใช้ได้
  return `${major}.${minor}.${patch + 1}`;          // แก้ข้อผิดพลาด
}

console.log(nextVersion("1.0.0", ["fix: round average to 2 digits"]));
console.log(nextVersion("1.0.0", ["fix: typo", "feat: add attendance report"]));
console.log(nextVersion("1.4.2", ["feat!: rename score to points"]));</pre>
</div>
                <p>เอกสารที่ต้องส่งมอบพร้อมโค้ด:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="28%">เอกสาร</th><th>ตอบคำถาม</th></tr>
                    <tr><td><code class="inline-code">README.md</code></td><td>คืออะไร ติดตั้งอย่างไร ตั้งค่าอะไร สำรองและกู้ข้อมูลอย่างไร</td></tr>
                    <tr><td><code class="inline-code">openapi.yaml</code></td><td>เรียก API อย่างไร</td></tr>
                    <tr><td><code class="inline-code">CHANGELOG.md</code></td><td>รุ่นนี้เปลี่ยนอะไร ต้องแก้อะไรตาม</td></tr>
                    <tr><td><code class="inline-code">.env.prod.example</code></td><td>ต้องเตรียมค่าใดบ้าง โดยไม่มีค่าจริง</td></tr>
                </table>
                <p>วิธีทดสอบเอกสารที่ดีที่สุดคือ <strong>ให้เพื่อนติดตั้งตาม README โดยเราไม่พูดอะไร</strong></p>

                <div class="link-course-box">
                    🔷 <strong>เทียบกับ TypeScript (อ่านเสริม ไม่มีคะแนน)</strong>
                    <p>โปรเจกต์ JavaScript ที่เสร็จแล้วเริ่มใช้การตรวจชนิดได้โดย <strong>ไม่ต้องเปลี่ยนนามสกุลไฟล์</strong> ใส่ <code class="inline-code">// @ts-check</code> และอธิบายชนิดด้วยคอมเมนต์ VS Code จะขีดเส้นใต้จุดที่ผิดทันที:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">JavaScript + @ts-check (เทียบเท่านั้น)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// @ts-check

/**
 * @param {{ name: string, score: number }} student
 * @returns {string}
 */
function toLine(student) {
  return `${student.name}: ${student.score.toFixed(1)}`;
}

toLine({ name: "มานี", score: "68" });
//                     ~~~~~ Type 'string' is not assignable to type 'number'.</pre>
</div>
                </div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ตัวอย่างการปฏิบัติการทีละขั้นตอน (Step-by-Step Walkthrough)</h3>
                <p>ทำต่อจากโปรเจกต์ <strong>score-api</strong> ของหน่วยที่ 9:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">โครงสร้างไฟล์</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>score-api/
├── Dockerfile, .dockerignore      ← ใหม่: วิธีสร้าง Image
├── compose.prod.yaml              ← ใหม่: ระบบจริง (ไฟล์เดิมใช้พัฒนาต่อได้)
├── .env.prod.example              ← ใหม่: รายการค่าที่ต้องเตรียม
├── .github/workflows/ci.yml       ← ใหม่: ตรวจอัตโนมัติบน GitHub
├── CHANGELOG.md, README.md        ← ใหม่ / แก้
├── db/production/99-clean.sql     ← ใหม่: ลบบัญชีทดสอบ
└── src/
    ├── server.js                  ← แก้: ปิดระบบอย่างถูกต้อง
    ├── config.js, lib/logger.js   ← แก้: Log ของระบบจริง
    └── scripts/create-teacher.js  ← ใหม่: สร้างบัญชีครูคนแรก</pre>
</div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>ปรับโค้ดให้พร้อมใช้งานจริง</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch main
git switch -c release/1.0.0</pre>
</div>
                        <p>ใน <code class="inline-code">src/server.js</code> เก็บ <code class="inline-code">server</code> ไว้ แล้วรับสัญญาณปิดระบบ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/server.js (ฟังก์ชัน main)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>async function main() {
  await pool.query("SELECT 1");   // ต่อฐานข้อมูลไม่ได้ ให้รู้ตั้งแต่เริ่ม
  logger.info(`เชื่อมต่อฐานข้อมูล ${config.db.database} แล้ว`);
  const server = app.listen(config.port, () =&gt; {
    logger.info(`Score API ทำงานที่ http://localhost:${config.port}`);
  });

  // docker stop ส่ง SIGTERM มาก่อน ส่วน Ctrl+C คือ SIGINT
  for (const signal of ["SIGTERM", "SIGINT"]) {
    process.once(signal, () =&gt; {
      logger.info(`ได้รับ ${signal} กำลังปิดระบบ`);
      server.close(() =&gt; pool.end());   // หยุดรับคำขอใหม่ รอคำขอที่ค้างจนเสร็จ แล้วปิดฐานข้อมูล
    });
  }
}</pre>
</div>
                        <p>ในระบบจริงไม่เขียน Log ลงไฟล์ใน Container เพราะไฟล์หายเมื่อเปลี่ยนรุ่น แก้ <code class="inline-code">logFile</code> ให้ไม่บังคับ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/config.js (แก้ 1 บรรทัด)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>  logFile: process.env.LOG_FILE &amp;&amp; path.resolve(ROOT, process.env.LOG_FILE),   // ไม่กำหนด = ไม่เขียนไฟล์</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/lib/logger.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const winston = require("winston");
const config = require("../config");

const { timestamp, json, printf } = winston.format;

// หน้าจอ: บรรทัดสั้น ๆ ให้คนอ่าน
const readable = printf(({ timestamp, level, message, requestId, stack }) =&gt; {
  const id = requestId ? ` (${requestId})` : "";
  return `${timestamp} [${level.toUpperCase()}] ${message}${id}${stack ? `\n${stack}` : ""}`;
});

// ใช้งานจริง: หน้าจอเป็น JSON แล้วให้ Docker เก็บ ระหว่างพัฒนา: หน้าจออ่านง่าย และมีไฟล์ไว้ค้น
const production = process.env.NODE_ENV === "production";
const transports = [new winston.transports.Console({ format: production ? json() : readable })];
if (config.logFile) {
  transports.push(new winston.transports.File({
    filename: config.logFile,
    format: json(),
    maxsize: 5 * 1024 * 1024,
    maxFiles: 5,
  }));
}

// เรียกใช้: logger.info("ข้อความ", { ข้อมูลเพิ่มเติม }) มี error, warn, info, debug
const logger = winston.createLogger({
  level: config.logLevel,                        // ต่ำกว่าระดับนี้ไม่บันทึก
  silent: process.env.NODE_ENV === "test",       // ระหว่างทดสอบไม่ต้องบันทึก
  format: timestamp(),
  transports,
});

module.exports = logger;</pre>
</div>
                        <p>ระบบจริงไม่มีบัญชีทดสอบ จึงต้องมีวิธีสร้างครูคนแรก:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/scripts/create-teacher.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const crypto = require("node:crypto");
const { register } = require("../services/userStore");
const { pool } = require("../db");

// สร้างบัญชีครูพร้อมรหัสผ่านสุ่ม แสดงครั้งเดียว ไม่ต้องพิมพ์รหัสผ่านลงในคำสั่ง
async function main() {
  const [username, name] = process.argv.slice(2);
  if (!username || !name) throw new Error('วิธีใช้: node src/scripts/create-teacher.js ชื่อผู้ใช้ "ชื่อ นามสกุล"');
  const password = crypto.randomBytes(12).toString("base64url");
  const user = await register({ username, name, password });
  await pool.query("UPDATE users SET role = 'teacher' WHERE id = $1", [user.id]);
  console.log(`สร้างบัญชีครู ${username} แล้ว รหัสผ่าน: ${password}`);
}

main().catch((err) =&gt; {
  console.error(err.message, err.errors ?? "");
  process.exitCode = 1;
}).finally(() =&gt; pool.end());</pre>
</div>
                        <p>รัน <code class="inline-code">docker compose exec api npm test</code> ต้องผ่าน 65 กรณีเหมือนเดิม</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>สร้าง Docker Image</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Dockerfile</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>FROM node:22-alpine
WORKDIR /app
ENV NODE_ENV=production

# คัดลอกรายการแพ็กเกจก่อน ถ้าไม่เปลี่ยน Docker ใช้ผลที่เก็บไว้ ไม่ต้องติดตั้งใหม่
COPY package.json package-lock.json ./
# ไม่ติดตั้ง devDependencies แล้วลบ npm ออก เพราะตอนรันใช้เพียง node
RUN npm ci --omit=dev &amp;&amp; npm cache clean --force \
  &amp;&amp; rm -rf /usr/local/lib/node_modules/npm /usr/local/lib/node_modules/corepack \
     /usr/local/bin/npm /usr/local/bin/npx /usr/local/bin/corepack

COPY openapi.yaml ./
COPY src ./src

# ไม่รันด้วย root ถ้าถูกเจาะ ผู้โจมตีจะได้สิทธิ์จำกัด
USER node
EXPOSE 4000
HEALTHCHECK --interval=10s --timeout=6s --start-period=10s --retries=3 \
  CMD wget -qO- http://127.0.0.1:4000/api/health &gt; /dev/null || exit 1

# เรียก node โดยตรง เพื่อให้ได้รับ SIGTERM จาก docker stop
CMD ["node", "src/server.js"]</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.dockerignore</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># คัดลอกเข้า Image เฉพาะที่ระบุ ไฟล์อื่นรวมถึง .env ถูกกันไว้ทั้งหมด
*
!package.json
!package-lock.json
!openapi.yaml
!src</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker build -t score-api:1.0.0 .
docker run --rm score-api:1.0.0 sh -c "whoami; ls -A"</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (คำสั่งที่สอง)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>node
node_modules
openapi.yaml
package-lock.json
package.json
src</pre>
</div>
                        <p>ผู้ใช้เป็น <code class="inline-code">node</code> ไม่ใช่ <code class="inline-code">root</code> และไม่มี <code class="inline-code">.env</code>, <code class="inline-code">tests</code> หรือ <code class="inline-code">.git</code> ลองแก้ไฟล์ใน <code class="inline-code">src</code> แล้ว build อีกครั้ง ขั้น <code class="inline-code">npm ci</code> จะขึ้นคำว่า <code class="inline-code">CACHED</code></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>ติดตั้งระบบจริงด้วย Compose</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">compose.prod.yaml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ระบบสำหรับใช้งานจริง
# docker compose -f compose.prod.yaml --env-file .env.prod up -d --build --wait
name: score-api-prod

services:
  api:
    build: .
    image: score-api:${VERSION}
    restart: unless-stopped          # หยุดเองหรือเครื่องเปิดใหม่ ให้เริ่มใหม่
    environment:
      DB_HOST: db
      DB_USER: ${DB_USER}
      DB_PASSWORD: ${DB_PASSWORD:?ต้องกำหนดใน .env.prod}
      DB_NAME: ${DB_NAME}
      JWT_SECRET: ${JWT_SECRET:?ต้องกำหนดใน .env.prod}
      CORS_ORIGIN: ${CORS_ORIGIN}
    ports:
      - "4000:4000"
    logging:                         # Docker เก็บ Log ให้ ไม่เกิน 5 ไฟล์ ไฟล์ละ 10 MB
      driver: json-file
      options: { max-size: 10m, max-file: "5" }
    depends_on:
      db:
        condition: service_healthy

  db:
    image: postgres:18
    restart: unless-stopped
    environment:
      POSTGRES_USER: ${DB_USER}
      POSTGRES_PASSWORD: ${DB_PASSWORD}
      POSTGRES_DB: ${DB_NAME}
    # ไม่มี ports: เข้าถึงฐานข้อมูลได้เฉพาะจาก api
    volumes:                         # เลือกเฉพาะไฟล์โครงสร้าง ไม่นำข้อมูลตัวอย่างมาใช้
      - ./db/01-schema.sql:/docker-entrypoint-initdb.d/01-schema.sql:ro
      - ./db/04-users.sql:/docker-entrypoint-initdb.d/04-users.sql:ro
      - ./db/production/99-clean.sql:/docker-entrypoint-initdb.d/99-clean.sql:ro
      - db_data:/var/lib/postgresql
    healthcheck:
      test: ["CMD-SHELL", "pg_isready -h 127.0.0.1 -U ${DB_USER} -d ${DB_NAME}"]
      interval: 5s
      retries: 20

volumes:
  db_data:</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">db/production/99-clean.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- ใช้เฉพาะระบบจริง: ลบบัญชีทดสอบที่รหัสผ่านเป็นที่รู้กัน (teacher, student)
DELETE FROM users;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.env.prod.example</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ค่าของระบบจริง คัดลอกเป็น .env.prod แล้วแก้ค่า ห้ามขึ้น Git
VERSION=1.0.0
DB_USER=score_app
DB_PASSWORD=
DB_NAME=score_db
# ค่าสุ่มอย่างน้อย 32 ตัวอักษร ต้องไม่ใช่ค่าเดียวกับเครื่องพัฒนา
JWT_SECRET=
CORS_ORIGIN=http://localhost:3000</pre>
</div>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><code class="inline-code">:?</code> ทำให้ Compose หยุดทันทีเมื่อลืมใส่ความลับ แทนที่จะรันด้วยค่าว่าง</li>
                            <li>ถ้าทำใบงานที่ 7 และ 8 แล้ว ให้เพิ่มบรรทัดของไฟล์ <code class="inline-code">03-…</code> และ <code class="inline-code">05-…</code> ด้วย</li>
                        </ul>
                        <p>เพิ่ม <code class="inline-code">.env.prod</code> และ <code class="inline-code">backups/</code> ใน <code class="inline-code">.gitignore</code> <strong>ก่อน</strong>สร้างไฟล์จริง แล้วสุ่มค่า 2 ครั้งสำหรับ <code class="inline-code">DB_PASSWORD</code> และ <code class="inline-code">JWT_SECRET</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Copy-Item .env.prod.example .env.prod
docker run --rm node:22-alpine node -e "console.log(require('crypto').randomBytes(36).toString('base64url'))"</pre>
</div>
                        <p>ปิดระบบพัฒนาก่อนเพราะใช้พอร์ต 4000 เหมือนกัน แล้วเปิดระบบจริง ตัวแปร <code class="inline-code">$prod</code> ช่วยให้ไม่ต้องพิมพ์ซ้ำ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose down
$prod = "compose", "-f", "compose.prod.yaml", "--env-file", ".env.prod"
docker @prod up -d --build --wait
docker @prod ps</pre>
</div>
                        <p>ทั้งสองบริการต้องเป็น <code class="inline-code">healthy</code> และ <code class="inline-code">db</code> ต้องไม่มีพอร์ตที่เปิดออกมา สร้างบัญชีครู แล้วจดรหัสผ่านที่แสดงครั้งเดียว:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker @prod exec api node src/scripts/create-teacher.js kru_somsri "ครูสมศรี สอนดี"</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">port is already allocated</code></strong> — ระบบพัฒนายังเปิดอยู่ สั่ง <code class="inline-code">docker compose down</code></li>
                                <li><strong><code class="inline-code">password authentication failed</code></strong> — เปลี่ยน <code class="inline-code">DB_PASSWORD</code> หลังสร้างฐานข้อมูลแล้ว PostgreSQL ใช้รหัสจากครั้งแรกเท่านั้น</li>
                                <li><strong><code class="inline-code">api</code> เป็น <code class="inline-code">unhealthy</code></strong> — ดูสาเหตุด้วย <code class="inline-code">docker @prod logs api</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>ตรวจรับระบบ</strong>
                        <p>ใช้ <code class="inline-code">http://localhost:4000/docs</code> หรือ Postman ตรวจให้ครบทุกข้อ:</p>
<table class="grading-table" style="margin: 12px 0;"><tr style="background:#f1f5f9;"><th>ทดสอบ</th><th>ผลที่ต้องได้</th></tr><tr><td>เข้าสู่ระบบด้วย <code class="inline-code">teacher</code> / <code class="inline-code">password123</code></td><td>401 ไม่มีบัญชีทดสอบ</td></tr><tr><td><code class="inline-code">GET /api/students</code></td><td><code class="inline-code">[]</code> ไม่มีข้อมูลตัวอย่าง</td></tr><tr><td>เข้าสู่ระบบด้วย <code class="inline-code">kru_somsri</code> แล้วเพิ่มนักศึกษา</td><td>201</td></tr><tr><td><code class="inline-code">docker @prod exec api kill 1</code> แล้วรอ 10 วินาที</td><td><code class="inline-code">docker @prod ps</code> แสดงว่า <code class="inline-code">api</code> เริ่มใหม่เอง</td></tr><tr><td><code class="inline-code">docker @prod logs api</code></td><td>มีบรรทัด “ได้รับ SIGTERM กำลังปิดระบบ” และ Log เป็น JSON</td></tr><tr><td><code class="inline-code">docker @prod down</code> แล้ว <code class="inline-code">up -d --wait</code></td><td>ข้อมูลนักศึกษายังอยู่</td></tr></table>
<div class="error-alert-box"><span class="error-title">⚠️ ระวัง</span> <code class="inline-code">docker @prod down -v</code> ลบฐานข้อมูลของระบบจริงทั้งหมด ห้ามใช้โดยไม่มีข้อมูลสำรอง</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>สำรองข้อมูล และทดสอบว่ากู้ได้จริง</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>mkdir backups
docker @prod exec db pg_dump -U score_app -d score_db -Fc -f /tmp/score.dump
docker @prod cp db:/tmp/score.dump backups/score.dump</pre>
</div>
                        <p>ข้อมูลสำรองที่ไม่เคยลองกู้ยังเชื่อถือไม่ได้ กู้ลงฐานข้อมูลชั่วคราวแล้วเทียบจำนวน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker @prod exec db createdb -U score_app score_restore
docker @prod exec db pg_restore -U score_app -d score_restore /tmp/score.dump
docker @prod exec db psql -U score_app -d score_restore -c "SELECT count(*) FROM students"
docker @prod exec db dropdb -U score_app score_restore</pre>
</div>
                        <p>ไม่ใช้ <code class="inline-code">&gt;</code> ของ PowerShell รับข้อมูลจาก <code class="inline-code">pg_dump</code> เพราะอาจแปลงรหัสตัวอักษรจนไฟล์เสีย และไฟล์สำรองมีข้อมูลส่วนบุคคล ต้องไม่ขึ้น Git</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>ให้ GitHub ตรวจทุกครั้งที่ push</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.github/workflows/ci.yml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>name: CI

on:
  push:
    branches: [main]
    tags: ["v*"]
  pull_request:

permissions:
  contents: read          # อ่านโค้ดได้อย่างเดียว

jobs:
  test:
    runs-on: ubuntu-latest
    timeout-minutes: 10
    services:
      db:                 # PostgreSQL จริงสำหรับเทสต์ ลบทิ้งเมื่อจบงาน
        image: postgres:18
        env:
          POSTGRES_USER: score_app
          POSTGRES_PASSWORD: ci_only
          POSTGRES_DB: score_db
        ports: ["5432:5432"]
        options: &gt;-
          --health-cmd "pg_isready -h 127.0.0.1 -U score_app -d score_db"
          --health-interval 3s
          --health-retries 20
    env:
      DB_HOST: localhost
      DB_USER: score_app
      DB_PASSWORD: ci_only
      DB_NAME: score_db
    steps:
      - uses: actions/checkout@v7
      - uses: actions/setup-node@v7
        with:
          node-version: 22
          cache: npm
      - run: npm ci       # ติดตั้งตาม package-lock.json เท่านั้น
      - run: npm run lint:api
      - run: npm run coverage
      - name: สร้าง Docker Image
        run: docker build -t score-api:ci .
      - name: ตรวจช่องโหว่ร้ายแรงที่มีทางแก้แล้ว
        run: &gt;
          docker run --rm -v /var/run/docker.sock:/var/run/docker.sock aquasec/trivy
          image --severity HIGH,CRITICAL --ignore-unfixed --exit-code 1 score-api:ci

  publish:                # เฉพาะเมื่อ push Tag เช่น v1.0.0 และเทสต์ผ่านแล้ว
    if: startsWith(github.ref, 'refs/tags/v')
    needs: test
    runs-on: ubuntu-latest
    timeout-minutes: 10
    permissions:
      contents: read
      packages: write     # ส่ง Image ขึ้น GitHub Container Registry ได้
    steps:
      - uses: actions/checkout@v7
      - uses: docker/login-action@v4
        with:
          registry: ghcr.io
          username: ${{ github.actor }}
          password: ${{ secrets.GITHUB_TOKEN }}
      - name: สร้างและส่ง Image
        run: |
          image="ghcr.io/${GITHUB_REPOSITORY,,}:${GITHUB_REF_NAME#v}"
          docker build -t "$image" .
          docker push "$image"</pre>
</div>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><code class="inline-code">services</code> เปิด PostgreSQL ให้เทสต์ รหัสผ่าน <code class="inline-code">ci_only</code> ใช้กับฐานข้อมูลชั่วคราวเท่านั้น จึงเขียนในไฟล์ได้</li>
                            <li><code class="inline-code">permissions</code> ให้สิทธิ์น้อยที่สุด เฉพาะงาน <code class="inline-code">publish</code> ที่เขียน Packages ได้</li>
                            <li><code class="inline-code">GITHUB_TOKEN</code> GitHub สร้างให้เองทุกครั้ง ไม่ต้องตั้งค่า</li>
                        </ul>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git add .
git status
git commit -m "feat: add production image, compose file and CI"
git push -u origin release/1.0.0</pre>
</div>
                        <p>ตรวจว่า <code class="inline-code">git status</code> ไม่มี <code class="inline-code">.env.prod</code> แล้วเปิด Pull Request จาก <code class="inline-code">release/1.0.0</code> ไป <code class="inline-code">main</code> บน GitHub รอให้งาน <code class="inline-code">test</code> เป็นสีเขียวก่อนกด Merge</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">npm ci</code> แจ้งว่า Lock File ไม่ตรง</strong> — แก้ <code class="inline-code">package.json</code> ด้วยมือ ให้รัน <code class="inline-code">docker compose exec api npm install</code> แล้ว commit <code class="inline-code">package-lock.json</code></li>
                                <li><strong>Trivy ไม่ผ่านทั้งที่ไม่ได้แก้โค้ด</strong> — มีช่องโหว่ใหม่ในแพ็กเกจหรือ <code class="inline-code">node:22-alpine</code> อ่านรายงาน แล้วอัปเดตตัวที่ระบุ</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>เขียนเอกสารและออกรุ่น 1.0.0</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">CHANGELOG.md</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># บันทึกการเปลี่ยนแปลง

## [1.0.0] - 2026-12-17

### เพิ่ม
- Docker Image และ `compose.prod.yaml` สำหรับใช้งานจริง
- ปิดระบบโดยรอคำขอที่ค้างจนเสร็จ
- คำสั่งสร้างบัญชีครู และวิธีสำรองข้อมูล
- ตรวจคุณภาพอัตโนมัติด้วย GitHub Actions

### เปลี่ยน
- `LOG_FILE` ไม่บังคับ ถ้าไม่กำหนด Log จะออกทางหน้าจออย่างเดียว

## [0.9.0]

- เพิ่มชุดทดสอบอัตโนมัติ และ Log ที่มี Request ID
- `/api/health` ตรวจฐานข้อมูลด้วย ตอบ 503 เมื่อใช้งานไม่ได้

## [0.8.0]

- เพิ่มการสมัครและเข้าสู่ระบบด้วย JWT
- **ไม่เข้ากับรุ่นเดิม:** การเพิ่ม แก้ และลบนักศึกษาต้องเป็นครูเท่านั้น</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">README.md (เพิ่มก่อนส่วนฐานข้อมูล)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>## ติดตั้งสำหรับใช้งานจริง

ต้องการเพียง Docker และไฟล์ในโปรเจกต์นี้

```powershell
Copy-Item .env.prod.example .env.prod   # แล้วใส่ DB_PASSWORD และ JWT_SECRET
docker compose -f compose.prod.yaml --env-file .env.prod up -d --build --wait
docker compose -f compose.prod.yaml --env-file .env.prod exec api node src/scripts/create-teacher.js kru_somsri "ครูสมศรี สอนดี"
```

| งาน | คำสั่ง (ต่อท้าย `docker compose -f compose.prod.yaml --env-file .env.prod`) |
|---|---|
| ดูสถานะ | `ps` |
| ดู Log | `logs api --since 10m` |
| สำรองข้อมูล | `exec db pg_dump -U score_app -d score_db -Fc -f /tmp/score.dump` แล้ว `cp db:/tmp/score.dump backups/` |
| กลับไปรุ่นก่อน | แก้ `VERSION` ใน `.env.prod` แล้ว `up -d --no-build --wait` |

ระบบจริงต้องอยู่หลัง Reverse Proxy ที่ให้บริการ HTTPS</pre>
</div>
                        <p>เพิ่มป้ายสถานะ CI ใต้ชื่อโปรเจกต์ (แก้ชื่อผู้ใช้) และแก้ <code class="inline-code">version</code> เป็น <code class="inline-code">1.0.0</code> ใน <code class="inline-code">package.json</code> กับ <code class="inline-code">openapi.yaml</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">README.md (บรรทัดที่ 3)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>![CI](https://github.com/&lt;ชื่อผู้ใช้&gt;/score-api/actions/workflows/ci.yml/badge.svg)</pre>
</div>
                        <p>commit และ Merge Pull Request แล้วติด Tag:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch main
git pull
git tag -a v1.0.0 -m "Score API 1.0.0"
git push origin v1.0.0</pre>
</div>
                        <p>เปิดหน้า Actions จะเห็นงาน <code class="inline-code">publish</code> ส่ง Image ไปที่ <code class="inline-code">ghcr.io/ชื่อผู้ใช้/score-api:1.0.0</code> จากนั้นสร้าง Release บน GitHub จาก Tag นี้ และคัดลอกเนื้อหาจาก CHANGELOG</p>
                        <p>ถ้าติดตั้งบนเซิร์ฟเวอร์ ไม่ต้องสร้าง Image ซ้ำ ให้แก้ <code class="inline-code">image:</code> ใน <code class="inline-code">compose.prod.yaml</code> เป็น <code class="inline-code">ghcr.io/ชื่อผู้ใช้/score-api:${VERSION}</code> แล้วใช้ <code class="inline-code">docker @prod pull</code> ตามด้วย <code class="inline-code">docker @prod up -d --no-build --wait</code> (Image ที่เป็น Private ต้อง <code class="inline-code">docker login ghcr.io</code> ก่อน)</p>
                        <p>ขั้นสุดท้าย ให้เพื่อน clone Repository แล้วติดตั้งตาม README โดยไม่ถามเรา จดทุกจุดที่เพื่อนติด แล้วแก้เอกสาร</p>
                    </div>
                </div>

            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล (Final Assignment)</h3>
                <p><strong>ใบงานที่ 10: ส่งมอบระบบรุ่น 1.0.0</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> ส่งมอบ Score API ของตนเอง ซึ่งรวมระบบการเข้าเรียนจากใบงานที่ 7–9 แล้ว:</p>
                <ul style="margin-left: 20px;">
                    <li>ติดตั้งระบบจริงด้วยคำสั่งเดียว ตารางจากใบงานครบ และไม่มีบัญชีทดสอบ</li>
                    <li>GitHub Actions ผ่านบน <code class="inline-code">main</code> และมี Image ของ Tag <code class="inline-code">v1.0.0</code> ใน GitHub Packages</li>
                    <li>README, CHANGELOG และ OpenAPI ตรงกับระบบจริง รวมตารางสิทธิ์และวิธีสำรองข้อมูล</li>
                    <li>ให้เพื่อน 1 คนติดตั้งตาม README แล้วบันทึกปัญหาที่พบและสิ่งที่แก้ใน <code class="inline-code">HANDOVER.md</code></li>
                    <li>นำเสนอ 5 นาที: สาธิตการใช้งาน ปิดฐานข้อมูลแล้วค้นสาเหตุจาก Log และกู้ข้อมูลจากไฟล์สำรอง</li>
                    <li>ส่งลิงก์ GitHub ห้ามส่งไฟล์ <code class="inline-code">.env.prod</code> หรือไฟล์สำรองข้อมูล</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 10 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• ติดตั้งได้จริงจาก Repository ที่ clone ใหม่ เป็น healthy ทุกบริการ และไม่มีบัญชีทดสอบ (3 คะแนน)</li>
                    <li>• เทสต์ครบและ GitHub Actions ผ่าน มี Image ของรุ่น 1.0.0 (2 คะแนน)</li>
                    <li>• เอกสารครบ ถูกต้อง และเพื่อนติดตั้งตามได้ (2 คะแนน)</li>
                    <li>• สาธิตการกู้ข้อมูลและการหาสาเหตุจาก Log ได้ (2 คะแนน)</li>
                    <li>• ไม่มีความลับใน Git และอธิบายโค้ดของตนเองได้ (1 คะแนน)</li>
                </ul>
            </section>

            <div class="link-course-box">
                🎓 <strong>จบวิชาแล้ว ทำอะไรต่อ</strong>
                <ul style="margin: 8px 0 0 20px; line-height: 1.8;">
                    <li><a href="../frontend/index.php">วิชา Front-End</a>: สร้างหน้าเว็บด้วย TypeScript และ React ให้ API นี้</li>
                    <li><a href="../database/index.php">วิชาฐานข้อมูล</a>: Index, Trigger และการสำรองข้อมูลขั้นสูงของ PostgreSQL</li>
                    <li><a href="../devops/index.php">วิชา DevOps</a>: ติดตั้ง Image บนเซิร์ฟเวอร์จริงพร้อม HTTPS และระบบเฝ้าระวัง</li>
                </ul>
            </div>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/node-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/node-runner.js"); ?>"></script>
</body>

</html>
