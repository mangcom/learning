<?php
$base_dir = "../";
$active_nav = "server";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 10: File and Resource Sharing Server</title>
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
            <h2>หน่วยที่ 10: File and Resource Sharing Server</h2>
            <p>สัปดาห์ที่ 11 | เวลาเรียน 5 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>สิทธิ์มีสองชั้น</strong> แชร์และไฟล์ ชั้นที่เข้มกว่าเป็นตัวตัดสิน</p>
                    <p><strong>SMB ตรวจคน</strong> NFS ตรวจเครื่องแล้วเชื่อเลข UID</p>
                    <p><strong>ต่อถาวรอย่างปลอดภัย</strong> รหัสผ่านไม่อยู่ใน fstab และแม่ข่ายล่มเครื่องลูกยังเปิดได้</p>
                </div>
            </section>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. เปรียบเทียบ SMB กับ NFS และเลือกใช้ได้<br>2. อธิบายสิทธิ์ของแชร์ร่วมกับสิทธิ์ของ Linux ได้<br>3. อธิบายความเสี่ยงของ UID และ root_squash ได้<br>4. บอกความหมายของข้อความผิดพลาดที่พบบ่อยได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. ติดตั้ง Samba และแชร์แยกตามแผนกได้<br>2. ต่อแชร์จาก Windows และ Linux ได้<br>3. ติดตั้ง NFSv4 และกำหนดเครื่องที่เข้าได้ได้<br>4. ตั้งค่าการต่อถาวรและหาสาเหตุเมื่อแชร์ใช้ไม่ได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. รักษาความลับของรหัสผ่านและข้อมูลของแต่ละแผนก<br>2. ทดสอบทั้งกรณีที่ต้องเข้าได้และต้องเข้าไม่ได้</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 10</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-10-1">เรื่องที่ 10.1: ทำไมต้องมีแม่ข่ายไฟล์</a></li>
                    <li><a href="#topic-10-2">เรื่องที่ 10.2: SMB และ NFS</a></li>
                    <li><a href="#topic-10-3">เรื่องที่ 10.3: สิทธิ์ซ้อนกันสองชั้น</a></li>
                    <li><a href="#topic-10-4">เรื่องที่ 10.4: บัญชี Samba</a></li>
                    <li><a href="#topic-10-5">เรื่องที่ 10.5: NFS เชื่อใคร</a></li>
                    <li><a href="#topic-10-6">เรื่องที่ 10.6: อ่านข้อความผิดพลาด</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: แม่ข่ายไฟล์ของบริษัท (7 ขั้นตอน)</a></li>
                    <li><a href="#review">คำถามทบทวน</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>หน่วยนี้มี<strong>แบบฝึก 3 ชุด</strong>ในหน้าเว็บ: เลือก SMB หรือ NFS, สิทธิ์สองชั้น และการอ่านข้อความผิดพลาด <strong>ทายก่อน</strong>แล้วค่อยกดดูคำตอบ</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <h4 class="topic-title" id="topic-10-1">เรื่องที่ 10.1: ทำไมต้องมีแม่ข่ายไฟล์</h4>
                <p>ไฟล์ที่ส่งกันทางแชตหรือแฟลชไดรฟ์มีหลายฉบับและไม่รู้ว่าฉบับใดล่าสุด แม่ข่ายไฟล์ทำให้มี<strong>ที่เก็บเดียว</strong> กำหนดสิทธิ์ตามแผนกได้ และสำรองข้อมูลที่เดียว ทรัพยากรที่แชร์ในเครือข่ายมีทั้งไฟล์และเครื่องพิมพ์ (CUPS) หน่วยนี้เน้นไฟล์</p>
                <h4 class="topic-title" id="topic-10-2">เรื่องที่ 10.2: SMB และ NFS</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="20%"></th><th width="38%">SMB</th><th>NFS</th></tr>
                    <tr><td>โปรแกรมบน Ubuntu</td><td>Samba</td><td>nfs-kernel-server</td></tr>
                    <tr><td>ผู้ใช้หลัก</td><td>Windows, macOS, Linux</td><td>Linux กับ Linux</td></tr>
                    <tr><td>ยืนยันตัวตน</td><td>ชื่อและรหัสผ่านรายคน</td><td>IP ของเครื่อง แล้วเชื่อเลข UID (แบบ <code class="inline-code">sec=sys</code>)</td></tr>
                    <tr><td>พอร์ต</td><td>445/tcp</td><td>2049/tcp (NFSv4)</td></tr>
                    <tr><td>เข้ารหัส</td><td>SMB 3 เข้ารหัสได้</td><td>ไม่เข้ารหัสตามค่าปกติ</td></tr>
                </table>
                <p><strong>SMB 1 เลิกใช้แล้ว</strong> เป็นช่องทางที่มัลแวร์ WannaCry ใช้แพร่กระจายในปี 2017 Samba รุ่นปัจจุบันปิดไว้ตั้งแต่ต้น อย่าเปิดเพื่อให้อุปกรณ์เก่าใช้ได้</p>
                <div id="pick-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <div style="border:1px solid #a5b4fc; border-left:5px solid #4338ca; border-radius:6px; background:#eef2ff; padding:12px 16px; margin:16px 0;">
                <p style="margin:0 0 6px;"><strong>🌐 Private กับ Public IP: แชร์ไฟล์เฉพาะในองค์กร</strong></p>
                <p><strong>ห้ามเปิด SMB (445) หรือ NFS (2049) บน Public IP</strong> ทั้งสองออกแบบสำหรับเครือข่ายภายใน NFS แบบในแล็บเชื่อ IP ของลูกข่ายโดยไม่ถามรหัส ส่วน SMB เป็นช่องที่มัลแวร์เรียกค่าไถ่ WannaCry ใช้แพร่กระจายในปี 2017 ให้จำกัดด้วย UFW เป็นวง Private เช่น <code class="inline-code">from 192.168.10.0/24</code> และให้คนที่อยู่นอกองค์กรต่อ VPN ก่อน ซึ่งทำให้เครื่องของเขาได้ Private IP ในวงของเรา</p>
                <p style="margin:6px 0 0; font-size:0.9rem;">ทบทวน: <a href="unit4.php#topic-4-7">เรื่องที่ 4.7 Private IP กับ Public IP</a></p>
                </div>
                <h4 class="topic-title" id="topic-10-3">เรื่องที่ 10.3: สิทธิ์ซ้อนกันสองชั้น</h4>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit10-layers.svg" alt="ผู้ใช้ผ่านสิทธิ์ของแชร์ใน smb.conf แล้วผ่านสิทธิ์ของ Linux จึงถึงไฟล์" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 10.1:</strong> สิทธิ์ของ Linux ใช้ชุดที่ตั้งไว้ในหน่วยที่ 3
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <div id="layer-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-10-4">เรื่องที่ 10.4: บัญชี Samba</h4>
                <p>Samba ใช้ชื่อผู้ใช้ของ Linux แต่เก็บรหัสผ่านแยกต่างหาก เพราะวิธีตรวจของ SMB ใช้ค่าแฮชใน <code class="inline-code">/etc/shadow</code> ไม่ได้ ผู้ใช้จึงต้อง<strong>มีบัญชี Linux ก่อน แล้วเพิ่มด้วย <code class="inline-code">smbpasswd -a</code></strong> เมื่อพนักงานลาออก ต้องปิดทั้งสองที่</p>
                <h4 class="topic-title" id="topic-10-5">เรื่องที่ 10.5: NFS เชื่อใคร</h4>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit10-uid.svg" alt="UID 1000 ตรงกับ sysadmin, root ถูกเปลี่ยนเป็น nobody, ผู้ใช้ใดก็ตามที่มี UID 1001 กลายเป็น somchai" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 10.2:</strong> root_squash ป้องกันเฉพาะ root ไม่ป้องกันการปลอม UID อื่น
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>จึงใช้ NFS เฉพาะกับ<strong>เครื่องที่เราเป็นผู้ดูแลเอง</strong> ระบุ IP ให้แคบที่สุด และห้ามใช้ <code class="inline-code">no_root_squash</code> โดยไม่จำเป็น ถ้าต้องยืนยันตัวตนรายคนให้ใช้ Kerberos</p>
                <h4 class="topic-title" id="topic-10-6">เรื่องที่ 10.6: อ่านข้อความผิดพลาด</h4>
                <div id="err-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน: แม่ข่ายไฟล์ของบริษัท</h3>
                <p>ใช้ <strong>server01</strong> และ <strong>client01</strong> ต่อจากหน่วยที่ 9 แชร์โฟลเดอร์ <code class="inline-code">/srv/data/share</code> ที่ตั้งสิทธิ์ไว้ในหน่วยที่ 3 ผลลัพธ์มาจาก Ubuntu Server 26.04.1, Samba 4.23.6 และ nfs-kernel-server 2.8.5</p>
                <p>📦 ชุดไฟล์แล็บ: <a href="assets/lab/unit10-lab.tar.gz" download>unit10-lab.tar.gz</a> (2 KB) มีไฟล์ตั้งค่าแชร์, NFS และสคริปต์สร้างปัญหา</p>
                <p class="read-more">📖 อ้างอิงแล็บ: <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=samba&amp;f=2" target="_blank" rel="noopener">Samba: Limited Shared Folder</a> และ <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=nfs&amp;f=1" target="_blank" rel="noopener">Configure NFS Server</a> จาก server-world.info (ภาษาอังกฤษ)</p>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>ติดตั้ง Samba และเพิ่มผู้ใช้ (35 นาที)</strong>
                        <p>ทำ Snapshot ของ server01 ชื่อ <code class="inline-code">10-before-unit10</code> แล้วตรวจว่าสิทธิ์จากหน่วยที่ 3 ยังอยู่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo ls -l /srv/data/share
