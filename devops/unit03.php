<?php
$base_dir = "../";
$active_nav = "devops";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 3: Source Control และสิทธิ์การเข้าถึง</title>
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
            <h2>หน่วยที่ 3: Source Control และสิทธิ์การเข้าถึง</h2>
            <p>สัปดาห์ที่ 3 | เวลาเรียน 5 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p>Source Control คือ<strong>แหล่งความจริงหนึ่งเดียว</strong>ของทั้งระบบ ไม่ใช่แค่ที่เก็บโค้ด ทั้งไฟล์ตั้งค่า Pipeline และเอกสารต้องอยู่ที่นี่</p>
                    <p>ทุกการเปลี่ยนแปลงเข้า <code class="inline-code">main</code> ผ่าน <strong>Merge Request</strong> ที่เล็กและรวมเร็ว โดยระบบเป็นผู้บังคับกฎ ไม่ใช่ความจำของคน</p>
                    <p><strong>คนกับเครื่องใช้สิทธิ์คนละแบบ</strong> ให้เท่าที่จำเป็น มีวันหมดอายุ และเพิกถอนทีละรายการได้</p>
                </div>
            </section>

            <div class="link-course-box">
                🔗 <strong>ก่อนเริ่ม</strong>
                <p style="margin: 8px 0 0;">ต้องมีเครื่อง <strong>tools</strong>, <strong>staging</strong> และ <strong>production</strong> จาก<a href="unit02.php">หน่วยที่ 2</a> คำสั่ง Git พื้นฐานทบทวนได้ที่<a href="unit4.php">บทเรียนเสริม Git</a> หน่วยนี้เน้นการวางกติกาและสิทธิ์</p>
            </div>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายความต่างของ Trunk-based, GitHub Flow และ GitFlow ได้<br>2. อธิบายหน้าที่ของ Protected branch และ Merge Request ได้<br>3. จำแนกสิทธิ์ของคนและของเครื่องได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. ติดตั้ง GitLab ของทีมหลัง Reverse Proxy ได้<br>2. ตั้งกฎให้ทุกการเปลี่ยนแปลงผ่าน Merge Request ได้<br>3. ใช้ Deploy key แบบอ่านอย่างเดียวกับ GitLab และ GitHub ได้<br>4. สำรองข้อมูล GitLab ออกนอกเครื่องได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. ตรวจงานเพื่อนอย่างสร้างสรรค์ วิจารณ์ที่งาน ไม่ใช่ที่คน<br>2. ไม่แบ่งปันบัญชี กุญแจ หรือ Token</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 3</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-3-1">เรื่องที่ 3.1: แหล่งความจริงหนึ่งเดียว</a></li>
                    <li><a href="#topic-3-2">เรื่องที่ 3.2: กลยุทธ์ Branch</a></li>
                    <li><a href="#topic-3-3">เรื่องที่ 3.3: Merge Request และกฎของ main</a></li>
                    <li><a href="#topic-3-4">เรื่องที่ 3.4: สิทธิ์ของคนและสิทธิ์ของเครื่อง</a></li>
                    <li><a href="#topic-3-5">เรื่องที่ 3.5: ตรวจย้อนกลับ และเมื่อความลับหลุด</a></li>
                    <li><a href="#topic-3-6">เรื่องที่ 3.6: GitLab เทียบกับ GitHub</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: GitLab ของทีม (10 ขั้นตอน)</a></li>
                    <li><a href="#review">คำถามทบทวน</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>หน่วยนี้มี<strong>แบบฝึก 3 ชุด</strong>ในหน้าเว็บ: ลองปรับอายุของ Branch, ตั้งกฎของ <code class="inline-code">main</code> และเลือกสิทธิ์ให้เหมาะกับงาน ใช้ทำระหว่างรอ GitLab เริ่มทำงานในขั้นที่ 2 ได้</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <h4 class="topic-title" id="topic-3-1">เรื่องที่ 3.1: แหล่งความจริงหนึ่งเดียว</h4>
                <p>ถ้าถามว่า “Production ตอนนี้ตั้งค่าอย่างไร” แล้วต้อง SSH เข้าไปดู แปลว่าความจริงอยู่ในเครื่อง ไม่มีใครรู้ว่าใครแก้เมื่อใด แนวคิดของ DevOps คือ<strong>ทุกอย่างที่ใช้สร้างระบบต้องอยู่ใน Repository</strong> เครื่องเป็นเพียงผลลัพธ์:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="50%">ควรอยู่ใน Repository</th><th>ห้ามอยู่</th></tr>
                    <tr><td>Source และชุดทดสอบ</td><td>รหัสผ่าน กุญแจส่วนตัว Token</td></tr>
                    <tr><td><code class="inline-code">Dockerfile</code>, <code class="inline-code">compose.yaml</code>, <code class="inline-code">Caddyfile</code></td><td>ไฟล์ <code class="inline-code">.env</code> ที่มีความลับ (เก็บ <code class="inline-code">.env.example</code> แทน)</td></tr>
                    <tr><td>ไฟล์ Pipeline และ Infrastructure as Code</td><td>ไฟล์ที่สร้างใหม่ได้ เช่น <code class="inline-code">node_modules</code>, <code class="inline-code">dist</code></td></tr>
                    <tr><td>เอกสาร คู่มือกู้ระบบ และเหตุผลการตัดสินใจ</td><td>ข้อมูลผู้ใช้จริง และไฟล์ Backup</td></tr>
                </table>
                <p>เมื่อทุกอย่างอยู่ใน Git การเปลี่ยนเซิร์ฟเวอร์ก็ตรวจก่อนได้ ย้อนกลับได้ และรู้เหตุผลได้เหมือนการแก้โค้ด นี่คือพื้นฐานของ GitOps ในหน่วยที่ 10</p>
                <h4 class="topic-title" id="topic-3-2">เรื่องที่ 3.2: กลยุทธ์ Branch</h4>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit03-branching.svg" alt="Trunk-based มี Branch สั้นหลายเส้นกลับเข้า main บ่อย ส่วน Branch ยาวต่างจาก main มากขึ้นจนชนกันตอนรวม" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 3.1:</strong> ยิ่งรวมช้า ยิ่งเจอปัญหาพร้อมกันหลายเรื่อง
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="20%">แบบ</th><th width="42%">โครงสร้าง</th><th>เหมาะกับ</th></tr>
                    <tr><td><strong>Trunk-based</strong></td><td><code class="inline-code">main</code> เส้นเดียว Branch อายุไม่เกิน 1–2 วัน</td><td>ทีมที่มีชุดทดสอบอัตโนมัติและส่งมอบบ่อย</td></tr>
                    <tr><td><strong>GitHub Flow</strong></td><td><code class="inline-code">main</code> กับ Branch ต่อหนึ่งงาน รวมผ่าน Pull Request</td><td>ทีมเล็ก เว็บที่มีรุ่นเดียว <strong>วิชานี้เริ่มจากแบบนี้</strong></td></tr>
                    <tr><td><strong>GitFlow</strong></td><td><code class="inline-code">develop</code>, <code class="inline-code">release</code>, <code class="inline-code">hotfix</code> อยู่ยาวคู่กับ <code class="inline-code">main</code></td><td>ซอฟต์แวร์ที่ต้องดูแลหลายรุ่นพร้อมกัน</td></tr>
                </table>
                <p>ลองดูว่าอายุของ Branch มีผลอย่างไร ตัวเลขเป็น<strong>แบบจำลองอย่างง่าย</strong>ที่สมมติว่าการเปลี่ยนแปลงแต่ละชิ้นมีโอกาสชนกับงานเรา 5%:</p>
                <div id="branch-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <p><strong>งานใหญ่ทำ 2 สัปดาห์จะรวมทุกวันได้อย่างไร</strong> แบ่งเป็นชิ้นที่รวมแล้วไม่กระทบผู้ใช้ และซ่อนส่วนที่ยังไม่เสร็จไว้หลัง <strong>Feature flag</strong> การนำโค้ดขึ้นระบบ (Deploy) จึงเป็นคนละเรื่องกับการเปิดให้ผู้ใช้เห็น (Release)</p>
                <p><strong>อย่าใช้ Branch แทนสภาพแวดล้อม</strong> เช่น Branch <code class="inline-code">staging</code> กับ <code class="inline-code">production</code> เพราะจะสร้าง Image คนละชุด ขัดกับหลัก “สร้างครั้งเดียว ใช้ทุกที่” จากหน่วยที่ 2</p>
                <h4 class="topic-title" id="topic-3-3">เรื่องที่ 3.3: Merge Request และกฎของ main</h4>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit03-flow.svg" alt="Issue ไป Branch ไป Merge Request ไป main ไป Tag และตรวจย้อนกลับได้" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 3.2:</strong> เส้นทางของการเปลี่ยนแปลงหนึ่งชิ้น
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>Merge Request (GitHub เรียก Pull Request) คือจุดที่<strong>คนและระบบตรวจงานก่อนรวม</strong> ทั้งหาข้อผิดพลาด กระจายความรู้ และทิ้งหลักฐานไว้ Merge Request ที่ดีมีเรื่องเดียว เล็กพอให้อ่านจบในไม่กี่นาที และบอกวิธีทดสอบ</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="24%">เรื่อง</th><th>แนวทาง</th></tr>
                    <tr><td>ตรวจก่อน</td><td>ทำถูกเรื่องไหม ปลอดภัยไหม ย้อนกลับอย่างไร</td></tr>
                    <tr><td>ให้เครื่องตรวจ</td><td>การจัดรูปแบบ การสะกด และผลทดสอบ (หน่วยที่ 5–6)</td></tr>
                    <tr><td>คำพูดที่ช่วย</td><td>“ถ้า DB ล่มตรงนี้จะเกิดอะไรขึ้น” ดีกว่า “เขียนผิด”</td></tr>
                    <tr><td>เวลา</td><td>ตอบภายในวันเดียวกัน งานที่รอตรวจนานคือคอขวด</td></tr>
                </table>
                <p>กฎที่อยู่แค่ในเอกสารจะถูกลืมในวันที่เร่งที่สุด จึงต้องให้ระบบบังคับ ด้านล่างเป็นกฎที่หลวมเกินไป แก้ให้ทุกเหตุการณ์ได้ผลที่ควรเป็น:</p>
                <div id="rule-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <p>การบังคับให้มีผู้อนุมัติก่อนรวมมีเฉพาะ GitLab รุ่น Premium ขึ้นไป ใน GitLab CE การกด Approve เป็น<a href="https://docs.gitlab.com/user/project/merge_requests/approvals/" target="_blank" rel="noopener">ทางเลือก</a> ทีมจึงต้องมี<strong>ข้อตกลง</strong>ว่าผู้เขียนไม่รวมงานที่ยังไม่มีเพื่อน Approve และตรวจย้อนหลังจากประวัติได้</p>
                <h4 class="topic-title" id="topic-3-4">เรื่องที่ 3.4: สิทธิ์ของคนและสิทธิ์ของเครื่อง</h4>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit03-identity.svg" alt="คนใช้บัญชีของตนเองพร้อม 2FA และ SSH Key เครื่องใช้ Deploy key, Deploy token และ Job token" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 3.3:</strong> GitLab ตรวจ 3 เรื่องเสมอ: เป็นใคร ทำอะไรได้ และทำอะไรไป
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="20%">Role ใน GitLab</th><th width="48%">ทำได้</th><th>เหมาะกับ</th></tr>
                    <tr><td>Guest</td><td>ดูและเขียน Issue เปิด Source ใน Project แบบ Private ไม่ได้</td><td>ผู้ใช้งาน ลูกค้า</td></tr>
                    <tr><td>Reporter</td><td>อ่าน Source ได้ แต่ส่งงานไม่ได้</td><td>ครู ผู้ตรวจสอบ</td></tr>
                    <tr><td>Developer</td><td>ส่งงานเข้า Branch ทั่วไปและเปิด Merge Request</td><td>สมาชิกทีม</td></tr>
                    <tr><td>Maintainer</td><td>ตั้งกฎ ตั้งค่า CI/CD และจัดการสมาชิก</td><td>ผู้ดูแล Project 2 คน</td></tr>
                    <tr><td>Owner</td><td>ทุกอย่าง รวมถึงลบ Project</td><td>หัวหน้าทีม</td></tr>
                </table>
                <p>ควรมี Maintainer <strong>อย่างน้อย 2 คน</strong> เพื่อให้งานเดินต่อได้เมื่อคนหนึ่งไม่อยู่ แต่ไม่ใช่ทุกคน ส่วนเครื่องและระบบใช้สิทธิ์ที่<strong>ไม่ผูกกับบัญชีของคน</strong>:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="26%">สิทธิ์ของเครื่อง</th><th width="36%">ใช้ผ่าน</th><th>ใช้เมื่อ</th></tr>
                    <tr><td>Deploy key</td><td>Git ผ่าน SSH</td><td>เซิร์ฟเวอร์ดึง Source จาก Project ที่กำหนด</td></tr>
                    <tr><td>Deploy token</td><td>HTTPS</td><td>เซิร์ฟเวอร์ดึง Image จาก Registry</td></tr>
                    <tr><td>CI/CD job token</td><td>ใน Pipeline เท่านั้น หมดอายุเมื่อ Job จบ</td><td>Job ทำงานกับ Project ของตนเอง</td></tr>
                    <tr><td>Project access token</td><td>HTTPS และ API มีวันหมดอายุ</td><td>บอตหรือระบบที่ต้องเรียก API</td></tr>
                    <tr><td>Personal access token</td><td>แทนตัวคนทั้งคน</td><td><strong>หลีกเลี่ยง</strong>การใส่ไว้ในเซิร์ฟเวอร์</td></tr>
                </table>
                <div id="access-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <div class="error-alert-box">
                    <span class="error-title">⚠️ Deploy key ที่เขียนได้ ข้ามกฎของ main ได้</span>
                    <p style="margin:8px 0 0;">ถ้าเลือก <code class="inline-code">Grant write permissions to this key</code> กุญแจนั้น<a href="https://docs.gitlab.com/user/project/deploy_keys/" target="_blank" rel="noopener">ส่งงานเข้า Branch ที่ปกป้องไว้ได้</a> แม้ตั้งให้ทุกคนห้ามก็ตาม เครื่องที่แค่ดึงงานไปใช้จึงต้อง<strong>อ่านอย่างเดียวเสมอ</strong></p>
                </div>
                <h4 class="topic-title" id="topic-3-5">เรื่องที่ 3.5: ตรวจย้อนกลับ และเมื่อความลับหลุด</h4>
                <p>เมื่อ Production มีปัญหา ทีมต้องตอบได้ว่ารุ่นนี้มาจาก Commit ใด ผ่าน Merge Request ใด และแก้เพราะ Issue ใด ข้อความ Commit จึงควรบอก<strong>ชนิดและเหตุผล</strong> เช่น <code class="inline-code">fix: ปฏิเสธคะแนนติดลบ</code> และหมายเลขรุ่นควรสื่อความหมายตาม Semantic Versioning:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="34%">เลขรุ่น</th><th>ความหมาย</th></tr>
                    <tr><td><code class="inline-code">v1.4.2</code> → <code class="inline-code">v1.4.3</code></td><td>แก้ข้อผิดพลาด ของเดิมใช้ได้เหมือนเดิม</td></tr>
                    <tr><td><code class="inline-code">v1.4.2</code> → <code class="inline-code">v1.5.0</code></td><td>เพิ่มความสามารถ ของเดิมยังใช้ได้</td></tr>
                    <tr><td><code class="inline-code">v1.4.2</code> → <code class="inline-code">v2.0.0</code></td><td>เปลี่ยนแบบที่ผู้เรียกใช้ต้องแก้ตาม</td></tr>
                </table>
                <p><strong>ถ้าเผลอส่งรหัสผ่านหรือกุญแจขึ้น Git</strong> การลบในไฟล์แล้ว Commit ใหม่ไม่ช่วย เพราะยังอยู่ในประวัติและในเครื่องของทุกคนที่ Clone ไปแล้ว ให้ทำตามลำดับ: <strong>1) เพิกถอนหรือเปลี่ยนความลับทันที</strong> 2) แจ้งทีม 3) ตรวจบันทึกว่ามีใครนำไปใช้หรือไม่ 4) จึงค่อยล้างประวัติ หน่วยที่ 9 จะให้ระบบตรวจจับก่อนส่งขึ้นไป</p>
                <h4 class="topic-title" id="topic-3-6">เรื่องที่ 3.6: GitLab เทียบกับ GitHub</h4>
                <p>แนวคิดเหมือนกัน ต่างกันที่ชื่อและสิ่งที่ได้ในรุ่นฟรี ถ้าเข้าใจหลักการแล้วย้ายระบบได้ไม่ยาก:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="26%">เรื่อง</th><th width="32%">GitLab</th><th>GitHub</th></tr>
                    <tr><td>ติดตั้งเองในวงภายใน</td><td>ได้ ด้วยรุ่น CE ฟรี</td><td>ใช้บน github.com ส่วน Enterprise Server มีค่าใช้จ่าย</td></tr>
                    <tr><td>กฎของ <code class="inline-code">main</code> ใน Project แบบ Private</td><td>รุ่นฟรีใช้ได้ (Branch rules)</td><td><a href="https://docs.github.com/en/repositories/configuring-branches-and-merges-in-your-repository/managing-rulesets/about-rulesets" target="_blank" rel="noopener">ต้องใช้แผนเสียเงิน</a> แผนฟรีใช้ได้กับ Public</td></tr>
                    <tr><td>กุญแจของเครื่อง</td><td>Deploy key ใช้ซ้ำหลาย Project ได้</td><td>Deploy key หนึ่งดอกต่อหนึ่ง Repository</td></tr>
                    <tr><td>สิทธิ์ใน Pipeline</td><td><code class="inline-code">CI_JOB_TOKEN</code></td><td><code class="inline-code">GITHUB_TOKEN</code></td></tr>
                    <tr><td>ระบบอื่นที่ต้องเรียก API</td><td>Project access token</td><td>GitHub App หรือ Fine-grained token</td></tr>
                </table>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน</h3>
                <p>ทีมติดตั้ง GitLab ของตนเอง วางกติกา แล้วส่งงานจริงผ่านกติกานั้น รวม 4 ชั่วโมง ตัวอย่างใช้ค่าของ<strong>ทีมที่ 1</strong> หัวหน้าทีมชื่อ <code class="inline-code">mind</code> และสมาชิกชื่อ <code class="inline-code">boss</code></p>
                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>เตรียมเครื่อง tools (15 นาที)</strong>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>ปิดเครื่อง เพิ่ม RAM เป็น <strong>8 GB</strong> และ vCPU เป็น 4 แล้วเปิดใหม่</li>
                            <li>ตรวจทรัพยากรด้วยคำสั่งด้านล่าง ดิสก์ควรเหลืออย่างน้อย 30 GB</li>
                            <li>บน PC ตรวจว่าไฟล์ <code class="inline-code">hosts</code> มีบรรทัดของทีมจากแท็บ <strong>hosts (Windows)</strong> ใน<a href="unit02.php#topic-2-2">เรื่องที่ 2.2</a></li>
                        </ol>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>free -h
