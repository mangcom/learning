<?php
$base_dir = "../";
$active_nav = "git";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 1: DevOps และการทำงานเป็นทีม</title>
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
            <h2>หน่วยที่ 1: DevOps และการทำงานเป็นทีม</h2>
            <p>สัปดาห์ที่ 1 | เวลาเรียน 3 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 2 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p>เมื่อหลายคนทำงานชิ้นเดียวกัน ปัญหาใหญ่ไม่ใช่การเขียนโค้ด แต่คือ <strong>ไฟล์ไหนล่าสุด ใครแก้อะไร และจะรวมงานกันอย่างไร</strong></p>
                    <p><strong>DevOps</strong> คือวิธีทำงานที่ให้คนพัฒนา คนทดสอบ และคนดูแลระบบช่วยกันตั้งแต่ต้นจนจบ โดยใช้เครื่องมืออย่าง Git, GitHub และ Docker ช่วย</p>
                    <p>ตลอดวิชานี้ แต่ละทีมจะทำงานชิ้นเดียวคือ <strong>เว็บแนะนำแผนกวิชา</strong> แล้วเพิ่มความสามารถทีละหน่วย</p>
                </div>
            </section>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายปัญหาของการส่งไฟล์ไปมาในทีมได้<br>2. อธิบายความหมายและวงจรของ DevOps ได้<br>3. บอกหน้าที่ของ Git, GitHub และ Docker ได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. ใช้ Terminal จำลองบันทึกและกู้ไฟล์ด้วย Git ได้<br>2. วางแผนโครงงาน แบ่งบทบาท และเขียนข้อตกลงของทีมได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. รับฟังความเห็นและรับผิดชอบงานส่วนของตนเอง<br>2. เห็นความสำคัญของการบันทึกประวัติการทำงาน</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 1</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-1-1">เรื่องที่ 1.1: ทำไมส่งไฟล์กันไปมาแล้วงานพัง</a></li>
                    <li><a href="#topic-1-2">เรื่องที่ 1.2: DevOps คืออะไร</a></li>
                    <li><a href="#topic-1-3">เรื่องที่ 1.3: วงจร DevOps 8 ขั้น</a></li>
                    <li><a href="#topic-1-4">เรื่องที่ 1.4: เครื่องมือที่จะใช้ในวิชานี้</a></li>
                    <li><a href="#topic-1-5">เรื่องที่ 1.5: ทำงานพร้อมกันโดยไม่ทับงานเพื่อน</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: จากส่งไฟล์แบบเดิม สู่แผนงานของทีม (5 ขั้นตอน)</a></li>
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

                <h4 class="topic-title" id="topic-1-1">เรื่องที่ 1.1: ทำไมส่งไฟล์กันไปมาแล้วงานพัง</h4>
                <p>ลองนึกถึงงานกลุ่มที่ผ่านมา เพื่อนส่งไฟล์ในแชต เราแก้แล้วส่งกลับ อีกคนแก้จากไฟล์เก่า สุดท้ายไม่รู้ว่าไฟล์ไหนใช้ได้:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit01-files-vs-git.svg" alt="ด้านซ้ายมีไฟล์ชื่อ web_final หลายรุ่นปนกัน ด้านขวาใช้ Git มีประวัติบอกว่าใครแก้อะไรเมื่อไร" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 1.1:</strong> งานเดียวกัน ทำงานคนละวิธี
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="45%">ปัญหา</th><th>ระบบควบคุมเวอร์ชันช่วยอย่างไร</th></tr>
                    <tr><td>มีไฟล์หลายรุ่น ไม่รู้ว่าอันไหนล่าสุด</td><td>มีโฟลเดอร์เดียว Git เก็บทุกรุ่นไว้ในประวัติ</td></tr>
                    <tr><td>ไม่รู้ว่าใครแก้บรรทัดไหน</td><td>ทุกการบันทึกมีชื่อ เวลา และเหตุผล</td></tr>
                    <tr><td>บันทึกทับแล้วของเดิมหาย</td><td>ย้อนกลับไปรุ่นก่อนได้</td></tr>
                    <tr><td>รวมงานด้วยมือ ตกหล่นบ่อย</td><td>Git ช่วยรวม และเตือนเมื่อแก้จุดเดียวกัน</td></tr>
                </table>
                <p>โปรแกรมที่เก็บประวัติของไฟล์แบบนี้เรียกว่า <strong>ระบบควบคุมเวอร์ชัน (Version Control System)</strong> ตัวที่นิยมที่สุดคือ <strong>Git</strong> ลองดูว่ามันช่วยอย่างไรเมื่อมีคนทำไฟล์หาย ยังไม่ต้องจำคำสั่ง แค่สังเกตผล:</p>
