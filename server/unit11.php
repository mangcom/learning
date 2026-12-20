<?php
$base_dir = "../";
$active_nav = "server";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 11: Proxy และ AAA Server</title>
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
            <h2>หน่วยที่ 11: Proxy และ AAA Server</h2>
            <p>สัปดาห์ที่ 12 | เวลาเรียน 5 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>ลำดับกฎตัดสินผล</strong> Squid หยุดที่กฎแรกที่ตรง</p>
                    <p><strong>บัญชีอยู่ที่เดียว</strong> Proxy ถาม RADIUS และ RADIUS ถามฐานข้อมูล</p>
                    <p><strong>ทดสอบกรณีที่ต้องเข้าไม่ได้</strong> ระบบที่เปิดให้ทุกคนไม่มีใครแจ้งว่าเสีย</p>
                </div>
            </section>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. เปรียบเทียบ Forward Proxy กับ Reverse Proxy ได้<br>2. อธิบาย Authentication, Authorization, Accounting ได้<br>3. อธิบายการทำงานของ RADIUS และ Shared secret ได้<br>4. บอกข้อจำกัดของ Proxy กับ HTTPS และข้อกำหนดการเก็บประวัติได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. ติดตั้ง Squid และเขียนกฎตามเว็บ เวลา และผู้ใช้ได้<br>2. ติดตั้ง FreeRADIUS ที่ใช้ผู้ใช้จาก MariaDB ได้<br>3. เชื่อม Squid กับ FreeRADIUS และหาสาเหตุเมื่อใช้ไม่ได้<br>4. ใช้ SARG และ daloRADIUS โดยเข้าผ่าน SSH Tunnel ได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. รักษาความลับของค่าลับ รหัสผ่าน และประวัติการใช้งานของผู้อื่น<br>2. ทดสอบครบทั้งกรณีที่อนุญาตและไม่อนุญาต</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 11</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-11-1">เรื่องที่ 11.1: Forward Proxy และ Reverse Proxy</a></li>
                    <li><a href="#topic-11-2">เรื่องที่ 11.2: กฎแรกที่ตรงเป็นผู้ตัดสิน</a></li>
                    <li><a href="#topic-11-3">เรื่องที่ 11.3: Proxy เห็นอะไรใน HTTPS</a></li>
                    <li><a href="#topic-11-4">เรื่องที่ 11.4: AAA: ใคร ทำอะไรได้ ทำอะไรไป</a></li>
                    <li><a href="#topic-11-5">เรื่องที่ 11.5: RADIUS</a></li>
                    <li><a href="#topic-11-6">เรื่องที่ 11.6: ประวัติการใช้งานกับกฎหมาย</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: Proxy ที่รู้ว่าใครใช้งาน (7 ขั้นตอน)</a></li>
                    <li><a href="#review">คำถามทบทวน</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>หน่วยนี้มี<strong>แบบฝึก 3 ชุด</strong>ในหน้าเว็บ: ลำดับกฎของ Squid, AAA และการอ่านอาการ และมี<strong>ภาพเคลื่อนไหว RADIUS</strong> ในเรื่องที่ 11.5 ให้กดดูทีละขั้น <strong>ทายก่อน</strong>แล้วค่อยกดดูคำตอบ</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <h4 class="topic-title" id="topic-11-1">เรื่องที่ 11.1: Forward Proxy และ Reverse Proxy</h4>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit11-proxy.svg" alt="Forward Proxy รับคำขอแทนผู้ใช้ในบริษัทแล้วออกอินเทอร์เน็ต ส่วน Reverse Proxy รับคำขอแทนแอปของบริษัท" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 11.1:</strong> Reverse Proxy ทำไปแล้วในหน่วยที่ 8 หน่วยนี้ทำ Forward Proxy
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>องค์กรใช้ Forward Proxy เพื่อกำหนดว่าใครออกเว็บใดได้ และเก็บประวัติการใช้งาน ส่วน Cache ช่วยได้น้อยลงมาก เพราะเว็บเกือบทั้งหมดเป็น HTTPS</p>
                <h4 class="topic-title" id="topic-11-2">เรื่องที่ 11.2: กฎแรกที่ตรงเป็นผู้ตัดสิน</h4>
                <p><code class="inline-code">acl</code> ตั้งชื่อเงื่อนไข ส่วน <code class="inline-code">http_access</code> ตัดสิน Squid อ่านจากบนลงล่างและ<strong>หยุดที่กฎแรกที่ตรง</strong> ลำดับจึงสำคัญเท่ากับตัวกฎ:</p>
                <div id="rule-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-11-3">เรื่องที่ 11.3: Proxy เห็นอะไรใน HTTPS</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="16%">ชนิด</th><th width="36%">ที่อยู่</th><th>เนื้อหา</th><th>ปิดเฉพาะไฟล์ .iso</th></tr>
                    <tr><td><code class="inline-code">http://</code></td><td>เห็นทั้งหมด</td><td>เห็น</td><td>ได้</td></tr>
                    <tr><td><code class="inline-code">https://</code></td><td>เห็นเฉพาะชื่อโดเมนและพอร์ต (CONNECT)</td><td>ไม่เห็น</td><td>ไม่ได้ ปิดได้ทั้งโดเมนเท่านั้น</td></tr>
                </table>
                <p>การถอดรหัสกลางทาง (SSL Bump) ทำได้ทางเทคนิค แต่ต้องติดตั้ง CA ในทุกเครื่องและเปิดดูข้อมูลส่วนตัวของผู้ใช้ วิชานี้ไม่ใช้</p>
                <h4 class="topic-title" id="topic-11-4">เรื่องที่ 11.4: AAA: ใคร ทำอะไรได้ ทำอะไรไป</h4>
                <div id="aaa-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-11-5">เรื่องที่ 11.5: RADIUS</h4>
                <p><strong>RADIUS</strong> รวมบัญชีผู้ใช้ไว้ที่เดียว ให้ Wi-Fi, VPN, Switch และ Proxy มาถาม อุปกรณ์ที่มาถามเรียกว่า <strong>NAS</strong> (Network Access Server) และต้องมี <strong>Shared secret</strong> ตรงกัน:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit11-radius.svg" alt="client01 ส่งชื่อและรหัสให้ Squid, Squid ส่ง Access-Request ให้ FreeRADIUS, FreeRADIUS ค้นใน MariaDB แล้วตอบ Accept หรือ Reject" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 11.2:</strong> ใช้ UDP 1812 สำหรับตรวจผู้ใช้ และ 1813 สำหรับบันทึกการใช้งาน
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>ภาพต่อไปนี้ตาม somchai ตั้งแต่ขอเปิดเว็บจนได้หน้าเว็บ แล้วปิดท้ายด้วยสามกรณีที่ไม่สำเร็จ สังเกตว่า <strong>RADIUS ตอบว่าเป็นใคร ส่วน Squid ตัดสินว่าไปเว็บใดได้</strong>:</p>
                <div id="radius-animation"><p>ภาพเคลื่อนไหวนี้ต้องเปิด JavaScript</p></div>
                <p>ภาพนี้ไม่มี Accounting เพราะ Squid ไม่ส่งข้อมูลการใช้งานให้ RADIUS อุปกรณ์อื่น เช่น Wi-Fi และ VPN ส่ง <code class="inline-code">Accounting-Request</code> ชนิด Start และ Stop มาที่พอร์ต 1813 ซึ่งจะจำลองด้วย <code class="inline-code">radclient</code> ในปฏิบัติการ</p>
                <p>RADIUS ผ่าน UDP ซ่อนเฉพาะรหัสผ่านด้วย MD5 ซึ่งอ่อนแอ ปี 2024 พบช่องโหว่ <strong>BlastRADIUS</strong> ที่ปลอมคำตอบ Accept ได้ จึงต้องใช้ค่าลับยาวแบบสุ่ม ใช้ <code class="inline-code">Message-Authenticator</code> และอยู่ในวงที่ควบคุมได้ ข้ามเครือข่ายให้ใช้ RADIUS over TLS หรือ VPN</p>
                <div style="border:1px solid #a5b4fc; border-left:5px solid #4338ca; border-radius:6px; background:#eef2ff; padding:12px 16px; margin:16px 0;">
                <p style="margin:0 0 6px;"><strong>🌐 Private กับ Public IP: ใครเห็น IP ใด</strong></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="22%">ผู้บันทึก</th><th width="28%">เห็นต้นทางเป็น</th><th>ความหมาย</th></tr>
                    <tr><td>Squid</td><td>192.168.10.50</td><td>Private IP ของลูกข่าย จึงรู้ว่าเป็นเครื่องใด</td></tr>
                    <tr><td>เว็บปลายทาง</td><td>Public IP ขององค์กร</td><td>ทุกคนในองค์กรดูเหมือนคนเดียวกัน</td></tr>
                </table>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>ได้รับแจ้งว่า Public IP ขององค์กรทำผิด</strong> ต้องมีเวลาและพอร์ตต้นทางด้วย แล้วเทียบกับ Log ภายในจึงจะรู้ว่าเป็นเครื่องใด นี่คือเหตุผลที่ต้องเก็บ Log และตั้งเวลาให้ตรง</li>
                            <li><strong>ห้ามเปิด Squid (3128) บน Public IP ให้ทุกคน</strong> ผู้อื่นจะใช้เครื่องเราเป็นทางผ่าน และความผิดจะชี้มาที่ Public IP ของเรา</li>
                            <li><strong>RADIUS (1812)</strong> อยู่ฝั่ง Private เช่นกัน เฉพาะอุปกรณ์ที่ลงทะเบียนเป็น client เท่านั้นที่ควรเข้าถึง</li>
                        </ul>
                <p style="margin:6px 0 0; font-size:0.9rem;">ทบทวน: <a href="unit4.php#topic-4-7">เรื่องที่ 4.7 Private IP กับ Public IP</a></p>
                </div>
                <h4 class="topic-title" id="topic-11-6">เรื่องที่ 11.6: ประวัติการใช้งานกับกฎหมาย</h4>
                <p>พ.ร.บ.คอมพิวเตอร์ให้ผู้ให้บริการเก็บข้อมูลจราจรอย่างน้อย 90 วัน ขณะเดียวกันประวัติการเข้าเว็บเป็น<strong>ข้อมูลส่วนบุคคล</strong>ตาม PDPA องค์กรจึงต้องแจ้งผู้ใช้ จำกัดผู้ที่ดูได้ และลบเมื่อพ้นกำหนด</p>
                <p><strong>ฝึกอ่านอาการก่อนลงมือทำ:</strong></p>
                <div id="sym-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน: Proxy ที่รู้ว่าใครใช้งาน</h3>
                <p>ใช้ <strong>server01</strong> และ <strong>client01</strong> ต่อจากหน่วยที่ 10 เว็บที่ใช้ทดสอบคือ example.com, example.org และ iana.org ซึ่งเป็นเว็บของผู้ดูแลชื่อโดเมน ผลลัพธ์มาจาก Ubuntu Server 26.04.1, Squid 7.7, FreeRADIUS 3.2.8, SARG 2.4.0 และ daloRADIUS 2.4</p>
                <p>📦 ชุดไฟล์แล็บ: <a href="assets/lab/unit11-lab.tar.gz" download>unit11-lab.tar.gz</a> (3 KB) มีไฟล์ตั้งค่าและสคริปต์สร้างปัญหา</p>
                <p class="read-more">📖 อ้างอิงแล็บ: <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=squid&amp;f=1" target="_blank" rel="noopener">Install Squid</a> และ <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=squid&amp;f=3" target="_blank" rel="noopener">Squid: Basic Authentication</a> จาก server-world.info (ภาษาอังกฤษ)</p>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>Squid: กำหนดเว็บและเวลา (40 นาที)</strong>
                        <p>ทำ Snapshot ของ server01 ชื่อ <code class="inline-code">11-before-unit11</code> แล้วติดตั้ง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo apt update