sudo getfacl -p /srv/data/share/sales
id somchai
id anan
id krit</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="20%">โฟลเดอร์</th><th width="28%">เขียนได้</th><th width="28%">อ่านได้อย่างเดียว</th><th>สิทธิ์ Linux</th></tr>
                    <tr><td>sales</td><td>sales (somchai)</td><td>account (anan)</td><td><code class="inline-code">2770</code> และ ACL</td></tr>
                    <tr><td>account</td><td>account (anan)</td><td>ไม่มี</td><td><code class="inline-code">2770</code></td></tr>
                    <tr><td>public</td><td>it (krit)</td><td>ทุกคน</td><td><code class="inline-code">1777</code></td></tr>
                </table>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo apt update
sudo apt install samba smbclient
systemctl is-active smbd
sudo ss -lntp | grep smbd
sudo smbpasswd -a somchai
sudo smbpasswd -a anan
sudo smbpasswd -a krit
sudo pdbedit -L</pre>
</div>
                        <p>ตั้งรหัสผ่าน Samba ของแต่ละคนให้ต่างกัน <code class="inline-code">pdbedit -L</code> ต้องแสดงครบ 3 ชื่อ</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">Failed to add entry for user</code></strong>: ไม่มีบัญชี Linux ชื่อนี้ สร้างด้วย <code class="inline-code">adduser</code> ก่อน (หน่วยที่ 3)</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>แชร์แยกตามแผนก (40 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ~
