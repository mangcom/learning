<?php
$base_dir = "../";
$active_nav = "devops";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 9: DevSecOps และ Supply Chain</title>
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
            <h2>หน่วยที่ 9: DevSecOps และ Supply Chain</h2>
            <p>สัปดาห์ที่ 11 | เวลาเรียน 5 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>ความปลอดภัยเป็นด่านหนึ่งของ Pipeline</strong> ไม่ใช่การตรวจครั้งเดียวก่อนส่งงาน</p>
                    <p><strong>รู้ว่าในของที่ส่งมีอะไร และใครเป็นผู้สร้าง</strong> SBOM ตอบข้อแรก ลายมือชื่อตอบข้อหลัง</p>
                    <p><strong>ไม่ใช่ทุกช่องโหว่ต้องแก้วันนี้</strong> แต่ทุกข้อต้องมีคนตัดสินใจ มีเหตุผล และมีวันกลับมาดูใหม่</p>
                </div>
            </section>

            <div class="link-course-box">
                📦 <strong>ต่อจากหน่วยที่ 5–8</strong>
                <p style="margin: 8px 0 0;">เพิ่มด่านความปลอดภัยเข้า Pipeline เดิมของ devops-project จาก<a href="unit07.php">หน่วยที่ 7</a> และแก้ Caddyfile บนเครื่องผ่าน Project infra ของ<a href="unit08.php">หน่วยที่ 8</a> ไฟล์ใหม่อยู่ใน <a href="assets/lab/devsecops-kit.zip" download>devsecops-kit.zip</a></p>
            </div>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายแนวคิด Shift left และหน้าที่ของแต่ละด่านได้<br>2. จำแนกภัยด้วย STRIDE ได้<br>3. อธิบาย SBOM และการตรวจที่มาของ Image ได้<br>4. อธิบายหลักการจัดการความลับได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. สแกนช่องโหว่ ความลับ และการตั้งค่าด้วย Trivy ได้<br>2. สแกนเว็บที่ทำงานอยู่ด้วย OWASP ZAP ได้<br>3. ลงลายมือชื่อ Image และตรวจก่อนติดตั้งได้<br>4. จัดลำดับการแก้ช่องโหว่พร้อมเหตุผลได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. ไม่ปิดด่านเพื่อให้ Pipeline ผ่าน<br>2. บันทึกข้อยกเว้นอย่างเปิดเผย มีเจ้าของและวันหมดอายุ</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 9</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-9-1">เรื่องที่ 9.1: Shift left</a></li>
                    <li><a href="#topic-9-2">เรื่องที่ 9.2: Threat model</a></li>
                    <li><a href="#topic-9-3">เรื่องที่ 9.3: Supply chain และ SBOM</a></li>
                    <li><a href="#topic-9-4">เรื่องที่ 9.4: ตรวจที่มาของ Image</a></li>
                    <li><a href="#topic-9-5">เรื่องที่ 9.5: จัดการความลับ</a></li>
                    <li><a href="#topic-9-6">เรื่องที่ 9.6: แก้อะไรก่อน</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: ด่านความปลอดภัยของทีม (9 ขั้นตอน)</a></li>
                    <li><a href="#review">คำถามทบทวน</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>หน่วยนี้มี<strong>แบบฝึก 3 ชุด</strong>ในหน้าเว็บ: จำแนกภัยด้วย STRIDE, ด่านใดจับได้ และช่องโหว่ใดแก้ก่อน</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <h4 class="topic-title" id="topic-9-1">เรื่องที่ 9.1: Shift left</h4>
                <p>ถ้าตรวจความปลอดภัยครั้งเดียวก่อนขึ้น Production ปัญหาที่พบจะแพงที่สุด เพราะโค้ดถูกรวมไปนานแล้ว คนเขียนลืมไปแล้ว และทุกคนรอปล่อยรุ่น <strong>Shift left</strong> คือย้ายการตรวจมาไว้ให้เร็วที่สุดเท่าที่ตรวจได้ และให้ทุกการเปลี่ยนผ่านด่านเดิมโดยอัตโนมัติ <strong>DevSecOps</strong> จึงไม่ใช่ทีมใหม่ แต่เป็นการให้ทีมที่สร้างระบบรับผิดชอบความปลอดภัยของระบบด้วย</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit09-gates.svg" alt="Pipeline ของทีมตั้งแต่ Commit จนถึง Production กล่องสีเหลืองคือ secret-scan, scan-images, sign-images, verify-images และ zap-staging ที่เพิ่มในหน่วยนี้" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 9.1:</strong> ด่านความปลอดภัยของทีมหลังจบหน่วยนี้
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="26%">ประเภท</th><th width="44%">ตอบคำถาม</th><th>ในวิชานี้</th></tr>
                    <tr><td>ตรวจโค้ด (SAST)</td><td>อ่านโค้ดหาจุดเสี่ยง</td><td>SonarQube หน่วยที่ 6</td></tr>
                    <tr><td>ความลับและการตั้งค่า</td><td>หา Token ในไฟล์ Dockerfile ที่รันด้วย root</td><td>trivy fs</td></tr>
                    <tr><td>ส่วนประกอบ (SCA)</td><td>แพ็กเกจที่มีช่องโหว่ใน Image</td><td>trivy image และ SBOM</td></tr>
                    <tr><td>ที่มาของ Image</td><td>Image นี้ผ่าน Pipeline ของเราจริงไหม</td><td>cosign</td></tr>
                    <tr><td>ระบบที่ทำงานอยู่ (DAST)</td><td>ลองเข้าแบบผู้ใช้ภายนอก ดู Header และฟอร์ม</td><td>OWASP ZAP</td></tr>
                </table>
                <p>Shift left ไม่ได้แปลว่าโยนทุกอย่างให้คนเขียนโค้ด ด่านที่ดีต้อง<strong>เร็วและเชื่อได้</strong> ถ้าแจ้งเตือนผิดบ่อย ทีมจะเลิกอ่าน และหาทางปิดด่านในที่สุด</p>
                <div id="shift-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-9-2">เรื่องที่ 9.2: Threat model</h4>
                <p>ก่อนเลือกเครื่องมือ ให้ถามก่อนว่า<strong>ระบบของเราจะถูกทำร้ายได้อย่างไร</strong> วาดภาพการไหลของข้อมูล ขีดเส้นทุกจุดที่ข้อมูลข้ามจากที่ที่ไว้ใจได้ไปยังที่ที่ไว้ใจไม่ได้ แล้วถาม 6 คำถามของ <strong>STRIDE</strong> ที่แต่ละเส้น</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit09-threat.svg" alt="ผู้ใช้เข้าผ่าน Caddy ไปยัง web, api และ db บนเครื่องเดียวกัน ส่วน Pipeline ส่ง Image ผ่าน Registry เส้นสีแดงคือเส้นแบ่งความไว้ใจ ป้ายสีแดงบอกหมวดภัยที่ควรถามในแต่ละจุด" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 9.2:</strong> Threat model อย่างง่ายของระบบคะแนน
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="6%"></th><th width="44%">ภัย</th><th>ตัวอย่างการป้องกันที่ทีมทำมาแล้ว</th></tr>
                    <tr><td>S</td><td>Spoofing ปลอมเป็นคนอื่น</td><td>JWT, กุญแจ SSH</td></tr>
                    <tr><td>T</td><td>Tampering แก้ไขข้อมูลหรือของที่ส่ง</td><td>HTTPS, ลายมือชื่อ Image</td></tr>
                    <tr><td>R</td><td>Repudiation ปฏิเสธว่าไม่ได้ทำ</td><td>Log ที่ผู้ใช้แก้ไม่ได้</td></tr>
                    <tr><td>I</td><td>Information disclosure ข้อมูลรั่ว</td><td>สิทธิ์ไฟล์ .env, ไม่ส่งความลับใน URL</td></tr>
                    <tr><td>D</td><td>Denial of service ทำให้ใช้งานไม่ได้</td><td>rate limit, healthcheck</td></tr>
                    <tr><td>E</td><td>Elevation of privilege ได้สิทธิ์เกิน</td><td>USER ใน Dockerfile, restrict,command=</td></tr>
                </table>
                <div id="stride-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-9-3">เรื่องที่ 9.3: Supply chain และ SBOM</h4>
                <p>โค้ดที่ทีมเขียนเป็นส่วนน้อยของสิ่งที่ส่งขึ้นเครื่อง ในการทดสอบของบทเรียนนี้ Image ของ API มีส่วนประกอบ 149 รายการ เป็นแพ็กเกจของ Alpine และของ npm ที่ทีมไม่ได้เลือกเองเกือบทั้งหมด ทุกชิ้นคือ<strong>ห่วงโซ่อุปทาน (Supply chain)</strong> ที่ถูกโจมตีได้</p>
                <p>เหตุการณ์จริงในเดือนมีนาคม 2026: ผู้โจมตีเข้าบัญชีอัตโนมัติของโครงการ Trivy เอง แล้วย้ายป้ายรุ่นของ trivy-action เกือบทั้งหมดให้ชี้ไปที่โค้ดที่ขโมยความลับจาก Pipeline และปล่อย Trivy รุ่น 0.69.4 ที่ถูกแก้ขึ้น Docker Hub ทีมที่อ้างด้วยชื่อป้ายรุ่นได้ของปลอมไปโดยไม่รู้ตัว ส่วนทีมที่ตรึงด้วย Digest หรือ Commit SHA ไม่ได้รับผลกระทบ ตัวเครื่องมือความปลอดภัยเองจึงเป็นส่วนหนึ่งของห่วงโซ่ที่ต้องระวัง</p>
                <p><strong>SBOM (Software Bill of Materials)</strong> คือรายการส่วนประกอบทั้งหมดของ Image พร้อมรุ่น ในรูปแบบมาตรฐานเช่น CycloneDX เมื่อมีข่าวช่องโหว่ใหม่ ทีมค้นใน SBOM ได้ทันทีว่ามีของนั้นอยู่ใน Image รุ่นใดบ้าง และสแกน SBOM ซ้ำได้โดยไม่ต้องดึง Image</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="18%">วิธี</th><th width="46%">ตัวอย่าง</th><th>ผล</th></tr>
                    <tr><td>อ้างด้วยป้าย</td><td><code class="inline-code">aquasec/trivy:0.77.0</code></td><td>เจ้าของย้ายป้ายได้ เช่นในเหตุการณ์ข้างบน</td></tr>
                    <tr><td>ตรึงด้วย Digest</td><td><code class="inline-code">aquasec/trivy:0.77.0@sha256:6c905f47…</code></td><td>ได้ของเดิมทุกครั้ง แต่ต้องเปลี่ยนเองเมื่อจะอัปเดต</td></tr>
                </table>
                <h4 class="topic-title" id="topic-9-4">เรื่องที่ 9.4: ตรวจที่มาของ Image</h4>
                <p>ตัวสแกนบอกได้ว่าใน Image มีอะไร แต่บอกไม่ได้ว่า<strong>ใครสร้างและผ่านด่านมาแล้วหรือยัง</strong> ถ้ามีคนที่มีสิทธิ์ push เข้า Registry เอง Production ก็จะดึงไปใช้ได้ หน่วยนี้จึงให้ Pipeline ลงลายมือชื่อด้วย <strong>cosign</strong> หลังผ่านการสแกน และให้ผู้ติดตั้งตรวจลายมือชื่อด้วยกุญแจสาธารณะก่อนติดตั้งทุกครั้ง</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit09-sign.svg" alt="sign-images ลงลายมือชื่อและแนบ SBOM ไว้กับ Digest ใน Registry ส่วน verify-images ใช้กุญแจสาธารณะใน Git ตรวจ Image ที่ push เองจะไม่พบลายมือชื่อ" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 9.3:</strong> ลายมือชื่อผูกกับเนื้อของ Image
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>Sigstore แบบสาธารณะบันทึกทุกลายมือชื่อไว้ใน Transparency log ที่ใครก็ตรวจได้ แต่เครือข่ายของทีมเป็นเครือข่ายภายใน และไม่ควรประกาศชื่อ Image ภายในสู่สาธารณะ หน่วยนี้จึงใช้คู่กุญแจของทีมเอง โดยไม่ส่งข้อมูลไปที่ Log สาธารณะ ความปลอดภัยจึงขึ้นกับการเก็บกุญแจลับให้ดีที่สุด</p>
                <p>ใน GitLab ลายมือชื่อเก็บเป็นป้ายชื่อ <code class="inline-code">sha256-...</code> คู่กับ Image ถ้าตั้ง Cleanup policy ของ Registry ให้ลบป้ายเก่า ต้องยกเว้นชื่อเหล่านี้ด้วย ไม่อย่างนั้นรุ่นที่ยังใช้งานอยู่จะตรวจไม่ผ่านในวันที่ต้องย้อนรุ่น</p>
                <h4 class="topic-title" id="topic-9-5">เรื่องที่ 9.5: จัดการความลับ</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="18%">ชั้น</th><th width="44%">สิ่งที่ทีมทำ</th><th>ข้อควรรู้</th></tr>
                    <tr><td>ไม่ให้ถึง Git</td><td>secret-scan ทุก Merge Request</td><td>ถ้าถึงแล้ว ลบไฟล์ไม่พอ ต้องยกเลิกความลับนั้นทันที</td></tr>
                    <tr><td>ใน Pipeline</td><td>ตัวแปร Protected ใช้ได้เฉพาะ main และ tag ที่ป้องกัน, Masked ซ่อนใน Log, File สำหรับกุญแจหลายบรรทัด</td><td>ห้าม echo หรือ set -x ในงานที่ใช้ความลับ</td></tr>
                    <tr><td>บนเครื่อง</td><td><code class="inline-code">.env</code> สิทธิ์ 0640 เจ้าของ root กลุ่ม deploy</td><td>สร้างบนเครื่องเอง หรือส่งผ่าน Ansible Vault</td></tr>
                    <tr><td>ในโค้ดโครงสร้าง</td><td>Ansible Vault, เข้ารหัส State</td><td>รหัสของ Vault อยู่ใน Password manager ของทีม</td></tr>
                    <tr><td>อายุ</td><td>Token มีวันหมดอายุ และเปลี่ยนตามรอบ</td><td>ยิ่งอายุสั้น ความเสียหายเมื่อรั่วยิ่งน้อย</td></tr>
                </table>
                <p>หลักคิดคือ<strong>ให้น้อยที่สุดเท่าที่จำเป็น</strong> แต่ละความลับมีหน้าที่เดียว เช่น กุญแจลงลายมือชื่ออยู่เฉพาะในงาน sign-images ของ main ส่วนงานอื่นทั้งหมดใช้เพียงกุญแจสาธารณะ ความลับที่ใช้ร่วมกันหลายงานจะทำให้การรั่วครั้งเดียวกระทบทั้งระบบ</p>
                <h4 class="topic-title" id="topic-9-6">เรื่องที่ 9.6: แก้อะไรก่อน</h4>
                <p>การสแกนครั้งแรกมักพบหลายสิบรายการ ในการทดสอบของบทเรียนนี้ Image ของ web มี 62 รายการ ถ้าตั้งด่านให้ล้มทุกข้อ Pipeline จะไม่เคยผ่าน และทีมจะเลิกสนใจ ให้ตัดสินใจด้วยหลายมุม ไม่ใช่ระดับความรุนแรงอย่างเดียว:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="34%">คำถาม</th><th>ตัวอย่าง</th></tr>
                    <tr><td>มีรุ่นที่แก้แล้วหรือยัง</td><td>ถ้ามี มักแก้ได้ด้วยการสร้าง Image ใหม่ เช่น apk upgrade</td></tr>
                    <tr><td>อยู่ในส่วนที่ถูกใช้จริงไหม</td><td>ช่องโหว่ใน Proxy ของ Caddy ไม่กระทบถ้าใช้ Caddy เสิร์ฟไฟล์นิ่งอย่างเดียว</td></tr>
                    <tr><td>เข้าถึงได้จากภายนอกไหม</td><td>ระบบที่อยู่ในเครือข่ายภายในเสี่ยงน้อยกว่าที่เปิดสู่อินเทอร์เน็ต</td></tr>
                    <tr><td>มีคนใช้โจมตีจริงแล้วหรือยัง</td><td>ดูรายการ Known Exploited Vulnerabilities ของ CISA และคะแนน EPSS</td></tr>
                </table>
                <p>ด่านของหน่วยนี้จึงล้มเฉพาะ <strong>HIGH และ CRITICAL ที่มีรุ่นแก้แล้ว</strong> ส่วนข้อที่ยังแก้ไม่ได้ ให้บันทึกเป็นข้อยกเว้นใน <code class="inline-code">.trivyignore.yaml</code> พร้อมเหตุผลและวันหมดอายุ เมื่อเลยวัน Trivy จะนับข้อนั้นอีก บังคับให้ทีมกลับมาตัดสินใจใหม่</p>
                <div id="triage-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน</h3>
                <p>รวม 4 ชั่วโมง ตัวอย่างใช้ค่าของ<strong>ทีมที่ 1</strong> แต่ละขั้นที่แก้ devops-project ให้ทำผ่าน Merge Request ตามกติกาของทีม เครื่อง tools ต้องเข้าอินเทอร์เน็ตได้ เพื่อดาวน์โหลดฐานข้อมูลช่องโหว่ (ราว 150 MB) และ Image ของ ZAP (ราว 3.5 GB)</p>
                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>Threat model ของทีม (20 นาที)</strong>
                        <p>คัดลอก <code class="inline-code">docs/threat-model.md</code> จากชุดไฟล์ไปไว้ใน devops-project วาดภาพการไหลของข้อมูลของระบบคะแนนตามภาพในเรื่องที่ 9.2 แล้วกรอกตารางให้ครบทุกหมวดของ STRIDE อย่างน้อยหมวดละ 1 ข้อ ช่อง <strong>ยังขาด</strong> คือรายการงานของทีมในหน่วยนี้และหน่วยต่อไป</p>
                        <p>ทุกคนต้องตอบได้ว่า ถ้าได้ไฟล์ <code class="inline-code">.env</code> ของ Production ไป จะทำอะไรได้บ้าง และถ้าได้สิทธิ์ push เข้า Registry จะทำอะไรได้บ้าง</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>สแกน Image ด้วยมือ (25 นาที)</strong>
                        <p>สร้าง Personal access token ขอบเขต <code class="inline-code">read_registry</code> เก็บไว้ในไฟล์ที่อ่านได้คนเดียว แล้วดูว่า staging ใช้ Image ใดอยู่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>nano ~/.gitlab-pat &amp;&amp; chmod 600 ~/.gitlab-pat
