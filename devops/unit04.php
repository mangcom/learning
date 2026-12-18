<?php
$base_dir = "../";
$active_nav = "devops";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 4: Container และ Registry</title>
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
            <h2>หน่วยที่ 4: Container และ Registry</h2>
            <p>สัปดาห์ที่ 4 | เวลาเรียน 5 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>สร้าง Image ครั้งเดียว แล้วใช้ชุดเดียวกันทุกเครื่อง</strong> ไม่ build ใหม่บน Staging หรือ Production และไม่แก้ใน Container ที่รันอยู่</p>
                    <p><strong>Tag เป็นป้ายที่ย้ายได้ Digest คือลายนิ้วมือของเนื้อหา</strong> ระบบจริงต้องอ้างถึงรุ่นด้วย Digest</p>
                    <p><strong>Registry คือจุดส่งมอบ</strong>ระหว่างคนสร้างกับเครื่องปลายทาง จึงต้องคุมสิทธิ์ สำรอง และใช้ได้แม้ไม่มีอินเทอร์เน็ต</p>
                </div>
            </section>

            <div class="link-course-box">
                📦 <strong>ชุดระบบที่ใช้ตลอดภาคเรียน</strong>
                <p style="margin: 8px 0 0;"><a href="assets/lab/score-system.zip" download>ดาวน์โหลด score-system.zip</a> ประกอบด้วยหน้าเว็บ, Score API และ PostgreSQL พร้อม Dockerfile และชุดทดสอบ เราไม่เน้นเขียนโค้ด แต่จะนำระบบนี้ไปติดตั้ง ส่งมอบ และดูแลจนถึงหน่วยสุดท้าย คำสั่ง Docker พื้นฐานทบทวนได้ที่<a href="unit9.php">บทเรียนเสริม Container</a> และ <a href="compose-basics.php">Compose</a></p>
            </div>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายหลัก Immutable image และการแยก Config ออกจาก Image ได้<br>2. อธิบายความต่างของ Tag กับ Digest ได้<br>3. บอกหน้าที่ของ Registry ภายในและภายนอกได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. วิเคราะห์และปรับ Dockerfile ให้เล็ก เร็ว และปลอดภัยขึ้นได้<br>2. ติดตั้งและกำหนดสิทธิ์ Registry ของทีมได้<br>3. ติดตั้งระบบหลายบริการด้วย Compose แล้วอัปเดตและย้อนรุ่นได้<br>4. ส่งมอบ Image ให้เครื่องที่ไม่มีอินเทอร์เน็ตได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. ไม่ฝังความลับใน Image<br>2. ไม่เขียนทับรุ่นที่ปล่อยไปแล้ว</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 4</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-4-1">เรื่องที่ 4.1: Image คือสิ่งที่ส่งมอบ</a></li>
                    <li><a href="#topic-4-2">เรื่องที่ 4.2: Dockerfile ที่ดี</a></li>
                    <li><a href="#topic-4-3">เรื่องที่ 4.3: Tag กับ Digest</a></li>
                    <li><a href="#topic-4-4">เรื่องที่ 4.4: Registry ภายในและภายนอก</a></li>
                    <li><a href="#topic-4-5">เรื่องที่ 4.5: ค่าตั้ง ความลับ และข้อมูล</a></li>
                    <li><a href="#topic-4-6">เรื่องที่ 4.6: เชื่อ Image ได้แค่ไหน</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: จาก Dockerfile ถึง Production (10 ขั้นตอน)</a></li>
                    <li><a href="#review">คำถามทบทวน</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>หน่วยนี้มี<strong>แบบฝึก 3 ชุด</strong>ในหน้าเว็บ: ลำดับใน Dockerfile, Tag กับ Digest และของแต่ละอย่างควรอยู่ที่ใด ใช้ทำระหว่างรอ GitLab เริ่มใหม่ในขั้นที่ 3 ได้</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <h4 class="topic-title" id="topic-4-1">เรื่องที่ 4.1: Image คือสิ่งที่ส่งมอบ</h4>
                <p>หน่วยที่ 1 ทีม QA และ Ops ต่างคน build เอง จึงไม่มีใครแน่ใจว่าได้ของชุดเดียวกัน ทางแก้คือเปลี่ยนสิ่งที่ส่งมอบจาก “โค้ดพร้อมวิธีติดตั้ง” เป็น <strong>Image</strong> ที่มีทุกอย่างครบ:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit04-build-once.svg" alt="สร้าง Image หนึ่งชุด ส่งเข้า Registry แล้ว Staging และ Production ดึงชุดเดียวกันไปใช้กับ .env ของตน" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 4.1:</strong> สิ่งที่ต่างกันระหว่างเครื่องมีเพียงค่าตั้ง
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="20%"></th><th width="40%">VM</th><th>Container</th></tr>
                    <tr><td>เริ่มระบบ</td><td>บูตทั้งเครื่อง หลักนาที</td><td>เริ่มโปรแกรม หลักวินาที</td></tr>
                    <tr><td>แยกจากกันด้วย</td><td>Hypervisor แต่ละเครื่องมี Kernel ของตน</td><td>Kernel เดียวกัน แยกด้วย Namespace และ Cgroup</td></tr>
                    <tr><td>เหมาะกับ</td><td>แยกทีม แยกสภาพแวดล้อม</td><td>แยกโปรแกรมภายในเครื่อง</td></tr>
                </table>
                <p>ระบบจริงใช้ทั้งสองอย่างร่วมกัน: VM แยก Staging ออกจาก Production ส่วน Container แยกหน้าเว็บ API และฐานข้อมูล</p>
                <p><strong>Immutable infrastructure:</strong> ถ้าต้องแก้ ให้สร้าง Image รุ่นใหม่แล้วแทนที่ของเดิม อย่า <code class="inline-code">docker exec</code> เข้าไปแก้ เพราะสิ่งที่แก้จะหายเมื่อ Container ถูกสร้างใหม่ และไม่มีใครรู้ว่าแก้อะไรไป</p>
                <h4 class="topic-title" id="topic-4-2">เรื่องที่ 4.2: Dockerfile ที่ดี</h4>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit04-layers.svg" alt="Image ประกอบด้วยชั้นที่อ่านอย่างเดียว ส่วน Container มีชั้นเขียนได้ซึ่งหายเมื่อถูกลบ" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 4.2:</strong> คำสั่งที่เปลี่ยนไฟล์ (FROM, COPY, RUN) สร้างชั้นใหม่ ขนาดวัดจาก Score API
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>Docker เก็บผลของแต่ละชั้นไว้ใช้ซ้ำ แต่เมื่อชั้นใดเปลี่ยน <strong>ทุกชั้นที่ตามมาต้องทำใหม่</strong> ลองเปลี่ยนสิ่งที่แก้ แล้วดูว่าลำดับมีผลเพียงใด (เวลาประมาณ จากการวัดกับ Score API หนึ่งครั้ง):</p>
                <div id="cache-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="34%">หลัก</th><th>เหตุผล</th></tr>
                    <tr><td>เรียงจากเปลี่ยนน้อยไปบ่อย</td><td>ได้ใช้ของเดิมมากที่สุด ทั้งตอน build และตอนส่ง</td></tr>
                    <tr><td>ใช้ <strong>Multi-stage build</strong></td><td>เครื่องมือสำหรับสร้างไม่ติดไปกับ Image ที่ใช้จริง</td></tr>
                    <tr><td>ระบุรุ่นของ Image ฐาน</td><td><code class="inline-code">node:24-alpine</code> ไม่ใช่ <code class="inline-code">node:latest</code></td></tr>
                    <tr><td>มี <code class="inline-code">.dockerignore</code></td><td>กัน <code class="inline-code">.env</code>, <code class="inline-code">.git</code> และ <code class="inline-code">node_modules</code> ไม่ให้หลุดเข้าไป</td></tr>
                    <tr><td>ไม่รันด้วย root (<code class="inline-code">USER</code>)</td><td>ถ้าถูกเจาะ ผู้บุกรุกได้สิทธิ์จำกัด</td></tr>
                    <tr><td>มี <code class="inline-code">HEALTHCHECK</code></td><td>ระบบรู้ว่าพร้อมใช้จริง ไม่ใช่แค่โปรแกรมยังไม่ปิด</td></tr>
                    <tr><td>ฝังเลขรุ่นและ Commit</td><td>ถามระบบได้ว่ากำลังรันอะไรอยู่</td></tr>
                </table>
                <h4 class="topic-title" id="topic-4-3">เรื่องที่ 4.3: Tag กับ Digest</h4>
                <p>ชื่อเต็มของ Image บอกที่อยู่ครบในตัว: <code class="inline-code">registry.team1.vecskill.ovec</code> คือ Registry, <code class="inline-code">team1/devops-project/api</code> คือ Repository และ <code class="inline-code">1.0.0</code> คือ Tag ถ้าไม่ระบุ Registry Docker จะไปที่ Docker Hub และถ้าไม่ระบุ Tag จะหมายถึง <code class="inline-code">latest</code> ซึ่งเป็นเพียงชื่อ <strong>ไม่ได้แปลว่าใหม่ที่สุด</strong></p>
                <p><strong>Digest</strong> คำนวณจากเนื้อหาทั้งหมดของ Image จึงปลอมหรือเปลี่ยนเงียบ ๆ ไม่ได้ ลองดูว่าเกิดอะไรขึ้นเมื่อมีคนเขียนทับ Tag:</p>
                <div id="tag-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <p>รูปแบบที่แนะนำคือใส่ทั้งคู่ <code class="inline-code">api:1.0.0@sha256:...</code> คนอ่าน Tag รู้เรื่อง ส่วนเครื่องยึดตาม Digest ข้อตกลงของทีมคือ <strong>รุ่นที่ปล่อยแล้วห้ามเขียนทับ</strong> ถ้าผิดให้ออก <code class="inline-code">1.0.1</code></p>
                <h4 class="topic-title" id="topic-4-4">เรื่องที่ 4.4: Registry ภายในและภายนอก</h4>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit04-registry.svg" alt="คนและ Pipeline ส่งเข้าได้ เครื่องปลายทางดึงได้อย่างเดียว Image ภายนอกถูกคัดเข้ามาเก็บ และส่งต่อให้เครื่องที่ไม่มีอินเทอร์เน็ตด้วยไฟล์" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 4.3:</strong> สิทธิ์ต่างกันตามหน้าที่
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="26%">ทางเลือก</th><th width="36%">ข้อดี</th><th>ข้อควรคิด</th></tr>
                    <tr><td><strong>Docker Hub</strong>, GHCR</td><td>ใช้ Image สำเร็จรูปได้ทันที</td><td>มีโควตา ต้องมีอินเทอร์เน็ต และเจ้าของเปลี่ยนหรือลบได้</td></tr>
                    <tr><td><strong>GitLab Container Registry</strong></td><td>ใช้สิทธิ์เดียวกับ Project และ Pipeline <strong>วิชานี้ใช้แบบนี้</strong></td><td>ผูกกับ GitLab ถ้า GitLab ล่มก็ส่งและดึงไม่ได้</td></tr>
                    <tr><td><strong>Registry เดี่ยว</strong> (<code class="inline-code">registry:3</code>), Harbor</td><td>เบาหรือมีความสามารถเฉพาะทาง ไม่ผูกกับ GitLab</td><td>ต้องดูแลบัญชีและสิทธิ์เพิ่มอีกระบบ</td></tr>
                </table>
                <p><strong>โควตาที่ห้องเรียนเจอบ่อย:</strong> Docker Hub ให้ผู้ที่ไม่ได้ Login ดึงได้ <a href="https://docs.docker.com/docker-hub/usage/pulls/" target="_blank" rel="noopener">100 ครั้งต่อ 6 ชั่วโมง โดยนับตาม IP</a> ทั้งวิทยาลัยที่ออกอินเทอร์เน็ตด้วย IP เดียวกันจึงใช้โควตาร่วมกัน เมื่อเกินจะได้ <code class="inline-code">429 Too Many Requests</code> องค์กรจึงเก็บสำเนา Image ที่ใช้บ่อยไว้ภายใน หรือใช้ <a href="https://docs.gitlab.com/user/packages/dependency_proxy/" target="_blank" rel="noopener">Dependency Proxy</a> ของ GitLab เป็นตัวกลาง</p>
                <p><strong>Registry ก็เต็มได้</strong> Image เก่าสะสมจนดิสก์หมดแล้ว GitLab หยุดทั้งระบบ ต้องมีนโยบายเก็บ เช่น เก็บรุ่นที่ปล่อยจริงทั้งหมด ส่วน Image จาก Branch เก็บ 7 วัน และต้องสำรองรุ่นที่ใช้งานอยู่</p>
                <h4 class="topic-title" id="topic-4-5">เรื่องที่ 4.5: ค่าตั้ง ความลับ และข้อมูล</h4>
                <p>Image ชุดเดียวจะใช้ได้ทุกเครื่อง ต่อเมื่อสิ่งที่ต่างกันอยู่<strong>นอก</strong> Image ลองแยกของแต่ละอย่างให้ถูกที่:</p>
                <div id="place-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <p>ระบบของเรามี 4 บริการ Compose จะเริ่มตามลำดับ <strong>ฐานข้อมูล → API → หน้าเว็บ → Caddy</strong> โดยรอให้ตัวก่อนหน้า<strong>พร้อมจริง</strong>ด้วย <code class="inline-code">condition: service_healthy</code> มีเพียง Caddy ที่เปิดพอร์ต ผู้ใช้จึงต่อฐานข้อมูลโดยตรงไม่ได้</p>
                <h4 class="topic-title" id="topic-4-6">เรื่องที่ 4.6: เชื่อ Image ได้แค่ไหน</h4>
                <p>เมื่อใช้ <code class="inline-code">FROM</code> เท่ากับเรารันโค้ดที่คนอื่นเตรียมไว้ <strong>ห่วงโซ่อุปทานซอฟต์แวร์ (Software supply chain)</strong> จึงเป็นเป้าโจมตีสำคัญ แนวทางขั้นต่ำ:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="34%">แนวทาง</th><th>เหตุผล</th></tr>
                    <tr><td>เลือกฐานจากผู้ผลิตที่รู้จัก</td><td>Docker Official Image หรือผู้พัฒนาโดยตรง</td></tr>
                    <tr><td>สร้างใหม่เป็นประจำ</td><td>Image ที่ไม่ได้แก้ก็มีช่องโหว่ใหม่ได้ เพราะมีคนค้นพบเพิ่มทุกวัน</td></tr>
                    <tr><td>มี <strong>SBOM</strong></td><td>รายการส่วนประกอบใน Image ใช้ตอบว่า “เราใช้ไลบรารีที่มีปัญหานี้อยู่ไหม”</td></tr>
                    <tr><td>มี <strong>Provenance</strong> และลายเซ็น</td><td>พิสูจน์ว่า Image มาจาก Pipeline ของเรา ไม่ได้ถูกสร้างจากเครื่องใครก็ได้</td></tr>
                </table>
                <p>การสแกนช่องโหว่และการเซ็นกำกับจะลงมือทำในหน่วยที่ 9</p>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน</h3>
                <p>ทีมสร้าง Image ของระบบคะแนน ส่งเข้า Registry ของตนเอง แล้วติดตั้งบน Staging และ Production รวม 4 ชั่วโมง ตัวอย่างใช้ค่าของ<strong>ทีมที่ 1</strong> เปิดเครื่อง tools ก่อนเสมอ</p>
                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>นำระบบเข้า Project (20 นาที)</strong>
                        <p>แตกไฟล์ <a href="assets/lab/score-system.zip" download>score-system.zip</a> แล้วคัดลอก<strong>ของข้างใน</strong> (รวมไฟล์ที่ขึ้นต้นด้วยจุด) ไปไว้ใน <code class="inline-code">devops-project</code> จากหน่วยที่ 3 โฟลเดอร์ <code class="inline-code">deploy</code> จะมาแทน <code class="inline-code">app</code> เดิม:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch main
