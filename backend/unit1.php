<?php
$base_dir = "../";
$active_nav = "backend";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 1: Introduction to Back-End Development</title>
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
            <h2>หน่วยที่ 1: Introduction to Back-End Development</h2>
            <p>สัปดาห์ที่ 1 | เวลาเรียน 5 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p>
                        <strong>Back-End</strong> คือโปรแกรมที่ทำงานบนเซิร์ฟเวอร์ รับคำขอ (Request) จากเว็บหรือแอป ตรวจสอบความถูกต้องและสิทธิ์ ติดต่อฐานข้อมูล แล้วส่งคำตอบ (Response) กลับไปตามข้อตกลงที่ชื่อว่า <strong>HTTP</strong> วิชานี้ใช้ <strong>JavaScript บน Node.js</strong> ร่วมกับ <strong>Express 5</strong> และฐานข้อมูล <strong>PostgreSQL</strong>
                    </p>
                    <p>
                        ตลอดทั้งวิชาเราจะสร้างโปรเจกต์เดียวคือ <strong>Score API</strong> ระบบคะแนนนักศึกษา หน่วยนี้เป็นจุดเริ่มต้น: เข้าใจ HTTP, เปิดเซิร์ฟเวอร์ Express ตัวแรกที่พอร์ต 4000 ด้วย Docker, ทดสอบด้วย Postman และเก็บโค้ดด้วย Git
                    </p>
                </div>
            </section>

<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit1-score-api-roadmap.svg" alt="แผนผัง 10 หน่วยของวิชา เริ่มจากหน่วยที่ 1 HTTP Docker Git และ Express ตัวแรก ไปจนถึงหน่วยที่ 10 ส่งมอบ Score API เวอร์ชัน 1.0.0" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 1.1:</strong> เส้นทางการสร้าง Score API ทั้ง 10 หน่วย
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>

            <div class="link-course-box">
                🔗 <strong>เรียนร่วมกับวิชาอื่นอย่างไร</strong>
                <ul style="margin: 8px 0 0 20px; line-height: 1.8;">
                    <li><strong>ถ้าเรียนพร้อมวิชา Front-End ในเทอมเดียวกัน:</strong> วิชา Front-End จะเรียกใช้ Score API ฉบับสำเร็จรูปก่อน ส่วนวิชานี้จะพาสร้าง Score API แบบเดียวกันขึ้นเองทีละส่วน เรื่อง Docker และ Git ซ้ำกับ <a href="<?php echo $base_dir; ?>frontend/unit1.php">Front-End หน่วยที่ 1</a> ถ้าติดตั้งเครื่องมือแล้วให้ข้ามการติดตั้งในขั้นตอนที่ 1 ได้</li>
                    <li><strong>ถ้าเรียน Back-End ก่อน:</strong> เริ่มจากหน่วยนี้ได้เลย ไม่ต้องรู้จัก React หรือ TypeScript และ Score API ที่ทำเสร็จในเทอมนี้นำไปใช้กับวิชา Front-End เทอมถัดไปได้</li>
                </ul>
            </div>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr>
                        <th width="25%">โดเมนการเรียนรู้</th>
                        <th>รายละเอียดจุดประสงค์การเรียนรู้</th>
                    </tr>
                    <tr>
                        <td><strong>ด้านความรู้ (Knowledge - K)</strong></td>
                        <td>1. อธิบายหน้าที่ของ Back-End และความแตกต่างจาก Front-End ได้<br>2. อธิบายสถาปัตยกรรม Client-Server และส่วนประกอบของ HTTP Request และ Response ได้<br>3. อธิบายความหมายของ API, JSON, Node.js และ Express ได้</td>
                    </tr>
                    <tr>
                        <td><strong>ด้านทักษะ (Practice - P)</strong></td>
                        <td>1. รัน Node.js 22 ด้วย Docker Compose โดยไม่ต้องติดตั้ง Node.js ในเครื่องได้<br>2. สร้างเซิร์ฟเวอร์ Express ที่ตอบข้อความและ JSON และทดสอบด้วยเบราว์เซอร์ คำสั่ง curl และ Postman ได้<br>3. ใช้ Git บันทึกงาน แตก Branch รวม Branch และส่งขึ้น GitHub ได้</td>
                    </tr>
                    <tr>
                        <td><strong>ด้านเจตคติ (Attitude - A)</strong></td>
                        <td>1. อ่านข้อความ Error และแก้ไขอย่างเป็นขั้นตอน ไม่เดาสุ่ม<br>2. จัดโฟลเดอร์งานเป็นระเบียบ บันทึกงานด้วยข้อความที่สื่อความหมาย และส่งงานตรงเวลา</td>
                    </tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 1</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-1-1">เรื่องที่ 1.1: Back-End คืออะไร และทำไมต้องมี</a></li>
                    <li><a href="#topic-1-2">เรื่องที่ 1.2: Client-Server และ HTTP</a></li>
                    <li><a href="#topic-1-3">เรื่องที่ 1.3: API และ JSON</a></li>
                    <li><a href="#topic-1-4">เรื่องที่ 1.4: Node.js และภาษาที่ใช้ในวิชานี้</a></li>
                    <li><a href="#topic-1-5">เรื่องที่ 1.5: Express เซิร์ฟเวอร์ตัวแรก</a></li>
                    <li><a href="#topic-1-6">เรื่องที่ 1.6: Docker สำหรับงาน Back-End</a></li>
                    <li><a href="#topic-1-7">เรื่องที่ 1.7: Git ระบบควบคุมเวอร์ชัน</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: เริ่มโปรเจกต์ Score API (8 ขั้นตอน)</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>กล่องโค้ดที่มีปุ่ม <strong style="color:#15803d;">▶ Try it Yourself</strong> แก้ไขแล้วกดรันได้ในหน้านี้ทันที ไม่ต้องติดตั้งอะไร</p>
                <ul style="margin: 8px 0 8px 20px; line-height: 1.8;">
                    <li>ถ้าโค้ดเปิดเซิร์ฟเวอร์ จะมีช่อง <strong>📮 ส่งคำขอ</strong> ให้เลือก Method ใส่ Path และ Body แล้วกด <strong>Send</strong> แบบเดียวกับ Postman</li>
                    <li>บรรทัดที่ขึ้นต้นด้วย <code class="inline-code">// 📮</code> คือคำขอสำเร็จรูป จะกลายเป็นปุ่มให้กด เพิ่มบรรทัดเองได้</li>
                    <li>แก้โค้ดแล้วต้องกดรันใหม่ทุกครั้ง ถ้าแก้จนสับสนให้กด <strong>↺ คืนค่าเดิม</strong></li>
                    <li>หน้าเว็บนี้ <strong>จำลอง</strong> Node.js และ Express ไว้ในเบราว์เซอร์ จึงไม่มีพอร์ต 4000 จริงในเครื่อง และแสดง Header เฉพาะที่สำคัญ การทำงานจริงอยู่ในส่วนปฏิบัติการ</li>
                </ul>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <!-- ===================== 1.1 ===================== -->
                <h4 class="topic-title" id="topic-1-1">เรื่องที่ 1.1: Back-End คืออะไร และทำไมต้องมี</h4>
                <p>
                    เมื่อครูกรอกคะแนนในหน้าเว็บแล้วกดบันทึก หน้าเว็บ (Front-End) เพียงแสดงฟอร์มและส่งข้อมูลออกไป ส่วนการตรวจว่าผู้กรอกเป็นครูจริงหรือไม่ คะแนนอยู่ในช่วงที่ถูกต้องหรือไม่ และการบันทึกลงฐานข้อมูล เป็นหน้าที่ของ <strong>Back-End</strong>
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="22%">หัวข้อ</th><th>Front-End</th><th>Back-End</th></tr>
                    <tr><td><strong>ทำงานที่ไหน</strong></td><td>เบราว์เซอร์ของผู้ใช้</td><td>เซิร์ฟเวอร์ที่เราดูแล</td></tr>
                    <tr><td><strong>หน้าที่</strong></td><td>แสดงผลและรับข้อมูลจากผู้ใช้</td><td>กฎของระบบ ฐานข้อมูล และความปลอดภัย</td></tr>
                    <tr><td><strong>ใครเห็นโค้ด</strong></td><td>ทุกคนเปิดดูและแก้ในเครื่องตนเองได้</td><td>ผู้ใช้ไม่เห็น</td></tr>
                    <tr><td><strong>เก็บความลับได้ไหม</strong></td><td>ไม่ได้</td><td>ได้ เช่น รหัสผ่านฐานข้อมูล</td></tr>
                    <tr><td><strong>เครื่องมือในหลักสูตรนี้</strong></td><td>TypeScript, React, Next.js</td><td>JavaScript, Node.js, Express, PostgreSQL</td></tr>
                </table>
                <p>
                    เพราะผู้ใช้แก้โค้ดฝั่ง Front-End ได้ กฎสำคัญข้อแรกของ Back-End คือ <strong>อย่าเชื่อข้อมูลที่ส่งมาจาก Client ต้องตรวจที่เซิร์ฟเวอร์เสมอ</strong> แม้หน้าเว็บจะตรวจไปแล้ว ตัวอย่างนี้คือกฎการตัดเกรดที่ควรอยู่ฝั่ง Back-End:
                </p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — กฎของระบบ</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>function getGrade(score) {
  // ตรวจข้อมูลก่อนเสมอ ไม่เชื่อค่าที่ส่งมา
  if (typeof score !== "number" || score &lt; 0 || score &gt; 100) {
    return "ข้อมูลไม่ถูกต้อง";
  }
  if (score &gt;= 80) return "A";
  if (score &gt;= 70) return "B";
  if (score &gt;= 60) return "C";
  if (score &gt;= 50) return "D";
  return "F";
}

