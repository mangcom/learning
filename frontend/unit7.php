<?php
$base_dir = "../";
$active_nav = "frontend";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 7: การพัฒนาเว็บแอปพลิเคชันแบบฟูลสแตกด้วย Next.js</title>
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
            <h2>หน่วยที่ 7: การพัฒนาเว็บแอปพลิเคชันแบบฟูลสแตกด้วย Next.js</h2>
            <p>สัปดาห์ที่ 10-11 | เวลาเรียนรวม 10 ชั่วโมง (ทฤษฎี 2 ชม. ปฏิบัติ 8 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p>
                        ในหน่วยที่ 6 หน้าเว็บ Next.js ทำหน้าที่เป็นเพียง "หน้าบ้าน" เบราว์เซอร์ดาวน์โหลด JavaScript แล้วเรียก Score API เองทุกครั้ง ถือ Token ไว้ใน localStorage และต้องเปิด CORS ให้ API หน่วยนี้ใช้ Next.js เต็มรูปแบบในฐานะ <strong>เฟรมเวิร์กฟูลสแตก (Full-Stack)</strong>: โค้ดส่วนหนึ่งทำงานบน <strong>เซิร์ฟเวอร์ของ Next.js</strong> ทั้งการสร้าง HTML ล่วงหน้า (Static), การเก็บผลลัพธ์ไว้ใช้ซ้ำ (Cache), API ของตัวเอง (<strong>Route Handlers</strong>) และฟังก์ชันที่ฟอร์มเรียกใช้ได้โดยตรง (<strong>Server Actions</strong>) เบราว์เซอร์จึงคุยกับ Next.js ที่ Origin เดียวกันเท่านั้น ส่วน Next.js เป็นผู้เรียก Score API และฐานข้อมูล PostgreSQL ให้
                    </p>
                    <p>
                        หัวใจของหน่วยนี้คือการเลือกว่า <strong>"แต่ละส่วนของหน้าเว็บควรสร้างที่ไหนและเมื่อไหร่"</strong> ตั้งแต่ SSG, ISR, SSR จนถึง CSR และ Partial Prerendering ที่ผสมหลายแบบไว้ในหน้าเดียว ร่วมกับ <strong>Dynamic Routing</strong> (หน้ารายละเอียด <code class="inline-code">/students/[id]</code>), ไฟล์พิเศษ loading / error / not-found และการย้าย Token จาก localStorage ไปไว้ใน <strong>Cookie แบบ httpOnly</strong> ที่ JavaScript อ่านไม่ได้ ตัวอย่างในส่วนทฤษฎี <strong>จำลอง Route Handler, Cache และ Server Action ด้วย Request, Response และ FormData มาตรฐานของเว็บ</strong> ที่ Next.js ใช้จริง จึงกดรันได้ในหน้านี้ทันที
                    </p>
                </div>
            </section>

            <div class="link-course-box">
                🔗 <strong>เชื่อมโยงกับหน่วยที่ 6 และวิชา Back-End:</strong> หน่วยนี้ใช้ Score API (Express + PostgreSQL 18 + JWT) จาก
                <a href="unit6.php">หน่วยที่ 6: การเชื่อมต่อ RESTful API, การยืนยันตัวตน และฐานข้อมูล</a> โดยไม่ต้องแก้ไขฝั่ง API เลย แนวคิด Cookie แบบ httpOnly และการตรวจสิทธิ์หลายชั้นเชื่อมโยงกับ
                <a href="<?php echo $base_dir; ?>backend/unit8.php">วิชา Back-End หน่วยที่ 8: User Authentication &amp; Security (JWT)</a>
                ก่อนเริ่มปฏิบัติการต้องเปิด Score API ไว้ที่พอร์ต <code class="inline-code">4000</code> และหน้า <code class="inline-code">/students</code> ทำงานได้ตามขั้นตอนที่ 9 ของหน่วยที่ 6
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
                        <td>1. อธิบายความแตกต่างของ CSR, SSR, SSG, ISR และ Partial Prerendering และเลือกใช้ให้เหมาะกับข้อมูลแต่ละส่วนได้<br>2. อธิบายหลักการ Dynamic Routing, ไฟล์พิเศษ (layout, loading, error, not-found) และ Status Code ของหน้าที่ใช้ Streaming ได้<br>3. อธิบายบทบาทของ Route Handlers, Server Actions, Cache และ Cookie แบบ httpOnly ในสถาปัตยกรรมฟูลสแตกได้</td>
                    </tr>
                    <tr>
                        <td><strong>ด้านทักษะ (Practice - P)</strong></td>
                        <td>1. สร้างหน้า Dynamic Route ที่อ่าน params, สร้างหน้าล่วงหน้าด้วย generateStaticParams และกำหนด Metadata ตามข้อมูลได้<br>2. สร้าง Route Handler แบบ Backend-for-Frontend และ Data Access Layer ที่ใช้ "use cache" พร้อมป้าย Cache ได้<br>3. สร้างฟอร์มที่เรียก Server Action ด้วย useActionState ตรวจข้อมูลฝั่งเซิร์ฟเวอร์ และล้าง Cache ด้วย updateTag ได้<br>4. ย้ายระบบ Login ไปใช้ Cookie แบบ httpOnly และป้องกันหน้าด้วย proxy.ts ร่วมกับการตรวจสิทธิ์ในหน้าและ Action ได้</td>
                    </tr>
                    <tr>
                        <td><strong>ด้านเจตคติ (Attitude - A)</strong></td>
                        <td>1. ตระหนักว่าข้อมูลจากผู้ใช้ทุกช่องทาง (FormData, URL, Cookie) ไว้ใจไม่ได้ และต้องตรวจสอบที่เซิร์ฟเวอร์เสมอ<br>2. คำนึงถึงประสบการณ์ของผู้ใช้ทั้งความเร็ว ความสดของข้อมูล และข้อความแจ้งเมื่อเกิดข้อผิดพลาด</td>
                    </tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 7</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-7-1">เรื่องที่ 7.1: สถาปัตยกรรมการเรนเดอร์ — CSR, SSR, SSG, ISR และ Partial Prerendering</a></li>
                    <li><a href="#topic-7-2">เรื่องที่ 7.2: Dynamic Routing — โฟลเดอร์ [id], params และ generateStaticParams</a></li>
                    <li><a href="#topic-7-3">เรื่องที่ 7.3: ไฟล์พิเศษ loading, error, not-found และ Status Code</a></li>
                    <li><a href="#topic-7-4">เรื่องที่ 7.4: Route Handlers — API ของ Next.js เองแบบ Backend-for-Frontend</a></li>
                    <li><a href="#topic-7-5">เรื่องที่ 7.5: Cache ฝั่งเซิร์ฟเวอร์ — "use cache", cacheTag, cacheLife และ updateTag</a></li>
                    <li><a href="#topic-7-6">เรื่องที่ 7.6: Server Actions และ useActionState — ฟอร์มที่เรียกฟังก์ชันบนเซิร์ฟเวอร์</a></li>
                    <li><a href="#topic-7-7">เรื่องที่ 7.7: Session ด้วย Cookie แบบ httpOnly, Data Access Layer และ proxy.ts</a></li>
                    <li><a href="#topic-7-8">เรื่องที่ 7.8: ความปลอดภัยของแอปฟูลสแตก — อย่าไว้ใจข้อมูลจากเบราว์เซอร์</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: อัปเกรดระบบคะแนนเป็นเว็บแอปฟูลสแตก พร้อมหน้ารายละเอียด หน้าแก้ไข และ Cookie Session (9 ขั้นตอน)</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#2563eb;">
                <strong>▶ วิธีใช้บทเรียนนี้: จำลองโค้ดฝั่งเซิร์ฟเวอร์ของ Next.js ในหน้าเว็บ</strong>
                <p>กล่องโค้ด <strong>TypeScript</strong> และ <strong>TSX (React)</strong> มีปุ่ม <strong style="color:#2563eb;">▶ ตรวจ Type แล้วรัน</strong> และ <strong style="color:#7c3aed;">⚡ รันแบบ tsx</strong> เหมือนหน่วยที่ 4–6 และยังมี <strong>Score API จำลอง</strong> ที่ <code class="inline-code">http://localhost:4000</code> (นักศึกษา 6 คน บัญชีครู <code class="inline-code">teacher</code> / <code class="inline-code">password123</code>) ทุกคำขอแสดงเป็นบรรทัด 🌐 สีฟ้า</p>
                <ul style="margin: 8px 0 8px 20px; line-height: 1.8;">
                    <li>Route Handler และ Server Action ของ Next.js เป็นเพียง <strong>ฟังก์ชันที่รับ <code class="inline-code">Request</code> หรือ <code class="inline-code">FormData</code></strong> ซึ่งเป็น API มาตรฐานของเว็บที่เบราว์เซอร์มีอยู่แล้ว กล่องโค้ดจึงเรียกฟังก์ชันเหล่านี้ด้วย <code class="inline-code">new Request(...)</code> หรือ <code class="inline-code">new FormData()</code> แทนการรอคำขอจริง</li>
                    <li>โมดูลของ Next.js เช่น <code class="inline-code">next/cache</code>, <code class="inline-code">next/headers</code> ใช้ในหน้านี้ไม่ได้ ตัวอย่างจึงเขียนกลไกแบบย่อให้เห็นการทำงานภายใน แล้วใช้ของจริงในปฏิบัติการ</li>
                    <li>กล่องที่เขียนว่า <strong>Output</strong> คือผลลัพธ์ที่ได้จากการรันโปรเจกต์จริงใน Docker (Next.js 16.4, React 19.3, PostgreSQL 18)</li>
                </ul>
                <p><strong>คลิกแก้ไขโค้ดได้เลย</strong> บรรทัดที่ขึ้นต้นด้วย <code class="inline-code">// ❌</code> ให้ลบ <code class="inline-code">//</code> ออกแล้วกดตรวจ Type ถ้าแก้จนสับสนให้กด <strong>↺ คืนค่าเดิม</strong></p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <!-- ===================== 7.1 ===================== -->
                <h4 class="topic-title" id="topic-7-1">เรื่องที่ 7.1: สถาปัตยกรรมการเรนเดอร์ — CSR, SSR, SSG, ISR และ Partial Prerendering</h4>
                <p>
                    "การเรนเดอร์ (Rendering)" คือการแปลงข้อมูลและคอมโพเนนต์เป็น HTML ที่ผู้ใช้เห็น คำถามสำคัญของเว็บแอปทุกตัวคือ <strong>HTML ถูกสร้างที่ไหน (เซิร์ฟเวอร์หรือเบราว์เซอร์) และเมื่อไหร่ (ตอน Build หรือตอนมีคำขอ)</strong> เพราะส่งผลโดยตรงต่อความเร็ว ความสดของข้อมูล ภาระของเซิร์ฟเวอร์ และ SEO คำตอบแบ่งได้เป็น 4 กลยุทธ์หลักดังรูปที่ 7.1
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit7-rendering.svg" alt="แผนภาพเปรียบเทียบ CSR สร้างในเบราว์เซอร์, SSR สร้างที่เซิร์ฟเวอร์ทุกคำขอ, SSG สร้างตอน Build และ ISR สร้างล่วงหน้าแล้วสร้างใหม่เป็นระยะ ด้านล่างเป็นตัวอย่างหน้า /students/3 ที่ผสม Static, Cached และ Dynamic ไว้ในหน้าเดียว (Partial Prerendering) และผลการ Build ที่แสดงสัญลักษณ์ วงกลม ครึ่งวงกลม และ f" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 7.1:</strong> กลยุทธ์การเรนเดอร์ 4 แบบ และ Partial Prerendering ที่ผสมหลายแบบไว้ในหน้าเดียว
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="13%">กลยุทธ์</th><th width="29%">ข้อดี</th><th width="29%">ข้อจำกัด</th><th>เหมาะกับ</th></tr>
                    <tr><td><strong>CSR</strong></td><td>โต้ตอบได้ลื่นไหล เซิร์ฟเวอร์เบา</td><td>เห็นหน้าว่างหรือ Loading ก่อน, SEO ไม่ดี, ต้องเปิด API ให้เบราว์เซอร์เรียกตรง</td><td>ส่วนที่ผู้ใช้กรอง ค้นหา เรียงลำดับ</td></tr>
                    <tr><td><strong>SSR</strong></td><td>ข้อมูลสดทุกคำขอ อ่าน Cookie ของผู้ใช้ได้</td><td>ทุกคำขอต้องรอเซิร์ฟเวอร์สร้าง HTML ใหม่</td><td>ข้อมูลเฉพาะบุคคล เช่น ชื่อผู้ใช้ สิทธิ์</td></tr>
                    <tr><td><strong>SSG</strong></td><td>เร็วที่สุด ส่งไฟล์สำเร็จรูปผ่าน CDN ได้</td><td>ข้อมูลเปลี่ยนต้อง Build ใหม่</td><td>หน้าเนื้อหาคงที่ เช่น /about</td></tr>
                    <tr><td><strong>ISR</strong></td><td>เร็วเท่า SSG และข้อมูลอัปเดตเองได้</td><td>อาจเห็นข้อมูลเก่าได้ชั่วขณะ (ตามเวลาที่กำหนด)</td><td>ข้อมูลสาธารณะที่เปลี่ยนไม่บ่อย เช่น หน้ารายละเอียดนักศึกษา สินค้า บทความ</td></tr>
                </table>
                <p>
                    ชื่อ SSR, SSG และ ISR มาจากยุคที่ต้องเลือกกลยุทธ์ <strong>ทั้งหน้า</strong> Next.js 16 ที่เปิด <code class="inline-code">cacheComponents</code> ไว้ (ตั้งค่าตั้งแต่หน่วยที่ 2) เลือกได้ <strong>ทีละส่วนของหน้า</strong> ด้วยกฎ 3 ข้อ: (1) ส่วนที่ไม่ใช้ข้อมูลภายนอกเป็น Static อัตโนมัติ (แบบ SSG) (2) ส่วนที่ใช้ข้อมูลภายนอกแต่ใส่ <code class="inline-code">"use cache"</code> จะถูกสร้างล่วงหน้าและอัปเดตตามเวลาหรือเมื่อสั่ง (แบบ ISR, เรื่องที่ 7.5) (3) ส่วนที่อ่านข้อมูลของคำขอ เช่น <code class="inline-code">cookies()</code> ต้องครอบด้วย <code class="inline-code">&lt;Suspense&gt;</code> และสร้างตอนมีคำขอ (แบบ SSR) ผลรวมเรียกว่า <strong>Partial Prerendering (◐)</strong>: ผู้ใช้ได้โครงหน้าที่สร้างไว้แล้วทันที ส่วนที่ต้องรอส่งตามมาใน Response เดียวกัน (Streaming) ตัวอย่างต่อไปนี้จำลองว่าผู้ใช้แต่ละกลยุทธ์เห็นคะแนนเท่าใด เมื่อครูแก้คะแนนในฐานข้อมูลระหว่างวัน:
                </p>
<div class="code-window" data-run-ts>
    <div class="code-header">
        <span class="code-lang">TypeScript</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// จำลองหน้าเว็บ 3 กลยุทธ์: ครูแก้คะแนนในฐานข้อมูล แล้วผู้ใช้เปิดหน้าเว็บในนาทีต่าง ๆ
type Strategy = "SSG" | "SSR" | "ISR";
const db = { score: 47 };
let clock = 0; // นาทีที่ผ่านไปหลัง Build

function makePage(strategy: Strategy, revalidateMinutes = 1) {
  let html = `คะแนน ${db.score}`; // ทุกแบบยกเว้น SSR สร้าง HTML ไว้ตอน Build (นาทีที่ 0)
  let builtAt = 0;
  return function request(): string {
    if (strategy === "SSR") return `คะแนน ${db.score}`; // สร้างใหม่ทุกคำขอ
    if (strategy === "ISR" &amp;&amp; clock - builtAt &gt;= revalidateMinutes) {
      const stale = html; // ครบเวลาแล้ว: ส่งของเดิมไปก่อน แล้วสร้างใหม่เบื้องหลัง
      html = `คะแนน ${db.score}`;
      builtAt = clock;
      return `${stale} (เก่า: กำลังสร้างใหม่เบื้องหลัง)`;
    }
    return html; // SSG และ ISR ที่ยังไม่ครบเวลา: ส่ง HTML ที่สร้างไว้
  };
}

const pages = { SSG: makePage("SSG"), SSR: makePage("SSR"), ISR: makePage("ISR") };

function visit(minute: number) {
  clock = minute;
  console.log(`นาทีที่ ${minute}`);
  for (const [name, page] of Object.entries(pages)) console.log(`   ${name} → ${page()}`);
}

visit(0);
db.score = 49;
console.log("✏️ ครูแก้คะแนนในฐานข้อมูลเป็น 49");
visit(0.5);
visit(2);
visit(2.1);</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) สังเกตว่า SSG ไม่เคยเห็น 49 เลยจนกว่าจะ Build ใหม่ ส่วน ISR ผู้ใช้คนแรกหลังครบเวลายังได้ของเก่า แต่คนถัดไปได้ของใหม่ (2) เปลี่ยน <code class="inline-code">makePage("ISR")</code> เป็น <code class="inline-code">makePage("ISR", 5)</code> แล้วรันใหม่ (3) ลองคิดว่าหน้าในโปรเจกต์ของตนเอง เช่น /about, /students, ชื่อผู้ใช้ใน Navbar ควรเป็นแบบใด</div>
                <p>หลัง <code class="inline-code">npm run build</code> Next.js จะสรุปผลด้วยสัญลักษณ์ ○ (Static), ◐ (Partial Prerender) และ ƒ (Dynamic) ผลจริงจากปฏิบัติการหน่วยนี้แสดงว่าหน้ารายละเอียดของนักศึกษาที่มีอยู่ 7 คนถูกสร้างล่วงหน้าไว้ทั้งหมด:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ตัดเฉพาะตาราง Route)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Route (app)
┌ ◐ /
├ ◐ /_not-found
├ ◐ /about
├ ○ /api/hello
├ ƒ /api/students
├ ƒ /api/students/[id]
├ ◐ /contact
├ ◐ /login
├ ◐ /progress
├ ◐ /services
├ ◐ /students
├   /students/[id]
│ ├ ◐ /students/[id]
│ ├ ◐ /students/1
│ ├ ◐ /students/2
│ └ ◐ [+5 more paths]
└   /students/[id]/edit
  └ ◐ /students/[id]/edit

ƒ Proxy (Middleware)

○  (Static)             prerendered as static content
◐  (Partial Prerender)  prerendered as static HTML with dynamic server-streamed content
ƒ  (Dynamic)            server-rendered on demand</pre>
</div>
                <p>สังเกตว่าแทบทุกหน้า รวมถึง <code class="inline-code">/about</code> เป็น ◐ ไม่ใช่ ○ เพราะ Navbar ใน layout.tsx แสดงชื่อผู้ใช้ที่อ่านจาก Cookie (เรื่องที่ 7.7) ส่วนนั้นจึงเป็น Dynamic ขณะที่เนื้อหาที่เหลือของหน้ายังสร้างไว้ตอน Build ตามปกติ มีเพียง <code class="inline-code">/api/hello</code> ที่ไม่มีส่วน Dynamic เลยจึงเป็น ○ และ Route Handler ที่อ่าน <code class="inline-code">request</code> เป็น ƒ</p>
                <p class="read-more">📚 อ่านเพิ่มเติม (เอกสารทางการ): <a href="https://nextjs.org/docs/app/getting-started/server-and-client-components" target="_blank" rel="noopener">Next.js — Server and Client Components</a> · <a href="https://nextjs.org/docs/app/getting-started/cache-components" target="_blank" rel="noopener">Cache Components</a> · <a href="https://developer.mozilla.org/en-US/docs/Glossary/SSR" target="_blank" rel="noopener">MDN — Server-side rendering (SSR)</a></p>

                <!-- ===================== 7.2 ===================== -->
                <h4 class="topic-title" id="topic-7-2">เรื่องที่ 7.2: Dynamic Routing — โฟลเดอร์ [id], params และ generateStaticParams</h4>
                <p>
                    App Router ของ Next.js ใช้ <strong>โครงสร้างโฟลเดอร์เป็นเส้นทาง (File-system Routing)</strong>: โฟลเดอร์ <code class="inline-code">app/students/</code> ที่มี <code class="inline-code">page.tsx</code> กลายเป็น URL <code class="inline-code">/students</code> แต่หน้ารายละเอียดของนักศึกษาแต่ละคนจะสร้างโฟลเดอร์ทีละคนไม่ได้ จึงใช้ <strong>Dynamic Segment</strong>: ตั้งชื่อโฟลเดอร์ในวงเล็บเหลี่ยม เช่น <code class="inline-code">[id]</code> แปลว่า "ค่าใดก็ได้ในตำแหน่งนี้ของ URL" แล้ว Next.js ส่งค่านั้นให้หน้าเว็บทาง <code class="inline-code">params</code> ดังรูปที่ 7.2
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit7-routing.svg" alt="แผนภาพโครงสร้างโฟลเดอร์ app ทางซ้าย ได้แก่ students/page.tsx, students/[id]/page.tsx พร้อม loading error not-found, students/[id]/edit/page.tsx, api/students/route.ts และ api/students/[id]/route.ts โยงลูกศรไปยัง URL ทางขวา เช่น /students/3 ได้ params id เท่ากับ 3 และด้านล่างขวาแสดงลำดับการซ้อนของ Layout, ErrorBoundary, Suspense และ Page" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 7.2:</strong> โครงสร้างโฟลเดอร์ของปฏิบัติการหน่วยนี้ และ URL ที่ได้จากแต่ละไฟล์
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="30%">ชื่อโฟลเดอร์</th><th width="32%">ตัวอย่าง URL</th><th>params ที่ได้</th></tr>
                    <tr><td><code class="inline-code">app/students/[id]</code></td><td><code class="inline-code">/students/3</code></td><td><code class="inline-code">{ id: "3" }</code> (ข้อความเสมอ ไม่ใช่ตัวเลข)</td></tr>
                    <tr><td><code class="inline-code">app/docs/[...slug]</code></td><td><code class="inline-code">/docs/next/routing</code></td><td><code class="inline-code">{ slug: ["next", "routing"] }</code> (Catch-all ต้องมีอย่างน้อย 1 ส่วน)</td></tr>
                    <tr><td><code class="inline-code">app/shop/[[...slug]]</code></td><td><code class="inline-code">/shop</code> หรือ <code class="inline-code">/shop/a/b</code></td><td><code class="inline-code">{}</code> หรือ <code class="inline-code">{ slug: ["a", "b"] }</code> (Optional Catch-all)</td></tr>
                </table>
                <p>ตัวอย่างนี้จำลองการจับคู่ URL กับโฟลเดอร์ที่ Next.js ทำให้ในทุกคำขอ:</p>
