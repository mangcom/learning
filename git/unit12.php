<?php
$base_dir = "../";
$active_nav = "git";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 12: โครงงานทีมและนำเสนอ</title>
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
            <h2>หน่วยที่ 12: โครงงานทีมและนำเสนอ</h2>
            <p>สัปดาห์ที่ 16–17 | เวลาเรียน 6 ชั่วโมง (ทฤษฎี 2 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p>งานที่<strong>เสร็จและใช้ได้จริง 5 หน้า</strong> ดีกว่างานที่เริ่มไว้ 10 หน้าแต่ยังไม่เสร็จ</p>
                    <p><strong>ออกรุ่น (Release)</strong> คือประกาศว่า “ชุดนี้พร้อมใช้” พร้อมหมายเลขรุ่นและสิ่งที่เปลี่ยน</p>
                    <p>โครงงาน 25 คะแนน แบ่งเป็น<strong>ผลงานทีม 15</strong> และ<strong>รายบุคคล 10</strong> ซึ่งดูจากหลักฐานบน GitHub</p>
                </div>
            </section>

            <div class="link-course-box">
                🗓️ <strong>แบ่งเวลา 2 สัปดาห์</strong>
                <ul style="margin: 8px 0 0 20px; line-height: 1.8;">
                    <li><strong>สัปดาห์ที่ 16:</strong> เรื่องที่ 12.1–12.4 และปฏิบัติการขั้นที่ 1–5 ทำงานที่เหลือ และให้ทีมอื่นทดสอบ</li>
                    <li><strong>สัปดาห์ที่ 17:</strong> ปฏิบัติการขั้นที่ 6–10 ออกรุ่น 1.0.0 สาธิต และสะท้อนผล</li>
                </ul>
            </div>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายงานของทีมตามวงจร DevOps ได้<br>2. บอกความหมายของเลขรุ่นทั้ง 3 ตำแหน่งได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. เลือกงานที่สำคัญและทำให้เสร็จทันเวลาได้<br>2. ออกรุ่นพร้อมบันทึกการเปลี่ยนแปลงได้<br>3. สาธิตระบบและตอบคำถามจากงานของตนได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. รับผิดชอบงานของทีมจนส่งมอบ<br>2. พูดถึงปัญหาโดยไม่โทษคน และให้เครดิตเพื่อน</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 12</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-12-1">เรื่องที่ 12.1: งานของเราอยู่ตรงไหนในวงจร DevOps</a></li>
                    <li><a href="#topic-12-2">เรื่องที่ 12.2: หมายเลขรุ่นและการออกรุ่น</a></li>
                    <li><a href="#topic-12-3">เรื่องที่ 12.3: README ที่คนอื่นใช้ได้</a></li>
                    <li><a href="#topic-12-4">เรื่องที่ 12.4: สาธิตและตอบคำถาม</a></li>
                    <li><a href="#scoring">เกณฑ์ 25 คะแนน และประเมินตนเอง</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: ส่งมอบเว็บรุ่น 1.0.0 (10 ขั้นตอน)</a></li>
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

                <h4 class="topic-title" id="topic-12-1">เรื่องที่ 12.1: งานของเราอยู่ตรงไหนในวงจร DevOps</h4>
                <p>ตลอดวิชาเราทำครบวงจรที่เห็นใน<a href="unit01.php">หน่วยที่ 1</a> แล้ว ตารางนี้ใช้ตรวจงาน และใช้เล่าตอนนำเสนอได้ด้วย:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="20%">ขั้น</th><th width="36%">เครื่องมือที่ใช้</th><th width="30%">หลักฐาน</th><th>หน่วย</th></tr>
                    <tr><td>Plan</td><td>Issue, Milestone, บอร์ด</td><td>บอร์ดงานของทีม</td><td><a href="unit08.php">8</a></td></tr>
                    <tr><td>Code</td><td>Branch, commit, Pull Request</td><td>ประวัติ commit และ PR</td><td><a href="unit04.php">4</a>–<a href="unit07.php">7</a></td></tr>
                    <tr><td>Build</td><td>Dockerfile, Compose</td><td>เปิดด้วยคำสั่งเดียว</td><td><a href="unit09.php">9</a>–<a href="unit10.php">10</a></td></tr>
                    <tr><td>Test</td><td>check ใน GitHub Actions และ Review</td><td>แท็บ Actions</td><td><a href="unit11.php">11</a></td></tr>
                    <tr><td>Release</td><td>Tag และ Release</td><td>รุ่น 1.0.0</td><td>12</td></tr>
                    <tr><td>Deploy</td><td>GitHub Pages</td><td>ที่อยู่เว็บ</td><td><a href="unit11.php">11</a></td></tr>
                    <tr><td>Operate / Monitor</td><td>รับ Issue จากผู้ใช้</td><td>ผลทดสอบจากทีมอื่น</td><td>12</td></tr>
                </table>
                <h4 class="topic-title" id="topic-12-2">เรื่องที่ 12.2: หมายเลขรุ่นและการออกรุ่น</h4>
                <p>เมื่อมีคนแจ้งว่า “เว็บเสีย” คำถามแรกคือ<strong>รุ่นไหน</strong> นักพัฒนาทั่วโลกนิยมใช้เลข 3 ตำแหน่ง เรียกว่า Semantic Versioning:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit12-version.svg" alt="เลขรุ่น 1.0.0 ตำแหน่งแรก MAJOR เปลี่ยนใหญ่ ตำแหน่งที่สอง MINOR เพิ่มของใหม่ ตำแหน่งที่สาม PATCH แก้สิ่งที่ผิด" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 12.1:</strong> ความหมายของเลขรุ่น
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>เพิ่มตำแหน่งใดแล้ว ตำแหน่งทางขวากลับเป็น 0 เช่น 1.0.1 เพิ่มหน้าใหม่เป็น 1.1.0 เราติดป้ายรุ่นด้วย Tag ที่เรียนในหน่วยที่ 3 แต่ <strong>Tag ไม่ขึ้น GitHub พร้อม push ปกติ</strong> ต้องส่งเอง:</p>
<div class="code-window" data-run-git data-setup="github-new https://github.com/ton-it/team-web.git
git init
echo &quot;&lt;h1&gt;แผนกไอที&lt;/h1&gt;&quot; &gt; index.html
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าแรก&quot;
echo &quot;&lt;a href=abuot.html&gt;เกี่ยวกับแผนก&lt;/a&gt;&quot; &gt; contact.html
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าติดต่อ&quot;
git remote add origin https://github.com/ton-it/team-web.git
git push -u origin main">
    <div class="code-header">
        <span class="code-lang">ออกรุ่น แล้วแก้เป็นรุ่นถัดไป</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git tag -a v1.0.0 -m "เว็บแผนกรุ่นแรก"
git push origin v1.0.0

# พบลิงก์สะกดผิด เป็นการแก้ จึงเพิ่มเลขท้าย
echo "&lt;a href=about.html&gt;เกี่ยวกับแผนก&lt;/a&gt;" &gt; contact.html
git commit -am "แก้ลิงก์ในหน้าติดต่อ"
git tag -a v1.0.1 -m "แก้ลิงก์เสีย"
git push
git push origin v1.0.1

git tag
# มีอะไรเปลี่ยนระหว่างสองรุ่น
git log --oneline v1.0.0..v1.0.1
git diff v1.0.0 v1.0.1</pre>
</div>
                <p>ในงานจริงของทีมจะออกรุ่นผ่านหน้า <strong>Releases</strong> ของ GitHub ซึ่งสร้าง Tag ให้ และรวบรวมรายการ PR เป็นบันทึกการเปลี่ยนแปลงได้อัตโนมัติ</p>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> ถ้ารุ่นถัดไปเพิ่มหน้า <code class="inline-code">news.html</code> ควรเป็นเลขใด ลองสร้างไฟล์ commit และติด Tag ดู</div>
                <h4 class="topic-title" id="topic-12-3">เรื่องที่ 12.3: README ที่คนอื่นใช้ได้</h4>
                <p>README คือหน้าบ้านของโครงงาน คนที่ไม่เคยรู้จักทีมควรตอบได้ 5 คำถามนี้โดยไม่ต้องถาม:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">README.md</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># เว็บแนะนำแผนกเทคโนโลยีสารสนเทศ

แนะนำแผนกให้นักเรียนใหม่และผู้ปกครอง
เปิดเว็บ: https://ton-it.github.io/team-web/

## เปิดในเครื่อง

    docker compose up -d --build

## วิธีทำงานของทีม

- รับ Issue ก่อนเริ่ม ตั้งชื่อกิ่ง feature/หมายเลข-ชื่อ
- ทุกงานผ่าน Pull Request ที่ check ผ่าน และมีเพื่อนอนุมัติ 1 คน

## ทีม

- ton-it: หน้าแรกและการเผยแพร่
- mind-dev: หน้าผลงาน

## ที่มาของภาพ

- ภาพทั้งหมดถ่ายโดยทีม ได้รับอนุญาตจากผู้ที่อยู่ในภาพ</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="46%">คำถาม</th><th>อยู่ตรงไหน</th></tr>
                    <tr><td>คืออะไร ทำให้ใคร</td><td>ย่อหน้าแรก</td></tr>
                    <tr><td>ดูได้ที่ไหน</td><td>ที่อยู่เว็บ</td></tr>
                    <tr><td>เปิดในเครื่องอย่างไร</td><td>คำสั่งที่คัดลอกไปใช้ได้</td></tr>
                    <tr><td>จะช่วยแก้ต้องทำอย่างไร</td><td>วิธีทำงานของทีม</td></tr>
                    <tr><td>ใครทำ และใช้ของใครบ้าง</td><td>ทีมและที่มาของภาพ</td></tr>
                </table>
                <h4 class="topic-title" id="topic-12-4">เรื่องที่ 12.4: สาธิตและตอบคำถาม</h4>
                <p>แต่ละทีมมีเวลา <strong>8 นาที</strong> เน้นเปิดของจริง ไม่ต้องทำสไลด์:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="14%">เวลา</th><th width="38%">พูดเรื่อง</th><th>เปิดให้ดู</th></tr>
                    <tr><td>1 นาที</td><td>เว็บนี้ทำให้ใคร แก้ปัญหาอะไร</td><td>เปิดเว็บจากที่อยู่จริง</td></tr>
                    <tr><td>2 นาที</td><td>พาชมเว็บ</td><td>เปิดบนจอมือถือด้วย</td></tr>
                    <tr><td>3 นาที</td><td>เล่างาน 1 ชิ้นตั้งแต่ต้นจนจบ</td><td>Issue → PR → ความเห็น → check → Merge → เว็บ</td></tr>
                    <tr><td>2 นาที</td><td>โจทย์สาธิตสดรายบุคคล</td><td>ครูสุ่มโจทย์จากรายการด้านล่าง</td></tr>
                </table>
                <p><strong>เตรียมแผนสำรอง:</strong> ถ้าอินเทอร์เน็ตช้า ให้เปิดจาก Docker ในเครื่อง หรือเตรียมภาพหน้าจอไว้</p>
                <p><strong>โจทย์สาธิตสด</strong> ทุกคนต้องทำได้ ไม่ใช่เฉพาะหัวหน้าทีม ลองซ้อมในกล่องนี้ มีไฟล์หนึ่งถูกแก้ค้างไว้:</p>
<div class="code-window" data-run-git data-setup="github-new https://github.com/ton-it/team-web.git
git init
echo &quot;&lt;h1&gt;แผนกไอที&lt;/h1&gt;&quot; &gt; index.html
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าแรก&quot;
echo &quot;&lt;a href=abuot.html&gt;เกี่ยวกับแผนก&lt;/a&gt;&quot; &gt; contact.html
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าติดต่อ&quot;
git remote add origin https://github.com/ton-it/team-web.git
git push -u origin main
echo &quot;&lt;a href=about.html&gt;เกี่ยวกับแผนก&lt;/a&gt;&quot; &gt; contact.html
git commit -am &quot;แก้ลิงก์ในหน้าติดต่อ&quot;
git push
echo &quot;&lt;h1&gt;asdfgh&lt;/h1&gt;&quot; &gt; index.html">
    <div class="code-header">
        <span class="code-lang">ซ้อมโจทย์สาธิต</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># พิมพ์คำตอบเองในช่องด้านล่าง
# 1) ไฟล์ใดถูกแก้ค้างไว้ และแก้อะไร
# 2) คืนไฟล์นั้นให้เหมือนเดิม
# 3) หน้าติดต่อเคยถูกแก้กี่ครั้ง เรื่องอะไรบ้าง
# 4) สร้างกิ่งใหม่สำหรับเพิ่มหน้าข่าว
git status</pre>
</div>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ดูแนวคำตอบ</summary><p style="margin:8px 0 0;">1) <code class="inline-code">git diff</code> · 2) <code class="inline-code">git restore index.html</code> · 3) <code class="inline-code">git log --oneline -- contact.html</code> · 4) <code class="inline-code">git switch -c feature/40-news</code></p></details>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li>ชี้ให้ดูว่าใครแก้ไฟล์นี้ครั้งล่าสุด และแก้ทำไม</li>
                            <li>เปิด PR ที่เคยได้รับความเห็น แล้วเล่าว่าแก้อย่างไร</li>
                            <li>เปิดเว็บด้วย Docker ที่พอร์ตซึ่งครูกำหนด</li>
                            <li>หา check ครั้งที่ไม่ผ่าน และอธิบายสาเหตุ</li>
                            <li>ถ้าไฟล์ <code class="inline-code">.env</code> หลุดขึ้น GitHub จะทำอะไรเป็นอย่างแรก</li>
                        </ul>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://semver.org/" target="_blank" rel="noopener">Semantic Versioning</a> · <a href="https://docs.github.com/en/repositories/releasing-projects-on-github/managing-releases-in-a-repository" target="_blank" rel="noopener">GitHub: Managing releases</a> · <a href="https://docs.github.com/en/repositories/managing-your-repositorys-settings-and-features/customizing-your-repository/about-readmes" target="_blank" rel="noopener">GitHub: About READMEs</a></div>
                <h4 class="topic-title" id="scoring">เกณฑ์ 25 คะแนน และประเมินตนเอง</h4>
                <p>ครูใช้ตารางนี้ให้คะแนน ทีมใช้ตารางเดียวกันตรวจงานก่อนส่ง <strong>คลิกช่องที่ตรงกับงานตอนนี้</strong> ระบบจะรวมคะแนนและบอกว่าควรทำอะไรก่อน (ไม่บันทึกและไม่ส่งไปที่ใด):</p>
                <div style="overflow-x:auto;"><table class="grading-table" id="rubric" style="margin: 15px 0; min-width: 640px;">
                    <tr style="background:#f1f5f9;"><th width="19%">หัวข้อ</th><th width="29%">ดี</th><th width="27%">พอใช้</th><th width="25%">ต้องปรับปรุง</th></tr>
                    <tr><td colspan="4" style="background:#eef2ff; font-weight:700;">ผลงานของทีม (15 คะแนน)</td></tr>
                    <tr data-name="เนื้อหาเว็บ"><td><strong>เนื้อหาเว็บ</strong></td><td data-score="3"><strong>3</strong> · อย่างน้อย 5 หน้า เนื้อหาครบ ถูกต้อง และเป็นปัจจุบัน</td><td data-score="2"><strong>2</strong> · ครบ 5 หน้า แต่มีจุดไม่สมบูรณ์ 1–2 จุด</td><td data-score="1"><strong>1</strong> · ไม่ครบ 5 หน้า หรือมีข้อความตัวอย่างค้าง</td></tr>
                    <tr data-name="หน้าตาและการใช้งาน"><td><strong>หน้าตาและการใช้งาน</strong></td><td data-score="2"><strong>2</strong> · ทุกหน้าเป็นชุดเดียวกัน อ่านและกดได้ดีบนมือถือ</td><td data-score="1"><strong>1</strong> · บางหน้าไม่เข้าชุด หรือใช้บนมือถือลำบาก</td><td data-score="0"><strong>0</strong> · แสดงผลผิดจนใช้งานไม่ได้</td></tr>
                    <tr data-name="การทำงานเป็นทีมบน GitHub"><td><strong>การทำงานเป็นทีมบน GitHub</strong></td><td data-score="3"><strong>3</strong> · งานมี Issue และ PR ที่มีคนตรวจ บอร์ดตรงกับความจริง</td><td data-score="2"><strong>2</strong> · ส่วนใหญ่ผ่าน PR แต่บางงานไม่มี Issue หรือไม่มีคนตรวจ</td><td data-score="1"><strong>1</strong> · ส่งเข้า main โดยไม่ตรวจเป็นส่วนใหญ่</td></tr>
                    <tr data-name="สภาพแวดล้อมและการเผยแพร่"><td><strong>สภาพแวดล้อมและการเผยแพร่</strong></td><td data-score="3"><strong>3</strong> · เปิดตาม README ได้ check ผ่าน และมี Release v1.0.0</td><td data-score="2"><strong>2</strong> · ขาดหรือใช้ไม่ได้ 1 อย่าง</td><td data-score="1"><strong>1</strong> · ขาดหรือใช้ไม่ได้ 2 อย่าง</td></tr>
                    <tr data-name="การนำเสนอ"><td><strong>การนำเสนอ</strong></td><td data-score="4"><strong>4</strong> · ตรงเวลา ทุกคนมีส่วนร่วม เล่างาน 1 ชิ้นได้ครบเส้นทาง</td><td data-score="2"><strong>2</strong> · เล่าได้บางขั้น หรือบางคนไม่ได้มีส่วนร่วม</td><td data-score="1"><strong>1</strong> · อ่านตามบท ไม่ได้เปิดของจริง</td></tr>
                    <tr><td colspan="4" style="background:#eef2ff; font-weight:700;">รายบุคคล (10 คะแนน)</td></tr>
                    <tr data-name="ผลงานของตน"><td><strong>ผลงานของตน</strong></td><td data-score="4"><strong>4</strong> · PR ที่รวมแล้วอย่างน้อย 4 รายการตลอดวิชา มีงานช่วงโครงงาน และข้อความ commit ชัดเจน</td><td data-score="2"><strong>2</strong> · 2–3 รายการ หรือไม่มีงานช่วงโครงงาน</td><td data-score="1"><strong>1</strong> · 1 รายการ</td></tr>
                    <tr data-name="ตรวจงานเพื่อน"><td><strong>ตรวจงานเพื่อน</strong></td><td data-score="2"><strong>2</strong> · ตรวจอย่างน้อย 2 PR มีความเห็นที่นำไปแก้ได้</td><td data-score="1"><strong>1</strong> · ตรวจ 1 PR หรือกดอนุมัติโดยไม่มีความเห็น</td><td data-score="0"><strong>0</strong> · ไม่เคยตรวจ</td></tr>
                    <tr data-name="โจทย์สาธิตสด"><td><strong>โจทย์สาธิตสด</strong></td><td data-score="3"><strong>3</strong> · ทำได้เองและอธิบายเหตุผลได้</td><td data-score="2"><strong>2</strong> · ทำได้เมื่อมีคำใบ้</td><td data-score="1"><strong>1</strong> · บอกได้ว่าต้องใช้อะไร แต่ยังทำไม่ได้</td></tr>
                    <tr data-name="สะท้อนผล"><td><strong>สะท้อนผล</strong></td><td data-score="1"><strong>1</strong> · ยกเหตุการณ์จริง และบอกสิ่งที่จะทำต่างไป</td><td data-score="0.5"><strong>0.5</strong> · ตอบกว้าง ๆ ไม่มีตัวอย่าง</td><td data-score="0"><strong>0</strong> · ไม่ส่ง</td></tr>
                </table></div>
                <script src="assets/js/rubric.js?v=<?php echo filemtime(__DIR__ . "/assets/js/rubric.js"); ?>"></script>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน</h3>
                <p>ใช้ Repository และบอร์ดเดิมของทีม เริ่มคาบและเลิกคาบบนเครื่องที่ใช้ร่วมกันตาม<a href="unit07.php#workshop">หน่วยที่ 7</a> เหมือนทุกครั้ง</p>
                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>ประชุมเริ่มงาน (สัปดาห์ที่ 16, 10 นาที)</strong>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>ประเมินงานตอนนี้ด้วย<a href="#scoring">ตารางเกณฑ์</a>ร่วมกันทั้งทีม</li>
                            <li>เปิดบอร์ด ปรับการ์ดให้ตรงความจริง</li>
                            <li>แต่ละคนบอก: ติดอะไรอยู่ และเหลือ PR อีกกี่รายการจึงครบ</li>
                        </ol>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>เลือกสิ่งที่ต้องเสร็จ (15 นาที)</strong>
                        <p>แบ่ง Issue ที่เหลือเป็น 3 กลุ่ม แล้วใส่ Milestone “เว็บรุ่น 1.0” <strong>เฉพาะกลุ่มแรก</strong>:</p>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>ต้องมี:</strong> ขาดแล้วเว็บใช้ไม่ได้หรือไม่ครบเกณฑ์</li>
                            <li><strong>ควรมี:</strong> ทำถ้ามีเวลา</li>
                            <li><strong>ไว้รุ่นหน้า:</strong> เก็บ Issue ไว้ ไม่ต้องลบ</li>
                        </ul>
                        <p>เว็บรุ่น 1.0.0 ต้องมีอย่างน้อย 5 หน้า: หน้าแรก เกี่ยวกับแผนก วิชาที่เรียน ผลงาน และติดต่อหรือคำถามที่พบบ่อย</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>ทำงานเป็นรอบ (60 นาที)</strong>
                        <p>ทำ 2 รอบ รอบละ 30 นาที: <strong>ทำ 20 นาที → ตรวจงานเพื่อน 8 นาที → บอกความคืบหน้า 2 นาที</strong></p>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li>1 คนทำ 1 Issue ครั้งละใบ PR เล็ก ๆ ตรวจเสร็จเร็วกว่า PR ใหญ่</li>
                            <li>มี PR รอตรวจ ให้ตรวจก่อนเริ่มงานใหม่</li>
                            <li>ติดเกิน 15 นาที ให้บอกทีมทันที</li>
                        </ul>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>หลายคนแก้เมนูชนกัน</strong> — ให้คนเดียวแก้เมนูทุกหน้าในคราวเดียว คนอื่นทำเฉพาะหน้าของตน</li>
                                <li><strong>check ไม่ผ่าน</strong> — อ่าน Log ตาม<a href="unit11.php#topic-11-3">หน่วยที่ 11</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>ให้ทีมอื่นทดสอบ (25 นาที)</strong>
                        <p>จับคู่ 2 ทีม แลกที่อยู่เว็บ แล้วทำตามนี้โดยเจ้าของ<strong>ไม่อธิบายและไม่ช่วย</strong>:</p>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>สมมติว่าเป็นนักเรียน ม.3 หาคำตอบว่า แผนกนี้เรียนอะไร และติดต่อที่ไหน จับเวลา</li>
                            <li>เปิดบนโทรศัพท์ กดทุกลิงก์</li>
                            <li>แจ้งสิ่งที่พบเป็น Issue ใน Repository ของเจ้าของ อย่างน้อยทีมละ 3 เรื่อง</li>
                        </ol>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">แบบแจ้ง Issue</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>**ทำอะไร:** กดเมนู “ผลงาน” จากหน้าติดต่อ บนโทรศัพท์