console.log(85, getGrade(85));
console.log(47, getGrade(47));
console.log(999, getGrade(999));     // มีคนแก้หน้าเว็บแล้วส่งคะแนนเกิน
console.log("85", getGrade("85"));   // เป็นข้อความ ไม่ใช่ตัวเลข</pre>
</div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> เพิ่มเกรด B+ สำหรับคะแนน 75–79 แล้วทดสอบด้วยคะแนน 74, 75 และ 79</div>

                <!-- ===================== 1.2 ===================== -->
                <h4 class="topic-title" id="topic-1-2">เรื่องที่ 1.2: Client-Server และ HTTP</h4>
                <p>
                    <strong>Client</strong> คือฝ่ายที่ส่งคำขอ เช่น เบราว์เซอร์ แอปมือถือ หรือ Postman ส่วน <strong>Server</strong> คือฝ่ายที่รอรับคำขอแล้วตอบกลับ ทั้งสองฝ่ายคุยกันด้วย <strong>HTTP</strong> (HyperText Transfer Protocol) โดย Client เป็นผู้เริ่มก่อนเสมอ และ 1 คำขอจะได้ 1 คำตอบ
                </p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit1-http-anatomy.svg" alt="เปรียบเทียบส่วนประกอบของ HTTP Request และ Response ทั้งคู่มีบรรทัดแรก Headers บรรทัดว่าง และ Body" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 1.2:</strong> ส่วนประกอบของ HTTP Request และ HTTP Response
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p><strong>ที่อยู่ (URL)</strong> บอกว่าจะส่งคำขอไปที่ใด เช่น <code class="inline-code">http://localhost:4000/api/hello?name=somchai</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="22%">ส่วน</th><th width="28%">ตัวอย่าง</th><th>ความหมาย</th></tr>
                    <tr><td>Protocol</td><td><code class="inline-code">http</code></td><td>วิธีสื่อสาร ระบบที่เปิดใช้งานจริงต้องใช้ <code class="inline-code">https</code> ซึ่งเข้ารหัสข้อมูล</td></tr>
                    <tr><td>Host</td><td><code class="inline-code">localhost</code></td><td>เครื่องปลายทาง <code class="inline-code">localhost</code> คือเครื่องของเราเอง</td></tr>
                    <tr><td>Port</td><td><code class="inline-code">4000</code></td><td>หมายเลขช่องของโปรแกรมในเครื่องนั้น วิชานี้ใช้ 4000 สำหรับ API และวิชา Front-End ใช้ 3000 สำหรับเว็บ จึงเปิดพร้อมกันได้</td></tr>
                    <tr><td>Path</td><td><code class="inline-code">/api/hello</code></td><td>เส้นทางของสิ่งที่ต้องการ</td></tr>
                    <tr><td>Query String</td><td><code class="inline-code">?name=somchai</code></td><td>ข้อมูลเพิ่มเติมแบบ ชื่อ=ค่า คั่นหลายตัวด้วย <code class="inline-code">&amp;</code></td></tr>
                </table>
                <p><strong>Method</strong> บอกว่าต้องการทำอะไร:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="18%">Method</th><th width="32%">ความหมาย</th><th>ตัวอย่างใน Score API</th></tr>
                    <tr><td><code class="inline-code">GET</code></td><td>ขออ่านข้อมูล</td><td><code class="inline-code">GET /api/students</code> ดูรายชื่อนักศึกษา</td></tr>
                    <tr><td><code class="inline-code">POST</code></td><td>เพิ่มข้อมูลใหม่</td><td><code class="inline-code">POST /api/students</code> เพิ่มนักศึกษา</td></tr>
                    <tr><td><code class="inline-code">PUT</code></td><td>แก้ไขข้อมูลทั้งรายการ</td><td><code class="inline-code">PUT /api/students/1</code> แก้ข้อมูลคนที่ 1</td></tr>
                    <tr><td><code class="inline-code">DELETE</code></td><td>ลบข้อมูล</td><td><code class="inline-code">DELETE /api/students/1</code> ลบคนที่ 1</td></tr>
                </table>
                <p><strong>Status Code</strong> คือตัวเลข 3 หลักที่บอกผลลัพธ์ ดูจากตัวแรกก็รู้ประเภท:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="26%">กลุ่ม</th><th>รหัสที่ใช้บ่อย</th></tr>
                    <tr><td><strong>2xx สำเร็จ</strong></td><td>200 OK, 201 Created (สร้างแล้ว), 204 No Content (สำเร็จ ไม่มีข้อมูลส่งกลับ)</td></tr>
                    <tr><td><strong>3xx ไปที่อื่น หรือใช้ของเดิม</strong></td><td>301 ย้ายถาวร, 302 ย้ายชั่วคราว, 304 ข้อมูลไม่เปลี่ยน</td></tr>
                    <tr><td><strong>4xx ฝั่ง Client ผิด</strong></td><td>400 ข้อมูลไม่ถูกต้อง, 401 ยังไม่ยืนยันตัวตน, 403 ไม่มีสิทธิ์, 404 ไม่พบ</td></tr>
                    <tr><td><strong>5xx ฝั่ง Server ผิด</strong></td><td>500 เกิดข้อผิดพลาดภายใน, 503 ยังไม่พร้อมให้บริการ</td></tr>
                </table>
                <p>Node.js มีโมดูล <code class="inline-code">node:http</code> สำหรับสร้างเซิร์ฟเวอร์ในตัว ตัวอย่างนี้ต้องกำหนด Status, Header และ Body เองทั้งหมด จึงเห็นส่วนประกอบของ HTTP ชัดเจน:</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — เซิร์ฟเวอร์จาก node:http</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const http = require("node:http");

