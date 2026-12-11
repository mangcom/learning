<?php
$base_dir = "../";
$active_nav = "frontend";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 5: สถาปัตยกรรมคอมโพเนนต์และการจัดการสถานะด้วย React</title>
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
            <h2>หน่วยที่ 5: สถาปัตยกรรมคอมโพเนนต์และการจัดการสถานะด้วย React</h2>
            <p>สัปดาห์ที่ 5-6 | เวลาเรียนรวม 10 ชั่วโมง (ทฤษฎี 2 ชม. ปฏิบัติ 8 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p>
                        <strong>React</strong> มองหน้าเว็บเป็น <strong>ต้นไม้ของคอมโพเนนต์ (Component Tree)</strong> แต่ละคอมโพเนนต์คือฟังก์ชันที่รับข้อมูลเข้าทาง <strong>Props</strong> เก็บข้อมูลที่เปลี่ยนแปลงได้ไว้ใน <strong>State</strong> และคืนค่าเป็น JSX ที่บอกว่าหน้าจอควรหน้าตาเป็นอย่างไร เมื่อ State เปลี่ยน React จะเรียกฟังก์ชันนั้นใหม่และอัปเดตเฉพาะส่วนของหน้าจอที่ต่างไปให้เอง ผู้พัฒนาไม่ต้องสั่งแก้ DOM ทีละจุดเหมือน JavaScript ในหน่วยที่ 3
                    </p>
                    <p>
                        หน่วยนี้เรียนการออกแบบคอมโพเนนต์ การส่ง Props การจัดการ State ด้วย <code class="inline-code">useState</code>, <code class="inline-code">useReducer</code> และ Context วงจรชีวิตของคอมโพเนนต์กับ <code class="inline-code">useEffect</code> และความแตกต่างของ Server Component กับ Client Component ใน Next.js โดยตัวอย่าง React ในส่วนทฤษฎี <strong>ตรวจ Type และกดรันให้เห็นหน้าจอจริงได้ในหน้าเว็บทันที</strong> จากนั้นนำความรู้ไปแยกไฟล์ <code class="inline-code">StudentBoard.tsx</code> ขนาดเกือบ 200 บรรทัดของหน้า <code class="inline-code">/students</code> ออกเป็นคอมโพเนนต์ย่อยที่มีหน้าที่ชัดเจน และเพิ่มความสามารถใหม่ คือโหลดข้อมูลอัตโนมัติ ลบรายชื่อ และปรับเกณฑ์ผ่าน
                    </p>
                </div>
            </section>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr>
                        <th width="25%">โดเมนการเรียนรู้</th>
                        <th>รายละเอียดจุดประสงค์การเรียนรู้</th>
                    </tr>
                    <tr>
                        <td><strong>ด้านความรู้ (Knowledge - K)</strong></td>
                        <td>1. อธิบายสถาปัตยกรรมแบบคอมโพเนนต์ การไหลของข้อมูลทาง Props และหลักการทำงานของ State (Trigger → Render → Commit) ได้<br>2. อธิบายวงจรชีวิตของคอมโพเนนต์ (Mount, Update, Unmount) และความแตกต่างของ Server Component กับ Client Component ได้</td>
                    </tr>
                    <tr>
                        <td><strong>ด้านทักษะ (Practice - P)</strong></td>
                        <td>1. สร้างคอมโพเนนต์ที่กำหนด Type ให้ Props, children และ Callback Props ได้<br>2. จัดการ State ด้วย useState, useReducer และ Context รวมถึงสร้าง Custom Hook ได้<br>3. ใช้ useEffect พร้อม Dependency Array และ Cleanup เพื่อโหลดข้อมูลได้อย่างถูกต้อง<br>4. แยกคอมโพเนนต์ขนาดใหญ่ในโปรเจกต์ Next.js ออกเป็นคอมโพเนนต์ย่อย และตรวจผ่าน tsc, lint และ build ได้</td>
                    </tr>
                    <tr>
                        <td><strong>ด้านเจตคติ (Attitude - A)</strong></td>
                        <td>1. ออกแบบโค้ดให้แต่ละส่วนมีหน้าที่เดียว อ่านง่าย และนำกลับมาใช้ซ้ำได้<br>2. สังเกตผลลัพธ์และข้อความเตือนของ React อย่างละเอียด และปรับปรุงโค้ดทีละขั้นอย่างเป็นระบบ</td>
                    </tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 5</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-5-1">เรื่องที่ 5.1: สถาปัตยกรรมคอมโพเนนต์และกฎของ JSX</a></li>
                    <li><a href="#topic-5-2">เรื่องที่ 5.2: Props และ children — ส่งข้อมูลจากแม่สู่ลูก</a></li>
                    <li><a href="#topic-5-3">เรื่องที่ 5.3: แสดงรายการด้วย key และการแสดงผลตามเงื่อนไข</a></li>
                    <li><a href="#topic-5-4">เรื่องที่ 5.4: State ด้วย useState — Snapshot, Updater และ Immutable Update</a></li>
                    <li><a href="#topic-5-5">เรื่องที่ 5.5: ฟอร์ม Controlled Component และ Type ของ Event</a></li>
                    <li><a href="#topic-5-6">เรื่องที่ 5.6: Lifting State Up และ Derived Data</a></li>
                    <li><a href="#topic-5-7">เรื่องที่ 5.7: วงจรชีวิตคอมโพเนนต์และ useEffect</a></li>
                    <li><a href="#topic-5-8">เรื่องที่ 5.8: useReducer และ useRef</a></li>
                    <li><a href="#topic-5-9">เรื่องที่ 5.9: Context และ Custom Hook</a></li>
                    <li><a href="#topic-5-10">เรื่องที่ 5.10: Server Component และ Client Component ใน Next.js</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: แยกระบบคะแนนนักศึกษาเป็นคอมโพเนนต์ พร้อม useReducer, useEffect และ Context (9 ขั้นตอน)</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#2563eb;">
                <strong>▶ วิธีใช้บทเรียนนี้: ตรวจ Type และรันคอมโพเนนต์ React ได้ทันทีในหน้าเว็บ</strong>
                <p>กล่องโค้ด <strong>TSX (React)</strong> ในส่วนทฤษฎีใช้ React 19 และ TypeScript ตัวจริงเวอร์ชันเดียวกับโปรเจกต์ มีปุ่ม 2 แบบเหมือนหน่วยที่ 4:</p>
                <ul style="margin: 8px 0 8px 20px; line-height: 1.8;">
                    <li><strong style="color:#2563eb;">▶ ตรวจ Type แล้วรัน</strong> — ตรวจโค้ดด้วยนิยาม Type ของ React (<code class="inline-code">@types/react</code>) ก่อน เหมือน <code class="inline-code">tsc</code> และ <code class="inline-code">next build</code> ถ้าผ่านจะแสดงคอมโพเนนต์ที่ <code class="inline-code">export default</code> ในกรอบ <strong>🖥 หน้าจอ (Preview)</strong> ซึ่งคลิกปุ่มและพิมพ์ได้จริง</li>
                    <li><strong style="color:#7c3aed;">⚡ รันแบบ tsx</strong> — ตัด Type ทิ้งแล้วแสดงผลทันทีโดยไม่ตรวจ ใช้เปรียบเทียบว่าถ้าไม่ตรวจ Type จะเกิดอะไรขึ้นตอนผู้ใช้ใช้งานจริง</li>
                </ul>
                <p>ข้อความจาก <code class="inline-code">console.log</code> และคำเตือนของ React จะแสดงในกรอบ Console ใต้หน้าจอ กรอบหน้าจอทำงานใน <strong>โหมดพัฒนา + StrictMode</strong> เหมือน <code class="inline-code">npm run dev</code> ของ Next.js ดังนั้นจะเห็นบางข้อความแสดง 2 ครั้ง (อธิบายในเรื่องที่ 5.4 และ 5.7) <strong>คลิกแก้ไขโค้ดได้เลย</strong> บรรทัดที่ขึ้นต้นด้วย <code class="inline-code">// ❌</code> ให้ลบ <code class="inline-code">//</code> ออกแล้วกดตรวจ Type ถ้าแก้จนสับสนให้กด <strong>↺ คืนค่าเดิม</strong> (การกดครั้งแรกจะโหลดตัวตรวจ TypeScript และ React รวมประมาณ 4 MB จึงอาจรอสักครู่)</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <!-- ===================== 5.1 ===================== -->
                <h4 class="topic-title" id="topic-5-1">เรื่องที่ 5.1: สถาปัตยกรรมคอมโพเนนต์และกฎของ JSX</h4>
                <p>
                    <strong>คอมโพเนนต์ (Component)</strong> คือชิ้นส่วนของหน้าจอที่มีหน้าตาและพฤติกรรมของตัวเอง เช่น แถบเมนู การ์ดสรุปผล หรือแถวรายชื่อ 1 แถว แอปพลิเคชัน React ทั้งหมดประกอบขึ้นจากคอมโพเนนต์ที่ซ้อนกันเป็นต้นไม้ คอมโพเนนต์ที่อยู่ด้านบนเรียกว่า <strong>คอมโพเนนต์แม่ (Parent)</strong> ส่วนที่ถูกใช้ข้างในเรียกว่า <strong>คอมโพเนนต์ลูก (Child)</strong> รูปที่ 5.1 แสดงหน้า <code class="inline-code">/students</code> ที่จะสร้างในปฏิบัติการ เทียบกับต้นไม้คอมโพเนนต์ของหน้านั้น
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit5-component-tree.svg" alt="แผนภาพหน้า students แบ่งเป็นกล่อง Toolbar, SummaryCards, StudentList และ AddStudentForm คู่กับต้นไม้คอมโพเนนต์จาก StudentsPage ลงไปถึง StatCard และ StudentRow" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 5.1:</strong> หน้าจอเดียวกันมองเป็นกล่องซ้อนกัน (ซ้าย) และเป็นต้นไม้คอมโพเนนต์ (ขวา)
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p>หลักในการแบ่งคอมโพเนนต์ที่ใช้ตลอดหน่วยนี้:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="30%">หลักการ</th><th>ความหมาย</th></tr>
                    <tr><td>หน้าที่เดียว (Single Responsibility)</td><td>ถ้าอธิบายคอมโพเนนต์ต้องใช้คำว่า "และ" หลายครั้ง เช่น "ค้นหา และสรุปผล และเพิ่มข้อมูล" แสดงว่าควรแยกออก</td></tr>
                    <tr><td>ใช้ซ้ำได้ (Reusable)</td><td>ส่วนที่หน้าตาเหมือนกันแต่ข้อมูลต่างกัน เช่น การ์ด 4 ใบ หรือแถวรายชื่อ ให้เขียนคอมโพเนนต์เดียวแล้วส่งข้อมูลต่างกันเข้าไป</td></tr>
                    <tr><td>ข้อมูลไหลทางเดียว (One-way Data Flow)</td><td>ข้อมูลส่งจากแม่ลงสู่ลูกผ่าน Props เท่านั้น ทำให้ไล่หาที่มาของข้อมูลได้ง่าย (เรื่องที่ 5.2 และ 5.6)</td></tr>
                </table>
                <p>คอมโพเนนต์เขียนด้วย <strong>JSX</strong> (ในไฟล์ <code class="inline-code">.tsx</code>) ซึ่งหน้าตาคล้าย HTML แต่ที่จริงถูกแปลงเป็นการเรียกฟังก์ชัน JavaScript จึงมีกฎที่ต่างจาก HTML ดังนี้</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="34%">กฎของ JSX</th><th>ตัวอย่างและคำอธิบาย</th></tr>
                    <tr><td>ชื่อคอมโพเนนต์ขึ้นต้นด้วยตัวพิมพ์ใหญ่</td><td><code class="inline-code">&lt;StudentCard /&gt;</code> คือคอมโพเนนต์ ส่วน <code class="inline-code">&lt;div&gt;</code> ตัวพิมพ์เล็กคือแท็ก HTML</td></tr>
                    <tr><td>คืนค่าได้ 1 ก้อน (Root เดียว)</td><td>ถ้ามีหลายแท็กให้ครอบด้วย <code class="inline-code">&lt;div&gt;</code> หรือ Fragment <code class="inline-code">&lt;&gt;...&lt;/&gt;</code> ซึ่งไม่สร้างแท็กเพิ่มในหน้าเว็บ</td></tr>
                    <tr><td>ใช้ <code class="inline-code">className</code> แทน <code class="inline-code">class</code></td><td>เพราะ <code class="inline-code">class</code> เป็นคำสงวนของ JavaScript ทำนองเดียวกับ <code class="inline-code">htmlFor</code> แทน <code class="inline-code">for</code></td></tr>
                    <tr><td>แท็กต้องปิดเสมอ</td><td><code class="inline-code">&lt;img /&gt;</code>, <code class="inline-code">&lt;input /&gt;</code>, <code class="inline-code">&lt;br /&gt;</code></td></tr>
                    <tr><td>ใส่ JavaScript ใน <code class="inline-code">{ }</code></td><td><code class="inline-code">{name}</code>, <code class="inline-code">{score * 2}</code>, <code class="inline-code">{getGrade(score)}</code> ใส่ได้เฉพาะ <em>นิพจน์</em> (Expression) ที่ให้ค่า ใช้ <code class="inline-code">if</code> หรือ <code class="inline-code">for</code> ตรง ๆ ไม่ได้</td></tr>
                    <tr><td>Attribute เขียนแบบ camelCase</td><td><code class="inline-code">onClick</code>, <code class="inline-code">tabIndex</code> และ <code class="inline-code">style</code> รับเป็น Object เช่น <code class="inline-code">style={{ fontSize: 20 }}</code></td></tr>
                </table>
                <p>ทดลองกด <strong style="color:#2563eb;">▶ ตรวจ Type แล้วรัน</strong> จะเห็นคอมโพเนนต์ <code class="inline-code">Greeting</code> ถูกใช้ซ้ำ 2 ครั้ง:</p>
<div class="code-window" data-run-ts="react">
    <div class="code-header">
        <span class="code-lang">TSX (React)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// คอมโพเนนต์ = ฟังก์ชันที่ชื่อขึ้นต้นด้วยตัวพิมพ์ใหญ่ และคืนค่าเป็น JSX
function Greeting() {
  const name = "สมชาย";
  const today = new Date().toLocaleDateString("th-TH", { dateStyle: "long" });
  return (
    &lt;&gt;
      &lt;h3&gt;สวัสดี {name} 👋&lt;/h3&gt;
      &lt;p className="note" style={{ color: "#475569" }}&gt;วันนี้วันที่ {today}&lt;/p&gt;
    &lt;/&gt;
  );
}

// คอมโพเนนต์แม่ เรียกใช้คอมโพเนนต์ลูกเหมือนแท็ก HTML
export default function App() {
  return (
    &lt;div&gt;
      &lt;Greeting /&gt;
      &lt;hr /&gt;
      &lt;Greeting /&gt;
    &lt;/div&gt;
  );
}</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) เปลี่ยน <code class="inline-code">className</code> เป็น <code class="inline-code">class</code> แล้วตรวจ Type จะพบ <code class="inline-code">Property 'class' does not exist on type ... Did you mean 'className'?</code> (2) ลบ <code class="inline-code">&lt;&gt;</code> และ <code class="inline-code">&lt;/&gt;</code> ออก จะพบ <code class="inline-code">JSX expressions must have one parent element.</code> (3) เปลี่ยน <code class="inline-code">&lt;hr /&gt;</code> เป็น <code class="inline-code">&lt;hr&gt;</code> จะพบว่าแท็กไม่ได้ปิด</div>
                <p class="read-more">📚 อ่านเพิ่มเติม (เอกสารทางการ): <a href="https://react.dev/learn/your-first-component" target="_blank" rel="noopener">Your First Component</a> · <a href="https://react.dev/learn/writing-markup-with-jsx" target="_blank" rel="noopener">Writing Markup with JSX</a> · <a href="https://react.dev/learn/thinking-in-react" target="_blank" rel="noopener">Thinking in React</a></p>

                <!-- ===================== 5.2 ===================== -->
                <h4 class="topic-title" id="topic-5-2">เรื่องที่ 5.2: Props และ children — ส่งข้อมูลจากแม่สู่ลูก</h4>
                <p>
                    <strong>Props</strong> (Properties) คือข้อมูลที่คอมโพเนนต์แม่ส่งให้ลูก เขียนเหมือน Attribute ของ HTML เช่น <code class="inline-code">&lt;StudentCard name="มานี" score={68} /&gt;</code> ลูกได้รับเป็น Object 1 ก้อน นิยมแยกค่าออกมาด้วย Destructuring ในวงเล็บของฟังก์ชัน ใน TypeScript กำหนดรูปร่างของ Props ด้วย <code class="inline-code">interface</code> (ทบทวนหน่วยที่ 4) ทำให้ส่งผิดชนิดหรือลืมส่งถูกตรวจพบทันที
                </p>
                <p><strong>กฎสำคัญ: Props อ่านได้อย่างเดียว (Read-only)</strong> ลูกห้ามแก้ค่า Props ที่ได้รับ ถ้าข้อมูลต้องเปลี่ยน คนที่เป็นเจ้าของข้อมูล (แม่) ต้องเป็นคนเปลี่ยน แล้วส่งค่าใหม่ลงมา</p>
