<?php
$base_dir = "../";
$active_nav = "server";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 13: สคริปต์และการดูแลระบบ</title>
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
            <h2>หน่วยที่ 13: สคริปต์และการดูแลระบบ</h2>
            <p>สัปดาห์ที่ 14 | เวลาเรียน 5 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>สคริปต์ต้องล้มเหลวให้เห็น</strong> ใช้ Exit code และ <code>set -euo pipefail</code></p>
                    <p><strong>ชุดสำรองที่ไม่เคยกู้ ยังไม่นับว่ามี</strong> และต้องมีสำเนานอกเครื่อง</p>
                    <p><strong>เตือนเมื่อไม่มีความสำเร็จ</strong> ไม่ใช่เฉพาะเมื่อล้มเหลว</p>
                </div>
            </section>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบาย Exit code และผลของ set -euo pipefail ได้<br>2. เปรียบเทียบ cron กับ systemd timer ได้<br>3. อธิบายหลัก 3-2-1, RPO และ RTO ได้<br>4. อธิบายหน้าที่ของ Prometheus, exporter และ Alertmanager ได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. ติดตั้งสคริปต์สำรองข้อมูลและตั้งเวลาได้<br>2. คัดลอกชุดสำรองข้ามเครื่องด้วย rsync และกุญแจที่จำกัดสิทธิ์ได้<br>3. กู้คืนฐานข้อมูลและไฟล์ตั้งค่าจากสำเนานอกเครื่องได้<br>4. ตั้งการเฝ้าดู แจ้งเตือน และหาสาเหตุเมื่อระบบดูแลเสียได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. ซ้อมกู้คืนสม่ำเสมอและบันทึกเวลาจริง<br>2. ปกป้องชุดสำรองเท่ากับข้อมูลจริง</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 13</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-13-1">เรื่องที่ 13.1: Bash script และ Exit code</a></li>
                    <li><a href="#topic-13-2">เรื่องที่ 13.2: cron และ systemd timer</a></li>
                    <li><a href="#topic-13-3">เรื่องที่ 13.3: หลักการสำรองข้อมูล 3-2-1</a></li>
                    <li><a href="#topic-13-4">เรื่องที่ 13.4: rsync</a></li>
                    <li><a href="#topic-13-5">เรื่องที่ 13.5: การเฝ้าดูด้วย Prometheus</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: server01 ที่ดูแลตัวเองได้ (7 ขั้นตอน)</a></li>
                    <li><a href="#review">คำถามทบทวน</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>หน่วยนี้มี<strong>แบบฝึก 3 ชุด</strong>ในหน้าเว็บ: Exit code, ตารางเวลา และการอ่านอาการ <strong>ทายก่อน</strong>แล้วค่อยกดดูคำตอบ</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <h4 class="topic-title" id="topic-13-1">เรื่องที่ 13.1: Bash script และ Exit code</h4>
                <p>ทุกคำสั่งจบด้วย <strong>Exit code</strong>: <code class="inline-code">0</code> คือสำเร็จ ค่าอื่นคือล้มเหลว ดูได้ด้วย <code class="inline-code">echo $?</code> เครื่องมือตั้งเวลาและระบบเฝ้าดู<strong>รู้ผลจากตัวเลขนี้เท่านั้น</strong> ไม่ได้อ่านข้อความบนจอ สคริปต์ที่ใช้จริงจึงควรขึ้นต้นด้วย <code class="inline-code">set -euo pipefail</code>:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="24%">ตัวเลือก</th><th>ผล</th></tr>
                    <tr><td><code class="inline-code">-e</code></td><td>หยุดเมื่อคำสั่งใดล้มเหลว</td></tr>
                    <tr><td><code class="inline-code">-u</code></td><td>หยุดเมื่อใช้ตัวแปรที่ไม่ได้ตั้งค่า เช่น <code class="inline-code">rm -rf "$DEST/"</code> ที่ <code class="inline-code">DEST</code> ว่าง</td></tr>
                    <tr><td><code class="inline-code">-o pipefail</code></td><td>ถือว่า pipe ล้มเหลว เมื่อคำสั่งใดใน pipe ล้มเหลว</td></tr>
                </table>
                <div id="exit-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-13-2">เรื่องที่ 13.2: cron และ systemd timer</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="22%"></th><th width="36%">cron</th><th>systemd timer</th></tr>
                    <tr><td>เขียนที่</td><td><code class="inline-code">/etc/cron.d/</code> หรือ <code class="inline-code">crontab -e</code></td><td>ไฟล์ <code class="inline-code">.timer</code> คู่กับ <code class="inline-code">.service</code></td></tr>
                    <tr><td>ผลการทำงาน</td><td>ส่งอีเมลในเครื่อง ถ้าไม่มีระบบอีเมลก็ทิ้ง</td><td>อยู่ใน <code class="inline-code">journalctl</code> และ <code class="inline-code">systemctl --failed</code></td></tr>
                    <tr><td>เครื่องปิดตอนถึงเวลา</td><td>ข้ามไปเลย</td><td>ทำย้อนหลังเมื่อเปิดเครื่อง ถ้าตั้ง <code class="inline-code">Persistent=true</code></td></tr>
                    <tr><td>เหมาะกับ</td><td>งานสั้นและง่าย</td><td>งานที่ต้องรู้ว่าสำเร็จหรือไม่</td></tr>
                </table>
                <div id="cron-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-13-3">เรื่องที่ 13.3: หลักการสำรองข้อมูล 3-2-1</h4>
                <p>ข้อมูล <strong>3</strong> สำเนา บนสื่อ <strong>2</strong> ชนิด และ <strong>1</strong> สำเนาอยู่นอกสถานที่ เพิ่มอีกข้อคือ <strong>ชุดที่ผู้บุกรุกเครื่องหลักลบไม่ได้</strong>:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit13-backup.svg" alt="server01 สำรองข้อมูลจริงไปดิสก์ลูกที่สองเวลา 01:30 แล้ว client01 มาดึงเองแบบอ่านอย่างเดียว งานจริงมีสำเนานอกสถานที่เพิ่ม" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 13.1:</strong> ให้เครื่องเก็บมาดึงเอง ผู้ที่ยึด server01 ได้จึงไปลบชุดบน client01 ไม่ได้
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="14%">ตัวชี้วัด</th><th width="50%">คำถาม</th><th>กำหนดด้วย</th></tr>
                    <tr><td>RPO</td><td>ยอมให้ข้อมูลหายย้อนหลังได้นานเท่าใด</td><td>ความถี่ในการสำรอง</td></tr>
                    <tr><td>RTO</td><td>ต้องกลับมาใช้งานได้ภายในเวลาเท่าใด</td><td>การซ้อมกู้คืน</td></tr>
                </table>
                <p><strong>ชุดสำรองที่ไม่เคยลองกู้ ยังไม่นับว่ามี</strong> และ RAID หรือ Snapshot ในเครื่องเดียวกันไม่ใช่การสำรอง เพราะเครื่องเสียแล้วหายพร้อมกัน</p>
                <div style="border:1px solid #a5b4fc; border-left:5px solid #4338ca; border-radius:6px; background:#eef2ff; padding:12px 16px; margin:16px 0;">
                <p style="margin:0 0 6px;"><strong>🌐 Private กับ Public IP: สำเนานอกสถานที่</strong></p>
                <p>เมื่อส่งชุดสำรองไปที่อื่น ข้อมูลต้องผ่านอินเทอร์เน็ต ให้ส่งผ่าน SSH หรือ VPN เสมอ <strong>ฝ่ายที่มีแต่ Private IP เป็นผู้เริ่มติดต่อได้ฝ่ายเดียว</strong> เครื่องเก็บที่อยู่นอกองค์กรจึงมาดึงเองตรง ๆ ไม่ได้ ต้องต่อ VPN ก่อน หรือเปลี่ยนเป็นให้เราส่งออกไปแล้วตั้งให้ปลายทางลบหรือเขียนทับไม่ได้</p>
                <p style="margin:6px 0 0; font-size:0.9rem;">ทบทวน: <a href="unit4.php#topic-4-7">เรื่องที่ 4.7 Private IP กับ Public IP</a></p>
                </div>
                <h4 class="topic-title" id="topic-13-4">เรื่องที่ 13.4: rsync</h4>
                <p><code class="inline-code">rsync</code> คัดลอกเฉพาะส่วนที่ต่างจากครั้งก่อน ใช้ผ่าน SSH ได้ ตัวเลือกที่ใช้บ่อย: <code class="inline-code">-a</code> รักษาสิทธิ์และเวลา, <code class="inline-code">-v</code> แสดงรายการ, <code class="inline-code">-n</code> ทดลองโดยไม่ทำจริง ระวังสองเรื่อง:</p>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><strong><code class="inline-code">/</code> ท้ายต้นทาง</strong>: <code class="inline-code">data/</code> คือของข้างใน ส่วน <code class="inline-code">data</code> คือทั้งโฟลเดอร์</li>
                            <li><strong><code class="inline-code">--delete</code></strong> ลบปลายทางให้เหมือนต้นทาง ถ้าต้นทางถูกลบ สำเนาก็หายตาม ลองด้วย <code class="inline-code">-n</code> ก่อนเสมอ</li>
                        </ul>
                <h4 class="topic-title" id="topic-13-5">เรื่องที่ 13.5: การเฝ้าดูด้วย Prometheus</h4>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit13-monitor.svg" alt="Prometheus ไปเก็บค่าจาก node exporter และ blackbox ทุก 15 วินาที ตรวจกฎแล้วส่งให้ Alertmanager ซึ่งส่งต่อไป Node-RED ส่วน Grafana อ่านค่าจาก Prometheus มาแสดง" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 13.2:</strong> ทุกพอร์ตในรูปเปิดเฉพาะ 127.0.0.1
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>เตือนเฉพาะเรื่องที่<strong>ต้องมีคนลงมือทำ</strong> และใช้ <code class="inline-code">for:</code> รอให้แน่ใจก่อน ถ้าเตือนบ่อยเกินไปผู้ดูแลจะเลิกอ่าน นอกจากเตือนเมื่อ "ล้มเหลว" ต้องเตือนเมื่อ <strong>"ไม่มีความสำเร็จนานเกินไป"</strong> ด้วย เพราะงานที่ไม่ได้เริ่มเลยไม่มีวันล้มเหลว</p>
                <p><strong>ฝึกอ่านอาการก่อนลงมือทำ:</strong></p>
                <div id="ops-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <div style="border:1px solid #a5b4fc; border-left:5px solid #4338ca; border-radius:6px; background:#eef2ff; padding:12px 16px; margin:16px 0;">
                <p style="margin:0 0 6px;"><strong>🌐 Private กับ Public IP: หน้าเฝ้าดูไม่ใช่เว็บสาธารณะ</strong></p>
                <p>Prometheus, Alertmanager และ node exporter ไม่มีหน้าเข้าระบบเป็นค่าตั้งต้น ใครเข้าถึงได้จะเห็นข้อมูลทั้งเครื่อง จึงเปิดเฉพาะ <code class="inline-code">127.0.0.1</code> หรือ Private IP การตรวจว่าเว็บใช้ได้จริงจากมุมของลูกค้า ต้องตรวจจาก<strong>ภายนอก</strong>ผ่าน Public IP ด้วย เพราะตรวจจากข้างในจะไม่เห็นว่า Router หรือ DNS สาธารณะเสีย</p>
                <p style="margin:6px 0 0; font-size:0.9rem;">ทบทวน: <a href="unit4.php#topic-4-7">เรื่องที่ 4.7 Private IP กับ Public IP</a></p>
                </div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน: server01 ที่ดูแลตัวเองได้</h3>
                <p>ใช้ <strong>server01</strong> ที่มีบริการครบจากหน่วยที่ 2 ถึง 12 และ <strong>client01</strong> เป็นเครื่องเก็บสำเนา ผลลัพธ์มาจาก Ubuntu Server 26.04.1, rsync 3.5.2, Prometheus 2.53.5, Alertmanager 0.28.1 และ Grafana 13.3.3</p>
                <p>📦 ชุดไฟล์แล็บ: <a href="assets/lab/unit13-lab.tar.gz" download>unit13-lab.tar.gz</a> (5 KB) วางไว้ทั้งสองเครื่อง ส่วน Grafana เป็น Image ขนาด 512 MB <strong>ควรให้ทยอยดาวน์โหลดก่อนเรียน</strong></p>
                <p class="read-more">📖 อ้างอิงแล็บ: <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=rsync" target="_blank" rel="noopener">Rsync</a>, <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=prometheus&amp;f=1" target="_blank" rel="noopener">Install Prometheus</a> และ <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=prometheus&amp;f=3" target="_blank" rel="noopener">Add Monitoring Target</a> จาก server-world.info (ภาษาอังกฤษ)</p>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>สคริปต์ที่บอกความจริง (40 นาที)</strong>
                        <p>ทำ Snapshot ของ server01 ชื่อ <code class="inline-code">13-before-unit13</code> แล้วลองสคริปต์ที่ดูเหมือนใช้ได้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cat &gt; ~/bad.sh &lt;&lt;'EOF'
