<?php
$base_dir = "../";
$active_nav = "devops";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน่วยที่ 1: แนวคิด DevOps และสายธารคุณค่า</title>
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
            <h2>หน่วยที่ 1: แนวคิด DevOps และสายธารคุณค่า</h2>
            <p>สัปดาห์ที่ 1 | เวลาเรียน 5 ชั่วโมง (ทฤษฎี 1 ชม. ปฏิบัติ 4 ชม.)</p>
        </div>
    </div>

    <div class="container">
        <div class="single-layout">

            <section class="lesson-section">
                <div class="key-concept-box">
                    <strong>🎯 สารสำคัญ (Key Concepts)</strong>
                    <p><strong>DevOps ไม่ใช่เครื่องมือหรือชื่อตำแหน่ง</strong> แต่คือวิธีทำงานที่ให้คนพัฒนาและคนดูแลระบบรับผิดชอบผลลัพธ์เดียวกัน: ส่งของที่มีคุณภาพถึงผู้ใช้ได้เร็วและระบบยังนิ่ง</p>
                    <p>งานส่วนใหญ่ช้าเพราะ<strong>การรอ</strong> ไม่ใช่เพราะคนทำช้า จึงต้องเห็นงานทั้งสายก่อนเลือกเครื่องมือ</p>
                    <p>ดูผลด้วย<strong>ตัวชี้วัด DORA 5 ตัว</strong> ซึ่งวัดทั้งความคล่องตัวและความไม่นิ่งไปพร้อมกัน</p>
                </div>
            </section>

            <div class="link-course-box">
                🧭 <strong>วิชานี้เรียนอย่างไร</strong>
                <p style="margin: 8px 0 0;">เน้น<strong>หลักการและการดูแลระบบจริง</strong> ไม่เน้นเขียนโค้ด เพราะเรียนใน<a href="../backend/index.php">วิชา Back-End</a> และ<a href="../frontend/index.php">วิชา Front-End</a> แล้ว เครื่องมือในแต่ละหน่วยเป็นตัวอย่างของหลักการ เมื่อเครื่องมือเปลี่ยน หลักการยังใช้ได้</p>
            </div>

            <section class="lesson-section">
                <h3>🎯 จุดประสงค์การเรียนรู้ (Learning Objectives)</h3>
                <table class="grading-table" style="margin-top: 15px;">
                    <tr><th width="25%">โดเมนการเรียนรู้</th><th>รายละเอียดจุดประสงค์การเรียนรู้</th></tr>
                    <tr><td><strong>ด้านความรู้ (Knowledge - K)</strong></td><td>1. อธิบายปัญหาที่ DevOps แก้ และหลักสามแนวทางได้<br>2. อธิบาย Lead time, เวลารอ และคอขวดในสายธารคุณค่าได้<br>3. บอกความหมายของตัวชี้วัด DORA ทั้ง 5 ตัวได้</td></tr>
                    <tr><td><strong>ด้านทักษะ (Practice - P)</strong></td><td>1. วาดสายธารคุณค่าจากข้อมูลที่จับเวลาเอง และเสนอจุดที่ควรปรับก่อนได้<br>2. คำนวณและตีความตัวชี้วัด DORA ได้<br>3. จัดตั้งทีม โครงงาน และบอร์ดงานบน GitLab ได้</td></tr>
                    <tr><td><strong>ด้านเจตคติ (Attitude - A)</strong></td><td>1. รับผิดชอบผลลัพธ์ร่วมกันทั้งทีม<br>2. วิเคราะห์ความผิดพลาดที่ระบบงาน โดยไม่โทษคน</td></tr>
                </table>
            </section>

            <div class="key-concept-box">
                <strong>🗺️ สารบัญหน่วยที่ 1</strong>
                <ul style="margin: 10px 0 0 20px; line-height: 1.9;">
                    <li><a href="#topic-1-1">เรื่องที่ 1.1: กำแพงระหว่าง Dev กับ Ops</a></li>
                    <li><a href="#topic-1-2">เรื่องที่ 1.2: สามแนวทางของ DevOps</a></li>
                    <li><a href="#topic-1-3">เรื่องที่ 1.3: ชุดงานเล็กชนะชุดงานใหญ่</a></li>
                    <li><a href="#topic-1-4">เรื่องที่ 1.4: สายธารคุณค่าและคอขวด</a></li>
                    <li><a href="#topic-1-5">เรื่องที่ 1.5: ตัวชี้วัด DORA 5 ตัว</a></li>
                    <li><a href="#topic-1-6">เรื่องที่ 1.6: ระบบที่ทีมจะดูแลตลอดเทอม</a></li>
                    <li><a href="#workshop">ปฏิบัติการ: ส่งมอบด้วยมือ วัดผล แล้ววางแผนปรับปรุง (9 ขั้นตอน)</a></li>
                    <li><a href="#review">คำถามทบทวน</a></li>
                </ul>
            </div>

            <div class="key-concept-box" style="border-left-color:#16a34a;">
                <strong>▶ วิธีใช้ Try it Yourself</strong>
                <p>หน่วยนี้มี<strong>แบบจำลอง 3 ชุด</strong>ให้ลองในหน้าเว็บได้ทันที กดปุ่มหรือเปลี่ยนตัวเลขแล้วดูว่าผลเปลี่ยนอย่างไร ก่อนกดให้<strong>ทายคำตอบ</strong>ไว้ก่อน</p>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section">
                <h3>📘 3. เนื้อหาทางทฤษฎีเชิงลึก (Theoretical Core)</h3>

                <h4 class="topic-title" id="topic-1-1">เรื่องที่ 1.1: กำแพงระหว่าง Dev กับ Ops</h4>
                <p>ในองค์กรแบบเดิม สองทีมถูกวัดผลคนละอย่าง ทีมพัฒนา (Dev) ได้คำชมเมื่อออกของใหม่ ทีมดูแลระบบ (Ops) ได้คำชมเมื่อระบบไม่ล่ม แต่ <strong>การเปลี่ยนแปลงคือสาเหตุใหญ่ของระบบล่ม</strong> สองทีมจึงขัดกันโดยที่ไม่มีใครทำผิด:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="16%"></th><th width="24%">Dev แบบเดิม</th><th width="24%">Ops แบบเดิม</th><th>DevOps</th></tr>
                    <tr><td>เป้าหมาย</td><td>เปลี่ยนให้เร็ว</td><td>เปลี่ยนให้น้อย</td><td>ส่งของที่ดีถึงผู้ใช้ได้เร็วและปลอดภัย</td></tr>
                    <tr><td>เมื่อเสร็จงาน</td><td>ส่งไฟล์ข้ามกำแพง</td><td>ติดตั้งตามเอกสาร</td><td>ดูแลต่อด้วยกันจนผู้ใช้ใช้ได้</td></tr>
                    <tr><td>เมื่อระบบล่ม</td><td>“เครื่องผมรันได้”</td><td>“โค้ดคุณพัง”</td><td>กู้คืนก่อน แล้วแก้ระบบงานที่ปล่อยให้พลาด</td></tr>
                </table>
                <p><strong>DevOps จึงเริ่มที่เป้าหมายร่วม</strong> แล้วใช้ระบบอัตโนมัติช่วยให้ “เร็ว” กับ “นิ่ง” ไปด้วยกันได้ ถ้าซื้อเครื่องมือแต่ยังวัดผลแยกกัน ปัญหาเดิมจะกลับมาในหน้าจอใหม่</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="24%">CALMS</th><th>ใช้ตรวจว่าองค์กรขาดด้านใด</th></tr>
                    <tr><td>Culture</td><td>รับผิดชอบร่วม พูดปัญหาได้โดยไม่ถูกโทษ</td></tr>
                    <tr><td>Automation</td><td>งานซ้ำให้เครื่องทำ คนใช้เวลากับการตัดสินใจ</td></tr>
                    <tr><td>Lean</td><td>ชุดงานเล็ก ลดการรอและงานค้าง</td></tr>
                    <tr><td>Measurement</td><td>ใช้ข้อมูลแทนความรู้สึก</td></tr>
                    <tr><td>Sharing</td><td>แบ่งปันความรู้ ไม่ให้ติดอยู่ที่คนเดียว</td></tr>
                </table>
                <h4 class="topic-title" id="topic-1-2">เรื่องที่ 1.2: สามแนวทางของ DevOps</h4>
                <p>ทุกเรื่องในวิชานี้มาจากหลักสามข้อ ซึ่งเรียกว่า <strong>The Three Ways</strong>:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit01-three-ways.svg" alt="สามแนวทาง ข้อ 1 Flow งานไหลจาก Dev ไป Ops ข้อ 2 Feedback ข่าวย้อนจาก Ops มา Dev ข้อ 3 Learning ทดลองและเรียนรู้ทั้งสองทิศ" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 1.1:</strong> งานไหลไป ข่าวไหลกลับ และทั้งทีมเรียนรู้
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="22%">แนวทาง</th><th width="30%">เป้าหมาย</th><th>ตัวอย่างที่จะเรียน</th><th>หน่วย</th></tr>
                    <tr><td>1. Flow</td><td>งานไหลถึงผู้ใช้โดยไม่กองรอ</td><td>Trunk-based, CI/CD, Container, IaC</td><td>3, 4, 5, 7, 8</td></tr>
                    <tr><td>2. Feedback</td><td>รู้ปัญหาให้เร็วและใกล้ต้นทางที่สุด</td><td>ทดสอบอัตโนมัติ, สแกนความปลอดภัย, Monitoring</td><td>6, 9, 11</td></tr>
                    <tr><td>3. Continual Learning</td><td>ทดลองอย่างปลอดภัยและเก็บบทเรียน</td><td>ประชุมหลังเหตุการณ์แบบไม่โทษคน, ซ้อมกู้คืน</td><td>7, 11, 12</td></tr>
                </table>
                <h4 class="topic-title" id="topic-1-3">เรื่องที่ 1.3: ชุดงานเล็กชนะชุดงานใหญ่</h4>
                <p>ทีมหนึ่งมีงาน 20 ชิ้น ต้องผ่าน 4 สถานี สถานีละ 1 นาทีต่อชิ้น ทุกคนทำงานเร็วเท่าเดิมตลอด เปลี่ยนเพียงอย่างเดียวคือ<strong>ส่งต่อครั้งละกี่ชิ้น</strong> ทายก่อนว่าถ้าส่งทีละชิ้นจะเร็วขึ้นเท่าใด:</p>
                <div id="batch-practice"><p>แบบจำลองนี้ต้องเปิด JavaScript</p></div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> กดจาก 20 ไป 1 แล้วดูช่อง “ผิดไปแล้วกี่ชิ้น” นี่คือเหตุผลที่ทีม DevOps ส่งงานทีละน้อยแต่บ่อยครั้ง</div>
                <p>ในงานซอฟต์แวร์ “ชุดงาน” คือจำนวนการเปลี่ยนแปลงต่อการขึ้นระบบหนึ่งครั้ง ชุดใหญ่ไม่ได้แค่ช้า แต่<strong>หาสาเหตุยาก</strong>ด้วย เพราะเมื่อระบบล่มจะมีผู้ต้องสงสัยหลายสิบรายการ</p>
                <h4 class="topic-title" id="topic-1-4">เรื่องที่ 1.4: สายธารคุณค่าและคอขวด</h4>
                <p><strong>สายธารคุณค่า (Value Stream)</strong> คือทุกขั้นตั้งแต่มีคนขอจนผู้ใช้ได้ใช้ แต่ละขั้นมีเวลา 2 แบบ คือ<strong>ลงมือทำ</strong>และ<strong>รอ</strong>:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="26%">คำ</th><th width="38%">คิดอย่างไร</th><th>ตอบคำถาม</th></tr>
                    <tr><td>Lead time</td><td>ลงมือทำทั้งหมด + รอทั้งหมด</td><td>ผู้ใช้ต้องรอนานเท่าใด</td></tr>
                    <tr><td>Flow efficiency</td><td>ลงมือทำ ÷ Lead time × 100</td><td>เวลาที่งานเดินจริงมีกี่เปอร์เซ็นต์</td></tr>
                    <tr><td>คอขวด (Bottleneck)</td><td>ขั้นที่งานกองรอนานที่สุด</td><td>ควรปรับที่ใดก่อน</td></tr>
                </table>
                <p>ตัวอย่างนี้คือคำขอแก้หน้าเว็บหนึ่งรายการ ลองเลือกแผนปรับปรุงทีละแผน หรือใส่ตัวเลขเอง:</p>
                <div id="vsm-practice"><p>แบบจำลองนี้ต้องเปิด JavaScript</p></div>
                <p><strong>ข้อคิดสำคัญ:</strong> ปรับขั้นที่ไม่ใช่คอขวด แทบไม่ช่วยให้ผู้ใช้ได้ของเร็วขึ้น AI ที่ช่วยเขียนโค้ดเร็วขึ้น 2 เท่าในตัวอย่างนี้ลด Lead time ได้เพียง 3.7% เพราะงานยังไปรอที่เดิม และรายงานของ DORA พบว่า AI ทำหน้าที่เป็น<strong>ตัวขยาย</strong> ทีมที่มีกระบวนการดีจะดีขึ้น ส่วนทีมที่ขาดการทดสอบจะพังบ่อยขึ้น</p>
                <h4 class="topic-title" id="topic-1-5">เรื่องที่ 1.5: ตัวชี้วัด DORA 5 ตัว</h4>
                <p>DORA คือโครงการวิจัยที่ศึกษาทีมซอฟต์แวร์ทั่วโลกมานานกว่าสิบปี ปัจจุบันใช้ตัวชี้วัด 5 ตัว แบ่งเป็น 2 กลุ่ม:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit01-dora.svg" alt="เส้นเวลาเริ่มที่ commit ไป deploy เรียกว่า Change lead time เมื่อล้มเหลวแล้วกู้คืน เรียกว่า Failed deployment recovery time" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 1.2:</strong> ตัวชี้วัดแต่ละตัววัดช่วงใด
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="24%">กลุ่ม</th><th width="32%">ตัวชี้วัด</th><th>ความหมาย</th></tr>
                    <tr><td><strong>Throughput</strong> ความคล่องตัว</td><td>Change lead time</td><td>เวลาตั้งแต่ commit จน deploy ขึ้น Production</td></tr>
                    <tr><td></td><td>Deployment frequency</td><td>deploy บ่อยเท่าใดในช่วงเวลาหนึ่ง</td></tr>
                    <tr><td></td><td>Failed deployment recovery time</td><td>เวลากู้คืนจากการ deploy ที่ล้มเหลวและต้องแก้ทันที</td></tr>
                    <tr><td><strong>Instability</strong> ความไม่นิ่ง</td><td>Change fail rate</td><td>สัดส่วนการ deploy ที่ต้องเข้าไปแก้ทันที เช่น ย้อนรุ่นหรือ Hotfix</td></tr>
                    <tr><td></td><td>Deployment rework rate</td><td>สัดส่วนการ deploy ที่ไม่ได้วางแผน แต่ต้องทำเพราะเกิดปัญหาใน Production</td></tr>
                </table>
                <p>ด้านล่างเป็นบันทึกของทีมหนึ่งใน 14 วัน แต่ละบรรทัดคือ <code class="inline-code">รุ่น, เวลา commit, เวลา deploy, ok หรือ fail, เวลากู้คืน, plan หรือ fix</code> (ถ้า ok ให้เว้นช่องเวลากู้คืน):</p>
                <div id="dora-practice" data-days="14" data-sample="v1.0, 2027-01-04 10:00, 2027-01-05 15:00, ok, , plan&#10;v1.1, 2027-01-06 09:00, 2027-01-06 16:00, ok, , plan&#10;v1.2, 2027-01-07 13:00, 2027-01-08 16:30, fail, 2027-01-08 18:30, plan&#10;v1.3, 2027-01-08 17:00, 2027-01-08 18:30, ok, , fix&#10;v1.4, 2027-01-11 10:00, 2027-01-11 15:00, ok, , plan&#10;v1.5, 2027-01-12 09:30, 2027-01-12 13:30, ok, , plan&#10;v1.6, 2027-01-13 10:00, 2027-01-14 10:00, fail, 2027-01-14 10:20, plan&#10;v1.7, 2027-01-15 09:00, 2027-01-15 11:00, ok, , plan"><p>แบบจำลองนี้ต้องเปิด JavaScript</p></div>
                <div class="try-hint">🧪 <strong>ลองทำ:</strong> v1.2 ใช้เวลากู้คืน 2 ชั่วโมง แต่ v1.6 ใช้ 20 นาที ต่างกันเพราะครั้งหลังทีม<strong>ย้อนกลับรุ่นเดิมก่อน</strong>แล้วค่อยแก้ ลองเปลี่ยน v1.6 เป็น <code class="inline-code">ok</code> แล้วดูว่าตัวใดเปลี่ยนบ้าง</div>
                <p><strong>ใช้ให้ถูก:</strong></p>
                        <ul style="margin-left: 20px; line-height: 1.8;">
                            <li>เทียบกับ<strong>อดีตของทีมตัวเอง</strong> ไม่ใช้จัดอันดับทีมหรือคน ระบบต่างกันเทียบกันไม่ได้</li>
                            <li>ดูทั้ง 5 ตัวพร้อมกัน deploy บ่อยขึ้นแต่พังบ่อยขึ้นไม่ใช่ความก้าวหน้า</li>
                            <li>อย่าตั้งตัวเลขเป็นเป้า เพราะคนจะทำให้ตัวเลขสวยแทนที่จะทำให้งานดี (Goodhart’s law)</li>
                        </ul>
                <p class="read-more">📖 อ่านเพิ่ม: <a href="https://dora.dev/guides/dora-metrics/" target="_blank" rel="noopener">คู่มือตัวชี้วัดของ DORA</a> (ภาษาอังกฤษ)</p>
                <h4 class="topic-title" id="topic-1-6">เรื่องที่ 1.6: ระบบที่ทีมจะดูแลตลอดเทอม</h4>
                <p>ทุกทีมรับบทเป็น<strong>ทีมดูแลระบบของวิทยาลัย</strong> โค้ดมีให้สำเร็จรูป หน้าที่ของทีมคือทำให้ระบบขึ้น Production ได้อย่างปลอดภัย ย้อนกลับได้ และรู้ก่อนผู้ใช้เมื่อมีปัญหา:</p>
