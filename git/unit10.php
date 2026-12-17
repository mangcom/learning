<?php
$base_dir = "../";
$active_nav = "git";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 10: จัดการสภาพแวดล้อมในการทำงาน</title>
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
            <h2>หน่วยที่ 10: จัดการสภาพแวดล้อมในการทำงาน</h2>
            <p>สัปดาห์ที่ 14 | เวลาเรียน 3 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 2 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>สภาพแวดล้อม (Environment)</strong> คือทุกอย่างรอบตัวโปรแกรม เช่น รุ่นของโปรแกรม พอร์ต และค่าตั้งต่าง ๆ</p>
                    <p><code class="inline-code">compose.yaml</code> บันทึกวิธีเปิดทั้งระบบไว้ในไฟล์เดียว เพื่อนสั่ง <code class="inline-code">docker compose up -d</code> แล้วได้แบบเดียวกัน</p>
                    <p>ค่าที่<strong>ต่างกันในแต่ละเครื่อง</strong>และ<strong>ความลับ</strong>อยู่ใน <code class="inline-code">.env</code> ซึ่งไม่เก็บใน Git ส่วนตัวอย่างอยู่ใน <code class="inline-code">.env.example</code></p>
                </div>
            </section>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. บอกได้ว่าค่าใดควรอยู่ใน Git และค่าใดไม่ควร<br>2. อธิบายส่วนประกอบของ compose.yaml ได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. เขียน compose.yaml และเปิดระบบด้วยคำสั่งเดียวได้<br>2. แยกค่าของแต่ละเครื่องไว้ใน .env ได้<br>3. ตรวจว่าความลับไม่หลุดไปกับ Git และ Image ได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. เขียนคู่มือโดยนึกถึงคนที่มาทำต่อ<br>2. รับผิดชอบต่อข้อมูลลับของทีม</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 10</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-10-1">เรื่องที่ 10.1: จากคำสั่งยาวเป็น compose.yaml</a></li>
                    <li><a href="#topic-10-2">เรื่องที่ 10.2: ค่าที่ต่างกันในแต่ละเครื่อง</a></li>
                    <li><a href="#topic-10-3">เรื่องที่ 10.3: หลายบริการในไฟล์เดียว</a></li>
                    <li><a href="#topic-10-4">เรื่องที่ 10.4: ไม่ให้ความลับหลุด</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: เปิดด้วยคำสั่งเดียว (6 ขั้นตอน)</a></li>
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
                <h4 class="topic-title" id="topic-10-1">เรื่องที่ 10.1: จากคำสั่งยาวเป็น compose.yaml</h4>
                <p>คำสั่ง <code class="inline-code">docker run</code> ของหน่วยที่ 9 ยาวและพิมพ์ผิดง่าย เพื่อนพิมพ์ต่างไปนิดเดียวก็ได้ระบบไม่เหมือนกัน <strong>Docker Compose</strong> ให้เราเขียนสิ่งเดียวกันลงไฟล์ แล้วเก็บไว้ใน Git:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">compose.yaml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>services:
  web:
    image: nginx:1.30-alpine
    ports:
      - "8080:80"
    volumes:
      - .:/usr/share/nginx/html:ro</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="25%">ใน compose.yaml</th><th width="32%">ใน docker run</th><th>ความหมาย</th></tr>
                    <tr><td><code class="inline-code">services:</code></td><td></td><td>รายการบริการในระบบ</td></tr>
                    <tr><td><code class="inline-code">web:</code></td><td><code class="inline-code">--name web</code></td><td>ชื่อบริการ ตั้งเอง</td></tr>
                    <tr><td><code class="inline-code">image:</code></td><td><code class="inline-code">nginx:1.30-alpine</code></td><td>ใช้ Image ใด</td></tr>
                    <tr><td><code class="inline-code">ports:</code></td><td><code class="inline-code">-p 8080:80</code></td><td>ซ้ายเครื่องเรา ขวา Container</td></tr>
                    <tr><td><code class="inline-code">volumes:</code></td><td><code class="inline-code">-v "${PWD}:/..."</code></td><td>จุด <code class="inline-code">.</code> คือโฟลเดอร์ที่มีไฟล์นี้</td></tr>
                </table>
