<?php
$base_dir = "../";
$active_nav = "git";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 6: ทำงานร่วมกันผ่าน GitHub</title>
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
            <h2>หน่วยที่ 6: ทำงานร่วมกันผ่าน GitHub</h2>
            <p>สัปดาห์ที่ 8 | เวลาเรียน 3 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 2 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>Git</strong> คือโปรแกรมในเครื่อง ส่วน <strong>GitHub</strong> คือเว็บที่เก็บ Repository ให้ทั้งทีมเข้าถึงได้</p>
                    <p>จำ 3 คำสั่งหลัก: <code class="inline-code">git clone</code> รับงานมาครั้งแรก <code class="inline-code">git push</code> ส่งงานขึ้น และ <code class="inline-code">git pull</code> รับงานใหม่ลงมา</p>
                    <p>เครื่องในห้องใช้ร่วมกันหลายคน จึงต้อง<strong>ตรวจบัญชีที่ค้างอยู่ก่อนเริ่ม และออกจากระบบทุกครั้งก่อนลุก</strong></p>
                </div>
            </section>

            <div class="link-course-box">
                🏠 <strong>เตรียมก่อนเข้าเรียน (ทำที่บ้านหรือในมือถือ)</strong>
                <ul style="margin: 8px 0 0 20px; line-height: 1.8;">
                    <li>สมัครบัญชีที่ <a href="https://github.com/signup" target="_blank" rel="noopener">github.com/signup</a> และยืนยันอีเมลให้เสร็จ ตั้งชื่อผู้ใช้ที่สุภาพ เพราะทุกคนเห็นและใช้ต่อเป็นผลงานได้</li>
                    <li>จำรหัสผ่านให้ได้ และเตรียมมือถือไว้รับรหัสยืนยัน</li>
                </ul>
            </div>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. บอกความต่างของ Git และ GitHub ได้<br>2. อธิบายหน้าที่ของ clone, push, fetch และ pull ได้<br>3. บอกข้อมูลที่ไม่ควรนำขึ้น GitHub ได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. สร้าง Repository ของทีมและเชิญสมาชิกได้<br>2. ส่งและรับงานกับเพื่อนได้<br>3. แก้ปัญหา push ถูกปฏิเสธได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. ออกจากระบบทุกครั้งเมื่อใช้เครื่องร่วมกัน<br>2. ไม่ใช้บัญชีของผู้อื่น</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 6</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-6-1">เรื่องที่ 6.1: Git กับ GitHub</a></li>
                    <li><a href="#topic-6-2">เรื่องที่ 6.2: ส่งงานขึ้นด้วย push</a></li>
                    <li><a href="#topic-6-3">เรื่องที่ 6.3: รับงานด้วย clone และ pull</a></li>
                    <li><a href="#topic-6-4">เรื่องที่ 6.4: เมื่อ push ถูกปฏิเสธ</a></li>
                    <li><a href="#topic-6-5">เรื่องที่ 6.5: ใช้บัญชีอย่างปลอดภัย</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: Repository ของทีม (6 ขั้นตอน)</a></li>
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

                <h4 class="topic-title" id="topic-6-1">เรื่องที่ 6.1: Git กับ GitHub</h4>
                <p>ที่ผ่านมางานอยู่ในเครื่องเราเครื่องเดียว ส่งให้เพื่อนต้องใช้ ZIP และถ้าเครื่องเสียงานก็หาย <strong>Remote Repository</strong> คือ Repository ที่อยู่บนเซิร์ฟเวอร์ ใช้เป็นจุดกลางของทีม:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit06-remote.svg" alt="GitHub อยู่ตรงกลาง เครื่องของต้น มายด์ และบอสต่าง push งานขึ้นไปและ pull งานลงมา" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 6.1:</strong> การแลกงานผ่าน Remote Repository
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="34%">คำสั่ง</th><th width="42%">หน้าที่</th><th>ใช้เมื่อ</th></tr>
                    <tr><td><code class="inline-code">git remote add origin ที่อยู่</code></td><td>บอก Git ว่า Remote อยู่ที่ไหน <code class="inline-code">origin</code> คือชื่อเล่นที่ใช้กันทั่วไป</td><td>ครั้งเดียว</td></tr>
                    <tr><td><code class="inline-code">git push</code></td><td>ส่ง commit ขึ้นไป</td><td>หลัง commit</td></tr>
                    <tr><td><code class="inline-code">git clone ที่อยู่</code></td><td>คัดลอกทั้ง Repository ลงเครื่องใหม่</td><td>ครั้งแรกของเครื่องนั้น</td></tr>
                    <tr><td><code class="inline-code">git fetch</code></td><td>ดูว่ามีอะไรใหม่ ยังไม่เปลี่ยนไฟล์ของเรา</td><td>อยากดูก่อน</td></tr>
                    <tr><td><code class="inline-code">git pull</code></td><td>fetch แล้ว merge เข้ากิ่งที่อยู่</td><td>ก่อนเริ่มงานทุกครั้ง</td></tr>
                </table>
                <h4 class="topic-title" id="topic-6-2">เรื่องที่ 6.2: ส่งงานขึ้นด้วย push</h4>
                <p>สร้าง Repository ว่างในเว็บ GitHub ก่อน แล้วเชื่อมและส่งขึ้นไป ครั้งแรกใส่ <code class="inline-code">-u</code> เพื่อจำคู่กิ่ง ครั้งต่อไปพิมพ์แค่ <code class="inline-code">git push</code>:</p>