<div class="code-window" data-run-git data-setup="git init
echo &quot;&lt;h1&gt;แผนกเทคโนโลยีสารสนเทศ&lt;/h1&gt;&quot; &gt; index.html
echo &quot;&lt;p&gt;เปิดรับสมัครนักเรียนใหม่&lt;/p&gt;&quot; &gt;&gt; index.html
git add .
git commit -m &quot;สร้างหน้าแรก&quot;">
    <div class="code-header">
        <span class="code-lang">ไฟล์ถูกเขียนทับ แล้วกู้คืนด้วย Git</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># 1) ดูเนื้อหาที่บันทึกไว้แล้ว
cat index.html
# 2) เพื่อนเผลอเขียนทับทั้งไฟล์
echo "อุ๊ย ผิดไฟล์" &gt; index.html
cat index.html
# 3) ถาม Git ว่าอะไรเปลี่ยนไป
git status
git diff
# 4) กู้ไฟล์กลับมา
git restore index.html
cat index.html</pre>
</div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> พิมพ์ <code class="inline-code">rm index.html</code> เพื่อลบไฟล์ ใช้ <code class="inline-code">ls</code> ดูว่าหายจริง แล้วกู้คืนด้วย <code class="inline-code">git restore index.html</code></div>
                <h4 class="topic-title" id="topic-1-2">เรื่องที่ 1.2: DevOps คืออะไร</h4>
                <p>คำว่า DevOps มาจาก <strong>Dev</strong>elopment (พัฒนา) รวมกับ <strong>Op</strong>eration<strong>s</strong> (ดูแลระบบ) แต่เดิมสองฝ่ายนี้ทำงานแยกกัน ฝ่ายพัฒนาอยากเพิ่มของใหม่เร็ว ๆ ฝ่ายดูแลระบบอยากให้ระบบนิ่ง จึงมักโทษกันเมื่อเกิดปัญหา</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="16%">วิธีทำงาน</th><th width="44%">ทำอย่างไร</th><th>ผลที่ได้</th></tr>
                    <tr><td><strong>แบบเดิม</strong></td><td>ทำทีละฝ่าย เสร็จแล้วส่งต่อ</td><td>เจอปัญหาตอนท้าย แก้ยาก ส่งงานช้า</td></tr>
                    <tr><td><strong>Agile</strong></td><td>แบ่งงานเป็นรอบสั้น ๆ ให้ผู้ใช้ดูบ่อย ๆ</td><td>ปรับงานตามผู้ใช้ได้เร็ว แต่การติดตั้งอาจยังช้า</td></tr>
                    <tr><td><strong>DevOps</strong></td><td>ทุกฝ่ายร่วมกันตั้งแต่วางแผนถึงดูแล และให้เครื่องทำงานซ้ำ ๆ แทน</td><td>ส่งงานได้บ่อย เจอปัญหาเร็ว แก้เร็ว</td></tr>
                </table>
                <p><strong>DevOps ไม่ใช่ชื่อโปรแกรม</strong> แต่ประกอบด้วย 3 อย่างที่ต้องไปด้วยกัน คือ <strong>คน</strong> (ร่วมมือกัน) <strong>วิธีทำงาน</strong> (ข้อตกลงที่ทุกคนทำเหมือนกัน) และ <strong>เครื่องมือ</strong> (ช่วยให้เร็วและผิดพลาดน้อย)</p>
                <h4 class="topic-title" id="topic-1-3">เรื่องที่ 1.3: วงจร DevOps 8 ขั้น</h4>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit01-devops-loop.svg" alt="วงจรรูปเลขแปดแนวนอน ฝั่ง Dev มี Plan Code Build Test ฝั่ง Ops มี Release Deploy Operate Monitor แล้ววนกลับไป Plan" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 1.2:</strong> วงจรการทำงานแบบ DevOps
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="18%">ขั้น</th><th width="58%">ตัวอย่างในเว็บแนะนำแผนก</th><th>เรียนในหน่วยที่</th></tr>
                    <tr><td>1. Plan</td><td>ตกลงว่าจะมีหน้าใดบ้าง ใครทำ</td><td>8</td></tr>
                    <tr><td>2. Code</td><td>เขียน HTML และ CSS แล้วบันทึกด้วย Git</td><td>2–7</td></tr>
                    <tr><td>3. Build</td><td>รวมเว็บเป็น Docker Image</td><td>9–10</td></tr>
                    <tr><td>4. Test</td><td>ตรวจว่าลิงก์ไม่เสีย หน้าเว็บเปิดได้</td><td>11</td></tr>
                    <tr><td>5. Release</td><td>ตั้งเลขรุ่น เช่น v1.0.0</td><td>12</td></tr>
                    <tr><td>6. Deploy</td><td>นำเว็บขึ้นอินเทอร์เน็ต</td><td>11</td></tr>
                    <tr><td>7. Operate</td><td>ดูแลให้เปิดได้ตลอด</td><td>10</td></tr>
                    <tr><td>8. Monitor</td><td>รับฟังผู้ใช้ จดสิ่งที่ต้องแก้</td><td>8, 12</td></tr>
                </table>
                <h4 class="topic-title" id="topic-1-4">เรื่องที่ 1.4: เครื่องมือที่จะใช้ในวิชานี้</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="20%">เครื่องมือ</th><th width="50%">หน้าที่</th><th>เปรียบเหมือน</th></tr>
                    <tr><td><strong>Git</strong></td><td>เก็บประวัติของไฟล์ในเครื่องเรา ใช้ได้โดยไม่ต้องมีอินเทอร์เน็ต</td><td>สมุดจดที่ย้อนดูทุกหน้าได้</td></tr>
                    <tr><td><strong>GitHub</strong></td><td>เว็บไซต์เก็บงานจาก Git ให้ทีมใช้ร่วมกัน ตรวจงาน และวางแผน</td><td>ห้องทำงานกลางของทีม</td></tr>
                    <tr><td><strong>Docker</strong></td><td>รวมโปรแกรมกับสิ่งที่ต้องใช้ไว้ใน Container เปิดเครื่องไหนก็เหมือนกัน</td><td>กล่องอาหารที่มีช้อนส้อมครบ</td></tr>
                    <tr><td><strong>GitHub Actions</strong></td><td>ตรวจงานและนำขึ้นเว็บให้อัตโนมัติ</td><td>ผู้ช่วยที่ตรวจงานทุกครั้ง</td></tr>
                </table>
                <div class="error-alert-box"><span class="error-title">⚠️ เข้าใจผิดบ่อย</span> Git กับ GitHub ไม่ใช่สิ่งเดียวกัน Git เป็น<strong>โปรแกรม</strong>ในเครื่อง ส่วน GitHub เป็น<strong>เว็บไซต์</strong>ที่รับฝากงานซึ่งทำด้วย Git</div>
                <h4 class="topic-title" id="topic-1-5">เรื่องที่ 1.5: ทำงานพร้อมกันโดยไม่ทับงานเพื่อน</h4>
                <p>จุดเด่นของ Git คือแต่ละคนแยกไปทำงานใน <strong>Branch</strong> (กิ่ง) ของตัวเอง แล้วค่อยรวมกัน ดูตัวอย่างที่ต้นกับมายด์ทำงานพร้อมกัน สังเกตเส้นในช่อง “ประวัติของ Repository” ว่าแยกออกและกลับมารวมกันตรงไหน:</p>