<div class="code-window" data-run-ts>
    <div class="code-header">
        <span class="code-lang">TypeScript</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>type Params = Record&lt;string, string | string[]&gt;;

// จับคู่รูปแบบโฟลเดอร์ เช่น "/students/[id]/edit" กับ URL จริง แล้วดึงค่า params
function matchRoute(pattern: string, pathname: string): Params | null {
  const pSegs = pattern.split("/").filter(Boolean);
  const uSegs = pathname.split("/").filter(Boolean).map(decodeURIComponent);
  const params: Params = {};
  for (let i = 0; i &lt; pSegs.length; i++) {
    const seg = pSegs[i];
    if (i &gt;= uSegs.length) return null; // URL สั้นกว่ารูปแบบ
    const catchAll = seg.match(/^\[\.\.\.(\w+)\]$/); // [...slug] = รับทุกส่วนที่เหลือ
    if (catchAll) {
      params[catchAll[1]] = uSegs.slice(i);
      return params;
    }
    const dynamic = seg.match(/^\[(\w+)\]$/); // [id] = รับ 1 ส่วน เป็นข้อความ
    if (dynamic) params[dynamic[1]] = uSegs[i];
    else if (seg !== uSegs[i]) return null; // ส่วนที่เป็นชื่อคงที่ต้องตรงกันทุกตัวอักษร
  }
  return pSegs.length === uSegs.length ? params : null;
}

const routes = ["/students", "/students/[id]", "/students/[id]/edit", "/docs/[...slug]"];
const urls = ["/students", "/students/3", "/students/abc", "/students/3/edit", "/students/3/grades", "/docs/next/routing/dynamic"];

for (const url of urls) {
  const hit = routes.map((r) =&gt; ({ r, params: matchRoute(r, url) })).find((x) =&gt; x.params !== null);
  console.log(url.padEnd(28), hit ? `→ ${hit.r}   params = ${JSON.stringify(hit.params)}` : "→ 404 ไม่พบหน้า");
}</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) สังเกตว่า <code class="inline-code">/students/abc</code> ก็ตรงกับ <code class="inline-code">[id]</code> เพราะ Next.js ไม่รู้ว่า id ต้องเป็นตัวเลข หน้าเว็บต้องตรวจเอง (2) เพิ่ม <code class="inline-code">"/students/[id]/grades"</code> ใน routes แล้วรันใหม่ (3) เพิ่ม URL <code class="inline-code">"/docs"</code> แล้วดูว่าทำไม Catch-all ไม่รับ</div>
                <p>
                    ตั้งแต่ Next.js 15 เป็นต้นมา <code class="inline-code">params</code> และ <code class="inline-code">searchParams</code> ที่ส่งให้ page.tsx เป็น <strong>Promise</strong> ต้อง <code class="inline-code">await</code> ก่อนใช้ (ทำให้ Next.js เริ่มส่งส่วนอื่นของหน้าได้ก่อนรู้ค่าใน URL) ในโปรเจกต์จริงใช้ Type <code class="inline-code">PageProps&lt;"/students/[id]"&gt;</code> ที่ Next.js สร้างให้อัตโนมัติจากชื่อโฟลเดอร์ ซึ่งมีรูปร่างแบบเดียวกับ <code class="inline-code">StudentPageProps</code> ในตัวอย่างนี้:
                </p>
<div class="code-window" data-run-ts data-mock-api>
    <div class="code-header">
        <span class="code-lang">TypeScript</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// รูปร่างของ props ที่ Next.js ส่งให้ app/students/[id]/page.tsx
interface StudentPageProps {
  params: Promise&lt;{ id: string }&gt;;
  searchParams: Promise&lt;Record&lt;string, string | string[] | undefined&gt;&gt;;
}

async function StudentDetailPage({ params, searchParams }: StudentPageProps): Promise&lt;string&gt; {
  const { id } = await params; // ✅ รอให้ได้ค่าก่อน
  const { tab = "summary" } = await searchParams;
  // ❌ const { id: wrongId } = params;

  const studentId = Number(id); // ค่าจาก URL เป็นข้อความเสมอ
  if (!Number.isInteger(studentId) || studentId &lt; 1) return "notFound() → หน้า 404";
  const res = await fetch(`http://localhost:4000/api/students/${studentId}`);
  if (res.status === 404) return "notFound() → หน้า 404";
  const s: { name: string; score: number } = await res.json();
  return `&lt;h1&gt;${s.name}&lt;/h1&gt; คะแนน ${s.score} (แท็บ ${tab})`;
}

// จำลองสิ่งที่ Next.js ทำเมื่อมีผู้เปิด /students/2?tab=grade
console.log(await StudentDetailPage({ params: Promise.resolve({ id: "2" }), searchParams: Promise.resolve({ tab: "grade" }) }));
console.log(await StudentDetailPage({ params: Promise.resolve({ id: "abc" }), searchParams: Promise.resolve({}) }));
console.log(await StudentDetailPage({ params: Promise.resolve({ id: "99" }), searchParams: Promise.resolve({}) }));</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> ลบ <code class="inline-code">//</code> หน้าบรรทัด ❌ แล้วกดตรวจ Type จะพบ <code class="inline-code">Property 'id' does not exist on type 'Promise&lt;{ id: string; }&gt;'.</code> ซึ่งเป็นข้อความเดียวกับที่ <code class="inline-code">npx tsc</code> แจ้งในโปรเจกต์จริงเมื่อลืม await (สังเกตว่า "abc" ไม่ได้เรียก API เลย เพราะตรวจรูปแบบก่อน)</div>
                <p>
                    หน้า Dynamic Route มีฟังก์ชันเสริม 2 ตัวที่ export จาก page.tsx ได้: <code class="inline-code">generateStaticParams()</code> คืนรายการ params ที่ต้องการให้ <strong>สร้างล่วงหน้าตอน Build</strong> (ในปฏิบัติการคืนรหัสนักศึกษาทุกคน ผลคือ <code class="inline-code">/students/1</code> ถึง <code class="inline-code">/students/7</code> ใน Output ของเรื่องที่ 7.1) ส่วนรหัสที่ไม่อยู่ในรายการ เช่นนักศึกษาที่เพิ่มทีหลัง จะถูกสร้างเมื่อมีผู้เปิดครั้งแรก และ <code class="inline-code">generateMetadata()</code> กำหนดชื่อแท็บตามข้อมูล เช่น "สมหญิง รักเรียน | ระบบคะแนน" ทั้งสองฟังก์ชันและตัวหน้าเรียก <code class="inline-code">getStudent()</code> ซ้ำกันได้โดยไม่เรียก API ซ้ำ เพราะผลถูกเก็บใน Cache (เรื่องที่ 7.5)
                </p>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://nextjs.org/docs/app/api-reference/file-conventions/dynamic-routes" target="_blank" rel="noopener">Next.js — Dynamic Route Segments</a> · <a href="https://nextjs.org/docs/app/api-reference/functions/generate-static-params" target="_blank" rel="noopener">generateStaticParams</a> · <a href="https://nextjs.org/docs/app/api-reference/functions/generate-metadata" target="_blank" rel="noopener">generateMetadata</a></p>

                <!-- ===================== 7.3 ===================== -->
                <h4 class="topic-title" id="topic-7-3">เรื่องที่ 7.3: ไฟล์พิเศษ loading, error, not-found และ Status Code</h4>
                <p>
                    นอกจาก <code class="inline-code">page.tsx</code> และ <code class="inline-code">layout.tsx</code> แล้ว โฟลเดอร์ใน app/ ยังมี <strong>ไฟล์พิเศษ (File Conventions)</strong> ที่ Next.js นำไปประกอบรอบหน้าเว็บให้อัตโนมัติ (มุมขวาล่างของรูปที่ 7.2) ทำให้จัดการสถานะต่าง ๆ ได้โดยไม่ต้องเขียน if ซ้ำในทุกหน้า
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="20%">ไฟล์</th><th width="40%">แสดงเมื่อ</th><th>เทียบกับ React</th></tr>
                    <tr><td><code class="inline-code">loading.tsx</code></td><td>หน้ากำลังรอข้อมูล (แสดงทันที เช่น โครงร่างสีเทา)</td><td><code class="inline-code">&lt;Suspense fallback={&lt;Loading /&gt;}&gt;</code></td></tr>
                    <tr><td><code class="inline-code">error.tsx</code></td><td>เกิด Error ระหว่างสร้างหน้า เช่น API ล่ม (ต้องเป็น Client Component มีปุ่มลองใหม่)</td><td>Error Boundary</td></tr>
                    <tr><td><code class="inline-code">not-found.tsx</code></td><td>หน้าเรียก <code class="inline-code">notFound()</code> เช่น ไม่พบนักศึกษา</td><td>Error พิเศษที่ Error Boundary ของ Next.js จับ</td></tr>
                </table>
                <p>ตัวอย่าง React นี้ประกอบกลไกเดียวกันด้วยมือ: <code class="inline-code">use()</code> รอ Promise ของข้อมูล, <code class="inline-code">Suspense</code> แสดง Loading ระหว่างรอ และ Error Boundary แยกกรณี "ไม่พบ" กับ "ระบบล่ม" ลองกดปุ่มแต่ละ URL:</p>
<div class="code-window" data-run-ts="react" data-mock-api>
    <div class="code-header">
        <span class="code-lang">TSX (React)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import { Component, Suspense, use, useState, type ReactNode } from "react";

interface Student { id: number; name: string; score: number }
class NotFoundError extends Error {}

// use() ต้องได้ Promise ตัวเดิมทุกครั้งที่ Render จึงเก็บไว้ใน Map
const cache = new Map&lt;string, Promise&lt;Student&gt;&gt;();
function loadStudent(id: string): Promise&lt;Student&gt; {
  if (!cache.has(id)) {
    const port = id === "พัง" ? 3999 : 4000; // พอร์ตที่ไม่มีเซิร์ฟเวอร์ = จำลอง API ล่ม
    cache.set(id, fetch(`http://localhost:${port}/api/students/${id}`).then(async (res) =&gt; {
      if (res.status === 404) throw new NotFoundError(id); // เหมือนเรียก notFound()
      return res.json();
    }));
  }
  return cache.get(id)!;
}

// page.tsx
function StudentPage({ id }: { id: string }) {
  const s = use(loadStudent(id)); // ระหว่างรอ React แสดง fallback ของ Suspense ที่ใกล้ที่สุด
  return &lt;p&gt;👤 &lt;b&gt;{s.name}&lt;/b&gt; ได้ {s.score} คะแนน&lt;/p&gt;;
}
// loading.tsx
function Loading() {
  return &lt;p style={{ color: "#64748b" }}&gt;⏳ กำลังโหลดข้อมูลนักศึกษา...&lt;/p&gt;;
}
// not-found.tsx
function NotFound() {
  return &lt;p&gt;🔍 ไม่พบนักศึกษาที่ต้องการ&lt;/p&gt;;
}

// error.tsx = Error Boundary (ใน React ล้วนต้องเขียนเป็น class ส่วน Next.js สร้างให้จากไฟล์ error.tsx)
class ErrorBoundary extends Component&lt;{ children: ReactNode; onReset: () =&gt; void }, { error: Error | null }&gt; {
  state = { error: null as Error | null };
  static getDerivedStateFromError(error: Error) {
    return { error };
  }
  render() {
    const { error } = this.state;
    if (error instanceof NotFoundError) return &lt;NotFound /&gt;;
    if (error) {
      return (
        &lt;p&gt;
          ⚠️ โหลดข้อมูลไม่สำเร็จ ({error.message}){" "}
          &lt;button onClick={this.props.onReset}&gt;ลองใหม่อีกครั้ง&lt;/button&gt;
        &lt;/p&gt;
      );
    }
    return this.props.children;
  }
}

export default function App() {
  const [id, setId] = useState("2");
  const [attempt, setAttempt] = useState(0);
  const retry = () =&gt; {
    cache.delete(id); // ลบ Promise ที่ล้มเหลวทิ้ง แล้วสร้าง Boundary ใหม่ด้วย key
    setAttempt((n) =&gt; n + 1);
  };
  return (
    &lt;div&gt;
      {["2", "5", "99", "พัง"].map((x) =&gt; (
        &lt;button key={x} onClick={() =&gt; setId(x)} disabled={x === id} style={{ marginRight: 6 }}&gt;
          /students/{x}
        &lt;/button&gt;
      ))}
      &lt;hr /&gt;
      &lt;ErrorBoundary key={`${id}-${attempt}`} onReset={retry}&gt;
        &lt;Suspense fallback={&lt;Loading /&gt;}&gt;
          &lt;StudentPage id={id} /&gt;
        &lt;/Suspense&gt;
      &lt;/ErrorBoundary&gt;
    &lt;/div&gt;
  );
}</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) กด /students/5 สังเกต Loading 0.3 วินาทีก่อนข้อมูลขึ้น (2) กด /students/99 ได้หน้า "ไม่พบ" (3) กด /students/พัง ได้ข้อความ Error พร้อมปุ่มลองใหม่ (บรรทัด ❌ ใน Console คือ React รายงาน Error ที่ Boundary จับได้ เหมือนที่เห็นใน Console ของโหมดพัฒนา) (4) ย้าย <code class="inline-code">&lt;Suspense&gt;</code> ไปครอบ <code class="inline-code">&lt;ErrorBoundary&gt;</code> แทน แล้วสังเกตว่ายังทำงานได้เหมือนเดิมหรือไม่</div>
                <p>
                    <strong>เรื่อง Status Code ที่ต้องรู้:</strong> หน้าที่มี loading.tsx หรือ Suspense จะ <strong>ส่ง Header พร้อมสถานะ 200 ทันที</strong> แล้วจึง Stream เนื้อหาตามมา ถ้าภายหลังพบว่าไม่มีข้อมูลและเรียก <code class="inline-code">notFound()</code> สถานะ 200 ถูกส่งไปแล้ว Next.js จึงแสดงหน้า not-found พร้อมใส่ <code class="inline-code">&lt;meta name="robots" content="noindex"&gt;</code> เพื่อบอก Search Engine ไม่ให้เก็บหน้านี้แทน ผลจริงจากปฏิบัติการ: <code class="inline-code">/students/999</code> ตอบ 200 พร้อม noindex ขณะที่ Route Handler <code class="inline-code">/api/students/999</code> ที่ไม่ใช้ Streaming ตอบ 404 ตรงตามจริง
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 760px;">
                            <img src="img/unit7-notfound.png" alt="ภาพหน้าจอหน้า /students/999 แสดงไอคอนแว่นขยาย ข้อความไม่พบนักศึกษาที่ต้องการ อาจพิมพ์รหัสผิด หรือข้อมูลถูกลบไปแล้ว และลิงก์กลับไปหน้ารายชื่อ" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 7.3:</strong> หน้า <code>not-found.tsx</code> ของโฟลเดอร์ <code>[id]</code> เมื่อเปิด <code>/students/999</code> (Navbar และ Footer ยังอยู่เพราะมาจาก layout.tsx)
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพหน้าจอจากการรันโค้ดตัวอย่างจริง</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://nextjs.org/docs/app/api-reference/file-conventions/loading" target="_blank" rel="noopener">Next.js — loading.js</a> · <a href="https://nextjs.org/docs/app/api-reference/file-conventions/error" target="_blank" rel="noopener">error.js</a> · <a href="https://nextjs.org/docs/app/api-reference/functions/not-found" target="_blank" rel="noopener">notFound</a> · <a href="https://react.dev/reference/react/use" target="_blank" rel="noopener">React — use</a></p>

                <!-- ===================== 7.4 ===================== -->
                <h4 class="topic-title" id="topic-7-4">เรื่องที่ 7.4: Route Handlers — API ของ Next.js เองแบบ Backend-for-Frontend</h4>
                <p>
                    ไฟล์ <code class="inline-code">route.ts</code> ในโฟลเดอร์ใต้ app/ คือ <strong>Route Handler</strong>: API ที่ทำงานบนเซิร์ฟเวอร์ Next.js โดย export ฟังก์ชันตามชื่อ HTTP Method (<code class="inline-code">GET</code>, <code class="inline-code">POST</code>, <code class="inline-code">PUT</code>, <code class="inline-code">PATCH</code>, <code class="inline-code">DELETE</code>) ที่รับ <code class="inline-code">Request</code> และคืน <code class="inline-code">Response</code> มาตรฐานของเว็บ (Method ที่ไม่ได้ export ได้ 405 อัตโนมัติ) โฟลเดอร์เดียวกันจะมีทั้ง page.tsx และ route.ts ไม่ได้ จึงนิยมรวม API ไว้ใต้ <code class="inline-code">app/api/</code>
                </p>
                <p>
                    รูปแบบที่ใช้ในหน่วยนี้เรียกว่า <strong>Backend-for-Frontend (BFF)</strong>: Route Handler เป็นตัวกลางระหว่างหน้าเว็บกับ Score API ข้อดีคือ (1) เบราว์เซอร์เรียก <code class="inline-code">/api/students</code> ที่ Origin เดียวกับหน้าเว็บ ไม่ต้องตั้งค่า CORS และไม่รู้ที่อยู่ของ Score API (2) ปรับรูปร่างข้อมูลให้ตรงกับหน้าจอ เช่น กรอง เพิ่มฟิลด์ที่คำนวณแล้ว ตัดฟิลด์ที่ไม่ควรเปิดเผย (3) ซ่อนรายละเอียดภายในเมื่อเกิด Error ตัวอย่างนี้เรียก Route Handler ด้วย <code class="inline-code">new Request()</code> แบบเดียวกับที่ Next.js ทำเมื่อมีคำขอเข้ามา:
                </p>
<div class="code-window" data-run-ts data-mock-api>
    <div class="code-header">
        <span class="code-lang">TypeScript</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// จำลอง app/api/students/route.ts และ app/api/students/[id]/route.ts
const SCORE_API = "http://localhost:4000"; // โปรเจกต์จริงอ่านจาก process.env.API_URL_SERVER

interface Student { id: number; name: string; score: number }

// GET /api/students?q=...
async function GET(request: Request): Promise&lt;Response&gt; {
  const q = new URL(request.url).searchParams.get("q")?.trim() ?? "";
  try {
    const res = await fetch(`${SCORE_API}/api/students`); // เซิร์ฟเวอร์ Next.js → Score API
    if (!res.ok) throw new Error(`Score API ตอบ ${res.status}`);
    const students: Student[] = await res.json();
    const result = q ? students.filter((s) =&gt; s.name.includes(q)) : students;
    return Response.json(result.map((s) =&gt; ({ ...s, passed: s.score &gt;= 50 }))); // เพิ่มฟิลด์ที่หน้าเว็บใช้
  } catch (err) {
    console.log("   (Log ฝั่งเซิร์ฟเวอร์เท่านั้น:", String(err), ")");
    return Response.json({ message: "ระบบคะแนนไม่พร้อมใช้งานชั่วคราว" }, { status: 502 });
  }
}

// GET /api/students/:id : Next.js ส่ง params มาใน Argument ตัวที่ 2 (เป็น Promise เหมือน page.tsx)
async function GET_ONE(_request: Request, ctx: { params: Promise&lt;{ id: string }&gt; }): Promise&lt;Response&gt; {
  const { id } = await ctx.params;
  const studentId = Number(id);
  if (!Number.isInteger(studentId) || studentId &lt; 1) {
    return Response.json({ message: "รหัสนักศึกษาต้องเป็นจำนวนเต็มบวก" }, { status: 400 });
  }
  const res = await fetch(`${SCORE_API}/api/students/${studentId}`);
  return Response.json(await res.json(), { status: res.status });
}

