<?php
$base_dir = "../";
$active_nav = "frontend";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 6: การเชื่อมต่อ RESTful API, การยืนยันตัวตน (Authentication) และฐานข้อมูล</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo filemtime(__DIR__ . "/../assets/css/style.css"); ?>">
    <style>
        .read-more { font-size: 0.9rem; color: #475569; background: #f0fdf4; border-left: 4px solid #04aa6d; padding: 8px 12px; border-radius: 6px; margin: 12px 0; }
        .read-more a { color: #047857; font-weight: 600; }
        .try-hint { font-size: 0.9rem; color: #1e3a8a; background: #eff6ff; border-left: 4px solid #2563eb; padding: 8px 12px; border-radius: 6px; margin: 12px 0; }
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
            <h2>หน่วยที่ 6: การเชื่อมต่อ RESTful API, การยืนยันตัวตน (Authentication) และฐานข้อมูล</h2>
            <p>สัปดาห์ที่ 7-8 | เวลาเรียนรวม 10 ชั่วโมง (ทฤษฎี 2 ชม. ปฏิบัติ 8 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p>
                        หน่วยนี้คือจุดที่ Front-End และ Back-End มาบรรจบกัน หน้าเว็บ Next.js ไม่เก็บข้อมูลไว้ในตัวเองอีกต่อไป แต่ <strong>ขอข้อมูลจาก RESTful API</strong> ผ่านโปรโตคอล HTTP ด้วยฟังก์ชัน <code class="inline-code">fetch()</code> แล้ว API เป็นผู้อ่านและเขียน <strong>ฐานข้อมูล PostgreSQL</strong> ให้ หน้าเว็บจึงต้องเข้าใจภาษาของ HTTP คือ Method, Header, Body และ Status Code และต้องรับมือกับทุกผลลัพธ์ที่เป็นไปได้ ทั้งสำเร็จ ข้อมูลไม่ถูกต้อง ไม่มีสิทธิ์ และเชื่อมต่อไม่ได้
                    </p>
                    <p>
                        ข้อมูลบางอย่าง เช่น การเพิ่มหรือลบคะแนน ต้องอนุญาตเฉพาะผู้ที่ <strong>ยืนยันตัวตน (Authentication)</strong> แล้วและ <strong>มีสิทธิ์ (Authorization)</strong> เท่านั้น หน่วยนี้ใช้ <strong>JSON Web Token (JWT)</strong>: ผู้ใช้ Login ครั้งเดียว ได้ Token กลับมา แล้วแนบ Token ไปกับทุกคำขอที่ต้องใช้สิทธิ์ ตัวอย่าง TypeScript และ React ในส่วนทฤษฎี <strong>เรียก API จำลองที่ทำงานเหมือน Score API จริงได้ในหน้าเว็บทันที</strong> จากนั้นในปฏิบัติการจะสร้าง Score API ตัวจริงด้วย Express + PostgreSQL 18 ใน Docker (ใช้ MySQL แทนได้ ดูกล่องเปรียบเทียบในขั้นตอนที่ 1) แล้วเปลี่ยนหน้า <code class="inline-code">/students</code> จากข้อมูลจำลองเป็นข้อมูลจริงจากฐานข้อมูล พร้อมหน้าเข้าสู่ระบบสำหรับครู
                    </p>
                </div>
            </section>

            <div class="link-course-box">
                🔗 <strong>เชื่อมโยงกับวิชา Back-End:</strong> Score API ในหน่วยนี้สร้างด้วย Express.js ตามแนวทางของ
                <a href="<?php echo $base_dir; ?>backend/unit1.php">หน่วยที่ 1: Introduction to Back-End Development</a> และใช้ระบบ JWT แบบเดียวกับ
                <a href="<?php echo $base_dir; ?>backend/unit8.php">หน่วยที่ 8: User Authentication &amp; Security (JWT)</a>
                ฐานข้อมูลใช้ <strong>PostgreSQL 18</strong> Image เดียวกับวิชาเทคโนโลยีการจัดการฐานข้อมูล (ผู้ที่ถนัด MySQL ใช้แทนได้ตามกล่องเปรียบเทียบในปฏิบัติการขั้นตอนที่ 1) ผู้ที่สร้าง API ของตนเองไว้แล้วในวิชา Back-End นำมาใช้แทนได้ โดยให้ API ทำงานที่พอร์ต <code class="inline-code">4000</code> (หน้าเว็บ Next.js ใช้พอร์ต 3000 อยู่แล้ว) และมีเส้นทางตามตารางในเรื่องที่ 6.1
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
                        <td>1. อธิบายโครงสร้างของคำขอและคำตอบ HTTP, หลักการ RESTful API และความหมายของ Status Code ได้<br>2. อธิบายหลักการทำงานของ fetch() และ CORS รวมถึงความต่างของการเรียก API จากเบราว์เซอร์และจากเซิร์ฟเวอร์ได้<br>3. อธิบายความต่างของ Authentication กับ Authorization โครงสร้างของ JWT และขั้นตอนการยืนยันตัวตนได้</td>
                    </tr>
                    <tr>
                        <td><strong>ด้านทักษะ (Practice - P)</strong></td>
                        <td>1. สร้างฟังก์ชันเรียก API ที่กำหนด Type ด้วย Generics และจัดการข้อผิดพลาดทุกกรณีได้<br>2. โหลด เพิ่ม และลบข้อมูลจริงจากฐานข้อมูลผ่าน API ในคอมโพเนนต์ React ได้<br>3. สร้างหน้า Login จัดเก็บ Token แนบ Token กับคำขอ และแสดงผลตามสิทธิ์ของผู้ใช้ได้<br>4. ตั้งค่า Environment Variable, CORS และเครือข่าย Docker ให้หน้าเว็บกับ API สื่อสารกันได้</td>
                    </tr>
                    <tr>
                        <td><strong>ด้านเจตคติ (Attitude - A)</strong></td>
                        <td>1. ตระหนักถึงความปลอดภัยในการจัดเก็บ Token และไม่ไว้วางใจการตรวจสอบที่ฝั่งหน้าเว็บเพียงอย่างเดียว<br>2. มีความรอบคอบในการตรวจสอบ Error จากการเชื่อมต่อ API และแจ้งผู้ใช้ด้วยข้อความที่เข้าใจได้</td>
                    </tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 6</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-6-1">เรื่องที่ 6.1: HTTP และ RESTful API — ภาษากลางระหว่างหน้าเว็บกับเซิร์ฟเวอร์</a></li>
                    <li><a href="#topic-6-2">เรื่องที่ 6.2: fetch() และ Response — fetch ไม่โยน Error เมื่อได้ 404</a></li>
                    <li><a href="#topic-6-3">เรื่องที่ 6.3: ส่งข้อมูลด้วย POST, PUT และ DELETE</a></li>
                    <li><a href="#topic-6-4">เรื่องที่ 6.4: ฟังก์ชันเรียก API ที่มี Type — Generics และคลาส ApiError</a></li>
                    <li><a href="#topic-6-5">เรื่องที่ 6.5: โหลดข้อมูลใน React — Loading, Error และการยกเลิกคำขอ</a></li>
                    <li><a href="#topic-6-6">เรื่องที่ 6.6: CORS, Environment Variable และเครือข่าย Docker</a></li>
                    <li><a href="#topic-6-7">เรื่องที่ 6.7: Authentication, Authorization และ JSON Web Token</a></li>
                    <li><a href="#topic-6-8">เรื่องที่ 6.8: ระบบ Login ใน React — AuthContext และการเก็บ Token อย่างปลอดภัย</a></li>
                    <li><a href="#topic-6-9">เรื่องที่ 6.9: โหลดข้อมูลใน Server Component และ Suspense</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: สร้าง Score API ด้วย Express + PostgreSQL และเชื่อมต่อหน้า /students พร้อมระบบ Login (9 ขั้นตอน)</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#2563eb;">
                <strong>▶ วิธีใช้บทเรียนนี้: เรียก API จำลองได้ทันทีในหน้าเว็บ</strong>
                <p>กล่องโค้ด <strong>TypeScript</strong> และ <strong>TSX (React)</strong> ในส่วนทฤษฎีมีปุ่ม 2 แบบเหมือนหน่วยที่ 4–5 คือ <strong style="color:#2563eb;">▶ ตรวจ Type แล้วรัน</strong> และ <strong style="color:#7c3aed;">⚡ รันแบบ tsx</strong> สิ่งที่เพิ่มขึ้นในหน่วยนี้คือ <code class="inline-code">fetch()</code> ในกล่องโค้ดจะส่งคำขอไปยัง <strong>Score API จำลอง</strong> ที่อยู่ <code class="inline-code">http://localhost:4000</code> ซึ่งทำงานในหน้าเว็บนี้เอง (ไม่ต้องเปิดเซิร์ฟเวอร์ใด ๆ) และตอบกลับด้วยเส้นทาง ข้อมูล Status Code และข้อความเดียวกับ Score API ตัวจริงที่จะสร้างในปฏิบัติการ</p>
                <ul style="margin: 8px 0 8px 20px; line-height: 1.8;">
                    <li>ทุกคำขอจะแสดงในกรอบ Console เป็นบรรทัดสีฟ้า เช่น <code class="inline-code">🌐 GET /api/students → 200 OK (312 ms)</code> คำขอที่ไม่สำเร็จจะเป็นสีชมพู คล้ายแท็บ Network ของ F12</li>
                    <li>API จำลองหน่วงเวลาประมาณ 0.3 วินาทีเหมือนเครือข่ายจริง และเริ่มต้นข้อมูลใหม่ทุกครั้งที่กดรัน (นักศึกษา 6 คน และบัญชีครู <code class="inline-code">teacher</code> / <code class="inline-code">password123</code>)</li>
                    <li>เรียกที่อยู่อื่นที่ไม่ใช่ <code class="inline-code">localhost:4000</code> จะได้ <code class="inline-code">TypeError: Failed to fetch</code> เหมือนเซิร์ฟเวอร์ปิดอยู่</li>
                </ul>
                <p><strong>คลิกแก้ไขโค้ดได้เลย</strong> บรรทัดที่ขึ้นต้นด้วย <code class="inline-code">// ❌</code> ให้ลบ <code class="inline-code">//</code> ออกแล้วกดตรวจ Type ถ้าแก้จนสับสนให้กด <strong>↺ คืนค่าเดิม</strong></p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <!-- ===================== 6.1 ===================== -->
                <h4 class="topic-title" id="topic-6-1">เรื่องที่ 6.1: HTTP และ RESTful API — ภาษากลางระหว่างหน้าเว็บกับเซิร์ฟเวอร์</h4>
                <p>
                    ในหน่วยที่ 5 ข้อมูลนักศึกษามาจาก Route Handler <code class="inline-code">/api/students</code> ที่คืนข้อมูลคงที่ เพิ่มหรือลบแล้วรีเฟรชหน้าก็หายไป ระบบจริงต้องเก็บข้อมูลไว้ใน <strong>ฐานข้อมูล</strong> แต่เบราว์เซอร์เชื่อมต่อฐานข้อมูลโดยตรงไม่ได้และไม่ควรทำ (ต้องเปิดเผยรหัสผ่านฐานข้อมูลให้ทุกคนเห็น) จึงต้องมีโปรแกรมฝั่งเซิร์ฟเวอร์คั่นกลาง เรียกว่า <strong>API (Application Programming Interface)</strong> หน้าเว็บส่ง <strong>คำขอ (Request)</strong> ไปที่ API แล้ว API ตรวจสอบสิทธิ์ อ่านหรือเขียนฐานข้อมูล และส่ง <strong>คำตอบ (Response)</strong> กลับมาในรูปแบบ JSON
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit6-http-anatomy.svg" alt="แผนภาพคำขอ POST /api/students ที่มี Header Content-Type และ Authorization และ Body เป็น JSON กับคำตอบ 201 Created ที่มี Header Access-Control-Allow-Origin และ Body เป็นข้อมูลที่สร้างแล้ว ด้านล่างเป็นตาราง Method GET POST PUT DELETE และ Status Code ที่ Score API ใช้" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 6.1:</strong> ส่วนประกอบของคำขอและคำตอบ HTTP, Method ของ REST และ Status Code ที่ใช้ในหน่วยนี้
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p>
                    <strong>REST (Representational State Transfer)</strong> คือแนวทางออกแบบ API ที่มองข้อมูลเป็น <strong>ทรัพยากร (Resource)</strong> ระบุด้วย URL ที่เป็นคำนาม เช่น <code class="inline-code">/api/students</code> (นักศึกษาทั้งหมด) และ <code class="inline-code">/api/students/8</code> (นักศึกษารหัส 8) แล้วใช้ <strong>HTTP Method</strong> บอกว่าจะทำอะไรกับทรัพยากรนั้น ไม่ต้องตั้งชื่อเส้นทางแบบคำกริยา เช่น <code class="inline-code">/api/deleteStudent?id=8</code> ตารางต่อไปนี้คือเส้นทางทั้งหมดของ <strong>Score API</strong> ที่ใช้ตลอดหน่วยนี้:
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="30%">Method และเส้นทาง</th><th width="18%">ต้อง Login</th><th>คำตอบเมื่อสำเร็จ / ไม่สำเร็จ</th></tr>
                    <tr><td><code class="inline-code">GET /api/students?q=คำค้น</code></td><td>ไม่ต้อง</td><td>200 + Array ของนักศึกษา (ค้นหาจากชื่อได้)</td></tr>
                    <tr><td><code class="inline-code">GET /api/students/:id</code></td><td>ไม่ต้อง</td><td>200 + นักศึกษา 1 คน / 404 ไม่พบ</td></tr>
                    <tr><td><code class="inline-code">POST /api/students</code></td><td>ครูเท่านั้น</td><td>201 + ข้อมูลที่บันทึก (มี id) / 400 ข้อมูลไม่ถูกต้อง / 401 / 403</td></tr>
                    <tr><td><code class="inline-code">PUT /api/students/:id</code></td><td>ครูเท่านั้น</td><td>200 + ข้อมูลใหม่ / 400 / 404 / 401 / 403</td></tr>
                    <tr><td><code class="inline-code">DELETE /api/students/:id</code></td><td>ครูเท่านั้น</td><td>204 (ไม่มี Body) / 404 / 401 / 403</td></tr>
                    <tr><td><code class="inline-code">POST /api/login</code></td><td>-</td><td>200 + <code class="inline-code">{ token, user }</code> / 401 ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง</td></tr>
                    <tr><td><code class="inline-code">POST /api/register</code></td><td>-</td><td>201 + <code class="inline-code">{ user }</code> (สิทธิ์ student) / 400 / 409 ชื่อผู้ใช้ซ้ำ</td></tr>
                    <tr><td><code class="inline-code">GET /api/profile</code></td><td>ต้อง</td><td>200 + <code class="inline-code">{ user }</code> / 401</td></tr>
                </table>
                <p>คุณสมบัติสำคัญของ HTTP คือ <strong>ไม่จำสถานะ (Stateless)</strong>: เซิร์ฟเวอร์ไม่จำว่าคำขอก่อนหน้ามาจากใคร ทุกคำขอต้องมีข้อมูลครบในตัวเอง นี่คือเหตุผลที่ต้องแนบ Token ไปกับ <em>ทุก</em> คำขอที่ต้องใช้สิทธิ์ (เรื่องที่ 6.7) กด <strong style="color:#2563eb;">▶ ตรวจ Type แล้วรัน</strong> เพื่อส่งคำขอแรกไปยัง API จำลอง:</p>
<div class="code-window" data-run-ts data-mock-api>
    <div class="code-header">
        <span class="code-lang">TypeScript</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// คำขอ GET ไปยัง Score API (API จำลองในหน้านี้ตอบเหมือนของจริงทุกประการ)
const res = await fetch("http://localhost:4000/api/students");

console.log("สถานะ:", res.status, res.statusText);
console.log("ชนิดข้อมูล:", res.headers.get("content-type"));

const students = await res.json();
console.table(students);

// ค้นหาด้วย Query String: ใช้ encodeURIComponent กับข้อความภาษาไทยหรือช่องว่าง
const q = encodeURIComponent("ใจ");
const found = await fetch(`http://localhost:4000/api/students?q=${q}`);
console.log(`ค้นหา "ใจ" พบ`, (await found.json()).length, "คน");

// ขอข้อมูลที่ไม่มีอยู่
const missing = await fetch("http://localhost:4000/api/students/99");
console.log("สถานะ:", missing.status, await missing.json());</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) เปลี่ยนเส้นทางเป็น <code class="inline-code">/api/student</code> (ไม่มี s) จะได้ 404 พร้อมข้อความ "ไม่พบเส้นทาง" (2) เปลี่ยน <code class="inline-code">99</code> เป็น <code class="inline-code">2</code> (3) เปลี่ยน <code class="inline-code">"ใจ"</code> เป็น <code class="inline-code">"สม"</code></div>
                <p class="read-more">📚 อ่านเพิ่มเติม (เอกสารทางการ): <a href="https://developer.mozilla.org/en-US/docs/Web/HTTP/Overview" target="_blank" rel="noopener">MDN — An overview of HTTP</a> · <a href="https://developer.mozilla.org/en-US/docs/Web/HTTP/Methods" target="_blank" rel="noopener">HTTP request methods</a> · <a href="https://developer.mozilla.org/en-US/docs/Web/HTTP/Status" target="_blank" rel="noopener">HTTP response status codes</a></p>

                <!-- ===================== 6.2 ===================== -->
                <h4 class="topic-title" id="topic-6-2">เรื่องที่ 6.2: fetch() และ Response — fetch ไม่โยน Error เมื่อได้ 404</h4>
                <p>
                    <code class="inline-code">fetch(url, options)</code> คืนค่าเป็น <code class="inline-code">Promise&lt;Response&gt;</code> การอ่านข้อมูลจึงมี <strong>2 จังหวะ</strong>: <code class="inline-code">await fetch()</code> รอจนได้ <strong>ส่วนหัวของคำตอบ</strong> (Status และ Header) แล้ว <code class="inline-code">await res.json()</code> รออ่าน <strong>Body</strong> จนจบและแปลงเป็นข้อมูล JavaScript (Body อ่านได้ครั้งเดียว เรียก <code class="inline-code">res.json()</code> ซ้ำจะเกิด Error) Property ที่ใช้บ่อยของ Response มีดังนี้
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="30%">Property / Method</th><th>ความหมาย</th></tr>
                    <tr><td><code class="inline-code">res.status</code></td><td>Status Code เป็นตัวเลข เช่น 200, 404</td></tr>
                    <tr><td><code class="inline-code">res.ok</code></td><td><code class="inline-code">true</code> เมื่อ Status อยู่ในช่วง 200–299 เท่านั้น</td></tr>
                    <tr><td><code class="inline-code">res.headers.get(ชื่อ)</code></td><td>อ่านค่า Header เช่น <code class="inline-code">content-type</code></td></tr>
                    <tr><td><code class="inline-code">res.json()</code> / <code class="inline-code">res.text()</code></td><td>อ่าน Body เป็น JSON หรือข้อความ (คืนค่า Promise) <code class="inline-code">res.json()</code> มี Type เป็น <code class="inline-code">Promise&lt;any&gt;</code> ต้องกำหนด Type เอง</td></tr>
                </table>
                <p>
                    จุดที่ผู้เริ่มต้นเข้าใจผิดมากที่สุดคือ <strong>fetch ไม่โยน Error เมื่อเซิร์ฟเวอร์ตอบ 4xx หรือ 5xx</strong> เพราะในมุมของ fetch การได้คำตอบกลับมาถือว่า "สำเร็จ" แล้ว ไม่ว่าคำตอบนั้นจะเป็น 404 หรือ 500 ก็ตาม fetch จะโยน Error (<code class="inline-code">TypeError</code>) เฉพาะเมื่อ <strong>ไปไม่ถึงเซิร์ฟเวอร์</strong> เช่น เซิร์ฟเวอร์ปิด พิมพ์ที่อยู่ผิด ไม่มีอินเทอร์เน็ต หรือถูกนโยบาย CORS ปิดกั้น (เรื่องที่ 6.6) ดังนั้น <code class="inline-code">try...catch</code> อย่างเดียวไม่พอ ต้องตรวจ <code class="inline-code">res.ok</code> ทุกครั้ง:
                </p>
<div class="code-window" data-run-ts data-mock-api>
    <div class="code-header">
        <span class="code-lang">TypeScript</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>interface Student {
  id: number;
  name: string;
  score: number;
}

async function getStudent(id: number) {
  try {
    const res = await fetch(`http://localhost:4000/api/students/${id}`);
    console.log(`id=${id} → fetch สำเร็จ, status = ${res.status}, ok = ${res.ok}`);
    if (!res.ok) {
      const body = await res.json(); // Score API ส่ง { message } มาบอกสาเหตุ
      console.log("  ⚠️ ไม่สำเร็จ:", body.message);
      return;
    }
    const student: Student = await res.json();
    console.log(`  ✅ ${student.name} ได้ ${student.score} คะแนน`);
  } catch (err) {
    // มาถึงตรงนี้เฉพาะเมื่อไปไม่ถึงเซิร์ฟเวอร์
    console.log("  💥 catch:", err);
  }
}

await getStudent(2);  // มีข้อมูล
await getStudent(99); // ไม่พบ: fetch ไม่โยน Error

// พอร์ตผิด (ไม่มีเซิร์ฟเวอร์) → fetch โยน TypeError
try {
  await fetch("http://localhost:3999/api/students");
} catch (err) {
  console.log("พอร์ต 3999 →", err);
}

// ❌ const isOk: string = (await fetch("http://localhost:4000/api/health")).ok;</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) ลบ <code class="inline-code">//</code> หน้าบรรทัด ❌ แล้วกดตรวจ Type จะพบ <code class="inline-code">Type 'boolean' is not assignable to type 'string'.</code> เพราะ TypeScript รู้ Type ของ Response จาก lib.dom (2) ลบบล็อก <code class="inline-code">if (!res.ok)</code> ทั้งบล็อกแล้วรันใหม่ จะเห็นว่า <code class="inline-code">getStudent(99)</code> พิมพ์ "undefined ได้ undefined คะแนน" โดยไม่มี Error ใด ๆ ซึ่งเป็นบั๊กที่หาได้ยากในโปรแกรมจริง</div>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API/Using_Fetch" target="_blank" rel="noopener">MDN — Using the Fetch API</a> · <a href="https://developer.mozilla.org/en-US/docs/Web/API/Response" target="_blank" rel="noopener">Response</a> · <a href="https://developer.mozilla.org/en-US/docs/Web/API/Response/ok" target="_blank" rel="noopener">Response.ok</a></p>

                <!-- ===================== 6.3 ===================== -->
                <h4 class="topic-title" id="topic-6-3">เรื่องที่ 6.3: ส่งข้อมูลด้วย POST, PUT และ DELETE</h4>
                <p>
                    การส่งข้อมูลไปยัง API ต้องระบุ Object ที่ 2 ของ fetch ให้ครบ 3 ส่วน: <code class="inline-code">method</code>, <code class="inline-code">headers</code> และ <code class="inline-code">body</code> โดยมีกฎที่ต้องจำ 2 ข้อ
                </p>
                <ul style="margin: 10px 0 10px 20px; line-height: 1.9;">
                    <li><strong>body ต้องเป็นข้อความ</strong> จึงต้องแปลง Object ด้วย <code class="inline-code">JSON.stringify()</code> ส่ง Object ตรง ๆ ไม่ได้ (TypeScript จะเตือน)</li>
                    <li><strong>ต้องบอกเซิร์ฟเวอร์ว่า body เป็น JSON</strong> ด้วย Header <code class="inline-code">Content-Type: application/json</code> ถ้าลืม Express จะไม่แปลง Body ให้ (<code class="inline-code">req.body</code> ว่าง) API จึงตอบ 400 ทั้งที่ข้อมูลถูกต้อง ข้อผิดพลาดนี้ไม่มีข้อความเตือนใด ๆ จึงพบบ่อยมาก</li>
                </ul>
                <p>คำขอเขียนข้อมูลของ Score API ต้อง Login ด้วยบัญชีครูก่อน ตัวอย่างนี้จึงเริ่มจากขอ Token แล้วแนบไปใน Header <code class="inline-code">Authorization</code> (รายละเอียดในเรื่องที่ 6.7):</p>
<div class="code-window" data-run-ts data-mock-api>
    <div class="code-header">
        <span class="code-lang">TypeScript</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const API = "http://localhost:4000";

// 1) Login เพื่อขอ Token (ข้อมูลสำหรับทดสอบ)
const loginRes = await fetch(`${API}/api/login`, {
  method: "POST",
  headers: { "Content-Type": "application/json" },
  body: JSON.stringify({ username: "teacher", password: "password123" }),
});
const { token } = await loginRes.json();
const auth = { Authorization: `Bearer ${token}` };

// 2) POST: เพิ่มข้อมูล → 201 Created พร้อมข้อมูลที่มี id จากฐานข้อมูล
const created = await fetch(`${API}/api/students`, {
  method: "POST",
  headers: { "Content-Type": "application/json", ...auth },
  body: JSON.stringify({ name: "ชูใจ เรียนดี", score: 88 }),
});
const student = await created.json();
console.log(created.status, student);

// 3) PUT: แก้ไขทั้งรายการ
const updated = await fetch(`${API}/api/students/${student.id}`, {
  method: "PUT",
  headers: { "Content-Type": "application/json", ...auth },
  body: JSON.stringify({ name: "ชูใจ เรียนดี", score: 91 }),
});
console.log(updated.status, await updated.json());

// 4) ข้อมูลไม่ถูกต้อง → 400 พร้อมรายละเอียดแต่ละช่อง
const invalid = await fetch(`${API}/api/students`, {
  method: "POST",
  headers: { "Content-Type": "application/json", ...auth },
  body: JSON.stringify({ name: "", score: 120 }),
});
console.log(invalid.status, await invalid.json());

// 5) DELETE → 204 No Content (ไม่มี Body ห้ามเรียก res.json())
const removed = await fetch(`${API}/api/students/${student.id}`, { method: "DELETE", headers: auth });
console.log(removed.status, removed.statusText);

// ❌ await fetch(`${API}/api/students`, { method: "POST", body: { name: "ก", score: 1 } });</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) ลบ <code class="inline-code">"Content-Type": "application/json",</code> ออกจากข้อ 2 แล้วรัน จะได้ 400 "ข้อมูลไม่ถูกต้อง" ทั้งที่ชื่อและคะแนนถูกต้อง และข้อ 3 กับ 5 ได้ 404 ต่อเนื่องเพราะไม่มี <code class="inline-code">student.id</code> (ข้อผิดพลาดหนึ่งจุดลามไปทั้งโปรแกรม) (2) ลบ <code class="inline-code">//</code> หน้าบรรทัด ❌ จะพบ <code class="inline-code">Object literal may only specify known properties, and 'name' does not exist in type 'ArrayBuffer | ... | URLSearchParams'.</code> เพราะ body รับได้เฉพาะข้อความหรือข้อมูลไบนารี เตือนว่าลืม JSON.stringify (3) ลบ <code class="inline-code">...auth</code> ออกจากข้อ 2 จะได้ 401</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="20%">Method</th><th width="20%">Body ที่ส่ง</th><th width="20%">ทำซ้ำได้ผลเดิม?</th><th>หมายเหตุ</th></tr>
                    <tr><td>GET</td><td>ไม่มี</td><td>ใช่</td><td>ห้ามใช้ GET เปลี่ยนแปลงข้อมูล เพราะเบราว์เซอร์และ Proxy อาจเรียกซ้ำหรือจำผลไว้</td></tr>
                    <tr><td>POST</td><td>ข้อมูลใหม่</td><td>ไม่ (สร้างซ้ำ)</td><td>กดปุ่มบันทึก 2 ครั้งได้ข้อมูล 2 แถว จึงควรปิดปุ่มระหว่างรอ (ปฏิบัติการขั้นตอนที่ 5)</td></tr>
                    <tr><td>PUT</td><td>ข้อมูลทั้งรายการ</td><td>ใช่</td><td>ส่งค่าเดิมซ้ำ ผลลัพธ์เหมือนเดิม (ถ้าแก้บางช่องใช้ PATCH)</td></tr>
                    <tr><td>DELETE</td><td>ไม่มี</td><td>ใช่</td><td>ครั้งที่ 2 ได้ 404 แต่ข้อมูลในระบบเหมือนเดิม</td></tr>
                </table>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://developer.mozilla.org/en-US/docs/Web/API/RequestInit" target="_blank" rel="noopener">MDN — RequestInit (ตัวเลือกของ fetch)</a> · <a href="https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Content-Type" target="_blank" rel="noopener">Content-Type</a> · <a href="https://expressjs.com/en/api.html#express.json" target="_blank" rel="noopener">Express — express.json()</a></p>

                <!-- ===================== 6.4 ===================== -->
                <h4 class="topic-title" id="topic-6-4">เรื่องที่ 6.4: ฟังก์ชันเรียก API ที่มี Type — Generics และคลาส ApiError</h4>
                <p>
                    ตัวอย่างในเรื่องที่ 6.3 มีโค้ดซ้ำมาก ทั้ง <code class="inline-code">JSON.stringify</code>, Header, การตรวจ <code class="inline-code">res.ok</code> และการอ่านข้อความ Error ถ้าเขียนซ้ำทุกคอมโพเนนต์ วันหนึ่งต้องลืมสักที่ วิธีที่ใช้ในโปรเจกต์จริงคือรวมไว้ใน <strong>ฟังก์ชันกลางตัวเดียว</strong> แล้วใช้ความรู้ TypeScript จากหน่วยที่ 4 มาช่วย 3 เรื่อง
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="28%">เทคนิค</th><th>ประโยชน์</th></tr>
                    <tr><td>Generics <code class="inline-code">apiFetch&lt;T&gt;</code></td><td>ผู้เรียกบอกว่าคาดหวังข้อมูล Type ใด เช่น <code class="inline-code">apiFetch&lt;Student[]&gt;</code> ผลลัพธ์จึงมี Type ถูกต้องแทน <code class="inline-code">any</code></td></tr>
                    <tr><td>คลาส <code class="inline-code">ApiError extends Error</code></td><td>เก็บ <code class="inline-code">status</code> และรายละเอียด Error ไว้ครบ ผู้เรียกแยกกรณีได้ด้วย <code class="inline-code">err instanceof ApiError</code> และ <code class="inline-code">err.status === 401</code></td></tr>
                    <tr><td><code class="inline-code">unknown</code> + Narrowing</td><td>ค่าที่มาจากภายนอก (Body และ Error ใน catch) ให้มี Type เป็น <code class="inline-code">unknown</code> แล้วตรวจก่อนใช้ ปลอดภัยกว่า <code class="inline-code">any</code></td></tr>
                </table>
                <p>ฟังก์ชันด้านล่างคือ <code class="inline-code">lib/api.ts</code> ฉบับย่อที่จะใช้จริงในปฏิบัติการ ลองรันดูว่าทุกกรณีถูกแปลงเป็น <code class="inline-code">ApiError</code> ที่มีรูปแบบเดียวกันอย่างไร:</p>
<div class="code-window" data-run-ts data-mock-api>
    <div class="code-header">
        <span class="code-lang">TypeScript</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>interface Student { id: number; name: string; score: number }

class ApiError extends Error {
  constructor(public status: number, message: string, public errors?: Record&lt;string, string&gt;) {
    super(message);
    this.name = "ApiError";
  }
}

async function apiFetch&lt;T&gt;(path: string, options: { method?: string; body?: unknown; token?: string } = {}): Promise&lt;T&gt; {
  const headers = new Headers();
  if (options.body !== undefined) headers.set("Content-Type", "application/json");
  if (options.token) headers.set("Authorization", `Bearer ${options.token}`);

  let res: Response;
  try {
    res = await fetch("http://localhost:4000" + path, {
      method: options.method ?? "GET",
      headers,
      body: options.body === undefined ? undefined : JSON.stringify(options.body),
    });
  } catch {
    throw new ApiError(0, "เชื่อมต่อ API ไม่ได้"); // ไปไม่ถึงเซิร์ฟเวอร์
  }
  if (res.status === 204) return undefined as T;
  const data: unknown = await res.json().catch(() =&gt; null);
  if (!res.ok) {
    const info = (data ?? {}) as { message?: string; errors?: Record&lt;string, string&gt; };
    throw new ApiError(res.status, info.message ?? `สถานะ ${res.status}`, info.errors);
  }
  return data as T;
}

// ใช้งาน: ได้ Type Student[] ทันที ไม่ต้องตรวจ res.ok เองอีก
const students = await apiFetch&lt;Student[]&gt;("/api/students");
console.log("คะแนนสูงสุด:", Math.max(...students.map((s) =&gt; s.score)));

// รวมการจัดการ Error ไว้ที่เดียว
async function tryCall(label: string, call: () =&gt; Promise&lt;unknown&gt;) {
  try {
    console.log(label, "✅", await call());
  } catch (err) {
    if (err instanceof ApiError) console.log(label, "❌", err.status, err.message, err.errors ?? "");
    else throw err; // Error อื่นที่ไม่คาดคิด ส่งต่อ
  }
}
await tryCall("404:", () =&gt; apiFetch&lt;Student&gt;("/api/students/99"));
await tryCall("401:", () =&gt; apiFetch&lt;Student&gt;("/api/students", { method: "POST", body: { name: "ก", score: 1 } }));
await tryCall("login ผิด:", () =&gt; apiFetch("/api/login", { method: "POST", body: { username: "teacher", password: "1234" } }));

// ❌ console.log(students[0].email);</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) ลบ <code class="inline-code">//</code> หน้าบรรทัด ❌ จะพบ <code class="inline-code">Property 'email' does not exist on type 'Student'.</code> เพราะ Generics ส่ง Type <code class="inline-code">Student[]</code> มาถึงตัวแปร (2) เปลี่ยน <code class="inline-code">apiFetch&lt;Student[]&gt;</code> เป็น <code class="inline-code">apiFetch</code> เฉย ๆ จะพบว่า <code class="inline-code">students</code> มี Type เป็น <code class="inline-code">unknown</code> และใช้ <code class="inline-code">.map</code> ไม่ได้ (3) เปลี่ยนที่อยู่เป็นพอร์ต 3999 จะได้ ApiError สถานะ 0</div>
                <p>
                    ข้อควรระวัง: <code class="inline-code">data as T</code> คือการ <strong>บอก</strong> TypeScript ว่าข้อมูลเป็น Type T ไม่ได้ <strong>ตรวจ</strong> จริงตอนรัน ถ้า API ส่งข้อมูลรูปแบบอื่นมา TypeScript ก็ไม่รู้ ในระบบขนาดใหญ่จึงนิยมตรวจรูปแบบข้อมูลอีกชั้นด้วยไลบรารีอย่าง Zod ส่วนในหน่วยนี้ API และหน้าเว็บเขียนโดยคนเดียวกันและใช้ Interface เดียวกัน จึงยอมรับได้
                </p>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://www.typescriptlang.org/docs/handbook/2/generics.html" target="_blank" rel="noopener">TypeScript — Generics</a> · <a href="https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/Error#custom_error_types" target="_blank" rel="noopener">MDN — Custom error types</a> · <a href="https://developer.mozilla.org/en-US/docs/Web/API/Headers" target="_blank" rel="noopener">Headers</a></p>

                <!-- ===================== 6.5 ===================== -->
                <h4 class="topic-title" id="topic-6-5">เรื่องที่ 6.5: โหลดข้อมูลใน React — Loading, Error และการยกเลิกคำขอ</h4>
                <p>
                    การโหลดข้อมูลใน Client Component ใช้ <code class="inline-code">useEffect</code> ตามที่เรียนในหน่วยที่ 5 สิ่งที่ต้องเพิ่มเมื่อเรียก API จริงคือ <strong>ทุกคำขอมี 3 สถานะ</strong> และหน้าจอต้องแสดงให้ครบทุกสถานะ
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="20%">สถานะ</th><th width="38%">หน้าจอควรแสดง</th><th>ถ้าลืมจัดการ</th></tr>
                    <tr><td>⏳ loading</td><td>ข้อความหรือ Skeleton "กำลังโหลด" และปิดปุ่มที่กดซ้ำไม่ได้</td><td>ผู้ใช้เห็นตารางว่าง คิดว่าไม่มีข้อมูล แล้วกดซ้ำหลายครั้ง</td></tr>
                    <tr><td>❌ error</td><td>ข้อความที่เข้าใจได้ พร้อมปุ่มลองใหม่</td><td>หน้าค้างที่ "กำลังโหลด" ตลอดไป หรือหน้าจอขาวทั้งหน้า</td></tr>
                    <tr><td>✅ success</td><td>ข้อมูล หรือข้อความ "ไม่พบข้อมูล" ถ้า Array ว่าง</td><td>-</td></tr>
                </table>
                <p>
                    อีกปัญหาหนึ่งคือ <strong>Race Condition</strong>: ผู้ใช้พิมพ์ค้นหา "ส" แล้วพิมพ์ต่อเป็น "สม" อย่างรวดเร็ว เกิดคำขอ 2 ครั้ง ถ้าคำตอบของ "ส" มาถึงทีหลัง หน้าจอจะแสดงผลของคำค้นเก่า วิธีแก้คือใช้ <code class="inline-code">AbortController</code> ยกเลิกคำขอเดิมใน Cleanup ของ useEffect ทุกครั้งที่ Dependency เปลี่ยน คำขอที่ถูกยกเลิกจะโยน Error ชื่อ <code class="inline-code">AbortError</code> ซึ่งต้องไม่แสดงเป็นข้อผิดพลาด ทดลองพิมพ์ค้นหาเร็ว ๆ ในตัวอย่างนี้แล้วดูบรรทัดคำขอใน Console:
                </p>
<div class="code-window" data-run-ts="react" data-mock-api>
    <div class="code-header">
        <span class="code-lang">TSX (React)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import { useEffect, useState } from "react";

interface Student { id: number; name: string; score: number }

export default function StudentSearch() {
  const [query, setQuery] = useState("");
  const [students, setStudents] = useState&lt;Student[]&gt;([]);
  const [status, setStatus] = useState&lt;"loading" | "error" | "success"&gt;("loading");
  const [error, setError] = useState("");
  const [reloadKey, setReloadKey] = useState(0);

  useEffect(() =&gt; {
    const controller = new AbortController();
    setStatus("loading");
    const url = `http://localhost:4000/api/students?q=${encodeURIComponent(query)}`;

    fetch(url, { signal: controller.signal })
      .then((res) =&gt; {
        if (!res.ok) throw new Error(`โหลดไม่สำเร็จ (สถานะ ${res.status})`);
        return res.json() as Promise&lt;Student[]&gt;;
      })
      .then((data) =&gt; {
        setStudents(data);
        setStatus("success");
      })
      .catch((err: unknown) =&gt; {
        if (controller.signal.aborted) {
          console.log(`ยกเลิกคำขอเก่าของ "${query}"`);
          return; // ไม่ใช่ข้อผิดพลาด
        }
        setError(err instanceof Error ? err.message : "เกิดข้อผิดพลาด");
        setStatus("error");
      });

    return () =&gt; controller.abort(); // Cleanup: ก่อน Effect รอบใหม่ และตอน Unmount
  }, [query, reloadKey]);

  return (
    &lt;div&gt;
      &lt;input value={query} onChange={(e) =&gt; setQuery(e.target.value)} placeholder="ค้นหาชื่อ..." /&gt;
      &lt;button onClick={() =&gt; setReloadKey((k) =&gt; k + 1)} disabled={status === "loading"}&gt;
        โหลดใหม่
      &lt;/button&gt;
      {status === "loading" &amp;&amp; &lt;p&gt;⏳ กำลังโหลด...&lt;/p&gt;}
      {status === "error" &amp;&amp; &lt;p style={{ color: "#b91c1c" }}&gt;⚠️ {error}&lt;/p&gt;}
      {status === "success" &amp;&amp; students.length === 0 &amp;&amp; &lt;p&gt;ไม่พบนักศึกษาที่ชื่อมี "{query}"&lt;/p&gt;}
      {status === "success" &amp;&amp; (
        &lt;ul&gt;
          {students.map((s) =&gt; (
            &lt;li key={s.id}&gt;{s.name} — {s.score} คะแนน&lt;/li&gt;
          ))}
        &lt;/ul&gt;
      )}
    &lt;/div&gt;
  );
}</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) พิมพ์ "สมชาย" อย่างรวดเร็ว จะเห็น "ยกเลิกคำขอเก่า..." หลายบรรทัด และได้ผลของคำค้นล่าสุดเสมอ (2) ตอนเปิดครั้งแรกจะเห็นการยกเลิก 1 ครั้ง เพราะ StrictMode จงใจ Mount ซ้ำ (หน่วยที่ 5 เรื่องที่ 5.7) (3) เปลี่ยน <code class="inline-code">/api/students</code> เป็น <code class="inline-code">/api/student</code> จะเห็นสถานะ error (4) ลบบรรทัด <code class="inline-code">return () =&gt; controller.abort();</code> แล้วพิมพ์เร็ว ๆ: คำขอทุกครั้งทำงานจนจบ</div>
                <p>
                    หลังจาก <strong>เพิ่มหรือลบข้อมูล</strong> สำเร็จ ข้อมูลบนหน้าจอต้องตรงกับฐานข้อมูล ทำได้ 2 วิธี: (1) <strong>โหลดใหม่ทั้งหมด</strong> (Refetch) ง่ายและถูกต้องแน่นอน แต่เสียคำขอเพิ่ม 1 ครั้ง (2) <strong>นำคำตอบของ API มาอัปเดต State</strong> เช่น POST ตอบข้อมูลที่มี id จริงกลับมา ก็ <code class="inline-code">dispatch({ type: "add", student: created })</code> ได้เลย ปฏิบัติการนี้ใช้วิธีที่ 2 กับ Reducer ที่สร้างไว้ในหน่วยที่ 5 สำคัญคือ <strong>ต้องรอให้ API ตอบสำเร็จก่อน</strong> จึงอัปเดตหน้าจอ ไม่ใช่อัปเดตก่อนแล้วค่อยส่ง (ถ้าส่งไม่สำเร็จ หน้าจอจะแสดงข้อมูลที่ไม่มีในฐานข้อมูล)
                </p>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://react.dev/learn/synchronizing-with-effects#fetching-data" target="_blank" rel="noopener">React — Fetching data in Effects</a> · <a href="https://react.dev/learn/you-might-not-need-an-effect#fetching-data" target="_blank" rel="noopener">You Might Not Need an Effect (Fetching data)</a> · <a href="https://developer.mozilla.org/en-US/docs/Web/API/AbortController" target="_blank" rel="noopener">MDN — AbortController</a></p>

                <!-- ===================== 6.6 ===================== -->
                <h4 class="topic-title" id="topic-6-6">เรื่องที่ 6.6: CORS, Environment Variable และเครือข่าย Docker</h4>
                <p>
                    ในปฏิบัติการ หน้าเว็บมาจาก <code class="inline-code">http://localhost:3000</code> แต่ API อยู่ที่ <code class="inline-code">http://localhost:4000</code> สำหรับเบราว์เซอร์ทั้งสองคือคนละ <strong>Origin</strong> (Origin = โปรโตคอล + โดเมน + พอร์ต ต่างกันเพียงพอร์ตก็นับเป็นคนละ Origin) เบราว์เซอร์มีกฎความปลอดภัยชื่อ <strong>Same-Origin Policy</strong>: JavaScript ของหน้าเว็บหนึ่งอ่านคำตอบจาก Origin อื่นไม่ได้ เว้นแต่เซิร์ฟเวอร์ปลายทางจะอนุญาตผ่านกลไก <strong>CORS (Cross-Origin Resource Sharing)</strong> คือส่ง Header <code class="inline-code">Access-Control-Allow-Origin</code> ที่ระบุ Origin ของหน้าเว็บกลับมา
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit6-architecture.svg" alt="แผนภาพเบราว์เซอร์เรียก fetch ไปที่ localhost:4000 ของ score-api ซึ่งตอบ Header Access-Control-Allow-Origin กลับมา ส่วน Server Component ใน container first-nextjs-app เรียก API ผ่าน host.docker.internal:4000 และ score-api เชื่อมต่อ PostgreSQL ด้วยชื่อ db:5432 พร้อมกล่องอธิบาย CORS และความหมายของ localhost ในแต่ละที่" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 6.2:</strong> สถาปัตยกรรมของปฏิบัติการ: คำขอ ① จากเบราว์เซอร์ต้องผ่าน CORS ส่วนคำขอ ② จากเซิร์ฟเวอร์ Next.js ไม่ผ่าน CORS แต่ต้องใช้ที่อยู่ที่ถูกต้องภายใน Docker
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p>
                    สิ่งที่ต้องเข้าใจให้ถูกคือ <strong>CORS บังคับใช้ที่เบราว์เซอร์ ไม่ใช่ที่เซิร์ฟเวอร์</strong>: คำขอส่งไปถึง API จริงและ API ก็ตอบกลับจริง แต่เบราว์เซอร์ไม่ยอมส่งคำตอบให้ JavaScript ถ้า Header ไม่ตรง ดังนั้น <strong>วิธีแก้ CORS คือแก้ที่ API</strong> (อนุญาต Origin ของหน้าเว็บ) ไม่ใช่แก้โค้ดหน้าเว็บ และเครื่องมืออย่าง <code class="inline-code">curl</code>, PowerShell หรือ Server Component ซึ่งไม่ใช่เบราว์เซอร์จะไม่ติด CORS เลย Score API ตั้งค่าด้วย Middleware <code class="inline-code">cors</code>:
                </p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">score-api/src/server.js (เฉพาะส่วน CORS)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const cors = require("cors");

// อนุญาตเฉพาะ Origin ของหน้าเว็บ (อ่านจากไฟล์ .env: CORS_ORIGIN=http://localhost:3000)
app.use(cors({ origin: process.env.CORS_ORIGIN }));
// ห้ามใช้ cors() แบบไม่ระบุ origin บนเซิร์ฟเวอร์จริง เพราะจะอนุญาตทุกเว็บไซต์</pre>
</div>
                <p>เมื่อตั้งค่าผิด (ในปฏิบัติการขั้นตอนที่ 4 จะทดลองตั้งเป็นพอร์ต 3001) Console ของเบราว์เซอร์จะแสดงข้อความนี้ ส่วน JavaScript ได้รับเพียง <code class="inline-code">TypeError: Failed to fetch</code> เหมือนเซิร์ฟเวอร์ปิด โดยไม่รู้สาเหตุ (เพื่อความปลอดภัย) จึงต้องเปิด Console ดูทุกครั้งที่เรียก API ไม่สำเร็จ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Console (เบราว์เซอร์)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Access to fetch at 'http://localhost:4000/api/students' from origin 'http://localhost:3000' has been blocked by CORS policy: The 'Access-Control-Allow-Origin' header has a value 'http://localhost:3001' that is not equal to the supplied origin. Have the server send the header with a valid value.</pre>
</div>
                <p>
                    <strong>Environment Variable:</strong> ที่อยู่ของ API ต่างกันในแต่ละสภาพแวดล้อม (เครื่องพัฒนา เครื่องทดสอบ เซิร์ฟเวอร์จริง) จึงไม่ควรเขียนตายตัวในโค้ด Next.js อ่านค่าจากไฟล์ <code class="inline-code">.env.local</code> ตอนเริ่มเซิร์ฟเวอร์ (แก้ไฟล์แล้วต้อง Restart) โดยมีกฎสำคัญ: ตัวแปรที่ขึ้นต้นด้วย <code class="inline-code">NEXT_PUBLIC_</code> จะถูก <strong>ฝังลงในโค้ด JavaScript ที่ส่งไปเบราว์เซอร์</strong> ทุกคนเปิดดูได้ ส่วนตัวแปรอื่นใช้ได้เฉพาะโค้ดที่ทำงานบนเซิร์ฟเวอร์ ดังนั้น <strong>ห้ามใส่ความลับ เช่น JWT_SECRET หรือรหัสผ่านฐานข้อมูล ในตัวแปร NEXT_PUBLIC_</strong>
                </p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">first-nextjs-app/.env.example</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># URL ของ Score API ที่ "เบราว์เซอร์" เรียก
# ขึ้นต้นด้วย NEXT_PUBLIC_ = ถูกฝังลงในโค้ดที่ส่งไปเบราว์เซอร์ ทุกคนเห็นได้ ห้ามใส่ความลับ
NEXT_PUBLIC_API_URL=http://localhost:4000

# URL ที่ "เซิร์ฟเวอร์ Next.js ใน Docker" ใช้เรียก API (ใน Container คำว่า localhost หมายถึงตัว Container เอง)
API_URL_SERVER=http://host.docker.internal:4000</pre>
</div>
                <p>
                    <strong>localhost ใน Docker:</strong> คำว่า localhost หมายถึง "เครื่องที่โค้ดกำลังทำงานอยู่" โค้ดในเบราว์เซอร์ทำงานบน Windows จึงเรียก <code class="inline-code">localhost:4000</code> ได้ แต่ Server Component ทำงานใน Container ของ Next.js ซึ่ง localhost คือตัว Container เอง (ไม่มี API อยู่ข้างใน) จึงต้องใช้ชื่อพิเศษ <code class="inline-code">host.docker.internal</code> ที่ Docker Desktop จัดไว้ให้หมายถึงเครื่อง Windows ส่วน API เรียก PostgreSQL ด้วยชื่อ Service <code class="inline-code">db</code> เพราะอยู่ใน docker-compose.yml เดียวกัน ทดลองดูว่า JavaScript เห็นอะไรเมื่อเรียกที่อยู่ที่ไม่มีเซิร์ฟเวอร์:
                </p>
<div class="code-window" data-run-ts data-mock-api>
    <div class="code-header">
        <span class="code-lang">TypeScript</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// จำลองการเรียกที่อยู่ผิด: ทั้ง "เซิร์ฟเวอร์ปิด", "พอร์ตผิด" และ "ถูก CORS ปิดกั้น"
// JavaScript ได้ข้อมูลเท่ากันคือ TypeError ไม่มี status และไม่มีข้อความจากเซิร์ฟเวอร์
const urls = ["http://localhost:4000/api/health", "http://localhost:3000/api/health", "http://api.example.test/api/health"];

for (const url of urls) {
  try {
    const res = await fetch(url);
    console.log("✅", url, res.status, await res.json());
  } catch (err) {
    console.log("❌", url, err instanceof TypeError ? `TypeError: ${err.message}` : err);
  }
}</pre>
</div>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS" target="_blank" rel="noopener">MDN — Cross-Origin Resource Sharing (CORS)</a> · <a href="https://nextjs.org/docs/app/guides/environment-variables" target="_blank" rel="noopener">Next.js — Environment Variables</a> · <a href="https://docs.docker.com/desktop/features/networking/" target="_blank" rel="noopener">Docker Desktop — Networking</a></p>

                <!-- ===================== 6.7 ===================== -->
                <h4 class="topic-title" id="topic-6-7">เรื่องที่ 6.7: Authentication, Authorization และ JSON Web Token</h4>
                <p>ระบบที่มีผู้ใช้หลายประเภทต้องตอบคำถาม 2 ข้อที่ต่างกัน และ API ตอบด้วย Status Code ต่างกัน:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="22%"></th><th width="39%">Authentication (การยืนยันตัวตน)</th><th>Authorization (การตรวจสิทธิ์)</th></tr>
                    <tr><td>คำถาม</td><td>"คุณคือใคร?"</td><td>"คุณทำสิ่งนี้ได้หรือไม่?"</td></tr>
                    <tr><td>ตรวจด้วย</td><td>รหัสผ่านตอน Login แล้วตรวจ Token ทุกคำขอ</td><td>บทบาท (role) ใน Token เทียบกับสิทธิ์ของเส้นทาง</td></tr>
                    <tr><td>ไม่ผ่านได้</td><td><strong>401 Unauthorized</strong>: ไม่มี Token, Token ผิด หรือหมดอายุ → ให้ Login ใหม่</td><td><strong>403 Forbidden</strong>: รู้ว่าเป็นใครแล้ว แต่ไม่มีสิทธิ์ → Login ใหม่ก็ไม่ช่วย</td></tr>
                    <tr><td>ใน Score API</td><td>Middleware <code class="inline-code">requireAuth</code></td><td>Middleware <code class="inline-code">requireRole("teacher")</code></td></tr>
                </table>
                <p>
                    <strong>JSON Web Token (JWT)</strong> คือข้อความ 3 ส่วนคั่นด้วยจุด <code class="inline-code">Header.Payload.Signature</code> แต่ละส่วนเข้ารหัสแบบ Base64URL เมื่อ Login สำเร็จ API นำข้อมูลผู้ใช้ใส่ใน Payload แล้ว <strong>ลงลายมือชื่อ (Sign)</strong> ด้วยกุญแจลับ <code class="inline-code">JWT_SECRET</code> ที่มีเฉพาะบนเซิร์ฟเวอร์ ครั้งต่อไปที่หน้าเว็บแนบ Token มา API คำนวณลายมือชื่อซ้ำ ถ้า Payload ถูกแก้แม้แต่ตัวอักษรเดียว ลายมือชื่อจะไม่ตรงและได้ 401 API จึงเชื่อข้อมูลใน Token ได้ <strong>โดยไม่ต้องถามฐานข้อมูลทุกครั้ง</strong> ขั้นตอนทั้งหมดเป็นดังรูปที่ 6.3
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit6-jwt-flow.svg" alt="แผนภาพลำดับขั้นตอน หน้าเว็บส่ง POST /api/login ไปยัง Score API ซึ่งค้นผู้ใช้ใน PostgreSQL ตรวจรหัสผ่านด้วย bcrypt และสร้าง JWT ส่งกลับ หน้าเว็บเก็บ Token ใน localStorage แล้วแนบ Authorization Bearer ไปกับ POST /api/students ซึ่ง API ตรวจด้วย jwt.verify และตรวจ role ก่อน INSERT ด้านล่างแสดงโครงสร้าง JWT 3 ส่วน Header Payload Signature" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 6.3:</strong> ขั้นตอนการ Login และการใช้ Token กับคำขอที่ต้องใช้สิทธิ์ และโครงสร้าง 3 ส่วนของ JWT
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p>
                    <strong>Payload ไม่ได้ถูกเข้ารหัสลับ (Encrypt)</strong> เป็นเพียงการเข้ารหัสแบบ Base64URL ที่ใครก็ถอดอ่านได้ ลายมือชื่อป้องกันเพียงการ <em>แก้ไข</em> ไม่ได้ป้องกันการ <em>อ่าน</em> จึงห้ามใส่รหัสผ่านหรือข้อมูลลับใน Payload ตัวอย่างนี้ถอด Payload ออกมาอ่าน ทดลองผลต่างระหว่าง 403 กับ 401 และลองปลอม role ในฐานะนักศึกษา:
                </p>
<div class="code-window" data-run-ts data-mock-api>
    <div class="code-header">
        <span class="code-lang">TypeScript</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const API = "http://localhost:4000";
const post = (path: string, body: unknown, token?: string) =&gt;
  fetch(API + path, {
    method: "POST",
    headers: { "Content-Type": "application/json", ...(token ? { Authorization: `Bearer ${token}` } : {}) },
    body: JSON.stringify(body),
  });

// ถอด Base64URL → ข้อความ UTF-8 → Object (อ่านได้โดยไม่ต้องรู้ JWT_SECRET)
function decodePart(part: string): Record&lt;string, unknown&gt; {
  const base64 = part.replace(/-/g, "+").replace(/_/g, "/");
  const bytes = Uint8Array.from(atob(base64), (c) =&gt; c.charCodeAt(0));
  return JSON.parse(new TextDecoder().decode(bytes));
}
// ทางกลับ: Object → UTF-8 → Base64URL (ใช้ปลอม Payload)
function encodePart(obj: unknown): string {
  const bytes = new TextEncoder().encode(JSON.stringify(obj));
  return btoa(String.fromCharCode(...bytes)).replace(/\+/g, "-").replace(/\//g, "_").replace(/=+$/, "");
}

// 1) Login ด้วยบัญชีครู แล้วถอดอ่าน Token
const teacher = await (await post("/api/login", { username: "teacher", password: "password123" })).json();
const [header, payload] = teacher.token.split(".");
console.log("Header:", decodePart(header));
console.log("Payload:", decodePart(payload));
console.log("หมดอายุ:", new Date(Number(decodePart(payload).exp) * 1000).toLocaleString("th-TH"));

// 2) สมัครบัญชีนักศึกษาแล้ว Login → ยืนยันตัวตนผ่าน แต่ไม่มีสิทธิ์เพิ่มข้อมูล → 403
await post("/api/register", { username: "somchai01", password: "student123", name: "สมชาย ใจดี" });
const student = await (await post("/api/login", { username: "somchai01", password: "student123" })).json();
console.log("ผู้ใช้:", student.user);
const forbidden = await post("/api/students", { name: "ขอเพิ่มเอง", score: 100 }, student.token);
console.log("นักศึกษาเพิ่มข้อมูล →", forbidden.status, await forbidden.json());

// 3) นักศึกษาปลอม Token: แก้ role เป็น teacher แต่ใช้ลายมือชื่อเดิม → 401
const [h, p, signature] = student.token.split(".");
const forged = `${h}.${encodePart({ ...decodePart(p), role: "teacher" })}.${signature}`;
const fake = await post("/api/students", { name: "ปลอม", score: 100 }, forged);
console.log("Token ปลอม →", fake.status, await fake.json());</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) คัดลอก Token จริงจากปฏิบัติการไปวางในเว็บถอด JWT ใด ๆ จะเห็น Payload เหมือนที่ถอดได้ที่นี่ (2) สมัคร <code class="inline-code">somchai01</code> ซ้ำ 2 ครั้ง ดูว่าครั้งที่ 2 ได้ Status อะไร (3) ใช้ <code class="inline-code">fetch(API + "/api/profile", { headers: { Authorization: ... } })</code> ขอข้อมูลผู้ใช้จาก Token</div>
                <p>
                    ฝั่ง API (เรียนละเอียดในวิชา Back-End หน่วยที่ 8) ตรวจรหัสผ่านด้วย <strong>bcrypt</strong> ซึ่งเก็บเฉพาะค่าแฮช (Hash) ในฐานข้อมูล ไม่เก็บรหัสผ่านจริง และตอบข้อความเดียวกัน "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง" ทั้งกรณีไม่พบผู้ใช้และรหัสผิด เพื่อไม่บอกใบ้ผู้ไม่หวังดีว่าชื่อผู้ใช้ใดมีอยู่จริง Middleware ที่ตรวจ Token มีเพียงไม่กี่บรรทัด:
                </p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">score-api/src/auth.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const jwt = require("jsonwebtoken");

// สร้าง JWT อายุ 1 ชั่วโมง: Payload มีเฉพาะข้อมูลที่เปิดเผยได้ (ห้ามใส่รหัสผ่าน)
function signToken(user) {
  const payload = { sub: user.id, username: user.username, name: user.name, role: user.role };
  return jwt.sign(payload, process.env.JWT_SECRET, { expiresIn: "1h" });
}

// Middleware: ตรวจ Header "Authorization: Bearer &lt;token&gt;" แล้วเก็บข้อมูลผู้ใช้ไว้ใน req.user
function requireAuth(req, res, next) {
  const header = req.headers.authorization ?? "";
  if (!header.startsWith("Bearer ")) {
    return res.status(401).json({ message: "กรุณาเข้าสู่ระบบ (ไม่พบ Token)" });
  }
  try {
    req.user = jwt.verify(header.slice(7), process.env.JWT_SECRET);
    next();
  } catch {
    return res.status(401).json({ message: "Token ไม่ถูกต้องหรือหมดอายุ กรุณาเข้าสู่ระบบใหม่" });
  }
}

// Middleware: ตรวจสิทธิ์ (Authorization) ต้องใช้ต่อจาก requireAuth
function requireRole(role) {
  return (req, res, next) =&gt; {
    if (req.user.role !== role) {
      return res.status(403).json({ message: "สิทธิ์ไม่เพียงพอ (เฉพาะครูเท่านั้น)" });
    }
    next();
  };
}

module.exports = { signToken, requireAuth, requireRole };</pre>
</div>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://datatracker.ietf.org/doc/html/rfc7519" target="_blank" rel="noopener">RFC 7519 — JSON Web Token</a> · <a href="https://developer.mozilla.org/en-US/docs/Web/HTTP/Authentication" target="_blank" rel="noopener">MDN — HTTP authentication</a> · <a href="https://cheatsheetseries.owasp.org/cheatsheets/JSON_Web_Token_for_Java_Cheat_Sheet.html" target="_blank" rel="noopener">OWASP — JWT Cheat Sheet</a></p>

                <!-- ===================== 6.8 ===================== -->
                <h4 class="topic-title" id="topic-6-8">เรื่องที่ 6.8: ระบบ Login ใน React — AuthContext และการเก็บ Token อย่างปลอดภัย</h4>
                <p>
                    หลาย ๆ คอมโพเนนต์ต้องรู้ว่าใคร Login อยู่ เช่น Navbar แสดงชื่อ หน้า /students แสดงฟอร์มเพิ่มข้อมูลเฉพาะครู และ Hook ที่เรียก API ต้องใช้ Token จึงเก็บข้อมูลนี้ใน <strong>Context</strong> (หน่วยที่ 5 เรื่องที่ 5.9) ชื่อ <code class="inline-code">AuthContext</code> ซึ่งมี <code class="inline-code">user</code>, <code class="inline-code">token</code>, <code class="inline-code">login()</code> และ <code class="inline-code">logout()</code> แล้วครอบทั้งแอปใน layout.tsx คำถามต่อไปคือ <strong>เก็บ Token ไว้ที่ไหน</strong> ให้ยังอยู่หลังรีเฟรชหน้า:
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="22%">ที่เก็บ</th><th width="39%">ข้อดี</th><th>ความเสี่ยง</th></tr>
                    <tr><td>State (หน่วยความจำ)</td><td>ปลอดภัยที่สุด JavaScript อื่นเข้าถึงยาก</td><td>รีเฟรชหน้าแล้วหาย ต้อง Login ใหม่</td></tr>
                    <tr><td><code class="inline-code">localStorage</code></td><td>ง่าย อยู่ข้ามการรีเฟรช ใช้กับ API ข้าม Origin ได้ทันที</td><td>ถ้าเว็บมีช่องโหว่ <strong>XSS</strong> (มีผู้ฝังสคริปต์ในหน้าเว็บได้) สคริปต์นั้นอ่าน Token ไปใช้ได้</td></tr>
                    <tr><td>Cookie แบบ <code class="inline-code">HttpOnly</code></td><td>JavaScript อ่านไม่ได้เลย ป้องกัน XSS ขโมย Token ได้ เบราว์เซอร์แนบให้อัตโนมัติ</td><td>ต้องตั้งค่าเซิร์ฟเวอร์เพิ่ม (Cookie, SameSite, ป้องกัน CSRF) นิยมใช้กับ Next.js แบบฟูลสแตก (หน่วยที่ 7)</td></tr>
                </table>
                <p>
                    หน่วยนี้ใช้ <code class="inline-code">localStorage</code> เพราะเข้าใจง่ายที่สุดและเห็นการทำงานของ Token ชัดเจน พร้อมลดความเสี่ยงด้วย Token อายุสั้น (1 ชั่วโมง) และ React ป้องกัน XSS ให้ระดับหนึ่งอยู่แล้ว เพราะข้อความใน <code class="inline-code">{ }</code> ของ JSX ถูก Escape เสมอ (ห้ามใช้ <code class="inline-code">dangerouslySetInnerHTML</code> กับข้อมูลจากผู้ใช้) ตัวอย่างด้านล่างคือระบบ Login ฉบับย่อที่ทำงานกับ API จำลอง สังเกตว่าการซ่อนปุ่มสำหรับผู้ที่ไม่ใช่ครูเป็นเพียง <strong>ความสะดวกของผู้ใช้</strong> ความปลอดภัยจริงอยู่ที่ API ซึ่งตอบ 401/403 เสมอ:
                </p>
<div class="code-window" data-run-ts="react" data-mock-api>
    <div class="code-header">
        <span class="code-lang">TSX (React)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import { createContext, useContext, useState, type FormEvent, type ReactNode } from "react";

interface User { id: number; username: string; name: string; role: "teacher" | "student" }
interface AuthValue { user: User | null; token: string | null; login: (u: string, p: string) =&gt; Promise&lt;void&gt;; logout: () =&gt; void }

const API = "http://localhost:4000";
const AuthContext = createContext&lt;AuthValue | null&gt;(null);

function AuthProvider({ children }: { children: ReactNode }) {
  const [user, setUser] = useState&lt;User | null&gt;(null);
  const [token, setToken] = useState&lt;string | null&gt;(null);

  async function login(username: string, password: string) {
    const res = await fetch(`${API}/api/login`, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ username, password }),
    });
    const data = await res.json();
    if (!res.ok) throw new Error(data.message); // ให้ฟอร์มนำข้อความไปแสดง
    setToken(data.token);
    setUser(data.user);
  }
  const logout = () =&gt; { setToken(null); setUser(null); };

  return &lt;AuthContext value={{ user, token, login, logout }}&gt;{children}&lt;/AuthContext&gt;;
}