<div class="code-window" data-run-git data-setup="echo &#x27;&lt;h1&gt;แผนกไอที&lt;/h1&gt;&#x27; &gt; index.html
echo &#x27;services:&#x27; &gt; compose.yaml
echo &#x27;  web:&#x27; &gt;&gt; compose.yaml
echo &#x27;    image: nginx:1.30-alpine&#x27; &gt;&gt; compose.yaml
echo &#x27;    ports:&#x27; &gt;&gt; compose.yaml
echo &#x27;      - &quot;8080:80&quot;&#x27; &gt;&gt; compose.yaml
echo &#x27;    volumes:&#x27; &gt;&gt; compose.yaml
echo &#x27;      - .:/usr/share/nginx/html:ro&#x27; &gt;&gt; compose.yaml">
    <div class="code-header">
        <span class="code-lang">เปิดและปิดทั้งระบบ</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose up -d
docker compose ps
curl http://localhost:8080
docker compose down
docker ps -a</pre>
</div>
                <p><code class="inline-code">up</code> สร้างและเปิดให้ครบ <code class="inline-code">down</code> หยุดและลบ<strong>เฉพาะของโปรเจกต์นี้</strong> Compose ใช้ชื่อโฟลเดอร์เป็นชื่อโปรเจกต์ ถ้าแต่ละคนตั้งชื่อโฟลเดอร์ไม่ซ้ำกัน งานในเครื่องเดียวกันก็ไม่ปนกัน</p>
                <p><strong>YAML ใช้การย่อหน้าบอกว่าอะไรอยู่ในอะไร</strong> ใช้ช่องว่างครั้งละ 2 ช่อง ห้ามใช้ Tab ระดับเดียวกันต้องตรงกัน และมีช่องว่างหลัง <code class="inline-code">:</code> กับ <code class="inline-code">-</code></p>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> คลิก <code class="inline-code">compose.yaml</code> ลบช่องว่างหน้า <code class="inline-code">ports:</code> ออก 1 ช่อง บันทึก แล้วสั่ง <code class="inline-code">docker compose up -d</code> อ่านว่าบอกบรรทัดใด</div>
                <h4 class="topic-title" id="topic-10-2">เรื่องที่ 10.2: ค่าที่ต่างกันในแต่ละเครื่อง</h4>
                <p>ถ้าพอร์ต 8080 ในเครื่องมายด์มีคนใช้แล้ว มายด์ไม่ควรแก้ <code class="inline-code">compose.yaml</code> เพราะเป็นไฟล์ของทุกคน ให้เว้นที่ไว้ แล้วให้แต่ละเครื่องเติมค่าเองใน <code class="inline-code">.env</code>:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit10-environment.svg" alt="compose.yaml ชุดเดียวจาก Git ไปยังสามเครื่อง แต่ละเครื่องมีค่า WEB_PORT ใน .env ต่างกัน" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 10.1:</strong> ส่วนที่เหมือนกันอยู่ใน Git ส่วนที่ต่างกันอยู่ในเครื่อง
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
<div class="code-window" data-run-git data-setup="echo &#x27;&lt;h1&gt;แผนกไอที&lt;/h1&gt;&#x27; &gt; index.html
echo &#x27;services:&#x27; &gt; compose.yaml
echo &#x27;  web:&#x27; &gt;&gt; compose.yaml
echo &#x27;    image: nginx:1.30-alpine&#x27; &gt;&gt; compose.yaml
echo &#x27;    ports:&#x27; &gt;&gt; compose.yaml
echo &#x27;      - &quot;${WEB_PORT:-8080}:80&quot;&#x27; &gt;&gt; compose.yaml
echo &#x27;    volumes:&#x27; &gt;&gt; compose.yaml
echo &#x27;      - .:/usr/share/nginx/html:ro&#x27; &gt;&gt; compose.yaml
echo &#x27;# คัดลอกเป็น .env แล้วแก้ตามเครื่องของตน&#x27; &gt; .env.example
echo &#x27;WEB_PORT=8080&#x27; &gt;&gt; .env.example">
    <div class="code-header">
        <span class="code-lang">ใช้ค่าจาก .env</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cat compose.yaml