// จำลองเบราว์เซอร์เรียก http://localhost:3000/api/students?q=สม
const r1 = await GET(new Request("http://localhost:3000/api/students?q=สม"));
console.log("Next.js ตอบ:", r1.status, r1.headers.get("content-type"));
console.table(await r1.json());

for (const id of ["2", "abc"]) {
  const r = await GET_ONE(new Request(`http://localhost:3000/api/students/${id}`), { params: Promise.resolve({ id }) });
  console.log(`/api/students/${id} →`, r.status, await r.json());
}</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) สังเกตบรรทัด 🌐: เบราว์เซอร์เรียก <code class="inline-code">:3000</code> แต่คำขอที่ไปถึง Score API มาจาก Route Handler (2) เปลี่ยน <code class="inline-code">SCORE_API</code> เป็นพอร์ต <code class="inline-code">3999</code> จะได้ 502 พร้อมข้อความกลาง ๆ ส่วนสาเหตุจริงอยู่ใน Log ฝั่งเซิร์ฟเวอร์ (3) ใช้ <code class="inline-code">Response.json(data, &#123; status: 201 &#125;)</code> กำหนด Status เองได้</div>
                <p>ผลจริงจาก Route Handler ในปฏิบัติการ (ทดสอบด้วย <code class="inline-code">curl.exe</code> ใน PowerShell):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>PS&gt; curl.exe -i http://localhost:3000/api/students/2
HTTP/1.1 200 OK
content-type: application/json

{"id":2,"name":"สมหญิง รักเรียน","score":92}

PS&gt; curl.exe -i http://localhost:3000/api/students/999
HTTP/1.1 404 Not Found
content-type: application/json

{"message":"ไม่พบนักศึกษารหัส 999"}

PS&gt; curl.exe -i http://localhost:3000/api/students/abc
HTTP/1.1 400 Bad Request
content-type: application/json

{"message":"รหัสนักศึกษาต้องเป็นจำนวนเต็มบวก"}</pre>
</div>
                <p>
                    <strong>Route Handler หรือ Server Action?</strong> ทั้งสองทำงานบนเซิร์ฟเวอร์ ใช้ Route Handler เมื่อต้องการ <strong>URL ที่ภายนอกเรียกได้</strong> เช่น ข้อมูลสำหรับ fetch ใน Client Component, Webhook จากระบบอื่น, แอปมือถือ ส่วน <strong>การเปลี่ยนข้อมูลจากฟอร์มหรือปุ่มในเว็บของเราเอง</strong> ใช้ Server Action (เรื่องที่ 7.6) ซึ่งเขียนง่ายกว่าและได้การ Render หน้าใหม่ในคำตอบเดียวกัน
                </p>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://nextjs.org/docs/app/getting-started/route-handlers" target="_blank" rel="noopener">Next.js — Route Handlers</a> · <a href="https://nextjs.org/docs/app/guides/backend-for-frontend" target="_blank" rel="noopener">Backend for Frontend</a> · <a href="https://developer.mozilla.org/en-US/docs/Web/API/Response/json_static" target="_blank" rel="noopener">MDN — Response.json()</a></p>

                <!-- ===================== 7.5 ===================== -->
                <h4 class="topic-title" id="topic-7-5">เรื่องที่ 7.5: Cache ฝั่งเซิร์ฟเวอร์ — "use cache", cacheTag, cacheLife และ updateTag</h4>
                <p>
                    ถ้าทุกคนที่เปิด /students/3 ทำให้ Next.js เรียก Score API ทุกครั้ง เว็บจะช้าและฐานข้อมูลทำงานหนักโดยไม่จำเป็น เพราะคะแนนไม่ได้เปลี่ยนทุกวินาที Next.js 16 ให้ใส่ <strong><code class="inline-code">"use cache"</code></strong> ไว้บรรทัดแรกของฟังก์ชัน async (หรือคอมโพเนนต์) เพื่อ <strong>จำผลลัพธ์ไว้บนเซิร์ฟเวอร์</strong> โดยใช้ Argument เป็นกุญแจ เช่น <code class="inline-code">getStudent(3)</code> กับ <code class="inline-code">getStudent(5)</code> เก็บแยกกัน และควบคุมด้วย 2 ฟังก์ชันจาก <code class="inline-code">next/cache</code>
                </p>
                <ul style="margin: 10px 0 10px 20px; line-height: 1.9;">
                    <li><code class="inline-code">cacheLife("minutes")</code> กำหนดอายุ: ข้อมูลอายุไม่ถึง <strong>revalidate</strong> ใช้ได้เลย, เกินแล้วแต่ยังไม่ถึง <strong>expire</strong> ส่งของเก่าไปก่อนแล้วโหลดใหม่เบื้องหลัง (Stale-While-Revalidate ซึ่งก็คือ ISR), เกิน expire ต้องรอโหลดใหม่</li>
                    <li><code class="inline-code">cacheTag("students", "student-3")</code> ติดป้ายเพื่อสั่งล้างภายหลังด้วย <code class="inline-code">updateTag("students")</code> (ใน Server Action: ล้างทันที คำขอถัดไปได้ข้อมูลใหม่แน่นอน) หรือ <code class="inline-code">revalidateTag("students", "max")</code> (ใน Server Action หรือ Route Handler: ทำเครื่องหมายว่าเก่า แล้วโหลดใหม่เบื้องหลัง)</li>
                </ul>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="22%">cacheLife</th><th width="17%">stale (เบราว์เซอร์)</th><th width="17%">revalidate</th><th width="17%">expire</th><th>เหมาะกับ</th></tr>
                    <tr><td><code class="inline-code">"seconds"</code></td><td>30 วินาที</td><td>1 วินาที</td><td>1 นาที</td><td>ข้อมูลเกือบเรียลไทม์</td></tr>
                    <tr><td><code class="inline-code">"minutes"</code></td><td>5 นาที</td><td>1 นาที</td><td>1 ชั่วโมง</td><td>ข้อมูลที่เปลี่ยนบ่อย (ใช้ในปฏิบัติการ)</td></tr>
                    <tr><td><code class="inline-code">"hours"</code></td><td>5 นาที</td><td>1 ชั่วโมง</td><td>1 วัน</td><td>เปลี่ยนหลายครั้งต่อวัน</td></tr>
                    <tr><td><code class="inline-code">"days"</code> / <code class="inline-code">"weeks"</code> / <code class="inline-code">"max"</code></td><td>5 นาที</td><td>1 วัน / 1 สัปดาห์ / 30 วัน</td><td>1 สัปดาห์ / 30 วัน / 1 ปี</td><td>ข้อมูลที่แทบไม่เปลี่ยน</td></tr>
                </table>
                <p>ตัวอย่างนี้เขียนกลไก Cache แบบย่อด้วยนาฬิกาจำลอง (ไม่ต้องรอจริง 1 นาที) ทำงานกับ Score API จำลอง เพื่อให้เห็นลำดับ HIT, STALE และ MISS ชัดเจน:</p>
<div class="code-window" data-run-ts data-mock-api>
    <div class="code-header">
        <span class="code-lang">TypeScript</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// กลไกย่อของ "use cache" + cacheTag + cacheLife("minutes") + updateTag
let now = 0; // วินาที (นาฬิกาจำลอง)
const life = { revalidate: 60, expire: 3600 };

interface Entry { value: unknown; tags: string[]; createdAt: number; refreshing?: Promise&lt;void&gt; }
const store = new Map&lt;string, Entry&gt;();

function cached&lt;A extends unknown[], R&gt;(name: string, tagsOf: (...args: A) =&gt; string[], fn: (...args: A) =&gt; Promise&lt;R&gt;) {
  return async (...args: A): Promise&lt;R&gt; =&gt; {
    const key = name + JSON.stringify(args); // Argument เป็นส่วนหนึ่งของกุญแจ
    const hit = store.get(key);
    const age = hit ? now - hit.createdAt : Infinity;
    if (hit &amp;&amp; age &lt; life.revalidate) {
      console.log(`   [cache] HIT ${key} (อายุ ${age} วินาที)`);
      return hit.value as R;
    }
    if (hit &amp;&amp; age &lt; life.expire) {
      console.log(`   [cache] STALE ${key} → ส่งค่าเก่าไปก่อน แล้วโหลดใหม่เบื้องหลัง`);
      hit.refreshing ??= fn(...args).then((v) =&gt; void store.set(key, { value: v, tags: hit.tags, createdAt: now }));
      return hit.value as R;
    }
    console.log(`   [cache] MISS ${key} → เรียก API`);
    const value = await fn(...args);
    store.set(key, { value, tags: tagsOf(...args), createdAt: now });
    return value;
  };
}

function updateTag(tag: string) {
  for (const [key, e] of store) if (e.tags.includes(tag)) store.delete(key);
  console.log(`   [cache] updateTag("${tag}") → ลบทุกรายการที่ติดป้ายนี้ทันที`);
}

const API = "http://localhost:4000";
interface Student { id: number; name: string; score: number }
const getStudent = cached("getStudent", (id: number) =&gt; ["students", `student-${id}`],
  async (id: number): Promise&lt;Student&gt; =&gt; (await fetch(`${API}/api/students/${id}`)).json());

// เตรียม Token ไว้แก้คะแนนที่ Score API
const login = await fetch(`${API}/api/login`, { method: "POST", headers: { "Content-Type": "application/json" }, body: JSON.stringify({ username: "teacher", password: "password123" }) });
const { token } = await login.json();
const setScore = (score: number) =&gt; fetch(`${API}/api/students/3`, { method: "PUT", headers: { "Content-Type": "application/json", Authorization: `Bearer ${token}` }, body: JSON.stringify({ name: "สมศักดิ์ ตั้งใจ", score }) });

async function visit(t: number) {
  now = t;
  const s = await getStudent(3);
  console.log(`วินาทีที่ ${t}: หน้าเว็บแสดงคะแนน ${s.score}`);
}

await visit(0);
await setScore(49);
console.log("✏️ แก้คะแนนเป็น 49 ที่ Score API โดยตรง (ไม่มีใครล้าง Cache)");
await visit(30);
await visit(65);
await new Promise((r) =&gt; setTimeout(r, 400)); // รอให้การโหลดเบื้องหลังเสร็จ
await visit(66);
await setScore(52);
updateTag("students");
console.log("✏️ แก้คะแนนเป็น 52 ผ่าน Server Action ที่เรียก updateTag");
await visit(70);</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) ลบบรรทัด <code class="inline-code">updateTag("students");</code> แล้วรันใหม่ วินาทีที่ 70 จะยังเห็น 49 (2) เปลี่ยน <code class="inline-code">revalidate: 60</code> เป็น <code class="inline-code">10</code> แล้วสังเกตว่าวินาทีที่ 30 เปลี่ยนจาก HIT เป็น STALE (3) เพิ่ม <code class="inline-code">await getStudent(5);</code> แล้วดูว่ากุญแจแยกกัน</div>
                <p>ผลจริงจากปฏิบัติการ: แก้คะแนนที่ Score API โดยตรง (ข้าม Next.js) แล้วเรียก Route Handler ซ้ำ Next.js ยังส่งค่าเดิมจนครบ 1 นาที คำขอแรกหลังครบเวลาได้ของเก่าและเริ่มโหลดใหม่ คำขอถัดไปจึงได้ 49 ตรงกับตัวอย่างจำลองทุกจังหวะ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>[12:49:47] PUT ตรงไปที่ Score API (ข้าม Next.js): score 47 → 49
[12:49:48] GET /api/students/3 → {"id":3,"name":"สมศักดิ์ ตั้งใจ","score":47}
[12:50:18] GET /api/students/3 → {"id":3,"name":"สมศักดิ์ ตั้งใจ","score":47}
[12:50:53] GET /api/students/3 → {"id":3,"name":"สมศักดิ์ ตั้งใจ","score":47}
[12:50:55] GET /api/students/3 → {"id":3,"name":"สมศักดิ์ ตั้งใจ","score":49}</pre>
</div>
                <p>
                    ข้อห้ามสำคัญ: <strong>ห้ามอ่าน <code class="inline-code">cookies()</code> หรือ <code class="inline-code">headers()</code> ภายในฟังก์ชันที่มี "use cache"</strong> เพราะผลลัพธ์ถูกแชร์ให้ผู้ใช้ทุกคน ถ้าจำผลที่ขึ้นกับ Cookie ของคนหนึ่งแล้วส่งให้อีกคนจะเกิดข้อมูลรั่ว Next.js จึงแจ้ง Error ตั้งแต่ตอน Build (ทดลองในปฏิบัติการขั้นตอนที่ 9) ข้อมูลที่ขึ้นกับผู้ใช้ให้อ่านนอก Cache แล้วส่งเฉพาะค่าที่ต้องใช้เป็น Argument
                </p>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://nextjs.org/docs/app/api-reference/directives/use-cache" target="_blank" rel="noopener">Next.js — use cache</a> · <a href="https://nextjs.org/docs/app/api-reference/functions/cacheLife" target="_blank" rel="noopener">cacheLife</a> · <a href="https://nextjs.org/docs/app/api-reference/functions/updateTag" target="_blank" rel="noopener">updateTag</a> · <a href="https://nextjs.org/docs/app/api-reference/functions/revalidateTag" target="_blank" rel="noopener">revalidateTag</a></p>

                <!-- ===================== 7.6 ===================== -->
                <h4 class="topic-title" id="topic-7-6">เรื่องที่ 7.6: Server Actions และ useActionState — ฟอร์มที่เรียกฟังก์ชันบนเซิร์ฟเวอร์</h4>
                <p>
                    <strong>Server Action</strong> คือฟังก์ชัน async ในไฟล์ที่ขึ้นต้นด้วย <code class="inline-code">"use server"</code> Client Component import ไปเรียกได้เหมือนฟังก์ชันธรรมดา แต่ตัวโค้ดไม่ถูกส่งไปเบราว์เซอร์: Next.js แทนที่ด้วย "ตัวอ้างอิง" แล้วเมื่อเรียกใช้จะส่งคำขอ POST ไปทำงานบนเซิร์ฟเวอร์ให้ คำตอบเดียวมีทั้ง <strong>ค่าที่ฟังก์ชันคืน</strong> และ <strong>หน้าเว็บที่ Render ใหม่</strong> (เมื่อ Action เรียก updateTag, แก้ Cookie หรือ redirect) ใช้ได้ 2 แบบ
                </p>
                <ul style="margin: 10px 0 10px 20px; line-height: 1.9;">
                    <li><strong>ผูกกับฟอร์ม:</strong> <code class="inline-code">&lt;form action={serverAction}&gt;</code> Action ได้รับ <code class="inline-code">FormData</code> ของฟอร์ม ใช้คู่กับ Hook <code class="inline-code">useActionState(action, ค่าเริ่มต้น)</code> ที่คืน <code class="inline-code">[state, formAction, pending]</code> คือผลล่าสุดของ Action ฟังก์ชันสำหรับใส่ใน form และสถานะกำลังส่ง (ใช้ในหน้า Login และหน้าแก้ไข)</li>
                    <li><strong>เรียกจาก Event Handler:</strong> <code class="inline-code">await createStudent(name, score)</code> ส่ง Argument ได้หลายตัว (ใช้ในปุ่มเพิ่มและลบของ useStudents)</li>
                </ul>
                <p>FormData ให้ค่าเป็นข้อความ (<code class="inline-code">FormDataEntryValue | null</code>) เสมอ และใครก็ส่งคำขอปลอมมาที่ Action ได้ จึงต้อง <strong>ตรวจข้อมูลบนเซิร์ฟเวอร์ทุกครั้ง</strong> แม้ฟอร์มจะมี <code class="inline-code">required</code> หรือ <code class="inline-code">type="number"</code> แล้วก็ตาม ฟังก์ชันตรวจข้อมูลจากไฟล์ <code class="inline-code">lib/validation.ts</code> ของปฏิบัติการ (ตัดคำว่า export ออกเพื่อรันในหน้านี้):</p>
<div class="code-window" data-run-ts data-mock-api>
    <div class="code-header">
        <span class="code-lang">TypeScript</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>type FieldErrors = Partial&lt;Record&lt;"name" | "score", string&gt;&gt;;
type ParseResult = { ok: true; value: { name: string; score: number } } | { ok: false; errors: FieldErrors };

function parseStudentInput(rawName: unknown, rawScore: unknown): ParseResult {
  const errors: FieldErrors = {};
  const name = typeof rawName === "string" ? rawName.trim() : "";
  if (name === "") errors.name = "กรุณากรอกชื่อ";
  else if (name.length &gt; 100) errors.name = "ชื่อยาวได้ไม่เกิน 100 ตัวอักษร";

  // Number("") = 0 และ Number(" 8 ") = 8 จึงต้องตรวจข้อความว่างก่อนแปลง
  const text = typeof rawScore === "number" ? String(rawScore) : typeof rawScore === "string" ? rawScore.trim() : "";
  const score = Number(text);
  if (text === "" || !Number.isInteger(score) || score &lt; 0 || score &gt; 100) errors.score = "คะแนนต้องเป็นจำนวนเต็ม 0–100";

  return Object.keys(errors).length &gt; 0 ? { ok: false, errors } : { ok: true, value: { name, score } };
}

// จำลอง FormData ที่ Server Action ได้รับจาก &lt;form&gt;
function formOf(fields: Record&lt;string, string&gt;): FormData {
  const form = new FormData();
  for (const [key, value] of Object.entries(fields)) form.append(key, value);
  return form;
}

const samples = [
  { name: "ชูใจ เรียนดี", score: "88" },
  { name: "   ", score: "88" },
  { name: "มานะ", score: "" },
  { name: "มานะ", score: "150" },
  { name: "มานะ", score: "7.5" },
  { name: " มานะ ", score: " 70 " },
];
for (const sample of samples) {
  const form = formOf(sample);
  console.log(JSON.stringify(sample), "→", JSON.stringify(parseStudentInput(form.get("name"), form.get("score"))));
}
console.log("ไม่มีช่อง score เลย →", JSON.stringify(parseStudentInput("มานะ", new FormData().get("score"))));

// ❌ const score: number = formOf({ score: "70" }).get("score");</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) ลบ <code class="inline-code">//</code> หน้าบรรทัด ❌ จะพบ <code class="inline-code">Type 'FormDataEntryValue | null' is not assignable to type 'number'.</code> (2) ลบเงื่อนไข <code class="inline-code">text === "" ||</code> แล้วดูว่า score ว่างผ่านการตรวจเป็น 0 คะแนน (3) เพิ่มกรณีชื่อยาว 101 ตัวด้วย <code class="inline-code">"ก".repeat(101)</code></div>
                <p>
                    ตัวอย่าง React นี้เป็นฟอร์มแก้ไขคะแนนแบบเดียวกับหน้า <code class="inline-code">/students/[id]/edit</code> ในปฏิบัติการ ต่างกันเพียงฟังก์ชัน Action ทำงานในเบราว์เซอร์แทนเซิร์ฟเวอร์ (useActionState ใช้กับฟังก์ชัน async ใดก็ได้) สังเกตว่า Action รับ <strong>State เดิม</strong> เป็น Argument แรกและ FormData เป็นตัวที่สอง และต้อง <strong>ส่งค่าที่ผู้ใช้กรอกกลับมาใน State</strong> เพราะ React ล้างค่าในฟอร์มทุกครั้งหลัง Action ทำงานเสร็จ:
                </p>
<div class="code-window" data-run-ts="react" data-mock-api>
    <div class="code-header">
        <span class="code-lang">TSX (React)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import { useActionState } from "react";

const API = "http://localhost:4000";
interface EditState {
  message: string;
  errors: { name?: string; score?: string };
  values: { name: string; score: string };
  savedAt?: string;
}

// โปรเจกต์จริง: อยู่ใน app/actions/students.ts ที่ขึ้นต้นด้วย "use server" และอ่าน Token จาก Cookie
async function updateStudent(_prev: EditState, formData: FormData): Promise&lt;EditState&gt; {
  const values = { name: String(formData.get("name") ?? ""), score: String(formData.get("score") ?? "") };
  const errors: EditState["errors"] = {};
  const score = Number(values.score);
  if (values.name.trim() === "") errors.name = "กรุณากรอกชื่อ";
  if (values.score.trim() === "" || !Number.isInteger(score) || score &lt; 0 || score &gt; 100) errors.score = "คะแนนต้องเป็นจำนวนเต็ม 0–100";
  if (errors.name || errors.score) return { message: "ข้อมูลไม่ถูกต้อง", errors, values };

  const login = await fetch(`${API}/api/login`, { method: "POST", headers: { "Content-Type": "application/json" }, body: JSON.stringify({ username: "teacher", password: "password123" }) });
  const { token } = await login.json();
  const res = await fetch(`${API}/api/students/3`, {
    method: "PUT",
    headers: { "Content-Type": "application/json", Authorization: `Bearer ${token}` },
    body: JSON.stringify({ name: values.name.trim(), score }),
  });
  if (!res.ok) return { message: (await res.json()).message, errors: {}, values };
  return { message: "", errors: {}, values, savedAt: new Date().toLocaleTimeString("th-TH") };
}

