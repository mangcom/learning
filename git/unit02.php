<?php
$base_dir = "../";
$active_nav = "git";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 2: เริ่มต้นใช้ Git</title>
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
            <h2>หน่วยที่ 2: เริ่มต้นใช้ Git</h2>
            <p>สัปดาห์ที่ 2–3 | เวลาเรียน 6 ชั่วโมง (ทฤษฎี 2 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>Repository</strong> คือโฟลเดอร์งานที่ Git เก็บประวัติให้ ส่วน <strong>commit</strong> คือจุดบันทึกหนึ่งจุด เหมือนการเซฟเกมที่ย้อนกลับได้ทุกด่าน</p>
                    <p>การบันทึกมี 2 จังหวะ: <strong>เลือก</strong>ไฟล์ด้วย <code class="inline-code">git add</code> แล้ว<strong>บันทึก</strong>ด้วย <code class="inline-code">git commit</code></p>
                    <p>เมื่อจบหน่วย ทุกคนจะมีเว็บ 2 หน้าในเครื่องของตนเอง พร้อมประวัติอย่างน้อย 5 จุด</p>
                </div>
            </section>

            <div class="link-course-box">
                🗓️ <strong>แบ่งเวลา 2 สัปดาห์</strong>
                <ul style="margin: 8px 0 0 20px; line-height: 1.8;">
                    <li><strong>สัปดาห์ที่ 2:</strong> เรื่องที่ 2.1–2.4 และปฏิบัติการขั้นที่ 1–3</li>
                    <li><strong>สัปดาห์ที่ 3:</strong> เรื่องที่ 2.5–2.6 และปฏิบัติการขั้นที่ 4–7</li>
                </ul>
            </div>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายความหมายของ Repository และ commit ได้<br>2. บอกหน้าที่ของพื้นที่ทั้ง 3 ส่วนของ Git ได้<br>3. บอกได้ว่าไฟล์ใดไม่ควรเก็บใน Git และเพราะอะไร</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. ตั้งค่า Git และสร้าง Repository ได้<br>2. เลือกไฟล์และบันทึก commit ทีละเรื่องได้<br>3. เขียนไฟล์ <code class="inline-code">.gitignore</code> ได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. เขียนข้อความบันทึกให้เพื่อนอ่านเข้าใจ<br>2. ระวังไม่นำรหัสผ่านและข้อมูลส่วนตัวเข้า Git</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 2</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-2-1">เรื่องที่ 2.1: Repository และ commit</a></li>
                    <li><a href="#topic-2-2">เรื่องที่ 2.2: พื้นที่ 3 ส่วนของ Git</a></li>
                    <li><a href="#topic-2-3">เรื่องที่ 2.3: อ่าน git status ให้เป็น</a></li>
                    <li><a href="#topic-2-4">เรื่องที่ 2.4: บอก Git ว่าเราเป็นใคร</a></li>
                    <li><a href="#topic-2-5">เรื่องที่ 2.5: commit ที่ดีเป็นอย่างไร</a></li>
                    <li><a href="#topic-2-6">เรื่องที่ 2.6: ไฟล์ที่ไม่ควรเก็บ</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: สร้างเว็บแนะนำแผนกพร้อมประวัติ (7 ขั้นตอน)</a></li>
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

                <h4 class="topic-title" id="topic-2-1">เรื่องที่ 2.1: Repository และ commit</h4>
                <p><strong>Repository</strong> (เรียกสั้น ๆ ว่า repo) คือโฟลเดอร์งานธรรมดาที่สั่ง <code class="inline-code">git init</code> แล้ว Git จะสร้างโฟลเดอร์ซ่อนชื่อ <code class="inline-code">.git</code> ไว้เก็บประวัติทั้งหมด</p>
                <p><strong>commit</strong> คือการบันทึก 1 จุด เก็บว่าไฟล์ทั้งหมดเป็นอย่างไร ใครบันทึก เมื่อไร และเพราะอะไร ทุก commit มีรหัสไม่ซ้ำกัน เช่น <code class="inline-code">ccdeeb1</code>:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit02-commit-chain.svg" alt="commit สามจุดเรียงต่อกัน แต่ละจุดมีรหัส ผู้บันทึก เวลา และไฟล์ทั้งหมด มีลูกศรชี้กลับไปยังจุดก่อนหน้า" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 2.1:</strong> ประวัติของ Repository
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <div class="error-alert-box"><span class="error-title">⚠️ ระวัง</span> ถ้าลบโฟลเดอร์ <code class="inline-code">.git</code> ไฟล์งานยังอยู่ แต่<strong>ประวัติทั้งหมดจะหายไป</strong> เวลาย้ายงานต้องคัดลอกทั้งโฟลเดอร์</div>
                <h4 class="topic-title" id="topic-2-2">เรื่องที่ 2.2: พื้นที่ 3 ส่วนของ Git</h4>
                <p>ไฟล์ต้องผ่าน 3 พื้นที่ก่อนจะถูกบันทึก เหมือนการส่งพัสดุ: วางของบนโต๊ะ เลือกใส่กล่อง แล้วปิดกล่องส่ง:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit02-three-areas.svg" alt="ไฟล์เดินทางจากโฟลเดอร์ทำงาน ไปพื้นที่เตรียมบันทึกด้วย git add แล้วไปคลังประวัติด้วย git commit ส่วน note.txt ไม่ถูกเลือก" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 2.2:</strong> git add เลือกไฟล์ และ git commit บันทึก
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>กดรันแล้วดู <strong>กล่อง 3 ช่อง</strong> ใต้ Terminal:</p>
<div class="code-window" data-run-git>
    <div class="code-header">
        <span class="code-lang">บันทึกงานครั้งแรก</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># สร้าง Repository และไฟล์แรก
git init
echo "&lt;h1&gt;เว็บของฉัน&lt;/h1&gt;" &gt; index.html
git status

# เลือกไฟล์ แล้วบันทึก
git add index.html
git commit -m "เพิ่มหน้าแรก"
git status
git log</pre>
</div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> พิมพ์ <code class="inline-code">echo "&lt;p&gt;สวัสดี&lt;/p&gt;" &gt;&gt; index.html</code> แล้ว add และ commit อีกครั้งด้วยตัวเอง ดูว่ากราฟมีจุดที่ 2 หรือไม่</div>
                <h4 class="topic-title" id="topic-2-3">เรื่องที่ 2.3: อ่าน git status ให้เป็น</h4>
                <p>ถ้าไม่แน่ใจว่าต้องทำอะไรต่อ ให้พิมพ์ <code class="inline-code">git status</code> ก่อนเสมอ คำสั่งนี้ไม่เปลี่ยนแปลงอะไร และมักบอกคำสั่งถัดไปให้ด้วย:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="42%">ข้อความ</th><th width="36%">ความหมาย</th><th>ทำอะไรต่อ</th></tr>
                    <tr><td><code class="inline-code">Untracked files</code></td><td>ไฟล์ใหม่ที่ Git ยังไม่ติดตาม</td><td><code class="inline-code">git add</code></td></tr>
                    <tr><td><code class="inline-code">Changes not staged for commit</code></td><td>ไฟล์เดิมถูกแก้ แต่ยังไม่ได้เลือก</td><td><code class="inline-code">git add</code></td></tr>
                    <tr><td><code class="inline-code">Changes to be committed</code></td><td>เลือกแล้ว พร้อมบันทึก</td><td><code class="inline-code">git commit</code></td></tr>
                    <tr><td><code class="inline-code">nothing to commit, working tree clean</code></td><td>บันทึกครบแล้ว</td><td>ทำงานต่อได้เลย</td></tr>
                </table>
                <p>ถ้าแก้ไฟล์<strong>หลัง</strong> <code class="inline-code">git add</code> ไฟล์เดียวจะขึ้นทั้งสองหัวข้อ เพราะ Git จำเนื้อหาตอนที่ add:</p>
<div class="code-window" data-run-git data-setup="git init
echo &quot;&lt;h1&gt;แผนกไอที&lt;/h1&gt;&quot; &gt; index.html
git add .
git commit -m &quot;เพิ่มหน้าแรก&quot;">
    <div class="code-header">
        <span class="code-lang">แก้ไฟล์หลังจาก git add</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>echo "&lt;p&gt;บรรทัดที่ 1&lt;/p&gt;" &gt;&gt; index.html
git add index.html
echo "&lt;p&gt;บรรทัดที่ 2&lt;/p&gt;" &gt;&gt; index.html
git status

# commit นี้มีแค่บรรทัดที่ 1
git commit -m "เพิ่มบรรทัดที่ 1"
git diff</pre>
</div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> ก่อน commit ครั้งต่อไป ใช้ <code class="inline-code">git add index.html</code> แล้วดูด้วย <code class="inline-code">git diff --staged</code> ว่ากำลังจะบันทึกอะไร</div>
                <h4 class="topic-title" id="topic-2-4">เรื่องที่ 2.4: บอก Git ว่าเราเป็นใคร</h4>
                <p>ทุก commit ต้องมีชื่อและอีเมล ถ้ายังไม่ได้ตั้ง Git จะไม่ยอมบันทึกและถามว่า <code class="inline-code">Please tell me who you are</code> วิธีตั้งมี 2 แบบ:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="28%">ใช้เครื่องแบบไหน</th><th width="40%">คำสั่ง</th><th>ผล</th></tr>
                    <tr><td><strong>เครื่องที่ใช้ร่วมกันในห้องเรียน</strong></td><td><code class="inline-code">git config user.name "ต้น"</code></td><td>มีผลเฉพาะ Repository นี้ คนถัดไปไม่ได้ใช้ชื่อเรา</td></tr>
                    <tr><td><strong>เครื่องส่วนตัว</strong></td><td><code class="inline-code">git config --global user.name "ต้น"</code></td><td>มีผลกับทุกงานในเครื่อง ตั้งครั้งเดียว</td></tr>
                </table>
                <p>อีเมลใน commit จะ<strong>ปรากฏต่อสาธารณะ</strong>เมื่อนำงานขึ้น GitHub และแก้ย้อนหลังยาก ตอนนี้ให้ใช้ <code class="inline-code">ชื่อเล่นภาษาอังกฤษ@example.com</code> ไปก่อน หน่วยที่ 6 จะเปลี่ยนเป็นอีเมลแบบซ่อนที่ GitHub ให้มา</p>
                <h4 class="topic-title" id="topic-2-5">เรื่องที่ 2.5: commit ที่ดีเป็นอย่างไร</h4>
                <p>หลักง่าย ๆ คือ <strong>1 commit ต่อ 1 เรื่อง</strong> และข้อความต้องตอบได้ว่า “commit นี้ทำอะไร” โดยขึ้นต้นด้วยคำกริยา:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="50%">❌ อ่านแล้วไม่รู้ว่าทำอะไร</th><th>✅ อ่านแล้วเข้าใจทันที</th></tr>
                    <tr><td><code class="inline-code">แก้</code></td><td><code class="inline-code">แก้เบอร์โทรในหน้าติดต่อ</code></td></tr>
                    <tr><td><code class="inline-code">งานวันจันทร์</code></td><td><code class="inline-code">เพิ่มหน้าวิชาที่เรียน</code></td></tr>
                    <tr><td><code class="inline-code">final ส่งครู</code></td><td><code class="inline-code">เปลี่ยนสีหัวข้อให้อ่านง่ายขึ้น</code></td></tr>
                    <tr><td><code class="inline-code">เพิ่มหน้า แก้สี ลบรูป และอื่น ๆ</code></td><td>แยกเป็น 3 commit</td></tr>
                </table>
                <p>แก้หลายเรื่องไปแล้วก็แยกได้ เพราะ <code class="inline-code">git add</code> เลือกทีละไฟล์:</p>
<div class="code-window" data-run-git data-setup="git init
echo &quot;&lt;h1&gt;แผนกไอที&lt;/h1&gt;&quot; &gt; index.html
echo &quot;&lt;h1&gt;โทร 02-000-0000&lt;/h1&gt;&quot; &gt; contact.html
git add .
git commit -m &quot;เพิ่มหน้าแรกและหน้าติดต่อ&quot;">
    <div class="code-header">
        <span class="code-lang">แก้ 2 เรื่อง แยกเป็น 2 commit</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># แก้ไปแล้ว 2 เรื่อง
echo "&lt;h1&gt;โทร 02-111-1111&lt;/h1&gt;" &gt; contact.html
echo "h1 { color: navy; }" &gt; style.css
git status -s

# เรื่องที่ 1
git add contact.html
git commit -m "แก้เบอร์โทรในหน้าติดต่อ"

# เรื่องที่ 2
git add style.css
git commit -m "เพิ่มไฟล์ตกแต่งหัวข้อ"
git log --oneline</pre>
</div>
                <p><code class="inline-code">git status -s</code> แสดงแบบย่อ: <code class="inline-code"> M</code> คือแก้แล้วยังไม่เลือก, <code class="inline-code">M </code> คือเลือกแล้ว และ <code class="inline-code">??</code> คือไฟล์ใหม่</p>
                <h4 class="topic-title" id="topic-2-6">เรื่องที่ 2.6: ไฟล์ที่ไม่ควรเก็บ</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="45%">ไฟล์</th><th>เหตุผล</th></tr>
                    <tr><td>รหัสผ่านและกุญแจต่าง ๆ</td><td>ใครเปิดประวัติได้ก็เห็น แม้ลบไฟล์ไปแล้ว</td></tr>
                    <tr><td>ข้อมูลส่วนตัว เช่น รายชื่อพร้อมเบอร์โทรนักเรียน</td><td>ผิดต่อความเป็นส่วนตัวของเจ้าของข้อมูล</td></tr>
                    <tr><td>ไฟล์ชั่วคราวและไฟล์ที่ระบบสร้างเอง</td><td>ทำให้ประวัติรก และไม่มีใครใช้</td></tr>
                    <tr><td>วิดีโอหรือไฟล์ขนาดใหญ่</td><td>Repository โตเร็วและช้าลง GitHub ไม่รับไฟล์เกิน 100 MB</td></tr>
                </table>
                <p>เขียนชื่อไฟล์เหล่านี้ใน <code class="inline-code">.gitignore</code> แล้ว Git จะมองข้าม:</p>
<div class="code-window" data-run-git data-setup="git init
echo &quot;&lt;h1&gt;แผนกไอที&lt;/h1&gt;&quot; &gt; index.html
git add .
git commit -m &quot;เพิ่มหน้าแรก&quot;">
    <div class="code-header">
        <span class="code-lang">ทำไฟล์ .gitignore</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>echo "admin / 1234" &gt; passwords.txt
echo "ของเก่า" &gt; index.html.bak
git status -s

# บอก Git ว่าไม่ต้องสนใจ
echo "passwords.txt" &gt; .gitignore
echo "*.bak" &gt;&gt; .gitignore
git status -s
git add .
git commit -m "เพิ่มรายการไฟล์ที่ไม่เก็บ"

# ไฟล์ยังอยู่ในเครื่อง แต่ไม่อยู่ใน Git
ls
git show --stat</pre>
</div>
                <div class="error-alert-box"><span class="error-title">⚠️ .gitignore ใช้กับไฟล์ที่ยังไม่เคย commit เท่านั้น</span>
                    <ul style="margin: 10px 0 0 20px;">
                        <li>ถ้าบันทึกไปแล้ว ใช้ <code class="inline-code">git rm --cached ชื่อไฟล์</code> แล้ว commit เพื่อให้ Git เลิกติดตาม ไฟล์ในเครื่องไม่หาย</li>
                        <li>แต่<strong>ประวัติเก่ายังมีไฟล์นั้นอยู่</strong> ถ้าเป็นรหัสผ่าน ต้องเปลี่ยนรหัสผ่านทันที</li>
                    </ul>
                </div>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://git-scm.com/book/en/v2/Git-Basics-Recording-Changes-to-the-Repository" target="_blank" rel="noopener">Git: Recording Changes</a> · <a href="https://git-scm.com/docs/gitignore" target="_blank" rel="noopener">คู่มือ gitignore</a></div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน</h3>
                <p>รอบนี้<strong>ทุกคนทำเว็บของตัวเอง</strong>ในเครื่อง เพื่อฝึกให้คล่อง หน่วยที่ 6 ทีมจะเลือกหนึ่งชุดเป็นงานกลางแล้วนำหน้าของแต่ละคนมารวมกัน เมื่อจบจะได้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">โครงสร้างไฟล์</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>team-web/
├── .git/          ← ประวัติ (ซ่อนอยู่ ห้ามลบ)
├── .gitignore     ← รายการไฟล์ที่ไม่เก็บ
├── README.md      ← คำอธิบายโครงงาน
├── index.html     ← หน้าแรก
├── courses.html   ← หน้าวิชาที่เรียน
└── style.css      ← ไฟล์ตกแต่ง</pre>
</div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>ติดตั้งและตั้งค่า Git (สัปดาห์ที่ 2, 30 นาที)</strong>
                        <p>ถ้าพิมพ์ <code class="inline-code">git --version</code> แล้วไม่พบคำสั่ง ให้ดาวน์โหลดจาก <a href="https://git-scm.com/downloads/win" target="_blank" rel="noopener">git-scm.com</a> ตอนติดตั้งเลือกค่าเดิมทุกหน้า ยกเว้น 2 หน้านี้:</p>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>Choosing the default editor</strong> → เลือก Visual Studio Code</li>
                            <li><strong>Adjusting the name of the initial branch</strong> → เลือก Override และใช้ชื่อ <code class="inline-code">main</code></li>
                        </ul>
                        <p>จากนั้นเปิด PowerShell ใหม่ แล้วสั่งครั้งเดียวต่อเครื่อง (ทำซ้ำได้ ไม่มีผลเสีย):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git config --global init.defaultBranch main
git config --global core.editor "code --wait"</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>สร้าง Repository (15 นาที)</strong>
                        <p>สร้างโฟลเดอร์ในเครื่อง <strong>ไม่ใช่ในแฟลชไดรฟ์</strong> แล้วเปิดด้วย VS Code:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ~\Documents
mkdir team-web
cd team-web
git init
code .</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Initialized empty Git repository in C:/Users/.../Documents/team-web/.git/</pre>
</div>
                        <p>ใน VS Code กดเมนู <strong>Terminal → New Terminal</strong> จะได้ PowerShell ในโฟลเดอร์งานพอดี ตั้งชื่อของเราสำหรับงานนี้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git config user.name "ต้น"
git config user.email "ton@example.com"
git config user.name</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">Author identity unknown</code></strong> ตอน commit — ยังไม่ได้ตั้งชื่อหรืออีเมล</li>
                                <li><strong><code class="inline-code">not a git repository</code></strong> — อยู่ผิดโฟลเดอร์ ให้ <code class="inline-code">cd</code> เข้า <code class="inline-code">team-web</code> หรือยังไม่ได้ <code class="inline-code">git init</code></li>
                                <li>เผลอสั่ง <code class="inline-code">git init</code> ผิดโฟลเดอร์ เช่น ใน Documents — แจ้งครูก่อนลบโฟลเดอร์ <code class="inline-code">.git</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>บันทึกหน้าแรก (60 นาที)</strong>
                        <p>สร้างไฟล์ <code class="inline-code">index.html</code> แก้ชื่อแผนกและข้อความให้ตรงกับแผนกของเรา แล้วบันทึกไฟล์ (Ctrl+S):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">index.html</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>&lt;!DOCTYPE html&gt;
&lt;html lang="th"&gt;
&lt;head&gt;
  &lt;meta charset="utf-8"&gt;
  &lt;meta name="viewport" content="width=device-width, initial-scale=1"&gt;
  &lt;title&gt;แผนกเทคโนโลยีสารสนเทศ&lt;/title&gt;
&lt;/head&gt;
&lt;body&gt;
  &lt;h1&gt;แผนกเทคโนโลยีสารสนเทศ&lt;/h1&gt;
  &lt;p&gt;เรียนเขียนเว็บ ดูแลเครือข่าย และสร้างแอปพลิเคชัน&lt;/p&gt;
&lt;/body&gt;
&lt;/html&gt;</pre>
</div>
                        <p>ดับเบิลคลิกไฟล์เพื่อดูในเบราว์เซอร์ก่อน ถ้าถูกต้องแล้วจึงบันทึกลง Git:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git status
git add index.html
git status
git commit -m "เพิ่มหน้าแรก"
git status</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (2 คำสั่งสุดท้าย)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>[main (root-commit) ccdeeb1] เพิ่มหน้าแรก
 1 file changed, 12 insertions(+)
 create mode 100644 index.html

On branch main
nothing to commit, working tree clean</pre>
</div>
                        <p>รหัสของแต่ละคนจะไม่เหมือนกัน เพราะคิดจากเนื้อหา ชื่อ และเวลา ต่อไปสร้าง <code class="inline-code">style.css</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">style.css</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>body {
  max-width: 720px;
  margin: 0 auto;
  padding: 20px;
  font-family: sans-serif;
  line-height: 1.7;
}