docker compose up -d
docker compose ps

# เครื่องนี้ขอใช้พอร์ตอื่น
cp .env.example .env
echo "WEB_PORT=9000" &gt; .env
docker compose up -d
docker compose ps
curl http://localhost:9000</pre>
</div>
                <p><code class="inline-code">${WEB_PORT:-8080}</code> อ่านว่า “ใช้ค่า WEB_PORT ถ้าไม่มีให้ใช้ 8080” คนที่ไม่มีปัญหาจึงไม่ต้องสร้าง <code class="inline-code">.env</code> เลย</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="28%">ไฟล์</th><th width="18%">เก็บใน Git</th><th>ใช้ทำอะไร</th></tr>
                    <tr><td><code class="inline-code">compose.yaml</code></td><td>✅</td><td>วิธีเปิดระบบ ทุกคนใช้ร่วมกัน</td></tr>
                    <tr><td><code class="inline-code">.env.example</code></td><td>✅</td><td>บอกว่ามีค่าใดให้ตั้ง ใส่ค่าตัวอย่าง <strong>ไม่ใส่ความลับจริง</strong></td></tr>
                    <tr><td><code class="inline-code">.env</code></td><td>❌</td><td>ค่าจริงของเครื่องนี้ อยู่ใน <code class="inline-code">.gitignore</code> ตั้งแต่หน่วยที่ 2</td></tr>
                </table>
                <h4 class="topic-title" id="topic-10-3">เรื่องที่ 10.3: หลายบริการในไฟล์เดียว</h4>
                <p>ทีมของเราต้องการ 2 แบบพร้อมกัน: <code class="inline-code">dev</code> ไว้แก้งานแล้วเห็นทันที และ <code class="inline-code">web</code> ไว้ดูของจริงก่อนเผยแพร่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">compose.yaml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>services:
  dev:
    image: nginx:1.30-alpine
    ports:
      - "127.0.0.1:${DEV_PORT:-8080}:80"
    volumes:
      - .:/usr/share/nginx/html:ro

  web:
    build: .
    image: team-web:1.2
    ports:
      - "${WEB_PORT:-8081}:80"</pre>
</div>
<div class="code-window" data-run-git data-setup="echo &#x27;&lt;h1&gt;รุ่นเดิม&lt;/h1&gt;&#x27; &gt; index.html
echo &#x27;FROM nginx:1.30-alpine&#x27; &gt; Dockerfile
echo &#x27;COPY . /usr/share/nginx/html/&#x27; &gt;&gt; Dockerfile
echo &#x27;services:&#x27; &gt; compose.yaml
echo &#x27;  dev:&#x27; &gt;&gt; compose.yaml
echo &#x27;    image: nginx:1.30-alpine&#x27; &gt;&gt; compose.yaml
echo &#x27;    ports:&#x27; &gt;&gt; compose.yaml
echo &#x27;      - &quot;127.0.0.1:${DEV_PORT:-8080}:80&quot;&#x27; &gt;&gt; compose.yaml
echo &#x27;    volumes:&#x27; &gt;&gt; compose.yaml
echo &#x27;      - .:/usr/share/nginx/html:ro&#x27; &gt;&gt; compose.yaml
echo &#x27;&#x27; &gt;&gt; compose.yaml
echo &#x27;  web:&#x27; &gt;&gt; compose.yaml
echo &#x27;    build: .&#x27; &gt;&gt; compose.yaml
echo &#x27;    image: team-web:1.2&#x27; &gt;&gt; compose.yaml
echo &#x27;    ports:&#x27; &gt;&gt; compose.yaml
echo &#x27;      - &quot;${WEB_PORT:-8081}:80&quot;&#x27; &gt;&gt; compose.yaml">
    <div class="code-header">
        <span class="code-lang">เทียบ dev กับ web</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose up -d --build
