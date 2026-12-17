<?php
$base_dir = "../";
$active_nav = "git";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 9: Container ด้วย Docker</title>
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
            <h2>หน่วยที่ 9: Container ด้วย Docker</h2>
            <p>สัปดาห์ที่ 12–13 | เวลาเรียน 6 ชั่วโมง (ทฤษฎี 2 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>Image</strong> คือแม่แบบที่รวมโปรแกรมและไฟล์ที่ต้องใช้ <strong>Container</strong> คือสิ่งที่เปิดจากแม่แบบนั้น และเปิดได้หลายตัว</p>
                    <p><code class="inline-code">-p 8080:80</code> คือเปิดพอร์ต <strong>8080 ของเครื่องเรา</strong> ต่อไปยังพอร์ต <strong>80 ใน Container</strong></p>
                    <p><strong>Dockerfile</strong> คือสูตรสร้าง Image เก็บไว้ใน Git เพื่อนจึงสร้างเว็บแบบเดียวกันได้ทุกเครื่อง</p>
                </div>
            </section>

            <div class="link-course-box">
                🗓️ <strong>แบ่งเวลา 2 สัปดาห์</strong>
                <ul style="margin: 8px 0 0 20px; line-height: 1.8;">
                    <li><strong>สัปดาห์ที่ 12:</strong> เรื่องที่ 9.1–9.3 และปฏิบัติการขั้นที่ 1–5 เปิดเว็บของทีมใน Container</li>
                    <li><strong>สัปดาห์ที่ 13:</strong> เรื่องที่ 9.4–9.5 และปฏิบัติการขั้นที่ 6–10 สร้าง Image ของทีม</li>
                </ul>
                <strong>ใช้เครื่องมือใด:</strong> ถ้าเครื่องในห้องมี Docker Desktop ให้ใช้ทาง ก ถ้าไม่มีให้ใช้ทาง ข GitHub Codespaces ซึ่งทำงานในเบราว์เซอร์ คำสั่ง <code class="inline-code">docker</code> เหมือนกันทั้งสองทาง
            </div>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายความต่างของ Image และ Container ได้<br>2. อธิบาย Port และ Volume ได้<br>3. บอกหน้าที่ของคำสั่งใน Dockerfile ได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. เปิด ตรวจ หยุด และลบ Container ได้<br>2. เขียน Dockerfile และสร้าง Image ของเว็บได้<br>3. อ่านข้อความผิดพลาดและแก้ปัญหาเบื้องต้นได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. เก็บกวาดเครื่องที่ใช้ร่วมกันหลังใช้งาน<br>2. ไม่ลบสิ่งที่ไม่ใช่ของตน</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 9</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-9-1">เรื่องที่ 9.1: Image และ Container</a></li>
                    <li><a href="#topic-9-2">เรื่องที่ 9.2: เปิด ตรวจ หยุด ลบ</a></li>
                    <li><a href="#topic-9-3">เรื่องที่ 9.3: Port และ Volume</a></li>
                    <li><a href="#topic-9-4">เรื่องที่ 9.4: เขียน Dockerfile</a></li>
                    <li><a href="#topic-9-5">เรื่องที่ 9.5: Image ที่ดี</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: เว็บของทีมใน Container (10 ขั้นตอน)</a></li>
                    <li><a href="#review">คำถามทบทวน</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>กล่องโค้ดที่มีปุ่ม <strong style="color:#15803d;">▶ Try it Yourself</strong> แก้ไขแล้วกดรันได้ในหน้านี้ทันที ถ้าแก้จนสับสนให้กด <strong>↺ เริ่มใหม่</strong></p>
                <p>กดปุ่มแล้วจะเห็น <strong>Terminal จำลอง</strong> พิมพ์คำสั่งต่อได้เอง คลิกชื่อไฟล์เพื่อแก้ไข และดู Image, Container กับหน้าเว็บด้านล่าง ทุกอย่างอยู่ในหน้าเว็บ ไม่กระทบไฟล์ในเครื่อง ลองผิดได้เต็มที่</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <script src="../assets/js/docker-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/docker-runner.js"); ?>"></script>
                <h4 class="topic-title" id="topic-9-1">เรื่องที่ 9.1: Image และ Container</h4>
                <p>“เครื่องฉันเปิดได้ แต่เครื่องเพื่อนเปิดไม่ได้” มักเกิดจากโปรแกรมคนละรุ่นหรือตั้งค่าต่างกัน Docker แก้โดยห่อ<strong>โปรแกรม การตั้งค่า และไฟล์</strong>ไว้ด้วยกัน แล้วเปิดแบบเดียวกันทุกเครื่อง:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit09-image.svg" alt="Dockerfile สร้างเป็น Image หนึ่งชุดด้วย docker build แล้วเปิดเป็น Container บนเครื่องของต้น มายด์ และบอสด้วย docker run" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 9.1:</strong> จากสูตรสู่ Container
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="20%">คำ</th><th width="22%">เทียบกับ</th><th>ลักษณะ</th></tr>
                    <tr><td>Dockerfile</td><td>สูตรขนม</td><td>ไฟล์ข้อความ เก็บใน Git</td></tr>
                    <tr><td>Image</td><td>แม่พิมพ์</td><td>อ่านอย่างเดียว มีชื่อและรุ่น เช่น <code class="inline-code">nginx:1.30-alpine</code></td></tr>
                    <tr><td>Container</td><td>ขนมแต่ละชิ้น</td><td>กำลังทำงานจริง ลบแล้วเปิดใหม่ได้</td></tr>
                    <tr><td>Registry</td><td>ร้านแม่พิมพ์</td><td>ที่เก็บ Image เช่น Docker Hub</td></tr>
                </table>
                <p><strong>nginx</strong> (เอ็น-จิน-เอ็กซ์) คือโปรแกรมส่งหน้าเว็บให้เบราว์เซอร์ เราจะใช้ Image นี้โดยไม่ต้องติดตั้ง nginx ในเครื่อง</p>
                <h4 class="topic-title" id="topic-9-2">เรื่องที่ 9.2: เปิด ตรวจ หยุด ลบ</h4>