#!/bin/bash
mariadb-dump nodb | gzip &gt; /tmp/nodb.sql.gz
echo "สำรองเสร็จแล้ว"
EOF
sudo bash ~/bad.sh
echo $?
ls -l /tmp/nodb.sql.gz</pre>
</div>
                        <p>ไม่มีฐาน <code class="inline-code">nodb</code> แต่ได้ข้อความว่าเสร็จ, Exit code <code class="inline-code">0</code> และมีไฟล์จริง <strong>องค์กรจำนวนมากรู้ตัวในวันที่ต้องกู้</strong> เพิ่ม <code class="inline-code">set -euo pipefail</code> ใต้บรรทัดแรกแล้วลองใหม่ ต้องได้ค่าที่ไม่ใช่ 0 และไม่มีข้อความว่าเสร็จ จากนั้นอ่านสคริปต์ที่ใช้จริง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo rm -f /tmp/nodb.sql.gz ~/bad.sh
cd ~
tar -xzf unit13-lab.tar.gz
cd unit13-lab/backup
cat server-backup.conf
less server-backup.sh</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server-backup.sh</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>#!/bin/bash
# สำรองฐานข้อมูลและไฟล์ของ server01 เป็นชุดตามเวลา
set -euo pipefail
umask 027

CONF="${1:-/etc/server-backup.conf}"
source "$CONF"
NOW=$(date +%Y%m%d-%H%M%S)
TMP="$DEST/.tmp-$NOW"