docker compose ps
echo "&lt;h1&gt;รุ่นใหม่&lt;/h1&gt;" &gt; index.html
curl http://localhost:8080
curl http://localhost:8081

# สร้าง Image ใหม่ web จึงเปลี่ยน
docker compose up -d --build
curl http://localhost:8081</pre>
</div>
                <p><code class="inline-code">build: .</code> คือสร้างจาก Dockerfile ในโฟลเดอร์นี้ ส่วน <code class="inline-code">127.0.0.1</code> หน้าพอร์ตคือ<strong>เปิดให้เฉพาะเครื่องเราเข้าได้</strong> ถ้าไม่ใส่ เครื่องอื่นในห้องก็อาจเปิดดูได้</p>
                <p>ระบบจริงมักมีบริการมากกว่านี้ เช่น เว็บ ฐานข้อมูล และหน้าจัดการ แต่ยังเปิดด้วยคำสั่งเดียวเหมือนเดิม</p>
                <h4 class="topic-title" id="topic-10-4">เรื่องที่ 10.4: ไม่ให้ความลับหลุด</h4>
                <p><strong>ความลับ</strong>คือสิ่งที่ใครได้ไปแล้วใช้แทนเราได้ เช่น รหัสผ่านฐานข้อมูลหรือ Token มีทางหลุด 2 ทางที่พบบ่อย</p>
                <p><strong>ทางที่ 1: ไปกับ Image</strong> เพราะ <code class="inline-code">COPY .</code> คัดลอกทุกไฟล์รวมถึง <code class="inline-code">.env</code> ด้วย <code class="inline-code">.gitignore</code> ไม่ช่วยเรื่องนี้ ต้องเขียนใน <code class="inline-code">.dockerignore</code>:</p>
<div class="code-window" data-run-git data-setup="echo &#x27;&lt;h1&gt;แผนกไอที&lt;/h1&gt;&#x27; &gt; index.html
echo &#x27;FROM nginx:1.30-alpine&#x27; &gt; Dockerfile
echo &#x27;COPY . /usr/share/nginx/html/&#x27; &gt;&gt; Dockerfile
echo &#x27;services:&#x27; &gt; compose.yaml
echo &#x27;  web:&#x27; &gt;&gt; compose.yaml
echo &#x27;    build: .&#x27; &gt;&gt; compose.yaml
echo &#x27;    image: team-web:1.2&#x27; &gt;&gt; compose.yaml
echo &#x27;    ports:&#x27; &gt;&gt; compose.yaml
echo &#x27;      - &quot;${WEB_PORT:-8081}:80&quot;&#x27; &gt;&gt; compose.yaml
echo &#x27;DB_PASSWORD=ตัวอย่าง-ไม่ใช่ของจริง&#x27; &gt; .env">
    <div class="code-header">
        <span class="code-lang">ความลับหลุดไปกับเว็บ</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose up -d --build
# ใครเปิดเว็บได้ก็อ่านรหัสผ่านได้
curl http://localhost:8081/.env

echo ".env" &gt; .dockerignore
docker compose up -d --build
curl http://localhost:8081/.env</pre>
</div>
                <p><strong>ทางที่ 2: ไปกับ Git</strong> เมื่อ commit แล้ว ลบไฟล์ทีหลังก็ยังอยู่ในประวัติ:</p>
<div class="code-window" data-run-git data-setup="git init
echo &quot;&lt;h1&gt;แผนกไอที&lt;/h1&gt;&quot; &gt; index.html
echo &quot;DB_PASSWORD=ตัวอย่าง-ไม่ใช่ของจริง&quot; &gt; .env">
    <div class="code-header">
        <span class="code-lang">ลบแล้วแต่ยังอยู่ในประวัติ</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git add .