<div class="code-window" data-run-git>
    <div class="code-header">
        <span class="code-lang">วงจรของ Container</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker run -d --name web -p 8080:80 nginx:1.30-alpine
docker ps
curl http://localhost:8080
docker stop web
docker ps
docker ps -a
docker start web
docker logs web
docker rm -f web
docker images</pre>
</div>
                <p><code class="inline-code">curl</code> คือการขอหน้าเว็บแบบเห็นโค้ด ในเครื่องจริงให้เปิดด้วยเบราว์เซอร์แทน ช่อง 🌐 ด้านล่างกล่องคือเบราว์เซอร์จำลอง</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="32%">ส่วนของ docker run</th><th>ความหมาย</th></tr>
                    <tr><td><code class="inline-code">-d</code></td><td>ทำงานเบื้องหลัง (detach) เราจึงพิมพ์คำสั่งต่อได้</td></tr>
                    <tr><td><code class="inline-code">--name web</code></td><td>ตั้งชื่อ ถ้าไม่ตั้ง Docker จะสุ่มให้</td></tr>
                    <tr><td><code class="inline-code">-p 8080:80</code></td><td>ต่อพอร์ตเครื่องเราไปยัง Container</td></tr>
                    <tr><td><code class="inline-code">nginx:1.30-alpine</code></td><td>Image และรุ่น ต้องอยู่<strong>ท้ายสุด</strong></td></tr>
                </table>
                <p><code class="inline-code">stop</code> แค่หยุด Container ยังอยู่และเปิดใหม่ได้ ส่วน <code class="inline-code">rm</code> คือลบ Container แต่ <strong>Image ยังอยู่</strong> ครั้งต่อไปจึงไม่ต้องดาวน์โหลดซ้ำ</p>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> เปิด Container ชื่อ <code class="inline-code">web</code> แล้วสั่ง <code class="inline-code">docker rm web</code> โดยไม่หยุดก่อน อ่านว่า Docker บอกให้ทำอะไร</div>
                <h4 class="topic-title" id="topic-9-3">เรื่องที่ 9.3: Port และ Volume</h4>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit09-port-volume.svg" alt="เบราว์เซอร์เปิด localhost:8080 ต่อไปยัง nginx พอร์ต 80 ใน Container และโฟลเดอร์ team-web ผูกกับ /usr/share/nginx/html" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 9.2:</strong> เลขและชื่อฝั่งซ้ายคือเครื่องเรา ฝั่งขวาคือใน Container
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p><strong>จำง่าย ๆ:</strong> ซ้ายคือเครื่องเรา ขวาคือ Container ทั้ง <code class="inline-code">-p</code> และ <code class="inline-code">-v</code> ใน <code class="inline-code">-v</code> คำว่า <code class="inline-code">${PWD}</code> หมายถึงโฟลเดอร์ที่กำลังอยู่ และ <code class="inline-code">:ro</code> คือให้ Container อ่านได้อย่างเดียว</p>
<div class="code-window" data-run-git data-setup="echo &quot;&lt;h1&gt;แผนกไอที&lt;/h1&gt;&quot; &gt; index.html">
    <div class="code-header">
        <span class="code-lang">แก้ไฟล์แล้วเห็นผลทันที</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker run -d --name web -p 8080:80 -v "${PWD}:/usr/share/nginx/html:ro" nginx:1.30-alpine