h1 {
  color: #1d4ed8;
}

nav a {
  margin-right: 16px;
}</pre>
</div>
                        <p>เพิ่ม 1 บรรทัดนี้ใน <code class="inline-code">index.html</code> ใต้ <code class="inline-code">&lt;title&gt;</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">index.html (เพิ่ม 1 บรรทัด)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>  &lt;link rel="stylesheet" href="style.css"&gt;</pre>
</div>
                        <p>เปิดเบราว์เซอร์ดูอีกครั้ง หัวข้อต้องเป็นสีน้ำเงิน แล้วบันทึก 2 ไฟล์นี้ด้วยกันเพราะเป็นเรื่องเดียวกัน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git diff
git add index.html style.css
git commit -m "เพิ่มไฟล์ตกแต่ง"
git log</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>หน้าจอค้างหลัง <code class="inline-code">git log</code> หรือ <code class="inline-code">git diff</code></strong> — กำลังแสดงผลทีละหน้า กดปุ่ม <code class="inline-code">q</code> เพื่อออก</li>
                                <li><strong>VS Code เปิดไฟล์ <code class="inline-code">COMMIT_EDITMSG</code></strong> — ลืมใส่ <code class="inline-code">-m</code> ให้พิมพ์ข้อความบรรทัดแรก บันทึก แล้วปิดแท็บ</li>
                                <li><strong><code class="inline-code">LF will be replaced by CRLF</code></strong> — เป็นคำเตือนเรื่องรหัสขึ้นบรรทัดใหม่ของ Windows ทำงานต่อได้</li>
                            </ul>
                        </div>
                        <p><strong>ท้ายคาบ ถ้าใช้เครื่องร่วมกัน:</strong> คัดลอกโฟลเดอร์ <code class="inline-code">team-web</code> <strong>ทั้งโฟลเดอร์</strong>ลงแฟลชไดรฟ์ คาบหน้าคัดลอกกลับลง Documents ก่อนเปิดใช้ ถ้าเปิดจากแฟลชไดรฟ์โดยตรงอาจเจอ <code class="inline-code">dubious ownership</code></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>เพิ่มหน้าที่สอง (สัปดาห์ที่ 3, 45 นาที)</strong>
                        <p>สร้าง <code class="inline-code">courses.html</code> แล้วแก้รายชื่อวิชาให้เป็นของแผนกเรา:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">courses.html</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>&lt;!DOCTYPE html&gt;