log() { echo "$*"; }
trap 'rm -rf "$TMP"' EXIT
trap 'log "FAILED line $LINENO" &gt;&amp;2' ERR

# ไม่ให้ทำงานซ้อนกัน
exec 9&gt; /run/server-backup.lock
flock -n 9 || { log "another backup is running" &gt;&amp;2; exit 75; }

mkdir -p "$TMP"
for db in $MARIADB; do
  mariadb-dump --single-transaction --routines "$db" | gzip &gt; "$TMP/mariadb-$db.sql.gz"
done
for db in $POSTGRES; do
  (cd / &amp;&amp; runuser -u postgres -- pg_dump -Fc "$db") &gt; "$TMP/postgres-$db.dump"
done

# tar คืนค่า 1 เมื่อไฟล์เปลี่ยนระหว่างอ่าน ซึ่งยอมรับได้ ส่วน 2 คือล้มเหลว
rc=0
tar -czf "$TMP/files.tar.gz" -C / $PATHS || rc=$?
[ "$rc" -le 1 ] || { log "tar failed: $rc" &gt;&amp;2; exit "$rc"; }

(cd "$TMP" &amp;&amp; sha256sum -- * &gt; SHA256SUMS)
chgrp -R "$GROUP" "$TMP"
mv "$TMP" "$DEST/$NOW"
ln -sfn "$NOW" "$DEST/latest"

# เก็บเฉพาะชุดล่าสุดตามจำนวน KEEP
find "$DEST" -mindepth 1 -maxdepth 1 -type d -name '20*' | sort | head -n -"$KEEP" | while read -r old; do
  rm -rf -- "$old"
  log "removed $old"
