<?php
$base_dir = "../";
$active_nav = "git";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 8: วางแผนงานทีม</title>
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
            <h2>หน่วยที่ 8: วางแผนงานทีม</h2>
            <p>สัปดาห์ที่ 11 | เวลาเรียน 3 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 2 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>Issue</strong> คือใบงาน 1 ใบ บอกว่าต้องทำอะไร ใครทำ และ<strong>เสร็จเมื่อใด</strong></p>
                    <p><strong>บอร์ด Kanban</strong> ทำให้ทุกคนเห็นพร้อมกันว่างานใดรอ กำลังทำ รอตรวจ และเสร็จแล้ว</p>
                    <p>เขียน <code class="inline-code">Closes #หมายเลข</code> ในคำอธิบาย Pull Request เมื่อรวมงานแล้ว Issue จะปิดเอง</p>
                </div>
            </section>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายหลักการย่อยงานและบอร์ด Kanban ได้<br>2. บอกส่วนประกอบของ Issue ที่ดีได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. สร้าง Issue, Milestone และบอร์ดของทีมได้<br>2. เชื่อม Issue กับ Branch และ Pull Request ได้<br>3. เขียนข้อตกลงการทำงานของทีมได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. รับผิดชอบงานที่รับไว้ และบอกทีมเมื่อติดปัญหา<br>2. แบ่งงานอย่างเป็นธรรม</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 8</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-8-1">เรื่องที่ 8.1: ย่อยงานใหญ่เป็นชิ้นเล็ก</a></li>
                    <li><a href="#topic-8-2">เรื่องที่ 8.2: เขียน Issue ให้เพื่อนทำต่อได้</a></li>
                    <li><a href="#topic-8-3">เรื่องที่ 8.3: บอร์ด Kanban</a></li>
                    <li><a href="#topic-8-4">เรื่องที่ 8.4: เชื่อม Issue กับงานใน Git</a></li>
                    <li><a href="#topic-8-5">เรื่องที่ 8.5: ข้อตกลงของทีม</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: บอร์ดงานของทีม (6 ขั้นตอน)</a></li>
                    <li><a href="#review">คำถามทบทวน</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>กล่องโค้ดที่มีปุ่ม <strong style="color:#15803d;">▶ Try it Yourself</strong> แก้ไขแล้วกดรันได้ในหน้านี้ทันที ถ้าแก้จนสับสนให้กด <strong>↺ เริ่มใหม่</strong></p>
                <p>กดปุ่มแล้วจะเห็น <strong>Terminal จำลอง</strong> พิมพ์คำสั่งต่อได้เอง คลิกชื่อไฟล์เพื่อแก้ไข และดูเส้น Branch ด้านล่าง ทุกอย่างอยู่ในหน้าเว็บ ไม่กระทบไฟล์ในเครื่อง ลองผิดได้เต็มที่</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <h4 class="topic-title" id="topic-8-1">เรื่องที่ 8.1: ย่อยงานใหญ่เป็นชิ้นเล็ก</h4>
                <p>“ทำเว็บให้เสร็จ” ใหญ่เกินกว่าจะแบ่งกันหรือรู้ว่าถึงไหนแล้ว ให้เริ่มจากเป้าหมาย แบ่งเป็นกลุ่ม แล้วย่อยเป็นชิ้น:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit08-breakdown.svg" alt="เป้าหมายเว็บแนะนำแผนก แบ่งเป็นเนื้อหา หน้าตา และความถูกต้อง แต่ละกลุ่มมี Issue ย่อย" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 8.1:</strong> ตัวอย่างการย่อยงาน
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>ชิ้นงานที่พอดีต้องตอบ “ใช่” ได้ทั้ง 4 ข้อ: <strong>ทำคนเดียวได้ · เสร็จใน 1 คาบ · ตรวจได้ว่าเสร็จจริง · ไม่ต้องรอชิ้นอื่นมากเกินไป</strong></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="30%">งาน</th><th width="32%">ปัญหา</th><th>ปรับเป็น</th></tr>
                    <tr><td>ทำเว็บให้สวย</td><td>กว้างเกินไป ไม่รู้ว่าเสร็จเมื่อใด</td><td>ใช้สีหัวข้อ <code class="inline-code">#0f766e</code> ให้เหมือนกันทุกหน้า</td></tr>
                    <tr><td>ทำหน้าผลงาน หน้าติดต่อ และเมนู</td><td>3 เรื่อง คนตรวจอ่านยาก</td><td>แยกเป็น 3 Issue</td></tr>
                    <tr><td>เพิ่มจุดเต็มท้ายบรรทัด</td><td>เล็กเกินไป</td><td>รวมเป็น “ตรวจคำผิดหน้าติดต่อ”</td></tr>
                </table>
                <h4 class="topic-title" id="topic-8-2">เรื่องที่ 8.2: เขียน Issue ให้เพื่อนทำต่อได้</h4>
                <p>ลองนึกว่าเราลาป่วย แล้วเพื่อนเปิด Issue นี้ <strong>เพื่อนทำต่อได้โดยไม่ต้องโทรถามไหม?</strong></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="18%">ส่วน</th><th width="32%">บอกอะไร</th><th>ตัวอย่าง</th></tr>
                    <tr><td>ชื่อ</td><td>ขึ้นต้นด้วยคำกริยา บอกผลที่ได้</td><td>เพิ่มหน้าคำถามที่พบบ่อย</td></tr>
                    <tr><td>ทำไมต้องทำ</td><td>ใครได้ประโยชน์</td><td>ผู้ปกครองถามเรื่องเดิมซ้ำทุกปี</td></tr>
                    <tr><td>เสร็จเมื่อ</td><td>รายการที่ติ๊กตรวจได้</td><td>มีอย่างน้อย 5 คำถาม · เมนูทุกหน้ามีลิงก์</td></tr>
                    <tr><td>Assignee</td><td>ผู้รับผิดชอบ 1 คน</td><td>มายด์</td></tr>
                    <tr><td>Label</td><td>ประเภทงาน</td><td><code class="inline-code">enhancement</code> เพิ่มของใหม่ · <code class="inline-code">bug</code> แก้ที่เสีย · <code class="inline-code">documentation</code> เอกสาร</td></tr>
                    <tr><td>Milestone</td><td>งานชุดนี้ต้องเสร็จเมื่อใด</td><td>เว็บรุ่น 1.0</td></tr>
                </table>
                <p><strong>แจ้งสิ่งที่เสีย (bug)</strong> ให้เขียนเพิ่ม 3 อย่าง: ทำอะไรจึงเกิด · เห็นอะไร · ควรเป็นอย่างไร เช่น “กดเมนูติดต่อจากหน้าผลงาน → ขึ้นไม่พบหน้า → ควรเปิดหน้าติดต่อ”</p>
                <div class="error-alert-box"><span class="error-title">🔒 อย่าลืม</span> Issue ของ Repository แบบ Public ทุกคนในอินเทอร์เน็ตอ่านได้ ห้ามใส่รหัสผ่าน เบอร์โทร หรือภาพที่เห็นข้อมูลส่วนตัว</div>
                <h4 class="topic-title" id="topic-8-3">เรื่องที่ 8.3: บอร์ด Kanban</h4>
                <p><strong>Kanban</strong> (คัมบัง) เป็นภาษาญี่ปุ่น แปลว่าป้าย งาน 1 ชิ้นคือการ์ด 1 ใบที่เลื่อนจากซ้ายไปขวา กติกาสำคัญคือ <strong>จำกัดงานที่ทำพร้อมกัน</strong> ทำให้เสร็จทีละชิ้น ดีกว่าเริ่มหลายชิ้นแล้วค้างทั้งหมด</p>
                <p>ลองเป็นทีมนี้ 3 คน เลือกผู้รับผิดชอบและเลื่อนการ์ดจน<strong>ทุกใบอยู่ที่ Done</strong> ถ้าผิดกติกา บอร์ดจะบอกเหตุผล:</p>
                <div id="board-practice"></div>
                <script src="assets/js/board-practice.js"></script>
                <p>ดูบอร์ดจริงให้<strong>อ่านจากขวาไปซ้าย</strong>: มีอะไรรอตรวจอยู่ให้ช่วยตรวจก่อน แล้วจึงเริ่มงานใหม่ การ์ดที่ไม่ขยับหลายวันคือสัญญาณว่ามีคนติดปัญหา</p>
                <h4 class="topic-title" id="topic-8-4">เรื่องที่ 8.4: เชื่อม Issue กับงานใน Git</h4>
                <p>ทุก Issue มีหมายเลข ใช้หมายเลขนี้ในชื่อ Branch และในคำอธิบาย Pull Request เพื่อตามงานย้อนหลังได้:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit08-link.svg" alt="Issue #12 ต่อไปเป็น Branch feature/12-faq ต่อไปเป็น Pull Request ที่เขียน Closes #12 และเมื่อ Merge แล้ว Issue ปิดเอง" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 8.2:</strong> เส้นทางของ Issue #12
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
<div class="code-window" data-run-git data-setup="github-new https://github.com/ton-it/team-web.git
git init
echo &quot;&lt;h1&gt;แผนกไอที&lt;/h1&gt;&quot; &gt; index.html
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าแรก&quot;
git remote add origin https://github.com/ton-it/team-web.git
git push -u origin main">
    <div class="code-header">
        <span class="code-lang">ทำ Issue #12 ให้จบ</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ใส่หมายเลข Issue ในชื่อกิ่ง