&lt;html lang="th"&gt;
&lt;head&gt;
  &lt;meta charset="utf-8"&gt;
  &lt;meta name="viewport" content="width=device-width, initial-scale=1"&gt;
  &lt;title&gt;วิชาที่เรียน&lt;/title&gt;
  &lt;link rel="stylesheet" href="style.css"&gt;
&lt;/head&gt;
&lt;body&gt;
  &lt;nav&gt;
    &lt;a href="index.html"&gt;หน้าแรก&lt;/a&gt;
    &lt;a href="courses.html"&gt;วิชาที่เรียน&lt;/a&gt;
  &lt;/nav&gt;
  &lt;h1&gt;วิชาที่เรียน&lt;/h1&gt;
  &lt;ul&gt;
    &lt;li&gt;การเขียนโปรแกรมเบื้องต้น&lt;/li&gt;
    &lt;li&gt;การพัฒนาเว็บไซต์&lt;/li&gt;
    &lt;li&gt;การพัฒนาระบบร่วมกันด้วยแพลตฟอร์ม&lt;/li&gt;
  &lt;/ul&gt;
&lt;/body&gt;
&lt;/html&gt;</pre>
</div>
                        <p>เพิ่มเมนูเดียวกันใน <code class="inline-code">index.html</code> ใต้ <code class="inline-code">&lt;body&gt;</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">index.html (เพิ่มเมนู)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>  &lt;nav&gt;
    &lt;a href="index.html"&gt;หน้าแรก&lt;/a&gt;
    &lt;a href="courses.html"&gt;วิชาที่เรียน&lt;/a&gt;
  &lt;/nav&gt;</pre>