tar -xzf unit10-lab.tar.gz
sudo cp /etc/samba/smb.conf /etc/samba/smb.conf.org
cat unit10-lab/shares.conf
sudo sh -c 'cat unit10-lab/shares.conf &gt;&gt; /etc/samba/smb.conf'</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เพิ่มท้าย /etc/samba/smb.conf</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>[public]
    comment = เอกสารกลาง อ่านได้ทุกคน
    path = /srv/data/share/public
    guest ok = yes
    read only = yes
    write list = @it

[sales]
    comment = ฝ่ายขาย
    path = /srv/data/share/sales
    valid users = @sales @account
    read only = yes
    write list = @sales
    create mask = 0660
    directory mask = 2770
    inherit acls = yes
    vfs objects = recycle
    recycle:repository = .recycle
    recycle:keeptree = yes
    recycle:directory_mode = 2770

[account]
    comment = ฝ่ายบัญชี
    path = /srv/data/share/account
    valid users = @account
    read only = no
    create mask = 0660
    directory mask = 2770</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="34%">ค่า</th><th>ความหมาย</th></tr>
                    <tr><td><code class="inline-code">valid users</code></td><td>ใครต่อแชร์นี้ได้ (<code class="inline-code">@</code> คือกลุ่ม)</td></tr>
                    <tr><td><code class="inline-code">read only</code> กับ <code class="inline-code">write list</code></td><td>อ่านได้ทุกคนที่เข้าได้ ยกเว้นกลุ่มใน <code class="inline-code">write list</code> ที่เขียนได้</td></tr>
                    <tr><td><code class="inline-code">create mask</code>, <code class="inline-code">directory mask</code></td><td>เพดานสิทธิ์ของไฟล์และโฟลเดอร์ใหม่</td></tr>
                    <tr><td><code class="inline-code">inherit acls</code></td><td>ไฟล์ใหม่รับ ACL ตั้งต้นของโฟลเดอร์</td></tr>
                    <tr><td><code class="inline-code">vfs objects = recycle</code></td><td>ไฟล์ที่ลบผ่านแชร์ย้ายไป <code class="inline-code">.recycle</code> แทนการหายไป</td></tr>
                </table>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>testparm -s