git switch -c feature/12-faq
echo "&lt;h1&gt;คำถามที่พบบ่อย&lt;/h1&gt;" &gt; faq.html
git add faq.html
git commit -m "เพิ่มหน้าคำถามที่พบบ่อย (#12)"
git push -u origin feature/12-faq

# แทนปุ่ม Merge ในเว็บ (ไม่มีใน Git จริง)
github-merge feature/12-faq "เพิ่มหน้าคำถามที่พบบ่อย" --delete
git switch main
git pull
git fetch --prune
git branch -d feature/12-faq

# ผ่านไปหลายเดือน ยังหาที่มาได้
git log --oneline --grep=#12</pre>
</div>
                <p>ในคำอธิบาย PR เขียน <code class="inline-code">Closes #12</code> (ใช้ <code class="inline-code">Fixes #12</code> กับงานแก้ก็ได้) มีผลเมื่อ PR รวมเข้ากิ่งหลักเท่านั้น ถ้าเขียนแค่ <code class="inline-code">#12</code> จะเป็นลิงก์อ้างถึง แต่ไม่ปิด Issue ให้</p>
                <h4 class="topic-title" id="topic-8-5">เรื่องที่ 8.5: ข้อตกลงของทีม</h4>
                <p>เขียนไว้ใน README ให้ทุกคนทำแบบเดียวกันโดยไม่ต้องถามซ้ำ สั้นและทำได้จริงดีกว่ายาวแล้วไม่มีใครทำ:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="24%">เรื่อง</th><th>ตัวอย่างข้อตกลง</th></tr>
                    <tr><td>เริ่มงาน</td><td>รับ Issue ก่อนเริ่ม และทำทีละ 1 ใบ</td></tr>
                    <tr><td>ชื่อกิ่ง</td><td><code class="inline-code">ประเภท/หมายเลข-ชื่อสั้น</code> เช่น <code class="inline-code">feature/12-faq</code></td></tr>
                    <tr><td>การตรวจ</td><td>มีคน Approve 1 คน และตรวจให้กันภายในคาบเดียวกัน</td></tr>
                    <tr><td>“เสร็จ” แปลว่า</td><td>ครบทุกข้อใน “เสร็จเมื่อ” เปิดดูบนมือถือแล้ว และรวมเข้า <code class="inline-code">main</code> แล้ว</td></tr>
                    <tr><td>เมื่อติดปัญหา</td><td>ลองเอง 15 นาที แล้วเขียนใน Issue และถามทีม</td></tr>
                </table>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://docs.github.com/en/issues/tracking-your-work-with-issues/using-issues/creating-an-issue" target="_blank" rel="noopener">GitHub: Creating an issue</a> · <a href="https://docs.github.com/en/issues/planning-and-tracking-with-projects/learning-about-projects/quickstart-for-projects" target="_blank" rel="noopener">GitHub: Quickstart for Projects</a> · <a href="https://docs.github.com/en/issues/tracking-your-work-with-issues/using-issues/linking-a-pull-request-to-an-issue" target="_blank" rel="noopener">GitHub: Linking a pull request to an issue</a></div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน</h3>
                <p>วางแผนงานที่เหลือของเว็บทีม บอร์ดนี้จะใช้ต่อจนส่งโครงงานในสัปดาห์ที่ 17</p>
                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>เริ่มคาบ (10 นาที)</strong>
                        <p>ตรวจบัญชีที่ค้างอยู่ แล้ว clone งานของทีมและตั้งชื่อผู้ใช้ตาม<a href="unit07.php#workshop">หน่วยที่ 7 ขั้นที่ 1</a> จากนั้นเปิดเว็บของทีมดูทุกหน้า ทั้งจอใหญ่และย่อหน้าต่างให้แคบเท่ามือถือ</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>ระดมงานที่เหลือและย่อยงาน (25 นาที)</strong>
                        <p>แต่ละคนเขียนสิ่งที่ควรทำลงกระดาษแผ่นเล็ก แผ่นละ 1 เรื่อง เงียบ ๆ 5 นาที แล้วนำมารวมกัน ใช้รายการนี้ช่วยนึก:</p>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>เนื้อหา:</strong> นักเรียนใหม่และผู้ปกครองยังไม่รู้เรื่องใด</li>
                            <li><strong>หน้าตา:</strong> ทุกหน้าเป็นชุดเดียวกันไหม อ่านบนมือถือได้ไหม</li>
                            <li><strong>ความถูกต้อง:</strong> ลิงก์ รูป คำผิด และคำอธิบายรูป (<code class="inline-code">alt</code>)</li>
                            <li><strong>สิ่งที่เสีย:</strong> พบอะไรตอนเปิดดูในขั้นที่ 1</li>
                        </ul>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>จัดกลุ่ม และตัดเรื่องที่ซ้ำ</li>
                            <li>ตรวจแต่ละแผ่นด้วยคำถาม 4 ข้อในเรื่องที่ 8.1 แผ่นที่ใหญ่ไปให้ฉีกเป็นหลายแผ่น</li>
                            <li>เรียงลำดับ: ถ้าทำได้แค่ 5 เรื่อง จะเลือกเรื่องใด</li>
                            <li>เลือกให้ได้ <strong>อย่างน้อยคนละ 2 เรื่อง</strong></li>
                        </ol>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>สร้าง Milestone และ Issue (25 นาที)</strong>
                        <p><strong>หัวหน้าทีม:</strong> แท็บ <strong>Issues</strong> → <strong>Milestones</strong> → <strong>New milestone</strong> ตั้งชื่อ “เว็บรุ่น 1.0” และกำหนดวันเป็นคาบเรียนสัปดาห์ที่ 15</p>
                        <p><strong>ทุกคน:</strong> แท็บ Issues → <strong>New issue</strong> สร้างงานที่ตนรับ คัดลอกแบบนี้ไปแก้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">คำอธิบาย Issue</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>## ทำไมต้องทำ