<div class="code-window" data-run-git data-setup="git init
git config user.name &quot;ต้น&quot;
echo &quot;&lt;h1&gt;แผนกเทคโนโลยีสารสนเทศ&lt;/h1&gt;&quot; &gt; index.html
git add .
git commit -m &quot;สร้างหน้าแรก&quot;">
    <div class="code-header">
        <span class="code-lang">ต้นกับมายด์ทำงานพร้อมกัน แล้วรวมงาน</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># มายด์แยกกิ่งไปทำหน้าติดต่อ
git switch -c mind-contact
git config user.name "มายด์"
echo "&lt;h1&gt;ติดต่อแผนก&lt;/h1&gt;" &gt; contact.html
git add contact.html
git commit -m "เพิ่มหน้าติดต่อ"

# ระหว่างนั้น ต้นแก้หน้าแรกในกิ่งหลัก
git switch main
git config user.name "ต้น"
echo "&lt;p&gt;ยินดีต้อนรับ&lt;/p&gt;" &gt;&gt; index.html
git commit -am "เพิ่มข้อความต้อนรับ"

# รวมงานของมายด์เข้ากิ่งหลัก
git merge mind-contact
ls
git log --oneline --graph</pre>
</div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> พิมพ์ <code class="inline-code">git blame index.html</code> เพื่อดูว่าใครเขียนแต่ละบรรทัด และ <code class="inline-code">cat contact.html</code> เพื่อดูงานของมายด์</div>
                <p>เครื่องมือช่วยรวมงานได้ แต่ทีมยังต้อง <strong>คุยกัน</strong> ว่าใครทำส่วนไหน ในวิชานี้แต่ละทีมมี 3–4 คน และมีบทบาทหมุนเวียนกันทุก 4 สัปดาห์:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="30%">บทบาท</th><th>หน้าที่</th></tr>
                    <tr><td>หัวหน้าทีม</td><td>แบ่งงาน ติดตามว่าใครติดปัญหา</td></tr>
                    <tr><td>ผู้ดูแล Repository</td><td>ดูแลกิ่งหลักให้ใช้งานได้เสมอ</td></tr>
                    <tr><td>ผู้ตรวจงาน</td><td>เปิดดูและทดลองงานเพื่อนก่อนรวม</td></tr>
                    <tr><td>ผู้ดูแลเอกสาร</td><td>เขียน README และบันทึกข้อตกลง (ทีม 3 คนให้หัวหน้าทีมทำ)</td></tr>
                </table>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://git-scm.com/book/en/v2/Getting-Started-About-Version-Control" target="_blank" rel="noopener">Git: About Version Control</a> · <a href="https://docs.github.com/en/get-started/start-your-journey/about-github-and-git" target="_blank" rel="noopener">GitHub: About GitHub and Git</a></div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน</h3>
                <p>แบ่งทีมละ 3–4 คน ทีมนี้จะทำงานด้วยกันตลอดเทอม เวลารวม 2 ชั่วโมง</p>
                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>ลองทำงานแบบเดิม (25 นาที)</strong>
                        <p>ให้คนหนึ่งสร้างไฟล์ <code class="inline-code">index.html</code> ด้วย VS Code หรือ Notepad ตามนี้ แล้วส่งให้ทุกคนในทีมทางแชตหรือแฟลชไดรฟ์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">index.html</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>&lt;!DOCTYPE html&gt;
