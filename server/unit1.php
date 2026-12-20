<?php
$base_dir = "../";
$active_nav = "server";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 1: ระบบปฏิบัติการเครื่องแม่ข่ายและการติดตั้ง</title>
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
            <h2>หน่วยที่ 1: ระบบปฏิบัติการเครื่องแม่ข่ายและการติดตั้ง</h2>
            <p>สัปดาห์ที่ 1 | เวลาเรียน 5 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>เครื่องแม่ข่ายคือบทบาท</strong> ไม่ใช่รูปร่างของเครื่อง เครื่องใดเปิดบริการรอคำขอจากเครื่องอื่น เครื่องนั้นทำหน้าที่แม่ข่าย</p>
                    <p><strong>เลือกรุ่น LTS สำหรับงานจริง</strong> เพราะได้รับการแก้ไขช่องโหว่ยาวหลายปี โดยไม่ต้องเปลี่ยนรุ่นบ่อย</p>
                    <p><strong>ติดตั้งเสร็จยังไม่ใช่งานเสร็จ</strong> ต้องตรวจ อัปเดต บันทึกค่า และมีทางย้อนกลับ ก่อนเริ่มลงบริการใด ๆ</p>
                </div>
            </section>

            <div class="link-course-box">
                🧭 <strong>วิชานี้เรียนอย่างไร</strong>
                <p style="margin: 8px 0 0;">ตลอดเทอมจะสร้างระบบเครื่องแม่ข่ายของบริษัทจำลองบน <strong>Ubuntu Server 26.04 LTS</strong> เพิ่มบริการสัปดาห์ละเรื่อง แต่ละบริการติดตั้งจากแพ็กเกจมาตรฐานของ Ubuntu ก่อน แล้วจึงแนะนำเครื่องมือแบบ GUI เป็นความรู้เสริม แล็บอ้างอิงจาก <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=download" target="_blank" rel="noopener">server-world.info</a> เครื่องที่ติดตั้งวันนี้ใช้ต่อทุกหน่วย จึงต้องเก็บไว้ให้ดี</p>
            </div>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายบทบาทของเครื่องแม่ข่ายและความต่างจากเครื่องลูกข่ายได้<br>2. อธิบายหน้าที่ของ NOS และเหตุผลที่เลือกรุ่น LTS ได้<br>3. เปรียบเทียบ Hypervisor แบบที่ 1 กับแบบที่ 2 ได้<br>4. เลือกเครือข่ายแบบ NAT, Bridged หรือ LAN Segment ให้ตรงกับงานได้<br>5. บอกความต่างของ Snapshot, Clone และ Backup ได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. ตรวจไฟล์ ISO ด้วย SHA256 ก่อนใช้งานได้<br>2. สร้าง VM และติดตั้ง Ubuntu Server 26.04 LTS ได้<br>3. ตรวจเครื่องหลังติดตั้ง อัปเดต และขยายพื้นที่ดิสก์ได้<br>4. ทำ Snapshot, ย้อนกลับ และแก้ปัญหาที่เตรียมไว้ได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. อ่านข้อความบนหน้าจอให้ครบก่อนยืนยัน โดยเฉพาะขั้นที่ลบข้อมูล<br>2. บันทึกค่าของเครื่องให้ผู้อื่นดูแลต่อได้</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 1</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-1-1">เรื่องที่ 1.1: เครื่องแม่ข่ายคือบทบาท</a></li>
                    <li><a href="#topic-1-2">เรื่องที่ 1.2: ระบบปฏิบัติการเครื่องแม่ข่าย (NOS)</a></li>
                    <li><a href="#topic-1-3">เรื่องที่ 1.3: Ubuntu Server และรุ่น LTS</a></li>
                    <li><a href="#topic-1-4">เรื่องที่ 1.4: เครื่องเสมือนและ Hypervisor</a></li>
                    <li><a href="#topic-1-5">เรื่องที่ 1.5: เครือข่ายของ VM</a></li>
                    <li><a href="#topic-1-6">เรื่องที่ 1.6: Snapshot, Clone และ Backup</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: ติดตั้งเครื่องแม่ข่ายเครื่องแรก (8 ขั้นตอน)</a></li>
                    <li><a href="#review">คำถามทบทวน</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>หน่วยนี้มี<strong>แบบฝึก 3 ชุด</strong>ในหน้าเว็บ: เลือกเครือข่ายของ VM, เลือก Snapshot/Clone/Backup และจัดสรร RAM <strong>ทายก่อน</strong>แล้วค่อยกดดูคำตอบ</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <h4 class="topic-title" id="topic-1-1">เรื่องที่ 1.1: เครื่องแม่ข่ายคือบทบาท</h4>
                <p>เมื่อเปิดเว็บของวิทยาลัย โทรศัพท์ส่ง<strong>คำขอ (Request)</strong> ไปยังเครื่องหนึ่ง เครื่องนั้นส่ง<strong>คำตอบ (Response)</strong> กลับมา ฝ่ายที่ขอเรียกว่า<strong>ลูกข่าย (Client)</strong> ฝ่ายที่เปิดบริการรอเรียกว่า<strong>แม่ข่าย (Server)</strong> โน้ตบุ๊กเก่าที่เปิดเว็บให้คนอื่นใช้ก็เป็นแม่ข่าย ส่วนเครื่องราคาแพงที่ไม่ได้เปิดบริการใดเลยยังไม่ใช่</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit1-client-server.svg" alt="คอมพิวเตอร์และโทรศัพท์ส่งคำขอไปที่ server01 ซึ่งเปิดบริการ Web, DNS และ DHCP แล้วได้คำตอบกลับ ขณะเดียวกัน server01 ส่งคำขอไปอ่านข้อมูลจากเครื่องฐานข้อมูล" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 1.1:</strong> แม่ข่ายและลูกข่ายเป็นบทบาทในการคุยกันแต่ละครั้ง
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>เครื่องเดียวเปิดได้หลายบริการ ลูกข่ายแยกบริการด้วย<strong>หมายเลขพอร์ต (Port)</strong> บริการที่จะสร้างในวิชานี้:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="20%">บริการ</th><th width="42%">หน้าที่</th><th>พอร์ตมาตรฐาน</th><th>หน่วย</th></tr>
                    <tr><td>DHCP</td><td>แจกหมายเลข IP ให้เครื่องลูก</td><td>67/UDP</td><td>6</td></tr>
                    <tr><td>DNS</td><td>แปลงชื่อเป็นหมายเลข IP</td><td>53/UDP, TCP</td><td>7</td></tr>
                    <tr><td>Web</td><td>ส่งหน้าเว็บ ทั้งแบบธรรมดาและเข้ารหัส</td><td>80, 443/TCP</td><td>8</td></tr>
                    <tr><td>Database</td><td>เก็บและค้นข้อมูล</td><td>3306, 5432/TCP</td><td>9</td></tr>
                    <tr><td>File sharing</td><td>แชร์ไฟล์ให้ Windows และ Linux</td><td>445, 2049/TCP</td><td>10</td></tr>
                    <tr><td>Proxy และ AAA</td><td>ตัวกลางเข้าเว็บ และตรวจสอบตัวตน</td><td>3128/TCP, 1812/UDP</td><td>11</td></tr>
                    <tr><td>Container และ IoT</td><td>รันโปรแกรมแบบแยกส่วน และรับค่าเซนเซอร์</td><td>1883, 1880/TCP</td><td>12</td></tr>
                </table>
                <p>ผู้ดูแลระบบ (System Administrator) รับผิดชอบให้บริการเหล่านี้<strong>ใช้ได้ ปลอดภัย และกู้คืนได้</strong> งานส่วนใหญ่จึงเป็นการตรวจ บันทึก อัปเดต สำรองข้อมูล และหาสาเหตุเมื่อผู้ใช้แจ้งปัญหา ไม่ใช่การติดตั้งเพียงอย่างเดียว</p>
                <h4 class="topic-title" id="topic-1-2">เรื่องที่ 1.2: ระบบปฏิบัติการเครื่องแม่ข่าย (NOS)</h4>
                <p><strong>Network Operating System (NOS)</strong> คือระบบปฏิบัติการที่ออกแบบให้บริการผู้ใช้หลายคนผ่านเครือข่ายตลอดเวลา แกนกลางเหมือนระบบปฏิบัติการบนเครื่องส่วนตัว แต่ค่าเริ่มต้นและวิธีใช้ต่างกัน:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="18%"></th><th width="34%">เครื่องส่วนตัว</th><th>เครื่องแม่ข่าย</th></tr>
                    <tr><td>การใช้งาน</td><td>คนนั่งหน้าเครื่องหนึ่งคน</td><td>หลายคนพร้อมกันผ่านเครือข่าย</td></tr>
                    <tr><td>หน้าจอ</td><td>มีเดสก์ท็อป</td><td>ใช้บรรทัดคำสั่ง ใช้ RAM น้อย และมีส่วนที่ถูกโจมตีน้อยกว่า</td></tr>
                    <tr><td>เวลาทำงาน</td><td>เปิดเมื่อใช้ ปิดเมื่อเลิก</td><td>เปิดตลอด 24 ชั่วโมง บริการเริ่มเองเมื่อเปิดเครื่อง</td></tr>
                    <tr><td>การดูแล</td><td>ทำที่หน้าเครื่อง</td><td>ควบคุมจากระยะไกลผ่าน SSH</td></tr>
                    <tr><td>การอัปเดต</td><td>เมื่อสะดวก</td><td>วางแผนเวลา และมีทางย้อนกลับ</td></tr>
                </table>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="20%">ตระกูล</th><th width="40%">ตัวอย่าง</th><th>งานที่พบบ่อย</th></tr>
                    <tr><td>Linux</td><td>Ubuntu Server, Debian, Red Hat Enterprise Linux</td><td>เว็บ ฐานข้อมูล Container และ Cloud</td></tr>
                    <tr><td>Windows Server</td><td>Windows Server 2025</td><td>องค์กรที่ใช้ Active Directory และโปรแกรมของ Microsoft</td></tr>
                    <tr><td>Unix</td><td>FreeBSD</td><td>อุปกรณ์เครือข่ายและเครื่องเก็บข้อมูล</td></tr>
                </table>
                <p><strong>Linux</strong> ในความหมายแคบคือ Kernel ซึ่งคุมฮาร์ดแวร์และแบ่ง CPU กับ RAM ให้โปรแกรม ส่วน <strong>Distribution</strong> คือชุดที่รวม Kernel เครื่องมือ ตัวติดตั้ง และคลังแพ็กเกจไว้ด้วยกัน Ubuntu เป็น Distribution หนึ่งที่พัฒนาต่อจาก Debian</p>
                <h4 class="topic-title" id="topic-1-3">เรื่องที่ 1.3: Ubuntu Server และรุ่น LTS</h4>
                <p>เลขรุ่นของ Ubuntu คือปีและเดือนที่ออก <code class="inline-code">26.04</code> หมายถึงเมษายน 2026 รุ่นที่ออกเดือนเมษายนของปีคู่เป็น <strong>LTS (Long Term Support)</strong> รุ่นอื่นได้รับการดูแลเพียง 9 เดือน เครื่องที่มีผู้ใช้จริงจึงควรใช้ LTS</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="32%">Ubuntu 26.04 LTS</th><th>ข้อมูล</th></tr>
                    <tr><td>ชื่อเล่น</td><td>Resolute Raccoon</td></tr>
                    <tr><td>วันที่ออก</td><td>23 เมษายน 2026</td></tr>
                    <tr><td>อัปเดตความปลอดภัยมาตรฐาน</td><td>5 ปี ถึงเมษายน 2031</td></tr>
                    <tr><td>Ubuntu Pro</td><td>ขยายเป็น 10 ปี ใช้ฟรีสำหรับบุคคลได้ 5 เครื่อง</td></tr>
                    <tr><td>ชุดที่ใช้ในบทเรียน</td><td>26.04.1 เลขท้ายคือชุดรวมการแก้ไข ตัวระบบยังเป็นรุ่น 26.04</td></tr>
                </table>
                <p>บทเรียนในอินเทอร์เน็ตส่วนใหญ่ยังเขียนสำหรับรุ่นเก่า สิ่งที่ต่างใน 26.04 และจะพบในวิชานี้:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="24%">เรื่อง</th><th>สิ่งที่เปลี่ยน</th></tr>
                    <tr><td><code class="inline-code">sudo</code></td><td>ใช้ sudo-rs ที่เขียนด้วยภาษา Rust คำสั่งที่ใช้ประจำเหมือนเดิม</td></tr>
                    <tr><td><code class="inline-code">ls</code>, <code class="inline-code">cat</code>, <code class="inline-code">sort</code></td><td>มาจากชุด rust-coreutils ข้อความแจ้งข้อผิดพลาดบางอย่างอาจต่างจากตัวอย่างเก่า</td></tr>
                    <tr><td>ตั้งเวลา</td><td>ใช้ Chrony เป็นค่าเริ่มต้น แทน systemd-timesyncd</td></tr>
                    <tr><td><code class="inline-code">docker-compose</code></td><td>ไม่มีให้ติดตั้ง ใช้ <code class="inline-code">docker compose</code> แทน (หน่วยที่ 12)</td></tr>
                </table>
                <p>ก่อนทำตามบทความใด ให้ดูก่อนว่าเขียนสำหรับรุ่นใด ถ้าไม่บอกรุ่น ให้ระวังไว้</p>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://documentation.ubuntu.com/release-notes/26.04/" target="_blank" rel="noopener">Ubuntu 26.04 LTS release notes</a> (ภาษาอังกฤษ)</p>
                <h4 class="topic-title" id="topic-1-4">เรื่องที่ 1.4: เครื่องเสมือนและ Hypervisor</h4>
                <p><strong>เครื่องเสมือน (Virtual Machine: VM)</strong> คือคอมพิวเตอร์ที่สร้างด้วยซอฟต์แวร์ มี CPU, RAM, ดิสก์ และการ์ดเครือข่ายของตนเอง โปรแกรมที่สร้างและแบ่งทรัพยากรให้ VM เรียกว่า <strong>Hypervisor</strong> มี 2 แบบ:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit1-hypervisor.svg" alt="แบบที่ 2 มีฮาร์ดแวร์ Windows 11 โปรแกรม VMware Workstation หรือ VirtualBox แล้วจึงเป็น VM ส่วนแบบที่ 1 มีฮาร์ดแวร์ Proxmox VE หรือ ESXi แล้วเป็น VM ทันที" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 1.2:</strong> แบบที่ 2 ทำงานบนระบบปฏิบัติการของเครื่อง แบบที่ 1 ทำงานบนฮาร์ดแวร์โดยตรง
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>วิชานี้ใช้ <strong>VMware Workstation Pro 26H1</strong> เป็นหลัก ใช้ได้ฟรีทั้งงานส่วนตัว การศึกษา และธุรกิจ และรองรับ Ubuntu 26.04 โปรแกรมจำลองตัวอื่นหรือเครื่องจริงก็ใช้ได้ เพราะเมื่อเข้าไปใน Ubuntu แล้วคำสั่งเหมือนกันทั้งหมด:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="18%">งาน</th><th width="20%">VMware Workstation</th><th width="20%">VirtualBox</th><th width="22%">Proxmox VE</th><th>เครื่องจริง</th></tr>
                    <tr><td>วงออกอินเทอร์เน็ต</td><td>NAT</td><td>NAT</td><td>Bridge <code class="inline-code">vmbr0</code></td><td>สาย LAN ใบที่ 1</td></tr>
                    <tr><td>วงภายใน LAB</td><td>LAN Segment</td><td>Internal Network</td><td>Bridge ที่ไม่ผูกกับการ์ดจริง</td><td>Switch แยกหรือ VLAN</td></tr>
                    <tr><td>จดสภาพก่อนแก้</td><td>Snapshot</td><td>Snapshot</td><td>Snapshot</td><td>ไม่มี ต้องสำรองข้อมูล</td></tr>
                    <tr><td>ติดตั้งจาก</td><td>ไฟล์ ISO</td><td>ไฟล์ ISO</td><td>อัปโหลด ISO เข้า Storage</td><td>USB ที่เขียนจาก ISO</td></tr>
                </table>
                <p>RAM เป็นทรัพยากรที่หมดก่อนเสมอ ก่อนสร้าง VM ให้เหลือไว้สำหรับเครื่องหลักอย่างน้อย 4 GB:</p>
                <div id="ram-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> เลือกเครื่อง 8 GB แล้วเปิด Server 1 เครื่องกับ Windows 1 เครื่อง ผลเป็นอย่างไร ถ้าเครื่องในห้องมีเท่านี้ ควรวางแผนการเปิด VM อย่างไร</div>
                <h4 class="topic-title" id="topic-1-5">เรื่องที่ 1.5: เครือข่ายของ VM</h4>
                <p>การ์ดเครือข่ายของ VM ต่อได้หลายแบบ เลือกผิดแล้วผลที่เห็นบ่อยคือ VM ออกอินเทอร์เน็ตไม่ได้ หรือไปรบกวนเครือข่ายจริง:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="21%">แบบ</th><th width="15%">ออกอินเทอร์เน็ต</th><th width="28%">เครื่องอื่นในวิทยาลัย</th><th>ใช้เมื่อ</th></tr>
                    <tr><td>NAT (VMnet8)</td><td>ได้</td><td>ไม่เห็น</td><td>ดาวน์โหลดแพ็กเกจ และให้เครื่องหลักเข้าถึง VM</td></tr>
                    <tr><td>Bridged (VMnet0)</td><td>ได้</td><td>เห็น เหมือนเป็นเครื่องจริงอีกเครื่อง</td><td>เปิดบริการให้เครื่องอื่นในวง LAN ใช้</td></tr>
                    <tr><td>Host-only (VMnet1)</td><td>ไม่ได้</td><td>ไม่เห็น</td><td>คุยกันเฉพาะเครื่องหลักกับ VM</td></tr>
                    <tr><td>LAN Segment</td><td>ไม่ได้</td><td>ไม่เห็น แม้แต่เครื่องหลัก</td><td>วงปิดระหว่าง VM เช่น ทดลอง DHCP</td></tr>
                </table>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit1-network.svg" alt="server01 มีการ์ดสองใบ ใบแรกต่อ NAT ออกอินเทอร์เน็ตผ่านเครื่องหลัก ใบที่สองต่อ LAN Segment ชื่อ LAB วง 192.168.10.0/24 โดเมน vecskill.ovec ซึ่งจะมี client01 เข้ามาในหน่วยที่ 6" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 1.3:</strong> server01 มีการ์ดเครือข่ายสองใบ
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p><strong>ห้ามใช้ Bridged ทดลอง DHCP Server</strong> เพราะเครื่องของเราจะแจก IP ผิด ๆ ให้เครื่องอื่นในวิทยาลัย จนผู้อื่นใช้อินเทอร์เน็ตไม่ได้ วิชานี้จึงแยกวงภายในไว้ตั้งแต่สัปดาห์แรก</p>
                <div id="net-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <div style="border:1px solid #a5b4fc; border-left:5px solid #4338ca; border-radius:6px; background:#eef2ff; padding:12px 16px; margin:16px 0;">
                <p style="margin:0 0 6px;"><strong>🌐 Private กับ Public IP: VM ของเราใช้แบบใด</strong></p>
                <p>ทุกแบบในตารางให้ <strong>Private IP</strong> แก่ VM ซึ่งใช้ได้เฉพาะในวงของตนเอง แบบ NAT ได้ IP จาก VMware (เช่น 172.16.3.x) แบบ Bridged ได้จาก Router ของวิทยาลัย คำว่า “เครื่องอื่นเห็น” จึงหมายถึงเครื่อง<strong>ในวง LAN เดียวกัน</strong> ไม่ใช่ทั้งอินเทอร์เน็ต ออกอินเทอร์เน็ตได้เพราะ Router แปลงเป็น Public IP ให้ขาออก</p>
                <p style="margin:6px 0 0; font-size:0.9rem;">ทบทวน: <a href="unit4.php#topic-4-7">เรื่องที่ 4.7 Private IP กับ Public IP</a></p>
                </div>
                <h4 class="topic-title" id="topic-1-6">เรื่องที่ 1.6: Snapshot, Clone และ Backup</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="14%">วิธี</th><th width="34%">คืออะไร</th><th width="18%">ใช้เมื่อ</th><th>ข้อควรระวัง</th></tr>
                    <tr><td>Snapshot</td><td>จดสภาพของ VM ณ เวลาหนึ่ง ทั้งดิสก์ การตั้งค่า และ RAM ถ้าเปิดอยู่</td><td>ก่อนแก้ค่าที่เสี่ยง</td><td>อยู่ในโฟลเดอร์เดียวกับ VM ดิสก์เสียก็หายด้วย</td></tr>
                    <tr><td>Full clone</td><td>สร้าง VM ใหม่ที่แยกขาดจากต้นแบบ</td><td>ต้องการเครื่องเพิ่ม</td><td>ชื่อเครื่อง machine-id และกุญแจ SSH ซ้ำกับต้นแบบ</td></tr>
                    <tr><td>Linked clone</td><td>สร้าง VM ใหม่ที่อ่านดิสก์ร่วมกับต้นแบบ</td><td>ประหยัดพื้นที่</td><td>ลบหรือย้ายต้นแบบแล้ว Clone เปิดไม่ได้</td></tr>
                    <tr><td>Backup</td><td>สำเนาที่เก็บไว้อีกที่หนึ่ง</td><td>กันข้อมูลหาย</td><td>ต้องทดลองกู้คืนจริง</td></tr>
                </table>
                <p><strong>Snapshot ไม่ใช่ Backup</strong> และไม่ควรเก็บไว้นานหรือหลายชั้น เพราะไฟล์จะโตขึ้นเรื่อย ๆ ทุกครั้งที่ VM เขียนดิสก์ ตั้งชื่อให้รู้ว่าทำก่อนงานใด และลบเมื่อแน่ใจแล้ว</p>
                <div id="snapshot-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน: ติดตั้งเครื่องแม่ข่ายเครื่องแรก</h3>
                <p>เมื่อจบ 8 ขั้นตอน จะได้ <strong>server01</strong> ที่อัปเดตแล้ว เข้าจาก Windows ได้ มีจุดย้อนกลับ และมีบันทึกประจำเครื่อง ผลลัพธ์ในบทเรียนมาจากการติดตั้ง Ubuntu Server 26.04.1 บน VMware Workstation หมายเลข IP และชื่อการ์ดของแต่ละคนจะต่างจากนี้:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="28%">รายการ</th><th>ค่าที่ใช้</th></tr>
                    <tr><td>ชื่อเครื่อง</td><td><code class="inline-code">server01</code></td></tr>
                    <tr><td>ผู้ใช้</td><td><code class="inline-code">sysadmin</code> รหัสผ่านตั้งเอง ไม่ซ้ำกับบัญชีอื่น</td></tr>
                    <tr><td>CPU / RAM / ดิสก์</td><td>2 vCPU / 2 GB / 25 GB</td></tr>
                    <tr><td>การ์ดใบที่ 1</td><td>NAT ได้ IP อัตโนมัติ</td></tr>
                    <tr><td>การ์ดใบที่ 2</td><td>LAN Segment ชื่อ <code class="inline-code">LAB</code> ยังไม่ตั้ง IP (หน่วยที่ 4)</td></tr>
                </table>
                <p class="read-more">📖 อ้างอิงแล็บ: <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&p=download" target="_blank" rel="noopener">Download Ubuntu 26.04</a> และ <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&p=install" target="_blank" rel="noopener">Install Ubuntu 26.04</a> จาก server-world.info (ภาษาอังกฤษ)</p>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>เตรียมโปรแกรมและตรวจไฟล์ ISO (25 นาที)</strong>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>VMware Workstation Pro</strong>: ดาวน์โหลดจาก Broadcom Support Portal ซึ่งต้องลงชื่อเข้าใช้ ถ้าห้องเรียนติดตั้งไว้แล้วให้ข้ามข้อนี้</li>
                            <li><strong>ไฟล์ <code class="inline-code">ubuntu-26.04.1-live-server-amd64.iso</code></strong> ขนาดประมาณ 2.7 GB: จาก <code class="inline-code">https://releases.ubuntu.com/26.04/</code> หรือสำเนาที่ครูเตรียมไว้</li>
                        </ol>
                        <p>ไฟล์ที่โหลดไม่ครบหรือถูกแก้ไขจะทำให้ติดตั้งล้มเหลว หรือได้ระบบที่ไม่ปลอดภัย ให้คำนวณค่า SHA256 ในโฟลเดอร์ที่เก็บไฟล์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Get-FileHash .\ubuntu-26.04.1-live-server-amd64.iso -Algorithm SHA256 | Format-List</pre>