ผู้ปกครองถามเรื่องเดิมซ้ำทุกปี ควรมีคำตอบในเว็บ

## เสร็จเมื่อ
- [ ] มี faq.html อย่างน้อย 5 คำถามพร้อมคำตอบ
- [ ] เมนูทุกหน้ามีลิงก์มาหน้านี้
- [ ] เปิดบนจอมือถือแล้วอ่านได้</pre>
</div>
                        <p>ด้านขวาเลือก <strong>Assignees</strong>, <strong>Labels</strong> และ <strong>Milestone</strong> ให้ครบ แล้วสลับกันอ่านของเพื่อน 1 ใบ ถ้ายังต้องถามให้เขียนคำถามเป็นความเห็น เจ้าของงานแก้ให้ชัด</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ช่องติ๊กไม่ขึ้นเป็นกล่อง</strong> — ต้องพิมพ์ <code class="inline-code">- [ ] </code> มีช่องว่างในวงเล็บและหลังวงเล็บ</li>
                                <li><strong>เลือก Assignees ไม่ได้</strong> — ยังไม่ได้ตอบรับคำเชิญเข้า Repository</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>สร้างบอร์ดของทีม (20 นาที)</strong>
                        <p><strong>หัวหน้าทีม</strong> ทำโดยเพื่อนช่วยดู:</p>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>รูปมุมขวาบน → <strong>Your profile</strong> → <strong>Projects</strong> → <strong>New project</strong> → เลือก <strong>Board</strong> ตั้งชื่อ “เว็บแผนก” แล้วกด <strong>Create project</strong></li>
                            <li>เพิ่มคอลัมน์ <strong>In Review</strong> แล้วลากไปไว้ก่อน Done ให้เหลือ 4 คอลัมน์: Todo, In Progress, In Review, Done</li>
                            <li>ที่คอลัมน์ In Progress กดเมนู → <strong>Set column limit</strong> ใส่เท่าจำนวนคนในทีม</li>
                            <li>เมนูมุมขวาบนของบอร์ด → <strong>Settings</strong> → <strong>Manage access</strong> เชิญเพื่อนทุกคนเป็น <strong>Write</strong></li>
                            <li>ในหน้า Repository แท็บ <strong>Projects</strong> → <strong>Link a project</strong> เลือกบอร์ดนี้</li>
                        </ol>
                        <p><strong>ทุกคน:</strong> เปิด Issue ของตน ที่ช่อง <strong>Projects</strong> ด้านขวาเลือก “เว็บแผนก” การ์ดจะขึ้นบนบอร์ด</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>เพื่อนเปิดบอร์ดไม่ได้</strong> — สิทธิ์ของบอร์ดแยกจาก Repository ต้องเชิญในข้อ 4 ด้วย</li>
                                <li><strong>การ์ดไม่อยู่คอลัมน์ใด</strong> — ยังไม่มี Status ให้ลากไป Todo</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>ทำ 1 Issue ให้ครบวงจร (30 นาที)</strong>
                        <p>แต่ละคนเลือก Issue ที่<strong>เล็กที่สุด</strong>ของตน ลากการ์ดไป In Progress แล้วเริ่ม (เปลี่ยนหมายเลขและชื่อ):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch main
