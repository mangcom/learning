<?php
$base_dir = "../";
$active_nav = "git";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 4: Branch และ Merge</title>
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
            <h2>หน่วยที่ 4: Branch และ Merge</h2>
            <p>สัปดาห์ที่ 6 | เวลาเรียน 3 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 2 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>Branch (สาขา)</strong> คือเส้นทางทำงานที่แยกออกไป ลองทำของใหม่ได้โดยกิ่งหลักยังใช้งานได้ปกติ</p>
                    <p><strong>Merge (การรวมสาขา)</strong> คือการนำงานที่เสร็จแล้วกลับเข้ากิ่งหลัก</p>
                    <p>หลักที่ใช้ตลอดวิชาต่อจากนี้: <strong>งานใหม่ 1 เรื่อง = 1 Branch</strong> และ <code class="inline-code">main</code> ต้องเปิดใช้งานได้เสมอ</p>
                </div>
            </section>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายความหมายของ Branch และ <code class="inline-code">HEAD</code> ได้<br>2. บอกความต่างของการรวมแบบ Fast-forward และแบบ 3 ทางได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. สร้าง สลับ รวม และลบ Branch ได้<br>2. อ่านกราฟประวัติที่มีหลายกิ่งได้<br>3. ย้ายงานที่เผลอแก้ผิดกิ่งได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. รักษากิ่งหลักให้พร้อมใช้งาน<br>2. ตั้งชื่อ Branch ให้ทีมเข้าใจ</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 4</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-4-1">เรื่องที่ 4.1: Branch คืออะไร</a></li>
                    <li><a href="#topic-4-2">เรื่องที่ 4.2: สร้างและสลับ Branch</a></li>
                    <li><a href="#topic-4-3">เรื่องที่ 4.3: รวมงานด้วย Merge</a></li>
                    <li><a href="#topic-4-4">เรื่องที่ 4.4: ใช้ Branch ให้เป็นระเบียบ</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: เพิ่มหน้าเว็บด้วย Branch (6 ขั้นตอน)</a></li>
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

                <h4 class="topic-title" id="topic-4-1">เรื่องที่ 4.1: Branch คืออะไร</h4>
                <p>สมมติเว็บเปิดใช้งานอยู่ แล้วเราอยากเพิ่มหน้าใหม่ที่ต้องทำ 3 วัน ถ้าแก้ในกิ่งหลักโดยตรง ระหว่างนั้นเว็บจะมีเมนูเสียและหน้าที่ยังไม่เสร็จ Branch ช่วยแยกงานนั้นออกไปก่อน:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit04-branch.svg" alt="commit 1 ถึง 3 อยู่บนกิ่งหลัก main commit 4 และ 5 แยกไปอยู่บนกิ่ง feature/about ซึ่ง HEAD ชี้อยู่" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 4.1:</strong> กิ่งหลักและกิ่งงานใหม่
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>Branch ไม่ได้คัดลอกโฟลเดอร์ เป็นเพียง<strong>ป้ายชื่อที่ชี้ไปยัง commit</strong> จึงสร้างได้ทันทีและไม่เปลืองที่ ส่วน <strong><code class="inline-code">HEAD</code></strong> บอกว่าตอนนี้เราอยู่กิ่งใด commit ใหม่จะต่อท้ายกิ่งนั้น</p>
                <h4 class="topic-title" id="topic-4-2">เรื่องที่ 4.2: สร้างและสลับ Branch</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="40%">คำสั่ง</th><th>ผล</th></tr>
                    <tr><td><code class="inline-code">git branch</code></td><td>ดูกิ่งทั้งหมด เครื่องหมาย <code class="inline-code">*</code> คือกิ่งที่เราอยู่</td></tr>
                    <tr><td><code class="inline-code">git switch -c feature/about</code></td><td>สร้างกิ่งใหม่จากจุดที่อยู่ และย้ายไปทันที</td></tr>
                    <tr><td><code class="inline-code">git switch main</code></td><td>กลับไปกิ่งหลัก</td></tr>
                </table>
                <p>เมื่อสลับกิ่ง <strong>ไฟล์ในโฟลเดอร์จะเปลี่ยนตาม</strong> สังเกตผลของ <code class="inline-code">ls</code> ทั้ง 2 ครั้ง:</p>