<div class="code-window" data-run-git data-setup="github-new https://github.com/ton-it/team-web.git
git config --global user.name &quot;ต้น&quot;
git init
echo &quot;&lt;h1&gt;แผนกไอที&lt;/h1&gt;&quot; &gt; index.html
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าแรก&quot;">
    <div class="code-header">
        <span class="code-lang">ส่งงานขึ้นครั้งแรก</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git remote add origin https://github.com/ton-it/team-web.git
git remote -v
git push -u origin main

# ทำงานต่อ แล้วดูว่ามีอะไรค้างส่ง
echo "&lt;h1&gt;วิชาที่เรียน&lt;/h1&gt;" &gt; courses.html
git add .
git commit -m "เพิ่มหน้าวิชา"
git status

git push
git status</pre>
</div>
                <p>ช่อง <strong>4. GitHub</strong> ใต้ Terminal แสดงสิ่งที่อยู่บน GitHub สังเกตว่า<strong>ทำแค่ commit เพื่อนยังไม่เห็น</strong> ต้อง push ด้วย ข้อความ <code class="inline-code">ahead of 'origin/main' by 1 commit</code> แปลว่ามีงานค้างส่ง 1 จุด</p>
                <h4 class="topic-title" id="topic-6-3">เรื่องที่ 6.3: รับงานด้วย clone และ pull</h4>
                <p>กล่องนี้จำลอง 2 เครื่อง: ต้นอยู่ใน <code class="inline-code">~/team-web</code> มายด์อยู่ใน <code class="inline-code">~/mind</code> ดูชื่อโฟลเดอร์หน้าบรรทัดว่าตอนนี้เป็นเครื่องของใคร:</p>
<div class="code-window" data-run-git data-setup="github-new https://github.com/ton-it/team-web.git
git config --global user.name &quot;ต้น&quot;
git init
echo &quot;&lt;h1&gt;แผนกไอที&lt;/h1&gt;&quot; &gt; index.html
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าแรก&quot;
git remote add origin https://github.com/ton-it/team-web.git
git push -u origin main
cd ~">
    <div class="code-header">
        <span class="code-lang">ต้นส่ง มายด์รับ</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># เครื่องของมายด์: รับงานครั้งแรก
git clone https://github.com/ton-it/team-web.git mind
cd ~/mind
ls