**เห็นอะไร:** ไม่พบหน้า (404)
**ควรเป็น:** เปิดหน้าผลงาน</pre>
</div>
                        <p>เจ้าของอ่านทุกเรื่อง เลือกว่าจะแก้ในรุ่นนี้หรือไว้รุ่นหน้า และตอบกลับอย่างสุภาพ</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>เก็บงานก่อนเลิก (10 นาที)</strong>
                        <p>push งานทุกกิ่ง ปรับบอร์ด และตกลงว่าใครแก้เรื่องใดก่อนสัปดาห์ที่ 17 แล้วออกจากระบบ ตั้งแต่จบคาบนี้ <strong>ไม่เพิ่มของใหม่</strong> แก้เฉพาะสิ่งที่ผิด</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>ออกรุ่น 1.0.0 (สัปดาห์ที่ 17, 30 นาที)</strong>
                        <p>1 คนเปิดกิ่งเตรียมออกรุ่น ใส่ “รุ่น 1.0.0” ที่ท้ายหน้าแรก เปลี่ยน <code class="inline-code">image:</code> ใน <code class="inline-code">compose.yaml</code> เป็น <code class="inline-code">team-web:1.0.0</code> และปรับ README ให้ครบ ส่งเป็น PR ให้ตรวจ เมื่อ Merge และ deploy ผ่านแล้ว <strong>หัวหน้าทีม</strong>ทำต่อในเว็บ GitHub:</p>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>หน้า Repository ด้านขวา กด <strong>Releases</strong> → <strong>Draft a new release</strong></li>
                            <li><strong>Choose a tag</strong> พิมพ์ <code class="inline-code">v1.0.0</code> แล้วเลือกสร้าง Tag ใหม่ ช่อง Target เป็น <code class="inline-code">main</code></li>
                            <li>Release title: “เว็บแนะนำแผนก รุ่น 1.0.0”</li>
                            <li>กด <strong>Generate release notes</strong> แล้วเขียนสรุป 2–3 บรรทัดไว้ด้านบนให้คนทั่วไปอ่านเข้าใจ</li>
                            <li>กด <strong>Publish release</strong></li>
                        </ol>
                        <p>สมาชิกทุกคนตรวจว่าได้รุ่นเดียวกัน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Terminal</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch main