</div>
                        <p>คลิกเมนูไปกลับให้ครบทั้งสองหน้า แล้วตอบก่อนพิมพ์: ควรเป็นกี่ commit?</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git status -s
git add courses.html index.html
git diff --staged
git commit -m "เพิ่มหน้าวิชาที่เรียนและเมนู"</pre>
</div>
                        <p>เป็น 1 commit เพราะหน้าใหม่กับเมนูต้องใช้ด้วยกัน ถ้าแยก จะมีช่วงที่เมนูกดแล้วไม่พบหน้า</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>กันไฟล์ที่ไม่ควรเก็บ (25 นาที)</strong>
                        <p>สร้างไฟล์ทดสอบชื่อ <code class="inline-code">passwords.txt</code> (พิมพ์ข้อความสมมติ <strong>ห้ามใช้รหัสจริง</strong>) และคัดลอก <code class="inline-code">index.html</code> เป็น <code class="inline-code">index.html.bak</code> แล้วดู <code class="inline-code">git status -s</code> จากนั้นสร้าง <code class="inline-code">.gitignore</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.gitignore</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ไฟล์ที่ระบบสร้างเอง
Thumbs.db
.DS_Store

# ไฟล์ชั่วคราวและไฟล์สำรอง
*.tmp
*.bak

