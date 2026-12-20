<?php
$base_dir = "../";
$active_nav = "server";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 7: DNS Server</title>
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
            <h2>หน่วยที่ 7: DNS Server</h2>
            <p>สัปดาห์ที่ 7 | เวลาเรียน 5 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>จุดท้ายชื่อ</strong> ในไฟล์ Zone คือความต่างระหว่างใช้ได้กับใช้ไม่ได้</p>
                    <p><strong>status ของ dig</strong> NXDOMAIN, REFUSED, SERVFAIL และ timed out ชี้สาเหตุคนละอย่าง</p>
                    <p><strong>ตอบเฉพาะวงของเรา</strong> DNS ที่เปิดให้ทุกคนถามกลายเป็นเครื่องมือโจมตีผู้อื่น</p>
                </div>
            </section>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายลำดับชั้นของชื่อและเส้นทางการถามชื่อได้<br>2. จำแนกระเบียน SOA, NS, A, CNAME และ PTR ได้<br>3. อธิบายผลของ TTL, Cache และ Serial ได้<br>4. อธิบายความต่างของ BIND, Webmin และ Technitium ได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. ติดตั้ง BIND และจำกัดผู้ใช้ตามวงเครือข่ายได้<br>2. สร้างและตรวจ Forward Zone และ Reverse Zone ได้<br>3. ทดสอบและหาสาเหตุด้วย dig และ Log ได้<br>4. จัดการ Zone ผ่านหน้าเว็บโดยเข้าทาง SSH Tunnel ได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. ตรวจไฟล์และเพิ่ม Serial ทุกครั้งก่อนโหลด<br>2. อ่านสคริปต์จากอินเทอร์เน็ตก่อนรันด้วยสิทธิ์ root</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 7</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-7-1">เรื่องที่ 7.1: DNS และลำดับชั้นของชื่อ</a></li>
                    <li><a href="#topic-7-2">เรื่องที่ 7.2: เมื่อถามชื่อ เกิดอะไรขึ้น</a></li>
                    <li><a href="#topic-7-3">เรื่องที่ 7.3: Zone และระเบียน (Record)</a></li>
                    <li><a href="#topic-7-4">เรื่องที่ 7.4: TTL, Cache และ Serial</a></li>
                    <li><a href="#topic-7-5">เรื่องที่ 7.5: ความปลอดภัยของ DNS</a></li>
                    <li><a href="#topic-7-6">เรื่องที่ 7.6: อ่านผลของ dig</a></li>
                    <li><a href="#topic-7-7">เรื่องที่ 7.7: อ่าน Config ของ BIND ทีละพารามิเตอร์</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: DNS ของ vecskill.ovec (8 ขั้นตอน)</a></li>
                    <li><a href="#review">คำถามทบทวน</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>หน่วยนี้มี<strong>แบบฝึก 3 ชุด</strong>ในหน้าเว็บ: เส้นทางการถามชื่อ, อ่านระเบียนใน Zone และอ่านผล dig และมี<strong>ภาพเคลื่อนไหวการถามชื่อ 2 ตัวอย่าง</strong>ในเรื่องที่ 7.2 ให้กดดูทีละขั้น เรื่องที่ 7.7 อธิบาย <strong>Config ทีละพารามิเตอร์</strong> เปิดอ่านคู่กับปฏิบัติการได้ <strong>ทายก่อน</strong>แล้วค่อยกดดูคำตอบ</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <h4 class="topic-title" id="topic-7-1">เรื่องที่ 7.1: DNS และลำดับชั้นของชื่อ</h4>
                <p><strong>DNS (Domain Name System)</strong> แปลงชื่อเป็น IP ผู้ใช้จำ <code class="inline-code">www.vecskill.ovec</code> แทนตัวเลข และเมื่อย้ายเครื่องแม่ข่ายก็แก้ IP ที่เดียว ใช้พอร์ต <strong>53 ทั้ง UDP และ TCP</strong> (UDP สำหรับคำถามทั่วไป TCP เมื่อคำตอบยาว) ชื่อเต็มเรียกว่า <strong>FQDN</strong> และอ่านลำดับชั้นจากขวาไปซ้าย:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit7-tree.svg" alt="Root แตกเป็น th, com และ ovec ซึ่งใช้ภายใน ใต้ ovec มี vecskill.ovec และชื่อ server01, client01, www" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 7.1:</strong> แต่ละชั้นมอบหมายให้ผู้อื่นดูแลชั้นถัดไป
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p><code class="inline-code">.ovec</code> ไม่มีอยู่ในอินเทอร์เน็ต จึงใช้ได้เฉพาะในแล็บ งานจริงใช้ชื่อย่อยของโดเมนที่จดทะเบียนแล้ว เช่น <code class="inline-code">office.example.co.th</code> หรือ <code class="inline-code">.internal</code> ซึ่งสงวนไว้สำหรับเครือข่ายภายใน โดเมน <code class="inline-code">.th</code> จดผ่าน THNIC หรือตัวแทน โดย <code class="inline-code">.ac.th</code> สำหรับสถานศึกษาและ <code class="inline-code">.co.th</code> สำหรับนิติบุคคล ต้องมีเอกสารรับรอง</p>
                <h4 class="topic-title" id="topic-7-2">เรื่องที่ 7.2: เมื่อถามชื่อ เกิดอะไรขึ้น</h4>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit7-flow.svg" alt="client01 ถาม server01 ที่พอร์ต 53 ถ้าเป็น vecskill.ovec ตอบเอง ถ้ามีใน Cache ตอบจาก Cache ชื่ออื่นถามต่อ Forwarder 1.1.1.1" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 7.2:</strong> server01 ทำสองหน้าที่: เจ้าของ Zone และผู้ถามแทนลูกข่าย
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="28%">บทบาท</th><th>ความหมาย</th></tr>
                    <tr><td>Authoritative</td><td>เป็นเจ้าของ Zone ตอบจากข้อมูลของตนเอง (<code class="inline-code">aa</code> ในผล dig)</td></tr>
                    <tr><td>Recursive</td><td>ถามแทนลูกข่ายจนได้คำตอบ แล้วจำไว้ใน Cache</td></tr>
                    <tr><td>Forwarder</td><td>DNS ตัวอื่นที่เราส่งคำถามต่อไปให้</td></tr>
                </table>
                <p>ถ้า server01 <strong>ไม่ใช้ Forwarder</strong> ต้องไล่ถามเองตั้งแต่ Root</p>
                <p><strong>ตัวอย่างที่ 1: โดเมนที่ฝาก DNS ไว้กับ Cloudflare</strong> หา Host ชื่อ <code class="inline-code">learning</code> ในโดเมนจริง <code class="inline-code">pornchai.in.th</code> ซึ่งเป็นที่อยู่ของเว็บบทเรียนนี้ คำตอบแต่ละชั้นมาจาก <code class="inline-code">dig</code> เมื่อ 20 ธันวาคม 2569:</p>
                <div id="dns-animation"><p>ภาพเคลื่อนไหวนี้ต้องเปิด JavaScript</p></div>
                <p><strong>เทียบกับแล็บของเรา:</strong> server01 ตั้ง <code class="inline-code">forwarders</code> เป็น 1.1.1.1 จึงส่งคำถามครั้งเดียว แล้ว 1.1.1.1 เป็นผู้ไล่ถามขั้นที่ 2 ถึง 7 แทน</p>
                <p><strong>รายละเอียดที่ภาพย่อไว้:</strong> BIND รุ่นปัจจุบันถามแต่ละชั้นเท่าที่จำเป็น เช่น ถาม Root เพียง <code class="inline-code">th.</code> ไม่บอกชื่อเต็ม เพื่อความเป็นส่วนตัว (QNAME Minimization) และถามกุญแจ DNSSEC เพิ่มเพื่อตรวจลายเซ็น ส่วน <code class="inline-code">dig +trace</code> ส่งชื่อเต็มทุกชั้นเหมือนในภาพ</p>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> ไล่ถามเองทีละชั้นจาก server01 ด้วย <code class="inline-code">dig -4 +trace +nodnssec learning.pornchai.in.th</code> แล้วจับคู่แต่ละช่วงกับขั้นในภาพ ชื่อเครื่องที่ตอบอาจต่างไปเพราะสุ่มเลือก ถ้าไม่มีคำตอบ เครือข่ายอาจปิดพอร์ต 53 ขาออก</div>
                <p><strong>ตัวอย่างที่ 2: โดเมนที่มี DNS Server ของตนเอง</strong> ไล่ลำดับตามชื่อครบทุกชั้น <code class="inline-code">.</code> → <code class="inline-code">th</code> → <code class="inline-code">in</code> → <code class="inline-code">pornchai</code> แล้วจึงถามหา <code class="inline-code">learning</code> <strong>ตัวอย่างนี้เป็นกรณีสมมติ</strong> คำตอบของ Root และ .th เป็นของจริง ส่วนเครื่อง <code class="inline-code">ns1.pornchai.in.th</code> และ IP <code class="inline-code">203.0.113.x</code> เป็นค่าสมมติจากช่วงที่สงวนไว้สำหรับเอกสาร:</p>
                <div id="dns-animation-2"><p>ภาพเคลื่อนไหวนี้ต้องเปิด JavaScript</p></div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> ดูโดเมนจริงที่มี DNS ของตนเองด้วย <code class="inline-code">dig -4 +norecurse @a.thains.co.th thnic.co.th NS</code> จะเห็นชื่อ DNS ที่ลงท้ายด้วย <code class="inline-code">thnic.co.th</code> และ IP ที่แนบมาในส่วน ADDITIONAL เทียบกับ <code class="inline-code">pornchai.in.th</code> ซึ่งไม่มี IP แนบ</div>
                <div id="lookup-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-7-3">เรื่องที่ 7.3: Zone และระเบียน (Record)</h4>
                <p><strong>Zone</strong> คือส่วนของชื่อที่เราดูแล เก็บเป็นไฟล์ข้อความ แต่ละบรรทัดคือหนึ่งระเบียน:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="17%">ระเบียน</th><th width="41%">ใช้ทำอะไร</th><th>ตัวอย่าง</th></tr>
                    <tr><td><code class="inline-code">SOA</code></td><td>ข้อมูลประจำ Zone รวมถึง <strong>Serial</strong></td><td>บรรทัดแรกเสมอ</td></tr>
                    <tr><td><code class="inline-code">NS</code></td><td>DNS ที่ดูแล Zone นี้</td><td><code class="inline-code">@ IN NS server01.vecskill.ovec.</code></td></tr>
                    <tr><td><code class="inline-code">A</code> / <code class="inline-code">AAAA</code></td><td>ชื่อไปเป็น IPv4 / IPv6</td><td><code class="inline-code">client01 IN A 192.168.10.50</code></td></tr>
                    <tr><td><code class="inline-code">CNAME</code></td><td>ชื่อเล่นของอีกชื่อหนึ่ง</td><td><code class="inline-code">www IN CNAME server01.vecskill.ovec.</code></td></tr>
                    <tr><td><code class="inline-code">PTR</code></td><td>IP กลับเป็นชื่อ อยู่ใน Reverse Zone</td><td><code class="inline-code">50 IN PTR client01.vecskill.ovec.</code></td></tr>
                    <tr><td><code class="inline-code">MX</code>, <code class="inline-code">TXT</code></td><td>แม่ข่ายอีเมล, ข้อความยืนยัน เช่น SPF</td><td>ใช้กับโดเมนจริง</td></tr>
                </table>
                <p><strong>จุดท้ายชื่อสำคัญที่สุด:</strong> ชื่อที่ไม่มีจุดท้าย BIND จะต่อชื่อ Zone ให้เสมอ</p>
                <div id="zone-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-7-4">เรื่องที่ 7.4: TTL, Cache และ Serial</h4>
                <p><strong>TTL</strong> คือจำนวนวินาทีที่ผู้อื่นจำคำตอบได้ ตั้ง 3600 แล้วเปลี่ยน IP ผู้ใช้บางคนจะยังได้ IP เก่านานถึงหนึ่งชั่วโมง ก่อนย้ายเครื่องจึงลด TTL ล่วงหน้า</p>
                <p><strong>Serial</strong> บอกรุ่นของ Zone นิยมเขียนเป็นวันที่ตามด้วยลำดับ เช่น <code class="inline-code">2026121901</code> แก้ไฟล์แล้วต้องเพิ่มทุกครั้ง เพราะ DNS สำรอง (Secondary) ดูเลขนี้เพื่อตัดสินใจคัดลอก ถ้าลืม เครื่องหลักยังตอบค่าใหม่ แต่เครื่องสำรองจะตอบค่าเก่าต่อไป</p>
                <h4 class="topic-title" id="topic-7-5">เรื่องที่ 7.5: ความปลอดภัยของ DNS</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="20%">ความเสี่ยง</th><th width="42%">ผลที่เกิด</th><th>วิธีป้องกัน</th></tr>
                    <tr><td>Open Resolver</td><td>ผู้อื่นใช้เครื่องเราถามแทน เพื่อโจมตีเหยื่อด้วยคำตอบขนาดใหญ่</td><td><code class="inline-code">allow-recursion</code> เฉพาะวงของเรา</td></tr>
                    <tr><td>Zone Transfer</td><td>ผู้อื่นดึงรายชื่อเครื่องทั้งหมดไปได้</td><td><code class="inline-code">allow-transfer { none; }</code></td></tr>
                    <tr><td>คำตอบปลอม</td><td>ผู้ใช้ถูกพาไปเว็บหลอก</td><td><code class="inline-code">dnssec-validation auto</code> ตรวจลายเซ็นดิจิทัล</td></tr>
                </table>
                <div style="border:1px solid #a5b4fc; border-left:5px solid #4338ca; border-radius:6px; background:#eef2ff; padding:12px 16px; margin:16px 0;">
                <p style="margin:0 0 6px;"><strong>🌐 Private กับ Public IP: ชื่อควรชี้ไป IP แบบใด</strong></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="26%">DNS</th><th width="42%">ระเบียน A ชี้ไปที่</th><th>ใครใช้ได้</th></tr>
                    <tr><td>DNS ภายใน (แล็บนี้)</td><td><code class="inline-code">www.vecskill.ovec → 192.168.10.10</code></td><td>เฉพาะเครื่องในวงที่ถาม server01</td></tr>
                    <tr><td>DNS สาธารณะ</td><td><code class="inline-code">www.pornchai.in.th →</code> Public IP</td><td>ทุกคนในอินเทอร์เน็ต</td></tr>
                </table>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>อย่าใส่ Private IP ใน DNS สาธารณะ</strong> คนนอกได้ IP ไปก็เข้าไม่ได้ และยังรู้ผังเครือข่ายภายใน</li>
                            <li><strong>คนในและคนนอกใช้ชื่อเดียวกันแต่ได้ IP ต่างกันได้</strong> เรียกว่า Split DNS คนในได้ Private IP คนนอกได้ Public IP ใน BIND ใช้ <code class="inline-code">view</code></li>
                            <li><strong>ชื่อย้อนกลับ</strong>ของ Private IP เช่น <code class="inline-code">10.168.192.in-addr.arpa</code> เราสร้างเอง ส่วนของ Public IP ต้องให้ผู้ให้บริการที่เป็นเจ้าของ IP ตั้งให้</li>
                            <li><strong>เครื่องที่เปิด DNS บน Public IP ห้ามเป็น Open Resolver</strong> ให้ตอบเฉพาะโดเมนของตนเอง</li>
                        </ul>
                <p style="margin:6px 0 0; font-size:0.9rem;">ทบทวน: <a href="unit4.php#topic-4-7">เรื่องที่ 4.7 Private IP กับ Public IP</a></p>
                </div>
                <h4 class="topic-title" id="topic-7-6">เรื่องที่ 7.6: อ่านผลของ dig</h4>
                <p>อาการ "เข้าเว็บไม่ได้" แบบเดียวกันมีหลายสาเหตุ ช่อง <code class="inline-code">status</code> ของ <code class="inline-code">dig</code> แยกให้ได้ทันที:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="24%">ผล</th><th>ความหมาย</th></tr>
                    <tr><td><code class="inline-code">NOERROR</code></td><td>ตอบได้ ถ้า <code class="inline-code">ANSWER: 0</code> แปลว่ามีชื่อแต่ไม่มีระเบียนชนิดที่ถาม</td></tr>
                    <tr><td><code class="inline-code">NXDOMAIN</code></td><td>ไม่มีชื่อนี้</td></tr>
                    <tr><td><code class="inline-code">REFUSED</code></td><td>แม่ข่ายไม่อนุญาตให้ผู้ถามรายนี้</td></tr>
                    <tr><td><code class="inline-code">SERVFAIL</code></td><td>แม่ข่ายมีปัญหา เช่น Zone โหลดไม่ได้ หรือลายเซ็น DNSSEC ผิด</td></tr>
                    <tr><td><code class="inline-code">timed out</code></td><td>ไม่มีคำตอบกลับมาเลย เช่น ถูก Firewall กัน</td></tr>
                </table>
                <div id="dig-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-7-7">เรื่องที่ 7.7: อ่าน Config ของ BIND ทีละพารามิเตอร์</h4>
                <p>BIND แบ่งไฟล์ตามหน้าที่ อ่านบรรทัดหัวข้อเพื่อรู้หน้าที่ แล้วคลิกเพื่อดูว่าใส่ค่าใดได้และแต่ละค่าทำงานอย่างไร ข้อความผิดพลาดที่ยกมาได้จากการใส่ค่าผิดจริงใน BIND 9.20:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="30%">ไฟล์</th><th width="36%">ตอบคำถามว่า</th><th>ระวัง</th></tr>
                    <tr><td><code class="inline-code">named.conf.options</code></td><td>แม่ข่ายทำงานอย่างไร ใครถามได้</td><td><code class="inline-code">;</code> คือจบคำสั่ง ขาดไม่ได้</td></tr>
                    <tr><td><code class="inline-code">named.conf.local</code></td><td>ดูแล Zone ใดบ้าง</td><td><code class="inline-code">;</code> คือจบคำสั่ง ขาดไม่ได้</td></tr>
                    <tr><td><code class="inline-code">db.vecskill.ovec</code></td><td>ชื่อและ IP ใน Zone</td><td><code class="inline-code">;</code> คือเริ่มหมายเหตุ</td></tr>
                </table>
                <p><strong>ส่วนที่ 1: <code class="inline-code">named.conf.options</code> ใครถามได้ และหาคำตอบจากที่ใด</strong></p>
                <p><button type="button" class="cfg-all" style="padding:6px 14px; border:1px solid #94a3b8; border-radius:6px; background:#f8fafc; cursor:pointer; font:inherit;" onclick="var d=[].slice.call(this.closest('section').querySelectorAll('details.cfg-param')),o=d.some(function(x){return !x.open});d.forEach(function(x){x.open=o});[].forEach.call(this.closest('section').querySelectorAll('.cfg-all'),function(b){b.textContent=o?'ปิดคำอธิบายทั้งหมด':'เปิดคำอธิบายทั้งหมด'})">เปิดคำอธิบายทั้งหมด</button></p>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">acl</code></strong> &nbsp;ตั้งชื่อให้กลุ่มหมายเลข</span></summary>
                <div style="padding:10px 14px;">
                <p>เขียนกลุ่มครั้งเดียวแล้วใช้ชื่อซ้ำได้ทุกบรรทัด เพิ่มวงใหม่ก็แก้ที่เดียว ต้องประกาศก่อนนำไปใช้</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">acl lab</code> มี <code class="inline-code">127.0.0.0/8</code> และ <code class="inline-code">192.168.10.0/24</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">192.168.10.50</code></td><td>เครื่องเดียว</td></tr>
                    <tr><td><code class="inline-code">192.168.10.0/24</code></td><td>ทั้งวง ต้องเป็นหมายเลขวง ถ้าเขียน <code class="inline-code">192.168.10.10/24</code> ได้ <code class="inline-code">address/prefix length mismatch</code></td></tr>
                    <tr><td><code class="inline-code">!192.168.10.66</code></td><td>ยกเว้นเครื่องนี้ ต้องวาง<strong>ก่อน</strong>วงใหญ่ เพราะอ่านจากซ้ายและหยุดที่รายการแรกที่ตรง</td></tr>
                    <tr><td><code class="inline-code">any</code> / <code class="inline-code">none</code></td><td>ทุกเครื่อง / ไม่มีเลย มีมาให้แล้ว</td></tr>
                    <tr><td><code class="inline-code">localhost</code></td><td>IP ทุกหมายเลขของเครื่องนี้เอง มีมาให้แล้ว</td></tr>
                    <tr><td><code class="inline-code">localnets</code></td><td>ทุกวงที่เครื่องนี้ต่ออยู่ <strong>รวมวง NAT</strong> จึงตั้งกลุ่มเองชัดเจนกว่า</td></tr>
                </table>
                <p>⚠️ พิมพ์ชื่อกลุ่มไม่ตรงได้ <code class="inline-code">undefined ACL 'lab'</code> ค่าเหล่านี้ใช้ได้กับ <code class="inline-code">listen-on</code> และทุกบรรทัดที่ขึ้นต้นด้วย <code class="inline-code">allow-</code></p>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">directory</code></strong> &nbsp;โฟลเดอร์ทำงานของ BIND</span></summary>
                <div style="padding:10px 14px;">
                <p>ชื่อไฟล์ที่ไม่ขึ้นต้นด้วย <code class="inline-code">/</code> จะหาจากโฟลเดอร์นี้</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">/var/cache/bind</code> ค่าที่ Ubuntu ตั้งมาให้</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">"/var/cache/bind"</code></td><td>BIND เขียนได้ ใช้เก็บไฟล์ที่ BIND สร้างเอง</td></tr>
                    <tr><td>ตำแหน่งอื่น</td><td>ต้องให้สิทธิ์บัญชี <code class="inline-code">bind</code> และแก้ AppArmor ด้วย จึงไม่ควรเปลี่ยน</td></tr>
                </table>
                <p>⚠️ ถ้าเขียน <code class="inline-code">file "db.vecskill.ovec"</code> โดยไม่มี <code class="inline-code">/etc/bind/</code> BIND จะไปหาที่นี่แล้วไม่พบ</p>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">listen-on, listen-on-v6</code></strong> &nbsp;รอรับคำถามที่ IP ใดของเครื่องนี้</span></summary>
                <div style="padding:10px 14px;">
                <p>คือ IP <strong>ของ server01</strong> ไม่ใช่ของผู้ถาม เปรียบเหมือนเลือกว่าจะเปิดประตูบานใด</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">127.0.0.1</code> และ <code class="inline-code">192.168.10.10</code> ส่วน IPv6 เป็น <code class="inline-code">none</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">any</code> (ค่าเริ่มต้น)</td><td>ทุกการ์ด รวมการ์ด NAT</td></tr>
                    <tr><td><code class="inline-code">127.0.0.1; 192.168.10.10;</code></td><td>เฉพาะเครื่องตนเองและวง LAB</td></tr>
                    <tr><td><code class="inline-code">none</code></td><td>ไม่รับเลย ใช้กับ <code class="inline-code">listen-on-v6</code> เมื่อไม่ได้ใช้ IPv6</td></tr>
                    <tr><td><code class="inline-code">listen-on port 5353 ...</code></td><td>เปลี่ยนพอร์ตจาก 53 ใช้ตอนทดสอบเท่านั้น เพราะลูกข่ายทั่วไปถามแต่พอร์ต 53</td></tr>
                </table>
                <p>⚠️ ใส่ IP ที่เครื่องนี้ไม่มี BIND จะไม่ได้เปิดพอร์ต ตรวจด้วย <code class="inline-code">sudo ss -lntu | grep ':53 '</code></p>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">allow-query</code></strong> &nbsp;ใครถามได้</span></summary>
                <div style="padding:10px 14px;">
                <p>ตรวจ IP <strong>ของผู้ถาม</strong> เปรียบเหมือนยามหน้าประตู ผู้ที่ไม่อยู่ในรายการได้ <code class="inline-code">REFUSED</code></p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">lab</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">any</code> (ค่าเริ่มต้น)</td><td>ทุกคน ใช้กับ DNS ที่เปิดโดเมนให้อินเทอร์เน็ตถาม</td></tr>
                    <tr><td><code class="inline-code">lab</code></td><td>เฉพาะกลุ่มที่ตั้งไว้</td></tr>
                    <tr><td><code class="inline-code">localhost</code></td><td>เฉพาะ server01 เอง ลูกข่ายจะถูกปฏิเสธ</td></tr>
                </table>
                <p>⚠️ เขียนใน <code class="inline-code">zone</code> ได้ด้วย และจะแทนค่าใน <code class="inline-code">options</code> สำหรับ Zone นั้น</p>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">recursion</code></strong> &nbsp;ช่วยหาชื่อที่ไม่ใช่ของเราหรือไม่</span></summary>
                <div style="padding:10px 14px;">
                <p>คือบทบาท Recursive ในเรื่องที่ 7.2</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">yes</code> เพราะ client01 ต้องเปิดเว็บภายนอกได้</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">yes</code> (ค่าเริ่มต้น)</td><td>หาให้จนได้คำตอบ แล้วเก็บใน Cache</td></tr>
                    <tr><td><code class="inline-code">no</code></td><td>ตอบเฉพาะ Zone ของตนเอง ชื่ออื่นได้ <code class="inline-code">REFUSED</code> ใช้กับ DNS สาธารณะของโดเมน</td></tr>
                </table>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">allow-recursion</code></strong> &nbsp;ใครใช้บริการหาชื่อภายนอกได้</span></summary>
                <div style="padding:10px 14px;">
                <p>แคบกว่า <code class="inline-code">allow-query</code> อีกชั้น มีผลเมื่อ <code class="inline-code">recursion yes</code></p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">lab</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">lab</code></td><td>เฉพาะวงของเรา</td></tr>
                    <tr><td>ไม่ใส่</td><td>ถ้าไม่ได้ตั้งค่า <code class="inline-code">allow-</code> อื่นไว้ด้วย จะเป็น <code class="inline-code">localnets</code> กับ <code class="inline-code">localhost</code></td></tr>
                    <tr><td><code class="inline-code">any</code></td><td>กลายเป็น Open Resolver ถูกใช้โจมตีผู้อื่นได้ <strong>ห้ามใช้</strong></td></tr>
                </table>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">allow-transfer</code></strong> &nbsp;ใครคัดลอกทั้ง Zone ไปได้</span></summary>
                <div style="padding:10px 14px;">
                <p>การคัดลอกทั้ง Zone (AXFR) ให้รายชื่อเครื่องทั้งหมด จึงควรให้เฉพาะ DNS สำรอง</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">none</code> เพราะยังไม่มี DNS สำรอง</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">none</code></td><td>ไม่ให้ใคร ได้ <code class="inline-code">Transfer failed.</code></td></tr>
                    <tr><td><code class="inline-code">192.168.10.11</code></td><td>ให้เฉพาะ DNS สำรองเครื่องนี้</td></tr>
                    <tr><td><code class="inline-code">any</code></td><td>ทุกคนเห็นผังเครื่องขององค์กร</td></tr>
                </table>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">forwarders, forward</code></strong> &nbsp;ส่งคำถามต่อให้ใคร</span></summary>
                <div style="padding:10px 14px;">
                <p>ใช้กับชื่อที่ไม่ใช่ Zone ของเราและไม่มีใน Cache</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">1.1.1.1</code> และ <code class="inline-code">8.8.8.8</code> ไม่ได้ใส่ <code class="inline-code">forward</code> จึงเป็น <code class="inline-code">first</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">forwarders</code> มี IP</td><td>ส่งไปถามเครื่องเหล่านี้ ไม่ต้องไล่จาก Root เอง</td></tr>
                    <tr><td>ไม่ใส่ หรือรายการว่าง</td><td>ไล่ถามเองจาก Root เหมือนภาพเคลื่อนไหวในเรื่องที่ 7.2</td></tr>
                    <tr><td><code class="inline-code">forward first;</code> (ค่าเริ่มต้น)</td><td>ถาม Forwarder ก่อน ถ้าไม่ได้คำตอบจึงไล่ถามเอง</td></tr>
                    <tr><td><code class="inline-code">forward only;</code></td><td>ถามเฉพาะ Forwarder ไม่ได้ก็จบ เหมาะกับที่ซึ่งปิดพอร์ต 53 ขาออก</td></tr>
                </table>
                <p>⚠️ ใส่ได้เฉพาะ IP ไม่ใช่ชื่อ ถ้ามี <code class="inline-code">forward only</code> แต่ไม่มีรายชื่อได้ <code class="inline-code">no matching 'forwarders' statement</code></p>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">dnssec-validation</code></strong> &nbsp;ตรวจลายเซ็นของคำตอบหรือไม่</span></summary>
                <div style="padding:10px 14px;">
                <p>ป้องกันการได้ IP ปลอมระหว่างทาง มีผลกับโดเมนที่ลงลายเซ็นไว้เท่านั้น</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">auto</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">auto</code> (ค่าเริ่มต้น)</td><td>ตรวจโดยใช้กุญแจของ Root ที่ BIND มีมาให้ คำตอบที่ลายเซ็นผิดได้ <code class="inline-code">SERVFAIL</code></td></tr>
                    <tr><td><code class="inline-code">yes</code></td><td>ตรวจ แต่ต้องใส่กุญแจเอง (<code class="inline-code">trust-anchors</code>) มิฉะนั้นได้คำเตือนและใช้ไม่ได้ตามต้องการ</td></tr>
                    <tr><td><code class="inline-code">no</code></td><td>ไม่ตรวจ เชื่อทุกคำตอบ ใช้หาสาเหตุชั่วคราวเท่านั้น</td></tr>
                </table>
                <p>⚠️ เวลาของเครื่องผิดมากจะตรวจลายเซ็นไม่ผ่านทุกชื่อ ดู <code class="inline-code">timedatectl</code> ก่อนคิดจะปิดค่านี้</p>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">max-cache-size, querylog</code></strong> &nbsp;ค่าอื่นที่พบบ่อย (ไม่ได้ใช้ในแล็บ)</span></summary>
                <div style="padding:10px 14px;">
                <p>เขียนใน <code class="inline-code">options</code> เช่นกัน</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">max-cache-size 256m;</code></td><td>จำกัดหน่วยความจำของ Cache เหมาะกับเครื่องที่มี RAM น้อย</td></tr>
                    <tr><td><code class="inline-code">querylog yes;</code></td><td>จดทุกคำถามลง Log ดีตอนหาสาเหตุ แต่ Log โตเร็วและเป็นข้อมูลส่วนบุคคล เปิดชั่วคราวได้ด้วย <code class="inline-code">sudo rndc querylog on</code></td></tr>
                </table>
                </div>
                </details>
                <p><strong>ส่วนที่ 2: <code class="inline-code">named.conf.local</code> ดูแล Zone ใดบ้าง</strong></p>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">zone</code></strong> &nbsp;ชื่อ Zone ที่ดูแล</span></summary>
                <div style="padding:10px 14px;">
                <p>ชื่อนี้คือสิ่งที่ BIND ต่อท้ายให้ชื่อที่ไม่มีจุดในไฟล์ Zone</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">vecskill.ovec</code> และ <code class="inline-code">10.168.192.in-addr.arpa</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">"vecskill.ovec"</code></td><td>Forward Zone ชื่อเป็น IP</td></tr>
                    <tr><td><code class="inline-code">"10.168.192.in-addr.arpa"</code></td><td>Reverse Zone ของ 192.168.10.0/24 เขียนสามกลุ่มแรกย้อนกลับ</td></tr>
                    <tr><td><code class="inline-code">"168.192.in-addr.arpa"</code></td><td>Reverse Zone ของทั้ง 192.168.0.0/16 ในไฟล์จึงเขียน <code class="inline-code">50.10</code> แทน <code class="inline-code">50</code></td></tr>
                </table>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">type</code></strong> &nbsp;เครื่องนี้มีบทบาทใดต่อ Zone</span></summary>
                <div style="padding:10px 14px;">
                <p>กำหนดว่าข้อมูลมาจากที่ใด</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">primary</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">primary</code></td><td>ตัวหลัก อ่านจากไฟล์ที่เราแก้เอง เอกสารเก่าเขียน <code class="inline-code">master</code> ยังใช้ได้</td></tr>
                    <tr><td><code class="inline-code">secondary</code></td><td>ตัวสำรอง คัดลอกจากตัวหลัก ต้องมี <code class="inline-code">primaries</code> บอก IP ตัวหลัก เอกสารเก่าเขียน <code class="inline-code">slave</code></td></tr>
                    <tr><td><code class="inline-code">forward</code></td><td>ไม่เก็บข้อมูล ส่งคำถามของ Zone นี้ไปให้ DNS อื่น เช่น DNS ของสาขา</td></tr>
                    <tr><td><code class="inline-code">hint</code></td><td>รายชื่อ Root สำหรับเริ่มไล่ถาม มีมาให้แล้ว ไม่ต้องเขียน</td></tr>
                </table>
                <p>⚠️ ตัวสำรองที่ไม่มีที่คัดลอกได้ <code class="inline-code">missing 'primaries' entry</code></p>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">file</code></strong> &nbsp;ไฟล์ที่เก็บระเบียน</span></summary>
                <div style="padding:10px 14px;">
                <p>ชื่อไฟล์ตั้งอย่างไรก็ได้ นิยมขึ้นต้นด้วย <code class="inline-code">db.</code> ตามด้วยชื่อ Zone</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">/etc/bind/db.vecskill.ovec</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">/etc/bind/...</code></td><td>ไฟล์ที่คนแก้ BIND อ่านได้อย่างเดียว เหมาะกับ <code class="inline-code">primary</code></td></tr>
                    <tr><td><code class="inline-code">/var/cache/bind/...</code> หรือใส่แต่ชื่อไฟล์</td><td>BIND เขียนได้ เหมาะกับ <code class="inline-code">secondary</code> ซึ่งคัดลอกมาเก็บเอง</td></tr>
                </table>
                <p>⚠️ <code class="inline-code">primary</code> ที่ไม่มีบรรทัดนี้ได้ <code class="inline-code">missing 'file' entry</code></p>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">allow-update, notify</code></strong> &nbsp;ค่าอื่นที่พบบ่อย (ไม่ได้ใช้ในแล็บ)</span></summary>
                <div style="padding:10px 14px;">
                <p>เขียนใน <code class="inline-code">zone</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">allow-update</code></td><td>ใครเพิ่มหรือลบระเบียนผ่านเครือข่ายได้ ปกติไม่มีใครได้ ใช้เมื่อให้ DHCP เพิ่มชื่อเครื่องให้เอง</td></tr>
                    <tr><td><code class="inline-code">notify yes;</code> (ค่าเริ่มต้น)</td><td>แจ้ง DNS สำรองทันทีเมื่อ Serial เพิ่ม</td></tr>
                    <tr><td><code class="inline-code">notify no;</code></td><td>ไม่แจ้ง ตัวสำรองรู้เมื่อครบเวลา Refresh</td></tr>
                </table>
                </div>
                </details>
                <p><strong>ส่วนที่ 3: ไฟล์ Zone</strong> ทุกบรรทัดมีรูปแบบเดียวกันคือ <code class="inline-code">ชื่อ TTL IN ชนิด ค่า</code> โดยละ TTL ได้</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th>ชื่อ</th><th>TTL</th><th>Class</th><th>ชนิด</th><th>ค่า</th></tr>
                    <tr><td><code class="inline-code">www</code></td><td></td><td><code class="inline-code">IN</code></td><td><code class="inline-code">CNAME</code></td><td><code class="inline-code">server01.vecskill.ovec.</code></td></tr>
                    <tr><td><code class="inline-code">web</code></td><td><code class="inline-code">60</code></td><td><code class="inline-code">IN</code></td><td><code class="inline-code">A</code></td><td><code class="inline-code">192.168.10.20</code></td></tr>
                    <tr><td>(เว้นว่าง)</td><td></td><td><code class="inline-code">IN</code></td><td><code class="inline-code">A</code></td><td><code class="inline-code">192.168.10.21</code></td></tr>
                </table>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">$TTL</code></strong> &nbsp;เวลาที่ผู้อื่นจำคำตอบได้ ถ้าบรรทัดนั้นไม่ได้ระบุเอง</span></summary>
                <div style="padding:10px 14px;">
                <p>ใช้วินาที หรือใช้หน่วย <code class="inline-code">m</code> นาที <code class="inline-code">h</code> ชั่วโมง <code class="inline-code">d</code> วัน <code class="inline-code">w</code> สัปดาห์ เช่น <code class="inline-code">1h</code></p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">3600</code> คือ 1 ชั่วโมง</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">60</code>–<code class="inline-code">300</code></td><td>เปลี่ยน IP แล้วมีผลเร็ว แต่ถูกถามบ่อย ใช้ก่อนย้ายเครื่อง</td></tr>
                    <tr><td><code class="inline-code">3600</code>–<code class="inline-code">86400</code></td><td>ใช้งานปกติ</td></tr>
                    <tr><td><code class="inline-code">0</code></td><td>ห้ามจำ ต้องถามใหม่ทุกครั้ง</td></tr>
                    <tr><td>ไม่มีบรรทัดนี้</td><td>เตือน <code class="inline-code">no TTL specified; using SOA MINTTL instead</code> แล้วใช้ค่าตัวท้ายของ SOA</td></tr>
                </table>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">ช่องชื่อ</code></strong> &nbsp;ระเบียนนี้เป็นของชื่อใด</span></summary>
                <div style="padding:10px 14px;">
                <p>ช่องแรกของบรรทัด</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">@</code>, <code class="inline-code">server01</code>, <code class="inline-code">client01</code>, <code class="inline-code">www</code>, <code class="inline-code">files</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">@</code></td><td>ตัว Zone เอง คือ <code class="inline-code">vecskill.ovec.</code></td></tr>
                    <tr><td><code class="inline-code">www</code></td><td>ไม่มีจุดท้าย จึงต่อชื่อ Zone ให้เป็น <code class="inline-code">www.vecskill.ovec.</code></td></tr>
                    <tr><td><code class="inline-code">www.vecskill.ovec.</code></td><td>มีจุดท้าย ใช้ตามที่เขียน ได้ผลเหมือนกัน</td></tr>
                    <tr><td>เว้นว่าง</td><td>ใช้ชื่อเดียวกับบรรทัดบน</td></tr>
                    <tr><td><code class="inline-code">*</code></td><td>ทุกชื่อที่ไม่ได้เขียนไว้ สะดวกแต่ทำให้พิมพ์ชื่อผิดก็ยังได้คำตอบ</td></tr>
                </table>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">IN</code></strong> &nbsp;ชนิดของเครือข่าย</span></summary>
                <div style="padding:10px 14px;">
                <p>ย่อมาจาก Internet</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">IN</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">IN</code></td><td>ใช้ค่านี้เสมอ ละได้แต่นิยมเขียนให้ชัด</td></tr>
                </table>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">SOA</code></strong> &nbsp;ข้อมูลประจำ Zone มีหนึ่งรายการ</span></summary>
                <div style="padding:10px 14px;">
                <p>สองค่าแรกคือ DNS ตัวหลักและอีเมลผู้ดูแล (เขียนจุดแทน @) ตัวเลขในวงเล็บต้องเรียงตามนี้ ตัวที่ 2 ถึง 4 มีผลกับ DNS สำรองเท่านั้น</p>
                <p><strong>ในแล็บใช้:</strong> ตัวหลัก <code class="inline-code">server01</code>, อีเมล <code class="inline-code">admin@vecskill.ovec</code> และตัวเลข 5 ตัว</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ลำดับและค่าในแล็บ</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td>1. Serial <code class="inline-code">2026121901</code></td><td>รุ่นของ Zone เป็นปีเดือนวันตามด้วยลำดับ 2 หลัก ต้องเพิ่มทุกครั้งที่แก้ สูงสุด 4294967295 ถ้าใส่ลำดับ 3 หลักได้ <code class="inline-code">out of range</code></td></tr>
                    <tr><td>2. Refresh <code class="inline-code">3600</code></td><td>ตัวสำรองมาถามทุกกี่วินาทีว่า Serial เปลี่ยนหรือไม่</td></tr>
                    <tr><td>3. Retry <code class="inline-code">900</code></td><td>ถ้าติดต่อตัวหลักไม่ได้ ลองใหม่ทุกกี่วินาที ควรน้อยกว่า Refresh</td></tr>
                    <tr><td>4. Expire <code class="inline-code">604800</code></td><td>ติดต่อไม่ได้นานเท่านี้ (7 วัน) ตัวสำรองหยุดตอบ เพราะข้อมูลอาจเก่าเกินไป ควรมากกว่า Refresh รวม Retry มาก</td></tr>
                    <tr><td>5. Negative cache <code class="inline-code">300</code></td><td>ให้ผู้อื่นจำคำตอบว่า "ไม่มีชื่อนี้" นานเท่าใด ถ้าตั้งนาน เพิ่มชื่อใหม่แล้วบางเครื่องจะยังไม่พบ</td></tr>
                </table>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">NS</code></strong> &nbsp;DNS เครื่องใดดูแล Zone นี้</span></summary>
                <div style="padding:10px 14px;">
                <p>ต้องมีอย่างน้อยหนึ่งรายการ งานจริงควรมีสองเครื่อง</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">server01.vecskill.ovec.</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td>ชื่อเครื่อง</td><td>ต้องมีระเบียน <code class="inline-code">A</code> ของชื่อนั้นใน Zone ด้วย ไม่มีได้ <code class="inline-code">has no address records</code> และ Zone ไม่โหลด</td></tr>
                    <tr><td>IP</td><td>ใช้ไม่ได้ ได้ <code class="inline-code">appears to be an address</code></td></tr>
                    <tr><td>ชื่อที่เป็น CNAME</td><td>ใช้ไม่ได้ ได้ <code class="inline-code">is a CNAME (illegal)</code></td></tr>
                </table>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">A, AAAA</code></strong> &nbsp;ชื่อไปเป็น IP</span></summary>
                <div style="padding:10px 14px;">
                <p><code class="inline-code">A</code> ใช้กับ IPv4 ส่วน <code class="inline-code">AAAA</code> ใช้กับ IPv6</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">server01</code> เป็น <code class="inline-code">192.168.10.10</code> และ <code class="inline-code">client01</code> เป็น <code class="inline-code">192.168.10.50</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td>หนึ่ง IP</td><td>ตอบ IP นั้น</td></tr>
                    <tr><td>หลายบรรทัดชื่อเดียวกัน</td><td>ตอบครบทุก IP โดยสลับลำดับ เป็นการกระจายผู้ใช้อย่างง่าย แต่ไม่รู้ว่าเครื่องใดเสีย</td></tr>
                    <tr><td>IP ผิดรูปแบบ</td><td>ได้ <code class="inline-code">bad dotted quad</code> และไม่โหลด<strong>ทั้ง Zone</strong></td></tr>
                </table>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">CNAME</code></strong> &nbsp;ชื่อเล่นที่ชี้ไปยังชื่ออื่น</span></summary>
                <div style="padding:10px 14px;">
                <p>เปลี่ยน IP ของ server01 ที่เดียว ชื่อเล่นทั้งหมดเปลี่ยนตาม</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">www</code> และ <code class="inline-code">files</code> ชี้ไป <code class="inline-code">server01</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td>ชื่อเต็มมีจุดท้าย</td><td>ชี้ไปยังชื่อนั้น อยู่คนละโดเมนก็ได้</td></tr>
                    <tr><td>ชื่อเต็มที่ลืมจุด</td><td>กลายเป็น <code class="inline-code">server01.vecskill.ovec.vecskill.ovec.</code> การตรวจไฟล์บอกว่าผ่านแต่ใช้ไม่ได้</td></tr>
                    <tr><td>IP</td><td>ใช้ไม่ได้ตามต้องการ เพราะจะถูกอ่านเป็นชื่อ ให้ใช้ <code class="inline-code">A</code></td></tr>
                </table>
                <p>⚠️ ชื่อที่เป็น CNAME มีระเบียนอื่นร่วมไม่ได้ จึงใช้กับ <code class="inline-code">@</code> ไม่ได้ด้วย มิฉะนั้นได้ <code class="inline-code">CNAME and other data</code></p>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">PTR</code></strong> &nbsp;IP กลับเป็นชื่อ ใช้ใน Reverse Zone</span></summary>
                <div style="padding:10px 14px;">
                <p>ช่องชื่อคือเลขกลุ่มสุดท้ายของ IP</p>
                <p><strong>ในแล็บใช้:</strong> <code class="inline-code">10</code> เป็น <code class="inline-code">server01.vecskill.ovec.</code> และ <code class="inline-code">50</code> เป็น <code class="inline-code">client01.vecskill.ovec.</code></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td>ชื่อเต็มมีจุดท้าย</td><td>ถูกต้อง หนึ่ง IP ควรมีชื่อเดียว</td></tr>
                    <tr><td>ลืมจุดท้าย</td><td>ได้ <code class="inline-code">client01.vecskill.ovec.10.168.192.in-addr.arpa.</code></td></tr>
                </table>
                </div>
                </details>
                <details class="cfg-param" style="border:1px solid #cbd5e1; border-radius:6px; margin:6px 0; background:#fff; overflow:hidden;"><summary style="cursor:pointer; padding:9px 14px; justify-content:flex-start; gap:10px;"><span style="flex:1; text-align:left; min-width:0; font-weight:400;"><strong style="white-space:normal;"><code class="inline-code">MX, TXT</code></strong> &nbsp;ระเบียนอื่นที่พบบ่อย (ไม่ได้ใช้ในแล็บ)</span></summary>
                <div style="padding:10px 14px;">
                <p>ใช้เมื่อโดเมนรับส่งอีเมลหรือต้องยืนยันความเป็นเจ้าของ</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="38%">ใส่ค่า</th><th>ทำงานอย่างไร</th></tr>
                    <tr><td><code class="inline-code">@ IN MX 10 mail</code></td><td>อีเมลของโดเมนส่งไปที่ <code class="inline-code">mail</code> ตัวเลขคือลำดับ <strong>เลขน้อยมาก่อน</strong> เช่น 10 เป็นตัวหลัก 20 เป็นตัวสำรอง</td></tr>
                    <tr><td><code class="inline-code">@ IN TXT "v=spf1 mx -all"</code></td><td>ข้อความอิสระในเครื่องหมายคำพูด ตัวอย่างนี้บอกว่าเฉพาะเครื่องใน MX ส่งอีเมลแทนโดเมนได้</td></tr>
                </table>
                </div>
                </details>
                <p><strong>หลังแก้ไฟล์:</strong> แก้ <code class="inline-code">options</code> ให้ตรวจด้วย <code class="inline-code">named-checkconf</code> แล้ว <code class="inline-code">restart</code> ส่วนแก้ไฟล์ Zone ให้เพิ่ม Serial ตรวจด้วย <code class="inline-code">named-checkzone</code> แล้ว <code class="inline-code">sudo rndc reload</code> ซึ่งไม่ต้องหยุดบริการ</p>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://bind9.readthedocs.io/en/v9.20.24/reference.html" target="_blank" rel="noopener">BIND 9: Configuration Reference</a> (ภาษาอังกฤษ)</p>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน: DNS ของ vecskill.ovec</h3>
                <p>ใช้ <strong>server01</strong> และ <strong>client01</strong> จากหน่วยที่ 6 Kea แจก DNS เป็น <code class="inline-code">192.168.10.10</code> ไว้แล้ว หน่วยนี้จะทำให้มีผู้ตอบจริง ผลลัพธ์มาจาก Ubuntu Server 26.04.1 และ BIND 9.20.24 ขั้นตอนที่ 1–6 เป็นงานหลัก ขั้นตอนที่ 7–8 เป็น<strong>ความรู้เสริม</strong>เรื่องเครื่องมือหน้าเว็บ</p>
                <p>📦 ชุดไฟล์แล็บ: <a href="assets/lab/unit7-lab.tar.gz" download>unit7-lab.tar.gz</a> (2 KB) มีไฟล์ตั้งค่า, Zone ตัวอย่าง และสคริปต์สร้างปัญหา</p>
                <p class="read-more">📖 อ้างอิงแล็บ: <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=dns&amp;f=1" target="_blank" rel="noopener">BIND: Configure for Internal Network</a> และ <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=dns&amp;f=3" target="_blank" rel="noopener">BIND: Zone Files</a> จาก server-world.info (ภาษาอังกฤษ)</p>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>ติดตั้ง BIND และดูค่าเริ่มต้น (20 นาที)</strong>
                        <p>ทำ Snapshot ของ server01 ชื่อ <code class="inline-code">07-before-unit7</code> แล้วติดตั้ง บริการชื่อ <strong><code class="inline-code">named</code></strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo apt update