</div>
                        <p>เทียบกับบรรทัดของไฟล์นี้ใน <code class="inline-code">https://releases.ubuntu.com/26.04/SHA256SUMS</code> <strong>ต้องตรงกันทุกตัวอักษร</strong> (ตัวพิมพ์ใหญ่หรือเล็กไม่สำคัญ):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ค่าของ 26.04.1</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cc8a95cde20f6ced61a322420de00f10cc3c90ced545daa46cb9c1a117f1d927</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ค่าไม่ตรง</strong>: อย่าติดตั้ง ลบไฟล์แล้วดาวน์โหลดใหม่ ถ้าเว็บออกชุดใหม่กว่า 26.04.1 ให้เทียบกับค่าของไฟล์ชื่อนั้น</li>
                                <li><strong>ดาวน์โหลดไฟล์ผิด</strong>: ชื่อไฟล์ต้องมีคำว่า <code class="inline-code">live-server</code> ไฟล์ที่มีคำว่า <code class="inline-code">desktop</code> คือรุ่นที่มีหน้าจอกราฟิก</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>สร้าง VM ชื่อ server01 ใน VMware (25 นาที)</strong>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>เลือก <strong>File &gt; New Virtual Machine</strong> แล้วเลือก <strong>Typical</strong></li>
                            <li>หน้าเลือกแหล่งติดตั้ง ให้เลือกข้อที่<strong>ติดตั้งระบบปฏิบัติการภายหลัง</strong> ไม่ใช่เลือก ISO ตรงนี้ เพราะ VMware อาจใช้ Easy Install ตอบคำถามแทน แล้วเราจะไม่ได้เห็นขั้นตอนจริง</li>
                            <li>เลือก <strong>Linux</strong> รุ่น <strong>Ubuntu 64-bit</strong> ตั้งชื่อ <code class="inline-code">server01</code> เก็บในไดรฟ์ที่ว่างอย่างน้อย 30 GB</li>
                            <li>ดิสก์ <strong>25 GB</strong> ไฟล์จริงจะโตตามที่ใช้ หลังติดตั้งใช้ประมาณ 6–7 GB</li>
                            <li>กด <strong>Customize Hardware</strong> ตั้ง Memory <strong>2048 MB</strong> และ Processors <strong>2</strong></li>
                            <li><strong>New CD/DVD</strong>: เลือก Use ISO image file แล้วเลือกไฟล์จากขั้นตอนที่ 1</li>
                            <li><strong>Network Adapter</strong> ใบเดิม: เลือก <strong>NAT</strong></li>
                            <li>กด <strong>Add &gt; Network Adapter</strong> เพิ่มใบที่ 2 กด <strong>LAN Segments &gt; Add</strong> ตั้งชื่อ <code class="inline-code">LAB</code> แล้วเลือก LAN segment เป็น <code class="inline-code">LAB</code></li>
                        </ol>
                        <p>ก่อนเปิดเครื่อง เปิด <strong>VM &gt; Settings</strong> ตรวจว่ามีการ์ดสองใบ: ใบแรก NAT ใบที่สอง LAN Segment และ CD/DVD ชี้ไปที่ไฟล์ ISO</p>
                        <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:10px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ใช้ VirtualBox, Proxmox VE หรือเครื่องจริง</summary>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>VirtualBox</strong>: สร้าง VM แบบ Ubuntu (64-bit) และเลือกข้ามการติดตั้งอัตโนมัติ (Skip Unattended Installation) Adapter 1 เป็น NAT, Adapter 2 เป็น Internal Network ชื่อ <code class="inline-code">LAB</code> วง NAT ของ VirtualBox ไม่ให้ Windows เข้าหา VM โดยตรง ในขั้นตอนที่ 6 ต้องตั้ง Port Forwarding จาก <code class="inline-code">127.0.0.1:2222</code> ไปพอร์ต 22 แล้วใช้ <code class="inline-code">ssh -p 2222 sysadmin@127.0.0.1</code></li>
                            <li><strong>Proxmox VE</strong>: อัปโหลด ISO ที่ local &gt; ISO Images สร้าง VM ใส่ net0 เป็น <code class="inline-code">vmbr0</code> และ net1 เป็น Bridge ที่ไม่ได้ผูกกับการ์ดจริง ตั้งชื่อ VM ให้มีชื่อผู้เรียน</li>
                            <li><strong>เครื่องจริง</strong>: เขียน ISO ลง USB ด้วยโปรแกรมเขียนแผ่นบูต แล้วบูตจาก USB <strong>การติดตั้งจะลบข้อมูลทั้งดิสก์</strong> ให้ครูตรวจเครื่องก่อน</li>
                        </ul>
                        </details>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>แจ้งว่าไม่พบ Intel VT-x หรือ AMD-V</strong>: เปิด Virtualization ใน BIOS/UEFI ของเครื่องหลัก</li>
                                <li><strong>VM ช้าหรือค้างตั้งแต่เริ่มบูต</strong>: เครื่องที่เปิด Hyper-V, WSL 2 หรือ Docker Desktop อยู่ Hypervisor ตัวอื่นจะทำงานช้าลง ขณะจัดทำบทเรียน VirtualBox 7.2 ค้างตอนบูตบนเครื่องแบบนี้ แต่ VMware ติดตั้งได้ปกติ</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>ติดตั้ง Ubuntu Server (50 นาที)</strong>
                        <p>กด <strong>Power on</strong> แล้วเลือก <code class="inline-code">Try or Install Ubuntu Server</code> รอประมาณ 1–2 นาที ใช้ปุ่ม <strong>ลูกศร</strong>หรือ <strong>Tab</strong> เพื่อเลื่อน <strong>Space</strong> เพื่อทำเครื่องหมาย และ <strong>Enter</strong> เพื่อยืนยัน เมาส์ใช้ไม่ได้ ถ้าเมาส์ติดอยู่ใน VM ให้กด <strong>Ctrl+Alt</strong></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="5%"></th><th width="24%">หน้าจอ</th><th width="32%">เลือก</th><th>เหตุผล</th></tr>
                    <tr><td>1</td><td>Language</td><td>English</td><td>ข้อความผิดพลาดเป็นภาษาอังกฤษค้นหาวิธีแก้ได้ง่ายกว่า</td></tr>
                    <tr><td>2</td><td>Keyboard configuration</td><td>English (US)</td><td>ถ้าเลือกไทยจะพิมพ์คำสั่งไม่ได้</td></tr>
                    <tr><td>3</td><td>Type of installation</td><td>Ubuntu Server</td><td>แบบ minimized ตัดเครื่องมือที่ต้องใช้เรียนออก</td></tr>
                    <tr><td>4</td><td>Network configuration</td><td>ดูรูปที่ 1.4 แล้วกด Done</td><td>ต้องมีการ์ดอย่างน้อยหนึ่งใบได้ IP</td></tr>
                    <tr><td>5</td><td>Proxy</td><td>เว้นว่าง</td><td>ใส่เมื่อเครือข่ายบังคับให้ใช้เท่านั้น</td></tr>
                    <tr><td>6</td><td>Ubuntu archive mirror</td><td><code class="inline-code">th.archive.ubuntu.com</code> ที่เลือกให้</td><td>รอจนขึ้น This mirror location passed tests</td></tr>
                    <tr><td>7</td><td>Guided storage</td><td>Use an entire disk พร้อม LVM</td><td>ค่าเริ่มต้น LVM ช่วยให้ขยายพื้นที่ภายหลังได้</td></tr>
                    <tr><td>8</td><td>Storage summary</td><td>ดูรูปที่ 1.5</td><td>หน้าสุดท้ายก่อนลบข้อมูล</td></tr>
                    <tr><td>9</td><td>Profile</td><td>ตามตารางค่าที่ใช้</td><td>ชื่อผู้ใช้ใช้ตัวพิมพ์เล็ก</td></tr>
                    <tr><td>10</td><td>Ubuntu Pro</td><td>Skip for now</td><td>เปิดภายหลังได้</td></tr>
                    <tr><td>11</td><td>SSH</td><td><strong>ทำเครื่องหมายที่ Install OpenSSH server</strong></td><td>ค่าเริ่มต้นไม่ได้เลือกไว้</td></tr>
                    <tr><td>12</td><td>Featured server snaps</td><td>ไม่เลือกอะไร</td><td>จะติดตั้งเองจากแพ็กเกจมาตรฐาน</td></tr>
                </table>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit1-install-network.png" alt="หน้า Network configuration การ์ด ens32 ได้ IP 172.16.3.142/24 จาก DHCPv4 ส่วน ens33 แสดง disabled autoconfiguration failed" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 1.4:</strong> หน้าที่ 4: ใบแรกได้ IP จาก NAT ใบที่สองขึ้นว่า autoconfiguration failed
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ถ่ายจากหน้าจอการทำงานจริง</span>
            </figcaption>
        </figure>
    </div>