nproc
df -h /
cd /opt/infra &amp;&amp; docker compose ps</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>ดิสก์เหลือน้อยกว่าที่ตั้งไว้</strong> — Ubuntu อาจไม่ได้ใช้พื้นที่ทั้งหมดของดิสก์ตั้งแต่ตอนติดตั้ง ให้แจ้งครูก่อนเริ่มขั้นที่ 2</li>
                                <li><strong>RAM ไม่พอ</strong> — GitLab แนะนำ 16 GB และใช้ 8 GB ได้แบบจำกัด ในการทดสอบของบทเรียนนี้ GitLab ที่ยังว่างใช้ประมาณ 3 GB</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>ติดตั้ง GitLab ด้วยไฟล์ (40 นาที)</strong>
                        <p>บน PC เปิด <code class="inline-code">infra/compose.yaml</code> จากหน่วยที่ 2 เพิ่มบริการ <code class="inline-code">gitlab</code> ไว้<strong>ก่อน</strong>บรรทัด <code class="inline-code">networks:</code> ที่อยู่ชิดซ้าย:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">infra/compose.yaml (เพิ่มใต้ services)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>  gitlab:
    image: gitlab/gitlab-ce:19.6.4-ce.0
    restart: unless-stopped
    hostname: gitlab.${TEAM}.vecskill.ovec
    environment:
      GITLAB_OMNIBUS_CONFIG: |
        external_url 'https://gitlab.${TEAM}.vecskill.ovec'
        nginx['listen_port'] = 80
        nginx['listen_https'] = false
        letsencrypt['enable'] = false
        gitlab_rails['gitlab_shell_ssh_port'] = 2222
        gitlab_rails['time_zone'] = 'Asia/Bangkok'
        puma['worker_processes'] = 2
        sidekiq['concurrency'] = 10
        prometheus_monitoring['enable'] = false
    ports:
      - "${LAN_IP}:2222:22"
    shm_size: 256m
    volumes:
      - gitlab_config:/etc/gitlab
      - gitlab_logs:/var/log/gitlab
      - gitlab_data:/var/opt/gitlab</pre>