# เครื่องของต้น: ส่งงานใหม่
cd ~/team-web
echo "&lt;h1&gt;ติดต่อ&lt;/h1&gt;" &gt; contact.html
git add .
git commit -m "เพิ่มหน้าติดต่อ"
git push

# เครื่องของมายด์: ดูก่อน แล้วจึงรับ
cd ~/mind
git fetch
git status
git log --oneline HEAD..origin/main
git pull
ls</pre>
</div>
                <p><code class="inline-code">origin/main</code> คือภาพล่าสุดของ GitHub <strong>เท่าที่เครื่องเรารู้</strong> จะอัปเดตเมื่อสั่ง fetch, pull หรือ push เท่านั้น ดังนั้นก่อน fetch คำว่า <code class="inline-code">up to date</code> อาจไม่จริงแล้ว</p>
                <h4 class="topic-title" id="topic-6-4">เรื่องที่ 6.4: เมื่อ push ถูกปฏิเสธ</h4>
                <p>ถ้าเพื่อน push ไปก่อน GitHub จะไม่รับงานของเรา เพื่อไม่ให้งานเพื่อนถูกทับ วิธีแก้คือรับงานเพื่อนมารวมก่อน:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit06-rejected.svg" alt="ขั้นที่ 1 บอส push ไม่ได้เพราะ GitHub มีงานที่บอสไม่มี ขั้นที่ 2 git pull รวมงานในเครื่อง ขั้นที่ 3 push อีกครั้งสำเร็จ" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 6.2:</strong> ลำดับการแก้เมื่อ push ถูกปฏิเสธ
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
<div class="code-window" data-run-git data-setup="github-new https://github.com/ton-it/team-web.git
git config --global user.name &quot;ต้น&quot;
git init
echo &quot;&lt;h1&gt;แผนกไอที&lt;/h1&gt;&quot; &gt; index.html
git add . &amp;&amp; git commit -m &quot;เพิ่มหน้าแรก&quot;
git remote add origin https://github.com/ton-it/team-web.git
git push -u origin main
cd ~
git clone https://github.com/ton-it/team-web.git mind
cd ~/mind
git config user.name &quot;มายด์&quot;
git config pull.rebase false
cd ~/team-web
git config pull.rebase false">
    <div class="code-header">
        <span class="code-lang">push ชนกัน</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ต้นและมายด์ทำงานพร้อมกัน ต้นส่งก่อน
echo "&lt;h1&gt;เกี่ยวกับแผนก&lt;/h1&gt;" &gt; about.html
git add . &amp;&amp; git commit -m "เพิ่มหน้าเกี่ยวกับแผนก"
git push

# มายด์ส่งทีหลัง ถูกปฏิเสธ
cd ~/mind
echo "&lt;h1&gt;ผลงาน&lt;/h1&gt;" &gt; works.html
git add . &amp;&amp; git commit -m "เพิ่มหน้าผลงาน"
git push