git commit -m "เริ่มโครงงาน"
# เพิ่งเห็นว่ามี .env ติดไปด้วย
echo ".env" &gt; .gitignore
git rm --cached .env
git add .gitignore
git commit -m "เลิกเก็บ .env"
git status
git show HEAD~1:.env</pre>
</div>
                <div class="error-alert-box"><span class="error-title">🚨 ถ้าความลับหลุดขึ้น GitHub แล้ว</span> ทำตามลำดับ: <strong>1) เปลี่ยนรหัสผ่านหรือยกเลิก Token ทันที</strong> 2) แจ้งครูหรือทีม 3) ค่อยเอาไฟล์ออก การลบไฟล์อย่างเดียวไม่ช่วย เพราะอาจมีคนคัดลอกไปแล้ว</div>
                <div class="read-more">📖 อ่านเพิ่มเติม: <a href="https://docs.docker.com/compose/" target="_blank" rel="noopener">Docker Compose</a> · <a href="https://docs.docker.com/compose/how-tos/environment-variables/variable-interpolation/" target="_blank" rel="noopener">ตัวแปรใน compose.yaml</a> · <a href="https://docs.github.com/en/authentication/keeping-your-account-and-data-secure/removing-sensitive-data-from-a-repository" target="_blank" rel="noopener">GitHub: Removing sensitive data</a></div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน</h3>
                <p>เป้าหมาย: เพื่อนที่เพิ่ง clone งานไป เปิดเว็บของทีมได้ด้วย <strong>คำสั่งเดียว</strong> ใช้ได้ทั้ง Docker Desktop และ GitHub Codespaces</p>
                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>เริ่มคาบและแบ่งงาน (10 นาที)</strong>
                        <p>เตรียมเครื่องตาม<a href="unit09.php#workshop">หน่วยที่ 9 ขั้นที่ 1</a> แล้วตรวจของที่ค้าง ทีมสร้าง Issue “เปิดระบบด้วย Compose” ให้ 1 คนรับ คนอื่นทำตามในกิ่ง <code class="inline-code">practice/ชื่อเล่น</code> โดยไม่ push:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Terminal</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose version
docker ps
git switch main
git pull
git switch -c feature/24-compose</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>เขียน compose.yaml (25 นาที)</strong>
                        <p>สร้าง <code class="inline-code">compose.yaml</code> ข้าง <code class="inline-code">index.html</code> <strong>พิมพ์เอง</strong>เพื่อฝึกย่อหน้า:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">compose.yaml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>services:
  dev:
    image: nginx:1.30-alpine
    ports:
      - "127.0.0.1:${DEV_PORT:-8080}:80"
    volumes:
      - .:/usr/share/nginx/html:ro</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Terminal</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose config
docker compose up -d
docker compose ps</pre>
</div>
                        <p><code class="inline-code">config</code> ตรวจไฟล์และแสดงค่าที่จะใช้จริง ถ้าผ่านจึง <code class="inline-code">up</code> เปิด <code class="inline-code">http://localhost:8080</code> (Codespaces เปิดจากแท็บ PORTS) แก้ <code class="inline-code">index.html</code> 1 คำ รีเฟรช แล้วคืนค่าด้วย <code class="inline-code">git restore index.html</code></p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>no configuration file provided</strong> — อยู่ผิดโฟลเดอร์ หรือไฟล์ชื่อ <code class="inline-code">compose.yaml.txt</code></li>
                                <li><strong>did not find expected key</strong> — ย่อหน้าไม่ตรง ดูบรรทัดที่แจ้งและบรรทัดก่อนหน้า</li>
                                <li><strong>found a tab character</strong> — ใช้ Tab ให้เปลี่ยนเป็นช่องว่าง</li>
                                <li><strong>false schema</strong> — สะกดชื่อผิด เช่น <code class="inline-code">port</code> ต้องเป็น <code class="inline-code">ports</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>แยกค่าของแต่ละเครื่อง (20 นาที)</strong>
                        <p>สร้าง <code class="inline-code">.env.example</code> แล้วคัดลอกเป็น <code class="inline-code">.env</code> ของตนเอง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.env.example</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># คัดลอกเป็น .env แล้วแก้ตามเครื่องของตน