</div>
                        <p>เพิ่ม 3 บรรทัดท้ายไฟล์ ใต้ <code class="inline-code">caddy_data:</code> และเพิ่มที่อยู่ใหม่ท้าย <code class="inline-code">Caddyfile</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">infra/compose.yaml (ท้ายไฟล์ ใต้ volumes)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>  gitlab_config:
  gitlab_logs:
  gitlab_data:</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">infra/Caddyfile (เพิ่มท้ายไฟล์)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>gitlab.{$TEAM}.vecskill.ovec {
	tls internal
	reverse_proxy gitlab:80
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
docker compose restart caddy
docker compose logs -f gitlab</pre>
</div>
                        <p>ดาวน์โหลดประมาณ 1.4 GB และเริ่มระบบครั้งแรกราว 5–15 นาที ระหว่างรอให้ทำ<strong>แบบฝึก 3 ชุด</strong> กด Ctrl+C เพื่อเลิกดู Log โดย GitLab ยังทำงานต่อ</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="36%">ค่าที่ตั้ง</th><th>เหตุผล</th></tr>
                    <tr><td><code class="inline-code">nginx['listen_https'] = false</code></td><td>Caddy เป็นผู้ดูแล HTTPS แล้ว ภายในจึงใช้ HTTP</td></tr>
                    <tr><td><code class="inline-code">2222:22</code></td><td>พอร์ต 22 เป็นของ SSH ของเครื่อง Git จึงใช้ 2222</td></tr>
                    <tr><td><code class="inline-code">19.6.4-ce.0</code></td><td>ระบุรุ่นชัดเจน ไม่ใช้ <code class="inline-code">latest</code> เพื่อเลือกเวลาอัปเกรดเองและย้อนกลับได้</td></tr>
                    <tr><td><code class="inline-code">prometheus_monitoring</code></td><td>ปิดเพื่อลด RAM จะวางระบบเฝ้าดูแยกในหน่วยที่ 11</td></tr>
                </table>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>502 ทั้งที่สถานะเป็น healthy</strong> — GitLab ยังเริ่มไม่เสร็จ ในการทดสอบขึ้น healthy ตั้งแต่นาทีแรก แต่ใช้ได้จริงหลัง 4 นาที ถ้าเกิน 15 นาทีให้ดู Log</li>
                                <li><strong>Container เริ่มใหม่วนไป</strong> — มักเป็นเพราะ RAM ไม่พอ หรือย่อหน้าใน <code class="inline-code">GITLAB_OMNIBUS_CONFIG</code> ไม่ตรง</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>เข้าใช้ครั้งแรกและปิดประตูที่ไม่ใช้ (30 นาที)</strong>
                        <p>ให้เบราว์เซอร์เชื่อถือ CA ของทีมเฉพาะบัญชี Windows นี้ ตรวจลายนิ้วมือที่หน้าต่างแสดงว่าตรงกับเพื่อนก่อนกด Yes แล้วปิดและเปิดเบราว์เซอร์ใหม่:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>scp mind@10.20.30.11:/opt/infra/team-root.crt .
