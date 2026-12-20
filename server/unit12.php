<?php
$base_dir = "../";
$active_nav = "server";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 12: Container และ IoT Platform</title>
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
            <h2>หน่วยที่ 12: Container และ IoT Platform</h2>
            <p>สัปดาห์ที่ 13 | เวลาเรียน 5 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>Container ลบแล้วสร้างใหม่ได้</strong> ข้อมูลที่ต้องเก็บอยู่ใน Volume</p>
                    <p><strong>ระบุ IP ให้ทุกพอร์ต</strong> เพราะ Docker ไม่ผ่านกฎของ UFW</p>
                    <p><strong>MQTT ต้องมีบัญชีและ ACL</strong> และ Broker อาจทิ้งข้อความโดยไม่บอก</p>
                </div>
            </section>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. เปรียบเทียบ VM กับ Container ได้<br>2. อธิบาย Image, Container, Volume และ Compose ได้<br>3. อธิบาย MQTT, topic, QoS และหน้าที่ของ Broker ได้<br>4. เปรียบเทียบ Mosquitto กับ EMQX รวมถึงสัญญาอนุญาตได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. ติดตั้ง Docker และจำกัดพอร์ตที่เปิดได้<br>2. ติดตั้ง Mosquitto ที่มีรหัสผ่านและ ACL ด้วย Compose ได้<br>3. สร้าง Flow ใน Node-RED เพื่อประมวลผลและแจ้งเตือนได้<br>4. หาสาเหตุจาก Log และใช้ EMQX กับ Portainer ผ่าน SSH Tunnel ได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. ไม่เก็บความลับในไฟล์ที่เผยแพร่<br>2. ตรวจแหล่งที่มา รุ่น และสัญญาอนุญาตของ Image ก่อนใช้</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 12</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-12-1">เรื่องที่ 12.1: VM กับ Container</a></li>
                    <li><a href="#topic-12-2">เรื่องที่ 12.2: Image, Container และ Volume</a></li>
                    <li><a href="#topic-12-3">เรื่องที่ 12.3: Docker Compose</a></li>
                    <li><a href="#topic-12-4">เรื่องที่ 12.4: Docker กับความปลอดภัย</a></li>
                    <li><a href="#topic-12-5">เรื่องที่ 12.5: MQTT</a></li>
                    <li><a href="#topic-12-6">เรื่องที่ 12.6: Mosquitto และ EMQX</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: วัดอุณหภูมิห้องเซิร์ฟเวอร์ (7 ขั้นตอน)</a></li>
                    <li><a href="#review">คำถามทบทวน</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>หน่วยนี้มี<strong>แบบฝึก 3 ชุด</strong>ในหน้าเว็บ: ข้อมูลอยู่หรือหาย, หัวข้อ MQTT และการอ่านอาการ <strong>ทายก่อน</strong>แล้วค่อยกดดูคำตอบ</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <h4 class="topic-title" id="topic-12-1">เรื่องที่ 12.1: VM กับ Container</h4>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit12-vm-container.svg" alt="VM แต่ละเครื่องมี OS และ Kernel ของตนเองบน Hypervisor ส่วน Container บรรจุแอปกับไลบรารีและใช้ Kernel เดียวกันผ่าน Docker Engine" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 12.1:</strong> ในทางปฏิบัติใช้คู่กัน: รัน Docker ใน VM เหมือนแล็บนี้
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <h4 class="topic-title" id="topic-12-2">เรื่องที่ 12.2: Image, Container และ Volume</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="16%">คำ</th><th width="48%">ความหมาย</th><th>คำสั่ง</th></tr>
                    <tr><td>Image</td><td>แม่แบบที่อ่านได้อย่างเดียว ซ้อนกันเป็นชั้น</td><td><code class="inline-code">docker pull</code>, <code class="inline-code">docker images</code></td></tr>
                    <tr><td>Container</td><td>Image ที่กำลังทำงาน มีชั้นเขียนได้ซึ่งหายเมื่อลบ</td><td><code class="inline-code">docker run</code>, <code class="inline-code">docker ps</code></td></tr>
                    <tr><td>Volume</td><td>ที่เก็บข้อมูลที่อยู่ต่อเมื่อ container ถูกลบ</td><td><code class="inline-code">docker volume ls</code></td></tr>
                    <tr><td>Registry</td><td>คลัง Image เช่น Docker Hub</td><td><code class="inline-code">docker login</code></td></tr>
                </table>
                <div id="life-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-12-3">เรื่องที่ 12.3: Docker Compose</h4>
                <p>เขียนทุก service, พอร์ต, Volume และค่าตั้งไว้ในไฟล์ <code class="inline-code">compose.yaml</code> ไฟล์เดียว เก็บใน Git ได้ และสร้างระบบเดิมซ้ำได้ด้วย <code class="inline-code">docker compose up -d</code> ใน network ของ Compose แต่ละ service <strong>เรียกกันด้วยชื่อ service</strong> ส่วนความลับแยกไว้ใน <code class="inline-code">.env</code> ซึ่งไม่เก็บใน Git</p>
                <p>ระบุรุ่นของ Image ให้ชัด เช่น <code class="inline-code">2.1.4-alpine</code> ไม่ใช้ <code class="inline-code">latest</code> เพราะเครื่องที่ติดตั้งคนละวันอาจได้คนละรุ่น</p>
                <h4 class="topic-title" id="topic-12-4">เรื่องที่ 12.4: Docker กับความปลอดภัย</h4>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>พอร์ตที่เปิดด้วย <code class="inline-code">-p</code> ไม่ผ่านกฎของ UFW</strong> เพราะ Docker เขียนกฎ iptables ของตนเองไว้ก่อน จึงต้องระบุ IP เช่น <code class="inline-code">127.0.0.1:1880:1880</code></li>
                            <li><strong>กลุ่ม <code class="inline-code">docker</code> เท่ากับ root</strong> ผู้ที่สั่ง Docker ได้ อ่านและแก้ได้ทุกไฟล์ของเครื่อง</li>
                            <li><strong>Image จากอินเทอร์เน็ตคือโปรแกรมของคนอื่น</strong> ใช้ของผู้พัฒนาโดยตรงหรือ Docker Official Image และอัปเดตสม่ำเสมอ</li>
                        </ul>
                <div style="border:1px solid #a5b4fc; border-left:5px solid #4338ca; border-radius:6px; background:#eef2ff; padding:12px 16px; margin:16px 0;">
                <p style="margin:0 0 6px;"><strong>🌐 Private กับ Public IP: <code class="inline-code">-p 8088:80</code> เปิดให้ใครบ้าง</strong></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="32%">เขียนแบบนี้</th><th width="32%">รอรับที่</th><th>ใครเข้าได้</th></tr>
                    <tr><td><code class="inline-code">-p 8088:80</code></td><td>ทุก IP ของเครื่อง รวม Public IP ถ้ามี</td><td>ทั้งอินเทอร์เน็ต แม้ UFW จะไม่ได้เปิด</td></tr>
                    <tr><td><code class="inline-code">-p 192.168.10.10:8088:80</code></td><td>Private IP ฝั่ง LAB</td><td>เฉพาะวง LAB</td></tr>
                    <tr><td><code class="inline-code">-p 127.0.0.1:8088:80</code></td><td>ในเครื่องเท่านั้น</td><td>ผ่าน Reverse Proxy หรือ SSH Tunnel</td></tr>
                </table>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>Container ก็มี Private IP ของตนเอง</strong> ปกติอยู่ในช่วง 172.17.0.0/16 ขึ้นไป ออกอินเทอร์เน็ตได้ด้วย NAT ของ Docker ถ้าองค์กรใช้วงซ้ำกับ Docker จะเข้าเครื่องในวงนั้นไม่ได้ เปลี่ยนช่วงได้ใน <code class="inline-code">/etc/docker/daemon.json</code></li>
                            <li><strong>MQTT พอร์ต 1883 ไม่เข้ารหัส</strong> ใช้เฉพาะในวง Private เซนเซอร์ที่ส่งผ่านอินเทอร์เน็ตต้องใช้ TLS ที่พอร์ต 8883 และมีรหัสประจำเครื่อง</li>
                        </ul>
                <p style="margin:6px 0 0; font-size:0.9rem;">ทบทวน: <a href="unit4.php#topic-4-7">เรื่องที่ 4.7 Private IP กับ Public IP</a></p>
                </div>
                <h4 class="topic-title" id="topic-12-5">เรื่องที่ 12.5: MQTT</h4>
                <p><strong>MQTT</strong> เป็นโปรโตคอลขนาดเล็กสำหรับอุปกรณ์ IoT ผู้ส่ง (publish) และผู้รับ (subscribe) ไม่รู้จักกัน ทุกข้อความผ่าน <strong>Broker</strong> ตาม<strong>หัวข้อ (topic)</strong>:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit12-iot.svg" alt="sensor01 ส่งอุณหภูมิไปที่ mosquitto, nodered รับไปประมวลผลและส่งแจ้งเตือนกลับ, viewer รับข้อมูล, ผู้ดูแลเข้า Node-RED ผ่าน SSH Tunnel" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 12.2:</strong> ระบบที่จะสร้างในแล็บ
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <div id="topic-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="12%">QoS</th><th width="40%">รับประกัน</th><th>เหมาะกับ</th></tr>
                    <tr><td>0</td><td>ส่งครั้งเดียว อาจหาย</td><td>อุณหภูมิที่ส่งทุก 10 วินาที</td></tr>
                    <tr><td>1</td><td>ถึงแน่นอน แต่อาจซ้ำ</td><td>การแจ้งเตือน</td></tr>
                    <tr><td>2</td><td>ถึงครั้งเดียวพอดี ช้าที่สุด</td><td>คำสั่งที่ทำซ้ำไม่ได้</td></tr>
                </table>
                <h4 class="topic-title" id="topic-12-6">เรื่องที่ 12.6: Mosquitto และ EMQX</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="24%"></th><th width="32%">Mosquitto</th><th>EMQX</th></tr>
                    <tr><td>จุดเด่น</td><td>เล็กและง่าย ตั้งค่าด้วยไฟล์</td><td>มี Dashboard, API, Rule Engine, ทำ Cluster ได้</td></tr>
                    <tr><td>RAM ที่วัดได้ในแล็บ</td><td>3 MB</td><td>304 MB</td></tr>
                    <tr><td>เข้าโดยไม่ใช้ชื่อ (ค่าปกติ)</td><td>ไม่ได้ เมื่อเปิด listener</td><td><strong>ได้</strong> ต้องปิดเอง</td></tr>
                    <tr><td>สัญญาอนุญาต</td><td>Open source (EPL/EDL)</td><td>BSL 1.1 ตั้งแต่รุ่น 5.9: ใช้ 1 node ได้ฟรีแต่ห้ามนำไปให้บริการต่อ, Cluster ต้องมี License</td></tr>
                    <tr><td>เหมาะกับ</td><td>งานเล็ก, อุปกรณ์ปลายทาง</td><td>อุปกรณ์จำนวนมาก, ต้องดูแลผ่านหน้าเว็บ</td></tr>
                </table>
                <p>EMQX จึง<strong>ไม่ใช่ open source</strong> ตามนิยามทั่วไปแล้ว แต่ซอร์สยังเปิดให้อ่าน และแต่ละรุ่นจะเปลี่ยนเป็น Apache 2.0 หลัง 4 ปี อ่านสัญญาอนุญาตก่อนเลือกใช้ในองค์กรเสมอ</p>
                <p><strong>ฝึกอ่านอาการก่อนลงมือทำ:</strong></p>
                <div id="iot-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน: วัดอุณหภูมิห้องเซิร์ฟเวอร์</h3>
                <p>ใช้ <strong>server01</strong> รัน container และ <strong>client01</strong> แทนเซนเซอร์ ผลลัพธ์มาจาก Ubuntu Server 26.04.1, Docker 29.1.3, Compose 2.40.3, Mosquitto 2.1.4, Node-RED 5.0.12, EMQX 6.3.3 และ Portainer 2.45.6</p>
                <p>📦 ชุดไฟล์แล็บ: <a href="assets/lab/unit12-lab.tar.gz" download>unit12-lab.tar.gz</a> (4 KB) ส่วน Image ดาวน์โหลดรวมประมาณ 480 MB และใช้พื้นที่ราว 1.9 GB <strong>ผู้สอนควรให้ทยอยดาวน์โหลดก่อนเรียน</strong></p>
                <p class="read-more">📖 อ้างอิงแล็บ: <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=docker&amp;f=1" target="_blank" rel="noopener">Install Docker</a> และ <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=docker&amp;f=7" target="_blank" rel="noopener">Use Docker Compose</a> จาก server-world.info (ภาษาอังกฤษ)</p>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>Docker: container แรก (30 นาที)</strong>
                        <p>ทำ Snapshot ของ server01 ชื่อ <code class="inline-code">12-before-unit12</code> แล้วติดตั้ง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo apt update