sudo systemctl restart smbd
smbclient -L localhost -N
sudo ufw allow in on ens33 to any port 445 proto tcp comment 'SMB LAB'
sudo ufw allow in on ens32 to any port 445 proto tcp comment 'SMB NAT'</pre>
</div>
                        <p>ต้องเห็น <code class="inline-code">public</code>, <code class="inline-code">sales</code>, <code class="inline-code">account</code> กฎ <code class="inline-code">ens32</code> ใช้สำหรับเครื่อง Windows ในขั้นตอนที่ 4 ถ้า server01 ใช้ Bridged ไม่ใช่ NAT ให้ระบุ IP ของเครื่องตนเองแทนการเปิดทั้งวง</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">testparm</code> แจ้ง Unknown parameter</strong>: พิมพ์ชื่อค่าผิด Samba จะข้ามค่านั้นและทำงานต่อ จึงต้องรันทุกครั้ง</li>
                                <li><strong>แชร์ซ้ำสองชุด</strong>: ต่อท้ายไฟล์สองรอบ คืนค่าจาก <code class="inline-code">smb.conf.org</code> แล้วทำใหม่</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>ทดสอบสิทธิ์จาก client01 (35 นาที)</strong>
                        <p><strong>ทายผลก่อนทุกข้อ</strong> แล้วบันทึกข้อความที่ได้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo apt update
sudo apt install smbclient cifs-utils
cd /tmp
echo test &gt; q4.txt
smbclient //server01.vecskill.ovec/public -N -c 'ls; put q4.txt'
smbclient //server01.vecskill.ovec/sales -U somchai -c 'put q4.txt; ls'
smbclient //server01.vecskill.ovec/sales -U anan -c 'get q4.txt copy.txt; put q4.txt hack.txt'
smbclient //server01.vecskill.ovec/sales -U krit -c 'ls'
smbclient //server01.vecskill.ovec/account -U somchai -c 'ls'</pre>
</div>
                        <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:10px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ดูผลที่ถูกต้อง</summary>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="30%">คำสั่ง</th><th>ผล</th></tr>
                    <tr><td>public ไม่ใช้ชื่อ</td><td>เห็นไฟล์ แต่ <code class="inline-code">put</code> ได้ <code class="inline-code">NT_STATUS_ACCESS_DENIED opening remote file</code></td></tr>
                    <tr><td>sales โดย somchai</td><td>วางไฟล์ได้</td></tr>
                    <tr><td>sales โดย anan</td><td><code class="inline-code">get</code> ได้ แต่ <code class="inline-code">put</code> ถูกปฏิเสธ</td></tr>
                    <tr><td>sales โดย krit</td><td><code class="inline-code">tree connect failed: NT_STATUS_ACCESS_DENIED</code></td></tr>
                    <tr><td>account โดย somchai</td><td><code class="inline-code">tree connect failed: NT_STATUS_ACCESS_DENIED</code></td></tr>
                </table>
                        </details>
                        <p>ทดลองถังขยะ: ลบไฟล์แล้วดูว่าไปอยู่ที่ใด ผู้ดูแลต้องเข้าไปล้างเป็นระยะ เพราะไม่ลบเอง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>smbclient //server01.vecskill.ovec/sales -U somchai -c 'del q4.txt; cd .recycle; ls'</pre>
</div>
                        <p><strong>ต่อเป็นโฟลเดอร์ถาวร</strong> เก็บรหัสในไฟล์ที่ root อ่านได้เท่านั้น เพราะทุกคนอ่าน <code class="inline-code">/etc/fstab</code> ได้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo mkdir -p /mnt/sales