function useAuth() {
  const value = useContext(AuthContext);
  if (!value) throw new Error("useAuth ต้องใช้ภายใน &lt;AuthProvider&gt;");
  return value;
}

function LoginForm() {
  const { login } = useAuth();
  const [username, setUsername] = useState("teacher");
  const [password, setPassword] = useState("");
  const [error, setError] = useState("");
  const [busy, setBusy] = useState(false);

  async function handleSubmit(e: FormEvent&lt;HTMLFormElement&gt;) {
    e.preventDefault();
    setBusy(true);
    setError("");
    try {
      await login(username, password);
    } catch (err) {
      setError(err instanceof Error ? err.message : "เข้าสู่ระบบไม่สำเร็จ");
    } finally {
      setBusy(false);
    }
  }
  return (
    &lt;form onSubmit={handleSubmit}&gt;
      &lt;input value={username} onChange={(e) =&gt; setUsername(e.target.value)} placeholder="ชื่อผู้ใช้" /&gt;
      &lt;input type="password" value={password} onChange={(e) =&gt; setPassword(e.target.value)} placeholder="รหัสผ่าน" /&gt;
      &lt;button disabled={busy}&gt;{busy ? "กำลังตรวจสอบ..." : "เข้าสู่ระบบ"}&lt;/button&gt;
      {error &amp;&amp; &lt;p style={{ color: "#b91c1c" }}&gt;⚠️ {error}&lt;/p&gt;}
    &lt;/form&gt;
  );
}