sudo apt install squid
sudo ss -lntp | grep 3128
sudo ufw allow in on ens33 to any port 3128 proto tcp comment 'PROXY LAB'</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>curl -I -x http://server01.vecskill.ovec:3128 http://example.com</pre>
</div>
                        <p>ได้ <code class="inline-code">403 Forbidden</code> จาก <code class="inline-code">squid/7.7</code> เพราะค่าเริ่มต้นให้ใช้เฉพาะในเครื่อง ใส่กฎของเราในไฟล์แยก ไม่แก้ <code class="inline-code">squid.conf</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ~
tar -xzf unit11-lab.tar.gz
sudo cp unit11-lab/squid-lab.conf /etc/squid/conf.d/lab.conf
sudo squid -k parse 2&gt;&amp;1 | grep -iE 'warn|error|fatal'
sudo systemctl reload squid</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/squid/conf.d/lab.conf</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># /etc/squid/conf.d/lab.conf : ชุดที่ 1 ยังไม่ถามชื่อผู้ใช้
acl lab src 192.168.10.0/24
acl blocked dstdomain .example.org .example.net
acl video dstdomain .iana.org
acl worktime time MTWHF 08:00-17:00
acl bigfile urlpath_regex -i \.(iso|exe|torrent)$

http_access deny !lab
http_access deny blocked
http_access deny bigfile
http_access deny video worktime
http_access allow lab</pre>
</div>
                        <p><code class="inline-code">squid -k parse</code> ต้องไม่แสดงอะไร <strong>ทายผลก่อน</strong>แล้วทดสอบ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cat &gt; ~/try.sh &lt;&lt;'EOF'