const server = http.createServer((req, res) =&gt; {
  console.log("มีคำขอเข้ามา:", req.method, req.url);

  if (req.method === "GET" &amp;&amp; req.url === "/") {
    res.writeHead(200, { "Content-Type": "text/plain; charset=utf-8" });
    res.end("สวัสดีจากเซิร์ฟเวอร์");
    return;
  }

  res.writeHead(404, { "Content-Type": "text/plain; charset=utf-8" });
  res.end("ไม่พบหน้าที่ต้องการ");
});

server.listen(4000, () =&gt; {
  console.log("เซิร์ฟเวอร์ทำงานที่ http://localhost:4000");
});

// 📮 GET /
// 📮 GET /about
// 📮 POST /</pre>
</div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> (1) กดปุ่มทั้ง 3 คำขอ แล้วเปรียบเทียบ Status Code (2) เพิ่มเส้นทาง <code class="inline-code">/about</code> ที่ตอบชื่อของตนเองด้วย 200</div>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://developer.mozilla.org/en-US/docs/Web/HTTP/Guides/Overview" target="_blank" rel="noopener">MDN: Overview of HTTP</a> · <a href="https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Status" target="_blank" rel="noopener">MDN: HTTP response status codes</a></div>

                <!-- ===================== 1.3 ===================== -->
                <h4 class="topic-title" id="topic-1-3">เรื่องที่ 1.3: API และ JSON</h4>
                <p>
                    <strong>API</strong> (Application Programming Interface) คือช่องทางที่โปรแกรมหนึ่งเปิดให้โปรแกรมอื่นเรียกใช้ตามข้อตกลงที่กำหนด <strong>Web API</strong> เปิดช่องทางนี้ผ่าน HTTP และส่ง <strong>ข้อมูล</strong> กลับไป ไม่ใช่หน้าเว็บ เว็บและแอปมือถือจึงใช้ API ตัวเดียวกันได้
                </p>
                <p>
                    <strong>REST</strong> คือแนวทางออกแบบ API ที่ใช้ Path แทนสิ่งของ (เช่น <code class="inline-code">/api/students</code>) และใช้ Method แทนการกระทำ จะเรียนการออกแบบละเอียดใน <a href="unit6.php">หน่วยที่ 6</a>
                </p>
                <p>
                    ข้อมูลที่รับส่งมักอยู่ในรูปแบบ <strong>JSON</strong> (JavaScript Object Notation) ซึ่งเป็น <strong>ข้อความ</strong> ที่หน้าตาคล้ายออบเจกต์ ชื่อคีย์และข้อความต้องอยู่ในเครื่องหมายคำพูดคู่ ห้ามมีเครื่องหมายจุลภาคหลังรายการสุดท้าย และใส่คอมเมนต์ไม่ได้
                </p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — แปลงออบเจกต์กับ JSON</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const student = { id: 1, name: "มานี มีนา", score: 78, passed: true };

// ออบเจกต์ → ข้อความ JSON (ก่อนส่งออกไป)
const text = JSON.stringify(student);
console.log(typeof text, text);

// ข้อความ JSON → ออบเจกต์ (หลังได้รับมา)
const data = JSON.parse('{"name":"ปิติ ชูใจ","score":64}');
console.log(typeof data, data.name, data.score + 1);

// JSON ที่เขียนผิดจะเกิด Error ต้องเตรียมรับมือ
try {
  JSON.parse("{name: 'ปิติ'}");
} catch (err) {
  console.log("อ่าน JSON ไม่ได้:", err.message);
}</pre>
</div>

                <!-- ===================== 1.4 ===================== -->
                <h4 class="topic-title" id="topic-1-4">เรื่องที่ 1.4: Node.js และภาษาที่ใช้ในวิชานี้</h4>
                <p>
                    เดิม JavaScript ใช้งานในเบราว์เซอร์เป็นหลัก <strong>Node.js</strong> (เปิดตัวปี 2009) นำ V8 ซึ่งเป็นตัวประมวลผล JavaScript ของ Chrome มาทำงานนอกเบราว์เซอร์ และเพิ่มความสามารถที่เซิร์ฟเวอร์ต้องใช้ เช่น เปิดพอร์ตและอ่านเขียนไฟล์ ภาษาจึงเหมือนกัน แต่สิ่งที่มีให้ใช้ต่างกัน:
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="50%">สิ่งที่ใช้ได้</th><th>เบราว์เซอร์</th><th>Node.js</th></tr>
                    <tr><td>ตัวแปร ฟังก์ชัน อาร์เรย์ <code class="inline-code">console</code> <code class="inline-code">fetch</code></td><td>✅</td><td>✅</td></tr>
                    <tr><td><code class="inline-code">document</code> <code class="inline-code">window</code> (หน้าเว็บ)</td><td>✅</td><td>❌</td></tr>
                    <tr><td><code class="inline-code">require()</code> <code class="inline-code">process</code> ระบบไฟล์ เปิดพอร์ต</td><td>❌</td><td>✅</td></tr>
                </table>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — ตรวจสภาพแวดล้อม</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>console.log("เวอร์ชัน Node.js:", process.version);