<div class="code-window" data-run-git data-setup="git init
echo &quot;&lt;h1&gt;แผนกไอที&lt;/h1&gt;&quot; &gt; index.html
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าแรก&quot;
echo &quot;h1 { color: navy; }&quot; &gt; style.css
git add . &amp;&amp; git commit -m &quot;เพิ่มไฟล์ตกแต่ง&quot;">
    <div class="code-header">
        <span class="code-lang">หน้าใหม่อยู่เฉพาะในกิ่งของมัน</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch -c feature/about
echo "&lt;h1&gt;เกี่ยวกับแผนก&lt;/h1&gt;" &gt; about.html
git add about.html
git commit -m "เพิ่มหน้าเกี่ยวกับแผนก"
ls

# กลับกิ่งหลัก ไฟล์หายไปไหน?
git switch main
ls
git branch</pre>
</div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> พิมพ์ <code class="inline-code">git switch feature/about</code> แล้ว <code class="inline-code">ls</code> ไฟล์จะกลับมา ไฟล์ไม่ได้หาย แค่อยู่คนละกิ่ง</div>
                <div class="error-alert-box"><span class="error-title">💡 ในบทความเก่าจะพบ</span> <code class="inline-code">git checkout -b ชื่อ</code> และ <code class="inline-code">git checkout ชื่อ</code> ซึ่งให้ผลเหมือน <code class="inline-code">git switch -c</code> และ <code class="inline-code">git switch</code></div>
                <h4 class="topic-title" id="topic-4-3">เรื่องที่ 4.3: รวมงานด้วย Merge</h4>
                <p>ขั้นตอนมี 2 อย่าง: <strong>ไปยืนที่กิ่งที่จะรับงาน</strong> แล้วสั่ง <code class="inline-code">git merge กิ่งที่มีงาน</code> Git จะเลือกวิธีรวมให้เอง:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit04-merge.svg" alt="ด้านซ้าย Fast-forward ป้าย main เลื่อนไปข้างหน้าโดยไม่มี commit ใหม่ ด้านขวาแบบ 3 ทาง main และกิ่งงานต่างมี commit ใหม่ จึงเกิด Merge commit" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 4.2:</strong> Fast-forward และการรวมแบบ 3 ทาง
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>กล่องนี้ทำทั้งสองแบบ ดูกราฟใต้ Terminal ประกอบ:</p>
<div class="code-window" data-run-git data-setup="git init
echo &quot;&lt;h1&gt;แผนกไอที&lt;/h1&gt;&quot; &gt; index.html
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าแรก&quot;
echo &quot;h1 { color: navy; }&quot; &gt; style.css
git add . &amp;&amp; git commit -m &quot;เพิ่มไฟล์ตกแต่ง&quot;">
    <div class="code-header">
        <span class="code-lang">รวมงานทั้ง 2 แบบ</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># แบบที่ 1: main ไม่มีงานใหม่ → Fast-forward
git switch -c feature/about
echo "&lt;h1&gt;เกี่ยวกับแผนก&lt;/h1&gt;" &gt; about.html
git add .
git commit -m "เพิ่มหน้าเกี่ยวกับแผนก"
git switch main
git merge feature/about