curl http://localhost:8080
echo "&lt;h1&gt;แผนกไอที ยินดีต้อนรับ&lt;/h1&gt;" &gt; index.html
curl http://localhost:8080</pre>
</div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> คลิก <code class="inline-code">index.html</code> แก้ข้อความแล้วบันทึก ดูช่อง 🌐 เปลี่ยนตาม จากนั้นลบ <code class="inline-code">index.html</code> ด้วย <code class="inline-code">rm index.html</code> จะเห็น 403 เพราะไม่มีหน้าแรกให้แสดง</div>
                <p>พอร์ตหนึ่งใช้ได้ครั้งละ 1 โปรแกรม ปัญหานี้พบบ่อยที่สุด ลองทำให้เกิดแล้วแก้:</p>
<div class="code-window" data-run-git>
    <div class="code-header">
        <span class="code-lang">พอร์ตชนกัน</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker run -d --name web -p 8080:80 nginx:1.30-alpine
docker run -d --name web2 -p 8080:80 nginx:1.30-alpine
# web2 ถูกสร้างแล้วแต่เปิดไม่ได้
docker ps -a
docker rm web2
docker run -d --name web2 -p 8081:80 nginx:1.30-alpine
docker ps</pre>
</div>
                <h4 class="topic-title" id="topic-9-4">เรื่องที่ 9.4: เขียน Dockerfile</h4>
                <p>Volume เหมาะตอนแก้งาน แต่เพื่อนต้องมีโฟลเดอร์เดียวกัน ถ้าจะส่งต่อให้ใช้ได้ทันที ให้<strong>คัดลอกไฟล์ใส่ไว้ใน Image</strong> เว็บของเราใช้แค่ 2 บรรทัด:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Dockerfile</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>FROM nginx:1.30-alpine
COPY . /usr/share/nginx/html/</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="34%">คำสั่ง</th><th>ทำอะไร</th></tr>
                    <tr><td><code class="inline-code">FROM</code></td><td>เริ่มจาก Image ใด (ต้องเป็นคำสั่งแรก)</td></tr>
                    <tr><td><code class="inline-code">COPY ต้นทาง ปลายทาง</code></td><td>คัดลอกจากโฟลเดอร์ของเราเข้า Image จุด <code class="inline-code">.</code> คือทั้งโฟลเดอร์</td></tr>
                    <tr><td><code class="inline-code">RUN</code></td><td>สั่งงานตอนสร้าง เช่น ติดตั้งโปรแกรม (เว็บเรายังไม่ต้องใช้)</td></tr>
                </table>