console.log("ระบบปฏิบัติการ:", process.platform);
console.log("มี require ไหม:", typeof require);
console.log("มี document ไหม:", typeof document);</pre>
</div>
                <p>วิชานี้ใช้ Node.js 22 ซึ่งเป็นรุ่น <strong>LTS</strong> (Long Term Support: รุ่นที่ได้รับการดูแลระยะยาว เหมาะกับงานจริง) เวอร์ชันเดียวกับวิชา Front-End และผลลัพธ์บรรทัดที่ 2 เป็น <code class="inline-code">linux</code> เพราะ Container ทำงานบน Linux แม้เครื่องเราเป็น Windows</p>

                <div class="ts-box">
                    <strong>🔷 เทียบกับ TypeScript: ทำไม Back-End ใช้ JavaScript แต่ Front-End ใช้ TypeScript</strong>
                    <p>TypeScript คือ JavaScript ที่เพิ่มการระบุชนิดข้อมูล และตรวจความผิดพลาดก่อนรัน ใช้กับ Node.js ได้ทั้งสองภาษา สมมติพิมพ์ชื่อ <code class="inline-code">score</code> ผิดเป็น <code class="inline-code">scroe</code>:</p>
                    <table class="grading-table" style="margin: 10px 0;">
                        <tr style="background:#f1f5f9;"><th width="30%">ภาษา</th><th>ผลลัพธ์จริง</th></tr>
                        <tr><td>JavaScript</td><td>ไม่มี Error แต่แสดง "ไม่ผ่าน" ทั้งที่ได้ 78 คะแนน</td></tr>
                        <tr><td>TypeScript (คำสั่ง <code class="inline-code">tsc</code>)</td><td><code class="inline-code">error TS2551: Property 'scroe' does not exist ... Did you mean 'score'?</code></td></tr>
                    </table>
                    <p>วิชานี้ใช้ JavaScript เป็นหลัก เพื่อให้เรียนได้ทันทีโดยไม่ต้องรู้ TypeScript มาก่อน และได้ฝึก <strong>ตรวจข้อมูลที่รับเข้ามาขณะโปรแกรมทำงาน</strong> ซึ่งจำเป็นเสมอแม้ใช้ TypeScript ตั้งแต่หน่วยที่ 4 จะมีกล่องเทียบกับ TypeScript แบบนี้ให้อ่านเสริม (ไม่คิดคะแนน)</p>
                </div>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — พิมพ์ชื่อผิด แต่ไม่มี Error</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const student = { name: "มานี", score: 78 };

console.log(student.scroe);   // ไม่มีคีย์นี้ ได้ undefined
console.log(student.scroe &gt;= 50 ? "ผ่าน" : "ไม่ผ่าน");</pre>
</div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> แก้ <code class="inline-code">scroe</code> เป็น <code class="inline-code">score</code> ทั้งสองบรรทัดแล้วรันใหม่ จากนั้นตอบว่าทำไมโปรแกรมแรกจึงไม่แจ้ง Error</div>

                <!-- ===================== 1.5 ===================== -->
                <h4 class="topic-title" id="topic-1-5">เรื่องที่ 1.5: Express เซิร์ฟเวอร์ตัวแรก</h4>
                <p>
                    ถ้าใช้ <code class="inline-code">node:http</code> อย่างเดียว ยิ่งมีหลายเส้นทางก็ยิ่งต้องเขียน <code class="inline-code">if</code> ยาวขึ้น <strong>Express</strong> เป็นเฟรมเวิร์กที่ช่วยจับคู่ Method กับ Path อ่านข้อมูลที่ส่งมา และตอบ JSON ได้ในคำสั่งเดียว แต่ละเส้นทางเรียกว่า <strong>Route</strong>:
                </p>
                <p style="text-align:center;"><code class="inline-code">app.METHOD(PATH, (req, res) =&gt; { ... })</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="32%">คำสั่ง</th><th>ความหมาย</th></tr>
                    <tr><td><code class="inline-code">req.query</code></td><td>ข้อมูลจาก Query String</td></tr>
                    <tr><td><code class="inline-code">req.body</code></td><td>ข้อมูลจาก Body ต้องเปิดใช้ <code class="inline-code">express.json()</code> ก่อน</td></tr>
                    <tr><td><code class="inline-code">res.send("ข้อความ")</code></td><td>ตอบเป็นข้อความหรือ HTML</td></tr>
                    <tr><td><code class="inline-code">res.json({ ... })</code></td><td>ตอบเป็น JSON และตั้ง Content-Type ให้</td></tr>
                    <tr><td><code class="inline-code">res.status(404)</code></td><td>กำหนด Status Code (ถ้าไม่กำหนดคือ 200) ต้องตามด้วย <code class="inline-code">.json()</code> หรือ <code class="inline-code">.send()</code></td></tr>
                </table>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">JavaScript (Node.js) — Express 5</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const express = require("express");

const app = express();
app.use(express.json());   // แปลง Body แบบ JSON เป็นออบเจกต์ใน req.body

app.get("/", (req, res) =&gt; {
  res.send("Score API หน่วยที่ 1 ทำงานแล้ว");
});

app.get("/api/hello", (req, res) =&gt; {
  const name = req.query.name || "ผู้มาเยือน";
  res.json({ message: `สวัสดี ${name}` });
});

app.post("/api/echo", (req, res) =&gt; {
  res.json({ received: req.body });
});

app.listen(4000, () =&gt; {
  console.log("Score API ทำงานที่ http://localhost:4000");
});