function TeacherPanel() {
  const { user, token, logout } = useAuth();
  const [result, setResult] = useState("");

  async function addDemo(withToken: boolean) {
    const res = await fetch(`${API}/api/students`, {
      method: "POST",
      headers: { "Content-Type": "application/json", ...(withToken &amp;&amp; token ? { Authorization: `Bearer ${token}` } : {}) },
      body: JSON.stringify({ name: "ทดสอบ ระบบ", score: 70 }),
    });
    const data = await res.json();
    if (res.status === 401) logout(); // Token ใช้ไม่ได้: ออกจากระบบ
    setResult(`${res.status}: ${JSON.stringify(data)}`);
  }

  if (!user) return &lt;LoginForm /&gt;;
  return (
    &lt;div&gt;
      &lt;p&gt;👤 {user.name} ({user.role === "teacher" ? "ครู" : "นักศึกษา"}) &lt;button onClick={logout}&gt;ออกจากระบบ&lt;/button&gt;&lt;/p&gt;
      {user.role === "teacher" &amp;&amp; &lt;button onClick={() =&gt; addDemo(true)}&gt;➕ เพิ่มนักศึกษา (แนบ Token)&lt;/button&gt;}
      &lt;button onClick={() =&gt; addDemo(false)}&gt;ลองส่งโดยไม่แนบ Token&lt;/button&gt;
      {result &amp;&amp; &lt;pre&gt;{result}&lt;/pre&gt;}
    &lt;/div&gt;
  );
}