<div class="code-window" data-run-ts="react">
    <div class="code-header">
        <span class="code-lang">TSX (React)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>interface StudentCardProps {
  name: string;
  score: number;
  note?: string; // ? = ไม่ส่งมาก็ได้
}

// รับ Props ด้วย Destructuring และกำหนดค่าเริ่มต้นให้ note
function StudentCard({ name, score, note = "-" }: StudentCardProps) {
  return (
    &lt;p&gt;
      &lt;strong&gt;{name}&lt;/strong&gt; ได้ {score} คะแนน ({score &gt;= 50 ? "ผ่าน" : "ไม่ผ่าน"}) หมายเหตุ: {note}
    &lt;/p&gt;
  );
}

export default function App() {
  return (
    &lt;div&gt;
      &lt;StudentCard name="สมชาย ใจดี" score={85} /&gt;
      &lt;StudentCard name="มานี มีนา" score={42} note="ส่งงานช้า" /&gt;
    &lt;/div&gt;
  );
}

// ❌ ลองลบ // ทีละบรรทัดแล้วตรวจ Type
// const test1 = &lt;StudentCard name="ปิติ ชูใจ" score="76" /&gt;;
// const test2 = &lt;StudentCard name="ปิติ ชูใจ" /&gt;;
// const test3 = &lt;StudentCard name="ปิติ ชูใจ" score={76} grade="3" /&gt;;</pre>
</div>
                <div class="try-hint">🔍 <strong>สังเกต:</strong> test1 ส่งข้อความ <code class="inline-code">"76"</code> แทนตัวเลข (<code class="inline-code">TS2322</code>) test2 ลืมส่ง score (<code class="inline-code">Property 'score' is missing ... TS2741</code>) test3 ส่ง Prop ที่ไม่มีใน Interface (<code class="inline-code">Property 'grade' does not exist ...</code>) ถ้าไม่ตรวจ Type คอมโพเนนต์จะได้รับข้อความ "76" แทนตัวเลข และถ้านำไปบวก เช่น <code class="inline-code">score + 5</code> จะได้ <code class="inline-code">765</code> แบบเดียวกับปัญหาในหน่วยที่ 3</div>
                <p>
                    Prop พิเศษชื่อ <code class="inline-code">children</code> คือสิ่งที่เขียนไว้ <strong>ระหว่างแท็กเปิดและแท็กปิด</strong> ของคอมโพเนนต์ ทำให้สร้างคอมโพเนนต์ "กรอบ" ที่ใส่เนื้อหาอะไรก็ได้ เช่น การ์ด กล่องแจ้งเตือน หรือ Layout (ไฟล์ <code class="inline-code">app/layout.tsx</code> ของ Next.js รับ <code class="inline-code">children</code> แบบนี้) Type ของ children คือ <code class="inline-code">ReactNode</code> ซึ่งครอบคลุม JSX ข้อความ ตัวเลข และ Array
                </p>
<div class="code-window" data-run-ts="react">
    <div class="code-header">
        <span class="code-lang">TSX (React)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import type { ReactNode } from "react";

interface CardProps {
  title: string;
  children: ReactNode; // เนื้อหาที่อยู่ระหว่าง &lt;Card&gt; ... &lt;/Card&gt;
}

function Card({ title, children }: CardProps) {
  return (
    &lt;section style={{ border: "1px solid #cbd5e1", borderRadius: 8, padding: 12, marginBottom: 10 }}&gt;
      &lt;h3&gt;{title}&lt;/h3&gt;
      {children}
    &lt;/section&gt;
  );
}

export default function App() {
  return (
    &lt;&gt;
      &lt;Card title="📢 ประกาศ"&gt;
        &lt;p&gt;สอบกลางภาคสัปดาห์ที่ 9 ห้อง 501&lt;/p&gt;
      &lt;/Card&gt;
      &lt;Card title="🔗 แหล่งเรียนรู้"&gt;
        &lt;ul&gt;
          &lt;li&gt;react.dev&lt;/li&gt;
          &lt;li&gt;nextjs.org&lt;/li&gt;
        &lt;/ul&gt;
      &lt;/Card&gt;
    &lt;/&gt;
  );
}</pre>
</div>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit5-data-flow.svg" alt="แผนภาพซ้าย: StudentBoard ส่ง Props ลงไปให้ StudentRow และ StudentRow เรียก Callback onDelete ขึ้นมา แผนภาพขวา: เปรียบเทียบการส่ง passScore ผ่าน Props ทุกชั้น กับการใช้ Context" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 5.2:</strong> ข้อมูลไหลลงทาง Props เหตุการณ์ไหลขึ้นทาง Callback (ซ้าย) และ Context สำหรับค่าที่ต้องใช้หลายชั้น (ขวา)
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://react.dev/learn/passing-props-to-a-component" target="_blank" rel="noopener">Passing Props to a Component</a> · <a href="https://react.dev/learn/typescript" target="_blank" rel="noopener">Using TypeScript</a></p>

                <!-- ===================== 5.3 ===================== -->
                <h4 class="topic-title" id="topic-5-3">เรื่องที่ 5.3: แสดงรายการด้วย key และการแสดงผลตามเงื่อนไข</h4>
                <p>
                    ข้อมูลส่วนใหญ่มาเป็น Array การแสดงรายการใช้ <code class="inline-code">.map()</code> แปลงข้อมูลแต่ละตัวเป็น JSX (ทบทวน Array Methods ในหน่วยที่ 3) ทุกรายการต้องมี <strong><code class="inline-code">key</code></strong> ที่ไม่ซ้ำกันและไม่เปลี่ยนไปมา เพื่อให้ React รู้ว่ารายการใดถูกเพิ่ม ลบ หรือสลับตำแหน่ง แล้วแก้หน้าจอเฉพาะรายการนั้น ควรใช้รหัสจากข้อมูล เช่น <code class="inline-code">key={s.id}</code> <strong>ไม่ควรใช้ลำดับ (index)</strong> ถ้ารายการถูกลบหรือเรียงใหม่ได้ เพราะลำดับจะเลื่อนตาม ทำให้ React จับคู่ผิดรายการ
                </p>
                <p>การแสดงผลตามเงื่อนไข (Conditional Rendering) มี 3 รูปแบบที่ใช้บ่อย:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="34%">รูปแบบ</th><th>ใช้เมื่อ</th></tr>
                    <tr><td><code class="inline-code">if (...) return &lt;A /&gt;;</code><br>(Early Return)</td><td>แสดงทั้งคอมโพเนนต์ต่างกันไปเลย เช่น กำลังโหลด / ไม่มีข้อมูล / มีข้อมูล</td></tr>
                    <tr><td><code class="inline-code">{cond ? &lt;A /&gt; : &lt;B /&gt;}</code></td><td>เลือก 1 ใน 2 อย่างภายใน JSX</td></tr>
                    <tr><td><code class="inline-code">{cond &amp;&amp; &lt;A /&gt;}</code></td><td>แสดงหรือไม่แสดง <strong>ระวัง:</strong> ถ้า cond เป็นเลข 0 React จะแสดง "0" บนหน้าจอ ให้เขียน <code class="inline-code">{list.length &gt; 0 &amp;&amp; ...}</code></td></tr>
                </table>
<div class="code-window" data-run-ts="react">
    <div class="code-header">
        <span class="code-lang">TSX (React)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>interface Student {
  id: number;
  name: string;
  score: number;
}

const students: Student[] = [
  { id: 1, name: "สมชาย ใจดี", score: 85 },
  { id: 2, name: "มานี มีนา", score: 68 },
  { id: 3, name: "ปิติ ชูใจ", score: 42 },
];

// Early Return: คืน JSX คนละแบบตามคะแนน
function Badge({ score }: { score: number }) {
  if (score &gt;= 80) return &lt;strong style={{ color: "#15803d" }}&gt;ดีมาก&lt;/strong&gt;;
  return score &gt;= 50 ? &lt;span&gt;ผ่าน&lt;/span&gt; : &lt;span style={{ color: "#b91c1c" }}&gt;ไม่ผ่าน&lt;/span&gt;;
}

export default function App() {
  const passed = students.filter((s) =&gt; s.score &gt;= 50);
  return (
    &lt;div&gt;
      &lt;ul&gt;
        {students.map((s) =&gt; (
          &lt;li key={s.id}&gt;
            {s.name} — {s.score} คะแนน &lt;Badge score={s.score} /&gt;
          &lt;/li&gt;
        ))}
      &lt;/ul&gt;
      &lt;p&gt;ผ่าน {passed.length} จาก {students.length} คน&lt;/p&gt;
      {passed.length === students.length &amp;&amp; &lt;p&gt;🎉 ผ่านทุกคน&lt;/p&gt;}
      {students.length === 0 ? &lt;p&gt;ยังไม่มีข้อมูล&lt;/p&gt; : null}
    &lt;/div&gt;
  );
}</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> ลบ <code class="inline-code">key={s.id}</code> ออกแล้วรัน หน้าจอยังแสดงได้ แต่ Console จะมีคำเตือน <code class="inline-code">Each child in a list should have a unique "key" prop.</code> ต่อมาแก้คะแนนของปิติเป็น 50 จะเห็นข้อความ 🎉 ผ่านทุกคน</div>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://react.dev/learn/rendering-lists" target="_blank" rel="noopener">Rendering Lists</a> · <a href="https://react.dev/learn/conditional-rendering" target="_blank" rel="noopener">Conditional Rendering</a></p>

                <!-- ===================== 5.4 ===================== -->
                <h4 class="topic-title" id="topic-5-4">เรื่องที่ 5.4: State ด้วย useState — Snapshot, Updater และ Immutable Update</h4>
                <p>
                    <strong>State</strong> คือ "ความจำ" ของคอมโพเนนต์ ใช้เก็บข้อมูลที่เปลี่ยนได้ระหว่างใช้งาน เช่น ค่าในช่องค้นหา หรือรายชื่อที่เพิ่มเข้ามา ตัวแปรธรรมดาใช้แทนไม่ได้ด้วย 2 เหตุผล คือ ค่าจะหายทุกครั้งที่ฟังก์ชันคอมโพเนนต์ถูกเรียกใหม่ และการเปลี่ยนค่าตัวแปรไม่ได้บอก React ให้วาดหน้าจอใหม่
                </p>
                <p>
                    <code class="inline-code">const [count, setCount] = useState(0);</code> คืนค่า 2 อย่าง คือค่าปัจจุบัน และฟังก์ชันสำหรับเปลี่ยนค่า เมื่อเรียก <code class="inline-code">setCount</code> React จะทำงาน 3 ขั้นดังรูปที่ 5.3 คือ <strong>Trigger</strong> (ขอ Render ใหม่) → <strong>Render</strong> (เรียกฟังก์ชันคอมโพเนนต์อีกครั้ง) → <strong>Commit</strong> (แก้ DOM เฉพาะจุดที่ต่างไป) ชื่อ Hook ทุกตัวขึ้นต้นด้วย <code class="inline-code">use</code> และมี <strong>กฎของ Hook</strong> 2 ข้อ: เรียกได้เฉพาะในคอมโพเนนต์หรือ Custom Hook และต้องเรียกที่ระดับบนสุดของฟังก์ชันเท่านั้น ห้ามเรียกใน <code class="inline-code">if</code>, ลูป หรือหลัง <code class="inline-code">return</code> เพราะ React จำ State ได้จาก "ลำดับการเรียก"
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit5-render-cycle.svg" alt="แผนภาพขั้นตอน Trigger, Render, Commit และ Effect และตัวอย่างเปรียบเทียบการเรียก setCount(count + 1) สามครั้งได้ 1 กับ Updater Function ได้ 3" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 5.3:</strong> ขั้นตอนเมื่อ State เปลี่ยน และความต่างของ State Snapshot กับ Updater Function
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p>
                    ค่า State ในแต่ละรอบ Render เป็น <strong>ภาพถ่าย (Snapshot)</strong> ที่ไม่เปลี่ยนจนกว่าจะถึงรอบถัดไป การเรียก <code class="inline-code">setCount(count + 1)</code> 3 ครั้งติดกันจึงเท่ากับ <code class="inline-code">setCount(1)</code> 3 ครั้ง ถ้าค่าใหม่ต้องคำนวณจากค่าเดิม ให้ส่ง <strong>Updater Function</strong> <code class="inline-code">setCount((c) =&gt; c + 1)</code> ซึ่ง React จะส่งค่าล่าสุดในคิวมาให้เสมอ ทดลองกดทั้งสองปุ่มแล้วเปรียบเทียบ:
                </p>
<div class="code-window" data-run-ts="react">
    <div class="code-header">
        <span class="code-lang">TSX (React)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import { useState } from "react";

export default function Counter() {
  const [count, setCount] = useState(0); // TypeScript อนุมานว่า count เป็น number
  console.log("Render: count =", count);

  function addThreeSnapshot() {
    setCount(count + 1);
    setCount(count + 1);
    setCount(count + 1);
    console.log("หลังเรียก setCount ทันที count ยังเป็น", count);
  }

  function addThreeUpdater() {
    setCount((c) =&gt; c + 1);
    setCount((c) =&gt; c + 1);
    setCount((c) =&gt; c + 1);
  }

  function typeTest() {
    // ❌ setCount("10");
  }

  return (
    &lt;div&gt;
      &lt;h3&gt;count = {count}&lt;/h3&gt;
      &lt;button onClick={() =&gt; setCount(count + 1)}&gt;+1&lt;/button&gt;
      &lt;button onClick={addThreeSnapshot}&gt;+3 แบบ count + 1&lt;/button&gt;
      &lt;button onClick={addThreeUpdater}&gt;+3 แบบ Updater&lt;/button&gt;
      &lt;button onClick={() =&gt; setCount(0)}&gt;รีเซ็ต&lt;/button&gt;
    &lt;/div&gt;
  );
}</pre>
</div>
                <div class="try-hint">🔍 <strong>สังเกต:</strong> ปุ่ม "+3 แบบ count + 1" เพิ่มได้ทีละ 1 และ Console แสดงค่าเดิมหลังเรียก setCount ส่วนปุ่ม Updater เพิ่มได้ 3 จริง ข้อความ <code class="inline-code">Render: count = ...</code> แสดง 2 ครั้งต่อ 1 รอบ เพราะ <strong>StrictMode</strong> ในโหมดพัฒนาจะเรียกฟังก์ชันคอมโพเนนต์ซ้ำเพื่อตรวจว่าเป็น Pure Function (ให้ผลเหมือนเดิมทุกครั้ง) เมื่อ Build จริงจะเหลือครั้งเดียว ลองลบ <code class="inline-code">// ❌</code> ใน typeTest แล้วตรวจ Type: <code class="inline-code">setCount</code> รับได้เฉพาะ number</div>
                <p>
                    State ที่เป็น Object หรือ Array ต้องอัปเดตแบบ <strong>Immutable</strong> คือ <strong>สร้างของใหม่แทนการแก้ของเดิม</strong> เพราะ React เปรียบเทียบด้วย <code class="inline-code">Object.is(เดิม, ใหม่)</code> ถ้าส่ง Array ตัวเดิมที่ถูก <code class="inline-code">push</code> แล้ว React เห็นว่าเป็นตัวเดียวกันจึงไม่ Render ใหม่ รูปแบบที่ใช้บ่อยคือ Spread Syntax และ Array Methods ที่คืน Array ใหม่ (ทบทวนหน่วยที่ 3)
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="20%">ต้องการ</th><th width="40%">✔ สร้างของใหม่</th><th>✖ แก้ของเดิม (ห้ามใช้กับ State)</th></tr>
                    <tr><td>เพิ่ม</td><td><code class="inline-code">[...list, item]</code></td><td><code class="inline-code">list.push(item)</code></td></tr>
                    <tr><td>ลบ</td><td><code class="inline-code">list.filter((x) =&gt; x.id !== id)</code></td><td><code class="inline-code">list.splice(i, 1)</code></td></tr>
                    <tr><td>แก้ 1 รายการ</td><td><code class="inline-code">list.map((x) =&gt; x.id === id ? { ...x, done: true } : x)</code></td><td><code class="inline-code">list[i].done = true</code></td></tr>
                    <tr><td>เรียงลำดับ</td><td><code class="inline-code">[...list].sort(...)</code> หรือ <code class="inline-code">list.toSorted(...)</code></td><td><code class="inline-code">list.sort(...)</code></td></tr>
                    <tr><td>แก้ Object</td><td><code class="inline-code">{ ...user, name: "ใหม่" }</code></td><td><code class="inline-code">user.name = "ใหม่"</code></td></tr>
                </table>
