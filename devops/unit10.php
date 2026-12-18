<?php
$base_dir = "../";
$active_nav = "devops";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 10: Orchestration ด้วย Kubernetes</title>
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
            <h2>หน่วยที่ 10: Orchestration ด้วย Kubernetes</h2>
            <p>สัปดาห์ที่ 12–13 | เวลาเรียน 10 ชั่วโมง (ทฤษฎี 2 ชม. ปฏิบัติ 8 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>บอกสภาพที่ต้องการ ไม่ใช่ลำดับคำสั่ง</strong> แล้วให้ระบบคอยทำให้ของจริงตรงกับที่บอกไว้ตลอดเวลา</p>
                    <p><strong>เครื่องดับได้เสมอ</strong> ระบบที่ดีวางสำเนาไว้หลายเครื่อง และรู้ว่าส่วนใดยังย้ายเองไม่ได้</p>
                    <p><strong>Git คือแหล่งความจริงเดียว</strong> เปลี่ยนรุ่นและย้อนรุ่นด้วย Commit ไม่ใช่ด้วยคำสั่งบนคลัสเตอร์</p>
                </div>
            </section>

            <div class="link-course-box">
                📦 <strong>ต่อจากหน่วยที่ 7–9</strong>
                <p style="margin: 8px 0 0;">ใช้ Image ที่ผ่านการสแกนและลงลายมือชื่อจาก<a href="unit09.php">หน่วยที่ 9</a> เพิ่มเครื่องด้วย Project infra ของ<a href="unit08.php">หน่วยที่ 8</a> และต่อ Pipeline ของ<a href="unit07.php">หน่วยที่ 7</a> ให้ขึ้นรุ่นบน Kubernetes ผ่าน Git ไฟล์ใหม่อยู่ใน <a href="assets/lab/k8s-kit.zip" download>k8s-kit.zip</a></p>
            </div>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบาย Desired state และ Reconciliation loop ได้<br>2. อธิบายการจัดวาง Pod ตาม requests และสาเหตุของ Pending ได้<br>3. อธิบายกลไก Self-healing และข้อจำกัดของงานที่มีข้อมูลได้<br>4. อธิบาย Gateway API และหลักของ GitOps ได้<br>5. เปรียบเทียบ Kubernetes กับ Docker Swarm และ Compose ได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. ติดตั้งคลัสเตอร์ k3s 3 เครื่องบนเครือข่ายภายในได้<br>2. เขียน Manifest พร้อม Probe, requests และ NetworkPolicy ได้<br>3. ทดสอบการฟื้นตัวและวัดผลกระทบต่อผู้ใช้ได้<br>4. ตั้ง GitOps ด้วย Argo CD และให้ Pipeline ขึ้นรุ่นผ่าน Git ได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. เปลี่ยนระบบผ่าน Git เท่านั้นหลังเปิด GitOps<br>2. รายงานผลการทดสอบตามจริง รวมทั้งช่วงที่ระบบใช้งานไม่ได้</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 10</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-10-1">เรื่องที่ 10.1: ทำไมต้อง Orchestration</a></li>
                    <li><a href="#topic-10-2">เรื่องที่ 10.2: Desired state</a></li>
                    <li><a href="#topic-10-3">เรื่องที่ 10.3: Scheduling</a></li>
                    <li><a href="#topic-10-4">เรื่องที่ 10.4: Self-healing</a></li>
                    <li><a href="#topic-10-5">เรื่องที่ 10.5: Gateway API</a></li>
                    <li><a href="#topic-10-6">เรื่องที่ 10.6: GitOps</a></li>
                    <li><a href="#topic-10-7">เรื่องที่ 10.7: Kubernetes หรือ Swarm</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: ระบบคะแนนบน Kubernetes (10 ขั้นตอน)</a></li>
                    <li><a href="#review">คำถามทบทวน</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>หน่วยนี้มี<strong>แบบฝึก 3 ชุด</strong>ในหน้าเว็บ: เลือก Object ให้ตรงงาน, Probe แบบใดรับมือ และเปลี่ยนระบบด้วยวิธีใดเมื่อใช้ GitOps</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <h4 class="topic-title" id="topic-10-1">เรื่องที่ 10.1: ทำไมต้อง Orchestration</h4>
                <p>ตั้งแต่หน่วยที่ 2 ระบบคะแนนทำงานด้วย Docker Compose บนเครื่องเดียวต่อสภาพแวดล้อม วิธีนี้เรียบง่ายและเพียงพอสำหรับระบบเล็ก แต่มีคำถามที่ Compose ตอบไม่ได้: <strong>ถ้าเครื่อง production ดับ ใครย้ายงานไปเครื่องอื่น</strong> ถ้าคนใช้มากขึ้นจะเพิ่มกำลังอย่างไร และเมื่อมีสิบระบบ จะรู้ได้อย่างไรว่าแต่ละระบบควรอยู่เครื่องใด</p>
                <p><strong>Orchestrator</strong> มองเครื่องหลายเครื่องเป็นกลุ่มเดียวเรียกว่า<strong>คลัสเตอร์</strong> ทีมบอกเพียงว่าต้องการอะไร เช่น api สองตัว แต่ละตัวใช้ CPU เท่าไร ส่วนการเลือกเครื่อง เริ่มใหม่เมื่อล่ม และเปลี่ยนรุ่นทีละตัว เป็นหน้าที่ของระบบ</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="18%">สถานการณ์</th><th width="41%">Compose บนเครื่องเดียว</th><th>Kubernetes</th></tr>
                    <tr><td>เครื่องดับ</td><td>ทั้งระบบหยุด จนกว่าจะมีคนเปิดเครื่อง</td><td>สร้าง Pod ใหม่บนเครื่องที่เหลือ</td></tr>
                    <tr><td>โปรเซสค้าง</td><td>restart: unless-stopped ช่วยเฉพาะกรณีโปรเซสจบ</td><td>Probe ตรวจแล้วเริ่มใหม่ หรือหยุดส่งงานให้</td></tr>
                    <tr><td>เปลี่ยนรุ่น</td><td>deploy-app หยุดตัวเก่าแล้วเปิดตัวใหม่</td><td>Rolling update ทีละตัว ตัวเก่าอยู่จนตัวใหม่พร้อม</td></tr>
                    <tr><td>เพิ่มกำลัง</td><td>แก้ไฟล์แล้วติดตั้งเองทีละเครื่อง</td><td>เปลี่ยนตัวเลข หรือให้ HPA ปรับตามโหลด</td></tr>
                    <tr><td>รู้ว่าอะไรรันอยู่</td><td>SSH เข้าไปดูทีละเครื่อง</td><td>ถาม API server ที่เดียว</td></tr>
                </table>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit10-cluster.svg" alt="เครื่อง tools มี GitLab, Registry, DNS และ CA ส่วนคลัสเตอร์มี 3 เครื่อง k8s1 เป็น server ทุกเครื่องรัน Pod ได้ Gateway รับคำขอทุกเครื่องแล้วส่งต่อไปยัง Pod ที่พร้อม db-0 ผูกกับดิสก์ของเครื่องเดียว" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 10.1:</strong> คลัสเตอร์ของทีมที่สร้างในหน่วยนี้
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>ราคาที่ต้องจ่ายคือความซับซ้อน Kubernetes มีแนวคิดใหม่จำนวนมาก และกินทรัพยากรเอง ในการทดสอบของบทเรียนนี้ เครื่อง server ใช้หน่วยความจำราว 1.3 GB ก่อนจะมีแอปของทีมมากนัก ระบบที่มีเครื่องเดียวและหยุดได้บ้าง อาจคุ้มกว่าที่จะใช้ Compose ต่อไป</p>
                <h4 class="topic-title" id="topic-10-2">เรื่องที่ 10.2: Desired state และ Reconciliation</h4>
                <p>หัวใจของ Kubernetes คือ<strong>สภาพที่ต้องการ (Desired state)</strong> ทีมเขียนไฟล์ YAML บอกว่าต้องการอะไร ส่งให้ API server เก็บไว้ จากนั้น<strong>Controller</strong> หลายตัวคอยเทียบกับ<strong>สภาพจริง</strong>ตลอดเวลา ถ้าต่างกันก็ลงมือแก้ วนซ้ำไม่มีวันจบ เรียกว่า <strong>Reconciliation loop</strong></p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit10-reconcile.svg" alt="ด้านซ้ายคือสภาพที่ต้องการ api 2 ตัว ด้านขวาคือสภาพจริงที่เหลือ 1 ตัวเพราะเครื่องดับ Controller ตรงกลางเทียบสองด้านแล้วสร้าง Pod ใหม่" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 10.2:</strong> Controller ทำให้ของจริงตรงกับที่ต้องการ
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="18%">ส่วน</th><th width="44%">หน้าที่</th><th>หมายเหตุ</th></tr>
                    <tr><td>API server</td><td>ประตูเดียวของคลัสเตอร์ ตรวจสิทธิ์ แล้วเก็บสภาพที่ต้องการ</td><td>kubectl, Argo CD และ Controller ทุกตัวคุยผ่านที่นี่</td></tr>
                    <tr><td>Datastore</td><td>ฐานข้อมูลของคลัสเตอร์</td><td>k3s เครื่องเดียวใช้ SQLite, หลายเครื่องใช้ etcd</td></tr>
                    <tr><td>Scheduler</td><td>เลือกเครื่องให้ Pod ใหม่</td><td>ดูจาก requests และกติกาการกระจาย</td></tr>
                    <tr><td>Controller manager</td><td>Controller ของ Deployment, Node, HPA ฯลฯ</td><td>ตัวที่ลงมือแก้เมื่อของจริงต่างจากที่ต้องการ</td></tr>
                    <tr><td>kubelet</td><td>อยู่บนทุกเครื่อง สั่ง containerd และรัน Probe</td><td>รายงานสภาพของเครื่องและ Pod</td></tr>
                </table>
                <p>Object ที่ใช้ในหน่วยนี้มีไม่มาก <strong>Pod</strong> คือหน่วยเล็กที่สุดที่ถูกวางบนเครื่อง มักมี Container เดียว <strong>Deployment</strong> ดูแล Pod ที่เหมือนกันหลายตัวและการเปลี่ยนรุ่น <strong>StatefulSet</strong> ใช้กับงานที่มีข้อมูล Pod มีชื่อคงที่และดิสก์ของตัวเอง <strong>Service</strong> ให้ชื่อและ IP คงที่ที่กระจายคำขอไปยัง Pod ที่พร้อม <strong>Secret</strong> และ <strong>ConfigMap</strong> เก็บค่าตั้งแยกจาก Image ทั้งหมดอยู่ใน <strong>Namespace</strong> เดียวกัน คือ score</p>
                <p><strong>k3s</strong> เป็น Kubernetes ที่ผ่านการรับรองมาตรฐาน รวมอยู่ในโปรแกรมเดียว ใช้หน่วยความจำน้อย และมีส่วนที่ต้องใช้มาให้ครบ เช่น Traefik, ที่เก็บข้อมูลบนดิสก์ของเครื่อง (local-path), metrics-server และตัวบังคับ NetworkPolicy จึงเหมาะกับเครื่องจำนวนน้อยแบบของทีม คำสั่งและไฟล์ YAML ทั้งหมดใช้กับ Kubernetes ทั่วไปได้</p>
                <div id="object-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-10-3">เรื่องที่ 10.3: Scheduling</h4>
                <p>เมื่อมี Pod ใหม่ Scheduler ดู <strong>requests</strong> ซึ่งคือทรัพยากรที่ Pod ขอจองไว้ แล้วหาเครื่องที่ยังมีที่ว่างพอ ส่วน <strong>limits</strong> คือเพดานขณะทำงาน ถ้าใช้หน่วยความจำเกินเพดาน Container จะถูกปิดและเริ่มใหม่ (OOMKilled) ระบบคะแนนตั้งค่าไว้ดังนี้:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="14%">งาน</th><th width="43%">requests (จอง)</th><th>limits (เพดาน)</th></tr>
                    <tr><td>api</td><td>CPU 100m, หน่วยความจำ 128Mi</td><td>หน่วยความจำ 256Mi</td></tr>
                    <tr><td>web</td><td>CPU 50m, หน่วยความจำ 32Mi</td><td>หน่วยความจำ 128Mi</td></tr>
                    <tr><td>db</td><td>CPU 100m, หน่วยความจำ 256Mi</td><td>หน่วยความจำ 512Mi</td></tr>
                </table>
                <p><code class="inline-code">100m</code> คือ 0.1 CPU ค่า requests ที่ต่ำเกินจริงทำให้เครื่องรับงานเกินกำลัง ส่วนค่าที่สูงเกินทำให้ที่ว่างหมดทั้งที่เครื่องยังว่าง ถ้าไม่มีเครื่องใดว่างพอ Pod จะค้างที่ <strong>Pending</strong> พร้อมเหตุผล เช่นในการทดสอบของบทเรียนนี้ที่ขอ CPU 64 ตัว:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">kubectl describe pod (ส่วน Events)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>0/3 nodes are available: 3 Insufficient cpu.</pre>
</div>
                <p>กติกาอื่นที่ใช้ในหน่วยนี้: <strong>topologySpreadConstraints</strong> ขอให้กระจาย Pod ชนิดเดียวกันไปคนละเครื่อง เพื่อไม่ให้เครื่องเดียวดับแล้วหายหมด และ <strong>podAntiAffinity</strong> ห้าม Traefik สองตัวอยู่เครื่องเดียวกัน Kubernetes ไม่ย้าย Pod ที่ทำงานอยู่แล้วเพื่อจัดสมดุลใหม่ เมื่อเครื่องที่ดับกลับมา เครื่องนั้นจะว่างจนกว่าจะมี Pod ใหม่</p>
                <h4 class="topic-title" id="topic-10-4">เรื่องที่ 10.4: Self-healing</h4>
                <p>Kubernetes รู้ว่าโปรเซสยังทำงานอยู่ แต่ไม่รู้ว่าแอป<strong>ใช้งานได้จริง</strong>หรือไม่ ทีมจึงต้องบอกวิธีตรวจด้วย <strong>Probe</strong> และต้องเลือกให้ถูกชนิด เพราะผลของแต่ละชนิดต่างกันมาก:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="17%">Probe</th><th width="20%">คำถาม</th><th width="33%">เมื่อไม่ผ่าน</th><th>ในระบบคะแนน</th></tr>
                    <tr><td>readinessProbe</td><td>พร้อมรับคำขอไหม</td><td>ถอด Pod ออกจาก Service ชั่วคราว ไม่เริ่มใหม่</td><td>/api/health ซึ่งตรวจฐานข้อมูลด้วย</td></tr>
                    <tr><td>livenessProbe</td><td>โปรเซสยังมีชีวิตไหม</td><td>เริ่ม Container ใหม่</td><td>ต้องไม่ขึ้นกับระบบอื่น</td></tr>
                    <tr><td>startupProbe</td><td>เริ่มเสร็จหรือยัง</td><td>ระหว่างรอ ยังไม่ใช้ liveness</td><td>แอปที่เริ่มช้ามาก</td></tr>
                </table>
                <p>ความผิดพลาดที่พบจริงในการทดสอบของบทเรียนนี้: ตอนแรก liveness ของ api เรียก <code class="inline-code">/api/health</code> เหมือน readiness เมื่อเครื่องที่มีฐานข้อมูลดับ api ทุกตัวไม่ผ่าน liveness และถูกเริ่มใหม่วนไป (CrashLoopBackOff) ทั้งที่ตัว api เองไม่ได้เสีย ฐานข้อมูลล่มครั้งเดียวจึงกลายเป็นทุกอย่างล่ม หน่วยนี้จึงให้ liveness ตรวจเพียงว่าพอร์ตยังรับการเชื่อมต่อ ทางที่ดีกว่าคือเพิ่ม Endpoint ที่ตรวจเฉพาะตัวแอป เช่น <code class="inline-code">/api/live</code></p>
                <p>เมื่อ<strong>เครื่องดับทั้งเครื่อง</strong> ไม่มี kubelet รายงาน Kubernetes ต้องรอก่อนตัดสินว่าเครื่องหายไปจริง ไม่ใช่แค่เครือข่ายสะดุด ผลจากการทดสอบของบทเรียนนี้:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="26%">การทดลอง</th><th width="17%">เครื่องเป็น NotReady</th><th width="17%">Pod ใหม่บนเครื่องอื่น</th><th>ผลต่อผู้ใช้</th></tr>
                    <tr><td>ค่าเริ่มต้น, Traefik ตัวเดียว</td><td>ราว 40–60 วินาที</td><td>ราว 5.5 นาที</td><td>ใช้งานไม่ได้ราว 6 นาที เพราะ Traefik ตัวเดียวอยู่บนเครื่องที่ดับ</td></tr>
                    <tr><td>Traefik 2 ตัวคนละเครื่อง, tolerationSeconds 30</td><td>ราว 40–60 วินาที</td><td>ราว 1.5 นาที</td><td>28 จาก 316 คำขอล้มใน 50 วินาทีแรก จากนั้นปกติ</td></tr>
                    <tr><td>ปิดเครื่องที่มี db-0</td><td>ราว 40–60 วินาที</td><td>db-0 ไม่ย้าย</td><td>ส่วน API ใช้งานไม่ได้จนเครื่องกลับมา แล้วฟื้นใน 11 วินาที ข้อมูลครบ</td></tr>
                </table>
                <p>db-0 ไม่ย้ายด้วยเหตุผลสองชั้น ข้อมูลอยู่บนดิสก์ของเครื่องนั้น (local-path) ย้ายไปก็ไม่มีข้อมูล และ StatefulSet จะไม่สร้างตัวแทนจนกว่าจะแน่ใจว่าตัวเดิมหยุดแล้ว เพื่อไม่ให้มีฐานข้อมูลสองตัวเขียนข้อมูลเดียวกัน <strong>Self-healing ใช้ได้ดีกับงานที่ไม่มีข้อมูล</strong> ส่วนฐานข้อมูลต้องมีแผนของตัวเอง เช่น ตัวสำรองแบบ Replication, ดิสก์ที่ย้ายตามได้ หรือวางไว้นอกคลัสเตอร์ และต้องมี Backup เสมอ</p>
                <div id="probe-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-10-5">เรื่องที่ 10.5: Gateway API</h4>
                <p>Pod และ Service มี IP ภายในคลัสเตอร์เท่านั้น ผู้ใช้ข้างนอกเข้าผ่าน<strong>ประตูหน้า</strong> ซึ่งเดิมใช้ Object ชื่อ Ingress และตัวที่นิยมที่สุดคือ ingress-nginx ซึ่งโครงการ Kubernetes ประกาศหยุดพัฒนาและหยุดแก้ช่องโหว่ไปแล้วเมื่อมีนาคม 2026 ทางที่แนะนำคือ <strong>Gateway API</strong> ซึ่งแยกหน้าที่ตามผู้รับผิดชอบ:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="18%">Object</th><th width="24%">ใครดูแล</th><th>บอกอะไร</th></tr>
                    <tr><td>GatewayClass</td><td>ผู้ให้บริการคลัสเตอร์</td><td>ใช้ตัวใดเป็นประตู ในหน่วยนี้คือ traefik ที่มากับ k3s</td></tr>
                    <tr><td>Gateway</td><td>ผู้ดูแลคลัสเตอร์</td><td>เปิดพอร์ตใด ชื่อโดเมนใด ใบรับรองใด</td></tr>
                    <tr><td>HTTPRoute</td><td>ทีมของแอป</td><td>เส้นทางใดไป Service ใด เช่น /api ไป api ที่เหลือไป web</td></tr>
                </table>
                <p>ใบรับรอง HTTPS ใช้ <strong>cert-manager</strong> ขอจาก CA ของทีมด้วย ACME แบบเดียวกับที่ Caddy ทำในหน่วยที่ 2 เมื่อใบใกล้หมดอายุก็ขอใหม่เอง ตัว Header <code class="inline-code">Strict-Transport-Security</code> ที่เคยใส่ใน Caddy ตัวหน้าในหน่วยที่ 9 ย้ายมาอยู่ใน HTTPRoute เพราะ Gateway คือตัวหน้าของระบบนี้แล้ว</p>
                <h4 class="topic-title" id="topic-10-6">เรื่องที่ 10.6: GitOps</h4>
                <p>หน่วยที่ 7 ใช้วิธี <strong>Push</strong>: Pipeline ถือกุญแจ SSH แล้วสั่งเครื่องปลายทาง หน่วยนี้ใช้วิธี <strong>Pull</strong>: <strong>Argo CD</strong> ซึ่งอยู่ในคลัสเตอร์ คอยอ่าน deploy repo แล้วทำให้คลัสเตอร์ตรงกับ Git ตลอดเวลา หลักของ GitOps ตาม OpenGitOps มี 4 ข้อ:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="22%">หลัก</th><th width="40%">ความหมาย</th><th>ในหน่วยนี้</th></tr>
                    <tr><td>Declarative</td><td>เก็บสภาพที่ต้องการ ไม่ใช่ลำดับคำสั่ง</td><td>ไฟล์ YAML ใน deploy repo</td></tr>
                    <tr><td>Versioned and immutable</td><td>ทุกการเปลี่ยนมีประวัติ แก้ย้อนหลังไม่ได้</td><td>Commit ใน Git รุ่นของ Image ระบุด้วย Digest</td></tr>
                    <tr><td>Pulled automatically</td><td>ตัวติดตั้งดึงเอง ไม่ต้องให้ใครส่งมา</td><td>Argo CD ตรวจ Git ทุกราว 3 นาที</td></tr>
                    <tr><td>Continuously reconciled</td><td>ของจริงต่างจาก Git เมื่อไรก็แก้กลับ</td><td>selfHeal ใน Application</td></tr>
                </table>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit10-gitops.svg" alt="แบบ Push Pipeline ใช้กุญแจ SSH สั่งเครื่อง production แบบ Pull Pipeline เพียงเขียน Digest ใหม่ลง deploy repo แล้ว Argo CD ในคลัสเตอร์ดึงไปติดตั้ง" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 10.3:</strong> Push เทียบกับ Pull
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>ผลที่ตามมา: <strong>ย้อนรุ่นด้วย <code class="inline-code">git revert</code></strong> ไม่ใช่ <code class="inline-code">kubectl rollout undo</code> เพราะ Argo CD จะแก้กลับให้ตรงกับ Git ภายในไม่กี่วินาที ความลับไม่ควรอยู่ใน Git แม้เป็น Repository ส่วนตัว หน่วยนี้สร้าง Secret ด้วยมือครั้งเดียว ระบบใหญ่ใช้ตัวช่วยเช่น External Secrets ที่ดึงจาก Vault หรือ Sealed Secrets ที่เก็บเฉพาะค่าที่เข้ารหัสแล้วใน Git</p>
                <p>แยก Repository ของโค้ด (devops-project) ออกจาก deploy repo เพื่อให้ Commit ที่เปลี่ยนรุ่นไม่ไปปลุก Pipeline ของโค้ดซ้ำ และให้สิทธิ์ต่างกันได้: Argo CD อ่านได้อย่างเดียว ส่วน Pipeline เขียนได้เฉพาะ deploy repo ไม่มีสิทธิ์ใดในคลัสเตอร์เลย</p>
                <div id="gitops-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-10-7">เรื่องที่ 10.7: Kubernetes, Docker Swarm หรือ Compose</h4>
                <p><strong>Docker Swarm</strong> เป็น Orchestrator ที่อยู่ใน Docker Engine อยู่แล้ว ใช้ไฟล์ Compose แทบเดิมด้วย <code class="inline-code">docker stack deploy</code> เรียนรู้ได้เร็วกว่ามาก แต่ระบบนิเวศเล็กกว่า เครื่องมืออย่าง Gateway API, cert-manager และ Argo CD ส่วนใหญ่สร้างมาเพื่อ Kubernetes</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="28%">เรื่อง</th><th width="18%">Compose</th><th width="22%">Swarm</th><th>Kubernetes</th></tr>
                    <tr><td>เริ่มต้น</td><td>มีมากับ Docker</td><td>docker swarm init</td><td>ติดตั้งคลัสเตอร์ เช่น k3s</td></tr>
                    <tr><td>ไฟล์</td><td>compose.yaml</td><td>compose.yaml + deploy:</td><td>Manifest หลายชนิด</td></tr>
                    <tr><td>หลายเครื่องและย้ายงานเมื่อเครื่องดับ</td><td>ไม่ได้</td><td>ได้</td><td>ได้</td></tr>
                    <tr><td>Rolling update และ Health check</td><td>ต้องเขียนเอง</td><td>ได้</td><td>ได้ และแยก readiness กับ liveness</td></tr>
                    <tr><td>ปรับจำนวนตามโหลด</td><td>ไม่ได้</td><td>ต้องทำเอง</td><td>HPA</td></tr>
                    <tr><td>จำกัดการคุยกันระหว่างบริการ</td><td>แยกด้วยเครือข่าย</td><td>แยกด้วยเครือข่าย</td><td>NetworkPolicy ระดับ Pod</td></tr>
                    <tr><td>GitOps และเครื่องมือเสริม</td><td>น้อย</td><td>น้อย</td><td>มาก</td></tr>
                    <tr><td>ภาระของทีม</td><td>ต่ำ</td><td>ปานกลาง</td><td>สูง</td></tr>
                </table>
                <p>คำตอบที่ถูกขึ้นกับระบบและทีม ระบบคะแนนของวิทยาลัยที่ใช้กันไม่กี่ร้อยคน และหยุดได้ช่วงสั้น ๆ ใช้ Compose บนเครื่องเดียวพร้อม Backup ที่ดีก็เพียงพอ ถ้าต้องการให้เครื่องดับได้โดยไม่ต้องมีคนลงมือ Swarm คุ้มที่สุดสำหรับทีมเล็ก ส่วน Kubernetes คุ้มเมื่อมีหลายระบบ หลายทีม และต้องการเครื่องมือที่ทำงานร่วมกันเป็นมาตรฐาน หน่วยนี้ฝึก Kubernetes เพราะเป็นมาตรฐานของงานจริง ไม่ใช่เพราะทุกระบบต้องใช้</p>
                <p>คลัสเตอร์ของทีมยังมีจุดเดียวที่ดับแล้วกระทบทั้งหมด คือเครื่อง k8s1 ซึ่งเป็น server ตัวเดียว ถ้าเครื่องนี้ดับ Pod ที่รันอยู่บนเครื่องอื่นยังทำงานต่อ แต่จะไม่มีใครซ่อมหรือเปลี่ยนอะไรได้ คลัสเตอร์จริงใช้ server 3 เครื่องขึ้นไปพร้อม etcd ซึ่ง k3s รองรับเช่นกัน</p>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน</h3>
                <p>รวม 8 ชั่วโมง แบ่งเป็นสัปดาห์ละ 4 ชั่วโมง ตัวอย่างใช้ค่าของ<strong>ทีมที่ 1</strong> ทุกคำสั่ง kubectl รันบนเครื่อง tools การแก้ Project infra และ devops-project ทำผ่าน Merge Request ตามกติกาของทีม คลัสเตอร์ใช้ k3s <strong>v1.37.4+k3s1</strong>, cert-manager <strong>v1.22.0</strong> และ Argo CD <strong>v3.6.7</strong> ทุกขั้นทดสอบด้วยรุ่นเหล่านี้</p>
                <h4 style="margin:28px 0 10px; padding:10px 14px; background:#eff6ff; border-left:4px solid #1d4ed8; color:#1e3a8a;">สัปดาห์ที่ 12 — ขึ้นระบบบนคลัสเตอร์</h4>
                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>เพิ่มเครื่องและ Firewall ด้วย Project infra (40 นาที)</strong>
                        <p>แตกไฟล์ <a href="assets/lab/k8s-kit.zip" download>k8s-kit.zip</a> ไว้ที่ <code class="inline-code">~/k8s-kit</code> บนเครื่อง tools โฟลเดอร์ <code class="inline-code">infra/</code> ในชุดคือส่วนที่เพิ่มให้ Project infra ของหน่วยที่ 8 เริ่มจากเพิ่มเครื่อง 3 เครื่องในตัวแปร <code class="inline-code">machines</code> ของ <code class="inline-code">tofu/variables.tf</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">tofu/variables.tf (ค่าเริ่มต้นของ machines)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># แก้ค่าเริ่มต้นของตัวแปร machines ใน variables.tf ให้มี 3 เครื่องนี้เพิ่ม
  default = {
    staging    = { host = 2, cores = 2, memory = 2048, disk = 25 }
    production = { host = 3, cores = 2, memory = 2048, disk = 25 }
    k8s1       = { host = 4, cores = 2, memory = 4096, disk = 30 } # server: ควบคุมคลัสเตอร์ + Argo CD
    k8s2       = { host = 5, cores = 2, memory = 2048, disk = 30 }
    k8s3       = { host = 6, cores = 2, memory = 2048, disk = 30 }
  }</pre>
</div>
                        <p>รวมแล้วใช้หน่วยความจำเพิ่ม 8 GB ต่อทีม ถ้า Proxmox ของห้องไม่พอ ให้ตกลงกับครูก่อน เปิด Merge Request แล้วดู <code class="inline-code">tofu plan</code> ใน Pipeline ต้องเห็น <strong>3 to add</strong> และไม่มีเครื่องเดิมถูกแก้ จากนั้น apply ตามขั้นตอนของหน่วยที่ 8</p>
                        <p>ในหน้า DNS ของทีม (Technitium ผ่านอุโมงค์ SSH แบบหน่วยที่ 2) เพิ่ม Record ชนิด A ชื่อ <code class="inline-code">k8s</code> → <code class="inline-code">10.20.30.14</code></p>
                        <p>คัดลอก <code class="inline-code">inventory.ini</code>, <code class="inline-code">site.yml</code>, <code class="inline-code">group_vars/k8s.yml</code> และ <code class="inline-code">roles/k8s-node/</code> ไปไว้ใน <code class="inline-code">ansible/</code> ของ Project infra อ่านพอร์ตที่เปิดระหว่างเครื่อง ตามหน้า Requirements ของ k3s:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ansible/group_vars/k8s.yml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># เครื่องในคลัสเตอร์รับ SSH จาก tools เท่านั้น เหมือน production
ssh_from: "{{ tools_ip }}"
k8s_server: k8s1
k8s_iface: ens19          # การ์ด LAN ของทีม (ens18 คือ WAN)
# พอร์ตที่เครื่องในคลัสเตอร์ใช้คุยกัน ตามหน้า Requirements ของ k3s ห้ามเปิดสู่เครือข่ายอื่น
k3s_ports:
  - {port: "6443", proto: tcp}    # Kubernetes API
  - {port: "8472", proto: udp}    # flannel VXLAN ระหว่าง Pod ต่างเครื่อง
  - {port: "10250", proto: tcp}   # kubelet และ metrics-server</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ansible/roles/k8s-node/tasks/main.yml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># เตรียมเครื่องสำหรับ k3s: Firewall และไฟล์ที่ k3s อ่านตอนเริ่ม ตัว k3s ติดตั้งด้วยมือตามบทเรียน
- name: Allow traffic from pods and services inside the cluster
  community.general.ufw:
    rule: allow
    from_ip: "{{ item }}"
  loop: ["10.42.0.0/16", "10.43.0.0/16"]   # ช่วง IP เริ่มต้นของ Pod และ Service ใน k3s

- name: Allow cluster ports only between Kubernetes nodes
  community.general.ufw:
    rule: allow
    port: "{{ item.1.port }}"
    proto: "{{ item.1.proto }}"
    from_ip: "{{ item.0 }}"
  loop: "{{ groups['k8s'] | map('extract', hostvars, 'ansible_host') | product(k3s_ports) | list }}"

- name: Allow kubectl from the tools machine
  community.general.ufw:
    rule: allow
    port: "6443"
    proto: tcp
    from_ip: "{{ tools_ip }}"
  when: inventory_hostname == k8s_server

- name: Create the k3s config folder
  ansible.builtin.file:
    path: /etc/rancher/k3s
    state: directory
    mode: "0755"

- name: Copy the team CA for pulling images from the team registry
  ansible.builtin.copy:
    src: team-root.crt
    dest: /etc/rancher/k3s/team-root.crt
    mode: "0644"

- name: Write k3s settings
  ansible.builtin.template:
    src: "{{ item }}.j2"
    dest: "/etc/rancher/k3s/{{ item }}"
    mode: "0600"
  loop: [config.yaml, registries.yaml, resolv.conf]
  # k3s อ่านไฟล์เหล่านี้ตอนเริ่มเท่านั้น ถ้าแก้หลังติดตั้งต้อง restart k3s หรือ k3s-agent เอง</pre>
</div>
                        <p>ไฟล์ <code class="inline-code">resolv.conf</code> ที่ Role นี้เขียนสำคัญกับเครื่องที่มีสองการ์ด ถ้าปล่อยให้ k3s ใช้ DNS ของเครื่อง Pod จะได้ทั้ง DNS ของทีมและ DNS ฝั่ง WAN และหาชื่อ <code class="inline-code">ca.team1</code> ไม่พบเป็นบางครั้ง รันแบบตรวจก่อน แล้วจึงรันจริง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools (ใน ansible/ ของ Project infra)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ans ansible-playbook site.yml --limit k8s --check --diff --ask-vault-pass
ans ansible-playbook site.yml --limit k8s --ask-vault-pass
ssh mind@10.20.30.15 sudo ufw status numbered</pre>
</div>
                        <p>ทุกเครื่องต้องมีกฎ 6443/tcp, 8472/udp และ 10250/tcp จาก 3 IP ของคลัสเตอร์เท่านั้น ไม่ใช่จากทั้งเครือข่าย</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>Host key verification failed</strong> — เครื่องใหม่ยังไม่อยู่ใน known_hosts ของเครื่อง tools เพิ่มแบบเดียวกับหน่วยที่ 8 แล้วตรวจลายนิ้วมือกับหน้า Console ของ Proxmox</li>
                                <li><strong>Could not find or access 'team-root.crt'</strong> — Role ใช้ไฟล์ <code class="inline-code">files/team-root.crt</code> เดียวกับ Role docker ของหน่วยที่ 8</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>ติดตั้ง k3s (50 นาที)</strong>
                        <p>ดาวน์โหลดสคริปต์ติดตั้งมาอ่านก่อน ห้ามใช้ <code class="inline-code">curl ... | sh</code> ตรง ๆ แล้วติดตั้งบน k8s1 โดย<strong>ระบุรุ่นเสมอ</strong> สคริปต์จะอ่านค่าจาก <code class="inline-code">/etc/rancher/k3s/config.yaml</code> ที่ Ansible เขียนไว้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง k8s1</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>curl -sfL https://get.k3s.io -o k3s-install.sh
less k3s-install.sh
sudo INSTALL_K3S_VERSION=v1.37.4+k3s1 sh k3s-install.sh
sudo k3s kubectl get nodes -o wide
sudo cat /var/lib/rancher/k3s/server/node-token</pre>
</div>
                        <p>คอลัมน์ <code class="inline-code">INTERNAL-IP</code> ต้องเป็น <code class="inline-code">10.20.30.14</code> ถ้าเป็น IP ฝั่ง WAN แปลว่า k3s ไม่ได้อ่าน config.yaml ค่าสุดท้ายคือ Token สำหรับให้เครื่องอื่นเข้าร่วม ห้ามบันทึกลง Git หรือส่งในแชต บน k8s2 และ k8s3 วาง Token ด้วย <code class="inline-code">read</code> ซึ่งไม่แสดงบนจอ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง k8s2 และ k8s3</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>curl -sfL https://get.k3s.io -o k3s-install.sh
read -rsp 'Token: ' K3S_TOKEN; echo; export K3S_TOKEN
sudo -E INSTALL_K3S_VERSION=v1.37.4+k3s1 K3S_URL=https://10.20.30.14:6443 sh k3s-install.sh
unset K3S_TOKEN</pre>
</div>
                        <p>ไฟล์สิทธิ์ผู้ดูแลคลัสเตอร์ (kubeconfig) มีค่าเท่ากับรหัสผ่านของ root ในคลัสเตอร์ คัดลอกไปไว้บนเครื่อง tools แล้วลบสำเนาชั่วคราว และติดตั้ง kubectl รุ่นเดียวกันพร้อมตรวจ Checksum:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง k8s1</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo install -m 600 -o mind /etc/rancher/k3s/k3s.yaml ~/k3s.yaml</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>mkdir -p ~/.kube
scp mind@10.20.30.14:k3s.yaml ~/.kube/config &amp;&amp; ssh mind@10.20.30.14 rm k3s.yaml
sed -i 's/127.0.0.1/10.20.30.14/' ~/.kube/config &amp;&amp; chmod 600 ~/.kube/config
curl -LO https://dl.k8s.io/release/v1.37.4/bin/linux/amd64/kubectl
curl -LO https://dl.k8s.io/release/v1.37.4/bin/linux/amd64/kubectl.sha256
echo "$(cat kubectl.sha256)  kubectl" | sha256sum --check
sudo install -m 0755 kubectl /usr/local/bin/kubectl &amp;&amp; rm kubectl kubectl.sha256
kubectl get nodes -o wide</pre>
</div>
                        <p>ต้องเห็น 3 เครื่องสถานะ Ready สุดท้ายเปิดให้ Traefik ที่มากับ k3s รับคำสั่งแบบ Gateway API และรัน 2 ตัวคนละเครื่อง ไฟล์อยู่ใน <code class="inline-code">deploy/cluster/</code> ของชุดไฟล์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">deploy/cluster/traefik-gateway.yaml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># เปิดให้ Traefik ที่มากับ k3s รับคำสั่งแบบ Gateway API
# และรัน 2 ตัวบนคนละเครื่อง เพราะทุกคำขอผ่านตัวนี้ ถ้ามีตัวเดียวแล้วเครื่องนั้นดับ ทั้งระบบจะเข้าไม่ได้
apiVersion: helm.cattle.io/v1
kind: HelmChartConfig
metadata:
  name: traefik
  namespace: kube-system
spec:
  valuesContent: |-
    providers:
      kubernetesGateway:
        enabled: true
    deployment:
      replicas: 2
    affinity:
      podAntiAffinity:
        requiredDuringSchedulingIgnoredDuringExecution:
          - labelSelector:
              matchLabels:
                app.kubernetes.io/name: traefik
            topologyKey: kubernetes.io/hostname</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>kubectl apply -f deploy/cluster/traefik-gateway.yaml
kubectl get gatewayclass
kubectl -n kube-system get pods -l app.kubernetes.io/name=traefik -o wide</pre>
</div>
                        <p>GatewayClass ชื่อ traefik ต้องมีค่า ACCEPTED เป็น True ในการทดสอบของบทเรียนนี้ ครั้งแรกใช้ Traefik ตัวเดียวตามค่าเริ่มต้น ผลคือปิดเครื่องที่มี Traefik แล้วทั้งระบบเข้าไม่ได้ราว 6 นาที ขั้นที่ 6 จะทดลองให้เห็นว่าสองตัวต่างกันอย่างไร</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>Node password rejected, duplicate hostname</strong> — ติดตั้งเครื่องชื่อเดิมใหม่ ลบรหัสเดิมด้วย <code class="inline-code">kubectl -n kube-system delete secret k8s2.node-password.k3s</code> แล้วเริ่ม k3s-agent ใหม่</li>
                                <li><strong>agent ค้างที่ Waiting to retrieve agent configuration</strong> — ตรวจ UFW ของ k8s1 ว่าเปิด 6443 จากเครื่องนั้น และ Token ถูกต้อง</li>
                                <li><strong>Pod ข้ามเครื่องคุยกันไม่ได้</strong> — 8472/udp ถูกปิด หรือ flannel ใช้การ์ด WAN ดูบรรทัด <code class="inline-code">flannel-iface</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>ขึ้นระบบคะแนนด้วย Manifest (60 นาที)</strong>
                        <p>สร้าง Project ส่วนตัวชื่อ <strong>deploy</strong> ในกลุ่มของทีม แล้ว Clone มาไว้บนเครื่อง tools คัดลอกไฟล์ในโฟลเดอร์ <code class="inline-code">deploy/</code> ของชุดไฟล์ทั้งหมด และ Schema ของฐานข้อมูลจาก devops-project ซึ่งเป็นต้นฉบับ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git clone https://gitlab.team1.vecskill.ovec/team1/deploy.git &amp;&amp; cd deploy
cp -r ~/k8s-kit/deploy/. .
mkdir -p score/db &amp;&amp; cp ~/devops-project/deploy/db/01-schema.sql score/db/
ssh mind@10.20.30.13 cat /opt/app/release.env</pre>
</div>
                        <p>นำ Digest จาก <code class="inline-code">release.env</code> ของ Production ไปใส่แทน <code class="inline-code">ใส่_digest_...</code> ใน <code class="inline-code">score/kustomization.yaml</code> และแก้ newTag ให้ตรงรุ่น ไฟล์นี้เป็นที่เดียวที่บอกรุ่นของระบบบน Kubernetes:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">score/kustomization.yaml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>apiVersion: kustomize.config.k8s.io/v1beta1
kind: Kustomization
namespace: score
resources:
- namespace.yaml
- db.yaml
- api.yaml
- web.yaml
- gateway.yaml
# - network-policy.yaml   # เปิดในขั้นที่ 5
# - api-hpa.yaml          # เปิดในขั้นที่ 8
configMapGenerator:
- files:
  - db/01-schema.sql
  name: db-schema
# รุ่นที่ทำงานอยู่บน Kubernetes อยู่ที่นี่ที่เดียว Pipeline แก้เฉพาะ newTag กับ digest ด้วย kustomize edit
images:
- digest: sha256:ใส่_digest_ของ_api_จาก_release.env
  name: registry.team1.vecskill.ovec/team1/devops-project/api
  newTag: 1.3.0
- digest: sha256:ใส่_digest_ของ_web_จาก_release.env
  name: registry.team1.vecskill.ovec/team1/devops-project/web
  newTag: 1.3.0</pre>
</div>
                        <p>อ่าน <code class="inline-code">score/api.yaml</code> ให้เข้าใจทุกส่วน เทียบกับบริการ api ใน <code class="inline-code">deploy/compose.yaml</code> ของหน่วยที่ 7:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">score/api.yaml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>apiVersion: v1
kind: Service
metadata:
  name: api
spec:
  selector: {app: api}
  ports: [{port: 4000}]
---
apiVersion: apps/v1
kind: Deployment
metadata:
  name: api
spec:
  replicas: 2   # ขั้นที่ 8 ลบบรรทัดนี้ เมื่อให้ HPA (api-hpa.yaml) เป็นผู้กำหนดจำนวน
  selector:
    matchLabels: {app: api}
  strategy:
    rollingUpdate: {maxUnavailable: 0, maxSurge: 1}   # เปลี่ยนรุ่นทีละตัว ตัวเก่าอยู่จนตัวใหม่พร้อม
  template:
    metadata:
      labels: {app: api}
    spec:
      # กระจายไปคนละเครื่อง และถ้าเครื่องหายไป ให้ย้ายภายใน 30 วินาที (ค่าเริ่มต้น 5 นาที)
      topologySpreadConstraints:
        - maxSkew: 1
          topologyKey: kubernetes.io/hostname
          whenUnsatisfiable: ScheduleAnyway
          labelSelector: {matchLabels: {app: api}}
      tolerations:
        - {key: node.kubernetes.io/not-ready, operator: Exists, effect: NoExecute, tolerationSeconds: 30}
        - {key: node.kubernetes.io/unreachable, operator: Exists, effect: NoExecute, tolerationSeconds: 30}
      imagePullSecrets: [{name: gitlab-registry}]
      # Dockerfile ใช้ USER node ซึ่งเป็นชื่อ Kubernetes ตรวจไม่ได้ว่าไม่ใช่ root จึงระบุเลข uid ของ node
      securityContext: {runAsNonRoot: true, runAsUser: 1000}
      containers:
        - name: api
          image: registry.team1.vecskill.ovec/team1/devops-project/api   # รุ่นจริงกำหนดใน kustomization.yaml
          env:
            - {name: ENV_NAME, value: k8s}
            - {name: DB_HOST, value: db}
            - {name: DB_USER, value: score_app}
            - {name: DB_NAME, value: score_db}
            - {name: CORS_ORIGIN, value: "https://k8s.team1.vecskill.ovec"}
            - name: DB_PASSWORD
              valueFrom: {secretKeyRef: {name: score-secrets, key: DB_PASSWORD}}
            - name: JWT_SECRET
              valueFrom: {secretKeyRef: {name: score-secrets, key: JWT_SECRET}}
          ports: [{containerPort: 4000}]
          # รอให้ Gateway เลิกส่งคำขอมาก่อน แล้วค่อยหยุด ไม่อย่างนั้นช่วงเปลี่ยนรุ่นจะมีคำขอที่ได้ 502
          lifecycle:
            preStop:
              sleep: {seconds: 5}
          # readiness: พร้อมรับงานไหม /api/health ตรวจฐานข้อมูลด้วย ถ้าฐานข้อมูลล่ม ตัวนี้จะถูกถอดออกจากการรับงาน
          readinessProbe:
            httpGet: {path: /api/health, port: 4000}
            periodSeconds: 5
          # liveness: โปรเซสค้างไหม ห้ามขึ้นกับฐานข้อมูล ไม่อย่างนั้นฐานข้อมูลล่มครั้งเดียว api ทุกตัวจะถูกเริ่มใหม่วนไป
          livenessProbe:
            tcpSocket: {port: 4000}
            periodSeconds: 10
            failureThreshold: 3
          resources:
            requests: {cpu: 100m, memory: 128Mi}
            limits: {memory: 256Mi}</pre>
</div>
                        <p>ความลับสร้างด้วยมือ ไม่อยู่ใน Git รหัสผ่านฐานข้อมูลและ JWT_SECRET สร้างใหม่สำหรับคลัสเตอร์นี้ เก็บสำเนาไว้ใน Password manager ของทีมก่อนลบไฟล์ ส่วน Deploy token แบบ read_registry ใช้ตัวเดียวกับที่เก็บใน Ansible Vault ของหน่วยที่ 8:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools (ในโฟลเดอร์ deploy)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>kubectl apply -f score/namespace.yaml
(umask 077; printf 'DB_PASSWORD=%s\nJWT_SECRET=%s\n' "$(openssl rand -hex 24)" "$(openssl rand -hex 32)" &gt; k8s.env)
kubectl -n score create secret generic score-secrets --from-env-file=k8s.env
shred -u k8s.env
read -rsp 'Deploy token: ' T; echo
kubectl -n score create secret docker-registry gitlab-registry \
  --docker-server=registry.team1.vecskill.ovec \
  --docker-username=gitlab+deploy-token-1 --docker-password="$T"; unset T</pre>
</div>
                        <p>ดูผลรวมของ Manifest ก่อนส่ง แล้วส่งให้คลัสเตอร์ และดูการจัดวาง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>kubectl kustomize score | less
kubectl apply -k score
kubectl -n score get pods -o wide -w</pre>
</div>
                        <p>ทุก Pod ต้องเป็น Running และ READY 1/1 ภายในราว 1–2 นาที สังเกตว่า api สองตัวและ web สองตัวอยู่คนละเครื่อง ในการทดสอบของบทเรียนนี้ ครั้งแรก api ค้างที่ <code class="inline-code">CreateContainerConfigError</code> ด้วยข้อความ <em>container has runAsNonRoot and image has non-numeric user (node)</em> เพราะ Dockerfile ใช้ <code class="inline-code">USER node</code> เป็นชื่อ Kubernetes จึงตรวจไม่ได้ว่าไม่ใช่ root ไฟล์ในชุดจึงระบุ <code class="inline-code">runAsUser: 1000</code> ไว้แล้ว</p>
                        <p>สร้างบัญชีครูแบบหน่วยที่ 4 แล้วทดลองขอทรัพยากรเกินกว่าที่คลัสเตอร์มี เพื่อดู Pending:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>kubectl -n score exec -it deploy/api -- node src/scripts/create-teacher.js kru_somsri "ครูสมศรี สอนดี"
kubectl create deployment big --image=busybox:stable -- sleep 3600
kubectl set resources deployment big --requests=cpu=64
kubectl get pods -l app=big
kubectl describe pod -l app=big | tail -3
kubectl delete deployment big</pre>
</div>
                        <p>สุดท้าย Commit และ push ทุกไฟล์ของ deploy repo ยกเว้นความลับ ตรวจด้วย <code class="inline-code">git status</code> ว่าไม่มี <code class="inline-code">k8s.env</code> หลงเหลือ</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ImagePullBackOff</strong> — ดูข้อความใน <code class="inline-code">kubectl -n score describe pod</code> ถ้าเป็น x509 ตรวจ <code class="inline-code">/etc/rancher/k3s/registries.yaml</code> ถ้าเป็น unauthorized ตรวจ Secret gitlab-registry</li>
                                <li><strong>db-0 ค้างที่ Pending</strong> — ดู <code class="inline-code">kubectl -n score get pvc</code> ที่เก็บข้อมูล local-path จะสร้างดิสก์เมื่อ Pod ถูกวางแล้วเท่านั้น</li>
                                <li><strong>api ไม่ READY</strong> — <code class="inline-code">kubectl -n score logs deploy/api</code> มักเป็นรหัสผ่านใน score-secrets ไม่ตรงกับตอนที่ฐานข้อมูลถูกสร้างครั้งแรก</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>HTTPS ผ่าน Gateway API (50 นาที)</strong>
                        <p>อ่าน <code class="inline-code">score/gateway.yaml</code> Gateway เปิดสองช่อง ช่อง http ส่งต่อไป HTTPS อย่างเดียว ส่วนเส้นทางของแอปอยู่ใน HTTPRoute ชื่อ score พอร์ต 8000 และ 8443 คือพอร์ตภายในของ Traefik ที่ k3s เปิดออกเป็น 80 และ 443 ของทุกเครื่อง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">score/gateway.yaml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ประตูหน้าของระบบ: รับ HTTPS ที่ชื่อ k8s.team1 ใบรับรองออกโดย CA ของทีมผ่าน cert-manager
apiVersion: gateway.networking.k8s.io/v1
kind: Gateway
metadata:
  name: web
  annotations:
    cert-manager.io/cluster-issuer: team-ca
spec:
  gatewayClassName: traefik
  listeners:
    - name: http
      protocol: HTTP
      port: 8000
      hostname: k8s.team1.vecskill.ovec
    - name: https
      protocol: HTTPS
      port: 8443
      hostname: k8s.team1.vecskill.ovec
      tls:
        certificateRefs: [{name: k8s-tls}]
---
# /api ไปที่ api ส่วนที่เหลือไปที่ web
apiVersion: gateway.networking.k8s.io/v1
kind: HTTPRoute
metadata:
  name: score
spec:
  parentRefs: [{name: web, sectionName: https}]
  hostnames: [k8s.team1.vecskill.ovec]
  rules:
    - matches: [{path: {type: PathPrefix, value: /api}}]
      backendRefs: [{name: api, port: 4000}]
      filters: &amp;hsts
        - type: ResponseHeaderModifier
          responseHeaderModifier:
            set: [{name: Strict-Transport-Security, value: max-age=31536000}]
    - backendRefs: [{name: web, port: 8080}]
      filters: *hsts
---
# ผู้ที่เข้าด้วย HTTP ถูกส่งต่อไป HTTPS
apiVersion: gateway.networking.k8s.io/v1
kind: HTTPRoute
metadata:
  name: to-https
spec:
  parentRefs: [{name: web, sectionName: http}]
  hostnames: [k8s.team1.vecskill.ovec]
  rules:
    - filters:
        - type: RequestRedirect
          requestRedirect: {scheme: https, statusCode: 301}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>kubectl -n score get gateway,httproute
curl -sI http://k8s.team1.vecskill.ovec/ | head -3
curl -sI https://k8s.team1.vecskill.ovec/</pre>
</div>
                        <p>HTTP ต้องได้ 301 ไป HTTPS แต่ HTTPS ยังใช้ไม่ได้ เพราะยังไม่มีใบรับรอง <code class="inline-code">k8s-tls</code> ติดตั้ง cert-manager แล้วเปิดส่วนที่อ่าน Gateway ซึ่งปิดไว้ตามค่าเริ่มต้น:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>kubectl apply -f https://github.com/cert-manager/cert-manager/releases/download/v1.22.0/cert-manager.yaml
kubectl -n cert-manager rollout status deployment cert-manager-webhook
kubectl -n cert-manager patch deployment cert-manager --type=json \
  -p '[{"op":"add","path":"/spec/template/spec/containers/0/args/-","value":"--enable-gateway-api"}]'</pre>
</div>
                        <p>ใส่ CA ของทีมใน ClusterIssuer ค่านี้เป็นใบรับรองสาธารณะ ไม่ใช่ความลับ จึงบันทึกลง Git ได้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">deploy/cluster/team-ca-issuer.yaml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ขอใบรับรองจาก CA ของทีม (Caddy บนเครื่อง tools) ด้วย ACME เหมือนที่ Caddy ของ staging ทำ
apiVersion: cert-manager.io/v1
kind: ClusterIssuer
metadata:
  name: team-ca
spec:
  acme:
    server: https://ca.team1.vecskill.ovec/acme/local/directory
    # CA ของทีมแบบ base64: base64 -w0 /opt/infra/team-root.crt
    caBundle: ใส่_CA_ของทีมแบบ_base64
    privateKeySecretRef:
      name: team-ca-account
    solvers:
      - http01:
          gatewayHTTPRoute:
            parentRefs:
              - {name: web, namespace: score, sectionName: http}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools (ในโฟลเดอร์ deploy)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sed -i "s#ใส่_CA_ของทีมแบบ_base64#$(base64 -w0 /opt/infra/team-root.crt)#" cluster/team-ca-issuer.yaml
kubectl apply -f cluster/team-ca-issuer.yaml
kubectl get clusterissuer team-ca
kubectl -n score get certificate,challenge -w</pre>
</div>
                        <p>cert-manager อ่าน Annotation บน Gateway แล้วสร้าง Certificate ให้เอง ระหว่างยืนยันจะมี Pod ชั่วคราวชื่อ <code class="inline-code">cm-acme-http-solver</code> เมื่อ READY เป็น True ทดสอบจากเครื่อง tools และจากเบราว์เซอร์บน PC ที่เชื่อ CA ของทีมแล้วตั้งแต่หน่วยที่ 2:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>curl -s https://k8s.team1.vecskill.ovec/api/health; echo
curl -sI https://k8s.team1.vecskill.ovec/api/health | grep -i strict</pre>
</div>
                        <p>ในการทดสอบของบทเรียนนี้ ClusterIssuer ล้มครั้งแรกด้วย <em>lookup ca.team1.vecskill.ovec on 10.43.0.10:53: no such host</em> เพราะ DNS ในคลัสเตอร์ยังถาม DNS ฝั่ง WAN อยู่ หลังให้ k3s ใช้ resolv.conf ที่ชี้เครื่อง tools และเริ่ม coredns ใหม่ ใบรับรองออกภายในราว 1 นาที</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>no such host</strong> ที่ ClusterIssuer — ตรวจ <code class="inline-code">/etc/rancher/k3s/resolv.conf</code> ทุกเครื่อง แล้ว <code class="inline-code">kubectl -n kube-system rollout restart deployment coredns</code></li>
                                <li><strong>x509: certificate signed by unknown authority</strong> ที่ ClusterIssuer — caBundle ไม่ใช่ CA ของทีม หรือมีช่องว่างปน</li>
                                <li><strong>Challenge ค้างที่ pending</strong> — Record <code class="inline-code">k8s</code> ใน DNS ไม่ชี้ไปที่ 10.20.30.14 หรือ HTTPRoute ของ solver ไม่ผูกกับช่อง http</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>จำกัดเส้นทางด้วย NetworkPolicy (40 นาที)</strong>
                        <p>ตอนนี้ทุก Pod ในคลัสเตอร์คุยกับฐานข้อมูลได้ ทดลองด้วย Pod ชั่วคราว:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>kubectl -n score run probe --image=postgres:18-alpine --restart=Never --rm -it -- pg_isready -h db -t 3</pre>
</div>
                        <p>ต้องได้ <code class="inline-code">accepting connections</code> อ่านกติกาใน <code class="inline-code">score/network-policy.yaml</code> ซึ่งเริ่มจากปิดทุกทางเข้า แล้วเปิดเฉพาะที่ระบบต้องใช้ จากนั้นเอาเครื่องหมาย <code class="inline-code">#</code> หน้าบรรทัด <code class="inline-code">network-policy.yaml</code> ใน kustomization ออกแล้ว apply:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">score/network-policy.yaml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># เริ่มจากปิดทุกทางเข้าใน namespace นี้ แล้วเปิดเฉพาะเส้นทางที่ระบบต้องใช้
apiVersion: networking.k8s.io/v1
kind: NetworkPolicy
metadata:
  name: deny-all-ingress
spec:
  podSelector: {}
  policyTypes: [Ingress]
---
# Traefik (Gateway) เข้าถึง api, web และ pod ชั่วคราวที่ cert-manager ใช้ตอบ ACME ได้
apiVersion: networking.k8s.io/v1
kind: NetworkPolicy
metadata:
  name: from-gateway
spec:
  podSelector:
    matchExpressions:
      - {key: app, operator: In, values: [api, web]}
  ingress:
    - from:
        - namespaceSelector: {matchLabels: {kubernetes.io/metadata.name: kube-system}}
          podSelector: {matchLabels: {app.kubernetes.io/name: traefik}}
---
apiVersion: networking.k8s.io/v1
kind: NetworkPolicy
metadata:
  name: acme-solver
spec:
  podSelector:
    matchLabels: {acme.cert-manager.io/http01-solver: "true"}
  ingress:
    - from:
        - namespaceSelector: {matchLabels: {kubernetes.io/metadata.name: kube-system}}
          podSelector: {matchLabels: {app.kubernetes.io/name: traefik}}
---
# ฐานข้อมูลรับเฉพาะ api ที่พอร์ต 5432
apiVersion: networking.k8s.io/v1
kind: NetworkPolicy
metadata:
  name: db-from-api
spec:
  podSelector: {matchLabels: {app: db}}
  ingress:
    - from:
        - podSelector: {matchLabels: {app: api}}
      ports: [{port: 5432}]</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>kubectl apply -k score
kubectl -n score run probe --image=postgres:18-alpine --restart=Never --rm -it -- pg_isready -h db -t 3
kubectl -n score run probe --labels=app=api --image=postgres:18-alpine --restart=Never --rm -it -- \
  sh -c 'sleep 3; pg_isready -h db -t 3'
curl -s https://k8s.team1.vecskill.ovec/api/health; echo</pre>
</div>
                        <p>Pod ทั่วไปต้องได้ <code class="inline-code">no response</code> แต่ Pod ที่ติดป้าย <code class="inline-code">app=api</code> เข้าได้ และหน้าเว็บยังใช้งานได้ ในการทดสอบของบทเรียนนี้ Pod ใหม่ต้องรอราว 1–2 วินาทีก่อนกติกามีผล จึงใส่ <code class="inline-code">sleep 3</code> ไว้</p>
                        <p>ถาม: ผลข้อสุดท้ายบอกอะไรเรื่องความปลอดภัย (NetworkPolicy ใช้ป้ายเป็นตัวตน ใครสร้าง Pod ใน namespace score ได้ก็ติดป้าย app=api ได้ สิทธิ์สร้าง Pod จึงต้องจำกัดด้วย RBAC ไม่ใช่แจกทุกคน) จบสัปดาห์ด้วยการ Commit และ push deploy repo</p>
                    </div>
                </div>

                <h4 style="margin:28px 0 10px; padding:10px 14px; background:#eff6ff; border-left:4px solid #1d4ed8; color:#1e3a8a;">สัปดาห์ที่ 13 — ฟื้นตัว ปรับขนาด และ GitOps</h4>
                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>ทดสอบการฟื้นตัว (50 นาที)</strong>
                        <p>เปิดหน้าต่างที่สองบนเครื่อง tools ให้ถามระบบทุกวินาทีแบบผู้ใช้ ปล่อยไว้ตลอดขั้นนี้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools (หน้าต่างที่ 2)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>while true; do
  printf '%s %s\n' "$(date +%T)" \
    "$(curl -s -o /dev/null -w '%{http_code}' -m 2 https://k8s.team1.vecskill.ovec/api/health)"
  sleep 1
done | tee probe.log</pre>
</div>
                        <p>ลบ Pod ของ api หนึ่งตัว แล้วดูว่าใช้เวลาเท่าไรจึงกลับมาครบ 2 ตัว ในการทดสอบของบทเรียนนี้ใช้ราว 2 วินาที และไม่มีคำขอล้ม:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>kubectl -n score get pods -o wide
kubectl -n score delete pod api-ชื่อที่เห็น
kubectl -n score get pods -w</pre>
</div>
                        <p>ทดลองครั้งที่ 2 ปิดเครื่องที่<strong>ไม่มี db-0</strong> แต่มี api และ web อยู่ ด้วยปุ่ม Shutdown ใน Proxmox หรือ <code class="inline-code">sudo poweroff</code> บนเครื่องนั้น แล้วดูสองหน้าต่างพร้อมกัน จดเวลาที่เครื่องเป็น NotReady, เวลาที่มี Pod ใหม่บนเครื่องอื่น และจำนวนคำขอที่ไม่ได้ 200:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>kubectl get nodes -w
kubectl -n score get pods -o wide -w
grep -vc ' 200$' probe.log</pre>
</div>
                        <p>สังเกตว่าระหว่างที่เครื่องดับ kubectl ยังแสดง Pod บนเครื่องนั้นเป็น Running เพราะไม่มีใครรายงานสภาพจริง เปิดเครื่องกลับมาก่อนทดลองครั้งต่อไป</p>
                        <p>ทดลองครั้งที่ 3 ปิดเครื่องที่มี <strong>db-0</strong> รอ 3 นาที ดูว่า db-0 ย้ายไหม api เป็นอย่างไร และหน้าเว็บกับ API ตอบอะไร แล้วเปิดเครื่องกลับมา จับเวลาจนระบบใช้งานได้ และเข้าสู่ระบบด้วยบัญชีครูเพื่อยืนยันว่าข้อมูลยังอยู่</p>
                        <p>ในการทดสอบของบทเรียนนี้ db-0 ไม่ย้าย ส่วนของ API ตอบ <code class="inline-code">no available server</code> ตลอดช่วงที่เครื่องดับ ส่วนหน้าเว็บยังเปิดได้ เมื่อเครื่องกลับมา ระบบใช้งานได้ใน 11 วินาทีและข้อมูลครบ บันทึกตัวเลขของทีมลงตารางเทียบกับผลในเรื่องที่ 10.4</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>เครื่องกลับมาแล้วแต่ Pod ยังไม่กลับไปอยู่เครื่องนั้น</strong> — เป็นปกติ Kubernetes ไม่ย้าย Pod ที่ทำงานดีอยู่แล้ว</li>
                                <li><strong>api เป็น CrashLoopBackOff ตอนฐานข้อมูลดับ</strong> — ตรวจว่า livenessProbe เป็น tcpSocket ตามไฟล์ในชุด ไม่ใช่ /api/health</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>Rolling update และย้อนรุ่น (30 นาที)</strong>
                        <p>ขั้นนี้ทดลองด้วยคำสั่งชั่วคราวก่อนเปิด GitOps เปลี่ยนหน้าต่างที่สองให้ถามรุ่นทุก 0.2 วินาที:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools (หน้าต่างที่ 2)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>while true; do
  curl -s -m 2 https://k8s.team1.vecskill.ovec/api/health | grep -o '"version":"[^"]*"' || echo ERROR
  sleep 0.2
done | tee roll.log</pre>
</div>
                        <p>หา Digest ของรุ่นก่อนหน้าจาก <code class="inline-code">release.env</code> ใน Pipeline ของ tag ก่อน แล้วเปลี่ยนรุ่นและย้อนกลับ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>kubectl -n score set image deployment/api api=registry.team1.vecskill.ovec/team1/devops-project/api:รุ่นก่อน@sha256:...
kubectl -n score rollout status deployment/api
kubectl -n score rollout history deployment/api
kubectl -n score rollout undo deployment/api
sort roll.log | uniq -c</pre>
</div>
                        <p>Deployment ตั้ง <code class="inline-code">maxUnavailable: 0</code> และ <code class="inline-code">maxSurge: 1</code> จึงสร้างตัวใหม่ก่อน รอจน readiness ผ่าน แล้วจึงหยุดตัวเก่า ระหว่างนั้นผู้ใช้ได้ทั้งสองรุ่นสลับกัน ซึ่งเป็นเหตุผลที่หน่วยที่ 7 ให้ฐานข้อมูลเปลี่ยนแบบเข้ากันได้ทั้งสองรุ่น</p>
                        <p>ในการทดสอบของบทเรียนนี้ ครั้งแรกมีคำขอล้ม 4 จาก 83 ครั้ง (502 Bad Gateway) เพราะ Traefik ยังส่งคำขอไปยัง Pod ที่กำลังหยุด แก้ด้วยการรอ 5 วินาทีก่อนหยุด ซึ่งอยู่ในไฟล์ของชุดแล้ว หลังแก้ล้ม 0 จาก 400 ครั้ง ทีมลองลบส่วนนี้ออกชั่วคราวแล้วทดลองซ้ำเพื่อเห็นความต่างเอง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">score/api.yaml (ส่วนที่ป้องกันคำขอล้ม)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>          # รอให้ Gateway เลิกส่งคำขอมาก่อน แล้วค่อยหยุด ไม่อย่างนั้นช่วงเปลี่ยนรุ่นจะมีคำขอที่ได้ 502
          lifecycle:
            preStop:
              sleep: {seconds: 5}</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>ปรับจำนวนตามโหลดด้วย HPA (40 นาที)</strong>
                        <p>HPA ปรับจำนวน api ตาม CPU ที่ใช้เทียบกับ requests ลบบรรทัด <code class="inline-code">replicas: 2</code> ใน <code class="inline-code">score/api.yaml</code> ก่อน เพราะถ้ายังอยู่ ทุกครั้งที่ apply จำนวนจะถูกรีเซ็ตกลับเป็น 2 แล้วเปิดบรรทัด <code class="inline-code">api-hpa.yaml</code> ใน kustomization:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">score/api-hpa.yaml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ปรับจำนวน api ตามการใช้ CPU เทียบกับ requests (100m) อย่างน้อย 2 ตัว มากสุด 4 ตัว
# เมื่อใช้ HPA ต้องลบ replicas ออกจาก Deployment ไม่อย่างนั้นทุกครั้งที่ apply จำนวนจะถูกรีเซ็ต
apiVersion: autoscaling/v2
kind: HorizontalPodAutoscaler
metadata:
  name: api
spec:
  scaleTargetRef: {apiVersion: apps/v1, kind: Deployment, name: api}
  minReplicas: 2
  maxReplicas: 4
  metrics:
    - type: Resource
      resource:
        name: cpu
        target: {type: Utilization, averageUtilization: 70}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>kubectl apply -k score
kubectl -n score get hpa api -w</pre>
</div>
                        <p>เปิดหน้าต่างที่สองยิงคำขอพร้อมกัน 40 ทาง เป็นเวลา 150 วินาที ถ้า ab ฟ้องเรื่องใบรับรอง ให้ติดตั้ง CA ของทีมในเครื่อง tools ด้วย <code class="inline-code">update-ca-certificates</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools (หน้าต่างที่ 2)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo apt install -y apache2-utils
ab -t 150 -n 10000000 -c 40 https://k8s.team1.vecskill.ovec/api/health</pre>
</div>
                        <p>ในการทดสอบของบทเรียนนี้ CPU ขึ้นถึง 240% ของ requests และ HPA เพิ่ม api จาก 2 เป็น 4 ตัวภายในราว 60 วินาที ab รายงาน Failed requests ราวครึ่งหนึ่ง แต่ทั้งหมดเป็นชนิด <strong>Length</strong> เพราะค่า uptime ในคำตอบยาวไม่เท่ากัน ไม่ใช่ข้อผิดพลาด ต้องอ่านบรรทัด Non-2xx และ Exceptions ประกอบเสมอ</p>
                        <p>หลังหยุดยิง สังเกตว่า HPA ลดจำนวนช้ากว่าตอนเพิ่ม เพราะรอให้ค่าต่ำคงที่ 5 นาทีก่อน เพื่อไม่ให้เพิ่มและลดสลับไปมา Commit และ push deploy repo ให้ตรงกับคลัสเตอร์ก่อนขั้นต่อไป</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>TARGETS เป็น unknown</strong> — metrics-server ยังเก็บข้อมูลไม่ครบ รอ 1 นาที หรือ Pod ไม่มี requests ของ CPU</li>
                                <li><strong>จำนวนไม่เพิ่มแม้ CPU สูง</strong> — ดู <code class="inline-code">kubectl -n score describe hpa api</code> ส่วน Events และตรวจว่าถึง maxReplicas แล้วหรือยัง</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 9</div>
                    <div class="step-detail">
                        <strong>GitOps ด้วย Argo CD (60 นาที)</strong>
                        <p>ตรวจก่อนว่า deploy repo ตรงกับคลัสเตอร์ (<code class="inline-code">git status</code> สะอาด และ push แล้ว) จากนี้ไป<strong>ห้ามใช้ kubectl apply กับ namespace score</strong> ติดตั้ง Argo CD ด้วย Server-side apply เพราะ CRD บางตัวใหญ่เกินกว่าที่ apply แบบปกติรับได้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>kubectl create namespace argocd
kubectl apply -n argocd --server-side --force-conflicts \
  -f https://raw.githubusercontent.com/argoproj/argo-cd/v3.6.7/manifests/install.yaml
kubectl -n argocd rollout status deployment argocd-repo-server</pre>
</div>
                        <p>ใน Project deploy สร้าง <strong>Project access token</strong> ชื่อ argocd บทบาท Reporter ขอบเขต <code class="inline-code">read_repository</code> อย่างเดียว ให้ Argo CD เชื่อ CA ของทีม โดยชื่อคีย์ต้องตรงกับชื่อเครื่อง GitLab แล้วบันทึกไฟล์ที่ได้ลง Git ด้วย จากนั้นให้ Argo CD ใช้ Token นี้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools (ในโฟลเดอร์ deploy)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>kubectl -n argocd create configmap argocd-tls-certs-cm \
  --from-file=gitlab.team1.vecskill.ovec=/opt/infra/team-root.crt \
  --dry-run=client -o yaml &gt; cluster/argocd-tls-certs.yaml
kubectl apply -f cluster/argocd-tls-certs.yaml
kubectl -n argocd label configmap argocd-tls-certs-cm app.kubernetes.io/part-of=argocd
read -rsp 'Token: ' T; echo
kubectl -n argocd create secret generic repo-deploy --from-literal=type=git \
  --from-literal=url=https://gitlab.team1.vecskill.ovec/team1/deploy.git \
  --from-literal=username=argocd --from-literal=password="$T"; unset T
kubectl -n argocd label secret repo-deploy argocd.argoproj.io/secret-type=repository</pre>
</div>
                        <p>คำเตือน missing the last-applied-configuration ตอน apply เป็นปกติ เพราะ ConfigMap นี้ถูกสร้างไว้แล้วตอนติดตั้ง จากนั้นสร้าง Application ซึ่งบอก Argo CD ว่าให้ดูแลอะไร:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">deploy/cluster/score-app.yaml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># สั่ง Argo CD ให้ทำให้ namespace score ตรงกับโฟลเดอร์ score ใน main เสมอ
apiVersion: argoproj.io/v1alpha1
kind: Application
metadata:
  name: score
  namespace: argocd
spec:
  project: default
  source:
    repoURL: https://gitlab.team1.vecskill.ovec/team1/deploy.git
    targetRevision: main
    path: score
  destination:
    server: https://kubernetes.default.svc
    namespace: score
  syncPolicy:
    automated:
      prune: true      # ลบของที่ถูกลบออกจาก Git
      selfHeal: true   # ใครแก้ในคลัสเตอร์ตรง ๆ จะถูกแก้กลับให้ตรงกับ Git
    syncOptions: [ServerSideApply=true]</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>kubectl apply -f cluster/score-app.yaml
kubectl -n argocd get application score -w</pre>
</div>
                        <p>ต้องได้ <strong>Synced</strong> และ <strong>Healthy</strong> พร้อม Commit ล่าสุดของ deploy repo ทดลองแก้คลัสเตอร์ตรง ๆ สามแบบ แล้วจับเวลาจนกลับเป็นเหมือนเดิม:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>kubectl -n score delete networkpolicy db-from-api
kubectl -n score get networkpolicy -w
kubectl -n score set image deployment/web web=nginx:latest
kubectl -n score scale deployment web --replicas=5
kubectl -n score get deployment web -w</pre>
</div>
                        <p>ในการทดสอบของบทเรียนนี้ Argo CD แก้กลับภายใน 1, 2 และ 5 วินาทีตามลำดับ ส่วนจำนวนของ api ที่ HPA ปรับ Argo CD ไม่แก้ เพราะไม่มีค่า replicas ใน Git</p>
                        <p>ส่วนที่ไม่บังคับ: เปิดหน้าเว็บของ Argo CD ผ่านอุโมงค์ SSH สองชั้น (<code class="inline-code">kubectl -n argocd port-forward svc/argocd-server 8080:443</code> บนเครื่อง tools และ <code class="inline-code">ssh -L 8080:127.0.0.1:8080 mind@10.20.30.11</code> จาก PC) รหัสผ่านแรกของ admin อยู่ใน Secret <code class="inline-code">argocd-initial-admin-secret</code> ส่วนนี้ยังไม่ได้ทดสอบในบทเรียน</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>x509: certificate signed by unknown authority</strong> — ชื่อคีย์ใน argocd-tls-certs-cm ต้องตรงกับชื่อเครื่อง GitLab ทุกตัวอักษร</li>
                                <li><strong>authentication required</strong> — Token หมดอายุ หรือ Secret ยังไม่มีป้าย secret-type=repository</li>
                                <li><strong>OutOfSync ค้างที่ namespace หรือ Secret</strong> — Secret ไม่ได้อยู่ใน Git จึงไม่ถูกนับ ถ้า OutOfSync ให้ดูแท็บ Diff หรือ <code class="inline-code">kubectl -n argocd get application score -o yaml</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 10</div>
                    <div class="step-detail">
                        <strong>ให้ Pipeline ขึ้นรุ่นผ่าน Git (60 นาที)</strong>
                        <p>ใน Project deploy สร้าง Project access token อีกตัวชื่อ <strong>gitops-ci</strong> บทบาท Maintainer ขอบเขต <code class="inline-code">write_repository</code> อย่างเดียว ใส่ใน devops-project เป็นตัวแปร <code class="inline-code">DEPLOY_REPO_TOKEN</code> แบบ Protected และ Masked Token ของ Argo CD กับของ Pipeline แยกกัน ถ้าตัวหนึ่งรั่ว อีกงานยังปลอดภัย</p>
                        <p>คัดลอก <code class="inline-code">ci/gitops-bump.sh</code> จากชุดไฟล์ไปไว้ใน devops-project สคริปต์อ่าน <code class="inline-code">release.env</code> ของงาน release แล้วให้ kustomize แก้เฉพาะ newTag และ digest:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ci/gitops-bump.sh</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>#!/bin/sh
# เขียน digest ของรุ่นที่ผ่านการตรวจลงใน deploy repo แล้ว push ให้ Argo CD นำไปติดตั้งเอง
# ต้องมี release.env จาก job release และตัวแปร DEPLOY_REPO กับ DEPLOY_REPO_TOKEN (Protected + Masked)
set -eu
. ./release.env
: "${API_IMAGE:?ไม่พบ API_IMAGE ใน release.env}" "${WEB_IMAGE:?ไม่พบ WEB_IMAGE ใน release.env}"
: "${DEPLOY_REPO:?}" "${DEPLOY_REPO_TOKEN:?}"

git config --global http.sslCAInfo "${CI_SERVER_TLS_CA_FILE:-/etc/ssl/certs/ca-certificates.crt}"
git config --global user.name "GitLab CI"
git config --global user.email "ci@${CI_SERVER_HOST:-gitlab}"

rm -rf deploy-repo
git clone --quiet --depth 1 "https://ci:${DEPLOY_REPO_TOKEN}@${DEPLOY_REPO}" deploy-repo
cd deploy-repo/score

# ค่าเป็นแบบ ชื่อ:tag@digest kustomize จะแก้ newTag และ digest ของ Image ชื่อนั้น
kustomize edit set image "$API_IMAGE" "$WEB_IMAGE"

if git diff --quiet; then
  echo "deploy repo ใช้รุ่นนี้อยู่แล้ว ไม่มีอะไรเปลี่ยน"
  exit 0
fi
git diff
git commit --quiet -am "Deploy ${CI_COMMIT_TAG:-manual} to Kubernetes" \
  -m "API_IMAGE=${API_IMAGE}" -m "WEB_IMAGE=${WEB_IMAGE}" -m "Pipeline: ${CI_PIPELINE_URL:-local}"

# ถ้ามีคนอื่น push เข้ามาก่อน ดึงของใหม่มาต่อท้ายแล้วลองอีกครั้ง
for try in 1 2 3; do
  git push --quiet origin HEAD:main &amp;&amp; exit 0
  git pull --quiet --rebase origin main
done
echo "push ไป deploy repo ไม่สำเร็จ" &gt;&amp;2
exit 1</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.gitlab-ci.yml (เพิ่ม)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ---------- เพิ่มในหน่วยที่ 10 ----------
# GitOps: Pipeline ไม่แตะคลัสเตอร์ เพียงเขียน digest ของรุ่นที่ตรวจแล้วลง deploy repo แล้ว Argo CD ดึงไปติดตั้งเอง
gitops-kubernetes:
  stage: deploy
  image: ${HUB}/alpine:3.23
  needs: [release, verify-images]
  interruptible: false
  resource_group: gitops
  variables:
    DEPLOY_REPO: gitlab.team1.vecskill.ovec/team1/deploy.git
  environment:
    name: kubernetes
    url: https://k8s.team1.vecskill.ovec
  rules:
    - if: $CI_COMMIT_TAG
      when: manual
  before_script:
    - apk add --no-cache git kustomize
  script:
    - sh ci/gitops-bump.sh</pre>
</div>
                        <p>งานนี้ขึ้นกับ verify-images ของหน่วยที่ 9 จึงขึ้นได้เฉพาะ Image ที่ผ่านการสแกนและลงลายมือชื่อแล้ว ติด tag รุ่นใหม่ตามหน่วยที่ 7 แล้วกดปุ่ม <code class="inline-code">gitops-kubernetes</code> ใน Pipeline ของ tag ดู Commit ใหม่ใน deploy repo และติดตามบนคลัสเตอร์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>kubectl -n argocd get application score -w
curl -s https://k8s.team1.vecskill.ovec/api/health; echo</pre>
</div>
                        <p>ในการทดสอบของบทเรียนนี้ Commit ของ Pipeline เปลี่ยน 4 บรรทัดใน kustomization.yaml และ Argo CD ตรวจพบเองในราว 2 นาที เพราะตรวจ Git ทุกราว 3 นาที ถ้าไม่อยากรอ สั่งให้ตรวจทันทีได้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>kubectl -n argocd annotate application score argocd.argoproj.io/refresh=normal --overwrite</pre>
</div>
                        <p>ย้อนรุ่นแบบ GitOps: ใน deploy repo ใช้ <code class="inline-code">git revert</code> กับ Commit ที่ขึ้นรุ่น แล้ว push และสั่งตรวจทันที ในการทดสอบของบทเรียนนี้ หน้าเว็บกลับเป็นรุ่นเดิมใน 7 วินาที จากนั้นลองใช้ <code class="inline-code">kubectl -n score rollout undo deployment/api</code> ดูว่าเกิดอะไรขึ้น และอธิบายว่าทำไม</p>
                        <p>รัน <code class="inline-code">gitops-bump.sh</code> ซ้ำด้วยรุ่นเดิมจะได้ข้อความว่าใช้รุ่นนี้อยู่แล้ว และไม่สร้าง Commit ใหม่ ปิดท้ายด้วยการเทียบ Digest ที่ Production (Compose) และ Kubernetes ใช้ ต้องตรงกันเพราะมาจาก Image ชุดเดียวกัน</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>remote: You are not allowed to push</strong> — Token ไม่ใช่ Maintainer หรือ main ของ deploy repo ไม่ให้ Maintainer push</li>
                                <li><strong>ไม่พบ API_IMAGE ใน release.env</strong> — งานนี้ต้องรันใน Pipeline ของ tag ที่มีงาน release</li>
                                <li><strong>Argo CD ไม่เห็น Commit ใหม่</strong> — ดูว่า Commit ไปที่ main และ Application ชี้ path score</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไม liveness ของ api ไม่ควรเรียก /api/health ที่ตรวจฐานข้อมูลด้วย</summary><p style="margin:8px 0 0;">เมื่อฐานข้อมูลล่ม api ทุกตัวจะไม่ผ่าน liveness และถูกเริ่มใหม่วนไป ทั้งที่ api ไม่ได้เสีย การเริ่มใหม่ไม่ได้ช่วยให้ฐานข้อมูลกลับมา งานนี้เป็นของ readiness ซึ่งแค่หยุดส่งคำขอให้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไม db-0 ไม่ย้ายไปเครื่องอื่นเมื่อเครื่องของมันดับ</summary><p style="margin:8px 0 0;">ข้อมูลอยู่บนดิสก์ของเครื่องนั้น ย้ายไปก็ไม่มีข้อมูล และ StatefulSet ไม่สร้างตัวแทนจนแน่ใจว่าตัวเดิมหยุดแล้ว เพื่อไม่ให้มีฐานข้อมูลสองตัวเขียนข้อมูลเดียวกัน</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">Pod ค้างที่ Pending ด้วยข้อความ Insufficient cpu ควรตรวจอะไร</summary><p style="margin:8px 0 0;">ดู requests ของ Pod เทียบกับที่ว่างของแต่ละเครื่อง ด้วย kubectl describe node อาจขอมากเกินจริง หรือคลัสเตอร์ต้องเพิ่มเครื่อง</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">เมื่อใช้ HPA ทำไมต้องลบ replicas ออกจาก Deployment ใน Git</summary><p style="margin:8px 0 0;">ถ้ายังมี ทุกครั้งที่ apply หรือ Argo CD sync จำนวนจะถูกตั้งกลับเป็นค่าใน Git ทับค่าที่ HPA ปรับไว้ เกิดการแย่งกันกำหนดจำนวน</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ใช้ kubectl rollout undo หลังเปิด GitOps แล้วเกิดอะไรขึ้น ควรทำอย่างไร</summary><p style="margin:8px 0 0;">Argo CD เห็นว่าคลัสเตอร์ไม่ตรงกับ Git จึงแก้กลับเป็นรุ่นใน Git ภายในไม่กี่วินาที ต้องย้อนรุ่นด้วย git revert ใน deploy repo</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">แบบ Pull ของ GitOps ปลอดภัยกว่าแบบ Push ของหน่วยที่ 7 อย่างไร</summary><p style="margin:8px 0 0;">Pipeline ไม่ต้องถือกุญแจหรือสิทธิ์ใดในคลัสเตอร์ มีเพียง Token ที่เขียน deploy repo ได้ และทุกการเปลี่ยนมีประวัติใน Git ตรวจย้อนหลังได้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ระบบเว็บของแผนกที่มีผู้ใช้ 50 คน รันบนเครื่องเดียว ควรย้ายไป Kubernetes ไหม</summary><p style="margin:8px 0 0;">ส่วนใหญ่ไม่คุ้ม Kubernetes เพิ่มภาระการดูแลมาก ถ้าหยุดได้ช่วงสั้น Compose พร้อม Backup ที่ดีก็พอ ถ้าต้องการให้เครื่องดับได้ Swarm หรือ Kubernetes ที่มีอยู่แล้วในองค์กรจึงน่าพิจารณา</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 10: ระบบคะแนนบน Kubernetes แบบ GitOps</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานทีม ส่งเป็นลิงก์ใน GitLab ของทีมก่อนเรียนสัปดาห์ที่ 14:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>deploy repo</strong> ที่มี Manifest ครบ ไม่มีความลับ และ Application ใน Argo CD เป็น Synced และ Healthy</li>
                    <li><strong>ตารางผลการทดสอบการฟื้นตัว</strong> ลบ Pod, ปิดเครื่องที่ไม่มี db-0 และปิดเครื่องที่มี db-0 พร้อมเวลาและจำนวนคำขอที่ล้มจาก probe.log</li>
                    <li><strong>หลักฐาน Rolling update</strong> ผลจาก roll.log ก่อนและหลังใส่ preStop และผลของ HPA ขณะมีโหลด</li>
                    <li><strong>หลักฐาน GitOps</strong> Commit ของ Pipeline ใน deploy repo, การย้อนรุ่นด้วย git revert และผลของ kubectl rollout undo</li>
                    <li><strong>รายบุคคล:</strong> เลือกหนึ่งปัญหาที่ทีมพบในหน่วยนี้ อธิบายสาเหตุตามหลัก Reconciliation และเสนอว่าระบบคะแนนของวิทยาลัยควรใช้ Compose, Swarm หรือ Kubernetes พร้อมเหตุผล</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 10 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• Manifest และคลัสเตอร์ถูกต้อง ปลอดภัย (3 คะแนน)</li>
                    <li>• ทดสอบการฟื้นตัวและวัดผลตามจริง (3 คะแนน)</li>
                    <li>• เส้นทาง GitOps ครบ ย้อนรุ่นด้วย Git (2 คะแนน)</li>
                    <li>• คำอธิบายรายบุคคลถูกต้อง มีเหตุผล (2 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="assets/js/k8s-practice.js?v=<?php echo filemtime(__DIR__ . "/assets/js/k8s-practice.js"); ?>"></script>
</body>

</html>
