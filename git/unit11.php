<?php
$base_dir = "../";
$active_nav = "git";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 11: ตรวจและเผยแพร่อัตโนมัติ</title>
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
            <h2>หน่วยที่ 11: ตรวจและเผยแพร่อัตโนมัติ</h2>
            <p>สัปดาห์ที่ 15 | เวลาเรียน 3 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 2 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>CI</strong> คือให้ระบบตรวจงานทุกครั้งที่ push <strong>CD</strong> คือให้ระบบเผยแพร่งานที่ผ่านแล้วโดยอัตโนมัติ</p>
                    <p><strong>GitHub Actions</strong> ทำตามขั้นตอนที่เขียนไว้ในไฟล์ <code class="inline-code">.github/workflows/site.yml</code></p>
                    <p><strong>GitHub Pages</strong> นำไฟล์ HTML ใน Repository ขึ้นเป็นเว็บที่ทุกคนเปิดได้</p>
                </div>
            </section>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายความหมายของ CI และ CD ได้<br>2. บอกหน้าที่ของ on, jobs และ steps ได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. ตั้งให้ระบบตรวจเว็บทุก Pull Request ได้<br>2. อ่าน Log และแก้งานที่ไม่ผ่านได้<br>3. เผยแพร่เว็บด้วย GitHub Pages ได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. ไม่เผยแพร่ข้อมูลส่วนตัวหรือรูปผู้อื่นโดยไม่ขออนุญาต<br>2. แก้ที่สาเหตุ ไม่ปิดการตรวจเพื่อให้ผ่าน</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 11</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-11-1">เรื่องที่ 11.1: CI และ CD</a></li>
                    <li><a href="#topic-11-2">เรื่องที่ 11.2: อ่านไฟล์ workflow</a></li>
                    <li><a href="#topic-11-3">เรื่องที่ 11.3: เมื่อการตรวจไม่ผ่าน</a></li>
                    <li><a href="#topic-11-4">เรื่องที่ 11.4: GitHub Pages</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: เว็บของทีมบนอินเทอร์เน็ต (7 ขั้นตอน)</a></li>
                    <li><a href="#review">คำถามทบทวน</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>กล่องโค้ดที่มีปุ่ม <strong style="color:#15803d;">▶ Try it Yourself</strong> แก้ไขแล้วกดรันได้ในหน้านี้ทันที ถ้าแก้จนสับสนให้กด <strong>↺ เริ่มใหม่</strong></p>
                <p>เรื่องที่ 11.3 มี <strong>GitHub Actions จำลอง</strong> แก้ไฟล์ กด push แล้วอ่านผลการตรวจได้ในหน้าเว็บ ใช้ตัวตรวจเดียวกับที่ทีมจะใช้จริง ลองผิดได้เต็มที่</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <h4 class="topic-title" id="topic-11-1">เรื่องที่ 11.1: CI และ CD</h4>
                <p>เพื่อนตรวจงานด้วยตาเก่งเรื่องเนื้อหา แต่การคลิกทุกลิงก์ทุกครั้งน่าเบื่อและพลาดง่าย งานแบบนี้ให้เครื่องทำดีกว่า:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit11-cicd.svg" alt="push ขึ้น PR แล้วระบบตรวจ ถ้าไม่ผ่านกลับไปแก้ ถ้าผ่านเพื่อนตรวจและ Merge แล้วระบบเผยแพร่ขึ้น GitHub Pages" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 11.1:</strong> เส้นทางตั้งแต่ push จนขึ้นเว็บ
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="30%">คำ</th><th width="44%">ความหมาย</th><th>ทำเมื่อใด</th></tr>
                    <tr><td>CI (Continuous Integration)</td><td>รวมงานบ่อย ๆ และตรวจอัตโนมัติทุกครั้ง</td><td>ทุกครั้งที่ push ขึ้น PR</td></tr>
                    <tr><td>CD (Continuous Deployment)</td><td>เผยแพร่งานที่ผ่านแล้วโดยไม่ต้องคัดลอกไฟล์เอง</td><td>เมื่องานเข้า <code class="inline-code">main</code></td></tr>
                </table>
                <p>นี่คือส่วนที่เชื่อมคนพัฒนากับการใช้งานจริงตามแนวคิด DevOps ที่เรียนใน<a href="unit01.php">หน่วยที่ 1</a></p>
                <h4 class="topic-title" id="topic-11-2">เรื่องที่ 11.2: อ่านไฟล์ workflow</h4>
                <p>GitHub Actions อ่านไฟล์ <code class="inline-code">.yml</code> ในโฟลเดอร์ <code class="inline-code">.github/workflows</code> ใช้ YAML และการย่อหน้าแบบเดียวกับ <code class="inline-code">compose.yaml</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.github/workflows/site.yml (ส่วนตรวจ)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>on:
  pull_request:
  push:
    branches: [main]

