<?php
$base_dir = "../";
$active_nav = "devops";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 12: AI, Platform Engineering และนำเสนอโครงงาน</title>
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
            <h2>หน่วยที่ 12: AI, Platform Engineering และนำเสนอโครงงาน</h2>
            <p>สัปดาห์ที่ 15 | เวลาเรียน 5 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>AI เป็นตัวขยาย</strong> ทีมที่มีด่านตรวจ ทดสอบ และย้อนกลับได้ จะได้ประโยชน์ ทีมที่ไม่มีจะพังเร็วขึ้น</p>
                    <p><strong>งานที่ AI ช่วยต้องผ่านด่านเดียวกับงานของคน</strong> และคนที่ส่งงานรับผิดชอบทุกบรรทัด</p>
                    <p><strong>แพลตฟอร์มคือผลิตภัณฑ์สำหรับทีมพัฒนา</strong> ทำทางที่ถูกต้องให้เป็นทางที่ง่ายที่สุด แล้ววัดผลจากข้อมูลจริง</p>
                </div>
            </section>

            <div class="link-course-box">
                📦 <strong>ต่อจากหน่วยที่ 1–11</strong>
                <p style="margin: 8px 0 0;">หน่วยสุดท้ายนี้นำระบบที่ทีมสร้างทั้งเทอมมาวัดผลเทียบกับค่าเริ่มต้นใน<a href="unit01.php">หน่วยที่ 1</a> ย้ายด่านตรวจความลับจาก<a href="unit09.php">หน่วยที่ 9</a> ไปเป็นชิ้นส่วนกลาง และเตรียมนำเสนอในสัปดาห์ที่ 16 ไฟล์ใหม่อยู่ใน <a href="assets/lab/platform-kit.zip" download>platform-kit.zip</a></p>
            </div>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายบทบาทของ AI ในงาน DevOps ในฐานะตัวขยายได้<br>2. บอกความเสี่ยงของการใช้ AI กับงานระบบและวิธีควบคุมได้<br>3. อธิบายภาระทางความคิดและรูปแบบทีมทั้ง 4 แบบได้<br>4. อธิบาย Platform Engineering และ Golden path ได้<br>5. ตีความตัวชี้วัด DORA ก่อนและหลังปรับปรุงได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. ดึงประวัติการติดตั้งจาก GitLab มาคำนวณตัวชี้วัด DORA ได้<br>2. ตรวจคำตอบของ AI ทีละข้อด้วยข้อมูลจริงได้<br>3. สร้างและเรียกใช้ CI/CD component แบบตรึงเลขรุ่นได้<br>4. สาธิตการย้อนรุ่นและนำเสนอระบบด้วยหลักฐานได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. ใช้ AI โดยไม่ส่งความลับหรือข้อมูลของผู้ใช้ และรับผิดชอบผลงานเอง<br>2. รายงานตัวเลขตามจริง แม้ผลไม่สวย</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 12</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-12-1">เรื่องที่ 12.1: AI เป็นตัวขยาย</a></li>
                    <li><a href="#topic-12-2">เรื่องที่ 12.2: ใช้ AI กับงานระบบอย่างปลอดภัย</a></li>
                    <li><a href="#topic-12-3">เรื่องที่ 12.3: ภาระทางความคิดและรูปแบบทีม</a></li>
                    <li><a href="#topic-12-4">เรื่องที่ 12.4: Platform Engineering และ Golden path</a></li>
                    <li><a href="#topic-12-5">เรื่องที่ 12.5: วัดว่าดีขึ้นจริง</a></li>
                    <li><a href="#topic-12-6">เรื่องที่ 12.6: สิ่งที่เปลี่ยนและสิ่งที่ไม่เปลี่ยน</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: วัดผลและเตรียมนำเสนอ (7 ขั้นตอน)</a></li>
                    <li><a href="#review">คำถามทบทวน</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>หน่วยนี้มี<strong>แบบฝึก 3 ชุด</strong>ในหน้าเว็บ: ควรให้ AI ทำไหม, ทีมแบบใด และอ่านผลก่อนกับหลัง ส่วนขั้นตอนที่ 2 มี<strong>เครื่องคำนวณ DORA</strong> ชุดเดียวกับหน่วยที่ 1 ให้วางผลของทีม</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <h4 class="topic-title" id="topic-12-1">เรื่องที่ 12.1: AI เป็นตัวขยาย</h4>
                <p>รายงานของ <strong>DORA ปี 2025</strong> ซึ่งสำรวจคนทำงานซอฟต์แวร์เกือบ 5,000 คน พบว่าราว 90% ใช้ AI ในงานแล้ว และสรุปบทบาทของ AI ไว้ว่าเป็น<strong>ตัวขยาย (Amplifier)</strong>: ทีมที่ระบบแยกส่วนกันดี ได้ผลตอบกลับเร็ว และมีวินัยในการตรวจงาน จะส่งของได้เร็วขึ้น ส่วนทีมที่ระบบผูกกันแน่นและขั้นตอนช้า แทบไม่ได้ประโยชน์ หรือพังบ่อยขึ้นเพราะของที่ยังไม่ได้ตรวจไหลเข้าระบบเร็วขึ้น</p>
                <p>ข้อนี้ตรงกับสิ่งที่เห็นในหน่วยที่ 1: ถ้าคอขวดคือการรออนุมัติหรือรอคนติดตั้ง การเขียนโค้ดเร็วขึ้นสองเท่าแทบไม่ลด Lead time เลย สิ่งที่ทีมสร้างมาทั้งเทอม ทั้งงานชิ้นเล็ก, การทดสอบอัตโนมัติ, ด่านความปลอดภัย, การย้อนรุ่น และระบบเฝ้าดู จึงเป็น<strong>สิ่งที่ทำให้ใช้ AI ได้อย่างปลอดภัย</strong> ไม่ใช่สิ่งที่ AI มาแทน</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="20%">ระดับการใช้</th><th width="45%">ตัวอย่างในวิชานี้</th><th>เงื่อนไข</th></tr>
                    <tr><td>อ่านและอธิบาย</td><td>อธิบาย Log ของงาน CI ที่ล้ม, อธิบายไฟล์ตั้งค่าที่ไม่คุ้น</td><td>ข้อความที่ส่งไปต้องไม่มีความลับและข้อมูลผู้ใช้</td></tr>
                    <tr><td>ร่างงาน</td><td>ร่าง Job ใหม่ใน Pipeline, Ansible task, Runbook, ร่าง Postmortem จากบันทึก</td><td>ผ่าน Merge Request และด่านเดิมทุกด่าน</td></tr>
                    <tr><td>เสนอสมมติฐาน</td><td>ระหว่างเหตุ ช่วยเสนอสาเหตุที่เป็นไปได้จาก Log และ Trace</td><td>เป็นเพียงสมมติฐาน ต้องพิสูจน์จากข้อมูลจริงก่อนลงมือ</td></tr>
                    <tr><td>ลงมือเอง (Agent)</td><td>สั่งคำสั่ง แก้ไฟล์ และเปิด Merge Request เอง</td><td>สิทธิ์น้อยที่สุด ไม่มีกุญแจ Production และไม่ Merge เอง</td></tr>
                </table>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://dora.dev/dora-report-2025/" target="_blank" rel="noopener">รายงาน DORA 2025: State of AI-assisted Software Development</a> (ภาษาอังกฤษ)</p>
                <h4 class="topic-title" id="topic-12-2">เรื่องที่ 12.2: ใช้ AI กับงานระบบอย่างปลอดภัย</h4>
                <p>โครงการ OWASP จัดอันดับความเสี่ยงของระบบที่ใช้โมเดลภาษา (LLM) ปี 2025 ให้ <strong>Prompt injection</strong> เป็นอันดับ 1 และ<strong>การเปิดเผยข้อมูลอ่อนไหว</strong>เป็นอันดับ 2 สำหรับงาน DevOps ความเสี่ยงที่พบบ่อยมี 4 เรื่อง:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="18%">ความเสี่ยง</th><th width="41%">ตัวอย่าง</th><th>วิธีควบคุม</th></tr>
                    <tr><td>ข้อมูลรั่ว</td><td>วาง .env.prod หรือ Log ที่มีชื่อและคะแนนนักศึกษาลงในแชต ข้อมูลออกนอกองค์กรไปแล้ว ดึงคืนไม่ได้</td><td>ตัดความลับและข้อมูลผู้ใช้ก่อนส่งเสมอ ใช้เฉพาะเครื่องมือที่องค์กรอนุญาต ถ้าความลับหลุดไปแล้ว ให้เปลี่ยนใหม่ทันทีแบบหน่วยที่ 9</td></tr>
                    <tr><td>คำตอบที่ฟังดูถูกแต่ผิด</td><td>อ้างชื่อ Metric ตัวเลือก หรือแพ็กเกจที่ไม่มีอยู่จริง งานวิจัยใน USENIX Security 2025 ทดสอบ 16 โมเดล พบชื่อแพ็กเกจที่ไม่มีอยู่จริงราว 1 ใน 5 ของที่แนะนำ</td><td>ตรวจทุกข้อกับระบบจริงก่อนใช้ ตรวจว่าแพ็กเกจมีอยู่จริงและมาจากผู้ดูแลที่เชื่อถือได้ ด่านสแกนของหน่วยที่ 9 ยังทำงานตามปกติ</td></tr>
                    <tr><td>Prompt injection</td><td>ข้อความใน Issue, Log หรือหน้าเว็บที่ Agent อ่าน แอบสั่งให้ทำสิ่งอื่น เช่น ส่งตัวแปรของ CI ออกไปข้างนอก</td><td>ถือว่าทุกอย่างที่ Agent อ่านเป็นข้อมูล ไม่ใช่คำสั่ง จำกัดสิ่งที่ Agent ทำได้ แทนการหวังว่ามันจะไม่ถูกหลอก</td></tr>
                    <tr><td>สิทธิ์มากเกินไป (Excessive agency)</td><td>ให้ Agent ถือกุญแจ SSH ของ Production เพื่อแก้เหตุเองตอนกลางคืน</td><td>หลักสิทธิ์น้อยที่สุดแบบเดียวกับผู้ใช้ deploy ในหน่วยที่ 7 คนเป็นผู้ตัดสินใจขั้นสุดท้าย</td></tr>
                </table>
                <p>ชื่อแพ็กเกจที่ AI แต่งขึ้นอันตรายกว่าที่คิด เพราะโมเดลมักแต่งชื่อเดิมซ้ำ ผู้ไม่หวังดีจึงจดชื่อนั้นไว้ล่วงหน้าแล้วใส่โค้ดอันตราย การโจมตีนี้เรียกว่า <strong>Slopsquatting</strong> ก่อนติดตั้งแพ็กเกจที่ไม่คุ้น ให้ดูว่ามีอยู่จริง ใครดูแล มีคนใช้มากน้อยเท่าไร และตรึงเลขรุ่นไว้เหมือนทุกหน่วยที่ผ่านมา</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit12-ai-guard.svg" alt="งานที่คนกับ AI ร่าง ส่งเป็น Merge Request ผ่านด่านทดสอบ คุณภาพ ความลับ สแกน และลายมือชื่อ แล้วคนตรวจก่อนขึ้น Staging และ Production ด้านล่างแยกสิ่งที่ AI ไม่ได้รับ คือกุญแจ Production, Vault และสิทธิ์ Merge กับสิ่งที่ส่งให้ได้ คือ Log และไฟล์ที่ตัดความลับแล้ว" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 12.1:</strong> AI ทำงานภายในด่านเดียวกับคน
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>หลักที่ใช้ได้กับทุกเครื่องมือ: <strong>คนที่ส่ง Merge Request รับผิดชอบทุกบรรทัด</strong> ไม่ว่าใครหรืออะไรเขียน ผู้ตรวจต้องเข้าใจสิ่งที่อนุมัติ และทีมเขียนกติกาไว้เป็นเอกสาร (<code class="inline-code">docs/ai-policy.md</code> ในขั้นตอนที่ 3) เพื่อให้ทุกคนใช้มาตรฐานเดียวกัน</p>
                <div id="ai-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://genai.owasp.org/resource/owasp-top-10-for-llm-applications-2025/" target="_blank" rel="noopener">OWASP Top 10 for LLM Applications 2025</a> (ภาษาอังกฤษ)</p>
                <h4 class="topic-title" id="topic-12-3">เรื่องที่ 12.3: ภาระทางความคิดและรูปแบบทีม</h4>
                <p>ตลอดเทอมทีมต้องเข้าใจ GitLab, Runner, Docker, Ansible, OpenTofu, Kubernetes, Trivy, cosign, Prometheus และ Grafana พร้อมกับดูแลระบบของผู้ใช้ เรื่องที่ต้องจำพร้อมกันมากเกินไปเรียกว่า<strong>ภาระทางความคิด (Cognitive load)</strong> เมื่อเกินพอดี ทีมจะช้าลงและพลาดมากขึ้น แม้แต่ละคนจะเก่ง</p>
                <p>หนังสือ <em>Team Topologies</em> (Skelton และ Pais, 2019) เสนอให้ออกแบบทีมตามภาระนี้ และแบ่งทีมเป็น 4 แบบ:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="22%">แบบทีม</th><th width="45%">หน้าที่</th><th>ตัวอย่าง</th></tr>
                    <tr><td>Stream-aligned</td><td>ส่งของถึงผู้ใช้กลุ่มหนึ่งตั้งแต่ต้นจนจบ เป็นทีมส่วนใหญ่ขององค์กร</td><td>ทีมของนักศึกษาที่ดูแลระบบบันทึกคะแนน</td></tr>
                    <tr><td>Platform</td><td>ทำบริการพื้นฐานให้ทีมอื่นใช้เองได้ เพื่อลดภาระของทีมเหล่านั้น</td><td>ทีมที่ดูแล GitLab, Runner, Registry และชิ้นส่วน Pipeline กลาง</td></tr>
                    <tr><td>Enabling</td><td>ผู้เชี่ยวชาญที่เข้าไปช่วยสอนทีมอื่นชั่วคราว แล้วถอยออกเมื่อทีมทำเองได้</td><td>ผู้เชี่ยวชาญความปลอดภัยที่มาช่วยตั้งด่านสแกน 2 สัปดาห์</td></tr>
                    <tr><td>Complicated subsystem</td><td>ดูแลส่วนที่ต้องใช้ความรู้เฉพาะทางลึก ซึ่งทีมทั่วไปไม่ควรต้องเรียน</td><td>ทีมที่ดูแลระบบคำนวณเกรดตามระเบียบการวัดผลที่ซับซ้อน</td></tr>
                </table>
                <p>ข้อสังเกตสำคัญคือ <strong>Conway's law</strong>: โครงสร้างของระบบมักออกมาเหมือนโครงสร้างการสื่อสารขององค์กร ถ้าแยกทีม Dev กับ Ops ที่คุยกันผ่านตั๋ว ระบบก็จะมีรอยต่อและการรอตรงนั้น ทีมของวิชานี้ดูแลทุกส่วนด้วยกันจึงลดรอยต่อได้ แต่ในองค์กรใหญ่ที่มีหลายสิบทีม ให้ทุกทีมทำทุกอย่างเองไม่ได้ จึงเกิดทีมแพลตฟอร์ม</p>
                <div id="team-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-12-4">เรื่องที่ 12.4: Platform Engineering และ Golden path</h4>
                <p><strong>Platform Engineering</strong> คือการสร้างและดูแลแพลตฟอร์มภายในองค์กร (Internal Developer Platform) ที่ทีมพัฒนาใช้เองได้ทันที เช่น สร้าง Project ใหม่ที่มี Pipeline, การสแกน และระบบเฝ้าดูพร้อมใช้ โดยไม่ต้องเปิดตั๋วรอ หลักสำคัญคือ<strong>ดูแลแพลตฟอร์มเหมือนผลิตภัณฑ์</strong>: ผู้ใช้คือทีมพัฒนา ต้องถามความต้องการ วัดว่ามีคนใช้จริง และไม่บังคับใช้ ถ้าทีมยังเลือกทำเองมากกว่า แปลว่าแพลตฟอร์มยังไม่ดีพอ</p>
                <p><strong>Golden path</strong> (หรือ Paved road) คือทางที่แพลตฟอร์มแนะนำ ซึ่งถูกต้องตามมาตรฐานความปลอดภัยและการเฝ้าดูอยู่แล้ว และใช้ง่ายที่สุด ทีมจึงเลือกเองโดยไม่ต้องถูกบังคับ ทีมที่มีเหตุผลพิเศษยังออกนอกทางได้ แต่ต้องดูแลส่วนนั้นเอง</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit12-platform.svg" alt="ทีม Stream-aligned สามทีมด้านบนใช้ทางมาตรฐานได้เอง ชั้นกลางคือ Golden path ได้แก่ CI/CD component, Project template, observability-kit และ Ansible roles ชั้นล่างคือแพลตฟอร์ม ได้แก่ GitLab กับ Runner, Registry, Proxmox กับ OpenTofu, Kubernetes และ mon ทีมแพลตฟอร์มดูแลสองชั้นล่าง และทีมสนับสนุนช่วยสอนชั่วคราว" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 12.2:</strong> แพลตฟอร์มกลาง ทางมาตรฐาน และทีมที่ใช้
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="22%">ชิ้นส่วน</th><th width="48%">คืออะไร</th><th>ในวิชานี้</th></tr>
                    <tr><td>CI/CD component</td><td>ชิ้นส่วน Pipeline ที่เรียกใช้ด้วย <code class="inline-code">include: component</code> พร้อมเลขรุ่นและค่าที่ปรับได้ (inputs)</td><td>ขั้นตอนที่ 4 ของหน่วยนี้</td></tr>
                    <tr><td>ชุดไฟล์และ Role</td><td>ไฟล์และ Ansible role ที่ใช้ซ้ำได้ทุกระบบ</td><td>kit ของแต่ละหน่วย, Role base, docker, monitoring</td></tr>
                    <tr><td>บริการพื้นฐาน</td><td>เครื่องและบริการที่ทีมขอใช้เองได้ผ่าน Git</td><td>OpenTofu, Registry, Kubernetes และ mon</td></tr>
                </table>
                <p>เริ่มจาก<strong>แพลตฟอร์มที่บางที่สุดที่ใช้ได้</strong> (Thinnest viable platform) บางครั้งเป็นเพียงเอกสารกับ Template ไม่กี่ชิ้น ทีมของวิชานี้ทำส่วนนี้มาตลอดโดยไม่รู้ตัว ทุก kit คือทางมาตรฐานรูปแบบหนึ่ง สิ่งที่เพิ่มในหน่วยนี้คือ<strong>เลขรุ่นและเจ้าของ</strong> ทีมผู้ใช้ตรึงรุ่นที่ทดสอบแล้ว ทีมแพลตฟอร์มปล่อยรุ่นใหม่ได้โดยไม่ทำให้ Pipeline ของใครพังทันที</p>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://docs.gitlab.com/ci/components/" target="_blank" rel="noopener">GitLab: CI/CD components</a> (ภาษาอังกฤษ)</p>
                <h4 class="topic-title" id="topic-12-5">เรื่องที่ 12.5: วัดว่าดีขึ้นจริง</h4>
                <p>ในหน่วยที่ 1 ทีมจับเวลาการส่งมอบด้วยมือไว้เป็น<strong>ค่าเริ่มต้น</strong> ตอนนี้ GitLab บันทึกทุกการติดตั้งไว้แล้ว จึงวัดจากข้อมูลจริงได้ GitLab รุ่น CE ที่ทีมใช้ไม่มีหน้ารายงาน DORA (มีในรุ่น Ultimate) ชุดไฟล์ของหน่วยนี้จึงมี <code class="inline-code">tools/dora.py</code> ที่อ่านประวัติการติดตั้ง Production ผ่าน API แล้วพิมพ์เป็นบรรทัดสำหรับเครื่องคำนวณชุดเดียวกับหน่วยที่ 1</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit12-before-after.svg" alt="กราฟแท่งคู่ของทีมตัวอย่าง Lead time จาก 2 วันเหลือ 4.3 ชั่วโมง ความถี่จาก 1 เป็น 3.3 ครั้งต่อสัปดาห์ เวลากู้คืนจาก 2 ชั่วโมงเหลือ 12 นาที และอัตราล้มจาก 25% เหลือ 15%" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 12.3:</strong> ตัวอย่างผลก่อนและหลัง (ตัวเลขสมมติ)
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <p>หลักการอ่านผลยังเหมือนหน่วยที่ 1: <strong>ดูทั้งห้าตัวพร้อมกัน</strong> เร็วขึ้นแต่พังบ่อยขึ้นยังไม่ใช่ความก้าวหน้า <strong>เทียบกับอดีตของทีมตัวเอง</strong> ไม่ใช่ทีมอื่นที่ระบบต่างกัน และ<strong>ข้อมูลน้อยสรุปไม่ได้</strong> ถ้าทั้งเดือนติดตั้งเพียง 2 ครั้ง ค่ากลางแทบไม่มีความหมาย ให้รายงานตามจริงว่ายังมีข้อมูลไม่พอ ตัวเลขเหล่านี้ควรอ่านคู่กับงบความผิดพลาดจากหน่วยที่ 11 ซึ่งบอกว่าผู้ใช้รู้สึกอย่างไร</p>
                <p>ตัวชี้วัดบางส่วนคอมพิวเตอร์ตัดสินเองไม่ได้ dora.py รู้ว่ารุ่นใดถูกย้อนด้วยปุ่ม Rollback แต่ไม่รู้ว่ารุ่นใดทำขึ้นเพื่อแก้ปัญหา (fix) หรือรุ่นใดทำให้เกิดเหตุที่แก้ด้วยวิธีอื่น ทีมต้องตัดสินจาก Postmortem และเขียนเหตุผลไว้ ห้ามปรับเพื่อให้ตัวเลขสวย</p>
                <div id="read-practice"><p>แบบฝึกนี้ต้องเปิด JavaScript</p></div>
                <h4 class="topic-title" id="topic-12-6">เรื่องที่ 12.6: สิ่งที่เปลี่ยนและสิ่งที่ไม่เปลี่ยน</h4>
                <p>เครื่องมือในวิชานี้จะเปลี่ยนไปเรื่อย ๆ ระหว่างเขียนบทเรียนนี้เอง หลายเครื่องมือเปลี่ยนชื่อตัวเลือกหรือเลิกใช้ส่วนเดิมภายในไม่กี่เดือน แนวโน้มที่เห็นชัดในปัจจุบันคือ:</p>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>AI Agent ในกระบวนการ</strong> ช่วยตรวจ Merge Request, อ่านเหตุ และเสนอการแก้ ทำให้ด่านอัตโนมัติและการจำกัดสิทธิ์สำคัญยิ่งขึ้น</li>
                            <li><strong>Platform Engineering</strong> องค์กรรวมเครื่องมือเป็นแพลตฟอร์มกลาง ลดภาระของทีมพัฒนา</li>
                            <li><strong>ความปลอดภัยของห่วงโซ่อุปทาน</strong> SBOM, ลายมือชื่อ และหลักฐานที่มาของ Image กลายเป็นข้อกำหนดพื้นฐาน</li>
                            <li><strong>นโยบายเป็นโค้ด (Policy as code)</strong> กติกาเช่น ห้ามใช้ Image ที่ไม่มีลายมือชื่อ เขียนเป็นไฟล์และตรวจอัตโนมัติ เหมือนโครงสร้างพื้นฐานในหน่วยที่ 8</li>
                        </ul>
                <p>สิ่งที่ไม่เปลี่ยนคือหลักสามแนวทางจากหน่วยที่ 1: <strong>ให้งานไหล</strong>ถึงผู้ใช้เป็นชิ้นเล็กโดยไม่กองรอ <strong>รู้ปัญหาให้เร็ว</strong>และใกล้ต้นทางที่สุด และ<strong>เรียนรู้อย่างต่อเนื่อง</strong>โดยไม่หาคนผิด เมื่อเจอเครื่องมือใหม่ ให้ถามว่ามันช่วยหลักข้อใด และวัดผลอย่างไร แล้วจึงตัดสินใจใช้</p>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน</h3>
                <p>รวม 4 ชั่วโมง ตัวอย่างใช้ค่าของ<strong>ทีมที่ 1</strong> แตก <a href="assets/lab/platform-kit.zip" download>platform-kit.zip</a> ไว้ที่ <code class="inline-code">~/platform-kit</code> บนเครื่อง tools เหมือนหน่วยก่อน ทุกการแก้ใน Project ทำผ่าน Merge Request ตามกติกาของทีม สคริปต์และชิ้นส่วน Pipeline ของหน่วยนี้ทดสอบกับ GitLab CE <strong>19.6.4</strong></p>
                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>สายธารคุณค่ารอบสุดท้าย (30 นาที)</strong>
                        <p>เลือกงานที่ขึ้น Production แล้ว 1 ชิ้นจากบอร์ดของทีม แล้ววาดสายธารคุณค่าแบบเดียวกับหน่วยที่ 1 ตั้งแต่เปิด Issue จนผู้ใช้ได้ใช้ เวลาของแต่ละช่วงดูได้จาก GitLab โดยไม่ต้องเดา:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="40%">ช่วง</th><th>ดูเวลาจาก</th></tr>
                    <tr><td>เปิด Issue → เริ่มทำ</td><td>เวลาสร้าง Issue และ Commit แรกใน Branch</td></tr>
                    <tr><td>เขียน → ส่งตรวจ</td><td>เวลาเปิด Merge Request</td></tr>
                    <tr><td>รอตรวจ → รวม</td><td>เวลาที่ Merge Request ถูกรวม</td></tr>
                    <tr><td>Pipeline ของ main → Staging</td><td>หน้า Pipeline ของ Commit ที่รวม</td></tr>
                    <tr><td>Staging → ติด tag → Production</td><td>เวลาสร้าง tag และหน้า Operate → Environments</td></tr>
                </table>
                        <p>วางภาพคู่กับภาพของหน่วยที่ 1 คำนวณ Lead time และ Flow efficiency ใหม่ แล้วตอบว่า<strong>คอขวดตอนนี้อยู่ที่ใด</strong> ทีมส่วนใหญ่จะพบว่าคอขวดย้ายจากการติดตั้งด้วยมือ ไปอยู่ที่การรอตรวจหรือการรอติด tag ซึ่งเป็นการตัดสินใจของคน ไม่ใช่เครื่อง</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>ตัวชี้วัด DORA จากข้อมูลจริง (40 นาที)</strong>
                        <p>สร้าง Token ที่อ่านได้อย่างเดียว ที่ devops-project → Settings → Access tokens บทบาท <strong>Reporter</strong> สิทธิ์ <strong>read_api</strong> อย่างเดียว และหมดอายุใน 7 วัน คัดลอกไปเก็บในไฟล์ แล้วรันบนเครื่อง tools (<code class="inline-code">SSL_CERT_FILE</code> ทำให้ Python เชื่อ CA ของทีม):</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cp ~/platform-kit/tools/dora.py ~/