ssh mind@10.20.30.12 cat /opt/app/release.env</pre>
</div>
                        <p>สแกน Image ของ API ด้วยค่าที่ได้ ครั้งแรกจะดาวน์โหลดฐานข้อมูลช่องโหว่ก่อน การวาง CA ของทีมไว้ใน <code class="inline-code">/etc/ssl/certs</code> ของ Container ทำให้ Trivy เชื่อ Registry ของทีมโดยยังเชื่อ CA สาธารณะอยู่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker run --rm -v trivy-cache:/root/.cache \
  -v /opt/infra/team-root.crt:/etc/ssl/certs/team-root.pem:ro \
  -e TRIVY_USERNAME=mind -e TRIVY_PASSWORD="$(cat ~/.gitlab-pat)" \
  aquasec/trivy:0.77.0 \
  image --scanners vuln registry.team1.vecskill.ovec/team1/devops-project/api:ค่าจาก_release.env</pre>
</div>
                        <p>ทำซ้ำกับ Image ของ web แล้วกรอกตาราง: แต่ละรายการอยู่ในแพ็กเกจของ Alpine หรือในโปรแกรม (เช่น <code class="inline-code">usr/bin/caddy</code>), มีรุ่นแก้แล้วหรือยัง ในการทดสอบของบทเรียนนี้ API มี 12 รายการ (HIGH 3) ทั้งหมดอยู่ใน Alpine และมีรุ่นแก้แล้ว ส่วน web มี 62 รายการ เป็นของ Alpine 43 และของ Caddy 19 ตัวเลขของทีมจะต่างไปตามวันที่สแกน</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>x509: certificate signed by unknown authority</strong> — ลืมบรรทัด <code class="inline-code">team-root.pem</code></li>
                                <li><strong>UNAUTHORIZED</strong> — Token ไม่มีขอบเขต read_registry หรือหมดอายุ</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>ด่าน secret-scan และ scan-images (35 นาที)</strong>
                        <p>คัดลอกโฟลเดอร์ <code class="inline-code">ci/</code> จากชุดไฟล์ไปไว้ใน devops-project แล้วอ่านสคริปต์สแกน งานนี้ใช้ได้ทั้งใน Pipeline และบนเครื่อง tools:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ci/scan-images.sh</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>#!/bin/sh
