<?php
$base_dir = "../";
$active_nav = "git";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 5: แก้ Merge Conflict</title>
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
            <h2>หน่วยที่ 5: แก้ Merge Conflict</h2>
            <p>สัปดาห์ที่ 7 | เวลาเรียน 3 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 2 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>Merge Conflict (งานชนกัน)</strong> เกิดเมื่อสองกิ่งแก้จุดเดียวกันคนละแบบ Git ไม่รู้ว่าจะเลือกแบบใด จึงหยุดให้เราตัดสินใจ</p>
                    <p>Conflict <strong>ไม่ใช่ความผิดพลาด</strong>และไม่มีงานใดหาย ทุกทีมที่ทำงานพร้อมกันพบเป็นปกติ</p>
                    <p>ลำดับที่ใช้ได้ทุกครั้ง: <strong>ดู → ตัดสินใจ → แก้ → ตรวจ → add → commit</strong> และถ้าไม่แน่ใจให้ถอยด้วย <code class="inline-code">git merge --abort</code></p>
                </div>
            </section>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายสาเหตุที่ทำให้เกิด Conflict ได้<br>2. บอกความหมายของเครื่องหมายในไฟล์ที่ชนกันได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. แก้ Conflict แบบเลือกข้างเดียว เก็บทั้งสอง และผสมกันได้<br>2. ยกเลิกการรวมที่ยังไม่พร้อมได้<br>3. ตรวจผลหลังแก้ก่อนบันทึกได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. ไม่ทิ้งงานของเพื่อนโดยไม่ถาม<br>2. ใจเย็นและตรวจสอบข้อมูลก่อนตัดสินใจ</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 5</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-5-1">เรื่องที่ 5.1: ทำไมงานจึงชนกัน</a></li>
                    <li><a href="#topic-5-2">เรื่องที่ 5.2: อ่านเครื่องหมายในไฟล์</a></li>
                    <li><a href="#topic-5-3">เรื่องที่ 5.3: แก้ ตรวจ และบันทึก</a></li>
                    <li><a href="#topic-5-4">เรื่องที่ 5.4: ลดการชนกันในทีม</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: รวมเว็บงานเปิดบ้าน (6 ขั้นตอน)</a></li>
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

                <h4 class="topic-title" id="topic-5-1">เรื่องที่ 5.1: ทำไมงานจึงชนกัน</h4>
                <p>หน่วยที่แล้วเรารู้ว่า Git รวมงานโดยเทียบ 3 รุ่น ถ้ามี<strong>ฝั่งเดียว</strong>ที่แก้ Git ใช้ของฝั่งนั้นได้เลย แต่ถ้า<strong>ทั้งสองฝั่ง</strong>แก้จุดเดียวกันไม่เหมือนกัน Git จะไม่เดา:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit05-threeway.svg" alt="ตาราง 4 กรณี แก้ฝั่งเดียวหรือแก้เหมือนกัน Git รวมให้ แก้คนละแบบเกิด Conflict" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 5.1:</strong> กรณีที่ Git รวมให้เองและกรณีที่ชนกัน
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="60%">สถานการณ์</th><th>ผลของ <code class="inline-code">git merge</code></th></tr>
                    <tr><td>แก้คนละไฟล์ หรือคนละส่วนที่ห่างกัน</td><td>รวมให้เอง</td></tr>
                    <tr><td>แก้บรรทัดเดียวกัน หรือบรรทัดที่ติดกัน</td><td>ชนกัน</td></tr>
                    <tr><td>ต่างคนต่างเพิ่มบรรทัดใหม่ที่ตำแหน่งเดียวกัน</td><td>ชนกัน</td></tr>
                    <tr><td>คนหนึ่งลบไฟล์ อีกคนแก้ไฟล์นั้น</td><td>ชนกันแบบ <code class="inline-code">modify/delete</code></td></tr>
                </table>
