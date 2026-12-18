<?php
$base_dir = "../"; // ถอยกลับ 1 ชั้นเพื่อไปหาโฟลเดอร์หลัก
$active_nav = "devops"; // เปิดสถานะเมนูที่วิชา DevOps
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน้าหลักวิชา: การพัฒนาซอฟต์แวร์รูปแบบเดฟออฟส์ (DevOps Style Software Development)</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body style="background-color: #f8fafc;">

    <?php include '../components/navbar.php'; ?>

    <div class="page-header" style="background-color: #0f172a; color: var(--white); padding: 40px 0; border-bottom: 4px solid #7c3aed;">
        <div class="container">
            <span class="course-code" style="background: #7c3aed; color: #fff; padding: 4px 12px; border-radius: 4px; font-weight: 600; font-size: 0.85rem;">💻 รหัสวิชา: 31901-2008 | หลักสูตร ปวส. กลุ่มสมรรถนะวิชาชีพเฉพาะ</span>
            <h2 style="margin-top: 15px;">การพัฒนาซอฟต์แวร์รูปแบบเดฟออฟส์</h2>
            <p style="color: #c4b5fd;">(DevOps Style Software Development) | เรียนรู้ผ่านกลไก Project-Based DevOps</p>

            <button id="openSpecsBtn" class="btn-course-specs" style="margin-top: 15px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.3); color: #fff; padding: 8px 16px; border-radius: 6px; cursor: pointer; transition: 0.3s;">📄 ดูข้อมูลโครงสร้างหลักสูตรและแผนฐานสมรรถนะ</button>
        </div>
    </div>

    <div class="container">
        <div class="course-stats-grid">
            <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; text-align: center; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <h3 style="margin: 0; font-size: 2rem; color: #7c3aed;">12</h3>
                <p style="margin: 5px 0 0 0; color: #64748b; font-size: 0.9rem;">หน่วยการเรียนรู้</p>
            </div>
            <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; text-align: center; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <h3 style="margin: 0; font-size: 2rem; color: #7c3aed;">15+1</h3>
                <p style="margin: 5px 0 0 0; color: #64748b; font-size: 0.9rem;">สัปดาห์เรียน + สอบ</p>
            </div>
            <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; text-align: center; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <h3 style="margin: 0; font-size: 2rem; color: #7c3aed;">75</h3>
                <p style="margin: 5px 0 0 0; color: #64748b; font-size: 0.9rem;">ชั่วโมงเรียนรวม (ป) 60 (ท) 15</p>
            </div>
            <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; text-align: center; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <h3 style="margin: 0; font-size: 2rem; color: #7c3aed;">3</h3>
                <p style="margin: 5px 0 0 0; color: #64748b; font-size: 0.9rem;">หน่วยกิต (1-4-3)</p>
            </div>
        </div>

        <div class="main-content-layout" style="margin-bottom: 40px;">

            <div class="units-column">
                <h3 class="section-title" style="border-bottom: 2px solid #cbd5e1; padding-bottom: 10px; margin-bottom: 20px; color: #0f172a;">📂 แผนการจัดการเรียนรู้ 12 หน่วย (สัปดาห์ที่ 1–15 และสอบสัปดาห์ที่ 16)</h3>
                <div class="unit-grid-layout">

                    <div class="unit-card-horizontal" style="background:#fff; border:1px solid #e2e8f0; padding:20px; border-radius:10px; display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <span class="unit-badge" style="background:#f3e8ff; color: #6b21a8; padding:3px 10px; border-radius:15px; font-size:0.8rem; font-weight:700;">สัปดาห์ที่ 1</span>
                            <h4 style="margin:8px 0 5px 0; color:#0f172a;">หน่วยที่ 1: แนวคิด DevOps และสายธารคุณค่า</h4>
                            <p style="font-size:0.85rem; color:#475569; margin:0;"><strong>ทฤษฎี:</strong> เป้าหมายร่วมของ Dev กับ Ops, สามแนวทาง, ชุดงานเล็ก, สายธารคุณค่า, DORA 5 ตัว<br><strong>ปฏิบัติ:</strong> ส่งมอบระบบด้วยมือและจับเวลา, วาดสายธารคุณค่า, ตั้งทีมและบอร์ดบน GitLab</p>
                        </div>
                        <a href="unit01.php" class="btn-enter-unit" style="width:auto; white-space:nowrap; margin-left:20px; background: #7c3aed; color: #fff; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 0.9rem; font-weight: 600;">ดูบทเรียน ➔</a>
                    </div>

                    <div class="unit-card-horizontal" style="background:#fff; border:1px solid #e2e8f0; padding:20px; border-radius:10px; display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <span class="unit-badge" style="background:#f3e8ff; color: #6b21a8; padding:3px 10px; border-radius:15px; font-size:0.8rem; font-weight:700;">สัปดาห์ที่ 2</span>
                            <h4 style="margin:8px 0 5px 0; color:#0f172a;">หน่วยที่ 2: สภาพแวดล้อม Production</h4>
                            <p style="font-size:0.85rem; color:#475569; margin:0;"><strong>ทฤษฎี:</strong> แยก Dev/Staging/Production, เครือข่าย Public/Private, DNS, TLS, สิทธิ์ขั้นต่ำ<br><strong>ปฏิบัติ:</strong> เตรียม VM บน VMware และ Proxmox, SSH Key, Firewall, Reverse Proxy</p>
                        </div>
                        <a href="unit02.php" class="btn-enter-unit" style="width:auto; white-space:nowrap; margin-left:20px; background: #7c3aed; color: #fff; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 0.9rem; font-weight: 600;">ดูบทเรียน ➔</a>
                    </div>

                    <div class="unit-card-horizontal" style="background:#fff; border:1px solid #e2e8f0; padding:20px; border-radius:10px; display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <span class="unit-badge" style="background:#f3e8ff; color: #6b21a8; padding:3px 10px; border-radius:15px; font-size:0.8rem; font-weight:700;">สัปดาห์ที่ 3</span>
                            <h4 style="margin:8px 0 5px 0; color:#0f172a;">หน่วยที่ 3: Source Control และสิทธิ์การเข้าถึง</h4>
                            <p style="font-size:0.85rem; color:#475569; margin:0;"><strong>ทฤษฎี:</strong> Trunk-based, Merge Request, Protected branch, Deploy key และ Token<br><strong>ปฏิบัติ:</strong> ติดตั้ง GitLab ของทีม, ตั้งกติกา Project ส่วนตัว แล้วเทียบกับ GitHub</p>
                        </div>
                        <a href="unit03.php" class="btn-enter-unit" style="width:auto; white-space:nowrap; margin-left:20px; background: #7c3aed; color: #fff; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 0.9rem; font-weight: 600;">ดูบทเรียน ➔</a>
                    </div>

                    <div class="unit-card-horizontal" style="background:#fff; border:1px solid #e2e8f0; padding:20px; border-radius:10px; display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <span class="unit-badge" style="background:#f3e8ff; color: #6b21a8; padding:3px 10px; border-radius:15px; font-size:0.8rem; font-weight:700;">สัปดาห์ที่ 4</span>
                            <h4 style="margin:8px 0 5px 0; color:#0f172a;">หน่วยที่ 4: Container และ Registry</h4>
                            <p style="font-size:0.85rem; color:#475569; margin:0;"><strong>ทฤษฎี:</strong> Image ที่ไม่แก้หลังสร้าง, Tag กับ Digest, Registry ภายในและภายนอก, ระบบออฟไลน์<br><strong>ปฏิบัติ:</strong> สร้าง Image ของระบบ, ส่งเข้า Registry ภายใน, เปิดทั้งระบบด้วย Compose</p>
                        </div>
                        <a href="unit04.php" class="btn-enter-unit" style="width:auto; white-space:nowrap; margin-left:20px; background: #7c3aed; color: #fff; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 0.9rem; font-weight: 600;">ดูบทเรียน ➔</a>
                    </div>

                    <div class="unit-card-horizontal" style="background:#fff; border:1px solid #e2e8f0; padding:20px; border-radius:10px; display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <span class="unit-badge" style="background:#f3e8ff; color: #6b21a8; padding:3px 10px; border-radius:15px; font-size:0.8rem; font-weight:700;">สัปดาห์ที่ 5–6</span>
                            <h4 style="margin:8px 0 5px 0; color:#0f172a;">หน่วยที่ 5: Continuous Integration</h4>
                            <p style="font-size:0.85rem; color:#475569; margin:0;"><strong>ทฤษฎี:</strong> หลัก CI, ส่วนประกอบของ Pipeline, ชนิดและความปลอดภัยของ Runner, วิธีเลือกแพลตฟอร์ม<br><strong>ปฏิบัติ:</strong> สร้าง Pipeline ใน GitLab CI, ทำงานเดียวกันใน Jenkins, เทียบกับ GitHub Actions</p>
                        </div>
                        <a href="unit05.php" class="btn-enter-unit" style="width:auto; white-space:nowrap; margin-left:20px; background: #7c3aed; color: #fff; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 0.9rem; font-weight: 600;">ดูบทเรียน ➔</a>
                    </div>

                    <div class="unit-card-horizontal" style="background:#fff; border:1px solid #e2e8f0; padding:20px; border-radius:10px; display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <span class="unit-badge" style="background:#f3e8ff; color: #6b21a8; padding:3px 10px; border-radius:15px; font-size:0.8rem; font-weight:700;">สัปดาห์ที่ 7</span>
                            <h4 style="margin:8px 0 5px 0; color:#0f172a;">หน่วยที่ 6: ประกันคุณภาพใน Pipeline</h4>
                            <p style="font-size:0.85rem; color:#475569; margin:0;"><strong>ทฤษฎี:</strong> Test Pyramid, Quality Gate, หนี้ทางเทคนิค, การทดสอบที่เชื่อถือได้<br><strong>ปฏิบัติ:</strong> วางด่านคุณภาพ, อ่านผล SonarQube, ทำให้ Pipeline หยุดเมื่อไม่ผ่าน</p>
                        </div>
                        <a href="unit06.php" class="btn-enter-unit" style="width:auto; white-space:nowrap; margin-left:20px; background: #7c3aed; color: #fff; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 0.9rem; font-weight: 600;">ดูบทเรียน ➔</a>
                    </div>

                    <div class="unit-card-horizontal" style="background:#fff; border:1px solid #e2e8f0; padding:20px; border-radius:10px; display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <span class="unit-badge" style="background:#f3e8ff; color: #6b21a8; padding:3px 10px; border-radius:15px; font-size:0.8rem; font-weight:700;">สัปดาห์ที่ 8–9</span>
                            <h4 style="margin:8px 0 5px 0; color:#0f172a;">หน่วยที่ 7: Continuous Delivery</h4>
                            <p style="font-size:0.85rem; color:#475569; margin:0;"><strong>ทฤษฎี:</strong> Delivery กับ Deployment, Rolling, Blue-Green, Canary, Rollback, การเปลี่ยนฐานข้อมูล<br><strong>ปฏิบัติ:</strong> ส่งขึ้น Staging และ Production บน VM, ทำให้ล้มเหลวแล้วย้อนกลับ, เทียบเวลากับหน่วยที่ 1</p>
                        </div>
                        <a href="unit07.php" class="btn-enter-unit" style="width:auto; white-space:nowrap; margin-left:20px; background: #7c3aed; color: #fff; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 0.9rem; font-weight: 600;">ดูบทเรียน ➔</a>
                    </div>

                    <div class="unit-card-horizontal" style="background:#fff; border:1px solid #e2e8f0; padding:20px; border-radius:10px; display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <span class="unit-badge" style="background:#f3e8ff; color: #6b21a8; padding:3px 10px; border-radius:15px; font-size:0.8rem; font-weight:700;">สัปดาห์ที่ 10</span>
                            <h4 style="margin:8px 0 5px 0; color:#0f172a;">หน่วยที่ 8: Infrastructure as Code</h4>
                            <p style="font-size:0.85rem; color:#475569; margin:0;"><strong>ทฤษฎี:</strong> Desired state, Idempotent, Drift, State และความลับ<br><strong>ปฏิบัติ:</strong> สร้าง VM ด้วย OpenTofu, ตั้งค่าเครื่องด้วย Ansible, ตรวจหา Drift</p>
                        </div>
                        <a href="unit08.php" class="btn-enter-unit" style="width:auto; white-space:nowrap; margin-left:20px; background: #7c3aed; color: #fff; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 0.9rem; font-weight: 600;">ดูบทเรียน ➔</a>
                    </div>

                    <div class="unit-card-horizontal" style="background:#fff; border:1px solid #e2e8f0; padding:20px; border-radius:10px; display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <span class="unit-badge" style="background:#f3e8ff; color: #6b21a8; padding:3px 10px; border-radius:15px; font-size:0.8rem; font-weight:700;">สัปดาห์ที่ 11</span>
                            <h4 style="margin:8px 0 5px 0; color:#0f172a;">หน่วยที่ 9: DevSecOps และ Supply Chain</h4>
                            <p style="font-size:0.85rem; color:#475569; margin:0;"><strong>ทฤษฎี:</strong> Shift left, Threat model, SBOM, การตรวจที่มาของ Image, จัดการความลับ<br><strong>ปฏิบัติ:</strong> สแกนด้วย Trivy และ OWASP ZAP, สร้าง SBOM, ตัดสินใจว่าช่องโหว่ใดแก้ก่อน</p>
                        </div>
                        <a href="unit09.php" class="btn-enter-unit" style="width:auto; white-space:nowrap; margin-left:20px; background: #7c3aed; color: #fff; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 0.9rem; font-weight: 600;">ดูบทเรียน ➔</a>
                    </div>

                    <div class="unit-card-horizontal" style="background:#fff; border:1px solid #e2e8f0; padding:20px; border-radius:10px; display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <span class="unit-badge" style="background:#f3e8ff; color: #6b21a8; padding:3px 10px; border-radius:15px; font-size:0.8rem; font-weight:700;">สัปดาห์ที่ 12–13</span>
                            <h4 style="margin:8px 0 5px 0; color:#0f172a;">หน่วยที่ 10: Orchestration ด้วย Kubernetes</h4>
                            <p style="font-size:0.85rem; color:#475569; margin:0;"><strong>ทฤษฎี:</strong> Desired state, Scheduling, Self-healing, Gateway API, GitOps, เทียบกับ Docker Swarm<br><strong>ปฏิบัติ:</strong> ขึ้นระบบบน Kubernetes, ปิดเครื่องแล้วดูการฟื้นตัว, ปรับรุ่นผ่าน Git</p>
                        </div>
                        <a href="unit10.php" class="btn-enter-unit" style="width:auto; white-space:nowrap; margin-left:20px; background: #7c3aed; color: #fff; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 0.9rem; font-weight: 600;">ดูบทเรียน ➔</a>
                    </div>

                    <div class="unit-card-horizontal" style="background:#fff; border:1px solid #e2e8f0; padding:20px; border-radius:10px; display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <span class="unit-badge" style="background:#f3e8ff; color: #6b21a8; padding:3px 10px; border-radius:15px; font-size:0.8rem; font-weight:700;">สัปดาห์ที่ 14</span>
                            <h4 style="margin:8px 0 5px 0; color:#0f172a;">หน่วยที่ 11: Observability และ SRE</h4>
                            <p style="font-size:0.85rem; color:#475569; margin:0;"><strong>ทฤษฎี:</strong> Metrics, Logs, Traces, SLI/SLO, Error budget, ประชุมหลังเหตุการณ์<br><strong>ปฏิบัติ:</strong> ติดตั้งระบบเฝ้าดูด้วย OpenTelemetry และ Grafana, ซ้อมรับเหตุระบบล่ม</p>
                        </div>
                        <a href="unit11.php" class="btn-enter-unit" style="width:auto; white-space:nowrap; margin-left:20px; background: #7c3aed; color: #fff; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 0.9rem; font-weight: 600;">ดูบทเรียน ➔</a>
                    </div>

                    <div class="unit-card-horizontal" style="background:#fff; border:1px solid #e2e8f0; padding:20px; border-radius:10px; display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <span class="unit-badge" style="background:#f3e8ff; color: #6b21a8; padding:3px 10px; border-radius:15px; font-size:0.8rem; font-weight:700;">สัปดาห์ที่ 15</span>
                            <h4 style="margin:8px 0 5px 0; color:#0f172a;">หน่วยที่ 12: AI, Platform Engineering และนำเสนอโครงงาน</h4>
                            <p style="font-size:0.85rem; color:#475569; margin:0;"><strong>ทฤษฎี:</strong> ใช้ AI กับงานระบบอย่างปลอดภัย, แพลตฟอร์มกลางขององค์กร, แนวโน้มในอนาคต<br><strong>ปฏิบัติ:</strong> นำเสนอระบบ สาธิตการย้อนกลับ และเทียบผล DORA กับค่าเริ่มต้น</p>
                            <p style="font-size:0.82rem; color:#475569; margin:8px 0 0;">บทเรียนเดิม: <a href="unit14.php">AIOps</a> · <a href="final-project.php">โครงงาน</a></p>
                        </div>
                        <span style="white-space:nowrap; margin-left:20px; font-size:0.85rem; color:#64748b;">🕒 กำลังจัดทำ</span>
                    </div>

                </div>
            </div>

            <div class="sidebar-column">
                <div class="course-sidebar">

                    <div class="right-sidebar-box pre-requisite" style="background: #fff; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; border-left: 4px solid #7c3aed; margin-bottom: 20px;">
                        <h3 style="margin-top: 0;">🛠️ เครื่องมือตัวอย่าง</h3>
                        <ul style="list-style: none; padding-left: 0; font-size: 0.9rem; line-height: 1.6; color: #475569;">
                            <li style="margin-bottom:6px;"><strong>Source Control และบอร์ดงาน:</strong> GitLab (เทียบกับ GitHub)</li>
                            <li style="margin-bottom:6px;"><strong>CI/CD:</strong> GitLab CI, Jenkins, GitHub Actions</li>
                            <li style="margin-bottom:6px;"><strong>Container:</strong> Docker, Registry ภายในและภายนอก</li>
                            <li style="margin-bottom:6px;"><strong>เครื่องแม่ข่าย:</strong> Linux บน Proxmox และ VMware</li>
                            <li style="margin-bottom:6px;"><strong>Infrastructure as Code:</strong> OpenTofu, Ansible</li>
                            <li style="margin-bottom:6px;"><strong>Orchestration:</strong> Kubernetes, Docker Swarm</li>
                            <li style="margin-bottom:6px;"><strong>คุณภาพและความปลอดภัย:</strong> SonarQube, Trivy, OWASP ZAP</li>
                            <li style="margin-bottom:6px;"><strong>Observability:</strong> OpenTelemetry, Prometheus, Grafana</li>
                            <li><strong>คู่มือติดตั้ง:</strong> <a href="https://github.com/mangcom/vecskill" target="_blank" rel="noopener">IT VECSkill Guide</a></li>
                        </ul>
                    </div>

                    <div class="right-sidebar-box" style="background: #fff; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0;">
                        <h3 class="section-title" style="margin-top: 0; font-size: 1.1rem; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px;">📊 สัดส่วนการวัดผลสัมฤทธิ์รายวิชา</h3>
                        <p style="font-size:0.9rem; color:#475569; margin-bottom:15px;">การประเมินเพื่อวัดสมรรถนะผู้เรียนตามมาตรฐาน แบ่งสัดส่วนออกเป็นดังนี้:</p>

                        <table class="grading-table" style="width:100%; border-collapse:collapse; font-size:0.9rem;">
                            <tr style="background:#f8fafc; border-bottom:2px solid #e2e8f0;">
                                <th style="padding:10px; text-align:left; color:#0f172a;">ส่วนประกอบการวัดผล</th>
                                <th style="padding:10px; text-align:right; color:#0f172a;">ร้อยละ</th>
                            </tr>
                            <tr style="border-bottom:1px solid #f1f5f9;">
                                <td style="padding:10px; color:#475569;">🛠️ 1. งานปฏิบัติการและ Pipeline (Lab)</td>
                                <td style="padding:10px; text-align:right; font-weight:bold; color:#7c3aed;">40%</td>
                            </tr>
                            <tr style="border-bottom:1px solid #f1f5f9;">
                                <td style="padding:10px; color:#475569;">📝 2. ใบงานวิเคราะห์เอกสารและ AI</td>
                                <td style="padding:10px; text-align:right; font-weight:bold; color:#7c3aed;">10%</td>
                            </tr>
                            <tr style="border-bottom:1px solid #f1f5f9;">
                                <td style="padding:10px; color:#475569;">✍️ 3. การทดสอบย่อยภาคทฤษฎี (Quiz)</td>
                                <td style="padding:10px; text-align:right; font-weight:bold; color:#7c3aed;">10%</td>
                            </tr>
                            <tr style="border-bottom:1px solid #f1f5f9;">
                                <td style="padding:10px; color:#475569;">💻 4. ประเมินความก้าวหน้า (Midterm)</td>
                                <td style="padding:10px; text-align:right; font-weight:bold; color:#7c3aed;">15%</td>
                            </tr>
                            <tr style="border-bottom:1px solid #f1f5f9;">
                                <td style="padding:10px; color:#475569;">🚀 5. นำเสนอระบบ DevOps (Final)</td>
                                <td style="padding:10px; text-align:right; font-weight:bold; color:#7c3aed;">25%</td>
                            </tr>
                            <tr style="background:#f1f5f9;">
                                <td style="padding:10px; font-weight:bold; color:#0f172a;">คะแนนประเมินรวมทั้งสิ้น</td>
                                <td style="padding:10px; text-align:right; font-weight:bold; color:#0f172a;">100%</td>
                            </tr>
                        </table>

                        <div style="margin-top:20px; background:#f0fdf4; border-left:4px solid #16a34a; padding:12px; border-radius:4px; font-size:0.85rem; color:#14532d;">
                            💡 <strong>เป้าหมายรายวิชา:</strong> เข้าใจหลักการก่อนเครื่องมือ และดูแลระบบในสภาพแวดล้อมจริงได้ ส่งมอบได้เร็ว ปลอดภัย ย้อนกลับได้ และรู้ก่อนผู้ใช้เมื่อมีปัญหา
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div id="specsModal" class="custom-modal" style="display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5);">
            <div class="modal-content" style="background-color: #fefefe; margin: 5% auto; padding: 30px; border: 1px solid #888; width: 80%; max-width: 900px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.3);">
                <div class="modal-header" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #e2e8f0; padding-bottom: 15px; margin-bottom: 20px;">
                    <h4 style="margin: 0; font-size: 1.4rem; color: #0f172a;">📄 เอกสารข้อกำหนดหลักสูตรฐานสมรรถนะรายวิชา</h4>
                    <span class="close-modal-btn" style="color: #aaa; font-size: 28px; font-weight: bold; cursor: pointer;">&times;</span>
                </div>
                <div class="modal-body">
                    <table class="info-meta-table" style="width: 100%; border-collapse: collapse; margin-bottom: 25px; font-size: 0.95rem;">
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td style="padding: 10px; font-weight: 600; width: 25%;"><strong>รายวิชา:</strong></td>
                            <td style="padding: 10px;">การพัฒนาซอฟต์แวร์รูปแบบเดฟออฟส์ (DevOps Style Software Development)</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td style="padding: 10px; font-weight: 600;"><strong>รหัสวิชา:</strong></td>
                            <td style="padding: 10px;">31901-2008 (ทฤษฎี-ปฏิบัติ-หน่วยกิต: 1 - 4 - 3)</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td style="padding: 10px; font-weight: 600;"><strong>กลุ่มสมรรถนะ:</strong></td>
                            <td style="padding: 10px;">วิชาชีพเฉพาะ | <strong>หมวดวิชา:</strong> วิชาชีพ</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td style="padding: 10px; font-weight: 600;"><strong>สาขาวิชา:</strong></td>
                            <td style="padding: 10px;">เทคโนโลยีสารสนเทศ | <strong>กลุ่มอาชีพ:</strong> ซอฟต์แวร์และการประยุกต์</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td style="padding: 10px; font-weight: 600;"><strong>ประเภทวิชา:</strong></td>
                            <td style="padding: 10px;">อุตสาหกรรมดิจิทัลและเทคโนโลยีสารสนเทศ</td>
                        </tr>
                    </table>

                    <div class="spec-section-box" style="background: #f8fafc; padding: 20px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #e2e8f0;">
                        <h5 style="margin-top: 0; color: #1e293b; font-size: 1.1rem;">🎯 ผลลัพธ์การเรียนรู้ระดับรายวิชา (Course Learning Outcome)</h5>
                        <p style="margin-bottom: 0; color: #475569;">พัฒนาซอฟต์แวร์ตามกระบวนการเดฟออฟส์ (DevOps) ด้วยความละเอียดรอบคอบ รับผิดชอบ การสื่อสาร การคิดเชิงนวัตกรรมและการทำงานเป็นทีม</p>
                    </div>

                    <div class="spec-section-box" style="background: #f8fafc; padding: 20px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #e2e8f0;">
                        <h5 style="margin-top: 0; color: #1e293b; font-size: 1.1rem;">🎯 จุดประสงค์การเรียนรู้ (Objectives)</h5>
                        <ol style="margin-bottom: 0; color: #475569; padding-left: 20px;">
                            <li style="margin-bottom: 5px;">เข้าใจเกี่ยวกับการพัฒนาซอฟต์แวร์ตามกระบวนการเดฟออฟส์ (DevOps)</li>
                            <li style="margin-bottom: 5px;">มีทักษะในการพัฒนาซอฟต์แวร์ตามกระบวนการเดฟออฟส์ (DevOps)</li>
                            <li style="margin-bottom: 5px;">มีเจตคติและกิจนิสัยที่ดีในการปฏิบัติงานด้วยความละเอียดรอบคอบ รับผิดชอบ การสื่อสาร การคิดเชิงนวัตกรรมและการทำงานเป็นทีม</li>
                            <li>มีความสามารถประยุกต์ใช้เครื่องมือในการพัฒนาซอฟต์แวร์ตามกระบวนการเดฟออฟส์ (DevOps)</li>
                        </ol>
                    </div>

                    <div class="spec-section-box" style="background: #f8fafc; padding: 20px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #e2e8f0;">
                        <h5 style="margin-top: 0; color: #1e293b; font-size: 1.1rem;">🎯 สมรรถนะการเรียนรู้ (Performance)</h5>
                        <ol style="margin-bottom: 0; color: #475569; padding-left: 20px;">
                            <li style="margin-bottom: 5px;">ประมวลความรู้เกี่ยวกับการพัฒนาซอฟต์แวร์ตามกระบวนการเดฟออฟส์ (DevOps)</li>
                            <li style="margin-bottom: 5px;">พัฒนาซอฟต์แวร์ตามกระบวนการเดฟออฟส์ (DevOps)</li>
                            <li>ประยุกต์ใช้เครื่องมือในการพัฒนาซอฟต์แวร์ตามกระบวนการเดฟออฟส์ (DevOps)</li>
                        </ol>
                    </div>

                    <div class="spec-section-box" style="background: #f8fafc; padding: 20px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #e2e8f0;">
                        <h5 style="margin-top: 0; color: #1e293b; font-size: 1.1rem;">📖 คำอธิบายรายวิชา (Course Description)</h5>
                        <p style="text-indent: 40px; text-align: justify; line-height: 1.7; margin-bottom: 0; color: #475569;">
                            ศึกษาและปฏิบัติเกี่ยวกับ วิธีการการพัฒนาและวิธีการดำเนินงาน ตามกระบวนการเดฟออฟส์ (DevOps) การปรับปรุงคุณลักษณะ ความถูกต้องของซอฟต์แวร์และเสถียรภาพของระบบ พัฒนาและดำเนินงานใช้เครื่องมือและเทคนิคต่าง ๆ สหวิทยาการของการพัฒนาซอฟต์แวร์ ดำเนินงานด้านเทคโนโลยีสารสนเทศและการประกันคุณภาพ ลดอุปสรรคในการดำเนินโครงการ ปรับปรุงผลลัพธ์ทางธุรกิจ พร้อมส่งมอบให้กับผู้ใช้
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