<div class="code-window" data-run-ts="react">
    <div class="code-header">
        <span class="code-lang">TSX (React)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import { useState } from "react";

interface Todo {
  id: number;
  text: string;
  done: boolean;
}

export default function TodoList() {
  // Array ว่างหรือข้อมูลซับซ้อน ให้ระบุ Generic เพื่อบอกชนิดของ State
  const [todos, setTodos] = useState&lt;Todo[]&gt;([
    { id: 1, text: "อ่านเรื่องที่ 5.4", done: true },
    { id: 2, text: "ทำปฏิบัติการหน่วยที่ 5", done: false },
  ]);

  function add() {
    setTodos([...todos, { id: Date.now(), text: `งานใหม่ #${todos.length + 1}`, done: false }]);
  }
  function toggle(id: number) {
    setTodos(todos.map((t) =&gt; (t.id === id ? { ...t, done: !t.done } : t)));
  }
  function remove(id: number) {
    setTodos(todos.filter((t) =&gt; t.id !== id));
  }
  function addWrong() {
    todos.push({ id: Date.now(), text: "เพิ่มแบบ push", done: false });
    setTodos(todos); // Array ตัวเดิม → React ไม่ Render ใหม่
    console.log("push แล้ว todos มี", todos.length, "รายการ แต่หน้าจอไม่เปลี่ยน");
  }
  function typeTest() {
    // ❌ setTodos([...todos, { id: 3, text: "ลืมใส่ done" }]);
  }

  return (
    &lt;div&gt;
      &lt;ul&gt;
        {todos.map((t) =&gt; (
          &lt;li key={t.id}&gt;
            &lt;label&gt;
              &lt;input type="checkbox" checked={t.done} onChange={() =&gt; toggle(t.id)} /&gt;{" "}
              &lt;span style={{ textDecoration: t.done ? "line-through" : "none" }}&gt;{t.text}&lt;/span&gt;
            &lt;/label&gt;{" "}
            &lt;button onClick={() =&gt; remove(t.id)}&gt;ลบ&lt;/button&gt;
          &lt;/li&gt;
        ))}
      &lt;/ul&gt;
      &lt;button onClick={add}&gt;+ เพิ่ม (สร้าง Array ใหม่)&lt;/button&gt;
      &lt;button onClick={addWrong}&gt;+ เพิ่มแบบผิด (push)&lt;/button&gt;
      &lt;p&gt;เสร็จแล้ว {todos.filter((t) =&gt; t.done).length}/{todos.length} งาน&lt;/p&gt;
    &lt;/div&gt;
  );
}</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> กด "+ เพิ่มแบบผิด (push)" 2 ครั้ง หน้าจอไม่เปลี่ยน แล้วกดติ๊กงานใดก็ได้ รายการที่ push ไว้จะโผล่ขึ้นมาพร้อมกันทันที นี่คือบั๊กที่หาสาเหตุยากในงานจริง</div>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://react.dev/learn/state-a-components-memory" target="_blank" rel="noopener">State: A Component's Memory</a> · <a href="https://react.dev/learn/state-as-a-snapshot" target="_blank" rel="noopener">State as a Snapshot</a> · <a href="https://react.dev/learn/updating-arrays-in-state" target="_blank" rel="noopener">Updating Arrays in State</a> · <a href="https://react.dev/reference/rules/rules-of-hooks" target="_blank" rel="noopener">Rules of Hooks</a></p>

                <!-- ===================== 5.5 ===================== -->
                <h4 class="topic-title" id="topic-5-5">เรื่องที่ 5.5: ฟอร์ม Controlled Component และ Type ของ Event</h4>
                <p>
                    ในหน่วยที่ 3 อ่านค่าจากช่องกรอกด้วย <code class="inline-code">input.value</code> ส่วนใน React นิยมใช้ <strong>Controlled Component</strong> คือให้ State เป็นเจ้าของค่า ช่องกรอกแสดงค่าจาก State (<code class="inline-code">value={name}</code>) และทุกครั้งที่พิมพ์จะเรียก <code class="inline-code">onChange</code> เพื่อเปลี่ยน State ข้อดีคือค่าในหน้าจอกับในโปรแกรมตรงกันเสมอ จึงตรวจสอบ นับตัวอักษร หรือล้างช่องกรอกได้ทันที
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="38%">Type ของ Event (import จาก "react")</th><th>ใช้กับ</th></tr>
                    <tr><td><code class="inline-code">ChangeEvent&lt;HTMLInputElement&gt;</code></td><td><code class="inline-code">onChange</code> ของ <code class="inline-code">&lt;input&gt;</code> อ่านค่าด้วย <code class="inline-code">e.target.value</code> (ข้อความเสมอ) หรือ <code class="inline-code">e.target.checked</code></td></tr>
                    <tr><td><code class="inline-code">ChangeEvent&lt;HTMLSelectElement&gt;</code></td><td><code class="inline-code">onChange</code> ของ <code class="inline-code">&lt;select&gt;</code></td></tr>
                    <tr><td><code class="inline-code">FormEvent&lt;HTMLFormElement&gt;</code></td><td><code class="inline-code">onSubmit</code> ของ <code class="inline-code">&lt;form&gt;</code> ต้องเรียก <code class="inline-code">e.preventDefault()</code> ไม่ให้เบราว์เซอร์โหลดหน้าใหม่</td></tr>
                    <tr><td><code class="inline-code">MouseEvent&lt;HTMLButtonElement&gt;</code></td><td><code class="inline-code">onClick</code> ของปุ่ม (ส่วนมากไม่ต้องใช้ e จึงเขียน <code class="inline-code">() =&gt; ...</code>)</td></tr>
                </table>
                <p>ถ้าเขียน Arrow Function ไว้ใน JSX โดยตรง เช่น <code class="inline-code">onChange={(e) =&gt; setLevel(e.target.value)}</code> TypeScript อนุมาน Type ของ <code class="inline-code">e</code> ให้เอง ต้องระบุเองเฉพาะเมื่อแยกเป็นฟังก์ชันข้างนอก</p>
<div class="code-window" data-run-ts="react">
    <div class="code-header">
        <span class="code-lang">TSX (React)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import { useState, type ChangeEvent, type FormEvent } from "react";

export default function SignupForm() {
  const [name, setName] = useState("");
  const [level, setLevel] = useState("ปวช.");
  const [agree, setAgree] = useState(false);
  const [message, setMessage] = useState("");

  // แยกฟังก์ชันออกมา จึงต้องระบุ Type ของ Event เอง
  function handleName(e: ChangeEvent&lt;HTMLInputElement&gt;) {
    setName(e.target.value);
  }

  function handleSubmit(e: FormEvent&lt;HTMLFormElement&gt;) {
    e.preventDefault(); // ไม่ให้เบราว์เซอร์โหลดหน้าใหม่
    if (name.trim() === "") {
      setMessage("⚠️ กรุณากรอกชื่อ");
      return;
    }
    console.log("ส่งข้อมูล:", { name: name.trim(), level, agree });
    setMessage(`✔ ลงทะเบียน ${name.trim()} ระดับ ${level} เรียบร้อย`);
    setName(""); // Controlled: ล้างช่องกรอกด้วยการเปลี่ยน State
  }

  return (
    &lt;form onSubmit={handleSubmit}&gt;
      &lt;p&gt;
        &lt;input value={name} onChange={handleName} placeholder="ชื่อ-นามสกุล" /&gt; ({name.length} ตัวอักษร)
      &lt;/p&gt;
      &lt;p&gt;
        &lt;select value={level} onChange={(e) =&gt; setLevel(e.target.value)}&gt;
          &lt;option&gt;ปวช.&lt;/option&gt;
          &lt;option&gt;ปวส.&lt;/option&gt;
        &lt;/select&gt;
        &lt;label&gt;
          &lt;input type="checkbox" checked={agree} onChange={(e) =&gt; setAgree(e.target.checked)} /&gt; ยอมรับเงื่อนไข
        &lt;/label&gt;
      &lt;/p&gt;
      &lt;button type="submit" disabled={!agree}&gt;ลงทะเบียน&lt;/button&gt;
      &lt;p&gt;{message}&lt;/p&gt;
    &lt;/form&gt;
  );
}

// ❌ ลองลบ // แล้วตรวจ Type: e.target.value เป็นข้อความ แต่ agree เป็น boolean
// const wrong = (e: ChangeEvent&lt;HTMLInputElement&gt;, setAgree: (v: boolean) =&gt; void) =&gt; setAgree(e.target.value);</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> ลบ <code class="inline-code">onChange={handleName}</code> ออกแล้วรัน จะพิมพ์ในช่องชื่อไม่ได้ (ช่องกรอกถูกควบคุมด้วย State ที่ไม่เคยเปลี่ยน) และ Console เตือนว่า <code class="inline-code">You provided a `value` prop to a form field without an `onChange` handler.</code></div>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://react.dev/learn/responding-to-events" target="_blank" rel="noopener">Responding to Events</a> · <a href="https://react.dev/reference/react-dom/components/input" target="_blank" rel="noopener">&lt;input&gt; (Controlled inputs)</a></p>

                <!-- ===================== 5.6 ===================== -->
                <h4 class="topic-title" id="topic-5-6">เรื่องที่ 5.6: Lifting State Up และ Derived Data</h4>
                <p>
                    เมื่อคอมโพเนนต์พี่น้อง 2 ตัวต้องใช้ข้อมูลเดียวกัน เช่น ช่องค้นหา (<code class="inline-code">SearchBox</code>) กับรายชื่อ (<code class="inline-code">StudentRow</code>) ให้ <strong>ยก State ขึ้นไปไว้ที่แม่ที่ใกล้ที่สุดซึ่งครอบทั้งสองตัว (Lifting State Up)</strong> แล้วส่งค่าลงไปทาง Props ส่วนลูกที่ต้องการเปลี่ยนค่า แม่จะส่ง <strong>Callback Prop</strong> (ฟังก์ชัน) ลงไปให้เรียก ตั้งชื่อตามธรรมเนียมว่า <code class="inline-code">onสิ่งที่เกิดขึ้น</code> เช่น <code class="inline-code">onDelete</code>, <code class="inline-code">onQueryChange</code> นี่คือหลัก <strong>"Data down, events up"</strong> ในรูปที่ 5.2
                </p>
                <p>
                    ข้อมูลที่ <strong>คำนวณได้จาก State หรือ Props ที่มีอยู่แล้ว</strong> เช่น รายชื่อหลังกรอง ค่าเฉลี่ย หรือจำนวนคนผ่าน ไม่ต้องเก็บเป็น State เพิ่ม ให้คำนวณใหม่ทุกครั้งที่ Render (เรียกว่า <strong>Derived Data</strong>) เพราะถ้าเก็บซ้ำ 2 ที่ ต้องคอยอัปเดตให้ตรงกันเองและมักลืม
                </p>
<div class="code-window" data-run-ts="react">
    <div class="code-header">
        <span class="code-lang">TSX (React)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import { useState } from "react";

interface Student {
  id: number;
  name: string;
  score: number;
}

// ลูก 1: ไม่มี State ค่ามาจากแม่ และแจ้งแม่ผ่าน Callback
function SearchBox({ query, onQueryChange }: { query: string; onQueryChange: (value: string) =&gt; void }) {
  return &lt;input value={query} onChange={(e) =&gt; onQueryChange(e.target.value)} placeholder="🔍 ค้นหาชื่อ..." /&gt;;
}

// ลูก 2: แจ้งแม่ว่าผู้ใช้ต้องการลบ แต่ไม่ลบเอง
function StudentRow({ student, onDelete }: { student: Student; onDelete: (id: number) =&gt; void }) {
  return (
    &lt;li&gt;
      {student.name} ({student.score}) &lt;button onClick={() =&gt; onDelete(student.id)}&gt;✕&lt;/button&gt;
    &lt;/li&gt;
  );
}

// แม่: เป็นเจ้าของ State ทั้งสองตัว
export default function Board() {
  const [students, setStudents] = useState&lt;Student[]&gt;([
    { id: 1, name: "สมชาย ใจดี", score: 85 },
    { id: 2, name: "มานี มีนา", score: 68 },
    { id: 3, name: "ปิติ ชูใจ", score: 42 },
    { id: 4, name: "ชูใจ เรียนดี", score: 91 },
  ]);
  const [query, setQuery] = useState("");

  // Derived Data: คำนวณใหม่ทุก Render ไม่ต้องเก็บเป็น State
  const visible = students.filter((s) =&gt; s.name.includes(query.trim()));
  const average = visible.length === 0 ? 0 : visible.reduce((sum, s) =&gt; sum + s.score, 0) / visible.length;

  function handleDelete(id: number) {
    console.log("แม่ได้รับคำขอลบ id =", id);
    setStudents(students.filter((s) =&gt; s.id !== id));
  }

  return (
    &lt;div&gt;
      &lt;SearchBox query={query} onQueryChange={setQuery} /&gt;
      &lt;ul&gt;
        {visible.map((s) =&gt; (
          &lt;StudentRow key={s.id} student={s} onDelete={handleDelete} /&gt;
        ))}
      &lt;/ul&gt;
      &lt;p&gt;แสดง {visible.length} คน คะแนนเฉลี่ย {average.toFixed(1)}&lt;/p&gt;
    &lt;/div&gt;
  );
}