sudo install -m 600 /dev/null /root/sales.cred
sudo nano /root/sales.cred</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/root/sales.cred</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>username=somchai
password=รหัสผ่านSambaของsomchai</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เพิ่มท้าย /etc/fstab (บรรทัดเดียว)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>//server01.vecskill.ovec/sales /mnt/sales cifs credentials=/root/sales.cred,uid=sysadmin,gid=sysadmin,file_mode=0660,dir_mode=0770,seal,nofail,x-systemd.automount 0 0</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo findmnt --verify
sudo systemctl daemon-reload
sudo systemctl restart remote-fs.target
ls /mnt/sales
df -hT /mnt/sales
echo hello &gt; /mnt/sales/from-client.txt</pre>
</div>
                        <p><code class="inline-code">seal</code> คือเข้ารหัสข้อมูล <code class="inline-code">x-systemd.automount</code> คือต่อเมื่อมีคนเปิดใช้ และ <code class="inline-code">nofail</code> ทำให้เครื่องเปิดได้แม้แม่ข่ายไฟล์ปิดอยู่ ดู <code class="inline-code">sudo ls -l /srv/data/share/sales</code> บน server01 เจ้าของไฟล์คือ <code class="inline-code">somchai</code> ไม่ใช่ <code class="inline-code">sysadmin</code> เพราะใช้บัญชี Samba ของ somchai</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">mount error(13)</code></strong>: รหัสผิดหรือไม่มีสิทธิ์ <strong><code class="inline-code">mount error(2)</code></strong>: ชื่อแชร์ผิดหรือ path บนแม่ข่ายไม่มีอยู่</li>
                            </ul>
                        </div>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=samba&amp;f=3" target="_blank" rel="noopener">Access to Share from Clients จาก server-world.info</a> (ภาษาอังกฤษ)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>ใช้งานจาก Windows (25 นาที)</strong>
                        <p>ใช้ IP ของ ens32 (ตัวอย่าง <code class="inline-code">172.16.3.10</code>) เครื่องหมาย <code class="inline-code">*</code> ให้ระบบถามรหัสผ่าน จึงไม่ค้างในประวัติ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Test-NetConnection 172.16.3.10 -Port 445</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>net use S: \\172.16.3.10\sales /user:somchai * /persistent:no</pre>
</div>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>เปิดไดรฟ์ <code class="inline-code">S:</code> ใน File Explorer สร้างและแก้ไฟล์ Word หรือ Excel</li>
                            <li>server01: <code class="inline-code">sudo smbstatus</code> ดูชื่อผู้ใช้ เครื่อง และไฟล์ที่เปิดอยู่</li>
                            <li>ลองเปิด <code class="inline-code">account</code> ด้วยบัญชีเดิม ต้องไม่ได้</li>
                            <li>เลิกใช้ก่อนเปลี่ยนบัญชี: <code class="inline-code">net use S: /delete</code></li>
                        </ol>
                        <p><strong>Windows 11 Pro เปิด public แบบไม่ใส่ชื่อไม่ได้</strong> ทั้งที่ client01 เปิดได้ เพราะ Windows ไม่ยอมเข้าแบบ Guest และบังคับลายเซ็นของ SMB ตรวจด้วย:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Get-SmbClientConfiguration | Format-List RequireSecuritySignature, EnableInsecureGuestLogons</pre>
</div>
                        <p>ถ้าได้ <code class="inline-code">True</code> และ <code class="inline-code">False</code> ให้เข้า public ด้วยชื่อ somchai หรือ krit <strong>อย่าลดความปลอดภัยของ Windows เพื่อให้เข้าแบบ Guest ได้</strong></p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>System error 1219</strong>: Windows ต่อแม่ข่ายเดียวกันด้วยสองชื่อพร้อมกันไม่ได้ สั่ง <code class="inline-code">net use</code> ดูรายการ แล้วลบอันเดิมเฉพาะของแม่ข่ายนี้</li>
                                <li><strong>System error 53 หรือ 67</strong>: พอร์ต 445 ถูกปิด หรือชื่อแชร์ผิด</li>
                                <li><strong>เพิ่งเพิ่มคนเข้ากลุ่มแล้วยังเข้าไม่ได้</strong>: ตัดการเชื่อมต่อแล้วต่อใหม่ สิทธิ์ตรวจตอนเริ่มต่อ</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>NFS สำหรับ client01 (40 นาที)</strong>
                        <p>สร้างโฟลเดอร์แยกจากของ Samba ให้ client01 เก็บไฟล์ ใช้เฉพาะ NFSv4 จึงเปิดพอร์ตเดียว:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo apt install nfs-kernel-server