</div>
                        <p><strong><code class="inline-code">autoconfiguration failed</code> ของใบที่สองไม่ใช่ความผิดพลาดของเรา</strong> วง LAB ยังไม่มีเครื่องใดแจก IP จึงไม่ได้ IP กด Done ต่อได้เลย แต่ถ้า<strong>ทั้งสองใบ</strong>ไม่มี IP ให้กลับไปตรวจการ์ดใบแรกว่าเป็น NAT</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit1-install-storage.png" alt="หน้า Storage configuration แสดง / ขนาด 11.496 GB บน LVM, /boot 2 GB และ free space ใน ubuntu-vg 11.5 GB" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 1.5:</strong> หน้าที่ 8: ดิสก์ 25 GB แต่ / ได้เพียง 11.5 GB
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ถ่ายจากหน้าจอการทำงานจริง</span>
            </figcaption>
        </figure>
    </div>
</div>
                        <p><strong>สังเกตบรรทัด free space 11.500G</strong> ตัวติดตั้งจงใจเหลือพื้นที่ไว้ครึ่งหนึ่งใน LVM จดตัวเลขนี้ไว้ จะนำมาใช้ในขั้นตอนที่ 5</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit1-install-confirm.png" alt="กล่อง Confirm destructive action เตือนว่าข้อมูลบนดิสก์ที่เลือกจะหาย ปุ่ม No ถูกเลือกไว้ก่อน" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 1.6:</strong> หน้าต่างยืนยัน: เคอร์เซอร์อยู่ที่ No ต้องเลื่อนไปที่ Continue
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ถ่ายจากหน้าจอการทำงานจริง</span>
            </figcaption>
        </figure>
    </div>