// ❌ ลองลบ // แล้วตรวจ Type: Callback ต้องรับ id เป็น number ตามที่ StudentRow กำหนด
// const wrong = &lt;StudentRow student={{ id: 9, name: "ทดสอบ", score: 0 }} onDelete={(id: string) =&gt; console.log(id.toUpperCase())} /&gt;;</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> พิมพ์ "ใจ" ในช่องค้นหา แล้วลบคนหนึ่งออก จะเห็นว่ารายชื่อ จำนวน และค่าเฉลี่ยตรงกันเสมอ โดยไม่ต้องเขียนโค้ดอัปเดตค่าเฉลี่ยเลย</div>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://react.dev/learn/sharing-state-between-components" target="_blank" rel="noopener">Sharing State Between Components</a> · <a href="https://react.dev/learn/choosing-the-state-structure" target="_blank" rel="noopener">Choosing the State Structure</a></p>

                <!-- ===================== 5.7 ===================== -->
                <h4 class="topic-title" id="topic-5-7">เรื่องที่ 5.7: วงจรชีวิตคอมโพเนนต์และ useEffect</h4>
                <p>
                    คอมโพเนนต์ทุกตัวมี <strong>วงจรชีวิต (Lifecycle)</strong> 3 ช่วงดังรูปที่ 5.4 คือ <strong>Mount</strong> (ถูกแสดงบนหน้าจอครั้งแรก) <strong>Update</strong> (Render ใหม่เพราะ State หรือ Props เปลี่ยน) และ <strong>Unmount</strong> (ถูกนำออกจากหน้าจอ) การ Render ต้องเป็นการคำนวณ JSX อย่างเดียว ส่วนงานที่ต้องติดต่อกับ "โลกภายนอก React" เช่น โหลดข้อมูลจาก API ตั้งเวลา หรือเชื่อมต่อ WebSocket เรียกว่า <strong>Side Effect</strong> ให้เขียนใน <code class="inline-code">useEffect</code> ซึ่งทำงาน <strong>หลัง</strong> หน้าจออัปเดตแล้ว
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit5-lifecycle.svg" alt="แผนภาพช่วง Mount, Update และ Unmount พร้อมตำแหน่งที่ Effect และ Cleanup ทำงาน ตารางความหมายของ Dependency Array และผล Console จริงของ Strict Mode" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 5.4:</strong> วงจรชีวิตคอมโพเนนต์ จังหวะที่ Effect และ Cleanup ทำงาน และผลของ Strict Mode ในโหมดพัฒนา
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้ (ข้อความ Console จากปฏิบัติการจริง)</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p>
                    <code class="inline-code">useEffect(ฟังก์ชัน, [ค่าที่ขึ้นต่อ])</code> — Array ตัวที่สองเรียกว่า <strong>Dependency Array</strong> บอกว่า Effect ต้องทำงานใหม่เมื่อค่าใดเปลี่ยน ทุกค่าจาก Props หรือ State ที่ใช้ใน Effect ต้องอยู่ใน Array นี้ (ESLint ของ Next.js จะเตือนถ้าขาด) ถ้า Effect เริ่มงานที่ค้างอยู่ได้ เช่น ตัวตั้งเวลาหรือคำขอเครือข่าย ให้ <code class="inline-code">return</code> ฟังก์ชัน <strong>Cleanup</strong> สำหรับยกเลิกงานนั้น React จะเรียก Cleanup ก่อน Effect รอบใหม่ และตอน Unmount
                </p>
<div class="code-window" data-run-ts="react">
    <div class="code-header">
        <span class="code-lang">TSX (React)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import { useEffect, useState } from "react";

function Clock() {
  const [now, setNow] = useState(() =&gt; new Date()); // ส่งฟังก์ชัน = คำนวณค่าเริ่มต้นครั้งเดียว

  useEffect(() =&gt; {
    console.log("▶ Clock Effect: เริ่มตั้งเวลา (Mount)");
    const id = setInterval(() =&gt; setNow(new Date()), 1000);
    return () =&gt; {
      console.log("↺ Clock Cleanup: ยกเลิกตัวตั้งเวลา (Unmount)");
      clearInterval(id);
    };
  }, []); // [] = ทำงานครั้งเดียวตอน Mount

  return &lt;p&gt;⏰ {now.toLocaleTimeString("th-TH")}&lt;/p&gt;;
}

export default function App() {
  const [show, setShow] = useState(true);
  const [title, setTitle] = useState("หน่วยที่ 5");

  useEffect(() =&gt; {
    console.log(`▶ Effect [title]: หัวข้อเปลี่ยนเป็น "${title}"`);
  }, [title]); // ทำงานตอน Mount และทุกครั้งที่ title เปลี่ยน

  return (
    &lt;div&gt;
      &lt;p&gt;
        หัวข้อ: &lt;input value={title} onChange={(e) =&gt; setTitle(e.target.value)} /&gt;
      &lt;/p&gt;
      &lt;button onClick={() =&gt; setShow(!show)}&gt;{show ? "ซ่อนนาฬิกา (Unmount)" : "แสดงนาฬิกา (Mount)"}&lt;/button&gt;
      {show &amp;&amp; &lt;Clock /&gt;}
    &lt;/div&gt;
  );
}</pre>
</div>
                <div class="try-hint">🔍 <strong>สังเกต:</strong> ทันทีที่รันจะเห็น <code class="inline-code">▶ Effect → ↺ Cleanup → ▶ Effect</code> เพราะ <strong>StrictMode จงใจ Mount → Unmount → Mount ซ้ำ 1 รอบ</strong> ในโหมดพัฒนา เพื่อตรวจว่า Cleanup ยกเลิกงานได้ครบ (ถ้าไม่มี Cleanup จะมีตัวตั้งเวลา 2 ตัวทำงานซ้อนกัน) จากนั้นกดซ่อน/แสดงนาฬิกา และพิมพ์ในช่องหัวข้อ <strong>ลองทำ:</strong> ลบ <code class="inline-code">, []</code> ของ Clock ออก Effect จะทำงานทุกวินาที เพราะ setNow ทำให้ Render ใหม่ทุกวินาที</div>
                <p>
                    งานที่พบบ่อยที่สุดของ Effect คือ <strong>โหลดข้อมูล</strong> ปัญหาที่ต้องระวังคือ <strong>Race Condition</strong>: ถ้าผู้ใช้เปลี่ยนตัวเลือกเร็ว คำขอเก่าที่ตอบกลับช้ากว่าอาจเขียนทับข้อมูลใหม่ วิธีแก้มาตรฐานคือสร้าง <code class="inline-code">AbortController</code> แล้วยกเลิกคำขอเก่าใน Cleanup (เทคนิคเดียวกับที่ใช้ในปฏิบัติการขั้นตอนที่ 7) ตัวอย่างนี้จำลอง API ที่ตอบกลับช้าแบบสุ่ม 0.3–1.5 วินาที:
                </p>
<div class="code-window" data-run-ts="react">
    <div class="code-header">
        <span class="code-lang">TSX (React)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import { useEffect, useState } from "react";

const names = ["", "สมชาย ใจดี", "มานี มีนา", "ปิติ ชูใจ", "ชูใจ เรียนดี"];

// จำลอง fetch: ตอบกลับช้าแบบสุ่ม และยกเลิกได้ด้วย AbortSignal
function fakeFetchStudent(id: number, signal: AbortSignal): Promise&lt;string&gt; {
  return new Promise((resolve, reject) =&gt; {
    const timer = setTimeout(() =&gt; resolve(names[id]), 300 + Math.random() * 1200);
    signal.addEventListener("abort", () =&gt; {
      clearTimeout(timer);
      reject(new DOMException("ยกเลิกคำขอ", "AbortError"));
    });
  });
}

export default function StudentViewer() {
  const [id, setId] = useState(1);
  const [name, setName] = useState("");
  const [loading, setLoading] = useState(true);

  useEffect(() =&gt; {
    const controller = new AbortController();
    console.log(`▶ เริ่มโหลด id=${id}`);
    fakeFetchStudent(id, controller.signal)
      .then((result) =&gt; {
        console.log(`✔ ได้ข้อมูล id=${id}: ${result}`);
        setName(result);
        setLoading(false);
      })
      .catch(() =&gt; console.log(`↺ ยกเลิกคำขอ id=${id} แล้ว`));
    return () =&gt; controller.abort(); // Cleanup: ยกเลิกคำขอที่ยังค้าง
  }, [id]);

  function select(nextId: number) {
    setLoading(true);
    setId(nextId);
  }

  return (
    &lt;div&gt;
      {[1, 2, 3, 4].map((n) =&gt; (
        &lt;button key={n} onClick={() =&gt; select(n)} disabled={n === id}&gt;
          นักศึกษา #{n}
        &lt;/button&gt;
      ))}
      &lt;p&gt;{loading ? "⏳ กำลังโหลด..." : `👤 #${id}: ${name}`}&lt;/p&gt;
    &lt;/div&gt;
  );
}</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> กดปุ่ม #2, #3, #4 เร็ว ๆ Console จะแสดงว่าคำขอเก่าถูกยกเลิก หน้าจอจึงแสดงคนที่เลือกล่าสุดเสมอ จากนั้นใส่ <code class="inline-code">//</code> หน้า <code class="inline-code">return () =&gt; controller.abort();</code> แล้วรันใหม่และกดเร็ว ๆ อีกครั้ง บางครั้งชื่อที่แสดงจะไม่ตรงกับปุ่มที่เลือก นี่คือ Race Condition</div>
                <blockquote>
                    <strong>📌 ไม่จำเป็นต้องใช้ Effect เสมอ:</strong> ถ้าค่าคำนวณได้จาก State/Props ให้คำนวณตอน Render (Derived Data) และถ้างานเกิดจากการกระทำของผู้ใช้ เช่น กดปุ่มบันทึก ให้เขียนใน Event Handler โดยตรง ใช้ Effect เฉพาะเมื่อต้อง "ซิงค์" กับระบบภายนอกตามสิ่งที่แสดงบนหน้าจอ ใน Next.js ข้อมูลที่โหลดได้ตั้งแต่ฝั่งเซิร์ฟเวอร์ควรโหลดใน Server Component (เรื่องที่ 5.10 และหน่วยที่ 6)
                </blockquote>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://react.dev/learn/lifecycle-of-reactive-effects" target="_blank" rel="noopener">Lifecycle of Reactive Effects</a> · <a href="https://react.dev/learn/synchronizing-with-effects" target="_blank" rel="noopener">Synchronizing with Effects</a> · <a href="https://react.dev/learn/you-might-not-need-an-effect" target="_blank" rel="noopener">You Might Not Need an Effect</a></p>

                <!-- ===================== 5.8 ===================== -->
                <h4 class="topic-title" id="topic-5-8">เรื่องที่ 5.8: useReducer และ useRef</h4>
                <p>
                    เมื่อ State มีหลายค่าที่เปลี่ยนพร้อมกัน เช่น <code class="inline-code">students</code>, <code class="inline-code">loading</code> และ <code class="inline-code">error</code> และมีหลายเหตุการณ์ที่แก้ State เหล่านี้ การกระจาย <code class="inline-code">setXxx</code> ไว้หลายจุดทำให้ลืมอัปเดตบางค่าได้ง่าย <code class="inline-code">useReducer</code> รวมตรรกะการเปลี่ยน State ไว้ในฟังก์ชันเดียวเรียกว่า <strong>Reducer</strong>:
                </p>
                <ul style="margin: 8px 0 8px 20px; line-height: 1.8;">
                    <li><strong>Action</strong> — Object ที่บอกว่า "เกิดอะไรขึ้น" เช่น <code class="inline-code">{ type: "add", text: "HTML" }</code> กำหนด Type ด้วย <strong>Discriminated Union</strong> (Union Type ที่แยกกันด้วย Property <code class="inline-code">type</code> จากหน่วยที่ 4) TypeScript จึงรู้ว่า Action แต่ละแบบมีข้อมูลอะไร</li>
                    <li><strong>Reducer</strong> — <code class="inline-code">(state, action) =&gt; stateใหม่</code> เป็น Pure Function ไม่แก้ State เดิม ไม่เรียก API ไม่สุ่มค่า จึงทดสอบนอก React ได้ (ปฏิบัติการขั้นตอนที่ 2)</li>
                    <li><strong>dispatch</strong> — ฟังก์ชันสำหรับส่ง Action คอมโพเนนต์บอกเพียงว่าเกิดอะไรขึ้น ไม่ต้องรู้ว่า State เปลี่ยนอย่างไร</li>
                </ul>
                <p>
                    ส่วน <code class="inline-code">useRef</code> ใช้เก็บค่าที่ <strong>ต้องจำข้าม Render แต่ไม่ต้องแสดงผล</strong> การเปลี่ยน <code class="inline-code">ref.current</code> ไม่ทำให้ Render ใหม่ ใช้บ่อยที่สุดในการอ้างถึง Element ใน DOM เช่น สั่ง <code class="inline-code">focus()</code> ช่องกรอก
                </p>
<div class="code-window" data-run-ts="react">
    <div class="code-header">
        <span class="code-lang">TSX (React)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import { useReducer, useRef } from "react";

interface State {
  items: string[];
  error: string;
}

// Discriminated Union: Action แต่ละแบบแยกกันด้วย type
type Action = { type: "add"; text: string } | { type: "remove"; index: number } | { type: "clear" };

function reducer(state: State, action: Action): State {
  switch (action.type) {
    case "add":
      if (action.text.trim() === "") return { ...state, error: "กรุณาพิมพ์ชื่อวิชา" };
      return { items: [...state.items, action.text.trim()], error: "" };
    case "remove":
      return { ...state, items: state.items.filter((_, i) =&gt; i !== action.index) };
    case "clear":
      return { items: [], error: "" };
  }
}

export default function SkillList() {
  const [state, dispatch] = useReducer(reducer, { items: ["HTML", "CSS"], error: "" });
  const inputRef = useRef&lt;HTMLInputElement&gt;(null); // อ้างถึง &lt;input&gt; ใน DOM

  function handleAdd() {
    dispatch({ type: "add", text: inputRef.current?.value ?? "" });
    if (inputRef.current) {
      inputRef.current.value = "";
      inputRef.current.focus();
    }
  }

  return (
    &lt;div&gt;
      &lt;input ref={inputRef} placeholder="ทักษะใหม่ เช่น React" onKeyDown={(e) =&gt; e.key === "Enter" &amp;&amp; handleAdd()} /&gt;
      &lt;button onClick={handleAdd}&gt;เพิ่ม&lt;/button&gt;
      &lt;button onClick={() =&gt; dispatch({ type: "clear" })}&gt;ล้างทั้งหมด&lt;/button&gt;
      {state.error &amp;&amp; &lt;p style={{ color: "#b91c1c" }}&gt;⚠️ {state.error}&lt;/p&gt;}
      &lt;ol&gt;
        {state.items.map((item, i) =&gt; (
          &lt;li key={item + i}&gt;
            {item} &lt;button onClick={() =&gt; dispatch({ type: "remove", index: i })}&gt;✕&lt;/button&gt;
          &lt;/li&gt;
        ))}
      &lt;/ol&gt;
    &lt;/div&gt;
  );
}

// ❌ ลองลบ // ทีละบรรทัดแล้วตรวจ Type
// const a1: Action = { type: "add" };
// const a2: Action = { type: "sort" };</pre>
</div>
                <div class="try-hint">🔍 <strong>สังเกต:</strong> a1 ลืมส่ง text (<code class="inline-code">Property 'text' is missing</code>) a2 ใช้ Action ที่ไม่มีอยู่ (<code class="inline-code">Type '"sort"' is not assignable</code>) ลองเพิ่ม <code class="inline-code">| { type: "sort" }</code> ใน Type <code class="inline-code">Action</code> จะพบ Error ใน reducer ว่า <code class="inline-code">Function lacks ending return statement</code> เพราะยังไม่มี <code class="inline-code">case "sort"</code> TypeScript จึงช่วยเตือนไม่ให้ลืมจัดการ Action ใหม่</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="22%">เลือกใช้</th><th>เมื่อ</th></tr>
                    <tr><td><code class="inline-code">useState</code></td><td>State ไม่กี่ค่าที่เป็นอิสระต่อกัน เช่น ช่องค้นหา ตัวเลือกการเรียง</td></tr>
                    <tr><td><code class="inline-code">useReducer</code></td><td>State หลายค่าที่เปลี่ยนพร้อมกัน หรือมีเหตุการณ์หลายแบบ เช่น สถานะการโหลด + ข้อมูล + ข้อผิดพลาด</td></tr>
                    <tr><td><code class="inline-code">useRef</code></td><td>ค่าที่ต้องจำแต่ไม่แสดงผล เช่น Element ใน DOM, รหัสตัวตั้งเวลา</td></tr>
                </table>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://react.dev/learn/extracting-state-logic-into-a-reducer" target="_blank" rel="noopener">Extracting State Logic into a Reducer</a> · <a href="https://react.dev/learn/referencing-values-with-refs" target="_blank" rel="noopener">Referencing Values with Refs</a> · <a href="https://react.dev/learn/manipulating-the-dom-with-refs" target="_blank" rel="noopener">Manipulating the DOM with Refs</a></p>

                <!-- ===================== 5.9 ===================== -->
                <h4 class="topic-title" id="topic-5-9">เรื่องที่ 5.9: Context และ Custom Hook</h4>
                <p>
                    ถ้าค่าเดียวกันต้องส่งผ่าน Props ลงไปหลายชั้น โดยคอมโพเนนต์ตรงกลางไม่ได้ใช้เอง (เรียกว่า <strong>Prop Drilling</strong> ดังรูปที่ 5.2 ขวา) ให้ใช้ <strong>Context</strong> ซึ่งให้คอมโพเนนต์ที่อยู่ข้างใน <strong>ดึงค่าเองได้ไม่ว่าจะลึกกี่ชั้น</strong> เหมาะกับค่าที่หลายส่วนของหน้าต้องใช้ เช่น ธีม ภาษา ผู้ใช้ที่เข้าสู่ระบบ หรือเกณฑ์ผ่านในปฏิบัติการ ขั้นตอนมี 3 ข้อ:
                </p>
                <ol style="margin: 8px 0 8px 24px; line-height: 1.8;">
                    <li><code class="inline-code">createContext&lt;Type | null&gt;(null)</code> — สร้าง Context</li>
                    <li><code class="inline-code">&lt;ThemeContext value={...}&gt;</code> — ครอบคอมโพเนนต์ที่ต้องใช้ค่า (ใน React 19 ใช้ Context เป็น Provider ได้โดยตรง แบบเก่าเขียน <code class="inline-code">&lt;ThemeContext.Provider&gt;</code> ซึ่งยังใช้ได้)</li>
                    <li><code class="inline-code">useContext(ThemeContext)</code> — อ่านค่าในคอมโพเนนต์ลูก</li>
                </ol>
                <p>
                    <strong>Custom Hook</strong> คือฟังก์ชันที่ชื่อขึ้นต้นด้วย <code class="inline-code">use</code> และเรียก Hook อื่นข้างใน ใช้ <strong>รวม State และ Effect ที่เกี่ยวข้องกันไว้เป็นชิ้นเดียวแล้วนำไปใช้ซ้ำ</strong> นิยมสร้าง Custom Hook ครอบ <code class="inline-code">useContext</code> เพื่อตรวจว่าลืมครอบ Provider หรือไม่ และให้ได้ Type ที่ไม่เป็น null
                </p>