# ความลับ ห้ามเก็บใน Git
.env
passwords.txt</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git status -s
git check-ignore -v passwords.txt
git add .gitignore
git commit -m "เพิ่มรายการไฟล์ที่ไม่เก็บ"</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (2 คำสั่งแรก)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>?? .gitignore
.gitignore:11:passwords.txt	passwords.txt</pre>
</div>
                        <p><code class="inline-code">git check-ignore -v</code> บอกว่าไฟล์ถูกมองข้ามเพราะบรรทัดที่เท่าไร ถ้าไม่แสดงอะไรเลย แปลว่ายังไม่ถูกมองข้าม</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ชื่อไฟล์กลายเป็น <code class="inline-code">.gitignore.txt</code></strong> — สร้างด้วย Notepad ให้สร้างใน VS Code แทน</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>เขียน README (20 นาที)</strong>
                        <p><code class="inline-code">README.md</code> คือไฟล์แรกที่คนอื่นจะเปิดอ่าน เขียนด้วย Markdown: <code class="inline-code">#</code> คือหัวข้อ, <code class="inline-code">-</code> คือรายการ กด <strong>Ctrl+Shift+V</strong> ใน VS Code เพื่อดูตัวอย่าง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">README.md</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># เว็บแนะนำแผนกเทคโนโลยีสารสนเทศ