<div class="image-container">
    <div>
        <figure class="custom-image-box" style="max-width: 860px;">
            <img src="assets/images/unit01-system.svg" alt="เครื่องในห้องเรียนส่งงานเข้า VM tools ของทีมที่มี GitLab, Runner, Registry และ DNS จากนั้นส่งต่อไป VM Staging และ VM Production ทั้งหมดอยู่ในเครือข่ายภายในบน Proxmox ส่วนอินเทอร์เน็ตใช้ดึงของ" class="responsive-img">
            <figcaption class="image-caption">
                <strong>รูปที่ 1.3:</strong> ระบบที่จะสร้างทีละหน่วย
                <span class="image-source">🔗 แหล่งอ้างอิงภาพ: ภาพประกอบจัดทำขึ้นสำหรับบทเรียนนี้</span>
            </figcaption>
        </figure>
    </div>
</div>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="20%">ขั้นของวงจร</th><th width="30%">หน้าที่</th><th width="36%">ตัวอย่างเครื่องมือ</th><th>หน่วย</th></tr>
                    <tr><td>Plan</td><td>รับเรื่องและจัดลำดับ</td><td>GitLab Issue Board</td><td>1</td></tr>
                    <tr><td>Code / Build</td><td>เก็บโค้ดและสร้าง Image</td><td>GitLab, Docker, Registry</td><td>3–4</td></tr>
                    <tr><td>Test</td><td>ตรวจคุณภาพและความปลอดภัย</td><td>GitLab CI, Jenkins, SonarQube, Trivy</td><td>5–6, 9</td></tr>
                    <tr><td>Release / Deploy</td><td>ส่งขึ้นเครื่องและย้อนกลับได้</td><td>GitLab CI, OpenTofu, Ansible</td><td>7–8</td></tr>
                    <tr><td>Operate</td><td>รักษาให้ระบบอยู่ได้</td><td>Kubernetes, Docker Swarm</td><td>2, 10</td></tr>
                    <tr><td>Monitor</td><td>รู้ปัญหาและเรียนรู้</td><td>OpenTelemetry, Grafana</td><td>11</td></tr>
                </table>
                <p>เราเน้น <strong>Private IP</strong> เพราะระบบภายในองค์กรส่วนใหญ่ไม่ควรเปิดสู่อินเทอร์เน็ต รายละเอียดอยู่ในหน่วยที่ 2 ผู้ที่เตรียมแข่งขันทักษะอ่านคู่มือติดตั้งล่วงหน้าได้ที่ <a href="https://github.com/mangcom/vecskill" target="_blank" rel="noopener">IT VECSkill Guide</a></p>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="lesson-section" id="workshop">
                <h3>🛠️ 4. ปฏิบัติการทีละขั้นตอน</h3>
                <p>ทีมละ 4 คน รวม 4 ชั่วโมง วันนี้เราจะส่งมอบระบบ<strong>ด้วยมือ</strong>แบบองค์กรเดิมก่อน แล้วจับเวลาไว้เป็น<strong>ค่าเริ่มต้น</strong> จะได้พิสูจน์ในหน่วยที่ 7 ว่าระบบอัตโนมัติช่วยได้จริงแค่ไหน</p>
                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 1</div>
                    <div class="step-detail">
                        <strong>ตั้งทีมและแบ่งบทบาท (15 นาที)</strong>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="26%">บทบาทวันนี้</th><th>หน้าที่</th></tr>
                    <tr><td>Dev</td><td>แก้ไขไฟล์และเขียนใบส่งมอบ</td></tr>
                    <tr><td>QA</td><td>ตรวจก่อนขึ้นระบบ</td></tr>
                    <tr><td>Ops</td><td>ดูแลเครื่อง Production และเป็นคนเดียวที่ติดตั้งได้</td></tr>
                    <tr><td>ผู้จับเวลา</td><td>บันทึกเวลาทุกขั้น และรับบทผู้ใช้</td></tr>
                </table>
                        <p>ทีม 3 คนให้ QA จับเวลาด้วย บทบาทนี้ใช้เฉพาะวันนี้ ตั้งแต่หน่วยหน้า<strong>ทุกคนต้องทำได้ทุกหน้าที่</strong>และหมุนเวียนกัน</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 2</div>
                    <div class="step-detail">
                        <strong>เกมส่งเหรียญ (25 นาที)</strong>
                        <p>พิสูจน์เรื่องที่ 1.3 ด้วยมือ ใช้เหรียญหรือกระดาษ 20 ชิ้น นั่งเรียงกัน 4 สถานี แต่ละคนพลิกเหรียญ<strong>ทีละเหรียญด้วยมือเดียว</strong> แล้วส่งต่อ (ทีม 3 คนให้ครูหรือเพื่อนทีมอื่นช่วย):</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="10%">รอบ</th><th width="22%">ส่งต่อครั้งละ</th><th>เหรียญแรกถึงปลายทาง (วินาที)</th><th>ครบ 20 เหรียญ (วินาที)</th></tr>
                    <tr><td>1</td><td>20 เหรียญ</td><td></td><td></td></tr>
                    <tr><td>2</td><td>5 เหรียญ</td><td></td><td></td></tr>
                    <tr><td>3</td><td>1 เหรียญ</td><td></td><td></td></tr>
                </table>
                        <p>เทียบกับแบบจำลองด้านบน แล้วตอบ: ใครยุ่งตลอดเวลาในรอบที่ 1 และความยุ่งนั้นช่วยให้งานถึงผู้ใช้เร็วขึ้นหรือไม่</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 3</div>
                    <div class="step-detail">
                        <strong>Dev เตรียมรุ่นที่ 1 (15 นาที)</strong>
                        <p>บน<strong>เครื่องของ Dev</strong> สร้างโฟลเดอร์ <code class="inline-code">handoff</code> แล้วสร้าง 2 ไฟล์นี้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">index.html</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>&lt;!doctype html&gt;