# สแกน Image ทุกตัวใน release.env (ใช้ใน Pipeline และรันเองบนเครื่อง tools ได้)
# 1) สร้าง SBOM จาก Image  2) ตรวจช่องโหว่จาก SBOM  3) หยุดถ้ามี HIGH/CRITICAL ที่มีรุ่นแก้แล้ว
set -u
rc=0
ignore=""
[ -f .trivyignore.yaml ] &amp;&amp; ignore="--ignorefile .trivyignore.yaml"
while IFS='=' read -r name ref; do
  [ -n "$ref" ] || continue
  app=$(echo "${name%_IMAGE}" | tr 'A-Z' 'a-z')
  echo "== $app: $ref"
  trivy image --quiet --scanners vuln --format cyclonedx --output "sbom-$app.cdx.json" "$ref" || exit 2
  # รายงานเต็มทุกระดับ เก็บไว้ให้คนอ่าน ไม่ใช้ตัดสิน
  trivy sbom --quiet --format json --output "trivy-$app.json" "sbom-$app.cdx.json"
  # ด่าน: เฉพาะที่ร้ายแรงและแก้ได้ ข้อยกเว้นต้องมีเหตุผลและวันหมดอายุใน .trivyignore.yaml
  trivy sbom --quiet --severity HIGH,CRITICAL --ignore-unfixed \
    $ignore --exit-code 1 "sbom-$app.cdx.json" || rc=1