&lt;html lang="th"&gt;
&lt;head&gt;
  &lt;meta charset="utf-8"&gt;
  &lt;title&gt;แผนกเทคโนโลยีสารสนเทศ&lt;/title&gt;
&lt;/head&gt;
&lt;body&gt;
  &lt;h1&gt;แผนกเทคโนโลยีสารสนเทศ&lt;/h1&gt;
  &lt;p&gt;ข้อความแนะนำแผนก&lt;/p&gt;
&lt;/body&gt;
&lt;/html&gt;</pre>
</div>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>ทุกคนแก้<strong>พร้อมกัน</strong> 5 นาทีโดยไม่คุยกัน คนที่ 1 เปลี่ยนหัวข้อ คนที่ 2 เขียนข้อความแนะนำ คนที่ 3 เพิ่มรายชื่อวิชา คนที่ 4 เปลี่ยนหัวข้อ<strong>เหมือนคนที่ 1</strong></li>
                            <li>ส่งไฟล์กลับให้คนเดียว แล้วรวมเป็นไฟล์เดียวด้วยมือ จับเวลาไว้</li>
                            <li>เปิดไฟล์ที่รวมแล้วในเบราว์เซอร์ ตรวจว่างานของใครหายไป</li>
                        </ol>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>วิเคราะห์ปัญหาที่เจอ (15 นาที)</strong>
                        <p>คัดลอกตารางนี้ลงในเอกสารของทีม แล้วเติมจากสิ่งที่<strong>เจอจริง</strong>อย่างน้อย 3 ข้อ:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th>ปัญหา</th><th>ผลที่ตามมา</th><th>เครื่องมือหรือข้อตกลงที่ช่วยได้</th></tr>
                    <tr><td>(ตัวอย่าง) หัวข้อมี 2 แบบ ไม่รู้ใช้ของใคร</td><td>ต้องถามกัน เสียเวลา 5 นาที</td><td>Git เตือนว่าแก้จุดเดียวกัน ให้ทีมเลือก</td></tr>
                    <tr><td></td><td></td><td></td></tr>
                    <tr><td></td><td></td><td></td></tr>
                    <tr><td></td><td></td><td></td></tr>
                </table>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>ทำงานเดียวกันด้วย Git ในหน้าเว็บ (30 นาที)</strong>
                        <p>แต่ละคนทำในเครื่องของตัวเอง กดรันกล่องนี้ก่อน โดยเปลี่ยน <code class="inline-code">ชื่อของฉัน</code> เป็นชื่อเล่นจริง:</p>