install -m 600 /dev/null ~/.dora-token &amp;&amp; nano ~/.dora-token
docker run --rm -v ~/dora.py:/dora.py:ro -v ~/.dora-token:/token:ro \
  -v /opt/infra/team-root.crt:/ca.crt:ro -e SSL_CERT_FILE=/ca.crt \
  -e GITLAB_URL=https://gitlab.team1.vecskill.ovec -e PROJECT=team1/devops-project \
  -e TOKEN_FILE=/token python:3.12-slim python -I /dora.py 28 | tee ~/dora.txt</pre>
</div>
                        <p>ส่ง Token ทางไฟล์ ไม่ใช่ในคำสั่ง เพื่อไม่ให้ค้างในประวัติของ Shell ในการทดสอบของบทเรียนนี้ สร้างประวัติที่มีทั้งการติดตั้งซ้ำ การติดตั้งที่ล้มแล้วคืนรุ่นเดิมเอง และการกดย้อนรุ่น ได้ผลดังนี้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลจากการทดสอบ (ช่วงสั้นเพื่อทดสอบเท่านั้น)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># production ย้อนหลัง 7 วัน ถึง 2026-12-18 19:38 (ใส่ช่องช่วงที่วัด = 7)
v1.0.0, 2026-12-18 19:29, 2026-12-18 19:30, ok, , plan
v1.1.0, 2026-12-18 19:30, 2026-12-18 19:32, ok, , plan
# v1.2.0 ติดตั้งไม่สำเร็จ (2026-12-18 19:34) ผู้ใช้ยังได้รุ่นเดิม จึงไม่นับ
v1.2.0, 2026-12-18 19:32, 2026-12-18 19:34, fail, 2026-12-18 19:35, plan
v1.2.1, 2026-12-18 19:32, 2026-12-18 19:36, ok, , plan
v1.3.0, 2026-12-18 19:36, 2026-12-18 19:37, ok, , plan</pre>
</div>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li>v1.2.0 ครั้งแรกติดตั้งไม่สำเร็จ <code class="inline-code">deploy-app</code> คืนรุ่นเดิมเอง ผู้ใช้ไม่ได้รับรุ่นนี้ จึงเป็นเพียงหมายเหตุ</li>
                            <li>v1.2.0 ครั้งที่สองสำเร็จ แต่ทีมกดย้อนกลับไป v1.1.0 สคริปต์จึงตั้งเป็น fail และใช้เวลาที่ย้อนเสร็จเป็นเวลากู้คืน</li>
                            <li>เวลา commit ของ v1.2.1 เป็นของ v1.2.0 เพราะงานชิ้นนั้นถึงผู้ใช้จริงพร้อม v1.2.1 สคริปต์ใช้ commit ที่รอนานที่สุดในแต่ละรุ่น ตัวเลขจึงสูงกว่าวิธีของ DORA เล็กน้อย แต่ไม่ทำให้ดูดีเกินจริง</li>
                        </ul>
                        <p>จากนั้น<strong>ทีมตัดสินเอง</strong>จาก Postmortem: รุ่นที่ทำขึ้นเพื่อแก้ปัญหาให้แก้ plan เป็น fix และรุ่นที่ทำให้เกิดเหตุที่แก้ด้วยวิธีอื่นให้แก้ ok เป็น fail พร้อมเวลากู้คืน เขียนเหตุผลของทุกบรรทัดที่แก้ไว้ใน <code class="inline-code">dora.txt</code> แล้ววางลงในเครื่องคำนวณด้านล่าง (ตัวอย่างที่ใส่ไว้เป็นของทีมสมมติ) จากนั้นวางค่าเริ่มต้นจาก README ของหน่วยที่ 1 เทียบกัน</p>
                <div id="dora-practice" data-days="28" data-sample="v1.4.0, 2027-02-01 09:10, 2027-02-01 14:20, ok, , plan&#10;v1.4.1, 2027-02-02 10:00, 2027-02-03 10:30, ok, , plan&#10;v1.5.0, 2027-02-04 13:00, 2027-02-05 09:40, fail, 2027-02-05 09:52, plan&#10;v1.5.1, 2027-02-05 10:05, 2027-02-05 11:00, ok, , fix&#10;v1.6.0, 2027-02-08 09:00, 2027-02-08 15:30, ok, , plan&#10;v1.6.1, 2027-02-10 10:20, 2027-02-10 13:00, ok, , plan&#10;v1.7.0, 2027-02-12 09:00, 2027-02-12 11:10, ok, , plan&#10;v1.8.0, 2027-02-15 13:00, 2027-02-16 09:30, ok, , plan&#10;v1.8.1, 2027-02-17 09:00, 2027-02-17 10:40, ok, , plan&#10;v1.9.0, 2027-02-19 14:00, 2027-02-22 09:15, ok, , plan&#10;v1.10.0, 2027-02-24 09:30, 2027-02-24 13:45, ok, , plan&#10;v1.10.1, 2027-02-25 10:00, 2027-02-25 10:50, fail, 2027-02-25 11:02, plan&#10;v1.10.2, 2027-02-25 11:10, 2027-02-25 12:00, ok, , fix"><p>เครื่องคำนวณนี้ต้องเปิด JavaScript</p></div>
                        <p>กรอกตาราง<strong>ผลก่อนและหลัง</strong>ใน <code class="inline-code">docs/final-presentation.md</code> พร้อมตีความแต่ละตัวตามเรื่องที่ 12.5 ถ้าทีมติดตั้ง Production น้อยกว่า 4 ครั้ง ให้เขียนว่าข้อมูลยังไม่พอสรุป และบอกเหตุผลว่าทำไมติดตั้งน้อย</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>401 Unauthorized</strong> — Token หมดอายุ หรือคัดลอกเกินมาเป็นช่องว่าง ตรวจด้วย <code class="inline-code">wc -c ~/.dora-token</code></li>
                                <li><strong>403 Forbidden</strong> — บทบาทของ Token ต่ำกว่า Reporter</li>
                                <li><strong>CERTIFICATE_VERIFY_FAILED</strong> — ไม่ได้ส่ง <code class="inline-code">SSL_CERT_FILE</code> หรือ path ของ CA ไม่ตรง ในการทดสอบของบทเรียนนี้ ถ้าไม่ส่ง CA ของทีม Python ปฏิเสธใบรับรองทันที</li>
                                <li><strong>ไม่มีบรรทัดใดเลย</strong> — ชื่อ Environment ไม่ใช่ production เพิ่ม <code class="inline-code">-e ENVIRONMENT=ชื่อ</code> เช่นทีมที่วัดฝั่ง Kubernetes ใช้ <code class="inline-code">kubernetes</code></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>ใช้ AI วิเคราะห์อย่างปลอดภัย (35 นาที)</strong>
                        <p>คัดลอก <code class="inline-code">docs/ai-policy.md</code> ลง devops-project แล้วตกลงกติกาของทีมให้ครบทุกหัวข้อ เขียนให้ใช้ได้จริงกับเครื่องมือที่สถานศึกษาอนุญาต</p>
                        <p>จากนั้นทำ<strong>ใบวิเคราะห์คำตอบของ AI</strong> (<code class="inline-code">docs/ai-review.md</code>) จากเหตุในหน่วยที่ 11: เลือก Log ราว 40 บรรทัดจาก Loki ช่วงที่ซ้อมหยุด db <strong>ตัดชื่อผู้ใช้ รหัส และทุกค่าที่เป็นความลับออกก่อน</strong> แล้วถามเครื่องมือ AI ให้วิเคราะห์สาเหตุและเสนอวิธีป้องกัน ถ้าไม่มีเครื่องมือที่อนุญาต ให้ใช้ <code class="inline-code">docs/ai-sample-answer.md</code> ซึ่งเป็นคำตอบ 6 ข้อจากคำถามเดียวกัน</p>
                        <p>ตรวจทีละข้อกับระบบจริง ห้ามเชื่อเพราะฟังดูถูก ตัวอย่างการตรวจ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">เครื่องพัฒนา หรือเครื่อง tools</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker run --rm node:24-alpine npm view @opentelemetry/instrumentation-pg-retry name