# รับงานต้นมารวม แล้วส่งใหม่
git pull --no-edit
git push
git log --oneline --graph</pre>
</div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> กลับไปเครื่องของต้นด้วย <code class="inline-code">cd ~/team-web</code> แล้วสั่งอะไรจึงจะเห็น <code class="inline-code">works.html</code> ลองแล้วตรวจด้วย <code class="inline-code">ls</code></div>
                <p>ถ้าแก้จุดเดียวกัน <code class="inline-code">git pull</code> จะขึ้น Conflict ให้แก้เหมือนหน่วยที่ 5 แล้ว add, commit และ push</p>
                <div class="error-alert-box"><span class="error-title">⚠️ ห้ามใช้ <code class="inline-code">git push --force</code></span> คำสั่งนี้บังคับให้ GitHub เป็นเหมือนเครื่องเรา <strong>งานของเพื่อนจะหายจาก GitHub</strong> แม้จะพบคำแนะนำนี้ในอินเทอร์เน็ตบ่อยก็ตาม</div>
                <h4 class="topic-title" id="topic-6-5">เรื่องที่ 6.5: ใช้บัญชีอย่างปลอดภัย</h4>
                <p>ครั้งแรกที่ push Git for Windows จะเปิดหน้าต่างให้<strong>ลงชื่อเข้าใช้ในเบราว์เซอร์</strong> ผ่านโปรแกรม Git Credential Manager แล้ว<strong>จำบัญชีไว้ในเครื่อง</strong> สะดวกที่บ้าน แต่เสี่ยงในเครื่องที่ใช้ร่วมกัน: คนต่อไป push ในชื่อเราได้</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="18%">บัญชีค้างได้ที่</th><th width="38%">วิธีตรวจ</th><th>วิธีออก</th></tr>
                    <tr><td>โปรแกรม Git</td><td><code class="inline-code">git credential-manager github list</code></td><td><code class="inline-code">git credential-manager github logout ชื่อผู้ใช้</code></td></tr>
                    <tr><td>เบราว์เซอร์</td><td>เปิด github.com ดูรูปมุมขวาบน</td><td>คลิกรูป → Sign out แล้วปิดเบราว์เซอร์</td></tr>
                    <tr><td>VS Code</td><td>คลิกรูปคนมุมล่างซ้าย</td><td>ถ้ามีบัญชี GitHub ให้เลือก Sign Out</td></tr>
                </table>
                <div class="error-alert-box"><span class="error-title">🔒 สิ่งที่ห้ามนำขึ้น GitHub</span>
                    <ul style="margin: 10px 0 0 20px;">
                        <li>รหัสผ่าน และกุญแจ API ทุกชนิด</li>
                        <li>เลขบัตรประชาชน เบอร์โทร ที่อยู่ และรูปของผู้ที่ไม่ได้อนุญาต</li>
                    </ul>
                    <p style="margin:8px 0 0;">ลบไฟล์แล้ว commit ใหม่ไม่ช่วย เพราะยังอยู่ในประวัติ ถ้ารหัสหลุดให้<strong>เปลี่ยนรหัสนั้นทันที</strong>แล้วแจ้งครู</p>
                </div>
                <p><strong>อีเมลใน commit ก็เปิดเผยได้</strong> ใช้อีเมลแบบ <code class="inline-code">noreply</code> ที่ GitHub ให้แทนอีเมลจริง GitHub ยังนับเป็นผลงานของเราเหมือนเดิม</p>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://docs.github.com/en/get-started/git-basics/about-remote-repositories" target="_blank" rel="noopener">GitHub: About remote repositories</a> · <a href="https://docs.github.com/en/get-started/using-git/pushing-commits-to-a-remote-repository" target="_blank" rel="noopener">GitHub: Pushing commits</a> · <a href="https://docs.github.com/en/authentication/keeping-your-account-and-data-secure/removing-sensitive-data-from-a-repository" target="_blank" rel="noopener">GitHub: Removing sensitive data</a></div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน</h3>
                <p>ทำเป็นทีมโครงงาน 3–4 คน เลือก <code class="inline-code">team-web</code> ของคนหนึ่งเป็นงานตั้งต้น คนนั้นเป็น<strong>หัวหน้าทีมของคาบนี้</strong> ทุกคนใช้เครื่องของตนและบัญชีของตน</p>
                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>ตรวจเครื่องและเตรียมบัญชี (15 นาที)</strong>
                        <p><strong>ทุกคน:</strong> ดูว่ามีบัญชีของคนก่อนหน้าค้างอยู่หรือไม่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git credential-manager github list</pre>
</div>
                        <p>ไม่แสดงอะไรคือเครื่องสะอาด ถ้าเห็นชื่อคนอื่นให้นำออก โดยเปลี่ยน <code class="inline-code">ชื่อที่เห็น</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git credential-manager github logout ชื่อที่เห็น</pre>