git pull
git switch -c 2-score-system
# คัดลอกไฟล์จาก score-system เข้ามาก่อน แล้วสั่งต่อ
git rm -r app
git add .
git status</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="28%">โฟลเดอร์หรือไฟล์</th><th>หน้าที่</th></tr>
                    <tr><td><code class="inline-code">api/</code></td><td>Score API (Node.js 24) และชุดทดสอบ 65 ข้อ</td></tr>
                    <tr><td><code class="inline-code">web/</code></td><td>หน้าเว็บ ใช้ Multi-stage build</td></tr>
                    <tr><td><code class="inline-code">deploy/</code></td><td>ไฟล์ติดตั้งบนเครื่องแม่ข่าย ใช้ชุดเดียวกันทั้ง Staging และ Production</td></tr>
                    <tr><td><code class="inline-code">compose.yaml</code></td><td>เปิดทั้งระบบบนเครื่องพัฒนา</td></tr>
                </table>
                        <p>ตรวจใน <code class="inline-code">git status</code> ว่า<strong>ไม่มีไฟล์ <code class="inline-code">.env</code></strong> แล้ว Commit, push และเปิด Merge Request ตามกติกาของทีม ให้เพื่อนตรวจก่อนรวม</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>สร้างและวัดผล Image (35 นาที)</strong>
                        <p>เปิดระบบบน Docker Desktop แล้วเปิด <code class="inline-code">http://localhost:8080</code> เข้าด้วยบัญชีทดสอบ <code class="inline-code">teacher</code> / <code class="inline-code">password123</code> ลองเพิ่มคะแนน 1 รายการ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose up -d --build --wait