ssh mind@10.20.30.17 'curl -s localhost:9090/api/v1/label/__name__/values' | tr ',' '\n' | grep http_
grep -n -A3 '  db:' deploy/compose.yaml</pre>
</div>
                        <p>ในการทดสอบของบทเรียนนี้ คำสั่งแรกได้ <strong>E404 Not Found</strong> แพ็กเกจที่ AI แนะนำไม่มีอยู่จริง ชื่อนี้อยู่ใต้ <code class="inline-code">@opentelemetry</code> ซึ่งมีเพียงโครงการ OpenTelemetry ที่ปล่อยได้ จึงยังไม่มีใครแอบจดชื่อนี้ แต่ชื่อที่ไม่มี <code class="inline-code">@</code> ใครก็จดได้ ส่วนคำตอบข้ออื่นมีทั้งข้อที่ถูก ข้อที่ผิด ข้อที่อันตรายถ้าทำตาม และข้อที่ถูกเพียงครึ่งเดียว ให้ทีมหาให้ครบพร้อมหลักฐาน</p>
                        <p>ถาม: ข้อใดถ้าทำตามแล้ว Pipeline ยังผ่านทุกด่าน แต่ทำให้ระบบอันตรายขึ้น ด่านใดของทีมจะจับได้ หรือต้องพึ่งคนตรวจอย่างเดียว</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>Golden path ด้วย CI/CD component (45 นาที)</strong>
                        <p>แบ่งทีมเป็นสองฝ่าย 2 คนเป็น<strong>ทีมแพลตฟอร์ม</strong> อีก 2 คนเป็น<strong>ทีมผู้ใช้</strong> ทีมแพลตฟอร์มสร้าง Project ใหม่ชื่อ <code class="inline-code">platform</code> ในกลุ่ม team1 แล้วนำไฟล์จาก <code class="inline-code">platform-kit/platform/</code> ขึ้นไป ชิ้นส่วนแรกคือด่านตรวจความลับจากหน่วยที่ 9 ที่ทุกระบบควรมี:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">platform: templates/secret-scan.yml</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># Golden path ชิ้นแรก: ด่านตรวจความลับและการตั้งค่าเสี่ยง (จากหน่วยที่ 9)