// 📮 GET /
// 📮 GET /api/hello
// 📮 GET /api/hello?name=มานี
// 📮 POST /api/echo {"name":"มานี","score":78}
// 📮 GET /api/students</pre>
</div>
                <p>
                    คำขอสุดท้ายได้ <strong>404</strong> พร้อมข้อความ <code class="inline-code">Cannot GET /api/students</code> ซึ่ง Express ตอบให้เองเมื่อไม่มี Route ใดตรง แต่เป็น HTML ในปฏิบัติการเราจะเปลี่ยนให้ตอบเป็น JSON
                </p>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> (1) เพิ่ม <code class="inline-code">GET /api/time</code> ที่ตอบ <code class="inline-code">{ now: new Date() }</code> (2) เพิ่มบรรทัด <code class="inline-code">// 📮 GET /api/time</code> แล้วรันใหม่ (3) ลบบรรทัด <code class="inline-code">app.use(express.json());</code> แล้วส่ง POST ดูว่า <code class="inline-code">received</code> หายไปเพราะอะไร</div>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://expressjs.com/en/starter/basic-routing.html" target="_blank" rel="noopener">Express: Basic routing</a> · <a href="https://nodejs.org/en/learn/getting-started/introduction-to-nodejs" target="_blank" rel="noopener">Introduction to Node.js</a></div>

                <!-- ===================== 1.6 ===================== -->
                <h4 class="topic-title" id="topic-1-6">เรื่องที่ 1.6: Docker สำหรับงาน Back-End</h4>
                <p>
                    โปรแกรมที่รันได้ในเครื่องหนึ่งอาจรันไม่ได้ในอีกเครื่อง เพราะเวอร์ชัน Node.js หรือการตั้งค่าต่างกัน <strong>Docker</strong> แก้ปัญหานี้ด้วยการรวมโปรแกรมและสิ่งที่ต้องใช้ไว้ด้วยกัน ทุกคนในห้องจึงได้ Node.js 22 เหมือนกันโดยไม่ต้องติดตั้งลงเครื่อง และหน่วยที่ 7 จะเปิดฐานข้อมูล PostgreSQL ด้วยวิธีเดียวกัน
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="20%">คำศัพท์</th><th>ความหมาย</th></tr>
                    <tr><td><strong>Image</strong></td><td>ต้นแบบที่อ่านได้อย่างเดียว เช่น <code class="inline-code">node:22-alpine</code> (Node.js 22 บน Linux ขนาดเล็ก)</td></tr>
                    <tr><td><strong>Container</strong></td><td>โปรแกรมที่กำลังทำงานจาก Image ลบแล้วสร้างใหม่ได้เสมอ</td></tr>
                    <tr><td><strong>Port mapping</strong></td><td><code class="inline-code">"4000:4000"</code> เชื่อมพอร์ตของเครื่องเรา (ตัวหน้า) กับพอร์ตใน Container (ตัวหลัง)</td></tr>
                    <tr><td><strong>Volume</strong></td><td>ที่เก็บข้อมูลนอก Container ทำให้ข้อมูลไม่หายเมื่อสร้าง Container ใหม่</td></tr>
                    <tr><td><strong>Docker Compose</strong></td><td>เขียนการตั้งค่าทั้งหมดไว้ในไฟล์ <code class="inline-code">docker-compose.yml</code> แล้วเปิดด้วยคำสั่งเดียว</td></tr>
                </table>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit1-docker-dev.svg" alt="แผนภาพเครื่อง Windows เชื่อมกับ Container score-api ผ่านพอร์ต 4000 และโฟลเดอร์ที่ใช้ร่วมกัน ส่วน node_modules เก็บใน Docker Volume" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 1.3:</strong> การทำงานของ Docker ในปฏิบัติการหน่วยนี้
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>

                <!-- ===================== 1.7 ===================== -->
                <h4 class="topic-title" id="topic-1-7">เรื่องที่ 1.7: Git ระบบควบคุมเวอร์ชัน</h4>
                <p>
                    <strong>Git</strong> บันทึกประวัติของโค้ดเป็นจุด ๆ เรียกว่า <strong>commit</strong> ย้อนดูและกู้คืนได้ ส่วน <strong>GitHub</strong> คือบริการเก็บโค้ดออนไลน์ให้ทำงานร่วมกัน โค้ดเดินทางเป็น 4 ขั้น:
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="32%">ขั้น</th><th width="32%">คำสั่ง</th><th>ผลลัพธ์</th></tr>
                    <tr><td>1. แก้ไฟล์ (Working Directory)</td><td><code class="inline-code">git status</code></td><td>ดูว่าไฟล์ใดเปลี่ยน</td></tr>
                    <tr><td>2. เลือกไฟล์ (Staging Area)</td><td><code class="inline-code">git add .</code></td><td>เตรียมไฟล์ที่จะบันทึก</td></tr>
                    <tr><td>3. บันทึก (Local Repository)</td><td><code class="inline-code">git commit -m "ข้อความ"</code></td><td>ได้จุดบันทึกในเครื่อง</td></tr>
                    <tr><td>4. ส่งขึ้น GitHub (Remote)</td><td><code class="inline-code">git push</code></td><td>คนอื่นเห็นงานของเรา</td></tr>
                </table>
                <ul style="margin-left: 20px; line-height: 1.8;">
                    <li><strong>Branch</strong> คือเส้นทางแยกสำหรับทำงานใหม่โดยไม่กระทบ <code class="inline-code">main</code> เมื่อเสร็จจึงรวมกลับ (<strong>merge</strong>)</li>
                    <li><strong>.gitignore</strong> คือรายชื่อสิ่งที่ไม่เก็บเข้า Git: <code class="inline-code">node_modules/</code> (ใหญ่และติดตั้งใหม่ได้) และ <code class="inline-code">.env</code> (มีรหัสผ่าน)</li>
                    <li>ข้อความ commit ที่ดีบอกว่าทำอะไร วิชานี้ใช้รูปแบบ <code class="inline-code">feat: ...</code> เมื่อเพิ่มความสามารถ <code class="inline-code">fix: ...</code> เมื่อแก้ข้อผิดพลาด และ <code class="inline-code">docs: ...</code> เมื่อแก้เอกสาร</li>
                </ul>
                <div class="read-more">📖 ตัวอย่างการแตก Branch, Merge และการแก้ Conflict พร้อมภาพ อยู่ใน <a href="<?php echo $base_dir; ?>frontend/unit1.php#topic-1-6">Front-End หน่วยที่ 1 เรื่องที่ 1.6</a> · เอกสาร: <a href="https://docs.github.com/en/get-started/start-your-journey/hello-world" target="_blank" rel="noopener">GitHub Docs: Hello World</a></div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ตัวอย่างการปฏิบัติการทีละขั้นตอน (Step-by-Step Walkthrough)</h3>
                <p>ปฏิบัติการนี้สร้างโปรเจกต์ <strong>score-api</strong> ที่จะใช้ต่อทุกหน่วย ขอให้เก็บโฟลเดอร์นี้ไว้ตลอดเทอม เมื่อจบหน่วยจะได้โครงสร้างดังนี้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">โครงสร้างไฟล์</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>score-api/
├── docker-compose.yml   ← วิธีเปิด Node.js ใน Docker
├── package.json         ← ชื่อโปรเจกต์ คำสั่ง และแพ็กเกจที่ใช้
├── package-lock.json    ← เวอร์ชันที่แน่นอนของทุกแพ็กเกจ (สร้างอัตโนมัติ)
├── src/
│   └── server.js        ← โค้ดของเซิร์ฟเวอร์
├── .gitignore
└── README.md</pre>
</div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>เตรียมเครื่องมือ</strong>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>Docker Desktop</strong> จาก <code class="inline-code">docker.com/products/docker-desktop</code> เปิดทิ้งไว้จนสถานะเป็น Running</li>
                            <li><strong>Git for Windows</strong> จาก <code class="inline-code">git-scm.com</code> ใช้ค่าเริ่มต้นได้ทุกหน้าจอ</li>
                            <li><strong>Visual Studio Code</strong> จาก <code class="inline-code">code.visualstudio.com</code> เปิด Terminal ด้วยเมนู Terminal &gt; New Terminal</li>
                            <li><strong>Postman</strong> จาก <code class="inline-code">postman.com/downloads</code></li>
                        </ol>
                        <p>ไม่ต้องติดตั้ง Node.js เพราะจะใช้ตัวที่อยู่ใน Docker ตรวจว่าเครื่องมือพร้อม (ทุกคำสั่งต้องแสดงเลขเวอร์ชัน):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker --version
docker compose version
git --version
docker run --rm node:22-alpine node -v</pre>
</div>
                        <p>คำสั่งสุดท้ายดาวน์โหลด Image ในครั้งแรก แล้วต้องแสดงเลขที่ขึ้นต้นด้วย <code class="inline-code">v22</code> ถ้ายังไม่เคยตั้งชื่อผู้ใช้ Git ในเครื่องนี้ ให้ตั้งเป็นชื่อและอีเมลของบัญชี GitHub ของตนเอง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git config --global user.name "Somchai Jaidee"
git config --global user.email "somchai@example.com"
git config --global init.defaultBranch main</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>สร้างโฟลเดอร์และไฟล์ docker-compose.yml</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>mkdir score-api
cd score-api
code .</pre>
</div>
                        <p>ใน VS Code สร้างไฟล์ชื่อ <code class="inline-code">docker-compose.yml</code> (ย่อหน้าด้วยช่องว่าง 2 ตัวอักษร ห้ามใช้ Tab):</p>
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
    ports:
      - "4000:4000"
    volumes:
      - .:/app
      - node_modules:/app/node_modules

volumes:
  node_modules:</pre>