export default function EditStudentForm() {
  const initial: EditState = { message: "", errors: {}, values: { name: "สมศักดิ์ ตั้งใจ", score: "47" } };
  const [state, formAction, pending] = useActionState(updateStudent, initial);

  return (
    &lt;form action={formAction} style={{ display: "grid", gap: 6, maxWidth: 360 }}&gt;
      &lt;label&gt;
        ชื่อ-นามสกุล &lt;input name="name" defaultValue={state.values.name} /&gt;
      &lt;/label&gt;
      {state.errors.name &amp;&amp; &lt;small style={{ color: "#dc2626" }}&gt;{state.errors.name}&lt;/small&gt;}
      &lt;label&gt;
        คะแนน &lt;input name="score" defaultValue={state.values.score} /&gt;
      &lt;/label&gt;
      {state.errors.score &amp;&amp; &lt;small style={{ color: "#dc2626" }}&gt;{state.errors.score}&lt;/small&gt;}
      {state.message &amp;&amp; &lt;p style={{ color: "#b91c1c" }}&gt;⚠️ {state.message}&lt;/p&gt;}
      {state.savedAt &amp;&amp; &lt;p style={{ color: "#15803d" }}&gt;✅ บันทึกแล้ว เวลา {state.savedAt}&lt;/p&gt;}
      &lt;button disabled={pending}&gt;{pending ? "กำลังบันทึก..." : "บันทึก"}&lt;/button&gt;
    &lt;/form&gt;
  );
}</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) ลบชื่อและพิมพ์คะแนน 150 แล้วกดบันทึก ได้ข้อความใต้ช่องทั้งสองโดยค่าที่พิมพ์ยังอยู่ (2) แก้เป็น 55 แล้วบันทึก สังเกตปุ่มเปลี่ยนเป็น "กำลังบันทึก..." และบรรทัด 🌐 PUT → 200 (3) เปลี่ยน <code class="inline-code">defaultValue={state.values.name}</code> เป็น <code class="inline-code">defaultValue="สมศักดิ์ ตั้งใจ"</code> แล้วลองกรอกผิด จะเห็นว่าค่าที่พิมพ์หายไปหลังกดบันทึก</div>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://nextjs.org/docs/app/getting-started/mutating-data" target="_blank" rel="noopener">Next.js — Mutating Data</a> · <a href="https://nextjs.org/docs/app/guides/server-actions" target="_blank" rel="noopener">Server Actions</a> · <a href="https://react.dev/reference/react/useActionState" target="_blank" rel="noopener">React — useActionState</a> · <a href="https://react.dev/reference/rsc/use-server" target="_blank" rel="noopener">'use server'</a></p>

                <!-- ===================== 7.7 ===================== -->
                <h4 class="topic-title" id="topic-7-7">เรื่องที่ 7.7: Session ด้วย Cookie แบบ httpOnly, Data Access Layer และ proxy.ts</h4>
                <p>
                    ในหน่วยที่ 6 Token อยู่ใน localStorage ซึ่ง JavaScript ทุกบรรทัดบนหน้าเว็บอ่านได้ ถ้ามีช่องโหว่ XSS (สคริปต์แปลกปลอมทำงานในหน้าเว็บ) Token จะถูกขโมยทันที และเซิร์ฟเวอร์ Next.js ก็มองไม่เห็น Token จึงสร้างหน้าตามสิทธิ์ของผู้ใช้ไม่ได้ หน่วยนี้ย้าย Token ไปไว้ใน <strong>Cookie</strong> ที่ Server Action ตั้งค่าให้หลัง Login สำเร็จ เบราว์เซอร์จะแนบ Cookie ไปกับทุกคำขอที่ไปยังเว็บเดียวกันโดยอัตโนมัติ ภาพรวมของระบบเป็นดังรูปที่ 7.4
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit7-fullstack.svg" alt="แผนภาพสถาปัตยกรรม เบราว์เซอร์ถือ Cookie score-session แบบ httpOnly ส่งคำขอ 3 แบบไปที่เซิร์ฟเวอร์ Next.js พอร์ต 3000 ได้แก่ เปิดหน้าเว็บ, Server Action และ fetch Route Handler ภายในมี proxy.ts, Pages, Server Actions, Route Handlers, Data Access Layer และ Cache จากนั้น Next.js แนบ Token ไปเรียก Score API พอร์ต 4000 ซึ่งเชื่อมกับ PostgreSQL 18" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 7.4:</strong> สถาปัตยกรรมฟูลสแตกของปฏิบัติการ: Token อยู่ใน Cookie แบบ httpOnly และมีเพียงเซิร์ฟเวอร์ Next.js ที่ใช้ Token เรียก Score API
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="20%">ตัวเลือกของ Cookie</th><th>ความหมาย และค่าที่ใช้ในปฏิบัติการ</th></tr>
                    <tr><td><code class="inline-code">httpOnly</code></td><td><code class="inline-code">true</code>: JavaScript อ่านไม่ได้ (<code class="inline-code">document.cookie</code> มองไม่เห็น) สคริปต์จากช่องโหว่ XSS จึงขโมย Token ไม่ได้</td></tr>
                    <tr><td><code class="inline-code">sameSite</code></td><td><code class="inline-code">"lax"</code>: ไม่แนบ Cookie ไปกับคำขอ POST ที่มาจากเว็บอื่น ช่วยป้องกัน CSRF (Server Action ยังตรวจ Origin ซ้ำอีกชั้น)</td></tr>
                    <tr><td><code class="inline-code">secure</code></td><td><code class="inline-code">true</code> เฉพาะ Production: ส่งผ่าน HTTPS เท่านั้น (ตอนพัฒนาใช้ http://localhost จึงเป็น false)</td></tr>
                    <tr><td><code class="inline-code">maxAge</code> / <code class="inline-code">path</code></td><td><code class="inline-code">3600</code> วินาที เท่ากับอายุ JWT / <code class="inline-code">"/"</code> ใช้ได้ทุกหน้าของเว็บ</td></tr>
                </table>
                <p>คำสั่ง <code class="inline-code">(await cookies()).set(ชื่อ, ค่า, ตัวเลือก)</code> ใน Server Action จะเพิ่ม Header <code class="inline-code">Set-Cookie</code> ในคำตอบ ตัวอย่างนี้สร้าง Header แบบเดียวกันให้เห็น และอ่าน Cookie จาก Header ที่เบราว์เซอร์ส่งกลับมา:</p>
<div class="code-window" data-run-ts>
    <div class="code-header">
        <span class="code-lang">TypeScript</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>interface CookieOptions {
  httpOnly?: boolean;
  secure?: boolean;
  sameSite?: "strict" | "lax" | "none";
  path?: string;
  maxAge?: number;
}

// สิ่งที่ cookies().set() ทำ: สร้าง Header Set-Cookie ในคำตอบของเซิร์ฟเวอร์
function serializeCookie(name: string, value: string, o: CookieOptions = {}): string {
  const parts = [`${name}=${encodeURIComponent(value)}`];
  if (o.path) parts.push(`Path=${o.path}`);
  if (o.maxAge !== undefined) parts.push(`Max-Age=${o.maxAge}`);
  if (o.httpOnly) parts.push("HttpOnly");
  if (o.secure) parts.push("Secure");
  if (o.sameSite) parts.push(`SameSite=${o.sameSite[0].toUpperCase()}${o.sameSite.slice(1)}`);
  return parts.join("; ");
}

// สิ่งที่ cookies().get() ทำ: อ่านจาก Header "cookie" ที่เบราว์เซอร์แนบมากับคำขอ
function parseCookieHeader(header: string): Map&lt;string, string&gt; {
  const jar = new Map&lt;string, string&gt;();
  for (const pair of header.split(";")) {
    const [name, ...rest] = pair.trim().split("=");
    if (name) jar.set(name, decodeURIComponent(rest.join("=")));
  }
  return jar;
}

const isProduction = false; // โปรเจกต์จริง: process.env.NODE_ENV === "production"
const sessionCookieOptions: CookieOptions = { httpOnly: true, sameSite: "lax", secure: isProduction, path: "/", maxAge: 60 * 60 };
const token = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOjF9.c2lnbmF0dXJl";

console.log("หลัง Login  → Set-Cookie:", serializeCookie("score-session", token, sessionCookieOptions));
console.log("ออกจากระบบ → Set-Cookie:", serializeCookie("score-session", "", { path: "/", maxAge: 0 }));

const header = `theme=dark; score-session=${token}`; // Header "cookie" ของคำขอถัดไป
console.log("cookies().get('score-session') →", parseCookieHeader(header).get("score-session"));
console.log("cookies().has('other') →", parseCookieHeader(header).has("other"));

// ❌ sessionCookieOptions.sameSite = "lex";</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) เปลี่ยน <code class="inline-code">isProduction</code> เป็น <code class="inline-code">true</code> แล้วสังเกตคำว่า Secure (2) ลบ <code class="inline-code">//</code> หน้าบรรทัด ❌ TypeScript จับคำสะกดผิดได้เพราะใช้ Literal Union Type (3) Max-Age=0 คือการลบ Cookie: เบราว์เซอร์จะทิ้งทันที</div>
                <p>ผลจริงจากปฏิบัติการหลัง Login ด้วยบัญชีครู (อ่านจากเบราว์เซอร์ผ่าน DevTools Protocol ตัด Token ให้สั้นลง): เบราว์เซอร์มี Cookie ที่ <code class="inline-code">httpOnly: true</code> แต่ JavaScript ในหน้าเว็บอ่าน <code class="inline-code">document.cookie</code> ได้ข้อความว่าง</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// หลัง Login แล้วถูกพากลับมาที่: /students/2/edit
// JavaScript ในหน้าเว็บ:
document.cookie  →  ""

// Cookie ที่เบราว์เซอร์เก็บไว้จริง (Network.getCookies):
{
  name: "score-session",
  value: "eyJhbGciOiJIUzI1NiIs...5fYack",
  domain: "localhost", path: "/",
  httpOnly: true, secure: false, sameSite: "Lax",
  expires: 1796971168   // 1 ชั่วโมงหลัง Login (maxAge: 3600)
}</pre>
</div>
                <p>
                    <strong>Data Access Layer (DAL):</strong> โค้ดทุกจุดที่อ่าน Cookie, ตรวจผู้ใช้ หรือเรียก Score API รวมไว้ใน <code class="inline-code">lib/</code> ไม่กี่ไฟล์ และขึ้นต้นด้วย <code class="inline-code">import "server-only"</code> ถ้ามีใคร import ไฟล์เหล่านี้ใน Client Component โดยไม่ตั้งใจ การ Build จะล้มเหลวทันที (ป้องกันไม่ให้ที่อยู่ภายในหรือความลับหลุดไปกับ JavaScript ของเบราว์เซอร์) ฟังก์ชัน <code class="inline-code">getCurrentUser()</code> ห่อด้วย <code class="inline-code">cache()</code> ของ React เพื่อให้ Navbar หน้าเว็บ และปุ่มแก้ไขที่เรียกพร้อมกันในคำขอเดียว ถาม Score API เพียงครั้งเดียว:
                </p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">lib/session.ts</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import "server-only";
import { cache } from "react";
import { cookies } from "next/headers";
import { SESSION_COOKIE } from "@/lib/auth-cookie";
import { scoreApi } from "@/lib/score-api";
import type { User } from "@/types/auth";

// อ่าน Token จาก Cookie แบบ httpOnly (ทำได้เฉพาะฝั่งเซิร์ฟเวอร์)
export async function getToken(): Promise&lt;string | null&gt; {
  return (await cookies()).get(SESSION_COOKIE)?.value ?? null;
}

// ผู้ใช้ปัจจุบัน: ตรวจ Token กับ Score API (/api/profile)
// cache() ของ React = เรียกกี่ครั้งในคำขอเดียวกันก็ถาม API ครั้งเดียว (Navbar, หน้า, ปุ่มแก้ไข ใช้ร่วมกัน)
export const getCurrentUser = cache(async (): Promise&lt;User | null&gt; =&gt; {
  const token = await getToken();
  if (!token) return null;
  try {
    const { user } = await scoreApi&lt;{ user: User }&gt;("/api/profile", { token });
    return user;
  } catch {
    return null; // Token หมดอายุหรือถูกแก้ไข = ไม่ได้เข้าสู่ระบบ
  }
});</pre>
</div>
                <p>
                    <strong>proxy.ts</strong> (ชื่อเดิมคือ Middleware ก่อน Next.js 16) ทำงาน <strong>ก่อน</strong> คำขอไปถึงหน้าเว็บ เหมาะกับการตรวจแบบเร็ว เช่น "มี Cookie หรือไม่" แล้ว Redirect ไปหน้า Login พร้อมจำหน้าที่ต้องการกลับมา แต่ไม่ควรตรวจลึกหรือเรียกฐานข้อมูล เพราะทำงานกับทุกคำขอที่ตรง matcher ผลจริงเมื่อเปิดหน้าแก้ไขโดยไม่มี Cookie:
                </p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>PS&gt; curl.exe -I http://localhost:3000/students/2/edit
HTTP/1.1 307 Temporary Redirect
location: /login?next=%2Fstudents%2F2%2Fedit</pre>
</div>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://nextjs.org/docs/app/guides/authentication" target="_blank" rel="noopener">Next.js — Authentication</a> · <a href="https://nextjs.org/docs/app/api-reference/functions/cookies" target="_blank" rel="noopener">cookies</a> · <a href="https://nextjs.org/docs/app/getting-started/proxy" target="_blank" rel="noopener">Proxy</a> · <a href="https://developer.mozilla.org/en-US/docs/Web/HTTP/Guides/Cookies" target="_blank" rel="noopener">MDN — Using HTTP cookies</a></p>

                <!-- ===================== 7.8 ===================== -->
                <h4 class="topic-title" id="topic-7-8">เรื่องที่ 7.8: ความปลอดภัยของแอปฟูลสแตก — อย่าไว้ใจข้อมูลจากเบราว์เซอร์</h4>
                <p>
                    เมื่อโค้ดเซิร์ฟเวอร์และโค้ดหน้าเว็บอยู่ในโปรเจกต์เดียวกัน ผู้เริ่มต้นมักลืมว่า <strong>ทุกอย่างที่มาจากเบราว์เซอร์ถูกปลอมได้</strong>: ค่าใน URL, FormData, Argument ของ Server Action และ Cookie (ยกเว้นส่วนที่มีลายเซ็นอย่าง JWT) การซ่อนปุ่มตามสิทธิ์จึงเป็นเพียง <strong>ความสะดวกของผู้ใช้</strong> ไม่ใช่การป้องกัน หลักที่ใช้ในปฏิบัติการคือ <strong>ตรวจหลายชั้น (Defense in Depth)</strong>
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="24%">ชั้น</th><th width="40%">ตรวจอะไร</th><th>ถ้าไม่ผ่าน</th></tr>
                    <tr><td>1. <code class="inline-code">proxy.ts</code></td><td>มี Cookie หรือไม่ (เร็ว แต่ไม่รู้ว่า Token ถูกต้อง)</td><td>307 ไป /login?next=...</td></tr>
                    <tr><td>2. หน้าเว็บ / Server Action</td><td><code class="inline-code">getCurrentUser()</code> และ role, ตรวจข้อมูลด้วย parseStudentInput</td><td>redirect, ข้อความ Error, ไม่แสดงฟอร์ม</td></tr>
                    <tr><td>3. Score API</td><td>ลายเซ็นและอายุของ JWT, role = teacher</td><td>401 / 403</td></tr>
                </table>
                <p>อีกจุดที่พบบ่อยคือ <strong>Open Redirect</strong>: หน้า Login รับ <code class="inline-code">?next=</code> เพื่อพากลับหน้าเดิม ถ้า Redirect ตามค่าที่ได้โดยไม่ตรวจ ผู้ไม่หวังดีส่งลิงก์ <code class="inline-code">/login?next=https://เว็บปลอม</code> ให้เหยื่อ Login เว็บจริงแล้วถูกพาไปเว็บปลอมที่หน้าตาเหมือนกัน ตัวอย่างนี้รวมการตรวจทั้งสองแบบที่ใช้ในปฏิบัติการ:</p>
<div class="code-window" data-run-ts>
    <div class="code-header">
        <span class="code-lang">TypeScript</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// 1) ตรวจปลายทางหลัง Login: รับเฉพาะเส้นทางภายในเว็บ
function safeNext(value: string | null): string {
  const path = value ?? "";
  return path.startsWith("/") &amp;&amp; !path.startsWith("//") ? path : "/students";
}

for (const next of ["/students/3/edit", "https://evil.example/login", "//evil.example", "javascript:alert(1)", null]) {
  console.log(`next=${String(next).padEnd(28)} → redirect ไป ${safeNext(next)}`);
}

// 2) Server Action ถูกเรียกตรงได้โดยไม่ผ่านหน้าเว็บ: ตรวจสิทธิ์และข้อมูลข้างในทุกครั้ง
interface User { name: string; role: "teacher" | "student" }
type Result = { ok: true; message: string } | { ok: false; message: string };

async function deleteStudent(user: User | null, id: unknown): Promise&lt;Result&gt; {
  if (!user) return { ok: false, message: "กรุณาเข้าสู่ระบบ" };
  if (user.role !== "teacher") return { ok: false, message: "สิทธิ์ไม่เพียงพอ" };
  if (typeof id !== "number" || !Number.isInteger(id) || id &lt; 1) return { ok: false, message: "รหัสไม่ถูกต้อง" };
  return { ok: true, message: `ลบรหัส ${id} แล้ว (ตัวอย่างนี้ไม่ได้ลบจริง)` };
}

const teacher: User = { name: "ครูสมศรี", role: "teacher" };
const student: User = { name: "มานี", role: "student" };
const attempts: [string, User | null, unknown][] = [
  ["ครูกดปุ่ม ✕ ตามปกติ", teacher, 3],
  ["ยังไม่ Login แต่ส่งคำขอตรง", null, 3],
  ["นักศึกษาแก้โค้ดให้ปุ่มโผล่", student, 3],
  ["ครูแต่ id ถูกแก้เป็นข้อความ", teacher, "3 OR 1=1"],
];
for (const [label, user, id] of attempts) {
  const r = await deleteStudent(user, id);
  console.log(r.ok ? "✅" : "⛔", label.padEnd(30), r.message);
}</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) ลบเงื่อนไข <code class="inline-code">!path.startsWith("//")</code> แล้วดูว่า <code class="inline-code">//evil.example</code> หลุดผ่าน (เบราว์เซอร์ตีความ // ว่าเป็นเว็บอื่น) (2) เพิ่มกรณี <code class="inline-code">["ครูแต่ id ติดลบ", teacher, -1]</code> (3) คิดว่าถ้าลบบรรทัดตรวจ role ออก ชั้นใดยังป้องกันอยู่</div>
                <p>
                    ข้อควรจำเพิ่มเติม: (1) ค่าที่ Server Action คืนจะถูกส่งไปเบราว์เซอร์ทั้งหมด ให้คืนเฉพาะสิ่งที่หน้าจอใช้ ไม่ส่งข้อมูลดิบจากฐานข้อมูล (2) Environment Variable ที่ขึ้นต้นด้วย <code class="inline-code">NEXT_PUBLIC_</code> ถูกฝังในโค้ดเบราว์เซอร์ ห้ามใช้กับความลับ ในหน่วยนี้จึงลบ <code class="inline-code">NEXT_PUBLIC_API_URL</code> ออกเพราะเบราว์เซอร์ไม่ต้องรู้ที่อยู่ Score API อีกต่อไป (3) <code class="inline-code">redirect()</code> ทำงานโดยโยน Error พิเศษ จึงต้องเรียกนอก <code class="inline-code">try...catch</code>
                </p>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://nextjs.org/docs/app/guides/data-security" target="_blank" rel="noopener">Next.js — Data Security</a> · <a href="https://cheatsheetseries.owasp.org/cheatsheets/Unvalidated_Redirects_and_Forwards_Cheat_Sheet.html" target="_blank" rel="noopener">OWASP — Unvalidated Redirects and Forwards</a> · <a href="https://developer.mozilla.org/en-US/docs/Web/Security/Attacks/CSRF" target="_blank" rel="noopener">MDN — Cross-site request forgery (CSRF)</a></p>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ตัวอย่างการปฏิบัติการทีละขั้นตอน (Step-by-Step Walkthrough)</h3>
                <p>
                    ปฏิบัติการนี้อัปเกรดระบบคะแนนในโปรเจกต์ <code class="inline-code">first-nextjs-app</code> จากหน่วยที่ 6 ให้เป็นเว็บแอปฟูลสแตกตามรูปที่ 7.4 โดย <strong>ไม่แก้ Score API เลย</strong> แบ่งเป็น 3 ช่วง
                    <strong>ช่วงที่ 1 (ขั้นตอนที่ 1–4)</strong> ย้ายการเรียก Score API มาไว้ฝั่งเซิร์ฟเวอร์ สร้าง Data Access Layer ที่มี Cache, Route Handlers แบบ BFF และหน้ารายละเอียด <code class="inline-code">/students/[id]</code> พร้อมไฟล์พิเศษ
                    <strong>ช่วงที่ 2 (ขั้นตอนที่ 5–7)</strong> ย้ายระบบ Login จาก localStorage ไปเป็น Cookie แบบ httpOnly แล้วเปลี่ยนการเพิ่ม ลบ และแก้ไขคะแนนเป็น Server Actions
                    <strong>ช่วงที่ 3 (ขั้นตอนที่ 8–9)</strong> ป้องกันหน้าแก้ไขด้วย proxy.ts ทดลองพฤติกรรมของ Cache แล้วตรวจคุณภาพและส่งงาน
                    ผลลัพธ์เป็นดังรูปที่ 7.5: คลิกชื่อนักศึกษาเพื่อดูรายละเอียด อันดับ และเทียบกับค่าเฉลี่ย ครูที่ Login แล้วเห็นปุ่มแก้ไขคะแนน
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 760px;">
                            <img src="img/unit7-detail.png" alt="ภาพหน้าจอหน้ารายละเอียดนักศึกษา /students/3 ของสมศักดิ์ ตั้งใจ แสดงการ์ดคะแนน 55 เกรด 1.5 อันดับ 7 จาก 7 และผ่านเกณฑ์ 50 พร้อมข้อความเทียบกับค่าเฉลี่ยของห้อง 74.6 คะแนน และปุ่มแก้ไขคะแนนเพราะครูสมศรี สอนดี Login อยู่" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 7.5:</strong> เป้าหมายของปฏิบัติการ — หน้ารายละเอียด <code>/students/3</code> หลังครูแก้คะแนนเป็น 55 ผ่านหน้าแก้ไข (ข้อมูลอัปเดตทันทีด้วย updateTag)
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพหน้าจอจากการรันโค้ดตัวอย่างจริง</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p>ไฟล์ที่สร้างใหม่และแก้ไขในหน่วยนี้ (ไฟล์อื่นของหน่วยที่ 5–6 ใช้ต่อได้ตามเดิม):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">โครงสร้างไฟล์</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>first-nextjs-app/
├── .env.local, .env.example        ← แก้: ลบ NEXT_PUBLIC_API_URL (ขั้นตอนที่ 1)
├── proxy.ts                        ← ใหม่: ตรวจ Cookie ก่อนเข้าหน้าแก้ไข (ขั้นตอนที่ 8)
├── lib/
│   ├── api.ts                      ← แก้: baseUrl เริ่มต้นเป็น "" (เว็บเดียวกัน)
│   ├── score-api.ts                ← ใหม่: เรียก Score API จากเซิร์ฟเวอร์
│   ├── students.ts                 ← ใหม่: getStudents/getStudent + "use cache"
│   ├── auth-cookie.ts              ← ใหม่: ชื่อและตัวเลือกของ Cookie
│   ├── session.ts                  ← ใหม่: getToken, getCurrentUser
│   └── validation.ts               ← ใหม่: parseStudentInput
├── app/
│   ├── layout.tsx                  ← แก้: ส่ง &lt;AuthStatus/&gt; ใน Suspense ให้ Navbar
│   ├── actions/
│   │   ├── auth.ts                 ← ใหม่: login, logout ("use server")
│   │   └── students.ts             ← ใหม่: createStudent, deleteStudent, updateStudent
│   ├── api/students/
│   │   ├── route.ts                ← แก้: BFF ไปยัง Score API
│   │   └── [id]/route.ts           ← ใหม่
│   ├── students/
│   │   ├── page.tsx                ← แก้: ส่งสิทธิ์ของผู้ใช้ให้ StudentBoard
│   │   └── [id]/
│   │       ├── page.tsx            ← ใหม่: หน้ารายละเอียด
│   │       ├── loading.tsx, error.tsx, not-found.tsx
│   │       └── edit/page.tsx, edit/EditStudentForm.tsx
│   ├── login/page.tsx, login/LoginForm.tsx   ← แก้: ใช้ Server Action
│   └── components/
│       ├── Navbar.tsx, StudentBoard.tsx, ApiStatus.tsx, students/StudentRow.tsx  ← แก้
│       └── auth/AuthStatus.tsx     ← แก้: เป็น Server Component (ลบ AuthProvider.tsx)
└── hooks/useStudents.ts            ← แก้: อ่านผ่าน /api, เขียนผ่าน Server Action</pre>
</div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>เตรียมโปรเจกต์ และย้ายการเรียก Score API มาไว้ฝั่งเซิร์ฟเวอร์</strong>
                        <p><strong>1.1</strong> เปิด Score API ก่อน (โฟลเดอร์ score-api ของหน่วยที่ 6) แล้วเปิดโปรเจกต์ Next.js และสร้าง Branch ใหม่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd score-api