sudo mkdir -p /srv/data/nfs /etc/nfs.conf.d
sudo chown sysadmin:sysadmin /srv/data/nfs
sudo cp ~/unit10-lab/nfs-lab.conf /etc/nfs.conf.d/lab.conf
cat /etc/nfs.conf.d/lab.conf
sudo nano /etc/exports</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เพิ่มท้าย /etc/exports</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>/srv/data/nfs 192.168.10.50(rw,sync,no_subtree_check)</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo systemctl restart nfs-server
sudo exportfs -ra
sudo exportfs -v
sudo cat /proc/fs/nfsd/versions
sudo systemctl mask --now rpcbind.service rpcbind.socket
sudo ufw allow in on ens33 to any port 2049 proto tcp comment 'NFS LAB'</pre>
</div>
                        <p>ต้องเห็น <code class="inline-code">root_squash</code> แม้ไม่ได้เขียนไว้ และ <code class="inline-code">-3 +4</code> คือปิดรุ่น 3 แล้ว <strong>ห้ามเว้นวรรคก่อนวงเล็บ</strong>ใน exports: <code class="inline-code">192.168.10.50 (rw)</code> แปลว่าให้ทุกเครื่องเขียนได้</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo apt install nfs-common
sudo mkdir -p /mnt/nfs
sudo mount -t nfs4 server01.vecskill.ovec:/srv/data/nfs /mnt/nfs
df -hT /mnt/nfs
touch /mnt/nfs/me.txt
sudo touch /mnt/nfs/root.txt</pre>
</div>
                        <p>root ของ client01 ต้องได้ <code class="inline-code">Permission denied</code> เพราะกลายเป็น <code class="inline-code">nobody</code> คราวนี้<strong>ปลอมเป็น somchai</strong> โดยไม่รู้รหัสผ่าน (ใช้ UID ของ somchai จาก <code class="inline-code">id somchai</code> บน server01):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo chmod 1777 /srv/data/nfs</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo setpriv --reuid=1001 --regid=1001 --clear-groups touch /mnt/nfs/fake.txt</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ls -l /srv/data/nfs
sudo rm /srv/data/nfs/fake.txt
sudo chmod 755 /srv/data/nfs</pre>
</div>
                        <p><code class="inline-code">fake.txt</code> เป็นของ <strong>somchai</strong> ทั้งที่ somchai ไม่ได้ทำ นี่คือเหตุที่ไม่แชร์ฝ่ายขายผ่าน NFS ให้เครื่องของผู้ใช้ ตั้งให้ต่ออัตโนมัติ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เพิ่มท้าย /etc/fstab ของ client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>server01.vecskill.ovec:/srv/data/nfs /mnt/nfs nfs4 nofail,x-systemd.automount 0 0</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">client01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo umount /mnt/nfs
sudo systemctl daemon-reload
sudo systemctl restart remote-fs.target
sudo reboot</pre>
</div>
                        <p>เข้าใหม่แล้ว <code class="inline-code">ls /mnt/sales /mnt/nfs</code> ต้องเห็นไฟล์ทั้งสองแชร์</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong><code class="inline-code">access denied by server while mounting</code></strong>: IP ใน exports ไม่ตรง หรือยังไม่ได้ <code class="inline-code">exportfs -ra</code></li>
                                <li><strong>mount ค้างนาน</strong>: UFW ยังไม่เปิด 2049</li>
                                <li><strong><code class="inline-code">showmount -e</code> ไม่ได้ผล</strong>: ถูกต้องแล้ว คำสั่งนี้ใช้บริการของ NFSv3 ที่ปิดไป ใช้ <code class="inline-code">exportfs -v</code> บนแม่ข่ายแทน</li>
                            </ul>
                        </div>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://www.server-world.info/en/note?os=Ubuntu_26.04&amp;p=nfs&amp;f=2" target="_blank" rel="noopener">Configure NFS Client จาก server-world.info</a> (ภาษาอังกฤษ)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>แก้ปัญหา: โฟลเดอร์ที่แชร์ใช้ไม่ได้ (40 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd ~/unit10-lab
