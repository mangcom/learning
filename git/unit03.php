<?php
$base_dir = "../";
$active_nav = "git";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 3: ประวัติและการย้อนกลับ</title>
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
            <h2>หน่วยที่ 3: ประวัติและการย้อนกลับ</h2>
            <p>สัปดาห์ที่ 4–5 | เวลาเรียน 6 ชั่วโมง (ทฤษฎี 2 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p>ประวัติมีค่าเมื่อ<strong>อ่านเป็น</strong> Git ตอบได้ว่าไฟล์ไหนเปลี่ยน ใครเปลี่ยน เมื่อไร และของเดิมเป็นอย่างไร</p>
                    <p>การย้อนกลับมีหลายแบบ ต้องถามก่อนว่า <strong>งานที่ผิดอยู่ในพื้นที่ใด</strong> แล้วเลือกคำสั่งให้ตรง</p>
                    <p>กฎสำคัญ: สิ่งที่ commit แล้วกู้ได้เกือบทุกอย่าง แต่สิ่งที่<strong>ยังไม่เคย commit</strong> เมื่อทิ้งแล้วกู้ไม่ได้</p>
                </div>
            </section>

            <div class="link-course-box">
                🗓️ <strong>แบ่งเวลา 2 สัปดาห์</strong>
                <ul style="margin: 8px 0 0 20px; line-height: 1.8;">
                    <li><strong>สัปดาห์ที่ 4:</strong> เรื่องที่ 3.1–3.3 และปฏิบัติการขั้นที่ 1–3 กับงานของตัวเอง</li>
                    <li><strong>สัปดาห์ที่ 5:</strong> เรื่องที่ 3.4–3.5 และปฏิบัติการขั้นที่ 4–7 สืบคดีเว็บพัง</li>
                </ul>
            </div>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. บอกคำสั่งที่ใช้ดูประวัติ ความต่าง และผู้แก้ไขได้<br>2. อธิบายความหมายของ <code class="inline-code">HEAD</code> และ <code class="inline-code">HEAD~1</code> ได้<br>3. เลือกวิธีย้อนกลับให้ตรงกับสถานการณ์ได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. ค้นหา commit ที่ทำให้งานผิดพลาดได้<br>2. กู้ไฟล์ที่ถูกลบและย้อน commit ได้<br>3. ติดป้ายรุ่นด้วย Tag ได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. ใช้ประวัติเพื่อแก้ปัญหา ไม่ใช่เพื่อกล่าวโทษเพื่อน<br>2. รอบคอบก่อนใช้คำสั่งที่ทิ้งงาน</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 3</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-3-1">เรื่องที่ 3.1: เปิดดูประวัติ</a></li>
                    <li><a href="#topic-3-2">เรื่องที่ 3.2: ดูว่าอะไรเปลี่ยนไป</a></li>
                    <li><a href="#topic-3-3">เรื่องที่ 3.3: ใครแก้บรรทัดนี้</a></li>
                    <li><a href="#topic-3-4">เรื่องที่ 3.4: ย้อนกลับให้ถูกวิธี</a></li>
                    <li><a href="#topic-3-5">เรื่องที่ 3.5: ติดป้ายรุ่นและกลับไปดูรุ่นเก่า</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: นักสืบ Git กับคดีเว็บพัง (7 ขั้นตอน)</a></li>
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

                <h4 class="topic-title" id="topic-3-1">เรื่องที่ 3.1: เปิดดูประวัติ</h4>
                <p><code class="inline-code">git log</code> แสดง commit จากใหม่ไปเก่า เมื่อมีมากขึ้นให้เลือกดูเฉพาะที่ต้องการ:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="40%">คำสั่ง</th><th>ผล</th></tr>
                    <tr><td><code class="inline-code">git log --oneline</code></td><td>ย่อเหลือบรรทัดละ 1 จุด</td></tr>
                    <tr><td><code class="inline-code">git log -2</code></td><td>2 จุดล่าสุด</td></tr>
                    <tr><td><code class="inline-code">git log --stat</code></td><td>บอกด้วยว่าแต่ละจุดแก้ไฟล์ใดบ้าง</td></tr>
                    <tr><td><code class="inline-code">git log -- contact.html</code></td><td>เฉพาะจุดที่แก้ไฟล์นี้ ใช้กับไฟล์ที่ถูกลบแล้วได้</td></tr>
                    <tr><td><code class="inline-code">git log --author=มายด์</code></td><td>เฉพาะของคนนี้</td></tr>
                    <tr><td><code class="inline-code">git log --grep=ติดต่อ</code></td><td>ค้นจากข้อความ commit</td></tr>
                </table>
<div class="code-window" data-run-git data-setup="git init
git config user.name &quot;ต้น&quot;
echo &quot;&lt;h1&gt;แผนกไอที&lt;/h1&gt;&quot; &gt; index.html
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าแรก&quot;
echo &quot;h1 { color: navy; }&quot; &gt; style.css
git add . &amp;&amp; git commit -m &quot;เพิ่มไฟล์ตกแต่ง&quot;
git config user.name &quot;มายด์&quot;
echo &quot;&lt;p&gt;โทร 02-000-1234&lt;/p&gt;&quot; &gt; contact.html
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าติดต่อ&quot;
git config user.name &quot;ต้น&quot;
echo &quot;&lt;p&gt;ยินดีต้อนรับ&lt;/p&gt;&quot; &gt;&gt; index.html
git commit -am &quot;เพิ่มข้อความต้อนรับ&quot;">
    <div class="code-header">
        <span class="code-lang">ค้นประวัติหลายแบบ</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git log --oneline
git log --stat -2

# งานของมายด์มีอะไรบ้าง
git log --oneline --author=มายด์

# ไฟล์หน้าแรกถูกแก้เมื่อไรบ้าง
git log --oneline -- index.html</pre>
</div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> หา commit ที่มีคำว่า “ตกแต่ง” ด้วย <code class="inline-code">--grep</code> สังเกตว่าข้อความ commit ที่ดีช่วยให้ค้นเจอ</div>
                <h4 class="topic-title" id="topic-3-2">เรื่องที่ 3.2: ดูว่าอะไรเปลี่ยนไป</h4>
                <p>เรียก commit ได้ด้วยรหัส 7 ตัว หรือนับถอยหลังจาก <strong><code class="inline-code">HEAD</code></strong> ซึ่งหมายถึงจุดที่เราอยู่ตอนนี้:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit03-head.svg" alt="commit สี่จุดเรียงกัน จุดล่าสุดคือ HEAD ถอยไปทีละจุดคือ HEAD~1 HEAD~2 และ HEAD~3 ซึ่งมี Tag ชื่อ v0.1" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 3.1:</strong> การเรียกชื่อ commit โดยนับจาก HEAD
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="40%">คำสั่ง</th><th>ตอบคำถาม</th></tr>
                    <tr><td><code class="inline-code">git show รหัส</code></td><td>commit นั้นแก้อะไร</td></tr>
                    <tr><td><code class="inline-code">git diff HEAD~2 HEAD</code></td><td>จาก 2 จุดก่อนถึงตอนนี้ ต่างกันอย่างไร</td></tr>
                    <tr><td><code class="inline-code">git show HEAD~2:index.html</code></td><td>เนื้อหาทั้งไฟล์ของรุ่นนั้น โดยไม่เปลี่ยนไฟล์ในเครื่อง</td></tr>
                </table>
                <p>ใน <code class="inline-code">diff</code> บรรทัดที่ขึ้นต้นด้วย <code class="inline-code">-</code> คือของเดิมที่หายไป <code class="inline-code">+</code> คือของใหม่ และ <code class="inline-code">@@ -1 +1,2 @@</code> บอกตำแหน่งบรรทัด:</p>
<div class="code-window" data-run-git data-setup="git init
git config user.name &quot;ต้น&quot;
echo &quot;&lt;h1&gt;แผนกไอที&lt;/h1&gt;&quot; &gt; index.html
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าแรก&quot;
echo &quot;h1 { color: navy; }&quot; &gt; style.css
git add . &amp;&amp; git commit -m &quot;เพิ่มไฟล์ตกแต่ง&quot;
git config user.name &quot;มายด์&quot;
echo &quot;&lt;p&gt;โทร 02-000-1234&lt;/p&gt;&quot; &gt; contact.html
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าติดต่อ&quot;
git config user.name &quot;ต้น&quot;
echo &quot;&lt;p&gt;ยินดีต้อนรับ&lt;/p&gt;&quot; &gt;&gt; index.html
git commit -am &quot;เพิ่มข้อความต้อนรับ&quot;">
    <div class="code-header">
        <span class="code-lang">เปรียบเทียบแต่ละรุ่น</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git show
git diff HEAD~3 HEAD --stat
git show HEAD~3:index.html
cat index.html</pre>
</div>
                <h4 class="topic-title" id="topic-3-3">เรื่องที่ 3.3: ใครแก้บรรทัดนี้</h4>
                <p><code class="inline-code">git blame ไฟล์</code> บอกผู้แก้ล่าสุดของ<strong>ทุกบรรทัด</strong> เมื่อได้รหัสแล้วใช้ <code class="inline-code">git show รหัส</code> ดูเหตุผล ตัวอย่างนี้เบอร์โทรผิด ลองหาว่าเดิมเป็นเลขอะไร:</p>
<div class="code-window" data-run-git data-setup="git init
git config user.name &quot;ต้น&quot;
echo &quot;&lt;h1&gt;แผนกไอที&lt;/h1&gt;&quot; &gt; index.html
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าแรก&quot;
echo &quot;h1 { color: navy; }&quot; &gt; style.css
git add . &amp;&amp; git commit -m &quot;เพิ่มไฟล์ตกแต่ง&quot;
git config user.name &quot;มายด์&quot;
echo &quot;&lt;p&gt;โทร 02-000-1234&lt;/p&gt;&quot; &gt; contact.html
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าติดต่อ&quot;
git config user.name &quot;ต้น&quot;
echo &quot;&lt;p&gt;ยินดีต้อนรับ&lt;/p&gt;&quot; &gt;&gt; index.html
git commit -am &quot;เพิ่มข้อความต้อนรับ&quot;
echo &quot;&lt;p&gt;โทร 02-000-1243&lt;/p&gt;&quot; &gt; contact.html
echo &quot;&lt;p&gt;อาคาร 3 ชั้น 2&lt;/p&gt;&quot; &gt;&gt; contact.html
git commit -am &quot;เพิ่มที่อยู่&quot;">
    <div class="code-header">
        <span class="code-lang">เบอร์โทรเปลี่ยนตอนไหน</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cat contact.html
git blame contact.html
git log -p --oneline -- contact.html</pre>
</div>
                <p>ผู้แก้ตั้งใจเพิ่มที่อยู่ แต่เผลอแก้เบอร์ไปด้วย เรื่องแบบนี้เกิดได้กับทุกคน คำว่า blame แปลว่าตำหนิ แต่เราใช้เพื่อ<strong>เข้าใจที่มา</strong>แล้วช่วยกันแก้</p>
                <h4 class="topic-title" id="topic-3-4">เรื่องที่ 3.4: ย้อนกลับให้ถูกวิธี</h4>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit03-undo.svg" alt="ตารางเลือกคำสั่ง ยังไม่ add ใช้ git restore, add แล้วใช้ git restore --staged, commit ล่าสุดใช้ git commit --amend, commit ไปแล้วใช้ git revert, ต้องการไฟล์รุ่นเก่าใช้ git restore --source" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 3.2:</strong> เลือกวิธีย้อนกลับจากตำแหน่งของงาน
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>3 แบบแรกใช้กับงานที่ยังอยู่กับเรา:</p>
<div class="code-window" data-run-git data-setup="git init
git config user.name &quot;ต้น&quot;
echo &quot;&lt;h1&gt;แผนกไอที&lt;/h1&gt;&quot; &gt; index.html
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าแรก&quot;
echo &quot;h1 { color: navy; }&quot; &gt; style.css
git add . &amp;&amp; git commit -m &quot;เพิ่มไฟล์ตกแต่ง&quot;
git config user.name &quot;มายด์&quot;
echo &quot;&lt;p&gt;โทร 02-000-1234&lt;/p&gt;&quot; &gt; contact.html
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าติดต่อ&quot;
git config user.name &quot;ต้น&quot;
echo &quot;&lt;p&gt;ยินดีต้อนรับ&lt;/p&gt;&quot; &gt;&gt; index.html
git commit -am &quot;เพิ่มข้อความต้อนรับ&quot;">
    <div class="code-header">
        <span class="code-lang">ย้อนงานที่ยังไม่ส่งให้ใคร</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># 1) แก้ผิด ยังไม่ add
echo "ผิดไฟล์" &gt; index.html
git restore index.html
git status -s

# 2) add เกินมา 1 ไฟล์
echo "&lt;p&gt;เปิด 08:30 น.&lt;/p&gt;" &gt;&gt; contact.html
echo "จดไว้กันลืม" &gt; note.txt
git add .
git restore --staged note.txt
git status -s

# 3) พิมพ์ข้อความ commit ผิด
git commit -m "เพิ่มเวลาเปิด-ปืด"
git commit --amend -m "เพิ่มเวลาเปิด-ปิด"
git log --oneline -2</pre>
</div>
                <p>ถ้า commit ไปแล้วและมี commit อื่นต่อท้าย ใช้ <strong><code class="inline-code">git revert</code></strong> ซึ่งไม่ลบประวัติ แต่สร้าง commit ใหม่ที่ทำตรงข้าม งานหลังจากนั้นจึงไม่หาย:</p>
<div class="code-window" data-run-git data-setup="git init
git config user.name &quot;ต้น&quot;
echo &quot;&lt;h1&gt;แผนกไอที&lt;/h1&gt;&quot; &gt; index.html
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าแรก&quot;
echo &quot;h1 { color: navy; }&quot; &gt; style.css
git add . &amp;&amp; git commit -m &quot;เพิ่มไฟล์ตกแต่ง&quot;
git config user.name &quot;มายด์&quot;
echo &quot;&lt;p&gt;โทร 02-000-1234&lt;/p&gt;&quot; &gt; contact.html
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าติดต่อ&quot;
git config user.name &quot;ต้น&quot;
echo &quot;&lt;p&gt;ยินดีต้อนรับ&lt;/p&gt;&quot; &gt;&gt; index.html
git commit -am &quot;เพิ่มข้อความต้อนรับ&quot;
echo &quot;h1 { color: lightyellow; }&quot; &gt; style.css
git commit -am &quot;เปลี่ยนสีหัวข้อ&quot;
git rm contact.html
git commit -m &quot;ลบไฟล์ที่ไม่ใช้&quot;">
    <div class="code-header">
        <span class="code-lang">ย้อน commit และกู้ไฟล์ที่ถูกลบ</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git log --oneline -3

# สีอ่านไม่ออก ย้อนเฉพาะ commit นั้น (จุดก่อนล่าสุด)
git revert --no-edit HEAD~1
cat style.css

# หน้าติดต่อถูกลบใน HEAD~1 จึงเอามาจากจุดก่อนหน้านั้น
git restore --source=HEAD~2 contact.html
git add contact.html
git commit -m "กู้หน้าติดต่อที่ถูกลบ"
ls
git log --oneline</pre>
</div>
                <div class="error-alert-box"><span class="error-title">⚠️ ระวัง 2 คำสั่งนี้</span>
                    <ul style="margin: 10px 0 0 20px;">
                        <li><code class="inline-code">git commit --amend</code> <strong>เปลี่ยนรหัส</strong>ของ commit ห้ามใช้กับงานที่ส่งขึ้น GitHub แล้ว</li>
                        <li><code class="inline-code">git reset --hard</code> ทิ้งทั้งงานที่แก้ค้างและ commit วิธีนี้พบบ่อยในอินเทอร์เน็ต แต่ในวิชานี้ให้ใช้ <code class="inline-code">git revert</code> แทน</li>
                    </ul>
                </div>
                <h4 class="topic-title" id="topic-3-5">เรื่องที่ 3.5: ติดป้ายรุ่นและกลับไปดูรุ่นเก่า</h4>
                <p>รหัส commit จำยาก จึงติดป้ายชื่อให้จุดสำคัญด้วย <strong>Tag</strong> เช่น <code class="inline-code">git tag v0.1</code> แล้วใช้ชื่อนี้แทนรหัสได้ทุกคำสั่ง</p>
                <p>ถ้าอยากเปิดเว็บทั้งเว็บในรุ่นเก่า ใช้ <code class="inline-code">git switch --detach v0.1</code> ไฟล์ในโฟลเดอร์จะเปลี่ยนเป็นรุ่นนั้นชั่วคราว ดูเสร็จแล้ว<strong>กลับด้วย <code class="inline-code">git switch main</code></strong> ก่อนทำงานต่อ:</p>
<div class="code-window" data-run-git data-setup="git init
git config user.name &quot;ต้น&quot;
echo &quot;&lt;h1&gt;แผนกไอที&lt;/h1&gt;&quot; &gt; index.html
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าแรก&quot;
echo &quot;h1 { color: navy; }&quot; &gt; style.css
git add . &amp;&amp; git commit -m &quot;เพิ่มไฟล์ตกแต่ง&quot;
git config user.name &quot;มายด์&quot;
echo &quot;&lt;p&gt;โทร 02-000-1234&lt;/p&gt;&quot; &gt; contact.html
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าติดต่อ&quot;
git config user.name &quot;ต้น&quot;
echo &quot;&lt;p&gt;ยินดีต้อนรับ&lt;/p&gt;&quot; &gt;&gt; index.html
git commit -am &quot;เพิ่มข้อความต้อนรับ&quot;">
    <div class="code-header">
        <span class="code-lang">เดินทางไปดูรุ่นเก่า</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git tag v0.1 HEAD~2
git switch --detach v0.1
ls
git switch main
ls
git diff v0.1 HEAD --stat</pre>
</div>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:14px 0; background:#f8fafc;"><summary style="cursor:pointer; font-weight:600;">🔍 อ่านเสริม (ไม่มีคะแนน): รหัส commit มาจากไหน</summary>
                    <p style="margin:8px 0 0;">Git คำนวณรหัสจาก<strong>เนื้อหา</strong>ของ commit คือ ไฟล์ทั้งหมด จุดก่อนหน้า ผู้บันทึก เวลา และข้อความ ถ้าเปลี่ยนแม้ตัวอักษรเดียวรหัสจะเปลี่ยน จึงรู้ได้ทันทีเมื่อประวัติถูกแก้ และเป็นเหตุผลที่ <code class="inline-code">--amend</code> ได้รหัสใหม่ ดูข้อมูลจริงได้ด้วย <code class="inline-code">git cat-file -p HEAD</code></p></details>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://git-scm.com/book/en/v2/Git-Basics-Viewing-the-Commit-History" target="_blank" rel="noopener">Git: Viewing the Commit History</a> · <a href="https://git-scm.com/book/en/v2/Git-Basics-Undoing-Things" target="_blank" rel="noopener">Git: Undoing Things</a></div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน</h3>
                <p>สัปดาห์ที่ 4 ฝึกกับงานของตัวเอง สัปดาห์ที่ 5 จับคู่สืบคดีจาก Repository ที่เตรียมไว้</p>
                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>เปิดงานเดิมและตรวจชื่อ (สัปดาห์ที่ 4, 15 นาที)</strong>
                        <p>เปิดโฟลเดอร์ <code class="inline-code">team-web</code> จากหน่วยที่ 2 ใน VS Code ถ้าเก็บไว้ในแฟลชไดรฟ์ ให้คัดลอกลง Documents ก่อน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ~\Documents\team-web
git status
git config user.name
git log --oneline</pre>
</div>
                        <p>ต้องไม่มีงานค้าง ชื่อต้องเป็นของเรา และเห็น commit ครบจากใบงานที่ 2</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>อ่านประวัติของตัวเอง (35 นาที)</strong>
                        <p>ใช้คำสั่งตอบคำถามแล้วจดทั้ง<strong>คำตอบและคำสั่งที่ใช้</strong>:</p>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li><code class="inline-code">index.html</code> ถูกแก้กี่ครั้ง</li>
                            <li>commit ใดเพิ่มไฟล์ <code class="inline-code">.gitignore</code> และบันทึกเมื่อไร</li>
                            <li>ระหว่าง commit แรกกับล่าสุด มีไฟล์เพิ่มขึ้นกี่ไฟล์</li>
                            <li>บรรทัด <code class="inline-code">&lt;nav&gt;</code> ใน <code class="inline-code">index.html</code> มาจาก commit ใด</li>
                            <li>หน้าแรกรุ่นแรกสุดมีเนื้อหาอย่างไร (ห้ามเปลี่ยนไฟล์ในเครื่อง)</li>
                        </ol>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>หน้าจอค้างที่เครื่องหมาย <code class="inline-code">:</code></strong> — เลื่อนด้วยลูกศร และกด <code class="inline-code">q</code> เพื่อออก</li>
                                <li><strong><code class="inline-code">unknown revision</code></strong> — รหัสผิด หรือถอยหลังเกินจำนวน commit ที่มี</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>ซ้อมย้อนกลับ 4 แบบ (70 นาที)</strong>
                        <p>ทำในงานจริงของตัวเอง แต่ละข้อดู <code class="inline-code">git status</code> <strong>ก่อนและหลัง</strong>:</p>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>ลบเนื้อหาใน <code class="inline-code">index.html</code> ครึ่งไฟล์แล้วบันทึก จากนั้นกู้คืน</li>
                            <li>แก้ <code class="inline-code">style.css</code> และสร้าง <code class="inline-code">draft.html</code> สั่ง <code class="inline-code">git add .</code> แล้วเอา <code class="inline-code">draft.html</code> ออก ก่อน commit เฉพาะ <code class="inline-code">style.css</code></li>
                            <li>แก้ข้อความของ commit ล่าสุด จดรหัสก่อนและหลังว่าเปลี่ยนหรือไม่</li>
                            <li>เปลี่ยนสีหัวข้อเป็นสีที่อ่านยาก แล้ว commit จากนั้นแก้ README แล้ว commit สุดท้ายย้อน<strong>เฉพาะเรื่องสี</strong></li>
                        </ol>
                        <p>ข้อ 4 ดูรหัสจาก <code class="inline-code">git log --oneline</code> แล้วสั่งโดยเปลี่ยน <code class="inline-code">รหัส</code> เป็นของตัวเอง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git revert --no-edit รหัส
git log --oneline -4</pre>
</div>
                        <p>README ที่แก้ทีหลังต้องยังอยู่ ลบ <code class="inline-code">draft.html</code> ทิ้ง แล้วติดป้ายรุ่น:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git status
git tag v0.1
git log --oneline</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">Your local changes would be overwritten</code></strong> — มีงานค้าง ให้ commit หรือ <code class="inline-code">git restore</code> ก่อน</li>
                                <li><strong>VS Code เปิดไฟล์ข้อความขึ้นมา</strong> — ลืม <code class="inline-code">--no-edit</code> ให้บันทึกแล้วปิดแท็บ</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>รับคดี (สัปดาห์ที่ 5, 15 นาที)</strong>
                        <p><strong>สถานการณ์:</strong> เว็บแผนกคอมพิวเตอร์ธุรกิจรุ่น <code class="inline-code">v1.0</code> เคยใช้งานได้ดี สองสัปดาห์ต่อมาผู้ปกครองแจ้งว่ามีปัญหาหลายจุด ต้น มายด์ และบอสไม่รู้ว่าเกิดขึ้นตอนไหน</p>
                        <p>ดาวน์โหลด <a href="assets/lab/unit03-web-case.zip" download>unit03-web-case.zip</a> คลิกขวาที่ไฟล์ เลือก <strong>Extract All</strong> ไปไว้ใน Documents แล้วเข้าโฟลเดอร์ที่มี <code class="inline-code">index.html</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git status
git config user.name "ชื่อของฉัน"
git config user.email "nickname@example.com"
git log --oneline</pre>
</div>
                        <p>ต้องเห็น 10 commit ถ้าขึ้น <code class="inline-code">not a git repository</code> ให้ดูว่าอยู่ในโฟลเดอร์ชั้นในสุดแล้วหรือยัง</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>สืบหาที่มา (45 นาที)</strong>
                        <p>เปิดเว็บแล้วคลิกให้ครบทุกเมนู จากนั้นเติมตารางนี้ <strong>ห้ามแก้ไฟล์ในขั้นนี้</strong>:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="40%">อาการ</th><th>รหัส commit</th><th>ใคร เมื่อไร</th><th>คำสั่งที่ใช้ค้น</th></tr>
                    <tr><td>1. หัวข้อทุกหน้าอ่านแทบไม่ออก</td><td></td><td></td><td></td></tr>
                    <tr><td>2. เมนู “ผลงานนักเรียน” กดแล้วไม่พบหน้า</td><td></td><td></td><td></td></tr>
                    <tr><td>3. โทรตามเบอร์ในหน้าติดต่อไม่ติด (รุ่น v1.0 ถูกต้อง)</td><td></td><td></td><td></td></tr>
                    <tr><td>4. มีวิชาหายไป 1 วิชาจากรุ่น v1.0</td><td></td><td></td><td></td></tr>
                </table>
                        <p>คำใบ้: ใช้ <code class="inline-code">git diff v1.0 HEAD</code> ดูภาพรวม และ <code class="inline-code">git log -p -- ชื่อไฟล์</code> ดูรายไฟล์ ข้อความ commit บอกได้ไหมว่ามีปัญหา?</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>กู้เว็บ (40 นาที)</strong>
                        <p>แก้ทั้ง 4 ข้อ <strong>แยกเป็น 4 commit</strong> โดยเลือกวิธีให้เหมาะ และงานดี ๆ ที่เพิ่มมาหลัง <code class="inline-code">v1.0</code> ต้องไม่หาย:</p>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li>commit ใดเสียทั้ง commit → ย้อนด้วย <code class="inline-code">git revert</code></li>
                            <li>ไฟล์ใดหายทั้งไฟล์ → นำมาจาก <code class="inline-code">v1.0</code></li>
                            <li>commit ใดมีทั้งส่วนที่ดีและส่วนที่ผิด → แก้เฉพาะบรรทัดด้วยมือ โดยดูค่าเดิมจาก <code class="inline-code">git show v1.0:ชื่อไฟล์</code></li>
                        </ul>
                        <p>ตรวจเว็บทุกหน้าอีกครั้ง แล้วติดป้าย:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git status
git diff v1.0 HEAD --stat
git tag v1.1
git log --oneline -5</pre>
</div>
                        <p>ผลของ <code class="inline-code">--stat</code> ต้อง<strong>ไม่มี</strong> <code class="inline-code">style.css</code> และ <code class="inline-code">works.html</code> เพราะสองไฟล์นี้กลับมาเหมือนรุ่น <code class="inline-code">v1.0</code> แล้ว</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>ปิดคดี (20 นาที)</strong>
                        <p>แต่ละคู่เล่า 1 คดีให้อีกคู่ฟัง: อาการคืออะไร หาเจอได้อย่างไร และทำไมเลือกวิธีแก้แบบนั้น แล้วช่วยกันเสนอข้อตกลงของทีม 1 ข้อที่จะป้องกันไม่ให้เกิดซ้ำ</p>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">อยากรู้ว่าใครแก้บรรทัดที่ 10 ของไฟล์ ใช้คำสั่งใด</summary><p style="margin:8px 0 0;"><code class="inline-code">git blame ชื่อไฟล์</code> แล้วดูรายละเอียดด้วย <code class="inline-code">git show รหัส</code></p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;"><code class="inline-code">git restore ไฟล์</code> กับ <code class="inline-code">git restore --staged ไฟล์</code> ต่างกันอย่างไร</summary><p style="margin:8px 0 0;">แบบแรกทิ้งสิ่งที่แก้ในไฟล์ แบบที่สองแค่เอาไฟล์ออกจากการเตรียมบันทึก สิ่งที่แก้ยังอยู่</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;"><code class="inline-code">git revert</code> ลบ commit เก่าหรือไม่</summary><p style="margin:8px 0 0;">ไม่ลบ แต่สร้าง commit ใหม่ที่ทำตรงข้าม ประวัติจึงครบ</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ไฟล์ถูกลบไปเมื่อ 3 commit ก่อน ยังกู้ได้ไหม</summary><p style="margin:8px 0 0;">ได้ ใช้ <code class="inline-code">git restore --source=รหัสก่อนลบ ไฟล์</code> แล้ว commit</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">หลัง <code class="inline-code">git switch --detach v0.1</code> ต้องทำอะไรก่อนทำงานต่อ</summary><p style="margin:8px 0 0;">กลับด้วย <code class="inline-code">git switch main</code></p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 3: รายงานนักสืบ Git</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานคู่จากขั้นที่ 4–7 และงานเดี่ยวจากขั้นที่ 2–3 ส่งก่อนเรียนสัปดาห์ที่ 6:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>งานคู่:</strong> ตารางคดีครบ 4 ข้อ พร้อมเหตุผลที่เลือกวิธีแก้แต่ละข้อ และไฟล์ ZIP ของ Repository ที่กู้แล้ว</li>
                    <li><strong>งานเดี่ยว:</strong> คำตอบและคำสั่งของขั้นที่ 2 ครบ 5 ข้อ</li>
                    <li><strong>งานเดี่ยว:</strong> ZIP ของ <code class="inline-code">team-web</code> ที่มี commit จากการซ้อมและ Tag <code class="inline-code">v0.1</code></li>
                    <li>สร้าง ZIP ด้วยคำสั่ง <code class="inline-code">tar</code> แบบเดียวกับ<a href="unit02.php#workshop">หน่วยที่ 2</a> เพื่อให้ประวัติติดไปด้วย</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• หา commit ต้นเหตุได้ถูกต้องครบ 4 ข้อ (2 คะแนน)</li>
                    <li>• กู้เว็บได้ครบ แยก commit และงานใหม่ไม่หาย (1 คะแนน)</li>
                    <li>• อธิบายเหตุผลที่เลือกวิธีย้อนกลับได้ (1 คะแนน)</li>
                    <li>• งานเดี่ยวครบและมี Tag (1 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/git-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/git-runner.js"); ?>"></script>
</body>

</html>