done &lt; release.env
exit $rc</pre>
</div>
                        <p>ใน <code class="inline-code">.gitlab-ci.yml</code> เพิ่มขั้น <code class="inline-code">scan</code> ระหว่าง build กับ deploy แล้วเพิ่มสองงานแรก:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.gitlab-ci.yml (แก้)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>stages: [check, build, scan, deploy]</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.gitlab-ci.yml (เพิ่ม)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ด่านความปลอดภัยของ Commit: ความลับหลุดเข้า Git และ Dockerfile ที่ตั้งค่าเสี่ยง (ไม่ต้องใช้ฐานข้อมูลช่องโหว่)
secret-scan:
  stage: check
  image:
    name: ${HUB}/aquasec/trivy:0.77.0
    entrypoint: [""]
  script:
    - trivy fs --quiet --scanners secret,misconfig --severity HIGH,CRITICAL --exit-code 1 .

# สแกน Image ที่เพิ่งสร้าง เก็บ SBOM และรายงานไว้ 90 วัน
scan-images:
  stage: scan
  image:
    name: ${HUB}/aquasec/trivy:0.77.0
    entrypoint: [""]
  needs: [build-images]
  rules:
    - if: $CI_COMMIT_BRANCH == $CI_DEFAULT_BRANCH
  variables:
    TRIVY_USERNAME: $CI_REGISTRY_USER
    TRIVY_PASSWORD: $CI_REGISTRY_PASSWORD
    TRIVY_CACHE_DIR: .trivycache
  cache:
    key: trivy-db                    # ฐานข้อมูลช่องโหว่ราว 150 MB ดาวน์โหลดวันละครั้งพอ
    paths: [.trivycache/db]
  before_script:
    - cat "$CI_SERVER_TLS_CA_FILE" &gt;&gt; /etc/ssl/certs/ca-certificates.crt
  script:
    - sh ci/scan-images.sh
  artifacts:
    when: always
    paths: [sbom-*.cdx.json, trivy-*.json]
    expire_in: 90 days</pre>
