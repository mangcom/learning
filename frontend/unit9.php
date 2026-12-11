<?php
$base_dir = "../";
$active_nav = "frontend";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 9: การจัดทำเอกสารคู่มือ การส่งมอบงาน และการประยุกต์ใช้ในงานอาชีพ</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo filemtime(__DIR__ . "/../assets/css/style.css"); ?>">
    <style>
        .read-more { font-size: 0.9rem; color: #475569; background: #f0fdf4; border-left: 4px solid #04aa6d; padding: 8px 12px; border-radius: 6px; margin: 12px 0; }
        .read-more a { color: #047857; font-weight: 600; }
        .try-hint { font-size: 0.9rem; color: #1e3a8a; background: #eff6ff; border-left: 4px solid #2563eb; padding: 8px 12px; border-radius: 6px; margin: 12px 0; }
        .ethics-box { font-size: 0.95rem; color: #7f1d1d; background: #fef2f2; border-left: 4px solid #dc2626; padding: 10px 14px; border-radius: 6px; margin: 14px 0; }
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
            <h2>หน่วยที่ 9: การจัดทำเอกสารคู่มือ การส่งมอบงาน และการประยุกต์ใช้ในงานอาชีพ</h2>
            <p>สัปดาห์ที่ 14-15 | เวลาเรียนรวม 10 ชั่วโมง (ทฤษฎี 2 ชม. ปฏิบัติ 8 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p>
                        ซอฟต์แวร์ที่ "รันได้บนเครื่องของเรา" ยังไม่ใช่ซอฟต์แวร์ที่ส่งมอบได้ งานในวิชาชีพจะถือว่าเสร็จเมื่อ <strong>คนอื่นติดตั้งได้ ใช้งานได้ ดูแลต่อได้ และรู้ว่าแต่ละเวอร์ชันเปลี่ยนอะไร</strong> หน่วยสุดท้ายนี้จึงเปลี่ยนระบบคะแนนที่สร้างมาตั้งแต่หน่วยที่ 5 ให้เป็น <strong>เวอร์ชัน 1.0.0</strong> ที่พร้อมส่งมอบ ใน 4 ด้าน: (1) <strong>เอกสาร</strong> README สำหรับนักพัฒนา คู่มือผู้ใช้สำหรับครู และ CHANGELOG (2) <strong>การติดตั้งใช้งานจริง</strong> ด้วย Production Build แบบ standalone, Docker Image แบบ Multi-stage และ Docker Compose ที่รวมเว็บ, Score API และฐานข้อมูลในคำสั่งเดียว (3) <strong>ระบบอัตโนมัติ</strong> ตรวจค่าตั้งค่าตอนเริ่มระบบ, Health Check และ CI ด้วย GitHub Actions (4) <strong>การจัดการเวอร์ชันและการส่งมอบ</strong> ด้วย Semantic Versioning, git tag และรายการตรวจรับงาน
                    </p>
                    <p>
                        ทุกขั้นในปฏิบัติการทำจริงและพบปัญหาจริงที่มักเจอเมื่อส่งมอบงานครั้งแรก เช่น Image แบบขั้นเดียวใหญ่ 1.8 GB (แบบ Multi-stage เหลือ 337 MB), build ล้มเพราะ Score API ยังไม่เปิด, Trivy พบช่องโหว่ HIGH/CRITICAL 35 รายการใน npm ที่ติดมากับ base image และ CI ล้มใน clone ใหม่เพราะยังไม่มี Type ที่ Next.js สร้างให้ หลักของหน่วยนี้คือ <strong>"ถ้าต้องอธิบายด้วยปาก แปลว่ายังเขียนเอกสารไม่ครบ"</strong> และ <strong>"ถ้าต้องทำด้วยมือทุกครั้ง แปลว่าควรทำให้อัตโนมัติ"</strong>
                    </p>
                </div>
            </section>

            <div class="link-course-box">
                🔗 <strong>เชื่อมโยงกับหน่วยที่ 8 และวิชา Back-End:</strong> หน่วยนี้ต่อจากโปรเจกต์ first-nextjs-app และ Score API ที่ผ่านการทดสอบและตรวจความปลอดภัยใน
                <a href="unit8.php">หน่วยที่ 8: การทดสอบระบบ การแก้จุดบกพร่อง การวัดประสิทธิภาพ และการตรวจสอบความปลอดภัยซอฟต์แวร์</a>
                (ใช้ Trivy สแกน Image ของเราเอง และนำคำสั่งตรวจคุณภาพไปใส่ใน CI) การเขียนเอกสารและติดตั้ง API เชื่อมโยงกับ
                <a href="<?php echo $base_dir; ?>backend/unit10.php">วิชา Back-End หน่วยที่ 10: Project Documentation &amp; Deployment</a>
                ปฏิบัติการต้องมีพื้นที่ว่างในเครื่องอย่างน้อย 5 GB สำหรับ Docker Image ที่สร้างขึ้นและแคชของการ build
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
                        <td>1. อธิบายประเภทของเอกสารซอฟต์แวร์ ผู้อ่าน และองค์ประกอบของ README และคู่มือผู้ใช้ที่ดีได้<br>2. อธิบายความแตกต่างของค่าตั้งค่าตอน Build และตอน Run, หลักการของ Docker Multi-stage Build และ Health Check ได้<br>3. อธิบายหลักการของ CI, Semantic Versioning และ Conventional Commits ได้</td>
                    </tr>
                    <tr>
                        <td><strong>ด้านทักษะ (Practice - P)</strong></td>
                        <td>1. เขียน README.md, คู่มือผู้ใช้ และ CHANGELOG.md ด้วย Markdown ได้<br>2. สร้าง Docker Image สำหรับใช้งานจริงของเว็บ Next.js และ Score API และติดตั้งทั้งระบบด้วย Docker Compose ได้<br>3. เขียน Workflow ของ GitHub Actions ที่ตรวจ Type, lint, test, สแกนช่องโหว่ และ build ได้<br>4. กำหนดเลขเวอร์ชัน ติด git tag และส่งมอบงานตามรายการตรวจรับได้</td>
                    </tr>
                    <tr>
                        <td><strong>ด้านเจตคติ (Attitude - A)</strong></td>
                        <td>1. รับผิดชอบต่อผู้รับช่วงงาน: ส่งมอบงานที่ติดตั้งได้จริง พร้อมเอกสารที่ถูกต้องตรงกับระบบ<br>2. ปกป้องความลับและข้อมูลส่วนบุคคลของผู้ใช้ และนำเสนอผลงานของตนเองได้อย่างมั่นใจและเป็นระบบ</td>
                    </tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 9</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-9-1">เรื่องที่ 9.1: เอกสารในงานพัฒนาซอฟต์แวร์ — ใครอ่าน และต้องมีอะไร</a></li>
                    <li><a href="#topic-9-2">เรื่องที่ 9.2: Markdown และการเขียน README และคู่มือผู้ใช้</a></li>
                    <li><a href="#topic-9-3">เรื่องที่ 9.3: ค่าตั้งค่าและความลับ — Environment Variables ตอน Build และตอน Run</a></li>
                    <li><a href="#topic-9-4">เรื่องที่ 9.4: Production Build และ Docker Image แบบ Multi-stage</a></li>
                    <li><a href="#topic-9-5">เรื่องที่ 9.5: Docker Compose สำหรับใช้งานจริง และ Health Check</a></li>
                    <li><a href="#topic-9-6">เรื่องที่ 9.6: Continuous Integration ด้วย GitHub Actions</a></li>
                    <li><a href="#topic-9-7">เรื่องที่ 9.7: Semantic Versioning, Conventional Commits และ CHANGELOG</a></li>
                    <li><a href="#topic-9-8">เรื่องที่ 9.8: การส่งมอบงาน การนำเสนอ และการประยุกต์ใช้ในงานอาชีพ</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: เตรียมระบบคะแนนเวอร์ชัน 1.0.0 ให้พร้อมส่งมอบ (9 ขั้นตอน)</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#2563eb;">
                <strong>▶ วิธีใช้บทเรียนนี้</strong>
                <p>กล่องโค้ด <strong>TypeScript</strong> มีปุ่ม <strong style="color:#2563eb;">▶ ตรวจ Type แล้วรัน</strong> และ <strong style="color:#7c3aed;">⚡ รันแบบ tsx</strong> เหมือนหน่วยที่ 4–8</p>
                <ul style="margin: 8px 0 8px 20px; line-height: 1.8;">
                    <li>Docker, Docker Compose และ GitHub Actions ทำงานในหน้าเว็บนี้ไม่ได้ ตัวอย่างในส่วนทฤษฎีจึง <strong>จำลองกลไกแบบย่อ</strong> เช่น ตัวตรวจ README, ตัวคำนวณขนาด Layer, ลำดับการเปิดบริการตาม Health Check และตัวคำนวณเลขเวอร์ชัน แล้วใช้เครื่องมือจริงในปฏิบัติการ</li>
                    <li>กล่องที่เขียนว่า <strong>Output</strong> คือผลลัพธ์จากการรันจริงทั้งหมด: Next.js 16.4, Docker Engine 29.9, Docker Compose 5.6, Trivy 0.77 และ actionlint 1.7.12 ส่วน Workflow ของ GitHub Actions ตรวจรูปแบบด้วย actionlint และทดลองรันทุกคำสั่งใน clone ใหม่บนคอนเทนเนอร์ <code class="inline-code">node:22</code></li>
                </ul>
                <p><strong>คลิกแก้ไขโค้ดได้เลย</strong> บรรทัดที่ขึ้นต้นด้วย <code class="inline-code">// ❌</code> ให้ลบ <code class="inline-code">//</code> ออกแล้วกดตรวจ Type ถ้าแก้จนสับสนให้กด <strong>↺ คืนค่าเดิม</strong></p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <!-- ===================== 9.1 ===================== -->
                <h4 class="topic-title" id="topic-9-1">เรื่องที่ 9.1: เอกสารในงานพัฒนาซอฟต์แวร์ — ใครอ่าน และต้องมีอะไร</h4>
                <p>
                    <strong>เอกสารซอฟต์แวร์ (Software Documentation)</strong> คือทุกอย่างที่เขียนไว้ให้คนอื่นเข้าใจ ติดตั้ง ใช้งาน หรือพัฒนาซอฟต์แวร์ต่อได้โดยไม่ต้องถามผู้สร้าง เอกสารที่ดีเริ่มจากคำถามว่า <strong>"ใครอ่าน และอ่านเพื่อทำอะไร"</strong> เพราะผู้อ่านแต่ละกลุ่มต้องการข้อมูลต่างกันมาก ครูที่ใช้ระบบคะแนนไม่ต้องรู้ว่าใช้ Docker แต่ต้องรู้ว่าปุ่มลบกดแล้วกู้คืนไม่ได้ ส่วนนักพัฒนาที่รับช่วงต่อต้องรู้ว่าตั้งค่าตัวแปรอะไรบ้างก่อนเปิดระบบ รูปที่ 9.1 แบ่งเอกสารตามผู้อ่าน 4 กลุ่ม
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit9-docs-map.svg" alt="แผนภาพเอกสารซอฟต์แวร์แบ่งตามผู้อ่าน 4 กลุ่ม: ลูกค้าหรือผู้ว่าจ้างอ่านข้อกำหนดความต้องการ เอกสารส่งมอบงาน และผลการทดสอบรับงาน, นักพัฒนาอ่าน README CHANGELOG เอกสาร API และคอมเมนต์ในโค้ด, ผู้ดูแลระบบอ่านวิธีติดตั้ง ไฟล์ตัวอย่างค่าตั้งค่า Health Check และวิธีสำรองข้อมูล, ผู้ใช้งานอ่านคู่มือผู้ใช้ ภาพหน้าจอ ปัญหาที่พบบ่อย และช่องทางติดต่อ ด้านล่างแสดงไฟล์ที่สร้างในปฏิบัติการ" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 9.1:</strong> เอกสารของซอฟต์แวร์แบ่งตามผู้อ่าน และไฟล์ที่สร้างในปฏิบัติการของหน่วยนี้
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="24%">เอกสาร</th><th width="40%">ตอบคำถามอะไร</th><th>ตัวอย่างในระบบคะแนน</th></tr>
                    <tr><td><strong>ข้อกำหนดความต้องการ</strong> (Specification, SRS)</td><td>ระบบต้องทำอะไรได้ ใครใช้ ข้อจำกัดคืออะไร เขียน <strong>ก่อน</strong> พัฒนาเพื่อให้ทุกฝ่ายตกลงตรงกัน</td><td>"ครูต้องเพิ่ม แก้ไข และลบนักศึกษาได้ คะแนนอยู่ในช่วง 0–100 ผู้ที่ไม่ได้เข้าสู่ระบบดูได้อย่างเดียว"</td></tr>
                    <tr><td><strong>README.md</strong></td><td>โปรเจกต์นี้คืออะไร เริ่มต้นใช้งานอย่างไร ตั้งค่าอะไร ทดสอบอย่างไร เป็นหน้าแรกของ Repository บน GitHub</td><td>ปฏิบัติการขั้นตอนที่ 7</td></tr>
                    <tr><td><strong>คู่มือผู้ใช้</strong> (User Guide)</td><td>ใช้งานแต่ละหน้าที่อย่างไร เขียนด้วยภาษาของผู้ใช้ พร้อมภาพหน้าจอ</td><td><code>docs/USER-GUIDE.md</code> สำหรับครู</td></tr>
                    <tr><td><strong>CHANGELOG.md</strong></td><td>แต่ละเวอร์ชันเพิ่ม แก้ หรือลบอะไร (เรื่องที่ 9.7)</td><td>เวอร์ชัน 0.7.0, 0.8.0 และ 1.0.0</td></tr>
                    <tr><td><strong>เอกสาร API</strong></td><td>Endpoint, Request, Response และรหัสข้อผิดพลาด (มักใช้มาตรฐาน OpenAPI)</td><td>Score API (วิชา Back-End หน่วยที่ 10)</td></tr>
                    <tr><td><strong>ADR</strong> (Architecture Decision Record)</td><td>ทำไมจึงเลือกแบบนี้ เลือกแล้วเสียอะไร บันทึกสั้น ๆ ทีละการตัดสินใจ</td><td>"ใช้ CSP แบบไม่มี Nonce เพื่อคง Partial Prerendering" (หน่วยที่ 8)</td></tr>
                </table>
                <p>
                    หลักการเขียนที่ใช้ได้กับทุกเอกสาร: <strong>เขียนให้ทำตามได้</strong> (คำสั่งคัดลอกไปวางแล้วทำงานได้จริง), <strong>ทดสอบเอกสาร</strong> (ให้เพื่อนที่ไม่เคยเห็นโปรเจกต์ทำตามบนเครื่องใหม่), <strong>เก็บไว้กับโค้ด</strong> (เอกสารอยู่ใน Repository เดียวกัน แก้โค้ดเมื่อไหร่แก้เอกสารใน commit เดียวกัน แนวคิดนี้เรียกว่า Docs as Code) และ <strong>ไม่ใส่ความลับ</strong> (รหัสผ่านจริงหรือ Token ห้ามอยู่ในเอกสาร ใช้ค่าตัวอย่างแทน) ตัวอย่างต่อไปนี้ตรวจ README ตามรายการที่ทีมพัฒนามักใช้ โดยเทียบ README ที่ create-next-app สร้างให้ (ย่อ) กับ README ที่เขียนในปฏิบัติการ (ย่อ):
                </p>
<div class="code-window" data-run-ts>
    <div class="code-header">
        <span class="code-lang">TypeScript</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>interface Rule {
  label: string;
  check: (md: string) =&gt; boolean; // คืน true = ผ่าน
}

const rules: Rule[] = [
  { label: "มีชื่อโปรเจกต์ (หัวข้อระดับ 1)", check: (md) =&gt; /^# \S/m.test(md) },
  { label: "บอกว่าระบบทำอะไร ให้ใครใช้", check: (md) =&gt; /สำหรับ|for /i.test(md.split("\n## ")[0]) },
  { label: "มีวิธีเริ่มต้นใช้งาน", check: (md) =&gt; /^## .*(เริ่มต้น|ติดตั้ง|Getting Started)/im.test(md) },
  { label: "มีคำสั่งในกล่องโค้ด", check: (md) =&gt; /```\w*\n[\s\S]+?```/.test(md) },
  { label: "อธิบายค่าตั้งค่า (Environment Variables)", check: (md) =&gt; /\b[A-Z][A-Z0-9]*_[A-Z0-9_]+\b/.test(md) },
  { label: "มีวิธีรันเทสต์", check: (md) =&gt; /npm run (test|coverage)/.test(md) },
  { label: "มีภาพหน้าจอพร้อมคำอธิบายภาพ", check: (md) =&gt; /!\[[^\]]+\]\([^)]+\)/.test(md) },
  { label: "บอกผู้จัดทำหรือช่องทางติดต่อ", check: (md) =&gt; /^## .*(ผู้จัดทำ|ติดต่อ|Author|Contact)/im.test(md) },
  { label: "ไม่มีความลับหลุด", check: (md) =&gt; !/(SECRET|PASSWORD)=(?!เปลี่ยน)\S{8,}/.test(md) },
  // ❌ { label: "มีไฟล์ LICENSE", check: "LICENSE" },
];

function review(name: string, md: string) {
  const passed = rules.filter((r) =&gt; r.check(md));
  console.log(`== ${name}: ผ่าน ${passed.length}/${rules.length}`);
  for (const r of rules) console.log(`  ${r.check(md) ? "✓" : "✗"} ${r.label}`);
}

const fence = "```";
const generated = `# first-nextjs-app
This is a Next.js project bootstrapped with create-next-app.
## Getting Started
First, run the development server:
${fence}bash
npm run dev
${fence}
## Learn More`;

const ours = `# ระบบคะแนนนักศึกษา (first-nextjs-app)
เว็บแอปพลิเคชันสำหรับครูบันทึกและติดตามคะแนนนักศึกษา
![หน้าระบบคะแนนเมื่อครูเข้าสู่ระบบ](docs/images/students-teacher.png)
## เริ่มต้นใช้งาน (โหมดพัฒนา)
${fence}bash
docker compose up -d
${fence}
## ค่าตั้งค่า
| API_URL_SERVER | http://api:4000 |
## การทดสอบและตรวจคุณภาพ
docker compose exec app npm run coverage
## ผู้จัดทำ
สมชาย ใจดี`;

review("README ที่ create-next-app สร้างให้", generated);
review("README ของเรา", ours);</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) README ที่ได้มาตอนสร้างโปรเจกต์ผ่านเพียงบางข้อ เพราะเขียนไว้ให้ "ทุกโปรเจกต์" ไม่ได้บอกว่าโปรเจกต์ของเราทำอะไร (2) เพิ่มบรรทัด <code class="inline-code">JWT_SECRET=abcd1234efgh</code> ใน <code class="inline-code">ours</code> แล้วดูว่าข้อสุดท้ายไม่ผ่าน (3) ลบ <code class="inline-code">//</code> หน้าบรรทัด ❌ จะพบ <code class="inline-code">Type 'string' is not assignable to type '(md: string) =&gt; boolean'.</code> เพราะ check ต้องเป็นฟังก์ชัน</div>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://docs.github.com/en/repositories/managing-your-repositorys-settings-and-features/customizing-your-repository/about-readmes" target="_blank" rel="noopener">GitHub Docs — About READMEs</a> · <a href="https://www.writethedocs.org/guide/docs-as-code/" target="_blank" rel="noopener">Write the Docs — Docs as Code</a> · <a href="https://diataxis.fr/" target="_blank" rel="noopener">Diátaxis — กรอบการจัดเอกสาร 4 แบบ</a> · <a href="https://adr.github.io/" target="_blank" rel="noopener">Architectural Decision Records</a></p>

                <!-- ===================== 9.2 ===================== -->
                <h4 class="topic-title" id="topic-9-2">เรื่องที่ 9.2: Markdown และการเขียน README และคู่มือผู้ใช้</h4>
                <p>
                    <strong>Markdown</strong> คือรูปแบบการเขียนข้อความธรรมดาที่แปลงเป็นหน้าเอกสารสวยงามได้ GitHub แสดงไฟล์ <code class="inline-code">.md</code> เป็นหน้าเว็บให้อัตโนมัติ และใช้รูปแบบ <strong>GitHub Flavored Markdown (GFM)</strong> ที่เพิ่มตารางและรายการตรวจเข้ามา ข้อดีคือแก้ด้วยโปรแกรมแก้ไขโค้ดได้ ดูความเปลี่ยนแปลงด้วย <code class="inline-code">git diff</code> ได้ และ VS Code แสดงตัวอย่างได้ทันทีด้วย <strong>Ctrl+Shift+V</strong>
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="34%">เขียนแบบนี้</th><th width="30%">ได้ผลเป็น</th><th>ใช้ใน README ของปฏิบัติการ</th></tr>
                    <tr><td><code># หัวข้อ</code>, <code>## หัวข้อรอง</code></td><td>หัวข้อระดับ 1 และ 2</td><td>ชื่อโปรเจกต์ และหัวข้อแต่ละส่วน</td></tr>
                    <tr><td><code>**ตัวหนา**</code>, <code>`โค้ด`</code></td><td><strong>ตัวหนา</strong>, <code class="inline-code">โค้ด</code></td><td>ชื่อปุ่ม ชื่อไฟล์ และชื่อตัวแปร</td></tr>
                    <tr><td><code>- รายการ</code>, <code>1. ลำดับ</code></td><td>รายการแบบจุด และแบบลำดับเลข</td><td>ความสามารถของระบบ</td></tr>
                    <tr><td><code>[ข้อความ](url)</code></td><td>ลิงก์</td><td>ลิงก์ไปคู่มือผู้ใช้และ Score API</td></tr>
                    <tr><td><code>![คำอธิบายภาพ](path)</code></td><td>รูปภาพ (คำอธิบายภาพช่วยผู้ใช้โปรแกรมอ่านหน้าจอ)</td><td>ภาพหน้าจอใน <code>docs/images/</code></td></tr>
                    <tr><td>สาม backtick ตามด้วยชื่อภาษา เช่น bash</td><td>กล่องโค้ดพร้อมสีตามภาษา</td><td>คำสั่งติดตั้งและทดสอบ</td></tr>
                    <tr><td><code>| หัว | หัว |</code> ขึ้นบรรทัดถัดไปด้วย <code>|---|---|</code></td><td>ตาราง</td><td>ตารางค่าตั้งค่าและเทคโนโลยี</td></tr>
                </table>
                <p>
                    <strong>README ที่ดี</strong> เรียงจากสิ่งที่ผู้อ่านต้องการก่อน: ชื่อและป้ายสถานะ (Badge) → ระบบทำอะไร ให้ใครใช้ → ภาพหน้าจอ → ความสามารถ → เทคโนโลยี → เริ่มต้นใช้งาน → ค่าตั้งค่า → ทดสอบ → ติดตั้งใช้งานจริง → โครงสร้างโฟลเดอร์ → ผู้จัดทำ ส่วน <strong>คู่มือผู้ใช้</strong> เขียนต่างออกไป: ใช้คำของผู้ใช้ ("กดปุ่ม + เพิ่มนักศึกษา" ไม่ใช่ "เรียก Server Action"), เรียงตามงานที่ผู้ใช้ทำ, มีภาพหน้าจอทุกขั้นสำคัญ, เตือนสิ่งที่ย้อนกลับไม่ได้ (การลบ) และมีตารางปัญหาที่พบบ่อย README ที่ยาวควรมีสารบัญ GitHub สร้างจุดเชื่อม (Anchor) ให้ทุกหัวข้อโดยแปลงชื่อหัวข้อเป็นตัวพิมพ์เล็ก ตัดเครื่องหมายวรรคตอน และแทนช่องว่างด้วย <code class="inline-code">-</code> ตัวอย่างนี้สร้างสารบัญแบบเดียวกัน (สังเกตว่าสระและวรรณยุกต์ไทยต้องคงไว้):
                </p>
<div class="code-window" data-run-ts>
    <div class="code-header">
        <span class="code-lang">TypeScript</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// แปลงชื่อหัวข้อเป็น Anchor แบบเดียวกับ GitHub
function slug(heading: string): string {
  return heading
    .trim()
    .toLowerCase()
    .replace(/[^\p{L}\p{M}\p{N}\s_-]/gu, "") // เก็บตัวอักษร (L), สระ/วรรณยุกต์ (M), ตัวเลข (N), ช่องว่าง, _ และ -
    .replace(/\s/g, "-");
}

function tableOfContents(markdown: string): string[] {
  const used = new Map&lt;string, number&gt;(); // หัวข้อชื่อซ้ำ GitHub เติม -1, -2 ต่อท้าย
  const lines: string[] = [];
  for (const line of markdown.split("\n")) {
    const m = /^(#{2,3}) (.+)$/.exec(line);
    if (!m) continue;
    const base = slug(m[2]);
    const n = used.get(base) ?? 0;
    used.set(base, n + 1);
    const anchor = n === 0 ? base : `${base}-${n}`;
    lines.push(`${"  ".repeat(m[1].length - 2)}- [${m[2]}](#${anchor})`);
  }
  return lines;
}

const readme = `# ระบบคะแนนนักศึกษา (first-nextjs-app)
## ความสามารถ
## เริ่มต้นใช้งาน (โหมดพัฒนา)
## ค่าตั้งค่า
## การทดสอบและตรวจคุณภาพ
## ติดตั้งเพื่อใช้งานจริง
### ตรวจสถานะ
## Q&amp;A: ถาม-ตอบ
### ตรวจสถานะ`;

console.log("## สารบัญ\n");
for (const line of tableOfContents(readme)) console.log(line);
// ❌ console.log(tableOfContents(readme.length));</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) สังเกตว่า "เริ่มต้นใช้งาน (โหมดพัฒนา)" กลายเป็น <code class="inline-code">#เริ่มต้นใช้งาน-โหมดพัฒนา</code> ซึ่งตรงกับลิงก์ใน README จริงของปฏิบัติการ (2) หัวข้อ "ตรวจสถานะ" ที่ซ้ำได้ <code class="inline-code">-1</code> ต่อท้าย (3) ลบ <code class="inline-code">\p{M}</code> ออกจากบรรทัด replace แล้วดูว่าสระบนล่างและวรรณยุกต์หายไป ลิงก์จึงใช้ไม่ได้ (4) ลบ <code class="inline-code">//</code> หน้าบรรทัด ❌ จะพบ <code class="inline-code">Argument of type 'number' is not assignable to parameter of type 'string'.</code></div>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://docs.github.com/en/get-started/writing-on-github/getting-started-with-writing-and-formatting-on-github/basic-writing-and-formatting-syntax" target="_blank" rel="noopener">GitHub Docs — Basic writing and formatting syntax</a> · <a href="https://github.github.com/gfm/" target="_blank" rel="noopener">GitHub Flavored Markdown Spec</a> · <a href="https://code.visualstudio.com/docs/languages/markdown" target="_blank" rel="noopener">VS Code — Markdown</a> · <a href="https://developers.google.com/style" target="_blank" rel="noopener">Google developer documentation style guide</a></p>

                <!-- ===================== 9.3 ===================== -->
                <h4 class="topic-title" id="topic-9-3">เรื่องที่ 9.3: ค่าตั้งค่าและความลับ — Environment Variables ตอน Build และตอน Run</h4>
                <p>
                    ระบบเดียวกันติดตั้งได้หลายที่ (เครื่องนักพัฒนา, เครื่องทดสอบ, เครื่องจริง) โดยแต่ละที่ต่างกันแค่ <strong>ค่าตั้งค่า (Configuration)</strong> เช่น URL ของ API และรหัสผ่านฐานข้อมูล หลักที่นิยมคือเก็บค่าเหล่านี้ใน <strong>Environment Variables</strong> แยกจากโค้ด (ข้อ Config ของแนวทาง The Twelve-Factor App) สำหรับ Next.js ต้องเข้าใจเพิ่มอีกข้อว่า <strong>ค่าถูกอ่านเมื่อไหร่</strong> ตามรูปที่ 9.2:
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit9-env.svg" alt="แผนภาพ 3 ช่อง: ตอน Build อ่าน .env และ ARG ใน Dockerfile ตัวแปร NEXT_PUBLIC ถูกแทนค่าลงในไฟล์ JavaScript ทันที ทุกคนเปิดดูได้ในเบราว์เซอร์และเปลี่ยนค่าต้อง Build ใหม่, Docker Image หนึ่งตัวใช้ได้ทุกที่และไม่มีรหัสผ่านอยู่ข้างใน, ตอน Run อ่านค่าจาก environment ใน compose.prod.yaml และ env-file ตอนเซิร์ฟเวอร์ทำงาน เปลี่ยนค่าแค่ restart และ register ตรวจค่าก่อนเปิดรับคำขอ ด้านล่างมีกฎ 3 ข้อ" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 9.2:</strong> ค่าตั้งค่าตอน Build และตอน Run ของ Next.js และกฎการเก็บความลับ
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p>
                    เอกสารของ Next.js ระบุว่า Environment Variables <strong>อยู่เฉพาะฝั่งเซิร์ฟเวอร์</strong> โดยค่าเริ่มต้น ตัวแปรที่ขึ้นต้นด้วย <code class="inline-code">NEXT_PUBLIC_</code> จะถูก <strong>แทนค่าลงในไฟล์ JavaScript ตอน <code>next build</code></strong> เพื่อส่งให้เบราว์เซอร์ หลัง build แล้วเปลี่ยนค่าไม่ได้ และใครก็เปิดดูได้ จึงห้ามใช้กับความลับเด็ดขาด ส่วนตัวแปรฝั่งเซิร์ฟเวอร์อย่าง <code class="inline-code">API_URL_SERVER</code> อ่านตอนเซิร์ฟเวอร์ทำงาน จึงใช้ Docker Image เดียวกันได้ทุกที่ (Build once, run anywhere) ลำดับการโหลดไฟล์คือ <code class="inline-code">.env.$(NODE_ENV).local</code> → <code class="inline-code">.env.local</code> → <code class="inline-code">.env.$(NODE_ENV)</code> → <code class="inline-code">.env</code> (ค่าในไฟล์แรกที่พบชนะ) และตัวแปรที่ตั้งไว้ในระบบอยู่แล้ว เช่นจาก Docker Compose มีลำดับสูงกว่าทุกไฟล์
                </p>
                <p>
                    ความผิดพลาดที่พบบ่อยที่สุดตอนส่งมอบคือ <strong>ลืมตั้งค่า หรือพิมพ์ผิด</strong> แล้วระบบเปิดขึ้นมาได้ แต่พังตอนผู้ใช้กดหน้าแรก หลัก <strong>Fail Fast</strong> คือให้ระบบตรวจค่าตั้งค่าทั้งหมดตอนเริ่มทำงาน ถ้าผิดให้หยุดทันทีพร้อมบอกว่าผิดตรงไหน Next.js มีไฟล์ <code class="inline-code">instrumentation.ts</code> ที่ฟังก์ชัน <code class="inline-code">register()</code> ทำงานครั้งเดียวตอนเซิร์ฟเวอร์เริ่มและต้องเสร็จก่อนรับคำขอแรก จึงเหมาะสำหรับงานนี้ ตัวอย่างนี้ใช้ตรรกะเดียวกับ <code class="inline-code">lib/env.ts</code> ในปฏิบัติการ แล้วจำลองการแทนค่า <code class="inline-code">NEXT_PUBLIC_</code> ตอน build:
                </p>
<div class="code-window" data-run-ts data-mock-api>
    <div class="code-header">
        <span class="code-lang">TypeScript</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>type RawEnv = Record&lt;string, string | undefined&gt;;

function parseServerEnv(env: RawEnv): { API_URL_SERVER: string } {
  const problems: string[] = [];
  const apiUrl = env.API_URL_SERVER?.trim();
  if (!apiUrl) problems.push("API_URL_SERVER ยังไม่ได้ตั้งค่า (ตัวอย่าง: http://api:4000)");
  else if (!/^https?:\/\//.test(apiUrl) || !URL.canParse(apiUrl)) problems.push(`API_URL_SERVER ต้องเป็น URL ที่ขึ้นต้นด้วย http:// หรือ https:// (ได้ "${apiUrl}")`);
  else if (apiUrl.endsWith("/")) problems.push("API_URL_SERVER ต้องไม่ลงท้ายด้วย /");
  for (const name of Object.keys(env)) {
    if (name.startsWith("NEXT_PUBLIC_") &amp;&amp; /SECRET|PASSWORD|TOKEN|KEY/.test(name)) problems.push(`${name} ดูเหมือนเป็นความลับ ห้ามขึ้นต้นด้วย NEXT_PUBLIC_`);
  }
  if (problems.length &gt; 0) throw new Error(`ค่าตั้งค่าไม่ถูกต้อง ${problems.length} รายการ:\n - ${problems.join("\n - ")}`);
  return { API_URL_SERVER: apiUrl! };
}

const cases: [string, RawEnv][] = [
  ["compose.prod.yaml", { API_URL_SERVER: "http://api:4000" }],
  ["ลืมตั้งค่า", {}],
  ["พิมพ์ผิด", { API_URL_SERVER: "api:4000/" }],
  ["ใส่ความลับผิดที่", { API_URL_SERVER: "http://api:4000", NEXT_PUBLIC_JWT_SECRET: "abc" }],
];
for (const [name, env] of cases) {
  try {
    console.log(`✓ ${name}: ${JSON.stringify(parseServerEnv(env))}`);
  } catch (err) {
    console.log(`✗ ${name}: ${(err as Error).message}`);
  }
}
// ❌ parseServerEnv({ API_URL_SERVER: 4000 });

// จำลอง next build: แทน process.env.NEXT_PUBLIC_* ด้วยค่าจริงลงในโค้ดที่จะส่งให้เบราว์เซอร์
const clientCode = `fetch(process.env.NEXT_PUBLIC_API_URL + "/api/students", { headers: { "x-key": process.env.NEXT_PUBLIC_JWT_SECRET } });`;
const buildEnv: RawEnv = { NEXT_PUBLIC_API_URL: "https://api.example.com", NEXT_PUBLIC_JWT_SECRET: "super-secret-value" };
const bundled = clientCode.replace(/process\.env\.(NEXT_PUBLIC_\w+)/g, (_, name: string) =&gt; JSON.stringify(buildEnv[name] ?? ""));
console.log("\nไฟล์ JavaScript ที่เบราว์เซอร์ดาวน์โหลด:\n" + bundled);</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) ดูบรรทัดสุดท้าย: ค่า <code class="inline-code">super-secret-value</code> อยู่ในไฟล์ที่ทุกคนดาวน์โหลดได้ นี่คือเหตุผลที่ห้ามใช้ <code class="inline-code">NEXT_PUBLIC_</code> กับความลับ (2) เพิ่มกรณี <code class="inline-code">["ใช้ HTTPS", { API_URL_SERVER: "https://api.example.com" }]</code> (3) ลบ <code class="inline-code">//</code> หน้าบรรทัด ❌ จะพบ <code class="inline-code">Type 'number' is not assignable to type 'string'.</code> เพราะทุกค่าใน Environment เป็นข้อความเสมอ</div>
                <p>
                    การเก็บความลับในงานจริง: (1) ไฟล์ <code class="inline-code">.env</code>, <code class="inline-code">.env.local</code>, <code class="inline-code">.env.prod</code> ต้องอยู่ใน <code class="inline-code">.gitignore</code> แล้ว Commit เฉพาะไฟล์ตัวอย่าง <code class="inline-code">.env.example</code> ที่ไม่มีค่าจริง (2) สร้างรหัสผ่านและ <code class="inline-code">JWT_SECRET</code> ด้วยตัวสุ่มที่ปลอดภัยสำหรับการเข้ารหัส ไม่ใช่คิดเอง (3) ใน CI ให้เก็บความลับใน <strong>GitHub Secrets</strong> แล้วอ้างถึงด้วย <code class="inline-code">${{ secrets.ชื่อ }}</code> (4) ถ้าความลับเคยถูก Commit แม้จะลบทีหลัง ก็ยังอยู่ในประวัติของ Git ต้อง <strong>เปลี่ยนค่าใหม่ทันที</strong> (Rotate) ไม่ใช่แค่ลบไฟล์
                </p>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://nextjs.org/docs/app/guides/environment-variables" target="_blank" rel="noopener">Next.js — Environment Variables</a> · <a href="https://nextjs.org/docs/app/guides/instrumentation" target="_blank" rel="noopener">Next.js — Instrumentation</a> · <a href="https://12factor.net/config" target="_blank" rel="noopener">The Twelve-Factor App — Config</a> · <a href="https://cheatsheetseries.owasp.org/cheatsheets/Secrets_Management_Cheat_Sheet.html" target="_blank" rel="noopener">OWASP — Secrets Management Cheat Sheet</a></p>

                <!-- ===================== 9.4 ===================== -->
                <h4 class="topic-title" id="topic-9-4">เรื่องที่ 9.4: Production Build และ Docker Image แบบ Multi-stage</h4>
                <p>
                    ตลอดภาคเรียนเรารันเว็บด้วย <code class="inline-code">npm run dev</code> ซึ่งออกแบบมาเพื่อการพัฒนา (โหลดใหม่เมื่อแก้ไฟล์, แสดง Error ละเอียด, ไม่บีบอัดโค้ด) งานจริงต้องใช้ <strong>Production Build</strong>: <code class="inline-code">next build</code> คอมไพล์และบีบอัดโค้ด สร้างหน้าที่สร้างล่วงหน้าได้ (ดูสัญลักษณ์ ○ ◐ ƒ ในตาราง Route ที่ build แสดง) แล้วรันด้วย <code class="inline-code">next start</code> สำหรับ Docker เอกสารของ Next.js แนะนำตัวเลือก <code class="inline-code">output: "standalone"</code> ซึ่งทำให้ build ติดตามว่าทุกหน้าใช้ไฟล์ใดบ้าง แล้วคัดลอกเฉพาะไฟล์ที่จำเป็น (รวมถึงบางส่วนของ node_modules) ไว้ใน <code class="inline-code">.next/standalone</code> พร้อมไฟล์ <code class="inline-code">server.js</code> ขนาดเล็กที่ใช้แทน <code class="inline-code">next start</code> โดยไม่ต้องติดตั้ง node_modules อีก (ต้องคัดลอกโฟลเดอร์ <code class="inline-code">public</code> และ <code class="inline-code">.next/static</code> ไปเอง)
                </p>
                <p>
                    <strong>Docker Multi-stage Build</strong> คือการเขียน Dockerfile หลายขั้น (หลาย <code class="inline-code">FROM</code>) โดยขั้นหลังหยิบเฉพาะผลลัพธ์จากขั้นก่อนด้วย <code class="inline-code">COPY --from=ชื่อขั้น</code> และ Image ที่ได้มีเพียงขั้นสุดท้าย เครื่องมือที่ใช้ตอน build (devDependencies, TypeScript, ซอร์สโค้ด, แคช) จึงไม่ติดไปกับ Image ที่ส่งมอบ ผลจริงในปฏิบัติการตามรูปที่ 9.3: Image แบบขั้นเดียว 1.8 GB เหลือ 337 MB
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit9-multistage.svg" alt="แผนภาพ Dockerfile 3 ขั้น: ขั้นที่ 1 deps ติดตั้ง node_modules ด้วย npm ci, ขั้นที่ 2 builder คัดลอก node_modules และซอร์สโค้ดแล้ว npm run build ได้ .next/standalone, ขั้นที่ 3 runner คัดลอกเฉพาะ standalone static และ public ลบ npm ใช้ผู้ใช้ node มี HEALTHCHECK และรัน node server.js ขั้นที่ 1 และ 2 ถูกทิ้งหลัง build ด้านล่างเป็นกราฟแท่งขนาดจริง แบบขั้นเดียว 1.8 GB แบบ Multi-stage 337 MB" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 9.3:</strong> Docker Multi-stage Build ของเว็บ Next.js และขนาด Image จริงจากปฏิบัติการ
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="30%">แนวปฏิบัติใน Dockerfile</th><th>เหตุผล</th></tr>
                    <tr><td><code>COPY package*.json</code> แล้ว <code>RUN npm ci</code> ก่อน <code>COPY . .</code></td><td>Docker จำผลของแต่ละขั้น (Layer Cache) ถ้า package.json ไม่เปลี่ยน ครั้งต่อไปไม่ต้องติดตั้งใหม่ build เร็วขึ้นมาก</td></tr>
                    <tr><td><code>npm ci</code> แทน <code>npm install</code></td><td>ติดตั้งตาม package-lock.json พอดี ได้เวอร์ชันเดียวกันทุกครั้ง และล้มถ้า lockfile ไม่ตรงกับ package.json</td></tr>
                    <tr><td>ไฟล์ <code>.dockerignore</code></td><td>ไม่ส่ง node_modules, .next, .git และไฟล์ .env เข้าไปตอน build: เร็วขึ้นและความลับไม่หลุดเข้า Image</td></tr>
                    <tr><td><code>USER node</code></td><td>ไม่รันด้วย root ถ้าถูกเจาะ ผู้โจมตีได้สิทธิ์จำกัด</td></tr>
                    <tr><td><code>HEALTHCHECK</code></td><td>ให้ Docker ตรวจเป็นระยะว่าแอปตอบสนองจริง ไม่ใช่แค่ process ยังไม่ตาย (เรื่องที่ 9.5)</td></tr>
                    <tr><td>ติด Tag เป็นเลขเวอร์ชัน เช่น <code>first-nextjs-app:1.0.0</code></td><td>รู้ว่ากำลังรันเวอร์ชันใด และย้อนกลับเวอร์ชันเก่าได้ (ไม่ใช้แค่ <code>latest</code>)</td></tr>
                </table>
                <p>
                    Image ประกอบด้วย <strong>Layer</strong> ซ้อนกัน แต่ละคำสั่ง <code class="inline-code">RUN</code>, <code class="inline-code">COPY</code> สร้าง Layer ใหม่ที่ <strong>เพิ่ม</strong> จากชั้นล่างเสมอ การลบไฟล์ใน Layer ถัดไปจึงแค่ "ซ่อน" ไฟล์ ไม่ได้ทำให้ Image เล็กลง ตัวอย่างนี้ใช้ขนาดจริงจาก <code class="inline-code">docker history</code> ของ Image ในปฏิบัติการ:
                </p>
<div class="code-window" data-run-ts>
    <div class="code-header">
        <span class="code-lang">TypeScript</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>interface Layer {
  step: string;
  mb: number; // ขนาดที่ Layer นี้เพิ่ม (จาก docker history)
  removes?: string; // ไฟล์ที่ถูกลบ (ซ่อน) ใน Layer นี้
}

// node:22-alpine (Alpine 3.25.0, Node.js 22.24.0) ที่ทุก Image ใช้เป็นฐาน
const base: Layer[] = [
  { step: "ADD alpine-minirootfs", mb: 9.12 },
  { step: "ติดตั้ง Node.js (รวม npm และ corepack)", mb: 163 },
  { step: "ติดตั้ง yarn", mb: 5.48 },
];

const naive: Layer[] = [
  ...base,
  { step: "COPY . .", mb: 0.79 },
  { step: "RUN npm install (รวม devDependencies)", mb: 960 },
  { step: "RUN npm run build", mb: 132 },
];

const multiStage: Layer[] = [
  ...base,
  { step: "RUN rm -rf .../npm .../corepack", mb: 0.02, removes: "npm และ corepack" },
  { step: "COPY --from=builder public", mb: 0.03 },
  { step: "COPY --from=builder .next/standalone", mb: 71.8 },
  { step: "COPY --from=builder .next/static", mb: 0.81 },
];
// ❌ multiStage.push({ step: "COPY coverage", mb: "2 MB" });

function report(name: string, layers: Layer[]) {
  const total = layers.reduce((sum, l) =&gt; sum + l.mb, 0);
  console.log(`== ${name}: ${layers.length} Layer รวม ${total.toFixed(1)} MB`);
  for (const l of layers.slice(base.length)) {
    console.log(`  + ${l.mb.toFixed(2).padStart(7)} MB  ${l.step}${l.removes ? `  (ซ่อน ${l.removes} แต่ไฟล์ยังอยู่ใน Layer ฐาน)` : ""}`);
  }
}

report("แบบขั้นเดียว", naive);
report("Multi-stage + standalone", multiStage);</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) สังเกตว่า Layer ที่ลบ npm เพิ่มขนาด 0.02 MB ไม่ได้ลดลง 163 MB เพราะ npm อยู่ใน Layer ฐาน (ในปฏิบัติการเราลบ npm เพื่อให้ไม่มีโปรแกรมที่มีช่องโหว่ในระบบไฟล์ที่ใช้รัน ไม่ใช่เพื่อลดขนาด) (2) ลอง Layer ใหม่ <code class="inline-code">{ step: "RUN npm install &amp;&amp; rm -rf node_modules", mb: 0 }</code> ในคำสั่งเดียว ซึ่งเป็นวิธีที่ลดขนาดได้จริง (3) ลบ <code class="inline-code">//</code> หน้าบรรทัด ❌ จะพบ <code class="inline-code">Type 'string' is not assignable to type 'number'.</code> (4) ตัวเลขรวมต่างจาก <code class="inline-code">docker image ls</code> (1.8 GB และ 337 MB) เพราะคำสั่งนั้นนับพื้นที่บนดิสก์ซึ่งรวมข้อมูลอื่นของ Image ด้วย</div>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://nextjs.org/docs/app/api-reference/config/next-config-js/output" target="_blank" rel="noopener">Next.js — output (standalone)</a> · <a href="https://nextjs.org/docs/app/guides/self-hosting" target="_blank" rel="noopener">Next.js — Self-Hosting</a> · <a href="https://docs.docker.com/build/building/multi-stage/" target="_blank" rel="noopener">Docker Docs — Multi-stage builds</a> · <a href="https://docs.docker.com/build/building/best-practices/" target="_blank" rel="noopener">Docker Docs — Building best practices</a></p>

                <!-- ===================== 9.5 ===================== -->
                <h4 class="topic-title" id="topic-9-5">เรื่องที่ 9.5: Docker Compose สำหรับใช้งานจริง และ Health Check</h4>
                <p>
                    ในหน่วยที่ 6–8 เราเปิด Score API และเว็บแยกกันคนละโฟลเดอร์ในโหมดพัฒนา การส่งมอบจริงควรเปิดได้ทั้งระบบด้วยคำสั่งชุดเดียว ไฟล์ <code class="inline-code">compose.prod.yaml</code> ในปฏิบัติการรวม 3 บริการตามรูปที่ 9.4 จุดสำคัญคือ <strong>บริการในไฟล์ Compose เดียวกันอยู่ในเครือข่ายเดียวกัน และเรียกกันด้วยชื่อบริการ</strong>: เว็บเรียก API ที่ <code class="inline-code">http://api:4000</code> และ API เชื่อมฐานข้อมูลที่โฮสต์ <code class="inline-code">db</code> ฐานข้อมูลจึงไม่ต้องเปิดพอร์ตออกนอกเครื่องเลย (ลดช่องทางโจมตี) ส่วน API เปิดเฉพาะ <code class="inline-code">127.0.0.1</code> ให้ขั้นตอน build ของเว็บเรียกได้
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit9-compose.svg" alt="แผนภาพระบบใน compose.prod.yaml: เบราว์เซอร์เข้าพอร์ต 3000 ของบริการ web ซึ่งเรียก api ด้วย http://api:4000 และ api เชื่อม db ด้วยชื่อ db ทั้งสามอยู่ในเครือข่ายของ Compose แต่ละบริการมี Health Check คือ /api/hello, /api/health และ pg_isready, depends_on แบบ service_healthy ทำให้ db พร้อมก่อน api และ api พร้อมก่อน web, ด้านล่างเตือนว่าต้องเปิด db และ api ก่อน build web" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 9.4:</strong> สถาปัตยกรรมของระบบคะแนนเมื่อติดตั้งจริงด้วย Docker Compose และลำดับการเปิดบริการตาม Health Check
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p>
                    <strong>Health Check</strong> คือคำสั่งที่ Docker รันเป็นระยะเพื่อถามว่า "แอปพร้อมให้บริการจริงหรือไม่" สถานะของคอนเทนเนอร์จะเป็น <code class="inline-code">starting</code> → <code class="inline-code">healthy</code> หรือ <code class="inline-code">unhealthy</code> ต่างจากสถานะ "Up" ที่บอกแค่ว่า process ยังทำงาน Health Check ที่ดีต้อง <strong>ตรวจสิ่งที่แอปพึ่งพาด้วย</strong>: ในปฏิบัติการ <code class="inline-code">/api/health</code> ของ Score API รันคำสั่ง <code class="inline-code">SELECT 1</code> กับฐานข้อมูล ตอบ 200 เมื่อพร้อม และ 503 เมื่อฐานข้อมูลใช้ไม่ได้ เมื่อใช้คู่กับ <code class="inline-code">depends_on: condition: service_healthy</code> Compose จะรอให้บริการที่พึ่งพา healthy ก่อนจึงเปิดบริการถัดไป ส่วน <code class="inline-code">restart: unless-stopped</code> สั่งให้เปิดคอนเทนเนอร์ใหม่อัตโนมัติเมื่อหยุดเพราะ Error ตัวอย่างนี้จำลองการคำนวณลำดับการเปิดของ Compose:
                </p>
<div class="code-window" data-run-ts>
    <div class="code-header">
        <span class="code-lang">TypeScript</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>interface Service {
  name: string;
  startSec: number; // เวลาที่ใช้เปิดคอนเทนเนอร์
  healthySec: number | null; // เวลาหลังเปิดจนผ่าน Health Check (null = ไม่ผ่านเลย)
  dependsOn: string[];
}

const services: Service[] = [
  { name: "web", startSec: 1, healthySec: 3, dependsOn: ["api"] },
  { name: "db", startSec: 1, healthySec: 5, dependsOn: [] },
  { name: "api", startSec: 1, healthySec: 2, dependsOn: ["db"] },
];
// ❌ services.push({ name: "cache", startSec: 1, healthySec: 1, dependsOn: "api" });

const readyAt = new Map&lt;string, number | null&gt;();
const timeline: [number, string][] = [];

function bringUp(name: string, chain: string[] = []): number | null {
  if (readyAt.has(name)) return readyAt.get(name)!;
  if (chain.includes(name)) throw new Error(`พึ่งพากันเป็นวง: ${[...chain, name].join(" → ")}`);
  const svc = services.find((s) =&gt; s.name === name);
  if (!svc) throw new Error(`ไม่มีบริการชื่อ ${name}`);
  let startAt = 0;
  for (const dep of svc.dependsOn) {
    const depReady = bringUp(dep, [...chain, name]);
    if (depReady === null) {
      timeline.push([Infinity, `✗ ${name}: dependency failed to start: container ${dep} is unhealthy`]);
      readyAt.set(name, null);
      return null;
    }
    startAt = Math.max(startAt, depReady);
  }
  timeline.push([startAt, `${name} Starting`]);
  timeline.push([startAt + svc.startSec, `${name} Started (Health Check: starting)`]);
  const ready = svc.healthySec === null ? null : startAt + svc.startSec + svc.healthySec;
  timeline.push([ready ?? Infinity, ready === null ? `${name} unhealthy` : `${name} Healthy ✓`]);
  readyAt.set(name, ready);
  return ready;
}

for (const s of services) bringUp(s.name);
timeline.sort((a, b) =&gt; a[0] - b[0]);
for (const [t, msg] of timeline) console.log(`${Number.isFinite(t) ? `วินาทีที่ ${String(t).padStart(2)}` : "      ภายหลัง"}  ${msg}`);</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) แม้ประกาศ web ไว้ก่อน แต่ db เปิดก่อนเสมอเพราะลำดับมาจาก dependsOn (2) เปลี่ยน healthySec ของ db เป็น <code class="inline-code">null</code> (เช่น รหัสผ่านฐานข้อมูลผิด) แล้วดูว่า api และ web ไม่ถูกเปิดเลย (3) เพิ่ม <code class="inline-code">"web"</code> ใน dependsOn ของ db แล้วดูข้อความพึ่งพากันเป็นวง (4) ลบ <code class="inline-code">//</code> หน้าบรรทัด ❌ จะพบ <code class="inline-code">Type 'string' is not assignable to type 'string[]'.</code></div>
                <p>
                    ข้อควรระวังที่พบจริงในปฏิบัติการ: Next.js ต้องเรียก Score API <strong>ตอน build</strong> เพื่อสร้างหน้า <code class="inline-code">/students/1</code>, <code class="inline-code">/students/2</code>, ... ไว้ล่วงหน้า (จาก <code class="inline-code">generateStaticParams</code> ในหน่วยที่ 7) แต่คำสั่ง <code class="inline-code">docker compose up --build</code> จะ <strong>build ทุก Image ก่อนเปิดบริการใด ๆ</strong> build ของเว็บจึงล้มด้วย <code class="inline-code">Failed to collect page data for /students/[id]</code> วิธีแก้คือเปิด db และ api ก่อนด้วย <code class="inline-code">--wait</code> (รอจน healthy) แล้วจึง build และเปิด web ซึ่งเขียนไว้ใน README ด้วย
                </p>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://docs.docker.com/compose/how-tos/production/" target="_blank" rel="noopener">Docker Docs — Use Compose in production</a> · <a href="https://docs.docker.com/compose/how-tos/startup-order/" target="_blank" rel="noopener">Control startup order</a> · <a href="https://docs.docker.com/reference/dockerfile/#healthcheck" target="_blank" rel="noopener">Dockerfile — HEALTHCHECK</a> · <a href="https://docs.docker.com/compose/how-tos/environment-variables/variable-interpolation/" target="_blank" rel="noopener">Compose — Variable interpolation</a></p>

                <!-- ===================== 9.6 ===================== -->
                <h4 class="topic-title" id="topic-9-6">เรื่องที่ 9.6: Continuous Integration ด้วย GitHub Actions</h4>
                <p>
                    <strong>Continuous Integration (CI)</strong> คือการรวมโค้ดของทุกคนเข้าด้วยกันบ่อย ๆ โดยมีระบบอัตโนมัติตรวจทุกครั้ง ถ้าตรวจไม่ผ่านจะรู้ทันทีว่า commit ไหนทำพัง ส่วน <strong>Continuous Delivery/Deployment (CD)</strong> คือขั้นต่อไปที่นำเวอร์ชันที่ผ่านการตรวจขึ้นระบบจริงอัตโนมัติ <strong>GitHub Actions</strong> เป็นบริการ CI/CD ที่มากับ GitHub เขียนเป็นไฟล์ YAML ใน <code class="inline-code">.github/workflows/</code> ส่วนประกอบหลักคือ <strong>on</strong> (เหตุการณ์ที่สั่งให้ทำงาน เช่น push, pull_request), <strong>jobs</strong> (งาน แต่ละงานได้เครื่องเสมือนใหม่ที่สะอาด ตาม <code class="inline-code">runs-on</code>), <strong>steps</strong> (ขั้นตอนเรียงกัน) ซึ่งแต่ละขั้นเป็นคำสั่ง <code class="inline-code">run</code> หรือเรียก <strong>action</strong> สำเร็จรูปด้วย <code class="inline-code">uses</code> เช่น <code class="inline-code">actions/checkout@v7</code> ทุกขั้นต้องจบด้วย exit code 0 ถ้าขั้นใดไม่ใช่ 0 งานจะหยุดและถือว่าล้ม
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit9-ci.svg" alt="แผนภาพ CI: git push หรือ Pull Request สั่งให้ job quality บน ubuntu-latest ทำงาน 8 ขั้นเรียงกัน คือ checkout และ setup-node 22, npm ci, typegen และ tsc, lint, coverage 41 tests, Trivy fs, เปิด Score API ด้วย compose และ build ถ้าทุกขั้นผ่าน ป้าย CI ใน README เป็นสีเขียวและ Pull Request พร้อม Merge ถ้ามีขั้นล้ม GitHub แจ้งเตือนและป้ายเป็นสีแดง ตัวอย่างจริงคือ clone ใหม่ไม่มี .next ทำให้ tsc หา PageProps ไม่เจอ แก้ด้วย next typegen" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 9.5:</strong> Workflow CI ของโปรเจกต์ในปฏิบัติการ และผลเมื่อผ่านหรือล้ม
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p>
                    คุณค่าของ CI คือ <strong>ทุกครั้งเริ่มจากเครื่องที่สะอาด</strong> จึงพบปัญหาที่ "บนเครื่องผมใช้ได้" เช่นในปฏิบัติการ บนเครื่องนักพัฒนามีโฟลเดอร์ <code class="inline-code">.next</code> ที่ <code class="inline-code">next dev</code> สร้างไว้ <code class="inline-code">tsc</code> จึงรู้จัก Type <code class="inline-code">PageProps</code> แต่ใน clone ใหม่ไม่มี ทำให้ตรวจ Type ล้มทั้งที่โค้ดถูกต้อง แก้ด้วยการสั่ง <code class="inline-code">next typegen</code> ก่อน ตัวอย่างนี้จำลองตัวรันขั้นตอนที่หยุดทันทีเมื่อขั้นใดคืน exit code ที่ไม่ใช่ 0:
                </p>
<div class="code-window" data-run-ts>
    <div class="code-header">
        <span class="code-lang">TypeScript</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>interface Runner {
  files: Set&lt;string&gt;; // ไฟล์และโฟลเดอร์ที่มีในเครื่อง CI ตอนนี้
}
interface Step {
  name: string;
  run: (r: Runner) =&gt; number; // exit code: 0 = ผ่าน
}

const steps: Step[] = [
  { name: "actions/checkout@v7", run: (r) =&gt; { ["src", "package-lock.json"].forEach((f) =&gt; r.files.add(f)); return 0; } },
  { name: "npm ci", run: (r) =&gt; (r.files.has("package-lock.json") ? (r.files.add("node_modules"), 0) : 1) },
  // { name: "npx next typegen", run: (r) =&gt; (r.files.add(".next/types"), 0) },
  { name: "npx tsc --noEmit", run: (r) =&gt; (r.files.has(".next/types") ? 0 : 2) },
  { name: "npm run lint", run: () =&gt; 0 },
  { name: "npm run coverage", run: (r) =&gt; (r.files.add("coverage"), 0) },
  { name: "npm run build", run: (r) =&gt; (r.files.add(".next/standalone"), 0) },
];
// ❌ steps.push({ name: "deploy", run: () =&gt; "ok" });

function runJob(jobSteps: Step[]): boolean {
  const runner: Runner = { files: new Set() }; // ทุกครั้งเริ่มจากเครื่องว่าง
  for (const step of jobSteps) {
    const code = step.run(runner);
    if (code !== 0) {
      console.log(`✗ ${step.name}  (exit code ${code})`);
      const skipped = jobSteps.slice(jobSteps.indexOf(step) + 1).map((s) =&gt; s.name);
      console.log(`  ข้ามขั้นที่เหลือ: ${skipped.join(", ")}`);
      return false;
    }
    console.log(`✓ ${step.name}`);
  }
  return true;
}

console.log(runJob(steps) ? "\n✅ CI ผ่าน" : "\n❌ CI ล้ม");</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) รันครั้งแรก CI ล้มที่ tsc เหมือนในปฏิบัติการ เพราะเครื่องว่างยังไม่มี <code class="inline-code">.next/types</code> (2) ลบ <code class="inline-code">//</code> หน้าขั้น <code class="inline-code">npx next typegen</code> แล้วรันใหม่ (3) ลบ <code class="inline-code">"package-lock.json"</code> ออกจากขั้น checkout แล้วดูว่า npm ci ล้ม (ลืม commit lockfile) (4) ลบ <code class="inline-code">//</code> หน้าบรรทัด ❌ จะพบ <code class="inline-code">Type 'string' is not assignable to type 'number'.</code></div>
                <p>
                    แนวปฏิบัติของ Workflow ที่ดี: กำหนด <code class="inline-code">permissions: contents: read</code> (สิทธิ์น้อยที่สุด), ระบุเวอร์ชันของ action เสมอ (<code class="inline-code">@v7</code> ไม่ใช่ <code class="inline-code">@main</code>), ใช้ <code class="inline-code">cache: npm</code> ใน setup-node ให้ติดตั้งเร็วขึ้น, ตั้ง <code class="inline-code">timeout-minutes</code> กันงานค้าง และตรวจไฟล์ YAML ก่อน push ด้วย <strong>actionlint</strong> ซึ่งพบทั้งการพิมพ์ชื่อตัวแปรผิด เช่น <code class="inline-code">github.repo_owner</code> และปัญหาในสคริปต์ shell ผ่าน shellcheck เมื่อ Workflow ทำงานบน GitHub แล้ว นำ <strong>ป้ายสถานะ (Badge)</strong> ไปแสดงใน README ได้ที่ <code class="inline-code">https://github.com/ชื่อผู้ใช้/ชื่อ-repo/actions/workflows/ci.yml/badge.svg</code> และตั้งค่า Branch protection ให้ Merge ได้เฉพาะเมื่อ CI ผ่าน
                </p>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://docs.github.com/en/actions/get-started/understand-github-actions" target="_blank" rel="noopener">GitHub Docs — Understanding GitHub Actions</a> · <a href="https://docs.github.com/en/actions/reference/workflows-and-actions/workflow-syntax" target="_blank" rel="noopener">Workflow syntax</a> · <a href="https://github.com/actions/setup-node" target="_blank" rel="noopener">actions/setup-node</a> · <a href="https://github.com/rhysd/actionlint" target="_blank" rel="noopener">actionlint</a> · <a href="https://nextjs.org/docs/app/api-reference/cli/next" target="_blank" rel="noopener">Next.js CLI — next typegen</a></p>

                <!-- ===================== 9.7 ===================== -->
                <h4 class="topic-title" id="topic-9-7">เรื่องที่ 9.7: Semantic Versioning, Conventional Commits และ CHANGELOG</h4>
                <p>
                    <strong>Semantic Versioning (SemVer)</strong> คือการตั้งเลขเวอร์ชันเป็น <strong>MAJOR.MINOR.PATCH</strong> ที่บอกผู้ใช้ได้ทันทีว่าอัปเดตแล้วจะกระทบอะไร (รูปที่ 9.6): เพิ่ม <strong>PATCH</strong> เมื่อแก้บั๊กโดยไม่เปลี่ยนการใช้งาน, เพิ่ม <strong>MINOR</strong> เมื่อเพิ่มความสามารถที่ของเดิมยังใช้ได้ (PATCH กลับเป็น 0) และเพิ่ม <strong>MAJOR</strong> เมื่อเปลี่ยนแบบที่ทำให้ของเดิมใช้ไม่ได้ (Breaking Change) เวอร์ชัน <strong>0.x.y</strong> หมายถึงยังพัฒนาอยู่ อะไรก็เปลี่ยนได้ ส่วน <strong>1.0.0</strong> คือการประกาศว่าพร้อมใช้งานจริง ซึ่งเป็นการตัดสินใจของทีม ไม่ได้คำนวณจากโค้ด ตัวเลขนี้ใช้กับไลบรารีใน package.json ด้วย เช่น <code class="inline-code">"^9.0.3"</code> หมายถึงยอมรับ 9.x.y ที่ใหม่กว่า แต่ไม่ยอมรับ 10.0.0
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit9-semver.svg" alt="แผนภาพเลขเวอร์ชัน 1.0.0 แยกเป็น MAJOR เปลี่ยนแบบทำให้ของเดิมใช้ไม่ได้ ตรงกับ commit feat! หรือ BREAKING CHANGE, MINOR เพิ่มความสามารถ ตรงกับ feat, PATCH แก้บั๊ก ตรงกับ fix ส่วน chore docs test ci build refactor ไม่เปลี่ยนเลขเวอร์ชัน ด้านล่างเป็นเส้นเวลา tag v0.7.0 หน่วยที่ 7, v0.8.0 หน่วยที่ 8 และ v1.0.0 หน่วยที่ 9 ส่งมอบใช้งานจริง" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 9.6:</strong> Semantic Versioning, ประเภทของ Conventional Commits และ git tag ของโปรเจกต์ในปฏิบัติการ
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p>
                    <strong>Conventional Commits</strong> คือรูปแบบข้อความ commit <code class="inline-code">ประเภท(ขอบเขต): คำอธิบาย</code> ที่เราใช้มาตั้งแต่หน่วยที่ 5 เช่น <code class="inline-code">feat:</code> เพิ่มความสามารถ, <code class="inline-code">fix:</code> แก้บั๊ก, <code class="inline-code">docs:</code>, <code class="inline-code">test:</code>, <code class="inline-code">ci:</code>, <code class="inline-code">build:</code>, <code class="inline-code">refactor:</code> และเติม <code class="inline-code">!</code> หลังประเภทเมื่อเป็น Breaking Change ข้อดีคือเครื่องมือคำนวณเวอร์ชันถัดไปและร่าง CHANGELOG ได้อัตโนมัติ ส่วน <strong>CHANGELOG.md</strong> ตามแนวทาง Keep a Changelog เขียนให้ <strong>คน</strong> อ่าน (ไม่ใช่คัดลอก git log มาทั้งหมด) เรียงเวอร์ชันใหม่ไว้บน แต่ละเวอร์ชันมีวันที่และแบ่งหมวด Added, Changed, Deprecated, Removed, Fixed และ Security ตัวอย่างนี้คำนวณเวอร์ชันถัดไปจากข้อความ commit:
                </p>
<div class="code-window" data-run-ts>
    <div class="code-header">
        <span class="code-lang">TypeScript</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>type Bump = "major" | "minor" | "patch" | "none";

interface Commit { type: string; breaking: boolean; subject: string }

function parse(message: string): Commit | null {
  const m = /^(\w+)(\([\w-]+\))?(!)?: (.+)$/.exec(message);
  if (!m) return null; // ไม่ตรงรูปแบบ Conventional Commits
  return { type: m[1], breaking: m[3] === "!" || /BREAKING CHANGE/.test(message), subject: m[4] };
}

function bumpOf(c: Commit): Bump {
  if (c.breaking) return "major";
  if (c.type === "feat") return "minor";
  if (c.type === "fix" || c.type === "perf") return "patch";
  return "none";
}

function nextVersion(current: string, messages: string[]): string {
  const order: Bump[] = ["none", "patch", "minor", "major"];
  let bump: Bump = "none";
  for (const msg of messages) {
    const c = parse(msg);
    if (!c) { console.log(`  ⚠ ไม่ตรงรูปแบบ: "${msg}"`); continue; }
    const b = bumpOf(c);
    console.log(`  ${b.padEnd(5)} ← ${msg}`);
    if (order.indexOf(b) &gt; order.indexOf(bump)) bump = b;
  }
  let [major, minor, patch] = current.split(".").map(Number);
  if (bump === "major") { major++; minor = 0; patch = 0; }
  else if (bump === "minor") { minor++; patch = 0; }
  else if (bump === "patch") patch++;
  return `${major}.${minor}.${patch}`;
}
// ❌ const forced: Bump = "huge";

// commit จริงในโปรเจกต์ระหว่าง v0.8.0 กับ v1.0.0
const sinceV080 = [
  "build: add standalone multi-stage Dockerfile, production compose, env check and CI workflow",
  "docs: add README, user guide and changelog for 1.0.0",
  "ci: generate route types before type check",
];
console.log("v0.8.0 → v" + nextVersion("0.8.0", sinceV080));

// ตัวอย่างงานหลังส่งมอบ
const afterRelease = ["fix: keep search text after deleting a student", "feat(students): export scores as CSV", "updated stuff"];
console.log("\nv1.0.0 → v" + nextVersion("1.0.0", afterRelease));</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) commit ระหว่าง 0.8.0 กับ 1.0.0 ไม่มี feat หรือ fix เลย ตัวคำนวณจึงไม่เปลี่ยนเลข แต่ทีมตัดสินใจประกาศ 1.0.0 เพราะพร้อมใช้งานจริง: เครื่องมือแนะนำได้ แต่คนเป็นผู้ตัดสินใจ (2) เปลี่ยน <code class="inline-code">"feat(students): ..."</code> เป็น <code class="inline-code">"feat(api)!: rename score to points"</code> แล้วดูว่ากลายเป็น 2.0.0 (3) ข้อความ <code class="inline-code">"updated stuff"</code> ไม่ตรงรูปแบบ จึงไม่มีใครรู้ว่าเปลี่ยนอะไร (4) ลบ <code class="inline-code">//</code> หน้าบรรทัด ❌ จะพบ <code class="inline-code">Type '"huge"' is not assignable to type 'Bump'.</code></div>
                <p>
                    เมื่อพร้อมออกเวอร์ชันใหม่ ให้ปรับเลขใน <code class="inline-code">package.json</code> ด้วย <code class="inline-code">npm version 1.0.0 --no-git-tag-version</code> (แก้ package-lock.json ให้ด้วย), เขียน CHANGELOG แล้ว commit จากนั้นติด <strong>git tag แบบมีคำอธิบาย (Annotated Tag)</strong> ด้วย <code class="inline-code">git tag -a v1.0.0 -m "..."</code> และส่งขึ้น GitHub ด้วย <code class="inline-code">git push --follow-tags</code> (tag ไม่ถูก push ไปกับ commit โดยอัตโนมัติ) บน GitHub สร้าง <strong>Release</strong> จาก tag พร้อมคัดลอกส่วนของเวอร์ชันนั้นจาก CHANGELOG เป็น Release notes ได้ และติด tag ย้อนหลังให้ commit เก่าได้ด้วย <code class="inline-code">git tag -a v0.7.0 &lt;commit&gt;</code>
                </p>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://semver.org/" target="_blank" rel="noopener">Semantic Versioning 2.0.0</a> · <a href="https://www.conventionalcommits.org/en/v1.0.0/" target="_blank" rel="noopener">Conventional Commits 1.0.0</a> · <a href="https://keepachangelog.com/en/1.1.0/" target="_blank" rel="noopener">Keep a Changelog 1.1.0</a> · <a href="https://git-scm.com/book/en/v2/Git-Basics-Tagging" target="_blank" rel="noopener">Pro Git — Tagging</a> · <a href="https://docs.npmjs.com/cli/commands/npm-version" target="_blank" rel="noopener">npm version</a></p>

                <!-- ===================== 9.8 ===================== -->
                <h4 class="topic-title" id="topic-9-8">เรื่องที่ 9.8: การส่งมอบงาน การนำเสนอ และการประยุกต์ใช้ในงานอาชีพ</h4>
                <p>
                    <strong>การส่งมอบงาน (Handover)</strong> คือการโอนความรับผิดชอบระบบจากผู้พัฒนาไปยังผู้ใช้หรือผู้ดูแลต่อ งานจะถือว่าส่งมอบสำเร็จเมื่อผู้รับ <strong>ติดตั้งได้เอง ใช้งานได้เอง และรู้ว่าเมื่อมีปัญหาต้องทำอะไร</strong> ในงานจ้างจริงจะมีการ <strong>ทดสอบเพื่อรับงาน (UAT: User Acceptance Testing)</strong> ที่ผู้ใช้ทดลองทำงานจริงตามรายการที่ตกลงไว้ใน Specification แล้วลงนามรับงาน รายการตรวจรับต่อไปนี้ใช้กับโครงงานในรายวิชาได้ทันที:
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="22%">หมวด</th><th>รายการตรวจรับ (Delivery Checklist)</th></tr>
                    <tr><td><strong>โค้ด</strong></td><td>อยู่ใน Repository พร้อม tag เวอร์ชันที่ส่งมอบ, branch main ผ่าน CI, ไม่มีความลับหรือไฟล์ .env จริงใน Repository (ตรวจทั้งประวัติ)</td></tr>
                    <tr><td><strong>ติดตั้ง</strong></td><td>คนอื่นทำตาม README บนเครื่องใหม่แล้วเปิดระบบได้, มี .env.example ครบทุกตัวแปร, Docker Image ติด Tag เวอร์ชัน, ทุกบริการ healthy</td></tr>
                    <tr><td><strong>คุณภาพ</strong></td><td>เทสต์ผ่านทั้งหมด, ผลสแกน Trivy/ZAP/SonarQube ล่าสุดพร้อมเหตุผลของรายการที่ยอมรับความเสี่ยง (หน่วยที่ 8)</td></tr>
                    <tr><td><strong>เอกสาร</strong></td><td>README, คู่มือผู้ใช้พร้อมภาพหน้าจอที่ตรงกับเวอร์ชันปัจจุบัน, CHANGELOG, บัญชีทดสอบและวิธีเปลี่ยนรหัสผ่านเริ่มต้น</td></tr>
                    <tr><td><strong>ข้อมูลและการดูแล</strong></td><td>วิธีสำรองและกู้คืนฐานข้อมูล (เช่น <code>pg_dump</code>), ใครติดต่อเมื่อระบบมีปัญหา, ข้อจำกัดที่รู้อยู่แล้ว (Known Issues)</td></tr>
                </table>
                <div class="ethics-box">⚖️ <strong>ข้อมูลส่วนบุคคลและลิขสิทธิ์:</strong> ชื่อและคะแนนของนักศึกษาเป็นข้อมูลส่วนบุคคลตาม พ.ร.บ.คุ้มครองข้อมูลส่วนบุคคล (PDPA) ระบบที่ส่งมอบต้องเก็บข้อมูลเท่าที่จำเป็น ให้เข้าถึงเฉพาะผู้มีสิทธิ์ และ <strong>ห้ามนำข้อมูลจริงของผู้อื่นมาใช้ทดสอบ ใส่ในภาพหน้าจอของคู่มือ หรือแสดงในการนำเสนอและ Portfolio</strong> ให้ใช้ข้อมูลสมมติแทน (ข้อมูลตัวอย่างในรายวิชานี้เป็นชื่อสมมติทั้งหมด) ส่วนโค้ด รูปภาพ และไลบรารีของผู้อื่นต้องใช้ตามสัญญาอนุญาต (License) เช่น MIT ที่ Next.js และ React ใช้ และควรระบุ License ของโครงงานของตนเองด้วย</div>
                <p>
                    <strong>การนำเสนอโครงงาน</strong> ในเวลา 10–15 นาทีควรเรียงเป็น: (1) ปัญหาและผู้ใช้ (2) สาธิตการใช้งานจริงตามสถานการณ์ของผู้ใช้ ไม่ใช่ไล่ทุกหน้า (3) สถาปัตยกรรมด้วยภาพเดียว (เช่นรูปที่ 9.4) (4) การรับประกันคุณภาพ: เทสต์ ผลสแกน CI (5) ปัญหาที่เจอและวิธีแก้ ซึ่งแสดงความเข้าใจได้ดีกว่าการบอกว่าไม่มีปัญหา (6) สิ่งที่จะพัฒนาต่อ เตรียมแผนสำรองเสมอ เช่น วิดีโอสาธิตสั้น ๆ เผื่อระบบหรือเครือข่ายมีปัญหาตอนนำเสนอ
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="24%">ตำแหน่งงาน</th><th width="40%">ทักษะจากรายวิชานี้ที่ใช้โดยตรง</th><th>หลักฐานใน Portfolio</th></tr>
                    <tr><td><strong>Front-End Developer</strong></td><td>React, Next.js, TypeScript, Tailwind CSS, การเข้าถึงได้ (Accessibility), Core Web Vitals</td><td>เว็บที่เปิดดูได้จริง, ผล Lighthouse</td></tr>
                    <tr><td><strong>Full-Stack Developer</strong></td><td>Route Handlers, Server Actions, REST API, JWT, PostgreSQL</td><td>Repository ทั้งเว็บและ API พร้อม README</td></tr>
                    <tr><td><strong>QA / Test Engineer</strong></td><td>Vitest, Testing Library, Coverage, การเขียนกรณีทดสอบค่าขอบ</td><td>ชุดเทสต์และรายงาน Coverage</td></tr>
                    <tr><td><strong>DevOps / DevSecOps</strong></td><td>Docker, Compose, GitHub Actions, Trivy, ZAP, SonarQube</td><td>Workflow ที่ผ่าน, Dockerfile, รายงานความปลอดภัย</td></tr>
                </table>
                <p>
                    <strong>Portfolio</strong> ที่ดีไม่ได้วัดจากจำนวนโปรเจกต์ แต่วัดว่าผู้อ่านเข้าใจงานได้เร็วแค่ไหน: README ที่มีภาพหน้าจอและวิธีติดตั้ง, ประวัติ commit ที่สื่อความหมาย, ป้าย CI สีเขียว และ CHANGELOG ที่แสดงการพัฒนาต่อเนื่อง ซึ่งทั้งหมดคือสิ่งที่ทำในหน่วยนี้ ทักษะที่ทำให้ทำงานในทีมได้คือการเขียนอธิบาย การรับคำวิจารณ์ผ่าน Pull Request และการเรียนรู้เครื่องมือใหม่จากเอกสารต้นทาง เพราะเครื่องมือเปลี่ยนเร็ว (เช่น Next.js 16 ที่ใช้ในรายวิชานี้เปลี่ยนชื่อ Middleware เป็น Proxy และเพิ่ม Cache Components)
                </p>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://nextjs.org/docs/app/guides/production-checklist" target="_blank" rel="noopener">Next.js — Production Checklist</a> · <a href="https://docs.github.com/en/repositories/releasing-projects-on-github/about-releases" target="_blank" rel="noopener">GitHub Docs — About releases</a> · <a href="https://choosealicense.com/" target="_blank" rel="noopener">Choose an open source license</a> · <a href="https://www.postgresql.org/docs/current/backup-dump.html" target="_blank" rel="noopener">PostgreSQL — SQL Dump (pg_dump)</a></p>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ตัวอย่างการปฏิบัติการทีละขั้นตอน (Step-by-Step Walkthrough)</h3>
                <p>
                    ปฏิบัติการนี้เตรียมระบบคะแนน (first-nextjs-app และ Score API) ให้เป็น <strong>เวอร์ชัน 1.0.0 ที่พร้อมส่งมอบ</strong> แบ่งเป็น 3 ช่วง
                    <strong>ช่วงที่ 1 (ขั้นตอนที่ 1–5)</strong> ทำให้ติดตั้งได้จริง: ตรวจค่าตั้งค่า, Docker Image แบบ Multi-stage, Compose ทั้งระบบ และสแกน Image ของเราเอง
                    <strong>ช่วงที่ 2 (ขั้นตอนที่ 6)</strong> ทำให้ตรวจอัตโนมัติด้วย GitHub Actions
                    <strong>ช่วงที่ 3 (ขั้นตอนที่ 7–9)</strong> เอกสาร เลขเวอร์ชัน และการส่งมอบ ผลจริงที่ได้:
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="34%">สิ่งที่วัด</th><th width="22%">ก่อน</th><th width="22%">หลัง</th><th>ขั้นตอน</th></tr>
                    <tr><td>ขนาด Docker Image ของเว็บ</td><td>1.8 GB (ขั้นเดียว)</td><td>337 MB</td><td>2</td></tr>
                    <tr><td>ลืมตั้ง API_URL_SERVER</td><td>เว็บเปิดได้แต่ใช้งานไม่ได้</td><td>หยุดทันที exit code 1</td><td>1–2</td></tr>
                    <tr><td>ติดตั้งทั้งระบบ</td><td>เปิด 2 โฟลเดอร์ด้วยมือ</td><td>Compose 3 บริการ healthy</td><td>4</td></tr>
                    <tr><td>Trivy: HIGH/CRITICAL ใน Image ของเรา</td><td>35</td><td>0</td><td>5</td></tr>
                    <tr><td>CI ใน clone ใหม่</td><td>ล้มที่ tsc</td><td>ผ่านทุกขั้น</td><td>6</td></tr>
                    <tr><td>เทสต์ / เอกสาร / เวอร์ชัน</td><td>34 / README ของเทมเพลต / 0.1.0</td><td>41 / README + คู่มือ + CHANGELOG / v1.0.0</td><td>1, 7, 8</td></tr>
                </table>
                <p>ไฟล์ที่สร้างใหม่และแก้ไขในหน่วยนี้ (โฟลเดอร์ first-nextjs-app และ score-api ต้องอยู่ข้างกัน):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">โครงสร้างไฟล์</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>first-nextjs-app/
├── lib/env.ts, instrumentation.ts   ← ใหม่: ตรวจค่าตั้งค่าตอนเริ่มระบบ (ขั้นตอนที่ 1)
├── tests/unit/env.test.ts           ← ใหม่
├── next.config.mjs                  ← แก้: output: "standalone" (ขั้นตอนที่ 2)
├── Dockerfile, .dockerignore        ← ใหม่: Image แบบ Multi-stage (ขั้นตอนที่ 2, 5)
├── compose.prod.yaml                ← ใหม่: เว็บ + Score API + PostgreSQL (ขั้นตอนที่ 4)
├── .env.prod.example                ← ใหม่ (ไฟล์ .env.prod จริงห้าม commit)
├── .github/workflows/ci.yml         ← ใหม่: GitHub Actions (ขั้นตอนที่ 6)
├── README.md                        ← เขียนใหม่ (ขั้นตอนที่ 7)
├── docs/USER-GUIDE.md, docs/images/ ← ใหม่: คู่มือผู้ใช้และภาพหน้าจอ (ขั้นตอนที่ 7)
├── CHANGELOG.md                     ← ใหม่ (ขั้นตอนที่ 8)
└── package.json, data/milestones.ts ← แก้: เวอร์ชัน 1.0.0 (ขั้นตอนที่ 8)
score-api/
├── src/server.js                    ← แก้: ตรวจค่าตั้งค่า และ /api/health ตรวจฐานข้อมูล (ขั้นตอนที่ 3)
└── Dockerfile, .dockerignore        ← ใหม่ (ขั้นตอนที่ 3)</pre>
</div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>เตรียม Branch และตรวจค่าตั้งค่าตอนเริ่มระบบ (Fail Fast)</strong>
                        <p><strong>1.1</strong> เปิด Score API แล้วสร้าง Branch ใหม่ในทั้งสองโปรเจกต์ (ต้อง Merge งานหน่วยที่ 8 เข้า main แล้ว):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd score-api
git switch main
git switch -c feature/docker-prod
docker compose up -d
cd ../first-nextjs-app
git switch main
git switch -c feature/release
docker compose up -d</pre>
</div>
                        <p><strong>1.2</strong> สร้าง <code class="inline-code">lib/env.ts</code> ตรวจค่าตั้งค่าทั้งหมดและรวบรวมทุกปัญหาไว้ใน Error เดียว (ผู้ติดตั้งแก้ได้ครบในรอบเดียว):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">lib/env.ts</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ตรวจค่าตั้งค่า (Environment Variables) ที่ระบบต้องใช้ ตั้งแต่ตอนเริ่มเซิร์ฟเวอร์ (Fail Fast)
// ถ้าลืมตั้งหรือพิมพ์ผิด ระบบจะหยุดพร้อมบอกชื่อตัวแปรทันที ไม่ใช่ไปพังตอนผู้ใช้เปิดหน้าเว็บ
export interface ServerEnv {
  API_URL_SERVER: string; // URL ของ Score API ที่เซิร์ฟเวอร์ Next.js เรียก
}

type RawEnv = Record&lt;string, string | undefined&gt;;

export class EnvError extends Error {
  constructor(public readonly problems: string[]) {
    super(`ค่าตั้งค่าไม่ถูกต้อง ${problems.length} รายการ:\n - ${problems.join("\n - ")}`);
    this.name = "EnvError";
  }
}

function isHttpUrl(value: string): boolean {
  try {
    const url = new URL(value);
    return url.protocol === "http:" || url.protocol === "https:";
  } catch {
    return false;
  }
}

export function parseServerEnv(env: RawEnv): ServerEnv {
  const problems: string[] = [];
  const apiUrl = env.API_URL_SERVER?.trim();

  if (!apiUrl) problems.push("API_URL_SERVER ยังไม่ได้ตั้งค่า (ตัวอย่าง: http://api:4000)");
  else if (!isHttpUrl(apiUrl)) problems.push(`API_URL_SERVER ต้องเป็น URL ที่ขึ้นต้นด้วย http:// หรือ https:// (ได้ "${apiUrl}")`);
  else if (apiUrl.endsWith("/")) problems.push("API_URL_SERVER ต้องไม่ลงท้ายด้วย / (ระบบต่อ path เช่น /api/students ให้เอง)");

  // ความลับห้ามตั้งชื่อขึ้นต้นด้วย NEXT_PUBLIC_ เพราะจะถูกฝังไปในไฟล์ JavaScript ที่ส่งให้เบราว์เซอร์
  for (const name of Object.keys(env)) {
    if (name.startsWith("NEXT_PUBLIC_") &amp;&amp; /SECRET|PASSWORD|TOKEN|KEY/.test(name)) {
      problems.push(`${name} ดูเหมือนเป็นความลับ ห้ามขึ้นต้นด้วย NEXT_PUBLIC_`);
    }
  }

  if (problems.length &gt; 0) throw new EnvError(problems);
  return { API_URL_SERVER: apiUrl! };
}</pre>
</div>
                        <p><strong>1.3</strong> สร้าง <code class="inline-code">instrumentation.ts</code> ที่ <strong>โฟลเดอร์หลักของโปรเจกต์</strong> (ระดับเดียวกับ package.json ไม่ใช่ใน app) ตามเอกสารของ Next.js ฟังก์ชัน <code class="inline-code">register()</code> ถูกเรียกครั้งเดียวตอนเซิร์ฟเวอร์เริ่ม และไม่ถูกเรียกตอน <code class="inline-code">next build</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">instrumentation.ts</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// instrumentation.ts: register() ทำงานครั้งเดียวตอนเซิร์ฟเวอร์ Next.js เริ่ม และต้องเสร็จก่อนรับคำขอแรก
export async function register() {
  // ตรวจเฉพาะเซิร์ฟเวอร์ Node.js (ไม่ใช่ Edge Runtime) และไม่ทำงานตอน next build
  if (process.env.NEXT_RUNTIME === "nodejs") {
    const { parseServerEnv } = await import("./lib/env");
    try {
      const env = parseServerEnv(process.env);
      console.log(`✓ ตรวจค่าตั้งค่าผ่าน: API_URL_SERVER=${env.API_URL_SERVER}`);
    } catch (err) {
      // Fail Fast: หยุดโปรแกรมด้วย exit code 1 ให้ Docker รู้ว่าเริ่มระบบไม่สำเร็จ แทนที่จะเปิดเว็บที่ใช้งานไม่ได้
      console.error(`✗ ${(err as Error).message}`);
      process.exit(1);
    }
  }
}</pre>
</div>
                        <p>ในการทดลองครั้งแรก register() โยน Error อย่างเดียวโดยไม่มี <code class="inline-code">process.exit(1)</code> ผลคือเซิร์ฟเวอร์แสดง <code class="inline-code">✓ Ready</code> แล้วแสดง Error ซ้ำทุกคำขอ โดยคอนเทนเนอร์ยังทำงานอยู่ ซึ่ง Docker มองว่าปกติ จึงต้องสั่งจบโปรแกรมเอง</p>
                        <p><strong>1.4</strong> เขียนเทสต์ <code class="inline-code">tests/unit/env.test.ts</code> (ใช้ <code class="inline-code">it.each</code> ทดสอบหลายกรณีในเทสต์เดียว) แล้วรัน <code class="inline-code">docker compose exec app npx vitest run tests/unit/env.test.ts</code> ต้องได้ <code class="inline-code">Tests 7 passed</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">tests/unit/env.test.ts</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import { describe, expect, it } from "vitest";
import { EnvError, parseServerEnv } from "@/lib/env";

describe("parseServerEnv", () =&gt; {
  it("ผ่านเมื่อ API_URL_SERVER เป็น URL ที่ถูกต้อง", () =&gt; {
    expect(parseServerEnv({ API_URL_SERVER: "http://api:4000" })).toEqual({ API_URL_SERVER: "http://api:4000" });
  });

  it("ตัดช่องว่างหน้าหลังออกให้", () =&gt; {
    expect(parseServerEnv({ API_URL_SERVER: " https://api.example.com " }).API_URL_SERVER).toBe("https://api.example.com");
  });

  it.each([
    [{}, "ยังไม่ได้ตั้งค่า"],
    [{ API_URL_SERVER: "api:4000" }, "ต้องเป็น URL"],
    [{ API_URL_SERVER: "ftp://api:4000" }, "ต้องเป็น URL"],
    [{ API_URL_SERVER: "http://api:4000/" }, "ต้องไม่ลงท้ายด้วย /"],
  ])("ไม่ผ่าน: %o", (env, message) =&gt; {
    expect(() =&gt; parseServerEnv(env)).toThrow(message);
  });

  it("ไม่ยอมให้ความลับขึ้นต้นด้วย NEXT_PUBLIC_ และรวบรวมทุกปัญหาไว้ใน Error เดียว", () =&gt; {
    try {
      parseServerEnv({ NEXT_PUBLIC_JWT_SECRET: "abc" });
      expect.unreachable();
    } catch (err) {
      expect(err).toBeInstanceOf(EnvError);
      expect((err as EnvError).problems).toHaveLength(2);
    }
  });
});</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>Production Build แบบ standalone และ Docker Image แบบ Multi-stage</strong>
                        <p><strong>2.1</strong> เพิ่ม <code class="inline-code">output: "standalone"</code> ใน next.config.mjs:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">next.config.mjs (diff)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>diff --git a/next.config.mjs b/next.config.mjs
index 36d141c..eb80d02 100644
--- a/next.config.mjs
+++ b/next.config.mjs
@@ -27,6 +27,7 @@ const securityHeaders = [
 
 /** @type {import('next').NextConfig} */
 const nextConfig = {
+  output: "standalone", // สร้าง .next/standalone ที่มีเฉพาะไฟล์ที่ต้องใช้จริง สำหรับทำ Docker Image ขนาดเล็ก
   cacheComponents: true,
   partialPrefetching: true,
   allowedDevOrigins: ["192.168.1.45"],</pre>
</div>
                        <p><strong>2.2</strong> สร้าง <code class="inline-code">.dockerignore</code> (สำคัญมาก: ถ้าไม่มี ไฟล์ .env.local และ node_modules ทั้งหมดจะถูกส่งเข้าไปตอน build) และ <code class="inline-code">Dockerfile</code> 3 ขั้นตามรูปที่ 9.3 (บรรทัด <code class="inline-code">RUN rm -rf ... npm</code> เพิ่มในขั้นตอนที่ 5 หลังจากสแกนด้วย Trivy):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.dockerignore</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ไฟล์ที่ไม่ต้องส่งเข้าไปตอน docker build (ทำให้ build เร็วขึ้นและไม่หลุดความลับเข้า Image)
node_modules
.next
.git
coverage
zap
.scannerwork
playground
*.tsbuildinfo
Dockerfile*
compose*.yaml
docker-compose.yml
.env*
!.env.example</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Dockerfile</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># Docker Image สำหรับใช้งานจริง (Production) แบบ Multi-stage: 3 ขั้น แต่ Image สุดท้ายมีแค่ขั้นที่ 3

# ---------- ขั้นที่ 1: ติดตั้ง dependencies ตาม package-lock.json ----------
FROM node:22-alpine AS deps
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci

# ---------- ขั้นที่ 2: build ----------
FROM node:22-alpine AS builder
WORKDIR /app
COPY --from=deps /app/node_modules ./node_modules
COPY . .
# ตอน build Next.js เรียก Score API เพื่อสร้างหน้า /students/1, /students/2, ... ไว้ล่วงหน้า
ARG API_URL_SERVER=http://host.docker.internal:4000
ENV API_URL_SERVER=$API_URL_SERVER
ENV NEXT_TELEMETRY_DISABLED=1
RUN npm run build

# ---------- ขั้นที่ 3: Image ที่ใช้รันจริง มีเฉพาะผลจากการ build ----------
FROM node:22-alpine AS runner
WORKDIR /app
ENV NODE_ENV=production
ENV NEXT_TELEMETRY_DISABLED=1
ENV PORT=3000
ENV HOSTNAME=0.0.0.0
# ตอนรันใช้แค่ node server.js: ลบ npm และ corepack ที่ติดมากับ base image ออก (Trivy พบช่องโหว่ในแพ็กเกจภายใน npm)
RUN rm -rf /usr/local/lib/node_modules/npm /usr/local/lib/node_modules/corepack \
  /usr/local/bin/npm /usr/local/bin/npx /usr/local/bin/corepack
COPY --from=builder --chown=node:node /app/public ./public
COPY --from=builder --chown=node:node /app/.next/standalone ./
COPY --from=builder --chown=node:node /app/.next/static ./.next/static
# ไม่รันด้วย root: ถ้าถูกเจาะ ผู้โจมตีได้สิทธิ์แค่ผู้ใช้ node
USER node
EXPOSE 3000
HEALTHCHECK --interval=10s --timeout=3s --start-period=15s --retries=3 \
  CMD wget -qO- http://127.0.0.1:3000/api/hello &gt; /dev/null || exit 1
CMD ["node", "server.js"]</pre>
</div>
                        <p>
                            <code class="inline-code">ARG API_URL_SERVER</code> ใช้เฉพาะตอน build (ให้ Next.js เรียก Score API สร้างหน้าล่วงหน้า) ค่าเริ่มต้น <code class="inline-code">host.docker.internal:4000</code> คือ Score API ที่เปิดอยู่บนเครื่องเรา ส่วนขั้นที่ 3 ไม่มี API_URL_SERVER เลย ต้องตั้งตอนรันเท่านั้น
                        </p>
                        <p><strong>2.3</strong> Build Image และดูขนาด (ครั้งแรกประมาณ 1–2 นาที) ในปฏิบัติการได้ทดลอง build อีกแบบที่เป็น Dockerfile ขั้นเดียว (<code class="inline-code">COPY . .</code> → <code class="inline-code">npm install</code> → <code class="inline-code">npm run build</code> → <code class="inline-code">npm start</code>) ไว้เปรียบเทียบด้วย:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker build -t first-nextjs-app:1.0.0 .
docker image ls first-nextjs-app</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>PS&gt; docker image ls first-nextjs-app
IMAGE                    ID             DISK USAGE   CONTENT SIZE   EXTRA
first-nextjs-app:1.0.0   5792b27623e8        337MB         86.3MB        
first-nextjs-app:naive   2f89e5e533c2        1.8GB          529MB        </pre>
</div>
                        <p><strong>2.4 ทดสอบ Fail Fast:</strong> รัน Image โดยไม่ตั้งค่า แล้วรันโดยตั้งค่าผิดรูปแบบ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker run --rm first-nextjs-app:1.0.0
echo $LASTEXITCODE
docker run --rm -e API_URL_SERVER=api:4000/ first-nextjs-app:1.0.0</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (คำสั่งแรก)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>▲ Next.js 16.4.6
- Local:         http://localhost:3000
- Network:       http://0.0.0.0:3000
✓ Ready in 0ms
✓ Running next.config took 2ms
✗ ค่าตั้งค่าไม่ถูกต้อง 1 รายการ:
 - API_URL_SERVER ยังไม่ได้ตั้งค่า (ตัวอย่าง: http://api:4000)
exit=1</pre>
</div>
                        <p>คำสั่งที่สองหยุดด้วยข้อความ <code class="inline-code">API_URL_SERVER ต้องเป็น URL ที่ขึ้นต้นด้วย http:// หรือ https:// (ได้ "api:4000/")</code> เช่นกัน</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>เตรียม Score API (Back-End) สำหรับใช้งานจริง</strong>
                        <p><strong>3.1</strong> แก้ <code class="inline-code">src/server.js</code> ของ score-api: ตรวจค่าตั้งค่าก่อนเปิดรับคำขอ (และบังคับให้ <code class="inline-code">JWT_SECRET</code> ยาวพอเมื่อใช้งานจริง) และให้ <code class="inline-code">/api/health</code> ตรวจการเชื่อมต่อฐานข้อมูลจริง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">score-api/src/server.js (diff)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>diff --git a/src/server.js b/src/server.js
index 2e359d2..023c60e 100644
--- a/src/server.js
+++ b/src/server.js
@@ -2,6 +2,18 @@ const express = require("express");
 const cors = require("cors");
 const authRoutes = require("./routes/auth");
 const studentRoutes = require("./routes/students");
+const pool = require("./db");
+
+// Fail Fast: ตรวจค่าตั้งค่าสำคัญก่อนเปิดรับคำขอ (หน่วยที่ 9)
+const missing = ["DB_HOST", "DB_USER", "DB_PASSWORD", "DB_NAME", "JWT_SECRET"].filter((name) =&gt; !process.env[name]);
+if (missing.length &gt; 0) {
+  console.error(`✗ ยังไม่ได้ตั้งค่า: ${missing.join(", ")}`);
+  process.exit(1);
+}
+if (process.env.NODE_ENV === "production" &amp;&amp; process.env.JWT_SECRET.length &lt; 32) {
+  console.error("✗ JWT_SECRET ต้องยาวอย่างน้อย 32 ตัวอักษรเมื่อใช้งานจริง (สร้างด้วย openssl rand -base64 48)");
+  process.exit(1);
+}
 
 const app = express();
 app.disable("x-powered-by"); // ไม่บอกผู้โจมตีว่าใช้ Express (ZAP กฎ 10037)
@@ -23,7 +35,15 @@ app.use((req, res, next) =&gt; {
   next();
 });
 
-app.get("/api/health", (req, res) =&gt; res.json({ status: "ok" }));
+// Health Check: Docker และระบบตรวจสอบเรียกเป็นระยะ ตอบ 200 เมื่อ API และฐานข้อมูลพร้อม, 503 เมื่อฐานข้อมูลใช้ไม่ได้
+app.get("/api/health", async (req, res) =&gt; {
+  try {
+    await pool.query("SELECT 1");
+    res.json({ status: "ok", database: "ok" });
+  } catch {
+    res.status(503).json({ status: "error", database: "unavailable" });
+  }
+});
 app.use("/api", authRoutes);
 app.use("/api/students", studentRoutes);
 </pre>
</div>
                        <p><strong>3.2</strong> สร้าง <code class="inline-code">Dockerfile</code> และ <code class="inline-code">.dockerignore</code> ของ score-api (API เป็น JavaScript ไม่ต้อง build จึงใช้ขั้นเดียว แต่ติดตั้งเฉพาะ dependencies ที่ใช้ตอนรันด้วย <code class="inline-code">--omit=dev</code>):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">score-api/Dockerfile</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># Docker Image สำหรับใช้งานจริงของ Score API
FROM node:22-alpine
WORKDIR /app
ENV NODE_ENV=production
# ติดตั้งเฉพาะ dependencies ที่ใช้ตอนรัน (ไม่เอา nodemon) ตาม package-lock.json
COPY package.json package-lock.json ./
# ติดตั้งเสร็จแล้วลบ npm และ corepack ออก เพราะตอนรันใช้แค่ node (ลดช่องโหว่ที่ Trivy พบในแพ็กเกจภายใน npm)
RUN npm ci --omit=dev &amp;&amp; npm cache clean --force \
  &amp;&amp; rm -rf /usr/local/lib/node_modules/npm /usr/local/lib/node_modules/corepack \
     /usr/local/bin/npm /usr/local/bin/npx /usr/local/bin/corepack
COPY src ./src
USER node
EXPOSE 4000
HEALTHCHECK --interval=10s --timeout=3s --start-period=10s --retries=3 \
  CMD wget -qO- http://127.0.0.1:4000/api/health &gt; /dev/null || exit 1
CMD ["node", "src/server.js"]</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">score-api/.dockerignore</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>node_modules
.git
.env
Dockerfile
docker-compose.yml</pre>
</div>
                        <p>nodemon โหลด server.js ใหม่ให้อัตโนมัติ ตรวจด้วย <code class="inline-code">curl.exe -s http://localhost:4000/api/health</code> ต้องได้ <code class="inline-code">{"status":"ok","database":"ok"}</code> แล้ว commit ใน score-api: <code class="inline-code">git add Dockerfile .dockerignore src/server.js</code> และ <code class="inline-code">git commit -m "build: add production Dockerfile, env check and database health check"</code></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>ติดตั้งทั้งระบบด้วย Docker Compose</strong>
                        <p><strong>4.1</strong> สร้าง <code class="inline-code">compose.prod.yaml</code> ใน first-nextjs-app ตามรูปที่ 9.4 (<code class="inline-code">${DB_USER}</code> คือค่าที่ Compose แทนจากไฟล์ที่ระบุด้วย <code class="inline-code">--env-file</code>):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">compose.prod.yaml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ระบบทั้งหมดสำหรับใช้งานจริง: เว็บ Next.js + Score API + PostgreSQL ในคำสั่งเดียว
# ใช้งาน: docker compose -f compose.prod.yaml --env-file .env.prod up -d --build
name: score-system

services:
  db:
    image: postgres:18
    restart: unless-stopped
    environment:
      POSTGRES_USER: ${DB_USER}
      POSTGRES_PASSWORD: ${DB_PASSWORD}
      POSTGRES_DB: ${DB_NAME}
    volumes:
      - ../score-api/db/init.sql:/docker-entrypoint-initdb.d/init.sql:ro
      - db_data:/var/lib/postgresql
    healthcheck:
      test: ["CMD-SHELL", "pg_isready -U ${DB_USER} -d ${DB_NAME}"]
      interval: 5s
      retries: 20
    # ไม่มี ports: ฐานข้อมูลเข้าถึงได้เฉพาะบริการในเครือข่ายของ Compose เท่านั้น

  api:
    build: ../score-api
    image: score-api:1.0.0
    restart: unless-stopped
    environment:
      DB_HOST: db
      DB_PORT: 5432
      DB_USER: ${DB_USER}
      DB_PASSWORD: ${DB_PASSWORD}
      DB_NAME: ${DB_NAME}
      JWT_SECRET: ${JWT_SECRET}
      CORS_ORIGIN: ${PUBLIC_URL}
    ports:
      - "127.0.0.1:4000:4000" # เปิดเฉพาะเครื่องนี้ ให้ขั้นตอน build ของเว็บเรียกได้ (ภายนอกเข้าไม่ได้)
    depends_on:
      db:
        condition: service_healthy

  web:
    build:
      context: .
      args:
        API_URL_SERVER: http://host.docker.internal:4000 # ใช้ตอน build เท่านั้น
    image: first-nextjs-app:1.0.0
    restart: unless-stopped
    environment:
      API_URL_SERVER: http://api:4000 # ใช้ตอนรัน: เรียก API ผ่านชื่อบริการในเครือข่ายของ Compose
    ports:
      - "3000:3000"
    depends_on:
      api:
        condition: service_healthy

volumes:
  db_data:</pre>
</div>
                        <p><strong>4.2</strong> สร้างไฟล์ตัวอย่าง <code class="inline-code">.env.prod.example</code> และสั่งให้ Git รับไฟล์นี้ (กฎ <code class="inline-code">.env*</code> เดิมจะ ignore ไฟล์นี้ด้วย):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.env.prod.example</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># คัดลอกเป็น .env.prod แล้วเปลี่ยนค่า (ไฟล์ .env.prod ห้าม Commit)
DB_USER=score_app
DB_PASSWORD=เปลี่ยนเป็นรหัสผ่านที่สุ่มขึ้นใหม่
DB_NAME=score_db
# สร้างด้วย: openssl rand -base64 48 (ต้องยาวอย่างน้อย 32 ตัวอักษร)
JWT_SECRET=เปลี่ยนเป็นค่าสุ่มที่ยาวอย่างน้อย32ตัวอักษร
PUBLIC_URL=http://localhost:3000</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.gitignore (diff)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>diff --git a/.gitignore b/.gitignore
index 172a160..5c0870e 100644
--- a/.gitignore
+++ b/.gitignore
@@ -45,3 +45,4 @@ next-env.d.ts
 
 # SonarQube scanner (หน่วยที่ 8)
 .scannerwork/
+!.env.prod.example</pre>
</div>
                        <p>จากนั้นสร้าง <code class="inline-code">.env.prod</code> ตัวจริงโดยคัดลอกจากไฟล์ตัวอย่าง แล้วแทนรหัสผ่านและ JWT_SECRET ด้วยค่าสุ่มจากคำสั่งนี้ (รันสองครั้ง ได้สองค่า ใช้ Node.js ใน Docker ที่มีอยู่แล้ว):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>copy .env.prod.example .env.prod
docker run --rm node:22-alpine node -e "console.log(require('crypto').randomBytes(48).toString('base64'))"
git check-ignore -v .env.prod</pre>
</div>
                        <p>บรรทัดสุดท้ายต้องแสดง <code class="inline-code">.gitignore:34:.env*	.env.prod</code> แปลว่า Git จะไม่ commit ไฟล์นี้</p>
                        <p><strong>4.3</strong> หยุดชุดโหมดพัฒนาทั้งสองโปรเจกต์ก่อน (ใช้พอร์ต 3000 และ 4000 เดียวกัน) ด้วย <code class="inline-code">docker compose down</code> ในแต่ละโฟลเดอร์ แล้วลองเปิดทั้งระบบในคำสั่งเดียว:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>PS&gt; docker compose -f compose.prod.yaml --env-file .env.prod up -d --build
 Image score-api:1.0.0 Building
 Image first-nextjs-app:1.0.0 Building
...
#17 14.13 ⨯ Error [ApiError]: เชื่อมต่อเซิร์ฟเวอร์ไม่ได้ ตรวจว่าเปิด score-api แล้ว
...
#17 14.14 &gt; Build error occurred
#17 14.15 Error: Failed to collect page data for /students/[id]
#17 ERROR: process "/bin/sh -c npm run build" did not complete successfully: exit code: 1
target web: failed to solve: process "/bin/sh -c npm run build" did not complete successfully: exit code: 1</pre>
</div>
                        <p>ล้มเพราะ Compose build ทุก Image ก่อนเปิดบริการใด ๆ ตอน build เว็บจึงยังไม่มี Score API ให้เรียก (เรื่องที่ 9.5) ให้เปิดเป็น 2 ขั้น โดย <code class="inline-code">--wait</code> จะรอจนบริการ healthy:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ตัดบรรทัดความคืบหน้าของ build ออก)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>PS&gt; docker compose -f compose.prod.yaml --env-file .env.prod up -d --build --wait db api
 Image score-api:1.0.0 Building
 Image score-api:1.0.0 Built
 Network score-system_default Creating
 Volume score-system_db_data Creating
 Volume score-system_db_data Created
 Network score-system_default Created
 Container score-system-db-1 Creating
 Container score-system-db-1 Created
 Container score-system-api-1 Creating
 Container score-system-api-1 Created
 Container score-system-db-1 Starting
 Container score-system-db-1 Started
 Container score-system-db-1 Waiting
 Container score-system-db-1 Healthy
 Container score-system-api-1 Starting
 Container score-system-api-1 Started
 Container score-system-db-1 Waiting
 Container score-system-api-1 Waiting
 Container score-system-db-1 Healthy
 Container score-system-api-1 Healthy

PS&gt; docker compose -f compose.prod.yaml --env-file .env.prod up -d --build --wait web
 Image score-api:1.0.0 Building
 Image first-nextjs-app:1.0.0 Building
 Image score-api:1.0.0 Built
 Image first-nextjs-app:1.0.0 Built
 Container score-system-db-1 Running
 Container score-system-api-1 Running
 Container score-system-web-1 Creating
 Container score-system-web-1 Created
 Container score-system-db-1 Waiting
 Container score-system-db-1 Healthy
 Container score-system-api-1 Waiting
 Container score-system-api-1 Healthy
 Container score-system-web-1 Starting
 Container score-system-web-1 Started
 Container score-system-db-1 Waiting
 Container score-system-api-1 Waiting
 Container score-system-web-1 Waiting
 Container score-system-db-1 Healthy
 Container score-system-api-1 Healthy
 Container score-system-web-1 Healthy

# ตรวจอีกครั้งภายหลัง (ระบบทำงานต่อเนื่องมาแล้ว 40 นาที)
PS&gt; docker compose -f compose.prod.yaml ps
NAME                 IMAGE                    COMMAND                  SERVICE   CREATED          STATUS                    PORTS
score-system-api-1   score-api:1.0.0          "docker-entrypoint.s…"   api       40 minutes ago   Up 40 minutes (healthy)   127.0.0.1:4000-&gt;4000/tcp
score-system-db-1    postgres:18              "docker-entrypoint.s…"   db        42 minutes ago   Up 41 minutes (healthy)   5432/tcp
score-system-web-1   first-nextjs-app:1.0.0   "docker-entrypoint.s…"   web       40 minutes ago   Up 40 minutes (healthy)   0.0.0.0:3000-&gt;3000/tcp, [::]:3000-&gt;3000/tcp</pre>
</div>
                        <p><strong>4.4</strong> ตรวจระบบ: เปิด <code class="inline-code">http://localhost:3000/students</code> เข้าสู่ระบบด้วย <code class="inline-code">teacher</code> / <code class="inline-code">password123</code> ลองเพิ่ม แก้ไข และลบนักศึกษา จากนั้นทดสอบ Health Check และสิทธิ์ของคอนเทนเนอร์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>PS&gt; docker compose -f compose.prod.yaml logs web
web-1  | ▲ Next.js 16.4.6
web-1  | - Local:         http://localhost:3000
web-1  | - Network:       http://0.0.0.0:3000
web-1  | ✓ Ready in 0ms
web-1  | ✓ Running next.config took 3ms
web-1  | ✓ ตรวจค่าตั้งค่าผ่าน: API_URL_SERVER=http://api:4000

PS&gt; curl.exe -s http://localhost:4000/api/health
{"status":"ok","database":"ok"}

PS&gt; docker compose -f compose.prod.yaml stop db
 Container score-system-db-1 Stopped
PS&gt; curl.exe -s -w " %{http_code}" http://localhost:4000/api/health
{"status":"error","database":"unavailable"} 503

PS&gt; docker compose -f compose.prod.yaml start db
 Container score-system-db-1 Started
PS&gt; curl.exe -s -w " %{http_code}" http://localhost:4000/api/health
{"status":"ok","database":"ok"} 200

PS&gt; docker exec score-system-web-1 id
uid=1000(node) gid=1000(node) groups=1000(node)</pre>
</div>
                        <p>เมื่อหยุดฐานข้อมูล <code class="inline-code">/api/health</code> ตอบ 503 ทันที และกลับเป็น 200 เมื่อเปิดใหม่ (ฐานข้อมูลอยู่ใน Volume <code class="inline-code">score-system_db_data</code> ข้อมูลไม่หาย) ส่วนคำสั่ง <code class="inline-code">id</code> ยืนยันว่าเว็บรันด้วยผู้ใช้ <code class="inline-code">node</code> ไม่ใช่ root</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>สแกน Docker Image ของเราเองด้วย Trivy</strong>
                        <p><strong>5.1</strong> ในหน่วยที่ 8 สแกนเฉพาะแพ็กเกจของระบบปฏิบัติการ (<code class="inline-code">--pkg-types os</code>) ครั้งนี้สแกนทั้ง Image ที่จะส่งมอบ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>PS&gt; docker run --rm -v trivy-cache:/root/.cache/ -v //var/run/docker.sock:/var/run/docker.sock aquasec/trivy image --severity HIGH,CRITICAL --ignore-unfixed first-nextjs-app:1.0.0
# ครั้งที่ 1: ก่อนลบ npm ออกจาก Image (ตัดเฉพาะเป้าหมายที่พบ)

Total: 35 (HIGH: 34, CRITICAL: 1)

ทั้ง 35 รายการอยู่ใน usr/local/lib/node_modules/npm/... (npm ที่ติดมากับ node:22-alpine)

Library      Vulnerability     Severity  Installed  Fixed Version (ตัวอย่าง 4 รายการแรก)
cross-spawn  CVE-2026-137199   CRITICAL  7.0.6      7.1.0, 6.0.7
brace-expansion CVE-2026-102276   HIGH      2.0.2      5.0.10, 3.0.7, 2.1.5, 1.1.19
ip-address   CVE-2026-69192    HIGH      10.1.0     10.3.1
pacote       CVE-2026-9496     HIGH      19.0.2     21.5.1

# ครั้งที่ 2: หลังเพิ่ม RUN rm -rf ... npm ใน Dockerfile แล้ว build ใหม่
PS&gt; docker run --rm -v trivy-cache:/root/.cache/ -v //var/run/docker.sock:/var/run/docker.sock aquasec/trivy image --severity HIGH,CRITICAL --ignore-unfixed first-nextjs-app:1.0.0

Report Summary
┌───────────────────────────────────────────────────────────────────────────┬──────────┬─────────────────┬─────────┐
│                                  Target                                   │   Type   │ Vulnerabilities │ Secrets │
├───────────────────────────────────────────────────────────────────────────┼──────────┼─────────────────┼─────────┤
│ first-nextjs-app:1.0.0 (alpine 3.25.0)                                    │  alpine  │        0        │    -    │
├───────────────────────────────────────────────────────────────────────────┼──────────┼─────────────────┼─────────┤
│ app/node_modules/@emnapi/runtime/package.json                             │ node-pkg │        0        │    -    │
├───────────────────────────────────────────────────────────────────────────┼──────────┼─────────────────┼─────────┤
│ app/node_modules/@img/colour/package.json                                 │ node-pkg │        0        │    -    │
... (อีก 22 แพ็กเกจของแอป ทุกรายการเป็น 0)</pre>
</div>
                        <p>
                            ทั้ง 35 รายการ (HIGH 34, CRITICAL 1) อยู่ใน <strong>npm ที่ติดมากับ node:22-alpine</strong> ไม่ใช่ในโค้ดหรือไลบรารีของเรา แต่ผู้รับมอบงานที่สแกน Image จะเห็นรายการเหล่านี้ เมื่อพิจารณาแล้วพบว่า Image ที่ใช้รันเรียกแค่ <code class="inline-code">node server.js</code> ไม่ได้ใช้ npm จึงลบ npm และ corepack ออกในขั้น runner (บรรทัด <code class="inline-code">RUN rm -rf</code> ใน Dockerfile ขั้นตอนที่ 2) ส่วน score-api ลบในคำสั่ง RUN เดียวกับ <code class="inline-code">npm ci</code> เพราะต้องใช้ npm ติดตั้งก่อน
                        </p>
                        <p><strong>5.2</strong> Build ใหม่และสแกนซ้ำ: <code class="inline-code">docker compose -f compose.prod.yaml --env-file .env.prod up -d --build --wait</code> (ครั้งนี้ใช้คำสั่งเดียวได้ เพราะ api เปิดอยู่แล้ว) ผลคือ 0 ทั้งสอง Image และ <code class="inline-code">docker exec score-system-web-1 which npm</code> ไม่พบ npm แล้ว สังเกตว่าขนาด Image ของเว็บยังเป็น 337 MB เท่าเดิม เพราะ npm อยู่ใน Layer ของ base image (ตัวอย่างในเรื่องที่ 9.4) Trivy ตรวจระบบไฟล์สุดท้ายที่คอนเทนเนอร์เห็น จึงไม่พบ npm แล้ว</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>CI ด้วย GitHub Actions</strong>
                        <p><strong>6.1</strong> สร้างโฟลเดอร์ <code class="inline-code">.github/workflows</code> และไฟล์ <code class="inline-code">ci.yml</code> ตามรูปที่ 9.5 ขั้นตอนท้ายดึง Repository <code class="inline-code">score-api</code> ของเจ้าของเดียวกันมาเปิดด้วย Compose เพื่อให้ build เรียก API ได้ (ถ้า score-api เป็น Private Repository ต้องเพิ่ม Token ที่มีสิทธิ์อ่านใน GitHub Secrets แล้วส่งผ่าน <code class="inline-code">token:</code> ของ actions/checkout):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.github/workflows/ci.yml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># CI: ตรวจคุณภาพอัตโนมัติทุกครั้งที่ push ขึ้น main หรือเปิด Pull Request
name: CI

on:
  push:
    branches: [main]
  pull_request:

# สิทธิ์ขั้นต่ำ: อ่านโค้ดได้อย่างเดียว
permissions:
  contents: read

jobs:
  quality:
    name: Type check, lint, test และ build
    runs-on: ubuntu-latest
    timeout-minutes: 15
    steps:
      - name: ดึงโค้ดของโปรเจกต์นี้
        uses: actions/checkout@v7

      - name: ติดตั้ง Node.js 22 (จำ npm cache ไว้ใช้ครั้งต่อไป)
        uses: actions/setup-node@v7
        with:
          node-version: 22
          cache: npm

      - name: ติดตั้ง dependencies ตาม package-lock.json
        run: npm ci

      # clone ใหม่ยังไม่มีโฟลเดอร์ .next จึงยังไม่มี Type อย่าง PageProps และ RouteContext ที่ Next.js สร้างให้
      - name: สร้าง Type ของเส้นทางและตรวจ Type
        run: |
          npx next typegen
          npx tsc --noEmit

      - name: ตรวจรูปแบบโค้ด
        run: npm run lint

      - name: รันเทสต์และวัด Coverage
        run: npm run coverage

      - name: เก็บรายงาน Coverage ไว้ดาวน์โหลด
        uses: actions/upload-artifact@v7
        with:
          name: coverage
          path: coverage/
          retention-days: 7

      - name: สแกน dependencies ด้วย Trivy (หยุดเมื่อพบ HIGH/CRITICAL ที่แก้ได้)
        run: &gt;
          docker run --rm -v "$PWD:/src:ro" aquasec/trivy fs
          --scanners vuln --severity HIGH,CRITICAL --ignore-unfixed --exit-code 1
          --skip-dirs /src/node_modules /src

      # ตอน build ต้องมี Score API (สร้างหน้า /students/1, /students/2, ... ล่วงหน้า)
      - name: ดึงโค้ด Score API (repository ชื่อ score-api ของเจ้าของเดียวกัน)
        uses: actions/checkout@v7
        with:
          repository: ${{ github.repository_owner }}/score-api
          path: score-api

      - name: เปิด Score API และรอจนพร้อม
        working-directory: score-api
        run: |
          cp .env.example .env
          docker compose up -d
          for _ in $(seq 1 60); do
            curl -sf http://localhost:4000/api/health &amp;&amp; exit 0
            sleep 2
          done
          docker compose logs api
          exit 1

      - name: Build สำหรับใช้งานจริง
        run: npm run build
        env:
          API_URL_SERVER: http://localhost:4000</pre>
</div>
                        <p><strong>6.2</strong> ตรวจไฟล์ด้วย actionlint ก่อน push (ไม่ต้องติดตั้ง ใช้ผ่าน Docker):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>PS&gt; docker run --rm -v "${PWD}:/repo" -w /repo rhysd/actionlint:latest -no-color -verbose
verbose: Linting all workflow files in repository: /repo
verbose: Detected project: /repo
verbose: Collected 1 YAML files
verbose: Linting .github/workflows/ci.yml
verbose: Using project at /repo
verbose: Found 0 parse errors in 0 ms for .github/workflows/ci.yml
verbose: Found total 0 errors in 17 ms for .github/workflows/ci.yml
PS&gt; $LASTEXITCODE
0</pre>
</div>
                        <p>เพื่อดูว่า actionlint ช่วยอะไร ในปฏิบัติการได้ทดลองแก้ให้ผิด 2 จุด คือพิมพ์ <code class="inline-code">github.repo_owner</code> และใช้ <code class="inline-code">=</code> แทน <code class="inline-code">==</code> ในเงื่อนไข ซึ่ง GitHub จะไม่แจ้งจนกว่าจะ push แล้วรัน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>PS&gt; docker run --rm -v "${PWD}:/repo" -w /repo rhysd/actionlint:latest -no-color
.github/workflows/ci.yml:39:36: got unexpected character ' ' while lexing == operator, expecting '=' [expression]
   |
39 |         if: ${{ github.event_name = 'push' }}
   |                                    ^
.github/workflows/ci.yml:58:27: property "repo_owner" is not defined in object type {action: string; ... repository_owner: string; ...} [expression]
   |
58 |           repository: ${{ github.repo_owner }}/score-api
   |                           ^~~~~~~~~~~~~~~~~
PS&gt; $LASTEXITCODE
1</pre>
</div>
                        <p>ก่อนหน้านั้น actionlint ยังพบคำเตือนจาก shellcheck ว่าตัวแปร <code class="inline-code">i</code> ในลูป <code class="inline-code">for i in $(seq 1 60)</code> ไม่ได้ใช้ จึงเปลี่ยนเป็น <code class="inline-code">_</code></p>
                        <p><strong>6.3 จำลอง CI บนเครื่อง:</strong> clone Repository ไปโฟลเดอร์ใหม่ (เหมือนเครื่อง CI ที่ว่างเปล่า) แล้วรันคำสั่งใน Workflow ด้วยคอนเทนเนอร์ <code class="inline-code">node:22</code> (Debian ใกล้เคียง ubuntu-latest) โดย Score API ยังเปิดอยู่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ..
git clone -b feature/release first-nextjs-app ci-test
cd ci-test
docker run --rm -v "${PWD}:/w" -v /w/node_modules -w /w node:22 bash -c "npm ci &amp;&amp; npx tsc --noEmit"</pre>
</div>
                        <p>ครั้งแรก (ก่อนมีขั้น typegen ใน ci.yml) ได้ผลนี้ แม้บนเครื่องที่พัฒนาจะผ่าน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># จำลอง CI ใน clone ใหม่ (ยังไม่มีโฟลเดอร์ .next) ก่อนเพิ่ม next typegen
$ npm ci
...
$ npx tsc --noEmit
app/api/students/[id]/route.ts(4,51): error TS2304: Cannot find name 'RouteContext'.
app/students/[id]/edit/page.tsx(11,53): error TS2304: Cannot find name 'PageProps'.
app/students/[id]/page.tsx(24,52): error TS2304: Cannot find name 'PageProps'.
app/students/[id]/page.tsx(30,61): error TS2304: Cannot find name 'PageProps'.
# tsc จบด้วย exit code ที่ไม่ใช่ 0 → ขั้นตอนนี้ล้ม และ CI หยุดทันที</pre>
</div>
                        <p>สาเหตุคือ Type <code class="inline-code">PageProps</code> และ <code class="inline-code">RouteContext</code> สร้างโดย <code class="inline-code">next dev</code>, <code class="inline-code">next build</code> หรือ <code class="inline-code">next typegen</code> ลงในโฟลเดอร์ .next ซึ่งไม่ถูก commit จึงเพิ่ม <code class="inline-code">npx next typegen</code> ก่อน tsc (ตามไฟล์ด้านบน) commit แล้ว <code class="inline-code">git pull</code> ใน ci-test และรันทุกขั้นอีกครั้ง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker run --rm -v "${PWD}:/w" -v /w/node_modules -w /w node:22 bash -c "npm ci &amp;&amp; npx next typegen &amp;&amp; npx tsc --noEmit &amp;&amp; npm run lint &amp;&amp; npm run coverage &amp;&amp; API_URL_SERVER=http://host.docker.internal:4000 npm run build"</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (สรุปแต่ละขั้น)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>== npm ci
added 446 packages in 31s
== next typegen + tsc
Generating route types...
✓ Types generated successfully
tsc: 0 errors
== lint

== coverage
 Test Files  7 passed (7)
      Tests  41 passed (41)
== build
✓ Compiled successfully in 9.4s
✓ Generating static pages using 7 workers (20/20) in 4.3s
== done</pre>
</div>
                        <p>เมื่อ push ขึ้น GitHub แล้ว ดูผลได้ที่แท็บ <strong>Actions</strong> ของ Repository แล้วลบโฟลเดอร์ ci-test ทิ้งได้</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>เขียน README และคู่มือผู้ใช้พร้อมภาพหน้าจอ</strong>
                        <p><strong>7.1</strong> ถ่ายภาพหน้าจอจากระบบที่เปิดด้วย compose.prod.yaml (ข้อมูลเป็นชื่อสมมติ) ด้วย Snipping Tool (Win+Shift+S) บันทึกเป็น PNG ใน <code class="inline-code">docs/images/</code> 4 ภาพ: <code class="inline-code">students.png</code> (ก่อนเข้าสู่ระบบ), <code class="inline-code">login.png</code>, <code class="inline-code">students-teacher.png</code> และ <code class="inline-code">student-detail.png</code></p>
                        <div class="image-container">
                            <div>
                                <figure class="custom-image-box" style="max-width: 760px;">
                                    <img src="img/unit9-user-guide.png" alt="ภาพหน้าจอระบบคะแนนนักศึกษาเมื่อครูสมศรี สอนดี เข้าสู่ระบบ แสดงสถานะเชื่อมต่อ Score API สำเร็จ ฐานข้อมูลมีนักศึกษา 6 คน แถบค้นหา เรียงลำดับ เกณฑ์ผ่าน 50 คะแนน สรุปจำนวน 6 คน คะแนนเฉลี่ย 71.0 สูงสุด 92 ผ่านเกณฑ์ 5 คน และรายชื่อพร้อมเกรดและปุ่มลบ" class="responsive-img">
                                    <figcaption class="image-caption">
                                        <strong>รูปที่ 9.7:</strong> docs/images/students-teacher.png ภาพหน้าจอที่ใช้ทั้งใน README และคู่มือผู้ใช้ ถ่ายจากระบบที่ติดตั้งด้วย compose.prod.yaml
                                        <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพหน้าจอจากการรันโค้ดตัวอย่างจริง</span>
                                    </figcaption>
                                </figure>
                            </div>
                        </div>
                        <p><strong>7.2</strong> เขียน <code class="inline-code">README.md</code> ใหม่ทั้งไฟล์ (แทนของ create-next-app) แทน <code class="inline-code">&lt;ชื่อผู้ใช้&gt;</code> ด้วยชื่อบัญชี GitHub ของตนเอง ส่วนผู้จัดทำให้ใส่ชื่อจริงของผู้เรียน กด Ctrl+Shift+V ใน VS Code เพื่อดูผล:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">README.md</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ระบบคะแนนนักศึกษา (first-nextjs-app)

![CI](https://github.com/&lt;ชื่อผู้ใช้&gt;/first-nextjs-app/actions/workflows/ci.yml/badge.svg)

เว็บแอปพลิเคชันสำหรับครูบันทึกและติดตามคะแนนนักศึกษา สร้างด้วย Next.js ทำงานร่วมกับ [Score API](https://github.com/&lt;ชื่อผู้ใช้&gt;/score-api) (Express + PostgreSQL)
เป็นโครงงานของรายวิชาการพัฒนาซอฟต์แวร์ด้วยเทคโนโลยี Front-End (31901-2004)

![หน้าระบบคะแนนเมื่อครูเข้าสู่ระบบ](docs/images/students-teacher.png)

## สารบัญ

- [ความสามารถ](#ความสามารถ)
- [เทคโนโลยีที่ใช้](#เทคโนโลยีที่ใช้)
- [สถาปัตยกรรม](#สถาปัตยกรรม)
- [เริ่มต้นใช้งาน (โหมดพัฒนา)](#เริ่มต้นใช้งาน-โหมดพัฒนา)
- [ค่าตั้งค่า](#ค่าตั้งค่า)
- [การทดสอบและตรวจคุณภาพ](#การทดสอบและตรวจคุณภาพ)
- [ติดตั้งเพื่อใช้งานจริง](#ติดตั้งเพื่อใช้งานจริง)
- [โครงสร้างโฟลเดอร์](#โครงสร้างโฟลเดอร์)
- [เอกสารอื่น](#เอกสารอื่น)
- [ผู้จัดทำ](#ผู้จัดทำ)

## ความสามารถ

- ทุกคนดูรายชื่อ คะแนน เกรด และอันดับของนักศึกษาได้ ค้นหา เรียงลำดับ และปรับเกณฑ์ผ่านได้
- ครูเข้าสู่ระบบแล้วเพิ่ม แก้ไข และลบนักศึกษาได้ (ตรวจสิทธิ์ทั้งฝั่งเว็บและฝั่ง API)
- หน้ารายละเอียดนักศึกษาแต่ละคน: อันดับในห้อง ผลต่างจากค่าเฉลี่ย และกลุ่มเปอร์เซ็นต์
- Security Headers และ Content Security Policy ผ่านการสแกนด้วย OWASP ZAP

## เทคโนโลยีที่ใช้

| ส่วน | เทคโนโลยี |
|------|-----------|
| Front-End | Next.js 16 (App Router, Cache Components), React 19, TypeScript, Tailwind CSS 4 |
| Back-End | Score API: Node.js + Express 5, JWT, PostgreSQL 18 (repository แยก) |
| ทดสอบ | Vitest, Testing Library, Coverage (V8) |
| ตรวจคุณภาพ | ESLint, SonarQube, OWASP ZAP, Trivy |
| ติดตั้งใช้งาน | Docker (Multi-stage, standalone), Docker Compose, GitHub Actions |

## สถาปัตยกรรม

```
เบราว์เซอร์ ──HTTP──▶ web (Next.js :3000) ──HTTP──▶ api (Score API :4000) ──SQL──▶ db (PostgreSQL)
                      อ่าน Cookie (httpOnly)        ตรวจ JWT และสิทธิ์              ข้อมูลนักศึกษาและผู้ใช้
```

เบราว์เซอร์ติดต่อกับ Next.js เท่านั้น ส่วน Next.js เรียก Score API จากฝั่งเซิร์ฟเวอร์ (Route Handlers, Server Actions และ Server Components)

## เริ่มต้นใช้งาน (โหมดพัฒนา)

สิ่งที่ต้องมี: Docker Desktop และ Git

```bash
# 1. เปิด Score API และฐานข้อมูล (อยู่ในโฟลเดอร์ข้างกัน)
git clone https://github.com/&lt;ชื่อผู้ใช้&gt;/score-api.git
cd score-api
cp .env.example .env
docker compose up -d

# 2. เปิดเว็บ
cd ..
git clone https://github.com/&lt;ชื่อผู้ใช้&gt;/first-nextjs-app.git
cd first-nextjs-app
cp .env.example .env.local
docker compose up -d
```

เปิด http://localhost:3000 บัญชีทดสอบของครู: `teacher` / `password123` (มีเฉพาะในข้อมูลตัวอย่าง ห้ามใช้ในระบบจริง)

## ค่าตั้งค่า

| ตัวแปร | จำเป็น | ตัวอย่าง | ความหมาย |
|--------|--------|----------|----------|
| `API_URL_SERVER` | ✔ | `http://api:4000` | URL ของ Score API ที่เซิร์ฟเวอร์ Next.js เรียก (ห้ามลงท้ายด้วย `/`) |

ระบบตรวจค่าตั้งค่าตอนเริ่มเซิร์ฟเวอร์ (`instrumentation.ts` + `lib/env.ts`) ถ้าไม่ถูกต้องจะหยุดทันทีพร้อมบอกชื่อตัวแปร
ค่าที่ใช้ตอนติดตั้งจริงดูได้ที่ `.env.prod.example`

## การทดสอบและตรวจคุณภาพ

```bash
docker compose exec app npm run test:run   # รันเทสต์ทั้งหมด
docker compose exec app npm run coverage   # รันเทสต์และวัด Coverage
docker compose exec app npx tsc --noEmit   # ตรวจ Type
docker compose exec app npm run lint       # ตรวจรูปแบบโค้ด
```

ทุกครั้งที่ push ขึ้น `main` หรือเปิด Pull Request, GitHub Actions จะรันขั้นตอนเหล่านี้ สแกน dependencies ด้วย Trivy และ build ให้อัตโนมัติ (`.github/workflows/ci.yml`)

## ติดตั้งเพื่อใช้งานจริง

```bash
cp .env.prod.example .env.prod    # แล้วเปลี่ยนรหัสผ่านและ JWT_SECRET เป็นค่าสุ่ม
docker compose -f compose.prod.yaml --env-file .env.prod up -d --build --wait db api
docker compose -f compose.prod.yaml --env-file .env.prod up -d --build --wait web
```

ต้องเปิด `db` และ `api` ก่อน เพราะตอน build เว็บต้องเรียก Score API เพื่อสร้างหน้านักศึกษาไว้ล่วงหน้า
ตรวจสถานะด้วย `docker compose -f compose.prod.yaml ps` ทุกบริการต้องเป็น `healthy`

## โครงสร้างโฟลเดอร์

```
app/            หน้าเว็บ (App Router), Route Handlers (app/api), Server Actions (app/actions)
app/components/ คอมโพเนนต์ที่ใช้ร่วมกัน
hooks/          Custom Hooks
lib/            โค้ดที่ไม่ใช่ UI: เรียก API, ตรวจข้อมูล, คำนวณเกรดและอันดับ, ตรวจค่าตั้งค่า
tests/          Unit, Component และ Route Handler Tests
docs/           คู่มือผู้ใช้และภาพประกอบ
```

## เอกสารอื่น

- [คู่มือการใช้งานสำหรับครู](docs/USER-GUIDE.md)
- [บันทึกการเปลี่ยนแปลง (CHANGELOG)](CHANGELOG.md)

## ผู้จัดทำ

สมชาย ใจดี — นักศึกษา ปวส. สาขาเทคโนโลยีสารสนเทศ</pre>
</div>
                        <p><strong>7.3</strong> เขียน <code class="inline-code">docs/USER-GUIDE.md</code> สำหรับครู ทุกข้อความต้องตรงกับหน้าจอจริง เช่น ในปฏิบัติการตรวจโค้ดแล้วพบว่าปุ่มลบ <strong>ไม่ถามยืนยัน</strong> คู่มือจึงต้องเตือนผู้ใช้ตรง ๆ (และเป็นข้อเสนอแนะให้พัฒนาต่อ):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">docs/USER-GUIDE.md</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># คู่มือการใช้งานระบบคะแนนนักศึกษา (สำหรับครู)

เวอร์ชัน 1.0.0

## 1. ดูรายชื่อและคะแนน (ไม่ต้องเข้าสู่ระบบ)

เปิดเมนู **ระบบคะแนน** จะเห็นรายชื่อนักศึกษา คะแนน และเกรด

![หน้าระบบคะแนนก่อนเข้าสู่ระบบ](images/students.png)

- **ค้นหา**: พิมพ์ชื่อในช่อง 🔍 รายชื่อจะกรองทันที
- **เรียงลำดับ**: เลือกเรียงตามคะแนนหรือตามชื่อ
- **เกณฑ์ผ่าน**: เลื่อนแถบเพื่อดูว่ามีกี่คนผ่านตามเกณฑ์ที่ต้องการ
- คลิกชื่อนักศึกษาเพื่อดูรายละเอียด

## 2. เข้าสู่ระบบ

คลิก **เข้าสู่ระบบ** ที่มุมขวาบน กรอกชื่อผู้ใช้และรหัสผ่านที่ได้รับจากผู้ดูแลระบบ

![หน้าเข้าสู่ระบบ](images/login.png)

เมื่อเข้าสู่ระบบสำเร็จ มุมขวาบนจะแสดงชื่อและบทบาท (ครู) ระบบจำการเข้าสู่ระบบไว้ 1 ชั่วโมง

## 3. เพิ่ม แก้ไข และลบนักศึกษา (เฉพาะครู)

![หน้าระบบคะแนนเมื่อครูเข้าสู่ระบบ](images/students-teacher.png)

| ต้องการ | วิธีทำ |
|---------|--------|
| เพิ่มนักศึกษา | กรอกชื่อ-นามสกุลและคะแนน (0–100) ในฟอร์มด้านล่างรายชื่อ แล้วกด **+ เพิ่มนักศึกษา** |
| แก้ไขคะแนน | คลิกชื่อนักศึกษา → **✏️ แก้ไขคะแนน** → กรอกค่าใหม่ → บันทึก |
| ลบนักศึกษา | กด **×** ท้ายแถว ระบบลบทันทีโดยไม่ถามซ้ำ และกู้คืนไม่ได้ จึงควรตรวจชื่อก่อนกด |

## 4. ดูรายละเอียดนักศึกษา

![หน้ารายละเอียดนักศึกษา](images/student-detail.png)

แสดงคะแนน เกรด อันดับในห้อง ผลการผ่านเกณฑ์ และเปรียบเทียบกับค่าเฉลี่ยของห้อง

## 5. ปัญหาที่พบบ่อย

| อาการ | สาเหตุและวิธีแก้ |
|-------|------------------|
| ขึ้นข้อความ "🔴 เซิร์ฟเวอร์ Next.js เชื่อมต่อ Score API ไม่ได้" | ระบบหลังบ้านไม่ทำงาน แจ้งผู้ดูแลระบบ |
| กดแก้ไขแล้วถูกพาไปหน้าเข้าสู่ระบบ | การเข้าสู่ระบบหมดอายุ (เกิน 1 ชั่วโมง) ให้เข้าสู่ระบบใหม่ |
| ไม่เห็นปุ่มลบหรือฟอร์มเพิ่ม | บัญชีที่ใช้ไม่ใช่บัญชีครู |

## 6. การดูแลข้อมูลส่วนบุคคล

ชื่อและคะแนนของนักศึกษาเป็นข้อมูลส่วนบุคคล ใช้เพื่อการเรียนการสอนเท่านั้น ห้ามบันทึกภาพหน้าจอเผยแพร่ และออกจากระบบทุกครั้งเมื่อใช้เครื่องร่วมกับผู้อื่น</pre>
</div>
                        <p><strong>7.4 ทดสอบเอกสาร:</strong> ให้เพื่อนอีกคนทำตาม README บนเครื่องของเขาโดยไม่ถาม จดทุกจุดที่ติดแล้วแก้ README</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>กำหนดเวอร์ชัน 1.0.0 เขียน CHANGELOG และออก Release</strong>
                        <p><strong>8.1</strong> ปรับเลขเวอร์ชัน (แก้ทั้ง package.json และ package-lock.json):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose run --rm app npm version 1.0.0 --no-git-tag-version</pre>
</div>
                        <p><strong>8.2</strong> สร้าง <code class="inline-code">CHANGELOG.md</code> และอัปเดต <code class="inline-code">data/milestones.ts</code> (หน่วยที่ 8 เสร็จ และเพิ่มหน่วยที่ 9):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">CHANGELOG.md</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># Changelog

บันทึกการเปลี่ยนแปลงที่สำคัญของโปรเจกต์ รูปแบบตาม [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) และเลขเวอร์ชันตาม [Semantic Versioning](https://semver.org/)

## [1.0.0] - 2026-12-11

ส่งมอบเวอร์ชันแรกสำหรับใช้งานจริง

### Added
- Dockerfile แบบ Multi-stage (`output: "standalone"`) และ `compose.prod.yaml` สำหรับติดตั้งเว็บ, Score API และฐานข้อมูลในคำสั่งเดียว
- ตรวจค่าตั้งค่าตอนเริ่มเซิร์ฟเวอร์ (`instrumentation.ts`, `lib/env.ts`)
- CI ด้วย GitHub Actions: Type check, lint, test, coverage, Trivy และ build
- README, คู่มือผู้ใช้สำหรับครู และ CHANGELOG

### Security
- ลบ npm ออกจาก Image ที่ใช้รันจริง (Trivy พบช่องโหว่ HIGH/CRITICAL 35 รายการในแพ็กเกจภายใน npm)
- รันคอนเทนเนอร์ด้วยผู้ใช้ `node` แทน root

## [0.8.0] - 2026-12-11

### Added
- Unit, Component และ Route Handler Tests ด้วย Vitest และ Testing Library (34 เทสต์)
- Security Headers และ Content Security Policy
- `lib/ranking.ts` คำนวณอันดับและกลุ่มเปอร์เซ็นต์

### Fixed
- CLS ของหน้า /students จาก 0.179 เหลือ 0.061 ด้วยการจองพื้นที่ให้ fallback
- Promise ที่ไม่ได้จัดการใน `hooks/useStudents.ts` (SonarQube typescript:S9383)

## [0.7.0]

### Added
- ระบบฟูลสแตก: Dynamic Routes, Route Handlers, Server Actions, Cache Components และ Cookie แบบ httpOnly

[1.0.0]: https://github.com/&lt;ชื่อผู้ใช้&gt;/first-nextjs-app/compare/v0.8.0...v1.0.0
[0.8.0]: https://github.com/&lt;ชื่อผู้ใช้&gt;/first-nextjs-app/compare/v0.7.0...v0.8.0
[0.7.0]: https://github.com/&lt;ชื่อผู้ใช้&gt;/first-nextjs-app/releases/tag/v0.7.0</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">data/milestones.ts (diff)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>diff --git a/data/milestones.ts b/data/milestones.ts
index c75b666..0e9e50d 100644
--- a/data/milestones.ts
+++ b/data/milestones.ts
@@ -54,6 +54,12 @@ export const milestones: Milestone[] = [
     unit: 8,
     title: "ทดสอบ ตรวจคุณภาพ และตรวจความปลอดภัย",
     skills: ["Vitest + Testing Library", "Core Web Vitals", "OWASP ZAP", "Trivy", "SonarQube"],
-    status: "in-progress",
+    status: "done",
+  },
+  {
+    unit: 9,
+    title: "เอกสาร การส่งมอบ และการติดตั้งใช้งานจริง",
+    skills: ["README + คู่มือผู้ใช้", "Docker Multi-stage", "Docker Compose", "GitHub Actions", "Semantic Versioning"],
+    status: "done",
   },
 ];</pre>
</div>
                        <p><strong>8.3</strong> เปิดชุดโหมดพัฒนาอีกครั้ง (หยุดชุด production ก่อนด้วย <code class="inline-code">docker compose -f compose.prod.yaml down</code> และเปิด score-api โหมดพัฒนา) แล้วตรวจทุกด่าน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>PS&gt; docker compose exec app sh -c "npx tsc --noEmit &amp;&amp; npm run lint &amp;&amp; npm run coverage &amp;&amp; npm run build"
...
 Test Files  7 passed (7)
      Tests  41 passed (41)
...
File               | % Stmts | % Branch | % Funcs | % Lines | Uncovered Line #s 
 lib               |   52.58 |    52.43 |      60 |   50.51 |                   
  env.ts           |   95.23 |      100 |     100 |   94.11 | 21                
  grades.ts        |     100 |      100 |     100 |     100 |                   
  ranking.ts       |     100 |      100 |     100 |     100 |                   
  validation.ts    |     100 |    83.33 |     100 |     100 | 9,14              
...
✓ Compiled successfully in 17.0s
✓ Generating static pages using 7 workers (20/20) in 5.0s</pre>
</div>
                        <p><strong>8.4</strong> Commit, Merge, ติด tag และ push ทั้งสองโปรเจกต์ (ติด tag ย้อนหลังให้ commit สุดท้ายของหน่วยที่ 7 และ 8 ด้วย เพื่อให้ลิงก์เปรียบเทียบใน CHANGELOG ใช้ได้ ใช้ <code class="inline-code">git log --oneline</code> หา commit ของตนเอง):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># first-nextjs-app
git add .
git status
git commit -m "docs: add README, user guide and changelog for 1.0.0"
git switch main
git merge --no-ff feature/release
git branch -d feature/release
git tag -a v1.0.0 -m "เวอร์ชัน 1.0.0: ส่งมอบสำหรับใช้งานจริง"
git tag -a v0.8.0 8d62ab1 -m "หน่วยที่ 8: ทดสอบและตรวจความปลอดภัย"
git tag -a v0.7.0 ac3ed46 -m "หน่วยที่ 7: เว็บแอปพลิเคชันฟูลสแตก"
git push --follow-tags

# score-api
cd ../score-api
git switch main
git merge feature/docker-prod
git branch -d feature/docker-prod
git tag -a v1.0.0 -m "Score API 1.0.0"
git push --follow-tags</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (first-nextjs-app)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>PS&gt; git log --oneline --decorate --first-parent -6
81acb59 (HEAD -&gt; main, tag: v1.0.0) Merge branch 'feature/release'
8d62ab1 (tag: v0.8.0) docs: mark unit 7 done and unit 8 in progress
ac80794 test: cover lib/ranking
c2dc7d0 refactor: extract student standing calculation to lib/ranking
3242663 fix: add security headers, reserve layout space and handle floating promise
d7fe73a test: add vitest unit, component and route handler tests with coverage

PS&gt; git tag -n
v0.7.0          หน่วยที่ 7: เว็บแอปพลิเคชันฟูลสแตก
v0.8.0          หน่วยที่ 8: ทดสอบและตรวจความปลอดภัย
v1.0.0          เวอร์ชัน 1.0.0: ส่งมอบสำหรับใช้งานจริง</pre>
</div>
                        <p><strong>8.5</strong> บน GitHub เปิด Repository → <strong>Releases</strong> → <strong>Draft a new release</strong> → เลือก tag <code class="inline-code">v1.0.0</code> → คัดลอกหัวข้อ 1.0.0 จาก CHANGELOG เป็นคำอธิบาย → <strong>Publish release</strong> แล้วตรวจแท็บ Actions ว่า CI ของ main ผ่าน และป้ายใน README เป็นสีเขียว</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 9</div>
                    <div class="step-detail">
                        <strong>ส่งมอบงาน: ตรวจรับ สำรองข้อมูล และเตรียมนำเสนอ</strong>
                        <p><strong>9.1</strong> ตรวจตามรายการในเรื่องที่ 9.8 โดยเฉพาะข้อ "คนอื่นติดตั้งได้": clone ทั้งสอง Repository จาก GitHub ไปโฟลเดอร์ใหม่ แล้วทำตามหัวข้อ "ติดตั้งเพื่อใช้งานจริง" ใน README ทีละบรรทัด</p>
                        <p><strong>9.2 สำรองข้อมูล:</strong> ผู้ดูแลระบบต้องสำรองฐานข้อมูลได้ คำสั่งนี้ทดสอบแล้วในปฏิบัติการ ได้ไฟล์ SQL ที่มีโครงสร้างตารางและข้อมูลของ students และ users:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose -f compose.prod.yaml --env-file .env.prod exec -T db sh -c 'pg_dump -U "$POSTGRES_USER" "$POSTGRES_DB"' &gt; backup.sql</pre>
</div>
                        <p>ไฟล์สำรองมีข้อมูลส่วนบุคคลและ hash ของรหัสผ่าน ต้องเก็บในที่ปลอดภัย และห้าม commit (เพิ่ม <code class="inline-code">*.sql</code> ใน .gitignore ถ้าจำเป็น)</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ข้อผิดพลาดที่พบบ่อยในหน่วยนี้และวิธีแก้</span>
                            <ul style="margin: 10px 0 0 20px; overflow-wrap: anywhere;">
                                <li><strong><code>Failed to collect page data for /students/[id]</code> ตอน build</strong> — Score API ไม่ได้เปิดหรือเรียกไม่ถึงตอน build เปิด score-api ก่อน (หรือเปิด db และ api ด้วย <code>--wait</code> ก่อน build web)</li>
                                <li><strong>คอนเทนเนอร์ web หยุดทันทีด้วย <code>✗ ค่าตั้งค่าไม่ถูกต้อง</code></strong> — ระบบทำงานถูกต้องแล้ว อ่านข้อความว่าตัวแปรใดผิด แล้วแก้ <code>environment</code> ใน compose.prod.yaml</li>
                                <li><strong><code>unable to prepare context: path ".../score-api" not found</code></strong> — โฟลเดอร์ score-api ไม่ได้อยู่ข้างกับ first-nextjs-app แก้ <code>build: ../score-api</code> ให้ตรงตำแหน่งจริง</li>
                                <li><strong><code>Bind for 0.0.0.0:3000 failed: port is already allocated</code></strong> — ชุดโหมดพัฒนายังเปิดอยู่ สั่ง <code>docker compose down</code> ในโฟลเดอร์นั้นก่อน</li>
                                <li><strong>api ไม่ healthy และ log บอก <code>JWT_SECRET ต้องยาวอย่างน้อย 32 ตัวอักษร</code></strong> — ยังใช้ค่าตัวอย่างใน .env.prod ให้สร้างค่าสุ่มใหม่ตามขั้นตอนที่ 4.2</li>
                                <li><strong>เปลี่ยนรหัสผ่านใน .env.prod แล้ว api เชื่อมฐานข้อมูลไม่ได้</strong> — PostgreSQL ใช้รหัสผ่านเฉพาะตอนสร้าง Volume ครั้งแรก ต้องเปลี่ยนในฐานข้อมูลด้วย หรือ (ถ้าไม่มีข้อมูลสำคัญ) ลบ Volume ด้วย <code>down -v</code></li>
                                <li><strong>เว็บหาไฟล์ CSS/JS ไม่เจอ (หน้าเว็บไม่มีรูปแบบ)</strong> — ลืม <code>COPY .next/static</code> หรือ <code>public</code> ในขั้น runner เพราะ standalone ไม่คัดลอกให้</li>
                                <li><strong>build ใน Docker ช้ามากหรือ Image ใหญ่ผิดปกติ</strong> — ไม่มี .dockerignore ทำให้ส่ง node_modules และ .next เข้าไปด้วย</li>
                                <li><strong><code>npm ci</code> ล้มด้วย <code>package.json and package-lock.json are not in sync</code></strong> — แก้ package.json แล้วไม่ได้ติดตั้งใหม่ ให้รัน <code>npm install</code> แล้ว commit lockfile</li>
                                <li><strong>CI ล้มที่ tsc ด้วย <code>Cannot find name 'PageProps'</code></strong> — ไม่มีขั้น <code>npx next typegen</code> ก่อน tsc</li>
                                <li><strong>CI ล้มที่ขั้นดึง score-api ด้วย <code>Not Found</code></strong> — ชื่อ Repository ไม่ตรง หรือเป็น Private ต้องใช้ Token</li>
                                <li><strong>Docker Desktop หยุดทำงานหรือ build ล้มด้วย <code>no space left on device</code></strong> — ดิสก์เต็ม ตรวจด้วย <code>docker system df</code> แล้วลบ Image ที่ไม่ใช้ด้วย <code>docker image rm ชื่อ</code> (ในปฏิบัติการนี้ Docker Desktop หยุดทำงานเพราะดิสก์ C: เต็มจริง)</li>
                                <li><strong>เผลอ commit ไฟล์ .env.prod</strong> — ลบไฟล์ออกจาก Git ยังไม่พอ ต้องเปลี่ยนรหัสผ่านและ JWT_SECRET ใหม่ทั้งหมด เพราะยังอยู่ในประวัติของ Git</li>
                            </ul>
                        </div>
                        <p><strong>9.3 เตรียมนำเสนอ:</strong> ทำสไลด์ตามโครง 6 ข้อในเรื่องที่ 9.8 สาธิตจากระบบที่เปิดด้วย compose.prod.yaml และอัดวิดีโอสาธิตสั้น ๆ ไว้เป็นแผนสำรอง</p>
                        <p style="font-size:0.9rem; color:#64748b;">💡 เมื่อเลิกใช้ระบบ production ให้สั่ง <code class="inline-code">docker compose -f compose.prod.yaml --env-file .env.prod down</code> (ข้อมูลยังอยู่ใน Volume) ถ้าต้องการลบข้อมูลด้วยให้เพิ่ม <code class="inline-code">-v</code> และลบ Image ทดลองด้วย <code class="inline-code">docker image rm first-nextjs-app:naive</code></p>
                    </div>
                </div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล (Assignment)</h3>
                <p><strong>ใบงานที่ 9: ส่งมอบโครงงานฟูลสแตกฉบับสมบูรณ์ เวอร์ชัน 1.1.0</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> ทำงานบน Branch ใหม่ชื่อ <code class="inline-code">feature/assignment-9</code> ในโปรเจกต์ first-nextjs-app (และ score-api ถ้ามีการแก้ไข) แล้ว:</p>
                <ul style="margin-left: 20px;">
                    <li>รวมงานจากใบงานที่ 7 และ 8 ที่ยังไม่ได้ Merge แล้วเพิ่มความสามารถใหม่อย่างน้อย 1 อย่าง (เช่น ถามยืนยันก่อนลบนักศึกษา หรือดาวน์โหลดคะแนนเป็น CSV) พร้อมเทสต์ ใช้ข้อความ commit แบบ Conventional Commits ทุก commit</li>
                    <li>Push ทั้งสอง Repository ขึ้น GitHub ให้ Workflow CI ทำงานจริงและผ่านบน main และแสดงป้าย CI สีเขียวใน README</li>
                    <li>ติดตั้งทั้งระบบด้วย compose.prod.yaml บนเครื่องที่ไม่ใช่เครื่องที่พัฒนา (เครื่องเพื่อนหรือเครื่องในห้องปฏิบัติการ) โดยทำตาม README เท่านั้น บันทึกจุดที่ติดและแก้เอกสาร</li>
                    <li>อัปเดต README, คู่มือผู้ใช้ (ภาพหน้าจอตรงกับเวอร์ชันใหม่) และ CHANGELOG หัวข้อ <code class="inline-code">[1.1.0]</code> ปรับเวอร์ชัน ติด tag <code class="inline-code">v1.1.0</code> และสร้าง GitHub Release</li>
                    <li>นำเสนอโครงงาน 10 นาทีตามโครง 6 ข้อในเรื่องที่ 9.8 ส่งลิงก์ Repository ทั้งสอง ลิงก์ Release และภาพหน้าจอ: (1) หน้า Actions ที่ CI ผ่าน (2) <code class="inline-code">docker compose -f compose.prod.yaml ps</code> ที่ทุกบริการ healthy บนเครื่องอื่น (3) ผลสแกน Trivy ของ Image เวอร์ชัน 1.1.0</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• ความสามารถใหม่ทำงานถูกต้อง มีเทสต์ และเลขเวอร์ชันกับ CHANGELOG สอดคล้องกับ Semantic Versioning (1 คะแนน)</li>
                    <li>• Docker Image และ compose.prod.yaml ติดตั้งบนเครื่องอื่นได้จริง ทุกบริการ healthy ไม่มีความลับใน Image หรือ Repository (1 คะแนน)</li>
                    <li>• Workflow CI ทำงานบน GitHub และผ่าน ครอบคลุม Type check, lint, test, สแกนช่องโหว่ และ build (1 คะแนน)</li>
                    <li>• README และคู่มือผู้ใช้ทำตามได้จริง ภาพหน้าจอตรงกับระบบ ใช้ข้อมูลสมมติ และแก้ตามผลการให้เพื่อนทดลองติดตั้ง (1 คะแนน)</li>
                    <li>• นำเสนอครบตามโครง สาธิตได้ อธิบายปัญหาที่พบและวิธีแก้ ตอบคำถามได้ และส่งงานครบตรงเวลา (1 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/ts-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/ts-runner.js"); ?>"></script>
</body>

</html>