</div>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><code class="inline-code">command</code> ติดตั้งแพ็กเกจแล้วเปิดเซิร์ฟเวอร์โหมดพัฒนา ทุกครั้งที่ Container เริ่ม</li>
                            <li><code class="inline-code">.:/app</code> ทำให้ Container เห็นไฟล์ที่เราแก้ใน Windows</li>
                            <li><code class="inline-code">node_modules:/app/node_modules</code> เก็บแพ็กเกจไว้ใน Volume ของ Docker ไม่ปนกับไฟล์ใน Windows</li>
                        </ul>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>สร้าง package.json และติดตั้ง Express</strong>
                        <p><code class="inline-code">docker compose run --rm api</code> แปลว่า เปิด Container ชั่วคราวเพื่อรันคำสั่งที่ตามมา แล้วลบทิ้ง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose run --rm api npm init -y
docker compose run --rm api npm install express
docker compose run --rm api npm install --save-dev nodemon</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ติดตั้ง Express)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>added 65 packages, and audited 66 packages in 2s

31 packages are looking for funding
  run `npm fund` for details

found 0 vulnerabilities</pre>
</div>
                        <p><strong>nodemon</strong> ช่วยเปิดเซิร์ฟเวอร์ใหม่เมื่อแก้ไฟล์ ใช้เฉพาะตอนพัฒนา จึงติดตั้งด้วย <code class="inline-code">--save-dev</code> จากนั้นเปิด <code class="inline-code">package.json</code> แก้ให้เป็นดังนี้ (เลขเวอร์ชันของแพ็กเกจอาจใหม่กว่านี้ได้ ให้คงเลขที่ npm เขียนไว้):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">package.json</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>{
  "name": "score-api",
  "version": "0.1.0",
  "description": "Score API วิชา Back-End",
  "private": true,
  "main": "src/server.js",
  "scripts": {
    "dev": "nodemon --legacy-watch src/server.js",
    "start": "node src/server.js"
  },
  "dependencies": {
    "express": "^5.3.0"
  },
  "devDependencies": {
    "nodemon": "^3.1.14"
  }
}</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ข้อสังเกตและปัญหาที่พบบ่อย</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">2 moderate severity vulnerabilities</code> หลังติดตั้ง nodemon</strong> — ขณะจัดทำบทเรียน npm แจ้งช่องโหว่ระดับปานกลางในแพ็กเกจ <code class="inline-code">minimatch</code> ที่ nodemon ใช้ ซึ่งเป็นเครื่องมือตอนพัฒนาเท่านั้น ตรวจเฉพาะแพ็กเกจที่ใช้ตอนทำงานจริงได้ด้วย <code class="inline-code">docker compose run --rm api npm audit --omit=dev</code> ซึ่งได้ <code class="inline-code">found 0 vulnerabilities</code> อย่าใช้ <code class="inline-code">npm audit fix --force</code> โดยไม่อ่านก่อน เพราะอาจเปลี่ยนไปใช้เวอร์ชันที่เข้ากันไม่ได้</li>
                                <li><strong>ทำไมใช้ <code class="inline-code">--legacy-watch</code></strong> — เมื่อแก้ไฟล์ใน Windows สัญญาณการเปลี่ยนแปลงมักไม่ถูกส่งเข้าไปใน Container ตัวเลือกนี้สั่งให้ nodemon ตรวจไฟล์เป็นระยะแทน (ทดลองแล้ว <code class="inline-code">node --watch</code> ที่มากับ Node.js ไม่เปิดเซิร์ฟเวอร์ใหม่ให้ในกรณีนี้)</li>
                                <li><strong><code class="inline-code">no configuration file provided</code></strong> — Terminal ไม่ได้อยู่ในโฟลเดอร์ score-api ให้ใช้คำสั่ง <code class="inline-code">cd</code> เข้าไปก่อน</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>เขียนเซิร์ฟเวอร์ตัวแรกและเปิดใช้งาน</strong>
                        <p>สร้างโฟลเดอร์ <code class="inline-code">src</code> และไฟล์ <code class="inline-code">src/server.js</code> (<code class="inline-code">process.env.PORT</code> คือค่าพอร์ตที่กำหนดจากภายนอก ถ้าไม่กำหนดใช้ 4000):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/server.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const express = require("express");

const app = express();
const PORT = process.env.PORT || 4000;

app.get("/", (req, res) =&gt; {
  res.send("Score API หน่วยที่ 1 ทำงานแล้ว");
});

app.listen(PORT, () =&gt; {
  console.log(`Score API ทำงานที่ http://localhost:${PORT}`);
});</pre>
</div>
                        <p>เปิดเซิร์ฟเวอร์ในเบื้องหลัง แล้วดูข้อความการทำงาน (กด Ctrl+C เพื่อเลิกดู เซิร์ฟเวอร์ยังทำงานต่อ):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose up -d
docker compose logs -f api</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>&gt; score-api@0.1.0 dev
&gt; nodemon --legacy-watch src/server.js

[nodemon] 3.1.14
[nodemon] to restart at any time, enter `rs`
[nodemon] watching path(s): *.*
[nodemon] watching extensions: js,mjs,cjs,json
[nodemon] starting `node src/server.js`
Score API ทำงานที่ http://localhost:4000</pre>
</div>
                        <p>เปิดเบราว์เซอร์ไปที่ <code class="inline-code">http://localhost:4000</code> ต้องเห็น <strong>Score API หน่วยที่ 1 ทำงานแล้ว</strong></p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">error during connect</code> หรือ <code class="inline-code">dockerDesktopLinuxEngine</code></strong> — ยังไม่ได้เปิด Docker Desktop</li>
                                <li><strong><code class="inline-code">port is already allocated</code> หรือ <code class="inline-code">The container name "/score-api" is already in use</code></strong> — มักเป็น Score API ฉบับสำเร็จรูปของวิชา Front-End ที่ใช้พอร์ตและชื่อเดียวกัน ให้ไปที่โฟลเดอร์ของชุดนั้นแล้วสั่ง <code class="inline-code">docker compose down</code> ก่อน (อย่าใส่ <code class="inline-code">-v</code> เพราะจะลบข้อมูลในฐานข้อมูล) และเก็บสองชุดไว้คนละโฟลเดอร์หลัก</li>
                                <li><strong>เปิดเว็บไม่ได้ในช่วงแรก</strong> — กำลังติดตั้งแพ็กเกจ รอจน Log แสดงบรรทัดสุดท้ายตามตัวอย่าง</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>เพิ่มเส้นทางที่ตอบเป็น JSON</strong>
                        <p>แก้ <code class="inline-code">src/server.js</code> เป็นฉบับเต็มนี้ เมื่อบันทึกไฟล์ Log จะแสดง <code class="inline-code">restarting due to changes...</code> และเซิร์ฟเวอร์เปิดใหม่เอง:</p>
<div class="code-window" data-run-node>
    <div class="code-header">
        <span class="code-lang">src/server.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const express = require("express");

const app = express();
const PORT = process.env.PORT || 4000;

// แปลง Body ที่เป็น JSON ให้เป็นออบเจกต์ใน req.body
app.use(express.json());