</div>
                        <p>เปิด Merge Request ต้องเห็นงาน <code class="inline-code">secret-scan</code> ผ่านในเวลาไม่กี่วินาที หลังรวมเข้า main งาน <code class="inline-code">scan-images</code> ควร<strong>ล้ม</strong> เพราะยังมี HIGH ที่แก้ได้ ในการทดสอบของบทเรียนนี้ใช้เวลาราว 1.5 นาที เป็นการดาวน์โหลดฐานข้อมูลเสียครึ่งหนึ่ง เปิดดู Log แล้วดาวน์โหลด Artifact ของงานมาเก็บไว้</p>
                        <p>ด่านที่ล้มตรงนี้ยังไม่หยุด Staging เพราะ deploy-staging ยังขึ้นกับ build-images เท่านั้น ขั้นที่ 7 จะผูกให้ครบ</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>ทดลองความลับหลุดเข้า Git (15 นาที)</strong>
                        <p>สร้าง Branch ทดลอง ใส่ Token ปลอมที่มีรูปแบบเหมือนของ GitLab แล้วเปิด Merge Request:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่องพัฒนา</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch -c try-secret
echo "export const TOKEN = 'glpat-$(openssl rand -hex 10)';" &gt; api/src/notify.js
git add api/src/notify.js &amp;&amp; git commit -m "Try a leaked token"
git push -u origin try-secret</pre>
</div>
                        <p>งาน <code class="inline-code">secret-scan</code> ต้องล้มพร้อมบอก <code class="inline-code">GitLab Personal Access Token</code> ระดับ CRITICAL และบรรทัดที่พบ จากนั้นปิด Merge Request และลบ Branch</p>
                        <p>ถาม: ถ้าเป็น Token จริง การลบ Branch ช่วยได้ไหม (ไม่ได้ ใครที่ดึงไปแล้วยังมีอยู่ และ GitLab ยังเก็บ Commit นั้นไว้ ต้องไปยกเลิก Token ที่ User settings → Access tokens เป็นอย่างแรก)</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>ตัดสินใจและแก้ (35 นาที)</strong>
                        <p>นำผลจาก Artifact มากรอกในส่วนที่ 3 ของ <code class="inline-code">docs/threat-model.md</code> ทุกข้อต้องมีการตัดสินใจ สำหรับ Alpine ให้เพิ่มบรรทัด <code class="inline-code">RUN apk upgrade --no-cache</code> ใน Dockerfile ทั้งสองตัว:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">api/Dockerfile (เพิ่มหลัง ENV NODE_ENV)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>RUN apk upgrade --no-cache</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">web/Dockerfile (เพิ่มหลัง FROM caddy)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>RUN apk upgrade --no-cache</pre>
</div>
                        <p>ในการทดสอบของบทเรียนนี้ API ลดจาก 12 เหลือ 0 และ web ส่วนของ Alpine ลดจาก 43 เหลือ 0 แต่ของ Caddy ยังเหลือ 19 เพราะอยู่ในโปรแกรมที่ Caddy สร้างมาแล้ว และ Caddy 2.11.9 ซึ่งเป็นรุ่นล่าสุดตอนทดสอบยังไม่ได้แก้ ทีมจึงต้องตัดสินใจว่าจะยกเว้นชั่วคราวหรือหาทางอื่น</p>
                        <p>ถ้าเลือกยกเว้น ให้คัดลอก <code class="inline-code">trivyignore.example.yaml</code> เป็น <code class="inline-code">.trivyignore.yaml</code> แล้วใส่เฉพาะรหัสที่ด่านแจ้งใน Log ทีละข้อ ห้ามใช้วิธียกเว้นทั้งไฟล์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">trivyignore.example.yaml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ข้อยกเว้นของทีม คัดลอกเป็น .trivyignore.yaml ที่รากของ Project
# ทุกข้อต้องมี: รหัสช่องโหว่ ไฟล์ที่เกี่ยวข้อง เหตุผล ผู้ตรวจ และวันหมดอายุ
# เมื่อเลยวันหมดอายุ Trivy จะกลับมานับข้อนั้นอีก Pipeline จะล้มเพื่อบังคับให้ตรวจใหม่
vulnerabilities:
  - id: CVE-XXXX-XXXXX
    paths: ["usr/bin/caddy"]
    statement: &gt;-
      อยู่ใน Caddy ของ Image ต้นทาง ยังไม่มีรุ่นที่แก้ Caddy ของเราเสิร์ฟไฟล์นิ่งอย่างเดียว
      ไม่ได้เป็น Proxy ออกไปข้างนอก ผู้ตรวจ: ชื่อสมาชิก ตรวจใหม่เมื่อ Caddy ออกรุ่นใหม่
    expired_at: 2027-01-31</pre>
</div>
                        <p>ผู้ตรวจ Merge Request ต้องอ่านเหตุผลทุกข้อ หลังรวมแล้ว <code class="inline-code">scan-images</code> ต้องผ่าน ถ้าใครเพิ่มรหัสที่ยังมีรุ่นแก้ลงในไฟล์นี้ ถือว่าปิดด่านโดยไม่บอกใคร</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>อ่าน SBOM (15 นาที)</strong>
                        <p>ดาวน์โหลด <code class="inline-code">sbom-api.cdx.json</code> จาก Artifact ของงาน scan-images ล่าสุด แล้วตอบจากไฟล์นี้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>python3 -c "import json; print(len(json.load(open('sbom-api.cdx.json'))['components']))"
grep -A1 '"name": "express"' sbom-api.cdx.json
docker run --rm -v trivy-cache:/root/.cache -v "$PWD:/w" aquasec/trivy:0.77.0 \
  sbom --severity HIGH,CRITICAL /w/sbom-api.cdx.json</pre>
</div>
                        <p>คำสั่งสุดท้ายสแกน SBOM ซ้ำโดยไม่ต้องดึง Image ถ้าอีกเดือนมีข่าวช่องโหว่ใหม่ ทีมตรวจรุ่นที่ใช้อยู่ได้ทันทีจากไฟล์ที่เก็บไว้ ในการทดสอบของบทเรียนนี้ SBOM ของ API มี 149 ส่วนประกอบ และผลสแกนจาก SBOM ตรงกับผลจากการสแกน Image</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>ลงลายมือชื่อและตรวจก่อนติดตั้ง (45 นาที)</strong>
                        <p>สร้างคู่กุญแจบนเครื่อง tools รหัสผ่านของกุญแจสุ่มขึ้นใหม่และเก็บใน Password manager ของทีม:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>mkdir -p ~/cosign &amp;&amp; cd ~/cosign