<div class="code-window" data-run-ts="react">
    <div class="code-header">
        <span class="code-lang">TSX (React)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import { createContext, useContext, useState, type ReactNode } from "react";

type Theme = "light" | "dark";
interface ThemeValue {
  theme: Theme;
  toggle: () =&gt; void;
}

// 1) สร้าง Context (null = ยังไม่มี Provider ครอบ)
const ThemeContext = createContext&lt;ThemeValue | null&gt;(null);

// 2) Provider: ถือ State แล้วส่งให้ทุกคอมโพเนนต์ที่อยู่ข้างใน
function ThemeProvider({ children }: { children: ReactNode }) {
  const [theme, setTheme] = useState&lt;Theme&gt;("light");
  const toggle = () =&gt; setTheme(theme === "light" ? "dark" : "light");
  return &lt;ThemeContext value={{ theme, toggle }}&gt;{children}&lt;/ThemeContext&gt;;
}

// 3) Custom Hook สำหรับอ่านค่า: ตรวจว่าครอบ Provider แล้ว และได้ Type ที่ไม่เป็น null
function useTheme(): ThemeValue {
  const value = useContext(ThemeContext);
  if (value === null) throw new Error("useTheme ต้องใช้ภายใน &lt;ThemeProvider&gt;");
  return value;
}

// Panel ไม่ต้องรับหรือส่งต่อ Props เรื่องธีมเลย
function Panel() {
  const { theme } = useTheme();
  const dark = theme === "dark";
  return (
    &lt;div style={{ background: dark ? "#0f172a" : "#f1f5f9", color: dark ? "#f8fafc" : "#0f172a", padding: 12, borderRadius: 8 }}&gt;
      &lt;p&gt;ธีมปัจจุบัน: {theme}&lt;/p&gt;
      &lt;ToggleButton /&gt;
    &lt;/div&gt;
  );
}

function ToggleButton() {
  const { theme, toggle } = useTheme();
  return &lt;button onClick={toggle}&gt;สลับเป็น {theme === "light" ? "dark" : "light"}&lt;/button&gt;;
}

export default function App() {
  return (
    &lt;ThemeProvider&gt;
      &lt;Panel /&gt;
    &lt;/ThemeProvider&gt;
  );
}</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> เปลี่ยน <code class="inline-code">return</code> ของ App เป็น <code class="inline-code">return &lt;Panel /&gt;;</code> (ไม่ครอบ Provider) แล้วรัน จะพบข้อผิดพลาด <code class="inline-code">useTheme ต้องใช้ภายใน &lt;ThemeProvider&gt;</code> ซึ่งอ่านเข้าใจง่ายกว่า <code class="inline-code">Cannot read properties of null</code> มาก</div>
                <p>Custom Hook ที่ใช้ <strong>Generics</strong> จากหน่วยที่ 4 ทำให้ใช้ได้กับข้อมูลทุกชนิด ตัวอย่างนี้จำค่าไว้ใน <code class="inline-code">localStorage</code> ของเบราว์เซอร์ <strong>รีเฟรชหน้าเว็บแล้วกดรันใหม่ ค่าจะยังอยู่</strong>:</p>
<div class="code-window" data-run-ts="react">
    <div class="code-header">
        <span class="code-lang">TSX (React)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import { useEffect, useState } from "react";

// Custom Hook แบบ Generic: T คือชนิดของค่าที่เก็บ อนุมานจาก initial
function useLocalStorage&lt;T&gt;(key: string, initial: T) {
  const [value, setValue] = useState&lt;T&gt;(() =&gt; {
    const saved = localStorage.getItem(key);
    return saved === null ? initial : (JSON.parse(saved) as T);
  });

  useEffect(() =&gt; {
    localStorage.setItem(key, JSON.stringify(value)); // บันทึกทุกครั้งที่ค่าเปลี่ยน
  }, [key, value]);

  return [value, setValue] as const; // as const = Tuple [T, ฟังก์ชัน] ไม่ใช่ Array ปน
}

export default function App() {
  const [name, setName] = useLocalStorage("lesson5-name", "");
  const [visits, setVisits] = useLocalStorage("lesson5-visits", 0);

  return (
    &lt;div&gt;
      &lt;p&gt;
        ชื่อเล่น: &lt;input value={name} onChange={(e) =&gt; setName(e.target.value)} /&gt;
      &lt;/p&gt;
      &lt;button onClick={() =&gt; setVisits(visits + 1)}&gt;กดแล้ว {visits} ครั้ง&lt;/button&gt;
      &lt;button onClick={() =&gt; { setName(""); setVisits(0); }}&gt;ล้างค่า&lt;/button&gt;
      &lt;p&gt;{name ? `สวัสดี ${name}` : "ยังไม่ได้กรอกชื่อ"}&lt;/p&gt;
    &lt;/div&gt;
  );

  function typeTest() {
    // ❌ setVisits("5"); // visits อนุมานเป็น number จาก initial = 0
  }
}</pre>
</div>
                <div class="try-hint">🔍 <strong>ข้อควรระวังเมื่อนำไปใช้ใน Next.js:</strong> Client Component ถูก Render ครั้งแรกบนเซิร์ฟเวอร์ด้วยเพื่อสร้าง HTML ซึ่งไม่มี <code class="inline-code">localStorage</code> ถ้าอ่านค่าใน useState ตรง ๆ แบบตัวอย่างนี้จะพบ <code class="inline-code">ReferenceError: localStorage is not defined</code> ในโปรเจกต์จริงให้เริ่มด้วยค่า <code class="inline-code">initial</code> แล้วอ่านค่าที่บันทึกไว้ใน <code class="inline-code">useEffect</code> แทน (เป็นโจทย์ข้อหนึ่งในใบงานที่ 5) กล่องโค้ดในหน้านี้ทำงานในเบราว์เซอร์อย่างเดียวจึงใช้ได้</div>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://react.dev/learn/passing-data-deeply-with-context" target="_blank" rel="noopener">Passing Data Deeply with Context</a> · <a href="https://react.dev/learn/reusing-logic-with-custom-hooks" target="_blank" rel="noopener">Reusing Logic with Custom Hooks</a></p>

                <!-- ===================== 5.10 ===================== -->
                <h4 class="topic-title" id="topic-5-10">เรื่องที่ 5.10: Server Component และ Client Component ใน Next.js</h4>
                <p>
                    ใน Next.js App Router คอมโพเนนต์ทุกตัวเป็น <strong>Server Component</strong> โดยค่าเริ่มต้น คือทำงานบนเซิร์ฟเวอร์ แล้วส่งผลเป็น HTML ให้เบราว์เซอร์ โค้ดของคอมโพเนนต์จึงไม่ถูกส่งไปที่เครื่องผู้ใช้ หน้าเว็บโหลดเร็ว และเข้าถึงไฟล์ ฐานข้อมูล หรือ Secret Key ได้อย่างปลอดภัย แต่ <strong>มี State และรับ Event ไม่ได้</strong> ส่วนคอมโพเนนต์ที่ต้องโต้ตอบกับผู้ใช้ ให้เขียน <code class="inline-code">"use client"</code> ที่บรรทัดแรกของไฟล์ เพื่อทำเป็น <strong>Client Component</strong> ซึ่งถูกส่งไปทำงานในเบราว์เซอร์ด้วย
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit5-server-client.svg" alt="แผนภาพเปรียบเทียบ Server Component บนเซิร์ฟเวอร์กับ Client Component ในเบราว์เซอร์ สิ่งที่แต่ละแบบทำได้และไม่ได้ และข้อความ Error จริงเมื่อวางขอบเขตผิด" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 5.5:</strong> หน้าที่ของ Server Component และ Client Component และข้อผิดพลาดจริงเมื่อวางขอบเขตผิด
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้ (ข้อความ Error จากปฏิบัติการจริง)</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="34%">ต้องการ</th><th width="33%">Server Component</th><th>Client Component ("use client")</th></tr>
                    <tr><td>โหลดข้อมูลจากฐานข้อมูล / ใช้ Secret Key</td><td>✔ (ปลอดภัย ไม่หลุดไปเบราว์เซอร์)</td><td>✖</td></tr>
                    <tr><td><code class="inline-code">export const metadata</code></td><td>✔</td><td>✖</td></tr>
                    <tr><td><code class="inline-code">useState</code>, <code class="inline-code">useReducer</code>, <code class="inline-code">useEffect</code>, Context</td><td>✖</td><td>✔</td></tr>
                    <tr><td><code class="inline-code">onClick</code>, <code class="inline-code">onChange</code></td><td>✖</td><td>✔</td></tr>
                    <tr><td><code class="inline-code">window</code>, <code class="inline-code">localStorage</code></td><td>✖</td><td>✔ (ภายใน Effect หรือ Event)</td></tr>
                </table>
                <p>
                    <code class="inline-code">"use client"</code> เป็น <strong>เส้นแบ่งเขต</strong>: ไฟล์ที่มีคำสั่งนี้ และทุกไฟล์ที่ไฟล์นั้น import จะกลายเป็น Client ทั้งหมด หลักการคือ <strong>ให้ page.tsx และ layout.tsx เป็น Server Component แล้วใส่ "use client" ให้ต่ำที่สุดในต้นไม้</strong> คือเฉพาะไฟล์ที่ใช้ Hook หรือ Event จริง Server Component นำ Client Component มาใช้ได้ และส่ง Props ที่แปลงเป็น JSON ได้ลงไป เช่น ข้อความ ตัวเลข Array และ Object (ส่งฟังก์ชันธรรมดาไม่ได้)
                </p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/students/page.tsx (Server Component)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ไม่มี "use client" → Server Component: export metadata ได้ และไม่ถูกส่งไปเบราว์เซอร์
import StudentBoard from "@/app/components/StudentBoard";

export const metadata = { title: "ระบบคะแนนนักศึกษา | Somchai.dev" };

export default function StudentsPage() {
  return (
    &lt;section&gt;
      &lt;h1&gt;ระบบคะแนนนักศึกษา&lt;/h1&gt;
      &lt;StudentBoard /&gt; {/* Client Component ฝังอยู่ใน Server Component ได้ */}
    &lt;/section&gt;
  );
}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/components/StudentBoard.tsx (Client Component)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>"use client"; // บรรทัดแรกของไฟล์ ก่อน import ทั้งหมด

import { useState } from "react";

export default function StudentBoard() {
  const [query, setQuery] = useState(""); // ใช้ Hook ได้เพราะเป็น Client Component
  // ...
}</pre>
</div>
                <p>กล่องโค้ด React ในหน้านี้ทำงานแบบ Client Component ทั้งหมด (เหมือนทุกไฟล์มี "use client") ส่วนการโหลดข้อมูลใน Server Component ด้วย <code class="inline-code">async/await</code> จะเรียนในหน่วยที่ 6 ข้อผิดพลาดจริงเมื่อวางขอบเขตผิดจะทดลองในปฏิบัติการขั้นตอนที่ 9</p>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://nextjs.org/docs/app/getting-started/server-and-client-components" target="_blank" rel="noopener">Next.js — Server and Client Components</a> · <a href="https://nextjs.org/docs/app/api-reference/directives/use-client" target="_blank" rel="noopener">"use client" directive</a> · <a href="https://react.dev/reference/rsc/server-components" target="_blank" rel="noopener">React — Server Components</a></p>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ตัวอย่างการปฏิบัติการทีละขั้นตอน (Step-by-Step Walkthrough)</h3>
                <p>
                    เมื่อจบหน่วยที่ 4 ไฟล์ <code class="inline-code">app/components/StudentBoard.tsx</code> ยาว 180 บรรทัด มี State 7 ตัว และทำทุกอย่างในไฟล์เดียว ทั้งโหลดข้อมูล ค้นหา เรียงลำดับ สรุปผล และฟอร์มเพิ่มข้อมูล ปฏิบัติการนี้จะ <strong>Refactor</strong> (ปรับโครงสร้างโค้ดโดยผู้ใช้ยังใช้งานได้เหมือนเดิม) ตามต้นไม้ในรูปที่ 5.1 แบ่งเป็น 3 ช่วง
                    <strong>ช่วงที่ 1 (ขั้นตอนที่ 1–3)</strong> เตรียม Branch สร้าง Reducer และ Context
                    <strong>ช่วงที่ 2 (ขั้นตอนที่ 4–7)</strong> สร้างคอมโพเนนต์ย่อยและ Custom Hook ที่โหลดข้อมูลด้วย useEffect
                    <strong>ช่วงที่ 3 (ขั้นตอนที่ 8–9)</strong> ประกอบกลับเป็นหน้าเดิม ทดลองข้อผิดพลาดของ Server/Client Component ตรวจคุณภาพ และส่งงาน
                    ผลลัพธ์เป็นดังรูปที่ 5.6 ซึ่งเพิ่มความสามารถใหม่ 3 อย่าง คือ โหลดข้อมูลอัตโนมัติเมื่อเปิดหน้า ปุ่ม ✕ ลบรายชื่อ และแถบปรับเกณฑ์ผ่าน
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 760px;">
                            <img src="img/unit5-students-desktop.png" alt="ภาพหน้าจอหน้าระบบคะแนนนักศึกษา มีแถบเครื่องมือปุ่มโหลดข้อมูลใหม่ ช่องค้นหา ตัวเลือกการเรียง แถบเกณฑ์ผ่าน 50 คะแนน การ์ดสรุปผล 4 ใบ รายชื่อนักศึกษา 6 คนพร้อมเกรดและปุ่มลบ และฟอร์มเพิ่มนักศึกษา" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 5.6:</strong> เป้าหมายของปฏิบัติการ — หน้า <code>/students</code> ที่ประกอบจากคอมโพเนนต์ย่อย โหลดข้อมูลอัตโนมัติ และมีแถบเกณฑ์ผ่าน
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพหน้าจอจากการรันโค้ดตัวอย่างจริง</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p>ไฟล์ที่จะสร้างและแก้ไขในปฏิบัติการนี้ (ไฟล์อื่นของโปรเจกต์ไม่เปลี่ยน):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">โครงสร้างไฟล์</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>first-nextjs-app/
├── app/
│   ├── components/
│   │   ├── StudentBoard.tsx        ← แก้: เหลือ 48 บรรทัด ทำหน้าที่ประกอบคอมโพเนนต์
│   │   └── students/               ← ใหม่: คอมโพเนนต์ย่อยของหน้า /students
│   │       ├── PassScoreContext.tsx
│   │       ├── StudentRow.tsx
│   │       ├── StudentList.tsx
│   │       ├── AddStudentForm.tsx
│   │       ├── Toolbar.tsx
│   │       └── SummaryCards.tsx
│   └── students/page.tsx           ← แก้: คำอธิบายหน้า (ยังเป็น Server Component)
├── hooks/
│   └── useStudents.ts              ← ใหม่: Custom Hook โหลด/เพิ่ม/ลบข้อมูล
├── lib/
│   ├── grades.ts                   ← แก้: summarize รับเกณฑ์ผ่านได้
│   └── studentsReducer.ts          ← ใหม่: Reducer ของข้อมูลนักศึกษา
├── data/milestones.ts              ← แก้: อัปเดตความก้าวหน้าหน่วยที่ 4–6
└── playground/08-reducer.ts        ← ใหม่: ทดสอบ Reducer ด้วย tsx</pre>
</div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>เตรียม Branch และโฟลเดอร์ใหม่</strong>
                        <p>เปิด Docker Desktop และเปิดโฟลเดอร์ <code class="inline-code">first-nextjs-app</code> ใน VS Code จากนั้นใน Terminal:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose up -d
