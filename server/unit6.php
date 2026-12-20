<?php
$base_dir = "../";
$active_nav = "server";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 6: DHCP Server</title>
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
            <h2>หน่วยที่ 6: DHCP Server</h2>
            <p>สัปดาห์ที่ 6 | เวลาเรียน 5 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>DORA สี่ขั้น</strong> Discover, Offer, Request, ACK ขาดขั้นใดบอกได้ว่าปัญหาอยู่ฝั่งใด</p>
                    <p><strong>Pool ต้องไม่ทับ IP คงที่</strong> แบ่งช่วงให้ชัดก่อนตั้งค่า</p>
                    <p><strong>แจกเฉพาะการ์ดที่ตั้งใจ</strong> แจกผิดวงทำให้ผู้อื่นใช้เครือข่ายไม่ได้</p>
                </div>
            </section>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายหน้าที่ของ DHCP และกระบวนการ DORA ได้<br>2. อธิบาย Subnet, Pool, Option และ Reservation ได้<br>3. อธิบายอายุ Lease และผลเมื่อแม่ข่ายหยุดทำงานได้<br>4. อธิบายอันตรายของแม่ข่าย DHCP แปลกปลอมได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. ติดตั้งและตั้งค่า Kea ให้แจก IP ในวงที่กำหนดได้<br>2. จอง IP ตาม MAC Address ได้<br>3. ดักและอ่านแพ็กเก็ต DHCP ด้วย tcpdump ได้<br>4. หาสาเหตุที่ลูกข่ายไม่ได้ IP จากหลักฐานบนแม่ข่ายได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. ทดลองเฉพาะในวงที่แยกไว้ ไม่รบกวนเครือข่ายผู้อื่น<br>2. วางแผนและบันทึกช่วง IP ก่อนตั้งค่า</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 6</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-6-1">เรื่องที่ 6.1: ทำไมต้องมี DHCP</a></li>
                    <li><a href="#topic-6-2">เรื่องที่ 6.2: กระบวนการ DORA</a></li>
                    <li><a href="#topic-6-3">เรื่องที่ 6.3: Subnet, Pool, Option และ Reservation</a></li>
                    <li><a href="#topic-6-4">เรื่องที่ 6.4: Lease: เช่า ไม่ใช่ให้ขาด</a></li>
                    <li><a href="#topic-6-5">เรื่องที่ 6.5: Kea DHCP</a></li>
                    <li><a href="#topic-6-6">เรื่องที่ 6.6: แม่ข่าย DHCP แปลกปลอม</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: แจก IP ให้ทั้งวง LAB (8 ขั้นตอน)</a></li>
                    <li><a href="#review">คำถามทบทวน</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>หน่วยนี้มี<strong>แบบฝึก 3 ชุด</strong>ในหน้าเว็บ: เรียงขั้นตอน DORA, วางแผนช่วง IP และอ่านหลักฐาน และมี<strong>ภาพเคลื่อนไหว DORA</strong> ในเรื่องที่ 6.2 ให้กดดูทีละขั้น <strong>ทายก่อน</strong>แล้วค่อยกดดูคำตอบ</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <h4 class="topic-title" id="topic-6-1">เรื่องที่ 6.1: ทำไมต้องมี DHCP</h4>
                <p>ถ้าตั้ง IP ด้วยมือทุกเครื่อง เครื่อง 40 เครื่องต้องตั้ง 40 ครั้ง พิมพ์ซ้ำกันเพียงหนึ่งคู่ก็ใช้งานไม่ได้ทั้งสองเครื่อง และเมื่อเปลี่ยน DNS ต้องเดินแก้ทุกเครื่อง <strong>DHCP (Dynamic Host Configuration Protocol)</strong> แจกค่าเหล่านี้ให้อัตโนมัติจากที่เดียว เครื่องแม่ข่ายรอรับที่พอร์ต <strong>67/udp</strong> ส่วนลูกข่ายใช้ <strong>68/udp</strong></p>
                <h4 class="topic-title" id="topic-6-2">เรื่องที่ 6.2: กระบวนการ DORA</h4>
                <p>ลูกข่ายที่เพิ่งเปิดเครื่องยังไม่มี IP และไม่รู้ว่าแม่ข่ายอยู่ที่ใด จึงต้อง<strong>ส่งถึงทุกเครื่องในวง (Broadcast)</strong>:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit6-dora.svg" alt="Discover จากลูกข่ายถึงทุกเครื่อง, Offer จาก server01 เสนอ 192.168.10.100, Request จากลูกข่าย และ ACK จาก server01" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 6.1:</strong> Discover, Offer, Request, Acknowledge
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>ภาพเคลื่อนไหวต่อไปนี้แสดงว่าแต่ละข้อความมีข้อมูลอะไร และแต่ละฝ่ายรู้อะไรเพิ่ม ค่า MAC และ IP เป็นตัวอย่างจากวง LAB ที่จะทำในปฏิบัติการ:</p>
                <div id="dora-animation"><p>ภาพเคลื่อนไหวนี้ต้องเปิด JavaScript</p></div>
                <p><strong>Offer และ ACK ไม่จำเป็นต้องเป็น Unicast เสมอ</strong> ลูกข่ายบางระบบขอให้ตอบแบบ Broadcast ด้วย Broadcast Flag เมื่อดูใน tcpdump จะเห็นปลายทางเป็น <code class="inline-code">255.255.255.255</code> แทน จากนั้นลองเรียงลำดับเอง:</p>
                <div id="dora-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <p>Broadcast ไม่ข้าม Router ดังนั้นแต่ละวงต้องมีแม่ข่าย DHCP ของตนเอง หรือให้ Router ส่งต่อด้วยความสามารถที่เรียกว่า <strong>DHCP Relay</strong></p>
                <h4 class="topic-title" id="topic-6-3">เรื่องที่ 6.3: Subnet, Pool, Option และ Reservation</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="20%">ส่วน</th><th width="46%">คืออะไร</th><th>ตัวอย่าง</th></tr>
                    <tr><td>Subnet (Scope)</td><td>วงที่ดูแล ต้องตรงกับวงของการ์ดที่รอรับ</td><td><code class="inline-code">192.168.10.0/24</code></td></tr>
                    <tr><td>Pool</td><td>ช่วงที่แจกให้เครื่องทั่วไป ต้อง<strong>ไม่ทับ</strong> IP คงที่</td><td><code class="inline-code">.100 - .199</code></td></tr>
                    <tr><td>Option</td><td>ค่าที่ส่งไปพร้อม IP</td><td>Gateway, DNS, ชื่อโดเมน</td></tr>
                    <tr><td>Reservation</td><td>จอง IP ให้เครื่องที่ระบุด้วย MAC Address</td><td>เครื่องพิมพ์ได้ <code class="inline-code">.50</code> เสมอ</td></tr>
                </table>
                <div id="pool-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <p>เครื่องแม่ข่ายควรตั้ง IP คงที่ในเครื่องเอง ส่วนเครื่องพิมพ์และกล้องใช้ Reservation สะดวกกว่า เพราะแก้ได้จากที่เดียว</p>
                <h4 class="topic-title" id="topic-6-4">เรื่องที่ 6.4: Lease: เช่า ไม่ใช่ให้ขาด</h4>
                <p>IP ที่ได้มีอายุ เรียกว่า <strong>Lease</strong> เมื่อผ่านไปครึ่งหนึ่งลูกข่ายจะขอต่ออายุเอง ผู้ใช้จึงไม่รู้สึกอะไร ถ้าแม่ข่ายหยุด ลูกข่ายยังใช้ IP เดิมได้จนหมดอายุ:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="32%">เวลา</th><th>ลูกข่ายทำอะไร</th></tr>
                    <tr><td>ครึ่งอายุ (T1)</td><td>ขอต่อกับแม่ข่ายเดิม</td></tr>
                    <tr><td>7 ใน 8 ของอายุ (T2)</td><td>ขอต่อกับแม่ข่ายใดก็ได้</td></tr>
                    <tr><td>หมดอายุ</td><td>เลิกใช้ IP แล้วเริ่ม DORA ใหม่</td></tr>
                </table>
                <p>ถ้าไม่มีใครตอบ Windows จะตั้งหมายเลข <code class="inline-code">169.254.x.x</code> ให้ตนเอง (APIPA) เห็นเลขนี้เมื่อใดแปลว่า<strong>ติดต่อ DHCP ไม่ได้</strong> ส่วน Ubuntu Server จะไม่มี IPv4 เลย</p>
                <h4 class="topic-title" id="topic-6-5">เรื่องที่ 6.5: Kea DHCP</h4>
                <p><strong>ISC DHCP</strong> (<code class="inline-code">isc-dhcp-server</code>) ใช้กันมานาน แต่ผู้พัฒนาหยุดดูแลตั้งแต่ปี 2022 และแนะนำให้ใช้ <strong>Kea</strong> แทน ยังมีทั้งสองตัวใน Ubuntu 26.04 บทเรียนนี้ใช้ Kea ไฟล์ตั้งค่าเป็น <strong>JSON</strong> มีกฎสำคัญสามข้อ: ชื่ออยู่ในเครื่องหมายคำพูดคู่, คั่นรายการด้วย <code class="inline-code">,</code>, วงเล็บ <code class="inline-code">{ }</code> และ <code class="inline-code">[ ]</code> ต้องครบคู่</p>
                <h4 class="topic-title" id="topic-6-6">เรื่องที่ 6.6: แม่ข่าย DHCP แปลกปลอม</h4>
                <p>ลูกข่ายรับข้อเสนอจากใครก็ได้ที่ตอบก่อน ถ้ามีผู้นำ Router มาเสียบ หรือเปิด DHCP ผิดการ์ด ทั้งห้องอาจได้ Gateway ผิดและใช้อินเทอร์เน็ตไม่ได้ เรียกว่า <strong>Rogue DHCP</strong> ผู้ไม่หวังดีใช้วิธีเดียวกันเพื่อดักข้อมูล บน Switch ที่จัดการได้ป้องกันด้วย <strong>DHCP Snooping</strong></p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit6-lab.svg" alt="server01 มี ens32 ต่อวง NAT ซึ่งห้ามแจก และ ens33 ต่อวง LAB ให้ Kea แจก client01 ได้ 192.168.10.50 เครื่องอื่นได้ .100 ถึง .199" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 6.2:</strong> Kea ต้องผูกกับการ์ด LAB เท่านั้น
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <div id="evidence-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน: แจก IP ให้ทั้งวง LAB</h3>
                <p>ใช้ <strong>server01</strong> จากหน่วยที่ 5 เป็นแม่ข่าย และสร้าง <strong>client01</strong> เป็นลูกข่าย ทั้งสองเครื่องใช้ต่อในหน่วยที่ 7–12 ผลลัพธ์มาจาก Ubuntu Server 26.04.1 และ Kea 3.0.3</p>
                <p><strong>ข้อห้าม:</strong> ทดลองเฉพาะในวง LAN Segment ชื่อ LAB ห้ามเปิด DHCP บนการ์ด NAT, Bridged หรือสายของห้องเรียน เพราะจะทำให้เครื่องผู้อื่นใช้เครือข่ายไม่ได้</p>
                <p>📦 ชุดไฟล์แล็บ: <a href="assets/lab/unit6-lab.tar.gz" download>unit6-lab.tar.gz</a> (2 KB) มีไฟล์ตั้งค่าตัวอย่างและสคริปต์สร้างปัญหา</p>
                <p class="read-more">📖 อ้างอิงแล็บ: <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=kea&amp;f=1" target="_blank" rel="noopener">Kea DHCP: Configure Server</a> และ <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=kea&amp;f=2" target="_blank" rel="noopener">Host Reservations</a> จาก server-world.info (ภาษาอังกฤษ)</p>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>สร้างเครื่องลูกข่าย client01 (35 นาที)</strong>
                        <p>ทำ Snapshot ของ server01 ชื่อ <code class="inline-code">06-before-unit6</code> แล้วปิดเครื่อง เลือก <strong>VM &gt; Manage &gt; Clone</strong> จาก Snapshot <strong><code class="inline-code">01-clean-install</code></strong> ของหน่วยที่ 1 เลือกแบบ <strong>Linked clone</strong> ซึ่งใช้พื้นที่น้อย ตั้งชื่อ client01 ลด RAM เหลือ 1 GB ได้ <strong>อย่าลบ Snapshot <code class="inline-code">01-clean-install</code></strong> เพราะ client01 ยังอ่านดิสก์จากจุดนั้น</p>
                        <p>เปิด client01 ตอนที่การ์ดใบแรกยังเป็น NAT แล้วเปลี่ยนค่าประจำเครื่องที่หน้าจอ VM:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01 (หน้าจอ VMware)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo hostnamectl set-hostname client01