certutil -user -addstore Root team-root.crt</pre>
</div>
                        <p>เปิด <code class="inline-code">https://gitlab.team1.vecskill.ovec</code> เข้าด้วยผู้ใช้ <code class="inline-code">root</code> รหัสผ่านแรกอยู่ในคำสั่งนี้ ไฟล์จะถูกลบเองเมื่อ Container เริ่มใหม่หลังครบ 24 ชั่วโมง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec gitlab grep 'Password:' /etc/gitlab/initial_root_password</pre>
</div>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>เปลี่ยนรหัสผ่าน root:</strong> รูปโปรไฟล์ → Edit profile → Password แล้วเก็บไว้กับหัวหน้าทีมและครู</li>
                            <li><strong>ปิดการสมัครเอง:</strong> Admin → Settings → General → New user account restrictions → เอาเครื่องหมายออกจาก <strong>Allow new user accounts</strong> → Save changes เพราะค่าเริ่มต้นเปิดให้ใครก็สมัครได้</li>
                            <li><strong>สร้างบัญชีให้ทุกคนและครู:</strong> Admin → Overview → Users → New user จากนั้นกด Edit เพื่อตั้งรหัสชั่วคราว ระบบจะให้เปลี่ยนเมื่อเข้าครั้งแรก</li>
                            <li><strong>เลิกใช้ root:</strong> ให้หัวหน้าทีมเข้าด้วยบัญชีของตนเอง แล้วเปิด 2FA ที่ Edit profile → Account เก็บ Recovery codes ไว้นอกเครื่อง</li>
                        </ol>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>เมนูไม่ตรง</strong> — ใช้ช่องค้นหาในหน้า Admin หรือ Settings พิมพ์คำภาษาอังกฤษจากบทเรียน</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>สร้าง Group, Project และให้ Role (20 นาที)</strong>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li><code class="inline-code">mind</code> สร้าง Group ชื่อ <code class="inline-code">team1</code> แบบ Private</li>
                            <li>Manage → Members → Invite members: สมาชิกอีก 1 คนเป็น <strong>Maintainer</strong> ที่เหลือเป็น <strong>Developer</strong> ครูเป็น <strong>Reporter</strong></li>
                            <li>สร้าง Project ชื่อ <code class="inline-code">devops-project</code> แบบ Private โดย<strong>ไม่เลือก</strong> Initialize repository with a README เพราะจะย้ายงานเดิมมาใส่</li>
                        </ol>
                        <p>แต่ละคนลองเปิดหน้า Settings ของ Project ด้วยบัญชีตนเอง แล้วเทียบว่า Maintainer กับ Developer เห็นต่างกันอย่างไร</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>เพิ่ม SSH Key และย้ายงานเดิมมา (25 นาที)</strong>
                        <p>ทุกคนเพิ่มกุญแจ<strong>สาธารณะ</strong>จากหน่วยที่ 2 ที่ Edit profile → SSH keys → Add new key ก่อนเชื่อมต่อครั้งแรกให้ดูลายนิ้วมือของเซิร์ฟเวอร์ตัวจริง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec gitlab ssh-keygen -lf /etc/gitlab/ssh_host_ed25519_key.pub</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell (ทุกคน)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh -p 2222 -T git@gitlab.team1.vecskill.ovec</pre>