docker compose ps
curl.exe http://localhost:8080/api/health</pre>
</div>
                        <p>เปิด <code class="inline-code">api/Dockerfile</code> และ <code class="inline-code">web/Dockerfile</code> แล้วช่วยกันหาว่าหลักแต่ละข้อใน<a href="#topic-4-2">เรื่องที่ 4.2</a> อยู่บรรทัดใด จากนั้นแก้ข้อความใน <code class="inline-code">api/src/app.js</code> 1 จุด จับเวลา build ครั้งที่สอง แล้วแก้กลับ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Measure-Command { docker compose build api } | Select-Object TotalSeconds
docker compose images
docker compose exec api id
docker history score-dev-api</pre>
</div>
                        <p><strong>บันทึก:</strong> เวลาครั้งแรกและครั้งที่สอง ขนาดของ Image และชื่อผู้ใช้ที่รันโปรแกรม (ต้องไม่ใช่ root) เสร็จแล้วปิดด้วย <code class="inline-code">docker compose down -v</code></p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>port is already allocated</strong> — พอร์ต 8080 มีโปรแกรมอื่นใช้อยู่ แก้เลขหน้าใน <code class="inline-code">compose.yaml</code> เช่น <code class="inline-code">127.0.0.1:8088:8080</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>เปิด Registry ของทีม (35 นาที)</strong>
                        <p>GitLab มี Registry ในตัวแล้ว เพียงบอกที่อยู่ แก้บน Branch ใหม่แล้วส่ง Merge Request เช่นเดิม เพิ่ม 3 บรรทัดใต้ <code class="inline-code">letsencrypt['enable'] = false</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">infra/compose.yaml (ใน GITLAB_OMNIBUS_CONFIG)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>        registry_external_url 'https://registry.${TEAM}.vecskill.ovec'
        registry['nginx']['listen_port'] = 5050
        registry['nginx']['listen_https'] = false</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">infra/Caddyfile (เพิ่มท้ายไฟล์)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>registry.{$TEAM}.vecskill.ovec {
	tls internal
	reverse_proxy gitlab:5050
}</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>scp infra/compose.yaml infra/Caddyfile mind@10.20.30.11:/opt/infra/</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd /opt/infra
docker compose config -q &amp;&amp; docker compose up -d
docker compose restart caddy</pre>
</div>
                        <p>GitLab ถูกสร้างใหม่จึงหยุดราว 5 นาที ข้อมูลอยู่ใน Volume จึงไม่หาย <strong>ระหว่างรอให้ทำแบบฝึก 3 ชุด</strong> เมื่อพร้อมแล้วในเมนู Deploy ของ Project จะมี <strong>Container registry</strong></p>
                        <p>ให้ Docker บนเครื่องแม่ข่ายเชื่อถือ CA ของทีม โดยวางไฟล์ไว้ในโฟลเดอร์ชื่อเดียวกับ Registry ไม่ต้องเริ่ม Docker ใหม่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง staging และ production</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo mkdir -p /etc/docker/certs.d/registry.team1.vecskill.ovec