git switch main
git pull
git switch -c feature/react-components
mkdir app/components/students, hooks
docker compose exec app npm ls react react-dom next --depth=0</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>first-nextjs-app@0.1.0 /app
+-- next@16.4.6
+-- react-dom@19.3.0
`-- react@19.3.0</pre>
</div>
                        <p style="font-size:0.9rem; color:#64748b;">💡 คำสั่ง <code class="inline-code">mkdir</code> ของ PowerShell สร้างหลายโฟลเดอร์พร้อมกันได้โดยคั่นด้วยจุลภาค ส่วน <code class="inline-code">npm ls</code> ใช้ตรวจว่าโปรเจกต์ใช้ React 19 ซึ่งรองรับไวยากรณ์ <code class="inline-code">&lt;Context value&gt;</code> ในขั้นตอนที่ 3 หน่วยนี้ไม่ต้องติดตั้งแพ็กเกจเพิ่ม เพราะ Hook ทั้งหมดมากับ React อยู่แล้ว</p>
                        <p>เปิด <code class="inline-code">localhost:3000/students</code> ทดลองใช้หน้าเดิมจากหน่วยที่ 4 ไว้เทียบ แล้วเปิดไฟล์ <code class="inline-code">StudentBoard.tsx</code> ระบุว่าโค้ดแต่ละส่วนจะย้ายไปอยู่คอมโพเนนต์ใดตามรูปที่ 5.1</p>
                        <table class="grading-table" style="margin: 15px 0;">
                            <tr><th width="38%">ส่วนในไฟล์เดิม</th><th>ย้ายไปที่</th></tr>
                            <tr><td>State <code class="inline-code">students, loading, error</code> และฟังก์ชัน <code class="inline-code">loadStudents</code></td><td><code class="inline-code">lib/studentsReducer.ts</code> + <code class="inline-code">hooks/useStudents.ts</code> (ขั้นตอนที่ 2 และ 7)</td></tr>
                            <tr><td>ปุ่มโหลด ช่องค้นหา ตัวเลือกการเรียง</td><td><code class="inline-code">Toolbar.tsx</code> (ขั้นตอนที่ 6)</td></tr>
                            <tr><td>การ์ดสรุปผล 4 ใบ</td><td><code class="inline-code">SummaryCards.tsx</code> (ขั้นตอนที่ 6)</td></tr>
                            <tr><td>รายชื่อ และข้อความ "ยังไม่มีข้อมูล" / "ไม่พบ"</td><td><code class="inline-code">StudentList.tsx</code> + <code class="inline-code">StudentRow.tsx</code> (ขั้นตอนที่ 4)</td></tr>
                            <tr><td>State <code class="inline-code">name, score</code> และฟอร์ม</td><td><code class="inline-code">AddStudentForm.tsx</code> (ขั้นตอนที่ 5)</td></tr>
                            <tr><td>State <code class="inline-code">query, sortBy</code> และการกรอง/เรียง</td><td>คงไว้ใน <code class="inline-code">StudentBoard.tsx</code> เพราะ Toolbar, SummaryCards และ StudentList ใช้ร่วมกัน (Lifting State Up)</td></tr>
                        </table>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>สร้าง Reducer ของข้อมูลนักศึกษา และทดสอบด้วย Playground 8</strong>
                        <p>รวมตรรกะการเปลี่ยน State ทั้งหมดไว้ในไฟล์เดียว (ทบทวนเรื่องที่ 5.8) สร้างไฟล์ <code class="inline-code">lib/studentsReducer.ts</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">lib/studentsReducer.ts</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import type { Student } from "@/types/student";

// สถานะของข้อมูลนักศึกษาทั้งหมดรวมไว้ในออบเจกต์เดียว
export interface StudentsState {
  students: Student[];
  status: "idle" | "loading" | "ready" | "error";
  error: string;
}

// Action ทุกแบบที่เกิดขึ้นได้ (Discriminated Union: แยกกันด้วย type)
export type StudentsAction =
  | { type: "load_start" }
  | { type: "load_success"; students: Student[] }
  | { type: "load_error"; message: string }
  | { type: "add"; student: Student }
  | { type: "remove"; id: number }
  | { type: "show_error"; message: string };

export const initialStudentsState: StudentsState = { students: [], status: "idle", error: "" };

// Reducer = ฟังก์ชันบริสุทธิ์ (Pure Function): รับ State เดิม + Action แล้วคืน State ใหม่ ห้ามแก้ของเดิม
export function studentsReducer(state: StudentsState, action: StudentsAction): StudentsState {
  switch (action.type) {
    case "load_start":
      return { ...state, status: "loading", error: "" };
    case "load_success":
      return { students: action.students, status: "ready", error: "" };
    case "load_error":
      return { ...state, status: "error", error: action.message };
    case "add":
      return { ...state, students: [...state.students, action.student], error: "" };
    case "remove":
      return { ...state, students: state.students.filter((s) =&gt; s.id !== action.id) };
    case "show_error":
      return { ...state, error: action.message };
  }
}</pre>
</div>
                        <p>Reducer เป็นฟังก์ชันธรรมดาที่ไม่ใช้ React เลย จึงทดสอบได้ทันทีด้วย tsx จากหน่วยที่ 4 สร้างไฟล์ <code class="inline-code">playground/08-reducer.ts</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">playground/08-reducer.ts</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ทดลอง Reducer นอก React: เป็นแค่ฟังก์ชันธรรมดา จึงรันด้วย tsx ได้เลย
import { initialStudentsState, studentsReducer, type StudentsAction } from "../lib/studentsReducer";

const actions: StudentsAction[] = [
  { type: "load_start" },
  { type: "load_success", students: [{ id: 1, name: "สมชาย ใจดี", score: 85 }] },
  { type: "add", student: { id: 2, name: "มานี มีนา", score: 68 } },
  { type: "remove", id: 1 },
  { type: "load_error", message: "เครือข่ายขัดข้อง" },
];

let state = initialStudentsState;
for (const action of actions) {
  state = studentsReducer(state, action);
  const names = state.students.map((s) =&gt; s.name).join(", ") || "(ว่าง)";
  console.log(`${action.type.padEnd(12)} → status: ${state.status.padEnd(7)} | รายชื่อ: ${names} | error: ${state.error || "-"}`);
}

// Reducer ไม่แก้ State เดิม (Immutable) แต่สร้างออบเจกต์ใหม่เสมอ
const before = state;
const after = studentsReducer(before, { type: "add", student: { id: 3, name: "ปิติ ชูใจ", score: 76 } });
console.log("ก่อน add มี", before.students.length, "คน | หลัง add มี", after.students.length, "คน | เป็นออบเจกต์เดียวกันหรือไม่:", before === after);

// ❌ ลองลบ // บรรทัดล่าง แล้วสั่ง tsc: TypeScript ไม่ยอมให้ส่ง Action ที่ไม่มีอยู่จริง
// studentsReducer(state, { type: "clear" });</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec app npx tsx playground/08-reducer.ts</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>load_start   → status: loading | รายชื่อ: (ว่าง) | error: -
load_success → status: ready   | รายชื่อ: สมชาย ใจดี | error: -
add          → status: ready   | รายชื่อ: สมชาย ใจดี, มานี มีนา | error: -
remove       → status: ready   | รายชื่อ: มานี มีนา | error: -
load_error   → status: error   | รายชื่อ: มานี มีนา | error: เครือข่ายขัดข้อง
ก่อน add มี 1 คน | หลัง add มี 2 คน | เป็นออบเจกต์เดียวกันหรือไม่: false</pre>
</div>
                        <p>ผลบรรทัดสุดท้ายยืนยันว่า Reducer สร้างออบเจกต์ใหม่ทุกครั้ง (<code class="inline-code">false</code>) React จึงรู้ว่า State เปลี่ยน ต่อไปลบ <code class="inline-code">//</code> หน้าบรรทัดสุดท้ายของไฟล์ แล้วตรวจ Type:</p>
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
    <pre>playground/08-reducer.ts(25,26): error TS2322: Type '"clear"' is not assignable to type '"load_start" | "load_success" | "load_error" | "add" | "remove" | "show_error"'.</pre>
</div>
                        <p>TypeScript แสดงรายการ Action ทั้ง 6 แบบที่ถูกต้องให้เลือก <strong>ใส่ <code class="inline-code">//</code> กลับเหมือนเดิม</strong> แล้วสั่ง tsc อีกครั้งให้ผ่าน (ไม่มีข้อความ)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>สร้าง Context ของเกณฑ์ผ่าน และให้ summarize รับเกณฑ์ได้</strong>
                        <p>เกณฑ์ผ่านถูกใช้ 3 ที่ คือ แถบปรับค่าใน Toolbar การ์ด "ผ่านเกณฑ์" ใน SummaryCards และสีของเกรดใน StudentRow ซึ่งอยู่ลึก 2 ชั้น จึงใช้ Context แทนการส่ง Props ทุกชั้น (เรื่องที่ 5.9) สร้างไฟล์ <code class="inline-code">app/components/students/PassScoreContext.tsx</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/components/students/PassScoreContext.tsx</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>"use client";

import { createContext, useContext, useState, type ReactNode } from "react";
import { PASS_SCORE } from "@/lib/grades";

interface PassScoreValue {
  passScore: number;
  setPassScore: (score: number) =&gt; void;
}

// 1) สร้าง Context (null = ยังไม่มี Provider ครอบ)
const PassScoreContext = createContext&lt;PassScoreValue | null&gt;(null);

// 2) Provider: เก็บ State ไว้ที่เดียว แล้วส่งให้คอมโพเนนต์ลูกทุกชั้นที่อยู่ข้างใน
export function PassScoreProvider({ children }: { children: ReactNode }) {
  const [passScore, setPassScore] = useState(PASS_SCORE);
  return &lt;PassScoreContext value={{ passScore, setPassScore }}&gt;{children}&lt;/PassScoreContext&gt;;
}

// 3) Custom Hook สำหรับอ่านค่า: ถ้าลืมครอบ Provider จะแจ้งข้อผิดพลาดที่อ่านเข้าใจได้
export function usePassScore(): PassScoreValue {
  const value = useContext(PassScoreContext);
  if (value === null) {
    throw new Error("usePassScore ต้องใช้ภายใน &lt;PassScoreProvider&gt;");
  }
  return value;
}</pre>
</div>
                        <p>แก้ฟังก์ชัน <code class="inline-code">summarize</code> ใน <code class="inline-code">lib/grades.ts</code> ให้รับเกณฑ์ผ่านเป็นพารามิเตอร์ที่ 2 (แก้ 2 บรรทัด ส่วนอื่นเหมือนเดิม):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">lib/grades.ts (เฉพาะฟังก์ชัน summarize)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// passScore มีค่าเริ่มต้น = PASS_SCORE จึงเรียกแบบเดิม summarize(list) ได้เหมือนหน่วยที่ 4
export function summarize(list: Student[], passScore: number = PASS_SCORE): ScoreSummary {
  const count = list.length;
  if (count === 0) {
    return { count: 0, average: 0, max: 0, passed: 0 };
  }
  const total = list.reduce((sum, s) =&gt; sum + s.score, 0);
  return {
    count,
    average: total / count,
    max: Math.max(...list.map((s) =&gt; s.score)),
    passed: list.filter((s) =&gt; s.score &gt;= passScore).length,
  };
}</pre>
</div>
                        <p style="font-size:0.9rem; color:#64748b;">💡 การใส่ค่าเริ่มต้นให้พารามิเตอร์ใหม่ (Default Parameter) ทำให้โค้ดเดิมที่เรียก <code class="inline-code">summarize(list)</code> ยังทำงานได้ ไม่ต้องตามแก้ทุกจุด เป็นเทคนิคสำคัญเวลาแก้ฟังก์ชันที่ใช้หลายที่</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>สร้าง StudentRow และ StudentList (Props, key, Conditional Rendering)</strong>
                        <p><strong>4.1</strong> แถวรายชื่อ 1 แถว เพิ่มปุ่ม ✕ ที่ <strong>แจ้งแม่ผ่าน Callback Prop</strong> แทนการลบเอง และใช้สีของเกรดตามเกณฑ์ผ่านจาก Context สร้างไฟล์ <code class="inline-code">app/components/students/StudentRow.tsx</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/components/students/StudentRow.tsx</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import { getGrade } from "@/lib/grades";
import type { Student } from "@/types/student";
import { usePassScore } from "./PassScoreContext";

interface StudentRowProps {
  student: Student;
  onDelete: (id: number) =&gt; void; // Callback Prop: แจ้งแม่ว่า "ผู้ใช้ต้องการลบ" แต่ไม่ลบเอง
}

export default function StudentRow({ student, onDelete }: StudentRowProps) {
  const { passScore } = usePassScore();
  const passed = student.score &gt;= passScore;
  const badgeColor = passed ? "bg-green-100 text-green-700" : "bg-red-100 text-red-700";

  return (
    &lt;li className="flex items-center justify-between gap-3 p-4"&gt;
      &lt;span className="font-medium"&gt;{student.name}&lt;/span&gt;
      &lt;span className="flex items-center gap-3"&gt;
        &lt;span className="text-slate-600"&gt;{student.score} คะแนน&lt;/span&gt;
        &lt;span className={`rounded-full px-3 py-1 text-sm font-semibold ${badgeColor}`}&gt;เกรด {getGrade(student.score)}&lt;/span&gt;
        &lt;button
          type="button"
          onClick={() =&gt; onDelete(student.id)}
          aria-label={`ลบ ${student.name}`}
          className="rounded px-2 py-1 text-slate-400 hover:bg-red-50 hover:text-red-600"
        &gt;
          ✕
        &lt;/button&gt;
      &lt;/span&gt;
    &lt;/li&gt;
  );
}</pre>
</div>
                        <p><strong>4.2</strong> รายการทั้งหมด พร้อมข้อความ 3 สถานการณ์ด้วย Early Return สร้างไฟล์ <code class="inline-code">app/components/students/StudentList.tsx</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/components/students/StudentList.tsx</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import type { Student } from "@/types/student";
import StudentRow from "./StudentRow";

interface StudentListProps {
  students: Student[]; // รายชื่อที่กรองและเรียงแล้ว
  total: number; // จำนวนทั้งหมดก่อนกรอง ใช้แยกกรณี "ยังไม่มีข้อมูล" กับ "ค้นไม่พบ"
  loading: boolean;
  query: string;
  onDelete: (id: number) =&gt; void;
}

export default function StudentList({ students, total, loading, query, onDelete }: StudentListProps) {
  // Conditional Rendering: คืน JSX คนละแบบตามสถานการณ์ (Early Return)
  if (loading &amp;&amp; total === 0) {
    return &lt;p className="rounded-xl bg-white p-8 text-center text-slate-500 shadow"&gt;⏳ กำลังโหลดข้อมูล...&lt;/p&gt;;
  }
  if (total === 0) {
    return (
      &lt;p className="rounded-xl border-2 border-dashed border-slate-300 p-8 text-center text-slate-500"&gt;
        ยังไม่มีข้อมูล เพิ่มนักศึกษาด้วยฟอร์มด้านล่าง หรือกด &amp;quot;โหลดข้อมูลใหม่&amp;quot;
      &lt;/p&gt;
    );
  }
  if (students.length === 0) {
    return &lt;p className="rounded-xl bg-white p-8 text-center text-slate-500 shadow"&gt;ไม่พบชื่อที่ตรงกับ &amp;quot;{query}&amp;quot;&lt;/p&gt;;
  }

  return (
    &lt;ul className="divide-y divide-slate-100 rounded-xl bg-white shadow"&gt;
      {students.map((s) =&gt; (
        &lt;StudentRow key={s.id} student={s} onDelete={onDelete} /&gt;
      ))}
    &lt;/ul&gt;
  );
}</pre>
</div>
                        <p style="font-size:0.9rem; color:#64748b;">💡 ไฟล์ StudentRow และ StudentList <strong>ไม่ต้องมี "use client"</strong> เพราะถูก import โดย StudentBoard ซึ่งเป็น Client Component อยู่แล้ว ทุกไฟล์ที่ Client Component import จะเป็น Client ตามไปด้วย (เรื่องที่ 5.10)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>สร้าง AddStudentForm (Controlled Component และ State เฉพาะที่)</strong>
                        <p>State ของช่องกรอกชื่อและคะแนนใช้เฉพาะในฟอร์ม จึงย้ายมาไว้ในฟอร์มเอง (เก็บ State ไว้ใกล้ที่ใช้ที่สุด) ฟอร์มส่งข้อมูลให้แม่ผ่าน <code class="inline-code">onAdd</code> และล้างช่องกรอกเฉพาะเมื่อแม่ตอบว่าเพิ่มสำเร็จ สร้างไฟล์ <code class="inline-code">app/components/students/AddStudentForm.tsx</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/components/students/AddStudentForm.tsx</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>"use client";

import { useState, type FormEvent } from "react";

interface AddStudentFormProps {
  // คืนค่า true เมื่อเพิ่มสำเร็จ ฟอร์มจะล้างช่องกรอกเฉพาะกรณีนี้
  onAdd: (name: string, score: number) =&gt; boolean;
}

export default function AddStudentForm({ onAdd }: AddStudentFormProps) {
  // State ของช่องกรอกอยู่ในฟอร์มเอง เพราะไม่มีคอมโพเนนต์อื่นต้องใช้
  const [name, setName] = useState("");
  const [score, setScore] = useState("");

  function handleSubmit(event: FormEvent&lt;HTMLFormElement&gt;) {
    event.preventDefault();
    const ok = onAdd(name.trim(), score === "" ? Number.NaN : Number(score));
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
      &lt;button type="submit" className="rounded-lg bg-slate-900 px-4 py-2 font-semibold text-white hover:bg-slate-700"&gt;
        + เพิ่มนักศึกษา
      &lt;/button&gt;
    &lt;/form&gt;
  );
}</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>สร้าง Toolbar และ SummaryCards</strong>
                        <p><strong>6.1</strong> Toolbar เป็น Controlled Component ทั้งหมด ค่าและการเปลี่ยนค่ามาจาก Props เพิ่มแถบเลื่อน "เกณฑ์ผ่าน" ที่เปลี่ยนค่าใน Context สร้างไฟล์ <code class="inline-code">app/components/students/Toolbar.tsx</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/components/students/Toolbar.tsx</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>"use client";

import type { SortBy } from "@/types/student";
import { usePassScore } from "./PassScoreContext";

interface ToolbarProps {
  query: string;
  onQueryChange: (value: string) =&gt; void;
  sortBy: SortBy;
  onSortChange: (value: SortBy) =&gt; void;
  loading: boolean;
  onReload: () =&gt; void;
}

// Controlled Component: ค่าในช่องกรอกมาจาก Props ทั้งหมด Toolbar ไม่เก็บ State เอง
export default function Toolbar({ query, onQueryChange, sortBy, onSortChange, loading, onReload }: ToolbarProps) {
  const { passScore, setPassScore } = usePassScore();

  return (
    &lt;div className="space-y-3 rounded-xl bg-white p-4 shadow"&gt;
      &lt;div className="flex flex-col gap-3 sm:flex-row sm:items-center"&gt;
        &lt;button
          type="button"
          onClick={onReload}
          disabled={loading}
          className="rounded-lg bg-brand px-4 py-2 font-semibold text-white hover:bg-brand-dark disabled:opacity-60"
        &gt;
          {loading ? "กำลังโหลด..." : "โหลดข้อมูลใหม่"}
        &lt;/button&gt;
        &lt;input
          type="search"
          value={query}
          onChange={(e) =&gt; onQueryChange(e.target.value)}
          placeholder="🔍 ค้นหาชื่อ..."
          aria-label="ค้นหาชื่อนักศึกษา"
          className="flex-1 rounded-lg border border-slate-300 px-3 py-2"
        /&gt;
        &lt;select
          value={sortBy}
          onChange={(e) =&gt; onSortChange(e.target.value as SortBy)}
          aria-label="เรียงลำดับ"
          className="rounded-lg border border-slate-300 px-3 py-2"
        &gt;
          &lt;option value="score"&gt;เรียงตามคะแนน (มาก → น้อย)&lt;/option&gt;
          &lt;option value="name"&gt;เรียงตามชื่อ (ก → ฮ)&lt;/option&gt;
        &lt;/select&gt;
      &lt;/div&gt;
      &lt;label className="flex items-center gap-3 text-sm text-slate-600"&gt;
        เกณฑ์ผ่าน
        &lt;input
          type="range"
          min={0}
          max={100}
          step={5}
          value={passScore}
          onChange={(e) =&gt; setPassScore(Number(e.target.value))}
          className="flex-1 accent-blue-600"
        /&gt;
        &lt;strong className="w-16 text-right text-slate-900"&gt;{passScore} คะแนน&lt;/strong&gt;
      &lt;/label&gt;
    &lt;/div&gt;
  );
}</pre>
</div>
                        <p><strong>6.2</strong> การ์ดสรุปผลใช้ <code class="inline-code">StatCard</code> จากหน่วยที่ 4 และคำนวณสรุปผลแบบ Derived Data สร้างไฟล์ <code class="inline-code">app/components/students/SummaryCards.tsx</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/components/students/SummaryCards.tsx</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>"use client";

import { summarize } from "@/lib/grades";
import type { Student } from "@/types/student";
import StatCard from "../StatCard";
import { usePassScore } from "./PassScoreContext";

export default function SummaryCards({ students }: { students: Student[] }) {
  const { passScore } = usePassScore();
  // Derived Data: คำนวณจาก Props + Context ทุกครั้งที่ Render ไม่ต้องเก็บเป็น State
  const { count, average, max, passed } = summarize(students, passScore);

  return (
    &lt;dl className="grid grid-cols-2 gap-4 md:grid-cols-4"&gt;
      &lt;StatCard label="จำนวนที่แสดง" value={`${count} คน`} /&gt;
      &lt;StatCard label="คะแนนเฉลี่ย" value={average.toFixed(1)} /&gt;
      &lt;StatCard label="คะแนนสูงสุด" value={max} /&gt;
      &lt;StatCard label={`ผ่านเกณฑ์ ${passScore}`} value={`${passed} คน`} highlight /&gt;
    &lt;/dl&gt;
  );
}</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>สร้าง Custom Hook useStudents (useReducer + useEffect + Cleanup)</strong>
                        <p>
                            ในหน่วยที่ 4 ต้องกดปุ่ม "โหลดข้อมูล" ก่อนจึงเห็นรายชื่อ ขั้นตอนนี้ใช้ <code class="inline-code">useEffect</code> โหลดข้อมูลอัตโนมัติเมื่อเปิดหน้า (Mount) ส่วนปุ่ม "โหลดข้อมูลใหม่" เพิ่มค่า <code class="inline-code">reloadKey</code> ซึ่งอยู่ใน Dependency Array ทำให้ Effect ทำงานใหม่ ถ้ากดซ้ำระหว่างที่ยังโหลดไม่เสร็จ Cleanup จะยกเลิกคำขอเก่าด้วย <code class="inline-code">AbortController</code> (เรื่องที่ 5.7) สร้างไฟล์ <code class="inline-code">hooks/useStudents.ts</code>:
                        </p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">hooks/useStudents.ts</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>"use client";

import { useCallback, useEffect, useReducer, useState } from "react";
import { initialStudentsState, studentsReducer } from "@/lib/studentsReducer";
import type { Student } from "@/types/student";

const wait = (ms: number) =&gt; new Promise&lt;void&gt;((resolve) =&gt; setTimeout(resolve, ms));

// Custom Hook: รวม State + Effect ของข้อมูลนักศึกษาไว้ที่เดียว คอมโพเนนต์เรียกใช้เหมือน Hook ทั่วไป
export function useStudents() {
  const [state, dispatch] = useReducer(studentsReducer, initialStudentsState);
  const [reloadKey, setReloadKey] = useState(0); // เปลี่ยนค่าเมื่อต้องการโหลดใหม่

  // Effect: ทำงานหลัง Render ครั้งแรก (Mount) และทุกครั้งที่ reloadKey เปลี่ยน
  useEffect(() =&gt; {
    const controller = new AbortController();
    console.log(`[useStudents] เริ่มโหลดข้อมูล (ครั้งที่ ${reloadKey + 1})`);

    async function load() {
      dispatch({ type: "load_start" });
      try {
        await wait(800); // จำลองเครือข่ายช้า
        const response = await fetch("/api/students", { signal: controller.signal });
        if (!response.ok) throw new Error(`โหลดข้อมูลไม่สำเร็จ (สถานะ ${response.status})`);
        const data: Student[] = await response.json();
        dispatch({ type: "load_success", students: data });
      } catch (err) {
        if (controller.signal.aborted) return; // ถูกยกเลิกโดย Cleanup ไม่ใช่ข้อผิดพลาด
        dispatch({ type: "load_error", message: err instanceof Error ? err.message : "เกิดข้อผิดพลาดที่ไม่ทราบสาเหตุ" });
      }
    }

    load();

    // Cleanup: ทำงานก่อน Effect รอบใหม่ และเมื่อออกจากหน้า (Unmount) เพื่อยกเลิกคำขอที่ค้างอยู่
    return () =&gt; {
      console.log(`[useStudents] Cleanup: ยกเลิกการโหลดครั้งที่ ${reloadKey + 1}`);
      controller.abort();
    };
  }, [reloadKey]);

  const reload = useCallback(() =&gt; setReloadKey((k) =&gt; k + 1), []);

  // ตรวจข้อมูลแล้วส่ง Action ให้ Reducer คืน true/false ให้ฟอร์มรู้ผล
  const addStudent = useCallback((name: string, score: number): boolean =&gt; {
    if (name === "" || Number.isNaN(score) || score &lt; 0 || score &gt; 100) {
      dispatch({ type: "show_error", message: "กรุณากรอกชื่อ และคะแนนระหว่าง 0–100" });
      return false;
    }
    dispatch({ type: "add", student: { id: Date.now(), name, score } });
    return true;
  }, []);

  const removeStudent = useCallback((id: number) =&gt; dispatch({ type: "remove", id }), []);

  return { ...state, loading: state.status === "loading", reload, addStudent, removeStudent };
}</pre>
</div>
                        <table class="grading-table" style="margin: 15px 0;">
                            <tr><th width="34%">โค้ด</th><th>ความหมาย</th></tr>
                            <tr><td><code class="inline-code">useReducer(studentsReducer, initialStudentsState)</code></td><td>ใช้ Reducer จากขั้นตอนที่ 2 แทน useState 3 ตัวเดิม (students, loading, error)</td></tr>
                            <tr><td><code class="inline-code">}, [reloadKey]);</code></td><td>Effect ทำงานตอน Mount และทุกครั้งที่ reloadKey เปลี่ยน</td></tr>
                            <tr><td><code class="inline-code">{ signal: controller.signal }</code></td><td>ผูกคำขอ fetch กับ AbortController เพื่อให้ยกเลิกได้</td></tr>
                            <tr><td><code class="inline-code">if (controller.signal.aborted) return;</code></td><td>คำขอที่ถูกยกเลิกจะเกิด AbortError ไม่ต้องแสดงเป็นข้อผิดพลาด</td></tr>
                            <tr><td><code class="inline-code">useCallback(..., [])</code></td><td>ให้ฟังก์ชัน reload, addStudent, removeStudent เป็นตัวเดิมทุก Render (dispatch และ setReloadKey ของ React ไม่เปลี่ยนอยู่แล้ว) เหมาะกับฟังก์ชันที่ Custom Hook คืนให้ผู้อื่นใช้</td></tr>
                            <tr><td><code class="inline-code">return { ...state, loading, ... }</code></td><td>คืนข้อมูลและฟังก์ชันให้คอมโพเนนต์ใช้ คอมโพเนนต์ไม่ต้องรู้ว่าข้างในใช้ Reducer หรือ fetch อย่างไร</td></tr>
                        </table>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>ประกอบ StudentBoard ใหม่ และทดสอบในเบราว์เซอร์</strong>
                        <p><strong>8.1</strong> แทนที่ <code class="inline-code">app/components/StudentBoard.tsx</code> ทั้งไฟล์ด้วยโค้ดนี้ จาก 180 บรรทัดเหลือ 48 บรรทัด ทำหน้าที่เพียงถือ State ที่ใช้ร่วมกัน คำนวณรายชื่อที่จะแสดง และประกอบคอมโพเนนต์ลูก:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/components/StudentBoard.tsx</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>"use client";

import { useState } from "react";
import { useStudents } from "@/hooks/useStudents";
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
        &lt;StudentList students={visible} total={students.length} loading={loading} query={query} onDelete={removeStudent} /&gt;
        &lt;AddStudentForm onAdd={addStudent} /&gt;
      &lt;/div&gt;
    &lt;/PassScoreProvider&gt;
  );
}</pre>
</div>
                        <p><strong>8.2</strong> แก้ <code class="inline-code">app/students/page.tsx</code> เพิ่มคอมเมนต์และปรับคำอธิบายหน้า (ไฟล์นี้ยังเป็น Server Component ไม่ต้องใส่ "use client"):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/students/page.tsx</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// Server Component (ไม่มี "use client"): สร้าง HTML ส่วนหัวที่เซิร์ฟเวอร์ แล้วฝัง Client Component ไว้ข้างใน
import StudentBoard from "@/app/components/StudentBoard";

export const metadata = {
  title: "ระบบคะแนนนักศึกษา | Somchai.dev",
};

export default function StudentsPage() {
  return (
    &lt;section className="mx-auto max-w-4xl px-4 py-12"&gt;
      &lt;h1 className="mb-2 text-3xl font-bold"&gt;ระบบคะแนนนักศึกษา&lt;/h1&gt;
      &lt;p className="mb-8 text-slate-600"&gt;
        สร้างจากคอมโพเนนต์ React ย่อย 6 ชิ้น: โหลดข้อมูลอัตโนมัติด้วย useEffect ค้นหา เรียงลำดับ ปรับเกณฑ์ผ่าน เพิ่ม และลบ
      &lt;/p&gt;
      &lt;StudentBoard /&gt;
    &lt;/section&gt;
  );
}</pre>
</div>
                        <p><strong>8.3</strong> เปิด <code class="inline-code">localhost:3000/students</code> แล้วกด <kbd>F12</kbd> เปิดแท็บ Console รีเฟรชหน้า จะเห็น "⏳ กำลังโหลดข้อมูล..." ประมาณ 1 วินาทีแล้วรายชื่อแสดงเอง จากนั้นกดปุ่ม "โหลดข้อมูลใหม่" 1 ครั้ง ผลใน Console จริง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Console (เบราว์เซอร์)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>[useStudents] เริ่มโหลดข้อมูล (ครั้งที่ 1)
[useStudents] Cleanup: ยกเลิกการโหลดครั้งที่ 1
[useStudents] เริ่มโหลดข้อมูล (ครั้งที่ 1)
--- กดปุ่ม "โหลดข้อมูลใหม่" ---
[useStudents] Cleanup: ยกเลิกการโหลดครั้งที่ 1
[useStudents] เริ่มโหลดข้อมูล (ครั้งที่ 2)</pre>
</div>
                        <p>3 บรรทัดแรกเกิดตอนเปิดหน้าครั้งเดียว: Strict Mode ใน <code class="inline-code">next dev</code> จงใจ Mount → Cleanup → Mount ซ้ำ (เรื่องที่ 5.7) คำขอแรกจึงถูกยกเลิกก่อนส่งถึงเซิร์ฟเวอร์ ใน Terminal ของ Docker จะเห็น <code class="inline-code">GET /api/students</code> เพียงครั้งเดียวต่อการโหลด เมื่อ Build จริง (<code class="inline-code">npm run start</code>) จะไม่มีการ Mount ซ้ำ ส่วน 2 บรรทัดหลังเกิดจากปุ่มโหลดใหม่: reloadKey เปลี่ยน → Cleanup ของรอบเดิม → Effect รอบใหม่</p>
                        <p><strong>8.4</strong> ทดสอบความสามารถทั้งหมด: (1) ค้นหา "ใจ" (2) เปลี่ยนการเรียงเป็นตามชื่อ (3) เลื่อนเกณฑ์ผ่านเป็น 70 การ์ด "ผ่านเกณฑ์ 70" และสีของเกรดต้องเปลี่ยนพร้อมกัน (4) กด ✕ ลบรายชื่อ (5) เพิ่มชื่อพร้อมคะแนน 120 ต้องขึ้นข้อความแจ้งเตือน และช่องกรอกยังเก็บค่าเดิมไว้ให้แก้ ดังรูปที่ 5.7</p>
                        <div class="image-container">
                            <div>
                                <figure class="custom-image-box" style="max-width: 760px;">
                                    <img src="img/unit5-students-pass70.png" alt="ภาพหน้าจอเมื่อเลื่อนเกณฑ์ผ่านเป็น 70 คะแนน การ์ดแสดงผ่านเกณฑ์ 70 จำนวน 3 คน แถบเกรดของผู้ที่ได้ต่ำกว่า 70 เป็นสีแดง และมีข้อความแจ้งเตือนให้กรอกคะแนนระหว่าง 0 ถึง 100 โดยช่องกรอกยังมีชื่อชูใจ เรียนดี และคะแนน 120" class="responsive-img">
                                    <figcaption class="image-caption">
                                        <strong>รูปที่ 5.7:</strong> เลื่อนเกณฑ์ผ่านเป็น 70 คะแนน: คอมโพเนนต์ 3 ตัวที่ใช้ Context อัปเดตพร้อมกัน และฟอร์มเก็บค่าไว้เมื่อข้อมูลไม่ถูกต้อง
                                        <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพหน้าจอจากการรันโค้ดตัวอย่างจริง</span>
                                    </figcaption>
                                </figure>
                            </div>
                        </div>
                        <p style="font-size:0.9rem; color:#64748b;">💡 ติดตั้งส่วนขยาย <strong>React Developer Tools</strong> ใน Chrome หรือ Edge จะมีแท็บ <strong>⚛ Components</strong> ใน F12 แสดงต้นไม้คอมโพเนนต์ พร้อมค่า Props, State และ Context ของแต่ละตัว ลองคลิก <code class="inline-code">StudentRow</code> แล้วเลื่อนเกณฑ์ผ่าน จะเห็นค่าเปลี่ยนแบบสด ๆ</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 9</div>
                    <div class="step-detail">
                        <strong>ทดลองขอบเขต Server/Client อัปเดตความก้าวหน้า ตรวจคุณภาพ และส่งงาน</strong>
                        <p><strong>9.1 ทดลองข้อผิดพลาดที่พบบ่อยที่สุดของ App Router</strong> (ทำทีละข้อ และคืนค่าไฟล์ทุกครั้ง):</p>
                        <p><strong>(ก)</strong> เพิ่มบรรทัด <code class="inline-code">import { useState } from "react";</code> ใต้คอมเมนต์บรรทัดแรกของ <code class="inline-code">app/students/page.tsx</code> แล้วบันทึก หน้าเว็บและ Terminal (<code class="inline-code">docker compose logs -f app</code>) จะแสดง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>⨯ ./app/students/page.tsx
Error:   x You're importing a module that depends on `useState` into a React Server Component module. This API is only available in Client Components. To fix, mark the file (or its parent) with the `"use client"` directive.
  | Learn more: https://nextjs.org/docs/app/api-reference/directives/use-client
  |

   ,-[/app/app/students/page.tsx:2:1]
 1 | // Server Component (ไม่มี "use client"): สร้าง HTML ส่วนหัวที่เซิร์ฟเวอร์ แล้วฝัง Client Component ไว้ข้างใน
 2 | import { useState } from "react";
   :          ^^^^^^^^
 3 | import StudentBoard from "@/app/components/StudentBoard";
 4 | 
 5 | export const metadata = {
   `----