sudo apt install docker.io docker-compose-v2
sudo docker version
sudo docker pull nginx:stable-alpine
sudo docker images
sudo docker run -d --name web1 -p 8088:80 nginx:stable-alpine
sudo docker ps
curl -s localhost:8088 | head -4</pre>
</div>
                        <p>ดูว่า container เป็นเพียง process ของเครื่อง ไม่ใช่เครื่องใหม่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo docker exec web1 ps
ps -ef | grep '[n]ginx: master'
sudo docker logs web1 | tail -3
sudo docker stats --no-stream</pre>
</div>
                        <p>ใน container เห็น nginx เป็น PID 1 แต่ server01 เห็น process เดียวกันด้วย PID อื่น และเห็น Nginx ของหน่วยที่ 8 อยู่คู่กัน แล็บนี้ใช้ <code class="inline-code">sudo docker</code> ตลอด <strong>ไม่เพิ่มผู้ใช้เข้ากลุ่ม <code class="inline-code">docker</code></strong> เพราะเท่ากับให้สิทธิ์ root โดยไม่ต้องใส่รหัสผ่าน</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">permission denied while trying to connect to the docker API</code></strong>: ลืม <code class="inline-code">sudo</code></li>
                                <li><strong><code class="inline-code">toomanyrequests</code></strong>: Docker Hub จำกัดจำนวนดาวน์โหลดต่อ IP ทั้งห้องใช้ IP เดียวกัน ให้ผู้สอนบันทึก Image ด้วย <code class="inline-code">docker save</code> แล้วแจกไฟล์ให้ <code class="inline-code">docker load</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>สองเรื่องที่พลาดบ่อย: Firewall และข้อมูลหาย (30 นาที)</strong>
                        <p><strong>เรื่องที่ 1</strong> ไม่เคยเปิดพอร์ต 8088 ใน UFW ลองเข้าจาก client01:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo ufw status | grep 8088</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>curl -s -m 5 -o /dev/null -w '%{http_code}\n' http://server01.vecskill.ovec:8088</pre>