sudo sed -i 's/server01/client01/' /etc/hosts
sudo rm -f /var/lib/dbus/machine-id
sudo truncate -s 0 /etc/machine-id
sudo rm /etc/ssh/ssh_host_*
sudo ssh-keygen -A
sudo netplan set ethernets.ens32=null
sudo netplan set ethernets.ens32.dhcp4=true
sudo poweroff</pre>
</div>
                        <p>เปิด <strong>VM &gt; Settings</strong> ของ client01: เปลี่ยนการ์ดใบแรกเป็น <strong>LAN Segment: LAB</strong> และลบการ์ดใบที่สอง จากนั้นจด MAC Address ที่ปุ่ม <strong>Advanced</strong> เปิดเครื่อง server01 ก่อน แล้วเปิด client01:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01 (หน้าจอ VMware)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ip -br address
ip link show ens32</pre>
</div>
                        <p>ต้อง<strong>ยังไม่มี IPv4</strong> มีเพียง <code class="inline-code">fe80::</code> และตอนเปิดเครื่องอาจช้าถึง 2 นาที เพราะรอ DHCP ที่ยังไม่มี นี่คืออาการของวงที่ไม่มีใครแจก IP</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>client01 ได้ IP <code class="inline-code">172.16.3.x</code></strong>: การ์ดยังเป็น NAT กลับไปเปลี่ยนใน Settings</li>
                                <li><strong>ชื่อการ์ดไม่ใช่ ens32</strong>: ใช้ชื่อที่เห็นใน <code class="inline-code">ip -br address</code> ทุกที่ที่บทเรียนเขียน ens32 บน client01</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>ติดตั้งและตั้งค่า Kea (45 นาที)</strong>
                        <p>ตรวจว่าการ์ดใดของ server01 เป็นวง LAB (มี <code class="inline-code">192.168.10.10</code>) ในตัวอย่างคือ ens33 แล้วติดตั้ง เก็บไฟล์เดิมไว้เป็นตัวอย่าง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ip -br address