jobs:
  check:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v7
      - name: ตรวจลิงก์และรูป
        run: node tools/check-site.mjs</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="18%">คำ</th><th width="26%">ตอบคำถาม</th><th>ในตัวอย่าง</th></tr>
                    <tr><td><code class="inline-code">on:</code></td><td>ทำงานเมื่อใด</td><td>มี Pull Request หรือมีงานเข้า <code class="inline-code">main</code></td></tr>
                    <tr><td><code class="inline-code">jobs:</code></td><td>มีงานใดบ้าง</td><td><code class="inline-code">check</code> คือชื่องาน ตั้งเอง</td></tr>
                    <tr><td><code class="inline-code">runs-on:</code></td><td>ใช้เครื่องแบบใด</td><td>เครื่อง Ubuntu ชั่วคราวของ GitHub ใช้เสร็จแล้วทิ้ง</td></tr>
                    <tr><td><code class="inline-code">uses:</code></td><td>ใช้ขั้นตอนสำเร็จรูป</td><td><code class="inline-code">actions/checkout</code> นำไฟล์ของเราลงเครื่องนั้น</td></tr>
                    <tr><td><code class="inline-code">run:</code></td><td>พิมพ์คำสั่งเอง</td><td>สั่งตัวตรวจเว็บของเรา</td></tr>
                </table>
                <p>เครื่องรู้ว่าผ่านหรือไม่จาก<strong>เลขที่คำสั่งส่งกลับ</strong> (exit code) 0 คือผ่าน เลขอื่นคือไม่ผ่าน ขั้นต่อไปจะไม่ทำ</p>
                <h4 class="topic-title" id="topic-11-3">เรื่องที่ 11.3: เมื่อการตรวจไม่ผ่าน</h4>
                <p>PR นี้มีปัญหาหลายจุด กด push อ่านว่าไฟล์ใด บรรทัดใด แก้ให้ครบ แล้ว Merge เพื่อเผยแพร่:</p>
                <div id="actions-practice"></div>
                <script src="assets/js/actions-practice.js?v=<?php echo filemtime(__DIR__ . "/assets/js/actions-practice.js"); ?>"></script>
                <p><strong>วิธีอ่าน Log:</strong> หาขั้นที่มี ✗ อันแรก อ่านข้อความในขั้นนั้น อย่าดูแค่บรรทัดสุดท้ายซึ่งบอกเพียงว่า “ไม่ผ่าน”</p>
                <div class="error-alert-box"><span class="error-title">🚫 ไม่ควรทำ</span> ลบขั้นตอนตรวจออกเพื่อให้ขึ้นสีเขียว ปัญหายังอยู่ แค่ไม่มีใครเห็น</div>
                <p>ตัวตรวจจับได้เฉพาะเรื่องที่เขียนกฎไว้ ถ้าเบอร์โทรผิดหรือเนื้อหาเก่า เครื่องไม่รู้ <strong>เพื่อนจึงยังต้อง Review เหมือนเดิม</strong></p>
                <h4 class="topic-title" id="topic-11-4">เรื่องที่ 11.4: GitHub Pages</h4>
                <p>เว็บของทีมจะอยู่ที่ <code class="inline-code">https://ชื่อเจ้าของ.github.io/ชื่อ-repository/</code> มี 3 เรื่องที่ต่างจากตอนเปิดในเครื่อง:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="26%">ความต่าง</th><th width="34%">ปัญหาที่พบ</th><th>วิธีป้องกัน</th></tr>
                    <tr><td>เว็บอยู่ใต้ชื่อ Repository</td><td><code class="inline-code">href="/about.html"</code> ไม่พบหน้า</td><td><code class="inline-code">href="about.html"</code> ไม่มี <code class="inline-code">/</code> นำหน้า</td></tr>
                    <tr><td>ตัวพิมพ์เล็กใหญ่ต่างกัน</td><td><code class="inline-code">Lab.jpg</code> กับ <code class="inline-code">lab.jpg</code> เป็นคนละไฟล์</td><td>ตั้งชื่อไฟล์ด้วยตัวพิมพ์เล็กทั้งหมด</td></tr>
                    <tr><td>ทุกคนเปิดได้</td><td>ข้อมูลส่วนตัวเผยแพร่ไปด้วย</td><td>ตรวจเนื้อหาก่อน Merge ทุกครั้ง</td></tr>
                </table>
                <div class="error-alert-box"><span class="error-title">🔒 ก่อนเผยแพร่</span> รูปที่เห็นหน้าคนต้องได้รับอนุญาต ใช้ชื่อเล่นแทนชื่อจริง ไม่ใส่เบอร์หรืออีเมลส่วนตัว และรูปจากเว็บอื่นต้องมีสิทธิ์ใช้</div>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://docs.github.com/en/actions/get-started/understand-github-actions" target="_blank" rel="noopener">GitHub: Understanding GitHub Actions</a> · <a href="https://docs.github.com/en/actions/how-tos/monitor-workflows/use-workflow-run-logs" target="_blank" rel="noopener">GitHub: Using workflow run logs</a> · <a href="https://docs.github.com/en/pages/getting-started-with-github-pages/configuring-a-publishing-source-for-your-github-pages-site" target="_blank" rel="noopener">GitHub Pages: Publishing source</a></div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน</h3>
                <p>จบคาบนี้ เว็บของทีมจะเปิดได้จากโทรศัพท์ของทุกคน</p>
                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>เริ่มคาบและเพิ่มตัวตรวจ (15 นาที)</strong>
                        <p>เตรียมเครื่องตาม<a href="unit07.php#workshop">หน่วยที่ 7 ขั้นที่ 1</a> (หรือเปิด Codespace) ทีมสร้าง Issue “ตรวจและเผยแพร่อัตโนมัติ” ให้ 1 คนรับ ขั้นที่ 1–5 ทำด้วยกันทั้งทีมบนเครื่องของคนนั้น:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Terminal</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch main