sudo bash break-share.sh random</pre>
</div>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>client01: ลอง <code class="inline-code">smbclient</code> ด้วย somchai <strong>และ anan</strong> แล้วลอง <code class="inline-code">ls /mnt/nfs</code> เสียทุกคน คนเดียว หรือเฉพาะ NFS</li>
                            <li>อ่านข้อความแล้วบอกว่าติดที่ชั้นใด</li>
                            <li>server01: <code class="inline-code">testparm -s</code>, <code class="inline-code">id somchai</code>, <code class="inline-code">sudo ls -ld /srv/data/share/sales</code>, <code class="inline-code">sudo exportfs -v</code>, <code class="inline-code">sudo grep -rh sales /var/log/samba/ | tail</code></li>
                        </ol>
                        <p>ทำให้ครบโดยใช้เลข <code class="inline-code">1</code> ถึง <code class="inline-code">4</code> แทน <code class="inline-code">random</code></p>
                        <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:10px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ดูเฉลยหลังแก้ได้แล้ว</summary>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>แบบที่ 1 หลุดจากกลุ่ม</strong>: somchai ได้ <code class="inline-code">tree connect failed: NT_STATUS_ACCESS_DENIED</code> แต่ anan ใช้ได้ แก้ด้วย <code class="inline-code">sudo usermod -aG sales somchai</code> แล้วต่อใหม่</li>
                            <li><strong>แบบที่ 2 path ผิด</strong>: ทุกคนได้ <code class="inline-code">NT_STATUS_BAD_NETWORK_NAME</code> Log มี <code class="inline-code">canonicalize_connect_path failed ... path /srv/data/shares/sales</code> ส่วน <code class="inline-code">testparm</code> <strong>ไม่แจ้งเตือน</strong> เพราะตรวจเพียงรูปแบบ</li>
                            <li><strong>แบบที่ 3 สิทธิ์ Linux</strong>: ต่อแชร์ได้แต่ <code class="inline-code">NT_STATUS_ACCESS_DENIED listing</code> กลุ่มไม่มีสิทธิ์ที่โฟลเดอร์ แก้ด้วย <code class="inline-code">sudo chmod 2770 /srv/data/share/sales</code> <strong>ไม่ใช่ 777</strong></li>
                            <li><strong>แบบที่ 4 exports</strong>: Samba ปกติ แต่ NFS ได้ <code class="inline-code">Stale file handle</code> หรือ <code class="inline-code">access denied by server</code> IP ใน exports เป็น .51 แก้แล้ว <code class="inline-code">sudo exportfs -ra</code></li>
                        </ul>
                        </details>
                        <p>จบแล้วคืนค่าด้วย <code class="inline-code">sudo bash break-share.sh restore</code></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>เสริม: จัดการผ่าน Webmin และบันทึกงาน (25 นาที)</strong>
                        <p>Webmin จากหน่วยที่ 7 มีโมดูลของทั้งสองบริการ เปิดชั่วคราวแล้วเข้าผ่าน Tunnel:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">server01</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo systemctl start webmin</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh -L 10000:localhost:10000 server01</pre>