sudo apt update
sudo apt install kea-dhcp4-server
sudo mv /etc/kea/kea-dhcp4.conf /etc/kea/kea-dhcp4.conf.org
sudo nano /etc/kea/kea-dhcp4.conf</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/kea/kea-dhcp4.conf</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>{
  "Dhcp4": {
    "interfaces-config": { "interfaces": [ "ens33" ] },
    "lease-database": { "type": "memfile", "name": "kea-leases4.csv" },
    "valid-lifetime": 600,
    "authoritative": true,
    "subnet4": [
      {
        "id": 1,
        "subnet": "192.168.10.0/24",
        "pools": [ { "pool": "192.168.10.100 - 192.168.10.199" } ],
        "option-data": [
          { "name": "routers", "data": "192.168.10.10" },
          { "name": "domain-name-servers", "data": "192.168.10.10" },
          { "name": "domain-name", "data": "vecskill.ovec" }
        ]
      }
    ],
    "loggers": [
      { "name": "kea-dhcp4", "severity": "INFO",
        "output-options": [ { "output": "stdout", "pattern": "%-5p %m\n" } ] }
    ]
  }
}</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="34%">บรรทัด</th><th>ความหมาย</th></tr>
                    <tr><td><code class="inline-code">interfaces</code></td><td>การ์ดที่รอรับ ระบุชื่อเสมอ ห้ามใช้ <code class="inline-code">*</code> เพราะจะแจกออกทาง NAT ด้วย</td></tr>
                    <tr><td><code class="inline-code">valid-lifetime</code></td><td>อายุ Lease เป็นวินาที ใช้ 600 เพื่อให้เห็นการต่ออายุในชั่วโมงเรียน งานจริงใช้หลายชั่วโมง</td></tr>
                    <tr><td><code class="inline-code">authoritative</code></td><td>ปฏิเสธทันทีเมื่อลูกข่ายขอ IP ของวงอื่น ลูกข่ายจึงขอใหม่ได้เร็ว</td></tr>
                    <tr><td><code class="inline-code">routers</code>, <code class="inline-code">domain-name-servers</code></td><td>Gateway และ DNS ที่ส่งให้ลูกข่าย (DNS จะติดตั้งในหน่วยที่ 7)</td></tr>
                    <tr><td><code class="inline-code">pattern</code></td><td>รูปแบบ Log แบบสั้น ไม่พิมพ์เวลาซ้ำกับ journal</td></tr>
                </table>
                        <p>ตรวจไวยากรณ์ก่อนเริ่มบริการ ต้องตรวจ<strong>ในนามของบัญชี <code class="inline-code">_kea</code></strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo -u _kea kea-dhcp4 -t /etc/kea/kea-dhcp4.conf