done

# บอก Prometheus ว่าสำเร็จล่าสุดเมื่อใด
M=/var/lib/prometheus/node-exporter
if [ -d "$M" ]; then
  echo "server_backup_last_success_timestamp_seconds $(date +%s)" &gt; "$M/backup.tmp"
  chmod 644 "$M/backup.tmp"
  mv "$M/backup.tmp" "$M/backup.prom"
fi
log "OK $DEST/$NOW $(du -sh "$DEST/$NOW" | cut -f1)"</pre>
</div>
                        <p>หาในสคริปต์ให้ครบก่อนไปต่อ: (1) ถ้าล้มเหลวกลางทาง ไฟล์ครึ่งชุดไปไหน (2) ป้องกันการทำซ้อนกันอย่างไร (3) เก็บกี่ชุด (4) ไฟล์ <code class="inline-code">SHA256SUMS</code> มีไว้ทำอะไร</p>
                        <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:10px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ดูคำตอบ</summary>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li>เขียนลง <code class="inline-code">.tmp-</code> ก่อน แล้ว <code class="inline-code">mv</code> เมื่อครบ ถ้าล้มเหลว <code class="inline-code">trap ... EXIT</code> ลบให้ จึงไม่มีชุดที่ไม่ครบ</li>
                            <li><code class="inline-code">flock</code> ถือไฟล์ล็อก ผู้ที่มาทีหลังจบด้วย 75</li>
                            <li><code class="inline-code">KEEP=7</code> ลบชุดเก่า<strong>หลัง</strong>ชุดใหม่สำเร็จแล้วเท่านั้น</li>
                            <li>ตรวจว่าไฟล์ไม่เปลี่ยนหรือเสียระหว่างคัดลอก</li>
                        </ul>
                        </details>
                        <p>สร้างผู้ใช้สำหรับดึงไฟล์โดยเฉพาะ แล้วติดตั้ง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo useradd --system --create-home --shell /bin/sh bkpull
sudo install -d -o root -g bkpull -m 750 /srv/data/backup/server01
sudo install -m 750 server-backup.sh /usr/local/sbin/
sudo install -m 640 server-backup.conf /etc/
sudo server-backup.sh
echo $?
sudo ls -lR /srv/data/backup/server01</pre>
</div>
                        <p>ต้องได้ <code class="inline-code">OK ...</code> และ 5 ไฟล์ ลองให้ล้มเหลวด้วยไฟล์ตั้งค่าที่มีฐานที่ไม่มีจริง ต้องได้ <code class="inline-code">FAILED line 21</code> และ<strong>ไม่มีชุดใหม่เพิ่ม</strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo sed 's/^MARIADB=.*/MARIADB="shop nope"/' /etc/server-backup.conf &gt; ~/bad.conf
sudo server-backup.sh ~/bad.conf
echo $?
sudo ls -A /srv/data/backup/server01
rm ~/bad.conf</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ชุดสำรองมีความลับอยู่ครบ</strong>: <code class="inline-code">/etc</code>, กุญแจของ CA และ <code class="inline-code">.env</code> จึงต้องจำกัดสิทธิ์เท่าของจริง และเข้ารหัสก่อนส่งออกนอกองค์กร</li>
                                <li><strong>ไม่มี <code class="inline-code">radius</code> หรือ <code class="inline-code">iot</code></strong>: แก้ <code class="inline-code">/etc/server-backup.conf</code> ให้ตรงกับที่มีในเครื่อง</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>ตั้งเวลา: cron แล้วเปลี่ยนเป็น systemd timer (30 นาที)</strong>
                        <p>งานนี้ให้จดเวลาทุกนาที รอ 1 นาทีแล้วดูว่าได้ไฟล์หรือไม่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>echo '* * * * * root date +%T &gt;&gt; /var/log/cron-demo.log' | sudo tee /etc/cron.d/demo
sleep 65
cat /var/log/cron-demo.log
sudo journalctl -u cron -n 5 --no-pager</pre>
</div>
                        <p>ไม่มีไฟล์ Log แสดง <code class="inline-code">CMD (date +)</code> และ <code class="inline-code">No MTA installed, discarding output</code> เพราะ <strong><code class="inline-code">%</code> ใน cron คือการขึ้นบรรทัดใหม่</strong> ต้องเขียน <code class="inline-code">\%</code> และข้อความผิดพลาดถูกทิ้งไปเงียบ ๆ แก้แล้วลองใหม่ จากนั้นลบ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo rm -f /etc/cron.d/demo /var/log/cron-demo.log</pre>
</div>
                        <p>งานสำคัญจึงใช้ systemd timer:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server-backup.service</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>[Unit]
Description=Back up server01
After=mariadb.service postgresql.service

[Service]
Type=oneshot
ExecStart=/usr/local/sbin/server-backup.sh
Nice=10
IOSchedulingClass=idle</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server-backup.timer</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>[Unit]
Description=Run server-backup every night

[Timer]
OnCalendar=*-*-* 01:30:00
RandomizedDelaySec=5min
Persistent=true