</div>
                        <p>ค่า <code class="inline-code">SHA256:...</code> ที่ถามต้อง<strong>ตรงกัน</strong>จึงพิมพ์ <code class="inline-code">yes</code> แล้วจะได้ <code class="inline-code">Welcome to GitLab, @ชื่อของตน!</code> จากนั้น <code class="inline-code">mind</code> ย้าย Repository เดิมพร้อมประวัติ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell (mind)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git clone ที่อยู่เดิมของทีม devops-project
cd devops-project
git remote rename origin old
git remote add origin ssh://git@gitlab.team1.vecskill.ovec:2222/team1/devops-project.git
git push -u origin main
git push origin --tags</pre>
</div>
                        <p>คัดลอกโฟลเดอร์ <code class="inline-code">infra</code> และ <code class="inline-code">app</code> รุ่นล่าสุดเข้ามา แล้ว Commit และ push อีกครั้ง การ push ย้ายเฉพาะ Git ส่วน <strong>Issue ไม่ได้ย้ายมาด้วย</strong> ให้สร้างใบที่ยังทำไม่เสร็จใหม่ (GitLab มี Export/Import ทั้ง Project แต่รุ่นต้นทางกับปลายทางต้องเข้ากันได้)</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>Permission denied (publickey)</strong> — ยังไม่ได้เพิ่มกุญแจในบัญชีของตน หรือลืม <code class="inline-code">-p 2222</code> จึงไปถึง SSH ของเครื่อง tools</li>
                                <li><strong>src refspec main does not match any</strong> — Branch เดิมชื่ออื่น ดูด้วย <code class="inline-code">git branch</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>ให้ระบบบังคับกติกา (20 นาที)</strong>
                        <p><code class="inline-code">mind</code> ลองก่อนตั้งกฎ: แก้ <code class="inline-code">README.md</code> แล้ว push เข้า <code class="inline-code">main</code> ตรง ๆ จะ<strong>ผ่าน</strong> เพราะค่าเริ่มต้นห้ามเฉพาะ Developer จากนั้นตั้งกฎ:</p>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>Settings → Repository → <strong>Branch rules</strong> → <code class="inline-code">main</code> → View details</li>
                            <li>Allowed to push and merge: <strong>No one</strong></li>
                            <li>Allowed to merge: <strong>Developers + Maintainers</strong> และปิด Allowed to force push</li>
                            <li>Settings → Merge requests → Merge checks: เลือก <strong>All threads must be resolved</strong> แล้ว Save changes</li>
                        </ol>
                        <p><strong>ยังไม่เปิด</strong> Pipelines must succeed เพราะยังไม่มี Pipeline ถ้าเปิดตอนนี้จะรวมงานไม่ได้เลย จะเปิดในหน่วยที่ 5 แล้วให้ <code class="inline-code">mind</code> push ตรงอีกครั้ง คราวนี้ต้องถูกปฏิเสธ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลที่ควรเห็น</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>remote: GitLab: You are not allowed to push code to protected branches on this project.
 ! [remote rejected] main -&gt; main (pre-receive hook declined)</pre>