sudo systemctl restart kea-dhcp4-server
systemctl is-active kea-dhcp4-server
sudo ss -lnup | grep ':67 '</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้ (บรรทัดท้าย)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>active
UNCONN 0      0      192.168.10.10:67        0.0.0.0:*    users:(("kea-dhcp4",pid=1229,fd=12))</pre>
</div>
                        <p>การตรวจแสดง INFO และ WARN หลายบรรทัดเป็นเรื่องปกติ ให้ดูว่า<strong>ไม่มีคำว่า <code class="inline-code">Syntax check failed</code> หรือ ERROR</strong> และพอร์ต 67 ต้องอยู่ที่ <code class="inline-code">192.168.10.10</code> เท่านั้น ต่อไปเปิด UFW เฉพาะทางการ์ด LAB:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo ufw allow in on ens33 to any port 67 proto udp comment 'DHCP LAB'</pre>
</div>
                        <p>Kea อ่านแพ็กเก็ตจากการ์ดโดยตรงก่อนถึง UFW จึงแจก IP ได้แม้ไม่มีกฎนี้ แต่เขียนไว้เพื่อให้รายการกฎตรงกับบริการที่เปิดจริง <strong>และอย่าเข้าใจว่า UFW ป้องกันการแจกผิดการ์ดได้</strong> สิ่งที่ป้องกันคือบรรทัด <code class="inline-code">interfaces</code></p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">Unable to open file</code> ทั้งที่ใช้ sudo</strong>: ระบบ AppArmor จำกัดโปรแกรม Kea แม้รันเป็น root ต้องใช้ <code class="inline-code">sudo -u _kea</code> ตามตัวอย่าง</li>
                                <li><strong><code class="inline-code">syntax error, unexpected ..., expecting "," or }</code></strong>: ดูเลขบรรทัดในข้อความ แล้ว<strong>ดูบรรทัดก่อนหน้า</strong> มักขาด <code class="inline-code">,</code></li>
                                <li><strong>active แต่ไม่มีพอร์ต 67</strong>: ชื่อการ์ดผิดหรือการ์ดไม่มี IP ดู <code class="inline-code">sudo journalctl -u kea-dhcp4-server -n 20</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>ให้ client01 รับ IP (25 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01 (หน้าจอ VMware)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo networkctl reconfigure ens32
ip -br address
ip route
resolvectl status ens32
ping -c 2 192.168.10.10</pre>
</div>
                        <p>ต้องได้หมายเลขในช่วง <code class="inline-code">.100</code> ถึง <code class="inline-code">.199</code> มี default route ไปที่ <code class="inline-code">192.168.10.10</code> และ DNS เป็น <code class="inline-code">192.168.10.10</code> ดูฝั่งแม่ข่าย:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo cat /var/lib/kea/kea-leases4.csv
sudo journalctl -u kea-dhcp4-server --since -5min -o cat --no-pager | grep LEASE_ALLOC</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้ (ตัดบางช่อง)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>address,hwaddr,valid_lifetime,expire,subnet_id,hostname,state
192.168.10.100,00:0c:29:aa:bb:01,600,1797679672,1,client01,0

INFO  DHCP4_LEASE_ALLOC [hwtype=1 00:0c:29:aa:bb:01], ...: lease 192.168.10.100 has been allocated for 600 seconds</pre>
</div>
                        <p><code class="inline-code">state</code> 0 คือใช้งานอยู่ ไฟล์นี้เขียนต่อท้ายเรื่อย ๆ เครื่องเดียวกันจึงมีหลายบรรทัด ให้ดู<strong>บรรทัดล่างสุด</strong>ของหมายเลขนั้น และช่อง <code class="inline-code">expire</code> แปลงเป็นเวลาด้วย <code class="inline-code">date -d @1797679672</code></p>
                        <p>เข้า client01 ด้วย SSH จาก Windows ได้โดยกระโดดผ่าน server01 เพราะ Windows ไม่ได้อยู่ในวง LAB:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh -J server01 sysadmin@192.168.10.100</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>client01 ไม่ได้ IP</strong>: ตรวจว่าทั้งสองเครื่องใช้ LAN Segment <strong>ชื่อเดียวกัน</strong> แล้วดูว่า Log ของ Kea มีบรรทัดใหม่หรือไม่ ถ้าไม่มีเลยแปลว่าคำขอมาไม่ถึง</li>
                                <li><strong><code class="inline-code">ssh -J</code> ขึ้น <code class="inline-code">Permission denied (publickey)</code></strong>: ติดที่ server01 ให้ลอง <code class="inline-code">ssh server01</code> ก่อน ส่วน client01 ยังใช้รหัสผ่านได้เพราะมาจาก Snapshot ของหน่วยที่ 1</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>ดักดู DORA ด้วย tcpdump (35 นาที)</strong>
                        <p><strong>tcpdump</strong> แสดงแพ็กเก็ตที่ผ่านการ์ดจริง ใช้ตัดสินได้ว่าปัญหาอยู่ฝั่งลูกข่าย แม่ข่าย หรือระหว่างทาง เริ่มดักบน server01 ก่อน แล้วให้ client01 ขอใหม่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo tcpdump -i ens33 -n -v 'port 67 or port 68'</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo ip link set ens32 down
sudo ip link set ens32 up</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้บน server01 (คัดเฉพาะบรรทัดสำคัญ)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>0.0.0.0.68 &gt; 255.255.255.255.67: BOOTP/DHCP, Request from 00:0c:29:aa:bb:01
    DHCP-Message (53), length 1: Discover
192.168.10.10.67 &gt; 192.168.10.100.68: BOOTP/DHCP, Reply
    Your-IP 192.168.10.100
    DHCP-Message (53), length 1: Offer
    Default-Gateway (3), length 4: 192.168.10.10
    Domain-Name-Server (6), length 4: 192.168.10.10
0.0.0.0.68 &gt; 255.255.255.255.67: BOOTP/DHCP, Request from 00:0c:29:aa:bb:01
    DHCP-Message (53), length 1: Request
    Requested-IP (50), length 4: 192.168.10.100
    Server-ID (54), length 4: 192.168.10.10
192.168.10.10.67 &gt; 192.168.10.100.68: BOOTP/DHCP, Reply
    DHCP-Message (53), length 1: ACK
    Lease-Time (51), length 4: 600</pre>
</div>
                        <p>คำสั่งบน client01 ต้องพิมพ์ที่หน้าจอ VMware เพราะ SSH จะหลุด ถ้าเห็นเพียง Request กับ ACK แปลว่าลูกข่ายจำหมายเลขเดิมได้จึงข้ามสองขั้นแรก ให้ปิดและเปิด client01 ใหม่ หรือทำต่อในขั้นตอนที่ 5 ซึ่งจะเห็นครบ</p>
                        <p>ตอบจากผลของตนเอง: ใครส่งแต่ละข้อความ, MAC Address ของลูกข่าย, อายุ Lease และหมายเลขใดยืนยันว่าแม่ข่ายคือ server01 เทียบกับ<a href="#dora-animation">ภาพเคลื่อนไหวในเรื่องที่ 6.2</a></p>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> บันทึกเป็นไฟล์ด้วย <code class="inline-code">sudo tcpdump -i ens33 -n -w dhcp.pcap 'port 67 or port 68'</code> คัดลอกมา Windows ด้วย <code class="inline-code">scp</code> แล้วเปิดด้วย Wireshark กรองด้วยคำว่า <code class="inline-code">dhcp</code></div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ไม่มีแพ็กเก็ตเลย</strong>: ดักผิดการ์ด หรือสองเครื่องอยู่คนละ LAN Segment</li>
                                <li><strong>เห็น Discover ซ้ำ ๆ ไม่มี Offer</strong>: คำขอมาถึงแล้ว แต่ Kea ไม่ทำงานหรือตั้ง Subnet ผิด</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>จอง IP ให้ client01 (25 นาที)</strong>
                        <p>ใช้ MAC ของ client01 จาก <code class="inline-code">ip link show ens32</code> เพิ่ม <code class="inline-code">reservations</code> หลัง <code class="inline-code">option-data</code> ในวงเล็บของ Subnet เดียวกัน <strong>อย่าลืม <code class="inline-code">,</code> หลัง <code class="inline-code">]</code> ของ option-data</strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เพิ่มใน /etc/kea/kea-dhcp4.conf</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>        ],
        "reservations": [
          { "hw-address": "00:0c:29:aa:bb:50", "ip-address": "192.168.10.50", "hostname": "client01" }
        ]</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo -u _kea kea-dhcp4 -t /etc/kea/kea-dhcp4.conf