sudo cp /opt/app/team-root.crt /etc/docker/certs.d/registry.team1.vecskill.ovec/ca.crt</pre>
</div>
                        <p>บน PC ให้ Docker Desktop อ่าน CA จาก Windows ติดตั้ง CA ของทีมเหมือน<a href="unit03.php#workshop">หน่วยที่ 3 ขั้นที่ 3</a> (ถ้าถอนไปแล้ว) แล้วกด <strong>Restart Docker Desktop</strong></p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>แนะนำให้ตั้ง insecure-registries</strong> — อย่าทำ เพราะเป็นการเลิกตรวจว่าคุยกับ Registry ตัวจริง รหัสและ Image อาจถูกดักหรือสลับได้</li>
                                <li><strong>502</strong> — GitLab ยังเริ่มไม่เสร็จ รอแล้วลองใหม่</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>ส่ง Image รุ่น 1.0.0 (25 นาที)</strong>
                        <p><code class="inline-code">mind</code> สร้าง Token ที่ Edit profile → Access tokens → <strong>Add new token</strong> ชื่อ <code class="inline-code">push-image</code> หมดอายุใน 7 วัน เลือกเฉพาะ <code class="inline-code">read_registry</code> และ <code class="inline-code">write_registry</code> เมื่อถามรหัสผ่านให้วาง Token ไม่ใช่รหัสผ่านบัญชี:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch main