[Install]
WantedBy=timers.target</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo install -m 644 server-backup.service server-backup.timer /etc/systemd/system/
sudo systemctl daemon-reload
sudo systemctl start server-backup.service
systemctl status server-backup.service
sudo systemctl enable --now server-backup.timer
systemctl list-timers server-backup.timer
systemd-analyze calendar 'Mon..Fri 08:00'</pre>
</div>
                        <p>บริการแบบ <code class="inline-code">oneshot</code> แสดง <code class="inline-code">inactive (dead)</code> เมื่อทำเสร็จ <strong>ถือว่าปกติ</strong> ดูผลจากบรรทัด <code class="inline-code">OK</code> ใน Log และเปิดใช้ <code class="inline-code">.timer</code> ไม่ใช่ <code class="inline-code">.service</code></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>client01 มาดึงสำเนาไปเก็บ (35 นาที)</strong>
                        <p>สร้างกุญแจเฉพาะงานนี้ ไม่ตั้ง passphrase เพราะต้องทำงานเอง จึงต้องจำกัดสิ่งที่กุญแจทำได้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh-keygen -t ed25519 -N '' -C backup@client01 -f ~/.ssh/backup_key
cat ~/.ssh/backup_key.pub</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo install -d -o bkpull -g bkpull -m 700 /home/bkpull/.ssh
sudo nano /home/bkpull/.ssh/authorized_keys</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">authorized_keys (บรรทัดเดียว)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>command="/usr/bin/rrsync -ro /srv/data/backup/server01",restrict ssh-ed25519 AAAA...กุญแจจากclient01... backup@client01</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo chown bkpull:bkpull /home/bkpull/.ssh/authorized_keys
sudo chmod 600 /home/bkpull/.ssh/authorized_keys</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh -i ~/.ssh/backup_key bkpull@server01.vecskill.ovec id</pre>
</div>
                        <p>ได้ <code class="inline-code">Permission denied (publickey)</code> ทั้งที่กุญแจถูก <strong>หาสาเหตุจาก Log ของ SSH ก่อนเปิดเฉลย</strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo journalctl -u ssh -n 5 --no-pager</pre>
</div>
                        <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:10px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ดูสาเหตุและวิธีแก้</summary>
                        <p>หน่วยที่ 5 ตั้ง <code class="inline-code">AllowGroups sudo it</code> ไว้ <code class="inline-code">bkpull</code> ไม่อยู่ในกลุ่มใดเลย เพิ่มเฉพาะกลุ่มของมัน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo sed -i 's/^AllowGroups sudo it$/AllowGroups sudo it bkpull/' /etc/ssh/sshd_config.d/10-hardening.conf
sudo sshd -t
sudo systemctl reload ssh</pre>
</div>
                        </details>
                        <p>ลองอีกครั้ง ต้องได้ <code class="inline-code">rrsync error</code> คือกุญแจผ่านแต่<strong>สั่งอย่างอื่นไม่ได้</strong> ทดลองดูรายการ ดึงจริง และลองเขียน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>rsync -avn -e 'ssh -i ~/.ssh/backup_key' bkpull@server01.vecskill.ovec:/ /tmp/x/
rsync -a -e 'ssh -i ~/.ssh/backup_key' /etc/hostname bkpull@server01.vecskill.ovec:/
tar -xzf unit13-lab.tar.gz
cat unit13-lab/pull-backup.sh
bash unit13-lab/pull-backup.sh
ls -l ~/backup-server01</pre>
</div>
                        <p>คำสั่งที่สองต้องล้มเหลว สคริปต์ต้องจบด้วย <code class="inline-code">OK</code> ตั้งให้ client01 ดึงเองทุกวัน 02:30 ด้วย <code class="inline-code">crontab -e</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">crontab ของ client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>30 2 * * * bash $HOME/unit13-lab/pull-backup.sh &gt;&gt; $HOME/pull-backup.log 2&gt;&amp;1</pre>
</div>
                        <p>ทดสอบการตรวจไฟล์เสีย: เติมข้อความท้ายไฟล์หนึ่งในชุดล่าสุดแล้วตรวจ ต้องได้ <code class="inline-code">FAILED</code> รันสคริปต์ดึงซ้ำ ไฟล์ต้องกลับมาถูกต้อง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ~/backup-server01/latest
echo x &gt;&gt; mariadb-shop.sql.gz
sha256sum -c SHA256SUMS
bash ~/unit13-lab/pull-backup.sh</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>ซ้อมกู้คืนจับเวลา (35 นาที)</strong>
                        <p><strong>สถานการณ์:</strong> ผู้บุกรุกลบฐานข้อมูล ไฟล์ตั้งค่าเว็บ และชุดสำรองทั้งหมดบน server01 ตรวจก่อนว่าสคริปต์ดึงบน client01 ได้ <code class="inline-code">OK</code> แล้วจึงลบ <strong>เริ่มจับเวลาหลังคำสั่งนี้</strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo mariadb -e 'DROP DATABASE shop'
sudo rm -r /etc/nginx/sites-available
sudo sh -c 'rm -r /srv/data/backup/server01/*'
sudo nginx -t
curl -I https://www.vecskill.ovec</pre>
</div>
                        <p><strong><code class="inline-code">nginx -t</code> ไม่ผ่าน แต่เว็บยังเปิดได้</strong> เพราะ Nginx ใช้ค่าที่โหลดไว้ในหน่วยความจำ เครื่องแบบนี้จะล่มในวันที่ reboot ส่งชุดสำรองจาก client01 กลับมาผ่าน Windows เพราะ client01 ไม่มีกุญแจของผู้ดูแล และไม่ควรมี ดูชื่อชุดล่าสุดด้วย <code class="inline-code">ls ~/backup-server01</code> แล้วใส่แทนวันที่ในตัวอย่าง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>scp -r client01:backup-server01/20261219-013000 drill