docker compose up -d
cd ../first-nextjs-app
git switch main
git switch -c feature/fullstack
docker compose up -d</pre>
</div>
                        <p><strong>1.2</strong> แก้ <code class="inline-code">.env.local</code> (และ .env.example) ให้เหลือเพียงที่อยู่ที่ <strong>เซิร์ฟเวอร์</strong> ใช้ เพราะต่อจากนี้เบราว์เซอร์จะไม่เรียก Score API โดยตรงอีก แล้ว Restart ด้วย <code class="inline-code">docker compose restart app</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.env.example</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># URL ที่ "เซิร์ฟเวอร์ Next.js ใน Docker" ใช้เรียก Score API (ใน Container คำว่า localhost หมายถึงตัว Container เอง)
# หน่วยที่ 7: เบราว์เซอร์ไม่เรียก Score API โดยตรงแล้ว จึงไม่ต้องมี NEXT_PUBLIC_API_URL
API_URL_SERVER=http://host.docker.internal:4000</pre>
</div>
                        <p><strong>1.3</strong> สร้าง <code class="inline-code">lib/score-api.ts</code> ตัวช่วยเรียก Score API จากเซิร์ฟเวอร์ บรรทัดแรก <code class="inline-code">import "server-only"</code> ทำให้ Build ล้มเหลวทันทีถ้ามี Client Component import ไฟล์นี้ (แพ็กเกจ server-only ติดมากับ Next.js ไม่ต้องติดตั้งเพิ่ม):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">lib/score-api.ts</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import "server-only";
import { apiFetch, type ApiOptions } from "@/lib/api";

// ที่อยู่ของ Score API ใช้เฉพาะฝั่งเซิร์ฟเวอร์ (ไม่มี NEXT_PUBLIC_ จึงไม่ถูกส่งไปเบราว์เซอร์)
const SCORE_API_URL = process.env.API_URL_SERVER ?? "http://localhost:4000";

// เรียก Score API จากเซิร์ฟเวอร์ Next.js: ใช้ apiFetch เดิมจากหน่วยที่ 6 แต่บังคับปลายทางเป็น SCORE_API_URL
export function scoreApi&lt;T&gt;(path: string, options: Omit&lt;ApiOptions, "baseUrl"&gt; = {}): Promise&lt;T&gt; {
  return apiFetch&lt;T&gt;(path, { ...options, baseUrl: SCORE_API_URL });
}</pre>
</div>
                        <p><strong>1.4</strong> แก้ <code class="inline-code">lib/api.ts</code>: export Type ของตัวเลือกให้ไฟล์อื่นใช้ และเปลี่ยนปลายทางเริ่มต้นเป็นข้อความว่าง (เรียก <code class="inline-code">/api/...</code> ของเว็บเดียวกัน):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">lib/api.ts (diff: - ลบ, + เพิ่ม)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>@@ -1,4 +1,5 @@