docker run --rm -it -u "$(id -u)" -v "$PWD:/w" -w /w ghcr.io/sigstore/cosign/cosign:v3.1.7 generate-key-pair
ls</pre>
</div>
                        <p>ได้ <code class="inline-code">cosign.key</code> (กุญแจลับที่เข้ารหัสด้วยรหัสผ่าน) และ <code class="inline-code">cosign.pub</code> ใน Project ที่ Settings → CI/CD → Variables เพิ่ม <code class="inline-code">COSIGN_PRIVATE_KEY</code> แบบ <strong>File</strong> และ <code class="inline-code">COSIGN_PASSWORD</code> แบบ <strong>Masked and hidden</strong> ทั้งสองตัวเลือก <strong>Protect variable</strong> แล้วลบ <code class="inline-code">cosign.key</code> ออกจากเครื่อง tools ส่วน <code class="inline-code">cosign.pub</code> ให้วางที่ <code class="inline-code">ci/cosign.pub</code> ใน Git</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ci/sign-images.sh</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>#!/bin/sh
# ลงลายมือชื่อ Image และแนบ SBOM ไว้กับ Digest เดียวกัน
set -eu
# Cosign เชื่อเฉพาะ CA สาธารณะ ต้องเพิ่ม CA ของทีมเพื่อคุยกับ Registry
cat /etc/ssl/certs/ca-certificates.crt "$CI_SERVER_TLS_CA_FILE" &gt; "$CI_PROJECT_DIR/ca.pem"
export SSL_CERT_FILE="$CI_PROJECT_DIR/ca.pem"
echo "$CI_REGISTRY_PASSWORD" | cosign login "$CI_REGISTRY" -u "$CI_REGISTRY_USER" --password-stdin
while IFS='=' read -r name ref; do
  [ -n "$ref" ] || continue
  app=$(echo "${name%_IMAGE}" | tr 'A-Z' 'a-z')
  cosign sign --key "$COSIGN_PRIVATE_KEY" --signing-config ci/signing-config.json -y "$ref"
  cosign attest --key "$COSIGN_PRIVATE_KEY" --signing-config ci/signing-config.json -y \
    --type cyclonedx --predicate "sbom-$app.cdx.json" "$ref"
done &lt; release.env</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ci/verify-images.sh</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>#!/bin/sh
# ตรวจก่อนติดตั้ง: ทุก Image ใน release.env ต้องมีลายมือชื่อและ SBOM ที่ลงด้วยกุญแจของทีม
set -eu
cat /etc/ssl/certs/ca-certificates.crt "$CI_SERVER_TLS_CA_FILE" &gt; "$CI_PROJECT_DIR/ca.pem"
export SSL_CERT_FILE="$CI_PROJECT_DIR/ca.pem"
echo "$CI_REGISTRY_PASSWORD" | cosign login "$CI_REGISTRY" -u "$CI_REGISTRY_USER" --password-stdin
while IFS='=' read -r name ref; do
  [ -n "$ref" ] || continue
  # ไม่ใช้ Transparency log สาธารณะ จึงบอก cosign ว่าไม่ต้องหาบันทึกในนั้น
  cosign verify --key ci/cosign.pub --rekor-threshold=0 "$ref" &gt; /dev/null
  cosign verify-attestation --key ci/cosign.pub --rekor-threshold=0 --type cyclonedx "$ref" &gt; /dev/null
  echo "ผ่าน: $ref"
done &lt; release.env</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.gitlab-ci.yml (เพิ่ม)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ผ่านการสแกนแล้วเท่านั้นจึงลงลายมือชื่อ กุญแจลับอยู่ในตัวแปรแบบ Protected ใช้ได้เฉพาะ main
sign-images:
  stage: scan
  image:
    name: ghcr.io/sigstore/cosign/cosign:v3.1.7-dev
    entrypoint: [""]
  tags: [build]
  interruptible: false
  needs: [build-images, scan-images]
  rules:
    - if: $CI_COMMIT_BRANCH == $CI_DEFAULT_BRANCH
  script:
    - sh ci/sign-images.sh

# ฝั่งผู้ติดตั้งตรวจเอง ใช้เพียงกุญแจสาธารณะใน Git ทั้ง Staging และ Production
verify-images:
  stage: scan
  image:
    name: ghcr.io/sigstore/cosign/cosign:v3.1.7-dev
    entrypoint: [""]
  needs:
    - job: build-images
      optional: true
    - job: sign-images
      optional: true
    - job: release
      optional: true
  rules:
    - if: $CI_COMMIT_BRANCH == $CI_DEFAULT_BRANCH
    - if: $CI_COMMIT_TAG
  script:
    - sh ci/verify-images.sh</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.gitlab-ci.yml (แก้ needs)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>deploy-staging:
  needs: [build-images, verify-images]
...
deploy-production:
  needs: [release, verify-images]</pre>
</div>
                        <p>ที่ Settings → Packages and registries → Cleanup policies ถ้าเปิดไว้ ให้เพิ่ม <code class="inline-code">sha256-.*</code> ในช่องป้ายที่ต้องเก็บ หลังรวมแล้วต้องเห็นลำดับ scan-images → sign-images → verify-images → deploy-staging ในการทดสอบของบทเรียนนี้ sign-images ครั้งแรกใช้ราว 1 นาทีเพราะต้องดึง Image ของ cosign ส่วน verify-images ใช้ราว 5 วินาที</p>
                        <p>ลองพิสูจน์ว่าด่านได้ผล: ที่เครื่อง tools สร้าง Image ทับป้ายด้วยมือแล้ว push จากนั้นตรวจด้วยกุญแจสาธารณะ ต้องได้ <code class="inline-code">no signatures found</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker login registry.team1.vecskill.ovec -u mind --password-stdin &lt; ~/.gitlab-pat