app.get("/", (req, res) =&gt; {
  res.send("Score API หน่วยที่ 1 ทำงานแล้ว");
});

// ใช้ตรวจว่าเซิร์ฟเวอร์ยังทำงานอยู่ (Health Check)
app.get("/api/health", (req, res) =&gt; {
  res.json({ status: "ok", uptime: Math.floor(process.uptime()) });
});

// อ่านค่าจาก Query String เช่น /api/hello?name=มานี
app.get("/api/hello", (req, res) =&gt; {
  const name = req.query.name || "ผู้มาเยือน";
  res.json({ message: `สวัสดี ${name}` });
});

// ส่งสิ่งที่ได้รับกลับไป ใช้ทดลองส่ง Body แบบ JSON
app.post("/api/echo", (req, res) =&gt; {
  res.json({ contentType: req.headers["content-type"], received: req.body });
});

// ไม่ตรงกับเส้นทางใดข้างบน → ตอบ 404 เป็น JSON (ต้องอยู่ล่างสุด)
app.use((req, res) =&gt; {
  res.status(404).json({ message: `ไม่พบเส้นทาง ${req.method} ${req.path}` });
});

app.listen(PORT, () =&gt; {
  console.log(`Score API ทำงานที่ http://localhost:${PORT}`);
});

// 📮 GET /api/health
// 📮 GET /api/hello?name=มานี
// 📮 POST /api/echo {"name":"มานี","score":78}
// 📮 GET /api/students</pre>
</div>
                        <p>กล่องนี้รันในหน้าเว็บได้ด้วย ใช้ตรวจความเข้าใจก่อนพิมพ์ในโปรเจกต์จริง (บรรทัด <code class="inline-code">// 📮</code> ไม่ต้องใส่ในไฟล์จริง)</p>
                        <p><strong>ฝึกอ่าน Error:</strong> แก้ <code class="inline-code">express()</code> เป็น <code class="inline-code">expres()</code> แล้วบันทึก ดู Log จะพบ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ReferenceError: expres is not defined
    at Object.&lt;anonymous&gt; (/app/src/server.js:3:13)
    ...
Node.js v22.24.0
[nodemon] app crashed - waiting for file changes before starting...</pre>
</div>
                        <p>อ่าน 2 จุด: <strong>บรรทัดแรก</strong> บอกว่าผิดอะไร และ <strong><code class="inline-code">server.js:3:13</code></strong> บอกว่าอยู่บรรทัดที่ 3 ตัวอักษรที่ 13 แก้กลับแล้วบันทึก nodemon จะเปิดเซิร์ฟเวอร์ให้ใหม่</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>ทดสอบด้วย curl และ Postman</strong>
                        <p><strong>6.1 curl</strong> แสดงคำตอบ HTTP แบบดิบ <code class="inline-code">-i</code> คือแสดง Header ด้วย (<code class="inline-code">chcp 65001</code> ช่วยให้แสดงภาษาไทยได้ และต้องพิมพ์ <code class="inline-code">curl.exe</code> เพราะ <code class="inline-code">curl</code> ใน Windows PowerShell เป็นชื่อย่อของคำสั่งอื่น):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>chcp 65001
curl.exe -i http://localhost:4000/api/students</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>HTTP/1.1 404 Not Found
X-Powered-By: Express
Content-Type: application/json; charset=utf-8
Content-Length: 68
ETag: W/"44-zoBdeeS43Ht9AWfplyIw84cpgZM"
Date: Thu, 17 Dec 2026 02:01:07 GMT
Connection: keep-alive
Keep-Alive: timeout=5

{"message":"ไม่พบเส้นทาง GET /api/students"}</pre>
</div>
                        <p>เทียบกับรูปส่วนประกอบของ Response ในเรื่องที่ 1.2 จะเห็นครบทุกส่วน: บรรทัดแรก, Headers, บรรทัดว่าง และ Body</p>
                        <p><strong>6.2 Postman</strong> กดปุ่ม <strong>+</strong> เปิดแท็บใหม่ เลือก Method ใส่ URL แล้วกด <strong>Send</strong>:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/postman-localhost-3000.png" alt="หน้าจอ Postman มีช่องเลือก Method ช่อง URL ปุ่ม Send และส่วนแสดงผลด้านล่างที่มีสถานะ 200 OK" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 1.4:</strong> หน้าจอ Postman: ช่อง Method และ URL อยู่ด้านบน ผลลัพธ์และ Status Code อยู่ด้านล่าง (ในภาพใช้พอร์ต 3000 ให้เปลี่ยนเป็นพอร์ต 4000)
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ถ่ายจากหน้าจอการทำงานจริง</span>
            </figcaption>
        </figure>
    </div>
</div>
                        <table class="grading-table" style="margin: 15px 0;">
                            <tr style="background:#f1f5f9;"><th width="50%">คำขอ</th><th>ต้องได้</th></tr>
                            <tr><td><code class="inline-code">GET http://localhost:4000/api/health</code></td><td>200 และ <code class="inline-code">"status":"ok"</code></td></tr>
                            <tr><td><code class="inline-code">GET http://localhost:4000/api/hello?name=มานี</code></td><td>200 และ <code class="inline-code">"สวัสดี มานี"</code></td></tr>
                            <tr><td><code class="inline-code">POST http://localhost:4000/api/echo</code> พร้อม Body</td><td>200 และ <code class="inline-code">received</code> ตรงกับที่ส่ง</td></tr>
                            <tr><td><code class="inline-code">GET http://localhost:4000/api/students</code></td><td>404 (จะสร้างในหน่วยที่ 4)</td></tr>
                        </table>
                        <p>สำหรับ POST ให้เลือกแท็บ <strong>Body</strong> &gt; <strong>raw</strong> &gt; เลือกชนิดเป็น <strong>JSON</strong> แล้วใส่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Body (JSON)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>{
  "name": "มานี",
  "score": 78
}</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ผลลัพธ์ไม่มี <code class="inline-code">received</code></strong> — เลือกชนิดเป็น Text แทน JSON ทำให้ Content-Type เป็น <code class="inline-code">text/plain</code> <code class="inline-code">express.json()</code> จึงไม่แปลงให้ และ <code class="inline-code">req.body</code> เป็น <code class="inline-code">undefined</code></li>
                                <li><strong><code class="inline-code">ECONNREFUSED</code></strong> — เซิร์ฟเวอร์ไม่ได้ทำงาน ดูด้วย <code class="inline-code">docker compose ps</code> และ <code class="inline-code">docker compose logs api</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>บันทึกงานด้วย Git และเพิ่มเส้นทางบน Branch ใหม่</strong>
                        <p><strong>7.1</strong> สร้างไฟล์ <code class="inline-code">.gitignore</code> ก่อน commit แรกเสมอ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.gitignore</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>node_modules/
.env
*.log</pre>
</div>
                        <p><strong>7.2</strong> สร้าง <code class="inline-code">README.md</code> ให้คนอื่นเปิดโปรเจกต์ได้โดยไม่ต้องถาม:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">README.md</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># Score API

API ระบบคะแนน วิชา Back-End พัฒนาด้วย Node.js 22 และ Express 5

## วิธีรัน

ต้องมี Docker Desktop

```powershell
docker compose up -d
```

เปิด http://localhost:4000/api/health ต้องได้ `"status":"ok"`

## Endpoint

| Method | Path | ผลลัพธ์ |
|---|---|---|
| GET | / | ข้อความแนะนำ |
| GET | /api/health | สถานะของเซิร์ฟเวอร์ |
| GET | /api/hello?name=มานี | คำทักทาย |
| POST | /api/echo | ส่ง Body ที่ได้รับกลับไป |</pre>
</div>
                        <p><strong>7.3</strong> บันทึกครั้งแรก ตรวจด้วย <code class="inline-code">git status</code> ว่าไม่มี <code class="inline-code">node_modules</code> ในรายการ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git init
git status
git add .
git commit -m "feat: create Score API with Express"</pre>
</div>
                        <p><strong>7.4</strong> แตก Branch เพื่อเพิ่มเส้นทางใหม่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch -c feature/profile</pre>
</div>
                        <p>เพิ่มโค้ดนี้ใน <code class="inline-code">src/server.js</code> <strong>ก่อน</strong> ส่วนที่ตอบ 404:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">src/server.js (เพิ่ม)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>app.get("/api/profile", (req, res) =&gt; {
  res.json({ studentId: "6721001", name: "สมชาย ใจดี", level: "ปวส.1" });
});</pre>
</div>
                        <p>ทดสอบ <code class="inline-code">GET /api/profile</code> ให้ได้ 200 แล้วบันทึกและรวมกลับเข้า main:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git add .