# ทีมใดก็ใช้ได้ด้วย include: component แล้วปรับเฉพาะค่าใน inputs
spec:
  inputs:
    stage:
      default: check
      description: stage ที่งานนี้อยู่
    severity:
      default: HIGH,CRITICAL
      options: ["HIGH,CRITICAL", "MEDIUM,HIGH,CRITICAL"]
      description: ระดับที่ทำให้งานล้ม
    image_prefix:
      default: $CI_DEPENDENCY_PROXY_GROUP_IMAGE_PREFIX
      description: ที่ดึง Image (Dependency Proxy ของกลุ่ม)
---
secret-scan:
  stage: $[[ inputs.stage ]]
  image:
    name: $[[ inputs.image_prefix ]]/aquasec/trivy:0.77.0
    entrypoint: [""]
  script:
    - trivy fs --quiet --scanners secret,misconfig --severity $[[ inputs.severity ]] --exit-code 1 .</pre>
</div>
                        <p>ส่วน <code class="inline-code">spec:inputs</code> ประกาศค่าที่ผู้ใช้ปรับได้ และค่าที่ยอมรับ (<code class="inline-code">options</code>) ส่วนใต้ <code class="inline-code">---</code> คือ Job ที่ใช้ค่าด้วย <code class="inline-code">$[[ inputs.ชื่อ ]]</code> ชื่อไฟล์ใน <code class="inline-code">templates/</code> กลายเป็นชื่อของ component เมื่อรวมเข้า main แล้ว ปล่อยรุ่นแรกด้วย Git tag <code class="inline-code">1.0.0</code> และเขียนกติกาของผู้ดูแลใน README.md ให้ครบ</p>
                        <p>ทีมผู้ใช้ลบงาน <code class="inline-code">secret-scan</code> เดิมออกจาก <code class="inline-code">.gitlab-ci.yml</code> ของ devops-project แล้วเพิ่ม:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">.gitlab-ci.yml (ส่วนที่เปลี่ยน)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ---------- เปลี่ยนในหน่วยที่ 12 ----------