</div>
                        <p>ยกเลิก Commit ที่ส่งไม่ได้ในเครื่องด้วย <code class="inline-code">git reset --hard origin/main</code> คำสั่งนี้ทิ้งงานที่ยังไม่ได้ส่งทั้งหมด จึงต้องดู <code class="inline-code">git status</code> ก่อนเสมอ</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>ส่งงานจริงหนึ่งรอบเต็ม (40 นาที)</strong>
                        <p>เริ่มจากวางแบบ Merge Request ของทีม ซึ่งต้องส่งผ่าน Merge Request เหมือนกัน <code class="inline-code">boss</code> สร้าง Issue ชื่อ “เพิ่มแบบ Merge Request” แล้ว:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell (boss)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git clone ssh://git@gitlab.team1.vecskill.ovec:2222/team1/devops-project.git
cd devops-project
git switch -c 1-mr-template
mkdir .gitlab/merge_request_templates</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.gitlab/merge_request_templates/Default.md</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>## ทำอะไร และทำไม

Closes #

## ทดสอบอย่างไร


## ถ้ามีปัญหาย้อนกลับอย่างไร


## ก่อนขอให้ตรวจ
- [ ] มีเรื่องเดียว
- [ ] ไม่มีรหัสผ่าน กุญแจ หรือข้อมูลจริง
- [ ] ผู้ตรวจไม่ใช่ผู้เขียน</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell (boss)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git add .gitlab
git commit -m "docs: เพิ่มแบบ Merge Request"
git push -u origin 1-mr-template</pre>
</div>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>เปิดลิงก์ที่ GitLab ตอบกลับมา เขียน <code class="inline-code">Closes #เลข Issue</code> แล้วกด <strong>Create merge request</strong></li>
                            <li>เพื่อนเปิดแท็บ <strong>Changes</strong> ถามอย่างน้อย 1 ข้อที่บรรทัดใดก็ได้ ปุ่ม Merge จะกดไม่ได้จนกว่าจะแก้ข้อทักท้วง</li>
                            <li><code class="inline-code">boss</code> ตอบหรือแก้แล้ว push เพิ่ม จากนั้นกด <strong>Resolve thread</strong></li>
                            <li>เพื่อนกด <strong>Approve</strong> แล้วจึงกด <strong>Merge</strong> พร้อมลบ Branch ต้นทาง ตรวจว่า Issue ปิดเอง</li>
                            <li><strong>ทุกคนทำอีกคนละ 1 รอบ</strong>กับ Issue ของตน และเป็นผู้ตรวจให้คนอื่นอย่างน้อย 1 รอบ</li>
                        </ol>
                        <p>ปิดท้ายด้วยการกันไม่ให้ Developer สร้าง Tag รุ่น: Settings → Repository → Protected tags ใส่ <code class="inline-code">v*</code> และ Allowed to create เป็น Maintainers แล้วให้ <code class="inline-code">mind</code> ปล่อยรุ่นแรก:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell (mind)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>git switch main