git pull
git fetch --tags
git tag
git log --oneline -1 v1.0.0
git shortlog -sn --no-merges HEAD</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ติด Tag ผิดจุด</strong> — อย่าย้าย Tag ที่เผยแพร่แล้ว ให้แก้แล้วออกเป็น v1.0.1</li>
                                <li><strong>พบข้อผิดพลาดหลังออกรุ่น</strong> — แก้ผ่าน PR ตามปกติ แล้วออก v1.0.1</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>ซ้อมนำเสนอ (15 นาที)</strong>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li>เปิดแท็บที่ต้องใช้รอไว้ตามลำดับ: เว็บ, Issue, PR, Actions, Release</li>
                            <li>จับเวลา 1 รอบ ถ้าเกินให้ตัดเนื้อหา ไม่ใช่พูดเร็วขึ้น</li>
                            <li>ตรวจว่าไม่มีรหัสผ่าน อีเมล หรือแชตส่วนตัวบนจอที่จะฉาย</li>
                        </ul>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>สาธิตและให้ความเห็น (ทีมละ 8 นาที)</strong>
                        <p>ระหว่างฟัง ทีมอื่นเขียนความเห็น 2 ข้อต่อทีม: <strong>สิ่งที่อยากนำไปใช้</strong> 1 ข้อ และ<strong>คำถามหรือข้อเสนอ</strong> 1 ข้อ</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 9</div>
                    <div class="step-detail">
                        <strong>สะท้อนผลการทำงาน (20 นาที)</strong>
                        <p>คุยกันในทีมโดยมีกติกาว่า <strong>พูดถึงวิธีทำงาน ไม่โทษคน</strong>:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="18%">หัวข้อ</th><th width="36%">คำถาม</th><th>ตัวอย่าง</th></tr>
                    <tr><td>ทำต่อ</td><td>อะไรได้ผลดี</td><td>ตรวจ PR ภายในคาบเดียวกัน</td></tr>
                    <tr><td>เลิกทำ</td><td>อะไรทำให้เสียเวลา</td><td>แก้เมนูพร้อมกันหลายคน</td></tr>
                    <tr><td>เริ่มทำ</td><td>ครั้งหน้าจะลองอะไร</td><td>ทำ PR ให้เล็กลง</td></tr>
                </table>
                        <p>จากนั้น<strong>แต่ละคน</strong>เขียนส่งครูโดยตรง 5–8 บรรทัด: งานที่ภูมิใจที่สุดและลิงก์ PR · ปัญหา 1 เรื่องและวิธีแก้ · ถ้าเริ่มใหม่จะทำอะไรต่างไป</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 10</div>
                    <div class="step-detail">
                        <strong>ส่งมอบและเก็บกวาด (15 นาที)</strong>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li>ส่งลิงก์ตามใบงาน แล้วให้เพื่อนเปิดทดสอบทุกลิงก์</li>
                            <li>ปิด Milestone “เว็บรุ่น 1.0”</li>
                            <li>สั่ง <code class="inline-code">docker compose down</code> และลบ Image ของทีม ลบ Codespace ที่ไม่ใช้แล้วใน <code class="inline-code">github.com/codespaces</code></li>
                            <li>ลบโฟลเดอร์งานออกจากเครื่องรวม <strong>หลังตรวจว่า push ครบ</strong> แล้วออกจากระบบ</li>
                        </ul>
                        <p>เว็บและประวัติการทำงานยังอยู่บน GitHub ใช้เป็นแฟ้มผลงานสมัครฝึกงานหรือเรียนต่อได้</p>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">รุ่น 1.2.3 แก้คำผิด 2 คำ รุ่นถัดไปคือเลขใด แล้วถ้าเพิ่มหน้าใหม่ล่ะ</summary><p style="margin:8px 0 0;">แก้คำผิดเป็น 1.2.4 ถ้าเพิ่มหน้าใหม่เป็น 1.3.0</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">เหลือเวลา 1 คาบ มีงาน 6 เรื่อง ควรเลือกอย่างไร</summary><p style="margin:8px 0 0;">แยกสิ่งที่ต้องมีออกมาก่อน ทำให้เสร็จทีละเรื่อง ที่เหลือเก็บเป็น Issue ไว้รุ่นหน้า</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมให้ทีมอื่นทดสอบโดยไม่อธิบาย</summary><p style="margin:8px 0 0;">ผู้ใช้จริงไม่มีเราคอยอธิบาย จุดที่คนทดสอบงงคือจุดที่ต้องแก้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ออกรุ่น v1.0.0 ไปแล้วพบลิงก์เสีย ควรย้าย Tag ไหม</summary><p style="margin:8px 0 0;">ไม่ควร เพราะคนอื่นอาจใช้รุ่นนั้นแล้ว ให้แก้แล้วออก v1.0.1</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ครูรู้ได้อย่างไรว่าใครทำอะไรในโครงงาน</summary><p style="margin:8px 0 0;">ดูจาก commit, Pull Request, ความเห็นใน Review และ Issue ที่รับผิดชอบ</p></details>
            </section>

            <div class="link-course-box">
                📚 <strong>เตรียมสอบปลายภาค (สัปดาห์ที่ 18, 20 คะแนน)</strong>
                <p style="margin: 8px 0 0;">ทบทวนจากหัวข้อ “คำถามทบทวน” ท้ายทุกหน่วย: <a href="unit01.php#review">1</a> · <a href="unit02.php#review">2</a> · <a href="unit03.php#review">3</a> · <a href="unit04.php#review">4</a> · <a href="unit05.php#review">5</a> · <a href="unit06.php#review">6</a> · <a href="unit07.php#review">7</a> · <a href="unit08.php#review">8</a> · <a href="unit09.php#review">9</a> · <a href="unit10.php#review">10</a> · <a href="unit11.php#review">11</a> และลองกล่อง Try it Yourself อีกครั้งโดยไม่ดูเฉลย</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 12: โครงงานเว็บแนะนำแผนก รุ่น 1.0.0</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> ส่งภายในคาบสัปดาห์ที่ 17 หัวหน้าทีมส่งลิงก์ 1–4 และทุกคนส่งข้อ 5–6 ด้วยตนเอง:</p>
                <ul style="margin-left: 20px;">
                    <li>1) ที่อยู่เว็บบน GitHub Pages</li>
                    <li>2) ลิงก์ Repository ที่มี README ครบ</li>
                    <li>3) ลิงก์ Release <code class="inline-code">v1.0.0</code></li>
                    <li>4) ลิงก์บอร์ดงาน ที่ครูเปิดดูได้</li>
                    <li>5) <strong>รายบุคคล:</strong> ลิงก์ PR ของตน และ PR ที่ตรวจให้เพื่อน ค้นได้ในแท็บ Pull requests ด้วย <code class="inline-code">is:merged author:ชื่อผู้ใช้</code> และ <code class="inline-code">reviewed-by:ชื่อผู้ใช้</code> (ลบ <code class="inline-code">is:open</code> ออกก่อน)</li>
                    <li>6) <strong>รายบุคคล:</strong> บันทึกสะท้อนผล 5–8 บรรทัด ส่งครูโดยตรง ไม่โพสต์ใน GitHub</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 25 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• ผลงานของทีม: เนื้อหาเว็บ 3 · หน้าตาและการใช้งาน 2 · การทำงานเป็นทีมบน GitHub 3 · สภาพแวดล้อมและการเผยแพร่ 3 · การนำเสนอ 4 (15 คะแนน)</li>
                    <li>• รายบุคคล: ผลงานของตน 4 · ตรวจงานเพื่อน 2 · โจทย์สาธิตสด 3 · สะท้อนผล 1 (10 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/git-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/git-runner.js"); ?>"></script>
</body>

</html>