</div>
                        <p>หยุดอ่านก่อนกด Continue ทุกครั้ง บน VM จะลบเฉพาะดิสก์จำลอง แต่บนเครื่องจริงคือข้อมูลทั้งดิสก์</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit1-install-profile.png" alt="หน้า Profile configuration กรอก Student One, server01, sysadmin และรหัสผ่านสองช่อง" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 1.7:</strong> หน้าที่ 9: ชื่อจริง ชื่อเครื่อง ชื่อผู้ใช้ และรหัสผ่าน
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ถ่ายจากหน้าจอการทำงานจริง</span>
            </figcaption>
        </figure>
    </div>
</div>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit1-install-ssh.png" alt="หน้า SSH configuration มีเครื่องหมาย X ที่ Install OpenSSH server" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 1.8:</strong> หน้าที่ 11: ต้องเห็น [X] หน้า Install OpenSSH server
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ถ่ายจากหน้าจอการทำงานจริง</span>
            </figcaption>
        </figure>
    </div>
</div>
                        <p>จากนั้นรอจนหัวข้อด้านบนเปลี่ยนเป็น <strong>Installation complete!</strong> แล้วเลือก <strong>Reboot Now</strong> ช่วง <code class="inline-code">downloading and installing security updates</code> ขึ้นกับความเร็วอินเทอร์เน็ต อาจนานกว่า 15 นาที ห้ามปิดเครื่อง</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">Please remove the installation medium, then press ENTER</code></strong>: กด Enter ได้เลย ถ้าบูตแล้วกลับเข้าหน้าติดตั้งอีก ให้ปิด VM แล้วเอาเครื่องหมาย Connect at power on ของ CD/DVD ออก</li>
                                <li><strong>ครั้งแรกบูตนานกว่า 2 นาที ค้างที่ <code class="inline-code">systemd-networkd-wait-online</code></strong>: รอได้ จะแก้ในขั้นตอนที่ 4</li>
                                <li><strong>มีรูปกุญแจ SSH เต็มจอ ไม่เห็น <code class="inline-code">login:</code></strong>: เครื่องพร้อมแล้ว ข้อความของ cloud-init มาทับ ให้กด Enter หนึ่งครั้ง</li>
                                <li><strong>ลืมเลือก OpenSSH</strong>: ไม่ต้องติดตั้งใหม่ ใช้ <code class="inline-code">sudo apt install openssh-server</code> หลังเข้าระบบ</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>เข้าระบบและตรวจเครื่องครั้งแรก (30 นาที)</strong>
                        <p>พิมพ์ชื่อผู้ใช้และรหัสผ่าน ตอนพิมพ์รหัสผ่านหน้าจอจะไม่แสดงอะไรเลย เป็นเรื่องปกติ:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit1-first-login.png" alt="หน้าจอหลังเข้าระบบ Ubuntu 26.04.1 LTS แสดงการใช้ดิสก์ RAM จำนวนอัปเดต และ IP ของ ens32" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 1.9:</strong> หน้าจอแรกสรุปการใช้ดิสก์ RAM อัปเดตที่ค้าง และหมายเลข IP
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ถ่ายจากหน้าจอการทำงานจริง</span>
            </figcaption>
        </figure>
    </div>