<div class="code-window" data-run-git data-setup="git init
git config user.name &quot;ครู&quot;
echo &quot;&lt;h1&gt;แผนกเทคโนโลยีสารสนเทศ&lt;/h1&gt;&quot; &gt; index.html
echo &quot;&lt;p&gt;ข้อความแนะนำแผนก&lt;/p&gt;&quot; &gt;&gt; index.html
git add .
git commit -m &quot;สร้างหน้าแรก&quot;">
    <div class="code-header">
        <span class="code-lang">สนามฝึกของฉัน</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git config user.name "ชื่อของฉัน"
git log --oneline
git status</pre>
</div>
                        <p>จากนั้นทำต่อใน Terminal จำลองทีละข้อ:</p>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>คลิก <code class="inline-code">index.html</code> ในช่อง “ไฟล์ในโฟลเดอร์” แก้ข้อความแนะนำแผนก แล้วกด <strong>บันทึก</strong></li>
                            <li>พิมพ์ <code class="inline-code">git diff</code> บรรทัดที่ขึ้นต้นด้วย <code class="inline-code">-</code> คือของเดิม และ <code class="inline-code">+</code> คือของใหม่</li>
                            <li>พิมพ์ <code class="inline-code">git add index.html</code> แล้วสังเกตว่าไฟล์ย้ายไปอยู่ช่องที่ 2</li>
                            <li>พิมพ์ <code class="inline-code">git commit -m "แก้ข้อความแนะนำ"</code> ไฟล์ย้ายไปอยู่ช่องที่ 3</li>
                            <li>พิมพ์ <code class="inline-code">git log</code> ต้องเห็นชื่อของตัวเอง แล้ว<strong>จับภาพหน้าจอ</strong>เก็บไว้ส่งงาน</li>
                        </ol>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">nothing to commit</code></strong> — ยังไม่ได้กดบันทึกไฟล์ หรือแก้แล้วเหมือนเดิม</li>
                                <li><strong><code class="inline-code">no changes added to commit</code></strong> — ลืมสั่ง <code class="inline-code">git add</code> ก่อน</li>
                                <li><strong><code class="inline-code">command not found</code></strong> — สะกดผิด หรือลืมเว้นวรรคหลัง <code class="inline-code">git</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>ตั้งทีมและวางแผนเว็บ (35 นาที)</strong>
                        <p>สร้างเอกสารชื่อ <code class="inline-code">team-plan</code> ใน Google Docs หรือ Word หน่วยที่ 2 จะย้ายเข้า Git ใช้โครงนี้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">แผนงานของทีม</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ชื่อทีม:
สมาชิกและบทบาท
  1. ................ หัวหน้าทีม
  2. ................ ผู้ดูแล Repository
  3. ................ ผู้ตรวจงาน
  4. ................ ผู้ดูแลเอกสาร

เว็บของเราแนะนำ: แผนก ................
ผู้ใช้คือใคร: ................

หน้าเว็บที่จะมี                 ผู้รับผิดชอบ
  index.html    หน้าแรก        ................
  courses.html  วิชาที่เรียน      ................
  works.html    ผลงานนักเรียน   ................
  contact.html  ติดต่อแผนก      ................

ข้อตกลงของทีม (อย่างน้อย 3 ข้อ)
  1. คุยงานกันทาง ................ และตอบภายใน ................
  2. ถ้าติดปัญหาเกิน ................ ให้บอกทีม
  3. ................</pre>