<div class="code-window" data-run-git data-setup="git init
echo &quot;&lt;h1&gt;ติดต่อแผนก&lt;/h1&gt;&quot; &gt; contact.html
echo &quot;&lt;p&gt;โทร 02-000-0000&lt;/p&gt;&quot; &gt;&gt; contact.html
echo &quot;&lt;p&gt;อาคาร 3&lt;/p&gt;&quot; &gt;&gt; contact.html
echo &quot;h1 { color: black; }&quot; &gt; style.css
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าติดต่อ&quot;
git switch -c fix/phone
echo &quot;&lt;h1&gt;ติดต่อแผนก&lt;/h1&gt;&quot; &gt; contact.html
echo &quot;&lt;p&gt;โทร 02-000-9999&lt;/p&gt;&quot; &gt;&gt; contact.html
echo &quot;&lt;p&gt;อาคาร 3&lt;/p&gt;&quot; &gt;&gt; contact.html
git commit -am &quot;แก้เบอร์โทร&quot;
git switch main
echo &quot;&lt;h1&gt;ติดต่อแผนก&lt;/h1&gt;&quot; &gt; contact.html
echo &quot;&lt;p&gt;โทร 02-000-1234&lt;/p&gt;&quot; &gt;&gt; contact.html
echo &quot;&lt;p&gt;อาคาร 3&lt;/p&gt;&quot; &gt;&gt; contact.html
git commit -am &quot;ใส่เบอร์โทรจริง&quot;
git switch -c style/colors HEAD~1
echo &quot;h1 { color: teal; }&quot; &gt; style.css
git commit -am &quot;เปลี่ยนสีหัวข้อ&quot;
git switch main">
    <div class="code-header">
        <span class="code-lang">ครั้งแรกรวมได้ ครั้งที่สองชนกัน</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># กิ่งนี้แก้ style.css ซึ่ง main ไม่ได้แตะ
git merge --no-edit style/colors

# กิ่งนี้แก้เบอร์โทร ซึ่ง main ก็แก้เหมือนกัน
git merge fix/phone
git status</pre>
</div>
                <p>เมื่อชนกัน Git จะค้างอยู่ระหว่างการรวม ข้อความ <code class="inline-code">both modified</code> บอกว่าไฟล์ใดรอให้เราแก้ ส่วนไฟล์อื่นรวมให้เรียบร้อยแล้ว</p>
                <h4 class="topic-title" id="topic-5-2">เรื่องที่ 5.2: อ่านเครื่องหมายในไฟล์</h4>
                <p>เปิดไฟล์ที่ชนกันจะพบเครื่องหมายที่ Git ใส่ไว้ <strong>นอกเครื่องหมายคือส่วนที่รวมสำเร็จ ไม่ต้องแก้</strong>:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit05-markers.svg" alt="บรรทัด &lt;&lt;&lt;&lt;&lt;&lt;&lt; HEAD ตามด้วยงานของกิ่งที่เรายืนอยู่ เส้น ======= แบ่งกลาง ตามด้วยงานของกิ่งที่นำเข้ามาจนถึง &gt;&gt;&gt;&gt;&gt;&gt;&gt; fix/phone" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 5.2:</strong> ส่วนประกอบของ Conflict
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>การแก้คือ<strong>ทำให้ไฟล์เป็นอย่างที่ควรเป็น แล้วลบเครื่องหมายออกทั้ง 3 เส้น</strong> มี 3 ทางเลือก:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="18%">วิธี</th><th width="42%">ใช้เมื่อ</th><th>ปุ่มใน VS Code (เหนือจุดที่ชน)</th></tr>
                    <tr><td>เลือกข้างเดียว</td><td>ข้อมูลที่ถูกมีค่าเดียว เช่น เบอร์โทร วันที่</td><td>Accept Current Change หรือ Accept Incoming Change</td></tr>
                    <tr><td>เก็บทั้งสองฝั่ง</td><td>ต่างคนต่างเพิ่มของใหม่ เช่น รายการในเมนู</td><td>Accept Both Changes</td></tr>
                    <tr><td>เขียนใหม่</td><td>ต้องใช้บางส่วนของทั้งสองฝั่ง</td><td>พิมพ์แก้เอง</td></tr>
                </table>
                <div class="error-alert-box"><span class="error-title">⚠️ ปุ่มช่วยพิมพ์ ไม่ได้ช่วยคิด</span> ทั้งสองค่าอาจผิดหมดก็ได้ ควรตรวจกับข้อมูลจริงหรือถามคนที่แก้ก่อน และอ่านผลหลังกดทุกครั้ง โดยเฉพาะ Accept Both</div>
                <h4 class="topic-title" id="topic-5-3">เรื่องที่ 5.3: แก้ ตรวจ และบันทึก</h4>
                <p>กล่องนี้ทำครบตั้งแต่ต้นจนจบ สมมติโทรถามแผนกแล้วได้คำตอบว่าเบอร์ที่ถูกคือ 02-000-1234:</p>