</div>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>เปิด <code class="inline-code">https://localhost:10000</code> กด <strong>Refresh Modules</strong> ถ้ายังไม่เห็นโมดูล แล้วหา <strong>Samba Windows File Sharing</strong> และ <strong>NFS Exports</strong></li>
                            <li>หาแชร์ <code class="inline-code">sales</code> ว่าหน้าเว็บแสดงค่า <code class="inline-code">valid users</code> และ <code class="inline-code">write list</code> ไว้ที่ใด</li>
                            <li>แก้ comment ของ <code class="inline-code">public</code> บันทึก แล้วเทียบกับไฟล์ <code class="inline-code">/etc/samba/smb.conf</code></li>
                            <li>ปิดเมื่อเลิกใช้: <code class="inline-code">sudo systemctl stop webmin</code></li>
                        </ol>
                        <p>ปิดเครื่อง ทำ Snapshot ชื่อ <code class="inline-code">10-file-sharing</code> แล้วเปิดใหม่ เพิ่มตารางสิทธิ์ของแชร์ รายการ exports และพอร์ตที่เปิดใน <code class="inline-code">server01.md</code></p>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://www.samba.org/samba/docs/current/man-html/smb.conf.5.html" target="_blank" rel="noopener">คู่มือ smb.conf จากผู้พัฒนา Samba</a> (ภาษาอังกฤษ)</p>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">smb.conf ให้ somchai เขียนได้ แต่ยังเขียนไม่ได้ ควรตรวจอะไรต่อ</summary><p style="margin:8px 0 0;">สิทธิ์และ ACL ของโฟลเดอร์ใน Linux เพราะผลที่ได้คือสิทธิ์ของชั้นที่เข้มกว่า</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมต้องรัน smbpasswd -a ทั้งที่ผู้ใช้มีรหัสผ่าน Linux แล้ว</summary><p style="margin:8px 0 0;">Samba เก็บค่าแฮชรหัสผ่านแยกในรูปแบบที่ SMB ใช้ จึงใช้ค่าใน /etc/shadow ไม่ได้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">root_squash ป้องกันอะไร และไม่ป้องกันอะไร</summary><p style="margin:8px 0 0;">ป้องกัน root ของเครื่องลูกไม่ให้เป็น root บนแชร์ แต่ไม่ป้องกันการใช้ UID ของผู้ใช้อื่น</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">192.168.10.50 (rw) ใน exports ผิดอย่างไร</summary><p style="margin:8px 0 0;">มีเว้นวรรค จึงแปลว่าทุกเครื่องได้สิทธิ์ rw ส่วน 192.168.10.50 ได้ค่าเริ่มต้น</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมเก็บรหัสผ่านใน /root/sales.cred แทน /etc/fstab</summary><p style="margin:8px 0 0;">ผู้ใช้ทุกคนอ่าน /etc/fstab ได้ ส่วนไฟล์ credentials ตั้งเป็น 600 ให้ root อ่านได้คนเดียว</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ถังขยะของ Samba แทนการสำรองข้อมูลได้หรือไม่</summary><p style="margin:8px 0 0;">ไม่ได้ อยู่ในดิสก์เดียวกัน และไม่ช่วยเมื่อไฟล์ถูกเขียนทับหรือถูกเข้ารหัสโดยมัลแวร์</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 10: แม่ข่ายไฟล์ของบริษัท</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานรายบุคคล ส่งก่อนเรียนสัปดาห์ที่ 12:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>เพิ่มแชร์ <code class="inline-code">it</code></strong> ให้กลุ่ม it เขียนได้ กลุ่มอื่นเข้าไม่ได้ พร้อมอธิบายค่าที่ใช้</li>
                    <li><strong>ตารางทดสอบ</strong> ผู้ใช้ 3 คน กับแชร์ 4 แชร์: ผลที่คาด ผลจริง และข้อความที่ได้</li>
                    <li><strong>หลักฐานการต่อถาวร</strong> บน client01 หลัง reboot ทั้ง SMB และ NFS (ปิดบังรหัสผ่าน)</li>
                    <li><strong>ข้อเสนอ</strong>: แผนกกราฟิกใช้ Windows 5 เครื่อง และแม่ข่ายเว็บ Ubuntu 2 เครื่อง ควรใช้ SMB หรือ NFS ที่ใด เพราะเหตุใด</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 10 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• แชร์ it ถูกต้องทั้งสองชั้นสิทธิ์ (3 คะแนน)</li>
                    <li>• ตารางทดสอบครบทั้งกรณีเข้าได้และเข้าไม่ได้ (3 คะแนน)</li>
                    <li>• ต่อถาวรได้หลัง reboot และรหัสผ่านไม่เปิดเผย (2 คะแนน)</li>
                    <li>• เลือก SMB หรือ NFS พร้อมเหตุผลด้านความปลอดภัย (2 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="assets/js/practice-kit.js?v=<?php echo filemtime(__DIR__ . "/assets/js/practice-kit.js"); ?>"></script>
    <script src="assets/js/share-practice.js?v=<?php echo filemtime(__DIR__ . "/assets/js/share-practice.js"); ?>"></script>
</body>

</html>