-// ตัวช่วยเรียก Score API: แปลง Body เป็น JSON แนบ Token ให้อัตโนมัติ และแปลงคำตอบที่ไม่สำเร็จเป็น ApiError
-export const API_URL = process.env.NEXT_PUBLIC_API_URL ?? "http://localhost:4000";
+// ตัวช่วยเรียก API: แปลง Body เป็น JSON แนบ Token ให้อัตโนมัติ และแปลงคำตอบที่ไม่สำเร็จเป็น ApiError
+// หน่วยที่ 7: เบราว์เซอร์เรียกเฉพาะ Route Handler ของ Next.js เอง (Origin เดียวกัน) จึงใช้ baseUrl ว่าง = "/api/..."
+// ส่วนเซิร์ฟเวอร์เรียก Score API ผ่าน lib/score-api.ts
 
 export class ApiError extends Error {
@@ -14,11 +15,11 @@ export class ApiError extends Error {
 }
 
-interface ApiOptions extends Omit&lt;RequestInit, "body"&gt; {
+export interface ApiOptions extends Omit&lt;RequestInit, "body"&gt; {
   body?: unknown; // Object ธรรมดา จะถูกแปลงเป็น JSON ให้
   token?: string | null; // ถ้ามี จะแนบ Header Authorization: Bearer &lt;token&gt;
-  baseUrl?: string; // เปลี่ยนปลายทาง (ใช้ใน Server Component)
+  baseUrl?: string; // ปลายทาง: "" = เว็บเดียวกัน (เบราว์เซอร์), SCORE_API_URL = Score API (เซิร์ฟเวอร์)
 }
 
-export async function apiFetch&lt;T&gt;(path: string, { body, token, baseUrl = API_URL, headers, ...init }: ApiOptions = {}): Promise&lt;T&gt; {
+export async function apiFetch&lt;T&gt;(path: string, { body, token, baseUrl = "", headers, ...init }: ApiOptions = {}): Promise&lt;T&gt; {
   const finalHeaders = new Headers(headers);
   if (body !== undefined) finalHeaders.set("Content-Type", "application/json");
@@ -34,6 +35,6 @@ export async function apiFetch&lt;T&gt;(path: string, { body, token, baseUrl = API_URL
   } catch (err) {
     if (err instanceof DOMException &amp;&amp; err.name === "AbortError") throw err; // ถูกยกเลิกโดย Cleanup: ส่งต่อตามเดิม
-    // fetch โยน Error เฉพาะเมื่อไปไม่ถึงเซิร์ฟเวอร์ เช่น API ปิดอยู่ หรือถูก CORS ปิดกั้น
-    throw new ApiError(0, "เชื่อมต่อ API ไม่ได้ ตรวจว่าเปิด score-api แล้ว และตั้งค่า CORS ถูกต้อง");
+    // fetch โยน Error เฉพาะเมื่อไปไม่ถึงเซิร์ฟเวอร์ เช่น เซิร์ฟเวอร์ปิดอยู่ หรือที่อยู่ผิด
+    throw new ApiError(0, "เชื่อมต่อเซิร์ฟเวอร์ไม่ได้ ตรวจว่าเปิด score-api แล้ว");
   }
 </pre>
</div>
                        <p><strong>1.5</strong> แก้ <code class="inline-code">app/components/ApiStatus.tsx</code> ให้ใช้ scoreApi แทนการกำหนด baseUrl เอง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/components/ApiStatus.tsx (diff)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>@@ -1,12 +1,10 @@
-import { apiFetch } from "@/lib/api";
+import { scoreApi } from "@/lib/score-api";
 import type { Student } from "@/types/student";
 
-// Server Component แบบ async: เรียก API จากเซิร์ฟเวอร์ Next.js (ใน Docker) ก่อนส่ง HTML ให้เบราว์เซอร์
-// จึงใช้ API_URL_SERVER (host.docker.internal) แทน localhost ซึ่งในตัว Container หมายถึงตัวมันเอง
-const SERVER_API_URL = process.env.API_URL_SERVER ?? "http://localhost:4000";
+// Server Component แบบ async: เรียก Score API จากเซิร์ฟเวอร์ Next.js โดยตรง (ไม่ใช้ Cache เพื่อตรวจสถานะจริงทุกครั้ง)
 
 async function countStudents(): Promise&lt;{ count: number } | { error: string }&gt; {
   try {
-    const students = await apiFetch&lt;Student[]&gt;("/api/students", { baseUrl: SERVER_API_URL });
+    const students = await scoreApi&lt;Student[]&gt;("/api/students");
     return { count: students.length };
   } catch (err) {</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>สร้าง Data Access Layer ที่มี Cache และ Route Handlers แบบ BFF</strong>
                        <p><strong>2.1</strong> สร้าง <code class="inline-code">lib/students.ts</code> เป็นจุดเดียวที่อ่านข้อมูลนักศึกษาฝั่งเซิร์ฟเวอร์ (เรื่องที่ 7.5) <code class="inline-code">getStudent</code> แปลง 404 จาก API เป็น <code class="inline-code">null</code> เพื่อให้หน้าเว็บเรียก <code class="inline-code">notFound()</code> ส่วน Error อื่นส่งต่อให้ error.tsx:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">lib/students.ts</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import "server-only";
import { cacheLife, cacheTag } from "next/cache";
import { ApiError } from "@/lib/api";
import { scoreApi } from "@/lib/score-api";
import type { Student } from "@/types/student";

// Data Access Layer: ทุกการอ่านข้อมูลนักศึกษาฝั่งเซิร์ฟเวอร์ผ่านไฟล์นี้ที่เดียว
// "use cache" = จำผลไว้ที่เซิร์ฟเวอร์ ไม่ต้องเรียก API ซ้ำทุกคำขอ
// cacheTag = ติดป้ายไว้ เพื่อสั่งล้างด้วย updateTag("students") เมื่อข้อมูลเปลี่ยน

export async function getStudents(): Promise&lt;Student[]&gt; {
  "use cache";
  cacheTag("students");
  cacheLife("minutes"); // ใช้ได้ 5 นาที, ตรวจข้อมูลใหม่ทุก 1 นาที, หมดอายุใน 1 ชั่วโมง
  return scoreApi&lt;Student[]&gt;("/api/students");
}

export async function getStudent(id: number): Promise&lt;Student | null&gt; {
  "use cache";
  cacheTag("students", `student-${id}`);
  cacheLife("minutes");
  try {
    return await scoreApi&lt;Student&gt;(`/api/students/${id}`);
  } catch (err) {
    if (err instanceof ApiError &amp;&amp; err.status === 404) return null; // ไม่พบ: ให้หน้าเว็บเรียก notFound()
    throw err; // Error อื่น (เช่น API ปิด) ส่งต่อให้ error.tsx
  }
}</pre>
</div>
                        <p><strong>2.2</strong> แทนที่ <code class="inline-code">app/api/students/route.ts</code> ของหน่วยที่ 5 (ข้อมูลคงที่) ด้วย Route Handler ที่อ่านผ่าน DAL รองรับการค้นหาด้วย <code class="inline-code">?q=</code> (<code class="inline-code">NextRequest</code> มี <code class="inline-code">nextUrl</code> ที่แยก Query String ไว้ให้):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/api/students/route.ts</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import type { NextRequest } from "next/server";
import { getStudents } from "@/lib/students";

// Route Handler = API ของ Next.js เอง (Backend-for-Frontend)
// เบราว์เซอร์เรียก /api/students ที่ Origin เดียวกับหน้าเว็บ: ไม่ต้องตั้ง CORS และไม่รู้ที่อยู่ของ Score API
export async function GET(request: NextRequest) {
  const q = request.nextUrl.searchParams.get("q")?.trim().toLowerCase() ?? "";
  try {
    const students = await getStudents(); // ใช้ Cache ร่วมกับหน้าเว็บ (ป้าย "students")
    const result = q ? students.filter((s) =&gt; s.name.toLowerCase().includes(q)) : students;
    return Response.json(result);
  } catch {
    // ซ่อนรายละเอียดภายใน (ที่อยู่ Score API, ข้อความ Error ดิบ) ไม่ให้หลุดไปเบราว์เซอร์
    return Response.json({ message: "ระบบคะแนนไม่พร้อมใช้งานชั่วคราว" }, { status: 502 });
  }
}</pre>
</div>
                        <p><strong>2.3</strong> สร้าง <code class="inline-code">app/api/students/[id]/route.ts</code> (สร้างโฟลเดอร์ชื่อ <code class="inline-code">[id]</code> รวมวงเล็บเหลี่ยม) <code class="inline-code">RouteContext&lt;"/api/students/[id]"&gt;</code> เป็น Type ที่ Next.js สร้างให้จากชื่อโฟลเดอร์ ไม่ต้อง import:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/api/students/[id]/route.ts</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import { getStudent } from "@/lib/students";

// GET /api/students/:id : RouteContext เป็น Type ที่ Next.js สร้างให้จากชื่อโฟลเดอร์ [id]
export async function GET(_request: Request, ctx: RouteContext&lt;"/api/students/[id]"&gt;) {
  const { id } = await ctx.params; // params เป็น Promise เหมือนใน page.tsx
  const studentId = Number(id);
  if (!Number.isInteger(studentId) || studentId &lt; 1) {
    return Response.json({ message: "รหัสนักศึกษาต้องเป็นจำนวนเต็มบวก" }, { status: 400 });
  }
  try {
    const student = await getStudent(studentId);
    if (!student) return Response.json({ message: `ไม่พบนักศึกษารหัส ${studentId}` }, { status: 404 });
    return Response.json(student);
  } catch {
    return Response.json({ message: "ระบบคะแนนไม่พร้อมใช้งานชั่วคราว" }, { status: 502 });
  }
}</pre>
</div>
                        <p><strong>2.4</strong> ทดสอบด้วย <code class="inline-code">curl.exe</code> (มากับ Windows) ใน PowerShell ตัวเลือก <code class="inline-code">-i</code> แสดง Status และ Header:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>PS&gt; curl.exe -i "http://localhost:3000/api/students?q=%E0%B8%AA%E0%B8%A1"   # %E0%B8%AA%E0%B8%A1 คือคำว่า "สม"
HTTP/1.1 200 OK
content-type: application/json

[{"id":1,"name":"สมชาย ใจดี","score":85},{"id":2,"name":"สมหญิง รักเรียน","score":92},{"id":3,"name":"สมศักดิ์ ตั้งใจ","score":47}]</pre>
</div>
                        <p style="font-size:0.9rem; color:#64748b;">💡 ผลของ <code class="inline-code">/api/students/2</code>, <code class="inline-code">/999</code> และ <code class="inline-code">/abc</code> เป็นดังกล่องผลลัพธ์ในเรื่องที่ 7.4 ถ้า PowerShell แสดงภาษาไทยเป็นตัวอักษรแปลก ๆ ให้เปิด URL เดียวกันในเบราว์เซอร์แทน (ข้อมูลถูกต้อง เพียงแต่ Console ใช้ Encoding ต่างกัน)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>สร้างหน้ารายละเอียด /students/[id] ด้วย Dynamic Route</strong>
                        <p><strong>3.1</strong> สร้าง <code class="inline-code">app/students/[id]/page.tsx</code> ซึ่งเป็น Server Component แบบ async ประกอบด้วย <code class="inline-code">generateStaticParams</code> (สร้างหน้าล่วงหน้าทุกคน), <code class="inline-code">generateMetadata</code> (ชื่อแท็บ), ตัวหน้าที่คำนวณอันดับและค่าเฉลี่ยจากข้อมูลใน Cache และ <code class="inline-code">TeacherActions</code> ที่อ่าน Cookie จึงต้องอยู่ใน Suspense (ใช้ได้หลังขั้นตอนที่ 5):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/students/[id]/page.tsx</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import type { Metadata } from "next";
import Link from "next/link";
import { notFound } from "next/navigation";
import { Suspense } from "react";
import { getGrade, PASS_SCORE, summarize } from "@/lib/grades";
import { getCurrentUser } from "@/lib/session";
import { getStudent, getStudents } from "@/lib/students";

// แปลงข้อความจาก URL เป็นรหัส: /students/abc หรือ /students/0 = ไม่พบหน้า
function toId(value: string): number {
  const id = Number(value);
  if (!Number.isInteger(id) || id &lt; 1) notFound();
  return id;
}

// สร้างหน้าล่วงหน้าตอน Build ให้นักศึกษาทุกคนที่มีอยู่ (คนที่เพิ่มทีหลังจะสร้างเมื่อมีผู้เปิดครั้งแรก)
export async function generateStaticParams() {
  const students = await getStudents();
  return students.map((s) =&gt; ({ id: String(s.id) }));
}

// ชื่อแท็บเปลี่ยนตามนักศึกษาแต่ละคน
export async function generateMetadata({ params }: PageProps&lt;"/students/[id]"&gt;): Promise&lt;Metadata&gt; {
  const { id } = await params;
  const student = await getStudent(toId(id));
  return { title: student ? `${student.name} | ระบบคะแนน` : "ไม่พบนักศึกษา | ระบบคะแนน" };
}

export default async function StudentDetailPage({ params }: PageProps&lt;"/students/[id]"&gt;) {
  const { id } = await params; // Next.js 15 ขึ้นไป: params เป็น Promise ต้อง await
  const studentId = toId(id);
  const [student, all] = await Promise.all([getStudent(studentId), getStudents()]);
  if (!student) notFound(); // แสดง not-found.tsx และตอบสถานะ 404

  const { average } = summarize(all);
  const rank = all.filter((s) =&gt; s.score &gt; student.score).length + 1;
  const passed = student.score &gt;= PASS_SCORE;
  const diff = student.score - average;

  return (
    &lt;section className="mx-auto max-w-2xl px-4 py-12"&gt;
      &lt;Link href="/students" className="text-sm text-blue-600 hover:underline"&gt;
        ← กลับไปหน้ารายชื่อ
      &lt;/Link&gt;
      &lt;h1 className="mt-4 text-3xl font-bold"&gt;{student.name}&lt;/h1&gt;
      &lt;p className="mb-6 text-slate-500"&gt;รหัสนักศึกษาในระบบ: {student.id}&lt;/p&gt;

      &lt;dl className="grid grid-cols-2 gap-4 sm:grid-cols-4"&gt;
        &lt;Stat label="คะแนน" value={String(student.score)} /&gt;
        &lt;Stat label="เกรด" value={getGrade(student.score)} /&gt;
        &lt;Stat label="อันดับ" value={`${rank} / ${all.length}`} /&gt;
        &lt;Stat label={`ผ่านเกณฑ์ ${PASS_SCORE}`} value={passed ? "ผ่าน ✅" : "ไม่ผ่าน ❌"} /&gt;
      &lt;/dl&gt;
      &lt;p className="mt-6 rounded-lg bg-slate-100 p-4 text-slate-700"&gt;
        ค่าเฉลี่ยของทั้งห้องคือ {average.toFixed(1)} คะแนน: {student.name}{" "}
        {diff &gt;= 0 ? `สูงกว่าค่าเฉลี่ย ${diff.toFixed(1)}` : `ต่ำกว่าค่าเฉลี่ย ${Math.abs(diff).toFixed(1)}`} คะแนน
      &lt;/p&gt;

      {/* ปุ่มแก้ไขขึ้นกับผู้ใช้ (อ่าน Cookie) จึงแยกไว้ใน Suspense ส่วนอื่นของหน้ายังสร้างล่วงหน้าได้ */}
      &lt;Suspense fallback={null}&gt;
        &lt;TeacherActions id={student.id} /&gt;
      &lt;/Suspense&gt;
    &lt;/section&gt;
  );
}

function Stat({ label, value }: { label: string; value: string }) {
  return (
    &lt;div className="rounded-xl bg-white p-4 shadow"&gt;
      &lt;dt className="text-sm text-slate-500"&gt;{label}&lt;/dt&gt;
      &lt;dd className="text-2xl font-bold"&gt;{value}&lt;/dd&gt;
    &lt;/div&gt;
  );
}

async function TeacherActions({ id }: { id: number }) {
  const user = await getCurrentUser();
  if (user?.role !== "teacher") return null;
  return (
    &lt;Link
      href={`/students/${id}/edit`}
      className="mt-6 inline-block rounded-lg bg-slate-900 px-4 py-2 font-semibold text-white hover:bg-slate-700"
    &gt;
      ✎ แก้ไขคะแนน
    &lt;/Link&gt;
  );
}</pre>
</div>
                        <p>สังเกตฟังก์ชัน <code class="inline-code">toId</code>: ค่าจาก URL เป็นข้อความ จึงตรวจว่าเป็นจำนวนเต็มบวกก่อน ถ้าไม่ใช่เรียก <code class="inline-code">notFound()</code> ทันทีโดยไม่เรียก API และ <code class="inline-code">Promise.all</code> อ่านข้อมูล 2 ชุดพร้อมกัน</p>
                        <p><strong>3.2</strong> แก้ <code class="inline-code">StudentRow.tsx</code> ให้ชื่อนักศึกษาเป็นลิงก์ไปหน้ารายละเอียด (<code class="inline-code">next/link</code> ใช้ใน Client Component ได้):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/components/students/StudentRow.tsx (diff)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>@@ -1,2 +1,3 @@
+import Link from "next/link";
 import { getGrade } from "@/lib/grades";
 import type { Student } from "@/types/student";
@@ -15,5 +16,8 @@ export default function StudentRow({ student, onDelete }: StudentRowProps) {
   return (
     &lt;li className="flex items-center justify-between gap-3 p-4"&gt;
-      &lt;span className="font-medium"&gt;{student.name}&lt;/span&gt;
+      {/* ไปหน้ารายละเอียด /students/[id] */}
+      &lt;Link href={`/students/${student.id}`} className="font-medium hover:text-blue-600 hover:underline"&gt;
+        {student.name}
+      &lt;/Link&gt;
       &lt;span className="flex items-center gap-3"&gt;
         &lt;span className="text-slate-600"&gt;{student.score} คะแนน&lt;/span&gt;</pre>
</div>
                        <p><strong>3.3</strong> เปิด <code class="inline-code">http://localhost:3000/students</code> คลิกชื่อนักศึกษา จะได้หน้าแบบรูปที่ 7.5 (ยังไม่มีปุ่มแก้ไขจนกว่าจะทำขั้นตอนที่ 5–7) ชื่อแท็บของเบราว์เซอร์เปลี่ยนตามนักศึกษาแต่ละคน และลองเปิด <code class="inline-code">/students/abc</code></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>เพิ่มไฟล์พิเศษ loading, not-found และ error</strong>
                        <p><strong>4.1</strong> สร้างไฟล์ 3 ไฟล์ในโฟลเดอร์ <code class="inline-code">app/students/[id]/</code> (ใช้กับโฟลเดอร์ edit ด้านในด้วย):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/students/[id]/loading.tsx</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// แสดงทันทีระหว่างรอข้อมูลของหน้า (Next.js ครอบหน้าด้วย &lt;Suspense fallback={&lt;Loading /&gt;}&gt; ให้อัตโนมัติ)
export default function Loading() {
  return (
    &lt;section className="mx-auto max-w-2xl animate-pulse px-4 py-12"&gt;
      &lt;div className="mb-4 h-4 w-32 rounded bg-slate-200" /&gt;
      &lt;div className="mb-6 h-9 w-64 rounded bg-slate-200" /&gt;
      &lt;div className="grid grid-cols-2 gap-4 sm:grid-cols-4"&gt;
        {[1, 2, 3, 4].map((i) =&gt; (
          &lt;div key={i} className="h-20 rounded-xl bg-slate-200" /&gt;
        ))}
      &lt;/div&gt;
    &lt;/section&gt;
  );
}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/students/[id]/not-found.tsx</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import Link from "next/link";

// แสดงเมื่อเรียก notFound() ในหน้านี้หรือหน้าย่อย (สถานะ 404)
export default function StudentNotFound() {
  return (
    &lt;section className="mx-auto max-w-2xl px-4 py-16 text-center"&gt;
      &lt;p className="text-5xl"&gt;🔍&lt;/p&gt;
      &lt;h1 className="mt-4 text-2xl font-bold"&gt;ไม่พบนักศึกษาที่ต้องการ&lt;/h1&gt;
      &lt;p className="mt-2 text-slate-600"&gt;อาจพิมพ์รหัสผิด หรือข้อมูลถูกลบไปแล้ว&lt;/p&gt;
      &lt;Link href="/students" className="mt-6 inline-block font-semibold text-blue-600 hover:underline"&gt;
        ← กลับไปหน้ารายชื่อ
      &lt;/Link&gt;
    &lt;/section&gt;
  );
}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/students/[id]/error.tsx</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>"use client"; // error.tsx ต้องเป็น Client Component เพราะมีปุ่มให้ผู้ใช้กดลองใหม่

import { useEffect } from "react";

// แสดงเมื่อเกิด Error ระหว่างสร้างหน้า (เช่น Score API ปิด) แทนที่จะพังทั้งเว็บ
export default function StudentError({ error, reset }: { error: Error &amp; { digest?: string }; reset: () =&gt; void }) {
  useEffect(() =&gt; {
    console.error(error); // Production: ข้อความจริงถูกซ่อน เหลือเพียง digest ไว้ค้นใน Log ของเซิร์ฟเวอร์
  }, [error]);

  return (
    &lt;section className="mx-auto max-w-2xl px-4 py-16 text-center"&gt;
      &lt;p className="text-5xl"&gt;⚠️&lt;/p&gt;
      &lt;h1 className="mt-4 text-2xl font-bold"&gt;โหลดข้อมูลนักศึกษาไม่สำเร็จ&lt;/h1&gt;
      &lt;p className="mt-2 text-slate-600"&gt;ระบบคะแนนอาจไม่พร้อมใช้งานชั่วคราว&lt;/p&gt;
      &lt;button
        type="button"
        onClick={reset}
        className="mt-6 rounded-lg bg-slate-900 px-4 py-2 font-semibold text-white hover:bg-slate-700"
      &gt;
        ลองใหม่อีกครั้ง
      &lt;/button&gt;
    &lt;/section&gt;
  );
}</pre>
</div>
                        <p><strong>4.2</strong> ทดสอบ: เปิด <code class="inline-code">/students/999</code> ได้หน้าแบบรูปที่ 7.3 และตรวจ Status ด้วย <code class="inline-code">curl.exe -s -o NUL -w "%{http_code}" http://localhost:3000/students/999</code> จะได้ <code class="inline-code">200</code> เพราะหน้าใช้ Streaming (เรื่องที่ 7.3) ส่วนกด Ctrl+U ดู Source จะพบ <code class="inline-code">&lt;meta name="robots" content="noindex"/&gt;</code></p>
                        <p><strong>4.3</strong> ทดสอบ error.tsx: เพิ่มบรรทัดชั่วคราวใน page.tsx ต่อจาก <code class="inline-code">const studentId = toId(id);</code></p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">TypeScript (ทดสอบแล้วลบออก)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>  if (studentId === 4) throw new Error("ทดสอบ error.tsx");</pre>
</div>
                        <p>เปิด <code class="inline-code">/students/4</code> ในโหมดพัฒนาจะมีหน้าต่าง Error ของ Next.js ซ้อนอยู่ ปิดหน้าต่างนั้นจะเห็นหัวข้อ "โหลดข้อมูลนักศึกษาไม่สำเร็จ" พร้อมปุ่ม "ลองใหม่อีกครั้ง" โดย Navbar และ Footer ยังอยู่ครบ (Error ถูกจำกัดไว้เฉพาะส่วนของหน้านี้) <strong>ลบบรรทัดทดสอบออก</strong> ก่อนทำขั้นตอนต่อไป</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>ย้ายระบบ Login ไปใช้ Cookie แบบ httpOnly และ Server Action</strong>
                        <p><strong>5.1</strong> สร้าง <code class="inline-code">lib/auth-cookie.ts</code> (ไม่มี server-only เพราะ proxy.ts ใช้ด้วย) และ <code class="inline-code">lib/session.ts</code> ตามที่แสดงในเรื่องที่ 7.7:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">lib/auth-cookie.ts</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ชื่อและค่าตั้งค่าของ Cookie เก็บ Token (ใช้ร่วมกันใน Server Action, Data Access Layer และ proxy.ts)
export const SESSION_COOKIE = "score-session";

export const sessionCookieOptions = {
  httpOnly: true, // JavaScript ในเบราว์เซอร์อ่านไม่ได้ (document.cookie มองไม่เห็น) ป้องกัน XSS ขโมย Token
  sameSite: "lax" as const, // ไม่แนบ Cookie ไปกับคำขอที่เว็บอื่นส่งมาแบบ POST ช่วยป้องกัน CSRF
  secure: process.env.NODE_ENV === "production", // Production ส่งผ่าน HTTPS เท่านั้น
  path: "/",
  maxAge: 60 * 60, // 1 ชั่วโมง เท่ากับอายุของ JWT จาก Score API
};</pre>
</div>
                        <p><strong>5.2</strong> สร้าง <code class="inline-code">app/actions/auth.ts</code> ที่ขึ้นต้นด้วย <code class="inline-code">"use server"</code>: <code class="inline-code">login</code> ส่งชื่อผู้ใช้และรหัสผ่านไปที่ Score API จากเซิร์ฟเวอร์ แล้วเก็บ Token ลง Cookie เบราว์เซอร์จึงไม่เคยเห็น Token เลย:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/actions/auth.ts</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>"use server";

import { cookies } from "next/headers";
import { redirect } from "next/navigation";
import { ApiError } from "@/lib/api";
import { SESSION_COOKIE, sessionCookieOptions } from "@/lib/auth-cookie";
import { scoreApi } from "@/lib/score-api";
import type { LoginResponse } from "@/types/auth";

export interface LoginState {
  error: string;
  username: string; // ส่งกลับไปให้ช่องกรอกยังมีค่าเดิมเมื่อ Login ไม่สำเร็จ
}

// รับเฉพาะเส้นทางภายในเว็บ (ขึ้นต้นด้วย / แต่ไม่ใช่ //) ป้องกันการพาผู้ใช้ไปเว็บอื่นหลัง Login (Open Redirect)
function safeNext(value: FormDataEntryValue | null): string {
  const path = typeof value === "string" ? value : "";
  return path.startsWith("/") &amp;&amp; !path.startsWith("//") ? path : "/students";
}

// Server Action: ทำงานบนเซิร์ฟเวอร์ Next.js เท่านั้น เบราว์เซอร์ไม่เคยเห็น Token
export async function login(_prev: LoginState, formData: FormData): Promise&lt;LoginState&gt; {
  const username = String(formData.get("username") ?? "").trim();
  const password = String(formData.get("password") ?? "");

  try {
    const data = await scoreApi&lt;LoginResponse&gt;("/api/login", { method: "POST", body: { username, password } });
    (await cookies()).set(SESSION_COOKIE, data.token, sessionCookieOptions);
  } catch (err) {
    return { error: err instanceof ApiError ? err.message : "เกิดข้อผิดพลาดที่ไม่ทราบสาเหตุ", username };
  }
  // redirect() ทำงานโดยโยน Error พิเศษ จึงต้องอยู่นอก try...catch
  redirect(safeNext(formData.get("next")));
}

export async function logout() {
  (await cookies()).delete(SESSION_COOKIE);
  redirect("/students");
}</pre>
</div>
                        <p><strong>5.3</strong> เขียน <code class="inline-code">app/login/LoginForm.tsx</code> ใหม่ด้วย <code class="inline-code">useActionState</code> (สั้นลงกว่าเดิมมาก ไม่ต้องมี useState ของแต่ละช่อง) และส่งหน้าที่จะกลับไปผ่านช่อง hidden ชื่อ next:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/login/LoginForm.tsx</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>"use client";

import { useActionState } from "react";
import { useSearchParams } from "next/navigation";
import { login, type LoginState } from "@/app/actions/auth";

export default function LoginForm() {
  // useActionState: เรียก Server Action แล้วเก็บผลลัพธ์ (ข้อความ Error) และสถานะกำลังส่ง (pending) ให้
  const [state, formAction, pending] = useActionState&lt;LoginState, FormData&gt;(login, { error: "", username: "" });
  const next = useSearchParams().get("next") ?? "/students"; // หน้าที่จะกลับไปหลัง Login เช่น /students/3/edit

  return (
    &lt;form action={formAction} className="space-y-4 rounded-xl bg-white p-6 shadow"&gt;
      &lt;input type="hidden" name="next" value={next} /&gt;
      &lt;label className="block"&gt;
        &lt;span className="mb-1 block text-sm font-medium text-slate-700"&gt;ชื่อผู้ใช้&lt;/span&gt;
        &lt;input
          name="username"
          defaultValue={state.username}
          autoComplete="username"
          required
          className="w-full rounded-lg border border-slate-300 px-3 py-2"
        /&gt;
      &lt;/label&gt;
      &lt;label className="block"&gt;
        &lt;span className="mb-1 block text-sm font-medium text-slate-700"&gt;รหัสผ่าน&lt;/span&gt;
        &lt;input
          name="password"
          type="password"
          autoComplete="current-password"
          required
          className="w-full rounded-lg border border-slate-300 px-3 py-2"
        /&gt;
      &lt;/label&gt;
      {state.error &amp;&amp; (
        &lt;p role="alert" className="rounded-lg bg-red-50 p-3 text-sm text-red-700"&gt;
          ⚠️ {state.error}
        &lt;/p&gt;
      )}
      &lt;button
        type="submit"
        disabled={pending}
        className="w-full rounded-lg bg-slate-900 px-4 py-2 font-semibold text-white hover:bg-slate-700 disabled:opacity-60"
      &gt;
        {pending ? "กำลังตรวจสอบ..." : "เข้าสู่ระบบ"}
      &lt;/button&gt;
    &lt;/form&gt;
  );
}</pre>
</div>
                        <p><code class="inline-code">useSearchParams()</code> อ่านข้อมูลจาก URL ของคำขอ จึงต้องครอบ LoginForm ด้วย Suspense ใน <code class="inline-code">app/login/page.tsx</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/login/page.tsx (diff)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>@@ -1,3 +1,4 @@
 // Server Component: ส่วนหัวของหน้า + ฟอร์ม (Client Component)
+import { Suspense } from "react";
 import LoginForm from "./LoginForm";
 
@@ -11,5 +12,8 @@ export default function LoginPage() {
       &lt;h1 className="mb-2 text-3xl font-bold"&gt;เข้าสู่ระบบ&lt;/h1&gt;
       &lt;p className="mb-6 text-slate-600"&gt;เข้าสู่ระบบด้วยบัญชีครูเพื่อเพิ่ม แก้ไข และลบคะแนนนักศึกษา&lt;/p&gt;
-      &lt;LoginForm /&gt;
+      {/* LoginForm อ่าน ?next= จาก URL (useSearchParams) จึงต้องอยู่ใน Suspense */}
+      &lt;Suspense fallback={&lt;div className="h-64 rounded-xl bg-white shadow" /&gt;}&gt;
+        &lt;LoginForm /&gt;
+      &lt;/Suspense&gt;
       &lt;p className="mt-4 text-sm text-slate-500"&gt;บัญชีทดสอบ: teacher / password123&lt;/p&gt;
     &lt;/section&gt;</pre>
</div>
                        <p><strong>5.4</strong> เปลี่ยน <code class="inline-code">AuthStatus</code> เป็น Server Component แบบ async ที่อ่านผู้ใช้จาก Cookie และใช้ฟอร์มเรียก Server Action <code class="inline-code">logout</code> แล้ว <strong>ลบไฟล์ <code class="inline-code">app/components/auth/AuthProvider.tsx</code></strong> ทิ้ง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/components/auth/AuthStatus.tsx</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import Link from "next/link";
import { logout } from "@/app/actions/auth";
import { getCurrentUser } from "@/lib/session";

// Server Component: อ่านผู้ใช้จาก Cookie ที่เซิร์ฟเวอร์ (ไม่มี useEffect และไม่มีหน้าจอกระพริบ)
export default async function AuthStatus() {
  const user = await getCurrentUser();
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
      {/* ฟอร์มที่เรียก Server Action: ทำงานได้แม้ JavaScript ยังโหลดไม่เสร็จ */}
      &lt;form action={logout}&gt;
        &lt;button type="submit" className="rounded border border-slate-600 px-2 py-1 hover:bg-slate-800"&gt;
          ออกจากระบบ
        &lt;/button&gt;
      &lt;/form&gt;
    &lt;/span&gt;
  );
}</pre>
</div>
                        <p><strong>5.5</strong> Navbar เป็น Client Component (มี useState ของเมนู) จึง import Server Component อย่าง AuthStatus ตรง ๆ ไม่ได้ วิธีแก้คือให้ layout.tsx (Server Component) สร้าง <code class="inline-code">&lt;AuthStatus /&gt;</code> แล้วส่งเข้าไปทาง Props ชื่อ <code class="inline-code">authSlot</code> ครอบด้วย Suspense เพราะอ่าน Cookie:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/components/Navbar.tsx (diff)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>@@ -1,7 +1,6 @@
 "use client";
 
-import { useState } from "react";
+import { useState, type ReactNode } from "react";
 import Link from "next/link";
-import AuthStatus from "./auth/AuthStatus";
 
 const services = [
@@ -11,5 +10,7 @@ const services = [
 ];
 
-export default function Navbar() {
+// authSlot: รับ Server Component (สถานะผู้ใช้) มาจาก layout ทาง Props
+// Client Component import Server Component ตรง ๆ ไม่ได้ แต่รับเป็น ReactNode ที่สร้างเสร็จแล้วได้
+export default function Navbar({ authSlot }: { authSlot: ReactNode }) {
   const [sidebarOpen, setSidebarOpen] = useState(false);
   const [dropdownOpen, setDropdownOpen] = useState(false);
@@ -71,5 +72,5 @@ export default function Navbar() {
         &lt;/ul&gt;
 
-        &lt;AuthStatus /&gt;
+        {authSlot}
 
         {/* ปุ่มแฮมเบอร์เกอร์: แสดงเฉพาะจอเล็ก (md:hidden) */}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/layout.tsx (diff)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>@@ -4,5 +4,6 @@ import { Noto_Sans_Thai } from "next/font/google";
 import Navbar from "./components/Navbar";
 import Footer from "./components/Footer";
-import { AuthProvider } from "./components/auth/AuthProvider";
+import { Suspense } from "react";
+import AuthStatus from "./components/auth/AuthStatus";
 import "./globals.css";
 
@@ -18,10 +19,14 @@ export default function RootLayout({ children }: Readonly&lt;{ children: ReactNode
     &lt;html lang="th"&gt;
       &lt;body className={`${notoSansThai.className} flex min-h-screen flex-col bg-slate-50 text-slate-800`}&gt;
-        {/* AuthProvider เป็น Client Component แต่ layout ยังเป็น Server Component ได้ เพราะส่งหน้าเว็บเข้าไปทาง children */}
-        &lt;AuthProvider&gt;
-          &lt;Navbar /&gt;
-          &lt;main className="flex-1"&gt;{children}&lt;/main&gt;
-          &lt;Footer /&gt;
-        &lt;/AuthProvider&gt;
+        {/* AuthStatus อ่าน Cookie ตอนมีคำขอ จึงอยู่ใน Suspense: ส่วนอื่นของทุกหน้ายังสร้างล่วงหน้าได้ */}
+        &lt;Navbar
+          authSlot={
+            &lt;Suspense fallback={&lt;span className="text-sm text-slate-400"&gt;...&lt;/span&gt;}&gt;
+              &lt;AuthStatus /&gt;
+            &lt;/Suspense&gt;
+          }
+        /&gt;
+        &lt;main className="flex-1"&gt;{children}&lt;/main&gt;
+        &lt;Footer /&gt;
       &lt;/body&gt;
     &lt;/html&gt;</pre>
</div>
                        <p style="font-size:0.9rem; color:#64748b;">💡 ถ้าทำใบงานที่ 6 ไว้และมีหน้า /register หรือ /profile ที่ใช้ <code class="inline-code">useAuth()</code> ให้เปลี่ยนไปใช้ <code class="inline-code">getCurrentUser()</code> ใน Server Component แทน (หน้า register เปลี่ยนเป็น Server Action ที่ตั้ง Cookie แบบเดียวกับ login)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>เปลี่ยนการเพิ่มและลบเป็น Server Actions</strong>
                        <p><strong>6.1</strong> สร้าง <code class="inline-code">lib/validation.ts</code> (โค้ดเดียวกับเรื่องที่ 7.6 แต่มี export) และ <code class="inline-code">app/actions/students.ts</code>: ทุก Action อ่าน Token จาก Cookie ตรวจข้อมูล เรียก Score API แล้ว <code class="inline-code">updateTag</code> ส่วน <code class="inline-code">updateStudent</code> ใช้ในขั้นตอนที่ 7:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">lib/validation.ts</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ตรวจข้อมูลนักศึกษาที่ได้จากฟอร์ม (FormData ให้ค่าเป็นข้อความเสมอ) หรือจาก Client Component
// ใช้ฝั่งเซิร์ฟเวอร์ทุกครั้ง เพราะคำขอปลอมส่งตรงมาได้โดยไม่ผ่านหน้าเว็บ
export type FieldErrors = Partial&lt;Record&lt;"name" | "score", string&gt;&gt;;

export type ParseResult = { ok: true; value: { name: string; score: number } } | { ok: false; errors: FieldErrors };

export function parseStudentInput(rawName: unknown, rawScore: unknown): ParseResult {
  const errors: FieldErrors = {};
  const name = typeof rawName === "string" ? rawName.trim() : "";
  if (name === "") errors.name = "กรุณากรอกชื่อ";
  else if (name.length &gt; 100) errors.name = "ชื่อยาวได้ไม่เกิน 100 ตัวอักษร";

  // Number("") = 0 และ Number(" 8 ") = 8 จึงต้องตรวจข้อความว่างก่อนแปลง
  const text = typeof rawScore === "number" ? String(rawScore) : typeof rawScore === "string" ? rawScore.trim() : "";
  const score = Number(text);
  if (text === "" || !Number.isInteger(score) || score &lt; 0 || score &gt; 100) errors.score = "คะแนนต้องเป็นจำนวนเต็ม 0–100";

  return Object.keys(errors).length &gt; 0 ? { ok: false, errors } : { ok: true, value: { name, score } };
}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/actions/students.ts</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>"use server";

import { cookies } from "next/headers";
import { redirect } from "next/navigation";
import { updateTag } from "next/cache";
import { ApiError } from "@/lib/api";
import { SESSION_COOKIE } from "@/lib/auth-cookie";
import { scoreApi } from "@/lib/score-api";
import { getToken } from "@/lib/session";
import { parseStudentInput, type FieldErrors } from "@/lib/validation";
import type { Student } from "@/types/student";

// ผลลัพธ์ที่ส่งกลับไปเบราว์เซอร์: ส่งเฉพาะสิ่งที่หน้าจอต้องใช้
export type ActionResult&lt;T&gt; = { ok: true; data: T } | { ok: false; message: string; errors?: FieldErrors };

// แปลง Error จาก Score API เป็นข้อความ และล้าง Cookie เมื่อ Token ใช้ไม่ได้แล้ว
async function toFailure(err: unknown): Promise&lt;{ ok: false; message: string }&gt; {
  if (err instanceof ApiError) {
    if (err.status === 401) (await cookies()).delete(SESSION_COOKIE);
    return { ok: false, message: err.message };
  }
  return { ok: false, message: "เกิดข้อผิดพลาดที่ไม่ทราบสาเหตุ" };
}

// ทุก Action ต้องตรวจเองทุกครั้ง: มีคนส่งคำขอตรงมาที่ Action ได้โดยไม่ผ่านหน้าเว็บ
export async function createStudent(name: string, score: number): Promise&lt;ActionResult&lt;Student&gt;&gt; {
  const token = await getToken();
  if (!token) return { ok: false, message: "กรุณาเข้าสู่ระบบ" };
  const input = parseStudentInput(name, score);
  if (!input.ok) return { ok: false, message: "ข้อมูลไม่ถูกต้อง", errors: input.errors };

  try {
    const created = await scoreApi&lt;Student&gt;("/api/students", { method: "POST", body: input.value, token });
    updateTag("students"); // ล้าง Cache รายชื่อ: คำขอถัดไปได้ข้อมูลใหม่ทันที
    return { ok: true, data: created };
  } catch (err) {
    return toFailure(err);
  }
}

export async function deleteStudent(id: number): Promise&lt;ActionResult&lt;null&gt;&gt; {
  const token = await getToken();
  if (!token) return { ok: false, message: "กรุณาเข้าสู่ระบบ" };
  try {
    await scoreApi&lt;void&gt;(`/api/students/${id}`, { method: "DELETE", token });
    updateTag("students");
    updateTag(`student-${id}`);
    return { ok: true, data: null };
  } catch (err) {
    return toFailure(err);
  }
}

// State ของฟอร์มแก้ไข (useActionState): ข้อความ ข้อผิดพลาดรายช่อง และค่าที่ผู้ใช้กรอกไว้
export interface EditState {
  message: string;
  errors: FieldErrors;
  values: { name: string; score: string };
}

// ใช้กับ &lt;form action&gt;: Next.js ส่ง FormData มาให้ (id ผูกไว้ล่วงหน้าด้วย .bind)
export async function updateStudent(id: number, _prev: EditState, formData: FormData): Promise&lt;EditState&gt; {
  const values = { name: String(formData.get("name") ?? ""), score: String(formData.get("score") ?? "") };
  const token = await getToken();
  if (!token) redirect(`/login?next=/students/${id}/edit`);

  const input = parseStudentInput(values.name, values.score);
  if (!input.ok) return { message: "ข้อมูลไม่ถูกต้อง", errors: input.errors, values };

  try {
    await scoreApi&lt;Student&gt;(`/api/students/${id}`, { method: "PUT", body: input.value, token });
  } catch (err) {
    const failure = await toFailure(err);
    return { message: failure.message, errors: err instanceof ApiError ? (err.errors ?? {}) : {}, values };
  }
  updateTag("students");
  updateTag(`student-${id}`);
  redirect(`/students/${id}`); // สำเร็จ: กลับไปหน้ารายละเอียดซึ่งแสดงข้อมูลใหม่แล้ว
}</pre>
</div>
                        <p><strong>6.2</strong> เขียน <code class="inline-code">hooks/useStudents.ts</code> ใหม่: อ่านรายชื่อจาก Route Handler <code class="inline-code">/api/students</code> ของเว็บเดียวกัน ส่วนเพิ่มและลบเรียก Server Action เหมือนเรียกฟังก์ชันธรรมดา ไม่ต้องมี Token หรือ useAuth อีกต่อไป:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">hooks/useStudents.ts</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>"use client";

import { useCallback, useEffect, useReducer, useState } from "react";
import { createStudent, deleteStudent } from "@/app/actions/students";
import { ApiError, apiFetch } from "@/lib/api";
import { initialStudentsState, studentsReducer } from "@/lib/studentsReducer";
import type { Student } from "@/types/student";

// Custom Hook: อ่านข้อมูลผ่าน Route Handler (/api/students) และเขียนข้อมูลผ่าน Server Action
// เบราว์เซอร์ไม่รู้จัก Score API และไม่ถือ Token อีกต่อไป
export function useStudents() {
  const [state, dispatch] = useReducer(studentsReducer, initialStudentsState);
  const [reloadKey, setReloadKey] = useState(0);

  useEffect(() =&gt; {
    const controller = new AbortController();

    async function load() {
      dispatch({ type: "load_start" });
      try {
        // baseUrl ว่าง = เรียก /api/students ของ Next.js เอง (Origin เดียวกัน ไม่ต้องใช้ CORS)
        const data = await apiFetch&lt;Student[]&gt;("/api/students", { signal: controller.signal });
        dispatch({ type: "load_success", students: data });
      } catch (err) {
        if (controller.signal.aborted) return;
        dispatch({ type: "load_error", message: err instanceof ApiError ? err.message : "โหลดข้อมูลไม่สำเร็จ" });
      }
    }

    load();
    return () =&gt; controller.abort();
  }, [reloadKey]);

  const reload = useCallback(() =&gt; setReloadKey((k) =&gt; k + 1), []);

  // เรียก Server Action เหมือนเรียกฟังก์ชันธรรมดา: Next.js ส่งคำขอ POST ไปเซิร์ฟเวอร์ให้เอง
  const addStudent = useCallback(async (name: string, score: number): Promise&lt;boolean&gt; =&gt; {
    const result = await createStudent(name, score);
    if (!result.ok) {
      const detail = result.errors ? Object.values(result.errors).join(", ") : "";
      dispatch({ type: "show_error", message: detail ? `${result.message}: ${detail}` : result.message });
      return false;
    }
    dispatch({ type: "add", student: result.data });
    return true;
  }, []);

  const removeStudent = useCallback(async (id: number) =&gt; {
    const result = await deleteStudent(id);
    if (!result.ok) {
      dispatch({ type: "show_error", message: result.message });
      return;
    }
    dispatch({ type: "remove", id });
  }, []);

  return { ...state, loading: state.status === "loading", reload, addStudent, removeStudent };
}</pre>
</div>
                        <p><strong>6.3</strong> StudentBoard ไม่มี useAuth แล้ว จึงรับสิทธิ์เป็น Props จากหน้า <code class="inline-code">/students</code> ซึ่งอ่านผู้ใช้ที่เซิร์ฟเวอร์ภายใน Suspense:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/components/StudentBoard.tsx (diff)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>@@ -4,5 +4,4 @@ import { useState } from "react";
 import Link from "next/link";
 import { useStudents } from "@/hooks/useStudents";
-import { useAuth } from "./auth/AuthProvider";
 import type { SortBy } from "@/types/student";
 import AddStudentForm from "./students/AddStudentForm";
@@ -13,11 +12,10 @@ import Toolbar from "./students/Toolbar";
 
 // คอมโพเนนต์แม่: ถือ State ที่ลูกหลายตัวใช้ร่วมกัน (Lifting State Up) แล้วส่งลงไปทาง Props
-export default function StudentBoard() {
+// canEdit, loggedIn: หน้า page.tsx ตรวจผู้ใช้ที่เซิร์ฟเวอร์แล้วส่งลงมา (ไม่มี Token ในเบราว์เซอร์อีกต่อไป)
+export default function StudentBoard({ canEdit, loggedIn }: { canEdit: boolean; loggedIn: boolean }) {
   const { students, loading, error, reload, addStudent, removeStudent } = useStudents();
   const [query, setQuery] = useState("");
   const [sortBy, setSortBy] = useState&lt;SortBy&gt;("score");
-  const { user } = useAuth();
-  // ซ่อนปุ่มที่ไม่มีสิทธิ์ใช้ เพื่อประสบการณ์ที่ดี (ความปลอดภัยจริงอยู่ที่ API ซึ่งตอบ 401/403)
-  const canEdit = user?.role === "teacher";
+  // canEdit ใช้ซ่อนปุ่มเพื่อความสะดวกเท่านั้น ความปลอดภัยจริงอยู่ที่ Server Action และ Score API
 
   // Derived Data: คำนวณใหม่ทุกครั้งที่ Render จาก State ที่มีอยู่
@@ -57,6 +55,6 @@ export default function StudentBoard() {
         ) : (
           &lt;p className="rounded-xl border-2 border-dashed border-slate-300 p-4 text-center text-slate-500"&gt;
-            🔒 {user ? "บัญชีนักศึกษาดูข้อมูลได้อย่างเดียว" : "ดูข้อมูลได้อย่างเดียว"}{" "}
-            {!user &amp;&amp; (
+            🔒 {loggedIn ? "บัญชีนักศึกษาดูข้อมูลได้อย่างเดียว" : "ดูข้อมูลได้อย่างเดียว"}{" "}
+            {!loggedIn &amp;&amp; (
               &lt;Link href="/login" className="font-semibold text-blue-600 hover:underline"&gt;
                 เข้าสู่ระบบด้วยบัญชีครูเพื่อเพิ่มหรือลบ</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/students/page.tsx (diff)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>@@ -3,4 +3,5 @@ import { Suspense } from "react";
 import ApiStatus from "@/app/components/ApiStatus";
 import StudentBoard from "@/app/components/StudentBoard";
+import { getCurrentUser } from "@/lib/session";
 
 export const metadata = {
@@ -13,5 +14,5 @@ export default function StudentsPage() {
       &lt;h1 className="mb-2 text-3xl font-bold"&gt;ระบบคะแนนนักศึกษา&lt;/h1&gt;
       &lt;p className="mb-4 text-slate-600"&gt;
-        ข้อมูลจริงจากฐานข้อมูล PostgreSQL ผ่าน Score API: ทุกคนดูได้ ครูที่เข้าสู่ระบบเพิ่มและลบได้
+        ข้อมูลจริงจากฐานข้อมูล PostgreSQL ผ่าน Score API: ทุกคนดูได้ ครูที่เข้าสู่ระบบเพิ่ม แก้ไข และลบได้ คลิกชื่อเพื่อดูรายละเอียด
       &lt;/p&gt;
       {/* ส่วนที่ต้องรอข้อมูลจาก API: แสดง fallback ก่อน แล้วส่งผลจริงตามมา (Streaming) */}
@@ -19,6 +20,14 @@ export default function StudentsPage() {
         &lt;ApiStatus /&gt;
       &lt;/Suspense&gt;
-      &lt;StudentBoard /&gt;
+      {/* สิทธิ์ของผู้ใช้มาจาก Cookie (ข้อมูลของคำขอ) จึงต้องอยู่ใน Suspense */}
+      &lt;Suspense fallback={&lt;p className="text-slate-500"&gt;⏳ กำลังโหลด...&lt;/p&gt;}&gt;
+        &lt;BoardForCurrentUser /&gt;
+      &lt;/Suspense&gt;
     &lt;/section&gt;
   );
 }
+
+async function BoardForCurrentUser() {
+  const user = await getCurrentUser();
+  return &lt;StudentBoard canEdit={user?.role === "teacher"} loggedIn={user !== null} /&gt;;
+}</pre>
</div>
                        <p><strong>6.4</strong> ทดสอบ: Login ด้วย <code class="inline-code">teacher</code> / <code class="inline-code">password123</code> เพิ่มนักศึกษาชื่อ "ทดสอบ แอคชัน" คะแนน 66 คลิกชื่อจะเห็นหน้ารายละเอียดทันที (ทั้งที่หน้าถูก Cache เพราะ updateTag ล้างแล้ว) จากนั้นกด ✕ ลบ แล้วตรวจผล:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>PS&gt; curl.exe -i http://localhost:3000/api/students/9   (หลังลบด้วย Server Action)
HTTP/1.1 404 Not Found
content-type: application/json

{"message":"ไม่พบนักศึกษารหัส 9"}</pre>
</div>
                        <p>กด F12 แท็บ Network ตอนกดเพิ่มจะเห็นคำขอ <code class="inline-code">POST /students</code> (Server Action ส่งไปที่หน้าเดิม) ไม่มีคำขอไปที่พอร์ต 4000 และไม่มี Header Authorization เลย</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>สร้างหน้าแก้ไขคะแนนด้วย useActionState</strong>
                        <p><strong>7.1</strong> สร้าง <code class="inline-code">app/students/[id]/edit/page.tsx</code>: ส่วนที่อ่าน params และ Cookie แยกเป็น <code class="inline-code">EditSection</code> ใน Suspense ตรวจสิทธิ์อีกชั้นที่หน้าเว็บ (ยังไม่ Login → redirect, เป็นนักศึกษา → ข้อความแจ้ง):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/students/[id]/edit/page.tsx</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import type { Metadata } from "next";
import Link from "next/link";
import { notFound, redirect } from "next/navigation";
import { Suspense } from "react";
import { getCurrentUser } from "@/lib/session";
import { getStudent } from "@/lib/students";
import EditStudentForm from "./EditStudentForm";

export const metadata: Metadata = { title: "แก้ไขคะแนน | ระบบคะแนน" };

export default function EditStudentPage({ params }: PageProps&lt;"/students/[id]/edit"&gt;) {
  return (
    &lt;section className="mx-auto max-w-md px-4 py-12"&gt;
      &lt;h1 className="mb-6 text-3xl font-bold"&gt;แก้ไขคะแนน&lt;/h1&gt;
      {/* อ่าน Cookie และ params ตอนมีคำขอ จึงต้องอยู่ใน Suspense */}
      &lt;Suspense fallback={&lt;p className="text-slate-500"&gt;⏳ กำลังโหลด...&lt;/p&gt;}&gt;
        &lt;EditSection params={params} /&gt;
      &lt;/Suspense&gt;
    &lt;/section&gt;
  );
}

async function EditSection({ params }: { params: Promise&lt;{ id: string }&gt; }) {
  const { id } = await params;
  const studentId = Number(id);
  if (!Number.isInteger(studentId) || studentId &lt; 1) notFound();

  // ตรวจสิทธิ์ที่หน้าเว็บอีกชั้น (proxy.ts ตรวจแค่ว่ามี Cookie หรือไม่)
  const user = await getCurrentUser();
  if (!user) redirect(`/login?next=/students/${studentId}/edit`);
  if (user.role !== "teacher") {
    return &lt;p className="rounded-lg bg-amber-50 p-4 text-amber-800"&gt;🔒 เฉพาะครูเท่านั้นที่แก้ไขคะแนนได้&lt;/p&gt;;
  }

  const student = await getStudent(studentId);
  if (!student) notFound();
  return (
    &lt;&gt;
      &lt;EditStudentForm student={student} /&gt;
      &lt;Link href={`/students/${student.id}`} className="mt-4 inline-block text-sm text-blue-600 hover:underline"&gt;
        ยกเลิก
      &lt;/Link&gt;
    &lt;/&gt;
  );
}</pre>
</div>
                        <p><strong>7.2</strong> สร้าง <code class="inline-code">EditStudentForm.tsx</code> ใช้ <code class="inline-code">updateStudent.bind(null, student.id)</code> ผูกรหัสไว้เป็น Argument แรก ฟอร์มจึงส่งเพียง FormData (รหัสที่ผูกด้วย bind ถูกเข้ารหัสก่อนส่ง แต่ Action ยังตรวจสิทธิ์เองเสมอ):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/students/[id]/edit/EditStudentForm.tsx</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>"use client";

import { useActionState } from "react";
import { updateStudent, type EditState } from "@/app/actions/students";
import type { Student } from "@/types/student";

export default function EditStudentForm({ student }: { student: Student }) {
  const initial: EditState = { message: "", errors: {}, values: { name: student.name, score: String(student.score) } };
  // bind: ผูก id ไว้เป็นอาร์กิวเมนต์แรก ฟอร์มจึงส่งแค่ FormData
  const [state, formAction, pending] = useActionState(updateStudent.bind(null, student.id), initial);

  return (
    &lt;form action={formAction} className="space-y-4 rounded-xl bg-white p-6 shadow"&gt;
      &lt;label className="block"&gt;
        &lt;span className="mb-1 block text-sm font-medium text-slate-700"&gt;ชื่อ-นามสกุล&lt;/span&gt;
        &lt;input
          name="name"
          defaultValue={state.values.name}
          className="w-full rounded-lg border border-slate-300 px-3 py-2"
          aria-invalid={!!state.errors.name}
        /&gt;
        {state.errors.name &amp;&amp; &lt;span className="mt-1 block text-sm text-red-600"&gt;{state.errors.name}&lt;/span&gt;}
      &lt;/label&gt;
      &lt;label className="block"&gt;
        &lt;span className="mb-1 block text-sm font-medium text-slate-700"&gt;คะแนน&lt;/span&gt;
        &lt;input
          name="score"
          inputMode="numeric"
          defaultValue={state.values.score}
          className="w-full rounded-lg border border-slate-300 px-3 py-2"
          aria-invalid={!!state.errors.score}
        /&gt;
        {state.errors.score &amp;&amp; &lt;span className="mt-1 block text-sm text-red-600"&gt;{state.errors.score}&lt;/span&gt;}
      &lt;/label&gt;
      {state.message &amp;&amp; (
        &lt;p role="alert" className="rounded-lg bg-red-50 p-3 text-sm text-red-700"&gt;
          ⚠️ {state.message}
        &lt;/p&gt;
      )}
      &lt;button
        type="submit"
        disabled={pending}
        className="w-full rounded-lg bg-slate-900 px-4 py-2 font-semibold text-white hover:bg-slate-700 disabled:opacity-60"
      &gt;
        {pending ? "กำลังบันทึก..." : "บันทึก"}
      &lt;/button&gt;
    &lt;/form&gt;
  );
}</pre>
</div>
                        <p><strong>7.3</strong> ทดสอบ: Login เป็นครู เปิด <code class="inline-code">/students/2</code> กด "✎ แก้ไขคะแนน" ลบชื่อแล้วกรอกคะแนน 150 กดบันทึก จะได้ดังรูปที่ 7.6 จากนั้นแก้เป็นค่าที่ถูกต้อง กดบันทึกแล้วจะกลับไปหน้ารายละเอียดที่แสดงค่าใหม่ทันที</p>
                        <div class="image-container">
                            <div>
                                <figure class="custom-image-box" style="max-width: 760px;">
                                    <img src="img/unit7-edit-invalid.png" alt="ภาพหน้าจอหน้าแก้ไขคะแนน ช่องชื่อว่างพร้อมข้อความกรุณากรอกชื่อ ช่องคะแนนเป็น 150 พร้อมข้อความคะแนนต้องเป็นจำนวนเต็ม 0 ถึง 100 และกล่องแจ้งข้อมูลไม่ถูกต้อง" class="responsive-img">
                                    <figcaption class="image-caption">
                                        <strong>รูปที่ 7.6:</strong> ผลการตรวจข้อมูลฝั่งเซิร์ฟเวอร์ใน Server Action แสดงข้อความรายช่อง และค่าที่กรอกยังอยู่ครบ
                                        <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพหน้าจอจากการรันโค้ดตัวอย่างจริง</span>
                                    </figcaption>
                                </figure>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>ป้องกันหน้าแก้ไขด้วย proxy.ts และทดลองพฤติกรรมของ Cache</strong>
                        <p><strong>8.1</strong> สร้าง <code class="inline-code">proxy.ts</code> ที่ <strong>โฟลเดอร์หลักของโปรเจกต์</strong> (ระดับเดียวกับโฟลเดอร์ app ไม่ใช่ข้างใน) แล้ว Restart ด้วย <code class="inline-code">docker compose restart app</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">proxy.ts</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import { NextResponse, type NextRequest } from "next/server";
import { SESSION_COOKIE } from "@/lib/auth-cookie";

// Proxy (เดิมชื่อ Middleware): ทำงานก่อนถึงหน้าเว็บ ตรวจแบบเร็ว ๆ ว่า "มี Cookie หรือไม่" เท่านั้น
// ไม่ได้ตรวจว่า Token ถูกต้อง (หน้าเว็บ, Server Action และ Score API ตรวจจริงอีกชั้น)
export function proxy(request: NextRequest) {
  if (!request.cookies.has(SESSION_COOKIE)) {
    const loginUrl = new URL("/login", request.url);
    loginUrl.searchParams.set("next", request.nextUrl.pathname);
    return NextResponse.redirect(loginUrl);
  }
  return NextResponse.next();
}

// ทำงานเฉพาะหน้าแก้ไขคะแนน
export const config = {
  matcher: "/students/:id/edit",
};</pre>
</div>
                        <p><strong>8.2</strong> ทดสอบโดยไม่มี Cookie (curl ไม่ส่ง Cookie ของเบราว์เซอร์) แล้วในเบราว์เซอร์ให้ออกจากระบบ แล้วเปิด <code class="inline-code">/students/2/edit</code> จะถูกพาไปหน้า Login และเมื่อ Login สำเร็จจะกลับมาที่หน้าแก้ไขเอง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>PS&gt; curl.exe -I http://localhost:3000/students/2/edit
HTTP/1.1 307 Temporary Redirect
location: /login?next=%2Fstudents%2F2%2Fedit</pre>
</div>
                        <p><strong>8.3 ทดลอง Cache:</strong> แก้คะแนนที่ Score API โดยตรง (ข้าม Next.js) แล้วเรียก Route Handler ซ้ำหลายครั้งตามเวลา (ไฟล์ <code class="inline-code">p49.json</code> มีเนื้อหา <code class="inline-code">{"name":"สมศักดิ์ ตั้งใจ","score":49}</code> บันทึกแบบ UTF-8):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>$api = "http://localhost:4000"
$login = Invoke-RestMethod "$api/api/login" -Method Post -ContentType "application/json; charset=utf-8" -Body '{"username":"teacher","password":"password123"}'
$headers = @{ Authorization = "Bearer $($login.token)" }
Invoke-RestMethod "$api/api/students/3" -Method Put -Headers $headers -ContentType "application/json; charset=utf-8" -InFile p49.json
Invoke-RestMethod "http://localhost:3000/api/students/3"</pre>
</div>
                        <p>เรียกบรรทัดสุดท้ายซ้ำทุก 30 วินาที ผลจริงเป็นไปตามเรื่องที่ 7.5: ค่าเดิมจนครบ 1 นาที คำขอแรกหลังครบเวลาได้ค่าเก่า คำขอถัดไปได้ 49 แล้วเปลี่ยนกลับเป็น 47 ด้วยหน้าแก้ไข (ผ่าน updateTag) จะเห็นค่าใหม่ทันที</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 9</div>
                    <div class="step-detail">
                        <strong>อัปเดตความก้าวหน้า ตรวจคุณภาพ ทดลอง Error ที่พบบ่อย และส่งงาน</strong>
                        <p><strong>9.1</strong> แก้ <code class="inline-code">data/milestones.ts</code> หน่วยที่ 6 เป็น "done" และหน่วยที่ 7 เป็น "in-progress":</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">data/milestones.ts (เฉพาะหน่วยที่ 6–7)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>  {
    unit: 6,
    title: "เชื่อมต่อ RESTful API และยืนยันตัวตน",
    skills: ["fetch + REST", "CORS", "JWT Login", "PostgreSQL ผ่าน API"],
    status: "done",
    link: { href: "/login", label: "หน้าเข้าสู่ระบบ" },
  },
  {
    unit: 7,
    title: "เว็บแอปพลิเคชันฟูลสแตกด้วย Next.js",
    skills: ["Dynamic Routing", "Route Handlers", "Server Actions", "Cache + Cookie"],
    status: "in-progress",
    link: { href: "/students/1", label: "หน้ารายละเอียดนักศึกษา" },
  },
];</pre>
</div>
                        <p><strong>9.2 ตรวจคุณภาพและ Build</strong> (Score API ต้องเปิดอยู่ เพราะ generateStaticParams เรียก API ตอน Build):</p>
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
                        <p>ตาราง Route ที่ได้ตรงกับกล่อง Output ในเรื่องที่ 7.1 ทดสอบหน้าเว็บแบบ Production แล้วกด Ctrl+C และ <code class="inline-code">docker compose up -d</code> กลับสู่โหมดพัฒนา</p>
                        <p><strong>9.3 ทดลองทำให้เกิด Error</strong> (แก้ทีละข้อ ดูผล แล้วแก้กลับ) ข้อความทั้งหมดได้จากการรันจริง:</p>
                        <p>(ก) ลบ <code class="inline-code">await</code> หน้า params ใน <code class="inline-code">app/students/[id]/page.tsx</code> แล้วรัน <code class="inline-code">npx tsc --noEmit</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>app/students/[id]/page.tsx(30,11): error TS2339: Property 'id' does not exist on type 'Promise&lt;{ id: string; }&gt;'.</pre>
</div>
                        <p>(ข) ใน layout.tsx เปลี่ยน <code class="inline-code">authSlot</code> เป็น <code class="inline-code">{&lt;AuthStatus /&gt;}</code> โดยไม่ครอบ Suspense แล้ว Build:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Error: Route "/_not-found": Next.js encountered uncached or runtime data during prerendering.
`fetch(...)`, `cookies()`, `headers()`, `params`, `searchParams`, or `connection()` accessed outside of `&lt;Suspense&gt;` prevents the route from being prerendered, blocking the page load and leading to a slower user experience.
Ways to fix this:
  - [stream] Provide a placeholder with `&lt;Suspense fallback={...}&gt;` around the data access
  - [cache] For uncached data (`fetch`, database calls): cache the access with `"use cache"` (does not apply to `connection()`)
  - [block] Set `export const instant = false` to allow a blocking route
Learn more: https://nextjs.org/docs/messages/blocking-prerender-dynamic
    at nav (&lt;anonymous&gt;)
    at header (&lt;anonymous&gt;)
    at &lt;unknown&gt; (app/components/Navbar.tsx:14:34)
    at body (&lt;anonymous&gt;)
    at html (&lt;anonymous&gt;)
  12 | // authSlot: รับ Server Component (สถานะผู้ใช้) มาจาก layout ทาง Props
  13 | // Client Component import Server Component ตรง ๆ ไม่ได้ แต่รับเป็น ReactNode ที่สร้างเสร็จแล้วได้
&gt; 14 | export default function Navbar({ authSlot }: { authSlot: ReactNode }) {
     |                                  ^
  15 |   const [sidebarOpen, setSidebarOpen] = useState(false);
  16 |   const [dropdownOpen, setDropdownOpen] = useState(false);
  17 |</pre>
</div>
                        <p>(ค) เพิ่ม <code class="inline-code">(await cookies()).get("theme")</code> ใน <code class="inline-code">getStudents()</code> ซึ่งมี "use cache" แล้ว Build:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>⨯ Error: Route "/students/[id]": `cookies()` can't be read inside `"use cache"`. Read it outside the cached function and pass what you need as an argument.
Learn more: https://nextjs.org/docs/messages/next-request-in-use-cache
    at i (lib/students.ts:15:24)
  13 |   "use cache";
  14 |   cacheTag("students");
&gt; 15 |   const theme = (await cookies()).get("theme");
     |                        ^
  16 |   cacheLife("minutes"); // ใช้ได้ 5 นาที, ตรวจข้อมูลใหม่ทุก 1 นาที, หมดอายุใน 1 ชั่วโมง
  17 |   return scoreApi&lt;Student[]&gt;("/api/students");
  18 | } {</pre>
</div>
                        <p>(ง) ลบ <code class="inline-code">"use server";</code> บรรทัดแรกของ <code class="inline-code">app/actions/students.ts</code> ไฟล์กลายเป็นโมดูลธรรมดาที่ถูกรวมเข้าไปใน Client Component:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ตัดบางส่วน)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>./app/actions/students.ts:3:1
Error: You're importing a module that depends on "next/headers" into a React Client Component module. This API is only available in Server Components but one of its parents is marked with "use client", so this module is also a Client Component.
    Learn more: https://nextjs.org/docs/app/building-your-application/rendering
  1 |
  2 |
&gt; 3 | import { cookies } from "next/headers";
    | ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^
  4 | import { redirect } from "next/navigation";
  5 | import { updateTag } from "next/cache";
  6 | import { ApiError } from "@/lib/api";
Ecmascript file had an error
Import traces:
  Client Component Browser:
    ./app/actions/students.ts [Client Component Browser]
    ./app/students/[id]/edit/EditStudentForm.tsx [Client Component Browser]
    ./app/students/[id]/edit/EditStudentForm.tsx [Server Component]
    ./app/students/[id]/edit/page.tsx [Server Component]
  Client Component SSR:
    ./app/actions/students.ts [Client Component SSR]
    ./app/students/[id]/edit/EditStudentForm.tsx [Client Component SSR]
    ./app/students/[id]/edit/EditStudentForm.tsx [Server Component]
    ./app/students/[id]/edit/page.tsx [Server Component]</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ข้อผิดพลาดที่พบบ่อยในหน่วยนี้และวิธีแก้</span>
                            <ul style="margin: 10px 0 0 20px; overflow-wrap: anywhere;">
                                <li><strong><code>Property 'id' does not exist on type 'Promise&lt;{ id: string; }&gt;'</code></strong> — ลืม <code>await params</code> (Next.js 15 ขึ้นไป params เป็น Promise)</li>
                                <li><strong><code>Next.js encountered uncached or runtime data during prerendering</code></strong> — คอมโพเนนต์ที่อ่าน <code>cookies()</code>, <code>params</code> หรือ <code>useSearchParams()</code> ไม่ได้อยู่ใน <code>&lt;Suspense&gt;</code> ข้อความบอกตำแหน่งในบรรทัด <code>at ...</code></li>
                                <li><strong><code>`cookies()` can't be read inside "use cache"</code></strong> — อ่าน Cookie นอกฟังก์ชันที่ Cache แล้วส่งค่าที่ต้องใช้เป็น Argument</li>
                                <li><strong><code>You're importing a module that depends on "next/headers" into a React Client Component module</code></strong> — ไฟล์ Actions ไม่มี <code>"use server"</code> หรือ Client Component import ไฟล์ใน lib/ ที่ใช้ได้เฉพาะเซิร์ฟเวอร์</li>
                                <li><strong>Login สำเร็จแต่หน้าไม่เปลี่ยน หรือ Login แล้วกลับไปหน้า Login อีก</strong> — เรียก <code>redirect()</code> ภายใน <code>try</code> ซึ่ง catch จับ Error พิเศษของ redirect ไว้ ต้องย้ายไปไว้หลัง try...catch</li>
                                <li><strong>แก้คะแนนแล้วหน้ารายละเอียดยังแสดงค่าเดิม</strong> — ลืม <code>updateTag</code> หรือชื่อป้ายไม่ตรงกับ <code>cacheTag</code> (ตัวพิมพ์เล็กใหญ่มีผล)</li>
                                <li><strong>ค่าที่กรอกหายหลังกดบันทึกแล้วไม่ผ่าน</strong> — React ล้างฟอร์มหลัง Action ต้องคืนค่าที่กรอกใน State แล้วใช้เป็น <code>defaultValue</code></li>
                                <li><strong>proxy.ts ไม่ทำงาน</strong> — วางไฟล์ไว้ในโฟลเดอร์ app แทนที่จะเป็นโฟลเดอร์หลัก, ชื่อฟังก์ชันไม่ใช่ <code>proxy</code> หรือยังไม่ Restart</li>
                                <li><strong>Build ล้มเหลวที่ <code>Failed to collect page data for /students/[id]</code> หรือ <code>ECONNREFUSED</code></strong> — Score API ไม่ได้เปิดระหว่าง Build (generateStaticParams ต้องเรียก API)</li>
                                <li><strong>หยุด Score API แล้วหน้ารายละเอียดขึ้น "ไม่พบนักศึกษา" แทนหน้า error</strong> — ในโหมดพัฒนา generateStaticParams ถูกเรียกทุกครั้งที่เปิดหน้า เมื่อเรียก API ไม่ได้ Log จะแจ้ง <code>Failed to generate static paths for /students/[id]</code> ให้เปิด Score API แล้วลองใหม่</li>
                                <li><strong>เพิ่มหรือลบไม่ได้และขึ้น "กรุณาเข้าสู่ระบบ" ทั้งที่เพิ่ง Login</strong> — Cookie หมดอายุพร้อม JWT (1 ชั่วโมง) หรือ JWT_SECRET ของ Score API ถูกเปลี่ยน ให้ออกจากระบบแล้ว Login ใหม่</li>
                            </ul>
                        </div>
                        <p><strong>9.4 ส่งงาน:</strong></p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec app npx tsc --noEmit
docker compose exec app npm run lint
git add .
git status
git commit -m "feat: full-stack students with dynamic routes, route handlers, server actions and cookie session"
git switch main
git merge feature/fullstack
git branch -d feature/fullstack
git push</pre>
</div>
                        <p style="font-size:0.9rem; color:#64748b;">💡 ตรวจผล <code class="inline-code">git status</code> ว่าไม่มีไฟล์ <code class="inline-code">.env.local</code> และสังเกตว่า <code class="inline-code">AuthProvider.tsx</code> แสดงเป็น deleted ซึ่งถูกต้อง หน่วยนี้ไม่ต้อง Push Score API ใหม่เพราะไม่ได้แก้ไข</p>
                    </div>
                </div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล (Assignment)</h3>
                <p><strong>ใบงานที่ 7: หน้าเพิ่มนักศึกษา ปุ่มลบในหน้ารายละเอียด และ API สถิติของห้องเรียน</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> ทำงานบน Branch ใหม่ชื่อ <code class="inline-code">feature/assignment-7</code> ในโปรเจกต์ first-nextjs-app แล้ว:</p>
                <ul style="margin-left: 20px;">
                    <li>สร้างหน้า <code class="inline-code">/students/new</code> ที่มีฟอร์มเพิ่มนักศึกษาด้วย <code class="inline-code">useActionState</code> และ Server Action ใหม่ที่รับ <code class="inline-code">FormData</code> ตรวจด้วย <code class="inline-code">parseStudentInput</code> แสดง Error รายช่อง และเมื่อสำเร็จให้ <code class="inline-code">updateTag</code> แล้ว <code class="inline-code">redirect</code> ไปหน้ารายละเอียดของนักศึกษาที่สร้าง (ระวังโฟลเดอร์ new กับ [id]: Next.js เลือกชื่อคงที่ก่อน Dynamic Segment)</li>
                    <li>เพิ่มปุ่ม "🗑 ลบนักศึกษา" ในหน้า <code class="inline-code">/students/[id]</code> เฉพาะครู เรียก Server Action ผ่านฟอร์ม ถามยืนยันก่อนลบ (Client Component ที่ใช้ <code class="inline-code">confirm()</code>) แล้ว redirect กลับ <code class="inline-code">/students</code></li>
                    <li>สร้าง Route Handler <code class="inline-code">GET /api/students/stats</code> คืน <code class="inline-code">{ count, average, max, passed }</code> โดยใช้ <code class="inline-code">getStudents()</code> และ <code class="inline-code">summarize()</code> เดิม รองรับ <code class="inline-code">?pass=60</code> เพื่อเปลี่ยนเกณฑ์ผ่าน (ตรวจว่าเป็นจำนวนเต็ม 0–100 ถ้าไม่ใช่ตอบ 400)</li>
                    <li>เพิ่ม matcher ใน proxy.ts ให้ป้องกัน <code class="inline-code">/students/new</code> ด้วย และทดสอบด้วย curl ว่าได้ 307 พร้อม <code class="inline-code">next</code> ที่ถูกต้อง</li>
                    <li>ตรวจผ่าน tsc, lint และ <code class="inline-code">npm run build</code> แล้ว Merge เข้า <code class="inline-code">main</code> และ Push ขึ้น GitHub ส่งลิงก์ Repository พร้อมภาพหน้าจอ: (1) ฟอร์ม /students/new ที่แสดง Error (2) หน้ารายละเอียดของนักศึกษาที่เพิ่งเพิ่ม (3) ผล curl ของ /api/students/stats ทั้งกรณีปกติและ 400 (4) ตาราง Route จากการ Build</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• หน้า /students/new ใช้ useActionState กับ Server Action ตรวจข้อมูลฝั่งเซิร์ฟเวอร์ แสดง Error รายช่องโดยค่าที่กรอกไม่หาย และ redirect ไปหน้ารายละเอียดเมื่อสำเร็จ (1 คะแนน)</li>
                    <li>• ปุ่มลบแสดงเฉพาะครู ถามยืนยันก่อนลบ Server Action ตรวจสิทธิ์และรหัสเอง และรายชื่อกับหน้ารายละเอียดอัปเดตทันทีด้วย updateTag (1 คะแนน)</li>
                    <li>• Route Handler /api/students/stats คำนวณถูกต้อง ใช้ข้อมูลผ่าน DAL ที่มี Cache และตอบ 400 พร้อมข้อความเมื่อพารามิเตอร์ไม่ถูกต้อง (1 คะแนน)</li>
                    <li>• proxy.ts ป้องกันทั้งหน้าแก้ไขและหน้าเพิ่ม และ redirect กลับหน้าเดิมหลัง Login ได้ โดยไม่มี Open Redirect (1 คะแนน)</li>
                    <li>• tsc, lint และ Build ผ่าน ไม่มี Token หรือที่อยู่ Score API ในโค้ดฝั่งเบราว์เซอร์ ทำงานบน Branch, Commit ที่สื่อความหมาย, Merge และ Push ครบ (1 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/ts-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/ts-runner.js"); ?>"></script>
</body>

</html>