&lt;html lang="th"&gt;
&lt;head&gt;
  &lt;meta charset="utf-8"&gt;
  &lt;title&gt;ระบบแจ้งซ่อม&lt;/title&gt;
&lt;/head&gt;
&lt;body&gt;
  &lt;h1&gt;ระบบแจ้งซ่อม&lt;/h1&gt;
  &lt;p&gt;รุ่น 1 โทร. ภายใน 101&lt;/p&gt;
&lt;/body&gt;
&lt;/html&gt;</pre>
</div>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Dockerfile</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>FROM nginx:1.30-alpine
COPY index.html /usr/share/nginx/html/</pre>
</div>
                        <p>เขียน<strong>ใบส่งมอบ</strong>ลงกระดาษ: รุ่นอะไร เปลี่ยนอะไร ติดตั้งอย่างไร และตรวจอย่างไรว่าใช้ได้ จากนั้นผู้จับเวลาบันทึก “เวลา commit” ซึ่งวันนี้หมายถึงเวลาที่ Dev บอกว่าเสร็จ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>Get-Date -Format "yyyy-MM-dd HH:mm"</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 4</div>
                    <div class="step-detail">
                        <strong>ส่งข้ามกำแพง รุ่นที่ 1 (30 นาที)</strong>
                        <p><strong>กติกา:</strong> ส่งไฟล์ผ่านโฟลเดอร์ที่แชร์ในห้องหรือ USB และ<strong>สื่อสารผ่านใบส่งมอบเท่านั้น</strong> ห้ามพูดหรือชี้จอ</p>
                        <p><strong>QA</strong> เปิดบนเครื่องของตนที่พอร์ต 8081 แล้วเซ็นผ่านหรือไม่ผ่านในใบส่งมอบ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell (เครื่อง QA)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd handoff