git pull
$R = "registry.team1.vecskill.ovec/team1/devops-project"
$rev = git rev-parse --short HEAD
docker login registry.team1.vecskill.ovec -u mind
docker build --build-arg VERSION=1.0.0 --build-arg REVISION=$rev -t ${R}/api:1.0.0 ./api
docker build --build-arg VERSION=1.0.0 --build-arg REVISION=$rev -t ${R}/web:1.0.0 ./web
docker push ${R}/api:1.0.0
docker push ${R}/web:1.0.0</pre>
</div>
                        <p>บรรทัดสุดท้ายของแต่ละ push แสดง <code class="inline-code">digest: sha256:...</code> คัดลอกใส่ <code class="inline-code">deploy/release.env</code> ไฟล์นี้บอกว่า<strong>รุ่นใดควรทำงานอยู่</strong> ไม่มีความลับจึงเก็บใน Git:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">deploy/release.env</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>API_IMAGE=registry.team1.vecskill.ovec/team1/devops-project/api:1.0.0@sha256:ค่าที่ได้จาก push ของ api
WEB_IMAGE=registry.team1.vecskill.ovec/team1/devops-project/web:1.0.0@sha256:ค่าที่ได้จาก push ของ web</pre>
</div>
                        <p>ส่ง <code class="inline-code">release.env</code> เข้า <code class="inline-code">main</code> ด้วย Merge Request ชื่อ “release: 1.0.0” หน่วยที่ 5 Pipeline จะทำขั้นนี้แทนคน จึงไม่ต้องมี Token แบบเขียนได้อยู่ในเครื่องใครอีก</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>x509: certificate signed by unknown authority</strong> — Docker Desktop ยังไม่รู้จัก CA ให้เริ่ม Docker Desktop ใหม่หลังติดตั้ง CA</li>
                                <li><strong>no such host</strong> — Docker Desktop หาชื่อไม่พบ ตรวจไฟล์ <code class="inline-code">hosts</code> ถ้ายังไม่ได้ ให้ clone, build และ push บนเครื่อง tools แทน โดยวาง CA แบบเดียวกับเครื่องแม่ข่าย</li>
                                <li><strong>denied</strong> — ชื่อ Group หรือ Project ไม่ตรง หรือ Token ไม่มี <code class="inline-code">write_registry</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>ให้เครื่องแม่ข่ายดึงได้อย่างเดียว (15 นาที)</strong>
                        <p>ใน Project: Settings → Repository → Deploy tokens → <strong>Add token</strong> ชื่อ <code class="inline-code">servers-pull</code> ตั้งวันหมดอายุเป็นสิ้นภาคเรียน เลือกเฉพาะ <code class="inline-code">read_registry</code> ค่า Token แสดง<strong>ครั้งเดียว</strong> แล้ว Login บนทั้งสองเครื่องด้วยชื่อผู้ใช้ที่ GitLab ให้มา:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง staging และ production</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker login registry.team1.vecskill.ovec -u gitlab+deploy-token-1