<div class="code-window" data-run-git data-setup="git init
echo &quot;&lt;h1&gt;ติดต่อแผนก&lt;/h1&gt;&quot; &gt; contact.html
echo &quot;&lt;p&gt;โทร 02-000-0000&lt;/p&gt;&quot; &gt;&gt; contact.html
echo &quot;&lt;p&gt;อาคาร 3&lt;/p&gt;&quot; &gt;&gt; contact.html
echo &quot;h1 { color: black; }&quot; &gt; style.css
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าติดต่อ&quot;
git switch -c fix/phone
echo &quot;&lt;h1&gt;ติดต่อแผนก&lt;/h1&gt;&quot; &gt; contact.html
echo &quot;&lt;p&gt;โทร 02-000-9999&lt;/p&gt;&quot; &gt;&gt; contact.html
echo &quot;&lt;p&gt;อาคาร 3&lt;/p&gt;&quot; &gt;&gt; contact.html
git commit -am &quot;แก้เบอร์โทร&quot;
git switch main
echo &quot;&lt;h1&gt;ติดต่อแผนก&lt;/h1&gt;&quot; &gt; contact.html
echo &quot;&lt;p&gt;โทร 02-000-1234&lt;/p&gt;&quot; &gt;&gt; contact.html
echo &quot;&lt;p&gt;อาคาร 3&lt;/p&gt;&quot; &gt;&gt; contact.html
git commit -am &quot;ใส่เบอร์โทรจริง&quot;">
    <div class="code-header">
        <span class="code-lang">แก้ Conflict ครบทุกขั้น</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># 1) รวมแล้วชนกัน ดูว่าชนตรงไหน
git merge fix/phone
cat contact.html

# 2) แก้ไฟล์ให้ถูก และไม่มีเครื่องหมายเหลือ
echo "&lt;h1&gt;ติดต่อแผนก&lt;/h1&gt;" &gt; contact.html
echo "&lt;p&gt;โทร 02-000-1234&lt;/p&gt;" &gt;&gt; contact.html
echo "&lt;p&gt;อาคาร 3&lt;/p&gt;" &gt;&gt; contact.html
cat contact.html

# 3) บอก Git ว่าแก้แล้ว และจบการรวม
git add contact.html
git status
git commit --no-edit
git log --oneline --graph</pre>
</div>
                <p><code class="inline-code">git add</code> ในตอนนี้แปลว่า <strong>“ไฟล์นี้แก้เสร็จแล้ว”</strong> แต่ Git ไม่ได้ตรวจว่าแก้ถูกหรือไม่ ก่อน add จึงควรตรวจ 2 อย่าง:</p>
                <ul style="margin-left: 20px; line-height: 1.8;"><li><code class="inline-code">git diff --check</code> ต้องไม่พบ <code class="inline-code">leftover conflict marker</code> (เครื่องหมายที่ลืมลบ)</li><li>เปิดเว็บดูจริงทุกหน้าที่เกี่ยวข้อง</li></ul>
                <p>ถ้ายังไม่พร้อม เช่น ต้องถามเพื่อนก่อน ให้ถอยกลับไปก่อนรวม ไม่มีงานที่ commit แล้วหายไป:</p>