<div class="code-window" data-run-git data-setup="echo &quot;&lt;h1&gt;แผนกไอที รุ่น 1.0&lt;/h1&gt;&quot; &gt; index.html
echo &quot;FROM nginx:1.30-alpine&quot; &gt; Dockerfile
echo &quot;COPY . /usr/share/nginx/html/&quot; &gt;&gt; Dockerfile">
    <div class="code-header">
        <span class="code-lang">สร้าง Image และออกรุ่นใหม่</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cat Dockerfile
docker build -t team-web:1.0 .
docker run -d --name web -p 8080:80 team-web:1.0
curl http://localhost:8080

# แก้ไฟล์แล้วเว็บไม่เปลี่ยน เพราะ Image เก็บไฟล์เดิมไว้
echo "&lt;h1&gt;แผนกไอที รุ่น 1.1&lt;/h1&gt;" &gt; index.html
curl http://localhost:8080

# ต้องสร้างรุ่นใหม่ แล้วเปลี่ยน Container
docker build -t team-web:1.1 .
docker rm -f web
docker run -d --name web -p 8080:80 team-web:1.1
curl http://localhost:8080
docker images team-web</pre>
</div>
                <p><code class="inline-code">-t team-web:1.0</code> คือชื่อและรุ่น ส่วน<strong>จุดท้ายคำสั่ง</strong>บอกว่าไฟล์อยู่ในโฟลเดอร์นี้ ลืมบ่อยที่สุด</p>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> ถ้ารุ่น 1.1 มีปัญหา ให้ลบ <code class="inline-code">web</code> แล้วเปิดจาก <code class="inline-code">team-web:1.0</code> เว็บเดิมกลับมาทันที</div>
                <h4 class="topic-title" id="topic-9-5">เรื่องที่ 9.5: Image ที่ดี</h4>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>ระบุรุ่นเสมอ</strong> <code class="inline-code">nginx:1.30-alpine</code> ไม่ใช่ <code class="inline-code">nginx</code> เฉย ๆ เพราะจะได้ <code class="inline-code">latest</code> ซึ่งเปลี่ยนไปตามเวลา</li>
                            <li><strong>ใส่เท่าที่ใช้</strong> รายชื่อใน <code class="inline-code">.dockerignore</code> จะไม่ถูกคัดลอก คล้าย <code class="inline-code">.gitignore</code></li>
                            <li><strong>ห้ามใส่รหัสผ่าน</strong> ใครได้ Image ไปก็เปิดดูไฟล์ข้างในได้</li>
                        </ul>
<div class="code-window" data-run-git data-setup="echo &quot;&lt;h1&gt;แผนกไอที&lt;/h1&gt;&quot; &gt; index.html
echo &quot;บันทึกประชุมภายในทีม&quot; &gt; notes.txt
echo &quot;FROM nginx:1.30-alpine&quot; &gt; Dockerfile
echo &quot;COPY . /usr/share/nginx/html/&quot; &gt;&gt; Dockerfile">
    <div class="code-header">
        <span class="code-lang">ไม่ใส่ไฟล์ที่ไม่เกี่ยวข้อง</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker build -t team-web:1.0 .
docker run -d --name web -p 8080:80 team-web:1.0
# ใครก็เปิดอ่านบันทึกประชุมได้
docker exec web ls /usr/share/nginx/html
curl http://localhost:8080/notes.txt