DEV_PORT=8080
WEB_PORT=8081</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Terminal</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cp .env.example .env
git status</pre>
</div>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li><code class="inline-code">git status</code> ต้องเห็น <code class="inline-code">.env.example</code> แต่<strong>ไม่เห็น</strong> <code class="inline-code">.env</code> ถ้าเห็นให้เพิ่ม <code class="inline-code">.env</code> ใน <code class="inline-code">.gitignore</code> ก่อนทำต่อ</li>
                            <li>แก้ <code class="inline-code">DEV_PORT</code> ใน <code class="inline-code">.env</code> เป็น 9000 แล้วสั่ง <code class="inline-code">docker compose up -d</code> เปิดที่พอร์ตใหม่</li>
                            <li>ลบ <code class="inline-code">.env</code> แล้ว <code class="inline-code">docker compose up -d</code> อีกครั้ง กลับไปพอร์ตใด เพราะอะไร</li>
                        </ol>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>เพิ่มบริการ web (20 นาที)</strong>
                        <p>เพิ่มต่อท้าย <code class="inline-code">compose.yaml</code> ให้ <code class="inline-code">web:</code> ตรงแนวเดียวกับ <code class="inline-code">dev:</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">compose.yaml (ส่วนที่เพิ่ม)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>  web:
    build: .
    image: team-web:1.2
    ports:
      - "${WEB_PORT:-8081}:80"</pre>
</div>
                        <p>เพิ่ม 3 บรรทัดนี้ใน <code class="inline-code">.dockerignore</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.dockerignore (ส่วนที่เพิ่ม)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>.env
.env.example
compose.yaml</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Terminal</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cp .env.example .env
docker compose up -d --build
docker compose ps</pre>
</div>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>เปิดทั้งพอร์ต 8080 และ 8081 ต้องได้เว็บเดียวกัน</li>
                            <li>เปิด <code class="inline-code">http://localhost:8081/.env</code> ต้องเป็น <strong>404</strong> แปลว่าไม่หลุดไปกับ Image</li>
                            <li>เปิด <code class="inline-code">http://localhost:8080/.env</code> จะเห็นไฟล์ เพราะ <code class="inline-code">dev</code> ผูกทั้งโฟลเดอร์ จึงเปิดให้เฉพาะเครื่องเราและใช้แค่ตอนพัฒนา</li>
                        </ol>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>port is already allocated</strong> — เปลี่ยนเลขใน <code class="inline-code">.env</code> ไม่ใช่ใน <code class="inline-code">compose.yaml</code></li>
                                <li><strong>web ไม่เปลี่ยนตามไฟล์</strong> — ลืม <code class="inline-code">--build</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>ให้เพื่อนเปิดตามคู่มือ (35 นาที)</strong>
                        <p>คนรับงานแทนที่หัวข้อ “เปิดเว็บด้วย Docker” ใน <code class="inline-code">README.md</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">README.md</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>## เปิดเว็บด้วย Docker

    docker compose up -d --build

- ตอนแก้งาน: http://localhost:8080
- ดูของจริงก่อนเผยแพร่: http://localhost:8081
- พอร์ตชนกัน: คัดลอก .env.example เป็น .env แล้วแก้เลข
- เลิกใช้: docker compose down</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Terminal (คนรับงาน)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git add .
git status
git commit -m "เปิดระบบด้วย Docker Compose (#24)"
git push -u origin feature/24-compose</pre>
</div>
                        <p>เปิด PR ที่เขียน <code class="inline-code">Closes #24</code> จากนั้น<strong>ผู้ตรวจ</strong>ปิดระบบของตน แล้วทำเหมือนเป็นคนใหม่ที่เพิ่งเข้าทีม ใช้โฟลเดอร์ใหม่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Terminal (ผู้ตรวจ)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose down