sudo apt install bind9 bind9-utils
systemctl status named
ls -l /etc/bind
cat /etc/bind/named.conf
sudo ss -lntup | grep ':53 '</pre>
</div>
                        <p><code class="inline-code">named</code> รอรับทุกการ์ดทันที รวมทั้งการ์ด NAT ส่วน <code class="inline-code">127.0.0.53</code> เป็นของ <code class="inline-code">systemd-resolved</code> ซึ่งเป็นตัวถาม DNS ของเครื่องเอง ใช้คนละหมายเลขจึงอยู่ร่วมกันได้ ถามจาก client01:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>dig +time=2 +tries=1 server01.vecskill.ovec</pre>
</div>
                        <p>ต้องขึ้น <code class="inline-code">timed out</code> เพราะ UFW ยังไม่เปิดพอร์ต 53 และ BIND ยังไม่รู้จัก Zone ของเรา</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>กำหนดว่าใครถามได้ (35 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo cp /etc/bind/named.conf.options /etc/bind/named.conf.options.org
sudo nano /etc/bind/named.conf.options</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/bind/named.conf.options</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>acl lab { 127.0.0.0/8; 192.168.10.0/24; };

options {
    directory "/var/cache/bind";
    listen-on { 127.0.0.1; 192.168.10.10; };
    listen-on-v6 { none; };

    allow-query { lab; };
    recursion yes;
    allow-recursion { lab; };
    allow-transfer { none; };

    forwarders { 1.1.1.1; 8.8.8.8; };
    dnssec-validation auto;
};</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="36%">บรรทัด</th><th>ความหมาย</th></tr>
                    <tr><td><code class="inline-code">acl lab</code></td><td>ตั้งชื่อให้กลุ่มหมายเลข: เครื่องตนเองและวง LAB</td></tr>
                    <tr><td><code class="inline-code">listen-on</code></td><td>ไม่รอรับที่การ์ด NAT</td></tr>
                    <tr><td><code class="inline-code">allow-query</code>, <code class="inline-code">allow-recursion</code></td><td>ตอบและถามแทนเฉพาะกลุ่ม lab ป้องกัน Open Resolver</td></tr>
                    <tr><td><code class="inline-code">forwarders</code></td><td>ชื่ออื่นส่งไปถามที่นี่ ถ้าวิทยาลัยปิดพอร์ต 53 ขาออก ให้ใช้ DNS ของวิทยาลัย หรือ Gateway ของ VMware ที่เห็นใน <code class="inline-code">resolvectl status ens32</code></td></tr>
                    <tr><td><code class="inline-code">dnssec-validation auto</code></td><td>ปฏิเสธคำตอบที่ลายเซ็นผิด</td></tr>
                </table>
                        <p>ตารางนี้สรุปเฉพาะหน้าที่ ค่าอื่นที่ใส่ได้และผลของแต่ละค่าอยู่ใน <a href="#topic-7-7">เรื่องที่ 7.7</a></p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo named-checkconf
sudo systemctl restart named
sudo ss -lntu | grep ':53 '
sudo ufw allow in on ens33 to any port 53 comment DNS</pre>
</div>
                        <p><code class="inline-code">named-checkconf</code> ที่<strong>ไม่แสดงอะไร</strong>แปลว่าผ่าน ทดสอบจาก client01:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>dig archive.ubuntu.com
dig archive.ubuntu.com | grep 'Query time'</pre>
</div>
                        <p>เวลาครั้งแรกหลักร้อยมิลลิวินาที ครั้งที่สองเกือบ 0 เพราะมาจาก Cache ตอนนี้ client01 ใช้ <code class="inline-code">sudo apt update</code> ได้แล้ว</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">missing ';' before ...</code></strong>: ทุกรายการในวงเล็บปีกกาและท้ายวงเล็บต้องมี <code class="inline-code">;</code> ดูเลขบรรทัดในข้อความ</li>
                                <li><strong><code class="inline-code">SERVFAIL</code> ทุกชื่อในอินเทอร์เน็ต</strong>: Forwarder ติดต่อไม่ได้ ทดลอง <code class="inline-code">dig @1.1.1.1 archive.ubuntu.com</code> บน server01 หรือเวลาเครื่องผิดจนตรวจลายเซ็นไม่ผ่าน ดู <code class="inline-code">timedatectl</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>สร้าง Forward Zone: ชื่อเป็น IP (45 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo nano /etc/bind/named.conf.local
sudo nano /etc/bind/db.vecskill.ovec</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/bind/named.conf.local (เพิ่ม)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>zone "vecskill.ovec" {
    type primary;
    file "/etc/bind/db.vecskill.ovec";
};</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/bind/db.vecskill.ovec</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>$TTL 3600
@         IN  SOA    server01.vecskill.ovec. admin.vecskill.ovec. (
                     2026121901  ; Serial
                     3600        ; Refresh
                     900         ; Retry
                     604800      ; Expire
                     300 )       ; Negative cache
@         IN  NS     server01.vecskill.ovec.
server01  IN  A      192.168.10.10
client01  IN  A      192.168.10.50
www       IN  CNAME  server01.vecskill.ovec.
files     IN  CNAME  server01.vecskill.ovec.</pre>
</div>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><code class="inline-code">@</code> แทนชื่อ Zone คือ <code class="inline-code">vecskill.ovec.</code></li>
                            <li><code class="inline-code">admin.vecskill.ovec.</code> คืออีเมล admin@vecskill.ovec เขียนจุดแทน @</li>
                            <li><code class="inline-code">;</code> ในไฟล์ Zone คือหมายเหตุ ต่างจากไฟล์ตั้งค่าที่ <code class="inline-code">;</code> คือจบคำสั่ง</li>
                            <li><code class="inline-code">www</code> และ <code class="inline-code">files</code> เตรียมไว้ใช้ในหน่วยที่ 8 และ 10</li>
                            <li>ความหมายของตัวเลขแต่ละตัวใน SOA และระเบียนแต่ละชนิดอยู่ใน <a href="#topic-7-7">เรื่องที่ 7.7</a></li>
                        </ul>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo named-checkzone vecskill.ovec /etc/bind/db.vecskill.ovec
sudo named-checkconf -z
sudo systemctl reload named
dig @192.168.10.10 www.vecskill.ovec</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้ (ตัดบางบรรทัด)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>zone vecskill.ovec/IN: loaded serial 2026121901
OK

;; -&gt;&gt;HEADER&lt;&lt;- opcode: QUERY, status: NOERROR, id: 60647
;; flags: qr aa rd ra; QUERY: 1, ANSWER: 2, AUTHORITY: 0, ADDITIONAL: 1
;; ANSWER SECTION:
www.vecskill.ovec.	3600	IN	CNAME	server01.vecskill.ovec.
server01.vecskill.ovec.	3600	IN	A	192.168.10.10</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">bad dotted quad</code></strong>: IP ผิดรูปแบบ ดูเลขบรรทัดหลังชื่อไฟล์</li>
                                <li><strong><code class="inline-code">file not found</code></strong> หรือ <strong><code class="inline-code">permission denied</code></strong>: ชื่อไฟล์ใน <code class="inline-code">named.conf.local</code> ไม่ตรง หรือวางไฟล์นอก <code class="inline-code">/etc/bind</code> ซึ่ง AppArmor ไม่ให้อ่าน</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>สร้าง Reverse Zone: IP เป็นชื่อ (25 นาที)</strong>
                        <p>ใช้ใน Log, การตรวจสอบอีเมล และคำสั่งวินิจฉัย ชื่อ Zone คือสามกลุ่มแรกของ IP <strong>เขียนย้อนกลับ</strong> ตามด้วย <code class="inline-code">.in-addr.arpa</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/bind/named.conf.local (เพิ่ม)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>zone "10.168.192.in-addr.arpa" {
    type primary;
    file "/etc/bind/db.192.168.10";
};</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/bind/db.192.168.10</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>$TTL 3600
@    IN  SOA  server01.vecskill.ovec. admin.vecskill.ovec. (
              2026121901 3600 900 604800 300 )
@    IN  NS   server01.vecskill.ovec.
10   IN  PTR  server01.vecskill.ovec.
50   IN  PTR  client01.vecskill.ovec.</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo named-checkzone 10.168.192.in-addr.arpa /etc/bind/db.192.168.10
sudo systemctl reload named
dig @192.168.10.10 -x 192.168.10.50 +short</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้ (บรรทัดท้าย)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>client01.vecskill.ovec.</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ได้ <code class="inline-code">client01.vecskill.ovec.10.168.192.in-addr.arpa.</code></strong>: ลืมจุดท้ายชื่อในระเบียน PTR</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>ให้ทุกเครื่องใช้ชื่อ (30 นาที)</strong>
                        <p>client01 ได้ DNS จาก Kea แล้ว ทดสอบให้ครบทั้งกรณีที่มีและไม่มีชื่อ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>resolvectl status ens32
ping -c 2 server01.vecskill.ovec
host 192.168.10.10
dig nothere.vecskill.ovec | grep status
dig @192.168.10.10 vecskill.ovec axfr</pre>
</div>
                        <p>ชื่อที่ไม่มีต้องได้ <code class="inline-code">NXDOMAIN</code> และการขอทั้ง Zone ต้องได้ <code class="inline-code">Transfer failed.</code></p>
                        <p>server01 เองยังถาม DNS ของ VMware จึงไม่รู้จัก client01 กำหนดให้การ์ด LAB ใช้ BIND:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>resolvectl query client01.vecskill.ovec
sudo netplan set ethernets.ens33.nameservers.addresses=[192.168.10.10]
sudo netplan set ethernets.ens33.nameservers.search=[vecskill.ovec]
sudo netplan apply
resolvectl query client01.vecskill.ovec</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้ ก่อนและหลัง</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>client01.vecskill.ovec: Name 'client01.vecskill.ovec' not found

client01.vecskill.ovec: 192.168.10.50                       -- link: ens33</pre>
</div>
                        <p>ฝึกเพิ่มเครื่อง: เพิ่ม <code class="inline-code">printer01 IN A 192.168.10.51</code> พร้อม PTR <strong>เพิ่ม Serial ทั้งสองไฟล์</strong> ตรวจ แล้วโหลดเฉพาะ Zone นั้น:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo named-checkzone vecskill.ovec /etc/bind/db.vecskill.ovec
sudo rndc reload vecskill.ovec
sudo journalctl -u named -n 3 -o cat --no-pager
dig @192.168.10.10 +short printer01.vecskill.ovec</pre>
</div>
                        <p>ถ้าลืมเพิ่ม Serial จะเห็นคำเตือน <code class="inline-code">zone serial (2026121901) unchanged. zone may fail to transfer to secondaries.</code></p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>แก้ Zone แล้ว client01 ยังได้ค่าเก่า</strong>: <code class="inline-code">systemd-resolved</code> ของ client01 จำไว้ ล้างด้วย <code class="inline-code">sudo resolvectl flush-caches</code> (Windows ใช้ <code class="inline-code">ipconfig /flushdns</code>)</li>
                                <li><strong><code class="inline-code">ping server01</code> แบบชื่อสั้นใช้ไม่ได้บน client01</strong>: Ubuntu Server ไม่นำชื่อโดเมนจาก DHCP มาต่อให้ ใช้ชื่อเต็ม</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>แก้ปัญหา: เปิด www.vecskill.ovec ไม่ได้ (35 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ~
tar -xzf unit7-lab.tar.gz
cd unit7-lab
sudo bash break-dns.sh random</pre>
</div>
                        <p>สี่แบบให้อาการเดียวกันในสายตาผู้ใช้ แต่ <code class="inline-code">dig</code> จาก client01 ให้ผลต่างกันทุกแบบ:</p>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>client01: <code class="inline-code">dig www.vecskill.ovec</code> ดู <code class="inline-code">status</code> และ ANSWER SECTION</li>
                            <li>client01: <code class="inline-code">dig archive.ubuntu.com</code> ชื่อภายนอกเสียด้วยหรือไม่</li>
                            <li>server01: <code class="inline-code">systemctl is-active named</code> และ <code class="inline-code">sudo named-checkconf -z</code></li>
                            <li>server01: <code class="inline-code">sudo journalctl -u named -n 20 -o cat</code> และ <code class="inline-code">sudo ufw status numbered</code></li>
                        </ol>
                        <p>ทำให้ครบโดยใช้เลข <code class="inline-code">1</code> ถึง <code class="inline-code">4</code> แทน <code class="inline-code">random</code></p>
                        <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:10px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ดูเฉลยหลังแก้ได้แล้ว</summary>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>แบบที่ 1 ขาดจุดท้ายชื่อ</strong>: <code class="inline-code">NXDOMAIN</code> แต่เห็น CNAME ไปที่ <code class="inline-code">server01.vecskill.ovec.vecskill.ovec.</code> <strong><code class="inline-code">named-checkzone</code> บอกว่า OK</strong> เพราะไวยากรณ์ถูก จึงต้องทดสอบด้วย dig เสมอ</li>
                            <li><strong>แบบที่ 2 IP ผิดรูปแบบ</strong>: <code class="inline-code">SERVFAIL</code> ทั้ง Zone แม้ผิดบรรทัดเดียว <code class="inline-code">named</code> ยัง active และ <code class="inline-code">named-checkconf -z</code> แสดง <code class="inline-code">bad dotted quad</code> พร้อมเลขบรรทัด</li>
                            <li><strong>แบบที่ 3 allow-query แคบเกินไป</strong>: <code class="inline-code">REFUSED</code> และ Log ขึ้น <code class="inline-code">query 'www.vecskill.ovec/A/IN' denied</code> ถามจาก server01 เองใช้ได้</li>
                            <li><strong>แบบที่ 4 UFW</strong>: <code class="inline-code">timed out</code> ทุกชื่อ มีกฎ DENY พอร์ต 53 อยู่เหนือกฎ ALLOW ลบด้วย <code class="inline-code">sudo ufw delete deny 53</code></li>
                        </ul>
                        </details>
                        <p>จบแล้วคืนค่าด้วย <code class="inline-code">sudo bash break-dns.sh restore</code> ปิดเครื่อง แล้วทำ Snapshot ชื่อ <code class="inline-code">07-dns</code> <strong>ก่อน</strong>เริ่มความรู้เสริม เพิ่มรายชื่อเครื่องและกฎ UFW ใน <code class="inline-code">server01.md</code></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>เสริม: จัดการ BIND ผ่าน Webmin (25 นาที)</strong>
                        <p><strong>Webmin</strong> เป็นหน้าเว็บดูแล Linux ทั้งเครื่อง แก้<strong>ไฟล์เดียวกัน</strong>กับที่เราแก้ด้วยมือ ไม่มีใน Repository ของ Ubuntu จึงเพิ่ม Repository ของผู้พัฒนาก่อน ดาวน์โหลดสคริปต์มา<strong>อ่านก่อนรัน</strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>curl -o webmin-setup-repo.sh https://raw.githubusercontent.com/webmin/webmin/master/webmin-setup-repo.sh
less webmin-setup-repo.sh
sudo sh webmin-setup-repo.sh
cat /etc/apt/sources.list.d/webmin-stable.list
sudo apt install webmin --install-recommends
systemctl is-active webmin</pre>
</div>
                        <p>ดาวน์โหลดประมาณ 32 MB Webmin รอรับพอร์ต 10000 ทุกการ์ด <strong>ไม่ต้องเปิดใน UFW</strong> เข้าผ่าน SSH Tunnel แบบเดียวกับ Cockpit:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh -L 10000:localhost:10000 server01</pre>
</div>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>เปิด <code class="inline-code">https://localhost:10000</code> เบราว์เซอร์เตือนเพราะใบรับรองสร้างเอง ยอมรับได้เพราะเป็นเครื่องของเราผ่าน Tunnel</li>
                            <li>เข้าด้วยบัญชี <code class="inline-code">sysadmin</code> ซึ่งมีสิทธิ์ sudo</li>
                            <li>ไปที่ <strong>Servers &gt; BIND DNS Server</strong> ต้องเห็น <code class="inline-code">vecskill.ovec</code> ใน <strong>Existing DNS Zones</strong></li>
                            <li>เปิด Zone เลือก <strong>IPv4 Address</strong> เพิ่ม <code class="inline-code">camera01</code> เป็น <code class="inline-code">192.168.10.52</code> เลือก <strong>Update reverse?</strong> เป็น Yes</li>
                            <li>กด <strong>Check Records</strong> แล้ว <strong>Apply Changes</strong></li>
                        </ol>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo tail -n 4 /etc/bind/db.vecskill.ovec
sudo grep -i serial /etc/bind/db.vecskill.ovec
dig @192.168.10.10 +short camera01.vecskill.ovec</pre>
</div>
                        <p>เทียบไฟล์ก่อนและหลัง: ระเบียนใหม่อยู่ที่ใด และ Serial เปลี่ยนหรือไม่ Webmin มีสิทธิ์ root ทั้งเครื่อง ผู้ที่ได้รหัสผ่านจึงได้ทั้งเครื่อง ถ้าไม่ใช้ประจำให้หยุดด้วย <code class="inline-code">sudo systemctl disable --now webmin</code></p>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://webmin.com/download/" target="_blank" rel="noopener">Webmin: Download and Install (ภาษาอังกฤษ)</a> (ภาษาอังกฤษ)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>เสริม: Technitium DNS Server (25 นาที)</strong>
                        <p><strong>Technitium DNS</strong> เป็นโปรแกรม DNS อีกตัวหนึ่ง (GPLv3) มีหน้าเว็บในตัว ดูสถิติคำถามและบล็อกโฆษณาหรือเว็บอันตรายได้ ต่างจาก Webmin ตรงที่<strong>ไม่ได้ใช้ BIND</strong> และใช้พอร์ต 53 เหมือนกัน จึงติดตั้งบน <strong>client01</strong> ห้ามติดตั้งบน server01:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="14%"></th><th width="28%">BIND 9</th><th width="28%">Webmin</th><th>Technitium</th></tr>
                    <tr><td>คืออะไร</td><td>ชื่อบริการ <code class="inline-code">named</code></td><td>หน้าเว็บที่แก้ไฟล์ของ BIND</td><td>โปรแกรม DNS แยกต่างหาก</td></tr>
                    <tr><td>ติดตั้ง</td><td>Repository ของ Ubuntu</td><td>Repository ของผู้พัฒนา</td><td>สคริปต์ของผู้พัฒนา + .NET 10</td></tr>
                    <tr><td>เก็บข้อมูล</td><td>ไฟล์ข้อความใน <code class="inline-code">/etc/bind</code></td><td>ไฟล์เดียวกับ BIND</td><td><code class="inline-code">/etc/dns</code> แก้ผ่านหน้าเว็บ</td></tr>
                    <tr><td>เหมาะกับ</td><td>แม่ข่ายขององค์กร, ทำซ้ำด้วยไฟล์</td><td>ผู้ดูแลที่ใช้ BIND อยู่แล้ว</td><td>สำนักงานเล็ก, บ้าน, งานบล็อกโดเมน</td></tr>
                </table>
                        <p>ปิด client01 ทำ Snapshot ชื่อ <code class="inline-code">07-before-technitium</code> แล้วเปิดใหม่ เพราะสคริปต์จะ<strong>ปิด <code class="inline-code">systemd-resolved</code> และเขียน <code class="inline-code">/etc/resolv.conf</code> ใหม่</strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>curl -o technitium-install.sh https://download.technitium.com/dns/install.sh
less technitium-install.sh
sudo sh technitium-install.sh
systemctl is-active dns
sudo ss -lntup | grep -E ':53 |:5380'
cat /etc/resolv.conf</pre>
</div>
                        <p>เว็บของผู้พัฒนาแนะนำ <code class="inline-code">curl ... | sudo bash</code> ซึ่งรันสคริปต์ด้วยสิทธิ์ root โดยไม่ได้อ่าน จึงแยกเป็นสามคำสั่ง ใช้พื้นที่ประมาณ 130 MB หน้าเว็บเป็น HTTP ธรรมดาที่พอร์ต 5380 จึงเข้าผ่าน Tunnel:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh -L 5380:localhost:5380 client01</pre>
</div>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>เปิด <code class="inline-code">http://localhost:5380</code> รหัสเริ่มต้นตามเอกสารคือ <code class="inline-code">admin</code> / <code class="inline-code">admin</code> <strong>เปลี่ยนทันที</strong>ก่อนทำอย่างอื่น</li>
                            <li>แท็บ <strong>Zones</strong> กด <strong>Add Zone</strong> ใส่ <code class="inline-code">lab.ovec</code> ชนิด <strong>Primary Zone</strong></li>
                            <li>กด <strong>Add Record</strong> ใส่ Name <code class="inline-code">demo</code> Type A ค่า <code class="inline-code">192.168.10.60</code></li>
                            <li>แท็บ <strong>Blocked</strong> ใส่ <code class="inline-code">example.com</code> แล้วกด <strong>Block</strong></li>
                        </ol>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>dig @localhost +short demo.lab.ovec
dig @localhost +short example.com
dig @localhost www.vecskill.ovec | grep status</pre>
</div>
                        <p>เทียบ <code class="inline-code">example.com</code> กับคำตอบของ server01 และอธิบายว่าทำไม <code class="inline-code">www.vecskill.ovec</code> จึงไม่พบ (คำใบ้: Technitium เครื่องนี้ไม่รู้จัก Zone ของ server01) แล้วลองแก้ด้วย <strong>Conditional Forwarder Zone</strong></p>
                        <p><strong>จบแล้วย้อน client01 กลับไปที่ Snapshot <code class="inline-code">07-before-technitium</code></strong> เพราะหน่วยถัดไปต้องใช้ DNS ของ server01</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">Address already in use</code></strong>: มีโปรแกรมอื่นใช้พอร์ต 53 เช่น ติดตั้งบน server01 ที่มี BIND ตรวจด้วย <code class="inline-code">sudo ss -lntup | grep ':53 '</code></li>
                                <li><strong>หน้าเว็บยังเปิดไม่ได้ทันทีหลังติดตั้ง</strong>: รอให้ .NET เริ่มครั้งแรกสักครู่</li>
                            </ul>
                        </div>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://blog.technitium.com/2017/11/running-dns-server-on-ubuntu-linux.html" target="_blank" rel="noopener">Technitium: Running DNS Server on Ubuntu Linux (ภาษาอังกฤษ)</a> (ภาษาอังกฤษ)</p>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">เขียน www IN CNAME server01.vecskill.ovec โดยไม่มีจุดท้าย ผลเป็นอย่างไร</summary><p style="margin:8px 0 0;">BIND ต่อชื่อ Zone ให้ กลายเป็น server01.vecskill.ovec.vecskill.ovec. ซึ่งไม่มีอยู่ จึงได้ NXDOMAIN แม้ named-checkzone จะบอกว่า OK</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">SERVFAIL กับ NXDOMAIN ต่างกันอย่างไร</summary><p style="margin:8px 0 0;">SERVFAIL คือแม่ข่ายหาคำตอบไม่ได้เพราะมีปัญหา เช่น Zone โหลดไม่ได้ ส่วน NXDOMAIN คือตอบได้แน่ชัดว่าไม่มีชื่อนี้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมต้องจำกัด allow-recursion</summary><p style="margin:8px 0 0;">ไม่ให้ผู้อื่นใช้เครื่องเราเป็น Open Resolver เพื่อขยายการโจมตีไปยังเหยื่อ</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">แก้ Zone แล้วลืมเพิ่ม Serial จะเกิดอะไร</summary><p style="margin:8px 0 0;">เครื่องหลักตอบค่าใหม่ แต่ DNS สำรองคิดว่าไม่มีการเปลี่ยนแปลงจึงตอบค่าเก่า</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">จะย้ายเว็บไป IP ใหม่คืนวันเสาร์ ควรเตรียม DNS อย่างไร</summary><p style="margin:8px 0 0;">ลด TTL เช่น เหลือ 300 วินาที ล่วงหน้าอย่างน้อยเท่ากับ TTL เดิม ย้ายแล้วแก้ระเบียน A และเพิ่มค่า TTL กลับภายหลัง</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ติดตั้ง Technitium บน server01 ที่มี BIND อยู่แล้วจะเกิดอะไร</summary><p style="margin:8px 0 0;">ทั้งสองใช้พอร์ต 53 จึงขัดกัน ตัวที่เริ่มทีหลังเปิดพอร์ตไม่ได้ ส่วน Webmin ติดตั้งร่วมกับ BIND ได้เพราะเป็นเพียงหน้าเว็บจัดการ</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 7: DNS ภายในของบริษัท</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานรายบุคคล ส่งก่อนสอบปฏิบัติกลางภาคสัปดาห์ที่ 8:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>Zone ของบริษัท</strong> อย่างน้อย 6 ชื่อ มีทั้ง A และ CNAME พร้อม Reverse Zone ที่ตรงกัน และผลตรวจของ <code class="inline-code">named-checkconf -z</code></li>
                    <li><strong>หลักฐานจาก client01</strong>: ถามชื่อได้, ถาม IP กลับเป็นชื่อได้, ชื่อที่ไม่มีได้ NXDOMAIN และ Zone Transfer ถูกปฏิเสธ</li>
                    <li><strong>รายงานเหตุเสีย</strong> 2 แบบจากขั้นตอนที่ 6 ระบุ status ที่เห็น สาเหตุ และวิธีแก้</li>
                    <li><strong>เปรียบเทียบเครื่องมือ</strong> ไม่เกิน 8 บรรทัด: BIND, Webmin และ Technitium ควรเลือกใช้ตัวใดกับบริษัทนี้ เพราะเหตุใด</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 10 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• Zone ทั้งสองทิศทางถูกต้องและตรงกัน (4 คะแนน)</li>
                    <li>• หลักฐานจาก client01 ครบ 4 กรณี (3 คะแนน)</li>
                    <li>• รายงานเหตุเสียอ้าง status และหลักฐานถูกต้อง (2 คะแนน)</li>
                    <li>• เปรียบเทียบเครื่องมือมีเหตุผลรองรับ (1 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="assets/js/practice-kit.js?v=<?php echo filemtime(__DIR__ . "/assets/js/practice-kit.js"); ?>"></script>
    <script src="assets/js/flow-player.js?v=<?php echo filemtime(__DIR__ . "/assets/js/flow-player.js"); ?>"></script>
    <script src="assets/js/dns-animation.js?v=<?php echo filemtime(__DIR__ . "/assets/js/dns-animation.js"); ?>"></script>
    <script src="assets/js/dns-practice.js?v=<?php echo filemtime(__DIR__ . "/assets/js/dns-practice.js"); ?>"></script>
</body>

</html>