git pull
git switch -c feature/12-faq
# ทำงานตามรายการ "เสร็จเมื่อ"
git add .
git status
git commit -m "เพิ่มหน้าคำถามที่พบบ่อย (#12)"
git push -u origin feature/12-faq</pre>
</div>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>เปิด PR และเขียน <code class="inline-code">Closes #12</code> ในคำอธิบาย</li>
                            <li>ลากการ์ดไป In Review และขอเพื่อนตรวจ</li>
                            <li>เพื่อนเปิดดูตามรายการ “เสร็จเมื่อ” แล้ว Approve</li>
                            <li>Merge และ Delete branch แล้วดูว่า <strong>Issue ปิดเองและการ์ดไป Done</strong> หรือไม่</li>
                        </ol>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>Merge แล้ว Issue ไม่ปิด</strong> — ไม่ได้เขียน <code class="inline-code">Closes</code> หรือเขียนหมายเลขผิด ปิดเองใน Issue พร้อมใส่ลิงก์ PR</li>
                                <li><strong>มี Conflict ที่เมนู</strong> — แก้ตาม<a href="unit07.php#workshop">หน่วยที่ 7 ขั้นที่ 8</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>ประชุมสั้นและออกจากระบบ (10 นาที)</strong>
                        <p>ยืนล้อมหน้าบอร์ด แต่ละคนพูดไม่เกิน 1 นาที: <strong>เสร็จอะไรแล้ว · จะทำอะไรต่อ · ติดอะไรอยู่</strong> แล้วปรับการ์ดให้ตรงความจริง ทำแบบนี้ทุกต้นคาบจนจบโครงงาน</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git status