cd ..
git clone https://github.com/ton-it/team-web.git test-mind
cd test-mind
git switch feature/24-compose
docker compose up -d --build</pre>
</div>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>ทำตาม README เท่านั้น ห้ามถามเจ้าของ จดจุดที่งงแล้วเขียนเป็นความเห็นใน PR</li>
                            <li>ตั้งพอร์ตของตนเองใน <code class="inline-code">.env</code> แล้วเปิดใหม่ได้โดย <code class="inline-code">git status</code> ยังสะอาด</li>
                            <li>เจ้าของแก้ README ตามความเห็น แล้วจึง Approve และ Merge</li>
                        </ol>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>เก็บกวาด (10 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Terminal</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose down
docker image rm team-web:1.2
docker ps -a
git status</pre>
</div>
                        <p>สั่ง <code class="inline-code">docker compose down</code> ในทุกโฟลเดอร์ที่เคยเปิด แล้วออกจากระบบหรือหยุด Codespace ตาม<a href="unit09.php#workshop">หน่วยที่ 9 ขั้นที่ 5</a> ถ้า <code class="inline-code">.env</code> มีความลับให้ลบก่อนลุกจากเครื่อง</p>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมเก็บ <code class="inline-code">compose.yaml</code> ใน Git แต่ไม่เก็บ <code class="inline-code">.env</code></summary><p style="margin:8px 0 0;">compose.yaml เป็นวิธีเปิดระบบที่ทุกคนใช้เหมือนกัน ส่วน .env เป็นค่าเฉพาะเครื่องและอาจมีความลับ</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;"><code class="inline-code">${WEB_PORT:-8081}</code> ได้ค่าใดเมื่อไม่มีไฟล์ <code class="inline-code">.env</code></summary><p style="margin:8px 0 0;">8081</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;"><code class="inline-code">.env</code> อยู่ใน <code class="inline-code">.gitignore</code> แล้ว ยังหลุดได้อีกไหม</summary><p style="margin:8px 0 0;">ได้ ถ้า Dockerfile ใช้ COPY . แล้วไม่มี .env ใน .dockerignore หรือเคย commit ไปก่อนหน้านี้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;"><code class="inline-code">docker compose down</code> ลบ Container ของโปรเจกต์อื่นไหม</summary><p style="margin:8px 0 0;">ไม่ลบ เพราะทำเฉพาะโปรเจกต์ของโฟลเดอร์นี้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">เผลอ push รหัสผ่านขึ้น GitHub ต้องทำอะไรก่อน</summary><p style="margin:8px 0 0;">เปลี่ยนรหัสผ่านหรือยกเลิก Token ทันที แล้วค่อยเอาไฟล์ออก</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 10: ระบบที่เพื่อนเปิดได้ด้วยคำสั่งเดียว</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานทีมและรายบุคคล ส่งลิงก์ก่อนเรียนสัปดาห์ที่ 15:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>ทีม:</strong> <code class="inline-code">compose.yaml</code>, <code class="inline-code">.env.example</code> และ README รวมเข้า <code class="inline-code">main</code> ผ่าน Pull Request โดยไม่มี <code class="inline-code">.env</code> ใน Git</li>
                    <li><strong>รายบุคคล:</strong> ภาพหน้าจอ <code class="inline-code">docker compose ps</code> ที่ใช้พอร์ตของตนจาก <code class="inline-code">.env</code> (ไม่ใช่ 8080 หรือ 8081) คู่กับหน้าเว็บ</li>
                    <li><strong>รายบุคคล:</strong> ความเห็นใน PR อย่างน้อย 1 ข้อจากการทำตาม README (เจ้าของงานแสดงการแก้ตามความเห็น)</li>
                    <li><strong>รายบุคคล:</strong> ตอบสั้น ๆ ถ้าทีมมีรหัสผ่านฐานข้อมูล จะเก็บที่ใด และบอกเพื่อนอย่างไร</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 5 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• เปิดได้ด้วยคำสั่งเดียวบนเครื่องอื่น (2 คะแนน)</li>
                    <li>• แยกค่าของเครื่องออกจากไฟล์ที่ใช้ร่วมกัน (1 คะแนน)</li>
                    <li>• ไม่มีความลับหรือ <code class="inline-code">.env</code> ใน Git และ Image (1 คะแนน)</li>
                    <li>• คู่มือชัดเจนและปรับตามความเห็น (1 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="../assets/js/git-runner.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/git-runner.js"); ?>"></script>
</body>

</html>