</div>
                        <p>เครื่องหมาย <code class="inline-code">$</code> หมายถึงผู้ใช้ทั่วไป คำสั่งที่แก้ระบบต้องนำหน้าด้วย <code class="inline-code">sudo</code> ตรวจ 5 เรื่องนี้กับเครื่องใหม่ทุกเครื่อง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>hostnamectl            # รุ่นระบบ Kernel และเป็น VM หรือไม่
ip -br address         # การ์ดใบใดได้ IP อะไร
ping -c 2 archive.ubuntu.com
timedatectl            # เวลาและเขตเวลา
systemctl --failed     # มีบริการใดเริ่มไม่สำเร็จ</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลของ ip -br address</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>lo               UNKNOWN        127.0.0.1/8 ::1/128
ens32            UP             172.16.3.143/24 metric 100 fe80::20c:29ff:fe9c:a3c5/64
ens33            UP             fe80::20c:29ff:fe9c:a3cf/64</pre>
</div>
                        <p>การ์ดที่มีหมายเลข 4 ชุดคือใบ NAT จด IP นี้ไว้ อีกใบมีเพียง <code class="inline-code">fe80::</code> คือใบวง LAB ตั้งเขตเวลาให้ตรงกับประเทศไทย เพราะเวลาใน Log จะใช้หาสาเหตุในทุกหน่วย:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo timedatectl set-timezone Asia/Bangkok