</div>
                        <p>จากนั้นเปิดเบราว์เซอร์ไปที่ github.com ถ้ามีคนอื่นลงชื่อค้างอยู่ให้ Sign out แล้วลงชื่อเข้าใช้ด้วยบัญชีของเรา</p>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>คลิกรูปมุมขวาบน → <strong>Settings</strong> → <strong>Emails</strong></li>
                            <li>เปิด <strong>Keep my email addresses private</strong></li>
                            <li>จดอีเมลที่ลงท้ายด้วย <code class="inline-code">@users.noreply.github.com</code> ไว้ใช้ในขั้นที่ 4</li>
                        </ol>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>หัวหน้าทีมสร้าง Repository (20 นาที)</strong>
                        <p>สมาชิกดูจอหัวหน้าและช่วยตรวจทีละข้อ ที่ github.com:</p>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>กด <strong>+</strong> มุมขวาบน → <strong>New repository</strong></li>
                            <li>Repository name: <code class="inline-code">team-web</code></li>
                            <li>เลือก <strong>Public</strong> เพราะหน่วยที่ 11 จะเปิดเป็นเว็บจริง (ตรวจก่อนว่าในงานไม่มีข้อมูลส่วนตัว)</li>
                            <li><strong>ไม่เพิ่ม</strong> README, .gitignore และ license เพราะเรามีไฟล์และประวัติอยู่แล้ว</li>
                            <li>กด <strong>Create repository</strong> แล้วคัดลอกที่อยู่แบบ <strong>HTTPS</strong></li>
                        </ol>
                        <p>ในเครื่องหัวหน้า เปลี่ยนที่อยู่เป็นของตัวเอง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ~\Documents\team-web
git status
git remote add origin https://github.com/ton-it/team-web.git
git push -u origin main
git push --tags</pre>
</div>
                        <p>จะมีหน้าต่างขึ้นมา เลือก <strong>Sign in with your browser</strong> แล้วตรวจว่าเป็นบัญชีของเราก่อนกดอนุญาต เมื่อเสร็จจะเห็น:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Output (บางส่วน)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>To https://github.com/ton-it/team-web.git
 * [new branch]      main -&gt; main
branch 'main' set up to track 'origin/main'.</pre>
</div>
                        <p>รีเฟรชหน้า GitHub ต้องเห็นไฟล์ครบ และ README แสดงเป็นหน้าแรก</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">remote origin already exists</code></strong> — เคยเพิ่มแล้ว แก้ที่อยู่ด้วย <code class="inline-code">git remote set-url origin ที่อยู่ใหม่</code></li>
                                <li><strong><code class="inline-code">Repository not found</code></strong> — ที่อยู่ผิด หรือ Git จำบัญชีอื่นไว้ กลับไปทำขั้นที่ 1</li>
                                <li><strong><code class="inline-code">Permission denied</code> หรือ <code class="inline-code">403</code></strong> — กำลังใช้บัญชีที่ไม่มีสิทธิ์ ดูชื่อบัญชีในข้อความ แล้วนำบัญชีนั้นออก</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>เชิญสมาชิก (10 นาที)</strong>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>หัวหน้า:</strong> ในหน้า Repository ไปที่ <strong>Settings</strong> → <strong>Collaborators</strong> → <strong>Add people</strong> แล้วพิมพ์ชื่อผู้ใช้ของเพื่อนทีละคน</li>
                            <li><strong>สมาชิก:</strong> เปิดอีเมลหรือกระดิ่งแจ้งเตือนใน GitHub แล้วกด <strong>Accept invitation</strong></li>
                        </ul>
                        <p>ตรวจชื่อผู้ใช้ให้ถูกก่อนเชิญ เพราะคนที่ถูกเชิญจะแก้งานของเราได้</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>รับงานและส่งหน้าแนะนำตัว (30 นาที)</strong>
                        <p><strong>สมาชิก:</strong> ใส่ชื่อเล่นภาษาอังกฤษต่อท้ายชื่อโฟลเดอร์ เพื่อไม่ชนกับของคนอื่นในเครื่องเดียวกัน ส่วนหัวหน้าใช้โฟลเดอร์เดิม ข้ามคำสั่ง <code class="inline-code">git clone</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ~\Documents