git pull
git switch -c feature/30-actions
mkdir tools</pre>
</div>
                        <p>ดาวน์โหลด <a href="assets/lab/check-site.mjs" download><strong>check-site.mjs</strong></a> แล้ววางในโฟลเดอร์ <code class="inline-code">tools</code> (Codespaces ลากไฟล์ไปวางในช่องไฟล์ด้านซ้าย)</p>
                        <p><strong>ถ้ามี Docker หรือใช้ Codespaces</strong> ลองตรวจในเครื่องก่อนได้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Terminal</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker run --rm -v "${PWD}:/site:ro" -w /site node:22-alpine node tools/check-site.mjs</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>เปิดใช้ GitHub Pages (10 นาที)</strong>
                        <p><strong>หัวหน้าทีม:</strong> Repository → <strong>Settings</strong> → <strong>Pages</strong> → หัวข้อ Build and deployment ช่อง <strong>Source</strong> เลือก <strong>GitHub Actions</strong> ไม่ต้องเลือกแม่แบบที่ GitHub แนะนำ</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ไม่เห็น Settings</strong> — ต้องเป็นบัญชีเจ้าของ Repository</li>
                                <li><strong>ให้อัปเกรดบัญชี</strong> — บัญชีฟรีใช้ Pages ได้เมื่อ Repository เป็น Public</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>เขียน workflow และเปิด PR (25 นาที)</strong>
                        <p>สร้างโฟลเดอร์ <code class="inline-code">.github/workflows</code> (มีจุดนำหน้า) แล้วสร้างไฟล์ <code class="inline-code">site.yml</code> ข้างใน ส่วน <code class="inline-code">deploy</code> ทำหลัง <code class="inline-code">check</code> ผ่าน และทำเฉพาะเมื่องานเข้า <code class="inline-code">main</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.github/workflows/site.yml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>name: ตรวจและเผยแพร่เว็บ

on:
  pull_request:
  push:
    branches: [main]

permissions:
  contents: read

jobs:
  check:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v7
      - name: ตรวจลิงก์และรูป
        run: node tools/check-site.mjs

  deploy:
    needs: check
    if: github.ref == 'refs/heads/main'
    runs-on: ubuntu-latest
    permissions:
      contents: read
      pages: write
      id-token: write
    environment:
      name: github-pages
      url: ${{ steps.pages.outputs.page_url }}
    steps:
      - uses: actions/checkout@v7
      - uses: actions/configure-pages@v6
      - uses: actions/upload-pages-artifact@v5
        with:
          path: .
      - id: pages
        uses: actions/deploy-pages@v5</pre>