echo "notes.txt" &gt; .dockerignore
echo "Dockerfile" &gt;&gt; .dockerignore
docker build -t team-web:1.1 .
docker rm -f web
docker run -d --name web -p 8080:80 team-web:1.1
docker exec web ls /usr/share/nginx/html</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="22%"></th><th width="39%">Volume (<code class="inline-code">-v</code>)</th><th>Image (<code class="inline-code">COPY</code>)</th></tr>
                    <tr><td>ไฟล์อยู่ที่</td><td>โฟลเดอร์ในเครื่องเรา</td><td>ใน Image</td></tr>
                    <tr><td>แก้ไฟล์แล้ว</td><td>เห็นผลเมื่อรีเฟรช</td><td>ต้อง build ใหม่</td></tr>
                    <tr><td>เหมาะกับ</td><td>ตอนพัฒนา</td><td>ส่งต่อและใช้งานจริง</td></tr>
                </table>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://docs.docker.com/get-started/docker-overview/" target="_blank" rel="noopener">Docker: ภาพรวม</a> · <a href="https://docs.docker.com/reference/dockerfile/" target="_blank" rel="noopener">Dockerfile reference</a> · <a href="https://docs.github.com/en/codespaces/developing-in-a-codespace/creating-a-codespace-for-a-repository" target="_blank" rel="noopener">GitHub: Creating a codespace</a></div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน</h3>
                <p>ทำคนละเครื่องด้วยเว็บของทีม ใช้ชื่อ Container ที่มีชื่อเล่นต่อท้าย เช่น <code>web-mind</code> จะได้รู้ว่าเป็นของใคร</p>
                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>เตรียมเครื่อง (สัปดาห์ที่ 12, 25 นาที)</strong>
                        <p><strong>ทาง ก: Docker Desktop</strong> — เปิดโปรแกรม รอจนมุมล่างซ้ายขึ้น Engine running แล้วรับงานของทีมตาม<a href="unit07.php#workshop">หน่วยที่ 7 ขั้นที่ 1</a> เปิด PowerShell ในโฟลเดอร์นั้น</p>
                        <p><strong>ทาง ข: GitHub Codespaces</strong> — เข้าสู่ระบบ GitHub ของตน เปิด Repository ของทีม กด <strong>Code</strong> → แท็บ <strong>Codespaces</strong> → สร้าง Codespace บน <code class="inline-code">main</code> รอจนเห็นหน้า VS Code ในเบราว์เซอร์ งานของทีมอยู่ในนั้นแล้ว พิมพ์คำสั่งในช่อง Terminal ด้านล่าง</p>
                        <p>ทั้งสองทางตรวจว่าพร้อมใช้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Terminal</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker --version