# ลบงาน secret-scan เดิมที่เขียนเองออก แล้วเรียกใช้ชิ้นส่วนจาก Project platform แทน
# ตรึงเลขรุ่นไว้เสมอ ทีมแพลตฟอร์มปล่อยรุ่นใหม่ได้โดยไม่ทำให้ Pipeline ของทีมนี้เปลี่ยนเอง
include:
  - component: $CI_SERVER_FQDN/team1/platform/secret-scan@1.0.0
    inputs:
      stage: check</pre>
</div>
                        <p>เปิด Merge Request แล้วดูว่า Pipeline ยังมีงาน <code class="inline-code">secret-scan</code> ใน stage check และผลเหมือนเดิม ปุ่ม <strong>Full configuration</strong> ในหน้า Pipeline editor แสดงไฟล์หลังรวมชิ้นส่วนแล้ว จากนั้นลองใส่ค่าที่ไม่อยู่ใน <code class="inline-code">options</code> เช่น <code class="inline-code">severity: LOW</code> ในการทดสอบของบทเรียนนี้ GitLab ปฏิเสธตั้งแต่ตรวจไฟล์ ก่อนมีงานใดเริ่ม:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">ผลจากการทดสอบ</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>`127.0.0.1:18080/team1/platform/secret-scan@1.0.0`: `severity` input: `LOW`