P=http://server01.vecskill.ovec:3128
for u in http://example.com https://example.com http://example.org https://www.example.org http://example.com/a.iso https://example.com/a.iso https://www.iana.org; do
  curl -s -m 15 -o /dev/null -w "%{http_code} proxy=%{http_connect}  $u\n" -x $P $u
done
EOF
bash ~/try.sh</pre>
</div>
                        <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:10px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ดูผลที่ถูกต้อง</summary>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><code class="inline-code">example.com</code> ได้ทั้งสองแบบ ส่วน <code class="inline-code">example.org</code> ถูกปิดทั้งสองแบบ (<code class="inline-code">403</code> หรือ <code class="inline-code">000 proxy=403</code>)</li>
                            <li><code class="inline-code">http://example.com/a.iso</code> ได้ <code class="inline-code">403</code> แต่ <strong><code class="inline-code">https://example.com/a.iso</code> ผ่านไปถึงเว็บ</strong> และได้ <code class="inline-code">404</code> เพราะ Squid ไม่เห็นชื่อไฟล์ใน HTTPS</li>
                            <li><code class="inline-code">www.iana.org</code> ขึ้นกับเวลา: ปิดวันจันทร์ถึงศุกร์ 08:00-17:00 ทดลองแก้ <code class="inline-code">worktime</code> ให้ตรงข้ามกับเวลาปัจจุบัน (อักษรวัน <code class="inline-code">S M T W H F A</code> คือ อาทิตย์ถึงเสาร์)</li>
                        </ul>
                        </details>
                        <p><strong>ผู้ใช้ยังเลี่ยง Proxy ได้</strong> เพราะ server01 ส่งต่ออินเทอร์เน็ตให้วง LAB ตั้งแต่หน่วยที่ 6 ปิดทางตรง แล้วทดสอบ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo ufw route insert 1 deny in on ens33 out on ens32 to any port 80,443 proto tcp comment 'USE PROXY'</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>curl -m 6 -I https://example.com
curl -I -x http://server01.vecskill.ovec:3128 https://example.com</pre>
</div>
                        <p>คำสั่งแรกต้องหมดเวลา คำสั่งที่สองต้องได้ ยกเลิกเมื่อทดสอบเสร็จ เพราะ <code class="inline-code">apt</code> ของ client01 ยังออกทางตรง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo ufw route delete deny in on ens33 out on ens32 to any port 80,443 proto tcp