โครงงานวิชาการพัฒนาระบบร่วมกันด้วยแพลตฟอร์ม

## หน้าเว็บ

| ไฟล์ | เนื้อหา |
|---|---|
| index.html | หน้าแรก |
| courses.html | วิชาที่เรียน |

## วิธีเปิดดู

ดับเบิลคลิก `index.html`

## ผู้จัดทำ

- ต้น</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git add README.md
git commit -m "เพิ่มคำอธิบายโครงงาน"
git log --oneline</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>f33cf8e เพิ่มคำอธิบายโครงงาน
7b480cf เพิ่มรายการไฟล์ที่ไม่เก็บ
37baf51 เพิ่มหน้าวิชาที่เรียนและเมนู
e9b7816 เพิ่มไฟล์ตกแต่ง
ccdeeb1 เพิ่มหน้าแรก</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>ตรวจงานคู่ (30 นาที)</strong>
                        <p>สลับที่นั่งกับเพื่อน 1 คน เปิด Terminal ใน VS Code ของเพื่อน แล้วตรวจตามรายการ:</p>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li><code class="inline-code">git status</code> ขึ้นว่า <code class="inline-code">working tree clean</code></li>
                            <li><code class="inline-code">git log --oneline</code> อ่านแล้วเล่าได้ว่าเพื่อนทำอะไรบ้างโดยไม่ต้องถาม</li>
                            <li><code class="inline-code">git show --stat</code> ของ commit ล่าสุดมีไฟล์ตรงกับข้อความ</li>
                            <li><code class="inline-code">git ls-files</code> <strong>ไม่มี</strong> <code class="inline-code">passwords.txt</code> และ <code class="inline-code">index.html.bak</code></li>
                            <li>เปิดเว็บ เมนูกดไปกลับได้</li>
                        </ol>
                        <p>บอกเพื่อน 1 ข้อที่ทำได้ดี และ 1 ข้อที่ควรปรับ แล้วกลับไปแก้งานของตัวเองเป็น commit ใหม่</p>
                        <p>เมื่อจะส่งงาน ให้สร้างไฟล์ ZIP ด้วยคำสั่งนี้ (เปลี่ยนชื่อไฟล์เป็นชื่อเรา) แล้วตรวจว่ามีประวัติติดไปด้วย:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ~\Documents
