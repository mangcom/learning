<?php
$base_dir = "../"; // ถอยกลับ 1 ชั้นเพื่อไปหาโฟลเดอร์หลัก
$active_nav = "server"; // เปิดสถานะเมนูที่วิชา Server Linux
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน้าหลักวิชา: ระบบปฏิบัติการเครื่องแม่ข่าย (Network Operating System for Server)</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <?php include '../components/navbar.php'; ?>

    <!-- <div class="page-header"> -->
    <div class="page-header" style="background-color: var(--secondary); color: var(--white); padding: 40px 0;">
        <div class="container">
            <span class="course-code">💻 รหัสวิชา: 31901-2002 | หลักสูตร ปวส. กลุ่มสมรรถนะวิชาชีพพื้นฐาน</span>
            <h2>ระบบปฏิบัติการเครื่องแม่ข่าย</h2>
            <p>(Network Operating System for Server) | ปฏิบัติจริงบน Ubuntu Server 26.04 LTS</p>

            <button id="openSpecsBtn" class="btn-course-specs" style="margin-top: 15px;">📄 ดูข้อมูลโครงสร้างหลักสูตรและแผนฐานสมรรถนะ</button>
        </div>
    </div>

    <div class="container">
        <div class="course-stats-grid">
            <div class="stat-card">
                <h3>13</h3>
                <p>หน่วยการเรียนรู้ + โครงงาน</p>
            </div>
            <div class="stat-card">
                <h3>15+1</h3>
                <p>สัปดาห์เรียน + สอบ</p>
            </div>
            <div class="stat-card">
                <h3>75</h3>
                <p>ชั่วโมงเรียนรวม (ป) 60 (ท) 15</p>
            </div>
            <div class="stat-card">
                <h3>3</h3>
                <p>หน่วยกิต (1-4-3)</p>
            </div>
        </div>

        <div class="main-content-layout" style="margin-bottom: 40px;">

            <div class="units-column">
                <h3 class="section-title">📂 แผนการจัดการเรียนรู้รายสัปดาห์ (สัปดาห์ที่ 1 - 15)</h3>
                <div class="units-area">

                    <div class="unit-card">
                        <span class="unit-badge">หน่วยเสริม | ใช้ได้ทุกสัปดาห์</span>
                        <h4>ชุดคำสั่งที่ต้องใช้</h4>
                        <p><strong>สมรรถนะ:</strong> เลือกคำสั่งให้ตรงกับงาน และใช้แบบขั้นสูงได้</p>
                        <div class="unit-topics">
                            <span class="content-tag tag-theory">ทฤษฎี</span> <span>คลังคำสั่ง 14 หมวด: ไฟล์, ข้อความ, Process, tar, ดิสก์, สิทธิ์, แพ็กเกจ, บริการ, เครือข่าย</span><br>
                            <span class="content-tag tag-practice">ปฏิบัติ</span> <span>nano, vim, sed, awk, kill, tmux และไล่ปัญหาเครือข่าย</span>
                        </div>
                        <div class="unit-output"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong>ไม่มีใบงาน ใช้ฝึกและเปิดค้น</strong></div>
                        <div class="unit-enter">
                            <a href="commands.php" class="btn-study">เข้าสู่เนื้อหาหน่วยเสริม ➔</a>
                        </div>
                    </div>

                    <div class="unit-card">
                        <span class="unit-badge">สัปดาห์ที่ 1</span>
                        <h4>หน่วยที่ 1: ระบบปฏิบัติการเครื่องแม่ข่ายและการติดตั้ง</h4>
                        <p><strong>สมรรถนะ:</strong> ติดตั้ง Ubuntu Server และเข้าใช้ผ่าน SSH ได้</p>
                        <div class="unit-topics">
                            <span class="content-tag tag-theory">ทฤษฎี</span> <span>บทบาทเครื่องแม่ข่าย, NOS, รุ่น LTS, Hypervisor, เครือข่ายของ VM</span><br>
                            <span class="content-tag tag-practice">ปฏิบัติ</span> <span>ติดตั้ง Ubuntu Server 26.04 LTS บน VMware, ขยายดิสก์, เข้าด้วย SSH, Snapshot</span>
                        </div>
                        <div class="unit-output"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong>เครื่องแม่ข่ายพร้อมใช้และบันทึกประจำเครื่อง</strong></div>
                        <div class="unit-enter">
                            <a href="unit1.php" class="btn-study">เข้าสู่เนื้อหาหน่วยที่ 1 ➔</a>
                        </div>
                    </div>

                    <div class="unit-card">
                        <span class="unit-badge">สัปดาห์ที่ 2</span>
                        <h4>หน่วยที่ 2: คำสั่งพื้นฐานและระบบไฟล์</h4>
                        <p><strong>สมรรถนะ:</strong> จัดการไฟล์และวิเคราะห์ Log ด้วยคำสั่งได้</p>
                        <div class="unit-topics">
                            <span class="content-tag tag-theory">ทฤษฎี</span> <span>Shell, โครงสร้างระบบไฟล์ (FHS), stdin/stdout/stderr</span><br>
                            <span class="content-tag tag-practice">ปฏิบัติ</span> <span>จัดการไฟล์, nano, วิเคราะห์ Log ด้วย Pipe, tar, เพิ่มดิสก์และกู้เครื่องที่ fstab ผิด</span>
                        </div>
                        <div class="unit-output"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong>รายงานวิเคราะห์ Log และดิสก์ข้อมูล</strong></div>
                        <div class="unit-enter">
                            <a href="unit2.php" class="btn-study">เข้าสู่เนื้อหาหน่วยที่ 2 ➔</a>
                        </div>
                    </div>

                    <div class="unit-card">
                        <span class="unit-badge">สัปดาห์ที่ 3</span>
                        <h4>หน่วยที่ 3: ผู้ใช้ กลุ่ม และสิทธิ์</h4>
                        <p><strong>สมรรถนะ:</strong> กำหนดผู้ใช้ กลุ่ม และสิทธิ์ตามหน้าที่ได้</p>
                        <div class="unit-topics">
                            <span class="content-tag tag-theory">ทฤษฎี</span> <span>UID/GID, สิทธิ์ rwx, หลักสิทธิ์เท่าที่จำเป็น</span><br>
                            <span class="content-tag tag-practice">ปฏิบัติ</span> <span>สร้างผู้ใช้ตามแผนก, โฟลเดอร์กลุ่มด้วย SGID, ACL, sudo</span>
                        </div>
                        <div class="unit-output"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong>ระบบสิทธิ์ของบริษัทที่ตรวจสอบได้</strong></div>
                        <div class="unit-enter">
                            <a href="unit3.php" class="btn-study">เข้าสู่เนื้อหาหน่วยที่ 3 ➔</a>
                        </div>
                    </div>

                    <div class="unit-card">
                        <span class="unit-badge">สัปดาห์ที่ 4</span>
                        <h4>หน่วยที่ 4: การตั้งค่าพื้นฐาน แพ็กเกจ และบริการ</h4>
                        <p><strong>สมรรถนะ:</strong> ตั้งค่าเครือข่าย แพ็กเกจ และบริการของเครื่องได้</p>
                        <div class="unit-topics">
                            <span class="content-tag tag-theory">ทฤษฎี</span> <span>IP/Subnet/Gateway, Repository, Dependency, systemd</span><br>
                            <span class="content-tag tag-practice">ปฏิบัติ</span> <span>Netplan, hostname, เวลา, apt, systemctl, journalctl | เสริม: Cockpit</span>
                        </div>
                        <div class="unit-output"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong>บริการที่เปิดเองหลังเปิดเครื่องและตรวจสอบได้</strong></div>
                        <div class="unit-enter">
                            <a href="unit4.php" class="btn-study">เข้าสู่เนื้อหาหน่วยที่ 4 ➔</a>
                        </div>
                    </div>

                    <div class="unit-card">
                        <span class="unit-badge">สัปดาห์ที่ 5</span>
                        <h4>หน่วยที่ 5: การควบคุมระยะไกลและ Firewall</h4>
                        <p><strong>สมรรถนะ:</strong> เข้าเครื่องจากระยะไกลและจำกัดการเข้าถึงอย่างปลอดภัยได้</p>
                        <div class="unit-topics">
                            <span class="content-tag tag-theory">ทฤษฎี</span> <span>กุญแจสาธารณะและส่วนตัว, พอร์ต, กฎแบบปฏิเสธไว้ก่อน</span><br>
                            <span class="content-tag tag-practice">ปฏิบัติ</span> <span>OpenSSH, กุญแจ SSH, SFTP, UFW, Fail2ban | เสริม: WinSCP</span>
                        </div>
                        <div class="unit-output"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong>นโยบายการเข้าถึงเครื่องแม่ข่าย</strong></div>
                        <div class="unit-enter">
                            <a href="unit5.php" class="btn-study">เข้าสู่เนื้อหาหน่วยที่ 5 ➔</a>
                        </div>
                    </div>

                    <div class="unit-card">
                        <span class="unit-badge">สัปดาห์ที่ 6</span>
                        <h4>หน่วยที่ 6: DHCP Server</h4>
                        <p><strong>สมรรถนะ:</strong> แจก IP ในวงที่กำหนดและหาสาเหตุที่ลูกข่ายไม่ได้ IP ได้</p>
                        <div class="unit-topics">
                            <span class="content-tag tag-theory">ทฤษฎี</span> <span>กระบวนการ DORA, Scope, Lease</span><br>
                            <span class="content-tag tag-practice">ปฏิบัติ</span> <span>Kea, จอง IP, ทดสอบจากเครื่องลูกข่าย, ดูแพ็กเก็ตด้วย tcpdump, NAT</span>
                        </div>
                        <div class="unit-output"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong>แผนแจก IP ของบริษัท</strong></div>
                        <div class="unit-enter">
                            <a href="unit6.php" class="btn-study">เข้าสู่เนื้อหาหน่วยที่ 6 ➔</a>
                        </div>
                    </div>

                    <div class="unit-card">
                        <span class="unit-badge">สัปดาห์ที่ 7</span>
                        <h4>หน่วยที่ 7: DNS Server</h4>
                        <p><strong>สมรรถนะ:</strong> สร้าง Zone และตรวจการแปลงชื่อได้</p>
                        <div class="unit-topics">
                            <span class="content-tag tag-theory">ทฤษฎี</span> <span>ลำดับชั้น DNS, Zone, ชนิดของ Record, Cache</span><br>
                            <span class="content-tag tag-practice">ปฏิบัติ</span> <span>BIND 9, Forward และ Reverse Zone, Forwarder, dig | เสริม: Webmin, Technitium DNS</span>
                        </div>
                        <div class="unit-output"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong>DNS ภายในของบริษัท</strong></div>
                        <div class="unit-enter">
                            <a href="unit7.php" class="btn-study">เข้าสู่เนื้อหาหน่วยที่ 7 ➔</a>
                        </div>
                    </div>

                    <div class="unit-card">
                        <span class="unit-badge">สัปดาห์ที่ 9</span>
                        <h4>หน่วยที่ 8: Web Server และ SSL Certificate</h4>
                        <p><strong>สมรรถนะ:</strong> ให้บริการหลายเว็บในเครื่องเดียวผ่าน HTTPS ได้</p>
                        <div class="unit-topics">
                            <span class="content-tag tag-theory">ทฤษฎี</span> <span>HTTP/HTTPS, Virtual Host, ใบรับรองและ CA</span><br>
                            <span class="content-tag tag-practice">ปฏิบัติ</span> <span>Virtual Host ด้วย Nginx และ Apache, Reverse Proxy, HTTPS, Caddy, Nginx Proxy Manager, อ่าน Log</span>
                        </div>
                        <div class="unit-output"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong>เว็บของบริษัทพร้อม HTTPS</strong></div>
                        <div class="unit-enter">
                            <a href="unit8.php" class="btn-study">เข้าสู่เนื้อหาหน่วยที่ 8 ➔</a>
                        </div>
                    </div>

                    <div class="unit-card">
                        <span class="unit-badge">สัปดาห์ที่ 10</span>
                        <h4>หน่วยที่ 9: Database Server</h4>
                        <p><strong>สมรรถนะ:</strong> ติดตั้งฐานข้อมูล กำหนดสิทธิ์ สำรอง และกู้คืนได้</p>
                        <div class="unit-topics">
                            <span class="content-tag tag-theory">ทฤษฎี</span> <span>RDBMS, ผู้ใช้และสิทธิ์ในฐานข้อมูล, การสำรอง</span><br>
                            <span class="content-tag tag-practice">ปฏิบัติ</span> <span>MariaDB, PostgreSQL, สำรองและกู้คืน | หน้าเว็บ: phpMyAdmin, pgAdmin</span>
                        </div>
                        <div class="unit-output"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong>ฐานข้อมูลที่จำกัดสิทธิ์และกู้คืนได้</strong></div>
                        <div class="unit-enter">
                            <a href="unit9.php" class="btn-study">เข้าสู่เนื้อหาหน่วยที่ 9 ➔</a>
                        </div>
                    </div>

                    <div class="unit-card">
                        <span class="unit-badge">สัปดาห์ที่ 11</span>
                        <h4>หน่วยที่ 10: File and Resource Sharing Server</h4>
                        <p><strong>สมรรถนะ:</strong> แชร์ไฟล์ตามแผนกให้ Windows และ Linux ใช้ร่วมกันได้</p>
                        <div class="unit-topics">
                            <span class="content-tag tag-theory">ทฤษฎี</span> <span>SMB เทียบ NFS, สิทธิ์ของแชร์และไฟล์</span><br>
                            <span class="content-tag tag-practice">ปฏิบัติ</span> <span>Samba แยกแผนก, ต่อไดรฟ์จาก Windows, NFS | เสริม: Webmin</span>
                        </div>
                        <div class="unit-output"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong>แม่ข่ายไฟล์ของบริษัท</strong></div>
                        <div class="unit-enter">
                            <a href="unit10.php" class="btn-study">เข้าสู่เนื้อหาหน่วยที่ 10 ➔</a>
                        </div>
                    </div>

                    <div class="unit-card">
                        <span class="unit-badge">สัปดาห์ที่ 12</span>
                        <h4>หน่วยที่ 11: Proxy และ AAA Server</h4>
                        <p><strong>สมรรถนะ:</strong> ควบคุมการใช้เว็บและยืนยันตัวตนผู้ใช้จากส่วนกลางได้</p>
                        <div class="unit-topics">
                            <span class="content-tag tag-theory">ทฤษฎี</span> <span>Forward และ Reverse Proxy, AAA, RADIUS</span><br>
                            <span class="content-tag tag-practice">ปฏิบัติ</span> <span>Squid จำกัดเว็บและเวลา, FreeRADIUS | เสริม: SARG, daloRADIUS</span>
                        </div>
                        <div class="unit-output"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong>Proxy ขององค์กรพร้อมรายงานการใช้งาน</strong></div>
                        <div class="unit-enter">
                            <a href="unit11.php" class="btn-study">เข้าสู่เนื้อหาหน่วยที่ 11 ➔</a>
                        </div>
                    </div>

                    <div class="unit-card">
                        <span class="unit-badge">สัปดาห์ที่ 13</span>
                        <h4>หน่วยที่ 12: Container และ IoT Platform</h4>
                        <p><strong>สมรรถนะ:</strong> ให้บริการด้วย Container และรับส่งข้อมูล IoT ได้</p>
                        <div class="unit-topics">
                            <span class="content-tag tag-theory">ทฤษฎี</span> <span>VM เทียบ Container, Image, Volume, MQTT</span><br>
                            <span class="content-tag tag-practice">ปฏิบัติ</span> <span>Docker, Compose, Mosquitto, Node-RED | เสริม: EMQX, Portainer</span>
                        </div>
                        <div class="unit-output"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong>ระบบ IoT สองห้อง</strong></div>
                        <div class="unit-enter">
                            <a href="unit12.php" class="btn-study">เข้าสู่เนื้อหาหน่วยที่ 12 ➔</a>
                        </div>
                    </div>

                    <div class="unit-card">
                        <span class="unit-badge">สัปดาห์ที่ 14</span>
                        <h4>หน่วยที่ 13: สคริปต์และการดูแลระบบ</h4>
                        <p><strong>สมรรถนะ:</strong> สำรอง กู้คืน และเฝ้าดูระบบโดยอัตโนมัติได้</p>
                        <div class="unit-topics">
                            <span class="content-tag tag-theory">ทฤษฎี</span> <span>Bash, Exit code, หลักสำรอง 3-2-1</span><br>
                            <span class="content-tag tag-practice">ปฏิบัติ</span> <span>สคริปต์สำรองข้อมูล, cron, systemd timer, rsync, Prometheus, ซ้อมกู้คืน | เสริม: Grafana</span>
                        </div>
                        <div class="unit-output"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong>คู่มือกู้คืน server01</strong></div>
                        <div class="unit-enter">
                            <a href="unit13.php" class="btn-study">เข้าสู่เนื้อหาหน่วยที่ 13 ➔</a>
                        </div>
                    </div>

                    <div class="unit-card">
                        <span class="unit-badge">สัปดาห์ที่ 15</span>
                        <h4>โครงงานและนำเสนอ</h4>
                        <p><strong>สมรรถนะ:</strong> ใช้ทุกบริการร่วมกันเป็นระบบเดียวและแก้เหตุเสียได้</p>
                        <div class="unit-topics">
                            <span class="content-tag tag-practice">ปฏิบัติ</span> <span>ระบบเครื่องแม่ข่ายขององค์กรขนาดเล็ก ทำเป็นทีม และแก้เหตุเสียต่อหน้ากรรมการ</span>
                        </div>
                        <div class="unit-output"><span class="content-tag tag-output">สิ่งส่งมอบ</span> <strong>ระบบที่ใช้งานได้ ผังเครือข่าย และคู่มือ</strong></div>
                        <div class="unit-enter">
                            <a href="final-project.php" class="btn-study">ดูรายละเอียดโครงงาน ➔</a>
                        </div>
                    </div>

                </div>
            </div>

            <div class="sidebar-column">
                <div class="course-sidebar">

                    <div class="right-sidebar-box pre-requisite" style="border-left: 4px solid #3b82f6;">
                        <h3>🖥️ สภาพแวดล้อมห้องแล็บขั้นต่ำ</h3>
                        <ul style="list-style: none; padding-left: 0; font-size: 0.9rem; line-height: 1.6;">
                            <li style="margin-bottom:8px;">📌 <strong>ฮาร์ดแวร์:</strong> Core i5/Ryzen 5 | RAM 8 GB ขึ้นไป (แนะนำ 16 GB) | ที่ว่างบน SSD 60 GB ขึ้นไป</li>
                            <li style="margin-bottom:8px;">📌 <strong>ตัวจำลองระบบ:</strong> VMware Workstation Pro 26H1 เป็นหลัก ใช้ VirtualBox, Proxmox VE หรือเครื่องจริงแทนได้</li>
                            <li style="margin-bottom:8px;">📌 <strong>ระบบปฏิบัติการ:</strong> Ubuntu Server 26.04 LTS</li>
                            <li style="margin-bottom:8px;">📌 <strong>เครื่องไคลเอนต์ทดสอบ:</strong> Windows 11</li>
                            <li>📌 <strong>โปรแกรมควบคุมย่อย:</strong> OpenSSH ใน Windows, VS Code, WinSCP</li>
                        </ul>
                    </div>

                    <div class="right-sidebar-box">
                        <h3 class="section-title">📊 สัดส่วนการวัดผลสัมฤทธิ์รายวิชา</h3>
                        <p style="font-size:0.9rem; color:#475569; margin-bottom:15px;">การประเมินเพื่อวัดสมรรถนะผู้เรียนตามมาตรฐานสถาบันคุณวุฒิวิชาชีพ แบ่งสัดส่วนออกเป็นดังนี้:</p>

                        <table class="grading-table" style="width:100%; border-collapse:collapse; font-size:0.9rem;">
                            <tr style="background:#f8fafc; border-bottom:2px solid #e2e8f0;">
                                <th style="padding:10px; text-align:left; color:#0f172a;">ส่วนประกอบการวัดผล</th>
                                <th style="padding:10px; text-align:right; color:#0f172a;">ร้อยละ</th>
                            </tr>
                            <tr style="border-bottom:1px solid #f1f5f9;">
                                <td style="padding:10px; color:#475569;">🛠️ 1. งานปฏิบัติการประจำสัปดาห์ (Lab)</td>
                                <td style="padding:10px; text-align:right; font-weight:bold; color:#2563eb;">40%</td>
                            </tr>
                            <tr style="border-bottom:1px solid #f1f5f9;">
                                <td style="padding:10px; color:#475569;">📝 2. ใบงานวิเคราะห์สรุป (Assignment)</td>
                                <td style="padding:10px; text-align:right; font-weight:bold; color:#2563eb;">10%</td>
                            </tr>
                            <tr style="border-bottom:1px solid #f1f5f9;">
                                <td style="padding:10px; color:#475569;">✍️ 3. การทดสอบย่อยภาคทฤษฎี (Quiz)</td>
                                <td style="padding:10px; text-align:right; font-weight:bold; color:#2563eb;">10%</td>
                            </tr>
                            <tr style="border-bottom:1px solid #f1f5f9;">
                                <td style="padding:10px; color:#475569;">💻 4. สอบเก็บคะแนนปฏิบัติการกลางภาค</td>
                                <td style="padding:10px; text-align:right; font-weight:bold; color:#2563eb;">15%</td>
                            </tr>
                            <tr style="border-bottom:1px solid #f1f5f9;">
                                <td style="padding:10px; color:#475569;">🚀 5. โครงงานสถาปัตยกรรมระบบองค์กรจำลอง</td>
                                <td style="padding:10px; text-align:right; font-weight:bold; color:#2563eb;">25%</td>
                            </tr>
                            <tr style="background:#f1f5f9;">
                                <td style="padding:10px; font-weight:bold; color:#0f172a;">คะแนนประเมินรวมทั้งสิ้น</td>
                                <td style="padding:10px; text-align:right; font-weight:bold; color:#0f172a;">100%</td>
                            </tr>
                        </table>

                        <div style="margin-top:20px; background:#fef3c7; border-left:4px solid #d97706; padding:12px; border-radius:4px; font-size:0.85rem; color:#78350f;">
                            💡 <strong>แนวทางเชิงวิชาชีพ:</strong> รายวิชานี้ขับเคลื่อนด้วยกลไก <em>Scenario-Based Learning</em> และฝึกทักษะการวิเคราะห์ปัญหาหน้างานจริง (System Troubleshooting) เพื่อสร้างแอดมินระบบที่มีทักษะตรงความต้องการจริงในภาคอุตสาหกรรม
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div id="specsModal" class="custom-modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h4>📄 เอกสารข้อกำหนดหลักสูตรฐานสมรรถนะรายวิชา</h4>
                    <span class="close-modal-btn">&times;</span>
                </div>
                <div class="modal-body">
                    <table class="info-meta-table">
                        <tr>
                            <td><strong>รายวิชา:</strong></td>
                            <td>ระบบปฏิบัติการเครื่องแม่ข่าย <br> (Network Operating System for Server)</td>
                        </tr>
                        <tr>
                            <td><strong>รหัสวิชา:</strong></td>
                            <td>31901-2002 (โครงสร้างเวลาเรียน 1 - 4 - 3)</td>
                        </tr>
                        <tr>
                            <td><strong>กลุ่มสมรรถนะ:</strong></td>
                            <td>วิชาชีพเฉพาะ (กลุ่มสมรรถนะวิชาชีพพื้นฐาน) | <strong>หมวดวิชา:</strong> วิชาชีพ</td>
                        </tr>
                        <tr>
                            <td><strong>สาขาวิชา:</strong></td>
                            <td>เทคโนโลยีสารสนเทศ | <strong>กลุ่มอาชีพ:</strong> ซอฟต์แวร์และการประยุกต์</td>
                        </tr>
                        <tr>
                            <td><strong>ประเภทวิชา:</strong></td>
                            <td>อุตสาหกรรมดิจิทัลและเทคโนโลยีสารสนเทศ</td>
                        </tr>
                        <tr>
                            <td><strong>หลักสูตร:</strong></td>
                            <td>ประกาศนียบัตรวิชาชีพชั้นสูง (ปวส.) พุทธศักราช 2567</td>
                        </tr>
                        <tr>
                            <td><strong>ผู้สอนวิเคราะห์:</strong></td>
                            <td>นายพรชัย ตุ่นแก้ว วิทยฐานะ ชำนาญการ ประจำแผนกวิชา เทคโนโลยีสารสนเทศ</td>
                        </tr>
                        <tr>
                            <td><strong>กลุ่มเป้าหมาย:</strong></td>
                            <td>ผู้เรียนชั้น ปวส. 1 แผนกวิชา เทคโนโลยีสารสนเทศ (ภาคเรียนที่ 1 ปีการศึกษา 2569)</td>
                        </tr>
                        <tr>
                            <td><strong>สถานศึกษา:</strong></td>
                            <td>วิทยาลัยพณิชยการบางนา สถาบันการอาชีวศึกษากรุงเทพมหานคร สำนักงานคณะกรรมการการอาชีวศึกษา กระทรวงศึกษาธิการ</td>
                        </tr>
                        <tr>
                            <td><strong>อ้างอิงมาตรฐานวิชาชีพ:</strong></td>
                            <td>มาตรฐานอาชีพ สถาบันคุณวุฒิวิชาชีพ รหัส 40106 อาชีพช่างสนับสนุนด้านเทคนิค ระดับ 5</td>
                        </tr>
                    </table>

                    <div class="spec-section-box">
                        <h5>🎯 ผลลัพธ์การเรียนรู้ระดับรายวิชา (Course Learning Outcome)</h5>
                        <p>ติดตั้งและสนับสนุนด้านเทคนิค เพื่อการใช้งานคอมพิวเตอร์แม่ข่ายด้านระบบสารสนเทศและระบบเครือข่ายตามหลักการ ด้วยความละเอียดรอบคอบ รับผิดชอบ การสื่อสาร การคิดเชิงนวัตกรรมและการทำงานเป็นทีม</p>
                    </div>

                    <div class="spec-section-box">
                        <h5>🎯 จุดประสงค์รายวิชา </h5>
                        <div><strong>เพื่อให้:</strong> </div>
                        <ol>
                            <li>เข้าใจเกี่ยวกับการติดตั้ง การใช้งานระบบปฏิบัติการเครื่องแม่ข่ายและแพ็กเก็ต (Packet) ที่สนับสนุนการให้บริการในระบบเครือข่าย</li>
                            <li>มีทักษะในการติดตั้ง การใช้งานระบบปฏิบัติการเครื่องแม่ข่ายและแพ็กเก็ต (Packet) ที่สนับสนุนการให้บริการในระบบเครือข่าย</li>
                            <li>มีเจตคติและกิจนิสัยที่ดีในการปฏิบัติงานด้วยความละเอียดรอบคอบ รับผิดชอบ การสื่อสาร การคิดเชิงนวัตกรรมและการทำงานเป็นทีม</li>
                            <li>มีความสามารถประยุกต์ใช้ระบบปฏิบัติการเครื่องแม่ข่ายและแพ็กเก็ต (Packet) เพื่อให้บริการในระบบเครือข่าย</li>
                        </ol>
                    </div>

                    <div class="spec-section-box">
                        <h5>🎯 สมรรถนะประจำรายวิชา (Course Competency)</h5>
                        <ol>
                            <li>ประมวลความรู้เกี่ยวกับการติดตั้ง การใช้งานระบบปฏิบัติการเครื่องแม่ข่ายและแพ็กเก็ต (Packet) ที่สนับสนุนการให้บริการในระบบเครือข่ายตามหลักการ</li>
                            <li>ติดตั้งระบบปฏิบัติการเครื่องแม่ข่ายและแพ็กเก็ต (Packet) ที่สนับสนุนการให้บริการในระบบเครือข่ายตามขั้นตอน</li>
                            <li>ใช้งานระบบปฏิบัติการเครื่องแม่ข่ายตรงตามวัตถุประสงค์</li>
                            <li>ประยุกต์ใช้ระบบปฏิบัติการเครื่องแม่ข่ายและเลือกใช้แพ็กเก็ต (Packet) เพื่อให้บริการในระบบเครือข่าย</li>
                        </ol>
                    </div>

                    <div class="spec-section-box">
                        <h5>📖 คำอธิบายรายวิชา (Course Description)</h5>
                        <p style="text-indent: 40px; text-align: justify; line-height: 1.7;">
                            ศึกษาและปฏิบัติเกี่ยวกับ ระบบปฏิบัติการบนเครื่องแม่ข่าย (Network Operating System) การติดตั้งระบบปฏิบัติการบนเครื่องแม่ข่าย การตั้งค่าพื้นฐานบนระบบปฏิบัติการเครื่องแม่ข่าย การจัดการเกี่ยวกับรายละเอียดของผู้ใช้งาน การกำหนดสิทธิ์ใช้งาน การกำหนดการทำงานของ Firewall เบื้องต้น การควบคุมเครื่องแม่ข่ายระยะไกลผ่านเครือข่าย การติดตั้งและบริหารจัดการโปรแกรมในการให้บริการในรูปแบบต่าง ๆ ในระบบเครือข่าย ได้แก่ บริการด้านโดเมนเนม (DNS Server) บริการด้านเว็บ (Web Server) บริการด้านฐานข้อมูล (Database Server) บริการด้านการจัดสรรหมายเลขไอพี (DHCP Server) บริการด้านการแบ่งปันข้อมูลและทรัพยากร (File and Resource Sharing Server) บริการด้านการเป็นตัวกลาง (Proxy Server) บริการตรวจสอบยืนยันตัวตน (AAA Server) บริการด้าน Container Platform บริการด้าน IoT Platform การเขียนคำสั่งสคริปต์ การสร้างการเชื่อมต่อที่ปลอดภัย (SSL Certificate) และการให้บริการด้านอื่น ๆ ที่จำเป็น ติดตั้งและสนับสนุนด้านเทคนิคการใช้งานคอมพิวเตอร์เครื่องแม่ข่าย ด้านเครือข่ายและด้านระบบสารสนเทศให้ใช้งานได้ตามความต้องการของผู้ใช้
                        </p>
                    </div>

                    <div class="spec-section-box">
                        <h5>💡 แนวคิดและปรัชญาหลักประจำรายวิชา (Core Philosophy)</h5>
                        <p style="text-align: justify; line-height: 1.6;">
                            รายวิชานี้ตั้งเป้าหมายเพื่อให้ผู้เรียนตระหนักว่า <strong>"Server Operating System คือโครงสร้างพื้นฐานหลักของระบบสารสนเทศทั้งหมด"</strong> นักศึกษาจะไม่ได้ฝึกฝนเพียงแค่การจดจำชุดคำสั่งหรือขั้นตอนแบบท่องจำ แต่จะถูกผลักดันให้เข้าใจลึกซึ้งถึงกระบวนการทำงานขององค์กร การเชื่อมโยงโครงข่ายบริการความสัมพันธ์ระหว่าง Network Services ต่าง ๆ ระบบการรักษาความปลอดภัยขั้นรากฐาน และพัฒนาศักยภาพในการเป็นผู้แก้วิกฤตเชิงระบบ (System Troubleshooting) ที่ดีในอนาคต
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const modal = document.getElementById("specsModal");
                const btn = document.getElementById("openSpecsBtn");
                const span = document.getElementsByClassName("close-modal-btn")[0];

                btn.onclick = function() {
                    modal.style.display = "block";
                    document.body.style.overflow = "hidden";
                }
                span.onclick = function() {
                    modal.style.display = "none";
                    document.body.style.overflow = "auto";
                }
                window.onclick = function(event) {
                    if (event.target == modal) {
                        modal.style.display = "none";
                        document.body.style.overflow = "auto";
                    }
                }
            });
        </script>

        <script src="../assets/js/script.js"></script>
</body>

</html>