# แบบที่ 2: สองกิ่งมีงานใหม่ทั้งคู่ → 3 ทาง
git switch -c feature/contact
echo "&lt;h1&gt;ติดต่อแผนก&lt;/h1&gt;" &gt; contact.html
git add .
git commit -m "เพิ่มหน้าติดต่อ"
git switch main
echo "h1 { color: teal; }" &gt; style.css
git commit -am "เปลี่ยนสีหัวข้อ"
git merge --no-edit feature/contact
git log --oneline --graph</pre>
</div>
                <p>ที่เรียกว่า 3 ทาง เพราะ Git เทียบ 3 รุ่น คือ <strong>จุดที่เริ่มแยกกัน</strong> งานในกิ่งหลัก และงานในกิ่งที่นำมารวม ถ้าแก้คนละส่วน Git รวมให้เอง แต่ถ้าแก้<strong>จุดเดียวกัน</strong> Git จะหยุดถามเรา ซึ่งเรียนในหน่วยที่ 5</p>
                <h4 class="topic-title" id="topic-4-4">เรื่องที่ 4.4: ใช้ Branch ให้เป็นระเบียบ</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="22%">ขึ้นต้นด้วย</th><th width="38%">ใช้เมื่อ</th><th>ตัวอย่าง</th></tr>
                    <tr><td><code class="inline-code">feature/</code></td><td>เพิ่มของใหม่</td><td><code class="inline-code">feature/about</code></td></tr>
                    <tr><td><code class="inline-code">fix/</code></td><td>แก้ข้อผิดพลาด</td><td><code class="inline-code">fix/phone-number</code></td></tr>
                    <tr><td><code class="inline-code">style/</code></td><td>ปรับหน้าตา</td><td><code class="inline-code">style/colors</code></td></tr>
                    <tr><td><code class="inline-code">docs/</code></td><td>แก้เอกสาร</td><td><code class="inline-code">docs/readme</code></td></tr>
                </table>
                <p>ใช้ภาษาอังกฤษตัวเล็ก คั่นคำด้วย <code class="inline-code">-</code> และทำให้แต่ละกิ่งมีอายุสั้น รวมแล้วลบทิ้งได้ เพราะ commit อยู่ใน <code class="inline-code">main</code> แล้ว</p>
                <p>เผลอแก้ไฟล์ใน <code class="inline-code">main</code> ไปแล้วแต่ยังไม่ commit ไม่ต้องตกใจ สร้างกิ่งใหม่ได้เลย งานที่ค้างจะตามไปด้วย:</p>
<div class="code-window" data-run-git data-setup="git init
echo &quot;&lt;h1&gt;แผนกไอที&lt;/h1&gt;&quot; &gt; index.html
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าแรก&quot;
echo &quot;h1 { color: navy; }&quot; &gt; style.css
git add . &amp;&amp; git commit -m &quot;เพิ่มไฟล์ตกแต่ง&quot;">
    <div class="code-header">
        <span class="code-lang">แก้ผิดกิ่ง และลบกิ่งที่เสร็จแล้ว</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># เผลอแก้ใน main
echo "&lt;p&gt;ยินดีต้อนรับ&lt;/p&gt;" &gt;&gt; index.html
git switch -c feature/welcome
git commit -am "เพิ่มข้อความต้อนรับ"
git switch main

# ยังไม่ได้รวม Git จึงไม่ยอมให้ลบ
git branch -d feature/welcome