export default function App() {
  return (
    &lt;AuthProvider&gt;
      &lt;TeacherPanel /&gt;
    &lt;/AuthProvider&gt;
  );
}</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) กรอกรหัสผิดแล้วกดเข้าสู่ระบบ สังเกตปุ่มเปลี่ยนเป็น "กำลังตรวจสอบ..." ระหว่างรอ (2) Login ด้วย <code class="inline-code">password123</code> แล้วกดทั้ง 2 ปุ่ม: แนบ Token ได้ 201 ส่วนไม่แนบได้ 401 และถูกออกจากระบบ (3) ตัวอย่างนี้เก็บ Token ใน State จึงหายเมื่อกดรันใหม่ ในปฏิบัติการจะเพิ่ม localStorage และการตรวจ Token เดิมกับ <code class="inline-code">/api/profile</code> ตอนเปิดหน้า</div>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://react.dev/learn/scaling-up-with-reducer-and-context" target="_blank" rel="noopener">React — Scaling Up with Reducer and Context</a> · <a href="https://developer.mozilla.org/en-US/docs/Web/API/Window/localStorage" target="_blank" rel="noopener">MDN — localStorage</a> · <a href="https://cheatsheetseries.owasp.org/cheatsheets/Cross_Site_Scripting_Prevention_Cheat_Sheet.html" target="_blank" rel="noopener">OWASP — XSS Prevention</a> · <a href="https://nextjs.org/docs/app/guides/authentication" target="_blank" rel="noopener">Next.js — Authentication</a></p>

                <!-- ===================== 6.9 ===================== -->
                <h4 class="topic-title" id="topic-6-9">เรื่องที่ 6.9: โหลดข้อมูลใน Server Component และ Suspense</h4>
                <p>
                    Next.js มีอีกวิธีหนึ่งในการโหลดข้อมูล คือ <strong>Server Component แบบ async</strong>: เขียน <code class="inline-code">async function</code> แล้ว <code class="inline-code">await</code> ข้อมูลในตัวคอมโพเนนต์ได้เลย ไม่ต้องใช้ useState หรือ useEffect เพราะโค้ดทำงานบนเซิร์ฟเวอร์ก่อนส่ง HTML ไปเบราว์เซอร์ ข้อดีคือผู้ใช้ได้ HTML ที่มีข้อมูลแล้ว ไม่ติด CORS และใช้ความลับฝั่งเซิร์ฟเวอร์ได้ ข้อจำกัดคือโต้ตอบกับผู้ใช้ไม่ได้ และไม่รู้ว่าผู้ใช้คนไหน Login (Token อยู่ใน localStorage ของเบราว์เซอร์)
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="26%"></th><th width="37%">Server Component (async)</th><th>Client Component (useEffect)</th></tr>
                    <tr><td>ทำงานที่</td><td>เซิร์ฟเวอร์ Next.js (ใน Container)</td><td>เบราว์เซอร์ของผู้ใช้</td></tr>
                    <tr><td>ที่อยู่ API</td><td><code class="inline-code">API_URL_SERVER</code> (host.docker.internal)</td><td><code class="inline-code">NEXT_PUBLIC_API_URL</code> (localhost)</td></tr>
                    <tr><td>CORS</td><td>ไม่เกี่ยว</td><td>ต้องตั้งค่าที่ API</td></tr>
                    <tr><td>เหมาะกับ</td><td>ข้อมูลสาธารณะที่แสดงทันทีเมื่อเปิดหน้า, ใช้ Secret Key</td><td>ข้อมูลที่ขึ้นกับผู้ใช้/Token, ค้นหาแบบโต้ตอบ, เพิ่ม/ลบ</td></tr>
                    <tr><td>ในปฏิบัติการ</td><td><code class="inline-code">ApiStatus</code>: แสดงจำนวนนักศึกษาในฐานข้อมูล</td><td><code class="inline-code">useStudents</code>: รายชื่อ เพิ่ม ลบ</td></tr>
                </table>
                <p>
                    โปรเจกต์เปิดตัวเลือก <code class="inline-code">cacheComponents</code> ไว้ (หน่วยที่ 2) Next.js จึงพยายามสร้างหน้าเว็บล่วงหน้าตอน Build ให้มากที่สุด ส่วนที่ต้องรอข้อมูลจาก API ทุกครั้งที่มีผู้เปิดหน้าจะต้องครอบด้วย <code class="inline-code">&lt;Suspense&gt;</code> พร้อม <code class="inline-code">fallback</code> ที่แสดงระหว่างรอ ผลคือหน้าเว็บส่วนที่เหลือแสดงได้ทันที แล้ว Next.js <strong>ส่งผลของส่วนที่รอตามมาทีหลัง (Streaming)</strong> เรียกว่า <strong>Partial Prerendering</strong>:
                </p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/components/ApiStatus.tsx</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import { apiFetch } from "@/lib/api";
import type { Student } from "@/types/student";

// Server Component แบบ async: เรียก API จากเซิร์ฟเวอร์ Next.js (ใน Docker) ก่อนส่ง HTML ให้เบราว์เซอร์
// จึงใช้ API_URL_SERVER (host.docker.internal) แทน localhost ซึ่งในตัว Container หมายถึงตัวมันเอง
const SERVER_API_URL = process.env.API_URL_SERVER ?? "http://localhost:4000";

async function countStudents(): Promise&lt;{ count: number } | { error: string }&gt; {
  try {
    const students = await apiFetch&lt;Student[]&gt;("/api/students", { baseUrl: SERVER_API_URL });
    return { count: students.length };
  } catch (err) {
    return { error: err instanceof Error ? err.message : "ไม่ทราบสาเหตุ" };
  }
}

export default async function ApiStatus() {
  const result = await countStudents(); // รอข้อมูลได้เลยเพราะเป็น async Server Component

  if ("error" in result) {
    return (
      &lt;p className="mb-6 rounded-lg bg-red-50 px-4 py-2 text-sm text-red-700"&gt;
        🔴 เซิร์ฟเวอร์ Next.js เชื่อมต่อ Score API ไม่ได้: {result.error}
      &lt;/p&gt;
    );
  }
  return (
    &lt;p className="mb-6 rounded-lg bg-green-50 px-4 py-2 text-sm text-green-800"&gt;
      🟢 เซิร์ฟเวอร์ Next.js เชื่อมต่อ Score API สำเร็จ: ฐานข้อมูลมีนักศึกษา {result.count} คน
    &lt;/p&gt;
  );
}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/students/page.tsx</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// Server Component (ไม่มี "use client"): สร้าง HTML ส่วนหัวที่เซิร์ฟเวอร์ แล้วฝัง Client Component ไว้ข้างใน
import { Suspense } from "react";
import ApiStatus from "@/app/components/ApiStatus";
import StudentBoard from "@/app/components/StudentBoard";

export const metadata = {
  title: "ระบบคะแนนนักศึกษา | Somchai.dev",
};

export default function StudentsPage() {
  return (
    &lt;section className="mx-auto max-w-4xl px-4 py-12"&gt;
      &lt;h1 className="mb-2 text-3xl font-bold"&gt;ระบบคะแนนนักศึกษา&lt;/h1&gt;
      &lt;p className="mb-4 text-slate-600"&gt;
        ข้อมูลจริงจากฐานข้อมูล PostgreSQL ผ่าน Score API: ทุกคนดูได้ ครูที่เข้าสู่ระบบเพิ่มและลบได้
      &lt;/p&gt;
      {/* ส่วนที่ต้องรอข้อมูลจาก API: แสดง fallback ก่อน แล้วส่งผลจริงตามมา (Streaming) */}
      &lt;Suspense fallback={&lt;p className="mb-6 text-sm text-slate-500"&gt;⏳ กำลังตรวจการเชื่อมต่อ API...&lt;/p&gt;}&gt;
        &lt;ApiStatus /&gt;
      &lt;/Suspense&gt;
      &lt;StudentBoard /&gt;
    &lt;/section&gt;
  );
}</pre>
</div>
                <p>ถ้าลืมครอบ <code class="inline-code">&lt;Suspense&gt;</code> Next.js 16 จะแจ้งข้อผิดพลาดนี้ในโหมดพัฒนาและตอน Build (ทดลองจริงในปฏิบัติการขั้นตอนที่ 8):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Error: Route "/students": Next.js encountered uncached data during prerendering.

`fetch(...)` or `connection()` accessed outside of `&lt;Suspense&gt;` prevents the route from being prerendered, blocking the page load and leading to a slower user experience.

Ways to fix this:
  - [stream] Provide a placeholder with `&lt;Suspense fallback={...}&gt;` around the data access
  - [cache] Cache the data access with `"use cache"` (does not apply to `connection()`)
  - [block] Set `export const instant = false` to allow a blocking route</pre>
</div>
                <p>
                    ข้อสังเกต: ApiStatus แยกการเรียก API ไว้ในฟังก์ชัน <code class="inline-code">countStudents()</code> แล้วจึงสร้าง JSX นอก <code class="inline-code">try...catch</code> เพราะกฎ ESLint ของ React ห้ามสร้าง JSX ใน try (Error ที่เกิดตอนแสดงผลคอมโพเนนต์จะไม่ถูก catch จับได้จริง) กล่องโค้ดในหน้านี้รัน Server Component ไม่ได้ จึงจะทดลองในโปรเจกต์จริงเท่านั้น
                </p>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://nextjs.org/docs/app/getting-started/fetching-data" target="_blank" rel="noopener">Next.js — Fetching Data</a> · <a href="https://nextjs.org/docs/app/getting-started/cache-components" target="_blank" rel="noopener">Cache Components</a> · <a href="https://react.dev/reference/react/Suspense" target="_blank" rel="noopener">React — Suspense</a></p>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ตัวอย่างการปฏิบัติการทีละขั้นตอน (Step-by-Step Walkthrough)</h3>
                <p>
                    ปฏิบัติการนี้สร้างระบบ 2 ส่วนที่ทำงานร่วมกันตามรูปที่ 6.2 แบ่งเป็น 3 ช่วง
                    <strong>ช่วงที่ 1 (ขั้นตอนที่ 1–2)</strong> สร้าง <strong>Score API</strong> ด้วย Express 5 + PostgreSQL 18 ใน Docker แล้วทดสอบด้วย PowerShell โดยยังไม่แตะหน้าเว็บ
                    <strong>ช่วงที่ 2 (ขั้นตอนที่ 3–5)</strong> สร้างฟังก์ชันเรียก API ในโปรเจกต์ <code class="inline-code">first-nextjs-app</code> แล้วเปลี่ยน Custom Hook <code class="inline-code">useStudents</code> จากหน่วยที่ 5 ให้โหลด เพิ่ม และลบข้อมูลจริงในฐานข้อมูล
                    <strong>ช่วงที่ 3 (ขั้นตอนที่ 6–9)</strong> เพิ่มระบบ Login ด้วย JWT แสดงผลตามสิทธิ์ เพิ่ม Server Component ที่ตรวจการเชื่อมต่อ API ตรวจคุณภาพ และส่งงาน
                    ผลลัพธ์เป็นดังรูปที่ 6.4: ครูที่ Login แล้วเห็นชื่อตนเองใน Navbar เพิ่มและลบข้อมูลได้ ข้อมูลยังอยู่หลังรีเฟรชหน้าหรือปิดเครื่อง ส่วนผู้ที่ยังไม่ Login ดูได้อย่างเดียว
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 760px;">
                            <img src="img/unit6-students-teacher.png" alt="ภาพหน้าจอหน้าระบบคะแนนนักศึกษาเมื่อครู Login แล้ว Navbar แสดงชื่อครูสมศรี สอนดี (ครู) และปุ่มออกจากระบบ แถบสีเขียวแจ้งว่าเซิร์ฟเวอร์ Next.js เชื่อมต่อ Score API สำเร็จ ฐานข้อมูลมีนักศึกษา 6 คน รายชื่อนักศึกษา 7 คนรวมชูใจ เรียนดี 88 คะแนนที่เพิ่งเพิ่ม ทุกแถวมีปุ่มลบ และมีฟอร์มเพิ่มนักศึกษาด้านล่าง" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 6.4:</strong> เป้าหมายของปฏิบัติการ — หน้า <code>/students</code> ที่อ่านและเขียนฐานข้อมูล PostgreSQL ผ่าน Score API เมื่อครู Login แล้ว
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพหน้าจอจากการรันโค้ดตัวอย่างจริง</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p>โฟลเดอร์ <code class="inline-code">score-api</code> สร้างใหม่ <strong>ข้าง ๆ</strong> โฟลเดอร์ <code class="inline-code">first-nextjs-app</code> (ไม่ใช่ข้างใน) เพราะเป็นคนละโปรเจกต์ คนละ Repository ไฟล์ที่จะสร้างและแก้ไข:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">โครงสร้างไฟล์</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>score-api/                          ← โปรเจกต์ใหม่ (ช่วงที่ 1)
├── db/init.sql                     ← สร้างตาราง users, students และข้อมูลตั้งต้น
├── src/
│   ├── server.js                   ← Express + CORS + บันทึกคำขอ + จัดการ Error
│   ├── db.js                       ← Connection Pool ของ PostgreSQL
│   ├── auth.js                     ← signToken, requireAuth, requireRole
│   └── routes/
│       ├── auth.js                 ← /api/register, /api/login, /api/profile
│       └── students.js             ← CRUD /api/students
├── .env.example, .env, .gitignore
├── docker-compose.yml              ← api (Node 22) + db (PostgreSQL 18)
└── package.json

first-nextjs-app/                   ← โปรเจกต์เดิม (ช่วงที่ 2–3)
├── .env.local, .env.example        ← ใหม่: ที่อยู่ของ API
├── types/auth.ts                   ← ใหม่: User, LoginResponse
├── lib/api.ts                      ← ใหม่: apiFetch&lt;T&gt; + ApiError
├── hooks/useStudents.ts            ← แก้: เรียก API จริง
├── app/
│   ├── layout.tsx                  ← แก้: ครอบด้วย AuthProvider
│   ├── login/page.tsx, LoginForm.tsx   ← ใหม่: หน้าเข้าสู่ระบบ
│   ├── students/page.tsx           ← แก้: เพิ่ม ApiStatus + Suspense
│   └── components/
│       ├── auth/AuthProvider.tsx, AuthStatus.tsx   ← ใหม่
│       ├── ApiStatus.tsx           ← ใหม่: async Server Component
│       ├── Navbar.tsx, StudentBoard.tsx            ← แก้
│       └── students/AddStudentForm.tsx, StudentRow.tsx, StudentList.tsx  ← แก้
└── data/milestones.ts              ← แก้: ความก้าวหน้าหน่วยที่ 5–7</pre>
</div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>สร้างโปรเจกต์ Score API ด้วย Express และ PostgreSQL ใน Docker</strong>
                        <p><strong>1.1</strong> สร้างโฟลเดอร์และเปิดใน VS Code (ทำในโฟลเดอร์แม่ของ first-nextjs-app):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>mkdir score-api
cd score-api
mkdir src/routes, db
code .</pre>
</div>
                        <p><strong>1.2</strong> สร้าง <code class="inline-code">package.json</code> ระบุไลบรารีที่ใช้ ได้แก่ <code class="inline-code">express</code> (เว็บเซิร์ฟเวอร์), <code class="inline-code">pg</code> (เชื่อมต่อ PostgreSQL ไลบรารีที่นิยมที่สุดของ Node.js), <code class="inline-code">bcryptjs</code> (แฮชรหัสผ่าน), <code class="inline-code">jsonwebtoken</code> (สร้าง/ตรวจ JWT), <code class="inline-code">cors</code> และ <code class="inline-code">nodemon</code> (รีสตาร์ตเซิร์ฟเวอร์อัตโนมัติเมื่อแก้โค้ด):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">score-api/package.json</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>{
  "name": "score-api",
  "version": "1.0.0",
  "private": true,
  "main": "src/server.js",
  "scripts": {
    "dev": "nodemon --legacy-watch src/server.js",
    "start": "node src/server.js"
  },
  "dependencies": {
    "bcryptjs": "^3.0.3",
    "cors": "^2.8.6",
    "express": "^5.3.0",
    "jsonwebtoken": "^9.0.3",
    "pg": "^8.23.1"
  },
  "devDependencies": {
    "nodemon": "^3.1.14"
  }
}</pre>
</div>
                        <p style="font-size:0.9rem; color:#64748b;">💡 ใช้ <code class="inline-code">nodemon --legacy-watch</code> แทน <code class="inline-code">node --watch</code> เพราะโฟลเดอร์ที่ Mount จาก Windows เข้า Container ไม่ส่งสัญญาณแจ้งการแก้ไขไฟล์ <code class="inline-code">node --watch</code> จึงไม่รีสตาร์ต ส่วน <code class="inline-code">--legacy-watch</code> ใช้วิธีตรวจไฟล์เป็นระยะแทน (หลักการเดียวกับ WATCHPACK_POLLING ของ Next.js ในหน่วยที่ 2)</p>
                        <p><strong>1.3</strong> สร้างไฟล์ค่าตั้งค่า <code class="inline-code">.env.example</code> แล้วคัดลอกเป็น <code class="inline-code">.env</code> (<code class="inline-code">Copy-Item .env.example .env</code>) และเปลี่ยน <code class="inline-code">JWT_SECRET</code> เป็นข้อความสุ่มยาว ๆ ของตนเอง พร้อม <code class="inline-code">.gitignore</code> ที่ไม่ส่ง <code class="inline-code">.env</code> และ <code class="inline-code">node_modules</code> ขึ้น GitHub:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">score-api/.env.example</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># คัดลอกเป็นไฟล์ .env แล้วเปลี่ยนค่า (ไฟล์ .env ห้าม Commit ขึ้น GitHub)
