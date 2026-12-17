<?php
$base_dir = "../";
$active_nav = "devops";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 5: Continuous Integration</title>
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
            <h2>หน่วยที่ 5: Continuous Integration</h2>
            <p>สัปดาห์ที่ 5–6 | เวลาเรียน 10 ชั่วโมง (ทฤษฎี 2 ชม. ปฏิบัติ 8 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>CI คือวิธีทำงานของทีม ไม่ใช่ชื่อเครื่องมือ</strong> รวมงานเข้า main บ่อย ตรวจอัตโนมัติทุกครั้ง และซ่อม main ก่อนทำอย่างอื่น</p>
                    <p><strong>Pipeline คือขั้นตอนที่เขียนไว้ใน Git</strong> ใครทำก็ได้ผลเหมือนกัน ตรวจสอบย้อนหลังได้ และย้ายแพลตฟอร์มได้</p>
                    <p><strong>Runner คือเครื่องที่รันโค้ดของคนอื่น</strong> ต้องให้สิทธิ์เท่าที่งานนั้นจำเป็น</p>
                </div>
            </section>

            <div class="link-course-box">
                📦 <strong>ไฟล์ประกอบ</strong>
                <p style="margin: 8px 0 0;"><a href="assets/lab/ci-kit.zip" download>ดาวน์โหลด ci-kit.zip</a> มีแบบไฟล์ตั้งค่า Runner, Jenkins ที่ตั้งค่าด้วยไฟล์ และ Workflow ของ GitHub Actions ต้องทำ<a href="unit04.php">หน่วยที่ 4</a> ให้เสร็จก่อน เพราะใช้ Registry และไฟล์ <code>release.env</code> ต่อ</p>
            </div>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายหลักและแนวปฏิบัติของ CI ได้<br>2. อธิบายส่วนประกอบของ Pipeline และความต่างของ Cache กับ Artifact ได้<br>3. เปรียบเทียบ GitLab CI, Jenkins และ GitHub Actions ได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. ติดตั้ง Runner และแยกสิทธิ์ตามความเสี่ยงของงานได้<br>2. สร้าง Pipeline ที่ทดสอบ สร้าง และส่ง Image ได้<br>3. อ่าน Log หาสาเหตุที่ Pipeline ล้มเหลวได้<br>4. วัดและปรับเวลาของ Pipeline ได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. แก้ main ที่เสียก่อนเริ่มงานใหม่<br>2. ไม่ข้ามหรือปิดการทดสอบเพื่อให้ผ่าน</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 5</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-5-1">เรื่องที่ 5.1: CI คือวิธีทำงาน</a></li>
                    <li><a href="#topic-5-2">เรื่องที่ 5.2: ส่วนประกอบของ Pipeline</a></li>
                    <li><a href="#topic-5-3">เรื่องที่ 5.3: Runner และความปลอดภัย</a></li>
                    <li><a href="#topic-5-4">เรื่องที่ 5.4: ความลับใน Pipeline</a></li>
                    <li><a href="#topic-5-5">เรื่องที่ 5.5: Pipeline ที่เร็วและเชื่อถือได้</a></li>
                    <li><a href="#topic-5-6">เรื่องที่ 5.6: เลือกแพลตฟอร์มอย่างไร</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: จากทำด้วยมือเป็น Pipeline (13 ขั้นตอน)</a></li>
                    <li><a href="#review">คำถามทบทวน</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>หน่วยนี้มี<strong>แบบฝึก 3 ชุด</strong>ในหน้าเว็บ: เหตุการณ์กับงานที่ทำ, เส้นทางที่ช้าที่สุด และเลือก Runner ให้งาน ใช้ได้โดยไม่ต้องเปิดเครื่องแม่ข่าย</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <h4 class="topic-title" id="topic-5-1">เรื่องที่ 5.1: CI คือวิธีทำงาน</h4>
                <p>สมาชิก 4 คนแยกกันทำคนละเดือนแล้วนำมารวมวันสุดท้าย ทุกคนบอกว่าเครื่องตัวเองใช้ได้ แต่รวมแล้วพัง เรียกว่า <strong>Integration hell</strong> ปัญหาไม่ได้มาจากโค้ดยาก แต่มาจากการ<strong>รวมช้า</strong> ยิ่งห่างกันนานยิ่งหาต้นเหตุยาก</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="36%">แนวปฏิบัติ</th><th>เหตุผล</th></tr>
                    <tr><td>รวมเข้า main อย่างน้อยวันละครั้ง</td><td>งานแต่ละก้อนเล็ก ความขัดแย้งน้อย หาสาเหตุง่าย</td></tr>
                    <tr><td>ทุกการรวมถูกตรวจอัตโนมัติ</td><td>ไม่ขึ้นกับความจำหรือความขยันของใคร</td></tr>
                    <tr><td>รู้ผลภายในประมาณ 10 นาที</td><td>ผู้เขียนยังจำได้ว่าแก้อะไร ยังไม่เปลี่ยนไปทำงานอื่น</td></tr>
                    <tr><td>main เสีย = ทั้งทีมหยุดแก้</td><td>ถ้าปล่อยไว้ ข้อผิดพลาดใหม่จะซ่อนอยู่หลังข้อผิดพลาดเก่า</td></tr>
                    <tr><td>ทุกคนเห็นผลเดียวกัน</td><td>คุยกันด้วยหลักฐาน ไม่ใช่ “เครื่องผมใช้ได้”</td></tr>
                </table>
                <p>มี Pipeline แต่รวมงานเดือนละครั้ง <strong>ยังไม่ใช่ CI</strong> ส่วนทีมที่รวมทุกวันและตรวจทุกครั้ง แม้ใช้สคริปต์ธรรมดาก็ใกล้เคียง CI มากกว่า ส่วนคำว่า Continuous Delivery คือพร้อมปล่อยได้ทุกเมื่อ ซึ่งเป็นเรื่องของหน่วยที่ 7</p>
                <h4 class="topic-title" id="topic-5-2">เรื่องที่ 5.2: ส่วนประกอบของ Pipeline</h4>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit05-pipeline.svg" alt="เหตุการณ์เริ่ม Pipeline ที่มี Stage check สามงานทำพร้อมกัน แล้วจึงถึง Stage build ซึ่งส่ง Image เข้า Registry และได้ไฟล์ release.env" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 5.1:</strong> งานใน Stage เดียวกันทำพร้อมกัน Stage ถัดไปเริ่มเมื่อทุกงานผ่าน
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="18%">คำ</th><th>ความหมาย</th></tr>
                    <tr><td><strong>Job</strong></td><td>งานหนึ่งชิ้น รันใน Container ใหม่ทุกครั้ง จึงไม่มีของตกค้างจากรอบก่อน</td></tr>
                    <tr><td><strong>Stage</strong></td><td>กลุ่มของงานที่ทำพร้อมกันได้</td></tr>
                    <tr><td><strong>Service</strong></td><td>Container ประกอบ เช่น ฐานข้อมูลสำหรับทดสอบ หายไปเมื่องานจบ</td></tr>
                    <tr><td><strong>Artifact</strong></td><td><strong>ผลลัพธ์</strong>ที่ต้องเก็บหรือส่งให้งานถัดไป ต้องมีเสมอ เช่น <code class="inline-code">release.env</code></td></tr>
                    <tr><td><strong>Cache</strong></td><td>ของที่ช่วยให้<strong>เร็วขึ้น</strong> ถ้าไม่มีก็ต้องทำงานได้ถูกต้องเหมือนเดิม เช่น แพ็กเกจที่เคยดาวน์โหลด</td></tr>
                    <tr><td><strong>Rules</strong></td><td>เงื่อนไขว่างานนี้ทำเมื่อใด</td></tr>
                </table>
                <p>ลองเปลี่ยนเหตุการณ์และข้อผิดพลาด แล้วทำนายก่อนว่างานใดจะทำงาน:</p>
                <div id="pipeline-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-5-3">เรื่องที่ 5.3: Runner และความปลอดภัย</h4>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit05-runner.svg" alt="Runner ขอรับงานจาก GitLab แล้วสร้าง Container แยกต่องาน โดยแบ่งเป็น Runner test สิทธิ์ปกติ และ Runner build สิทธิ์สูงที่รับเฉพาะ Protected branch" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 5.2:</strong> แยก Runner ตามความเสี่ยงของงาน
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>ใครแก้ <code class="inline-code">.gitlab-ci.yml</code> ใน Branch ของตนได้ ก็<strong>สั่งเครื่อง Runner ได้</strong> Runner จึงเป็นเป้าหมายสำคัญของผู้บุกรุก คำถามหลักคือ “ถ้างานนี้มีเจตนาร้าย จะทำอะไรได้บ้าง”</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="28%">แบบ</th><th width="30%">ข้อดี</th><th>ความเสี่ยง</th></tr>
                    <tr><td>Shell</td><td>รันบนเครื่องโดยตรง</td><td>ของตกค้าง และเห็นทุกอย่างที่ผู้ใช้ของ Runner เห็น</td></tr>
                    <tr><td>Docker <strong>วิชานี้ใช้แบบนี้</strong></td><td>Container ใหม่ทุกงาน</td><td>ปลอดภัยพอสมควร ตราบใดที่ไม่ให้สิทธิ์พิเศษ</td></tr>
                    <tr><td>Docker + ส่ง <code class="inline-code">docker.sock</code> เข้าไป</td><td>สร้าง Image ได้ง่ายและเร็ว</td><td><strong>เท่ากับให้ root ของเครื่อง</strong> งานหนึ่งคุม Container อื่นได้ทั้งหมด</td></tr>
                    <tr><td>Docker-in-Docker (dind)</td><td>มี Docker แยกต่างหากต่องาน</td><td>ต้องเปิด <code class="inline-code">privileged</code> ซึ่งหลุดออกไปถึงเครื่องได้ จึงต้องจำกัดว่าใครใช้</td></tr>
                    <tr><td>VM หรือ Kubernetes</td><td>แยกขาดกว่า ขยายได้</td><td>ดูแลซับซ้อนกว่า</td></tr>
                </table>
                <p>การสร้าง Image โดยไม่ใช้สิทธิ์สูงทำได้ด้วยเครื่องมืออย่าง BuildKit แบบ rootless หรือ Buildah แต่ต้องปรับ Ubuntu เพิ่ม องค์กรใหญ่มักแยก Runner ชนิดนี้ไปไว้คนละเครื่องกับ GitLab ส่วนห้องเรียนมีทรัพยากรจำกัดจึงอยู่เครื่องเดียวกัน <strong>ให้ระบุข้อจำกัดนี้ในเอกสารของทีมด้วย</strong></p>
                <div id="runner-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-5-4">เรื่องที่ 5.4: ความลับใน Pipeline</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="22%">ลำดับที่ควรเลือก</th><th width="44%">วิธี</th><th>ตัวอย่าง</th></tr>
                    <tr><td>1. ไม่ต้องมี</td><td>ใช้สิทธิ์ที่ระบบออกให้เฉพาะงาน เช่น <code class="inline-code">CI_JOB_TOKEN</code> หมดอายุเมื่องานจบ</td><td>ส่ง Image เข้า Registry ของ Project</td></tr>
                    <tr><td>2. ตัวแปรของ Project</td><td>ตั้งเป็น <strong>Masked and hidden</strong> และ <strong>Protected</strong></td><td>กุญแจสำหรับติดตั้ง (หน่วยที่ 7)</td></tr>
                    <tr><td>3. ระบบเก็บความลับ</td><td>ขอใช้เป็นครั้งคราว มีบันทึกการเข้าถึง เช่น OpenBao, Vault</td><td>องค์กรที่มีหลายระบบ</td></tr>
                </table>
                <p><strong>Masked</strong> ซ่อนค่าใน Log แต่ไม่ได้กันคนที่ตั้งใจเอาออก เช่น แปลงเป็น Base64 ก่อนพิมพ์ ส่วน <strong>Protected</strong> ทำให้งานจาก Branch ทั่วไปไม่ได้รับค่านั้นเลย จึงเป็นตัวป้องกันที่แท้จริง</p>
                <h4 class="topic-title" id="topic-5-5">เรื่องที่ 5.5: Pipeline ที่เร็วและเชื่อถือได้</h4>
                <p>เวลาของ Pipeline ถูกกำหนดโดย<strong>เส้นทางที่ช้าที่สุด (Critical path)</strong> ไม่ใช่ผลรวมของทุกงาน ลองปรับแล้วหาว่าอะไรช่วยจริง (เวลาเริ่มต้นวัดจากระบบของบทเรียนนี้ ส่วนเวลาหลังแบ่งงานเป็นค่าสมมติ):</p>
                <div id="time-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <p>ศัตรูอีกตัวคือ <strong>Flaky test</strong> การทดสอบที่บางครั้งผ่านบางครั้งไม่ผ่านทั้งที่โค้ดเดิม ถ้าทีมชินกับการกด Retry จนผ่าน วันหนึ่งจะกดข้ามข้อผิดพลาดจริงไปด้วย ให้แยกออกมาแก้ อย่าปล่อยไว้ สาเหตุที่พบบ่อยคือ รอเวลาแบบเดา ใช้ข้อมูลร่วมกัน และพึ่งบริการภายนอก</p>
                <h4 class="topic-title" id="topic-5-6">เรื่องที่ 5.6: เลือกแพลตฟอร์มอย่างไร</h4>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="16%"></th><th width="28%">GitLab CI</th><th width="28%">Jenkins</th><th>GitHub Actions</th></tr>
                    <tr><td>ไฟล์ขั้นตอน</td><td><code class="inline-code">.gitlab-ci.yml</code></td><td><code class="inline-code">Jenkinsfile</code> (Groovy)</td><td><code class="inline-code">.github/workflows/*.yml</code></td></tr>
                    <tr><td>งาน / กลุ่มงาน</td><td>job / stage</td><td>step / stage</td><td>job / needs</td></tr>
                    <tr><td>เครื่องทำงาน</td><td>Runner</td><td>Agent</td><td>Runner</td></tr>
                    <tr><td>ใช้ของสำเร็จรูป</td><td>include, CI/CD components</td><td>Plugin</td><td>Actions</td></tr>
                    <tr><td>สิทธิ์เฉพาะงาน</td><td><code class="inline-code">CI_JOB_TOKEN</code></td><td>ต้องเก็บ Credentials เอง</td><td><code class="inline-code">GITHUB_TOKEN</code></td></tr>
                    <tr><td>จุดเด่น</td><td>โค้ด งาน Registry อยู่ที่เดียว ติดตั้งเองได้</td><td>ต่อกับระบบเก่าและเครื่องมือเฉพาะทางได้มาก</td><td>ไม่ต้องดูแลเครื่อง ชุมชนใหญ่</td></tr>
                    <tr><td>ภาระ</td><td>ดูแล GitLab ซึ่งใช้ RAM มาก</td><td>ดูแล Plugin และช่องโหว่ของ Plugin</td><td>โค้ดอยู่ภายนอก มีโควตา</td></tr>
                </table>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit05-private.svg" alt="Runner ของ GitHub อยู่บนอินเทอร์เน็ตจึงเข้า IP ภายในไม่ได้ ต้องมี Self-hosted runner ในเครือข่ายของเราออกไปรับงานเอง" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 5.3:</strong> ไม่ต้องเปิดพอร์ตจากภายนอกเข้ามา
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p><strong>หลักที่ช่วยให้ย้ายได้:</strong> ให้ไฟล์ Pipeline เรียกคำสั่งที่รันบนเครื่องตนเองได้อยู่แล้ว เช่น <code class="inline-code">npm ci</code>, <code class="inline-code">npx vitest run</code>, <code class="inline-code">docker build</code> อย่าซ่อนขั้นตอนสำคัญไว้ในปุ่มหรือ Plugin ของระบบใดระบบหนึ่ง ในสัปดาห์ที่ 6 จะเห็นว่างานเดียวกันย้ายไปอีกสองระบบได้โดยคำสั่งแทบไม่เปลี่ยน</p>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน</h3>
                <p>รวม 8 ชั่วโมง แบ่งเป็นสัปดาห์ละ 4 ชั่วโมง ตัวอย่างใช้ค่าของ<strong>ทีมที่ 1</strong> การแก้ไฟล์ใน Project ทุกครั้งให้ทำบน Branch แล้วส่ง Merge Request ตามกติกาของทีม</p>
                <h4 style="margin:28px 0 10px; padding:10px 14px; background:#eff6ff; border-left:4px solid #1d4ed8; color:#1e3a8a;">สัปดาห์ที่ 5 — GitLab CI ทำงานแทนเรา</h4>
                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>เขียนสิ่งที่ทำด้วยมือออกมา (15 นาที)</strong>
                        <p>เปิดคู่มือ <code class="inline-code">docs/release.md</code> จากหน่วยที่ 4 แล้วทำตารางบนกระดาษ: แต่ละขั้นใช้คำสั่งใด ใช้ความลับใด ใช้เวลาเท่าใด และเคยทำพลาดตรงไหน ทำเครื่องหมายขั้นที่คอมพิวเตอร์ทำแทนได้ <strong>อัตโนมัติสิ่งที่ไม่เข้าใจ คือการทำผิดให้เร็วขึ้น</strong></p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>ติดตั้ง Runner สองตัว (50 นาที)</strong>
                        <p>ใน Project: Settings → CI/CD → Runners → <strong>Create project runner</strong> สร้าง 2 ครั้ง แล้วคัดลอก Token ที่ขึ้นต้นด้วย <code class="inline-code">glrt-</code> ของแต่ละตัว:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="28%">Tag และคำอธิบาย</th><th width="20%">Protected</th><th>หน้าที่</th></tr>
                    <tr><td>test</td><td>ไม่เลือก</td><td>ทดสอบโค้ดจากทุก Branch</td></tr>
                    <tr><td>build</td><td><strong>เลือก</strong></td><td>สร้าง Image จาก main เท่านั้น</td></tr>
                </table>
                        <p>เพิ่มบริการใน <code class="inline-code">infra/compose.yaml</code> ก่อนบรรทัด <code class="inline-code">networks:</code> ส่งผ่าน Merge Request แล้วคัดลอกขึ้นเครื่อง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">infra/compose.yaml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>  runner:
    image: gitlab/gitlab-runner:alpine-v19.6.3
    restart: unless-stopped
    extra_hosts:
      - "gitlab.${TEAM}.vecskill.ovec:${LAN_IP}"
    volumes:
      - /var/run/docker.sock:/var/run/docker.sock
      - ./runner:/etc/gitlab-runner
      - ./team-root.crt:/etc/gitlab-runner/certs/gitlab.${TEAM}.vecskill.ovec.crt:ro</pre>
</div>
                        <p>เปิด <code class="inline-code">config.toml.example</code> จาก ci-kit บนเครื่อง tools วาง Token ทั้งสองค่า แก้ชื่อทีมและ IP ไฟล์จริงมีความลับ<strong>ห้ามเก็บใน Git</strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">/opt/infra/runner/config.toml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>concurrent = 2

# ตัวที่ 1: ทดสอบโค้ดจากทุก Branch ไม่มีสิทธิ์พิเศษ
[[runners]]
  name = "test"
  url = "https://gitlab.team1.vecskill.ovec"
  token = "TOKEN_ของ_runner_test"
  executor = "docker"
  environment = ["FF_NETWORK_PER_BUILD=true"]
  [runners.docker]
    image = "node:24-alpine"
    extra_hosts = ["gitlab.team1.vecskill.ovec:10.20.30.11"]
    pull_policy = ["if-not-present"]
    volumes = ["/cache"]

# ตัวที่ 2: สร้าง Image รับเฉพาะงานจาก Branch ที่ป้องกันแล้ว
[[runners]]
  name = "build"
  url = "https://gitlab.team1.vecskill.ovec"
  token = "TOKEN_ของ_runner_build"
  executor = "docker"
  environment = ["FF_NETWORK_PER_BUILD=true"]
  [runners.docker]
    image = "docker:29-cli"
    privileged = true
    allowed_privileged_images = ["docker:none"]
    allowed_privileged_services = ["docker:29-dind"]
    extra_hosts = ["gitlab.team1.vecskill.ovec:10.20.30.11", "registry.team1.vecskill.ovec:10.20.30.11"]
    pull_policy = ["if-not-present"]
    volumes = ["/certs/client", "/etc/docker/certs.d:/etc/docker/certs.d:ro"]</pre>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="32%">ค่า</th><th>เหตุผล</th></tr>
                    <tr><td><code class="inline-code">FF_NETWORK_PER_BUILD</code></td><td>แต่ละงานมีเครือข่ายของตน ฐานข้อมูลทดสอบของสองงานจึงไม่ชนกัน</td></tr>
                    <tr><td><code class="inline-code">extra_hosts</code></td><td>บอก Container ว่าชื่อภายในอยู่ที่ใด เพราะไม่ได้ใช้ DNS ของทีมโดยตรง</td></tr>
                    <tr><td><code class="inline-code">allowed_privileged_*</code></td><td>ให้สิทธิ์สูงเฉพาะบริการ <code class="inline-code">docker:29-dind</code> ตัวงานเองไม่ได้รับ</td></tr>
                    <tr><td><code class="inline-code">/etc/docker/certs.d</code></td><td>ให้ Docker ในงานเชื่อถือ CA ของทีม</td></tr>
                </table>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo mkdir -p /etc/docker/certs.d/registry.team1.vecskill.ovec
sudo cp /opt/infra/team-root.crt /etc/docker/certs.d/registry.team1.vecskill.ovec/ca.crt
echo "10.20.30.11 gitlab.team1.vecskill.ovec registry.team1.vecskill.ovec" | sudo tee -a /etc/hosts
cd /opt/infra
sudo chmod 600 runner/config.toml
docker compose up -d runner
docker compose exec runner gitlab-runner verify</pre>
</div>
                        <p>ต้องเห็น <code class="inline-code">is valid</code> สองบรรทัด และในหน้า Runners มีจุดสีเขียวสองตัว</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>x509: certificate signed by unknown authority</strong> — ชื่อไฟล์ CA ใน <code class="inline-code">certs/</code> ต้องตรงกับชื่อ GitLab ทุกตัวอักษร</li>
                                <li><strong>Failed to load config</strong> — ยังไม่มี <code class="inline-code">runner/config.toml</code> หรือวางผิดโฟลเดอร์</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>Pipeline แรก: ตรวจโค้ด (55 นาที)</strong>
                        <p>สร้าง Branch <code class="inline-code">3-ci</code> แล้วสร้างไฟล์ <code class="inline-code">.gitlab-ci.yml</code> ที่โฟลเดอร์นอกสุด พิมพ์ทีละงานและอธิบายให้เพื่อนฟังว่าแต่ละบรรทัดแทนสิ่งใดที่เคยทำด้วยมือ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.gitlab-ci.yml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>workflow:
  rules:
    - if: $CI_PIPELINE_SOURCE == "merge_request_event"
    - if: $CI_COMMIT_BRANCH == $CI_DEFAULT_BRANCH

stages: [check, build]

default:
  tags: [test]
  interruptible: true

test-api:
  stage: check
  image: node:24-alpine
  services:
    - name: postgres:18-alpine
      alias: db
  variables:
    POSTGRES_USER: score_app
    POSTGRES_PASSWORD: ci-only-password
    POSTGRES_DB: score_db
    DB_HOST: db
    DB_USER: score_app
    DB_PASSWORD: ci-only-password
    DB_NAME: score_db
  script:
    - cd api
    - npm ci --no-audit --no-fund
    - npx vitest run --reporter=default --reporter=junit --outputFile=junit.xml
  artifacts:
    when: always
    reports:
      junit: api/junit.xml

check-web:
  stage: check
  image: node:24-alpine
  script:
    - cd web
    - node --check src/app.js
    - node build.mjs "$CI_COMMIT_SHORT_SHA"

check-deploy:
  stage: check
  image: docker:29-cli
  variables:
    DB_PASSWORD: check-only
    JWT_SECRET: check-only
  script:
    - cd deploy
    - docker compose --env-file .env.example --env-file release.env config --quiet</pre>
</div>
                        <p>Commit, push แล้วเปิด Merge Request ดูผลที่ Build → Pipelines งาน <code class="inline-code">test-api</code> มี PostgreSQL ชั่วคราวของตนเอง และต้องรายงาน 65 การทดสอบในแท็บ <strong>Tests</strong> รหัสผ่านในไฟล์นี้เปิดเผยได้ เพราะใช้กับฐานข้อมูลที่เกิดและหายไปพร้อมงานเท่านั้น</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>This job is stuck</strong> — ไม่มี Runner ที่ Tag ตรงกัน หรือ Runner ไม่ทำงาน</li>
                                <li><strong>required variable DB_PASSWORD is missing</strong> — งาน check-deploy ต้องมีค่าสมมติ เพราะไฟล์ติดตั้งของเราไม่ยอมทำงานถ้าความลับว่าง</li>
                                <li><strong>YAML ผิด</strong> — ตรวจที่ Build → Pipeline editor ก่อน push</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>ทำให้ด่านมีผลจริง (35 นาที)</strong>
                        <p>Pipeline ที่แดงแล้วยังกดรวมได้ก็เป็นแค่ไฟประดับ: Settings → Merge requests → Merge checks เลือก <strong>Pipelines must succeed</strong> แล้ว Save changes</p>
                        <p>ทดสอบด่าน: ใน <code class="inline-code">api/src/lib/grade.js</code> เปลี่ยน <code class="inline-code">score &gt;= 80</code> เป็น <code class="inline-code">score &gt;= 81</code> แล้ว push ผลที่ต้องได้คือ 1 การทดสอบไม่ผ่าน และปุ่ม Merge ใช้ไม่ได้ ให้<strong>อีกคน</strong>หาสาเหตุจากหน้า GitLab เพียงอย่างเดียวโดยไม่บอกใบ้ จับเวลา แล้วแก้กลับ</p>
                        <p>อ่าน Log จาก<strong>ข้อผิดพลาดแรก</strong> ไม่ใช่บรรทัดสุดท้าย เพราะบรรทัดท้าย ๆ มักเป็นผลต่อเนื่อง</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>สร้างและส่ง Image อัตโนมัติ (55 นาที)</strong>
                        <p>เพิ่มงานนี้ต่อท้ายไฟล์ ไม่มี Token ของใครอยู่ในไฟล์ เพราะ GitLab ให้ <code class="inline-code">CI_REGISTRY_PASSWORD</code> ซึ่งหมดอายุเมื่องานจบ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.gitlab-ci.yml (เพิ่มท้ายไฟล์)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>build-images:
  stage: build
  image: docker:29-cli
  tags: [build]
  interruptible: false
  services:
    - docker:29-dind
  variables:
    DOCKER_HOST: tcp://docker:2376
    DOCKER_TLS_CERTDIR: /certs
    DOCKER_TLS_VERIFY: 1
    DOCKER_CERT_PATH: /certs/client
  rules:
    - if: $CI_COMMIT_BRANCH == $CI_DEFAULT_BRANCH
  script:
    - echo "$CI_REGISTRY_PASSWORD" | docker login "$CI_REGISTRY" -u "$CI_REGISTRY_USER" --password-stdin
    - |
      for app in api web; do
        image="$CI_REGISTRY_IMAGE/$app:$CI_COMMIT_SHORT_SHA"
        docker build --build-arg VERSION="$CI_COMMIT_SHORT_SHA" --build-arg REVISION="$CI_COMMIT_SHA" -t "$image" "./$app"
        docker push "$image"
        digest=$(docker inspect --format '{{index .RepoDigests 0}}' "$image" | cut -d@ -f2)
        name=$(echo "$app" | tr a-z A-Z)
        echo "${name}_IMAGE=$image@$digest" &gt;&gt; release.env
      done
    - cat release.env
  artifacts:
    paths: [release.env]
    expire_in: 30 days</pre>
</div>
                        <p>รอบของ Merge Request จะ<strong>ยังไม่มี</strong>งานนี้ เมื่อรวมเข้า main แล้วจึงทำงาน เปิดหน้างาน <code class="inline-code">build-images</code> กด <strong>Download artifacts</strong> จะได้ <code class="inline-code">release.env</code> ซึ่งหน้าตาเหมือนที่เคยคัดลอกเองในหน่วยที่ 4 แต่เลขรุ่นเป็นรหัส Commit จึงรู้ทันทีว่ามาจากโค้ดชุดใด</p>
                        <p>เพิกถอน Token <code class="inline-code">push-image</code> ของทุกคนที่เหลือจากหน่วยที่ 4 ได้แล้ว</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>Cannot connect to the Docker daemon at tcp://docker:2376</strong> — บริการ dind ไม่ได้รับสิทธิ์ ตรวจ <code class="inline-code">privileged</code> และชื่อใน <code class="inline-code">allowed_privileged_services</code></li>
                                <li><strong>งานค้างที่ pending</strong> — ถูกต้องแล้วถ้าไม่ใช่ main เพราะ Runner build รับเฉพาะ Protected branch</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>ติดตั้งผลจาก Pipeline บน Staging (30 นาที)</strong>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>scp release.env mind@10.20.30.12:/opt/app/</pre>
</div>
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
                        <p>เลขรุ่นต้องตรงกับรหัส Commit ล่าสุดบน main แล้วบันทึกลงตาราง: เวลาตั้งแต่กดรวมจนผู้ใช้เห็น <strong>ก่อนและหลัง</strong>มี Pipeline ขั้นติดตั้งยังทำด้วยมือ จะทำอัตโนมัติในหน่วยที่ 7</p>
                    </div>
                </div>

                <h4 style="margin:28px 0 10px; padding:10px 14px; background:#eff6ff; border-left:4px solid #1d4ed8; color:#1e3a8a;">สัปดาห์ที่ 6 — ปรับให้ดีขึ้น แล้วย้ายไปอีกสองระบบ</h4>
                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>วัดก่อนปรับ (45 นาที)</strong>
                        <p>จดเวลาแต่ละงานจาก 3 รอบล่าสุด แล้วหา Critical path จากนั้นเพิ่ม Cache ให้ <code class="inline-code">test-api</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.gitlab-ci.yml (ใน test-api)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>  cache:
    key:
      files: [api/package-lock.json]
    paths: [.npm/]
  script:
    - cd api
    - npm ci --no-audit --no-fund --cache ../.npm --prefer-offline</pre>
</div>
                        <p>และให้ <code class="inline-code">build-images</code> ใช้ชั้นเดิมจาก Image ของรอบก่อน แทน 2 บรรทัด <code class="inline-code">docker build</code> และ <code class="inline-code">docker push</code> เดิม บรรทัด <code class="inline-code">cat</code> เพิ่มก่อน <code class="inline-code">docker login</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.gitlab-ci.yml (ใน build-images)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>    - cat "$CI_SERVER_TLS_CA_FILE" &gt;&gt; /etc/ssl/certs/ca-certificates.crt

        main="$CI_REGISTRY_IMAGE/$app:main"
        docker build --cache-from "$main" --build-arg BUILDKIT_INLINE_CACHE=1 \
          --build-arg VERSION="$CI_COMMIT_SHORT_SHA" --build-arg REVISION="$CI_COMMIT_SHA" \
          -t "$image" -t "$main" "./$app"
        docker push "$image"
        docker push "$main"</pre>
</div>
                        <p>วัดอีก 3 รอบแล้วสรุปตามจริง ในการทดสอบของบทเรียนนี้ <code class="inline-code">test-api</code> เปลี่ยนจาก 26–30 เป็น 25–33 วินาที คือ<strong>แทบไม่ต่าง</strong> ส่วน <code class="inline-code">build-images</code> เปลี่ยนจาก 43–47 เป็นประมาณ 32–40 วินาที ถ้าการปรับใดไม่ช่วยให้เอาออก เพราะทุกบรรทัดที่เพิ่มคือสิ่งที่ต้องดูแล</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>failed to configure registry cache importer ... x509</strong> — ไม่มีบรรทัด <code class="inline-code">cat</code> ที่เพิ่ม CA ให้คำสั่ง docker งานยังผ่านแต่ไม่ได้ใช้ Cache</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>ลดการพึ่ง Docker Hub (35 นาที)</strong>
                        <p>ทุกงานดึง Image จากภายนอก ถ้าโควตาเต็มหรืออินเทอร์เน็ตล่ม ทั้งทีมหยุด ให้ GitLab เป็นตัวกลางเก็บสำเนาด้วย Dependency Proxy เริ่มจากให้ Docker ของเครื่อง tools เชื่อถือชื่อ GitLab <strong>ที่มีพอร์ตต่อท้าย</strong>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>sudo mkdir -p "/etc/docker/certs.d/gitlab.team1.vecskill.ovec:443"
sudo cp /opt/infra/team-root.crt "/etc/docker/certs.d/gitlab.team1.vecskill.ovec:443/ca.crt"</pre>
</div>
                        <p>เพิ่มตัวแปรใต้ <code class="inline-code">workflow</code> แล้วเปลี่ยนชื่อ Image ของ<strong>ทุกงาน</strong>ให้ขึ้นต้นด้วย <code class="inline-code">${HUB}/</code> ยกเว้นบริการ <code class="inline-code">docker:29-dind</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.gitlab-ci.yml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>variables:
  HUB: ${CI_DEPENDENCY_PROXY_GROUP_IMAGE_PREFIX}

# ตัวอย่างในแต่ละงาน
  image: ${HUB}/node:24-alpine

# ใน build-images เพิ่มหลัง docker login เดิม
    - echo "$CI_DEPENDENCY_PROXY_PASSWORD" | docker login "$CI_DEPENDENCY_PROXY_SERVER" -u "$CI_DEPENDENCY_PROXY_USER" --password-stdin
# และเพิ่มใน docker build
          --build-arg HUB="$HUB/"</pre>
</div>
                        <p>แก้ Dockerfile ทั้งสองไฟล์ให้รับที่อยู่ได้ บนเครื่องตนเองไม่ต้องส่งค่าอะไรก็ใช้ Docker Hub เหมือนเดิม:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">api/Dockerfile และ web/Dockerfile</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ARG HUB=
FROM ${HUB}node:24-alpine

# บรรทัดที่สองของ web
FROM ${HUB}caddy:2.11-alpine</pre>
</div>
                        <p>เมื่อผ่านแล้ว เปิด Deploy → Dependency Proxy ของ <strong>Group</strong> จะเห็นรายการที่เก็บไว้</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>failed to resolve reference ...:443/team1/dependency_proxy</strong> — ชื่อโฟลเดอร์ CA ไม่มี <code class="inline-code">:443</code> หรือเครื่อง tools หาชื่อ GitLab ไม่พบ ตรวจ <code class="inline-code">/etc/hosts</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 9</div>
                    <div class="step-detail">
                        <strong>พิสูจน์ว่าด่านความปลอดภัยใช้ได้ (25 นาที)</strong>
                        <p>ทำบน Branch ทดลองที่ไม่รวมเข้า main แล้วลบทิ้งหลังจบ โดยเปลี่ยน <code class="inline-code">.gitlab-ci.yml</code> ของ Branch นั้นเป็น:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.gitlab-ci.yml (Branch ทดลอง)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>try-build:
  tags: [build]
  script:
    - echo "ถ้าเห็นข้อความนี้แปลว่าด่านไม่ทำงาน"

look:
  tags: [test]
  script:
    - echo "$CI_JOB_TOKEN"
    - grep CapEff /proc/self/status</pre>
</div>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><code class="inline-code">try-build</code> ต้องค้างที่ <strong>pending</strong> เพราะ Branch นี้ไม่ได้ป้องกัน ให้กด Cancel</li>
                            <li><code class="inline-code">look</code> ต้องแสดง <code class="inline-code">[MASKED]</code> แทน Token</li>
                            <li>ค่า <code class="inline-code">CapEff</code> ต้องเป็น <code class="inline-code">00000000a80425fb</code> คือสิทธิ์ปกติของ Docker ไม่ใช่ค่าที่เป็น f เกือบทั้งหมด</li>
                        </ul>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 10</div>
                    <div class="step-detail">
                        <strong>ติดตั้ง Jenkins จากไฟล์ (45 นาที)</strong>
                        <p>องค์กรจำนวนมากยังใช้ Jenkins เราจะตั้งค่าด้วยไฟล์ทั้งหมด (Configuration as Code) ไม่คลิกตั้งค่าทีละหน้า คัดลอกโฟลเดอร์ <code class="inline-code">jenkins</code> จาก ci-kit ไปที่ <code class="inline-code">/opt/jenkins</code> แล้วเปิดอ่าน:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="34%">ไฟล์</th><th>หน้าที่</th></tr>
                    <tr><td><code class="inline-code">Dockerfile</code>, <code class="inline-code">plugins.txt</code></td><td>รุ่นของ Jenkins LTS และ Plugin เท่าที่จำเป็น</td></tr>
                    <tr><td><code class="inline-code">casc.yaml</code></td><td>ผู้ใช้ สิทธิ์ ความลับ และรายการงาน</td></tr>
                    <tr><td><code class="inline-code">compose.yaml</code></td><td>Jenkins กับ Docker แยกต่างหาก เปิดพอร์ตเฉพาะ <code class="inline-code">127.0.0.1</code></td></tr>
                </table>
                        <p>สร้าง Deploy token ใหม่ชื่อ <code class="inline-code">jenkins-read</code> มีเฉพาะ <code class="inline-code">read_repository</code> แล้วกรอก <code class="inline-code">.env</code>:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd /opt/jenkins
cp .env.example .env
sed -i "s/^ADMIN_PASSWORD=.*/ADMIN_PASSWORD=$(openssl rand -hex 12)/" .env
nano .env
chmod 600 .env
docker compose up -d --build
docker compose logs -f jenkins</pre>
</div>
                        <p>รอข้อความ <code class="inline-code">Jenkins is fully up and running</code> แล้วเปิดผ่าน SSH Tunnel ที่ <code class="inline-code">http://localhost:8081</code> ดูรหัสผ่านจาก <code class="inline-code">.env</code> บนเครื่องนั้น:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>ssh -L 8081:127.0.0.1:8081 mind@10.20.30.11</pre>
</div>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>RAM ไม่พอ</strong> — GitLab ใช้ประมาณ 4 GB และ Jenkins กับ Docker ของมันอีกเกือบ 1 GB ถ้าเครื่องช้าให้หยุด Jenkins ด้วย <code class="inline-code">docker compose stop</code> เมื่อไม่ใช้</li>
                                <li><strong>SSL certificate problem</strong> — ตรวจว่ามี <code class="inline-code">/opt/infra/team-root.crt</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 11</div>
                    <div class="step-detail">
                        <strong>งานเดียวกันใน Jenkinsfile (40 นาที)</strong>
                        <p>วาง <code class="inline-code">Jenkinsfile</code> จาก ci-kit ที่โฟลเดอร์นอกสุดของ Project แล้วรวมผ่าน Merge Request Jenkins ตรวจ main ทุก 2 นาทีแล้วเริ่มเอง รอบที่เริ่มก่อนรวมจะแดงเพราะยังไม่มีไฟล์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Jenkinsfile</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>pipeline {
  agent any
  options {
    timestamps()
    timeout(time: 20, unit: 'MINUTES')
    disableConcurrentBuilds()
  }
  environment {
    SHORT_SHA = "${env.GIT_COMMIT.take(8)}"
  }
  stages {
    stage('check') {
      parallel {
        stage('test-api') {
          steps {
            script {
              docker.image('postgres:18-alpine').withRun('-e POSTGRES_USER=score_app -e POSTGRES_PASSWORD=ci-only-password -e POSTGRES_DB=score_db') { db -&gt;
                docker.image('node:24-alpine').inside("--link ${db.id}:db -e DB_HOST=db -e DB_USER=score_app -e DB_PASSWORD=ci-only-password -e DB_NAME=score_db -e npm_config_cache=/tmp/npm") {
                  dir('api') {
                    sh 'npm ci --no-audit --no-fund'
                    sh 'npx vitest run --reporter=default --reporter=junit --outputFile=junit.xml'
                  }
                }
              }
            }
          }
          post { always { junit 'api/junit.xml' } }
        }
        stage('check-web') {
          steps {
            script {
              docker.image('node:24-alpine').inside {
                dir('web') { sh 'node --check src/app.js &amp;&amp; node build.mjs "$SHORT_SHA"' }
              }
            }
          }
        }
      }
    }
    stage('build') {
      steps {
        sh '''
          for app in api web; do
            docker build --build-arg VERSION="$SHORT_SHA" --build-arg REVISION="$GIT_COMMIT" -t "score-$app:$SHORT_SHA" "./$app"
          done
          docker image ls
        '''
      }
    }
  }
}</pre>
</div>
                        <p>จับคู่แต่ละส่วนกับ <code class="inline-code">.gitlab-ci.yml</code> แล้วตอบว่า คำสั่งใด<strong>เหมือนเดิมทุกตัวอักษร</strong> สิ่งใดที่ GitLab ให้มาแล้วแต่ Jenkins ต้องเขียนเอง และใครดูแลความลับให้ ในการทดสอบรอบแรกใช้ 91 วินาทีและผ่าน 65 การทดสอบเท่ากัน</p>
                        <p><strong>ระวัง:</strong> อย่าให้สองระบบส่ง Image ชื่อเดียวกัน ตัวอย่างนี้จึงสร้างแต่ไม่ส่ง</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 12</div>
                    <div class="step-detail">
                        <strong>งานเดียวกันใน GitHub Actions (30 นาที)</strong>
                        <p>อ่านไฟล์ <code class="inline-code">.github/workflows/ci.yml</code> ใน ci-kit ถ้ามีบัญชี GitHub ให้สร้าง Repository <strong>แบบ Private</strong> ของตนเองแล้ว push ชุดระบบพร้อมไฟล์นี้ ตรวจก่อนว่าไม่มี <code class="inline-code">.env</code> หรือ CA ของทีมติดไป</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="34%">ส่วนที่ควรสังเกต</th><th>เหตุผล</th></tr>
                    <tr><td><code class="inline-code">permissions:</code></td><td>ตั้งต้นให้อ่านอย่างเดียว เพิ่ม <code class="inline-code">packages: write</code> เฉพาะงานที่ส่ง Image</td></tr>
                    <tr><td><code class="inline-code">uses: actions/checkout@v7</code></td><td>โค้ดของผู้อื่น เลขรุ่นแบบนี้ย้ายได้เหมือน Tag ของ Image งานสำคัญควรอ้างด้วยรหัส Commit เต็ม</td></tr>
                    <tr><td><code class="inline-code">concurrency</code></td><td>push ใหม่ยกเลิกรอบเก่าของ Pull Request เดียวกัน</td></tr>
                    <tr><td><code class="inline-code">strategy: matrix</code></td><td>งานเดียวทำหลายค่าพร้อมกัน ในที่นี้คือ api และ web</td></tr>
                </table>
                        <p>ถ้าไม่มีบัญชี ให้ใช้ไฟล์นี้เปรียบเทียบกับสองระบบแรกได้เลย GitHub ติดตั้งลง IP ภายในของเราไม่ได้ จนกว่าจะมี Self-hosted runner ซึ่งจะทำในหน่วยที่ 7</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 13</div>
                    <div class="step-detail">
                        <strong>สรุปการตัดสินใจและเก็บกวาด (20 นาที)</strong>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li>เขียน <code class="inline-code">docs/adr-ci.md</code> ไม่เกินหนึ่งหน้า: บริบท, ทางเลือกสามระบบ, สิ่งที่เลือก และ<strong>ข้อเสียที่ยอมรับ</strong></li>
                            <li>หยุด Jenkins ด้วย <code class="inline-code">docker compose stop</code> เก็บ Volume ไว้</li>
                            <li>ตรวจพื้นที่บน tools ด้วย <code class="inline-code">df -h /</code> และ <code class="inline-code">docker system df</code> แล้วลบ Image ที่ไม่ได้ใช้ด้วย <code class="inline-code">docker image prune</code></li>
                            <li>ลบ Branch ทดลอง และตรวจว่า main เป็นสีเขียวก่อนกลับ</li>
                        </ul>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทีมมี Pipeline สวยงาม แต่แต่ละคนรวมงานเดือนละครั้ง ทำ CI แล้วหรือยัง</summary><p style="margin:8px 0 0;">ยัง หัวใจของ CI คือรวมบ่อย การตรวจอัตโนมัติช่วยให้รวมบ่อยได้อย่างมั่นใจ แต่แทนกันไม่ได้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ไฟล์ <code class="inline-code">release.env</code> ควรเก็บเป็น Cache หรือ Artifact</summary><p style="margin:8px 0 0;">Artifact เพราะเป็นผลลัพธ์ที่ต้องมีและต้องถูกต้อง ส่วน Cache หายได้ทุกเมื่อโดยงานต้องยังถูกเหมือนเดิม</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไม Runner build จึงตั้งเป็น Protected</summary><p style="margin:8px 0 0;">งานนี้ใช้สิทธิ์สูงบนเครื่อง ถ้ารับทุก Branch ใครก็แก้ไฟล์ Pipeline ใน Branch ของตนแล้วใช้สิทธิ์นั้นได้โดยไม่มีใครตรวจ</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ตั้งตัวแปรเป็น Masked แล้วปลอดภัยพอไหม</summary><p style="margin:8px 0 0;">ไม่พอ Masked กันการแสดงโดยไม่ตั้งใจ แต่คนที่แก้งานได้แปลงรูปแบบแล้วพิมพ์ออกมาได้ ต้องใช้ Protected และจำกัดสิทธิ์ของกุญแจด้วย</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">เพิ่ม Runner จาก 2 เป็น 10 ช่อง แต่ Pipeline เดียวไม่เร็วขึ้น เพราะอะไร</summary><p style="margin:8px 0 0;">เวลาขึ้นกับเส้นทางที่ช้าที่สุด ช่องเพิ่มช่วยเมื่อมีงานรอคิวหลายงาน ต้องแบ่งหรือลดงานที่ช้าที่สุดจึงจะเร็วขึ้น</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">การทดสอบข้อหนึ่งแดงบ้างเขียวบ้าง เพื่อนเสนอให้ตั้ง Retry 3 ครั้ง คิดอย่างไร</summary><p style="margin:8px 0 0;">ซ่อนปัญหาและทำให้ทีมเลิกเชื่อผล ควรแยกออกมาหาสาเหตุ เช่น ใช้ข้อมูลร่วมกันหรือรอเวลาแบบเดา ระหว่างนั้นบันทึกเป็นงานค้างที่มีผู้รับผิดชอบ</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">GitHub Actions สร้าง Image ได้ แต่ส่งขึ้น VM <code class="inline-code">10.20.30.12</code> ไม่ได้ เพราะอะไร</summary><p style="margin:8px 0 0;">Runner ของ GitHub อยู่บนอินเทอร์เน็ต ไม่มีเส้นทางถึง IP ภายใน ต้องมี Self-hosted runner ในเครือข่ายออกไปรับงาน โดยไม่ต้องเปิดพอร์ตเข้ามา</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 5: Pipeline ที่ทีมเชื่อถือได้</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานทีม ส่งเป็นลิงก์ใน GitLab ของทีมก่อนเรียนสัปดาห์ที่ 7:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>Merge Request 1 รายการ</strong>ที่ Pipeline แดงแล้วแก้จนเขียว พร้อมคำอธิบายสาเหตุจาก Log</li>
                    <li><strong>main ที่เขียว</strong> มี Image และ <code class="inline-code">release.env</code> จากรหัส Commit เดียวกัน และรันอยู่บน Staging</li>
                    <li><strong>ตารางเวลา</strong>ก่อนและหลังปรับ อย่างน้อยอย่างละ 3 รอบ พร้อมสรุปว่าการปรับใดคุ้ม</li>
                    <li><strong>หลักฐานด่านความปลอดภัย</strong> จากขั้นที่ 9 และ <code class="inline-code">docs/adr-ci.md</code></li>
                    <li><strong>รายบุคคล:</strong> เลือก 1 งานใน <code class="inline-code">.gitlab-ci.yml</code> อธิบายว่าถ้าย้ายไป Jenkins หรือ GitHub Actions อะไรเปลี่ยนและอะไรไม่เปลี่ยน</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 10 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• Pipeline ครบ ทดสอบ สร้าง ส่ง และด่านมีผลจริง (3 คะแนน)</li>
                    <li>• สิทธิ์ Runner และความลับถูกต้อง มีหลักฐาน (2 คะแนน)</li>
                    <li>• หาสาเหตุจาก Log ได้ และวัดผลก่อนหลังตามจริง (2 คะแนน)</li>
                    <li>• เหตุผลการเลือกแพลตฟอร์มชัดเจน บอกข้อเสีย (1 คะแนน)</li>
                    <li>• คำอธิบายรายบุคคลถูกต้อง (2 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="assets/js/ci-practice.js?v=<?php echo filemtime(__DIR__ . "/assets/js/ci-practice.js"); ?>"></script>
</body>

</html>