docker build -t handoff:1 .
docker run -d --name qa -p 8081:80 handoff:1
curl.exe http://localhost:8081</pre>
</div>
                        <p><strong>Ops</strong> รับไฟล์ต่อจาก QA แล้วติดตั้งบนเครื่องที่ใช้เป็น Production ที่พอร์ต 8080:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell (เครื่อง Ops)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>cd handoff
docker build -t handoff:1 .
docker run -d --name prod -p 8080:80 handoff:1
curl.exe http://localhost:8080</pre>
</div>
                        <p>ผู้จับเวลาบันทึกทั้งเวลา<strong>ลงมือทำ</strong>และเวลา<strong>รอ</strong>ของแต่ละคน</p>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>port is already allocated</strong> — มีโปรแกรมอื่นใช้พอร์ตนี้ ให้เปลี่ยนเลขหน้า เช่น <code class="inline-code">8090:80</code></li>
                                <li><strong>container name is already in use</strong> — ลบของเก่าก่อนด้วย <code class="inline-code">docker rm -f prod</code></li>
                                <li><strong>ดึง Image ไม่ได้</strong> — ตรวจอินเทอร์เน็ต หรือใช้ Registry ภายในที่ครูเตรียมไว้</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 5</div>
                    <div class="step-detail">
                        <strong>งานด่วน รุ่นที่ 2 (45 นาที)</strong>
                        <p>ผู้อำนวยการขอให้เปลี่ยนเบอร์โทรและทำหน้าเว็บให้อ่านง่าย <strong>ภายใน 10 นาที</strong> ทีมจึงตัดสินใจ<strong>ข้าม QA</strong> Dev เพิ่มไฟล์ใหม่ 1 ไฟล์:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">style.css</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>body { font-family: sans-serif; background: #ecfdf5; text-align: center; padding: 60px; }