git clone https://github.com/ton-it/team-web.git team-mind
cd team-mind
git config user.name "มายด์"
git config user.email "อีเมล noreply ของฉัน"
git config pull.rebase false
git config user.email</pre>
</div>
                        <p><code class="inline-code">pull.rebase false</code> บอกให้ <code class="inline-code">git pull</code> ใช้วิธี merge ที่เรียนมา จากนั้น<strong>ทุกคน</strong>สร้างไฟล์ของตัวเอง เช่น <code class="inline-code">member-mind.html</code> มีชื่อเล่น หน้าที่ในทีม และเมนูเหมือนหน้าอื่น (ไม่ใส่เบอร์โทรหรือรูป):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git add .
git commit -m "เพิ่มหน้าแนะนำมายด์"
git push</pre>
</div>
                        <p>นัดกัน push <strong>พร้อมกัน</strong> คนแรกสำเร็จ คนอื่นจะขึ้น <code class="inline-code">[rejected]</code> ให้รับงานก่อนแล้วส่งใหม่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git pull --no-edit
git push
git log --oneline --graph -5</pre>
</div>
                        <p>ทำซ้ำได้ถ้ายังถูกปฏิเสธ เพราะอาจมีเพื่อนส่งแซงอีก</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">destination path already exists</code></strong> — มีโฟลเดอร์ชื่อนี้แล้ว เปลี่ยนชื่อท้ายคำสั่ง</li>
                                <li><strong><code class="inline-code">Need to specify how to reconcile divergent branches</code></strong> — ยังไม่ได้สั่ง <code class="inline-code">git config pull.rebase false</code></li>
                                <li><strong>clone ได้แต่ push ไม่ได้</strong> — ยังไม่ได้ตอบรับคำเชิญ</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>แก้ไฟล์เดียวกันจากคนละเครื่อง (25 นาที)</strong>
                        <p>ทุกคน <code class="inline-code">git pull</code> ให้ตรงกัน แล้ว<strong>พร้อมกัน</strong>เพิ่มชื่อเล่นของตนใต้หัวข้อ “ผู้จัดทำ” ใน <code class="inline-code">README.md</code> (ถ้ามีชื่ออยู่แล้วให้เพิ่มหน้าที่ต่อท้าย):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git commit -am "เพิ่มชื่อมายด์ในผู้จัดทำ"
git push
git pull --no-edit</pre>
</div>
                        <p>คนที่ส่งทีหลังจะเจอ Conflict ใน <code class="inline-code">README.md</code> ซึ่งต้อง<strong>เก็บชื่อของทุกคน</strong> แก้ใน VS Code แล้วส่ง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git diff --check
git add README.md
git commit --no-edit
git push</pre>
</div>
                        <p>ใต้เครื่องหมาย <code class="inline-code">&gt;&gt;&gt;&gt;&gt;&gt;&gt;</code> จะเป็นรหัส commit ยาว ๆ แทนชื่อกิ่ง เพราะงานมาจาก GitHub เสร็จแล้วทุกคน <code class="inline-code">git pull</code> และตรวจว่า README บนเว็บมีชื่อครบ</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>ตรวจงานและออกจากระบบ (20 นาที)</strong>
                        <p><strong>1) งานขึ้น GitHub ครบแล้วหรือยัง</strong></p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git fetch
git status</pre>
</div>
                        <p>ต้องเห็นทั้ง <code class="inline-code">up to date with 'origin/main'</code> และ <code class="inline-code">working tree clean</code></p>
                        <p><strong>2) นำบัญชีออกจาก Git</strong> เปลี่ยน <code class="inline-code">ชื่อผู้ใช้ของฉัน</code> แล้วตรวจอีกครั้งว่าไม่มีชื่อเหลือ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git credential-manager github list