<div class="code-window" data-run-git data-setup="git init
echo &quot;&lt;h1&gt;ติดต่อแผนก&lt;/h1&gt;&quot; &gt; contact.html
echo &quot;&lt;p&gt;โทร 02-000-0000&lt;/p&gt;&quot; &gt;&gt; contact.html
echo &quot;&lt;p&gt;อาคาร 3&lt;/p&gt;&quot; &gt;&gt; contact.html
echo &quot;h1 { color: black; }&quot; &gt; style.css
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าติดต่อ&quot;
git switch -c fix/phone
echo &quot;&lt;h1&gt;ติดต่อแผนก&lt;/h1&gt;&quot; &gt; contact.html
echo &quot;&lt;p&gt;โทร 02-000-9999&lt;/p&gt;&quot; &gt;&gt; contact.html
echo &quot;&lt;p&gt;อาคาร 3&lt;/p&gt;&quot; &gt;&gt; contact.html
git commit -am &quot;แก้เบอร์โทร&quot;
git switch main
echo &quot;&lt;h1&gt;ติดต่อแผนก&lt;/h1&gt;&quot; &gt; contact.html
echo &quot;&lt;p&gt;โทร 02-000-1234&lt;/p&gt;&quot; &gt;&gt; contact.html
echo &quot;&lt;p&gt;อาคาร 3&lt;/p&gt;&quot; &gt;&gt; contact.html
git commit -am &quot;ใส่เบอร์โทรจริง&quot;">
    <div class="code-header">
        <span class="code-lang">ถอยกลับเมื่อไม่แน่ใจ</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git merge fix/phone
git status -s

git merge --abort
git status
cat contact.html
git branch</pre>
</div>
                <p>กล่องสุดท้ายค้างไว้ให้แก้เอง สองกิ่งต่างเพิ่มกิจกรรมใหม่ และงานต้องการ<strong>ทั้งสองกิจกรรม</strong>:</p>
<div class="code-window" data-run-git data-setup="git init
echo &quot;กิจกรรมในงาน&quot; &gt; activities.txt
echo &quot;- เขียนเว็บ&quot; &gt;&gt; activities.txt
git add . &amp;&amp; git commit -m &quot;เพิ่มรายการกิจกรรม&quot;
git switch -c feature/games
echo &quot;- แข่งเกมพิมพ์เร็ว&quot; &gt;&gt; activities.txt
git commit -am &quot;เพิ่มแข่งเกม&quot;
git switch main
echo &quot;- ถ่ายภาพกับหุ่นยนต์&quot; &gt;&gt; activities.txt
git commit -am &quot;เพิ่มถ่ายภาพ&quot;">
    <div class="code-header">
        <span class="code-lang">ฝึกแก้เอง: เก็บทั้งสองฝั่ง</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git merge feature/games
cat activities.txt</pre>
</div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> คลิกไฟล์ <code class="inline-code">activities.txt</code> ใต้ Terminal ลบเครื่องหมาย 3 เส้น เก็บทั้งสองรายการ แล้วบันทึก จากนั้นพิมพ์ <code class="inline-code">git add activities.txt</code> และ <code class="inline-code">git commit --no-edit</code> เองใน Terminal</div>
                <h4 class="topic-title" id="topic-5-4">เรื่องที่ 5.4: ลดการชนกันในทีม</h4>
                <ul style="margin-left: 20px; line-height: 1.8;"><li><strong>แบ่งงานตามไฟล์หรือหน้า</strong> และบอกทีมก่อนแก้ไฟล์ที่ใช้ร่วมกัน เช่น เมนูและ <code class="inline-code">style.css</code></li><li><strong>กิ่งอายุสั้น</strong> รวมบ่อย ๆ ยิ่งแยกนานยิ่งชนมาก</li><li><strong>แก้เฉพาะเรื่องของตน</strong> ไม่จัดย่อหน้าใหม่ทั้งไฟล์ เพราะ Git จะเห็นว่าแก้ทุกบรรทัด</li></ul>
                <div class="error-alert-box"><span class="error-title">💡 ไม่ชนกัน ไม่ได้แปลว่าถูกต้อง</span> Git เทียบเฉพาะข้อความ ไม่เข้าใจเนื้อหา เช่น คนหนึ่งลบหน้าเว็บ อีกคนเพิ่มลิงก์ไปหน้านั้นในไฟล์อื่น รวมได้โดยไม่มี Conflict แต่ลิงก์เสีย จึงต้องเปิดเว็บตรวจหลังรวมทุกครั้ง</div>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://git-scm.com/book/en/v2/Git-Branching-Basic-Branching-and-Merging" target="_blank" rel="noopener">Git: Basic Merge Conflicts</a> · <a href="https://code.visualstudio.com/docs/sourcecontrol/overview" target="_blank" rel="noopener">VS Code: Source Control</a></div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน</h3>
                <p>ขั้นที่ 1–3 ทำคนเดียวใน <code class="inline-code">team-web</code> ขั้นที่ 4–6 จับคู่กับเว็บงานเปิดบ้านที่เตรียมไว้</p>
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
                        <p>ต้องไม่มีงานค้าง ชื่อเป็นของเรา และอยู่ที่ <code class="inline-code">main</code> <strong>ห้ามเริ่ม merge ขณะมีงานค้าง</strong> เพราะจะแยกยากว่าอะไรมาจากไหน</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>สร้าง Conflict ด้วยตัวเอง (25 นาที)</strong>
                        <p>เราจะแก้ข้อความใต้หัวข้อของ <code class="inline-code">index.html</code> <strong>บรรทัดเดียวกัน</strong>ในสองกิ่ง เริ่มจากกิ่งใหม่ เปลี่ยนเป็นคำโปรยของแผนก:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch -c feature/slogan