git credential-manager github logout ชื่อผู้ใช้ของฉัน
git credential-manager github list</pre>
</div>
                        <p>อย่าลืม Sign out จากเบราว์เซอร์ด้วย</p>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">“ทำเว็บให้สวย” เป็น Issue ที่ดีไหม</summary><p style="margin:8px 0 0;">ไม่ดี เพราะกว้างและตรวจไม่ได้ว่าเสร็จเมื่อใด ควรย่อยเป็นเรื่องที่วัดผลได้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมต้องจำกัดจำนวนการ์ดใน In Progress</summary><p style="margin:8px 0 0;">เพื่อให้ทำทีละงานจนเสร็จ ไม่เริ่มหลายงานแล้วค้าง และเห็นเร็วว่างานติดที่ใด</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;"><code class="inline-code">Closes #12</code> กับ <code class="inline-code">#12</code> ในคำอธิบาย PR ต่างกันอย่างไร</summary><p style="margin:8px 0 0;">แบบแรกปิด Issue ให้เมื่อรวมเข้ากิ่งหลัก แบบหลังเป็นแค่ลิงก์</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">มีการ์ดรอตรวจ 3 ใบ และเราเพิ่งว่าง ควรทำอะไรก่อน</summary><p style="margin:8px 0 0;">ช่วยตรวจก่อน เพราะงานที่ใกล้เสร็จได้ผลเร็วกว่าเริ่มงานใหม่</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">งานค้างเพราะทำไม่เป็น ควรทำอย่างไร</summary><p style="margin:8px 0 0;">เขียนใน Issue ว่าลองอะไรไปแล้วและติดตรงไหน แล้วถามทีม ไม่เงียบไว้</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 8: บอร์ดงานและข้อตกลงของทีม</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานทีม ส่งลิงก์บอร์ดและลิงก์ Repository ก่อนเรียนสัปดาห์ที่ 12 (ตั้งบอร์ดให้ครูเปิดดูได้ โดยเชิญครูเป็น Read หรือเปลี่ยนเป็น Public ใน Settings):</p>
                <ul style="margin-left: 20px;">
                    <li>Issue อย่างน้อยคนละ 2 ใบ มี “เสร็จเมื่อ” ผู้รับผิดชอบ Label และ Milestone ครบ</li>
                    <li>แต่ละคนปิด Issue ได้อย่างน้อย 1 ใบด้วย Pull Request ที่เขียน <code class="inline-code">Closes #หมายเลข</code></li>
                    <li>การ์ดบนบอร์ดตรงกับสถานะจริง</li>
                    <li>เพิ่มข้อตกลงของทีม 5 เรื่องใน README หัวข้อ “วิธีทำงานของทีม” ผ่าน Pull Request</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• ย่อยงานได้พอดี และ “เสร็จเมื่อ” ตรวจได้จริง (2 คะแนน)</li>
                    <li>• ทุกคนมี Issue ที่ปิดผ่าน Pull Request (1 คะแนน)</li>
                    <li>• บอร์ดตรงกับความจริงและแบ่งงานเป็นธรรม (1 คะแนน)</li>
                    <li>• ข้อตกลงชัดเจนและทำได้จริง (1 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/git-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/git-runner.js"); ?>"></script>
</body>

</html>
