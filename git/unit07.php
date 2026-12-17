<?php
$base_dir = "../";
$active_nav = "git";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 7: Pull Request และ Code Review</title>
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
            <h2>หน่วยที่ 7: Pull Request และ Code Review</h2>
            <p>สัปดาห์ที่ 9–10 | เวลาเรียน 6 ชั่วโมง (ทฤษฎี 2 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>Pull Request (PR)</strong> คือการขอให้ทีมตรวจงานใน Branch ก่อนรวมเข้า <code class="inline-code">main</code></p>
                    <p><strong>Code Review</strong> คือการอ่านงานเพื่อนเพื่อช่วยหาจุดผิดและเรียนรู้จากกัน ความเห็นพูดถึง<strong>งาน</strong> ไม่ใช่<strong>คน</strong></p>
                    <p>ตั้งแต่หน่วยนี้ทีมจะไม่ push เข้า <code class="inline-code">main</code> โดยตรงอีก ทุกงานผ่าน PR ที่มีเพื่อนอนุมัติอย่างน้อย 1 คน</p>
                </div>
            </section>

            <div class="link-course-box">
                🗓️ <strong>แบ่งเวลา 2 สัปดาห์</strong>
                <ul style="margin: 8px 0 0 20px; line-height: 1.8;">
                    <li><strong>สัปดาห์ที่ 9:</strong> เรื่องที่ 7.1–7.3 และปฏิบัติการขั้นที่ 1–5 เปิด PR และตรวจงานเพื่อน</li>
                    <li><strong>สัปดาห์ที่ 10:</strong> เรื่องที่ 7.4–7.5 และปฏิบัติการขั้นที่ 6–9 แก้ตามความเห็น รวมงาน และแก้ Conflict ใน PR</li>
                </ul>
            </div>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายขั้นตอนของ Pull Request ได้<br>2. บอกสิ่งที่ควรตรวจในงานของเพื่อนได้<br>3. บอกความต่างของ Comment, Approve และ Request changes ได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. เปิด PR ที่อธิบายงานชัดเจนได้<br>2. ตรวจและให้ความเห็นที่นำไปแก้ได้<br>3. แก้งานตามความเห็นและแก้ Conflict ใน PR ได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. ให้และรับความเห็นอย่างสุภาพ<br>2. ไม่อนุมัติงานที่ยังไม่ได้อ่าน</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 7</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-7-1">เรื่องที่ 7.1: ทำไมต้องมี Pull Request</a></li>
                    <li><a href="#topic-7-2">เรื่องที่ 7.2: เปิด Pull Request</a></li>
                    <li><a href="#topic-7-3">เรื่องที่ 7.3: ตรวจงานเพื่อน</a></li>
                    <li><a href="#topic-7-4">เรื่องที่ 7.4: รวมงานและเก็บกวาด</a></li>
                    <li><a href="#topic-7-5">เรื่องที่ 7.5: เมื่อ PR มี Conflict</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: งานใหม่ผ่าน Pull Request (9 ขั้นตอน)</a></li>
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

                <h4 class="topic-title" id="topic-7-1">เรื่องที่ 7.1: ทำไมต้องมี Pull Request</h4>
                <p>ในหน่วยที่ 6 ทุกคน push เข้า <code class="inline-code">main</code> ได้ทันที ถ้ามีใครพลาด เว็บของทั้งทีมเสียพร้อมกัน Pull Request เพิ่มจุดหยุดให้<strong>อีกคนอ่านก่อนรวม</strong>:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit07-flow.svg" alt="สร้าง Branch และ commit, push, เปิด PR, เพื่อนตรวจ ถ้าขอให้แก้ก็แก้แล้ว push ซ้ำ ถ้าผ่านจึง Approve และ Merge จากนั้นเก็บกวาด" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 7.1:</strong> ขั้นตอนของ Pull Request
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>PR ไม่ใช่คำสั่งของ Git แต่เป็นความสามารถของเว็บ GitHub คำสั่งในเครื่องยังเป็นของเดิมทั้งหมด</p>
                <h4 class="topic-title" id="topic-7-2">เรื่องที่ 7.2: เปิด Pull Request</h4>
                <p>มายด์ได้รับงานเพิ่มหน้าผลงาน จึงแยกกิ่ง ทำงาน แล้ว push <strong>กิ่งนั้น</strong> ขึ้นไป:</p>
<div class="code-window" data-run-git data-setup="github-new https://github.com/ton-it/team-web.git
git config --global user.name &quot;ต้น&quot;
git init
echo &quot;&lt;a href=index.html&gt;หน้าแรก&lt;/a&gt;&quot; &gt; index.html
echo &quot;&lt;h1&gt;แผนกไอที&lt;/h1&gt;&quot; &gt;&gt; index.html
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าแรก&quot;
git remote add origin https://github.com/ton-it/team-web.git
git push -u origin main
cd ~
git clone https://github.com/ton-it/team-web.git mind
cd ~/mind
git config user.name &quot;มายด์&quot;">
    <div class="code-header">
        <span class="code-lang">จากกิ่งใหม่จนพร้อมเปิด PR</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch -c feature/works
echo "&lt;h1&gt;ผลงานนักเรียน&lt;/h1&gt;" &gt; works.html
git add .
git commit -m "เพิ่มหน้าผลงาน"
git push -u origin feature/works

# ใน PR จะมี commit ใดบ้าง
git log --oneline main..feature/works

# เพื่อนขอให้แก้: commit ในกิ่งเดิม แล้ว push ซ้ำ
echo "&lt;p&gt;รวมผลงานปี 2569&lt;/p&gt;" &gt;&gt; works.html
git commit -am "เพิ่มคำอธิบายหน้าผลงาน"
git push
git log --oneline main..feature/works</pre>
</div>
                <p>หลัง push GitHub จะแสดงปุ่ม <strong>Compare &amp; pull request</strong> ให้กรอกชื่อและคำอธิบาย คำอธิบายที่ดีทำให้คนตรวจทำงานง่าย:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="18%"></th><th width="36%">ตรวจยาก</th><th>ตรวจง่าย</th></tr>
                    <tr><td>ชื่อ</td><td>update</td><td>เพิ่มหน้าผลงานนักเรียน</td></tr>
                    <tr><td>ทำอะไร</td><td>(ไม่เขียน)</td><td>เพิ่ม works.html มีผลงาน 3 ชิ้น</td></tr>
                    <tr><td>ตรวจอย่างไร</td><td>(ไม่เขียน)</td><td>เปิด works.html แล้วกดเมนูทุกลิงก์</td></tr>
                    <tr><td>ขนาด</td><td>แก้ 12 ไฟล์ รวม 4 เรื่อง</td><td>1 เรื่อง อ่านจบใน 10 นาที</td></tr>
                </table>
                <h4 class="topic-title" id="topic-7-3">เรื่องที่ 7.3: ตรวจงานเพื่อน</h4>
                <p>อ่านในแท็บ <strong>Files changed</strong> และ<strong>เปิดเว็บจริง</strong>ด้วย เพราะบางอย่างดูจากข้อความไม่ออก นำกิ่งของเพื่อนมาลองในเครื่องได้:</p>
<div class="code-window" data-run-git data-setup="github-new https://github.com/ton-it/team-web.git
git config --global user.name &quot;ต้น&quot;
git init
echo &quot;&lt;a href=index.html&gt;หน้าแรก&lt;/a&gt;&quot; &gt; index.html
echo &quot;&lt;h1&gt;แผนกไอที&lt;/h1&gt;&quot; &gt;&gt; index.html
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าแรก&quot;
git remote add origin https://github.com/ton-it/team-web.git
git push -u origin main
cd ~
git clone https://github.com/ton-it/team-web.git mind
cd ~/mind
git config user.name &quot;มายด์&quot;
git switch -c feature/works
echo &quot;&lt;h1&gt;ผลงานนักเรียน&lt;/h1&gt;&quot; &gt; works.html
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าผลงาน&quot;
git push -u origin feature/works
cd ~/team-web">
    <div class="code-header">
        <span class="code-lang">นำงานเพื่อนมาลองในเครื่อง</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># เครื่องของต้น ซึ่งเป็นคนตรวจ
git fetch
git diff main...origin/feature/works

# เปิดดูของจริง แล้วกลับกิ่งเดิม
git switch feature/works
ls
git switch main
ls</pre>
</div>
                <p><strong>สิ่งที่ควรตรวจ:</strong> ทำตรงกับที่บอกไว้ไหม · ลิงก์และรูปใช้ได้ไหม · สะกดถูกไหม · มีรหัสผ่านหรือข้อมูลส่วนตัวหลุดมาไหม · มีไฟล์ที่ไม่เกี่ยวข้องไหม</p>
                <p>ลองเป็นคนตรวจ PR นี้ <strong>คลิกบรรทัดที่ควรให้ความเห็น</strong>:</p>
                <div id="review-practice"></div>
                <script src="assets/js/review-practice.js"></script>
                <p><strong>เขียนความเห็นที่เพื่อนนำไปแก้ได้:</strong> บอกว่าเห็นอะไร เพราะอะไรจึงเป็นปัญหา และเสนอทางแก้</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="32%">ควรเลี่ยง</th><th>ควรเขียน</th></tr>
                    <tr><td>มั่วมาก ทำใหม่</td><td>เมนูกดแล้วไม่พบหน้า เพราะไฟล์จริงชื่อ courses.html (มี s)</td></tr>
                    <tr><td>ไม่สวย</td><td>ตัวหนังสือสีอ่อนอ่านยากบนพื้นขาว ลองใช้สีเข้มแบบหน้าแรกไหม</td></tr>
                    <tr><td>ทำไมทำแบบนี้</td><td>ตรงนี้ตั้งใจให้เปิดแท็บใหม่ใช่ไหม ถ้าใช่ก็โอเคเลย</td></tr>
                    <tr><td>(Approve โดยไม่อ่าน)</td><td>ลองกดครบทุกลิงก์แล้ว ใช้ได้ดี ชอบที่แยกผลงานตามปี</td></tr>
                </table>
                <p>เมื่ออ่านครบให้กด <strong>Submit review</strong> แล้วเลือกผล: <strong>Comment</strong> ให้ความเห็นเฉย ๆ · <strong>Request changes</strong> ต้องแก้ก่อนรวม · <strong>Approve</strong> พร้อมรวม ถ้าติดแค่เรื่องเล็กให้ Approve พร้อมข้อเสนอได้</p>
                <div class="error-alert-box"><span class="error-title">💡 เมื่อเป็นฝ่ายถูกตรวจ</span> ความเห็นพูดถึงงาน ไม่ได้ตัดสินตัวเรา ตอบทุกข้อว่าแก้แล้ว หรือไม่แก้เพราะอะไร ถ้าไม่เข้าใจให้ถามหรือเดินไปคุยกัน</div>
                <h4 class="topic-title" id="topic-7-4">เรื่องที่ 7.4: รวมงานและเก็บกวาด</h4>
                <p>เมื่อได้รับ Approve ให้กด <strong>Merge pull request</strong> แล้ว <strong>Delete branch</strong> ในเว็บ ในกล่องนี้ใช้คำสั่งจำลอง <code class="inline-code">github-merge</code> แทนปุ่มทั้งสอง (<strong>ไม่มีใน Git จริง</strong>) จากนั้นปรับเครื่องเราให้ตรงกัน:</p>
<div class="code-window" data-run-git data-setup="github-new https://github.com/ton-it/team-web.git
git config --global user.name &quot;ต้น&quot;
git init
echo &quot;&lt;a href=index.html&gt;หน้าแรก&lt;/a&gt;&quot; &gt; index.html
echo &quot;&lt;h1&gt;แผนกไอที&lt;/h1&gt;&quot; &gt;&gt; index.html
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าแรก&quot;
git remote add origin https://github.com/ton-it/team-web.git
git push -u origin main
cd ~
git clone https://github.com/ton-it/team-web.git mind
cd ~/mind
git config user.name &quot;มายด์&quot;
git switch -c feature/works
echo &quot;&lt;h1&gt;ผลงานนักเรียน&lt;/h1&gt;&quot; &gt; works.html
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าผลงาน&quot;
git push -u origin feature/works">
    <div class="code-header">
        <span class="code-lang">หลังกด Merge</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># แทนการกดปุ่มในเว็บ GitHub
github-merge feature/works "เพิ่มหน้าผลงานนักเรียน" --delete

# เครื่องเรายังไม่รู้เรื่อง ต้องรับงานลงมา
git switch main
git pull
git log --oneline --graph

# ลบกิ่งที่เสร็จแล้ว ทั้งชื่อที่จำจาก GitHub และในเครื่อง
git fetch --prune
git branch -d feature/works
git branch -a</pre>
</div>
                <h4 class="topic-title" id="topic-7-5">เรื่องที่ 7.5: เมื่อ PR มี Conflict</h4>
                <p>ถ้ามี PR อื่นรวมไปก่อนและแก้จุดเดียวกัน GitHub จะขึ้น <strong>This branch has conflicts that must be resolved</strong> และไม่ให้กด Merge วิธีแก้คือนำ <code class="inline-code">main</code> ล่าสุดมารวม<strong>ในกิ่งของเรา</strong>:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit07-conflict.svg" alt="ก่อนแก้ main และ feature/works แก้บรรทัดเดียวกัน หลังแก้ นำ main มารวมในกิ่งของเรา แก้ Conflict แล้ว PR จึงรวมได้" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 7.2:</strong> แก้ Conflict ในกิ่งของเราก่อนรวม
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
<div class="code-window" data-run-git data-setup="github-new https://github.com/ton-it/team-web.git
git config --global user.name &quot;ต้น&quot;
git init
echo &quot;&lt;a href=index.html&gt;หน้าแรก&lt;/a&gt;&quot; &gt; index.html
echo &quot;&lt;h1&gt;แผนกไอที&lt;/h1&gt;&quot; &gt;&gt; index.html
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าแรก&quot;
git remote add origin https://github.com/ton-it/team-web.git
git push -u origin main
cd ~
git clone https://github.com/ton-it/team-web.git mind
cd ~/mind
git config user.name &quot;มายด์&quot;
git switch -c feature/works
echo &quot;&lt;a href=index.html&gt;หน้าแรก&lt;/a&gt;&quot; &gt; index.html
echo &quot;&lt;a href=works.html&gt;ผลงาน&lt;/a&gt;&quot; &gt;&gt; index.html
echo &quot;&lt;h1&gt;แผนกไอที&lt;/h1&gt;&quot; &gt;&gt; index.html
git commit -am &quot;เพิ่มเมนูผลงาน&quot;
git push -u origin feature/works
cd ~/team-web
git switch -c feature/contact
echo &quot;&lt;a href=index.html&gt;หน้าแรก&lt;/a&gt;&quot; &gt; index.html
echo &quot;&lt;a href=contact.html&gt;ติดต่อ&lt;/a&gt;&quot; &gt;&gt; index.html
echo &quot;&lt;h1&gt;แผนกไอที&lt;/h1&gt;&quot; &gt;&gt; index.html
git commit -am &quot;เพิ่มเมนูติดต่อ&quot;
git push -u origin feature/contact
github-merge feature/contact &quot;เพิ่มเมนูติดต่อ&quot; --delete
cd ~/mind">
    <div class="code-header">
        <span class="code-lang">แก้ Conflict ใน PR</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># PR เมนูติดต่อของต้นรวมไปแล้ว ส่วนของมายด์รวมไม่ได้
github-merge feature/works "เพิ่มเมนูผลงาน" --delete

# นำ main ล่าสุดมารวมในกิ่งของเรา
git fetch
git merge --no-edit origin/main
cat index.html

# เก็บทั้งสองเมนู
echo "&lt;a href=index.html&gt;หน้าแรก&lt;/a&gt;" &gt; index.html
echo "&lt;a href=contact.html&gt;ติดต่อ&lt;/a&gt;" &gt;&gt; index.html
echo "&lt;a href=works.html&gt;ผลงาน&lt;/a&gt;" &gt;&gt; index.html
echo "&lt;h1&gt;แผนกไอที&lt;/h1&gt;" &gt;&gt; index.html
git add index.html
git commit --no-edit
git push

# กด Merge ได้แล้ว
github-merge feature/works "เพิ่มเมนูผลงาน" --delete</pre>
</div>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://docs.github.com/en/pull-requests/reference/pull-requests" target="_blank" rel="noopener">GitHub: Pull requests</a> · <a href="https://docs.github.com/en/pull-requests/how-tos/review-pull-requests/reviewing-proposed-changes-in-a-pull-request" target="_blank" rel="noopener">GitHub: Reviewing proposed changes</a> · <a href="https://docs.github.com/en/repositories/configuring-branches-and-merges-in-your-repository/managing-rulesets/creating-rulesets-for-a-repository" target="_blank" rel="noopener">GitHub: Rulesets</a></div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน</h3>
                <p>ทำกับทีมเดิมและ Repository ของทีมจากหน่วยที่ 6 ขั้นที่ 1–5 ใช้สัปดาห์ที่ 9 และขั้นที่ 6–9 ใช้สัปดาห์ที่ 10</p>
                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>เริ่มคาบบนเครื่องที่ใช้ร่วมกัน (สัปดาห์ที่ 9, 10 นาที)</strong>
                        <p>นำบัญชีของคนก่อนหน้าออกจาก Git และเบราว์เซอร์ตาม<a href="unit06.php#workshop">หน่วยที่ 6 ขั้นที่ 1</a> แล้วรับงานของทีม (เปลี่ยนที่อยู่และชื่อเล่น):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git credential-manager github list
cd ~\Documents
git clone https://github.com/ton-it/team-web.git team-mind
cd team-mind
git config user.name "มายด์"
git config user.email "อีเมล noreply ของฉัน"
git config pull.rebase false</pre>
</div>
                        <p>ชุดคำสั่งนี้ใช้<strong>ทุกครั้งที่เริ่มคาบ</strong>ต่อจากนี้</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>ป้องกัน main และเปิด PR แรกด้วยกัน (35 นาที)</strong>
                        <p><strong>หัวหน้าทีม</strong> ตั้งกฎในหน้า Repository โดยทุกคนดูจอเดียวกัน:</p>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>Settings</strong> → <strong>Rulesets</strong> → <strong>New ruleset</strong> → <strong>New branch ruleset</strong></li>
                            <li>Ruleset name: <code class="inline-code">protect-main</code> และเปลี่ยน Enforcement status เป็น <strong>Active</strong></li>
                            <li>Target branches → <strong>Add a target</strong> → <strong>Include default branch</strong></li>
                            <li>ติ๊ก <strong>Require a pull request before merging</strong> แล้วตั้ง Required approvals เป็น <strong>1</strong></li>
                            <li>คง <strong>Block force pushes</strong> ไว้ แล้วกด <strong>Create</strong></li>
                        </ol>
                        <p>ทดสอบว่ากฎทำงาน หัวหน้าเพิ่มหัวข้อ “วิธีทำงานของทีม” ใน <code class="inline-code">README.md</code> แล้วลองส่งเข้า <code class="inline-code">main</code> ตรง ๆ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git commit -am "เพิ่มวิธีทำงานของทีม"
git push</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (บางส่วน)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>remote: error: GH013: Repository rule violations found for refs/heads/main.
remote: - Changes must be made through a pull request.</pre>
</div>
                        <p>ถูกปฏิเสธตามที่ต้องการ เราจึงย้าย commit นี้ไปกิ่งใหม่ และคืน <code class="inline-code">main</code> ให้ตรงกับ GitHub:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch -c docs/workflow
git branch -f main origin/main
git push -u origin docs/workflow</pre>
</div>
                        <p>เปิด PR จากกิ่งนี้ <strong>ให้ทุกคนช่วยกันอ่าน</strong> สมาชิก 1 คนกด Approve แล้วหัวหน้ากด Merge และ Delete branch</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>push เข้า <code class="inline-code">main</code> สำเร็จ</strong> — กฎยังเป็น Disabled หรือไม่ได้เลือก Target branches</li>
                                <li><strong>กด Approve ของตัวเองไม่ได้</strong> — ปกติ ผู้เปิด PR อนุมัติงานตัวเองไม่ได้</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>เปิด PR ของตัวเอง (40 นาที)</strong>
                        <p>ทีมเลือกงาน<strong>คนละหน้า</strong> เช่น ผลงาน (<code class="inline-code">works.html</code>) ติดต่อ (<code class="inline-code">contact.html</code>) ตารางเรียน (<code class="inline-code">schedule.html</code>) คำถามที่พบบ่อย (<code class="inline-code">faq.html</code>) <strong>รอบนี้ยังไม่แก้เมนูในหน้าอื่น</strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch main
git pull
git switch -c feature/works
# สร้าง works.html แล้วเปิดดูในเบราว์เซอร์
git add works.html
git status
git commit -m "เพิ่มหน้าผลงานนักเรียน"
git push -u origin feature/works</pre>
</div>
                        <p>ในเว็บกด <strong>Compare &amp; pull request</strong> ตรวจว่า base เป็น <code class="inline-code">main</code> แล้วเขียนคำอธิบายตามแบบนี้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">คำอธิบาย PR</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>## ทำอะไร
เพิ่มหน้าผลงานนักเรียน 3 ชิ้น

## วิธีตรวจ
1. เปิด works.html
2. กดเมนูทุกลิงก์

## ยังไม่ได้ทำ
ลิงก์จากเมนูของหน้าอื่น</pre>
</div>
                        <p>ที่ช่อง <strong>Reviewers</strong> เลือกเพื่อนคนถัดไปทางขวา เพื่อให้ทุกคนได้ตรวจคนละ 1 งาน</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ไม่เห็นปุ่ม Compare &amp; pull request</strong> — ไปที่แท็บ Pull requests → New pull request แล้วเลือกกิ่งเอง</li>
                                <li><strong>ใน PR มีไฟล์ที่ไม่เกี่ยว</strong> — แยกกิ่งจากกิ่งอื่นที่ไม่ใช่ <code class="inline-code">main</code> ล่าสุด ให้แจ้งครู</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>ตรวจงานเพื่อน (25 นาที)</strong>
                        <p>นำกิ่งเพื่อนมาเปิดดูจริงก่อน (เปลี่ยนชื่อกิ่ง):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git fetch
git switch feature/contact
# เปิดหน้าใหม่ในเบราว์เซอร์ แล้วกดทุกลิงก์
git switch main</pre>
</div>
                        <p>จากนั้นที่ PR → <strong>Files changed</strong> วางเมาส์ที่บรรทัด กดปุ่มความเห็นสีฟ้า แล้วเลือก <strong>Start a review</strong> เขียนให้ครบ:</p>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li>สิ่งที่ทำได้ดี 1 ข้อ</li>
                            <li>สิ่งที่ควรแก้หรือคำถามอย่างน้อย 1 ข้อ ระบุบรรทัดและเสนอทางแก้</li>
                            <li>กด <strong>Submit review</strong> แล้วเลือก Request changes หรือ Approve ให้ตรงกับที่พบ</li>
                        </ul>
                        <p>ถ้าหาจุดแก้ไม่พบจริง ๆ ให้เขียนว่าตรวจอะไรไปแล้วบ้าง <strong>ห้าม Approve โดยไม่เปิดดู</strong></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>ออกจากระบบ (10 นาที)</strong>
                        <p>ตรวจว่า push ครบ แล้วนำบัญชีออก และ Sign out จากเบราว์เซอร์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git status
git credential-manager github logout ชื่อผู้ใช้ของฉัน
git credential-manager github list</pre>
</div>
                        <p>PR และความเห็นอยู่บน GitHub สัปดาห์หน้าทำต่อจากเครื่องใดก็ได้</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>แก้ตามความเห็นและรวมงาน (สัปดาห์ที่ 10, 35 นาที)</strong>
                        <p>เริ่มคาบด้วยชุดคำสั่งในขั้นที่ 1 แล้วกลับไปกิ่งเดิม Git จะดึงกิ่งจาก GitHub มาให้เอง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch feature/works
# แก้ตามความเห็น แล้วเปิดดูอีกครั้ง
git commit -am "แก้ลิงก์ในหน้าผลงานตามความเห็น"
git push</pre>
</div>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>ตอบทุกความเห็นใน PR แล้วกด <strong>Resolve conversation</strong> เมื่อจบเรื่อง</li>
                            <li>ขอให้คนตรวจดูอีกรอบ (ปุ่มลูกศรวนข้างชื่อในช่อง Reviewers)</li>
                            <li>คนตรวจกด <strong>Approve</strong></li>
                            <li>เจ้าของงานกด <strong>Merge pull request</strong> → <strong>Confirm merge</strong> → <strong>Delete branch</strong></li>
                        </ol>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>ปรับเครื่องให้ตรงกัน (15 นาที)</strong>
                        <p>รอให้ทุก PR ของทีมรวมครบ แล้วทุกคน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch main
git pull
git fetch --prune
git branch -d feature/works
git log --oneline --graph -10</pre>
</div>
                        <p>ต้องเห็นหน้าของทุกคนในโฟลเดอร์ และ <code class="inline-code">Merge pull request #...</code> ของทุกคนในประวัติ</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>PR ที่มี Conflict (45 นาที)</strong>
                        <p>หน้าใหม่ยังไม่มีในเมนู ทุกคนแยกกิ่งจาก <code class="inline-code">main</code> <strong>พร้อมกัน</strong> แล้วเพิ่มลิงก์หน้าของตนเป็นรายการสุดท้ายของเมนูใน <code class="inline-code">index.html</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch -c feature/menu-works
# เพิ่มลิงก์ใน &lt;nav&gt; ของ index.html
git commit -am "เพิ่มเมนูผลงาน"
git push -u origin feature/menu-works</pre>
</div>
                        <p>เปิด PR ครบทุกคน ตรวจและรวม<strong>ทีละ PR</strong> คนแรกจะรวมได้ คนต่อไปจะพบ Conflict ให้แก้ในกิ่งของตัวเอง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git fetch
git merge --no-edit origin/main
# แก้ index.html ใน VS Code ให้มีเมนูครบทุกลิงก์
git diff --check
git add index.html
git commit --no-edit
git push</pre>
</div>
                        <p>กลับไปหน้า PR ปุ่ม Merge จะใช้ได้ ให้เพื่อนตรวจว่าเมนูครบก่อน Approve</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>แก้แล้วยังขึ้น Conflict อีก</strong> — มี PR อื่นรวมแซงไป ทำคำสั่งชุดเดิมซ้ำ</li>
                                <li><strong>เมนูของเพื่อนหายหลังรวม</strong> — เลือกข้างเดียวตอนแก้ ให้เปิด PR ใหม่เพื่อเติมกลับ</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 9</div>
                    <div class="step-detail">
                        <strong>สรุปบทเรียนและออกจากระบบ (25 นาที)</strong>
                        <p>ทุกคน <code class="inline-code">git switch main</code> แล้ว <code class="inline-code">git pull</code> เปิดเว็บและกดเมนูให้ครบ จากนั้นคุยกันในทีม 10 นาที:</p>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>ความเห็นใดช่วยให้งานดีขึ้นมากที่สุด</li>
                            <li>PR ใดตรวจยาก เพราะอะไร</li>
                            <li>จะเพิ่มข้อตกลงใดใน README หัวข้อ “วิธีทำงานของทีม”</li>
                        </ol>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git status
git credential-manager github logout ชื่อผู้ใช้ของฉัน
git credential-manager github list</pre>
</div>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ต้องเปิด PR ใหม่ไหม เมื่อเพื่อนขอให้แก้</summary><p style="margin:8px 0 0;">ไม่ต้อง commit ในกิ่งเดิมแล้ว push PR จะอัปเดตเอง</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">Comment กับ Request changes ต่างกันอย่างไร</summary><p style="margin:8px 0 0;">Comment ให้ความเห็นโดยไม่ตัดสิน ส่วน Request changes บอกว่าต้องแก้ก่อนรวม</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมแก้ Conflict ในกิ่งของเรา ไม่แก้ใน <code class="inline-code">main</code></summary><p style="margin:8px 0 0;">เพื่อให้ <code class="inline-code">main</code> ใช้งานได้ตลอด และเพื่อนได้ตรวจผลการแก้ก่อนรวม</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">กด Merge ในเว็บแล้ว ไฟล์ในเครื่องเปลี่ยนเลยไหม</summary><p style="margin:8px 0 0;">ไม่ ต้อง <code class="inline-code">git switch main</code> แล้ว <code class="inline-code">git pull</code></p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ความเห็น “ไม่สวย” ควรปรับอย่างไร</summary><p style="margin:8px 0 0;">บอกจุด เหตุผล และทางแก้ เช่น ตัวหนังสือสีอ่อนอ่านยาก ลองใช้สีเข้มแบบหน้าแรก</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 7: Pull Request ที่ผ่านการตรวจ</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานทีมและรายบุคคล ส่งลิงก์ PR ของตนเองและลิงก์ PR ที่ตนเป็นผู้ตรวจ ก่อนเรียนสัปดาห์ที่ 11:</p>
                <ul style="margin-left: 20px;">
                    <li>แต่ละคนมี PR ที่รวมแล้วอย่างน้อย 2 PR พร้อมคำอธิบาย “ทำอะไร” และ “วิธีตรวจ”</li>
                    <li>แต่ละคนเป็นผู้ตรวจอย่างน้อย 1 PR โดยมีความเห็นที่ระบุบรรทัดและเสนอทางแก้</li>
                    <li>เมนูของ<strong>ทุกหน้า</strong>มีลิงก์ครบ (เปิด PR เพิ่มได้ ให้คนเดียวทำเพื่อไม่ให้ชนกัน)</li>
                    <li><code class="inline-code">main</code> มีกฎป้องกัน และไม่มีการ push ตรงหลังตั้งกฎ</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• PR แบ่งเรื่องชัดเจน และคำอธิบายครบ (1 คะแนน)</li>
                    <li>• ความเห็นตรงจุด สุภาพ และนำไปแก้ได้ (2 คะแนน)</li>
                    <li>• ตอบความเห็นและแก้งานครบก่อนรวม (1 คะแนน)</li>
                    <li>• เว็บใน <code class="inline-code">main</code> ใช้งานได้ เมนูครบ (1 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/git-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/git-runner.js"); ?>"></script>
</body>

</html>