PORT=4000
DB_HOST=db
DB_PORT=5432
DB_USER=score_app
DB_PASSWORD=score_pass
DB_NAME=score_db
JWT_SECRET=change-this-to-a-long-random-secret
CORS_ORIGIN=http://localhost:3000</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">score-api/.gitignore</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>node_modules
.env</pre>
</div>
                        <p><strong>1.4</strong> สร้าง <code class="inline-code">docker-compose.yml</code> ที่มี 2 Service: <code class="inline-code">api</code> รอจน <code class="inline-code">db</code> พร้อม (healthcheck) ก่อนเริ่ม ส่วน <code class="inline-code">db</code> ใช้ Image <code class="inline-code">postgres:18</code> และเก็บข้อมูลใน Volume ที่ <code class="inline-code">/var/lib/postgresql</code> แบบเดียวกับวิชาเทคโนโลยีการจัดการฐานข้อมูล เปิดพอร์ต 5433 ให้เครื่องมืออย่าง pgAdmin หรือ DBeaver บน Windows เชื่อมต่อได้ (5432 อาจชนกับ PostgreSQL ของวิชาฐานข้อมูล) และรันไฟล์ <code class="inline-code">init.sql</code> อัตโนมัติครั้งแรก ตาราง <code class="inline-code">users</code> ใช้ <code class="inline-code">CHECK</code> จำกัดค่า role และตาราง <code class="inline-code">students</code> จำกัดคะแนน 0–100 ให้ฐานข้อมูลช่วยตรวจอีกชั้นหนึ่ง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">score-api/docker-compose.yml</span>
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
    env_file: .env
    volumes:
      - .:/app
      - node_modules:/app/node_modules
    depends_on:
      db:
        condition: service_healthy

  db:
    image: postgres:18
    container_name: score-db
    environment:
      POSTGRES_USER: score_app
      POSTGRES_PASSWORD: score_pass
      POSTGRES_DB: score_db
    ports:
      - "5433:5432"
    volumes:
      - ./db/init.sql:/docker-entrypoint-initdb.d/init.sql:ro
      - db_data:/var/lib/postgresql
    healthcheck:
      test: ["CMD-SHELL", "pg_isready -U score_app -d score_db"]
      interval: 5s
      retries: 20

volumes:
  node_modules:
  db_data:</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">score-api/db/init.sql</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-- สร้างตารางและข้อมูลตั้งต้น (PostgreSQL รันไฟล์นี้อัตโนมัติเฉพาะครั้งแรกที่สร้างฐานข้อมูล)

CREATE TABLE users (
  id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(100) NOT NULL,          -- เก็บเฉพาะค่าแฮชจาก bcrypt ห้ามเก็บรหัสผ่านจริง
  name VARCHAR(100) NOT NULL,
  role VARCHAR(10) NOT NULL DEFAULT 'student' CHECK (role IN ('teacher', 'student')),
  created_at TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE TABLE students (
  id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  score SMALLINT NOT NULL CHECK (score BETWEEN 0 AND 100),
  updated_at TIMESTAMPTZ NOT NULL DEFAULT now()
);

-- บัญชีครูสำหรับทดสอบ: teacher / password123
INSERT INTO users (username, password_hash, name, role) VALUES
  ('teacher', '$2b$10$17bkm5ZyrZX2eRvcRZyhy.JBc68J9gTbGF1d2WBWmuYLui0jGxEJy', 'ครูสมศรี สอนดี', 'teacher');

INSERT INTO students (name, score) VALUES
  ('สมชาย ใจดี', 85), ('สมหญิง รักเรียน', 92), ('สมศักดิ์ ตั้งใจ', 47),
  ('มานี มีนา', 68), ('ปิติ ชูใจ', 76), ('วีระ กล้าหาญ', 58);</pre>
</div>
                        <p><strong>1.5</strong> สร้างไฟล์ใน <code class="inline-code">src/</code>: Connection Pool, Middleware ยืนยันตัวตน (ดูไฟล์ <code class="inline-code">auth.js</code> ในเรื่องที่ 6.7) และเส้นทางทั้งหมดตามตารางในเรื่องที่ 6.1 สังเกต 3 เรื่องของ PostgreSQL: (1) ทุกคำสั่ง SQL ใช้ <code class="inline-code">$1, $2</code> แทนการต่อข้อความ เพื่อป้องกัน SQL Injection (2) <code class="inline-code">INSERT/UPDATE ... RETURNING</code> ส่งแถวที่บันทึกแล้ว (มี id จริง) กลับมาในคำสั่งเดียว API จึงตอบข้อมูลนั้นให้หน้าเว็บนำไปแสดงได้ทันที (3) การสมัครสมาชิกไม่ต้อง SELECT ตรวจชื่อซ้ำก่อน แต่ให้ข้อจำกัด <code class="inline-code">UNIQUE</code> ของฐานข้อมูลตรวจ แล้วแปลงรหัส Error <code class="inline-code">23505</code> (unique_violation) เป็น 409 ซึ่งถูกต้องแม้มีผู้สมัครชื่อเดียวกันพร้อมกัน 2 คน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">score-api/src/db.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const { Pool } = require("pg");

// Connection Pool: เปิดการเชื่อมต่อไว้หลายเส้นแล้วหมุนเวียนใช้ (ทบทวนวิชา Back-End หน่วยที่ 7)
const pool = new Pool({
  host: process.env.DB_HOST,
  port: Number(process.env.DB_PORT ?? 5432),
  user: process.env.DB_USER,
  password: process.env.DB_PASSWORD,
  database: process.env.DB_NAME,
  max: 10,
});

module.exports = pool;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">score-api/src/routes/students.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const express = require("express");
const pool = require("../db");
const { requireAuth, requireRole } = require("../auth");

const router = express.Router();

function validate(body) {
  const { name, score } = body ?? {};
  const errors = {};
  if (typeof name !== "string" || name.trim() === "") errors.name = "กรุณากรอกชื่อ";
  if (typeof score !== "number" || !Number.isInteger(score) || score &lt; 0 || score &gt; 100) errors.score = "คะแนนต้องเป็นจำนวนเต็ม 0–100";
  return errors;
}

// PostgreSQL ใช้ $1, $2, ... แทนค่าในคำสั่ง SQL (ป้องกัน SQL Injection) และคืนผลใน result.rows

// GET /api/students?q=คำค้น : ทุกคนเรียกได้
router.get("/", async (req, res) =&gt; {
  const q = typeof req.query.q === "string" ? req.query.q.trim() : "";
  const { rows } = await pool.query("SELECT id, name, score FROM students WHERE name ILIKE $1 ORDER BY id", [`%${q}%`]);
  res.json(rows);
});

// GET /api/students/:id
router.get("/:id", async (req, res) =&gt; {
  const id = Number(req.params.id);
  if (!Number.isInteger(id)) return res.status(404).json({ message: `ไม่พบนักศึกษารหัส ${req.params.id}` });
  const { rows } = await pool.query("SELECT id, name, score FROM students WHERE id = $1", [id]);
  if (rows.length === 0) return res.status(404).json({ message: `ไม่พบนักศึกษารหัส ${id}` });
  res.json(rows[0]);
});

// เส้นทางด้านล่างนี้: ต้องเข้าสู่ระบบ (401) และต้องเป็นครู (403)
router.use(requireAuth, requireRole("teacher"));

// POST /api/students
router.post("/", async (req, res) =&gt; {
  const errors = validate(req.body);
  if (Object.keys(errors).length &gt; 0) return res.status(400).json({ message: "ข้อมูลไม่ถูกต้อง", errors });
  // RETURNING: ให้ PostgreSQL ส่งแถวที่เพิ่งบันทึก (พร้อม id ที่สร้างให้) กลับมาในคำสั่งเดียว
  const { rows } = await pool.query("INSERT INTO students (name, score) VALUES ($1, $2) RETURNING id, name, score", [
    req.body.name.trim(),
    req.body.score,
  ]);
  res.status(201).json(rows[0]);
});

// PUT /api/students/:id
router.put("/:id", async (req, res) =&gt; {
  const errors = validate(req.body);
  if (Object.keys(errors).length &gt; 0) return res.status(400).json({ message: "ข้อมูลไม่ถูกต้อง", errors });
  const id = Number(req.params.id);
  const { rows } = await pool.query(
    "UPDATE students SET name = $1, score = $2, updated_at = now() WHERE id = $3 RETURNING id, name, score",
    [req.body.name.trim(), req.body.score, Number.isInteger(id) ? id : 0],
  );
  if (rows.length === 0) return res.status(404).json({ message: `ไม่พบนักศึกษารหัส ${req.params.id}` });
  res.json(rows[0]);
});

// DELETE /api/students/:id
router.delete("/:id", async (req, res) =&gt; {
  const id = Number(req.params.id);
  const { rowCount } = await pool.query("DELETE FROM students WHERE id = $1", [Number.isInteger(id) ? id : 0]);
  if (rowCount === 0) return res.status(404).json({ message: `ไม่พบนักศึกษารหัส ${req.params.id}` });
  res.status(204).end();
});

module.exports = router;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">score-api/src/routes/auth.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const express = require("express");
const bcrypt = require("bcryptjs");
const pool = require("../db");
const { signToken, requireAuth } = require("../auth");

const router = express.Router();
const publicUser = (u) =&gt; ({ id: u.id, username: u.username, name: u.name, role: u.role });

// POST /api/register: สมัครสมาชิก (ได้สิทธิ์ student เสมอ)
router.post("/register", async (req, res) =&gt; {
  const { username, password, name } = req.body ?? {};
  const errors = {};
  if (typeof username !== "string" || !/^[a-z0-9_]{4,20}$/.test(username)) errors.username = "ใช้ a-z, 0-9 หรือ _ ยาว 4–20 ตัว";
  if (typeof password !== "string" || password.length &lt; 8) errors.password = "อย่างน้อย 8 ตัวอักษร";
  if (typeof name !== "string" || name.trim() === "") errors.name = "กรุณากรอกชื่อ";
  if (Object.keys(errors).length &gt; 0) return res.status(400).json({ message: "ข้อมูลไม่ถูกต้อง", errors });

  const hash = await bcrypt.hash(password, 10);
  try {
    const { rows } = await pool.query(
      "INSERT INTO users (username, password_hash, name) VALUES ($1, $2, $3) RETURNING id, username, name, role",
      [username, hash, name.trim()],
    );
    res.status(201).json({ user: rows[0] });
  } catch (err) {
    // 23505 = unique_violation: ชื่อผู้ใช้ซ้ำกับที่มีอยู่ (ให้ฐานข้อมูลตรวจ UNIQUE แทนการ SELECT ก่อน)
    if (err.code === "23505") return res.status(409).json({ message: "ชื่อผู้ใช้นี้ถูกใช้แล้ว" });
    throw err;
  }
});

// POST /api/login: ตรวจรหัสผ่านกับค่าแฮช แล้วออก Token
router.post("/login", async (req, res) =&gt; {
  const { username, password } = req.body ?? {};
  const { rows } = await pool.query("SELECT * FROM users WHERE username = $1", [String(username ?? "")]);
  const user = rows[0];
  // ข้อความเดียวกันทั้ง "ไม่พบผู้ใช้" และ "รหัสผิด" เพื่อไม่บอกใบ้ผู้ไม่หวังดีว่าชื่อผู้ใช้ใดมีอยู่จริง
  if (!user || typeof password !== "string" || !(await bcrypt.compare(password, user.password_hash))) {
    return res.status(401).json({ message: "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง" });
  }
  res.json({ token: signToken(user), user: publicUser(user) });
});

// GET /api/profile: ต้องแนบ Token
router.get("/profile", requireAuth, async (req, res) =&gt; {
  const { rows } = await pool.query("SELECT * FROM users WHERE id = $1", [req.user.sub]);
  if (rows.length === 0) return res.status(404).json({ message: "ไม่พบผู้ใช้" });
  res.json({ user: publicUser(rows[0]) });
});

module.exports = router;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">score-api/src/server.js</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const express = require("express");
const cors = require("cors");
const authRoutes = require("./routes/auth");
const studentRoutes = require("./routes/students");

const app = express();

// CORS: อนุญาตเฉพาะหน้าเว็บ Next.js ให้เรียก API นี้จากเบราว์เซอร์ได้
app.use(cors({ origin: process.env.CORS_ORIGIN }));
app.use(express.json()); // แปลง Body ที่เป็น JSON (ต้องมี Header Content-Type: application/json)

// บันทึกทุกคำขอ: วิธี เส้นทาง สถานะ และเวลาที่ใช้
app.use((req, res, next) =&gt; {
  const start = Date.now();
  res.on("finish", () =&gt; console.log(`${req.method} ${req.originalUrl} → ${res.statusCode} (${Date.now() - start} ms)`));
  next();
});

app.get("/api/health", (req, res) =&gt; res.json({ status: "ok" }));
app.use("/api", authRoutes);
app.use("/api/students", studentRoutes);

// ไม่พบเส้นทาง
app.use((req, res) =&gt; res.status(404).json({ message: `ไม่พบเส้นทาง ${req.method} ${req.path}` }));

// จัดการข้อผิดพลาดรวม (Express 5 ส่ง Error จากฟังก์ชัน async มาที่นี่ให้อัตโนมัติ)
app.use((err, req, res, next) =&gt; {
  if (err.type === "entity.parse.failed") return res.status(400).json({ message: "รูปแบบ JSON ไม่ถูกต้อง" });
  console.error(err);
  res.status(500).json({ message: "เกิดข้อผิดพลาดที่เซิร์ฟเวอร์" });
});

const port = Number(process.env.PORT ?? 4000);
app.listen(port, () =&gt; console.log(`🚀 Score API พร้อมใช้งานที่ http://localhost:${port}`));</pre>
</div>
                        <p><strong>1.6</strong> เริ่มระบบและดูบันทึกของ API (ครั้งแรกจะดาวน์โหลด Image ของ PostgreSQL และสร้างฐานข้อมูลประมาณ 20 วินาที) แล้วตรวจว่าทั้ง 2 Container ทำงาน และ db มีสถานะ healthy:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose up -d
docker compose ps
docker compose logs -f api</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (docker compose ps)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>NAME        IMAGE            STATUS                    PORTS
score-api   node:22-alpine   Up 6 seconds              0.0.0.0:4000-&gt;4000/tcp, [::]:4000-&gt;4000/tcp
score-db    postgres:18      Up 11 seconds (healthy)   0.0.0.0:5433-&gt;5432/tcp, [::]:5433-&gt;5432/tcp</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (docker compose logs -f api)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>[nodemon] 3.1.14
[nodemon] starting `node src/server.js`
🚀 Score API พร้อมใช้งานที่ http://localhost:4000
GET /api/health → 200 (6 ms)</pre>
</div>
                        <p>เห็น 🚀 แล้วกด <kbd>Ctrl</kbd>+<kbd>C</kbd> เพื่อออกจากการดูบันทึก (เซิร์ฟเวอร์ยังทำงานต่อ) เปิด <code class="inline-code">http://localhost:4000/api/students</code> ในเบราว์เซอร์จะเห็นข้อมูล JSON นักศึกษา 6 คน</p>
                        <p style="font-size:0.9rem; color:#64748b;">💡 ข้อผิดพลาดที่พบบ่อยที่สุดเมื่อคัดลอกโค้ดจากตัวอย่างที่ใช้ MySQL คือลืมเปลี่ยน <code class="inline-code">?</code> เป็น <code class="inline-code">$1</code> PostgreSQL ไม่รู้จัก <code class="inline-code">?</code> จึงแจ้ง Syntax Error ที่ไม่ได้บอกตรง ๆ ว่าผิดที่ตัวแทนค่า (ผลจริงจากการทดลองเรียก <code class="inline-code">WHERE id = ?</code>) และถ้าส่งข้อความที่ไม่ใช่ตัวเลขไปเทียบกับคอลัมน์ INTEGER จะได้ Error รหัส 22P02 เป็น 500 เส้นทาง <code class="inline-code">/:id</code> จึงตรวจด้วย <code class="inline-code">Number.isInteger</code> ก่อน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ลืมเปลี่ยน ? เป็น $1)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>error: syntax error at end of input
  code: 42601</pre>
</div>
                        <div class="key-concept-box" style="border-left-color:#ea580c;">
                            <strong>🔁 ใช้ MySQL 8.4 แทน PostgreSQL ได้หรือไม่?</strong>
                            <p>ได้ หน้าเว็บ Next.js ไม่ต้องแก้แม้แต่บรรทัดเดียว เพราะหน้าเว็บคุยกับ API ผ่าน HTTP และไม่รู้ว่า API เก็บข้อมูลในฐานข้อมูลชนิดใด นี่คือข้อดีของการมี API คั่นกลาง ส่วนที่ต้องเปลี่ยนอยู่ใน score-api เท่านั้น:</p>
                            <table class="grading-table" style="margin: 10px 0;">
                                <tr><th width="24%">เรื่อง</th><th width="38%">PostgreSQL 18 (ใช้ในบทเรียน)</th><th>MySQL 8.4</th></tr>
                                <tr><td>ไลบรารีของ Node.js</td><td><code>pg</code> → <code>new Pool({...})</code></td><td><code>mysql2/promise</code> → <code>mysql.createPool({...})</code></td></tr>
                                <tr><td>ตัวแทนค่าใน SQL</td><td><code>$1, $2, $3</code> (ระบุลำดับ)</td><td><code>?, ?, ?</code></td></tr>
                                <tr><td>ผลของ SELECT</td><td><code>const { rows } = await pool.query(...)</code></td><td><code>const [rows] = await pool.query(...)</code></td></tr>
                                <tr><td>id ที่เพิ่งสร้าง</td><td><code>INSERT ... RETURNING id, name, score</code> → <code>rows[0]</code></td><td><code>result.insertId</code> (ต้องประกอบข้อมูลคืนเอง)</td></tr>
                                <tr><td>จำนวนแถวที่แก้/ลบ</td><td><code>rowCount</code></td><td><code>result.affectedRows</code></td></tr>
                                <tr><td>คอลัมน์ id อัตโนมัติ</td><td><code>INTEGER GENERATED ALWAYS AS IDENTITY</code></td><td><code>INT AUTO_INCREMENT</code></td></tr>
                                <tr><td>ค้นหาไม่สนตัวพิมพ์เล็ก/ใหญ่</td><td><code>ILIKE</code></td><td><code>LIKE</code> (Collation ตั้งต้นไม่สนอยู่แล้ว)</td></tr>
                                <tr><td>ชื่อผู้ใช้ซ้ำ (UNIQUE)</td><td><code>err.code === "23505"</code></td><td><code>err.code === "ER_DUP_ENTRY"</code></td></tr>
                                <tr><td>docker-compose.yml</td><td><code>postgres:18</code>, พอร์ต <code>5433:5432</code>, Volume <code>/var/lib/postgresql</code>, healthcheck <code>pg_isready</code></td><td><code>mysql:8.4</code>, พอร์ต <code>3307:3306</code>, Volume <code>/var/lib/mysql</code>, healthcheck <code>mysqladmin ping</code></td></tr>
                            </table>
                            <p>ข้อควรระวังเฉพาะ MySQL 8.4: ต้องใส่ตัวเลือก <code class="inline-code">allowPublicKeyRetrieval: true</code> ใน <code class="inline-code">createPool</code> เพราะ MySQL 8.4 ใช้วิธียืนยันตัวตน <code class="inline-code">caching_sha2_password</code> ถ้าไม่ใส่ คำขอแรกจะได้ 500 และบันทึกของ API แสดง Error ด้านล่าง (ผลจริงตอนทดลองใช้ MySQL) ซึ่งบอกทางเลือกไว้ว่าให้ใช้ TLS หรือยอมรับความเสี่ยงด้วยตัวเลือกนี้ (ยอมรับได้เพราะ API กับฐานข้อมูลคุยกันภายในเครือข่าย Docker ของเครื่องพัฒนาเท่านั้น):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (MySQL 8.4 เมื่อไม่ใส่ allowPublicKeyRetrieval)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Error: Server requested authentication using caching_sha2_password, which needs the server's RSA public key. Retrieving that key over a connection without TLS lets anyone on the network path substitute their own key and recover the password, so it is disabled by default. Connect over TLS (`ssl` option), provide the trusted key with the `serverPublicKey` option, or set `allowPublicKeyRetrieval` to `true` to accept this risk.</pre>
</div>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>ทดสอบ API ด้วย PowerShell ก่อนเขียนหน้าเว็บ</strong>
                        <p>หลักการสำคัญ: <strong>ทดสอบ API ให้ผ่านก่อน</strong> แล้วค่อยเชื่อมกับหน้าเว็บ เมื่อเกิดปัญหาภายหลังจะรู้ทันทีว่าอยู่ฝั่งใด PowerShell มีคำสั่ง <code class="inline-code">Invoke-RestMethod</code> ที่ส่งคำขอ HTTP และแปลง JSON เป็น Object ให้อัตโนมัติ เปิด Terminal ใหม่ (ไม่ต้องอยู่ในโฟลเดอร์ใด) แล้วทดสอบทีละคำสั่ง:</p>
                        <p><strong>2.1</strong> อ่านรายการ (GET ไม่ต้อง Login):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>$api = "http://localhost:4000"