git credential-manager github logout ชื่อผู้ใช้ของฉัน
git credential-manager github list</pre>
</div>
                        <p><strong>3) ออกจากเบราว์เซอร์:</strong> github.com → คลิกรูป → <strong>Sign out</strong> รวมถึงอีเมลที่เปิดไว้ แล้วปิดทุกหน้าต่าง</p>
                        <p><strong>4) ลบโฟลเดอร์งานของเรา</strong>ใน Documents ได้ เมื่อข้อ 1 ผ่านแล้วเท่านั้น ครั้งหน้าใช้ <code class="inline-code">git clone</code> รับกลับมา ไม่ต้องพกแฟลชไดรฟ์</p>
                        <p><strong>สลับกันตรวจ:</strong> ให้เพื่อนดูเครื่องเราว่าไม่มีบัญชีค้างทั้ง 2 จุด ก่อนลุกจากที่นั่ง</p>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">commit แล้วเพื่อนเห็นงานของเราหรือยัง</summary><p style="margin:8px 0 0;">ยัง ต้อง <code class="inline-code">git push</code> และเพื่อนต้อง <code class="inline-code">git pull</code></p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;"><code class="inline-code">git fetch</code> กับ <code class="inline-code">git pull</code> ต่างกันอย่างไร</summary><p style="margin:8px 0 0;">fetch แค่รับข้อมูลมาให้ดู ไฟล์ของเราไม่เปลี่ยน ส่วน pull รับมาแล้ว merge ให้ด้วย</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">push แล้วขึ้น <code class="inline-code">[rejected] (fetch first)</code> ทำอย่างไร</summary><p style="margin:8px 0 0;"><code class="inline-code">git pull</code> เพื่อรวมงานเพื่อน แก้ Conflict ถ้ามี แล้ว push ใหม่</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">เผลอ push รหัสผ่านขึ้นไป ลบไฟล์แล้ว commit ใหม่พอไหม</summary><p style="margin:8px 0 0;">ไม่พอ เพราะยังอยู่ในประวัติ ต้องเปลี่ยนรหัสนั้นทันที</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">Sign out จาก github.com แล้ว คนต่อไปยัง push ในชื่อเราได้ไหม</summary><p style="margin:8px 0 0;">ยังได้ ถ้าไม่ได้นำบัญชีออกจาก Git Credential Manager ด้วย</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 6: Repository ของทีม</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานทีม ส่งลิงก์ Repository เพียงลิงก์เดียวก่อนเรียนสัปดาห์ที่ 9:</p>
                <ul style="margin-left: 20px;">
                    <li>Repository เปิดดูได้ มีประวัติเดิมและ Tag ครบ</li>
                    <li>สมาชิกทุกคนมีหน้า <code class="inline-code">member-ชื่อเล่น.html</code> และหน้าแรกมีลิงก์ไปยังหน้าของทุกคน</li>
                    <li>ทุกคนมี commit ในชื่อของตนอย่างน้อย 2 ครั้ง (ดูที่ปุ่ม <strong>Commits</strong> ในหน้า Repository)</li>
                    <li>README มีชื่อเล่นและหน้าที่ครบ โดยไม่มีข้อมูลส่วนตัว</li>
                    <li><strong>รายบุคคล:</strong> ภาพผลของ <code class="inline-code">git credential-manager github list</code> หลังออกจากระบบแล้ว</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• Repository ถูกต้องและประวัติครบ (1 คะแนน)</li>
                    <li>• ทุกคนส่งงานด้วยบัญชีและชื่อของตน (2 คะแนน)</li>
                    <li>• README รวมชื่อครบ ไม่มีเครื่องหมาย Conflict เหลือ (1 คะแนน)</li>
                    <li>• ออกจากระบบครบและไม่มีข้อมูลส่วนตัวในงาน (1 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/git-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/git-runner.js"); ?>"></script>
</body>

</html>