docker pull registry.team1.vecskill.ovec/team1/devops-project/api:1.0.0</pre>
</div>
                        <p>พิสูจน์ว่าส่งเข้าไม่ได้ ต้องได้ <code class="inline-code">insufficient_scope: authorization failed</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง staging</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker tag registry.team1.vecskill.ovec/team1/devops-project/api:1.0.0 registry.team1.vecskill.ovec/team1/devops-project/api:hack
docker push registry.team1.vecskill.ovec/team1/devops-project/api:hack
docker image rm registry.team1.vecskill.ovec/team1/devops-project/api:hack</pre>
</div>
                        <p>Docker เก็บ Token ไว้ใน <code class="inline-code">~/.docker/config.json</code> แบบ<strong>ไม่ได้เข้ารหัส</strong> นี่คือเหตุผลที่ต้องใช้สิทธิ์แคบที่สุดและมีวันหมดอายุ</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>ติดตั้งบน Staging (35 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>scp -r deploy/compose.yaml deploy/Caddyfile deploy/release.env deploy/db mind@10.20.30.12:/opt/app/</pre>
</div>
                        <p>เปิด <code class="inline-code">compose.yaml</code> แล้วหาให้พบว่า บริการใดเปิดพอร์ต ใครรอใคร และข้อมูลใดอยู่ใน Volume จากนั้นสร้างความลับ<strong>บนเครื่องนั้นเอง</strong> ไม่ต้องส่งผ่านใคร:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง staging</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd /opt/app
echo &gt;&gt; .env
printf 'DB_PASSWORD=%s\nJWT_SECRET=%s\n' "$(openssl rand -hex 24)" "$(openssl rand -hex 32)" &gt;&gt; .env
chmod 640 .env
cut -d= -f1 .env</pre>
</div>
                        <p>คำสั่งสุดท้ายแสดงเฉพาะ<strong>ชื่อ</strong>ของค่า ต้องครบ 7 ค่า: ENV_NAME, SITE, CA_HOST, DNS_IP, LAN_IP, DB_PASSWORD และ JWT_SECRET <strong>สร้างครั้งเดียว</strong> ถ้าเปลี่ยน DB_PASSWORD ภายหลังจะต่อฐานข้อมูลเดิมไม่ได้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง staging</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>export COMPOSE_ENV_FILES=.env,release.env
docker compose up -d --wait --remove-orphans
docker compose restart web
docker compose ps</pre>
</div>
                        <p>บรรทัดแรกบอกให้ Compose อ่านค่าจากสองไฟล์ ต้องสั่งใหม่ทุกครั้งที่เข้าเครื่อง แล้วใส่ข้อมูลสมมติซึ่งใช้<strong>เฉพาะ Staging</strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง staging</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec -T db psql -U score_app -d score_db &lt; db/02-demo.sql</pre>
</div>
                        <p>เปิด <code class="inline-code">https://staging.team1.vecskill.ovec</code> บน PC ต้องเห็นคำว่า staging รายชื่อ 6 คน และเลขรุ่น 1.0.0 ท้ายหน้า</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>required variable API_IMAGE is missing a value</strong> — ยังไม่ได้สั่ง <code class="inline-code">export COMPOSE_ENV_FILES</code> ในหน้าต่างนี้</li>
                                <li><strong>api ไม่ healthy</strong> — ดู <code class="inline-code">docker compose logs api</code> โปรแกรมจะบอกว่าค่าใดขาดหรือผิด</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>ติดตั้ง Production ด้วยชุดเดียวกัน (20 นาที)</strong>
                        <p>ทำแบบขั้นที่ 6 ผ่านเครื่อง tools โดย<strong>สร้างความลับใหม่</strong> และ<strong>ไม่ใส่ข้อมูลสมมติ</strong> ให้สร้างบัญชีครูแทน รหัสผ่านสุ่มจะแสดงครั้งเดียว:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>scp -r -J mind@10.20.30.11 deploy/compose.yaml deploy/Caddyfile deploy/release.env deploy/db mind@10.20.30.13:/opt/app/</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง production (หลัง up แล้ว)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec api node src/scripts/create-teacher.js kru_somsri "ครูสมศรี สอนดี"</pre>
</div>
                        <p>พิสูจน์ว่าสองเครื่องใช้ของชุดเดียวกัน ผลของคำสั่งนี้ต้อง<strong>ตรงกันทุกตัวอักษร</strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง staging และ production</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker inspect app-api-1 app-frontend-1 --format '{{.Name}} {{.Image}}'</pre>
</div>
                        <p>ผู้ใช้เปิด <code class="inline-code">https://app.team1.vecskill.ovec</code> แล้วเข้าด้วยบัญชีครูที่สร้าง จากนั้นปิดและเปิดเครื่อง production ใหม่ ระบบต้องกลับมาเองเพราะ <code class="inline-code">restart: unless-stopped</code></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>ออกรุ่น 1.1.0 และย้อนรุ่น (25 นาที)</strong>
                        <p>แก้หัวข้อใน <code class="inline-code">web/src/index.html</code> เป็น “ระบบบันทึกคะแนน 1.1” รวมผ่าน Merge Request แล้ว build และ push <strong>ทั้งสอง Image</strong> เป็น <code class="inline-code">1.1.0</code> แก้ <code class="inline-code">release.env</code> ส่งไป Staging ก่อน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง staging</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd /opt/app
export COMPOSE_ENV_FILES=.env,release.env
docker compose up -d --wait
docker compose exec api wget -qO- http://127.0.0.1:4000/api/health</pre>
</div>
                        <p>สมมติว่าผู้ใช้แจ้งว่ารุ่นใหม่มีปัญหา ให้จับเวลา<strong>ย้อนรุ่น</strong>: คืน <code class="inline-code">release.env</code> เป็นของ 1.0.0 จากประวัติ Git ส่งขึ้นไป แล้วสั่ง <code class="inline-code">up</code> อีกครั้ง ในการทดสอบของบทเรียนนี้ขั้น <code class="inline-code">up</code> ใช้ประมาณ 12 วินาที และคะแนนในฐานข้อมูลยังอยู่ครบ</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git log --oneline -- deploy/release.env
git restore --source=รหัสCommitของรุ่นเดิม deploy/release.env
git diff</pre>
</div>
                        <p>วิธีนี้ย้อนได้เฉพาะโปรแกรม ถ้ารุ่นใหม่เปลี่ยนโครงสร้างตาราง ต้องวางแผนเพิ่ม ซึ่งจะเรียนในหน่วยที่ 7 และสังเกตว่าระบบ<strong>หยุดชั่วครู่</strong>ระหว่างเปลี่ยนรุ่น</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 9</div>
                    <div class="step-detail">
                        <strong>ส่งมอบให้เครื่องที่ไม่มีอินเทอร์เน็ต (20 นาที)</strong>
                        <p>สนามแข่งขันและโรงงานหลายแห่งไม่มีอินเทอร์เน็ต ให้รวม Image <strong>ทุกตัว</strong>ที่ระบบใช้เป็นไฟล์เดียว พร้อมค่าตรวจความถูกต้อง อ้างชื่อด้วย Tag เพราะถ้าอ้างด้วย Digest อย่างเดียว ชื่อจะไม่ติดไปกับไฟล์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง staging</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>R=registry.team1.vecskill.ovec/team1/devops-project
docker pull $R/api:1.0.0
docker pull $R/web:1.0.0
docker save -o ~/score-1.0.0.tar $R/api:1.0.0 $R/web:1.0.0 postgres:18-alpine caddy:2.11-alpine
sha256sum ~/score-1.0.0.tar
ls -lh ~/score-1.0.0.tar</pre>
</div>
                        <p>คัดลอกไฟล์ (ประมาณ 200 MB) ไป PC ของเพื่อนอีกทีมผ่าน USB หรือ <code class="inline-code">scp</code> แล้วให้เพื่อนตรวจค่าและโหลดโดย<strong>ถอดสายเครือข่าย</strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Get-FileHash score-1.0.0.tar -Algorithm SHA256
docker load -i score-1.0.0.tar
docker images --digests</pre>
</div>
                        <p>Digest ต้องตรงกับใน <code class="inline-code">release.env</code> เมื่อติดตั้งบนเครื่องที่ไม่มีเน็ตให้เพิ่ม <code class="inline-code">--pull never</code> ท้ายคำสั่ง <code class="inline-code">up</code> เพื่อให้แน่ใจว่าไม่ได้แอบดึงจากภายนอก</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 10</div>
                    <div class="step-detail">
                        <strong>เก็บสำเนา Image ภายนอกและเก็บกวาด (10 นาที)</strong>
                        <p>เก็บ Image ฐานไว้ใน Registry ของทีม เพื่อให้ยังสร้างระบบได้เมื่อ Docker Hub ติดโควตาหรือใช้ไม่ได้ แล้วออกจากระบบบน PC ที่ใช้ร่วมกัน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>$R = "registry.team1.vecskill.ovec/team1/devops-project"
docker pull node:24-alpine
docker tag node:24-alpine ${R}/base/node:24-alpine
docker push ${R}/base/node:24-alpine
docker logout registry.team1.vecskill.ovec</pre>
</div>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li>ดูรายการทั้งหมดที่ Deploy → Container registry และตรวจพื้นที่ด้วย <code class="inline-code">df -h /</code> บนเครื่อง tools</li>
                            <li>เพิกถอน Token <code class="inline-code">push-image</code> ถ้าจะไม่ใช้อีก และถอน CA ออกจาก PC ที่ใช้ร่วมกันตามหน่วยที่ 3</li>
                            <li>Backup ของ GitLab จากหน่วยที่ 3 จะ<strong>รวม Image ด้วย</strong> ไฟล์จึงใหญ่ขึ้น ให้ตรวจพื้นที่ก่อนสำรอง</li>
                        </ul>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">Staging ผ่านแล้ว จึง build ใหม่บน Production จาก Commit เดียวกัน ผิดหลักอย่างไร</summary><p style="margin:8px 0 0;">แม้ Source เดียวกัน แต่ Image ฐานหรือแพ็กเกจอาจเปลี่ยนไประหว่างนั้น ของที่ขึ้นจริงจึงไม่ใช่ชุดที่ทดสอบ ต้องใช้ Digest เดียวกัน</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมใช้ <code class="inline-code">latest</code> บน Production ไม่ได้</summary><p style="margin:8px 0 0;">บอกไม่ได้ว่ากำลังรันรุ่นใด แต่ละเครื่องอาจได้คนละชุด และย้อนกลับไม่ได้เพราะไม่รู้ว่าก่อนหน้านี้คืออะไร</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ช่างคนหนึ่งใช้ <code class="inline-code">docker exec</code> เข้าไปแก้ไฟล์ใน Production แล้วระบบหายเสีย มีปัญหาอะไรตามมา</summary><p style="margin:8px 0 0;">เมื่อสร้าง Container ใหม่การแก้จะหายและปัญหากลับมา ไม่มีบันทึก และ Staging ไม่เหมือน Production อีกต่อไป ต้องแก้ใน Source แล้วออกรุ่นใหม่</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ใส่รหัสผ่านด้วย <code class="inline-code">ENV</code> ใน Dockerfile แล้วลบในบรรทัดถัดไป ปลอดภัยไหม</summary><p style="margin:8px 0 0;">ไม่ปลอดภัย ชั้นก่อนหน้ายังเก็บค่าไว้ ดูได้จาก docker history ใครดึง Image ได้ก็อ่านได้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">GitLab ล่ม ผู้ใช้ยังใช้ Production ได้ไหม</summary><p style="margin:8px 0 0;">ได้ เพราะ Image อยู่ในเครื่องแล้ว แต่จะติดตั้งรุ่นใหม่หรือย้ายไปเครื่องใหม่ไม่ได้จนกว่า Registry จะกลับมา จึงควรเก็บไฟล์ของรุ่นที่ใช้อยู่ไว้ด้วย</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">นักศึกษาทั้งห้องดึง Image พร้อมกันแล้วได้ 429 แก้อย่างไร</summary><p style="margin:8px 0 0;">โควตา Docker Hub นับตาม IP ที่ออกอินเทอร์เน็ตร่วมกัน ให้เก็บสำเนาไว้ใน Registry ภายใน ใช้ Dependency Proxy หรือ Login ด้วยบัญชีของแต่ละคน</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 4: ส่งมอบระบบด้วย Image ชุดเดียว</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานทีม ส่งเป็นลิงก์ใน GitLab ของทีมก่อนเรียนสัปดาห์ที่ 5:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>ระบบใช้งานได้ทั้ง Staging และ Production</strong> พร้อมหลักฐานว่าใช้ Digest เดียวกัน</li>
                    <li><strong>Registry</strong> มีรุ่น 1.0.0 และ 1.1.0 และหลักฐานว่า Deploy token ส่งเข้าไม่ได้</li>
                    <li><strong>ประวัติของ <code class="inline-code">release.env</code></strong> แสดงการอัปเดตและย้อนรุ่นผ่าน Merge Request</li>
                    <li><strong><code class="inline-code">docs/release.md</code></strong> ขั้นตอนออกรุ่น ย้อนรุ่น และติดตั้งแบบไม่มีอินเทอร์เน็ต ที่ทีมอื่นอ่านแล้วทำตามได้</li>
                    <li><strong>รายบุคคล:</strong> เลือก 1 บรรทัดใน Dockerfile อธิบายว่าถ้าตัดออกจะเกิดผลอะไร พร้อมผลที่ทดลองจริง</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 10 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• ระบบครบทุกบริการ ใช้ Digest เดียวกันทั้งสองเครื่อง (3 คะแนน)</li>
                    <li>• สิทธิ์ Registry ถูกต้อง ไม่มีความลับใน Image หรือ Git (2 คะแนน)</li>
                    <li>• อัปเดตและย้อนรุ่นได้จริง ตรวจย้อนจาก Git ได้ (2 คะแนน)</li>
                    <li>• คู่มือชัดเจน ทีมอื่นทำตามได้ (1 คะแนน)</li>
                    <li>• คำอธิบายรายบุคคลมีผลทดลองรองรับ (2 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="assets/js/image-practice.js?v=<?php echo filemtime(__DIR__ . "/assets/js/image-practice.js"); ?>"></script>
</body>

</html>