git pull
git tag -a v0.1.0 -m "วางกติกาการทำงานของทีม"
git push origin v0.1.0</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>Deploy key แบบอ่านอย่างเดียว (25 นาที)</strong>
                        <p>ให้เครื่อง staging ดึง Project ได้โดยไม่ใช้บัญชีของใคร กุญแจนี้ไม่มี Passphrase เพราะไม่มีคนคอยพิมพ์ จึงต้องจำกัดสิทธิ์ให้แคบที่สุด:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง staging</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh-keygen -t ed25519 -f ~/.ssh/deploy_devops -N "" -C "staging-readonly"
cat ~/.ssh/deploy_devops.pub
nano ~/.ssh/config</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">~/.ssh/config บนเครื่อง staging</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Host gitlab.team1.vecskill.ovec
    User git
    Port 2222
    IdentityFile ~/.ssh/deploy_devops
    IdentitiesOnly yes</pre>
</div>
                        <p>ใน GitLab: Settings → Repository → Deploy keys → <strong>Add new key</strong> ตั้งชื่อ <code class="inline-code">staging-readonly</code> วางกุญแจสาธารณะ ตั้งวันหมดอายุเป็นสิ้นภาคเรียน และ<strong>ไม่เลือก</strong> Grant write permissions to this key แล้วพิสูจน์ว่าอ่านได้แต่เขียนไม่ได้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง staging</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>chmod 600 ~/.ssh/config
git clone ssh://git@gitlab.team1.vecskill.ovec:2222/team1/devops-project.git ~/devops-project
cd ~/devops-project
git switch -c test-write
git push origin test-write</pre>
</div>
                        <p>Clone ต้องสำเร็จ ส่วน push ต้องได้ <code class="inline-code">This deploy key does not have write access to this project.</code></p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>Welcome to GitLab, @mind!</strong> เมื่อทดสอบด้วย <code class="inline-code">ssh -T</code> — เป็นชื่อผู้เพิ่มกุญแจ ไม่ได้แปลว่าเครื่องมีสิทธิ์เท่าคนนั้น</li>
                                <li><strong>The project you were looking for could not be found</strong> — กุญแจยังไม่ได้เพิ่มใน Project นี้ GitLab ไม่บอกว่า Project มีอยู่หรือไม่เพื่อความปลอดภัย</li>
                                <li><strong>ตรวจพบภายหลังว่ากุญแจหลุด</strong> — ลบใน GitLab ได้ทันทีโดยไม่กระทบคนอื่น แล้วสร้างใหม่</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 9</div>
                    <div class="step-detail">
                        <strong>ประยุกต์กับ GitHub (15 นาที)</strong>
                        <p>ใช้หลักเดียวกันกับ Private Repository บน GitHub ของหัวหน้าทีม โดยสร้าง<strong>กุญแจดอกใหม่</strong> เพราะ GitHub ไม่ให้ใช้กุญแจซ้ำข้าม Repository:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง staging</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh-keygen -t ed25519 -f ~/.ssh/deploy_github -N "" -C "staging-github"
cat ~/.ssh/deploy_github.pub
nano ~/.ssh/config</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">~/.ssh/config (เพิ่มท้ายไฟล์)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Host github-devops
    HostName github.com
    User git
    IdentityFile ~/.ssh/deploy_github
    IdentitiesOnly yes</pre>
</div>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>ใน Repository: Settings → Deploy keys → Add deploy key วางกุญแจ และ<strong>ไม่เลือก Allow write access</strong></li>
                            <li>เทียบลายนิ้วมือของ GitHub กับ<a href="https://docs.github.com/en/authentication/keeping-your-account-and-data-secure/githubs-ssh-key-fingerprints" target="_blank" rel="noopener">ค่าที่ประกาศอย่างเป็นทางการ</a>ก่อนตอบ yes</li>
                            <li>ทดสอบอ่านและเขียนเหมือนขั้นที่ 8 โดยใช้ที่อยู่ <code class="inline-code">git@github-devops:ชื่อบัญชี/ชื่อrepo.git</code></li>
                        </ol>
                        <p>ชื่อ <code class="inline-code">github-devops</code> เป็นชื่อเล่นที่ตั้งเอง ทำให้เครื่องเดียวใช้กุญแจคนละดอกกับแต่ละ Repository ได้</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 10</div>
                    <div class="step-detail">
                        <strong>สำรองข้อมูลและเก็บกวาด (10 นาที)</strong>
                        <p>งานทั้งทีมอยู่ใน GitLab แล้ว จึงต้องมีสำเนา<strong>นอกเครื่อง tools</strong> ไฟล์ <code class="inline-code">gitlab-secrets.json</code> ไม่อยู่ใน Backup ต้องเก็บแยกเสมอ ถ้าไม่มีจะถอดรหัส 2FA และตัวแปร CI/CD ไม่ได้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd /opt/infra
docker compose exec gitlab gitlab-backup create
install -d -m 700 ~/gitlab-backup
docker compose cp gitlab:/var/opt/gitlab/backups/. ~/gitlab-backup/
docker compose cp gitlab:/etc/gitlab/gitlab-secrets.json ~/gitlab-backup/
ls -lh ~/gitlab-backup</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>scp -r mind@10.20.30.11:gitlab-backup D:\gitlab-backup</pre>
</div>
                        <p>เปลี่ยน <code class="inline-code">D:</code> เป็นที่เก็บของทีม เช่น USB ของหัวหน้าทีม ไฟล์ชุดนี้เป็นความลับ ห้าม Commit และห้ามทิ้งไว้ใน PC ที่ใช้ร่วมกัน</p>
                        <details style="margin:10px 0;"><summary style="cursor:pointer; font-weight:600;">วิธีกู้คืน (ครูสาธิต หรือทำนอกเวลา)</summary>
                        <p>ใช้ GitLab <strong>รุ่นเดียวกัน</strong>กับตอนสำรอง คำสั่งนี้<strong>เขียนทับข้อมูลปัจจุบันทั้งหมด</strong> เปลี่ยน <code class="inline-code">ชื่อชุด</code> เป็นชื่อไฟล์ส่วนที่อยู่หน้า <code class="inline-code">_gitlab_backup.tar</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker compose exec gitlab gitlab-ctl stop puma