docker run --rm hello-world
docker ps -a</pre>
</div>
                        <p>ต้องเห็น <strong>Hello from Docker!</strong> ถ้า <code class="inline-code">docker ps -a</code> มี Container ของคนอื่น <strong>อย่าเพิ่งลบ</strong> ให้ถามครูก่อน</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>failed to connect to the docker API</strong> — ยังไม่ได้เปิด Docker Desktop หรือยังเปิดไม่เสร็จ</li>
                                <li><strong>แจ้งเรื่อง WSL หรือ Virtualization</strong> — ต้องตั้งค่าเครื่อง แจ้งครู แล้วใช้ทาง ข ไปก่อน</li>
                                <li><strong>Codespaces</strong> — บัญชีฟรีมีเวลาใช้ต่อเดือนจำกัด (เครื่อง 2 แกนประมาณ 60 ชั่วโมง) จึงต้องกดหยุดทุกครั้งหลังเลิกใช้</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>เปิด nginx ตัวแรก (30 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Terminal</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker run -d --name web-mind -p 8080:80 nginx:1.30-alpine
docker ps</pre>
</div>
                        <p><strong>เปิดดู:</strong> ทาง ก เปิดเบราว์เซอร์ที่ <code class="inline-code">http://localhost:8080</code> ทาง ข คลิกแท็บ <strong>PORTS</strong> แล้วเปิดลิงก์ของพอร์ต 8080 (ถ้ายังไม่มีให้กด Add port) ต้องเห็น Welcome to nginx!</p>
                        <p>ลองทีละคำสั่ง แล้วรีเฟรชเบราว์เซอร์ทุกครั้ง จดว่าเกิดอะไรขึ้น:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Terminal</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker logs web-mind
docker stop web-mind
docker ps -a
docker start web-mind
docker rm -f web-mind</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>port is already allocated</strong> — มีโปรแกรมใช้ 8080 อยู่ ลบ Container ที่สร้างค้างด้วย <code class="inline-code">docker rm web-mind</code> แล้วใช้ <code class="inline-code">-p 8081:80</code></li>
                                <li><strong>The container name is already in use</strong> — มีชื่อนี้แล้ว ลบตัวเดิมของเราก่อน</li>
                                <li><strong>ลบแล้วยังเห็นหน้าเว็บ</strong> — เบราว์เซอร์จำหน้าเดิม กด Ctrl + F5</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>เปิดเว็บของทีมด้วย Volume (35 นาที)</strong>
                        <p>ตรวจว่าอยู่ในโฟลเดอร์ที่มี <code class="inline-code">index.html</code> แล้วเปิด:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Terminal</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ls
docker run -d --name web-mind -p 8080:80 -v "${PWD}:/usr/share/nginx/html:ro" nginx:1.30-alpine</pre>
</div>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>เปิดเว็บและคลิกเมนูให้ครบทุกหน้า</li>
                            <li>แก้หัวข้อหน้าที่ตนดูแล 1 คำ บันทึก แล้วรีเฟรช ต้องเห็นผลโดยไม่ต้องสั่ง Docker</li>
                            <li>เปิดหน้าที่ไม่มีจริง เช่น <code class="inline-code">/nothing.html</code> แล้วหา 404 ใน <code class="inline-code">docker logs web-mind</code></li>
                            <li>คืนไฟล์เดิมด้วย <code class="inline-code">git restore .</code></li>
                        </ol>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>403 Forbidden</strong> — อยู่ผิดโฟลเดอร์ จึงไม่มี <code class="inline-code">index.html</code> ให้ <code class="inline-code">cd</code> ไปโฟลเดอร์ที่ถูก ลบ Container แล้วเปิดใหม่</li>
                                <li><strong>ยังเห็น Welcome to nginx!</strong> — ลืม <code class="inline-code">-v</code> หรือพิมพ์ปลายทางผิด</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>ทำให้พัง แล้วอ่านข้อความ (20 นาที)</strong>
                        <p>พิมพ์คำสั่งที่ผิดเหล่านี้ทีละบรรทัด คัดลอกข้อความสำคัญลงสมุด และเขียนวิธีแก้ด้วยคำของตนเอง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Terminal</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker run -d --name web-mind -p 8082:80 nginx:1.30-alpine
docker run -d --name test-mind -p 8080:80 nginx:1.30-alpine
docker run -d --name test2-mind nginx:9.99-alpine
docker rm web-mind
docker ps -a</pre>
</div>
                        <p>มี Container ใดถูกสร้างค้างไว้โดยเปิดไม่สำเร็จไหม ลบเฉพาะตัวนั้น</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>เก็บกวาดก่อนเลิก (10 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Terminal</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker rm -f web-mind
docker ps -a
git status</pre>
</div>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>ทาง ก:</strong> นำบัญชีออกจาก Git ตาม<a href="unit06.php#workshop">หน่วยที่ 6</a> แล้ว Sign out จากเบราว์เซอร์</li>
                            <li><strong>ทาง ข:</strong> เปิด <code class="inline-code">github.com/codespaces</code> กดเมนู ••• ของ Codespace → <strong>Stop codespace</strong> แล้ว Sign out การปิดแท็บเฉย ๆ <strong>ไม่ได้หยุด</strong> และยังนับเวลา</li>
                        </ul>
                        <p><strong>ไม่ต้องลบ Image</strong> nginx ห้องถัดไปจะได้ไม่ต้องดาวน์โหลดใหม่</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>เริ่มคาบและแบ่งงาน (สัปดาห์ที่ 13, 10 นาที)</strong>
                        <p>เตรียมเครื่องแบบขั้นที่ 1 (ทาง ข เปิด Codespace เดิมแล้ว <code class="inline-code">git pull</code>) ทีมสร้าง Issue “เปิดเว็บด้วย Docker” ให้ 1 คนเป็นคน push ส่วนคนอื่นทำตามในเครื่องของตนเพื่อฝึก และเป็นผู้ทดสอบในขั้นที่ 9</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>เขียน Dockerfile และสร้าง Image (40 นาที)</strong>
                        <p>คนที่รับงานใช้หมายเลข Issue ตั้งชื่อกิ่ง ส่วนคนอื่นใช้ชื่อ <code class="inline-code">practice/ชื่อเล่น</code> และไม่ต้อง push:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Terminal</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch main
git pull
git switch -c feature/20-docker</pre>
</div>
                        <p>สร้างไฟล์ใหม่ 2 ไฟล์ใน VS Code ข้าง <code class="inline-code">index.html</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Dockerfile</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>FROM nginx:1.30-alpine
COPY . /usr/share/nginx/html/</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.dockerignore</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>.git
.gitignore
.dockerignore
Dockerfile
README.md</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Terminal</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker build -t team-web:1.0 .
docker images team-web
docker run -d --name web-mind -p 8080:80 team-web:1.0
docker exec web-mind ls /usr/share/nginx/html</pre>
</div>
                        <p>เปิดเว็บดูทุกหน้า และตรวจว่ารายชื่อไฟล์ไม่มี <code class="inline-code">README.md</code> หรือ <code class="inline-code">Dockerfile</code> (ไฟล์ <code class="inline-code">50x.html</code> เป็นของ nginx)</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>open Dockerfile: no such file or directory</strong> — ไฟล์อาจชื่อ <code class="inline-code">Dockerfile.txt</code> หรืออยู่ผิดโฟลเดอร์</li>
                                <li><strong>requires 1 argument</strong> — ลืมจุด <code class="inline-code">.</code> ท้ายคำสั่ง</li>
                                <li><strong>unknown instruction</strong> — สะกดคำสั่งผิด ดูบรรทัดที่มีเครื่องหมาย <code class="inline-code">&gt;&gt;&gt;</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>ออกรุ่น 1.1 (20 นาที)</strong>
                        <p>เพิ่มข้อความ “เปิดด้วย Docker” ที่ส่วนท้ายของ <code class="inline-code">index.html</code> รีเฟรชแล้วดูว่าเว็บ<strong>ไม่</strong>เปลี่ยน จากนั้น:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Terminal</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker build -t team-web:1.1 .
docker rm -f web-mind
docker run -d --name web-mind -p 8080:80 team-web:1.1
docker images team-web</pre>
</div>
                        <p>ลองย้อนกลับไปเปิดรุ่น 1.0 แล้วกลับมารุ่น 1.1 ใช้เวลากี่วินาที?</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 9</div>
                    <div class="step-detail">
                        <strong>ส่งให้ทีมและทดสอบบนเครื่องเพื่อน (40 นาที)</strong>
                        <p>คนที่รับงานเพิ่มหัวข้อนี้ใน <code class="inline-code">README.md</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">README.md</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>## เปิดเว็บด้วย Docker

    docker build -t team-web:1.1 .
    docker run -d --name web -p 8080:80 team-web:1.1

แล้วเปิด http://localhost:8080 เลิกใช้ให้สั่ง docker rm -f web</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Terminal</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git add .
git status
git commit -m "เปิดเว็บด้วย Docker (#20)"
git push -u origin feature/20-docker</pre>
</div>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>เปิด PR ที่เขียน <code class="inline-code">Closes #20</code> และขอเพื่อนตรวจ</li>
                            <li>ผู้ตรวจลบ Container ของตน ลบไฟล์ <code class="inline-code">Dockerfile</code> กับ <code class="inline-code">.dockerignore</code> ที่ทำตาม แล้วสั่ง <code class="inline-code">git restore .</code>, <code class="inline-code">git fetch</code> และ <code class="inline-code">git switch feature/20-docker</code> ตามลำดับ</li>
                            <li>ผู้ตรวจทำตาม README <strong>โดยไม่ถาม</strong> ถ้าติดตรงไหนให้เขียนเป็นความเห็น เจ้าของแก้ README</li>
                            <li>เปิดเว็บได้เหมือนกันทุกเครื่องแล้วจึง Approve และ Merge</li>
                        </ol>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ผู้ตรวจเปลี่ยนกิ่งไม่ได้ would be overwritten</strong> — ยังมีไฟล์ที่ทำตามค้างอยู่ ดูชื่อด้วย <code class="inline-code">git status</code> แล้วลบหรือคืนค่าให้ครบก่อน</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 10</div>
                    <div class="step-detail">
                        <strong>เก็บกวาด (10 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Terminal</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker rm -f web-mind
docker rm -f web
docker image rm team-web:1.0 team-web:1.1
docker ps -a</pre>
</div>
                        <p>ลบ Image ของทีมได้เพราะสร้างใหม่จาก Dockerfile ได้เสมอ แล้วออกจากระบบแบบขั้นที่ 5 ถ้าใช้ Codespaces ตรวจว่า push งานครบก่อนหยุด</p>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">Image กับ Container ต่างกันอย่างไร</summary><p style="margin:8px 0 0;">Image คือแม่แบบอ่านอย่างเดียว Container คือสิ่งที่เปิดจากแม่แบบและกำลังทำงาน Image เดียวเปิดได้หลาย Container</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;"><code class="inline-code">-p 9000:80</code> ต้องเปิดเว็บที่ใด</summary><p style="margin:8px 0 0;"><code class="inline-code">http://localhost:9000</code> เพราะเลขซ้ายคือเครื่องเรา</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">แก้ <code class="inline-code">index.html</code> แล้วเว็บไม่เปลี่ยน เป็นเพราะอะไรได้บ้าง</summary><p style="margin:8px 0 0;">เปิดจาก Image ที่คัดลอกไฟล์ไว้แล้ว ต้อง build ใหม่และเปลี่ยน Container หรือเบราว์เซอร์จำหน้าเดิม</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมเก็บ Dockerfile ใน Git แต่ไม่เก็บ Image</summary><p style="margin:8px 0 0;">Dockerfile เป็นข้อความเล็ก ดูการแก้ไขได้ และสร้าง Image ใหม่ได้เสมอ ส่วน Image ไฟล์ใหญ่</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมไม่ควรใช้ <code class="inline-code">FROM nginx</code> เฉย ๆ</summary><p style="margin:8px 0 0;">จะได้รุ่น latest ซึ่งเปลี่ยนไปตามเวลา วันนี้กับเดือนหน้าอาจได้คนละรุ่น</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 9: Docker Image ของเว็บทีม</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานทีมและรายบุคคล ส่งลิงก์ก่อนเรียนสัปดาห์ที่ 14:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>ทีม:</strong> <code class="inline-code">Dockerfile</code>, <code class="inline-code">.dockerignore</code> และวิธีเปิดใน README รวมเข้า <code class="inline-code">main</code> ผ่าน Pull Request</li>
                    <li><strong>รายบุคคล:</strong> ภาพหน้าจอ <code class="inline-code">docker ps</code> ที่เห็น Container ชื่อเล่นของตนทำงานจาก <code class="inline-code">team-web:1.1</code> คู่กับหน้าเว็บ</li>
                    <li><strong>รายบุคคล:</strong> ตารางข้อความผิดพลาด 3 แบบจากขั้นที่ 4 พร้อมสาเหตุและวิธีแก้ด้วยคำของตนเอง</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• Build และเปิดได้จริงตาม README บนเครื่องอื่น (2 คะแนน)</li>
                    <li>• ระบุรุ่น และไม่มีไฟล์ที่ไม่เกี่ยวข้องใน Image (1 คะแนน)</li>
                    <li>• ทุกคนเปิด Container ของตนได้ (1 คะแนน)</li>
                    <li>• อธิบายข้อผิดพลาดและวิธีแก้ถูกต้อง (1 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/git-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/git-runner.js"); ?>"></script>
</body>

</html>