tar -a -c -f team-web-ton.zip team-web
tar -tf team-web-ton.zip | Select-String "HEAD$"</pre>
</div>
                        <p>ต้องมีบรรทัด <code class="inline-code">team-web/.git/HEAD</code> ในผลลัพธ์ อย่าใช้ <code class="inline-code">Compress-Archive</code> ของ PowerShell เพราะ<strong>ข้ามโฟลเดอร์ซ่อน <code class="inline-code">.git</code></strong> ทำให้ประวัติหาย</p>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;"><code class="inline-code">git add</code> กับ <code class="inline-code">git commit</code> ต่างกันอย่างไร</summary><p style="margin:8px 0 0;"><code class="inline-code">git add</code> เลือกไฟล์ที่จะบันทึก ส่วน <code class="inline-code">git commit</code> บันทึกสิ่งที่เลือกลงประวัติ</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">แก้ไฟล์หลัง <code class="inline-code">git add</code> แล้ว commit ทันที การแก้ครั้งหลังอยู่ใน commit หรือไม่</summary><p style="margin:8px 0 0;">ไม่อยู่ ต้อง <code class="inline-code">git add</code> อีกครั้ง เพราะ Git จำเนื้อหาตอนที่ add</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ใช้เครื่องในห้องเรียน ทำไมไม่ควรใส่ <code class="inline-code">--global</code> ตอนตั้งชื่อ</summary><p style="margin:8px 0 0;">เพราะงานของคนถัดไปที่ใช้เครื่องนี้จะกลายเป็นชื่อเรา</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">เผลอ commit รหัสผ่าน ลบไฟล์แล้ว commit ใหม่ พอหรือไม่</summary><p style="margin:8px 0 0;">ไม่พอ ประวัติเก่ายังมีอยู่ ต้องเปลี่ยนรหัสผ่านทันที</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ไม่รู้ว่าต้องทำอะไรต่อ ควรพิมพ์คำสั่งใด</summary><p style="margin:8px 0 0;"><code class="inline-code">git status</code></p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 2: Repository เว็บแนะนำแผนกของฉัน</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานเดี่ยว ทำต่อจากปฏิบัติการ แล้วส่งไฟล์ ZIP ของโฟลเดอร์ <code class="inline-code">team-web</code> ทั้งโฟลเดอร์ (ต้องมี <code class="inline-code">.git</code>) ก่อนเรียนสัปดาห์ที่ 4:</p>
                <ul style="margin-left: 20px;">
                    <li>เพิ่มหน้า <code class="inline-code">contact.html</code> หรือ <code class="inline-code">works.html</code> พร้อมลิงก์ในเมนูของ<strong>ทุกหน้า</strong></li>
                    <li>มีอย่างน้อย 7 commit แต่ละจุดเป็นเรื่องเดียว และข้อความอ่านเข้าใจ</li>
                    <li><code class="inline-code">.gitignore</code> ทำงานถูกต้อง และไม่มีรหัสผ่านหรือข้อมูลส่วนตัวในประวัติ</li>
                    <li>README มีตารางหน้าเว็บครบทุกหน้า และ <code class="inline-code">git status</code> ไม่มีงานค้าง</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• เว็บเปิดได้ครบ 3 หน้า เมนูไม่มีลิงก์เสีย (1 คะแนน)</li>
                    <li>• มี commit ครบและแยกทีละเรื่อง (2 คะแนน)</li>
                    <li>• ข้อความ commit และ README อ่านเข้าใจ (1 คะแนน)</li>
                    <li>• .gitignore ถูกต้อง ไม่มีไฟล์ต้องห้าม และไม่มีงานค้าง (1 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/git-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/git-runner.js"); ?>"></script>
</body>

</html>