</div>
                        <p>ใช้ชื่อไฟล์เป็น<strong>ภาษาอังกฤษตัวพิมพ์เล็ก ไม่เว้นวรรค</strong> เพราะใช้ในที่อยู่เว็บได้ทุกระบบ และอย่าใส่ข้อมูลส่วนตัว เช่น เบอร์โทรหรือเลขบัตรประชาชนของนักเรียน ลงในเว็บ</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>ตรวจความพร้อมของเครื่อง (15 นาที)</strong>
                        <p>เปิด <strong>PowerShell</strong> แล้วพิมพ์ทีละบรรทัด:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git --version
code --version</pre>
</div>
                        <p>ถ้าขึ้นเลขรุ่น แสดงว่าพร้อมสำหรับสัปดาห์หน้า ถ้าไม่รู้จักคำสั่ง ให้จดหมายเลขเครื่องแจ้งครู และดาวน์โหลดได้ที่ <a href="https://git-scm.com/downloads" target="_blank" rel="noopener">git-scm.com</a> กับ <a href="https://code.visualstudio.com/" target="_blank" rel="noopener">code.visualstudio.com</a></p>
                        <p>ก่อนเลิกเรียน แต่ละทีมเล่า 1 นาที: ปัญหาที่หนักที่สุดในขั้นที่ 1 และข้อตกลงที่จะช่วยแก้</p>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">DevOps คือชื่อโปรแกรมใช่หรือไม่</summary><p style="margin:8px 0 0;">ไม่ใช่ เป็นวิธีทำงานที่รวมคน วิธีทำงาน และเครื่องมือเข้าด้วยกัน</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">Git กับ GitHub ต่างกันอย่างไร</summary><p style="margin:8px 0 0;">Git เป็นโปรแกรมเก็บประวัติไฟล์ในเครื่อง GitHub เป็นเว็บไซต์ที่ให้ทีมเก็บและทำงานร่วมกัน</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ขั้น Monitor อยู่ท้ายวงจร แล้วทำอะไรต่อ</summary><p style="margin:8px 0 0;">นำสิ่งที่พบไปวางแผนรอบใหม่ในขั้น Plan วงจรจึงไม่สิ้นสุด</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ถ้าเพื่อนเขียนทับไฟล์ที่บันทึกใน Git แล้ว ทำอย่างไร</summary><p style="margin:8px 0 0;">ใช้ <code class="inline-code">git restore ชื่อไฟล์</code> เพื่อนำรุ่นที่บันทึกไว้กลับมา</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ใช้ Git แล้วยังต้องคุยกันในทีมหรือไม่</summary><p style="margin:8px 0 0;">ต้องคุย Git บอกได้ว่าแก้จุดเดียวกัน แต่ทีมต้องเป็นคนเลือกว่าจะใช้แบบไหน</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 1: แผนงานทีมและบทเรียนจากการรวมไฟล์</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> ส่งเอกสารของทีม 1 ฉบับ และภาพหน้าจอของทุกคน ก่อนเรียนสัปดาห์ที่ 2:</p>
                <ul style="margin-left: 20px;">
                    <li>ตารางปัญหาจากขั้นตอนที่ 2 อย่างน้อย 3 ข้อ</li>
                    <li>วงจร DevOps ทั้ง 8 ขั้น พร้อมตัวอย่างจากเว็บของทีม 1 ตัวอย่างต่อขั้น (ไม่ซ้ำกับในบทเรียน)</li>
                    <li>แผนงานจากขั้นตอนที่ 4 ครบทุกช่อง</li>
                    <li><strong>งานเดี่ยว:</strong> ภาพผล <code class="inline-code">git log</code> จากขั้นตอนที่ 3 ที่เห็นชื่อของตนเอง</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• วิเคราะห์ปัญหาจากสิ่งที่เจอจริงและเลือกวิธีแก้ได้เหมาะสม (1 คะแนน)</li>
                    <li>• อธิบายวงจร DevOps ครบ 8 ขั้นพร้อมตัวอย่างของทีม (1 คะแนน)</li>
                    <li>• แผนงาน บทบาท และข้อตกลงครบ (1 คะแนน)</li>
                    <li>• งานเดี่ยว: บันทึกงานด้วย Git ในหน้าเว็บสำเร็จ (1 คะแนน)</li>
                    <li>• ร่วมมือกับทีมและนำเสนอท้ายคาบ (1 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/git-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/git-runner.js"); ?>"></script>
</body>

</html>