# แก้ข้อความใน index.html แล้วบันทึกไฟล์
git commit -am "เปลี่ยนคำโปรยหน้าแรก"</pre>
</div>
                        <p>กลับไป <code class="inline-code">main</code> แก้บรรทัดเดิมเป็นอีกข้อความหนึ่ง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch main
# แก้บรรทัดเดียวกันเป็นข้อความอื่น แล้วบันทึกไฟล์
git commit -am "ปรับข้อความหน้าแรก"
git merge feature/slogan</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Auto-merging index.html
CONFLICT (content): Merge conflict in index.html
Automatic merge failed; fix conflicts and then commit the result.</pre>
</div>
                        <p>อย่าเพิ่งแก้ ให้สำรวจก่อน แล้วจดว่าแต่ละคำสั่งบอกอะไร:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git status
git diff --check
git commit -m "ลองบันทึก"</pre>
</div>
                        <p>คำสั่งสุดท้ายต้อง<strong>ไม่สำเร็จ</strong> เพราะ Git ไม่ยอมให้บันทึกขณะยังชนกัน เปิด <code class="inline-code">index.html</code> ใน VS Code ดูเครื่องหมายและสีของสองฝั่ง แล้วถอยกลับ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git merge --abort
git status</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>รวมสำเร็จ ไม่ชนกัน</strong> — แก้คนละบรรทัด หรือลืม commit ในกิ่งใดกิ่งหนึ่ง ดูด้วย <code class="inline-code">git log --oneline --graph --all -5</code></li>
                                <li><strong><code class="inline-code">Already up to date</code></strong> — ยังอยู่ใน <code class="inline-code">feature/slogan</code> ให้ <code class="inline-code">git switch main</code> ก่อน</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>แก้ด้วย VS Code (20 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git merge feature/slogan
code index.html</pre>
</div>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>กด <strong>Accept Both Changes</strong> แล้วดูผล</li>
                            <li>ปรับข้อความให้อ่านแล้วเป็นเรื่องเดียวกัน ไม่ซ้ำความ</li>
                            <li>ตรวจว่าไม่มีเครื่องหมายเหลือ แล้วบันทึกไฟล์</li>
                        </ol>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git diff --check
git add index.html
git status
git commit --no-edit
git log --oneline --graph -4</pre>
</div>
                        <p><code class="inline-code">git diff --check</code> ต้องไม่แสดงอะไร และ <code class="inline-code">git status</code> ต้องขึ้น <code class="inline-code">All conflicts fixed but you are still merging</code> ก่อน commit เปิดเว็บตรวจ แล้วเก็บงาน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git branch -d feature/slogan
git tag v0.4</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ไม่เห็นปุ่ม Accept</strong> — ปุ่มเป็นตัวอักษรเล็กเหนือบรรทัด <code class="inline-code">&lt;&lt;&lt;&lt;&lt;&lt;&lt;</code> ถ้าไม่มีให้ลบด้วยมือ ผลเหมือนกัน</li>
                                <li><strong>commit ไปแล้วแต่ยังมีเครื่องหมายในหน้าเว็บ</strong> — แก้ไฟล์แล้ว commit ใหม่ได้ตามปกติ</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>รับงานเปิดบ้าน (10 นาที)</strong>
                        <p><strong>สถานการณ์:</strong> ต้น มายด์ และบอสช่วยกันทำเว็บงานเปิดบ้าน แต่ทำพร้อมกันโดยไม่ได้คุยกัน เหลือ 4 กิ่งที่ยังไม่ได้รวม คู่ของเรารับหน้าที่รวมงาน</p>
                        <p>ดาวน์โหลด <a href="assets/lab/unit05-conflict-lab.zip" download>unit05-conflict-lab.zip</a> คลิกขวา เลือก <strong>Extract All</strong> ไปไว้ใน Documents แล้วเข้าโฟลเดอร์ที่มี <code class="inline-code">index.html</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git status
git config user.name "ชื่อของฉัน"
git config user.email "nickname@example.com"
git branch
git log --oneline --graph --all</pre>
</div>
                        <p>ต้องเห็น 5 กิ่ง เปิดอ่าน <code class="inline-code">meeting.txt</code> (บันทึกการประชุม) ก่อนเริ่ม เพราะเป็นข้อมูลที่ใช้ตัดสินใจ</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>จัดการทั้ง 4 กิ่ง (40 นาที)</strong>
                        <p>ทำ<strong>ทีละกิ่งตามลำดับ</strong> สลับกันเป็นคนพิมพ์ 2 กิ่งต่อคน อีกคนเป็นผู้ตรวจ ก่อนแก้แต่ละกิ่งให้เติมตารางนี้:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="26%">กิ่ง</th><th width="20%">ไฟล์ใดชนกัน</th><th width="26%">แต่ละฝั่งต้องการอะไร</th><th>ตัดสินใจอย่างไร เพราะอะไร</th></tr>
                    <tr><td>1. <code class="inline-code">fix/date</code></td><td></td><td></td><td></td></tr>
                    <tr><td>2. <code class="inline-code">feature/games</code></td><td></td><td></td><td></td></tr>
                    <tr><td>3. <code class="inline-code">style/big-title</code></td><td></td><td></td><td></td></tr>
                    <tr><td>4. <code class="inline-code">cleanup/map</code></td><td></td><td></td><td></td></tr>
                </table>
                        <p>คำสั่งของแต่ละกิ่ง (เปลี่ยนชื่อกิ่งและชื่อไฟล์):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git merge fix/date
git status
# แก้ไฟล์ บันทึก แล้วเปิดเว็บดู
git diff --check
git add index.html
git commit --no-edit</pre>
</div>
                        <p><strong>กิ่งที่ 4 ต่างจากกิ่งอื่น</strong> จะขึ้น <code class="inline-code">CONFLICT (modify/delete)</code> และไม่มีเครื่องหมายในไฟล์ ให้ดู <code class="inline-code">git show cleanup/map</code> ว่ากิ่งนี้ทำอะไรบ้าง เทียบกับบันทึกการประชุม แล้วตัดสินใจว่าควรรวมหรือไม่</p>
                        <p><strong>ตรวจรับงาน:</strong> เปิดเว็บแล้วเช็กให้ครบ</p>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li>วันที่และเวลาตรงกับบันทึกการประชุม</li>
                            <li>กิจกรรมครบ 4 รายการ</li>
                            <li>หัวข้อมีสีและขนาดตามที่ประชุม</li>
                            <li>กดเมนูได้ครบทั้ง 3 หน้า จากทุกหน้า</li>
                            <li>ไม่มีเครื่องหมาย <code class="inline-code">&lt;&lt;&lt;&lt;&lt;&lt;&lt;</code> <code class="inline-code">=======</code> <code class="inline-code">&gt;&gt;&gt;&gt;&gt;&gt;&gt;</code> ในหน้าเว็บ</li>
                        </ul>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">Merging is not possible because you have unmerged files</code></strong> — กิ่งก่อนหน้ายังไม่เสร็จ ให้ add และ commit ก่อน</li>
                                <li><strong>แก้จนสับสน</strong> — <code class="inline-code">git merge --abort</code> แล้วเริ่มกิ่งนั้นใหม่ กิ่งที่รวมเสร็จแล้วไม่กระทบ</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>ตั้งข้อตกลงของทีม (15 นาที)</strong>
                        <p>เมื่อเสร็จแล้วติดป้าย และดูการรวมทั้งหมด:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git tag v1.0
git log --merges --oneline
git status</pre>
</div>
                        <p>รวมกลุ่มตามทีมโครงงาน แล้วตกลงกัน 3 ข้อเพื่อลดการชนกัน เช่น ใครดูแลไฟล์ใด จะบอกกันอย่างไรก่อนแก้ไฟล์ร่วม และเมื่อชนกันใครตัดสิน เขียนเก็บไว้ใช้ตอนขึ้น GitHub สัปดาห์หน้า</p>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">Conflict เกิดเมื่อใด</summary><p style="margin:8px 0 0;">เมื่อสองกิ่งแก้จุดเดียวกันหรือบรรทัดติดกันคนละแบบ หรือฝั่งหนึ่งลบไฟล์ที่อีกฝั่งแก้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ส่วนที่อยู่ใต้ <code class="inline-code">&lt;&lt;&lt;&lt;&lt;&lt;&lt; HEAD</code> เป็นของกิ่งใด</summary><p style="margin:8px 0 0;">กิ่งที่เรายืนอยู่ตอนสั่ง merge</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">แก้ไฟล์เสร็จแล้วต้องสั่งอะไรต่อ</summary><p style="margin:8px 0 0;"><code class="inline-code">git add ไฟล์</code> เพื่อบอกว่าแก้แล้ว ตามด้วย <code class="inline-code">git commit --no-edit</code></p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">รวมแล้วชนหลายจุดและไม่แน่ใจ ทำอย่างไร</summary><p style="margin:8px 0 0;"><code class="inline-code">git merge --abort</code> กลับไปก่อนรวม แล้วคุยกับคนที่แก้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">รวมได้โดยไม่มี Conflict ต้องตรวจเว็บอีกไหม</summary><p style="margin:8px 0 0;">ต้องตรวจ เพราะ Git เทียบแค่ข้อความ ไม่รู้ว่าเว็บทำงานถูกหรือไม่</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 5: บันทึกการแก้ Conflict</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานคู่จากขั้นที่ 4–6 และงานเดี่ยวจากขั้นที่ 2–3 ส่งก่อนเรียนสัปดาห์ที่ 8:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>งานคู่:</strong> ZIP ของเว็บงานเปิดบ้านที่จัดการครบ 4 กิ่งแล้ว มี Tag <code class="inline-code">v1.0</code></li>
                    <li><strong>งานคู่:</strong> ตารางการตัดสินใจครบ 4 กิ่ง พร้อมเหตุผลที่อ้างอิงบันทึกการประชุม</li>
                    <li><strong>งานเดี่ยว:</strong> ZIP ของ <code class="inline-code">team-web</code> ที่มี Merge commit จากการแก้ Conflict และ Tag <code class="inline-code">v0.4</code></li>
                    <li><strong>ทีมโครงงาน:</strong> ข้อตกลง 3 ข้อ</li>
                    <li>สร้าง ZIP ด้วยวิธีเดียวกับ<a href="unit02.php#workshop">หน่วยที่ 2</a> เพื่อให้ประวัติติดไปด้วย</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• จัดการครบ 4 กิ่ง ไม่มีเครื่องหมายเหลือ และเว็บผ่านรายการตรวจรับ (2 คะแนน)</li>
                    <li>• อธิบายเหตุผลการตัดสินใจได้ครบ (1 คะแนน)</li>
                    <li>• งานเดี่ยวแก้ Conflict และบันทึกได้ถูกต้อง (1 คะแนน)</li>
                    <li>• ข้อตกลงของทีมชัดเจน นำไปใช้ได้ (1 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/git-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/git-runner.js"); ?>"></script>
</body>

</html>