git commit -m "feat: add profile endpoint"
git switch main
git merge feature/profile
git log --oneline</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (เฉพาะ merge และ log)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Updating c9a77f3..5ef424d
Fast-forward
 src/server.js | 4 ++++
 1 file changed, 4 insertions(+)

5ef424d feat: add profile endpoint
c9a77f3 feat: create Score API with Express</pre>
</div>
                        <p>ถ้าเพิ่มเส้นทางไว้ <strong>หลัง</strong> ส่วนที่ตอบ 404 จะได้ 404 เสมอ เพราะ Express ตรวจจากบนลงล่าง ทดลองได้ในกล่อง Try it Yourself ของขั้นตอนที่ 5</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>ส่งขึ้น GitHub และตรวจว่าเครื่องอื่นรันได้</strong>
                        <p>สร้าง Repository ว่างชื่อ <code class="inline-code">score-api</code> ใน GitHub (ไม่ต้องติ๊กสร้าง README) แล้วแทน <code class="inline-code">USERNAME</code> ด้วยชื่อบัญชีของตนเอง ครั้งแรก Git จะเปิดหน้าต่างให้เข้าสู่ระบบ GitHub:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git remote add origin https://github.com/USERNAME/score-api.git
git push -u origin main</pre>
</div>
                        <p>ทดสอบแบบคนที่เพิ่งได้รับงาน: ปิดชุดเดิม clone ไปโฟลเดอร์ใหม่ แล้วเปิดด้วยคำสั่งเดียวตาม README:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose down
cd ..
git clone https://github.com/USERNAME/score-api.git score-api-test
cd score-api-test
docker compose up -d
docker compose logs -f api</pre>
</div>
                        <p>เปิด <code class="inline-code">http://localhost:4000/api/health</code> ต้องได้ <code class="inline-code">"status":"ok"</code> แปลว่าโค้ดใน GitHub ครบ จากนั้นปิดชุดทดสอบและกลับไปชุดหลัก:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose down
cd ../score-api
docker compose up -d</pre>
</div>
                        <p><strong>คำสั่งที่ใช้ทุกครั้งที่เริ่มและเลิกเรียน:</strong> <code class="inline-code">docker compose up -d</code> เปิด และ <code class="inline-code">docker compose down</code> ปิด (โค้ดยังอยู่ครบ)</p>
                    </div>
                </div>

            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล (Assignment)</h3>
                <p><strong>ใบงานที่ 1: เพิ่มเส้นทางของตนเองใน Score API</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> ทำงานบน Branch ใหม่ชื่อ <code class="inline-code">feature/assignment-1</code> แล้ว:</p>
                <ul style="margin-left: 20px;">
                    <li>แก้ <code class="inline-code">GET /api/profile</code> ให้ตอบ JSON ของตนเอง มี <code class="inline-code">studentId</code>, <code class="inline-code">name</code> และ <code class="inline-code">level</code> (ไม่ใส่เบอร์โทรหรือเลขบัตรประชาชน)</li>
                    <li>เพิ่ม <code class="inline-code">GET /api/courses</code> ตอบรายวิชาที่เรียนในเทอมนี้อย่างน้อย 3 วิชา เป็นอาร์เรย์ของ <code class="inline-code">{ code, name }</code></li>
                    <li>เพิ่ม <code class="inline-code">GET /api/grade?score=78</code> ตอบ <code class="inline-code">{ score, grade }</code> โดยใช้ฟังก์ชันจากเรื่องที่ 1.1 (ค่าใน <code class="inline-code">req.query</code> เป็นข้อความ ต้องแปลงด้วย <code class="inline-code">Number()</code> ก่อน และตรวจ <code class="inline-code">NaN</code> ด้วย <code class="inline-code">Number.isNaN()</code>) ถ้าไม่ส่งคะแนน ไม่ใช่ตัวเลข หรืออยู่นอกช่วง 0–100 ให้ตอบ <strong>400</strong> พร้อม <code class="inline-code">{ message }</code></li>
                    <li>เพิ่มเส้นทางใหม่ในตารางของ README, commit ด้วยข้อความที่สื่อความหมายอย่างน้อย 2 ครั้ง, merge เข้า main และ push</li>
                    <li>ส่งลิงก์ GitHub และภาพหน้าจอ Postman 4 ภาพ: profile, courses, grade ที่ได้ 200 และ grade ที่ได้ 400</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• เส้นทาง profile และ courses ทำงานถูกต้องและตอบเป็น JSON (1 คะแนน)</li>
                    <li>• เส้นทาง grade ตัดเกรดถูกต้อง และตอบ 400 เมื่อข้อมูลผิด (1 คะแนน)</li>
                    <li>• clone จาก GitHub แล้วรันได้ด้วย <code class="inline-code">docker compose up -d</code> และไม่มี <code class="inline-code">node_modules</code> ใน Repository (1 คะแนน)</li>
                    <li>• ใช้ Branch และข้อความ commit เหมาะสม README ตรงกับโค้ด (1 คะแนน)</li>
                    <li>• ภาพหน้าจอครบ อธิบายส่วนประกอบของ Request และ Response ของตนเองได้ และส่งตรงเวลา (1 คะแนน)</li>
                </ul>
            </section>

            <div class="link-course-box">
                ➡️ <strong>หน่วยถัดไป:</strong> <a href="unit2.php">หน่วยที่ 2: Advanced JavaScript ES6+ for Back-End</a> ฝึกประมวลผลข้อมูลนักศึกษาและคะแนนด้วย JavaScript สมัยใหม่ ก่อนนำไปใช้ใน Score API
            </div>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/node-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/node-runner.js"); ?>"></script>
</body>

</html>