sudo tail /var/log/squid/access.log</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>แก้กฎแล้วผลไม่เปลี่ยน</strong>: ลืม reload หรือมีกฎข้อก่อนหน้าที่ตรงอยู่แล้ว</li>
                                <li><strong><code class="inline-code">TCP_DENIED/403</code> ทุกเว็บ</strong>: คำขอไม่ได้มาจาก <code class="inline-code">192.168.10.0/24</code> ดู IP ในช่องที่สามของ access.log</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>FreeRADIUS: ผู้ใช้คนแรก (30 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo apt install freeradius freeradius-mysql freeradius-utils
systemctl is-active freeradius
sudo ss -lnup | grep -E '1812|1813'
openssl passwd -6</pre>
</div>
                        <p>คำสั่งสุดท้ายถามรหัสผ่านแล้วให้ค่าแฮช คัดลอกไปใส่<strong>บนสุด</strong>ของไฟล์ผู้ใช้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo cp -p /etc/freeradius/3.0/mods-config/files/authorize /root/authorize.org
sudo nano /etc/freeradius/3.0/mods-config/files/authorize</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">บนสุดของ authorize (บรรทัดที่สองต้องย่อหน้า)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>web01 Crypt-Password := "วางค่าแฮชที่ขึ้นต้นด้วย $6$"
      Reply-Message := "Hello, %{User-Name}"</pre>
</div>
                        <p>เปิดบันทึกผลการเข้าใช้: ใน <code class="inline-code">/etc/freeradius/3.0/radiusd.conf</code> หัวข้อ <code class="inline-code">log</code> เปลี่ยน <code class="inline-code">auth = no</code> เป็น <code class="inline-code">auth = yes</code> <strong>คงค่า <code class="inline-code">auth_badpass</code> และ <code class="inline-code">auth_goodpass</code> เป็น <code class="inline-code">no</code></strong> ไม่เช่นนั้นรหัสผ่านจะลงใน Log:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo freeradius -XC | tail -1
sudo systemctl restart freeradius
radtest web01 รหัสผ่าน 127.0.0.1 0 testing123
radtest web01 wrong 127.0.0.1 0 testing123
radtest web01 รหัสผ่าน 127.0.0.1 0 badsecret
sudo tail -5 /var/log/freeradius/radius.log</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="22%">กรณี</th><th>ผล</th></tr>
                    <tr><td>รหัสถูก</td><td><code class="inline-code">Received Access-Accept</code> และ Reply-Message</td></tr>
                    <tr><td>รหัสผิด</td><td><code class="inline-code">Received Access-Reject</code></td></tr>
                    <tr><td>ค่าลับผิด</td><td><strong>ไม่มีคำตอบเลย</strong> Log บอก <code class="inline-code">Shared secret is incorrect</code></td></tr>
                </table>
                        <p><code class="inline-code">testing123</code> เป็นค่าลับเริ่มต้นที่ทุกคนรู้ ใช้ได้เฉพาะจากในเครื่อง ห้ามใช้กับอุปกรณ์จริง</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>บริการไม่เริ่ม</strong>: <code class="inline-code">sudo freeradius -XC</code> บอกไฟล์และบรรทัดที่ผิด</li>
                                <li><strong>ต้องการดูทุกขั้นตอน</strong>: <code class="inline-code">sudo systemctl stop freeradius</code> แล้ว <code class="inline-code">sudo freeradius -X</code> หน้าจอนี้แสดงรหัสผ่าน จึงใช้กับบัญชีทดสอบเท่านั้น</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>ย้ายผู้ใช้ไป MariaDB และบันทึกการใช้งาน (40 นาที)</strong>
                        <p>ใช้ MariaDB จากหน่วยที่ 9 สร้างฐานและบัญชีเฉพาะ ใช้รหัสที่สุ่มจาก <code class="inline-code">openssl rand -hex 16</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">MariaDB (sudo mariadb)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE DATABASE radius;
CREATE USER 'radius'@'localhost' IDENTIFIED BY 'รหัสที่สุ่มได้';
GRANT SELECT, INSERT, UPDATE, DELETE ON radius.* TO 'radius'@'localhost';
exit</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo cat /etc/freeradius/3.0/mods-config/sql/main/mysql/schema.sql | sudo mariadb radius
sudo install -o freerad -g freerad -m 640 ~/unit11-lab/sql-lab /etc/freeradius/3.0/mods-available/sql-lab
sudo nano /etc/freeradius/3.0/mods-available/sql-lab
sudo ln -s ../mods-available/sql-lab /etc/freeradius/3.0/mods-enabled/sql
sudo cp -p /root/authorize.org /etc/freeradius/3.0/mods-config/files/authorize</pre>
</div>
                        <p>ใน <code class="inline-code">sql-lab</code> เปลี่ยน <code class="inline-code">CHANGE_ME</code> เป็นรหัสของฐานข้อมูล <strong>ก่อนเริ่มใช้</strong> มีค่าเริ่มต้นอันตรายหนึ่งจุด: FreeRADIUS เขียน<strong>รหัสผ่านที่ผู้ใช้พิมพ์เป็นข้อความธรรมดา</strong>ลงตาราง <code class="inline-code">radpostauth</code> ทุกครั้ง แก้ให้เก็บค่าว่าง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo sed -i "s/'%{%{User-Password}:-%{Chap-Password}}'/''/" /etc/freeradius/3.0/mods-config/sql/main/mysql/queries.conf
sudo grep -c 'User-Password' /etc/freeradius/3.0/mods-config/sql/main/mysql/queries.conf
sudo freeradius -XC | tail -1
sudo systemctl restart freeradius</pre>
</div>
                        <p><code class="inline-code">grep -c</code> ต้องได้ <code class="inline-code">0</code> เพิ่มผู้ใช้ 3 คน สร้างค่าแฮชของแต่ละคนด้วย <code class="inline-code">openssl passwd -6</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">MariaDB (sudo mariadb radius)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>INSERT INTO radcheck (username, attribute, op, value) VALUES
  ('somchai', 'Crypt-Password', ':=', 'แฮชของ somchai'),
  ('anan',    'Crypt-Password', ':=', 'แฮชของ anan'),
  ('krit',    'Crypt-Password', ':=', 'แฮชของ krit'),
  ('anan',    'Login-Time',     ':=', 'Wk0800-1700');
INSERT INTO radusergroup (username, groupname, priority) VALUES
  ('somchai', 'staff', 1), ('anan', 'staff', 1), ('krit', 'it', 1);
INSERT INTO radgroupreply (groupname, attribute, op, value) VALUES
  ('staff', 'Session-Timeout', '=', '3600'), ('it', 'Session-Timeout', '=', '28800');</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>radtest somchai รหัสผ่าน 127.0.0.1 0 testing123
radtest krit รหัสผ่าน 127.0.0.1 0 testing123
radtest anan รหัสผ่าน 127.0.0.1 0 testing123
sudo mariadb radius -e 'SELECT username, pass, reply, authdate FROM radpostauth'</pre>
</div>
                        <p>somchai ได้ <code class="inline-code">Session-Timeout = 3600</code>, krit ได้ <code class="inline-code">28800</code> ส่วน anan ผ่านเฉพาะวันจันทร์ถึงศุกร์ 08:00-17:00 ช่อง <code class="inline-code">pass</code> ต้องว่าง จำลองการบันทึกการใช้งานแบบที่อุปกรณ์ Wi-Fi ส่งมา:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>printf 'Acct-Status-Type=Start\nAcct-Session-Id=LAB001\nUser-Name=somchai\nNAS-IP-Address=192.168.10.10\n' | radclient 127.0.0.1 acct testing123
printf 'Acct-Status-Type=Stop\nAcct-Session-Id=LAB001\nUser-Name=somchai\nNAS-IP-Address=192.168.10.10\nAcct-Session-Time=900\nAcct-Input-Octets=1048576\nAcct-Output-Octets=20971520\n' | radclient 127.0.0.1 acct testing123
sudo mariadb radius -e 'SELECT username, acctsessiontime, acctinputoctets, acctoutputoctets FROM radacct'</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">Access denied for user 'radius'@'localhost'</code> ใน radius.log</strong>: รหัสใน <code class="inline-code">sql-lab</code> ไม่ตรงกับ MariaDB</li>
                                <li><strong><code class="inline-code">Invalid user</code> ของ anan</strong>: ถ้าอยู่นอกเวลาที่กำหนด ถือว่าถูกต้อง</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>ให้ Squid ถาม FreeRADIUS (30 นาที)</strong>
                        <p>เพิ่ม Squid เป็น NAS ใช้ค่าลับใหม่จาก <code class="inline-code">openssl rand -hex 16</code> ใส่ให้ตรงกันทั้งสองไฟล์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เพิ่มท้าย /etc/freeradius/3.0/clients.conf</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>client squid {
    ipaddr = 192.168.10.10
    secret = ค่าลับที่สุ่มได้
    require_message_authenticator = no
    shortname = squid
}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo install -m 640 -o root -g proxy /dev/null /etc/squid/radius.conf
sudo nano /etc/squid/radius.conf</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/squid/radius.conf</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>server 192.168.10.10
secret ค่าลับเดียวกัน
identifier squid</pre>
</div>
                        <p>ตัวช่วยของ Squid ยังไม่ส่ง <code class="inline-code">Message-Authenticator</code> จึงต้องยกเว้นให้เฉพาะ client นี้ ยอมรับได้เพราะข้อมูลไม่ออกจากเครื่อง <strong>อุปกรณ์อื่นให้ใช้ <code class="inline-code">yes</code></strong> ทดสอบตัวช่วยก่อนต่อกับ Squid พิมพ์ <code class="inline-code">somchai รหัสผ่าน</code> แล้ว Enter ต้องได้ <code class="inline-code">OK</code> (Ctrl+C เพื่อออก):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo systemctl restart freeradius
sudo -u proxy /usr/lib/squid/basic_radius_auth -f /etc/squid/radius.conf</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo cp ~/unit11-lab/squid-auth.conf /etc/squid/conf.d/lab.conf
sudo squid -k parse 2&gt;&amp;1 | grep -iE 'warn|error|fatal'
sudo systemctl restart squid</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/squid/conf.d/lab.conf (ชุดใหม่)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># /etc/squid/conf.d/lab.conf : ชุดที่ 2 ถามชื่อผู้ใช้จาก FreeRADIUS
auth_param basic program /usr/lib/squid/basic_radius_auth -f /etc/squid/radius.conf
auth_param basic children 5
auth_param basic realm Company Proxy
auth_param basic credentialsttl 10 minutes

acl lab src 192.168.10.0/24
acl blocked dstdomain .example.org .example.net
acl it_staff proxy_auth krit nok
acl member proxy_auth REQUIRED

http_access deny !lab
http_access allow it_staff
http_access deny blocked
http_access allow member</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>P=http://server01.vecskill.ovec:3128
curl -I -x $P https://example.com
curl -I -x $P -U somchai https://example.com
curl -I -x $P -U somchai https://example.org
curl -I -x $P -U krit https://example.org</pre>
</div>
                        <p>ผลตามลำดับ: <code class="inline-code">407</code> (ต้องบอกชื่อ), <code class="inline-code">200</code>, <code class="inline-code">403</code>, <code class="inline-code">200</code> และ <code class="inline-code">access.log</code> มีชื่อผู้ใช้แล้ว <code class="inline-code">credentialsttl 10 minutes</code> แปลว่าเมื่อปิดบัญชีใน RADIUS ผู้ใช้อาจใช้ต่อได้อีกถึง 10 นาที</p>
                        <p><strong>ข้อจำกัด:</strong> Basic ส่งรหัสผ่านระหว่างเบราว์เซอร์กับ Proxy โดยไม่เข้ารหัส ใช้เฉพาะวงที่เชื่อถือได้ และ Squid ไม่ส่งข้อมูล Accounting ให้ RADIUS จึงดูการใช้งานจาก access.log</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">407</code> ทั้งที่รหัสถูก และรอ 10 วินาที</strong>: ค่าลับไม่ตรง หรือลืม <code class="inline-code">require_message_authenticator = no</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>แก้ปัญหา: เว็บผ่าน Proxy ผิดปกติ (35 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ~/unit11-lab
sudo bash break-aaa.sh random</pre>
</div>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>client01: ลองทั้งไม่ใส่ชื่อ, <code class="inline-code">-U somchai</code> กับ example.com และ <code class="inline-code">-U somchai</code> กับ example.org จดรหัสที่ได้และเวลาที่รอ</li>
                            <li>server01: <code class="inline-code">radtest</code> ด้วยบัญชีเดียวกัน เพื่อแยกว่าเสียที่ Squid หรือ RADIUS</li>
                            <li>ดู <code class="inline-code">sudo tail /var/log/freeradius/radius.log</code>, <code class="inline-code">journalctl -u freeradius -n 20</code>, <code class="inline-code">sudo ufw status numbered</code> และ <code class="inline-code">/etc/squid/conf.d/lab.conf</code></li>
                        </ol>
                        <p>ทำให้ครบโดยใช้เลข <code class="inline-code">1</code> ถึง <code class="inline-code">4</code> แทน <code class="inline-code">random</code> มีหนึ่งแบบที่<strong>ผู้ใช้ไม่บ่นเลย</strong> แต่อันตรายที่สุด</p>
                        <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:10px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ดูเฉลยหลังแก้ได้แล้ว</summary>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>แบบที่ 1 ค่าลับไม่ตรง</strong>: <code class="inline-code">407</code> หลังรอ 10 วินาที <code class="inline-code">radtest</code> ได้ Accept แต่ Log มี <code class="inline-code">Login incorrect ... from client squid</code> แก้ <code class="inline-code">secret</code> ใน <code class="inline-code">/etc/squid/radius.conf</code></li>
                            <li><strong>แบบที่ 2 กฎผิดลำดับ</strong>: ไม่ใส่ชื่อก็ได้ <code class="inline-code">200</code> และ example.org เปิดได้ มี <code class="inline-code">http_access allow lab</code> อยู่บนสุด ระบบใช้ได้แต่<strong>ไม่ป้องกันอะไรเลย</strong> จึงต้องทดสอบกรณีที่ต้องเข้าไม่ได้เสมอ</li>
                            <li><strong>แบบที่ 3 ฐานข้อมูล</strong>: <code class="inline-code">radtest</code> ได้ <code class="inline-code">No reply from server</code> Log มี <code class="inline-code">Access denied, this account is locked</code> แก้ด้วย <code class="inline-code">ALTER USER 'radius'@'localhost' ACCOUNT UNLOCK;</code> แล้ว restart freeradius</li>
                            <li><strong>แบบที่ 4 UFW</strong>: หมดเวลาโดยไม่มีรหัสตอบ มีกฎ DENY 3128 อยู่บนสุด</li>
                        </ul>
                        </details>
                        <p>จบแล้วคืนค่าด้วย <code class="inline-code">sudo bash break-aaa.sh restore</code></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>เสริม: รายงานการใช้เว็บด้วย SARG (20 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo apt install sarg
sudo sed -i 's/^resolve_ip.*/resolve_ip no/; s/^charset Latin1/charset UTF-8/' /etc/sarg/sarg.conf
sudo sarg
sudo chown root:www-data /var/lib/sarg
sudo chmod 750 /var/lib/sarg
sudo ls /var/lib/sarg
sudo nano /etc/apache2/sites-available/db-tools.conf</pre>
</div>
                        <p>เผยแพร่ผ่าน VirtualHost พอร์ต 8082 จากหน่วยที่ 9 ซึ่งเข้าได้เฉพาะผ่าน SSH Tunnel:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เพิ่มก่อนบรรทัด &lt;/VirtualHost&gt;</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>    Alias /sarg /var/lib/sarg
    &lt;Directory /var/lib/sarg&gt;
        Options -Indexes
        AllowOverride None
        Require all granted
    &lt;/Directory&gt;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo apache2ctl configtest
sudo systemctl restart apache2
cat /etc/cron.daily/sarg</pre>
</div>
                        <p>เปิด <code class="inline-code">ssh -L 8082:localhost:8082 server01</code> แล้วเข้า <code class="inline-code">http://localhost:8082/sarg/</code> ดู Top users, Top sites, Denied accesses และ Authentication Failures แพ็กเกจตั้งให้สร้างรายงานรายวัน รายสัปดาห์ และรายเดือนไว้แล้ว ตอบคำถาม:</p>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>ทำไมบางแถวเป็น <code class="inline-code">192.168.10.50</code> ไม่ใช่ชื่อคน (ดูว่าเกิดก่อนหรือหลังขั้นตอนที่ 4)</li>
                            <li><code class="inline-code">cat /etc/logrotate.d/squid</code> เก็บ Log กี่วัน ครบ 90 วันหรือไม่ ต้องแก้ค่าใด</li>
                            <li>ใครในองค์กรควรเปิดรายงานนี้ได้</li>
                        </ol>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">403 Forbidden</code></strong>: <code class="inline-code">www-data</code> อ่านโฟลเดอร์รายงานไม่ได้ ตรวจ <code class="inline-code">ls -ld /var/lib/sarg</code></li>
                                <li><strong><code class="inline-code">Unknown option resolve_ip</code></strong>: เป็นค่าเริ่มต้นของแพ็กเกจที่เขียนไม่ครบ คำสั่ง sed ข้างบนแก้ให้แล้ว</li>
                            </ul>
                        </div>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=squid&amp;f=5" target="_blank" rel="noopener">Squid Log report: SARG จาก server-world.info</a> (ภาษาอังกฤษ)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>เสริม: จัดการผู้ใช้ RADIUS ด้วย daloRADIUS (45 นาที)</strong>
                        <p>daloRADIUS ไม่มีใน Repository ของ Ubuntu ใช้รุ่น 2.4 จาก GitHub ของผู้พัฒนา (9 MB) โครงการทดสอบกับ Debian และ PHP 8.4 ส่วนเครื่องนี้เป็น PHP 8.5 จึงอาจพบข้อความเตือนบางหน้า สำรองฐานข้อมูลก่อน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>mkdir -p ~/backup
sudo mariadb-dump --single-transaction radius &gt; ~/backup/radius-before-dalo.sql
sudo apt install --no-install-recommends php-cli php-mysql php-mbstring php-curl php-gd php-ldap php-xml php-mail php-mail-mime php-net-smtp
cd ~
curl -fL -o daloradius-2.4.tar.gz https://github.com/lirantal/daloradius/archive/refs/tags/2.4.tar.gz
sudo mkdir -p /var/www/daloradius
sudo tar -xzf daloradius-2.4.tar.gz -C /var/www/daloradius --strip-components=1</pre>
</div>
                        <p>เพิ่มตารางของ daloRADIUS ในฐาน <code class="inline-code">radius</code> เดิม ข้อมูลผู้ใช้ที่มีอยู่ไม่หาย และสร้างบัญชีแยกจากของ FreeRADIUS:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd /var/www/daloradius/contrib/db
for f in fr3-mariadb-freeradius.sql mariadb-daloradius.sql mariadb-daloradius-dictionaries.sql migrations/*.sql update-performance-indexes.sql; do echo $f; sudo mariadb radius &lt; $f; done
sudo mariadb radius -e 'SELECT COUNT(*) FROM radcheck'</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">MariaDB (sudo mariadb)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>CREATE USER 'dalo'@'localhost' IDENTIFIED BY 'รหัสที่สุ่มได้อีกชุด';
GRANT ALL ON radius.* TO 'dalo'@'localhost';
exit</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd /var/www/daloradius/app/common/includes
sudo install -m 640 -o root -g www-data daloradius.conf.php.sample daloradius.conf.php
sudo nano daloradius.conf.php</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">แก้ 4 ค่าใน daloradius.conf.php</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>$configValues['CONFIG_DB_USER'] = 'dalo';
$configValues['CONFIG_DB_PASS'] = 'รหัสของ dalo';
$configValues['CONFIG_DB_NAME'] = 'radius';
$configValues['CONFIG_IFACE_PASSWORD_HIDDEN'] = 'yes';</pre>
</div>
                        <p><strong>เปลี่ยนรหัสเริ่มต้นก่อนเปิดหน้าเว็บ</strong> ทุกคนรู้ว่าบัญชีเริ่มต้นคือ <code class="inline-code">administrator</code> รหัส <code class="inline-code">radius</code> คำสั่งนี้ให้พิมพ์รหัสใหม่แล้วได้ค่าแฮช:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>php -r 'echo password_hash(trim(fgets(STDIN)), PASSWORD_DEFAULT), PHP_EOL;'</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">MariaDB (sudo mariadb radius)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>UPDATE operators SET password = 'วางค่าแฮชที่ขึ้นต้นด้วย $2y$' WHERE username = 'administrator';</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/apache2/sites-available/daloradius.conf</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># /etc/apache2/sites-available/daloradius.conf : เข้าได้เฉพาะจากในเครื่อง ใช้ผ่าน SSH Tunnel
Listen 127.0.0.1:8083
&lt;VirtualHost 127.0.0.1:8083&gt;
    ServerName localhost
    DocumentRoot /var/www/daloradius/app/operators
    &lt;Directory /var/www/daloradius/app/operators&gt;
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    &lt;/Directory&gt;
    &lt;Directory /var/www/daloradius/app/operators/notifications&gt;
        AllowOverride None
        Require all denied
    &lt;/Directory&gt;
    ErrorLog ${APACHE_LOG_DIR}/daloradius.error.log
    CustomLog ${APACHE_LOG_DIR}/daloradius.access.log combined
&lt;/VirtualHost&gt;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo mkdir -p /var/www/daloradius/var/log /var/www/daloradius/var/backup
sudo chown -R www-data:www-data /var/www/daloradius/var
sudo cp ~/unit11-lab/daloradius.conf /etc/apache2/sites-available/
sudo a2ensite daloradius
sudo apache2ctl configtest
sudo systemctl restart apache2
curl -sL -o /dev/null -w '%{http_code}\n' http://127.0.0.1:8083/</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh -L 8083:localhost:8083 server01</pre>
</div>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>เปิด <code class="inline-code">http://localhost:8083/</code> เข้าด้วย <code class="inline-code">administrator</code> และรหัสใหม่</li>
                            <li>เมนู <strong>Management &gt; Users &gt; List Users</strong> ต้องเห็น somchai, anan, krit ที่เพิ่มด้วย SQL</li>
                            <li>เพิ่มผู้ใช้ <code class="inline-code">nok</code> ด้วย <strong>New User</strong> เลือกชนิดรหัสผ่านแบบแฮช (เช่น Crypt-Password) ไม่ใช่ Cleartext-Password แล้วทดสอบด้วย <code class="inline-code">radtest</code></li>
                            <li>เมนู <strong>Accounting</strong> หา session <code class="inline-code">LAB001</code> ของ somchai และ <strong>Reports &gt; Last Connection Attempts</strong> ดูการเข้าที่ถูกปฏิเสธ</li>
                            <li>ดูตาราง <code class="inline-code">radcheck</code> ว่าหน้าเว็บเขียนแถวใดให้</li>
                        </ol>
                        <p>ปิดเครื่อง ทำ Snapshot ชื่อ <code class="inline-code">11-proxy-aaa</code> แล้วเปิดใหม่ เพิ่มกฎของ Proxy, รายชื่อ NAS และกลุ่มผู้ใช้ใน <code class="inline-code">server01.md</code> <strong>ไม่ใส่ค่าลับ</strong></p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>หน้าว่างหรือ <code class="inline-code">500</code></strong>: <code class="inline-code">sudo tail /var/log/apache2/daloradius.error.log</code> มักเป็นรหัสฐานข้อมูลใน <code class="inline-code">daloradius.conf.php</code></li>
                                <li><strong>หน้าเข้าสู่ระบบแสดง daloRADIUS 2.3</strong>: ซอร์สรุ่น 2.4 ยังเขียนเลขเดิมไว้ ไม่ใช่การดาวน์โหลดผิดรุ่น</li>
                                <li><strong>อย่าใช้ <code class="inline-code">install.sh</code> ของโครงการบนเครื่องนี้</strong>: สคริปต์ออกแบบสำหรับเครื่องเปล่า ส่วน server01 มีเว็บและฐานข้อมูลอื่นอยู่แล้ว</li>
                            </ul>
                        </div>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://github.com/lirantal/daloradius/blob/master/doc/install/INSTALL.debian.md" target="_blank" rel="noopener">คู่มือติดตั้ง daloRADIUS จากผู้พัฒนา</a> (ภาษาอังกฤษ)</p>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">403 กับ 407 จาก Squid ต่างกันอย่างไร</summary><p style="margin:8px 0 0;">403 คือถูกปฏิเสธด้วยกฎ ส่วน 407 คือต้องยืนยันตัวตนกับ Proxy ก่อน</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมปิดไฟล์ .iso ใน HTTPS ไม่ได้</summary><p style="margin:8px 0 0;">Squid เห็นเพียงชื่อโดเมนในคำสั่ง CONNECT ไม่เห็นเส้นทางและชื่อไฟล์</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ตั้ง Proxy แล้วผู้ใช้เลี่ยงไม่ใช้ได้อย่างไร และป้องกันอย่างไร</summary><p style="margin:8px 0 0;">ออกทางตรงผ่าน Router ถ้าเปิดไว้ ป้องกันด้วย Firewall ไม่ให้วงผู้ใช้ส่งต่อพอร์ต 80 และ 443 ออกไปเอง</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">Session-Timeout และ Login-Time เป็น A ตัวใดของ AAA</summary><p style="margin:8px 0 0;">Authorization เพราะกำหนดขอบเขตหลังจากรู้แล้วว่าเป็นใคร</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ค่า pass ในตาราง radpostauth เป็นปัญหาอย่างไร</summary><p style="margin:8px 0 0;">ค่าเริ่มต้นบันทึกรหัสผ่านที่ผู้ใช้พิมพ์เป็นข้อความธรรมดา ผู้ที่อ่านฐานข้อมูลหรือไฟล์สำรองได้จะเห็นทั้งหมด</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมต้องทดสอบกรณีที่ต้องเข้าไม่ได้ด้วย</summary><p style="margin:8px 0 0;">กฎที่ผิดลำดับอาจเปิดให้ทุกคน ระบบดูเหมือนใช้ได้ปกติจึงไม่มีใครแจ้ง</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 11: Proxy ขององค์กรพร้อมรายงาน</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานรายบุคคล ส่งก่อนเรียนสัปดาห์ที่ 13:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>เขียนกฎใหม่</strong>: ฝ่ายบัญชี (anan) เปิด iana.org ได้เฉพาะนอกเวลาทำงาน ฝ่ายอื่นเปิดได้ตลอด พร้อมอธิบายลำดับกฎ</li>
                    <li><strong>ตารางทดสอบ</strong> ผู้ใช้ 3 คนและกรณีไม่ใส่ชื่อ กับเว็บ 3 แห่ง: ผลที่คาดและผลจริง</li>
                    <li><strong>หลักฐาน AAA</strong>: ผล radtest ทั้งผ่านและไม่ผ่าน Session-Timeout ของสองกลุ่ม และแถวใน radacct (ปิดบังรหัสผ่านและค่าลับ)</li>
                    <li><strong>ข้อความแจ้งผู้ใช้</strong> ไม่เกินครึ่งหน้า: เก็บข้อมูลอะไร เพื่ออะไร นานเท่าใด และใครดูได้</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 10 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• กฎถูกต้องและอธิบายลำดับได้ (3 คะแนน)</li>
                    <li>• ตารางทดสอบครบทั้งกรณีเข้าได้และเข้าไม่ได้ (2 คะแนน)</li>
                    <li>• หลักฐาน AAA ครบสามส่วนและไม่เปิดเผยความลับ (3 คะแนน)</li>
                    <li>• ข้อความแจ้งผู้ใช้ชัดเจนและครบ (2 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="assets/js/practice-kit.js?v=<?php echo filemtime(__DIR__ . "/assets/js/practice-kit.js"); ?>"></script>
    <script src="assets/js/flow-player.js?v=<?php echo filemtime(__DIR__ . "/assets/js/flow-player.js"); ?>"></script>
    <script src="assets/js/radius-animation.js?v=<?php echo filemtime(__DIR__ . "/assets/js/radius-animation.js"); ?>"></script>
    <script src="assets/js/proxy-practice.js?v=<?php echo filemtime(__DIR__ . "/assets/js/proxy-practice.js"); ?>"></script>
</body>

</html>
