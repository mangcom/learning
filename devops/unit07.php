<?php
$base_dir = "../";
$active_nav = "devops";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 7: Continuous Delivery</title>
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
            <h2>หน่วยที่ 7: Continuous Delivery</h2>
            <p>สัปดาห์ที่ 8–9 | เวลาเรียน 10 ชั่วโมง (ทฤษฎี 2 ชม. ปฏิบัติ 8 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>ปล่อยรุ่นต้องเป็นเรื่องธรรมดา</strong> ทำบ่อย ทำทีละน้อย ใช้ขั้นตอนเดียวกันทุกครั้ง จึงไม่น่ากลัว</p>
                    <p><strong>เลื่อนขั้น (Promote) ของชุดเดิม ไม่สร้างใหม่</strong> Production ได้ Image ชุดเดียวกับที่ผ่าน Staging</p>
                    <p><strong>ทุกการปล่อยต้องมีทางถอย</strong> ถ้าย้อนกลับไม่ได้ ให้ถือว่ายังไม่พร้อมปล่อย</p>
                </div>
            </section>

            <div class="link-course-box">
                📦 <strong>ต่อจากหน่วยที่ 5</strong>
                <p style="margin: 8px 0 0;">ใช้ Pipeline, Runner สองตัว และ <code>release.env</code> จาก<a href="unit05.php">หน่วยที่ 5</a> ไฟล์ใหม่ของหน่วยนี้อยู่ใน <a href="assets/lab/cd-kit.zip" download>cd-kit.zip</a> ส่วนหน่วยที่ 6 เรื่องด่านคุณภาพจะเพิ่มงานตรวจเข้า Pipeline เดิมโดยไม่กระทบสิ่งที่ทำในหน่วยนี้</p>
            </div>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. แยก Continuous Delivery กับ Continuous Deployment ได้<br>2. เปรียบเทียบวิธีปล่อยรุ่นแบบต่าง ๆ ได้<br>3. อธิบายการเปลี่ยนฐานข้อมูลแบบ Expand and Contract ได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. สร้างขั้นติดตั้งอัตโนมัติที่ใช้สิทธิ์น้อยที่สุดได้<br>2. เลื่อนรุ่นจาก Staging ไป Production ด้วย Digest เดียวกันได้<br>3. วัดผลกระทบต่อผู้ใช้ระหว่างปล่อยรุ่นได้<br>4. ย้อนรุ่นทั้งแบบอัตโนมัติและสั่งเองได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. ไม่ปล่อยของที่ไม่ผ่าน Staging<br>2. รายงานตัวเลขตามจริง แม้ผลไม่สวย</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 7</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-7-1">เรื่องที่ 7.1: Delivery กับ Deployment</a></li>
                    <li><a href="#topic-7-2">เรื่องที่ 7.2: เส้นทางของรุ่น</a></li>
                    <li><a href="#topic-7-3">เรื่องที่ 7.3: ใครสั่งติดตั้งได้</a></li>
                    <li><a href="#topic-7-4">เรื่องที่ 7.4: วิธีปล่อยรุ่น</a></li>
                    <li><a href="#topic-7-5">เรื่องที่ 7.5: ย้อนกลับและฐานข้อมูล</a></li>
                    <li><a href="#topic-7-6">เรื่องที่ 7.6: วัดว่าดีขึ้นจริง</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: จาก main ถึงผู้ใช้ (13 ขั้นตอน)</a></li>
                    <li><a href="#review">คำถามทบทวน</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>หน่วยนี้มี<strong>แบบฝึก 3 ชุด</strong>ในหน้าเว็บ: Delivery หรือ Deployment, เปรียบเทียบวิธีปล่อยรุ่น และลำดับการเปลี่ยนฐานข้อมูล</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <h4 class="topic-title" id="topic-7-1">เรื่องที่ 7.1: Delivery กับ Deployment</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="26%">คำ</th><th width="48%">ความหมาย</th><th>ในวิชานี้</th></tr>
                    <tr><td>Continuous Integration</td><td>ทุกการรวมถูกตรวจอัตโนมัติ</td><td>หน่วยที่ 5</td></tr>
                    <tr><td><strong>Continuous Delivery</strong></td><td>ทุกรุ่นบน main <strong>พร้อมปล่อยได้ทันที</strong> คนตัดสินใจว่าเมื่อใด</td><td>หน่วยนี้</td></tr>
                    <tr><td>Continuous Deployment</td><td>ผ่านด่านแล้วถึงผู้ใช้เอง ไม่มีคนกด</td><td>ต้องมีการทดสอบและการเฝ้าระวังที่เชื่อถือได้มาก</td></tr>
                </table>
                <p>คำถามที่ใช้ตรวจว่าทำ Delivery ได้จริงหรือไม่: <strong>ถ้าผู้บริหารขอให้ปล่อยรุ่นล่าสุดภายในหนึ่งชั่วโมง ทำได้โดยไม่ต้องตามใครมาช่วยไหม</strong></p>
                <div id="kind-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-7-2">เรื่องที่ 7.2: เส้นทางของรุ่น</h4>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit07-promote.svg" alt="main สร้าง Image แล้วติดตั้งบน Staging อัตโนมัติ เมื่อติด Git tag จะได้ป้ายเลขรุ่นบน Digest เดิม แล้วคนกดติดตั้ง Production" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 7.1:</strong> สร้างครั้งเดียว เลื่อนขั้นสองครั้ง
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="18%">สภาพแวดล้อม</th><th width="28%">เมื่อใด</th><th width="16%">ใครสั่ง</th><th>หมายเหตุ</th></tr>
                    <tr><td>Staging</td><td>ทุกครั้งที่ main เปลี่ยน</td><td>อัตโนมัติ</td><td>มีข้อมูลสมมติ ทีมใช้ทดลอง</td></tr>
                    <tr><td>Production</td><td>เมื่อติด Git tag <code class="inline-code">vX.Y.Z</code></td><td>คนกดปุ่ม</td><td>ข้อมูลจริง กุญแจแยก</td></tr>
                </table>
                <p>เลขรุ่นแบบ <strong>Semantic Versioning</strong> <code class="inline-code">MAJOR.MINOR.PATCH</code> บอกผู้ใช้ว่าควรระวังเพียงใด: PATCH แก้ข้อผิดพลาด, MINOR เพิ่มความสามารถโดยของเดิมยังใช้ได้, MAJOR มีการเปลี่ยนที่ทำให้ของเดิมใช้ไม่ได้</p>
                <h4 class="topic-title" id="topic-7-3">เรื่องที่ 7.3: ใครสั่งติดตั้งได้</h4>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit07-deploy.svg" alt="งาน deploy ใช้กุญแจเฉพาะสภาพแวดล้อมส่ง release.env ทาง SSH แต่ sshd บังคับให้รันได้เพียงสคริปต์ deploy-app ซึ่งตรวจรูปแบบ ติดตั้ง แล้วตรวจสุขภาพ ถ้าไม่ผ่านจะคืนรุ่นเดิม" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 7.2:</strong> กุญแจถูกขโมยไปก็ทำได้เพียงติดตั้งรุ่นที่มีอยู่ใน Registry ของทีม
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="32%">แบบ</th><th width="34%">ข้อดี</th><th>ข้อควรคิด</th></tr>
                    <tr><td><strong>Push</strong>: Pipeline ส่งคำสั่งเข้าไป</td><td>ง่าย เห็นผลใน Pipeline ทันที</td><td>Pipeline ต้องถือกุญแจของเครื่องปลายทาง</td></tr>
                    <tr><td><strong>Pull</strong>: เครื่องปลายทางมาดึงเอง</td><td>ไม่มีกุญแจเข้าเครื่องอยู่นอกเครื่อง ไม่ต้องเปิดพอร์ต</td><td>ต้องมีตัวคอยดึงบนเครื่อง เป็นหลักของ GitOps ในหน่วยที่ 10</td></tr>
                </table>
                <p>หน่วยนี้ใช้ Push ผ่าน SSH แต่ลดความเสี่ยงด้วย <strong>Forced command</strong> ใน <code class="inline-code">authorized_keys</code> คือกุญแจนี้รันได้เพียง <code class="inline-code">deploy-app</code> สั่งคำสั่งอื่น เปิด Shell หรือทำ Port forwarding ไม่ได้ และใช้<strong>กุญแจแยกต่อสภาพแวดล้อม</strong> ถ้ากุญแจ Staging หลุดก็เข้า Production ไม่ได้</p>
                <p>GitLab รุ่นที่เสียค่าใช้จ่ายมี Protected environments และการอนุมัติหลายคน ใน CE เราควบคุมด้วย Protected tags แทน คือเฉพาะ Maintainer ที่สร้าง tag <code class="inline-code">v*</code> ได้ และงานของ tag นั้นเท่านั้นที่ได้รับกุญแจ Production</p>
                <h4 class="topic-title" id="topic-7-4">เรื่องที่ 7.4: วิธีปล่อยรุ่น</h4>
                <p>ลองกดดูทีละขั้นว่าผู้ใช้เห็นอะไรในแต่ละวิธี:</p>
                <div id="strategy-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <p><strong>Feature flag</strong> แยก “ติดตั้งโค้ด” ออกจาก “เปิดให้ผู้ใช้เห็น” โค้ดใหม่ขึ้นไปอยู่ในระบบแต่ยังปิดไว้ แล้วเปิดให้บางกลุ่มเมื่อพร้อม ใช้ร่วมกับวิธีใดก็ได้ แต่ต้องลบ flag ที่เลิกใช้ ไม่อย่างนั้นโค้ดจะเต็มไปด้วยทางแยกที่ไม่มีใครกล้าแตะ</p>
                <p>ระบบของเราบน Compose เครื่องเดียวเป็นแบบ <strong>Recreate</strong> ในปฏิบัติการจะวัดว่าผู้ใช้เห็นข้อผิดพลาดกี่ครั้ง แล้วลดผลกระทบเท่าที่ Compose ทำได้ ส่วน Rolling และ Canary จะทำจริงบน Kubernetes ในหน่วยที่ 10</p>
                <h4 class="topic-title" id="topic-7-5">เรื่องที่ 7.5: ย้อนกลับและฐานข้อมูล</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="26%">ทางเลือก</th><th width="36%">ทำอย่างไร</th><th>เหมาะเมื่อ</th></tr>
                    <tr><td><strong>Rollback</strong> ย้อนรุ่น</td><td>ติดตั้งรุ่นก่อนหน้าซึ่งเคยทำงานได้</td><td>เร็วและแน่นอน ถ้าข้อมูลยังเข้ากันได้</td></tr>
                    <tr><td><strong>Roll forward</strong> แก้ไปข้างหน้า</td><td>รีบแก้แล้วปล่อยรุ่นใหม่</td><td>เมื่อย้อนไม่ได้ เช่น ข้อมูลเปลี่ยนรูปแบบแล้ว ต้องมี Pipeline ที่เร็ว</td></tr>
                </table>
                <p>โปรแกรมย้อนได้ง่ายเพราะเป็น Image ที่ไม่เปลี่ยน แต่<strong>ฐานข้อมูลย้อนไม่ได้ง่าย</strong> ข้อมูลที่ผู้ใช้บันทึกหลังเปลี่ยนโครงสร้างจะหายถ้ากู้จากข้อมูลสำรอง วิธีที่ใช้กันคือ <strong>Expand and Contract</strong> เปลี่ยนทีละน้อยจนแอปรุ่นเก่าและใหม่ใช้ฐานข้อมูลเดียวกันได้ตลอดทาง:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit07-expand.svg" alt="สี่ขั้นของ Expand and Contract คือเพิ่มของใหม่ เขียนสองที่และคัดลอกข้อมูล สลับไปอ่านของใหม่ แล้วจึงลบของเดิม" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 7.3:</strong> แต่ละขั้นปล่อยแยกกันได้
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <div id="db-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-7-6">เรื่องที่ 7.6: วัดว่าดีขึ้นจริง</h4>
                <p>กลับไปที่ตัวชี้วัด DORA จากหน่วยที่ 1 หน้า Operate → Environments ของ GitLab บันทึกทุกการติดตั้งไว้แล้ว จึงคำนวณได้จากข้อมูลจริง ไม่ต้องเดา:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="30%">ตัวชี้วัด</th><th>วิธีวัดในระบบของเรา</th></tr>
                    <tr><td>ความถี่ในการปล่อย</td><td>นับการติดตั้ง Production ที่สำเร็จต่อสัปดาห์</td></tr>
                    <tr><td>เวลาจาก Commit ถึงผู้ใช้</td><td>เวลาที่ Merge Request ถูกรวม ถึงเวลาที่ deploy-production สำเร็จ</td></tr>
                    <tr><td>อัตราการปล่อยที่ล้มเหลว</td><td>การติดตั้งที่ล้มหรือต้องย้อน หารด้วยทั้งหมด</td></tr>
                    <tr><td>เวลากู้คืน</td><td>ตั้งแต่พบปัญหาจนผู้ใช้กลับมาใช้ได้</td></tr>
                </table>
                <p>ระวัง: ถ้าใช้ตัวเลขเหล่านี้จัดอันดับหรือลงโทษทีม คนจะปรับตัวเลขแทนการปรับงาน ใช้เพื่อดูแนวโน้มของทีมตัวเอง</p>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน</h3>
                <p>รวม 8 ชั่วโมง แบ่งเป็นสัปดาห์ละ 4 ชั่วโมง ตัวอย่างใช้ค่าของ<strong>ทีมที่ 1</strong> การแก้ไฟล์ใน Project ทุกครั้งให้ทำบน Branch แล้วส่ง Merge Request ตามกติกาของทีม</p>
                <h4 style="margin:28px 0 10px; padding:10px 14px; background:#eff6ff; border-left:4px solid #1d4ed8; color:#1e3a8a;">สัปดาห์ที่ 8 — ติดตั้งอัตโนมัติอย่างปลอดภัย</h4>
                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>ตกลงเส้นทางของรุ่น (20 นาที)</strong>
                        <p>วาดเส้นทางของทีมบนกระดาษตาม<a href="#topic-7-2">เรื่องที่ 7.2</a> แล้วตอบให้ครบก่อนเริ่ม: ใครสร้าง tag ได้, ใครกดติดตั้ง Production ได้, ถ้าเกิดปัญหาใครตัดสินใจย้อน และแจ้งผู้ใช้อย่างไร บันทึกเป็น <code class="inline-code">docs/release-policy.md</code></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>เตรียมผู้ใช้ deploy บนเครื่องปลายทาง (55 นาที)</strong>
                        <p>แตก <a href="assets/lab/cd-kit.zip" download>cd-kit.zip</a> ใส่ใน Project แล้วเปิดอ่าน <code class="inline-code">deploy/deploy-app</code> แก้บรรทัด <code class="inline-code">REPO=</code> ให้ตรงกับทีม อ่านให้เข้าใจทุกส่วนก่อนนำไปใช้ เพราะนี่คือสิ่งเดียวที่ Pipeline สั่งบนเครื่องได้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">deploy/deploy-app</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>#!/bin/sh
# deploy-app: สิ่งเดียวที่กุญแจของ Pipeline สั่งได้ (ผูกไว้ใน authorized_keys ของผู้ใช้ deploy)
# รับ release.env ทาง stdin -&gt; ตรวจรูปแบบ -&gt; ติดตั้ง -&gt; ตรวจสุขภาพ -&gt; ไม่ผ่านจะคืนรุ่นเดิมเอง
set -eu
APP=/opt/app
REPO='registry\.team1\.vecskill\.ovec/team1/devops-project'
cd "$APP"
export COMPOSE_ENV_FILES=.env,release.env
log() { echo "$(date '+%F %T') $*" | tee -a deploy.log; }

new=$(mktemp)
trap 'rm -f "$new"' EXIT
head -c 2048 &gt; "$new"

# 1. ต้องมี 2 บรรทัดพอดี อ้าง Registry ของทีม และระบุ Digest เสมอ
d='@sha256:[0-9a-f]{64}'
if [ "$(grep -c '' "$new")" -ne 2 ] \
  || ! grep -qEx "API_IMAGE=$REPO/api:[0-9A-Za-z._-]+$d" "$new" \
  || ! grep -qEx "WEB_IMAGE=$REPO/web:[0-9A-Za-z._-]+$d" "$new"; then
  log "REJECT release.env ไม่ตรงรูปแบบ"
  exit 2
fi

# 2. เก็บรุ่นเดิมไว้ แล้วติดตั้งรุ่นใหม่
[ -f release.env ] &amp;&amp; cp release.env release.prev
cp "$new" release.env
log "DEPLOY $(tr '\n' ' ' &lt; release.env)"

# 3. ต้อง healthy และรุ่นที่ API ตอบต้องตรงกับป้ายใน Image
if docker compose up -d --wait --wait-timeout 120 --remove-orphans; then
  api=$(sed -n 's/^API_IMAGE=//p' release.env)
  want=$(docker image inspect --format '{{index .Config.Labels "org.opencontainers.image.version"}}' "$api")
  got=$(docker compose exec -T api wget -qO- http://127.0.0.1:4000/api/health || true)
  case "$got" in
    *"\"version\":\"$want\""*) log "OK $got"; exit 0 ;;
  esac
  log "FAIL รุ่นที่ตอบไม่ตรง ต้องการ $want ได้ $got"
else
  log "FAIL ระบบไม่ healthy"
fi

# 4. คืนรุ่นเดิม
if [ -f release.prev ]; then
  cp release.prev release.env
  docker compose up -d --wait --wait-timeout 120 &amp;&amp; log "ROLLBACK คืนรุ่นเดิมแล้ว"
fi
exit 1</pre>
</div>
                        <p>ส่งไฟล์ขึ้นทั้งสองเครื่อง แล้วสร้างผู้ใช้ <code class="inline-code">deploy</code> ที่ไม่มีรหัสผ่าน ให้เขียนได้เฉพาะไฟล์ที่จำเป็นใน <code class="inline-code">/opt/app</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>scp deploy/deploy-app deploy/Caddyfile mind@10.20.30.12:/tmp/
scp -J mind@10.20.30.11 deploy/deploy-app deploy/Caddyfile mind@10.20.30.13:/tmp/</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง staging และ production</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo install -m 755 /tmp/deploy-app /usr/local/bin/deploy-app
sudo cp /tmp/Caddyfile /opt/app/Caddyfile
sudo adduser --disabled-password --gecos "" deploy
sudo usermod -aG docker deploy
sudo chgrp -R deploy /opt/app
sudo chmod -R g+rX /opt/app
sudo chmod g+w /opt/app /opt/app/release.env
sudo chmod 640 /opt/app/.env</pre>
</div>
                        <p>ให้ผู้ใช้ <code class="inline-code">deploy</code> ดึง Image ได้ด้วย Deploy token แบบอ่านอย่างเดียวจากหน่วยที่ 4:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง staging และ production</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo -u deploy docker login registry.team1.vecskill.ovec -u gitlab+deploy-token-1</pre>
</div>
                        <p>ไฟล์ <code class="inline-code">Caddyfile</code> ใหม่ต่างจากเดิมเพียงให้รอ frontend 30 วินาทีระหว่างเปลี่ยนรุ่น ยังไม่ต้องสั่งให้มีผล</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>permission denied while trying to connect to the docker API</strong> — ผู้ใช้ deploy ยังไม่อยู่ในกลุ่ม docker</li>
                                <li><strong>สมาชิกกลุ่ม docker มีสิทธิ์เท่า root</strong> — จึงต้องจำกัดด้วยกุญแจในขั้นถัดไป ห้ามตั้งรหัสผ่านให้ผู้ใช้นี้</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>กุญแจแยกต่อสภาพแวดล้อม (35 นาที)</strong>
                        <p>สร้างกุญแจสองชุดบนเครื่อง tools ไม่ตั้งรหัสผ่านเพราะ Pipeline ต้องใช้เอง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh-keygen -t ed25519 -N "" -C gitlab-ci-staging -f ci-staging
ssh-keygen -t ed25519 -N "" -C gitlab-ci-production -f ci-production
ssh-keyscan -t ed25519 10.20.30.12 10.20.30.13 &gt; known_hosts</pre>
</div>
                        <p>เทียบลายนิ้วมือใน <code class="inline-code">known_hosts</code> กับค่าที่เครื่องปลายทางแสดงจาก <code class="inline-code">ssh-keygen -lf /etc/ssh/ssh_host_ed25519_key.pub</code> ต้องตรงกัน แล้วติดตั้งกุญแจสาธารณะ<strong>พร้อมข้อจำกัด</strong> เครื่องละชุด:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง staging (production ใช้ ci-production.pub)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo install -d -m 700 -o deploy -g deploy /home/deploy/.ssh
echo 'restrict,command="/usr/local/bin/deploy-app" วางเนื้อหาของ ci-staging.pub' | sudo tee /home/deploy/.ssh/authorized_keys
sudo chown deploy:deploy /home/deploy/.ssh/authorized_keys
sudo chmod 600 /home/deploy/.ssh/authorized_keys</pre>
</div>
                        <p>ใน Project: Settings → CI/CD → Variables → <strong>Add variable</strong> สร้าง 3 ตัว ทุกตัวเลือก Type <strong>File</strong> และ <strong>Protect variable</strong>:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="24%">Key</th><th width="24%">Environments</th><th>Value</th></tr>
                    <tr><td><code class="inline-code">DEPLOY_KEY</code></td><td>staging</td><td>เนื้อหาของ <code class="inline-code">ci-staging</code></td></tr>
                    <tr><td><code class="inline-code">DEPLOY_KEY</code></td><td>production</td><td>เนื้อหาของ <code class="inline-code">ci-production</code></td></tr>
                    <tr><td><code class="inline-code">KNOWN_HOSTS</code></td><td>All (default)</td><td>เนื้อหาของ <code class="inline-code">known_hosts</code></td></tr>
                </table>
                        <p>กุญแจหลายบรรทัดจึงซ่อนใน Log ไม่ได้ ห้ามใช้คำสั่ง <code class="inline-code">cat</code> กับตัวแปรนี้ในงานใด แล้วลบไฟล์กุญแจลับบน tools: <code class="inline-code">shred -u ci-staging ci-production</code></p>
                        <p><strong>ทดสอบว่ากุญแจถูกจำกัดจริง</strong> ก่อนลบไฟล์ ลองสั่งคำสั่งอื่น ต้องได้ <code class="inline-code">REJECT</code> เท่านั้น:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>echo hello | ssh -i ci-staging deploy@10.20.30.12 'cat /opt/app/.env'</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>ติดตั้ง Staging อัตโนมัติ (50 นาที)</strong>
                        <p>แก้ <code class="inline-code">.gitlab-ci.yml</code>: เพิ่ม Stage <code class="inline-code">deploy</code> แล้วเพิ่มงานต่อท้าย งาน <code class="inline-code">.deploy</code> ที่ขึ้นต้นด้วยจุดเป็นแม่แบบ ไม่ทำงานเอง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.gitlab-ci.yml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>stages: [check, build, deploy]

.deploy:
  stage: deploy
  image: ${HUB}/docker:29-cli
  tags: [build]
  interruptible: false
  script:
    - chmod 600 "$DEPLOY_KEY"
    - ssh -i "$DEPLOY_KEY" -o UserKnownHostsFile="$KNOWN_HOSTS" -o BatchMode=yes "deploy@$TARGET" &lt; release.env

deploy-staging:
  extends: .deploy
  needs: [build-images]
  variables:
    TARGET: 10.20.30.12
  environment:
    name: staging
    url: https://staging.team1.vecskill.ovec
  resource_group: staging
  rules:
    - if: $CI_COMMIT_BRANCH == $CI_DEFAULT_BRANCH</pre>
</div>
                        <p>งานนี้ใช้ Runner build เพราะต้องได้รับตัวแปร Protected และใช้ <code class="inline-code">resource_group</code> กันการติดตั้งสองรอบชนกัน รวมเข้า main แล้วดู Log ของ <code class="inline-code">deploy-staging</code> ต้องจบด้วย <code class="inline-code">OK</code> และเห็นรุ่นใหม่ที่ Operate → Environments</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>Host key verification failed</strong> — <code class="inline-code">KNOWN_HOSTS</code> ไม่มีเครื่องนั้น หรือเครื่องถูกติดตั้งใหม่ ให้สแกนและเทียบลายนิ้วมือใหม่</li>
                                <li><strong>Permission denied (publickey)</strong> — กุญแจไม่ตรงกับเครื่อง หรือ Environments ของตัวแปรไม่ตรงกับชื่อใน <code class="inline-code">environment:</code></li>
                                <li><strong>REJECT</strong> — release.env ผิดรูปแบบ หรือ <code class="inline-code">REPO</code> ใน deploy-app ยังเป็นของทีมอื่น</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>เลื่อนขั้นไป Production (60 นาที)</strong>
                        <p>Settings → Repository → Protected tags: Tag <code class="inline-code">v*</code> อนุญาตให้ Maintainers สร้าง แล้วกด <strong>Protect</strong> จากนั้นปรับ <code class="inline-code">workflow</code> ให้รับ tag และย้ายส่วน <code class="inline-code">services</code> กับ <code class="inline-code">variables</code> ของ <code class="inline-code">build-images</code> ไปไว้ในแม่แบบ <code class="inline-code">.docker</code> พร้อมย้าย 3 บรรทัดแรกของ <code class="inline-code">script</code> ไปเป็น <code class="inline-code">before_script</code> เพื่อใช้ร่วมกับงานใหม่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.gitlab-ci.yml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>workflow:
  rules:
    - if: $CI_PIPELINE_SOURCE == "merge_request_event"
    - if: $CI_COMMIT_BRANCH == $CI_DEFAULT_BRANCH
    - if: $CI_COMMIT_TAG =~ /^v\d+\.\d+\.\d+$/

.docker:
  image: ${HUB}/docker:29-cli
  tags: [build]
  interruptible: false
  services:
    - docker:29-dind
  variables:
    DOCKER_HOST: tcp://docker:2376
    DOCKER_TLS_CERTDIR: /certs
    DOCKER_TLS_VERIFY: 1
    DOCKER_CERT_PATH: /certs/client
  before_script:
    - cat "$CI_SERVER_TLS_CA_FILE" &gt;&gt; /etc/ssl/certs/ca-certificates.crt
    - echo "$CI_REGISTRY_PASSWORD" | docker login "$CI_REGISTRY" -u "$CI_REGISTRY_USER" --password-stdin
    - echo "$CI_DEPENDENCY_PROXY_PASSWORD" | docker login "$CI_DEPENDENCY_PROXY_SERVER" -u "$CI_DEPENDENCY_PROXY_USER" --password-stdinbuild-images:
  extends: .docker
  stage: build
  # rules และ script ส่วนที่เหลือเหมือนเดิม</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.gitlab-ci.yml (เพิ่มท้ายไฟล์)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># รุ่นที่ปล่อยจริงมาจาก Git tag: ไม่ build ใหม่ แค่ติดป้ายเลขรุ่นให้ Image ที่ผ่าน Staging แล้ว
release:
  extends: .docker
  stage: build
  rules:
    - if: $CI_COMMIT_TAG
  script:
    - |
      for app in api web; do
        src="$CI_REGISTRY_IMAGE/$app:$CI_COMMIT_SHORT_SHA"
        dst="$CI_REGISTRY_IMAGE/$app:${CI_COMMIT_TAG#v}"
        docker pull "$src"
        docker tag "$src" "$dst"
        docker push "$dst"
        digest=$(docker inspect --format '{{index .RepoDigests 0}}' "$src" | cut -d@ -f2)
        name=$(echo "$app" | tr a-z A-Z)
        echo "${name}_IMAGE=$dst@$digest" &gt;&gt; release.env
      done
    - cat release.env
  artifacts:
    paths: [release.env]
deploy-production:
  extends: .deploy
  needs: [release]
  variables:
    TARGET: 10.20.30.13
  environment:
    name: production
    url: https://app.team1.vecskill.ovec
  resource_group: production
  rules:
    - if: $CI_COMMIT_TAG
      when: manual</pre>
</div>
                        <p>รวมเข้า main แล้วรอจน Staging สำเร็จ จากนั้น Maintainer สร้าง tag ที่ Code → Tags → <strong>New tag</strong> ชื่อ <code class="inline-code">v1.0.0</code> จาก main ใน Pipeline ของ tag งาน <code class="inline-code">release</code> ไม่มีการ build ส่วน <code class="inline-code">deploy-production</code> จะรอให้กด ▶</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ไม่มีปุ่ม ▶ หรือกดไม่ได้</strong> — ผู้กดไม่มีสิทธิ์บน tag ที่ป้องกันไว้ ซึ่งถูกต้องแล้วถ้าไม่ใช่ Maintainer</li>
                                <li><strong>manifest unknown ในงาน release</strong> — Commit ของ tag ไม่เคยถูกสร้างบน main ติด tag ให้ Commit ที่ผ่าน Staging เท่านั้น</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>พิสูจน์ว่าเป็นชุดเดียวกัน (20 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง staging และ production</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>grep -o 'sha256:[0-9a-f]*' /opt/app/release.env
tail -3 /opt/app/deploy.log</pre>
</div>
                        <p>Digest ของสองเครื่องต้องตรงกัน ทั้งที่ชื่อป้ายต่างกัน (<code class="inline-code">ae3cc0fa</code> กับ <code class="inline-code">1.0.0</code>) และ API ของ Production ตอบเลขรุ่นเป็นรหัส Commit เพราะ Image ไม่ได้ถูกสร้างใหม่ บันทึกเวลาตั้งแต่สร้าง tag จนผู้ใช้เห็นรุ่นใหม่ ในการทดสอบของบทเรียนนี้ใช้ประมาณ 1 นาทีครึ่งรวมเวลากดปุ่ม</p>
                    </div>
                </div>

                <h4 style="margin:28px 0 10px; padding:10px 14px; background:#eff6ff; border-left:4px solid #1d4ed8; color:#1e3a8a;">สัปดาห์ที่ 9 — ผลกระทบต่อผู้ใช้ และทางถอย</h4>
                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>วัดผลกระทบระหว่างเปลี่ยนรุ่น (45 นาที)</strong>
                        <p>ใช้ Caddyfile เดิมของ Staging ไปก่อน แล้วยิงคำขอทุก 0.2 วินาทีจากเครื่อง tools ระหว่างนั้นอีกคนไปที่ Operate → Environments → staging เลือกการติดตั้งรุ่นก่อนหน้าแล้วกด <strong>Re-deploy to environment</strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>for i in $(seq 400); do
  curl -s -o /dev/null -m 35 -w '%{http_code} %{time_total}\n' \
    --cacert /opt/infra/team-root.crt \
    --resolve staging.team1.vecskill.ovec:443:10.20.30.12 \
    https://staging.team1.vecskill.ovec/api/health
  sleep 0.2
done &gt; probe-before.txt
awk '{print $1}' probe-before.txt | sort | uniq -c
awk '$2 &gt; 1' probe-before.txt</pre>
</div>
                        <p>ในการทดสอบของบทเรียนนี้ ผู้ใช้ได้ <code class="inline-code">502</code> ต่อเนื่องราว 6 วินาทีต่อการเปลี่ยนรุ่นหนึ่งครั้ง (ประมาณ 30 คำขอ) เพราะ Container ของรุ่นเดิมถูกหยุดก่อนรุ่นใหม่พร้อม ตัวเลขของทีมอาจต่างไป ให้บันทึกตามจริง</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>ให้ผู้ใช้รอแทนการเห็นข้อผิดพลาด (40 นาที)</strong>
                        <p>เพิ่มการรอทั้งสองชั้น ชั้นนอกใช้ Caddyfile ที่ส่งไปแล้วในขั้นที่ 2 ชั้นในแก้ <code class="inline-code">web/Caddyfile</code> ใน Project:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">web/Caddyfile</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>	handle /api/* {
		reverse_proxy api:4000 {
			lb_try_duration 30s   # รอ API รุ่นใหม่แทนการตอบ 502 ทันที
		}
	}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง staging</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd /opt/app
export COMPOSE_ENV_FILES=.env,release.env
docker compose restart web</pre>
</div>
                        <p>รวมการแก้ <code class="inline-code">web/Caddyfile</code> แล้วรอให้ main สร้าง<strong>สองรุ่น</strong>ที่มีการแก้นี้ จากนั้นวัดซ้ำแบบขั้นที่ 7 ระหว่างสองรุ่นนั้น ในการทดสอบของบทเรียนนี้ ข้อผิดพลาดเหลือ 0 แต่มีคำขอที่<strong>ต้องรอนานถึง 17–18 วินาที</strong></p>
                        <p>สรุปให้ตรงไปตรงมา: นี่ไม่ใช่ Zero downtime ผู้ใช้ไม่เห็นข้อผิดพลาดแต่ต้องรอ ถ้าต้องการไม่ให้รอเลย ต้องมีรุ่นใหม่พร้อมก่อนหยุดรุ่นเดิม ซึ่งเป็นเหตุผลของ Rolling และ Blue-Green ในหน่วยที่ 10</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 9</div>
                    <div class="step-detail">
                        <strong>รุ่นเสียที่ผ่านการทดสอบทุกข้อ (45 นาที)</strong>
                        <p>สร้างความผิดพลาดที่การทดสอบจับไม่ได้: ใน <code class="inline-code">api/Dockerfile</code> เปลี่ยนพอร์ตใน <code class="inline-code">HEALTHCHECK</code> จาก <code class="inline-code">4000</code> เป็น <code class="inline-code">4001</code> แล้วรวมเข้า main ระหว่างนั้นเปิดการวัดแบบขั้นที่ 7 ไว้</p>
                        <p>ผลที่ควรได้: การทดสอบผ่านครบ Image สร้างได้ แต่ <code class="inline-code">deploy-staging</code> ล้มเหลว และ <code class="inline-code">deploy.log</code> แสดง <code class="inline-code">FAIL</code> ตามด้วย <code class="inline-code">ROLLBACK</code> ในการทดสอบของบทเรียนนี้ใช้ประมาณ 54 วินาทีจากเริ่มติดตั้งจนคืนรุ่นเดิมเสร็จ และมีคำขอที่รอเกิน 30 วินาทีจนได้ <code class="inline-code">502</code> หนึ่งครั้ง</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง staging</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>tail -4 /opt/app/deploy.log
cd /opt/app &amp;&amp; COMPOSE_ENV_FILES=.env,release.env docker compose ps</pre>
</div>
                        <p>หาสาเหตุจาก Log แล้วแก้กลับผ่าน Merge Request ถาม: ถ้าเป็น Production ผู้ใช้จะเจออะไร และทำไมถึงต้องมี Staging</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 10</div>
                    <div class="step-detail">
                        <strong>ย้อนรุ่นด้วยปุ่ม (20 นาที)</strong>
                        <p>Operate → Environments → staging เลือกการติดตั้งที่สำเร็จก่อนหน้า แล้วกด <strong>Rollback environment</strong> GitLab จะรันงาน deploy เดิมพร้อม <code class="inline-code">release.env</code> เดิม จับเวลาและเทียบกับการคืนรุ่นอัตโนมัติในขั้นที่ 9</p>
                        <p>ถาม: ปุ่มนี้ย้อนข้อมูลในฐานข้อมูลด้วยไหม ถ้ารุ่นที่ย้อนออกเคยเปลี่ยนโครงสร้างตาราง จะเกิดอะไรขึ้น</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 11</div>
                    <div class="step-detail">
                        <strong>กับดักของ tag (30 นาที)</strong>
                        <p>ในการทดสอบของบทเรียนนี้ ผู้เขียนเผลอติด tag ให้ main ขณะที่ main มีรุ่นที่ล้มบน Staging อยู่ ผลคือ <code class="inline-code">deploy-production</code> ล้มและคืนรุ่นเดิมเอง ระบบกันไว้ได้ แต่เสียรอบการปล่อยไปหนึ่งครั้ง</p>
                        <p>ให้ทีมเสนอวิธีป้องกันอย่างน้อย 2 วิธี เช่น ตรวจหน้า Environments ก่อนติด tag หรือติด tag ให้รหัส Commit ที่ Staging ใช้อยู่แทนการเลือก main แล้วเพิ่มลงใน <code class="inline-code">docs/release-policy.md</code></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 12</div>
                    <div class="step-detail">
                        <strong>วางแผนเปลี่ยนฐานข้อมูล (40 นาที)</strong>
                        <p>ทีมต้องการเพิ่มคอลัมน์ <code class="inline-code">note</code> ให้ตารางคะแนน และอีกเดือนต้องการเปลี่ยน <code class="inline-code">score</code> เป็นทศนิยม ให้เขียนแผนแบบ Expand and Contract สำหรับทั้งสองเรื่อง ระบุว่าแต่ละขั้นคือการปล่อยรุ่นใด ย้อนได้หรือไม่ และต้องสำรองข้อมูลเมื่อใด ไม่ต้องเขียนโค้ด</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 13</div>
                    <div class="step-detail">
                        <strong>คำนวณตัวชี้วัดและเก็บกวาด (20 นาที)</strong>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li>นับจากหน้า Environments: ความถี่ในการปล่อย, อัตราการปล่อยที่ล้มเหลว และเวลากู้คืนจากขั้นที่ 9 แล้วเทียบกับตารางที่ทำในหน่วยที่ 1</li>
                            <li>ตรวจว่าไม่มีไฟล์กุญแจลับเหลือบนเครื่อง tools และ PC</li>
                            <li>ตรวจว่า main และสองสภาพแวดล้อมใช้รุ่นที่ทำงานได้ ก่อนปิด VM ให้ Snapshot</li>
                        </ul>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">Staging ผ่านแล้ว จึงให้ Pipeline ของ tag สร้าง Image ใหม่สำหรับ Production ผิดหลักอย่างไร</summary><p style="margin:8px 0 0;">ของที่ถึงผู้ใช้ไม่ใช่ชุดที่ทดสอบ ควรติดป้ายเลขรุ่นให้ Digest เดิมแทนการสร้างใหม่</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไม authorized_keys ต้องมี <code class="inline-code">restrict,command=</code></summary><p style="margin:8px 0 0;">ถ้ากุญแจหลุด ผู้ได้ไปทำได้เพียงรัน deploy-app ซึ่งรับเฉพาะรุ่นใน Registry ของทีม เปิด Shell หรือ Port forwarding ไม่ได้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมต้องใช้กุญแจคนละชุดสำหรับ Staging และ Production</summary><p style="margin:8px 0 0;">ใครแก้ Pipeline ได้ก็มักใช้กุญแจ Staging ได้ ถ้าใช้ชุดเดียวกันก็เท่ากับให้สิทธิ์ Production ไปด้วย</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">เพิ่ม lb_try_duration แล้วข้อผิดพลาดเป็น 0 ถือว่า Zero downtime ไหม</summary><p style="margin:8px 0 0;">ไม่ใช่ ผู้ใช้รอนานถึงราว 18 วินาที ยังมีช่วงที่ไม่มีรุ่นใดรับงาน เพียงแต่ซ่อนไว้ด้วยการรอ</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">การทดสอบผ่านครบ แต่ติดตั้งแล้วระบบไม่ healthy เป็นไปได้อย่างไร และอะไรช่วยไว้</summary><p style="margin:8px 0 0;">การทดสอบไม่ได้ตรวจทุกอย่าง เช่น ค่าตั้งของ Image หรือสภาพแวดล้อม Staging กับการตรวจสุขภาพหลังติดตั้งที่คืนรุ่นเดิมเองช่วยไว้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมไม่ใช้ RENAME COLUMN ในการปล่อยรุ่นเดียว</summary><p style="margin:8px 0 0;">ระหว่างเปลี่ยนรุ่นมีแอปรุ่นเก่าที่ยังใช้ชื่อเดิม และถ้าต้องย้อนรุ่น แอปเก่าจะหาคอลัมน์ไม่พบ ต้องค่อยเปลี่ยนแบบ Expand and Contract</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 7: ปล่อยรุ่นได้ทุกเมื่ออย่างปลอดภัย</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานทีม ส่งเป็นลิงก์ใน GitLab ของทีมก่อนเรียนสัปดาห์ที่ 10:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>Pipeline ครบเส้นทาง</strong> main → Staging อัตโนมัติ และ tag → Production แบบกดปุ่ม มีหลักฐานว่า Digest ตรงกัน</li>
                    <li><strong>หลักฐานความปลอดภัย</strong> กุญแจแยกต่อสภาพแวดล้อม และผลการลองใช้กุญแจทำอย่างอื่น</li>
                    <li><strong>ตารางผลกระทบต่อผู้ใช้</strong> ก่อนและหลังเพิ่มการรอ และระหว่างรุ่นเสีย</li>
                    <li><strong><code class="inline-code">docs/release-policy.md</code></strong> และแผน Expand and Contract</li>
                    <li><strong>รายบุคคล:</strong> อธิบายว่าถ้าย้ายระบบนี้ไป GitHub Actions ต้องเปลี่ยนอะไรบ้างเพื่อให้ติดตั้งลง IP ภายในได้</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 10 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• เส้นทางของรุ่นถูกต้อง สร้างครั้งเดียว Production กดเอง (3 คะแนน)</li>
                    <li>• สิทธิ์และกุญแจจำกัดจริง มีหลักฐาน (2 คะแนน)</li>
                    <li>• วัดผลกระทบและย้อนรุ่นได้จริง รายงานตามจริง (2 คะแนน)</li>
                    <li>• นโยบายและแผนฐานข้อมูลใช้ได้จริง (1 คะแนน)</li>
                    <li>• คำอธิบายรายบุคคลถูกต้อง (2 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="assets/js/cd-practice.js?v=<?php echo filemtime(__DIR__ . "/assets/js/cd-practice.js"); ?>"></script>
</body>

</html>