# รวมก่อน แล้วจึงลบ
git merge feature/welcome
git branch -d feature/welcome
git branch</pre>
</div>
                <p><code class="inline-code">-d</code> ปลอดภัยเพราะ Git ตรวจให้ก่อน ส่วน <code class="inline-code">-D</code> ตัวใหญ่จะลบทันทีแม้งานยังไม่ได้รวม ใช้เมื่อตั้งใจทิ้งงานนั้นจริง ๆ</p>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://git-scm.com/book/en/v2/Git-Branching-Branches-in-a-Nutshell" target="_blank" rel="noopener">Git: Branches in a Nutshell</a> · <a href="https://git-scm.com/book/en/v2/Git-Branching-Basic-Branching-and-Merging" target="_blank" rel="noopener">Git: Basic Branching and Merging</a></div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน</h3>
                <p>ทำต่อในโฟลเดอร์ <code class="inline-code">team-web</code> ของตัวเอง เปิดเว็บในเบราว์เซอร์ไว้ข้าง ๆ แล้วกด <strong>F5</strong> ทุกครั้งที่สลับกิ่ง</p>
                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>เตรียมงาน (10 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ~\Documents\team-web
git status
git config user.name
git branch</pre>
</div>
                        <p>ต้องไม่มีงานค้าง ชื่อเป็นของเรา และอยู่ที่ <code class="inline-code">* main</code> ใน VS Code ดูชื่อกิ่งได้ที่มุมล่างซ้ายด้วย</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>เพิ่มหน้าใหม่ในกิ่งแยก (35 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch -c feature/about</pre>
</div>
                        <p>สร้าง <code class="inline-code">about.html</code> แล้วปรับเนื้อหาให้ตรงกับแผนกของเรา:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">about.html</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>&lt;!DOCTYPE html&gt;
&lt;html lang="th"&gt;
&lt;head&gt;
  &lt;meta charset="utf-8"&gt;
  &lt;meta name="viewport" content="width=device-width, initial-scale=1"&gt;
  &lt;title&gt;เกี่ยวกับแผนก&lt;/title&gt;
  &lt;link rel="stylesheet" href="style.css"&gt;
&lt;/head&gt;
&lt;body&gt;
  &lt;nav&gt;
    &lt;a href="index.html"&gt;หน้าแรก&lt;/a&gt;
    &lt;a href="about.html"&gt;เกี่ยวกับแผนก&lt;/a&gt;
    &lt;a href="courses.html"&gt;วิชาที่เรียน&lt;/a&gt;
  &lt;/nav&gt;
  &lt;h1&gt;เกี่ยวกับแผนก&lt;/h1&gt;
  &lt;p&gt;เราฝึกให้นักเรียนทำงานจริงตั้งแต่ปีแรก&lt;/p&gt;
  &lt;h2&gt;เรียนจบแล้วทำงานอะไรได้&lt;/h2&gt;
  &lt;ul&gt;
    &lt;li&gt;ผู้ดูแลเว็บไซต์&lt;/li&gt;
    &lt;li&gt;เจ้าหน้าที่ไอทีในสำนักงาน&lt;/li&gt;
  &lt;/ul&gt;
&lt;/body&gt;
&lt;/html&gt;</pre>
</div>
                        <p>เพิ่มลิงก์นี้ในเมนูของ<strong>ทุกหน้า</strong>ที่มี ใต้ลิงก์หน้าแรก แล้วบันทึก:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เมนู (เพิ่ม 1 บรรทัด)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>    &lt;a href="about.html"&gt;เกี่ยวกับแผนก&lt;/a&gt;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git status -s
git add .
git commit -m "เพิ่มหน้าเกี่ยวกับแผนก"
git switch main</pre>
</div>
                        <p>ดูใน VS Code และเบราว์เซอร์: <code class="inline-code">about.html</code> และลิงก์ในเมนูหายไป กิ่งหลักยังเป็นเว็บเดิมที่ใช้งานได้ จากนั้นรวมงานและลบกิ่ง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git merge feature/about
git branch -d feature/about</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Updating f33cf8e..259e872
Fast-forward
 about.html   | 23 +++++++++++++++++++++++
 courses.html |  1 +
 index.html   |  1 +
 3 files changed, 25 insertions(+)
 create mode 100644 about.html
Deleted branch feature/about (was 259e872).</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>สลับกลับ <code class="inline-code">main</code> แล้วไฟล์ใหม่ยังอยู่</strong> — ลืม commit ในกิ่งแยก ไฟล์ที่ยังไม่บันทึกจะตามเราไปทุกกิ่ง</li>
                                <li><strong><code class="inline-code">Already up to date</code></strong> — ยืนผิดกิ่ง ต้องอยู่ที่ <code class="inline-code">main</code> ก่อนสั่ง merge</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>ทำ 2 งานคู่ขนาน (35 นาที)</strong>
                        <p><strong>งานที่ 1:</strong> เปลี่ยนสีของ <code class="inline-code">h1</code> ใน <code class="inline-code">style.css</code> เป็น <code class="inline-code">#0f766e</code> ในกิ่งของมัน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch -c style/colors
# แก้ style.css แล้วบันทึกไฟล์
git commit -am "เปลี่ยนสีหัวข้อ"</pre>
</div>
                        <p><strong>งานที่ 2:</strong> กลับไปเริ่มจาก <code class="inline-code">main</code> แล้วเพิ่มวิชา 1 รายการใน <code class="inline-code">courses.html</code> สังเกตว่าสีหัวข้อกลับเป็นสีเดิม:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch main
git switch -c feature/more-courses
# แก้ courses.html แล้วบันทึกไฟล์
git commit -am "เพิ่มวิชาฐานข้อมูลเบื้องต้น"
git log --oneline --graph --all -5</pre>
</div>
                        <p><strong>ก่อนรวม ให้ทายก่อน:</strong> การ merge ครั้งที่ 1 และ 2 จะเป็นแบบใด?</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch main
git merge style/colors
git merge --no-edit feature/more-courses
git log --oneline --graph -5</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (กราฟ)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>*   b9c6950 Merge branch 'feature/more-courses'
|\
| * 2792510 เพิ่มวิชาฐานข้อมูลเบื้องต้น
* | 3f9d5e1 เปลี่ยนสีหัวข้อเป็นเขียวเข้ม
|/
* 259e872 เพิ่มหน้าเกี่ยวกับแผนก
* f33cf8e เพิ่มคำอธิบายโครงงาน</pre>
</div>
                        <p>ครั้งแรกเป็น Fast-forward ครั้งที่สองเป็นแบบ 3 ทาง เพราะ <code class="inline-code">main</code> เลื่อนไปแล้วจากครั้งแรก</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>VS Code เปิดไฟล์ <code class="inline-code">MERGE_MSG</code></strong> — ลืม <code class="inline-code">--no-edit</code> ใช้ข้อความเดิมได้ บันทึกแล้วปิดแท็บ</li>
                                <li><strong><code class="inline-code">CONFLICT</code></strong> — แก้จุดเดียวกันทั้งสองกิ่ง ให้ยกเลิกด้วย <code class="inline-code">git merge --abort</code> แล้วแจ้งครู เราจะเรียนวิธีแก้สัปดาห์หน้า</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>ซ้อมแก้ผิดกิ่ง (15 นาที)</strong>
                        <p>อยู่ใน <code class="inline-code">main</code> แล้วจงใจแก้ <code class="inline-code">README.md</code> โดยเพิ่ม <code class="inline-code">about.html</code> ในตารางหน้าเว็บ <strong>ยังไม่ commit</strong> จากนั้นย้ายงานไปกิ่งใหม่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git status -s
git switch -c docs/readme
git commit -am "เพิ่มหน้าเกี่ยวกับแผนกใน README"
git switch main
git branch -d docs/readme</pre>
</div>
                        <p>Git ต้อง<strong>ไม่ยอมลบ</strong>และแจ้ง <code class="inline-code">not fully merged</code> ให้รวมก่อน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git merge docs/readme</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>เก็บกวาดและติดป้าย (10 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git branch --merged
git branch -d style/colors feature/more-courses docs/readme
git tag v0.2
git status
git branch</pre>
</div>
                        <p>ต้องเหลือเฉพาะ <code class="inline-code">main</code> และไม่มีงานค้าง</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>อ่านกราฟเป็นทีม (15 นาที)</strong>
                        <p>แต่ละทีมวาดกราฟของขั้นที่ 3 ลงกระดาษ ใส่ป้าย <code class="inline-code">main</code> กับ <code class="inline-code">HEAD</code> แล้วตอบ:</p>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>จุดที่สองกิ่งเริ่มแยกกันคือ commit ใด</li>
                            <li>Merge commit มีจุดก่อนหน้ากี่จุด ดูจากคำสั่งใด (ลอง <code class="inline-code">git show HEAD~1</code> และดูบรรทัด <code class="inline-code">Merge:</code>)</li>
                            <li>ถ้ารวม <code class="inline-code">feature/more-courses</code> ก่อน กราฟจะเปลี่ยนอย่างไร</li>
                        </ol>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">อยากรวม <code class="inline-code">feature/about</code> เข้า <code class="inline-code">main</code> ต้องยืนอยู่กิ่งใด</summary><p style="margin:8px 0 0;"><code class="inline-code">main</code> เพราะเป็นกิ่งที่รับงาน แล้วสั่ง <code class="inline-code">git merge feature/about</code></p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">Fast-forward เกิดเมื่อไร</summary><p style="margin:8px 0 0;">เมื่อ <code class="inline-code">main</code> ไม่มี commit ใหม่ตั้งแต่แยกกิ่ง Git จึงแค่เลื่อนป้ายไปข้างหน้า</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ลบ Branch ที่รวมแล้ว งานหายไหม</summary><p style="margin:8px 0 0;">ไม่หาย เพราะ commit อยู่ในประวัติของ <code class="inline-code">main</code> แล้ว</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">สลับกิ่งแล้วไฟล์หายจากโฟลเดอร์ ผิดปกติหรือไม่</summary><p style="margin:8px 0 0;">ปกติ ไฟล์นั้นถูก commit ไว้ในอีกกิ่ง สลับกลับไปก็เจอ</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมไม่ควรทำงานใน <code class="inline-code">main</code> โดยตรง</summary><p style="margin:8px 0 0;">เพราะ <code class="inline-code">main</code> ควรพร้อมใช้เสมอ งานที่ยังไม่เสร็จควรอยู่ในกิ่งของตัวเอง</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 4: พัฒนาเว็บด้วย Branch</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานเดี่ยว ทำต่อใน <code class="inline-code">team-web</code> แล้วส่ง ZIP ที่มีประวัติ (วิธีเดียวกับ<a href="unit02.php#workshop">หน่วยที่ 2</a>) ก่อนเรียนสัปดาห์ที่ 7:</p>
                <ul style="margin-left: 20px;">
                    <li>เพิ่มความสามารถ 2 เรื่องที่ไม่แก้จุดเดียวกัน เช่น ส่วนท้ายหน้าเว็บ และตารางเวลาเรียน โดยแยกคนละกิ่ง</li>
                    <li>ทั้งสองกิ่งต้องเริ่มจาก <code class="inline-code">main</code> จุดเดียวกัน และการรวมครั้งที่สองเป็นแบบ 3 ทาง</li>
                    <li><strong>ยังไม่ต้องลบ</strong> 2 กิ่งนี้ เพื่อให้ครูตรวจชื่อได้ แล้วติด Tag <code class="inline-code">v0.3</code></li>
                    <li>ส่งภาพ <code class="inline-code">git log --oneline --graph --all</code> พร้อมเขียนกำกับว่าจุดใดแยก จุดใดรวม</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• แยกงานคนละกิ่ง ชื่อกิ่งสื่อความหมาย (1 คะแนน)</li>
                    <li>• รวมได้ถูกต้องและมี Merge commit (2 คะแนน)</li>
                    <li>• เว็บใน <code class="inline-code">main</code> เปิดได้ครบทุกหน้า (1 คะแนน)</li>
                    <li>• อธิบายกราฟได้ถูกต้อง (1 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/git-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/git-runner.js"); ?>"></script>
</body>

</html>