Import trace for requested module:</pre>
</div>
                        <p><strong>(ข)</strong> ลบบรรทัดที่เพิ่มออก แล้วลองเพิ่ม <code class="inline-code">"use client";</code> เป็นบรรทัดแรกของ <code class="inline-code">page.tsx</code> แทน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>You are attempting to export "metadata" from a component marked with "use client", which is disallowed. "metadata" must be resolved on the server before the page component is rendered. Keep your page as a Server Component and move Client Component logic to a separate file. </pre>
</div>
                        <p>ทั้งสองข้อความบอกวิธีแก้ไว้ชัดเจน: ใช้ Hook ได้เฉพาะใน Client Component และ <code class="inline-code">metadata</code> ต้องอยู่ใน Server Component วิธีที่ถูกต้องคือสิ่งที่ทำมาแล้ว ให้ <code class="inline-code">page.tsx</code> เป็น Server Component แล้วแยกส่วนที่โต้ตอบได้ไปไว้ใน <code class="inline-code">StudentBoard.tsx</code> <strong>ลบ "use client" ออกจาก page.tsx</strong> แล้วตรวจว่าหน้าเว็บกลับมาทำงานปกติ</p>
                        <p><strong>9.2 อัปเดตความก้าวหน้า</strong> แก้ <code class="inline-code">data/milestones.ts</code> หน่วยที่ 4 เป็น "done" หน่วยที่ 5 เป็น "in-progress" และเพิ่มหน่วยที่ 6 (หน้า <code class="inline-code">/progress</code> จะอัปเดตเอง):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">data/milestones.ts (เฉพาะหน่วยที่ 4–6)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>  {
    unit: 4,
    title: "เพิ่มความปลอดภัยของโค้ดด้วย TypeScript",
    skills: ["Interface / Type", "Union Type", "Generics"],
    status: "done",
    link: { href: "/progress", label: "หน้าความก้าวหน้า" },
  },
  {
    unit: 5,
    title: "คอมโพเนนต์และ State ด้วย React",
    skills: ["Props", "useState", "useEffect", "useReducer", "Context"],
    status: "in-progress",
    link: { href: "/students", label: "ระบบคะแนน (แบบคอมโพเนนต์)" },
  },
  {
    unit: 6,
    title: "เชื่อมต่อ RESTful API และยืนยันตัวตน",
    skills: ["fetch", "JWT", "ฐานข้อมูล"],
    status: "planned",
  },
];</pre>
</div>
                        <p><strong>9.3 ตรวจคุณภาพและทดสอบแบบ Production:</strong></p>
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
    <pre>(tsc: ไม่มีข้อความ = ผ่าน)