h1 { color: #047857; font-size: 48px; }</pre>
</div>
                        <p>และแก้ <code class="inline-code">index.html</code> 2 จุด:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">index.html (เฉพาะส่วนที่แก้)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>  &lt;title&gt;ระบบแจ้งซ่อม&lt;/title&gt;
  &lt;link rel="stylesheet" href="style.css"&gt;
&lt;/head&gt;
&lt;body&gt;
  &lt;h1&gt;ระบบแจ้งซ่อม&lt;/h1&gt;
  &lt;p&gt;รุ่น 2 โทร. ภายใน 202&lt;/p&gt;</pre>
</div>
                        <p>Dev <strong>ดับเบิลคลิกเปิดไฟล์</strong>ในเครื่องตัวเอง เห็นว่าสวยแล้ว จึงบันทึกเวลาและส่งทั้งโฟลเดอร์ให้ Ops:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell (เครื่อง Ops)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker build -t handoff:2 .
docker rm -f prod
docker run -d --name prod -p 8080:80 handoff:2</pre>
</div>
                        <p>ผู้ใช้เปิด <code class="inline-code">http://localhost:8080</code> บนเครื่อง Ops เทียบกับหน้าจอของ Dev <strong>เหมือนกันหรือไม่</strong> ถ้าไม่เหมือน ให้บันทึกเวลาที่พบ แล้วทีมตัดสินใจว่าจะทำอะไรก่อน ระหว่าง<strong>หาสาเหตุ</strong>กับ<strong>กู้คืน</strong></p>
                        <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">เปิดดูเมื่อทีมตัดสินใจแล้ว</summary>
                        <p><strong>กู้คืนก่อน:</strong> รุ่น 1 ยังอยู่ในเครื่อง Ops จึงย้อนกลับได้ในไม่กี่วินาที จดเวลาที่กู้คืนได้:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell (เครื่อง Ops)</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker rm -f prod
docker run -d --name prod -p 8080:80 handoff:1</pre>
</div>
                        <p><strong>แล้วหาสาเหตุ:</strong> <code class="inline-code">Dockerfile</code> คัดลอกเฉพาะ <code class="inline-code">index.html</code> ไฟล์ <code class="inline-code">style.css</code> จึงไม่ได้เข้าไปใน Image เครื่อง Dev ดูปกติเพราะเปิดจากโฟลเดอร์ที่มีไฟล์ครบ นี่คือ “เครื่องผมรันได้” ของจริง</p>
                        </details>
                        <p>เมื่อรู้สาเหตุแล้ว Dev แก้ <code class="inline-code">Dockerfile</code> เปลี่ยนข้อความเป็น “รุ่น 3” แล้วส่งให้สร้างเป็น <code class="inline-code">handoff:3</code> คราวนี้<strong>ผ่าน QA และคุยกันได้ตามปกติ</strong> จับเวลาเทียบกับรอบก่อน:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">Dockerfile</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>FROM nginx:1.30-alpine
COPY index.html style.css /usr/share/nginx/html/</pre>
</div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 6</div>
                    <div class="step-detail">
                        <strong>วาดสายธารคุณค่าของทีม (30 นาที)</strong>
                        <p>นำเวลาของรุ่นที่ 1 มาวาดบนกระดาษแผ่นใหญ่ แต่ละขั้นเขียนเวลาลงมือทำไว้ในกล่อง และเวลารอไว้ระหว่างกล่อง:</p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="44%">ขั้นตอน</th><th>ลงมือทำ (นาที)</th><th>รอก่อนเริ่ม (นาที)</th></tr>
                    <tr><td>Dev แก้ไขและเขียนใบส่งมอบ</td><td></td><td></td></tr>
                    <tr><td>QA ตรวจ</td><td></td><td></td></tr>
                    <tr><td>Ops ติดตั้ง</td><td></td><td></td></tr>
                    <tr><td>ผู้ใช้ตรวจ</td><td></td><td></td></tr>
                    <tr><td><strong>รวม</strong></td><td></td><td></td></tr>
                </table>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li>คำนวณ Lead time และ Flow efficiency</li>
                            <li>วงคอขวด 1 จุด พร้อมเหตุผลจากตัวเลข</li>
                            <li>เสนอวิธีปรับ 2 วิธี แล้วประมาณว่าแต่ละวิธีลด Lead time ได้กี่นาที</li>
                        </ol>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 7</div>
                    <div class="step-detail">
                        <strong>คำนวณ DORA ของทีม (20 นาที)</strong>
                        <p>กรอกรุ่นที่ 1–3 ลงในเครื่องคำนวณของ<a href="#topic-1-5">เรื่องที่ 1.5</a> ตั้งช่วงที่วัดเป็น 1 วัน รุ่นที่ 2 เป็น <code class="inline-code">fail</code> และรุ่นที่ 3 เป็น <code class="inline-code">fix</code> คัดลอกบันทึกและผลทั้ง 5 ตัวเก็บไว้</p>
                        <p>ข้อมูล 3 ครั้งน้อยเกินกว่าจะสรุปแนวโน้ม แต่เพียงพอเป็น<strong>จุดเริ่มต้น</strong>ให้เทียบในหน่วยที่ 7</p>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 8</div>
                    <div class="step-detail">
                        <strong>สร้างบ้านของทีมบน GitLab (45 นาที)</strong>
                        <p>เปิด GitLab ของวิทยาลัยตามที่อยู่ที่ครูแจ้ง เช่น <code class="inline-code">https://gitlab.vecskill.ovec</code> ถ้ายังไม่พร้อมให้ใช้ <code class="inline-code">gitlab.com</code> ไปก่อน ในหน่วยที่ 3 แต่ละทีมจะติดตั้ง GitLab ของตนเองแล้วย้ายงานไป เมนูอาจต่างเล็กน้อยตามรุ่น</p>
                        <ol style="margin-left: 20px; line-height: 1.8;">
                            <li><strong>หัวหน้าทีมสร้าง Group:</strong> ปุ่ม <strong>+</strong> มุมบน → New group → Create group ตั้งเป็น Private</li>
                            <li><strong>เชิญสมาชิกและครู:</strong> Manage → Members → Invite members สมาชิกเป็น Developer ครูเป็น Reporter</li>
                            <li><strong>สร้าง Project:</strong> ใน Group กด New project → Create blank project ชื่อ <code class="inline-code">devops-project</code> และเลือก Initialize repository with a README</li>
                            <li><strong>สร้าง Label 2 อัน:</strong> Manage → Labels → New label ชื่อ “กำลังทำ” และ “รอตรวจ”</li>
                            <li><strong>ตั้งบอร์ด:</strong> Plan → Issue boards → New list → เลือก Label ทีละอัน จะได้ 4 ช่อง: Open, กำลังทำ, รอตรวจ, Closed</li>
                            <li><strong>สร้าง Issue อย่างน้อย 6 ใบ:</strong> กด + ที่หัวช่อง Open ใช้ข้อเสนอจากขั้นที่ 6 และงานที่ทีมต้องเตรียมในหน่วยที่ 2 ใส่ผู้รับผิดชอบทุกใบ</li>
                        </ol>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">แบบเขียน Issue</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>**ปัญหา:** QA กับ Ops ต้อง build เองคนละครั้ง จึงไม่แน่ใจว่าได้ของชุดเดียวกัน
**สิ่งที่ต้องการ:** build ครั้งเดียว แล้วใช้ Image เดียวกันทุกเครื่อง
**เสร็จเมื่อ:** ทุกเครื่องแสดง digest ของ Image ตรงกัน</pre>
</div>
                        <p><strong>จำกัดงานที่กำลังทำ (WIP limit)</strong> ไม่เกิน 1 ใบต่อคน ให้เขียนเป็นข้อตกลงของทีม เพราะการตั้งตัวเลขจำกัดบนบอร์ดมีเฉพาะ GitLab รุ่นเสียเงิน ถ้ายังไม่เคยใช้บอร์ด ฝึกได้ที่<a href="../git/unit08.php">วิชาแพลตฟอร์ม หน่วยที่ 8</a> และทบทวน Agile กับ Kanban ได้ที่<a href="unit2.php">บทเรียนเสริม</a></p>
                <table class="grading-table" style="margin: 15px 0;">
                    <tr style="background:#f1f5f9;"><th width="50%">GitLab</th><th>ใกล้เคียงกับใน GitHub</th></tr>
                    <tr><td>Group</td><td>Organization</td></tr>
                    <tr><td>Project</td><td>Repository</td></tr>
                    <tr><td>Merge Request</td><td>Pull Request</td></tr>
                    <tr><td>Issue Board</td><td>GitHub Projects</td></tr>
                    <tr><td>Developer / Maintainer</td><td>Write / Maintain</td></tr>
                </table>
                        <div class="error-alert-box">
                            <span class="error-title">⚠️ ปัญหาที่พบบ่อยในขั้นตอนนี้</span>
                            <ul style="margin: 10px 0 0 20px;">
                                <li><strong>มองไม่เห็น Project ของทีม</strong> — ยังไม่ได้ถูกเชิญเข้า Group หรือใช้คนละบัญชี</li>
                                <li><strong>เบราว์เซอร์เตือนเรื่องใบรับรอง</strong> — GitLab ภายในใช้ใบรับรองที่วิทยาลัยออกเอง ให้แจ้งครูเพื่อติดตั้ง Root CA อย่ากดข้ามจนเป็นนิสัย เหตุผลอยู่ในหน่วยที่ 2</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="step-box">
                    <div class="step-num">ขั้นตอนที่ 9</div>
                    <div class="step-detail">
                        <strong>กฎบัตรโครงงานและเก็บกวาด (15 นาที)</strong>
                        <p>หัวหน้าทีมเปิด <code class="inline-code">README.md</code> ใน GitLab กด <strong>Edit</strong> แล้วเขียนตามแบบ ทีมช่วยกันตอบ:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">README.md</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre># ทีมดูแลระบบบันทึกคะแนน

## ระบบและผู้ใช้
- ระบบ: Score API + Frontend + PostgreSQL
- ผู้ใช้: ครูและนักศึกษา
- ช่วงที่ห้ามล่ม: สัปดาห์ส่งคะแนนปลายภาค
- ยอมให้หยุดได้นานที่สุด: 30 นาที
- ข้อมูลที่หายไม่ได้: คะแนนทุกรายการ

## ข้อตกลงของทีม
- ทำทีละ 1 Issue ต่อคน
- มีปัญหา ให้กู้คืนก่อน แล้วค่อยหาสาเหตุ
- คุยที่ระบบงาน ไม่โทษคน

## ค่าเริ่มต้น (ส่งมอบด้วยมือ)
- Lead time: ... นาที, Flow efficiency: ... %
- Change fail rate: ... %, เวลากู้คืน: ... นาที</pre>
</div>
                        <p>เลือกระบบได้ 2 แบบ: <strong>ระบบบันทึกคะแนน</strong>จากวิชา Back-End และ Front-End ซึ่งครูจะให้ชุดพร้อมใช้ หรือระบบอื่นที่มี Frontend, Backend และฐานข้อมูลครบ โดยให้ครูเห็นชอบก่อน</p>
                        <p>ก่อนเลิก ลบเฉพาะ Container ที่สร้างวันนี้ (ใช้ชื่อตามบทบาทของเครื่อง) และ Sign out จาก GitLab ทุกเครื่อง:</p>
<div class="code-window">
    <div class="code-header">
        <span class="code-lang">PowerShell</span>
        <button class="copy-icon-btn" onclick="copyCode(this)" title="คัดลอกโค้ด"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>
    </div>
    <pre>docker rm -f prod   # เครื่อง Ops
docker rm -f qa     # เครื่อง QA</pre>
</div>
                    </div>
                </div>

            </section>

            <section class="lesson-section" id="review">
                <h3>❓ คำถามทบทวน</h3>
                <p>ตอบในใจก่อน แล้วคลิกเพื่อดูคำตอบ</p>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทีมหนึ่งติดตั้ง Docker, GitLab และ Kubernetes ครบ ถือว่าทำ DevOps แล้วหรือยัง</summary><p style="margin:8px 0 0;">ยังบอกไม่ได้ ต้องดูว่าทีมรับผิดชอบผลลัพธ์ร่วมกันหรือไม่ งานถึงผู้ใช้เร็วและปลอดภัยขึ้นหรือไม่ เครื่องมือเป็นเพียงตัวช่วย</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">Lead time 50 ชั่วโมง ลงมือทำจริง 5 ชั่วโมง Flow efficiency เท่าใด และควรเริ่มปรับที่ใด</summary><p style="margin:8px 0 0;">5 ÷ 50 = 10% ควรเริ่มที่ขั้นซึ่งรอนานที่สุด ไม่ใช่เร่งให้คนทำงานเร็วขึ้น</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทำไมส่งงานทีละน้อยแต่บ่อยจึงเสี่ยงน้อยกว่ารวมส่งเดือนละครั้ง</summary><p style="margin:8px 0 0;">เมื่อพังมีสิ่งที่ต้องสงสัยน้อย หาสาเหตุและย้อนกลับได้เร็ว และรู้ความเห็นผู้ใช้ก่อนทำผิดต่อไปอีกหลายชิ้น</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ทีมหนึ่ง deploy บ่อยขึ้น 3 เท่า แต่ Change fail rate จาก 5% เป็น 30% ควรสรุปอย่างไร</summary><p style="margin:8px 0 0;">คล่องขึ้นแต่ไม่นิ่ง ต้องเพิ่มการทดสอบอัตโนมัติและลดขนาดงาน ก่อนจะเร่งความเร็วต่อ</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">Change fail rate กับ Deployment rework rate ต่างกันอย่างไร</summary><p style="margin:8px 0 0;">ตัวแรกนับครั้งที่ deploy แล้วต้องเข้าไปแก้ทันที ตัวหลังนับการ deploy นอกแผนที่ทำขึ้นเพราะเกิดปัญหาใน Production</p></details>
                <details style="border:1px solid #cbd5e1; border-radius:6px; padding:10px 14px; margin:8px 0; background:#fff;"><summary style="cursor:pointer; font-weight:600;">ระบบล่มหลังติดตั้งรุ่นใหม่ ควรหาสาเหตุหรือกู้คืนก่อน</summary><p style="margin:8px 0 0;">กู้คืนก่อน เพราะผู้ใช้กำลังเดือดร้อน เช่น ย้อนกลับรุ่นเดิม แล้วจึงหาสาเหตุจาก Log และรุ่นที่เก็บไว้</p></details>
            </section>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #cbd5e1;">

            <section class="assignment-box">
                <h3>📝 5. งานที่มอบหมายและเกณฑ์การประเมินผล</h3>
                <p><strong>ใบงานที่ 1: รายงานค่าเริ่มต้นและบ้านของทีม</strong></p>
                <br>
                <p><strong>คำสั่ง:</strong> งานทีม ส่งลิงก์ Project บน GitLab ก่อนเรียนสัปดาห์ที่ 2 (เชิญครูเข้า Group แล้ว):</p>
                <ul style="margin-left: 20px;">
                    <li><strong>แผนภาพสายธารคุณค่า</strong>ของรุ่นที่ 1 (ถ่ายภาพได้) พร้อม Lead time, Flow efficiency และคอขวด</li>
                    <li><strong>บันทึกการ deploy 3 รุ่น</strong>และผล DORA 5 ตัว พร้อมอธิบายเหตุการณ์รุ่นที่ 2 ไม่เกิน 10 บรรทัด โดยไม่ระบุชื่อคนผิด</li>
                    <li><strong>กฎบัตรใน README</strong> และบอร์ดที่มี Issue อย่างน้อย 6 ใบ</li>
                    <li><strong>รายบุคคล:</strong> เขียน 5–8 บรรทัดเป็นความเห็นใน Issue ที่ตนรับผิดชอบ ว่าจะปรับคอขวดใดก่อนและเพราะอะไร</li>
                </ul>
                <br>
                <p><strong>📊 เกณฑ์การตัดคะแนน (คะแนนเต็ม 10 คะแนน):</strong></p>
                <ul style="margin-left: 20px; font-size: 0.9rem; color: #78350f;">
                    <li>• สายธารคุณค่าตรงกับเวลาที่จับจริง คำนวณถูก และชี้คอขวดด้วยตัวเลข (3 คะแนน)</li>
                    <li>• คำนวณและตีความ DORA ถูกต้อง อธิบายสาเหตุที่ระบบงานโดยไม่โทษคน (3 คะแนน)</li>
                    <li>• กฎบัตรครบ และ Issue ตรวจได้ว่าเสร็จเมื่อใด (2 คะแนน)</li>
                    <li>• ความเห็นรายบุคคลมีเหตุผลสอดคล้องกับข้อมูล (2 คะแนน)</li>
                </ul>
            </section>

        </div>
    </div>

    <script src="../assets/js/script.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/script.js"); ?>"></script>
    <script src="../assets/js/lightbox.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/lightbox.js"); ?>"></script>
    <script src="assets/js/flow-practice.js?v=<?php echo filemtime(__DIR__ . "/assets/js/flow-practice.js"); ?>"></script>
</body>

</html>