date</pre>
</div>
                        <p><strong>แก้ปัญหาแรก: เครื่องบูตช้า</strong> <code class="inline-code">systemctl --failed</code> น่าจะแสดงบริการหนึ่งรายการ ลองดูว่าเวลาหายไปที่ใด:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>systemd-analyze
systemd-analyze blame | head -3</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลก่อนแก้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Startup finished in 2.809s (kernel) + 4.458s (initrd) + 2min 19.285s (userspace) = 2min 26.553s
2min 1.012s cloud-init-network.service
 2min 232ms systemd-networkd-wait-online.service
     8.888s snapd.seeded.service</pre>
</div>
                        <p>ระบบรอให้การ์ด<strong>ทุกใบ</strong>พร้อมก่อน 2 นาที แต่ใบวง LAB ไม่มีใครแจก IP ให้ จึงรอจนหมดเวลาทุกครั้งที่บูต บอกระบบว่าการ์ดใบนี้ไม่ต้องรอ (เปลี่ยน <code class="inline-code">ens33</code> เป็นชื่อการ์ดที่<strong>ไม่มี IP</strong> ของตนเอง):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo netplan set ethernets.ens33.optional=true
sudo netplan apply
sudo reboot</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลหลังแก้ (systemd-analyze)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Startup finished in 2.919s (kernel) + 4.182s (initrd) + 7.666s (userspace) = 14.768s</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ping แล้วขึ้น <code class="inline-code">Temporary failure in name resolution</code></strong>: ยังแปลงชื่อไม่ได้ ลอง <code class="inline-code">ping -c 2 8.8.8.8</code> ถ้าขึ้น <code class="inline-code">Network is unreachable</code> แปลว่าการ์ด NAT ไม่มี IP ให้ดูที่ <code class="inline-code">ip -br address</code> ก่อน</li>
                                <li><strong><code class="inline-code">sudo</code> ถามรหัสผ่าน</strong>: คือรหัสผ่านของ sysadmin เอง ไม่ใช่ของ root</li>
                                <li><strong>ใส่ optional ผิดใบ</strong>: ใช้ <code class="inline-code">sudo netplan get</code> ดูค่าทั้งหมด แล้วลบด้วย <code class="inline-code">sudo netplan set ethernets.ens32.optional=null</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>อัปเดตระบบและขยายพื้นที่ดิสก์ (30 นาที)</strong>
                        <p><code class="inline-code">apt update</code> ดึงรายการรุ่นล่าสุดมาเทียบ ส่วน <code class="inline-code">apt upgrade</code> ติดตั้งจริง ต้องทำสองคำสั่งตามลำดับ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo apt update
sudo apt upgrade
ls /var/run/reboot-required</pre>
</div>
                        <p>ถ้าคำสั่งสุดท้ายตอบว่า <code class="inline-code">No such file or directory</code> แปลว่าไม่ต้องรีบูต ถ้าพบไฟล์ให้สั่ง <code class="inline-code">sudo reboot</code> จากนั้นดูพื้นที่ดิสก์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>df -h /
lsblk
sudo vgs</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Filesystem                         Size  Used Avail Use% Mounted on
/dev/mapper/ubuntu--vg-ubuntu--lv   12G  5.4G  5.4G  51% /

  VG        #PV #LV #SN Attr   VSize   VFree
  ubuntu-vg   1   1   0 wz--n- &lt;23.00g 11.50g</pre>
</div>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit1-lvm.svg" alt="แถบแรกหลังติดตั้ง /boot 2 GB, / 11.5 GB และว่างใน ubuntu-vg 11.5 GB แถบที่สองหลังใช้ lvextend / ได้ 23 GB" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 1.10:</strong> <code class="inline-code">VFree</code> คือพื้นที่ที่จองไว้แต่ยังไม่แบ่งให้ใคร
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                        <p>LVM มีสามชั้น: ดิสก์ (<code class="inline-code">sda3</code>) รวมเป็นกลุ่ม <code class="inline-code">ubuntu-vg</code> แล้วแบ่งเป็นพื้นที่ใช้งาน <code class="inline-code">ubuntu-lv</code> สั่งให้ใช้พื้นที่ว่างทั้งหมด ตัวเลือก <code class="inline-code">-r</code> ขยายระบบไฟล์ให้ด้วย ทำได้โดยไม่ต้องปิดเครื่อง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo lvextend -r -l +100%FREE /dev/ubuntu-vg/ubuntu-lv
df -h /</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Filesystem                         Size  Used Avail Use% Mounted on
/dev/mapper/ubuntu--vg-ubuntu--lv   23G  5.4G   17G  25% /</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>เว็บหรือฐานข้อมูลหยุดเพราะดิสก์เต็ม ทั้งที่ซื้อดิสก์มาใหญ่</strong>: สาเหตุที่พบบ่อยคือไม่ได้ทำขั้นตอนนี้ ตรวจ <code class="inline-code">VFree</code> ก่อนสั่งซื้อดิสก์เพิ่ม</li>
                                <li><strong><code class="inline-code">Waiting for cache lock</code></strong>: ระบบกำลังอัปเดตอัตโนมัติอยู่ รอสักครู่ อย่าปิดเครื่องหรือลบไฟล์ Lock</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>ควบคุมจาก Windows ด้วย SSH (20 นาที)</strong>
                        <p>เครื่องแม่ข่ายจริงอยู่ในห้องเซิร์ฟเวอร์ ไม่มีใครไปนั่งพิมพ์หน้าเครื่อง Windows 11 มีคำสั่ง <code class="inline-code">ssh</code> มาให้แล้ว ใช้ IP ที่จดไว้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh sysadmin@172.16.3.143</pre>