&gt; first-nextjs-app@0.1.0 lint
&gt; eslint


&gt; first-nextjs-app@0.1.0 build
&gt; next build

▲ Next.js 16.4.6 (Turbopack)
✓ Running next.config.mjs took 39ms
- Cache Components enabled
- Partial Prefetching enabled

  Creating an optimized production build ...
✓ Compiled successfully in 4.6s
  Running TypeScript ...
  Finished TypeScript in 4.1s ...
  Collecting page data using 7 workers ...
  Generating static pages using 7 workers (0/11) ...
  Generating static pages using 7 workers (2/11) 
  Generating static pages using 7 workers (5/11) 
  Generating static pages using 7 workers (8/11) 
✓ Generating static pages using 7 workers (11/11) in 2.0s
  Finalizing page optimization ...

Route (app)
┌ ○ /
├ ○ /_not-found
├ ○ /about
├ ○ /api/hello
├ ○ /api/students
├ ○ /contact
├ ○ /progress
├ ○ /services
└ ○ /students


○  (Static)  prerendered as static content</pre>
</div>
                        <p>ทุกหน้าเป็น <code class="inline-code">○ (Static)</code> รวมถึง <code class="inline-code">/students</code> เพราะส่วนหัวของหน้าสร้างไว้ล่วงหน้าตอน Build ได้ ส่วนข้อมูลนักศึกษาโหลดในเบราว์เซอร์ด้วย useEffect เปิด <code class="inline-code">localhost:3000/students</code> ตรวจอีกครั้ง Console จะเหลือ <code class="inline-code">เริ่มโหลดข้อมูล (ครั้งที่ 1)</code> เพียงบรรทัดเดียว (ไม่มี Strict Mode) แล้วกด <kbd>Ctrl</kbd>+<kbd>C</kbd> และกลับสู่โหมดพัฒนาด้วย <code class="inline-code">docker compose up -d</code></p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ข้อผิดพลาดที่พบบ่อยในหน่วยนี้และวิธีแก้</span>
                            <ul style="margin: 10px 0 0 20px; overflow-wrap: anywhere;">
                                <li><strong><code>You're importing a module that depends on `useState` into a React Server Component module.</code></strong> — ใช้ Hook ในไฟล์ที่ไม่มี "use client" ให้เพิ่ม "use client" ในไฟล์คอมโพเนนต์นั้น (ไม่ใช่ใน page.tsx)</li>
                                <li><strong><code>You are attempting to export "metadata" from a component marked with "use client"</code></strong> — ใส่ "use client" ใน page.tsx หรือ layout.tsx ให้ลบออก แล้วแยกส่วนที่โต้ตอบได้ไปไฟล์อื่น</li>
                                <li><strong><code>Error: usePassScore ต้องใช้ภายใน &lt;PassScoreProvider&gt;</code></strong> — คอมโพเนนต์ที่เรียก usePassScore อยู่นอก Provider ตรวจว่า StudentBoard ครอบทุกอย่างด้วย <code>&lt;PassScoreProvider&gt;</code></li>
                                <li><strong><code>Each child in a list should have a unique "key" prop.</code></strong> — ลืม <code>key={s.id}</code> ใน <code>.map()</code> ของ StudentList</li>
                                <li><strong><code>Too many re-renders. React limits the number of renders to prevent an infinite loop.</code></strong> — เขียน <code>onClick={onDelete(student.id)}</code> ซึ่งเรียกฟังก์ชันทันทีตอน Render ต้องเขียน <code>onClick={() =&gt; onDelete(student.id)}</code> (TypeScript จะเตือนด้วย <code>Type 'void' is not assignable to type 'MouseEventHandler'</code>)</li>
                                <li><strong><code>Maximum update depth exceeded.</code></strong> — เรียก setState ใน useEffect ที่ไม่มี Dependency Array หรือ Dependency เปลี่ยนทุก Render ตรวจ Array ตัวที่สองของ useEffect</li>
                                <li><strong><code>Objects are not valid as a React child (found: object with keys {id, name, score})</code></strong> — แสดง Object ทั้งก้อนใน JSX เช่น <code>{student}</code> ต้องเลือก Property เช่น <code>{student.name}</code></li>
                                <li><strong>ข้อความใน Console แสดง 2 ครั้ง หรือ Effect ทำงาน 2 รอบตอนเปิดหน้า</strong> — ไม่ใช่ข้อผิดพลาด เป็น Strict Mode ในโหมดพัฒนา ถ้าโปรแกรมทำงานผิดเพราะเหตุนี้ แสดงว่า Cleanup ไม่ครบ</li>
                                <li><strong>เลื่อนเกณฑ์ผ่านแล้วการ์ดเปลี่ยน แต่สีเกรดไม่เปลี่ยน</strong> — StudentRow ยังใช้ค่าคงที่ <code>PASS_SCORE</code> แทน <code>usePassScore()</code></li>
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
git commit -m "refactor: split StudentBoard into React components with reducer, effect and context"
git switch main
git merge feature/react-components
git branch -d feature/react-components
git push</pre>
</div>
                        <p style="font-size:0.9rem; color:#64748b;">💡 ดูผลของการ Refactor ได้ด้วย <code class="inline-code">git show --stat HEAD</code> จะเห็นว่า StudentBoard.tsx ลดลงประมาณ 130 บรรทัด และมีไฟล์ใหม่ 9 ไฟล์ที่แต่ละไฟล์สั้นและมีหน้าที่เดียว เมื่อต้องแก้ส่วนใดในอนาคตจึงเปิดเฉพาะไฟล์นั้น</p>
                    </div>
                </div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล (Assignment)</h3>
                <p><strong>ใบงานที่ 5: เพิ่มคอมโพเนนต์และความสามารถใหม่ให้ระบบคะแนนนักศึกษา</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> ทำงานบน Branch ใหม่ชื่อ <code class="inline-code">feature/assignment-5</code> แล้ว:</p>
                <ul style="margin-left: 20px;">
                    <li>สร้างคอมโพเนนต์ใหม่ <code class="inline-code">app/components/students/GradeSummary.tsx</code> ที่รับ Props <code class="inline-code">students: Student[]</code> (กำหนด Type ด้วย Interface) และแสดงจำนวนนักศึกษาแต่ละเกรดเป็นรายการ (ใช้ <code class="inline-code">.map()</code> พร้อม <code class="inline-code">key</code> และไม่แสดงเกรดที่มี 0 คน) แล้วนำไปใช้ใน StudentBoard</li>
                    <li>เพิ่ม Action ใหม่ <code class="inline-code">{ type: "clear" }</code> ใน <code class="inline-code">studentsReducer</code> พร้อมปุ่ม "ล้างรายชื่อ" ใน Toolbar (ส่ง Callback Prop ชื่อ <code class="inline-code">onClear</code>) และยืนยันด้วย <code class="inline-code">confirm()</code> ก่อนล้าง</li>
                    <li>สร้าง Custom Hook <code class="inline-code">hooks/useLocalStorage.ts</code> (ดูเรื่องที่ 5.9) แล้วใช้แทน useState ใน PassScoreProvider ให้เกณฑ์ผ่านยังอยู่หลังรีเฟรชหน้า (ระวัง: localStorage ใช้ได้เฉพาะในเบราว์เซอร์ ให้อ่านค่าใน useEffect)</li>
                    <li>สร้างไฟล์ <code class="inline-code">playground/09-my-reducer.ts</code> ทดสอบ Action "clear" และ Action อื่นอย่างน้อย 3 แบบ แสดงผลด้วย console.log และรันด้วย tsx ได้</li>
                    <li>ตรวจผ่าน tsc และ lint แล้ว Merge เข้า <code class="inline-code">main</code> และ Push ขึ้น GitHub ส่งลิงก์ Repository พร้อมภาพหน้าจอ: (1) หน้า <code class="inline-code">/students</code> ที่มี GradeSummary (2) แท็บ ⚛ Components ของ React Developer Tools ที่แสดงต้นไม้คอมโพเนนต์ (3) ผลการรัน <code class="inline-code">09-my-reducer.ts</code></li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• GradeSummary กำหนด Type ของ Props ถูกต้อง ใช้ key และแสดงผลตามเงื่อนไขได้ถูกต้อง (1 คะแนน)</li>
                    <li>• Action "clear" ทำงานผ่าน Reducer แบบ Immutable และปุ่มใน Toolbar ใช้ Callback Prop ได้ถูกต้อง (1 คะแนน)</li>
                    <li>• useLocalStorage ใช้ Generics และ useEffect ถูกต้อง เกณฑ์ผ่านยังอยู่หลังรีเฟรช และไม่มีข้อผิดพลาดใน Console (1 คะแนน)</li>
                    <li>• ไฟล์ 09-my-reducer.ts รันด้วย tsx ได้ ครอบคลุม Action อย่างน้อย 4 แบบพร้อมคำอธิบาย (1 คะแนน)</li>
                    <li>• tsc และ lint ผ่าน ทำงานบน Branch, Commit ที่สื่อความหมาย, Merge และ Push ขึ้น GitHub ครบถ้วน (1 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/ts-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/ts-runner.js"); ?>"></script>
</body>

</html>