printf 'FROM registry.team1.vecskill.ovec/team1/devops-project/api:main\nLABEL note=handmade\n' | docker build -t registry.team1.vecskill.ovec/team1/devops-project/api:handmade -
docker push registry.team1.vecskill.ovec/team1/devops-project/api:handmade
docker run --rm -u "$(id -u)" -e DOCKER_CONFIG=/cfg -v ~/.docker:/cfg:ro -v "$PWD:/w" \
  -v /opt/infra/team-root.crt:/etc/ssl/certs/team-root.pem:ro \
  ghcr.io/sigstore/cosign/cosign:v3.1.7 \
  verify --key /w/cosign.pub --rekor-threshold=0 registry.team1.vecskill.ovec/team1/devops-project/api:handmade</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>x509: certificate signed by unknown authority</strong> ในงาน sign — สคริปต์ต้องรวม CA ของทีมไว้ใน <code class="inline-code">SSL_CERT_FILE</code> ก่อน</li>
                                <li><strong>sign-images ไม่ทำงาน</strong> — ตัวแปร Protected ใช้ได้เฉพาะ Branch และ tag ที่ป้องกันไว้ และงานนี้ต้องใช้ Runner ป้ายกำกับ build</li>
                                <li><strong>no signatures found ทั้งที่เพิ่งลงชื่อ</strong> — Cleanup policy ลบป้าย sha256-... ไปแล้ว</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>สแกนเว็บที่ทำงานอยู่ด้วย ZAP (40 นาที)</strong>
                        <p>ลองสแกน Staging แบบ Baseline ก่อนแก้ ZAP เข้าแบบผู้ใช้ภายนอก ไม่ได้โจมตีจริง แต่<strong>ห้ามสแกนระบบที่ไม่ใช่ของทีม</strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>mkdir -p ~/zap &amp;&amp; chmod a+w ~/zap
docker run --rm -v ~/zap:/zap/wrk zaproxy/zap-stable:2.17.1 \
  zap-baseline.py -t https://staging.team1.vecskill.ovec -I -r before.html</pre>
</div>
                        <p>ในการทดสอบของบทเรียนนี้พบคำเตือน 9 ชนิด เช่น ไม่มี Content-Security-Policy, ไม่มี X-Content-Type-Options และ <strong>รหัสผ่านอยู่ใน URL</strong> เพราะฟอร์ม login ไม่ได้ระบุ <code class="inline-code">method</code> ถ้า JavaScript โหลดไม่สำเร็จ เบราว์เซอร์จะส่งรหัสผ่านไปกับ URL แบบ GET แก้ฟอร์มทั้งสองใน <code class="inline-code">web/src/index.html</code> ให้เป็น <code class="inline-code">method="post"</code> แล้วเพิ่ม Header ในส่วนที่เสิร์ฟไฟล์ของ <code class="inline-code">web/Caddyfile</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">web/Caddyfile (ส่วนที่แก้)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>	handle {
		root * /srv
		file_server
		header {
			Cache-Control "no-cache"
			# อนุญาตเฉพาะไฟล์จากเว็บนี้เอง และห้ามเว็บอื่นนำหน้านี้ไปซ้อนใน iframe
			Content-Security-Policy "default-src 'self'; frame-ancestors 'none'; base-uri 'self'; form-action 'self'; object-src 'none'"
			X-Frame-Options DENY
			X-Content-Type-Options nosniff
			Referrer-Policy no-referrer
			Permissions-Policy "camera=(), microphone=(), geolocation=()"
			Cross-Origin-Opener-Policy same-origin
			Cross-Origin-Resource-Policy same-origin
		}
	}</pre>
</div>
                        <p>Header สำหรับ HTTPS (<code class="inline-code">Strict-Transport-Security</code>) ต้องอยู่ที่ Caddy ตัวหน้าบนเครื่อง ซึ่งตั้งแต่หน่วยที่ 8 ดูแลโดย Project infra ให้แก้ <code class="inline-code">roles/deploy/files/app/Caddyfile</code> แล้วรัน Ansible และแก้ <code class="inline-code">deploy/Caddyfile</code> ของ devops-project ให้ตรงกัน เพราะเป็นต้นฉบับของไฟล์นี้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">infra: roles/deploy/files/app/Caddyfile</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>{
	acme_ca https://{$CA_HOST}/acme/local/directory
	acme_ca_root /etc/caddy/team-root.crt
}

{$SITE} {
	# บอกเบราว์เซอร์ให้ใช้ HTTPS กับชื่อนี้เสมอเป็นเวลา 1 ปี
	header Strict-Transport-Security "max-age=31536000"
	reverse_proxy frontend:8080 {
		# ระหว่างเปลี่ยนรุ่น ให้รอ frontend กลับมาแทนการตอบ 502 ทันที
		lb_try_duration 30s
	}
}</pre>
</div>
                        <p>เมื่อทั้งสองรวมแล้ว เพิ่มกติกาของทีมและงานสแกนหลังขึ้น Staging:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ci/zap-rules.tsv</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># กติกาของทีม: รหัสกฎ&lt;TAB&gt;FAIL/WARN/IGNORE&lt;TAB&gt;เหตุผล
10020	FAIL	(ห้ามซ้อนหน้าใน iframe)
10021	FAIL	(ต้องมี nosniff)
10038	FAIL	(ต้องมี CSP)
10024	FAIL	(ห้ามส่งรหัสผ่านใน URL)
10202	IGNORE	(ใช้ JWT ใน Authorization header ไม่ใช้ Cookie จึงไม่เสี่ยง CSRF)
10035	FAIL	(ทุกหน้าต้องบังคับ HTTPS ด้วย HSTS)</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.gitlab-ci.yml (เพิ่ม)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># หลังขึ้น Staging แล้ว ลองเข้าแบบผู้ใช้ภายนอก ด้วยกติกาใน ci/zap-rules.tsv
zap-staging:
  stage: deploy
  image: ${HUB}/zaproxy/zap-stable:2.17.1
  needs: [deploy-staging]
  rules:
    - if: $CI_COMMIT_BRANCH == $CI_DEFAULT_BRANCH
  script:
    - mkdir -p /zap/wrk &amp;&amp; cp ci/zap-rules.tsv /zap/wrk/
    - zap-baseline.py -t https://staging.team1.vecskill.ovec -c zap-rules.tsv -I -r zap-staging.html &amp;&amp; rc=0 || rc=$?
    - cp /zap/wrk/zap-staging.html .
    - exit $rc
  artifacts:
    when: always
    paths: [zap-staging.html]
    expire_in: 30 days</pre>