</div>
                        <p>ได้ <code class="inline-code">200</code> <strong>ทั้งที่ UFW ไม่ได้อนุญาต</strong> แก้ด้วยการระบุ IP ที่รับ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo docker rm -f web1
sudo docker run -d --name web1 -p 127.0.0.1:8088:80 nginx:stable-alpine</pre>
</div>
                        <p>client01 ต้องหมดเวลา แต่ <code class="inline-code">curl localhost:8088</code> บน server01 ยังได้</p>
                        <p><strong>เรื่องที่ 2</strong> แก้หน้าเว็บใน container แล้วสร้างใหม่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo docker exec web1 sh -c 'echo changed &gt; /usr/share/nginx/html/index.html'
curl localhost:8088
sudo docker rm -f web1
sudo docker run -d --name web1 -p 127.0.0.1:8088:80 nginx:stable-alpine
curl -s localhost:8088 | head -4</pre>
</div>
                        <p>คำว่า changed หายไป ทำซ้ำโดยเพิ่ม <code class="inline-code">-v site:/usr/share/nginx/html</code> ในคำสั่ง <code class="inline-code">run</code> <strong>ทั้งสองครั้ง</strong> คราวนี้ต้องอยู่ ลบของทดลองเมื่อเสร็จ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo docker rm -f web1