sudo systemctl restart kea-dhcp4-server</pre>
</div>
                        <p>เปิด tcpdump ค้างไว้ แล้วปิดเปิด client01 ใหม่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ip -br address</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>lo               UNKNOWN        127.0.0.1/8 ::1/128
ens32            UP             192.168.10.50/24 fe80::20c:29ff:feaa:bb50/64</pre>
</div>
                        <p><code class="inline-code">.50</code> อยู่นอก Pool โดยตั้งใจ ทำให้รู้ทันทีว่าหมายเลขต่ำกว่า 100 คือเครื่องที่กำหนดไว้ เพิ่มใน <code class="inline-code">config</code> ของ Windows เพื่อเข้าด้วย <code class="inline-code">ssh client01</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">C:\Users\ชื่อ\.ssh\config</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Host client01
    HostName 192.168.10.50
    User sysadmin
    ProxyJump server01</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ยังได้ IP จาก Pool</strong>: MAC ผิดหนึ่งตัวก็ไม่ตรง คัดลอกจาก Log ของ Kea ในวงเล็บ <code class="inline-code">[hwtype=1 ...]</code> จะแน่นอนที่สุด</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>ต่ออายุ ปล่อย และลูกข่าย Windows (20 นาที)</strong>
                        <p>ดูการต่ออายุด้วย Log ระหว่างที่ client01 ทำงานอยู่ Lease 600 วินาทีจะต่อทุกประมาณ 5 นาที หรือสั่งทันที:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo networkctl renew ens32