docker compose exec gitlab gitlab-ctl stop sidekiq
docker compose exec gitlab gitlab-backup restore BACKUP=ชื่อชุด
docker compose restart gitlab</pre>
</div>
                        </details>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li>บน PC ที่ใช้ร่วมกัน ให้ Sign out ลบบรรทัดใน <code class="inline-code">hosts</code> และถอน CA ของทีมโดยเปิด <code class="inline-code">certmgr.msc</code> → Trusted Root Certification Authorities → Certificates ลบรายการที่ขึ้นต้นด้วย <strong>Caddy Local Authority</strong></li>
                            <li>ปิดเครื่อง tools แล้วเก็บ Snapshot ชื่อ <code class="inline-code">unit03-gitlab</code></li>
                        </ul>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">หัวหน้าทีมขอสิทธิ์ push เข้า <code class="inline-code">main</code> ตรง ๆ ไว้แก้เรื่องด่วน ควรให้ไหม</summary><p style="margin:8px 0 0;">ไม่ควร วันที่เร่งที่สุดคือวันที่พลาดง่ายที่สุด ให้ใช้ Merge Request เล็ก ๆ ที่มีเพื่อนตรวจเร็ว หรือย้อนกลับไปรุ่นก่อนซึ่งเร็วกว่าการแก้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">Branch หนึ่งทำมา 12 วัน ยังไม่เสร็จ ควรทำอย่างไร</summary><p style="margin:8px 0 0;">แบ่งส่วนที่รวมได้แล้วส่งก่อน ซ่อนส่วนที่ยังไม่เสร็จด้วย Feature flag และดึง main เข้ามาบ่อย ๆ รอบหน้าให้แบ่งงานให้เล็กตั้งแต่ใน Issue</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">เหตุใดไม่ใช้ SSH Key ของหัวหน้าทีมบนเครื่อง Production</summary><p style="margin:8px 0 0;">กุญแจนั้นเข้าได้ทุก Project ที่หัวหน้ามีสิทธิ์ ถ้าเครื่องถูกเจาะจะเสียหายทั้งหมด และเมื่อหัวหน้าลาออกระบบก็หยุดด้วย Deploy key จำกัดไว้ Project เดียวและเพิกถอนแยกได้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">มีคน Commit รหัสผ่านฐานข้อมูล แล้วรีบลบใน Commit ถัดไป ปลอดภัยแล้วหรือยัง</summary><p style="margin:8px 0 0;">ยัง รหัสยังอยู่ในประวัติ ต้องเปลี่ยนรหัสผ่านทันทีก่อนทำอย่างอื่น แล้วจึงตรวจบันทึกการใช้งาน</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมต้องลองกู้คืน ไม่ใช่แค่สำรองไว้</summary><p style="margin:8px 0 0;">Backup ที่ไม่เคยลองกู้อาจเสีย ไม่ครบ หรือขาดกุญแจ การลองทำให้รู้ทั้งว่าใช้ได้จริงและใช้เวลานานเท่าใด (RTO)</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ใน GitLab CE ผู้เขียนรวมงานของตนเองได้ จะป้องกันอย่างไร</summary><p style="margin:8px 0 0;">ใช้ข้อตกลงของทีมร่วมกับการตรวจย้อนหลังว่า Merge Request ทุกใบมีผู้ Approve ที่ไม่ใช่ผู้เขียน ถ้าต้องบังคับด้วยระบบต้องใช้รุ่น Premium ขึ้นไป</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 3: กติกาการทำงานและสิทธิ์ของทีม</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานทีม ส่งเป็นลิงก์ใน GitLab ของทีมก่อนเรียนสัปดาห์ที่ 4:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>GitLab ใช้งานได้ผ่าน HTTPS</strong> ปิดการสมัครเอง และครูเข้าดูได้ด้วย Role Reporter</li>
                    <li><strong>หลักฐานกฎ:</strong> ข้อความที่ <code class="inline-code">main</code> ปฏิเสธการ push ตรง และ Deploy key ปฏิเสธการเขียน</li>
                    <li><strong>Merge Request อย่างน้อยคนละ 1 ใบ</strong> มี Issue, คำถามจากผู้ตรวจ และ Approve จากคนที่ไม่ใช่ผู้เขียน</li>
                    <li><strong><code class="inline-code">docs/access.md</code></strong> ตารางว่าใครหรือเครื่องใดมีสิทธิ์อะไร หมดอายุเมื่อใด และใครเพิกถอนได้ <strong>ห้ามใส่ตัวกุญแจหรือ Token</strong></li>
                    <li><strong>รายบุคคล:</strong> เขียนข้อตกลงการใช้ Branch ที่เสนอให้ทีม 3 ข้อ พร้อมเหตุผล</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 10 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• GitLab ปลอดภัยและพร้อมใช้ มีสำเนา Backup นอกเครื่อง (2 คะแนน)</li>
                    <li>• กฎของ main และ Deploy key ถูกต้อง มีหลักฐานครบ (3 คะแนน)</li>
                    <li>• Merge Request มีคุณภาพ มีการตรวจกันจริง (3 คะแนน)</li>
                    <li>• ตารางสิทธิ์และเหตุผลรายบุคคลสอดคล้องกับหลักให้สิทธิ์เท่าที่จำเป็น (2 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="assets/js/repo-practice.js?v=<?php echo filemtime(__DIR__ . "/assets/js/repo-practice.js"); ?>"></script>
</body>

</html>