</div>
                        <p>เพิ่ม <code class="inline-code">.github</code> และ <code class="inline-code">tools</code> ใน <code class="inline-code">.dockerignore</code> ด้วย เพราะเว็บไม่ได้ใช้ แล้วส่งงาน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Terminal</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git add .
git status
git commit -m "ตรวจและเผยแพร่เว็บอัตโนมัติ (#30)"
git push -u origin feature/30-actions</pre>
</div>
                        <p>เปิด PR ที่เขียน <code class="inline-code">Closes #30</code> เลื่อนลงด้านล่างของ PR จะเห็น <strong>check</strong> กำลังทำงาน</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ไม่มี check ขึ้นเลย</strong> — ตรวจชื่อโฟลเดอร์ <code class="inline-code">.github/workflows</code> มี s และไฟล์ลงท้าย <code class="inline-code">.yml</code></li>
                                <li><strong>Invalid workflow file</strong> — ย่อหน้าผิด ดูเลขบรรทัดในแท็บ Actions</li>
                                <li><strong>push ถูกปฏิเสธ มีคำว่า workflow scope</strong> — สิทธิ์ที่ใช้ส่งไฟล์นี้ไม่พอ ให้สร้างไฟล์ผ่านเว็บ GitHub ด้วย Add file ในกิ่งเดิมแทน</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>อ่านผลและแก้จนผ่าน (25 นาที)</strong>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>กด <strong>check</strong> → <strong>Details</strong> แล้วเปิดขั้นที่ชื่อ “ตรวจลิงก์และรูป”</li>
                            <li>ถ้า<strong>ไม่ผ่าน</strong> แบ่งกันแก้คนละจุด commit แล้ว push กิ่งเดิม ระบบตรวจใหม่เอง</li>
                            <li>ถ้า<strong>ผ่านตั้งแต่แรก</strong> ให้ลองเปลี่ยนลิงก์ 1 จุดให้ผิด push ดูสีแดง แล้วแก้กลับ</li>
                            <li>เปิดแท็บ <strong>Files changed</strong> จะเห็นข้อความผิดพลาดตรงบรรทัดนั้น (ถ้าไฟล์นั้นอยู่ใน PR)</li>
                        </ol>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ตัวอย่างใน Log</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>✗ about.html:8 course.html ไม่มีไฟล์นี้
✗ contact.html:1 ชื่อแท็บยังเป็น Document