cannot be used because it is not in the list of allowed options</pre>
</div>
                        <p>ทีมแพลตฟอร์มจำกัดสิ่งที่ปรับได้ จึงลดโอกาสที่ทีมผู้ใช้จะลดมาตรฐานลงโดยไม่ตั้งใจ แต่ยังเปิดให้เข้มขึ้นได้ สุดท้ายให้ทีมแพลตฟอร์มเพิ่ม input ใหม่ 1 ตัว แล้วปล่อย <code class="inline-code">1.1.0</code> โดยทีมผู้ใช้ยังตรึง <code class="inline-code">1.0.0</code> ไว้ และ Pipeline ไม่เปลี่ยน</p>
                        <p>ถาม: ถ้าทีมแพลตฟอร์มเปลี่ยนค่าเริ่มต้นของ severity ให้เข้มขึ้น ควรปล่อยเป็นรุ่นใด และทีมผู้ใช้ 20 ทีมจะรู้ได้อย่างไรว่าต้องย้ายรุ่น</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>component ... not found</strong> — ยังไม่มี tag <code class="inline-code">1.0.0</code> ใน Project platform หรือชื่อไฟล์ใน templates/ ไม่ตรงกับชื่อที่เรียก</li>
                                <li><strong>Project ... not found or access denied</strong> — ผู้ที่รัน Pipeline ไม่มีสิทธิ์อ่าน Project platform ให้ Project อยู่ในกลุ่มเดียวกันและสมาชิกอ่านได้</li>
                                <li><strong>มีงาน secret-scan ซ้ำสองงาน</strong> — ยังไม่ได้ลบงานเดิมที่เขียนเอง GitLab ใช้ชื่อเดียวกันจึงรวมค่าเข้าด้วยกัน ผลอาจไม่ตรงกับที่ตั้งใจ</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>ซ้อมสาธิตการย้อนรุ่น (30 นาที)</strong>
                        <p>ในการนำเสนอทีมต้องย้อนรุ่นบน Production ให้ดูสด จึงต้องซ้อมให้คล่องก่อน เตรียมรุ่นที่<strong>เห็นความต่างได้ชัดแต่ไม่เปลี่ยนโครงสร้างฐานข้อมูล</strong> เช่น เปลี่ยนข้อความที่หัวหน้าเว็บ แล้วทำตามลำดับ:</p>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li>ผู้สื่อสารแจ้งผู้ใช้ก่อนเริ่มตาม <code class="inline-code">docs/release-policy.md</code> ของหน่วยที่ 7</li>
                            <li>ติด tag แล้วกดติดตั้ง Production เปิดแผง Grafana ของหน่วยที่ 11 ไว้ให้เห็นตลอด</li>
                            <li>Operate → Environments → production เลือกรุ่นก่อนหน้าแล้วกด <strong>Rollback environment</strong> ผู้จดบันทึกจับเวลาตั้งแต่กดจนหน้าเว็บกลับเป็นรุ่นเดิม</li>
                            <li>รัน dora.py อีกครั้ง ต้องเห็นรุ่นที่ทดลองเป็น fail และเวลากู้คืนตรงกับที่จับได้</li>
                        </ul>
                        <p>ซ้อมจนทุกคนในทีมทำได้ เพราะวันนำเสนอผู้สอนอาจเลือกคนกดเอง และอัดวิดีโอการซ้อมไว้เป็นแผนสำรองถ้าเครือข่ายใช้ไม่ได้</p>
                        <p>ถาม: ทำไมรุ่นที่ใช้สาธิตต้องไม่เปลี่ยนโครงสร้างฐานข้อมูล ถ้าต้องสาธิตการย้อนรุ่นที่เปลี่ยนตาราง ทีมต้องเตรียมอะไรตามเรื่อง Expand and Contract ของหน่วยที่ 7</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>เตรียมการนำเสนอ (40 นาที)</strong>
                        <p>คัดลอก <code class="inline-code">docs/final-presentation.md</code> แล้วเติมให้ครบทุกหัวข้อ ทุกข้ออ้างต้องมีลิงก์หลักฐานใน GitLab สไลด์มีไม่เกิน 10 หน้า เน้นภาพและตัวเลข ไม่อ่านตามสไลด์ แบ่งผู้นำเสนอให้ทุกคนได้พูด</p>
                        <p><strong>เกณฑ์การนำเสนอสัปดาห์ที่ 16</strong> (ร้อยละ 25 ของรายวิชา) นำเสนอ 10 นาที สาธิตสด 5 นาที และตอบคำถาม 5 นาที:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="25%">หัวข้อ</th><th width="63%">ดูจาก</th><th>คะแนน</th></tr>
                    <tr><td>ระบบทำงานครบเส้นทาง</td><td>จาก Commit ถึง Production ผ่านด่านทดสอบ คุณภาพ ความปลอดภัย และลายมือชื่อ มีระบบเฝ้าดูและการแจ้งเตือน</td><td>7</td></tr>
                    <tr><td>สาธิตการย้อนรุ่นสด</td><td>ย้อนได้จริงภายในเวลาที่ตั้งไว้ อธิบายผลต่อผู้ใช้และข้อมูลได้</td><td>5</td></tr>
                    <tr><td>ผลก่อนและหลังจากข้อมูลจริง</td><td>เทียบ DORA กับค่าเริ่มต้นทั้งห้าตัว ตีความถูก รายงานตามจริง</td><td>5</td></tr>
                    <tr><td>การเรียนรู้จากเหตุ</td><td>เล่าเหตุและ Postmortem แบบไม่หาคนผิด มีงานต่อเนื่องที่ทำจริง</td><td>4</td></tr>
                    <tr><td>ตอบคำถามรายบุคคล</td><td>ทุกคนอธิบายส่วนใดของระบบก็ได้ที่ผู้สอนเลือก</td><td>4</td></tr>
                </table>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>ซ้อมนำเสนอและให้ข้อเสนอแนะ (20 นาที)</strong>
                        <p>จับคู่กับทีมอื่น แต่ละทีมนำเสนอแบบย่อ 5 นาที อีกทีมใช้เกณฑ์ในขั้นตอนที่ 6 ให้ข้อเสนอแนะ 3 ข้อ: สิ่งที่ชัดเจนแล้ว, หลักฐานที่ยังขาด และคำถามที่คิดว่าผู้สอนจะถาม แก้ไฟล์นำเสนอตามข้อเสนอแนะ แล้วปิด Token ที่สร้างในขั้นตอนที่ 2 ถ้าไม่ใช้แล้ว</p>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">รายงาน DORA 2025 เรียก AI ว่าตัวขยาย หมายความว่าอย่างไร</summary><p style="margin:8px 0 0;">AI ขยายสิ่งที่ทีมเป็นอยู่แล้ว ทีมที่มีงานชิ้นเล็ก การทดสอบ และการตรวจงานที่ดีจะเร็วขึ้น ทีมที่ขาดสิ่งเหล่านี้จะได้ของที่ยังไม่ตรวจไหลเข้าระบบเร็วขึ้นและพังบ่อยขึ้น</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมก่อนติดตั้งแพ็กเกจที่ AI แนะนำต้องตรวจว่ามีอยู่จริง</summary><p style="margin:8px 0 0;">โมเดลแต่งชื่อแพ็กเกจที่ไม่มีอยู่จริงได้บ่อย และมักแต่งชื่อเดิมซ้ำ ผู้ไม่หวังดีจึงจดชื่อนั้นไว้แล้วใส่โค้ดอันตราย เรียกว่า Slopsquatting</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทีม Platform กับทีม Enabling ต่างกันอย่างไร</summary><p style="margin:8px 0 0;">ทีม Platform ดูแลบริการให้ทีมอื่นใช้เองได้อย่างต่อเนื่อง ส่วนทีม Enabling เข้าไปสอนทีมอื่นชั่วคราว แล้วถอยออกเมื่อทีมนั้นทำเองได้</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมทีมผู้ใช้ต้องตรึงเลขรุ่นของ CI/CD component</summary><p style="margin:8px 0 0;">เพื่อให้ Pipeline ไม่เปลี่ยนเองเมื่อทีมแพลตฟอร์มปล่อยรุ่นใหม่ ทีมผู้ใช้ย้ายรุ่นเมื่อพร้อมและทดสอบแล้ว ทีมแพลตฟอร์มจึงปรับปรุงได้โดยไม่ทำให้ใครพังทันที</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทีมติดตั้งบ่อยขึ้น 3 เท่า แต่ Change fail rate จาก 10% เป็น 35% สรุปได้อย่างไร</summary><p style="margin:8px 0 0;">เร็วขึ้นแต่ไม่นิ่ง ยังไม่ใช่ความก้าวหน้า ควรเพิ่มการทดสอบหรือลดขนาดงาน และดูงบความผิดพลาดประกอบ ก่อนเร่งความเร็วต่อ</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">dora.py ตัดสินเองได้ว่ารุ่นใดล้ม แต่ทำไมทีมยังต้องตรวจเอง</summary><p style="margin:8px 0 0;">สคริปต์รู้เฉพาะรุ่นที่ถูกย้อนด้วยปุ่ม แต่ไม่รู้ว่ารุ่นใดทำขึ้นเพื่อแก้ปัญหา หรือรุ่นใดทำให้เกิดเหตุที่แก้ด้วยวิธีอื่น ต้องใช้ Postmortem ตัดสิน และเขียนเหตุผลไว้</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 12: หลักฐานก่อนการนำเสนอ</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานทีม ส่งเป็นลิงก์ใน GitLab ของ devops-project และ platform ก่อนเรียนสัปดาห์ที่ 16:</p>
                <ul style="margin-left: 20px;">
                    <li><strong>dora.txt</strong> พร้อมเหตุผลของทุกบรรทัดที่แก้ และตารางผลก่อนและหลังใน docs/final-presentation.md</li>
                    <li><strong>docs/ai-policy.md และ docs/ai-review.md</strong> ที่ตรวจครบทุกข้อพร้อมหลักฐาน</li>
                    <li><strong>Project platform</strong> ที่มี component รุ่น 1.0.0 และ 1.1.0 และ Pipeline ของ devops-project ที่เรียกใช้</li>
                    <li><strong>บันทึกการซ้อมย้อนรุ่น</strong> ที่มีเวลาจริง และภาพสายธารคุณค่ารอบสุดท้าย</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 10 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• ตัวชี้วัดจากข้อมูลจริง ตีความถูก รายงานตามจริง (3 คะแนน)</li>
                    <li>• ใช้ AI ตามกติกา ตรวจคำตอบด้วยหลักฐาน (2 คะแนน)</li>
                    <li>• Component ใช้งานได้ และกติกาเลขรุ่นชัดเจน (3 คะแนน)</li>
                    <li>• การซ้อมย้อนรุ่นและคำอธิบายรายบุคคล (2 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="assets/js/platform-practice.js?v=<?php echo filemtime(__DIR__ . "/assets/js/platform-practice.js"); ?>"></script>
    <script src="assets/js/flow-practice.js?v=<?php echo filemtime(__DIR__ . "/assets/js/flow-practice.js"); ?>"></script>
</body>

</html>