Invoke-RestMethod "$api/api/students" | Format-Table</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>id name            score
-- ----            -----
 1 สมชาย ใจดี         85
 2 สมหญิง รักเรียน    92
 3 สมศักดิ์ ตั้งใจ    47
 4 มานี มีนา          68
 5 ปิติ ชูใจ          76
 6 วีระ กล้าหาญ       58</pre>
</div>
                        <p><strong>2.2</strong> ลองเพิ่มข้อมูลโดยไม่ Login: <code class="inline-code">Invoke-RestMethod</code> โยน Error เมื่อได้ 4xx (ต่างจาก fetch) จึงใช้ <code class="inline-code">try/catch</code> อ่าน Status และข้อความ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>try {
  Invoke-RestMethod "$api/api/students" -Method Post -ContentType "application/json; charset=utf-8" -Body '{"name":"ชูใจ เรียนดี","score":88}'
} catch {
  $_.Exception.Response.StatusCode.value__
  $_.ErrorDetails.Message
}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>401
{"message":"กรุณาเข้าสู่ระบบ (ไม่พบ Token)"}</pre>
</div>
                        <p><strong>2.3</strong> Login เก็บผลไว้ในตัวแปร <code class="inline-code">$login</code> แล้วสร้าง Header สำหรับแนบ Token:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>$login = Invoke-RestMethod "$api/api/login" -Method Post -ContentType "application/json; charset=utf-8" -Body '{"username":"teacher","password":"password123"}'
$login | Format-List
$headers = @{ Authorization = "Bearer $($login.token)" }</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>token : eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOjEsInVzZXJuYW1lIjoidGVhY2hlciIsIm5hbWUiOiLguITguKPguLnguKrguKHguK
        jguKPguLUg4Liq4Lit4LiZ4LiU4Li1Iiwicm9sZSI6InRlYWNoZXIiLCJpYXQiOjE3OTY5NjUyODAsImV4cCI6MTc5Njk2ODg4MH0.9tT-pa7mT
        MAK_VUgJ8kCC2dTmrPKqESNuW4fdp96pys
user  : @{id=1; username=teacher; name=ครูสมศรี สอนดี; role=teacher}</pre>
</div>
                        <p><strong>2.4</strong> เพิ่มข้อมูลอีกครั้งพร้อม Token ได้ข้อมูลที่มี id จากฐานข้อมูลกลับมา และลองส่งข้อมูลไม่ถูกต้อง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Invoke-RestMethod "$api/api/students" -Method Post -Headers $headers -ContentType "application/json; charset=utf-8" -Body '{"name":"ชูใจ เรียนดี","score":88}'

try {
  Invoke-RestMethod "$api/api/students" -Method Post -Headers $headers -ContentType "application/json; charset=utf-8" -Body '{"name":"","score":120}'
} catch { $_.Exception.Response.StatusCode.value__; $_.ErrorDetails.Message }</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (คำสั่งแรก)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>id    : 7
name  : ชูใจ เรียนดี
score : 88</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (คำสั่งที่สอง)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>400
{"message":"ข้อมูลไม่ถูกต้อง","errors":{"name":"กรุณากรอกชื่อ","score":"คะแนนต้องเป็นจำนวนเต็ม 0–100"}}</pre>
</div>
                        <p><strong>2.5</strong> ทดสอบด้วยตนเองให้ครบตารางในเรื่องที่ 6.1: ลบข้อมูลที่เพิ่ม (<code class="inline-code">-Method Delete</code> ได้ผลว่าง เพราะ 204 ไม่มี Body) ขอรหัส 7 ซ้ำต้องได้ 404 สมัครบัญชีนักศึกษาด้วย <code class="inline-code">/api/register</code> แล้ว Login และลองลบข้อมูลต้องได้ 403 และแก้ตัวอักษรใน Token 1 ตัวต้องได้ 401</p>
                        <p style="font-size:0.9rem; color:#64748b;">💡 ต้องระบุ <code class="inline-code">charset=utf-8</code> ใน ContentType เสมอเมื่อส่งภาษาไทยจาก Windows PowerShell 5.1 มิฉะนั้นชื่อภาษาไทยจะถูกบันทึกเป็น "?" ผู้ที่ชอบเครื่องมือแบบกราฟิกใช้ส่วนขยาย Thunder Client หรือ REST Client ใน VS Code หรือโปรแกรม Postman ทดสอบแทนได้ ทุกคำขอจะปรากฏในบันทึกของ API (<code class="inline-code">docker compose logs -f api</code>) เช่น <code class="inline-code">POST /api/students → 401 (1 ms)</code></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>เตรียมโปรเจกต์ Next.js: Branch, Environment Variable และฟังก์ชันเรียก API</strong>
                        <p><strong>3.1</strong> เปิดโฟลเดอร์ <code class="inline-code">first-nextjs-app</code> ใน VS Code อีกหน้าต่างหนึ่ง แล้วสร้าง Branch:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose up -d
git switch main
git pull
git switch -c feature/api-auth
mkdir app/components/auth, app/login</pre>
</div>
                        <p><strong>3.2</strong> สร้างไฟล์ <code class="inline-code">.env.local</code> และ <code class="inline-code">.env.example</code> เนื้อหาเดียวกัน (ดูเรื่องที่ 6.6) เนื่องจาก <code class="inline-code">.gitignore</code> ที่ create-next-app สร้างให้ ไม่ส่งไฟล์ <code class="inline-code">.env*</code> ทุกไฟล์ขึ้น GitHub จึงต้องเพิ่มข้อยกเว้นให้ <code class="inline-code">.env.example</code> ซึ่งไม่มีความลับ เพื่อให้ผู้ที่ Clone โปรเจกต์รู้ว่าต้องตั้งค่าอะไร:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.gitignore (เพิ่ม 3 บรรทัดท้ายไฟล์)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>--- a/.gitignore
+++ b/.gitignore
@@ -39,3 +39,6 @@ yarn-error.log*
 # typescript
 *.tsbuildinfo
 next-env.d.ts
+
+# ไฟล์ตัวอย่างค่าตั้งค่า (ไม่มีความลับ) ให้ Commit ได้
+!.env.example</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose restart app</pre>
</div>
                        <p style="font-size:0.9rem; color:#64748b;">💡 Next.js อ่าน <code class="inline-code">.env.local</code> เฉพาะตอนเริ่มเซิร์ฟเวอร์ ทุกครั้งที่แก้ไฟล์นี้จึงต้อง Restart และตรวจได้จากบรรทัด <code class="inline-code">- Environments: .env.local</code> ในบันทึกของ Next.js</p>
                        <p><strong>3.3</strong> สร้าง Type ของผู้ใช้ และฟังก์ชันเรียก API ตามเรื่องที่ 6.4 (ฉบับเต็มรับ <code class="inline-code">signal</code>, <code class="inline-code">baseUrl</code> และตัวเลือกอื่นของ fetch ได้ด้วย Utility Type <code class="inline-code">Omit&lt;RequestInit, "body"&gt;</code>):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">types/auth.ts</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// Type ของผู้ใช้และคำตอบจาก Score API (ต้องตรงกับที่ Back-End ส่งมา)
export type Role = "teacher" | "student";

export interface User {
  id: number;
  username: string;
  name: string;
  role: Role;
}

export interface LoginResponse {
  token: string;
  user: User;
}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">lib/api.ts</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ตัวช่วยเรียก Score API: แปลง Body เป็น JSON แนบ Token ให้อัตโนมัติ และแปลงคำตอบที่ไม่สำเร็จเป็น ApiError
export const API_URL = process.env.NEXT_PUBLIC_API_URL ?? "http://localhost:4000";

export class ApiError extends Error {
  status: number; // 0 = เชื่อมต่อเซิร์ฟเวอร์ไม่ได้
  errors?: Record&lt;string, string&gt;; // รายละเอียดข้อมูลที่ไม่ผ่านการตรวจ (สถานะ 400)

  constructor(status: number, message: string, errors?: Record&lt;string, string&gt;) {
    super(message);
    this.name = "ApiError";
    this.status = status;
    this.errors = errors;
  }
}

interface ApiOptions extends Omit&lt;RequestInit, "body"&gt; {
  body?: unknown; // Object ธรรมดา จะถูกแปลงเป็น JSON ให้
  token?: string | null; // ถ้ามี จะแนบ Header Authorization: Bearer &lt;token&gt;
  baseUrl?: string; // เปลี่ยนปลายทาง (ใช้ใน Server Component)
}

export async function apiFetch&lt;T&gt;(path: string, { body, token, baseUrl = API_URL, headers, ...init }: ApiOptions = {}): Promise&lt;T&gt; {
  const finalHeaders = new Headers(headers);
  if (body !== undefined) finalHeaders.set("Content-Type", "application/json");
  if (token) finalHeaders.set("Authorization", `Bearer ${token}`);

  let response: Response;
  try {
    response = await fetch(baseUrl + path, {
      ...init,
      headers: finalHeaders,
      body: body === undefined ? undefined : JSON.stringify(body),
    });
  } catch (err) {
    if (err instanceof DOMException &amp;&amp; err.name === "AbortError") throw err; // ถูกยกเลิกโดย Cleanup: ส่งต่อตามเดิม
    // fetch โยน Error เฉพาะเมื่อไปไม่ถึงเซิร์ฟเวอร์ เช่น API ปิดอยู่ หรือถูก CORS ปิดกั้น
    throw new ApiError(0, "เชื่อมต่อ API ไม่ได้ ตรวจว่าเปิด score-api แล้ว และตั้งค่า CORS ถูกต้อง");
  }

  if (response.status === 204) return undefined as T; // สำเร็จแต่ไม่มีข้อมูล (เช่น DELETE)
  const data: unknown = await response.json().catch(() =&gt; null);
  if (!response.ok) {
    // fetch ไม่โยน Error เมื่อได้ 4xx/5xx จึงต้องตรวจ response.ok เอง
    const info = (data ?? {}) as { message?: string; errors?: Record&lt;string, string&gt; };
    throw new ApiError(response.status, info.message ?? `เกิดข้อผิดพลาด (สถานะ ${response.status})`, info.errors);
  }
  return data as T;
}</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>เปลี่ยน useStudents ให้โหลดข้อมูลจาก API จริง และทดลอง CORS</strong>
                        <p><strong>4.1</strong> แก้ <code class="inline-code">hooks/useStudents.ts</code> ทั้งไฟล์ ส่วนที่เปลี่ยนจากหน่วยที่ 5: (1) Effect เรียก <code class="inline-code">apiFetch</code> ไปที่ Score API แทน Route Handler ของ Next.js และลบการหน่วงเวลาจำลองออก (2) <code class="inline-code">addStudent</code> และ <code class="inline-code">removeStudent</code> เป็น async ส่งคำขอพร้อม Token ก่อน แล้ว dispatch <strong>เฉพาะเมื่อ API ตอบสำเร็จ</strong> (3) ได้ 401 ให้ออกจากระบบ (ไฟล์นี้ใช้ <code class="inline-code">useAuth</code> ซึ่งจะสร้างในขั้นตอนที่ 6 ระหว่างนี้ VS Code จะขีดเส้นแดงที่ import บรรทัดนั้น):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">hooks/useStudents.ts</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>"use client";

import { useCallback, useEffect, useReducer, useState } from "react";
import { useAuth } from "@/app/components/auth/AuthProvider";
import { ApiError, apiFetch } from "@/lib/api";
import { initialStudentsState, studentsReducer } from "@/lib/studentsReducer";
import type { Student } from "@/types/student";

const messageOf = (err: unknown) =&gt; (err instanceof ApiError ? err.message : "เกิดข้อผิดพลาดที่ไม่ทราบสาเหตุ");

// Custom Hook: รวม State + การเรียก Score API ของข้อมูลนักศึกษาไว้ที่เดียว
export function useStudents() {
  const [state, dispatch] = useReducer(studentsReducer, initialStudentsState);
  const [reloadKey, setReloadKey] = useState(0);
  const { token, logout } = useAuth();

  // โหลดรายชื่อจากฐานข้อมูลผ่าน API: ตอน Mount และทุกครั้งที่ reloadKey เปลี่ยน
  useEffect(() =&gt; {
    const controller = new AbortController();

    async function load() {
      dispatch({ type: "load_start" });
      try {
        const data = await apiFetch&lt;Student[]&gt;("/api/students", { signal: controller.signal });
        dispatch({ type: "load_success", students: data });
      } catch (err) {
        if (controller.signal.aborted) return; // ถูกยกเลิกโดย Cleanup ไม่ใช่ข้อผิดพลาด
        dispatch({ type: "load_error", message: messageOf(err) });
      }
    }

    load();
    return () =&gt; controller.abort();
  }, [reloadKey]);

  const reload = useCallback(() =&gt; setReloadKey((k) =&gt; k + 1), []);

  // จัดการ Error ของคำขอที่ต้องใช้ Token: 401 = Token หมดอายุ ให้ออกจากระบบ
  const handleError = useCallback(
    (err: unknown) =&gt; {
      if (err instanceof ApiError &amp;&amp; err.status === 401) logout();
      dispatch({ type: "show_error", message: messageOf(err) });
    },
    [logout],
  );

  // เพิ่ม: ตรวจเบื้องต้นที่หน้าเว็บก่อน (ผู้ใช้รู้ผลทันที) แล้วให้ API ตรวจซ้ำและบันทึกลงฐานข้อมูล
  const addStudent = useCallback(
    async (name: string, score: number): Promise&lt;boolean&gt; =&gt; {
      if (name === "" || Number.isNaN(score) || score &lt; 0 || score &gt; 100) {
        dispatch({ type: "show_error", message: "กรุณากรอกชื่อ และคะแนนระหว่าง 0–100" });
        return false;
      }
      try {
        const created = await apiFetch&lt;Student&gt;("/api/students", { method: "POST", body: { name, score }, token });
        dispatch({ type: "add", student: created }); // ใช้ข้อมูลที่ API ส่งกลับ (มี id จริงจากฐานข้อมูล)
        return true;
      } catch (err) {
        handleError(err);
        return false;
      }
    },
    [token, handleError],
  );

  const removeStudent = useCallback(
    async (id: number) =&gt; {
      try {
        await apiFetch&lt;void&gt;(`/api/students/${id}`, { method: "DELETE", token });
        dispatch({ type: "remove", id });
      } catch (err) {
        handleError(err);
      }
    },
    [token, handleError],
  );

  return { ...state, loading: state.status === "loading", reload, addStudent, removeStudent };
}</pre>
</div>
                        <p><strong>4.2 ทดลอง CORS</strong> (ทำหลังจบขั้นตอนที่ 6 ซึ่งหน้าเว็บแสดงผลได้แล้ว): แก้ไฟล์ <code class="inline-code">score-api/.env</code> เป็น <code class="inline-code">CORS_ORIGIN=http://localhost:3001</code> แล้วสั่ง <code class="inline-code">docker compose up -d</code> ในโฟลเดอร์ score-api (Compose จะสร้าง Container ใหม่เพราะค่าใน env_file เปลี่ยน) เปิด <code class="inline-code">localhost:3000/students</code> พร้อม F12 จะเห็นผลดังรูปที่ 6.5 และข้อความ CORS ใน Console ตามเรื่องที่ 6.6</p>
                        <div class="image-container">
                            <div>
                                <figure class="custom-image-box" style="max-width: 760px;">
                                    <img src="img/unit6-cors.png" alt="ภาพหน้าจอหน้าระบบคะแนนนักศึกษาที่แถบสีเขียวด้านบนแจ้งว่าเซิร์ฟเวอร์ Next.js เชื่อมต่อ Score API สำเร็จ ฐานข้อมูลมีนักศึกษา 7 คน แต่กล่องสีแดงด้านล่างแจ้งว่าเชื่อมต่อ API ไม่ได้ ตรวจว่าเปิด score-api แล้ว และตั้งค่า CORS ถูกต้อง และการ์ดสรุปแสดง 0 คน" class="responsive-img">
                                    <figcaption class="image-caption">
                                        <strong>รูปที่ 6.5:</strong> ตั้งค่า CORS ผิด: เซิร์ฟเวอร์ Next.js (🟢) ยังเรียก API ได้ แต่เบราว์เซอร์ (⚠️) ถูกปิดกั้น — หลักฐานว่า CORS บังคับใช้ที่เบราว์เซอร์เท่านั้น
                                        <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพหน้าจอจากการรันโค้ดตัวอย่างจริง</span>
                                    </figcaption>
                                </figure>
                            </div>
                        </div>
                        <p>ทดลองต่อด้วย <code class="inline-code">curl.exe -i -H "Origin: http://localhost:3000" http://localhost:4000/api/students</code> จะได้ <code class="inline-code">200 OK</code> พร้อมข้อมูลครบ และ Header <code class="inline-code">Access-Control-Allow-Origin: http://localhost:3001</code> แสดงว่า API ตอบตามปกติ แต่เบราว์เซอร์เป็นผู้ปฏิเสธ <strong>คืนค่า <code class="inline-code">CORS_ORIGIN=http://localhost:3000</code></strong> แล้ว <code class="inline-code">docker compose up -d</code> อีกครั้ง</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>ปรับคอมโพเนนต์ให้รองรับ async และการแสดงผลตามสิทธิ์</strong>
                        <p><strong>5.1</strong> หลังแก้ useStudents ให้ตรวจ Type ทันที:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec app npx tsc --noEmit</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>app/components/StudentBoard.tsx(44,25): error TS2322: Type '(name: string, score: number) =&gt; Promise&lt;boolean&gt;' is not assignable to type '(name: string, score: number) =&gt; boolean'.
  Type 'Promise&lt;boolean&gt;' is not assignable to type 'boolean'.</pre>
</div>
                        <p>TypeScript พบว่า <code class="inline-code">addStudent</code> คืนค่า <code class="inline-code">Promise&lt;boolean&gt;</code> แล้ว แต่ Props <code class="inline-code">onAdd</code> ของ AddStudentForm ยังกำหนดว่าคืนค่า <code class="inline-code">boolean</code> ถ้าไม่มี TypeScript โค้ด <code class="inline-code">if (onAdd(name, score))</code> จะได้ Promise ซึ่งเป็น truthy เสมอ ฟอร์มจะล้างช่องกรอกทั้งที่บันทึกไม่สำเร็จ แก้ <code class="inline-code">AddStudentForm.tsx</code> ให้รอผลด้วย await และปิดปุ่มระหว่างบันทึก (ป้องกันการกดซ้ำแล้ว POST ซ้ำ ตามเรื่องที่ 6.3):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/components/students/AddStudentForm.tsx</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>"use client";

import { useState, type FormEvent } from "react";

interface AddStudentFormProps {
  // คืน Promise ที่ได้ true เมื่อ API บันทึกสำเร็จ ฟอร์มจะล้างช่องกรอกเฉพาะกรณีนี้
  onAdd: (name: string, score: number) =&gt; Promise&lt;boolean&gt;;
}

export default function AddStudentForm({ onAdd }: AddStudentFormProps) {
  // State ของช่องกรอกอยู่ในฟอร์มเอง เพราะไม่มีคอมโพเนนต์อื่นต้องใช้
  const [name, setName] = useState("");
  const [score, setScore] = useState("");
  const [saving, setSaving] = useState(false); // ระหว่างรอ API ปิดปุ่มไว้ กันกดซ้ำ

  async function handleSubmit(event: FormEvent&lt;HTMLFormElement&gt;) {
    event.preventDefault();
    setSaving(true);
    const ok = await onAdd(name.trim(), score === "" ? Number.NaN : Number(score));
    setSaving(false);
    if (ok) {
      setName("");
      setScore("");
    }
  }

  return (
    &lt;form onSubmit={handleSubmit} className="flex flex-col gap-3 rounded-xl bg-white p-4 shadow sm:flex-row"&gt;
      &lt;input
        value={name}
        onChange={(e) =&gt; setName(e.target.value)}
        placeholder="ชื่อ-นามสกุล"
        aria-label="ชื่อ-นามสกุล"
        className="flex-1 rounded-lg border border-slate-300 px-3 py-2"
      /&gt;
      &lt;input
        type="number"
        value={score}
        onChange={(e) =&gt; setScore(e.target.value)}
        placeholder="คะแนน"
        aria-label="คะแนน"
        className="rounded-lg border border-slate-300 px-3 py-2 sm:w-32"
      /&gt;
      &lt;button
        type="submit"
        disabled={saving}
        className="rounded-lg bg-slate-900 px-4 py-2 font-semibold text-white hover:bg-slate-700 disabled:opacity-60"
      &gt;
        {saving ? "กำลังบันทึก..." : "+ เพิ่มนักศึกษา"}
      &lt;/button&gt;
    &lt;/form&gt;
  );
}</pre>
</div>
                        <p><strong>5.2</strong> ปุ่ม ✕ ควรแสดงเฉพาะผู้ที่ลบได้ จึงเปลี่ยน <code class="inline-code">onDelete</code> เป็น Props ที่ไม่บังคับ (<code class="inline-code">?</code>) ถ้าไม่ส่งมาก็ไม่แสดงปุ่ม (บรรทัด <code class="inline-code">-</code> คือลบ <code class="inline-code">+</code> คือเพิ่ม):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">StudentRow.tsx (ส่วนที่เปลี่ยน)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>--- a/app/components/students/StudentRow.tsx