sudo docker volume rm site
sudo docker rmi nginx:stable-alpine</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>Mosquitto ที่ต้องใช้รหัสผ่าน (45 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ~
tar -xzf unit12-lab.tar.gz
cp -r unit12-lab/iot ~/iot
cd ~/iot
cat compose.yaml
cat mosquitto/mosquitto.conf mosquitto/acl
cp env.example .env
chmod 600 .env</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">compose.yaml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ระบบวัดอุณหภูมิห้องเซิร์ฟเวอร์: Mosquitto (MQTT) + Node-RED
name: iot
services:
  mosquitto:
    image: eclipse-mosquitto:2.1.4-alpine
    restart: unless-stopped
    ports:
      - "${BIND_IP}:1883:1883"
    volumes:
      - ./mosquitto:/mosquitto/config:ro
      - mosquitto-data:/mosquitto/data
    mem_limit: 64m
    logging: &amp;log
      options: { max-size: "5m", max-file: "3" }

  nodered:
    image: nodered/node-red:5.0.12
    restart: unless-stopped
    depends_on: [mosquitto]
    ports:
      - "127.0.0.1:1880:1880"
    environment:
      TZ: Asia/Bangkok
      MQTT_HOST: ${MQTT_HOST}
      MQTT_PASS: ${MQTT_PASS}
      ADMIN_HASH: ${ADMIN_HASH}
      CRED_SECRET: ${CRED_SECRET}
    volumes:
      - nodered-data:/data
      - ./nodered/settings.js:/data/settings.js:ro
    mem_limit: 384m
    logging: *log

volumes:
  mosquitto-data:
  nodered-data:</pre>
</div>
                        <p>สร้างรหัสผ่านของ 3 บัญชี ใช้โปรแกรมใน Image จึงไม่ต้องติดตั้งบนเครื่อง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo docker run --rm -it -v ./mosquitto:/c eclipse-mosquitto:2.1.4-alpine mosquitto_passwd -c /c/passwd sensor01
sudo docker run --rm -it -v ./mosquitto:/c eclipse-mosquitto:2.1.4-alpine mosquitto_passwd /c/passwd nodered
sudo docker run --rm -it -v ./mosquitto:/c eclipse-mosquitto:2.1.4-alpine mosquitto_passwd /c/passwd viewer
sudo docker compose up -d mosquitto
sudo docker compose ps</pre>
</div>
                        <p>สถานะเป็น <strong><code class="inline-code">Restarting</code></strong> หาสาเหตุเองก่อนอ่านต่อ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo docker compose logs mosquitto | tail
ls -l mosquitto
sudo docker run --rm eclipse-mosquitto:2.1.4-alpine id mosquitto</pre>
</div>
                        <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:10px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ดูสาเหตุและวิธีแก้</summary>
                        <p>Log บอก <code class="inline-code">Unable to open pwfile</code> ไฟล์เป็นของ root สิทธิ์ 600 แต่โปรแกรมใน container ทำงานด้วย <strong>UID 1883</strong> เรื่องสิทธิ์ไฟล์ใช้เลข UID เดียวกันทั้งในและนอก container เหมือน NFS ในหน่วยที่ 10:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo chown 1883:1883 mosquitto/passwd
sudo docker compose restart mosquitto
sudo docker compose ps</pre>
</div>
                        </details>
                        <p>ให้ client01 เป็นเซนเซอร์ เก็บรหัสในไฟล์แทนการพิมพ์ในคำสั่ง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo apt install mosquitto-clients
mkdir -p ~/.config
install -m 600 /dev/null ~/.config/mosquitto_pub
nano ~/.config/mosquitto_pub</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">~/.config/mosquitto_pub</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>-h server01.vecskill.ovec
-u sensor01
-P รหัสของsensor01</pre>
</div>
                        <p>เปิดอีกหน้าต่างหนึ่งเป็น viewer (ใส่รหัสของ viewer) แล้วส่งค่าจากหน้าต่างแรก:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01 (หน้าต่างที่ 2)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>mosquitto_sub -h server01.vecskill.ovec -u viewer -P รหัสของviewer -t 'room/#' -v</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01 (หน้าต่างที่ 1)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>mosquitto_pub -t room/server/temp -m 25
mosquitto_pub -t room/office/temp -m 99
mosquitto_pub -t room/office/temp -m 99 -q 1 -V 5 -d</pre>
</div>
                        <p>viewer เห็นเฉพาะ <code class="inline-code">room/server/temp 25</code> คำสั่งที่สอง<strong>ไม่แจ้งข้อผิดพลาดใดเลย</strong> ทั้งที่ ACL ปฏิเสธ คำสั่งที่สามใช้ MQTT 5 จึงเห็น <code class="inline-code">PUBACK ... RC:135</code> (Not authorized)</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">Connection Refused: not authorised</code></strong>: รหัสผิด หรือไม่ได้ใส่ชื่อ</li>
                                <li><strong>ข้อมูลนี้ยังไม่เข้ารหัส</strong>: พอร์ต 1883 ส่งรหัสผ่านเป็นข้อความธรรมดา ใช้เฉพาะวง LAB งานจริงใช้ 8883 พร้อม TLS</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>Node-RED ประมวลผลและแจ้งเตือน (40 นาที)</strong>
                        <p>Node-RED รันคำสั่งได้ทุกอย่างในตัวเอง จึงต้องมีรหัสผ่านก่อนเปิดใช้ สร้างค่าแฮชและค่าลับ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ~/iot
sudo docker run --rm -it --entrypoint node-red nodered/node-red:5.0.12 admin hash-pw
openssl rand -hex 16
nano .env</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.env</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>BIND_IP=192.168.10.10
MQTT_HOST=mosquitto
MQTT_PASS=รหัสของบัญชีnodered
CRED_SECRET=ค่าจาก openssl
ADMIN_HASH='ค่าแฮชที่ขึ้นต้นด้วย $2'</pre>
</div>
                        <p><strong>ต้องมี <code class="inline-code">' '</code> ครอบค่าแฮช</strong> ไม่เช่นนั้น Compose จะมอง <code class="inline-code">$</code> เป็นตัวแปร นำเข้า Flow ที่เตรียมไว้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo docker compose up -d
sudo docker compose cp nodered/flows.json nodered:/data/
sudo docker compose cp nodered/flows_cred.json nodered:/data/
sudo docker compose restart nodered
sudo docker compose logs --tail 5 nodered</pre>
</div>
                        <p>ต้องเห็น <code class="inline-code">Connected to broker: nodered@mqtt://mosquitto:1883</code> ส่งค่าจาก client01 แล้วดูผล:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>mosquitto_pub -t room/server/temp -m 26.5
mosquitto_pub -t room/server/temp -m 33</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>curl localhost:1880/status
sudo docker compose exec nodered cat /data/alerts.log
curl -s -o /dev/null -w '%{http_code}\n' localhost:1880/flows</pre>
</div>
                        <p>ค่าล่าสุดคือ 33 มีหนึ่งบรรทัดใน <code class="inline-code">alerts.log</code> และหน้าต่าง viewer ได้ <code class="inline-code">room/alert</code> ส่วน <code class="inline-code">/flows</code> ต้องได้ <code class="inline-code">401</code> เปิดหน้าเว็บผ่าน Tunnel:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh -L 1880:localhost:1880 server01</pre>
</div>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>เข้า <code class="inline-code">http://localhost:1880</code> ด้วย <code class="inline-code">admin</code></li>
                            <li>ดับเบิลคลิก function <code class="inline-code">store and check</code> เปลี่ยนเกณฑ์จาก 30 เป็น 28 แล้วกด <strong>Deploy</strong></li>
                            <li>ส่งค่า 29 จาก client01 ต้องมีการแจ้งเตือน</li>
                            <li>เพิ่มเอง: ห้อง <code class="inline-code">office</code> ต้องแก้ไฟล์ใดบ้างจึงจะส่งค่าได้</li>
                        </ol>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ล็อกอินไม่ได้</strong>: ค่าแฮชไม่ครบ ตรวจ <code class="inline-code">' '</code> ใน <code class="inline-code">.env</code> แล้ว <code class="inline-code">sudo docker compose up -d</code> (restart อย่างเดียวไม่อ่าน <code class="inline-code">.env</code> ใหม่)</li>
                                <li><strong>Image <code class="inline-code">node-red</code> ไม่ทำคำสั่งที่ต่อท้าย</strong>: ต้องใช้ <code class="inline-code">--entrypoint</code> ไม่เช่นนั้นจะเปิด Node-RED ขึ้นมาแทน</li>
                            </ul>
                        </div>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://nodered.org/docs/user-guide/runtime/securing-node-red" target="_blank" rel="noopener">Securing Node-RED จากผู้พัฒนา</a> (ภาษาอังกฤษ)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>แก้ปัญหา: ไม่มีค่าใหม่จากเซนเซอร์ (35 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ~/unit12-lab
sudo bash break-iot.sh random</pre>
</div>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>client01: ส่งค่าใหม่ ดูว่าสำเร็จ ถูกปฏิเสธ หรือหมดเวลา</li>
                            <li>server01 (ใน <code class="inline-code">~/iot</code>): <code class="inline-code">sudo docker compose ps</code> ดูสถานะและ IP ของพอร์ต</li>
                            <li><code class="inline-code">sudo docker compose logs --tail 20</code> ดูทั้งสอง service แล้วตรวจ <code class="inline-code">.env</code> และ <code class="inline-code">mosquitto/acl</code></li>
                        </ol>
                        <p>ทำให้ครบโดยใช้เลข <code class="inline-code">1</code> ถึง <code class="inline-code">4</code> แทน <code class="inline-code">random</code> แก้ <code class="inline-code">.env</code> แล้วใช้ <code class="inline-code">sudo docker compose up -d</code> แก้ <code class="inline-code">acl</code> แล้วใช้ <code class="inline-code">restart</code></p>
                        <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:10px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ดูเฉลยหลังแก้ได้แล้ว</summary>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>แบบที่ 1 รหัสของ Node-RED</strong>: client01 ส่งได้ Log ของ mosquitto มี <code class="inline-code">Client nodered ... disconnected: not authorised</code> แก้ <code class="inline-code">MQTT_PASS</code></li>
                            <li><strong>แบบที่ 2 ACL</strong>: ทุกอย่างดูปกติ ไม่มีข้อผิดพลาดใน Log ใช้ <code class="inline-code">-q 1 -V 5 -d</code> จึงเห็น <code class="inline-code">RC:135</code> หัวข้อของ sensor01 ใน <code class="inline-code">acl</code> ผิดห้อง</li>
                            <li><strong>แบบที่ 3 พอร์ต</strong>: client01 หมดเวลา <code class="inline-code">docker compose ps</code> แสดง <code class="inline-code">127.0.0.1:1883</code> แก้ <code class="inline-code">BIND_IP</code></li>
                            <li><strong>แบบที่ 4 ชื่อปลายทาง</strong>: Log ของ nodered มี <code class="inline-code">Connection failed to broker: nodered@mqtt://localhost:1883</code> แก้ <code class="inline-code">MQTT_HOST=mosquitto</code></li>
                        </ul>
                        </details>
                        <p>จบแล้วคืนค่าด้วย <code class="inline-code">sudo bash break-iot.sh restore</code></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>เสริม: EMQX และหน้าเว็บจัดการ (35 นาที)</strong>
                        <p>รันคู่กับ Mosquitto ที่พอร์ต 1884 ตั้งรหัสของ Dashboard ตั้งแต่เริ่ม แทนรหัสเริ่มต้นที่ทุกคนรู้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cp -r ~/unit12-lab/emqx ~/emqx
cd ~/emqx
install -m 600 /dev/null .env
nano .env
sudo docker compose up -d
sudo docker compose ps</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.env</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>DASH_PASS=รหัสที่ตั้งเอง</pre>
</div>
                        <p>รอประมาณ 30 วินาทีจนเป็น <code class="inline-code">healthy</code> แล้วลองส่ง<strong>โดยไม่ใช้ชื่อ</strong> (ไฟล์ตั้งค่าของ client01 ใส่ชื่อให้ จึงชี้ไปโฟลเดอร์อื่นชั่วคราว):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>XDG_CONFIG_HOME=/tmp mosquitto_pub -h server01.vecskill.ovec -p 1884 -t room/server/temp -m 1 -q 1 -d</pre>
</div>
                        <p>ได้ <code class="inline-code">CONNACK (0)</code> <strong>ใครก็ส่งได้</strong> ปิดด้วยบัญชีและ ACL สร้าง <code class="inline-code">users.csv</code> ชั่วคราว นำเข้า แล้วลบทั้งสองที่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">~/emqx/users.csv</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>user_id,password,is_superuser
sensor01,รหัสของsensor01,false
viewer,รหัสของviewer,false</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>chmod 644 acl.conf auth.hocon
sudo docker compose cp users.csv emqx:/opt/emqx/data/
sudo docker compose cp acl.conf emqx:/opt/emqx/data/
sudo docker compose cp auth.hocon emqx:/opt/emqx/data/
sudo docker compose exec emqx emqx ctl conf load --merge /opt/emqx/data/auth.hocon
sudo docker compose exec emqx rm /opt/emqx/data/users.csv
rm users.csv</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">acl.conf</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>%% สิทธิ์ของแต่ละบัญชี อ่านจากบนลงล่าง กฎแรกที่ตรงเป็นผู้ตัดสิน
{allow, {username, "sensor01"}, publish, ["room/server/temp"]}.
{allow, {username, "viewer"}, subscribe, ["room/#"]}.
{deny, all}.</pre>
</div>
                        <p>ต้องเห็น <code class="inline-code">load authentication on cluster ok</code> และ <code class="inline-code">load authorization on cluster ok</code> ส่งแบบไม่ใช้ชื่ออีกครั้งต้องถูกปฏิเสธ แล้วทดสอบด้วยบัญชี:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>mosquitto_pub -p 1884 -t room/server/temp -m 25 -q 1 -V 5 -d
mosquitto_pub -p 1884 -t room/office/temp -m 25 -q 1 -V 5 -d</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo docker compose logs --since 1m | grep authorization</pre>
</div>
                        <p>ข้อความที่สองได้ <code class="inline-code">RC:135</code> และ <strong>Log ของ EMQX บอกชื่อบัญชีและหัวข้อที่ถูกปฏิเสธ</strong> ซึ่ง Mosquitto ไม่บอก เปิด Dashboard:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh -L 18083:localhost:18083 server01</pre>
</div>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>เข้า <code class="inline-code">http://localhost:18083</code> ด้วย <code class="inline-code">admin</code> และรหัสใน <code class="inline-code">.env</code></li>
                            <li>เมนู <strong>Monitoring</strong>: เปิด <code class="inline-code">mosquitto_sub -p 1884</code> ค้างไว้ที่ client01 แล้วหาชื่อ viewer ในรายการ Clients และ Subscriptions</li>
                            <li>เมนู <strong>Access Control</strong>: หาบัญชีที่นำเข้า และกฎจาก <code class="inline-code">acl.conf</code></li>
                            <li>ใช้ <strong>WebSocket Client</strong> หรือ client01 ส่งค่า แล้วดูกราฟหน้าแรก</li>
                            <li>เทียบ RAM ของสอง Broker: <code class="inline-code">sudo docker stats --no-stream</code></li>
                        </ol>
                        <p>หยุด EMQX เมื่อเสร็จ เพื่อคืน RAM: <code class="inline-code">sudo docker compose stop</code></p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>แก้ <code class="inline-code">DASH_PASS</code> แล้วรหัสไม่เปลี่ยน</strong>: ค่านี้ใช้เฉพาะการเริ่มครั้งแรก เปลี่ยนภายหลังใน Dashboard</li>
                                <li><strong>Log มี <code class="inline-code">bootstrap_authn_built_in_database_failed</code> ทุกครั้งที่เริ่มใหม่</strong>: เพราะลบ <code class="inline-code">users.csv</code> แล้ว ไม่มีผลเสีย บัญชีที่นำเข้ายังอยู่ใน Volume</li>
                                <li><strong><code class="inline-code">load schema check failed</code></strong>: แก้ <code class="inline-code">auth.hocon</code> ผิดรูปแบบ ข้อความบอกชื่อค่าที่ผิด ระบบยังใช้ค่าเดิมอยู่</li>
                            </ul>
                        </div>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://docs.emqx.com/en/emqx/latest/access-control/authn/mnesia.html" target="_blank" rel="noopener">EMQX: Use Built-in Database จากผู้พัฒนา</a> (ภาษาอังกฤษ)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>เสริม: Portainer ดูแล container ผ่านหน้าเว็บ (25 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo docker volume create portainer_data
sudo docker run -d --name portainer --restart unless-stopped -p 127.0.0.1:9443:9443 -v /var/run/docker.sock:/var/run/docker.sock -v portainer_data:/data portainer/portainer-ce:2.45.6
sudo docker logs portainer 2&gt;&amp;1 | grep setup_token</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh -L 9443:localhost:9443 server01</pre>
</div>
                        <p>เปิด <code class="inline-code">https://localhost:9443</code> <strong>ภายใน 5 นาที</strong> (ใบรับรองสร้างเอง เบราว์เซอร์จะเตือน) ใส่ค่า setup token จาก Log แล้วตั้งผู้ดูแล:</p>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>หา container ของ <code class="inline-code">iot</code> ดู Logs, Stats และ Volume เทียบกับคำสั่งที่ใช้มา</li>
                            <li>หยุดและเริ่ม <code class="inline-code">mosquitto</code> จากหน้าเว็บ แล้วดู Log ของ Node-RED ว่าต่อกลับเองหรือไม่</li>
                            <li>ตอบ: ทำไมผู้ที่เข้า Portainer ได้จึงเท่ากับเป็น root ของ server01 (คำใบ้: <code class="inline-code">docker.sock</code>)</li>
                        </ol>
                        <p>หยุดเมื่อเลิกใช้ด้วย <code class="inline-code">sudo docker stop portainer</code> ปิดเครื่อง ทำ Snapshot ชื่อ <code class="inline-code">12-container-iot</code> แล้วเปิดใหม่ ระบบ <code class="inline-code">iot</code> ต้องกลับมาเอง เพิ่มรายชื่อ service, พอร์ต, Volume และบัญชีใน <code class="inline-code">server01.md</code> <strong>ไม่ใส่รหัสผ่าน</strong></p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>หน้าเว็บแจ้งหมดเวลาตั้งค่า</strong>: <code class="inline-code">sudo docker restart portainer</code> แล้วอ่าน setup token จากบรรทัดล่าสุดของ Log</li>
                            </ul>
                        </div>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://docs.portainer.io/start/install-ce/server/docker/linux" target="_blank" rel="noopener">Install Portainer CE จากผู้พัฒนา</a> (ภาษาอังกฤษ)</p>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">container ใน docker compose เรียกกันด้วยอะไร และทำไมใช้ localhost ไม่ได้</summary><p style="margin:8px 0 0;">ใช้ชื่อ service เพราะ localhost ใน container คือตัว container นั้นเอง</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมพอร์ตที่เปิดด้วย -p 8088:80 เข้าได้ทั้งที่ UFW ไม่อนุญาต</summary><p style="margin:8px 0 0;">Docker เขียนกฎ iptables ของตนเองซึ่งทำงานก่อนกฎของ UFW แก้ด้วยการระบุ IP เช่น 127.0.0.1:8088:80</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">docker compose down กับ down -v ต่างกันอย่างไร</summary><p style="margin:8px 0 0;">down ลบ container และ network ส่วน -v ลบ Volume ที่เก็บข้อมูลด้วย</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">room/+/temp รับ room/server/rack1/temp หรือไม่</summary><p style="margin:8px 0 0;">ไม่รับ เพราะ + แทนได้เพียงหนึ่งชั้น</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ส่ง MQTT สำเร็จแต่ไม่มีใครได้รับ ควรสงสัยอะไร</summary><p style="margin:8px 0 0;">ACL ปฏิเสธโดยไม่แจ้ง ตรวจด้วย MQTT 5 (RC:135) หรือหัวข้อที่ส่งกับที่รับไม่ตรงกัน</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">เพิ่มผู้ใช้เข้ากลุ่ม docker มีความเสี่ยงอะไร</summary><p style="margin:8px 0 0;">ผู้ใช้นั้น mount โฟลเดอร์ใดของเครื่องเข้า container ก็ได้ จึงมีสิทธิ์เท่ากับ root</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 12: ระบบ IoT สองห้อง</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานรายบุคคล ส่งก่อนเรียนสัปดาห์ที่ 14:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>เพิ่มห้อง office</strong>: บัญชี <code class="inline-code">sensor02</code> ที่เขียนได้เฉพาะ <code class="inline-code">room/office/temp</code> และหลักฐานว่าเขียนหัวข้อของห้อง server ไม่ได้</li>
                    <li><strong>แก้ Flow</strong> ให้ใช้เกณฑ์แจ้งเตือนต่างกันในแต่ละห้อง แนบภาพ Flow และข้อความแจ้งเตือน</li>
                    <li><strong>ทดสอบการอยู่รอดของข้อมูล</strong>: <code class="inline-code">docker compose down</code> แล้ว <code class="inline-code">up -d</code> ตรวจว่า Flow และ <code class="inline-code">alerts.log</code> ยังอยู่ และอธิบายว่าเพราะอะไร</li>
                    <li><strong>เปรียบเทียบ Mosquitto กับ EMQX</strong> สำหรับวิทยาลัยที่มีเซนเซอร์ 50 ตัว: RAM, การดูแล, สัญญาอนุญาต และข้อเสนอของตนเอง</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 10 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• บัญชีและ ACL ของสองห้องถูกต้อง มีหลักฐานทั้งได้และไม่ได้ (3 คะแนน)</li>
                    <li>• Flow แจ้งเตือนตามเกณฑ์ของแต่ละห้อง (3 คะแนน)</li>
                    <li>• ทดสอบ Volume และอธิบายได้ (2 คะแนน)</li>
                    <li>• เปรียบเทียบ Broker พร้อมเหตุผล (2 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="assets/js/practice-kit.js?v=<?php echo filemtime(__DIR__ . "/assets/js/practice-kit.js"); ?>"></script>
    <script src="assets/js/container-practice.js?v=<?php echo filemtime(__DIR__ . "/assets/js/container-practice.js"); ?>"></script>
</body>

</html>