networkctl status ens32</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo journalctl -u kea-dhcp4-server -n 5 -o cat --no-pager</pre>
</div>
                        <p>ทดลองหยุด Kea ด้วย <code class="inline-code">sudo systemctl stop kea-dhcp4-server</code> แล้ว <code class="inline-code">ping</code> จาก client01 ไป server01 <strong>ยังใช้ได้</strong> เพราะ Lease ยังไม่หมด จากนั้นเริ่ม Kea ใหม่</p>
                        <p>ถ้ามี VM Windows ให้เปลี่ยนการ์ดเป็น LAN Segment LAB แล้วใช้คำสั่งนี้ใน VM นั้น:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Command Prompt (ใน VM Windows)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ipconfig /release
ipconfig /renew
ipconfig /all</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="48%">บรรทัดใน ipconfig /all</th><th>ตรวจอะไร</th></tr>
                    <tr><td><code class="inline-code">DHCP Server</code></td><td>ต้องเป็น 192.168.10.10</td></tr>
                    <tr><td><code class="inline-code">Lease Expires</code></td><td>ห่างจากเวลาที่ได้ 10 นาที</td></tr>
                    <tr><td><code class="inline-code">Autoconfiguration IPv4 Address 169.254.x.x</code></td><td>ไม่มีใครตอบ</td></tr>
                </table>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>แก้ปัญหา: client01 ไม่ได้ IP ที่จองไว้ (35 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ~
tar -xzf unit6-lab.tar.gz
cd unit6-lab
sudo bash break-dhcp.sh random</pre>
</div>
                        <p>ปิดเปิด client01 แล้วดูว่าไม่ได้ IP เลย หรือได้ IP ที่ไม่ใช่ <code class="inline-code">.50</code> จากนั้นไล่บน server01:</p>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>บริการทำงานไหม: <code class="inline-code">systemctl status kea-dhcp4-server</code></li>
                            <li>รอรับที่การ์ดใด: <code class="inline-code">sudo ss -lnup | grep ':67 '</code></li>
                            <li>คำขอมาถึงไหม และมีคำตอบไหม: <code class="inline-code">sudo tcpdump -i ens33 -n -v 'port 67 or port 68'</code></li>
                            <li>Kea คิดอย่างไร: <code class="inline-code">sudo journalctl -u kea-dhcp4-server -n 20 -o cat</code></li>
                            <li>เทียบไฟล์ตั้งค่ากับ <code class="inline-code">ip -br address</code> และ MAC จริงของ client01</li>
                        </ol>
                        <p>ทำให้ครบทั้งสี่แบบโดยใช้เลข <code class="inline-code">1</code> ถึง <code class="inline-code">4</code> แทน <code class="inline-code">random</code></p>
                        <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:10px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ดูเฉลยหลังแก้ได้แล้ว</summary>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>แบบที่ 1 JSON ผิด</strong>: บริการ failed และ Log ขึ้น <code class="inline-code">kea-dhcp4.conf:6.5-19: syntax error, unexpected authoritative</code> ขาด <code class="inline-code">,</code> ท้ายบรรทัดที่ 5</li>
                            <li><strong>แบบที่ 2 การ์ดผิด</strong>: <code class="inline-code">ss</code> แสดง <code class="inline-code">172.16.3.10:67</code> และ Log เงียบแม้ลูกข่ายขอ แก้ <code class="inline-code">interfaces</code> เป็น ens33 <strong>แบบนี้อันตรายที่สุดในงานจริง</strong></li>
                            <li><strong>แบบที่ 3 MAC ผิด</strong>: ได้ IP จาก Pool แทน <code class="inline-code">.50</code> เทียบ MAC ใน Log กับ <code class="inline-code">hw-address</code> จะเห็นว่าคู่สุดท้ายเป็น ff</li>
                            <li><strong>แบบที่ 4 Subnet ไม่ตรงวง</strong>: Log มี <code class="inline-code">DHCP4_QUERY_LABEL</code> แต่ไม่มี <code class="inline-code">LEASE_OFFER</code> ไฟล์เป็น <code class="inline-code">192.168.100.0/24</code> แต่การ์ดเป็น <code class="inline-code">192.168.10.10</code></li>
                        </ul>
                        </details>
                        <p>จบแล้วคืนค่าด้วย <code class="inline-code">sudo bash break-dhcp.sh restore</code></p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ทั้งสี่แบบลูกข่ายแสดงอาการคล้ายกัน</strong>: อย่าแก้ที่ลูกข่าย หลักฐานอยู่ที่แม่ข่ายและ tcpdump</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>ให้วง LAB ออกอินเทอร์เน็ตผ่าน server01 (20 นาที)</strong>
                        <p>client01 ได้ Gateway เป็น server01 แล้ว แต่ <code class="inline-code">ping 8.8.8.8</code> ยังไม่ได้ เพราะ server01 ยังไม่ส่งต่อข้อมูล ตั้งให้ทำหน้าที่ Router แบบ <strong>NAT</strong> สามส่วน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo cp /etc/ufw/before.rules /root/before.rules.bak
sudo nano /etc/ufw/sysctl.conf
sudo nano /etc/ufw/before.rules</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/ufw/sysctl.conf (เอา # ออก)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>net/ipv4/ip_forward=1</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/etc/ufw/before.rules (เพิ่มบนสุดของไฟล์)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>*nat
:POSTROUTING ACCEPT [0:0]
-A POSTROUTING -s 192.168.10.0/24 -o ens32 -j MASQUERADE
COMMIT</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo ufw route allow in on ens33 out on ens32
sudo ufw reload
sysctl net.ipv4.ip_forward</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ping -c 2 8.8.8.8</pre>
</div>
                        <p><code class="inline-code">ping archive.ubuntu.com</code> ยังไม่ได้ เพราะ DNS ที่แจกไปคือ server01 ซึ่งยังไม่มีบริการ DNS หน่วยที่ 7 จะทำให้ใช้ได้</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">ufw reload</code> ขึ้น error</strong>: <code class="inline-code">COMMIT</code> หายหรือวางในบล็อก <code class="inline-code">*filter</code> คืนไฟล์ด้วย <code class="inline-code">sudo cp /root/before.rules.bak /etc/ufw/before.rules</code> แล้วทำใหม่</li>
                            </ul>
                        </div>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=ufw&amp;f=2" target="_blank" rel="noopener">UFW: IP Masquerade จาก server-world.info</a> (ภาษาอังกฤษ)</p>
                        <p>ปิดทั้งสองเครื่อง ทำ Snapshot ของ server01 ชื่อ <code class="inline-code">06-dhcp</code> และเพิ่มใน <code class="inline-code">server01.md</code>: แผนช่วง IP ของวง LAB, รายการจอง, กฎ UFW และวิธีดู Lease</p>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไม Discover ต้องส่งถึงทุกเครื่องในวง</summary><p style="margin:8px 0 0;">ลูกข่ายยังไม่มี IP และไม่รู้ว่าแม่ข่าย DHCP อยู่ที่ใด จึงส่งไปที่ 255.255.255.255</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">server01 ใช้ 192.168.10.10 แต่ตั้ง Pool เป็น .1 ถึง .254 จะเกิดอะไร</summary><p style="margin:8px 0 0;">Kea อาจแจก .10 หรือหมายเลขคงที่อื่นให้ลูกข่าย ทำให้ IP ซ้ำและใช้งานไม่ได้ทั้งคู่</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">Kea หยุดทำงาน ผู้ใช้ที่เปิดเครื่องอยู่จะหลุดทันทีหรือไม่</summary><p style="margin:8px 0 0;">ไม่ ใช้ IP เดิมได้จนหมดอายุ Lease แต่เครื่องที่เพิ่งเปิดจะไม่ได้ IP</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">tcpdump เห็น Discover ซ้ำ ๆ แต่ไม่มี Offer สรุปอะไรได้</summary><p style="margin:8px 0 0;">เครือข่ายระหว่างสองเครื่องใช้ได้ ปัญหาอยู่ที่แม่ข่าย ให้ตรวจบริการ, การ์ดที่รอรับ และ Subnet</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">Windows ได้ 169.254.20.5 หมายความว่าอะไร</summary><p style="margin:8px 0 0;">ติดต่อแม่ข่าย DHCP ไม่ได้ จึงตั้งหมายเลขให้ตนเอง คุยได้เฉพาะเครื่องที่ใช้หมายเลขแบบเดียวกันในวง</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมห้ามตั้ง interfaces เป็น * บน server01</summary><p style="margin:8px 0 0;">จะแจก IP ออกทางการ์ด NAT ด้วย กลายเป็นแม่ข่าย DHCP แปลกปลอมในวงของผู้อื่น และ UFW กันไม่ได้</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 6: แผนแจก IP ของบริษัท</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานรายบุคคล ส่งก่อนเรียนสัปดาห์ที่ 7:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>แผนช่วง IP</strong> ของวง 192.168.10.0/24: ช่วงสำหรับแม่ข่าย, อุปกรณ์ที่จอง และ Pool พร้อมเหตุผลของขนาดและอายุ Lease สำหรับพนักงาน 60 คน</li>
                    <li><strong>ไฟล์ตั้งค่า Kea</strong> ตามแผน มีการจองอย่างน้อย 2 รายการ และผลตรวจไวยากรณ์</li>
                    <li><strong>หลักฐาน DORA</strong> จาก tcpdump ครบสี่ข้อความ พร้อมคำอธิบายข้อความละหนึ่งบรรทัด</li>
                    <li><strong>รายงานเหตุเสีย</strong> 2 แบบจากขั้นตอนที่ 7 ไม่เกินแบบละ 5 บรรทัด: หลักฐานที่ชี้สาเหตุ และวิธีแก้</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 10 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• แผนช่วง IP ไม่ทับกันและมีเหตุผลเรื่องขนาดกับอายุ Lease (3 คะแนน)</li>
                    <li>• ไฟล์ตั้งค่าใช้งานได้และตรงกับแผน (3 คะแนน)</li>
                    <li>• หลักฐาน DORA ครบและอธิบายถูกต้อง (2 คะแนน)</li>
                    <li>• รายงานเหตุเสียอ้างหลักฐานที่ถูกต้อง (2 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="assets/js/practice-kit.js?v=<?php echo filemtime(__DIR__ . "/assets/js/practice-kit.js"); ?>"></script>
    <script src="assets/js/flow-player.js?v=<?php echo filemtime(__DIR__ . "/assets/js/flow-player.js"); ?>"></script>
    <script src="assets/js/dora-animation.js?v=<?php echo filemtime(__DIR__ . "/assets/js/dora-animation.js"); ?>"></script>
    <script src="assets/js/dhcp-practice.js?v=<?php echo filemtime(__DIR__ . "/assets/js/dhcp-practice.js"); ?>"></script>
</body>

</html>