</div>
                        <p>ครั้งแรกจะถามว่าเชื่อถือเครื่องนี้หรือไม่ พร้อมแสดงลายนิ้วมือของกุญแจ ให้เทียบกับค่าที่อ่านจาก<strong>หน้าจอ VM</strong> ก่อนตอบ <code class="inline-code">yes</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01 (หน้าจอ VM)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh-keygen -lf /etc/ssh/ssh_host_ed25519_key.pub</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ได้</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>256 SHA256:21JjIedIlaC3v0NzMOcEbQvN6gWcUYWShXjDu93V3iw root@server01 (ED25519)</pre>
</div>
                        <p>เมื่อเข้าได้แล้ว คำสั่งที่พิมพ์ใน PowerShell จะทำงานบน server01 คัดลอกและวางข้อความได้ ออกด้วย <code class="inline-code">exit</code> ตั้งแต่ขั้นนี้ไปใช้ SSH เป็นหลัก ส่วนการเข้าด้วยกุญแจแทนรหัสผ่านจะเรียนในหน่วยที่ 5</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="28%">ข้อความ</th><th width="38%">ความหมาย</th><th>ตรวจที่ใด</th></tr>
                    <tr><td><code class="inline-code">Connection refused</code></td><td>ถึงเครื่องแล้ว แต่ไม่มีโปรแกรมรอที่พอร์ต 22</td><td>บริการ SSH บนเครื่องแม่ข่าย</td></tr>
                    <tr><td><code class="inline-code">Connection timed out</code></td><td>ไม่ได้รับคำตอบใดเลย</td><td>IP, การ์ดเครือข่าย, เครื่องเปิดอยู่หรือไม่, Firewall</td></tr>
                    <tr><td><code class="inline-code">Permission denied</code></td><td>SSH ทำงาน แต่ยืนยันตัวตนไม่ผ่าน</td><td>ชื่อผู้ใช้และรหัสผ่าน</td></tr>
                </table>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>เมื่อวานเข้าได้ วันนี้ timed out</strong>: IP จาก NAT เปลี่ยนได้เมื่อเปิดเครื่องใหม่ ดู <code class="inline-code">ip -br address</code> บนหน้าจอ VM อีกครั้ง จะตั้ง IP ถาวรในหน่วยที่ 4</li>
                                <li><strong><code class="inline-code">REMOTE HOST IDENTIFICATION HAS CHANGED</code></strong>: กุญแจไม่ตรงกับครั้งก่อน เกิดได้เมื่อติดตั้งใหม่หรือ IP นี้เปลี่ยนเครื่อง เทียบลายนิ้วมือจากหน้าจอ VM ก่อน ถ้าใช่เครื่องเราจึงลบค่าเก่าด้วย <code class="inline-code">ssh-keygen -R 172.16.3.143</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>ทำ Snapshot แล้วลองทำพัง (30 นาที)</strong>
                        <p>ปิดเครื่องให้เรียบร้อยก่อน Snapshot ของเครื่องที่ปิดอยู่จะเล็ก และไฟล์บนดิสก์ครบถ้วนแน่นอน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo poweroff</pre>
</div>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>เลือก <strong>VM &gt; Snapshot &gt; Take Snapshot</strong> ตั้งชื่อ <code class="inline-code">01-clean-install</code> เขียนคำอธิบายว่าทำอะไรไปแล้วบ้าง</li>
                            <li>เปิดเครื่อง เข้าด้วย SSH แล้วลบโฟลเดอร์ตั้งค่า SSH ทิ้ง (ทำกับเครื่องฝึกที่มี Snapshot แล้วเท่านั้น):</li>
                        </ol>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01 (ทำให้พัง)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo rm -r /etc/ssh
exit</pre>
</div>
                        <p>ลองเข้าใหม่จาก Windows จะเข้าไม่ได้ ย้อนกลับด้วย <strong>VM &gt; Snapshot &gt; Revert to Snapshot: 01-clean-install</strong> เปิดเครื่อง แล้วตรวจว่าเข้าได้และไฟล์กลับมาครบ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ls /etc/ssh
systemctl --failed</pre>
</div>
                        <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:10px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ความรู้เสริม: ทำ Clone แล้วต้องเปลี่ยนค่าประจำเครื่อง</summary>
                        <p>เลือก <strong>VM &gt; Manage &gt; Clone</strong> จาก Snapshot นี้ เครื่องใหม่จะมีชื่อ machine-id และกุญแจ SSH เหมือน server01 ทุกประการ แก้ก่อนใช้งาน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่องที่ Clone มา (พิมพ์ที่หน้าจอ VM)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo hostnamectl set-hostname server02
sudo sed -i 's/server01/server02/' /etc/hosts
sudo rm -f /var/lib/dbus/machine-id
sudo truncate -s 0 /etc/machine-id
sudo rm /etc/ssh/ssh_host_*
sudo ssh-keygen -A
sudo netplan set ethernets.ens32=null
sudo netplan set ethernets.ens32.dhcp4=true
sudo reboot</pre>
</div>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li>ต้องลบ <code class="inline-code">/var/lib/dbus/machine-id</code> ด้วย ถ้าล้างเฉพาะ <code class="inline-code">/etc/machine-id</code> เครื่องจะคัดลอกเลขเดิมกลับมา</li>
                            <li>สองบรรทัดของ <code class="inline-code">netplan</code> ตัดการผูกกับ MAC Address ของ server01 ออก เพราะ Clone ได้ MAC ใหม่ (<code class="inline-code">ens32</code> คือการ์ด NAT)</li>
                        </ul>
                        </details>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ดิสก์ของเครื่องหลักเต็มเร็ว</strong>: Snapshot โตขึ้นตามข้อมูลที่เขียน เก็บไว้ไม่เกิน 2–3 จุด และลบจากเมนู Snapshot Manager ห้ามลบไฟล์ <code class="inline-code">.vmdk</code> เอง</li>
                                <li><strong>ย้อนแล้วงานหายไปด้วย</strong>: ทุกอย่างหลัง Snapshot จะหาย ถ้ามีไฟล์สำคัญให้คัดลอกออกมาก่อน</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>แก้เครื่องที่เสีย และเขียนบันทึกประจำเครื่อง (30 นาที)</strong>
                        <p>จับคู่กัน ให้เพื่อนทำให้เครื่องของเราเสีย 1 อย่างจากตาราง โดยไม่บอกว่าข้อใด แล้วหาสาเหตุจากอาการ <strong>ห้ามย้อน Snapshot ในข้อนี้</strong>:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="8%">ข้อ</th><th>สิ่งที่เพื่อนทำ</th></tr>
                    <tr><td>ก</td><td>สั่ง <code class="inline-code">sudo systemctl disable --now ssh.socket ssh.service</code></td></tr>
                    <tr><td>ข</td><td>ใน VM Settings เอาเครื่องหมาย Connected ของการ์ดใบแรกออก</td></tr>
                    <tr><td>ค</td><td>ปิดเครื่อง เปลี่ยนการ์ดใบแรกจาก NAT เป็น LAN Segment <code class="inline-code">LAB</code> แล้วเปิดใหม่</td></tr>
                </table>
                        <p>ไล่ตามลำดับนี้ทุกครั้ง หยุดที่ข้อแรกที่ผิดปกติ:</p>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>อาการจากผู้ใช้</strong>: <code class="inline-code">ssh</code> จาก Windows ขึ้นว่า refused หรือ timed out</li>
                            <li><strong>เครื่องเปิดอยู่ไหม</strong>: ดูที่หน้าจอ VM</li>
                            <li><strong>มี IP ไหม</strong>: <code class="inline-code">ip -br address</code> สถานะ <code class="inline-code">DOWN</code> คือสายหลุด ส่วน <code class="inline-code">UP</code> แต่ไม่มี IP คือไม่มีใครแจกให้</li>
                            <li><strong>บริการรออยู่ไหม</strong>: <code class="inline-code">ss -tln</code> ต้องมีบรรทัดที่ลงท้ายด้วย <code class="inline-code">:22</code></li>
                            <li><strong>แก้หนึ่งอย่าง แล้วทดสอบใหม่จาก Windows</strong></li>
                        </ol>
                        <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:10px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ดูเฉลยหลังแก้ได้แล้ว</summary>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>ข้อ ก</strong>: ได้ <code class="inline-code">Connection refused</code> และ <code class="inline-code">ss -tln</code> ไม่มีพอร์ต 22 แก้ด้วย <code class="inline-code">sudo systemctl enable --now ssh.socket</code> บน Ubuntu ตัวที่รอพอร์ต 22 คือ <code class="inline-code">ssh.socket</code></li>
                            <li><strong>ข้อ ข</strong>: ได้ <code class="inline-code">Connection timed out</code> และการ์ดเป็น <code class="inline-code">DOWN</code> แก้โดยทำเครื่องหมาย Connected กลับ</li>
                            <li><strong>ข้อ ค</strong>: ได้ <code class="inline-code">Connection timed out</code> การ์ดเป็น <code class="inline-code">UP</code> แต่ไม่มี IP และบูตช้า 2 นาทีเพราะรอ IP แก้โดยปิดเครื่อง เปลี่ยนกลับเป็น NAT แล้วเปิดใหม่</li>
                        </ul>
                        </details>
                        <p>สร้างไฟล์ <code class="inline-code">server01.md</code> ในเครื่อง Windows ตามแบบนี้ และเพิ่มบันทึกทุกสัปดาห์ คนที่มาดูแลต่อต้องทำงานได้จากไฟล์นี้ <strong>ห้ามเขียนรหัสผ่านลงในไฟล์</strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01.md</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># บันทึกประจำเครื่อง: server01