</div>
                        <p>ในการทดสอบของบทเรียนนี้ หลังแก้ คำเตือนเหลือ 2 ชนิด: Anti-CSRF ซึ่งทีมยกเว้นเพราะใช้ JWT ใน Header ไม่ใช้ Cookie และ Cross-Origin-Embedder-Policy ซึ่งยังเป็นคำเตือน งาน zap-staging ใช้เวลาราว 45 วินาที แต่ครั้งแรกต้องดึง Image ขนาดราว 3.5 GB ผ่าน Dependency Proxy</p>
                        <p>กติกาใน <code class="inline-code">zap-rules.tsv</code> ทำให้ด่านล้มเฉพาะข้อที่ทีมตกลงว่าต้องไม่เกิดอีก ทดสอบกับรุ่นก่อนแก้ได้ผล FAIL 4 ข้อ ส่วนรุ่นที่แก้แล้วผ่าน</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>Permission denied ที่ /zap/wrk</strong> — ZAP ทำงานด้วยผู้ใช้ uid 1000 โฟลเดอร์ที่เชื่อมต้องเขียนได้</li>
                                <li><strong>Failed to access summary file</strong> หรือไม่มี URL ให้สแกน — ชื่อ staging ไม่ตรง หรือเครื่อง tools ยังไม่เชื่อ CA ของทีม</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 9</div>
                    <div class="step-detail">
                        <strong>ขึ้น Production ด้วย Image ที่ตรวจแล้ว (10 นาที)</strong>
                        <p>ติด tag รุ่นใหม่ตามหน่วยที่ 7 ใน Pipeline ของ tag ต้องเห็นงาน <code class="inline-code">verify-images</code> ก่อนปุ่ม deploy-production ในการทดสอบของบทเรียนนี้ verify-images ของ tag <code class="inline-code">v1.3.0</code> ผ่านเพราะ Image รุ่น 1.3.0 มี Digest เดียวกับที่ลงชื่อไว้ตอนอยู่บน main แม้ชื่อป้ายจะต่างกัน</p>
                        <p>ปิดท้ายด้วยการทบทวน <code class="inline-code">docs/threat-model.md</code>: ช่องใดที่เคยเป็น <strong>ยังขาด</strong> ตอนนี้มีด่านแล้ว และข้อใดยังเหลือให้หน่วยต่อไป เช่น การเฝ้าดู Log ในหน่วยที่ 11</p>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมด่าน scan-images ไม่ล้มทุกช่องโหว่ที่พบ</summary><p style="margin:8px 0 0;">ถ้าล้มทุกข้อ รวมทั้งข้อที่ยังไม่มีทางแก้ Pipeline จะไม่เคยผ่าน ทีมจะเลิกสนใจผล ด่านจึงล้มเฉพาะข้อที่ร้ายแรงและแก้ได้ ส่วนที่เหลือยังอยู่ในรายงานเต็ม</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">SBOM ช่วยอะไรเมื่อมีข่าวช่องโหว่ใหม่</summary><p style="margin:8px 0 0;">ค้นได้ทันทีว่า Image รุ่นใดมีส่วนประกอบนั้น และสแกน SBOM ซ้ำได้โดยไม่ต้องดึง Image</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมลงลายมือชื่อที่ Digest ไม่ใช่ที่ชื่อป้าย</summary><p style="margin:8px 0 0;">ป้ายย้ายไปชี้ Image อื่นได้ แต่ Digest คือค่าที่คำนวณจากเนื้อของ Image ถ้าเนื้อเปลี่ยน Digest ก็เปลี่ยน ลายมือชื่อเดิมจึงใช้ไม่ได้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ถ้าพบ Token จริงใน Commit ที่ push แล้ว ต้องทำอะไรก่อน</summary><p style="margin:8px 0 0;">ยกเลิก Token นั้นก่อน แล้วจึงแก้โค้ด เพราะคนที่ดึงไปแล้วยังมีอยู่ และประวัติของ Git ยังเก็บไว้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไม ZAP พบสิ่งที่ SonarQube และ Trivy ไม่พบ</summary><p style="margin:8px 0 0;">ZAP เห็นระบบที่ทำงานจริง เช่น Header ที่ Caddy ส่ง และฟอร์มที่ส่งแบบ GET ซึ่งไม่อยู่ในโค้ดหรือแพ็กเกจโดยตรง</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ข้อยกเว้นที่ดีต้องมีอะไรบ้าง</summary><p style="margin:8px 0 0;">รหัสช่องโหว่และไฟล์ที่เกี่ยวข้องเฉพาะเจาะจง เหตุผล ผู้ตรวจ และวันหมดอายุ ผ่านการตรวจใน Merge Request</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 9: ด่านความปลอดภัยของทีม</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานทีม ส่งเป็นลิงก์ใน GitLab ของ devops-project ก่อนเรียนสัปดาห์ที่ 12:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>docs/threat-model.md</strong> ครบทุกหมวดของ STRIDE พร้อมการตัดสินใจเรื่องช่องโหว่ทุกข้อ</li>
                    <li><strong>Pipeline บน main</strong> ที่มี secret-scan, scan-images, sign-images, verify-images และ zap-staging ผ่านทั้งหมด</li>
                    <li><strong>หลักฐานว่าด่านทำงาน</strong> Merge Request ที่ secret-scan ล้ม, ผลก่อนและหลังแก้ของ Trivy และ ZAP, ผลตรวจ Image ที่ push เอง</li>
                    <li><strong>Pipeline ของ tag</strong> ที่ verify-images ผ่านก่อนขึ้น Production</li>
                    <li><strong>รายบุคคล:</strong> เลือกช่องโหว่หนึ่งข้อจากรายงานของทีม อธิบายว่าเหตุใดจึงแก้ก่อนหรือแก้ทีหลัง โดยใช้คำถามในเรื่องที่ 9.6</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 10 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• Threat model และการตัดสินใจมีเหตุผล (3 คะแนน)</li>
                    <li>• ด่านใน Pipeline ครบและผ่าน (3 คะแนน)</li>
                    <li>• หลักฐานว่าด่านจับได้จริง (2 คะแนน)</li>
                    <li>• คำอธิบายรายบุคคลถูกต้อง (2 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="assets/js/devsecops-practice.js?v=<?php echo filemtime(__DIR__ . "/assets/js/devsecops-practice.js"); ?>"></script>
</body>

</html>