+++ b/app/components/students/StudentRow.tsx
@@ -4,7 +4,7 @@ import { usePassScore } from "./PassScoreContext";
 
 interface StudentRowProps {
   student: Student;
-  onDelete: (id: number) =&gt; void; // Callback Prop: แจ้งแม่ว่า "ผู้ใช้ต้องการลบ" แต่ไม่ลบเอง
+  onDelete?: (id: number) =&gt; void; // ไม่ส่งมา = ไม่มีสิทธิ์ลบ จึงไม่แสดงปุ่ม ✕
 }
 
 export default function StudentRow({ student, onDelete }: StudentRowProps) {
@@ -18,14 +18,16 @@ export default function StudentRow({ student, onDelete }: StudentRowProps) {
       &lt;span className="flex items-center gap-3"&gt;
         &lt;span className="text-slate-600"&gt;{student.score} คะแนน&lt;/span&gt;
         &lt;span className={`rounded-full px-3 py-1 text-sm font-semibold ${badgeColor}`}&gt;เกรด {getGrade(student.score)}&lt;/span&gt;
-        &lt;button
-          type="button"
-          onClick={() =&gt; onDelete(student.id)}
-          aria-label={`ลบ ${student.name}`}
-          className="rounded px-2 py-1 text-slate-400 hover:bg-red-50 hover:text-red-600"
-        &gt;
-          ✕
-        &lt;/button&gt;
+        {onDelete &amp;&amp; (
+          &lt;button
+            type="button"
+            onClick={() =&gt; onDelete(student.id)}
+            aria-label={`ลบ ${student.name}`}
+            className="rounded px-2 py-1 text-slate-400 hover:bg-red-50 hover:text-red-600"
+          &gt;
+            ✕
+          &lt;/button&gt;
+        )}
       &lt;/span&gt;
     &lt;/li&gt;
   );</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">StudentList.tsx (ส่วนที่เปลี่ยน)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>--- a/app/components/students/StudentList.tsx
+++ b/app/components/students/StudentList.tsx
@@ -6,7 +6,7 @@ interface StudentListProps {
   total: number; // จำนวนทั้งหมดก่อนกรอง ใช้แยกกรณี "ยังไม่มีข้อมูล" กับ "ค้นไม่พบ"
   loading: boolean;
   query: string;
-  onDelete: (id: number) =&gt; void;
+  onDelete?: (id: number) =&gt; void;
 }
 
 export default function StudentList({ students, total, loading, query, onDelete }: StudentListProps) {
@@ -17,7 +17,7 @@ export default function StudentList({ students, total, loading, query, onDelete
   if (total === 0) {
     return (
       &lt;p className="rounded-xl border-2 border-dashed border-slate-300 p-8 text-center text-slate-500"&gt;
-        ยังไม่มีข้อมูล เพิ่มนักศึกษาด้วยฟอร์มด้านล่าง หรือกด &amp;quot;โหลดข้อมูลใหม่&amp;quot;
+        ยังไม่มีข้อมูลในฐานข้อมูล หรือกด &amp;quot;โหลดข้อมูลใหม่&amp;quot;
       &lt;/p&gt;
     );
   }</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>สร้าง AuthProvider และครอบทั้งแอป</strong>
                        <p><strong>6.1</strong> สร้าง <code class="inline-code">app/components/auth/AuthProvider.tsx</code> พัฒนาจากตัวอย่างในเรื่องที่ 6.8 เพิ่ม 3 เรื่อง: (1) เก็บ Token ใน localStorage (2) ตอนเปิดหน้าให้นำ Token ที่เก็บไว้ไปถาม <code class="inline-code">/api/profile</code> ว่ายังใช้ได้หรือไม่ ระหว่างตรวจ <code class="inline-code">ready</code> เป็น false (3) ใช้ <code class="inline-code">useCallback</code> และ <code class="inline-code">useMemo</code> ให้ค่าของ Context ไม่เปลี่ยนโดยไม่จำเป็น เพราะ useStudents ใช้ <code class="inline-code">token</code> และ <code class="inline-code">logout</code> เป็น Dependency:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/components/auth/AuthProvider.tsx</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>"use client";

import { createContext, useCallback, useContext, useEffect, useMemo, useState, type ReactNode } from "react";
import { apiFetch } from "@/lib/api";
import type { LoginResponse, User } from "@/types/auth";

const TOKEN_KEY = "score-token"; // ชื่อคีย์ใน localStorage

interface AuthValue {
  user: User | null;
  token: string | null;
  ready: boolean; // false = กำลังตรวจ Token ที่เก็บไว้ตอนเปิดหน้า
  login: (username: string, password: string) =&gt; Promise&lt;void&gt;;
  logout: () =&gt; void;
}

const AuthContext = createContext&lt;AuthValue | null&gt;(null);

export function AuthProvider({ children }: { children: ReactNode }) {
  const [user, setUser] = useState&lt;User | null&gt;(null);
  const [token, setToken] = useState&lt;string | null&gt;(null);
  const [ready, setReady] = useState(false);

  // เปิดหน้าเว็บ: อ่าน Token ที่เคยเก็บ แล้วถาม API ว่ายังใช้ได้หรือไม่
  // (localStorage มีเฉพาะในเบราว์เซอร์ จึงต้องอ่านใน Effect ไม่ใช่ตอน Render)
  useEffect(() =&gt; {
    async function restore() {
      const saved = localStorage.getItem(TOKEN_KEY);
      if (saved) {
        try {
          const data = await apiFetch&lt;{ user: User }&gt;("/api/profile", { token: saved });
          setToken(saved);
          setUser(data.user);
        } catch {
          localStorage.removeItem(TOKEN_KEY); // Token หมดอายุหรือถูกแก้ไข: ทิ้งไป
        }
      }
      setReady(true);
    }
    restore();
  }, []);

  const login = useCallback(async (username: string, password: string) =&gt; {
    // ถ้ารหัสผิด apiFetch จะโยน ApiError (401) ให้ฟอร์มนำไปแสดง
    const data = await apiFetch&lt;LoginResponse&gt;("/api/login", { method: "POST", body: { username, password } });
    localStorage.setItem(TOKEN_KEY, data.token);
    setToken(data.token);
    setUser(data.user);
  }, []);

  const logout = useCallback(() =&gt; {
    localStorage.removeItem(TOKEN_KEY);
    setToken(null);
    setUser(null);
  }, []);

  // useMemo: สร้าง Object ใหม่เฉพาะเมื่อค่าข้างในเปลี่ยน คอมโพเนนต์ที่ใช้ Context จะไม่ Render ใหม่โดยไม่จำเป็น
  const value = useMemo(() =&gt; ({ user, token, ready, login, logout }), [user, token, ready, login, logout]);
  return &lt;AuthContext value={value}&gt;{children}&lt;/AuthContext&gt;;
}

export function useAuth(): AuthValue {
  const value = useContext(AuthContext);
  if (value === null) throw new Error("useAuth ต้องใช้ภายใน &lt;AuthProvider&gt;");
  return value;
}</pre>
</div>
                        <p><strong>6.2</strong> แก้ <code class="inline-code">app/layout.tsx</code> ครอบ Navbar, เนื้อหา และ Footer ด้วย AuthProvider:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/layout.tsx (ส่วนที่เปลี่ยน)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>--- a/app/layout.tsx
+++ b/app/layout.tsx
@@ -3,6 +3,7 @@ import type { ReactNode } from "react";
 import { Noto_Sans_Thai } from "next/font/google";
 import Navbar from "./components/Navbar";
 import Footer from "./components/Footer";
+import { AuthProvider } from "./components/auth/AuthProvider";
 import "./globals.css";
 
 const notoSansThai = Noto_Sans_Thai({ subsets: ["thai", "latin"] });
@@ -16,9 +17,12 @@ export default function RootLayout({ children }: Readonly&lt;{ children: ReactNode
   return (
     &lt;html lang="th"&gt;
       &lt;body className={`${notoSansThai.className} flex min-h-screen flex-col bg-slate-50 text-slate-800`}&gt;
-        &lt;Navbar /&gt;
-        &lt;main className="flex-1"&gt;{children}&lt;/main&gt;
-        &lt;Footer /&gt;
+        {/* AuthProvider เป็น Client Component แต่ layout ยังเป็น Server Component ได้ เพราะส่งหน้าเว็บเข้าไปทาง children */}
+        &lt;AuthProvider&gt;
+          &lt;Navbar /&gt;
+          &lt;main className="flex-1"&gt;{children}&lt;/main&gt;
+          &lt;Footer /&gt;
+        &lt;/AuthProvider&gt;
       &lt;/body&gt;
     &lt;/html&gt;
   );</pre>
</div>
                        <p><strong>6.3</strong> ตรวจ Type อีกครั้ง (<code class="inline-code">docker compose exec app npx tsc --noEmit</code>) ต้องไม่มี Error แล้วเปิด <code class="inline-code">localhost:3000/students</code> รายชื่อต้องมาจากฐานข้อมูล ทดสอบโดยเพิ่มข้อมูลด้วย PowerShell (ขั้นตอนที่ 2.4) แล้วกด "โหลดข้อมูลใหม่" ข้อมูลต้องปรากฏ จากนั้นกลับไปทำการทดลอง CORS ในขั้นตอนที่ 4.2</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>หน้าเข้าสู่ระบบ สถานะใน Navbar และการแสดงผลตามสิทธิ์</strong>
                        <p><strong>7.1</strong> สร้างหน้า <code class="inline-code">/login</code> แยกเป็น Server Component (metadata) กับ Client Component (ฟอร์ม) ตามหลักของหน่วยที่ 5 เมื่อ Login สำเร็จให้ไปหน้า /students ด้วย <code class="inline-code">useRouter</code> ของ Next.js:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/login/page.tsx</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// Server Component: ส่วนหัวของหน้า + ฟอร์ม (Client Component)
import LoginForm from "./LoginForm";

export const metadata = {
  title: "เข้าสู่ระบบ | Somchai.dev",
};

export default function LoginPage() {
  return (
    &lt;section className="mx-auto max-w-md px-4 py-12"&gt;
      &lt;h1 className="mb-2 text-3xl font-bold"&gt;เข้าสู่ระบบ&lt;/h1&gt;
      &lt;p className="mb-6 text-slate-600"&gt;เข้าสู่ระบบด้วยบัญชีครูเพื่อเพิ่ม แก้ไข และลบคะแนนนักศึกษา&lt;/p&gt;
      &lt;LoginForm /&gt;
      &lt;p className="mt-4 text-sm text-slate-500"&gt;บัญชีทดสอบ: teacher / password123&lt;/p&gt;
    &lt;/section&gt;
  );
}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/login/LoginForm.tsx</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>"use client";

import { useState, type FormEvent } from "react";
import { useRouter } from "next/navigation";
import { useAuth } from "@/app/components/auth/AuthProvider";
import { ApiError } from "@/lib/api";

export default function LoginForm() {
  const { login } = useAuth();
  const router = useRouter();
  const [username, setUsername] = useState("");
  const [password, setPassword] = useState("");
  const [error, setError] = useState("");
  const [submitting, setSubmitting] = useState(false);

  async function handleSubmit(event: FormEvent&lt;HTMLFormElement&gt;) {
    event.preventDefault();
    setError("");
    setSubmitting(true);
    try {
      await login(username.trim(), password);
      router.push("/students"); // สำเร็จ: ไปหน้าระบบคะแนน
    } catch (err) {
      setError(err instanceof ApiError ? err.message : "เกิดข้อผิดพลาดที่ไม่ทราบสาเหตุ");
      setSubmitting(false);
    }
  }

  return (
    &lt;form onSubmit={handleSubmit} className="space-y-4 rounded-xl bg-white p-6 shadow"&gt;
      &lt;label className="block"&gt;
        &lt;span className="mb-1 block text-sm font-medium text-slate-700"&gt;ชื่อผู้ใช้&lt;/span&gt;
        &lt;input
          value={username}
          onChange={(e) =&gt; setUsername(e.target.value)}
          autoComplete="username"
          required
          className="w-full rounded-lg border border-slate-300 px-3 py-2"
        /&gt;
      &lt;/label&gt;
      &lt;label className="block"&gt;
        &lt;span className="mb-1 block text-sm font-medium text-slate-700"&gt;รหัสผ่าน&lt;/span&gt;
        &lt;input
          type="password"
          value={password}
          onChange={(e) =&gt; setPassword(e.target.value)}
          autoComplete="current-password"
          required
          className="w-full rounded-lg border border-slate-300 px-3 py-2"
        /&gt;
      &lt;/label&gt;
      {error &amp;&amp; (
        &lt;p role="alert" className="rounded-lg bg-red-50 p-3 text-sm text-red-700"&gt;
          ⚠️ {error}
        &lt;/p&gt;
      )}
      &lt;button
        type="submit"
        disabled={submitting}
        className="w-full rounded-lg bg-slate-900 px-4 py-2 font-semibold text-white hover:bg-slate-700 disabled:opacity-60"
      &gt;
        {submitting ? "กำลังตรวจสอบ..." : "เข้าสู่ระบบ"}
      &lt;/button&gt;
    &lt;/form&gt;
  );
}</pre>
</div>
                        <p><strong>7.2</strong> สร้าง <code class="inline-code">AuthStatus.tsx</code> แสดงปุ่มเข้าสู่ระบบ หรือชื่อผู้ใช้พร้อมปุ่มออกจากระบบ แล้วเพิ่มใน Navbar:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/components/auth/AuthStatus.tsx</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>"use client";

import Link from "next/link";
import { useAuth } from "./AuthProvider";

// แสดงสถานะการเข้าสู่ระบบใน Navbar
export default function AuthStatus() {
  const { user, ready, logout } = useAuth();

  if (!ready) return &lt;span className="text-sm text-slate-400"&gt;...&lt;/span&gt;;
  if (!user) {
    return (
      &lt;Link href="/login" className="rounded-lg border border-blue-400 px-3 py-1.5 text-sm font-semibold text-blue-200 hover:bg-slate-800"&gt;
        เข้าสู่ระบบ
      &lt;/Link&gt;
    );
  }
  return (
    &lt;span className="flex items-center gap-2 text-sm"&gt;
      &lt;span&gt;
        👤 {user.name} &lt;span className="text-slate-400"&gt;({user.role === "teacher" ? "ครู" : "นักศึกษา"})&lt;/span&gt;
      &lt;/span&gt;
      &lt;button type="button" onClick={logout} className="rounded border border-slate-600 px-2 py-1 hover:bg-slate-800"&gt;
        ออกจากระบบ
      &lt;/button&gt;
    &lt;/span&gt;
  );
}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/components/Navbar.tsx (ส่วนที่เปลี่ยน)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>--- a/app/components/Navbar.tsx
+++ b/app/components/Navbar.tsx
@@ -2,6 +2,7 @@
 
 import { useState } from "react";
 import Link from "next/link";
+import AuthStatus from "./auth/AuthStatus";
 
 const services = [
   { href: "/services#web", label: "พัฒนาเว็บไซต์" },
@@ -69,6 +70,8 @@ export default function Navbar() {
           &lt;/li&gt;
         &lt;/ul&gt;
 
+        &lt;AuthStatus /&gt;
+
         {/* ปุ่มแฮมเบอร์เกอร์: แสดงเฉพาะจอเล็ก (md:hidden) */}
         &lt;button
           type="button"</pre>
</div>
                        <p><strong>7.3</strong> แก้ <code class="inline-code">StudentBoard.tsx</code> ส่ง <code class="inline-code">onDelete</code> และแสดงฟอร์มเพิ่มข้อมูลเฉพาะครู ผู้อื่นเห็นข้อความ 🔒 พร้อมลิงก์ไปหน้าเข้าสู่ระบบ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/components/StudentBoard.tsx</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>"use client";

import { useState } from "react";
import Link from "next/link";
import { useStudents } from "@/hooks/useStudents";
import { useAuth } from "./auth/AuthProvider";
import type { SortBy } from "@/types/student";
import AddStudentForm from "./students/AddStudentForm";
import { PassScoreProvider } from "./students/PassScoreContext";
import StudentList from "./students/StudentList";
import SummaryCards from "./students/SummaryCards";
import Toolbar from "./students/Toolbar";

// คอมโพเนนต์แม่: ถือ State ที่ลูกหลายตัวใช้ร่วมกัน (Lifting State Up) แล้วส่งลงไปทาง Props
export default function StudentBoard() {
  const { students, loading, error, reload, addStudent, removeStudent } = useStudents();
  const [query, setQuery] = useState("");
  const [sortBy, setSortBy] = useState&lt;SortBy&gt;("score");
  const { user } = useAuth();
  // ซ่อนปุ่มที่ไม่มีสิทธิ์ใช้ เพื่อประสบการณ์ที่ดี (ความปลอดภัยจริงอยู่ที่ API ซึ่งตอบ 401/403)
  const canEdit = user?.role === "teacher";

  // Derived Data: คำนวณใหม่ทุกครั้งที่ Render จาก State ที่มีอยู่
  const keyword = query.trim().toLowerCase();
  const visible = students
    .filter((s) =&gt; s.name.toLowerCase().includes(keyword))
    .sort((a, b) =&gt; (sortBy === "score" ? b.score - a.score : a.name.localeCompare(b.name, "th")));

  return (
    &lt;PassScoreProvider&gt;
      &lt;div className="space-y-6"&gt;
        &lt;Toolbar
          query={query}
          onQueryChange={setQuery}
          sortBy={sortBy}
          onSortChange={setSortBy}
          loading={loading}
          onReload={reload}
        /&gt;

        {error &amp;&amp; (
          &lt;p role="alert" className="rounded-lg bg-red-50 p-3 text-red-700"&gt;
            ⚠️ {error}
          &lt;/p&gt;
        )}

        &lt;SummaryCards students={visible} /&gt;
        &lt;StudentList
          students={visible}
          total={students.length}
          loading={loading}
          query={query}
          onDelete={canEdit ? removeStudent : undefined}
        /&gt;
        {canEdit ? (
          &lt;AddStudentForm onAdd={addStudent} /&gt;
        ) : (
          &lt;p className="rounded-xl border-2 border-dashed border-slate-300 p-4 text-center text-slate-500"&gt;
            🔒 {user ? "บัญชีนักศึกษาดูข้อมูลได้อย่างเดียว" : "ดูข้อมูลได้อย่างเดียว"}{" "}
            {!user &amp;&amp; (
              &lt;Link href="/login" className="font-semibold text-blue-600 hover:underline"&gt;
                เข้าสู่ระบบด้วยบัญชีครูเพื่อเพิ่มหรือลบ
              &lt;/Link&gt;
            )}
          &lt;/p&gt;
        )}
      &lt;/div&gt;
    &lt;/PassScoreProvider&gt;
  );
}</pre>
</div>
                        <p><strong>7.4</strong> ทดสอบ: เปิด <code class="inline-code">localhost:3000/login</code> กรอกรหัสผิดต้องเห็นข้อความแจ้งเตือนดังรูปที่ 6.6 จากนั้น Login ด้วย <code class="inline-code">teacher</code> / <code class="inline-code">password123</code> ต้องไปหน้า /students ที่มีปุ่ม ✕ และฟอร์ม (รูปที่ 6.4) เพิ่ม 1 รายการ ลบ 1 รายการ แล้วกด <kbd>F5</kbd> ข้อมูลและสถานะ Login ต้องยังอยู่ สุดท้ายกด "ออกจากระบบ" ปุ่ม ✕ และฟอร์มต้องหายไป</p>
                        <div class="image-container">
                            <div>
                                <figure class="custom-image-box" style="max-width: 760px;">
                                    <img src="img/unit6-login.png" alt="ภาพหน้าจอหน้าเข้าสู่ระบบ มีช่องชื่อผู้ใช้กรอก teacher ช่องรหัสผ่าน และกล่องแจ้งเตือนสีแดงว่าชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง มุมขวาบนของ Navbar มีปุ่มเข้าสู่ระบบ" class="responsive-img">
                                    <figcaption class="image-caption">
                                        <strong>รูปที่ 6.6:</strong> หน้า <code>/login</code> เมื่อกรอกรหัสผ่านผิด: ข้อความมาจาก API (401) ผ่าน ApiError
                                        <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพหน้าจอจากการรันโค้ดตัวอย่างจริง</span>
                                    </figcaption>
                                </figure>
                            </div>
                        </div>
                        <p>บันทึกของ API (<code class="inline-code">docker compose logs -f api</code> ในโฟลเดอร์ score-api) ระหว่าง Login → เพิ่ม → ลบ → รีเฟรช จริง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>POST /api/login → 200 (289 ms)
GET /api/students → 200 (6 ms)
GET /api/students → 200 (4 ms)
GET /api/students → 304 (3 ms)
POST /api/students → 201 (14 ms)
DELETE /api/students/8 → 204 (18 ms)
GET /api/students → 200 (3 ms)
GET /api/profile → 200 (5 ms)
GET /api/profile → 304 (4 ms)
GET /api/students → 200 (3 ms)</pre>
</div>
                        <p>สังเกต: (1) <code class="inline-code">GET /api/students</code> หลัง Login เกิดหลายครั้ง เพราะเปลี่ยนหน้าแล้ว StrictMode ในโหมดพัฒนาเรียก Effect ซ้ำ บางครั้งได้ <code class="inline-code">304 Not Modified</code> หมายถึงเบราว์เซอร์มีข้อมูลชุดเดิมอยู่แล้ว (2) หลังรีเฟรช AuthProvider เรียก <code class="inline-code">/api/profile</code> เพื่อตรวจ Token ที่เก็บไว้ (3) Login ใช้เวลาประมาณ 250 ms มากกว่าคำขออื่นมาก เพราะ bcrypt จงใจคำนวณช้าเพื่อให้การเดารหัสผ่านทีละมาก ๆ ทำได้ยาก</p>
                        <p>ตรวจว่าข้อมูลอยู่ในฐานข้อมูลจริงด้วย <code class="inline-code">psql</code> ซึ่งมากับ Image ของ PostgreSQL (สั่งในโฟลเดอร์ score-api):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec db psql -U score_app -d score_db -c "SELECT id, name, score, updated_at::date FROM students ORDER BY id;"
docker compose exec db psql -U score_app -d score_db -c "SELECT id, username, role, left(password_hash, 20) || '...' AS password_hash FROM users;"</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (คำสั่งแรก)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre> id |     name     | score | updated_at 
----+--------------+-------+------------
  1 | สมชาย ใจดี    |    85 | 2026-12-11
  2 | สมหญิง รักเรียน |    92 | 2026-12-11
  3 | สมศักดิ์ ตั้งใจ   |    47 | 2026-12-11
  4 | มานี มีนา      |    68 | 2026-12-11
  5 | ปิติ ชูใจ       |    76 | 2026-12-11
  6 | วีระ กล้าหาญ   |    58 | 2026-12-11
  7 | ชูใจ เรียนดี    |    88 | 2026-12-11
(7 rows)</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (คำสั่งที่สอง)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre> id | username |  role   |      password_hash      
----+----------+---------+-------------------------
  1 | teacher  | teacher | $2b$10$17bkm5ZyrZX2e...
(1 row)</pre>
</div>
                        <p>รายการที่ลบจากหน้าเว็บ (id 8) ไม่อยู่แล้ว และคอลัมน์ password_hash เก็บเฉพาะค่าแฮชของ bcrypt (ขึ้นต้นด้วย <code class="inline-code">$2b$10$</code> คือรุ่นของอัลกอริทึมและจำนวนรอบ) ไม่มีรหัสผ่านจริงในฐานข้อมูล (คอลัมน์ภาษาไทยในผลของ psql อาจไม่ตรงแนว เพราะสระและวรรณยุกต์ไม่กินที่ในหน้าจอ เป็นเรื่องปกติ)</p>
                        <p style="font-size:0.9rem; color:#64748b;">💡 ตรวจ Token ที่เก็บไว้ได้ใน F12 → แท็บ Application → Local Storage → <code class="inline-code">http://localhost:3000</code> คีย์ <code class="inline-code">score-token</code> ลองแก้ค่าแล้วรีเฟรช AuthProvider ต้องลบ Token ทิ้งและแสดงปุ่มเข้าสู่ระบบ ส่วนแท็บ Network จะเห็นคำขอ <code class="inline-code">login</code> พร้อม Request Payload และ Response แบบเดียวกับรูปที่ 6.1</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>Server Component ตรวจการเชื่อมต่อ API และ Suspense</strong>
                        <p><strong>8.1</strong> สร้าง <code class="inline-code">app/components/ApiStatus.tsx</code> และแก้ <code class="inline-code">app/students/page.tsx</code> ตามเรื่องที่ 6.9 (โค้ดทั้งสองไฟล์อยู่ในเรื่องที่ 6.9) เปิดหน้า /students ต้องเห็นแถบ 🟢 พร้อมจำนวนนักศึกษาในฐานข้อมูล</p>
                        <p><strong>8.2 ทดลองที่อยู่ภายใน Docker:</strong> แก้ <code class="inline-code">.env.local</code> เป็น <code class="inline-code">API_URL_SERVER=http://localhost:4000</code> แล้ว <code class="inline-code">docker compose restart app</code> แถบด้านบนจะเปลี่ยนเป็น 🔴 "เชื่อมต่อ API ไม่ได้" ทั้งที่รายชื่อด้านล่าง (โหลดจากเบราว์เซอร์) ยังแสดงปกติ เพราะ localhost ใน Container ของ Next.js คือตัว Container เอง คืนค่าเป็น <code class="inline-code">host.docker.internal</code> แล้ว Restart อีกครั้ง</p>
                        <p><strong>8.3 ทดลองลืม Suspense:</strong> ใน <code class="inline-code">page.tsx</code> เปลี่ยนส่วน <code class="inline-code">&lt;Suspense ...&gt;&lt;ApiStatus /&gt;&lt;/Suspense&gt;</code> เหลือเพียง <code class="inline-code">&lt;ApiStatus /&gt;</code> แล้วรีเฟรชหน้า บันทึกของ Next.js (<code class="inline-code">docker compose logs -f app</code>) แสดง Error พร้อมบอกบรรทัดใน <code class="inline-code">lib/api.ts</code> ที่เรียก fetch และวิธีแก้ 3 แบบ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Error: Route "/students": Next.js encountered uncached data during prerendering.

`fetch(...)` or `connection()` accessed outside of `&lt;Suspense&gt;` prevents the route from being prerendered, blocking the page load and leading to a slower user experience.

Ways to fix this:
  - [stream] Provide a placeholder with `&lt;Suspense fallback={...}&gt;` around the data access
  - [cache] Cache the data access with `"use cache"` (does not apply to `connection()`)
  - [block] Set `export const instant = false` to allow a blocking route</pre>
</div>
                        <p>คืนค่า Suspense กลับ แล้วสังเกตอีกข้อผิดพลาดที่เจอระหว่างพัฒนาจริง: ApiStatus ฉบับแรกสร้าง JSX ภายใน try แล้ว <code class="inline-code">npm run lint</code> แจ้งว่า:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>/app/app/components/ApiStatus.tsx
  12:7  error  Error: Avoid constructing JSX within try/catch

React does not immediately render components when JSX is rendered, so any errors from this component will not be caught by the try/catch. To catch errors in rendering a given component, wrap that component in an error boundary. (https://react.dev/reference/react/Component#catching-rendering-errors-with-an-error-boundary).

/app/app/components/ApiStatus.tsx:12:7
  10 |     const students = await apiFetch&lt;Student[]&gt;("/api/students", { baseUrl: SERVER_API_URL });
  11 |     return (
&gt; 12 |       &lt;p className="mb-6 rounded-lg bg-green-50 px-4 py-2 text-sm text-green-800"&gt;
     |       ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^
&gt; 13 |         🟢 เซิร์ฟเวอร์ Next.js เชื่อมต่อ Score API สำเร็จ: ฐานข้อมูลมีนักศึกษา {students.length} คน
     | ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^
&gt; 14 |       &lt;/p&gt;
     | ^^^^^^^^^^^ Avoid constructing JSX within try/catch</pre>
</div>
                        <p>จึงแยกการเรียก API ไว้ในฟังก์ชัน <code class="inline-code">countStudents()</code> ที่คืนค่าเป็น Object แล้วสร้าง JSX นอก try ดังโค้ดในเรื่องที่ 6.9</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 9</div>
                    <div class="step-detail">
                        <strong>อัปเดตความก้าวหน้า ตรวจคุณภาพ และส่งงานทั้ง 2 Repository</strong>
                        <p><strong>9.1</strong> แก้ <code class="inline-code">data/milestones.ts</code> หน่วยที่ 5 เป็น "done" หน่วยที่ 6 เป็น "in-progress" พร้อมลิงก์หน้า /login และเพิ่มหน่วยที่ 7:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">data/milestones.ts (เฉพาะหน่วยที่ 5–7)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>  {
    unit: 5,
    title: "คอมโพเนนต์และ State ด้วย React",
    skills: ["Props", "useState", "useEffect", "useReducer", "Context"],
    status: "done",
    link: { href: "/students", label: "ระบบคะแนน (แบบคอมโพเนนต์)" },
  },
  {
    unit: 6,
    title: "เชื่อมต่อ RESTful API และยืนยันตัวตน",
    skills: ["fetch + REST", "CORS", "JWT Login", "PostgreSQL ผ่าน API"],
    status: "in-progress",
    link: { href: "/login", label: "หน้าเข้าสู่ระบบ" },
  },
  {
    unit: 7,
    title: "เว็บแอปพลิเคชันฟูลสแตกด้วย Next.js",
    skills: ["Dynamic Routing", "Route Handlers", "Server Actions"],
    status: "planned",
  },
];</pre>
</div>
                        <p><strong>9.2 ตรวจคุณภาพและทดสอบแบบ Production</strong> (Score API ต้องเปิดอยู่ เพราะ Build เรียก API ด้วย):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec app npx tsc --noEmit
docker compose exec app npm run lint
docker compose down
docker compose run --rm --service-ports app sh -c "npm install &amp;&amp; npm run build &amp;&amp; npm run start"</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ตัดเฉพาะส่วนสำคัญ)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>&gt; next build
▲ Next.js 16.4.6 (Turbopack)
- Environments: .env.local
✓ Running next.config.mjs took 69ms
- Cache Components enabled
- Partial Prefetching enabled
  Creating an optimized production build ...
✓ Compiled successfully in 6.9s
  Running TypeScript ...
  Finished TypeScript in 6.8s ...
  Collecting page data using 7 workers ...
✓ Generating static pages using 7 workers (12/12) in 2.5s
  Finalizing page optimization ...
Route (app)
┌ ○ /
├ ○ /_not-found
├ ○ /about
├ ○ /api/hello
├ ○ /api/students
├ ○ /contact
├ ○ /login
├ ○ /progress
├ ○ /services
└ ◐ /students
○  (Static)             prerendered as static content
◐  (Partial Prerender)  prerendered as static HTML with dynamic server-streamed content</pre>
</div>
                        <p>หน้า <code class="inline-code">/students</code> เปลี่ยนจาก <code class="inline-code">○ (Static)</code> ในหน่วยที่ 5 เป็น <code class="inline-code">◐ (Partial Prerender)</code>: ส่วนหัวและ fallback "⏳ กำลังตรวจการเชื่อมต่อ API..." สร้างไว้ล่วงหน้าตอน Build ส่วนแถบ 🟢 ถูกสร้างใหม่ทุกครั้งที่มีผู้เปิดหน้าแล้วส่งตามมา หน้า <code class="inline-code">/login</code> เป็น Static เพราะไม่มีข้อมูลจากเซิร์ฟเวอร์ ทดสอบ Login เพิ่ม ลบอีกครั้งที่ <code class="inline-code">localhost:3000</code> แล้วกด <kbd>Ctrl</kbd>+<kbd>C</kbd> และกลับสู่โหมดพัฒนาด้วย <code class="inline-code">docker compose up -d</code></p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ข้อผิดพลาดที่พบบ่อยในหน่วยนี้และวิธีแก้</span>
                            <ul style="margin: 10px 0 0 20px; overflow-wrap: anywhere;">
                                <li><strong><code>Access to fetch at 'http://localhost:4000/...' from origin 'http://localhost:3000' has been blocked by CORS policy</code></strong> — ค่า <code>CORS_ORIGIN</code> ใน <code>score-api/.env</code> ไม่ตรงกับที่อยู่ของหน้าเว็บ (ต้องไม่มี / ท้าย) แก้แล้วสั่ง <code>docker compose up -d</code> ในโฟลเดอร์ score-api</li>
                                <li><strong>หน้าเว็บแจ้ง "เชื่อมต่อ API ไม่ได้" และ Console มี <code>net::ERR_CONNECTION_REFUSED</code></strong> — Score API ไม่ได้เปิด หรือ Container หยุดเพราะ Error ตรวจด้วย <code>docker compose ps</code> และ <code>docker compose logs api</code></li>
                                <li><strong>ได้ 400 "ข้อมูลไม่ถูกต้อง" ทั้งที่ส่งข้อมูลถูกต้อง</strong> — ลืม Header <code>Content-Type: application/json</code> หรือลืม <code>JSON.stringify</code> (ใช้ apiFetch จะไม่เกิดปัญหานี้)</li>
                                <li><strong><code>error: syntax error at end of input</code> (code 42601)</strong> — คำสั่ง SQL ยังใช้ <code>?</code> แบบ MySQL ต้องเปลี่ยนเป็น <code>$1, $2, ...</code></li>
                                <li><strong><code>error: invalid input syntax for type integer</code> (code 22P02)</strong> — ส่งข้อความที่ไม่ใช่ตัวเลขไปเทียบกับคอลัมน์ INTEGER ตรวจค่าด้วย <code>Number.isInteger</code> ก่อน Query</li>
                                <li><strong><code>error: password authentication failed for user "score_app"</code> หรือ <code>ECONNREFUSED</code> ตอน API เริ่มทำงาน</strong> — ค่า DB_USER/DB_PASSWORD ใน <code>.env</code> ไม่ตรงกับ POSTGRES_USER/POSTGRES_PASSWORD ใน docker-compose.yml หรือใช้ DB_HOST=localhost แทนชื่อ Service <code>db</code> (ใช้ MySQL: ขาด <code>allowPublicKeyRetrieval: true</code> จะได้ <code>Server requested authentication using caching_sha2_password</code>)</li>
                                <li><strong>แก้ init.sql แล้วฐานข้อมูลไม่เปลี่ยน</strong> — ไฟล์นี้รันเฉพาะครั้งแรกที่สร้าง Volume ต้องลบข้อมูลเดิมด้วย <code>docker compose down -v</code> แล้ว <code>up -d</code> ใหม่ (ข้อมูลที่เพิ่มไว้จะหายทั้งหมด)</li>
                                <li><strong>แก้โค้ด API แล้วผลไม่เปลี่ยน</strong> — ใช้ <code>node --watch</code> ซึ่งไม่ทำงานกับโฟลเดอร์ที่ Mount จาก Windows ให้ใช้ <code>nodemon --legacy-watch</code> ตามขั้นตอนที่ 1.2</li>
                                <li><strong><code>process.env.NEXT_PUBLIC_API_URL</code> เป็น undefined หรือแก้แล้วไม่มีผล</strong> — ลืม Restart หลังแก้ <code>.env.local</code> หรือชื่อไฟล์/ชื่อตัวแปรสะกดผิด (ตัวแปรที่ใช้ในเบราว์เซอร์ต้องขึ้นต้นด้วย <code>NEXT_PUBLIC_</code>)</li>
                                <li><strong>แถบ 🔴 ขึ้นแต่รายชื่อแสดงปกติ</strong> — <code>API_URL_SERVER</code> ใช้ localhost ต้องเป็น <code>http://host.docker.internal:4000</code></li>
                                <li><strong><code>Error: useAuth ต้องใช้ภายใน &lt;AuthProvider&gt;</code></strong> — ยังไม่ได้ครอบ layout.tsx ด้วย AuthProvider (ขั้นตอนที่ 6.2)</li>
                                <li><strong><code>ReferenceError: localStorage is not defined</code></strong> — อ่าน localStorage ตอน Render ซึ่งทำงานบนเซิร์ฟเวอร์ด้วย ต้องอ่านใน useEffect หรือ Event Handler เท่านั้น</li>
                                <li><strong>Login สำเร็จแต่เพิ่มข้อมูลได้ 401</strong> — ไม่ได้ส่ง <code>token</code> ให้ apiFetch หรือเขียน Header ผิดรูปแบบ ต้องเป็น <code>Bearer</code> + ช่องว่าง + Token</li>
                                <li><strong><code>Next.js encountered uncached data during prerendering</code></strong> — async Server Component ที่เรียก fetch ไม่ได้อยู่ใน <code>&lt;Suspense&gt;</code></li>
                            </ul>
                        </div>
                        <p><strong>9.3 ส่งงานโปรเจกต์ Next.js:</strong></p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec app npx tsc --noEmit
docker compose exec app npm run lint
git add .
git commit -m "feat: connect students page to Score API with JWT login"
git switch main
git merge feature/api-auth
git branch -d feature/api-auth
git push</pre>
</div>
                        <p><strong>9.4 ส่งงาน Score API</strong> เป็น Repository ใหม่: สร้าง Repository ว่างชื่อ <code class="inline-code">score-api</code> บน GitHub (ไม่ต้องเลือกสร้าง README) แล้วในโฟลเดอร์ score-api:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git init -b main
git add .
git status
git commit -m "feat: score API with Express, PostgreSQL and JWT"
git remote add origin https://github.com/ชื่อผู้ใช้/score-api.git
git push -u origin main</pre>
</div>
                        <p style="font-size:0.9rem; color:#64748b;">💡 ตรวจผล <code class="inline-code">git status</code> ก่อน Commit ทุกครั้งว่า <strong>ไม่มีไฟล์ <code class="inline-code">.env</code></strong> และ <code class="inline-code">node_modules</code> ในรายการ ถ้าเผลอส่ง JWT_SECRET ขึ้น GitHub แล้ว ต้องถือว่าความลับนั้นรั่วไหล ให้เปลี่ยนค่าใหม่ทันที (การลบไฟล์ใน Commit ถัดไปไม่พอ เพราะยังอยู่ในประวัติของ Git) เมื่อจบงานสั่ง <code class="inline-code">docker compose down</code> ในทั้ง 2 โฟลเดอร์ ข้อมูลในฐานข้อมูลยังอยู่ใน Volume <code class="inline-code">db_data</code> สำหรับหน่วยถัดไป</p>
                    </div>
                </div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล (Assignment)</h3>
                <p><strong>ใบงานที่ 6: สมัครสมาชิก แก้ไขคะแนน และหน้าโปรไฟล์ผ่าน Score API</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> ทำงานบน Branch ใหม่ชื่อ <code class="inline-code">feature/assignment-6</code> ในโปรเจกต์ first-nextjs-app แล้ว:</p>
                <ul style="margin-left: 20px;">
                    <li>สร้างหน้า <code class="inline-code">/register</code> (Server Component + ฟอร์มแบบ Client Component) ที่เรียก <code class="inline-code">POST /api/register</code> ผ่าน <code class="inline-code">apiFetch</code> แสดงข้อความ Error ใต้ช่องกรอกแต่ละช่องจาก <code class="inline-code">err.errors</code> เมื่อได้ 400 แสดงข้อความ "ชื่อผู้ใช้นี้ถูกใช้แล้ว" เมื่อได้ 409 และเมื่อสำเร็จให้ Login ให้อัตโนมัติแล้วไปหน้า /students พร้อมเพิ่มลิงก์ "สมัครสมาชิก" ในหน้า /login</li>
                    <li>เพิ่มความสามารถแก้ไขคะแนนสำหรับครู: ปุ่ม ✎ ใน StudentRow เปิดช่องกรอกคะแนนใหม่ บันทึกด้วย <code class="inline-code">PUT /api/students/:id</code> แล้วอัปเดต State ด้วย Action ใหม่ <code class="inline-code">{ type: "update", student }</code> ใน studentsReducer เมื่อ API ตอบสำเร็จเท่านั้น</li>
                    <li>สร้างหน้า <code class="inline-code">/profile</code> ที่แสดงชื่อ ชื่อผู้ใช้ บทบาท และเวลาหมดอายุของ Token (ถอดจาก Payload ตามเรื่องที่ 6.7) ถ้ายังไม่ Login ให้แสดงลิงก์ไปหน้าเข้าสู่ระบบ และให้ชื่อผู้ใช้ใน AuthStatus เป็นลิงก์ไปหน้านี้</li>
                    <li>ทดสอบด้วยบัญชีนักศึกษาที่สมัครใหม่ว่าไม่เห็นปุ่ม ✕, ✎ และฟอร์มเพิ่มข้อมูล และใช้ PowerShell ส่ง <code class="inline-code">PUT</code> ด้วย Token ของนักศึกษาต้องได้ 403 (บันทึกคำสั่งและผลไว้ใน README ของโปรเจกต์)</li>
                    <li>ตรวจผ่าน tsc และ lint แล้ว Merge เข้า <code class="inline-code">main</code> และ Push ขึ้น GitHub ส่งลิงก์ Repository ทั้ง first-nextjs-app และ score-api พร้อมภาพหน้าจอ: (1) หน้า /register ที่แสดง Error จาก API (2) หน้า /students ขณะแก้ไขคะแนน (3) หน้า /profile (4) แท็บ Network ของ F12 ที่แสดงคำขอ PUT พร้อม Header Authorization</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• หน้า /register เรียก API ผ่าน apiFetch แยกกรณี 400 และ 409 แสดง Error รายช่องได้ถูกต้อง และ Login อัตโนมัติเมื่อสำเร็จ (1 คะแนน)</li>
                    <li>• การแก้ไขคะแนนใช้ PUT พร้อม Token อัปเดต State ผ่าน Reducer หลัง API ตอบสำเร็จ และข้อมูลยังถูกต้องหลังรีเฟรช (1 คะแนน)</li>
                    <li>• หน้า /profile ใช้ useAuth ถอด Payload ของ JWT ได้ถูกต้อง และจัดการกรณียังไม่ Login (1 คะแนน)</li>
                    <li>• การแสดงผลตามสิทธิ์ถูกต้อง และมีหลักฐานการทดสอบ 403 จาก API ด้วยบัญชีนักศึกษา (1 คะแนน)</li>
                    <li>• tsc และ lint ผ่าน ไม่มีไฟล์ .env หรือความลับใน Repository ทำงานบน Branch, Commit ที่สื่อความหมาย, Merge และ Push ครบทั้ง 2 Repository (1 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/ts-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/ts-runner.js"); ?>"></script>
</body>

</html>