- ผู้รับผิดชอบ: ...
- หน้าที่ของเครื่อง: เครื่องแม่ข่ายหลักของวิชา
- ที่เก็บ VM: ...

## ข้อมูลเครื่อง
- ระบบ: Ubuntu Server ... / Kernel ...
- CPU / RAM / ดิสก์: 2 / 2 GB / 25 GB (/ = ... GB)
- การ์ด NAT: ... ได้ IP ...
- การ์ดวง LAB: ... ยังไม่ตั้ง IP

## จุดย้อนกลับ
- 01-clean-install: วันที่ ... อัปเดตแล้ว ขยายดิสก์แล้ว

## ประวัติการเปลี่ยนแปลง
| วันที่ | ทำอะไร | เพราะอะไร | ตรวจผลอย่างไร |
|---|---|---|---|
| ... | ตั้ง optional ให้การ์ดวง LAB | บูตช้า 2 นาที | systemd-analyze = ... วินาที |

## เหตุเสียที่เคยแก้
- อาการ: ... / สาเหตุ: ... / วิธีแก้: ...</pre>
</div>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">โน้ตบุ๊กที่เปิดโฟลเดอร์แชร์ให้เพื่อนเข้ามาอ่าน เป็นแม่ข่ายหรือลูกข่าย</summary><p style="margin:8px 0 0;">เป็นแม่ข่ายในการแชร์ไฟล์ครั้งนั้น เพราะเปิดบริการรอคำขอ และยังเป็นลูกข่ายเมื่อเปิดเว็บ บทบาทขึ้นกับการคุยกันแต่ละครั้ง</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมเครื่องแม่ข่ายจริงควรใช้รุ่น LTS แทนรุ่นใหม่ล่าสุด</summary><p style="margin:8px 0 0;">ได้อัปเดตความปลอดภัย 5 ปี ขณะที่รุ่นทั่วไปได้ 9 เดือน จึงไม่ต้องเปลี่ยนรุ่นซึ่งเสี่ยงทำให้บริการหยุดบ่อย ๆ</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ตัวติดตั้งแสดง autoconfiguration failed ที่การ์ดใบหนึ่ง ควรหยุดติดตั้งหรือไม่</summary><p style="margin:8px 0 0;">ดูก่อนว่าเป็นใบใด ถ้าเป็นวงภายในที่ไม่มี DHCP ถือว่าปกติ แต่ถ้าเป็นใบ NAT ต้องแก้ก่อน เพราะจะดาวน์โหลดอัปเดตไม่ได้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ดิสก์ 100 GB แต่ df แสดงว่า / มี 49 GB และใกล้เต็ม ควรทำอะไรก่อน</summary><p style="margin:8px 0 0;">ดู VFree ด้วย sudo vgs ถ้ายังมีพื้นที่ว่าง ให้ขยายด้วย lvextend -r ได้ทันที โดยไม่ต้องซื้อดิสก์หรือปิดเครื่อง</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ssh ขึ้น Connection refused ต่างจาก Connection timed out อย่างไร</summary><p style="margin:8px 0 0;">refused แปลว่าถึงเครื่องแล้วแต่ไม่มีโปรแกรมรอที่พอร์ตนั้น ให้ดูบริการ ส่วน timed out แปลว่าไม่มีคำตอบเลย ให้ดู IP การ์ดเครือข่าย และ Firewall</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">มี Snapshot ทุกสัปดาห์แล้ว ยังต้องสำรองข้อมูลอีกหรือไม่</summary><p style="margin:8px 0 0;">ต้องสำรอง เพราะ Snapshot อยู่ในโฟลเดอร์เดียวกับ VM ถ้าดิสก์ของเครื่องหลักเสียจะหายไปพร้อมกัน</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 1: เครื่องแม่ข่ายพร้อมใช้และบันทึกประจำเครื่อง</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานรายบุคคล ส่งก่อนเรียนสัปดาห์ที่ 2:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>ไฟล์ <code class="inline-code">server01.md</code></strong> ที่กรอกข้อมูลครบ และมีประวัติการเปลี่ยนแปลงอย่างน้อย 3 รายการ</li>
                    <li><strong>ภาพหน้าจอ 4 ภาพ</strong>จาก SSH: <code class="inline-code">hostnamectl</code>, <code class="inline-code">ip -br address</code>, <code class="inline-code">df -h /</code> และ <code class="inline-code">systemd-analyze</code> โดยต้องเห็นชื่อเครื่องในทุกภาพ</li>
                    <li><strong>รายงานเหตุเสีย</strong>จากขั้นตอนที่ 8 ไม่เกิน 10 บรรทัด: อาการ สิ่งที่ตรวจตามลำดับ สาเหตุ และวิธีแก้</li>
                    <li><strong>ตอบคำถาม</strong> 3–5 บรรทัด: ถ้าบริษัทมีเครื่องแม่ข่ายจริงหนึ่งเครื่อง RAM 64 GB จะเลือก Hypervisor แบบใด เพราะอะไร</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 10 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• เครื่องติดตั้งครบตามค่าที่กำหนด ใช้พื้นที่ดิสก์เต็ม และบูตไม่เกิน 1 นาที (4 คะแนน)</li>
                    <li>• บันทึกประจำเครื่องครบและผู้อื่นใช้ดูแลต่อได้ โดยไม่มีรหัสผ่าน (2 คะแนน)</li>
                    <li>• รายงานเหตุเสียไล่ลำดับถูกต้อง มีหลักฐาน ไม่ใช่การเดา (3 คะแนน)</li>
                    <li>• เหตุผลในการเลือก Hypervisor สอดคล้องกับงาน (1 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="assets/js/practice-kit.js?v=<?php echo filemtime(__DIR__ . "/assets/js/practice-kit.js"); ?>"></script>
    <script src="assets/js/install-practice.js?v=<?php echo filemtime(__DIR__ . "/assets/js/install-practice.js"); ?>"></script>
</body>

</html>