ไม่ผ่าน: พบ 2 จุด จาก 6 หน้า
Error: Process completed with exit code 1.</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>บังคับให้ผ่านก่อน Merge แล้วเผยแพร่ (20 นาที)</strong>
                        <p><strong>หัวหน้าทีม:</strong> Settings → Rulesets → <code class="inline-code">protect-main</code> → ติ๊ก <strong>Require status checks to pass</strong> → <strong>Add checks</strong> ค้นคำว่า <code class="inline-code">check</code> แล้วเลือก → <strong>Save changes</strong></p>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>เพื่อน Approve แล้วกด Merge</li>
                            <li>เปิดแท็บ <strong>Actions</strong> ดู <code class="inline-code">check</code> ต่อด้วย <code class="inline-code">deploy</code> จนเป็นสีเขียว</li>
                            <li>กดที่อยู่เว็บใต้ <code class="inline-code">deploy</code> แล้วเปิดด้วย<strong>โทรศัพท์ของทุกคน</strong></li>
                            <li>หน้า Repository ด้านขวา หัวข้อ About กดรูปเฟือง แล้วติ๊กใช้ที่อยู่เว็บจาก GitHub Pages</li>
                        </ol>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ค้นไม่พบ check</strong> — ต้องเคยทำงานอย่างน้อย 1 ครั้งก่อน กลับไปดูขั้นที่ 3</li>
                                <li><strong>deploy ไม่ผ่านที่ configure-pages</strong> — ยังไม่ได้เลือก Source ในขั้นที่ 2 เลือกแล้วกด Re-run failed jobs</li>
                                <li><strong>404 หน้าแรก</strong> — รอ 1–2 นาทีแล้วรีเฟรช ตรวจว่า <code class="inline-code">index.html</code> อยู่นอกสุดของ Repository</li>
                                <li><strong>เปิดได้แต่ไม่มีสี</strong> — ที่อยู่ไฟล์ CSS ขึ้นต้นด้วย <code class="inline-code">/</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>ทุกคนปล่อยงานขึ้นเว็บ 1 ชิ้น (20 นาที)</strong>
                        <p>แต่ละคนเลือก Issue เล็ก ๆ จาก Milestone “เว็บรุ่น 1.0” ทำให้ครบวงจร: กิ่งใหม่ → push → check ผ่าน → เพื่อนตรวจ → Merge → เห็นบนเว็บจริง จับเวลาตั้งแต่กด Merge จนเว็บเปลี่ยน</p>
                        <p>ถ้าปุ่ม Merge แจ้งว่ากิ่งไม่ทันสมัยหรือมี Conflict ให้นำ <code class="inline-code">main</code> ล่าสุดมารวมตาม<a href="unit07.php#workshop">หน่วยที่ 7 ขั้นที่ 8</a></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>เก็บกวาดและเตรียมโครงงาน (5 นาที)</strong>
                        <p>ออกจากระบบตาม<a href="unit06.php#workshop">หน่วยที่ 6</a> หรือหยุด Codespace แล้วปรับบอร์ดงานให้ตรงความจริง งานที่เหลือคือสิ่งที่จะทำในโครงงานสัปดาห์ที่ 16–17</p>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">CI กับ CD ต่างกันอย่างไร</summary><p style="margin:8px 0 0;">CI คือรวมงานและตรวจอัตโนมัติทุกครั้ง CD คือเผยแพร่งานที่ผ่านแล้วโดยอัตโนมัติ</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;"><code class="inline-code">needs: check</code> ในงาน deploy มีไว้ทำไม</summary><p style="margin:8px 0 0;">ให้เผยแพร่หลังการตรวจผ่านเท่านั้น ถ้า check ไม่ผ่าน deploy จะไม่ทำงาน</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">รูปเปิดได้ในเครื่อง Windows แต่ไม่ขึ้นบน GitHub Pages น่าจะเพราะอะไร</summary><p style="margin:8px 0 0;">ตัวพิมพ์เล็กใหญ่ของชื่อไฟล์ไม่ตรงกัน หรือใช้ที่อยู่ในเครื่อง</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ถ้า check เป็นสีเขียว ยังต้องให้เพื่อน Review ไหม</summary><p style="margin:8px 0 0;">ต้อง เพราะเครื่องตรวจได้เฉพาะกฎที่เขียนไว้ ไม่รู้ว่าเนื้อหาถูกหรือเหมาะสมหรือไม่</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">เครื่องที่รัน workflow อยู่ที่ใด</summary><p style="margin:8px 0 0;">เป็นเครื่องชั่วคราวของ GitHub ไม่ใช่เครื่องเรา จึงต้องมี checkout เพื่อนำไฟล์ลงไปก่อน</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 11: เว็บของทีมที่เปิดได้จากอินเทอร์เน็ต</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานทีมและรายบุคคล ส่งลิงก์ก่อนเรียนสัปดาห์ที่ 16:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>ทีม:</strong> ที่อยู่เว็บบน GitHub Pages ที่เปิดได้ทุกหน้า และใส่ไว้ใน <code class="inline-code">README.md</code></li>
                    <li><strong>ทีม:</strong> ลิงก์ผลการทำงานในแท็บ Actions 2 ครั้ง ครั้งที่ไม่ผ่านและครั้งที่แก้จนผ่าน พร้อมบอกสาเหตุ</li>
                    <li><strong>รายบุคคล:</strong> ลิงก์ Pull Request ของตนที่ check ผ่านและเผยแพร่แล้ว 1 รายการ</li>
                    <li>ทุกหน้าไม่มีข้อมูลส่วนตัว และรูปทุกรูปมีสิทธิ์ใช้</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• เว็บเปิดได้ครบทุกหน้า ลิงก์และรูปไม่เสีย (2 คะแนน)</li>
                    <li>• ตรวจอัตโนมัติทุก PR และบังคับให้ผ่านก่อน Merge (1 คะแนน)</li>
                    <li>• อธิบายสาเหตุที่ไม่ผ่านและวิธีแก้ได้ (1 คะแนน)</li>
                    <li>• ทุกคนมีงานที่เผยแพร่ผ่าน Pull Request (1 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/git-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/git-runner.js"); ?>"></script>
</body>

</html>