scp -r drill server01:
Remove-Item -Recurse drill</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>chmod 700 ~/drill
cd ~/drill
sha256sum -c SHA256SUMS
sudo mariadb -e 'CREATE DATABASE shop'
zcat mariadb-shop.sql.gz | sudo mariadb shop
sudo mariadb shop -e 'SELECT COUNT(*), SUM(total) FROM orders'
tar -tzf files.tar.gz | grep nginx/sites-available
sudo tar -xzpf files.tar.gz -C / etc/nginx/sites-available
sudo nginx -t
sudo systemctl reload nginx</pre>
</div>
                        <p>ต้องได้ 4 แถว ยอดรวม 6940.50 และเปิดเว็บจาก client01 ได้ แล้วปิดงานให้ครบ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>rm -r ~/drill
sudo systemctl start server-backup.service
sudo ls /srv/data/backup/server01</pre>
</div>
                        <p>บันทึกลง <code class="inline-code">server01.md</code>: RTO ที่ทำได้จริง, RPO (เวลาของชุดที่ใช้กู้), ขั้นตอนที่ติดขัด และสิ่งที่ยังไม่อยู่ในชุดสำรอง</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ฐานกลับมาแต่แอปเข้าไม่ได้</strong>: บัญชีผู้ใช้อยู่ในฐาน <code class="inline-code">mysql</code> ไม่ได้อยู่ใน <code class="inline-code">shop</code> ครั้งนี้บัญชียังอยู่ แต่ถ้าติดตั้งเครื่องใหม่ต้องสร้างบัญชีด้วย</li>
                                <li><strong><code class="inline-code">tar</code> กู้ลงผิดที่</strong>: ชื่อในไฟล์ไม่มี <code class="inline-code">/</code> นำหน้า ต้องระบุ <code class="inline-code">-C /</code> และดูรายการด้วย <code class="inline-code">-t</code> ก่อนเสมอ</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>Prometheus และการแจ้งเตือน (45 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo apt update
sudo apt install --no-install-recommends prometheus prometheus-node-exporter prometheus-alertmanager prometheus-blackbox-exporter
systemctl --failed
sudo journalctl -u prometheus -n 5 --no-pager</pre>
</div>
                        <p><code class="inline-code">prometheus</code> เริ่มไม่ได้ อ่าน Log แล้วตอบว่าชนกับบริการใดจากหน่วยที่ 5 (<code class="inline-code">address already in use</code>) ย้ายพอร์ต และให้ทุกตัวฟังเฉพาะในเครื่อง แก้บรรทัด <code class="inline-code">ARGS=</code> ใน 4 ไฟล์:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="30%">ไฟล์ใน /etc/default/</th><th>ค่า</th></tr>
                    <tr><td><code class="inline-code">prometheus</code></td><td><code class="inline-code">ARGS="--web.listen-address=127.0.0.1:9091 --storage.tsdb.retention.time=15d"</code></td></tr>
                    <tr><td><code class="inline-code">prometheus-node-exporter</code></td><td><code class="inline-code">ARGS="--web.listen-address=127.0.0.1:9100 --collector.systemd"</code></td></tr>
                    <tr><td><code class="inline-code">prometheus-alertmanager</code></td><td><code class="inline-code">ARGS="--web.listen-address=127.0.0.1:9093 --cluster.listen-address="</code></td></tr>
                    <tr><td><code class="inline-code">prometheus-blackbox-exporter</code></td><td><code class="inline-code">ARGS="--config.file /etc/prometheus/blackbox.yml --web.listen-address=127.0.0.1:9115"</code></td></tr>
                </table>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ~/unit13-lab/monitor
cat prometheus.yml rules-lab.yml alertmanager.yml
sudo install -m 644 prometheus.yml rules-lab.yml alertmanager.yml /etc/prometheus/
promtool check config /etc/prometheus/prometheus.yml
sudo systemctl restart prometheus prometheus-node-exporter prometheus-alertmanager prometheus-blackbox-exporter
sudo ss -lntp | grep -E ':909|:9100|:9115'</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">rules-lab.yml (บางส่วน)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>      - alert: ServiceFailed
        expr: node_systemd_unit_state{state="failed"} == 1
        for: 1m
      - alert: BackupTooOld
        expr: time() - server_backup_last_success_timestamp_seconds &gt; 26 * 3600
        for: 5m</pre>
</div>
                        <p>ทำการสำรองหนึ่งครั้ง สคริปต์จะเขียนเวลาที่สำเร็จให้ node exporter อ่าน แล้วถามค่า:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo systemctl start server-backup.service
sleep 20
Q='promtool query instant http://localhost:9091'
$Q up
$Q probe_success
$Q 'time() - server_backup_last_success_timestamp_seconds'
$Q 'node_filesystem_avail_bytes{fstype="ext4"} / node_filesystem_size_bytes'</pre>
</div>
                        <p><code class="inline-code">up</code> ต้องเป็น 1 ทั้ง 4 ตัว เปิดหน้าเว็บผ่าน Tunnel ที่ <code class="inline-code">http://localhost:9091/classic/alerts</code> (<strong>แพ็กเกจของ Ubuntu มีเฉพาะหน้าแบบ classic</strong>):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh -L 9091:localhost:9091 -L 1880:localhost:1880 server01</pre>
</div>
                        <p>ให้ Node-RED รับการแจ้งเตือน: เปิด <code class="inline-code">http://localhost:1880</code> เมนูขวาบน, <strong>Import</strong>, วางเนื้อหาของ <code class="inline-code">flow-alert.json</code> แล้ว <strong>Deploy</strong> จากนั้นทำให้บริการล่มและรอ 2 นาที:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo systemctl stop company-status
sleep 130
amtool --alertmanager.url=http://localhost:9093 alert
cd ~/iot
sudo docker compose exec nodered tail -3 /data/alerts.log
sudo systemctl start company-status</pre>
</div>
                        <p>ต้องเห็น <code class="inline-code">firing WebDown</code> และหลังเปิดบริการคืนราว 1 นาทีมี <code class="inline-code">resolved WebDown</code> ผู้ที่ subscribe <code class="inline-code">room/alert</code> จาก client01 ได้ข้อความเดียวกัน</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">ServiceFailed</code> ของ <code class="inline-code">openipmi.service</code></strong>: ติดตั้งโดยไม่ใส่ <code class="inline-code">--no-install-recommends</code> จึงได้โปรแกรมสำหรับฮาร์ดแวร์ที่ VM ไม่มี ถอนด้วย <code class="inline-code">sudo apt purge --autoremove openipmi prometheus-node-exporter-collectors</code></li>
                                <li><strong>ข้อจำกัด</strong>: ระบบเฝ้าดูอยู่ใน server01 เอง ถ้าทั้งเครื่องดับจะไม่มีใครเตือน งานจริงต้องเฝ้าจากอีกเครื่อง</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>แก้ปัญหางานดูแลระบบ (30 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ~/unit13-lab
sudo bash break-ops.sh random</pre>
</div>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>ตารางเวลา: <code class="inline-code">systemctl list-timers server-backup.timer</code></li>
                            <li>ผลการสำรอง: <code class="inline-code">systemctl --failed</code> และ <code class="inline-code">sudo journalctl -u server-backup -n 10</code></li>
                            <li>client01: <code class="inline-code">bash ~/unit13-lab/pull-backup.sh</code></li>
                            <li>รอ 90 วินาทีแล้วดู Alerts และ <code class="inline-code">/classic/targets</code></li>
                        </ol>
                        <p>ทำให้ครบโดยใช้เลข <code class="inline-code">1</code> ถึง <code class="inline-code">4</code> แทน <code class="inline-code">random</code> ทุกครั้งให้ตอบด้วยว่า <strong>ระบบแจ้งเตือนบอกเราหรือไม่ และภายในเวลาเท่าใด</strong></p>
                        <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:10px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ดูเฉลยหลังแก้ได้แล้ว</summary>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>แบบที่ 1 Timer ถูกปิด</strong>: ไม่มีข้อผิดพลาดใดเลย จะรู้จาก <code class="inline-code">BackupTooOld</code> หลัง 26 ชั่วโมง แก้ด้วย <code class="inline-code">sudo systemctl enable --now server-backup.timer</code></li>
                            <li><strong>แบบที่ 2 ชื่อฐานผิด</strong>: <code class="inline-code">ServiceFailed</code> เตือนใน 1 ถึง 2 นาที Log บอก <code class="inline-code">Unknown database</code> แก้ <code class="inline-code">/etc/server-backup.conf</code> แล้วสั่งสำรองใหม่</li>
                            <li><strong>แบบที่ 3 สิทธิ์โฟลเดอร์</strong>: client01 ได้ <code class="inline-code">rrsync error ... Permission denied</code> แต่ server01 ไม่มีการเตือน แก้ด้วย <code class="inline-code">sudo chmod 750 /srv/data/backup/server01</code> <strong>ต้องเฝ้าดูฝั่งที่ดึงด้วย</strong></li>
                            <li><strong>แบบที่ 4 เตือนผิด</strong>: <code class="inline-code">TargetDown</code> แต่ node exporter ทำงานปกติ พอร์ตใน <code class="inline-code">/etc/prometheus/prometheus.yml</code> ผิด แก้แล้ว <code class="inline-code">sudo systemctl reload prometheus</code></li>
                        </ul>
                        </details>
                        <p>จบแล้วคืนค่าด้วย <code class="inline-code">sudo bash break-ops.sh restore</code></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>เสริม: Grafana (25 นาที)</strong>
                        <p>ไม่มีในคลังของ Ubuntu จึงใช้ Image ของผู้พัฒนา ชุดแล็บเตรียมแหล่งข้อมูลและแผงแรกไว้ให้เป็นไฟล์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cp -r ~/unit13-lab/grafana ~/grafana
cd ~/grafana
cat compose.yaml
install -m 600 /dev/null .env
nano .env
sudo docker compose up -d
sudo docker compose logs | tail -3</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.env</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>GRAFANA_PASS=รหัสที่ตั้งเอง</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh -L 3000:localhost:3000 server01</pre>
</div>
                        <p>รอประมาณ 30 วินาทีถึง 1 นาที เปิด <code class="inline-code">http://localhost:3000</code> ด้วย <code class="inline-code">admin</code> แล้วทำตามนี้:</p>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>เมนู <strong>Dashboards</strong> เปิด <code class="inline-code">server01</code> ตรวจว่าทั้ง 5 ช่องมีค่า</li>
                            <li>สร้างแผงใหม่ของตนเอง เพิ่มช่องพื้นที่ว่างของดิสก์ ด้วยคำสั่งค้นที่ใช้ในขั้นตอนที่ 5 เลือกหน่วยเป็นร้อยละ</li>
                            <li>เพิ่มช่องวันหมดอายุใบรับรอง: <code class="inline-code">probe_ssl_earliest_cert_expiry - time()</code> หน่วยเป็นวินาที</li>
                            <li>ทำให้ <code class="inline-code">company-status</code> ล่ม 2 นาที แล้วดูรอยในกราฟ</li>
                        </ol>
                        <p>หยุดด้วย <code class="inline-code">sudo docker compose stop</code> เพิ่มพอร์ต, ตารางเวลา และวิธีกู้คืนใน <code class="inline-code">server01.md</code> ปิดเครื่อง ทำ Snapshot ชื่อ <code class="inline-code">13-operations</code> แล้วเปิดใหม่ <code class="inline-code">systemctl --failed</code> ต้องว่าง</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>แก้ <code class="inline-code">GRAFANA_PASS</code> แล้วรหัสไม่เปลี่ยน</strong>: ใช้เฉพาะการเริ่มครั้งแรก เปลี่ยนภายหลังในหน้าเว็บ</li>
                                <li><strong>ใช้ Image แบบ <code class="inline-code">-slim</code> แล้วไม่มีข้อมูล</strong>: รุ่นนั้นไม่มีปลั๊กอิน Prometheus ในตัว ต้องดาวน์โหลดเพิ่มตอนเริ่ม</li>
                            </ul>
                        </div>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://grafana.com/docs/grafana/latest/setup-grafana/installation/docker/" target="_blank" rel="noopener">Run Grafana Docker image จากผู้พัฒนา</a> (ภาษาอังกฤษ)</p>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมสคริปต์ที่ไม่มี pipefail จึงอันตรายกับการสำรองฐานข้อมูล</summary><p style="margin:8px 0 0;">ใน pipe นับเฉพาะคำสั่งสุดท้าย เมื่อ dump ล้มเหลวแต่ gzip สำเร็จ สคริปต์จะรายงานว่าสำเร็จพร้อมไฟล์ที่ใช้ไม่ได้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">cron กับ systemd timer ต่างกันอย่างไรเมื่อเครื่องปิดตอนถึงเวลา</summary><p style="margin:8px 0 0;">cron ข้ามงานนั้น ส่วน timer ที่ตั้ง Persistent=true จะทำย้อนหลังเมื่อเปิดเครื่อง</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมให้ client01 มาดึง แทนที่ server01 จะส่งไป</summary><p style="margin:8px 0 0;">ถ้า server01 ถูกยึด ผู้บุกรุกไม่มีสิทธิ์เข้า client01 จึงลบสำเนาไม่ได้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">RPO กับ RTO ต่างกันอย่างไร</summary><p style="margin:8px 0 0;">RPO คือข้อมูลที่ยอมให้หายย้อนหลัง กำหนดด้วยความถี่การสำรอง ส่วน RTO คือเวลาที่ใช้กลับมาทำงาน วัดด้วยการซ้อม</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมเตือนเฉพาะเมื่อการสำรองล้มเหลวจึงไม่พอ</summary><p style="margin:8px 0 0;">ถ้างานไม่ได้เริ่มเลยจะไม่มีความล้มเหลวให้เตือน ต้องเตือนเมื่อความสำเร็จล่าสุดเก่าเกินไปด้วย</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">rsync --delete มีความเสี่ยงอะไรกับชุดสำรอง</summary><p style="margin:8px 0 0;">ถ้าต้นทางถูกลบ ปลายทางจะถูกลบตาม</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 13: คู่มือกู้คืน server01</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานรายบุคคล ส่งก่อนเรียนสัปดาห์ที่ 15 และใช้ต่อในโครงงาน:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>เพิ่มสิ่งที่ยังไม่ได้สำรอง</strong> อย่างน้อย 2 อย่าง เช่น บัญชีผู้ใช้ของฐานข้อมูล หรือเว็บใน <code class="inline-code">/var/www</code> พร้อมหลักฐานว่าอยู่ในชุดใหม่</li>
                    <li><strong>เขียนคู่มือกู้คืน</strong> ให้เพื่อนที่ไม่เคยเห็นเครื่องนี้ทำตามได้ แล้ว<strong>ให้เพื่อนกู้ฐาน <code class="inline-code">stock</code> จริง</strong> บันทึก RTO และจุดที่ติดขัด</li>
                    <li><strong>เพิ่มกฎแจ้งเตือน 1 ข้อ</strong> เช่น ใบรับรองเหลือไม่ถึง 30 วัน แนบผล <code class="inline-code">promtool check config</code> และหลักฐานว่ากฎทำงาน</li>
                    <li><strong>ตอบ</strong>: ถ้า server01 หายไปทั้งเครื่องคืนนี้ จะเสียข้อมูลช่วงใด และจะรู้ตัวได้อย่างไร</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 10 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• ชุดสำรองครอบคลุมขึ้น มีหลักฐาน (2 คะแนน)</li>
                    <li>• คู่มือที่เพื่อนทำตามได้ พร้อม RTO จริง (4 คะแนน)</li>
                    <li>• กฎแจ้งเตือนทำงานจริง (2 คะแนน)</li>
                    <li>• วิเคราะห์ความเสี่ยงถูกต้อง (2 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="assets/js/practice-kit.js?v=<?php echo filemtime(__DIR__ . "/assets/js/practice-kit.js"); ?>"></script>
    <script src="assets/js/ops-practice.js?v=<?php echo filemtime(__DIR__ . "/assets/js/ops-practice.js"); ?>"></script>
</body>

</html>
